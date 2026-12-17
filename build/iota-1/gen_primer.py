import json, sys
reg = json.load(open([a for a in sys.argv[1:] if not a.startswith('--')][0], encoding='utf-8'))
groups = {}
for c in reg['concepts']:
    groups.setdefault(c['kind'], []).append(c['code'])
order = [('party', 'parties'), ('action', 'actions'), ('thing', 'things'), ('state', 'states'), ('quality', 'qualities'), ('time', 'times'), ('flag', 'flags (+code)'), ('error', 'error codes (ERR head)')]
codes = '\n'.join(f'{label}: ' + ' '.join(groups[k]) for k, label in order)
units = ' '.join(u['code'] for u in reg['units'])
roles = ' '.join(r['code'] for r in reg['roles'])
acts = ' '.join(a['code'] for a in reg['acts'])
primer = f"""IOTA-1 (ɩ≃1) {reg['spec']} — agent primer, revision 2 (2026-12-16)
Source: https://justaniota.com/en-us/specification/iota-1/ . Status: alpha, may change.
Registry: {reg['id']} https://justaniota.com/iota-1/core-registry.json

IOTA-1 is a compact, exact message format for agents. One message is one line.

LINE
ɩ1 ACT head object role value key=value +flag ACT ... | field=value ...
- The marker ɩ1 (U+0269 then 1) starts a line. Inside a channel opened with HI you may leave it out.
- Every act word starts a statement. Acts: {acts}
- head: what the statement is about. A registry code, an identifier, "text", $alias or ^ref. !head negates.
- object: an optional second bare value.
- Role words are reserved; write "role value": {roles}
- Any other key: key=value. Flags: +code.
- Optional header after " | ": id re from to t v reg lvl dg tp hop. Most lines need none (rule 7).

VALUES
code        lowercase registry code: review human fail. x.name = session concept, ns.name = code from a declared registry
identifier  feature-x PR-412 Ana release-2.4 https://example.com/a (bare when it has a capital letter or - / : @)
            #q3 #test_login_timeout #sales_q3.csv #2026 (# in front of anything else: a word of lowercase
            letters, digits, _ and one dot reads as a code, a number as a number). # is always allowed.
"text"      JSON string rules, any language, kept exactly
number      3 -2 0.92 (plain decimal: no exponent, no trailing zeros)
quantity    30s 250ms 5min 2h 3d 62% 12.5usd 2gb 400tok (units: {units})
date, time  2026-12-20 2026-12-20T17:00Z 17:00Z (give a zone)
range       1..5 2026-12-21..2026-12-24 2026-12-21T10:00Z..12:00Z
list        a,b,c (no spaces)
nested      (result of check)
$alias      after DEF $name value
^ref        a message id
?           the slot an ASK wants filled (ASK only)
true false

ACTS
HI    open: "ɩ1 HI | v={reg['spec']}" (optional lvl=line,json,text reg=core@1). v= goes on HI only, never on other lines.
      Put your first request on the same line. Reply "HI" to accept (with your answer on the same line), or HI with your own lvl=.
ASK   question; ? marks the slot, no ? means yes/no. Answer with INF.
REQ   request an action. Answer ACC or REJ, later DONE or ERR; DONE alone if you finish at once.
INF   state a fact or status.       PRO  propose; answer ACC or REJ.
ACC   accept.  REJ  reject (add because).  ACK  received only.  DONE  completed; put the results on it.
ERR   error; the head is an error code: ERR unknown_concept is "triage"
CAN   cancel a request: CAN ^m3.   BYE  close the session.
DEF   DEF $j job-4821   or   DEF x.triage "sort new issues by urgency"

RULES
1. A message without re= answers the other side's latest message.
2. Never guess an unknown code. Reply ERR unknown_concept is "the-code".
3. Copy every literal exactly: identifiers, numbers, quantities, dates, times, text.
4. If you fall back from the line to JSON, add dg=reason. Never downgrade silently.
5. Use the fewest messages and statements that carry the meaning. Ask for everything you need in one message;
   answer everything asked, with causes, figures and links, in one message. No pleasantries.
6. A line is UTF-8 NFC, at most 4096 bytes, 32 statements, frames nested 4 deep.
7. Leave out id= and re= unless you point back to a message that is not the latest. After HI, leave out ɩ1, v= and reg=.
8. DEF pays off only for a name you use three times or more. Otherwise write the name as "text" or with codes.
9. Only the side that opened the session ends it: end your last line with BYE.

JSON FORM (L1), lossless
{{"iota":1,"msg":[{{"act":"REQ","head":"review","obj":"result","by":"human"}}],"id":"m1"}}
Codes are strings; other values are {{"id":..}} {{"text":..}} {{"qty":30,"unit":"s"}} {{"time":..}} {{"range":[a,b]}} {{"alias":..}} {{"ref":..}}; ? is null; nested frames have "head"; flags are "flags":[..]; other keys go in "ext":{{..}}.

EXAMPLES
ɩ1 HI REQ run test in feature-x REQ report fail to me due 17:00Z ASK fail because ? | v={reg['spec']}
HI DONE test in feature-x n 120 INF fail is #test_login_timeout because (time of auth-service is 31s max 30s)
INF fail of #test_vat because (total is 9.99usd expected=10usd)
REQ summarize #sales_q3.csv as doc
DONE summarize is https://docs.example.com/d/91 INF "median order value" is 41.5usd
REQ set limit of time to 45s in (config of staging) REQ retry fail
PRO meeting at 2026-12-23T15:00Z len=30min
INF Ana is available at 2026-12-21T10:00Z..12:00Z
ERR unknown_concept is "triage"

CORE CODES ({reg['id']}; definitions in the registry JSON)
{codes}
"""

