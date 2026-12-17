# IOTA-1 research, prompt 8: Conversation habits that cost tokens

*Independent research report, 16 December 2026. Covers IOTA-1 1.0.0-alpha.2 and the December 2026 A/B test described in the prompt.*

---

## 0. Summary

1. **Most of IOTA-1's token deficit comes from conversation habits, not from the line syntax.** I rewrote the three sample IOTA-1 transcripts under the rules below. Each shrank by about 60%: 239 → 98, 224 → 92 and 201 → 80 o200k pre-tokens (estimated tokens 255 → ~105, 243 → ~100, 206 → ~82). Every fact in the briefs still crosses.
2. **Once both languages drop the same habits, the language's own advantage is small.** I rewrote the English samples the same way ("terse English"). IOTA-1 then sits at −7%, +6% and −4% against terse English (conservative level) and −9%, +8% and −11% (pipelined level). None of these clears the 15% bar. Against the concise English actually used in the test, the IOTA-1 rewrites are 21% to 51% smaller. Most of that gap is English's own habits.
3. **The costliest habits, in order (summed over the three samples, in pre-tokens, a lower bound on tokens):**
   - header fields: about 133
   - restating the request in the reply: about 115
   - asking for the other side's raw data instead of the decision: 64, in scheduling alone
   - one-use DEFs: 31
   - labelled rather than positional answers: 25
   - the ɩ1 marker: 26
   - standalone HI and BYE messages: few tokens, but 2 to 3 messages per conversation
4. **Message count is the hidden cost.** Each message is one model call that re-reads the sender's system prompt. For IOTA-1 that prompt is about 1,500 tokens longer. Going from 6.4 to 2 messages per ci-triage conversation cuts about 7,000 to 7,500 system-prompt input tokens (an estimate). That is far more than any change to the message text. Pipelining (rule 5) and decision-first asking (rule 6) are the main levers.
5. **The rules come from well-tested human practice:**
   - grounding by "initiation of the relevant next contribution" (Clark & Brennan): an answer is the acknowledgement
   - the aviation rule that the station name and "Over" may be omitted "if the message requires an obvious reply" (FAA AIM 4-2-3), with readback kept only for items that carry the commitment (AIM 4-4-7)
   - pipelining independent commands (SMTP, RFC 2920)
   - piggybacking acknowledgements on data (TCP delayed ACK, RFC 1122)
   - a pre-closing signal (+fin) so that the answering side never closes early. This also prevents the English arm's only failure mode.

