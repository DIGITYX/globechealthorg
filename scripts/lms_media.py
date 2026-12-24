#!/usr/bin/env python3
"""
AI lecture for one study-material unit: slides (Pillow) + voice (Piper, offline) -> audio.mp3, video.mp4, poster.jpg.

Usage: lms_media.py <plan.json>
The plan (written by App\\Support\\LmsMedia) holds the unit's sections and blocks, colours, logo, voice model and the
output folder. Prints one JSON line: {"audio_sec": n, "slides": n}. Every tool used is free and runs on our own server.
"""
import json
import os
import re
import subprocess
import sys
import wave

from PIL import Image, ImageDraw, ImageFont
from piper import PiperVoice, SynthesisConfig

W, H = 1280, 720
X0, X1 = 70, W - 70
TOP, BOTTOM = 196, 650
FONT_DIR = '/usr/share/fonts/truetype/dejavu/'
F = {
    'body': ImageFont.truetype(FONT_DIR + 'DejaVuSans.ttf', 25),
    'bold': ImageFont.truetype(FONT_DIR + 'DejaVuSans-Bold.ttf', 25),
    'h3': ImageFont.truetype(FONT_DIR + 'DejaVuSans-Bold.ttf', 27),
    'head': ImageFont.truetype(FONT_DIR + 'DejaVuSans-Bold.ttf', 34),
    'bar': ImageFont.truetype(FONT_DIR + 'DejaVuSans-Bold.ttf', 24),
    'small': ImageFont.truetype(FONT_DIR + 'DejaVuSans.ttf', 18),
    'cell': ImageFont.truetype(FONT_DIR + 'DejaVuSans.ttf', 19),
    'cellb': ImageFont.truetype(FONT_DIR + 'DejaVuSans-Bold.ttf', 19),
    'title': ImageFont.truetype(FONT_DIR + 'DejaVuSans-Bold.ttf', 48),
    'sub': ImageFont.truetype(FONT_DIR + 'DejaVuSans.ttf', 30),
}
LINE = 1.38


def hex_rgb(h):
    h = h.lstrip('#')
    return tuple(int(h[i:i + 2], 16) for i in (0, 2, 4))


def plain(s):
    return re.sub(r'\*\*(.+?)\*\*', r'\1', s or '').replace('**', '').strip()


# ---------------------------------------------------------------- speech text
KEEP_WORDS = {'AIDS', 'ASHA', 'AYUSH', 'COVID', 'NICE', 'SOAP', 'FAST', 'ACE', 'SMART', 'NATO', 'UNICEF', 'PEEP',
              'SPIKES', 'STAT', 'BEFAST', 'SBAR', 'PRN', 'OD', 'BD'}
SPELL = {'OD': 'once daily', 'BD': 'twice daily', 'TDS': 'three times daily', 'QID': 'four times daily',
         'PRN': 'as needed', 'SOS': 'S O S'}
UNITS = [(r'mmHg', 'millimetres of mercury'), (r'mmol/L', 'millimoles per litre'), (r'mg/dL', 'milligrams per decilitre'),
         (r'mg/kg', 'milligrams per kilogram'), (r'ml/h', 'millilitres per hour'), (r'mcg', 'micrograms'),
         (r'mg', 'milligrams'), (r'ml', 'millilitres'), (r'kg', 'kilograms'), (r'cm', 'centimetres'), (r'mm', 'millimetres'),
         (r'kcal', 'kilocalories'), (r'bpm', 'beats per minute'), (r'g', 'grams'), (r'L', 'litres'), (r'h', 'hours'),
         (r'min', 'minutes')]


