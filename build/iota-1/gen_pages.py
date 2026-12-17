# Generates the IOTA-1 1.0.0-alpha.2 specification page records as PHP and splices
# them into content/pages.php. Numbers come from the published benchmark and vectors.
import json, re, sys
SITE = sys.argv[1]
reg = json.load(open(f'{SITE}/iota-1/core-registry.json', encoding='utf-8'))
bench = json.load(open(f'{SITE}/iota-1/benchmark.json', encoding='utf-8'))
vec = json.load(open(f'{SITE}/iota-1/vectors.json', encoding='utf-8'))
AT = json.load(open(f'{SITE}/iota-1/agent-test-1.json', encoding='utf-8'))
ATC = {c['task']: c for c in AT['comparison']}
ATG = {(g['task'], g['arm']): g for g in AT['groups']}
AT_MORE = sorted(-c['saving'] * 100 for c in AT['comparison'])
def p1(x):
    return f'{round(x, 1):g}%'
S = bench['summary']; O = S['o200k_base']; C = S['cl100k_base']; B = S['bytes']
NV = len(vec['vectors'])
kinds = {}
for v in vec['vectors']:
    kinds[v['kind']] = kinds.get(v['kind'], 0) + 1
counts = {}
for c in reg['concepts']:
    counts[c['kind']] = counts.get(c['kind'], 0) + 1
NC = len(reg['concepts'])
GLYPHS = sum(1 for c in reg['concepts'] if 'glyph' in c)
def pct(x):
    return f'{abs(x):g}%'

def php(v, ind=1):
    t = '\t' * ind
    if isinstance(v, str):
        return "'" + v.replace('\\', '\\\\').replace("'", "\\'") + "'"
    if isinstance(v, bool):
        return 'true' if v else 'false'
    if isinstance(v, int):
        return str(v)
    if isinstance(v, list):
        if not v:
            return '[]'
        return '[\n' + ''.join(f'{t}\t{php(x, ind + 1)},\n' for x in v) + f'{t}]'
    if isinstance(v, dict):
        return '[\n' + ''.join(f"{t}\t{php(k)} => {php(x, ind + 1)},\n" for k, x in v.items()) + f'{t}]'
    raise TypeError(type(v))

def table(head, rows, code=(0,)):
    return {'head': head, 'rows': rows, 'code': list(code)}

roles = reg['roles']; acts = reg['acts']
ERRS = [c for c in reg['concepts'] if c['kind'] == 'error']
FILES = [
    ['primer.txt', '/iota-1/primer.txt', 'Everything an agent needs to speak IOTA-1, in about 1,700 tokens (revision 2). Paste it into the agent\'s instructions.'],
    ['core-registry.json', '/iota-1/core-registry.json', f'Registry core@1: {NC} concepts, 13 acts, 25 roles, {len(reg["units"])} units, header fields, warnings, limits.'],
    ['envelope.schema.json', '/iota-1/envelope.schema.json', 'JSON Schema (2020-12) for the L1 envelope.'],
    ['vectors.json', '/iota-1/vectors.json', f'{NV} conformance vectors with expected lines, JSON, digests, glosses and error codes.'],
    ['iota1.js', '/iota-1/iota1.js', 'Reference implementation for browsers and Node, with a command line. No dependencies.'],
    ['benchmark.json', '/iota-1/benchmark.json', 'Measured token and byte counts for every benchmark message.'],
    ['benchmark-corpus.json', '/iota-1/benchmark-corpus.json', 'The benchmark conversations.'],
    ['benchmark.mjs', '/iota-1/benchmark.mjs', 'The script that produced benchmark.json.'],
    ['index.json', '/iota-1/index.json', 'Machine index of these files with sizes and SHA-256 digests.'],
    ['agent-test-1.json', '/iota-1/agent-test-1.json', 'Agent test 1: conditions, scores, where the tokens went, every invalid line and all 30 transcripts.'],
]
STATUS = 'Alpha. IOTA-1 version 1.0.0-alpha.2, published 2026-12-16 by JustAnIota.com. It is not an adopted standard, and any part may change before 1.0.0. Test it, build on it, and send findings through the contact page.'
BENEFIT = (f'In the published benchmark ({bench["messages"]} agent-to-agent messages in three conversations), IOTA-1 lines used '
           f'{pct(O["line_session_vs_json_pct"])} fewer tokens than the same messages as minified JSON and {pct(B["line_session_vs_english_pct"])} fewer bytes than concise English. '
           f'Against concise English the token count was close: {pct(O["line_after_hi_vs_english_pct"])} fewer once a session was open, '
           f'{pct(O["line_session_vs_english_pct"])} more when the two HI messages that open each session are counted (o200k_base tokenizer). '
           f'Those lines were written by JustAnIota. In the first agent test ({AT["date"]}, Claude Opus 5.5 on both sides, {AT["conditions"]["conversations"]} conversations), agents that wrote IOTA-1 themselves completed every task and kept every literal, '
           f'but used {p1(AT_MORE[0])} to {p1(AT_MORE[-1])} more tokens than the same agents in concise English. '
           f'Every line parses deterministically without a model call, at about {bench["parse"]["messages_per_second"]:,} messages per second on one thread.')

GRAMMAR = '''line     = [ "ɩ1" SP ] stmt *( SP stmt ) [ SP "|" 1*( SP field ) ]
stmt     = act [ SP frame ]                ; a new act word starts a new statement
act      = "HI" / "ASK" / "REQ" / "INF" / "PRO" / "ACC" / "REJ"
         / "ACK" / "DONE" / "ERR" / "CAN" / "DEF" / "BYE"
frame    = [ [ "!" ] head [ SP object ] ] *( SP part )
part     = role SP value / key "=" value / "+" code
role     = "of" / "is" / "by" / "to" / "from" / "in" / "at" / "with" / "via"
         / "as" / "for" / "about" / "if" / "because" / "before" / "after"
         / "due" / "eta" / "n" / "max" / "min" / "per" / "prog" / "pri" / "conf"
head     = code / ident / text / alias / ref
value    = item *( "," item )              ; a list has no spaces
item     = code / ident / text / number / quantity / time / range
         / alias / ref / "?" / "true" / "false" / "(" frame ")"
field    = fkey "=" fvalue                 ; id re from to t v reg lvl dg tp hop
code     = lower *( lower / digit / "_" ) [ "." lower *( lower / digit / "_" ) ]
ident    = "#" 1*idchar / bare-ident       ; bare: starts with a letter and has a
                                           ; capital, digit, "-", ".", "/", ":" or "@"
text     = JSON string
number   = [ "-" ] int [ "." 1*digit ]     ; must equal its shortest decimal form
quantity = number unit                     ; unit from the registry: 30s 62% 12.5usd
time     = date / date "T" clock [ zone ] / clock [ zone ]
range    = item ".." item
alias    = "$" code       ref = "^" msg-id'''

