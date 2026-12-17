// Hand-built renderings of a reference thought graph, one per arm, and the reference answers.
// Used for the token measurements (measure.mjs) and the scripted perfect run (check.mjs);
// they are never shown to a model. They show what each format needs to carry the whole graph
// when written by hand, not what a model writes.

export function ideal(graph, arm) {
  const g = graph.ideal;
  switch (arm) {
    case "alpha2":
      return "ɩ1 " + g.a2.join(" ");
    case "alpha3c":
      return "ɩ1 " + g.a3.join(" ");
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