def speakable(s):
    s = plain(s)
    s = s.replace('★', '').replace('✓', '').replace('→', ', then ').replace('≈', 'about ').replace('≥', 'at least ')
    s = s.replace('≤', 'at most ').replace('×', ' times ').replace('÷', ' divided by ').replace('±', ' plus or minus ')
    s = s.replace('°C', ' degrees Celsius').replace('°F', ' degrees Fahrenheit').replace('°', ' degrees')
    s = re.sub(r'(\d)\s*%', r'\1 percent', s)
    s = re.sub(r'\s+[–—]\s+', ', ', s)
    s = re.sub(r'(\d)\s*[–—-]\s*(\d)', r'\1 to \2', s)
    s = s.replace('–', ', ').replace('—', ', ')
    s = re.sub(r'\be\.g\.', 'for example', s)
    s = re.sub(r'\bi\.e\.', 'that is', s)
    s = re.sub(r'\betc\.', 'and so on', s)
    s = re.sub(r'\bvs\.?\b', 'versus', s)
    for u, word in UNITS:
        s = re.sub(r'(\d)\s?' + re.escape(u) + r'\b', r'\1 ' + word, s)
    s = re.sub(r'(\d),(\d{3})', r'\1\2', s)

    def acronym(m):
        w = m.group(0)
        if w in SPELL:
            return SPELL[w]
        if w in KEEP_WORDS:
            return w.capitalize()
        return ' '.join(w)

    s = re.sub(r'\bRx\b', 'R X', s)
    s = re.sub(r'(\d)\s*/\s*(\d)', r'\1 over \2', s)
    s = re.sub(r'/\s*(day|days|min|minute|hour|hours|h|kg|ml|millilitres|L|dL|week|month|year|dose|second|sec|m2)\b', r' per \1', s)
    for a, b in (('min', 'minute'), ('sec', 'second'), ('h', 'hour'), ('kg', 'kilogram'), ('ml', 'millilitre'), ('L', 'litre'), ('dL', 'decilitre'), ('m2', 'square metre')):
        s = re.sub(r'\bper ' + a + r'\b', 'per ' + b, s)
    s = re.sub(r'\+(\d)', r'\1', s)
    s = re.sub(r'\b[A-Z]{2,6}\b', acronym, s)
    s = s.replace('/', ' or ').replace('&', ' and ').replace('|', ', ')
    s = re.sub(r'[()\[\]]', ', ', s)
    s = re.sub(r'\s*,\s*(,\s*)+', ', ', s)
    s = re.sub(r'\s*,\s*([.;:!?])', r'\1', s)
    s = re.sub(r'\s+([,.;:!?])', r'\1', s)
    s = re.sub(r'\s+', ' ', s).strip(' ,')
    if s and s[-1] not in '.?!:':
        s += '.'
    return s


# ---------------------------------------------------------------- layout helpers
def wrap(draw, text, font, width):
    words = text.split()
    lines, cur = [], ''
    for w in words:
        t = (cur + ' ' + w).strip()
        if draw.textlength(t, font=font) <= width:
            cur = t
        else:
            if cur:
                lines.append(cur)
            while draw.textlength(w, font=font) > width and len(w) > 1:   # very long word
                cut = len(w)
                while cut > 1 and draw.textlength(w[:cut], font=font) > width:
                    cut -= 1
                lines.append(w[:cut])
                w = w[cut:]
            cur = w
    if cur:
        lines.append(cur)
    return lines or ['']


def lh(font):
    return int(font.size * LINE)


