"""TABOO-03 check: does a message read as a human language?

Usage:  python3 build/iota-1/m1/taboo03.py FILE.json   (a list of {"text": ...} or of strings)
        python3 build/iota-1/m1/taboo03.py --text "message"
Needs:  pip install "wordfreq[cjk]"

Method (draft, 2026-12-16). Content words are the space-separated pieces that contain a letter,
after removing exact data: quoted text, anything with a digit, names joined with - _ . / : @,
and single letters (labels). Runs of CJK characters are split into words by wordfreq's own
tokenizer. A word counts for a language when its Zipf frequency there is at least 3.0 (about
one use per million words), so one word can count for several languages. The share of a
language is the fraction of content words that count for it. A message passes when no
language reaches MAX_SHARE and English stays at or below MAX_SHARE too.
"""
import json, re, sys
from wordfreq import zipf_frequency, tokenize

LANGS = ['en', 'zh', 'ja', 'ko', 'ru', 'uk', 'de', 'fr', 'es', 'pt', 'it', 'nl', 'pl', 'sv', 'tr', 'el', 'ar', 'he', 'hi', 'vi', 'id']
MIN_ZIPF = 3.0
MAX_SHARE = 1 / 3
DATA = re.compile(r'\d|[A-Za-z0-9][-_./:@][A-Za-z0-9]')
LETTER = re.compile(r'[^\W\d_]', re.UNICODE)
CJK = re.compile(r'[\u3040-\u30ff\u3400-\u9fff\uac00-\ud7af]')


RUNS = re.compile(r'[\u3040-\u30ff\u3400-\u9fff]+|[\uac00-\ud7af]+|[^\W\d_\u3040-\u30ff\u3400-\u9fff\uac00-\ud7af]+', re.UNICODE)
KANA = re.compile(r'[\u3040-\u30ff]')


def content_words(text):
    """Content words of a message, exact data removed (see the module notes)."""
    text = re.sub(r'"(?:[^"\\]|\\.)*"', ' ', text)
    words = []
    for piece in text.split():
        piece = piece.strip('.,;:!?()[]{}')
        if not LETTER.search(piece) or DATA.search(piece) or piece[0] in '←@':
            continue
        for run in RUNS.findall(piece):
            if CJK.search(run) and not re.match(r'[\uac00-\ud7af]', run):
                lang = 'ja' if KANA.search(run) else 'zh'
                words.extend(t for t in tokenize(run, lang) if LETTER.search(t))
            elif len(run) > 1:
                words.append(run.lower())
    return words


def shares(text):
    words = content_words(text)
    if not words:
        return {'words': 0, 'max_lang': None, 'max_share': 0.0, 'en_share': 0.0, 'pass': True}
    count = {l: 0 for l in LANGS}
    for w in words:
        for l in LANGS:
            if zipf_frequency(w, l) >= MIN_ZIPF:
                count[l] += 1
    top = max(LANGS, key=lambda l: count[l])
    share = {l: count[l] / len(words) for l in LANGS}
    return {'words': len(words), 'max_lang': top, 'max_share': round(share[top], 3), 'en_share': round(share['en'], 3),
            'pass': share[top] <= MAX_SHARE}


if __name__ == '__main__':
    if sys.argv[1:2] == ['--text']:
        print(json.dumps(shares(sys.argv[2]), ensure_ascii=False))
        sys.exit(0)
    items = json.load(open(sys.argv[1], encoding='utf-8'))
    bad = 0
    for it in items:
        text = it if isinstance(it, str) else it['text']
        r = shares(text)
        if not r['pass']:
            bad += 1
        print(json.dumps({**({k: v for k, v in it.items() if k != 'text'} if isinstance(it, dict) else {}), **r}, ensure_ascii=False))
    sys.exit(1 if bad else 0)
