# Hand-written IOTA-1 1.0.0-alpha.2 conformance vectors. Digests are computed here,
# independently of the JavaScript implementation (RFC 8785 via sorted, compact JSON).
import json, hashlib, sys

def jcs(o):
    return json.dumps(o, sort_keys=True, separators=(',', ':'), ensure_ascii=False)

def dg(o):
    return 'sha256:' + hashlib.sha256(jcs(o).encode('utf-8')).hexdigest()

def env(msg, **meta):
    e = {'iota': 1, 'msg': msg}
    e.update(meta)
    return e

V = []
def parse(id, inp, line, js, gloss_en=None, gloss_zh=None, warnings=None, note=None):
    v = {'id': id, 'kind': 'parse', 'input': inp, 'line': line, 'json': js, 'digest': dg(js)}
    if gloss_en is not None: v['gloss_en'] = gloss_en
    if gloss_zh is not None: v['gloss_zh'] = gloss_zh
    if warnings is not None: v['warnings'] = warnings
    if note: v['note'] = note
    V.append(v)

parse('P01', 'ɩ1 REQ review result by human before release',
      'ɩ1 REQ review result by human before release',
      env([{'act': 'REQ', 'head': 'review', 'obj': 'result', 'by': 'human', 'before': 'release'}]),
      'Request: review result by human before release.',
      '请求：审查结果，由人类，在发布之前。', note='Head, object, two roles.')
parse('P02', 'ɩ1 ASK status of job-4821 is ? | id=m2',
      'ɩ1 ASK status of job-4821 is ? | id=m2',
      env([{'act': 'ASK', 'head': 'status', 'of': {'id': 'job-4821'}, 'is': None}], id='m2'),
      'Question: status of job-4821 is ? (id m2)',
      '询问：状态，属于job-4821，是？（编号m2）', note='? marks the asked slot; L1 writes it as null.')
parse('P03', 'ɩ1 INF job-4821 is running eta 17:30Z prog 62% | re=m2',
      'ɩ1 INF job-4821 is running eta 17:30Z prog 62% | re=m2',
      env([{'act': 'INF', 'head': {'id': 'job-4821'}, 'is': 'running', 'eta': {'time': '17:30Z'}, 'prog': {'qty': 62, 'unit': '%'}}], re='m2'),
      'Inform: job-4821 is running expected 17:30Z progress 62%. (reply to m2)',
      note='Identifier head (no # needed: it contains a hyphen), time and quantity literals.')
parse('P04', 'ɩ1 REQ run test in feature-x REQ report fail to me due 17:00Z | id=m1',
      'ɩ1 REQ run test in feature-x REQ report fail to me due 17:00Z | id=m1',
      env([{'act': 'REQ', 'head': 'run', 'obj': 'test', 'in': {'id': 'feature-x'}},
           {'act': 'REQ', 'head': 'report', 'obj': 'fail', 'to': 'me', 'due': {'time': '17:00Z'}}], id='m1'),
      'Request: run test in feature-x. Request: report failed to me due 17:00Z. (id m1)',
      note='Two statements: each act word starts a new statement.')
parse('P05', 'ɩ1 DONE test is fail n 3 INF fail of test is #test_login_timeout,#test_cache_eviction | re=m1',
      'ɩ1 DONE test is fail n 3 INF fail of test is #test_login_timeout,#test_cache_eviction | re=m1',
      env([{'act': 'DONE', 'head': 'test', 'is': 'fail', 'n': 3},
           {'act': 'INF', 'head': 'fail', 'of': 'test', 'is': [{'id': 'test_login_timeout'}, {'id': 'test_cache_eviction'}]}], re='m1'),
      note='Identifiers shaped like registry codes keep the #.')
parse('P06', 'ɩ1 INF note is "Grüße, \\"quoted\\"\\n两行" | id=n1',
      'ɩ1 INF note is "Grüße, \\"quoted\\"\\n两行" | id=n1',
      env([{'act': 'INF', 'head': 'note', 'is': {'text': 'Grüße, "quoted"\n两行'}}], id='n1'),
      note='Text literals use JSON string rules and keep any Unicode.')
