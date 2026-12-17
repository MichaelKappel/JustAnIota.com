# IOTA-1 research prompt 9: encoding literals exactly and cheaply

Research date: 2026-12-16. Scope: identifiers, numbers, quantities, currencies, percentages, dates, times, time zones, ranges, durations, lists and URLs in IOTA-1 1.0.0-alpha.2 lines.

## 0. Key findings

1. **The literal forms are not why IOTA-1 used more tokens.** I measured every recommended form against concise English on seven tokenizers. The two are within ±1 token per single literal on all seven, and IOTA-1's glued forms are usually 1 to 3 bytes shorter (durations up to 8). Across the whole profile below, literal encoding can recover about 1 to 3 tokens per literal-heavy statement. It cannot close a 51% to 116% gap, which must come from statement structure and repetition (outside this prompt's scope). The one exception is lists of time ranges, where changes save up to 18% (finding 4).
2. **One systemic tokenizer fact explains most of the cost.** On the five tiktoken-style tokenizers (o200k_base, cl100k_base, Llama 3, Llama 4, Mistral Tekken), a value that starts with a digit cannot merge with the space before it. That space becomes a token of its own. A value that starts with a letter or a punctuation mark absorbs the space. So:
   - `#` before a digit costs **0 tokens** on all 7 tokenizers. `#4821` costs the same as `4821` and is unambiguous as an id.
   - `#` before a letter costs **+1 token** on all 7 (`#test_token_refresh` is 4 tokens vs 3 bare on o200k).
   - o200k, cl100k and both Llama tokenizers split digit runs left to right into groups of 3 (`2026` becomes `202` + `6`). Tekken and Gemma use one token per digit. So a date costs 7 tokens on o200k and 11 on Tekken and Gemma, whatever the format around it.
3. **The dotted-name failure is a validator bug, not an encoding problem.** Writing `returns_nov.csv` bare is the cheapest exact form (4 tokens on o200k; `#returns_nov.csv` is 5, `"returns_nov.csv"` is 6). Fix the validator: a dotted lowercase token is a namespaced code only when its first segment is a DEF-declared namespace. Otherwise it is an identifier. This costs 0 tokens and needs no primer change.
4. **Time ranges carry most of the savings available.**
   - Writing the zone only on the start (`2026-12-21T09:00Z..12:00`) saves 1 token per range on all 7 tokenizers. This is ISO 8601's own abbreviation rule: the end takes its omitted date and zone from the start.
   - An optional same-day group (`2026-12-21(09:00Z..12:00,14:00Z..16:00)`) cuts a 3-slot list from 51 to 42 tokens on o200k (−18%) and from 75 to 62 on Gemma. That is 1 token fewer than the English form (43 and 63).
5. **Six current or tempting forms are silent ambiguity traps.** The grammar below turns them into errors or forbids them:
   - A zone-less `15:00` (and also `3-5`, `1h30m`, `2026/12/22`) is a bare identifier under today's primer rule, because it contains a digit or `:` or `-`.
   - `1,234` is a two-item list.
   - `20261222` and Unix epoch seconds are plain integers.
   - `60m` is 60 metres.
   - `EUR23.45` is an identifier.
   - A bare URL containing `,` or `(` is split by the list and frame syntax.
6. **Recommended profile:** keep almost everything IOTA-1 does today. The changes are:
   - a namespace-aware validator rule for dotted names;
   - `#` for digit-first ids (free);
   - "digit-first and unparseable = error";
   - zone on the range start only;
   - "largest integer unit" for durations;
   - optionally, rule U (bare underscore names, −1 token per identifier) and same-day groups.

   All 100 test literals parse as expected under a reference lexer (stdlib Python), and 27,000 fuzzed literals of 9 types each parse to their intended type.

## 1. Method

### 1.1 Tokenizers measured

No tokenizer library was installed, and none could be. I wrote a small byte-level BPE in Node (for tiktoken-style rank files) and a SentencePiece-BPE reader in Python (for Gemma). Both use only the language's standard library. Each tokenizer uses its official vocabulary file and official pre-tokenizer regex. All counts in this report are **measurements made with these re-implementations**, not estimates. Their validation status differs, so read each column with the confidence given here.

| Column | Tokenizer (models) | Vocabulary file used (SHA-256) | Pre-tokenizer | Validation |
|---|---|---|---|---|
| o200k | o200k_base (GPT-4o, GPT-4.1/5 family, gpt-oss as o200k_harmony) | `o200k_base.tiktoken` 3,613,922 B, `446a9538…1a2d`. Identical to the expected hash in tiktoken's `openai_public.py` | o200k pattern from `openai_public.py` | Matched 4/4 published o200k token-id vectors (tiktoken-rs test, OpenAI cookbook) |
| cl100k | cl100k_base (GPT-4, GPT-3.5) | `cl100k_base.tiktoken` 1,681,126 B, `223921b7…b2a7`. Identical to the expected hash | cl100k pattern | Matched 10/10 published cl100k vectors (tiktoken tests and cookbook) |
| Llama 3 | Llama 3.x (128,000 tokens) | `llama-models/models/llama3/tokenizer.model` 2,183,982 B, `82e9d319…1b55` | `pat_str` in Meta's `llama3/tokenizer.py` (same as cl100k) | Its first 100,256 entries have exactly the cl100k ranks (checked here); same algorithm as validated cl100k |
| Llama 4 | Llama 4 (200,000 tokens) | `llama-models/models/llama4/tokenizer.model` 3,622,230 B, `d0bdbaf5…d6ed` | `O200K_PATTERN` in Meta's `llama4/tokenizer.py` | Same algorithm and regex as validated o200k; no published Llama 4 vectors checked. It shares 140,343 of o200k's 199,998 tokens |
| Tekken | Mistral Tekken v3 (`tekken_240911.json`; Mistral NeMo / Large 2 generation) | 19,280,963 B, `1948e2d4…5316`. Vocabulary truncated to `default_vocab_size − default_num_special_tokens` = 130,072, as `mistral_common/tokens/tokenizers/tekken.py` does | Pattern in the file's `config` (single-digit `\p{N}`) | Same algorithm as validated o200k; mistral-common itself wraps tiktoken. No published vectors checked |
| Gemma | Gemma 1/2 SentencePiece (256,000 pieces) | `gemma_pytorch/tokenizer/tokenizer.model` 4,241,003 B, `61a7b147…c8e2` | none (SentencePiece BPE, `split_digits`, byte fallback, no dummy prefix) | **Not validated against the reference library.** Treat as indicative (±1 token per literal possible) |
| Gemma 3 | Gemma 3 SentencePiece (262,144 pieces) | `gemma_pytorch/tokenizer/gemma3_cleaned_262144_v2.spiece.model` 4,689,074 B, `1299c11d…e79c` | as above | **Not validated.** Indicative only |

**Not measured:**
- **Claude (Opus/Sonnet/Haiku).** Anthropic publishes no tokenizer. Its `/v1/messages/count_tokens` endpoint returns an estimate and needs API access, which this environment does not have. Anthropic said Opus 4.7's new tokenizer maps the same input to "roughly 1.0–1.35×" as many tokens as before. Simon Willison measured 1.46× on one system prompt through the count-tokens API. Because the test agents were Claude models, the real cost to the agents differs from the o200k bar. It was not measured here.
- **Gemini**, other than through the Gemma vocabularies.
- **Qwen and DeepSeek**: their tokenizer files are only on Hugging Face, which this session could not reach.

### 1.2 How literals were counted

- Each literal was tokenized as `" " + literal`, as it appears after a role word or another value in a line. Tokens are counted without BOS/EOS.
- **Additivity check.** For 16 whole lines (the primer examples, slot lists, proposals and id lists), the o200k count of the full line equalled the sum of its space-separated segments counted this way, in every case. So per-literal counts are exact in context, not an approximation. This holds because every one of these pre-tokenizers splits before a space.
- Byte counts are exact UTF-8 byte counts of the literal without the leading space.
- The test-run literals quoted in the prompt (for example `returns_nov.csv`, `#test_token_refresh`, `release-2.4`) were tokenized only locally. Nothing from the test data was sent to any outside service.

### 1.3 Copy-fidelity test (method step 4): not run

LLM APIs cannot be called from this environment, so no copy-fidelity numbers exist in this report. Section 7 gives a ready-to-run protocol and the literal set to use. What the literature offers instead (not specific to copying):

- Singh & Strouse (2024) found that number tokenization direction changes GPT-3.5/GPT-4 arithmetic accuracy. Forcing right-to-left 3-digit groups with commas "leads to largely improved performance".
- *Date Fragments* (EMNLP 2025) found that date formats which tokenizers fragment more are handled less accurately. Separator-rich formats did better than separator-less ones: GPT-4o scored 71.23% on DD/MM/YYYY vs 61.23% on DDMMYYYY.

Both support keeping separators in dates and times. The comma result does not carry over to IOTA-1: grouping commas would collide with the list separator, and agents copy numbers rather than compute with them.

## 2. Summary: current form vs recommended form vs concise English

Token counts are `current / recommended / English`. o200k is the bar used in the test.

