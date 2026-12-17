# IOTA-1 research prompt 3: vocabulary and registry design

Date: 2026-12-16. Desk research plus local token measurement. No LLM API was called.

## How the numbers were produced

- **Token counts are measured** (o200k_base) unless labelled "estimate". I wrote a ~30-line BPE counter in Node that reads the o200k_base rank table shipped as data in the npm package js-tiktoken 1.0.21 ([tarball](https://registry.npmjs.org/js-tiktoken/-/js-tiktoken-1.0.21.tgz)). I fetched it with `npm pack` and extracted it; nothing was installed and none of its code was run. The counter reproduces the exact token ids of all four o200k_base examples in [OpenAI's cookbook](https://developers.openai.com/cookbook/examples/how_to_count_tokens_with_tiktoken), and [24912, 2375] for "hello world".
- **Encodings are hand-written by me, not model output.** One author writing every arm favours the arm he recommends; section 4 is the model experiment that should replace this analysis.
- I could not see the 260-code registry. In design A, a word is assumed missing only where the test evidence says so (order, id, rows, rate, reason, refund) or the word is domain-specific (tax, rounding, median, breakdown, region).

## Measured facts that drive the design

1. **Plain English words cost about one token each, leading space included. Sigils cost extra.**

| Form | Tokens |
|---|---|
| ` median refund` | 2 |
| ` median_refund` | 3 |
| ` x.median_refund` | 5 |
| ` return_rate` (same as ` return rate`) | 2 |
| ` #test_checkout_total` | 4 (3 without #) |
| ` "wrong size"` | 4 (2 unquoted) |
| ` (version new of report)` | 6 (` new_version`: 2) |

   `rows=48213` and `rows 48213` both cost 4. A glued unit saves nothing: ` 107.45usd` and ` 107.45 USD` are both 5.
2. **A DEF that names a concept by its own words never pays back.** ` DEF x.median_refund "median refund"` costs 10 tokens, and each later use costs 5 against 2 for `median refund`, so the loss grows with use. My rebuild of the four data-handoff DEFs measures 35 tokens (the test reported about 51 per run).
3. **The code list costs more than it earns.** 40 typical codes measured 40 tokens space-separated and 63 comma-separated, so 260 codes are roughly 260–410 tokens before glosses (estimate), consistent with "a third of the primer". Agents used about 23. That fits Zipf's law, where a few words carry most tokens ([Piantadosi 2014](https://pmc.ncbi.nlm.nih.gov/articles/PMC4176592)), and Heaps' law, where distinct words keep growing with text size ([Altmann & Gerlach](https://ar5iv.arxiv.org/html/1502.03296)). No fixed list covers the long tail.
4. **Side note:** mid-line ` REQ`, ` REJ` and ` BYE` cost 2 tokens each (` INF`, ` ASK`, ` DONE` cost 1). The marker `ɩ1` costs 3.

## 1. The designs ranked

### Rank 1 (recommended, "R"): open vocabulary, preferred core, facts as name=value, echo rule

Any lowercase English word or snake_case compound is content; only acts and role words are reserved. The core becomes *preferred*, not *required*, like FHIR's "extensible" binding: use a listed code "if any of the codes within the value set can apply", otherwise alternate codes or text ([HL7 FHIR R4](https://hl7.org/fhir/r4/codesystem-binding-strength.html)). Measured facts go as `name=value`, and the answerer reuses the asker's names.

- **Tokens:** lowest, 136 against 166 for English (−18%), and the 260-word list shrinks to about 40 preferred codes.
- **Ambiguity:** low. Words keep their English meaning, `_` makes a compound one field, and literals keep the capital/digit/`#` rule. The residual risk is synonyms (latency or response time): different form, same fact.
- **Guessability:** highest, because the model writes the word it would write anyway. In MTOB, example sentences and word lists helped models far more than grammar excerpts ([Tanzer et al.](https://ar5iv.labs.arxiv.org/html/2309.16575)), so leaning on the model's English needs the least teaching.
- **Consistency:** echoing makes the asker's coinage a session term, the "conceptual pact" people form by reusing each other's words ([Brennan & Clark 1996](https://www.cs.columbia.edu/~julia/papers/brennan96.pdf); [lexical entrainment](https://en.wikipedia.org/wiki/Lexical_entrainment)). In the test, B already echoed A's `x.return_rate`.
- **Versioning:** content words need none; only acts, roles and the core do. Older receivers still read new words because they are English, which is the substitution model the [W3C TAG](https://www.w3.org/2001/tag/doc/versioning-strategies-20070518.html) asks of forward-compatible languages.
- **Cons:** looser surface forms than a closed list, validators check syntax only, and echoing does not help a term's first use.

### Rank 2: pure open vocabulary ("B")

- **Pros:** −10% tokens (149), the most natural to write, the shortest primer.
- **Cons:** `rows 48213 return rate 6.8% top reason "wrong size"` has no field boundaries, and the five-forms problem returns.

### Rank 3: tiny core plus domain packs ("C")

- **Pros:** packs pin precise meanings for recurring domains, as schema.org's pending area does ([schema.org](https://www.w3.org/community/schemaorg/how-we-work/work-in-progress-mechanisms-webschemas-and-the-pending-area/)) and as JSON-LD contexts let "two applications use shortcut terms ... without losing accuracy" ([JSON-LD 1.1](https://w3c.github.io/json-ld-syntax/)). A pack could be named by its hash, as Agora names protocol documents ([Agora](https://arxiv.org/html/2410.11905v1)).
- **Cons:** a closed pack fails like the closed registry whenever a word falls outside it, which Heaps' law makes certain. Pack text is primer cost, and ` | reg=core,data` costs 5 tokens per message inline.
- **Verdict:** keep packs only as optional must-ignore precision layers on R. No message should need a pack to be understood.

### Rank 4: name=value only ("D")

- **Pros:** most regular for facts; 515 bytes (−17%) and 153 tokens (−8%).
- **Cons:** actions read badly as pairs (`REQ do=open_pr reply=pr_id`), and invented verb keys bring variance back. Use pairs for facts, not for everything.

### Rank 5: DEF only for concepts used three or more times ("E")

- A policy, not a vocabulary. With a closed registry it forces quoted text: variant A3 measures 179 tokens (+8%). By finding 2, three uses do not pay when the name equals its gloss. The useful test is tokens saved, not uses counted.

### Rank 6: closed registry, as now ("A")

- **Tokens:** 246 (+48%) with the DEFs "never guess" requires, plus about 260–410 list tokens in the primer (estimate).
- **In practice:** agents guessed codes outside the registry and never sent ERR unknown_concept.
- **Versioning:** every missing word means a release. The `x.` prefix repeats the "X-" mistake: experimental names "leak" into standard use and force migration, which "introduces interoperability issues" ([RFC 6648](https://www.rfc-editor.org/rfc/rfc6648.html)). It also collides with dotted file names, the cause of most of the 19 validator failures.
- **Pro:** exact surface forms, which suit a program rather than a model.

### Analogues

- **FIPA ACL** kept content vocabulary out of the message language: `ontology` "denotes the ontology(s) used to give a meaning to the symbols in the content expression" ([FIPA SC00061 mirror](https://www.dca.fee.unicamp.br/projects/sapiens/Resources/Agents/Platforms/FIPA/specs/fipa00061/XC00061E.html)). For LLMs, English can be the default ontology.
- **IANA policies** run from Private Use ("no attempt is made to prevent multiple sites from using the same value") to Expert Review and Standards Action ([RFC 8126](https://www.rfc-editor.org/rfc/rfc8126.html)): session DEF is Private Use, the core is Expert Review. RFC 6838 calls its unregistered `x.` tree "strongly discouraged" ([RFC 6838](https://rfc-editor.org/rfc/rfc6838.html)).
- **Simplified Technical English** pairs about 900 approved words ("one word, one part of speech, one meaning") with open technical nouns and verbs ([Wikipedia](https://en.wikipedia.org/wiki/Simplified_Technical_English)), which is design R. **SNOMED CT** composes meanings rather than listing each one ([SNOMED](https://docs.snomed.org/snomed-ct-practical-guides/snomed-ct-postcoordination-guide/snomed-ct-expressions/precoordination-and-postcoordination)), as `new_version` does.
- **Teaching a new format costs prompt tokens.** TOON "only achieves a positive token trade-off when the generated output is large enough" ([TOON vs JSON](https://arxiv.org/html/2603.03306)). The big token cuts came from training ("less than 10% tokens", [Optima](https://arxiv.org/abs/2410.08115)), not from prompting. Both argue for a short primer.

## 2. Proposed primer rule text (117 words by `wc`, 164 tokens measured)

> Vocabulary. Content words are plain lowercase English, the word an engineer would write (rows, refund, latency). Join a multiword concept with _ in English order (return_rate, order_total, new_version). Give measured facts as name=value (rows=120 error_rate=2%); ask with ASK a,b of X or want=a,b. Reuse the other agent's exact names. Core codes below are preferred where they fit, not a limit. Never invent opaque abbreviations. DEF only to pin a meaning narrower than the English word, or to alias a phrase of 4+ words used 3+ times. ERR ambiguous of <word> only when a word has two plausible readings here. Values with a capital, digit or - . / : @ are literals; mark other literal values #name.

**What the rule depends on:**

- The `x.` prefix goes, so DEF names are plain words.
- The list is cut to about 40 codes whose meaning is narrower than English (about 40–65 tokens, estimate), which shrinks the primer by roughly 250–350 tokens per agent (estimate).
- The validator accepts any `[a-z][a-z_]*` as content and reads dotted names such as `returns_nov.csv` as literals.

## 3. The ten sentences in design R

Bytes are UTF-8; tokens are o200k_base, measured.

| # | English bytes/tokens | R encoding | Bytes | Tokens |
|---|---|---|---|---|
| 1 | 36/11 | `DONE test in release-2.4 n 214` | 30 | 11 |
| 2 | 112/27 | `INF #test_checkout_total is fail order_total=107.45usd expected=107.46usd cause=tax_rounding` | 92 | 25 |
| 3 | 59/16 | `INF payment-gateway latency=812ms limit=500ms` | 45 | 12 |
| 4 | 39/10 | `REQ create pr want=id` | 21 | 5 |
| 5 | 28/9 | `INF pr is PR-1187` | 17 | 7 |
| 6 | 92/21 | `ASK rows,return_rate,top_reason,median_refund of returns_nov.csv` | 64 | 17 |
| 7 | 102/34 | `INF rows=48213 return_rate=6.8% top_reason="wrong size" median_refund=23.45eur` | 78 | 26 |
| 8 | 40/9 | `REQ add breakdown by region to report` | 37 | 7 |
| 9 | 60/17 | `INF new_version at https://reports.example.com/r/7781-v2` | 56 | 15 |
| 10 | 52/12 | `ASK slot len=60min in my_free for you` | 37 | 11 |
| **Total** | **620/166** | | **477 (−23%)** | **136 (−18.1%)** |

All designs on the same ten sentences:

| Design | Bytes | Tokens | Tokens vs English |
|---|---|---|---|
| A, closed registry with DEFs | 849 | 246 | +48.2% |
| A3, closed registry with quoted text | 602 | 179 | +7.8% |
| B, pure open vocabulary | 549 | 149 | −10.2% |
| D, name=value only | 515 | 153 | −7.8% |
| R, recommended | 477 | 136 | −18.1% |

**Risks in R, from my own reading (not model-tested):**

- Line 1: `DONE` might be read as "passed" rather than "ran".
- Line 4: `want=id` is new and needs one primer example.
- Line 10: `my_free` is vague; a real message would list the ranges.
- Lines 2 and 7: lowercased units change the source literal's case. I suggest allowing units as written (`107.45USD` also costs 5 tokens) so literals stay byte-exact.

Every other literal is copied byte for byte.

**R does not fix the whole result.** These are single sentences, and the test lost mainly through DEFs, extra statements, headers and length. Even without its 51 DEF tokens, data-handoff stays at 221 against 125.8 for English. Fixing the vocabulary is necessary but not enough.

## 4. Experiment to confirm or reject

**Arms:**

- P0: current closed-registry primer.
- P1: recommended rule, 40 preferred codes, no `x.`.
- P2: pure open vocabulary.
- P3: core plus packs in the system prompt.
- P4: concise English.
- Ablation: P1 without the "Reuse ... names" sentence.

**Stage 1: encode and decode.**

- Material: the ten sentences plus 40 held-out sentences from domains with no pack or primer example (billing, logistics, HR, security).
- An encoder with the arm's primer encodes each sentence five times at temperature 1; a fresh decoder with the same primer renders it back in English.
- Scoring: every literal by exact match; every relation by a judge model, with a human check on 20%.
- Also record o200k tokens, bytes, DEFs, invented codes, ERRs, validator passes, and form entropy (distinct forms per concept across the five samples).

**Stage 2:** rerun the three tasks with 10 runs per arm, reporting message and system-prompt tokens separately and in total.

**Accept P1** if, with paired bootstrap 95% confidence intervals:

- literal recovery is at least 99.5% and no worse than P0;
- relation recovery is within 1 point of P0;
- Stage 1 tokens are at least 15% below P4;
- DEFs stay under 0.2 per conversation;
- validator passes are at least 95%;
- success is no worse than P0.

Reject P1 otherwise. Keep P3 only if it beats P1 on held-out domains.

## References (all opened)

- HL7 FHIR R4 binding strength: https://hl7.org/fhir/r4/codesystem-binding-strength.html
- RFC 8126: https://www.rfc-editor.org/rfc/rfc8126.html
- RFC 6648: https://www.rfc-editor.org/rfc/rfc6648.html
- RFC 6838: https://rfc-editor.org/rfc/rfc6838.html
- W3C TAG versioning strategies: https://www.w3.org/2001/tag/doc/versioning-strategies-20070518.html
- JSON-LD 1.1: https://w3c.github.io/json-ld-syntax/
- schema.org pending area: https://www.w3.org/community/schemaorg/how-we-work/work-in-progress-mechanisms-webschemas-and-the-pending-area/
- FIPA ACL message structure (mirror): https://www.dca.fee.unicamp.br/projects/sapiens/Resources/Agents/Platforms/FIPA/specs/fipa00061/XC00061E.html
- Simplified Technical English (Wikipedia, secondary): https://en.wikipedia.org/wiki/Simplified_Technical_English
- SNOMED CT pre- and postcoordination: https://docs.snomed.org/snomed-ct-practical-guides/snomed-ct-postcoordination-guide/snomed-ct-expressions/precoordination-and-postcoordination
- Agora: https://arxiv.org/html/2410.11905v1
- Optima: https://arxiv.org/abs/2410.08115
- TOON vs JSON: https://arxiv.org/html/2603.03306
- MTOB: https://ar5iv.labs.arxiv.org/html/2309.16575
- Brennan & Clark 1996: https://www.cs.columbia.edu/~julia/papers/brennan96.pdf
- Piantadosi 2014: https://pmc.ncbi.nlm.nih.gov/articles/PMC4176592
- Altmann & Gerlach: https://ar5iv.arxiv.org/html/1502.03296
- OpenAI cookbook, token counting: https://developers.openai.com/cookbook/examples/how_to_count_tokens_with_tiktoken

**Not verified:** the real 260-code registry, so design A's code membership is assumed; and the conceptual-pact details (partner-specific, shortening), which the fetch reported from the paper's body rather than its abstract.