parse('P07', 'ɩ1 REQ !deploy prod before 2026-12-20 cost=12.5usd +urgent | id=d1',
      'ɩ1 REQ !deploy prod before 2026-12-20 cost=12.5usd +urgent | id=d1',
      env([{'act': 'REQ', 'head': 'deploy', 'neg': True, 'obj': 'prod', 'before': {'time': '2026-12-20'},
            'ext': {'cost': {'qty': 12.5, 'unit': 'usd'}}, 'flags': ['urgent']}], id='d1'),
      'Request: not deploy production before 2026-12-20, cost=12.5usd [urgent]. (id d1)'.replace(', cost', ' cost'),
      note='Negation, date, extension key, flag.')
parse('P08', 'ɩ1 REQ review (result of check) by human',
      'ɩ1 REQ review (result of check) by human',
      env([{'act': 'REQ', 'head': 'review', 'obj': {'head': 'result', 'of': 'check'}, 'by': 'human'}]),
      'Request: review (result of check) by human.', note='Nested frame.')
parse('P09', 'ɩ1 DEF $j job-4821 DEF x.triage "sort issues by urgency"',
      'ɩ1 DEF $j job-4821 DEF x.triage "sort issues by urgency"',
      env([{'act': 'DEF', 'head': {'alias': 'j'}, 'obj': {'id': 'job-4821'}},
           {'act': 'DEF', 'head': 'x.triage', 'obj': {'text': 'sort issues by urgency'}}]),
      note='Session alias and session concept.')
parse('P10', 'ɩ1 HI | id=h1 from=agent-a to=agent-b v=1.0.0-alpha.2 reg=core@1 lvl=line,json,text tp=00-0af7651916cd43dd8448eb211c80319c-b7ad6b7169203331-01 hop=0',
      'ɩ1 HI | id=h1 from=agent-a to=agent-b v=1.0.0-alpha.2 reg=core@1 lvl=line,json,text tp=00-0af7651916cd43dd8448eb211c80319c-b7ad6b7169203331-01 hop=0',
      env([{'act': 'HI'}], id='h1', **{'from': 'agent-a'}, to='agent-b', v='1.0.0-alpha.2', reg=['core@1'],
          lvl=['line', 'json', 'text'], tp='00-0af7651916cd43dd8448eb211c80319c-b7ad6b7169203331-01', hop=0),
      note='HI with every header field type.')
parse('P11', 'ɩ1 ERR unknown_concept is "triage" | re=m4',
      'ɩ1 ERR unknown_concept is "triage" | re=m4',
      env([{'act': 'ERR', 'head': 'unknown_concept', 'is': {'text': 'triage'}}], re='m4'),
      'Error: unknown concept is "triage". (reply to m4)',
      '错误：未知概念，是"triage"。（回复m4）')
parse('P12', 'ɩ1 INF check is true conf 0.92 | id=c1',
      'ɩ1 INF check is true conf 0.92 | id=c1',
      env([{'act': 'INF', 'head': 'check', 'is': True, 'conf': 0.92}], id='c1'))
parse('P13', 'ɩ1 ASK done ^m2',
      'ɩ1 ASK done ^m2',
      env([{'act': 'ASK', 'head': 'done', 'obj': {'ref': 'm2'}}]),
      'Question: done ^m2?', note='Yes/no question: no slot.')
parse('P14', 'REQ test',
      'ɩ1 REQ test',
      env([{'act': 'REQ', 'head': 'test'}]), note='The marker may be omitted in a negotiated channel; the canonical form always has it.')
parse('P15', 'ɩ1 PRO option is "a","b" ACC ^m3 | re=m3',
      'ɩ1 PRO option is "a","b" ACC ^m3 | re=m3',
      env([{'act': 'PRO', 'head': 'option', 'is': [{'text': 'a'}, {'text': 'b'}]},
           {'act': 'ACC', 'head': {'ref': 'm3'}}], re='m3'))
parse('P16', 'ɩ1 BYE',
      'ɩ1 BYE', env([{'act': 'BYE'}]), 'Bye.', '再见。')

parse('P17', 'ɩ1 INF Ana is available at 2026-12-21T10:00Z..12:00Z,2026-12-23T14:00Z..16:00Z',
      'ɩ1 INF Ana is available at 2026-12-21T10:00Z..12:00Z,2026-12-23T14:00Z..16:00Z',
      env([{'act': 'INF', 'head': {'id': 'Ana'}, 'is': 'available', 'at': [
          {'range': [{'time': '2026-12-21T10:00Z'}, {'time': '12:00Z'}]},
          {'range': [{'time': '2026-12-23T14:00Z'}, {'time': '16:00Z'}]}]}]),
      'Inform: Ana is available at 2026-12-21T10:00Z to 12:00Z, 2026-12-23T14:00Z to 16:00Z.',
      note='Ranges; a date-time range may end at a time on the same day. Capitalized names need no #.')
