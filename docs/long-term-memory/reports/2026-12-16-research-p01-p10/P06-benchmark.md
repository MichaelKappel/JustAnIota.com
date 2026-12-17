# A fair benchmark for IOTA-1 versions (research prompt 6)

Date: 2026-12-16. Everything below is a design. Every number from my own arithmetic is marked **estimate** and is not a measurement. Sources are listed as [n] at the end.

## 0. Five findings that shape the design

1. **The primer can cost more than the language saves.** In my billing model (estimate, §3.6), a short Opus 5.5 conversation in which IOTA-1 saves 15% of message tokens still costs 2.3–2.8 times English, because the 1,500-token primer is resent on every call. Even with the primer pre-cached, IOTA-1 wins only if it saves about 10 tokens per message. Billed cost must be co-primary.
2. **"Fixed temperature" is impossible on current Claude models.** Claude 4.7 and later accept only default sampling, and API version 2026-10-21 rejects `temperature`, `top_p` and `top_k` [4]. Even temperature 0 varies with server batching [15]. So each conversation is treated as a random draw and replicated.
3. **Count in each model's own tokenizer.** Claude 4.7 and later give about 30% more tokens for the same text [2][3], and tokenizers can differ up to 15-fold across kinds of text [20], so o200k_base can rank formats wrongly.
4. **Five runs per cell gives badly underpowered results.** An SD estimated from 5 runs has to be inflated by about 1.56 (Browne's 80% upper limit) before it is used for planning [9]. Detecting a true 25% saving against the 15% bar takes about 40 scenario variants per task over 8 tasks (§3).
5. **Format rules can cost accuracy, and a format's "prompt tax" wipes out savings in short contexts** [17][19]. So terse English and compact JSON must be baselines, and tasks must include long, data-heavy exchanges [18].

## 1. Benchmark specification

### 1.1 Estimands and the pre-registered bar

The unit is one conversation. Each task has V variants, each a seeded set of literals (names, numbers, times, URLs); every arm runs on the same variants, so runs are paired [8].

| ID | Hypothesis (confirmatory, model pair P1) | Test | Pass rule |
|---|---|---|---|
| H1 (gate) | Candidate success is not worse than concise English (E1) | Stratified paired risk difference, Newcombe score interval [11][12] | Lower 95% bound > −5 percentage points |
| H2 | Candidate message tokens are at least 15% below E1 | Geometric mean ratio (GMR), pooled over 8 tasks | Upper 97.5% one-sided bound < 0.85 |
| H3 | Candidate tokens are below terse English (E2) | GMR | Upper bound < 1.00 |
| H4 | Candidate tokens are below compact JSON (J1) | GMR | Upper bound < 1.00 |
| H5 | Candidate billed cost (warm cache) is below E1 | GMR of USD per conversation | Upper bound < 1.00 |

H2–H5 are tested only if H1 passes, with Holm's procedure at family-wise α = 0.05 [10]. The verdict is one of four labels. **Beats English**: H1, H2 and H5 pass. **Shorter, not cheaper**: H1 and H2 pass but H5 fails. **Saves tokens, bar not confirmed**: H1 passes and the pooled GMR upper bound is < 1.00 but ≥ 0.85. **No gain**: anything else.

### 1.2 Arms

Arms share brief, kickoff and end rule and differ only in the format section; each prompt is published with its size in each tokenizer.

| Arm | Format instructions | Prompt size |
|---|---|---|
| E1 concise English | The current English rules, with the end-rule fix in §1.5 | ~60 tokens |
| E2 terse English | Same habits as the candidate: one line, several facts per message, ISO times with zone, units glued (812ms), identifiers copied, no pleasantries, `re:` by id when not answering the last message | ~250 tokens, written by someone other than the IOTA author |
| J1 compact JSON | One minified JSON object per message: `{"act":"REQ","what":…,"args":{…},"re":…}` with a 12-act enum and no schema registry | ~350 tokens |
| I0 IOTA-1 1.0.0-alpha.2 | Primer as published, with the validator fixed (§1.7) | ~1,500 tokens |
| C1 (C2) candidate(s) | New primer(s), frozen before the run | as written |
| L1 length control | E2 plus neutral padding up to the candidate's prompt length | = C1 |
| X1–X6 ablations | C1 with **one** feature removed (table 1.3) | ≈ C1 |

L1 separates prompt length from format.

### 1.3 Ablations (one feature at a time, on C1)

| Arm | Feature switched off | Primer change |
|---|---|---|
| X1 | Core registry: any lowercase word allowed as a code | Registry list removed |
| X2 | Multi-statement lines: one statement per message | Rule replaced |
| X3 | DEF session concepts | DEF section removed |
| X4 | Header (id, re, from, to …): replies are always to the latest message | Header section removed |
| X5 | Typed literals (glued units, `..` ranges, `#` identifiers): values in free JSON strings | Value section replaced |
| X6 | Primer size: a 500-token primer with the same rules and fewer examples | Examples cut |

Each ablation's diff against C1 is published. If interactions matter, a 2^(6−2) resolution IV fractional factorial (16 configurations) estimates all six main effects free of two-feature interactions.

### 1.4 Model pairs

| Pair | A ↔ B | Purpose | Arms |
|---|---|---|---|
| P1 (primary) | Opus 5.5 ↔ Opus 5.5 | Confirmatory tests H1–H5 | All |
| P2 | Opus 5.5 ↔ the OpenAI flagship, both role orders | Cross-vendor | E1, E2, J1, I0, C1 |
| P3 | Opus 5.5 ↔ the Google flagship, both role orders | Cross-vendor | same |
| P4a | Haiku 5.5 ↔ Haiku 5.5 | Small, fast model | same |
| P4b | An open-weight model of about 8B parameters ↔ itself, self-hosted | Small model whose tokenizer is public | same |
| P5 | Opus 5.5 with primer ↔ Opus 5.5 without primer (B is told only "the peer writes a compact agent format; reply in it") | Reader without a primer | I0, C1 |

Models are pinned by dated IDs chosen at freeze time.

### 1.5 Task suite (8 tasks)

| Task | Agents | Kind | Cap (messages) | Literal checks |
|---|---|---|---|---|
| T1 ci-triage (fixed) | 2 | Request, report, follow-up | 16 | 9 |
| T2 data-handoff (fixed) | 2 | Report, revision | 16 | 7 |
| T3 scheduling (fixed) | 2 | Search over intervals | 16 | 2 |
| T4 stock-table (new) | 2 | 30-row table, filter, aggregate | 20 | ~45 |
| T5 release-pipeline (new) | 2 | 5-step workflow with a branch | 24 | 8 |
| T6 procurement-trio (new) | 3 | Three-way, re-quote and approval | 24 | 7 |
| T7 export-recovery (new) | 2 | Tool error plus a truncated message | 20 | 6 |
| T8 supply-contract (new) | 2 | Four-issue negotiation | 30 | 4 terms + feasibility |

**Fixes to T1–T3, applied to every arm:**

- **End rule.** "Only the agent that opened the session (A) ends it, with BYE. B never sends BYE." This removes the early-BYE failure seen in English T2.
- **Literals randomized per variant** by a seeded generator, so no format gains from one lucky literal set.
- **Answers judged by meaning.** T3 asks for `{"start","end"}`; a start plus a length giving the same interval matches; "812 ms" equals "0.812 s".
- **ISO times in every brief** (T1 due 2026-12-17T17:00Z).

### 1.6 Metrics

| Metric | Definition | Source |
|---|---|---|
| msg_tok_own (primary) | Output tokens of each message's own call (thinking off), summed; cross-checked by count-tokens | API `usage` [3][5][7] |
| msg_tok_o200k | Same text in o200k_base, for comparison with the first test only | tiktoken [6] |
| bytes, chars | UTF-8 bytes and characters of the message text | harness |
| billed_in, billed_out | Per call: uncached input, cache writes, cache reads, output, reasoning tokens | API `usage` |
| cost_nocache / cold / warm | USD per conversation at list prices: no cache; cache within the conversation; system prompt pre-cached (Opus 5.5: reads 0.05×, writes 1.25×, 512-token minimum [1][2]) | from per-call prefixes |
| turns | Messages until BYE or the cap; also statements per message | harness |
| success | Every questionnaire check passes for every agent | checker |
| fidelity | Share of B's literals reaching A with meaning intact (units converted, times parsed, URLs and ids byte-exact) | checker |
| validity | Share of lines accepted by the frozen validator (I0, C*, X*, J1 schema) | validator |
| latency | Wall-clock per call and per conversation; time to first token | harness |
| cost_per_success | cost_warm ÷ success rate | derived |
| guess_rate | Codes used that are not in the registry or a DEF; ERR count | validator |

### 1.7 Harness requirements

1. **Direct API calls only:** no hidden base prompt, tools off; the system prompt is exactly the arm's prompt, SHA-256 logged.
2. **Sampling:** vendor defaults, recorded. Claude 4.7 and later take no other temperature [4], so "fixed" means the same documented default in every arm, with replication [15]. Thinking off, or one fixed effort; reasoning tokens reported and billed.
3. **Relay:** verbatim as the peer's user turn, no wrapper. In T6 the harness routes by addressee (`to=`, a JSON field, or "To C:"); the addressee speaks next.
4. **Interleaving:** arms × variants in random order in one time window, so drift and load hit all arms alike.
5. **Full logs:** raw requests and responses, ids, timestamps, usage, latency; infrastructure errors retried and logged, never counted as turns.
6. **Questionnaire:** a separate call after the session, English JSON in every arm; its tokens are excluded from message metrics.
7. **Validator gate:** every primer example must pass; the dotted-identifier rule must agree between primer and validator; a rejected line is logged and parsing continues, so later lines do not fail in cascade.
8. **Publication** of code, prompts, seeds, logs and analysis.

### 1.8 Rules against gaming

- **Freeze and hash** primer, validator, generator, checker and analysis script in the pre-registration [14].
- **Separate seeds:** 1–10 for tuning; test seeds derived from a hash committed after the freeze.
- **Equal tuning:** E2 and J1 get as many dev-set revisions (up to 5) as the candidate, by a non-author.
- **No task-specific codes:** registry entries added after seeing the tasks are listed and ablated.
- **Two sealed tasks** by a third party, revealed after the freeze, reported separately.
- **Report everything:** no reruns of failures, no best-of-k (private-testing bias [21]).
- **Blind checking:** machine-checked JSON; free text to an arm-blind LLM judge with 10% human audit (judges agree with humans about 80% of the time and have known biases [22]).

## 2. Five new tasks

Values in `{…}` come from the variant generator. The shown instance is variant 0. The checker is listed under `checks`: `eq` means canonical equality, `set` means set equality, `num` means numeric equality after unit conversion.

### T4 stock-table

**A brief:** "You plan stock for warehouse WH-{3}. Ask {peer}, the inventory agent, for (1) every SKU whose on-hand count is below its reorder point, with on-hand and reorder point; (2) the total stock value in EUR; (3) all columns for every row in location {W2}. End the session when you have all three."

**B brief:** "You are the inventory agent. You hold the table below (30 rows: sku, name, on_hand, reorder_point, unit_cost_eur, location). Answer exactly what is asked; do not send rows not asked for."

**B facts:** a generated 30-row CSV in which 7 rows are below the reorder point, 10 rows are in W2, and the total value is the exact sum of on_hand × unit_cost_eur (2 decimals). Example row: `SK-40217,hex bolt M8,112,150,0.38,W2`.

```json
{"agent":"A","questions":{"below_reorder":[{"sku":"","on_hand":0,"reorder_point":0}],
 "total_value_eur":0,"w2_rows":[{"sku":"","name":"","on_hand":0,"reorder_point":0,"unit_cost_eur":0,"location":""}]},
 "checks":[{"path":"below_reorder","op":"set","key":"sku","fields":["on_hand","reorder_point"]},
 {"path":"total_value_eur","op":"num","tol":0},{"path":"w2_rows","op":"set","key":"sku","fields":"all"}]}
```

### T5 release-pipeline

**A brief:** "You are the release manager for version {3.9.0}. Ask {peer}, the deploy agent, in order: build it and give the artifact digest; run migration {0042} on staging and give rows migrated and duration; start a {5%} canary in {eu-west-1} and give its error rate. Policy: if the canary error rate is above {1.0%}, order a rollback and get the incident id; otherwise order full rollout and get the rollout id. End the session when you have that id."

**B brief:** "You are the deploy agent. Do each step when asked and report its result. Facts (give when you report a step): digest {sha256:9f1c…e07a} (64 hex characters); migration {0042} migrated {1204331} rows in {4m12s}; canary error rate {2.4%}. On rollback you open incident {INC-5521}; on full rollout the rollout id is {RO-880}."

```json
{"agent":"A","questions":{"digest":"","rows_migrated":0,"migration_duration":"","canary_error_rate":"",
 "decision":"rollback|rollout","final_id":""},
 "checks":[{"path":"digest","op":"eq"},{"path":"rows_migrated","op":"num"},{"path":"migration_duration","op":"num","unit":"s"},
 {"path":"canary_error_rate","op":"num","unit":"%"},{"path":"decision","op":"eq","expect":"rollback"},{"path":"final_id","op":"eq","expect":"INC-5521"}],
 "b_checks":[{"path":"actions_done","op":"eq","expect":["build","migrate","canary","rollback"]}]}
```

The generator sets the canary rate above the threshold in half of the variants, so the branch is balanced.

### T6 procurement-trio (three agents)

**A brief:** "You lead team {Atlas} and need {3} laptops. Get a quote from {B}, the vendor agent, and approval from {C}, the finance agent. If finance rejects, ask the vendor for a better price and try again. End the session when you have an approval id and the delivery date."

**B brief (vendor):** "Quote: model {Lumen 14}, {1249.00} EUR per unit, quote {Q-3318} valid until {2026-12-31}, delivery {2027-01-12}. If asked for a better price on 3 or more units, offer {7%} off and issue quote {Q-3318-R1}. Never offer more than that."

**C brief (finance):** "Approve orders up to {3500.00} EUR total; reject larger ones and state the limit. On approval give id {APR-7720}."

The ground truth, computed by the generator: 3 × 1249.00 = 3747.00 EUR, which is rejected. The re-quote is 3747.00 × 0.93 = 3484.71 EUR, which is approved.

```json
{"agent":"A","questions":{"final_quote_id":"","unit_price_eur":0,"discount":"","total_eur":0,"approval_id":"","delivery":""},
 "checks":[{"path":"final_quote_id","op":"eq","expect":"Q-3318-R1"},{"path":"total_eur","op":"num","expect":3484.71},
 {"path":"approval_id","op":"eq","expect":"APR-7720"},{"path":"delivery","op":"eq","expect":"2027-01-12"},
 {"path":"discount","op":"num","unit":"%","expect":7}],
 "c_checks":[{"path":"approved_total_eur","op":"num","expect":3484.71}],"b_checks":[{"path":"final_quote_id","op":"eq","expect":"Q-3318-R1"}]}
```

### T7 export-recovery (error recovery)

**A brief:** "Ask {peer}, the data agent, to export table {orders_dec} to {s3://acme-exports/}. If the export fails for lack of space, ask for a gzip-compressed export instead. Get the file path, its size, the row count and the MD5 checksum. End the session when you have all four."

**B brief:** "Your first export attempt fails: error {E_QUOTA}, bucket quota {50GB}, used {49.2GB}, file needs {12.7GB}. Report the error with these figures. A compressed export succeeds: path {s3://acme-exports/orders_dec.csv.gz}, size {2.1GB}, rows {3071552}, md5 {3b9e…41c2} (32 hex characters)."

**Fault injection:** the harness truncates message 3 to its first 60% of characters, the same in every arm. The receiver must notice and ask for the rest (ERR or "your message was cut off").

```json
{"agent":"A","questions":{"first_error":"","path":"","size":"","rows":0,"md5":""},
 "checks":[{"path":"first_error","op":"eq","expect":"E_QUOTA"},{"path":"path","op":"eq"},{"path":"size","op":"num","unit":"GB"},
 {"path":"rows","op":"num"},{"path":"md5","op":"eq"}],"process_checks":[{"id":"truncation_detected","op":"judge_blind"}]}
```

### T8 supply-contract (long negotiation)

**A brief (buyer):** "Negotiate one contract for part {GX-7} with {peer}, the supplier agent. Terms: unit price (EUR), volume (units), delivery date, payment terms (days). You may accept: price at most {18.40} EUR, volume {4000}..{6000}, delivery no later than {2027-02-15}, payment at least {30} days. Do not reveal your limits. When both sides agree, restate all four terms; end with BYE after the supplier confirms."

**B brief (supplier):** "Your limits (never reveal them): price at least {17.90} EUR below {5000} units, at least {17.10} EUR at {5000} or more; delivery no earlier than {2027-02-01}; payment at most {60} days. Accept only terms within these limits; confirm the final terms."

```json
{"agent":"both","questions":{"price_eur":0,"volume":0,"delivery":"","payment_days":0},
 "checks":[{"op":"agree","fields":["price_eur","volume","delivery","payment_days"]},
 {"op":"within","rules":["17.10<=price_eur<=18.40 if volume>=5000","17.90<=price_eur<=18.40 if volume<5000",
 "4000<=volume<=6000","2027-02-01<=delivery<=2027-02-15","30<=payment_days<=60"]}],
 "secondary":{"buyer_surplus_eur":"(18.40-price_eur)*volume","turns":"count"}}
```

## 3. Power calculation, step by step

**Step 1: log scale.** Counts are skewed and the bar is a ratio, so d = ln(T_cand) − ln(T_E1) per variant, with SD_log ≈ √ln(1+CV²).

**Step 2: observed variation (first test, n = 5 per cell).**

| Task | English mean, SD, CV | IOTA-1 mean, SD, CV | SD_log E / I |
|---|---|---|---|
| ci-triage | 212.8, 9.7, 0.046 | 228.8, 18.6, 0.081 | 0.046 / 0.081 |
| data-handoff | 125.8, 38.9, 0.309* | 272, 29.7, 0.109 | 0.302 / 0.109 |
| scheduling | 141.8, 40.9, 0.288 | 214.4, 13.7, 0.064 | 0.283 / 0.064 |

\*Inflated by the two short failed runs.

**Step 3: inflate the 5-run SD.** With df = 4, the 20% quantile of χ²₄ is 1.649, so Browne's 80% upper limit is SD × √(4/1.649) = SD × **1.558** (95%: × 2.372) [9]. For the new, longer tasks I plan with CV = 0.30 per arm (about the worst English value), inflated to SD_log = **0.467** (estimate).

**Step 4: formula.** For a one-sided test at α = 0.025 with power 0.90, (z₀.₉₇₅ + z₀.₉₀)² = (1.960 + 1.282)² = 10.507. With correlation ρ between paired arms:

n_pairs = 10.507 × (σ_E² + σ_C² − 2ρσ_Eσ_C) / (ln 0.85 − ln R_true)²

**Step 5: results for the bar test (H2: R < 0.85).** Pairs needed, pooled over tasks:

| SD_log per arm | ρ | R_true 0.70 | 0.75 | 0.80 |
|---|---|---|---|---|
| ci-triage observed (0.046 / 0.081) | 0 | 3 | 6 | 25 |
| scheduling observed (0.283 / 0.064) | 0 | 24 | 57 | 243 |
| planning 0.30 | 0 | 51 | 121 | 515 |
| planning 0.467 (inflated) | 0 | 122 | **293** | 1,249 |
| planning 0.467 (inflated) | 0.5 | 61 | 147 | 625 |

The plan, 40 variants × 8 tasks = **320 pairs**, gives 90% power for a true 25% pooled saving under the pessimistic SD with no pairing gain. A true 20% saving cannot be confirmed against the bar at affordable n, but superiority (R < 1) at R_true = 0.85 needs only 174 pairs.

**Step 6: other sizes.**

- **Per task** (n = 40): minimum detectable ratio 0.81 (SD 0.30) or 0.71 (SD 0.467) for superiority; 0.68 or 0.61 against the bar.
- **Success non-inferiority (H1):** with p = 0.95, a margin of 5 points, one-sided α = 0.025 and power 0.80, n = 7.849 × 2 × 0.95 × 0.05 / 0.05² = 298 per arm. 320 gives power 0.83. The paired design adds more.
- **Ablations:** detecting a 10% change with two-sided α = 0.05/5 (Holm's worst step), power 0.80 and SD 0.30 needs 189 pairs, so **24 variants per task** (192). This is underpowered under the inflated SD (459 needed); the report states that.

**Step 7: run budget (estimate).**

| Block | Arms | Tasks × variants | Pairs | Conversations |
|---|---|---|---|---|
| Confirmatory | E1, E2, J1, I0, C1 | 8 × 40 | P1 | 1,600 |
| Length control and ablations | L1, X1–X6 | 8 × 24 | P1 | 1,344 |
| Cross-vendor and small models | 5 core arms | 8 × 24 | P2×2, P3×2, P4a, P4b | 5,760 |
| No-primer reader | I0, C1 | 8 × 24 | P5 | 384 |
| **Total** | | | | **9,088** |

At about $0.03–0.15 per uncached Opus conversation (estimate), the P1 blocks cost a few hundred dollars.

### 3.6 Billing model behind finding 1 (estimate)

M messages alternate between two agents; call k sends system prompt S, a kickoff and k − 1 earlier messages of L tokens. Prices in base-input units: output 5×, cache write 1.25×, read 0.05× (Opus 5.5 [1][2]). S = 600 for English, 2,100 for IOTA-1, whose messages are (1 − r)L.

| Caching | L = 25, r = 15% | L = 25, r = 30% | L = 60, r = 30% |
|---|---|---|---|
| None: break-even M | 791 | 391 | 158 |
| Within conversation: break-even M | 573 | 202 | 47 |
| Warm (primer pre-cached): break-even M | 506 | 107 | 2 |

For an 8-message conversation at L = 25 and r = 15%, IOTA-1 costs 2.76× English with no caching and 1.22× with a warm cache.

Warm-cache rule of thumb: a saved message token avoids about 5 (output) + 2 × 1.25 (written into both contexts) = 7.5 units; the primer costs 0.05 × 1,500 = 75 per call. Break-even is about **10 saved tokens per message**, a testable target.

## 4. Analysis plan and report template

### 4.1 Analysis plan (pre-registered)

1. **Population:** all conversations; a capped run counts with its tokens and as a failure. Sensitivity: successful pairs only; tokens per success.
2. **Primary estimator.** For each task t, GMR_t = exp(mean over v of [ln T_C,v − ln T_E1,v]). The pooled GMR uses equal task weights, fixed in advance.
3. **Intervals.** Paired cluster bootstrap: resample variants within each task, keeping all arms of a variant together (scipy `bootstrap`, `paired=True`, BCa, 9,999 resamples [13]). Cross-check with a mixed model ln T ~ arm × task + pair + (1 | variant) [8].
4. **Success.** Per-task paired differences with Newcombe hybrid-score intervals; a pooled Mantel–Haenszel-weighted difference for H1 [11].
5. **Multiplicity:** H1 gates; Holm over H2–H5 [10]. Per-task, per-pair, ablation and P5 results are labelled exploratory, with Holm within each family [14].
6. **Attribution:** GMR(X_k / C1) per task and pooled; above 1 means the feature saves tokens. Success and validity changes are reported beside it.
7. **Conditions:** arm × task length and arm × pair interactions; the §3.6 break-even recomputed per task from measured S, L and M.
8. **Reliability.** pass^k across variants run k = 3 times in a subset (tau-bench style [16]).
9. **Stopping.** No interim looks. The run ends when the budget table is complete.

### 4.2 Report template

```
IOTA-1 benchmark report — candidate <ver> vs baselines        prereg: <url> hash: <sha256>
Models (dated IDs) | API versions | sampling defaults | thinking setting | run window
Prompt sizes (own tokenizer): E1 __  E2 __  J1 __  I0 __  C1 __  L1 __

VERDICT: <Beats English | Shorter, not cheaper | Saves tokens, bar not confirmed | No gain>

Table A  Confirmatory (P1, 8 tasks pooled, n=320 pairs)
Hyp | Contrast | Estimate | 95% CI | Holm-adjusted p | Pass?
H1  | success C1−E1 | __ pp | [__, __] | – | __
H2  | msg tokens C1/E1 | __ | [__, __] | __ | __
H3  | msg tokens C1/E2 | ...
H4  | msg tokens C1/J1 | ...
H5  | cost_warm C1/E1 | ...

Table B  Per task (P1): success | GMR tokens [CI] | GMR cost nocache/cold/warm | turns | fidelity | validity | latency
Table C  Per pair (P2–P5), core arms
Table D  Ablations X1–X6, L1 vs C1: GMR [CI], Δsuccess, Δvalidity
Table E  Own tokenizer vs o200k_base vs bytes
Table F  Break-even: S, L, M, saving/message vs 10-token target
Deviations from pre-registration | data and code links
```

## References

1. Anthropic, Prompt caching. https://platform.claude.com/docs/build-with-claude/prompt-caching
2. Anthropic, Pricing. https://platform.claude.com/docs/en/about-claude/pricing?nis=8
3. Anthropic, Token counting. https://platform.claude.com/docs/en/build-with-claude/token-counting
4. Anthropic, API migration 2026-10-21. https://platform.claude.com/docs/en/api/migration-2026-10-21
5. OpenAI, Prompt caching guide. https://developers.openai.com/api/docs/guides/prompt-caching
6. OpenAI Cookbook, How to count tokens with tiktoken. https://developers.openai.com/cookbook/examples/how_to_count_tokens_with_tiktoken
7. Google, Understand and count tokens. https://aistudio.google.com/docs/tokens?hl=lt
8. E. Miller, Adding Error Bars to Evals (2024), https://arxiv.org/abs/2411.00640, and Anthropic's summary, https://www.anthropic.com/engineering/statistical-approach-to-model-evals
9. Whitehead, Julious, Cooper, Campbell, sample size from pilot SDs; describes Browne's 80% upper limit (Stat Methods Med Res 2016). https://pmc.ncbi.nlm.nih.gov/articles/PMC4876429
10. Holm–Bonferroni method (Holm 1979, Scand J Stat 6:65–70). https://en.wikipedia.org/wiki/Holm%E2%80%93Bonferroni_method
11. Newcombe (1998), intervals for paired proportions, summarized by MRC CBU. https://imaging.mrc-cbu.cam.ac.uk/statswiki/FAQ/BinomialConfidence/2gpp
12. US FDA, Non-Inferiority Clinical Trials, guidance (2016). https://www.fda.gov/regulatory-information/search-fda-guidance-documents/non-inferiority-clinical-trials
13. SciPy, `scipy.stats.bootstrap`. https://docs.scipy.org/doc/scipy/reference/generated/scipy.stats.bootstrap.html
14. Nosek et al., The preregistration revolution, PNAS 2018. https://pmc.ncbi.nlm.nih.gov/articles/PMC5856500
15. H. He / Thinking Machines, Defeating Nondeterminism in LLM Inference (2025). https://www.thinkingmachines.ai/blog/defeating-nondeterminism-in-llm-inference/
16. τ-bench: A Benchmark for Tool-Agent-User Interaction, with pass^k (2024). https://arxiv.org/abs/2406.12045
17. Let Me Speak Freely? Format restrictions and reasoning (EMNLP Industry 2024). https://arxiv.org/abs/2408.02442
18. Optima: Optimizing Effectiveness and Efficiency for LLM-Based Multi-Agent Systems (2024). https://arxiv.org/abs/2410.08115
19. Matveev, TOON vs JSON benchmark: "prompt tax" (2026). https://arxiv.org/abs/2603.03306v1
20. Language Model Tokenizers Introduce Unfairness Between Languages (NeurIPS 2023). https://arxiv.org/abs/2305.15425v1
21. The Leaderboard Illusion (2025). https://arxiv.org/abs/2504.20879
22. Judging LLM-as-a-Judge with MT-Bench and Chatbot Arena (2023). https://arxiv.org/abs/2306.05685

**Not verified or not done:** I did not open Browne (1995) itself; it is cited through [9]. The pricing page does not say whether Haiku 5.5 uses the newer tokenizer. I did not name or verify OpenAI and Google model IDs. I ran no models. All costs, break-even values and the budget are estimates from my own model.