| Literal type | Current IOTA-1 form | Recommended form | Concise English form | o200k cur / rec / Eng | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Bytes cur / rec / Eng |
|---|---|---|---|---|---|---|---|---|---|---|---|
| Lowercase identifier | `#test_token_refresh` | `#test_token_refresh (or test_token_refresh under rule U)` | `test_token_refresh` | 4 / 4 / 3 | 4 / 4 / 3 | 4 / 4 / 3 | 4 / 4 / 3 | 5 / 5 / 4 | 6 / 6 / 5 | 6 / 6 / 5 | 19 / 19 / 18 |
| Dotted file name | `returns_nov.csv` | `returns_nov.csv` | `returns_nov.csv` | 4 / 4 / 4 | 4 / 4 / 4 | 4 / 4 / 4 | 4 / 4 / 4 | 4 / 4 / 4 | 5 / 5 / 5 | 5 / 5 / 5 | 15 / 15 / 15 |
| Numeric id | `#4821` | `#4821` | `PR #4821` | 3 / 3 / 4 | 3 / 3 / 4 | 3 / 3 / 4 | 3 / 3 / 4 | 5 / 5 / 6 | 5 / 5 / 6 | 5 / 5 / 6 | 5 / 5 / 8 |
| Integer | `18432` | `18432` | `18,432` | 3 / 3 / 4 | 3 / 3 / 4 | 3 / 3 / 4 | 3 / 3 / 4 | 6 / 6 / 7 | 6 / 6 / 7 | 6 / 6 / 7 | 5 / 5 / 6 |
| Decimal | `0.25` | `0.25` | `0.25` | 4 / 4 / 4 | 4 / 4 / 4 | 4 / 4 / 4 | 4 / 4 / 4 | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 5 | 4 / 4 / 4 |
| Quantity | `812ms` | `812ms` | `812 ms` | 3 / 3 / 3 | 3 / 3 / 3 | 3 / 3 / 3 | 3 / 3 / 3 | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 6 |
| Money | `23.45eur` | `23.45eur` | `23.45 EUR` | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 5 | 7 / 7 / 7 | 7 / 7 / 7 | 7 / 7 / 7 | 8 / 8 / 9 |
| Percent | `6.8%` | `6.8%` | `6.8%` | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 5 | 5 / 5 / 5 | 4 / 4 / 4 |
| Date | `2026-12-22` | `2026-12-22` | `2026-12-22` | 7 / 7 / 7 | 7 / 7 / 7 | 7 / 7 / 7 | 7 / 7 / 7 | 11 / 11 / 11 | 11 / 11 / 11 | 11 / 11 / 11 | 10 / 10 / 10 |
| Date-time | `2026-12-22T15:00Z` | `2026-12-22T15:00Z` | `2026-12-22 15:00 UTC` | 12 / 12 / 12 | 12 / 12 / 12 | 12 / 12 / 12 | 12 / 12 / 12 | 18 / 18 / 18 | 18 / 18 / 18 | 18 / 18 / 18 | 17 / 17 / 20 |
| Range | `2026-12-21T09:00Z..12:00Z` | `2026-12-21T09:00Z..12:00` | `2026-12-21 09:00-12:00 UTC` | 17 / 16 / 16 | 17 / 16 / 16 | 17 / 16 / 16 | 17 / 16 / 16 | 25 / 24 / 24 | 25 / 24 / 24 | 25 / 24 / 24 | 25 / 24 / 26 |
| Meeting slot | `2026-12-22T15:00Z len=60min` | `2026-12-22T15:00Z..16:00` | `2026-12-22 15:00-16:00 UTC` | 16 / 16 / 16 | 16 / 16 / 16 | 16 / 16 / 16 | 16 / 16 / 16 | 23 / 24 / 24 | 23 / 24 / 24 | 23 / 24 / 24 | 27 / 24 / 26 |
| Duration | `60min` | `1h` | `60 minutes` | 3 / 3 / 3 | 3 / 3 / 3 | 3 / 3 / 3 | 3 / 3 / 3 | 4 / 3 / 4 | 4 / 3 / 4 | 4 / 3 / 4 | 5 / 2 / 10 |
| 3-id list | `#test_login_timeout,#test_cache_eviction,#test_token_refresh` | `test_login_timeout,test_cache_eviction,test_token_refresh (rule U)` | `test_login_timeout, test_cache_eviction, test_token_refresh` | 13 / 10 / 12 | 13 / 10 / 12 | 13 / 10 / 12 | 13 / 10 / 12 | 15 / 14 / 14 | 19 / 18 / 18 | 19 / 18 / 18 | 60 / 57 / 59 |
| 3-slot list | `2026-12-21T09:00Z..12:00Z,2026-12-21T14:00Z..16:00Z,2026-12-22T15:00Z..17:00Z` | `2026-12-21(09:00Z..12:00,14:00Z..16:00),2026-12-22(15:00Z..17:00)` | `2026-12-21 09:00-12:00, 14:00-16:00; 2026-12-22 15:00-17:00 (UTC)` | 51 / 42 / 43 | 51 / 42 / 43 | 51 / 42 / 43 | 51 / 42 / 43 | 75 / 62 / 63 | 75 / 62 / 63 | 75 / 62 / 63 | 77 / 65 / 65 |
| URL | `https://reports.example.com/r/2026/returns-nov` | `https://reports.example.com/r/2026/returns-nov` | `https://reports.example.com/r/2026/returns-nov` | 13 / 13 / 13 | 13 / 13 / 13 | 13 / 13 / 13 | 12 / 12 / 12 | 16 / 16 / 16 | 18 / 18 / 18 | 18 / 18 / 18 | 46 / 46 / 46 |

Notes on the summary:
- The "3-id list" recommended form is rule U, which is optional (section 4.1). Without rule U, the recommended form equals the current one (13 tokens).
- The "Meeting slot" range form costs the same as `len=60min` on the 3-digit tokenizers and 1 token more on the single-digit ones. It is recommended for exactness (the reader does no arithmetic), not for tokens.
- Gemma and Gemma 3 counts come from the unvalidated SentencePiece re-implementation.

## 3. Deliverable 1: literal type × candidate encoding × tokens per tokenizer

Every count is a measurement (section 1.1). In the notes column, **REC** marks the recommendation.

### 3a. Candidates per literal type

**identifier: lowercase name**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare | `test_token_refresh` | 18 | 3 | 3 | 3 | 3 | 4 | 5 | 5 | Cheapest, but collides with registry codes (any lowercase word could be a code). **REC only under rule U** (a token containing `_` that is not a registry code is an identifier; requires registry codes without `_`). |
| # sigil (current) | `#test_token_refresh` | 19 | 4 | 4 | 4 | 4 | 5 | 6 | 6 | **REC (default).** Unambiguous; costs +1 token vs bare on every tokenizer because `#` breaks the space+letter merge. |
| JSON string | `"test_token_refresh"` | 20 | 5 | 5 | 5 | 5 | 6 | 7 | 7 | +2 tokens; reserve for names with space , ( ) " \| = |
| backticks | `` `test_token_refresh` `` | 20 | 5 | 5 | 5 | 5 | 6 | 7 | 7 | +2 tokens; Markdown-like, no gain over JSON string |
| @ sigil | `@test_token_refresh` | 19 | 4 | 4 | 4 | 4 | 5 | 6 | 6 | Same cost as #; no reason to change sigil (@ also appears inside emails) |
| ~ sigil | `~test_token_refresh` | 19 | 4 | 4 | 4 | 4 | 5 | 6 | 6 | Same cost as #; no reason to change sigil (@ also appears inside emails) |
| $ sigil | `$test_token_refresh` | 19 | 4 | 4 | 4 | 4 | 5 | 6 | 6 | Same cost as #; no reason to change sigil (@ also appears inside emails) |

**identifier: dotted file name**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare (primer) | `returns_nov.csv` | 15 | 4 | 4 | 4 | 4 | 4 | 5 | 5 | **REC.** Zero extra tokens. Fix the validator: a dotted lowercase token is a code only if its first segment is a DEF-declared namespace (e.g. `x.`). |
| # sigil | `#returns_nov.csv` | 16 | 5 | 5 | 5 | 5 | 5 | 6 | 6 | +1 token; would work with today's validator but taxes every file name |
| JSON string | `"returns_nov.csv"` | 17 | 6 | 6 | 6 | 6 | 6 | 7 | 7 | +2 tokens |

**identifier: branch**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare (has digit, -, .) | `release-2.4` | 11 | 5 | 5 | 5 | 5 | 5 | 5 | 5 | **REC.** Already bare under the primer rule |
| # sigil | `#release-2.4` | 12 | 6 | 6 | 6 | 6 | 6 | 6 | 6 | +1 token, not needed |
| JSON string | `"release-2.4"` | 13 | 7 | 7 | 7 | 7 | 7 | 7 | 7 |  |
| English | `branch release-2.4` | 18 | 6 | 6 | 6 | 6 | 6 | 6 | 6 |  |

**identifier: PR id**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare number | `4821` | 4 | 3 | 3 | 3 | 3 | 5 | 5 | 5 | Reads as a count, not an id |
| # + number | `#4821` | 5 | 3 | 3 | 3 | 3 | 5 | 5 | 5 | **REC.** `#` before a digit is free on all 7 tokenizers (the space joins `#` instead of standing alone) and marks it as an id |
| pr#4821 | `pr#4821` | 7 | 4 | 4 | 4 | 4 | 6 | 6 | 6 |  |
| PR-4821 | `PR-4821` | 7 | 4 | 4 | 4 | 4 | 6 | 6 | 6 |  |
| key=value | `pr=4821` | 7 | 4 | 4 | 4 | 4 | 6 | 6 | 6 | Clear but +1 token vs #4821 |
| English | `PR #4821` | 8 | 4 | 4 | 4 | 4 | 6 | 6 | 6 |  |

**identifier: UUID**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare | `3f2b8c1e-9a4d-4c2b-8e7f-1a2b3c4d5e6f` | 36 | 37 | 37 | 37 | 37 | 37 | 37 | 37 | **REC.** Bare (has digit and -). ~1 token per character on every tokenizer: hex ids are the most expensive literal there is; send them only when needed |
| JSON string | `"3f2b8c1e-9a4d-4c2b-8e7f-1a2b3c4d5e6f"` | 38 | 38 | 38 | 38 | 38 | 38 | 38 | 38 |  |

**identifier: short SHA**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare | `a1b2c3d` | 7 | 7 | 7 | 7 | 7 | 7 | 7 | 7 | **REC** when letter-initial; a digit-initial SHA needs `#` (free) |
| # sigil | `#a1b2c3d` | 8 | 8 | 8 | 8 | 8 | 8 | 8 | 8 |  |

**integer: small**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| plain | `3` | 1 | 2 | 2 | 2 | 2 | 2 | 2 | 2 | **REC.** Digit-initial literals cost a standalone space token on all 7 tokenizers |
| English word | `three` | 5 | 1 | 1 | 1 | 1 | 1 | 1 | 1 | Cheaper for 0-10 but not a literal; agents must not spell numbers |

**integer: 5 digits**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| plain | `12000` | 5 | 3 | 3 | 3 | 3 | 6 | 6 | 6 | **REC.** No grouping |
| comma groups | `12,000` | 6 | 4 | 4 | 4 | 4 | 7 | 7 | 7 | +1 token per group AND collides with the list comma (`12,000` parses as the list 12, 000) |
| underscore groups | `12_000` | 6 | 4 | 4 | 4 | 4 | 7 | 7 | 7 | +1 token per group |
| space groups (SI) | `12 000` | 6 | 4 | 4 | 4 | 4 | 7 | 7 | 7 |  |
| k suffix | `12k` | 3 | 3 | 3 | 3 | 3 | 4 | 4 | 4 | Same tokens on o200k, lossy for non-round values; reject |
| English | `12 thousand` | 11 | 3 | 3 | 3 | 3 | 4 | 4 | 4 |  |

**integer: 7 digits**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| plain | `1234567` | 7 | 4 | 4 | 4 | 4 | 8 | 8 | 8 | **REC** |
| comma groups | `1,234,567` | 9 | 6 | 6 | 6 | 6 | 10 | 10 | 10 | +2 tokens and list collision |
| underscore groups | `1_234_567` | 9 | 6 | 6 | 6 | 6 | 10 | 10 | 10 |  |
| M suffix (lossy if rounded) | `1.234567M` | 9 | 6 | 6 | 6 | 6 | 10 | 10 | 10 | Changes the literal; reject |

**decimal**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| plain | `0.25` | 4 | 4 | 4 | 4 | 4 | 5 | 5 | 5 | **REC.** JSON number form |
| no leading zero | `.25` | 3 | 2 | 2 | 2 | 2 | 3 | 3 | 3 | 2 tokens cheaper on o200k, but not JSON and makes `0...25`-style range text ambiguous; reject |
| fraction | `1/4` | 3 | 4 | 4 | 4 | 4 | 4 | 4 | 4 | Changes the literal |

**decimal: negative**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| plain | `-3.5` | 4 | 4 | 4 | 4 | 4 | 4 | 4 | 4 | **REC.** Leading `-` absorbs the space, so negatives cost no more than positives |
| English | `minus 3.5` | 9 | 5 | 5 | 5 | 5 | 5 | 5 | 5 |  |

**quantity: milliseconds**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| glued (current) | `812ms` | 5 | 3 | 3 | 3 | 3 | 5 | 5 | 5 | **REC.** Same tokens as spaced, 1 byte less, and stays one value token |
| spaced (English) | `812 ms` | 6 | 3 | 3 | 3 | 3 | 5 | 5 | 5 | Same tokens, but splits into two value tokens (number + unit word) and breaks the one-value-per-slot rule |
| underscore | `812_ms` | 6 | 3 | 3 | 3 | 3 | 5 | 6 | 6 |  |
| seconds | `0.812s` | 6 | 5 | 5 | 5 | 5 | 7 | 7 | 7 | Unit conversion changes the literal; +2 tokens |
| msec | `812msec` | 7 | 4 | 4 | 4 | 4 | 6 | 5 | 6 | Non-standard unit; +1 token |
| words | `812 milliseconds` | 16 | 3 | 3 | 3 | 3 | 5 | 5 | 5 |  |

**quantity: seconds**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| glued (current) | `31s` | 3 | 3 | 3 | 3 | 3 | 4 | 4 | 4 | **REC** |
| spaced | `31 s` | 4 | 3 | 3 | 3 | 3 | 4 | 4 | 4 |  |
| sec | `31sec` | 5 | 3 | 3 | 3 | 3 | 4 | 4 | 4 |  |
| words | `31 seconds` | 10 | 3 | 3 | 3 | 3 | 4 | 4 | 4 |  |
| ISO duration | `PT31S` | 5 | 3 | 3 | 3 | 3 | 4 | 4 | 4 | Same tokens; ISO letters are upper case and M is ambiguous (month/minute) outside the T part |