parse('P18', 'ɩ1 REQ schedule meeting with Ana,Ben at 2026-12-21..2026-12-24 len=30min n 1..2',
      'ɩ1 REQ schedule meeting at 2026-12-21..2026-12-24 with Ana,Ben n 1..2 len=30min',
      env([{'act': 'REQ', 'head': 'schedule', 'obj': 'meeting', 'with': [{'id': 'Ana'}, {'id': 'Ben'}],
            'at': {'range': [{'time': '2026-12-21'}, {'time': '2026-12-24'}]}, 'n': {'range': [1, 2]},
            'ext': {'len': {'qty': 30, 'unit': 'min'}}}]),
      note='Date and number ranges.')
parse('P19', 'ɩ1 INF doc in https://docs.example.com/q3-board-report +draft REQ review due 2026-12-17',
      'ɩ1 INF doc in https://docs.example.com/q3-board-report +draft REQ review due 2026-12-17',
      env([{'act': 'INF', 'head': 'doc', 'in': {'id': 'https://docs.example.com/q3-board-report'}, 'flags': ['draft']},
           {'act': 'REQ', 'head': 'review', 'due': {'time': '2026-12-17'}}]),
      note='A plain URL is an identifier; URLs with ? & = % need a text literal.')

parse('P20', 'ɩ1 INF check is NaN', 'ɩ1 INF check is NaN',
      env([{'act': 'INF', 'head': 'check', 'is': {'id': 'NaN'}}]),
      note='There is no NaN or Infinity number in IOTA-1; as bare words they are identifiers.')

# Canonicalization of non-canonical input
parse('C01', 'ɩ1   REQ  review result before release by human',
      'ɩ1 REQ review result by human before release',
      env([{'act': 'REQ', 'head': 'review', 'obj': 'result', 'by': 'human', 'before': 'release'}]),
      note='Roles are written in registry order; extra spaces collapse.')
parse('C02', 'ɩ1 REQ deploy +urgent zeta=1 alpha=2 +async',
      'ɩ1 REQ deploy alpha=2 zeta=1 +async +urgent',
      env([{'act': 'REQ', 'head': 'deploy', 'ext': {'alpha': 2, 'zeta': 1}, 'flags': ['async', 'urgent']}]),
      note='Extension keys and flags sort.')
parse('C03', 'ɩ1 INF ok | re=m1 id=m2',
      'ɩ1 INF ok | id=m2 re=m1', env([{'act': 'INF', 'head': 'ok'}], id='m2', re='m1'), note='Header fields in fixed order.')
parse('C04', 'REQ test REQ build|id=m1',
      'ɩ1 REQ test REQ build | id=m1', env([{'act': 'REQ', 'head': 'test'}, {'act': 'REQ', 'head': 'build'}], id='m1'))
parse('C05', 'ɩ1 INF note is "café"',
      'ɩ1 INF note is "café"', env([{'act': 'INF', 'head': 'note', 'is': {'text': 'café'}}]),
      warnings=['not_nfc'], note='Lines are NFC; the canonical form normalizes.')
parse('C06', 'ɩ1\tREQ\ttest\tby agent',
      'ɩ1 REQ test by agent', env([{'act': 'REQ', 'head': 'test', 'by': 'agent'}]), note='Tabs count as spaces.')

parse('C07', 'ɩ1 INF #feature-x is #2026 by #Dana',
      'ɩ1 INF feature-x is #2026 by Dana', env([{'act': 'INF', 'head': {'id': 'feature-x'}, 'is': {'id': '2026'}, 'by': {'id': 'Dana'}}]),
      note='# is dropped where the bare word can only be an identifier, and kept where it could be read as something else.')

def jvec(id, inp, line, note=None):
    v = {'id': id, 'kind': 'json', 'input': inp, 'line': line}
    if note: v['note'] = note
    V.append(v)

