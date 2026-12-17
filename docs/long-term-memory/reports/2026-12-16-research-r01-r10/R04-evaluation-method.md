# **JAI-R04: Credible Evaluation Protocol for Agent Communication Efficiency**

## **1\. Summary**

Credibly testing whether a revised IOTA-1 cuts token use below concise English without losing task success requires a **fixture-paired, gateway-metered confirmatory gate of 480 conversations per arm** (6 tasks × 4 model pairs × 20 paired fixtures per cell; 1,440 runs across English, JSON, and IOTA-1; estimated standalone warm-cache spend **\$64.63** at December 16, 2026 Standard API rates) **\[measured\]**  
1  
. Three numbers govern the design:

1. **480 paired conversations per arm** achieves **\>95% power** for pooled task-success non-inferiority (−5.0 percentage points, one-sided α \= 0.05) and **86.6% random-effects power** for a 15% token reduction across heterogeneous tasks and models; single-task 80% power needs 5 (CI triage), 8–19 (fixed Data handoff), and 27–34 (Scheduling) runs per arm **\[measured\]**  
2. 1  
3. .  
4. **21.3%–23.0% wire-token reduction** is the warm-cache break-even required to amortize a 1,700-token primer inside a cache-equalized 5,000-token harness on Claude Opus 5.5 and GPT-6.2 Sol (0.05× cache read); uncached or below Gemini 4's 4,096-token floor, the primer adds \+155% to \+208% cost **\[measured\]**  
5. 1  
6. .  
7. **91.7%** of pilot English Data handoff variance came from two harness-allowed early stops, while **30%–36%** of IOTA-1 pilot tokens were optional headers and ɩ1 markers **\[measured/reported\]**  
8. 1  
9. .

## **2\. Findings**

### **2.1 Pilot Audit, Statistical Power, and Hypothesis Testing**

All named products in the brief were verified active on December 16, 2026 before relying on them: JustAnIota.com (ɩ.com redirect) publishes the IOTA-1 compact-message workbench **\[reported\]**  
2  
, Anthropic released Claude Opus 5.5 (claude-opus-5-5) on September 22, 2026 **\[reported\]**  
3  
, and OpenAI's tiktoken library ships o200k\_base (199,998 regular \+ 2 special tokens) **\[reported\]**  
4  
. Throughout this report, **measured** denotes calculations performed here or empirical figures verified directly in primary study text, **reported** denotes brief-supplied pilot counts, vendor documentation specs, or figures quoted via secondary summaries, and **inference** denotes methodological reasoning and projections.  
Recomputing exact Welch two-sample statistics from the December 16, 2026 pilot summary (Claude Opus 5.5 self-play, n \= 5 per arm across three tasks, o200k\_base message tokens only) **\[reported\]** shows that IOTA-1 used significantly more tokens than concise English on Data handoff (+146.2 tokens, \+116.2%, Welch t \= 6.68, df \= 7.48, p \= 0.0002) and Scheduling (+72.6 tokens, \+51.2%, t \= 3.76, df \= 4.89, p \= 0.0137), whereas CI triage (+16.0 tokens, \+7.5%, t \= 1.71, df \= 6.03, p \= 0.1388) was not distinguishable from noise **\[measured\]**  
1  
. The pilot's syntax-failure denominator reconciles algebraically: 5 × (6.4 \+ 7.0 \+ 3.4) \= 84.0 total IOTA-1 lines, making 19 invalid lines a **22.6% invalid-line rate** **\[measured\]**  
1  
. On task completion, neither Data handoff (5/5 vs 3/5, Fisher two-sided p \= 0.4444, Boschloo two-sided p \= 0.1874) nor pooled completion (15/15 vs 13/15, Fisher p \= 0.4828, Boschloo p \= 0.3616) approached significance **\[measured\]**  
1  
.  
A critical artifact hides inside English Data handoff's dispersion (mean \= 125.8, SD \= 38.9, coefficient of variation CV \= 30.9%). Because the three completed English runs averaged 153.0 tokens **\[reported\]**, the five-run total (629.0) forces the two early-stopped failures to average exactly 85.0 tokens **\[measured\]**  
1  
. Decomposing the total sum of squares (SS\_total \= 4 × 38.9² \= 6,052.84) into between-status (3 × (153.0 − 125.8)² \+ 2 × (85.0 − 125.8)² \= 5,548.80) and within-status (504.04) components demonstrates algebraically that **91.7% of raw English Data handoff variance came purely from premature termination** **\[measured\]**  
1  
. Conditional on completing the task, the standard deviation of the three successful English runs is bounded above at 15.88 tokens (CV ≤ 10.4%), with a pooled within-status SD of 12.96 (CV \= 8.5%) **\[measured\]**  
1  
. Sizing a fixed harness from raw SD \= 38.9 would therefore over-budget Data handoff by roughly threefold **\[inference\]**  
1  
.  
![][image1]  
At n \= 5 per arm, the pilot had adequate power for a 15% reduction only on CI triage (80.9% raw Welch; 90.4% log-ratio), while falling to **11.8%–17.0% power** on raw Data handoff and Scheduling—where the 80%-power minimum detectable effect was a 37.7%–39.6% reduction **\[measured\]**  
1  
. Exact iterative noncentral-t power calculations for detecting a 15% token reduction at 80% power (α \= 0.05) yield sharply task-dependent per-arm sample sizes **\[measured\]**  
1  
:

| Pilot Task Scenario | English CV | IOTA-1 CV | Welch Abs. SD (2-sided / 1-sided) | Log-Ratio 0.85 (2-sided / 1-sided) | Paired Log-Ratio (ρ \= 0.3 / 0.5) | Browne 80% UCL (Abs. / Log, df \= 8\) |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| CI triage (raw) | 4.6% | 8.1% | 5 / 4 | 5 / 4 | 5 / 4 | 8 / 6 |
| Data handoff (raw, incl. 2 early stops) | 30.9% | 10.9% | 54 / 43 | 33 / 26 | 27 / 23 | 93 / 54 |
| Data handoff (completed English bound, μ \= 153, SD ≤ 15.88) | 10.4% | 10.9% | 19 / 15 | 8 / 7 | 7 / 6 | 31 / 13 |
| Scheduling (raw) | 28.8% | 6.4% | 34 / 27 | 27 / 21 | 24 / 22 | 58 / 45 |

Two statistical pitfalls shape test selection for token counts. First, variance estimates from n \= 5 per arm (df \= 4 per arm, df \= 8 pooled) are right-skewed, so plugging a raw sample variance into a power formula underpowers roughly half of follow-up trials **\[reported\]**  
6  
. Browne's (1995) upper confidence limit (UCL) adjustment multiplies pilot variance by df / χ²(0.20, df) for 80% coverage—1.742× at df \= 8 (SD × 1.320) or 1.329× pooled across all six pilot cells (df \= 24) **\[measured\]**  
1  
. Second, a 3,000-replication unpaired Monte Carlo simulation on skewed Scheduling-like spreads (CV\_E \= 28.8%, CV\_I \= 6.4%, n \= 32 per arm) exposed a **Jensen's inequality trap in naive log-linear testing** **\[measured\]**  
1  
. Because ![][image2], unequal variances create a **3.9% geometric-mean shift** when arithmetic means are equal **\[measured\]**  
1  
. Under an arithmetic-mean null, a Welch t-test on log(tokens) exhibited **11.4% Type I error** (at nominal 5%) and only **64.6% power** for a 15% arithmetic-mean reduction **\[measured\]**  
1  
. In the same simulation, three arithmetic-mean ratio estimators stayed well calibrated: the unpaired delta-method log-ratio t-test (5.9% Type I error at n \= 32, 5.3% at n \= 27, 5.4% at n \= 34; 86.3% power at n \= 32), Gamma GLM with log link and HC1 variance (7.2% Type I, 88.7% power), and BCa bootstrap of the arithmetic-mean ratio (6.6% Type I, 90.8% power over 500 sims) **\[measured\]**  
1  
. Because API spend scales linearly with the **arithmetic mean**, the primary continuous analysis should estimate the **ratio of arithmetic means** via a **paired Gamma generalized linear mixed model (GLMM) with a log link** corroborated by a **stratified paired BCa bootstrap** (10,000 fixture-clustered resamples), using the paired delta-method log-ratio t-test for single-cell diagnostics **\[inference\]**.  
Pairing across **distinct parameterized fixtures** (identical seeded inputs run in English, JSON, and IOTA-1) follows Evan Miller's Anthropic evaluation framework (*Adding Error Bars to Evals*, 2024): positive cross-arm difficulty correlation yields variance reduction proportional to 1 − ρ **\[measured/reported\]**  
8  
. Repeated draws on the *same* static prompt are not independent and must be averaged per fixture or analyzed with clustered standard errors **\[reported\]**  
9  
.

#### **Binary Task Success: Non-Inferiority Sets the Sample-Size Floor**

Testing "without losing task success" requires a **non-inferiority test**, not a small-sample superiority test whose failure to reject proves nothing. Exact binomial enumeration confirms that at n \= 20 per arm, even a **−20 pp collapse** (95% down to 75%) is detected only **29.9%** of the time by Fisher's exact test and **37.6%** by Boschloo's unconditional exact test; for a −10 pp drop (95% to 85%), Fisher power is **7.0%** and Boschloo power is **8.8%** **\[measured\]**  
1  
. Bowyer, Aitchison, and Ivanova (ICML 2025\) likewise showed that Wald/CLT confidence intervals misfire on LLM evaluations with fewer than several hundred datapoints **\[measured\]**  
10  
.  
For exploratory superiority checks, **Boschloo's unconditional exact test** (or exact McNemar for paired tables) uniformly outperforms Fisher's exact test while holding exact Type I error control **\[reported/measured\]**  
1  
. For the confirmatory "no loss of task success" gate (![][image3]), use **Farrington–Manning / Newcombe–Wilson score intervals** (unpaired) or the **paired multinomial restricted-MLE score test** (implemented in Appendix A.1–A.2) **\[measured/reported\]**  
1  
. Exact power calculations show that **binary non-inferiority, not token spread, sets total study size**: proving non-inferiority within −5.0 pp at 95% baseline (80% power, one-sided α \= 0.05) requires **262 conversations/arm** unpaired or **201 paired fixtures/arm** at ρ \= 0.3 (162 at ρ \= 0.5) **\[measured\]**  
1  
.  
![][image4]

#### **Combining Tasks and Model Pairs Into One Decision**

Because format effects interact strongly with task structure and model family **\[measured\]**  
17  
, pooled inference must include **random Arm-by-Task and Arm-by-Model-Pair interaction slopes** in the Gamma GLMM (![][image5]) **\[inference\]**. Adding runs to only 3 tasks cannot beat cross-task heterogeneity: at T \= 3, P \= 1, n \= 15, fixed-effects power is 100%, yet random-effects power with modest heterogeneity (τ\_task \= 8%, τ\_model \= 5%, df \= T − 1 \= 2) stalls at **24.9%** **\[measured\]**  
1  
. Scaling to T \= 6 **tasks ×** P \= 4 **model pairs ×** n \= 20 **paired fixtures per cell (**480 **pairs/arm)** satisfies every power constraint simultaneously: pooled random-effects token power reaches **86.6%**, per-task Scheduling power across the four model pairs reaches **99.9%**, and pooled binary non-inferiority (−5.0 pp, one-sided α \= 0.05) exceeds **95%** (exact Newcombe–Wilson already hits 91.1% at 360 runs/arm; asymptotic Farrington–Manning reaches \~96.2% at 480) **\[measured\]**  
1  
.  
To combine token superiority, billed cost, task-success non-inferiority, and exactness into **one ship/no-ship rule** without inflating Type I error, apply **Berger's (1982) Intersection-Union Test (IUT)** **\[reported\]**  
21  
. Because a release passes **if and only if every co-primary gate succeeds simultaneously**, global false-positive error remains ≤ α when each individual gate runs at α (no Bonferroni penalty on the co-primary bundle), while **Holm–Bonferroni** correction protects secondary per-task and per-model-pair claims **\[reported/inference\]**  
20  
.

### **2.2 Fair Cost Accounting, Prompt Caching, and Tokenizer Reality**

Counting only visible message tokens with o200k\_base—as the pilot did—introduces three compounding distortions that can reverse which protocol costs less in production **\[measured\]**  
1  
.

#### **Distortion 1: Provider Tokenizers Diverge by 1.17× to 2.65×**

Anthropic's official documentation states that Claude 4.7 and later models—including **Claude Opus 5.5, Sonnet 5.5, and Haiku 5.5**—use a newer tokenizer producing **approximately 30% more tokens** for identical text than Claude 4.5/4.6 **\[reported\]**  
26  
. Independent vendor engineering benchmarks using official provider counting endpoints quantified even wider cross-family spreads: TensorZero measured claude-opus-4-7 emitting **1.57×** as many tokens as gpt-5.4 on plain text and **2.65×** on structured tool schemas (5.3× effective cost despite a 2× list-price ratio) **\[measured\]**  
25  
, while Firecrawl's August 2026 15-page web benchmark measured Claude at 1.17×–1.21× and Gemini at 1.19×–1.25× GPT token counts **\[measured\]**  
30  
. Moreover, ɩ1 encodes U+0269 as two non-ASCII UTF-8 bytes (0xc9 0xa9 \+ 0x31) **\[measured\]**  
1  
, and punctuation-heavy syntax fragments inconsistently across vocabularies **\[measured\]**  
30  
. Credible evaluations must therefore call **each provider's official counter** (POST /v1/messages/count\_tokens, POST /v1/responses/input\_tokens, and countTokens) and log every API response's usage block, keeping o200k\_base strictly as a secondary cross-format reference **\[reported/inference\]**  
26  
.

#### **Distortion 2: December 2026 Prompt-Caching Rules Reshape Primer Economics**

In a December 2026 cross-provider study (arXiv:2612.15434v1, non-peer-reviewed preprint), Reischl and Feurer measured that pricing agent loops cold without cache splits **flipped the sign of the cost difference on three of six models**: gpt-6-luna (\+1.20% billed vs −21.17% cold), DeepSeek V4.1 Flash (\+0.13% vs −9.76%), and Claude Sonnet 5.5 (\+9.51% vs −15.11%) **\[measured\]**  
20  
. Secondary summaries of the same preprint report that changing a single cache breakpoint cut a 62-run pilot bill by **3.4×** (\$34.96 down to \$10.42) **\[reported\]**  
33  
. Official Standard API prices and caching rules verified directly from vendor documentation as of **December 16, 2026** (note that provider rates change frequently, with two Google increases already scheduled for January 2027\) reveal sharp structural differences **\[reported\]**  
3  
:

