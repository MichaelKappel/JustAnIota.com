# Prompt 2 of 10: Prior art in compact agent protocols, and what IOTA-1 can learn from it

Research date: 16 December 2026. Method: web search and opening each cited page. Every claim drawn from a source has a link. Claims I could not check are marked **[unverified]**. Numbers I worked out myself, not measured by anyone, are marked **[estimate]**.

Limits on this work:
- I could not count tokens myself. No tokenizer library (tiktoken or similar) is installed here, and the ground rules ruled out installing one. So every token figure below is either quoted from a source or marked [estimate].
- I could not call LLM APIs, so I ran no experiments.
- The shared web-search budget ran out near the end. A few planned checks were not done (listed at the end).

---

## 0. Summary of the measured evidence

| Family | Source | What was measured | Headline numbers |
|---|---|---|---|
| Token-oriented formats | TOON README v2.3.0 | Tokens (o200k_base) and retrieval accuracy, 4 models, 209 questions | TOON 76.4% at 2,759 tokens vs JSON 75.0% at 4,587. On deeply nested data TOON is 11.1% *larger* than compact JSON. On flat tables CSV is 5.9% smaller than TOON. |
| Token-oriented formats | Matveev 2026 | TOON vs JSON *generation*, about 20 models | TOON saved 9–28% in 3 of 4 cases but used about 110% more in one (repair loops). 0% one-shot accuracy on deep or non-uniform structures. TOON prompt 4,715 vs 2,772 tokens for JSON (a "prompt tax"). |
| Token-oriented formats | Kutschka & Geiger 2026 | TOON and TRON in agentic tool loops | TOON: up to 18% fewer tokens, minus 1–9 pp accuracy. A "parsing cascade" can erase a whole trajectory's savings. Reasoning models used 8–11% *more* tokens under full compression. |
| Format effects | He et al. 2024 | Plain text, Markdown, YAML and JSON prompts on GPT-3.5 and GPT-4 | Up to 40% variation. GPT-4-32k HumanEval: 76.2 (plain) vs 21.95 (JSON). |
| Format effects | Tam et al. 2024 (EMNLP Industry) | JSON, XML and YAML restrictions | Claude 3 Haiku GSM8K: 86.51 (text) vs 23.44 (JSON schema). Classification can *gain* from JSON. |
| Format effects | Fan 2026 | JSON vs CoT, strong and weak models | Sonnet 4.6 about −0.6 pp, Haiku 4.5 −36.2 pp, Opus 4.7 AIME −5.3 pp. Reasoning first and formatting after recovers 80–87% of the loss. |
| Agent-to-agent formats | Chen et al. (AutoForm) 2024 | Formats the LLM chooses itself vs NL vs KQML-style | Up to 72.7% fewer tokens. **KQML-style prompts used 313.8 tokens vs 115.0 for AutoForm on HotpotQA.** |
| Agent-to-agent formats | Optima (ACL Findings 2025) | Trained concise communication | F1 74.2 at 54.9 tokens vs 25.9 at 543.7 for the debate baseline. Without the readability term, messages degraded. |
| Meta-protocol | Agora 2024 | Negotiated protocols vs NL | Break-even after about 2 uses. 100 agents, 1,000 queries: USD 7.67 vs 36.23. |
| Tool protocols | Anthropic 2025 | MCP tool-definition overhead | 58 tools ≈ 55K tokens. Tool Search cut use by 85%. Tool Use Examples raised accuracy from 72% to 90%. |
| Prompt compression | LLMLingua and successors | Compression vs accuracy | Up to 20x (LLMLingua), 2–5x faithful extractive compression (LLMLingua-2), up to 26x (gist tokens, needs training). |
| Multi-agent failures | MAST (NeurIPS 2025) | 1,642 traces | Premature termination 6.2%, failure to ask for clarification 6.8%, reasoning-action mismatch 13.2%. |
| Human radio procedure | Prinzo et al. 2006 (FAA) | 11,159 ATC transmissions | Readback errors about 2–6% below a complexity of 10, rising to 37% at 16 and 50% at 20+. |

Overall picture: no published study tests a speech-act line protocol like IOTA-1 between frontier LLMs. The nearest evidence (TOON, TRON, AutoForm, Optima, Agora) points the same way as the IOTA-1 test. Compact notations save tokens only when (a) the surface forms tokenize well, (b) the fixed instruction cost is amortized over many messages, and (c) parse failures do not trigger repair rounds. Rigid ACL-style framing has been measured to cost *more* tokens than formats the LLM chooses itself (AutoForm).

---

## 1. Annotated bibliography (30 entries)

### A. Agent communication languages and speech-act designs

**1. KQML (Knowledge Query and Manipulation Language), 1992–1994**
- Finin, T., Fritzson, R., McKay, D., McEntire, R. "KQML as an Agent Communication Language." CIKM '94, ACM. https://research.cs.umbc.edu/kqml/papers/kqmlacl.pdf
- Labrou, Y., Finin, T. "A semantics approach for KQML." https://courses.cs.umbc.edu/771/papers/cikm94.pdf (year not printed on the page; references end in 1994)
- Shapiro, S. C., Chalupsky, H. "KQML – Issues and Review" (1992 revised report). https://cse.buffalo.edu/~shapiro/Papers/kqmlrevised.pdf

*What it optimizes:* interoperability between knowledge-based systems. A message is a parenthesized list: the performative comes first, then keyword parameters (`:sender :receiver :language :ontology :reply-with :in-reply-to :content`). KQML is "opaque to the content of the message". It handles only the speech act and routing, and leaves content to a separate language and ontology. About two dozen reserved performatives in seven categories, "neither a minimal required set nor a closed one". *Measured numbers:* none on tokens or error rates. *Known problems:* the authors' own reports note vague protocol definitions ("only vaguely hint at a discourse protocol"), ontologies missing from the performatives, and an open-ended act set whose added acts every pair of agents must agree on. *Lesson for IOTA-1:* IOTA-1 copies KQML's shape (act, then role/value parameters). It inherits the same risk: acts defined by intuition rather than by observable effects. KQML's `:reply-with`/`:in-reply-to` pair correlates replies explicitly, where IOTA-1's default is "answers the latest message".

