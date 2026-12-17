# When does a compact agent language pay for itself? Economics of IOTA-1

Research prompt 7 of 10. Independent analysis from public sources and the background in the prompt only. Prepared 2026-12-16.

**How to read this report.** All dollar figures, break-even points, latencies and percentages below come from a cost model I wrote (Python 3 standard library, full script in Appendix A). They are **estimates computed from list prices and stated assumptions, not measurements**. The only measured numbers are the December 2026 test results quoted in the prompt (token means, success counts, validator failures, bytes per token). No LLM API was called for this report.

---

## 0. Summary of findings

1. **On the measured tasks IOTA-1 cannot pay off at any primer size, because its messages were longer, not shorter.** The observed per-message saving s was negative in all three tasks: -7.5% (ci-triage), -116% (data-handoff; -78% against English's successful runs only) and -51% (scheduling). With s < 0 the language costs more even with a free primer (P = 0). With the 1,500-token primer added and Claude Opus 5.5 list prices, the estimated billed cost per conversation is 2.3x to 3.0x English with a per-conversation cache, and 2.8x to 3.2x without caching (Table 4). Per successful conversation, pooled over the 30 runs, the estimate is about $29 per 1,000 successes for IOTA-1 against about $13 for English (Table 5), even after crediting IOTA-1's 15/15 versus 13/15 success.
2. **The primer is the dominant cost in short sessions.** A 1,500-token primer is 7 to 12 times larger than an entire measured English conversation (126 to 213 message tokens). It is billed on every call: at full input price without caching, at a 5% to 10% cache-read price when cached. In a short cold-cache session (6 messages of 40 tokens), IOTA-1 at P = 1,500 loses money even with a 100% message saving. Merely to break even at s = 15% there, the primer would have to be about 90 tokens or fewer (Table 7).
3. **Prompt caching changes the economics more than the language does.** With caching, history is cheap (cache reads cost 0.02x to 0.1x input). The saving then comes mainly from output tokens, which cost 3x to 6x input across the vendors checked. With a warm, shared, cached system prompt (high-volume service), the per-call rule is simple: each message must save at least c*P/(r+2w) tokens. That is about P/150 tokens on Claude Opus 5.5, GPT-6.2 Sol and Gemini 4 Argon: 10 tokens per message at P = 1,500, 2 at P = 300 (Chart 3).
4. **Break-even depends on price ratios, not price levels.** Output/input ratio r, cache-write multiplier w and cache-read multiplier c decide where the curves cross. Anthropic Opus 5.5, OpenAI GPT-6.2 Sol and Google Gemini 4 Argon have nearly identical ratios (r = 5, c = 0.05, w = 1.25 or 1.0), so their break-even tables are almost the same (Table 2). Cheap models (Haiku 5.5, GPT-6 Luna, c = 0.1) are harsher on a primer. DeepSeek (c = 0.02, no write premium) is the most forgiving.
5. **Where it can pay: (a) bulk structured data (tables), (b) long pipelines that resend history, (c) high-volume short sessions only with a warm shared cache and a small primer.** Bulk tables and long pipelines tolerate even a 1,500-token primer (allowed primer at s = 15%: about 9,800 and 5,800 tokens respectively). In both, the net saving is close to s. Short sessions need P of about 300 tokens or less and s of at least about 20% (Table 7).
6. **Unmeasured costs could easily erase a saving.** Two examples. Extra reasoning (thinking) tokens are billed as output. About 17 extra thinking tokens per call cancel a 30% message saving in a short session (Table 9). Claude bills with its own tokenizer, not o200k_base: Anthropic says Claude 4.7+ models produce about 30% more tokens for the same text than earlier models, so the measured o200k ratios may not hold on the bill. Also, 19 of 84 lines (23%) failed validation; any retry policy adds whole calls.
7. **Latency.** At about 113 output tokens per second (Artificial Analysis figure for Opus 5.5), a 30% saving on a 40-token message saves about 0.1 s per message. That is invisible next to time to first token and to thinking time (Artificial Analysis reports 6 s to 392 s to the first answer token depending on effort). Latency gains matter only for long outputs: about 33 s per 12,500-token table at s = 30%.

---

## 1. Inputs used

### 1.1 Measured inputs (from the prompt's December 2026 test)

| Task | English mean tokens/conv | IOTA-1 mean tokens/conv | Observed s = (E-I)/E |
|---|---|---|---|
| ci-triage | 212.8 | 228.8 | -0.075 |
| data-handoff | 125.8 (153 for the 3 successful English runs) | 272 | -1.162 (-0.778) |
| scheduling | 141.8 | 214.4 | -0.512 |

Other measured facts used: success 15/15 (IOTA-1) and 13/15 (English); 84 IOTA-1 lines in 15 conversations (5.6 lines per conversation); 19/84 lines failed the validator; tokens counted with o200k_base on message text only; primer about 1,500 tokens.

### 1.2 Assumptions (not measured; change them in the script)

| Symbol | Value | Why |
|---|---|---|
| Agents | 2, alternating, each with its own context and cache | Matches the test's relay design |
| Messages per conversation in the measured tasks | 6, equal size, same count in both arms | 84 lines / 15 conversations = 5.6; the English count is not reported |
| S0 (task brief and other system text, both arms) | 600 tokens | Unknown. It cancels out of the difference except through caching thresholds |
| Model | Claude Opus 5.5 prices (the model used in the test) unless stated | |
| Thinking tokens H | 0 in both arms (sensitivity in Table 9) | Not measured in the test |
| Cache behaviour | 'none'; 'cold' = automatic prefix caching within one conversation, 5-min TTL kept alive; 'warm' = system prompt already cached by other sessions | |
| Vendor minimum cacheable length | Ignored in the main tables, shown separately in Table 3 | Otherwise artefacts dominate |
| Latency | TTFT base 1.0 s; uncached prefill 5,000 tokens/s; cached prefix free; decode 113 tokens/s | Decode from Artificial Analysis; other two are my assumptions |

### 1.3 List prices (USD per 1M tokens), read 2026-12-16

The fetch tool sometimes served a stored copy. Where it gave a copy timestamp I list it. A copy older than today is marked.

| Vendor / model | Input | Cache write | Cache read | Output | r = out/in | w | c | Source (date read; copy time) |
|---|---|---|---|---|---|---|---|---|
| Anthropic Claude Opus 5.5 | 4.00 | 5.00 (5 min), 8.00 (1 h) | 0.20 | 20.00 | 5 | 1.25 | 0.05 | [Claude pricing](https://platform.claude.com/docs/en/about-claude/pricing) (2026-12-16) |
| Anthropic Claude Sonnet 5.5 | 2.00 | 2.50 / 4.00 | 0.10 | 10.00 | 5 | 1.25 | 0.05 | same |
| Anthropic Claude Haiku 5.5 (prompt <= 100k) | 0.10 | 0.125 / 0.20 | 0.01 | 0.50 | 5 | 1.25 | 0.10 | same |
| OpenAI gpt-6.2-sol | 2.00 | 2.50 (30 min), 5.00 (12 h) | 0.10 | 10.00 | 5 | 1.25 | 0.05 | [OpenAI pricing](https://developers.openai.com/api/docs/pricing) (2026-12-16); [model page](https://developers.openai.com/api/docs/models/gpt-6.2-sol) (copy 2026-12-16 08:40 UTC) |
| OpenAI gpt-6.3-astra / gpt-6.2-astra | 8.00 | 10.00 / 20.00 | 0.40 | 40.00 | 5 | 1.25 | 0.05 | pricing page lists 6.3-astra; [6.2-astra model page](https://developers.openai.com/api/docs/models/gpt-6.2-astra) (copy 2026-12-16 10:18 UTC) gives the same prices |
| OpenAI gpt-6-luna | 0.10 | 0.125 / 0.25 | 0.01 | 0.50 | 5 | 1.25 | 0.10 | [OpenAI pricing](https://developers.openai.com/api/docs/pricing) (2026-12-16) |
| Google Gemini 4 Argon (from 2026-12-01) | 4.00 | not listed (implicit caching only) | 0.20 | 20.00 | 5 | 1.0 assumed | 0.05 | [Gemini pricing](https://ai.google.dev/gemini-api/docs/pricing?hl=en) (2026-12-16; **copy 2026-11-01**, page announced the Dec 1 doubling) |
| Google Gemini 3.1 Flash-Lite | 0.25 | explicit cache, storage $1.00/1M tokens/hour | 0.025 | 1.50 | 6 | n/a | 0.10 | same page (**copy 2026-10-28** via [this URL](https://ai.google.dev/gemini-api/docs/pricing?authuser=2)) |
| DeepSeek deepseek-flash (V4.1), off-peak / peak | 0.15 / 0.30 (cache miss) | none (miss price) | 0.003 / 0.006 | 0.60 / 1.20 | 4 | 1.0 | 0.02 | [DeepSeek pricing](https://api-docs.deepseek.com/quick_start/pricing) (2026-12-16; copy 2026-12-15 23:00 UTC) |
| DeepSeek deepseek-v4-pro, off-peak / peak | 0.66 / 1.32 | none | 0.022 / 0.044 | 1.98 / 3.96 | 3 | 1.0 | 0.033 | same |

Caching terms that matter for the model:

- **Anthropic.** 5-minute default TTL, refreshed free on each hit; 1-hour TTL at 2x input. "Automatic caching" moves the breakpoint forward as a conversation grows. Reads look back at most 20 block positions. Minimum cacheable prompt is 512 tokens for Opus 5.5, Sonnet 5.5 and Haiku 5.5; below it, nothing is cached and no error is returned. Usage reports `cache_creation_input_tokens`, `cache_read_input_tokens` and `input_tokens` separately. Source: [Claude prompt caching](https://platform.claude.com/docs/en/build-with-claude/prompt-caching) (read 2026-12-16).
- **OpenAI.** Caching is on by default. For GPT-5.6 and later: minimum 1,024 tokens; 30-minute default lifetime; writes billed at 1.25x (2.5x for 12 h); and "cache-write pricing is not an additive fee". The guide warns that caching "does not guarantee that every request reuses stored KV tensors or has lower latency". Source: [OpenAI prompt caching](https://developers.openai.com/api/docs/guides/prompt-caching) (copy 2026-12-16 20:47 UTC).
- **Google Gemini 4.** "Implicit caching only (explicit caching is not supported)" (official page, copy 2026-11-01). A third-party post says Google will start charging implicit cache writes at 1.25x input on Gemini 4 from 2027-01-12, with a 4,096-token threshold. It cites an official caching page that I did not open. **Unverified**: [DEV Community post](https://dev.to/tomtoptomtop/googles-gemini-4-cache-writes-jump-25-on-jan-12-2027-exact-break-even-math-and-the-opt-out-trap-eli) (copy 2026-12-15). A secondary price tracker agrees on the Gemini 4 prices: [morphllm](https://www.morphllm.com/gemini-api-pricing) (copy 2026-12-16). I model both "now" (w = 1.0) and "after 2027-01-12" (w = 1.25).
- **Batch.** Anthropic, OpenAI and (by their pages) others give 50% off input and output for batch jobs. That scales everything equally and does not move any break-even point.
- **US-only inference** on Claude 4.6+ is 1.1x on all categories. This is also a uniform scale.

---

## 2. The formulas

### 2.1 Notation

- T = messages in a conversation. Each message is one API call.
- e_k = English tokens of message k. The compact language uses (1-s)*e_k. s is the per-message saving as a fraction (negative if longer).
- P = primer tokens, added to every call's system prompt in the compact arm only. S0 = other system tokens (both arms).
- p_in, p_out = list input and output prices; r = p_out/p_in.
- w = cache-write multiplier (1.25 Anthropic 5-min and OpenAI 30-min, 2 or 2.5 for long TTLs, 1.0 DeepSeek and Gemini 4 now). c = cache-read multiplier (0.05 Opus 5.5 / Sonnet 5.5 / GPT-6.2 / Gemini 4, 0.10 Haiku 5.5 / GPT-6 Luna, 0.02 DeepSeek flash).
- H = thinking (reasoning) tokens per call, billed as output; dH = extra thinking per call in the compact arm.
- ΔC = cost(English) - cost(compact). Positive means the compact language saves.

### 2.2 Per call

Call k (sending message k) has

```
input_k  = S0 + P + sum_{j<k} m_j          (m_j = message sizes in that arm)
output_k = m_k + H (+ dH in the compact arm)
cost_k   = p_in * [ u_k + w*W_k + c*R_k ] + p_out * output_k
```

Here u_k, W_k and R_k are the uncached, cache-written and cache-read parts of input_k (u_k + W_k + R_k = input_k).

- **No cache:** u_k = input_k.
- **Automatic prefix cache, two alternating agents:** R_k = the prefix that the same agent sent on its previous call. W_k = the rest, which is the agent's own last message plus the other agent's reply. On each agent's first call, W_k = S0 + P (cold) or R_k = S0 + P (warm, shared across sessions).

### 2.3 Closed forms (uniform message size e; the script computes the exact sums)

**No caching.** Message k is paid once as output and then once as input on each of the T-k later calls:

```
ΔC = p_in * [ s * sum_k e_k * (r + T - k)  -  T*P ]
uniform:  ΔC = p_in * T * [ s*e*(r + (T-1)/2) - P ]
break-even:  T* = 1 + 2*(P/(s*e) - r)          (saves from the first call if s*e*r >= P)
max primer:  P_max = s*e*(r + (T-1)/2)
min saving:  s_min = P / (e*(r + (T-1)/2))
```

**Cold per-conversation cache (2 agents):**

```
ΔC ≈ p_in * [ s*e*( r*T + 2w*T + c*T^2/2 )  -  P*( 2w + c*(T-2) ) ]
```

The primer is written once per agent (2wP) and then read on every later call (cP each). Each message saves r as output, about 2w as a fresh input write (both agents write it once), and c per later read.

**Warm shared cache (many sessions reuse one cached system prompt):**

```
ΔC ≈ p_in * [ s*e*( r*T + 2w*T + c*T^2/2 )  -  c*P*T ]
steady-state per-call condition:   s*e  >=  c*P / (r + 2w)
```

For Opus 5.5, GPT-6.2 Sol and Gemini 4 Argon (r = 5, w ≈ 1.25, c = 0.05) this is **s*e >= P/150**.

**Thinking-token sensitivity.** The saving is cancelled if dH >= ΔC / (T * p_out).

**Latency (sequential conversation):**

```
L = sum_k [ TTFT0 + u_k/R_prefill + (m_k + H)/R_decode ]
ΔL ≈ s * sum_k e_k / R_decode  -  (uncached primer tokens)/R_prefill  -  dH*T/R_decode
```

Decode dominates. Databricks measured that "the addition of 512 input tokens increases latency less than the production of 8 additional output tokens" on MPT models, and that "output length dominates overall response latency" ([Databricks, 2023-10-12](https://www.databricks.com/blog/llm-inference-performance-engineering-best-practices)). Latency is TTFT + TPOT * output tokens ([NVIDIA](https://developer.nvidia.com/blog/llm-benchmarking-fundamental-concepts)).

### 2.4 What the formulas say in words

- **Without caching**, the primer costs a full P on every call, and history savings grow only linearly with conversation length. Break-even is roughly T* ≈ 2P/(s*e). At P = 1,500 and 40-token messages, that means hundreds of messages.
- **With caching**, the history is nearly free. The saving is then mostly output (r = 3 to 6 times input) plus one cache write per message. The primer costs cP per call plus a one-off 2wP per agent per conversation, or nothing if the cache is already warm. That one-off write is what kills short cold sessions.
- **Only ratios matter for break-even.** Absolute prices scale the dollar saving but do not move the curves.

---

## 3. Break-even tables

Cells give the smallest conversation length T (messages) at which the compact language starts to save money. Opus 5.5 ratios (r = 5, w = 1.25, c = 0.05) unless stated. ">5000" means not within 5,000 messages.

### Table 1a. English 40 tokens per message (close to the measured 21 to 38 tokens per message)

```csv
eng_tokens_per_msg,cache,primer_P,s=10%,s=20%,s=30%,s=50%
40,none,1500,742,367,242,142
40,none,300,142,67,42,22
40,none,100,42,17,8,2
40,none,0,1,1,1,1
40,cold,1500,524,181,90,40
40,cold,300,40,16,10,6
40,cold,100,10,5,4,3
40,cold,0,1,1,1,1
40,warm,1500,456,82,4,1
40,warm,300,1,1,1,1
40,warm,100,1,1,1,1
40,warm,0,1,1,1,1
```

### Table 1b. English 200 tokens per message (verbose agent messages)

```csv
eng_tokens_per_msg,cache,primer_P,s=10%,s=20%,s=30%,s=50%
200,none,1500,142,67,42,22
200,none,300,22,7,2,1
200,none,100,2,1,1,1
200,none,0,1,1,1,1
200,cold,1500,40,16,10,6
200,cold,300,6,4,3,1
200,cold,100,3,1,1,1
200,cold,0,1,1,1,1
200,warm,1500,1,1,1,1
200,warm,300,1,1,1,1
200,warm,100,1,1,1,1
200,warm,0,1,1,1,1
```

### Table 2. Break-even by vendor (e = 40 tokens per message)

Vendor minimum cacheable length ignored. "gemini_4_argon_after_2027_01_12" uses the unverified 1.25x write charge.

```csv
vendor,cache,primer_P,s=10%,s=20%,s=30%,s=50%
anthropic_opus_5_5,none,1500,742,367,242,142
anthropic_opus_5_5,none,300,142,67,42,22
anthropic_opus_5_5,none,100,42,17,8,2
anthropic_opus_5_5,cold,1500,524,181,90,40
anthropic_opus_5_5,cold,300,40,16,10,6
anthropic_opus_5_5,cold,100,10,5,4,3
anthropic_opus_5_5,warm,1500,456,82,4,1
anthropic_opus_5_5,warm,300,1,1,1,1
anthropic_opus_5_5,warm,100,1,1,1,1
anthropic_haiku_5_5,none,1500,742,367,242,142
anthropic_haiku_5_5,none,300,142,67,42,22
anthropic_haiku_5_5,none,100,42,17,8,2
anthropic_haiku_5_5,cold,1500,633,264,146,62
anthropic_haiku_5_5,cold,300,62,20,12,7
anthropic_haiku_5_5,cold,100,12,6,4,3
anthropic_haiku_5_5,warm,1500,606,231,106,12
anthropic_haiku_5_5,warm,300,12,1,1,1
anthropic_haiku_5_5,warm,100,1,1,1,1
openai_gpt_6_2_sol,none,1500,742,367,242,142
openai_gpt_6_2_sol,none,300,142,67,42,22
openai_gpt_6_2_sol,none,100,42,17,8,2
openai_gpt_6_2_sol,cold,1500,524,181,90,40
openai_gpt_6_2_sol,cold,300,40,16,10,6
openai_gpt_6_2_sol,cold,100,10,5,4,3
openai_gpt_6_2_sol,warm,1500,456,82,4,1
openai_gpt_6_2_sol,warm,300,1,1,1,1
openai_gpt_6_2_sol,warm,100,1,1,1,1
openai_gpt_6_luna,none,1500,742,367,242,142
openai_gpt_6_luna,none,300,142,67,42,22
openai_gpt_6_luna,none,100,42,17,8,2
openai_gpt_6_luna,cold,1500,633,264,146,62
openai_gpt_6_luna,cold,300,62,20,12,7
openai_gpt_6_luna,cold,100,12,6,4,3
openai_gpt_6_luna,warm,1500,606,231,106,12
openai_gpt_6_luna,warm,300,12,1,1,1
openai_gpt_6_luna,warm,100,1,1,1,1
google_gemini_4_argon,none,1500,742,367,242,142
google_gemini_4_argon,none,300,142,67,42,22
google_gemini_4_argon,none,100,42,17,8,2
google_gemini_4_argon,cold,1500,530,180,87,37
google_gemini_4_argon,cold,300,37,14,9,6
google_gemini_4_argon,cold,100,9,5,3,2
google_gemini_4_argon,warm,1500,476,102,4,1
google_gemini_4_argon,warm,300,1,1,1,1
google_gemini_4_argon,warm,100,1,1,1,1
deepseek_flash_offpk,none,1500,744,369,244,144
deepseek_flash_offpk,none,300,144,69,44,24
deepseek_flash_offpk,none,100,44,19,10,4
deepseek_flash_offpk,cold,1500,360,112,62,32
deepseek_flash_offpk,cold,300,32,15,10,6
deepseek_flash_offpk,cold,100,10,5,4,3
deepseek_flash_offpk,warm,1500,157,1,1,1
deepseek_flash_offpk,warm,300,1,1,1,1
deepseek_flash_offpk,warm,100,1,1,1,1
google_gemini_4_argon_after_2027_01_12,none,1500,742,367,242,142
google_gemini_4_argon_after_2027_01_12,none,300,142,67,42,22
google_gemini_4_argon_after_2027_01_12,none,100,42,17,8,2
google_gemini_4_argon_after_2027_01_12,cold,1500,524,181,90,40
google_gemini_4_argon_after_2027_01_12,cold,300,40,16,10,6
google_gemini_4_argon_after_2027_01_12,cold,100,10,5,4,3
google_gemini_4_argon_after_2027_01_12,warm,1500,456,82,4,1
google_gemini_4_argon_after_2027_01_12,warm,300,1,1,1,1
google_gemini_4_argon_after_2027_01_12,warm,100,1,1,1,1
```

Reading: Anthropic Opus 5.5, OpenAI GPT-6.2 Sol and Gemini 4 Argon after the reported change are identical, because their ratios are identical. Gemini 4 now (no write premium) is slightly better. Haiku 5.5 and GPT-6 Luna (c = 0.10) need noticeably longer conversations at P = 1,500, for example 146 versus 90 messages at s = 30% with a cold cache. DeepSeek flash (c = 0.02, no write premium) needs the shortest.

### Table 3. Caching-threshold effect

Six messages of 40 tokens, s = 30%, cold cache, vendor minimum cacheable length switched on.

```csv
vendor,min_cacheable,P,eng_usd_per_1000,compact_usd_per_1000,saving_pct
anthropic_opus_5_5,512,1500,13.128,27.334,-108.2
anthropic_opus_5_5,512,300,13.128,14.374,-9.5
anthropic_opus_5_5,512,0,13.128,11.134,15.2
openai_gpt_6_2_sol,1024,1500,10.800,13.667,-26.5
openai_gpt_6_2_sol,1024,300,10.800,13.840,-28.1
openai_gpt_6_2_sol,1024,0,10.800,9.720,10.0
google_gemini_4_argon,4096,1500,21.600,55.440,-156.7
google_gemini_4_argon,4096,300,21.600,26.640,-23.3
google_gemini_4_argon,4096,0,21.600,19.440,10.0
```

Reading: thresholds are 512 tokens (Anthropic Opus 5.5), 1,024 (OpenAI GPT-5.6+) and a reported 4,096 (Gemini 4 implicit, unverified). Prompts below the threshold are billed at full input price, so a primer that pushes a prompt over the threshold can be partly "paid for" by caching. A primer that stays under it gets no discount at all. For short agent prompts this can move the result by tens of percentage points (about 80 points for GPT-6.2 Sol at P = 1,500 in this example). Check `usage` fields rather than assume caching happened.

### Chart 1. Break-even conversation length

Log scale, e = 40, cold cache, Opus 5.5 ratios.

```text
Chart 1. Break-even conversation length (messages, log scale 1..5000), e=40 tokens/msg, Opus 5.5 ratios, cold per-conversation cache
P=1500 s=10% |##################################### 524
P=1500 s=20% |############################### 181
P=1500 s=30% |########################## 90
P=1500 s=50% |###################### 40
P= 300 s=10% |###################### 40
P= 300 s=20% |################ 16
P= 300 s=30% |############## 10
P= 300 s=50% |########### 6
P= 100 s=10% |############## 10
P= 100 s=20% |######### 5
P= 100 s=30% |######## 4
P= 100 s=50% |###### 3
P=   0 s=10% | 1
P=   0 s=20% | 1
P=   0 s=30% | 1
P=   0 s=50% | 1
```

### Chart 2. Net saving as a share of the English bill versus conversation length

e = 40, s = 30%, cold cache, Opus 5.5. Underlying CSV: `chart_saving_vs_T` below.

```text
Chart 2. Net saving (% of English bill) vs conversation length, e=40, s=30%, cold cache, Opus 5.5. Each column '|' is 0%; '+' right = saves, '-' left = loses (1 char = 5 pts, clipped at -100%)
T=  2  P=1500: --------------------|        -185.4%   P= 300:               ------|         -31.5%
       P= 100:                    -|          -5.9%   P=   0:                     |+          6.9%
T=  4  P=1500: --------------------|        -137.2%   P= 300:                  ---|         -17.8%
       P= 100:                     |           2.1%   P=   0:                     |++        12.1%
T=  6  P=1500: --------------------|        -108.2%   P= 300:                    -|          -9.5%
       P= 100:                     |+          7.0%   P=   0:                     |+++       15.2%
T= 10  P=1500:       --------------|         -74.9%   P= 300:                     |           0.0%
       P= 100:                     |++        12.5%   P=   0:                     |+++       18.8%
T= 20  P=1500:              -------|         -39.7%   P= 300:                     |++        10.1%
       P= 100:                     |+++       18.4%   P=   0:                     |++++      22.5%
T= 50  P=1500:                   --|         -11.1%   P= 300:                     |+++       18.3%
       P= 100:                     |++++      23.2%   P=   0:                     |+++++     25.6%
T=100  P=1500:                     |           1.6%   P= 300:                     |++++      21.9%
       P= 100:                     |+++++     25.3%   P=   0:                     |+++++     27.0%
T=200  P=1500:                     |++        10.4%   P= 300:                     |++++      24.4%
       P= 100:                     |+++++     26.7%   P=   0:                     |+++++     27.9%
T=500  P=1500:                     |+++       18.9%   P= 300:                     |+++++     26.8%
       P= 100:                     |+++++     28.1%   P=   0:                     |+++++     28.8%
```

```csv
T_msgs,P1500,P300,P100,P0
2,-185.4,-31.5,-5.9,6.9
4,-137.2,-17.8,2.1,12.1
6,-108.2,-9.5,7.0,15.2
10,-74.9,0.0,12.5,18.8
20,-39.7,10.1,18.4,22.5
50,-11.1,18.3,23.2,25.6
100,1.6,21.9,25.3,27.0
200,10.4,24.4,26.7,27.9
500,18.9,26.8,28.1,28.8
```

### Chart 3. Tokens each message must save to pay for re-reading a cached primer

Warm shared cache, steady state, rule s*e >= c*P/(r+2w).

```text
Chart 3. Steady-state rule with a warm shared cache: tokens a message must save (s*e) so each call pays for re-reading the primer, s*e >= c*P/(r+2w). 1 char = 1 token
anthropic_opus_5_5       P=1500 |########## 10.00
anthropic_opus_5_5       P= 300 |## 2.00
anthropic_opus_5_5       P= 100 |# 0.67
anthropic_haiku_5_5      P=1500 |#################### 20.00
anthropic_haiku_5_5      P= 300 |#### 4.00
anthropic_haiku_5_5      P= 100 |# 1.33
openai_gpt_6_2_sol       P=1500 |########## 10.00
openai_gpt_6_2_sol       P= 300 |## 2.00
openai_gpt_6_2_sol       P= 100 |# 0.67
google_gemini_4_argon    P=1500 |########### 10.71
google_gemini_4_argon    P= 300 |## 2.14
google_gemini_4_argon    P= 100 |# 0.71
deepseek_flash_offpk     P=1500 |##### 5.00
deepseek_flash_offpk     P= 300 |# 1.00
deepseek_flash_offpk     P= 100 | 0.33
```

---

## 4. The three measured tasks, re-costed with everything billed

These are estimates. Message tokens are measured means. Everything else (6 messages per conversation, S0 = 600, Opus 5.5 list prices) is assumed. Costs are USD per 1,000 conversations. "iota_P0" shows what IOTA-1 would cost if models already knew it (no primer).

### Table 4. Measured tasks

```csv
task,observed_s,cache,eng_usd_per_1000conv,iota_P1500_usd_per_1000conv,iota_P0_usd_per_1000conv,iota_P1500_vs_eng_pct,iota_P0_vs_eng_pct
ci-triage,-0.075,none,20.784,57.264,21.264,175.5,2.3
ci-triage,-0.075,cold,12.375,29.018,12.818,134.5,3.6
ci-triage,-0.075,warm,6.615,8.858,7.058,33.9,6.7
data-handoff,-1.162,none,18.174,58.560,22.560,222.2,24.1
data-handoff,-1.162,cold,9.965,30.214,14.014,203.2,40.6
data-handoff,-1.162,warm,4.205,10.054,8.254,139.1,96.3
data-handoff(Eng success-only),-0.778,none,18.990,58.560,22.560,208.4,18.8
data-handoff(Eng success-only),-0.778,cold,10.718,30.214,14.014,181.9,30.8
data-handoff(Eng success-only),-0.778,warm,4.958,10.054,8.254,102.8,66.5
scheduling,-0.512,none,18.654,56.832,20.832,204.7,11.7
scheduling,-0.512,cold,10.408,28.619,12.419,175.0,19.3
scheduling,-0.512,warm,4.648,8.459,6.659,82.0,43.3
```

### Table 5. Cost per successful conversation

Pooled over all 30 runs, Opus 5.5, cold cache.

```csv
arm,usd_15_conversations,successes,usd_per_1000_successes
english,0.16374,13,12.595
iota1_P1500,0.43926,15,29.284
```

Reading:

- With the primer, IOTA-1 costs about 2.3x to 3.0x English per conversation with a per-conversation (cold) cache, 2.8x to 3.2x without caching, and 1.3x to 2.4x even with a warm shared cache.
- Even with no primer it costs 2% to 96% more, because its messages were longer (s < 0).
- IOTA-1's two extra successes do not close the gap: about $29 versus $13 per 1,000 successful conversations.
- The English failures (the data agent said BYE early) look fixable with a task-brief change, which would widen the gap further.
- The measured 19/84 validator failures did not hurt outcomes here. In a system that rejects and retries invalid lines, a 23% line failure rate would add roughly 0.23/(1-0.23) ≈ 30% more calls (estimate).

---

## 5. Realistic workloads

Definitions (all assumed):

- **Long pipeline:** 300 messages of 150 English tokens resent as history; one context per agent; cold cache, plus a no-cache variant.
- **High-volume short sessions:** 6 messages of 40 tokens; "warm" = all sessions share one cached system prompt (realistic at high volume with a 5- to 30-minute TTL); "cold" = each session pays its own cache write.
- **Bulk data transfer:** a 60-token request, a table of about 500 rows (12,500 English/JSON-style tokens, about 25 tokens per row), a 30-token acknowledgement, a second table of the same size, and a 20-token close.

### Table 6. Net saving as a share of the English bill, and the largest primer that still saves

Opus 5.5. P_max_tokens is the largest primer that still saves at that s. The s_min row gives the smallest s that saves at each P.

```csv
workload,s,net_saving_pct_P1500,net_saving_pct_P300,net_saving_pct_P100,net_saving_pct_P0,P_max_tokens
pipeline_300msg_e150,0.1,6.0,9.1,9.6,9.8,3844
pipeline_300msg_e150,0.2,15.9,18.9,19.4,19.7,7688
pipeline_300msg_e150,0.3,25.7,28.8,29.3,29.5,11532
pipeline_300msg_e150,0.5,45.4,48.5,49.0,49.2,19219
pipeline_300msg_e150,s_min@P,3.9%,0.8%,0.3%,0.0%,
pipeline_300msg_e150_nocache,0.1,3.4,8.5,9.3,9.7,2317
pipeline_300msg_e150_nocache,0.2,13.2,18.2,19.1,19.5,4635
pipeline_300msg_e150_nocache,0.3,22.9,28.0,28.8,29.2,6952
pipeline_300msg_e150_nocache,0.5,42.4,47.5,48.3,48.7,11587
pipeline_300msg_e150_nocache,s_min@P,6.5%,1.3%,0.4%,0.0%,
short_sessions_6msg_e40_warm,0.1,-15.4,4.1,7.4,9.0,554
short_sessions_6msg_e40_warm,0.2,-6.4,13.2,16.4,18.0,1108
short_sessions_6msg_e40_warm,0.3,2.6,22.2,25.4,27.1,1662
short_sessions_6msg_e40_warm,0.5,20.7,40.2,43.5,45.1,2770
short_sessions_6msg_e40_warm,s_min@P,27.1%,5.4%,1.8%,0.0%,
short_sessions_6msg_e40_cold,0.1,-118.3,-19.6,-3.2,5.1,62
short_sessions_6msg_e40_cold,0.2,-113.3,-14.6,1.9,10.1,123
short_sessions_6msg_e40_cold,0.3,-108.2,-9.5,7.0,15.2,185
short_sessions_6msg_e40_cold,0.5,-98.1,0.6,17.1,25.3,308
short_sessions_6msg_e40_cold,s_min@P,n/a,48.7%,16.2%,0.0%,
bulk_table_500rows,0.1,7.6,9.5,9.8,9.9,6539
bulk_table_500rows,0.2,17.5,19.4,19.7,19.8,13078
bulk_table_500rows,0.3,27.5,29.3,29.6,29.7,19617
bulk_table_500rows,0.5,47.3,49.1,49.4,49.5,32695
bulk_table_500rows,s_min@P,2.3%,0.5%,0.2%,0.0%,
```

### Table 7. Targets for the 15% bar on the total bill

For each workload: the largest primer that still saves anything at s = 15%, and the per-message saving s needed for a **15% net saving on the whole bill**, by primer size. Opus 5.5.

```csv
workload,P_max_at_s15,s_for_15pct_net_P1500,s_for_15pct_net_P300,s_for_15pct_net_P100,s_for_15pct_net_P0
pipeline_300msg_e150,5766,19.1%,16.0%,15.5%,15.2%
short_6msg_e40_warm,831,43.7%,22.0%,18.4%,16.6%
short_6msg_e40_cold,92,n/a,78.4%,45.9%,29.6%
bulk_table_500rows,9808,17.4%,15.6%,15.3%,15.1%
measured_like_6msg_e35_cold,81,n/a,87.4%,50.3%,31.7%
```

The last row approximates the tested tasks: 6 messages of about 35 tokens, cold cache.

### Table 8. Dollar savings per workload unit by vendor (s = 30%)

Unit = one pipeline run, one session, or one bulk transfer.

```csv
workload,vendor,P,english_usd_per_unit,saving_usd_per_unit,saving_pct
pipeline_300msg_e150,anthropic_opus_5_5,1500,2.717100,0.698202,25.7
pipeline_300msg_e150,anthropic_opus_5_5,300,2.717100,0.781722,28.8
pipeline_300msg_e150,anthropic_haiku_5_5,1500,0.102011,0.025177,24.7
pipeline_300msg_e150,anthropic_haiku_5_5,300,0.102011,0.029053,28.5
pipeline_300msg_e150,openai_gpt_6_2_sol,1500,1.358550,0.349101,25.7
pipeline_300msg_e150,openai_gpt_6_2_sol,300,1.358550,0.390861,28.8
pipeline_300msg_e150,openai_gpt_6_luna,1500,0.102011,0.025177,24.7
pipeline_300msg_e150,openai_gpt_6_luna,300,0.102011,0.029053,28.5
pipeline_300msg_e150,google_gemini_4_argon,1500,2.626350,0.674337,25.7
pipeline_300msg_e150,google_gemini_4_argon,300,2.626350,0.755457,28.8
pipeline_300msg_e150,deepseek_flash_offpk,1500,0.061063,0.016313,26.7
pipeline_300msg_e150,deepseek_flash_offpk,300,0.061063,0.017746,29.1
pipeline_300msg_e150,google_gemini_4_argon_after_2027_01_12,1500,2.717100,0.698202,25.7
pipeline_300msg_e150,google_gemini_4_argon_after_2027_01_12,300,2.717100,0.781722,28.8
pipeline_300msg_e150_nocache,anthropic_opus_5_5,1500,28.530000,6.543000,22.9
pipeline_300msg_e150_nocache,anthropic_opus_5_5,300,28.530000,7.983000,28.0
pipeline_300msg_e150_nocache,anthropic_haiku_5_5,1500,0.713250,0.163575,22.9
pipeline_300msg_e150_nocache,anthropic_haiku_5_5,300,0.713250,0.199575,28.0
pipeline_300msg_e150_nocache,openai_gpt_6_2_sol,1500,14.265000,3.271500,22.9
pipeline_300msg_e150_nocache,openai_gpt_6_2_sol,300,14.265000,3.991500,28.0
pipeline_300msg_e150_nocache,openai_gpt_6_luna,1500,0.713250,0.163575,22.9
pipeline_300msg_e150_nocache,openai_gpt_6_luna,300,0.713250,0.199575,28.0
pipeline_300msg_e150_nocache,google_gemini_4_argon,1500,28.530000,6.543000,22.9
pipeline_300msg_e150_nocache,google_gemini_4_argon,300,28.530000,7.983000,28.0
pipeline_300msg_e150_nocache,deepseek_flash_offpk,1500,1.063125,0.243338,22.9
pipeline_300msg_e150_nocache,deepseek_flash_offpk,300,1.063125,0.297338,28.0
pipeline_300msg_e150_nocache,google_gemini_4_argon_after_2027_01_12,1500,28.530000,6.543000,22.9
pipeline_300msg_e150_nocache,google_gemini_4_argon_after_2027_01_12,300,28.530000,7.983000,28.0
short_sessions_6msg_e40_warm,anthropic_opus_5_5,1500,0.007368,0.000194,2.6
short_sessions_6msg_e40_warm,anthropic_opus_5_5,300,0.007368,0.001634,22.2
short_sessions_6msg_e40_warm,anthropic_haiku_5_5,1500,0.000203,-0.000040,-19.6
short_sessions_6msg_e40_warm,anthropic_haiku_5_5,300,0.000203,0.000032,15.8
short_sessions_6msg_e40_warm,openai_gpt_6_2_sol,1500,0.003684,0.000097,2.6
short_sessions_6msg_e40_warm,openai_gpt_6_2_sol,300,0.003684,0.000817,22.2
short_sessions_6msg_e40_warm,openai_gpt_6_luna,1500,0.000203,-0.000040,-19.6
short_sessions_6msg_e40_warm,openai_gpt_6_luna,300,0.000203,0.000032,15.8
short_sessions_6msg_e40_warm,google_gemini_4_argon,1500,0.007008,0.000086,1.2
short_sessions_6msg_e40_warm,google_gemini_4_argon,300,0.007008,0.001526,21.8
short_sessions_6msg_e40_warm,deepseek_flash_offpk,1500,0.000210,0.000033,15.6
short_sessions_6msg_e40_warm,deepseek_flash_offpk,300,0.000210,0.000054,25.9
short_sessions_6msg_e40_warm,google_gemini_4_argon_after_2027_01_12,1500,0.007368,0.000194,2.6
short_sessions_6msg_e40_warm,google_gemini_4_argon_after_2027_01_12,300,0.007368,0.001634,22.2
short_sessions_6msg_e40_cold,anthropic_opus_5_5,1500,0.013128,-0.014206,-108.2
short_sessions_6msg_e40_cold,anthropic_opus_5_5,300,0.013128,-0.001246,-9.5
short_sessions_6msg_e40_cold,anthropic_haiku_5_5,1500,0.000341,-0.000385,-112.7
short_sessions_6msg_e40_cold,anthropic_haiku_5_5,300,0.000341,-0.000037,-10.8
short_sessions_6msg_e40_cold,openai_gpt_6_2_sol,1500,0.006564,-0.007103,-108.2
short_sessions_6msg_e40_cold,openai_gpt_6_2_sol,300,0.006564,-0.000623,-9.5
short_sessions_6msg_e40_cold,openai_gpt_6_luna,1500,0.000341,-0.000385,-112.7
short_sessions_6msg_e40_cold,openai_gpt_6_luna,300,0.000341,-0.000037,-10.8
short_sessions_6msg_e40_cold,google_gemini_4_argon,1500,0.011568,-0.011314,-97.8
short_sessions_6msg_e40_cold,google_gemini_4_argon,300,0.011568,-0.000754,-6.5
short_sessions_6msg_e40_cold,deepseek_flash_offpk,1500,0.000386,-0.000408,-105.8
short_sessions_6msg_e40_cold,deepseek_flash_offpk,300,0.000386,-0.000034,-8.8
short_sessions_6msg_e40_cold,google_gemini_4_argon_after_2027_01_12,1500,0.013128,-0.014206,-108.2
short_sessions_6msg_e40_cold,google_gemini_4_argon_after_2027_01_12,300,0.013128,-0.001246,-9.5
bulk_table_500rows,anthropic_opus_5_5,1500,0.699484,0.192037,27.5
bulk_table_500rows,anthropic_opus_5_5,300,0.699484,0.204757,29.3
bulk_table_500rows,anthropic_haiku_5_5,1500,0.017559,0.004797,27.3
bulk_table_500rows,anthropic_haiku_5_5,300,0.017559,0.005133,29.2
bulk_table_500rows,openai_gpt_6_2_sol,1500,0.349742,0.096019,27.5
bulk_table_500rows,openai_gpt_6_2_sol,300,0.349742,0.102379,29.3
bulk_table_500rows,openai_gpt_6_luna,1500,0.017559,0.004797,27.3
bulk_table_500rows,openai_gpt_6_luna,300,0.017559,0.005133,29.2
bulk_table_500rows,google_gemini_4_argon,1500,0.660604,0.183733,27.8
bulk_table_500rows,google_gemini_4_argon,300,0.660604,0.194053,29.4
bulk_table_500rows,deepseek_flash_offpk,1500,0.020941,0.005763,27.5
bulk_table_500rows,deepseek_flash_offpk,300,0.020941,0.006134,29.3
bulk_table_500rows,google_gemini_4_argon_after_2027_01_12,1500,0.699484,0.192037,27.5
bulk_table_500rows,google_gemini_4_argon_after_2027_01_12,300,0.699484,0.204757,29.3
```

Scale (estimate): at 1 million short sessions per day on Opus 5.5, English costs about $7,400 per day with a warm cache. A 30% message saving would save about $1,600 per day at P = 300 but only about $190 per day at P = 1,500. In cold mode, P = 1,500 would *add* about $14,200 per day.

### Table 9. Extra thinking tokens per call in the compact arm that cancel a 30% saving

```csv
workload,P,extra_thinking_tokens_per_call_that_cancel_s30
pipeline_300msg_e150,1500,116.4
pipeline_300msg_e150,300,130.3
pipeline_300msg_e150,0,133.8
pipeline_300msg_e150_nocache,1500,1090.5
pipeline_300msg_e150_nocache,300,1330.5
pipeline_300msg_e150_nocache,0,1390.5
short_sessions_6msg_e40_warm,1500,1.6
short_sessions_6msg_e40_warm,300,13.6
short_sessions_6msg_e40_warm,0,16.6
short_sessions_6msg_e40_cold,1500,-118.4
short_sessions_6msg_e40_cold,300,-10.4
short_sessions_6msg_e40_cold,0,16.6
bulk_table_500rows,1500,1920.4
bulk_table_500rows,300,2047.6
bulk_table_500rows,0,2079.4
```

Reading: reasoning tokens are billed as output and are invisible in a message-text token count. Anthropic reports that agents use about 4x and multi-agent systems about 15x more tokens than chat ([Anthropic engineering, 2025-06-13](https://www.anthropic.com/engineering/multi-agent-research-system)). Artificial Analysis shows Opus 5.5 taking 6 s to 392 s to its first answer token depending on effort, which is mostly thinking ([Artificial Analysis](https://artificialanalysis.ai/models/claude-opus-5-5-low), read 2026-12-16). If composing or parsing a compact language costs the model even about 17 extra thinking tokens per call, a short-session saving disappears. In a long pipeline the margin is about 120 tokens per call; in bulk transfer, about 2,000.

### Table 10. Latency per conversation (estimate)

Sequential, TTFT base 1 s, prefill 5,000 tokens/s for uncached input, decode 113 tokens/s, no thinking.

```csv
workload,s,P,english_s,compact_s,saved_s,saved_pct
pipeline_300msg_e150,0.1,1500,716.4,675.4,41.0,5.7
pipeline_300msg_e150,0.1,0,716.4,674.8,41.6,5.8
pipeline_300msg_e150,0.3,1500,716.4,592.1,124.2,17.3
pipeline_300msg_e150,0.3,0,716.4,591.5,124.8,17.4
pipeline_300msg_e150,0.5,1500,716.4,508.9,207.5,29.0
pipeline_300msg_e150,0.5,0,716.4,508.3,208.1,29.0
pipeline_300msg_e150_nocache,0.1,1500,2079.7,1995.4,84.4,4.1
pipeline_300msg_e150_nocache,0.1,0,2079.7,1905.4,174.4,8.4
pipeline_300msg_e150_nocache,0.3,1500,2079.7,1646.6,433.1,20.8
pipeline_300msg_e150_nocache,0.3,0,2079.7,1556.6,523.1,25.2
pipeline_300msg_e150_nocache,0.5,1500,2079.7,1297.9,781.9,37.6
pipeline_300msg_e150_nocache,0.5,0,2079.7,1207.9,871.9,41.9
short_sessions_6msg_e40_warm,0.1,1500,8.2,8.0,0.2,2.7
short_sessions_6msg_e40_warm,0.1,0,8.2,8.0,0.2,2.7
short_sessions_6msg_e40_warm,0.3,1500,8.2,7.5,0.7,8.0
short_sessions_6msg_e40_warm,0.3,0,8.2,7.5,0.7,8.0
short_sessions_6msg_e40_warm,0.5,1500,8.2,7.1,1.1,13.4
short_sessions_6msg_e40_warm,0.5,0,8.2,7.1,1.1,13.4
short_sessions_6msg_e40_cold,0.1,1500,8.4,8.8,-0.4,-4.5
short_sessions_6msg_e40_cold,0.1,0,8.4,8.2,0.2,2.6
short_sessions_6msg_e40_cold,0.3,1500,8.4,8.4,0.1,0.7
short_sessions_6msg_e40_cold,0.3,0,8.4,7.8,0.7,7.8
short_sessions_6msg_e40_cold,0.5,1500,8.4,7.9,0.5,5.9
short_sessions_6msg_e40_cold,0.5,0,8.4,7.3,1.1,13.0
bulk_table_500rows,0.1,1500,235.0,212.6,22.4,9.5
bulk_table_500rows,0.1,0,235.0,212.0,23.0,9.8
bulk_table_500rows,0.3,1500,235.0,166.7,68.3,29.1
bulk_table_500rows,0.3,0,235.0,166.1,68.9,29.3
bulk_table_500rows,0.5,1500,235.0,120.7,114.3,48.6
bulk_table_500rows,0.5,0,235.0,120.1,114.9,48.9
```

---

## 6. Latency, separately from cost

- **Output dominates.** Decode is sequential, while prefill is parallel and, when cached, mostly skipped. The Databricks MPT measurement puts more than 64 input tokens in the same latency budget as one output token. Anthropic's own advice is to "minimize the number of tokens in both your input prompt and the expected output" ([Claude docs: reducing latency](https://platform.claude.com/docs/en/test-and-evaluate/strengthen-guardrails/reduce-latency)).
- **Short messages gain almost nothing.** A 30% saving on a 40-token message is 12 tokens, about 0.1 s at 113 tokens/s. Over a 6-message session that is about 0.7 s of 8 s (estimate), and it is swamped by any thinking.
- **The primer's latency cost is small but not zero.** Uncached, 1,500 tokens add about 0.3 s per call at the assumed 5,000 tokens/s prefill. With a cache hit it is near zero, though OpenAI warns caching does not guarantee lower latency. In cold short sessions the primer roughly cancels the message saving (Table 10).
- **Long outputs gain linearly.** A 12,500-token table at s = 30% saves about 33 s per table message. Over a 300-message pipeline, s = 30% saves about 2 minutes of decode (estimate).
- **Thinking.** If the compact language makes the model think more, latency gets worse at about 9 ms per extra thinking token on Opus 5.5.
- **Tokens versus bytes.** Latency and cost follow tokens, not bytes. IOTA-1 used 20% fewer bytes than English in ci-triage but 7.5% more tokens (2.9 versus 3.8 bytes per token). Symbols such as the non-ASCII marker, `#` prefixes, glued units and dotted identifiers split into many tokens. The measurement used o200k_base, but Claude bills with its own tokenizer. Anthropic says Claude 4.7+ models produce "approximately 30 percent more tokens" for the same text than earlier models ([Claude token counting](https://platform.claude.com/docs/en/build-with-claude/token-counting)). Simon Willison measured 1.46x on one system prompt from Opus 4.6 to 4.7 ([simonwillison.net, 2026-04-20](https://simonwillison.net/2026/Apr/20/claude-token-counts/)). A third-party comparison says tokenizers agree within single-digit percentages on English prose, but differ more on code and non-ASCII text ([DEV Community](https://dev.to/gabrielanhaia/tokenizer-quirks-claude-gpt-and-gemini-dont-count-the-same-text-the-same-way-1522)). The o200k ratio between the arms is therefore not guaranteed to be the billed ratio. Claude's `count_tokens` endpoint is free and would settle it.

---

## 7. Related evidence from public sources

- **TOON (Token-Oriented Object Notation)** is the closest public analogue. It declares field names once in a header for uniform arrays.
  - It helps most on uniform tables and less on nested or irregular data, and CSV can be smaller for flat data ([Wikipedia summary with sources](https://en.wikipedia.org/wiki/Token-Oriented_Object_Notation)).
  - Matveev's benchmark names the instruction overhead the "prompt tax". It found the tax often cancels TOON's advantage "especially in shorter contexts", with payoff only past a threshold where cumulative savings exceed the prompt overhead. Plain JSON had the best accuracy ([arXiv:2603.03306](https://arxiv.org/abs/2603.03306), 2026-02-08). This matches the model here.
  - Kutschka and Geiger found TOON gave "up to 18% reduction at a similar 9 pp accuracy cost", with 2% to 18% per-model averages, and losses that grow in multi-turn settings "where parsing failures cascade" ([arXiv:2605.29676](https://arxiv.org/html/2605.29676), v2 2026-06-17). That echoes IOTA-1's rejected-line cascade.
- **Agora** (Marro et al., 2024) proposes using natural language for rare exchanges and standardized routines for frequent ones, so protocol cost is amortized where traffic is high ([arXiv:2410.11905](https://arxiv.org/abs/2410.11905)). That is the same targeting logic as Section 8.
- **Protocol transport overhead** is small next to LLM inference: NLIP and A2A reach "near parity on end-to-end pipelines, where LLM inference dominates" ([arXiv:2610.04053](https://arxiv.org/pdf/2610.04053)). Token count, not wire format, is what matters.

---

## 8. Conclusion

**Where IOTA-1 stands.** On the evidence measured so far, IOTA-1 does not save money or latency in any workload. Its messages carried more billed tokens than concise English (s from -7.5% to -116%), and its 1,500-token primer is larger than whole conversations. Counting everything billed, the tested tasks cost an estimated 2.3x to 3.2x English, and about 2.3x per successful outcome. A compact language pays only when two things hold together:

1. **The per-message saving is real in billed tokens of the target model's tokenizer**, not in bytes and not in o200k_base alone.
2. **The primer cost per call, c*P with caching or P without, is smaller than the per-call saving**, and the one-off cache write of the primer is amortized over many calls or many sessions.

**Targets by workload** (Opus 5.5 / GPT-6.2 Sol / Gemini 4 ratios; estimates):

| Workload | Primer IOTA-1 must reach | Per-message saving needed for a 15% cut in the total bill | Verdict |
|---|---|---|---|
| Tested tasks (≈6 msgs × 35 tokens, cold cache) | ≤ about 80 to 90 tokens to save anything at s = 15%; P = 1,500 can never pay | about 32% at P = 0, about 50% at P = 100, about 87% at P = 300 | Not a viable target as designed |
| High-volume short sessions, warm shared cache | ≤ about 300 tokens (P_max ≈ 830 at s = 15%) | about 22% at P = 300, about 18% at P = 100, about 44% at P = 1,500 | Viable only with a small primer and caching discipline (stable prefix, primer before any per-session text) |
| High-volume short sessions, cold cache per session | ≤ about 100 tokens | about 46% at P = 100, about 78% at P = 300 | Avoid |
| Long multi-agent pipeline (hundreds of messages resent as history) | Up to about 1,500 tokens is fine (P_max ≈ 5,800 at s = 15%) | about 16% at P = 300, about 19% at P = 1,500 | Good target, if messages really stay in one growing context and dominate it |
| Bulk structured data (tables of hundreds of rows) | Up to about 1,500 tokens is fine (P_max ≈ 9,800 at s = 15%) | about 15% to 17% | Best first target: large outputs, large latency gain. The competition is CSV/TOON-style headers, which models already know (P ≈ 0) |

**Which workloads to target first.**

1. **Bulk tabular transfer.** The primer is negligible next to 10k-token payloads. The saving shows up almost one-for-one in cost and in decode latency. Win condition: beat compact CSV or a header-once table layout in billed tokens with no accuracy loss. Being shorter than English prose is not enough.
2. **Long-running pipelines with a single growing context.** Any s above about 4% pays at P = 1,500 with caching. Caveat: in many real systems history is compacted, or tool output and documents dominate the context, so the effective s on the whole bill is s times the share of context that is inter-agent messages.
3. **High-volume short sessions, last, and only after the primer is cut to 300 tokens or fewer** (ideally about 100, or near zero by leaning on conventions models already know). It also needs s of at least about 20% and a warm shared cache.

**Design and measurement implications.**

- Shrink the primer by an order of magnitude. Every 150 primer tokens costs, per call, what 1 message token saved buys back (warm cache, Opus-class ratios).
- Choose surface forms that are single tokens in o200k_base and in Claude's and Gemini's tokenizers. That means ASCII, common English words, and no sigils or glued symbols.
- Measure on the bill, not on message text. Record each vendor's `usage` fields (uncached input, cache write, cache read, output including reasoning) for both arms, including system prompts. Report dollars and seconds per successful task, with the same caching set-up in both arms.
- Make validation failures non-cascading. A rejected line should not drop the session's DEFs and id.

---

## References

Pricing and caching (all read 2026-12-16; copy timestamps where the fetch tool reported one):

1. Anthropic, Pricing. https://platform.claude.com/docs/en/about-claude/pricing (redirected from docs.anthropic.com).
2. Anthropic, Prompt caching. https://platform.claude.com/docs/en/build-with-claude/prompt-caching
3. Anthropic, Token counting. https://platform.claude.com/docs/en/build-with-claude/token-counting
4. Anthropic, Reducing latency. https://platform.claude.com/docs/en/test-and-evaluate/strengthen-guardrails/reduce-latency
5. OpenAI, API pricing. https://developers.openai.com/api/docs/pricing
6. OpenAI, GPT-6.2 Sol model page. https://developers.openai.com/api/docs/models/gpt-6.2-sol (copy 2026-12-16 08:40 UTC)
7. OpenAI, GPT-6.2 Astra model page. https://developers.openai.com/api/docs/models/gpt-6.2-astra (copy 2026-12-16 10:18 UTC)
8. OpenAI, Prompt caching guide. https://developers.openai.com/api/docs/guides/prompt-caching (copy 2026-12-16 20:47 UTC)
9. Google, Gemini Developer API pricing. https://ai.google.dev/gemini-api/docs/pricing?hl=en (copy 2026-11-01); https://ai.google.dev/gemini-api/docs/pricing?authuser=2 (copy 2026-10-28); https://ai.google.dev/gemini-api/docs/pricing (copy "Last updated 2026-06-02", stale)
10. DeepSeek, Models and pricing. https://api-docs.deepseek.com/quick_start/pricing (copy 2026-12-15 23:00 UTC)
11. tomTOP, "Google's Gemini 4 Cache Writes Jump 25% on Jan 12, 2027", DEV Community (third-party, unverified). https://dev.to/tomtoptomtop/googles-gemini-4-cache-writes-jump-25-on-jan-12-2027-exact-break-even-math-and-the-opt-out-trap-eli
12. morphllm, Gemini API pricing tracker (secondary). https://www.morphllm.com/gemini-api-pricing ; DeepSeek tracker https://www.morphllm.com/deepseek-api

Latency and tokens:

13. Artificial Analysis, Claude Opus 5.5. https://artificialanalysis.ai/models/claude-opus-5-5-low
14. Databricks, LLM Inference Performance Engineering: Best Practices (2023-10-12). https://www.databricks.com/blog/llm-inference-performance-engineering-best-practices
15. NVIDIA, LLM Benchmarking: Fundamental Concepts. https://developer.nvidia.com/blog/llm-benchmarking-fundamental-concepts
16. S. Willison, Claude Token Counter, now with model comparisons (2026-04-20). https://simonwillison.net/2026/Apr/20/claude-token-counts/
17. G. Anhaia, Tokenizer quirks: Claude, GPT and Gemini don't count the same text the same way, DEV Community. https://dev.to/gabrielanhaia/tokenizer-quirks-claude-gpt-and-gemini-dont-count-the-same-text-the-same-way-1522
18. Anthropic, How we built our multi-agent research system (2025-06-13). https://www.anthropic.com/engineering/multi-agent-research-system

Compact formats and agent protocols:

19. Wikipedia, Token-Oriented Object Notation. https://en.wikipedia.org/wiki/Token-Oriented_Object_Notation
20. I. Matveev, TOON vs JSON: A Benchmark of Plain and Constrained Decoding Generation, arXiv:2603.03306 (2026). https://arxiv.org/abs/2603.03306
21. L. Kutschka, B. C. Geiger, Notation Matters: A Benchmark Study of Token-Optimized Formats in Agentic AI Systems, arXiv:2605.29676 (2026). https://arxiv.org/html/2605.29676
22. S. Marro et al., A Scalable Communication Protocol for Networks of Large Language Models (Agora), arXiv:2410.11905 (2024). https://arxiv.org/abs/2410.11905
23. R. Sinha et al., The Cost of a Hop: Benchmarking NLIP and A2A, arXiv:2610.04053. https://arxiv.org/pdf/2610.04053

---

## Limitations and what I could not do

- **No API calls**, so there are no measured cache hits, thinking tokens or latencies. Everything in Sections 3 to 6 is modelled.
- **Unverified Gemini terms.** The Google pricing page reached me only as stored copies dated 2026-10-28 and 2026-11-01, not a fresh read, so the Gemini 4 Argon December prices come from the page's own announced December 1 change. The Gemini 4 cache-write charge from 2027-01-12 and the 4,096-token threshold come from a third-party post and are unverified. OpenAI's pricing page lists "gpt-6.3-astra" while the model page says "gpt-6.2-astra"; both show the same prices.
- **Tokenizer.** The prompt's token counts use o200k_base. I could not recount them in Claude's tokenizer: there was no test data, and it would need an API call.
- **Unreported test details.** Messages per conversation in the English arm and the size of the base system prompt were not reported. I assumed 6 messages and S0 = 600 tokens. S0 cancels out of the difference except through caching thresholds.
- **Search budget.** The shared web-search budget ran out partway through. I could not look up a few further references (for example prompt-compression papers such as LLMLingua, and tokenizer-fairness studies), so they are not cited.

---

## Appendix A. Model script (`cost_model.py`, Python 3 standard library)

Run with `python3 -I cost_model.py`.

```python
#!/usr/bin/env python3
"""Cost and latency model for a compact agent-to-agent language (e.g. IOTA-1).

Pure Python 3 standard library. All prices are USD per 1M tokens, list prices
read 2026-12-16 (see the report for URLs). Everything this script prints is
an ESTIMATE computed from those prices and from the stated assumptions;
nothing here is a measurement.

Model
-----
A conversation is a list of messages m_1..m_T sent alternately by agents
A and B (two-agent relay, as in the December 2026 test). Every message is
produced by one API call. The call that produces m_k by agent X has
  input  = S0 + P + sum_{j<k} m_j      (system prompt + primer + history)
  output = m_k (+ H thinking tokens, same in both arms unless dH != 0)
Caching (automatic prefix caching, as offered by Anthropic, OpenAI >= 5.6,
Gemini 4 implicit, DeepSeek): the prefix that X's previous call sent is read
at c * p_in; the rest of the input is written at w * p_in (when the whole
prompt reaches the vendor's minimum cacheable length; else billed at p_in
and not cached). 'warm' = the system prompt (S0+P) is already in cache from
other sessions, so the first call of each agent also reads it.
"""
import csv, io, math, sys

USE_MIN = False   # main tables ignore vendor minimum cacheable length; see table 'threshold_effect'

VENDORS = {
    # name: p_in, p_out, write multiplier w, read multiplier c, min cacheable tokens
    "anthropic_opus_5_5":   dict(p_in=4.00, p_out=20.00, w=1.25, c=0.05,  min_cache=512),
    "anthropic_haiku_5_5":  dict(p_in=0.10, p_out=0.50,  w=1.25, c=0.10,  min_cache=512),
    "openai_gpt_6_2_sol":   dict(p_in=2.00, p_out=10.00, w=1.25, c=0.05,  min_cache=1024),
    "openai_gpt_6_luna":    dict(p_in=0.10, p_out=0.50,  w=1.25, c=0.10,  min_cache=1024),
    "google_gemini_4_argon":dict(p_in=4.00, p_out=20.00, w=1.00, c=0.05,  min_cache=4096),  # w=1.25 from 2027-01-12 (unverified, third-party); min 4096 per same source
    "deepseek_flash_offpk": dict(p_in=0.15, p_out=0.60,  w=1.00, c=0.02,  min_cache=0),     # min not stated on page; 0 assumed
    "google_gemini_4_argon_after_2027_01_12": dict(p_in=4.00, p_out=20.00, w=1.25, c=0.05, min_cache=4096),  # UNVERIFIED third-party report
}

def conv_cost(msgs, P, S0, v, cache, H=0, dH=0, compact=False, X=0):
    """Return (cost_usd, tokens dict) for one conversation.
    msgs: message sizes (tokens) in send order, alternating agents A,B.
    P: primer tokens (only charged when compact=True).
    S0: base system prompt tokens (both arms).
    cache: 'none' | 'cold' | 'warm'.
    H: thinking tokens per call (both arms); dH: extra thinking per call in compact arm.
    X: other per-call context appended to history (tool results etc.), same both arms.
    """
    p_in, p_out, w, c, mn = v["p_in"], v["p_out"], v["w"], v["c"], (v["min_cache"] if USE_MIN else 0)
    S = S0 + (P if compact else 0)
    prev_input = {0: None, 1: None}   # last input length sent by each agent
    hist = 0
    tin_full = tin_write = tin_read = tout = 0.0
    for k, m in enumerate(msgs):
        a = k % 2
        inp = S + hist
        if cache == "none" or inp < mn:
            full, write, read = inp, 0, 0
        else:
            if prev_input[a] is not None and prev_input[a] >= mn:
                read = prev_input[a]
            elif cache == "warm" and S >= mn:
                read = S
            else:
                read = 0
            write = inp - read
            full = 0
        tin_full += full; tin_write += write; tin_read += read
        out = m + H + (dH if compact else 0)
        tout += out
        prev_input[a] = inp
        hist += m + X
    cost = (tin_full * p_in + tin_write * w * p_in + tin_read * c * p_in + tout * p_out) / 1e6
    return cost, dict(in_full=tin_full, in_write=tin_write, in_read=tin_read, out=tout)

def conv_latency(msgs, P, S0, v, cache, compact, H=0, dH=0, X=0,
                 ttft0=1.0, prefill_tps=5000.0, decode_tps=113.0):
    """Sequential end-to-end latency (s), ESTIMATE. Cached prefix assumed ~free to prefill."""
    S = S0 + (P if compact else 0)
    prev_input = {0: None, 1: None}; hist = 0; t = 0.0
    for k, m in enumerate(msgs):
        a = k % 2; inp = S + hist
        cached = 0
        mn = v["min_cache"] if USE_MIN else 0
        if cache != "none" and inp >= mn:
            if prev_input[a] is not None and prev_input[a] >= mn:
                cached = prev_input[a]
            elif cache == "warm" and S >= mn:
                cached = S
        t += ttft0 + (inp - cached) / prefill_tps + (m + H + (dH if compact else 0)) / decode_tps
        prev_input[a] = inp; hist += m + X
    return t

def saving(eng_msgs, s, P, S0, v, cache, **kw):
    """English cost minus compact cost (positive = compact saves)."""
    cmp_msgs = [m * (1 - s) for m in eng_msgs]
    ce, _ = conv_cost(eng_msgs, 0, S0, v, cache, compact=False, **kw)
    cc, _ = conv_cost(cmp_msgs, P, S0, v, cache, compact=True, **kw)
    return ce - cc, ce, cc

def breakeven_T(e, s, P, S0, v, cache, Tmax=5000, **kw):
    for T in range(1, Tmax + 1):
        d, _, _ = saving([e] * T, s, P, S0, v, cache, **kw)
        if d > 1e-15:
            return T
    return None

def p_max(eng_msgs, s, S0, v, cache, **kw):
    """Largest primer (tokens) for which compact still saves (bisection on P)."""
    lo, hi = 0.0, 1e6
    if saving(eng_msgs, s, 0, S0, v, cache, **kw)[0] <= 0:
        return 0.0
    for _ in range(60):
        mid = (lo + hi) / 2
        if saving(eng_msgs, s, mid, S0, v, cache, **kw)[0] > 0: lo = mid
        else: hi = mid
    return lo

def s_min(eng_msgs, P, S0, v, cache, **kw):
    lo, hi = 0.0, 0.999
    if saving(eng_msgs, hi, P, S0, v, cache, **kw)[0] <= 0:
        return None
    for _ in range(50):
        mid = (lo + hi) / 2
        if saving(eng_msgs, mid, P, S0, v, cache, **kw)[0] > 0: hi = mid
        else: lo = mid
    return hi

def to_csv(rows, header):
    b = io.StringIO(); wr = csv.writer(b, lineterminator="\n")
    wr.writerow(header); wr.writerows(rows); return b.getvalue()

if __name__ == "__main__":
    S0 = 600          # ASSUMPTION: base system prompt (task brief etc.) without primer
    V = VENDORS["anthropic_opus_5_5"]
    Ps = [1500, 300, 100, 0]; ss = [0.10, 0.20, 0.30, 0.50]
    caches = ["none", "cold", "warm"]
    out = {}

    # ---- Table 1: break-even conversation length (messages), Opus 5.5 ratios
    for e in (40, 200):
        rows = []
        for cache in caches:
            for P in Ps:
                row = [e, cache, P]
                for s in ss:
                    T = breakeven_T(e, s, P, S0, V, cache)
                    row.append(T if T is not None else ">5000")
                rows.append(row)
        out[f"breakeven_e{e}"] = to_csv(rows, ["eng_tokens_per_msg", "cache", "primer_P", "s=10%", "s=20%", "s=30%", "s=50%"])

    # ---- Table 1b: same, other vendors, e=40, cold cache and none
    rows = []
    for vn, vv in VENDORS.items():
        for cache in ("none", "cold", "warm"):
            for P in (1500, 300, 100):
                row = [vn, cache, P] + [breakeven_T(40, s, P, S0, vv, cache) or ">5000" for s in ss]
                rows.append(row)
    out["breakeven_vendors_e40"] = to_csv(rows, ["vendor", "cache", "primer_P", "s=10%", "s=20%", "s=30%", "s=50%"])

    # ---- Table 2: measured tasks (ESTIMATE of billed cost from measured message tokens)
    n_msgs = 5.6  # 84 IOTA lines / 15 conversations; assumed same count in English arm
    n = 6         # rounded for the per-message list
    tasks = {"ci-triage": (212.8, 228.8), "data-handoff": (125.8, 272.0),
             "data-handoff(Eng success-only)": (153.0, 272.0), "scheduling": (141.8, 214.4)}
    rows = []
    for t, (E, I) in tasks.items():
        s_obs = (E - I) / E
        for cache in caches:
            ce, _ = conv_cost([E / n] * n, 0, S0, V, cache)
            ci, _ = conv_cost([I / n] * n, 1500, S0, V, cache, compact=True)
            ci0, _ = conv_cost([I / n] * n, 0, S0, V, cache, compact=True)
            rows.append([t, f"{s_obs:.3f}", cache, f"{ce*1000:.3f}", f"{ci*1000:.3f}", f"{ci0*1000:.3f}",
                         f"{(ci/ce-1)*100:.1f}", f"{(ci0/ce-1)*100:.1f}"])
    out["measured_tasks"] = to_csv(rows, ["task", "observed_s", "cache", "eng_usd_per_1000conv",
                                          "iota_P1500_usd_per_1000conv", "iota_P0_usd_per_1000conv",
                                          "iota_P1500_vs_eng_pct", "iota_P0_vs_eng_pct"])

    # cost per successful conversation (all three tasks pooled), Opus 5.5, cold cache
    totE = totI = 0.0
    for t in ("ci-triage", "data-handoff", "scheduling"):
        E, I = tasks[t]
        totE += conv_cost([E / n] * n, 0, S0, V, "cold")[0] * 5
        totI += conv_cost([I / n] * n, 1500, S0, V, "cold", compact=True)[0] * 5
    out["per_success"] = to_csv([["english", f"{totE:.5f}", 13, f"{totE/13*1000:.3f}"],
                                 ["iota1_P1500", f"{totI:.5f}", 15, f"{totI/15*1000:.3f}"]],
                                ["arm", "usd_15_conversations", "successes", "usd_per_1000_successes"])

    # ---- Workloads
    W = {
        "pipeline_300msg_e150": dict(msgs=[150] * 300, cache="cold"),
        "pipeline_300msg_e150_nocache": dict(msgs=[150] * 300, cache="none"),
        "short_sessions_6msg_e40_warm": dict(msgs=[40] * 6, cache="warm"),
        "short_sessions_6msg_e40_cold": dict(msgs=[40] * 6, cache="cold"),
        "bulk_table_500rows": dict(msgs=[60, 12500, 30, 12500, 20], cache="cold"),
    }
    rows = []
    for wn, wv in W.items():
        for s in ss:
            row = [wn, s]
            for P in Ps:
                d, ce, cc = saving(wv["msgs"], s, P, S0, V, wv["cache"])
                row.append(f"{d/ce*100:.1f}")
            row.append(f"{p_max(wv['msgs'], s, S0, V, wv['cache']):.0f}")
            rows.append(row)
        rows.append([wn, "s_min@P", *[(f"{x*100:.1f}%" if x is not None else "n/a") for x in
                     (s_min(wv['msgs'], P, S0, V, wv['cache']) for P in Ps)], ""])
    out["workloads"] = to_csv(rows, ["workload", "s", "net_saving_pct_P1500", "net_saving_pct_P300",
                                     "net_saving_pct_P100", "net_saving_pct_P0", "P_max_tokens"])

    # absolute $ per workload unit, all vendors, s=30%, P=300 and 1500
    rows = []
    for wn, wv in W.items():
        for vn, vv in VENDORS.items():
            ce = conv_cost(wv["msgs"], 0, S0, vv, wv["cache"])[0]
            for P in (1500, 300):
                d = saving(wv["msgs"], 0.30, P, S0, vv, wv["cache"])[0]
                rows.append([wn, vn, P, f"{ce:.6f}", f"{d:.6f}", f"{d/ce*100:.1f}"])
    out["workloads_vendors_s30"] = to_csv(rows, ["workload", "vendor", "P", "english_usd_per_unit",
                                                 "saving_usd_per_unit", "saving_pct"])

    # ---- Thinking-token sensitivity: extra thinking per call that wipes out the saving
    rows = []
    for wn, wv in W.items():
        for P in (1500, 300, 0):
            d = saving(wv["msgs"], 0.30, P, S0, V, wv["cache"])[0]
            calls = len(wv["msgs"])
            # each extra thinking token costs p_out once (thinking not resent in history: assumption)
            dh = d / (calls * V["p_out"] / 1e6)
            rows.append([wn, P, f"{dh:.1f}"])
    out["thinking_breakeven"] = to_csv(rows, ["workload", "P", "extra_thinking_tokens_per_call_that_cancel_s30"])

    # ---- Latency (ESTIMATE)
    rows = []
    for wn, wv in W.items():
        for s in (0.10, 0.30, 0.50):
            le = conv_latency(wv["msgs"], 0, S0, V, wv["cache"], False)
            for P in (1500, 0):
                lc = conv_latency([m * (1 - s) for m in wv["msgs"]], P, S0, V, wv["cache"], True)
                rows.append([wn, s, P, f"{le:.1f}", f"{lc:.1f}", f"{(le-lc):.1f}", f"{(le-lc)/le*100:.1f}"])
    out["latency"] = to_csv(rows, ["workload", "s", "P", "english_s", "compact_s", "saved_s", "saved_pct"])

    # ---- Chart data: net saving vs T (e=40, s=30%, cold), per P
    rows = []
    for T in (2, 4, 6, 10, 20, 50, 100, 200, 500):
        row = [T]
        for P in Ps:
            d, ce, _ = saving([40] * T, 0.30, P, S0, V, "cold")
            row.append(f"{d/ce*100:.1f}")
        rows.append(row)
    out["chart_saving_vs_T"] = to_csv(rows, ["T_msgs", "P1500", "P300", "P100", "P0"])

    # ---- Threshold effect: vendor minimum cacheable length switched ON
    USE_MIN = True
    rows = []
    for vn in ("anthropic_opus_5_5", "openai_gpt_6_2_sol", "google_gemini_4_argon"):
        vv = VENDORS[vn]
        for P in (1500, 300, 0):
            d, ce, cc = saving([40] * 6, 0.30, P, S0, vv, "cold")
            rows.append([vn, vv["min_cache"], P, f"{ce*1000:.3f}", f"{cc*1000:.3f}", f"{d/ce*100:.1f}"])
    out["threshold_effect_short6_e40_s30_cold"] = to_csv(rows, ["vendor", "min_cacheable", "P", "eng_usd_per_1000", "compact_usd_per_1000", "saving_pct"])
    USE_MIN = False

    # ---- ASCII chart 1: break-even T vs s (log scale), e=40, cold cache, Opus 5.5 ratios
    def bar(x, xmax, width=50, log=True):
        if x is None: return "#" * width + " (never <=5000)"
        if log: n = int(round(width * math.log10(max(x, 1)) / math.log10(xmax)))
        else: n = int(round(width * x / xmax))
        return "#" * max(n, 0)
    lines = ["Chart 1. Break-even conversation length (messages, log scale 1..5000), e=40 tokens/msg, Opus 5.5 ratios, cold per-conversation cache"]
    for P in Ps:
        for s in ss:
            T = breakeven_T(40, s, P, S0, V, "cold")
            lines.append(f"P={P:>4} s={int(s*100):>2}% |{bar(T, 5000)} {T}")
    out["chart1"] = "\n".join(lines) + "\n"

    # ---- ASCII chart 2: net saving % vs T (e=40,s=30%,cold)
    lines = ["Chart 2. Net saving (% of English bill) vs conversation length, e=40, s=30%, cold cache, Opus 5.5. Each column '|' is 0%; '+' right = saves, '-' left = loses (1 char = 5 pts, clipped at -100%)"]
    for T in (2, 4, 6, 10, 20, 50, 100, 200, 500):
        parts = []
        for P in Ps:
            d, ce, _ = saving([40] * T, 0.30, P, S0, V, "cold")
            pct = d / ce * 100
            neg = int(min(-pct, 100) / 5) if pct < 0 else 0
            pos = int(pct / 5) if pct > 0 else 0
            parts.append(f"P={P:>4}: {('-'*neg):>20}|{('+'*pos):<7}{pct:7.1f}%")
        lines.append(f"T={T:>3}  " + "   ".join(parts[:2]))
        lines.append(f"       " + "   ".join(parts[2:]))
    out["chart2"] = "\n".join(lines) + "\n"

    # ---- ASCII chart 3: required per-message saving s*e (tokens) vs P, steady-state warm cache
    lines = ["Chart 3. Steady-state rule with a warm shared cache: tokens a message must save (s*e) so each call pays for re-reading the primer, s*e >= c*P/(r+2w). 1 char = 1 token"]
    for vn in ("anthropic_opus_5_5", "anthropic_haiku_5_5", "openai_gpt_6_2_sol", "google_gemini_4_argon", "deepseek_flash_offpk"):
        vv = VENDORS[vn]; r = vv["p_out"] / vv["p_in"]
        for P in (1500, 300, 100):
            need = vv["c"] * P / (r + 2 * vv["w"])
            lines.append(f"{vn:<24} P={P:>4} |{'#'*int(round(need))} {need:.2f}")
    out["chart3"] = "\n".join(lines) + "\n"

    for k, vtxt in out.items():
        print(f"### {k}\n{vtxt}")
```

## Appendix B. Helper for Table 7 (`extra.py`)

```python
import sys
sys.path.insert(0, '/tmp/iota07')
from cost_model import *
S0=600; V=VENDORS["anthropic_opus_5_5"]
W = {"pipeline_300msg_e150":([150]*300,"cold"),
     "short_6msg_e40_warm":([40]*6,"warm"),
     "short_6msg_e40_cold":([40]*6,"cold"),
     "bulk_table_500rows":([60,12500,30,12500,20],"cold"),
     "measured_like_6msg_e35_cold":([35]*6,"cold")}
print("workload,P_max_at_s15,s_for_15pct_net_P1500,s_for_15pct_net_P300,s_for_15pct_net_P100,s_for_15pct_net_P0")
for wn,(m,c) in W.items():
    pm = p_max(m,0.15,S0,V,c)
    res=[]
    for P in (1500,300,100,0):
        lo,hi=0.0,0.999
        ok = saving(m,hi,P,S0,V,c)
        if ok[0]/ok[1] < 0.15: res.append("n/a"); continue
        for _ in range(50):
            mid=(lo+hi)/2
            d,ce,_=saving(m,mid,P,S0,V,c)
            if d/ce>=0.15: hi=mid
            else: lo=mid
        res.append(f"{hi*100:.1f}%")
    print(f"{wn},{pm:.0f},"+",".join(res))
```
