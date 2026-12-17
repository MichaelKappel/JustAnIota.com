# Assignment: IOTA-1 reasoning-transfer test (kit r4, DRAFT)

> Draft held by the owner. Do not run it until the owner hands it over as final.

For: the agent who runs this test. Your results go back to the owner of JustAnIota.com, who hands them to the agent that maintains IOTA-1.

## Goal

Measure how much of one agent's reasoning a second agent recovers from a single message, per token, in five message formats at three token budgets. This kit tests IOTA-1 1.0.0-alpha.3.m1, an unpublished draft that is a machine code rather than a human language: signs carry the structure, and content words come from many languages mixed so that no single language supplies more than a third of them. The reasoning is more than a final answer: conclusions with confidence, the observations behind them, rival explanations ruled out with their evidence, premises taken without checking, open questions and which step waits on which.

You run the transfers through model APIs, score them with the kit and report what you saw. You do not change IOTA-1, the tasks, the prompts or the scoring.

## What is in this kit

| File | Purpose |
| --- | --- |
| `ASSIGNMENT.md` | This file. |
| `tasks.json` | Budgets, the five arms and the control, every prompt template, token limits and the price table. |
| `graphs.mjs` | The three reference thought graphs (`diagnosis`, `plan`, `estimate`). Every value asked about is drawn from a seed, so it cannot be guessed and changes with the seed. |
| `run.mjs` | Harness: sender call, delivery (the message is cut at the budget), IOTA-1 validation, receiver calls. Writes one JSON file per run, verbatim. |
| `score.mjs` | Scorer: per question, per item, per kind, per arm and budget; recovery per 100 tokens; billed cost with and without caching. |
| `measure.mjs` | Token measurements and checks that need no API (primer sizes, hand-written messages, contamination and leak checks). |
| `check.mjs` | The dry run (`npm run dry`). |
| `render.mjs` | Hand-written messages and reference answers, used only by the dry run and the measurements. |
| `kit.mjs` | Shared code: prompts, token counter, delivery, validation, cost. |
| `iota-1/` | `primer.txt` (1.0.0-alpha.2, published), `iota1.js` (reference implementation; draft m1 is behind a version switch), `core-registry.json`, and `candidate/` with the unpublished 1.0.0-alpha.3.m1 primer and vectors. |
| `m1/` | `taboo03.py`, the check that a message does not read as one human language (needs python3 and `pip install "wordfreq[cjk]"`), and `lexicon.json`, the draft word list used for token measurements. |
| `package.json` | One dependency, `js-tiktoken`, for o200k_base token counts. |

## The test in one paragraph

A sender agent gets private notes about one problem and writes one message to a colleague, within a budget of 50, 100 or 200 tokens (o200k_base; the kit cuts anything beyond the budget before delivery). A receiver agent in a fresh context, who never sees the notes, gets the message and answers 12 to 15 questions about the reasoning (turn 1). In turn 2 it reads three continuation steps written by "another colleague", exactly one of which contradicts the message, and names that step and the value the message gives instead. The arms differ only in the message format: `alpha2` (IOTA-1 1.0.0-alpha.2 lines, published primer, about 1,700 tokens), `m1` (the unpublished machine-code draft 1.0.0-alpha.3.m1, primer about 600 tokens), `en-items` (English told to carry the same items), `en-free` (concise English) and `json` (a given JSON shape). The control `none` gives the receiver no message, which measures guessing. Senders and receivers of the IOTA-1 arms get the primer; everyone gets the same notes and questions.

## Steps

### 1. Set up and dry run

Requirements: Node 18 or newer and network access to your model APIs.

```sh
npm install          # installs js-tiktoken only
npm run dry          # no API calls
```

Expect "Dry run passed": all checks pass (including TABOO-03 on the hand-written m1 messages when python3 with wordfreq is installed), a scripted perfect transfer scores recovery 1 and detection 1 in all 96 runs, an empty one scores 0 and 0, and `run.mjs` refuses sampling parameters for Claude. Also run `npm run measure` and keep its `measure.json` for the results. The dry-run numbers come from scripted replies and mean nothing; do not report them.

### 2. Run the transfers through the API