**2. FIPA ACL Message Structure Specification (XC00061E, 2001)**
https://www.dca.fee.unicamp.br/projects/sapiens/Resources/Agents/Platforms/FIPA/specs/fipa00061/XC00061E.html

*What it optimizes:* a standard, transport-independent envelope for agent speech acts. Only `performative` is mandatory. Optional fields: sender, receiver, reply-to, content, language, encoding, ontology, protocol, conversation-id, reply-with, in-reply-to, reply-by. The ontology field may be omitted when "the ontology(s) will be commonly understood by the agent community". *Measured numbers:* none. *Lesson:* FIPA names the interaction **protocol** and the **conversation-id** in the message, so a receiver knows where it is in a multi-step exchange. IOTA-1 has no field for "which protocol and step we are in". The English-arm failures in the IOTA-1 test (an agent saying BYE before the second request) are exactly the kind of error protocol state is meant to prevent. FIPA's `reply-by` matches IOTA-1's `due`.

**3. Singh, M. P. "Agent Communication Languages: Rethinking the Principles." IEEE Computer, Dec 1998, pp. 40–47**
https://www.csc2.ncsu.edu/faculty/mpsingh/papers/mas/computer-acl-98.pdf

*Argument:* KQML/FIPA semantics rest on agents' private mental states (beliefs, intentions), which no one can check. "It is impossible to make such a semantics work for agents that must be autonomous and heterogeneous." He proposes social semantics, where acts create and discharge public **commitments**, and argues "protocols are more important than individual communicative acts." *Measured numbers:* none (position paper). *Lesson:* define each IOTA-1 act by the commitment it creates or closes (REQ opens an obligation, ACC accepts it, DONE discharges it, CAN cancels it). Then a validator or the other agent can tell when a conversation is unfinished, and BYE with an open commitment becomes detectably wrong.

**4. Mallick, A., Chebolu, I. "µACP: A Formal Calculus for Expressive, Resource-Constrained Agent Communication." arXiv 2601.00219 (no date printed on the page)**
https://arxiv.org/pdf/2601.00219

*What it optimizes:* a minimal act basis for edge/IoT agents: four verbs (PING, TELL, ASK, OBSERVE), claimed to encode finite-state FIPA protocols (e.g. INFORM→TELL, REQUEST→ASK+TELL, NOT-UNDERSTOOD→PING with an error option). *Measured numbers:* 11–23-byte messages, µs-level encode/decode. No LLM or token measures, and validation is self-described as "limited-scale". *Lesson:* a small act inventory can express FIPA-style protocols. IOTA-1's 13 acts could be audited for redundancy (e.g. INF vs DONE, ASK vs REQ for information) before more are added.

### B. Current agent and tool protocols

**5. JSON-RPC 2.0 Specification**
https://www.jsonrpc.org/specification

*What it optimizes:* a minimal, transport-agnostic request/response envelope. Key features: `id` "is used to correlate the context between the two objects". A request without `id` is a notification and gets no reply. Batches may be answered in any order. Error codes are reserved by range (−32700 parse error, −32600 invalid request, −32601 method not found, −32602 invalid params, −32603 internal, −32000..−32099 implementation-defined). Method names starting "rpc." are reserved. *Measured numbers:* none. *Lessons:* (a) **explicit id correlation** rather than "latest message"; (b) a **typed error taxonomy** that separates "could not parse" from "parsed but unknown method", where IOTA-1 has ERR unknown_concept but no defined parse-error reply; (c) a reserved, explicitly marked namespace prefix.

**6. Model Context Protocol (MCP), base protocol, spec revision 2025-06-18**
https://modelcontextprotocol.io/specification/2025-06-18/basic

*What it optimizes:* a standard way for LLM hosts to call tools and resources. All messages "MUST follow the JSON-RPC 2.0 specification". Request IDs "MUST NOT be null" and "MUST NOT have been previously used by the requestor within the same session". Of note for IOTA-1's dotted-name problem: MCP's `_meta` keys mark namespaces with a **dotted prefix ending in a slash** (e.g. `modelcontextprotocol.io/`), so a dotted name is never confused with a namespace. *Measured numbers:* none in the spec (see entries 9–10 for overhead measurements). *Lesson:* IOTA-1's validator read `returns_nov.csv` as a namespaced code because a dot serves as both namespace separator and filename character. MCP avoids this with a separate terminator (`/`).

**7. Agent2Agent (A2A) Protocol Specification, v0.2.1**
https://google-a2a.github.io/A2A/specification

*What it optimizes:* peer agent collaboration over HTTP using JSON-RPC 2.0, with server-sent events for streaming. Core objects: Task (id, contextId, status, artifacts), Message (role, parts), Part (text, file, data), Artifact. Explicit **task states**: submitted, working, input-required, completed, canceled, failed, rejected, auth-required, unknown. Five are terminal; input-required and auth-required pause the task. Agents advertise capabilities in an **Agent Card** at a well-known URL. *Measured numbers:* none. *Lesson:* A2A separates the conversation (contextId) from the unit of work (taskId) and gives each task a state machine. Under A2A, ending a task early is a visible state change, not a silent BYE. IOTA-1's `prog` role and DONE act approximate this but have no terminal or non-terminal distinction.

**8. Surveys and taxonomies of LLM agent protocols (MCP, ACP, A2A, ANP, Agora and others)**
- Ehtesham, A., Singh, A., Gupta, G. K., Kumar, S. "A survey of agent interoperability protocols: MCP, ACP, A2A, ANP." arXiv 2505.02279v2 (May 2025). https://arxiv.org/html/2505.02279v2
- Yang, Y. et al. "A Survey of AI Agent Protocols." arXiv 2504.16736v3 (June 2025). https://arxiv.org/html/2504.16736v3
- Sander, L., Gidey, H. K., Lenz, A., Knoll, A. "A Technical Taxonomy of LLM Agent Communication Protocols." arXiv 2606.19135. https://arxiv.org/pdf/2606.19135