L1_EXAMPLE = '''{
  "iota": 1,
  "msg": [
    {"act": "REQ", "head": "run", "obj": "test", "in": {"id": "feature-x"}},
    {"act": "REQ", "head": "report", "obj": "fail", "to": "me", "due": {"time": "17:00Z"}}
  ],
  "id": "m1"
}'''

SESSION = '''ɩ1 HI | v=1.0.0-alpha.2
HI
REQ run test in feature-x REQ report fail to me due 17:00Z
ACC
DONE test in feature-x is fail n 3 INF fail is #test_login_timeout,#test_cache_eviction
ASK fail of #test_login_timeout because ?
INF fail because (time of auth-service is 31s max 30s)
BYE'''

pages = {}
pages['specification'] = {
    'id': 12,
    'title': 'Specification',
    'excerpt': 'IOTA-1 (ɩ≃1) 1.0.0-alpha.2: a compact, exact message format for AI agents, with its registry, schema, conformance vectors, benchmark and agent test kit.',
    'plain': 'These pages define IOTA-1, the compact line format AI agents use to send each other exact, structured messages, and everything needed to implement and test it.',
    'technical': 'Normative pages: IOTA-1 (grammar, envelope, sessions, errors), Registry, Schemas and Conformance. Informative pages: Examples, Approximation and Evidence, Benchmarks and the Agent Test Kit. Machine-readable files live under /iota-1/.',
    'deep': 'Status: alpha (1.0.0-alpha.2). Not an adopted standard; it may change without notice. IOTA-1 is published by JustAnIota.com and builds on UAI-1, which UAIX.org controls.',
    'sections': [
        {'title': 'Status', 'paragraphs': [STATUS]},
        {'title': 'Why IOTA-1', 'paragraphs': [BENEFIT]},
        {'title': 'Pages', 'links': [
            ['IOTA-1 (ɩ≃1) 1.0.0-alpha.2', 'page:specification/iota-1', 'The line, the JSON envelope, sessions, errors and limits. Normative.'],
            ['Registry', 'page:specification/registry', f'Registry core@1: the {NC} shared concept codes. Normative.'],
            ['Schemas', 'page:specification/schemas', 'The L1 JSON Schema and what it leaves to the validator. Normative.'],
            ['Conformance', 'page:specification/conformance', 'Producer, consumer, converter and validator classes and the vectors. Normative.'],
            ['Examples', 'page:specification/examples', 'Worked messages in all three levels. Informative.'],
            ['Approximation and Evidence', 'page:specification/approximation-and-evidence', 'How the English converter approximates, and the Protocol5 evidence vocabulary. Informative.'],
            ['Benchmarks', 'page:specification/benchmarks', 'Measured tokens and bytes against concise English and JSON. Informative.'],
            ['Agent Test Kit', 'page:specification/agent-test-kit', 'How to test IOTA-1 between two agents. Informative.'],
            ['UAI-1 Authority Boundary', 'page:specification/uai-1', 'How IOTA-1 relates to UAI-1, which UAIX.org controls.'],
        ]},
        {'title': 'Machine-readable files', 'links': [[f[0], f[1], f[2]] for f in FILES]},
    ],
}

