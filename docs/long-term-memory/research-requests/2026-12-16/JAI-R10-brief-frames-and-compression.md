# Research brief R10: Frames, macros and compression for recurring agent messages

You are an independent research agent. Carry out the task below and return one report file. You do not need access to anything else: the background section tells you everything about the project.

## Background: all you need to know about the project

JustAnIota.com publishes IOTA-1 (written ɩ≃1), an alpha draft of a compact, exact message format for AI agents that hand work to each other and to programs. It is at version 1.0.0-alpha.2 and may change in any way before 1.0.0.

- One message is one line. Examples:
  - `ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z`
  - `DONE test in release-2.4 n 214 INF fail is #test_checkout_total,#test_token_refresh`
  - `INF fail of #test_token_refresh because (time of payment-gateway is 812ms max 500ms)`
- A line is a sequence of statements. Each statement starts with one of 13 act words (HI ASK REQ INF PRO ACC REJ ACK DONE ERR CAN DEF BYE), then a head, an optional object, role-value pairs that use 25 reserved role words (of is by to from in at with via as for about if because before after due eta n max min per prog pri conf), key=value pairs and +flags. An optional header follows ` | ` (id= re= v= reg= and others). The marker `ɩ1` (U+0269 then the digit 1) starts a line and may be left out after a session is opened with HI.
- Values are lowercase codes from a registry of 263 concepts (run, test, fail, report, meeting, ...), identifiers (`release-2.4`, `PR-1187`, with `#` in front when the word could be read as a code, as in `#test_token_refresh`), quoted text, numbers, quantities (`812ms`, `6.8%`, `23.45eur`), ISO dates and times, and ranges (`a..b`).
- Every line has a lossless JSON form and parses deterministically without a model. Agents learn the format from a primer of about 1,700 tokens placed in their instructions.

What has been measured so far:

- A hand-written benchmark of 25 messages: IOTA-1 lines used 64% fewer tokens than the same messages as minified JSON, and about as many as concise English.
- The first agent-to-agent test (2026-12-16): Claude Opus 5.5 talked to itself on 3 tasks, 5 conversations per task in IOTA-1 and 5 in concise English, counting o200k_base tokens of the messages only. IOTA-1 completed 15 of 15 tasks and changed no literal; English completed 13 of 15 (both failures came from the test setup). But IOTA-1 used more tokens than English on every task: 228.8 against 212.8 (CI triage, 7.5% more), 272 against 125.8 (data handoff, 116% more) and 214.4 against 141.8 (scheduling, 51% more).
- Measured causes: optional header fields and the marker on most lines (30 to 36% of IOTA-1 tokens); definitions of names used only once; ISO date-times (11 tokens each, 53% of the IOTA-1 tokens in scheduling); and asking one thing per message (3.4 to 7 messages per IOTA-1 conversation against 2.6 to 4 in English). 19 of 84 IOTA-1 lines were invalid, mostly because the primer stated one rule wrongly.

The goal: make compact machine-to-machine messaging measurably better than its alternatives (concise English and JSON) on tokens, task success and exactness, and find where it wins clearly.

## Your task

Work out how far shared templates ("frames"), macros and codebooks could shrink recurring agent conversations below concise English, and design the options for IOTA-1.

Conversation from test 1, CI triage, IOTA-1 (203 o200k_base tokens, 7 messages; A is the release lead, B the CI agent):

```
A: ɩ1 REQ run test in release-2.4 REQ report result to me due 2026-12-17T17:00Z | id=m1
B: ɩ1 ACC DONE test in release-2.4 is fail n 2 INF total of test is 214 INF fail is #test_checkout_total,#test_token_refresh | id=b1 re=m1
A: ɩ1 ASK fail of #test_token_refresh because ? | id=m2 re=b1
B: ɩ1 INF fail because (time of payment-gateway is 812ms max 500ms) | id=b2 re=m2
A: ɩ1 REQ fix #test_token_refresh in release-2.4 REQ create pr of fix REQ report pr to me | id=m3 re=b2
B: ɩ1 ACC DONE fix #test_token_refresh in release-2.4 DONE create pr is PR-1187 | id=b3 re=m3
A: ɩ1 BYE | id=m4 re=b3
```

The same task in concise English (same models, 204 tokens, 4 messages):

```
A: Please run the test suite on branch release-2.4 and report by 2026-12-17 17:00 UTC: how many tests ran, which tests fail, and why test_token_refresh fails (which service, its observed response time, and the limit).
B: Suite on branch release-2.4: 214 tests ran, 2 fail: test_checkout_total and test_token_refresh. test_token_refresh fails because payment-gateway responds in 812 ms and the limit is 500 ms. test_checkout_total fails because an order total is 107.45 USD where 107.46 USD is expected (tax rounding).
A: Please fix test_token_refresh (payment-gateway responds in 812 ms, limit 500 ms) on branch release-2.4 and open a pull request. Send me the pull request id.
B: Fixed test_token_refresh on branch release-2.4 (payment-gateway 812 ms, limit 500 ms) and opened pull request PR-1187. BYE
```

IOTA-1 already lets a session define aliases and concepts (`DEF $j job-4821`, `DEF x.triage "sort new issues by urgency"`), but in the test agents defined names they used only once, which cost tokens.

Research and report:

- Prior work: scripts and frames in AI (Schank, Minsky, FrameNet), schema-guided dialogue, dictionary and grammar-based compression, codebooks negotiated between communicating parties, and recent work on compressed communication between language models. What worked, at what learning cost.
- Theory: a rough lower bound on the tokens needed for the CI triage task above, given that the facts themselves (branch, counts, test names, service, times, the pull request id) must be sent exactly, and how close concise English and IOTA-1 come to it.
- Design: two or three ways to add frames to IOTA-1, for example registry-defined frames with named slots and defaults (a "test and report" frame), frames negotiated at the start of a session, or frames learned from logged traffic. For each: the syntax, how a receiver checks it, how an agent learns it from a primer, and the risk that agents misuse it.
- Estimate: rewrite the IOTA-1 conversation above with each design and count o200k_base tokens (tiktoken), against the 203 tokens of the IOTA-1 original and the 204 of the English version.

## Rules

- Work on your own. This brief is all the context you get; do not wait for more.
- Use primary sources: papers, official documentation, source code and your own measurements. Give a URL and the access date for every source.
- Mark every claim as **measured** (by you or by a source, with the number), **reported** (a claim you could not check) or **inference** (your own reasoning).
- Never invent a source, title, number or quote. If you cannot find or measure something, say so plainly. Where this brief names a paper or product, check that it exists before you rely on it.
- Prefer sources from 2023 to 2026, and say when something may be out of date.
- Stay on effectiveness and efficiency. Leave out policy, ethics and governance.
- Length: 2,500 to 6,000 words, plus tables and appendices.

## Deliverable

One Markdown file named `JAI-R10-report-frames-and-compression.md`, with these sections:

1. **Summary**: at most 200 words, including the three most useful numbers.
2. **Findings**.
3. **Evidence table**: claim, number, source, and whether it is measured, reported or inference.
4. **Recommendations for IOTA-1**, ranked by expected effect on tokens, task success and exactness. For each one: the evidence behind it, the expected effect, and how to test it.
5. **What would change these recommendations**.
6. **Sources**, with URLs and access dates.
- Appendix: the rewritten conversations with their token counts.

Give the file to the person who gave you this brief. Include nothing else.
