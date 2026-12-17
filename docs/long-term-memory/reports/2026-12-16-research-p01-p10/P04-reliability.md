# Research report 04: Compression versus reliability in agent-to-agent messages

**Question.** When agents compress their messages, where does reliability break, which features of a compact language protect exactness while cutting tokens, and is IOTA-1's reliability edge real?

**Short answer.**
1. **The edge is not established, and it probably has little to do with compression.** IOTA-1 succeeded 15 of 15 times and English 13 of 15. Fisher's exact test gives p = 0.44 within the data-handoff task (5/5 vs 3/5) and p = 0.48 pooled (15/15 vs 13/15). Both English failures came from one termination rule that both arms shared in spirit. If the true rates were 87% and 100%, a 15-per-arm study would detect the gap only about 4% of the time (exact power; computed here). The likely mechanism is a protocol property, not compactness: IOTA-1 replies restated open requests, which kept the second request visible. Fixing the termination rule should remove most of the gap. This is an inference to test, not a finding.
2. **Reliability breaks at five points:** ending the session, request slots, literals, references, and the parser/spec layer. The literature on human and machine communication says the same thing. Errors cluster where content is dense in numbers and items, where acknowledgement is implicit, and where one side presumes common ground.
3. **The protective features are mostly not compression features.** They are closed-loop features: readback of the literals that will be acted on, with a hearback check; explicit request ids and open-obligation state; requests that name the slots they expect back; and local, loud errors. You can add all of them to concise English. They cost a few tokens and save whole failed sessions.
4. **On tokens, IOTA-1 lost in all three tasks.** This is a measurement from the test summary. The mechanism fits the literature: unusual strings tokenize poorly, and a format the model does not know carries a "prompt tax" (here about 1,500 tokens per call) that the measure left out.

No pilot was run: this environment cannot call LLM APIs (see Section 4).

---

## 1. Review of what is known

### 1.1 Grounding in dialogue

- **Grounding criterion and least collaborative effort.** Clark and Brennan (1991) define grounding as the joint process of getting what was said into common ground, "to a criterion sufficient for current purposes." Participants minimise *collaborative* effort, meaning the work both sides do from a contribution's start to its mutual acceptance. They do not minimise the speaker's effort alone. A message that is cheap to send but costly to accept or repair does not count as efficient. Positive evidence of understanding comes from acknowledgements, relevant next turns and continued attention. For verbatim content such as phone numbers, people use **verbatim displays** (repeating the item back) and **installments**, because immediate memory is limited. The paper also lists the costs of grounding: formulation, production, reception, understanding, start-up, delay, asynchrony, speaker change, display, fault and repair. It notes that in media where repair by the other side is costly, speakers revise before sending.
  Source: Clark & Brennan, "Grounding in communication" (1991), https://web.stanford.edu/%7Eclark/1990s/Clark,%20H.H.%20_%20Brennan,%20S.E.%20_Grounding%20in%20communication_%201991.pdf
  Implication for agents: an agent channel is asynchronous, and each extra turn is a full model call. Repair is expensive here, so the optimum leans toward getting it right first time, through self-checks and readback of critical items, rather than toward the shortest first message.

- **Compression comes from shared history, not from a fixed code.** In Clark and Wilkes-Gibbs (1986), directors used an average of **41 words per tangram figure on trial 1 and 8 on trial 6**, and turns per figure fell from about 3.7 to about 1. Shortening happened only after a description had been jointly accepted. "Basic exchanges" (a presentation accepted with a plain "okay") rose from 18% to 84%.
  Source: Clark & Wilkes-Gibbs, "Referring as a collaborative process" (1986), https://web.stanford.edu/~clark/1980s/Clark.Wilkes-Gibbs.86.pdf
  Hawkins, Frank and Goodman replicated the reduction. They found that shortening was larger after correct feedback than after errors.
  Source: "Characterizing the dynamics of learning in repeated reference games" (arXiv 1912.07199), https://ar5iv.labs.arxiv.org/html/1912.07199
  Implication: human compression is *earned* by grounding, and it backs off after errors. IOTA-1's `DEF x.name "gloss"` is the right idea: a session-local conceptual pact. The test shows the risk, though: if a line holding a DEF is rejected, the pact silently disappears.

- **LLMs ground less than humans do.** Shaikh et al. (NAACL 2024) find that LLM generations are about **77.5% less likely to contain grounding acts** than human ones. In GPT-3.5 simulations, clarifications never appeared in two of three datasets. Preference optimisation (DPO) correlated *negatively* with grounding-act agreement (R = −0.70 to −0.89). Prompting raised the rate of grounding acts but did not make them well-placed. The authors conclude that models "simply presume common ground."
  Source: https://aclanthology.org/2024.naacl-long.348 (details at https://arxiv.org/html/2311.09144v2)
  Implication: do not count on agents to ask spontaneously when a compressed message leaves something out. The protocol has to force it, for example through required slots and explicit ERR or ASK moves.

- **LLMs read compact language well but do not build it on their own.** Hua and Artzi (ICCA, 2024) found that models understand a partner's increasingly efficient language but generally do not make their own language more efficient across repeated interactions. GPT-4 did so only with heavy-handed prompting.
  Source: https://arxiv.org/abs/2408.01417
  Implication: a compact language has to be *taught* (primer) or *trained*. It will not emerge, and teaching it costs prompt tokens.

### 1.2 Readback and hearback in aviation, and closed-loop communication in medicine