pages['specification/iota-1'] = {
    'id': 56,
    'title': 'IOTA-1 (ɩ≃1) 1.0.0-alpha.2',
    'excerpt': 'The IOTA-1 compact message format: one line per message, acts and role words, exact typed literals, a lossless JSON form, sessions with stated downgrades, and error codes.',
    'plain': 'IOTA-1 lets AI agents send each other short, exact messages that any program can check. "ɩ1 REQ review result by human before release" is a complete IOTA-1 message.',
    'technical': 'A message is a line of statements. Each statement starts with an act (REQ, ASK, INF and ten more), then a head, an optional object, role-value pairs, key=value pairs and flags. Values are registry codes or exact literals. The same message has a lossless JSON form (L1) and a deterministic English or Chinese gloss (L2).',
    'deep': 'This page is normative for IOTA-1 1.0.0-alpha.2 except where a section says informative. The key words MUST, MUST NOT, SHOULD, SHOULD NOT and MAY are to be read as described in BCP 14 (RFC 2119, RFC 8174) when they appear in capitals. The reference implementation is iota1.js; where this page and the conformance vectors disagree, report it.',
    'sections': [
        {'title': 'Status', 'paragraphs': [STATUS]},
        {'title': 'Why compact lines (informative)', 'paragraphs': [
            'Agents that hand work to each other in prose spend tokens on grammar, repeat context, and give programs nothing to check. Agents that hand work over in JSON are exact but pay for field names and punctuation on every message. IOTA-1 aims to keep JSON-level structure at the token cost of concise English. Lines written with care reach that; agents writing IOTA-1 for the first time did not yet (see the Agent Test Kit page).',
            BENEFIT,
        ], 'links': [['Benchmark method and per-message numbers', 'page:specification/benchmarks']]},
        {'title': 'The line (normative)', 'paragraphs': [
            'A message MUST be one line of UTF-8 text in Unicode NFC. It starts with the marker ɩ1 (U+0269 followed by the digit 1). Inside a channel opened with HI the marker MAY be omitted; the canonical form always includes it.',
            'Each act word starts a new statement; there is no separator. After the act comes the head (what the statement is about), an optional object, then any number of role-value pairs, key=value pairs and +flags. ! before the head negates it. Header fields follow " | ".',
            'Role words are reserved and MUST be written "role value", never "role=value". Any other key MUST use key=value. Within one frame a role or key MUST NOT repeat; use a list instead (by human,agent).',
        ], 'code': GRAMMAR, 'code_lang': 'abnf'},
        {'title': 'Acts (normative)', 'table': table(['Act', 'Meaning', 'Expected answer'], [
            ['HI', 'Open a session; state version, levels and registries.', 'HI'],
            ['ASK', 'Ask; ? marks the slot to fill, no ? means yes or no.', 'INF'],
            ['REQ', 'Request an action.', 'ACC or REJ, then DONE or ERR'],
            ['INF', 'State a fact or status.', 'none'],
            ['PRO', 'Propose a plan, value or option.', 'ACC or REJ'],
            ['ACC', 'Accept a request or proposal and commit to it.', 'none'],
            ['REJ', 'Decline, usually with because.', 'none'],
            ['ACK', 'Confirm receipt only; no commitment.', 'none'],
            ['DONE', 'Report that a request was carried out, with results.', 'none'],
            ['ERR', 'Report an error; the head MUST be an error code.', 'none'],
            ['CAN', 'Withdraw an earlier request or proposal.', 'ACK'],
            ['DEF', 'Define a session alias ($name) or session concept (x.name).', 'none'],
            ['BYE', 'Close the session; aliases and session concepts end.', 'none'],
        ])},
        {'title': 'Role words (normative)', 'paragraphs': ['Roles appear in this order in the canonical form.'],
         'table': table(['Role', 'Meaning', 'English gloss'], [[r['code'], r['gloss'], r['en_t'].replace('{}', '…')] for r in roles])},
        {'title': 'Values (normative)', 'table': table(['Kind', 'In the line', 'In L1 JSON', 'Rule'], [
            ['code', 'review', '"review"', 'A registry concept code; x.name for session concepts, ns.name for codes from a declared registry.'],
            ['identifier', 'feature-x  PR-412  Ana  #q3  #sales_q3.csv', '{"id":"feature-x"}', 'A word that starts with a letter and is lowercase letters, digits and _ with at most one dot before a letter is a code (review, q3, x.triage, sales_q3.csv). Any other word that starts with a letter and is not a number, quantity or time is a bare identifier (feature-x, PR-412, Ana, release-2.4). An identifier that would read as a code or a number MUST carry # (#q3, #sales_q3.csv, #2026); # is always allowed. Kept exactly.'],
            ['text', '"Grüße, \\"quoted\\""', '{"text":"Grüße, \\"quoted\\""}', 'JSON string rules; any language; kept exactly.'],
            ['number', '3  -2  0.92', '3', 'Plain decimal equal to its shortest form: no exponent, no trailing zeros, no -0. NaN and Infinity do not exist.'],
            ['quantity', '30s  62%  12.5usd', '{"qty":30,"unit":"s"}', 'Number plus a registry unit.'],
            ['date, time', '2026-12-20  2026-12-20T17:00Z  17:00Z', '{"time":"17:00Z"}', 'RFC 3339 forms. Times SHOULD carry a zone.'],
            ['range', '1..5  2026-12-21T10:00Z..12:00Z', '{"range":[1,5]}', 'Both ends the same kind; a date-time may end at a time on the same day.'],
            ['list', 'Ana,Ben', '[{"id":"Ana"},{"id":"Ben"}]', 'Two or more items, no spaces, no nested lists.'],
            ['nested frame', '(result of check)', '{"head":"result","of":"check"}', 'A frame without an act; at most 4 deep.'],
            ['alias', '$j', '{"alias":"j"}', 'Defined earlier with DEF.'],
            ['reference', '^m3', '{"ref":"m3"}', 'The id of an earlier message.'],
            ['slot', '?', 'null', 'Only in ASK.'],
            ['boolean', 'true  false', 'true', ''],
        ], code=(1, 2))},
        {'title': 'Header fields (normative)', 'table': table(['Field', 'Meaning'], [[m['code'], m['gloss']] for m in reg['meta']])},
        {'title': 'The JSON envelope, L1 (normative)', 'paragraphs': [
            'Every line has exactly one L1 envelope and every L1 envelope has exactly one canonical line. "iota" is 1; "msg" holds the statements in order; header fields sit beside it. A statement holds "act", then "head", "neg" (true or absent), "obj", the role keys, "ext" for key=value pairs and "flags" as a sorted list.',
            'Converters MUST convert L0 to L1 and back without loss. A plain JSON string is always a registry code; other literals use the typed objects shown above.',
        ], 'code': L1_EXAMPLE, 'code_lang': 'json'},
        {'title': 'Canonical form and digest (normative)', 'items': [
            'Canonical line: marker, single spaces, statements in order, object after the head, roles in the order of the role table, then extension keys and flags each sorted by code point, then header fields in the order id re from to t v reg lvl dg tp hop.',
            'Identifiers drop # when the bare word can only be read as an identifier; numbers keep their shortest decimal form; text uses minimal JSON escaping; the whole line is NFC.',
            'Digest: "sha256:" followed by the SHA-256 of the RFC 8785 (JSON Canonicalization Scheme) form of the L1 envelope.',
            'Two messages are the same message exactly when their digests are equal.',
        ]},
        {'title': 'The gloss, L2 (normative)', 'paragraphs': [
            'L2 is a deterministic natural-language rendering of L1 for people and for peers that read no IOTA-1. It uses the registry labels and role templates for the locale (en-US and zh-CN in core@1) and MUST copy every literal exactly. L2 is a view: it is never parsed back.',
        ], 'code': 'ɩ1 REQ review result by human before release\nRequest: review result by human before release.\n请求：审查结果，由人类，在发布之前。'},
        {'title': 'Sessions (normative)', 'items': [
            'The first HI MUST carry v= and MAY carry lvl= (default line,json) and reg= (default core@1). The answer is HI with no fields to accept, or HI with the version, levels and registries it accepts, which MUST be a subset of the offer.',
            'Peers then use the highest agreed level: line, then json, then text. A message at a lower level than agreed MUST carry dg= with a reason code. Downgrades are never silent.',
            'A message without re= answers the other side\'s latest message. Use re= only to answer something older.',
            'DEF $name value binds an alias; DEF x.name "gloss" defines a session concept. Both last until redefined or BYE. Using either before DEF is an error.',
            'A receiver MUST NOT guess an unknown code. It answers ERR unknown_concept is "the-code", or the matching error.',
            'Message ids are unique within a session. ^id refers to an earlier message.',
        ], 'code': SESSION},
        {'title': 'Errors and warnings (normative)', 'paragraphs': ['Error codes are registry concepts and can be sent as the head of ERR. Warnings never make a message invalid.'],
         'table': table(['Code', 'Kind', 'Meaning'], [[c['code'], 'error', c['gloss']] for c in ERRS] + [[w['code'], 'warning', w['gloss']] for w in reg['warnings']])},
        {'title': 'Limits and Unicode (normative)', 'items': [
            f'A line holds at most {reg["limits"]["line_bytes"]} bytes, {reg["limits"]["statements"]} statements and frames nested {reg["limits"]["depth"]} deep; a list holds at most {reg["limits"]["list_items"]} items. Exceeding a limit is too_big.',
            'Outside text literals a line is ASCII apart from the marker. Text literals may hold any Unicode; private-use characters, bidirectional controls and invisible characters raise warnings.',
            'Unicode carries the text. Meaning comes from the registry, the grammar and validation, never from glyph appearance or code point numbers.',
        ]},
        {'title': 'Conformance (normative)', 'paragraphs': ['Implementations claim one or more classes (producer, consumer, converter, validator) at a level (core, compact, session) and pass the conformance vectors for that class.'],
         'links': [['Conformance classes and vectors', 'page:specification/conformance']]},
        {'title': 'Relation to other work (informative)', 'items': [
            'UAI-1 belongs to UAIX.org. An IOTA-1 message may travel as the payload of a UAI-1 exchange; IOTA-1 validation says nothing about UAI-1 conformance.',
            'IOTA-1 is a symbolic control-plane format. Latent or vector payloads are outside alpha 2; a future profile may attach them by digest, and the exact statements in the line always win over any attachment.',
            'The approximate English converter on this site is a tool, not part of the format.',
        ]},
        {'title': 'Not goals (informative)', 'items': [
            'Exact translation of arbitrary prose.',
            'A universal language or a replacement for human languages.',
            'Meaning carried by glyphs, emoji, code point numbers, embeddings or hashes.',
            'Hidden dictionaries: every code is public in the registry.',
        ]},
        {'title': 'Files', 'links': [[f[0], f[1], f[2]] for f in FILES[:5]]},
    ],
    'components': ['semantic-unit-converter'],
}