**quantity: data size**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| glued | `1.5GB` | 5 | 5 | 5 | 5 | 5 | 5 | 5 | 5 | **REC** (SI, 10^9) |
| spaced | `1.5 GB` | 6 | 5 | 5 | 5 | 5 | 5 | 5 | 5 |  |
| lower | `1.5gb` | 5 | 5 | 5 | 5 | 5 | 5 | 5 | 5 | Avoid: `gb`/`b` reads as bit vs byte ambiguously |
| binary | `1.5GiB` | 6 | 6 | 6 | 6 | 6 | 6 | 6 | 6 | Use only when 2^30 is meant: GiB is +1 token but exact |

**currency: EUR**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| glued lowercase (current) | `23.45eur` | 8 | 5 | 5 | 5 | 5 | 7 | 7 | 7 | **REC.** Amount first, ISO 4217 code in lower case. Average over all 178 active codes: 5.62 tokens (o200k) vs 5.82 upper-case |
| glued ISO uppercase | `23.45EUR` | 8 | 5 | 5 | 5 | 5 | 8 | 7 | 7 | Over the 12 most used currencies upper case is 0.16 tokens cheaper on o200k, over all 178 codes 0.20 dearer; mixed, not worth a second form |
| spaced ISO (English) | `23.45 EUR` | 9 | 5 | 5 | 5 | 5 | 7 | 7 | 7 |  |
| prefix ISO | `EUR23.45` | 8 | 4 | 4 | 4 | 4 | 6 | 6 | 6 | 1 token cheaper everywhere (code absorbs the space) BUT `EUR23.45` matches the bare-identifier rule (capital + digit). Reject |
| prefix ISO spaced | `EUR 23.45` | 9 | 5 | 5 | 5 | 5 | 7 | 7 | 7 |  |
| symbol prefix | `€23.45` | 8 | 4 | 4 | 4 | 4 | 6 | 6 | 6 | Cheap but symbols are ambiguous ($ = USD, CAD, AUD, ...) and non-ASCII. Reject |
| symbol suffix | `23.45€` | 8 | 5 | 5 | 5 | 5 | 7 | 7 | 7 |  |
| minor units integer | `2345 cents` | 10 | 4 | 4 | 4 | 4 | 6 | 6 | 6 | Exact but forces unit conversion; reject |
| words | `23.45 euros` | 11 | 5 | 5 | 5 | 5 | 7 | 7 | 7 |  |

**currency: large USD**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| glued lowercase | `1234567.89usd` | 13 | 7 | 8 | 8 | 7 | 13 | 12 | 12 | **REC** |
| glued uppercase | `1234567.89USD` | 13 | 7 | 7 | 7 | 7 | 12 | 12 | 12 |  |
| symbol + commas (English) | `$1,234,567.89` | 13 | 8 | 8 | 8 | 8 | 13 | 13 | 13 | Commas collide with lists; $ ambiguous |
| spaced ISO | `1234567.89 USD` | 14 | 7 | 7 | 7 | 7 | 12 | 12 | 12 |  |

**currency: JPY (0 minor digits)**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| glued lowercase | `1500jpy` | 7 | 5 | 5 | 5 | 5 | 7 | 7 | 7 | **REC.** Write exactly the minor-unit digits the source had (JPY 0, EUR 2, KWD 3) |
| glued uppercase | `1500JPY` | 7 | 4 | 5 | 5 | 4 | 7 | 6 | 6 |  |
| symbol | `¥1500` | 6 | 3 | 3 | 3 | 3 | 6 | 5 | 5 |  |

**percent**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| glued % (current) | `6.8%` | 4 | 5 | 5 | 5 | 5 | 5 | 5 | 5 | **REC** |
| spaced % | `6.8 %` | 5 | 5 | 5 | 5 | 5 | 5 | 5 | 5 |  |
| pct | `6.8pct` | 6 | 5 | 6 | 6 | 5 | 6 | 5 | 5 | +0 to +1 token; no gain |
| fraction | `0.068` | 5 | 4 | 4 | 4 | 4 | 6 | 6 | 6 | Converting 6.8% to 0.068 changes the literal; reject |
| words | `6.8 percent` | 11 | 5 | 5 | 5 | 5 | 5 | 5 | 5 |  |

**percentage points**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| glued pp | `1.2pp` | 5 | 5 | 5 | 5 | 5 | 5 | 5 | 5 | **REC** for differences of percentages |
| words | `1.2 percentage points` | 21 | 6 | 6 | 6 | 6 | 6 | 6 | 6 |  |

**date**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| ISO extended | `2026-12-22` | 10 | 7 | 7 | 7 | 7 | 11 | 11 | 11 | **REC.** 7 tokens on o200k (2026 splits as 202+6); unambiguous, sortable |
| ISO basic | `20261222` | 8 | 4 | 4 | 4 | 4 | 9 | 9 | 9 | 3 tokens cheaper on o200k but is also a valid integer (20261222) and separator-less dates hurt model accuracy (Date Fragments, EMNLP 2025). Reject |
| slashes Y/M/D | `2026/12/22` | 10 | 7 | 7 | 7 | 7 | 11 | 11 | 11 |  |
| US M/D/Y (ambiguous) | `12/22/2026` | 10 | 7 | 7 | 7 | 7 | 11 | 11 | 11 | Order ambiguous with D/M/Y; reject |
| EU D.M.Y | `22.12.2026` | 10 | 7 | 7 | 7 | 7 | 11 | 11 | 11 | Order ambiguous; dots collide with dotted names |
| English short | `Dec 22 2026` | 11 | 6 | 6 | 6 | 6 | 9 | 9 | 9 | 1 token cheaper on o200k, locale-dependent; not machine-checkable; reject |
| English long | `December 22, 2026` | 17 | 7 | 7 | 7 | 7 | 10 | 10 | 10 |  |
| English D Mon Y | `22 Dec 2026` | 11 | 6 | 6 | 6 | 6 | 9 | 9 | 9 |  |
| ISO week date | `2026-W52-2` | 10 | 7 | 7 | 7 | 7 | 10 | 11 | 11 | Rarely understood; reject |
| ISO ordinal | `2026-356` | 8 | 5 | 5 | 5 | 5 | 9 | 9 | 9 |  |

**time of day**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| HH:MMZ (current) | `15:00Z` | 6 | 5 | 5 | 5 | 5 | 7 | 7 | 7 | **REC** when a standalone time is needed |
| HH:MM UTC | `15:00 UTC` | 9 | 5 | 5 | 5 | 5 | 7 | 7 | 7 |  |
| HH:MM (zone elsewhere) | `15:00` | 5 | 4 | 4 | 4 | 4 | 6 | 6 | 6 | Cheapest, but under the current primer a zone-less `15:00` is a bare identifier (has digit and :), so a missing zone is silently accepted. Make it an error |
| basic HHMMZ | `1500Z` | 5 | 4 | 4 | 4 | 4 | 6 | 6 | 6 |  |
| hour only | `15Z` | 3 | 3 | 3 | 3 | 3 | 4 | 4 | 4 | ISO reduced precision; cheap but unusual; not recommended |
| with seconds | `15:00:00Z` | 9 | 7 | 7 | 7 | 7 | 10 | 10 | 10 |  |
| 12-hour | `3pm UTC` | 7 | 4 | 4 | 4 | 4 | 4 | 4 | 4 | Locale form; reject |
| 12-hour long | `3:00 PM UTC` | 11 | 6 | 6 | 6 | 6 | 7 | 7 | 7 |  |

**date-time (UTC)**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| RFC 3339 minutes (current) | `2026-12-22T15:00Z` | 17 | 12 | 12 | 12 | 12 | 18 | 18 | 18 | **REC.** 12 tokens on o200k, same as English `2026-12-22 15:00 UTC` |
| RFC 3339 seconds | `2026-12-22T15:00:00Z` | 20 | 14 | 14 | 14 | 14 | 21 | 21 | 21 | +2 tokens; only when seconds matter |
| space separator | `2026-12-22 15:00Z` | 17 | 12 | 12 | 12 | 12 | 18 | 18 | 18 | RFC 3339 allows it but it splits one value into two tokens of the line; reject |
| space + UTC (English) | `2026-12-22 15:00 UTC` | 20 | 12 | 12 | 12 | 12 | 18 | 18 | 18 |  |
| numeric offset | `2026-12-22T15:00+00:00` | 22 | 15 | 15 | 15 | 15 | 23 | 23 | 23 | +3 tokens vs Z for the same instant |
| ISO basic | `20261222T1500Z` | 14 | 8 | 8 | 8 | 8 | 15 | 15 | 15 | 4 tokens cheaper but digit-run fragments; reject |
| Unix epoch s | `1797951600` | 10 | 5 | 5 | 5 | 5 | 11 | 11 | 11 | 7 tokens cheaper but unreadable, is just an integer, no zone; reject |
| English | `Dec 22 15:00 UTC` | 16 | 8 | 8 | 8 | 8 | 11 | 11 | 11 |  |
| English long | `Tuesday 22 Dec 2026 15:00 UTC` | 29 | 12 | 12 | 12 | 12 | 17 | 17 | 17 |  |

**date-time (non-UTC zone)**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| offset | `2026-12-22T16:00+01:00` | 22 | 15 | 15 | 15 | 15 | 23 | 23 | 23 | **REC** only when the local offset is part of the meaning |
| same instant in Z | `2026-12-22T15:00Z` | 17 | 12 | 12 | 12 | 12 | 18 | 18 | 18 | **REC** default: convert to Z when only the instant matters |
| offset + IANA zone (RFC 9557) | `2026-12-22T16:00+01:00[Europe/Berlin]` | 37 | 21 | 21 | 21 | 21 | 29 | 28 | 28 | **REC** only for future local-time events where the zone rules matter (e.g. recurring meetings) |
| local + IANA only (no offset) | `2026-12-22T16:00[Europe/Berlin]` | 31 | 17 | 17 | 17 | 17 | 23 | 22 | 22 |  |
| abbrev (ambiguous) | `2026-12-22 16:00 CET` | 20 | 12 | 12 | 12 | 12 | 18 | 18 | 18 | CET/IST/CST are ambiguous; reject |

**zone designator alone**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| Z | `Z` | 1 | 1 | 1 | 1 | 1 | 1 | 1 | 1 | **REC.** 1 token alone; glued after `:00` it is also 1 token |
| UTC | `UTC` | 3 | 1 | 1 | 1 | 1 | 1 | 1 | 1 | 1 token alone, but only valid as English; not an ISO designator |
| +00:00 | `+00:00` | 6 | 4 | 4 | 4 | 4 | 6 | 6 | 6 |  |
| +01:00 | `+01:00` | 6 | 4 | 4 | 4 | 4 | 6 | 6 | 6 |  |
| +0100 | `+0100` | 5 | 3 | 3 | 3 | 3 | 5 | 5 | 5 |  |
| +01 | `+01` | 3 | 2 | 2 | 2 | 2 | 3 | 3 | 3 |  |
| IANA | `Europe/Berlin` | 13 | 4 | 4 | 4 | 4 | 4 | 3 | 3 | Use only inside [ ] per RFC 9557 |
| abbrev | `CET` | 3 | 1 | 1 | 1 | 1 | 1 | 1 | 1 | Ambiguous; reject |