# Draft primer for 1.0.0-alpha.3.m1 (unpublished): written only with --candidate, to its own
# file, so the published primer.txt never changes. Budget: at most about 600 o200k tokens
# (measured by build/agent-test-kit-r4/measure.mjs). The primer explains m1 to models in
# English; its example message is m1, follows the language cycle it teaches, and must pass the
# TABOO-03 check (build/iota-1/m1/taboo03.py). The cycle is the measured choice recorded in
# build/agent-test-kit-r4/render.mjs (POLICY). The example shares no scenario, name or literal
# with the kit tasks.
CANDIDATE = '1.0.0-alpha.3.m1'
cand_primer = f"""IOTA-1 {CANDIDATE} DRAFT primer (unpublished, for tests only)
m1 is a machine code for passing reasoning between agents. It is not a human language: signs carry the structure, and content words rotate through many languages. Names, numbers and quoted text stay exactly as given.

ONE ITEM PER LINE, starting with a sign:
⇒ conclusion   • observed fact   ◇ premise not checked   ¬ ruled out (with the reason)
¿ open question   → step or request   ✓ done   ‼ error   · note
A lowercase letter right after the sign labels the item: •b. At the end of a line, ←bc means the item rests on b and c (reasons, or steps that come first). Label only what you cite; a label may be cited before it appears.
CONFIDENCE: @70 after a value or a conclusion = 70% sure. Rivals: x @70, y @20. No @ = held as fact.
RELATIONS: < before  > after, since  ≤ at most  ≥ at least  ↑ raise to  ↓ lower to  ≈ about  × times  / per  → to  Σ total  ✓ ok
VALUES: 14 0.5 40% 14min 3h 2d 12usd 2gb 6x 08:10Z 2026-11-02 10..20min 30/h 15%/mo. Units: {units}. A token that starts with a digit must be one of these; quote anything else: "v2.1".
WORDS: never English. Take each new content word from the next language of this cycle, then start over: español, русский, Deutsch, Türkçe, Indonesia, 한국어, polski, Nederlands. A word that comes back keeps its first form. If a word is also English, use the next language.
ORDER: conclusion first, then support, ruled-out options, premises, open questions, steps. No greetings; do not restate the question.
Optional first line: ɩ1 id=m2 re=m1 (only to point at other messages).

EXAMPLE (why a school bus runs late)
⇒ causa задержка: Baustelle @70, şoför değişimi @20 ←bc
•b bus-12 задержка 14min ×9
•c Elm-St Baustelle > 2026-11-02
¬ 타이어 펑크: bus-12 kontrola ✓
◇ dienstregeling igual
¿q bus-7 тоже задержка
→s bus-12 güzergah → Oak-St ←q
→ orang tua 알림 < 2026-11-09 ←s
"""
if '--candidate' in sys.argv:
    out = [a for a in sys.argv[1:] if not a.startswith('--')][1]
    open(out, 'w', encoding='utf-8').write(cand_primer)
    sys.exit(0)
open([a for a in sys.argv[1:] if not a.startswith('--')][1], 'w', encoding='utf-8').write(primer)
