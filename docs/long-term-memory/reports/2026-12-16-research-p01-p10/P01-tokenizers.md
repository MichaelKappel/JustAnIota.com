# IOTA-1 surface forms across tokenizers (research prompt 1 of 10)

*Independent research note, written 2026-12-16. Scope: how IOTA-1's symbols and value forms tokenize in the tokenizers that today's main model families use, and which forms a token-efficient agent language should choose.*

## 0. Read this first: what is measured and what is not

**No actual token count in this report was produced by a real tokenizer.** In this environment the vocabulary files could not be downloaded (both `openaipublic.blob.core.windows.net` and `huggingface.co` were refused by the network proxy), installing `tiktoken`/`tokenizers` was not allowed, no LLM or token-counting API (Anthropic `count_tokens`, Gemini `countTokens`) could be called, and the shared web-search budget ran out partway through the work. So I took the path the prompt describes for "if you cannot".

What I **did** compute, locally and exactly, is the **pre-tokenization** of every form. I used the published pre-tokenizer regular expressions of each tokenizer family, re-implemented in Node's standard library (§6). This gives real, vocabulary-independent results:

* **Lower bound (proven).** Byte-level BPE never merges across pre-token boundaries, so the token count is at least the number of pre-tokens. This holds for OpenAI o200k_base and cl100k_base, Llama 3, Qwen2/2.5/3, Mistral Tekken and DeepSeek-V3.
* **Upper bound (proven).** Every byte is in these vocabularies, so a pre-token never costs more than its UTF-8 byte length. Single-byte pre-tokens therefore cost exactly 1. For cl100k_base only, every 1-, 2- and 3-digit string is a single token (Singh & Strouse 2024), so cl100k digit groups cost exactly 1.
* **Proven differences between two forms.** Identical pre-tokens always encode identically, so I bound the difference using only the pre-tokens the two forms do not share. When that interval lies entirely on one side of zero, the cheaper form is **proven** cheaper on that tokenizer, without the vocabulary.
* **Gemma 3 / Gemini 2.0 (SentencePiece, "split digits").** Only a lower bound: each digit is a piece of its own, plus at least one piece per maximal run of non-digits.
* **o200k ESTIMATE column.** This is **an estimate, not a measurement.** I assigned 1 token to each digit group (3 digits or fewer), to each single byte, to each short ASCII punctuation run, and to each common English word with an optional leading space or `_ . - (` prefix. I added 1 token for a rarer sigil prefix (`# @ + = : , /`). Other ASCII letter runs got ceil(length/4), and non-ASCII characters were counted by byte. The estimate cannot tell upper-case act words from lower-case ones (see §5).

Anthropic Claude's tokenizer is not public, and I could not call its token-counting endpoint, so Claude has **no column**. §1.3 gives the published evidence instead.

## 1. Tokenizer facts used (all from opened sources)