*Content:* ACP (IBM/BeeAI's Agent Communication Protocol) is characterized as RESTful HTTP with "structured multipart messages with MIME-typed parts". ANP uses JSON-LD and decentralized identifiers. Yang et al. list efficiency (latency, throughput, resource use) as one of seven evaluation dimensions and note that natural-language flexibility "tends to add substantial computational overhead". Sander et al. say schema negotiation adds "token overhead and latency". *Measured numbers:* **none of the three surveys reports any token-cost or reliability measurement**; all comparisons are qualitative. *Lesson:* the main protocol families standardize the *envelope* (JSON), not a compact content language. The space IOTA-1 targets, a compact token-efficient content language for LLM-to-LLM messages, has no measured prior protocol. Note: I could not verify the reported merger of ACP into A2A under the Linux Foundation in 2025 **[unverified]**.

**9. Anthropic Engineering: "Code execution with MCP" (Jones & Kelly, 4 Nov 2025) and "Advanced tool use" (24 Nov 2025)**
- https://www.anthropic.com/engineering/code-execution-with-mcp
- https://anthropic.com/engineering/advanced-tool-use

*What was measured:* loading every MCP tool definition up front and passing every intermediate result through the model is costly. Moving work into code execution cut one workflow from about 150,000 to about 2,000 tokens (98.7%). In "Advanced tool use", five MCP servers (58 tools) consumed about 55K tokens before the conversation began, and Anthropic saw 134K internally. A Tool Search Tool that loads definitions on demand cut token use by 85% and raised MCP-eval accuracy (Opus 4: 49%→74%; Opus 4.5: 79.5%→88.1%). **Adding worked tool-use examples raised accuracy on complex parameters from 72% to 90%.** *Lesson:* this is the same "fixed instruction cost" problem as IOTA-1's 1,500-token primer. The fix that worked was **loading definitions on demand** plus **examples rather than prose specs**.

**10. Ding, Z., Zhu, M., Liu, Y. "Network and Systems Performance Characterization of MCP-Enabled LLM Agents." arXiv 2511.07426v1 (Oct 2025)**
https://arxiv.org/html/2511.07426v1

*What was measured:* prompt tokens per request with MCP tools enabled run from 13,826 (Gemini 1.5 Flash-8B) to 122,331 (Gemini 2.0 Flash). Completion-to-prompt ratios fall to 0.18–4.46%, versus an 11.1% median for general traffic. "Prompt size grows roughly linearly with the number of enabled tools." *Lesson:* in agent systems, **input context dominates cost**, and system-prompt or tool text is re-read on every call. Counting only message text, as the IOTA-1 test did, leaves out the largest cost term (see Lesson 2).

### C. Token-oriented and structured data formats

**11. TOON (Token-Oriented Object Notation) README, @toon-format/toon v2.3.0**
https://cdn.jsdelivr.net/npm/@toon-format/toon@2.3.0/README.md

*What it optimizes:* a lossless encoding of the JSON data model for LLM *input*. It uses YAML-like indentation and, for uniform arrays, a header that declares **length and fields once**, e.g. `hikes[3]{id,name,distanceKm}:`, followed by CSV-style rows. *Measured numbers (o200k_base, the same tokenizer as the IOTA-1 test):* mixed-structure track: TOON 227,830 tokens vs JSON 291,711 (−21.9%), but vs compact JSON 198,546 (**+14.7%**, TOON larger). Flat track: TOON 67,778 vs CSV 63,997 (CSV 5.9% smaller). Retrieval accuracy (209 questions, 4 models): TOON 76.4%, JSON 75.0%, YAML 74.5%, compact JSON 73.7%, XML 72.1%. Per-model results vary (on gemini-3-flash-preview, XML scored highest at 98.1% and TOON 96.7%). Comprehension only, not generation. The README says TOON is not the best choice for deeply nested or non-uniform data. *Lesson:* (a) compact notations beat *pretty-printed* JSON easily but often lose to *compact* JSON, which is the fair baseline. (b) The token win comes almost entirely from **declaring a table's schema once**. (c) An explicit count (`[N]`) is presented as a reliability aid.

**12. Matveev, I. "Token-Oriented Object Notation vs JSON: A Benchmark of Plain and Constrained Decoding Generation." arXiv 2603.03306v1 (Feb 2026)**
https://arxiv.org/html/2603.03306

*What was measured:* LLM *generation* of TOON vs plain JSON vs constrained-decoding JSON, about 20 models, 4 cases, 10 runs each, up to 3 repair cycles. Tokens (prompt plus completion): TOON saved 22%, 9% and 28% in three cases but used **about 110% more** in the invoice case (3,626 vs 1,723) because of repair loops. One-shot accuracy for TOON was **0%** on the deeply nested "company" case and the "invoice" case. The TOON prompt carries an instruction overhead (e.g. 4,715 vs 2,772 tokens for one model), so TOON "only achieves a positive token trade-off when the generated output is large enough". "Efficient when it works, but expensive when it fails." *Lesson:* this closely mirrors the IOTA-1 data-handoff result (+116%): a learned-from-prompt notation fails on a share of outputs, and each repair or cascade cost outweighs the per-message savings. It is the strongest published analogue to the IOTA-1 test.

**13. Kutschka, L., Geiger, B. C. "Notation Matters: A Benchmark Study of Token-Optimized Formats in Agentic AI Systems." arXiv 2605.29676v2 (June 2026)**
https://arxiv.org/html/2605.29676

*What was measured:* TOON and TRON (Token Reduced Object Notation, which defines shared object shapes once as classes, e.g. `class A: id,name,distanceKm` then `A(1,"Blue Lake Trail",7.5)`) replacing JSON for tool schemas, calls and results. Four benchmarks (BFCL, MCPToolBenchPP, MCP-Universe, StableToolBench), five open-weight model setups. TOON: up to 18% fewer tokens, accuracy −1 to −9 pp (Mistral-Small-24B on BFCL fell from 88.8% to 52.7%). TRON: up to 27% fewer, but **up to 21% more** where few schemas repeat (the class header costs more than it saves). Under full compression (the model also writes the format), reasoning setups used **8–11% more tokens than JSON**. A "parsing cascade" occurs: one failed parse triggers a reasoning iteration whose payload can wipe out a trajectory's savings ("two or three such iterations"). *Lesson:* (a) header or declaration costs (IOTA-1's DEF lines, the marker, the primer) pay off only with repetition. (b) A failure in one line must not cascade. The IOTA-1 test saw that cascade directly: a rejected line's DEFs and id were dropped, so later lines failed too.