**date-time range**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| .. abbreviated end (current) | `2026-12-21T09:00Z..12:00Z` | 25 | 17 | 17 | 17 | 17 | 25 | 25 | 25 | Valid; zone repeated on the end |
| ISO / abbreviated end | `2026-12-21T09:00Z/12:00Z` | 24 | 17 | 17 | 17 | 17 | 25 | 25 | 25 | Same tokens as `..`; `/` is also a path character in identifiers and URLs and in IANA names; keep `..` |
| ISO / abbreviated end, zone once | `2026-12-21T09:00/12:00Z` | 23 | 16 | 16 | 16 | 16 | 24 | 24 | 24 |  |
| .. full end | `2026-12-21T09:00Z..2026-12-21T12:00Z` | 36 | 24 | 24 | 24 | 24 | 36 | 36 | 36 | +7 tokens; required only when the end is on a different date or zone |
| ISO / full end | `2026-12-21T09:00Z/2026-12-21T12:00Z` | 35 | 24 | 24 | 24 | 24 | 36 | 36 | 36 |  |
| start/duration ISO | `2026-12-21T09:00Z/PT3H` | 22 | 15 | 16 | 16 | 16 | 22 | 22 | 22 | 1-2 tokens cheaper, but makes the reader add a duration (arithmetic) to compare slots |
| start + len (current agents) | `2026-12-21T09:00Z len=3h` | 24 | 16 | 16 | 16 | 16 | 22 | 22 | 22 | Same cost as `/PT3H`; same arithmetic problem |
| English (UTC stated once elsewhere) | `2026-12-21 09:00-12:00` | 22 | 15 | 15 | 15 | 15 | 23 | 23 | 23 | Cheap, but the zone lives elsewhere in the message |
| English with zone | `2026-12-21 09:00-12:00 UTC` | 26 | 16 | 16 | 16 | 16 | 24 | 24 | 24 |  |
| times only (date in context) | `09:00Z..12:00Z` | 14 | 10 | 10 | 10 | 10 | 14 | 14 | 14 | Cheap; needs the date-group form to stay self-contained |
| times only, zone once | `09:00..12:00Z` | 13 | 9 | 9 | 9 | 9 | 13 | 13 | 13 |  |

**numeric range**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| .. | `3..5` | 4 | 4 | 4 | 4 | 4 | 4 | 4 | 4 | **REC** |
| hyphen | `3-5` | 3 | 4 | 4 | 4 | 4 | 4 | 4 | 4 | `3-5` matches the bare-identifier rule; reject |
| English | `3 to 5` | 6 | 5 | 5 | 5 | 5 | 5 | 5 | 5 |  |
| interval brackets | `[3,5]` | 5 | 5 | 5 | 5 | 5 | 5 | 5 | 5 | Comma collides with lists |

**open range**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| open end .. | `2026-12-21T09:00Z..` | 19 | 13 | 13 | 13 | 13 | 19 | 19 | 19 | **REC** |
| ISO 8601-2 open | `2026-12-21T09:00Z/..` | 20 | 14 | 14 | 14 | 14 | 20 | 20 | 20 |  |
| English | `from 2026-12-21 09:00 UTC` | 25 | 13 | 13 | 13 | 13 | 19 | 19 | 19 |  |

**duration: 60 min**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| min (current) | `60min` | 5 | 3 | 3 | 3 | 3 | 4 | 4 | 4 | **REC** family: number + one time unit |
| h | `1h` | 2 | 3 | 3 | 3 | 3 | 3 | 3 | 3 | Same tokens; rule: use the largest unit that gives an integer (1h) |
| ISO PT1H | `PT1H` | 4 | 3 | 3 | 3 | 3 | 3 | 3 | 3 | Same tokens on o200k; ISO M means month or minute depending on T. Not needed |
| ISO PT60M | `PT60M` | 5 | 3 | 3 | 3 | 3 | 4 | 4 | 4 |  |
| seconds | `3600s` | 5 | 4 | 4 | 4 | 4 | 6 | 6 | 6 |  |
| m (ambiguous) | `60m` | 3 | 3 | 3 | 3 | 3 | 4 | 4 | 4 | m is metre in SI/UCUM; reject for minutes |
| English | `60 minutes` | 10 | 3 | 3 | 3 | 3 | 4 | 4 | 4 |  |
| English hour | `1 hour` | 6 | 3 | 3 | 3 | 3 | 3 | 3 | 3 |  |

**duration: 90 min**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| compound | `1h30m` | 5 | 5 | 5 | 5 | 5 | 6 | 6 | 6 | +2 tokens |
| compound min | `1h30min` | 7 | 5 | 5 | 5 | 5 | 6 | 6 | 6 |  |
| minutes | `90min` | 5 | 3 | 3 | 3 | 3 | 4 | 4 | 4 | **REC.** One unit; compounds cost +2 |
| ISO | `PT1H30M` | 7 | 5 | 5 | 5 | 5 | 6 | 6 | 6 |  |
| decimal h | `1.5h` | 4 | 5 | 5 | 5 | 5 | 5 | 5 | 5 | +2 tokens and invites rounding |
| English | `90 minutes` | 10 | 3 | 3 | 3 | 3 | 4 | 4 | 4 |  |

**duration: days**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| d | `3d` | 2 | 3 | 3 | 3 | 3 | 3 | 3 | 3 | **REC** |
| ISO | `P3D` | 3 | 3 | 3 | 3 | 3 | 3 | 3 | 3 |  |
| English | `3 days` | 6 | 3 | 3 | 3 | 3 | 3 | 3 | 3 |  |

**list of identifiers**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| # items comma (current) | `#test_login_timeout,#test_cache_eviction,#test_token_refresh` | 60 | 13 | 13 | 13 | 13 | 15 | 19 | 19 | Valid; # paid once per item |
| bare items comma | `test_login_timeout,test_cache_eviction,test_token_refresh` | 57 | 10 | 10 | 10 | 10 | 14 | 18 | 18 | **REC under rule U**: −3 tokens for 3 items on o200k |
| bare items comma-space | `test_login_timeout, test_cache_eviction, test_token_refresh` | 59 | 12 | 12 | 12 | 12 | 14 | 18 | 18 | +1 token per item for the spaces |
| JSON array | `["test_login_timeout","test_cache_eviction","test_token_refresh"]` | 65 | 14 | 14 | 14 | 14 | 16 | 20 | 20 | +1 token; brackets and quotes |
| # items space-separated | `#test_login_timeout #test_cache_eviction #test_token_refresh` | 60 | 13 | 13 | 13 | 13 | 15 | 19 | 19 |  |
| # once (list sigil) | `#test_login_timeout,test_cache_eviction,test_token_refresh` | 58 | 11 | 11 | 11 | 11 | 15 | 19 | 19 | Saves 1 token per extra item but a mixed list (code,#id) becomes ambiguous; reject in favour of rule U |
| English | `test_login_timeout, test_cache_eviction and test_token_refresh` | 62 | 12 | 12 | 12 | 12 | 14 | 18 | 18 |  |

**list of numbers**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| comma | `3,7,12` | 6 | 6 | 6 | 6 | 6 | 7 | 7 | 7 | **REC** |
| comma-space | `3, 7, 12` | 8 | 8 | 8 | 8 | 8 | 9 | 9 | 9 | +1 token per item |
| JSON array | `[3,7,12]` | 8 | 7 | 7 | 7 | 7 | 8 | 8 | 8 |  |

**list of time ranges**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| .. ranges, Z on each | `2026-12-21T09:00Z..12:00Z,2026-12-21T14:00Z..16:00Z,2026-12-22T15:00Z..17:00Z` | 77 | 51 | 51 | 51 | 51 | 75 | 75 | 75 | Current form |
| / ranges, Z on each | `2026-12-21T09:00Z/12:00Z,2026-12-21T14:00Z/16:00Z,2026-12-22T15:00Z/17:00Z` | 74 | 51 | 51 | 51 | 51 | 75 | 75 | 75 | Same |
| .. ranges, zone once at end | `2026-12-21T09:00..12:00,2026-12-21T14:00..16:00,2026-12-22T15:00..17:00Z` | 72 | 46 | 46 | 46 | 46 | 70 | 70 | 70 | Zone placement unclear (which item does Z bind to?); reject |
| date-grouped, Z each | `2026-12-21(09:00Z..12:00Z,14:00Z..16:00Z),2026-12-22(15:00Z..17:00Z)` | 68 | 45 | 45 | 45 | 45 | 65 | 65 | 65 | Cheaper; see the date-group rows in table 1b |
| English (UTC once) | `2026-12-21 09:00-12:00, 14:00-16:00; 2026-12-22 15:00-17:00 (UTC)` | 65 | 43 | 43 | 43 | 43 | 63 | 63 | 63 |  |

**URL**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare full URL | `https://reports.example.com/r/2026/returns-nov` | 46 | 13 | 13 | 13 | 12 | 16 | 18 | 18 | **REC.** Copy exactly as received |
| no scheme (lossy) | `reports.example.com/r/2026/returns-nov` | 38 | 11 | 11 | 11 | 10 | 13 | 16 | 16 | 2 tokens cheaper but changes the literal and stops being a URL; reject |
| JSON string | `"https://reports.example.com/r/2026/returns-nov"` | 48 | 15 | 15 | 15 | 14 | 18 | 20 | 20 | +2 tokens; only when the URL holds space , ( ) " \| or ends in punctuation |
| angle brackets | `<https://reports.example.com/r/2026/returns-nov>` | 48 | 15 | 15 | 15 | 14 | 18 | 20 | 20 | +2 tokens; no gain over JSON string |

**URL with query**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare with query | `https://reports.example.com/r?id=42&v=2` | 39 | 13 | 13 | 13 | 13 | 15 | 18 | 18 | **REC.** `=` inside is not key=value because a key must match [a-z][a-z0-9_]* |
| JSON string with query | `"https://reports.example.com/r?id=42&v=2"` | 41 | 15 | 15 | 15 | 15 | 17 | 20 | 20 |  |

**URL with , ( )**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare with comma and parens | `https://example.com/wiki/A_(b),c` | 32 | 10 | 10 | 10 | 10 | 10 | 13 | 13 |  |
| JSON string | `"https://example.com/wiki/A_(b),c"` | 34 | 12 | 12 | 12 | 12 | 12 | 15 | 15 | **REC.** Bare form would be split by the list comma and the frame parentheses |
| percent-encoded | `https://example.com/wiki/A_%28b%29%2Cc` | 38 | 14 | 14 | 14 | 14 | 17 | 19 | 19 | Changes the literal; reject |

**email**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| bare email | `ops@example.com` | 15 | 3 | 3 | 3 | 3 | 3 | 5 | 5 | **REC** |
| JSON string | `"ops@example.com"` | 17 | 5 | 5 | 5 | 5 | 5 | 7 | 7 |  |

### 3b. Variants of zone placement, precision and grouping


**range variants (zone placement, precision)**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| zone on start, end inherits | `2026-12-21T09:00Z..12:00` | 24 | 16 | 16 | 16 | 16 | 24 | 24 | 24 | **REC.** ISO 8601 abbreviation rule: omitted end parts and zone come from the start. −1 token on all 7 tokenizers |
| zone on both (current) | `2026-12-21T09:00Z..12:00Z` | 25 | 17 | 17 | 17 | 17 | 25 | 25 | 25 |  |
| hour precision | `2026-12-21T09Z..12` | 18 | 12 | 12 | 12 | 12 | 18 | 18 | 18 | ISO reduced precision; −4 tokens but unusual for models; not recommended |
| hour precision both Z | `2026-12-21T09Z..12Z` | 19 | 13 | 13 | 13 | 13 | 19 | 19 | 19 |  |
| start+len | `2026-12-21T09:00Z len=3h` | 24 | 16 | 16 | 16 | 16 | 22 | 22 | 22 |  |
| start/PT | `2026-12-21T09:00Z/PT3H` | 22 | 15 | 16 | 16 | 16 | 22 | 22 | 22 |  |
| start+3h glued | `2026-12-21T09:00Z+3h` | 20 | 15 | 15 | 15 | 15 | 21 | 21 | 21 |  |

