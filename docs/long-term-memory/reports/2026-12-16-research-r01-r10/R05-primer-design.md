# **Research Report R05: Designing an In-Context Primer for IOTA-1**

## **1\. Summary**

To make IOTA-1 outperform concise English and minified JSON through instructions alone, replace the current \~1,700-token primer with a **\~799-token** formal-grammar-plus-dialogue outline—a 53% reduction that stays safely above Claude Opus 5.5's 512-token prompt-caching floor (**measured** via o200k\_base pre-tokenization; **inference**)  
1  
. In the first Opus 5.5 self-play test, IOTA-1 achieved 15/15 task completion with zero altered literals (**reported**), yet consumed **48.9% more tokens** than concise English across three tasks (238.4 vs. 160.1 tokens; **measured** from reported means) with **22.6% invalid lines** (19/84; **reported**)  
2  
. Overruns stemmed from optional headers and repeated ɩ1 markers (30–36% of tokens), 11-token ISO datetimes (53% of scheduling tokens), single-use DEF aliases, and unbatched single-question turns (**reported**, **measured**)  
2  
.  
Across 2023–2026 evaluations, unambiguous formal syntax paired with 3–5 matched multi-turn dialogues beats verbose prose manuals and large inline catalogs (**measured**)  
3  
. Five-turn system-prompt stability drops from **54.4%** on frontier models to **15.0%–24.9%** on 7B–8B open models (**measured**)  
7  
. Dropping JSON FORM, shortlisting \~32 codes, demonstrating batched bare-line dialogues, and testing three variants across 30 paired conversations each provides the highest-leverage path to beating English (**inference**).

## **2\. Findings**

### **2.1 Audit of the First Agent-to-Agent Baseline**

Verification of the external tools and models referenced in the brief confirms the baseline technical environment. JustAnIota.com operates as a public compact-message and IOTA-1 tooling workbench (**measured**)  
9  
, OpenAI's o200k\_base encoding is a 199,998-regular-token (+2 special-token) byte-pair encoding defined in tiktoken (**measured**)  
12  
, and Anthropic's Claude Opus 5.5 (claude-opus-5-5, released September 22, 2026\) offers a 1M-token context window, always-on adaptive thinking (default medium effort; disabling thinking, forcing tool use, or prefilling assistant turns returns a 400 error), \$4/\$20 per million input/output pricing, \$0.20 per million cache-read pricing, and a 512-token minimum cacheable prompt length (**measured**)  
1  
. Because the raw transcripts from the 2026-12-16 self-play run are not publicly archived, we classify the project's test outcomes as **reported** internal measurements and verify their arithmetic and tokenization mechanics independently.  
Auditing the reported three-task means clarifies why a format that cut tokens by 64% against minified JSON on 25 hand-written messages (**reported**) trailed concise English by 7.5% to 116.2% in live agent-to-agent conversations (**reported**, **measured** arithmetic)  
2  
. Across the 15 IOTA-1 conversations, the unweighted three-task mean was 238.40 o200k\_base tokens versus 160.13 for concise English (+78.27 tokens, or \+48.9%; **measured**), while line validity stood at 65/84 (77.4% valid, 22.6% invalid) at 5.60 lines per conversation (**measured**)  
2  
. Crucially, the break-even cuts differ sharply by workload: eliminating the reported 30–36% optional header and marker waste alone would push CI triage 25%–31% *below* English (146.4–160.2 vs. 212.8) and bring scheduling to parity (137.2–150.1 vs. 141.8), yet data handoff would remain 38%–51% above English (174.1–190.4 vs. 125.8; **measured** from reported means)  
2  
. Closing the data-handoff deficit therefore requires cutting turn counts from 3.4–7 messages down to 2–3 batched exchanges and eliminating single-use DEF definitions (**inference**).  
![][image1]  
Because tiktoken was unavailable in our local execution environment  
2  
, we implemented an ASCII-plus-Latin-Extended (ɩ, ≃) Python equivalent of OpenAI's published seven-branch o200k\_base pre-tokenization regular expression (tiktoken\_ext/openai\_public.py)  
14  
. Since BPE merges never cross pre-tokenization regex boundaries, chunk counts establish an exact lower bound on o200k\_base token counts (**measured**)  
2  
. Appending \| id=m1 re=m0 adds 7 pre-tokens (\[' \|', ' id', '=m', '1', ' re', '=m', '0'\])—a 35% surcharge on a 20-pre-token bare line—while \| id=m1 re=m0 v=1 adds 10 pre-tokens, directly reproducing the reported 30–36% header tax (**measured**, **inference**)  
2  
. Repeating the ɩ1 marker adds at least 2 pre-tokens (\['ɩ', '1'\]), and because ɩ (U+0269) encodes as two UTF-8 bytes (C9 A9) outside standard ASCII merges, each repetition costs 2–3 BPE tokens (**measured**)  
2  
. Likewise, the full ISO timestamp 2026-12-16T17:00Z fragments into exactly 11 pre-tokens (\['202', '6', '-', '12', '-', '16', 'T', '17', ':', '00', 'Z'\]) because o200k\_base caps numeric chunks at three digits (\\p{N}{1,3}) and splits every hyphen, colon, and letter boundary, whereas bare UTC time 17:00Z takes only 4 pre-tokens—a 63.6% reduction whenever the date is already shared (**measured**)  
2  
.  
Notably, IOTA-1's literal exactness was already spotless (0 altered literals across 15/15 runs; **reported**). This matches Zeng's September 2026 controlled multi-hop agent relay study (arXiv:2607.09678), which found strong-tier models preserve ≥97.3% factual recall across six hops in structured channels and concluded that structured formats provide a *"faithful, error-localizing channel, not an error-correcting code"* (**measured**)  
21  
. The central design problem is therefore stopping the primer itself from causing syntax errors, metadata bloat, and chatty single-question turns (**inference**).

### **2.2 Rules Versus Examples for Teaching a Novel Formal Format**

Allocating a ≤900-token primer between formal grammar rules and in-context examples requires separating **compositional syntax** (where explicit rules dominate) from **surface conventions and multi-turn pragmatics** (where matched demonstrations carry disproportionate weight).  
In the sharpest controlled test of rules versus examples to date, Fu et al. (September 2026, arXiv:2609.03213) held novel tasks fixed across base and instruction-tuned checkpoints from Gemma 3, Qwen 2.5, Qwen 3, and OLMo 3/3.1 (7B–32B, with GPT-5.4 as an out-of-model reference) under rules-only, minimum-coverage examples-only, and combined conditions  
3  
. Across task domains and model types, explicit verbal rules significantly outperformed examples, and adding examples to carefully disambiguated rules produced no statistically significant overall gain (**measured**); instruction tuning amplified rule-following substantially (reaching \+17.8 pp, p \< 0.001 in the paper's mode-by-tuning linear mixed model) without degrading example learning (**measured**)  
3  
. A secondary readout of their linear mixed model figures reports rules beating examples by **\+17.1 percentage points** pooled—driven by algebraic operator composition (**\+40.1 pp**), relational Set card rules (**\+31.9 pp**), and morphosyntactic noun-class agreement (**\+20.8 pp**, all p \< 0.001)—while rules-plus-examples added only **\+1.2 pp** (non-significant) over rules alone (**reported** from secondary analysis; direction and significance **measured** in primary text)  
3  
. Importantly, Fu et al. iteratively purged ambiguity from their rule prompts—highlighting why one misstated rule broke 22.6% of IOTA-1 lines—and observed the rule advantage narrowing on tasks driven by distributional sensitivity rather than algebraic rules (**measured**)  
3  
.  
![][image2]  
Research on unseen natural languages and domain-specific languages (DSLs) adds a crucial nuance: **formal notation outperforms verbose prose explanations**. In *Machine Translation from One Book* (MTOB; 2023/ICLR 2024 vintage), Tanzer et al. showed LLMs reached 44.7–45.8 chrF on unseen Kalamang from a 500-page grammar book versus 51.6–57.0 chrF for a human learner (**measured**)  
25  
. Yet when Aycock et al. (ICLR 2025\) separated prose explanations from embedded parallel sentences, prose added only **\+0.7 chrF++** into Kalamang and **\-0.3 chrF++** into English—and hurt Nepali by **\-4.0 chrF++**—whereas removing parallel sentences dropped quality by 7–8+ chrF++ (**measured**)  
4  
. Conversely, concise structured typological feature tables beat 1.2k parallel sentences by up to **\+3%** and the full prose book by **\+8%** on grammaticality judgment (**measured**)  
4  
, and GRULES (ACL 2025\) showed encoding grammar rules in **code format** rather than prose lifted rule recall by **\+8.8%** (**measured**)  
5  
. In DSL generation, Wang et al. (*Grammar Prompting*, NeurIPS 2023; note Codex/GPT-3.5/PaLM-2 vintage, and non-oracle Table 1 cell values were unavailable in our retrieved excerpts beyond oracle bounds of 95.7–96.8  
27  
) found that prepending a large full BNF grammar G alone yielded no gain; improvements came from minimal specialized grammars (G\[y\] ⊆ G) paired with demonstrations, with full G helping slightly only when G is compact (**measured**)  
28  
. Extending this to 2026 models (Qwen-3.5 4B/9B and Gemma-3 27B), Vella Zarb et al. (EMNLP 2026\) showed retrieval-predicted minimal grammars boosted GeoQuery execution accuracy by **\~10 percentage points** on average (**measured**)  
30  
. Because IOTA-1's entire syntax fits in four compact BNF-style lines (\~79 tokens; **measured**)  
2  
, it falls squarely inside the compact-grammar regime where terse formal notation beats prose bullets (**inference**).  
Three empirical findings govern how examples should complement that compact grammar:  
**Shot count peaks sharply at 3–5 diverse examples.** Oskooei et al. (*When Many-Shot Prompting Fails*, ICSE 2026\) documented a "many-shot paradox" on Gemini code translation: Pass@1 peaked at **5–25 shots** (61.8% at 25 shots) before collapsing near zero-shot by 625 shots as runtime and functional errors rose (**measured**)  
31  
. On structured Llama scoring (arXiv:2602.02360), a balanced 3-shot prompt lifted quadratic weighted kappa from **0.215 (0-shot) to 0.363 (3-shot)**, whereas 4–5 shots degraded accuracy due to recency bias toward the final example (**measured**)  
32  
. A vendor ICL study by SambaNova similarly reported chain-of-thought demos peaking at **4 examples** (matching or beating 32\) and similarity-selected classification peaking at 1 example/class (83.4%–90.2% vs. 43% zero-shot) before dropping at 50–70 shots (**reported** vendor benchmark)  
33  
. Both Anthropic ("3–5 examples, relevant and diverse", wrapped in XML tags) and Google ("too many examples... may start to overfit") endorse this range (**measured** official docs)  
34  
. Meanwhile, covering every distinct behavioral pattern pays huge dividends: a December 2026 tool-documentation study (arXiv:2612.03203) found adding an example per tool raised gpt-5.6-sol from **43.1% to 91.0%** at low effort and **67.6% to 94.9%** at high effort (**measured**)  
36  
.  
**Complete multi-turn dialogues outperform isolated single lines for agent protocols.** The current primer provides nine isolated single lines, never modeling how turn 2+ drops ɩ1, omits \| id= re=, or fuses ACK with the next act. Yet multi-turn interaction is where adherence collapses: Laban et al. (*LLMs Get Lost in Multi-Turn Conversation*, Microsoft Research, ICLR 2026\) simulated 200,000+ conversations across 15 LLMs and six tasks, finding a **39% average performance drop** from single-turn to multi-turn settings (-15% aptitude, **\+112% unreliability**; **measured**, though peer reviewers noted that passive one-fact-per-turn sharding without user error correction acts as a stress-test upper bound  
37  
). On Multi-IF (4,501 three-turn prompts), models progressively forgot earlier constraints: VerIF's benchmark table measures GPT-4o falling from **82.3% (Turn 1\) → 71.7% (Turn 2\) → 59.3% (Turn 3\)** and Qwen2.5-7B-Instruct falling from **75.3% → 57.9% → 47.0%** (**measured**; secondary blogs summarize the original paper's drops as o1-preview 87.7% → 70.7% and GPT-4o 84.3% → 63.1%, **reported**)  
40  
. Qin et al. (2025) likewise proposed conversational few-shot prompting to align chat models with turn-taking dynamics (exact numeric lifts were unavailable in retrieved snippets, so noted qualitatively; **reported**)  
44  
. Replacing nine isolated lines with **three 3-to-4-turn dialogues (10 lines total)** covers CI triage, data handoff, and scheduling while modeling state transitions directly (**inference**).  
**Negative examples require explicit error diagnosis—otherwise they induce copying.** Paired contrastive demonstrations can sharpen boundaries: Gao & Das (AAAI 2024\) reported directional gains over positive-only few-shot (exact Table 1–2 numbers unavailable in retrieved excerpts)  
46  
, and contrastive CoT (arXiv:2403.08211) lifted GPT-4 on SVAMP (**83.3% → 91.8%**) and AQUA (**58.7% → 66.9%**), though StrategyQA dipped slightly (79.1% → 78.2%) (**measured**)  
47  
. However, undiagnosed negative examples actively hurt generative formats: CoRE (2025) measured performance degradation from raw negative examples because *"generative models will involuntarily imitate incorrect cases even if they have been informed that these are wrong cases,"* whereas explicitly diagnosed contrastive pairs lifted Text-to-SQL by \+1.7 to \+6.6 pp (**measured**)  
48  
. Liang et al. (July 2025\) also measured accuracy declines from inserting raw negative examples, achieving higher gains by using failures offline to select corrective *positive* demonstrations (**measured**)  
49  
. In catalog optimization loops, Chen et al. (October 2026\) found an explicit "DO NOT propose any of them" directive lowered rejected-item re-proposal by **\-0.16** (\[-0.22, \-0.09\]) versus a neutral list but did not eliminate leakage (**measured**)  
50  
. The default IOTA-1 primer should therefore use pure positive dialogues, reserving two tightly diagnosed WRONG → RIGHT repairs for Variant C of the controlled experiment (**inference**).