**14. He, J., Rungta, M., Koleczek, D., Sekhon, A., Wang, F. X., Hasan, S. "Does Prompt Formatting Have Any Impact on LLM Performance?" arXiv 2411.10541 (Nov 2024)**
https://arxiv.org/html/2411.10541v1

*What was measured:* plain text, Markdown, YAML and JSON prompt templates on GPT-3.5 and GPT-4 variants. Up to 40% variation for GPT-3.5 on code translation. GPT-4-32k HumanEval: 76.2 (plain text) vs 21.95 (JSON). GPT-4-1106 MMLU: 73.9 (JSON) to 81.2 (Markdown). Different model series transfer poorly (IoU often below 0.2). *Lesson:* the best format is **model-specific**. An IOTA-1 result on Opus 5.5 alone says little about other models, and a format tuned for one model family may hurt another.

**15. Tam, Z. R., Wu, C.-K., Tsai, Y.-L., Lin, C.-Y., Lee, H.-y., Chen, Y.-N. "Let Me Speak Freely? A Study on the Impact of Format Restrictions on Performance of Large Language Models." EMNLP 2024 Industry Track, pp. 1218–1236**
https://aclanthology.org/2024.emnlp-industry.91 · https://arxiv.org/html/2408.02442v3

*What was measured:* format restrictions (JSON, XML, YAML) significantly lowered reasoning accuracy. Claude 3 Haiku GSM8K: 86.51 (text) vs 23.44 (JSON schema). LLaMA-3-8B: 75.13 vs 48.90. In GPT-3.5 JSON mode, the "answer" key came before "reason" 100% of the time. Parse errors were *not* the main cause. Classification tasks *improved* under JSON (Gemini 1.5 Flash DDXPlus 41.6→60.3). Mitigation: reason in natural language first, then convert. *Lesson:* a format with a closed vocabulary helps "pick one of N" acts (ACC/REJ, state codes) and can hurt open reasoning. IOTA-1 should keep reasoning outside the wire format.