pages['specification/uai-1'] = {
    'id': 58,
    'title': 'UAI-1 Authority Boundary',
    'excerpt': 'How IOTA-1 relates to UAI-1, which UAIX.org controls.',
    'plain': 'UAI-1 belongs to UAIX.org. IOTA-1 is JustAnIota\'s compact message format and can travel inside UAI-1 exchanges, but JustAnIota does not define, own or certify UAI-1.',
    'technical': 'IOTA-1 defines the line, the L1 envelope, the registry and the validator rules published on this site. When a UAI-1 exchange carries an IOTA-1 message, UAI-1 governs the outer exchange and IOTA-1 governs the message.',
    'deep': 'Passing the IOTA-1 validator or the IOTA-1 conformance vectors is not UAI-1 conformance. For UAI-1 itself, read UAIX.org.',
    'sections': [
        {'title': 'Who owns what', 'items': [
            'JustAnIota.com: the IOTA-1 format, registry core@1, schemas, vectors, reference implementation, benchmark and tools.',
            'UAIX.org: the UAI-1 protocol, its specification, conformance language and governance.',
        ]},
    ],
}

pages['specification/approximation-and-evidence'] = {
    'id': 60,
    'title': 'Approximation and Evidence',
    'excerpt': 'How the English-to-IOTA-1 converter approximates, how it reports what it could not match, and the Protocol5 evidence vocabulary.',
    'plain': 'IOTA-1 lines are exact. Turning free English into a line is not: the converter on this site makes a best guess and shows what it could not match.',
    'technical': 'The converter keeps literals exactly (numbers, quantities, dates, times, identifiers, quoted text, URLs), matches registry phrases longest first, picks the act from the sentence form, and puts unmatched words in rest="..." so nothing disappears silently. It reports a coverage score.',
    'deep': 'Conversion from prose is informative tooling, not part of IOTA-1 conformance. Agents that speak IOTA-1 write lines directly; the converter helps people see what a line would look like.',
    'sections': [
        {'title': 'How the converter works', 'items': [
            'Normalize the input to NFC and split it into sentences.',
            'Take exact literals first: quoted text, URLs, dates and times (5pm becomes 17:00), quantities (30 seconds becomes 30s), names with digits or hyphens (job 4821 becomes job-4821).',
            'Match registry labels and synonyms longest first, then simple word forms (failed matches fail).',
            'Choose the act from the sentence: questions become ASK, imperatives REQ, "let\'s" PRO, "ok" ACC, "no" REJ, "done" DONE, statements INF.',
            'Assign head, object and roles from the order of the words and the role words found (by, to, before, due ...). A clause starting with "and" plus an action becomes a new statement.',
            'Put unmatched words in rest="..." and report coverage = matched words ÷ content words.',
        ]},
        {'title': 'Review rule', 'items': [
            'A converted line is a candidate. Read its gloss before sending it.',
            'Low coverage means the registry lacks the words: use text literals, DEF a session concept, or propose a registry addition.',
            'The glyph view (codes shown as their registry glyphs) is for people only; the line always uses codes.',
        ]},
        {'title': 'Protocol5 evidence vocabulary', 'paragraphs': ['Protocol5.com runs the separate .NET experiment in approximate retrieval over public Unicode symbols. Its results use these terms, which JustAnIota keeps as evidence vocabulary.'], 'items': [
            'Result modes: DatabaseOnly, CachedSemantic, Hybrid, AiAssisted, RoundTripApproximate.',
            'Evidence fields: segment trace (raw text, lookup key, match level), ranked alternatives and ranking lanes, vector coverage, unknown rate, live_ai_used, round-trip drift.',
            'Public Protocol5 endpoints are read-only; population happens in local tooling with recorded sources, models, dimensions and hashes.',
            'Approximate results say so, and low confidence shows as warnings or alternatives, never as certainty.',
        ]},
    ],
}

