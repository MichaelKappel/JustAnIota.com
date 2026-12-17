# Research brief R09: Token cost across languages, and IOTA-1 as an interlingua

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

Find out whether a language-neutral code format saves tokens and errors for agents that work in languages other than English, and whether IOTA-1 should be positioned as an interlingua for them. This needs measurement: write and run code.

Translate each English message below into concise Chinese (zh-CN), Japanese, Spanish, German, Hindi and Arabic, as a capable agent working in that language would write it. Keep every name, number, time and URL unchanged. Then count tokens for every version, and for the IOTA-1 line, in at least four tokenizers (for example o200k_base, cl100k_base, Llama 3.x, Qwen2.5 or Qwen3; name versions).

| # | Concise English | IOTA-1 line |
| --- | --- | --- |
| 1 | Run the test suite on branch release-2.4 and report failures by 17:00 UTC. | `ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z` |
| 2 | 214 tests ran on release-2.4; 2 failed: test_checkout_total and test_token_refresh. | `DONE test in release-2.4 n 214 INF fail is #test_checkout_total,#test_token_refresh` |
| 3 | test_token_refresh fails because payment-gateway responds in 812 ms; the limit is 500 ms. | `INF fail of #test_token_refresh because (time of payment-gateway is 812ms max 500ms)` |
| 4 | Fix test_token_refresh and open a pull request. | `REQ fix #test_token_refresh REQ open pr` |
| 5 | Done. The pull request is PR-1187. | `DONE pr is PR-1187` |
| 6 | Ana is free 2026-12-22 14:00-17:00 UTC. When is Ben free for 60 minutes? | `INF Ana is available at 2026-12-22T14:00Z..17:00Z ASK Ben is available at ? len=60min` |
| 7 | Ben can meet 2026-12-22 15:00-16:00 UTC. | `PRO meeting at 2026-12-22T15:00Z..16:00Z` |
| 8 | Accepted. Goodbye. | `ACC BYE` |
| 9 | The report on returns_nov.csv is at https://reports.example.com/r/7781: 48213 rows, return rate 6.8%. | `DONE report of #returns_nov.csv is https://reports.example.com/r/7781 INF "rows" is 48213 INF rate is 6.8%` |
| 10 | Please review the result before release. | `REQ review result before release` |

IOTA-1 codes are English-like words, and the project publishes English and Chinese glosses for each code, so a reader can turn any line into either language.

Report:

- A table of tokens per message, language and tokenizer, with totals, and the ratio of each language to English and to IOTA-1.
- Published evidence on token cost across languages ("tokenization premium") and on how well models follow instructions and keep facts exact in non-English languages.
- Whether non-English agents can read and write English-like codes reliably, and what the evidence says about mixing an English-like code vocabulary with another working language.
- Where the case for IOTA-1 is strongest: which language pairs and tokenizers.

## Rules

- Work on your own. This brief is all the context you get; do not wait for more.
- Use primary sources: papers, official documentation, source code and your own measurements. Give a URL and the access date for every source.
- Mark every claim as **measured** (by you or by a source, with the number), **reported** (a claim you could not check) or **inference** (your own reasoning).
- Never invent a source, title, number or quote. If you cannot find or measure something, say so plainly. Where this brief names a paper or product, check that it exists before you rely on it.
- Prefer sources from 2023 to 2026, and say when something may be out of date.
- Stay on effectiveness and efficiency. Leave out policy, ethics and governance.
- Length: 2,500 to 6,000 words, plus tables and appendices.

## Deliverable

One Markdown file named `JAI-R09-report-multilingual.md`, with these sections:

1. **Summary**: at most 200 words, including the three most useful numbers.
2. **Findings**.
3. **Evidence table**: claim, number, source, and whether it is measured, reported or inference.
4. **Recommendations for IOTA-1**, ranked by expected effect on tokens, task success and exactness. For each one: the evidence behind it, the expected effect, and how to test it.
5. **What would change these recommendations**.
6. **Sources**, with URLs and access dates.
- Appendix A: all translations.
- Appendix B: counts as CSV, and the code you ran.

Give the file to the person who gave you this brief. Include nothing else.