| Provider & Model (Verified 2026-12-16) | Input / Output (\$/MTok) | Cache Write Mult. & TTL | Cache Read (\$/MTok & Mult.) | Min Cacheable Prefix | Key Caching Mechanics (Official Docs) |
| :---- | :---- | :---- | :---- | :---- | :---- |
| **Anthropic** claude-opus-5-5 | \$4.00 / \$20.00 | 1.25× (\$5.00, 5m); 2.0× (\$8.00, 1h) | \$0.20 (0.05×, 95% off) | **512 tokens** | Opt-in via cache\_control (top-level auto or ≤4 breakpoints); below 512 fails silently; TTL refreshes on hit 3 . |
| **Anthropic** claude-sonnet-5-5 | \$2.00 / \$10.00 | 1.25× (\$2.50, 5m); 2.0× (\$4.00, 1h) | \$0.10 (0.05×, 95% off) | **512 tokens** | Same rules; Batch API gives 50% off input and output 37 . |
| **Anthropic** claude-haiku-5-5 | \$0.10 / \$0.50 (≤100k) | 1.25× (\$0.125, 5m); 2.0× (\$0.20, 1h) | \$0.01 (0.10×, 90% off) | **512 tokens** | Above 100k prompt tokens, cache rates jump 5× (\$0.20→\$1.00 1h write, \$0.01→\$0.05 read) 28 . |
| **OpenAI** gpt-6.3-astra | \$8.00 / \$40.00 (≤272k) | 1.25× (\$10.00, 30m); 2.5× (\$20.00, 12h) | \$0.40 (0.05×, 95% off) | **1,024 tokens** | Implicit caching ON by default (use mode="explicit" to skip writes); 12h TTL Responses API only (added Oct 2026 per changelog reports); \>272k doubles input/cache & 1.5× output 35 . |
| **OpenAI** gpt-6.2-sol | \$2.00 / \$10.00 (≤272k) | 1.25× (\$2.50, 30m); 2.5× (\$5.00, 12h) | \$0.10 (0.05×, 95% off) | **1,024 tokens** | Same rules; prompt\_cache\_key improves routing; explicit breakpoints exact (not block-rounded) 32 . |
| **OpenAI** gpt-6.1-terra / gpt-6-luna | \$1.00/\$5.00; \$0.10/\$0.50 | 1.25× (30m); 2.5× (12h) | \$0.05 (0.05×); \$0.01 (0.10×) | **1,024 tokens** | Same caching rules; Batch and Flex 50% off Standard 35 . |
| **Google** gemini-4-carbon / neon / hydrogen | \$4/\$20; \$3/\$15; \$1.50/\$7.50 | 1.0× today; 1.25× **Jan 12, 2027** (5m min TTL) | \$0.20 / \$0.15 / \$0.075 (0.05×, 95% off) | **4,096 tokens** | **Implicit only** (no explicit cache, no storage fee); **trailing 2,050-token window recomputed** when a turn adds \<2,050 tokens; opt out of Jan 2027 writes via cache\_control={"mode":"off"} 36 . |
| **Google** gemini-3.8-flash / 3.6-flash | \$0.75/\$3.75 (**\$1.50/\$7.50 Jan 1, 2027**) | Implicit (no surcharge) or Explicit (\$0.50→\$1.00/MTok-hr storage) | \$0.075→\$0.15 (0.10×) | **4,096 tokens** | Promo rates expire Dec 31, 2026; explicit storage billed per TTL hour 36 . |

