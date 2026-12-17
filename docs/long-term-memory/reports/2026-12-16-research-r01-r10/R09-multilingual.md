# **JAI-R09: Token Cost Across Languages and IOTA-1 as an Interlingua**

## **1\. Summary**

IOTA-1 should not be positioned primarily as a universal multilingual token-saver; it should be positioned as an exact, grammar-constrainable, JSON-replacing interlingua whose token economics win selectively. Because the offline execution environment lacked network access and BPE binary vocabularies (tiktoken, transformers, sentencepiece), exact character, UTF-8 byte, literal-share, and official pre-tokenizer lower-bound counts were **measured** in Python across o200k\_base, cl100k\_base, Llama-3.1, and Qwen2.5/Qwen3  
1  
, while per-message BPE totals are **inferred** via calibration to **measured** 2023–2026 parallel-corpus premiums  
1  
.  
Three numbers govern positioning:

1. **43.6% invariant ASCII literal share** (**measured** in English bytes) halves operational premiums—leaving current IOTA-1 saving just **10.9%–24.4%** on o200k\_base and **\-0.9%** against Chinese on Qwen2.5/Qwen3, yet **58.2%–64.4%** on Hindi in Qwen2.5/Qwen3 and cl100k\_base (**inference**)  
2. 1  
3. .  
4. **14.2 tokens/message** (**inference** from **measured** Claude Opus 5.5 cached pricing) is the break-even for a 1,700-token primer—missed in **21 of 24** pairs  
5. 1  
6. .  
7. **91.2% English-bound switching** (**measured**, BabelArena) and **41.5%–60.5%** base Argument Language Consistency show IOTA-1 wins on exactness—if JustAnIota adds constrained decoding, shrinks the primer to ≤600 tokens, and cuts syntax \~18%  
8. 1  
9. .

## **2\. Findings**

### **2.1 Verification of Project Context, Methodology, and Measurement Boundary**

Verification of the products and artifacts named in the brief confirms that both JustAnIota's IOTA-1 tooling and Anthropic's Claude Opus 5.5 are active 2026 releases. Live site inspection confirms that JustAnIota.com (with short domain ɩ.com / xn--8na.com redirecting to it, site version 1.4.0, document JAI-IMPL-0038) is the canonical host for IOTA-1 specifications under /iota-1/, the core@1 registry, L1 schema validation, and a browser-based bidirectional converter (JAI-TOOL-0021) supporting en-US and zh-CN locales and reverse English glosses, while UAIX.org holds the separate UAI-1 protocol boundary (**measured**)  
8  
. Public tool surfaces on /tools/encoder/ display JSON envelopes (jai.iota-1.message.v1) and visible-token/PUA preview notation (such as IOTA1:?REV+HREV+VALR+REL\!) alongside /iota-1/ line-format documentation (**measured**)  
8  
; the full 263-entry core@1 Chinese gloss table could not be fetched directly and is treated as **reported** from the brief. Separately, Anthropic's Claude Opus 5.5 (claude-opus-5-5) is verified from official documentation as an active model released September 22, 2026, with a 1M-token context window, 128K max output, always-on adaptive thinking (default medium effort), a 512-token cacheable prompt minimum, and list API pricing of \$4/MTok input, \$20/MTok output, \$5/MTok 5-minute cache write, \$8/MTok 1-hour cache write, and \$0.20/MTok cache read (**measured**)  
5  
. By contrast, the brief's internal 25-message benchmark (64% fewer tokens than minified JSON) and 2026-12-16 Opus 5.5 agent-to-agent conversations (15/15 IOTA-1 task completion vs. 13/15 English; \+7.5% to \+116% higher IOTA-1 token usage; 19/84 invalid lines) could not be independently re-executed and are treated strictly as **reported** baselines.  
A plain methodological disclosure is necessary regarding token counting. The offline Python 3.11.8 execution environment lacked external network connectivity and had no installed tokenizer libraries (tiktoken, transformers, tokenizers, sentencepiece, and huggingface\_hub were absent, and no .tiktoken or tokenizer.json BPE merge files existed on disk) (**measured**)  
1  
. Rather than guessing unverified BPE merge outcomes, the analysis script executed for this study strictly separates directly **measured** deterministic quantities from calibrated analytical **inferences**.  
In the **measured** tier, all 10 English messages were translated into concise, operational agent-style Chinese (zh-CN), Japanese (ja), Spanish (es), German (de), Hindi (hi), and Arabic (ar), with automated Python assertions verifying 100% verbatim preservation of every name, branch/test identifier, number, timestamp, unit, and URL  
1  
. The script directly measured character counts, UTF-8 byte lengths, UTF-16 code units, invariant-literal byte shares, and exact **pre-tokenizer chunk counts** using the verbatim official pat\_str / PRETOKENIZE\_REGEX definitions from four named tokenizer families (**measured**)  
1  
: OpenAI o200k\_base (tiktoken v0.14.0; 200,019 tokens; GPT-4o, GPT-4.1, GPT-5, o1, o3)  
12  
, OpenAI cl100k\_base (tiktoken v0.14.0; 100,277 slots through ID 100,276; GPT-3.5, GPT-4)  
12  
, Meta Llama-3.1 (meta-llama/llama3 tiktoken BPE; 128,256 tokens; shared across Llama 3/3.1/3.2/3.3)  
13  
, and Alibaba Qwen2.5/Qwen3 (Qwen/Qwen2.5-7B-Instruct and Qwen/Qwen3-8B; 151,643 regular tokens, 151,665–151,669 total entries padded to 151,936, identical cross-language fertility in independent testing)  
19  
, alongside a fifth diagnostic pass using the Qwen3.6/Qwen3.8 combining-mark (\\p{M}) regex revision  
14  
. Because BPE merges never cross pre-tokenizer boundaries, the pre-tokenizer chunk count—verified 100% lossless across all 90 message-format strings—forms an exact lower bound on BPE token count for every message (**measured**)  
1  
.  
In the **inferred** tier, each English message is partitioned into invariant ASCII literals and translatable prose. ASCII chunk splits for English, IOTA-1, and minified JSON are calibrated on official pre-tokenizer outputs and anchored against the brief's **reported** o200k\_base measurement: the model independently yields **11 tokens** for 2026-12-22T14:00Z, matching the brief's 11-token count exactly (**inference**)  
1  
. Non-English token counts are then modeled by scaling only the translatable prose subtotal by primary-source **measured** parallel-corpus premiums (![][image1] from FLORES+, NTREX-128, and FLORES-200) while enforcing each message's directly measured pre-tokenizer chunk count as a hard floor:  
![][image2]  
Appendix B provides both the executed offline Python script and a 35-line online verification script for exact tiktoken and Hugging Face AutoTokenizer runs on any connected machine.  
Exact pre-tokenization alone exposes two structural mechanisms that govern multilingual token costs before a single BPE merge executes (**measured**)  
1  
. First, OpenAI's o200k\_base includes Unicode combining marks (\\p{M}) inside its word regex, keeping Devanagari vowel signs (*matras*) and *virama* attached to their base consonants, whereas cl100k\_base, Llama-3.1, and Qwen2.5/Qwen3 omit \\p{M}, forcing the regex to shatter Hindi words at every combining mark  
12  
. Across the 10 messages, Hindi's exact pre-tokenizer lower bound jumps from **186 chunks** on o200k\_base to **267 chunks** on cl100k\_base/Llama-3.1 (+43.5%) and **299 chunks** on Qwen2.5/Qwen3 (+60.8%)—floors that already exceed IOTA-1's full modeled totals (181 and 213\) (**measured** floor vs. **inferred** IOTA-1 total)  
1  
. Adding \\p{M} (as in Qwen3.6/Qwen3.8 checkpoints) cuts Hindi's Qwen floor from 299 to **218 chunks** (-27.1%) and Arabic's from 209 to 205 chunks; notably, a transformers v5.17.0 bug silently discarded \\p{M} when loading via AutoTokenizer, inflating Hindi samples by \+67%, Thai by \+75%, and diacritized Arabic by \+50% (**measured** by source)  
1  
.  
Second, whereas o200k\_base, cl100k\_base, and Llama-3.1 group up to three consecutive digits (\\p{N}{1,3}), Qwen2.5 and Qwen3 match only a single digit (\\p{N})  
12  
. Because operational agent messages are dense with versions, counts, latencies, and ISO timestamps, IOTA-1's exact pre-tokenizer floor jumps from **174 chunks** on o200k\_base/cl100k\_base/Llama-3.1 to **206 chunks** on Qwen2.5/Qwen3 (+18.4%) (**measured**)  
1  
. A single ISO date-time range (2026-12-22T14:00Z..17:00Z) expands from **16 tokens** on o200k\_base/cl100k\_base/Llama-3.1 to **24 tokens** on Qwen2.5/Qwen3 (+50.0%) (**inference** from exact pre-tokenization)  
1  
.

### **2.2 Token Counts, Pre-Tokenizer Lower Bounds, and Language Ratios Across Four Tokenizers**

