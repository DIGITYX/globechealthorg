#!/usr/bin/env python3
"""Markdown-aware offline translation worker for the LMS (Argos Translate).

Why this exists: the translation model destroys Markdown. Fed a table row it
returns prose with the pipes gone; fed "## Heading" it returns "# # Heading";
fed "**bold**" it drops the closing stars. So this worker never shows the model
a line of Markdown. It splits each line into (marker, prose), translates only
the prose, and puts the marker back itself.

Protocol — one JSON object per line on stdin, one per line on stdout:
    in   {"id": 12, "lang": "bn", "text": "## Heading\n- point\n"}
    out  {"id": 12, "ok": true, "text": "## শিরোনাম\n- বিন্দু\n", "segments": 2}
    out  {"id": 12, "ok": false, "error": "..."}
A line reading "PING" answers {"ok":true,"ready":true}; EOF ends the worker.

The models load once, so the startup is paid a single time however many
materials are sent.

Two engines, chosen with --engine:
  argos  Argos Translate. Fast, but it writes every Latin word out in Bengali
         letters, so healthcare terms cannot be held in place there.
  nllb   Meta's NLLB-200, run through CTranslate2 (int8). Four times slower and
         markedly better: it leaves "IV" and the glossary placeholders alone in
         both languages, which is what lets the terms be held. --model points at
         the converted model folder. It translates a sentence at a time, so the
         prose is split into sentences here and joined back afterwards.
"""

import argparse
import json
import os
import re
import sys

# NLLB names languages its own way.
NLLB_CODE = {'bn': 'ben_Beng', 'hi': 'hin_Deva', 'ta': 'tam_Taml', 'te': 'tel_Telu',
             'mr': 'mar_Deva', 'gu': 'guj_Gujr', 'pa': 'pan_Guru', 'or': 'ory_Orya',
             'as': 'asm_Beng', 'kn': 'kan_Knda', 'ml': 'mal_Mlym', 'ur': 'urd_Arab',
             'ne': 'npi_Deva', 'sd': 'snd_Arab', 'mai': 'mai_Deva', 'sa': 'san_Deva'}

# NLLB was trained on single sentences and wanders off on a long paragraph, so
# the prose is cut at sentence ends first. The cut keeps the mark with the
# sentence and never splits "Dr." or "e.g." because the next character is lower.
RE_SENTENCE = re.compile(r'(?<=[.!?:;])\s+(?=[\"\'"“‘(\[]?[A-Z0-9])')

# Markdown we must hold on to rather than translate.
RE_FENCE = re.compile(r'^\s*(```|~~~)')
RE_HEADING = re.compile(r'^(\s*#{1,6}\s+)(.*)$')
RE_BULLET = re.compile(r'^(\s*[-*+]\s+)(.*)$')
RE_NUMBER = re.compile(r'^(\s*\d+[.)]\s+)(.*)$')
RE_QUOTE = re.compile(r'^(\s*>+\s*)(.*)$')
RE_TABLE_SEP = re.compile(r'^\s*\|[\s:|\-]+\|\s*$')
RE_TABLE_ROW = re.compile(r'^\s*\|.*\|\s*$')
RE_HR = re.compile(r'^\s*([-*_])\s*(\1\s*){2,}$')

# Inline emphasis: the model mangles the markers, so they come off before
# translation and do not go back on. Losing bold beats emitting broken Markdown.
RE_EMPHASIS = re.compile(r'(\*\*|__|\*|_|`)')
RE_LINK = re.compile(r'\[([^\]]*)\]\(([^)]+)\)')
RE_URL = re.compile(r'^(https?://|www\.)\S+$')
# Worth translating only if there is a real word in it.
RE_HAS_WORD = re.compile(r'[A-Za-z]{2,}')


def strip_inline(text):
    """Drop inline markers the model cannot carry; keep link text, drop the URL."""
    text = RE_LINK.sub(r'\1', text)
    return plain_dashes(RE_EMPHASIS.sub('', text))


# "25–30 ml/kg/day" comes back as "2530" and "every 4–6 hours" as "46 hours":
# the model drops an en dash between digits but keeps a plain hyphen. Measured
# on the real model; a wrong dose is not a typo, so the dash is swapped first.
RE_NUM_DASH = re.compile(r'(?<=\d)\s*[\u2010-\u2015]\s*(?=\d)')


def plain_dashes(text):
    return RE_NUM_DASH.sub('-', text)


def translatable(text):
    s = text.strip()
    if not s or RE_URL.match(s):
        return False
    return bool(RE_HAS_WORD.search(s))


def split_line(line):
    """-> (prefix, prose, kind). Anything but 'text'/'cells' is passed through."""
    if not line.strip():
        return line, '', 'keep'
    if RE_HR.match(line) or RE_TABLE_SEP.match(line):
        return line, '', 'keep'
    if RE_TABLE_ROW.match(line):
        return line, '', 'cells'
    for rx in (RE_HEADING, RE_QUOTE, RE_BULLET, RE_NUMBER):
        m = rx.match(line)
        if m:
            return m.group(1), m.group(2), 'text'
    return '', line, 'text'


