# **Research Report R06: Grammar-Constrained Generation for IOTA-1**

## **1\. Summary**

Arbitrary context-free grammar (CFG) decoding guarantees syntactically valid IOTA-1 lines at negligible runtime cost—5.4–9.5 µs/step on finite sets in XGrammar (**measured**) and \~50 µs/token in LLGuidance (**reported**)  
1  
—yet it is unavailable on the model JustAnIota benchmarked. As of December 2026, only **2 major hosted APIs**—OpenAI (via Lark/regex custom tools) and Fireworks AI (GBNF), plus AWS Bedrock Custom Model Import—accept arbitrary CFGs (**measured** from official docs)  
3  
; Anthropic Claude, Gemini, Mistral, Grok, Cohere, Groq, and Cerebras restrict hosted constraints to JSON Schema (plus Gemini single-enum text), while Together AI and DeepInfra add top-level regex  
6  
. Conversely, major open engines (vLLM, SGLang, TensorRT-LLM, llama.cpp) support custom CFGs natively  
11  
.  
Isolating reasoning into native thinking channels prevents grammar-induced accuracy drops, yet CFGs cannot enforce semantic validity or close IOTA-1's token gap against English. Wrapping IOTA-1 inside strict JSON tool calls adds **\+178% output tokens** and raises modeled 20-turn Claude Opus 5.5 cost by **88%** (8.24¢ vs. 4.37¢ for 2%-retry direct emission, **inference**)  
15  
. JustAnIota should prioritize fixing the primer, shipping deterministic validate-and-repair middleware, and eliminating optional headers/markers (**30–36%** of measured tokens, **measured**), alongside a generated alpha Lark/GBNF grammar.

## **2\. Findings**

### **2.1 Support Matrix: Hosted APIs and Open Inference Engines**

Constrained decoding for JSON Schema has become standard across commercial LLM APIs since 2024, but support for **arbitrary custom grammars (CFGs)** or top-level regular expressions remains sharply divided between proprietary hosted endpoints and open-weight serving engines (**measured** from provider documentation as of December 16, 2026). This divide directly constrains IOTA-1's near-term architecture: Anthropic's Claude API—which served Claude Opus 5.5 in JustAnIota's December 16, 2026 baseline test—does not expose arbitrary CFGs  
6  
, whereas OpenAI's API, Fireworks AI, and every major self-hosted engine do  
3  
.

#### **Hosted Model APIs**