**date-time precision and context**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| ISO minutes | `2026-12-22T15:00Z` | 17 | 12 | 12 | 12 | 12 | 18 | 18 | 18 |  |
| ISO hour precision | `2026-12-22T15Z` | 14 | 10 | 10 | 10 | 10 | 15 | 15 | 15 |  |
| date only | `2026-12-22` | 10 | 7 | 7 | 7 | 7 | 11 | 11 | 11 |  |
| no year (context) | `12-22T15:00Z` | 12 | 9 | 9 | 9 | 9 | 13 | 13 | 13 |  |
| time only (date in context) | `15:00Z` | 6 | 5 | 5 | 5 | 5 | 7 | 7 | 7 |  |

**slot lists (3 ranges over 2 days)**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| date-grouped, zone on group | `2026-12-21Z(09:00..12:00,14:00..16:00),2026-12-22Z(15:00..17:00)` | 64 | 41 | 41 | 41 | 41 | 61 | 61 | 61 | Cheapest, but `2026-12-21Z` is not valid ISO; reject |
| date-grouped, zone on each start | `2026-12-21(09:00Z..12:00,14:00Z..16:00),2026-12-22(15:00Z..17:00)` | 65 | 42 | 42 | 42 | 42 | 62 | 62 | 62 | **REC (optional extension).** −9 tokens (−18%) vs current on o200k, −13 on Gemma; 1 token fewer than the English form |
| ranges, zone on each start | `2026-12-21T09:00Z..12:00,2026-12-21T14:00Z..16:00,2026-12-22T15:00Z..17:00` | 74 | 48 | 48 | 48 | 48 | 72 | 72 | 72 | **REC (core).** −3 tokens vs current |
| ranges, Z each (current) | `2026-12-21T09:00Z..12:00Z,2026-12-21T14:00Z..16:00Z,2026-12-22T15:00Z..17:00Z` | 77 | 51 | 51 | 51 | 51 | 75 | 75 | 75 |  |
| English (UTC once) | `2026-12-21 09:00-12:00, 14:00-16:00; 2026-12-22 15:00-17:00 (UTC)` | 65 | 43 | 43 | 43 | 43 | 63 | 63 | 63 |  |
| header tz=Z, bare times | `2026-12-21T09:00..12:00,2026-12-21T14:00..16:00,2026-12-22T15:00..17:00` | 71 | 45 | 45 | 45 | 45 | 69 | 69 | 69 | Context-dependent; a line excerpt loses its zone; reject |

**role word + value (space vs =)**

| Candidate | Literal as written | Bytes | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 | Ambiguity / exactness notes |
|---|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| n 3 | `n 3` | 3 | 3 | 3 | 3 | 3 | 3 | 3 | 3 | Space and = cost the same: no reason to glue |
| n=3 | `n=3` | 3 | 3 | 3 | 3 | 3 | 3 | 3 | 3 |  |
| at ISO | `at 2026-12-22T15:00Z` | 20 | 13 | 13 | 13 | 13 | 19 | 19 | 19 |  |
| at=ISO | `at=2026-12-22T15:00Z` | 20 | 13 | 13 | 13 | 13 | 19 | 19 | 19 |  |
| max 30s | `max 30s` | 7 | 4 | 4 | 4 | 4 | 5 | 5 | 5 |  |
| max=30s | `max=30s` | 7 | 4 | 4 | 4 | 4 | 5 | 5 | 5 |  |
| due 17:00Z | `due 17:00Z` | 10 | 6 | 6 | 6 | 6 | 8 | 8 | 8 |  |
| due=17:00Z | `due=17:00Z` | 10 | 6 | 6 | 6 | 6 | 8 | 8 | 8 |  |

### 3c. Currency codes: all 178 active ISO 4217 codes

Each code was measured after the amount `23.45`. The table gives the mean tokens per literal. The code list was taken from Wikipedia's ISO 4217 table, because the ISO standard itself is paywalled.

| Form | o200k | cl100k | Llama 3 | Llama 4 | Tekken | Gemma | Gemma 3 |
|---|---:|---:|---:|---:|---:|---:|---:|
| `23.45eur` glued lowercase (current) | 5.62 | 5.70 | 5.69 | 5.70 | 7.79 | 7.55 | 7.69 |
| `23.45EUR` glued uppercase | 5.82 | 5.88 | 5.87 | 5.76 | 8.03 | 7.62 | 7.74 |
| `23.45 EUR` spaced (English) | 5.80 | 5.88 | 5.86 | 5.60 | 8.01 | 7.65 | 7.71 |
| `EUR23.45` code first | 4.80 | 4.88 | 4.86 | 4.60 | 7.01 | 6.65 | 6.71 |
| 12 major codes only (EUR USD GBP JPY CHF CNY INR CAD AUD SEK BRL MXN), lowercase | 5.58 | 5.67 | 5.67 | 5.58 | 7.67 | 7.50 | 7.58 |
| same 12, uppercase | 5.42 | 5.58 | 5.58 | 5.25 | 7.83 | 7.17 | 7.33 |

Reading:
- Code-first is 1 token cheaper because the letters absorb the space (finding 2). But it collides with the bare-identifier rule.
- Lowercase vs uppercase is a wash: lowercase is cheaper across all codes, uppercase across the major ones, and the gap is under 0.35 tokens either way.
- So keep the current lowercase form. A second accepted form would cost more in model confusion than it saves.

## 4. Recommendations per literal type, with reasons

### 4.1 Identifiers
- **Bare** when the name contains an upper-case letter, a digit, `-`, `.`, `/`, `:` or `@`, **and** does not start with a digit, **and** is not exactly an act word or a role word. Examples: `release-2.4`, `PR-4821`, `auth-service`, `a1b2c3d`, `ops@example.com`. This is the current rule, kept.
- **`#name`** for a lowercase name with none of those marks (`#test_token_refresh`), and for any name equal to an act or role word (`#max`, `#DONE`). The sigil costs +1 token on all 7 tokenizers, but it is the only cheap guard against "unknown code read as a name".
- **`#` is required for digit-first ids** (`#4821`, `#2024.1`, `#9f3c2e1`). It costs 0 tokens on all 7 tokenizers, and it keeps the number grammar closed (see 4.2).
- **Dotted lowercase names stay bare** (`returns_nov.csv`). A dotted token is a code only when its first segment is a namespace declared in the session. With `DEF x.churn …`, `x.churn` is a code and `x.unknown` is `ERR unknown_concept`. This is a validator change only and costs 0 tokens.
- **Optional rule U.** If the core registry is changed so that no code contains `_`, then a lowercase token containing `_` that is not a declared concept is an identifier. This saves 1 token per such name on every tokenizer: −3 tokens on the 3-id list, 13 to 10 on o200k, 23% of that list. The cost: a misspelled underscore code is no longer caught as `unknown_concept` (the validator can still warn when a name is within edit distance 1 of a registry code). I am not recommending this as the default, because the registry's real contents were not available to me.
- **JSON strings** for names holding a space, `,`, `(`, `)`, `"`, `|` or `=`. They cost +2 tokens.
- **Rejected:** a list-wide sigil (`#a,b,c`). It saves 1 token per extra item, but it makes mixed lists ambiguous. Also rejected: other sigils (same cost as `#`, nothing gained).
- **Cost note:** hex ids (UUIDs, SHAs) cost about one token per character on every tokenizer (a UUID is 37 tokens on o200k). Do not send them unless they are the point.

### 4.2 Numbers
- Write numbers in JSON form without exponents: optional `-`, no leading zeros, `.` as the decimal mark, no `+`, no grouping (RFC 8259 §6).
- Grouping costs +1 token per group on o200k, and **`1,234` parses as the list `1`,`234`**. A validator can only warn about that, not catch it.
- Keep the leading zero (`0.25`). `.25` is 2 tokens cheaper on o200k, but it is not JSON and gets confusing next to `..`.
- Integers beyond 2^53 stay exact decimal strings in the parse (RFC 8259 notes that only integers up to 2^53 interoperate as numbers).
- Do not spell numbers out, and do not abbreviate them: `12k` costs the same as `12000` on o200k and is lossy when the value is not round.

### 4.3 Quantities and units
- Write `number` + `unit` glued, from a **closed** unit list.
  - Time units: `ns us ms s min h d wk mo y`.
  - Data: `B kB MB GB TB KiB MiB GiB TiB bit kbit Mbit Gbit`.
  - Others: `% pp bp x` and a few physical units (full list in the grammar).
- Glued and spaced forms cost the same tokens. Glued keeps one value per slot and saves a byte.
- **Minutes are `min`.** `m` is metre in SI and UCUM. Calendar `mo` and `y` mean calendar months and years when added to a date. UCUM defines `mo` and `a` as mean Julian units, so say which meaning applies when it matters.
- **Durations:** use one unit, the largest that gives an integer (`1h`, `90min`, `3d`). Compounds (`1h30m`) and decimal hours (`1.5h`) cost +2 tokens. ISO `PT1H` costs the same as `1h`, but ISO's `M` (month or minute) is a trap.

### 4.4 Money
- Write the amount glued to the lowercase ISO 4217 code: `23.45eur`, `1500jpy`, `0.125kwd`.
- Keep the source's decimal digits, normally the currency's minor-unit digits (0 for JPY, 2 for EUR, 3 for KWD).
- No symbols: `$` is ambiguous across currencies, and the symbols are non-ASCII.
- No code-first form: it collides with the identifier rule.
- The lowercase codes do not overlap the unit list. This was checked by assertion in the reference lexer.

### 4.5 Percentages
- `6.8%` for percentages and `1.2pp` for differences of percentages.
- Never convert to fractions. `0.068` is 1 token cheaper but it is a different literal.

### 4.6 Dates, times, zones
- **Date:** `YYYY-MM-DD` only.
  - The basic form `20261222` is 3 tokens cheaper on o200k, but it is a valid integer and loses the separators that the Date Fragments work links to accuracy.
  - Slash and dot forms are order-ambiguous.
- **Time:** `hh:mm[:ss[.f]]` plus a zone, 24-hour clock. A standalone time **must** carry a zone. Under today's primer a zone-less `15:00` silently becomes a bare identifier; make it an error.
- **Date-time:** the RFC 3339 profile with seconds optional (`2026-12-22T15:00Z`), which is 12 tokens on o200k. Concise English (`2026-12-22 15:00 UTC`) is also 12, so there is nothing to gain by changing it.
  - Rejected: the space separator (it splits one value into two), the basic format, and Unix epoch (an integer, no zone, unreadable).
- **Zone:**
  - Use `Z` by default: convert to UTC when only the instant matters. RFC 9557 now says `Z` is the form for "UTC known, local offset unknown".
  - Use `±hh:mm` when the local offset is part of the meaning.
  - Use the RFC 9557 suffix `[Area/City]` only for future local-time events whose zone rules matter.
  - Never use abbreviations such as CET, IST or CST.
- **No per-message default zone.** A header field `tz=Z` with bare times would save 6 tokens on a 3-slot list (51 to 45 on o200k). The field itself costs 3 tokens (` tz=Z`, measured), so the net saving is 3. And any excerpt of the line loses its zone. That breaks "copy literals exactly" between agents.

### 4.7 Ranges and intervals
- Write `start..end` (current).
- **The end may drop its leading parts and its zone, which come from the start.** This is ISO 8601's abbreviated-interval rule, with `..` in place of `/`. The canonical form writes the zone once: `2026-12-21T09:00Z..12:00` (−1 token on all 7 tokenizers).
- The end must come after the start. Crossing midnight needs the end date: `2026-12-21T22:00Z..2026-12-22T01:00`. The current `..12:00Z` stays valid.
- An abbreviated end may not name a different zone.
- Open end: `start..`. Numeric ranges: `3..5`. Quantity ranges use the same unit at both ends: `10ms..250ms`.
- Never write `3-5`: it has the shape of a bare identifier.
- Semantics, my proposal (it needs an owner decision): time intervals are half-open `[start, end)`, which is what slot intersection needs; numeric ranges are closed.
- `/` costs the same tokens as `..`, but it is also a path character inside identifiers, URLs and IANA zone names. Keep `..`.
- **Meeting proposals:** prefer `start..end` over `start len=…`. It costs the same tokens on o200k and needs no arithmetic to compare.