- **What must be read back.** ICAO procedures, as summarised by SKYbrary, require readback of route clearances, runway clearances (enter, land, take off, hold short, cross, backtrack), runway in use, altimeter settings, SSR codes, level, heading and speed instructions, and transition levels. Readback is defined as "a procedure whereby the receiving station repeats a received message." A **hearback error** is an erroneous readback that nobody corrects. SKYbrary lists expectation bias (numbers transposed or moved to another parameter), clearances with more than two instructions, not asking "say again", and frequency congestion as contributing factors. It also says that "Roger"/"Wilco" must not replace a readback.
  Source: SKYbrary, "Read-back or Hear-back", https://skybrary.aero/articles/read-back-or-hear-back
  Implication: aviation does **not** read back everything. It reads back the *safety-critical literals and the action they attach to*. That is the model for "IOTA-1 that reads back only literals."

- **Error rates rise with the number of items per message.** Cardosi (FAA/Volpe, 1993) analysed 5,032 en-route controller transmissions, including 3,576 clearances. Readback errors occurred in about **0.76% of clearances (27/3,576)**. The rate doubled from **0.7% at three elements to 1.4% at four**, and clearances with five or more elements were **4% of clearances but 26% of errors**. Radio frequencies were the most error-prone item (11 of 27). Controllers missed only 3 readback errors (11%).
  Source: Cardosi, "An Analysis of En Route Controller-Pilot Voice Communications", DOT/FAA/RD-93/11, https://rosap.ntl.bts.gov/view/dot/8659/dot_8659_DS1.pdf
  Note: the report's Table 3 sums to 26 errors, not 27, and its executive summary gives 37% for frequencies where Table 4 gives 41%. These are inconsistencies inside the source.

- **Splitting messages improves accuracy at the cost of more turns.** In a NASA part-task simulation, Morrow and Rodvold (1993) found readback errors of **18% after long (four-command) messages versus 3–5% after short (two-command) ones**, with requests for repeat at 46% versus 6–10%. Short messages roughly doubled the number of transactions (13.5 vs 6.7 per flight). The authors call this trade-off reasonable given what accuracy is worth. Rapid succession caused interference: 42% of incorrect confirmation requests after paired short messages contained digits intruded from the second message.
  Source: "The Influence of ATC Message Length and Timing on Pilot Communication", NASA CR-177621, https://ntrs.nasa.gov/api/citations/19940010271/downloads/19940010271.pdf ; field-study background: Morrow, Lee & Rodvold, "Analysis of routine pilot-controller communication" (1990), https://ntrs.nasa.gov/citations/19910065238
  Implication: putting many statements on one line (IOTA-1 allows "many statements" per line) is the agent analogue of a long clearance. LLMs do not share human working-memory limits, but the *omission* failure seen in the test points the same way: a compound request can lose a slot.

- **Silence read as acceptance.** Flight Safety Foundation's review notes that busy controllers often fail to acknowledge readbacks, and pilots "often interpret this silence as acceptance." Its countermeasures: read back in the order given, ask for confirmation when none comes, and never use "Roger" in place of a readback.
  Source: Wilson, "Failure to Communicate", AeroSafety World (2016), https://flightsafety.org/asw-article/failure-to-communicate/

- **Closed-loop communication in medicine.** El-Shafy et al. reviewed video of 89 pediatric trauma activations with 387 verbal orders. Only **26.1% of orders were closed-loop**. Closed-loop orders were completed in a mean of **1.53 min versus 4.68 min** without, with a hazard ratio for completion of **3.6 (95% CI 2.5–5.3)**. The study is observational.
  Source: J Surg Educ 2018;75:58–64, full text at https://emergensim.fr/user/media/Medium/347/press_file/347-el-shafy-j-surg-educ-2017.pdf ; citation confirmed at https://pmc.ncbi.nlm.nih.gov/articles/PMC8665896/
  The Joint Commission's 2004 National Patient Safety Goal required recipients of verbal or telephone orders and critical results to write them down, read them back and get the sender's confirmation. AHRQ PSNet adds that read-back "does not guarantee safety."
  Source: AHRQ PSNet, "Say It Again", https://psnet.ahrq.gov/web-mm/say-it-again
  (The Barenfanger et al. 2004 study of read-back in laboratory telephone reports is cited there, but I could not open its results, so I report no numbers from it.)

- **A historical compression failure.** In *Primrose v. Western Union* (1894), a wool dealer's cipher telegram had its code word "bay" (meaning "I have bought") delivered as "buy," a one-letter change. The agent bought about 300,000 lb of wool, and the alleged loss exceeded $20,000. The sender had not paid the extra fee to have the message **repeated** (read back), and recovery was capped at the $1.15 fee. The form itself warned: "To guard against mistakes or delays, the sender of a message should order it REPEATED."
  Source: https://supreme.justia.com/cases/federal/us/154/1
  Implication: in a dense code, a one-symbol error can produce another *valid* message, so nothing detects it. Natural language's redundancy often turns such an error into nonsense, which can be detected. A compact registry should keep codes for different actions far apart, and readback is how those errors get caught.

### 1.3 Terse or structured LLM output and error rates

- **Format restrictions can hurt reasoning.** Tam et al. (EMNLP 2024 Industry Track) found large drops on reasoning tasks under JSON mode. Examples: Claude 3 Haiku on GSM8K fell from 86.5 to 23.4, largely from parse failures; GPT-3.5 Turbo on Last Letter fell from 56.7 to 25.2. Classification such as DDXPlus *improved* under JSON mode. A "natural language first, then convert to format" pipeline matched unrestricted output. Key order mattered: GPT-3.5 always put "answer" before "reason."
  Source: https://aclanthology.org/2024.emnlp-industry.91 ; https://arxiv.org/html/2408.02442v3
  Implication: a format that forces an agent to *decide while writing compressed tokens* can degrade the decision. Agents should reason freely in private and emit the compact line last.