jvec('J01', env([{'act': 'INF', 'head': {'id': 'job-4821'}, 'is': 'running', 'prog': {'qty': 62, 'unit': '%'}, 'eta': {'time': '17:30Z'}}], re='m2'),
     'ɩ1 INF job-4821 is running eta 17:30Z prog 62% | re=m2', 'Key order in L1 does not matter.')
jvec('J02', env([{'act': 'REQ', 'flags': ['urgent', 'async'], 'head': 'review', 'obj': {'head': 'result', 'of': 'check'}, 'by': ['human', 'agent']}], id='q1'),
     'ɩ1 REQ review (result of check) by human,agent +async +urgent | id=q1')
jvec('J03', env([{'act': 'ASK', 'head': 'cost', 'of': {'alias': 'j'}, 'is': None}], hop=2),
     'ɩ1 ASK cost of $j is ? | hop=2')

def evec(id, inp, code, note=None):
    v = {'id': id, 'kind': 'error', 'input': inp, 'error': code}
    if note: v['note'] = note
    V.append(v)

evec('E01', 'ɩ1 REQ test n 1.50', 'bad_number', 'No trailing zeros.')
evec('E02', 'ɩ1 REQ test n 01', 'bad_number', 'No leading zeros.')
evec('E03', 'ɩ1 REQ test n 1e5', 'bad_number', 'No exponents.')
evec('E04', 'ɩ1 REQ test by=human', 'reserved_key', 'Role words are never key=value.')
evec('E05', 'IOTA1 REQ test', 'bad_syntax', 'The only marker is ɩ1.')
evec('E06', 'ɩ1 FOO test', 'unknown_act')
evec('E07', 'ɩ1 REQ review result test', 'bad_syntax', 'Only one positional object.')
evec('E08', 'ɩ1 REQ test by human by agent', 'duplicate_key', 'Use a list: by human,agent.')
evec('E09', 'ɩ1 REQ test | foo=1', 'bad_meta')
evec('E10', 'ɩ1 REQ "unterminated', 'bad_literal')
evec('E11', 'ɩ1 REQ (result of check', 'bad_syntax')
evec('E12', 'ɩ1 REQ test due 2026-02-30', 'bad_literal', 'Dates must exist.')
evec('E13', 'ɩ1 REQ review frobnicate', 'unknown_concept', 'Never guess an unknown concept.')
evec('E14', 'ɩ1 REQ test max 5parsecs', 'unknown_unit')
evec('E15', 'ɩ1 INF test is ?', 'bad_literal', '? only in ASK.')
evec('E16', 'ɩ1 ERR test', 'missing_part', 'ERR needs an error code.')
evec('E17', 'ɩ1 REQ $j', 'unknown_alias')
evec('E18', 'ɩ1 REQ test | t=2026-12-15T10:00', 'bad_meta', 't= needs a zone.')
evec('E19', 'ɩ1 ' + ' '.join(['ACK'] * 33), 'too_big')
evec('E20', env([{'act': 'REQ', 'head': 'hello world'}]), 'bad_literal', 'Plain strings in L1 are registry codes.')
evec('E21', env([{'act': 'REQ', 'head': 'test', 'n': 1e21}]), 'bad_number', 'Numbers must be plain decimals.')
evec('E22', {'iota': 2, 'msg': [{'act': 'REQ', 'head': 'test'}]}, 'bad_syntax')
evec('E24', 'ɩ1 REQ', 'missing_part')
evec('E26', 'ɩ1 REQ test | hop=256', 'bad_meta')
evec('E27', 'ɩ1 REQ test n -0', 'bad_number')
evec('E29', 'ɩ1 REQ test ; REQ build', 'bad_syntax', 'Act words separate statements; there is no ;.')
evec('E30', 'ɩ1 REQ test max 5GB', 'bad_literal', 'Units are lowercase registry codes.')
evec('E31', 'ɩ1 REQ test n 5..2', 'bad_literal', 'A range starts before it ends.')
evec('E32', 'ɩ1 REQ review sales_q3.csv', 'unknown_concept', 'Lowercase a.b reads as a namespaced code; write #sales_q3.csv.')
evec('E33', 'ɩ1 REQ meeting at 2026-12-21..12:00Z', 'bad_literal', 'Only a date-time may end at a time.')
evec('E28', 'ɩ1 REQ test n 9007199254740993', 'bad_number', 'Integers beyond 2^53 lose precision; use text.')