| Family | Pre-tokenizer as used here | Digits | Source |
|---|---|---|---|
| OpenAI **o200k_base** (GPT-4o and later) | 7-branch regex: case-aware letter runs (so CamelCase splits), `\p{N}{1,3}`, ` ?[^\s\p{L}\p{N}]+[\r\n/]*`, whitespace rules | runs of 1–3, left to right | tiktoken `openai_public.py` (copy quoted at [glama mirror](https://glama.ai/mcp/servers/@bitgeese/sequential-questioning/blob/83c08ab6746811252b067d06d1be5d1835f57d11/tmp_packages/tiktoken_ext/openai_public.py)); [bpe-openai source](https://docs.rs/bpe-openai/0.2.1/src/bpe_openai/lib.rs.html) |
| OpenAI **cl100k_base** (GPT-3.5/4) | `(?i:'s…)\|[^\r\n\p{L}\p{N}]?\p{L}+\|\p{N}{1,3}\| ?[^\s\p{L}\p{N}]+[\r\n]*\|\s*[\r\n]+\|\s+(?!\S)\|\s+` | 1–3; "tokens for all 1-, 2-, and 3-digit strings" | same as above; [Singh & Strouse 2024, arXiv 2402.14903](https://arxiv.org/html/2402.14903v1) |
| **Llama 3** (Meta) | identical to the cl100k pattern; 128,000 regular tokens | 1–3 | [rasbt Llama 3.2 tokenizer.py](https://huggingface.co/rasbt/llama-3.2-from-scratch/raw/refs%2Fpr%2F6/tokenizer.py); [tiktoken crate encoding.rs](https://docs.rs/crate/tiktoken/3.5.1/source/src/encoding.rs) (`LLAMA3_PATTERN = CL100K_PATTERN`) |
| **Qwen2 / 2.5 / 3** | cl100k pattern, but `\p{N}` single digits; 151,643 regular tokens | **1 per digit** | [tokenization_qwen2.py](https://huggingface.co/nvidia/Eagle2-1B/raw/main/tokenization_qwen2.py); [tiktoken crate pretokenize.rs](https://docs.rs/crate/tiktoken/3.5.1/source/src/pretokenize.rs) |
| **Mistral Tekken** (NeMo, Small 3.x, Magistral; tiktoken-based) | o200k-like letters, no contractions, `\p{N}` single digits, ` ?[^\s\p{L}\p{N}]+[\r\n/]*` | **1 per digit** | `tekken.json` pattern quoted in [HF discussion on Mistral-Small-3.1 regex](https://huggingface.co/mistralai/Mistral-Small-3.1-24B-Instruct-2503/discussions/84); [Mistral docs: Tekken is tiktoken-based](https://docs.mistral.ai/guides/tokenization/); [splintr notes](https://docs.rs/crate/splintr/latest/source/src/core/pretrained.rs) |
| **DeepSeek-V3** | `\p{N}{1,3}` \| CJK/kana runs \| `[ASCII punct][A-Za-z]+` \| `[^\r\n\p{L}\p{P}\p{S}]?[\p{L}\p{M}]+` \| ` ?[\p{P}\p{S}]+[\r\n]*` \| whitespace; 128,000 regular tokens | 1–3 | [tiktoken crate encoding.rs](https://docs.rs/crate/tiktoken/3.5.1/source/src/encoding.rs) (leftmost-first transcription) |
| **Gemma 3 = Gemini 2.0 tokenizer** | SentencePiece, "split digits, preserved whitespace, and byte-level encodings", 262k entries | **1 per digit** | [Gemma 3 Technical Report §2.2](https://arxiv.org/html/2503.19786) ("We use the same tokenizer as Gemini 2.0") |

Caveats:
1. The Hugging Face `tokenizer.json` for some Mistral models shipped the cl100k regex by mistake. The maintainers treat the `tekken.json` pattern as correct ([discussion](https://huggingface.co/mistralai/Mistral-Small-3.1-24B-Instruct-2503/discussions/84)), so I used that pattern. The tiktoken Rust crate still maps `mistral_v3` to the cl100k pattern.
2. DeepSeek's own `tokenizer.json` applies its splits as a sequence of steps. I used the crate's single leftmost-first transcription. **I did not verify this against the original file**; for the ASCII forms tested I expect the same boundaries.
3. I could not verify whether Gemini 2.5/3 still use the Gemini 2.0 tokenizer. The Gemma 3 report speaks only of Gemini 2.0.

### 1.1 The structural rules that drive every result below (proven from the regexes)

* **A space before a word is free; a space before a number is not.** In every regex family the letter branch absorbs one leading non-letter (` run`, `_token`, `.csv`, `(time`, `#test`, `=m`). The digit branch takes no leading space, so ` 812` is two pre-tokens: ` ` and `812`. As a result, `812ms` and `812 ms` have exactly the same pre-token count (`812`+`ms` vs `812`+` ms`), and so do `total=214` and `total 214` (`=` replaces the lone space). Gluing units and using `=` saves bytes, not tokens.
* **Every punctuation mark that is not followed directly by letters costs at least one token.** Examples: `|`, `..`, `:`, `-` between digits, `)`, `%`, and `@` before a digit. A punctuation mark followed by letters merges with them into one pre-token, but whether that pre-token is one token depends on the vocabulary.
* **Every letter between two digits is its own pre-token.** The `T` and `Z` in ISO times are 1 token each, exactly.
* **Digits:** o200k, cl100k, Llama 3 and DeepSeek-V3 charge ceil(n/3) per digit run, left to right. Qwen, Tekken and Gemma/Gemini charge **one token per digit**. A full timestamp `2026-12-22T15:00Z` is **exactly 11 tokens on cl100k, exactly 17 on Qwen and Tekken, at least 17 on Gemma/Gemini, and 11 to 17 on o200k and DeepSeek** (11 if their 2- and 3-digit groups are single tokens, as they are in cl100k).
* **o200k and Tekken split CamelCase** (`HelloWorld` becomes `Hello`+`World`); cl100k, Llama 3, Qwen and DeepSeek do not. IOTA-1 uses lowercase codes, so this rarely matters.

### 1.2 What explains the December test result

The test found 20% fewer bytes but 7.5% more o200k tokens for IOTA-1 in ci-triage, with bytes per token falling from about 3.8 to 2.9. The rules above predict exactly this pattern. Deleting spaces and filler words removes bytes, but spaces are nearly free (they ride on the next word). Meanwhile every `=`, `|`, `#`, `.`, `..`, `T`, `Z`, `@`, `(`/`)` and the `ɩ1` marker adds at least one pre-token. On the five primer lines against my own concise-English renderings, IOTA-1 uses **0.99× the bytes but 1.07× the o200k pre-tokens** (1.06× on Qwen/Tekken; table at the end of §2). **Estimate:** the per-message header ` | id=m3 re=m2` alone costs ≥7 tokens (proven lower bound; estimate 7). Over a conversation of, say, 8 messages (an assumed number, not taken from the test), that is ≥56 tokens. It is plausibly the largest single cause of the scheduling (+51%) and data-handoff (+116%) gaps, but I could not check this against the transcripts.

### 1.3 Claude (Anthropic): no measurement possible here

* Claude's tokenizer is not published. Counting is offered through Anthropic's token-counting API, which accepts any Claude model ID. Simon Willison's token counter uses it ([Willison, 20 Apr 2026](https://simonwillison.net/2026/Apr/20/claude-token-counts/)).
* Anthropic changed the tokenizer with Claude Opus 4.7. Anthropic's stated expectation, quoted by Willison, is that the same input "can map to more tokens—roughly 1.0–1.35× depending on the content type". Willison measured 1.46× on the Opus 4.7 system prompt (7,335 vs 5,039 tokens) and 1.08× on a 30-page PDF ([Willison](https://simonwillison.net/2026/Apr/20/claude-token-counts/)). OpenRouter saw 32–45% inflation by prompt size across more than one million requests, using a ratio method rather than identical text ([OpenRouter](https://openrouter.ai/blog/insights/opus-47-tokenizer-analysis/)).
* **Not verified:** which tokenizer Claude Opus 5.5 (the model used in the test) uses, and how Claude splits digits, punctuation or `ɩ`.
* **Consequence for the experiment:** the agents that pay for the tokens were Claude, but tokens were counted with o200k. The bar (at least 15% fewer tokens) should be re-checked with Claude's own counter, because Claude's tokenizer can rank forms differently from o200k.

## 2. Results tables

The test set has **80 pairs** (IOTA-1 form vs a plain-English or alternative form), each counted at line start and after a space. The English renderings of the primer lines are my own concise versions, not the experiment's transcripts. Cell notation: `a / b` = IOTA form / comparison form. `x–y` is a proven interval (pre-token count to byte count); a single number is exact. Gemma/Gemini cells are lower bounds only. **The o200k ESTIMATE column is an estimate, not a measurement** (rule in §0).

The difference table gives, for each pair: the change in pre-token count, which equals the change in tokens when every pre-token is a single token; the proven interval for the token difference on each family; the o200k estimate and its ratio; the byte difference; and a verdict. "needs vocabulary" means the sign cannot be decided without the real vocabulary.



#### Counts at line start (cell = IOTA form / comparison form; a–b = rigorous interval; a alone = exact)

| # | IOTA-1 form | comparison form | bytes | o200k | cl100k (Llama 3 pre-tokens) | Qwen2.5/3 | Mistral Tekken | DeepSeek-V3 | Gemma 3 / Gemini 2.0 (lower bound) | o200k ESTIMATE |
|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `ɩ1 REQ run test` | `REQ run test` | 16 / 12 | 5–16 / 3–12 | 5–16 / 3–12 | 5–16 / 3–12 | 5–16 / 3–12 | 5–16 / 3–12 | ≥3 / ≥1 | 6 / 3 |
| 2 | `DONE pr 4812 \| id=m3 re=m2` | `DONE pr 4812` | 26 / 12 | 12–26 / 5–12 | 12–24 / 5–10 | 14–26 / 7–12 | 14–26 / 7–12 | 12–26 / 5–12 | ≥9 / ≥5 | 12 / 5 |
| 3 | `DONE pr 4812 \| v=1.0.0-alpha.2 reg=core@1` | `DONE pr 4812` | 41 / 12 | 20–41 / 5–12 | 20–39 / 5–10 | 22–41 / 7–12 | 22–41 / 7–12 | 20–41 / 5–12 | ≥15 / ≥5 | 21 / 5 |
| 4 | `id=m3` | `id m3` | 5 / 5 | 3–5 / 3–5 | 3–5 / 3–5 | 3–5 / 3–5 | 3–5 / 3–5 | 3–5 / 3–5 | ≥2 / ≥2 | 3 / 3 |
| 5 | `1.0.0-alpha.2` | `1.0a2` | 13 / 5 | 8–13 / 5 | 8–13 / 5 | 8–13 / 5 | 8–13 / 5 | 8–13 / 5 | ≥7 / ≥5 | 8 / 5 |
| 6 | `core@1` | `core1` | 6 / 5 | 3–6 / 2–5 | 3–6 / 2–5 | 3–6 / 2–5 | 3–6 / 2–5 | 3–6 / 2–5 | ≥2 / ≥2 | 3 / 2 |
| 7 | `#test_token_refresh` | `test_token_refresh` | 19 / 18 | 3–19 / 3–18 | 3–19 / 3–18 | 3–19 / 3–18 | 3–19 / 3–18 | 3–19 / 3–18 | ≥1 / ≥1 | 4 / 3 |
| 8 | `test_token_refresh` | `test token refresh` | 18 / 18 | 3–18 / 3–18 | 3–18 / 3–18 | 3–18 / 3–18 | 3–18 / 3–18 | 3–18 / 3–18 | ≥1 / ≥1 | 3 / 3 |
| 9 | `returns_nov.csv` | `#returns_nov.csv` | 15 / 16 | 3–15 / 3–16 | 3–15 / 3–16 | 3–15 / 3–16 | 3–15 / 3–16 | 3–15 / 3–16 | ≥1 / ≥1 | 3 / 4 |
| 10 | `returns_nov` | `returns-nov` | 11 / 11 | 2–11 / 2–11 | 2–11 / 2–11 | 2–11 / 2–11 | 2–11 / 2–11 | 2–11 / 2–11 | ≥1 / ≥1 | 2 / 2 |
| 11 | `#test_login_timeout,#test_cache_eviction` | `test_login_timeout, test_cache_eviction` | 40 / 39 | 7–40 / 7–39 | 7–40 / 7–39 | 7–40 / 7–39 | 7–40 / 7–39 | 7–40 / 7–39 | ≥1 / ≥1 | 9 / 8 |
| 12 | `#test_login_timeout,#test_cache_eviction` | `#test_login_timeout #test_cache_eviction` | 40 / 40 | 7–40 / 7–40 | 7–40 / 7–40 | 7–40 / 7–40 | 7–40 / 7–40 | 7–40 / 7–40 | ≥1 / ≥1 | 9 / 9 |
| 13 | `812ms` | `812 ms` | 5 / 6 | 2–5 / 2–6 | 2–3 / 2–4 | 4–5 / 4–6 | 4–5 / 4–6 | 2–5 / 2–6 | ≥4 / ≥4 | 2 / 2 |
| 14 | `812ms` | `0.812s` | 5 / 6 | 2–5 / 4–6 | 2–3 / 4 | 4–5 / 6 | 4–5 / 6 | 2–5 / 4–6 | ≥4 / ≥6 | 2 / 4 |
| 15 | `500ms` | `0.5s` | 5 / 4 | 2–5 / 4 | 2–3 / 4 | 4–5 / 4 | 4–5 / 4 | 2–5 / 4 | ≥4 / ≥4 | 2 / 4 |
| 16 | `31s` | `31 seconds` | 3 / 10 | 2–3 / 2–10 | 2 / 2–9 | 3 / 3–10 | 3 / 3–10 | 2–3 / 2–10 | ≥3 / ≥3 | 2 / 2 |
| 17 | `31s` | `31 s` | 3 / 4 | 2–3 / 2–4 | 2 / 2–3 | 3 / 3–4 | 3 / 3–4 | 2–3 / 2–4 | ≥3 / ≥3 | 2 / 2 |
| 18 | `23.45eur` | `23.45 EUR` | 8 / 9 | 4–8 / 4–9 | 4–6 / 4–7 | 6–8 / 6–9 | 6–8 / 6–9 | 4–8 / 4–9 | ≥6 / ≥6 | 4 / 4 |
| 19 | `23.45eur` | `EUR 23.45` | 8 / 9 | 4–8 / 5–9 | 4–6 / 5–7 | 6–8 / 7–9 | 6–8 / 7–9 | 4–8 / 5–9 | ≥6 / ≥6 | 4 / 5 |
| 20 | `23.45eur` | `€23.45` | 8 / 8 | 4–8 / 4–8 | 4–6 / 4–6 | 6–8 / 6–8 | 6–8 / 6–8 | 4–8 / 4–8 | ≥6 / ≥6 | 4 / 6 |
| 21 | `6.8%` | `6.8 percent` | 4 / 11 | 4 / 4–11 | 4 / 4–11 | 4 / 4–11 | 4 / 4–11 | 4 / 4–11 | ≥4 / ≥4 | 4 / 4 |
| 22 | `6.8%` | `6.8 %` | 4 / 5 | 4 / 4–5 | 4 / 4–5 | 4 / 4–5 | 4 / 4–5 | 4 / 4–5 | ≥4 / ≥4 | 4 / 4 |
| 23 | `len=30min` | `for 30 min` | 9 / 10 | 4–9 / 4–10 | 4–8 / 4–9 | 5–9 / 5–10 | 5–9 / 5–10 | 4–9 / 4–10 | ≥4 / ≥4 | 4 / 4 |
| 24 | `30min` | `30 min` | 5 / 6 | 2–5 / 2–6 | 2–4 / 2–5 | 3–5 / 3–6 | 3–5 / 3–6 | 2–5 / 2–6 | ≥3 / ≥3 | 2 / 2 |
| 25 | `2026-12-22T15:00Z` | `2026-12-22 15:00 UTC` | 17 / 20 | 11–17 / 11–20 | 11 / 11–14 | 17 / 17–20 | 17 / 17–20 | 11–17 / 11–20 | ≥17 / ≥17 | 11 / 11 |
| 26 | `2026-12-22T15:00Z` | `2026-12-22 15:00` | 17 / 16 | 11–17 / 10–16 | 11 / 10 | 17 / 16 | 17 / 16 | 11–17 / 10–16 | ≥17 / ≥16 | 11 / 10 |
| 27 | `2026-12-22T15:00Z` | `20261222T1500Z` | 17 / 14 | 11–17 / 7–14 | 11 / 7 | 17 / 14 | 17 / 14 | 11–17 / 7–14 | ≥17 / ≥14 | 11 / 7 |
| 28 | `2026-12-22T15:00Z` | `Dec 22 15:00 UTC` | 17 / 16 | 11–17 / 8–16 | 11 / 8–13 | 17 / 11–16 | 17 / 11–16 | 11–17 / 8–16 | ≥17 / ≥10 | 11 / 8 |
| 29 | `17:00Z` | `17:00 UTC` | 6 / 9 | 4–6 / 4–9 | 4 / 4–7 | 6 / 6–9 | 6 / 6–9 | 4–6 / 4–9 | ≥6 / ≥6 | 4 / 4 |
| 30 | `due 17:00Z` | `by 17:00 UTC` | 10 / 12 | 6–10 / 6–12 | 6–8 / 6–10 | 8–10 / 8–12 | 8–10 / 8–12 | 6–10 / 6–12 | ≥7 / ≥7 | 6 / 6 |
| 31 | `17:00Z` | `5pm UTC` | 6 / 7 | 4–6 / 3–7 | 4 / 3–7 | 6 / 3–7 | 6 / 3–7 | 4–6 / 3–7 | ≥6 / ≥2 | 4 / 3 |
| 32 | `2026-12-21T09:00Z..12:00Z` | `2026-12-21 09:00-12:00` | 25 / 22 | 16–25 / 14–22 | 16–17 / 14 | 24–25 / 22 | 24–25 / 22 | 16–25 / 14–22 | ≥23 / ≥22 | 16 / 14 |
| 33 | `2026-12-21T09:00Z..12:00Z` | `2026-12-21T09:00Z..2026-12-21T12:00Z` | 25 / 36 | 16–25 / 23–36 | 16–17 / 23–24 | 24–25 / 35–36 | 24–25 / 35–36 | 16–25 / 23–36 | ≥23 / ≥34 | 16 / 23 |
| 34 | `09:00Z..12:00Z` | `09:00-12:00Z` | 14 / 12 | 9–14 / 8–12 | 9–10 / 8 | 13–14 / 12 | 13–14 / 12 | 9–14 / 8–12 | ≥12 / ≥12 | 9 / 8 |
| 35 | `09:00Z..12:00Z` | `9-12Z` | 14 / 5 | 9–14 / 4–5 | 9–10 / 4 | 13–14 / 5 | 13–14 / 5 | 9–14 / 4–5 | ≥12 / ≥5 | 9 / 4 |
| 36 | `a,b,c` | `a, b, c` | 5 / 7 | 3–5 / 5–7 | 3–5 / 5–7 | 3–5 / 5–7 | 3–5 / 5–7 | 3–5 / 5–7 | ≥1 / ≥1 | 3 / 5 |
| 37 | `a,b,c` | `a b c` | 5 / 5 | 3–5 / 3–5 | 3–5 / 3–5 | 3–5 / 3–5 | 3–5 / 3–5 | 3–5 / 3–5 | ≥1 / ≥1 | 3 / 3 |
| 38 | `run,fix,create` | `run, fix, create` | 14 / 16 | 3–14 / 5–16 | 3–14 / 5–16 | 3–14 / 5–16 | 3–14 / 5–16 | 3–14 / 5–16 | ≥1 / ≥1 | 6 / 6 |
| 39 | `x.return_rate` | `return_rate` | 13 / 11 | 3–13 / 2–11 | 3–13 / 2–11 | 3–13 / 2–11 | 3–13 / 2–11 | 3–13 / 2–11 | ≥1 / ≥1 | 3 / 2 |
| 40 | `return_rate` | `return rate` | 11 / 11 | 2–11 / 2–11 | 2–11 / 2–11 | 2–11 / 2–11 | 2–11 / 2–11 | 2–11 / 2–11 | ≥1 / ≥1 | 2 / 2 |
| 41 | `x.return_rate` | `return rate` | 13 / 11 | 3–13 / 2–11 | 3–13 / 2–11 | 3–13 / 2–11 | 3–13 / 2–11 | 3–13 / 2–11 | ≥1 / ≥1 | 3 / 2 |
| 42 | `x.return_rate` | `x.rr` | 13 / 4 | 3–13 / 2–4 | 3–13 / 2–4 | 3–13 / 2–4 | 3–13 / 2–4 | 3–13 / 2–4 | ≥1 / ≥1 | 3 / 2 |
| 43 | `DEF x.return_rate "share of orders returned"` | `return rate = share of orders returned` | 44 / 38 | 10–44 / 7–38 | 10–44 / 7–38 | 10–44 / 7–38 | 10–44 / 7–38 | 10–44 / 7–38 | ≥1 / ≥1 | 10 / 7 |
| 44 | `total=214` | `total 214` | 9 / 9 | 3–9 / 3–9 | 3–7 / 3–7 | 5–9 / 5–9 | 5–9 / 5–9 | 3–9 / 3–9 | ≥4 / ≥4 | 3 / 3 |
| 45 | `total=214` | `214 total` | 9 / 9 | 3–9 / 2–9 | 3–7 / 2–7 | 5–9 / 4–9 | 5–9 / 4–9 | 3–9 / 2–9 | ≥4 / ≥4 | 3 / 2 |
| 46 | `n 3` | `count 3` | 3 / 7 | 3 / 3–7 | 3 / 3–7 | 3 / 3–7 | 3 / 3–7 | 3 / 3–7 | ≥2 / ≥2 | 3 / 3 |
| 47 | `conf 0.9` | `confidence 0.9` | 8 / 14 | 5–8 / 5–14 | 5–8 / 5–14 | 5–8 / 5–14 | 5–8 / 5–14 | 5–8 / 5–14 | ≥4 / ≥4 | 5 / 5 |
| 48 | `pri high` | `high priority` | 8 / 13 | 2–8 / 2–13 | 2–8 / 2–13 | 2–8 / 2–13 | 2–8 / 2–13 | 2–8 / 2–13 | ≥1 / ≥1 | 2 / 2 |
| 49 | `+urgent` | `urgent` | 7 / 6 | 1–7 / 1–6 | 1–7 / 1–6 | 1–7 / 1–6 | 1–7 / 1–6 | 1–7 / 1–6 | ≥1 / ≥1 | 2 / 1 |
| 50 | `(time of payment-gateway is 812ms max 500ms)` | `payment-gateway took 812 ms, limit 500 ms` | 44 / 41 | 13–44 / 11–41 | 13–40 / 11–37 | 17–44 / 15–41 | 17–44 / 15–41 | 13–44 / 11–41 | ≥9 / ≥9 | 13 / 11 |
| 51 | `time of payment-gateway is 812ms max 500ms` | `payment-gateway took 812 ms, limit 500 ms` | 42 / 41 | 12–42 / 11–41 | 12–38 / 11–37 | 16–42 / 15–41 | 16–42 / 15–41 | 12–42 / 11–41 | ≥9 / ≥9 | 12 / 11 |
| 52 | `payment-gateway time 812ms max 500ms` | `payment-gateway took 812 ms, limit 500 ms` | 36 / 41 | 10–36 / 11–41 | 10–32 / 11–37 | 14–36 / 15–41 | 14–36 / 15–41 | 10–36 / 11–41 | ≥9 / ≥9 | 10 / 11 |
| 53 | `is fail` | `failed` | 7 / 6 | 2–7 / 1–6 | 2–7 / 1–6 | 2–7 / 1–6 | 2–7 / 1–6 | 2–7 / 1–6 | ≥1 / ≥1 | 2 / 1 |
| 54 | `fail of #test_login_timeout` | `#test_login_timeout fail` | 27 / 24 | 6–27 / 4–24 | 6–27 / 4–24 | 6–27 / 4–24 | 6–27 / 4–24 | 6–27 / 4–24 | ≥1 / ≥1 | 6 / 5 |
| 55 | `"report ready"` | `report ready` | 14 / 12 | 3–14 / 2–12 | 3–14 / 2–12 | 3–14 / 2–12 | 3–14 / 2–12 | 3–14 / 2–12 | ≥1 / ≥1 | 6 / 2 |
| 56 | `HI` | `hi` | 2 / 2 | 1–2 / 1–2 | 1–2 / 1–2 | 1–2 / 1–2 | 1–2 / 1–2 | 1–2 / 1–2 | ≥1 / ≥1 | 1 / 1 |
| 57 | `ASK` | `ask` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 58 | `REQ` | `req` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 59 | `INF` | `inf` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 60 | `PRO` | `pro` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 61 | `ACC` | `acc` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 62 | `REJ` | `rej` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 63 | `ACK` | `ack` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 64 | `DONE` | `done` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 65 | `ERR` | `err` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 66 | `CAN` | `can` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 67 | `DEF` | `def` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 68 | `BYE` | `bye` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 69 | `REQ` | `Please` | 3 / 6 | 1–3 / 1–6 | 1–3 / 1–6 | 1–3 / 1–6 | 1–3 / 1–6 | 1–3 / 1–6 | ≥1 / ≥1 | 1 / 1 |
| 70 | `INF` | `Note:` | 3 / 5 | 1–3 / 2–5 | 1–3 / 2–5 | 1–3 / 2–5 | 1–3 / 2–5 | 1–3 / 2–5 | ≥1 / ≥1 | 1 / 2 |
| 71 | `DONE` | `Done:` | 4 / 5 | 1–4 / 2–5 | 1–4 / 2–5 | 1–4 / 2–5 | 1–4 / 2–5 | 1–4 / 2–5 | ≥1 / ≥1 | 1 / 2 |
| 72 | `ERR unknown_concept` | `Error: unknown concept` | 19 / 22 | 3–19 / 4–22 | 3–19 / 4–22 | 3–19 / 4–22 | 3–19 / 4–22 | 3–19 / 4–22 | ≥1 / ≥1 | 3 / 4 |
| 73 | `REJ` | `No` | 3 / 2 | 1–3 / 1–2 | 1–3 / 1–2 | 1–3 / 1–2 | 1–3 / 1–2 | 1–3 / 1–2 | ≥1 / ≥1 | 1 / 1 |
| 74 | `ACK` | `OK` | 3 / 2 | 1–3 / 1–2 | 1–3 / 1–2 | 1–3 / 1–2 | 1–3 / 1–2 | 1–3 / 1–2 | ≥1 / ≥1 | 1 / 1 |
| 75 | `REQ run test in feature-x REQ report fail to me due 17:00Z` | `Please run the tests on feature-x and report failures to me by 17:00 UTC.` | 58 / 73 | 17–58 / 19–73 | 17–56 / 19–71 | 19–58 / 21–73 | 19–58 / 21–73 | 17–58 / 19–73 | ≥7 / ≥7 | 17 / 19 |
| 76 | `DONE test in feature-x is fail n 3 INF fail is #test_login_timeout,#test_cache_eviction` | `Tests on feature-x: 3 failed: test_login_timeout, test_cache_eviction.` | 87 / 70 | 21–87 / 17–70 | 21–87 / 17–70 | 21–87 / 17–70 | 21–87 / 17–70 | 21–87 / 17–70 | ≥3 / ≥3 | 22 / 18 |
| 77 | `ASK fail of #test_login_timeout because ?` | `Why did test_login_timeout fail?` | 41 / 32 | 9–41 / 7–32 | 9–41 / 7–32 | 9–41 / 7–32 | 9–41 / 7–32 | 9–41 / 7–32 | ≥1 / ≥1 | 9 / 7 |
| 78 | `INF fail because (time of auth-service is 31s max 30s)` | `It failed because auth-service took 31 s; the limit is 30 s.` | 54 / 60 | 17–54 / 17–60 | 17–52 / 17–58 | 19–54 / 19–60 | 19–54 / 19–60 | 17–54 / 17–60 | ≥7 / ≥7 | 17 / 17 |
| 79 | `PRO meeting at 2026-12-23T15:00Z len=30min` | `Proposal: meet 2026-12-23 15:00 UTC for 30 min.` | 42 / 47 | 19–42 / 20–47 | 19–35 / 20–40 | 26–42 / 27–47 | 26–42 / 27–47 | 19–42 / 20–47 | ≥21 / ≥21 | 19 / 20 |
| 80 | `ɩ1 REQ run test in feature-x REQ report fail to me due 17:00Z \| id=m1` | `Please run the tests on feature-x and report failures to me by 17:00 UTC.` | 70 / 73 | 23–70 / 19–73 | 23–68 / 19–71 | 25–70 / 21–73 | 25–70 / 21–73 | 23–70 / 19–73 | ≥10 / ≥7 | 24 / 19 |

#### Counts at after a space (cell = IOTA form / comparison form; a–b = rigorous interval; a alone = exact)

| # | IOTA-1 form | comparison form | bytes | o200k | cl100k (Llama 3 pre-tokens) | Qwen2.5/3 | Mistral Tekken | DeepSeek-V3 | Gemma 3 / Gemini 2.0 (lower bound) | o200k ESTIMATE |
|---|---|---|---|---|---|---|---|---|---|---|
| 1 | ` ɩ1 REQ run test` | ` REQ run test` | 17 / 13 | 5–17 / 3–13 | 5–17 / 3–13 | 5–17 / 3–13 | 5–17 / 3–13 | 5–17 / 3–13 | ≥3 / ≥1 | 7 / 3 |
| 2 | ` DONE pr 4812 \| id=m3 re=m2` | ` DONE pr 4812` | 27 / 13 | 12–27 / 5–13 | 12–25 / 5–11 | 14–27 / 7–13 | 14–27 / 7–13 | 12–27 / 5–13 | ≥9 / ≥5 | 12 / 5 |
| 3 | ` DONE pr 4812 \| v=1.0.0-alpha.2 reg=core@1` | ` DONE pr 4812` | 42 / 13 | 20–42 / 5–13 | 20–40 / 5–11 | 22–42 / 7–13 | 22–42 / 7–13 | 20–42 / 5–13 | ≥15 / ≥5 | 21 / 5 |
| 4 | ` id=m3` | ` id m3` | 6 / 6 | 3–6 / 3–6 | 3–6 / 3–6 | 3–6 / 3–6 | 3–6 / 3–6 | 3–6 / 3–6 | ≥2 / ≥2 | 3 / 3 |
| 5 | ` 1.0.0-alpha.2` | ` 1.0a2` | 14 / 6 | 9–14 / 6 | 9–14 / 6 | 9–14 / 6 | 9–14 / 6 | 9–14 / 6 | ≥8 / ≥6 | 9 / 6 |
| 6 | ` core@1` | ` core1` | 7 / 6 | 3–7 / 2–6 | 3–7 / 2–6 | 3–7 / 2–6 | 3–7 / 2–6 | 3–7 / 2–6 | ≥2 / ≥2 | 3 / 2 |
| 7 | ` #test_token_refresh` | ` test_token_refresh` | 20 / 19 | 4–20 / 3–19 | 4–20 / 3–19 | 4–20 / 3–19 | 4–20 / 3–19 | 4–20 / 3–19 | ≥1 / ≥1 | 4 / 3 |
| 8 | ` test_token_refresh` | ` test token refresh` | 19 / 19 | 3–19 / 3–19 | 3–19 / 3–19 | 3–19 / 3–19 | 3–19 / 3–19 | 3–19 / 3–19 | ≥1 / ≥1 | 3 / 3 |
| 9 | ` returns_nov.csv` | ` #returns_nov.csv` | 16 / 17 | 3–16 / 4–17 | 3–16 / 4–17 | 3–16 / 4–17 | 3–16 / 4–17 | 3–16 / 4–17 | ≥1 / ≥1 | 3 / 4 |
| 10 | ` returns_nov` | ` returns-nov` | 12 / 12 | 2–12 / 2–12 | 2–12 / 2–12 | 2–12 / 2–12 | 2–12 / 2–12 | 2–12 / 2–12 | ≥1 / ≥1 | 2 / 2 |
| 11 | ` #test_login_timeout,#test_cache_eviction` | ` test_login_timeout, test_cache_eviction` | 41 / 40 | 8–41 / 7–40 | 8–41 / 7–40 | 8–41 / 7–40 | 8–41 / 7–40 | 8–41 / 7–40 | ≥1 / ≥1 | 9 / 8 |
| 12 | ` #test_login_timeout,#test_cache_eviction` | ` #test_login_timeout #test_cache_eviction` | 41 / 41 | 8–41 / 8–41 | 8–41 / 8–41 | 8–41 / 8–41 | 8–41 / 8–41 | 8–41 / 8–41 | ≥1 / ≥1 | 9 / 9 |
| 13 | ` 812ms` | ` 812 ms` | 6 / 7 | 3–6 / 3–7 | 3–4 / 3–5 | 5–6 / 5–7 | 5–6 / 5–7 | 3–6 / 3–7 | ≥5 / ≥5 | 3 / 3 |
| 14 | ` 812ms` | ` 0.812s` | 6 / 7 | 3–6 / 5–7 | 3–4 / 5 | 5–6 / 7 | 5–6 / 7 | 3–6 / 5–7 | ≥5 / ≥7 | 3 / 5 |
| 15 | ` 500ms` | ` 0.5s` | 6 / 5 | 3–6 / 5 | 3–4 / 5 | 5–6 / 5 | 5–6 / 5 | 3–6 / 5 | ≥5 / ≥5 | 3 / 5 |
| 16 | ` 31s` | ` 31 seconds` | 4 / 11 | 3–4 / 3–11 | 3 / 3–10 | 4 / 4–11 | 4 / 4–11 | 3–4 / 3–11 | ≥4 / ≥4 | 3 / 3 |
| 17 | ` 31s` | ` 31 s` | 4 / 5 | 3–4 / 3–5 | 3 / 3–4 | 4 / 4–5 | 4 / 4–5 | 3–4 / 3–5 | ≥4 / ≥4 | 3 / 3 |
| 18 | ` 23.45eur` | ` 23.45 EUR` | 9 / 10 | 5–9 / 5–10 | 5–7 / 5–8 | 7–9 / 7–10 | 7–9 / 7–10 | 5–9 / 5–10 | ≥7 / ≥7 | 5 / 5 |
| 19 | ` 23.45eur` | ` EUR 23.45` | 9 / 10 | 5–9 / 5–10 | 5–7 / 5–8 | 7–9 / 7–10 | 7–9 / 7–10 | 5–9 / 5–10 | ≥7 / ≥6 | 5 / 5 |
| 20 | ` 23.45eur` | ` €23.45` | 9 / 9 | 5–9 / 4–9 | 5–7 / 4–7 | 7–9 / 6–9 | 7–9 / 6–9 | 5–9 / 4–9 | ≥7 / ≥6 | 5 / 7 |
| 21 | ` 6.8%` | ` 6.8 percent` | 5 / 12 | 5 / 5–12 | 5 / 5–12 | 5 / 5–12 | 5 / 5–12 | 5 / 5–12 | ≥5 / ≥5 | 5 / 5 |
| 22 | ` 6.8%` | ` 6.8 %` | 5 / 6 | 5 / 5–6 | 5 / 5–6 | 5 / 5–6 | 5 / 5–6 | 5 / 5–6 | ≥5 / ≥5 | 5 / 5 |
| 23 | ` len=30min` | ` for 30 min` | 10 / 11 | 4–10 / 4–11 | 4–9 / 4–10 | 5–10 / 5–11 | 5–10 / 5–11 | 4–10 / 4–11 | ≥4 / ≥4 | 4 / 4 |
| 24 | ` 30min` | ` 30 min` | 6 / 7 | 3–6 / 3–7 | 3–5 / 3–6 | 4–6 / 4–7 | 4–6 / 4–7 | 3–6 / 3–7 | ≥4 / ≥4 | 3 / 3 |
| 25 | ` 2026-12-22T15:00Z` | ` 2026-12-22 15:00 UTC` | 18 / 21 | 12–18 / 12–21 | 12 / 12–15 | 18 / 18–21 | 18 / 18–21 | 12–18 / 12–21 | ≥18 / ≥18 | 12 / 12 |
| 26 | ` 2026-12-22T15:00Z` | ` 2026-12-22 15:00` | 18 / 17 | 12–18 / 11–17 | 12 / 11 | 18 / 17 | 18 / 17 | 12–18 / 11–17 | ≥18 / ≥17 | 12 / 11 |
| 27 | ` 2026-12-22T15:00Z` | ` 20261222T1500Z` | 18 / 15 | 12–18 / 8–15 | 12 / 8 | 18 / 15 | 18 / 15 | 12–18 / 8–15 | ≥18 / ≥15 | 12 / 8 |
| 28 | ` 2026-12-22T15:00Z` | ` Dec 22 15:00 UTC` | 18 / 17 | 12–18 / 8–17 | 12 / 8–14 | 18 / 11–17 | 18 / 11–17 | 12–18 / 8–17 | ≥18 / ≥10 | 12 / 8 |
| 29 | ` 17:00Z` | ` 17:00 UTC` | 7 / 10 | 5–7 / 5–10 | 5 / 5–8 | 7 / 7–10 | 7 / 7–10 | 5–7 / 5–10 | ≥7 / ≥7 | 5 / 5 |
| 30 | ` due 17:00Z` | ` by 17:00 UTC` | 11 / 13 | 6–11 / 6–13 | 6–9 / 6–11 | 8–11 / 8–13 | 8–11 / 8–13 | 6–11 / 6–13 | ≥7 / ≥7 | 6 / 6 |
| 31 | ` 17:00Z` | ` 5pm UTC` | 7 / 8 | 5–7 / 4–8 | 5 / 4–8 | 7 / 4–8 | 7 / 4–8 | 5–7 / 4–8 | ≥7 / ≥3 | 5 / 4 |
| 32 | ` 2026-12-21T09:00Z..12:00Z` | ` 2026-12-21 09:00-12:00` | 26 / 23 | 17–26 / 15–23 | 17–18 / 15 | 25–26 / 23 | 25–26 / 23 | 17–26 / 15–23 | ≥24 / ≥23 | 17 / 15 |
| 33 | ` 2026-12-21T09:00Z..12:00Z` | ` 2026-12-21T09:00Z..2026-12-21T12:00Z` | 26 / 37 | 17–26 / 24–37 | 17–18 / 24–25 | 25–26 / 36–37 | 25–26 / 36–37 | 17–26 / 24–37 | ≥24 / ≥35 | 17 / 24 |
| 34 | ` 09:00Z..12:00Z` | ` 09:00-12:00Z` | 15 / 13 | 10–15 / 9–13 | 10–11 / 9 | 14–15 / 13 | 14–15 / 13 | 10–15 / 9–13 | ≥13 / ≥13 | 10 / 9 |
| 35 | ` 09:00Z..12:00Z` | ` 9-12Z` | 15 / 6 | 10–15 / 5–6 | 10–11 / 5 | 14–15 / 6 | 14–15 / 6 | 10–15 / 5–6 | ≥13 / ≥6 | 10 / 5 |
| 36 | ` a,b,c` | ` a, b, c` | 6 / 8 | 3–6 / 5–8 | 3–6 / 5–8 | 3–6 / 5–8 | 3–6 / 5–8 | 3–6 / 5–8 | ≥1 / ≥1 | 3 / 5 |
| 37 | ` a,b,c` | ` a b c` | 6 / 6 | 3–6 / 3–6 | 3–6 / 3–6 | 3–6 / 3–6 | 3–6 / 3–6 | 3–6 / 3–6 | ≥1 / ≥1 | 3 / 3 |
| 38 | ` run,fix,create` | ` run, fix, create` | 15 / 17 | 3–15 / 5–17 | 3–15 / 5–17 | 3–15 / 5–17 | 3–15 / 5–17 | 3–15 / 5–17 | ≥1 / ≥1 | 6 / 6 |
| 39 | ` x.return_rate` | ` return_rate` | 14 / 12 | 3–14 / 2–12 | 3–14 / 2–12 | 3–14 / 2–12 | 3–14 / 2–12 | 3–14 / 2–12 | ≥1 / ≥1 | 3 / 2 |
| 40 | ` return_rate` | ` return rate` | 12 / 12 | 2–12 / 2–12 | 2–12 / 2–12 | 2–12 / 2–12 | 2–12 / 2–12 | 2–12 / 2–12 | ≥1 / ≥1 | 2 / 2 |
| 41 | ` x.return_rate` | ` return rate` | 14 / 12 | 3–14 / 2–12 | 3–14 / 2–12 | 3–14 / 2–12 | 3–14 / 2–12 | 3–14 / 2–12 | ≥1 / ≥1 | 3 / 2 |
| 42 | ` x.return_rate` | ` x.rr` | 14 / 5 | 3–14 / 2–5 | 3–14 / 2–5 | 3–14 / 2–5 | 3–14 / 2–5 | 3–14 / 2–5 | ≥1 / ≥1 | 3 / 2 |
| 43 | ` DEF x.return_rate "share of orders returned"` | ` return rate = share of orders returned` | 45 / 39 | 10–45 / 7–39 | 10–45 / 7–39 | 10–45 / 7–39 | 10–45 / 7–39 | 10–45 / 7–39 | ≥1 / ≥1 | 10 / 7 |
| 44 | ` total=214` | ` total 214` | 10 / 10 | 3–10 / 3–10 | 3–8 / 3–8 | 5–10 / 5–10 | 5–10 / 5–10 | 3–10 / 3–10 | ≥4 / ≥4 | 3 / 3 |
| 45 | ` total=214` | ` 214 total` | 10 / 10 | 3–10 / 3–10 | 3–8 / 3–8 | 5–10 / 5–10 | 5–10 / 5–10 | 3–10 / 3–10 | ≥4 / ≥5 | 3 / 3 |
| 46 | ` n 3` | ` count 3` | 4 / 8 | 3–4 / 3–8 | 3–4 / 3–8 | 3–4 / 3–8 | 3–4 / 3–8 | 3–4 / 3–8 | ≥2 / ≥2 | 3 / 3 |
| 47 | ` conf 0.9` | ` confidence 0.9` | 9 / 15 | 5–9 / 5–15 | 5–9 / 5–15 | 5–9 / 5–15 | 5–9 / 5–15 | 5–9 / 5–15 | ≥4 / ≥4 | 5 / 5 |
| 48 | ` pri high` | ` high priority` | 9 / 14 | 2–9 / 2–14 | 2–9 / 2–14 | 2–9 / 2–14 | 2–9 / 2–14 | 2–9 / 2–14 | ≥1 / ≥1 | 2 / 2 |
| 49 | ` +urgent` | ` urgent` | 8 / 7 | 2–8 / 1–7 | 2–8 / 1–7 | 2–8 / 1–7 | 2–8 / 1–7 | 2–8 / 1–7 | ≥1 / ≥1 | 2 / 1 |
| 50 | ` (time of payment-gateway is 812ms max 500ms)` | ` payment-gateway took 812 ms, limit 500 ms` | 45 / 42 | 14–45 / 11–42 | 14–41 / 11–38 | 18–45 / 15–42 | 18–45 / 15–42 | 14–45 / 11–42 | ≥9 / ≥9 | 14 / 11 |
| 51 | ` time of payment-gateway is 812ms max 500ms` | ` payment-gateway took 812 ms, limit 500 ms` | 43 / 42 | 12–43 / 11–42 | 12–39 / 11–38 | 16–43 / 15–42 | 16–43 / 15–42 | 12–43 / 11–42 | ≥9 / ≥9 | 12 / 11 |
| 52 | ` payment-gateway time 812ms max 500ms` | ` payment-gateway took 812 ms, limit 500 ms` | 37 / 42 | 10–37 / 11–42 | 10–33 / 11–38 | 14–37 / 15–42 | 14–37 / 15–42 | 10–37 / 11–42 | ≥9 / ≥9 | 10 / 11 |
| 53 | ` is fail` | ` failed` | 8 / 7 | 2–8 / 1–7 | 2–8 / 1–7 | 2–8 / 1–7 | 2–8 / 1–7 | 2–8 / 1–7 | ≥1 / ≥1 | 2 / 1 |
| 54 | ` fail of #test_login_timeout` | ` #test_login_timeout fail` | 28 / 25 | 6–28 / 5–25 | 6–28 / 5–25 | 6–28 / 5–25 | 6–28 / 5–25 | 6–28 / 5–25 | ≥1 / ≥1 | 6 / 5 |
| 55 | ` "report ready"` | ` report ready` | 15 / 13 | 4–15 / 2–13 | 4–15 / 2–13 | 4–15 / 2–13 | 4–15 / 2–13 | 4–15 / 2–13 | ≥1 / ≥1 | 4 / 2 |
| 56 | ` HI` | ` hi` | 3 / 3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | 1–3 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 57 | ` ASK` | ` ask` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 58 | ` REQ` | ` req` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 59 | ` INF` | ` inf` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 60 | ` PRO` | ` pro` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 61 | ` ACC` | ` acc` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 62 | ` REJ` | ` rej` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 63 | ` ACK` | ` ack` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 64 | ` DONE` | ` done` | 5 / 5 | 1–5 / 1–5 | 1–5 / 1–5 | 1–5 / 1–5 | 1–5 / 1–5 | 1–5 / 1–5 | ≥1 / ≥1 | 1 / 1 |
| 65 | ` ERR` | ` err` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 66 | ` CAN` | ` can` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 67 | ` DEF` | ` def` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 68 | ` BYE` | ` bye` | 4 / 4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | 1–4 / 1–4 | ≥1 / ≥1 | 1 / 1 |
| 69 | ` REQ` | ` Please` | 4 / 7 | 1–4 / 1–7 | 1–4 / 1–7 | 1–4 / 1–7 | 1–4 / 1–7 | 1–4 / 1–7 | ≥1 / ≥1 | 1 / 1 |
| 70 | ` INF` | ` Note:` | 4 / 6 | 1–4 / 2–6 | 1–4 / 2–6 | 1–4 / 2–6 | 1–4 / 2–6 | 1–4 / 2–6 | ≥1 / ≥1 | 1 / 2 |
| 71 | ` DONE` | ` Done:` | 5 / 6 | 1–5 / 2–6 | 1–5 / 2–6 | 1–5 / 2–6 | 1–5 / 2–6 | 1–5 / 2–6 | ≥1 / ≥1 | 1 / 2 |
| 72 | ` ERR unknown_concept` | ` Error: unknown concept` | 20 / 23 | 3–20 / 4–23 | 3–20 / 4–23 | 3–20 / 4–23 | 3–20 / 4–23 | 3–20 / 4–23 | ≥1 / ≥1 | 3 / 4 |
| 73 | ` REJ` | ` No` | 4 / 3 | 1–4 / 1–3 | 1–4 / 1–3 | 1–4 / 1–3 | 1–4 / 1–3 | 1–4 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 74 | ` ACK` | ` OK` | 4 / 3 | 1–4 / 1–3 | 1–4 / 1–3 | 1–4 / 1–3 | 1–4 / 1–3 | 1–4 / 1–3 | ≥1 / ≥1 | 1 / 1 |
| 75 | ` REQ run test in feature-x REQ report fail to me due 17:00Z` | ` Please run the tests on feature-x and report failures to me by 17:00 UTC.` | 59 / 74 | 17–59 / 19–74 | 17–57 / 19–72 | 19–59 / 21–74 | 19–59 / 21–74 | 17–59 / 19–74 | ≥7 / ≥7 | 17 / 19 |
| 76 | ` DONE test in feature-x is fail n 3 INF fail is #test_login_timeout,#test_cache_eviction` | ` Tests on feature-x: 3 failed: test_login_timeout, test_cache_eviction.` | 88 / 71 | 21–88 / 17–71 | 21–88 / 17–71 | 21–88 / 17–71 | 21–88 / 17–71 | 21–88 / 17–71 | ≥3 / ≥3 | 22 / 18 |
| 77 | ` ASK fail of #test_login_timeout because ?` | ` Why did test_login_timeout fail?` | 42 / 33 | 9–42 / 7–33 | 9–42 / 7–33 | 9–42 / 7–33 | 9–42 / 7–33 | 9–42 / 7–33 | ≥1 / ≥1 | 9 / 7 |
| 78 | ` INF fail because (time of auth-service is 31s max 30s)` | ` It failed because auth-service took 31 s; the limit is 30 s.` | 55 / 61 | 17–55 / 17–61 | 17–53 / 17–59 | 19–55 / 19–61 | 19–55 / 19–61 | 17–55 / 17–61 | ≥7 / ≥7 | 17 / 17 |
| 79 | ` PRO meeting at 2026-12-23T15:00Z len=30min` | ` Proposal: meet 2026-12-23 15:00 UTC for 30 min.` | 43 / 48 | 19–43 / 20–48 | 19–36 / 20–41 | 26–43 / 27–48 | 26–43 / 27–48 | 19–43 / 20–48 | ≥21 / ≥21 | 19 / 20 |
| 80 | ` ɩ1 REQ run test in feature-x REQ report fail to me due 17:00Z \| id=m1` | ` Please run the tests on feature-x and report failures to me by 17:00 UTC.` | 71 / 74 | 23–71 / 19–74 | 23–69 / 19–72 | 25–71 / 21–74 | 25–71 / 21–74 | 23–71 / 19–74 | ≥10 / ≥7 | 25 / 19 |

#### Differences (IOTA form minus comparison form)

| # | what | ctx | Δ pre-tokens o200k / cl100k / Qwen / Tekken / DeepSeek | proven Δ tokens o200k | cl100k | Qwen | Tekken | DeepSeek | o200k ESTIMATE Δ (ratio) | Δ bytes | verdict |
|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | marker vs nothing | start | 2 / 2 / 2 / 2 / 2 | 0..+6 | 0..+6 | 0..+6 | 0..+6 | 0..+6 | +3 (2.00) | 4 | needs vocabulary |
| 1 | marker vs nothing | space | 2 / 2 / 2 / 2 / 2 | +2..+4 | +2..+4 | +2..+4 | +2..+4 | +2..+4 | +4 (2.33) | 4 | IOTA dearer on all 5 (proven) |
| 2 | header vs nothing | start | 7 / 7 / 7 / 7 / 7 | +7..+14 | +7..+14 | +7..+14 | +7..+14 | +7..+14 | +7 (2.40) | 14 | IOTA dearer on all 5 (proven) |
| 2 | header vs nothing | space | 7 / 7 / 7 / 7 / 7 | +7..+14 | +7..+14 | +7..+14 | +7..+14 | +7..+14 | +7 (2.40) | 14 | IOTA dearer on all 5 (proven) |
| 3 | version header vs nothing | start | 15 / 15 / 15 / 15 / 15 | +15..+29 | +15..+29 | +15..+29 | +15..+29 | +15..+29 | +16 (4.20) | 29 | IOTA dearer on all 5 (proven) |
| 3 | version header vs nothing | space | 15 / 15 / 15 / 15 / 15 | +15..+29 | +15..+29 | +15..+29 | +15..+29 | +15..+29 | +16 (4.20) | 29 | IOTA dearer on all 5 (proven) |
| 4 | = vs space | start | 0 / 0 / 0 / 0 / 0 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | 0 (1.00) | 0 | needs vocabulary |
| 4 | = vs space | space | 0 / 0 / 0 / 0 / 0 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | 0 (1.00) | 0 | needs vocabulary |
| 5 | version spelling | start | 3 / 3 / 3 / 3 / 3 | +3..+8 | +3..+8 | +3..+8 | +3..+8 | +3..+8 | +3 (1.60) | 8 | IOTA dearer on all 5 (proven) |
| 5 | version spelling | space | 3 / 3 / 3 / 3 / 3 | +3..+8 | +3..+8 | +3..+8 | +3..+8 | +3..+8 | +3 (1.50) | 8 | IOTA dearer on all 5 (proven) |
| 6 | registry tag | start | 1 / 1 / 1 / 1 / 1 | +1 | +1 | +1 | +1 | +1 | +1 (1.50) | 1 | IOTA dearer on all 5 (proven) |
| 6 | registry tag | space | 1 / 1 / 1 / 1 / 1 | +1 | +1 | +1 | +1 | +1 | +1 (1.50) | 1 | IOTA dearer on all 5 (proven) |
| 7 | # prefix | start | 0 / 0 / 0 / 0 / 0 | -3..+4 | -3..+4 | -3..+4 | -3..+4 | -3..+4 | +1 (1.33) | 1 | needs vocabulary |
| 7 | # prefix | space | 1 / 1 / 1 / 1 / 1 | -3..+5 | -3..+5 | -3..+5 | -3..+5 | -3..+5 | +1 (1.33) | 1 | needs vocabulary |
| 8 | snake vs words | start | 0 / 0 / 0 / 0 / 0 | -12..+12 | -12..+12 | -12..+12 | -12..+12 | -12..+12 | 0 (1.00) | 0 | needs vocabulary |
| 8 | snake vs words | space | 0 / 0 / 0 / 0 / 0 | -12..+12 | -12..+12 | -12..+12 | -12..+12 | -12..+12 | 0 (1.00) | 0 | needs vocabulary |
| 9 | dotted file name | start | 0 / 0 / 0 / 0 / 0 | -7..+6 | -7..+6 | -7..+6 | -7..+6 | -7..+6 | -1 (0.75) | -1 | needs vocabulary |
| 9 | dotted file name | space | -1 / -1 / -1 / -1 / -1 | -8..+6 | -8..+6 | -8..+6 | -8..+6 | -8..+6 | -1 (0.75) | -1 | needs vocabulary |
| 10 | _ vs - | start | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 10 | _ vs - | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 11 | id list | start | 0 / 0 / 0 / 0 / 0 | -4..+5 | -4..+5 | -4..+5 | -4..+5 | -4..+5 | +1 (1.13) | 1 | needs vocabulary |
| 11 | id list | space | 1 / 1 / 1 / 1 / 1 | -7..+9 | -7..+9 | -7..+9 | -7..+9 | -7..+9 | +1 (1.13) | 1 | needs vocabulary |
| 12 | comma vs space list | start | 0 / 0 / 0 / 0 / 0 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | 0 (1.00) | 0 | needs vocabulary |
| 12 | comma vs space list | space | 0 / 0 / 0 / 0 / 0 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | 0 (1.00) | 0 | needs vocabulary |
| 13 | glued unit | start | 0 / 0 / 0 / 0 / 0 | -2..+1 | -2..+1 | -2..+1 | -2..+1 | -2..+1 | 0 (1.00) | -1 | needs vocabulary |
| 13 | glued unit | space | 0 / 0 / 0 / 0 / 0 | -2..+1 | -2..+1 | -2..+1 | -2..+1 | -2..+1 | 0 (1.00) | -1 | needs vocabulary |
| 14 | ms vs s | start | -2 / -2 / -2 / -2 / -2 | -2..-1 | -2..-1 | -2..-1 | -2..-1 | -2..-1 | -2 (0.50) | -1 | IOTA cheaper on all 5 (proven) |
| 14 | ms vs s | space | -2 / -2 / -2 / -2 / -2 | -2..-1 | -2..-1 | -2..-1 | -2..-1 | -2..-1 | -2 (0.60) | -1 | IOTA cheaper on all 5 (proven) |
| 15 | ms vs s | start | -2 / -2 / 0 / 0 / -2 | -2..+1 | -2..-1 | 0..+1 | 0..+1 | -2..+1 | -2 (0.50) | 1 | proven on some only |
| 15 | ms vs s | space | -2 / -2 / 0 / 0 / -2 | -2..+1 | -2..-1 | 0..+1 | 0..+1 | -2..+1 | -2 (0.60) | 1 | proven on some only |
| 16 | unit word | start | 0 / 0 / 0 / 0 / 0 | -7..0 | -7..0 | -7..0 | -7..0 | -7..0 | 0 (1.00) | -7 | needs vocabulary |
| 16 | unit word | space | 0 / 0 / 0 / 0 / 0 | -7..0 | -7..0 | -7..0 | -7..0 | -7..0 | 0 (1.00) | -7 | needs vocabulary |
| 17 | glued unit | start | 0 / 0 / 0 / 0 / 0 | -1..0 | -1..0 | -1..0 | -1..0 | -1..0 | 0 (1.00) | -1 | needs vocabulary |
| 17 | glued unit | space | 0 / 0 / 0 / 0 / 0 | -1..0 | -1..0 | -1..0 | -1..0 | -1..0 | 0 (1.00) | -1 | needs vocabulary |
| 18 | currency | start | 0 / 0 / 0 / 0 / 0 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | 0 (1.00) | -1 | needs vocabulary |
| 18 | currency | space | 0 / 0 / 0 / 0 / 0 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | 0 (1.00) | -1 | needs vocabulary |
| 19 | currency first | start | -1 / -1 / -1 / -1 / -1 | -3..+1 | -3..+1 | -3..+1 | -3..+1 | -3..+1 | -1 (0.80) | -1 | needs vocabulary |
| 19 | currency first | space | 0 / 0 / 0 / 0 / 0 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | 0 (1.00) | -1 | needs vocabulary |
| 20 | symbol | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2 (0.67) | 0 | needs vocabulary |
| 20 | symbol | space | 1 / 1 / 1 / 1 / 1 | -2..+3 | -2..+3 | -2..+3 | -2..+3 | -2..+3 | -2 (0.71) | 0 | needs vocabulary |
| 21 | percent word | start | 0 / 0 / 0 / 0 / 0 | -7..0 | -7..0 | -7..0 | -7..0 | -7..0 | 0 (1.00) | -7 | needs vocabulary |
| 21 | percent word | space | 0 / 0 / 0 / 0 / 0 | -7..0 | -7..0 | -7..0 | -7..0 | -7..0 | 0 (1.00) | -7 | needs vocabulary |
| 22 | spaced % | start | 0 / 0 / 0 / 0 / 0 | -1..0 | -1..0 | -1..0 | -1..0 | -1..0 | 0 (1.00) | -1 | needs vocabulary |
| 22 | spaced % | space | 0 / 0 / 0 / 0 / 0 | -1..0 | -1..0 | -1..0 | -1..0 | -1..0 | 0 (1.00) | -1 | needs vocabulary |
| 23 | duration | start | 0 / 0 / 0 / 0 / 0 | -5..+4 | -5..+4 | -5..+4 | -5..+4 | -5..+4 | 0 (1.00) | -1 | needs vocabulary |
| 23 | duration | space | 0 / 0 / 0 / 0 / 0 | -6..+5 | -6..+5 | -6..+5 | -6..+5 | -6..+5 | 0 (1.00) | -1 | needs vocabulary |
| 24 | glued unit | start | 0 / 0 / 0 / 0 / 0 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | 0 (1.00) | -1 | needs vocabulary |
| 24 | glued unit | space | 0 / 0 / 0 / 0 / 0 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | -3..+2 | 0 (1.00) | -1 | needs vocabulary |
| 25 | ISO vs UTC | start | 0 / 0 / 0 / 0 / 0 | -3..0 | -3..0 | -3..0 | -3..0 | -3..0 | 0 (1.00) | -3 | needs vocabulary |
| 25 | ISO vs UTC | space | 0 / 0 / 0 / 0 / 0 | -3..0 | -3..0 | -3..0 | -3..0 | -3..0 | 0 (1.00) | -3 | needs vocabulary |
| 26 | ISO vs no zone | start | 1 / 1 / 1 / 1 / 1 | +1 | +1 | +1 | +1 | +1 | +1 (1.10) | 1 | IOTA dearer on all 5 (proven) |
| 26 | ISO vs no zone | space | 1 / 1 / 1 / 1 / 1 | +1 | +1 | +1 | +1 | +1 | +1 (1.09) | 1 | IOTA dearer on all 5 (proven) |
| 27 | basic ISO | start | 4 / 4 / 3 / 3 / 4 | 0..+7 | +4 | +3 | +3 | 0..+7 | +4 (1.57) | 3 | proven on some only |
| 27 | basic ISO | space | 4 / 4 / 3 / 3 / 4 | 0..+7 | +4 | +3 | +3 | 0..+7 | +4 (1.50) | 3 | proven on some only |
| 28 | month name | start | 3 / 3 / 6 / 6 / 3 | -2..+6 | -2..+3 | +1..+6 | +1..+6 | -2..+6 | +3 (1.38) | 1 | proven on some only |
| 28 | month name | space | 4 / 4 / 7 / 7 / 4 | -2..+7 | -2..+4 | +1..+7 | +1..+7 | -2..+7 | +4 (1.50) | 1 | proven on some only |
| 29 | time zone | start | 0 / 0 / 0 / 0 / 0 | -3..0 | -3..0 | -3..0 | -3..0 | -3..0 | 0 (1.00) | -3 | needs vocabulary |
| 29 | time zone | space | 0 / 0 / 0 / 0 / 0 | -3..0 | -3..0 | -3..0 | -3..0 | -3..0 | 0 (1.00) | -3 | needs vocabulary |
| 30 | deadline | start | 0 / 0 / 0 / 0 / 0 | -4..+2 | -4..+2 | -4..+2 | -4..+2 | -4..+2 | 0 (1.00) | -2 | needs vocabulary |
| 30 | deadline | space | 0 / 0 / 0 / 0 / 0 | -5..+3 | -5..+3 | -5..+3 | -5..+3 | -5..+3 | 0 (1.00) | -2 | needs vocabulary |
| 31 | 12h clock | start | 1 / 1 / 3 / 3 / 1 | -3..+3 | -3..+1 | -1..+3 | -1..+3 | -3..+3 | +1 (1.33) | -1 | needs vocabulary |
| 31 | 12h clock | space | 1 / 1 / 3 / 3 / 1 | -3..+3 | -3..+1 | -1..+3 | -1..+3 | -3..+3 | +1 (1.25) | -1 | needs vocabulary |
| 32 | range | start | 2 / 2 / 2 / 2 / 2 | +2..+3 | +2..+3 | +2..+3 | +2..+3 | +2..+3 | +2 (1.14) | 3 | IOTA dearer on all 5 (proven) |
| 32 | range | space | 2 / 2 / 2 / 2 / 2 | +2..+3 | +2..+3 | +2..+3 | +2..+3 | +2..+3 | +2 (1.13) | 3 | IOTA dearer on all 5 (proven) |
| 33 | range, full end | start | -7 / -7 / -11 / -11 / -7 | -11..-7 | -7 | -11 | -11 | -11..-7 | -7 (0.70) | -11 | IOTA cheaper on all 5 (proven) |
| 33 | range, full end | space | -7 / -7 / -11 / -11 / -7 | -11..-7 | -7 | -11 | -11 | -11..-7 | -7 (0.71) | -11 | IOTA cheaper on all 5 (proven) |
| 34 | range sep | start | 1 / 1 / 1 / 1 / 1 | +1..+2 | +1..+2 | +1..+2 | +1..+2 | +1..+2 | +1 (1.13) | 2 | IOTA dearer on all 5 (proven) |
| 34 | range sep | space | 1 / 1 / 1 / 1 / 1 | +1..+2 | +1..+2 | +1..+2 | +1..+2 | +1..+2 | +1 (1.11) | 2 | IOTA dearer on all 5 (proven) |
| 35 | short range | start | 5 / 5 / 8 / 8 / 5 | +5..+9 | +5..+6 | +8..+9 | +8..+9 | +5..+9 | +5 (2.25) | 9 | IOTA dearer on all 5 (proven) |
| 35 | short range | space | 5 / 5 / 8 / 8 / 5 | +5..+9 | +5..+6 | +8..+9 | +8..+9 | +5..+9 | +5 (2.00) | 9 | IOTA dearer on all 5 (proven) |
| 36 | list comma-space | start | -2 / -2 / -2 / -2 / -2 | -4..0 | -4..0 | -4..0 | -4..0 | -4..0 | -2 (0.60) | -2 | needs vocabulary |
| 36 | list comma-space | space | -2 / -2 / -2 / -2 / -2 | -4..0 | -4..0 | -4..0 | -4..0 | -4..0 | -2 (0.60) | -2 | needs vocabulary |
| 37 | list spaces | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 37 | list spaces | space | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 38 | word list | start | -2 / -2 / -2 / -2 / -2 | -11..+7 | -11..+7 | -11..+7 | -11..+7 | -11..+7 | 0 (1.00) | -2 | needs vocabulary |
| 38 | word list | space | -2 / -2 / -2 / -2 / -2 | -11..+7 | -11..+7 | -11..+7 | -11..+7 | -11..+7 | 0 (1.00) | -2 | needs vocabulary |
| 39 | namespace | start | 1 / 1 / 1 / 1 / 1 | -4..+7 | -4..+7 | -4..+7 | -4..+7 | -4..+7 | +1 (1.50) | 2 | needs vocabulary |
| 39 | namespace | space | 1 / 1 / 1 / 1 / 1 | -5..+8 | -5..+8 | -5..+8 | -5..+8 | -5..+8 | +1 (1.50) | 2 | needs vocabulary |
| 40 | snake vs words | start | 0 / 0 / 0 / 0 / 0 | -4..+4 | -4..+4 | -4..+4 | -4..+4 | -4..+4 | 0 (1.00) | 0 | needs vocabulary |
| 40 | snake vs words | space | 0 / 0 / 0 / 0 / 0 | -4..+4 | -4..+4 | -4..+4 | -4..+4 | -4..+4 | 0 (1.00) | 0 | needs vocabulary |
| 41 | namespace vs words | start | 1 / 1 / 1 / 1 / 1 | -8..+11 | -8..+11 | -8..+11 | -8..+11 | -8..+11 | +1 (1.50) | 2 | needs vocabulary |
| 41 | namespace vs words | space | 1 / 1 / 1 / 1 / 1 | -9..+12 | -9..+12 | -9..+12 | -9..+12 | -9..+12 | +1 (1.50) | 2 | needs vocabulary |
| 42 | short alias | start | 1 / 1 / 1 / 1 / 1 | -1..+11 | -1..+11 | -1..+11 | -1..+11 | -1..+11 | +1 (1.50) | 9 | needs vocabulary |
| 42 | short alias | space | 1 / 1 / 1 / 1 / 1 | -1..+11 | -1..+11 | -1..+11 | -1..+11 | -1..+11 | +1 (1.50) | 9 | needs vocabulary |
| 43 | definition | start | 3 / 3 / 3 / 3 / 3 | -12..+21 | -12..+21 | -12..+21 | -12..+21 | -12..+21 | +3 (1.43) | 6 | needs vocabulary |
| 43 | definition | space | 3 / 3 / 3 / 3 / 3 | -13..+22 | -13..+22 | -13..+22 | -13..+22 | -13..+22 | +3 (1.43) | 6 | needs vocabulary |
| 44 | kv vs space | start | 0 / 0 / 0 / 0 / 0 | 0 | 0 | 0 | 0 | 0 | 0 (1.00) | 0 | equal on all 5 (proven) |
| 44 | kv vs space | space | 0 / 0 / 0 / 0 / 0 | 0 | 0 | 0 | 0 | 0 | 0 (1.00) | 0 | equal on all 5 (proven) |
| 45 | kv vs number first | start | 1 / 1 / 1 / 1 / 1 | -4..+5 | -4..+5 | -4..+5 | -4..+5 | -4..+5 | +1 (1.50) | 0 | needs vocabulary |
| 45 | kv vs number first | space | 0 / 0 / 0 / 0 / 0 | 0 | 0 | 0 | 0 | 0 | 0 (1.00) | 0 | equal on all 5 (proven) |
| 46 | role word | start | 0 / 0 / 0 / 0 / 0 | -4..0 | -4..0 | -4..0 | -4..0 | -4..0 | 0 (1.00) | -4 | needs vocabulary |
| 46 | role word | space | 0 / 0 / 0 / 0 / 0 | -5..+1 | -5..+1 | -5..+1 | -5..+1 | -5..+1 | 0 (1.00) | -4 | needs vocabulary |
| 47 | role word | start | 0 / 0 / 0 / 0 / 0 | -9..+3 | -9..+3 | -9..+3 | -9..+3 | -9..+3 | 0 (1.00) | -6 | needs vocabulary |
| 47 | role word | space | 0 / 0 / 0 / 0 / 0 | -10..+4 | -10..+4 | -10..+4 | -10..+4 | -10..+4 | 0 (1.00) | -6 | needs vocabulary |
| 48 | role word | start | 0 / 0 / 0 / 0 / 0 | -11..+6 | -11..+6 | -11..+6 | -11..+6 | -11..+6 | 0 (1.00) | -5 | needs vocabulary |
| 48 | role word | space | 0 / 0 / 0 / 0 / 0 | -8..+3 | -8..+3 | -8..+3 | -8..+3 | -8..+3 | 0 (1.00) | -5 | needs vocabulary |
| 49 | flag | start | 0 / 0 / 0 / 0 / 0 | -5..+6 | -5..+6 | -5..+6 | -5..+6 | -5..+6 | +1 (2.00) | 1 | needs vocabulary |
| 49 | flag | space | 1 / 1 / 1 / 1 / 1 | -5..+7 | -5..+7 | -5..+7 | -5..+7 | -5..+7 | +1 (2.00) | 1 | needs vocabulary |
| 50 | nested frame | start | 2 / 2 / 2 / 2 / 2 | -17..+22 | -17..+22 | -17..+22 | -17..+22 | -17..+22 | +2 (1.18) | 3 | needs vocabulary |
| 50 | nested frame | space | 3 / 3 / 3 / 3 / 3 | -10..+16 | -10..+16 | -10..+16 | -10..+16 | -10..+16 | +3 (1.27) | 3 | needs vocabulary |
| 51 | frame without parens | start | 1 / 1 / 1 / 1 / 1 | -18..+20 | -18..+20 | -18..+20 | -18..+20 | -18..+20 | +1 (1.09) | 1 | needs vocabulary |
| 51 | frame without parens | space | 1 / 1 / 1 / 1 / 1 | -12..+14 | -12..+14 | -12..+14 | -12..+14 | -12..+14 | +1 (1.09) | 1 | needs vocabulary |
| 52 | head-first frame | start | -1 / -1 / -1 / -1 / -1 | -14..+8 | -14..+8 | -14..+8 | -14..+8 | -14..+8 | -1 (0.91) | -5 | needs vocabulary |
| 52 | head-first frame | space | -1 / -1 / -1 / -1 / -1 | -14..+8 | -14..+8 | -14..+8 | -14..+8 | -14..+8 | -1 (0.91) | -5 | needs vocabulary |
| 53 | state | start | 1 / 1 / 1 / 1 / 1 | -4..+6 | -4..+6 | -4..+6 | -4..+6 | -4..+6 | +1 (2.00) | 1 | needs vocabulary |
| 53 | state | space | 1 / 1 / 1 / 1 / 1 | -5..+7 | -5..+7 | -5..+7 | -5..+7 | -5..+7 | +1 (2.00) | 1 | needs vocabulary |
| 54 | of-phrase | start | 2 / 2 / 2 / 2 / 2 | -6..+11 | -6..+11 | -6..+11 | -6..+11 | -6..+11 | +1 (1.20) | 3 | needs vocabulary |
| 54 | of-phrase | space | 1 / 1 / 1 / 1 / 1 | +1..+3 | +1..+3 | +1..+3 | +1..+3 | +1..+3 | +1 (1.20) | 3 | IOTA dearer on all 5 (proven) |
| 55 | quoted text | start | 1 / 1 / 1 / 1 / 1 | -4..+7 | -4..+7 | -4..+7 | -4..+7 | -4..+7 | +4 (3.00) | 2 | needs vocabulary |
| 55 | quoted text | space | 2 / 2 / 2 / 2 / 2 | -4..+8 | -4..+8 | -4..+8 | -4..+8 | -4..+8 | +2 (2.00) | 2 | needs vocabulary |
| 56 | case | start | 0 / 0 / 0 / 0 / 0 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | -1..+1 | 0 (1.00) | 0 | needs vocabulary |
| 56 | case | space | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 57 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 57 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 58 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 58 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 59 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 59 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 60 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 60 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 61 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 61 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 62 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 62 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 63 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 63 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 64 | case | start | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 64 | case | space | 0 / 0 / 0 / 0 / 0 | -4..+4 | -4..+4 | -4..+4 | -4..+4 | -4..+4 | 0 (1.00) | 0 | needs vocabulary |
| 65 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 65 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 66 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 66 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 67 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 67 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 68 | case | start | 0 / 0 / 0 / 0 / 0 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | -2..+2 | 0 (1.00) | 0 | needs vocabulary |
| 68 | case | space | 0 / 0 / 0 / 0 / 0 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | -3..+3 | 0 (1.00) | 0 | needs vocabulary |
| 69 | act vs English | start | 0 / 0 / 0 / 0 / 0 | -5..+2 | -5..+2 | -5..+2 | -5..+2 | -5..+2 | 0 (1.00) | -3 | needs vocabulary |
| 69 | act vs English | space | 0 / 0 / 0 / 0 / 0 | -6..+3 | -6..+3 | -6..+3 | -6..+3 | -6..+3 | 0 (1.00) | -3 | needs vocabulary |
| 70 | act vs English | start | -1 / -1 / -1 / -1 / -1 | -4..+1 | -4..+1 | -4..+1 | -4..+1 | -4..+1 | -1 (0.50) | -2 | needs vocabulary |
| 70 | act vs English | space | -1 / -1 / -1 / -1 / -1 | -5..+2 | -5..+2 | -5..+2 | -5..+2 | -5..+2 | -1 (0.50) | -2 | needs vocabulary |
| 71 | act vs English | start | -1 / -1 / -1 / -1 / -1 | -4..+2 | -4..+2 | -4..+2 | -4..+2 | -4..+2 | -1 (0.50) | -1 | needs vocabulary |
| 71 | act vs English | space | -1 / -1 / -1 / -1 / -1 | -5..+3 | -5..+3 | -5..+3 | -5..+3 | -5..+3 | -1 (0.50) | -1 | needs vocabulary |
| 72 | error | start | -1 / -1 / -1 / -1 / -1 | -12..+8 | -12..+8 | -12..+8 | -12..+8 | -12..+8 | -1 (0.75) | -3 | needs vocabulary |
| 72 | error | space | -1 / -1 / -1 / -1 / -1 | -13..+9 | -13..+9 | -13..+9 | -13..+9 | -13..+9 | -1 (0.75) | -3 | needs vocabulary |
| 73 | reject | start | 0 / 0 / 0 / 0 / 0 | -1..+2 | -1..+2 | -1..+2 | -1..+2 | -1..+2 | 0 (1.00) | 1 | needs vocabulary |
| 73 | reject | space | 0 / 0 / 0 / 0 / 0 | -2..+3 | -2..+3 | -2..+3 | -2..+3 | -2..+3 | 0 (1.00) | 1 | needs vocabulary |
| 74 | ack | start | 0 / 0 / 0 / 0 / 0 | -1..+2 | -1..+2 | -1..+2 | -1..+2 | -1..+2 | 0 (1.00) | 1 | needs vocabulary |
| 74 | ack | space | 0 / 0 / 0 / 0 / 0 | -2..+3 | -2..+3 | -2..+3 | -2..+3 | -2..+3 | 0 (1.00) | 1 | needs vocabulary |
| 75 | primer 1 | start | -2 / -2 / -2 / -2 / -2 | -33..+16 | -33..+16 | -33..+16 | -33..+16 | -33..+16 | -2 (0.89) | -15 | needs vocabulary |
| 75 | primer 1 | space | -2 / -2 / -2 / -2 / -2 | -34..+17 | -34..+17 | -34..+17 | -34..+17 | -34..+17 | -2 (0.89) | -15 | needs vocabulary |
| 76 | primer 2 | start | 4 / 4 / 4 / 4 / 4 | -12..+33 | -12..+33 | -12..+33 | -12..+33 | -12..+33 | +4 (1.22) | 17 | needs vocabulary |
| 76 | primer 2 | space | 4 / 4 / 4 / 4 / 4 | -13..+34 | -13..+34 | -13..+34 | -13..+34 | -13..+34 | +4 (1.22) | 17 | needs vocabulary |
| 77 | primer 3 | start | 2 / 2 / 2 / 2 / 2 | -7..+18 | -7..+18 | -7..+18 | -7..+18 | -7..+18 | +2 (1.29) | 9 | needs vocabulary |
| 77 | primer 3 | space | 2 / 2 / 2 / 2 / 2 | -8..+19 | -8..+19 | -8..+19 | -8..+19 | -8..+19 | +2 (1.29) | 9 | needs vocabulary |
| 78 | primer 4 | start | 0 / 0 / 0 / 0 / 0 | -21..+15 | -21..+15 | -21..+15 | -21..+15 | -21..+15 | 0 (1.00) | -6 | needs vocabulary |
| 78 | primer 4 | space | 0 / 0 / 0 / 0 / 0 | -22..+16 | -22..+16 | -22..+16 | -22..+16 | -22..+16 | 0 (1.00) | -6 | needs vocabulary |
| 79 | primer 5 | start | -1 / -1 / -1 / -1 / -1 | -21..+15 | -21..+15 | -21..+15 | -21..+15 | -21..+15 | -1 (0.95) | -5 | needs vocabulary |
| 79 | primer 5 | space | -1 / -1 / -1 / -1 / -1 | -22..+16 | -22..+16 | -22..+16 | -22..+16 | -22..+16 | -1 (0.95) | -5 | needs vocabulary |
| 80 | primer 1 + marker + id | start | 4 / 4 / 4 / 4 / 4 | -27..+28 | -27..+28 | -27..+28 | -27..+28 | -27..+28 | +5 (1.26) | -3 | needs vocabulary |
| 80 | primer 1 + marker + id | space | 4 / 4 / 4 / 4 / 4 | -28..+29 | -28..+29 | -28..+29 | -28..+29 | -28..+29 | +6 (1.32) | -3 | needs vocabulary |

#### Sample lines, totals (line start)

| metric | IOTA-1 | English | ratio |
|---|---|---|---|
| bytes | 352 | 355 | 0.99 |
| o200k pre-tokens (lower bound) | 106 | 99 | 1.07 |
| cl100k pre-tokens (lower bound) | 106 | 99 | 1.07 |
| qwen pre-tokens (lower bound) | 119 | 112 | 1.06 |
| tekken pre-tokens (lower bound) | 119 | 112 | 1.06 |
| deepseek pre-tokens (lower bound) | 106 | 99 | 1.07 |
| o200k ESTIMATE tokens | 108 | 100 | 1.08 |

## 3. Ranked forms: adopt and avoid

"Saving" is tokens per occurrence; the IOTA form minus the alternative, or the reverse where stated. **Proven** means the sign holds on all five byte-level BPE families (o200k, cl100k/Llama 3, Qwen, Tekken, DeepSeek-V3), derived from pre-tokenization without the vocabulary. **Estimate** means the o200k estimate rule in §0. The row numbers refer to the tables in §2.

### 3.1 Adopt (largest saving first)

| Rank | Choose | Instead of | Saving per occurrence | Consistency across tokenizers | Rows |
|---|---|---|---|---|---|
| 1 | no header (rely on "no re= answers the latest message") | ` \| v=1.0.0-alpha.2 reg=core@1` | **15 to 29** (estimate 16) | proven on all 5; Gemma/Gemini ≥10 | 3 |
| 2 | no header | ` \| id=m3 re=m2` | **7 to 14** (estimate 7) per message | proven on all 5; Gemma/Gemini ≥4 | 2 |
| 3 | one zone mark and no repeated date on a range end (`2026-12-21T09:00Z..12:00Z`) | a full end time `…..2026-12-21T12:00Z` | **7** on cl100k/Llama 3, **11** on Qwen/Tekken, 7 to 11 on o200k/DeepSeek | proven on all 5 | 33 |
| 4 | drop the `ɩ1` marker after HI (or altogether) | `ɩ1 ` on every line | **2 to 4** mid-line (estimate 3 to 4); `ɩ` is a 2-byte character that is probably not a common token | proven on all 5 mid-line; at line start the estimate is +3 | 1 |
| 5 | `fail` before its head, or no `of` (`#x fail`) | `fail of #x` | **1 to 3** mid-line | proven on all 5 mid-line | 54 |
| 6 | integer and small unit (`812ms`) | decimal and larger unit (`0.812s`) | **1 to 2** | proven on all 5 | 14 |
| 7 | `Z` as the zone | ` UTC` | 0 to 3 (estimate 0); `Z` is exactly 1 token, ` UTC` is at least 1 | never dearer, on all 5 | 25, 29 |
| 8 | lists with no space after the comma (`a,b,c`) | `a, b, c` | 0 to 4 (estimate 2 for short words); for `#id` lists the pre-token count is equal (`,#`+`test` vs `,`+` test`) | never dearer, on all 5 | 36, 12 |
| 9 | units glued on when the unit is one character (`31s`, `6.8%`) | `31 s`, `6.8 %` | 0 to 1 | never dearer, on all 5; estimate 0 | 17, 22 |
| 10 | when the time is on the hour and the format allows it: `9-12Z` | `09:00Z..12:00Z` | **5 to 9** (5 on o200k/cl100k/DeepSeek, 8 on Qwen/Tekken) | proven on all 5, but it would need a new value form, see the cautions | 35 |
| 11 | omit the date when the day is already given; give the time only (`15:00Z`) | a full ISO date each time | **7** on cl100k (exact: 11 vs 4), **11** on Qwen/Tekken (exact: 17 vs 6), ≥11 on Gemma/Gemini; estimate 7 on o200k | proven (digits and punctuation are exact) | computed separately with §6 |

### 3.2 Avoid (largest cost first)

| Rank | Avoid | Prefer | Cost per occurrence | Consistency | Rows |
|---|---|---|---|---|---|
| 1 | a version and registry header on every message | send it once in HI, or never | +15 to +29 | proven on all 5 | 3 |
| 2 | `id=`/`re=` on every message | only when replying out of order | +7 to +14 | proven on all 5 | 2 |
| 3 | long semver strings `1.0.0-alpha.2` | `1.0a2`, or nothing | +3 to +8 | proven on all 5 | 5 |
| 4 | `ɩ1` on every line | nothing after HI | +2 to +4 | proven on all 5 mid-line | 1 |
| 5 | digit-heavy literals on Qwen/Tekken/Gemini | fewer digits (leave out the year and seconds where context allows) | +1 per digit on single-digit tokenizers versus about +1 per 3 digits on OpenAI/Llama/DeepSeek | proven | 26–35 |
| 6 | `@` tags (`core@1`) | `core1` | +1 | proven on all 5 | 6 |
| 7 | the explicit `Z` when the zone is fixed by HI | a zone-less time, if the protocol fixes the zone | +1 (exact) | proven on all 5 | 26 |
| 8 | namespaced concept names `x.return_rate` | `return_rate` or a short alias | +1 pre-token per use (estimate +1); it also triggers the dotted-name validator conflict | the pre-token cost is the same on all 5; the token cost is not proven | 39, 41 |
| 9 | the `#` sigil on identifiers that already contain `_` or a digit | the bare identifier | estimate +1 per use (` #test` probably splits into ` #`+`test`); not proven | needs the vocabulary | 7, 11 |
| 10 | parentheses around nested frames | a flat frame | estimate +1 per frame (`(` merges into `(time`; `)` costs 1); not proven | needs the vocabulary | 50, 51 |
| 11 | JSON-quoted free text for short phrases | registry codes | estimate +2 per string (the two `"`); not proven | needs the vocabulary | 55 |
| 12 | `is fail` | `failed` / `fail` | estimate +1 | needs the vocabulary | 53 |

### 3.3 Neutral (choose for clarity, not for tokens)

* `total=214` vs `total 214`: **equal on all 5 (proven)**. Before a number, `=` costs exactly what the space would.
* `812ms` vs `812 ms`, `30min` vs `30 min`, `23.45eur` vs `23.45 EUR`: equal pre-token counts; the estimate is 0. Gluing saves 1 byte only.
* `id=m3` vs `id m3`, `a,b,c` vs `a b c`, `returns_nov` vs `returns-nov`, `test_token_refresh` vs `test token refresh`: equal pre-token counts; the estimate is 0.
* Upper- vs lower-case act words: equal pre-token counts, so the token difference depends **entirely on the vocabulary**. I could not measure it, and it is the most important open measurement (see §5).

### 3.4 Cautions

* Several cheaper forms (`9-12Z`, the basic ISO form `20261222T1500Z`, dropping `Z`) trade robustness for tokens. Models copy and parse extended ISO times reliably. Do not adopt a compact form without a copy-accuracy test.
* The basic ISO form `20261222T1500Z` is **3 to 4 tokens cheaper** than `2026-12-22T15:00Z` on cl100k, Qwen and Tekken (proven; o200k and DeepSeek are not decidable without the vocabulary). It is listed as an option only (row 27).
* Ranking is the same on every family wherever it depends only on spaces and punctuation. It differs only for digits: single-digit tokenizers (Qwen, Tekken, Gemma/Gemini) make every digit-saving change about 1.5 to 3 times more valuable.

## 4. A token-cheap style guide for IOTA-1 (15 rules)

1. **Send no header by default.** Put `v=` and `reg=` in HI only. Add `re=` only when answering something other than the latest message. Never send `id=` unless a later `re=` will cite it. *(Saves 7 to 29 per message, proven.)*
2. **Drop the `ɩ1` marker after the handshake**, and consider replacing it with an ASCII marker in v2; `ɩ` is a 2-byte non-ASCII letter. *(2 to 4 per line, proven mid-line.)*
3. **State the time zone once** (in HI, or with the first time). After that, either write `Z` once at the end of a range (`09:00..12:00Z`) or omit it. *(1 per time, exact.)*
4. **Never repeat the date in a range end.** Write `2026-12-21T09:00Z..12:00Z`, not the full end time. *(7 to 11, proven.)*
5. **Give the date once per conversation** and send later times as `15:00Z`. *(7 on cl100k, 11 on Qwen/Tekken, exact; at least 11 on Gemini 2.0.)*
6. **Prefer integer quantities with the smallest natural unit** (`812ms`, not `0.812s`), and as few digits as precision allows. *(1 to 2 tokens, proven.)*
7. **Write units however reads best.** Gluing (`812ms`) saves bytes, not tokens; keep it for parsing, not for cost.
8. **Use `key=value` freely before numbers.** It costs the same as a space (proven). Do not add `=` before words when a role word with a space will do.
9. **Write lists as `a,b,c` with no spaces.** This is never dearer, and up to 1 token cheaper per item for short codes.
10. **Use bare identifiers when they contain `_`, a digit, `-`, `.` or `/`.** Keep `#` only where an identifier would otherwise read as a registry code. *(Estimate: 1 per use.)* Settle the dotted-name rule so that the primer and the validator agree.
11. **Do not namespace session concepts in use** (`x.return_rate`). Declare a short name once with DEF and use the bare short name. *(1 per use; estimate.)*
12. **DEF a concept only if it will be used at least about 3 times.** A DEF line with a gloss costs about as much as the English phrase it replaces (row 43, estimate +3 over plain English).
13. **Use flat frames and head-first order** (`#x fail`, `svc time 812ms max 500ms`) rather than parentheses and `of`/`is` glue. *(1 to 3 tokens, partly proven.)*
14. **Avoid quoted free text** when a registry code exists. Each `"…"` adds about 2 tokens (estimate).
15. **Measure on the target model's own counter** (Claude `count_tokens`, Gemini `countTokens`) before fixing any rule that depends on letters rather than punctuation or digits. This applies especially to act-word case and the `#` sigil: o200k results do not transfer to Claude.

## 5. What I measured and what I could not

**Measured (computed locally and exactly; reproducible with §6):**
* Pre-tokenization of all 80 pairs, at line start and after a space, for o200k_base, cl100k_base (and therefore Llama 3, which uses the same pattern), Qwen2/2.5/3, Mistral Tekken and DeepSeek-V3.
* Proven lower and upper bounds on tokens for every form, and proven bounds on every pair difference.
* Exact token counts where all pre-tokens are single bytes or (cl100k only) digit groups of 3 or fewer. Examples: ISO timestamps and ranges on cl100k, Qwen and Tekken.
* Gemma 3 / Gemini 2.0 lower bounds, from the documented split-digits rule.
* UTF-8 byte counts.

**Not measured (could not do):**
* **Actual token counts on any tokenizer.** The vocabulary downloads were refused by the network proxy (`openaipublic.blob.core.windows.net`, `huggingface.co`), and installing tiktoken or HF tokenizers was not allowed. Every count not marked exact is an interval or a labelled estimate.
* **Anthropic Claude:** no API access to `count_tokens`, and the tokenizer is unpublished. There is no column; §1.3 gives the published evidence.
* **Google Gemini `countTokens`:** no API access. The Gemma 3 lower bound stands in for it, and only for Gemini 2.0 by its documented equivalence.
* **Llama 3 upper bounds:** I could not verify that Llama 3 keeps cl100k's digit tokens, so only its pre-token counts (identical to cl100k) are stated.
* **The DeepSeek-V3 pattern** was taken from a third-party transcription (tiktoken Rust crate), not from DeepSeek's own `tokenizer.json`.
* **Act-word case, the `#` sigil, `ɩ` and `..`**: whether each is a single token in each vocabulary. These are the key open questions.
* **Gemini 2.5/3, Llama 4, Claude Opus 5.5 tokenizer identity.**
* **Web searches:** the shared search budget ran out late in the work, so a few facts above (DeepSeek's original file, the Llama 3 vocabulary make-up) remain unverified.
* **Suggested follow-up (about 1 hour):** with network access to the vocab files, run the same 80 pairs through `tiktoken` (o200k, cl100k), HF `tokenizers` (Llama 3, Qwen, DeepSeek, Mistral Tekken, Gemma 3), Anthropic `count_tokens` (Opus 5.5) and Gemini `countTokens`. The §6 test list can be reused as is; only the counting function changes.


## 6. The scripts used, in full

Run with `node run.mjs` (Node 22, standard library only; no packages, no vocabulary files, no network). `pretok.mjs` holds the pre-tokenizers and the bound and estimate logic; `run.mjs` holds the 80-pair test set and prints §2.

### pretok.mjs

```javascript
// pretok.mjs -- rigorous pre-tokenizer bounds for IOTA-1 surface forms.
// Node >= 20, standard library only. No vocabulary files are used (they could not be downloaded here).
// For a byte-level BPE tokenizer, BPE never merges across pre-token boundaries, so
//   lower bound = number of pre-tokens, upper bound = sum over pre-tokens of min(bytes, known-single-token rule).
// Identical pre-tokens always encode identically, so a pair's difference is bounded using only the
// pre-tokens that the two forms do not share.

const C = "(?:'[sS]|'[tT]|'[rR][eE]|'[vV][eE]|'[mM]|'[lL][lL]|'[dD])"; // (?i:'s|'t|'re|'ve|'m|'ll|'d) expanded for JS
const UP = "[\\p{Lu}\\p{Lt}\\p{Lm}\\p{Lo}\\p{M}]", LO = "[\\p{Ll}\\p{Lm}\\p{Lo}\\p{M}]";
const PAT = {
  // tiktoken openai_public.py (o200k_base)
  o200k: `[^\\r\\n\\p{L}\\p{N}]?${UP}*${LO}+${C}?|[^\\r\\n\\p{L}\\p{N}]?${UP}+${LO}*${C}?|\\p{N}{1,3}| ?[^\\s\\p{L}\\p{N}]+[\\r\\n/]*|\\s*[\\r\\n]+|\\s+(?!\\S)|\\s+`,
  // tiktoken cl100k_base; Meta Llama 3 uses the same pattern
  cl100k: `${C}|[^\\r\\n\\p{L}\\p{N}]?\\p{L}+|\\p{N}{1,3}| ?[^\\s\\p{L}\\p{N}]+[\\r\\n]*|\\s*[\\r\\n]+|\\s+(?!\\S)|\\s+`,
  // Qwen2 / Qwen2.5 / Qwen3: cl100k pattern with single digits
  qwen: `${C}|[^\\r\\n\\p{L}\\p{N}]?\\p{L}+|\\p{N}| ?[^\\s\\p{L}\\p{N}]+[\\r\\n]*|\\s*[\\r\\n]+|\\s+(?!\\S)|\\s+`,
  // Mistral Tekken (tekken.json in mistral-common): o200k-like, no contractions, single digits
  tekken: `[^\\r\\n\\p{L}\\p{N}]?${UP}*${LO}+|[^\\r\\n\\p{L}\\p{N}]?${UP}+${LO}*|\\p{N}| ?[^\\s\\p{L}\\p{N}]+[\\r\\n/]*|\\s*[\\r\\n]+|\\s+(?!\\S)|\\s+`,
  // DeepSeek-V3 (as transcribed, leftmost-first, in the tiktoken Rust crate's DEEPSEEK_V3_PATTERN)
  deepseek: `\\p{N}{1,3}|[\\u4E00-\\u9FA5\\u3040-\\u309F\\u30A0-\\u30FF]+|[!-\\/:-@\\[-\`{-~][A-Za-z]+|[^\\r\\n\\p{L}\\p{P}\\p{S}]?[\\p{L}\\p{M}]+| ?[\\p{P}\\p{S}]+[\\r\\n]*|\\s*[\\r\\n]+|\\s+(?!\\S)|\\s+|[\\s\\S]`,
};
const RX = Object.fromEntries(Object.entries(PAT).map(([k, v]) => [k, new RegExp(v, "gu")]));
const bytes = s => Buffer.byteLength(s, "utf8");

export function pretok(name, s) {
  const out = []; let m; const rx = RX[name]; rx.lastIndex = 0; let pos = 0;
  while ((m = rx.exec(s)) !== null) {
    if (m.index !== pos) throw new Error(`gap in ${name} at ${pos}`);
    if (m[0].length === 0) throw new Error("empty match"); out.push(m[0]); pos = rx.lastIndex;
  }
  if (pos !== s.length) throw new Error(`unconsumed text in ${name}`);
  return out;
}
// Upper bound for one pre-token. Every single byte is a token in these byte-level vocabularies.
// cl100k_base has a token for every 1-, 2- and 3-digit string (Singh & Strouse 2024); applied to cl100k only.
function hiPiece(name, p) {
  if (name === "cl100k" && /^[0-9]{1,3}$/.test(p)) return 1;
  return bytes(p);
}
// Gemma 3 / Gemini 2.0 SentencePiece: "split digits" => every digit is its own piece and pieces never
// join a digit to a neighbour. Lower bound = digits + maximal non-digit runs. Upper bound = bytes (byte fallback).
function gemmaLo(s) { const d = (s.match(/[0-9]/g) || []).length; const r = s.split(/[0-9]/).filter(x => x.length).length; return d + r; }

// ESTIMATE for o200k only (NOT a measurement): rules written down in the report.
const COMMON = new Set(("run test tests in report fail failed failures to me due done is of because time max min meeting at len id re reg core " +
 "ms eur percent total return rate returns took limit and the on by please it for meet tests why did proposal count by priority high " +
 "confidence error unknown concept no ok note urgent sure seconds s a b c x n v hi ask req inf pro acc rej ack err can def bye " +
 "with from about if before after per prog pri conf eta via as UTC EUR Done Error Note Please No OK Tests It Why Proposal FYI " +
 "alpha service auth gateway payment feature cache login timeout token refresh nov csv region figures share orders returned " +
 "HI ASK REQ INF PRO ACC REJ ACK DONE ERR CAN DEF BYE ready Dec pm min").split(" "));
function estPiece(p) {
  if (bytes(p) === 1) return 1;
  if (/^[0-9]{1,3}$/.test(p)) return 1;
  const m = /^([ ._\-(]?)([#@+=:,\/]?)([A-Za-z]+)$/.exec(p);
  if (m) {
    const w = m[3];
    const extra = (m[2] && w.length > 1) ? 1 : 0; // a rarer prefix (#, @, +, =, :, ",", /) is assumed to cost its own token
    if (COMMON.has(w) || (COMMON.has(w.toLowerCase()) && w === w.toLowerCase())) return 1 + extra;
    return Math.max(1, Math.ceil(w.length / 4)) + extra;
  }
  if (/^ ?[!-\/:-@\[-`{-~]{1,2}$/.test(p)) return 1; // short ASCII punctuation runs
  if (/^[\x00-\x7f]+$/.test(p)) return Math.ceil(bytes(p) / 2);
  return bytes(p); // non-ASCII: assume byte-level worst case
}

export function measure(s) {
  const r = { bytes: bytes(s), chars: [...s].length };
  for (const n of Object.keys(PAT)) {
    const pt = pretok(n, s);
    r[n] = { pt, lo: pt.length, hi: pt.reduce((a, p) => a + hiPiece(n, p), 0) };
  }
  r.gemma = { lo: gemmaLo(s), hi: bytes(s) };
  r.o200kEst = r.o200k.pt.reduce((a, p) => a + estPiece(p), 0);
  return r;
}
// Rigorous bounds on (count(A) - count(B)) using only non-shared pre-tokens.
export function diffBounds(name, a, b) {
  const pa = pretok(name, a), pb = pretok(name, b);
  const cnt = new Map(); for (const p of pb) cnt.set(p, (cnt.get(p) || 0) + 1);
  const ua = []; for (const p of pa) { const c = cnt.get(p) || 0; if (c > 0) cnt.set(p, c - 1); else ua.push(p); }
  const ub = []; for (const [p, c] of cnt) for (let i = 0; i < c; i++) ub.push(p);
  const lo = x => x.length, hi = x => x.reduce((s, p) => s + hiPiece(name, p), 0);
  return { min: lo(ua) - hi(ub), max: hi(ua) - lo(ub), ua, ub };
}
```

### run.mjs

```javascript
// run.mjs -- builds the test set, prints Markdown tables. Usage: node run.mjs > out.md
import { measure, diffBounds } from "./pretok.mjs";
const P = [ // [group, IOTA-1 form, comparison form, note]
 ["marker","ɩ1 REQ run test","REQ run test","marker vs nothing"],
 ["header","DONE pr 4812 | id=m3 re=m2","DONE pr 4812","header vs nothing"],
 ["header","DONE pr 4812 | v=1.0.0-alpha.2 reg=core@1","DONE pr 4812","version header vs nothing"],
 ["header","id=m3","id m3","= vs space"],
 ["header","1.0.0-alpha.2","1.0a2","version spelling"],
 ["header","core@1","core1","registry tag"],
 ["ident","#test_token_refresh","test_token_refresh","# prefix"],
 ["ident","test_token_refresh","test token refresh","snake vs words"],
 ["ident","returns_nov.csv","#returns_nov.csv","dotted file name"],
 ["ident","returns_nov","returns-nov","_ vs -"],
 ["ident","#test_login_timeout,#test_cache_eviction","test_login_timeout, test_cache_eviction","id list"],
 ["ident","#test_login_timeout,#test_cache_eviction","#test_login_timeout #test_cache_eviction","comma vs space list"],
 ["qty","812ms","812 ms","glued unit"],
 ["qty","812ms","0.812s","ms vs s"],
 ["qty","500ms","0.5s","ms vs s"],
 ["qty","31s","31 seconds","unit word"],
 ["qty","31s","31 s","glued unit"],
 ["qty","23.45eur","23.45 EUR","currency"],
 ["qty","23.45eur","EUR 23.45","currency first"],
 ["qty","23.45eur","€23.45","symbol"],
 ["qty","6.8%","6.8 percent","percent word"],
 ["qty","6.8%","6.8 %","spaced %"],
 ["qty","len=30min","for 30 min","duration"],
 ["qty","30min","30 min","glued unit"],
 ["time","2026-12-22T15:00Z","2026-12-22 15:00 UTC","ISO vs UTC"],
 ["time","2026-12-22T15:00Z","2026-12-22 15:00","ISO vs no zone"],
 ["time","2026-12-22T15:00Z","20261222T1500Z","basic ISO"],
 ["time","2026-12-22T15:00Z","Dec 22 15:00 UTC","month name"],
 ["time","17:00Z","17:00 UTC","time zone"],
 ["time","due 17:00Z","by 17:00 UTC","deadline"],
 ["time","17:00Z","5pm UTC","12h clock"],
 ["range","2026-12-21T09:00Z..12:00Z","2026-12-21 09:00-12:00","range"],
 ["range","2026-12-21T09:00Z..12:00Z","2026-12-21T09:00Z..2026-12-21T12:00Z","range, full end"],
 ["range","09:00Z..12:00Z","09:00-12:00Z","range sep"],
 ["range","09:00Z..12:00Z","9-12Z","short range"],
 ["list","a,b,c","a, b, c","list comma-space"],
 ["list","a,b,c","a b c","list spaces"],
 ["list","run,fix,create","run, fix, create","word list"],
 ["concept","x.return_rate","return_rate","namespace"],
 ["concept","return_rate","return rate","snake vs words"],
 ["concept","x.return_rate","return rate","namespace vs words"],
 ["concept","x.return_rate","x.rr","short alias"],
 ["concept","DEF x.return_rate \"share of orders returned\"","return rate = share of orders returned","definition"],
 ["kv","total=214","total 214","kv vs space"],
 ["kv","total=214","214 total","kv vs number first"],
 ["kv","n 3","count 3","role word"],
 ["kv","conf 0.9","confidence 0.9","role word"],
 ["kv","pri high","high priority","role word"],
 ["kv","+urgent","urgent","flag"],
 ["frame","(time of payment-gateway is 812ms max 500ms)","payment-gateway took 812 ms, limit 500 ms","nested frame"],
 ["frame","time of payment-gateway is 812ms max 500ms","payment-gateway took 812 ms, limit 500 ms","frame without parens"],
 ["frame","payment-gateway time 812ms max 500ms","payment-gateway took 812 ms, limit 500 ms","head-first frame"],
 ["frame","is fail","failed","state"],
 ["frame","fail of #test_login_timeout","#test_login_timeout fail","of-phrase"],
 ["text","\"report ready\"","report ready","quoted text"],
 ["act","HI","hi","case"],["act","ASK","ask","case"],["act","REQ","req","case"],["act","INF","inf","case"],
 ["act","PRO","pro","case"],["act","ACC","acc","case"],["act","REJ","rej","case"],["act","ACK","ack","case"],
 ["act","DONE","done","case"],["act","ERR","err","case"],["act","CAN","can","case"],["act","DEF","def","case"],["act","BYE","bye","case"],
 ["act","REQ","Please","act vs English"],["act","INF","Note:","act vs English"],["act","DONE","Done:","act vs English"],
 ["act","ERR unknown_concept","Error: unknown concept","error"],["act","REJ","No","reject"],["act","ACK","OK","ack"],
 ["sample","REQ run test in feature-x REQ report fail to me due 17:00Z","Please run the tests on feature-x and report failures to me by 17:00 UTC.","primer 1"],
 ["sample","DONE test in feature-x is fail n 3 INF fail is #test_login_timeout,#test_cache_eviction","Tests on feature-x: 3 failed: test_login_timeout, test_cache_eviction.","primer 2"],
 ["sample","ASK fail of #test_login_timeout because ?","Why did test_login_timeout fail?","primer 3"],
 ["sample","INF fail because (time of auth-service is 31s max 30s)","It failed because auth-service took 31 s; the limit is 30 s.","primer 4"],
 ["sample","PRO meeting at 2026-12-23T15:00Z len=30min","Proposal: meet 2026-12-23 15:00 UTC for 30 min.","primer 5"],
 ["sample","ɩ1 REQ run test in feature-x REQ report fail to me due 17:00Z | id=m1","Please run the tests on feature-x and report failures to me by 17:00 UTC.","primer 1 + marker + id"],
];
const T = ["o200k","cl100k","qwen","tekken","deepseek","gemma"];
const iv = r => r.lo === r.hi ? `${r.lo}` : `${r.lo}–${r.hi}`;
const esc = s => s.replace(/\|/g, "\\|");
const code = s => s === "" ? "(nothing)" : "`" + esc(s) + "`";
const ctxs = [["line start", s => s], ["after a space", s => (s === "" ? "" : " " + s)]];
console.log(`pairs: ${P.length}\n`);
// Table 1: one row per pair and context; each cell is IOTA form / comparison form.
for (const [cn, f] of ctxs) {
  console.log(`\n#### Counts at ${cn} (cell = IOTA form / comparison form; a–b = rigorous interval; a alone = exact)\n`);
  console.log("| # | IOTA-1 form | comparison form | bytes | o200k | cl100k (Llama 3 pre-tokens) | Qwen2.5/3 | Mistral Tekken | DeepSeek-V3 | Gemma 3 / Gemini 2.0 (lower bound) | o200k ESTIMATE |");
  console.log("|---|---|---|---|---|---|---|---|---|---|---|");
  P.forEach(([g, a, b], i) => {
    const A = measure(f(a)), B = measure(f(b));
    const c = t => `${iv(A[t])} / ${iv(B[t])}`;
    console.log(`| ${i+1} | ${code(f(a))} | ${code(f(b))} | ${A.bytes} / ${B.bytes} | ${c("o200k")} | ${c("cl100k")} | ${c("qwen")} | ${c("tekken")} | ${c("deepseek")} | ≥${A.gemma.lo} / ≥${B.gemma.lo} | ${A.o200kEst} / ${B.o200kEst} |`);
  });
}
// Table 2: pair differences (IOTA minus comparison), rigorous intervals from non-shared pre-tokens
console.log("\n#### Differences (IOTA form minus comparison form)\n");
console.log("| # | what | ctx | Δ pre-tokens o200k / cl100k / Qwen / Tekken / DeepSeek | proven Δ tokens o200k | cl100k | Qwen | Tekken | DeepSeek | o200k ESTIMATE Δ (ratio) | Δ bytes | verdict |");
console.log("|---|---|---|---|---|---|---|---|---|---|---|---|");
const fmt = d => d.min === d.max ? `${d.min>0?"+":""}${d.min}` : `${d.min>0?"+":""}${d.min}..${d.max>0?"+":""}${d.max}`;
P.forEach(([g, a, b, note], i) => { for (const [cn, f] of ctxs) {
  const A = f(a), B = f(b); const ds = T.slice(0,5).map(t => diffBounds(t, A, B));
  const mA = measure(A), mB = measure(B);
  const dpt = T.slice(0,5).map(t => mA[t].lo - mB[t].lo).join(" / ");
  const ea = mA.o200kEst, eb = mB.o200kEst;
  const allNeg = ds.every(d => d.max < 0), allPos = ds.every(d => d.min > 0), allZero = ds.every(d => d.min===0 && d.max===0);
  const verdict = allNeg ? "IOTA cheaper on all 5 (proven)" : allPos ? "IOTA dearer on all 5 (proven)" : allZero ? "equal on all 5 (proven)" :
    (ds.some(d => d.max < 0) || ds.some(d => d.min > 0)) ? "proven on some only" : "needs vocabulary";
  console.log(`| ${i+1} | ${note} | ${cn==="line start"?"start":"space"} | ${dpt} | ${ds.map(fmt).join(" | ")} | ${ea-eb>0?"+":""}${ea-eb} (${eb? (ea/eb).toFixed(2):"–"}) | ${Buffer.byteLength(A)-Buffer.byteLength(B)} | ${verdict} |`);
}});
// Aggregate over the six sample lines
const S = P.filter(p => p[0] === "sample");
const sum = (arr, k, t) => arr.reduce((acc, p) => { const m = measure(p[k]); return acc + (t === "bytes" ? m.bytes : t === "est" ? m.o200kEst : m[t].lo); }, 0);
console.log("\n#### Sample lines, totals (line start)\n");
console.log("| metric | IOTA-1 | English | ratio |\n|---|---|---|---|");
for (const t of ["bytes","o200k","cl100k","qwen","tekken","deepseek","est"]) {
  const a = sum(S,1,t), b = sum(S,2,t);
  console.log(`| ${t==="est"?"o200k ESTIMATE tokens":t==="bytes"?"bytes":t+" pre-tokens (lower bound)"} | ${a} | ${b} | ${(a/b).toFixed(2)} |`);
}
```

## 7. References (all opened during this work)

1. tiktoken `openai_public.py` (regex patterns and special tokens), mirror: https://glama.ai/mcp/servers/@bitgeese/sequential-questioning/blob/83c08ab6746811252b067d06d1be5d1835f57d11/tmp_packages/tiktoken_ext/openai_public.py
2. bpe-openai crate source (o200k/cl100k patterns): https://docs.rs/bpe-openai/0.2.1/src/bpe_openai/lib.rs.html
3. tiktoken Rust crate, `encoding.rs` (Llama 3, Qwen2, DeepSeek-V3, Mistral patterns and vocab sizes): https://docs.rs/crate/tiktoken/3.5.1/source/src/encoding.rs
4. tiktoken Rust crate, `pretokenize.rs` (digit rules per family): https://docs.rs/crate/tiktoken/3.5.1/source/src/pretokenize.rs
5. Raschka, Llama 3.2 tokenizer.py (Llama 3 regex): https://huggingface.co/rasbt/llama-3.2-from-scratch/raw/refs%2Fpr%2F6/tokenizer.py
6. Qwen2 tokenizer (PRETOKENIZE_REGEX): https://huggingface.co/nvidia/Eagle2-1B/raw/main/tokenization_qwen2.py
7. Mistral-Small-3.1 discussion: Tekken regex in tekken.json vs tokenizer.json: https://huggingface.co/mistralai/Mistral-Small-3.1-24B-Instruct-2503/discussions/84
8. Mistral docs, tokenization (Tekken is tiktoken-based): https://docs.mistral.ai/guides/tokenization/
9. splintr pretrained.rs (Tekken: no contractions, single digits; Gemma has no regex pre-tokenizer): https://docs.rs/crate/splintr/latest/source/src/core/pretrained.rs
10. Gemma 3 Technical Report (same tokenizer as Gemini 2.0; split digits; 262k): https://arxiv.org/html/2503.19786
11. Singh & Strouse, "Tokenization counts: the impact of tokenization on arithmetic in frontier LLMs" (cl100k has all 1–3 digit tokens; left-to-right chunking): https://arxiv.org/html/2402.14903v1
12. Simon Willison, "Claude Token Counter, now with model comparisons" (Opus 4.7 vs 4.6; Anthropic's 1.0–1.35x): https://simonwillison.net/2026/Apr/20/claude-token-counts/
13. OpenRouter, "Opus 4.7's New Tokenizer: What It Actually Costs": https://openrouter.ai/blog/insights/opus-47-tokenizer-analysis/
14. tiktoken repository (README; encoders): https://github.com/OpenAI/tiktoken