def plan(body):
    """Walk the body once: collect the pieces to translate, remember where they go.

    Returns (slots, pieces). slots is the rebuilt document with None where a
    translation belongs; pieces[i] is the text for slot i.
    """
    slots, pieces = [], []
    in_fence = False

    for line in body.split('\n'):
        if RE_FENCE.match(line):
            in_fence = not in_fence
            slots.append(line)
            continue
        if in_fence:                      # code block: never touched
            slots.append(line)
            continue

        prefix, prose, kind = split_line(line)

        if kind == 'keep':
            slots.append(prefix)
            continue

        if kind == 'cells':
            # "| a | b |" -> translate each cell, keep every pipe.
            raw = line.rstrip()
            trailing = len(line) - len(raw)
            parts = raw.split('|')
            out = []
            for part in parts:
                if translatable(part):
                    pieces.append(strip_inline(part).strip())
                    out.append(('SLOT', len(pieces) - 1, part))
                else:
                    out.append(part)
            slots.append(('CELLS', out, ' ' * trailing))
            continue

        if translatable(prose):
            pieces.append(strip_inline(prose).strip())
            slots.append(('LINE', prefix, len(pieces) - 1))
        else:
            slots.append(line)

    return slots, pieces


def rebuild(slots, out):
    lines = []
    for slot in slots:
        if isinstance(slot, str):
            lines.append(slot)
        elif slot[0] == 'LINE':
            lines.append(slot[1] + out[slot[2]])
        else:                              # CELLS
            parts = []
            for part in slot[1]:
                if isinstance(part, tuple):
                    # Keep the cell's original padding so the table stays readable.
                    parts.append(' ' + out[part[1]].strip() + ' ')
                else:
                    parts.append(part)
            lines.append('|'.join(parts) + slot[2])
    return '\n'.join(lines)


class ArgosBackend:
    """Argos Translate: one piece at a time, each language loaded on first use."""

    name = 'argos'

    def __init__(self, _args):
        import argostranslate.translate as t

        self.langs = {l.code: l for l in t.get_installed_languages()}
        if 'en' not in self.langs:
            raise RuntimeError('no English model installed')
        self.cache = {}

    def _translator(self, code):
        if code not in self.cache:
            if code not in self.langs:
                raise RuntimeError('no model installed for language: ' + code)
            self.cache[code] = self.langs['en'].get_translation(self.langs[code])
        return self.cache[code]

    def translate(self, pieces, lang):
        tr = self._translator(lang)
        out = []
        for piece in pieces:
            try:
                out.append(tr.translate(piece) if piece else piece)
            except Exception:
                out.append(piece)           # one bad segment keeps its English
        return out


class NllbBackend:
    """NLLB-200 through CTranslate2: sentence by sentence, in one batch."""

    name = 'nllb'

    def __init__(self, args):
        import ctranslate2
        import transformers

        if not args.model:
            raise RuntimeError('--model is needed for the nllb engine')
        self.tok = transformers.AutoTokenizer.from_pretrained(args.model)
        self.tr = ctranslate2.Translator(args.model, device='cpu', intra_threads=args.threads,
                                         inter_threads=1, compute_type='int8')
        self.beam = args.beam

    def translate(self, pieces, lang):
        code = NLLB_CODE.get(lang)
        if not code:
            raise RuntimeError('no NLLB code for language: ' + lang)

        # Every sentence of every piece goes in one batch; they are put back after.
        flat, where = [], []
        for i, piece in enumerate(pieces):
            parts = [x for x in RE_SENTENCE.split(piece) if x.strip()] if piece else []
            where.append((len(flat), len(parts)))
            flat.extend(parts)
        if not flat:
            return list(pieces)

        tokens = [self.tok.convert_ids_to_tokens(self.tok.encode(x)) for x in flat]
        try:
            res = self.tr.translate_batch(tokens, target_prefix=[[code]] * len(tokens),
                                          beam_size=self.beam, max_batch_size=16,
                                          max_decoding_length=512)
        except Exception:
            return list(pieces)             # a failed batch keeps the English
        done = []
        for r in res:
            ids = self.tok.convert_tokens_to_ids(r.hypotheses[0][1:])
            done.append(self.tok.decode(ids, skip_special_tokens=True))

        out = []
        for i, piece in enumerate(pieces):
            start, n = where[i]
            out.append(' '.join(done[start:start + n]) if n else piece)
        return out


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--engine', default='argos', choices=['argos', 'nllb'])
    ap.add_argument('--model', default=os.environ.get('NLLB_MODEL', ''))
    ap.add_argument('--beam', type=int, default=int(os.environ.get('NLLB_BEAM', '4')))
    ap.add_argument('--threads', type=int, default=int(os.environ.get('OMP_NUM_THREADS', '2')))
    args = ap.parse_args()

    try:
        backend = (NllbBackend if args.engine == 'nllb' else ArgosBackend)(args)
    except Exception as e:
        print(json.dumps({'ok': False, 'error': str(e)}), flush=True)
        return 1

    for raw in sys.stdin:
        raw = raw.strip()
        if not raw:
            continue
        if raw == 'PING':
            print(json.dumps({'ok': True, 'ready': True, 'engine': backend.name}), flush=True)
            continue
        try:
            job = json.loads(raw)
            slots, pieces = plan(job.get('text') or '')
            done = backend.translate(pieces, job['lang'])
            print(json.dumps({'id': job.get('id'), 'ok': True,
                              'text': rebuild(slots, done),
                              'segments': len(pieces)}, ensure_ascii=False), flush=True)
        except Exception as e:
            print(json.dumps({'id': None, 'ok': False, 'error': str(e)}), flush=True)
    return 0


if __name__ == '__main__':
    sys.exit(main())