### **2.3 Instruction Length, Attention Budgets, and Long Code Lists**

Even with 1M-token context windows, **effective instruction capacity** degrades far below nominal limits—and stuffing all 263 registry codes into the system prompt is the clearest source of avoidable attention dilution.  
Controlled length studies establish that extra tokens erode reasoning even when task difficulty stays fixed. Levy et al. (*Same Task, More Tokens*, ACL 2024\) padded identical two-fact reasoning questions from 250 to 3,000 tokens and measured accuracy declining across all five evaluated LLMs (**measured** setup; secondary practitioner synthesis highlights \~3,000 tokens as a practical degradation threshold, **reported**)  
52  
. Chroma's July 2025 *Context Rot* report tested 18 frontier models (reported as 194,480 calls in a secondary summary  
54  
)—including Claude 4, GPT-4.1, Gemini 2.5, and Qwen3—and found non-uniform degradation with length on every model, where even a single semantically similar distractor lowered accuracy, four compounded the drop, and coherent filler hurt *more* than shuffled filler (**measured**)  
55  
. On 306 LongMemEval queries, every model scored substantially higher on focused \~300-token prompts than full \~113k-token histories even with thinking enabled (**measured**)  
57  
. Liu et al. (*Lost in the Middle*, TACL 2024\) similarly documented a U-shaped positional accuracy curve where middle-context facts degrade sharply relative to start and end positions (**measured**; secondary summaries report 15–30+ pp drops in 20-document QA, **reported**)  
59  
.  
Simultaneous constraint load exposes sharper structural limits across model tiers. In July 2025, Jaroslawicz et al. (*IFScale*, arXiv:2507.11538) evaluated 20 models from 10 to 500 keyword-inclusion instructions and uncovered three decay regimes: threshold decay in reasoning models (gemini-2.5-pro-preview: 100.0% at 10 → 84.8% at 250 → 68.9% at 500; o3 high: 100.0% → 97.8% → 62.8%), linear decay (claude-3.7-sonnet: 100.0% → 72.9% → 52.7%; claude-opus-4: 100.0% → 67.9% → 44.6%), and exponential collapse in fast small models (claude-3.5-haiku: 98.0% at 10 → 78.0% at 50 → 43.4% at 100 → 16.6% at 250 → 8.5% at 500\) (**measured**)  
62  
. Under cognitive load, omission errors outpaced modification errors by 4.4× to 31.7×, and primacy bias peaked around 150–200 rules (**measured**)  
62  
.  
![][image3]  
An important vintage caveat applies to IFScale: a May 2026 vendor replication by Arize (IFScale-2026) reported that 2026 frontier models pushed flat single-turn keyword capacity roughly tenfold—up to \~2,000 constraints before degrading to \~50% at 5,000 on GPT-5.5 (**reported** vendor benchmark)  
65  
. Yet three 2026 academic benchmarks demonstrate that this flat-keyword leap does *not* rescue nested formats, novel rulebooks, or large lookup tables. On *IFHierBench* (July 2026, depth-3 nested format trees akin to IOTA-1's line → statement → role → parenthesized clause hierarchy), even high-effort GPT-5.5 scored just **53.7%** and Claude Opus 4.6 **42.8%** prompt-level accuracy, ahead of Gemini-3-Flash (**33.2%**) and Gemma-4-26B (**19.8%**) (**measured**)  
66  
. On *CL-bench* (Dou et al., February 2026; 500 novel expert rule systems, 1,899 tasks), ten frontier models averaged only **17.2%** strict task completion, with top-scoring GPT-5.1 High at **23.7%** (**measured**; a secondary review attributes failures to \~55–66% context ignored, \~60–66% misused, and \~33–45% format errors, **reported**)  
68  
. Finally, Kutomanov (October–November 2026, arXiv:2610.36095, arXiv:2611.27404) measured controlled word-replacement rules—closely paralleling lookup against a code registry—and found gpt-4o-mini's 50%-accuracy capacity was just **36.6 rules** (95% CI 33.0–40.7), decaying logarithmically in rule count and *steepest on the last rules in the list* (**measured**)  
71  
.  
Large inline code and tool catalogs impose a double penalty: token bloat plus selection confusion. Gillespie & Perry (June 2026, arXiv:2606.17519) scaled enterprise routing from 51 to 584 tools across 10–110 agents and measured F1 falling **16–23 percentage points** (flat routing 58% → 42%; Sonnet \-20 pp from 66.3%; GPT-5.4 \-16 pp), with a degradation elbow at **40–60 agents (\~180+ tools)** (**measured**)  
6  
. Even an oracle retriever still lost 10 pp to semantic overlap among similar labels ("confusion gap"), whereas embedding shortlisting (k \= 20) recovered **\+10–11 pp** on synthetic queries (+10–17 pp on 1,435 production utterances) and cut routing misses from **31% to 10%** (**measured**; prior scaling studies cited therein reported 7%–85% drops across 49–741 tools, **reported**)  
6  
. Similarly, *RAG-MCP* (Gan & Sun, May 2025\) cut prompt tokens by **\>50%** while tripling tool-selection accuracy (**43.13% vs. 13.62%**; **measured**)  
75  
. Nor does listing a full closed vocabulary prevent code invention: on SNOMED CT ontology linking (arXiv:2611.18595, August 2026), frontier models (GPT-5.2, Claude Opus 4.6, Claude Sonnet) fabricated invalid codes on **20%–55%** of standard-prompt outputs (10.89%–19.34% micro-averaged without RAG; **measured**)  
77  
. For IOTA-1, dumping all 263 lowercase English concepts consumes an estimated **350–450 tokens** at the primer's tail (**inference**), injects near-synonym distractors, and crowds out behavioral rules while an external parser already validates codes deterministically. Replacing the 263-code list with \~32 high-frequency core codes (or workflow-shortlisted 20–40 code domain packs) preserves naming conventions while reclaiming \~350–400 tokens (**inference**).  
Shortening the primer also encounters an economic floor on Claude Opus 5.5. Anthropic specifies a **512-token minimum cacheable prefix** for Claude Opus 5.5 (**measured**; third-party technical analyses report the same 512-token floor for Sonnet 5.5 and Haiku 5.5 and note that prefixes below the floor silently skip caching without an API error, **reported**)  
1  
. Because Opus 5.5 cache reads cost **\$0.20/MTok** versus **\$4.00/MTok** uncached input (a 95% discount, breaking even on the second hit after the \$5/MTok 5-minute write; **measured**)  
1  
, an over-compressed 400-token primer across a 5-call conversation costs **\$8.00 per 1,000 conversations** (400 × 5 × \$4/MTok), whereas a cached 800-token primer costs only **\$4.64 per 1,000 conversations** (800 × \[\$5 \+ 4 × \$0.20\]/MTok; **measured** arithmetic from list prices)  
1  
. The optimal primer band is therefore **550–850 tokens** (**inference**).

### **2.4 Steering Pragmatic Behaviour Beyond Syntax**

Agents in the first IOTA-1 test exhibited syntactic competence alongside pragmatic drift: they attached \| id= re= to most lines, repeated ɩ1, defined single-use DEF aliases, and asked one question per turn despite rules permitting batching (**reported**). Four mechanisms explain and fix these failures.  
First, **prompt-style leakage overrides buried prose rules**. Anthropic's official prompting guidance warns that *"the formatting style used in your prompt might influence Claude's response style"* (**measured**)  
34  
. Including a JSON FORM section in an agent's system prompt teaches *parser authors*, not *speaking agents*: displaying JSON keys (id, re, v, reg) activates the model's strong pretraining prior for structured JSON envelopes, nudging it to emit \| id=... re=... on every line (**inference**). Likewise, if isolated single-line examples start with ɩ1 or include headers, surface pattern matching overrides a bullet in RULES asking agents to omit them (**inference**). Deleting JSON FORM and ensuring every turn ≥2 in the examples is a bare line aligns format priors with desired output (**inference**).  
Second, **combining positive surface defaults with sharp state-dependent triggers resolves the positive-vs-negative rule debate**. Two active lines of 2026 research pull in opposite directions. On the negation-fragility side, Anthropic advises telling models *"what to do instead of what not to do"* (**measured**)  
34  
; mechanistic work (arXiv:2605.03052, May 2026\) shows late-layer shortcuts overshadow middle-layer negation circuits and cites Mann et al. showing "not X" paradoxically increases X's accessibility (**measured**)  
81  
; IFEval++ (December 2025\) measured forbidden-word reliability (reliable@10) falling steeply from standard accuracy (**95.4% → 77.1%**, **94.4% → 66.7%**, **86.2% → 52.1%**; **measured**)  
83  
; and Elkins & Chun (January/July 2026, arXiv:2601.21433) found negated framings raised prohibited-action proxy endorsement by **\+16.7 pp** on US commercial models and **\+61.5 pp** on small open models (**measured**, noting the authors' caveat that their binary proxy over-counted genuine endorsement by 38.2%  
84  
). On the counter-evidence side, Zhang et al. (*Guardrails Beat Guidance*, arXiv:2604.11088, April/May 2026; 5,000+ SWE-bench Verified coding-agent runs) found that among 18 curated rules, **every individually beneficial rule (3/3) was a concrete negative constraint** ("do not refactor unrelated code"), whereas **every distorting rule (4/4) was a vague positive directive** ("follow code style", "handle edge cases") (**measured**; Cheng's March 2026 position paper similarly argues discrete constraints contract feasible outputs monotonically, **inference**)  
86  
. Synthesizing both findings for IOTA-1 means rejecting both bare prohibitions ("never emit id=") and vague platitudes ("be concise"): instead, state the **concrete default surface shape affirmatively** (*"End ordinary lines right after the last statement"*), pair it with a **narrow state-dependent exception** (*"add* \| id= *or* \| re= *only when referencing a non-adjacent earlier message"*), and reinforce it with bare-line demonstrations (**inference**).  
Third, **breaking chat-trained turn-taking requires imperative batching contracts and attention to hidden reasoning cost**. Human-facing post-training penalizes multi-question messages—interview-bot prompts even explicitly command models to *"never stack multiple questions into one reply"* (**measured** in 2026 dialogue benchmarks, where acknowledgments and restatements alone consumed 34.1% of bot turns  
89  
). However, multi-strategy dialogue research (arXiv:2604.17972, April 2026\) confirms that one-act-per-turn is a malleable default that shifts to multi-act ("All-in-One") utterances when demonstrations and contracts model multi-act sequences (**measured**)  
91  
. Upgrading IOTA-1's rule from permissive (*"you may ask several"*) to imperative (*"Batch every independent ASK, REQ, or INF this turn onto ONE line; fuse ACK with next act"*)—mirroring Anthropic's own parallel fan-out prompting pattern (**measured**)  
92  
—and making 100% of example turns multi-act directly overrides single-question inertia (**inference**). While Claude Opus 5.5's always-on adaptive thinking helps the agent plan a packed turn internally, Anthropic notes Opus 5.5 thinks *more* per turn than Opus 5 and recommends effort="low" for fast, well-specified subagents (**measured**)  
16  
, while Zeng (2026) found hidden reasoning tokens can inflate total generation cost by **up to 4×** (**measured**)  
22  
. Evaluating wire tokens without tracking billed thinking tokens therefore risks optimizing the smaller bill (**inference**).  
Fourth, **transport metadata belongs in the harness rather than the LLM prompt**. In an author-published December 2026 IETF Internet-Draft (*Agent Action Compression Protocol*, draft-mackay-aacp-04), Andrew Mackay reported that pipe-delimited typed packets cut coordination tokens by **22.9% (Claude)** to **23.7% (GPT-4o)** on a 4-hop payroll workflow and reduced total workflow cost by **18% (LangChain)** to **85% (Pydantic AI)** across 59 hops (**reported** author benchmark; note that the 18%–85% workflow savings largely reflect replacing coordination LLM calls with a deterministic rule-based encoder)  
95  
. Crucially, AACP achieved zero envelope non-determinism because software—not the LLM—emits framing metadata (aacp:1.1, routing IDs). Shifting IOTA-1's ɩ1, id=, re=, v=, and reg= headers to the transport layer eliminates 30–36% of wire waste structurally (**inference**).

### **2.5 Model Size Effects: 1B to 70B Open Models Versus Frontier Models**

A primer tuned solely on Claude Opus 5.5 will degrade unevenly across open-weight models from 1B to 70B because single-turn instruction benchmarks hide sharp capability cliffs in **multi-turn retention**, **negation handling**, and **rigid-format encoding**.  
![][image4]  
Benchmarks from 2024–2026 delineate three operational tiers for deploying IOTA-1 on open-weight models, alongside two structural multipliers (constrained decoding and small-model fine-tuning):

| Parameter Tier | Representative Benchmarks (2024–2026) | Key Failure Mode on IOTA-1 | Recommended IOTA-1 Deployment |
| :---- | :---- | :---- | :---- |
| **1B–3B Open** | IFEval: Qwen2.5-0.5B 29.5%–31.2%, Llama-3.2-1B 58.9%–59.5%, Llama-3.2-3B 77.0%–77.4% 98 ; StructEval: Phi-3-mini 40.8%, Phi-4-mini 57.0% 101 ; 1.5B relay drops 18–37 pts vs. strong tier (8.7× format spread) 22 ; NSI 0.64–0.86 84 | Severe syntax collapse, rigid-format encoding toll, 31.8% negation self-contradictions 85 , 61.8% IFEval++ drop (Qwen3-0.6B) 103 | **Never prompt-only.** Require CFG-constrained decoding (GBNF/llguidance) \+ lightweight LoRA SFT (**inference**) |
| **4B–14B Open** | StructEval: Qwen3-4B 67.0% (81.1% text conversion vs. o1-mini 81.8%) 101 ; IFEval: Llama-3.1-8B 80.4% 98 ; FollowBench: Llama-3.1-8B 51.5% (L1) → 8.3% (L5) 105 ; SysBench 5-turn SSR: Llama-3.1-8B 24.9%, Qwen2-7B 15.0% 7 | Strong single-turn syntax on 2025–2026 checkpoints, but rapid multi-turn decay and stacked-rule loss (**measured**) | Lean \~799-token positive-default primer \+ 2–3 batched turns max \+ CFG decoding or parser-retry guard (**inference**) |
| **27B–72B Open** | IFEval: Qwen3-32B 83.2% 106 , Llama-3.1-70B 87.5% 107 , Llama-3.3-70B 92.1% (**reported**) 108 ; SysBench SSR: Qwen2.5-72B 42.8%, Llama-3.1-70B 36.6% 7 ; StructEval: DeepSeek V4 Flash (284B/13B active) 78.3% 102 | Lower multi-turn ceiling than frontier models; format sensitivity persists on uncommon DSLs (note 2024 *FOFO* \~27–45 pp open-vs-closed gap 109 is partly outdated by 2026 MoEs, but *LLMStructBench* confirms prompting strategy still outweighs size 110 ) | **Practical open-weight floor for unconstrained prompting** using the lean primer, with external code validation (**inference**) |

Because IOTA-1 parses deterministically without an LLM, **constrained decoding and targeted SFT dramatically change the economics for ≤14B models**. On *JSONSchemaBench* (Geng et al., January 2025; 9,558 real-world schemas), grammar-constrained decoding guaranteed compliance, lifted downstream reasoning up to **\+4%** (GSM8K 80.1% → 83.8% on Guidance), and cut llama.cpp time-per-output-token from **15.40 ms to 6.37 ms** by fast-forwarding grammar-determined tokens (**measured**)  
111  
. Two nuances prevent over-reliance on grammar masks alone: first, an IJCAI 2026 study showed constrained decoding converts syntax fixes into semantic gains **70.5%** of the time on schema-aligned JSON/LaTeX but only **33.3%** on format-limited strings and **1.5%** on meaning-bound DSLs (SQL/PDDL) (**measured**)  
113  
; second, *STAGE* (June 2026, arXiv:2606.20072) showed synthetic structured-output SFT nearly doubled Qwen3-4B exact match (**38.03% → 74.27%**) and raised Llama-3.2-3B-Instruct by **\+48.37 pp** while running 2% faster than untrained models—avoiding the \~9% median latency overhead, 15% throughput drop, and 19 ms/schema compile step of serving-stack grammar masking (**measured**)  
114  
. Thus, for small open models, the lean primer teaches semantics and turn batching while GBNF/llguidance or compact LoRA SFT secures syntax (**inference**). Note that older 2023–2024 baselines (*FOFO*, *SysBench*) likely understate absolute 2026 open-weight accuracy, yet 2026 evaluations (*IFHierBench*, *LLMStructBench*, Zeng's 1.5B relay, and Elkins & Chun's NSI audit) confirm that the qualitative gap in nested syntax, multi-turn endurance, and negation stability persists (**measured**, **inference**).

## **3\. Evidence Table**

| Claim | Number / Quantitative Result | Source | Status |
| :---- | :---- | :---- | :---- |
| Hand-written IOTA-1 saves tokens vs. minified JSON and ties English | 64% fewer tokens than minified JSON; \~equal to concise English (25 msgs) | Project Brief R05 (2026-12-16) | reported |
| First Opus 5.5 self-play test: completion, literals, and validity | IOTA-1: 15/15 tasks, 0 altered literals, 65/84 (77.4%) valid, 5.60 lines/conv; English: 13/15 (2 setup failures) | Project Brief R05 & arithmetic audit 2 | reported / measured |
| First Opus 5.5 test: IOTA-1 wire-token deficit across 3 tasks | CI triage \+7.5% (228.8 vs. 212.8); Data handoff \+116.2% (272.0 vs. 125.8); Scheduling \+51.2% (214.4 vs. 141.8); mean \+48.9% (238.4 vs. 160.1) | Brief means 2 (arithmetic computed directly) | measured (from reported means) |
| First test root-cause token shares and o200k\_base pre-token costs | 30–36% headers/marker ( \| id=m1 re=m0 \= 7 pre-toks, \+35% on 20-tok line; ɩ1 \= 2 pre-toks, U+0269 is C9 A9); ISO datetime 2026-12-16T17:00Z \= 11 pre-toks (53% of scheduling) vs. 17:00Z \= 4 (-63.6%) | Project Brief R05, own Python o200k\_base regex audit & UTF-8 table 2 | reported / measured |
| Claude Opus 5.5 pricing, caching floor, and API behavior | \$4/\$20 MTok in/out; \$0.20/MTok cache read; **512-token** cache min; adaptive thinking always on; prefill & forced tool use return 400 | Anthropic official docs 1 | measured |
| Unambiguous rules beat minimum-coverage examples on formal tasks | \+17.1 pp pooled (Operator \+40.1 pp, Set \+31.9 pp, Noun-class \+20.8 pp, p \< 0.001); Combined vs. Rules \= \+1.2 pp (n.s.); instruct lift up to \+17.8 pp | Fu et al., Sep 2026 3 | measured (direction & \+17.8 pp) / reported (per-task LMM pp) |
| Prose grammar manuals lag parallel examples; code-format rules & structured typology win | Prose book vs. parallel sentences: \+0.7 chrF++ (kgv), \-0.3 (eng), \-4.0 (Nepali); typological table \+3% to \+8% on grammaticality; code-format rules \+8.8% recall | Aycock et al., ICLR 2025 4 ; GRULES, ACL 2025 5 | measured |
| Full BNF prepending fails alone; minimal grammars boost DSL accuracy | Full BNF alone: no gain (2023 vintage); RAG minimal grammars: \~+10 pp average execution accuracy on GeoQuery (Qwen-3.5 4B/9B, Gemma-3 27B) | Wang et al., NeurIPS 2023 28 ; Vella Zarb et al., EMNLP 2026 30 | measured |
| Optimal few-shot count is 3–5 diverse demos; many-shot degrades | Code translation Pass@1 peaks at 5–25 shots (61.8%) then collapses by 625; balanced 3-shot lifts QWK 0.215 → 0.363 (beats 4–5); per-tool demo lifts gpt-5.6-sol 43.1% → 91.0% | Oskooei et al., ICSE 2026 31 ; arXiv:2602.02360 32 ; arXiv:2612.03203 36 | measured |
| Raw negative examples cause imitation; diagnosed contrast helps | Raw negatives lower accuracy; CoRE diagnosed pairs lift WikiTQ \+1.7–5.1 pp & FinQA \+1.9–6.6 pp; "DO NOT" cuts catalog re-proposal by \-0.16 | CoRE 2025 48 ; Liang et al. 2025 49 ; Chen et al. 2026 50 | measured |
| Multi-turn conversations severely erode accuracy and rule retention | \-39% average drop across 15 LLMs (-15% aptitude, \+112% unreliability); Multi-IF Turn 1→3: GPT-4o 82.3% → 59.3%, Qwen2.5-7B 75.3% → 47.0% | Laban et al., ICLR 2026 37 ; VerIF / Multi-IF 40 | measured |
| Instruction load, context rot, and nesting degrade adherence | IFScale 2025 (500 rules): Gemini 2.5 Pro 68.9%, Opus 4 44.6%, Haiku 3.5 8.5%; IFScale-2026 ceiling \~2,000 (GPT-5.5, vendor); IFHierBench nested: GPT-5.5 53.7%, Opus 4.6 42.8%; CL-bench novel rules: 17.2% mean (23.7% max) | Jaroslawicz et al. 2025 62 ; Arize 2026 65 ; IFHierBench 2026 67 ; CL-bench 2026 69 | measured (IFScale-2026 reported) |
| Long catalogs/code lists cut recall and still allow hallucination | 51→584 tools drops F1 16–23 pp (elbow 40–60 agents); k=20 shortlisting recovers \+10–17 pp; RAG-MCP cuts tokens \>50% & lifts accuracy 13.62% → 43.13%; SNOMED invalid codes 20–55%; gpt-4o-mini word-map capacity \= 36.6 rules | Gillespie & Perry 2026 6 ; RAG-MCP 2025 75 ; SNOMED 2026 77 ; Kutomanov 2026 72 | measured |
| Concrete guardrails vs. negation fragility across model sizes | Coding agents (frontier): 3/3 helpful rules are negative guardrails, 4/4 distorting are vague positive directives; Negation audit: OSS endorsement flips 24% → 77% (NSI 0.64–0.86) vs. US commercial \+16.7 pp; IFEval++ forbidden words drop up to 34 pp | Zhang et al. 2026 87 ; Elkins & Chun 2026 84 ; IFEval++ 2025 83 | measured |
| Deterministic transport wrappers cut coordination overhead | AACP: \-22.9% (Claude) to \-23.7% (GPT-4o) tokens on 4-hop payroll; 18–85% workflow cost savings via deterministic encoder | Mackay, IETF draft-mackay-aacp-04 (Dec 2026\) 95 | reported (author benchmark) |
| Model scale (1B–70B vs. frontier) governs multi-turn & format stability | SysBench SSR: GPT-4o 54.4%, Qwen2.5-72B 42.8%, Llama-3.1-70B 36.6%, Llama-3.1-8B 24.9%, Qwen2-7B 15.0%; StructEval: Phi-3-mini 40.8%, Qwen3-4B 67.0%, GPT-4o 76.0%; 1.5B relay hop-6 drops 18–37 pts (8.7× format spread) | SysBench 2024 7 ; StructEval 2026 101 ; Zeng 2026 22 | measured |
| Constrained decoding & SFT multiply small-model format reliability | Guidance: GSM8K 80.1% → 83.8% & faster TPOT (6.37 vs. 15.40 ms); semantic lift 70.5% on JSON vs. 1.5% on meaning-bound DSLs; STAGE SFT lifts Qwen3-4B exact match 38.0% → 74.3% | JSONSchemaBench 2025 111 ; IJCAI 2026 113 ; STAGE 2026 114 | measured |
| Redesigned primer fits cache-safe 512–900 band & paired n=30 power | 788 pre-tokens, \~799 est. o200k\_base tokens (877 upper bound), \-53% vs. \~1,700; paired n=30 detects 14.4–18.7% token cuts & \+16–18 pp validity at 80% power (alpha \= 0.0167) | Own Python audit & statsmodels power analysis 2 | measured / inference |

## **4\. Recommendations for IOTA-1**

Recommendations are ranked by expected combined impact on **wire token efficiency**, **syntactic validity and exactness**, and **task success**.

### **Rank 1: Fix Primer Rule Defects and Express Syntax as a Compact Formal Grammar**

Audit the current primer line-by-line against the deterministic 1.0.0-alpha.2 parser, repair the misstated rule immediately, and replace the six prose bullets in LINE plus the one-line-per-act list with a 4-line formal grammar block and inline 13-act / 25-role lookup (\~156 tokens total; **measured**)  
2  
. Because 19 of 84 lines (22.6%) failed primarily from one misstated rule (**reported**), while unambiguous formal rules outperform examples by \+17.1 pp overall (up to \+40.1 pp on formal composition; **measured** / **reported**)  
3  
and code-formatted rules boost recall by \+8.8% over prose (**measured**)  
5  
, this change carries the highest validity leverage. *Expected effect*: raises Claude Opus 5.5 line validity from 77.4% to **≥95%** while preserving 100% literal exactness and trimming \~250–300 primer tokens (**inference**). *How to test*: lint every primer example through the alpha.2 parser before running Variant A (bug-fixed 1,700-token baseline) against the historical 77.4% rate to isolate the bug fix from structural edits.

### **Rank 2: Replace 9 Single-Line Examples and** JSON FORM **With 3 Complete Multi-Turn Batched Dialogues**

Delete JSON FORM from the agent primer (keeping it in developer documentation) and replace the nine isolated single lines with **three complete 3-to-4-turn dialogues** (10 lines total, \~357 tokens) spanning CI triage, data handoff, and scheduling. Every dialogue must open with ɩ1 HI on turn 1 only, start turn 2+ directly with an ACT word, emit zero \| headers, pack every independent ASK/REQ/INF onto one line, and fuse ACK with the next act (ACK report REQ ..., ACK report BYE report). This directly neutralizes prompt-style leakage (**measured** official guidance)  
34  
, addresses multi-turn constraint decay (-39% in Laban et al.  
37  
; 54.4% SSR on SysBench  
7  
), shifts chat-trained single-question habits to multi-act utterances (**measured**)  
91  
, and sits squarely in the optimal 3–5 example window (**measured**)  
31  
. *Expected effect*: strips most of the 30–36% header/marker tax and reduces mean conversation length from 5.60 turns to **2.5–3.5 turns**, projecting a **35%–50% cut in wire tokens** that pushes CI triage and scheduling below concise English and brings data handoff to parity or better (**inference**)  
2  
. *How to test*: compare Variant B against Variant A on optional-header rate, turn-2+ ɩ1 rate, mean turns/conversation, and mean acts/line.

### **Rank 3: Replace the 263-Code Registry Dump With \~32 Curated (or Workflow-Shortlisted) Core Codes**

Remove the full 263-code table (\~350–450 tokens) from the static primer and supply \~32 high-frequency core codes (\~44 tokens)—or dynamically inject a 20–40 code domain pack when the orchestrator knows the workflow—relying on the external deterministic validator for registry enforcement. Enterprise routing degrades 16–23 pp as catalogs scale past 40–60 agents, while k \= 20 shortlisting recovers \+10–17 pp (**measured**)  
6  
; RAG-MCP cuts tokens \>50% and triples accuracy (**measured**)  
75  
; lexical-rule recall falls fastest at the tail of long lists (**measured**)  
73  
; and even full closed-ontology prompts still allow 20%–55% invalid codes (**measured**)  
77  
. Keeping total primer length near **\~799 tokens** preserves Opus 5.5's 512-token prompt-caching floor (**measured**)  
1  
. *Expected effect*: cuts static primer length **53%** (\~1,700 → \~799 tokens; **measured**)  
2  
, lowers distractor load (Chroma Context Rot  
55  
), and frees attention for behavioral rules with manageable out-of-registry risk (**inference**). *How to test*: log in-registry code compliance rate on Variant B vs. Variant A; if out-of-registry codes exceed 5%, test dynamic 30-code workflow shortlists before expanding the static table.

### **Rank 4: Rewrite Behavioral Rules as Positive Defaults With Sharp State-Dependent Triggers**

Compress the nine numbered rules into **four crisp, non-overlapping behavioral rules** placed directly before the dialogues: (1) imperative batching and ACK fusion, (2) turn-1-only ɩ1 HI, (3) bare-line termination with a narrow non-adjacent back-reference trigger for \| id=/re=, and (4) DEF restricted to aliases reused ≥3 times that save tokens. This reconciles Anthropic's positive-framing advice  
34  
, small-model negation fragility (NSI 0.64–0.86  
84  
), and Zhang et al.'s evidence that concrete state-dependent guardrails beat vague directives  
87  
, while avoiding FollowBench-style stacked-rule dilution  
105  
. *Expected effect*: drives single-use DEF and habitual header emission near zero while keeping the primer portable to 8B–70B open models (**inference**). *How to test*: measure per-rule violation rates across Variants A, B, and C, specifically checking whether Variant C's two diagnosed WRONG → RIGHT pairs add incremental compliance or trigger copying.

### **Rank 5: Teach Contextual Time Shorthand in the Primer (and Add Compact Date-Times Before v1.0)**

Within 1.0.0-alpha.2 syntax, add one rule and demonstrate it in the scheduling dialogue: anchor the date once (for 2026-12-18) and emit bare UTC times (14:00Z..15:00Z, 15:30Z..16:30Z) on subsequent slots rather than repeating 11-token ISO datetimes. Under o200k\_base, bare time uses **4 pre-tokens vs. 11** for full ISO (**\-63.6%** per timestamp; **measured**), targeting the exact 53% scheduling token share (**reported**)  
2  
. Before 1.0.0, consider first-class date-elided or numeric-epoch timestamp literals in the parser. *Expected effect*: cuts scheduling wire tokens by an additional **\~25%–35%** without sacrificing exactness (**inference**). *How to test*: compare scheduling token totals and round-trip JSON datetime equivalence between Variants A and B.

### **Rank 6: Shift Transport Metadata to the Runtime Harness and Calibrate Thinking Effort**

For production agent runtimes, inject ɩ1, id=, re=, v=, and reg= deterministically at the transport layer (following AACP's wrapper pattern, which eliminated coordination non-determinism; **reported**)  
95  
, leaving the LLM to emit only semantic statements (**inference**). Concurrently, benchmark Claude Opus 5.5 at effort="low" versus effort="medium" while logging both wire tokens and billed hidden thinking tokens—since Anthropic recommends low effort for well-specified subagent turn-taking (**measured**)  
93  
and Zeng (2026) showed hidden thinking tokens can inflate total generation cost by up to **4×** (**measured**)  
22  
. *Expected effect*: guarantees 0% header/marker waste across all model tiers and ensures wire-token savings translate into real dollar savings (**inference**). *How to test*: run a 2×2 follow-up on the winning primer (low vs. medium effort; LLM-emitted vs. harness-injected framing) tracking total billed API cost, wire tokens, validity, and task success.

### **Rank 7: Pair the Lean Primer With CFG-Constrained Decoding (or LoRA SFT) for ≤14B Open Models**

Publish an official IOTA-1 GBNF/llguidance context-free grammar alongside the \~799-token primer for llama.cpp, vLLM/XGrammar, or Guidance deployments, and curate 1k–5k synthetic batched dialogues for optional 3B–8B LoRA fine-tuning. Constrained decoding guarantees syntax compliance and cuts llama.cpp decoding latency from 15.40 ms to 6.37 ms/token on Guidance (**measured**)  
112  
, while STAGE SFT lifted Qwen3-4B exact match from 38.0% to 74.3% without serving-stack masking overhead (**measured**)  
114  
. *Expected effect*: raises 4B–8B open-model syntax validity above 98% while preserving batched turn efficiency learned from the primer (**inference**). *How to test*: run the 30-conversation suite on Qwen3-8B and Llama-3.2-3B-Instruct with and without GBNF/Guidance decoding.

### **Evaluation Plan: Comparing Three Primer Variants (≤30 Conversations Each)**

Compare three primer variants in a **paired, task-stratified within-subject A/B/C experiment** on Claude Opus 5.5 (effort="medium" to match baseline, followed by an effort="low" sweep on the winner) using **30 conversations per variant** (90 IOTA-1 conversations total):

| Variant | Est. Primer Tokens (o200k\_base) | Changes vs. Current Primer | Primary Hypothesis |
| :---- | :---- | :---- | :---- |
| **A: Bug-Fixed Control** | \~1,700 | Current primer verbatim *except* fixing the misstated syntax rule (retains JSON FORM, 263 codes, 9 single lines, 9 rules). | Isolates the known bug fix from primer architecture redesign. |
| **B: Lean Positive-Dialogue (Recommended)** | **\~799** (788–877 range) | 4-line formal grammar, 4 positive-default rules, no JSON FORM, \~32 core codes, 3 complete batched dialogues (10 bare turn-2+ lines). | Cuts wire tokens ≥35%, lifts validity ≥95%, cuts turns/conv ≥30%, keeps 100% exactness and cache hits (\>512 tokens). |
| **C: Lean Dialogue \+ Contrastive Guardrails** | **\~859** | Identical to Variant B plus 2 diagnosed WRONG → RIGHT contrastive repairs (\~60 tokens) targeting headers and unbatched ASK turns. | Tests whether explicit diagnosed contrast further cuts behavioral slips or triggers copying/bloat. |

Construct 30 frozen scenarios—**10 CI triage, 10 data handoff, and 10 scheduling**—varying literal IDs, metrics, and ambiguity depth, including three scenarios per task that genuinely require a non-adjacent back-reference so \| id=/re= must occasionally be emitted (verifying agents did not learn blind suppression). Run all three variants on the identical 30 scenarios in randomized order with prompt caching enabled (cache\_read\_input\_tokens \> 0) and evaluate primary syntax validity *before* any parser-retry loop.  
Power analysis in statsmodels confirms this 30-conversation paired budget is well powered for the primary efficiency and syntax endpoints (**measured**)  
2  
:

1. **Wire tokens per conversation (primary)**: Across 30 paired scenarios with Bonferroni adjustment for all three pairwise contrasts (alpha \= 0.0167, two-sided, 80% power), minimum detectable effect size is dz \= 0.622 (vs. d \= 0.857 unpaired). At a 0.30 coefficient of variation and realistic within-scenario correlation r \= 0.50–0.70, this detects a **14.4%–18.7% token reduction** (13.7%–17.7% at alpha \= 0.025 for two variants vs. control)—comfortably below the 35%–50% cut targeted by Variants B and C (**measured**)  
2. 2  
3. .  
4. **Line-level syntactic validity (co-primary)**: At \~4.5 lines/conversation (\~135 lines/arm), accounting for within-conversation clustering (ICC \= 0.15–0.25, design effect 1.52–1.88, effective N \= 72–89), 80% power (alpha \= 0.0167) detects improvement from **77.4% to 93.8%–95.0%** (+16.4 to \+17.6 pp; analyze via conversation-clustered logistic regression or paired per-conversation validity rates; **measured**)  
5. 2  
6. .  
7. **Task success & literal exactness (non-inferiority gates)**: Because binary tests at n \= 30/arm only achieve 80% power for 25.7–35.3 pp drops (e.g., 95% → 69.3%; **measured**)  
8. 2  
9. , enforce deterministic gates: reject any variant altering \>0 literals or failing \>1 additional task relative to Variant A, and inspect every failure manually.  
10. **Telemetry & cost**: Log turns/conversation, acts/line, optional-header rate (ordinary vs. back-reference turns), turn-2+ ɩ1 rate, single-use DEF rate, in-registry code rate, and **total billed tokens including hidden Opus 5.5 thinking tokens**. Across \~450 cached Opus 5.5 API calls (90 conversations × \~5 turns), total run cost is estimated at **\$3–\$6** (**measured** projection from Anthropic pricing)  
11. 1  
12. .

## **5\. What Would Change These Recommendations**

1. **Out-of-registry code drift exceeds 5% under Variant B**: If dropping the 263-code list causes agents to invent plausible unregistered words (e.g., latency instead of time), switch from a static 32-code subset to **workflow-routed domain packs** (25–40 verified codes injected per task category), keeping total length ≤900 tokens.  
2. **IOTA-1 moves framing out-of-band or adds compact timestamps before v1.0**: Moving ɩ1, id=, re=, v=, and reg= permanently into the transport wrapper and supporting parser-native date-elided times removes Rules 2–3 from the primer, freeing \~150 tokens for extra domain codes or an error-recovery dialogue (ERR/CAN).  
3. **Variant C beats Variant B by ≥5 pp on behavioral rules without syntax leakage**: If Opus 5.5 still emits unnecessary headers or splits questions on \>10% of Variant B turns while Variant C's two diagnosed WRONG → RIGHT repairs cleanly fix them, adopt Variant C for frontier models while retaining positive-only Variant B for ≤8B open models.  
4. **Primary deployment shifts to 1B–8B open-weight models**: Prompt optimization alone cannot deliver \>98% validity or 5-turn stability at ≤8B scale; shift effort toward shipping an official IOTA-1 GBNF/llguidance grammar plus a small STAGE-style LoRA adapter (and ignore the 512-token Anthropic caching floor on self-hosted vLLM/llama.cpp stacks).  
5. **Hidden thinking tokens erase wire-token savings**: If effort="medium" consumes 500–1,000 hidden reasoning tokens per turn to craft terse 25-token IOTA-1 lines, total billed cost will exceed concise English; prioritize testing effort="low" or fast non-reasoning models paired with CFG decoding.  
6. **Multi-party (\>2 agents) or asynchronous queues dominate workloads**: In multi-agent or out-of-order channels, \| id= and \| re= are semantically mandatory rather than redundant; either invert Rule 3 for \>2 participants or move threading identifiers permanently into the transport envelope.

## **6\. Sources**

All URLs below were accessed on **2026-12-16**.

1. Anthropic — Introducing Claude Opus 5.5 (Sep 22, 2026): https\://www\.anthropic.com/claude-opus-5-5 (accessed 2026-12-16)  
2. 15  
3. Anthropic Platform Docs — Claude Opus 5.5 Overview, What's New & Migration Guide (Sep 2026): https\://platform.claude.com/docs/en/models/opus-5-5/overview, https\://platform.claude.com/docs/en/models/opus-5-5/whats-new-opus-5-5, https\://platform.claude.com/docs/en/models/opus-5-5/migration-guide (accessed 2026-12-16)  
4. 1  
5. Anthropic Platform Docs — Prompting Guides (Best Practices, Opus 4.8, Opus 5, Opus 5.5, Fable 5.2) & Prompt Caching (2026): https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/claude-prompting-best-practices, https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-opus-4-8, https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-opus-5, https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-opus-5-5, https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-fable-5-2, https\://platform.claude.com/docs/en/build-with-claude/prompt-caching (accessed 2026-12-16)  
6. 34  
7. Anthropic Engineering — Effective Context Engineering for AI Agents (Sep 2025): https\://www\.anthropic.com/research/effective-context-engineering-for-ai-agents (accessed 2026-12-16)  
8. 117  
9. TensorMesh & TrueFoundry — Third-Party Analyses of Claude Prompt Caching Thresholds (2026): https\://tensormesh.ai/learn/anthropic-prompt-caching-pricing/ and https\://www\.truefoundry.com/blog/claude-prompt-caching-cost-math (accessed 2026-12-16)  
10. 79  
11. Google AI Studio Docs — Prompting Strategies (2026): https\://aistudio.google.com/docs/prompting-strategies (accessed 2026-12-16)  
12. 35  
13. OpenAI — tiktoken Repository & o200k\_base Specification (openai\_public.py, 2024–2026): https\://github.com/openai/tiktoken and https\://github.com/openai/tiktoken/blob/main/tiktoken\_ext/openai\_public.py (accessed 2026-12-16)  
14. 14  
15. JustAnIota.com / ɩ.com Workbench Surfaces (2026): https\://xn--8na.com/, https\://teleodynamic.com/ecosystem-overlay/, https\://embeddedsemantics.com/about (accessed 2026-12-16)  
16. 9  
17. Wang et al. (NeurIPS 2023\) — Grammar Prompting for Domain-Specific Language Generation: https\://arxiv.org/abs/2305.19234 and https\://proceedings.neurips.cc/paper\_files/paper/2023/file/cd40d0d65bfebb894ccc9ea822b47fa8-Paper-Conference.pdf (accessed 2026-12-16)  
18. 27  
19. Vella Zarb, Parks & Kipouros (EMNLP 2026\) — Minimal Grammars as Supervision for DSL Generation: https\://aclanthology.org/2026.emnlp-main.1435.pdf (accessed 2026-12-16)  
20. 30  
21. Fu, Cho, Lee & Kim (Sep 2026\) — LLMs Learn Better In-Context from Rules than from Examples (primary \+ secondary LMM readout): https\://arxiv.org/abs/2609.03213 and https\://medium.com/@gene.rastignac8/rules-vs-examples-for-in-context-learning-across-5-task-types-0fa8db747095 (accessed 2026-12-16)  
22. 3  
23. Tanzer et al. (2023/ICLR 2024\) — MTOB: https\://arxiv.org/pdf/2309.16575 (accessed 2026-12-16)  
24. 25  
25. Aycock et al. (ICLR 2025\) — Can LLMs Really Learn to Translate a Low-Resource Language from One Grammar Book?: https\://arxiv.org/html/2409.19151v1 and https\://arxiv.org/pdf/2409.19151 (accessed 2026-12-16)  
26. 4  
27. GRULES (ACL 2025\) — Grammar Rules in Code Format: https\://aclanthology.org/2025.acl-long.202.pdf (accessed 2026-12-16)  
28. 5  
29. Oskooei et al. (ICSE 2026\) — When Many-Shot Prompting Fails: https\://arxiv.org/abs/2510.16809 (accessed 2026-12-16)  
30. 31  
31. Balanced 3-Shot ICL Study (Feb 2026\) & Tool-Documentation Few-Shot Study (Dec 2026): https\://arxiv.org/html/2602.02360v1 and https\://arxiv.org/html/2612.03203v1 (accessed 2026-12-16)  
32. 32  
33. SambaNova Engineering — Many-Shot Prompting Guide (vendor study): https\://sambanova.ai/blog/many-shot-prompting-a-practical-guide-to-icl (accessed 2026-12-16)  
34. 33  
35. Gao & Das (AAAI 2024\) — Contrastive ICL & Contrastive Prompting (2024): https\://ojs.aaai.org/index.php/AAAI/article/view/29760/31308 and https\://arxiv.org/html/2403.08211v3 (accessed 2026-12-16)  
36. 46  
37. CoRE (Jun 2025), Liang et al. (Jul 2025\) & Chen et al. (Oct 2026\) — Negative Demonstrations & Re-Proposal: https\://arxiv.org/html/2506.00842v2, https\://arxiv.org/html/2507.23211v1, https\://arxiv.org/html/2610.15738v1 (accessed 2026-12-16)  
38. 48  
39. Laban et al. (Microsoft Research, ICLR 2026\) — LLMs Get Lost in Multi-Turn Conversation: https\://arxiv.org/abs/2505.06120 and https\://openreview.net/forum?id=VKGTGGcwl6 (accessed 2026-12-16)  
40. 37  
41. He et al. (Oct 2024\) — Multi-IF, VerIF (2025), Qin et al. (2025), Multi-Strategy Utterances (Apr 2026\) & Interview Bot Protocol (Aug 2026): https\://arxiv.org/abs/2410.15553, https\://www\.researchgate.net/publication/392597809\_VerIF\_Verification\_Engineering\_for\_Reinforcement\_Learning\_in\_Instruction\_Following, https\://www\.scribd.com/document/1067207496/VERIF-Verification-Engineering-for-Reinforcement-Learning-in-Instruction-Following, https\://openreview.net/forum?id=ewRkjUX4SY, https\://arxiv.org/html/2604.17972v1, https\://arxiv.org/html/2608.10412v1 (accessed 2026-12-16)  
42. 42  
43. Jaroslawicz et al. (Jul 2025\) — IFScale & Arize IFScale-2026 Replication (May 2026): https\://arxiv.org/abs/2507.11538, https\://distylai.github.io/, https\://arize.com/blog/llm-instruction-following-benchmark-2026/ (accessed 2026-12-16)  
44. 63  
45. Levy et al. (ACL 2024), Chroma Context Rot (Jul 2025\) & Liu et al. Lost in the Middle (TACL 2024): https\://arxiv.org/html/2402.14848v2, https\://www\.trychroma.com/research/context-rot, https\://arxiv.org/abs/2307.03172 (accessed 2026-12-16)  
46. 55  
47. IFHierBench (Jul 2026), CL-bench (Feb 2026\) & Kutomanov Instruction Capacity (Oct–Nov 2026): https\://arxiv.org/html/2607.27912v1, https\://arxiv.org/abs/2602.03587, https\://arxiv.org/abs/2610.36095, https\://arxiv.org/pdf/2611.27404, https\://huggingface.co/datasets/kutomanovhennadii/iec-gpt-4o-mini-2024-07-18 (accessed 2026-12-16)  
48. 66  
49. Gillespie & Perry (Jun 2026), RAG-MCP (May 2025\) & SNOMED CT Hallucination Audit (Aug 2026): https\://arxiv.org/html/2606.17519v1, https\://arxiv.org/abs/2505.03275, https\://arxiv.org/html/2611.18595v1 (accessed 2026-12-16)  
50. 6  
51. Zhang et al. Guardrails Beat Guidance (Apr/May 2026), Cheng Via Negativa (Mar 2026), Elkins & Chun (Jan/Jul 2026), Mechanistic Negation (May 2026\) & IFEval++ (Dec 2025): https\://arxiv.org/abs/2604.11088, https\://arxiv.org/html/2603.16417v1, https\://arxiv.org/html/2601.21433, https\://arxiv.org/html/2605.03052v2, https\://arxiv.org/pdf/2512.14754 (accessed 2026-12-16)  
52. 81  
53. Mackay — Agent Action Compression Protocol (draft-mackay-aacp-04, Dec 13, 2026): https\://www\.ietf.org/archive/id/draft-mackay-aacp-04.html and https\://aacp.dev/blog/i-tested-aacp-against-four-agent-frameworks (accessed 2026-12-16)  
54. 96  
55. SysBench (Oct 2024), FollowBench (ACL 2024), FOFO (ACL 2024), StructEval (TMLR Jan 2026), LLMStructBench (Feb 2026\) & Zeng Multi-Hop Relays (Sep 2026): https\://arxiv.org/pdf/2408.10943, https\://aclanthology.org/2024.acl-long.257.pdf, https\://arxiv.org/html/2505.18011v1, https\://arxiv.org/abs/2402.18667, https\://arxiv.org/abs/2505.20139, https\://structeval.github.io/, https\://arxiv.org/abs/2602.14743, https\://arxiv.org/abs/2607.09678 (accessed 2026-12-16)  
56. 7  
57. JSONSchemaBench (Jan 2025), IJCAI 2026 Constrained Decoding Task Patterns & STAGE SFT (Jun 2026): https\://arxiv.org/abs/2501.10868, https\://www\.beri.net/article/structured-output-engines-buyers-guide-llguidance-xgrammar-outlines-schema-validation, https\://ijcai.org/proceedings/2026/267, https\://arxiv.org/html/2606.20072v2 (accessed 2026-12-16)  
58. 112  
59. Open-Weight Model Cards & Technical Reports (Llama 3.1/3.2/3.3, Qwen 2.5/3) & UTF-8 Table (U+0269): https\://huggingface.co/blog/llama32, https\://benchlm.ai/models/llama-3-1-70b, https\://benchlm.ai/models/qwen3-32b, https\://arxiv.org/html/2412.15115v2, https\://arxiv.org/html/2505.09388v1, https\://www\.charset.org/utf-8 (accessed 2026-12-16)  
60. 20

## **Appendix: Proposed Primer Outline**

### **Token Budget Allocation and Cache-Safety Verification**

The proposed Variant B primer targets **\~799 estimated** o200k\_base **tokens**—a **53% reduction** from the current \~1,700-token primer—fitting squarely inside the **512–900 token optimal band** (above Claude Opus 5.5's 512-token prompt-caching floor and below the 900-token ceiling even under a \+10% subword-split buffer; **measured** via o200k\_base pre-tokenization audit)  
1  
.

| Section | Purpose & Design Rationale | Pre-Token Lower Bound | Est. o200k\_base Tokens | Conservative Upper Bound (+10% Margin) | Share of Primer |
| :---- | :---- | :---- | :---- | :---- | :---- |
| **1\. Syntax & Line Shape** | Compact 4-line formal line/statement spec \+ parenthesized clause rule (replaces 6 prose bullets & JSON FORM) | 78 | **79** | 87 | 9.9% |
| **2\. Acts (13) & Roles (25)** | Complete, zero-ambiguity closed sets of all 13 act words and 25 reserved roles in code-table notation | 77 | **77** | 85 | 9.6% |
| **3\. Values & Exactness** | Value kinds, \# identifier escaping, literal byte-preservation, and contextual bare-time/date inheritance | 136 | **136** | 150 | 17.0% |
| **4\. Behavioral Rules (4)** | Imperative batching \+ ACK fusion, turn-1-only ɩ1, bare-line default with back-reference trigger, strict DEF ≥3x | 103 | **106** | 116 | 13.3% |
| **5\. Multi-Turn Dialogues (3)** | 3 complete 3-to-4-turn dialogues (CI triage, data handoff, scheduling; 10 lines; 100% batched, bare turn 2+) | 350 | **357** | 391 | 44.7% |
| **6\. Curated Core Codes (\~32)** | \~32 high-frequency or workflow-shortlisted verified codes (replaces \~350–450-token 263-code dump) | 44 | **44** | 48 | 5.5% |
| **Total (Variant B)** | **53% shorter than \~1,700-token baseline; safely in \[512, 900\]** | **788** | **799** | **877** | **100.0%** |
| *Optional Add-On (Variant C)* | *2 diagnosed* WRONG → RIGHT *contrastive repairs (\~60 tokens)* | *\~58* | ***\~60*** | *\~66* | *Total \~859* |

*Method note*: Lower bounds equal exact chunk counts under our Python implementation of OpenAI's 7-branch o200k\_base pre-tokenization regex (tiktoken\_ext/openai\_public.py); estimates adjust for multi-byte UTF-8 (ɩ \= 2 bytes) and long/non-alphabetic tokens; upper bounds add a \+10% subword-split buffer  
2  
. Section 5 adds \+12 tokens to the 338/345/378 baseline audit  
2  
so every HI, ACK, REJ, ACC, and BYE statement carries an explicit concept head, and Rule 1 in Section 4 is tightened by 3 filler words to hold its exact 103/106/116 budget while illustrating headed ACK/BYE fusion.  
![][image5]

### **Proposed Variant B Primer Text (\~799 Est.** o200k\_base **Tokens)**

*Pre-deployment checks*: (1) Only five registry codes (run, test, fail, report, meeting) appear in the brief; replace the illustrative heads (export, owner, log, schema, slot, conflict) and populate \<codes\> with \~32 verified codes from the live 1.0.0-alpha.2 263-code registry (matching the 44-token budget audited on 32 single-word codes  
2  
). (2) Validate all 10 example lines through the deterministic alpha.2 parser before executing Variant B, and confirm whether HI, ACK, and BYE require explicit heads (included conservatively below).

```xml
<format>
Reply with ONE valid IOTA-1 line per turn and no prose.
Line: [ɩ1 ]STMT [STMT ...] [| key=val ...]
STMT: ACT head [object] [role val ...] [k=v ...] [+flag ...]
Parentheses group a nested clause after a role, e.g. because (time of payment-gateway is 812ms max 500ms).
</format>

<grammar>
ACTS: HI open | BYE close | ACK ack | DONE done | ERR error | ASK query | REQ request | INF report | PRO propose | ACC accept | REJ reject | CAN cancel | DEF alias (>=3 uses)
ROLES: of is by to from in at with via as for about if because before after due eta n max min per prog pri conf
</grammar>

<values>
Codes: lowercase registry concepts (run, test, fail, report, meeting).
IDs: release-2.4, PR-1187; prefix # when lowercase or code-like (#test_token_refresh, #orders_q4).
Literals: numbers (214), quantities (812ms, 6.8%, 23.45eur), ranges (a..b), lists (#a,#b), quotes ("free text"). Copy literals byte-for-byte.
Times: write bare time (17:00Z) or date (2026-12-18) if the other part is already shared; write full ISO only when both are new.
</values>

<rules>
1. Batch independent ASK, REQ, or INF this turn onto ONE line; fuse ACK with next act (ACK report REQ ..., ACK report BYE report).
2. Write ɩ1 HI on turn 1 only; start every later turn directly with an ACT word.
3. End ordinary lines right after the last statement; add | id= or | re= only when referencing a non-adjacent earlier message.
4. Use DEF only if the alias is reused >=3 times and saves tokens.
</rules>

<examples>
<ex task="ci">
A: ɩ1 HI test REQ run test in release-2.4 REQ report fail to me due 17:00Z
B: DONE test in release-2.4 n 214 INF fail is #test_checkout_total,#test_token_refresh INF fail of #test_token_refresh because (time of payment-gateway is 812ms max 500ms)
A: ACK report REQ run #test_token_refresh timeout=1000ms ASK owner of #test_checkout_total ASK log of #test_checkout_total
B: DONE run #test_token_refresh INF owner is #svc_billing INF log is "0.01eur diff" BYE test
</ex>
<ex task="handoff">
A: ɩ1 HI report REQ export #orders_q4 as csv ASK n of #orders_q4 ASK schema of #orders_q4
B: DONE export #orders_q4 via #s3_orders_q4.csv INF n is 18420 INF schema is "id,ts,amt_eur"
A: ACK report BYE report
</ex>
<ex task="schedule">
A: ɩ1 HI meeting PRO meeting about release-2.4 for 2026-12-18 at 14:00Z..15:00Z with #eng_core ASK slot of #eng_core
B: REJ meeting at 14:00Z..15:00Z because (conflict with #ops_review) PRO meeting at 15:30Z..16:30Z
A: ACC meeting at 15:30Z..16:30Z BYE meeting
</ex>
</examples>

<codes>
Common codes (populate with ~32 verified alpha.2 codes):
run test fail report meeting [plus ~27 top-frequency or workflow-shortlisted verified registry codes]
</codes>
```

### **Optional Contrastive Add-On Block for Variant C (\~60 Est.** o200k\_base **Tokens)**

Append immediately after \</examples\> in Variant C only to measure whether two diagnosed error-to-repair pairs further lower header and turn-splitting slips without inducing negative-example copying:

```xml
<repairs>
Avoid redundant headers on ordinary turns:
WRONG: DONE test in release-2.4 | id=m2 re=m1
RIGHT: DONE test in release-2.4
Avoid splitting independent queries across turns:
WRONG: ASK n of #orders_q4  [waiting before asking schema]
RIGHT: ASK n of #orders_q4 ASK schema of #orders_q4
</repairs>
```

#### **Works cited**

1. Claude Opus 5.5 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/models/opus-5-5/overview](https://platform.claude.com/docs/en/models/opus-5-5/overview)  
2. unknown\_url  
3. LLMs Learn Better In-Context from Rules than from Examples \- arXiv, [https\://arxiv.org/html/2609.03213v1](https://arxiv.org/html/2609.03213v1)  
4. Can LLMs Really Learn to Translate a Low-Resource Language, [https\://arxiv.org/html/2409.19151v1](https://arxiv.org/html/2409.19151v1)  
5. Read it in Two Steps: Translating Extremely Low-Resource, [https\://aclanthology.org/2025.acl-long.202.pdf](https://aclanthology.org/2025.acl-long.202.pdf)  
6. Scaling Enterprise Agent Routing: Degradation, Diagnosis ... \- arXiv, [https\://arxiv.org/html/2606.17519v1](https://arxiv.org/html/2606.17519v1)  
7. arXiv:2408.10943v2 \[cs.CL\] 22 Oct 2024, [https\://arxiv.org/pdf/2408.10943](https://arxiv.org/pdf/2408.10943)  
8. SysBench: Can Large Language Models Follow System Messages?, [https\://arxiv.org/html/2408.10943v1](https://arxiv.org/html/2408.10943v1)  
9. Ecosystem Overlay \- Teleodynamic AI, [https\://teleodynamic.com/ecosystem-overlay/](https://teleodynamic.com/ecosystem-overlay/)  
10. JustAnIota Compact AI Messaging: ɩ.com, [https\://xn--8na.com/](https://xn--8na.com/)  
11. About Embedded Semantics, [https\://embeddedsemantics.com/about](https://embeddedsemantics.com/about)  
12. Tiktoken/data/README.md at main \- GitHub, [https\://github.com/tryAGI/Tiktoken/blob/main/data/README.md](https://github.com/tryAGI/Tiktoken/blob/main/data/README.md)  
13. tiktoken::encoding \- Rust \- Docs.rs, [https\://docs.rs/tiktoken/latest/tiktoken/encoding/index.html](https://docs.rs/tiktoken/latest/tiktoken/encoding/index.html)  
14. tiktoken/tiktoken\_ext/openai\_public.py at main \- GitHub, [https\://github.com/openai/tiktoken/blob/main/tiktoken\_ext/openai\_public.py](https://github.com/openai/tiktoken/blob/main/tiktoken_ext/openai_public.py)  
15. Introducing Claude Opus 5.5 \- Anthropic, [https\://www\.anthropic.com/claude-opus-5-5](https://www.anthropic.com/claude-opus-5-5)  
16. What's new in Claude Opus 5.5, [https\://platform.claude.com/docs/en/models/opus-5-5/whats-new-opus-5-5](https://platform.claude.com/docs/en/models/opus-5-5/whats-new-opus-5-5)  
17. Claude Opus 5.5 migration guide, [https\://platform.claude.com/docs/en/models/opus-5-5/migration-guide](https://platform.claude.com/docs/en/models/opus-5-5/migration-guide)  
18. 终极指南：o200k\_base编码技术如何重新定义AI文本处理效率边界, [https\://blog.csdn.net/gitblog\_01047/article/details/153097996](https://blog.csdn.net/gitblog_01047/article/details/153097996)  
19. Regex Began as Neural Network Theory \- LSRX, [https\://lsrx.net/blog/regex-and-neural-networks](https://lsrx.net/blog/regex-and-neural-networks)  
20. UTF-8 code page \- Charset Tools, [https\://www\.charset.org/utf-8](https://www.charset.org/utf-8)  
21. Model Capability Governs Message-Format Effects in Multi-Hop, [https\://arxiv.org/abs/2607.09678](https://arxiv.org/abs/2607.09678)  
22. Model Capability Governs Message-Format Effects in Multi-Hop, [https\://arxiv.org/pdf/2607.09678](https://arxiv.org/pdf/2607.09678)  
23. LLMs Learn Better In-Context from Rules than from Examples \- arXiv, [https\://arxiv.org/pdf/2609.03213](https://arxiv.org/pdf/2609.03213)  
24. Rules vs Examples for In-Context Learning Across 5 Task Types, [https\://medium.com/@gene.rastignac8/rules-vs-examples-for-in-context-learning-across-5-task-types-0fa8db747095](https://medium.com/@gene.rastignac8/rules-vs-examples-for-in-context-learning-across-5-task-types-0fa8db747095)  
25. arXiv:2309.16575v2 \[cs.CL\] 9 Feb 2024, [https\://arxiv.org/pdf/2309.16575](https://arxiv.org/pdf/2309.16575)  
26. can llms really learn to translate a low- resource language ... \- arXiv, [https\://arxiv.org/pdf/2409.19151](https://arxiv.org/pdf/2409.19151)  
27. Grammar Prompting for Domain-Specific Language Generation with, [https\://www\.researchgate.net/publication/371163105\_Grammar\_Prompting\_for\_Domain-Specific\_Language\_Generation\_with\_Large\_Language\_Models](https://www.researchgate.net/publication/371163105_Grammar_Prompting_for_Domain-Specific_Language_Generation_with_Large_Language_Models)  
28. Grammar Prompting for Domain-Specific Language Generation with, [https\://proceedings.neurips.cc/paper\_files/paper/2023/file/cd40d0d65bfebb894ccc9ea822b47fa8-Paper-Conference.pdf](https://proceedings.neurips.cc/paper_files/paper/2023/file/cd40d0d65bfebb894ccc9ea822b47fa8-Paper-Conference.pdf)  
29. Grammar Prompting for Domain-Specific Language Generation with, [https\://arxiv.org/pdf/2305.19234](https://arxiv.org/pdf/2305.19234)  
30. Minimal Grammars as Supervision for DSL Generation, [https\://aclanthology.org/2026.emnlp-main.1435.pdf](https://aclanthology.org/2026.emnlp-main.1435.pdf)  
31. When Many-Shot Prompting Fails: An Empirical Study of LLM Code, [https\://arxiv.org/html/2510.16809v2](https://arxiv.org/html/2510.16809v2)  
32. Automated Multiple Mini Interview (MMI) Scoring \- arXiv, [https\://arxiv.org/html/2602.02360v1](https://arxiv.org/html/2602.02360v1)  
33. Many-Shot Prompting: A Practical Guide to In-Context Learning at, [https\://sambanova.ai/blog/many-shot-prompting-a-practical-guide-to-icl](https://sambanova.ai/blog/many-shot-prompting-a-practical-guide-to-icl)  
34. Prompting best practices \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/claude-prompting-best-practices](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/claude-prompting-best-practices)  
35. Prompt design strategies \- Gemini API \| Google AI Studio, [https\://aistudio.google.com/docs/prompting-strategies](https://aistudio.google.com/docs/prompting-strategies)  
36. On Tool Use and Selection Under Ambiguity, [https\://arxiv.org/html/2612.03203v1](https://arxiv.org/html/2612.03203v1)  
37. \[2505.06120\] LLMs Get Lost In Multi-Turn Conversation \- arXiv, [https\://arxiv.org/abs/2505.06120](https://arxiv.org/abs/2505.06120)  
38. LLMs Get Lost In Multi-Turn Conversation \- OpenReview, [https\://openreview.net/forum?id=VKGTGGcwl6](https://openreview.net/forum?id=VKGTGGcwl6)  
39. LLMs Get Lost In Multi-Turn Conversation \- arXiv, [https\://arxiv.org/pdf/2505.06120](https://arxiv.org/pdf/2505.06120)  
40. Multi-IF: Benchmarking LLMs on Multi-Turn and Multilingual ... \- arXiv, [https\://arxiv.org/html/2410.15553v2](https://arxiv.org/html/2410.15553v2)  
41. Why Adding More Rules to Your Prompt Makes AI Ignore Half of Them, [https\://modello.fyi/blog/curse-of-instructions-prompt-overload-explained](https://modello.fyi/blog/curse-of-instructions-prompt-overload-explained)  
42. VERIF \- Verification Engineering For Reinforcement Learning in, [https\://www\.scribd.com/document/1067207496/VERIF-Verification-Engineering-for-Reinforcement-Learning-in-Instruction-Following](https://www.scribd.com/document/1067207496/VERIF-Verification-Engineering-for-Reinforcement-Learning-in-Instruction-Following)  
43. Prompt Rules vs. Rust Hooks: Latency & Compliance Study \| HQ, [https\://hqforwork.com/blog/prompt-only-vs-deterministic-hook-latency-and-compliance-study](https://hqforwork.com/blog/prompt-only-vs-deterministic-hook-latency-and-compliance-study)  
44. Rethinking Few-Shot Prompting for Chat Language Model, [https\://openreview.net/forum?id=ewRkjUX4SY](https://openreview.net/forum?id=ewRkjUX4SY)  
45. ‪Duanyu Feng‬ \- ‪Google 学术搜索‬, [https\://scholar.google.com/citations?user=aRXvKmwAAAAJ\&hl=zh-CN](https://scholar.google.com/citations?user=aRXvKmwAAAAJ&hl=zh-CN)  
46. Customizing Language Model Responses with Contrastive In, [https\://ojs.aaai.org/index.php/AAAI/article/view/29760/31308](https://ojs.aaai.org/index.php/AAAI/article/view/29760/31308)  
47. Large Language Models are Contrastive Reasoners \- arXiv, [https\://arxiv.org/html/2403.08211v3](https://arxiv.org/html/2403.08211v3)  
48. Contrastive Retrieval-Augmented Generation on Experience \- arXiv, [https\://arxiv.org/html/2506.00842v2](https://arxiv.org/html/2506.00842v2)  
49. Enhancing Few-Shot In-Context Learning by Leveraging Negative, [https\://arxiv.org/html/2507.23211v1](https://arxiv.org/html/2507.23211v1)  
50. Visible but Not Avoided: State-Dependent Re-Proposal of Rejected, [https\://arxiv.org/pdf/2610.15738](https://arxiv.org/pdf/2610.15738)  
51. Visible but Not Avoided: State-Dependent Re-Proposal of Rejected, [https\://arxiv.org/html/2610.15738v1](https://arxiv.org/html/2610.15738v1)  
52. Research \- Skillsaw: Advanced Linter for Agent Context, [https\://skillsaw.org/research/](https://skillsaw.org/research/)  
53. LLM evaluation \- wikillm, [https\://wikillm.com/concepts/llm-evaluation](https://wikillm.com/concepts/llm-evaluation)  
54. Context Rot and Compaction Survival Benchmark (50 Turns) \| HQ, [https\://hqforwork.com/blog/context-rot-and-compaction-survival-benchmark](https://hqforwork.com/blog/context-rot-and-compaction-survival-benchmark)  
55. Context Rot: How Increasing Input Tokens Impacts LLM Performance, [https\://www\.trychroma.com/research/context-rot](https://www.trychroma.com/research/context-rot)  
56. Context Rot: Why LLMs Degrade as Context Grows (Complete Guide), [https\://www\.morphllm.com/context-rot](https://www.morphllm.com/context-rot)  
57. Context Rot in LLMs: RAG vs Long Context in 2026 \| Glasp, [https\://glasp.co/articles/context-rot-rag-long-context-hybrid](https://glasp.co/articles/context-rot-rag-long-context-hybrid)  
58. What Is Context Rot? Why LLM Accuracy Drops as Context Grows, [https\://resources.rework.com/libraries/ai-terms/what-is-context-rot](https://resources.rework.com/libraries/ai-terms/what-is-context-rot)  
59. Working Memory in LLMs: Context Window Deep Dive \- Atlan, [https\://atlan.com/know/working-memory-llms/](https://atlan.com/know/working-memory-llms/)  
60. RAG vs. Long Context: Lost in the Middle & Prompt Caching \| MLQ.ai, [https\://mlq.ai/academy/retrieval-search-and-memory-systems/rag-vs-long-context-and-lost-in-the-middle/](https://mlq.ai/academy/retrieval-search-and-memory-systems/rag-vs-long-context-and-lost-in-the-middle/)  
61. Lost in the Middle: How Language Models Use Long Contexts \- arXiv, [https\://arxiv.org/abs/2307.03172](https://arxiv.org/abs/2307.03172)  
62. How Many Instructions Can LLMs Follow at Once? \- arXiv, [https\://arxiv.org/html/2507.11538v1](https://arxiv.org/html/2507.11538v1)  
63. IFScale: Instruction Following at Scale, [https\://distylai.github.io/](https://distylai.github.io/)  
64. How Many Instructions Can LLMs Follow at Once? \- Cahit Barkin Ozer, [https\://cbarkinozer.medium.com/how-many-instructions-can-llms-follow-at-once-e17e3d14f185](https://cbarkinozer.medium.com/how-many-instructions-can-llms-follow-at-once-e17e3d14f185)  
65. Models got an order of magnitude better at following instructions in, [https\://arize.com/blog/llm-instruction-following-benchmark-2026/](https://arize.com/blog/llm-instruction-following-benchmark-2026/)  
66. IFHierBench: Hierarchical Instruction Following for Large Language, [https\://arxiv.org/html/2607.27912v1](https://arxiv.org/html/2607.27912v1)  
67. IFHierBench: Hierarchical Instruction Following for Large Language, [https\://arxiv.org/pdf/2607.27912](https://arxiv.org/pdf/2607.27912)  
68. CL-Bench Says Frontier Models Struggle With Context Learning, [https\://www\.ottotheagent.com/tech-blog-posts/cl-bench-says-frontier-models-struggle-with-context-learning](https://www.ottotheagent.com/tech-blog-posts/cl-bench-says-frontier-models-struggle-with-context-learning)  
69. (PDF) CL-bench: A Benchmark for Context Learning \- ResearchGate, [https\://www\.researchgate.net/publication/400415422\_CL-bench\_A\_Benchmark\_for\_Context\_Learning](https://www.researchgate.net/publication/400415422_CL-bench_A_Benchmark_for_Context_Learning)  
70. CL-bench: A Benchmark for Context Learning \- alphaXiv, [https\://www\.alphaxiv.org/abs/2602.03587](https://www.alphaxiv.org/abs/2602.03587)  
71. Instruction Capacity: Behavior and Degradation of Language, [https\://huggingface.co/papers/2610.36095](https://huggingface.co/papers/2610.36095)  
72. kutomanovhennadii/iec-gpt-4o-mini-2024-07-18 \- Hugging Face, [https\://huggingface.co/datasets/kutomanovhennadii/iec-gpt-4o-mini-2024-07-18](https://huggingface.co/datasets/kutomanovhennadii/iec-gpt-4o-mini-2024-07-18)  
73. How Much Do 32 Prompt Instructions Weigh? \- Hugging Face, [https\://huggingface.co/blog/kutomanovhennadii/what-affects-a-models-behavior-under-load](https://huggingface.co/blog/kutomanovhennadii/what-affects-a-models-behavior-under-load)  
74. Scaling Enterprise Agent Routing: Degradation, Diagnosis ... \- arXiv, [https\://arxiv.org/pdf/2606.17519](https://arxiv.org/pdf/2606.17519)  
75. (PDF) RAG-MCP: Mitigating Prompt Bloat in LLM Tool Selection via, [https\://www\.researchgate.net/publication/391492772\_RAG-MCP\_Mitigating\_Prompt\_Bloat\_in\_LLM\_Tool\_Selection\_via\_Retrieval-Augmented\_Generation](https://www.researchgate.net/publication/391492772_RAG-MCP_Mitigating_Prompt_Bloat_in_LLM_Tool_Selection_via_Retrieval-Augmented_Generation)  
76. \[2505.03275\] RAG-MCP: Mitigating Prompt Bloat in LLM Tool ... \- arXiv, [https\://arxiv.org/abs/2505.03275](https://arxiv.org/abs/2505.03275)  
77. Profiling Hallucinations in Frontier LLMs for Entity Linking to Medical, [https\://arxiv.org/html/2611.18595v1](https://arxiv.org/html/2611.18595v1)  
78. Profiling Hallucinations in Frontier LLMs for Entity Linking to Medical, [https\://arxiv.org/pdf/2611.18595](https://arxiv.org/pdf/2611.18595)  
79. Anthropic Prompt Caching Pricing: The Full 2026 Breakdown, [https\://tensormesh.ai/learn/anthropic-prompt-caching-pricing/](https://tensormesh.ai/learn/anthropic-prompt-caching-pricing/)  
80. Claude Prompt Caching: The Real Cost Math \- TrueFoundry, [https\://www\.truefoundry.com/blog/claude-prompt-caching-cost-math](https://www.truefoundry.com/blog/claude-prompt-caching-cost-math)  
81. How Language Models Process Negation \- arXiv, [https\://arxiv.org/html/2605.03052v2](https://arxiv.org/html/2605.03052v2)  
82. How Language Models Process Negation \- arXiv, [https\://arxiv.org/pdf/2605.03052](https://arxiv.org/pdf/2605.03052)  
83. Revisiting the Reliability of Language Models in Instruction-Following, [https\://arxiv.org/pdf/2512.14754](https://arxiv.org/pdf/2512.14754)  
84. Framing Instability in LLM Ethical Stance: Auditing Negation ... \- arXiv, [https\://arxiv.org/html/2601.21433](https://arxiv.org/html/2601.21433)  
85. Auditing Negation Sensitivity in Moral Dilemmas \- arXiv, [https\://arxiv.org/pdf/2601.21433](https://arxiv.org/pdf/2601.21433)  
86. Via Negativa for AI Alignment: Why Negative Constraints Are ... \- arXiv, [https\://arxiv.org/html/2603.16417v1](https://arxiv.org/html/2603.16417v1)  
87. Guardrails Beat Guidance: A Large-Scale Study of Rules, Skills, and, [https\://arxiv.org/html/2604.11088v2](https://arxiv.org/html/2604.11088v2)  
88. Guardrails Beat Guidance: A Large-Scale Study of Rules, Skills, and, [https\://arxiv.org/pdf/2604.11088](https://arxiv.org/pdf/2604.11088)  
89. Closing the User Information Gap through Multi-Turn Interactions, [https\://arxiv.org/html/2612.17625v1](https://arxiv.org/html/2612.17625v1)  
90. Behavior, Breakdowns, and Trust in MLLM-Led Interviews \- arXiv, [https\://arxiv.org/html/2608.10412v1](https://arxiv.org/html/2608.10412v1)  
91. Modeling Multiple Support Strategies within a Single Turnfor, [https\://arxiv.org/html/2604.17972v1](https://arxiv.org/html/2604.17972v1)  
92. Prompting Claude Opus 4.8 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-opus-4-8](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-opus-4-8)  
93. Prompting Claude Fable 5.2 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-fable-5-2](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-fable-5-2)  
94. Prompting Claude Opus 5.5 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-opus-5-5](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-opus-5-5)  
95. draft-mackay-aacp-04 \- Agent Action Compression Protocol (AACP, [https\://datatracker.ietf.org/doc/draft-mackay-aacp/](https://datatracker.ietf.org/doc/draft-mackay-aacp/)  
96. I tested AACP against four agent frameworks. Here is what I found., [https\://aacp.dev/blog/i-tested-aacp-against-four-agent-frameworks](https://aacp.dev/blog/i-tested-aacp-against-four-agent-frameworks)  
97. Agent Action Compression Protocol (AACP) Version 1.4 \- IETF, [https\://www\.ietf.org/archive/id/draft-mackay-aacp-04.html](https://www.ietf.org/archive/id/draft-mackay-aacp-04.html)  
98. Llama 3.1 8B vs 3.2 3B: VRAM & Benchmarks \| RankLLMs, [https\://rankllms.com/compare/llama-3-1-8b-vs-llama-3-2-3b/](https://rankllms.com/compare/llama-3-1-8b-vs-llama-3-2-3b/)  
99. Llama can now see and run on your device \- welcome Llama 3.2, [https\://huggingface.co/blog/llama32](https://huggingface.co/blog/llama32)  
100. RedHatAI/Qwen2.5-0.5B-Instruct-quantized.w8a8 \- Hugging Face, [https\://huggingface.co/RedHatAI/Qwen2.5-0.5B-Instruct-quantized.w8a8](https://huggingface.co/RedHatAI/Qwen2.5-0.5B-Instruct-quantized.w8a8)  
101. StructEval: Benchmarking LLMs' Capabilities to Generate Structural, [https\://www\.alphaxiv.org/abs/2505.20139](https://www.alphaxiv.org/abs/2505.20139)  
102. StructEval: Benchmarking LLMs' Capabilities to Generate Structural, [https\://structeval.github.io/](https://structeval.github.io/)  
103. Revisiting the Reliability of Language Models in Instruction-Following, [https\://arxiv.org/html/2512.14754v3](https://arxiv.org/html/2512.14754v3)  
104. Benchmarking LLMs' Capabilities to Generate Structural Outputs, [https\://arxiv.org/html/2505.20139v1](https://arxiv.org/html/2505.20139v1)  
105. Training with Pseudo-Code for Instruction Following \- arXiv, [https\://arxiv.org/html/2505.18011v1](https://arxiv.org/html/2505.18011v1)  
106. Qwen3 32B Benchmarks & Speed (December 2026\) \- BenchLM, [https\://benchlm.ai/models/qwen3-32b](https://benchlm.ai/models/qwen3-32b)  
107. Llama 3.1 70B Benchmarks & Context (December 2026\) \- BenchLM, [https\://benchlm.ai/models/llama-3-1-70b](https://benchlm.ai/models/llama-3-1-70b)  
108. Llama 3 Guide: Every Size from 1B to 405B \- InsiderLLM, [https\://insiderllm.com/guides/llama-3-guide-every-size/](https://insiderllm.com/guides/llama-3-guide-every-size/)  
109. arXiv:2402.18667v1 \[cs.CL\] 28 Feb 2024, [https\://arxiv.org/pdf/2402.18667](https://arxiv.org/pdf/2402.18667)  
110. Benchmarking Large Language Model Structured Data Extraction, [https\://www\.researchgate.net/publication/400855630\_LLMStructBench\_Benchmarking\_Large\_Language\_Model\_Structured\_Data\_Extraction](https://www.researchgate.net/publication/400855630_LLMStructBench_Benchmarking_Large_Language_Model_Structured_Data_Extraction)  
111. JSONSchemaBench: A Rigorous Benchmark of Structured Outputs, [https\://arxiv.org/html/2501.10868v3](https://arxiv.org/html/2501.10868v3)  
112. Every Structured Output Engine Still Needs Field-Level Validation, [https\://www\.beri.net/article/structured-output-engines-buyers-guide-llguidance-xgrammar-outlines-schema-validation](https://www.beri.net/article/structured-output-engines-buyers-guide-llguidance-xgrammar-outlines-schema-validation)  
113. A Unified Benchmark Suite for Multi-Scenario Structured Generation, [https\://ijcai.org/proceedings/2026/267](https://ijcai.org/proceedings/2026/267)  
114. STAGE: Source-grounded Text-to-JSON Artifact GEneration \- arXiv, [https\://arxiv.org/html/2606.20072v2](https://arxiv.org/html/2606.20072v2)  
115. Prompting Claude Opus 5 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-opus-5](https://platform.claude.com/docs/en/build-with-claude/prompt-engineering/prompting-claude-opus-5)  
116. Prompt caching \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/prompt-caching](https://platform.claude.com/docs/en/build-with-claude/prompt-caching)  
117. Effective context engineering for AI agents \- Anthropic, [https\://www\.anthropic.com/research/effective-context-engineering-for-ai-agents](https://www.anthropic.com/research/effective-context-engineering-for-ai-agents)  
118. tiktoken is a fast BPE tokeniser for use with OpenAI's models. \- GitHub, [https\://github.com/openai/tiktoken](https://github.com/openai/tiktoken)  
119. Grammar Prompting for Domain-Specific Language Generation with, [https\://arxiv.org/abs/2305.19234](https://arxiv.org/abs/2305.19234)  
120. When Many-Shot Prompting Fails: An Empirical Study of LLM Code, [https\://arxiv.org/abs/2510.16809](https://arxiv.org/abs/2510.16809)  
121. Multi-IF: Benchmarking LLMs on Multi-Turn and Multilingual ... \- arXiv, [https\://arxiv.org/abs/2410.15553](https://arxiv.org/abs/2410.15553)  
122. Verification Engineering for Reinforcement Learning in Instruction, [https\://www\.researchgate.net/publication/392597809\_VerIF\_Verification\_Engineering\_for\_Reinforcement\_Learning\_in\_Instruction\_Following](https://www.researchgate.net/publication/392597809_VerIF_Verification_Engineering_for_Reinforcement_Learning_in_Instruction_Following)  
123. \[2507.11538\] How Many Instructions Can LLMs Follow at Once?, [https\://arxiv.org/abs/2507.11538](https://arxiv.org/abs/2507.11538)  
124. Same Task, More Tokens: the Impact of Input Length on the ... \- arXiv, [https\://arxiv.org/html/2402.14848v2](https://arxiv.org/html/2402.14848v2)  
125. \[2602.03587\] CL-bench: A Benchmark for Context Learning \- arXiv, [https\://arxiv.org/abs/2602.03587](https://arxiv.org/abs/2602.03587)  
126. \[2610.36095\] Instruction Capacity: Behavior and Degradation of, [https\://arxiv.org/abs/2610.36095](https://arxiv.org/abs/2610.36095)  
127. Synchronization, Rule Execution and Misfires on the Background, [https\://arxiv.org/pdf/2611.27404](https://arxiv.org/pdf/2611.27404)  
128. Guardrails Beat Guidance: A Large-Scale Study of Rules, Skills, and, [https\://arxiv.org/abs/2604.11088](https://arxiv.org/abs/2604.11088)  
129. FOFO: A Benchmark to Evaluate LLMs' Format-Following Capability, [https\://arxiv.org/abs/2402.18667](https://arxiv.org/abs/2402.18667)  
130. StructEval: Benchmarking LLMs' Capabilities to Generate Structural, [https\://arxiv.org/abs/2505.20139](https://arxiv.org/abs/2505.20139)  
131. Benchmarking Large Language Model Structured Data Extraction, [https\://arxiv.org/abs/2602.14743](https://arxiv.org/abs/2602.14743)  
132. FollowBench: A Multi-level Fine-grained Constraints Following, [https\://aclanthology.org/2024.acl-long.257.pdf](https://aclanthology.org/2024.acl-long.257.pdf)  
133. A Rigorous Benchmark of Structured Outputs for Language Models, [https\://arxiv.org/abs/2501.10868](https://arxiv.org/abs/2501.10868)  
134. Qwen3 Technical Report \- arXiv, [https\://arxiv.org/html/2505.09388v1](https://arxiv.org/html/2505.09388v1)  
135. Qwen2.5 Technical Report \- arXiv, [https\://arxiv.org/html/2412.15115v2](https://arxiv.org/html/2412.15115v2)

[image1]: <[image 1 removed from review copy: image/png, 93310 bytes, 620x498, sha256 cd50b065517a5486912e1771186b99251cb62bff4b9b00f321f3bef12a028e2a]>

[image2]: <[image 2 removed from review copy: image/png, 94870 bytes, 620x465, sha256 85e902db76283a53e9b77df297eeeda6937bab606c6db55e648a2468d7664c7e]>

[image3]: <[image 3 removed from review copy: image/png, 101040 bytes, 620x465, sha256 8b31d86e75cc0965cab2a9bc67e925f45661652e36a98237cb47a2c9cd0b9ec0]>

[image4]: <[image 4 removed from review copy: image/png, 104917 bytes, 620x691, sha256 bce34da01a82e914c4de70e8bee37b74147482ffacde34bb7b4976beec103d9f]>

[image5]: <[image 5 removed from review copy: image/png, 100301 bytes, 620x537, sha256 1a2e64b717cd97bbc9681758fe864c7071e78cdc5f9cb7e8d7cb6155c1c517ab]>