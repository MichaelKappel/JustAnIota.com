# Assignment: IOTA-1 agent-to-agent test

For: the agent who runs this test. Your results go back to the owner of JustAnIota.com, who hands them to the agent that maintains IOTA-1.

## Goal

Find out whether two AI agents complete three handoff tasks as well in IOTA-1 (ɩ≃1) 1.0.0-alpha.2 as in concise English, using fewer tokens and keeping every name, number, time and URL exact. You run the conversations, record them, score them and report what you saw. You do not change IOTA-1, the tasks or the prompts.

IOTA-1 is an alpha draft of a compact one-line message format for agents. The agents get only `iota-1/primer.txt` (revision 2, about 1,700 tokens). You may read the full specification at https://justaniota.com/en-us/specification/iota-1/ when you write your observations.

## What is in this kit

| File | Purpose |
| --- | --- |
| `ASSIGNMENT.md` | This file. |
| `tasks.json` | The three tasks: each agent's private brief, the outcome questions, the checks that decide success, and the literals that must cross the conversation. Also both arms' system prompts. |
| `run.mjs` | Harness. Runs conversations between agent A and agent B through model APIs and records every message verbatim. |
| `score.mjs` | Scorer. Checks IOTA-1 lines with the reference implementation, counts tokens (o200k_base), judges outcomes and compares the arms. |
| `kit.mjs` | Prompt building shared by both scripts. |
| `mock-replies.json` | Scripted replies for the dry run only. |
| `iota-1/` | `primer.txt`, `iota1.js` (reference implementation) and `core-registry.json`, identical to https://justaniota.com/iota-1/. |
| `package.json` | One dependency, `js-tiktoken`, for token counts. |

## The test in one paragraph

Each conversation has two agents. A needs something done or found out; B holds private facts. They talk until a message contains BYE (at most 16 messages); only A is told to end the session. Arm `iota`: both may only send IOTA-1 lines and get the primer. Arm `english`: the same briefs, in concise English, without the primer. After the conversation each agent answers a fixed JSON questionnaire about the outcome. A run succeeds when every answer of both agents matches the facts. Tasks: `ci-triage` (test failures, a cause with numbers, a pull request), `data-handoff` (four exact figures and two URLs about a file), `scheduling` (find the one 60-minute slot both calendars allow).

## Steps

### 1. Set up and dry run

Requirements: Node 18 or newer and network access to your model APIs.

```sh
npm install          # installs js-tiktoken only
npm run dry          # 6 scripted conversations, no API calls
```

Expect "6 conversations written" and a summary in which every run succeeds and every IOTA-1 line is valid. This proves the pipeline works. The dry-run numbers come from scripted messages and mean nothing; they are written to `dry-run/`, not `results/`. Do not report them.

### 2. Run the pairs

Run each pair with 5 runs (the default): 3 tasks × 2 arms × 5 runs = 30 conversations per pair. The harness interleaves tasks and arms, and skips conversations already written, so you can resume a stopped batch with the same command.

- **P1, required:** the same model on both sides. Use the strongest model you have.
- **P2, required:** two models from different vendors, A from one and B from the other.
- **P3, optional:** a small, fast model on both sides.

Agents are written `provider:model`, with the exact model id the API accepts:

```sh
export ANTHROPIC_API_KEY=...                  # for anthropic:MODEL
export OPENAI_API_KEY=...                     # for openai:MODEL
export OPENAI_BASE_URL=...                    # optional: any OpenAI-compatible endpoint
export OPENAI2_API_KEY=... OPENAI2_BASE_URL=...  # optional: a second compatible vendor (openai2:MODEL)

node run.mjs --pair=P1 --a=anthropic:MODEL_ID --b=anthropic:MODEL_ID
node run.mjs --pair=P2 --a=anthropic:MODEL_ID --b=openai:MODEL_ID
```

Other vendors with an OpenAI-compatible endpoint (for example Google Gemini, OpenRouter, or a local server) work through `openai:` or `openai2:` with the base URL set. Keys are read from the environment and never written to a file.

If you can reach only one vendor, run P1 and replace P2 with a second model from that vendor, and say so in the report.

### 3. Score

```sh
node score.mjs
```

This writes `results/summary.md` and `results/summary.json`. Look at the "Invalid IOTA-1 lines" and "Failed runs" lists. You will describe them in your report.

### 4. Write `results/REPORT.md`

Use these sections:

1. **Setup:** date and time (UTC); for each pair, the exact model ids, providers and endpoints; harness mode (API or relay); temperature (provider default unless you changed it for every run); anything that differed from this assignment.
2. **Results:** the comparison table and group table from `results/summary.md`, unchanged.
3. **IOTA-1 observations**, each with the run files and message numbers that show it:
   - invalid lines and why each failed;
   - codes the agents guessed, or concepts they needed that the registry lacks;
   - prose or multi-line messages;
   - literals that changed on the way, and `#` sigils leaking into answers;
   - how agents handled HI, BYE, ASK/INF and REQ/ACC/DONE;
   - anything one agent misunderstood.