pages['specification/schemas'] = {
    'id': 78,
    'title': 'Schemas',
    'excerpt': 'The JSON Schema for the IOTA-1 L1 envelope, and the rules only the validator can check.',
    'plain': 'The schema lets any JSON tool check the shape of an IOTA-1 message in its JSON form.',
    'technical': 'envelope.schema.json (JSON Schema 2020-12) describes the L1 envelope: iota, msg, statements, frames, typed values, header fields and limits it can express. The reference validator adds the rules a schema cannot state.',
    'deep': 'Rules outside the schema: numbers equal to their shortest decimal form, dates that exist, nesting depth, codes present in the declared registries, ? only in ASK, alias and reference resolution, session negotiation and downgrades.',
    'sections': [
        {'title': 'Use it', 'code': 'python3 -m pip install jsonschema\npython3 -c "import json,jsonschema; jsonschema.validate(json.load(open(\'msg.json\')), json.load(open(\'envelope.schema.json\')))"\n\nnode iota1.js check \'{"iota":1,"msg":[{"act":"ACK"}]}\'', 'code_lang': 'sh'},
        {'title': 'Value objects', 'table': table(['Shape', 'Meaning'], [
            ['"review"', 'registry code'], ['{"id":"feature-x"}', 'identifier'], ['{"text":"…"}', 'exact text'],
            ['{"qty":30,"unit":"s"}', 'quantity'], ['{"time":"17:00Z"}', 'date or time'], ['{"range":[1,5]}', 'range'],
            ['{"alias":"j"}', 'session alias'], ['{"ref":"m3"}', 'message reference'], ['null', 'asked slot'],
            ['{"head":"result","of":"check"}', 'nested frame'],
        ])},
        {'title': 'Files', 'links': [FILES[2][:3], FILES[4][:3]]},
    ],
}

pages['specification/registry'] = {
    'id': 80,
    'title': 'Registry',
    'excerpt': f'Registry core@1: {NC} shared concept codes with English and Chinese labels, plus the acts, roles, units, header fields and warnings of IOTA-1.',
    'plain': 'The registry is the shared vocabulary. Both agents look up the same codes, so "review" means the same thing to each of them, whatever language their people speak.',
    'technical': f'core@1 lists each concept\'s code, kind, English and Chinese labels, definition, optional synonyms for converters and an optional display glyph. Kinds: ' + ', '.join(f'{k} {v}' for k, v in counts.items()) + f'. {GLYPHS} concepts have an assigned Unicode glyph for display.',
    'deep': 'Codes are never reused with a different meaning. New registry versions only add codes, so a message valid under core@1 stays valid under core@2. Retired codes stay listed as deprecated. Glyphs are display only; the line always uses codes.',
    'sections': [
        {'title': 'Concept kinds', 'table': table(['Kind', 'Codes', 'Examples'], [
            [k, str(v), ' '.join([c['code'] for c in reg['concepts'] if c['kind'] == k][:8])] for k, v in counts.items()
        ], code=(0, 2))},
        {'title': 'Beyond core@1', 'items': [
            'Session concepts: DEF x.triage "sort new issues by urgency" defines x.triage until BYE.',
            'Other registries: declare them with reg=core@1,acme@2 and use their codes as acme.rotate. Codes from undeclared namespaces are errors.',
            'Missing a common concept? Propose it through the contact page; additions arrive in the next registry version.',
        ]},
        {'title': 'Files', 'links': [FILES[1][:3]]},
    ],
    'components': ['registry-explorer'],
}

EX = [
    ('Request with a deadline', 'ɩ1 REQ run test in feature-x REQ report fail to me due 17:00Z', 'Run the test suite on branch feature-x and report failures to me by 17:00 UTC.'),
    ('Status question and answer', 'ɩ1 ASK status of job-4821 is ? | id=q1\nɩ1 INF job-4821 is running eta 17:30Z prog 62%', 'What is the status of job 4821? / Job 4821 is running, 62% done, expected at 17:30 UTC.'),
    ('Result report with exact names', 'ɩ1 DONE test in feature-x is fail n 3 INF fail is #test_login_timeout,#test_cache_eviction,#test_unicode_paths INF pass n 140', 'Tests finished: 140 passed, 3 failed: test_login_timeout, test_cache_eviction, test_unicode_paths.'),
    ('Cause, with numbers kept exact', 'ɩ1 INF fail because (time of auth-service is 31s max 30s)', 'It failed because the auth service took 31 seconds; the limit is 30 seconds.'),
    ('Negotiation', 'ɩ1 PRO meeting at 2026-12-23T15:00Z len=30min | id=c4\nɩ1 ACC for Ana\nɩ1 ACC for Ben REQ send meeting with link via email', 'I propose 2026-12-23 at 15:00 UTC for 30 minutes. / Accepted for Ana. / Accepted for Ben; send the invite with a video link.'),
    ('Ranges', 'ɩ1 INF Ana is available at 2026-12-21T10:00Z..12:00Z,2026-12-23T14:00Z..16:00Z', 'Ana is free on 2026-12-21 10:00-12:00 UTC and 2026-12-23 14:00-16:00 UTC.'),
    ('Session alias and concept', 'ɩ1 DEF $u https://docs.example.com/q3-board-report DEF x.triage "sort new issues by urgency"\nɩ1 REQ review $u REQ x.triage issue', 'Define a short name for a long URL and a session concept, then use both.'),
    ('Refusing to guess', 'ɩ1 REQ triage issue | id=m4\nɩ1 ERR unknown_concept is "triage" | re=m4', 'The receiver does not know "triage" and says so instead of guessing.'),
    ('Stated downgrade', '{"iota":1,"msg":[{"act":"DONE","head":"test","is":"fail","n":3}],"dg":"cannot"}', 'A peer that cannot produce the agreed line level sends JSON and says why.'),
]
pages['specification/examples'] = {
    'id': 82,
    'title': 'Examples',
    'excerpt': 'Worked IOTA-1 messages with the English they replace: requests, questions, reports, negotiation, ranges, aliases, errors and downgrades.',
    'plain': 'Each example shows an IOTA-1 line and the concise English it replaces. Paste any line into the Validator to see its JSON form, digest and gloss.',
    'technical': 'All examples are valid IOTA-1 1.0.0-alpha.2 and pass the reference validator. Lines without the marker would be valid inside a channel opened with HI.',
    'deep': 'The conformance vectors hold the exact expected JSON, digest and gloss for many of these forms.',
    'sections': [{'title': t, 'paragraphs': [en], 'code': line} for t, line, en in EX] + [
        {'title': 'Try them', 'links': [['Validator', 'page:tools/validator', 'Paste a line or JSON envelope.'], ['Conformance vectors', '/iota-1/vectors.json']]},
    ],
}