**16. "The Format Tax" (Lee, D'Antoni, Berg-Kirkpatrick, arXiv 2604.03616, Apr 2026) and "Capacity, Not Format" (Fan, arXiv 2606.09410, June 2026)**
- https://arxiv.org/abs/2604.03616
- https://arxiv.org/pdf/2606.09410

*What was measured:* format-requesting instructions *alone* cause most of the accuracy loss in open-weight models, and "most recent closed-weight models show little to no format tax" (abstract; per-model numbers not read). Fan: the cost depends on spare capacity. Claude Sonnet 4.6 MATH-Hard 88.7% (JSON) vs 89.3% (CoT); Haiku 4.5 −36.2 pp; GPT-4o-mini −28.0 pp. Even Claude Opus 4.7 lost 5.3 pp on AIME under JSON. Reasoning first and formatting after recovered 80–87% of the loss. *Lesson:* for frontier models like Opus 5.5 the tax is likely small but not zero on hard tasks. For smaller models it may be large. IOTA-1 should tell agents to settle content before encoding, and its tests should include a weaker model.

**17. Sui, Y. et al. "Table Meets LLM: Can Large Language Models Understand Structured Table Data?" WSDM 2024 (Microsoft Research blog summary)**
https://microsoft.com/research/blog/improving-llm-understanding-of-structured-data-and-exploring-advanced-prompting-methods

*What was measured:* table serializations (NL with separators, Markdown, JSON, XML, HTML). Delimiter formats (CSV/TSV) underperformed HTML by 6.76%. Even GPT-4 peaked at 65.43% across seven structural tasks, and models are imperfect even at counting rows and columns. Few-shot examples helped consistently. *Lesson:* LLMs read tables reliably only with explicit structure cues. A compact table literal for IOTA-1 should carry a header and a count rather than bare comma lists. (I read only the blog, not the full paper.)

### D. Prompt compression

**18. LLMLingua family (Microsoft): LLMLingua (Jiang et al., arXiv 2310.05736) and LLMLingua-2 (Pan et al., arXiv 2403.12968)**
- https://arxiv.org/html/2310.05736v2
- https://arxiv.org/html/2403.12968v2
- Project page: https://www.microsoft.com/en-us/research/project/llmlingua/

*What it optimizes:* shortening prompts before they reach a black-box LLM. LLMLingua uses a small LM's perplexity with a budget controller (keeps instruction and question, drops demonstrations first) and reports up to 20x compression. GSM8K at 5x: 79.08 EM vs 78.85 full-shot. BBH loses 13.2 points at 7x. LLMLingua-2 treats compression as binary token classification ("preserve or discard"), so the output contains only original words. The authors argue this guarantees faithfulness and avoids the hallucination risk of abstractive rewriting. It gets 2–5x compression and 1.6–2.9x end-to-end speedups, with MeetingBank QA 86.92 vs 87.75 uncompressed. The project page states LongLLMLingua gives "17.1% performance improvement with 4x compression". Venues (EMNLP 2023 and ACL 2024) are suggested but not confirmed on the pages I opened **[unverified]**. *Lesson:* the most dependable compression **keeps original surface tokens and drops filler**. It does not invent a new code. Rare words, numbers and entities carry the information. IOTA-1's "copy literals exactly" rule matches this. The compression ratios come from dropping redundancy, which suggests a "terse English" baseline may capture most of IOTA-1's possible gain.

**19. Gist tokens and Selective Context**
- Mu, J., Li, X. L., Goodman, N. "Learning to Compress Prompts with Gist Tokens." NeurIPS 2023. https://proceedings.neurips.cc/paper_files/paper/2023/hash/3d77c6dcc7f143aa2154e7f4d5e22d68-Abstract.html · https://arxiv.org/abs/2304.08467v3
- Li, Y., Dong, B., Lin, C., Guerin, F. "Compressing Context to Enhance Inference Efficiency of Large Language Models" (Selective Context). https://arxiv.org/html/2310.06201

*What was measured:* gist tokens compress a prompt into learned virtual tokens, up to 26x, with up to 40% fewer FLOPs and "minimal loss in output quality". This **requires training the model** with modified attention masks. Selective Context drops low self-information phrases. At 50% reduction: memory −36%, time −32%, BERTScore −0.023, and 3.8% of tuples unfaithful. Its own case study shows smaller memory savings (about 20%) than the abstract. *Lesson:* the large ratios (20–26x) need either white-box training or per-message compression models, neither of which IOTA-1 can use. A primer-taught language competes in the 1–2x zone, where tokenizer fit dominates. Gist tokens are also the closest analogue to "compressing the primer": a learned or cached representation of a fixed instruction block.

### E. Emergent, negotiated and non-text agent-to-agent communication

**20. Chen, W. et al. "Beyond Natural Language: LLMs Leveraging Alternative Formats for Enhanced Reasoning and Communication" (AutoForm). arXiv 2402.18439v3 (June 2024)**
https://arxiv.org/pdf/2402.18439

*What was measured:* letting the LLM *choose* a non-NL format raised single-model reasoning accuracy by 3.3–5.7% and cut multi-agent communication tokens by **up to 72.7%** (GPT-4 to GPT-3.5, HotpotQA) at similar RougeL. Agents produced structured messages with "@" addressing and verb-like action labels that resemble KQML. Yet **KQML-style prompts used more tokens than AutoForm (313.8 vs 115.0 on HotpotQA).** With GPT-3.5 as initiator, results were similar to or slightly below NL. *Lesson:* this is the most direct published evidence for IOTA-1. A prescribed ACL-style syntax was measured to cost almost 3x the tokens of formats the model picked itself. Large token savings came from letting the model pick task-fitted structure, not from imposing a fixed grammar. IOTA-1 should leave room for such free structure (e.g. a free text body or table) rather than force every content type into act-role-value slots.

**21. Chen, W. et al. "Optima: Optimizing Effectiveness and Efficiency for LLM-Based Multi-Agent System." Findings of ACL 2025, pp. 11534–11557**
https://aclanthology.org/2025.findings-acl.601 · https://arxiv.org/html/2410.08115v2

*What was measured:* agents trained with a reward for task performance, a token-count penalty and readability (base-model LM loss). On 2WikiMultiHopQA: F1 74.2 at 54.9 tokens vs 25.9 at 543.7 for multi-agent debate, about 2.8x better at about 10% of the tokens. Up to 90% token reduction across tasks. Trained agents drifted to compact structured layouts (lists, JSON-like). Removing the readability term produced messages that were "sometimes unreadable, contained incorrect information". (Llama 3 8B, trained.) *Lesson:* large efficiency gains are possible, but they were found by **optimizing against task success and tokens together**, not designed by hand. A readability anchor is needed to stop drift. For IOTA-1 this argues for deriving the vocabulary from what frontier agents actually write tersely, then measuring it.

**22. Marro, S., La Malfa, E., Wright, J., Li, G., Shadbolt, N., Wooldridge, M., Torr, P. "A Scalable Communication Protocol for Networks of Large Language Models" (Agora). arXiv 2410.11905v1 (Oct 2024)**
https://arxiv.org/html/2410.11905v1

*What it optimizes:* the "Agent Communication Trilemma" of versatility, efficiency and portability. Agora uses "standardised routines for frequent communications, natural language for rare communications", with **protocol documents** (plain-text specs identified by SHA1 hash) negotiated between agents. *Measured numbers:* two-agent weather demo: negotiating and implementing cost USD 0.043 vs USD 0.020 per NL exchange, so Agora is cheaper after more than about two uses. 100-agent network, 1,000 queries: USD 7.67 vs 36.23 (about 5x). Natural-language traffic was still 54% of Agora's cost. *Lesson:* (a) treat a compact protocol as a **per-channel choice that has to pay for itself**. (b) Identify the agreed vocabulary by hash or version. (c) Keep English as the fallback for the rare case. This is a direct template for IOTA-1's HI handshake and `reg=` header.

**23. Pham, C. et al. "Let Models Speak Ciphers: Multiagent Debate through Embeddings" (CIPHER). ICLR 2024**
https://iclr.cc/virtual/2024/poster/17640 · https://arxiv.org/html/2310.06272v2

*What it optimizes:* sending the probability-weighted embedding vector instead of a sampled token, so no information is lost by sampling. 0.5–5.0% gains over natural-language debate on LLaMA-2-70B and LLaMA-65B (e.g. GSM8K 66.0 vs 64.8). It works only between models sharing a tokenizer and vocabulary, and is unreadable without mapping back. *Lesson:* the boundary case. Going beyond text gains little accuracy and loses interoperability and auditability. A text protocol like IOTA-1 is right to stay human-readable.

**24. GibberLink (ElevenLabs hackathon project, Feb 2025)**
- https://en.wikipedia.org/wiki/Gibberlink
- https://elevenlabs.io/blog/what-happens-when-two-ai-voice-assistants-have-a-conversation

*What it is:* two voice agents that recognize each other as AIs switch from speech to data-over-sound (the ggwave library) while keeping the same LLM thread. Claimed "error-proof communication that's 80% more efficient". That claim comes from a social-media post with no stated method **[unverified claim; no measurement published]**. *Lesson:* the useful design pattern is the **handshake-gated switch**. Start in the universal mode (speech, English), and move to the compact mode only once both sides confirm they support it. IOTA-1's HI already does this. It should also be able to switch *back*.

**25. Cemri, M. et al. "Why Do Multi-Agent LLM Systems Fail?" (MAST). NeurIPS 2025 (spotlight)**
https://neurips.cc/virtual/2025/loc/san-diego/poster/121528 · https://arxiv.org/html/2503.13657v3

*What was measured:* 1,642 traces from 7 multi-agent frameworks, a taxonomy of 14 failure modes, human κ = 0.88. Inter-agent misalignment includes failure to ask for clarification (6.8%), task derailment (7.4%), reasoning-action mismatch (13.2%), conversation reset (2.2%) and ignored input (1.9%). Task verification includes **premature termination (6.2%)**, no or incomplete verification (8.2%) and incorrect verification (9.1%). *Lesson:* the English-arm failures in the IOTA-1 test (BYE after the first report) are a known, common failure class (premature termination), not a quirk. A protocol that makes open work explicit can address it directly. This may be IOTA-1's strongest selling point: reliability, not tokens.

### F. Tokenization evidence

**26. Tokenizer effects on cost and accuracy**
- Petrov, A., La Malfa, E., Torr, P. H. S., Bibi, A. "Language Model Tokenizers Introduce Unfairness Between Languages." arXiv 2305.15425 (NeurIPS 2023 per the proceedings listing; I opened only the arXiv page). https://arxiv.org/abs/2305.15425v1
- Singh, A. K., Strouse, D. "Tokenization counts: the impact of tokenization on arithmetic in frontier LLMs." arXiv 2402.14903 (Feb 2024). https://arxiv.org/abs/2402.14903

*What was measured:* the same content tokenizes to lengths differing "up to 15 times" across languages over 17 tokenizers, and byte-level models still differ by more than 4x. How digits are chunked changes GPT-3.5/GPT-4 arithmetic accuracy (right-to-left via comma separation helps), and the gap shrinks with scale. *Lesson:* BPE tokenizers are trained mostly on English and code, so **byte savings do not become token savings** for unusual strings. The IOTA-1 test shows this directly: in ci-triage IOTA-1 used 20% fewer bytes but 7.5% more tokens, at 2.9 bytes per token vs English's 3.8. A token-efficient language must be built from strings the tokenizer already treats as single tokens: common English words and common code idioms, not novel glyphs, sigils and glued compounds.

### G. Human controlled languages and brevity codes

**27. ASD-STE100 Simplified Technical English**
https://asd-ste100.org/about_STE.html

*What it optimizes:* comprehension by non-native readers of maintenance manuals, for safety. It has a dictionary of roughly 900 approved words, each with "one meaning and one part of speech", about 1,200 listed non-approved words with alternatives, and 53 writing rules. It "permits the use of company or project-related terms that are not listed in the dictionary" as **technical nouns and technical verbs**. *Measured numbers:* none on the page (a commonly cited 20-word sentence limit was not confirmed **[unverified]**). *Lesson:* STE is the human precedent for IOTA-1's design: a small core lexicon with one meaning per word, plus a governed way to add domain terms (IOTA-1's DEF). STE also lists *non-approved* words with replacements. IOTA-1's registry could list common synonyms that map to the canonical code (e.g. "failed, failing, broken → fail"), so agents normalize rather than reply ERR unknown_concept.