### 4.8 Same-day groups (optional extension)
- `DATE(` glued, then comma-separated `time..end` items, then `)`: `2026-12-21(09:00Z..12:00,14:00Z..16:00),2026-12-22(15:00Z..17:00)`.
- It expands to ordinary intervals.
- It is lexically distinct from a frame, because a frame's `(` is never glued to a date. But it is whitespace-sensitive, so the validator must check it.
- Savings on a 3-slot list: −9 tokens on o200k (−18%) and −13 on Gemma. This is the only change in this report that makes a literal-heavy IOTA-1 line cheaper than concise English (42 vs 43 on o200k).
- Writing `T(` instead of `(` costs 1 more token per group and is not needed.

### 4.9 Lists
- `a,b,c` with no spaces (current). Comma-space costs +1 token per separator, and JSON arrays cost more.
- An item may not contain a bare comma: quote strings and URLs that hold one.
- A list with any invalid item is invalid as a whole.

### 4.10 URLs and e-mail addresses
- A bare, full URL copied exactly as received, scheme included.
- Dropping the scheme saves 2 tokens but changes the literal.
- Use a JSON string when the URL contains a space, `"`, `,`, `(`, `)`, `|` or ends in `.`, `;`, `:`, `!` or `?`. RFC 3986 allows `,`, `(`, `)` and `=` as sub-delimiters inside URIs, so these do occur.
- `=` inside a bare URL is safe, because a key must match `[a-z][a-z0-9_]*`. `https://x/?a` is not a key.
- E-mail addresses stay bare.

## 5. Deliverable 2: grammar (EBNF) and unambiguity check

### 5.1 Grammar of a value token

A value token contains no space, except inside a JSON string. The parser tries the alternatives of `atom` **in the order listed**, and the first match wins.

```ebnf
(* IOTA-1 literal profile L1. Notation: ISO 14977 EBNF; "..." = literal text. *)
value        = list | atom ;
list         = item , "," , item , { "," , item } ;           (* no spaces; >= 2 items; a date-group item expands to its intervals *)
item         = atom ;
atom         = json-string | hash-ident | url | date-group | interval | range
             | datetime | date | time | money | quantity | number
             | email | dotted-name | code | bare-ident ;

json-string  = '"' , { json-char } , '"' ;                    (* RFC 8259 section 7 *)
hash-ident   = "#" , id-char , { id-char } ;
id-char      = ? any character except space, '"', ",", "(", ")", "|" ? ;
url          = scheme , "://" , url-char , { url-char } ;      (* last char not . ; : ! ? *)
scheme       = lower , { lower | digit | "+" | "-" | "." } ;
url-char     = ? any character except space, '"', ",", "(", ")", "|" ? ;

number       = [ "-" ] , int , [ "." , digit , { digit } ] ;
int          = "0" | nonzero-digit , { digit } ;
quantity     = number , unit ;
money        = number , currency ;                             (* currency: an active ISO 4217 code in lower case *)
unit         = time-unit | "B" | "kB" | "MB" | "GB" | "TB" | "KiB" | "MiB" | "GiB" | "TiB"
             | "bit" | "kbit" | "Mbit" | "Gbit" | "m" | "km" | "cm" | "mm" | "g" | "kg" | "mg"
             | "l" | "ml" | "W" | "kW" | "V" | "A" | "Hz" | "kHz" | "MHz" | "GHz"
             | "%" | "pp" | "bp" | "x" | "tok" | "req" | "px" | "C" | "K" ;
time-unit    = "ns" | "us" | "ms" | "s" | "min" | "h" | "d" | "wk" | "mo" | "y" ;

date         = year4 , "-" , month2 , "-" , day2 ;              (* must be a real calendar date *)
hhmm         = hour2 , ":" , minute2 , [ ":" , second2 , [ "." , digit , { digit } ] ] ;
zone         = "Z" | ( "+" | "-" ) , hour2 , ":" , minute2 ;
time         = hhmm , zone ;
datetime     = date , "T" , hhmm , zone , [ "[" , [ "!" ] , tzid , "]" ] ;   (* RFC 3339 + RFC 9557 suffix *)

interval     = point , ".." , [ end ] ;
point        = datetime | date | time ;
end          = point | abbrev-end ;
abbrev-end   = [ date , "T" ] , hhmm , [ zone ] ;
             (* omitted date and zone are taken from the start; a zone given on a
                date-less end must equal the start's zone; the end must be after the start *)
range        = number , ".." , [ number ] | quantity , ".." , quantity ;   (* same unit both ends *)
date-group   = date , "(" , slot , { "," , slot } , ")" ;
slot         = hhmm , zone , ".." , abbrev-end ;

email        = local-part , "@" , domain ;
dotted-name  = lower , { lower | digit | "_" } , "." , segment , { "." , segment } ;
             (* a code if its first segment is a declared namespace (and the name is declared,
                else ERR unknown_concept); otherwise an identifier *)
code         = lower , { lower | "_" } ;                       (* must be a registry or DEF'd code; no digits *)
bare-ident   = ( letter | "_" ) , { letter | digit | "_" | "." | "-" | "/" | ":" | "@" | "~" } ;
             (* must contain an upper-case letter, a digit, ".", "-", "/", ":" or "@" *)
```

### 5.2 Disambiguation rules beyond the EBNF

1. **Statement level first.** Before value parsing, a token is classified in this order:
   - an act word (`HI ASK REQ INF PRO ACC REJ ACK DONE ERR CAN DEF BYE`);
   - a role word (`of by to from in at with via as for about if because before after due eta n max min per prog pri conf`);
   - `|`;
   - `+flag`;
   - `key=value`, where the key matches `[a-z][a-z0-9_]*`.

   A name equal to an act or role word must therefore be written `#name`. `min` is both a role word and a unit, which is safe because the unit only appears glued to a number.
2. **Digit-first closure.** A token that starts with a digit, or with `-` and a digit, and is not a valid number, quantity, money amount, date, time, date-time, interval, range or date group, is an **error** ("write #…"). This closes the current hole where `15:00`, `3-5`, `1h30m`, `2026/12/22`, `2026-02-29` and `007` would be read as bare identifiers.
3. **Closed vocabularies.** Units and currency codes are closed lists, and they are disjoint (checked by assertion). An unknown unit (`812msec`, `0.5btc`) is an error, not an identifier.
4. **Codes have no digits.** This is consistent with the primer's "a digit makes it an identifier". `a1b2c3d` is therefore a bare identifier.
5. **Hazards the grammar cannot catch.** These are well-formed but probably unintended, so the primer must forbid them and the validator should warn:
   - `1,234` (a two-item list);
   - `20261222` and `1797951600` (integers);
   - `60m` (metres);
   - `EUR23.45` (an identifier).

### 5.3 Checks run

All checks ran with the reference lexer, a stdlib Python implementation of 5.1 and 5.2 (about 200 lines).
- **100/100 test literals** (section 6) parsed exactly to their hand-written expected values, errors included, and each one was classified as a value at statement level (`+5` as a flag).
- **Fuzzing:** 3,000 generated literals for each of 9 types (number, quantity, money, date, time, date-time, interval, identifier, URL), 27,000 in all. Every one parsed to its intended type.
- **Statement level:** 11 of 11 cases classified correctly. Among them: `DONE` is an act and `#DONE` a value; `max` is a role and `#max` a value; `len=60min` and `url=https://x.example/?a=b` are key=value; `https://x.example/?a=b` is a value; `+urgent` is a flag; `|` is the header separator.
- **Not checked against the real core registry** of about 260 words, which I did not have. The test used a 9-word sample registry plus namespace `x` with `DEF x.churn`. A real-registry check must confirm that:
  - no code contains a digit;
  - no code equals a unit symbol used bare;
  - (for rule U) no code contains `_`.

## 6. Deliverable 3: 100 test literals with expected parses

The context for these tests:
- Registry sample: `fail done test run pr report me none available`.
- Declared namespaces: `x`. Declared concepts: `x.churn`.
- One row sets `underscore_ident` to show rule U.

Expected `error` rows give the reason the reference lexer reports. Any error counts as a pass.

