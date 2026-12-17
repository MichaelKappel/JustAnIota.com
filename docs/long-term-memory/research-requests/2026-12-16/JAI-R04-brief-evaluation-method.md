# Research brief R04: How to measure agent communication efficiency credibly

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

Design the test protocol that will decide whether a change to IOTA-1 makes agents use fewer tokens than concise English without losing task success, and say how many runs that takes.

The first test, for reference (Claude Opus 5.5 on both sides, o200k_base tokens of messages only):

| Task | Arm | n | Tasks completed | Tokens, mean | Tokens, SD | Messages, mean |
| --- | --- | --- | --- | --- | --- | --- |
| CI triage | English | 5 | 5 | 212.8 | 9.7 | 4 |
| CI triage | IOTA-1 | 5 | 5 | 228.8 | 18.6 | 6.4 |
| Data handoff | English | 5 | 3 | 125.8 | 38.9 | 3.2 |
| Data handoff | IOTA-1 | 5 | 5 | 272 | 29.7 | 7 |
| Scheduling | English | 5 | 5 | 141.8 | 40.9 | 2.6 |
| Scheduling | IOTA-1 | 5 | 5 | 214.4 | 13.7 | 3.4 |

System prompts were not counted: about 1,700 tokens per agent in the IOTA-1 arm (mostly the primer) and 135 to 191 in the English arm, sent with every model call. Both English failures happened because one agent ended the conversation early, which the test allowed; the three successful English data handoffs averaged 153 tokens.

Answer with numbers where you can:

1. Statistics: how many conversations per cell are needed to detect a 15% difference in tokens with 80% power at these spreads? Which tests to use for tokens (paired by task? bootstrap? mixed models with task and model as factors?) and for task success (a binary outcome with small n)? How to combine several tasks and model pairs into one decision?
2. Cost accounting: how to count the system prompt (the primer) fairly. Report the current prompt-caching rules and cached-input prices of the main model APIs (OpenAI, Anthropic, Google), with dates, and how they change the cost of a 1,700-token primer over a 5 to 10 message conversation.
3. Confounds: model, temperature, prompt order, which agent speaks first, test-harness artifacts (for example each turn sent to a fresh model instance with its own large base prompt), learning effects across runs.
4. Prior practice: how published multi-agent benchmarks measure communication cost and task success, and what they get wrong.
5. Exactness: how to measure that names, numbers, times and URLs survive a conversation, fairly across a structured arm and an English arm.

Finish with a complete protocol: arms, tasks, model pairs, runs per cell, metrics, statistical tests, the decision rule, and a reporting template.

## Rules

- Work on your own. This brief is all the context you get; do not wait for more.
- Use primary sources: papers, official documentation, source code and your own measurements. Give a URL and the access date for every source.
- Mark every claim as **measured** (by you or by a source, with the number), **reported** (a claim you could not check) or **inference** (your own reasoning).
- Never invent a source, title, number or quote. If you cannot find or measure something, say so plainly. Where this brief names a paper or product, check that it exists before you rely on it.
- Prefer sources from 2023 to 2026, and say when something may be out of date.
- Stay on effectiveness and efficiency. Leave out policy, ethics and governance.
- Length: 2,500 to 6,000 words, plus tables and appendices.

## Deliverable

One Markdown file named `JAI-R04-report-evaluation-method.md`, with these sections:

1. **Summary**: at most 200 words, including the three most useful numbers.
2. **Findings**.
3. **Evidence table**: claim, number, source, and whether it is measured, reported or inference.
4. **Recommendations for IOTA-1**, ranked by expected effect on tokens, task success and exactness. For each one: the evidence behind it, the expected effect, and how to test it.
5. **What would change these recommendations**.
6. **Sources**, with URLs and access dates.
- Appendix: the power calculation, with code or formulas.

Give the file to the person who gave you this brief. Include nothing else.