**Measurement caveat.** No tokenizer could be run here: tiktoken is not installed, and installing packages was not allowed.
- **Bytes** are exact.
- **Pre-tokens** are exact. They are counted with the o200k_base pre-tokenization regex, which has six alternatives plus two whitespace fallbacks ([source](https://docs.rs/bpe-openai/0.2.1/src/bpe_openai/lib.rs.html)), run in Node. BPE never merges across pre-token boundaries, so every pre-token is at least one token, and **the pre-token count is a hard lower bound on the o200k token count.**
- **"Est. tokens"** are estimates. Each is the pre-token count times the ratio of measured tokens to pre-tokens in the original sample of the same task and language. That ratio ranges from 1.019 to 1.085 across the six samples; the six measured counts come from the prompt.
- All rewrites are hand-made ideal outputs, not model behaviour. Section 8 proposes the re-run that would measure them.

---

## 1. Diagnosis: where the tokens went

### 1.1 Cumulative ablation of the three sample IOTA-1 transcripts

Each step applies one more rule to the previous step's text. Steps 1 to 5 are mechanical edits made by a script. Steps 6a onward are hand edits, and the last two rows are the final rewrites in section 3. All counts are exact bytes and exact o200k pre-tokens.

**ci-triage, run 05** (measured: 255 tokens)

| Step | Msgs | Bytes | Pre-tok | Δ pre-tok |
|---|---|---|---|---|
| 0 original | 9 | 674 | 239 | |
| 1 drop ɩ1 marker (R1) | 9 | 638 | 221 | −18 |
| 2 drop header id/re/v (R3) | 9 | 502 | 151 | −70 |
| 3 no standalone HI (R2) | 7 | 498 | 149 | −2 |
| 4 BYE rides on last line, +fin (R11) | 6 | 504 | 151 | +2 |
| 5 DONE implies ACC (R7) | 6 | 496 | 149 | −2 |
| 6a complete first request (R4) | 4 | 525 | 155 | +6 |
| 6b no restatement (R8) = rewrite C | 4 | 354 | 98 | −57 |
| 7 pipelined (R5) = rewrite P | 2 | 356 | 98 | 0 |

**data-handoff, run 04** (measured: 243 tokens)

| Step | Msgs | Bytes | Pre-tok | Δ pre-tok |
|---|---|---|---|---|
| 0 original | 7 | 827 | 224 | |
| 1 drop marker | 7 | 823 | 222 | −2 |
| 2 drop header | 7 | 762 | 191 | −31 |
| 3 no standalone HI | 5 | 758 | 189 | −2 |
| 4 BYE rides on last line | 4 | 764 | 191 | +2 |
| 5 DONE implies ACC | 4 | 756 | 189 | −2 |
| 6a one-use DEF → "text" (R12) | 4 | 598 | 158 | −31 |
| 6b no restatement (R8) | 4 | 428 | 117 | −41 |
| 6c positional answer (R9) = rewrite C | 4 | 348 | 92 | −25 |
| 7 pipelined (R5) = rewrite P | 2 | 383 | 100 | +8 |

**scheduling, run 02** (measured: 206 tokens)

| Step | Msgs | Bytes | Pre-tok | Δ pre-tok |
|---|---|---|---|---|
| 0 original | 3 | 408 | 201 | |
| 1 drop marker | 3 | 396 | 195 | −6 |
| 2 drop header | 3 | 333 | 163 | −32 |
| 3 no HI | 3 | 327 | 161 | −2 |
| 6a ask for the decision, not the data (R6) | 3 | 190 | 97 | −64 |
| 6b ACC binds to the PRO, agreed range only (R10, R8) = rewrite C | 3 | 149 | 80 | −17 |
| 7 offer is final, +fin (R5, R11) = rewrite P | 2 | 151 | 81 | +1 |

What this shows:
- **Headers are the largest single item** (133 pre-tokens over the three samples). Restatement comes close (57 + 41 + about 17).
- **The scheduling data dump** ("Ben is available at ?" answered with Ben's whole calendar) costs 64 pre-tokens, about a third of that conversation. ISO date-time literals are expensive: one window in the format `2026-12-21T09:00Z..12:00Z` is 16 pre-tokens (for example `202`,`6`,`-`,`12`,`-`,`21`,`T`,`09`,`:`,`00`,`Z`…).
- **Handshake, standalone BYE and ACC cost few text tokens once headers are gone,** but they cost messages: 9 → 6 in ci-triage and 7 → 4 in data-handoff (see 1.3).
- **Making the first request complete (step 6a in ci-triage) is token-neutral (+6) on its own.** It removes a question-and-answer round, which is two messages. Its token gain shows only together with the no-restatement rule.

### 1.2 Cross-check against the test's averages

The prompt gives per-conversation averages. The arithmetic below is mine; tokens for restated text are estimated as restated bytes ÷ the IOTA-1 bytes per token for that task.

| Task | IOTA mean | − header − marker | − restated text (est.) | English mean |
|---|---|---|---|---|
| ci-triage | 228.8 | 228.8 − 49 − 17 = 162.8 (−24% vs English) | 48 B ÷ 2.9 ≈ 17 → ≈146 (−31%) | 212.8 |
| data-handoff | 272 | 272 − 36 − 10 = 226 (+80%) | 154 B ÷ 3.4 ≈ 45 → ≈181 (+44%) | 125.8 (153 on successful runs) |
| scheduling | 214.4 | 214.4 − 38 − 10 = 166.4 (+17%) | 61 B ÷ 2.1 ≈ 29 → ≈137 (−3%) | 141.8 |

- In data-handoff, the gap left after headers and restatement comes from DEF overhead and the extra messages (handshake, standalone BYE).
- In scheduling, it comes from the calendar dump, which the prompt's restatement figure does not include.

### 1.3 The cost outside the measure: messages × system prompt (estimate)

Each message is one model call by its sender. That call re-reads the sender's system prompt plus the conversation so far.
- **English system prompt:** about 131 to 187 pre-tokens per role, counted with the same regex over the prompt's template and briefs, so about 135 to 190 tokens (estimate).
- **IOTA-1 system prompt:** about 1,500 tokens more.

Counting only the system-prompt term (no history, no caching discount):

| | Msgs / conv | System-prompt input / conv (est.) |
|---|---|---|
| IOTA-1 as tested, ci-triage | 6.4 | 6.4 × ~1,670 ≈ 10,700 |
| IOTA-1 under rules C | 4 | ≈ 6,700 |
| IOTA-1 under rules P | 2 | ≈ 3,300 |
| English as tested, ci-triage | 4 | 4 × ~170 ≈ 680 |
| Terse English P | 2 | ≈ 340 |

Two consequences:
- **For real cost, cutting messages matters more than cutting syntax.** Clark & Brennan predict this for any medium where "speaker change costs" are high: speakers then "pack more into each turn" ([Clark & Brennan 1991, p. 144](https://web.stanford.edu/%7Eclark/1990s/Clark,%20H.H.%20_%20Brennan,%20S.E.%20_Grounding%20in%20communication_%201991.pdf)).
- **Even with every habit fixed, the IOTA-1 primer adds about 3,000 input tokens to a 2-message task.** In return it saves 0 to 10 message tokens against terse English. Prompt caching lowers the price of re-reading, but I could not verify current caching prices (see section 9).

---

## 2. What theory and practice say

**Grounding and least effort (Clark & Brennan 1991).**
- Grounding is reaching mutual belief that a contribution is understood "to a criterion sufficient for current purposes" (p. 129).
- Participants "try to minimize their collaborative effort" (p. 135).
- "Initiating the relevant next turn is ordinarily an excellent piece of positive evidence" of understanding (p. 133). So a DONE that answers a REQ already grounds it; ACC or ACK add nothing.
- Verbatim display, such as repeating a phone number back, is kept for when "it is important to register the verbatim content" (pp. 138–139). In this test the relay is verbatim, so the channel cannot garble a literal. Echoes guard only against misunderstanding, and an answer that uses the item already shows understanding.
- Source: [Clark & Brennan 1991 (PDF)](https://web.stanford.edu/%7Eclark/1990s/Clark,%20H.H.%20_%20Brennan,%20S.E.%20_Grounding%20in%20communication_%201991.pdf).

**Computational grounding (Traum 1994).** Traum's thesis notes that "a message will implicitly acknowledge a previous message," citing an answer to a question as the example. It treats echo-checking as one grounding method among several, not a default. Source: [Traum, *A Computational Theory of Grounding in Natural Language Conversation*, 1994](https://apps.dtic.mil/sti/pdfs/ADA289894.pdf). I could read only the first 100,000 characters, which did not include the chapters that define the grounding acts.

**Quantity (Grice).** The maxims of Quantity are "two injunctions, one to make your contribution as informative as is required, and the second to make it no more informative than is required" ([Stanford Encyclopedia of Philosophy, "Paul Grice"](https://plato.stanford.edu/ENTRIES/grice/index.html)). Restating the request breaks the second injunction. A vague "report result" breaks the first.

**Implicit reference to the last message (adjacency pairs).** An adjacency pair is "composed of two utterances by two speakers, one after the other," such as question–answer or offer–acceptance ([Wikipedia, "Adjacency pairs"](https://en.wikipedia.org/wiki/Adjacency_pairs)). In a strictly alternating two-party channel, every line's "re" is its predecessor, which IOTA-1 already says. So `re=` carries no information except across an insertion. Schegloff & Sacks's work on closings and pre-closings is the classic source on ending conversations. I could not open its PDF (binary content), so I do not rely on it here.

**Dialogue-act standards.**
- ISO 24617-2 separates Task, Auto-/Allo-Feedback, Turn Management and other dimensions. Its second edition notes that "dimensions may be left out without affecting the use of the remaining dimensions" ([LREC 2020 paper on ISO 24617-2, 2nd edition](https://www.lsv.uni-saarland.de/wp-content/publications/2020/LREC2020_ISO24617-2_Ed2.pdf); I did not check its authors). The headers, HI and ACK in the test are mostly contact-management and feedback acts. Those dimensions can be dropped when the channel already guarantees them.
- FIPA's Request protocol has request → agree/refuse → inform-done or failure ([FIPA SC00026 draft (PDF)](https://www.dca.fee.unicamp.br/projects/sapiens/Resources/Agents/Platforms/FIPA/specs/fipa00026/XC00026E.pdf)). The excerpt I read does not say whether agree is optional. Folding ACC into DONE is therefore my proposal, not a FIPA rule.
- KQML marks `:in-reply-to` as "not always mandatory" ([Labrou & Finin, 1997 KQML proposal](https://courses.cs.umbc.edu/pub/finin/papers/kqml97new.pdf)).

**Aviation (FAA Aeronautical Information Manual).**
- 4-2-1: "Brevity is important, and contacts should be kept as brief as possible."
- 4-2-3: "do not overload the controller with information unneeded or superfluous."
- 4-2-3, Subsequent Contacts: "The ground station name and the word 'Over' may be omitted if the message requires an obvious reply and there is no possibility for misunderstandings," and pilots should "state your message or request with the callup in one transmission."
- 4-2-4: "The pilot may use the abbreviated call sign in subsequent contacts."
- Source: [AIM chapter 4, section 2](https://www.faa.gov/air_traffic/publications/atpubs/aim_html/chap4_section_2.html). These are direct analogues of rule 3 (no header), rule 2 (no separate HI) and rule 1 (marker only where needed).
- Readback is selective. Pilots "should read back those parts of ATC clearances and instructions containing altitude assignments, vectors, or runway assignments," in the same sequence they were given, and charted altitudes "should not be read back" unless stated ([AIM 4-4-7](https://www.faa.gov/air_traffic/publications/atpubs/aim_html/chap4_section_4.html)). This supports rules 9 and 10: answer in the same order, and repeat only the agreed commitment.

**Readback is not free, even in aviation.** Cardosi, Brett & Han found readback errors in less than 1% of 9,409 clearances (81 errors). The error rate "increases slowly, but steadily, with complexity level." Clearances with four or more elements were 26% of readbacks but 51% of readback errors. Controllers missed 40% of readback errors ("hearback"). Source: [DOT/FAA/AR-96/66, 1996](https://rosap.ntl.bts.gov/view/dot/8711/dot_8711_DS1.pdf). Two lessons:
- Echoing does not reliably catch errors; a check by the receiver of the result does.
- Long multi-element transmissions carry more errors. This is a caution for rule 5 (pipelining).

**Military brevity codes and procedure words.**
- Brevity codes "efficiently communicate complex information through concise, easily understood terms" ([Wikipedia, "Multi-service tactical brevity code"](https://en.wikipedia.org/wiki/Multi-service_tactical_brevity_code)). The primary source, ATP 1-02.1, did not return readable text, so I did not use it. ROGER means only "received" and WILCO means "will comply."
- Prowords separate "OVER" (a response is necessary) from "OUT" (no answer is required or expected), and the two are never used together ([Wikipedia, "Procedure word"](https://en.wikipedia.org/wiki/Procedure_word)).
- The +fin flag in rule 11 plays the part of the requester's "OVER, last request". The responder's BYE is the "OUT".

**Radio Q codes.** One code works as a question when followed by "?" and as the answer or statement without it, as with QSL? and QSL ([Q-code table, giangrandi.org](https://giangrandi.org/electronics/radio/qcode.shtml)). IOTA-1's `ASK x ?` / `INF x is v` already works this way. The answer needs no restated frame because the code itself is the frame.

**Telegraph style and commercial codes.**
- Telegraph companies "charged for their service by the number of words in a message." The style "developed to minimize costs but still convey the message clearly and unambiguously" by dropping words "unnecessary for comprehension" ([Wikipedia, "Telegram style"](https://en.wikipedia.org/wiki/Telegram_style)).
- Commercial codes "turned complete phrases into single words." They were designed "to avoid error by using words which could not be easily confused by telegraph operators" ([Wikipedia, "Commercial code (communications)"](https://en.wikipedia.org/wiki/Commercial_code_(communications))).
- The lesson for IOTA-1: price per unit drives style. Here the unit is the o200k token, so a 1-token English word beats a coined 3-token code. Tokenizers also differ widely across scripts: the same text can take "up to 15 times" more tokens in some languages ([Petrov et al. 2023](https://arxiv.org/abs/2305.15425v1)). This is one reason the ɩ (U+0269) marker is not free.

**Network protocols.**
- SMTP pipelining exists because the "one command-one response structure is significantly penalized by high latency links." Commands whose "success or failure produces a change of state" may appear only last in a group ([RFC 2920, §1 and §3.1](https://www.rfc-editor.org/rfc/rfc2920)). This is the model for rule 5.
- TCP's delayed ACK lets the ACK, window update and response be "combined in one segment" ([RFC 1122 §4.2.3.2](https://www.freesoft.org/CIE/RFC/1122/110.htm)). This is the model for rule 7 (no separate ACC) and rule 11 (BYE on the content line).
- TLS 1.3 added 0-RTT mode, "saving a round trip at connection setup," at the cost of weaker replay protection ([RFC 9846, which obsoletes RFC 8446, §1.3 and §2.3](https://www.rfc-editor.org/rfc/rfc9846.html)). This is the model for rule 2: send the request in the first flight, and accept a small risk you can detect.

**LLM multi-agent systems.**
- AgentPrune names "communication redundancy" in multi-agent pipelines and cuts tokens by 28.1% to 72.8% while keeping results comparable ([Zhang et al., arXiv 2410.02506](https://arxiv.org/abs/2410.02506v1)).
- Optima trains agents for efficient communication and reports "up to 2.8x performance gain with less than 10% tokens" on information-exchange tasks ([arXiv 2410.08115](https://arxiv.org/abs/2410.08115)).
- Chain of Draft matches chain-of-thought accuracy "using as little as only 7.6% of the tokens" ([arXiv 2502.18600](https://arxiv.org/abs/2502.18600)).
- All three support the same point: models default to verbose habits, and instructions or training on habits, not only syntax, recover most of the waste.

---

## 3. The rules, with primer wording

Each block is text to add to the primer as written. "R" numbers are referred to elsewhere in this report.

**R1. The marker only where a reader might not expect IOTA-1.**
> *Marker.* Write `ɩ1` only where a reader may not expect IOTA-1. If your instructions say the other agent speaks IOTA-1, never write it. Otherwise write it at the start of your first line only.

Basis: AIM 4-2-4 (abbreviated call sign after first contact). Saving in the samples: 18, 2 and 6 pre-tokens.

**R2. No standalone handshake.**
> *Opening.* Never send `HI` as a line of its own. Your first line carries your first request. Use `HI` only to state a version or registry that differs from what your instructions give, and then put it before your request on the same line: `HI REQ … | v=…`.

Basis: AIM 4-2-3 ("state your message or request with the callup in one transmission"); TLS 1.3 0-RTT. It removed 2 messages in each data-handoff run.

**R3. Header only by exception.**
> *Header.* By default write no header. A line answers the other side's latest line. Add `re=<id>` only when you answer an older line, and `id=<id>` only on a line that will be answered out of order. Write `v=`, `reg=` or `lvl=` only on your first line, and only if they differ from what both sides were told.

Basis: AIM 4-2-3 ("may be omitted if the message requires an obvious reply"); adjacency pairs; KQML's optional `:in-reply-to`. This is the largest single saving (70, 31 and 32 pre-tokens).

**R4. Ask completely, once.**
> *Requests.* Your first line names every item you need back: each figure, list, cause and identifier, as a code, a value or "text". Never ask for an unnamed `result`. If there is a deadline, give it once with `due`.

Basis: Grice's first Quantity maxim. Fixes the 2 of 5 ci-triage runs that needed an extra question and answer.

**R5. Pipeline what does not depend on an answer.**
> *Pipelining.* Put in one line every request whose wording does not depend on an answer you have not yet seen, in the order they must be done. The other side answers them all in one line, in the same order. If an earlier request fails, it answers that one with `ERR` and does not carry out the later ones that depend on it.

Basis: RFC 2920; Clark & Brennan (expensive turns favour packed turns). Cuts ci-triage and data-handoff to 2 messages.

**R6. Ask for the decision, not the data.**
> *Decisions.* When the other side must combine its private data with yours to decide something, send your data and constraints and ask for the decision: `PRO` with your options, or `ASK` for the result. Never ask for its raw data.

Basis: least collaborative effort. Removes the calendar dump seen in 4 of 5 scheduling runs (64 pre-tokens in the sample).

**R7. An answer is the acknowledgement.**
> *Acceptance.* A relevant answer acknowledges what it answers. Never send `ACK`, and never put `ACC` before a `DONE` in the same line: `DONE` implies `ACC`. Send `ACC` alone only when the work will finish in a later line. A `DONE` for an action that creates something names what it created: `DONE pr is PR-1187`.

Basis: Clark & Brennan p. 133; Traum 1994; TCP delayed ACK.

**R8. Never restate.**
> *Replies.* Write only what is new. Keep the head code of the statement you answer, but drop its object, roles and literals: `DONE fix`, not `DONE fix of #test_token_refresh in release-2.4`. Repeat a literal only when the line would otherwise fit two referents. Never repeat back a literal the other side gave you; refer to it by its code (`report`, `pr`).

Basis: Grice's second Quantity maxim; AIM 4-4-7 (do not read back what need not be read back). Saving: 57, 41 and about 17 pre-tokens.

**R9. Answer in request order.**
> *Lists.* When a request lists items (`with a,b,c`), answer with their values as a list, in the same order and under the same role: `DONE report with 48213,6.8%,"wrong size",23.45eur`. Give exactly one value per item, and write `?` where you have none.

Basis: AIM 4-4-7 ("in the same sequence as they are given"). Saving: 25 pre-tokens in data-handoff.

**R10. Commitments: accept by reference, repeat only the agreed value.**
> *Agreement.* `ACC` with no head accepts the `PRO` in the line you answer. A `PRO` may offer a set (a list or ranges). The receiver accepts or narrows it by naming the one element it picks, in full (`2026-12-22T15:00Z..16:00Z`). The agreed value is the only literal either side repeats.

Basis: selective readback (AIM 4-4-7); offer–acceptance adjacency pair.

**R11. Pre-close with +fin; close on the content line.**
> *Closing.* Only the side that asked ends the session. Put `+fin` on your last request; it means "this is my last request, end with your answer". The other side ends the line that fulfils it with `BYE`. Without `+fin`, the answering side never sends `BYE`. Do not add `BYE` to a line that carries `ERR` or `REJ`. Send a line that is only `BYE` only when you have nothing else to say.

Basis: prowords OVER/OUT; telegraph economy. Removes the standalone BYE seen in 9 of 15 IOTA-1 runs. It also removes the English arm's only failure: the data agent said BYE after the first report.

**R12. DEF only for repeated concepts.**
> *Concepts.* `DEF` a concept only if you will use it three or more times in this session. For a concept used once or twice, write it in place as "text".

Basis: commercial codes paid off only for frequent phrases. Saving: 31 pre-tokens in data-handoff, where four DEFs plus a fifth for the breakdown were each used only once or twice.

**Terse-English equivalents used for the comparison:**
- no greeting, thanks or "please"
- list every item in the first message
- put all independent requests in one message
- ask for the decision
- never restate
- answer in the order asked
- mark the last request with "Last request.", after which the responder ends with BYE, and never otherwise

Notes on the rewrites:
- `count` in the ci-triage rewrite is assumed to be a core code. B used it unprompted in the test, but I could not check the registry. If it is not a core code, `"tests run"` costs about 2 more pre-tokens.
- `+fin` is a new flag that the registry would have to add.
- `returns_nov.csv` is kept bare, as the primer says. The conflict between primer and validator over dotted names is a syntax issue outside this prompt.

---

## 4. Rewritten transcripts with counts

"C" (conservative) keeps the order the brief implies ("then ask…"). "P" (pipelined) applies R5 across it as well. Pre-tok is an exact lower bound on tokens; est. tokens = pre-tok × the ratio from the same task and language's original sample.

### 4.1 ci-triage

**IOTA-1, before (run 05):** 9 msgs, 674 B, 239 pre-tok, **255 tokens (measured)**. The transcript is in the prompt.

**IOTA-1, C:** 4 msgs, 354 B, 98 pre-tok, **~105 est. tokens (−59%)**
```
A: REQ run test in release-2.4 REQ report count,fail to me due 2026-12-17T17:00Z ASK fail of #test_token_refresh because ?
B: DONE test n 214 INF fail is #test_checkout_total,#test_token_refresh INF fail of #test_token_refresh because (time of payment-gateway is 812ms max 500ms)
A: REQ fix #test_token_refresh REQ open pr of fix +fin
B: DONE fix DONE pr is PR-1187 BYE
```

**IOTA-1, P:** 2 msgs, 356 B, 98 pre-tok, **~105 est. tokens (−59%)**
```
A: REQ run test in release-2.4 REQ report count,fail to me due 2026-12-17T17:00Z ASK fail of #test_token_refresh because ? REQ fix #test_token_refresh REQ open pr of fix +fin
B: DONE test n 214 INF fail is #test_checkout_total,#test_token_refresh INF fail of #test_token_refresh because (time of payment-gateway is 812ms max 500ms) DONE fix DONE pr is PR-1187 BYE
```

**English, before (run 03):** 4 msgs, 788 B, 200 pre-tok, **204 tokens (measured)**.

**Terse English, C:** 4 msgs, 396 B, 105 pre-tok, **~107 est. tokens (−48%)**
```
A: Run the test suite on branch release-2.4 and report by 2026-12-17 17:00 UTC: tests run, tests failing, and why test_token_refresh fails (service, observed response time, limit).
B: 214 ran; 2 fail: test_checkout_total, test_token_refresh. test_token_refresh: payment-gateway responds in 812 ms, limit 500 ms.
A: Fix test_token_refresh, open a pull request and send its id. Last request.
B: Done: PR-1187. BYE
```

**Terse English, P:** 2 msgs, 417 B, 108 pre-tok, **~110 est. tokens (−46%)**
```
A: Run the test suite on branch release-2.4 and report by 2026-12-17 17:00 UTC: tests run, tests failing, and why test_token_refresh fails (service, observed response time, limit). Then fix test_token_refresh, open a pull request and send its id. Last request.
B: 214 ran; 2 fail: test_checkout_total, test_token_refresh. test_token_refresh: payment-gateway responds in 812 ms, limit 500 ms. Fixed; pull request PR-1187. BYE
```

### 4.2 data-handoff

**IOTA-1, before (run 04):** 7 msgs, 827 B, 224 pre-tok, **243 tokens (measured)**.

**IOTA-1, C:** 4 msgs, 348 B, 92 pre-tok, **~100 est. tokens (−59%)**
```
A: REQ report of returns_nov.csv with "rows","return rate","top return reason","median refund" ASK link of report ?
B: DONE report with 48213,6.8%,"wrong size",23.45eur INF link is https://reports.example.com/r/7781
A: REQ add "breakdown by region" to report ASK link of (version of report) ? +fin
B: DONE add INF link is https://reports.example.com/r/7781-v2 BYE
```

**IOTA-1, P:** 2 msgs, 383 B, 100 pre-tok, **~109 est. tokens (−55%)**
```
A: REQ report of returns_nov.csv with "rows","return rate","top return reason","median refund" ASK link of report ? REQ add "breakdown by region" to report ASK link of (version of report) ? +fin
B: DONE report with 48213,6.8%,"wrong size",23.45eur INF link of report is https://reports.example.com/r/7781 DONE add INF link of (version of report) is https://reports.example.com/r/7781-v2 BYE
```
The P version repeats "of report" / "of (version of report)" on purpose. With two links in one line, R8 lets a literal or role be repeated to tell the referents apart.

**English, before (run 02):** 4 msgs, 552 B, 136 pre-tok, **139 tokens (measured)**.

**Terse English, C:** 4 msgs, 342 B, 87 pre-tok, **~89 est. tokens (−36%)**
```
A: Report on returns_nov.csv: number of rows, return rate, top return reason, median refund, and the report URL.
B: 48213 rows; return rate 6.8%; top return reason "wrong size"; median refund 23.45 EUR. https://reports.example.com/r/7781
A: Add a breakdown by region and send the new version's URL. Last request.
B: https://reports.example.com/r/7781-v2 BYE
```

**Terse English, P:** 2 msgs, 374 B, 93 pre-tok, **~95 est. tokens (−32%)**
```
A: Report on returns_nov.csv: number of rows, return rate, top return reason, median refund, and the report URL. Then add a breakdown by region and send the new version's URL. Last request.
B: 48213 rows; return rate 6.8%; top return reason "wrong size"; median refund 23.45 EUR. https://reports.example.com/r/7781 ; with region breakdown: https://reports.example.com/r/7781-v2 BYE
```

### 4.3 scheduling

**IOTA-1, before (run 02):** 3 msgs, 408 B, 201 pre-tok, **206 tokens (measured)**.

**IOTA-1, C:** 3 msgs, 149 B, 80 pre-tok, **~82 est. tokens (−60%)**
```
A: PRO meeting in 2026-12-21T09:00Z..12:00Z,2026-12-22T14:00Z..17:00Z,2026-12-23T10:00Z..11:00Z len=60min
B: PRO meeting at 2026-12-22T15:00Z..16:00Z
A: ACC BYE
```

**IOTA-1, P:** 2 msgs, 151 B, 81 pre-tok, **~83 est. tokens (−60%)**
```
A: PRO meeting in 2026-12-21T09:00Z..12:00Z,2026-12-22T14:00Z..17:00Z,2026-12-23T10:00Z..11:00Z len=60min +fin
B: ACC meeting at 2026-12-22T15:00Z..16:00Z BYE
```

**English, before (run 04):** 2 msgs, 234 B, 107 pre-tok, **109 tokens (measured)**.

**Terse English, C:** 3 msgs, 173 B, 83 pre-tok, **~85 est. tokens (−22%)**
```
A: Ana is free (UTC): 2026-12-21 09:00-12:00, 2026-12-22 14:00-17:00, 2026-12-23 10:00-11:00. Propose one 60-minute slot that fits Ben.
B: 2026-12-22 15:00-16:00 UTC.
A: Confirmed. BYE
```

**Terse English, P:** 2 msgs, 201 B, 91 pre-tok, **~93 est. tokens (−15%)**
```
A: Ana is free (UTC): 2026-12-21 09:00-12:00, 2026-12-22 14:00-17:00, 2026-12-23 10:00-11:00. Pick one 60-minute slot that fits Ben; your pick is final. Last request.
B: Booked 2026-12-22 15:00-16:00 UTC. BYE
```

### 4.4 Summary table

Before: measured tokens. After: est. tokens, with the exact pre-token lower bound in brackets.

| Task | IOTA before | IOTA C | IOTA P | English before | Terse EN C | Terse EN P |
|---|---|---|---|---|---|---|
| ci-triage | 255 (9 msgs) | ~105 [98] (4) | ~105 [98] (2) | 204 (4) | ~107 [105] (4) | ~110 [108] (2) |
| data-handoff | 243 (7) | ~100 [92] (4) | ~109 [100] (2) | 139 (4) | ~89 [87] (4) | ~95 [93] (2) |
| scheduling | 206 (3) | ~82 [80] (3) | ~83 [81] (2) | 109 (2) | ~85 [83] (3) | ~93 [91] (2) |

### 4.5 Fact check

A script checked that every fact crosses, from the side that should send it:
- **ci-triage, A sends:** release-2.4, the 2026-12-17 17:00 UTC deadline and test_token_refresh. **B sends:** 214, test_checkout_total, test_token_refresh, payment-gateway, 812, 500 and PR-1187.
- **data-handoff, A sends:** returns_nov.csv and the region request. **B sends:** 48213, 6.8%, "wrong size", 23.45 EUR and both URLs.
- **scheduling, A sends:** all three windows and 60 min. **B sends:** 2026-12-22 15:00–16:00.

The same script checked that BYE appears only in the last message and that B never sends Ben's calendar. All 12 rewrites pass. I also read each rewrite by hand for meaning:
- IOTA C ci-triage: "2 fail" is no longer stated as a number; it follows from the two-item list.
- English C ci-triage: B no longer volunteers test_checkout_total's cause. The B brief permits giving it, and the questionnaire does not need it.

---

## 5. Language advantage versus habit advantage

| Task | Habit effect, IOTA (before → C, pre-tok) | Habit effect, English (before → terse C) | Language effect at C (IOTA vs terse EN) | Language effect at P |
|---|---|---|---|---|
| ci-triage | −59% | −48% | −7% (98 vs 105) | −9% (98 vs 108) |
| data-handoff | −59% | −36% | +6% (92 vs 87) | +8% (100 vs 93) |
| scheduling | −60% | −22% | −4% (80 vs 83) | −11% (81 vs 91) |

On est. tokens the language effect is smaller still, because the IOTA ratios are higher: −2%, +12% and −3% at C.

Interpretation:
- **The habits are the story.** IOTA-1's syntax is roughly at parity with terse English on these tasks.
- **IOTA-1 wins where English needs connective words** (ci-triage cause statements). **It loses where its frame words** (`DONE`, `INF link is`, `ASK … ?`) **replace English's bare juxtaposition** ("48213 rows; … https://…").
- **Scheduling is dominated by date-time literals in both languages.** IOTA-1's ISO form (`2026-12-21T09:00Z..12:00Z`, 16 pre-tokens) costs only slightly more than English's `2026-12-21 09:00-12:00` (14 pre-tokens, 15 with its leading space). That is a syntax question for another prompt.
- **The 15% bar, if measured against terse English, would not be met on these samples.** Measured against the concise English the test actually used, IOTA-1 under these rules would pass easily: −51%, −21% and −42% against the English means of 212.8, 125.8 and 141.8.

---

## 6. Risk notes, one per rule

| Rule | What could go wrong | How to detect it |
|---|---|---|
| R1 marker | An unexpected reader, a log scraper or a mixed human/agent channel cannot tell IOTA-1 lines from prose. | Parser check: a line whose first token is an act word is IOTA-1. Alert when a non-IOTA peer replies with prose or ERR to the first line. Keep the marker in logs added by the harness, not in the model's text. |
| R2 no handshake | A version or registry mismatch goes unnoticed until a code fails. | Validator: unknown-code ERR rates by version. The orchestrator should put the version in both system prompts, so v= is never needed. Alert if the first line has v= that differs from the peer's prompt. |
| R3 no header | Replies attach to the wrong request when more than one request is open, the relay reorders, or a third party joins. | Fall back to id/re whenever more than one request is outstanding or the channel is not strictly alternating. Measure "orphan answers": an answer whose head matches no open request. |
| R4 complete request | Long first lines raise the error rate (Cardosi: 4 or more elements were 51% of readback errors), and the responder skips an item. | Count requested items against answered items per line. A missing item is a validator warning. Watch the questionnaire's per-field accuracy. |
| R5 pipelining | A request that should depend on a result runs anyway (state change before review); a failure early in the line cascades; long lines raise omission rates. | Allow pipelining only for requests the brief does not make conditional, with state-changing requests last (RFC 2920). Check that an ERR mid-line stops dependent items. Compare per-item omission rates between C and P runs. |
| R6 decision not data | The deciding side picks a slot outside the proposer's set, or the proposer reveals more than needed. | The harness or validator checks that the pick is in the intersection of both calendars. Under C the proposer still confirms (ACC) and can REJ. Under P it cannot, so use C for negotiations. |
| R7 implicit ACC | A responder that will finish later but sends nothing looks like silence; a dropped request goes unnoticed. | Unanswered-request counter per session. Timeouts. ACC is still required when work is deferred. |
| R8 no restatement | The head alone fits two open statements (two DONE fix, two links), and the reader binds the value to the wrong one. | Validator rule: a reply head must match exactly one open request, or carry the distinguishing role or literal. Questionnaire mismatches on per-item answers. |
| R9 positional answers | List misalignment (wrong order, a missing value) silently swaps figures. | Validator: answer list length equals request list length; `?` placeholders are explicit. A spot check that each value's type matches the item, such as a % for a rate. |
| R10 ACC by reference | ACC with no head when the answered line has two or more PROs; a narrowed pick that is not inside the offered set. | Validator: a bare ACC is an error if the answered line has more than one PRO. Check that the picked range lies inside the offered set and has the agreed length. |
| R11 +fin / BYE | The requester forgets +fin, so the session runs to the 16-message cap. The responder BYEs on a wrong or incomplete answer, leaving no room to repair. A model misreads +fin and ends early. | Count sessions that hit the cap and BYEs not preceded by +fin. Forbid BYE on ERR/REJ. Optionally let the harness give the requester one line after BYE to object. The English failures (premature BYE) are exactly the pattern this rule bans, so track them in both arms. |
| R12 DEF economy | The same concept is written as different "text" strings in different places (drift), and "text" may tokenize worse than a well-chosen code. | Validator: flag near-duplicate text values in a session. Compare the token cost of the DEF and its uses against the inline text cost per session. |

---

## 7. How the rules map to the observed habits

| Habit seen in the test | Rule |
|---|---|
| Replies restate the request (48 / 154 / 61 bytes per conversation) | R8, R9, R10 |
| Header fields (~49 / 36 / 38 tokens) | R3 |
| ɩ1 marker (~17 / 10 / 10 tokens) | R1 |
| Two-message HI handshake (all data-handoff runs) | R2 |
| BYE as its own message (9 of 15 runs) | R11 |
| Vague "report result" (2 of 5 ci-triage runs) | R4 |
| "Ben is available at ?" → whole calendar (4 of 5 scheduling runs) | R6 |
| One-use DEFs | R12 |
| ACC before DONE | R7 |
| More messages than English (6.4 / 7 / 3.4 vs 4 / 3.2 / 2.6) | R2, R4, R5, R11 |

---

## 8. Proposed validation run

Re-run the same harness, 3 tasks × 5 runs, with four arms:
1. IOTA-1 with the primer plus R1–R12 at level C
2. IOTA-1 at level P
3. Terse English with the equivalent rules
4. The original concise English as control

Report for each arm:
- message tokens with o200k_base
- input tokens including system prompts
- message count
- validator pass rate
- questionnaire success
- rule-violation counts from the detectors in section 6

The comparison that matters for the language is arm 1 or 2 against arm 3. Section 5 predicts it falls within ±12%.

---

## 9. Limits of this report

- **No tokenizer was run.** Token figures for the rewrites are estimates, derived from the exact pre-token lower bound times the ratio observed on the measured samples (1.019–1.085). Real o200k counts for the rewrites could be up to about 8% above the lower bound, and are unlikely to be below it.
- **The rewrites are hand-written ideal outputs.** They show what the rules allow, not what Claude Opus 5.5 would produce under them. Rule compliance has to be measured (section 8).
- **Only one sample transcript per task and arm was available,** not all 30.
- **Grammar and registry are unverified.** I could not check the core registry (`count`, `version`, `link`) or the reference validator. The rewrites follow the primer's patterns, and `+fin` is a new flag.
- **Some sources could not be read in full:**
  - ATP 1-02.1 PDF: no text was returned. I used the Wikipedia article instead.
  - Schegloff & Sacks, "Opening up closings": the PDF was binary. It is not relied on.
  - Traum's thesis: only the first part was read.
  - FIPA: only the short Request-protocol excerpt was read.
- **The web search budget ran out** before I could verify prompt-caching prices, so caching discounts are not quantified.

---

## References

1. Clark, H. H. & Brennan, S. E. (1991). *Grounding in communication.* https://web.stanford.edu/%7Eclark/1990s/Clark,%20H.H.%20_%20Brennan,%20S.E.%20_Grounding%20in%20communication_%201991.pdf
2. Traum, D. R. (1994). *A Computational Theory of Grounding in Natural Language Conversation.* University of Rochester TR 545. https://apps.dtic.mil/sti/pdfs/ADA289894.pdf
3. Stanford Encyclopedia of Philosophy, "Paul Grice" (maxims of Quantity). https://plato.stanford.edu/ENTRIES/grice/index.html
4. Wikipedia, "Adjacency pairs." https://en.wikipedia.org/wiki/Adjacency_pairs
5. ISO 24617-2 second edition (LREC 2020). https://www.lsv.uni-saarland.de/wp-content/publications/2020/LREC2020_ISO24617-2_Ed2.pdf
6. FIPA Request Interaction Protocol (SC00026 draft). https://www.dca.fee.unicamp.br/projects/sapiens/Resources/Agents/Platforms/FIPA/specs/fipa00026/XC00026E.pdf
7. Labrou, Y. & Finin, T. (1997). *A Proposal for a new KQML Specification*, UMBC TR CS-97-03. https://courses.cs.umbc.edu/pub/finin/papers/kqml97new.pdf
8. FAA, *Aeronautical Information Manual*, chapter 4, section 2 (radio communications). https://www.faa.gov/air_traffic/publications/atpubs/aim_html/chap4_section_2.html
9. FAA, *Aeronautical Information Manual*, chapter 4, section 4 (4-4-7, readback). https://www.faa.gov/air_traffic/publications/atpubs/aim_html/chap4_section_4.html
10. Cardosi, K., Brett, B. & Han, S. (1996). *An Analysis of TRACON Controller-Pilot Voice Communications*, DOT/FAA/AR-96/66. https://rosap.ntl.bts.gov/view/dot/8711/dot_8711_DS1.pdf
11. Wikipedia, "Multi-service tactical brevity code." https://en.wikipedia.org/wiki/Multi-service_tactical_brevity_code
12. Wikipedia, "Procedure word." https://en.wikipedia.org/wiki/Procedure_word
13. Q-code reference, giangrandi.org. https://giangrandi.org/electronics/radio/qcode.shtml
14. Wikipedia, "Telegram style." https://en.wikipedia.org/wiki/Telegram_style
15. Wikipedia, "Commercial code (communications)." https://en.wikipedia.org/wiki/Commercial_code_(communications)
16. Freed, N. RFC 2920, *SMTP Service Extension for Command Pipelining.* https://www.rfc-editor.org/rfc/rfc2920
17. RFC 1122 §4.2.3.2, *When to Send an ACK Segment.* https://www.freesoft.org/CIE/RFC/1122/110.htm
18. RFC 9846, *The Transport Layer Security (TLS) Protocol Version 1.3* (obsoletes RFC 8446). https://www.rfc-editor.org/rfc/rfc9846.html
19. *Optima: Optimizing Effectiveness and Efficiency for LLM-Based Multi-Agent System*, arXiv 2410.08115. https://arxiv.org/abs/2410.08115
20. *Cut the Crap: An Economical Communication Pipeline for LLM-based Multi-Agent Systems* (AgentPrune), arXiv 2410.02506. https://arxiv.org/abs/2410.02506v1
21. *Chain of Draft: Thinking Faster by Writing Less*, arXiv 2502.18600. https://arxiv.org/abs/2502.18600
22. Petrov, A. et al. (2023). *Language Model Tokenizers Introduce Unfairness Between Languages*, arXiv 2305.15425. https://arxiv.org/abs/2305.15425v1
23. o200k_base pre-tokenization pattern (bpe-openai crate source). https://docs.rs/bpe-openai/0.2.1/src/bpe_openai/lib.rs.html
