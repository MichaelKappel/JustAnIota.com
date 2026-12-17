# IOTA-1 Overhaul (Alpha, Version 1)

Status: IOTA-1 1.0.0-alpha.2 published in site release 1.3.0 (2026-12-16). Next: agent-to-agent tests with the agent test kit. The normative text is the site page `specification/iota-1`; the files are under `iota-1/`; the build scripts are under `build/iota-1/`.

## Owner directive

On 2026-12-16 (UTC) the owner asked for the next version of the IOTA standard: still alpha, still version 1, overhauled to be more effective and usable, and tested between agents after the overhaul. Inputs: `Semantic_Converter_Architecture.zip` and `Neuralese_Reports.zip` (inventory in [reports/README.md](reports/README.md)). The owner chose `ɩ1` as the only line marker.

## Accepted findings

Each finding links to the report section it comes from.

1. **Scope: a symbolic control plane.** Symbolic, human-inspectable messages remain the right interoperability layer outside tightly matched model clusters, and the governance report ranks validator-backed compact symbolic envelopes "extending IOTA-1-style discrete profiles" as an early beachhead. Sources: [WS01 executive assessment](reports/2026-12-16-neuralese-reports/Neuralese%20Taxonomy%20and%20Epistemic%20Boundaries.md#ws01-sec-01-executive-assessment), [WS08 recommendations](reports/2026-12-16-neuralese-reports/Neuralese%20Governance%20and%20Documentation%20Architecture.md#ws08-sec-10-prioritized-recommendations).
2. **Exact symbols are authoritative.** Identifiers, numbers, URLs and citations travel in an exact symbolic channel that wins over any approximate or latent payload. Source: [WS04 hybrid payloads and fallback](reports/2026-12-16-neuralese-reports/Neuralese%20Protocol%20and%20Wire%20Specification.md#ws04-sec-045-hybrid-payloads-and-five-tier-graceful-fallback-design). Applied: typed literals copied exactly; L2 gloss keeps every literal verbatim.
3. **No silent fallback.** When peers cannot use the agreed representation they step down and say why. Source: same WS04 section. Applied: levels line, json, text; `dg=` required; error `silent_downgrade`.
4. **A small core envelope.** Source: [WS04 core envelope](reports/2026-12-16-neuralese-reports/Neuralese%20Protocol%20and%20Wire%20Specification.md#ws04-sec-061-core-envelope-vs-profile-extension-separation). Applied: header fields id re from to t v reg lvl dg tp hop.
5. **Canonical form before hashing.** Source: same WS04 section (REQ-ENV-02). Applied: canonical line, RFC 8785 JSON, `sha256:` digest over the L1 envelope.
6. **Benefits must beat strong baselines.** Compare against concise natural language and compact structured JSON; less than a 15% real gain without an accuracy gain does not justify standardization. Sources: [WS07 baseline matrix](reports/2026-12-16-neuralese-reports/Neuralese%20Evaluation%20and%20Conformance%20Standards.md#ws07-sec-062-mandatory-strong-baseline-matrix), [WS07 falsification rules](reports/2026-12-16-neuralese-reports/Neuralese%20Evaluation%20and%20Conformance%20Standards.md#ws07-sec-066-explicit-disconfirming-criteria-falsification-conditions). Applied: benchmark against concise English and minified JSON; agent test bar of 15%.
7. **Conformance through vectors.** Source: [WS07 executive assessment](reports/2026-12-16-neuralese-reports/Neuralese%20Evaluation%20and%20Conformance%20Standards.md#ws07-sec-01-executive-assessment). Applied: 79 vectors; two independent implementations required before leaving alpha.
8. **Spec discipline.** Sources: [WS08 versioning](reports/2026-12-16-neuralese-reports/Neuralese%20Governance%20and%20Documentation%20Architecture.md#ws08-sec-06-02-semantic-versioning-and-compatibility-rules), [WS08 normative discipline](reports/2026-12-16-neuralese-reports/Neuralese%20Governance%20and%20Documentation%20Architecture.md#ws08-sec-06-03-normative-vs-informative-discipline-and-maturity-badges). Applied: BCP 14 key words, normative and informative section labels, alpha status notice.
9. **Tokenization decides cost.** Rare glyphs split into several tokens and carry no meaning without a registry entry. Sources: [Glyph Semantics: tokenization effects](reports/2026-12-16-semantic-converter-architecture/Protocol5%20IOTA-1%20Converter%20and%20Glyph%20Semantics.md#model-attention--tokenization-effects), [key takeaways](reports/2026-12-16-semantic-converter-architecture/Protocol5%20IOTA-1%20Converter%20and%20Glyph%20Semantics.md#key-takeaways). Applied: ASCII codes on the wire; glyphs display only.
10. **Unicode is a public substrate, not a meaning language.** Source: [Open Symbol Architecture framing](reports/2026-12-16-semantic-converter-architecture/Open%20Symbol%20Architecture%20for%20JustAnIota%20and%20Protocol5.md#framing-the-experiment-correctly).
11. **Converter pipeline.** Sources: [Best Practices executive summary](reports/2026-12-16-semantic-converter-architecture/Best%20Practices%20for%20a%20Bidirectional%20English-IOTA-1%20Converter%20on%20Protocol5.com.md#executive-summary), [normalization and matching](reports/2026-12-16-semantic-converter-architecture/Best%20Practices%20for%20a%20Bidirectional%20English-IOTA-1%20Converter%20on%20Protocol5.com.md#text-normalization-segmentation-and-ordered-matching). Applied in `fromText` in `iota-1/iota1.js`.

## Rejected or changed

- **"No MAJOR ≥ 1 before Stage 3"** ([WS08 versioning](reports/2026-12-16-neuralese-reports/Neuralese%20Governance%20and%20Documentation%20Architecture.md#ws08-sec-06-02-semantic-versioning-and-compatibility-rules)): conflicts with the owner's directive to keep version 1. Used SemVer prerelease `1.0.0-alpha.2`.
- **Mandatory CBOR-CDE with COSE or JWS signatures** ([WS04 core envelope](reports/2026-12-16-neuralese-reports/Neuralese%20Protocol%20and%20Wire%20Specification.md#ws04-sec-061-core-envelope-vs-profile-extension-separation)): deferred; digests only in alpha 2.
- **Latent tiers T0 and T1** ([WS04 fallback ladder](reports/2026-12-16-neuralese-reports/Neuralese%20Protocol%20and%20Wire%20Specification.md#ws04-sec-045-hybrid-payloads-and-five-tier-graceful-fallback-design)): out of scope; the spec notes a future attachment profile where the exact statements always win.
- **Licensing scheme** ([WS08 recommendations](reports/2026-12-16-neuralese-reports/Neuralese%20Governance%20and%20Documentation%20Architecture.md#ws08-sec-10-prioritized-recommendations)): needs an owner decision; not adopted.
- **Two markers (`ɩ1` and `IOTA1`)**: rejected under the Taboo no-debt rule. Owner chose `ɩ1` (3 tokens; `I1` would be 2).

## Design decisions driven by measurement

Token counts from `js-tiktoken` (`cl100k_base`, `o200k_base`).

- The old token form `IOTA1:?REV+HREV+VALR+REL!` cost 14 tokens for a 10-token English sentence; emoji glyphs cost 2 to 3 tokens each. Wire form became lowercase English-like codes with reserved role words (`by`, `due`, `with` cost 1 token each; `key=value` costs about one more per argument).
- First full benchmark of the draft syntax: lines were 55% below JSON but 54 to 56% above concise English. Causes: `;` separators, `#` on every identifier, `| id=`/`re=` on most messages, aliases that cost more than they saved, nested frames for time windows, and over-long corpus lines. Changes adopted, each measured: act words separate statements (no `;`); identifiers with a capital, digit or `- . / : @` need no `#`; `a..b` ranges (a date-time may end at a time); short HI (opener gives `v=`, a bare `HI` accepts); a message without `re=` answers the peer's latest message.
- Final benchmark (25 messages, 3 conversations, `iota-1/benchmark.json`): o200k_base English 481, JSON 1,383, line with HI 495, line after HI 438. Lines: 64% fewer tokens than JSON, 2.9% more than concise English including HI, 8.9% fewer after HI; 14% fewer bytes than English. Parse about 180,000 messages per second in Node.
- Honest conclusion, published on the Benchmarks page: against JSON the token win is large; against concise English tokens are at parity, below the 15% bar, so the case against prose rests on exactness, machine checking, shared vocabulary across languages and parse cost. The agent tests decide task success.
- The validator caught a corpus error during the benchmark (`sales_q3.csv` read as a namespaced code); the rule stays: lowercase `a.b` is a code, so such names need `#`.

## What was built (site 1.3.0)

- `iota-1/`: `primer.txt` (about 1,500 tokens), `core-registry.json` (core@1: 263 concepts, 13 acts, 25 roles, 19 units, en-US and zh-CN labels, 75 display glyphs), `envelope.schema.json`, `vectors.json` (79 vectors, digests computed independently in Python), `iota1.js` (reference implementation with Node command line, pure-JS SHA-256), `benchmark.json`, `benchmark-corpus.json`, `benchmark.mjs`, `index.json`.
- Spec pages rewritten or added: specification, iota-1, uai-1, approximation-and-evidence, schemas, registry, examples, conformance, benchmarks, agent-test-kit.
- Tools rewired to the reference implementation: Converter, Concept Bridge, Validator / Encoder (lines, JSON, transcripts), Registry Explorer, HTML Keyless Extractor.

## Agent test 1

Run on 2026-12-16 by a separate agent with kit `iota1-agent-test-kit-1.0.0-alpha.2-r1`; results retained in [reports/2026-12-16-agent-test-1](reports/2026-12-16-agent-test-1/REPORT.md) and published as `iota-1/agent-test-1.json` and on the Agent Test Kit page. Re-scored here: identical numbers, no integrity warnings.

- Conditions: Claude Opus 5.5 on both sides (P1 only), 5 conversations per task per arm, relay mode with a new sub-agent per turn that carried its own large base prompt and unused tools. P2 (a second model) could not run: Fable 5.2 needed paid usage credits and Sonnet 5.5 and Haiku 5.5 could not be chosen as sub-agent models.
- Success: IOTA-1 15 of 15, English 13 of 15. Both English failures were a kit flaw (the data agent could close the session before the second request).
- Literals: none changed in either arm.
- Valid IOTA-1 lines: 65 of 84. Causes: 10 dotted lowercase file names read as namespaced codes (the primer's identifier rule was wrong; the validator was right), 4 `v=` outside HI, 3 guessed codes (`order`, `id`), 1 `re=` to an id never sent, 2 knock-ons of earlier rejected lines. No agent used `ERR unknown_concept`.
- Tokens (o200k, messages only): IOTA-1 228.8 vs English 212.8 (ci-triage, +7.5%), 272 vs 125.8 (data-handoff, +116.2%; 153 for the three successful English runs), 214.4 vs 141.8 (scheduling, +51.2%). No task met the bar. Header fields cost 36 to 49 tokens per conversation, markers 10 to 19, one-off DEF statements 51 in data-handoff, and the IOTA-1 agents asked one thing per message (3.4 to 7 messages against 2.6 to 4).
- Conclusion: hand-written lines reach about the token cost of English; agents reading the primer for the first time do not. The token gap is mostly behaviour the primer invited, not grammar. A token benefit over English is not shown and is no longer claimed anywhere on the site.

Changes made (site 1.4.0): primer revision 2 with the same language (identifier rule matching the validator, `v=` on HI only, headers only to point back, ask and answer everything in one message, DEF only for names used three or more times, only the opening side ends the session, examples with `#sales_q3.csv`, results on DONE and `expected=`); the identifier rule on the specification page; parity claims removed from the home page and Benchmarks page; kit r2 (only agent A ends, scheduling literal, knock-on classification). Deferred: registry codes `order` and `id` (core@2 only with more evidence).

## Plan after test 1

**Owner direction 2026-12-16: IOTA-1 is in alpha, working toward beta; until the pre-release ends any part of the standard may be rewritten** (grammar, acts, roles, registry, header, marker, primer, JSON form). The no-reuse rule for codes binds from the first stable release. Drafts are therefore not limited to additions beside alpha.2.

**Owner directive 2026-12-16, after the 1.5.0 deploy (`.uai/totem.uai` "IOTA-1 Wire Form", `.uai/taboo.uai` TABOO-03): the wire form must be machine-native, not a human language, and not readable by a person without a machine.** The published alpha.2 (English words as codes) and candidate c1 do not meet it; they stay until a draft that does replaces them. The specification, registry and reference decoder stay published (see `.uai/decisions.uai`). See [Draft c2 (dropped)](#draft-c2-dropped).

**Re-aimed 2026-12-16 by owner directive (`.uai/totem.uai`, IOTA-1 Purpose).** The goal is transmitting whole reasoning, more fully per token than English, with neuralese as the reference point. The primary test becomes reasoning transfer (fidelity per token at fixed budgets, against English told to carry the same items; see [Reasoning transfer](#reasoning-transfer)); the final-fact handoff tests below stay as a secondary check. The tracks below remain, ordered behind the reasoning-transfer candidate and kit r3.

Diagnosis (test 1, o200k_base): optional header fields, markers and one-off DEF statements are 30 to 36% of IOTA-1 tokens; ISO date-times cost 11 tokens each (a bare `15:00Z` costs 4) and are 53% of the scheduling tokens; the marker `ɩ1` costs 4 tokens; IOTA-1 conversations take more messages. Without the overhead, IOTA-1 content was about 25% below English on CI triage but about 15% above on data handoff (against the successful English runs) and 17% above on scheduling.

Arithmetic projection on the test-1 transcripts, not a result: with no overhead and date-times at half their cost, CI triage would be about 25% below English and scheduling about 20% below; data handoff stays above English unless the number of messages drops.

Tracks, in order:

1. Behaviour: primer revision 2 (site 1.4.0). Agent test 2 (kit r2) measures it alone, as the control for the language changes.
2. Language (1.0.0-alpha.3), only what measurement supports: date and zone set once per session so times travel as `15:00`; words resolved against the registry so `#` is no longer needed; the marker on the opening line only; defaults such as "report to the requester"; registry frames for recurring multi-part requests. Each is prototyped in `iota1.js` with vectors, checked first by mechanically rewriting test transcripts, then by a fast agent test.
3. Primer: at most about 900 tokens, led by examples (research brief R05).
4. Tests that match where a compact format should win: a JSON arm, a program as receiver, relay chains of several agents, a small model, a non-English pair; API mode for fast iteration instead of relay mode.

Decision rule: keep fewer tokens than English as a goal only if alpha.3 reaches at least 15% fewer on at least two of three tasks with at least two models. Otherwise lead with the measured strengths (against JSON, with programs as receivers, exactness across relays) and say so on the site.

Research: ten briefs issued on 2026-12-16 ([research requests](research-requests/2026-12-16/README.md)); twenty reports received the same day (see [Research 2026-12-16](#research-2026-12-16)). Their main correction to this plan: most of the gap is habit, not syntax (P08: the language effect after habits is −4% to +7% against terse English), so the next test needs a terse-English arm, and the primer's billed cost must be counted.

## Research 2026-12-16

Twenty reports: R01 to R10 (answers to the briefs in [research requests](research-requests/2026-12-16/README.md)) and P01 to P10 (a second batch, briefs not in this repository). Identities, read coverage and per-report dispositions: [reports index](reports/README.md). Research claims are hypotheses until checked here; this section keeps verified facts, rejected claims, proposals and conflicts apart. Nothing below is adopted; adoption needs a measured candidate and, for protocol changes, the owner.

### Verified here (receiver-side, 2026-12-16)

Token counts use o200k_base (js-tiktoken 1.0.21), each value with the leading space it has inside a line.

- Values: `#test_token_refresh` 4 against 3 bare; `#4821` = `4821` = 3 (the sigil is free before a digit); `returns_nov.csv` 4 against `#returns_nov.csv` 5; `2026-12-22T15:00Z` 12, the same as `2026-12-22 15:00 UTC`; a range with the zone on the start only (`2026-12-21T09:00Z..12:00`) 16 against 17; three slots over two days 51 as written today, 42 grouped by date (`2026-12-21(09:00Z..12:00,14:00Z..16:00),2026-12-22(15:00Z..17:00)`), 43 in English; `60min` = `1h` = 3; `812ms` 3; `6.8%` 5; `23.45eur` 5. Source: [P09 §2 and §3](reports/2026-12-16-research-p01-p10/P09-literals.md); all rows checked match.
- Words: ` median refund` 2, ` median_refund` 3, ` x.median_refund` 5, so a DEF that names a concept by its own words never pays back; `rows=48213` = `rows 48213` = 4; `107.45usd` = `107.45 USD` = 5. Source: [P03, measured facts](reports/2026-12-16-research-p01-p10/P03-vocabulary.md); all match. The structural reason (a space before a digit is its own token; punctuation not followed by letters costs at least one token): [P01 §1.1](reports/2026-12-16-research-p01-p10/P01-tokenizers.md).
- Act words mid-line: ` REQ`, ` REJ` and ` BYE` cost 2 tokens in o200k, every other act 1; the lowercase forms all cost 1. `ɩ1` costs 3 (4 with its space). So lowercase acts would save 1 token only on REQ, REJ and BYE.
- Habits against language: P08's hand-written rewrites measure 103, 96 and 81 tokens for IOTA-1 under its habit rules against 107, 90 and 85 for terse English with the same habits (ci-triage, data-handoff, scheduling). Removing habits cut about 60% of IOTA-1's tokens; what is left between the two languages is −4% to +7%. Source: [P08 §4 and §5](reports/2026-12-16-research-p01-p10/P08-habits.md).
- Success: Fisher's exact test gives p = 0.444 for data handoff (5/5 against 3/5) and 0.483 pooled (15/15 against 13/15); the success edge of test 1 is not established. Source: [P04, short answer 1](reports/2026-12-16-research-p01-p10/P04-reliability.md). 91.8% of the English data-handoff variance comes from the two runs that ended early (R04 says 91.7%).
- Registry: `id`, `order`, `reason`, `refund`, `median` and `row(s)` are not core codes; `count`, `link`, `version`, `result` and `rate` are. No code contains a digit; 8 codes contain `_` (the ERR codes such as `unknown_concept`).
- P05's minimal primer is 939 bytes and 301 o200k tokens, and its three example lines pass the validator (one `text_head` warning). Source: [P05 §1](reports/2026-12-16-research-p01-p10/P05-primer-learning.md).
- Billing: with a warm cached primer of P tokens, each message must save about c·P/(r+2w) tokens to pay for re-reading it ([P07 §0 item 3](reports/2026-12-16-research-p01-p10/P07-economics.md)). With Claude Opus 5.5 prices (verified, see `.uai/world-context.uai`: r = 5, w = 1.25, c = 0.05) that is P/150: 10 tokens per message at P = 1,500 and 11.3 at the 1,734-token revision-2 primer. R03 (13.4) and R09 (14.2) reach higher figures with other assumptions.

### Rejected or unconfirmed claims

- R01's measured token table: only 92 of 164 o200k rows and 87 of 164 cl100k rows match the real tokenizers (for example `REQ` at the start of a line is 1 token, not 2; `~ ` is 2, not 1). Its recommendation to lowercase all acts rests on these counts. Rejected as a measurement. [R01 Appendix A](reports/2026-12-16-research-r01-r10/R01-tokenizer-costs.md).
- R10's design figures (102, 122 and 94 tokens): its own rewrites measure 62, 97 and 61, and they change a literal (`due +24h` for a fixed time) and rely on frames the receiver has not seen. The numbers are rejected; the designs stay as proposals. [R10 §2.4 and appendix](reports/2026-12-16-research-r01-r10/R10-frames-and-compression.md).
- R05's "~799-token" primer measures about 948 tokens as delivered. [R05 appendix](reports/2026-12-16-research-r01-r10/R05-primer-design.md).
- Figures about other vendors (GPT-6.2 Sol, Gemini 4 Argon prices, OpenAI and Fireworks grammar support), protocol adoption (MCP downloads, A2A version) and literature results quoted in R02 to R09 and P02 were not checked here; they stay "reported".

### Research observations (consistent across reports, not measured here)

- Habits, not syntax, made the IOTA-1 conversations long: header fields, restating the request, asking for raw data instead of the decision, one-use DEFs and standalone HI/BYE ([P08 §1](reports/2026-12-16-research-p01-p10/P08-habits.md); [R03 §1](reports/2026-12-16-research-r01-r10/R03-efficient-agent-communication.md); [R04 §1](reports/2026-12-16-research-r01-r10/R04-evaluation-method.md)).
- The primer is the largest cost in short sessions: billed on every call, it outweighs a 15% message saving unless it is small and cached ([P07 §0](reports/2026-12-16-research-p01-p10/P07-economics.md); [P05 §0 item 4](reports/2026-12-16-research-p01-p10/P05-primer-learning.md); [P06 §0 item 1](reports/2026-12-16-research-p01-p10/P06-benchmark.md)).
- Where a compact format can win: bulk tables, long pipelines, programs as receivers, relays over several agents, smaller models, and some non-English pairs ([P07 §0 item 5](reports/2026-12-16-research-p01-p10/P07-economics.md); [R07 §1](reports/2026-12-16-research-r01-r10/R07-structure-vs-prose.md); [R08 §1](reports/2026-12-16-research-r01-r10/R08-program-receivers.md); [R09 §1](reports/2026-12-16-research-r01-r10/R09-multilingual.md)).
- Reliability comes from closed-loop features (read back acted-on literals, explicit open requests, requests that name their slots, local errors), which concise English can have too ([P04 §5](reports/2026-12-16-research-p01-p10/P04-reliability.md)).
- Rigid speech-act formats have measured costlier than formats models choose themselves (AutoForm), and compact notations save only when forms tokenize well, fixed costs amortize and parse failures do not trigger repairs ([P02 §0](reports/2026-12-16-research-p01-p10/P02-prior-art.md)).
- A primer example that mirrors a test task can inflate results (contamination) ([P05 §0 item 6](reports/2026-12-16-research-p01-p10/P05-primer-learning.md)).

### Proposals recorded for the alpha.3 candidate (not adopted)

1. Habit rules in the primer: complete first request, pipelining, ask for the decision, no restatement, DONE implies ACC, answers in request order, a `+fin` flag before the closing answer ([P08 §3, R1 to R12](reports/2026-12-16-research-p01-p10/P08-habits.md)). Revision 2 already has the header, batching, DEF and closing rules.
2. A much smaller, example-led primer with 15 to 40 codes and a "text" fallback; sizes proposed: about 300 tokens ([P05 §1](reports/2026-12-16-research-p01-p10/P05-primer-learning.md)), at most 600 ([R02 rank 3](reports/2026-12-16-research-r01-r10/R02-agent-protocol-prior-art.md), [R09 rec 2](reports/2026-12-16-research-r01-r10/R09-multilingual.md)), about 800 ([R05 rank 1 to 3](reports/2026-12-16-research-r01-r10/R05-primer-design.md)), at most 900 ([R03 rank 4](reports/2026-12-16-research-r01-r10/R03-efficient-agent-communication.md)). Keep it first in the system prompt so it can be cached.
3. Literal profile: zone only on the range start (−1 token per range), optional same-day groups (−18% on slot lists), `#` required on digit-first ids (free), "digit-first and unparseable is an error", one unit for durations, `min` never `m` ([P09 §4 and §8](reports/2026-12-16-research-p01-p10/P09-literals.md)).
4. Validator: commit the header id and every DEF that parses even when the line has errors, recover per statement, classify every error as root or knock-on with a basis (spec, spec gap, validator conflict), and score root-valid lines ([P10 §2 and §5](reports/2026-12-16-research-p01-p10/P10-validator.md)).
5. Open vocabulary with a preferred core (any lowercase word or snake_case compound is content; facts as name=value; reuse the other side's names), measured on ten hand-written sentences at 18% below English ([P03 rank 1](reports/2026-12-16-research-p01-p10/P03-vocabulary.md)).
6. A tabular record literal for multi-row payloads ([P02 lesson 4](reports/2026-12-16-research-p01-p10/P02-prior-art.md); [R02 rank 2](reports/2026-12-16-research-r01-r10/R02-agent-protocol-prior-art.md); [R04 rank 5](reports/2026-12-16-research-r01-r10/R04-evaluation-method.md)).
7. IOTA-1 as the payload inside A2A or MCP, with headers left to the carrier ([R02 ranks 1 and 5](reports/2026-12-16-research-r01-r10/R02-agent-protocol-prior-art.md); [R08 rec 2 and 3](reports/2026-12-16-research-r01-r10/R08-program-receivers.md)).
8. Generated grammars (Lark, GBNF) for engines that accept them; hosted Claude accepts only JSON Schema ([R06 rec 4](reports/2026-12-16-research-r01-r10/R06-constrained-decoding.md); [R09 rec 1](reports/2026-12-16-research-r01-r10/R09-multilingual.md)).
9. Frames or macros for recurring requests ([R10 §2.3](reports/2026-12-16-research-r01-r10/R10-frames-and-compression.md)).
10. Read back the literals that will be acted on, and keep the set of open requests explicit ([P04 §5 rules 1 and 2](reports/2026-12-16-research-p01-p10/P04-reliability.md)).
11. Lowercase act words: verified to save 1 token only on REQ, REJ and BYE; low value, possible clashes with codes.

### Unresolved conflicts

- Dotted names. Published in 1.4.0: a lowercase `name.name` is a code, so such identifiers need `#` (decision 2026-12-16). P09 §4.1 and P10 §2.5 propose the opposite: a dotted token is a code only when its first segment is a declared namespace, which costs 0 tokens instead of +1 and matches what the agents wrote.
- `v=` placement. The validator and revision 2 allow `v=` on HI only; P10 §2.4 proposes allowing it anywhere and erroring only on a mismatch.
- Time compaction. Session-wide default date or zone ([R03 rank 3](reports/2026-12-16-research-r01-r10/R03-efficient-agent-communication.md), [R04 rank 2](reports/2026-12-16-research-r01-r10/R04-evaluation-method.md), [R08 rec 4](reports/2026-12-16-research-r01-r10/R08-program-receivers.md)) against self-contained literals with the zone on the range start ([P09 §4.6](reports/2026-12-16-research-p01-p10/P09-literals.md): an excerpt must not lose its zone).
- Vocabulary. Closed registry with "never guess a code" (current) against an open vocabulary with a preferred core (proposal 5).
- Primer size: 300, 600, 800 or 900 tokens (proposal 2); to be settled by measurement.

### Neuralese WS02, WS03 and WS05 (read 2026-12-16, intake closed)

Read: the executive assessments of all three; WS02 conclusions ([WS02-SEC-01.1 to 01.3](reports/2026-12-16-neuralese-reports/Neuralese%20Latent%20Substrates%20and%20Transport.md)); WS03 hybrid architectures ([WS03-SEC-04.5](reports/2026-12-16-neuralese-reports/Cross-Model%20Representation%20Alignment%20Limits.md)); WS05 recommendations ([WS05-SEC-10](reports/2026-12-16-neuralese-reports/Neuralese%20Observability%20and%20Interpretability.md)). Other sections by outline only. The figures are the reports' own, not checked here.

- Raw KV-cache or recurrent-state handoff is practical only between identical weights or same-base variants; exchange across architectures has to happen at model boundaries (WS02-SEC-01.1 item 1), with a mandatory text fallback when latent transport is slower than local prefill (item 2). A text format is such a boundary format; nothing to adopt.
- Continuous-thought transport is classed speculative: it loses exact arithmetic (GSM8K 34.1% against 42.9% for text chains of thought) and barely reacts to causal perturbation (WS02-SEC-01.3 item 1). Supports exact literals.
- No universal, training-free latent interlingua across model families; only pairwise bridges and same-family alignment are proven (WS03-SEC-01).
- Hybrid designs pair a continuous lane with exact symbolic slots for entities, numbers and rare symbols (XBridge, reported +14.3 to +21.4 macro F1 over text summaries; WS03-SEC-04.5). The exact lane is the part a text format can provide.
- A sender's own summary of its reasoning is not evidence of what was carried (reported 20 to 29% disclosure of misaligned hints; WS05-SEC-01, WS05-SEC-10 rec 2). Applied: kit r3 scores what the receiver recovers, never what the sender says it sent.
- Density gap: one 4,096-dimension hidden state holds more than 40,000 raw bits against about 15 to 17 bits per sampled token (WS05-SEC-01). This is the reference point for richness; a text format cannot approach it per token, so the measure is how little of the reasoning's structure it loses.

### Semantic converter corpus (dispositions 2026-12-16, intake closed except four manuscripts)

Read for all 32 unique files: opening lines and heading outlines, plus a keyword scan for reasoning-transfer terms (chain of thought, reasoning trace, thought chain), which found none. Read further: Protocol5 IOTA-1 Converter and Glyph Semantics (whole), Open Symbol Architecture (framing), Best Practices for a Bidirectional Converter (summary), JustAnIota Converter (evaluation metrics), Bidirectional Iota-1 Conversion (summary). Per-file dispositions are in `.uai/intake-index.uai`.

- Unicode glyph semantics and embeddings (17 files): out of scope for the protocol, since meaning comes from the registry, not from code points, glyphs or embeddings (decided in site 1.3.0). Kept as reference.
- Converter architecture and segmentation (7 files): input for a later English-to-line converter. Observation: the converter reports propose a "round-trip gist score" (English to format to English keeps the main idea), which matches the recovery score below; they also recommend rules-first, registry-backed matching, already the design.
- Strategy and positioning (4 files): roadmap observations (inter-agent standard, edge devices, provenance). Market figures not checked; no site change.
- Manuscripts (4 files: three Machine Economy, one Eviulon): out of scope for IOTA-1. Kept until the owner confirms removal.

### Owner observation 2026-12-16: frozen meaning

The owner pointed at single-rune domains (for example ᚨ.com, ᛚ.com) whose pages spell English in Elder Futhark runes, with the point that a language which no longer changes has no drift. Measured (o200k): one sentence costs 10 tokens in English and 198 in runes; Elder Futhark also merges letters (c/k/q, j/y, v/w), so it adds ambiguity. What is worth keeping is the freeze, and core@1 already states it: "Codes are never reused with a different meaning" and "New versions only add codes". The candidate keeps it: its two new flags are additions for a later registry version, not changes.

## Reasoning transfer

Defined 2026-12-16 by owner directive (`.uai/totem.uai`, IOTA-1 Purpose). The primary measure of IOTA-1 is how much of a sender's reasoning a receiver recovers per token, against English that carries the same items. Implemented in kit r3 (`build/agent-test-kit-r3/`); not run yet.

### Reference thought graph

A graph is the sender's whole reasoning about one problem, generated from a seed (`graphs.mjs`). Item kinds: conclusion (with confidence), observation, rival (ruled out, with the evidence), alternative (still possible, with confidence), assumption (a premise not checked), open question, step (with what it waits on) and risk. Edges (because, after) are probed through the questions: "what value ruled it out", "which ticket must finish right before". Every answer is a seeded literal (names, numbers with units, dates), so it cannot be guessed and changes between seeds; the scripted checks confirm that every answer is in the sender's notes and that no question contains an answer. Three graphs: diagnosis with rival causes (10 items, 15 questions), plan with dependencies (9 items, 13), estimate on assumptions (7 items, 12).

### Scoring

- Each question is scored exactly after normalization: identifiers ignore case, spaces, hyphens and a leading `#`; quantities compare number and unit; confidences accept 0..1 or percent within 0.01; lists must match as sets; dates exactly.
- Item score: the mean of its questions. Recovery: the mean over items, from 0 to 1, also reported per item kind.
- Detection: after the questions, the receiver reads three continuation steps, one with a changed literal, and names the step (half) and the value the message gave (half).
- A perfect transfer scores 1 and an empty one 0 (scripted check in `npm run dry`). The control arm `none` (no message) measures guessing.
- Fidelity per token: recovery per 100 delivered tokens, and the curve of recovery against delivered tokens (o200k) at budgets 50, 100 and 200. The kit cuts each message at the budget before delivery.
- Cost: billed per run (sender plus two receiver turns) from the API usage, with caching as billed and as if nothing were cached.

Arms: `alpha2` (published primer, 1,733 tokens), `alpha3c` (candidate primer, 578 tokens), `en-items` (English told to carry each item kind explicitly), `en-free` (concise English) and `json` (a given shape). Senders and receivers of the IOTA-1 arms get the primer. Direct API only; no sampling parameters for Claude; relay is a documented fallback whose cost figures are not comparable.

### Candidate 1.0.0-alpha.3.c1 (unpublished)

In site 1.5.0 it sat behind the version switch in `iota-1/iota1.js`; since 1.6.0 it exists only in kit r3's frozen copies (`build/agent-test-kit-r3/iota-1/`), and the switch carries draft m1. The published alpha.2 files were never changed.

- `ACT:label` names a statement (`INF:c1 ...`); `^label` cites it from anywhere in the same message, before or after, or from a later message of the session. Labels are unique in a session. Outside a session a `^ref` that matches no label is a warning (`unresolved_ref`), in a session an error.
- `+assume` (a premise not checked) and `+out` (considered and ruled out, the reason in `because`) as candidate flags.
- `value~70%` puts a confidence on one value, so a list can carry rival values: `is payout-4~80%,cache-flush~15%`. `conf` takes 0..1 or 0%..100%, and the candidate checks the range.
- Primer: 578 tokens, example-led, 30 core codes plus `#word` and `"text"` for anything else; habit rules: label only what is cited, cite instead of restating, conclusion first, spend the budget on claims, causes, numbers and rivals. Its examples share no scenario, name or literal with the kit tasks (checked).
- Vectors: 21 hand-written candidate vectors in `build/iota-1/candidate/vectors-1.0.0-alpha.3.c1.json`, digests computed in Python; the 79 alpha.2 vectors still pass.

Measured with `measure.mjs` (o200k, hand-written messages carrying the whole graph, mean of seeds 1 to 5):

| Task | Notes | alpha2 | alpha3c | en-items | json |
| --- | ---: | ---: | ---: | ---: | ---: |
| diagnosis | 217 | 150 | 154 | 154 | 206 |
| plan | 233 | 171 | 162 | 159 | 217 |
| estimate | 135 | 117 | 125 | 93 | 147 |

Cost of each addition inside the candidate messages (tokens per message, mean of 15): labels 10.7, citations 16, flags 6.7, value confidence 1.7; the percent spelling saves 2. `+assume` is 5 tokens cheaper than alpha.2's `because "assumed, not checked"`. The `#` on words outside the registry costs 6.7 per message (an open vocabulary would drop it; not adopted, see Unresolved conflicts).

Reading: written by hand, the candidate is not shorter than terse English that carries the same items, and on the estimate graph it is 34% longer. Its case rests on recovery (exact citations, explicit status of each item, validation), which only the agent test can show. Not a claim.

Not adopted, recorded: implicit statement numbers (`^2` for the second statement) would save the label cost and 1 token per citation, but ask receivers to count statements.

### Draft c2 (dropped)

Started and dropped on 2026-12-16, never released. One item per line with a sign for its kind (`=` claim, `.` fact, `~` assumed, `x` ruled out, `?` open, `>` step), a one-letter label, `@85` for confidence and `<bc` for "rests on b and c", in plain English words. Hand-written messages for the kit graphs (o200k, seeds 1 to 20): diagnosis 107 tokens against 155 for `en-items`, plan 112 against 161, estimate 76 against 93 (18 to 31% fewer), but only 4 to 13% fewer than English written with the same terse wording; most of the gain was wording. Micro-measurements that carry over to any wire form: a sign plus a space at a line start costs 1 token, a confidence written `@85` costs 2 (against 4 for `conf 0.85`), letter references `<bc` cost 2 (against 4 for `<2,3`), rates `2400/min` cost 1 (against 4 for `per 1min`), and an optional marker saves 3 to 4. Dropped because its words are English (TABOO-03).

### Draft m1 (unpublished, 2026-12-16)

1.0.0-alpha.3.m1 is the first draft written for the wire-form directive (`.uai/totem.uai` "IOTA-1 Wire Form", `.uai/taboo.uai` TABOO-03): a machine code, not a human language. It sits behind the version switch in `iota-1/iota1.js` in place of c1 (kit r3 keeps c1 in its frozen copies). Files: primer and 21 vectors in `build/iota-1/candidate/`, the TABOO-03 check and a draft word list in `build/iota-1/m1/`, kit r4 (draft, held) in `build/agent-test-kit-r4/`.

- One item per line, starting with a sign: `⇒` conclusion, `•` fact, `◇` premise not checked, `¬` ruled out, `¿` open question, `→` step, `✓` done, `‼` error, `·` note. Each sign costs 1 token at a line start in both tokenizers. A lowercase letter after the sign is a label; `←bc` at the end of a line says the item rests on b and c (reasons, or steps that come first), forward references allowed.
- `@70` is a confidence of 70% on the value or conclusion before it; rival values are a list (`x @70, y @20`).
- Relations are symbols: `<` before, `>` after or since, `≤` `≥`, `↑` `↓` raise or lower to, `≈`, `×` times, `/` per, `→` to, `Σ` total.
- Exact values as in alpha.2, plus rates (`2400/min`, `15%/mo`) and ranges whose end carries the unit (`150..200usd`). A token that starts with a digit, after at most one relation sign, must be an exact value.
- Words: no English; each content word comes from another language, mixed so that no language supplies more than a third of the words. Chinese and Japanese words go without spaces. Names, numbers and quoted text are exact data and exempt.
- JSON form `{"iota": 1, "items": [{kind, label, parts: [{text, conf}], rests}]}` is lossless; the gloss renders kinds and relations in English or Chinese and, with a loaded word list (`IOTA1.useLexicon`), annotates known words with their concept.

TABOO-03 check (`build/iota-1/m1/taboo03.py`, wordfreq): content words are counted after removing exact data (quoted text, anything with a digit, names joined with - _ . / : @, single letters); a word counts for every language where its Zipf frequency is at least 3.0. A message passes when no language, English included, reaches more than one third of its words. Known limit: a name made of English words joined by a hyphen (for example `cache-flush`) counts as data.

Measured with `node measure.mjs` in kit r4 (hand-written messages carrying the whole graph, mean of seeds 1 to 20, o200k / cl100k):

| Task | Notes | alpha.2 | c1 | m1 | en-items | et | JSON | m1 against en-items | m1 against et |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| diagnosis | 217 | 151 / 152 | 155 / 157 | 107 / 128 | 155 / 155 | 123 / 124 | 205 / 195 | −31% / −17% | −13% / +3% |
| plan | 235 | 173 / 178 | 163 / 168 | 124 / 151 | 161 / 163 | 117 / 120 | 218 / 212 | −23% / −8% | +6% / +25% |
| estimate | 135 | 117 / 121 | 125 / 129 | 80 / 95 | 93 / 96 | 87 / 91 | 147 / 142 | −14% / −1% | −8% / +4% |

`et` is terse English with the same wording as m1, to separate the format from wording. TABOO-03 on the same messages: m1 60 of 60 pass (mean share of the most-used language 0.32, English 0.03); `en-items` 0 of 60 (0.99) and alpha.2 0 of 60 (1.0, its codes are English words). The m1 primer example passes (0.22). Primer: 598 / 629 tokens (alpha.2: 1,733 / 1,734).

What each choice costs or saves inside the m1 messages (tokens per message, o200k / cl100k): the signs save 8.7 / 6.7 against English status words ("Ruled out:", "Assumed:"); labels and references cost 8.3 / 8.3; `@70` saves 1 / 1.3 against "(70%)"; spacing CJK words away from other scripts costs nothing. Words in other languages cost more than English: from the draft list of 50 concepts, mean tokens per concept (o200k / cl100k) en 1 / 1, fr 1.18 / 1.6, es 1.2 / 1.66, de 1.4 / 2.02, ko 1.48 / 2.92, ru 1.66 / 3.02, zh 2.26 / 3.24, ja 2.58 / 3.76, el 2.94 / 7.5.

Reading: written by hand, m1 carries the whole graph in fewer tokens than `en-items` on all three graphs in both tokenizers, but the margin is thin in cl100k on the estimate graph (−1%). Against English with the same wording it is shorter on two graphs in o200k and longer on plan (+6%) and in cl100k. The structure saves tokens; the mixed vocabulary costs them back. The hand-written messages sit close to the one-third threshold (0.32), so senders that drift towards one language will fail it. Whether models read and write m1 at all is untested: that is kit r4. Not a claim.

Open problems recorded: content words outside any list (the sender chooses languages freely; the list in `lexicon.json` is for measurement, not a registry); senders keeping the balance; cl100k costs of Cyrillic, Korean and Greek; whether a third is the right threshold.

### Draft m1 hardened (2026-12-17)

Changes measured in kit r4 (`node measure.mjs`, seeds 1 to 20, o200k / cl100k), before any agent test:

- The m1 messages became templates with concept slots (`graphs.mjs`, `m1t`), so word-choice policies can be compared on identical messages. Two redundant words were dropped from the estimate template (the word "price" before a usd amount, "applies" after "pricing"), and the same two from the same-wording English baseline (`et`).
- The word list grew to 52 concepts in fifteen languages (added pt, it, nl, sv, pl, tr, id). `build/iota-1/m1/vocab.json`, generated by `select.py`, records each form's token costs and the languages in which it is a common word, so policies can skip forms that read as English.
- Four policies compared on the same 60 messages:

| Policy | diagnosis | plan | estimate | TABOO-03 pass | top-language share, mean / worst |
| --- | ---: | ---: | ---: | ---: | ---: |
| rotation (the primer's rule) | 112 / 133 (−28% / −14%) | 125 / 145 (−22% / −12%) | 78 / 92 (−16% / −4%) | 60 of 60 | 0.24 / 0.30 |
| fixed (one balanced form per concept) | 102 / 113 (−34% / −27%) | 115 / 135 (−28% / −18%) | 76 / 85 (−18% / −12%) | 40 of 60 | 0.27 / 0.40 |
| cheapest (no balance) | 100 / 106 (−36% / −32%) | 113 / 129 (−29% / −21%) | 74 / 82 (−21% / −15%) | 0 of 60 | 0.50 / 0.69 |
| hand (site 1.6.0 words) | 107 / 128 (−31% / −17%) | 124 / 151 (−23% / −8%) | 80 / 95 (−14% / −1%) | 60 of 60 | 0.32 / 0.33 |

Percentages are against `en-items`.

- Chosen: rotation. Each new content word takes the next language of a cycle (español, русский, Deutsch, Türkçe, Indonesia, 한국어, polski, Nederlands); a concept that comes back keeps its first form; a form that is also an English word is skipped. It is the only policy that passes on every message with margin (worst 0.30 against the 1/3 limit, up from 0.33), and a sender can follow it from one primer line. A fixed vocabulary is 6 to 13 points cheaper in cl100k, but cannot hold the balance message by message (20 of 60 fail once two words of a short message share a language) and would need a list too long for the primer. The cheapest forms fail everywhere: they pile up in related Romance languages.
- Cycles compared and rejected: cycles with three Romance languages fail on 20 of 60 messages because their words count for several of those languages at once (for example "causa" counts for es, pt and it), and Latin-script cycles without Cyrillic or Hangul fail on 20 of 60. The chosen cycle mixes three scripts (Latin, Cyrillic, Hangul) and six language families (Romance, Slavic, Germanic, Turkic, Austronesian, Korean).
- Primer: 587 / 620 tokens with the rotation rule, the example rewritten to follow it, and the example passing TABOO-03 at 0.22 with no English words.
- Cost against terse English with the same wording (`et`): −9% / +7% (diagnosis), +7% / +20% (plan), −7% / +5% (estimate). In cl100k, words from other languages cost more than the signs save once English wording is equally terse.

### Decision rule (set before results)

Keep a candidate addition for alpha.3 only if, with Claude Opus 5.5 and a second model where available, `alpha3c` recovers at least as much as `en-items` at every budget and more recovery per 100 tokens at 100 or 200, with at least 90% of its messages valid. Report its billed cost per run with and without caching beside every result, since the primer is paid on every call. If `en-items` matches or beats it, say so on the site and lead with the measured strengths (validation, exact literals, program receivers).

For kit r4 the same rule applies with `m1` in place of `alpha3c`, and at least 90% of the delivered m1 messages must pass TABOO-03 (`python3 m1/taboo03.py`).

## Open questions

- Whether glyph previews stay in tool output.
- Registry additions from agent tests (missing everyday concepts showed up as `rest="..."` in the converter: for example "board", "words", "full"; agent test 1 guessed `order` and `id`).
- Whether primer revision 2 closes the token gap with English (agent test 2, kit r2), and whether other models behave like Claude Opus 5.5.
- English to line converter quality: it is heuristic and informative only; agents write lines directly.
