# **Agent Communication Languages and Protocols: Prior Art for IOTA-1**

## **Summary**

Thirty years of agent communication prior art point to one design conclusion for IOTA-1: operate as a compact payload codec inside existing transport protocols rather than competing with them, and retire the closed global concept registry (**inference**). Production LLM systems—anchored by MCP (2026-07-28, approaching 500 million monthly SDK downloads per its maintainers, **reported**)  
1  
and A2A (v1.0.1, 150+ backing organizations, **reported**)  
3  
—have converged on typed JSON or Protobuf envelopes carrying free-text or JSON-Schema payloads  
5  
, absorbing competing transports such as IBM's ACP within five months (**reported**)  
6  
. Three numbers define where IOTA-1 can win: (1) upfront tool-schema injection burns **55,000–134,000 tokens** in production MCP deployments (**measured** by Anthropic)  
8  
; (2) optional headers and markers consumed **30%–36%** of IOTA-1's tokens in its first agent test, while **22.6%** of lines failed parsing (**measured**, project baseline); and (3) adding TOON-style tabular factoring cuts a 25-record CI failure payload by **38.0%** in o200k\_base pre-tokens versus minified JSON and **24.0%** versus concise English (**measured**)  
10  
. Repositioning IOTA-1 as a headerless text/x-iota-1 payload codec with tabular records and Lark CFG decoding targets the exact niche where compact, deterministic messaging wins (**inference**).

## **Findings**

### **1\. Landscape Overview and Version Audit (as of December 16, 2026\)**

Every major agent communication paradigm across three decades divides cleanly into two eras: classical symbolic speech-act languages built for deterministic BDI (Belief–Desire–Intention) software agents (1993–2005), and LLM-era interoperability protocols, model APIs, and orchestration frameworks (2023–2026) (**reported**)  
5  
. Auditing every protocol and framework requested in the brief as of December 16, 2026 reveals rapid consolidation across 2025–2026. IBM's Agent Communication Protocol (ACP) merged into Google and the Linux Foundation's Agent2Agent (A2A) protocol in August 2025  
6  
; Microsoft archived AutoGen in November 2026 in favor of Microsoft Agent Framework  
14  
; Oxford's Agora meta-protocol stalled in open beta after March 2025  
16  
; and both MCP and A2A converged under the Linux Foundation's Agentic AI Foundation (AAIF) as complementary vertical (agent-to-tool) and horizontal (agent-to-agent) standards (**reported**)  
18  
.

| System | Era / Layer | Status & Verified Version (Dec 2026\) | Wire Framing & Transport | Message Types / Performatives | Vocabulary & Semantics | Typing & Validation | NL in Envelope? | Adoption |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| **KQML** | Classical ACL | Historical; 1993 DARPA / 1997 Labrou–Finin spec 21 | Lisp s-expression (ASCII); transport-agnostic 12 | 41 (1993) / 36 (1997) speech-act performatives 24 | External :ontology (Ontolingua) \+ :language 12 | Envelope keywords only; content opaque 12 | Permitted; built for formal logic 23 | 1990s academic/DARPA; faded 26 |
| **FIPA-ACL (+ SL / KIF)** | Classical ACL | IEEE committee (2005); specs Dec 2002 (SC00061G, SC00037J, SC00008); JADE 4.6.0/4.6.5 27 | String s-expr (SC00070), XML (SC00071), Bit-Efficient (SC00069) over IIOP/HTTP 31 | 22 communicative acts (4 primitives: inform, request, confirm, disconfirm) 33 | External :ontology \+ FIPA-SL or KIF content 12 | Structural parser; BDI semantics unimplemented in JADE 34 | Often ad-hoc strings in JADE practice 35 | Academic MAS & niche grids; rare in industry 36 |
| **MCP** | LLM Vertical (Agent–Tool) | Active (AAIF); spec 2026-07-28 18 | Stateless JSON-RPC 2.0 over stdio or Streamable HTTP (\_meta \+ HTTP headers) 38 | RPC methods (tools/\*, resources/\*, prompts/\*, server/discover, subscriptions/listen, ext. tasks/\*) 38 | JSON Schema 2020-12 inputSchema \+ free-text description 5 | Strict JSON Schema 2020-12 validation on params 42 | Yes (descriptions, prompts, text tool results) 5 | De-facto standard (\~500M monthly SDK downloads per maintainers) 1 |
| **A2A** | LLM Horizontal (Agent–Agent) | Active (AAIF); spec v1.0.1 (May 2026; v1.0.0 Mar 2026\) 3 | Protobuf model (a2a.proto) over JSON-RPC 2.0, gRPC, or HTTP+JSON/REST 18 | 11 operations \+ 8 active/terminal TaskState values (no speech-act verbs on Message) 45 | Signed Agent Card skills (free text) \+ MIME mediaType \+ optional JSON Schema 5 | ProtoJSON/Protobuf envelope; optional data schema 5 | Yes — parts\[\].text is default 5 | 150+ orgs, 22k+ stars, AWS/Azure/GCP native 4 |
| **ACP (IBM / BeeAI)** | LLM Horizontal (Agent–Agent) | Merged into A2A (Aug 25, 2025); repo archived Aug 27, 2025; final SDK 1.0.3 6 | Plain HTTP REST (OpenAPI 3.1: POST /runs, GET /agents) 6 | 7 Run states (created…awaiting…completed/failed) 6 | Agent Manifest (/.well-known/agent.yml) \+ MIME multipart bundles 5 | OpenAPI 3.1 \+ MIME content\_type (unverified claim) 6 | Yes (text/plain parts) 6 | Replaced by A2A in BeeAI 6 |
| **ANP** | LLM Open Network | Active community; spec 1.2 (Profiles P1–P9); PyPI anp 1.0.6 (Oct 2026\) 52 | JSON-RPC 2.0 over HTTPS \+ did:wba/did:web \+ RFC 9421 sigs \+ E2EE 53 | RPC methods (direct.send, group.\*, anp.negotiate, domain OpenRPC) 53 | ad.json (narrowed JSON-LD in v1.1) \+ OpenRPC schemas 5 | Strict profile \+ DID/VC crypto validation \+ OpenRPC 5 | Yes (NaturalLanguageInterface or text/plain) 53 | Niche community (\~1.5k spec repo stars) 55 |
| **Agora** | LLM Meta-Protocol | Research prototype / stalled; agora-protocol/python 0.2.0 (last commit Mar 2025\) 16 | Minimal HTTPS POST JSON (protocolHash, protocolSources, body) 61 | Binary response status (success/failure); routines defined in PDs 61 | Plain-text Protocol Documents (YAML \+ free text / OpenAPI), SHA-1 hashed 61 | PD-dependent; structured error triggers NL fallback 63 | Yes (protocolHash: null or bootstrap/fallback) 61 | Academic reference (69 stars on Python SDK) 17 |
| **OpenAI Responses API** | Model API | Active (required for GPT-6 Astra/Sol; GPT-5+ native); Chat Completions legacy 66 | HTTPS JSON (/v1/responses) flat typed items (function\_call, custom\_tool\_call) 67 | Roles (developer/user/assistant) \+ tool call/output items 67 | Per-call JSON Schema \+ free-text descriptions, OR Lark/regex CFG 70 | Constrained decoding (strict: true JSON Schema or Lark CFG via LLGuidance) 71 | Yes (input\_text/output\_text or raw custom input) 67 | Ubiquitous industry baseline 73 |
| **Anthropic Messages API** | Model API | Active; anthropic-version: 2026-10-21 (Claude Opus 5.5) 74 | Stateless HTTPS JSON (/v1/messages) typed content blocks (tool\_use/tool\_result) 74 | Roles (user/assistant) \+ tool\_use/tool\_result \+ stop\_reason 74 | Per-call JSON Schema input\_schema \+ descriptions \+ input\_examples 77 | Grammar-constrained decoding GA (strict: true, output\_config.format) 73 | Yes (text blocks alongside native JSON input) 75 | Ubiquitous industry baseline 73 |
| **Google Gemini API** | Model API | Active; Interactions API \+ generateContent REST (Gemini 3/4) 78 | HTTPS JSON steps (function\_call) or parts (functionCall \+ thought\_signature) 79 | Roles (user/model) \+ function\_call/function\_result steps 79 | Per-call OpenAPI/JSON Schema subset \+ free-text descriptions 78 | response\_format JSON Schema \+ tool\_choice: "validated" 78 | Yes (text parts alongside native JSON arguments) 79 | Ubiquitous industry baseline 73 |
| **AutoGen / Microsoft Agent Framework** | Multi-Agent Framework | AutoGen archived Nov 20, 2026 (0.7.5); replaced by MAF Python 1.26.0 / .NET 1.28.0 14 | In-process Pydantic JSON objects (BaseChatMessage/ChatMessage); MCP/A2A at edges 84 | AutoGen: 5 ChatMessage types (Text, MultiModal, Stop, ToolCallSummary, Handoff) 85 | Free text \+ optional Pydantic StructuredMessage / response\_format 84 | Pydantic model\_validate() on envelopes; optional structured outputs 84 | Yes (content: str default) 88 | AutoGen retired; MAF GA Apr 2026 15 |
| **LangGraph** | Multi-Agent Framework | Active; PyPI 1.3.3 (Dec 11, 2026); langgraph-supervisor-py archived Sep 2026 90 | Shared graph State \+ LangChain message dicts; A2A v1.0 in LangSmith Server 92 | 4 message types (System, Human, AI, Tool) \+ Command(goto, update) \+ interrupt() 94 | Python TypedDict/Pydantic state \+ NL messages \+ JSON tool calls 93 | Python state types \+ response\_schema on interrupt() (\>=1.2.12) 93 | Yes (NL in messages channel) 94 | Massive (\~712M total PyPI downloads, \~63M/mo) 98 |
| **CrewAI** | Multi-Agent Framework | Active; PyPI 1.15.52 (Dec 11, 2026\) 99 | In-process tool calls (Delegate/Ask coworker) \+ native A2A client/server 101 | 2 delegation tools (Delegate work, Ask question) \+ Task/TaskOutput 101 | Role/goal/backstory prose \+ optional output\_pydantic on Task 104 | Pydantic tool schemas (string-only fields; known LLM dict errors) 102 | Yes — pure NL task & context strings 102 | High (\~56.5k stars, \~1.38M/mo PyPI Jul 2026\) 106 |

### **2\. Classical Speech-Act ACLs: KQML, FIPA-ACL, FIPA-SL, and KIF**

Classical multi-agent systems of the 1990s and early 2000s attempted to solve inter-agent interoperability from first principles using Austin and Searle's speech-act theory (**reported**)  
11  
. Examining how these thoroughly specified languages were meant to work—and why they failed to move beyond academic labs—supplies direct engineering guardrails for IOTA-1.

#### **KQML (Knowledge Query and Manipulation Language)**

Originating in DARPA's Knowledge Sharing Effort (KSE) in 1993 and revised by Labrou and Finin in 1997 (UMBC TR CS-97-03), KQML established the enduring three-layer split between a communication layer (:sender, :receiver, :reply-with, :in-reply-to, :from, :to), a message layer (the performative plus :language and :ontology), and an opaque content layer (**reported**)  
12  
. Messages used Lisp-style ASCII s-expressions with unordered :keyword value pairs  
12  
. The 1993 specification defined **41 performatives**  
25  
, trimmed to **36 reserved performatives** in the 1997 revision across discourse (ask-if, ask-one, ask-all, tell, achieve, subscribe, advertise), intervention (error, sorry, standby, discard), and facilitation (register, unregister, transport-address, broker-one/all, recruit-one/all, recommend-one/all) (**reported**)  
24  
. Externally, every agent appeared to manage a Virtual Knowledge Base (VKB) of beliefs and goals, and validation checked only outer KQML keywords while treating :content as opaque syntax (**reported**)  
12  
.  
KQML proved that separating communicative intent from domain content is clean in principle, yet it faded in practice for four documented reasons. First, Cohen and Levesque (1995) demonstrated that KQML omitted **commissives**—agents had no primitive to promise or commit to an action, and simulating promises via tell downgraded binding commitments into mere predictions (**reported**)  
111  
. Second, early KQML lacked formal semantics, causing incompatible project dialects to proliferate (**reported**)  
113  
. Third, Labrou, Finin, and Peng (1999) noted that KQML's "religious non-commitment" to any content language blocked composing new acts, and that standardizers prioritized formal semantics while neglecting reusable naming, registration, and authentication services—leaving every team to build bespoke plumbing (**reported**)  
12  
. Fourth, KQML imposed substantial message and parsing overhead, estimated at **150–400 bytes** minimum per message in a 2026 comparative analysis (**reported**)  
11  
.

#### **FIPA-ACL, FIPA-SL, and KIF**

Formed in 1996 to address KQML's gaps and transitioned to an IEEE Standards Committee in 2005 (under IEEE rules, standards not revised within 10 years move to inactive status)  
30  
, FIPA ratified its core agent communication stack in December 2002 (**reported**)  
27  
. SC00061G standardized **13 ACL message parameters**, making only performative mandatory and reserving the X- prefix for user extensions  
117  
, paired with three normative encodings: String (SC00070), XML (SC00071), and Bit-Efficient (SC00069)  
31  
. SC00037J defined **22 communicative acts** formalized in modal BDI logic via feasibility preconditions (FP) and rational effects (RE), all built from **4 primitive acts** (inform, request, confirm, disconfirm) (**reported**)  
12  
. Unlike KQML, FIPA eliminated direct VKB edits (insert, delete-all) and moved discovery and registration out of the ACL into platform services (AMS/DF), while adopting **FIPA-SL (**SC00008**)** as a reserved modal and first-order content language so actions—such as (action (agent-identifier :name agent-b) (...))—and compound acts could be formally composed (**reported**)  
23  
. Alongside FIPA-SL, **KIF (Knowledge Interchange Format)**—specified by Genesereth and Fikes (1992 v3.0; 1998 dpANS NCITS.T2/98-004, later evolved into ISO/IEC 24707 Common Logic)—served as a Lisp-syntax prefix first-order predicate calculus interlingua (forall, exists, \=\>, row variables, and meta-quoting) designed to translate between heterogeneous knowledge bases (**reported**)  
23  
.  
In real-world engineering, FIPA-ACL's formal machinery broke down under three compounding structural failures. First, Munindar Singh (1998) and Michael Wooldridge (2000) exposed the **semantic verification problem**: mentalistic BDI semantics cannot be checked in open multi-agent systems because an external observer cannot inspect an autonomous program's private beliefs or enforce sincerity (**reported**)  
114  
. As a direct consequence, **JADE**—the dominant FIPA runtime (v4.6.0 official release; v4.6.5 community fork)  
28  
—implemented FIPA-ACL message syntax and performative constants **without implementing FIPA-ACL's formal semantics** (**reported**)  
32  
.  
Second, Stefan Poslad (2007) documented severe **sublayer fragmentation and overhead**: FIPA lacked a unified semantic model across its message syntax, modal-logic performatives, and AUML interaction protocols (which omitted workflow split/merge constructs and broke cancel semantics across multi-message exchanges), while imposing **200–500 bytes** minimum message overhead and heavy parsing cost (**reported**)  
11  
. Third, **developer friction drove flight to plain syntax and web standards**: authoring JADE's parallel Java Concept, AgentAction, and Predicate ontology classes required enough boilerplate that JADE programmers routinely fell back to sending raw strings or Java-serialized objects inside :content (**reported**)  
35  
. Enterprise distributed systems moved overwhelmingly to lightweight syntactic HTTP/REST and JSON web services, confining FIPA-ACL to academic MAS courses and niche simulations such as power-grid control (**reported**)  
36  
.

### **3\. Current LLM-Era Protocols, Model APIs, and Multi-Agent Frameworks**

The 2024–2026 LLM ecosystem discarded mentalistic BDI logic entirely and settled on what a September 2026 rubric survey calls a shared equilibrium: **"typed envelope, typed parameters, free-text semantics"** (**reported**)  
5  
. Because frontier LLMs already understand natural language, modern protocols optimize transport, discovery, authentication, streaming, and schema-enforced parameter validation rather than formal belief calculus (**inference**).

#### **Model Context Protocol (MCP — spec 2026-07-28)**