def vvec(id, inp, issues, ok, note=None):
    v = {'id': id, 'kind': 'validate', 'input': inp, 'issues': issues, 'ok': ok}
    if note: v['note'] = note
    V.append(v)

vvec('V01', 'ɩ1 REQ test due 17:00', ['no_tz'], True)
vvec('V02', 'ɩ1 INF note is "a‮b"', ['hidden_chars'], True)
vvec('V03', 'ɩ1 INF note is ""', ['pua_text'], True)
vvec('V04', 'ɩ1 INF "free text summary"', ['text_head'], True)
vvec('V05', 'ɩ1 REQ acme.rotate key | reg=core@1,acme@2', [], True, 'Codes from a declared registry are accepted.')
vvec('V06', 'ɩ1 REQ acme.rotate key', ['unknown_concept'], False)
vvec('V07', 'ɩ1 REQ +review test', ['unknown_concept'], False, 'Flags must be flag concepts.')
vvec('V09', 'ɩ1 REQ Review result', ['case_mismatch'], True, 'Review is an identifier, not the code review.')
vvec('V08', 'ɩ1 INF test | v=1.0.0-alpha.2', ['bad_meta'], False, 'v= only on HI.')

def svec(id, msgs, issues, level=None, resolve=None, resolved=None, note=None):
    v = {'id': id, 'kind': 'session', 'input': msgs, 'issues': issues}
    if level is not None: v['level'] = level
    if resolve is not None: v['resolve'] = resolve; v['resolved'] = resolved
    if note: v['note'] = note
    V.append(v)

HI1 = 'ɩ1 HI | id=h1 from=planner to=coder v=1.0.0-alpha.2 reg=core@1 lvl=line,json,text'
HI2 = 'ɩ1 HI | id=h2 re=h1 from=coder to=planner v=1.0.0-alpha.2 reg=core@1 lvl=line,json'
svec('S01', [HI1, HI2,
             'DEF $b feature-x DEF x.triage "sort new issues by urgency" | id=m1',
             'REQ run test in $b REQ report fail to me due 17:00Z | id=m2',
             'ACC ^m2 | id=m3 re=m2',
             json.dumps(env([{'act': 'DONE', 'head': 'test', 'is': 'fail', 'n': 3}], id='m4', re='m2')),
             json.dumps(env([{'act': 'DONE', 'head': 'test', 'is': 'fail', 'n': 3}], id='m5', re='m2', dg='cannot')),
             'REQ x.triage issue | id=m6',
             'REQ x.other issue | id=m7',
             'ASK status of ^m99 is ? | id=m8',
             'BYE | id=m9'],
     [[], [], [], [], [], ['silent_downgrade'], [], [], ['unknown_concept'], ['unknown_ref'], []],
     note='Negotiation, aliases, session concepts, stated downgrade, references, BYE.')
svec('S02', [HI1, HI2, 'DEF $b feature-x | id=m1'], [[], [], []], level='line',
     resolve='REQ run test in $b', resolved='ɩ1 REQ run test in feature-x', note='Resolving aliases for archives.')
svec('S03', ['REQ test'], [['no_marker']], note='Unmarked lines belong to channels opened with HI.')
svec('S04', [HI1, 'ɩ1 HI | id=h2 re=h1 v=1.0.0-alpha.1 lvl=line'], [[], ['bad_version']])
svec('S05', ['ɩ1 HI | id=h1 v=1.0.0-alpha.2 lvl=json', 'ɩ1 HI | id=h2 re=h1 v=1.0.0-alpha.2 lvl=line'], [[], ['bad_level']])
svec('S06', [HI1, HI2, 'ɩ1 INF ok | id=m1', 'ɩ1 INF ok | id=m1'], [[], [], [], ['conflict']], note='Message ids are unique in a session.')
svec('S08', ['ɩ1 HI | v=1.0.0-alpha.2', 'HI', 'REQ run test in feature-x', 'ACC'], [[], [], [], []], level='line',
     note='Short form: the opener states the version; a bare HI accepts it with the default levels line,json.')
svec('S09', ['ɩ1 HI'], [['missing_part']], note='The HI that opens a session carries v=.')
svec('S07', ['ɩ1 HI | id=h1 v=1.0.0-alpha.2 lvl=line,json', 'ɩ1 HI | id=h2 re=h1 v=1.0.0-alpha.2 lvl=json',
             'ɩ1 INF ok | id=m1'], [[], [], ['bad_level']], level='json', note='A peer that agreed to JSON only gets JSON.')