**28. Aviation radiotelephony: standard phraseology and readback/hearback (SKYbrary, citing ICAO Annex 10)**
- https://skybrary.aero/articles/read-back-or-hear-back
- https://skybrary.aero/articles/standard-phraseology

*What it optimizes:* safety-critical exactness over a noisy, shared channel. Readback: "the receiving station repeats a received message or an appropriate part thereof back". The required items are the high-consequence literals: clearances, runway, altimeter settings, SSR codes, levels, headings, speeds. Hear-back error: the sender fails to catch a wrong readback, and silence "is perceived by most flight crews as an implicit confirmation". "Ambiguous or non-standard phraseology is a frequent causal or contributory factor in aircraft accidents and incidents." *Lesson:* (a) confirmation is required only for a *named, small set of critical literal types*, not for everything. (b) Silence must never count as confirmation. For IOTA-1: an optional readback of critical literals (ids, times, amounts) in ACC/ACK. The rule "a message without re= answers the latest" is a form of implicit confirmation that aviation explicitly rejects.

**29. Prinzo, O. V., Hendrix, A. M., Hendrix, R. "The Outcome of ATC Message Complexity on Pilot Readback Performance." FAA DOT/FAA/AM-06/25, Nov 2006**
https://www.faa.gov/sites/faa.gov/files/data_research/research/med_humanfacs/oamtechreports/200625.pdf

*What was measured:* 11,159 transmissions, of which 688 (about 6%) had faulty readbacks. Error rates were about 2–6% at complexity values below 10, then climbed steeply: 10.84% at 11, 19.16% at 13, 37.31% at 16, 50% at 20+. Recommendation: shorter, less complex messages. *Lesson:* for human listeners, error rates jump once a single transmission packs too many information elements. Whether LLM receivers have a similar knee is untested (open question below). IOTA-1's rule "use the fewest statements", which encourages packing many statements per line, should be tested against a per-line complexity cap.

**30. Brevity codes, Q codes and telegraph codebooks**
- Multi-service tactical brevity code (Wikipedia, citing ATP 1-02.1 / MCRP 3-30B.1 / NTTP 6-02.1 / AFTTP 3-2.5, ALSSA, 25 Apr 2025). https://en.wikipedia.org/wiki/Multi-service_tactical_brevity_code
- Q code (Wikipedia). https://en.wikipedia.org/wiki/Q_code
- "Compression, Correction, Confidentiality, and Comprehension: A Modern Look at Telegraph Codebooks." Draft paper hosted on Steven M. Bellovin's Columbia University page (the author is inferred from the page's location; the draft text I read did not print the author or a year). https://www.cs.columbia.edu/~smb/papers/codebooks.pdf

*What they optimize:* brevity codes give "concise, easily understood terms" (e.g. WILCO, "Will comply with received instructions"; BINGO, a "prebriefed fuel state"). They "are not officially binding across services" and some carry different meanings in different contexts, which the manual flags per entry. Q codes (1912 London Radiotelegraph Convention) are three letters starting with Q. The same code is a statement or, "followed by a question mark", a question. Code ranges are **partitioned by service** (QAA–QNZ aeronautical, QOA–QQZ maritime, QRA–QUZ all services), so namespaces never collide. Telegraph codebooks swapped phrases for single codewords because telegrams were billed per word (1903 rules: a word is up to ten pronounceable characters). They fought transmission errors with **minimum letter differences** between codewords (two letters in the ABC 6th edition, three in a 1961 Czech code, which allowed correction), check digits on numbers, and "mutilation tables". The case *Primrose v. Western Union* (1894): the codeword BAY ("I have bought") was corrupted into the plain word BUY, and the recipient bought more wool. The loss was about $20,000. *Measured numbers:* none on error rates in these sources. *Lessons:* (a) **the billing unit shapes the code**. Codebook compilers optimized for the tariff's definition of a "word", just as IOTA-1 must optimize for the tokenizer's definition of a token, not for characters. (b) Codes that differ by one symbol yet have different meanings are dangerous, and a code that collides with a plain word (BAY/BUY) is the classic failure. (c) Reserve namespaces by disjoint, explicit ranges or prefixes. (d) One code serving as both question and statement (Q-code "?") is a compact precedent for IOTA-1's `?` unknown.