Introduced by Anthropic in November 2024 and donated as a founding project to the Linux Foundation's Agentic AI Foundation (AAIF) on December 9, 2025, MCP serves as the **vertical integration layer** connecting a single agent host to external tools, resources, and prompts (**reported**)  
18  
. Its latest stable revision, 2026-07-28 (released July 28, 2026), executed an instructive architectural simplification: MCP **removed protocol-level sessions**, retired the initialize/notifications/initialized handshake and Mcp-Session-Id header, removed ping, and **deprecated Roots, Sampling, and Logging** (SEP-2577) (**reported**)  
1  
. Every JSON-RPC 2.0 request over stdio or Streamable HTTP is now **stateless and self-contained**, carrying io.modelcontextprotocol/protocolVersion, clientInfo, and clientCapabilities inside params.\_meta, mirrored into required HTTP routing headers (Mcp-Method, Mcp-Name, Mcp-Param-\*) so load balancers can route without parsing bodies (**reported**)  
38  
. Asynchronous long-running calls moved into an official io.modelcontextprotocol/tasks extension with five states (working, input\_required, completed, failed, cancelled) and explicit polling via tasks/get and tasks/update (**reported**)  
38  
. Typing and validation rely on a TypeScript canonical spec and mandatory **JSON Schema 2020-12** validation on tool inputSchema, while natural language travels inside tool descriptions, prompts, and text tool results (**reported**)  
5  
.  
MCP succeeded rapidly through LSP-inspired simplicity and near-universal vendor support, approaching **500 million monthly downloads** across Tier 1 SDKs by July 2026, with TypeScript and Python SDKs each surpassing **1 billion cumulative downloads** (**reported** by MCP maintainers)  
1  
. Yet production deployment exposed the single largest token-efficiency bottleneck in current agent architectures: **upfront tool-schema context pollution**, because every connected MCP server injects its full JSON Schema catalog into the model's prompt on every turn (**reported**)  
128  
.  
![][image1]  
Anthropic's November 2025 engineering report documented **55,000–134,000 tokens** of upfront MCP tool definitions in internal setups (starting with 58 tools at \~55,000 tokens, plus \~17,000 tokens for Jira alone; secondary analysis of Anthropic's catalog puts the spread at \~740 tokens per GitHub tool and \~1,900 per Slack tool, **measured** by Anthropic)  
8  
. Independently, the July 2026 mcp-turnstile benchmark against the MCP 2026-07-28 release candidate measured **33,709 tokens** for 72 tools (**6.6×** the 5,075-token minimal descriptor floor), whereas a progressive-discovery mediator (tool\_search \+ tool\_load behind a 209-token index) cut per-task tokens by **97.4%–97.8%** (**measured**)  
130  
. In a 75-run vendor benchmark on Claude Sonnet 4 across five read-only GitHub tasks, Scalekit measured a 43-tool MCP server burning **4× to 32×** more tokens than a bare CLI (44,026 vs. 1,365 tokens on repository info) and completing only **72%** of runs versus **100%** for CLI+Skills—though all 7 MCP failures (28%) were remote TCP connection timeouts rather than MCP protocol errors (**measured** by vendor benchmark)  
131  
.  
To contain both schema bloat and bulky intermediate tool responses, Anthropic introduced **Tool Search Tool** (cutting a 50+-tool setup by **85%** to \~8,700 tokens while lifting Claude Opus 4 MCP accuracy from **49% to 74%** and Opus 4.5 from **79.5% to 88.1%**, **measured** by Anthropic; a competing vendor benchmark by Stacklok later warned that keyword-only BM25/regex search degraded to 30%–34% accuracy across thousands of tools compared to hybrid semantic search, **measured** by vendor benchmark)  
8  
alongside **Programmatic Tool Calling / Code Execution** (cutting average tokens by **37%**, from 43,588 to 27,297, on complex multi-step tasks and lifting GIA accuracy from **46.5% to 51.2%**, plus an illustrative data-moving workflow dropping from **150,000 to 2,000 tokens / 98.7%**, though independent reviewers noted Anthropic did not disclose the measurement method for that 150K→2K example; **measured** by Anthropic)  
134  
. Bifrost's vendor Code Mode benchmark corroborated **58.2%–92.8%** input-token cuts across 96–508 tools (1.15M down to 83K average input tokens/query at 508 tools; **measured** by vendor benchmark)  
136  
. For IOTA-1, the economic lesson is direct: **a fixed 1,700-token primer competes on the same input-context budget as tool schemas, so compact wire savings pay off only when the primer is compact, prompt-cached, or amortized over multi-record and multi-turn exchanges** (**inference**).

#### **Agent2Agent (A2A — spec v1.0.1) and Agent Communication Protocol (ACP — merged and archived)**

Google launched A2A on April 9, 2025 as the **horizontal peer-delegation layer**, donated it to the Linux Foundation on June 23, 2025, shipped stable v1.0.0 on March 12, 2026 and patch v1.0.1 in May 2026 (tagged May 26, published May 28), and joined AAIF alongside MCP in August 2026 (**reported**)  
3  
. A2A v1.0 unified its canonical data model in Protocol Buffers (specification/a2a.proto) across three wire bindings—JSON-RPC 2.0, gRPC, and HTTP+JSON/REST (POST /message:send, preferred media type application/a2a+json)—requiring an A2A-Version: 1.0 HTTP header on every call (an omitted header defaults to 0.3 and returns \-32009 on 1.0-only servers; **reported**)  
3  
. Agents publish capabilities, skills, accepted MIME modes, auth schemes, and JWS/RFC 8785 cryptographic signatures in an **Agent Card** at /.well-known/agent-card.json (**reported**)  
3  
. Work executes as an opaque stateful **Task** transitioning across **8 active or terminal states** (TASK\_STATE\_SUBMITTED, TASK\_STATE\_WORKING, TASK\_STATE\_INPUT\_REQUIRED, TASK\_STATE\_AUTH\_REQUIRED, TASK\_STATE\_COMPLETED, TASK\_STATE\_FAILED, TASK\_STATE\_CANCELED, TASK\_STATE\_REJECTED, plus TASK\_STATE\_UNSPECIFIED) controlled by **11 abstract operations** (SendMessage, SendStreamingMessage, GetTask, ListTasks, CancelTask, SubscribeToTask, four push-notification config calls, and GetExtendedAgentCard) (**reported**)  
44  
. Crucially for IOTA-1, A2A v1.0 replaced kind discriminators with a Protobuf oneof **Part** carrying exactly one of text, raw, url, or data plus optional mediaType, filename, and metadata, alongside formal extension negotiation via A2A-Extensions headers (**reported**)  
44  
.  
IBM Research's **Agent Communication Protocol (ACP)**—launched in March 2025 for the BeeAI platform as an SDK-free plain REST alternative (POST /runs, GET /agents, 7 run states, offline /.well-known/agent.yml manifests, and MIME multipart bundles)  
5  
—provides the clearest modern warning against launching a competing transport protocol. On August 25, 2025, just five months after launch, the ACP team announced its merger into A2A and archived i-am-bee/acp read-only on August 27, 2025 (final SDK acp-sdk 1.0.3; **reported**)  
6  
. A2A v1.0 absorbed ACP's HTTP+JSON/REST style and media-type handling, consolidating **150+ supporting organizations**, **22,000+ GitHub stars**, and native integration across AWS Bedrock AgentCore, Microsoft Azure AI Foundry, Google Cloud, ServiceNow, Salesforce, SAP, LangGraph, CrewAI, and BeeAI (**reported**)  
4  
. Note that "ACP" also names three unrelated specifications—Zed and JetBrains' active Agent Client Protocol for IDE-to-coding-agent links  
141  
, OpenAI and Stripe's beta Agentic Commerce Protocol  
18  
, and Cisco's Agent Connect Protocol (AConP)  
18  
—none of which target compact LLM payload serialization.

#### **Agent Network Protocol (ANP — spec 1.2) and Agora (0.2.0)**

Maintained by GaoWei Chang's open-source community (PyPI anp 1.0.6, October 21, 2026; Rust crate 0.9.5; \~1,501 GitHub stars on the spec repository and 360 on the SDK repository, **reported**)  
54  
, **ANP** targets open cross-domain agent networks through three layers: decentralized identity and encryption (did:wba/did:web, RFC 9421 origin proofs, W3C Verifiable Credentials, and X3DH/MLS end-to-end encryption in Profiles P5–P6), optional meta-protocol negotiation (anp.get\_capabilities, anp.negotiate), and application discovery (ad.json) plus JSON-RPC 2.0 messaging profiles (direct.send, group.send) or OpenRPC interfaces (**reported**)  
52  
. ANP delivers the strongest cryptographic identity layer among surveyed protocols  
5  
, yet two practical lessons stand out for IOTA-1. First, ANP **narrowed its JSON-LD commitment in v1.1** because semantic-web description complexity hurt readability (**reported**)  
5  
. Second, its full direct.send base profile (anp.direct.base.v1) imposes heavy per-message envelope bloat (**476 bytes / 123 pre-tokens**, **85.5% envelope**, **measured**)  
10  
, and lagging DID tooling keeps adoption small compared to MCP and A2A (**reported**)  
55  
.  
**Agora** (Marro et al., University of Oxford, October 2024, arXiv:2410.11905)  
145  
is a minimal meta-protocol (agora-protocol/python 0.2.0, open beta, last repository commit March 8, 2025, 69 stars on the Python SDK and 184 on the paper demo, **reported**)  
16  
. Its wire format is intentionally bare: HTTPS POST JSON containing protocolHash (SHA-1 of a plain-text Protocol Document, or null for raw natural language), optional protocolSources, body, and multiround, returning status ("success" or "failure") plus body or diagnostic error (**reported**)  
61  
. Agora's enduring analytical contribution is its resolution of the **Agent Communication Trilemma** (Versatility vs. Efficiency vs. Portability): agents use natural language for rare or error-recovery exchanges, LLM-written routines for intermediate frequency, and compiled deterministic routines for frequent traffic—cutting API cost on a 100-agent, 1,000-query demo from **USD 36.23 to USD 7.67 (\~4.7× cheaper; measured by authors)**  
62  
. Agora remained an academic prototype because it lacked enterprise authentication and safe execution sandboxing for untrusted LLM-generated routines  
146  
, yet its frequency-tiered model directly identifies IOTA-1's winning regime: **frequent, repeatable structured exchanges where deterministic codecs outperform ad-hoc prose** (**inference**).

#### **Major Model APIs**

At the model-API layer, all three frontier providers standardized around **grammar-constrained JSON Schema structured outputs** paired with typed tool calling, while OpenAI opened an unprecedented native lane for non-JSON DSLs (**reported**). OpenAI's **Responses API (**/v1/responses**)**—required for tool calling on GPT-6 Astra and GPT-6.1 Sol and native for GPT-5+, superseding Chat Completions  
66  
—exchanges flat typed items (message, function\_call, function\_call\_output). Standard function\_call items serialize arguments as an escaped JSON string  
67  
, but strict: true JSON Schema decoding achieved **100% schema adherence** on OpenAI's GPT-4o-2024-08-06 evaluation versus under 40% for unconstrained GPT-4-0613 (**measured** by OpenAI)  
72  
. Most relevant for IOTA-1, OpenAI added **Custom Tools (**type: "custom"**) with Context-Free Grammar (CFG) constraints** (syntax: "lark" or "regex", executed by LLGuidance at \~50 µs/token engine overhead), letting models emit raw unescaped text in custom\_tool\_call.input (**reported**)  
68  
. Two practical constraints apply: custom tools do not support parallel tool calls, and early August 2025 developer testing observed **\~8–10× total latency overhead** on a simple 2-rule grammar (\~9.5 s vs. \~1.0 s) alongside OpenAI's documented 1–5 minute first-compilation cost for complex grammars before caching (**reported**)  
148  
.  
Anthropic's **Messages API (**anthropic-version: 2026-10-21**)** uses stateless message histories containing typed content blocks (text, tool\_use with a native unescaped JSON object input, and tool\_result referencing tool\_use\_id with optional is\_error) (**reported**)  
74  
. Grammar-constrained JSON Schema decoding is generally available via strict: true on tool definitions and output\_config.format (type: "json\_schema"), though raw Lark CFG is not exposed (**reported**)  
73  
. Adding 1–5 concrete input\_examples to tool schemas raised Claude's complex parameter accuracy from **72% to 90%** in Anthropic's internal benchmarks (**measured** by Anthropic)  
9  
. Google's **Gemini API** exposes both the stateful **Interactions API** (function\_call/function\_result steps with native JSON arguments) and generateContent **REST** (functionCall/functionResponse parts with native JSON args), enforcing schemas through response\_format and tool\_choice: "validated"; Gemini 3 and Gemini 4 additionally mandate echoing opaque thought\_signature tokens on the first functionCall part of each turn (**reported**)  
78  
. Across 167 tracked API models surveyed in October 2026, only **97** supported strict schema-enforced structured outputs (56 did not, 14 unstated), and portable cross-provider schemas were restricted to flat object roots, additionalProperties: false, nullable optionals, no recursion, and no API-enforced numeric bounds (**reported** by independent developer survey)  
73  
.

#### **Popular Multi-Agent Frameworks**

None of the dominant LLM orchestration frameworks invented a compact wire language for inter-agent dialogue; all pass natural-language strings and JSON tool calls inside in-process objects while delegating cross-process boundaries to MCP and A2A (**reported**). Microsoft **archived AutoGen read-only on November 20, 2026** (final PyPI autogen-agentchat 0.7.5, while the community fork AG2 maintains the legacy API) and consolidated both AutoGen and Semantic Kernel into **Microsoft Agent Framework (MAF)** (1.0 GA April 3, 2026; Python 1.26.0, .NET 1.28.0) (**reported**)  
14  
. AutoGen AgentChat modeled inter-agent turns via five Pydantic BaseChatMessage subclasses (TextMessage, MultiModalMessage, StopMessage, ToolCallSummaryMessage, HandoffMessage) carrying string content  
85  
; MAF carries forward typed ChatMessage objects, workflow executors, optional Pydantic response\_format, MCP SDK 2.x, and A2A connectors (**reported**)  
84  
.  
**LangGraph** (PyPI 1.3.3, December 11, 2026; \~711.9 million cumulative PyPI downloads and \~62.9 million/month as of December 1, 2026; langgraph-supervisor-py archived September 20, 2026\) runs Pregel-style typed State graphs (TypedDict, dataclass, or Pydantic) over four standard LangChain message types (SystemMessage, HumanMessage, AIMessage, ToolMessage) (**reported**)  
90  
. Agent-to-agent handoffs execute as tool calls returning Command(goto="target", update={...}), human/external pauses use interrupt() with typed response\_schema validation (langgraph\>=1.2.12), and external multi-agent interoperability uses A2A v1.0 in LangSmith Agent Server (**reported**)  
92  
. **CrewAI** (PyPI 1.15.52, December 11, 2026; \~56.5k GitHub stars and \~1.38 million monthly PyPI downloads as of July 2026\) organizes role/goal/backstory agents under sequential, hierarchical, or event-driven Flows orchestration, offering optional output\_pydantic validation on tasks and native A2A client/server delegation (A2AClientConfig/A2AServerConfig) (**reported**)  
100  
. Inside a crew, CrewAI reduces peer communication to **two injected tools**—Delegate work to coworker(task: str, context: str, coworker: str) and Ask question to coworker(question: str, context: str, coworker: str)—taking unstructured natural-language strings, a design documented in issue trackers as prone to Pydantic validation failures whenever LLMs pass dicts instead of strings (**reported**)  
101  
.

### **4\. Verbosity Measurement: Canonical CI Test-Runner Request**

To evaluate verbosity consistently across all surveyed systems, we encoded the brief's canonical request—*"Ask the other agent to run the tests on branch release-2.4 and report failures by 17:00 UTC"*—following each specification's documented wire format alongside the baseline IOTA-1 line ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z (**measured**; all verbatim messages appear in the Appendix)  
10  
.  
**Measurement methodology and transparency note**: Neither tiktoken nor the o200k\_base.tiktoken BPE merge table was installed in the research execution environment (**measured**)  
10  
. Rather than fabricate exact BPE token counts, we executed OpenAI's exact published o200k\_base pre-tokenization splitter (pat\_str from openai/tiktoken/blob/main/tiktoken\_ext/openai\_public.py) in Python  
10  
. Because BPE merges operate strictly *within* regex pre-token boundaries and never merge across them, the o200k\_base **pre-token count** is a **strict mathematical lower bound** on exact o200k\_base BPE tokens (BPE tokens ≥ pre-tokens, **measured**). Calibrating against the project brief's own tiktoken measurement confirms high precision on ASCII protocol text: 2026-12-16T17:00Z splits into **11 pre-tokens** (\['202', '6', '-', '12', '-', '16', 'T', '17', ':', '00', 'Z'\]), matching the brief's measured **11** o200k\_base **tokens** for ISO date-times exactly (**measured**)  
10  
. Exact BPE counts rise above pre-tokens only where a pre-token chunk is missing from the 199,998-token vocabulary—primarily rare non-ASCII symbols such as ɩ (U+0269, 2 UTF-8 bytes), Agora's 40-character SHA-1 hex digest, or uncommon compound literals (**inference**).  
![][image2]