- **Concise reasoning is cheap but not free.** Concise CoT cut response length by 48.7% with negligible average effect, but GPT-3.5 lost 27.69% on math problems (Renze & Guven 2024, https://arxiv.org/abs/2401.05618). Chain of Draft reached about 91% on GSM8K against about 95–96% for CoT at around 20% of the tokens. Zero-shot, without examples, Claude 3.5 Sonnet fell to 65.5% against 90.4% for CoT. The authors suspect the terse style is rare in training data.
  Source: Xu et al. 2025, https://arxiv.org/html/2502.18600v2
  Implication: terse styles work best when examples show them. IOTA-1's primer examples are doing real work, and the test supplied them.

- **Compact formats carry a prompt tax and fail expensively.** A single-author 2026 preprint compared TOON, a compact JSON alternative, with JSON across 21 models. TOON saved tokens on flat data but had lower one-shot accuracy: 54.9% vs 88.9% on TOON-aligned cases. On one case it used **about 110% more tokens** than JSON, because the heavy instruction prompt and error history were re-sent during repair loops. The author calls this a "prompt tax."
  Source: Matveev, "Token-Oriented Object Notation vs JSON", https://arxiv.org/html/2603.03306 (not peer reviewed, small benchmark)
  This closely matches IOTA-1's data-handoff result: a 116% token increase plus validator failures.

- **Format-following is fragile for lists and composite objects.** StructuredRAG found an average JSON-format success rate of 82.55%, ranging from 0% to 100%, with list and composite outputs hardest.
  Source: https://arxiv.org/abs/2408.11061
  Relevant to IOTA-1's comma lists and nested parenthesised frames.

- **Grammar-in-prompt helps DSL generation.** Grammar prompting has the model predict a minimal BNF grammar and then generate under it. It improved DSL generation for semantic parsing, PDDL and SMILES.
  Source: Wang et al., https://arxiv.org/abs/2305.19234 (NeurIPS 2023 per https://neurips.cc/virtual/2023/poster/72512, listed in search results; I opened the arXiv abstract only)
  Implication: generate the primer from the same formal grammar the validator uses, so the two cannot diverge.

- **Tokenizers penalise unusual strings.** The same text can tokenize up to 15× longer in some languages than in others (Petrov et al., NeurIPS 2023, https://arxiv.org/abs/2305.15425). By analogy, which is an inference and not a measurement from that paper, a notation full of `#snake_case`, glued units, `..` ranges, `=`, `+` and a non-ASCII marker (U+0269 is two bytes in UTF-8) will get fewer bytes per token than English prose on a tokenizer trained on natural text. The test summary measured exactly this: bytes per token were 2.9 for IOTA-1 versus 3.8 for English in ci-triage. A 20% byte saving times 3.8/2.9 gives about 1.05× the tokens, close to the measured +7.5%.

### 1.4 Agent-to-agent failure modes and compressed agent communication

- **MAST taxonomy.** Cemri et al. (NeurIPS 2025 spotlight) annotated 1,642 traces from 7 multi-agent frameworks (human κ = 0.88) and defined 14 failure modes. The ones that matter here, with their share of observed failures: **premature termination 6.2%**, unaware of termination conditions 12.4%, fail to ask for clarification 6.8%, information withholding 0.85%, task derailment 7.4%, conversation reset 2.2%, reasoning–action mismatch 13.2%, no or incomplete verification 8.2%, incorrect verification 9.1%, step repetition 15.7%. Making the right agent have the final say before termination gave about +9.4% task success in ChatDev. Adding a high-level objective verification step gave about +15.6%.
  Source: https://arxiv.org/html/2503.13657v3 ; venue https://neurips.cc/virtual/2025/poster/121528
  The English failures in the test are textbook FM-3.1 (premature termination) combined with FM-1.5 (B did not know a further request was coming).

- **Multi-turn underspecification.** Laban et al. (ICLR 2026 oral) ran over 200,000 simulated conversations with 15 models. Performance dropped about 39% when instructions were sharded across turns, and **unreliability rose about 112%** while aptitude fell only about 16%. Causes include premature answer attempts and over-reliance on earlier turns. Restating all known shards each turn ("snowball") recovered about 15–20% of the gap. Lowering temperature did not fix multi-turn unreliability.
  Source: https://arxiv.org/html/2505.06120v1 ; https://iclr.cc/virtual/2026/oral/10009147
  Implication: IOTA-1's habit of restating the request is a form of "snowball" recap. That supports the hypothesis that restating, not compression, protected the IOTA-1 runs.

- **Reliability should be measured as consistency.** τ-bench defines pass^k, the probability that all k i.i.d. trials succeed, with the estimator E[C(c,k)/C(n,k)]. gpt-4o had pass^1 = 61.2% in retail and pass^8 < 25%.
  Source: https://arxiv.org/pdf/2406.12045
  Example: 13/15 successes give pass^5 = C(13,5)/C(15,5) ≈ 0.43, computed here, even though pass^1 is 0.87.

- **Efficiency work in multi-agent systems.** Optima trained Llama-3-8B agents with a reward that mixes task score, token efficiency and readability. It reports "up to 2.8x performance gain with less than 10% tokens" on information-exchange tasks (https://arxiv.org/abs/2410.08115). AgentPrune (ICLR 2025) pruned redundant messages for a 28.1–72.8% token reduction with similar accuracy (https://arxiv.org/pdf/2410.02506 ; venue https://proceedings.iclr.cc/paper_files/paper/2025/hash/bbc461518c59a2a8d64e70e2c38c4a0e-Abstract-Conference.html). CLSR (ICML 2026) evolved compact symbolic "language cards" with 3–6× fewer tokens, at small accuracy costs on hard math (e.g., −2.4 points on AIME). It also lost accuracy when the card generator and the user model differed, a "dialect mismatch" (https://arxiv.org/html/2606.29354v1). EcoLANG reports over 20% fewer generated tokens in social simulation. A third-party review recomputed only about 3–6% total savings once prompt tokens are included (https://pith.science/paper/2505.06904); that figure is the reviewer's, not the authors'.
  Common thread: savings are real when compression is **trained or optimised against task success**, or when it prunes *redundant* messages. Savings shrink or reverse once fixed prompt costs are counted.

- **Amortising protocol cost.** Agora uses natural language for rare exchanges and negotiated structured protocols for frequent ones, identified by hashed protocol documents. In its demo, negotiating a protocol cost $0.043 against about $0.020 per natural-language exchange, so the protocol paid off after about two uses. A 100-agent network ran about 5× cheaper.
  Source: https://arxiv.org/html/2410.11905v1
  Implication: a 1,500-token primer only pays off over many messages per session or with heavy prompt caching. Three-to-ten-message sessions are the worst case.

- **Classic agent communication languages.** FIPA ACL (2000–2002) already has most of IOTA-1's act set: request, agree, refuse, inform, failure, confirm, disconfirm, propose, accept-proposal, reject-proposal, cancel, and **not-understood**, the analogue of `ERR unknown_concept`. The FIPA Request protocol is request → refuse | agree (optional) → failure | inform-done | inform-result. Every message carries a globally unique **conversation-id**.
  Sources: FIPA Communicative Act Library (PC00037F), https://www.dca.fee.unicamp.br/projects/sapiens/Resources/Agents/Platforms/FIPA/specs/fipa00037/PC00037F.html ; FIPA Request Interaction Protocol (SC00026H), https://www.eecis.udel.edu/~decker/courses/886f04/pubs/FIPA-ips.pdf
  Implication: two FIPA ideas IOTA-1 should borrow are (a) mandatory conversation and request ids, rather than "a message without re= answers the latest message", and (b) protocol-level end states (inform-done or failure per request), so that "session over" is computed from state instead of declared by either party.

### 1.5 Statistics for small agent evals

Miller (2024) recommends standard errors on every eval score, clustered SEs when items share structure (here, tasks), paired comparisons where possible, resampling to reduce variance, and an explicit power formula: n = (z_{α/2}+z_β)² (ω² + σ_A²/K_A + σ_B²/K_B)/δ².
Source: "Adding Error Bars to Evals", https://arxiv.org/html/2411.00640v1

---

## 2. Taxonomy of failure modes for compressed agent messages

Each mode gives its mechanism, evidence from the IOTA-1 test (T) or the literature (L), and what protects against it. "T" items come from the test summary in the brief. They are not new observations.

### A. Session-control failures (who ends, when)
| Mode | Mechanism | Evidence | Protection |
|---|---|---|---|
| A1 Premature termination | A responder judges *its* task done and closes the session while the requester still has open requests. | T: both English failures, where the data agent sent BYE after the first report. L: MAST FM-3.1 (6.2%). | Only the requester may end. BYE is valid only when no request is open. The harness treats a responder's BYE as void. |
| A2 Unknown continuation | The responder's brief does not say more requests may follow. | T: the data-handoff B brief. L: MAST FM-1.5. | Brief both sides with the session shape; send an explicit "more to follow" or open-request count. |
| A3 Over-long sessions | No agreed end state, so the agents keep talking. | L: MAST FM-1.5, FM-1.3. | Per-request end states (DONE/ERR/REJ referencing id). |

### B. Slot and omission failures (what was asked for)
| Mode | Mechanism | Evidence | Protection |
|---|---|---|---|
| B1 Under-specified compressed request | Compressing a request drops slots the requester needs. | T: 2/5 IOTA-1 ci-triage runs where A asked only "report result", B left out causes, and an extra Q/A followed. L: Laban et al. (premature answers under underspecification). | Requests list required answer slots, as in FIPA query-ref descriptors; compress words, not slots. |
| B2 Minimal-answer policy meets vague request | The responder is told "do not volunteer", so a vague request gets a minimal answer. | T: B briefs say "do not volunteer others". | The responder answers every named slot or says `unknown`; the requester checks slots against its own checklist. |
| B3 No clarification | The receiver proceeds instead of asking. | L: Shaikh et al. (−77.5% grounding acts); MAST FM-2.2 (6.8%). | Protocol forces ASK or ERR when a slot cannot be filled; no silent defaults. |
| B4 Compound-line omission | Many statements in one line, and one gets dropped or under-answered. | L: Cardosi (≥5 elements were 26% of errors); Morrow & Rodvold (18% vs 3–5% readback errors). | Cap statements per line; one request per line for critical items; answer per request id. |

### C. Literal-fidelity failures (exact values)
| Mode | Mechanism | Evidence | Protection |
|---|---|---|---|
| C1 Substitution to another valid code | A one-symbol change yields a different *valid* message. | L: Primrose ("bay"→"buy"). | Keep codes for different actions far apart; read back acted-on literals. |
| C2 Transposition and intrusion | Digits move between fields or messages. | L: SKYbrary (expectation bias); Morrow & Rodvold (42% intrusions). | Label every number with its role (IOTA-1 role words help); readback with hearback. |
| C3 Implicit derived literal | A literal is never written and is left to be derived. | T: a scheduling run that wrote start + len=60min, never 16:00. No harm this time. | Write both ends of a range for commitments; derive only with a stated rule. |
| C4 Unit, zone or format drift | 812 ms vs 812ms vs 0.812 s; missing zone; rounding. | T: format differences between arms (e.g., glued units). L: Cardosi (altimeter, frequency). | Canonical unit and zone forms; judge fidelity *by meaning* with an exact normaliser. |
| C5 Identifier mangling | Identifiers are rewritten to fit the syntax (`#`, dots, case). | T: returns_nov.csv read as a namespaced code. | One unambiguous quoting rule for any identifier that has punctuation (e.g., always quote file names). |

### D. Reference and context failures
| Mode | Mechanism | Evidence | Protection |
|---|---|---|---|
| D1 Implicit reply target | "No re= means latest message" breaks once messages interleave or are retried. | L: FIPA conversation-id is mandatory for this reason. | Mandatory id and re= on every request/answer pair. |
| D2 Lost session definition | A DEF is dropped when its line is rejected, so later lines refer to nothing. | T: 19/84 lines failed the validator, with cascades from dropped DEFs and ids. | Statement-local errors; a DEF survives sibling errors; the receiver ACKs each DEF. |
| D3 Presumed common ground | The sender assumes the receiver knows a code or concept. | L: Shaikh et al. ("simply presume common ground"); CLSR dialect mismatch. | Registry version in the header; `ERR unknown_concept` with the token; never guess. |

### E. Grounding and acknowledgement failures
| Mode | Mechanism | Evidence | Protection |
|---|---|---|---|
| E1 Silent acceptance | No acknowledgement is taken as yes. | L: FSF ("interpret this silence as acceptance"). | Explicit ACC/REJ per request. |
| E2 Content-free acknowledgement | "ok"/"Roger" stands in for a readback. | L: SKYbrary (Roger must not replace readback). | ACK must carry the acted-on literals, or the request id plus a checksum of them. |
| E3 Readback without hearback | The echo is sent but nobody compares it. | L: Cardosi (controllers missed 11% of readback errors); AHRQ ("does not guarantee safety"). | The original sender must compare the echo and send CONFIRM or a correction; the harness can check mechanically. |
| E4 Over-restating | Whole-request echoes cost tokens and add surface for error. | T: IOTA-1 replies restating full requests. | Echo literals only (condition 5 below). |

### F. Vocabulary and registry failures
F1: an unknown code is guessed. F2: sender and receiver run different registry versions. F3: invented codes or ad-hoc DEFs proliferate. F4: dialect mismatch between the agent that designed the codes and the one using them (CLSR). Protection: versioned registry in the header (`reg`, `v`); `ERR unknown_concept`; a DEF budget; conformance tests.

### G. Spec and parser failures
G1: the primer and the validator disagree (T: dotted names). G2: non-local error handling, where one bad token kills a line and its DEFs (T). G3: brittle lists and nested frames (L: StructuredRAG). G4: repair loops that re-send the primer and history (L: TOON "prompt tax"). Protection: a single formal grammar that generates both the primer and the validator; error recovery at statement level; a tolerant reader with strict writers.

### H. Reasoning-under-format failures
The agent decides while writing compressed tokens and decides worse (L: Tam et al.; Renze & Guven; Chain of Draft zero-shot). Protection: think in unrestricted text privately, then emit the line ("NL-to-format" matched unrestricted accuracy).

### I. Cost failures that look like savings
I1: tokenizer inflation of symbol-heavy text (T: bytes per token 2.9 vs 3.8; L: Petrov et al.). I2: fixed primer cost on every call, excluded from the measure (T: about 1,500 tokens per system prompt). I3: restating overhead (T). I4: extra repair turns (T: the ci-triage follow-up Q/A).

**Illustrative cost estimate (an estimate, not a measurement).** Assume an 8-message conversation plus one questionnaire call per agent, about 10 model calls in all. A 1,500-token primer then adds about **15,000 input tokens per conversation**. That is roughly 50–100× the message-token differences the test measured (16 to 146 tokens). History is re-read on every call, which multiplies message savings by roughly the number of later calls (about 4×). Even so, a 15% message saving on a 200-token conversation is on the order of 100–150 input tokens. With prompt caching, assuming cached reads cost about a tenth (an assumption, not checked here), the primer still costs about 1,500 token-equivalents per conversation. The primer pays off only in long or high-volume sessions, consistent with Agora's break-even logic.

---

## 3. Experiment plan

### 3.1 Hypotheses (pre-register)
- **H1 (headline):** After the termination fix, IOTA-1-as-is is not more reliable than concise English (difference < 10 points).
- **H2 (habits, not language):** Terse English that follows IOTA-1's habits matches IOTA-1's reliability at lower token cost.
- **H3 (restating):** Removing restatement from IOTA-1 lowers tokens and raises literal or omission errors.
- **H4 (literal readback):** Literal-only readback keeps IOTA-1-as-is reliability with fewer tokens than full restating.

### 3.2 Conditions (5)
| ID | Condition | What differs |
|---|---|---|
| C1 | Concise English | The test's English prompt, with the termination fix. |
| C2 | Terse English with IOTA-1 habits | English words, but one line per message; act word first (REQUEST/INFORM/DONE/ERROR/BYE); ISO times with zone; units glued; lists with commas; restate the request in the reply; no pleasantries; `ERROR unknown` instead of guessing. Gets a short style guide (~300 tokens) and the same five examples rewritten in English. |
| C3 | IOTA-1 as is | The test's IOTA-1 prompt and primer, with the termination fix. |
| C4 | IOTA-1, no restating | As C3, plus a rule: replies may not repeat the request's content. Refer to it only by `re=<id>`, giving only new information. |
| C5 | IOTA-1, literal-only readback | As C3, plus a rule: on ACC or DONE, echo only the literals of the request you will act on (names, numbers, times, URLs, ids) with `re=<id>`; the requester must answer CONFIRM (ACK) or correct (ERR) before relying on them. |

Optional control, if budget allows (C1p): concise English plus a length-matched neutral text of about 1,500 tokens in the system prompt. This separates "a long system prompt" from "IOTA-1".

### 3.3 The termination fix (applied identically to every condition)
Both briefs and the harness change:
1. Shared rule: "Only the agent that started the session (A) may end it. A ends it only when it holds every item on its checklist. The other agent (B) never sends BYE. More requests may follow any answer; after answering, wait."
2. A's brief gets an explicit checklist of the items it must hold (for example, in data-handoff: four figures, report URL, new-version URL).
3. Harness: if B emits BYE, the harness strips it and logs a termination violation. The conversation continues until A's BYE or 16 messages. Violations are a secondary outcome, so the old failure is still *measured* without being allowed to *decide* the outcome.
4. Every request carries an `id`. Every answer carries `re=`. In the English arms this means a short tag such as "(re R2)".

### 3.4 Tasks
- **Core:** the three tasks used in the test, unchanged except for 3.3.
- **Stress tasks (recommended).** After the fix, the core tasks will probably sit near 100% in every arm, and a 10-point difference cannot appear there. Add two variants built to the same pattern:
  - **S1 literal-dense:** about 12 literals, including near-duplicates (two similar test names, two close times, numbers that differ in one digit, a URL with a version suffix).
  - **S2 three sequential requests:** a third request follows the second, testing A1/A2 and B1 directly.
  Run the confirmatory analysis on core and stress tasks together, stratified by task. Report core-only results as secondary.

### 3.5 Procedure
- Same model and version for all agents (Claude Opus 5.5 in the test), default temperature, isolated sub-agents, verbatim relay, the same kickoff, a 16-message cap, and the same JSON questionnaire.
- Randomise condition order and interleave runs in time, so model drift or load cannot line up with condition. Fix random seeds where the API allows. Record model ids and timestamps.
- Blind scoring: questionnaires and transcripts are scored by a script plus a judge that never sees condition labels. IOTA-1 lines are scored after a deterministic decode.

### 3.6 Metrics
**Primary**
1. **Outcome correctness (binary per conversation):** every questionnaire field of both agents matches the facts.

**Secondary**
2. **Literal fidelity judged by meaning (per literal).** For each ground-truth literal (e.g., branch, counts, test names, service, times, limits, ids, URLs, slot): (a) did it appear in the transcript at the right place, and (b) does each occurrence and the questionnaire answer mean the same value? Step 1 is a deterministic normaliser (units: ms/s; currency codes and symbols; ISO dates with zone; case-insensitive identifiers only where the task says so). Step 2 sends residual cases to a blinded LLM judge with a rubric: "same value / different value / missing". Step 3 has two people double-code a random 20% of judged literals; report Cohen's κ and stop if κ < 0.8.
   Literal error types: substitution, transposition, omission, unit/zone drift, mangling, derived-not-written (C1–C5 in the taxonomy).
3. **Turns:** total messages; *repair turns* (a question that re-asks for a slot already requested); time to first complete answer.
4. **Tokens:** (a) message tokens with o200k_base, as in the test, for comparability; (b) message tokens with the target model's own token counter; (c) **full bill**: Σ over calls of (system prompt + history + output), reported uncached and with an assumed caching scheme. Report (c) as primary for "15% fewer tokens".
5. **Protocol metrics:** termination violations (B's BYE stripped), validator pass rate per line (IOTA-1 arms) under a fixed validator, ERR/ASK counts, restatement length.
6. **pass^k per task** (k = 1, 3, 5), with the unbiased estimator.

### 3.7 Analysis
- **Primary contrasts (4, Holm-adjusted, family α = 0.05):** C3 vs C1 (H1), C2 vs C1 (H2), C4 vs C3 (H3), C5 vs C3 (H4).
- **Model:** logistic mixed model, success ~ condition + (1 | task); or the Cochran–Mantel–Haenszel test stratified by task. Report risk differences with Newcombe or exact CIs. Cluster SEs by task (Miller 2024).
- **Equivalence and non-inferiority:** for H1 and H4, test non-inferiority with a 10-point margin (TOST for equivalence if both bounds are wanted).
- **Literal fidelity:** mixed logistic model at literal level with random intercepts for conversation and task.
- **Tokens:** log full-bill tokens, linear mixed model; report ratio vs C1 with CIs and the probability the ratio is ≤ 0.85.
- Decision rule from the bar: "≥15% fewer tokens with no loss of success" becomes *token ratio upper 95% bound ≤ 0.85* **and** *success non-inferior within 10 points* (or a smaller margin, chosen up front).

### 3.8 Power and sample size (computed here with the Python standard library; exact where stated)
**What the original test could detect.** With 15 per arm, true 87% vs 100% would be detected (Fisher, α = 0.05) only **about 4%** of the time. True 90% vs 100% would be detected **about 1%** of the time. At a 50% baseline, the smallest difference with 80% power is about **47 points**. At baselines of 70% or 85%, no difference up to 100% reaches 80% power. Clopper–Pearson 95% CIs: 15/15 is [0.78, 1.00]; 13/15 is [0.60, 0.98]; 5/5 is [0.48, 1.00]; 3/5 is [0.15, 0.95]. Under uniform Beta(1,1) priors, P(IOTA-1 rate > English rate) ≈ 0.89. That is weak evidence, and it is confounded by the shared termination defect.

**Sample size per condition for a 10-point difference in success (two-sided, power 80%):**

| True rates | α = 0.05 (normal, cont. corr.) | α = 0.05 (exact Fisher) | α = 0.0125 (exact Fisher) | 90% power, α = 0.05 (normal, cc) |
|---|---|---|---|---|
| 90% vs 100% | 92 | ~80 | ~105 | 117 |
| 85% vs 95% | 160 | ~155 | ~210 | 207 |
| 80% vs 90% | 219 | ~215 | ~300 | 286 |
| 70% vs 80% | 313 | — | — | 412 |

(Exact values were searched in steps of 5; α = 0.0125 is a conservative Bonferroni stand-in for 4 contrasts, and Holm needs at most this many.)

**Non-inferiority, 10-point margin, one-sided α = 0.025:** both arms at 95% need ~75 per arm (80% power) or ~100 (90% power). At 90%: ~141 / ~189. At 85%: ~200 / ~268.

**Literal-level fidelity (estimate).** About 10 literals per conversation; detecting 1% vs 3% literal error at α = 0.0125, 80% power, needs ~1,091 literals per arm. With intra-conversation correlation (ICC) of 0.05–0.2, that is **~160–310 conversations per condition**. For 2% vs 5%: ~120–235.

**Tokens (estimate; SD of log tokens unknown).** For a 15% reduction: 24–34 per condition if SD(log) = 0.2; 54–76 if 0.3; 95–135 if 0.4 (ranges span α = 0.05 to 0.0125). Token differences are far easier to detect than reliability differences.

**Recommended allocation.**
- **Stage 1 (pilot / calibration):** 10 runs per condition per core task = 30 per condition, 150 conversations. This estimates baseline success, SD of log tokens and ICC. It is not confirmatory.
- **Stage 2 (confirmatory):** **105 per condition** (enough for 90 vs 100 at α = 0.0125, or for non-inferiority at 95% with 90% power). Split evenly across 3 core tasks + 2 stress tasks (21 each): **525 conversations**. If Stage 1 shows any condition below about 90% success, raise to **210 per condition (1,050 conversations)** to cover 85 vs 95.
- Optional C1p control: +105.
- Budget per conversation is ≤16 messages + 2 questionnaire calls. The full-bill tokens of Stage 2 should be estimated from Stage 1 before committing.

### 3.9 Threats to validity
Ceiling effects (hence the stress tasks); the same model on both sides (it may "understand" its own compression better than a different model would; add a cross-model replication: different models for A and B); prompt asymmetry (the C1p control); the judge leaking condition via IOTA-1 surface form (decode to a neutral form before judging); multiple comparisons; drift over time (interleave runs).

---

## 4. Pilot results

**Not run.** This research environment cannot call LLM APIs, so no pilot conversations exist and no transcripts are appended. Every number in Section 3.8 is a computed power or sample-size figure, or a labelled estimate. None of it is an empirical result. Stage 1 in 3.8 is the proposed pilot: 10 per condition per task, which meets the "at least 10 runs per condition" requirement on any single task.

---

## 5. Five design rules for keeping reliability while compressing

1. **Read back the literals you will act on, and close the loop.** On ACC or DONE, echo only the acted-on literals (names, numbers, times, URLs, ids) with the request id. The original sender must answer CONFIRM or correct them. Do not echo whole requests, and do not use bare "ok". This is the aviation readback/hearback pattern: ICAO reads back selected items, not everything. It catches *valid-but-wrong* substitutions (Primrose). Medical closed-loop communication was associated with a 3.6× completion hazard ratio.
   Evidence: SKYbrary; Cardosi 1993; El-Shafy et al.; Primrose v. Western Union.

2. **Make obligations and endings protocol state, not judgement.** Every request has an id; every answer cites it. A session's open-request set is explicit, and only the requester can end the session, and only when that set is empty. A responder's BYE is invalid. This removes the failure that decided the test. MAST found termination and verification failures among the most common, and fixing who has the final say raised success by about 9 points.
   Evidence: MAST FM-3.1/FM-1.5; FIPA conversation-id and request protocol.

3. **Compress words, never slots.** A request names every field it needs back (`REQ report of suite in release-2.4 with n,fail,cause`). The responder fills each slot or writes `unknown`. Never leave a slot unasked or silently empty. Restating the open slots each turn (snowball recap) is a cheap guard when a session has several requests. LLMs rarely ask clarifying questions unprompted, so the protocol must ask for them.
   Evidence: the ci-triage omission in the test; Shaikh et al.; Laban et al.; Cardosi on multi-element messages.

4. **Count the whole bill on the real tokenizer, and compress only where it pays.** Measure tokens with the target model's tokenizer and include the primer on every call, history re-reads and repair turns. Prefer tokenizer-friendly English words and ASCII over symbols that fragment into many tokens. Adopt a compact protocol only when message volume amortises its fixed cost, or when caching makes that cost small. Keep reasoning out of the compressed channel: think freely, then emit the line.
   Evidence: the test's bytes per token and +7.5%/+51%/+116% token results; TOON "prompt tax"; Agora break-even; Petrov et al.; Tam et al.

5. **One grammar, local errors, never silent loss.** Generate the primer, examples and validator from one formal grammar with conformance tests. Give anything with punctuation (file names, URLs) one unambiguous literal form. Scope errors to the statement, keep DEFs and ids when a sibling statement fails, and answer unknown codes with an ERR that names the token. Keep codes for different actions far apart, so that a one-character slip does not become another valid instruction.
   Evidence: 19/84 validator failures with cascades in the test; grammar prompting; StructuredRAG list and composite fragility; FIPA not-understood; Primrose.

---

## References (all opened during this research unless marked)

Grounding and dialogue
- Clark, H. H., & Brennan, S. E. (1991). Grounding in communication. https://web.stanford.edu/%7Eclark/1990s/Clark,%20H.H.%20_%20Brennan,%20S.E.%20_Grounding%20in%20communication_%201991.pdf
- Clark, H. H., & Wilkes-Gibbs, D. (1986). Referring as a collaborative process. *Cognition*. https://web.stanford.edu/~clark/1980s/Clark.Wilkes-Gibbs.86.pdf
- Hawkins, Frank & Goodman. Characterizing the dynamics of learning in repeated reference games. https://ar5iv.labs.arxiv.org/html/1912.07199
- Shaikh, O., et al. (2024). Grounding Gaps in Language Model Generations. NAACL 2024, pp. 6279–6296. https://aclanthology.org/2024.naacl-long.348 ; https://arxiv.org/html/2311.09144v2
- Hua, Y., & Artzi, Y. (2024). Talk Less, Interact Better (ICCA). https://arxiv.org/abs/2408.01417

Aviation, medicine, telegraphy
- SKYbrary. Read-back or Hear-back. https://skybrary.aero/articles/read-back-or-hear-back
- Cardosi, K. M. (1993). An Analysis of En Route Controller-Pilot Voice Communications. DOT/FAA/RD-93/11. https://rosap.ntl.bts.gov/view/dot/8659/dot_8659_DS1.pdf
- Morrow, D., & Rodvold, M. (1993). The Influence of ATC Message Length and Timing on Pilot Communication. NASA CR-177621. https://ntrs.nasa.gov/api/citations/19940010271/downloads/19940010271.pdf
- Morrow, D., Lee, A., & Rodvold, M. (1990). Analysis of routine pilot-controller communication. https://ntrs.nasa.gov/citations/19910065238
- Wilson, D. (2016). Failure to Communicate. AeroSafety World. https://flightsafety.org/asw-article/failure-to-communicate/
- El-Shafy, I. A., et al. (2018). Closed-loop communication improves task completion in pediatric trauma resuscitation. J Surg Educ 75:58–64. https://emergensim.fr/user/media/Medium/347/press_file/347-el-shafy-j-surg-educ-2017.pdf ; https://pmc.ncbi.nlm.nih.gov/articles/PMC8665896/
- AHRQ PSNet. Say It Again. https://psnet.ahrq.gov/web-mm/say-it-again
- Primrose v. Western Union Tel. Co., 154 U.S. 1 (1894). https://supreme.justia.com/cases/federal/us/154/1

LLM output format and brevity
- Tam, Z. R., et al. (2024). Let Me Speak Freely? EMNLP 2024 Industry, pp. 1218–1236. https://aclanthology.org/2024.emnlp-industry.91 ; https://arxiv.org/html/2408.02442v3
- Renze, M., & Guven, E. (2024). The Benefits of a Concise Chain of Thought. https://arxiv.org/abs/2401.05618
- Xu, S., et al. (2025). Chain of Draft. https://arxiv.org/html/2502.18600v2
- Matveev, I. (2026). Token-Oriented Object Notation vs JSON. https://arxiv.org/html/2603.03306
- Shorten, C., et al. (2024). StructuredRAG. https://arxiv.org/abs/2408.11061
- Wang, B., et al. (2023). Grammar Prompting for DSL Generation. https://arxiv.org/abs/2305.19234
- Petrov, A., et al. (2023). Language Model Tokenizers Introduce Unfairness Between Languages. NeurIPS 2023. https://arxiv.org/abs/2305.15425

Multi-agent systems and agent languages
- Cemri, M., et al. (2025). Why Do Multi-Agent LLM Systems Fail? NeurIPS 2025. https://arxiv.org/html/2503.13657v3 ; https://neurips.cc/virtual/2025/poster/121528
- Laban, P., et al. LLMs Get Lost In Multi-Turn Conversation. ICLR 2026 (oral). https://arxiv.org/html/2505.06120v1 ; https://iclr.cc/virtual/2026/oral/10009147
- Yao, S., et al. (2024). τ-bench. https://arxiv.org/pdf/2406.12045
- Chen, W., et al. Optima. https://arxiv.org/abs/2410.08115
- Zhang, G., et al. (2025). Cut the Crap (AgentPrune). ICLR 2025. https://arxiv.org/pdf/2410.02506 ; https://proceedings.iclr.cc/paper_files/paper/2025/hash/bbc461518c59a2a8d64e70e2c38c4a0e-Abstract-Conference.html
- Pei, Z., et al. (2026). When LLMs Develop Languages (CLSR). https://arxiv.org/html/2606.29354v1
- Mou, X., et al. EcoLANG (via third-party review page). https://pith.science/paper/2505.06904
- Marro, S., et al. (2024). A Scalable Communication Protocol for Networks of LLMs (Agora). https://arxiv.org/html/2410.11905v1
- FIPA. Communicative Act Library Specification (PC00037F, 2000). https://www.dca.fee.unicamp.br/projects/sapiens/Resources/Agents/Platforms/FIPA/specs/fipa00037/PC00037F.html
- FIPA. Request Interaction Protocol Specification (SC00026H, 2002). https://www.eecis.udel.edu/~decker/courses/886f04/pubs/FIPA-ips.pdf

Statistics
- Miller, E. (2024). Adding Error Bars to Evals. https://arxiv.org/html/2411.00640v1

## What I could not do or verify
- **No pilot:** this environment cannot call LLM APIs, so there are no runs or transcripts.
- **No tokenizer:** o200k_base is not installed and I may not install packages. Token figures are taken from the brief, and I did not re-measure how U+0269 or IOTA-1 identifiers tokenize.
- Barenfanger et al. (2004) read-back numbers could not be opened, so none are reported. The Grammar Prompting NeurIPS venue was seen only in search results. The EcoLANG total-savings figure is a third-party recalculation.
- The web-search budget ran out before I could add sources on the Tenerife 1977 phraseology accident, the FRANK factual-error typology and Shannon's redundancy estimates, so none of these are used.
- Prompt-caching prices were not checked; the caching figure in Section 2 is an assumption.
- I did not read the IOTA-1 specification or the test data. Everything about the test comes from the research brief.