pages['specification/conformance'] = {
    'id': 100,
    'title': 'Conformance',
    'excerpt': f'IOTA-1 conformance classes and levels, and the {NV} vectors every implementation runs.',
    'plain': 'An implementation conforms when it passes the published vectors for what it claims to do.',
    'technical': f'Classes: producer, consumer, converter, validator. Levels: core (L1 JSON), compact (line and JSON), session (adds HI, DEF, references and downgrade rules). vectors.json holds {NV} cases: ' + ', '.join(f'{v} {k}' for k, v in kinds.items()) + '.',
    'deep': 'Before IOTA-1 leaves alpha, at least two independently written implementations must pass every vector and exchange messages with each other.',
    'sections': [
        {'title': 'Classes', 'table': table(['Class', 'MUST'], [
            ['producer', 'Emit lines or envelopes that validate against the declared registries; copy literals exactly; never emit a silent downgrade.'],
            ['consumer', 'Parse lines and envelopes, apply DEF, references and limits, and answer unknown codes with ERR instead of guessing.'],
            ['converter', 'Convert line to JSON and back without loss and produce the canonical line and digest.'],
            ['validator', 'Report the error and warning codes the vectors expect.'],
        ])},
        {'title': 'Levels', 'table': table(['Level', 'Covers'], [
            ['core', 'L1 JSON envelopes only.'], ['compact', 'L0 lines and L1 envelopes.'], ['session', 'Compact plus HI negotiation, DEF, references, implicit replies and stated downgrades.'],
        ])},
        {'title': 'Run the vectors', 'code': 'node iota1.js vectors vectors.json\n79 passed, 0 failed (IOTA-1 1.0.0-alpha.2, core@1)'.replace('79', str(NV)), 'code_lang': 'sh',
         'paragraphs': ['Each vector names its kind. parse: input line, expected canonical line, L1 JSON, digest and optionally gloss and warnings. json: L1 to line. error: the first error code. validate: all issue codes. session: issue codes per message, final level, resolved aliases.']},
        {'title': 'Claiming conformance', 'code': 'Conforms to IOTA-1 1.0.0-alpha.2\nClasses: producer, consumer\nLevel: session\nVectors: vectors.json for 1.0.0-alpha.2, all passed'},
        {'title': 'Files', 'links': [FILES[3][:3], FILES[4][:3], FILES[2][:3]]},
    ],
}

rows = []
for sc in bench['scenarios']:
    t = sc['totals']
    rows.append([sc['title'], str(sc['messages']), str(t['english']['o200k_base']), str(t['json']['o200k_base']), str(t['line_session']['o200k_base'])])
rows.append(['All', str(bench['messages']), str(O['english']), str(O['json']), str(O['line_session'])])
pages['specification/benchmarks'] = {
    'id': 102,
    'title': 'Benchmarks',
    'excerpt': f'Measured: in our benchmark, IOTA-1 lines use {pct(O["line_session_vs_json_pct"])} fewer tokens than minified JSON and about the same tokens as concise English. In the first agent test, agents used more tokens in IOTA-1 than in concise English.',
    'plain': f'We wrote {bench["messages"]} agent-to-agent messages three ways (concise English, minified JSON and IOTA-1) and counted tokens with two widely used tokenizers.',
    'technical': BENEFIT,
    'deep': 'Tokens were counted with js-tiktoken (cl100k_base and o200k_base). Other model families tokenize differently. The corpus was written by JustAnIota; the English is concise but natural, as a capable agent writes it. This benchmark measures size and parse cost, not task success: the agent test kit measures that.',
    'sections': [
        {'title': 'Totals', 'table': table(['Form', 'o200k_base tokens', 'cl100k_base tokens', 'UTF-8 bytes'], [
            ['Concise English', str(O['english']), str(C['english']), str(B['english'])],
            ['Minified JSON (L1)', str(O['json']), str(C['json']), str(B['json'])],
            ['IOTA-1 line, marker on every message', str(O['line_marked']), str(C['line_marked']), str(B['line_marked'])],
            ['IOTA-1 line in a session, HI included', str(O['line_session']), str(C['line_session']), str(B['line_session'])],
            ['IOTA-1 line in a session, after HI', str(O['line_after_hi']), str(C['line_after_hi']), str(B['line_after_hi'])],
        ], code=())},
        {'title': 'By conversation (o200k_base tokens)', 'table': table(['Conversation', 'Messages', 'English', 'JSON', 'IOTA-1 (HI included)'], rows, code=())},
        {'title': 'What the numbers mean', 'items': [
            f'Against JSON, the structured format agents use today, IOTA-1 saves {pct(O["line_session_vs_json_pct"])} of tokens and {pct(B["line_session_vs_json_pct"])} of bytes for the same information.',
            f'Against concise English, tokens are close in this benchmark: {pct(O["line_after_hi_vs_english_pct"])} fewer after the HI exchange and {pct(O["line_session_vs_english_pct"])} more with it. That is below the 15% bar our evaluation research sets for a token-only benefit.',
            f'These lines were written by JustAnIota. In the first agent test, agents writing their own IOTA-1 used {p1(AT_MORE[0])} to {p1(AT_MORE[-1])} more tokens than their own concise English, so a token saving over English is not shown. What IOTA-1 gives that English does not: a structure programs can check without a model call, a shared vocabulary across languages, and a lossless JSON form. Results and transcripts: Agent Test Kit page.',
            f'Parse cost: about {bench["parse"]["messages_per_second"]:,} messages per second on one thread ({bench["parse"]["runtime"]}).',
            'Where lines lost tokens: ISO date-times (about 12 tokens each), quoted text and nested lists. Where they won: acknowledgements, requests and results with many exact names.',
        ]},
        {'title': 'Reproduce', 'code': 'npm install js-tiktoken\nnode benchmark.mjs <folder with iota1.js and core-registry.json> benchmark-corpus.json', 'code_lang': 'sh',
         'links': [FILES[5][:3], FILES[6][:3], FILES[7][:3]]},
    ],
}