| Format & Version | Category | UTF-8 Bytes (measured) | Envelope Share (measured) | vs. IOTA-1 Bytes (measured) | o200k\_base Pre-Tokens Lower Bound (measured) | Notes on BPE Adjustment (inference) |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| **Concise English (terse)** | Baseline | 55 | 0.0% | 0.86× | **18** | ≈18 BPE tokens (common ASCII words/digits) |
| **IOTA-1 (in-session, no marker)** | Baseline | 60 | 0.0% | 0.94× | **20** | ≈20 BPE tokens (all short ASCII chunks) |
| **IOTA-1 (alpha.2, with** ɩ1**)** | **Baseline** | **64** | **0.0%** | **1.00×** | **22** | ≈22–23 BPE tokens (ɩ U+0269 is 2 UTF-8 bytes) |
| **Natural English (prompt wording)** | Baseline | 69 | 0.0% | 1.08× | **20** | ≈20 BPE tokens |
| **Minified JSON (flat domain object)** | Baseline | 90 | 0.0% | 1.41× | **29** | ≈29–31 BPE tokens |
| **Minified JSON (IOTA-1 lossless AST)** | Baseline | 137 | 0.0% | 2.14× | **46** | ≈46–48 BPE tokens (2.1× IOTA-1) |
| **KQML (1997) \+ KIF** | Classical ACL | 171 | 62.0% | 2.67× | **47** | ≈47–51 BPE tokens |
| **FIPA-ACL (**SC00061G**) \+ KIF** | Classical ACL | 262 | 68.7% | 4.09× | **71** | ≈71–77 BPE tokens (escaped quotes, 17-char timestamp) |
| **FIPA-ACL (**SC00061G**) \+ FIPA-SL (**SC00008**)** | Classical ACL | 359 | 63.8% | 5.61× | **89** | ≈89–96 BPE tokens (nested agent-identifier & quotes) |
| **Agora (**0.2.0**, NL mode** protocolHash: null**)** | LLM Protocol | 100 | 31.0% | 1.56× | **28** | ≈28–30 BPE tokens |
| **ANP (**1.1/1.2**, OpenRPC JSON-RPC call)** | LLM Protocol | 120 | 50.8% | 1.88× | **39** | ≈39–41 BPE tokens (excludes HTTP auth headers) |
| **A2A (**v1.0.1**, HTTP+JSON** POST /message:send**, text)** | LLM Protocol | 143 | 51.7% | 2.23× | **39** | ≈39–42 BPE tokens |
| **Agora (**0.2.0**, PD routine mode w/ SHA-1)** | LLM Protocol | 147 | 45.6% | 2.30× | **53** | ≈60–68 BPE tokens (40-char SHA-1 hex splits heavily) |
| **MCP (**2026-07-28**, abbreviated** tools/call**)** | LLM Protocol | 148 | 60.1% | 2.31× | **44** | ≈44–47 BPE tokens (omits required \_meta) |
| **ACP (IBM/BeeAI** 1.0.3 **archived,** POST /runs**)** | LLM Protocol | 176 | 60.8% | 2.75× | **43** | ≈43–46 BPE tokens |
| **A2A (**v1.0.1**, JSON-RPC** SendMessage**, text)** | LLM Protocol | 202 | 65.8% | 3.16× | **56** | ≈56–60 BPE tokens |
| **A2A (**v1.0.1**, JSON-RPC** SendMessage**, data)** | LLM Protocol | 242 | 66.9% | 3.78× | **66** | ≈66–70 BPE tokens |
| **MCP (**2026-07-28**, full stateless** \_meta**)** | LLM Protocol | 335 | 82.4% | 5.23× | **81** | ≈81–88 BPE tokens (reverse-DNS \_meta keys) |
| **ANP (**1.2**,** direct.send anp.direct.base.v1**)** | LLM Protocol | 476 | 85.5% | 7.44× | **123** | ≈125–140+ BPE tokens (\<sig\> placeholder adds more live) |
| **Anthropic Messages (**2026-10-21**,** tool\_use**)** | Model API | 122 | 51.6% | 1.91× | **38** | ≈38–40 BPE tokens (native JSON object input) |
| **Gemini Interactions (**function\_call **step)** | Model API | 129 | 54.3% | 2.02× | **38** | ≈38–40 BPE tokens (native JSON arguments) |
| **Gemini** generateContent **(**functionCall**)** | Model API | 131 | 55.0% | 2.05× | **36** | ≈36–39 BPE tokens (excludes thought\_signature) |
| **OpenAI Responses (**function\_call **item)** | Model API | 160 | 63.1% | 2.50× | **45** | ≈45–52 BPE tokens (escaped JSON string in arguments) |
| **OpenAI Chat Completions (**tool\_calls**)** | Model API | 202 | 70.8% | 3.16× | **50** | ≈50–57 BPE tokens (nested wrapper \+ escaped string) |
| **LangGraph (**1.3.3**,** AIMessage **handoff)** | Framework | 176 | 66.5% | 2.75× | **49** | ≈49–53 BPE tokens |
| **AutoGen (**0.7.5 **archived,** HandoffMessage**)** | Framework | 192 | 64.1% | 3.00× | **47** | ≈47–51 BPE tokens |
| **CrewAI (**1.15.52**,** Delegate work to coworker**)** | Framework | 235 | 70.6% | 3.67× | **59** | ≈59–63 BPE tokens (duplicates info in task \+ context) |
| **Hybrid: OpenAI** custom\_tool\_call **(CFG) \+ IOTA-1** | Integration | 140 | 54.3% | 2.19× | **44** | No JSON escaping on input; 0% syntax errors under CFG |
| **Hybrid: MCP (abbrev) \+ IOTA-1** msg **arg** | Integration | 163 | 60.7% | 2.55× | **50** | Envelope stripped before LLM context |
| **Hybrid: A2A HTTP+JSON \+ IOTA-1** text **part** | Integration | 166 | 61.4% | 2.59× | **51** | Envelope stripped before LLM context |
| **Hybrid: A2A JSON-RPC \+ IOTA-1** text **part** | Integration | 225 | 71.6% | 3.52× | **68** | Envelope stripped before LLM context |

Exact UTF-8 bytes, envelope shares, and o200k\_base pre-tokens measured via OpenAI's published pat\_str regex  
10  
. Exact tiktoken BPE runs were unavailable in the execution environment  
10  
.  
Four structural findings stand out from these wire measurements. First, **wire bytes and model-context tokens are distinct budgets**. On the wire, standalone IOTA-1 (64 B / 22 pre-tokens) is **1.56× to 7.44×** smaller in bytes than every surveyed classical ACL and LLM protocol—ranging from 100 B for Agora's minimal NL wrapper and 120 B for ANP OpenRPC up to 335 B for full stateless MCP, 359 B for FIPA-SL, and 476 B for ANP direct.send—with envelopes consuming **50.8%–85.5%** of bytes across all standard RPC, REST, ACL, API, and framework formats (**measured**)  
10  
. However, A2A, MCP, and ANP SDKs strip their JSON-RPC and HTTP envelopes (jsonrpc, id, method, \_meta, auth, messageId) before delivering content to the model, so the LLM is billed only for the **payload** plus whatever tool definitions or instruction primers occupy its context (**inference**).  
Second, **on a single one-sentence directive, IOTA-1 beats JSON sharply but does not beat terse English**. Without its ɩ1 marker, IOTA-1 takes **20 pre-tokens** (60 B), matching natural English (**20 pre-tokens**, 69 B) and sitting two pre-tokens above terse English (**18 pre-tokens**, 55 B; **measured**)  
10  
. Where IOTA-1 already wins cleanly on single messages is against deterministic structured JSON: at 22 pre-tokens with ɩ1 (20 without), IOTA-1 uses **24.1%–31.0%** fewer pre-tokens than flat domain JSON (29) and **52.2%–56.5%** fewer than its own lossless JSON AST (46; **measured**)  
10  
. Third, **double-serialization and redundant IDs penalize model APIs unevenly**: OpenAI's function\_call item (160 B / 45 pre-tokens) pays both for escaping JSON inside a string arguments field and for carrying both id and call\_id, whereas Anthropic's tool\_use (122 B / 38 pre-tokens) and Gemini's function\_call (129 B / 38 pre-tokens) embed native JSON objects (**19.4%–23.8%** fewer bytes, **15.6%** fewer pre-tokens; **measured**)  
10  
. OpenAI's custom\_tool\_call removes JSON string escaping entirely, carrying raw IOTA-1 in 140 B (**measured**)  
10  
.  
Fourth, and most consequentially for IOTA-1's roadmap, **current repeated-statement IOTA-1 loses its token advantage as record counts scale—unless repeated role words are factored out**. Testing a realistic CI triage report listing N failing tests with service latency and threshold (DONE test in release-2.4 n 214 plus N failure records) exposes a structural crossover (**measured**)  
10  
.  
![][image3]  
Current IOTA-1 degrades as N increases because repeating INF fail of \#test\_svc\_XX because (time of svc-XX is 615ms max 500ms) re-emits 10 structural and role tokens on every row—matching or exceeding minified JSON's repeated "test":, "service":, "latency\_ms":, and "max\_ms": keys (**measured**)  
10  
. At N \= 25, current IOTA-1 reaches **611 pre-tokens** versus **598** for minified JSON (**\+2.2% worse**) and **488** for concise English (**\+25.2% worse**; **measured**)  
10  
. This behavior mirrors published **TOON (Token-Oriented Object Notation)** o200k\_base benchmarks across four models (244 questions): on uniform tabular datasets, TOON cut tokens by **35.2%** versus compact JSON (68,030 vs. 104,908) and **58.7%** versus pretty JSON while achieving **100.0% structural-validation accuracy** (versus **45.0%** for compact JSON, because explicit \[N\]{cols} headers let models detect silent row truncation), yet TOON consumed **1.6% more tokens** than compact JSON on mixed or deeply nested data (264,734 vs. 260,451; **measured** by TOON benchmark)  
153  
. Factoring IOTA-1's repeated statements into a tabular clause (DONE test in release-2.4 n 214 INF fail\[25\]{test,svc,time,max}: \#test\_svc\_01,svc-01,615ms,500ms;...) compresses N \= 25 to **863 bytes / 371 pre-tokens**—beating minified JSON by **38.0% pre-tokens (54.1% bytes)** and concise English by **24.0% pre-tokens (34.3% bytes)** while retaining deterministic lossless JSON parsing (**measured**)  
10  
.

### **5\. Direct Answers to the Three Core Questions**

#### **Question 1: Which performatives proved necessary in practice, and which were rarely used?**

Thirty years of symbolic ACL deployments, formal reduction theorems, and modern LLM frameworks converge on a clear boundary: **a compact kernel of 6 to 8 communicative acts covers virtually all practical agent interactions**, whereas specialized epistemic variants, multi-hop forwarding acts, and in-payload session verbs were consistently dropped or left unused (**inference** from formal and empirical sources). At the theoretical floor, FIPA-ACL's SC00037J composes all 22 communicative acts from 4 primitives (inform, request, confirm, disconfirm)  
33  
, and Jiang and Huhns demonstrated formally that confirm and disconfirm are strict special cases of inform, leaving **2 foundational semantic primitives** (inform and request; **reported**)  
118  
. Independently, the January 2026 μACP paper proved **Verb Set Completeness (Theorem 8\)**: every finite-state FIPA-ACL performative with bounded nesting depth maps observationally onto **4 verbs** (PING, TELL, ASK, OBSERVE) plus TLV option tags and correlation IDs (**reported**)  
11  
.  
In real-world JADE/FIPA systems, practitioners relied primarily on request and inform, supplemented by agree, refuse, failure, not-understood, and cancel to manage execution lifecycles, plus subscribe and the Contract Net quartet (cfp, propose, accept-proposal, reject-proposal) when explicit multi-agent bidding was needed (**reported**)  
32  
. Crucially, Cohen and Levesque (1995) and Singh (1998) established that **commissives** (propose, accept, reject / promise) cannot be simulated safely via assertions (inform/tell) whenever autonomous agents negotiate rather than obey a single supervisor (**reported**)  
111  
. Modern LLM protocols and frameworks—without copying speech-act terminology—independently reconstructed the exact same operational slots, while pruning the same excess categories.

| Functional Category | Classical ACL Examples (KQML / FIPA) | Modern LLM Protocol / Framework Equivalents | Practical Usage Verdict | Direct Implication for IOTA-1 (alpha.2 13 Acts) |
| :---- | :---- | :---- | :---- | :---- |
| **Action Directive / Delegation** | achieve, request 24 | A2A SendMessage, MCP tools/call, CrewAI Delegate work, AutoGen HandoffMessage 43 | **Essential** (primary workhorse) 32 | Keep REQ |
| **Query / Mid-Flight Input** | ask-one, query-if, query-ref 24 | CrewAI Ask question, A2A TASK\_STATE\_INPUT\_REQUIRED, MCP input\_required, LangGraph interrupt 41 | **Essential** (collapsed into one query form) 11 | Keep ASK |
| **Assertion & Completion** | tell, inform (inform-done/inform-result) 24 | A2A Artifact / TASK\_STATE\_COMPLETED, ToolMessage, MCP result 43 | **Essential** (primary workhorse) 32 | Keep INF and DONE |
| **Error & Refusal** | error, sorry, failure, not-understood, refuse 24 | A2A TASK\_STATE\_FAILED / REJECTED, JSON-RPC errors (\-32602, \-32603), is\_error 42 | **Essential** (distinguishes fault vs. policy/declined) 108 | Keep ERR and REJ |
| **Cancellation** | cancel (SC00026 cancel meta-protocol) 155 | A2A CancelTask, MCP tasks/cancel, ACP POST /runs/{id}/cancel 6 | **Necessary** for long-running async tasks 41 | Keep CAN |
| **Negotiation / Commissives** | cfp, propose, accept-proposal, reject-proposal, agree 107 | Multi-agent planning/bidding turns; approval Command(resume=...) 156 | **Situationally necessary** (essential for peer negotiation, unused in strict tool calls) 111 | Keep PRO, ACC (optional negotiation profile) |
| **Epistemic Gradations** | confirm, disconfirm, inform-if, inform-ref, query-if, query-ref 107 | Replaced by plain ASK/INF with typed payload fields 11 | **Rarely used / redundant** 108 | Avoid adding |
| **Forwarding & Facilitation** | proxy, propagate, broker-\*, recruit-\*, recommend-\*, forward 24 | Replaced by Agent Cards, .well-known discovery, direct cross-domain calls (ANP P8 forbids relay wrappers) 44 | **Abandoned / explicitly rejected** 57 | Avoid adding |
| **VKB & Cursor Manipulation** | insert, delete-all, undelete, standby, ready, next, rest 109 | Replaced by black-box state & pagination cursor params 43 | **Abandoned** (violates agent opacity) 44 | Avoid adding |
| **Session & Wire Plumbing** | register, unregister, transport-address; MCP initialize/ping 38 | Moved to HTTP/carrier layer; MCP 2026-07-28 deleted initialize and ping 1 | **Pruned from payload layer** 38 | **Retire or demote** HI**,** BYE**,** ACK**,** DEF (**inference**) |

Synthesis across KQML  
24  
, FIPA-ACL  
33  
, μACP  
11  
, MCP 2026-07-28  
38  
, A2A v1.0.1  
44  
, and CrewAI/LangGraph/AutoGen  
85  
.  
This evidence carries an immediate lesson for IOTA-1's 13 acts (HI ASK REQ INF PRO ACC REJ ACK DONE ERR CAN DEF BYE): HI, BYE, ACK, and DEF sit squarely in the session-and-plumbing tier that modern stateless protocols eliminated. In IOTA-1's December 16 test, DEF (defining aliases used only once) and session headers actively inflated token counts (**measured** in brief; **inference**).

#### **Question 2: Why did shared ontologies help or fail?**

Shared ontologies **helped** under narrow, bounded conditions: closed single-enterprise integrations, slow-moving engineering domains such as power-grid management, and very small shallow vocabularies where every participant shared one operational model (**reported**)  
37  
. In those settings, a shared taxonomy guaranteed deterministic slot interpretation across heterogeneous programs without human intervention.  
Across open multi-agent ecosystems, however, shared ontologies consistently **failed** because of two structural laws documented by Martin Hepp in his 2007 analysis (*Possible Ontologies*, IEEE Internet Computing) (**reported**)  
158  
. First, the **Conceptual Dynamics Bottleneck** means real-world domains change faster than the 6–12 month consensus and formalization cycle required to update ontologies; in Hepp's Petri-net simulation of Intel CPU models (1997–2001) under a 360-day update cycle, ontology coverage of active domain concepts degraded monotonically over time (**measured** in simulation)  
158  
. Second, the **Expressivity–Community-Size Frontier** imposes an inverse relationship between ontological detail and adoption because detailed specifications raise upfront review and commitment costs. Analyzing the 10 most widely used Semantic Web ontologies indexed by Swoogle (November 2005), Hepp measured a **negative correlation (**r \= \-0.20**)** between ontology file size and referring documents: **all 10** winning ontologies were under **50 KB**, and **7 of 10** were **10 KB or smaller** (such as FOAF and Dublin Core; **measured** by Hepp)  
158  
.  
Two decades later, engineering practice confirmed Hepp's findings twice over. In JADE, maintaining Java ontology hierarchies created heavy boilerplate and still required manual cross-ontology mapping bridges when integrating two systems in the same domain (such as PEDA and COMMAS), driving developers back to plain strings (**reported**)  
35  
. In 2025–2026, **ANP repeated the exact same contraction**, scaling back its JSON-LD commitment at the agent-description layer in release v1.1 due to complexity and readability friction (**reported**)  
5  
. Meanwhile, LLMs removed the primary motivation for universal taxonomies because models already share latent semantic grounding across ordinary English identifiers and units—explaining why MCP, A2A, OpenAI, Anthropic, and Gemini all settled on **local, per-tool or per-skill JSON Schemas paired with brief natural-language descriptions** (**reported**)  
5  
.  
For IOTA-1's **263-concept closed registry**, this history is an unambiguous warning (**inference**). A 263-word global dictionary sits in an untenable middle ground: far too small to cover diverse business and engineering domains—forcing \# literal escapes (\#test\_token\_refresh) and ad-hoc DEF workarounds—yet large enough to bloat the instruction primer (\~1,700 tokens) and trigger code-vs-identifier parse errors (**inference** supported by the brief's 19/84 invalid lines). IOTA-1 should retain only a tiny **structural kernel** (\~8 acts plus \~12–15 high-frequency role words) and treat domain verbs and nouns as open lowercase or snake-case identifiers—just like JSON keys or CLI subcommands—retiring \# escaping altogether (**inference**).