4. **English observations:** what went wrong in the English arm, with run files.
5. **Suggestions:** registry additions or grammar changes that the evidence supports, each with the run files behind it. Leave out suggestions with no evidence.
6. **Harness problems:** errors, retries, reruns and anything in the kit that was unclear or wrong.

### 5. Return the results

Zip the whole `results/` folder (`runs/`, `summary.json`, `summary.md`, `REPORT.md`) as `iota1-agent-test-results-YYYYMMDD.zip` and give it to the owner. Include no API keys, `.env` files or `node_modules/`.

## Rules

- Do not edit `tasks.json`, the primer, `iota1.js`, the registry, `kit.mjs`, `run.mjs` or `score.mjs`. Every run records their SHA-256 digests, and the scorer warns when they differ. If something in the kit is broken, stop, describe the problem under "Harness problems" and ask the owner. Do not patch it yourself.
- Never edit, shorten or correct a recorded message or outcome.
- Keep every run. Do not rerun a conversation because its result is bad. Rerun only conversations that ended with `ended_by: "error"` (an API failure): note the error text in the report, delete that one file, and run the same command again (existing files are skipped).
- If a model refuses every call (for example because it needs paid credits you cannot use), do not substitute anything inside a running pair. Record the refused conversations as error runs (`ended_by: "error"`, the refusal text in `errors`), report them, and ask the owner whether to run the pair with a different model.
- Never play both agents in one context, and never let one agent see the other agent's brief. Both make the results meaningless.
- Do not coach the agents, change the prompts per run or add examples.
- Keep the results private: give them only to the owner.

## Relay mode (no API keys)

Use this only if you cannot call model APIs but can start isolated sub-agents: fresh contexts that see only what you give them.

```sh
node run.mjs --relay --pair=R1 --a=relay:MODEL_NAME --b=relay:MODEL_NAME
```

This writes one skeleton file per planned conversation to `results/runs/`. Each file holds the exact system prompts, the kickoff message and the outcome prompts, plus step-by-step `relay.instructions`. For each file:

1. Start two new sub-agents and give each only its own system prompt, verbatim.
2. Send A the kickoff. Pass every reply, verbatim and complete, to the other sub-agent as its next message, and append it to `messages` as `{"from": "A" or "B", "text": "..."}`.
3. Stop after a message that contains BYE, or after 16 messages.
4. Send each sub-agent its outcome prompt. Store its reply verbatim in `outcomes.X.raw` and the parsed JSON in `outcomes.X.json`.
5. Set `ended_by` (`BYE`, `max_messages` or `error`), `started` and `finished`.

Use a fresh pair of sub-agents for every conversation.

**If sub-agents cannot be continued**, start a new sub-agent for every turn instead, and give it the speaking agent's system prompt and that agent's view of the conversation so far, all verbatim, in one fixed wrapper that is word for word the same for every turn of every run in both arms. The view marks the agent's own earlier messages as its own and the peer's as received. The instruction at the end is the kickoff for A's first turn, `Write your next message to {peer}. Reply with the message only.` for every later turn, and the outcome prompt for the outcome step. Write the wrapper out verbatim in the report. You may add a `relay` object to each message or outcome for your own bookkeeping (sub-agent id, tool uses, duration); the scorer ignores it.

Then run `node score.mjs`. Files still marked `pending` are listed as not scored. State in the report that relay mode was used and which model ran the sub-agents.

## How results are judged

| Measure | Definition |
| --- | --- |
| success | Every outcome check of both agents passes (`tasks.json` → `outcome.*.checks`), and the run had no API error. |
| outcome checks | Share of individual outcome answers that are exactly right (numbers by value, times by instant, sets in any order). |
| transcript literals | Share of the task's key literals (`transcript_literals`) that appear verbatim somewhere in the conversation. |
| valid lines | IOTA-1 arm only: messages accepted by `iota1.js` in one session over the whole transcript. A message with a line break is invalid. |
| tokens | o200k_base tokens of all messages from both agents. System prompts and outcome questionnaires are excluded; their sizes are reported separately. |
| messages | Messages until BYE or the limit. |

**The bar:** IOTA-1 shows a benefit on a task only if, for the same pair, it uses at least 15% fewer tokens than concise English, has no lower success rate, keeps every transcript literal, and passes every outcome check. Results that miss the bar are just as useful. Report them the same way.

## Cost estimate

Per pair: 30 conversations, each at most 16 messages plus 2 outcome questions (usually 6 to 12 calls). Every call of the IOTA-1 arm carries the primer (about 1,700 tokens) in its system prompt. Expect roughly 300 calls and well under one million input tokens per pair.
