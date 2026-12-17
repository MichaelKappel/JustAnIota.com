// Hand-built renderings of a reference thought graph, one per arm, and the reference answers.
// Used for the token measurements (measure.mjs) and the scripted perfect run (check.mjs);
// they are never shown to a model. They show what each format needs to carry the whole graph
// when written by hand, not what a model writes.
//
// m1 messages are templates with {concept} slots (graphs.mjs, ideal.m1t). A word-choice policy
// fills each slot with a form from m1/vocab.json (generated from m1/lexicon.json):
//   rotation   the policy the m1 primer teaches: each new concept takes the next language of the
//              cycle in POLICY.cycle; a form that is a common English word is skipped; a concept
//              that comes back keeps its first form
//   fixed      one preferred form per concept, chosen once for all messages (vocab.json "fixed")
//   cheapest   the cheapest form in o200k + cl100k tokens that is not a common English word,
//              with no balance (shows what balance costs)
//   hand       the hand-picked words of site 1.6.0 (ideal.m1hand)
// Adjacent slots ({a}{b}) are joined without a space when both forms are Chinese or Japanese.
import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const HERE = path.dirname(fileURLToPath(import.meta.url));
export const VOCAB = JSON.parse(fs.readFileSync(path.join(HERE, "m1", "vocab.json"), "utf8"));

/** The policy the m1 primer teaches; measure.mjs compares it with the others. */
export const POLICY = { name: "rotation", cycle: ["es", "ru", "de", "tr", "id", "ko", "pl", "nl"] };

const CJK = /^[\u3040-\u30ff\u3400-\u9fff]+$/;
const isEnglish = (f) => f.common_in.includes("en");
const cost = (f) => f.o200k + f.cl100k;

function chooser(policy) {
  if (policy.name === "fixed") return (concept) => VOCAB.forms[concept][VOCAB.fixed[concept]].form;
  if (policy.name === "cheapest") {
    return (concept) => Object.values(VOCAB.forms[concept]).filter((f) => !isEnglish(f)).sort((a, b) => cost(a) - cost(b))[0].form;
  }
  if (policy.name === "rotation") {
    let k = 0;
    return (concept) => {
      for (let tries = 0; tries < policy.cycle.length; tries++) {
        const lang = policy.cycle[k % policy.cycle.length];
        k++;
        const f = VOCAB.forms[concept][lang];
        if (f && !isEnglish(f)) return f.form;
      }
      throw new Error(`No form for ${concept} in the cycle ${policy.cycle.join(" ")}`);
    };
  }
  throw new Error(`Unknown policy ${policy.name}`);
}

/** Fill the {concept} slots of an m1 template message under a policy. */
export function fillM1(lines, policy = POLICY) {
  const choose = chooser(policy);
  const forms = new Map();
  const formOf = (c) => {
    if (!VOCAB.forms[c]) throw new Error(`Concept ${c} is not in m1/vocab.json`);
    if (!forms.has(c)) forms.set(c, choose(c));
    return forms.get(c);
  };
  return lines
    .map((line) => line.replace(/(\{[a-z]+\})+/g, (run) => {
      const words = run.slice(1, -1).split("}{").map(formOf);
      return words.reduce((acc, w, i) => (i === 0 ? w : acc + (CJK.test(words[i - 1]) && CJK.test(w) ? "" : " ") + w), "");
    }))
    .join("\n");
}

export function ideal(graph, arm, policy = POLICY) {
  const g = graph.ideal;
  switch (arm) {
    case "alpha2":
      return "ɩ1 " + g.a2.join(" ");
    case "m1":
      return fillM1(g.m1t, policy);
    case "m1-hand":
      return g.m1hand.join("\n"); // measurement only: the hand-picked words of site 1.6.0
    case "c1":
      return "ɩ1 " + g.a3.join(" "); // measurement only (kit r3 candidate)
    case "et":
      return g.et.join("\n"); // measurement only: terse English with the same wording as m1
    case "en-items":
    case "en-free":
      return g.en.join(" ");
    case "json":
      return JSON.stringify(g.json);
    case "none":
      return "";
    default:
      throw new Error(`Unknown arm ${arm}`);
  }
}

export function perfectAnswers(graph) {
  return { answers: Object.fromEntries(graph.probes.map((p) => [p.id, p.answer])) };
}

export function perfectContinuation(graph) {
  return { error_step: graph.continuation.error_step, error_value: graph.continuation.error_value };
}