#### **Question 3: Should IOTA-1 compete with existing protocols, or be the compact payload carried inside them? What would that look like?**

**IOTA-1 should not compete with A2A, MCP, or model APIs as a transport, discovery, or session protocol; it should operate strictly as a compact, deterministically parseable payload codec carried inside them—and as a direct payload serializer inside in-process framework loops (LangGraph, MAF, CrewAI) where no outer HTTP envelope exists (inference).**  
Competing at the transport layer is an already-settled market battle: MCP anchors vertical tool connectivity (\~500M monthly SDK downloads per maintainers)  
1  
, A2A anchors horizontal peer delegation (150+ backing organizations across major clouds and frameworks)  
4  
, and IBM folded its well-engineered REST ACP protocol into A2A after five months rather than split the ecosystem (**reported**)  
6  
. Rebuilding OAuth 2.1/PKCE, signed Agent Cards, mTLS, SSE streaming, webhooks, and durable task state stores inside a text line grammar adds no advantage and breaks enterprise gateways (**inference**). Conversely, neither A2A nor MCP optimizes the **model-facing payload** inside parts\[\].text, parts\[\].data, or CallToolResult.content: both default to verbose JSON or unparseable prose (**reported**)  
5  
.  
![][image4]  
Concretely, carrying IOTA-1 inside today's production protocols translates into three clean, standards-compliant bindings (**inference** grounded in official v1.0.1, 2026-07-28, and Responses specifications).

##### **Binding 1: A2A v1.0.1 Message Part and Extension Profile**

An A2A server advertises "defaultInputModes": \["text/x-iota-1", "text/plain"\], "defaultOutputModes": \["text/x-iota-1", "text/plain"\], and an extension URI (for example https\://justaniota.com/ext/iota-1/v1) inside its Agent Card capabilities.extensions  
6  
. Clients activate the profile via the A2A-Extensions header and transmit a standard A2A Part carrying "text" and "mediaType": "text/x-iota-1"  
44  
:

```json
{
  "message": {
    "messageId": "msg-1",
    "role": "ROLE_USER",
    "parts": [{
      "text": "REQ run test in release-2.4 REQ report fail to me due 17:00Z",
      "mediaType": "text/x-iota-1"
    }]
  }
}
```

Because A2A already carries messageId, taskId, contextId, role, protocol version (A2A-Version: 1.0), and caller authentication in its outer envelope, **IOTA-1 drops** ɩ1 **and** \| id= re= v= reg= **completely**—eliminating the 30%–36% self-inflicted header/marker overhead observed in the project baseline while preserving A2A's task lifecycle and signed discovery (**inference**).

##### **Binding 2: MCP 2026-07-28 Compact Tool Results and Batch Arguments**

Where MCP tools return multi-row structured records (CI failure suites, issue lists, telemetry tables)—the response-bloat half of MCP's token problem  
160  
—an MCP server accepts a format: "iota-1" argument (or defaults to returning content: \[{"type": "text", "text": "DONE test in release-2.4 n 214 INF fail\[25\]{test,svc,time,max}: ..."}\]). Because CallToolResult content flows straight into the LLM's context window on every subsequent turn, shrinking 25-row JSON payloads by **38.0% pre-tokens (54.1% bytes)** yields immediate, unamortized input-token savings without touching MCP's stateless JSON-RPC transport or OAuth 2.1 security boundary (**inference**).

##### **Binding 3: OpenAI Responses Custom Tool (Lark CFG) and Local Framework State**

On OpenAI's Responses API—and on open-source serving stacks running XGrammar or LLGuidance (vLLM/SGLang)—a single tool (type: "custom", name: "send\_iota") constrained by an official IOTA-1 Lark grammar forces the decoder to emit raw, unescaped, guaranteed-valid IOTA-1 text in custom\_tool\_call.input, eliminating both JSON-escaping overhead and IOTA-1's 22.6% syntax invalidity rate (**inference**)  
71  
. Inside local multi-agent frameworks such as LangGraph or MAF, IOTA-1 functions directly as a lossless compact serializer for structured handoff objects stored in shared state channels, incurring zero HTTP or JSON-RPC envelope cost (**inference**).

## **Evidence Table**

Every quantitative figure and structural claim in this report is classified below as **measured** (empirically measured in this analysis or by a cited source), **reported** (stated in official documentation, specifications, or peer-reviewed literature without independent re-execution), or **inference** (analytical synthesis or projection from measured/reported evidence).

| Claim | Number / Value | Source | Classification |
| :---- | :---- | :---- | :---- |
| IOTA-1 alpha.2 vs. minified JSON on 25 hand-written messages | \-64% tokens | Project brief baseline | **measured** |
| IOTA-1 vs. concise English (Claude Opus 5.5, 3 tasks × 5 convs) | CI: 228.8 vs. 212.8 (+7.5%); Data: 272.0 vs. 125.8 (+116.2%); Sched: 214.4 vs. 141.8 (+51.2%) | Project brief; arithmetic verified 10 | **measured** |
| IOTA-1 task completion & literal fidelity vs. English | IOTA-1: 15/15 (100%, 0 literal changes); English: 13/15 (86.7%; both English failures from test setup) | Project brief baseline | **measured** |
| IOTA-1 header \+ marker token share in agent test | 30%–36% of IOTA-1 tokens | Project brief baseline | **measured** |
| Simulated CI triage tokens if 30%–36% header/marker overhead removed | 146.4–160.2 tokens (-24.7% to \-31.2% vs. English 212.8) | Arithmetic projection from brief 10 | **inference** |
| IOTA-1 invalid syntax rate in first agent test | 19 of 84 lines (22.6%) | Project brief; ratio verified 10 | **measured** |
| ISO date-time cost in IOTA-1 scheduling task | 11 tokens each; 53% of scheduling tokens (\~113.6 tokens ≈ 10.3 timestamps) | Project brief; verified 10 | **measured** |
| o200k\_base pre-token count of 2026-12-16T17:00Z vs. 17:00Z / 1700Z / \+45m | 11 vs. 4 / 3 / 3 pre-tokens (-64% to \-73%) | Our execution of OpenAI pat\_str 10 | **measured** |
| KQML reserved performative counts (1993 vs. 1997\) | 41 (1993) / 36 (1997: 27 core \+ 3 pure \+ 6 optional facilitation) | Wooldridge 25 ; Nair/Labrou 24 | **reported** |
| FIPA-ACL message parameters (SC00061G) & acts (SC00037J) | 13 parameters (1 mandatory); 22 acts (4 primitives, reducible to 2\) | FIPA SC00061G 117 ; SC00037 33 ; Jiang & Huhns 118 | **reported** |
| Formal reduction of all finite-state FIPA-ACL performatives | 4 verbs (PING, TELL, ASK, OBSERVE) \+ TLV options (μACP Theorem 8\) | arXiv:2601.00219 11 | **reported** |
| Classical ACL vs. μACP minimum wire overhead | FIPA-ACL: 200–500 B; KQML: 150–400 B; JSON protocols: 100s B; μACP: 8–50 B | arXiv:2601.00219 Table 1 11 | **reported** |
| JADE does not implement formal FIPA-ACL BDI semantics | Structural compliance without BDI semantic enforcement | Chopra et al. (2013) 34 | **reported** |
| Shared ontology size vs. adoption correlation (Swoogle top 10\) | r \= \-0.20; 10/10 under 50 KB; 7/10 ≤ 10 KB | Hepp (2007), IEEE Internet Computing 158 | **measured** |
| MCP Tier 1 SDK adoption & latest spec revision | \~500M monthly downloads; TS & Python \>1B cumulative; spec 2026-07-28 | MCP official blog & GitHub releases 1 | **reported** |
| MCP upfront tool-definition token overhead in production | 55,000–134,000 tokens (58 tools \~55K; Jira \~17K; \~740 GitHub / \~1,900 Slack per secondary breakdown) | Anthropic Engineering (Nov 2025\) 8 | **measured** |
| MCP 2026-07-28 RC 72-tool catalog vs. progressive discovery | 33,709 tokens (6.6× minimal floor) → 750–883 tokens/task (-97.4% to \-97.8%) | mcp-turnstile benchmark (Jul 2026\) 130 | **measured** |
| MCP (43 GitHub tools) vs. bare CLI across 75 benchmark runs | 4×–32× more tokens (44,026 vs. 1,365 on repo info); 72% vs. 100% completion (all 7 MCP failures remote TCP timeouts) | Scalekit benchmark (Mar 2026, vendor) 131 | **measured** |
| Anthropic Tool Search & Programmatic Tool Calling gains | Tool Search: \-85% tokens, Opus 4 accuracy 49%→74%, Opus 4.5 79.5%→88.1%; PTC: \-37% avg tokens (43,588→27,297); Code exec example: 150K→2K (-98.7%, method undisclosed) | Anthropic Engineering (Nov 2025\) 8 | **measured** |
| Keyword-only Tool Search caveat on thousand-tool catalogs | Anthropic BM25/regex Tool Search 30%–34% vs. 94% hybrid semantic+BM25 | Stacklok benchmark (vendor) 133 | **measured** |
| Anthropic Tool Use Examples impact on complex parameters | 72% → 90% parameter accuracy | Anthropic Engineering (Nov 2025\) 9 | **measured** |
| A2A adoption, spec version, and ACP merger | v1.0.1 (May 2026), 150+ orgs, 22k+ GitHub stars; IBM ACP merged Aug 25, 2025 & archived Aug 27, 2025 | Linux Foundation 4 ; A2A GitHub 3 ; i-am-bee/acp 13 | **reported** |
| Agora 100-agent network cost vs. natural language (1,000 queries) | USD 7.67 vs. USD 36.23 (\~4.7× cheaper); SDK stalled at 0.2.0 (Mar 2025\) | Marro et al. (arXiv:2410.11905) 62 ; GitHub 16 | **measured** |
| OpenAI strict Structured Outputs reliability & cross-API coverage | 100% schema fidelity on GPT-4o eval (vs. \<40% GPT-4-0613); 97/167 API models support strict JSON Schema (Oct 2026\) | OpenAI 72 ; developersdigest.tech 73 | **measured** |
| OpenAI CFG / LLGuidance engine vs. API latency | LLGuidance core \~50 µs/token; early GPT-5 CFG API observed 1–5 min initial compile & \~8–10× latency on 2-rule grammar | OpenAI Cookbook 71 ; developer test 149 | **reported** |
| Canonical CI request wire bytes & o200k\_base pre-token lower bounds | IOTA-1: 64 B (22 pre-tok; 60 B / 20 without ɩ1); terse EN: 55 B (18); flat JSON: 90 B (29); A2A JSON-RPC: 202 B (56); MCP full \_meta: 335 B (81); FIPA-SL: 359 B (89); ANP direct.send: 476 B (123); standard protocol envelopes 50.8%–85.5% (Agora 31.0%–45.6%) | Our measurement via OpenAI pat\_str 10 | **measured** |
| TOON o200k\_base token & accuracy benchmarks (4 models, 244 Qs) | Uniform tables: \-35.2% vs. compact JSON (68,030 vs. 104,908); mixed/nested: \+1.6% worse (264,734 vs. 260,451); structural validation: 100.0% vs. 45.0% compact JSON | toonformat.dev benchmark 153 | **measured** |
| Multi-record CI failure scaling (N=25 failures): current vs. tabular IOTA-1 | Current IOTA-1: 611 pre-tok (+2.2% vs. JSON 598, \+25.2% vs. EN 488); Tabular IOTA-1: 371 pre-tok (-38.0% vs. JSON, \-24.0% vs. EN; 863 B vs. 1,881 B JSON) | Our scaling ablation via OpenAI pat\_str 10 | **measured** |
| Primer amortization break-even (messages to recover primer cost) | 1,700 tok uncached: 28.3–68.0 msgs vs. JSON; 600 tok at 0.1× prompt cache: 1.0–2.4 msgs vs. JSON, 2.0–6.0 vs. EN | Arithmetic model 10 | **inference** |
| Positioning IOTA-1 as a payload codec inside A2A/MCP rather than a standalone transport | Architectural recommendation | Synthesis of A2A/MCP/ACP/wire evidence | **inference** |

## **Recommendations for IOTA-1**

Recommendations are ranked by expected combined impact on **tokens**, **task success**, and **exactness**, addressing both the failure modes measured in IOTA-1's December 16, 2026 benchmark and the historical failure modes of KQML, FIPA-ACL, ANP, and ACP.

### **Rank 1: Move headers, correlation IDs, and session markers into the carrier envelope**

**Evidence**: Optional headers and the ɩ1 marker consumed **30%–36%** of all IOTA-1 tokens in the December 16 agent test (**measured**, brief), with a single header \| id=m1 re=m0 v=1 reg=core costing **12 pre-tokens** and ɩ1 costing **3 pre-tokens** (**measured**)  
10  
. Both FIPA compliance post-mortems ("the envelope, always; content, never"  
108  
) and MCP 2026-07-28 (which removed session handshakes altogether  
38  
) show that correlation and version metadata belong in transport headers, never duplicated inside model-generated text. Where an unframed wire marker is genuinely necessary (such as mixed-text streams), replace non-ASCII ɩ1 (U+0269, 2 UTF-8 bytes) with a 1-token ASCII prefix or MIME mediaType: text/x-iota-1 (**inference**).  
**Expected effect**: **\-30% to \-36% total message tokens immediately** across all workloads (**inference** from brief measurement). On CI triage alone, removing this overhead shifts IOTA-1 from \+7.5% behind English to a projected **24.7%–31.2% ahead of English** (146.4–160.2 vs. 212.8 tokens)  
10  
, with zero loss in exactness and lower prompt noise.  
**How to test**: Re-run the exact 3-task × 5-conversation Claude Opus 5.5 benchmark with id, re, v, and reg moved to harness or A2A metadata, ɩ1 omitted on all turns, and DEF forbidden unless a token sequence recurs at least three times in the same message; compare exact tiktoken (o200k\_base) message tokens, task completion, and literal fidelity against the December 16 baseline.

### **Rank 2: Add TOON-inspired tabular record syntax and focus on multi-record structured payloads**

**Evidence**: On single one-sentence commands, IOTA-1 (20 pre-tokens without ɩ1) ties natural English (20) and trails terse English (18; **measured**)  
10  
. On multi-item structured reports (N \= 25 failures), current alpha.2 syntax actually **loses to minified JSON** (611 vs. 598 pre-tokens) because it repeats act and role words on every record (**measured**)  
10  
. By contrast, TOON's o200k\_base benchmarks measure **\-35.2% tokens vs. compact JSON** and **100.0% structural-validation accuracy** (versus 45.0% for compact JSON) on uniform arrays (**measured**)  
153  
, and our ablation shows tabular IOTA-1 (head\[N\]{cols}: r1;r2;...) cuts N \= 25 failures to **371 pre-tokens** (**\-38.0% vs. minified JSON**, **\-24.0% vs. concise English**; **measured**)  
10  
. Data handoff was also IOTA-1's weakest task (+116.2% vs. English).  
**Expected effect**: **\-35% to \-55% tokens versus minified JSON** and **\-15% to \-30% versus concise English** on payloads with N ≥ 5 uniform or semi-uniform records, plus deterministic truncation detection via explicit \[N\] counts (**inference**).  
**How to test**: Construct a 5-tier benchmark (N ∈ {1, 5, 10, 25, 50} records across CI triage, data handoff, and tabular MCP tool outputs) comparing current IOTA-1, tabular IOTA-1, minified JSON, TOON, and concise English across Claude Opus 5.5, GPT-6/5, and Gemini 3/4 on exact o200k\_base tokens, lossless JSON round-trip exactness, and corrupted or truncated row detection.

### **Rank 3: Publish an official Lark CFG grammar and shrink the primer to 600 tokens or fewer with 3–5 examples**

**Evidence**: **22.6%** (19 of 84\) of IOTA-1 lines failed parsing in the December 16 test (**measured**). OpenAI's Responses API (custom\_tool\_call) and open-source inference engines (vLLM/SGLang via XGrammar or LLGuidance) enforce arbitrary Lark EBNF grammars natively at \~50 µs/token engine overhead (**reported**)  
71  
. For APIs limited to JSON Schema (Anthropic, Gemini), Anthropic measured that adding 1–5 concrete input\_examples raised complex parameter accuracy from **72% to 90%** (**measured**)  
9  
. Economically, our amortization model shows a 1,700-token uncached primer requires **28.3–68.0 messages** to break even against JSON, whereas a **600-token prompt-cached primer** (0.1× cached input price \= 60 token-equivalents  
128  
) breaks even in **1.0–2.4 messages** against JSON and **2.0–6.0 messages** against English (**inference**)  
10  
.  
**Expected effect**: Syntax invalidity drops from **22.6% to 0.0%** on CFG-constrained decoders (and to under 2% on prompted models once the erroneous primer rule is corrected and realistic examples are added); upfront context cost drops **\~65%** (1,700 → ≤600 tokens), making short multi-turn conversations net-positive on total billed tokens (**inference**).  
**How to test**: Execute a 3-arm ablation across 100 synthetic and live agent turns: (A) current 1,700-token primer, (B) corrected ≤600-token primer with 5 realistic examples, and (C) ≤600-token primer plus Lark CFG on OpenAI Responses API and local vLLM/XGrammar. Measure first-attempt parse validity, end-to-end latency (specifically checking CFG compilation and per-token latency  
149  
), and total billed tokens including primer and retries.

### **Rank 4: Introduce session-anchored compact timestamps and enforce multi-statement batching**

**Evidence**: Full ISO-8601 date-times (2026-12-16T17:00Z) consume **11 tokens each** and accounted for **53%** (113.6 of 214.4 tokens) of IOTA-1's scheduling benchmark (**measured**)  
10  
. Anchoring base\_date once in session metadata permits 17:00Z (**4 pre-tokens**), 1700Z (**3 pre-tokens**), or relative offsets \+45m (**3 pre-tokens**)—a **64%–73% reduction per timestamp** (**measured**)  
10  
. In parallel, IOTA-1 agents averaged **3.4–7 messages per conversation** versus **2.6–4 in English** (**measured**, brief), asking one question per turn despite IOTA-1 supporting multi-statement lines. Batching eliminates redundant turn framing and entire model inference round trips, mirroring Anthropic's **37%** token reduction from collapsing multi-step tool loops (**measured** by Anthropic)  
162  
.  
**Expected effect**: **\-30% to \-40% tokens on scheduling tasks** from timestamp compaction alone (**inference**)  
10  
, plus **\-25% to \-40% fewer LLM round trips** and lower wall-clock latency across multi-turn workflows (**inference**).  
**How to test**: Re-run the Scheduling and CI Triage tasks with a session-level base\_date anchor, compact time grammar (HH:MMZ, d+NTHH:MMZ, \+Nm), and explicit primer examples demonstrating batched multi-statement requests (ASK ... ASK ... REQ ...). Verify 100% lossless expansion back to full RFC 3339 / ISO-8601 UTC timestamps in the JSON AST.

### **Rank 5: Ship IOTA-1 as a drop-in payload extension for A2A v1.0.1 and MCP 2026-07-28**

**Evidence**: MCP (\~500M monthly SDK downloads per maintainers) and A2A (150+ backing organizations, AAIF) have standardized transport, discovery, and authentication, while ACP's August 2025 absorption into A2A showed the ecosystem will not sustain parallel peer-transport protocols (**reported**)  
1  
. A2A v1.0.1 natively supports mediaType on Part and A2A-Extensions negotiation  
44  
, while MCP 2026-07-28 leaves structured tool-result response bloat unsolved  
160  
.  
**Expected effect**: Immediate interoperability with OAuth 2.1, signed Agent Cards, enterprise gateways, LangGraph, CrewAI, and MAF, focusing IOTA-1's engineering effort strictly on model-facing token compression and deterministic exactness rather than transport infrastructure (**inference**).  
**How to test**: Build a minimal reference middleware (a2a-iota-1 part codec plus MCP text/x-iota-1 tool-response serializer) and measure cumulative model-context token growth across a 10-turn multi-agent debugging and triage workflow compared against A2A application/json data parts and text/plain prose parts.

### **Rank 6: Trim the core act set to an 8-act kernel and retire the closed 263-concept global registry**

**Evidence**: Classical ACL practice, FIPA reduction proofs (22 → 4 → 2 acts), μACP (4 verbs), and modern frameworks confirm that **6–8 acts** (REQ, ASK, INF, DONE, ERR, REJ, CAN, plus PRO/ACC when negotiating) cover practical multi-agent exchanges, whereas HI, BYE, ACK, and DEF duplicate transport or add waste (**reported**)  
11  
. Hepp's ontology measurements (r \= \-0.20, winning vocabularies ≤10 KB, conceptual dynamics decay) and ANP's v1.1 retreat from JSON-LD show closed global concept registries degrade outside narrow static domains (**measured/reported**)  
5  
. Dropping the 263-concept closed dictionary removes \# escaping rules (\#test\_token\_refresh vs. test\_token\_refresh) and makes the ≤600-token primer achievable (**inference**).  
**Expected effect**: Shrinks primer size by \~65% (enabling Rank 3), eliminates code-versus-identifier parse failures, and prevents vocabulary maintenance lag on unseen domains while preserving deterministic AST parsing (**inference**).  
**How to test**: Run an out-of-domain generalization benchmark across five domains absent from the 263 concepts (financial ledger reconciliation, supply-chain customs, cloud IAM remediation, clinical scheduling, e-commerce order splits), comparing alpha.2 (13 acts, 263 concepts, \# escaping) against the streamlined open-identifier kernel (8 acts, \~12–15 reserved roles, zero \# escaping) on parse validity, literal preservation, and total billed tokens including primer.

## **What Would Change These Recommendations**

1. **Native token-efficient structured codecs in frontier tokenizers or provider APIs**: If OpenAI, Anthropic, and Google introduce built-in binary/compressed structured-output encodings or dedicated single-token JSON delimiters—or cut token costs an order of magnitude without latency penalties—wire compaction loses economic ROI, shifting IOTA-1's value proposition almost entirely to **deterministic parseability and literal exactness** over prose (**inference**).  
2. **Cross-provider Lark CFG adoption—or persistent OpenAI CFG latency limits**: If Anthropic and Google ship low-latency Lark CFG constrained decoding matching XGrammar/LLGuidance, Rank 3 becomes an even stronger moat because zero-error non-JSON codecs work portably across frontier APIs. Conversely, if OpenAI's CFG latency overhead (\~8–10× observed in early testing  
3. 149  
4. ) persists and parallel tool calls remain disabled on custom tools  
5. 148  
6. , production teams will favor prompted tabular IOTA-1 inside standard tool\_use/A2A text parts or stay on strict: true JSON Schema (**inference**).  
7. **Direct** tiktoken **(**o200k\_base**) and Claude/Gemini BPE tokenizer sweeps**: Because this study measured exact o200k\_base pre-tokens (a strict lower bound) without executing the o200k\_base, Claude, or Gemini BPE merge tables  
8. 10  
9. , exact tokenizer runs could expose unexpected splits on tabular punctuation (;, ,, \[\], {}). If semicolon-delimited rows tokenize worse than newline-delimited or space-delimited rows on Claude 5.5 or o200k\_base, the exact delimiter grammar in Rank 2 should be tuned by empirical tokenizer sweep (**inference**).  
10. **Pivot to resource-constrained edge or IoT swarms**: If IOTA-1's primary deployment shifts from cloud LLM agents to microcontroller or low-bandwidth edge swarms (similar to μACP's \<100 KB RAM / kbps target  
11. 11  
12. ), HTTP/JSON-RPC carrier envelopes (A2A/MCP) become prohibitive, reversing Rank 5 toward raw newline-delimited TCP/UDP or binary TLV framing (**inference**).  
13. **Stalled A2A enterprise uptake**: If enterprises standardize on direct MCP-to-MCP chaining or vendor-hosted managed agent APIs (OpenAI Agents API, Claude Managed Agents, Gemini Interactions)  
14. 163  
15. rather than A2A, Rank 5 should concentrate primarily on **MCP tool-result compaction** and **in-framework LangGraph/MAF state serializers** (**inference**).