class Layout:
    def __init__(self, plan):
        self.plan = plan
        self.primary = hex_rgb(plan['colors']['primary'])
        self.accent = hex_rgb(plan['colors']['accent'])
        self.dummy = ImageDraw.Draw(Image.new('RGB', (10, 10)))
        self.logo = None
        try:
            lg = Image.open(plan['logo']).convert('RGBA')
            lg.thumbnail((140, 64))
            self.logo = lg
        except Exception:
            pass

    # ---- item heights (items = smallest pieces placed on a slide)
    def text_lines(self, item):
        k = item['k']
        if k in ('p',):
            return wrap(self.dummy, plain(item['text']), F['body'], X1 - X0)
        if k in ('li', 'ol'):
            return wrap(self.dummy, plain(item['text']), F['body'], X1 - X0 - 40)
        if k == 'h3':
            return wrap(self.dummy, plain(item['text']), F['h3'], X1 - X0)
        if k in ('key', 'india'):
            return wrap(self.dummy, plain(item['text']), F['body'], X1 - X0 - 50)
        return []

    def col_widths(self, header, rows):
        n = len(header)
        total = X1 - X0
        lens = []
        for c in range(n):
            longest = max([len(plain(r[c])) if c < len(r) else 0 for r in [header] + rows] + [4])
            lens.append(min(max(longest, 8), 60))
        s = sum(lens)
        ws = [max(120, int(total * l / s)) for l in lens]
        k = total / sum(ws)
        return [int(w * k) for w in ws]

    def cell_lines(self, text, font, width, cap=4):
        lines = wrap(self.dummy, plain(text), font, width - 16)
        if len(lines) > cap:
            lines = lines[:cap]
            lines[-1] = lines[-1][:max(1, len(lines[-1]) - 2)] + '…'
        return lines

    def row_h(self, cells, widths, bold=False):
        font = F['cellb'] if bold else F['cell']
        n = max(len(self.cell_lines(c, font, w)) for c, w in zip(cells, widths))
        return n * lh(font) + 12

    def height(self, item, with_header=False):
        k = item['k']
        if k == 'trow':
            h = self.row_h(item['row'], item['widths']) + (16 if item.get('last') else 0)
            if with_header:
                h += self.row_h(item['header'], item['widths'], True)
            return h
        lines = self.text_lines(item)
        font = F['h3'] if k == 'h3' else F['body']
        h = len(lines) * lh(font)
        if k in ('key', 'india'):
            h += 28 + (lh(F['bold']) if k == 'india' else 0)
        return h + (14 if k in ('p', 'key', 'india', 'h3') else 6)

    # ---- drawing
    def frame(self, img, draw, heading, n, total):
        draw.rectangle([0, 0, W, 92], fill=self.primary)
        draw.rectangle([0, 92, W, 98], fill=self.accent)
        x = 40
        if self.logo:
            bg = Image.new('RGBA', (self.logo.width + 16, 76), (255, 255, 255, 255))
            bg.paste(self.logo, (8, (76 - self.logo.height) // 2), self.logo)
            img.paste(bg.convert('RGB'), (x, 8))
            x += bg.width + 22
        draw.text((x, 14), self.fit(draw, self.plan['subject'], F['small'], W - x - 40), font=F['small'], fill=self.accent)
        draw.text((x, 42), self.fit(draw, self.plan['unit'], F['bar'], W - x - 40), font=F['bar'], fill=(255, 255, 255))
        if heading:
            draw.text((X0, 116), self.fit(draw, heading, F['head'], X1 - X0), font=F['head'], fill=self.primary)
            draw.rectangle([X0, 166, X0 + 90, 170], fill=self.accent)
        draw.line([X0, 668, X1, 668], fill=(230, 220, 220), width=1)
        draw.text((X0, 678), self.fit(draw, self.plan['org'], F['small'], 900), font=F['small'], fill=(120, 100, 100))
        page = f'{n} / {total}'
        draw.text((X1 - draw.textlength(page, font=F['small']), 678), page, font=F['small'], fill=(120, 100, 100))

    @staticmethod
    def fit(draw, text, font, width):
        text = plain(text)
        if draw.textlength(text, font=font) <= width:
            return text
        while text and draw.textlength(text + '…', font=font) > width:
            text = text[:-1]
        return text + '…'

    def draw_items(self, img, draw, items):
        y = TOP
        shown_header = set()
        for it in items:
            k = it['k']
            if k == 'trow':
                widths = it['widths']
                if it['tid'] not in shown_header:
                    shown_header.add(it['tid'])
                    y = self.draw_row(draw, it['header'], widths, y, True)
                y = self.draw_row(draw, it['row'], widths, y, False) + (16 if it.get('last') else 0)
                continue
            lines = self.text_lines(it)
            if k == 'h3':
                for ln in lines:
                    draw.text((X0, y), ln, font=F['h3'], fill=self.primary)
                    y += lh(F['h3'])
                y += 14
            elif k in ('li', 'ol'):
                marker = '•' if k == 'li' else f"{it['num']}."
                draw.text((X0 + 4, y), marker, font=F['bold'], fill=self.primary)
                for ln in lines:
                    draw.text((X0 + 40, y), ln, font=F['body'], fill=(40, 25, 25))
                    y += lh(F['body'])
                y += 6
            elif k in ('key', 'india'):
                h = self.height(it) - 14
                fill = (255, 248, 225) if k == 'key' else (232, 245, 233)
                bar = self.accent if k == 'key' else (46, 125, 50)
                draw.rounded_rectangle([X0, y, X1, y + h], radius=10, fill=fill)
                draw.rectangle([X0, y, X0 + 7, y + h], fill=bar)
                yy = y + 14
                if k == 'india':
                    draw.text((X0 + 28, yy), 'In India', font=F['bold'], fill=(46, 125, 50))
                    yy += lh(F['bold'])
                for ln in lines:
                    draw.text((X0 + 28, yy), ln, font=F['body'], fill=(40, 25, 25))
                    yy += lh(F['body'])
                y += h + 14
            else:
                for ln in lines:
                    draw.text((X0, y), ln, font=F['body'], fill=(40, 25, 25))
                    y += lh(F['body'])
                y += 14

    def draw_row(self, draw, cells, widths, y, header):
        font = F['cellb'] if header else F['cell']
        h = self.row_h(cells, widths, header)
        x = X0
        for c, w in zip(cells, widths):
            draw.rectangle([x, y, x + w, y + h], fill=(self.primary[0], self.primary[1], self.primary[2]) if header else (255, 255, 255),
                           outline=(220, 205, 205))
            yy = y + 6
            for ln in self.cell_lines(c, font, w):
                draw.text((x + 8, yy), ln, font=font, fill=(255, 255, 255) if header else (40, 25, 25))
                yy += lh(font)
            x += w
        return y + h


# ---------------------------------------------------------------- plan -> slides
def sentences(text):
    parts = re.split(r'(?<=[.!?;:])\s+', text.strip())
    return [p for p in parts if p]


def build_items(lay, section, tid_start):
    """Flat list of items for one section; long text is split into sentence groups that fit one slide."""
    items, tid = [], tid_start
    avail = BOTTOM - TOP
    for b in section['blocks']:
        t = b['t']
        if t == 'table':
            rows = [r for r in b['rows'] if any(c.strip() for c in r)]
            if not rows:
                continue
            header, body = rows[0], rows[1:]
            n = len(header)
            body = [(r + [''] * n)[:n] for r in body]
            widths = lay.col_widths(header, body)
            tid += 1
            for ri, r in enumerate(body):
                spoken = plain(r[0]) + '. ' + '. '.join(f'{plain(h)}: {plain(c)}' for h, c in zip(header[1:], r[1:]) if plain(c))
                items.append({'k': 'trow', 'header': header, 'row': r, 'widths': widths, 'tid': tid, 'speech': spoken,
                              'last': ri == len(body) - 1})
            continue
        if t in ('ul', 'ol'):
            for i, txt in enumerate(b['items']):
                items.append({'k': 'li' if t == 'ul' else 'ol', 'num': b.get('start', 1) + i, 'text': txt, 'speech': plain(txt)})
            continue
        prefix = {'key': 'Key point. ', 'india': 'In India. '}.get(t, '')
        item = {'k': t, 'text': b['text'], 'speech': prefix + plain(b['text'])}
        if lay.height(item) <= avail:
            items.append(item)
            continue
        cur = []
        for s in sentences(b['text']):
            trial = {'k': t, 'text': ' '.join(cur + [s])}
            if cur and lay.height(trial) > avail:
                txt = ' '.join(cur)
                items.append({'k': t, 'text': txt, 'speech': prefix + plain(txt)})
                cur = [s]
            else:
                cur.append(s)
        if cur:
            txt = ' '.join(cur)
            items.append({'k': t, 'text': txt, 'speech': prefix + plain(txt)})
    return items, tid


def paginate(lay, plan):
    slides = [{'kind': 'title', 'speech': f"Welcome to this lecture on {plain(plan['unit'])}. "
                                           f"It is part of the subject {plain(plan['subject'])}, from {plan['org']}."}]
    tid = 0
    for sec in plan['sections']:
        items, tid = build_items(lay, sec, tid)
        heading = plain(sec['heading'])
        spoken_heading = re.sub(r'^\d+(\.\d+)*\.?\s*', '', heading)
        if sec.get('questions'):
            items.append({'k': 'p', 'text': 'Pause the lecture, answer these yourself, then check the answers in your written notes.',
                          'speech': 'Pause the lecture now and answer these questions yourself. The answers are in your written notes.'})
        if not items:
            slides.append({'kind': 'content', 'heading': heading, 'items': [], 'speech': spoken_heading})
            continue
        cur, y, tables, first = [], 0, set(), True
        for it in items:
            need = lay.height(it, with_header=(it['k'] == 'trow' and it['tid'] not in tables))
            if cur and y + need > BOTTOM - TOP:
                slides.append({'kind': 'content', 'heading': heading if first else heading + ' (continued)', 'items': cur,
                               'speech': (spoken_heading + '. ' if first else '') + ' '.join(i['speech'] for i in cur)})
                first, cur, y, tables = False, [], 0, set()
                need = lay.height(it, with_header=(it['k'] == 'trow'))
            cur.append(it)
            if it['k'] == 'trow':
                tables.add(it['tid'])
            y += need
        slides.append({'kind': 'content', 'heading': heading if first else heading + ' (continued)', 'items': cur,
                       'speech': (spoken_heading + '. ' if first else '') + ' '.join(i['speech'] for i in cur)})
    slides.append({'kind': 'end', 'speech': 'This is the end of the lecture. Read the summary in your notes, '
                                            'and answer the check your understanding questions to test yourself. Thank you for learning with us.'})
    return slides


def render(lay, slide, n, total, path):
    img = Image.new('RGB', (W, H), (255, 253, 250))
    draw = ImageDraw.Draw(img)
    if slide['kind'] in ('title', 'end'):
        lay.frame(img, draw, None, n, total)
        lines = wrap(draw, plain(lay.plan['unit']) if slide['kind'] == 'title' else 'End of lecture', F['title'], X1 - X0)
        y = 250 - len(lines) * 30
        for ln in lines:
            draw.text((X0, y), ln, font=F['title'], fill=lay.primary)
            y += lh(F['title'])
        draw.rectangle([X0, y + 12, X0 + 140, y + 18], fill=lay.accent)
        sub = plain(lay.plan['subject']) if slide['kind'] == 'title' else 'Review the summary and test yourself with the questions in your notes.'
        for ln in wrap(draw, sub, F['sub'], X1 - X0):
            y += lh(F['sub'])
            draw.text((X0, y + 20), ln, font=F['sub'], fill=(90, 70, 70))
        draw.text((X0, 590), 'AI-narrated self-study lecture', font=F['small'], fill=(120, 100, 100))
    else:
        lay.frame(img, draw, slide['heading'], n, total)
        lay.draw_items(img, draw, slide['items'])
    img.save(path, optimize=True)


# ---------------------------------------------------------------- voice + encode
def synth(voice, cfg, text, path, pad=0.7):
    text = speakable(text)
    with wave.open(path, 'wb') as wf:
        if text:
            voice.synthesize_wav(text, wf, syn_config=cfg)
        else:
            wf.setnchannels(1)
            wf.setsampwidth(2)
            wf.setframerate(voice.config.sample_rate)
    # add a short pause after each slide
    with wave.open(path, 'rb') as rf:
        params = rf.getparams()
        frames = rf.readframes(rf.getnframes())
    silence = b'\x00\x00' * int(params.framerate * pad) * params.nchannels
    with wave.open(path, 'wb') as wf:
        wf.setparams(params)
        wf.writeframes(frames + silence)
    return (len(frames) + len(silence)) / (params.sampwidth * params.nchannels * params.framerate), params


def main():
    plan = json.load(open(sys.argv[1], encoding='utf-8'))
    out = plan['out']
    os.makedirs(out, exist_ok=True)
    lay = Layout(plan)
    slides = paginate(lay, plan)
    voice = PiperVoice.load(plan['voice'])
    cfg = SynthesisConfig(length_scale=float(plan.get('pace', 1.08)))
    total = len(slides)
    durations, params = [], None
    for i, s in enumerate(slides, 1):
        render(lay, s, i, total, os.path.join(out, f's{i:03d}.png'))
        d, params = synth(voice, cfg, s['speech'], os.path.join(out, f'a{i:03d}.wav'))
        durations.append(d)

    allwav = os.path.join(out, 'all.wav')
    with wave.open(allwav, 'wb') as wf:
        wf.setparams(params)
        for i in range(1, total + 1):
            with wave.open(os.path.join(out, f'a{i:03d}.wav'), 'rb') as rf:
                wf.writeframes(rf.readframes(rf.getnframes()))

    with open(os.path.join(out, 'slides.txt'), 'w', encoding='utf-8') as f:
        for i, d in enumerate(durations, 1):
            f.write(f"file 's{i:03d}.png'\nduration {d:.3f}\n")
        f.write(f"file 's{total:03d}.png'\n")

    title = plain(plan['unit'])
    q = ['-hide_banner', '-loglevel', 'error', '-y']
    subprocess.run(['ffmpeg', *q, '-i', allwav, '-ac', '1', '-codec:a', 'libmp3lame', '-b:a', '48k',
                    '-metadata', f'title={title}', '-metadata', f"album={plain(plan['subject'])}", '-metadata', f"artist={plan['org']}",
                    os.path.join(out, 'audio.mp3')], check=True)
    subprocess.run(['ffmpeg', *q, '-f', 'concat', '-safe', '0', '-i', os.path.join(out, 'slides.txt'), '-i', allwav,
                    '-threads', '2', '-c:v', 'libx264', '-preset', 'veryfast', '-tune', 'stillimage', '-crf', '30', '-pix_fmt', 'yuv420p',
                    '-r', '5', '-g', '50', '-c:a', 'aac', '-b:a', '64k', '-ac', '1', '-shortest', '-movflags', '+faststart',
                    '-metadata', f'title={title}', os.path.join(out, 'video.mp4')], check=True)
    Image.open(os.path.join(out, 's001.png')).convert('RGB').save(os.path.join(out, 'poster.jpg'), quality=82)

    for name in os.listdir(out):
        if re.match(r'^(s\d{3}\.png|a\d{3}\.wav|all\.wav|slides\.txt)$', name):
            os.remove(os.path.join(out, name))
    print(json.dumps({'audio_sec': round(sum(durations)), 'slides': total}))


if __name__ == '__main__':
    main()
