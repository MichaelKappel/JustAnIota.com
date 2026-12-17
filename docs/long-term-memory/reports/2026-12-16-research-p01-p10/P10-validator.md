# IOTA-1 validator: strictness, recovery and error reporting

Prompt 10 research note, 2026-12-16. Estimates are marked **(est.)**.

## Summary

1. **Recovery is for reporting; severity is policy.** Every level recovers and reports everything; the level only sets severities.
2. **Commit on parse.** A header id and every DEF that parses on its own are kept, even when other statements on the line fail. In the six failing lines shown, this alone removes 6 of 12 errors.
3. **Every error is root or knock-on**, and has a basis: `spec`, `spec_gap` (the primer does not say it) or `validator_conflict` (the primer and the validator disagree). Benchmarks score root `spec` errors.
4. **The primer wins the dotted-name conflict.** A dotted token is namespaced only when its prefix is a registered namespace (today only `x`).
5. **Receivers ERR only when a root error blocks the next action.** In the test no agent sent an ERR, and all 15 conversations succeeded.

## 1. What existing designs teach

| Design | Stance | Lesson for IOTA-1 |
|---|---|---|
| Postel, RFC 1122 | "Be liberal in what you accept, and conservative in what you send" ([RFC 1122 §1.2.2](https://freesoft.org/CIE/RFC/1122/9.htm)) | Costs 0 tokens; the debt comes later |
| RFC 9413 (IAB) | Tolerance lets "a flaw … become entrenched as a de facto standard"; favours "virtuous intolerance", explicit errors to the sender and active spec maintenance ([RFC 9413](https://www.rfc-editor.org/rfc/rfc9413.html)) | Be strict in tests; fix the spec, not work around it |
| Allman (2011) | Liberal acceptance "can contribute to security problems" ([copy](https://www.gaertner.de/~neitzel/clt/umlauts/rpr.html)) | Lenient only where precision is safe |
| LangSec | "Apply full recognition to inputs before processing them"; endpoint parsers must agree ([slogans](https://sergey.cs.dartmouth.edu/langsec/occupy/)) | Primer vs validator is a parser differential |
| HTML (WHATWG) | Error handling "is well-defined"; named errors such as `duplicate-attribute` have set recoveries ([§13.2.2](https://html.spec.whatwg.org/multipage/parsing.html)) | Named codes, one deterministic recovery each |
| XML 1.0 | A fatal error must be detected and reported; the processor may keep looking for errors but must stop normal processing ([W3C](https://www.w3.org/2003/glossary/keyword/All/fatal%20error.html)) | Report everything, act on nothing invalid |
| JSON5; I-JSON | JSON5 "may accept non-JSON5 forms" ([spec](https://spec.json5.org/)); I-JSON is a strict profile with must-ignore for unknown members ([RFC 7493](https://www.rfc-editor.org/rfc/rfc7493)) | Levels are profiles; lenient is a superset |
| TOML 1.0 | Invalid documents must error; a dot is structure, so `"127.0.0.1"` is quoted ([toml.io](https://toml.io/en/latest)) | The opposite answer to the dot question |
| Protobuf | Unknown fields and enum values are kept and written back out ([proto3](https://protobuf.dev/programming-guides/proto3/)) | Keep unknown concepts as unresolved atoms |
| Kubernetes | `Strict`, `Warn` and `Ignore` field validation, chosen per request ([KEP-2885](https://www.kubernetes.dev/resources/keps/2885/)) | The caller chooses the level |
| Bison; Ramsey | Bison suppresses messages until 3 tokens shift ([manual](https://www.gnu.org/software/bison/manual/html_node/Error-Recovery.html)); in cascades "only the first represents a true error" ([Ramsey](https://www.cs.tufts.edu/~nr/pubs/error-abstract.html)) | Tag knock-ons; don't hide them |
| Constrained decoding | GBNF ([llama.cpp](https://raw.githubusercontent.com/ggml-org/llama.cpp/HEAD/grammars/README.md)), Lark CFG ([OpenAI](https://developers.openai.com/cookbook/examples/gpt-5/gpt-5_new_params_and_tools)), JSON Schema ([Claude](https://platform.claude.com/docs/en/build-with-claude/structured-outputs)) | Only where the runtime controls decoding; not in this test's text relay |
| Validate and retry | Send the error back and ask again ([Instructor](https://python.useinstructor.com/concepts/reask_validation)); feedback raised accuracy by up to 12% ([Self-Debug](https://arxiv.org/abs/2304.05128v2)) | Error text must be precise and short |

**What constrained decoding and retry cost.**
- **Compile time.** Claude compiles each schema to a grammar: extra latency on first use, 24-hour cache, and an injected system prompt that adds input tokens ([docs](https://platform.claude.com/docs/en/build-with-claude/structured-outputs)). JSONSchemaBench measured compile times of 0.00–0.05 s (Guidance, llama.cpp), 0.11–0.30 s (XGrammar) and 3.48–8.05 s (Outlines) ([Geng et al.](https://arxiv.org/html/2501.10868v3)).
- **Per-token speed.** Unconstrained decoding took about 15–17 ms per token; constrained, Outlines took 30–47 ms and llama.cpp 27–30 ms, while Guidance took 6–9 ms because it fast-forwards forced tokens (same source). XGrammar claims "near-zero overhead" ([arXiv](https://arxiv.org/abs/2411.15100)).
- **Quality** is contested. Tam et al. report reasoning declines under format restrictions ([arXiv](https://arxiv.org/abs/2408.02442)); the .txt rebuttal found structured output equal or better ([dottxt](https://blog.dottxt.ai/say-what-you-mean.html)). Constraints can also distort the output distribution ([GAD](https://arxiv.org/abs/2405.21047)).
- **DEFs** grow during a session, so a fixed grammar cannot hold them (est.).
- **Retry.** Each retry is one more turn: the failed line plus a 10–20-token ERR (est.). IOTA-1 already used 7.5–116% more tokens than English; false-positive retries widen that gap.

## 2. Validator specification

### 2.1 Levels

| | `strict` (conformance, CI) | `normal` (reference, benchmarks) | `lenient` (receiver runtime) |
|---|---|---|---|
| Deviations canonicalization fixes (§2.3) | error | warning | normalized, plus info |
| `spec_gap` findings | warning | info | silent |
| Unknown or undefined concept | error | error | error, passed through as an unresolved atom |
| Literal risk (missing zone, unterminated string, broken quantity) | error | error | error, never repaired |

**Line verdicts:**
- `valid`: no findings.
- `valid_with_warnings`: warnings or info only.
- `invalid`: at least one error.
- `fatal`: the line cannot be split into a header and statements, so nothing on it is committed.

### 2.2 Processing and recovery

- **P1.** Split off the header at the last top-level ` | `, then split the body into statements at top-level act words.
- **P2. Header first.** If the header parses, commit its `id` and the line's status. A `re=` to an invalid message is still valid.
- **P3. DEFs next.** Commit each DEF that is valid on its own. A use before a same-line DEF gets `def_after_use`.
- **P4. Other statements one at a time.** A failing statement is marked `degraded` (kept, with the unresolved atom) or `rejected` (its structure is lost). Neighbouring statements are unaffected.
- **P5. Deterministic repairs, made only to keep parsing:** close parentheses at the end of the line; an unterminated string runs to the end of the line, so the header is lost; for a duplicate header field, the first value wins.
- **P6. Knock-ons.** An error that follows only from an earlier error gets `role: knockon` and `caused_by` (ids can point across lines). This covers `unknown_ref` to an id that was lost, `concept_before_def` after a failed DEF, and errors inside a failed parent frame.
- **P7. Basis.** Each rule records whether the primer states it. That sets `spec_gap` (primer silent) or `validator_conflict` (primer examples contradict the rule).
- **P8. Agent-facing output:** at most 3 root errors, each with a fix; knock-ons vanish once roots are fixed.

### 2.3 Canonicalization (preserves literals)

- **C1.** Collapse whitespace between tokens to one space, and trim the ends.
- **C2.** Map a fixed short list of marker look-alikes (such as Greek ι U+03B9) to `ɩ1`, with a warning. Unicode defines confusable strings as those with equal skeletons ([UTS #39](https://www.unicode.org/reports/tr39/tr39-25.html)), but a general confusables map would touch literals.
- **C3.** Order header fields `id re from to t v reg lvl`. The canonical form is for hashing only, as with [JCS](https://www.rfc-editor.org/rfc/rfc8785).
- **C4, `lenient` only.** Upper-case an act word found in act position.
- **C5. Never change** identifiers, numbers, units, dates, zones, URLs or `"text"`. Never add a missing zone, and never fill in an unknown code.

### 2.4 Error taxonomy

| Class | Codes |
|---|---|
| Lexical | `marker_missing`, `marker_confusable`, `bad_encoding`, `unterminated_string`, `bad_quantity`, `datetime_missing_zone`, `bad_range` |
| Syntax | `unknown_act`, `missing_head`, `role_without_value`, `unbalanced_paren`, `header_unparsable` |
| Resolution | `unknown_concept`, `unknown_namespace`, `concept_before_def`, `def_after_use`, `duplicate_def`, `unknown_ref`, `duplicate_id` |
| Header | `header_field_misplaced`, `unknown_header_field`, `duplicate_header_field`, `version_mismatch` |
| Lint (`strict` only) | `redundant_field`, `non_canonical`, `ambiguous_identifier` |

**Spec decision on `v=`.** Allow it on any message, since the primer never forbids it. Raise `version_mismatch` only when it differs from the version agreed in HI. At `strict`, an extra `v=` is `redundant_field`.

**Unknown concepts (`order`, `id`).** These remain errors, because the vocabulary is closed. Each carries a fix (a `DEF` or nearest registry word) and is logged as registry-gap telemetry (RFC 9413 maintenance). I recommend adding `id` to the registry: it is already a header field, and "id of pr" is a common need.

### 2.5 The dotted-name conflict

The options:
- **(A) The primer wins.** `p.rest` is namespaced only if `p` is a registered namespace (today `x`); any other dotted token is a bare identifier.
- **(B) The validator wins.** A dot always means a namespace, and dotted identifiers need `#` or quotes, as in TOML.
- **(C) A new namespace sigil.**

**Decision: (A).**
- Agents learn the language only from the primer, and the failures show that they followed it. The disagreement is a LangSec parser differential.
- (A) costs 0 tokens. (B) costs about 1 token per file or host name (est.) and contradicts the primer's rule that a dot makes an identifier bare.
- (A) stays deterministic, because the namespace set is part of the registry version. Adding a namespace becomes a breaking change.
- TOML can require quotes because its readers study the full spec; IOTA-1's fits in about 1,500 tokens.

**Residual case.** An identifier whose first segment is a namespace (`x.csv`) is written `#x.csv`. At `strict`, a single-letter first segment is linted as `ambiguous_identifier`. That `#` is always allowed as an escape is my proposal.

### 2.6 What the receiving agent does

| Situation | Action |
|---|---|
| `valid` or `valid_with_warnings` | Proceed; say nothing |
| Root error in a statement the next action does not need | Proceed; no ERR |
| Root error that blocks the action (for example an unknown REQ head) | One `ERR <code>[,<code>] about <token> \| re=<id>` (illustrative), at most 3 codes; never guess |
| Ambiguous literal with a single-value answer (a missing zone) | `ASK` for that value only |
| `fatal` line | `ERR parse`, answering the latest message |
| Knock-ons, warnings | Never ERR |

A rejected line's DEFs and id survive (P2, P3); the sender resends only failed statements, `re=` the ERR.

## 3. Error report format (JSON Schema 2020-12)

Draws on [LSP diagnostics](https://www.llvm.org/doxygen/structllvm_1_1lsp_1_1Diagnostic.html), [JSON Schema output](https://json-schema.org/blog/posts/fixing-json-schema-output), [RFC 9457](https://datatracker.ietf.org/doc/html/rfc9457) and [JSON-RPC 2.0](https://www.jsonrpc.org/specification) errors.

```json
{"$schema":"https://json-schema.org/draft/2020-12/schema",
 "title":"IOTA-1 line report","type":"object",
 "required":["validator","line","verdict","committed","errors","counts"],
 "properties":{
  "validator":{"type":"object","required":["version","spec","registry","level"],
   "properties":{"version":{"type":"string"},"spec":{"type":"string"},
    "registry":{"type":"string"},"level":{"enum":["strict","normal","lenient"]}}},
  "line":{"type":"object","required":["index"],
   "properties":{"index":{"type":"integer"},"conversation":{"type":"string"},
    "message_id":{"type":["string","null"]}}},
  "verdict":{"enum":["valid","valid_with_warnings","invalid","fatal"]},
  "canonical":{"type":["string","null"]},
  "committed":{"type":"object","properties":{"id":{"type":["string","null"]},
   "defs":{"type":"array","items":{"type":"string"}}}},
  "statements":{"type":"array","items":{"type":"object","required":["index","act","status"],
   "properties":{"index":{"type":"integer"},"act":{"type":"string"},
    "status":{"enum":["accepted","degraded","rejected"]}}}},
  "errors":{"type":"array","items":{"type":"object",
   "required":["id","code","severity","role","basis","span"],
   "properties":{"id":{"type":"string","pattern":"^L[0-9]+\\.e[0-9]+$"},
    "code":{"type":"string"},
    "severity":{"enum":["fatal","error","warning","info"]},
    "role":{"enum":["root","knockon"]},
    "caused_by":{"type":"array","items":{"type":"string"}},
    "basis":{"enum":["spec","spec_gap","validator_conflict"]},
    "span":{"type":"array","items":{"type":"integer"},"minItems":2,"maxItems":2},
    "statement":{"type":"integer"},"token":{"type":"string"},
    "message":{"type":"string","maxLength":160},
    "suggest":{"type":"array","items":{"type":"string"}},
    "err_line":{"type":"string"}},
   "if":{"properties":{"role":{"const":"knockon"}}},"then":{"required":["caused_by"]}}},
  "counts":{"type":"object","required":["root","knockon","warning"],
   "properties":{"root":{"type":"integer"},"knockon":{"type":"integer"},"warning":{"type":"integer"}}}}}
```

`span` counts code points (end exclusive). `err_line` is the ready-to-send ERR line, built from root errors only.

## 4. Test cases (level `normal`, proposed rules)

Assumed: unflagged words are in the registry, earlier messages are valid, `…` is valid elided content. "Old" = the reference validator's report.

| # | Line | Verdict | Expected errors |
|---|---|---|---|
| T1 | `ɩ1 REQ run test in release-2.4 REQ report result to me due 2026-12-17T17:00Z \| v=1.0.0-alpha.2` (not HI; v matches) | `valid` | none (`strict`: `redundant_field`). Old: `header_field_misplaced` |
| T2 | `ɩ1 ACC DONE test in release-2.4 is fail n 2 INF total of test in release-2.4 is 214 ... INF fail of #test_checkout_total because (total of order is 107.45usd expected=107.46usd because "tax rounding") ... \| v=1.0.0-alpha.2` | `invalid` | e1 `unknown_concept` `order`, root, spec, statement `degraded`, suggest `DEF x.order "…"`. Old also flagged `v=` |
| T3 | `ɩ1 REQ fix #test_token_refresh in release-2.4 REQ create pr in release-2.4 REQ report id of pr to me \| re=b1 id=m2` | `invalid`; `valid` if `id` joins the registry | e1 `unknown_concept` `id`, root, spec, registry gap; `m2` committed |
| T4 | `ɩ1 BYE \| re=b2 id=m3` (b2 invalid, but its header parsed) | `valid` | none. Old: `unknown_ref` (a knock-on) |
| T5 | `DEF x.row_count "number of rows" DEF x.return_rate "return rate" DEF x.top_reason "top return reason" DEF x.median_refund "median refund" REQ report of returns_nov.csv with x.row_count,x.return_rate,x.top_reason,x.median_refund REQ send link of report to me \| id=m3` | `valid` | none. Old: `unknown_concept`, which is `validator_conflict` |
| T6 | `ACC DONE report of returns_nov.csv INF x.row_count is 48213 INF x.return_rate is 6.8% INF x.top_reason is "wrong size" INF x.median_refund is 23.45eur DONE send link of report is https://reports.example.com/r/7781 \| re=m3` | `valid` | none. Old rules: 1 root (`validator_conflict`) plus 4 `concept_before_def` and 1 `unknown_ref`, all knock-ons with `caused_by: [L5.e1]` |
| T7 | `REQ run test in feature-x` (first message, before HI) | `valid_with_warnings` | `marker_missing`, warning; canonical form adds `ɩ1` |
| T8 | `ι1 REQ run test in feature-x` (Greek iota) | `valid_with_warnings` | `marker_confusable`, warning (`strict`: error) |
| T9 | `ɩ1 REQ frobnicate test in feature-x \| id=m4` | `invalid` | `unknown_concept` `frobnicate`, root, spec; the receiver sends ERR |
| T10 | `INF x.p95 is 812ms` (no DEF anywhere) | `invalid` | `concept_before_def`, root, spec |
| T11 | `INF x.p95 is 812ms DEF x.p95 "95th percentile latency"` | `valid_with_warnings` | `def_after_use`, warning (`strict`: error) |
| T12 | `PRO meeting at 2026-12-23T15:00 len=30min` | `invalid` | `datetime_missing_zone`, root; never repaired; the receiver sends ASK |
| T13 | `INF fail because (time of auth-service is 31s max 30s` | `invalid` | `unbalanced_paren`, root; auto-closed, statement `degraded` |
| T14 | `REQ report of x.csv` (meant as a file) | `invalid` | `concept_before_def` `x.csv`, root, suggest `#x.csv`; `strict` adds `ambiguous_identifier` |
| T15 | Line 1: `INF x.top_reason is "wrong size \| id=m7`; line 2: `ACK \| re=m7` | Both `invalid` | L1.e1 `unterminated_string`, root (header lost); L2.e1 `unknown_ref`, knock-on, `caused_by: [L1.e1]` |

## 5. Proposed "valid lines" metric

For N IOTA-1 lines, with the validator version frozen before scoring:

- **RLV (raw line validity)** = lines with no error or fatal / N. Kept for continuity only.
- **RVL (root-valid lines)**, the headline = lines with no root `spec` error / N. Knock-ons, `spec_gap` and `validator_conflict` findings are listed separately as defects in the spec or validator.
- **Root density** = root errors per 100 lines, by basis and class.
- **KAF (knock-on amplification)** = (root + knock-on) / root. A high KAF means the validator recovers poorly.
- **SV (statement validity)** = accepted statements / all statements.
- **Impact** = share of root errors followed by ERR, ASK or repair, and of outcomes hurt.
- Report 95% Wilson intervals. The old 65 of 84 lines gives RLV 77.4% (67.4–85.0%), which I computed.
- Replay old transcripts with each validator version; report both.

**Worked example (only the 6 lines shown; the other 13 failing lines were not available):**
- **Old validator:** 12 errors, 6 root and 6 knock-on, so KAF = 2.0. The roots: `spec_gap` 2 (`v=`), `validator_conflict` 2 (namespace), `spec` 2 (`order`, `id`). One line failed only through knock-ons.
- **Proposed rules:** 2 of the 6 lines are root-invalid, or 1 if `id` joins the registry.
- **Not a comparison with English.** RVL is a diagnostic for IOTA-1 only, not part of the 15% token bar.

## 6. What I could not verify

- I did not read the published IOTA-1 spec, registry or validator. Whether `#` escapes dotted names, and whether `result` is in the registry, are assumptions.
- ERR and `#` token costs are estimates; o200k_base was not available.
- Allman's article: ACM site failed; I used a third-party copy.
- I did not check whether Claude's structured outputs support regex `pattern` or grammars beyond JSON Schema.
- I ran no validator; §4 verdicts are predictions of the proposed spec.