## **Sources**

All URLs below were accessed on **2026-12-16**. Foundational classical ACL papers (1995–2013) are marked as historical where superseded by modern LLM-era standards.

1. Model Context Protocol, *Specification 2026-07-28 & Changelog* (Jul 28, 2026): https\://modelcontextprotocol.io/specification/2026-07-28/changelog and https\://modelcontextprotocol.io/specification/2026-07-28/basic (accessed 2026-12-16)  
2. 38  
3. .  
4. Model Context Protocol Blog, *The 2026-07-28 Specification* (Jul 28, 2026): https\://blog.modelcontextprotocol.io/posts/2026-07-28/ (accessed 2026-12-16)  
5. 1  
6. .  
7. Model Context Protocol GitHub Releases & Spec Pages (tools, streamable-http, tasks): https\://github.com/modelcontextprotocol/modelcontextprotocol/releases , https\://modelcontextprotocol.io/specification/2026-07-28/server/tools , https\://modelcontextprotocol.io/specification/2026-07-28/basic/transports/streamable-http , https\://tasks.extensions.modelcontextprotocol.io/specification/2026-07-28/tasks (accessed 2026-12-16)  
8. 39  
9. .  
10. A2A Project GitHub Releases (v1.0.0, v1.0.1) & JS SDK Releases: https\://github.com/a2aproject/A2A/releases and https\://github.com/a2aproject/a2a-js/releases (accessed 2026-12-16)  
11. 3  
12. .  
13. Linux Foundation, *A2A Protocol Surpasses 150 Organizations* (Apr 2026\) & A2A Blog, *Joining the Agentic AI Foundation* (Aug 27, 2026): https\://www\.linuxfoundation.org/press/a2a-protocol-surpasses-150-organizations-lands-in-major-cloud-platforms-and-sees-enterprise-production-use-in-first-year and https\://a2a-protocol.org/latest/blog/2026/08/27/a-new-chapter-for-a2a-joining-the-agentic-ai-foundation/ (accessed 2026-12-16)  
14. 4  
15. .  
16. A2A v1.0 Technical References & Wire Examples: https\://restfulapi.net/a2a-protocol/ , https\://docs.aws.amazon.com/connect/latest/devguide/a2a-sample-events.html , https\://docs.adcontextprotocol.org/docs/building/by-layer/L0/a2a-guide , https\://docs.langchain.com/langsmith/server-a2a , https\://robertz.co/knowledge/computer-science/ai-llm-engineering/a2a-protocol/ , https\://blog.prakhars.me/posts/a2a-protocol (accessed 2026-12-16)  
17. 44  
18. .  
19. LF AI & Data / IBM BeeAI ACP Merger & Archived Repository: https\://lfaidata.foundation/communityblog/2025/08/29/acp-joins-forces-with-a2a-under-the-linux-foundations-lf-ai-data/ , https\://github.com/i-am-bee/acp , https\://www\.ibm.com/think/topics/agent-communication-protocol , https\://safeguard.sh/resources/blog/agent-communication-protocol-explained-rest-based-agent-messaging-and-its-merge-into-a2a , https\://github.com/Getty/langertha-knarr (accessed 2026-12-16)  
20. 6  
21. .  
22. Agent Network Protocol (ANP) Repositories, Docs & v1.2 Messaging Specs: https\://github.com/agent-network-protocol/AgentNetworkProtocol , https\://github.com/agent-network-protocol/AgentConnect , https\://agent-network-protocol.com/docs/anp-getting-started-guide , https\://agent-network-protocol.com/zh/specs/1.2/message/direct-messaging-base , https\://pypi.org/project/anp/ (accessed 2026-12-16)  
23. 52  
24. .  
25. Samuele Marro et al., *A Scalable Communication Protocol for Networks of Large Language Models* (Oct 2024, arXiv:2410.11905), Official Spec & GitHub: https\://arxiv.org/html/2410.11905v1 , https\://agoraprotocol.org/docs/protocol/specification , https\://github.com/agora-protocol/python (accessed 2026-12-16)  
26. 17  
27. .  
28. OpenAI API Documentation (Responses API, Function Calling, Structured Outputs, Custom Tools / Lark CFG): https\://developers.openai.com/api/docs/guides/function-calling , https\://developers.openai.com/api/docs/guides/structured-outputs , https\://openai.com/index/introducing-structured-outputs-in-the-api/ , https\://github.com/openai/openai-cookbook/blob/main/examples/gpt-5/gpt-5\_new\_params\_and\_tools.ipynb , https\://michaelbommarito.com/wiki/models/gpt-5-context-free-grammar-guide/ (accessed 2026-12-16)  
29. 66  
30. .  
31. Anthropic Claude API Documentation & Engineering Benchmarks (Strict Tool Use, Tool Search, Programmatic Tool Calling, Code Execution with MCP): https\://platform.claude.com/docs/en/api/beta/messages/create , https\://platform.claude.com/docs/en/agents-and-tools/tool-use/strict-tool-use , https\://platform.claude.com/docs/en/agents-and-tools/tool-use/define-tools , https\://www\.anthropic.com/research/advanced-tool-use , https\://stacklok.com/blog/stackloks-mcp-optimizer-vs-anthropics-tool-search-tool-a-head-to-head-comparison/ , https\://luminitydigital.com/wp-content/uploads/2026/11/claude-code-execution-with-mcp-primer.pdf (accessed 2026-12-16)  
32. 8  
33. .  
34. Google Gemini API Documentation (Interactions API, generateContent, Function Calling, Thought Signatures): https\://aistudio.google.com/docs/function-calling , https\://aistudio.google.com/docs/structured-output , https\://aistudio.google.com/api-reference/generate-content , https\://docs.cloud.google.com/gemini-enterprise-agent-platform/reference/models/inference , https\://ai.google.dev/gemini-api/docs/generate-content/thought-signatures?ref=blog.inrok.kr (accessed 2026-12-16)  
35. 78  
36. .  
37. Cross-Provider Structured Output Survey (Oct 2026\) & Constrained Decoding (XGrammar/LLGuidance): https\://www\.developersdigest.tech/blog/structured-outputs-across-ai-apis-2026 , https\://github.com/anthony-chaudhary/fak/blob/main/docs/notes/RESEARCH-structured-output-decoding-2026-06-26.md (accessed 2026-12-16)  
38. 73  
39. .  
40. Multi-Agent Frameworks — AutoGen (archived), Microsoft Agent Framework, LangGraph, CrewAI: https\://github.com/microsoft/autogen/releases , https\://microsoft.github.io/autogen/stable//reference/python/autogen\_agentchat.messages.html , https\://learn.microsoft.com/en-us/agent-framework/support/upgrade/python-2026-significant-changes , https\://www\.beri.net/article/microsoft-agent-framework-vs-semantic-kernel-autogen-migration-2026 , https\://pypi.org/project/langgraph/ , https\://pepy.tech/projects/langgraph , https\://docs.langchain.com/oss/python/langgraph/interrupts , https\://docs.langchain.com/oss/python/langchain/messages , https\://github.com/crewAIInc/crewAI/releases , https\://bestmultiagent.com/tools/crewai , https\://github.com/crewAIInc/crewAI/issues/2606 (accessed 2026-12-16)  
41. 14  
42. .  
43. MCP Token Overhead & Compact Serialization Benchmarks (mcp-turnstile, Scalekit, Bifrost, TOON, tiktoken): https\://github.com/singhpratech/mcp-turnstile/blob/main/report/BENCHMARK.md , https\://www\.scalekit.com/blog/mcp-vs-cli-use , https\://www\.getmaxim.ai/articles/code-execution-with-mcp-how-code-mode-cuts-agent-token-costs-by-90/ , https\://toonformat.dev/guide/benchmarks.html , https\://github.com/openai/tiktoken/blob/main/tiktoken\_ext/openai\_public.py (accessed 2026-12-16)  
44. 130  
45. .  
46. Recent Agent Protocol Surveys & Formal Minimal-Verb Analysis (2025–2026): Ehtesham et al., arXiv:2505.02279 (May 2025\) https\://arxiv.org/abs/2505.02279 ; Rubric-Based Survey (Sep 2026\) https\://hal.science/hal-05751265v1/document ; μACP Minimal Verb Completeness (Jan 2026\) https\://arxiv.org/pdf/2601.00219 (accessed 2026-12-16)  
47. 5  
48. .  
49. Classical ACL Primary Literature *(historical/foundational, 1995–2013)*: Labrou, Finin & Peng (1999) https\://userpages.cs.umbc.edu/finin/papers/ieee99.pdf ; Cohen & Levesque (1995) https\://www\.researchgate.net/publication/2822658\_Communicative\_Actions\_for\_Artificial\_Agents ; Singh (1998) https\://www\.csc2.ncsu.edu/faculty/mpsingh/papers/mas/computer-acl-98.pdf ; Nair KQML Thesis https\://homepage.cs.uri.edu/research/rtsorac/pubs/nair\_thesis.pdf ; FIPA SC00061G https\://ppgia.pucpr.br/\~fabricio/ftp/Aulas/Mestrado/AS/Aula3/SC00061G\_FIPA\_ACL.pdf ; FIPA XC00037H/SC00037J https\://jmvidal.cse.sc.edu/library/XC00037H.pdf ; Jiang & Huhns https\://cse.sc.edu/\~huhns/confpapers/JiangHuhnsCommunicativeActs.pdf ; Poslad (2007) https\://dpsframework.org/essays/poslad/2007-11-01-Poslad\_en.html ; Hepp (2007) http\://www\.heppnetz.de/files/IEEE-IC-PossibleOntologies-published.pdf ; Chopra et al. (2013) https\://www\.lancaster.ac.uk/staff/chopraak/pdfs/ac-directions-2013.pdf ; JADE Ontology Guide https\://www\.iro.umontreal.ca/\~vaucher/ARCHIVES/Agents/Jade/Ontologies.htm ; JADE 4.6.0 Comparative Platform Evaluation (2024) https\://www\.mdpi.com/2076-3417/14/22/10124 ; Classic-Agents FIPA Compliance Notes (2026) https\://github.com/Freelansys/classic-agents/blob/main/PERFORMATIVES.md (accessed 2026-12-16)  
50. 12  
51. .