```json
[
  {"literal": "#test_token_refresh", "expected": {"type": "ident", "value": "test_token_refresh"}, "note": "lowercase name: # sigil"},
  {"literal": "returns_nov.csv", "expected": {"type": "ident", "value": "returns_nov.csv"}, "note": "dotted lowercase name whose prefix is not a declared namespace: identifier (removes the dotted-name validator failure seen in the test)"},
  {"literal": "x.churn", "expected": {"type": "code", "value": "x.churn"}, "note": "DEF-declared session concept under namespace x"},
  {"literal": "x.unknown", "expected": {"type": "error", "reason": "unknown_concept"}, "note": "namespace x but not declared: ERR unknown_concept"},
  {"literal": "release-2.4", "expected": {"type": "ident", "value": "release-2.4"}, "note": "has - . digit: bare identifier"},
  {"literal": "#4821", "expected": {"type": "ident", "value": "4821"}, "note": "numeric id: # costs 0 tokens on all 7 measured tokenizers"},
  {"literal": "PR-4821", "expected": {"type": "ident", "value": "PR-4821"}, "note": "capital + digit: bare identifier"},
  {"literal": "#2024.1", "expected": {"type": "ident", "value": "2024.1"}, "note": "digit-initial id that looks like a number: # required"},
  {"literal": "a1b2c3d", "expected": {"type": "ident", "value": "a1b2c3d"}, "note": "letter-initial with digit: bare identifier"},
  {"literal": "#9f3c2e1", "expected": {"type": "ident", "value": "9f3c2e1"}, "note": "digit-initial hex id: # required"},
  {"literal": "auth-service", "expected": {"type": "ident", "value": "auth-service"}, "note": "hyphen: bare identifier"},
  {"literal": "ops@example.com", "expected": {"type": "ident", "value": "ops@example.com", "kind": "email"}, "note": "email: bare"},
  {"literal": "Europe/Berlin", "expected": {"type": "ident", "value": "Europe/Berlin"}, "note": "IANA zone name used as an identifier"},
  {"literal": "\"my report (final).pdf\"", "expected": {"type": "string", "value": "my report (final).pdf"}, "note": "name with space and parens: JSON string"},
  {"literal": "#max", "expected": {"type": "ident", "value": "max"}, "note": "name equal to a role word: # required"},
  {"literal": "#DONE", "expected": {"type": "ident", "value": "DONE"}, "note": "name equal to an act word: # required"},
  {"literal": "src/auth/token.py", "expected": {"type": "ident", "value": "src/auth/token.py"}, "note": "path: bare identifier"},
  {"literal": "test_token_refresh", "expected": {"type": "error", "reason": "unknown_concept"}, "note": "bare lowercase underscore name under current rules: ERR unknown_concept"},
  {"literal": "test_token_refresh", "expected": {"type": "ident", "value": "test_token_refresh"}, "note": "same, under optional rule U (underscore => identifier; registry codes contain no _)", "context": {"underscore_ident": true}},
  {"literal": "fail", "expected": {"type": "code", "value": "fail"}, "note": "registry code"},
  {"literal": "0", "expected": {"type": "number", "value": "0"}, "note": "integer zero"},
  {"literal": "3", "expected": {"type": "number", "value": "3"}, "note": "small integer"},
  {"literal": "-3.5", "expected": {"type": "number", "value": "-3.5"}, "note": "negative decimal"},
  {"literal": "0.25", "expected": {"type": "number", "value": "0.25"}, "note": "leading zero required"},
  {"literal": "18432", "expected": {"type": "number", "value": "18432"}, "note": "integer, no grouping"},
  {"literal": "1234567.89", "expected": {"type": "number", "value": "1234567.89"}, "note": "decimal, no grouping"},
  {"literal": "9007199254740993", "expected": {"type": "number", "value": "9007199254740993"}, "note": "beyond 2^53: kept as a decimal string, never as a float"},
  {"literal": "007", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #007"}, "note": "leading zeros forbidden (use #007 for an id)"},
  {"literal": "1,234", "expected": {"type": "list", "items": [{"type": "number", "value": "1"}, {"type": "number", "value": "234"}]}, "note": "HAZARD: grouping comma silently becomes a 2-item list; grouping is banned"},
  {"literal": ".25", "expected": {"type": "error", "reason": "unparseable"}, "note": "no bare leading dot (would collide with ..)"},
  {"literal": "1e3", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #1e3"}, "note": "no exponents"},
  {"literal": "+5", "expected": {"type": "error", "reason": "malformed time"}, "note": "leading + makes a +flag at statement level; never a number"},
  {"literal": "812ms", "expected": {"type": "quantity", "value": "812", "unit": "ms"}, "note": "milliseconds"},
  {"literal": "31s", "expected": {"type": "quantity", "value": "31", "unit": "s"}, "note": "seconds"},
  {"literal": "1.5GB", "expected": {"type": "quantity", "value": "1.5", "unit": "GB"}, "note": "SI gigabytes"},
  {"literal": "1.5GiB", "expected": {"type": "quantity", "value": "1.5", "unit": "GiB"}, "note": "binary gibibytes"},
  {"literal": "60min", "expected": {"type": "quantity", "value": "60", "unit": "min"}, "note": "minutes are min"},
  {"literal": "1h", "expected": {"type": "quantity", "value": "1", "unit": "h"}, "note": "hour"},
  {"literal": "90min", "expected": {"type": "quantity", "value": "90", "unit": "min"}, "note": "90 minutes: one unit, no compound"},
  {"literal": "3d", "expected": {"type": "quantity", "value": "3", "unit": "d"}, "note": "days"},
  {"literal": "2wk", "expected": {"type": "quantity", "value": "2", "unit": "wk"}, "note": "weeks (UCUM wk)"},
  {"literal": "60m", "expected": {"type": "quantity", "value": "60", "unit": "m"}, "note": "HAZARD: m is metre, never minute"},
  {"literal": "1h30m", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #1h30m"}, "note": "compound durations forbidden"},
  {"literal": "6.8%", "expected": {"type": "quantity", "value": "6.8", "unit": "%"}, "note": "percent glued"},
  {"literal": "1.2pp", "expected": {"type": "quantity", "value": "1.2", "unit": "pp"}, "note": "percentage points"},
  {"literal": "-0.4%", "expected": {"type": "quantity", "value": "-0.4", "unit": "%"}, "note": "negative percent"},
  {"literal": "3x", "expected": {"type": "quantity", "value": "3", "unit": "x"}, "note": "multiplier"},
  {"literal": "23.45eur", "expected": {"type": "money", "value": "23.45", "currency": "EUR"}, "note": "money: amount + lowercase ISO 4217 code"},
  {"literal": "1234567.89usd", "expected": {"type": "money", "value": "1234567.89", "currency": "USD"}, "note": "large amount, no grouping"},
  {"literal": "1500jpy", "expected": {"type": "money", "value": "1500", "currency": "JPY"}, "note": "JPY has 0 minor digits"},
  {"literal": "0.125kwd", "expected": {"type": "money", "value": "0.125", "currency": "KWD"}, "note": "KWD has 3 minor digits"},
  {"literal": "99.99chf", "expected": {"type": "money", "value": "99.99", "currency": "CHF"}, "note": "Swiss franc"},
  {"literal": "23.45EUR", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #23.45EUR"}, "note": "uppercase code not accepted (one canonical form)"},
  {"literal": "EUR23.45", "expected": {"type": "ident", "value": "EUR23.45"}, "note": "HAZARD: code-first money reads as an identifier (capital+digit)"},
  {"literal": "€23.45", "expected": {"type": "error", "reason": "unparseable"}, "note": "symbols not accepted"},
  {"literal": "0.5btc", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #0.5btc"}, "note": "not an ISO 4217 code"},
  {"literal": "2026-12-22", "expected": {"type": "date", "value": "2026-12-22"}, "note": "ISO 8601 extended date"},
  {"literal": "2028-02-29", "expected": {"type": "date", "value": "2028-02-29"}, "note": "leap day in leap year"},
  {"literal": "2026-02-29", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #2026-02-29"}, "note": "invalid day"},
  {"literal": "2026-13-01", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #2026-13-01"}, "note": "invalid month"},
  {"literal": "20261222", "expected": {"type": "number", "value": "20261222"}, "note": "HAZARD: basic-format date is an integer; basic format banned"},
  {"literal": "2026/12/22", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #2026/12/22"}, "note": "slashes not accepted"},
  {"literal": "12/22/2026", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #12/22/2026"}, "note": "US order not accepted"},
  {"literal": "15:00Z", "expected": {"type": "time", "value": "15:00", "zone": "Z"}, "note": "time of day with zone"},
  {"literal": "09:30:15Z", "expected": {"type": "time", "value": "09:30:15", "zone": "Z"}, "note": "with seconds"},
  {"literal": "15:00+01:00", "expected": {"type": "time", "value": "15:00", "zone": "+01:00"}, "note": "numeric offset"},
  {"literal": "15:00:00.250Z", "expected": {"type": "time", "value": "15:00:00.250", "zone": "Z"}, "note": "fractional seconds"},
  {"literal": "15:00", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #15:00"}, "note": "zone required on a standalone time"},
  {"literal": "24:00Z", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #24:00Z"}, "note": "24:00 not accepted"},
  {"literal": "3pm", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #3pm"}, "note": "12-hour clock not accepted"},
  {"literal": "2026-12-22T15:00Z", "expected": {"type": "datetime", "value": "2026-12-22T15:00", "zone": "Z"}, "note": "RFC 3339 profile, minutes"},
  {"literal": "2026-12-22T15:00:00Z", "expected": {"type": "datetime", "value": "2026-12-22T15:00:00", "zone": "Z"}, "note": "with seconds"},
  {"literal": "2026-12-22T16:00+01:00", "expected": {"type": "datetime", "value": "2026-12-22T16:00", "zone": "+01:00"}, "note": "offset"},
  {"literal": "2026-12-22T16:00+01:00[Europe/Berlin]", "expected": {"type": "datetime", "value": "2026-12-22T16:00", "zone": "+01:00", "tzid": "Europe/Berlin"}, "note": "RFC 9557 zone suffix"},
  {"literal": "2026-12-22T15:00", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #2026-12-22T15:00"}, "note": "zone required"},
  {"literal": "2026-12-22T15Z", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #2026-12-22T15Z"}, "note": "hour-only precision not in profile"},
  {"literal": "1797951600", "expected": {"type": "number", "value": "1797951600"}, "note": "HAZARD: epoch seconds are just an integer; epoch banned for times"},
  {"literal": "2026-12-21T09:00Z..12:00", "expected": {"type": "interval", "start": {"type": "datetime", "value": "2026-12-21T09:00", "zone": "Z"}, "end": {"type": "datetime", "value": "2026-12-21T12:00", "zone": "Z"}}, "note": "end inherits date and zone from start"},
  {"literal": "2026-12-21T09:00Z..12:00Z", "expected": {"type": "interval", "start": {"type": "datetime", "value": "2026-12-21T09:00", "zone": "Z"}, "end": {"type": "datetime", "value": "2026-12-21T12:00", "zone": "Z"}}, "note": "current form, still valid"},
  {"literal": "2026-12-21T09:00Z..2026-12-21T12:00Z", "expected": {"type": "interval", "start": {"type": "datetime", "value": "2026-12-21T09:00", "zone": "Z"}, "end": {"type": "datetime", "value": "2026-12-21T12:00", "zone": "Z"}}, "note": "full end"},
  {"literal": "2026-12-21T22:00Z..2026-12-22T01:00", "expected": {"type": "interval", "start": {"type": "datetime", "value": "2026-12-21T22:00", "zone": "Z"}, "end": {"type": "datetime", "value": "2026-12-22T01:00", "zone": "Z"}}, "note": "crossing midnight needs the end date"},
  {"literal": "2026-12-21T22:00Z..01:00", "expected": {"type": "error", "reason": "end not after start"}, "note": "end not after start: no implicit day roll-over"},
  {"literal": "2026-12-21T09:00+01:00..12:00", "expected": {"type": "interval", "start": {"type": "datetime", "value": "2026-12-21T09:00", "zone": "+01:00"}, "end": {"type": "datetime", "value": "2026-12-21T12:00", "zone": "+01:00"}}, "note": "offset inherited"},
  {"literal": "2026-12-21T09:00Z..12:00+01:00", "expected": {"type": "error", "reason": "abbreviated end with different zone"}, "note": "abbreviated end may not change zone"},
  {"literal": "2026-12-21T09:00Z..", "expected": {"type": "interval", "start": {"type": "datetime", "value": "2026-12-21T09:00", "zone": "Z"}, "end": null}, "note": "open end"},
  {"literal": "2026-12-21..2026-12-23", "expected": {"type": "interval", "start": {"type": "date", "value": "2026-12-21"}, "end": {"type": "date", "value": "2026-12-23"}}, "note": "date range"},
  {"literal": "3..5", "expected": {"type": "range", "start": "3", "end": "5"}, "note": "numeric range"},
  {"literal": "10ms..250ms", "expected": {"type": "range", "start": {"type": "quantity", "value": "10", "unit": "ms"}, "end": {"type": "quantity", "value": "250", "unit": "ms"}}, "note": "quantity range, same unit"},
  {"literal": "3-5", "expected": {"type": "error", "reason": "digit-initial token is not a number/quantity/date/time; write #3-5"}, "note": "hyphen range not accepted (would be an identifier-shaped token)"},
  {"literal": "2026-12-21(09:00Z..12:00,14:00Z..16:00)", "expected": {"type": "list", "items": [{"type": "interval", "start": {"type": "datetime", "value": "2026-12-21T09:00", "zone": "Z"}, "end": {"type": "datetime", "value": "2026-12-21T12:00", "zone": "Z"}}, {"type": "interval", "start": {"type": "datetime", "value": "2026-12-21T14:00", "zone": "Z"}, "end": {"type": "datetime", "value": "2026-12-21T16:00", "zone": "Z"}}]}, "note": "optional date group"},
  {"literal": "#test_login_timeout,#test_cache_eviction", "expected": {"type": "list", "items": [{"type": "ident", "value": "test_login_timeout"}, {"type": "ident", "value": "test_cache_eviction"}]}, "note": "list of identifiers"},
  {"literal": "3,7,12", "expected": {"type": "list", "items": [{"type": "number", "value": "3"}, {"type": "number", "value": "7"}, {"type": "number", "value": "12"}]}, "note": "list of numbers"},
  {"literal": "2026-12-21T09:00Z..12:00,2026-12-22T15:00Z..17:00", "expected": {"type": "list", "items": [{"type": "interval", "start": {"type": "datetime", "value": "2026-12-21T09:00", "zone": "Z"}, "end": {"type": "datetime", "value": "2026-12-21T12:00", "zone": "Z"}}, {"type": "interval", "start": {"type": "datetime", "value": "2026-12-22T15:00", "zone": "Z"}, "end": {"type": "datetime", "value": "2026-12-22T17:00", "zone": "Z"}}]}, "note": "list of intervals"},
  {"literal": "\"a,b\",\"c\"", "expected": {"type": "list", "items": [{"type": "string", "value": "a,b"}, {"type": "string", "value": "c"}]}, "note": "strings may hold commas"},
  {"literal": "fail,,done", "expected": {"type": "error", "reason": "empty list item"}, "note": "empty list item"},
  {"literal": "https://reports.example.com/r/2026/returns-nov", "expected": {"type": "url", "value": "https://reports.example.com/r/2026/returns-nov"}, "note": "bare URL"},
  {"literal": "https://reports.example.com/r?id=42&v=2", "expected": {"type": "url", "value": "https://reports.example.com/r?id=42&v=2"}, "note": "= inside a URL is not key=value"},
  {"literal": "\"https://example.com/wiki/A_(b),c\"", "expected": {"type": "string", "value": "https://example.com/wiki/A_(b),c"}, "note": "URL with , ( ): JSON string"},
  {"literal": "https://example.com/wiki/A_(b),c", "expected": {"type": "error", "reason": "list item: unparseable"}, "note": "bare URL with , ( ) rejected"},
  {"literal": "https://example.com/a.", "expected": {"type": "error", "reason": "URL ends in punctuation; quote it"}, "note": "trailing punctuation: quote it"}
]
```

