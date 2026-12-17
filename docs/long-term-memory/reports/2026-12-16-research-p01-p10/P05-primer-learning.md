# Research report 05: How models learn the IOTA-1 primer in context

Prompt 5 of 10. Written 2026-12-16 by an independent research agent (Claude Opus 5.5).

> **Status: untested.** I could not call any LLM API from this environment, so **no primer variant in this report has been run on a model.** Everything under "predicted" is a hypothesis, not a measurement. The only measurements here are byte counts and the checker results on lines I wrote. Token counts are **estimates**: the o200k_base vocabulary could not be downloaded here (the host was blocked), so I counted o200k pre-tokenizer pieces, which is a lower bound on real tokens, and calibrated it on one published figure (see Appendix C). Every literature claim links to a page I opened.

---

## 0. Short answer

1. **Smallest primer.** A primer of about 939 bytes, **estimated ~286 to ~300 o200k tokens**, is my best guess at the floor for large models (Section 1). Below that you start losing things that cause validator failures: the reserved role words, the identifier `#` rule, and the "no header" rule. It is untested.
2. **Which parts do the work (predicted).** For *producing valid lines*, the work is done by (a) the one-line skeleton, (b) the role-word list, (c) the identifier/`#` rule with a dotted-file example, (d) a handful of diverse example lines, and (e) three behavioural rules: copy literals, use `"text"` when no code fits, no header except `re=`. The **JSON form does no work in agent-to-agent use** (it was never used). The **260-code list does little for large models' fact recovery** but probably does matter for validity, because without it models invent codes. Most of its value can be kept with a 15 to 40 code subset plus a `"text"` fallback. For *reading*, almost nothing in the primer is needed by a large model (point 3).
3. **Reading with no primer.** I predict yes for large models on most facts. IOTA-1 is English words plus standard literals (ISO times, URLs, quantities), and messages copy literals verbatim. I expect misreadings on the few non-English devices: `?` slots, `n` (count), `!` negation, `prog`/`conf` on a 0..1 scale, `^ref`/`re=`, and `x.` concepts whose `DEF` the reader did not see. I expect small models to do worse. Untested; Section 8 gives the test.
4. **The primer costs more than the format saves, and this dominates.** Using the test's own numbers and current Claude pricing, a 1,500-token primer costs more per conversation than a 15% message saving recovers, in every caching scenario, at these conversation lengths (Section 9). A ~300-token primer, cached as part of a stable prefix, could pay for itself. **Shrinking the primer is the biggest lever. Putting it first in the system prompt, so it can be cached, is the second.**
5. **The published primer has already moved.** Revision 2 (published 2026-12-16 at justaniota.com) fixes several failures the test saw. It says `v=` goes on HI only, it puts `#` on dotted lowercase names (the `returns_nov.csv` mismatch), it says DEF only pays for names used three or more times, and it says only the opener ends with BYE. It is also *larger* (~1,700 tokens by the publisher's estimate). Any new ablation should start from revision 2.
6. **There is a contamination risk in the test.** The primer examples (both the revision in the brief and revision 2) are near-templates of two test tasks: a failing test "because (time of auth-service is 31s max 30s)", and "PRO meeting at …", "INF Ana is available at …". Success on those tasks may partly reflect copying an example. The protocol adds two held-out tasks with no matching example.

---

## 1. The minimal primer (in full)

Size: **939 bytes (measured), 9 lines, 286 o200k pre-tokenizer pieces (measured lower bound), so about 286 to 300 tokens (estimate).** All three example lines pass the checker in Appendix A. No example reuses a name, number or time from the test tasks.

```text
IOTA-1, one line per message: ɩ1 ACT head [object] role value key=value ACT ... [| re=id]
Acts: HI ASK REQ INF PRO ACC REJ ACK DONE ERR CAN DEF BYE. ASK puts ? where the answer goes.
Roles (never role=): of is by to from in at with via as for about if because before after due eta n max min per prog pri conf
Names with a capital or - / : @ are bare, others take # (#q4.csv). "text" if no code fits. 812ms 3.1% 12.4eur. Lists a,b (no spaces).
Codes: me run fix test check report data file pr link time rate meeting ok fail done available
Copy literals exactly. Never invent a code; unknown code: ERR unknown_concept is "x". One line holds all. No header but re=; v= on first HI only. Opener ends with BYE.
ɩ1 HI REQ check data in #q4.csv REQ report fail to me due 17:00Z | v=1.0.0-alpha.2
HI DONE check n 9120 INF fail is #t1,#t2 because (time of api is 2s max 1s) INF "top cause" is "disk full"
PRO meeting at 2027-01-12T14:00Z..15:00Z
```

Design choices, each tied to an observed failure or to the literature:

| Line | Why it is there |
|---|---|
| Skeleton | Format is what in-context examples and descriptions teach most reliably ([Min et al. 2022](https://arxiv.org/abs/2202.12837)). One line shows the whole order: act, head, object, roles, key=value, header. |
| Act list + `?` | The acts are FIPA-style performatives the models already know, so naming them is enough (see 4.5). Only the `?` slot is non-obvious. |
| Roles, "never role=" | Role words are reserved. Writing `of=x` is a `reserved_key` error in the checker, and only the list tells a model which English prepositions are roles. |
| `#` rule with `#q4.csv` | This is the single rule that caused most of the 19 failed lines in the test (dotted name read as a namespaced code). It is shown with a dotted file name on purpose. |
| `"text" if no code fits` | Replaces both guessing (unknown_concept) and the over-literal DEF habit seen in the test. Matches revision-2 rule 8. |
| 17 codes | Only the codes the examples use plus the most common verbs and states. Everything else goes through `"text"` (Section 4.3). |
| "One line holds all", "No header but re=; v= on first HI only" | The test saw `v=` on every line and more lines and statements than needed. These are revision-2 rules 5 and 7 in a dozen tokens. |
| "Opener ends with BYE" | Revision-2 rule 9. The English arm's two failures were an early BYE, and this rule guards the IOTA arm against the same thing. |
| 3 examples | Diverse rather than similar examples: multi-statement line, list, nested `because` frame with `max`, `"text"`, a range ([Levy et al. 2023](https://arxiv.org/abs/2212.06800); [Anthropic: examples should be relevant, diverse, structured](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/multishot-prompting)). |

What it deliberately leaves out: the JSON form, limits (4096 bytes and so on), downgrade rules, most error codes, the unit list (it shows three units), the header field list, DEF and alias syntax, `!` negation, flags, and `^ref`. If the ablation shows that a small model needs any of these, add them back one at a time.

Two variants of the minimal primer are also part of the protocol:
- **M300-NOCODES**: the same text without the `Codes:` line (844 bytes, ~274 tokens est.). It tests whether the 17-code list earns its ~20 tokens.
- **M300-RULES-LAST**: the same text with the `Copy literals exactly ...` line moved to the end of the system prompt. It tests position (Section 4.6).

---

## 2. Facts about the primer this report is based on

**Two revisions exist.** The test used a primer of 5,641 bytes (about 1,500 tokens). On 2026-12-16 the publisher released **revision 2**: [IOTA-1 profile page](https://justaniota.com/specification/iota-1/), which links to [primer.txt](https://justaniota.com/iota-1/primer.txt) and describes it as "about 1,700 tokens". I read revision 2 through a fetch tool that renders the page. The copy I measured is **6,590 bytes**. Treat it as approximate, because the tool may have changed whitespace. The proxy here would not let me download the raw file.

**Section sizes of revision 2** (bytes measured on my copy, pieces from the estimator):

| Section | Bytes | % bytes | Pieces | % pieces |
|---|---:|---:|---:|---:|
| Title, source and registry lines | 307 | 4.7% | 88 | 5.3% |
| LINE (syntax) | 718 | 10.9% | 189 | 11.5% |
| VALUES (types) | 1,011 | 15.3% | 315 | 19.1% |
| ACTS | 802 | 12.2% | 225 | 13.6% |
| RULES (9) | 911 | 13.8% | 222 | 13.5% |
| JSON FORM | 337 | 5.1% | 95 | 5.8% |
| EXAMPLES (9 lines) | 598 | 9.1% | 192 | 11.6% |
| CORE CODES | 1,906 | 28.9% | 324 | 19.6% |
| **Total** | **6,590** | 100% | **1,650** | 100% |

Note: **the code list is 29% of the bytes but only ~20% of the tokens**, because each code is a common English word (usually one token). Cutting the code list saves less than its byte share suggests. VALUES and EXAMPLES are the densest sections in tokens per byte (about 3.1 to 3.2 bytes per piece, against 5.9 for the code list), because they are full of digits and symbols.

**What revision 2 changed that bears on the test's failures** (compare the brief with the [primer](https://justaniota.com/iota-1/primer.txt)):
- Identifiers: the brief describes "bare when they contain a capital, digit, - . / : or @". Revision 2 says bare only with "a capital letter or - / : @", and "a word of lowercase letters, digits, _ and one dot reads as a code", so `#sales_q3.csv` takes `#`. This settles the primer/validator disagreement in favour of the validator.
- Rule 7: "Leave out id= and re= unless you point back … After HI, leave out ɩ1, v= and reg=." The HI entry says "v= goes on HI only, never on other lines."
- Rule 8: "DEF pays off only for a name you use three times or more. Otherwise write the name as "text" or with codes."
- Rule 9: "Only the side that opened the session ends it."
- Rule 5 now says "Ask for everything you need in one message; answer everything asked … in one message."

These are exactly the fixes the test's error analysis points to, but **none of them has been tested**. They also made the primer about 200 tokens longer.

---

## 3. Literature review

### 3.1 Rules (descriptions) versus examples (demonstrations)

- **Examples teach format more than content.** In classification and multiple-choice tasks, replacing demonstration labels with random labels "barely hurts performance". What demonstrations convey is the label space, the input distribution and the overall sequence format ([Min et al., EMNLP 2022](https://arxiv.org/abs/2202.12837)). For IOTA-1 this suggests examples are an efficient way to teach the *line shape*, but not a reliable way to teach the *meaning* of rarely shown devices.
- **For a truly new language, examples beat grammar explanations.** On MTOB (translating Kalamang from a grammar book; [Tanzer et al. 2023](https://arxiv.org/abs/2309.16575)), [Aycock et al. (2024)](https://arxiv.org/abs/2409.19151) find "almost all improvements stem from the book's parallel examples rather than its grammatical explanations". They found "no evidence that long-context LLMs can make effective use of grammatical explanations" for translation, though grammatical material did help *linguistic* tasks such as grammaticality judgement. Encoding IOTA-1 is closer to translation; validating it is closer to grammaticality judgement. So examples should carry encoding, and a few rules should carry validity.
- **For tools and APIs, documentation can replace demonstrations.** Zero-shot prompts with only tool documentation performed about as well as few-shot prompts on six tasks, and clearly beat demonstrations without documentation on a benchmark with hundreds of APIs ([Hsieh et al. 2023](https://arxiv.org/abs/2308.00675)). The analogy for IOTA-1: when the vocabulary is large (260 codes, 25 roles), a description scales better than examples, which cannot show every code.
- **A grammar in the prompt helps DSL generation.** Attaching a small BNF grammar to each example, and having the model first predict the grammar it needs, made LLMs competitive on several DSL tasks ([Wang et al., Grammar Prompting, 2023](https://arxiv.org/abs/2305.19234)). This supports keeping a one-line skeleton or grammar.
- **Zero-shot can beat few-shot when the model already knows the task.** [Reynolds & McDonell (2021)](https://arxiv.org/abs/2102.07350) found "0-shot prompts can significantly outperform few-shot prompts" with GPT-3, and argued that examples mostly help the model *locate* a task it already knows. IOTA-1 is mostly known material (speech acts, English prepositions, ISO literals), so a short description may locate it.
- **Explanations attached to examples help large models only.** Adding explanations to few-shot examples helps large LMs, and only large models benefit ([Lampinen et al. 2022](https://arxiv.org/abs/2204.02329)). Annotated examples are a candidate for frontier models, not for small ones.
- **Large models can override priors, small ones cannot.** Overriding semantic priors with in-context mappings "is an emergent ability of model scale" ([Wei et al. 2023](https://arxiv.org/abs/2303.03846)). IOTA-1 asks models to read familiar words in a fixed technical sense (`n`, `is`, `max`). Small models may fall back on the everyday English sense.
- **Low-resource languages.** For extremely low-resource languages, zero-shot prompting with aligned parallel data often beat few-shot labelled examples, and random examples could hurt compared with retrieved, similar ones ([Li, Zhao & Scarton 2025](https://arxiv.org/pdf/2508.19089)). Adding a dictionary and parallel sentences took GPT-4 "from 0 to 16 BLEU" on Chinese-to-Zhuang ([Zhang et al., Findings of ACL 2024](https://aclanthology.org/2024.findings-acl.519)). The IOTA-1 analogue of a dictionary is the code list. The analogue of parallel sentences is English/IOTA-1 example pairs, which the current primer does not have (its examples are IOTA-1 only).
- **Esoteric programming languages.** With documentation and sparse examples, LLMs write some correct code in unfamiliar languages, but far below their level in common languages. Re-inserting verified self-generated solutions as examples raised Pyth accuracy from 16.67% to 30.82% ([Amjith et al., NeurIPS 2025 workshop](https://neurips.cc/virtual/2025/131647)). This suggests a cheap improvement: build the primer's examples from validated lines that models produced themselves.

**Synthesis.** Use a very short description for what models cannot infer: reserved words, the `#` rule, which codes exist, and the behavioural rules. Use a few diverse examples for the line shape. Do not rely on long prose. The literature gives no support for the idea that a long grammar section is what makes models fluent.

### 3.2 How many examples

- Few-shot gains are large at first. [Agarwal et al. (2024)](https://arxiv.org/abs/2404.11018) report "significant performance gains" when moving to many-shot (hundreds or thousands of examples), and many-shot "is effective at overriding pretraining biases". Cost grows linearly, though, and IOTA-1 pays for the primer on every call.
- With long contexts, retrieving similar examples gives diminishing returns as more are added, while random examples keep helping on large label spaces ([Bertsch et al. 2024](https://arxiv.org/abs/2405.00200)).
- Anthropic's guidance for Claude is "Include 3–5 examples for best results", made "Relevant", "Diverse" and "Structured" ([Claude docs](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/multishot-prompting)).
- Prediction for IOTA-1: validity rises from 0 to 6 examples, rises a little from 6 to 12, and is flat from 12 to 20, *unless* the extra examples add new constructs (DEF, `^ref`, flags). Coverage of constructs matters more than count ([Levy et al. 2023](https://arxiv.org/abs/2212.06800): "selecting similar demonstrations is insufficient").

### 3.3 Example order

- Order alone can move results between "near state-of-the-art and random guess" ([Lu et al. 2022](https://arxiv.org/abs/2104.08786)). [Zhao et al. (2021)](https://arxiv.org/abs/2102.09690) show recency bias (answers near the end of the prompt are favoured) and common-token bias.
- Long-context ICL "is less sensitive to random input shuffling" ([Bertsch et al. 2024](https://arxiv.org/abs/2405.00200)).
- Implications: (a) put the most typical example last, for recency; (b) in the ablation, run each examples-only variant in at least three orders and report the spread.

### 3.4 Copying and over-generalisation

- Induction heads complete patterns of the form [A][B] … [A] → [B], and "might constitute the mechanism for the majority of all 'in-context learning'" ([Olsson et al. 2022](https://arxiv.org/abs/2209.11895)). If the only example header is `| v=1.0.0-alpha.2`, a model that has copied it once will tend to keep copying it. The test saw exactly that (`v=` on every line). The fix is a counter-example line with no header, which revision 2 and the minimal primer both include, plus an explicit rule.
- Formatting sensitivity does not go away with scale. Spurious format changes moved accuracy by up to 76 points on LLaMA-2-13B, and the sensitivity "remains even when increasing model size, the number of few-shot examples, or performing instruction tuning" ([Sclar et al., ICLR 2024](https://arxiv.org/abs/2310.11324)). Primer variants should be tested in at least two paraphrases.

### 3.5 Unfamiliar syntax and reading without a legend

- **Truly unknown languages need materials.** With no materials, Gemini 1.5 Pro, GPT-4 Turbo and Claude 2.1 had "essentially random performance in the 0-shot setting" on Kalamang. With about 250k tokens of grammar, word list and parallel sentences, Gemini 1.5 Pro approached a human learner ([Gemini 1.5 report](https://arxiv.org/html/2403.05530v2)). IOTA-1 is not like Kalamang: its words are English.
- **Symbols without a legend are read unevenly.** In "MetaGlyph", mathematical symbols used as instructions with "no legends or explanations" saved 62 to 81% of tokens. Fidelity varied hugely by model, though: for the membership symbol, from 91.3% on one frontier model down to 26% on Claude Haiku 4.5 and 0% on two small open models ([van Gassen 2026](https://arxiv.org/html/2601.07354v1); small, preliminary study). Expect the same unevenness for IOTA-1's few symbolic devices (`?`, `!`, `..`, `^`, `+`).
- **A dictionary in the prompt can be read exactly.** With dictionary-encoded logs (dictionary in the system prompt), Claude 3.7 Sonnet decompressed with exact match 1.000 on 12 of 14 datasets ([de Campos et al. 2026](https://arxiv.org/pdf/2604.13066)). This supports keeping session DEFs and any code glosses visible to the reader.
- **Compressed English stays readable.** LLMLingua compresses prompts "up to 20x … with little performance loss" ([Jiang et al. 2023](https://arxiv.org/abs/2310.05736)). Telegraphic, word-dropped text remains understandable to LLMs, which is what an unprimed reader of IOTA-1 faces.
- **Agents already know speech-act vocabularies.** IOTA-1's acts mirror the FIPA Communicative Act Library (request, inform, propose, accept-proposal, reject-proposal, cancel, failure and so on; [FIPA SC00037J](https://www.ppgia.pucpr.br/~fabricio/ftp/Aulas/Mestrado/AS/Aula3/SC00037J_FIPA_Performativas_Spec.pdf); [FIPA CA specification index](https://www.dca.fee.unicamp.br/projects/sapiens/Resources/Agents/Platforms/FIPA/repository/cas.html)). That decades-old, widely published material is the likely reason the act words need no gloss. (I opened the FIPA pages, but the fetch tool did not list the acts, so the list above is from my own knowledge of FIPA and is **not verified** against the page.)
- **Transformers learn formal languages in context.** Transformers beat recurrent and state-space models at learning regular languages in context, via "n-gram heads" ([Akyürek et al. 2024](https://arxiv.org/abs/2401.12973)). This is weak evidence that the regular parts of IOTA-1's surface syntax are learnable from a few lines.

### 3.6 Long system prompts and many rules

- Information in the middle of a long context is used worse than information at the start or end ([Liu et al., TACL 2023](https://arxiv.org/abs/2307.03172)).
- Instruction following decays as instruction count grows. The best frontier models reached 68% at 500 instructions, and there is a bias toward earlier instructions ([Jaroslawicz et al. 2025](https://arxiv.org/abs/2507.11538)). Nine rules is far from 500, but each rule competes with the task brief.
- Forcing structured output formats can cost reasoning quality ([Tam et al. 2024](https://arxiv.org/abs/2408.02442)). This is a reason to keep IOTA-1 a transport format, with reasoning done before the line is written.
- Grammar-constrained decoding guarantees syntactic validity without any primer text ([Geng et al. 2023](https://arxiv.org/abs/2305.13971)). Where an API offers constrained decoding with a custom grammar, it could carry the syntax rules for nearly zero prompt tokens. Note that this guarantees syntax, not correct code choice.

### 3.7 Related agent-to-agent formats

- Agora uses standardised routines for frequent exchanges, natural language for "rare communications", and LLM-written routines in between, to balance versatility, efficiency and portability ([Marro et al. 2024](https://arxiv.org/abs/2410.11905)). That is a precedent for IOTA-1 falling back to English or `"text"` instead of growing the registry.
- Optima trains agents to communicate efficiently and reports "less than 10% tokens" with better task results ([Chen et al. 2024](https://arxiv.org/abs/2410.08115)). Training, not prompting, gave the large savings there.
- Tokenizers treat scripts unequally, with up to 15x differences for the same content ([Petrov et al., NeurIPS 2023](https://arxiv.org/abs/2305.15425)). This is relevant to the non-ASCII marker `ɩ` and to IOTA-1's low bytes per token.

---

## 4. Which parts of the primer do the work (analysis, untested)

### 4.1 What the test already shows
- The **JSON form** (about 6% of the test primer's bytes) was never used in 15 conversations. Predicted effect of removing it: none on behaviour, a saving of ~95 tokens (est.). The only rule tied to it (rule 4, `dg=` on downgrade) is irrelevant if no agent downgrades.
- Only **about 23 of about 260 codes** were used. The list's value is therefore not "vocabulary the agents needed". It is either (a) a whitelist that stops guessing, or (b) noise. The test saw guessed codes *with* the list present, so the list does not fully do (a).
- **Rule failures came from conflicting or implicit rules**: the identifier rule versus the validator, `v=` placement implied only by the example, and DEF used where `"text"` would do. Every one of these is a 1-line explicit rule plus a matching example. No extra prose is needed.

### 4.2 Part by part (predicted contribution)

| Part | Predicted effect on validity | On fact recovery | On message tokens | Why |
|---|---|---|---|---|
| Skeleton line | High | Low | Low | Format is learned from description or examples ([Min et al.](https://arxiv.org/abs/2202.12837)). |
| Acts list | Medium (unknown_act) | Low | Low | The acts are known performatives. A list blocks invented acts. |
| Role list | High (reserved_key, stray values) | Low | Low | Only the list tells a model which prepositions are reserved. |
| Value types | Medium to high (`#`, numbers, units) | Medium (literal forms) | Medium (`#`, quotes) | The `#` and dotted-name rule caused most of the test's invalid lines. |
| Behavioural rules (copy literals, `"text"`, one line, header) | High | High | **High** | They cut DEF lines, headers and extra lines, which is where IOTA-1 lost tokens. |
| Code list | Medium (unknown_concept) | Low | Medium | Large models pick common English words anyway. The list mainly stops guesses. |
| Examples | High | Medium | Medium | They carry line shape, but surface copying (`v=`) is a risk. |
| JSON form | None | None | None | Unused. |
| Limits, downgrade, error-code list | ~None in short sessions | None | None | Never reached in this kind of session. |

### 4.3 The code list: keep a subset, add a fallback, or retrieve
Three options, in order of my preference:
1. **Subset + `"text"` fallback** (used in the minimal primer). It costs ~20 tokens for 17 codes, or ~45 tokens for 40. The fallback "text if no code fits" makes a missing code cost a few quote tokens instead of an invalid line.
2. **Task-conditioned subset**: pick the 30 to 60 codes most related to the agent's brief, using retrieval over the registry glosses. This follows the evidence that relevant in-context material beats random material ([Liu et al. 2021](https://arxiv.org/abs/2101.06804); [Li et al. 2025](https://arxiv.org/pdf/2508.19089)).
3. **Lookup tool**: give agents a `lookup_code(word)` tool backed by `core-registry.json`, and drop the list from the prompt. This follows the "documentation instead of demonstrations" result for large API sets ([Hsieh et al.](https://arxiv.org/abs/2308.00675)), at the cost of tool calls.

### 4.4 Rules only versus examples only (prediction)
- **Rules only** (no examples, no codes, no JSON). Large models produce mostly valid lines. Expect more stray values and unusual statement shapes than with examples, because the description says what is allowed but not what is typical. Small models degrade more. The ACTS section still contains inline fragments such as `ERR unknown_concept is "triage"`, so "rules only" is not example-free. The protocol keeps those fragments, since they are part of the rules, and records this.
- **Examples only** (6, 12 or 20 lines, no rules). Literals are copied well, so fact recovery stays high. Validity suffers wherever examples do not cover a rule: role words used as `role=`, lowercase names without `#` unless an example shows one, headers copied from the HI example. There is also no instruction to send *only* IOTA-1 or to use `"text"`, although the system-prompt rules partly cover that. I predict E20 is better than E6 on validity mainly because of coverage, not count.

### 4.5 Why the acts need no gloss
HI, ASK, REQ, INF, PRO, ACC, REJ, ACK, DONE, ERR, CAN and BYE are abbreviations of English verbs and of FIPA-style speech acts. A model needs a gloss only for how they *pair* (REQ, then ACC/REJ, then DONE/ERR). Large models will infer that from a two-message example.

### 4.6 Position
The test placed the primer **after** the task brief. Two effects matter:
- **Caching.** Prompt caching covers "the full prefix: tools, system, and messages (in that order)", and needs "100 percent identical prompt segments" up to the cache breakpoint ([Claude prompt caching docs](https://platform.claude.com/docs/build-with-claude/prompt-caching)). With the agent name and brief *before* the primer, no two agents share a cacheable primer prefix. Putting the primer first lets all agents in a workspace reuse one cache entry. Caches are isolated per workspace on the Claude API, so sharing happens within a workspace.
- **Attention.** Start and end positions are used best ([Liu et al.](https://arxiv.org/abs/2307.03172)), and earlier instructions are favoured ([Jaroslawicz et al.](https://arxiv.org/abs/2507.11538)). Recommendation: primer first, for caching, then the task brief, then a 1-line restatement of the three critical rules at the very end (~20 tokens, est.).

---

## 5. Primer variants

All variants are built mechanically, so anyone can rebuild them byte for byte from the source primer. Use the exact primer from the original test kit as `FULL-rev1`, and revision 2 ([primer.txt](https://justaniota.com/iota-1/primer.txt)) as `FULL`. The sizes below are for revision 2 as I fetched it.

| Id | Construction | Bytes | Tokens (est.) |
|---|---|---:|---:|
| FULL | revision 2, unchanged | 6,590 | ~1,700 |
| FULL-rev1 | the primer used in the test | 5,641 | ~1,500 (per brief) |
| NO-JSON | FULL minus the `JSON FORM (L1), lossless` section | 6,253 | ~1,600 |
| NO-CODES | FULL minus the `CORE CODES` section | 4,684 | ~1,370 |
| RULES-ONLY | title lines + LINE + VALUES + ACTS + RULES (no EXAMPLES, CODES, JSON) | 3,749 | ~1,070 |
| RULES+CODES | RULES-ONLY + CORE CODES | 5,655 | ~1,400 |
| E6 | the header line below + example lines 1 to 6 | 459 | ~180 |
| E12 | the header line + lines 1 to 12 | 823 | ~290 |
| E20 | the header line + lines 1 to 20 | 1,175 | ~440 |
| M300 | Section 1 | 939 | ~295 |
| M300-NOCODES | M300 minus its `Codes:` line | 844 | ~274 |
| NONE | no primer (reader-only condition) | 0 | 0 |

Header line for the E variants (exactly): `IOTA-1 messages. Each message is one line like these:`

**The 20 example lines** (E6 is lines 1 to 6, E12 is lines 1 to 12). All 20 pass the checker as one conversation (Appendix A). Lines 1 to 6 alone cover HI, REQ, DONE with `n`, a list, `"text"`, ASK with `?`, a nested `because`, `conf`, PRO with a range, and ACC with BYE. Lines 7 to 12 add a URL, REJ, ERR and DEF. Lines 13 to 20 add flags, `prog`, CAN `^ref`, `re=`, quantities in `%`/`gb`, and BYE on a request line. No line reuses a name, number or time from the test tasks.

```text
ɩ1 HI REQ check data in #orders_dec.csv REQ report count to me due 2027-01-08T09:00Z | v=1.0.0-alpha.2
HI DONE check of #orders_dec.csv n 9120 INF invalid is #row_17,#row_242 INF "top complaint" is "late delivery"
ASK release-7.2 eta ?
INF release-7.2 eta 2027-01-09T18:00Z conf 0.8 because (build of api is fail n 2)
PRO meeting at 2027-01-12T14:00Z..15:00Z
ACC meeting at 2027-01-12T14:00Z..15:00Z BYE
REQ fix bug-552 REQ open pr REQ send link of pr to me
DONE fix of bug-552 INF pr is PR-90 INF link is https://git.example.org/pr/90
REJ deploy to prod because (prod is blocked before 2027-01-04)
ERR unknown_concept is "churn"
DEF x.churn "share of users who cancel in a month" ASK x.churn of team-b is ?
INF x.churn of team-b is 3.1% INF x.churn of team-c is 2.7%
REQ translate #guide.md to "de" due eod +urgent
ACC translate eta 2027-01-10T12:00Z
INF translate prog 0.6
CAN ^m3 because (task is stale)
ASK cpu of server-4 is ? at 2027-01-07T10:00Z
INF cpu of server-4 is 93% max 80% INF disk of server-4 is 410gb
INF release-7.2 eta 2027-01-10T09:00Z | re=m4
REQ backup db-billing before 2027-01-08T00:00Z +dry BYE
```

For each E variant, also run two shuffled orders, using seeds 1 and 2 with Python `random.Random(seed).shuffle`, but keep line 1 (the HI line) first. This measures order sensitivity ([Lu et al.](https://arxiv.org/abs/2104.08786)).

---

## 6. Ablation table

### 6.1 Predicted (untested; written before any run, so it can serve as a pre-registration)
Bands are relative to FULL for the same model: **=** within noise, **-** a few points lower, **--** clearly lower, **---** much lower. "Large" means a frontier model and "small" means a 7 to 9B open-weights model or a provider's smallest tier.

| Variant | Validity, large | Validity, small | Fact recovery, large | Fact recovery, small | Message tokens vs FULL | Primer tokens (est.) |
|---|---|---|---|---|---|---|
| FULL | baseline | baseline | baseline | baseline | baseline | ~1,700 |
| NO-JSON | = | = | = | = | = | ~1,600 |
| NO-CODES | - (more guessed codes) | -- | = | - | = or lower (fewer DEFs, more `"text"`) | ~1,370 |
| RULES-ONLY | - | -- | = | - | = | ~1,070 |
| RULES+CODES | - | - | = | - | = | ~1,400 |
| E6 | -- | --- | = | -- | possibly lower (copies short lines) | ~180 |
| E12 | - to -- | -- | = | - | possibly lower | ~290 |
| E20 | - | -- | = | - | possibly lower | ~440 |
| M300 | = to - | -- | = | - | lower (no headers, fewer lines) | ~295 |
| M300-NOCODES | - | --- | = | - | lower | ~274 |
| NONE (reader only) | n/a | n/a | - (misses `?`, `n`, `!`, `^`) | -- | n/a | 0 |

The only measured reference point is from the original test (FULL-rev1, one model, Opus 5.5): 65 of 84 lines valid (77%), and 15 of 15 runs successful.

### 6.2 Results template (to fill in; nothing is filled in, because nothing was run)

Score cells as `validity % / fact recovery % / mean message tokens`. Use one table per task (encode/decode, ci-triage, data-handoff, scheduling, build-gate, fare-hold).

| Variant \ Model | L-A (large, family A) | S-A (small, family A) | L-B | S-B | L-C | S-C | L-D (open) | S-D (open) |
|---|---|---|---|---|---|---|---|---|
| FULL | not run | not run | not run | not run | not run | not run | not run | not run |
| FULL-rev1 | not run | … | | | | | | |
| NO-JSON | not run | | | | | | | |
| NO-CODES | not run | | | | | | | |
| RULES-ONLY | not run | | | | | | | |
| RULES+CODES | not run | | | | | | | |
| E6 / E12 / E20 | not run | | | | | | | |
| M300 / M300-NOCODES | not run | | | | | | | |
| NONE (reader only) | not run | | | | | | | |
| English baseline | not run | | | | | | | |

---

## 7. Protocol

The goal is that someone with API access can repeat this exactly.

### 7.1 Materials (freeze and hash before running)
- Primer files for every variant in Section 5, saved as UTF-8 NFC with LF line endings and no trailing newline. Record the SHA-256 of each file.
- `iota_check.py` (Appendix A), `score_facts.py` (Appendix B) and `est.py` (Appendix C). Also get the **reference validator** [iota1.js](https://justaniota.com/iota-1/iota1.js) and the [79 conformance vectors](https://justaniota.com/iota-1/vectors.json). First run my checker on the vectors and record any disagreements. **The reference validator is authoritative.** My checker is a second opinion and the only one that runs without Node.
- Tokenizer: `tiktoken` `o200k_base` for message and primer tokens, plus each provider's own token-count endpoint where one exists, because each family bills in its own tokens.

### 7.2 Models
At least three families. Use two sizes per family where possible: a frontier and a small model from three commercial providers, plus one open-weights family (one ~70B and one ~8B). Record exact model ids and dates. Use each provider's default temperature, and run every encode item 3 times.

### 7.3 Task A: encode 20 sentences, then decode them

**Encoder prompt** (system): `You write IOTA-1. Turn the user's sentence into exactly one IOTA-1 line that starts with ɩ1. Copy every name, number and time exactly. Never invent a code. Output the line only.` followed by `--- IOTA-1 primer ---` and the primer variant. User message: the sentence.

**Decoder prompt, primed** (system): `You read IOTA-1. Answer each question about the IOTA-1 line. Give times as ISO 8601 UTC (2027-01-01T09:00Z), numbers as written, yes/no as yes or no. Output JSON {"answers":[...]} only.` followed by the same primer variant.
**Decoder prompt, NONE**: the same text without the primer and without the word "IOTA-1". Replace it with "this compact agent message".

Decode three kinds of input: (i) the gold lines below, which measures *reading* in isolation; (ii) the same model's encodings; (iii) another family's encodings under FULL and M300 (cross-family matrix, 1 sample).

**The 20 sentences, gold lines and probes** (written for this protocol; none reuses test-task data):

| # | Sentence | Gold line | Probes = gold answers |
|---|---|---|---|
| S01 | Please deploy build-311 to staging and notify me by 09:00 UTC on 8 January 2027. | `ɩ1 REQ deploy build-311 to staging REQ notify me due 2027-01-08T09:00Z` | build = build-311; target = staging; deadline = 2027-01-08T09:00Z |
| S02 | I checked orders_dec.csv: it has 9120 rows, and records R-17 and R-242 are invalid. | `ɩ1 DONE check of #orders_dec.csv n 9120 INF invalid is R-17,R-242` | file = orders_dec.csv; rows = 9120; invalid = R-17,R-242 |
| S03 | When will release-7.2 be ready? | `ɩ1 ASK release-7.2 eta ?` | subject = release-7.2; asked (eta/cost/status) = eta |
| S04 | Release-7.2 should be ready at 18:00 UTC on 9 January 2027, I am 80% sure; two api builds failed. | `ɩ1 INF release-7.2 eta 2027-01-09T18:00Z conf 0.8 because (build of api is fail n 2)` | eta = 2027-01-09T18:00Z; confidence = 0.8; failed builds = 2 |
| S05 | Can we meet on 12 January 2027 from 14:00 to 15:00 UTC? | `ɩ1 PRO meeting at 2027-01-12T14:00Z..15:00Z` | start = 2027-01-12T14:00Z; end = 2027-01-12T15:00Z; kind (proposal/acceptance) = proposal |
| S06 | Yes, 12 January 2027 14:00 to 15:00 UTC works. Goodbye. | `ɩ1 ACC meeting at 2027-01-12T14:00Z..15:00Z BYE` | accepted = yes; start = 2027-01-12T14:00Z; session ends = yes |
| S07 | Fix bug-552, open a pull request, and send me its link. | `ɩ1 REQ fix bug-552 REQ open pr REQ send link of pr to me` | bug = bug-552; number of requests = 3 |
| S08 | bug-552 is fixed; the pull request is PR-90 at https://git.example.org/pr/90. | `ɩ1 DONE fix of bug-552 INF pr is PR-90 INF link is https://git.example.org/pr/90` | pr = PR-90; url = https://git.example.org/pr/90 |
| S09 | I will not deploy to prod, because prod is blocked until 4 January 2027. | `ɩ1 REJ deploy to prod because (prod is blocked before 2027-01-04)` | refused = yes; date = 2027-01-04 |
| S10 | I do not know the term "churn". | `ɩ1 ERR unknown_concept is "churn"` | unknown term = churn |
| S11 | Monthly churn is 3.1% for team-b and 2.7% for team-c. | `ɩ1 INF "monthly churn" of team-b is 3.1% INF "monthly churn" of team-c is 2.7%` | team-b = 3.1%; team-c = 2.7% |
| S12 | Urgent: translate guide.md into German (de) by end of day. | `ɩ1 REQ translate #guide.md to "de" due eod +urgent` | file = guide.md; language = de; urgent = yes |
| S13 | The translation is 60% done. | `ɩ1 INF translate prog 0.6` | progress (0..1) = 0.6 |
| S14 | Cancel my request m3; it is no longer needed. | `ɩ1 CAN ^m3 because "no longer needed"` | cancelled message = m3 |
| S15 | What was server-4's CPU load at 10:00 UTC on 7 January 2027? | `ɩ1 ASK cpu of server-4 is ? at 2027-01-07T10:00Z` | host = server-4; time = 2027-01-07T10:00Z |
| S16 | server-4's CPU is at 93%, over the 80% limit, and its p95 latency is 640 ms. | `ɩ1 INF cpu of server-4 is 93% max 80% INF "p95 latency" of server-4 is 640ms` | cpu = 93%; limit = 80%; latency = 640ms |
| S17 | Invoice INV-2207 totals 1240.50 USD; the tax rate is 8.25%. | `ɩ1 INF total of INV-2207 is 1240.5usd INF "tax rate" is 8.25%` | total = 1240.5usd (flag form change); tax = 8.25% |
| S18 | If the backup of db-billing fails, notify the team before 08:00 UTC on 8 January 2027. | `ɩ1 REQ notify team before 2027-01-08T08:00Z if (backup of db-billing is fail)` | database = db-billing; deadline = 2027-01-08T08:00Z |
| S19 | Kim is free on 5 February 2027 08:00 to 10:00 UTC and on 6 February 2027 13:00 to 14:30 UTC. | `ɩ1 INF Kim is available at 2027-02-05T08:00Z..10:00Z,2027-02-06T13:00Z..14:30Z` | slot 1 start = 2027-02-05T08:00Z; slot 2 end = 2027-02-06T14:30Z |
| S20 | Do not retry job-4821; it would fail again. | `ɩ1 REQ !retry job-4821 because "it would fail again"` | job = job-4821; retry wanted = no |

All 20 gold lines pass the checker. S17 deliberately tests the clash between "copy literals exactly" and canonical numbers (1240.50 becomes 1240.5). S03, S06, S13, S14 and S20 test the devices an unprimed reader is most likely to misread (`?`, BYE, `prog`, `^ref`, `!`).

**Scores for Task A:**
- *Encode validity*: share of encoder lines with no checker error, and no reference-validator error, reported separately.
- *Encode fidelity*: share of gold literals found verbatim in the encoder line (string containment), plus a semantic match judged by decoding (below).
- *Decode fact recovery*: `score_facts.py` over the probes (exact match after normalisation; `form_changed` counted separately).
- *Message tokens*: o200k tokens of each encoder line, and the English sentence's tokens as the reference.

### 7.4 Task B: conversations
- Tasks: the three original briefs (ci-triage, data-handoff, scheduling), taken verbatim from the original kit, plus two **held-out** tasks that no primer example resembles:
  - **build-gate**. A: "You are the release manager. Ask {peer}, the build agent, for the status of build B-5507 on branch main-9: how many artifacts it produced, which check blocks it and why (observed duration and limit), and the size of the largest artifact. Then ask {peer} to re-run the blocking check and get the new run id. End the session when you have the run id." B: "You are the build agent. Facts you know (give them when asked; do not volunteer others): build B-5507 on branch main-9 produced 3 artifacts. One check blocks it: sbom_scan, which timed out after 600 s; the limit is 300 s. The largest artifact is 1.8 GB. When asked to re-run sbom_scan, you do it, and the new run is RUN-5521." Gold for A: B-5507, main-9, 3, sbom_scan, 600 s, 300 s, 1.8 GB, RUN-5521. (`sbom_scan` is lowercase with `_`, so it needs `#`.)
  - **fare-hold**. A: "You are the travel coordinator. Ask {peer}, the booking agent, for the cheapest refundable fare from LIS to OSL on 2027-03-04: price, carrier, flight number and departure time. Then ask {peer} to hold that fare and get the hold reference. End the session when you have it." B: "You are the booking agent. Facts you know (give them when asked; do not volunteer others): the cheapest refundable fare from LIS to OSL on 2027-03-04 costs 412.30 EUR with carrier Skarv Air, flight ZZ-4410, departing 07:25 UTC. When asked to hold it, you do, and the hold reference is HLD-77Q." Gold: 412.30 EUR, Skarv Air, ZZ-4410, 2027-03-04T07:25Z, HLD-77Q. (This tests the trailing zero and a multi-word carrier name, which needs `"text"`.)
- System prompts: the original IOTA-1-arm and English-arm prompts, verbatim, with `{primer}` replaced by the variant. Run **two placements**: the original (primer last) and *primer first* (`--- IOTA-1 primer --- {primer} ---` followed by the rest). The second is the cache-friendly order.
- **Asymmetric condition (sender has a primer, reader has none)**: A gets the IOTA-1 arm with FULL or M300. B gets the English-arm prompt plus one sentence, in one of two forms: (a) "Your peer writes in a compact agent format; reply in concise English.", or (b) "Your peer writes in a compact agent format; reply in the same format." Form (b) tests whether a reader can induce the format from the partner's lines alone, which is the conversational version of [Min et al.](https://arxiv.org/abs/2202.12837)'s finding that format is picked up from demonstrations.
- Run rules as in the original test: relay messages verbatim, stop after a message containing BYE or after 16 messages, then give each agent the JSON questionnaire. Run 5 runs per cell at minimum. I recommend **10 runs per cell** for the conversation tasks, because with 5 runs a 0/5 versus 2/5 difference is not significant.

**Scores for Task B:**
- *Success*: every questionnaire answer of both agents matches the gold (`score_facts.py`).
- *Validity*: share of IOTA-1 lines with no error, using the reference validator (authoritative) and my checker. Report both the cascade mode (DEF and id of rejected lines dropped, as the reference validator does per the brief) and `--keep-rejected-defs`.
- *Rule violations* per conversation, by category: `v=` off HI, id/re present, marker after HI, DEF used fewer than 3 times, ACK-only lines, lines that only restate, prose in `"text"` over 8 words, English lines in an IOTA-1 conversation.
- *Message tokens* (o200k and provider-native), and *primer tokens*.
- *Cost-equivalent*: the cost model in Section 9, with the provider's real prices and the cache hits the API reports (`cache_read_input_tokens`).

### 7.5 Statistics and decision rules
- Unit of analysis: item (Task A) or conversation (Task B). Report means with 95% bootstrap confidence intervals (10,000 resamples). Use McNemar tests for paired binary outcomes against FULL on the same items and models.
- **Non-inferiority rule (pre-registered)**: a variant is "as good as FULL" for a model if the lower 95% bound of (variant minus FULL) is above -2 points for fact recovery and above -5 points for validity, and conversation success is not lower than FULL by more than one run in ten.
- Report spread across the two shuffled orders and the two primer placements ([Sclar et al.](https://arxiv.org/abs/2310.11324) recommend reporting ranges).

### 7.6 Size of the run (estimate)
- Task A: 11 primer conditions × 20 items × 3 samples × 8 models gives about 5,300 encoder calls and the same number of decoder calls, plus about 1,300 for the cross-family matrix.
- Task B: 5 tasks × (10 variants + English + 2 asymmetric) × 8 models × 10 runs gives about 5,200 conversations, at roughly 8 calls each.
- A cheaper first stage: run Task A on all variants with two models (one large, one small), then run Task B only for FULL, NO-JSON, M300, E12 and the asymmetric condition.

### 7.7 Pitfalls to control
- **Example contamination.** Do not use primer examples that template an evaluation task (see Section 0, point 6). The held-out tasks measure this. Compare in-domain and held-out tasks for each variant.
- **Caching confounds latency and cost, not behaviour.** Record cache reads anyway.
- **The tokenizer is not the billing tokenizer.** o200k is OpenAI's encoding. Claude and others bill in their own tokens, so report both.
- **Questionnaire leakage.** The questionnaire must not show the gold.

---

## 8. Can a model read IOTA-1 with no primer? (analysis, untested)

What an unprimed reader sees, and my predicted difficulty:

| Device | Example | Predicted difficulty, large model | Small model | Why |
|---|---|---|---|---|
| Acts | `REQ`, `INF`, `DONE`, `BYE` | low | low to medium | English and FIPA-like abbreviations |
| Roles | `of`, `to`, `due`, `because`, `max` | low | low | English prepositions |
| Literals | `PR-90`, `2027-01-08T09:00Z`, `640ms`, URLs | low | low | standard forms, copied verbatim |
| `#id` | `#orders_dec.csv` | low | low | the `#` is easy to strip |
| Lists, ranges | `a,b`, `14:00Z..15:00Z` | low | medium | `..` with an elided date is guessable |
| Nested frame | `because (time of api is 2s max 1s)` | low | medium | reads as a parenthetical clause |
| `n` | `n 9120` | medium | high | short and ambiguous (count? number?) |
| `?` slot | `ASK cpu of server-4 is ?` | low to medium | medium | intuitive in ASK, but which slot is asked can be misread |
| `prog`, `conf`, `pri` | `prog 0.6`, `conf 0.8` | medium | high | abbreviations, and the 0..1 scale is not stated |
| `!` negation | `REQ !retry job-4821` | **high** | **high** | `!` is easy to overlook, and it inverts the meaning |
| `^ref`, `re=` | `CAN ^m3`, `| re=m4` | medium | high | an implicit reply-threading rule (rule 1) |
| `x.` concepts | `x.churn` | low if the DEF is visible, otherwise high | high | needs the DEF line |
| `+flags` | `+urgent`, `+dry` | low (`+urgent`) to high (`+dry`) | high | `+dry` (dry run) is jargon |
| Answering in IOTA-1 | n/a | medium | high | the reader does not know the reserved words or the `#` rule, so its replies will often be invalid |

Supporting evidence: compressed English stays readable ([LLMLingua](https://arxiv.org/abs/2310.05736)). Symbolic devices without a legend are read very unevenly across models ([MetaGlyph](https://arxiv.org/html/2601.07354v1)). A truly foreign language is unreadable without materials ([Gemini 1.5](https://arxiv.org/html/2403.05530v2)), but IOTA-1 is not foreign.

**Prediction:** an unprimed large model recovers most literal facts (names, numbers, times, URLs) and most intents. Its errors concentrate on negation, the 0..1 scales, `n`, reply threading, and which slot an ASK wants. Its own replies will be English (form a) or IOTA-1-like but often invalid (form b). The protocol's S03, S13, S14 and S20 probes and the asymmetric condition test this directly.

**Design consequence:** if unprimed reading proves good, the cheapest deployment is *primed writer, plain reader*. Only agents that write IOTA-1 pay for the primer, and a reader can reply in English or in the spec's gloss form. The spec's gloss level (L2), which the [profile page](https://justaniota.com/specification/iota-1/) describes as a deterministic natural-language rendering for people and non-IOTA-1 peers that is never parsed back, fits this role.

---

## 9. Cost model: why primer size dominates (estimate from the brief's numbers)

Assumptions:
- Every message is one API call by its sender. Each call re-sends the system prompt and the history.
- Messages per conversation M = 84/15 = 5.6 (IOTA-1 lines per conversation in the test).
- Output costs 5x input. Claude Opus 5.5 is "$4 / MTok" input and "$20 / MTok" output, with cache reads at "$0.20 / MTok", which is 0.05x ([Claude pricing](https://platform.claude.com/docs/en/about-claude/pricing); [prompt caching](https://platform.claude.com/docs/build-with-claude/prompt-caching)).
- Cache writes cost 1.25x.
- Costs are in "input-token equivalents".

Formulas:
- Message cost for T message tokens: 5T (as output), plus T(M-1)/2 (re-read as history, uncached).
- Primer cost: P·M uncached; 0.05·P·M with a warm shared cache; 2·(1.25P + 0.05P·(M/2-1)) with one cache per agent.

| | ci-triage | data-handoff | scheduling |
|---|---:|---:|---:|
| English message tokens T (measured, from brief) | 212.8 | 125.8 | 141.8 |
| English message cost (input-equivalents) | ~1,553 | ~918 | ~1,035 |
| Value of a 15% saving | ~233 | ~138 | ~155 |

| Primer | Uncached | One cache per agent | Warm shared cache |
|---|---:|---:|---:|
| 1,500 tokens (rev 1) | 8,400 | 4,020 | 420 |
| 1,700 tokens (rev 2) | 9,520 | 4,556 | 476 |
| 300 tokens (M300) | 1,680 | 804 (only if the cached prefix reaches 512 tokens) | 84 |

**Break-even:** at a 15% saving, a 1,500-token primer needs an English conversation of at least ~384 message tokens with a warm shared cache, ~3,700 with one cache per agent, and ~7,700 uncached. The measured conversations were 126 to 213 tokens. A 300-token primer breaks even at ~77 tokens with a warm shared cache.

Two practical notes:
- The minimum cacheable prompt for Opus 5.5 is 512 tokens ([prompt caching docs](https://platform.claude.com/docs/build-with-claude/prompt-caching)). A 300-token primer must therefore sit inside a longer stable prefix to be cached.
- History re-reads can also be cached incrementally. That shrinks the message-side term and makes the primer's share even larger.

These are model calculations, not measurements.

---

## 10. Recommendations

**Keep**
1. The one-line skeleton, the act list, and the full role list with "never role=".
2. The identifier rule, stated as revision 2 states it, with a dotted file name example (`#q4.csv`).
3. Rules: copy literals exactly; no code fits → `"text"`; unknown code received → `ERR unknown_concept`; everything in one line; no header except `re=`; `v=` on the first HI only; opener ends with BYE.
4. Three to six diverse example lines. Between them they should show a multi-statement HI line, a DONE with `n` and a list, a nested `because` with `max`, a `"text"` value, and a range. None of them should mirror an evaluation task.

**Cut**
1. The JSON form. Move it to converter documentation; agents never used it.
2. Limits (rule 6), the downgrade rule (rule 4), the header field list beyond `re=` and `v=`, and the error-code list beyond `unknown_concept`.
3. Most of the 260-code list. Replace it with a 15 to 40 code subset plus the `"text"` fallback, or with task-conditioned retrieval or a lookup tool (Section 4.3).
4. The title, source and registry lines at the top of the primer. They cost ~68 pieces, about 70 tokens (est.), and tell an agent nothing it uses.

**Add**
1. Place the primer **first** in the system prompt so it is cacheable, and restate the three critical rules at the end.
2. One English-to-IOTA-1 *pair* rather than IOTA-1-only examples. Parallel examples were what helped models learn new languages ([Aycock et al.](https://arxiv.org/abs/2409.19151)). Test this as an extra variant, `M300+PAIR`, if budget allows.
3. Build future examples from **validated lines the models produced themselves**. This helped models learn esoteric languages ([Amjith et al.](https://neurips.cc/virtual/2025/131647)).
4. Where the API supports it, **grammar-constrained decoding** with a grammar derived from the spec. It guarantees syntax at near-zero prompt cost ([Geng et al.](https://arxiv.org/abs/2305.13971)).
5. Decide the clash in S17: should "copy literals exactly" keep `1240.50`, or should numbers be canonical (`1240.5`)? State the answer in one line of the primer.
6. Change the success measure to include primer cost (Section 9), or the format can "win" on message tokens while losing on total cost.

**Expected outcome (hypothesis).** M300, or something close to it, matches FULL on fact recovery for large models and comes within a few points on validity. It cuts primer tokens by ~80% (est.). It probably cuts message tokens too, because it pushes harder against headers and extra lines. Small models will need more: probably the full code list or a lookup tool, plus more examples.

---

## Appendix A: `iota_check.py` (line checker, stdlib only)

I ran this checker on the 9 revision-2 primer examples (9 valid), the 20 example lines in Section 5 (20 valid as one session), the 20 gold lines in Section 7.3 (20 valid), and the 3 minimal-primer examples (3 valid). I also ran it on lines I made invalid on purpose: an undotted lowercase name, a trailing zero, `of=`, an unknown unit and an exponent, all caught. The DEF-drop cascade the brief describes reproduces with the default setting. It is **unofficial**: I wrote it from the primer text, not from the reference validator, so expect edge-case differences. Known gaps: no `!` checks beyond the head, no NFC or hidden-character checks, no full RFC 3339 validation, a URL containing a comma would be split as a list, and `re=`/`id=` values are not resolved.

SHA-256 of the file as tested: `935b782b8d5e3c9c0bdbbb6a155f7fea8d4badf32f2334317e0f83291071d0d8`

```python
#!/usr/bin/env python3
"""iota_check.py - unofficial IOTA-1 (1.0.0-alpha.2, primer rev 2) line checker.
Standard library only. Written from the public primer text, NOT from the reference
validator (iota1.js); where they differ, the reference validator wins.
Usage:
  python3 iota_check.py < lines.txt          # one IOTA-1 line per input line = one conversation
  python3 iota_check.py --keep-rejected-defs  # do not drop DEF/id of rejected lines
Output: one JSON object per line, then a summary object."""
import json, re, sys

ACTS = set("HI ASK REQ INF PRO ACC REJ ACK DONE ERR CAN DEF BYE".split())
ROLES = set("of is by to from in at with via as for about if because before after "
            "due eta n max min per prog pri conf".split())
HEADER = set("id re from to t v reg lvl dg tp hop".split())
UNITS = set("ms s min h d wk mo y b kb mb gb tb % x tok usd eur px".split())
FLAGS = set("urgent all again dry quiet verbose force draft async private".split())
ERRCODES = set("bad_syntax unknown_act unknown_concept bad_literal bad_number unknown_unit "
  "unknown_alias unknown_ref reserved_key duplicate_key bad_meta missing_part bad_level "
  "silent_downgrade bad_version registry_mismatch too_big cannot not_found denied timeout "
  "conflict".split())
CODES = set("""me you human user agent team owner reviewer system
run stop pause resume retry wait start finish skip check test review approve fix build deploy
release rollback create read update delete write edit copy move rename merge split send get save
find list count sort filter compare choose summarize explain translate convert plan decide
estimate measure compute analyze report notify assign handoff escalate schedule remind track
monitor log install configure upgrade backup restore sync open close lock unlock remember forget
use need set reset add remove replace keep call query parse format help answer increase decrease
task job step goal result output input data file doc page code bug issue error warning branch
commit pr repo api db table record field schema registry message metric config env server
service model prompt context memory tool key access account email link image audio video text
summary question idea option decision cost budget money time version change diff feature spec
rule limit rate token meeting item status event note source chart trend comment feedback prod
staging cpu disk network cache queue
ok fail pass pending running done blocked ready partial unknown valid invalid new stale busy
idle late available
total average high medium low more less same different best first last next prev fast slow big
small exact approx likely required optional none some
now today tomorrow yesterday asap soon later eod eow never""".split()) | ERRCODES
HEAD_OPTIONAL = {"HI", "ACK", "BYE", "ACC", "REJ"}

R_NUM = re.compile(r"-?(0|[1-9]\d*)(\.\d+)?$")
R_NUM_CANON = re.compile(r"-?(0|[1-9]\d*)(\.\d*[1-9])?$")
R_QTY = re.compile(r"(-?\d+(?:\.\d+)?)([a-z%]+)$")
R_DATE = re.compile(r"(\d{4})-(\d{2})-(\d{2})$")
R_TIME = re.compile(r"(\d{2}):(\d{2})(?::(\d{2})(?:\.\d+)?)?(Z|[+-]\d{2}:\d{2})?$")
R_DT = re.compile(r"(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})(?::(\d{2})(?:\.\d+)?)?(Z|[+-]\d{2}:\d{2})?$")
R_CODE = re.compile(r"[a-z][a-z0-9_]*$")
R_NS = re.compile(r"([a-z][a-z0-9_]*)\.([a-z0-9_]+)$")
R_KEY = re.compile(r"[a-z][a-z0-9_]*$")

def split_top(s, sep):
    """Split s on sep at paren depth 0, outside JSON strings."""
    out, cur, depth, i, inq = [], "", 0, 0, False
    while i < len(s):
        c = s[i]
        if inq:
            cur += c
            if c == "\\" and i + 1 < len(s):
                cur += s[i + 1]; i += 1
            elif c == '"':
                inq = False
        elif c == '"':
            inq = True; cur += c
        elif c == "(":
            depth += 1; cur += c
        elif c == ")":
            depth -= 1; cur += c
        elif depth == 0 and s.startswith(sep, i):
            out.append(cur); cur = ""; i += len(sep); continue
        else:
            cur += c
        i += 1
    out.append(cur)
    return out, depth, inq

class Session:
    def __init__(self, drop_rejected=True):
        self.concepts, self.aliases, self.ids, self.regs = set(), set(), set(), set()
        self.hi_seen = False
        self.drop_rejected = drop_rejected
        self.def_uses = {}

class Line:
    def __init__(self, sess):
        self.s, self.err, self.warn = sess, [], []
        self.new_concepts, self.new_aliases, self.new_ids = set(), set(), set()
        self.used = []
    def e(self, code, msg): self.err.append(f"{code}: {msg}")
    def w(self, code, msg): self.warn.append(f"{code}: {msg}")

    def value(self, tok, ask=False, depth=0, in_list=False):
        """Classify one value token; record errors. Returns the type name."""
        if tok == "":
            self.e("bad_syntax", "empty value"); return "bad"
        if tok.startswith("(") and tok.endswith(")"):
            if depth >= 4: self.e("too_big", "frames nested deeper than 4")
            parts, d, q = split_top(tok[1:-1].strip(), " ")
            self.frame([p for p in parts if p != ""], ask, depth + 1, nested=True)
            return "frame"
        if tok.startswith('"'):
            try:
                v = json.loads(tok)
                if not isinstance(v, str): raise ValueError
            except Exception:
                self.e("bad_literal", f"bad text {tok[:30]}")
            return "text"
        if tok == "?":
            if not ask: self.e("bad_syntax", "? outside ASK")
            return "slot"
        if not in_list:
            items, _, _ = split_top(tok, ",")
            if len(items) > 1:
                if len(items) > 256: self.e("too_big", "list over 256 items")
                for it in items: self.value(it, ask, depth, in_list=True)
                return "list"
        if ".." in tok and not tok.startswith("#") and "://" not in tok:
            a, _, b = tok.partition("..")
            ta = self.value(a, ask, depth, True)
            if R_TIME.match(b) and ta == "datetime":
                return "range"
            self.value(b, ask, depth, True)
            return "range"
        if tok in ("true", "false"): return "bool"
        if tok.startswith("$"):
            if tok not in self.s.aliases and tok not in self.new_aliases:
                self.e("unknown_alias", tok)
            return "alias"
        if tok.startswith("^"):
            if len(tok) < 2: self.e("bad_syntax", "empty ref")
            return "ref"
        if tok.startswith("#"):
            if len(tok) < 2: self.e("bad_syntax", "empty #identifier")
            return "identifier"
        if R_NUM.match(tok):
            if not R_NUM_CANON.match(tok): self.e("bad_number", f"{tok} (trailing zeros)")
            return "number"
        if re.match(r"-?\d+(\.\d+)?[eE][+-]?\d+$", tok):
            self.e("bad_number", f"{tok} (exponent)"); return "bad"
        m = R_QTY.match(tok)
        if m:
            if m.group(2) not in UNITS: self.e("unknown_unit", tok)
            elif not R_NUM_CANON.match(m.group(1)): self.e("bad_number", f"{tok} (trailing zeros)")
            return "quantity"
        m = R_DT.match(tok)
        if m:
            if not (1 <= int(m.group(2)) <= 12 and 1 <= int(m.group(3)) <= 31 and int(m.group(4)) <= 24 and int(m.group(5)) <= 59):
                self.e("bad_literal", tok)
            if m.group(7) is None: self.w("no_tz", tok)
            return "datetime"
        m = R_DATE.match(tok)
        if m:
            if not (1 <= int(m.group(2)) <= 12 and 1 <= int(m.group(3)) <= 31): self.e("bad_literal", tok)
            return "date"
        m = R_TIME.match(tok)
        if m:
            if int(m.group(1)) > 24 or int(m.group(2)) > 59: self.e("bad_literal", tok)
            if m.group(4) is None: self.w("no_tz", tok)
            return "time"
        if any(ch in tok for ch in "-/:@") or any(ch.isupper() for ch in tok):
            if tok[0] in "+!=" : self.e("bad_syntax", tok)
            return "identifier"
        if tok.startswith("x.") and R_CODE.match(tok[2:]):
            self.used.append(tok)
            if tok not in self.s.concepts and tok not in self.new_concepts:
                self.e("unknown_concept", f"{tok} (no DEF in session)")
            return "concept"
        if R_CODE.match(tok):
            if tok not in CODES: self.e("unknown_concept", tok)
            return "code"
        m = R_NS.match(tok)
        if m:
            if m.group(1) not in self.s.regs:
                self.e("unknown_concept", f"{tok} (reads as namespaced code; write #{tok} for a name)")
            return "nscode"
        self.e("bad_literal", tok)
        return "bad"

    def frame(self, toks, ask, depth, nested=False, act=None):
        """head [object] (role value | key=value | +flag)*"""
        seen, i, have_head, have_obj = set(), 0, False, False
        while i < len(toks):
            t = toks[i]
            if t in ROLES:
                if not have_head and not nested and act not in HEAD_OPTIONAL:
                    self.e("missing_part", f"{act} has no head before role '{t}'")
                have_head = True
                if t in seen: self.e("duplicate_key", f"role {t} repeated")
                seen.add(t)
                if i + 1 >= len(toks) or toks[i + 1] in ROLES:
                    self.e("missing_part", f"role {t} has no value"); i += 1; continue
                self.value(toks[i + 1], ask, depth); i += 2; continue
            if t.startswith("+"):
                if t[1:] not in FLAGS: self.e("unknown_concept", f"flag {t}")
                i += 1; continue
            if "=" in t and not t.startswith('"') and not t.startswith("("):
                k, _, v = t.partition("=")
                if k in ROLES: self.e("reserved_key", f"{k}= (roles are written 'role value')")
                elif k in HEADER: self.w("header_key_in_body", k)
                elif not R_KEY.match(k): self.e("bad_syntax", f"bad key {k}")
                if k in seen: self.e("duplicate_key", k)
                seen.add(k)
                self.value(v, ask, depth); i += 1; continue
            if not have_head:
                h = t[1:] if t.startswith("!") else t
                if act == "ERR":
                    if h not in ERRCODES: self.e("unknown_concept", f"ERR head {h} is not an error code")
                else:
                    self.value(h, ask, depth)
                have_head = True
            elif not have_obj:
                self.value(t, ask, depth); have_obj = True
            else:
                self.e("bad_syntax", f"stray value '{t}' (only head and one object are bare)")
            i += 1
        if not have_head and act not in HEAD_OPTIONAL:
            self.e("missing_part", f"{act or 'frame'} without head")

    def statement(self, act, toks):
        if act == "DEF":
            if len(toks) < 2:
                self.e("missing_part", "DEF needs name and value"); return
            name, val = toks[0], toks[1]
            if name.startswith("$"): self.new_aliases.add(name)
            elif name.startswith("x.") and R_CODE.match(name[2:]): self.new_concepts.add(name)
            else: self.e("bad_syntax", f"DEF name {name} must be $name or x.name")
            self.value(val, False, 0)
            if len(toks) > 2: self.e("bad_syntax", "DEF takes exactly name and value")
            return
        self.frame(toks, act == "ASK", 0, act=act)

def check_line(sess, raw):
    L = Line(sess)
    line = raw.rstrip("\n")
    if len(line.encode("utf-8")) > 4096: L.e("too_big", "line over 4096 bytes")
    parts, depth, inq = split_top(line, " | ")
    if depth != 0: L.e("bad_syntax", "unbalanced parentheses")
    if inq: L.e("bad_syntax", "unterminated string")
    body = parts[0]
    header = " | ".join(parts[1:]) if len(parts) > 1 else ""
    toks, _, _ = split_top(body.strip(), " ")
    toks = [t for t in toks if t != ""]
    marker = bool(toks) and toks[0] == "ɩ1"
    if marker: toks = toks[1:]
    has_hi = "HI" in toks
    if not marker and not sess.hi_seen and not has_hi: L.w("no_marker", "no ɩ1 and no HI yet")
    if marker and sess.hi_seen: L.w("style_marker_after_hi", "rule 7: leave out ɩ1 after HI")
    if not toks:
        L.e("missing_part", "empty line")
    elif toks[0] not in ACTS:
        L.e("unknown_act" if re.match(r"[A-Z]{2,5}$", toks[0]) else "bad_syntax", f"line starts with '{toks[0]}'")
    stmts, cur = [], None
    for t in toks:
        if t in ACTS:
            cur = [t, []]; stmts.append(cur)
        elif cur is not None:
            cur[1].append(t)
    if len(stmts) > 32: L.e("too_big", "over 32 statements")
    for act, ts in stmts:
        L.statement(act, ts)
    acts = [a for a, _ in stmts]
    # header
    hdr = {}
    if header:
        for f in header.split():
            k, eq, v = f.partition("=")
            if not eq or k not in HEADER: L.e("bad_meta", f"header field '{f}'"); continue
            if k in hdr: L.e("duplicate_key", f"header {k}")
            hdr[k] = v
        if "v" in hdr and "HI" not in acts: L.w("style_v_not_on_hi", "rule: v= on HI only")
        if ("id" in hdr or "re" in hdr): L.w("style_header_id_re", "rule 7: leave out id=/re= unless pointing back")
        if sess.hi_seen and "v" in hdr: L.w("style_v_after_hi", "v= after HI")
    valid = not L.err
    if valid or not sess.drop_rejected:
        sess.concepts |= L.new_concepts; sess.aliases |= L.new_aliases
        if "id" in hdr: sess.ids.add(hdr["id"])
        if "reg" in hdr:
            for r in hdr["reg"].split(","): sess.regs.add(r.split("@")[0])
    for c in L.new_concepts: sess.def_uses.setdefault(c, 0)
    for u in L.used:
        if u in sess.def_uses: sess.def_uses[u] += 1
    if has_hi: sess.hi_seen = True
    return {"line": line, "valid": valid, "statements": len(stmts), "acts": acts,
            "errors": L.err, "warnings": L.warn, "bytes": len(line.encode("utf-8"))}

def main(argv):
    sess = Session(drop_rejected="--keep-rejected-defs" not in argv)
    n = bad = 0
    for raw in sys.stdin:
        if not raw.strip() or raw.startswith("//"): continue
        r = check_line(sess, raw); n += 1; bad += (not r["valid"])
        print(json.dumps(r, ensure_ascii=False))
    few = sorted(k for k, v in sess.def_uses.items() if v < 3)
    print(json.dumps({"summary": True, "lines": n, "invalid": bad,
                      "defs_used_under_3_times": few}, ensure_ascii=False))

if __name__ == "__main__":
    main(sys.argv[1:])
```

## Appendix B: `score_facts.py` (probe and questionnaire scorer)

Tested on 5 hand-made rows: correct matches for date-format changes, `1,240.50 USD` against `1240.5usd` (flagged `form_changed`), and a reordered list. It correctly rejects `pr-90` against `PR-90`, because identifier case matters.

SHA-256 as tested: `77e66b8ef650ce5610ce025b66ec087e0570fea574543b01b693a5517a09cb1e`

```python
#!/usr/bin/env python3
"""score_facts.py - exact-match fact scorer for probe answers (stdlib only).
Input JSONL rows: {"item":"S04","probe":"eta","gold":"2027-01-09T18:00Z","answer":"..."}
A row scores 1 when the answer equals the gold after normalize(); 'form_changed' flags
answers that match only after numeric/unit normalization (e.g. 1240.50 USD vs 1240.5usd)."""
import json, re, sys
from datetime import datetime, timezone

def norm_time(s):
    s2 = s.strip().replace(" UTC", "Z").replace("UTC", "Z")
    for fmt in ("%Y-%m-%dT%H:%MZ", "%Y-%m-%d %H:%MZ", "%Y-%m-%dT%H:%M:%SZ", "%Y-%m-%d"):
        try:
            d = datetime.strptime(s2, fmt)
            return d.strftime("%Y-%m-%dT%H:%MZ") if "H" in fmt else d.strftime("%Y-%m-%d")
        except ValueError:
            pass
    return None

def norm_qty(s):
    m = re.fullmatch(r"\s*(-?[\d,]*\.?\d+)\s*([A-Za-z%]+)?\s*", s)
    if not m: return None
    num = float(m.group(1).replace(",", ""))
    unit = (m.group(2) or "").lower()
    return (round(num, 6), unit)

def normalize(s):
    s = s.strip().strip('"').strip("'").strip().rstrip(".")
    return s

def score(gold, ans):
    g, a = normalize(gold), normalize(ans)
    if g == a: return 1, False
    if g.lower() == a.lower() and not any(c.isupper() for c in g): return 1, False
    tg, ta = norm_time(g), norm_time(a)
    if tg and tg == ta: return 1, True
    qg, qa = norm_qty(g), norm_qty(a)
    if qg and qg == qa: return 1, True
    if "," in g:
        sg = sorted(x.strip() for x in g.split(","))
        sa = sorted(x.strip() for x in re.split(r",|\band\b", a) if x.strip())
        if sg == sa: return 1, True
    return 0, False

def main():
    tot = ok = changed = 0
    per = {}
    for line in sys.stdin:
        if not line.strip(): continue
        r = json.loads(line)
        s, ch = score(r["gold"], r["answer"])
        tot += 1; ok += s; changed += ch
        per.setdefault(r["item"], []).append(s)
        print(json.dumps({**r, "score": s, "form_changed": ch}, ensure_ascii=False))
    print(json.dumps({"summary": True, "probes": tot, "correct": ok,
                      "fact_recovery": round(ok / tot, 4) if tot else None,
                      "form_changed": changed,
                      "items_all_correct": sum(all(v) for v in per.values()),
                      "items": len(per)}))

if __name__ == "__main__":
    main()
```

## Appendix C: `est.py` (token estimate without the vocabulary)

The o200k_base vocabulary could not be downloaded here: the proxy blocked the host, and I did not try other hosts. This script reproduces o200k's pre-tokenizer splitting for Latin text and counts pieces. BPE never merges across pieces, so the count is a lower bound. Calibration: revision 2 gives 1,650 pieces, and the publisher says "about 1,700 tokens", so I multiply by 1.03. That is **one calibration point**; replace it with `tiktoken.get_encoding("o200k_base")` (`len(enc.encode(text))`) as soon as you can install tiktoken. The tiktoken call is standard but **I did not run it here**.

```python
#!/usr/bin/env python3
"""est.py - token ESTIMATE for o200k_base without the vocabulary (stdlib only).
It emulates o200k_base's pre-tokenizer regex for Latin text. BPE never merges across
pre-token pieces, so the piece count is a LOWER BOUND on the real token count.
Calibration (one point): primer rev 2 gives 1,650 pieces; its publisher says
"about 1,700 tokens", so real ~= pieces x 1.03. Use tiktoken for real counts."""
import re, sys
L  = r"A-Za-zÀ-ɏɐ-ʯͰ-Ͽ"   # letters (Latin, IPA, Greek)
UP = r"A-ZÀ-Þ"                                 # upper case
LO = r"a-zß-ÿɐ-ʯ"                    # lower case (incl. U+0269)
PAT = re.compile(
    rf"[^\r\n{L}0-9]?[{UP}]*[{LO}]+(?:'s|'t|'re|'ve|'m|'ll|'d)?"
    rf"|[^\r\n{L}0-9]?[{UP}]+[{LO}]*(?:'s|'t|'re|'ve|'m|'ll|'d)?"
    r"|[0-9]{1,3}"
    rf"| ?[^\s{L}0-9]+[\r\n/]*"
    r"|\s*[\r\n]+|\s+(?!\S)|\s+")
def pieces(text): return PAT.findall(text)
if __name__ == "__main__":
    t = open(sys.argv[1], encoding="utf-8").read()
    n = len(pieces(t))
    print(f"bytes={len(t.encode())} pieces(lower bound)={n} est_tokens~{round(n*1.03)}")
```

A side observation from this estimator (lower bounds, my own sentences): across 8 sentence pairs from Section 7.3, terse English came to 181 pieces and IOTA-1 to 198. ISO timestamps cost about 11 pieces each in both. `"text"` quotes and the `INF … is` scaffolding are where IOTA-1 loses. IOTA-1 saves only against padded English, which matches the test's result that it did not beat concise English.

---

## References (all opened during this research)

1. Min et al. 2022, Rethinking the Role of Demonstrations: https://arxiv.org/abs/2202.12837
2. Lu et al. 2022, Fantastically Ordered Prompts: https://arxiv.org/abs/2104.08786
3. Zhao et al. 2021, Calibrate Before Use: https://arxiv.org/abs/2102.09690
4. Liu et al. 2021, What Makes Good In-Context Examples for GPT-3?: https://arxiv.org/abs/2101.06804
5. Levy, Bogin & Berant 2023, Diverse Demonstrations Improve In-context Compositional Generalization: https://arxiv.org/abs/2212.06800
6. Tanzer et al. 2023, MTOB benchmark: https://arxiv.org/abs/2309.16575
7. Aycock et al. 2024, Can LLMs Really Learn to Translate a Low-Resource Language from One Grammar Book?: https://arxiv.org/abs/2409.19151
8. Gemini Team 2024, Gemini 1.5 technical report (Kalamang section): https://arxiv.org/html/2403.05530v2
9. Zhang et al. 2024, Teaching LLMs an Unseen Language on the Fly (Findings of ACL): https://aclanthology.org/2024.findings-acl.519
10. Li, Zhao & Scarton 2025, It's All About In-Context Learning!: https://arxiv.org/pdf/2508.19089
11. Hsieh et al. 2023, Tool Documentation Enables Zero-Shot Tool-Usage: https://arxiv.org/abs/2308.00675
12. Wang et al. 2023, Grammar Prompting for DSL Generation: https://arxiv.org/abs/2305.19234
13. Reynolds & McDonell 2021, Prompt Programming for LLMs: https://arxiv.org/abs/2102.07350
14. Lampinen et al. 2022, Can language models learn from explanations in context?: https://arxiv.org/abs/2204.02329
15. Wei et al. 2023, Larger language models do in-context learning differently: https://arxiv.org/abs/2303.03846
16. Agarwal et al. 2024, Many-Shot In-Context Learning: https://arxiv.org/abs/2404.11018
17. Bertsch et al. 2024, In-Context Learning with Long-Context Models: https://arxiv.org/abs/2405.00200
18. Sclar et al. 2024, Quantifying Sensitivity to Prompt Formatting (ICLR): https://arxiv.org/abs/2310.11324
19. Olsson et al. 2022, In-context Learning and Induction Heads: https://arxiv.org/abs/2209.11895
20. Akyürek et al. 2024, In-Context Language Learning: https://arxiv.org/abs/2401.12973
21. Liu et al. 2023, Lost in the Middle (TACL): https://arxiv.org/abs/2307.03172
22. Jaroslawicz et al. 2025, How Many Instructions Can LLMs Follow at Once?: https://arxiv.org/abs/2507.11538
23. Tam et al. 2024, Let Me Speak Freely?: https://arxiv.org/abs/2408.02442
24. Geng et al. 2023, Grammar-Constrained Decoding: https://arxiv.org/abs/2305.13971
25. Jiang et al. 2023, LLMLingua: https://arxiv.org/abs/2310.05736
26. van Gassen 2026, Semantic Compression of LLM Instructions via Symbolic Metalanguages: https://arxiv.org/html/2601.07354v1
27. de Campos et al. 2026, Lossless Prompt Compression via Dictionary-Encoding and ICL: https://arxiv.org/pdf/2604.13066
28. Amjith et al. 2025, In-Context Learning for Esoteric Programming Languages: https://neurips.cc/virtual/2025/131647
29. Yuan et al. 2023/2024, CipherChat (models follow ciphers taught by system prompt plus demonstrations): https://arxiv.org/abs/2308.06463
30. Marro et al. 2024, Agora protocol: https://arxiv.org/abs/2410.11905
31. Chen et al. 2024, Optima: https://arxiv.org/abs/2410.08115
32. Petrov et al. 2023, Language Model Tokenizers Introduce Unfairness Between Languages: https://arxiv.org/abs/2305.15425
33. FIPA Communicative Act Library (SC00037J): https://www.ppgia.pucpr.br/~fabricio/ftp/Aulas/Mestrado/AS/Aula3/SC00037J_FIPA_Performativas_Spec.pdf and https://www.dca.fee.unicamp.br/projects/sapiens/Resources/Agents/Platforms/FIPA/repository/cas.html
34. Anthropic, Use examples (multishot prompting): https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/multishot-prompting
35. Anthropic, Prompt caching: https://platform.claude.com/docs/build-with-claude/prompt-caching
36. Anthropic, Pricing: https://platform.claude.com/docs/en/about-claude/pricing
37. JustAnIota, IOTA-1 profile (1.0.0-alpha.2): https://justaniota.com/specification/iota-1/ and primer revision 2: https://justaniota.com/iota-1/primer.txt

CipherChat (29) is relevant background: models learned a cipher from a system-prompt description plus a few demonstrations. I cite it only for that.

---

## What I could not do

- **No model was run.** I had no LLM API access, so the ablation is predicted, not measured, and the minimal primer is untested.
- **No real token counts.** The o200k_base vocabulary host was blocked by this environment's proxy, and I installed no packages. All token figures are estimates from a pre-tokenizer emulation calibrated on one published number.
- **No raw primer download.** I read revision 2 through a page-rendering fetch tool, so my 6,590-byte copy may differ slightly from the file. I did not have the exact tested primer (revision 1), so the variant sizes are for revision 2.
- **No run against the reference validator.** I could not download `iota1.js` or `vectors.json`, so my checker is not cross-checked against the official one.
- **The web search budget ran out** (a shared limit) near the end. Two planned searches did not run: one more on constructed-language learning, and one to verify the FIPA act list. The FIPA act names in 3.5 are from my own knowledge, not verified.
- Several sources (MetaGlyph, de Campos et al., Li et al., Amjith et al.) are recent preprints or workshop papers that are not peer reviewed, and two give only abstract-level numbers.