Only two general-purpose hosted model APIs accept arbitrary context-free grammars on standard hosted models as of December 2026: **OpenAI** (launched August 2025, powered internally by Microsoft's Rust LLGuidance engine) and **Fireworks AI** (launched 2024, using llama.cpp-style GBNF), joined in enterprise cloud hosting by **Amazon Bedrock Custom Model Import**  
4  
. Two open-weight API hosts (**Together AI** and **DeepInfra**) expose top-level regular expressions, which can constrain a depth-bounded regular approximation of IOTA-1 but cannot express arbitrary recursive parenthetical clauses (because (time of payment-gateway is 812ms max 500ms))  
8  
. All other major frontier APIs—Anthropic Claude, Google Gemini, Mistral, xAI (SpaceXAI) Grok, Cohere, DeepSeek, Groq, Cerebras, and Cloudflare Workers AI—limit hosted constrained decoding to JSON Schema, JSON mode, or single-enum text  
6  
.

| Provider / API | Custom CFG / Regex Beyond JSON Schema | Constraint Syntax & Entry Point | Release / Doc Vintage | Size & Complexity Limits | Streaming & Tool Use | Reasoning Compatibility | Pricing & Caching Notes |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| **OpenAI API** (and Azure OpenAI / Foundry) 5 | **Yes (CFG & Regex)** — via Custom Tools (text.format is JSON Schema / text only) 25 | tools: \[{type: "custom", format: {type: "grammar", syntax: "lark" \| "regex", definition: ...}}\] on Responses API (and Chat Completions ref; GPT-5.x/6) 22 | CFG launched Aug 2025 (GPT-5); docs Dec 2026 16 | No published numeric Lark byte/rule cap; docs advise limiting complexity 28 . Unsupported Lark: lookarounds, lazy quantifiers (\*?, \+?), %priority, %template, %declare, most %import 5 . JSON Schema: 5,000 props, 10 levels 29 ; 1,000 enum values (**reported**) 2 | Streaming supported (response.custom\_tool\_call\_input.delta/.done) 31 ; CFG is a custom tool (force via tool\_choice) 32 | **Yes**: model reasons freely before calling constrained tool; Responses API required for GPT-6 \+ tools 23 | No extra grammar fee; tool definitions bill as input tokens; reasoning bills as output 23 . GPT-5.2 \$1.75/\$14, GPT-5-nano \$0.05/\$0.40 per MTok (**reported**) 34 |
| **Fireworks AI** 3 | **Yes (CFG)** — full GBNF grammar | response\_format: {"type": "grammar", "grammar": "\<GBNF\>"} on Chat Completions & Completions 3 | Launched 2024; docs Dec 2026 17 | No published numeric GBNF size limit; full Unicode (\\uXXXX, UTF-8) 3 ; model does not "see" grammar (must prompt or risks infinite whitespace) 35 | Streaming supported 37 ; tools supports JSON functions only (not custom grammar tools) 37 | **Unverified risk**: response\_format with json\_schema disables reasoning output 35 ; interaction with type: "grammar" is undocumented | No extra grammar fee documented; standard serverless/dedicated pricing; 50% Batch discount (**reported**) 38 |
| **Amazon Bedrock** 4 | **No** on native Converse/Invoke; **Yes** on Custom Model Import | Native: outputConfig.textFormat (json\_schema only). Custom Model Import: structured\_outputs (json, regex, choice, grammar) 4 | Native GA Feb 2026; CMI docs 2026 41 | Native inherits model-family limits (e.g., Anthropic caps); Custom Model Import grammar limits not numerically published | Native supports ConverseStream and strict tool use 41 ; incompatible with Claude Citations (400) 42 | Native Claude/Qwen reasoning supported; Custom Model Import depends on imported model | Standard Bedrock token/provisioned pricing; native compiled grammars cached 24h (**reported**) 42 |
| **Together AI** 8 | **Partial (Top-Level Regex only)** — no arbitrary CFG on serverless API | response\_format: {"type": "regex", "pattern": "..."} (and json\_schema); unsupported models return HTTP 400 8 | Docs Dec 2026 | No published regex state cap; model-dependent support; custom-tool grammar enforcement on Responses endpoint unverified 8 | Streaming supported; function calling supported separately 43 | Reasoning traces separated in reasoning\_content / reasoning on models such as GLM-5.3 43 | Standard per-token pricing; 50% Batch discount (**reported**) 38 |
| **DeepInfra** 18 | **Partial (Top-Level Regex only)** — no arbitrary CFG | response\_format accepts json\_object, json\_schema, or regex on selected models (e.g., DeepSeek-V4.1-Flash, Kimi-K3.1-Pro) 10 | Docs Dec 2026 | Model-specific support; some regex constructs ignored; external \$ref unsupported; 200 concurrent reqs/model default 46 | Streaming and single/parallel tool calling supported (nested tool calls unsupported) 46 | Reasoning via reasoning\_effort; prompt cache retention supported 18 | Standard per-token pricing; no regex surcharge documented |
| **Anthropic Claude API** 6 | **No** (JSON Schema only; basic pattern regex inside JSON string fields only) | output\_config.format (type: "json\_schema") and strict: true on tools 6 | Beta Nov 14, 2025; GA Feb 4, 2026 47 | **Explicit hard caps**: ≤20 strict tools, ≤24 optional params, ≤16 union-typed params per request; no recursion; no numeric/length bounds; 180s compile timeout; complex pattern returns 400 6 | Streaming, batch, and strict tools supported 6 ; incompatible with citations (400) and prefill (**reported**) 30 | **Yes**: adaptive thinking (always on for Opus 5.5) runs unconstrained; grammar applies to final output 30 | Injects extra system prompt (billed as input); changing output\_config.format invalidates prompt cache; 24h grammar cache; Opus 5.5 \$4/\$20, Haiku 5.5 \$0.10/\$0.50 6 |
| **Google Gemini API / Vertex AI** 9 | **No** (JSON Schema \+ single-enum plain text text/x.enum) | response\_mime\_type \+ response\_json\_schema (or response\_format in Interactions API) 9 | Initial May 2024; upgrade Nov 5, 2025 57 | No published exact state limit; rejects complex schemas with HTTP 400 (too many states 55 ; \~120 enum wall **reported** 2 ; maxItems: 20 triggered 400 in Oct 2026 59 ); minLength/maxLength ignored 9 | Streaming returns valid partial JSON; Gemini 3/4 combine structured outputs with tool use & code execution 9 | Compatible with Gemini thinking models (thought signatures mandatory across tool turns) 55 | Standard token pricing (Gemini 3 Pro \$2/\$12 ≤200K **reported** 34 ); implicit prompt caching on Gemini 2.5+ 60 |
| **Mistral AI API** 7 | **No** (JSON Schema & JSON mode only) | response\_format: {"type": "json\_schema"} (Chat Completions) and text.format (Responses preview) 7 | Custom structured outputs GA Jan 28, 2025 62 | No published numeric cap; Conversations API disallows response\_format alongside agent\_id 64 | Streaming supported on preview Responses API 63 ; Agents API relies on StructuredOutputHook retry 65 | Supported on hybrid reasoning models (e.g., Mistral Large 4, Magistral) 66 | Always prepends schema text to system prompt (extra input tokens) 7 ; Large 4 input \$0.68/MTok (**reported**) 67 |
| **xAI (SpaceXAI) Grok API** 30 | **No** (JSON Schema only; rich ECMA-262 pattern regex on string fields) | text.format (Responses API) or response\_format (json\_schema) 69 | Docs Dec 2026 (Grok 4.7) | Enforces minLength/maxLength (≤2,048), array item counts (≤256) (**reported**) 30 ; rejects regex backreferences, \\p{}, \\b; lookbehind accepted but unenforced 69 | Streaming supported; combines structured outputs with agentic & function tools 69 | Supported on Grok 4.x reasoning models 69 | Standard token pricing; no separate grammar fee documented |
| **Cohere API** 30 | **No** (JSON Schema & JSON mode only) | response\_format (json\_schema) and strict\_tools: true (Chat API V2) 71 | Docs Dec 2026 | Max 200 fields across strict tools; root must be object with ≥1 required field; no allOf/oneOf/not/numeric/length bounds 30 | Streaming and strict tools supported 71 | Supported on Command A Reasoning 73 | Docs note each schema adds latency overhead (**reported**) 30 |
| **Groq / Cerebras / DeepSeek / Cloudflare** 20 | **No** (JSON Schema on Groq, Cerebras, Cloudflare, and DeepSeek Responses 76 ; json\_object only on DeepSeek Chat 75 ) | response\_format: {"type": "json\_schema"} (or json\_object) | Docs Dec 2026 | Groq & Cerebras require additionalProperties: false & all fields required 20 ; DeepSeek Chat replaces non-JSON with spaces U+0020 75 | **Hard limits**: Groq disallows streaming & tools with Structured Outputs 20 ; Cloudflare disallows streaming 21 ; Cerebras warns against tools \+ response\_format 74 | Cerebras disallows reasoning\_format: "raw" with structured outputs 74 ; DeepSeek separates reasoning\_content 75 | Standard provider token pricing; Groq offers 50% Batch discount (**reported**) 38 |
| **OpenRouter** (Aggregator) 46 | **Route-dependent passthrough** (grammar & python exist in metadata/SDK enums for compatible upstreams) 78 | response\_format / text.format with require\_parameters: true 77 | Docs & openrouter-rs v0.25.0 Dec 2026 | Enforcement is **route-specific**, not uniform across fallback chains; probe every upstream 46 | Streaming supported for json\_schema 77 ; free \<1 ms Response Healing plugin is non-streaming JSON only 80 | Interleaved thinking supported on compatible upstreams 82 | Pass-through upstream pricing; Response Healing free; 50% Batch API 81 |

Two operational caveats stand out in the hosted support matrix (**measured** from primary docs and issue trackers). First, **OpenAI's CFG path requires a custom tool call rather than direct assistant text.** Because text.format only accepts text, json\_object, and json\_schema  
25  
, emitting a grammar-constrained IOTA-1 line on OpenAI requires declaring a single custom tool (such as send\_iota1 with syntax: "lark") and forcing it via tool\_choice  
24  
. Although OpenAI's Chat Completions API reference also lists custom grammar tools  
26  
, early GPT-5 integrations encountered validation errors on Chat Completions  
84  
and newer GPT-6 reasoning models require the Responses API for tool calling  
23  
. In addition, an open bug report against openai-openapi (\#554) **reported** sporadic usage.output\_tokens under-reporting on large Lark-constrained custom-tool generations on gpt-5.5-2026-04-23 (\~1% extreme at ratio \<0.5, \~5% mild at ratio \<0.9)  
85  
.  
Second, **Fireworks AI's GBNF grammar mode writes directly to message content, but its reasoning interaction is an open risk.** Fireworks exposes response\_format: {"type": "grammar", "grammar": ...} without a tool wrapper  
3  
. However, Fireworks explicitly documents that response\_format with json\_schema disables reasoning output, advising callers to omit response\_format when they need reasoning\_content  
35  
. Because Fireworks' documentation does not state whether type: "grammar" triggers the same suppression, no primary evidence confirms reasoning-plus-GBNF support on Fireworks; any IOTA-1 deployment targeting Fireworks reasoning models (such as DeepSeek-V4.1 or Qwen3.8) must verify reasoning retention live (**inference**).

#### **Open-Source Inference Engines and Constrained Decoding Libraries**

In contrast to hosted APIs, every major open-weight serving engine audited—vLLM, SGLang, TensorRT-LLM, llama.cpp, and DeepSeek's newly open-sourced DeepInfer—supports full custom CFGs natively as of December 2026, converged largely around two high-speed C++/Rust grammar engines: **XGrammar / XGrammar-2** and **LLGuidance** (**measured** from official docs and repositories).

| Engine / Library | Custom Grammar Support | Supported Backends & Formats | Key Limits, Footguns & Operational Constraints | Streaming, Tool Use & Reasoning Integration | Performance Profile (Measured / Reported) |
| :---- | :---- | :---- | :---- | :---- | :---- |
| **vLLM** (v0.30–0.33, Sep–Oct 2026\) 14 | **Yes** (structured\_outputs: grammar, regex, json, choice, structural\_tag) 14 | auto (default), xgrammar (EBNF, structural\_tag), guidance/llguidance (Lark CFG, JSON Schema, Rust regex), outlines, lm-format-enforcer 87 | **Breaking API change**: legacy guided\_\* fields were removed in v0.12.0 and **silently ignored** (HTTP 200 unconstrained) 87 . Default grammar cache is 512 MB (\~1,000 schemas); undersized cache raised TTFT 2.5× and cut throughput 3.6× (**measured**) 90 . One constraint/request; llguidance needs Fast Tokenizer; fast-forward tokens not yet supported 87 | Streaming & strict tool calling supported (Jun 2026\) 90 . **Reasoning trap**: with \--reasoning-parser, must use /v1/chat/completions or \--structured-outputs-config.enable\_in\_reasoning=True or grammar may never engage 14 | Near-zero per-token masking on XGrammar/LLGuidance; XGrammar-2 integrated 93 . In a 2026 vLLM probe, XGrammar silently ignored 3/18 schema keywords vs. 0 for guidance (**measured**) 90 |
| **SGLang** 1 | **Yes** (ebnf, regex, json\_schema, structural\_tag) 13 | xgrammar (default; XGrammar-2 integrated 93 ), llguidance (\--grammar-backend llguidance, prefix Lark with %llguidance {} 1 ), outlines (no EBNF 94 ) | Binds 127.0.0.1 by default (\--host needed for network) 88 . Early SGLang \+ llguidance integration had output issues noted in XGrammar-2's Mar 2026 paper (**reported**) 97 ; verify pinned version | Streaming supported. **First-class reasoning gate**: \--reasoning-parser (deepseek-r1, qwq) waits for end-of-thinking token before engaging EBNF/regex grammar 96 | **Compressed FSM jump-forward**: 1.6× JSON throughput (**measured**, NeurIPS 2024\) 98 ; up to 6.4× multi-call throughput via **RadixAttention** KV reuse (suits shared 1,700-tok primer) 95 |
| **TensorRT-LLM** (v1.2+, NVIDIA GPUs) 11 | **Yes** (GuidedDecodingParams: grammar EBNF, regex, json, structural\_tag) | xgrammar (default; only backend supporting structural\_tag) and llguidance 11 | NVIDIA GPUs only; slower PyPI release cadence than vLLM 88 | Online trtllm-serve & offline API; streaming supported; **CUDA-graph-capturable** guided decoding paired with **speculative decoding** (EAGLE/MTP/draft-target) and grammar rollback 11 | Overlap scheduler \+ disaggregated serving \+ speculative decoding synergy 100 |
| **llama.cpp** 12 | **Yes** (native **GBNF** \+ optional **LLGuidance** Lark via \-DLLAMA\_LLGUIDANCE=ON) | Native GBNF stack interpreter; LLGuidance (prefix %llguidance); JSON Schema → GBNF; test-gbnf-validator CLI 12 | Single grammar slot (conflicts with tool\_choice: "auto" lazy tool grammar) 103 . **Reasoning footgun**: raw GBNF leaks into reasoning\_content causing loops; grammar\_lazy \+ grammar\_triggers had documented failures on OpenAI chat route (2025–2026) 104 | Streaming supported; local CPU/GPU/Metal/edge execution 107 | Native GBNF: **29.98 ms** TPOT vs. 15.40 ms unconstrained (JSONSchemaBench, **measured**) 108 ; 0.74×–0.87× throughput (DOMINO, **measured**) 109 . With LLGuidance build: **\~50 µs/tok** avg, p99 0.5 ms (**reported**) 105 |
| **XGrammar / XGrammar-2** (C++/Python, Apache-2.0) 110 | **Yes** (native EBNF, Lark via 0.2.x/structural\_tag, JSON Schema, regex) 111 | Pushdown automaton (v1) / Earley parser \+ TagDispatch Aho-Corasick \+ Partial-JIT \+ Cross-Grammar Cache \+ repetition compression (v2) 93 | v1 required upfront whole-grammar compile (\>1 s dynamic); fixed in v2 110 . Default cache has no RAM limit (monitor RSS under schema churn) 91 | TagDispatch switches between unconstrained text/reasoning and sub-grammars natively 93 | v1: \>99% vocab context-independent, 160 MB → 0.46 MB cache, SGLang+XGrammar **6.8 ms** vs. Outlines 44.2 ms TPOT (**measured**) 113 ; **5.4–9.5 µs** finite-set mask (**measured**) 2 . v2: **\>6×** compile speedup (\~10 ms dynamic, \<1 ms static JSON), **≤6%** E2E latency gap (**measured**) 97 |
| **LLGuidance / Guidance** (Microsoft, MIT, Rust core) 1 | **Yes** (modified Lark CFG, Rust regex, embedded %json, &/\~ regex ops) 1 | Rust Earley parser \+ lexer/parser split \+ token-trie traversal \+ slicer optimization; gbnf\_to\_lark.py converter 105 | Avoid max\_tokens= (disables speculative rollback) and right-recursive rules (use one+) 118 ; requires Fast Tokenizer in vLLM 92 | Interleaved free text \+ constrained blocks; subgrammars; powers OpenAI Structured Outputs & Custom Tool CFGs 5 | Vendor **reported**: **\~50 µs** avg CPU mask (128K vocab, p99 0.5 ms, \<1% \>1 ms, max \<30 ms) 105 . **Measured**: **0.00 s** compile & **6.37 ms** TPOT vs. 15.40 ms unconstrained (JSONSchemaBench) 108 ; **1–3 ms** compile & **73–141 µs/step** on enums K \= 10–1,000 (COLM 2026\) 2 |
| **Outlines /** outlines-core (dottxt-ai) 94 | **Yes** (regex & JSON via outlines-core Rust FSM; **CFG delegates to** llguidance **by default**) 120 | Transformers, llama.cpp, MLX-LM, black-box API wrappers 120 | FSM compilation slow on complex schemas (**3.48–8.05 s** in JSONSchemaBench, **measured**) 94 ; FSMs cannot express unbounded recursion natively 58 | Works across local and hosted wrappers; streaming supported 121 | Fast per-step regex/JSON once compiled, but poor cold-start compile time and lowest JSONSchemaBench coverage (0.03 GitHub Hard, **measured**) 94 |
| **DeepInfer (DeepSeek Harness v0.2)** & **Ollama v0.34.4** 87 | DeepInfer: **Yes** (EBNF, regex, JSON Schema); Ollama: JSON Schema (bundles XGrammar) | DeepInfer (released Sep 29, 2026); Ollama v0.34.4 (Sep 23, 2026\) | Newer / less independently benchmarked than vLLM or SGLang | Ollama v0.34.4 applies structured outputs on thinking models in a single pass 87 | No independent throughput or compile-latency benchmarks for DeepInfer were found in primary literature |

### **2.2 Effects of Constrained Decoding on Quality, Latency, and Tokens**

Empirical research published between 2024 and late 2026 resolves an earlier debate: **format constraints do not inherently degrade LLM reasoning, but *where* and *how* constraints are applied determines whether task accuracy rises by up to 17.4% or drops by more than 40 percentage points.**

#### **Effects on Task Quality and Reasoning**

Four distinct mechanisms govern output quality under constrained decoding.  
First, **forcing multi-step reasoning inside a rigid output format causes severe accuracy degradation.** In *Let Me Speak Freely?* (EMNLP 2024 Industry Track, arXiv:2408.02442), Tam et al. **measured** sharp accuracy drops on mathematical and symbolic reasoning tasks (GSM8K, Last Letter Concatenation, Shuffled Objects) under JSON-mode restrictions, even while structured classification improved substantially—Gemini-1.5-Flash on 49-class DDXPlus medical diagnosis climbed from **41.6%** in plain text to **60.3%** in JSON  
123  
. On gpt-4o-mini GSM8K, exact-match accuracy fell from **94.57%** (unconstrained natural language) to **87.17%** (format-restricting prompt) and **86.95%** (JSON mode), recovering partially to **91.71%** under OpenAI Structured Outputs  
123  
. Inspection exposed two concrete failure mechanisms: **100%** of GPT-3.5-Turbo JSON-mode responses on Last Letter emitted the "answer" field before "reason", collapsing chain-of-thought into direct guessing  
126  
; and simply adding a JSON schema to the prompt *without* any token masking reduced Claude 3 Haiku's GSM8K score from **86.99% to 23.44%** and GPT-3.5-Turbo's from **74.70% to 49.25%** (**measured**, Table 1\)  
127  
. Banerjee et al. (*CRANE*, ICML 2025, arXiv:2502.09061) formally proved the underlying computational limit: constraining a constant-depth transformer strictly to a finite final-answer grammar collapses its expressivity to logspace-uniform threshold circuits (TC⁰), preventing multi-step symbolic computation unless TC⁰ \= NL  
129  
.  
Second, **when prompts and output formats are matched—or when free reasoning is separated from constrained formatting—constrained decoding consistently matches or outperforms unconstrained generation.** Rebuttals by .txt (*Say What You Mean*, 2024\) and Castillo (*Say What You Mean (Sometimes)*, 2024\) demonstrated that correcting prompt inconsistencies eliminated Tam et al.'s gap on Llama-3-8B-Instruct, though Castillo still **measured** a gap on gpt-4o-mini Shuffled Objects (unstructured **95.12%** vs. structured **89.84%**, while GSM8K and Last Letter were closely matched)  
131  
. In *JSONSchemaBench* (Geng et al., 2025, arXiv:2501.10868), constrained decoding **improved** downstream accuracy by up to **\~4 percentage points** across reasoning benchmarks: GSM8K rose from **80.1%** (unconstrained) to **83.7%** (XGrammar) and **83.8%** (Guidance), Last Letters rose from **50.7% to 54.0%**, and Shuffle Objects rose from **52.6% to 55.9%** (**measured**)  
133  
. Across 11 open-source models (1.7B–32B), Nguyen et al. (October 2026, arXiv:2610.35328) confirmed that under matched prompts and expected formats, constrained decoding consistently matches or exceeds unconstrained decoding, with validity constraints yielding gains up to **17.4%** (**measured**)  
134  
. Decoupling reasoning from format enforcement delivers the strongest results: CRANE's interleaved \<\< ... \>\> constrained windows outperformed both unconstrained and pure constrained baselines by up to **10 percentage points** on GSM-Symbolic and FOLIO (**measured**)  
129  
, while *In-Writing* (Nguyen et al., May 2026, arXiv:2601.07525)—which engages grammar masking only *after* free reasoning emits a trigger token—beat CRANE by up to **32%** and natural generation by up to **27%**, achieving **100%** format validity at a cost of just **5–20 extra tokens** (**measured**)  
135  
.  
Third, **greedy per-token masking introduces subtle distributional distortion and subword boundary misalignment.** Park et al. (*Grammar-Aligned Decoding*, NeurIPS 2024, arXiv:2405.21047) proved mathematically that local step-by-step logit masking distorts the exact conditional distribution P(y \| y ∈ L(G)) because it ignores *Expected Future Grammaticality*, over-weighting locally valid prefixes that later hit dead ends  
127  
. Exact sampling corrections (ASAp and sequential Monte Carlo) require thousands of samples and are impractical for interactive agents  
137  
, while *Draft-Conditioned Constrained Decoding* (DCCD, March 2026, arXiv:2603.03305) **measured** that conditioning masks on an unconstrained draft jumped strict JSON GSM8K accuracy from **15.24% to 39.0%** on a 1B model and **49.36% to 73.92%** on a 1.5B model  
139  
. Separately, Beurer-Kellner et al. (*DOMINO*, ICML 2024, arXiv:2403.06988) and Koo et al. (COLM 2024, arXiv:2407.08103) established that naive terminal-aligned masking breaks natural BPE subwords and hurts quality: on 5-shot GSM8K with Mistral 7B, naive template constraining fell from **41.5%** (unconstrained) to **30.8%** (or 34.5% across variants), whereas minimally invasive subword-aligned masking achieved **41.8%** (**measured**)  
127  
.  
Fourth, **grammar masking guarantees syntax, never semantics ("hollow rescue").** Evaluating five small models (0.6B–4B) across 14 structured tasks, Chavan (September 2026, arXiv:2609.23742) **measured** that both Outlines and XGrammar raised structural schema validity to **100%** universally—up from **78.6%** on Llama-1B/3B and **92.9%** on Qwen-0.6B and Phi-4-mini—completely rescuing type-coercion and missing-field errors  
143  
. Yet content accuracy exposed a persistent, scale-dependent semantic gap: Qwen-0.6B climbed only from **0.871 to 0.943** under XGrammar, and Llama-1B from **0.771 to 0.986**, because instruction-semantic mistakes (wrong extracted values, omitted tool calls) lie outside token-mask reach  
143  
.  
![][image1]  
For IOTA-1, these findings carry a clear operational lesson (**inference**). On frontier reasoning models—Claude Opus 5.5 (where adaptive thinking is always enabled  
51  
), OpenAI GPT-5.x/GPT-6, Gemini 3/4, and open reasoning models served behind SGLang's \--reasoning-parser or XGrammar-2's TagDispatch—agents think freely in an isolated reasoning channel before emitting the IOTA-1 line, sidestepping the Tam et al. and CRANE expressivity collapse. Conversely, imposing a raw IOTA-1 grammar on a non-reasoning model without a scratchpad, or on a misconfigured server where the grammar leaks into thinking tokens (a documented bug in llama.cpp and vLLM /v1/completions  
87  
), risks severe quality drops and infinite generation loops.

#### **Effects on Latency, Compilation, and Energy**

Modern grammar engines have largely removed per-token masking from the inference bottleneck, provided the runtime uses vocabulary partitioning or lexer-trie slicing, caches compiled grammars properly, and overlaps CPU masking with GPU execution.  
At decode time, XGrammar partitions the vocabulary into context-independent tokens (\>99% of vocabulary; only 1,134 of 128,000 tokens were context-dependent on Llama-3.1 JSON, and context expansion cut that 90% further to 120 tokens, **measured**) and stores masks adaptively (shrinking memory from 160 MB to 0.46 MB, **measured**)  
113  
. On finite-set masks for Qwen3-8B (151K vocabulary), Xu & Bouyarmane (COLM 2026, arXiv:2608.12574) **measured** XGrammar's mask computation at **5.4–9.5 µs/step** (excluding \~31 µs GPU tensor application), while a secondary technical review **reported** under 40 µs on JSON schemas  
2  
. LLGuidance splits lexing from parsing so the fast lexer handles over 99.5% of tokens, achieving a project-**reported** average of **\~50 µs** single-core CPU time per token on a 128K vocabulary (p99 **0.5 ms**, \<1% above 1 ms, max \<30 ms)  
1  
, and an independently **measured** **73–141 µs/step** on finite sets for a 151K vocabulary  
2  
. Because a typical GPU forward pass takes 7–15 ms, overlapped CPU masking adds **≤6%** end-to-end latency in XGrammar-2 (**measured**, ACM CAIS 2026\)  
117  
.  
When an output format contains long stretches of deterministic boilerplate (such as JSON keys and punctuation {"status":"completed","count":), Guidance and SGLang also accelerate decoding via **fast-forward / jump-forward decoding**, inserting forced multi-token strings in a single micro-prefill without autoregressive sampling  
95  
. In *JSONSchemaBench* (GlaiveAI, llama.cpp backend), Guidance achieved a median time per output token (TPOT) of **6.37 ms** versus **15.40 ms** unconstrained—over 2× faster—while naive online checking in native llama.cpp GBNF (**29.98 ms**) and Outlines (**30.33 ms**) roughly doubled latency (**measured**)  
94  
. Similarly, SGLang's compressed FSM lifted JSON throughput **1.6×** (**measured**, NeurIPS 2024\)  
98  
, and SGLang \+ XGrammar achieved **6.8 ms** TPOT versus **44.2 ms** for SGLang \+ Outlines on Llama-3.1-8B (**measured**)  
113  
. Crucially, however, IOTA-1's terse wire syntax contains very little forced multi-token boilerplate (" ", " \| ", "="), so IOTA-1 will **not** capture JSON-scale jump-forward speedups (**inference**). Its primary decode-latency gain comes from pinning the opening token to ɩ1 or an act word, cutting 30–80 steps of conversational or Markdown preamble  
149  
.  
Grammar compilation cost is likewise negligible for IOTA-1 because a **single static grammar** is compiled once at startup and reused across every message, unlike agentic tool-calling workloads that synthesize fresh schemas per turn  
145  
. Even if all **263 IOTA-1 concept codes** are embedded directly as a finite alternation, Xu & Bouyarmane (COLM 2026\) **measured** that on Qwen3-8B (151K vocab), LLGuidance compiles finite sets of K \= 100 to K \= 1,000 strings in **1–3 ms**, and XGrammar compiles them in **15–75 ms** (crossing the \~30 ms specialized trie-automaton curve right around K ≈ 300\)  
2  
. By contrast, older FSM engines like Outlines took **3.48–8.05 s** per schema in JSONSchemaBench (**measured**)  
94  
. For OpenAI's hosted Lark CFG, no independent 2026 latency benchmark was found; the only quantitative report located dates to August 2025 (GPT-5 launch month, Bommarito blog), which **reported** \~9.5 s versus \~1.0 s total latency on a 2-rule grammar and noted 1–5 minute cold compilation for complex grammars—figures that may now be out of date and require live measurement before production adoption  
16  
.  
![][image2]  
Two 2026 systems studies identify operational tail risks when constrained decoding is poorly provisioned. In a production vLLM benchmark (DigitalOcean, 2026), an undersized grammar cache—vLLM defaults to **512 MB** (\~1,000 schemas)—inflated TTFT by **2.5×** and cut sustained throughput by **3.6×** while keeping validity at 1.00 (**measured**)  
90  
. Likewise, an EMNLP 2026 Findings study (2026.findings-emnlp.2002) **measured** that CPU-side EBNF masking (DST+EBNF) consumed **6.0×** unconstrained energy (up to **10.4×** at 70B), dropping to **1.7×** once GPU idle draw was excluded, whereas GPU-side overlapped masking avoided the idle-stall penalty  
151  
.

#### **Effects on Token Count**

Constrained decoding pulls token counts in opposite directions, eliminating wrapper and retry waste while introducing subtle prompt and tokenization overheads that matter acutely for a compact format.  
On the savings side, pinning generation to IOTA-1 syntax removes 30–80 tokens of conversational prose and code fences  
149  
, and disallowing \\n terminates output immediately at line end (in Xu & Bouyarmane's finite-set benchmark, constrained decoding terminated in **3.2 tokens/request** versus **8.7** unconstrained, **measured**)  
2  
. Eliminating syntax retries also prevents major token inflation when first-pass compliance is weak: in JustAnIota's Opus 5.5 baseline, **19 of 84 lines (22.62%)** were invalid (**measured**)  
15  
, which under independent full-turn retries requires 1 / (1 − 0.2262) \= **1.292×** calls (+29.2% calls, **inference**)  
15  
—consistent with KDD 2026's *Schema Guardrails in the Wild*, which **measured** **30–40% additional tokens** consumed by error-feedback retry loops  
152  
. Most decisively for IOTA-1's competitiveness against concise English, a **session-compact grammar** that disallows the ɩ1 marker and optional \| header after turn 1 deterministically eliminates the **30–36%** token overhead JustAnIota **measured** from headers and markers. Applying that 30–36% cut to JustAnIota's December 16, 2026 baseline (**inference**)  
15  
flips **CI triage** from 228.8 to **146.4–160.2 tokens** (24.7–31.2% fewer than English's 212.8), brings **Scheduling** from 214.4 to **137.2–150.1 tokens** (matching English's 141.8, and falling to **\~66.2 tokens**—53.3% below English—if its 11-token ISO timestamps, which represent 53% of Scheduling tokens and do not overlap id=/re= headers, are compacted to \~3.5 tokens), and lowers **Data handoff** from 272.0 to **174.1–190.4 tokens** (still 38.4–51.4% above English's 125.8 due to single-use DEFs and one-statement-per-turn habits).  
On the cost side, three hidden token overheads limit what constrained decoding can save. First, **prompt overhead does not disappear**: OpenAI's GPT-5 CFG cookbook and Fireworks' GBNF docs both stress that models do not "see" the grammar mask directly and still require explicit prompt instructions (preserving IOTA-1's 1,700-token primer) to avoid out-of-distribution drift or infinite whitespace  
3  
. Worse, OpenAI bills custom tool definitions as input tokens  
28  
, Anthropic injects a billed system prompt and invalidates prompt caches whenever output\_config.format changes  
6  
, and Mistral prepends the full schema text to the system prompt  
7  
. Second, **non-canonical tokenization ("tokenization drift")** can silently inflate output token counts: *Grammar-as-a-Drafter* (GaaD, November 2026, arXiv:2611.28349) **measured** greedy constrained decoding emitting **1.31×–1.38×** more tokens than canonical BPE tokenization for strings within 1% of the same character length, because masking splits multi-character tokens into finer pieces  
153  
. LLGuidance mitigates this boundary split on forced strings by withholding trailing tokens that could merge across boundaries  
147  
. Third, **UTF-8 and cross-tokenizer mismatches affect IOTA-1 specifically**: Python inspection confirms ɩ (U+0269, LATIN SMALL LETTER IOTA) encodes as 2 UTF-8 bytes (0xC9 0xA9), making ɩ1 3 UTF-8 bytes (**measured**)  
15  
. Under Byte-Level BPE tokenizers, rare IPA codepoints frequently split into 2–3 byte tokens rather than a single ASCII token (**inference** from Byte-Level BPE mechanics)  
154  
. Moreover, JustAnIota's Opus 5.5 test counted o200k\_base tokens (OpenAI's tokenizer), whereas Anthropic does not publish Claude's tokenizer and bills using its own vocabulary; exact Claude token counts require calling Anthropic's count\_tokens API  
154  
.

### **2.3 Alternatives to Grammar-Constrained Decoding**

Because Anthropic Claude, Google Gemini, Mistral, and Grok do not accept arbitrary CFGs—and because CFGs cannot enforce semantic constraints—IOTA-1 must evaluate three practical alternatives alongside native CFG decoding.

#### **Alternative 1: Post-Hoc Validate, Deterministic Repair, and Bounded Retry**

Agents emit IOTA-1 directly as unconstrained text on **any** model API, and a deterministic client-side acceptance gate inspects every line through four sequential checks (**inference** grounded in DigitalOcean 2026 and OWASP/AI Engineer guidance)  
90  
: (1) check completion metadata (stop\_reason is neither max\_tokens nor refusal, preventing silent acceptance of truncated lines), (2) apply conservative mechanical healing (stripping prose preambles, Markdown code fences, stray newlines, or trailing spaces—analogous to OpenRouter's free \<1 ms Response Healing plugin, which cut JSON defects by **80%** on Gemini 2.0 Flash across \>1.6M weekly requests and **99.8%** on Qwen3-235B from 87.97% to 99.98% valid, **measured** in vendor production telemetry  
81  
), (3) run IOTA-1's exact parser plus full semantic validation (263-code registry membership, DEF scope, date/range invariants—comparable to DigitalOcean's **66–316 µs** four-check latency, **measured**  
90  
), and (4) trigger at most 1–2 targeted LLM retries appending the exact parser error message when mechanical healing fails.  
Economic modeling using Claude Opus 5.5 official cached pricing (\$4 input, \$5 5-minute cache write, \$0.20 cache read, \$20 output per MTok  
51  
) and OpenAI GPT-5.2 **reported** cached pricing (\$1.75/\$1.75/\$0.175/\$14  
34  
)—holding reasoning tokens constant across format choices—shows that **validate-and-retry nearly matches ideal zero-retry CFG once the primer is fixed (inference)**  
15  
. At JustAnIota's buggy baseline (**22.62%** invalid rate, 19/84), retries add \+29.2% calls and lift a 20-turn cached Opus 5.5 session (48-token IOTA-1 messages, 2,000-token cached base prompt) from **4.30¢** (0%-retry CFG) to **5.35¢** (+24.5%). Once the erroneous primer rule is fixed and syntax errors drop to **2%**, expected calls fall to **1.020×**, and 20-turn cost drops to **4.37¢**—just **1.7%** above ideal 0%-retry CFG (**2.71¢ vs. 2.66¢**, or \+1.9%, on GPT-5.2)  
15  
. Validate-and-retry loses its edge only on weaker small models with double-digit structural error rates: KDD 2026 **measured** error-feedback retries boosting Llama-3.1-8B accuracy by **\+11.9%** at a **30–40%** token tax (while gpt-oss-120b showed no statistically significant gain)  
152  
, and *Hydra* (May 2026, arXiv:2605.15238) **measured** in-generation checking cutting latency and tokens by **71%/70%** (Qwen2.5-Coder-32B) and **25%/27%** (gpt-oss-120B) versus post-hoc repair on code tasks encountering static errors  
158  
.

#### **Alternative 2: Strict JSON Tool Call Compiled Deterministically to IOTA-1**

Because every IOTA-1 line has a lossless JSON representation, an appealing cross-provider workaround is to constrain the model to emit a strict: true JSON tool call (supported on OpenAI, Anthropic, Gemini, Mistral, Grok, and Cohere) and deterministically compile that validated JSON into a canonical IOTA-1 line before transmitting it to peer agents.  
**Token-pricing arithmetic makes this option counterproductive as a default (inference)**  
15  
. Across frontier APIs, **output tokens cost 4×–8× more than fresh input tokens and 80×–100× more than cached input reads** (Opus 5.5: \$20 output vs. \$4 input and \$0.20 cached read  
51  
; GPT-5.2: \$14 output vs. \$1.75 input and \$0.175 cached read, **reported**  
34  
). Because minified JSON uses **2.78×** the tokens of IOTA-1 (from JustAnIota's **64%** reduction benchmark, **measured**  
15  
), forcing the sender to emit JSON imposes a **\+178% output-token penalty** on the priciest billing tier. Modeling a 20-turn cached conversation (48-token IOTA-1 vs. 133.3-token minified JSON, assuming a 2,600-token system prompt for JSON-tool-to-IOTA because the agent still needs the primer to read incoming IOTA-1 plus \~600–900 tokens of tool schema, versus 1,200 tokens for Pure JSON with no IOTA-1 primer) yields **4.37¢** for 2%-retry Direct IOTA-1 on Opus 5.5 (**46.1% cheaper** than Pure JSON's **8.11¢**), whereas **JSON Tool → IOTA-1 wire costs 8.24¢**—**88% more expensive** than 2%-retry Direct IOTA-1 and slightly *more* expensive than Pure JSON  
15  
. On GPT-5.2, the pattern is identical: **2.71¢** for 2%-retry Direct IOTA-1 versus **5.18¢** for Pure JSON and **5.36¢** for JSON Tool → IOTA-1  
15  
. Even for a single isolated message (2,000 cached input \+ 50-token IOTA-1 output), Direct IOTA-1's syntax failure rate would have to exceed **55.9%** on Opus 5.5 (**54.2%** on GPT-5.2; or 16.5% / 22.9% if input is completely uncached) before JSON-tool compilation broke even  
15  
.  
Schema limits compound the cost penalty: IOTA-1 permits recursive parenthetical clauses (because (time of payment-gateway is 812ms max 500ms)), whereas Anthropic's strict JSON Schema bans recursion and caps requests at **24 optional parameters and 16 union-typed parameters**  
6  
, and Gemini and Cohere reject deep unions  
9  
. JSON-tool compilation is viable only in extreme one-to-many broadcast topologies (one sender fanning out to many uncached receivers) or as a stopgap on weak non-CFG models failing \>50% of direct generations.

#### **Alternative 3: Two-Step Generation (NL-to-Format) vs. Single-Pass Trigger-Switched Decoding**

Two-step generation comes in two distinct forms with very different profiles. In **two-call NL-to-Format**, the primary agent reasons and states its message in unconstrained natural language, and a second cheap model—such as Claude Haiku 5.5 (\$0.10/\$0.50, \$0.01 cached  
53  
), GPT-5-nano (\$0.05/\$0.40, \$0.005 cached, **reported**  
34  
), or a local 4B–8B model running vLLM/SGLang with CFG—translates that prose into a valid IOTA-1 line. Although the stage-2 formatter's marginal token bill is negligible (**0.0045¢/message** on cached Haiku 5.5, or **0.09¢** across 20 turns; **0.0030¢/message** on cached GPT-5-nano, **inference**  
15  
), this pipeline undermines all three of IOTA-1's goals: stage 1 still bills expensive frontier output tokens for natural-language prose, stage 2 adds a full extra inference pass and network round-trip per message, and—most critically—both Tam et al. (2024) and Nguyen et al. (2026) **measured** second-stage translation and extraction errors under NL-to-Format  
126  
, directly threatening IOTA-1's zero-literal-corruption advantage.  
By contrast, **single-pass trigger-switched decoding** (exemplified by *In-Writing*  
135  
, XGrammar-2's TagDispatch  
115  
, SGLang's \--reasoning-parser  
96  
, and OpenAI's reasoning \+ forced custom tool  
32  
) keeps both reasoning and formatting inside one model call. The model thinks freely, emits a trigger delimiter, and switches instantly to IOTA-1 CFG masking—adding zero extra network round-trips, only **5–20 tokens** of switching overhead (**measured**  
135  
), and preserving single-model literal fidelity.

| Strategy | Hosted API Portability | Self-Hosted Support | Syntax Guarantee | Semantic Guarantee (263 Codes / DEF / Units) | Output Token Overhead vs. Direct IOTA-1 | 20-Turn Cached Cost (Opus 5.5 / GPT-5.2, inference) | Latency Impact | Literal Fidelity Risk |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| **Native CFG (Direct or Trigger-Switched)** | Narrow (OpenAI custom tool, Fireworks GBNF, Bedrock CMI) 3 | **Broad** (vLLM, SGLang, TRT-LLM, llama.cpp) 11 | **100%** (barring truncation/refusal) | Partial (syntax only; needs post-hoc check) | **0%** (canonical); risk of \+31–38% if non-canonical drift 153 | **4.30¢ / 2.66¢** (ideal 0% retry) 15 | Near-zero steady state; 1–75 ms cold compile 2 | Very low (single model) |
| **Direct Emission \+ Validate / Heal / Retry** | **Universal** (Claude Opus 5.5, Gemini, Mistral, Grok, etc.) | **Universal** | **\~99.9%+** with 1–2 retries; 100% gated | **100%** (full deterministic validator) | **\+2%** at 2% fail rate; **\+29%** at 22.6% baseline 15 | **4.37¢ / 2.71¢** (2% fail); 5.35¢ / 3.40¢ (22.6%) 15 | \<1 ms pass path 81 ; \+1 RTT on rare retry | Very low (single model) |
| **Strict JSON Tool → Deterministic IOTA-1 Compiler** | **Broad** (OpenAI, Claude, Gemini, Mistral, Grok, Cohere) | **Universal** | **100%** (within non-recursive subset) | High for enums/types; still needs DEF/unit checks | **\+178%** output tokens (2.78× JSON expansion) 15 | **8.24¢ / 5.36¢** (vs. Pure JSON 8.11¢ / 5.18¢) 15 | Extra output decode steps (+85 tok/msg) | Low (single model, schema-bound) |
| **Two-Call NL-to-Format (Frontier → Cheap CFG Formatter)** | **Universal** (frontier NL \+ OpenAI/Fireworks/local CFG) | **Universal** | **100%** (stage 2 CFG) | Still requires post-hoc validator | **\+80–120%** combined (frontier NL \+ stage-2 IOTA-1) | Frontier NL output \+ **0.09¢** (20 turns Haiku 5.5) 15 | **High**: \+1 full inference pass & RTT per msg | **Elevated** (translation / copying errors) 126 |

![][image3]

### **2.4 Feasibility for IOTA-1 and Whether to Publish an Official Grammar**

IOTA-1 is **highly feasible** for grammar-constrained decoding—substantially smaller and cleaner than SQL, Python, or arbitrary JSON Schema. A complete LLGuidance Lark grammar for IOTA-1 1.0.0-alpha.2 requires roughly **45 production and terminal lines** (given in the Appendix), with a single recursive rule for parenthetical clauses (clause inside ( ... )) and zero lookarounds, zero backtracking, and explicit single-space separation (SP: " ")  
15  
. We verified an equivalent strict lexer and recursive-descent parser in Python against **15 valid IOTA-1 test lines** (covering all three examples from the brief plus headers, quoted strings containing \| and ,, ranges, DEF, flags, and all 13 act words) and **14 invalid failure cases** (prose preambles, Markdown fences, multi-line text, double spaces, unbalanced parentheses, unclosed quotes, invalid ISO months/hours, trailing commas, empty headers, missing heads): **15/15 valid lines were accepted and 14/14 invalid lines were rejected** (**measured**)  
15  
.

#### **Expressivity Boundary: What an IOTA-1 Grammar Can and Cannot Enforce**

Mapping the exact boundary between context-free syntax and context-sensitive semantics prevents deploying a CFG under false assumptions (**inference**):

| Constraint Category | Enforceable by IOTA-1 CFG? | Mechanism or Reason for Limit |
| :---- | :---- | :---- |
| Single-line boundary (no \\n/\\r, no prose preambles, no code fences) | **Yes (100%)** | Disallow \\n and \\r across all terminals; require MARKER or ACT at start |
| Exact 13 act words, 25 role words, mandatory heads, optional \` | \` header | **Yes (100%)** |
| Recursive balanced parentheses, balanced quotes, key=value, \+flags, a..b shape | **Yes (100%)** | Recursive clause rule and bounded single-line QUOTED terminal |
| Typed literal shape (812ms, 6.8%, 23.45eur, \#ident, ISO date/time ranges) | **Yes (syntactic shape)** | Regex terminals check month 01–12, day 01–31, hour 00–23, min/sec 00–59 |
| Suppressing ɩ1 marker and optional headers after HI | **Yes (via orchestrator swap)** | Swap from opening grammar on turn 1 to session-compact grammar on turns 2+ |
| **Checking concept codes against the 263-word registry** | **No (under current alpha.2 syntax)** | Engine speed is not the blocker (K \= 263 compiles in 1–75 ms 2 ); **lexical ambiguity** is. Because unprefixed identifiers (me, payment-gateway, release-2.4) share syntactic slots with lowercase codes (run, test, fail), value: CODE \| IDENT accepts any hallucinated word as IDENT. Requires restricting head slots to CODE or prefixing *all* non-registry identifiers with \#/@ |
| DEF **alias scope and single-use hygiene** | **No** | Context-sensitive symbol table; CFGs cannot verify prior declaration, forbid shadowing, or ban single-use DEF definitions |
| **Cross-message protocol state** | **No** | Static single-line CFGs cannot verify that re=m1 matches a real prior ID or that ACC/REJ answers an open PRO |
| **Relational, calendar, and unit-compatibility invariants** | **No** | CFGs cannot enforce a \<= b or unit matching in 100ms..500ms (rejecting 100ms..500eur), reject impossible dates like 2026-02-30 cleanly, or bound conf to \[0, 1\] and prog to \[0%, 100%\] without bloated regexes |
| **Factual truth and literal exactness** | **No** | Grammar masks cannot prevent swapped numbers (812ms → 821ms), hallucinated IDs, or dropped sub-tasks ("hollow rescue" 143 ) |

Because CFGs and deterministic post-hoc validators cover complementary halves of correctness, production IOTA-1 systems need a dual-lane hybrid pipeline: unconstrained native thinking first, optional CFG decoding where the provider supports it cleanly, and a mandatory deterministic acceptance gate on every wire line before peer delivery.  
![][image4]

#### **Should JustAnIota Publish an Official Grammar?**

**Recommendation: Publish a machine-generated *experimental* alpha grammar alongside an official deterministic validator now, and defer an official frozen grammar until** 1.0.0 **(inference).**  
Hand-maintaining grammars across three incompatible dialects—**LLGuidance Lark** (OpenAI, vLLM, SGLang, llama.cpp-LLG, TensorRT-LLM, Outlines), **GBNF** (Fireworks AI, native llama.cpp), and **XGrammar EBNF** (vLLM/SGLang/TensorRT-LLM default)—while IOTA-1 is still at 1.0.0-alpha.2 creates severe spec-drift risk  
3  
. JustAnIota's own baseline already demonstrated the cost of documentation drift: 19 of 84 invalid lines resulted mostly from one erroneous primer rule. The robust engineering pattern is **single-source generation**: maintain one machine-readable canonical syntax specification paired with the reference parser and CI test suite, and auto-generate version-pinned iota1.lark (with a session-compact variant omitting ɩ1 and headers) and iota1.gbnf artifacts on every release. Shipping these explicitly as 1.0.0-alpha.x artifacts gives OpenAI and self-hosted open-weight teams immediate zero-syntax-error decoding while preserving full freedom to adopt token-saving and registry-disambiguating syntax changes before 1.0.0.

## **3\. Evidence Table**

Every claim below is labeled **measured** (empirically observed by a primary source, official documentation spec, or our verification code), **reported** (vendor claim or third-party report we could not independently verify), or **inference** (our analytical derivation from measured inputs).

| Claim | Number / Measurement | Source | Classification |
| :---- | :---- | :---- | :---- |
| Hand-written IOTA-1 token savings vs. minified JSON | **64% fewer** tokens (JSON \= **2.78×**, or **\+178%**) | Project brief; ratio computed in Python 15 | **measured** (64%); **inference** (2.78×) |
| First agent-to-agent test (Claude Opus 5.5, o200k\_base) message tokens vs. English | CI triage **\+7.5%** (228.8 vs. 212.8); Data handoff **\+116.2%** (272.0 vs. 125.8); Scheduling **\+51.2%** (214.4 vs. 141.8) | Project brief (2026-12-16) 15 | **measured** |
| Share of IOTA-1 tokens from optional headers and ɩ1 marker | **30–36%** of IOTA-1 tokens | Project brief (2026-12-16) | **measured** |
| Share of Scheduling IOTA-1 tokens from ISO date-times | **53%** (**11 tokens** each; \~113.6 tokens / \~10.3 timestamps per conv.) | Project brief; derived 15 | **measured** (53%, 11); **inference** (10.3) |
| Invalid IOTA-1 lines in baseline Opus 5.5 test | **19 of 84** lines (**22.62%**) | Project brief 15 | **measured** |
| UTF-8 byte length of marker ɩ1 (U+0269 \+ '1') | **3 UTF-8 bytes** (0xC9 0xA9 0x31; ɩ \= 2 bytes) | Python unicodedata/UTF-8 check 15 | **measured** |
| Hosted APIs supporting arbitrary CFG as of Dec 2026 | **2 major general APIs** (OpenAI custom tools, Fireworks GBNF) \+ AWS Bedrock Custom Model Import | Official provider docs 3 | **measured** (doc audit) |
| Anthropic Claude Structured Outputs complexity caps | **≤20** strict tools, **≤24** optional params, **≤16** union params, **180 s** compile timeout, **24 h** cache | Anthropic official docs 6 | **measured** (official spec) |
| OpenAI JSON Schema structural limits | **5,000** properties, **10** nesting levels (official); **120,000** chars & **1,000** enum values (**reported**) | OpenAI docs 29 ; Developers Digest / COLM 2026 2 | **measured** (5,000, 10); **reported** (120K, 1,000) |
| Claude Opus 5.5 & Haiku 5.5 API pricing and thinking | Opus 5.5 **\$4/\$20** (\$0.20 cache read, \$5 5m write), adaptive thinking always on; Haiku 5.5 **\$0.10/\$0.50** (\$0.01 read) per MTok | Anthropic official docs 51 | **measured** (official spec) |
| OpenAI GPT-5.2 & GPT-5-nano API pricing | GPT-5.2 **\$1.75/\$14** (\$0.175 cached); GPT-5-nano **\$0.05/\$0.40** (\$0.005 cached) per MTok | LyfeAI citing OpenAI pricing 34 | **reported** |
| OpenAI GPT-5 early Lark CFG latency (Aug 2025, possibly dated) | **\~9.5 s vs. \~1.0 s** (2-rule grammar); **1–5 min** first compile for complex grammars | Bommarito (Aug 2025\) 16 | **reported** |
| OpenAI gpt-5.5-2026-04-23 Lark custom-tool token under-reporting | **\~1%** extreme (ratio \<0.5), **\~5%** mild (ratio \<0.9) on large patches | openai-openapi Issue \#554 85 | **reported** |
| LLGuidance per-token CPU mask latency (128K vocab) | **\~50 µs** avg; p99 **0.5 ms**; \<1% \>1 ms; max **\<30 ms** | LLGuidance README / llama.cpp docs 1 | **reported** (vendor) |
| XGrammar v1 context-dependent vocab share & memory compression | **\<1%** vocab (1,134/128K → 120 after context expansion); **0.46 MB** vs. 160 MB cache; **\<40 µs** JSON mask (**reported** in secondary review) | Dong et al. (MLSys 2025\) 113 ; Tianpan blog 145 | **measured** (vocab/cache); **reported** (\<40 µs) |
| XGrammar-2 dynamic compilation & E2E serving overhead | **\>6×** compile speedup (**\~10 ms** vs. \>1,000 ms; \<1 ms static JSON); **\~7×** E2E speedup vs. v1; **≤6%** E2E overhead vs. unconstrained | XGrammar-2 (ACM CAIS 2026\) 97 | **measured** |
| JSONSchemaBench median TPOT & compile time (GlaiveAI, llama.cpp backend) | Guidance **6.37 ms** (0.00 s GCT), LM only **15.40 ms**, llama.cpp GBNF **29.98 ms** (0.05 s), Outlines **30.33 ms** (3.48 s) | Geng et al. (2025) 94 | **measured** |
| SGLang \+ XGrammar vs. SGLang \+ Outlines TPOT (Llama-3.1-8B) | **6.8 ms** vs. **44.2 ms** TPOT | Dong et al. (MLSys 2025\) 113 | **measured** |
| SGLang compressed FSM JSON throughput & RadixAttention speedup | **1.6×** JSON throughput; up to **6.4×** multi-call throughput | Zheng et al. (NeurIPS 2024\) 95 | **measured** |
| Finite-set compile & per-step mask cost at K \= 100–1,000 (Qwen3-8B, 151K vocab) | Compile: LLGuidance **1–3 ms**, XGrammar **15–75 ms**, Trie **31–33 ms**; Mask: Trie **0.65 µs**, XGrammar **5.4–5.8 µs**, LLGuidance **73–141 µs** | Xu & Bouyarmane (COLM 2026\) 2 | **measured** |
| Undersized vLLM grammar cache impact (default cache: 512 MB ≈ 1,000 schemas) | **2.5×** higher TTFT and **3.6×** lower sustained throughput | DigitalOcean / GPUSmith (2026) 90 | **measured** |
| CPU-side EBNF masking GPU-stall energy multiplier | **6.0×–10.4×** total energy (**1.7×** excluding GPU idle draw) | EMNLP 2026 Findings 151 | **measured** |
| Tam et al. (EMNLP 2024\) format impact on reasoning vs. classification | gpt-4o-mini GSM8K: **94.57%** NL → **87.17%** FRI → **86.95%** JSON-mode → **91.71%** Structured Outputs; Gemini-1.5-Flash DDXPlus: **41.6% → 60.3%** | Tam et al. (EMNLP 2024\) 123 | **measured** |
| Prompt-only JSON schema interference without logit masking | Claude 3 Haiku GSM8K: **86.99% → 23.44%**; GPT-3.5-Turbo: **74.70% → 49.25%** | Tam et al. (EMNLP 2024, Table 1\) 127 | **measured** |
| Castillo replication on gpt-4o-mini Shuffled Objects | Unstructured **95.12%** vs. Structured **89.84%** | Castillo (2024) 132 | **measured** |
| JSONSchemaBench downstream accuracy under constrained decoding | GSM8K **80.1% → 83.8%** (Guidance), Last Letters **50.7% → 54.0%**, Shuffle Objects **52.6% → 55.9%** (up to **\+4%**) | Geng et al. (2025) 133 | **measured** |
| Matched-prompt constrained decoding accuracy gain across 11 open models (1.7B–32B) | Consistently matches or beats unconstrained; validity constraints up to **\+17.4%** | Nguyen et al. (Oct 2026, arXiv:2610.35328) 134 | **measured** |
| Trigger-switched single-pass reasoning \+ constraint (CRANE & In-Writing\*) | CRANE: up to **\+10 pts** (GSM-Symbolic/FOLIO); In-Writing\*: up to **\+32%** vs. CRANE, **\+27%** vs. NL, **5–20** extra tokens; Llama-3-8B GSM8K **77.9%** vs. 48.9% vanilla CD | Banerjee et al. (ICML 2025); Nguyen et al. (May 2026\) 129 | **measured** |
| Token misalignment impact on 5-shot GSM8K (Mistral 7B) | Unconstrained **41.5%** → naive template **30.8%** → subword-aligned DOMINO **41.8%** | Beurer-Kellner et al. (ICML 2024\) 141 | **measured** |
| Scale-dependent semantic gap ("hollow rescue") on 0.6B–4B models | Structural validity **78.6–92.9% → 100%** universally; content accuracy still lags (Qwen-0.6B **0.871 → 0.943**, Llama-1B **0.771 → 0.986**) | Chavan (Sep 2026\) 143 | **measured** |
| Tokenization drift under non-canonical greedy constrained decoding | **1.31×–1.38×** more tokens for identical character length (within 1%) | GaaD (Nov 2026, arXiv:2611.28349) 153 | **measured** |
| Deterministic post-hoc JSON healing defect reduction & latency | **80%** defect cut (Gemini 2.0 Flash) to **99.8%** (Qwen3-235B) at **\<1 ms** CPU (**0.133 ms** basic parse) | OpenRouter Response Healing 81 | **measured** (vendor prod telemetry) |
| Error-feedback retry loop cost and accuracy impact | **\+30–40%** tokens; **\+11.9%** accuracy on Llama-3.1-8B; non-significant on gpt-oss-120b | KDD 2026 (*Schema Guardrails*) 152 | **measured** |
| 20-turn cached Opus 5.5 cost: Direct IOTA-1 vs. Pure JSON vs. JSON-Tool→IOTA-1 | Direct CFG **4.30¢**, Direct 2% retry **4.37¢** (**\-46.1%** vs. Pure JSON **8.11¢**), JSON-Tool→IOTA-1 **8.24¢** (**\+88%** vs. Direct 2%) | Python cost model using official pricing & brief 64% ratio 15 | **inference** |
| Projected IOTA-1 tokens after dropping 30–36% headers/marker (and compacting Scheduling timestamps) | CI triage **146.4–160.2** (-24.7% to \-31.2% vs. English); Scheduling **137.2–150.1** (**\~66.2** w/ compact times); Data handoff **174.1–190.4** | Python projection from brief's measured shares 15 | **inference** |
| Appendix IOTA-1 grammar specification verification suite | **15/15** valid lines accepted; **14/14** invalid lines rejected | Python lexer/parser test harness 15 | **measured** |

## **4\. Recommendations for IOTA-1**

Recommendations are ranked by expected combined effect on **tokens, task success, and exactness**.

### **1\. Fix the Primer Bug and Ship a Mandatory Deterministic Acceptance Gate (Validate \+ Heal \+ Bounded Retry)**

**Evidence:** In JustAnIota's Claude Opus 5.5 test, **19 of 84 lines (22.62%)** were invalid mostly because one rule in the primer was wrong (**measured**). Neither Anthropic Claude nor Gemini, Mistral, or Grok supports arbitrary CFGs (**measured**  
6  
), and even CFG-constrained models require post-hoc semantic verification because grammar masks cannot catch truncation, refusals, or "hollow rescue" value errors (**measured**, Chavan 2026  
143  
; DigitalOcean 2026  
90  
). OpenRouter's \<1 ms healing reduced JSON syntax defects by 80–99.8% (**measured**  
81  
), and our cached cost model shows that cutting syntax errors from 22.6% to 2% lowers 20-turn Opus 5.5 cost from **5.35¢ to 4.37¢**—within **1.7%** of ideal 0%-retry CFG (**inference**  
15  
).  
**Expected effect:** Eliminates \>90% of current invalid lines immediately across every hosted and self-hosted model, guarantees **100%** wire validity before peer delivery, trims baseline retry tokens by \~20–25%, and enforces semantic exactness (263-code registry, DEF scope, unit/date bounds) that no CFG can check.  
**How to test it:** Fix the erroneous primer rule, deploy a 4-stage middleware gate (stop\_reason check → conservative wrapper/whitespace healer → reference IOTA-1 parser \+ semantic validator → max-2 diagnostic retries), and re-run the 3-task × 5-conversation Claude Opus 5.5 benchmark. Measure first-pass syntactic validity, healed validity, semantic error rate, retry rate, and **native Claude billing tokens** via Anthropic's count\_tokens API alongside o200k\_base  
154  
.

### **2\. Enforce Session-Compact Mode (Drop Optional Headers, Post-**HI ɩ1**, Single-Use** DEF**s, and 11-Token Timestamps)**

**Evidence:** Constrained decoding does not address why IOTA-1 used more tokens than concise English on all three tasks (+7.5%, \+51.2%, \+116.2%). JustAnIota **measured** that optional headers and ɩ1 consumed **30–36%** of IOTA-1 tokens, ISO timestamps consumed **53%** of Scheduling tokens (11 tokens each), and IOTA-1 averaged **3.4–7 messages** per conversation versus **2.6–4** in English. Removing headers and post-HI markers alone moves CI triage to **24.7–31.2% fewer tokens than English** (146.4–160.2 vs. 212.8), and compacting timestamps (for example, setting a session base date in HI and emitting 15:00Z or \+2h offsets) drops Scheduling to **\~66 tokens** (-53% vs. English, **inference**  
15  
). Furthermore, ɩ1 contains a 2-byte UTF-8 IPA character (U+0269, **measured**  
15  
) prone to multi-token BPE splitting (**inference**  
155  
).  
**Expected effect:** **30–55% message-token reduction**, converting IOTA-1 from a token loser into a clear token winner over concise English on CI triage and scheduling while keeping deterministic parsing and 100% literal fidelity.  
**How to test it:** Update 1.0.0-alpha.3 and the primer to move transport metadata (id=, re=) into the outer transport envelope rather than model-generated text, prohibit ɩ1 after HI (and benchmark an ASCII alternative such as \!1 vs. ɩ1 across o200k\_base, Claude count\_tokens, and Llama-3 tokenizers), support session-scoped date defaults or compact relative times, and add a primer rule plus linter warning against single-use DEFs and single-statement turn splitting. Run a controlled A/B trial on the 3 tasks measuring billed tokens, turns, task success, and literal fidelity.

### **3\. Syntactically Disambiguate Registry Codes from Identifiers Before Freezing 1.0**

**Evidence:** Our grammar feasibility analysis (**inference**) shows that while LLGuidance and XGrammar compile a 263-word enum in **1–75 ms** (**measured** scaling  
2  
), an IOTA-1 CFG cannot enforce the 263-word concept registry while unprefixed lowercase identifiers (me, payment-gateway) occupy the exact same syntactic slots as lowercase registry codes (run, test, fail). Any out-of-registry hallucination silently parses as IDENT.  
**Expected effect:** Unlocks **100% decode-time registry enforcement** in CFG engines and lightweight linters, eliminating silent concept-code drift—especially valuable on 4B–32B open-weight models.  
**How to test it:** Prototype two minimal syntax rules—(A) restricting statement heads strictly to the 263-word registry while allowing identifiers in objects/role values, versus (B) prefixing all non-registry identifiers with \# or @—and benchmark token cost (o200k\_base and Claude count\_tokens), primer learnability, and registry-hallucination rate across the 25-message corpus and 15 agent conversations.

### **4\. Auto-Generate Experimental Alpha Grammars (**iota1.lark **and** iota1.gbnf**) from a Single Spec for Open-Weight and OpenAI Stacks**

**Evidence:** Every major self-hosted engine (vLLM, SGLang, TensorRT-LLM, llama.cpp) plus OpenAI Responses API and Fireworks AI supports custom CFGs (**measured**  
3  
). On small/medium open-weight models (0.6B–8B), native structural failure rates reach **7–21%** (**measured**, Chavan 2026  
143  
), and constrained decoding lifts structural validity to **100%** while improving matched-prompt accuracy by up to **\+17.4%** (**measured**  
134  
). Auto-generating iota1.lark (including a session-compact variant blocking headers and ɩ1) and iota1.gbnf from the reference parser's spec prevents cross-dialect drift.  
**Expected effect:** Delivers **100% first-pass syntactic validity** on OpenAI GPT-5/6, Fireworks AI, and self-hosted open-weight models (Qwen3/3.8, Llama-3/4, DeepSeek-V4) at microsecond per-token masking cost, proving IOTA-1's value on fast, low-cost open-weight agent fleets where constrained decoding provides the largest lift.  
**How to test it:** Build a spec-to-grammar generator outputting iota1.lark and iota1.gbnf, validate ≥200 positive/negative test lines in CI using llguidance's sample\_parser and llama.cpp's test-gbnf-validator  
12  
, and run live A/B trials comparing unconstrained vs. CFG-constrained IOTA-1 on OpenAI GPT-5.4-mini/GPT-5.2 custom tools (measuring live cold/warm TTFT and billed output tokens) and self-hosted SGLang (\--reasoning-parser \+ XGrammar/LLGuidance) on Qwen3-8B and Qwen3-32B (measuring validity, task success, TPOT, and non-canonical token drift).

### **5\. Reject Strict JSON Tool-Call Compilation and Two-Call NL-to-Format as Default Transports**

**Evidence:** Compiling strict JSON tool calls into IOTA-1 inflates sender output tokens by **\+178%** and increases 20-turn cached Opus 5.5 API cost by **\+88%** (**8.24¢ vs. 4.37¢**, **inference**  
15  
), while colliding with Anthropic's no-recursion and 24-optional/16-union caps (**measured**  
6  
). Two-call NL-to-Format retains frontier NL output billing, adds a full network RTT per turn, and introduces stage-2 copying/translation errors (**measured**  
126  
).  
**Expected effect:** Avoids an architectural dead end that would erase IOTA-1's 46% cost advantage over Pure JSON and degrade latency and literal exactness.  
**How to test it:** Reserve JSON-tool compilation strictly for a narrow niche test—high fan-out broadcasts (≥15 uncached receivers per message) or weak non-CFG models with \>50% post-fix syntax failure.

### **6\. Target and Benchmark Long-Horizon Multi-Agent Sessions on Cached and Open-Weight Stacks**

**Evidence:** Under prompt caching, IOTA-1's total API cost advantage over Pure JSON **nearly doubles** as conversations lengthen—from **23.9% total savings at 5 turns** (1.76¢ vs. 2.31¢) to **46.1% savings at 20 turns** (4.37¢ vs. 8.11¢ on Opus 5.5, **inference**  
15  
)—because the 1,700-token primer amortizes at 0.05× cache-read pricing (or SGLang RadixAttention KV reuse  
53  
) while every turn saves \~85 expensive output tokens.  
**Expected effect:** Establishes the exact workload boundary—long-horizon (\>10-turn) multi-agent coordination and agent-to-program handoffs needing exact literals and zero-LLM parsing—where IOTA-1 beats both JSON (on total billed cost) and concise English (on exactness, deterministic parsing, and, after Recommendation 2, message tokens).  
**How to test it:** Extend JustAnIota's benchmark to 15–30 turn multi-agent dialogues and agent-to-program tool handoffs across Claude Opus 5.5, OpenAI GPT-5.4-mini (Lark CFG), and self-hosted Qwen3-8B/32B (SGLang EBNF/Lark), reporting total billed dollars (including cache writes/reads, reasoning tokens, and retries), wall-clock latency, parse validity, literal exactness, and task completion.

## **5\. What Would Change These Recommendations**

1. **Anthropic, Google, or Mistral exposes custom CFG (**lark **/** ebnf **/** gbnf**) on hosted APIs:** Native CFG on Claude Messages (without invalidating prompt caches or adding fees) would elevate Recommendation 4 above post-hoc retry on Claude and make an official iota1.lark grammar a core 1.0 deliverable.  
2. **Post-primer-fix syntax error rates on frontier models stay above 5–10%:** If fixing the wrong primer rule still leaves Claude Opus 5.5 emitting \>10% unhealable invalid lines on nested clauses, the retry latency and token penalty (+11–40%) would favor prioritizing CFG-capable providers (OpenAI custom tools, Fireworks, self-hosted SGLang/vLLM) or simplifying error-prone syntax constructs.  
3. **Live OpenAI GPT-5/GPT-6 Lark CFG benchmarks reveal high latency or billing defects:** If current OpenAI custom-tool CFGs still exhibit multi-second latency overhead (as **reported** in August 2025  
4. 16  
5. ) or usage.output\_tokens accounting bugs  
6. 85  
7. on IOTA-1's \~45-line grammar, OpenAI CFG should stay opt-in behind validate-and-retry for latency-sensitive workflows.  
8. **Live open-weight runs show severe non-canonical tokenization drift (\>15–20% extra tokens):** If XGrammar or LLGuidance exhibits GaaD-style tokenization drift (+31–38% tokens  
9. 153  
10. ) on IOTA-1's space-separated syntax, constrained decoding could erode IOTA-1's token advantage unless canonical-tokenization or fast-forward boundary settings are tuned and verified.  
11. **Primary adoption shifts to high-fan-out broadcasts (R ≥ 15 uncached readers) or tiny edge models (\<3B):** High uncached fan-out flips the break-even math toward strict JSON-tool compilation, while sub-3B local models (\>20% native syntax failure  
12. 143  
13. ) make native CFG via llama.cpp (LLAMA\_LLGUIDANCE=ON) or vLLM/SGLang mandatory.  
14. **Anthropic's native** count\_tokens **diverges materially from** o200k\_base **on IOTA-1 syntax:** Because o200k\_base is only a proxy for Claude's private tokenizer  
15. 154  
16. , significant differences in how Claude splits ɩ1, \#snake\_case, a..b, or key=value will shift the exact token-parity thresholds against concise English and JSON.

## **6\. Sources**

All URLs below were accessed on **2026-12-16**.

| Source / Organization | Document / Paper Title | Publication / Version Date | URL | Access Date |
| :---- | :---- | :---- | :---- | :---- |
| **OpenAI** | Introducing Structured Outputs in the API | Aug 6, 2024 | https\://openai.com/index/introducing-structured-outputs-in-the-api/ | 2026-12-16 |
| **OpenAI** | Structured Outputs Guide | 2026 | https\://developers.openai.com/api/docs/guides/structured-outputs | 2026-12-16 |
| **OpenAI** | Function Calling Guide (Custom Tools & Lark/Regex CFG) | 2026 | https\://developers.openai.com/api/docs/guides/function-calling | 2026-12-16 |
| **OpenAI** | GPT-5 New Params and Tools Cookbook (LLGuidance CFG) | Aug 2025 | https\://github.com/openai/openai-cookbook/blob/main/examples/gpt-5/gpt-5\_new\_params\_and\_tools.ipynb | 2026-12-16 |
| **OpenAI** | Responses API Reference (create) | 2026 | https\://developers.openai.com/api/reference/resources/responses/methods/create/ | 2026-12-16 |
| **OpenAI** | Chat Completions API Reference (create) | 2026 | https\://developers.openai.com/api/reference/resources/chat/subresources/completions/methods/create/ | 2026-12-16 |
| **OpenAI OpenAPI Repo** | Issue \#554: GPT-5.5 Lark Custom Tool Output Token Under-Reporting | Apr–May 2026 | https\://github.com/openai/openai-openapi/issues/554 | 2026-12-16 |
| **OpenAI Community** | Responses API Streaming Events Field Guide (custom\_tool\_call\_input.delta) | 2025–2026 | https\://community.openai.com/t/responses-api-streaming-the-simple-guide-to-events/1363122 | 2026-12-16 |
| **Michael Bommarito** | GPT-5 Context-Free Grammar Guide (Early Latency Benchmarks) | Aug 14, 2025 | https\://michaelbommarito.com/wiki/models/gpt-5-context-free-grammar-guide/ | 2026-12-16 |
| **Microsoft Azure Foundry** | Azure OpenAI Reasoning & Lark Custom Tool Guide | 2026 | https\://learn.microsoft.com/en-us/azure/foundry/openai/how-to/reasoning | 2026-12-16 |
| **Anthropic** | Structured Outputs on the Claude Developer Platform | Nov 14, 2025 (GA Feb 4, 2026\) | https\://claude.com/resources/articles/structured-outputs-on-the-claude-developer-platform | 2026-12-16 |
| **Anthropic** | Claude Platform Docs: Structured Outputs & Schema Complexity Limits | 2026 | https\://platform.claude.com/docs/en/build-with-claude/structured-outputs | 2026-12-16 |
| **Anthropic** | Claude Platform Docs: Strict Tool Use | 2026 | https\://platform.claude.com/docs/en/agents-and-tools/tool-use/strict-tool-use | 2026-12-16 |
| **Anthropic** | Claude Opus 5.5 Overview & Pricing | Sep 22, 2026 | https\://platform.claude.com/docs/en/models/opus-5-5/overview | 2026-12-16 |
| **Anthropic** | Claude Platform Docs: Adaptive Thinking | 2026 | https\://platform.claude.com/docs/en/build-with-claude/thinking | 2026-12-16 |
| **Anthropic** | Claude Platform Docs: Prompt Caching Pricing | 2026 | https\://platform.claude.com/docs/en/build-with-claude/prompt-caching | 2026-12-16 |
| **Google** | Gemini API Docs: Structured Output | Nov 2025 – 2026 | https\://ai.google.dev/gemini-api/docs/structured-output | 2026-12-16 |
| **Google** | AI Studio Docs: Structured Output (Interactions API) | 2026 | https\://aistudio.google.com/docs/structured-output | 2026-12-16 |
| **Google** | Gemini API Docs: Context Caching & text/x.enum | 2026 | https\://ai.google.dev/gemini-api/docs/generate-content/caching?hl=en\&utm\_source=openai | 2026-12-16 |
| **Google AI Forum** | Gemini 3.8 Flash Interactions HTTP 400 with maxItems Constraints | Oct 2026 | https\://discuss.ai.google.dev/t/gemini-3-8-flash-interactions-v1beta-http-400-invalid-request-with-stateless-structured-output/184654 | 2026-12-16 |
| **Mistral AI** | Custom Structured Outputs Docs & Jan 2025 Release Note | Jan 28, 2025 – 2026 | https\://docs.mistral.ai/inference/conversations/structured-output/custom | 2026-12-16 |
| **Mistral AI** | Release Note: Custom Structured Outputs Available for All Models | Jan 28, 2025 | https\://docs.mistral.ai/resources/release-notes/2025-01-28-custom-structured-outputs-for-all-models | 2026-12-16 |
| **xAI / SpaceXAI** | Grok Structured Outputs Documentation (ECMA-262 Regex & Tools) | 2026 | https\://docs.grok.com/developers/model-capabilities/text/structured-outputs | 2026-12-16 |
| **Cohere** | Structured Outputs & Strict Tools Documentation | 2026 | https\://docs.cohere.com/docs/structured-outputs | 2026-12-16 |
| **DeepSeek** | Chat Completions & Responses API Documentation | 2026 | https\://api-docs.deepseek.com/api/create-chat-completion/ | 2026-12-16 |
| **DeepSeek** | Create Response API Reference (json\_schema) | 2026 | https\://api-docs.deepseek.com/api/create-response/ | 2026-12-16 |
| **Fireworks AI** | Grammar-Based Structured Output (GBNF) Documentation | 2024–2026 | https\://docs.fireworks.ai/structured-responses/structured-output-grammar-based | 2026-12-16 |
| **Fireworks AI** | Structured Response Formatting (Reasoning Mode Interaction) | 2026 | https\://docs.fireworks.ai/structured-responses/structured-response-formatting | 2026-12-16 |
| **Together AI** | Structured Outputs & Regex Mode Documentation | 2026 | https\://docs.together.ai/docs/inference/chat/structured-outputs | 2026-12-16 |
| **DeepInfra** | DeepSeek-V4.1-Flash Integration & Structured Outputs Docs | Oct 2026 | https\://deepinfra.com/blog/deepseek-v4-1-flash-model-overview-integration | 2026-12-16 |
| **Amazon AWS** | Amazon Bedrock Custom Model Import (structured\_outputs) | 2026 | https\://docs.aws.amazon.com/bedrock/latest/userguide/custom-model-import-advanced-features.html | 2026-12-16 |
| **Amazon AWS** | Amazon Bedrock Native Structured Outputs Guide | Feb 2026 | https\://docs.aws.amazon.com/bedrock/latest/userguide/structured-output.html | 2026-12-16 |
| **Groq** | Structured Outputs Documentation (Streaming & Tool Limits) | 2026 | https\://console.groq.com/docs/structured-outputs | 2026-12-16 |
| **Cerebras** | Structured Outputs Documentation | 2026 | https\://inference-docs.cerebras.ai/capabilities/structured-outputs | 2026-12-16 |
| **Cloudflare** | Workers AI JSON Mode Documentation | Sep 14, 2026 | https\://developers.cloudflare.com/workers-ai/features/json-mode/ | 2026-12-16 |
| **OpenRouter** | Response Healing Production Benchmarks | Dec 2025 – Jun 2026 | https\://openrouter.ai/blog/announcements/response-healing-reduce-json-defects-by-80percent/ | 2026-12-16 |
| **OpenRouter** | Structured Outputs Guide | 2026 | https\://openrouter.ai/docs/guides/features/structured-outputs | 2026-12-16 |
| **Developers Digest** | Structured Outputs Across AI APIs (Cross-Provider Audit) | Oct 18, 2026 | https\://www\.developersdigest.tech/blog/structured-outputs-across-ai-apis-2026 | 2026-12-16 |
| **vLLM** | Structured Outputs Documentation (v0.30–0.33) | 2026 | https\://github.com/vllm-project/vllm/blob/main/docs/features/structured\_outputs.md | 2026-12-16 |
| **Particula Tech** | vLLM v0.30 Structured Output Failure Modes | Sep 2026 | https\://particula.tech/blog/vllm-structured-output-not-working | 2026-12-16 |
| **DigitalOcean** | Structured Output Reliability at Scale (Cache & Validation Benchmarks) | 2026 | https\://www\.digitalocean.com/community/tutorials/structured-output-reliability-at-scale | 2026-12-16 |
| **GPUSmith** | Structured Output Capacity Planning: Schema Churn & RAM | 2026 | https\://gpusmith.com/articles/en/structured-output-capacity-planning-schema-churn-ram | 2026-12-16 |
| **Zheng et al. (SGLang)** | *SGLang: Efficient Execution of Structured Language Model Programs* (NeurIPS 2024\) | Jun 2024 | https\://arxiv.org/pdf/2312.07104 | 2026-12-16 |
| **SGLang** | Structured Outputs for Reasoning Models Documentation | 2026 | https\://sglang.org/zh/advanced\_features/structured\_outputs\_for\_reasoning\_models | 2026-12-16 |
| **NVIDIA TensorRT-LLM** | Guided Decoding Documentation | 2025–2026 | https\://nvidia.github.io/TensorRT-LLM/features/guided-decoding.html | 2026-12-16 |
| **llama.cpp** | GBNF Grammar Guide | 2024–2026 | https\://github.com/ggml-org/llama.cpp/blob/master/grammars/README.md | 2026-12-16 |
| **llama.cpp** | Issue \#22537 & Discussion \#22408 (Reasoning / Tool Grammar Slots) | 2026 | https\://github.com/ggml-org/llama.cpp/issues/22537 | 2026-12-16 |
| **Microsoft / Guidance AI** | LLGuidance Repository & Lark Syntax Reference | 2025–2026 | https\://github.com/guidance-ai/llguidance/blob/main/docs/syntax.md | 2026-12-16 |
| **Microsoft / Guidance AI** | LLGuidance Fast-Forward & Canonical Tokenization Docs | 2025–2026 | https\://github.com/guidance-ai/llguidance/blob/main/docs/fast\_forward.md | 2026-12-16 |
| **dottxt-ai (Outlines)** | Outlines Structured Generation Backends Docs | 2025–2026 | https\://dottxt-ai.github.io/outlines/latest/features/advanced/backends/ | 2026-12-16 |
| **Dong et al. (MLC / CMU)** | *XGrammar: Flexible and Efficient Structured Generation Engine for LLMs* (MLSys 2025\) | May 2025 | https\://arxiv.org/html/2411.15100v3 | 2026-12-16 |
| **Dong et al. (MLC)** | *XGrammar-2: Dynamic and Efficient Structured Generation Engine for Agentic LLMs* (ACM CAIS 2026\) | Aug 5, 2026 | https\://arxiv.org/pdf/2601.04426 | 2026-12-16 |
| **XGrammar Docs** | EBNF Grammar & Structural Tag Documentation | 2026 | https\://xgrammar.mlc.ai/docs/latest/defining\_structures/ebnf\_grammar.html | 2026-12-16 |
| **Geng et al.** | *JSONSchemaBench: A Rigorous Benchmark of Structured Outputs for Language Models* | 2025 | https\://arxiv.org/html/2501.10868v3 | 2026-12-16 |
| **Tam et al.** | *Let Me Speak Freely? A Study on the Impact of Format Restrictions on Performance of LLMs* (EMNLP 2024\) | Oct 14, 2024 | https\://arxiv.org/pdf/2408.02442 | 2026-12-16 |
| **Dylan Castillo** | *Say What You Mean (Sometimes)* Replication | 2024 | https\://dylancastillo.co/posts/say-what-you-mean-sometimes.html | 2026-12-16 |
| **Park et al.** | *Grammar-Aligned Decoding* (NeurIPS 2024, arXiv:2405.21047) | Nov 2024 | https\://openreview.net/forum?id=5G7ve8E1Lu | 2026-12-16 |
| **Beurer-Kellner et al.** | *Guiding LLMs The Right Way: Fast, Non-Invasive Constrained Generation (DOMINO)* (ICML 2024\) | Feb 2024 | https\://arxiv.org/html/2403.06988v1 | 2026-12-16 |
| **Koo, Liu & He** | *Automata-Based Constraints for Language Model Decoding* (COLM 2024\) | Jul 2024 | https\://arxiv.org/pdf/2407.08103 | 2026-12-16 |
| **Banerjee et al.** | *CRANE: Reasoning with Constrained LLM Generation* (ICML 2025\) | Sep 5, 2025 | https\://arxiv.org/pdf/2502.09061 | 2026-12-16 |
| **Nguyen et al.** | *Thinking Before Constraining: A Unified Decoding Framework (In-Writing)* | May 28, 2026 | https\://arxiv.org/html/2601.07525v2 | 2026-12-16 |
| **Nguyen et al.** | *Constrained Decoding: Harmful or Beneficial? Revisiting Its Impact on LLM Performance* | Oct 2026 | https\://arxiv.org/html/2610.35328v1 | 2026-12-16 |
| **Chavan, A.** | *Constrained Decoding Eliminates Structural Failures in Small LLMs but Reveals a Scale-Dependent Semantic Gap* | Sep 20, 2026 | https\://arxiv.org/html/2609.23742 | 2026-12-16 |
| **Xu & Bouyarmane (Amazon)** | *Trie Automata for Constrained Decoding over Large Finite Sets* (COLM 2026\) | Aug 12, 2026 | https\://arxiv.org/pdf/2608.12574 | 2026-12-16 |
| **GaaD Authors** | *Grammar-as-a-Drafter: More Tokens per Speculative Decoding Step* (Tokenization Drift) | Nov 24, 2026 | https\://arxiv.org/pdf/2611.28349 | 2026-12-16 |
| **EMNLP 2026 Findings** | Constrained-Decoding Energy Decomposition (2026.findings-emnlp.2002) | 2026 | https\://aclanthology.org/2026.findings-emnlp.2002.pdf | 2026-12-16 |
| **KDD 2026** | *Schema Guardrails in the Wild: Empirically Testing Structural Constraints* | Aug 2026 | https\://kdd2026.kdd.org/wp-content/uploads/2026/09/29-Schema-Guardrails-in-the-Wild-Empirically-Testing-Whether-Structural-Constraints-Tame-LLM-Output-Volatility.pdf | 2026-12-16 |
| **Hydra Authors** | Incremental Checking & Repair vs. Post-Hoc Repair (arXiv:2605.15238) | May 2026 | https\://arxiv.org/html/2605.15238v1 | 2026-12-16 |
| **DCCD Authors** | *Draft-Conditioned Constrained Decoding* (arXiv:2603.03305) | Mar 2026 | https\://arxiv.org/pdf/2603.03305 | 2026-12-16 |
| **NYU Shanghai RITS** | DeepSeek Harness v0.2 / DeepInfer Release Note | Sep 29, 2026 | https\://rits.shanghai.nyu.edu/ai/deepseek-open-sources-deepinfer-its-production-inference-engine/ | 2026-12-16 |
| **LyfeAI** | GPT-5.2 / GPT-5-nano & Gemini 3 Pro API Pricing Reference | 2026 | https\://lyfeai.com.au/gpt-5-2-vs-gemini-3-pricing-features-and-how-to-pick-the-right-ai-model/ | 2026-12-16 |
| **Tianpan** | Grammar-Constrained Generation & Output Reliability Review | Apr 16, 2026 | https\://tianpan.co/blog/2026/04/16/grammar-constrained-generation-output-reliability | 2026-12-16 |
| **Ansezz** | Cross-Model Token Counter & o200k\_base / Claude Tokenizer Notes | 2026 | https\://ansezz.com/tools/token-counter/ | 2026-12-16 |

## **Appendix: IOTA-1 Grammar Sketch (LLGuidance Lark)**

### **Design Choices and Engine Portability**

The grammar below targets **LLGuidance Lark**, the most widely supported CFG dialect in December 2026, running natively on **OpenAI Responses API custom tools** (syntax: "lark"), **vLLM** (structured\_outputs.grammar with guidance backend), **SGLang** (\--grammar-backend llguidance, prefixed %llguidance {}), **llama.cpp** (\-DLLAMA\_LLGUIDANCE=ON), **TensorRT-LLM** (llguidance), **Outlines** (default CFG backend), and **XGrammar 0.2+** (Lark structural tags).  
It follows four production design rules: (1) zero \\n or \\r characters anywhere, guaranteeing strictly single-line output without prose preambles or Markdown code fences; (2) explicit single-space threading (SP: " ") with no %ignore, following OpenAI's CFG guidance to prevent double spaces and whitespace loops; (3) strict exclusion of unsupported OpenAI Lark features (no lookarounds, lazy quantifiers, %priority, %template, %declare, or %import); and (4) bounded terminal quantifiers ({0,256}, {1,64}) with flat \*/\+ repetition instead of right-recursion. Lexical disjointness uses LLGuidance's terminal set-difference syntax (IDENT: RAW\_IDENT & \~(ACT\_REQ \| ACT\_OPT \| ROLE)) so reserved act and role words cannot match as plain identifiers; if a target preprocessor omits &/\~, replace IDENT with an explicit exclusion regex or restrict heads to a 263-word CODE terminal and require \# on non-registry identifiers.

### **Full IOTA-1 (**1.0.0-alpha.2**) Grammar Sketch**

```
// For SGLang or llama.cpp with LLGuidance, prepend: %llguidance {}
// For OpenAI Responses API custom tools (syntax: "lark"), omit the directive.

start: (MARKER SP)? stmt (SP stmt)* (HEADER_SEP header_kv (SP header_kv)*)?

// Statements: 10 acts require a head; HI, BYE, ACK allow bare or headed forms
stmt: ACT_REQ SP val_list (SP val_list)? (SP modifier)*
    | ACT_OPT (SP val_list (SP val_list)?)? (SP modifier)*

modifier: ROLE SP role_val
        | kv_pair
        | FLAG

role_val: "(" clause ")"
        | val_list

// Recursive parenthetical clause, e.g.:
// (time of payment-gateway is 812ms max 500ms)
clause: stmt
      | val_list (SP val_list)? (SP modifier)*

val_list: value ("," value)*

value: range_val
     | scalar

range_val: range_bound ".." range_bound

range_bound: ISO_DT | ISO_DATE | ISO_TIME | QTY | NUM | HASH_ID | IDENT

scalar: ISO_DT
      | ISO_DATE
      | ISO_TIME
      | SEMVER
      | QTY
      | NUM
      | QUOTED
      | HASH_ID
      | IDENT

kv_pair: KEY "=" value
header_kv: KEY "=" scalar

// --- Terminals (Uppercase: handled in fast lexer) ---

SP: " "
HEADER_SEP: " | "

// Marker: U+0269 (LATIN SMALL LETTER IOTA, UTF-8 0xC9 0xA9) followed by '1'
MARKER: "ɩ1"

// Exact 13 ACT words
ACT_REQ: "ASK" | "REQ" | "INF" | "PRO" | "ACC" | "REJ" | "DONE" | "ERR" | "CAN" | "DEF"
ACT_OPT: "HI" | "ACK" | "BYE"

// Exact 25 reserved ROLE words
ROLE: "of" | "is" | "by" | "to" | "from" | "in" | "at" | "with" | "via"
    | "as" | "for" | "about" | "if" | "because" | "before" | "after"
    | "due" | "eta" | "n" | "max" | "min" | "per" | "prog" | "pri" | "conf"

// Typed literals (longest-match friendly; no newlines permitted)
ISO_DT: /\d{4}-(?:0[1-9]|1[0-2])-(?:0[1-9]|[12]\d|3[01])T(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?(?:Z|[+-](?:[01]\d|2[0-3]):[0-5]\d)/
ISO_DATE: /\d{4}-(?:0[1-9]|1[0-2])-(?:0[1-9]|[12]\d|3[01])/
ISO_TIME: /(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?(?:Z|[+-](?:[01]\d|2[0-3]):[0-5]\d)?/

SEMVER: /\d{1,4}\.\d{1,4}\.\d{1,4}(?:-[A-Za-z0-9.-]{1,32})?(?:\+[A-Za-z0-9.-]{1,32})?/
QTY: /-?\d{1,12}(?:\.\d{1,6})?(?:%|ms|us|ns|s|m|h|d|B|KB|MB|GB|TB|KiB|MiB|GiB|usd|eur|gbp|jpy|[a-zA-Z]{1,6})/
NUM: /-?\d{1,12}(?:\.\d{1,6})?/

// Bounded single-line quoted text (excludes CR/LF)
QUOTED: /"(?:[^"\\\r\n]|\\["\\\/bfnrt]){0,256}"/

// Disambiguated identifiers (#test_token_refresh), flags (+urgent), keys (id, re)
HASH_ID: /#[A-Za-z0-9_.-]{1,64}/
FLAG: /\+[A-Za-z][A-Za-z0-9_.-]{0,47}/
KEY: /[a-z][a-z0-9_-]{0,31}/

// Plain identifiers & concept codes: disallows consecutive '..' so ranges split cleanly.
// Uses LLGuidance terminal set difference to prevent colliding with ACT/ROLE words.
RAW_IDENT: /[A-Za-z][A-Za-z0-9_\/-]{0,47}(?:\.[A-Za-z0-9_\/-]{1,24}){0,4}/
IDENT: RAW_IDENT & ~(ACT_REQ | ACT_OPT | ROLE)
```

### **Session-Compact Grammar Variant (Enforcing the 30–36% Token Cut)**

To deterministically disallow optional headers and the ɩ1 marker on every message after HI opens a session, replace line 1 (start) with:

```
start: stmt (SP stmt)*
```

### **Porting Notes for GBNF (Fireworks AI / Native** llama.cpp**) and XGrammar EBNF**

To emit GBNF or XGrammar EBNF from the same canonical spec, replace start: with root ::=, convert : to ::=, lowercase rule names, and write MARKER as "\\u02691" (supported in both GBNF and XGrammar EBNF). Because neither GBNF nor XGrammar EBNF supports terminal set difference (& \~), generated GBNF/EBNF targets should either rely on post-hoc validation for ambiguous IDENT matches or adopt Recommendation 3 (explicit 263-word CODE heads plus mandatory sigil prefixes on non-registry identifiers).

### **Explicit Limits: What This Grammar Cannot Express**

Even if all 263 concept words are compiled into the grammar, a context-free grammar cannot enforce:

1. **263-word registry membership on open identifier slots** without syntactic disambiguation separating registry concepts from plain identifiers (me, payment-gateway).  
2. DEF **symbol-table hygiene** (requiring prior alias declaration, preventing shadowing, or rejecting single-use DEF definitions).  
3. **Multi-turn protocol state** (verifying re= references a prior message ID, ACC/REJ matches an open PRO, or HI opened the session before omitting ɩ1 unless the orchestrator swaps grammars per turn).  
4. **Calendar, ordering, and unit invariants** (rejecting 2026-02-30, checking a \<= b and unit compatibility in a..b, or bounding conf to \[0, 1\] and prog to \[0%, 100%\]).  
5. **Factual correctness and literal exactness** (preventing swapped metrics, fabricated IDs, or dropped sub-tasks).

Every production IOTA-1 receiver must therefore pair optional grammar-constrained decoding with the deterministic post-hoc parser and semantic validator recommended in Section 4\.

#### **Works cited**

1. GitHub \- guidance-ai/llguidance: Super-fast Structured Outputs, [https\://github.com/guidance-ai/llguidance](https://github.com/guidance-ai/llguidance)  
2. Trie Automata for Constrained Decoding over Large Finite Sets \- arXiv, [https\://arxiv.org/pdf/2608.12574](https://arxiv.org/pdf/2608.12574)  
3. Using grammar mode \- Fireworks AI Docs, [https\://docs.fireworks.ai/structured-responses/structured-output-grammar-based](https://docs.fireworks.ai/structured-responses/structured-output-grammar-based)  
4. Advanced API features for imported models \- Amazon Bedrock, [https\://docs.aws.amazon.com/bedrock/latest/userguide/custom-model-import-advanced-features.html](https://docs.aws.amazon.com/bedrock/latest/userguide/custom-model-import-advanced-features.html)  
5. GPT-5 New Params and Tools \- OpenAI Developers, [https\://developers.openai.com/cookbook/examples/gpt-5/gpt-5\_new\_params\_and\_tools](https://developers.openai.com/cookbook/examples/gpt-5/gpt-5_new_params_and_tools)  
6. Structured outputs \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/structured-outputs](https://platform.claude.com/docs/en/build-with-claude/structured-outputs)  
7. Custom Structured Outputs \- Mistral documentation, [https\://docs.mistral.ai/inference/conversations/structured-output/custom](https://docs.mistral.ai/inference/conversations/structured-output/custom)  
8. Structured outputs \- Together AI docs, [https\://docs.together.ai/docs/inference/chat/structured-outputs](https://docs.together.ai/docs/inference/chat/structured-outputs)  
9. Structured outputs \- Gemini API \- Google AI Studio, [https\://aistudio.google.com/docs/structured-output](https://aistudio.google.com/docs/structured-output)  
10. Kimi K3.1 Pro: Model Overview, Benchmarks & API Guide \- DeepInfra, [https\://deepinfra.com/blog/kimi-k3-1-pro-model-overview](https://deepinfra.com/blog/kimi-k3-1-pro-model-overview)  
11. Guided Decoding — TensorRT LLM \- NVIDIA GitHub Pages, [https\://nvidia.github.io/TensorRT-LLM/features/guided-decoding.html](https://nvidia.github.io/TensorRT-LLM/features/guided-decoding.html)  
12. llama . cpp / grammars /README.md at master · ggml-org ... \- GitHub, [https\://github.com/ggml-org/llama.cpp/blob/master/grammars/README.md](https://github.com/ggml-org/llama.cpp/blob/master/grammars/README.md)  
13. RESEARCH-structured-output-decoding-2026-06-26.md \- GitHub, [https\://github.com/anthony-chaudhary/fak/blob/main/docs/notes/RESEARCH-structured-output-decoding-2026-06-26.md](https://github.com/anthony-chaudhary/fak/blob/main/docs/notes/RESEARCH-structured-output-decoding-2026-06-26.md)  
14. vllm/docs/features/structured\_outputs.md at main \- GitHub, [https\://github.com/vllm-project/vllm/blob/main/docs/features/structured\_outputs.md](https://github.com/vllm-project/vllm/blob/main/docs/features/structured_outputs.md)  
15. unknown\_url  
16. gpt-5 context-free grammar guide \- Michael Bommarito, [https\://michaelbommarito.com/wiki/models/gpt-5-context-free-grammar-guide/](https://michaelbommarito.com/wiki/models/gpt-5-context-free-grammar-guide/)  
17. Structured Output for LLMs: JSON Mode and Grammar Mode, [https\://fireworks.ai/blog/llm-structured-output-json-grammar-mode](https://fireworks.ai/blog/llm-structured-output-json-grammar-mode)  
18. DeepSeek V4.1 Flash 1017: Model Overview & API Guide \- DeepInfra, [https\://deepinfra.com/blog/deepseek-v4-1-flash-model-overview-integration](https://deepinfra.com/blog/deepseek-v4-1-flash-model-overview-integration)  
19. Automata-based constraints for language model decoding \- arXiv, [https\://arxiv.org/html/2407.08103v1](https://arxiv.org/html/2407.08103v1)  
20. Structured Outputs \- GroqDocs \- Groq Console, [https\://console.groq.com/docs/structured-outputs](https://console.groq.com/docs/structured-outputs)  
21. JSON Mode · Cloudflare Workers AI docs, [https\://developers.cloudflare.com/workers-ai/features/json-mode/](https://developers.cloudflare.com/workers-ai/features/json-mode/)  
22. Create a model response \| OpenAI API Reference, [https\://developers.openai.com/api/reference/resources/responses/methods/create/](https://developers.openai.com/api/reference/resources/responses/methods/create/)  
23. Azure OpenAI reasoning models \- GPT-6 Astra and GPT-5, [https\://learn.microsoft.com/en-us/azure/foundry/openai/how-to/reasoning](https://learn.microsoft.com/en-us/azure/foundry/openai/how-to/reasoning)  
24. GPT-5 New Params and Tools \- openai-cookbook \- GitHub, [https\://github.com/openai/openai-cookbook/blob/main/examples/gpt-5/gpt-5\_new\_params\_and\_tools.ipynb](https://github.com/openai/openai-cookbook/blob/main/examples/gpt-5/gpt-5_new_params_and_tools.ipynb)  
25. LLM Structured Output: JSON Schema and Correctness Tests, [https\://benchlm.ai/blog/posts/test-structured-output](https://benchlm.ai/blog/posts/test-structured-output)  
26. Create chat completion \| OpenAI API Reference, [https\://developers.openai.com/api/reference/resources/chat/subresources/completions/methods/create/](https://developers.openai.com/api/reference/resources/chat/subresources/completions/methods/create/)  
27. pi/packages/ai/README.md at main \- earendil-works \- GitHub, [https\://github.com/earendil-works/pi/blob/main/packages/ai/README.md](https://github.com/earendil-works/pi/blob/main/packages/ai/README.md)  
28. Function calling \| OpenAI API, [https\://developers.openai.com/api/docs/guides/function-calling](https://developers.openai.com/api/docs/guides/function-calling)  
29. Structured model outputs \| OpenAI API, [https\://developers.openai.com/api/docs/guides/structured-outputs](https://developers.openai.com/api/docs/guides/structured-outputs)  
30. Structured Outputs Across AI APIs: OpenAI, Claude, Gemini (2026), [https\://www\.developersdigest.tech/blog/structured-outputs-across-ai-apis-2026](https://www.developersdigest.tech/blog/structured-outputs-across-ai-apis-2026)  
31. Responses API streaming \- the simple guide to "events", [https\://community.openai.com/t/responses-api-streaming-the-simple-guide-to-events/1363122](https://community.openai.com/t/responses-api-streaming-the-simple-guide-to-events/1363122)  
32. Scenarios as Modelling Unit for Grammar-Constrained Model ... \- arXiv, [https\://arxiv.org/html/2612.09756v1](https://arxiv.org/html/2612.09756v1)  
33. ChatOpenAI integration \- Docs by LangChain, [https\://docs.langchain.com/oss/python/integrations/chat/openai](https://docs.langchain.com/oss/python/integrations/chat/openai)  
34. GPT‑5.2 Vs Gemini 3 Pro: Features, Pricing & Use Cases \- LYFE AI, [https\://lyfeai.com.au/gpt-5-2-vs-gemini-3-pricing-features-and-how-to-pick-the-right-ai-model/](https://lyfeai.com.au/gpt-5-2-vs-gemini-3-pricing-features-and-how-to-pick-the-right-ai-model/)  
35. Structured outputs \- Fireworks AI Docs, [https\://docs.fireworks.ai/structured-responses/structured-response-formatting](https://docs.fireworks.ai/structured-responses/structured-response-formatting)  
36. Create Completion \- Fireworks AI Docs, [https\://docs.fireworks.ai/api-reference/post-completions](https://docs.fireworks.ai/api-reference/post-completions)  
37. Create Chat Completion \- Fireworks AI Docs, [https\://docs.fireworks.ai/api-reference/post-chatcompletions](https://docs.fireworks.ai/api-reference/post-chatcompletions)  
38. Best Cheap LLM Inference APIs in 2026: Groq vs Together vs, [https\://essamamdani.com/blog/best-cheap-llm-inference-apis-2026-groq-together-deepinfra-fireworks](https://essamamdani.com/blog/best-cheap-llm-inference-apis-2026-groq-together-deepinfra-fireworks)  
39. Get validated JSON results from models \- Amazon Bedrock, [https\://docs.aws.amazon.com/bedrock/latest/userguide/structured-output.html](https://docs.aws.amazon.com/bedrock/latest/userguide/structured-output.html)  
40. OutputFormat \- Amazon Bedrock \- AWS Documentation, [https\://docs.aws.amazon.com/bedrock/latest/APIReference/API\_runtime\_OutputFormat.html](https://docs.aws.amazon.com/bedrock/latest/APIReference/API_runtime_OutputFormat.html)  
41. Support AWS Bedrock native structured outputs API (outputConfig, [https\://github.com/BerriAI/litellm/issues/21208](https://github.com/BerriAI/litellm/issues/21208)  
42. \[Update\] Structured Outputs now supported on Amazon Bedrock, [https\://dev.classmethod.jp/en/articles/amazon-bedrock-structured-outputs/](https://dev.classmethod.jp/en/articles/amazon-bedrock-structured-outputs/)  
43. GLM-5.3 quickstart \- Together AI docs, [https\://docs.together.ai/docs/glm-5.3-quickstart](https://docs.together.ai/docs/glm-5.3-quickstart)  
44. Create response \- Together AI docs, [https\://docs.together.ai/reference/responses](https://docs.together.ai/reference/responses)  
45. Structured Outputs \- DeepInfra, [https\://docs.deepinfra.com/chat/structured-outputs](https://docs.deepinfra.com/chat/structured-outputs)  
46. Reliable Tool Calling Inference Providers 2026 \- DeepInfra, [https\://deepinfra.com/blog/inference-providers-reliable-tool-calling-structured-outputs](https://deepinfra.com/blog/inference-providers-reliable-tool-calling-structured-outputs)  
47. Structured outputs on the Claude Developer Platform, [https\://claude.com/resources/articles/structured-outputs-on-the-claude-developer-platform](https://claude.com/resources/articles/structured-outputs-on-the-claude-developer-platform)  
48. Strict tool use \- Claude Platform Docs, [https\://platform.claude.com/docs/en/agents-and-tools/tool-use/strict-tool-use](https://platform.claude.com/docs/en/agents-and-tools/tool-use/strict-tool-use)  
49. What Is Structured Output in AI? JSON Schema & Limits \| MLQ.ai, [https\://mlq.ai/glossary/structured-output/](https://mlq.ai/glossary/structured-output/)  
50. Prompt Engineering & Structured Output Glossary, [https\://ccafpreparation.com/glossary/prompt-engineering](https://ccafpreparation.com/glossary/prompt-engineering)  
51. Claude Opus 5.5 \- Claude Platform Docs, [https\://platform.claude.com/docs/en/models/opus-5-5/overview](https://platform.claude.com/docs/en/models/opus-5-5/overview)  
52. Thinking \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/thinking](https://platform.claude.com/docs/en/build-with-claude/thinking)  
53. Prompt caching \- Claude Platform Docs, [https\://platform.claude.com/docs/en/build-with-claude/prompt-caching](https://platform.claude.com/docs/en/build-with-claude/prompt-caching)  
54. Context caching \- Gemini API \| Google AI Studio, [https\://ai.google.dev/gemini-api/docs/generate-content/caching?hl=en\&utm\_source=openai](https://ai.google.dev/gemini-api/docs/generate-content/caching?hl=en&utm_source=openai)  
55. Gemini 3.0 Pro Preview returns 400 INVALID\_ARGUMENT error, [https\://github.com/cline/cline/issues/7551](https://github.com/cline/cline/issues/7551)  
56. Structured output code sample does not work \- Gemini API, [https\://discuss.ai.google.dev/t/structured-output-code-sample-does-not-work/146471](https://discuss.ai.google.dev/t/structured-output-code-sample-does-not-work/146471)  
57. Learn AI in Bits》〈096 \- Structured Outputs \- Apple Podcasts, [https\://podcasts.apple.com/us/podcast/096-structured-outputs-how-to-make-ai-return-valid-json/id6801206709?i=1000803373917\&l=zh-Hant-TW](https://podcasts.apple.com/us/podcast/096-structured-outputs-how-to-make-ai-return-valid-json/id6801206709?i=1000803373917&l=zh-Hant-TW)  
58. How Structured Outputs and Constrained Decoding Work \| LDS, [https\://letsdatascience.com/blog/structured-outputs-making-llms-return-reliable-json](https://letsdatascience.com/blog/structured-outputs-making-llms-return-reliable-json)  
59. HTTP 400 invalid\_request with stateless structured output \- Gemini API, [https\://discuss.ai.google.dev/t/gemini-3-8-flash-interactions-v1beta-http-400-invalid-request-with-stateless-structured-output/184654](https://discuss.ai.google.dev/t/gemini-3-8-flash-interactions-v1beta-http-400-invalid-request-with-stateless-structured-output/184654)  
60. Context caching \- Gemini API \| Google AI Studio, [https\://ai.google.dev/gemini-api/docs/generate-content/caching?hl=tr](https://ai.google.dev/gemini-api/docs/generate-content/caching?hl=tr)  
61. Structured Outputs \- Mistral documentation, [https\://docs.mistral.ai/inference/conversations/structured-output](https://docs.mistral.ai/inference/conversations/structured-output)  
62. Custom structured outputs available for all models, [https\://docs.mistral.ai/resources/release-notes/2025-01-28-custom-structured-outputs-for-all-models](https://docs.mistral.ai/resources/release-notes/2025-01-28-custom-structured-outputs-for-all-models)  
63. Support the Responses API format for the Mistral provider \#5924, [https\://github.com/yetone/magpie/issues/5924](https://github.com/yetone/magpie/issues/5924)  
64. Build a Database Advisor Agent with the DeepWiki Connector (Python), [https\://docs.mistral.ai/resources/cookbooks/mistral-connectors-01-build-a-database-advisor-agent](https://docs.mistral.ai/resources/cookbooks/mistral-connectors-01-build-a-database-advisor-agent)  
65. Structured output \| Mistral Docs, [https\://docs.mistral.ai/studio/agents/capabilities/structured-output](https://docs.mistral.ai/studio/agents/capabilities/structured-output)  
66. Mistral's latest release of reasoning models changed prompt and, [https\://github.com/vercel/ai/issues/8012](https://github.com/vercel/ai/issues/8012)  
67. What is Mistral Large 4? Pricing and Benchmarks \- Activepieces, [https\://www\.activepieces.com/blog/what-is-mistral-large-4-pricing-and-benchmarks](https://www.activepieces.com/blog/what-is-mistral-large-4-pricing-and-benchmarks)  
68. Structured outputs \| SpaceXSI Docs \- Grok API documentation, [https\://docs.x.ai/docs/guides/structured-outputs](https://docs.x.ai/docs/guides/structured-outputs)  
69. Structured outputs \| SpaceXSI Docs \- Grok API documentation, [https\://docs.grok.com/developers/model-capabilities/text/structured-outputs](https://docs.grok.com/developers/model-capabilities/text/structured-outputs)  
70. Using Cohere models via the OpenAI SDK, [https\://docs.cohere.com/docs/compatibility-api](https://docs.cohere.com/docs/compatibility-api)  
71. How do Structured Outputs Work? \- Cohere Documentation, [https\://docs.cohere.com/docs/structured-outputs](https://docs.cohere.com/docs/structured-outputs)  
72. Cohere Text Generation Tutorial, [https\://docs.cohere.com/docs/text-generation-tutorial](https://docs.cohere.com/docs/text-generation-tutorial)  
73. Cohere's Command A Reasoning Model, [https\://docs.cohere.com/docs/command-a-reasoning](https://docs.cohere.com/docs/command-a-reasoning)  
74. Structured Outputs \- Cerebras Inference, [https\://inference-docs.cerebras.ai/capabilities/structured-outputs](https://inference-docs.cerebras.ai/capabilities/structured-outputs)  
75. Chat Completions API \- DeepSeek API Docs, [https\://api-docs.deepseek.com/api/create-chat-completion/](https://api-docs.deepseek.com/api/create-chat-completion/)  
76. Responses API \| DeepSeek API Docs, [https\://api-docs.deepseek.com/api/create-response/](https://api-docs.deepseek.com/api/create-response/)  
77. Structured Outputs \- Type-Safe JSON Responses from AI Models, [https\://openrouter.ai/docs/guides/features/structured-outputs](https://openrouter.ai/docs/guides/features/structured-outputs)  
78. ResponseFormatType in openrouter\_rs::types::response\_format \- Rust, [https\://docs.rs/openrouter-rs/latest/openrouter\_rs/types/response\_format/enum.ResponseFormatType.html](https://docs.rs/openrouter-rs/latest/openrouter_rs/types/response_format/enum.ResponseFormatType.html)  
79. Broadcast generation metadata \- OpenRouter \| Documentation, [https\://openrouter.ai/docs/guides/features/broadcast/generation-metadata](https://openrouter.ai/docs/guides/features/broadcast/generation-metadata)  
80. Response Healing \- Fix Malformed JSON from AI Models, [https\://openrouter.ai/docs/guides/features/plugins/response-healing](https://openrouter.ai/docs/guides/features/plugins/response-healing)  
81. Response Healing: Reduce JSON Defects by 80%+ \- OpenRouter, [https\://openrouter.ai/blog/announcements/response-healing-reduce-json-defects-by-80percent/](https://openrouter.ai/blog/announcements/response-healing-reduce-json-defects-by-80percent/)  
82. OpenRouter API: Structured Outputs Guide \| PDF \| Json \- Scribd, [https\://www\.scribd.com/document/908571289/OpenRouter-md](https://www.scribd.com/document/908571289/OpenRouter-md)  
83. Announcements — OpenRouter Blog, [https\://openrouter.ai/blog/announcements/](https://openrouter.ai/blog/announcements/)  
84. Under the gpt5 model, the completion interface cannot utilize the, [https\://github.com/openai/openai-python/issues/2667](https://github.com/openai/openai-python/issues/2667)  
85. gpt-5.5 under-reports usage.output\_tokens for grammar-constrained, [https\://github.com/openai/openai-openapi/issues/554](https://github.com/openai/openai-openapi/issues/554)  
86. Structured Outputs \- vLLM docs, [https\://docs.vllm.ai/en/v0.24.0/features/structured\_outputs/](https://docs.vllm.ai/en/v0.24.0/features/structured_outputs/)  
87. vLLM Structured Output Not Working: HTTP 200, No JSON, [https\://particula.tech/blog/vllm-structured-output-not-working](https://particula.tech/blog/vllm-structured-output-not-working)  
88. vLLM vs SGLang vs TGI vs TensorRT-LLM in 2026 \| DevOpsNess, [https\://www\.devopsness.com/blog/llm-serving-vllm-vs-sglang-vs-tgi](https://www.devopsness.com/blog/llm-serving-vllm-vs-sglang-vs-tgi)  
89. vllm/vllm/v1/structured\_output/backend\_xgrammar.py at main \- GitHub, [https\://github.com/vllm-project/vllm/blob/main/vllm/v1/structured\_output/backend\_xgrammar.py](https://github.com/vllm-project/vllm/blob/main/vllm/v1/structured_output/backend_xgrammar.py)  
90. Structured Output Reliability at Scale: When JSON Schema Validity, [https\://www\.digitalocean.com/community/tutorials/structured-output-reliability-at-scale](https://www.digitalocean.com/community/tutorials/structured-output-reliability-at-scale)  
91. Structured Output Capacity Planning: Schema Churn & RAM, [https\://gpusmith.com/articles/en/structured-output-capacity-planning-schema-churn-ram](https://gpusmith.com/articles/en/structured-output-capacity-planning-schema-churn-ram)  
92. Structured Output not working with MistralTokenizer (vLLM 0.8.2, V1, [https\://github.com/vllm-project/vllm/issues/15551](https://github.com/vllm-project/vllm/issues/15551)  
93. XGrammar-2: Dynamic and Efficient Structured Generation Engine, [https\://arxiv.org/pdf/2601.04426](https://arxiv.org/pdf/2601.04426)  
94. Every Structured Output Engine Still Needs Field-Level Validation, [https\://www\.beri.net/article/structured-output-engines-buyers-guide-llguidance-xgrammar-outlines-schema-validation](https://www.beri.net/article/structured-output-engines-buyers-guide-llguidance-xgrammar-outlines-schema-validation)  
95. SGLang: Efficient Execution of Structured Language Model Programs, [https\://arxiv.org/pdf/2312.07104](https://arxiv.org/pdf/2312.07104)  
96. Structured Outputs For Reasoning Models, [https\://sglang.org/zh/advanced\_features/structured\_outputs\_for\_reasoning\_models](https://sglang.org/zh/advanced_features/structured_outputs_for_reasoning_models)  
97. 1Introduction \- arXiv, [https\://arxiv.org/html/2601.04426v1](https://arxiv.org/html/2601.04426v1)  
98. SGLang: Efficient Execution of Structured Language Model Programs, [https\://www\.zhongzhuzhou.org/blog/2026-05-21-sglang-technical-review-en/](https://www.zhongzhuzhou.org/blog/2026-05-21-sglang-technical-review-en/)  
99. SGLang: Efficient Execution of Structured Language Model Programs, [https\://arxiv.org/html/2312.07104v2](https://arxiv.org/html/2312.07104v2)  
100. TensorRT-LLM \- docs \- source \- blogs \- tech\_blog \- GitHub, [https\://github.com/NVIDIA/TensorRT-LLM/blob/main/docs/source/blogs/tech\_blog/blog12\_Combining\_Guided\_Decoding\_and\_Speculative\_Decoding.md](https://github.com/NVIDIA/TensorRT-LLM/blob/main/docs/source/blogs/tech_blog/blog12_Combining_Guided_Decoding_and_Speculative_Decoding.md)  
101. TensorRT-LLM/tensorrt\_llm/llmapi/llm\_args.py at main \- GitHub, [https\://github.com/NVIDIA/TensorRT-LLM/blob/main/tensorrt\_llm/llmapi/llm\_args.py](https://github.com/NVIDIA/TensorRT-LLM/blob/main/tensorrt_llm/llmapi/llm_args.py)  
102. llama.cpp/include/llama.h at master · ggml-org/llama.cpp · GitHub, [https\://github.com/ggml-org/llama.cpp/blob/master/include/llama.h](https://github.com/ggml-org/llama.cpp/blob/master/include/llama.h)  
103. Can custom grammars compose with tool calls? \#22408 \- GitHub, [https\://github.com/ggml-org/llama.cpp/discussions/22408](https://github.com/ggml-org/llama.cpp/discussions/22408)  
104. Misc. bug: grammar not applied to content when thinking is ... \- GitHub, [https\://github.com/ggml-org/llama.cpp/issues/22537](https://github.com/ggml-org/llama.cpp/issues/22537)  
105. docs/llguidance.md · rohan23998/llama-cpp-model at main, [https\://huggingface.co/rohan23998/llama-cpp-model/blob/main/docs/llguidance.md](https://huggingface.co/rohan23998/llama-cpp-model/blob/main/docs/llguidance.md)  
106. gpt-oss and grammar \#15341 \- ggml-org llama.cpp \- GitHub, [https\://github.com/ggml-org/llama.cpp/discussions/15341](https://github.com/ggml-org/llama.cpp/discussions/15341)  
107. Deploying and Serving LLMs for Agents \- ChangeGamer, [https\://changegamer.ai/resources/deploying-serving-llms](https://changegamer.ai/resources/deploying-serving-llms)  
108. Jsonschemabench: A Rigorous Benchmark of Structured Outputs, [https\://www\.scribd.com/document/1057837102/2501-10868v3](https://www.scribd.com/document/1057837102/2501-10868v3)  
109. Guiding LLMs The Right Way: Fast, Non-Invasive Constrained, [https\://www\.alphaxiv.org/abs/2403.06988](https://www.alphaxiv.org/abs/2403.06988)  
110. Efficient Dynamic Structured Generation Engine for Agentic LLMs, [https\://arxiv.org/html/2601.04426v3](https://arxiv.org/html/2601.04426v3)  
111. EBNF Grammar \- XGrammar 0.2.9, [https\://xgrammar.mlc.ai/docs/latest/defining\_structures/ebnf\_grammar.html](https://xgrammar.mlc.ai/docs/latest/defining_structures/ebnf_grammar.html)  
112. Releases · mlc-ai/xgrammar \- GitHub, [https\://github.com/mlc-ai/xgrammar/releases](https://github.com/mlc-ai/xgrammar/releases)  
113. 1Introduction \- arXiv, [https\://arxiv.org/html/2411.15100v3](https://arxiv.org/html/2411.15100v3)  
114. Structural Tag Usage \- XGrammar 0.2.9, [https\://xgrammar.mlc.ai/docs/latest/structural\_tag/structural\_tag.html](https://xgrammar.mlc.ai/docs/latest/structural_tag/structural_tag.html)  
115. XGrammar-2: Dynamic and Efficient Structured Generation Engine, [https\://www\.alphaxiv.org/abs/2601.04426](https://www.alphaxiv.org/abs/2601.04426)  
116. X Grammar \| PDF \| Automata Theory \| Computing \- Scribd, [https\://www\.scribd.com/document/1004694945/x-Grammar](https://www.scribd.com/document/1004694945/x-Grammar)  
117. Efficient Dynamic Structured Generation Engine for Agentic LLMs, [https\://arxiv.org/html/2601.04426v2](https://arxiv.org/html/2601.04426v2)  
118. llguidance/docs/syntax.md at main \- GitHub, [https\://github.com/guidance-ai/llguidance/blob/main/docs/syntax.md](https://github.com/guidance-ai/llguidance/blob/main/docs/syntax.md)  
119. ppc64le/linux-v2026.09.0/: llguidance-1.2.0+ppc64le1 metadata and, [https\://wheels.developerfirst.ibm.com/ppc64le/linux-v2026.09.0/llguidance/1.2.0+ppc64le1](https://wheels.developerfirst.ibm.com/ppc64le/linux-v2026.09.0/llguidance/1.2.0+ppc64le1)  
120. Structured Generation Backends \- Outlines, [https\://dottxt-ai.github.io/outlines/latest/features/advanced/backends/](https://dottxt-ai.github.io/outlines/latest/features/advanced/backends/)  
121. outlines/llm.txt at main · dottxt-ai/outlines \- GitHub, [https\://github.com/dottxt-ai/outlines/blob/main/llm.txt](https://github.com/dottxt-ai/outlines/blob/main/llm.txt)  
122. DeepSeek Open-Sources DeepInfer, Its Production Inference Engine, [https\://rits.shanghai.nyu.edu/ai/deepseek-open-sources-deepinfer-its-production-inference-engine/](https://rits.shanghai.nyu.edu/ai/deepseek-open-sources-deepinfer-its-production-inference-engine/)  
123. When Format Constraints Hurt LLMs: A Split Between Agent, [https\://neatguycoding.com/posts/2026-05-18-weaviate-podcast-let-me-speak-freely-with-zhi-rui-tam-weaviate-podcast-108/](https://neatguycoding.com/posts/2026-05-18-weaviate-podcast-let-me-speak-freely-with-zhi-rui-tam-weaviate-podcast-108/)  
124. arXiv:2408.02442v3 \[cs.CL\] 14 Oct 2024, [https\://arxiv.org/pdf/2408.02442](https://arxiv.org/pdf/2408.02442)  
125. XML vs Markdown for LLM Context: 4 Benchmarks, 5 Codebases, [https\://fileconcat.com/blog/xml-vs-markdown-for-llm-context](https://fileconcat.com/blog/xml-vs-markdown-for-llm-context)  
126. Let Me Speak Freely? A Study on the Impact of Format Restrictions, [https\://www\.researchgate.net/publication/382885370\_Let\_Me\_Speak\_Freely\_A\_Study\_on\_the\_Impact\_of\_Format\_Restrictions\_on\_Performance\_of\_Large\_Language\_Models](https://www.researchgate.net/publication/382885370_Let_Me_Speak_Freely_A_Study_on_the_Impact_of_Format_Restrictions_on_Performance_of_Large_Language_Models)  
127. Form Rescued Is Not Content Gained: What Constrained Decoding, [https\://lifeofresearch.com/preprints/149/files/158/form-rescued-is-not-content-gained.pdf](https://lifeofresearch.com/preprints/149/files/158/form-rescued-is-not-content-gained.pdf)  
128. Let Me Speak Freely? A Study on the Impact of Format Restrictions, [https\://arxiv.org/html/2408.02442v1](https://arxiv.org/html/2408.02442v1)  
129. CRANE: Reasoning with constrained LLM generation \- arXiv, [https\://arxiv.org/html/2502.09061v3](https://arxiv.org/html/2502.09061v3)  
130. CRANE: Reasoning with constrained LLM generation \- OpenReview, [https\://openreview.net/forum?id=wKs9fHYxCV](https://openreview.net/forum?id=wKs9fHYxCV)  
131. Say What You Mean: A Response to 'Let Me Speak Freely', [https\://blog.dottxt.ai/say-what-you-mean.html](https://blog.dottxt.ai/say-what-you-mean.html)  
132. Structured outputs can hurt the performance of LLMs \- Dylan Castillo, [https\://dylancastillo.co/posts/say-what-you-mean-sometimes.html](https://dylancastillo.co/posts/say-what-you-mean-sometimes.html)  
133. JSONSchemaBench: A Rigorous Benchmark of Structured Outputs, [https\://arxiv.org/html/2501.10868v3](https://arxiv.org/html/2501.10868v3)  
134. Constrained Decoding: Harmful or Beneficial? Revisiting Its Impact, [https\://arxiv.org/html/2610.35328v1](https://arxiv.org/html/2610.35328v1)  
135. A Unified Decoding Framework for Large Language Models \- arXiv, [https\://arxiv.org/html/2601.07525v2](https://arxiv.org/html/2601.07525v2)  
136. A Unified Decoding Framework for Large Language Models, [https\://www\.researchgate.net/publication/399707382\_Thinking\_Before\_Constraining\_A\_Unified\_Decoding\_Framework\_for\_Large\_Language\_Models](https://www.researchgate.net/publication/399707382_Thinking_Before_Constraining_A_Unified_Decoding_Framework_for_Large_Language_Models)  
137. Grammar-Aligned Decoding \- OpenReview, [https\://openreview.net/forum?id=5G7ve8E1Lu](https://openreview.net/forum?id=5G7ve8E1Lu)  
138. Constrained Sampling for Language Models Should Be Easy \- NIPS, [https\://papers.nips.cc/paper\_files/paper/2025/file/5681251fa039cf49d6d11b906eded1b3-Paper-Conference.pdf](https://papers.nips.cc/paper_files/paper/2025/file/5681251fa039cf49d6d11b906eded1b3-Paper-Conference.pdf)  
139. Appendix \- arXiv, [https\://arxiv.org/html/2603.03305v2](https://arxiv.org/html/2603.03305v2)  
140. Draft-Conditioned Constrained Decoding \- arXiv, [https\://arxiv.org/pdf/2603.03305](https://arxiv.org/pdf/2603.03305)  
141. Guiding LLMs The Right Way: Fast, Non-Invasive Constrained, [https\://arxiv.org/html/2403.06988v1](https://arxiv.org/html/2403.06988v1)  
142. arXiv:2407.08103v3 \[cs.CL\] 5 Aug 2024, [https\://arxiv.org/pdf/2407.08103](https://arxiv.org/pdf/2407.08103)  
143. Constrained Decoding Eliminates Structural Failures in Small LLMs, [https\://arxiv.org/html/2609.23742](https://arxiv.org/html/2609.23742)  
144. Constrained Decoding Eliminates Structural Failures in Small LLMs, [https\://arxiv.org/pdf/2609.23742](https://arxiv.org/pdf/2609.23742)  
145. Grammar-Constrained Generation: The Output Reliability Technique, [https\://tianpan.co/blog/2026/04/16/grammar-constrained-generation-output-reliability](https://tianpan.co/blog/2026/04/16/grammar-constrained-generation-output-reliability)  
146. Breaking the Space Barrier and its Application to Language Model, [https\://arxiv.org/pdf/2610.09139](https://arxiv.org/pdf/2610.09139)  
147. llguidance/docs/fast\_forward.md at main \- GitHub, [https\://github.com/guidance-ai/llguidance/blob/main/docs/fast\_forward.md](https://github.com/guidance-ai/llguidance/blob/main/docs/fast_forward.md)  
148. structured outputs, [https\://aarnphm.xyz/thoughts/structured-outputs](https://aarnphm.xyz/thoughts/structured-outputs)  
149. Grammar Constrained Decoding Imposes a 40% Logit Masking, [https\://janmejai.in/blog/structured-outputs-latency-overhead/](https://janmejai.in/blog/structured-outputs-latency-overhead/)  
150. vLLM vs SGLang: Performance, Features & Deployment Compared, [https\://deepinfra.com/blog/vllm-vs-sglang](https://deepinfra.com/blog/vllm-vs-sglang)  
151. Energy-Aware Benchmarking of Generative Information Extraction, [https\://aclanthology.org/2026.findings-emnlp.2002.pdf](https://aclanthology.org/2026.findings-emnlp.2002.pdf)  
152. Empirically Testing Whether Structural Constraints Tame LLM, [https\://kdd2026.kdd.org/wp-content/uploads/2026/09/29-Schema-Guardrails-in-the-Wild-Empirically-Testing-Whether-Structural-Constraints-Tame-LLM-Output-Volatility.pdf](https://kdd2026.kdd.org/wp-content/uploads/2026/09/29-Schema-Guardrails-in-the-Wild-Empirically-Testing-Whether-Structural-Constraints-Tame-LLM-Output-Volatility.pdf)  
153. Grammar-as-a-Drafter: More Tokens per Speculative Decoding Step, [https\://arxiv.org/pdf/2611.28349](https://arxiv.org/pdf/2611.28349)  
154. Token Counter: Count GPT and Claude Tokens \| ansezz, [https\://ansezz.com/tools/token-counter/](https://ansezz.com/tools/token-counter/)  
155. BPE tokenization explained: build one from scratch and measure, [https\://flaviocopes.com/bpe-tokenization/](https://flaviocopes.com/bpe-tokenization/)  
156. Free AI Token Counter & LLM Cost Calculator \| Token Count, [https\://www\.token-count.com/](https://www.token-count.com/)  
157. Structured outputs \- AI Engineer, [https\://ai.engineer/topics/structured-outputs](https://ai.engineer/topics/structured-outputs)  
158. Hydra: Efficient, Correct Code Generation via Checkpoint ... \- arXiv, [https\://arxiv.org/html/2605.15238v1](https://arxiv.org/html/2605.15238v1)  
159. A Unified Decoding Framework for Large Language Models \- arXiv, [https\://arxiv.org/pdf/2601.07525](https://arxiv.org/pdf/2601.07525)  
160. Support Strict Tools / Grammar · Issue \#6306 · earendil-works/pi, [https\://github.com/earendil-works/pi/issues/6306](https://github.com/earendil-works/pi/issues/6306)  
161. llguidance/sample\_parser/README.md at main \- GitHub, [https\://github.com/guidance-ai/llguidance/blob/main/sample\_parser/README.md](https://github.com/guidance-ai/llguidance/blob/main/sample_parser/README.md)

[image1]: <[image 1 removed from review copy: image/png, 127864 bytes, 620x747, sha256 1914212d841bdcd8ec94dd94f3032d472f36d4cd2592218648044c33d5ddfd6f]>

[image2]: <[image 2 removed from review copy: image/png, 142953 bytes, 620x740, sha256 ed23b747044a469a16b463e5a37e4d431a09ae9bc5b9bfb359e18326a1127348]>

[image3]: <[image 3 removed from review copy: image/png, 143962 bytes, 620x761, sha256 b7860ae0f7869a5812af6a6bd9f7b9773c8e77204f496b173b90e6e79391d8e5]>

[image4]: <[image 4 removed from review copy: image/png, 153320 bytes, 620x338, sha256 557a899ffb1e745d4f616bd13472bdafcc4a6a70a867643a9cac5ca04c22c46a]>