## **Appendix: Canonical Benchmark Messages and Pre-Tokenization Breakdown**

All messages below express the identical canonical request—*"Ask the other agent to run the tests on branch release-2.4 and report failures by 17:00 UTC"*—formatted according to each specification's documentation  
10  
. Exact UTF-8 bytes and o200k\_base pre-tokens (strict mathematical lower bound via OpenAI's pat\_str regex  
152  
) are reported next to each format. To reproduce exact tiktoken BPE integers locally, pass each string verbatim to len(tiktoken.get\_encoding("o200k\_base").encode(msg)).

### **A. Baselines**

**IOTA-1 (alpha.2, with marker)** — 64 B \| 22 pre-tokens  
ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z  
**IOTA-1 (in-session, marker omitted)** — 60 B \| 20 pre-tokens  
REQ run test in release-2.4 REQ report fail to me due 17:00Z  
**Concise English (terse)** — 55 B \| 18 pre-tokens  
Run tests on release-2.4; report failures by 17:00 UTC.  
**Natural English (prompt wording)** — 69 B \| 20 pre-tokens  
Run the tests on branch release-2.4 and report failures by 17:00 UTC.  
**Minified JSON (flat domain object)** — 90 B \| 29 pre-tokens

```json
{"action":"run_tests","branch":"release-2.4","report":"failures","to":"me","due":"17:00Z"}
```

**Minified JSON (IOTA-1 lossless AST)** — 137 B \| 46 pre-tokens

```json
{"acts":[{"act":"REQ","head":"run","obj":"test","in":"release-2.4"},{"act":"REQ","head":"report","obj":"fail","to":"me","due":"17:00Z"}]}
```

### **B. Classical Speech-Act ACLs**

**KQML (1997) \+ KIF content** — 171 B \| 47 pre-tokens \| 62.0% envelope

```
(achieve :sender agent-a :receiver agent-b :language KIF :ontology ci-testing :reply-with req-1 :content (and (test-run "release-2.4") (report-failures agent-a "17:00Z")))
```

**FIPA-ACL (SC00061G/SC00070) \+ FIPA-SL (SC00008)** — 359 B \| 89 pre-tokens \| 63.8% envelope

```
(request :sender (agent-identifier :name agent-a) :receiver (set (agent-identifier :name agent-b)) :language fipa-sl :ontology ci-testing :protocol fipa-request :conversation-id conv-1 :reply-by 20261216T170000000Z :content "((action (agent-identifier :name agent-b) (run-tests :branch \"release-2.4\" :report-failures-to (agent-identifier :name agent-a))))")
```

**FIPA-ACL (SC00061G) \+ KIF content** — 262 B \| 71 pre-tokens \| 68.7% envelope

```
(request :sender (agent-identifier :name agent-a) :receiver (set (agent-identifier :name agent-b)) :language KIF :ontology ci-testing :reply-by 20261216T170000000Z :content "(and (run-tests agent-b \"release-2.4\") (report-failures agent-b agent-a \"17:00Z\"))")
```

### **C. Current LLM-Era Protocols**

**MCP (2026-07-28, abbreviated tools/call)** — 148 B \| 44 pre-tokens \| 60.1% envelope

```json
{"jsonrpc":"2.0","id":1,"method":"tools/call","params":{"name":"run_tests","arguments":{"branch":"release-2.4","report":"failures","due":"17:00Z"}}}
```

**MCP (2026-07-28, full stateless with required \_meta)** — 335 B \| 81 pre-tokens \| 82.4% envelope

```json
{"jsonrpc":"2.0","id":1,"method":"tools/call","params":{"name":"run_tests","arguments":{"branch":"release-2.4","report":"failures","due":"17:00Z"},"_meta":{"io.modelcontextprotocol/protocolVersion":"2026-07-28","io.modelcontextprotocol/clientInfo":{"name":"agent-a","version":"1.0.0"},"io.modelcontextprotocol/clientCapabilities":{}}}}
```

**A2A (v1.0.1, JSON-RPC SendMessage, text part)** — 202 B \| 56 pre-tokens \| 65.8% envelope

```json
{"jsonrpc":"2.0","id":"1","method":"SendMessage","params":{"message":{"messageId":"msg-1","role":"ROLE_USER","parts":[{"text":"Run the tests on branch release-2.4 and report failures by 17:00 UTC."}]}}}
```

**A2A (v1.0.1, JSON-RPC SendMessage, data part)** — 242 B \| 66 pre-tokens \| 66.9% envelope

```json
{"jsonrpc":"2.0","id":"1","method":"SendMessage","params":{"message":{"messageId":"msg-1","role":"ROLE_USER","parts":[{"data":{"action":"run_tests","branch":"release-2.4","report":"failures","due":"17:00Z"},"mediaType":"application/json"}]}}}
```

**A2A (v1.0.1, HTTP+JSON POST /message:send, text part)** — 143 B \| 39 pre-tokens \| 51.7% envelope

```json
{"message":{"messageId":"msg-1","role":"ROLE_USER","parts":[{"text":"Run the tests on branch release-2.4 and report failures by 17:00 UTC."}]}}
```

**ACP (IBM/BeeAI 1.0.3 archived, POST /runs)** — 176 B \| 43 pre-tokens \| 60.8% envelope

```json
{"agent_name":"test-runner","mode":"sync","input":[{"parts":[{"content_type":"text/plain","content":"Run the tests on branch release-2.4 and report failures by 17:00 UTC."}]}]}
```

**ANP (1.2, direct.send, anp.direct.base.v1)** — 476 B \| 123 pre-tokens \| 85.5% envelope

```json
{"jsonrpc":"2.0","id":"req-1","method":"direct.send","params":{"meta":{"profile":"anp.direct.base.v1","security_profile":"transport-protected","sender_did":"did:wba:a.example:agent:a","target":{"kind":"agent","did":"did:wba:b.example:agent:b"},"operation_id":"op-1","message_id":"msg-1","content_type":"text/plain"},"body":{"text":"Run the tests on branch release-2.4 and report failures by 17:00 UTC."},"auth":{"scheme":"anp-rfc9421-origin-proof-v1","origin_proof":"<sig>"}}}
```

**ANP (1.1/1.2, OpenRPC JSON-RPC call)** — 120 B \| 39 pre-tokens \| 50.8% envelope

```json
{"jsonrpc":"2.0","id":"req-1","method":"run_tests","params":{"branch":"release-2.4","report":"failures","due":"17:00Z"}}
```

**Agora (0.2.0, NL mode, protocolHash: null)** — 100 B \| 28 pre-tokens \| 31.0% envelope

```json
{"protocolHash":null,"body":"Run the tests on branch release-2.4 and report failures by 17:00 UTC."}
```

**Agora (0.2.0, PD routine mode with SHA-1 hash)** — 147 B \| 53 pre-tokens (60–68 est. BPE) \| 45.6% envelope

```json
{"protocolHash":"a94a8fe5ccb19ba61c4c0873d391e987982fbbd3","body":{"action":"run_tests","branch":"release-2.4","report":"failures","due":"17:00Z"}}
```

### **D. Major Model APIs and Multi-Agent Frameworks**

**OpenAI Responses API (function\_call item)** — 160 B \| 45 pre-tokens \| 63.1% envelope

```json
{"type":"function_call","id":"fc_1","call_id":"call_1","name":"run_tests","arguments":"{\"branch\":\"release-2.4\",\"report\":\"failures\",\"due\":\"17:00Z\"}"}
```

**OpenAI Chat Completions (tool\_calls message)** — 202 B \| 50 pre-tokens \| 70.8% envelope

```json
{"role":"assistant","content":null,"tool_calls":[{"id":"call_1","type":"function","function":{"name":"run_tests","arguments":"{\"branch\":\"release-2.4\",\"report\":\"failures\",\"due\":\"17:00Z\"}"}}]}
```

**Anthropic Messages API (2026-10-21, tool\_use block)** — 122 B \| 38 pre-tokens \| 51.6% envelope

```json
{"type":"tool_use","id":"toolu_01","name":"run_tests","input":{"branch":"release-2.4","report":"failures","due":"17:00Z"}}
```

**Google Gemini Interactions API (function\_call step)** — 129 B \| 38 pre-tokens \| 54.3% envelope

```json
{"type":"function_call","id":"call_1","name":"run_tests","arguments":{"branch":"release-2.4","report":"failures","due":"17:00Z"}}
```

**Google Gemini generateContent REST (functionCall)** — 131 B \| 36 pre-tokens \| 55.0% envelope

```json
{"role":"model","parts":[{"functionCall":{"name":"run_tests","args":{"branch":"release-2.4","report":"failures","due":"17:00Z"}}}]}
```

**AutoGen (0.7.5 archived, HandoffMessage JSON)** — 192 B \| 47 pre-tokens \| 64.1% envelope

```json
{"source":"agent-a","models_usage":null,"metadata":{},"content":"Run the tests on branch release-2.4 and report failures by 17:00 UTC.","target":"agent-b","context":[],"type":"HandoffMessage"}
```

**LangGraph (1.3.3, AIMessage handoff tool\_call)** — 176 B \| 49 pre-tokens \| 66.5% envelope

```json
{"type":"ai","content":"","tool_calls":[{"name":"transfer_to_test_runner","args":{"branch":"release-2.4","report":"failures","due":"17:00Z"},"id":"call_1","type":"tool_call"}]}
```

**CrewAI (1.15.52, Delegate work to coworker)** — 235 B \| 59 pre-tokens \| 70.6% envelope

```json
{"name":"Delegate work to coworker","arguments":{"task":"Run the tests on branch release-2.4 and report failures by 17:00 UTC.","context":"Branch: release-2.4; report only failures to requester by 17:00 UTC.","coworker":"QA Engineer"}}
```

### **E. Hybrid IOTA-1 Carrier Integrations and Multi-Record Tabular Example**

**OpenAI Responses custom\_tool\_call (Lark CFG) \+ IOTA-1** — 140 B \| 44 pre-tokens \| 54.3% envelope

```json
{"type":"custom_tool_call","call_id":"call_1","name":"agent_msg","input":"ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z"}
```

**A2A v1.0.1 HTTP+JSON \+ IOTA-1 text/x-iota-1 part** — 166 B \| 51 pre-tokens \| 61.4% envelope

```json
{"message":{"messageId":"msg-1","role":"ROLE_USER","parts":[{"text":"ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z","mediaType":"text/x-iota-1"}]}}
```

**Proposed Tabular IOTA-1 (N \= 5 CI failures; 222 B \| 91 pre-tokens, vs. 441 B \| 138 Minified JSON and 294 B \| 108 Concise English)**  
10  
DONE test in release-2.4 n 214 INF fail\[5\]{test,svc,time,max}: \#test\_svc\_01,svc-01,615ms,500ms;\#test\_svc\_02,svc-02,630ms,500ms;\#test\_svc\_03,svc-03,645ms,500ms;\#test\_svc\_04,svc-04,660ms,500ms;\#test\_svc\_05,svc-05,675ms,500ms

#### **Works cited**

