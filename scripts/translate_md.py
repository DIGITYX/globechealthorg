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

The models load once, so the ~9 s startup is paid a single time however many
materials are sent. Run it with ARGOS_PACKAGES_DIR pointing at the model store.
"""

import json
import os
import re
import sys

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
    return RE_EMPHASIS.sub('', text)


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


def main():
    import argostranslate.translate as t

    langs = {l.code: l for l in t.get_installed_languages()}
    if 'en' not in langs:
        print(json.dumps({'ok': False, 'error': 'no English model installed'}), flush=True)
        return 1
    english = langs['en']
    cache = {}

    def translator(code):
        if code not in cache:
            if code not in langs:
                raise RuntimeError('no model installed for language: ' + code)
            cache[code] = english.get_translation(langs[code])
        return cache[code]

    for raw in sys.stdin:
        raw = raw.strip()
        if not raw:
            continue
        if raw == 'PING':
            print(json.dumps({'ok': True, 'ready': True}), flush=True)
            continue
        try:
            job = json.loads(raw)
            tr = translator(job['lang'])
            slots, pieces = plan(job.get('text') or '')
            done = []
            for piece in pieces:
                try:
                    done.append(tr.translate(piece) if piece else piece)
                except Exception:
                    done.append(piece)      # one bad segment keeps its English
            print(json.dumps({'id': job.get('id'), 'ok': True,
                              'text': rebuild(slots, done),
                              'segments': len(pieces)}, ensure_ascii=False), flush=True)
        except Exception as e:
            print(json.dumps({'id': None, 'ok': False, 'error': str(e)}), flush=True)
    return 0


if __name__ == '__main__':
    sys.exit(main())