The central quantitative finding across the 10-message suite is the **literal-dilution effect**. Across the 10 English messages, invariant ASCII literals (release-2.4, test\_checkout\_total, test\_token\_refresh, payment-gateway, 812 ms, 500 ms, PR-1187, Ana, Ben, 2026-12-22, 14:00-17:00 UTC, returns\_nov.csv, https\://reports.example.com/r/7781, 48213, 6.8%) account for **261 of 598 UTF-8 bytes (43.6%)** (**measured**)  
1  
. In the translated messages, those identical 261 bytes still account for **41.4%** of Chinese, **38.2%** of Spanish, **38.0%** of German, **33.9%** of Japanese, **31.0%** of Arabic, and **22.1%** of Hindi UTF-8 bytes (**measured**)  
1  
. Because invariant identifiers, numbers, timestamps, and URLs tokenize identically across languages, they act as a fixed floor that roughly halves operational non-English token premiums relative to pure-prose parallel corpora.  
![][image3]  
Table 1 summarizes the 10-message totals across all four tokenizers, pairing **measured** exact byte counts and pre-tokenizer lower bounds with **inferred** calibrated BPE totals, ratios to English and IOTA-1, and IOTA-1 percentage savings  
1  
. Table 2 presents the complete per-message calibrated matrix (**inference**; exact measured per-message pre-tokenizer lower bounds appear in Appendix B)  
1  
.

| Tokenizer (Version / Vocab) | Format / Lang | Chars (Measured) | UTF-8 Bytes (Measured) | Pre-Tok Lower Bound (Measured) | Modeled Tokens (Inference) | Ratio vs. EN | Ratio vs. IOTA-1 | IOTA-1 Savings vs. Row |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| **o200k\_base** (tiktoken 0.14.0, 200,019) | EN | 598 | 598 | 174 | 179 | 1.00× | 0.99× | \-0.6% |
|  | **IOTA-1** | **557** | **558** | **174** | **180** | **1.01×** | **1.00×** | **0.0%** |
|  | JSON (minified) | 1,117 | 1,117 | 345 | 357 | 1.99× | 1.98× | \+49.6% |
|  | Chinese (zh-CN) | 406 | 630 | 137 | 202 | 1.13× | 1.12× | \+10.9% |
|  | Japanese (ja) | 451 | 769 | 137 | 238 | 1.33× | 1.32× | \+24.4% |
|  | Spanish (es) | 676 | 683 | 187 | 204 | 1.14× | 1.13× | \+11.8% |
|  | German (de) | 680 | 686 | 179 | 206 | 1.15× | 1.14× | \+12.6% |
|  | Hindi (hi) | 628 | 1,182 | 186 | 229 | 1.28× | 1.27× | \+21.4% |
|  | Arabic (ar) | 594 | 842 | 173 | 214 | 1.20× | 1.19× | \+15.9% |
| **cl100k\_base** (tiktoken 0.14.0, 100,277) | EN | 598 | 598 | 174 | 179 | 1.00× | 0.99× | \-1.1% |
|  | **IOTA-1** | **557** | **558** | **174** | **181** | **1.01×** | **1.00×** | **0.0%** |
|  | JSON (minified) | 1,117 | 1,117 | 345 | 357 | 1.99× | 1.97× | \+49.3% |
|  | Chinese (zh-CN) | 406 | 630 | 137 | 257 | 1.44× | 1.42× | \+29.6% |
|  | Japanese (ja) | 451 | 769 | 137 | 289 | 1.61× | 1.60× | \+37.4% |
|  | Spanish (es) | 676 | 683 | 187 | 228 | 1.27× | 1.26× | \+20.6% |
|  | German (de) | 680 | 686 | 179 | 228 | 1.27× | 1.26× | \+20.6% |
|  | Hindi (hi) | 628 | 1,182 | 267 | 509 | 2.84× | 2.81× | \+64.4% |
|  | Arabic (ar) | 594 | 842 | 177 | 353 | 1.97× | 1.95× | \+48.7% |
| **Llama-3.1** (Meta tiktoken, 128,256) | EN | 598 | 598 | 174 | 179 | 1.00× | 0.99× | \-1.1% |
|  | **IOTA-1** | **557** | **558** | **174** | **181** | **1.01×** | **1.00×** | **0.0%** |
|  | JSON (minified) | 1,117 | 1,117 | 345 | 357 | 1.99× | 1.97× | \+49.3% |
|  | Chinese (zh-CN) | 406 | 630 | 137 | 206 | 1.15× | 1.14× | \+12.1% |
|  | Japanese (ja) | 451 | 769 | 137 | 226 | 1.26× | 1.25× | \+19.9% |
|  | Spanish (es) | 676 | 683 | 187 | 219 | 1.22× | 1.21× | \+17.4% |
|  | German (de) | 680 | 686 | 179 | 228 | 1.27× | 1.26× | \+20.6% |
|  | Hindi (hi) | 628 | 1,182 | 267 | 317 | 1.77× | 1.75× | \+42.9% |
|  | Arabic (ar) | 594 | 842 | 177 | 238 | 1.33× | 1.31× | \+23.9% |
| **Qwen2.5 / Qwen3** (151,643–151,669) | EN | 598 | 598 | 206 | 211 | 1.00× | 0.99× | \-0.9% |
|  | **IOTA-1** | **557** | **558** | **206** | **213** | **1.01×** | **1.00×** | **0.0%** |
|  | JSON (minified) | 1,117 | 1,117 | 377 | 389 | 1.84× | 1.83× | \+45.2% |
|  | Chinese (zh-CN) | 406 | 630 | 169 | 211 | 1.00× | 0.99× | \-0.9% |
|  | Japanese (ja) | 451 | 769 | 169 | 248 | 1.18× | 1.16× | \+14.1% |
|  | Spanish (es) | 676 | 683 | 219 | 249 | 1.18× | 1.17× | \+14.5% |
|  | German (de) | 680 | 686 | 211 | 260 | 1.23× | 1.22× | \+18.1% |
|  | Hindi (hi) | 628 | 1,182 | 299 | 510 | 2.42× | 2.39× | \+58.2% |
|  | Arabic (ar) | 594 | 842 | 209 | 266 | 1.26× | 1.25× | \+19.9% |

| Tokenizer | Msg | EN | IOTA-1 | ZH | JA | ES | DE | HI | AR |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| **o200k\_base** | 1 | 21 | 23 | 24 | 29 | 26 | 25 | 28 | 26 |
|  | 2 | 23 | 24 | 25 | 29 | 25 | 26 | 28 | 26 |
|  | 3 | 21 | 23 | 24 | 28 | 24 | 24 | 27 | 25 |
|  | 4 | 10 | 9 | 12 | 15 | 12 | 12 | 14 | 13 |
|  | 5 | 11 | 7 | 13 | 16 | 13 | 13 | 15 | 14 |
|  | 6 | 29 | 32 | 32 | 37 | 32 | 33 | 36 | 34 |
|  | 7 | 20 | 20 | 21 | 23 | 21 | 22 | 23 | 22 |
|  | 8 | 4 | 2 | 5 | 7 | 5 | 5 | 6 | 6 |
|  | 9 | 33 | 35 | 37 | 42 | 36 | 37 | 41 | 38 |
|  | 10 | 7 | 5 | 9 | 12 | 10 | 9 | 11 | 10 |
|  | **Total** | **179** | **180** | **202** | **238** | **204** | **206** | **229** | **214** |
|  | **vs. EN / vs. IOTA-1** | **1.00 / 0.99** | **1.01 / 1.00** | **1.13 / 1.12** | **1.33 / 1.32** | **1.14 / 1.13** | **1.15 / 1.14** | **1.28 / 1.27** | **1.20 / 1.19** |
| **cl100k\_base** | 1 | 21 | 23 | 32 | 36 | 28 | 28 | 66 | 45 |
|  | 2 | 23 | 24 | 31 | 34 | 28 | 28 | 57 | 41 |
|  | 3 | 21 | 23 | 31 | 35 | 27 | 27 | 63 | 43 |
|  | 4 | 10 | 9 | 16 | 19 | 14 | 14 | 37 | 24 |
|  | 5 | 11 | 7 | 17 | 20 | 15 | 15 | 38 | 25 |
|  | 6 | 29 | 32 | 40 | 44 | 36 | 36 | 74 | 53 |
|  | 7 | 20 | 20 | 24 | 26 | 23 | 23 | 39 | 30 |
|  | 8 | 4 | 3 | 8 | 9 | 6 | 6 | 19 | 12 |
|  | 9 | 33 | 35 | 45 | 50 | 40 | 40 | 82 | 59 |
|  | 10 | 7 | 5 | 13 | 16 | 11 | 11 | 34 | 21 |
|  | **Total** | **179** | **181** | **257** | **289** | **228** | **228** | **509** | **353** |
|  | **vs. EN / vs. IOTA-1** | **1.00 / 0.99** | **1.01 / 1.00** | **1.44 / 1.42** | **1.61 / 1.60** | **1.27 / 1.26** | **1.27 / 1.26** | **2.84 / 2.81** | **1.97 / 1.95** |
| **Llama-3.1** | 1 | 21 | 23 | 25 | 27 | 27 | 28 | 39 | 29 |
|  | 2 | 23 | 24 | 26 | 28 | 27 | 28 | 37 | 29 |
|  | 3 | 21 | 23 | 24 | 27 | 26 | 27 | 38 | 28 |
|  | 4 | 10 | 9 | 12 | 14 | 13 | 14 | 21 | 15 |
|  | 5 | 11 | 7 | 13 | 15 | 14 | 15 | 22 | 16 |
|  | 6 | 29 | 32 | 33 | 35 | 35 | 36 | 47 | 37 |
|  | 7 | 20 | 20 | 22 | 23 | 22 | 23 | 28 | 23 |
|  | 8 | 4 | 3 | 5 | 6 | 6 | 6 | 10 | 7 |
|  | 9 | 33 | 35 | 37 | 40 | 39 | 40 | 53 | 42 |
|  | 10 | 7 | 5 | 9 | 11 | 10 | 11 | 22 | 12 |
|  | **Total** | **179** | **181** | **206** | **226** | **219** | **228** | **317** | **238** |
|  | **vs. EN / vs. IOTA-1** | **1.00 / 0.99** | **1.01 / 1.00** | **1.15 / 1.14** | **1.26 / 1.25** | **1.22 / 1.21** | **1.27 / 1.26** | **1.77 / 1.75** | **1.33 / 1.31** |
| **Qwen2.5/Qwen3** | 1 | 23 | 25 | 23 | 28 | 28 | 30 | 64 | 31 |
|  | 2 | 25 | 26 | 25 | 29 | 29 | 30 | 56 | 31 |
|  | 3 | 25 | 27 | 25 | 30 | 30 | 31 | 63 | 32 |
|  | 4 | 10 | 9 | 10 | 13 | 13 | 14 | 34 | 14 |
|  | 5 | 13 | 9 | 13 | 16 | 16 | 17 | 37 | 17 |
|  | 6 | 38 | 41 | 38 | 43 | 43 | 45 | 79 | 46 |
|  | 7 | 28 | 28 | 28 | 30 | 30 | 31 | 45 | 31 |
|  | 8 | 4 | 3 | 4 | 6 | 6 | 6 | 18 | 7 |
|  | 9 | 38 | 40 | 38 | 43 | 44 | 45 | 83 | 46 |
|  | 10 | 7 | 5 | 7 | 10 | 10 | 11 | 31 | 11 |
|  | **Total** | **211** | **213** | **211** | **248** | **249** | **260** | **510** | **266** |
|  | **vs. EN / vs. IOTA-1** | **1.00 / 0.99** | **1.01 / 1.00** | **1.00 / 0.99** | **1.18 / 1.16** | **1.18 / 1.17** | **1.23 / 1.22** | **2.42 / 2.39** | **1.26 / 1.25** |

Four operational patterns emerge from these counts. First, **current IOTA-1 essentially ties concise English** (180 vs. 179 tokens on o200k\_base; 213 vs. 211 on Qwen2.5/Qwen3; **inference**), closely reproducing the brief's **reported** 25-message hand-written benchmark. IOTA-1 wins cleanly on low-literal control turns—Message 5 (DONE pr is PR-1187, 7 vs. 11 tokens), Message 8 (ACC BYE, 2 vs. 4), and Message 10 (REQ review result before release, 5 vs. 7)—yet loses to concise English on literal-dense messages (Messages 1, 2, 3, 6, and 9\) due to repeated act words, \# identifier escapes, quoted "rows", and ISO T/Z/.. punctuation  
1  
.  
Second, **IOTA-1 reliably undercuts minified JSON by 45.2%–49.6%** across all four tokenizers (**inference**; exact pre-tokenizer minimum reduction is **49.6%** on o200k/cl100k/Llama-3.1 at 174 vs. 345 chunks and **45.4%** on Qwen2.5/Qwen3 at 206 vs. 377 chunks, **measured**)  
1  
. This margin is slightly narrower than the brief's **reported** 64% figure because these 10 messages have shallow nesting and high literal share, leaving fewer repeated JSON structural keys to strip away.  
Third, **anatomizing IOTA-1's own pre-tokenizer chunks exposes \~18%–19% immediate compression headroom before 1.0.0**. Across the 10 IOTA-1 lines, **61.5%** of exact o200k\_base chunks (107 of 174\) and **67.5%** of Qwen2.5/Qwen3 chunks (139 of 206\) belong to payloads—specifically ISO date-times (22.4% / 27.7%), \# prefixes and identifiers (21.8% / 19.4%), and numbers/quantities/URLs (17.2% / 20.4%)—while core semantic grammar (role words, registry codes, and act words) takes only **34.5%** (60/174) on o200k\_base and **29.1%** (60/206) on Qwen2.5/Qwen3 (**measured**)  
1  
. Meanwhile, the rare IPA marker ɩ (U+0269, two UTF-8 bytes 0xC9 0xA9) costs 2 measured pre-tokenizer chunks for ɩ1 and 3 modeled BPE tokens under byte fallback, while \# prefixes on snake\_case identifiers (\#test\_token\_refresh, \#returns\_nov.csv) add 1–2 tokens per occurrence despite zero collision risk with lowercase registry codes  
1  
. Applying four targeted syntax refinements across the 10 lines—dropping ɩ1 after session open, omitting \# on identifiers containing \_, \-, ., or digits, introducing session-anchored compact hour ranges (2026-12-22 14-17Z, 15-16Z) while eliding redundant is/at markers, and adding rows to core@1—reduces IOTA-1 from **180 to 147 tokens (-18.3%)** on o200k\_base and from **213 to 172 tokens (-19.2%)** on Qwen2.5/Qwen3, pulling **17.9%–18.5% below concise English** (**inference** backed by **measured** pre-tokenizer drops of 174→143 and 206→167 chunks)  
1  
.  
![][image4]  
Fourth, **cross-tokenizer variance dominates cross-language variance**. Identical Hindi messages span **229 tokens** on o200k\_base to **509–510 tokens** on cl100k\_base and Qwen2.5/Qwen3—a **2.23× swing** driven solely by tokenizer design (**inference**, anchored by **measured** pre-tokenizer floors of 186 vs. 267–299)  
1  
. Conversely, Chinese swings from **257 tokens** (1.44× English) on legacy cl100k\_base down to **211 tokens** (1.00× English, 2 tokens shorter than IOTA-1) on Qwen2.5/Qwen3 (**inference**)  
1  
. Treating "non-English token cost" as a tokenizer-independent constant therefore misstates where IOTA-1 saves money.

### **2.3 Published Evidence on the Tokenization Premium and Its Operational Cost**

Peer-reviewed and 2026 empirical audits confirm that the tokenization premium—defined by Petrov et al. as the ratio of non-English to English token counts on semantically parallel sentences—directly multiplies API billing, inference latency, KV-cache footprint, context exhaustion, and GPU energy (**measured** by primary sources)  
2  
. Crucially, **2023–2024 baselines are partially out of date**: vocabularies expanded from 32K–100K (Llama 2, cl100k\_base) to 128K–262K (Llama 3, Qwen2.5/3, o200k\_base, Gemma-3), and vocabulary-inference audits estimate non-English tokenizer training shares rose to \~39% in o200k\_base and \~47% in Mistral Nemo (**inference** by source)  
24  
. Table 3 consolidates authoritative 2023–2026 **measured** parallel-corpus premiums across our six target languages.

| Language | Petrov 2023 (cl100k, FLORES-200) | Ruf & Detyniecki Dec 2026 (cl100k, FLORES+) | Ruf & Detyniecki Dec 2026 (o200k, FLORES+) | NTREX-128 Sept 2026 (o200k) | Ruf & Detyniecki Dec 2026 (Llama-3, FLORES+) | NTREX-128 Sept 2026 (Llama-3) | Ruf & Detyniecki Dec 2026 (Qwen2.5, FLORES+) | NTREX-128 Sept 2026 (Qwen3) | NTREX-128 Sept 2026 (Gemma-3, 262K) | NTREX-128 Sept 2026 (Claude 5 API) |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| **Chinese (zh-CN)** | 1.91× | 1.89× | 1.27× | 1.26× | 1.30× | 1.31× | 1.02× | 1.03× | 1.09× | 1.15× |
| **Japanese (ja)** | 2.30× | 2.27× | 1.66× | — | 1.52× | — | 1.41× | — | — | — |
| **Spanish (es)** | 1.55× | — | — | 1.26× | — | 1.46× | — | 1.45× | 1.23× | — |
| **German (de)** | 1.58× | 1.57× | 1.30× | 1.30× | 1.57× | 1.56× | 1.55× | 1.54× | 1.31× | — |
| **Hindi (hi)** | 4.79× | 4.79× | 1.58× | 1.61× | 2.54× | 2.63× | 4.44× | 4.56× | 1.34× | — |
| **Arabic (ar)** | 3.04× | 3.03× | 1.38× | 1.43× | 1.66× | 1.73× | 1.63× | 1.66× | 1.52× | — |

Sources: Petrov et al. (NeurIPS 2023\)  
2  
; Ruf & Detyniecki (Dec 2026, FLORES+ 997 parallel sentences)  
3  
; NTREX-128 seven-tokenizer audit (Sept 2026\)  
4  
. All figures **measured** by cited sources vs. English \= 1.00×. OpenAI's May 2024 o200k\_base release cut illustrative single-sentence counts 2.9× in Hindi and 2.0× in Arabic relative to cl100k\_base  
25  
.  
A 2026 double-blind OpenReview factorization study across seven contemporary tokenizers (GPT-5/o200k, Llama-4, Qwen-3, Gemma-3, DeepSeek-V3, Mistral-Large, Hunyuan) demonstrates that script compactness and tokenizer fragmentation pull in opposite directions (**measured**)  
27  
. Factorizing cost as (Chars\_lang / Chars\_EN) × (CPT\_EN / CPT\_lang) shows that Chinese expresses parallel content in **0.34×** as many characters as English, largely offsetting its 3.40× characters-per-token penalty to average just **1.14×** English overall. Hindi, by contrast, uses **1.00×** as many characters as English while suffering a **3.00×** tokenizer penalty (99.9% tokenizer-driven), with Arabic averaging **2.02×** and Japanese **1.56×**; mean 15-language penalty is lowest on Gemma-3 (**1.67**) and Llama-4 (**1.70**), moderate on o200k\_base (**1.83**), and highest on Qwen-3 (**2.41**) and Mistral-Large (**2.99**) (**measured**)  
27  
. Beyond these six languages, long-tail Indic, Southeast Asian, and African scripts remain heavily taxed even in 2026: on o200k\_base, India's 25 FLORES-200 languages span **1.57× (Hindi) to 13.7× (Santali)** (**measured**)  
28  
, Khmer costs **3.24×** on o200k\_base, **6.27×** on Qwen3, **8.50×** on Llama 3, and **14.32×** on Mistral Tekken (**measured**)  
4  
, and UDHR legal prose in Amharic (6.8×), Vietnamese (3.6×), and Yoruba (3.1×) still carries steep surcharges on o200k\_base (**measured**)  
29  
. On Brahmic scripts such as Odia, Llama-3.1-8B and Qwen3-8B fall into byte-fallback segmentation at 3+ tokens per character (**16.78 tokens/word** on Llama-3.1-8B vs. 1.24 in English, **measured**)  
30  
.  
In multi-turn agentic systems, tokenization overhead compounds nonlinearly. Token sequence length drives linear execution latency (R² \> 0.9, **measured**)  
31  
, explains nearly all within-model GPU inference energy variation on NVIDIA A100 short prompts (72–604 tokens, **measured**)  
3  
, and multiplies KV-cache memory requirements (compounding with GQA architecture across 15 languages, **measured**)  
19  
, while English-centric vocabularies add up to **68%** training compute overhead and up to **9%** downstream task gaps (**measured**, NAACL 2024\)  
32  
. In uncached multi-turn sessions where history is re-sent each turn, cumulative surcharges grow quadratically, exhaust fixed 128K context windows **24%–37% earlier** even in French, and cross tiered long-context price cliffs sooner—a Gemini 3.1 Pro pricing simulation (\$2/MTok up to 200K, \$4/MTok beyond; Gemma-3 French premium 1.41×) crosses the tier boundary at turn 29 in French vs. turn 41 in English, spiking cumulative French cost surcharge from 41% to **112%** in the crossover band (**measured** simulation)  
4  
. On live VitaBench tasks in BabelArena, low-resource trajectories consumed **1.69×–2.06×** as many total input tokens as English despite comparable turn counts (**measured**)  
7  
. One important evidence gap persists: Anthropic does not publish Claude's tokenizer (unconfirmed third-party estimates put older versions near 65K tokens, **reported**)  
34  
, and the only 2026 primary API counts located (Claude 5 on NTREX-128) cover French (**1.45×**) and Simplified Chinese (**1.15×**) (**measured**)  
4  
, leaving Claude's exact Hindi, Arabic, and Japanese multipliers unverified without direct API calls.

### **2.4 Multilingual Instruction Following, Exactness, and Agent Failure Modes**

While 200K–262K vocabularies narrow IOTA-1's raw token savings on major languages, 2024–2026 benchmarks show that **instruction retention, tool-call exactness, and literal fidelity degrade persistently outside English—and do not close automatically as models scale**  
7  
.  
![][image5]  
Multi-turn constraint adherence and script-level compliance erode sharply outside English. On Multi-IF (4,501 three-turn prompts across 8 languages), GPT-4o falls from Turn 1 to Turn 3 across every language—dropping from 87.4% to 70.1% in English, but landing lower in Spanish (64.5%), Chinese (63.1%), Hindi (62.1%), and Russian (50.1%), while Qwen-2.5 72B already opens at Turn 1 with a 20.0-point deficit between English (88.1%) and Hindi (68.1%, dropping to 58.2% at Turn 2\) (**measured**)  
36  
. On M-IFEval, inter-model variance widens outside English (11.3 percentage-point spread in English vs. 15.1 points in Japanese), and strict Japanese accuracy trails English by **11.0–20.1 percentage points** across frontier models (o1 86.7%→75.7%, Claude 3.5 Sonnet 88.1%→77.0%, GPT-4o 88.6%→70.4%, Qwen 2.5 32B 86.0%→65.9%) (**measured**)  
37  
. Notably, M-IFEval exposes a functional split directly relevant to protocol design: models fail badly on character- and script-level natural-language rules (0.0% Spanish ñ counts, 14.3% Japanese no-katakana, 35.7% no-hiragana) yet perform reliably on explicit structural formatting such as JSON and punctuation (**measured**)  
37  
. Right-to-left formatting creates additional structural brittleness: on Marco-Bench-MIF (30 languages), LLaMA3-70B plunges from **95%** content detection in Chinese to **35%** in Arabic, while Qwen2-7B loses **28%** on Arabic start/end constraints relative to Chinese (**measured**)  
39  
.  
In executable tool-calling agents, two independent 2026 studies isolate the primary failure mode not as intent misunderstanding, but as **surface-form violation against rigid programmatic interfaces**. *Lost in Execution* (arXiv:2601.05366) finds across models and languages that fully translated queries elevate execution failures—especially parameter-value language mismatch—and that inference-time prompting or translation introduces semantic drift without recovering English-level execution accuracy (exact per-language error tables were unavailable in the retrieved sections of that paper, so only its verified Section 5–6 findings are relied on here) (**measured** qualitative taxonomy)  
40  
. Formalizing this defect as Argument Language Mismatch (ALM, where a generated argument value's language disagrees with ground truth despite correct tool selection), an October 2026 ACL REALM study measured base 7B–32B models at just **41.5%–60.5%** Argument Language Consistency (ALC) across Spanish, French, Italian, and Dutch, requiring supervised fine-tuning or GRPO with argument-token weighting (β \= 3\) to lift ALC to 74.5%–77.7% (**measured**)  
6  
.  
End-to-end 2026 agentic benchmarks confirm that these failures persist at frontier scale. On BabelArena (Sept 2026, 23 languages, 16,077 instances), all five tested models—Claude-Opus-4.8, Qwen-3.8-Max, Qwen-3.7-Max, GPT-5.6-Terra, and Gemini-3.1-Pro—drop **5.7 to 9.5 percentage points** in Pass^1 from high- to low-resource tiers (6.5–9.5 pp across the four models plotted above; Qwen-3.7-Max drops 45.8%→40.1%) and lose **3.7 to 14.8 percentage points** in Language Consistency (**measured**)  
7  
. On OmnilingualGAIA2 (Aug 2026, 10 languages), seven frontier and open-weight agents exhibit a universal **8.8–18.4 pass@3** cross-lingual deficit (Gemini-3.1-Pro 8.8 pts, Claude-4.7-Opus 9.1 pts), with stratified attribution tracing **55%** to model failures vs. only **6.4%** to translation artifacts (**measured**)  
41  
. Scaling along the Qwen-3.5 parameter ladder raises the absolute score floor but leaves the cross-lingual gap intact: off-English agents forage longer over environments, issue mismatched counts of side-effectful tool calls, or abandon trajectories prematurely (Claude-4.7-Opus averages \-11.0 vs. \+3.6 calls on regressing runs) (**measured**)  
38  
.  
Value exactness and multi-turn entity tracking suffer similarly when non-English prose must map onto canonical data. An October 2026 REALM benchmark testing Chinese-locale tool arguments (numerals, regional units, lunar dates) measured overall accuracy at just **25.7%** for Llama-3.1-8B, **54.3%** for GPT-4o-mini, **55.9%** for Qwen2.5-7B, **75.2%** for Gemini-2.5-Flash, and **93.3%** for DeepSeek-Chat, with lunar calendar dates collapsing to **0%–28%** across five of six models (**measured**)  
43  
. In multi-turn conversations, a March 2026 LILT vendor analysis of the MultiChallenge benchmark reported GPT-5.2 holding 54.8% accuracy at 6–10 turns in English while sliding to **40.9%** in Arabic and Korean, with *Reliable Version Editing* falling to **31.7% in Arabic** and **36.6% in Korean** (though German outperformed English at 53.7% vs. 46.3%, underscoring language-specific variance); LILT attributed over 70%–80% of non-English errors to tokenization inefficiency and English-centric reasoning alongside pronoun dropping (Japanese, Vietnamese), forced grammatical gender (German), and version anchor-pointer breakage (**measured** by vendor blog)  
44  
. Passing messages through naive translation pipelines fares worse: BabelFlow's unverified field-by-field translation baseline broke **20.0% of cross-artifact entity references** and caused **5.0% behavioral mismatches** (**measured**)  
7  
, while an Intento industry benchmark of translated JSON documents found **3%** invalid JSON from LLMs and **74%–92%** invalid JSON from machine-translation engines (**measured** by industry report)  
45  
.  
Finally, language choice shifts instruction authority and syntactic stability. On XIH-Bench (Aug 2026, 78,894 instances across 6 languages), System \> User \> Tool hierarchy compliance varies by up to **16.3 percentage points** purely by language—English is the most resistant to lower-level overrides, whereas Hindi is the most easily overridden (**measured**)  
46  
. On Hindi GSM8K, semantics-preserving word-order reordering lowers accuracy by 1.9–3.9 percentage points on Gemma-2/4 and up to 10.2 points under 3-shot CoT on other evaluated models (**measured**, EMNLP 2026\)  
47  
. Taken together, IOTA-1's canonical, order-stable, ASCII-literal wire format directly targets ALM, pro-drop coreference drift, right-to-left structural fragility, and ad-hoc translation corruption (**inference**). Crucially, however, *prompt-only* structured formats remain brittle: practitioner and serving benchmarks from LLMTest, DigitalOcean, and FutureAGI report prompt-only JSON parse failure rates of **2%–5%** on simple schemas and **10%–33%** on complex tasks (**reported** / **measured** by industry blogs)  
48  
, mirroring IOTA-1's **19/84 (22.6%)** invalid-line rate in the brief's Opus 5.5 test (**reported**). Grammar-constrained decoding (XGrammar at \<40 µs/token, llguidance at \~50 µs/token per GMI Cloud and DigitalOcean benchmarks) drives schema-validity of non-truncated outputs to \~100%, though StructureBench (IJCAI 2026\) and FutureAGI customer audits caution that constrained decoding solves syntactic validity (SR) without eliminating semantic slot errors (SE), which can still carry a 0%–15% quality tax on hard prompts (**measured** / **reported**)  
50  
.

### **2.5 Can Non-English Agents Read and Write English-Like Codes Reliably?**

Mechanistic interpretability and multilingual behavioral studies converge on a clear operational conclusion: **capable non-English agents can read and emit English-like ASCII protocol codes reliably—often more reliably than adhering to constrained non-English prose—provided the protocol line is kept cleanly separated from non-English prose, the grammar rules remain in English, and the bilingual glossary is kept out of the prompt** (**inference** from **measured** evidence).  
![][image6]  
Mechanistic tracing explains why English-like codes align naturally with frontier LLMs' internal processing. Logit-lens probing on Llama-2 (Wendler et al., ACL 2024; **measured**, though reflecting an older 89.7%-English model) revealed a three-stage trajectory—input space, middle-layer concept space aligned closer to English, and late-layer target-language projection  
54  
. Subsequent 2025–2026 work refined this picture across broader training mixtures: Schut et al. (ICLR 2025 Workshop; **measured**) showed in open-ended multi-token generation that Gemma-2-27B activates English lexical representations \~70% of the time and even balanced Aya-23 does so \~50% of the time  
56  
, while EMNLP 2026 Cross-Layer Transcoder studies confirmed shared multilingual middle-layer circuits even without English dominance  
58  
, and Chinese- or Japanese-heavy models (Qwen2.5, LLM-jp) anchor closer to their dominant corpora  
59  
. Crucially, Wang et al. (ACL 2025, *Lost in Multilinguality*; **measured**) traced cross-lingual factual corruption directly to the *late-layer projection*: models correctly retrieve "Ottawa" in concept space, then emit "多伦多" (Toronto) when translating into Chinese  
61  
. Consistent with this mechanism, **91.2%** of spontaneous language switches in BabelArena trajectories revert *to English*, especially in structured outputs and pre-tool prefixes (**measured**)  
7  
. Emitting compact English-like IOTA-1 lines aligns with middle-layer representations instead of fighting late-layer projection drift (**inference**).  
Multilingual code-generation benchmarks independently demonstrate that contemporary non-English agents already handle English-keyword formal languages reliably—a marked advance over earlier models like Code LLaMA, which suffered a 37.8% Pass@1 drop under Chinese prompts in 2024 (**reported** via 2026 review)  
63  
. By July 2026, evaluations on CoderEval and ClassEval found that prompting GPT-4o mini, Claude, and DeepSeek in **Chinese significantly outperformed English** on Python tasks, while Hindi, Spanish, and Italian matched English on GPT-4o mini and Claude (on DeepSeek Python CoderEval: EN 26.87%, HI 25.96%, IT 25.30%, ES 24.13%) (**measured**)  
64  
. On IFMTBench (EMNLP 2026), *code-keep* constraints (retaining inline ASCII code spans verbatim inside Chinese, Japanese, Korean, German, French, and Spanish text) are near-saturated across 15 tested models (**measured**)  
65  
. On Multi-VerilogEval (2026), zero-shot non-English hardware-code prompts still trail English (Qwen2.5-Coder 7B: 40.38% EN vs. 32.69% HI/MN) and non-English chain-of-thought *degrades* pass@1 further (to 26.28%), but supplying hard in-context demonstrations (HE-ICL) recovers full English parity (39.10%–41.03% Qwen; 43.59% Japanese and 42.95% Hindi on HaVen vs. 42.95% English) (**measured**)  
66  
.  
At the same time, code-switching literature establishes an important boundary: **mixing English-like codes mid-sentence inside non-English prose introduces measurable friction**. While a 2025 code-switching survey notes asymmetric effects from *Lost in the Mix*—inserting English tokens into non-English context often aids comprehension whereas the reverse degrades it (**reported** via survey)  
67  
—an EMNLP 2026 mechanistic study across 8,640 instances in 9 languages found that intra-sentential code-switching still drops QA F1 relative to English (Qwen3.5-9B: 13.1 EN → 11.9 English-framed CS → 8.1 target-framed CS) and confirmed via Korean word-order counterfactuals that **syntactic word order** shifts internal language anchoring independently of vocabulary (**measured**)  
68  
. Similarly, a 2026 OpenReview English–Korean switching study documented severe output-language confusion whenever instruction and content languages conflicted (Gemini 2.5 Pro fell to **2.0%** when Korean instructions requested English output on English content; GPT-4o dropped to **47.7%** when English instructions over Korean content requested English output) (**measured**)  
69  
. For IOTA-1, the operational rule is clean isolation: agents should keep native-language user dialogue or scratchpad text strictly outside an atomic, English-framed IOTA-1 wire line (**inference**).  
Prompt-language ablations provide equally concrete guidance for IOTA-1's primer. In MASSIVE-Agents (Findings EMNLP 2025, 52 languages, 21 models), keeping structural instructions in English while translating *only* tool descriptions ("partial translation") raised Abstract Syntax Tree accuracy by **\+1% to \+44%** overall on Claude 3.5 v2 Sonnet (reaching **\+45%** on Hindi queries, **\+29%** on Japanese, and **\+14%** on Chinese) and **\+1% to \+26%** on Nova Pro (**measured**)  
70  
. Fully translating the entire prompt reversed those gains on large models and devastated small models—Llama-3.1-8B suffered **\-45% to \-93%** relative AST collapse on fully translated Japanese prompts and **\-61% to \-70%** on Hindi prompts (**measured**)  
70  
. Crucially, replacing zero-shot instructions with a single explicit **1-shot format example** suppressing conversational commentary raised AST accuracy dramatically without any translation (Claude 3.5 Sonnet 26.88%→**39.18%**; Nova Micro 5.53%→**25.38%**) (**measured**)  
70  
.  
Finally, evidence strongly cautions against placing JustAnIota's 263-entry bilingual glossary inside the LLM prompt. In *Dictionary Insertion Prompting* (Lu et al., updated May 2026; **measured** across 10 low-resource FLORES-200 languages—a scope caveat relative to high-resource languages), prepending or appending a bilingual dictionary actually *lowered* accuracy below standard prompting (GPT-4o Date Understanding: 50.44%→**43.56%**; GSM8K: 11.04%→**10.02%**; Llama-3.2 Date Understanding: 17.22%→**15.16%**), whereas interleaving only task-specific glosses lifted GPT-4o Date Understanding to **72.52%** and SVAMP to **73.50%**  
71  
. Corroborating this risk, IFMTBench (EMNLP 2026\) found *glossary adherence* alongside structured-format preservation to dominate the failure gradient across 7 major languages (**measured**)  
65  
, and a November 2026 translation study noted that prompt-injected glossaries create rigid interference  
73  
. Bilingual glosses therefore belong in deterministic human-rendering tools at the UI/audit edge, not inside agent system prompts (**inference**).

### **2.6 Where the Case for IOTA-1 Is Strongest: Language Pairs, Tokenizers, and Primer Economics**

Assessing IOTA-1's real-world economics requires pricing the **primer tax**. Teaching an agent IOTA-1 currently takes \~1,700 tokens in its system prompt (**reported** from brief). Evaluating that overhead against Claude Opus 5.5's verified prompt-cached API pricing (\$4/MTok input, \$20/MTok output, \$0.20/MTok cache read)  
5  
reveals a tight hurdle. Every saved message token avoids \$20/MTok in sender output plus \$4/MTok in receiver input—worth **\$24/MTok** marginally (even more if re-read across later turns)—while each cached 1,700-token primer read costs \$0.00034 per call (\$0.34 per 1,000 messages). Breaking even on marginal cached API dollars therefore requires saving at least:  
![][image7]  
Under current alpha.2 syntax and a 1,700-token primer, **IOTA-1 loses money in 21 of 24 evaluated language–tokenizer pairs**, clearing the 14.2-token threshold only on cl100k\_base Hindi (+\$0.447/1k msgs), Qwen2.5/Qwen3 Hindi (+\$0.373/1k msgs), and cl100k\_base Arabic (+\$0.073/1k msgs); every single language on o200k\_base runs net negative (-\$0.201 to \-\$0.287 per 1,000 messages) (**inference**)  
1  
. Under a **local persistent KV-cache prefix** (where the 1,700-token primer is prefilled once and amortized over ceil(1,700 / ΔT\_msg) messages), current IOTA-1 breaks even in **52–99 messages** on cl100k\_base Hindi/Arabic and **58 messages** on Qwen2.5/Qwen3 Hindi, but requires **294–773 messages** across all six languages on o200k\_base and **never breaks even** against Chinese on Qwen2.5/Qwen3 (**inference**)  
1  
. Under **uncached multi-turn history** (where both history and primer are re-sent every turn, requiring N \> 3,400 / ΔT\_msg − 1 turns), break-even stretches to **586–1,545 turns** on o200k\_base and **103–114 turns** even for Hindi on cl100k\_base/Qwen2.5/Qwen3 (**inference**)  
1  
.  
Combining two realistic engineering changes—**(1) cutting the primer from 1,700 to 600 tokens** (dropping Opus 5.5 cached break-even from 14.2 to **5.0 tokens/message**) and **(2) applying the four Section 2.2 syntax refinements** (-18.3% on o200k\_base, \-19.2% on Qwen2.5/Qwen3)—flips the economics decisively  
1  
. With that combined v1.0 package, **23 of 24 non-English language–tokenizer pairs turn net positive on cached Opus 5.5 API cost**, local KV break-even falls to **66–110 messages** across all six languages on o200k\_base and **17–18 messages** on Hindi (cl100k\_base/Qwen2.5/Qwen3), and only Chinese on Qwen2.5/Qwen3 stays slightly negative (-\$0.026/1k msgs, though still saving 18.5% of raw message tokens and beating minified JSON by 55.8%) (**inference**)  
1  
.  
![][image8]  
Synthesizing token costs, primer amortization, and execution exactness defines four distinct positioning tiers for IOTA-1 (**inference** synthesizing **measured** evidence):

| Deployment Tier | Language Pairs & Tokenizers | Primary Baseline | Verdict for IOTA-1 |
| :---- | :---- | :---- | :---- |
| **Tier 1: Immediate Win** | **Indic / Brahmic scripts** (Hindi, Marathi, Tamil, Telugu, Odia, Nepali) & **SEA / African scripts** (Thai, Khmer, Burmese, Amharic) on Qwen2.5/Qwen3, Llama-3.1, cl100k\_base, or DeepSeek; plus **Arabic** on cl100k\_base/DeepSeek | Native-language prose & minified JSON | **Wins on both tokens (43%–64% savings today; 53%–71% optimized) and exactness.** Primary regime where current alpha.2 pays back a 1,700-token primer within 52–125 messages. |
| **Tier 2: High-Value Interlingua** | **Asymmetric non-English meshes** (e.g., Japanese ↔ Hindi, Arabic ↔ German, Chinese ↔ Spanish) handing work to deterministic tools/programs on **any tokenizer** | Ad-hoc translation or minified JSON | **Strong win vs. minified JSON (45%–50% fewer tokens today; 56%–59% optimized) and vs. ad-hoc translation** (avoids 20% broken references, 3%–92% translated-JSON corruption, ALM, and locale drift). |
| **Tier 3: Conditional Win (Needs v1.0 Fixes)** | **Japanese, Arabic, Hindi, German, Spanish** same-language agent pairs on o200k\_base or Gemma-3 | Concise native prose or concise English | **Net loss on total API cost today** (primer tax outweighs 2.4–5.8 tok/msg savings). **Flips net positive** (27.9%–38.2% message savings; 66–106 msg KV break-even) once optimized syntax \+ ≤600-token primer ship. |
| **Tier 4: Weak / Negative Token Case** | **Chinese (**zh-CN**)** on Qwen2.5/Qwen3 or DeepSeek; **English ↔ English** prose handoffs | Concise Chinese or concise English prose | **Do not pitch on token savings vs. prose.** Chinese prose ties or edges current IOTA-1 on Qwen (211 vs. 213 tokens). Value holds strictly where deterministic parsing is mandatory and the alternative is minified JSON. |

One unstated baseline must be confronted squarely: for two frontier LLMs working in different non-English languages that do **not** require deterministic machine parsing, **concise English** achieves virtually identical token counts to current IOTA-1 (179 vs. 180 on o200k\_base) with **zero primer tokens** and **zero syntax failures** (**inference**). IOTA-1 beats concise English as an interlingua only when either (a) messages must parse deterministically into downstream programs, logs, or state machines—making minified JSON the true baseline—or (b) v1.0 syntax compaction plus a slim or natively fine-tuned primer push IOTA-1 \~18% below concise English while constrained decoding keeps syntax failures near zero.

## **3\. Evidence Table**

| Claim | Number / Finding | Source | Classification |
| :---- | :---- | :---- | :---- |
| JustAnIota.com hosts IOTA-1 (core@1, site v1.4.0, en-US/zh-CN converter) separately from UAIX.org | Verified live site (JAI-IMPL-0038, JAI-TOOL-0021) | JustAnIota.com 8 | **measured** |
| Claude Opus 5.5 pricing & cache economics (claude-opus-5-5, Sept 22, 2026\) | \$4/MTok in, \$20/MTok out, \$0.20/MTok cache read, 512-tok min cache | Anthropic Docs 5 | **measured** |
| Brief internal benchmarks: IOTA-1 vs. JSON & Opus 5.5 live conversations | \-64% vs. JSON (25 msgs); 15/15 vs. 13/15 completion; \+7.5% to \+116% tokens vs. EN; 19/84 (22.6%) invalid lines; 11 tok/ISO date-time | Research Brief R09 | **reported** |
| Invariant ASCII literals comprise nearly half of English operational bytes | 261 / 598 UTF-8 bytes (43.6% EN; 22.1%–41.4% non-EN) | Python corpus audit 1 | **measured** |
| Official pre-tokenizer \\p{M} omission shatters Hindi before BPE merges | 186 chunks (o200k) → 267 (cl100k/Llama-3.1) → 299 (Qwen2.5/3); Qwen3.6 \\p{M} fix drops to 218; transformers v5.17.0 bug adds \+67% HI / \+50% AR | Python regex audit 1 ; HF Issue \#49066 14 | **measured** |
| Qwen single-digit \\p{N} inflates numeric/timestamp IOTA-1 lines | IOTA-1 pre-tok floor 174 (o200k) → 206 (Qwen2.5/3, \+18.4%); ISO range 16 → 24 tokens (+50%); payloads take 61.5%–67.5% of chunks | Python regex audit 1 | **measured** / **inference** |
| 10-message calibrated totals on o200k\_base (EN / IOTA-1 / JSON / ZH / JA / ES / DE / HI / AR) | 179 / 180 / 357 / 202 / 238 / 204 / 206 / 229 / 214 (1.13×–1.33× EN; IOTA-1 saves 10.9%–24.4% vs. non-EN, 49.6% vs. JSON) | Calibrated model 1 | **inference** |
| 10-message calibrated totals on cl100k\_base | EN 179, IOTA-1 181, HI 509 (2.81× IOTA-1, \-64.4%), AR 353 (1.95×, \-48.7%), JA 289 (-37.4%), ZH 257 (-29.6%) | Calibrated model 1 | **inference** |
| 10-message calibrated totals on Llama-3.1 | EN 179, IOTA-1 181, HI 317 (1.75× IOTA-1, \-42.9%), AR 238 (-23.9%), DE 228 (-20.6%), JA 226 (-19.9%), ZH 206 (-12.1%) | Calibrated model 1 | **inference** |
| 10-message calibrated totals on Qwen2.5/Qwen3 | EN 211, IOTA-1 213, ZH 211 (0.99×, \-0.9% loss), HI 510 (2.39×, \-58.2%), AR 266 (-19.9%), DE 260 (-18.1%), JA 248 (-14.1%) | Calibrated model 1 | **inference** |
| Published pure-prose FLORES+ & NTREX-128 tokenization premiums (2026) | o200k: ZH 1.26–1.27×, ES 1.26×, DE 1.30×, AR 1.38–1.43×, HI 1.58–1.61×, JA 1.66×; Qwen2.5/3: ZH 1.02–1.03×, HI 4.44–4.56×; Gemma-3: HI 1.34×; Claude 5: FR 1.45×, ZH 1.15× | Ruf & Detyniecki (Dec 2026\) 3 ; NTREX-128 audit (Sept 2026\) 4 | **measured** |
| Legacy tokenization premiums, latency, and training-cost impact | cl100k up to 15× (Shan/Burmese); latency R² \> 0.9; English-centric tokenizers add up to 68% training cost & 9% task gap | Petrov et al. (2023) 2 ; Ali et al. (2024) 32 | **measured** |
| Script vs. vocabulary factorization across 7 modern tokenizers | Hindi: 1.00× chars × 3.00× tok \= 3.01× total (99.9% tokenizer); Chinese: 0.34× chars × 3.40× tok \= 1.14× total | OpenReview 2026 preprint 27 | **measured** |
| Multi-turn & script-level instruction following degrades outside English | Multi-IF GPT-4o T1→T3: EN 87.4%→70.1% vs. HI 81.2%→62.1%; M-IFEval GPT-4o EN 88.6%→JA 70.4%; Marco-Bench-MIF LLaMA3-70B ZH 95%→AR 35% | Multi-IF 36 ; M-IFEval 37 ; Marco-Bench-MIF 39 | **measured** |
| Frontier 2026 agents lose Pass¹ and revert to English in non-English tasks | BabelArena: Pass¹ drops 5.7–9.5 pp across 5 models (6.5–9.5 pp across top 4); 1.69×–2.06× input tokens; **91.2%** of switches go to English; naive translation breaks 20.0% of references | BabelArena (Sept 2026\) 7 | **measured** |
| Cross-lingual agent gap persists across model scale | OmnilingualGAIA2: 8.8–18.4 pass@3 gap; 55% model-driven; Qwen-3.5 scale ladder leaves gap shape intact | OmnilingualGAIA2 (Aug 2026\) 38 | **measured** |
| Parameter/Argument Language Mismatch (ALM) & locale conversion dominate non-English tool errors | Base 7B–32B ALC 41.5%–60.5%; Chinese locale-to-argument accuracy 25.7% (Llama-3.1-8B) to 54.3% (GPT-4o-mini); deterministic tool restores 94.8%–100% | Lost in Execution 40 ; REALM-48 6 ; REALM-3 43 | **measured** |
| Multilingual models route lexical concepts via English-aligned middle layers and corrupt facts in late decoding | Gemma-2-27B \~70% / Aya-23 \~50% English activation; Ottawa → Toronto error in late Chinese decoding | Wendler et al. 54 ; Schut et al. 56 ; Wang et al. 61 | **measured** |
| Partial translation beats full translation; prepending glossaries hurts reasoning | MASSIVE-Agents: \+1% to \+44% AST on large models (+45% HI) vs. \-45% to \-93% on Llama-3.1-8B (full); DIP (10 low-resource langs): prepending dictionary drops GPT-4o Date 50.4%→43.6% vs. interleaving 72.5% | MASSIVE-Agents 70 ; DIP 72 | **measured** |
| Constrained decoding reduces structural syntax errors near 0% at \<50 µs/tok | XGrammar \<40 µs/tok, llguidance \~50 µs/tok; prompt-only JSON fails 2%–33%; translated JSON fails 3% (LLM) / 74%–92% (MT) | GMI Cloud 53 ; DigitalOcean 50 ; Intento 45 ; StructureBench 51 | **measured** / **reported** |
| Cached Opus 5.5 primer amortization & 4-fix syntax optimization impact | 1,700-tok primer needs 14.2 tok/msg (misses 21/24 pairs); optimized IOTA-1 (-18.3% to \-19.2%) \+ 600-tok primer needs 5.0 tok/msg (passes 23/24 pairs; \-17.9% to \-18.5% vs. EN) | Python economics model 1 | **inference** |

## **4\. Recommendations for IOTA-1**

Recommendations are ranked by expected combined impact on **task success, exactness, and net billed token cost**.

### **1\. Ship a Formal CFG / EBNF Grammar for Constrained Decoding as a First-Class Artifact**

**Evidence:** In the brief's Opus 5.5 trials, 19 of 84 IOTA-1 lines (22.6%) were invalid under prompt-only generation (**reported**), aligning with practitioner and vLLM serving benchmarks where prompt-only JSON fails 2%–33% of calls (**measured** / **reported**)  
48  
. Production grammar engines (XGrammar in vLLM/SGLang/TensorRT-LLM at \<40 µs/token; llguidance at \~50 µs/token) maintain \~100% structural validity on non-truncated returned responses (**measured** by vendor benchmarks)  
50  
, whereas Marco-Bench-MIF, MASSIVE-Agents, and IFMTBench show 7B–8B models collapsing on unconstrained non-English formatting (**measured**)  
39  
.  
**Expected effect:** Drives structural syntax errors close to 0% on returned non-truncated outputs (eliminating retry token waste and latency spikes, while still requiring truncation detection and semantic slot audits as noted in StructureBench and DigitalOcean's vLLM study) and unlocks reliable IOTA-1 generation on 7B–32B multilingual open-weight models (Qwen3-8B/32B, Llama-3.1-8B/70B, Gemma-3-12B/27B) (**inference**)  
50  
.  
**How to test:** Compile an official Lark/GBNF grammar for IOTA-1 core@1 plus a dynamic session-symbol rule (DEF), then run a 2×2 ablation (unconstrained vs. XGrammar/llguidance × Opus 5.5 vs. Qwen3-8B/Llama-3.1-8B) across 50 tasks in EN, ZH, JA, HI, and AR, scoring syntax\_validity\_rate × semantic\_slot\_accuracy, truncation rate, and p99 latency.

### **2\. Replace the 1,700-Token Primer With a ≤600-Token English Core Grammar \+ Scoped Code Subset, Keeping Bilingual Glosses at the Rendering Edge**

**Evidence:** At verified Claude Opus 5.5 cached pricing, a 1,700-token primer requires saving **14.2 tokens/message** per call—a bar missed in 21 of 24 language–tokenizer pairs (**inference**)  
1  
. MASSIVE-Agents (EMNLP 2025\) measured up to \+45% AST gains on large models from keeping instructions in English while localizing only descriptions, versus \-45% to \-93% collapse on Llama-3.1-8B under full translation (**measured**)  
70  
; XIH-Bench (2026) confirmed English holds top instruction-hierarchy authority (**measured**)  
46  
; DIP (2026) found prepending bilingual dictionaries reduced GPT-4o and Llama-3.2 reasoning accuracy by 1–7 percentage points (**measured** on low-resource languages)  
72  
; and a single format-enforcing 1-shot example raised MASSIVE-Agents AST accuracy by \+12 to \+20 points without translation (**measured**)  
70  
.  
**Expected effect:** Cuts per-call cached primer overhead by **65%** (lowering Opus 5.5 cached break-even from 14.2 to **5.0 tokens/message**), trims local KV-cache break-even by \~3×, prevents glossary interference, and preserves human auditability via zero-token deterministic edge glossing outside the LLM context (**inference**)  
1  
.  
**How to test:** Build a 550–600-token English grammar primer (13 acts, 25 roles, 2 multi-statement worked examples, plus only the 15–30 workflow-relevant core@1 codes) and A/B test it against the 1,700-token primer and a full-glossary bilingual primer across EN, ZH, HI, and AR agent sessions, measuring total billed tokens, valid-line rate, and semantic slot accuracy.

### **3\. Trim Four High-Cost Alpha.2 Syntax Constructs Before 1.0.0 Freeze**

**Evidence:** Exact pre-tokenization shows **61.5%–67.5%** of IOTA-1 chunks go to payloads, \# escapes, and verbose ISO date-time ranges (22.4% on o200k\_base, 27.7% on Qwen2.5/Qwen3), while ɩ1 costs 3 modeled tokens under byte fallback (**measured** / **inference**)  
1  
. In the brief's Opus 5.5 test, optional headers/markers consumed **30%–36%** of all IOTA-1 tokens and ISO date-times consumed **53%** of scheduling tokens (**reported**).  
**Expected effect:** Four pre-1.0 rules—(1) forbid ɩ1 and default headers after HI opens a session, (2) require \# only when an identifier is pure lowercase ASCII colliding with core@1 (never for snake\_case, kebab-case, dotted filenames, or mixed-case IDs), (3) add session-scoped date anchors (@2026-12-22 once, then 14-17Z / 15-16Z, shrinking a scheduling range from 16–24 tokens to 4–7 tokens), and (4) add frequent telemetry nouns (rows, cols, latency, branch) to core@1—cut the 10-message suite by **18.3%** on o200k\_base (180→147) and **19.2%** on Qwen2.5/Qwen3 (213→172), outperforming concise English by **17.9%–18.5%** and flipping **23 of 24** non-English cells net positive when combined with Recommendation 2 (**inference**)  
1  
.  
**How to test:** Update the deterministic JSON transpiler to confirm 100% lossless round-trip conversion on both the 25-message and 10-message suites, then re-run the brief's 3-task Opus 5.5 benchmark to verify total tokens fall below concise English across CI triage, data handoff, and scheduling with zero literal changes.

### **4\. Reposition IOTA-1 Around Deterministic Exactness and JSON Replacement for High-Premium and Cross-Lingual Pipelines**

**Evidence:** IOTA-1 undercuts minified JSON by **45.2%–49.6%** on the 10-message suite (**inference**) and **64%** on longer structured records (**reported**), while structurally eliminating ALM (41.5%–60.5% base ALC), 20.0% naive-translation reference breakage, and 3%–92% translated-JSON corruption (**measured**)  
6  
. Conversely, Chinese prose is **0.95×–1.03×** English on Qwen2.5/Qwen3 and DeepSeek (**measured**)  
3  
, rendering Chinese prose-saving claims untenable.  
**Expected effect:** Focuses adoption on high-ROI segments—Indic, Arabic, Japanese, and Southeast Asian agent pipelines running on Qwen, Llama, DeepSeek, or cl100k models, heterogeneous cross-lingual meshes interfacing with deterministic software, and high-turn (\>60-message) JSON-heavy workflows—while avoiding overclaiming against English or Chinese prose (**inference**).  
**How to test:** Publish reproducible multi-tokenizer benchmark cards comparing IOTA-1 against both concise native prose and minified JSON across 6+ languages and 5 tokenizers, segmented by workload length and deterministic-parsing requirement.

### **5\. Enforce Multi-Statement Turn Packing and Single-Use** DEF **Suppression**

**Evidence:** In the brief's Opus 5.5 trials, IOTA-1 required **3.4–7 messages** per conversation vs. **2.6–4** in English—a 31%–75% turn surcharge that multiplies cached primer reads and compounds multi-turn adherence decay (Multi-IF shows 15–20 percentage-point drops from Turn 1 to Turn 3; MultiChallenge shows steep 6–10 turn declines in Arabic and Korean) (**measured** / **reported**)  
36  
. Single-use DEF statements further drove the \+116% data-handoff token overshoot (**reported**).  
**Expected effect:** Packing related statements onto single lines and restricting DEF to identifiers referenced ≥3 times should reduce live conversation turns by \~30%–40% and eliminate the \+51% to \+116% live-conversation token overshoot (**inference**).  
**How to test:** Add linter checks (single\_use\_def, fragmented\_turn) plus two multi-statement examples to the slim primer and measure turns and total conversation tokens on the 3 brief tasks across EN, HI, JA, and AR.

### **6\. Pair Non-English Edge Agents With a Deterministic Pre-IOTA Locale Normalizer Tool**

**Evidence:** Converting Chinese-locale numerals, traditional units, and lunar dates into canonical tool arguments failed **44%–74%** of the time on 7B–mini models and degraded even frontier models on lunar calendars; prompt-level conversion rules actually *hurt* frontier Gemini-2.5-Flash by **\-33 pp**, whereas deterministic converter tools restored **94.8%–100%** accuracy (**measured**, ACL REALM 2026\)  
43  
.  
**Expected effect:** Stops silent numeric, date, and unit distortion before values enter IOTA-1's canonical ISO/SI fields (2026-12-22, 812ms, 48213), closing the human-to-agent exactness boundary (**inference**).  
**How to test:** Augment the 10-message suite with localized non-English dates, full-width/Indic/Arabic-Indic numerals, and regional units, measuring end-to-end exact-match recovery with and without an edge normalizer tool.

### **7\. Execute an Online Exact-Tokenizer and Live Cross-Lingual Agent Benchmark (**IOTA-MultiBench**)**

**Evidence:** Per-message BPE totals in this report are calibrated analytical inferences because the offline sandbox lacked BPE merge files; Claude's private tokenizer requires live Anthropic API counting  
4  
; and no external study yet tests non-English agents emitting IOTA-1 directly.  
**Expected effect:** Replaces calibrated projections with exact ground-truth counts across 5+ tokenizers (including Claude API and Gemma-3) and tests directly whether constrained IOTA-1 closes BabelArena/OmnilingualGAIA2's 5.7–18.4-point cross-lingual reliability gap (**inference**).  
**How to test:** Run the Appendix B.3 verification script first (\<1 minute online), then run a 3-task × 6-language × 3-condition (Native Prose vs. Minified JSON vs. Constrained IOTA-1) agent-to-agent benchmark across Claude Opus 5.5, GPT-5.6/o200k, and Qwen3-32B.

## **5\. What Would Change These Recommendations**

1. **Rapid adoption of superword, script-balanced, or tokenizer-free models**: SuperBPE / Havon v4 (Nov 2026\) cuts o200k\_base Hindi tokens by 23% at equal 200K vocabulary (1.57×→1.20× English) and to **1.03× English** at 512K vocabulary (**measured**)  
2. 28  
3. ; Qwen3.6/Qwen3.8's \\p{M} update cuts Hindi/Arabic counts 33%–40% once the transformers loader bug is patched (**measured**)  
4. 14  
5. ; UBE shortens 3-byte scripts by 29%–33% (**measured**)  
6. 76  
7. ; and tokenizer-free byte-patching architectures (BLT, ACL 2025; H-Net, ICLR 2026\) bypass static vocabulary bias entirely (**measured**)  
8. 77  
9. . As cross-lingual premiums converge toward 1.0×–1.2×, IOTA-1's raw token edge over non-English prose will converge toward its \~18% optimized advantage over English, making deterministic JSON replacement and execution exactness its sole durable moat.  
10. **Native post-training of agent models on IOTA-1**: All primer-amortization barriers vanish if compact or mid-size agent models learn IOTA-1 during SFT/RL post-training (\~0–50 activation tokens rather than 600–1,700 primer tokens). Under native weights, Optimized IOTA-1 breaks even on **Message 1** across every language—including English and Chinese—overturning the Tier 3 and Tier 4 token-cost verdicts (**inference**).  
11. **Empirical semantic-slot degradation under constrained IOTA-1 in non-English contexts**: StructureBench (IJCAI 2026\) and FutureAGI customer evaluations show that grammar constraints enforce parseability without preventing semantic mis-assignment (0%–15% quality tax on hard prompts; **measured** / **reported**)  
12. 51  
13. . If live testing finds Hindi, Arabic, or Japanese agents mis-assigning terse English role words (of, by, to, from, for) at ≥3–5 percentage points higher error rates than explicit JSON keys, JustAnIota should introduce optional typed role clarity (e.g., src=/dst=) rather than minimizing character length alone.  
14. **Material divergence between online exact BPE counts and prose-calibrated projections**: Short imperative DevOps/scheduling messages differ in lexical distribution from FLORES+ and NTREX-128 prose—especially for Japanese katakana loanwords (テストスイート, プルリクエスト) and Hindi technical transliterations (टेस्ट सूट, पुल रिक्वेस्ट), which may shift exact per-message counts by ±10%–20%. Higher loanword fragmentation widens IOTA-1's Japanese and Hindi margins; stronger subword merging narrows them.  
15. **Shifts in prompt-caching pricing**: If API providers push cache-read pricing toward zero or deployments run persistent local KV caches, primer length stops dominating marginal API bills, lowering the urgency of Recommendation 2 relative to constrained decoding (Recommendation 1\) and syntax compaction (Recommendation 3). Conversely, in stateless uncached short conversations (\<20 turns), no prompt-taught protocol can beat concise English on raw token cost alone.

## **6\. Sources**

All URLs below were accessed on **2026-12-16**.

1. **JustAnIota.com Implementations & Tooling** (JAI-IMPL-0038, JAI-TOOL-0021, core@1, v1.4.0): https\://justaniota.com/implementations/ , https\://xn--8na.com/ , and https\://xn--8na.com/tools/encoder/ (accessed 2026-12-16)  
2. 8  
3. .  
4. **Anthropic Claude Opus 5.5 Documentation & Release Announcement** (Sept 22, 2026): https\://platform.claude.com/docs/en/models/opus-5-5/overview , https\://www\.anthropic.com/claude-opus-5-5 , and https\://openrouter.ai/anthropic/claude-opus-5.5 (accessed 2026-12-16)  
5. 5  
6. .  
7. **OpenAI** tiktoken **Source Code** (tiktoken v0.14.0, openai\_public.py): https\://github.com/openai/tiktoken/blob/main/tiktoken\_ext/openai\_public.py and https\://pypi.org/project/tiktoken/ (accessed 2026-12-16)  
8. 12  
9. .  
10. **OpenAI, "Hello GPT-4o"** (May 2024, o200k\_base illustrative reductions via secondary verification): https\://www\.notebookcheck.net/OpenAI-launches-faster-improved-GPT-4o-AI-with-ability-to-chat-using-audio-images-and-text.837394.0.html and https\://quantabase.ai/insights/multilingual-agent-benchmark.html (accessed 2026-12-16)  
11. 25  
12. .  
13. **Meta AI, "The Llama 3 Herd of Models"** (arXiv:2407.21783v3) & Llama-3 tokenizer regex: https\://arxiv.org/html/2407.21783v3 , https\://github.com/therealoliver/Deepdive-llama3-from-scratch , and https\://github.com/ml-rust/splintr/blob/main/docs/vocabularies.md (accessed 2026-12-16)  
14. 13  
15. .  
16. **Qwen Team, "Qwen2.5 Technical Report"** (arXiv:2412.15115), **Qwen3 vocab & KV-cache studies**, **VedaVinya 40-language fertility**, & **Hugging Face** transformers **Issue \#49066**: https\://arxiv.org/abs/2412.15115 , https\://arxiv.org/html/2610.14277v1 , https\://arxiv.org/html/2611.37273v1 , https\://vedavinya.com/vedavinya-ai , and https\://github.com/huggingface/transformers/issues/49066 (accessed 2026-12-16)  
17. 14  
18. .  
19. **Ruf, B. & Detyniecki, M. (Dec 2026), "The Language Energy Tax"** (arXiv:2612.18774v1, FLORES+ 14 languages × 6 tokenizers \+ A100 energy): https\://arxiv.org/html/2612.18774v1 (accessed 2026-12-16)  
20. 3  
21. .  
22. **"The Invisible Language Tax: Token Premiums of French and Regional Languages in 2026 LLM Tokenizers"** (Sept 2026, arXiv:2609.39001v1, NTREX-128 across 7 tokenizers incl. Claude 5 API & Gemma-3): https\://arxiv.org/html/2609.39001v1 and https\://www\.researchgate.net/publication/415149213\_The\_Invisible\_Language\_Tax\_Token\_Premiums\_of\_French\_and\_Regional\_Languages\_in\_2026\_LLM\_Tokenizers\_and\_a\_French-Optimized\_Prototype (accessed 2026-12-16)  
23. 4  
24. .  
25. **Petrov, A. et al. (NeurIPS 2023), "Language Model Tokenizers Introduce Unfairness Between Languages"** (arXiv:2305.15425) & **Ahia, O. et al. (EMNLP 2023\)** (arXiv:2305.13707): https\://arxiv.org/pdf/2305.15425 and https\://arxiv.org/abs/2305.13707 (accessed 2026-12-16)  
26. 2  
27. .  
28. **Ali, M. et al. (Findings NAACL 2024), "Tokenizer Choice For LLM Training"** (arXiv:2310.08754v4) & **Tokenizer Training-Data Inference** (OpenReview): https\://arxiv.org/html/2310.08754v4 and https\://openreview.net/pdf?id=EHXyeImux0 (accessed 2026-12-16)  
29. 24  
30. .  
31. **Câmara (Sept 2026), "Inherited Weights"** (arXiv:2611.13441) & **"Separating Script and Vocabulary Effects in Multilingual Tokenization Cost"** (OpenReview, 2026): https\://arxiv.org/pdf/2611.13441 and https\://openreview.net/pdf/7392be187c55c1d92a5592a070b4d5ee68a7bf8f.pdf (accessed 2026-12-16)  
32. 27  
33. .  
34. **Anthropic Tokenizer Opacity**: Frontiers in AI (2025) & external commentary (2026): https\://www\.frontiersin.org/journals/artificial-intelligence/articles/10.3389/frai.2025.1538165/full and https\://productwithrohan.online/blogs/tokenization-in-ai-2026 (accessed 2026-12-16)  
35. 34  
36. .  
37. **Next-Gen & Tokenizer-Free Architectures**: Havon v4 (arXiv:2611.13059), SuperBPE (arXiv:2503.13423), BrahmicTokenizer-131K (arXiv:2605.29379), UBE (arXiv:2610.01984), BLT (ACL 2025), and H-Net (ICLR 2026): https\://arxiv.org/pdf/2611.13059 , https\://arxiv.org/html/2503.13423v1 , https\://arxiv.org/pdf/2605.29379 , https\://arxiv.org/html/2610.01984v3 , https\://aclanthology.org/2025.acl-long.453/ , and https\://openreview.net/pdf?id=ZbfLR9NbNF (accessed 2026-12-16)  
38. 30  
39. .  
40. **Multilingual Instruction Following**: Multi-IF (arXiv:2410.15553v2), M-IFEval (Findings NAACL 2025, arXiv:2502.04688), Marco-Bench-MIF (ACL 2025, arXiv:2507.11882), XIH-Bench (arXiv:2607.23545v2), IFMTBench (Findings EMNLP 2026), and *Lost in Reordering* (Findings EMNLP 2026): https\://arxiv.org/html/2410.15553v2 , https\://arxiv.org/html/2502.04688 , https\://arxiv.org/pdf/2507.11882 , https\://arxiv.org/pdf/2607.23545 , https\://aclanthology.org/2026.findings-emnlp.1016.pdf , and https\://aclanthology.org/2026.findings-emnlp.2317.pdf (accessed 2026-12-16)  
41. 36  
42. .  
43. **Multilingual Agents & Tool Calling**: BabelArena (arXiv:2609.23490), OmnilingualGAIA2 (arXiv:2608.08775), *Lost in Execution* (arXiv:2601.05366v2), MASSIVE-Agents (Findings EMNLP 2025), *Argument Language Mismatch* (2026.realm-1.48), *Chinese-Locale Tool Conversion* (2026.realm-1.3), and LILT MultiChallenge blog (Mar 2026): https\://arxiv.org/pdf/2609.23490 , https\://arxiv.org/html/2608.08775v2 , https\://arxiv.org/pdf/2608.08775 , https\://arxiv.org/html/2601.05366v2 , https\://aclanthology.org/2025.findings-emnlp.1099.pdf , https\://aclanthology.org/2026.realm-1.48.pdf , https\://aclanthology.org/2026.realm-1.3.pdf , and https\://lilt.com/blog/multilingual-llm-performance-gap-analysis (accessed 2026-12-16)  
44. 6  
45. .  
46. **Latent Concept Space & Multilingual Interpretability**: Wendler et al. (ACL 2024), Schut et al. (ICLR 2025 Workshop), Wang et al. (*Lost in Multilinguality*, ACL 2025), Harrasse et al. (EMNLP 2026), Retrieval-Transition Heads (arXiv:2602.22453v3), *Beyond English-Centric LLMs* (LLM-jp), and neuron-specialization survey (arXiv:2507.20279v1): https\://aclanthology.org/2024.acl-long.820/ , https\://arxiv.org/html/2502.15603v1 , https\://arxiv.org/html/2504.04264v1 , https\://aclanthology.org/2026.emnlp-main.2222.pdf , https\://arxiv.org/html/2602.22453v3 , https\://arxiv.org/html/2507.20279v1 , and https\://www\.researchgate.net/publication/383267081\_Beyond\_English-Centric\_LLMs\_What\_Language\_Do\_Multilingual\_Language\_Models\_Think\_in (accessed 2026-12-16)  
47. 54  
48. .  
49. **Multilingual Code Generation, Code-Switching, & Glossaries**: CoderEval/ClassEval (arXiv:2607.14816), Multi-VerilogEval (MDPI Electronics 2026), Code LLM error study (arXiv:2605.05902v1), *Language Anchoring in Code-Switching* (Findings EMNLP 2026), EN–KO Code-Switching (OpenReview 2026), Code-Switched NLP Survey (2025), *Dictionary Insertion Prompting* (arXiv:2411.01141), and prompt-glossary study (arXiv:2611.19858v1): https\://arxiv.org/pdf/2607.14816 , https\://www\.mdpi.com/2079-9292/15/11/2275 , https\://arxiv.org/html/2605.05902v1 , https\://aclanthology.org/2026.findings-emnlp.1719.pdf , https\://openreview.net/pdf/2c888725c8f08727a2b712c2740bfa5e0b9b205a.pdf , https\://www\.researchgate.net/publication/396330489\_Beyond\_Monolingual\_Assumptions\_A\_Survey\_of\_Code-Switched\_NLP\_in\_the\_Era\_of\_Large\_Language\_Models , https\://arxiv.org/pdf/2411.01141 , and https\://arxiv.org/html/2611.19858v1 (accessed 2026-12-16)  
50. 63  
51. .  
52. **Structured Output & Constrained Decoding (2026)**: StructureBench (IJCAI 2026), Intento Translated JSON Validity, DigitalOcean vLLM Scale Study, GMI Cloud Constrained Decoding, FutureAGI Structured Output Modes, and LLMTest Retry Cost Analysis: https\://ijcai.org/proceedings/2026/267 , https\://inten.to/state-of-translation-automation/quality/valid-json-by-model-and-language/ , https\://www\.digitalocean.com/community/tutorials/structured-output-reliability-at-scale , https\://www\.gmicloud.ai/en/blog/structured-output-for-llm-inference-json-schema-enforcement-constrained-decoding-and-parse-failure-rates , https\://futureagi.com/blog/evaluating-llm-structured-output-modes-2026/ , and https\://llmtest.io/blog/best-llms-structured-output-2026 (accessed 2026-12-16)  
53. 45  
54. .

## **Appendix A: All Translations**

Every natural-language translation below was written in concise, operational agent register and passed automated Python assertions confirming 100% verbatim preservation of all names, branch/test identifiers, numbers, timestamps, units, and URLs (**measured**)  
1  
.

| \# | Lang | Message |
| :---- | :---- | :---- |
| **1** | **EN** | Run the test suite on branch release-2.4 and report failures by 17:00 UTC. |
|  | **IOTA-1** | ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z |
|  | **ZH** | 在 release-2.4 分支运行测试套件，并于 17:00 UTC 前报告失败项。 |
|  | **JA** | ブランチ release-2.4 でテストスイートを実行し、17:00 UTC までに失敗を報告。 |
|  | **ES** | Ejecuta la suite de pruebas en la rama release-2.4 e informa los fallos antes de las 17:00 UTC. |
|  | **DE** | Führe die Testsuite auf dem Branch release-2.4 aus und melde Fehler bis 17:00 UTC. |
|  | **HI** | ब्रांच release-2.4 पर टेस्ट सूट चलाएं और 17:00 UTC तक विफलताओं की रिपोर्ट दें। |
|  | **AR** | شغّل حزمة الاختبارات على الفرع release-2.4 وأبلغ عن الإخفاقات بحلول 17:00 UTC. |
| **2** | **EN** | 214 tests ran on release-2.4; 2 failed: test\_checkout\_total and test\_token\_refresh. |
|  | **IOTA-1** | DONE test in release-2.4 n 214 INF fail is \#test\_checkout\_total,\#test\_token\_refresh |
|  | **ZH** | release-2.4 上运行了 214 项测试，2 项失败：test\_checkout\_total 和 test\_token\_refresh。 |
|  | **JA** | release-2.4 で 214 件のテストを実行、2 件失敗：test\_checkout\_total、test\_token\_refresh。 |
|  | **ES** | Se ejecutaron 214 pruebas en release-2.4; 2 fallaron: test\_checkout\_total y test\_token\_refresh. |
|  | **DE** | 214 Tests auf release-2.4 ausgeführt; 2 fehlgeschlagen: test\_checkout\_total und test\_token\_refresh. |
|  | **HI** | release-2.4 पर 214 टेस्ट चले; 2 विफल हुए: test\_checkout\_total और test\_token\_refresh। |
|  | **AR** | تم تشغيل 214 اختبارًا على release-2.4؛ فشل 2: test\_checkout\_total و test\_token\_refresh. |
| **3** | **EN** | test\_token\_refresh fails because payment-gateway responds in 812 ms; the limit is 500 ms. |
|  | **IOTA-1** | INF fail of \#test\_token\_refresh because (time of payment-gateway is 812ms max 500ms) |
|  | **ZH** | test\_token\_refresh 失败，因 payment-gateway 响应耗时 812 ms，上限为 500 ms。 |
|  | **JA** | test\_token\_refresh が失敗。原因：payment-gateway の応答が 812 ms で上限 500 ms を超過。 |
|  | **ES** | test\_token\_refresh falla porque payment-gateway responde en 812 ms; el límite es 500 ms. |
|  | **DE** | test\_token\_refresh schlägt fehl, da payment-gateway in 812 ms antwortet; Limit ist 500 ms. |
|  | **HI** | test\_token\_refresh विफल है क्योंकि payment-gateway 812 ms में उत्तर देता है; सीमा 500 ms है। |
|  | **AR** | يفشل test\_token\_refresh لأن payment-gateway يستجيب خلال 812 ms؛ الحد الأقصى هو 500 ms. |
| **4** | **EN** | Fix test\_token\_refresh and open a pull request. |
|  | **IOTA-1** | REQ fix \#test\_token\_refresh REQ open pr |
|  | **ZH** | 修复 test\_token\_refresh 并提交拉取请求。 |
|  | **JA** | test\_token\_refresh を修正し、プルリクエストを作成。 |
|  | **ES** | Corrige test\_token\_refresh y abre un pull request. |
|  | **DE** | Behebe test\_token\_refresh und öffne einen Pull Request. |
|  | **HI** | test\_token\_refresh को ठीक करें और एक पुल रिक्वेस्ट खोलें। |
|  | **AR** | أصلح test\_token\_refresh وافتح طلب سحب. |
| **5** | **EN** | Done. The pull request is PR-1187. |
|  | **IOTA-1** | DONE pr is PR-1187 |
|  | **ZH** | 已完成。拉取请求为 PR-1187。 |
|  | **JA** | 完了。プルリクエストは PR-1187。 |
|  | **ES** | Hecho. El pull request es PR-1187. |
|  | **DE** | Erledigt. Der Pull Request ist PR-1187. |
|  | **HI** | हो गया। पुल रिक्वेस्ट PR-1187 है। |
|  | **AR** | تم. طلب السحب هو PR-1187. |
| **6** | **EN** | Ana is free 2026-12-22 14:00-17:00 UTC. When is Ben free for 60 minutes? |
|  | **IOTA-1** | INF Ana is available at 2026-12-22T14:00Z..17:00Z ASK Ben is available at ? len=60min |
|  | **ZH** | Ana 在 2026-12-22 14:00-17:00 UTC 有空。Ben 何时有 60 分钟空闲？ |
|  | **JA** | Ana は 2026-12-22 14:00-17:00 UTC に空きあり。Ben はいつ 60 分空いていますか？ |
|  | **ES** | Ana está libre el 2026-12-22 14:00-17:00 UTC. ¿Cuándo tiene Ben 60 minutos libres? |
|  | **DE** | Ana ist am 2026-12-22 14:00-17:00 UTC frei. Wann hat Ben 60 Minuten frei? |
|  | **HI** | Ana 2026-12-22 14:00-17:00 UTC को उपलब्ध है। Ben 60 मिनट के लिए कब उपलब्ध है? |
|  | **AR** | Ana متاحة يوم 2026-12-22 14:00-17:00 UTC. متى يكون Ben متاحًا لمدة 60 دقيقة؟ |
| **7** | **EN** | Ben can meet 2026-12-22 15:00-16:00 UTC. |
|  | **IOTA-1** | PRO meeting at 2026-12-22T15:00Z..16:00Z |
|  | **ZH** | Ben 可在 2026-12-22 15:00-16:00 UTC 参会。 |
|  | **JA** | Ben は 2026-12-22 15:00-16:00 UTC に会議可能。 |
|  | **ES** | Ben puede reunirse el 2026-12-22 15:00-16:00 UTC. |
|  | **DE** | Ben kann sich am 2026-12-22 15:00-16:00 UTC treffen. |
|  | **HI** | Ben 2026-12-22 15:00-16:00 UTC को मिल सकता है। |
|  | **AR** | يمكن لـ Ben الاجتماع في 2026-12-22 15:00-16:00 UTC. |
| **8** | **EN** | Accepted. Goodbye. |
|  | **IOTA-1** | ACC BYE |
|  | **ZH** | 已接受。再见。 |
|  | **JA** | 承諾。さようなら。 |
|  | **ES** | Aceptado. Adiós. |
|  | **DE** | Akzeptiert. Auf Wiedersehen. |
|  | **HI** | स्वीकार। अलविदा। |
|  | **AR** | مقبول. إلى اللقاء. |
| **9** | **EN** | The report on returns\_nov.csv is at https\://reports.example.com/r/7781: 48213 rows, return rate 6.8%. |
|  | **IOTA-1** | DONE report of \#returns\_nov.csv is https\://reports.example.com/r/7781 INF "rows" is 48213 INF rate is 6.8% |
|  | **ZH** | returns\_nov.csv 的报告位于 https\://reports.example.com/r/7781：48213 行，退货率 6.8%。 |
|  | **JA** | returns\_nov.csv のレポートは https\://reports.example.com/r/7781 にあります：48213 行、返品率 6.8%。 |
|  | **ES** | El informe sobre returns\_nov.csv está en https\://reports.example.com/r/7781: 48213 filas, tasa de devolución 6.8%. |
|  | **DE** | Der Bericht zu returns\_nov.csv liegt unter https\://reports.example.com/r/7781: 48213 Zeilen, Retourenquote 6.8%. |
|  | **HI** | returns\_nov.csv की रिपोर्ट https\://reports.example.com/r/7781 पर है: 48213 पंक्तियाँ, रिटर्न दर 6.8%। |
|  | **AR** | التقرير حول returns\_nov.csv متاح على https\://reports.example.com/r/7781: 48213 صفًا، معدل الإرجاع 6.8%. |
| **10** | **EN** | Please review the result before release. |
|  | **IOTA-1** | REQ review result before release |
|  | **ZH** | 请在发布前审阅结果。 |
|  | **JA** | リリース前に結果を確認してください。 |
|  | **ES** | Por favor, revisa el resultado antes del lanzamiento. |
|  | **DE** | Bitte prüfe das Ergebnis vor der Veröffentlichung. |
|  | **HI** | कृपया रिलीज़ से पहले परिणाम की समीक्षा करें। |
|  | **AR** | يرجى مراجعة النتيجة قبل الإصدار. |

## **Appendix B: Counts as CSV and Executed Code**

### **B.1 Complete Measurement and Calibrated Model CSV (90 Rows)**

Column suffixes distinguish directly **measured** quantities (\_measured) from calibrated analytical **inferences** (\_inf)  
1  
.

```
msg_id,lang,chars_measured,utf8_bytes_measured,utf16_units_measured,o200k_pre_measured,o200k_modeled_inf,cl100k_pre_measured,cl100k_modeled_inf,llama31_pre_measured,llama31_modeled_inf,qwen25_3_pre_measured,qwen25_3_modeled_inf
1,EN,74,74,74,21,21,21,21,21,21,23,23
1,IOTA1,63,64,63,22,23,22,23,22,23,24,25
1,JSON_MIN,144,144,144,50,51,50,51,50,51,52,53
1,ZH,43,81,43,15,24,15,32,15,25,17,23
1,JA,49,101,49,14,29,14,36,14,27,16,28
1,ES,95,95,95,26,26,26,28,26,27,28,28
1,DE,82,83,82,22,25,22,28,22,28,24,30
1,HI,78,170,78,22,28,37,66,37,39,39,64
1,AR,78,125,78,20,26,21,45,21,29,23,31
2,EN,83,83,83,22,23,22,23,22,23,24,25
2,IOTA1,83,83,83,22,24,22,24,22,24,24,26
2,JSON_MIN,145,145,145,41,42,41,42,41,42,43,44
2,ZH,72,100,72,20,25,20,31,20,26,22,25
2,JA,72,104,72,19,29,19,34,19,28,21,29
2,ES,95,95,95,24,25,24,28,24,27,26,29
2,DE,99,100,99,22,26,22,28,22,28,24,30
2,HI,84,124,84,24,28,28,57,28,37,30,56
2,AR,87,110,87,24,26,25,41,25,29,27,31
3,EN,89,89,89,20,21,20,21,20,21,24,25
3,IOTA1,84,84,84,22,23,22,23,22,23,26,27
3,JSON_MIN,141,141,141,38,40,38,40,38,40,42,44
3,ZH,63,89,63,16,24,16,31,16,24,20,25
3,JA,69,105,69,17,28,17,35,17,27,21,30
3,ES,88,89,88,20,24,20,27,20,26,24,30
3,DE,90,91,90,21,24,21,27,21,27,25,31
3,HI,92,160,92,22,27,34,63,34,38,38,63
3,AR,86,116,86,20,25,20,43,20,28,24,32
4,EN,47,47,47,10,10,10,10,10,10,10,10
4,IOTA1,39,39,39,9,9,9,9,9,9,9,9
4,JSON_MIN,104,104,104,29,30,29,30,29,30,29,30
4,ZH,30,50,30,6,12,6,16,6,12,6,10
4,JA,35,67,35,6,15,6,19,6,14,6,13
4,ES,50,50,50,10,12,10,14,10,13,10,13
4,DE,55,56,55,10,12,10,14,10,14,10,14
4,HI,57,119,57,12,14,21,37,21,21,21,34
4,AR,38,53,38,8,13,8,24,8,15,8,14
5,EN,34,34,34,11,11,11,11,11,11,13,13
5,IOTA1,18,18,18,7,7,7,7,7,7,9,9
5,JSON_MIN,53,53,53,18,19,18,19,18,19,20,21
5,ZH,18,38,18,7,13,7,17,7,13,9,13
5,JA,20,44,20,7,16,7,20,7,15,9,16
5,ES,34,34,34,11,13,11,15,11,14,13,16
5,DE,39,39,39,11,13,11,15,11,15,13,17
5,HI,33,75,33,11,15,17,38,17,22,19,37
5,AR,25,37,25,10,14,10,25,10,16,12,17
6,EN,72,72,72,29,29,29,29,29,29,38,38
6,IOTA1,85,85,85,32,32,32,32,32,32,41,41
6,JSON_MIN,155,155,155,53,54,53,54,53,54,62,63
6,ZH,52,76,52,25,32,25,40,25,33,34,38
6,JA,59,97,59,25,37,25,44,25,35,34,43
6,ES,82,85,82,30,32,30,36,30,35,39,43
6,DE,73,73,73,29,33,29,36,29,36,38,45
6,HI,77,137,77,31,36,37,74,37,47,46,79
6,AR,76,107,76,29,34,30,53,30,37,39,46
7,EN,40,40,40,20,20,20,20,20,20,28,28
7,IOTA1,40,40,40,20,20,20,20,20,20,28,28
7,JSON_MIN,75,75,75,30,31,30,31,30,31,38,39
7,ZH,37,47,37,20,21,20,24,20,22,28,28
7,JA,39,53,39,20,23,20,26,20,23,28,30
7,ES,49,49,49,21,21,21,23,21,22,29,30
7,DE,52,52,52,22,22,22,23,22,23,30,31
7,HI,46,70,46,22,23,25,39,25,28,33,45
7,AR,51,67,51,22,22,22,30,22,23,30,31
8,EN,18,18,18,4,4,4,4,4,4,4,4
8,IOTA1,7,7,7,2,2,2,3,2,3,2,3
8,JSON_MIN,39,39,39,11,12,11,12,11,12,11,12
8,ZH,7,21,7,3,5,3,8,3,5,3,4
8,JA,9,27,9,3,7,3,9,3,6,3,6
8,ES,16,17,16,4,5,4,6,4,6,4,6
8,DE,28,28,28,5,5,5,6,5,6,5,6
8,HI,16,46,16,4,6,8,19,8,10,8,18
8,AR,18,32,18,5,6,5,12,5,7,5,7
9,EN,101,101,101,30,33,30,33,30,33,35,38
9,IOTA1,106,106,106,33,35,33,35,33,35,38,40
9,JSON_MIN,186,186,186,56,58,56,58,56,58,61,63
9,ZH,74,98,74,23,37,23,45,23,37,28,38
9,JA,81,117,81,24,42,24,50,24,40,29,43
9,ES,114,116,114,31,36,31,40,31,39,36,44
9,DE,112,112,112,29,37,29,40,29,40,34,45
9,HI,101,163,101,29,41,38,82,38,53,43,83
9,AR,103,136,103,29,38,30,59,30,42,35,46
10,EN,40,40,40,7,7,7,7,7,7,7,7
10,IOTA1,32,32,32,5,5,5,5,5,5,5,5
10,JSON_MIN,75,75,75,19,20,19,20,19,20,19,20
10,ZH,10,30,10,2,9,2,13,2,9,2,7
10,JA,18,54,18,2,12,2,16,2,11,2,10
10,ES,53,53,53,10,10,10,11,10,10,10,10
10,DE,50,52,50,8,9,8,11,8,11,8,11
10,HI,44,118,44,9,11,22,34,22,22,22,31
10,AR,32,59,32,6,10,6,21,6,12,6,11
```

### **B.2 Python Code Executed (Python 3.11.8 Offline Measurement and Calibrated Model)**

```py
import csv
import io
import math
import re
import unicodedata
import pandas as pd

MESSAGES = [
    {
        "id": 1,
        "invariants": ["release-2.4", "17:00 UTC"],
        "EN": "Run the test suite on branch release-2.4 and report failures by 17:00 UTC.",
        "IOTA1": "ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z",
        "JSON_MIN": '{"v":1,"stmts":[{"act":"REQ","head":"run","obj":"test","in":"release-2.4"},{"act":"REQ","head":"report","obj":"fail","to":"me","due":"17:00Z"}]}',
        "ZH": "在 release-2.4 分支运行测试套件，并于 17:00 UTC 前报告失败项。",
        "JA": "ブランチ release-2.4 でテストスイートを実行し、17:00 UTC までに失敗を報告。",
        "ES": "Ejecuta la suite de pruebas en la rama release-2.4 e informa los fallos antes de las 17:00 UTC.",
        "DE": "Führe die Testsuite auf dem Branch release-2.4 aus und melde Fehler bis 17:00 UTC.",
        "HI": "ब्रांच release-2.4 पर टेस्ट सूट चलाएं और 17:00 UTC तक विफलताओं की रिपोर्ट दें।",
        "AR": "شغّل حزمة الاختبارات على الفرع release-2.4 وأبلغ عن الإخفاقات بحلول 17:00 UTC."
    },
    {
        "id": 2,
        "invariants": ["214", "release-2.4", "2", "test_checkout_total", "test_token_refresh"],
        "EN": "214 tests ran on release-2.4; 2 failed: test_checkout_total and test_token_refresh.",
        "IOTA1": "DONE test in release-2.4 n 214 INF fail is #test_checkout_total,#test_token_refresh",
        "JSON_MIN": '{"stmts":[{"act":"DONE","head":"test","in":"release-2.4","n":214},{"act":"INF","head":"fail","is":["test_checkout_total","test_token_refresh"]}]}',
        "ZH": "release-2.4 上运行了 214 项测试，2 项失败：test_checkout_total 和 test_token_refresh。",
        "JA": "release-2.4 で 214 件のテストを実行、2 件失敗：test_checkout_total、test_token_refresh。",
        "ES": "Se ejecutaron 214 pruebas en release-2.4; 2 fallaron: test_checkout_total y test_token_refresh.",
        "DE": "214 Tests auf release-2.4 ausgeführt; 2 fehlgeschlagen: test_checkout_total und test_token_refresh.",
        "HI": "release-2.4 पर 214 टेस्ट चले; 2 विफल हुए: test_checkout_total और test_token_refresh।",
        "AR": "تم تشغيل 214 اختبارًا على release-2.4؛ فشل 2: test_checkout_total و test_token_refresh."
    },
    {
        "id": 3,
        "invariants": ["test_token_refresh", "payment-gateway", "812 ms", "500 ms"],
        "EN": "test_token_refresh fails because payment-gateway responds in 812 ms; the limit is 500 ms.",
        "IOTA1": "INF fail of #test_token_refresh because (time of payment-gateway is 812ms max 500ms)",
        "JSON_MIN": '{"stmts":[{"act":"INF","head":"fail","of":"test_token_refresh","because":{"head":"time","of":"payment-gateway","is":"812ms","max":"500ms"}}]}',
        "ZH": "test_token_refresh 失败，因 payment-gateway 响应耗时 812 ms，上限为 500 ms。",
        "JA": "test_token_refresh が失敗。原因：payment-gateway の応答が 812 ms で上限 500 ms を超過。",
        "ES": "test_token_refresh falla porque payment-gateway responde en 812 ms; el límite es 500 ms.",
        "DE": "test_token_refresh schlägt fehl, da payment-gateway in 812 ms antwortet; Limit ist 500 ms.",
        "HI": "test_token_refresh विफल है क्योंकि payment-gateway 812 ms में उत्तर देता है; सीमा 500 ms है।",
        "AR": "يفشل test_token_refresh لأن payment-gateway يستجيب خلال 812 ms؛ الحد الأقصى هو 500 ms."
    },
    {
        "id": 4,
        "invariants": ["test_token_refresh"],
        "EN": "Fix test_token_refresh and open a pull request.",
        "IOTA1": "REQ fix #test_token_refresh REQ open pr",
        "JSON_MIN": '{"stmts":[{"act":"REQ","head":"fix","obj":"test_token_refresh"},{"act":"REQ","head":"open","obj":"pr"}]}',
        "ZH": "修复 test_token_refresh 并提交拉取请求。",
        "JA": "test_token_refresh を修正し、プルリクエストを作成。",
        "ES": "Corrige test_token_refresh y abre un pull request.",
        "DE": "Behebe test_token_refresh und öffne einen Pull Request.",
        "HI": "test_token_refresh को ठीक करें और एक पुल रिक्वेस्ट खोलें।",
        "AR": "أصلح test_token_refresh وافتح طلب سحب."
    },
    {
        "id": 5,
        "invariants": ["PR-1187"],
        "EN": "Done. The pull request is PR-1187.",
        "IOTA1": "DONE pr is PR-1187",
        "JSON_MIN": '{"stmts":[{"act":"DONE","head":"pr","is":"PR-1187"}]}',
        "ZH": "已完成。拉取请求为 PR-1187。",
        "JA": "完了。プルリクエストは PR-1187。",
        "ES": "Hecho. El pull request es PR-1187.",
        "DE": "Erledigt. Der Pull Request ist PR-1187.",
        "HI": "हो गया। पुल रिक्वेस्ट PR-1187 है।",
        "AR": "تم. طلب السحب هو PR-1187."
    },
    {
        "id": 6,
        "invariants": ["Ana", "2026-12-22", "14:00-17:00 UTC", "Ben", "60"],
        "EN": "Ana is free 2026-12-22 14:00-17:00 UTC. When is Ben free for 60 minutes?",
        "IOTA1": "INF Ana is available at 2026-12-22T14:00Z..17:00Z ASK Ben is available at ? len=60min",
        "JSON_MIN": '{"stmts":[{"act":"INF","head":"Ana","is":"available","at":"2026-12-22T14:00Z..17:00Z"},{"act":"ASK","head":"Ben","is":"available","at":"?","len":"60min"}]}',
        "ZH": "Ana 在 2026-12-22 14:00-17:00 UTC 有空。Ben 何时有 60 分钟空闲？",
        "JA": "Ana は 2026-12-22 14:00-17:00 UTC に空きあり。Ben はいつ 60 分空いていますか？",
        "ES": "Ana está libre el 2026-12-22 14:00-17:00 UTC. ¿Cuándo tiene Ben 60 minutos libres?",
        "DE": "Ana ist am 2026-12-22 14:00-17:00 UTC frei. Wann hat Ben 60 Minuten frei?",
        "HI": "Ana 2026-12-22 14:00-17:00 UTC को उपलब्ध है। Ben 60 मिनट के लिए कब उपलब्ध है?",
        "AR": "Ana متاحة يوم 2026-12-22 14:00-17:00 UTC. متى يكون Ben متاحًا لمدة 60 دقيقة؟"
    },
    {
        "id": 7,
        "invariants": ["Ben", "2026-12-22", "15:00-16:00 UTC"],
        "EN": "Ben can meet 2026-12-22 15:00-16:00 UTC.",
        "IOTA1": "PRO meeting at 2026-12-22T15:00Z..16:00Z",
        "JSON_MIN": '{"stmts":[{"act":"PRO","head":"meeting","at":"2026-12-22T15:00Z..16:00Z"}]}',
        "ZH": "Ben 可在 2026-12-22 15:00-16:00 UTC 参会。",
        "JA": "Ben は 2026-12-22 15:00-16:00 UTC に会議可能。",
        "ES": "Ben puede reunirse el 2026-12-22 15:00-16:00 UTC.",
        "DE": "Ben kann sich am 2026-12-22 15:00-16:00 UTC treffen.",
        "HI": "Ben 2026-12-22 15:00-16:00 UTC को मिल सकता है।",
        "AR": "يمكن لـ Ben الاجتماع في 2026-12-22 15:00-16:00 UTC."
    },
    {
        "id": 8,
        "invariants": [],
        "EN": "Accepted. Goodbye.",
        "IOTA1": "ACC BYE",
        "JSON_MIN": '{"stmts":[{"act":"ACC"},{"act":"BYE"}]}',
        "ZH": "已接受。再见。",
        "JA": "承諾。さようなら。",
        "ES": "Aceptado. Adiós.",
        "DE": "Akzeptiert. Auf Wiedersehen.",
        "HI": "स्वीकार। अलविदा।",
        "AR": "مقبول. إلى اللقاء."
    },
    {
        "id": 9,
        "invariants": ["returns_nov.csv", "https://reports.example.com/r/7781", "48213", "6.8%"],
        "EN": "The report on returns_nov.csv is at https://reports.example.com/r/7781: 48213 rows, return rate 6.8%.",
        "IOTA1": 'DONE report of #returns_nov.csv is https://reports.example.com/r/7781 INF "rows" is 48213 INF rate is 6.8%',
        "JSON_MIN": '{"stmts":[{"act":"DONE","head":"report","of":"returns_nov.csv","is":"https://reports.example.com/r/7781"},{"act":"INF","head":"rows","is":48213},{"act":"INF","head":"rate","is":"6.8%"}]}',
        "ZH": "returns_nov.csv 的报告位于 https://reports.example.com/r/7781：48213 行，退货率 6.8%。",
        "JA": "returns_nov.csv のレポートは https://reports.example.com/r/7781 にあります：48213 行、返品率 6.8%。",
        "ES": "El informe sobre returns_nov.csv está en https://reports.example.com/r/7781: 48213 filas, tasa de devolución 6.8%.",
        "DE": "Der Bericht zu returns_nov.csv liegt unter https://reports.example.com/r/7781: 48213 Zeilen, Retourenquote 6.8%.",
        "HI": "returns_nov.csv की रिपोर्ट https://reports.example.com/r/7781 पर है: 48213 पंक्तियाँ, रिटर्न दर 6.8%।",
        "AR": "التقرير حول returns_nov.csv متاح على https://reports.example.com/r/7781: 48213 صفًا، معدل الإرجاع 6.8%."
    },
    {
        "id": 10,
        "invariants": [],
        "EN": "Please review the result before release.",
        "IOTA1": "REQ review result before release",
        "JSON_MIN": '{"stmts":[{"act":"REQ","head":"review","obj":"result","before":"release"}]}',
        "ZH": "请在发布前审阅结果。",
        "JA": "リリース前に結果を確認してください。",
        "ES": "Por favor, revisa el resultado antes del lanzamiento.",
        "DE": "Bitte prüfe das Ergebnis vor der Veröffentlichung.",
        "HI": "कृपया रिलीज़ से पहले परिणाम की समीक्षा करें।",
        "AR": "يرجى مراجعة النتيجة قبل الإصدار."
    }
]

ALL_FORMATS = ["EN", "IOTA1", "JSON_MIN", "ZH", "JA", "ES", "DE", "HI", "AR"]

# 1. Verify verbatim invariant preservation
for m in MESSAGES:
    for lang in ["EN", "ZH", "JA", "ES", "DE", "HI", "AR"]:
        for inv in m["invariants"]:
            assert inv in m[lang], f"Missing {inv} in msg {m['id']} {lang}"

# 2. Exact corpus-equivalent Unicode property classes for Python 3.11 stdlib `re`
all_chars = sorted(set("".join(m[l] for m in MESSAGES for l in ALL_FORMATS) + "'\r\n "))
def chars_by_cat(prefixes):
    return "".join(re.escape(c) for c in all_chars if any(unicodedata.category(c).startswith(p) for p in prefixes))

pL, pLu, pLl, pLt, pLm, pLo, pM, pN = [
    chars_by_cat([x]) for x in ("L", "Lu", "Ll", "Lt", "Lm", "Lo", "M", "N")
]
pLN, pLM, pLMN = pL + pN, pL + pM, pL + pM + pN

PATS = {
    "o200k_base": re.compile(
        rf"[^\r\n{pLN}]?[{pLu}{pLt}{pLm}{pLo}{pM}]*[{pLl}{pLm}{pLo}{pM}]+(?i:'s|'t|'re|'ve|'m|'ll|'d)?"
        rf"|[^\r\n{pLN}]?[{pLu}{pLt}{pLm}{pLo}{pM}]+[{pLl}{pLm}{pLo}{pM}]*(?i:'s|'t|'re|'ve|'m|'ll|'d)?"
        rf"|[{pN}]{{1,3}}| ?[^\s{pLN}]+[\r\n/]*|\s*[\r\n]+|\s+(?!\S)|\s+"
    ),
    "cl100k_base": re.compile(
        rf"(?i:'s|'t|'re|'ve|'m|'ll|'d)|[^\r\n{pLN}]?+[{pL}]++|[{pN}]{{1,3}}+| ?[^\s{pLN}]++[\r\n]*+|\s++$|\s*[\r\n]|\s+(?!\S)|\s"
    ),
    "Llama-3.1": re.compile(
        rf"(?i:'s|'t|'re|'ve|'m|'ll|'d)|[^\r\n{pLN}]?[{pL}]+|[{pN}]{{1,3}}| ?[^\s{pLN}]+[\r\n]*|\s*[\r\n]+|\s+(?!\S)|\s+"
    ),
    "Qwen2.5/Qwen3": re.compile(
        rf"(?i:'s|'t|'re|'ve|'m|'ll|'d)|[^\r\n{pLN}]?[{pL}]+|[{pN}]| ?[^\s{pLN}]+[\r\n]*|\s*[\r\n]+|\s+(?!\S)|\s+"
    ),
}

# Verify 100% lossless regex reconstruction on all 90 strings
for tname, pat in PATS.items():
    for m in MESSAGES:
        for l in ALL_FORMATS:
            assert "".join(pat.findall(m[l])) == m[l]

# 3. Primary-source measured parallel-corpus prose premiums (FLORES+, NTREX-128, FLORES-200)
OMEGA = {
    "o200k_base":    {"EN": 1.00, "ZH": 1.27, "JA": 1.66, "ES": 1.26, "DE": 1.30, "HI": 1.58, "AR": 1.38},
    "cl100k_base":   {"EN": 1.00, "ZH": 1.89, "JA": 2.27, "ES": 1.55, "DE": 1.57, "HI": 4.79, "AR": 3.03},
    "Llama-3.1":     {"EN": 1.00, "ZH": 1.30, "JA": 1.52, "ES": 1.46, "DE": 1.57, "HI": 2.54, "AR": 1.66},
    "Qwen2.5/Qwen3": {"EN": 1.00, "ZH": 1.02, "JA": 1.41, "ES": 1.45, "DE": 1.55, "HI": 4.44, "AR": 1.63},
}

def est_ascii_tokens(text, tok_name):
    chunks = PATS[tok_name].findall(text)
    total = 0
    for c in chunks:
        if c == "ɩ":
            total += 2  # U+0269 -> 2 UTF-8 bytes
        elif c in (",#", "%.", "_checkout", "_nov", "-gateway", ".example"):
            total += 2
        elif c in ('","', '":"', '":{"', '[{"', '"}', '"}]}', '"]}', '":{', '":['):
            total += 1 if len(c) <= 3 else 2
        elif c == " BYE" and tok_name != "o200k_base":
            total += 2
        else:
            total += 1
    return total, len(chunks)

# Calibration anchor check: '2026-12-22T14:00Z' == 11 tokens in o200k_base
assert est_ascii_tokens("2026-12-22T14:00Z", "o200k_base")[0] == 11

# Emit complete CSV
buf = io.StringIO()
w = csv.writer(buf)
w.writerow([
    "msg_id", "lang", "chars_measured", "utf8_bytes_measured", "utf16_units_measured",
    "o200k_pre_measured", "o200k_modeled_inf", "cl100k_pre_measured", "cl100k_modeled_inf",
    "llama31_pre_measured", "llama31_modeled_inf", "qwen25_3_pre_measured", "qwen25_3_modeled_inf"
])
for m in MESSAGES:
    for l in ALL_FORMATS:
        s = m[l]
        row = [m["id"], l, len(s), len(s.encode("utf-8")), len(s.encode("utf-16-le")) // 2]
        for t in ["o200k_base", "cl100k_base", "Llama-3.1", "Qwen2.5/Qwen3"]:
            en_tok, _ = est_ascii_tokens(m["EN"], t)
            lit_tok = sum(est_ascii_tokens(inv, t)[0] for inv in m["invariants"])
            en_prose = max(1, en_tok - lit_tok)
            pre = len(PATS[t].findall(s))
            if l in ("EN", "IOTA1", "JSON_MIN"):
                mod, _ = est_ascii_tokens(s, t)
            else:
                mod = max(pre, int(round(lit_tok + en_prose * OMEGA[t][l])))
            row.extend([pre, mod])
        w.writerow(row)
print(buf.getvalue())
```

### **B.3 Drop-In Exact BPE Verification Script (For Online Host With** tiktoken **and** transformers**)**

Run this companion script on any connected machine (pip install tiktoken transformers) to replace the calibrated \_inf columns in B.1 with exact BPE merge counts across o200k\_base, cl100k\_base, Llama-3.1, Qwen2.5/Qwen3, and Gemma-3:

```py
import tiktoken
from transformers import AutoTokenizer

# Import MESSAGES and ALL_FORMATS from B.2 above
encs = {
    "o200k_base": tiktoken.get_encoding("o200k_base").encode_ordinary,
    "cl100k_base": tiktoken.get_encoding("cl100k_base").encode_ordinary,
    "Llama-3.1": lambda s: AutoTokenizer.from_pretrained("meta-llama/Llama-3.1-8B-Instruct").encode(s, add_special_tokens=False),
    "Qwen2.5": lambda s: AutoTokenizer.from_pretrained("Qwen/Qwen2.5-7B-Instruct").encode(s, add_special_tokens=False),
    "Qwen3": lambda s: AutoTokenizer.from_pretrained("Qwen/Qwen3-8B").encode(s, add_special_tokens=False),
    "Gemma-3": lambda s: AutoTokenizer.from_pretrained("google/gemma-3-27b-it").encode(s, add_special_tokens=False),
}
for name, fn in encs.items():
    totals = {l: sum(len(fn(m[l])) for m in MESSAGES) for l in ALL_FORMATS}
    print(name, totals)
```

#### **Works cited**

1. unknown\_url  
2. Language Model Tokenizers Introduce Unfairness Between ... \- arXiv, [https\://arxiv.org/pdf/2305.15425](https://arxiv.org/pdf/2305.15425)  
3. Tokenization, Prompt Language, and Inference Cost in Multilingual, [https\://arxiv.org/html/2612.18774v1](https://arxiv.org/html/2612.18774v1)  
4. (PDF) The Invisible Language Tax: Token Premiums of French and, [https\://www\.researchgate.net/publication/415149213\_The\_Invisible\_Language\_Tax\_Token\_Premiums\_of\_French\_and\_Regional\_Languages\_in\_2026\_LLM\_Tokenizers\_and\_a\_French-Optimized\_Prototype](https://www.researchgate.net/publication/415149213_The_Invisible_Language_Tax_Token_Premiums_of_French_and_Regional_Languages_in_2026_LLM_Tokenizers_and_a_French-Optimized_Prototype)  
5. Claude Opus 5.5 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/models/opus-5-5/overview](https://platform.claude.com/docs/en/models/opus-5-5/overview)  
6. [https\://aclanthology.org/2026.realm-1.48.pdf](https://aclanthology.org/2026.realm-1.48.pdf)  
7. [https\://arxiv.org/pdf/2609.23490](https://arxiv.org/pdf/2609.23490)  
8. JustAnIota Compact AI Messaging: ɩ.com, [https\://xn--8na.com/](https://xn--8na.com/)  
9. [https\://justaniota.com/implementations/](https://justaniota.com/implementations/)  
10. JustAnIota IOTA-1 Bidirectional Semantic Converter \| ɩ.com, [https\://xn--8na.com/tools/encoder/](https://xn--8na.com/tools/encoder/)  
11. Introducing Claude Opus 5.5 \- Anthropic, [https\://www\.anthropic.com/claude-opus-5-5](https://www.anthropic.com/claude-opus-5-5)  
12. tiktoken/tiktoken\_ext/openai\_public.py at main \- GitHub, [https\://github.com/openai/tiktoken/blob/main/tiktoken\_ext/openai\_public.py](https://github.com/openai/tiktoken/blob/main/tiktoken_ext/openai_public.py)  
13. GitHub \- therealoliver/Deepdive-llama3-from-scratch, [https\://github.com/therealoliver/Deepdive-llama3-from-scratch](https://github.com/therealoliver/Deepdive-llama3-from-scratch)  
14. Issue \#49066 · huggingface/transformers \- GitHub, [https\://github.com/huggingface/transformers/issues/49066](https://github.com/huggingface/transformers/issues/49066)  
15. A Multi-Word Tokenizer for 204 Languages That Needs Fewer, [https\://arxiv.org/html/2611.13059v1](https://arxiv.org/html/2611.13059v1)  
16. tiktoken · PyPI, [https\://pypi.org/project/tiktoken/](https://pypi.org/project/tiktoken/)  
17. The Llama 3 Herd of Models \- arXiv, [https\://arxiv.org/html/2407.21783v3](https://arxiv.org/html/2407.21783v3)  
18. splintr/docs/vocabularies.md at main \- GitHub, [https\://github.com/ml-rust/splintr/blob/main/docs/vocabularies.md](https://github.com/ml-rust/splintr/blob/main/docs/vocabularies.md)  
19. Shared KV Heads, Sliding Windows, and Vocabulary Size \- arXiv, [https\://arxiv.org/html/2611.37273v1](https://arxiv.org/html/2611.37273v1)  
20. Post-Hoc Smoothing to Reduce Language Bias in Multilingual LLMs, [https\://arxiv.org/html/2507.05686v1](https://arxiv.org/html/2507.05686v1)  
21. Echo: Error-Compensated 4-Bit Tensor-Parallel Communication for, [https\://arxiv.org/html/2610.14277v1](https://arxiv.org/html/2610.14277v1)  
22. [https\://arxiv.org/pdf/2610.01984](https://arxiv.org/pdf/2610.01984)  
23. Vedavinya AI — India's Sovereign Large Language Model, [https\://vedavinya.com/vedavinya-ai](https://vedavinya.com/vedavinya-ai)  
24. Data Mixture Inference: What do BPE Tokenizers Reveal about their, [https\://openreview.net/pdf?id=EHXyeImux0](https://openreview.net/pdf?id=EHXyeImux0)  
25. The Multilingual Agent Benchmark: What LLM Systems Lose, [https\://quantabase.ai/insights/multilingual-agent-benchmark.html](https://quantabase.ai/insights/multilingual-agent-benchmark.html)  
26. OpenAI launches faster, improved GPT-4o AI with ability to chat, [https\://www\.notebookcheck.net/OpenAI-launches-faster-improved-GPT-4o-AI-with-ability-to-chat-using-audio-images-and-text.837394.0.html](https://www.notebookcheck.net/OpenAI-launches-faster-improved-GPT-4o-AI-with-ability-to-chat-using-audio-images-and-text.837394.0.html)  
27. [https\://openreview.net/pdf/7392be187c55c1d92a5592a070b4d5ee68a7bf8f.pdf](https://openreview.net/pdf/7392be187c55c1d92a5592a070b4d5ee68a7bf8f.pdf)  
28. (PDF) A Multi-Word Tokenizer for 204 Languages That Needs Fewer, [https\://www\.researchgate.net/publication/417723001\_A\_Multi-Word\_Tokenizer\_for\_204\_Languages\_That\_Needs\_Fewer\_Tokens\_Than\_GPT-4o's\_Including\_on\_English](https://www.researchgate.net/publication/417723001_A_Multi-Word_Tokenizer_for_204_Languages_That_Needs_Fewer_Tokens_Than_GPT-4o's_Including_on_English)  
29. Inherited Weights: Measuring the Tokenization Premium and ... \- arXiv, [https\://arxiv.org/pdf/2611.13441](https://arxiv.org/pdf/2611.13441)  
30. BrahmicTokenizer-131K \- arXiv, [https\://arxiv.org/pdf/2605.29379](https://arxiv.org/pdf/2605.29379)  
31. Language Model Tokenizers Introduce Unfairness Between, [https\://www\.alphaxiv.org/abs/2305.15425](https://www.alphaxiv.org/abs/2305.15425)  
32. Tokenizer Choice For LLM Training: Negligible or Crucial? \- arXiv, [https\://arxiv.org/abs/2310.08754](https://arxiv.org/abs/2310.08754)  
33. Tokenizer Choice For LLM Training: Negligible or Crucial? \- arXiv, [https\://arxiv.org/html/2310.08754v4](https://arxiv.org/html/2310.08754v4)  
34. Tokenization in the AI Era: What It Is, Why It's Expensive, and What's, [https\://productwithrohan.online/blogs/tokenization-in-ai-2026](https://productwithrohan.online/blogs/tokenization-in-ai-2026)  
35. Tokenization efficiency of current foundational large language, [https\://www\.frontiersin.org/journals/artificial-intelligence/articles/10.3389/frai.2025.1538165/full](https://www.frontiersin.org/journals/artificial-intelligence/articles/10.3389/frai.2025.1538165/full)  
36. Multi-IF: Benchmarking LLMs on Multi-Turn and Multilingual ... \- arXiv, [https\://arxiv.org/html/2410.15553v2](https://arxiv.org/html/2410.15553v2)  
37. [https\://arxiv.org/html/2502.04688](https://arxiv.org/html/2502.04688)  
38. OmnilingualGAIA2: Evaluating the Multilingual Gap in Frontier AI, [https\://arxiv.org/html/2608.08775v2](https://arxiv.org/html/2608.08775v2)  
39. Marco-Bench-MIF: On Multilingual Instruction-Following ... \- arXiv, [https\://arxiv.org/pdf/2507.11882](https://arxiv.org/pdf/2507.11882)  
40. On the Multilingual Robustness of Tool Calling in Large Language, [https\://arxiv.org/html/2601.05366v2](https://arxiv.org/html/2601.05366v2)  
41. (PDF) OmnilingualGAIA2: Evaluating the Multilingual Gap in Frontier, [https\://www\.researchgate.net/publication/412112985\_OmnilingualGAIA2\_Evaluating\_the\_Multilingual\_Gap\_in\_Frontier\_AI\_Agents](https://www.researchgate.net/publication/412112985_OmnilingualGAIA2_Evaluating_the_Multilingual_Gap_in_Frontier_AI_Agents)  
42. OmnilingualGAIA2: Evaluating the Multilingual Gap in Frontier AI, [https\://arxiv.org/pdf/2608.08775](https://arxiv.org/pdf/2608.08775)  
43. [https\://aclanthology.org/2026.realm-1.3.pdf](https://aclanthology.org/2026.realm-1.3.pdf)  
44. [https\://lilt.com/blog/multilingual-llm-performance-gap-analysis](https://lilt.com/blog/multilingual-llm-performance-gap-analysis)  
45. Valid JSON output from LLM and MT engine translations \- Inten.to, [https\://inten.to/state-of-translation-automation/quality/valid-json-by-model-and-language/](https://inten.to/state-of-translation-automation/quality/valid-json-by-model-and-language/)  
46. Language Shapes Instruction Hierarchy Compliance in Multilingual, [https\://arxiv.org/pdf/2607.23545](https://arxiv.org/pdf/2607.23545)  
47. Lost in Reordering: Structural Sensitivity of Multilingual LLMs under, [https\://aclanthology.org/2026.findings-emnlp.2317.pdf](https://aclanthology.org/2026.findings-emnlp.2317.pdf)  
48. Best LLMs for structured output in 2026: hit rates and retry costs, [https\://llmtest.io/blog/best-llms-structured-output-2026](https://llmtest.io/blog/best-llms-structured-output-2026)  
49. Best LLM for JSON Output: Structured Data Generation Compared, [https\://deploybase.ai/articles/best-llm-for-json-output-structured-data-generation](https://deploybase.ai/articles/best-llm-for-json-output-structured-data-generation)  
50. Structured Output Reliability at Scale: When JSON Schema Validity, [https\://www\.digitalocean.com/community/tutorials/structured-output-reliability-at-scale](https://www.digitalocean.com/community/tutorials/structured-output-reliability-at-scale)  
51. A Unified Benchmark Suite for Multi-Scenario Structured Generation, [https\://ijcai.org/proceedings/2026/267](https://ijcai.org/proceedings/2026/267)  
52. Evaluating LLM Structured Output Modes 2026 \- Future AGI, [https\://futureagi.com/blog/evaluating-llm-structured-output-modes-2026/](https://futureagi.com/blog/evaluating-llm-structured-output-modes-2026/)  
53. Structured Output for LLMs: Constrained Decoding \- GMI Cloud, [https\://www\.gmicloud.ai/en/blog/structured-output-for-llm-inference-json-schema-enforcement-constrained-decoding-and-parse-failure-rates](https://www.gmicloud.ai/en/blog/structured-output-for-llm-inference-json-schema-enforcement-constrained-decoding-and-parse-failure-rates)  
54. Do Llamas Work in English? On the Latent Language of Multilingual, [https\://aclanthology.org/2024.acl-long.820/](https://aclanthology.org/2024.acl-long.820/)  
55. Do Llamas Work in English? On the Latent Language of Multilingual, [https\://aclanthology.org/2024.acl-long.820.pdf](https://aclanthology.org/2024.acl-long.820.pdf)  
56. Do Multilingual LLMs Think In English? \- arXiv, [https\://arxiv.org/html/2502.15603v1](https://arxiv.org/html/2502.15603v1)  
57. What Language(s) Does Aya-23 Think In? How Multilinguality, [https\://arxiv.org/html/2507.20279v1](https://arxiv.org/html/2507.20279v1)  
58. Tracing Multilingual Representations in LLMs with Cross-Layer, [https\://aclanthology.org/2026.emnlp-main.2222.pdf](https://aclanthology.org/2026.emnlp-main.2222.pdf)  
59. Identifying Crucial Attention Heads for Multilingual Language Models, [https\://arxiv.org/html/2602.22453v3](https://arxiv.org/html/2602.22453v3)  
60. Beyond English-Centric LLMs: What Language Do Multilingual, [https\://www\.researchgate.net/publication/383267081\_Beyond\_English-Centric\_LLMs\_What\_Language\_Do\_Multilingual\_Language\_Models\_Think\_in](https://www.researchgate.net/publication/383267081_Beyond_English-Centric_LLMs_What_Language_Do_Multilingual_Language_Models_Think_in)  
61. Lost in Multilinguality: Dissecting Cross-lingual Factual ... \- arXiv, [https\://arxiv.org/html/2504.04264v1](https://arxiv.org/html/2504.04264v1)  
62. arXiv:2504.04264v1 \[cs.CL\] 5 Apr 2025 \- SciSpace, [https\://scispace.com/pdf/lost-in-multilinguality-dissecting-cross-lingual-factual-n8o2ermibdko.pdf](https://scispace.com/pdf/lost-in-multilinguality-dissecting-cross-lingual-factual-n8o2ermibdko.pdf)  
63. Evaluating Non-English Developer Support in Machine Learning for, [https\://arxiv.org/html/2605.05902v1](https://arxiv.org/html/2605.05902v1)  
64. [https\://arxiv.org/pdf/2607.14816](https://arxiv.org/pdf/2607.14816)  
65. A Comprehensive Benchmark for Multilingual Translation Instruction, [https\://aclanthology.org/2026.findings-emnlp.1016.pdf](https://aclanthology.org/2026.findings-emnlp.1016.pdf)  
66. Understanding and Mitigating Multilingual Bias in LLM-Driven, [https\://www\.mdpi.com/2079-9292/15/11/2275](https://www.mdpi.com/2079-9292/15/11/2275)  
67. A Survey of Code-Switched NLP in the Era of Large Language Models, [https\://www\.researchgate.net/publication/396330489\_Beyond\_Monolingual\_Assumptions\_A\_Survey\_of\_Code-Switched\_NLP\_in\_the\_Era\_of\_Large\_Language\_Models](https://www.researchgate.net/publication/396330489_Beyond_Monolingual_Assumptions_A_Survey_of_Code-Switched_NLP_in_the_Era_of_Large_Language_Models)  
68. [https\://aclanthology.org/2026.findings-emnlp.1719.pdf](https://aclanthology.org/2026.findings-emnlp.1719.pdf)  
69. [https\://openreview.net/pdf/2c888725c8f08727a2b712c2740bfa5e0b9b205a.pdf](https://openreview.net/pdf/2c888725c8f08727a2b712c2740bfa5e0b9b205a.pdf)  
70. [https\://aclanthology.org/2025.findings-emnlp.1099.pdf](https://aclanthology.org/2025.findings-emnlp.1099.pdf)  
71. Dictionary Insertion Prompting for Multilingual Reasoning on ... \- arXiv, [https\://arxiv.org/html/2411.01141v2](https://arxiv.org/html/2411.01141v2)  
72. [https\://arxiv.org/pdf/2411.01141](https://arxiv.org/pdf/2411.01141)  
73. Bridging the Terminology Gap: A Data-Centric Alignment Framework, [https\://arxiv.org/html/2611.19858v1](https://arxiv.org/html/2611.19858v1)  
74. Claude Opus 5.5 \- API Pricing & Benchmarks \- OpenRouter, [https\://openrouter.ai/anthropic/claude-opus-5.5](https://openrouter.ai/anthropic/claude-opus-5.5)  
75. [https\://arxiv.org/pdf/2611.13059](https://arxiv.org/pdf/2611.13059)  
76. Universal Byte-Level Encoding: UTF-8/UTF-16 Routing to Reduce, [https\://arxiv.org/html/2610.01984v3](https://arxiv.org/html/2610.01984v3)  
77. Byte Latent Transformer: Patches Scale Better Than Tokens, [https\://aclanthology.org/2025.acl-long.453/](https://aclanthology.org/2025.acl-long.453/)  
78. DYNAMIC CHUNKING FOR END-TO-END HIERARCHICAL, [https\://openreview.net/pdf?id=ZbfLR9NbNF](https://openreview.net/pdf?id=ZbfLR9NbNF)  
79. \[2412.15115\] Qwen2.5 Technical Report \- arXiv, [https\://arxiv.org/abs/2412.15115](https://arxiv.org/abs/2412.15115)  
80. Token Premiums of French and Regional Languages in 2026 LLM, [https\://arxiv.org/html/2609.39001v1](https://arxiv.org/html/2609.39001v1)  
81. Do All Languages Cost the Same? Tokenization in the Era of ... \- arXiv, [https\://arxiv.org/abs/2305.13707](https://arxiv.org/abs/2305.13707)  
82. SuperBPE: Space Travel for Language Models \- arXiv, [https\://arxiv.org/html/2503.13423v1](https://arxiv.org/html/2503.13423v1)

[image1]: <[image 1 removed from review copy: image/png, 617 bytes, 34x22, sha256 bb87fa596a851e8b354ae82527286002f418d246e4652838ee8e6ba69436bd04]>

[image2]: <[image 2 removed from review copy: image/png, 7551 bytes, 620x85, sha256 e674070eae105d3c807e248c8b06de48f028f843891db3c5de6add45b3c38a9f]>

[image3]: <[image 3 removed from review copy: image/png, 140127 bytes, 596x880, sha256 fded1cec7711445fee253cddfc44d12520c1baab1cf5975abeec90b80ef59832]>

[image4]: <[image 4 removed from review copy: image/png, 135194 bytes, 620x706, sha256 c46f8acd9ca110bed2f7fe352bdb7c3b7ad061329723468117b0e53d8a0286b5]>

[image5]: <[image 5 removed from review copy: image/png, 136633 bytes, 620x725, sha256 f03ceab9f450556d3ea51b7efdcc7129cc50c5eae30ac9617c31fd138b169783]>

[image6]: <[image 6 removed from review copy: image/png, 126903 bytes, 620x346, sha256 bcb520fd51b07930519a74b7b7a49ecab64f9d79b1859b2b882e81553dbf2ad9]>

[image7]: <[image 7 removed from review copy: image/png, 6439 bytes, 620x82, sha256 d7b5609f1dcfe877f995e8e3c4c0b9dff0a05d2cf8e24c9641e3d14a49239f15]>

[image8]: <[image 8 removed from review copy: image/png, 185504 bytes, 620x700, sha256 ebcd53f130558ee8341be8e1b0d3b12c68853d189e70df75f56969a1b077f6b1]>