1. The 2026-07-28 Specification \| Model Context Protocol Blog, [https\://blog.modelcontextprotocol.io/posts/2026-07-28/](https://blog.modelcontextprotocol.io/posts/2026-07-28/)  
2. What Is the Model Context Protocol (MCP) and How It Works, [https\://www\.descope.com/learn/post/mcp](https://www.descope.com/learn/post/mcp)  
3. Releases · a2aproject/A2A \- GitHub, [https\://github.com/a2aproject/A2A/releases](https://github.com/a2aproject/A2A/releases)  
4. A2A Protocol Surpasses 150 Organizations, Lands in Major Cloud, [https\://www\.linuxfoundation.org/press/a2a-protocol-surpasses-150-organizations-lands-in-major-cloud-platforms-and-sees-enterprise-production-use-in-first-year](https://www.linuxfoundation.org/press/a2a-protocol-surpasses-150-organizations-lands-in-major-cloud-platforms-and-sees-enterprise-production-use-in-first-year)  
5. [https\://hal.science/hal-05751265v1/document](https://hal.science/hal-05751265v1/document)  
6. Agent Communication Protocol (ACP) Explained \- Safeguard.sh, [https\://safeguard.sh/resources/blog/agent-communication-protocol-explained-rest-based-agent-messaging-and-its-merge-into-a2a](https://safeguard.sh/resources/blog/agent-communication-protocol-explained-rest-based-agent-messaging-and-its-merge-into-a2a)  
7. ACP: The Agent Protocol That Merged Into A2A, and Why That's, [https\://www\.oshricohen.me/blog/acp-the-protocol-that-merged-into-a2a/](https://www.oshricohen.me/blog/acp-the-protocol-that-merged-into-a2a/)  
8. Introducing advanced tool use for Claude \- Anthropic, [https\://www\.anthropic.com/research/advanced-tool-use](https://www.anthropic.com/research/advanced-tool-use)  
9. Tool Selection for AI Agents: Tool Search, Deferred Loading, [https\://safeguard.sh/resources/blog/tool-selection-for-ai-agents-explained-large-tool-catalogs-tool-search-deferred-loading-and-poisoned-descriptions](https://safeguard.sh/resources/blog/tool-selection-for-ai-agents-explained-large-tool-catalogs-tool-search-deferred-loading-and-poisoned-descriptions)  
10. unknown\_url  
11. A Formal Calculus for Expressive, Resource-Constrained Agent, [https\://arxiv.org/pdf/2601.00219](https://arxiv.org/pdf/2601.00219)  
12. [https\://userpages.cs.umbc.edu/finin/papers/ieee99.pdf](https://userpages.cs.umbc.edu/finin/papers/ieee99.pdf)  
13. Releases · i-am-bee/acp \- GitHub, [https\://github.com/i-am-bee/acp/releases](https://github.com/i-am-bee/acp/releases)  
14. Releases · microsoft/autogen \- GitHub, [https\://github.com/microsoft/autogen/releases](https://github.com/microsoft/autogen/releases)  
15. Your AutoGen Apps Need to Move to Microsoft Agent Framework, [https\://www\.beri.net/article/microsoft-agent-framework-vs-semantic-kernel-autogen-migration-2026](https://www.beri.net/article/microsoft-agent-framework-vs-semantic-kernel-autogen-migration-2026)  
16. Agora Protocol: Coordinate protocol spec & adoption \- agenticweb.wiki, [https\://agenticweb.wiki/protocols/agora-protocol/](https://agenticweb.wiki/protocols/agora-protocol/)  
17. Agora Protocol \- GitHub, [https\://github.com/agora-protocol](https://github.com/agora-protocol)  
18. MCP vs A2A: Which Agent Protocol Does What, and When, [https\://www\.querynow.com/ai-agents/mcp/mcp-vs-a2a](https://www.querynow.com/ai-agents/mcp/mcp-vs-a2a)  
19. MCP vs A2A: What Each Protocol Connects and Which to Use, [https\://agilefever.com/mcp-vs-a2a/](https://agilefever.com/mcp-vs-a2a/)  
20. A New Chapter for A2A: Joining the Agentic AI Foundation, [https\://a2a-protocol.org/latest/blog/2026/08/27/a-new-chapter-for-a2a-joining-the-agentic-ai-foundation/](https://a2a-protocol.org/latest/blog/2026/08/27/a-new-chapter-for-a2a-joining-the-agentic-ai-foundation/)  
21. (PDF) A proposal for a new KQML specification \- ResearchGate, [https\://www\.researchgate.net/publication/2818605\_A\_proposal\_for\_a\_new\_KQML\_specification](https://www.researchgate.net/publication/2818605_A_proposal_for_a_new_KQML_specification)  
22. \[PDF\] A Proposal for a new KQML Specification \| Semantic Scholar, [https\://www\.semanticscholar.org/paper/A-Proposal-for-a-new-KQML-Specification-Finin-Labrou/28e682c01cabe1955b09f9fcf51db3511f9d3752](https://www.semanticscholar.org/paper/A-Proposal-for-a-new-KQML-Specification-Finin-Labrou/28e682c01cabe1955b09f9fcf51db3511f9d3752)  
23. AGENT- COMMUNICATION LANGUAGES: \- IIIA-CSIC, [https\://www\.iiia.csic.es/\~puyol/SEIAD2001/publicacions/ACL-FIPA.doc.pdf](https://www.iiia.csic.es/~puyol/SEIAD2001/publicacions/ACL-FIPA.doc.pdf)  
24. Extending ACL to Support Communication in a Real-Time Multi, [https\://homepage.cs.uri.edu/research/rtsorac/pubs/nair\_thesis.pdf](https://homepage.cs.uri.edu/research/rtsorac/pubs/nair_thesis.pdf)  
25. Introduction to Multiagent Systems \- uranos.ch, [https\://uranos.ch/research/references/Wooldridge\_2001/TLTK.pdf](https://uranos.ch/research/references/Wooldridge_2001/TLTK.pdf)  
26. (PDF) A survey of agent interoperability protocols: Model Context, [https\://www\.researchgate.net/publication/391461179\_A\_survey\_of\_agent\_interoperability\_protocols\_Model\_Context\_Protocol\_MCP\_Agent\_Communication\_Protocol\_ACP\_Agent-to-Agent\_Protocol\_A2A\_and\_Agent\_Network\_Protocol\_ANP](https://www.researchgate.net/publication/391461179_A_survey_of_agent_interoperability_protocols_Model_Context_Protocol_MCP_Agent_Communication_Protocol_ACP_Agent-to-Agent_Protocol_A2A_and_Agent_Network_Protocol_ANP)  
27. What is FIPA-ACL (Agent Communication Language)? \- COalesCE, [https\://www\.coalesce.coach/en/glossary/fipa-acl](https://www.coalesce.coach/en/glossary/fipa-acl)  
28. jade.content (de.enflexit.jade 4.6.5 API) \- javadoc.io, [https\://javadoc.io/static/de.enflexit.jade/de.enflexit.jade/4.6.5/jade/content/package-summary.html](https://javadoc.io/static/de.enflexit.jade/de.enflexit.jade/4.6.5/jade/content/package-summary.html)  
29. Comparison of Multi-Agent Platform Usability for Industrial-Grade, [https\://www\.mdpi.com/2076-3417/14/22/10124](https://www.mdpi.com/2076-3417/14/22/10124)  
30. Foundation for Intelligent Physical Agents \- Wikipedia, [https\://en.wikipedia.org/wiki/Foundation\_for\_Intelligent\_Physical\_Agents](https://en.wikipedia.org/wiki/Foundation_for_Intelligent_Physical_Agents)  
31. Multi-Agent Oriented Programming, [https\://www\.emse.fr/\~boissier/enseignement/maop16/pdf/iop.pdf](https://www.emse.fr/~boissier/enseignement/maop16/pdf/iop.pdf)  
32. Developing Multi-Agent Systems with JADE \- BME-MIT, [https\://www\.mit.bme.hu/system/files/oktatas/targyak/8671/Developing-Multi-Agent-Systems-with-JADE.pdf](https://www.mit.bme.hu/system/files/oktatas/targyak/8671/Developing-Multi-Agent-Systems-with-JADE.pdf)  
33. [https\://jmvidal.cse.sc.edu/library/XC00037H.pdf](https://jmvidal.cse.sc.edu/library/XC00037H.pdf)  
34. Research Directions in Agent Communication \- Lancaster University, [https\://www\.lancaster.ac.uk/staff/chopraak/pdfs/ac-directions-2013.pdf](https://www.lancaster.ac.uk/staff/chopraak/pdfs/ac-directions-2013.pdf)  
35. JADE Ontologies, [https\://www\.iro.umontreal.ca/\~vaucher/ARCHIVES/Agents/Jade/Ontologies.htm](https://www.iro.umontreal.ca/~vaucher/ARCHIVES/Agents/Jade/Ontologies.htm)  
36. LLM-Driven Advancements vs Classic Multi-Agent Systems, [https\://www\.researchgate.net/publication/395212190\_Contemporary\_Agent\_Technology\_LLM-Driven\_Advancements\_vs\_Classic\_Multi-Agent\_Systems](https://www.researchgate.net/publication/395212190_Contemporary_Agent_Technology_LLM-Driven_Advancements_vs_Classic_Multi-Agent_Systems)  
37. Multi-Agent Systems for Power Engineering Applications—Part 2, [https\://pureportal.strath.ac.uk/files-asset/2768307/strathprints026473.pdf](https://pureportal.strath.ac.uk/files-asset/2768307/strathprints026473.pdf)  
38. Key Changes \- What is the Model Context Protocol (MCP)?, [https\://modelcontextprotocol.io/specification/2026-07-28/changelog](https://modelcontextprotocol.io/specification/2026-07-28/changelog)  
39. Releases · modelcontextprotocol/modelcontextprotocol \- GitHub, [https\://github.com/modelcontextprotocol/modelcontextprotocol/releases](https://github.com/modelcontextprotocol/modelcontextprotocol/releases)  
40. Streamable HTTP \- What is the Model Context Protocol (MCP)?, [https\://modelcontextprotocol.io/specification/2026-07-28/basic/transports/streamable-http](https://modelcontextprotocol.io/specification/2026-07-28/basic/transports/streamable-http)  
41. MCP Tasks Extension, [https\://tasks.extensions.modelcontextprotocol.io/specification/2026-07-28/tasks](https://tasks.extensions.modelcontextprotocol.io/specification/2026-07-28/tasks)  
42. Overview \- What is the Model Context Protocol (MCP)?, [https\://modelcontextprotocol.io/specification/2026-07-28/basic](https://modelcontextprotocol.io/specification/2026-07-28/basic)  
43. Tools \- Model Context Protocol, [https\://modelcontextprotocol.io/specification/2026-07-28/server/tools](https://modelcontextprotocol.io/specification/2026-07-28/server/tools)  
44. What is the A2A protocol · Rob's Lab \- Robert Zieliński, [https\://robertz.co/knowledge/computer-science/ai-llm-engineering/a2a-protocol/](https://robertz.co/knowledge/computer-science/ai-llm-engineering/a2a-protocol/)  
45. A2A Protocol Explained, Agent Cards, Tasks and A2A vs MCP, [https\://restfulapi.net/a2a-protocol/](https://restfulapi.net/a2a-protocol/)  
46. A2A Specification: How the Agent2Agent Spec Works \| Bifrost, [https\://www\.getmaxim.ai/topics/a2a-specification](https://www.getmaxim.ai/topics/a2a-specification)  
47. All About the A2A Protocol, Now Part of the Agentic AI Foundation, [https\://rohitghumare.com/blog/a2a-protocol/](https://rohitghumare.com/blog/a2a-protocol/)  
48. A2A — Agent-to-Agent Protocol \- AI Engineering from Scratch, [https\://aiengineeringfromscratch.com/learn/tools-and-protocols/a2a-protocol](https://aiengineeringfromscratch.com/learn/tools-and-protocols/a2a-protocol)  
49. AEP: TOWARDS TRUSTWORTHY AGENT COMMUNICA, [https\://openreview.net/pdf?id=7qB4ByzzX3](https://openreview.net/pdf?id=7qB4ByzzX3)  
50. Getty/langertha-knarr: LLM Proxy with Langfuse Tracing \- GitHub, [https\://github.com/Getty/langertha-knarr](https://github.com/Getty/langertha-knarr)  
51. ACP Joins Forces with A2A \- LF AI & Data Foundation, [https\://lfaidata.foundation/communityblog/2025/08/29/acp-joins-forces-with-a2a-under-the-linux-foundations-lf-ai-data/](https://lfaidata.foundation/communityblog/2025/08/29/acp-joins-forces-with-a2a-under-the-linux-foundations-lf-ai-data/)  
52. AgentNetworkProtocol(ANP) is an open source protocol for agent, [https\://github.com/agent-network-protocol/AgentNetworkProtocol](https://github.com/agent-network-protocol/AgentNetworkProtocol)  
53. ANP Getting Started Guide \- Agent Network Protocol, [https\://agent-network-protocol.com/docs/anp-getting-started-guide](https://agent-network-protocol.com/docs/anp-getting-started-guide)  
54. anp · PyPI, [https\://pypi.org/project/anp/0.7.0/](https://pypi.org/project/anp/0.7.0/)  
55. The Protocol Layer: Comparing Communication Standards for AI, [https\://zylos.ai/research/2026-03-05-multi-agent-communication-protocols-comparison/](https://zylos.ai/research/2026-03-05-multi-agent-communication-protocols-comparison/)  
56. ANP Profile 3：私聊基础语义, [https\://agent-network-protocol.com/zh/specs/1.2/message/direct-messaging-base](https://agent-network-protocol.com/zh/specs/1.2/message/direct-messaging-base)  
57. ANP Profile 8: Federation and Cross-Domain \- Agent Network Protocol, [https\://agent-network-protocol.com/specs/1.2/message/federation-cross-domain](https://agent-network-protocol.com/specs/1.2/message/federation-cross-domain)  
58. GitHub \- agent-network-protocol/anp: Our vision is to provide, [https\://github.com/agent-network-protocol/AgentConnect](https://github.com/agent-network-protocol/AgentConnect)  
59. ANP Agent Description Protocol Specification, [https\://agent-network-protocol.com/specs/1.1/agent-description](https://agent-network-protocol.com/specs/1.1/agent-description)  
60. ANP Open Source Community \- GitHub, [https\://github.com/agent-network-protocol](https://github.com/agent-network-protocol)  
61. Standard \- Agora Protocol, [https\://agoraprotocol.org/docs/protocol/specification](https://agoraprotocol.org/docs/protocol/specification)  
62. A Scalable Communication Protocol for Networks of Large ... \- arXiv, [https\://arxiv.org/html/2410.11905v1](https://arxiv.org/html/2410.11905v1)  
63. Semantic View \| PDF \| Communication \- Scribd, [https\://www\.scribd.com/document/1054660282/semantic-view](https://www.scribd.com/document/1054660282/semantic-view)  
64. (PDF) A Scalable Communication Protocol for Networks of Large, [https\://www\.researchgate.net/publication/384973995\_A\_Scalable\_Communication\_Protocol\_for\_Networks\_of\_Large\_Language\_Models](https://www.researchgate.net/publication/384973995_A_Scalable_Communication_Protocol_for_Networks_of_Large_Language_Models)  
65. Python \- agora-protocol \- GitHub, [https\://github.com/agora-protocol/python](https://github.com/agora-protocol/python)  
66. Function calling \| OpenAI API, [https\://developers.openai.com/api/docs/guides/function-calling](https://developers.openai.com/api/docs/guides/function-calling)  
67. CLASP/docs/api-reference/openai-responses.md at main \- GitHub, [https\://github.com/jedarden/CLASP/blob/main/docs/api-reference/openai-responses.md](https://github.com/jedarden/CLASP/blob/main/docs/api-reference/openai-responses.md)  
68. GPT-5 Function Calling Tutorial \- DataCamp, [https\://www\.datacamp.com/tutorial/gpt-5-function-calling-tutorial](https://www.datacamp.com/tutorial/gpt-5-function-calling-tutorial)  
69. Create chat completion \| OpenAI API Reference, [https\://developers.openai.com/api/reference/resources/chat/subresources/completions/methods/create/](https://developers.openai.com/api/reference/resources/chat/subresources/completions/methods/create/)  
70. Structured model outputs \| OpenAI API, [https\://developers.openai.com/api/docs/guides/structured-outputs](https://developers.openai.com/api/docs/guides/structured-outputs)  
71. GPT-5 New Params and Tools \- openai-cookbook \- GitHub, [https\://github.com/openai/openai-cookbook/blob/main/examples/gpt-5/gpt-5\_new\_params\_and\_tools.ipynb](https://github.com/openai/openai-cookbook/blob/main/examples/gpt-5/gpt-5_new_params_and_tools.ipynb)  
72. Introducing Structured Outputs in the API \- OpenAI, [https\://openai.com/index/introducing-structured-outputs-in-the-api/](https://openai.com/index/introducing-structured-outputs-in-the-api/)  
73. Structured Outputs Across AI APIs: OpenAI, Claude, Gemini (2026), [https\://www\.developersdigest.tech/blog/structured-outputs-across-ai-apis-2026](https://www.developersdigest.tech/blog/structured-outputs-across-ai-apis-2026)  
74. Claude Messages API Guide: Tools, Caching, Batches, [https\://nycdatascience.com/learn/claude-messages-api-guide/](https://nycdatascience.com/learn/claude-messages-api-guide/)  
75. Strict tool use \- Claude Platform Docs, [https\://platform.claude.com/docs/en/agents-and-tools/tool-use/strict-tool-use](https://platform.claude.com/docs/en/agents-and-tools/tool-use/strict-tool-use)  
76. AI Agents from Scratch, Part 2: Tool Calling \- Medium, [https\://medium.com/@srivatsa.n63/ai-agents-from-scratch-part-2-tool-calling-b08b83a1ad50](https://medium.com/@srivatsa.n63/ai-agents-from-scratch-part-2-tool-calling-b08b83a1ad50)  
77. Define tools \- Claude Platform Docs, [https\://platform.claude.com/docs/en/agents-and-tools/tool-use/define-tools](https://platform.claude.com/docs/en/agents-and-tools/tool-use/define-tools)  
78. Structured outputs \- Gemini API \- Google AI Studio, [https\://aistudio.google.com/docs/structured-output](https://aistudio.google.com/docs/structured-output)  
79. Function calling with the Gemini API \- Google AI Studio, [https\://aistudio.google.com/docs/function-calling](https://aistudio.google.com/docs/function-calling)  
80. Generating content \- Gemini API \| Google AI Studio, [https\://aistudio.google.com/api-reference/generate-content](https://aistudio.google.com/api-reference/generate-content)  
81. Thought signatures \- Gemini API \| Google AI Studio, [https\://ai.google.dev/gemini-api/docs/generate-content/thought-signatures?ref=blog.inrok.kr](https://ai.google.dev/gemini-api/docs/generate-content/thought-signatures?ref=blog.inrok.kr)  
82. Generate content with the Gemini API \- Google Cloud Documentation, [https\://docs.cloud.google.com/gemini-enterprise-agent-platform/reference/models/inference](https://docs.cloud.google.com/gemini-enterprise-agent-platform/reference/models/inference)  
83. 1 Introduction \- arXiv, [https\://arxiv.org/html/2609.35889v1](https://arxiv.org/html/2609.35889v1)  
84. Microsoft Agent Framework in October 2026: What Changed Since 1.0, [https\://www\.developersdigest.tech/blog/microsoft-agent-framework-whats-new-2026](https://www.developersdigest.tech/blog/microsoft-agent-framework-whats-new-2026)  
85. autogen\_agentchat.messages — AutoGen \- Microsoft Open Source, [https\://microsoft.github.io/autogen/stable//reference/python/autogen\_agentchat.messages.html](https://microsoft.github.io/autogen/stable//reference/python/autogen_agentchat.messages.html)  
86. Python 2026 Significant Changes Guide \- Microsoft Learn, [https\://learn.microsoft.com/en-us/agent-framework/support/upgrade/python-2026-significant-changes](https://learn.microsoft.com/en-us/agent-framework/support/upgrade/python-2026-significant-changes)  
87. Overview of Model Clients in AutoGen \| PDF \- Scribd, [https\://www\.scribd.com/document/842625736/Autogen-Tutorial](https://www.scribd.com/document/842625736/Autogen-Tutorial)  
88. autogen\_agentchat.messages — AutoGen \- Microsoft Open Source, [https\://microsoft.github.io/autogen/0.4.5/reference/python/autogen\_agentchat.messages.html](https://microsoft.github.io/autogen/0.4.5/reference/python/autogen_agentchat.messages.html)  
89. Your AI Agent Can Talk. Here Is How to Give It Hands., [https\://spillwave.com/guides/microsoft\_agent\_framework/part-02-building-and-running-an-agent/](https://spillwave.com/guides/microsoft_agent_framework/part-02-building-and-running-an-agent/)  
90. Copilot code review \- langchain-ai/langgraph-supervisor-py \- GitHub, [https\://github.com/langchain-ai/langgraph-supervisor-py/actions/workflows/copilot-pull-request-reviewer/copilot-pull-request-reviewer](https://github.com/langchain-ai/langgraph-supervisor-py/actions/workflows/copilot-pull-request-reviewer/copilot-pull-request-reviewer)  
91. langgraph · PyPI, [https\://pypi.org/project/langgraph/](https://pypi.org/project/langgraph/)  
92. A2A endpoint in Agent Server \- Docs by LangChain, [https\://docs.langchain.com/langsmith/server-a2a](https://docs.langchain.com/langsmith/server-a2a)  
93. What Is LangGraph? State, Nodes and Edges Explained, [https\://devblogs.dewiride.com/ai/langgraph/fundamentals/what-is-langgraph](https://devblogs.dewiride.com/ai/langgraph/fundamentals/what-is-langgraph)  
94. LangChain 101 Manual \- AI Engineering from Scratch, [https\://aiengineeringfromscratch.com/manual-langchain-101](https://aiengineeringfromscratch.com/manual-langchain-101)  
95. Interrupts \- Docs by LangChain, [https\://docs.langchain.com/oss/python/langgraph/interrupts](https://docs.langchain.com/oss/python/langgraph/interrupts)  
96. 250 LangGraph Interview Questions & Answers (2026) \- rpabots.world, [https\://rpabotsworld.com/langgraph-interview-questions/](https://rpabotsworld.com/langgraph-interview-questions/)  
97. Messages \- Docs by LangChain, [https\://docs.langchain.com/oss/python/langchain/messages](https://docs.langchain.com/oss/python/langchain/messages)  
98. langgraph · 711.9M downloads on PyPI \- pepy.tech, [https\://pepy.tech/projects/langgraph](https://pepy.tech/projects/langgraph)  
99. crewai \- PyPI, [https\://pypi.org/project/crewai/](https://pypi.org/project/crewai/)  
100. Releases · crewAIInc/crewAI \- GitHub, [https\://github.com/crewAIInc/crewAI/releases](https://github.com/crewAIInc/crewAI/releases)  
101. CrewAI Review 2026: Score 5.1/10, AMP Pricing, A2A \| bestmultiagent, [https\://bestmultiagent.com/tools/crewai](https://bestmultiagent.com/tools/crewai)  
102. crewAI \- \[BUG\]Type Error in Hierarchical Process Delegation \- GitHub, [https\://github.com/crewAIInc/crewAI/issues/2606](https://github.com/crewAIInc/crewAI/issues/2606)  
103. CrewAI Thinks in People. LangGraph Thinks in Process., [https\://blogs.tanmaybohra.com/posts/crewai-vs-langgraph-mental-model](https://blogs.tanmaybohra.com/posts/crewai-vs-langgraph-mental-model)  
104. Guild vs CrewAI, [https\://www\.guild.ai/compare/crewai](https://www.guild.ai/compare/crewai)  
105. Tool error in the crew where tools are not using · Issue \#981 \- GitHub, [https\://github.com/crewAIInc/crewAI/issues/981](https://github.com/crewAIInc/crewAI/issues/981)  
106. LangGraph vs CrewAI 2026: Head-to-Head Comparison \- Alice Labs, [https\://alicelabs.ai/en/insights/langgraph-vs-crewai-2026](https://alicelabs.ai/en/insights/langgraph-vs-crewai-2026)  
107. Agent Communication, [https\://www\.ce.unipr.it/people/poggi/teaching/das/docs/12-Communication.pdf](https://www.ce.unipr.it/people/poggi/teaching/das/docs/12-Communication.pdf)  
108. classic-agents/PERFORMATIVES.md at main \- GitHub, [https\://github.com/Freelansys/classic-agents/blob/main/PERFORMATIVES.md](https://github.com/Freelansys/classic-agents/blob/main/PERFORMATIVES.md)  
109. 2 Multiagent Systems and Societies of Agents, [https\://cse.sc.edu/\~huhns/chapters/HuhnsStephens-WeissCh2.pdf](https://cse.sc.edu/~huhns/chapters/HuhnsStephens-WeissCh2.pdf)  
110. Verifiable Semantics for Agent Communication Languages, [http\://www\.cs.ox.ac.uk/people/michael.wooldridge/pubs/icmas98.pdf](http://www.cs.ox.ac.uk/people/michael.wooldridge/pubs/icmas98.pdf)  
111. (PDF) Communicative Actions for Artificial Agents \- ResearchGate, [https\://www\.researchgate.net/publication/2822658\_Communicative\_Actions\_for\_Artificial\_Agents](https://www.researchgate.net/publication/2822658_Communicative_Actions_for_Artificial_Agents)  
112. CG-KQML+: An Agent Communication Language and its use in a, [https\://ceur-ws.org/Vol-41/Bouzouba.pdf](https://ceur-ws.org/Vol-41/Bouzouba.pdf)  
113. The State of the Art in Agent Communication Languages, [https\://www\.researchgate.net/publication/215705246\_The\_State\_of\_the\_Art\_in\_Agent\_Communication\_Languages](https://www.researchgate.net/publication/215705246_The_State_of_the_Art_in_Agent_Communication_Languages)  
114. [https\://www\.csc2.ncsu.edu/faculty/mpsingh/papers/mas/computer-acl-98.pdf](https://www.csc2.ncsu.edu/faculty/mpsingh/papers/mas/computer-acl-98.pdf)  
115. 52.pdf \- MEACSE, [https\://meacse.org/ijcar/archives/52.pdf](https://meacse.org/ijcar/archives/52.pdf)  
116. Maintenance of IEEE Standards FAQs, [https\://standards.ieee.org/faqs/maintenance/](https://standards.ieee.org/faqs/maintenance/)  
117. [https\://ppgia.pucpr.br/\~fabricio/ftp/Aulas/Mestrado/AS/Aula3/SC00061G\_FIPA\_ACL.pdf](https://ppgia.pucpr.br/~fabricio/ftp/Aulas/Mestrado/AS/Aula3/SC00061G_FIPA_ACL.pdf)  
118. Broadening the Semantic Coverage of Agent Communicative Acts, [https\://cse.sc.edu/\~huhns/confpapers/JiangHuhnsCommunicativeActs.pdf](https://cse.sc.edu/~huhns/confpapers/JiangHuhnsCommunicativeActs.pdf)  
119. Comparing Agent Communication Languages \- OBJS, [http\://www\.objs.com/agility/tech-reports/9807-comparing-ACLs.html](http://www.objs.com/agility/tech-reports/9807-comparing-ACLs.html)  
120. (PDF) Knowledge Interchange Format Version 3.0 Reference Manual, [https\://www\.researchgate.net/publication/2419061\_Knowledge\_Interchange\_Format\_Version\_30\_Reference\_Manual](https://www.researchgate.net/publication/2419061_Knowledge_Interchange_Format_Version_30_Reference_Manual)  
121. (PDF) Ontology, metadata, and semiotics \- ResearchGate, [https\://www\.researchgate.net/publication/312987111\_Ontology\_metadata\_and\_semiotics](https://www.researchgate.net/publication/312987111_Ontology_metadata_and_semiotics)  
122. A Semantics for the Knowledge Interchange Format \- W3C, [https\://www\.w3c.hu/forditasok/RDF/cached/HayesMenzel-SKIF-IJCAI2001.pdf](https://www.w3c.hu/forditasok/RDF/cached/HayesMenzel-SKIF-IJCAI2001.pdf)  
123. Michael Wooldridge BSc, PhD University of Oxford \- ResearchGate, [https\://www\.researchgate.net/profile/Michael-Wooldridge/5](https://www.researchgate.net/profile/Michael-Wooldridge/5)  
124. (PDF) Dialogue Protocols for Multi-Agent Systems \- ResearchGate, [https\://www\.researchgate.net/publication/2920066\_Dialogue\_Protocols\_for\_Multi-Agent\_Systems](https://www.researchgate.net/publication/2920066_Dialogue_Protocols_for_Multi-Agent_Systems)  
125. [https\://dpsframework.org/essays/poslad/2007-11-01-Poslad\_en.html](https://dpsframework.org/essays/poslad/2007-11-01-Poslad_en.html)  
126. Specification \- What is the Model Context Protocol (MCP)?, [https\://modelcontextprotocol.io/specification/2025-11-25](https://modelcontextprotocol.io/specification/2025-11-25)  
127. What Is the Model Context Protocol (MCP)? An Enterprise Guide, [https\://www\.bdemerson.com/article/model-context-protocol](https://www.bdemerson.com/article/model-context-protocol)  
128. Cut MCP and Tool Overhead to Save Thousands of LLM Tokens Per, [https\://www\.tokenoptimize.dev/guides/reduce-tool-overhead-mcp-tokens](https://www.tokenoptimize.dev/guides/reduce-tool-overhead-mcp-tokens)  
129. Why Your AI Agent Burns 35x More Tokens Than a CLI \| OnlyCLI, [https\://onlycli.github.io/OnlyCLI/blog/mcp-token-cost-benchmark/](https://onlycli.github.io/OnlyCLI/blog/mcp-token-cost-benchmark/)  
130. mcp-turnstile/report/BENCHMARK.md at main \- GitHub, [https\://github.com/singhpratech/mcp-turnstile/blob/main/report/BENCHMARK.md](https://github.com/singhpratech/mcp-turnstile/blob/main/report/BENCHMARK.md)  
131. MCP vs CLI: Benchmarking AI Agent Cost & Reliability \- Scalekit, [https\://www\.scalekit.com/blog/mcp-vs-cli-use](https://www.scalekit.com/blog/mcp-vs-cli-use)  
132. Your MCP Server Is Eating Your Context Window. There's a Simpler, [https\://www\.apideck.com/blog/mcp-server-eating-context-window-cli-alternative](https://www.apideck.com/blog/mcp-server-eating-context-window-cli-alternative)  
133. Stacklok's MCP Optimizer vs Anthropic's Tool Search Tool: A head, [https\://stacklok.com/blog/stackloks-mcp-optimizer-vs-anthropics-tool-search-tool-a-head-to-head-comparison/](https://stacklok.com/blog/stackloks-mcp-optimizer-vs-anthropics-tool-search-tool-a-head-to-head-comparison/)  
134. Token Usage Dropped by 98.7% and Parameter Accuracy Hit 90%, [https\://aimaster.fi/en/artikkelit/token-kulutus-putosi-98-7-prosenttia-ohjelmallinen-tyokalukutsu-ja-mcp-optimointi](https://aimaster.fi/en/artikkelit/token-kulutus-putosi-98-7-prosenttia-ohjelmallinen-tyokalukutsu-ja-mcp-optimointi)  
135. Code Execution with MCP \- Luminity Digital, Inc., [https\://luminitydigital.com/wp-content/uploads/2026/11/claude-code-execution-with-mcp-primer.pdf](https://luminitydigital.com/wp-content/uploads/2026/11/claude-code-execution-with-mcp-primer.pdf)  
136. Code Execution with MCP: How Code Mode Cuts Agent Token, [https\://www\.getmaxim.ai/articles/code-execution-with-mcp-how-code-mode-cuts-agent-token-costs-by-90/](https://www.getmaxim.ai/articles/code-execution-with-mcp-how-code-mode-cuts-agent-token-costs-by-90/)  
137. A2A in Plain English: Read an Agent Card, Then Follow One Task, [https\://dev.to/promptmaster/a2a-in-plain-english-read-an-agent-card-then-follow-one-task-mob](https://dev.to/promptmaster/a2a-in-plain-english-read-an-agent-card-then-follow-one-task-mob)  
138. A2A Guide \- AdCP \- Ad Context Protocol, [https\://docs.adcontextprotocol.org/docs/building/by-layer/L0/a2a-guide](https://docs.adcontextprotocol.org/docs/building/by-layer/L0/a2a-guide)  
139. What is Agent Communication Protocol (ACP)? \- IBM, [https\://www\.ibm.com/think/topics/agent-communication-protocol](https://www.ibm.com/think/topics/agent-communication-protocol)  
140. Agent Communication Protocols Compared: A2A, MCP and ACP, [https\://www\.getmaxim.ai/articles/agent-communication-protocols/](https://www.getmaxim.ai/articles/agent-communication-protocols/)  
141. After MCP comes ACP? A2A? AI communication standards ... \- note, [https\://note.com/ayumero123/n/n161bd70ca434?hl=en](https://note.com/ayumero123/n/n161bd70ca434?hl=en)  
142. [https\://arxiv.org/pdf/2504.16736](https://arxiv.org/pdf/2504.16736)  
143. agent-network-protocol/anp-identity \- GitHub, [https\://github.com/agent-network-protocol/anp-identity](https://github.com/agent-network-protocol/anp-identity)  
144. anp · PyPI, [https\://pypi.org/project/anp/](https://pypi.org/project/anp/)  
145. A Scalable Communication Protocol for Networks of Large ... \- arXiv, [https\://arxiv.org/abs/2410.11905](https://arxiv.org/abs/2410.11905)  
146. Agent-to-Agent Is the New API: A Guide to the Protocols That Matter, [https\://medium.com/@gathright/agent-to-agent-is-the-new-api-a-guide-to-the-protocols-that-matter-eda321a08d15](https://medium.com/@gathright/agent-to-agent-is-the-new-api-a-guide-to-the-protocols-that-matter-eda321a08d15)  
147. Making a request \- SID-1, [https\://platform.sid.ai/docs/sid-2/making-a-request](https://platform.sid.ai/docs/sid-2/making-a-request)  
148. Add support for Free-Form Function Calling and Context ... \- GitHub, [https\://github.com/pydantic/pydantic-ai/issues/2513](https://github.com/pydantic/pydantic-ai/issues/2513)  
149. gpt-5 context-free grammar guide \- Michael Bommarito, [https\://michaelbommarito.com/wiki/models/gpt-5-context-free-grammar-guide/](https://michaelbommarito.com/wiki/models/gpt-5-context-free-grammar-guide/)  
150. AutoGen Alternatives in 2026: Where to Go After AutoGen \- Swarms AI, [https\://www\.swarms.ai/blog/autogen-alternatives](https://www.swarms.ai/blog/autogen-alternatives)  
151. Crew delegation is not working as expected \- CrewAI, [https\://community.crewai.com/t/crew-delegation-is-not-working-as-expected/2988](https://community.crewai.com/t/crew-delegation-is-not-working-as-expected/2988)  
152. tiktoken/tiktoken\_ext/openai\_public.py at main \- GitHub, [https\://github.com/openai/tiktoken/blob/main/tiktoken\_ext/openai\_public.py](https://github.com/openai/tiktoken/blob/main/tiktoken_ext/openai_public.py)  
153. [https\://toonformat.dev/guide/benchmarks.html](https://toonformat.dev/guide/benchmarks.html)  
154. A gateway protocol based on FIPA-ACL for the new agent platform, [https\://www\.researchgate.net/publication/275028618\_A\_gateway\_protocol\_based\_on\_FIPA-ACL\_for\_the\_new\_agent\_platform\_PANGEA](https://www.researchgate.net/publication/275028618_A_gateway_protocol_based_on_FIPA-ACL_for_the_new_agent_platform_PANGEA)  
155. classic-agents/FIPA-COMPLIANCE.md at main \- GitHub, [https\://github.com/Freelansys/classic-agents/blob/main/FIPA-COMPLIANCE.md](https://github.com/Freelansys/classic-agents/blob/main/FIPA-COMPLIANCE.md)  
156. LangGraph Deep Agents: What create\_deep\_agent Adds, [https\://www\.jahanzaib.ai/blog/langgraph-deep-agents](https://www.jahanzaib.ai/blog/langgraph-deep-agents)  
157. Heritage of FIPA-ACL and Speech Acts \| AI Engineering from Scratch, [https\://ai-engineering.academy/learn/16-multi-agent-and-swarms/02-fipa-acl-heritage/](https://ai-engineering.academy/learn/16-multi-agent-and-swarms/02-fipa-acl-heritage/)  
158. [http\://www\.heppnetz.de/files/IEEE-IC-PossibleOntologies-published.pdf](http://www.heppnetz.de/files/IEEE-IC-PossibleOntologies-published.pdf)  
159. Integrating Ontologies, Intelligent Agents, and the Semantic Web, [https\://www\.preprints.org/manuscript/202510.1673/download/final\_file](https://www.preprints.org/manuscript/202510.1673/download/final_file)  
160. Token Efficiency in AI-Assisted Development Guide (2026) \- Agiflow, [https\://agiflow.io/blog/token-efficiency-in-ai-assisted-development](https://agiflow.io/blog/token-efficiency-in-ai-assisted-development)  
161. RESEARCH-structured-output-decoding-2026-06-26.md \- GitHub, [https\://github.com/anthony-chaudhary/fak/blob/main/docs/notes/RESEARCH-structured-output-decoding-2026-06-26.md](https://github.com/anthony-chaudhary/fak/blob/main/docs/notes/RESEARCH-structured-output-decoding-2026-06-26.md)  
162. Advanced Tool Use on the Claude Developer Platform \| Study Notes, [https\://snowan.gitbook.io/study-notes/ai/ai-article-analysis/advanced-tool-use/comic/source](https://snowan.gitbook.io/study-notes/ai/ai-article-analysis/advanced-tool-use/comic/source)  
163. AI agent frameworks compared \- QueryNow, [https\://www\.querynow.com/ai-agents/platforms/agent-frameworks-compared](https://www.querynow.com/ai-agents/platforms/agent-frameworks-compared)  
164. Specification \- What is the Model Context Protocol (MCP)?, [https\://modelcontextprotocol.io/specification/2026-07-28](https://modelcontextprotocol.io/specification/2026-07-28)  
165. Releases · a2aproject/a2a-js \- GitHub, [https\://github.com/a2aproject/a2a-js/releases](https://github.com/a2aproject/a2a-js/releases)  
166. A2A sample events \- Amazon Connect, [https\://docs.aws.amazon.com/connect/latest/devguide/a2a-sample-events.html](https://docs.aws.amazon.com/connect/latest/devguide/a2a-sample-events.html)  
167. The Agent2Agent (A2A) Protocol \| Written by \[object Object\], [https\://blog.prakhars.me/posts/a2a-protocol](https://blog.prakhars.me/posts/a2a-protocol)  
168. i-am-bee/acp: Open protocol for communication between AI agents, [https\://github.com/i-am-bee/acp](https://github.com/i-am-bee/acp)  
169. Create a Message \- Claude API Reference, [https\://platform.claude.com/docs/en/api/beta/messages/create](https://platform.claude.com/docs/en/api/beta/messages/create)  
170. \[2505.02279\] A survey of agent interoperability protocols \- arXiv, [https\://arxiv.org/abs/2505.02279](https://arxiv.org/abs/2505.02279)

[image1]: <[image 1 removed from review copy: image/png, 125339 bytes, 620x775, sha256 91ba965ced54720aee22b9adadeb35546500f408a5fe1a9b6745839f023f5dfd]>

[image2]: <[image 2 removed from review copy: image/png, 159440 bytes, 569x880, sha256 b03f4b0a74622c4f532f4b90d4c748d1adbc807e4b1b81c540d24f715545c5c0]>

[image3]: <[image 3 removed from review copy: image/png, 128597 bytes, 620x751, sha256 5e1460794e4b66966ccf7cc23bcf3d4b5608587e1cf2d22c1d30cb6f577f51e4]>

[image4]: <[image 4 removed from review copy: image/png, 137324 bytes, 620x338, sha256 f50d83435f47fca3ca48c244706771c79678118055d4fc6da43662701369b6df]>