Turn-by-turn billing simulations of a 1,700-token IOTA-1 primer against a 163-token English system prompt across 5- and 10-message alternating conversations highlight four governing economic effects **\[measured\]**  
1  
. First, **uncached primer repetition is prohibitive**: on Claude Opus 5.5 (\$4/\$20), 1,700 uncached primer tokens cost \$34.00 per 1,000 conversations (M \= 5) and \$68.00 (M \= 10) versus \$3.26 and \$6.52 for English—a net penalty equal to **1,537 output tokens** (M \= 5) or **3,074 output tokens** (M \= 10), leaving IOTA-1 **\+191.0% (**M \= 5**) to \+155.1% (**M \= 10**) costlier** even at 50% message-token savings **\[measured\]**  
1  
. Second, **cold-start caching cuts primer cost 71%–83% only if the shared primer sits first** (so Agent A's Turn 1 write is read by Agent B on Turn 2, lowering Opus 5.5 primer spend to \$9.86–\$11.56/1k vs \$18.02–\$19.72/1k with two separate writes), yet even inside a cache-equalized 5,000-token harness a single cold conversation still loses **\+16.0% to \+20.4%** at −15% wire savings and needs **135 messages** (−15%) or **14 messages** (−30%) to break even standalone **\[measured\]**  
1  
.  
Third, **cache-floor cliffs invert standalone comparisons**: with zero base harness prompt, IOTA-1's 1,700 tokens clear Anthropic's 512-token and OpenAI's 1,024-token floors (\$1.70/1k warm on Opus 5.5 at M \= 5) while English's 163 tokens pay uncached rates (\$3.26/1k)—an artificial subsidy for the longer prompt—whereas on **Gemini 4** (4,096\-token floor) the standalone primer hits **0% caching** and adds **\+155% to \+208% cost** **\[measured\]**  
1  
. Fourth, **in a cache-equalized production fleet** (5,000-token shared base prompt, warm cache, 50 tok/msg English baseline), the extra 1,537 cached primer tokens still demand **23.0% wire savings (**11.5 **tok/msg at** M \= 5**)** or **21.3% (**10.7 **tok/msg at** M \= 10**)** just to break even on Opus 5.5, Sonnet 5.5, GPT-6.2 Sol, and GPT-6.3 Astra **\[measured\]**  
1  
. Compressing the primer to **700 tokens** drops warm break-even to **8.0% (**M \= 5**) / 7.4% (**M \= 10**)**, turning −25% wire savings into **−8.1% to −9.4% net dollar savings** **\[measured\]**  
1  
. On Gemini 4 Carbon inside a 5,000-token harness, the mandatory 2,050-token trailing recomputation window inflates every turn's baseline spend (\$99.08/1k warm at M \= 10 in Dec 2026; \$119.58/1k after Jan 12, 2027), compressing relative wire savings to −0.4% to −1.6% **\[measured\]**  
1  
.  
![][image6]

#### **Distortion 3: Always-On Hidden Thinking Tokens Dominate Output Spend**

On **Claude Opus 5.5**, adaptive thinking is **always on and cannot be disabled** (sending thinking: {"type": "disabled"} returns HTTP 400); every hidden thinking token bills at the full \$20.00/MTok output rate (5× input) even when display: "omitted" hides the reasoning trace **\[reported\]**  
3  
. OpenAI GPT-6 reasoning models and Google Gemini 4 (Carbon, Neon, Hydrogen) likewise bill hidden reasoning tokens at full output rates **\[reported\]**  
51  
. As the bottom panel illustrates for Claude Opus 5.5 (M \= 6, standalone warm cache, 50 tok/msg English vs 42.5 tok/msg IOTA-1), even with the standalone cache-floor advantage favoring IOTA-1, spending just **\+50 extra hidden thinking tokens/turn** checking syntax rules (250 vs 200) flips a **−13.9% bill reduction into a \+0.8% net loss** (\+15.5% at \+100 extra thinking tokens) **\[measured\]**  
1  
. Fair accounting must therefore **report visible wire tokens, billed input/cache-write/cache-read tokens, hidden thinking tokens, and invoice-reconciled USD** separately across Cold-Start, Warm-Fleet, Standalone, and Production-Base regimes **\[inference\]**  
1  
.

### **2.3 Experimental Confounds and Harness Artifacts**

Six experimental confounds routinely distort multi-agent efficiency evaluations; every one directly threatens IOTA-1 comparisons.

#### **Model and Model-Pair Interaction**

Format efficiency and reliability vary substantially across model families. Kutschka and Geiger (June 2026, arXiv:2605.29676v2) evaluated TOON and TRON against JSON across five open-weight LLMs and measured accuracy changes spanning **\+3 pp to −14 pp** for TRON and **−1 pp to −9 pp** for TOON (with every tested model losing at least 4 pp under full TOON compression), concluding that the **format–model interaction is comparable in magnitude to the format choice itself** **\[measured\]**  
18  
. Reischl and Feurer (2026) likewise found weak correlation in harness cost rankings across six models **\[measured\]**  
20  
. Self-play on a single flagship model (Opus 5.5 ↔ Opus 5.5) hides cross-vendor dialect drift, asymmetric tokenization, and weaker-model syntax collapse **\[inference\]**. Additionally, Claude Opus 5.5 thinking blocks are model-tagged and silently dropped if routed mid-stream from Fable or Mythos **\[reported\]**  
60  
. Confirmatory evaluation must therefore cover **all three major API families plus a cross-vendor heterogeneous pair** (claude-sonnet-5-5 ↔ gpt-6.2-sol) **\[inference\]**.

#### **Temperature Deprecation and Inference Nondeterminism**

Classic advice to "pin temperature \= 0" breaks on late-2026 frontier APIs. Anthropic **returns HTTP 400** when temperature, top\_p, or top\_k is sent to Claude 4.7+ models (including Opus 5.5, Sonnet 5.5, Haiku 5.5) or any model on API version 2026-10-21 onward **\[reported\]**  
56  
. Google **deprecates and ignores** sampling parameters on Gemini 4 and Gemini 3.6+ (rejecting out-of-range values with HTTP 400 and moving to full 400 rejection in future releases) **\[reported\]**  
53  
. OpenAI requires removing temperature and top\_p on GPT-6 whenever reasoning.effort is not "none" **\[reported\]**  
65  
. Even where greedy T \= 0 runs, non-associative GPU floating-point reductions and dynamic batching violate determinism: Thinking Machines Lab (September 2025\) traced run-to-run divergence to batch non-invariance (with secondary summaries reporting **80 distinct completions across 1,000** T \= 0 **calls** before batch-invariant kernels made all 1,000 identical) **\[measured/reported\]**  
66  
, and Atil et al. (arXiv:2408.04667v5) documented systematic T \= 0 instability across models (secondary reviews cite up to **15% accuracy variation and a 70% best–worst gap** over 10 runs) **\[measured/reported\]**  
69  
. The active 2026 control knob is **explicit reasoning effort**: pin effort="medium" on Claude Opus 5.5/Sonnet 5.5, reasoning.effort="medium" on GPT-6.2 Sol, and thinking\_level="medium" on Gemini 4 Hydrogen (overriding Sonnet 5.5 and Gemini 4 Hydrogen's high defaults) **\[reported/inference\]**  
3  
, omit deprecated sampling parameters, pin exact model IDs, log every response's model string and fingerprint, and rely on multi-fixture replication **\[inference\]**  
67  
.

#### **Prompt Order, Prefix Caching, and Baseline Guidance Symmetry**

Prompt structure governs both cache hit rates and format compliance. A Google Cloud engineering experiment on gemini-4-hydrogen measured that placing one changing timestamp at the start of a prompt broke caching, while moving it to the end cut input spend by **81.6%** **\[measured\]**  
73  
. Static shared material (base\_harness → format\_primer → shared\_task\_rules) must precede agent-specific roles and per-fixture facts in every arm **\[inference\]**. Embedding format syntax inside a labeled plain-text field also triggers what Kutschka and Geiger (2026) called the **Action-Input anti-pattern**, causing models to revert to JSON/prose priors **\[measured\]**  
18  
. Equally important is **instruction symmetry**: Banerjee and Chadha (EMNLP 2026, arXiv:2608.25277) found that a typed graph schema produced *zero* accuracy gain without a graph-aware receiver prompt, whereas pairing schema and interpretation guidance lifted τ-retail by **\+12.7 pp** **\[measured\]**  
19  
; Cemri et al. (MAST, 2025\) similarly lifted ChatDev success by **\+9.4%** solely by tightening role specifications **\[measured\]**  
75  
. English and JSON baselines must therefore carry the **exact same explicit field checklist and verification rules** as IOTA-1, isolating wire syntax as the lone treatment variable **\[inference\]**.

#### **Speaking Order and Role-Tag Bias**

Instruction-tuned LLMs treat user and assistant role tags as learned control signals that shape deference and evidence weighting; a 2025 empirical study (arXiv:2508.15815v3) showed turn order must be balanced so role position does not confound behavior **\[measured\]**  
76  
. In agent-to-agent dialogues, the first speaker anchors session conventions (opening HI, statement batching, timestamp style) **\[inference\]**. Protocols must counterbalance **who speaks first** 50/50 across fixtures on symmetric tasks and counterbalance **model-to-role assignment** (Initiator vs Responder) on heterogeneous pairs **\[inference\]**.

#### **Test-Harness Artifacts**

Four harness flaws systematically corrupt measurements. First, **unguarded early termination** caused both pilot English Data handoff failures and 91.7% of its variance **\[measured/reported\]**  
1  
, mirroring MAST's *Premature Termination* and *Unaware of Termination Conditions* failure modes **\[measured\]**  
75  
. An October 2026 peer-to-peer assistant study (arXiv:2610.00583, summarized on alphaXiv) reported that agents committed before pending direct messages entered context in 33%–53% of episodes; adding a deterministic server-side commit guard recovered **73.1%** of failed Opus 5 episodes and **62.3%** of Sonnet 5 episodes (vs 45.5% and 30.3% on unchanged reruns) **\[reported\]**  
78  
. All arms must share a deterministic commit\_result tool that rejects premature commits while unread peer messages or required handoff phases remain **\[inference\]**.  
Second, **fresh stateless model instances per turn with large base prompts** distort both cost and validity. Spawning a fresh stateless call every turn that rebuilds conversation history alongside a large base prompt forces quadratic uncached input growth if prefix alignment shifts, defeats multi-turn KV cache continuation, and on Claude Opus 5.5 can trigger **HTTP 400 errors** on preserved thinking-block prefix checks **\[reported/inference\]**  
56  
. Within each conversation, harnesses must maintain append-only per-agent histories (with static base prompt \+ primer frozen at byte zero), while isolating *separate* conversations via store=False and fresh session IDs **\[inference\]**.  
Third, **hidden validator retry cascades** mask real costs. With 22.6% invalid pilot lines **\[measured\]**  
1  
, Kutschka and Geiger (2026) showed that **2–3 multi-turn parse retries erase all per-call token savings**, pushing full TOON/TRON trajectories to **\+8% to \+11% net tokens** over JSON **\[measured\]**  
18  
. Never exclude failed-parse turns from totals; run **raw adherence** (primary) and **validator-retry** (secondary, all retry tokens billed) as separate pre-registered conditions **\[inference\]**. Fourth, **silent cost-meter fallbacks** can invalidate dollar comparisons: secondary summaries of Reischl and Feurer (2026, Pitfall 3\) report 128.1M input tokens arriving without cache splits on a compatibility endpoint (\$266.87 logged vs \$144.33 billed) and a model-name mismatch causing a **6.90× undercount** **\[reported\]**  
33  
. Gateways must raise hard errors on missing cache fields or unknown model IDs and reconcile logged spend against the provider credit ledger after every pilot (targeting 0.99–1.01, matching Reischl and Feurer's reported 1.00023 audit ratio) **\[reported/inference\]**  
33  
.

#### **Execution Order, Cache Leakage, and Overfitting Across Runs**

Running all English conversations before all IOTA-1 conversations confounds protocol effects with temporal drift, shared backend caches, and rate-limit queuing. Secondary summaries of Reischl and Feurer (2026, Pitfalls 4 and 6\) report **1.75× to 3.82× cost swings across ten fixed run-order slots**, **5.3% drift between byte-identical collections**, and failure of a first-suite saving to replicate across four providers on a second suite **\[reported\]**  
33  
. Eliminate order and learning confounds by **block-randomizing arm order per fixture** ({ENG, JSON, IOTA} shuffled per fixture), separating Cold-Start runs (unique prefix nonce or explicit cache-off) from Warm-Fleet runs (dedicated prompt\_cache\_key per arm after one discarded warm-up call), enforcing store=False across runs, and locking a **20% held-out validation template set** untouched during IOTA-1 development **\[reported/inference\]**  
34  
.

### **2.4 Prior Practice in Multi-Agent Benchmarks and What They Get Wrong**

Published 2023–2026 benchmarks have steadily moved from single-agent accuracy leaderboards toward multi-agent coordination and cost accounting, yet every existing benchmark leaves at least one gap that would invalidate an IOTA-1 evaluation **\[measured/inference\]**:

| Benchmark / Study (Year) | Methodological Strengths | What It Gets Wrong for Compact-Protocol Evaluation |
| :---- | :---- | :---- |
| **AgentBench** (ICLR 2024), **WebArena** (2023), **GAIA** (2023), **SWE-bench** (2024) 80 | Deterministic end-state or unit-test grading across realistic tasks. | Single-agent focus; originally omitted token and dollar costs; lacked holdouts preventing benchmark shortcuts 79 . |
| **τ-bench / τ²-bench** (2024–2025) 81 | Deterministic **final database-state hashing**; introduced pass^k reliability (secondary summaries cite GPT-4o falling from 60.4% pass@1 to \<25% pass^8 on retail 85 ). | Single-agent vs simulated user (no wire-protocol swap); 38% of airline and 6% of retail tasks pass via a trivial "do-nothing" agent 86 . |
| **MetaGPT** (2023) & **TheAgentCompany** (2024) 88 | Structured document handoffs; checkpoint scoring; basic token × list-price tracking. | Cold list-price math without prompt caching; tiny SoftwareDev suite (7 tasks); no confidence intervals 88 . |
| **MultiAgentBench / MARBLE** (ACL 2025\) 91 | 100 test cases per task across graph topologies; milestone KPI tracking. | Fixed communication syntax; relies on **LLM-based milestone detectors** exposed to verbosity and register bias 93 . |
| **EcoLANG** (EMNLP 2025\) 96 | Induced compact language cutting tokens \>20%; commendably reports both response tokens and total prompt+completion tokens. | Open-ended social simulation graded by an LLM judge (GPT-4o); no deterministic literal exactness or cached billing 96 . |
| **ProtocolBench** (ICML 2026\) 17 | Isolates the protocol layer (A2A, ACP, ANP, Agora) holding prompts/models fixed; finds scenario-specific winners (A2A \+27.6% success on GAIA). | Logs wire **bytes** rather than provider-native cached tokens; uses LLM-judge quality (1–5); omits handshake/primer setup cost 91 . |
| **CooperBench** (COLM 2026\) & **MAST** (2025) 75 | Quantifies coordination collapse (2-agent teams fail up to 50.5% on Solo-solvable pairs; 20% of steps spent communicating) and 14 failure modes (41.8% spec, 36.9% misalignment, 21.3% verification). | Diagnostic frameworks rather than wire-syntax benchmarks; show that concise syntax cannot substitute for crisp role/termination specs 77 . |
| **MASBench** (Oct/Nov 2026\) 94 | Deterministic scoring under partial observability; Communication Efficiency \= score per 1,000 message tokens. | **Explicitly excludes local reasoning/thinking tokens and prompt/primer tokens**, hiding IOTA-1's largest cost lines 94 . |
| **Notation Matters** (June 2026\) 18 | Benchmarks TOON/TRON vs JSON inside multi-turn tool loops; separates input vs output compression; measures parse-cascade blowups (\+8% to \+11% net tokens). | Open-weight models with cl100k\_base rather than multi-vendor cached API billing; omits concise natural language baseline 18 . |
| **Routed Graph Handoff** (EMNLP 2026\) 19 | Direct structured vs natural-language comparison across 4 benchmarks (\+12.7 pp τ-retail; \+8.7 pp and −22% cost on BrowseComp); shows NL rescues 19.7% of graph failures. | Single-direction orchestrator-to-executor handoff via Bedrock constrained JSON rather than free-emitted peer-to-peer compact dialogue 19 . |
| **Six Pitfalls in Measuring Agent Cost** (Dec 2026\) 20 | Gateway-metered, invoice-reconciled, counterbalanced cross-provider methodology with Holm correction. | Single-agent coding focus rather than multi-agent dialogue exactness 20 . |

Synthesizing these studies with Kapoor et al. (*AI Agents That Matter*, 2024\) and Erol et al. (*Cost-of-Pass*, 2025\) highlights five mistakes the IOTA-1 protocol must avoid **\[measured/inference\]**  
79  
. First, never exclude primer or local thinking tokens (MASBench's omission). Second, never substitute cold token volume for cached, invoice-reconciled dollars (Reischl & Feurer Pitfall 1). Third, banish LLM-as-a-judge primary scoring, which suffers documented verbosity and formal-register biases **\[measured\]**  
94  
. Fourth, pair per-attempt cost with **Cost-of-Pass** (E\[Cost\] / PassRate) and pass^k reliability—while respecting the arXiv:2507.03834v1 caveat that Cost-of-Pass's geometric retry model holds across randomly sampled tasks rather than fixed hard instances, so raw cost and pass rate must always appear beside it **\[measured/reported\]**  
81  
. Fifth, test across task types rather than assuming universal format dominance, since both ProtocolBench and Routed Graph Handoff show structured formats win cleanly on dependency-heavy handoffs while natural language retains an edge on flexible negotiations **\[measured\]**  
17  
.

### **2.5 Measuring Exactness Fairly Across Structured and English Arms**

Evaluating whether names, numbers, timestamps, and URLs survive a conversation across IOTA-1, JSON, and English faces a symmetric grading hazard: exact string matching on raw wire messages penalizes English for benign phrasing (5:00 PM UTC vs 17:00Z, 812 ms vs 812ms), whereas an LLM judge introduces register bias and overlooks one-character mutations (retry=0 vs retry=1, dropped leading zeros, altered percent-encoding) **\[measured/inference\]**  
94  
.  
The format-fair solution is **End-to-End Deterministic Sink Grading with Parameterized Canary Literals and Two-Tier Canonicalization** **\[inference\]**. Drawing on τ-bench's end-state verification **\[reported\]**  
81  
and GSM-Symbolic / MemoReason's parametric entity generation **\[reported\]**  
108  
, every fixture programmatically seeds fresh, non-memorizable canary values visible *only* to the sending agent(s)—forcing every literal across the wire—and requires the receiving agent in **every arm** to submit its final result through the **identical typed sink tool** (e.g., submit\_ci\_report, commit\_data\_batch, book\_meeting, execute\_runbook). Because all arms commit into the same typed JSON sink, grading is 100% deterministic with zero LLM judges and zero syntactic advantage for IOTA-1 **\[inference\]**.  
Each fixture seeds 8–12 distinct literals spanning five high-risk classes, graded under strict IETF-anchored canonicalization rules **\[reported/inference\]**  
2  
:

| Literal Class | Seeded Canary Examples | Tier-1 Canonical Semantic Rule (Primary, Format-Fair) | Automatic Failure Triggers |
| :---- | :---- | :---- | :---- |
| **Identifiers & Names** | \#test\_token\_refresh\_v2, 9f4c2a8e, "00419", Søren Lindqvist | Unicode NFC normalization 2 ; exact case-sensitive match; string type preserved for leading-zero IDs. | Case folding (PR-1187→pr-1187), integer coercion ("00419"→419) 106 , diacritic stripping. |
| **Numbers & Quantities** | 812ms, 1024KiB, 23.45eur, 99.95%, \<500ms | Exact rational/Decimal equivalence after exact SI/currency conversion (812ms \== 0.812s passes). | Rounding (812ms→810ms), unit omission, SI/IEC confusion (1024KiB→1000KB), \< vs \<= swap. |
| **Timestamps & Ranges** | 2026-11-01T01:30:00-05:00, 14:00Z..15:30Z, \+05:30 | RFC 3339 instant equality in UTC nanoseconds 110 *plus* explicit offset match when wall-clock local time is specified. | Dropped timezone (17:00 bare), DST offset error, truncated minutes/seconds, flipped interval bounds. |
| **URLs & Endpoints** | https\://ci.internal.example:8443/Runs/9f4c?filter=fail%20only\&retry=0\#step-3 | RFC 3986 §6.2.2 normalization 110 : lowercase scheme/host, strip default port, uppercase %XX; exact case-sensitive path, query multiset, and fragment. | Dropped query parameter, altered port, unescaped space or corrupted %20, stripped \#fragment. |
| **Preconditions** | deploy svc-b after check-a passes | Exact directed-edge set equality on prerequisite graph in the sink payload. | Reversed ordering, dropped dependency edge, conflated conditional branch. |

Two exactness tiers are logged on every sink payload **\[inference\]**: **Tier 1 (Canonical Semantic Exactness, Primary)** applies the format-fair rules above, while **Tier 2 (Verbatim Lexical Exactness, Diagnostic)** requires exact byte-for-byte Unicode NFC equality to measure harmless surface reformatting (812ms → 0.812s). From Tier 1, report **Zero-Corruption Rate (ZCR)**—a strict binary conversation outcome equal to 1 iff *every* seeded literal arrives intact (matching production automation risk)—and **Entity Survival Rate (ESR)** (preserved / seeded) by class **\[inference\]**. Finally, running deterministic AST extraction (IOTA-1/JSON) and typed regex extraction (English) over intermediate wire transcripts attributes every ZCR failure into four diagnostic buckets informed by provenance-graph handoff repair (BRIDGE **\[reported\]**  
113  
) and *Lost Between Agents* (arXiv:2612.21020, Dec 2026 **\[reported\]**  
114  
): *Sender Omission*, *Sender Mutation*, *Receiver Drop/Corruption*, or *Ambiguity Loss* (e.g., omitted unit or timezone).

### **2.6 Complete Evaluation Protocol, Decision Rule, and Reporting Template**

To eliminate the variance, caching, termination, and grading confounds identified above in one reproducible pipeline, every IOTA-1 release candidate moves through a blinded, gateway-metered multi-agent harness anchored by deterministic verification and an Intersection-Union ship gate **\[inference\]**.  
![][image7]

#### **Experimental Matrix: Arms, Tasks, Model Pairs, and Sample Sizes**

The protocol compares three mandatory arms (plus an optional fourth IOTA-BASE \= 1.0.0-alpha.2 regression arm): ENG-STRUCT (concise English carrying the exact same field checklist, literal preservation instructions, and termination rules as IOTA-1, \~250–350 tokens), JSON-MIN (minified JSON with identical task rules, \~400–550 tokens), and IOTA-CAND (revised IOTA-1 primer and grammar) **\[inference\]**. To remove cache-floor asymmetry across providers, run **Track B (Production Fleet, 5,000-token shared agent/tool base prompt prepended identically to every arm)** as the primary economic track, supplemented by **Track A (Standalone, 0 base prompt)** on a 25% slice to expose cold-start and cache-floor sensitivity **\[inference\]**  
1  
.  
Six stratified task archetypes (20 parameterized primary fixtures each \= 120 unique primary fixtures, plus 24 locked holdout templates untouched during iteration) span structured sweet spots and an explicit negative control **\[inference\]**:

| ID | Task Archetype | Primary Stress Target | Deterministic World-State & Sink Check |
| :---- | :---- | :---- | :---- |
| **T1** | CI / Build Triage | Test IDs, latency quantities vs thresholds, build URLs, action delegation. | Exact failing test list, root-cause metric, and action object in submit\_ci\_report. |
| **T2** | Multi-Record Data Handoff | 10–20 sparse records, leading-zero IDs, decimals, currencies (tabular compression vs JSON 106 ). | Exact schema-validated record table hash in commit\_data\_batch. |
| **T3** | Multi-Timezone Scheduling | RFC 3339 timestamps, DST boundaries, \+05:30 offsets, duration intervals (pilot bottleneck). | Mutually feasible UTC interval \+ preserved local offsets in book\_meeting. |
| **T4** | Dependency-Chain Orchestration | Typed depends\_on ordering, commit hashes, rollback bounds, runbook URLs (NL weakness 19 ). | Valid topological execution graph \+ exact parameter bindings in execute\_runbook. |
| **T5** | Partial-Observability Clarification | Split private constraints requiring peer ASK/INF exchanges (MASBench/CooperBench regime 94 ). | Constraint satisfaction against hidden joint database state. |
| **T6** | Nuanced Trade-Off Negotiation | Structured numeric/URL constraints plus one non-registry qualitative exception (negative control 19 ). | Exact constraint survival plus rule-based rubric check on exception handling. |

Four model pairs test provider diversity, caching mechanics, and cross-vendor interoperability, with reasoning effort explicitly pinned to medium and deprecated sampling parameters omitted **\[reported/inference\]**  
3  
:

| Pair | Agents | Standard Pricing (Dec 16, 2026\) | Cache Read / Floor | Effort Setting & Balance |
| :---- | :---- | :---- | :---- | :---- |
| **P1** | claude-opus-5-5 ↔ claude-opus-5-5 | \$4.00 / \$20.00 per MTok | 0.05× / 512 tok | effort="medium" (always-on adaptive thinking). |
| **P2** | gpt-6.2-sol ↔ gpt-6.2-sol | \$2.00 / \$10.00 per MTok | 0.05× / 1,024 tok | reasoning.effort="medium"; explicit prompt\_cache\_key. |
| **P3** | gemini-4-hydrogen ↔ gemini-4-hydrogen | \$1.50 / \$7.50 per MTok | 0.05× / 4,096 tok | thinking\_level="medium" (overrides high default); 2,050\-tok trailing window. |
| **P4** | claude-sonnet-5-5 ↔ gpt-6.2-sol | \$2.00 / \$10.00 each | 0.05× / 512 & 1,024 | Both medium; initiator/responder roles swapped 50/50 across fixtures. |

Execute on a two-tier cadence **\[measured/inference\]**  
1  
:

1. **Tier 1 (Development Screen):** 1 model pair (claude-sonnet-5-5 or gpt-6.2-sol), 6 tasks × n \= 15 paired fixtures/cell \= **90 conversations/arm** (270 runs across 3 arms; \~\$10–\$18 warm-cached **\[inference\]**) to screen syntax validity and token deltas cheaply.  
2. **Tier 2 (Confirmatory Release Gate):** All 4 model pairs × 6 tasks × n \= 20 paired fixtures/cell \= **480 paired conversations/arm** (1,440 runs across 3 arms; 1,920 if adding IOTA-BASE). Under standalone warm-cache assumptions (M \= 8 messages, 300 thinking tokens/turn), estimated API spend is **\$64.63** (\$24.53 P1, \$13.59 P2, \$12.92 P3, \$13.59 P4; \$86.18 for 4 arms; \$133.02 at 800 thinking tokens/turn) **\[measured\]**  
3. 1  
4. . Under Track B's 5,000-token base harness, warm cache reads add \<\$4 on P1/P2/P4 and modest extra trailing-recompute spend on P3 **\[inference\]**. Append a **3-rollout consistency slice** (k \= 3 independent repeats on 30 fixtures \= 90 extra runs/arm) to measure pass^3 **\[reported/inference\]**  
5. 81  
6. .

All runs enforce block-randomized arm ordering per fixture, 50/50 first-speaker counterbalancing, append-only per-agent conversation histories (store=False across conversations), static-prefix-first layout, one discarded cache warm-up call per arm on Warm-Fleet blocks (nonce prefix on Cold blocks), an unread-message commit guard (max\_turns \= 16), raw-adherence vs validator-retry separation (all retries billed), and post-run gateway-to-invoice reconciliation (ratio 0.99–1.01) **\[reported/inference\]**  
33  
.

#### **Primary Metrics, Statistical Tests, and Decision Rule**

Primary endpoints pair four complementary analyses: (1) **Visible Wire Tokens** (provider-native primary \+ o200k\_base reference) via paired hierarchical **Gamma GLMM (log link)** with random Arm-by-Task and Arm-by-Model-Pair slopes, corroborated by **stratified paired BCa bootstrap** (10,000 fixture-clustered resamples) on the ratio of arithmetic means, with paired delta-method log-ratio t-tests per cell **\[measured/inference\]**  
1  
; (2) **Billed USD per Attempt and Cost-of-Pass (**USD / pass@1**)** via the same paired Gamma GLMM / BCa bootstrap on invoice-reconciled warm-fleet USD (cold-start USD reported separately), decomposed across uncached input, cache write, cache read, visible output, and hidden thinking dollars **\[reported/inference\]**  
20  
; (3) **Deterministic Task Success (**pass@1 **and** pass^3**)** via the **stratified paired multinomial restricted-MLE score CI** (with unpaired Newcombe–Wilson sensitivity check) for non-inferiority p\_IOTA − p\_ENG \> −0.05 (one-sided α \= 0.05), plus exact McNemar / Boschloo tests with Holm–Bonferroni correction for per-cell diagnostics **\[measured/reported\]**  
1  
; and (4) **Tier-1 Canonical Exactness (ZCR, class ESR, Tier-2 verbatim, syntax validity)** via the same paired non-inferiority score CI at ΔZCR \> −0.02 **\[inference\]**.  
Under Berger's (1982) Intersection-Union Test **\[reported\]**  
21  
, IOTA-CAND **PASSES** Tier 2 (480 pairs/arm, Track B warm-fleet primary) **if and only if all four co-primary gates pass simultaneously**:

| Gate | Co-Primary Endpoint | Required Pass Criterion (All Four Mandatory) | Hard Guardrail (Breach \= Fail / Scope) |
| :---- | :---- | :---- | :---- |
| **G1** | Native visible wire tokens vs ENG-STRUCT | Arithmetic-mean ratio ≤ 0.85 (≥15% reduction) AND two-sided 95% random-effects CI upper bound \< 1.00. | No model pair exceeds 1.05× English; pooled ratio ≤ 0.65× JSON-MIN. |
| **G2** | Warm-fleet Billed Cost-of-Pass vs ENG-STRUCT & JSON-MIN | Two-sided 95% CI upper bound of USD/solved-task ratio \< 1.00 vs ENG-STRUCT AND point estimate ≤ 0.70× JSON-MIN. | Hidden thinking tokens ≤ \+10% vs English on every pair; invoice ratio 0.99–1.01. |
| **G3** | Deterministic Task Success (pass@1) vs ENG-STRUCT | One-sided 95% stratified paired score lower bound \> −5.0 pp (p\_IOTA − p\_ENG \> −0.05). | No model pair shows Holm-adjusted drop \> 7.5 pp; pass^3 drop ≤ 5.0 pp. |
| **G4** | Tier-1 Canonical Exactness (ZCR) & Syntax Validity | One-sided 95% paired score lower bound for ΔZCR \> −2.0 pp AND point estimate ≥ ZCR\_ENG. | Pre-retry syntax validity ≥ 98.0% on every model pair. |

Decision routing follows three crisp verdicts **\[inference\]**: **SHIP BROAD** when G1–G4 pass overall and across at least 5 of 6 tasks; **SHIP SCOPED (ROUTED)** when G1 or G3 fails solely on T6 (open-ended negotiation) or T3 while G1–G4 pass cleanly on T1, T2, T4, and T5—supporting adaptive task routing per Banerjee and Chadha (2026) **\[measured\]**  
19  
; and **REJECT / ITERATE** otherwise.

#### **Standardized Reporting Template**

Publish one immutable Markdown report plus raw JSONL traces per run using this schema:

# **IOTA-1 Evaluation Report — \[Spec Version\] vs \[Baselines\]**

## **Run Manifest & Billing Audit**

* Run Date (UTC): YYYY-MM-DD \| Tier: \[1-Screen / 2-Confirm\] \| Track: \[A-Standalone / B-5kBase\]  
* Model Pairs & Pinned IDs: \[P1..P4 exact model strings, API versions, effort/thinking\_level\]  
* Pricing Vintage: YYYY-MM-DD \| Gateway Logged USD: \$XX.XX \| Provider Ledger USD: \$XX.XX \| Ratio: 1.00XX  
* Fixtures: \[N primary \+ N holdout\] \| Randomization Seed: \[int\] \| Validator Mode: \[Raw / Retry\]

## **Co-Primary Intersection-Union Gate Scorecard (vs ENG-STRUCT)**

| Gate | Metric | ENG-STRUCT | JSON-MIN | IOTA-CAND | Effect (95% CI) | Verdict |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| G1 | Native Wire Tokens (mean ± SD) | ... | ... | ... | ratio \[L, U\] | PASS/FAIL |
| G2 | Warm Cost-of-Pass (\$/1k solved) | ... | ... | ... | ratio \[L, U\] | PASS/FAIL |
| G3 | Task Success pass@1 (pass^3) | ...% (...%) | ...% (...%) | ...% (...%) | Δpp \[1s-95% LB\] | PASS/FAIL |
| G4 | Tier-1 Exactness ZCR (Validity) | ...% (N/A) | ...% (...%) | ...% (...%) | Δpp \[1s-95% LB\] | PASS/FAIL |

## **Token & Cost Decomposition (Per 1,000 Conversations, Warm vs Cold)**

| Arm | Uncached In | Cache Write | Cache Read | Visible Out | Hidden Think | Cold \$/1k | Warm \$/1k | P95 Latency (s) |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |

## **Stratified Task × Model-Pair Breakdown (Holm-Adjusted)**

| Task | Model Pair | n | Wire Ratio (95% CI) | Warm \$ Ratio | ΔSuccess (pp) | Tier-1 ZCR | ESR (ID/Num/Time/URL) | Valid % |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |

## **Failure & Corruption Attribution**

* Task failures by MAST category (Spec / Misalignment / Verification / Turn Cap)  
* ZCR corruptions by bucket (Sender Omission / Sender Mutation / Receiver Drop / Ambiguity)

## **3\. Evidence Table**

| Claim | Key Number(s) | Source | Status |
| :---- | :---- | :---- | :---- |
| Pilot IOTA-1 used more o200k\_base message tokens than English on all 3 tasks | CI triage \+7.5% (228.8 vs 212.8, p \= 0.139); Data handoff \+116.2% (272 vs 125.8, p \= 0.0002); Scheduling \+51.2% (214.4 vs 141.8, p \= 0.0137) | Project brief (2026-12-16) & Welch recalculation 1 | **reported** (means/SDs); **measured** (Welch p) |
| Two English early stops drove nearly all raw variance in Data handoff | 91.7% of total SS (5,548.8 / 6,052.8); completed English SD bounded ≤15.88 (CV ≤ 10.4%) vs raw 38.9 (CV \= 30.9%) | Exact variance decomposition of brief data 1 | **measured** |
| Pilot IOTA-1 syntax invalidity and overhead drivers | 19/84 (22.6%) invalid lines; headers \+ ɩ1 \= 30%–36% tokens; ISO dates \= 11 tok each (53% of Scheduling) | Project brief & line-count check 1 | **reported** / **measured** |
| Per-task n/arm for 80% power to detect 15% token reduction (2-sided α \= 0.05) | CI triage 5; Data handoff fixed 8 (log) / 19 (raw); Scheduling 27 (log) / 34 (raw); Browne 80% UCL (df \= 8, 1.742× var) raises Scheduling to 45–58 | Exact noncentral-t & Browne (1995) UCL 1 | **measured** |
| Naive log-transformed t-test misfires under unequal CVs for arithmetic-mean nulls | At CV\_E \= 28.8% vs CV\_I \= 6.4%, 3.9% Jensen gap gives log-t 11.4% Type I (64.6% power); delta-method arithmetic ratio holds 5.9% Type I (86.3% power); BCa 90.8% power (6.6% Type I) | 3,000-trial unpaired Monte Carlo (n \= 32/arm; BCa 500 sims) 1 | **measured** |
| Small-sample binary tests lack power; non-inferiority governs total N | At n \= 20/arm, −20 pp drop (95%→75%) has 29.9% Fisher / 37.6% Boschloo power; −5.0 pp NI (p₀ \= 95%, 1-sided α \= 0.05) needs 262/arm unpaired FM or 201 paired score (ρ \= 0.3) | Exact binomial enumeration, FM & paired score calculations 1 | **measured** |
| Tier 2 confirmatory matrix (6×4×20 \= 480 pairs/arm) clears all primary gates | \>95% binary NI power (91.1% exact NW at n \= 360); 86.6% random-effects token power (τ\_t \= 8%, τ\_m \= 5%); 99.9% Scheduling task power; \$64.63 standalone warm API cost (3 arms) | Mixed-effects power & Dec 2026 billing model 1 | **measured** |
| Anthropic Dec 2026 pricing, caching, thinking & sampling specs | Opus 5.5 \$4/\$20, Sonnet 5.5 \$2/\$10, 0.05× read, 1.25× 5m / 2.0× 1h write, 512\-tok floor; thinking always on (\$20/MTok); temperature returns HTTP 400 | Anthropic official docs (verified 2026-12-16) 3 | **reported** (primary vendor spec) |
| OpenAI Dec 2026 pricing, caching & reasoning specs | GPT-6.3 Astra \$8/\$40, GPT-6.2 Sol \$2/\$10, 0.05× read, 1.25× 30m / 2.5× 12h write, 1,024\-tok floor; implicit caching ON by default; omit temperature when effort \!= none | OpenAI official docs (verified 2026-12-16) 35 | **reported** (primary vendor spec) |
| Google Gemini 4 Dec 2026 caching rules & Jan 2027 schedule | Carbon \$4/\$20, Neon \$3/\$15, Hydrogen \$1.50/\$7.50, 0.05× read, implicit only, 4,096\-tok floor, 2,050\-tok trailing recompute; 1.25× write starts Jan 12, 2027 | Google AI Studio docs (verified 2026-12-16) 36 | **reported** (primary vendor spec) |
| Warm-cache break-even for 1,700-token vs 700-token primer (5k base harness) | 1,700\-tok primer requires 23.0% (M \= 5) / 21.3% (M \= 10) wire drop on Opus 5.5 / GPT-6.2 Sol; 700\-tok primer needs 8.0% / 7.4%; \+50 extra thinking tok/turn flips −13.9% to \+0.8% | Turn-by-turn Dec 2026 billing simulation 1 | **measured** |
| Cross-provider tokenizers diverge sharply | Claude 4.7+ emits \~30% more tokens than 4.5/4.6; TensorZero measured claude-opus-4-7 at 1.57× (text) to 2.65× (tools) vs gpt-5.4; Firecrawl measured Claude 1.17×–1.21× and Gemini 1.19×–1.25× GPT | Anthropic docs, TensorZero & Firecrawl vendor benchmarks 25 | **reported** (Anthropic); **measured** (vendor benchmarks) |
| Cold pricing, cache config, and fixed run order distort agent costs | Cold pricing flipped cost sign on 3/6 models (gpt-6-luna, DeepSeek, Sonnet 5.5); secondary summaries report 3.4× cache-tag swing, 1.75×–3.82× order swing, 5.3% identical-run drift | Reischl & Feurer (arXiv:2612.15434v1, Dec 2026 preprint) & summaries 20 | **measured** (Table 3 flips); **reported** (secondary summaries) |
| Multi-turn parse cascades erase compact-format token savings | TRON saved up to 27% (\+3 to −14 pp acc); TOON up to 18% (−1 to −9 pp), but multi-turn parse cascades pushed Qwen3-32B to \+8% to \+11% net tokens | Kutschka & Geiger (arXiv:2605.29676v2, June 2026\) 18 | **measured** |
| Structured handoffs win selectively on dependency chains and need guidance | Typed graphs compressed 2–3×, lifted τ-retail \+12.7 pp and BrowseComp \+8.7 pp (−22% cost), yielded 0 gain without executor prompt; NL rescued 19.7% of graph failures | Banerjee & Chadha (arXiv:2608.25277, EMNLP 2026\) 19 | **measured** |
| Greedy T \= 0 lacks determinism; commit guards curb peer failure | Batch non-invariance causes T \= 0 drift (secondary reports cite 80 unique outputs in 1,000 calls & ≤15% accuracy swing); 20% of CooperBench steps are comms; commit guard recovered 62.3%–73.1% of failed episodes | He (2025), Atil (2025), CooperBench (2026), arXiv:2610.00583 summary 66 | **measured** (CooperBench); **reported** (secondary figures) |
| Stripping headers/ɩ1, compacting timestamps, and batching flips IOTA-1 below English | Projected wire counts: CI triage \~134 (−37%), Data handoff \~130 (−15% vs completed Eng 153), Scheduling \~95 (−33%) | Sequential decomposition of pilot diagnostics 1 | **inference** |

## **4\. Recommendations for IOTA-1**

Ranked by combined expected effect on **tokens/billed cost**, **task success**, and **exactness**, each recommendation ties directly to the evidence above and defines a concrete verification gate.

### **Rank 1: Drop Per-Line Optional Headers (**\| id= re= v= reg=**) and Omit** ɩ1 **After Session Open (Move Framing to Transport Metadata)**

**Evidence:** Optional headers and the ɩ1 marker consumed **30%–36% of all IOTA-1 tokens** in the December 16 pilot **\[reported\]**  
1  
. Because ɩ1 encodes U+0269 as two non-ASCII UTF-8 bytes (0xc9 0xa9 \+ 0x31) **\[measured\]**  
1  
, repeating it wastes BPE tokens on every line, whereas message IDs, reply pointers (re=), and schema versions belong in deterministic transport envelopes rather than LLM output tokens **\[inference\]**.  
**Expected effect:** Cuts wire tokens by **−30% to −36%** immediately—bringing CI triage from 228.8 to \~153 tokens (**−28% below English** 212.8), Data handoff from 272.0 to \~182 (\+19% vs completed English 153.0), and Scheduling from 214.4 to \~150 **\[inference\]**  
1  
. Neutral to slightly positive on task success and exactness, with lower output latency.  
**How to test:** Tier 1 paired ablation (n \= 15/cell, 6 tasks, claude-sonnet-5-5 or claude-opus-5-5) comparing 1.0.0-alpha.2 against no-headers/no-per-line-marker, confirming ≥28% native token drop with ΔTask Success ≥ −2 pp and intact message threading in transport logs.

### **Rank 2: Introduce Session-Anchored Relative Timestamps With Deterministic RFC 3339 Expansion**

**Evidence:** Full ISO date-times cost **11 tokens each** and generated **53% of all IOTA-1 tokens** (\~113.6 tokens, roughly 10.3 timestamps per conversation) in Scheduling **\[reported/measured\]**  
1  
, whereas concise English states the date once and uses 2–3\-token times thereafter **\[inference\]**.  
**Expected effect:** Declaring a session anchor once (e.g., @2026-12-16Z) and permitting compact offsets (14:00..15:30, \+1d/09:00) that deterministically expand to full RFC 3339 instants in the lossless JSON form saves **50%–64% of timestamp tokens** (\~57–72 tokens in Scheduling), shifting Scheduling from \+51% over English to **−27% to −45% below English** while maintaining 100% Tier-1 RFC 3339 exactness **\[inference\]**  
1  
.  
**How to test:** Targeted stress test on T3 (Scheduling) and T4 (Incident Orchestration) across DST transitions and non-integer offsets (\+05:30), n \= 20/cell across P1–P4; gate on Tier-1 RFC 3339 ZCR ≥ 99.0% and exact deterministic JSON round-trip equality.

### **Rank 3: Fix the Erroneous Primer Rule, Mandate Multi-Statement Batching, Ban Single-Use** DEF**, and Compress the Primer to 600–750 Tokens**

**Evidence:** One wrong primer rule drove **19/84 (22.6%) invalid IOTA-1 lines** **\[reported/measured\]**  
1  
; single-ask messaging inflated turns 1.3×–2.2× (6.4 vs 4.0 in CI triage; 7.0 vs 3.2 in Data handoff) **\[reported\]**; Kutschka and Geiger (2026) measured that 2–3 parse retries wipe out compact-format gains **\[measured\]**  
18  
; and our billing model shows a 1,700-token primer demands **21.3%–23.0% wire savings** to break even warm (losing \+16%–20% cold), whereas a **700-token primer** clears Anthropic's 512-token floor while cutting warm break-even to **7.4%–8.0%** **\[measured\]**  
1  
.  
**Expected effect:** Cuts invalid lines from 22.6% to \<2%, reduces turns 30%–45% (cutting both visible output by 15%–20% and quadratic history reads), slashes cold primer spend by **\~59%**, and reduces hidden thinking tokens spent verifying syntax rules **\[inference\]**  
1  
. Combined with Ranks 1–2, projected wire totals beat English across all three pilot tasks: CI triage \~134 (**−37%**), Data handoff \~130 (**−15%** vs completed English 153), Scheduling \~95 (**−33%**) **\[inference\]**  
1  
.  
**How to test:** 2×2 factorial Tier 1 screen (Primer: \~1,700 vs \~700 tokens × Batching/no-single-DEF rule: off vs on), tracking pre-retry validity, messages/conversation, hidden thinking tokens, and Cold/Warm USD. Audit OpenAI Track A separately because 700 tokens sits below OpenAI's 1,024-token standalone cache floor.

### **Rank 4: Rebuild the Evaluation Harness With Gateway-Metered Billing, Shared Commit Guards, Native Tokenizers, and Paired Multi-Fixture Blocks**

**Evidence:** Unguarded termination generated 91.7% of Data handoff's English variance **\[measured\]**  
1  
; o200k\_base misstates Claude 5.5 and Gemini 4 counts by 1.17×–2.65× **\[measured/reported\]**  
25  
; cold pricing flipped cost signs on 3/6 models **\[measured\]**  
20  
; and n \= 5 had \<18% power on noisy tasks **\[measured\]**  
1  
.  
**Expected effect:** Cuts Data handoff's required per-arm runs by **\~70%** (n \= 8–19 vs 33–54), removes silent cost-meter failures, and enables a fully powered 4-model-pair Tier 2 release gate for **\~\$65** standalone warm-cached **\[measured\]**  
1  
.  
**How to test:** Run an **A/A calibration audit** (ENG-STRUCT vs identical ENG-STRUCT, n \= 20/cell across P1–P4), verifying null effect (\|Δ\| \< 3%), zero early-stop artifacts, empirical baseline noise floor, and gateway-to-invoice ratio within 0.99–1.01 **\[reported/inference\]**  
33  
.

### **Rank 5: Add a Header-Once Tabular Row Form for Multi-Record Payloads and Deploy IOTA-1 via Selective Task Routing**

**Evidence:** Recent format studies (JTON arXiv:2604.05865, ONTO arXiv:2604.17512, XRON, summarized in ldflabs.org) report **40%–60% token savings** over JSON from header-once tabular schemas on uniform record arrays, while compact notations lose on irregular prose **\[reported\]**  
106  
. Banerjee and Chadha (EMNLP 2026\) demonstrated that selective routing between structured handoffs and natural language achieves Pareto gains (\+8.7 pp accuracy and −22% cost on BrowseComp) because NL rescues **19.7%** of structured failures **\[measured\]**  
19  
.  
**Expected effect:** Delivers **−30% to −55%** wire savings vs JSON and **−20% to −40%** vs English on multi-record Data handoff (T2) and Dependency Orchestration (T4), plus \+2 to \+8 pp Tier-1 ZCR exactness gains on dense tables, while avoiding negative ROI on open-ended negotiations (T6) **\[inference\]**.  
**How to test:** Full Tier 2 matrix across T1–T6, inspecting Task × Arm interactions in the Gamma GLMM and benchmarking a lightweight task router against "IOTA-1 everywhere."

## **5\. What Would Change These Recommendations**

Six empirical outcomes or platform changes would materially alter the protocol or roadmap:

1. **Hidden thinking-token overhead exceeds \+50 tokens/turn under IOTA-1.** Because \+50 hidden thinking tokens/turn on Opus 5.5 cancels a −15% wire saving (−13.9% flips to \+0.8%) **\[measured\]**  
2. 1  
3. , persistent reasoning inflation would rule out pure grammar tweaks for dollar savings—forcing a pivot toward training-distribution primitives (compact key-value/Markdown **\[reported\]**  
4. 106  
5. ), targeted LoRA/SFT post-training, or effort="low" routing where reasoning spend shrinks.  
6. **Primer compression to \~700 tokens drops pre-retry syntax validity below 95% or triggers extra clarification turns.** If models need 1,100–1,400 tokens of few-shot demonstrations to stay ≥98% syntactically valid (especially faster tiers like gemini-4-hydrogen or claude-haiku-5-5), keep the richer primer—which also clears OpenAI's 1,024-token standalone floor—and scope IOTA-1 exclusively to **warm high-frequency fleets** (≥10 conversations per cache TTL) **\[inference\]**  
7. 1  
8. .  
9. **Fixture-pairing correlation falls below** ρ \< 0.1 **or cross-task heterogeneity exceeds** τ\_task \> 12%**.** Weak pairing removes the paired NI sample-size discount (requiring ≥262 runs/arm for −5 pp), while high τ\_task caps random-effects power regardless of n per task; the Tier 2 matrix would need to expand from T \= 6 to T \= 10–12 **task archetypes** rather than adding fixtures per task **\[measured/inference\]**  
10. 1  
11. .  
12. **Baseline task success on harder tasks (T4–T6) drops to 75%–85%.** At p₀ \= 80%, binomial variance p(1 − p) is 3.4× larger than at p₀ \= 95%, pushing −5 pp non-inferiority above 600 pairs/arm **\[inference\]**. Either widen the binary margin to −7.5 pp (\~157–209 runs/arm at p₀ \= 90% **\[measured\]**  
13. 1  
14. ) or pair binary completion with deterministic continuous milestone scores (per AgentBoard/MAC-Bench **\[reported\]**  
15. 119  
16. ).  
17. **Scheduled and subsequent 2027 provider caching changes.** Gemini 3.6/3.8 Flash prices double on **January 1, 2027**, and **Gemini 4 introduces a** 1.25× **cache-write surcharge on January 12, 2027** (with a 5-minute minimum TTL) **\[reported\]**  
18. 36  
19. . If Google lowers its 4,096-token floor or removes the 2,050-token trailing recomputation window, standalone Gemini 4 economics improve sharply; conversely, if Anthropic or OpenAI raise cache-read multipliers from 0.05× toward 0.25×, primer length becomes far more costly and Rank 3 supersedes Rank 1 **\[inference\]**.  
20. **Native non-JSON context-free grammar (CFG) constrained decoding on reasoning models.** Today's constrained structured outputs target JSON Schema **\[reported\]**  
21. 56  
22. ; if major APIs expose general CFG decoding alongside adaptive thinking, IOTA-1 syntax invalidity drops to 0%, eliminating parse-retry cascades and trimming the primer to semantic code glosses only **\[inference\]**.

## **6\. Sources**

All URLs verified and accessed **2026-12-16**. Pre-2023 statistical methods and IETF RFCs remain current normative standards; API pricing and caching entries reflect December 16, 2026 schedules and may change rapidly.

* **Anthropic — Claude Opus 5.5 Overview & Pricing:** https\://platform.claude.com/docs/en/models/opus-5-5/overview (Accessed 2026-12-16)  
* 3  
* **Anthropic — Claude Sonnet 5.5 Overview:** https\://platform.claude.com/docs/en/models/sonnet-5-5/overview (Accessed 2026-12-16)  
* 39  
* **Anthropic — Claude Haiku 5.5 Overview:** https\://platform.claude.com/docs/en/models/haiku-5-5/overview (Accessed 2026-12-16)  
* 28  
* **Anthropic — API Pricing:** https\://platform.claude.com/docs/en/about-claude/pricing (Accessed 2026-12-16)  
* 122  
* **Anthropic — Prompt Caching Documentation & Cookbook:** https\://platform.claude.com/docs/en/build-with-claude/prompt-caching and https\://platform.claude.com/cookbook/misc-prompt-caching (Accessed 2026-12-16)  
* 37  
* **Anthropic — Adaptive Thinking & Billing:** https\://platform.claude.com/docs/en/build-with-claude/thinking (Accessed 2026-12-16)  
* 55  
* **Anthropic — Opus 5.5 Migration Guide, Deprecations & Working With Messages:** https\://platform.claude.com/docs/en/models/opus-5-5/migration-guide, https\://platform.claude.com/docs/en/about-claude/model-deprecations, and https\://platform.claude.com/docs/en/build-with-claude/working-with-messages (Accessed 2026-12-16)  
* 56  
* **Anthropic — Token Counting (**POST /v1/messages/count\_tokens**) & Glossary:** https\://platform.claude.com/docs/en/build-with-claude/token-counting and https\://platform.claude.com/docs/en/about-claude/glossary (Accessed 2026-12-16)  
* 26  
* **OpenAI — API Pricing:** https\://developers.openai.com/api/docs/pricing (Accessed 2026-12-16)  
* 35  
* **OpenAI — Prompt Caching Guide, Diagnostics & Cookbook:** https\://developers.openai.com/api/docs/guides/prompt-caching, https\://developers.openai.com/api/docs/guides/prompt-caching/diagnostics, and https\://developers.openai.com/cookbook/examples/prompt\_caching\_201 (Accessed 2026-12-16)  
* 41  
* **OpenAI — Model Reference (**gpt-6.3-astra**,** gpt-6.2-sol**,** gpt-6.1-terra**,** gpt-6-luna**):** https\://developers.openai.com/api/docs/models, https\://developers.openai.com/api/docs/models/gpt-6.3-astra, https\://developers.openai.com/api/docs/models/gpt-6.2-sol, https\://developers.openai.com/api/docs/models/gpt-6.1-terra, https\://developers.openai.com/api/docs/models/gpt-6-luna (Accessed 2026-12-16)  
* 43  
* **OpenAI — Token Counting (**POST /v1/responses/input\_tokens**) & Deployment Checklist:** https\://developers.openai.com/api/reference/resources/responses/subresources/input\_tokens/methods/count/ and https\://developers.openai.com/api/docs/guides/deployment-checklist (Accessed 2026-12-16)  
* 32  
* **OpenAI —** tiktoken **(**o200k\_base**):** https\://github.com/openai/tiktoken (Accessed 2026-12-16)  
* 4  
* **Google AI Studio — Gemini Context Caching & Jan 2027 Schedule:** https\://aistudio.google.com/docs/caching (Accessed 2026-12-16)  
* 36  
* **Google AI Studio — Gemini API Pricing & Latest Models:** https\://aistudio.google.com/docs/pricing and https\://aistudio.google.com/docs/latest-model (Accessed 2026-12-16)  
* 49  
* **Google AI Studio — Gemini 4 & 3.6/3.8 Release Guides:** https\://aistudio.google.com/docs/whats-new-gemini-4-carbon, https\://aistudio.google.com/docs/whats-new-gemini-4-neon, https\://aistudio.google.com/docs/whats-new-gemini-4-hydrogen, https\://aistudio.google.com/docs/whats-new-gemini-3.8, https\://aistudio.google.com/docs/whats-new-gemini-3.6 (Accessed 2026-12-16)  
* 50  
* **Google AI Studio — Prompting Strategies & Token Counting:** https\://aistudio.google.com/docs/prompting-strategies and https\://aistudio.google.com/docs/tokens (Accessed 2026-12-16)  
* 31  
* **Google Cloud Engineering — Gemini 4 Prefix Caching Experiment:** https\://medium.com/google-cloud/a-practical-guide-to-prompt-caching-in-gemini-4-6c9137118052 (Accessed 2026-12-16)  
* 73  
* **JustAnIota / ɩ.com Public Workbench:** https\://xn--8na.com/ (Accessed 2026-12-16)  
* 2  
* **Miller, E. (2024).** *Adding Error Bars to Evals: A Statistical Approach to Language Model Evaluations.* Anthropic, arXiv:2411.00640. https\://arxiv.org/abs/2411.00640 (Accessed 2026-12-16)  
* 8  
* **Bowyer, S., Aitchison, L., & Ivanova, D. R. (2025).** *Position: Don't Use the CLT in LLM Evals With Fewer Than a Few Hundred Datapoints.* ICML 2025, arXiv:2503.01747. https\://arxiv.org/abs/2503.01747 (Accessed 2026-12-16)  
* 10  
* **Reischl, M., & Feurer, A. (Dec 2026).** *Six Pitfalls in Measuring the Cost of Coding Agents: Evidence from a Cross-provider Study of Code Mode.* arXiv:2612.15434v1. https\://arxiv.org/html/2612.15434v1 (with secondary summaries at https\://arcanada.ai/en/blog/six-pitfalls-measuring-coding-agent-cost-2026-12-16 and https\://i10x.ai/news/coding-agent-cost-code-mode-prompt-caching-six-pitfalls-study; Accessed 2026-12-16)  
* 20  
* **Kutschka, L., & Geiger, B. C. (June 2026).** *Notation Matters: A Benchmark Study of Token-Optimized Formats in Agentic AI Systems.* arXiv:2605.29676v2. https\://arxiv.org/abs/2605.29676 (Accessed 2026-12-16)  
* 18  
* **Banerjee, P., & Chadha, A. (EMNLP 2026).** *Routed Graph Handoff: Adaptive Format Selection for Multi-Agent LLM Delegation.* arXiv:2608.25277. https\://arxiv.org/abs/2608.25277 (Accessed 2026-12-16)  
* 19  
* **Chu, Q., et al. (Oct/Nov 2026).** *MASBench: Benchmarking LLM-based Multi-Agent Collaboration under Partial Observability.* arXiv:2610.04672v2. https\://arxiv.org/abs/2610.04672 (Accessed 2026-12-16)  
* 94  
* **Du, H., et al. (ICML 2026).** *ProtocolBench: Which LLM MultiAgent Protocol to Choose?* arXiv:2510.17149v3. https\://arxiv.org/abs/2510.17149 (Accessed 2026-12-16)  
* 17  
* **Agent Handshake Overhead Study (2026):** https\://arxiv.org/html/2610.30151v1 (Accessed 2026-12-16)  
* 98  
* **Zhu, K., et al. (ACL 2025).** *MultiAgentBench: Evaluating the Collaboration and Competition of LLM Agents.* arXiv:2503.01935. https\://arxiv.org/abs/2503.01935 (Accessed 2026-12-16)  
* 92  
* **Cemri, M., et al. (2025).** *Why Do Multi-Agent LLM Systems Fail? (MAST).* UC Berkeley, arXiv:2503.13657. https\://arxiv.org/abs/2503.13657 (Accessed 2026-12-16)  
* 75  
* **CooperBench (COLM 2026).** *CooperBench: Why Coding Agents Cannot Be Your Teammates Yet.* arXiv:2601.13295. https\://arxiv.org/html/2601.13295v1 and https\://proceedings.colm.cc/paper\_files/paper/2026/file/12a986b35a1d331e84caec382b58e329-Paper-Conference.pdf (Accessed 2026-12-16)  
* 100  
* **Kapoor, S., et al. (2024).** *AI Agents That Matter.* arXiv:2407.01502. https\://arxiv.org/html/2407.01502v1 (Accessed 2026-12-16)  
* 79  
* **Erol, M. H., et al. (2025).** *Cost-of-Pass: An Economic Framework for Evaluating Language Models.* arXiv:2504.13359 (https\://arxiv.org/html/2504.13359v2) & critique (https\://arxiv.org/html/2507.03834v1; Accessed 2026-12-16)  
* 104  
* **Mou, X., et al. (EMNLP 2025).** *EcoLANG: Efficient and Effective Agent Communication Language Induction for Social Simulation.* arXiv:2505.06904. https\://arxiv.org/html/2505.06904v1 (Accessed 2026-12-16)  
* 96  
* **Hong, S., et al. (2023/2024).** *MetaGPT: Meta Programming for a Multi-Agent Collaborative Framework.* arXiv:2308.00352. https\://arxiv.org/html/2308.00352v7 (Accessed 2026-12-16)  
* 90  
* **τ²-bench & Do-Nothing Baseline Audit:** https\://arxiv.org/pdf/2506.07982 and https\://arxiv.org/html/2612.05127 (Accessed 2026-12-16)  
* 84  
* **He, H., & Thinking Machines Lab (Sep 2025).** *Defeating Nondeterminism in LLM Inference.* https\://thinkingmachines.ai/blog/defeating-nondeterminism-in-llm-inference/ (Accessed 2026-12-16)  
* 66  
* **Atil, B., et al. (2024/2025).** *Non-Determinism of "Deterministic" LLM Settings.* arXiv:2408.04667v5. https\://arxiv.org/abs/2408.04667 (Accessed 2026-12-16)  
* 70  
* **Role-Tag & Turn-Order Bias Study (2025):** https\://arxiv.org/html/2508.15815v3 (Accessed 2026-12-16)  
* 76  
* **Ou, Z., et al. (Dec 2026).** *Lost Between Agents: How Do Task Instructions Drift Across LLM Agents?* arXiv:2612.21020. https\://arxiv.org/html/2612.21020v1 (Accessed 2026-12-16)  
* 114  
* **Peer-to-Peer Commit Guard Summary (Oct 2026):** https\://www\.alphaxiv.org/abs/2610.00583 (Accessed 2026-12-16)  
* 78  
* **TensorZero (2026) & Firecrawl (Aug 2026\) Tokenizer Benchmarks:** https\://www\.tensorzero.com/blog/stop-comparing-price-per-million-tokens-the-hidden-llm-api-costs/ and https\://www\.firecrawl.dev/blog/llm-tokenization-across-models (Accessed 2026-12-16)  
* 25  
* **Secondary Format Synthesis & Serialization Benchmarks:** https\://ldflabs.org/docs/research/ and https\://github.com/gordongeraghty/XRON (Accessed 2026-12-16)  
* 106  
* **Foundational Statistical & IETF Normalization Standards (pre-2023, still normative):** Whitehead et al. review of Browne (1995) UCL (https\://pmc.ncbi.nlm.nih.gov/articles/PMC4876429/  
* 6  
* ); Farrington–Manning (1990) & Newcombe (1998) NI CI comparison (https\://pmc.ncbi.nlm.nih.gov/articles/PMC8520289/  
* 16  
* ); Boschloo unconditional exact test reviews (https\://pmc.ncbi.nlm.nih.gov/articles/PMC8992732/ and https\://www\.ovid.com/journals/smmr/fulltext/10.1177/09622802251368697\~exact-power-and-sample-size-in-clinical-trials-with-two  
* 13  
* ); Intersection-Union Tests (https\://pmc.ncbi.nlm.nih.gov/articles/PMC6433479/ and https\://pmc.ncbi.nlm.nih.gov/articles/PMC7837867/  
* 23  
* ); IETF RFC 3339 & RFC 3986 normalization references (https\://www\.ietf.org/archive/id/draft-boone-prompt-uri-scheme-01.html  
* 110  
* ; all Accessed 2026-12-16).

## **Appendix: Power Calculations, Formulas, and Reproducible Code**

### **A.1 Analytical Formulas**

**1\. Exact Noncentral-t Welch–Satterthwaite Power (Equal n per Arm):**  
For absolute difference ![][image8] with arm standard deviations ![][image9]:  
![][image10]  
![][image11]  
For a multiplicative 15% reduction (![][image12], ![][image13]), substitute log-scale spread ![][image14]; for fixture-paired designs with correlation ![][image15], substitute ![][image16] and ![][image17] **\[measured\]**  
1  
.  
**2\. Browne (1995) Pilot Variance Upper Confidence Limit (UCL) Inflation:**  
To achieve nominal power in at least ![][image18] of main studies given pilot variance degrees of freedom ![][image19]:  
![][image20]  
For ![][image21] per arm (![][image22] pooled across two arms) and 80% coverage (![][image23]), ![][image24] (SD × 1.320) **\[measured\]**  
1  
.  
**3\. Paired Delta-Method Test for the Log-Ratio of Arithmetic Means (Jensen-Free):**  
Given sample means ![][image25], sample variances ![][image26], and sample covariance ![][image27] across ![][image28] paired fixtures, define ![][image29]:  
![][image30]  
This directly tests ![][image31] without the ![][image32] Jensen shift of OLS on ![][image33] **\[measured\]**  
1  
.  
**4\. Pooled Multi-Task, Multi-Model-Pair Random-Effects Variance:**  
Across ![][image34] tasks, ![][image35] model pairs, and ![][image28] paired fixtures per cell, with task-by-arm SD ![][image36] and model-by-arm SD ![][image37]:  
![][image38]  
**5\. Binary Non-Inferiority Sample Size (Unpaired Farrington–Manning & Paired Multinomial Score):**  
For ![][image39] versus ![][image40] at one-sided ![][image41] and power ![][image42]:  
![][image43]  
where ![][image44] maximizes the binomial likelihood subject to ![][image45] **\[measured\]**  
1  
. For fixture-paired binary outcomes with symmetric discordant rate ![][image46], the restricted-MLE paired score variance under ![][image47] is ![][image48] and ![][image49], giving ![][image50] **\[measured\]**  
1  
.

### **A.2 Reproducible Python Reference Code**

```py
import numpy as np
import scipy.stats as stats
from scipy.optimize import brentq

def exact_t_power(ncp, df, alpha=0.05, two_sided=True):
    if two_sided:
        tc = stats.t.ppf(1 - alpha / 2, df)
        return float(stats.nct.sf(tc, df, ncp) + stats.nct.cdf(-tc, df, ncp))
    tc = stats.t.ppf(1 - alpha, df)
    return float(stats.nct.sf(tc, df, ncp))

def n_welch_log_ratio(cv1, cv2, ratio=0.85, alpha=0.05, power=0.80,
                      two_sided=True, ucl_df=None, ucl_cov=0.80):
    infl = (ucl_df / stats.chi2.ppf(1 - ucl_cov, ucl_df)) if ucl_df else 1.0
    s1 = np.sqrt(np.log(1 + (cv1 * np.sqrt(infl)) ** 2))
    s2 = np.sqrt(np.log(1 + (cv2 * np.sqrt(infl)) ** 2))
    delta = abs(np.log(ratio))
    for n in range(2, 5000):
        se = np.sqrt((s1**2 + s2**2) / n)
        df = (n - 1) * (s1**2 + s2**2)**2 / (s1**4 + s2**4)
        if exact_t_power(delta / se, df, alpha, two_sided) >= power:
            return n
    return None

def n_paired_score_ni(p0, delta, rho=0.3, alpha=0.05, power=0.80):
    a = p0 * (1 - p0) * (1 - rho)
    c = 1 - 2 * a
    def score(p01):
        return a / (p01 + delta) + a / p01 - 2 * c / (1 - 2 * p01 - delta)
    p01_t = brentq(score, 1e-10, (1 - delta) / 2 - 1e-10)
    v0 = 2 * p01_t + delta - delta**2
    v1 = 2 * a
    za, zb = stats.norm.ppf(1 - alpha), stats.norm.ppf(power)
    return int(np.ceil(((za * np.sqrt(v0) + zb * np.sqrt(v1)) / delta) ** 2))

def pooled_matrix_power(T, P, n, s2_within=0.03841, tau_t=0.08, tau_m=0.05,
                        ratio=0.85, alpha=0.05):
    delta = abs(np.log(ratio))
    se_re = np.sqrt(tau_t**2 / T + tau_m**2 / P + s2_within / (T * P * n))
    return exact_t_power(delta / se_re, max(2, T - 1), alpha, two_sided=True)

if __name__ == "__main__":
    print("Scheduling log-ratio n/arm:", n_welch_log_ratio(40.9/141.8, 13.7/214.4))
    print("Scheduling Browne 80% UCL (df=8):", n_welch_log_ratio(40.9/141.8, 13.7/214.4, ucl_df=8))
    print("Paired NI (p0=0.95, -5pp, rho=0.3):", n_paired_score_ni(0.95, 0.05, rho=0.3))
    print("Tier 2 (6x4x20) Random-Effects Token Power:", round(pooled_matrix_power(6, 4, 20), 3))
```

### **A.3 Complete Reference Power Tables**

**Table A1 — Binary Non-Inferiority Sample Size per Arm (80% Power, One-Sided α \= 0.05 and α \= 0.025)** **\[measured\]**  
1

| Baseline Success (p₀) | NI Margin (Δ) | Unpaired FM (α \= 0.05) | Unpaired FM (α \= 0.025) | Paired Score (ρ \= 0.3, α \= 0.05) | Paired Score (ρ \= 0.5, α \= 0.05) | Paired Score (ρ \= 0.3, α \= 0.025) |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| 90% | −5.0 pp | 457 | 581 | 333 | 252 | 424 |
| 90% | −7.5 pp | 209 | 266 | 157 | 123 | 201 |
| 90% | −10.0 pp | 122 | 155 | 94 | 76 | 121 |
| 95% | −3.0 pp | 683 | 869 | — | — | — |
| 95% | −5.0 pp | 262 | 334 | 201 | 162 | 258 |
| 95% | −7.5 pp | 127 | 163 | 102 | 85 | 132 |
| 95% | −10.0 pp | 78 | 100 | 64 | 55 | 84 |
| 98% | −5.0 pp | 145 | 187 | 122 | 106 | 159 |
| 98% | −7.5 pp | 78 | 101 | 68 | 60 | 89 |
| 98% | −10.0 pp | 51 | 67 | 45 | 41 | 60 |

**Table A2 — Multi-Task × Model-Pair Candidate Matrix Trade-Offs (Fixed-Harness Pilot Spreads, −15% Token Target, −5.0 pp Binary NI at p₀ \= 95%, One-Sided α \= 0.05)** **\[measured\]**  
1

| Matrix (T × P × n) | Convs / Arm | Pooled FE Token Power | Pooled RE Token Power (τ\_t \= 8%, τ\_m \= 5%) | Single-Cell Scheduling Power | Per-Task Scheduling Power (over P pairs) | Pooled Binary NI Power (−5.0 pp, NW exact) |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| 3 × 1 × 5 (Pilot) | 15 | 86.9% | 20.6% | 17.0% | 19.8% | 8.1% |
| 3 × 1 × 15 | 45 | 100.0% | 24.9% | 53.0% | 55.5% | 20.7% |
| 6 × 3 × 10 | 180 | 100.0% | 80.5% | 36.1% | 85.5% | 67.7% |
| 6 × 3 × 15 | 270 | 100.0% | 81.7% | 53.0% | 96.1% | 83.0% |
| 6 × 4 × 15 | 360 | 100.0% | 86.1% | 53.0% | 99.1% | 91.1% |
| **6 × 4 × 20 (Tier 2\)** | **480** | **100.0%** | **86.6%** | **66.7%** | **99.9%** | **\>95%** (charted at 95.0% floor) |
| 8 × 4 × 15 | 480 | 100.0% | 94.6% | 53.0% | 99.1% | \>95% |

#### **Works cited**

1. unknown\_url  
2. JustAnIota Compact AI Messaging: ɩ.com, [https\://xn--8na.com/](https://xn--8na.com/)  
3. Claude Opus 5.5 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/models/opus-5-5/overview](https://platform.claude.com/docs/en/models/opus-5-5/overview)  
4. tiktoken is a fast BPE tokeniser for use with OpenAI's models. \- GitHub, [https\://github.com/openai/tiktoken](https://github.com/openai/tiktoken)  
5. tiktoken::encoding \- Rust \- Docs.rs, [https\://docs.rs/tiktoken/latest/tiktoken/encoding/index.html](https://docs.rs/tiktoken/latest/tiktoken/encoding/index.html)  
6. Estimating the sample size for a pilot randomised trial to minimise, [https\://pmc.ncbi.nlm.nih.gov/articles/PMC4876429/](https://pmc.ncbi.nlm.nih.gov/articles/PMC4876429/)  
7. The Just-About-Right Pilot Sample Size to Control the Error Margin, [https\://ccsenet.org/journal/index.php/ijsp/article/download/0/0/48790/52608](https://ccsenet.org/journal/index.php/ijsp/article/download/0/0/48790/52608)  
8. Adding Error Bars to Evals: A Statistical Approach to Language, [https\://arxiv.org/pdf/2411.00640?](https://arxiv.org/pdf/2411.00640?)  
9. Adding Error Bars to Evals: A Statistical Approach to Language, [https\://arxiv.org/html/2411.00640v1](https://arxiv.org/html/2411.00640v1)  
10. Don't Use the CLT in LLM Evals With Fewer Than a Few Hundred, [https\://arxiv.org/abs/2503.01747](https://arxiv.org/abs/2503.01747)  
11. Position: Don't use the CLT in LLM evals with fewer than a few, [https\://arxiv.org/html/2503.01747v2](https://arxiv.org/html/2503.01747v2)  
12. How many examples does an LLM eval need? \- Slancha AI, [https\://slancha.ai/how-many-examples-llm-eval](https://slancha.ai/how-many-examples-llm-eval)  
13. Exact power and sample size in clinical trials... \- Ovid, [https\://www\.ovid.com/journals/smmr/fulltext/10.1177/09622802251368697\~exact-power-and-sample-size-in-clinical-trials-with-two](https://www.ovid.com/journals/smmr/fulltext/10.1177/09622802251368697~exact-power-and-sample-size-in-clinical-trials-with-two)  
14. Comparing categorical variables in clinical and experimental studies, [https\://pmc.ncbi.nlm.nih.gov/articles/PMC8992732/](https://pmc.ncbi.nlm.nih.gov/articles/PMC8992732/)  
15. Confidence Intervals for the Difference Between Two Proportions, [https\://www\.ncss.com/wp-content/themes/ncss/pdf/Procedures/PASS/Confidence\_Intervals\_for\_the\_Difference\_Between\_Two\_Proportions.pdf](https://www.ncss.com/wp-content/themes/ncss/pdf/Procedures/PASS/Confidence_Intervals_for_the_Difference_Between_Two_Proportions.pdf)  
16. Confidence interval of risk difference by different statistical methods, [https\://pmc.ncbi.nlm.nih.gov/articles/PMC8520289/](https://pmc.ncbi.nlm.nih.gov/articles/PMC8520289/)  
17. ProtocolBench: Which LLM MultiAgent Protocol to Choose? \- arXiv, [https\://arxiv.org/pdf/2510.17149?](https://arxiv.org/pdf/2510.17149?)  
18. A Benchmark Study of Token-Optimized Formats in Agentic AI Systems, [https\://arxiv.org/html/2605.29676v2](https://arxiv.org/html/2605.29676v2)  
19. Routed Graph Handoff: Adaptive Format Selectionfor Multi-Agent, [https\://arxiv.org/html/2608.25277](https://arxiv.org/html/2608.25277)  
20. Six Pitfalls in Measuring the Cost of Coding Agents \- arXiv, [https\://arxiv.org/html/2612.15434v1](https://arxiv.org/html/2612.15434v1)  
21. Testing for Equivalence: An Intersection-Union Permutation Solution, [https\://www\.researchgate.net/publication/322976324\_Testing\_for\_Equivalence\_An\_Intersection-Union\_Permutation\_Solution](https://www.researchgate.net/publication/322976324_Testing_for_Equivalence_An_Intersection-Union_Permutation_Solution)  
22. (PDF) Multiple Hypotheses Testing Procedures in Clinical Trials and, [https\://www\.researchgate.net/publication/259355734\_Multiple\_Hypotheses\_Testing\_Procedures\_in\_Clinical\_Trials\_and\_Genomic\_Studies](https://www.researchgate.net/publication/259355734_Multiple_Hypotheses_Testing_Procedures_in_Clinical_Trials_and_Genomic_Studies)  
23. Bayesian approach for assessing non-inferiority in a three-arm trial, [https\://pmc.ncbi.nlm.nih.gov/articles/PMC6433479/](https://pmc.ncbi.nlm.nih.gov/articles/PMC6433479/)  
24. Essential statistical principles of clinical trials of pain treatments \- PMC, [https\://pmc.ncbi.nlm.nih.gov/articles/PMC7837867/](https://pmc.ncbi.nlm.nih.gov/articles/PMC7837867/)  
25. Stop comparing price per million tokens: the hidden LLM API costs, [https\://www\.tensorzero.com/blog/stop-comparing-price-per-million-tokens-the-hidden-llm-api-costs/](https://www.tensorzero.com/blog/stop-comparing-price-per-million-tokens-the-hidden-llm-api-costs/)  
26. Token counting \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/token-counting](https://platform.claude.com/docs/en/build-with-claude/token-counting)  
27. Glossary \- Claude Platform Docs, [https\://platform.claude.com/docs/en/about-claude/glossary](https://platform.claude.com/docs/en/about-claude/glossary)  
28. Claude Haiku 5.5 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/models/haiku-5-5/overview](https://platform.claude.com/docs/en/models/haiku-5-5/overview)  
29. Claude Sonnet 5.5 migration guide \- Claude Platform Docs, [https\://platform.claude.com/docs/en/models/sonnet-5-5/migration-guide](https://platform.claude.com/docs/en/models/sonnet-5-5/migration-guide)  
30. AI Tokens: What They Are, How They're Counted, and Why It Costs, [https\://www\.firecrawl.dev/blog/llm-tokenization-across-models](https://www.firecrawl.dev/blog/llm-tokenization-across-models)  
31. Understand and count tokens \- Gemini API \- Google AI Studio, [https\://aistudio.google.com/docs/tokens](https://aistudio.google.com/docs/tokens)  
32. Get input token counts \| OpenAI API Reference, [https\://developers.openai.com/api/reference/resources/responses/subresources/input\_tokens/methods/count/](https://developers.openai.com/api/reference/resources/responses/subresources/input_tokens/methods/count/)  
33. Six ways a coding-agent cost comparison can mislead, measured, [https\://arcanada.ai/en/blog/six-pitfalls-measuring-coding-agent-cost-2026-12-16](https://arcanada.ai/en/blog/six-pitfalls-measuring-coding-agent-cost-2026-12-16)  
34. Coding Agent Cost: Six Measurement Traps in Code Mode Study, [https\://i10x.ai/news/coding-agent-cost-code-mode-prompt-caching-six-pitfalls-study](https://i10x.ai/news/coding-agent-cost-code-mode-prompt-caching-six-pitfalls-study)  
35. Pricing \| OpenAI API, [https\://developers.openai.com/api/docs/pricing](https://developers.openai.com/api/docs/pricing)  
36. Context caching \- Gemini API \- Google AI Studio, [https\://aistudio.google.com/docs/caching](https://aistudio.google.com/docs/caching)  
37. Prompt caching \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/prompt-caching](https://platform.claude.com/docs/en/build-with-claude/prompt-caching)  
38. Prompt caching through the Claude API \| Claude Cookbook, [https\://platform.claude.com/cookbook/misc-prompt-caching](https://platform.claude.com/cookbook/misc-prompt-caching)  
39. Claude Sonnet 5.5 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/models/sonnet-5-5/overview](https://platform.claude.com/docs/en/models/sonnet-5-5/overview)  
40. Are you sending the same instructions over and over? How to ... \- note, [https\://note.com/newtaro1130/n/ne50b18cc135a?hl=en](https://note.com/newtaro1130/n/ne50b18cc135a?hl=en)  
41. Prompt caching \| OpenAI API, [https\://developers.openai.com/api/docs/guides/prompt-caching](https://developers.openai.com/api/docs/guides/prompt-caching)  
42. Prompt cache diagnostics \| OpenAI API, [https\://developers.openai.com/api/docs/guides/prompt-caching/diagnostics](https://developers.openai.com/api/docs/guides/prompt-caching/diagnostics)  
43. GPT-6.3 Astra Model \| OpenAI API, [https\://developers.openai.com/api/docs/models/gpt-6.3-astra](https://developers.openai.com/api/docs/models/gpt-6.3-astra)  
44. Create a model response \| OpenAI API Reference, [https\://developers.openai.com/api/reference/ruby/resources/beta/subresources/responses/methods/create](https://developers.openai.com/api/reference/ruby/resources/beta/subresources/responses/methods/create)  
45. GPT-6.2 Sol Model \| OpenAI API, [https\://developers.openai.com/api/docs/models/gpt-6.2-sol](https://developers.openai.com/api/docs/models/gpt-6.2-sol)  
46. Prompt Caching 201 \- OpenAI Developers, [https\://developers.openai.com/cookbook/examples/prompt\_caching\_201](https://developers.openai.com/cookbook/examples/prompt_caching_201)  
47. GPT-6 Luna Model \| OpenAI API, [https\://developers.openai.com/api/docs/models/gpt-6-luna](https://developers.openai.com/api/docs/models/gpt-6-luna)  
48. GPT-6.1 Terra Model \| OpenAI API, [https\://developers.openai.com/api/docs/models/gpt-6.1-terra](https://developers.openai.com/api/docs/models/gpt-6.1-terra)  
49. Latest Gemini models \- Gemini API \| Google AI Studio, [https\://aistudio.google.com/docs/latest-model](https://aistudio.google.com/docs/latest-model)  
50. What's new in Gemini 4 Hydrogen \- Google AI Studio, [https\://aistudio.google.com/docs/whats-new-gemini-4-hydrogen](https://aistudio.google.com/docs/whats-new-gemini-4-hydrogen)  
51. Gemini 4 Neon Pricing 2026: API Costs, Tokens & Plans Copy, [https\://emergent.sh/learn/gemini-4-neon-pricing](https://emergent.sh/learn/gemini-4-neon-pricing)  
52. Gemini Developer API pricing \- Google AI Studio, [https\://aistudio.google.com/docs/pricing](https://aistudio.google.com/docs/pricing)  
53. What's new in Gemini 3.6 Flash and 3.5 Flash-Lite \- Google AI Studio, [https\://aistudio.google.com/docs/whats-new-gemini-3.6](https://aistudio.google.com/docs/whats-new-gemini-3.6)  
54. What's new in Gemini 3.8 Flash \- Google AI Studio, [https\://aistudio.google.com/docs/whats-new-gemini-3.8](https://aistudio.google.com/docs/whats-new-gemini-3.8)  
55. Thinking \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/thinking](https://platform.claude.com/docs/en/build-with-claude/thinking)  
56. Claude Opus 5.5 migration guide, [https\://platform.claude.com/docs/en/models/opus-5-5/migration-guide](https://platform.claude.com/docs/en/models/opus-5-5/migration-guide)  
57. What's new in Gemini 4 Carbon \- Gemini API \- Google AI Studio, [https\://aistudio.google.com/docs/whats-new-gemini-4-carbon](https://aistudio.google.com/docs/whats-new-gemini-4-carbon)  
58. Get a model response \| OpenAI API Reference, [https\://developers.openai.com/api/reference/python/resources/beta/subresources/responses/methods/retrieve](https://developers.openai.com/api/reference/python/resources/beta/subresources/responses/methods/retrieve)  
59. A Benchmark Study of Token-Optimized Formats in Agentic AI Systems, [https\://arxiv.org/pdf/2605.29676](https://arxiv.org/pdf/2605.29676)  
60. Claude Opus 5.5: Fable-level work at Opus prices, and four breaking, [https\://www\.aicodex.to/articles/claude-opus-5-5](https://www.aicodex.to/articles/claude-opus-5-5)  
61. Using the Messages API \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/working-with-messages](https://platform.claude.com/docs/en/build-with-claude/working-with-messages)  
62. Model deprecations \- Claude Platform Docs, [https\://platform.claude.com/docs/en/about-claude/model-deprecations](https://platform.claude.com/docs/en/about-claude/model-deprecations)  
63. Prompt design strategies \- Gemini API \| Google AI Studio, [https\://aistudio.google.com/docs/prompting-strategies](https://aistudio.google.com/docs/prompting-strategies)  
64. What's new in Gemini 4 Neon \- Google AI Studio, [https\://aistudio.google.com/docs/whats-new-gemini-4-neon](https://aistudio.google.com/docs/whats-new-gemini-4-neon)  
65. API deployment checklist \- OpenAI Developers, [https\://developers.openai.com/api/docs/guides/deployment-checklist](https://developers.openai.com/api/docs/guides/deployment-checklist)  
66. Defeating Nondeterminism in LLM Inference \- Thinking Machines Lab, [https\://thinkingmachines.ai/blog/defeating-nondeterminism-in-llm-inference/](https://thinkingmachines.ai/blog/defeating-nondeterminism-in-llm-inference/)  
67. Non-Deterministic LLM Prompts in 2026: Practical Guide \- Future AGI, [https\://futureagi.com/blog/non-deterministic-llm-prompts-2025/](https://futureagi.com/blog/non-deterministic-llm-prompts-2025/)  
68. Why Your Local LLM Gives Different Answers at Temperature 0., [https\://dev.to/moca\_fd0227eb23c29ea2d065/why-your-local-llm-gives-different-answers-at-temperature-0-32jn](https://dev.to/moca_fd0227eb23c29ea2d065/why-your-local-llm-gives-different-answers-at-temperature-0-32jn)  
69. research-determinism.md \- HaseebKhalid1507/Axon \- GitHub, [https\://github.com/HaseebKhalid1507/Axon/blob/main/docs/research/research-determinism.md](https://github.com/HaseebKhalid1507/Axon/blob/main/docs/research/research-determinism.md)  
70. Non-Determinism of “Deterministic” LLM Settings \- arXiv, [https\://arxiv.org/html/2408.04667v5](https://arxiv.org/html/2408.04667v5)  
71. How do you A/B test an LLM when outputs aren't deterministic?, [https\://www\.growthbook.io/insights/ab-testing-llms](https://www.growthbook.io/insights/ab-testing-llms)  
72. Statistical Evaluation and Reporting for LLM-based Software ... \- arXiv, [https\://arxiv.org/html/2609.37294v1](https://arxiv.org/html/2609.37294v1)  
73. A Practical Guide to Prompt Caching in Gemini 4 \- Medium, [https\://medium.com/google-cloud/a-practical-guide-to-prompt-caching-in-gemini-4-6c9137118052](https://medium.com/google-cloud/a-practical-guide-to-prompt-caching-in-gemini-4-6c9137118052)  
74. Routed Graph Handoff: Adaptive Format Selection for Multi-Agent, [https\://arxiv.org/abs/2608.25277](https://arxiv.org/abs/2608.25277)  
75. Why Do Multi-Agent LLM Systems Fail? \- arXiv, [https\://arxiv.org/pdf/2503.13657](https://arxiv.org/pdf/2503.13657)  
76. User-Assistant Bias in LLMs \- arXiv, [https\://arxiv.org/html/2508.15815v3](https://arxiv.org/html/2508.15815v3)  
77. Why Do Multi-Agent LLM Systems Fail? \- arXiv, [https\://arxiv.org/pdf/2503.13657v2?utm\_campaign=ai-tinkerers\_\_paperclub\_\_join-our-paper-club-with-uc-berkeley-on-why-do-multi-agent-llm-systems-fail\&utm\_content=link2\&utm\_medium=ai-tinkerers\&utm\_source=paperclub](https://arxiv.org/pdf/2503.13657v2?utm_campaign=ai-tinkerers__paperclub__join-our-paper-club-with-uc-berkeley-on-why-do-multi-agent-llm-systems-fail&utm_content=link2&utm_medium=ai-tinkerers&utm_source=paperclub)  
78. How Performance Breaks Down in Multi-User Multi-Agent Teams, [https\://www\.alphaxiv.org/abs/2610.00583](https://www.alphaxiv.org/abs/2610.00583)  
79. AI Agents That Matter \- arXiv, [https\://arxiv.org/html/2407.01502v1](https://arxiv.org/html/2407.01502v1)  
80. Part 6: Evaluating Agentic AI: Generalizability, Robustness, and the, [https\://huggingface.co/blog/royswastik/evaluating-agentic-ai-part-6-generalizability](https://huggingface.co/blog/royswastik/evaluating-agentic-ai-part-6-generalizability)  
81. Evaluating agents: benchmarks, pass^k and judges \- MLQ.ai, [https\://mlq.ai/academy/how-ai-agents-work/evaluating-ai-agents/](https://mlq.ai/academy/how-ai-agents-work/evaluating-ai-agents/)  
82. Measuring AI Agent Reliability & Cost \| Oxagen, [https\://oxagen.sh/research/why-agents-fail-measuring-reliability-and-cost](https://oxagen.sh/research/why-agents-fail-measuring-reliability-and-cost)  
83. AgentBench: Evaluating LLMs as Agents \- arXiv, [https\://arxiv.org/html/2308.03688v3](https://arxiv.org/html/2308.03688v3)  
84. τ2-Bench: Evaluating Conversational Agents in a Dual-Control, [https\://arxiv.org/pdf/2506.07982](https://arxiv.org/pdf/2506.07982)  
85. Claude, OpenAI, Grok \- Cost Per Task vs Cost Per Token \- DoiT, [https\://www\.doit.com/research/economics-of-claude-openai-and-grok](https://www.doit.com/research/economics-of-claude-openai-and-grok)  
86. 1Introduction \- arXiv, [https\://arxiv.org/html/2612.05127](https://arxiv.org/html/2612.05127)  
87. From ML Interview Prep to Agentic AI Interview Prep: What to Study, [https\://medium.com/@techsayan01/from-ml-interview-prep-to-agentic-ai-interview-prep-what-to-study-what-to-skip-09efdfedf583](https://medium.com/@techsayan01/from-ml-interview-prep-to-agentic-ai-interview-prep-what-to-study-what-to-skip-09efdfedf583)  
88. Benchmarking LLM Agents on Consequential Real World Tasks, [https\://arxiv.org/html/2412.14161v3](https://arxiv.org/html/2412.14161v3)  
89. Benchmarking LLM Agents on Consequential Real World Tasks, [https\://arxiv.org/html/2412.14161v1](https://arxiv.org/html/2412.14161v1)  
90. MetaGPT: Meta Programming for a Multi-Agent Collaborative ... \- arXiv, [https\://arxiv.org/html/2308.00352v7](https://arxiv.org/html/2308.00352v7)  
91. ProtocolBench: Which LLM MultiAgent Protocol to Choose? \- arXiv, [https\://arxiv.org/html/2510.17149v3](https://arxiv.org/html/2510.17149v3)  
92. Evaluating the Collaboration and Competition of LLM agents \- arXiv, [https\://arxiv.org/abs/2503.01935](https://arxiv.org/abs/2503.01935)  
93. arXiv:2503.01935v1 \[cs.MA\] 3 Mar 2025, [https\://arxiv.org/pdf/2503.01935](https://arxiv.org/pdf/2503.01935)  
94. MASBench: Benchmarking LLM-based Multi-Agent Collaboration, [https\://arxiv.org/html/2610.04672v2](https://arxiv.org/html/2610.04672v2)  
95. Controlled Tests of Linguistic Effects in LLM Social-Deduction Agents, [https\://arxiv.org/html/2611.09768v1](https://arxiv.org/html/2611.09768v1)  
96. EcoLANG: Efficient and Effective Agent Communication Language, [https\://arxiv.org/html/2505.06904v1](https://arxiv.org/html/2505.06904v1)  
97. EcoLANG: Efficient and Effective Agent Communication Language, [https\://www\.alphaxiv.org/abs/2505.06904](https://www.alphaxiv.org/abs/2505.06904)  
98. An Empirical Study of Handshake Overhead in AI Agent ... \- arXiv, [https\://arxiv.org/html/2610.30151v1](https://arxiv.org/html/2610.30151v1)  
99. ProtocolBench: Which LLM MultiAgent Protocol to Choose? \- arXiv, [https\://arxiv.org/abs/2510.17149](https://arxiv.org/abs/2510.17149)  
100. CooperBench: Why Coding Agents Cannot be Your Teammates Yet, [https\://arxiv.org/html/2601.13295v1](https://arxiv.org/html/2601.13295v1)  
101. CooperBench: Why coding agents cannot be your teammates yet, [https\://proceedings.colm.cc/paper\_files/paper/2026/file/12a986b35a1d331e84caec382b58e329-Paper-Conference.pdf](https://proceedings.colm.cc/paper_files/paper/2026/file/12a986b35a1d331e84caec382b58e329-Paper-Conference.pdf)  
102. MASBench: Benchmarking LLM-based Multi-Agent Collaboration, [https\://arxiv.org/abs/2610.04672](https://arxiv.org/abs/2610.04672)  
103. A Benchmark Study of Token-Optimized Formats in Agentic AI Systems, [https\://arxiv.org/abs/2605.29676](https://arxiv.org/abs/2605.29676)  
104. Cost-of-Pass: An Economic Framework for Evaluating Language, [https\://arxiv.org/html/2504.13359v2](https://arxiv.org/html/2504.13359v2)  
105. Economic Evaluation of LLMs \- arXiv, [https\://arxiv.org/html/2507.03834v1](https://arxiv.org/html/2507.03834v1)  
106. Research notes: existing LLM-facing data formats \- LDF, [https\://ldflabs.org/docs/research/](https://ldflabs.org/docs/research/)  
107. Agent evals reference: real tasks, tools, learning path \- JD Davenport, [https\://jddavenport.com/docs/ai-core-skills/agent-evals-reference/](https://jddavenport.com/docs/ai-core-skills/agent-evals-reference/)  
108. MemoReason : Evaluating the Effect of Parametric Memory ... \- arXiv, [https\://arxiv.org/html/2609.35312v1](https://arxiv.org/html/2609.35312v1)  
109. MemoReason \- arXiv, [https\://arxiv.org/pdf/2609.35312](https://arxiv.org/pdf/2609.35312)  
110. The 'prompt' URI Scheme for AI Agent Sessions and Prompts \- IETF, [https\://www\.ietf.org/archive/id/draft-boone-prompt-uri-scheme-01.html](https://www.ietf.org/archive/id/draft-boone-prompt-uri-scheme-01.html)  
111. WebProof: A Dual-Layer Web Provenance Protocol for Verifiable, [https\://datatracker.ietf.org/doc/draft-reilly-webproof/01/](https://datatracker.ietf.org/doc/draft-reilly-webproof/01/)  
112. Common Query Language (CQL2) \- OGC Standards, [https\://docs.ogc.org/is/21-065r2/21-065r2.html](https://docs.ogc.org/is/21-065r2/21-065r2.html)  
113. (PDF) BRIDGE: Selective Boundary Repair with Dependency Graph, [https\://www\.researchgate.net/publication/415823175\_BRIDGE\_Selective\_Boundary\_Repair\_with\_Dependency\_Graph\_Evidence\_in\_Multi-Agent\_Systems](https://www.researchgate.net/publication/415823175_BRIDGE_Selective_Boundary_Repair_with_Dependency_Graph_Evidence_in_Multi-Agent_Systems)  
114. How Do Task Instructions Drift Across LLM Agents? \- arXiv, [https\://arxiv.org/html/2612.21020v1](https://arxiv.org/html/2612.21020v1)  
115. XRON: A lossless data serialization format that reduces JSON LLM, [https\://github.com/gordongeraghty/XRON](https://github.com/gordongeraghty/XRON)  
116. Models \| OpenAI API, [https\://developers.openai.com/api/docs/models](https://developers.openai.com/api/docs/models)  
117. Agent Evaluation: How to Test AI Agents That Take Actions, [https\://blog.prompt20.com/posts/agent-evaluation/](https://blog.prompt20.com/posts/agent-evaluation/)  
118. Boschloo's test \- Wikipedia, [https\://en.wikipedia.org/wiki/Boschloo%27s\_test](https://en.wikipedia.org/wiki/Boschloo%27s_test)  
119. AGENTCOLLABBENCH: Diagnosing When Good Agents Make Bad, [https\://openreview.net/pdf/ac62b326718758e522874ad1e36fe0fe2f987dd2.pdf](https://openreview.net/pdf/ac62b326718758e522874ad1e36fe0fe2f987dd2.pdf)  
120. Benchmarking Multi-Agent Collaboration via Interconnected Tasks, [https\://www\.researchgate.net/publication/417411947\_MAC-Bench\_Benchmarking\_Multi-Agent\_Collaboration\_via\_Interconnected\_Tasks](https://www.researchgate.net/publication/417411947_MAC-Bench_Benchmarking_Multi-Agent_Collaboration_via_Interconnected_Tasks)  
121. Structured model outputs \| OpenAI API, [https\://developers.openai.com/api/docs/guides/structured-outputs](https://developers.openai.com/api/docs/guides/structured-outputs)  
122. Pricing \- Claude Platform Docs, [https\://platform.claude.com/docs/en/about-claude/pricing](https://platform.claude.com/docs/en/about-claude/pricing)  
123. \[2411.00640\] Adding Error Bars to Evals: A Statistical Approach to, [https\://arxiv.org/abs/2411.00640](https://arxiv.org/abs/2411.00640)  
124. \[2503.13657\] Why Do Multi-Agent LLM Systems Fail? \- arXiv, [https\://arxiv.org/abs/2503.13657](https://arxiv.org/abs/2503.13657)  
125. \[2408.04667\] Non-Determinism of "Deterministic" LLM Settings \- arXiv, [https\://arxiv.org/abs/2408.04667](https://arxiv.org/abs/2408.04667)

[image1]: <[image 1 removed from review copy: image/png, 116516 bytes, 620x757, sha256 8256a9f321efd5e66bec59aa16ccd5fe2bfb0f59d37ca62c960b6522d4d74e72]>

[image2]: <[image 2 removed from review copy: image/png, 2309 bytes, 214x22, sha256 c2ee21bf7fd9e5e36756a2527ec7650a81ab7d3ef59b6952ebf75d450563e6e3]>

[image3]: <[image 3 removed from review copy: image/png, 2490 bytes, 231x22, sha256 b19134deca1fbb6ca4efa92db85e2b06b1adf7d28dbcccdedadd474185bfd63a]>

[image4]: <[image 4 removed from review copy: image/png, 130422 bytes, 620x816, sha256 8bfc72b2d3802f3c61c16baf57ad8abcd0332b7e89a26ed87482f05debef2486]>

[image5]: <[image 5 removed from review copy: image/png, 4720 bytes, 398x22, sha256 14a03b7424669c063eaec1ae5d4f77afd5c85d6c1076059d87b93c659e0c6f7b]>

[image6]: <[image 6 removed from review copy: image/png, 152495 bytes, 534x880, sha256 7b9a158572e8af8f218c5cf3d01e8e5c64f98b441ffa8f988880a5510ef14d48]>

[image7]: <[image 7 removed from review copy: image/png, 140966 bytes, 620x338, sha256 6fbdb2a2b0dc2576f129c37e321b9c1a15a8e71582dd1aea9062af9d04203165]>

[image8]: <[image 8 removed from review copy: image/png, 1419 bytes, 116x22, sha256 d6f4fe77193570b145a857a9a9eaf59021374d14c264e007d33272e62a0a3593]>

[image9]: <[image 9 removed from review copy: image/png, 652 bytes, 45x22, sha256 fef5705a95e5762a643bfc39dfd0c958f330b8446450a5ddb623106adbc9130e]>

[image10]: <[image 10 removed from review copy: image/png, 6098 bytes, 620x93, sha256 5616d7383ec6e7b2d66f77177806f30e1b12e0029049851a65f08f8310f6d4c0]>

[image11]: <[image 11 removed from review copy: image/png, 5018 bytes, 620x65, sha256 0ae0d93fda6cc3c39d84bc131fc276a770075a38380f5b92ce24d7343fde9f3e]>

[image12]: <[image 12 removed from review copy: image/png, 1051 bytes, 74x22, sha256 b103d6ba5b70669e7bb1f804b0b5430acd6719db937b32bb60b1d418d05f4dc0]>

[image13]: <[image 13 removed from review copy: image/png, 2680 bytes, 223x22, sha256 b61b0a60e697f6e9c6633c0ef276a023894ecf49d1d0e56a742215c126d59234]>

[image14]: <[image 14 removed from review copy: image/png, 1447 bytes, 177x22, sha256 b5a290fecf8da787a22c357c2d221a548426b2a72906f3507bcc192e8d3cf604]>

[image15]: <[image 15 removed from review copy: image/png, 290 bytes, 11x21, sha256 fc4ba4a4f4f9ef28a35ce77cb7f132e2af60193e9ba5088fde49361546da9160]>

[image16]: <[image 16 removed from review copy: image/png, 2614 bytes, 234x22, sha256 e2dfab544eb818b615849a1371ac189db67af5b6c379a00d36e444f9743e0d33]>

[image17]: <[image 17 removed from review copy: image/png, 658 bytes, 87x22, sha256 839750d3c4937c8b222127a5237f51630d49e14f651bed3f4b2f36132d2b92c7]>

[image18]: <[image 18 removed from review copy: image/png, 1493 bytes, 111x22, sha256 c7c6d9fb2f2bc45147dd92a738fe8dfef29802c6788923b9defe6cd9ef344b91]>

[image19]: <[image 19 removed from review copy: image/png, 371 bytes, 18x22, sha256 2717e813b9bd683b24cad6f596bbc607c9b651cbcc86f01937e85d515adae4af]>

[image20]: <[image 20 removed from review copy: image/png, 2623 bytes, 620x85, sha256 57f91d12ceda6837cc6fa795dab6e95cfb26366d3bcfffcd8312befbd7d57ac7]>

[image21]: <[image 21 removed from review copy: image/png, 939 bytes, 80x22, sha256 0b52dd99b40936429b6a5a06640c7ff71541d5044bf217a42db2972e195848cf]>

[image22]: <[image 22 removed from review copy: image/png, 661 bytes, 56x22, sha256 3f1ca8d4b27daf291ab22c95115a5bf4fab0b8605f24298337f7525b67c85616]>

[image23]: <[image 23 removed from review copy: image/png, 794 bytes, 76x22, sha256 ef112f09957d2233dbe4ba78e45e61c5cc463bbff65ec97be340cd8943b26b0f]>

[image24]: <[image 24 removed from review copy: image/png, 3509 bytes, 269x22, sha256 001fd52d4adf156cf82077345d088ddbbad105ff2bf1569e6729597d12fb821a]>

[image25]: <[image 25 removed from review copy: image/png, 1039 bytes, 64x22, sha256 219710674d0d80dfa427c39e72cfe13ba09c2218016db2a5ffb051c0237914ae]>

[image26]: <[image 26 removed from review copy: image/png, 933 bytes, 49x22, sha256 12f8b31aeb01d604ab3d003c47fe66d0775570a6e665680edd057e10d9b52ce1]>

[image27]: <[image 27 removed from review copy: image/png, 520 bytes, 30x22, sha256 e69b0f3788302999e5a72559dcf1eba767966363d04cbd9a785ed4a8e55c5db3]>

[image28]: <[image 28 removed from review copy: image/png, 292 bytes, 12x22, sha256 41a93b39d65d7fc05bf63c5b9df3c7006c9903e2f0b15866935f76d091c3f856]>

[image29]: <[image 29 removed from review copy: image/png, 1927 bytes, 137x22, sha256 c62de22447da9a2f59101a4a3434ce7354695168a8d94bfebfd1f7f05a3544ee]>

[image30]: <[image 30 removed from review copy: image/png, 6042 bytes, 620x90, sha256 a3d50b26e896a21f37393d13c2e07eb33cb7fdb786a431b3d6bb62010ae18633]>

[image31]: <[image 31 removed from review copy: image/png, 1751 bytes, 116x22, sha256 d89afed65d6fa324ddd8aa117a88e2a7bfa814eafafa474732f5596500ae9ac1]>

[image32]: <[image 32 removed from review copy: image/png, 1433 bytes, 114x22, sha256 d079edc71e2f5251b601dec8f0d3d8e5be881256f935d5e3b913084ff4be2183]>

[image33]: <[image 33 removed from review copy: image/png, 573 bytes, 39x22, sha256 e13b9c6a6863c19f63646e08ff2e2780cc44aba8ab7c7b803aff7f1c1df59513]>

[image34]: <[image 34 removed from review copy: image/png, 325 bytes, 15x22, sha256 5fc068beb8eb9236f918fb71c9fa140452b6f3fa68e006cde97d852c3432d1eb]>

[image35]: <[image 35 removed from review copy: image/png, 332 bytes, 16x22, sha256 65be51879ecdeb70e9fbc0d76d02a98c7fd02ab8b79a3de09c0ba49bf0ed98f0]>

[image36]: <[image 36 removed from review copy: image/png, 576 bytes, 36x22, sha256 c51bbe7f2c9d02f50384da3a2b13ef485be3455d31d05cb73f01b141be9de46d]>

[image37]: <[image 37 removed from review copy: image/png, 686 bytes, 48x22, sha256 3e8529f032b443d5efa8fbf3a19031ae0908400973f2b439a74f5344d9bb3dc7]>

[image38]: <[image 38 removed from review copy: image/png, 5646 bytes, 620x83, sha256 108ac88668cdffb4366353452434d8a86bda9c0c3b8e2dfe26bd448267b074d2]>

[image39]: <[image 39 removed from review copy: image/png, 1801 bytes, 170x22, sha256 c3ea925beab3c0092a0cc9f669e818d1ca051c19d486036ff2ca2b2e58515d14]>

[image40]: <[image 40 removed from review copy: image/png, 1721 bytes, 158x22, sha256 e09e1275e1b546fc7a4501e4f718da8ef6a9ac9e1465bc519d71755c3ac4dff0]>

[image41]: <[image 41 removed from review copy: image/png, 296 bytes, 13x22, sha256 0bddc86a3ae5fda48fe9c7b4ed1f382ab086e91fa415cf7de5e222df4d48076c]>

[image42]: <[image 42 removed from review copy: image/png, 513 bytes, 48x22, sha256 5ac79c6a9e7ca64d4f942d721c67a52737dc9195480fff51a371acf7686b2325]>

[image43]: <[image 43 removed from review copy: image/png, 7410 bytes, 620x111, sha256 fac2f19fcc0a7b54998a8d9634664d76b076fb77c8b63301cb1a7b701c90be8f]>

[image44]: <[image 44 removed from review copy: image/png, 1895 bytes, 151x22, sha256 4028a174b33444e453dba9ffcf3a967a8d4625aaa3312fc0697ebc7c689b6226]>

[image45]: <[image 45 removed from review copy: image/png, 1059 bytes, 107x22, sha256 268ba01ba241c482ebe4a2d58d58aec1b85f4e97880341624af84cacb5bfbee2]>

[image46]: <[image 46 removed from review copy: image/png, 2778 bytes, 257x22, sha256 a8063bfa173e52edd2c7e304c4df28618ee9dc63d91e4b13fa10bbef2638d3a8]>

[image47]: <[image 47 removed from review copy: image/png, 527 bytes, 25x22, sha256 07ce7a5b6cd3e721e7127c87955956046f0e9c108ed277638d9194a1e805db09]>

[image48]: <[image 48 removed from review copy: image/png, 1874 bytes, 177x22, sha256 cf8762a9cbebb8d5d96bea7e56b0007d9679152a84d5e4570bd41fd693988cae]>

[image49]: <[image 49 removed from review copy: image/png, 2375 bytes, 209x22, sha256 ac087f1966c6f25c945000ed7dd9bb1484d272b02b2ed794b2e31acf7da8be42]>

[image50]: <[image 50 removed from review copy: image/png, 3916 bytes, 334x22, sha256 bc67b6a1bf61e148801facd3aa80ef7c3262cfbf7b478eb039e04d8d6430e4f8]>