---

## 2. Lessons for IOTA-1

Each lesson names its sources (entry numbers above) and **one** concrete change.

### Lesson 1: Optimize for the tokenizer's unit, not for characters
**Evidence:** IOTA-1 itself (20% fewer bytes, 7.5% more tokens in ci-triage, at 2.9 vs 3.8 bytes per token). Tokenizers favor English and code strings (26). TOON beats pretty JSON but loses to compact JSON on nested data under the same o200k_base tokenizer (11). Telegraph compilers optimized for the tariff's definition of a word (30).
**Change (vocabulary):** run a **tokenizer audit of the registry and the surface syntax**. Each core code, act word and role word should be a single token in o200k_base and the other target tokenizers, or be replaced by the nearest single-token English word. Drop the non-ASCII marker `ɩ1` (U+0269 is two UTF-8 bytes, and a glyph that rare likely costs extra tokens **[estimate; not measured]**) in favor of no marker after HI. Make the `#` sigil optional for snake_case identifiers unless they collide with a registry code. Publish the audit table with the spec, so every surface choice comes with a measured token count.

### Lesson 2: The fixed cost must be counted and must pay for itself
**Evidence:** TOON's "prompt tax" (4,715 vs 2,772 tokens) makes it pay off only on large outputs (12). TRON's header costs more than it saves with few repeats, up to +21% (13). MCP tool definitions consume about 55K tokens up front, and on-demand loading cut 85% (9). In agent loops, input is re-read on every call: completion-to-prompt ratios of 0.18–4.46% (10). Agora breaks even after about two uses (22).
**Change (conversation rules plus measure):** add a **break-even rule** to the spec: use IOTA-1 on a channel only when the expected number of messages makes it cheaper, otherwise use terse English. Report the primer cost as *primer tokens × model calls* in every evaluation. *Worked example [estimate]:* if each of two agents makes three model calls per conversation, a 1,500-token primer is processed about 6 × 1,500 = 9,000 input tokens per conversation (before any prompt caching), against message-text totals of about 130–270 tokens in the IOTA-1 test. The primer cost recurs in *every* conversation, so it is not recovered across conversations. Even an IOTA-1 that saved the targeted 15% of ci-triage English (about 32 tokens per conversation) would fall short of an uncached 9,000-token primer cost by a factor of about 280 **[estimate]**. Break-even needs conversations long enough that the savings within each one exceed that conversation's primer cost. Caching discounts would change this; I could not verify current cache pricing **[unverified]**.

### Lesson 3: Prescribed ACL-style syntax has been measured to cost more than model-chosen compact formats, so allow free structure
**Evidence:** AutoForm: KQML-style 313.8 tokens vs 115.0 for model-chosen formats, and up to 72.7% savings vs NL (20). Optima's trained agents converged on lists and JSON-like layouts, not speech-act grammar (21). Agora keeps NL for rare cases (22). KQML's open performative set needed per-pair agreement (1).
**Change (grammar):** add a first-class **text body for content without a code**, e.g. `INF #topic "terse English here"`, and allow it wherever a frame would need new DEFs. Make the rule "never guess an unknown code" resolve to *falling back to a quoted text value* rather than an ERR unknown_concept round trip. Each such round trip costs a full message pair.

### Lesson 4: Add a table literal that declares its schema once
**Evidence:** TOON's savings come mostly from `name[N]{fields}:` headers with CSV-style rows. On flat tables CSV is about 6% smaller still (11). TRON uses class headers (13). LLMs read tables more reliably with explicit structure cues (17). IOTA-1 was worst (+116%) on data-handoff, the task with a per-region breakdown.
**Change (grammar):** define a table value, e.g. `tbl[4]{region,returns,rate}(eu,812,6.8%;us,...)`, with an explicit row count and field header. Teach it in the primer with one example. The count doubles as a check that no row was dropped.

### Lesson 5: Decide content first, then encode
**Evidence:** format restrictions lower reasoning accuracy (15). Format instructions alone cause most of the loss in open models (16). Capacity matters: Opus 4.7 −5.3 pp on AIME, Haiku −36 pp, and reasoning first recovers 80–87% (16). Formatting effects are model-specific (14).
**Change (primer):** add one instruction: *"Work out what you need to say in your own reasoning first; then write only the IOTA-1 lines."* Keep any reason-style fields after the content they explain (the `because` role) but never require the answer before the reasoning. Test on at least one smaller model.

### Lesson 6: Isolate faults, and make namespaces unambiguous
**Evidence:** TOON's parse failures cascade into extra reasoning rounds that erase a trajectory's savings (13), and repairs doubled tokens in one case (12). The IOTA-1 test lost DEFs and ids from rejected lines, so later lines failed. JSON-RPC separates parse errors from unknown-method errors and reserves prefixes explicitly (5). MCP marks namespaces with a dotted prefix *terminated by `/`* (6). Q codes partition namespaces into disjoint ranges (30).
**Change (grammar plus validator):** (a) **statement-level fault isolation**: a validator rejects only the bad statement, and a DEF or header id on a line is kept if it parses on its own. (b) Namespaced codes use a separator that never occurs in identifiers, e.g. `ns/code` or `ns:code` from a closed, listed set of namespace prefixes. Any token with a dot is then a bare identifier (this fixes the `returns_nov.csv` case that caused most of the 19 failures). (c) Define `ERR parse` (with the offending statement index) as distinct from `ERR unknown_concept`.