PROMPT = """You are agent {self}. You talk to agent {peer} only in IOTA-1 lines.
Rules: read the IOTA-1 primer below; send exactly one line per message; never
guess a code you do not know (answer ERR unknown_concept); copy every name,
number and time exactly; no prose. Only agent A ends the session: when the task
is complete, A ends its last line with BYE.
Task: {task}
--- IOTA-1 primer ---
{contents of https://justaniota.com/iota-1/primer.txt}"""
TASK_NAMES = {'ci-triage': 'CI triage', 'data-handoff': 'Data handoff', 'scheduling': 'Scheduling'}
def frac(task, arm, key):
    g = ATG[(task, arm)]
    return f"{round(g[key] * g['runs'])} of {g['runs']}"
AT_ROWS = []
for t in AT['conditions']['tasks']:
    c = ATC[t]; gi = ATG[(t, 'iota')]
    AT_ROWS.append([TASK_NAMES[t], f"{c['iota_mean']:g}", f"{c['english_mean']:g}", f"{p1(-c['saving'] * 100)} more", frac(t, 'iota', 'success_rate'), frac(t, 'english', 'success_rate'), f"{round(gi['valid_line_rate'] * 100)}%", 'yes' if c['meets_bar'] else 'no'])
PART_ROWS = [[TASK_NAMES[x['task']], f"{x['total']:g}", f"{x['header_fields']:g}", f"{x['markers']:g}", f"{x['def_statements']:g}", f"{x['rest']:g}", f"{ATC[x['task']]['english_mean']:g}"] for x in AT['iota_tokens_by_part']]
IL = AT['invalid_lines']; CA = IL['causes']
pages['specification/agent-test-kit'] = {
    'id': 104,
    'title': 'Agent Test Kit',
    'excerpt': 'How to test IOTA-1 between two AI agents, and the results of the first test: every task completed and every literal kept, at more tokens than concise English.',
    'plain': 'Give two agents the primer, give them a task, let them talk in IOTA-1, then run the same task in plain English and compare. The first test is published below with every transcript.',
    'technical': 'Each run records the transcript. node iota1.js session transcript.txt checks every line (valid rate, errors, downgrades). Score task success, exact-literal preservation, valid-line rate, turns and tokens for both arms.',
    'deep': 'A result counts as a benefit for a task class only if IOTA-1 uses at least 15% fewer tokens than the comparison arm with no loss in task success and every literal preserved. Results that miss the bar are published the same way.',
    'sections': [
        {'title': 'Setup', 'items': [
            'Two agents, A and B, on any models. Load primer.txt into both (about 1,700 tokens).',
            'Arm 1: they talk only in IOTA-1 lines. Arm 2: the same task in concise English. Optional arm 3: JSON messages.',
            'Same models, same task text, same number of runs per arm (at least 5; more for small differences). Only agent A ends the session.',
        ]},
        {'title': 'Agent instructions', 'code': PROMPT},
        {'title': 'Tasks', 'items': [
            'CI triage: A asks B to run tests on a branch, B reports named failures and a cause with numbers, A asks for a fix and a pull request.',
            'Data handoff: A asks B for a report on a file with specific metrics; B reports exact figures and a URL; A asks for edits.',
            'Scheduling: A and B negotiate a meeting from two calendars with time windows and agree on one slot.',
            'Your own: any multi-turn handoff with names, numbers, dates and at least one decision.',
        ]},
        {'title': 'Scoring', 'table': table(['Measure', 'How'], [
            ['task success', 'After the conversation each agent fills in a fixed questionnaire; every answer of both agents must match the facts.'],
            ['literal preservation', 'Share of names, numbers, quantities, dates and URLs that arrive exactly as sent.'],
            ['valid-line rate', 'node iota1.js session transcript.txt: lines that pass ÷ all lines.'],
            ['tokens', 'Sum over both agents\' messages with the same tokenizer for every arm.'],
            ['turns', 'Messages until the task is done.'],
        ], code=())},
        {'title': 'Check a transcript', 'code': 'node iota1.js session transcript.txt\n1 ok   line   ɩ1 HI | v=1.0.0-alpha.2\n2 ok   line   HI\n3 ok   line   REQ run test in feature-x', 'code_lang': 'sh'},
        {'title': f'Results: agent test 1 ({AT["date"]})', 'paragraphs': [
            f'Claude Opus 5.5 talked to Claude Opus 5.5: {AT["conditions"]["conversations"]} conversations, 5 per task in each arm, IOTA-1 {AT["iota"]["version"]} with primer revision 1. The test was run by a separate agent with a fixed kit and re-scored here with the same scorer; the digests of the kit, primer and prompts match. Tokens are o200k_base counts of the messages only.',
        ], 'table': table(['Task', 'IOTA-1 tokens', 'English tokens', 'IOTA-1 vs English', 'Success IOTA-1', 'Success English', 'Valid IOTA-1 lines', 'Meets bar'], AT_ROWS, code=()),
         'links': [FILES[9][:3]]},
        {'title': 'What the first test showed', 'items': [
            'Task success: IOTA-1 completed all 15 conversations; concise English 13 of 15. Both English failures were data handoffs in which the data agent closed the session before the second request. The kit allowed that, so it is a flaw in the kit, not in English; kit r2 lets only agent A close the session.',
            'Literals: no name, number, time or URL changed in either arm. In one scheduling run the IOTA-1 agents agreed on a start and len=60min without writing the end time; both still answered it correctly.',
            f'Valid lines: {IL["lines"] - IL["invalid"]} of {IL["lines"]} IOTA-1 messages. {CA["dotted_name"]["lines"]} invalid lines came from one gap in the primer: it said a dot makes a bare identifier, but a lowercase file name such as returns_nov.csv reads as a namespaced code and needs #. {CA["v_outside_hi"]["lines"]} put v= on lines other than HI, {CA["guessed_code"]["lines"]} used codes that are not in core@1 (order, id), {CA["re_to_unknown_id"]["lines"]} answered a message id that was never sent, and {CA["knock_on_only"]["lines"]} failed only because a line they relied on had been rejected. No agent sent ERR unknown_concept.',
            f'Tokens: IOTA-1 used more tokens than concise English on all three tasks, so no task meets the bar. The English data-handoff mean includes the two failed runs, which ended early; the three successful English runs averaged 153 tokens against {ATC["data-handoff"]["iota_mean"]:g} for IOTA-1.',
            'Why: most IOTA-1 lines carried header fields (id=, re=, v=, reg=) that the format makes optional, the ɩ1 marker was often repeated after HI, and data handoffs defined session concepts with DEF for names used once. The IOTA-1 agents also asked one thing per message, while the English agents asked for everything at once: IOTA-1 took 3.4 to 7 messages per conversation, English 2.6 to 4.',
            'Limits: one model on both sides, 5 runs per cell, and relay mode, in which every turn went to a new sub-agent with its own large base prompt. A second model and a small model were planned but could not be run. These numbers say nothing about other models.',
        ]},
        {'title': 'Where the IOTA-1 tokens went (test 1, mean per conversation)', 'table': table(['Task', 'IOTA-1 total', 'Header fields', 'ɩ1 markers', 'DEF statements', 'Everything else', 'English total'], PART_ROWS, code=())},
        {'title': 'What changed after test 1', 'items': [
            'Primer revision 2, for the same language (1.0.0-alpha.2): the identifier rule now matches the validator; v= goes on HI only; header fields only when pointing back to an older message; one message for all questions and one for all answers; DEF only for names used three times or more; only the side that opened the session ends it. New examples show # on dotted file names and results returned on DONE.',
            'Kit r2: only agent A ends the session in both arms, the scheduling check no longer needs a written end time, and the scorer reports knock-on errors separately.',
            'Not changed yet: new registry codes (order, id). One case each is not enough; the next test decides. For an expected value, the primer now shows expected=10usd, the form the agents chose most often.',
            'Next: the same tasks with primer revision 2, on more than one model, and the reasoning-transfer test below.',
        ]},
        {'title': 'Planned: reasoning-transfer test', 'paragraphs': [
            'The handoff tests above measure whether the final facts arrive. The purpose of IOTA-1 is wider: to carry a whole line of reasoning from one agent to another, more fully per token than English. The next test measures that. It has not been run; there are no results yet.',
        ], 'items': [
            'One-way transfer: a sender agent gets private notes holding a whole line of reasoning (conclusions with confidence, the observations behind them, rival explanations ruled out with their evidence, premises taken without checking, open questions, and which step waits on which) and sends one message within a budget of 50, 100 or 200 tokens. Anything over the budget is cut before delivery.',
            'A receiver agent that never sees the notes answers questions about that reasoning from the message alone, then reads a continuation of the reasoning and names the one step that contradicts the message.',
            'Every value asked about is drawn from a seed, so it cannot be guessed. A control with no message measures guessing.',
            'Arms: the published IOTA-1 1.0.0-alpha.2, a draft revision, English told to carry the same items, concise English, and JSON. All arms get the same notes and questions.',
            'Scores: the share of the reasoning recovered (per item and per kind of item), planted-error detection, recovery per 100 delivered tokens at each budget, the share of valid IOTA-1 messages, and the billed cost per transfer with and without prompt caching.',
            'The rule for keeping a draft change is fixed before the results: it must recover at least as much as English carrying the same items at every budget, and more per token at 100 or 200 tokens. Results will be published here as measured, including results that miss the rule.',
        ]},
        {'title': 'Report', 'items': [
            'Models and versions, tokenizer, number of runs, per-arm means and spread for every measure, and every failed or invalid line.',
            'Send results through the contact page; they shape the next alpha.',
        ]},
        {'title': 'Files', 'links': [FILES[0][:3], FILES[4][:3], FILES[9][:3]]},
    ],
}