# Draft 1.0.0-alpha.3.m1 (unpublished). Written only with --candidate, to its own file, so
# the published alpha.2 vectors.json never changes. Run it with: node iota-1/iota1.js vectors FILE
# An m1 message is several lines; its L1 envelope is {"iota": 1, "items": [...]} with header
# fields beside "items". The digest is SHA-256 of the RFC 8785 form, as for alpha.2.
CANDIDATE = '1.0.0-alpha.3.m1'
def m1(items, **meta):
    e = {'iota': 1, 'items': items}
    e.update(meta)
    return e
if '--candidate' in sys.argv:
    V.clear()
    parse('M-P01', '⇒ причина: пул枯渇 @85, 缓存 @20 ←bc\n•b conexiones 40 ≤40\n•c attente 510ms',
          '⇒ причина: пул枯渇 @85, 缓存 @20 ←bc\n•b conexiones 40 ≤40\n•c attente 510ms',
          m1([{'kind': 'claim', 'parts': [{'text': 'причина: пул枯渇', 'conf': 85}, {'text': '缓存', 'conf': 20}], 'rests': ['b', 'c']},
              {'kind': 'fact', 'label': 'b', 'parts': [{'text': 'conexiones 40 ≤40'}]},
              {'kind': 'fact', 'label': 'c', 'parts': [{'text': 'attente 510ms'}]}]),
          'Claim: причина: пул枯渇 (85% sure), 缓存 (20% sure) (because of b, c). Fact [b]: conexiones 40 ≤40. Fact [c]: attente 510ms.',
          '结论：причина: пул枯渇（把握85%），缓存（把握20%），依据b、c。事实［b］：conexiones 40 ≤40。事实［c］：attente 510ms。',
          note='A sign starts each item; a letter after it is a label; @85 is a confidence; ←bc says the item rests on b and c, which may come later.')
    parse('M-P02', 'ɩ1 id=m2 re=m1\n¬ dual-write: retraso 73s\n◇ скорость 60gb/h\n¿ Risk-Board одобрение\n→ REL-751 aviso Kunden\n✓ copia\n‼ 403\n· Hinweis',
          'ɩ1 id=m2 re=m1\n¬ dual-write: retraso 73s\n◇ скорость 60gb/h\n¿ Risk-Board одобрение\n→ REL-751 aviso Kunden\n✓ copia\n‼ 403\n· Hinweis',
          m1([{'kind': 'out', 'parts': [{'text': 'dual-write: retraso 73s'}]},
              {'kind': 'assumption', 'parts': [{'text': 'скорость 60gb/h'}]},
              {'kind': 'open', 'parts': [{'text': 'Risk-Board одобрение'}]},
              {'kind': 'step', 'parts': [{'text': 'REL-751 aviso Kunden'}]},
              {'kind': 'done', 'parts': [{'text': 'copia'}]},
              {'kind': 'error', 'parts': [{'text': '403'}]},
              {'kind': 'note', 'parts': [{'text': 'Hinweis'}]}], id='m2', re='m1'),
          'Ruled out: dual-write: retraso 73s. Assumed, not checked: скорость 60gb/h. Open question: Risk-Board одобрение. Step: REL-751 aviso Kunden. Done: copia. Error: 403. Note: Hinweis.',
          note='The nine signs other than claim and fact; header fields on an optional first line.')
    parse('M-P03', '⇒  Σ 時間枠 4.9h @65  \n\n→a REL-674 заморозка 10min\n→ REL-478 copia ←a',
          '⇒ Σ 時間枠 4.9h @65\n→a REL-674 заморозка 10min\n→ REL-478 copia ←a',
          m1([{'kind': 'claim', 'parts': [{'text': 'Σ 時間枠 4.9h', 'conf': 65}]},
              {'kind': 'step', 'label': 'a', 'parts': [{'text': 'REL-674 заморозка 10min'}]},
              {'kind': 'step', 'parts': [{'text': 'REL-478 copia'}], 'rests': ['a']}]),
          note='The canonical form drops blank lines and repeated or trailing spaces. For a step, ←a means "after a".')
    parse('M-P04', '⇒ стоимость 150..200usd/mo @70 ←ab\n•a 2400/min запросы\n•b precio 3.5usd / millón',
          '⇒ стоимость 150..200usd/mo @70 ←ab\n•a 2400/min запросы\n•b precio 3.5usd / millón',
          m1([{'kind': 'claim', 'parts': [{'text': 'стоимость 150..200usd/mo', 'conf': 70}], 'rests': ['a', 'b']},
              {'kind': 'fact', 'label': 'a', 'parts': [{'text': '2400/min запросы'}]},
              {'kind': 'fact', 'label': 'b', 'parts': [{'text': 'precio 3.5usd / millón'}]}]),
          note='Exact values: a range whose end carries the unit for both ends, a rate per time unit, and / as a word for "per".')
    parse('M-P05', '· nota "v2.1-beta, final" @40',
          '· nota "v2.1-beta, final" @40',
          m1([{'kind': 'note', 'parts': [{'text': 'nota "v2.1-beta, final"', 'conf': 40}]}]),
          note='Quoted text is exact data: a comma inside it does not split the item, and a value-like string inside it is not checked.')
    jvec('M-J01', m1([{'kind': 'fact', 'label': 'a', 'parts': [{'text': 'трафик 2x', 'conf': 90}]}, {'kind': 'claim', 'parts': [{'text': 'Prüfung'}], 'rests': ['a']}], id='m7'),
         'ɩ1 id=m7\n•a трафик 2x @90\n⇒ Prüfung ←a')
    evec('M-E01', '= x', 'bad_syntax', 'Only the nine signs start an item.')
    evec('M-E02', '⇒ a ←z', 'unknown_ref', 'Every cited label is defined in the message.')
    evec('M-E03', '⇒ 5parsecs', 'unknown_unit', 'Units come from the registry.')
    evec('M-E04', '⇒ a @85 b', 'bad_syntax', 'A confidence ends a part.')
    evec('M-E05', '•bb x', 'bad_syntax', 'A label is one letter.')
    evec('M-E06', '⇒ ok @101', 'bad_literal', 'Confidence runs from @0 to @100.')
    evec('M-E07', '• 60GB/h', 'bad_literal', 'Units are lowercase.')
    evec('M-E08', '•a x\n•a y', 'conflict', 'Labels are unique in a message.')
    evec('M-E09', '⇒ a ←b c\n•b d', 'bad_syntax', 'The reference list comes last on its line.')
    evec('M-E10', 'ɩ1 v=1.0.0-alpha.2\n• x', 'bad_version')
    evec('M-E11', '• 9/10', 'bad_number', 'A value that starts with a digit must be exact; write ×9 or quote it.')
    vvec('M-V01', '•a x', ['unused_label'], True, 'Label only what you cite.')
    vvec('M-V02', '⇒a x ←a', ['self_ref'], True)
    vvec('M-V03', '• 13:10', ['no_tz'], True)
    svec('M-S01', ['ɩ1 id=m1\n• x', 'ɩ1 id=m2 re=m1\n⇒ y', 'ɩ1 id=m2\n• z', 'ɩ1 re=m9\n• w'],
         [[], [], ['conflict'], ['unknown_ref']], note='Header ids are unique in a session; re= points to an earlier id.')
    doc = {
        'format': 'jai.iota-1.vectors.v1',
        'iota': CANDIDATE,
        'registry': 'core@1',
        'about': 'UNPUBLISHED draft vectors for IOTA-1 ' + CANDIDATE + ' (a machine code of signs, mixed-language words and exact values; one item per line). Same kinds and digest rules as the alpha.2 vectors.',
        'vectors': V,
    }
    out = [a for a in sys.argv[1:] if not a.startswith('--')][0]
    json.dump(doc, open(out, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print(len(V), 'candidate vectors')
    sys.exit(0)

doc = {
    'format': 'jai.iota-1.vectors.v1',
    'iota': '1.0.0-alpha.2',
    'registry': 'core@1',
    'about': 'Conformance vectors for IOTA-1 1.0.0-alpha.2. Kinds: parse (line to L1, canonical line, digest, gloss), json (L1 to line), error (first error code), validate (issue codes), session (issue codes per message). Digests are SHA-256 of the RFC 8785 form of the L1 envelope.',
    'vectors': V,
}
json.dump(doc, open([a for a in sys.argv[1:] if not a.startswith('--')][0], 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print(len(V), 'vectors')