### Lesson 7: Make open work explicit so premature termination is detectable
**Evidence:** premature termination is 6.2% of failures in 1,642 traces, and failure to ask for clarification 6.8% (25). Both English failures in the IOTA-1 test were of this kind. Singh: acts should create and discharge public commitments, and "protocols are more important than individual communicative acts" (3). A2A's explicit task states (input-required, completed and so on) (7). FIPA's protocol and conversation-id fields (2).
**Change (conversation rules):** give each act a **commitment semantics** in the primer. REQ/ACC opens a commitment with an id. DONE, REJ and CAN close it. **BYE is invalid while a commitment is open.** The receiver replies `ERR open_commitment re=<id>` instead of ending. This is cheap (no extra tokens in a correct conversation) and targets the one failure class observed in the test.

### Lesson 8: Correlate by explicit id, not "latest message"
**Evidence:** JSON-RPC's `id` "is used to correlate the context" (5). MCP forbids reusing request ids in a session (6). KQML and FIPA use `reply-with`/`in-reply-to` (1, 2). Aviation rejects silence or implicit acknowledgement as confirmation (28).
**Change (conversation rules):** keep the "answers the latest message" default only when **exactly one** request is open. Require `re=` whenever two or more commitments are open, and require short sender-chosen ids (`id=1`, `id=2`) on every REQ and PRO.

### Lesson 9: Read back critical literals, and cap per-line complexity (to be tested)
**Evidence:** ICAO readback covers a named set of high-consequence literals only (28). Human readback error rates rise steeply once one transmission holds more than about 10 complexity units (29). Codebook errors came from near-identical codewords and code/plain-word collisions (BAY→BUY) (30). STE uses one meaning per word (27).
**Change (vocabulary plus conversation rule):** (a) registry rule: **no two core codes within edit distance 1 of each other, and no core code equal to an everyday English word with a different meaning**. (b) An optional `+rb` flag on REQ and PRO asks the receiver to echo the critical literals (ids, times, amounts, URLs) in its ACC. The receiver checks the echo, and a mismatch triggers ERR. Whether LLM receivers need this, and where their complexity knee lies, is untested (see open questions). The flag lets an experiment measure it.

### Lesson 10: Negotiate the vocabulary and teach by example
**Evidence:** Agora identifies protocol documents by hash and negotiates per channel (22). A2A agent cards and MCP capability negotiation declare what a peer supports (6, 7). FIPA/KQML carry `ontology` and `language` (1, 2). STE adds governed technical nouns and verbs (27). Worked examples raised Anthropic tool accuracy from 72% to 90% (9). Few-shot examples help table reading (17). TOON relies on a one-shot example (12).
**Change (primer plus handshake):** (a) the HI handshake exchanges `reg=<registry version or hash>` and the list of optional features in use (tables, `+rb`). A peer that lacks a feature gets plain fallback, as with the GibberLink handshake (24). (b) Rebuild the primer around **3–4 full worked conversations** (a two-request handoff, a scheduling exchange with ranges, an error and recovery), with the prose rules cut to a short reference. Then measure whether this lowers the validator failure rate.

---

## 3. Open questions no source answers

1. **Does any compact speech-act line format beat terse English in tokens between frontier LLMs at all, once the primer is counted per model call?** No study measures this (the protocol surveys report no token data). The test needs a "terse English" arm (no pleasantries, literals verbatim), not only "concise English", plus total input-and-output tokens across all model calls.
2. **What is the break-even conversation length** for a 1,500-token (or a 300-token core) primer, with and without prompt caching, on real per-call accounting? Agora gives a two-use break-even for its setting only.
3. **Which surface forms are single tokens across the tokenizers in use** (o200k_base, Claude's, Llama's, Gemini's)? The registry needs a measured audit. TOON publishes o200k_base counts only.
4. **Do LLM receivers have a "complexity knee" like the human readback data** (statements or literals per line beyond which errors climb)? The FAA data are human-only.
5. **Does IOTA-1's explicit commitment state cut premature termination** (the English failure class) compared with English carrying the same rule in prose? This would separate the value of the *rule* from the value of the *notation*.
6. **How much of IOTA-1's token overhead comes from validator-driven or DEF-driven repair turns, versus the steady-state cost per line?** This needs logging of failures and their downstream messages, as Kutschka & Geiger did for TOON.
7. **Do format effects on frontier closed models (Opus 5.5) carry over to smaller or open models** in agent-to-agent messaging? The format-tax papers suggest a large gap, but none test speech-act formats.
8. **Is human auditability worth a measured token premium?** CIPHER and GibberLink show non-text channels give up readability, and Optima shows drift without a readability anchor. No source quantifies the trade-off in operator terms (time to audit, error detection by humans).
9. **Does a table literal (TOON-style) generated by an LLM keep row-count and literal fidelity** in multi-turn handoffs? TOON's published benchmark covers comprehension, not generation. Matveev's generation results were poor on nested data.
10. **Does letting agents choose their own compact structure within IOTA-1's envelope** (AutoForm-style) beat a fixed grammar on tokens without hurting validator pass rates?

---

## 4. What I could not do or verify

- **No token counts of my own:** no tokenizer is installed, and installing one was not allowed. Token costs of `ɩ1`, ISO timestamps and specific codes are unmeasured (marked [estimate]).
- **No experiments:** I cannot call LLM APIs.
- **Search budget ran out** before I could check: current Anthropic prompt-caching prices; the ACP-into-A2A merger (2025); Chain-of-Draft and other "terse reasoning" papers; ICAO Doc 4444/9432 primary texts (used SKYbrary instead); the DTIC "Pilot-Controller Communication Errors" report (the fetch failed at its site); STE's sentence-length limits.
- **Venues not confirmed** on the pages opened: LLMLingua (EMNLP 2023?), LLMLingua-2 (ACL Findings 2024?), AutoForm, Selective Context, Petrov et al. (NeurIPS 2023 per the proceedings listing, page not opened).
- **Partially read pages:** several arXiv HTML pages are longer than the fetch window (about 100K characters). Late sections and appendices of He et al., Kutschka & Geiger, LLMLingua, AutoForm, MAST and Yang et al. were not read.
- **The GibberLink "80% more efficient" figure** has no published method and is reported as a claim only.
- **The codebook paper's author** is inferred from where it is hosted (Bellovin's Columbia page), not from the text.