# ---- splice into content/pages.php ----
path = f'{SITE}/content/pages.php'
src = open(path, encoding='utf-8').read()
def block_span(src, key):
    m = re.search(r"^\t" + re.escape(php(key)) + r" => \[\n", src, re.M)
    if not m:
        return None
    end = src.index("\n\t],\n", m.start()) + len("\n\t],\n")
    return m.start(), end
def render(key, rec):
    return '\t' + php(key) + ' => ' + php(rec, 1) + ',\n'
for key in ['specification', 'specification/iota-1', 'specification/uai-1', 'specification/approximation-and-evidence', 'specification/schemas', 'specification/registry', 'specification/examples']:
    a, b = block_span(src, key)
    src = src[:a] + render(key, pages[key]) + src[b:]
# new pages after specification/examples (remove earlier copies first)
for key in ['specification/conformance', 'specification/benchmarks', 'specification/agent-test-kit']:
    span = block_span(src, key)
    if span:
        src = src[:span[0]] + src[span[1]:]
a, b = block_span(src, 'specification/examples')
src = src[:b] + ''.join(render(k, pages[k]) for k in ['specification/conformance', 'specification/benchmarks', 'specification/agent-test-kit']) + src[b:]
open(path, 'w', encoding='utf-8').write(src)
print('pages written')