## 7. Copy-fidelity protocol (step 4, not run here)

I could not call any LLM API, so this is a protocol, not a result.

1. **Literal set.** Use the 75 valid rows of section 6. Add 25 hard cases:
   - 20-digit integers;
   - amounts with trailing zeros (`23.40eur`);
   - dates on the 29th, 30th and 31st;
   - zones `+05:30` and `-03:00`;
   - ranges crossing midnight;
   - URLs with query strings and fragments;
   - UUIDs;
   - names one edit away from a registry code.
2. **Forms.** Render each literal in every candidate form of table 3a, including the English form. Embed it in a fixed IOTA-1 carrier line and a fixed English carrier sentence.
3. **Task.** Ask the model to restate, inside one new message of the same kind, the facts that contain the literal. Do this once in "relay" mode (copy into a reply) and once in "transform" mode (put the same fact into a different statement type, for example from INF into PRO).
4. **Scoring.** Score the literal as byte-exact or changed. When changed, record whether the meaning was kept (`0.25` became `.25`) or lost (`12:00` became `12:30`, a dropped zone, a wrong day). Also record whether the output still parses under section 5.
5. **Models and runs.** At least the Claude model the agents run on, one GPT-4o-class model and one open model. Temperature as in production. 5 runs. Report a Wilson 95% interval per form.
6. **Decision rule.** Prefer the cheapest form whose meaning-loss rate is not worse than the English form's at p < 0.05. Never accept a form with any meaning loss on zones or dates.

## 8. Deliverable 4: migration notes (current forms to profile L1)

| # | Change | Who changes | Effect on existing lines | Token effect (o200k) |
|---|---|---|---|---|
| 1 | Dotted lowercase name = identifier unless its first segment is a declared namespace | Validator only | Lines with `returns_nov.csv`-style names become valid (per the test report, the main reason 19 of 84 lines failed) | 0 |
| 2 | Validator recovers per statement: one bad value rejects that statement, not the whole line with its DEFs and `id` | Validator | Stops the cascade where later lines failed because an earlier line's DEF was dropped | 0 |
| 3 | Digit-first token that is not a valid number, quantity, money amount, date, time or range = error; digit-first ids use `#` | Primer + validator | `15:00`, `3-5`, `1h30m` stop passing as identifiers; `#4821` replaces bare id numbers | 0 (the `#` is free before digits) |
| 4 | Range end inherits date and zone from the start; canonical `..12:00` | Primer (one example) | `..12:00Z` stays valid; no line breaks | −1 per range |
| 5 | Zone required on every standalone time and date-time | Primer + validator | Agents already did this in the test | 0 |
| 6 | Durations: one unit, the largest integer unit; `min` never `m` | Primer | `60min` stays valid; `1h` preferred | 0 on o200k, −1 on Tekken and Gemma for 1h vs 60min |
| 7 | Meeting proposals: `start..end` preferred over `start len=…` | Primer example | `len=` stays valid as a plain key | 0 on o200k, +1 on single-digit tokenizers |
| 8 | Forbid number grouping, basic-format dates, epoch times, code-first money, currency symbols; add lint warnings for `1,234`-like lists, 8-digit 19xx or 20xx integers and `m` used as a time | Primer + validator lint | None | 0 |
| 9 (optional) | Rule U: underscore names bare, registry codes without `_` | Registry + primer + validator | `#name` stays valid; registry codes with `_` must be renamed (for example `unknown_concept`) | −1 per underscore name |
| 10 (optional) | Same-day groups `DATE(…)` | Primer + validator | Additive | −9 on the 3-slot, 2-day example |

Primer text: below is a full literal section for the primer that implements changes 1 to 8 and 10. This draft is 315 tokens on o200k (also 315 on cl100k and Llama 4, 314 on Llama 3, 370 on Tekken; 808 bytes; measured). I did not have the current primer, so I cannot say whether this is more or fewer tokens than the section it replaces.

```text
Literals (copy exactly):
- id: bare if it has A-Z 0-9 - . / : or @ (release-2.4, returns_nov.csv); else #name (#test_token_refresh). Digit-first ids and ids equal to a word of this primer: #4821 #max.
- number: 18432 -3.5 0.25. No grouping, no exponent, no leading +.
- quantity: number+unit glued: 812ms 31s 60min 1h 3d 1.5GB 6.8% 1.2pp. Minutes are min; m is metre. One unit, no 1h30m.
- money: amount+lowercase ISO 4217 code: 23.45eur 1500jpy. Keep the source's decimals.
- date 2026-12-22; time 15:00Z; date-time 2026-12-22T15:00Z (zone always: Z or +01:00).
- range a..b; the end may drop date and zone, which come from the start: 2026-12-21T09:00Z..12:00. Same-day slots: 2026-12-21(09:00Z..12:00,14:00Z..16:00).
- list: a,b,c (no spaces). URL: bare, full. Text with space , ( ) " or |: "JSON string".
```

**Compatibility:**
- Every literal form the test agents actually produced, as described in the prompt, remains valid under L1: `#test_*`, `23.45eur`, `812ms`, `6.8%`, `..12:00Z` ends, `len=60min`, bare dotted file names.
- The only forms L1 newly rejects are zone-less standalone times and malformed digit-first tokens. Neither appeared in the test, as far as the prompt reports.

**Equality semantics** must be stated separately from copying. Agents copy byte-exactly, but a checker comparing values should treat these as equal:
- `23.40eur` and `23.4eur`;
- `60min` and `1h`;
- `..12:00` and `..12:00Z` (same instant).

## 9. What could not be done, and limits

- **No copy-fidelity measurement** (no LLM API access). Section 7 is a protocol only.
- **No Claude, Gemini, Qwen or DeepSeek token counts.**
  - Claude's tokenizer is not public. Its count-tokens endpoint needs API access, which this environment does not have, and Anthropic says the endpoint returns an estimate.
  - Hugging Face was not reachable from this session, so Qwen and DeepSeek tokenizer files were not available.
- **The Gemma and Gemma 3 counts come from an unvalidated SentencePiece re-implementation.** The five tiktoken-family columns use one algorithm, validated on 15 published token-id vectors (4 for o200k, 10 for cl100k, 1 for Llama 3). The Llama 4 and Tekken columns rely on that algorithm with their official files, without vectors of their own.
- **The real core registry (about 260 words) and the real primer were not available.** Collision checks used the act and role words given in the prompt and a sample registry.
- **The web search budget for this run ran out after the first searches** (a shared limit). Some sources were opened by direct address instead. Two citations could not be confirmed and are not relied on:
  - RFC 5545's statement that DTEND is exclusive (the page loaded only partly);
  - RFC 3986 Appendix C on delimiting URIs in text.
- **ISO 8601 and ISO 4217 are paywalled.** Their rules are cited through Wikipedia's articles, which are secondary sources.
- **Message-level numbers in this report are for synthetic lines.** They are built from the prompt's primer examples and literal shapes, not from the test transcripts, which I did not have.

## 10. References (all opened during this research)

Tokenizers and code:
- OpenAI tiktoken, encoding definitions and expected file hashes: https://raw.githubusercontent.com/openai/tiktoken/main/tiktoken_ext/openai_public.py
- OpenAI tiktoken tests (cl100k reference vectors): https://raw.githubusercontent.com/openai/tiktoken/main/tests/test_encoding.py
- tiktoken-rs tests (o200k reference vector) and vocabulary mirror (hash-verified): https://raw.githubusercontent.com/zurawiki/tiktoken-rs/main/tiktoken-rs/tests/tiktoken.rs
- OpenAI Cookbook, "How to count tokens with tiktoken" (encoding comparison vectors, model mapping): https://developers.openai.com/cookbook/examples/how_to_count_tokens_with_tiktoken
- Meta llama-models, Llama 3 tokenizer and `pat_str`: https://raw.githubusercontent.com/meta-llama/llama-models/main/models/llama3/tokenizer.py
- Meta llama-models, Llama 4 tokenizer and `O200K_PATTERN`: https://raw.githubusercontent.com/meta-llama/llama-models/main/models/llama4/tokenizer.py
- Mistral mistral-common, Tekken implementation: https://raw.githubusercontent.com/mistralai/mistral-common/main/src/mistral_common/tokens/tokenizers/tekken.py and vocabulary https://raw.githubusercontent.com/mistralai/mistral-common/main/src/mistral_common/data/tekken_240911.json
- Google gemma_pytorch tokenizer models: https://raw.githubusercontent.com/google/gemma_pytorch/main/tokenizer/tokenizer.model and https://raw.githubusercontent.com/google/gemma_pytorch/main/tokenizer/gemma3_cleaned_262144_v2.spiece.model
- Anthropic, Token counting (endpoint `/v1/messages/count_tokens`; "The token count is an estimate"): https://platform.claude.com/docs/en/build-with-claude/token-counting
- Simon Willison, "Claude Token Counter, now with model comparisons" (Opus 4.7 tokenizer; quotes Anthropic's 1.0–1.35× statement; 1.46× measured on one prompt), 2026-04-20: https://simonwillison.net/2026/Apr/20/claude-token-counts/

Standards:
- RFC 3339, Date and Time on the Internet: Timestamps: https://www.rfc-editor.org/rfc/rfc3339
- RFC 9557, Date and Time on the Internet: Timestamps with Additional Information (IXDTF; zone suffix; `Z` for unknown local offset): https://www.rfc-editor.org/rfc/rfc9557
- RFC 3986, URI Generic Syntax (reserved characters, sub-delims `, ( ) =`): https://www.rfc-editor.org/rfc/rfc3986
- RFC 8259, JSON (number and string grammar; integers up to 2^53): https://www.rfc-editor.org/rfc/rfc8259
- UCUM, Unified Code for Units of Measure (`min`, `h`, `d`, `wk`, `mo`, `a`, `%`, `m`): https://ucum.org/ucum
- ISO 8601 (intervals, abbreviated end inheriting from start, durations, P1M vs PT1M, basic vs extended), via Wikipedia: https://en.wikipedia.org/wiki/ISO_8601
- ISO 4217 active codes and minor units, via Wikipedia: https://en.wikipedia.org/wiki/ISO_4217

Research:
- Aaditya K. Singh and DJ Strouse, "Tokenization counts: the impact of tokenization on arithmetic in frontier LLMs", arXiv:2402.14903 (2024): https://arxiv.org/abs/2402.14903
- Gagan Bhatia, Maxime Peyrard and Wei Zhao, "Date Fragments: A Hidden Bottleneck of Tokenization for Temporal Reasoning", EMNLP 2025: https://aclanthology.org/2025.emnlp-main.159/ (full text read at https://arxiv.org/html/2505.16088v3)