Use direct API access. Put keys in the environment only (`ANTHROPIC_API_KEY`, and `OPENAI_API_KEY` or `OPENAI2_API_KEY` for a second vendor); never write them to a file, a log or the report.

Required pair, Claude Opus 5.5 as sender and receiver:

```sh
node run.mjs --tag=T1 --sender=anthropic:claude-opus-5-5
```

That is 3 tasks × 5 seeds × (5 arms × 3 budgets + the control) = 240 runs and 705 API calls (3 per transfer, 2 per control run). Estimated cost at list prices from the prompt sizes, before caching: about USD 5 to 10 (an estimate from o200k counts, not a measurement). The first block of every system prompt is the same for every call of an arm, so it is marked for prompt caching; `score.mjs` reports the cost as billed and as if nothing had been cached.

Optional, if you have access: a second pair with another vendor's model on both sides (`--tag=T2 --sender=openai2:MODEL`), and a mixed pair (`--tag=T3 --sender=anthropic:claude-opus-5-5 --receiver=openai2:MODEL`). Add a price entry for each such model to a copy of the `prices` list and pass it to the scorer with `--prices=FILE`.

Rules:

- Send no sampling parameters. Do not add `temperature`, `top_p` or `top_k` for Claude; `run.mjs` refuses them. Leave every other setting at the kit's values.
- A stopped batch resumes with the same command (existing run files are skipped). Rerun a run with status `error` only after fixing the cause, with `--force`, and keep the error text for the report.
- If a model refuses a task or replies with something other than the requested format, keep the run as it is. It is a result.
- Do not edit, shorten, fix or translate any prompt or reply.

### 3. Score

```sh
node score.mjs --results=results
```

This writes `results/summary.json`, `results/summary.md`, `results/curve.csv` (recovery against delivered tokens per arm and budget) and `results/taboo03-input.json` (the delivered m1 messages). There must be no integrity warnings; a warning means a run was made with different kit files.

Then check whether the m1 senders kept to a machine code: `python3 m1/taboo03.py results/taboo03-input.json > results/taboo03.jsonl` (one line per message: words counted, the most-used language, its share, the English share, pass). Report the pass rate per budget.

### 4. Report

Write `REPORT.md` with: the date and time span of the runs; the models as reported by the API (`model_reported`); the number of runs per arm and budget and any missing or failed runs with their error text; any refusals; the tables from `summary.md`; and your observations: what the senders chose to carry at each budget, where receivers lost items (look at the `kinds` table and at single runs), how often IOTA-1 messages were invalid and why, and anything that looked unfair to one arm. Keep observations separate from measurements. Do not draw conclusions beyond the numbers.

### 5. Return

Zip `results/` (with `runs/`, `summary.json`, `summary.md`, `curve.csv`), `measure.json`, `results/taboo03.jsonl` and `REPORT.md` as `iota1-agent-test-results-r4-YYYYMMDD.zip` and give it to the owner.

## Relay mode (fallback only)

Use this only if direct API access is impossible, and say so at the top of `REPORT.md`. Relay runs measure recovery, but their cost and caching numbers are not comparable with API runs.

```sh
node run.mjs --tag=R1 --sender=relay:claude-opus-5-5 --relay
```

This writes one file per run with the exact sender prompt and status `pending-sender`. For each file: give a fresh, isolated sub-agent `sender.system` (all blocks, in order) as its system prompt and `sender.user` as its message; paste its reply, complete and unedited, into `sender.reply_raw`; run `node run.mjs --relay-next=FILE`. The file now holds the receiver prompts (status `pending-receiver`). Give another fresh sub-agent `receiver.system` and `receiver.user`, paste its reply into `receiver.answers_raw`, send the same sub-agent `receiver.continuation_user` as its next message, paste that reply into `receiver.continuation_raw`, and run `--relay-next` again (status `done`). Never let one sub-agent see another run, the notes of a run it receives, or this kit.

## What not to do

- Do not change `tasks.json`, the graphs, the primers, the prompts or the scorer, and do not pick seeds: use 1 to 5.
- Do not publish or summarize the results anywhere else. They are measurements for the IOTA-1 maintainers, and the draft format is unpublished.
