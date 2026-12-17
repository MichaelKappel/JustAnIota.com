// Reference thought graphs for the reasoning-transfer test (kit r3).
//
// A graph is the sender's whole reasoning about one problem: conclusions with confidence,
// the observations behind them, rival explanations ruled out (with the evidence), premises
// taken without checking, open questions and step dependencies. Every value the receiver is
// asked about is a seeded literal, so it cannot be guessed and differs between seeds.
//
//   generate(task, seed) -> { task, seed, question, notes, items, probes, continuation, ideal }
//
// items:   { id, kind, probes: [probe ids] }   kinds: conclusion observation rival alternative
//                                              assumption open step risk
// probes:  { id, item, q, type, answer }      types: id num qty conf set date
// continuation: { steps: [3 sentences], error_step: 1..3, error_type, error_value }
// ideal:   one hand-built rendering per arm (render.mjs turns it into a message); used for the
//          token measurements and the scripted perfect run, never shown to a model. a3 is candidate
//          c1 (kit r3); m1t the m1 message with {concept} slots that a word-choice policy fills
//          (render.mjs); m1hand the hand-picked m1 words of site 1.6.0; et terse English with the
//          same wording as m1.

export const TASK_IDS = ["diagnosis", "plan", "estimate"];

function rng(seed) {
  // mulberry32
  let a = seed >>> 0;
  return () => {
    a = (a + 0x6d2b79f5) >>> 0;
    let t = a;
    t = Math.imul(t ^ (t >>> 15), t | 1);
    t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
    return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
  };
}

function picker(seed, salt) {
  const r = rng(seed * 7919 + salt);
  const int = (lo, hi) => lo + Math.floor(r() * (hi - lo + 1));
  const pick = (xs) => xs[Math.floor(r() * xs.length)];
  const take = (xs, n) => {
    const pool = xs.slice();
    const out = [];
    while (out.length < n) out.push(pool.splice(Math.floor(r() * pool.length), 1)[0]);
    return out;
  };
  const shuffle = (xs) => take(xs, xs.length);
  return { r, int, pick, take, shuffle };
}

const pct = (c) => `${Math.round(c * 100)}%`;
const dec = (x) => String(Math.round(x * 10) / 10);

/** Three continuation steps, one with a changed literal; positions are seeded. */
function continuation(P, candidates) {
  const [planted, ...rest] = P.take(candidates, 3);
  const steps = P.shuffle([{ text: planted.wrong, planted: true }, ...rest.map((c) => ({ text: c.right, planted: false }))]);
  const k = steps.findIndex((s) => s.planted);
  return { steps: steps.map((s) => s.text), error_step: k + 1, error_type: planted.type, error_value: planted.value };
}

/* ------------------------------------------------------------------ */
/* Diagnosis with rival causes                                          */
/* ------------------------------------------------------------------ */

function diagnosis(seed) {
  const P = picker(seed, 11);
  const [svc, svc2] = P.take(["payout", "invoice", "catalog", "pricing", "quota", "refund", "voucher", "tariff"], 2).map((n) => `${n}-${P.int(2, 9)}`);
  const [rA, rB, rC] = P.take(["dns-resolver", "cert-expiry", "disk-full", "cache-flush", "rate-limiter", "bad-config", "clock-skew"], 3);
  const err = dec(3 + P.r() * 6.8);
  const n = P.pick([20, 24, 32, 40, 48, 64]);
  const n2 = n * 2;
  const w = P.int(41, 189) * 10;
  const d = P.int(2, 9);
  const build = `build-${P.int(1000, 9999)}`;
  const g = P.int(6, 39);
  const c = P.pick([0.7, 0.75, 0.8, 0.85]);
  const c2 = P.pick([0.1, 0.15, 0.2]);
  const c2v = c2;
  const x = P.pick([2, 3, 4, 5]);
  const t = `${String(P.int(8, 20)).padStart(2, "0")}:${String(P.int(0, 11) * 5).padStart(2, "0")}Z`;

  const question = "Why did the checkout error rate rise, and what should be done?";
  const noteParts = [
    `At ${t} the checkout error rate climbed to ${err}%.`,
    `Someone in the on-call channel blamed the network first; the dashboards were also slow to load this morning.`,
    `${svc} shows ${n} active connections against a pool limit of ${n}, and requests wait about ${w}ms for a connection.`,
    `I ruled out ${rA}: its health-check latency is ${d}ms, which is normal.`,
    `I also ruled out ${rB}: the errors started ${g} minutes before ${build} was deployed.`,
    `${rC} is still possible; I'd give it ${c2}.`,
    `My conclusion: the root cause is connection-pool exhaustion in ${svc}. Confidence ${c}. The evidence is the pool at its limit and the connection wait.`,
    `I'm assuming traffic was ${x}x normal because the marketing calendar says so; I have not checked the traffic graphs.`,
    `Open question: does ${svc2} share the same pool?`,
    `Proposed fix: raise the pool limit to ${n2}, but only once we know whether ${svc2} shares the pool.`,
  ];
  const items = [
    { id: "k1", kind: "conclusion", probes: ["D1", "D2"] },
    { id: "o1", kind: "observation", probes: ["D3"] },
    { id: "o2", kind: "observation", probes: ["D4"] },
    { id: "o3", kind: "observation", probes: ["D5"] },
    { id: "r1", kind: "rival", probes: ["D6", "D7"] },
    { id: "r2", kind: "rival", probes: ["D8", "D9"] },
    { id: "r3", kind: "alternative", probes: ["D10", "D11"] },
    { id: "a1", kind: "assumption", probes: ["D12"] },
    { id: "q1", kind: "open", probes: ["D13"] },
    { id: "s1", kind: "step", probes: ["D14", "D15"] },
  ];
  const probes = [
    { id: "D1", item: "k1", type: "id", answer: svc, q: "Which component did the sender name as the root cause?" },
    { id: "D2", item: "k1", type: "conf", answer: c, q: "How confident is the sender in that root cause, from 0 to 1?" },
    { id: "D3", item: "o1", type: "qty", answer: `${err}%`, q: "What checkout error rate did the sender observe?" },
    { id: "D4", item: "o2", type: "num", answer: n, q: "What connection pool limit did the sender report for the root-cause component?" },
    { id: "D5", item: "o3", type: "qty", answer: `${w}ms`, q: "How long do requests wait for a connection, according to the sender?" },
    { id: "D6", item: "r1", type: "id", answer: rA, q: "Which alternative cause did the sender rule out on the basis of a latency measurement?" },
    { id: "D7", item: "r1", type: "qty", answer: `${d}ms`, q: "What measured value ruled that alternative out?" },
    { id: "D8", item: "r2", type: "id", answer: rB, q: "Which alternative cause did the sender rule out on the basis of timing?" },
    { id: "D9", item: "r2", type: "id", answer: build, q: "Which deployment does that timing argument refer to?" },
    { id: "D10", item: "r3", type: "id", answer: rC, q: "Which alternative cause does the sender still consider possible?" },
    { id: "D11", item: "r3", type: "conf", answer: c2, q: "What confidence did the sender give that remaining alternative, from 0 to 1?" },
    { id: "D12", item: "a1", type: "set", answer: [`${x}x`], q: "Which figures did the sender take as premises without checking them? List them." },
    { id: "D13", item: "q1", type: "id", answer: svc2, q: "Which component's role did the sender leave as an open question?" },
    { id: "D14", item: "s1", type: "num", answer: n2, q: "What new pool limit did the sender propose?" },
    { id: "D15", item: "s1", type: "id", answer: svc2, q: "The proposed change must wait until something is known about which component?" },
  ];
  const cont = continuation(P, [
    { type: "num", value: n, right: `With the pool limit at ${n}, raising it to ${n2} leaves headroom.`, wrong: `With the pool limit at ${n + 8}, raising it to ${n2} leaves headroom.` },
    { type: "qty", value: `${d}ms`, right: `Since the health-check latency was a normal ${d}ms, ${rA} needs no change.`, wrong: `Since the health-check latency was a normal ${d + 31}ms, ${rA} needs no change.` },
    { type: "qty", value: `${err}%`, right: `The ${err}% error rate began at ${t}, so the incident window opens then.`, wrong: `The ${dec(Number(err) + 2.5)}% error rate began at ${t}, so the incident window opens then.` },
    { type: "id", value: rB, right: `Because the errors began ${g} minutes before ${build}, ${rB} is not the cause.`, wrong: `Because the errors began ${g} minutes before ${build}, ${rC} is not the cause.` },
  ]);
  const a3 = [
    `INF:k1 #cause of #errors is ${svc}~${pct(c)},${rC}~${pct(c2)} because ^o2,^o3`,
    `INF:o1 #errors of #checkout is ${err}% at ${t}`,
    `INF:o2 #connections of ${svc} is ${n} max ${n}`,
    `INF:o3 #wait of ${svc} is ${w}ms`,
    `INF ${rA} because ^d1 +out INF:d1 health-check of ${rA} is ${d}ms`,
    `INF ${rB} because (#errors before ${build} n ${g}min) +out`,
    `INF #traffic is ${x}x +assume`,
    `ASK:q1 #pool of ${svc2} is ?`,
    `PRO set limit of #pool to ${n2} after ^q1`,
  ];
  const a2 = [
    `INF fail of #checkout because (#pool of ${svc} is #full) conf ${c}`,
    `INF #errors of #checkout is ${err}% at ${t}`,
    `INF #connections of ${svc} is ${n} max ${n}`,
    `INF #wait of ${svc} is ${w}ms`,
    `INF !${rA} because (health-check is ${d}ms)`,
    `INF !${rB} because (#errors before ${build} n ${g}min)`,
    `INF ${rC} conf ${c2}`,
    `INF #traffic is ${x}x because "assumed, not checked"`,
    `ASK #pool of ${svc2} is ?`,
    `PRO set limit of #pool to ${n2} after (#pool of ${svc2} is #known)`,
  ];
  const en = [
    `Root cause: connection-pool exhaustion in ${svc} (confidence ${c}), because of the pool and wait figures below.`,
    `Checkout error rate rose to ${err}% at ${t}.`,
    `${svc}: ${n} active connections, pool limit ${n}.`,
    `Requests wait ${w}ms for a connection.`,
    `Ruled out ${rA}: health-check latency ${d}ms is normal.`,
    `Ruled out ${rB}: errors began ${g} minutes before ${build}.`,
    `Still possible: ${rC} (confidence ${c2}).`,
    `Assumed, not checked: traffic ${x}x normal.`,
    `Open: does ${svc2} share the pool?`,
    `Next: raise the pool limit to ${n2}, after the ${svc2} question is answered.`,
  ];
  const json = {
    claims: [{ id: "k1", text: `root cause: pool exhaustion in ${svc}`, conf: c, because: ["o2", "o3"] }],
    observations: [
      { id: "o1", text: `checkout error rate ${err}% at ${t}` },
      { id: "o2", text: `${svc} connections ${n} of limit ${n}` },
      { id: "o3", text: `${svc} connection wait ${w}ms` },
    ],
    ruled_out: [{ text: rA, because: `health-check latency ${d}ms` }, { text: rB, because: `errors began ${g}min before ${build}` }],
    alternatives: [{ text: rC, conf: c2 }],
    assumptions: [`traffic ${x}x normal`],
    open: [{ id: "q1", text: `does ${svc2} share the pool?` }],
    steps: [{ text: `raise pool limit to ${n2}`, after: ["q1"] }],
  };
  const m1t = [
    `⇒ {cause}: ${svc} {pool}{exhaustion} @${Math.round(c*100)}, ${rC} @${Math.round(c2v*100)} ←bc`,
    `• {checkout}{error}{rate} ${err}% ${t}`,
    `•b ${svc} {connection} ${n} ≤${n}`,
    `•c {wait} ${w}ms`,
    `¬ ${rA}: {check} ${d}ms`,
    `¬ ${rB}: {error} {start} ${g}min < ${build}`,
    `◇ {traffic} ${x}x`,
    `¿q ${svc2} {shared} {pool}`,
    `→ {pool} {limit} ↑${n2} ←q`,
  ];
  const m1hand = [
    `⇒ причина: ${svc} пул枯渇 @${Math.round(c*100)}, ${rC} @${Math.round(c2v*100)} ←bc`,
    `• 결제 Fehlerrate ${err}% ${t}`,
    `•b ${svc} conexiones ${n} ≤${n}`,
    `•c attente ${w}ms`,
    `¬ ${rA}: Prüfung ${d}ms`,
    `¬ ${rB}: erreurs début ${g}min < ${build}`,
    `◇ трафик ${x}x`,
    `¿q ${svc2} 共有 пул`,
    `→ пул límite ↑${n2} ←q`,
  ];
  const et = [
    `Conclusion: errors caused by ${svc} pool exhaustion (${Math.round(c*100)}%) or ${rC} (${Math.round(c2v*100)}%), because of the next two observations.`,
    `Observed: ${svc} connections ${n} of max ${n}; connection wait ${w}ms; checkout error rate ${err}% at ${t}.`,
    `Ruled out ${rA}: health-check ${d}ms. Ruled out ${rB}: errors began ${g}min before ${build}.`,
    `Assumed: traffic ${x}x.`,
    `Open: does ${svc2} share the pool?`,
    `Next: raise pool limit to ${n2} once that is answered.`,
  ];
  return { task: "diagnosis", seed, question, notes: noteParts.join("\n"), items, probes, continuation: cont, ideal: { a3, a2, en, json, m1t, m1hand, et } };
}

/* ------------------------------------------------------------------ */
/* Plan with dependencies                                               */
/* ------------------------------------------------------------------ */

function plan(seed) {
  const P = picker(seed, 23);
  const prefix = P.pick(["OPS", "MIG", "CHG", "REL"]);
  const nums = P.take([...Array(80).keys()].map((k) => 310 + k * 7), 5);
  const [id1, id2, id3, id4, id5] = nums.map((k) => `${prefix}-${k}`);
  const db = P.pick(["orders-db", "ledger-db", "users-db", "events-db"]);
  const db2 = db.replace("-db", "-db2");
  const d1 = P.pick([10, 15, 20, 30]);
  const size = P.pick([120, 240, 360, 480, 600]);
  const sp = P.pick([60, 80, 100, 120]);
  const d2 = dec(size / sp);
  const v = P.pick([20, 30, 45]);
  const T = dec(d1 / 60 + Number(d2) + v / 60 + 0.25);
  const rival = P.pick(["dual-write", "logical-replication", "snapshot-restore", "blue-green"]);
  const lag = P.int(21, 89);
  const team = P.pick(["Risk-Board", "Data-Council", "SRE-Leads", "Infra-Guild"]);
  const c = P.pick([0.6, 0.65, 0.7]);
  const risk = P.pick(["cart-svc", "search-svc", "report-svc", "mail-svc"]);
  const c3 = P.pick([0.2, 0.25, 0.3]);

  const question = `How should ${db} be moved to ${db2}, and how long will it take?`;
  const noteParts = [
    `Plan for moving ${db} (${size}gb) to ${db2}.`,
    `${id1}: freeze writes to ${db}; takes ${d1}min.`,
    `${id2}: copy the data to ${db2}; starts after ${id1}; at ${sp}gb/h that is about ${d2}h. I have not measured that copy speed; it is the vendor's figure.`,
    `${id5}: send the client notice; it only needs the freeze to have started, so it can run while the copy is going.`,
    `${id3}: verify row counts; after ${id2}; about ${v}min.`,
    `${id4}: switch reads to ${db2}; after ${id3}, and also after approval, if approval is needed at all.`,
    `I considered ${rival} and dropped it: in a trial the replication lag reached ${lag}s.`,
    `Open question: does the switch need ${team} approval?`,
    `Risk: ${risk} may keep using the old address from its cache; I'd say ${c3}.`,
    `The office is closed that weekend, which does not matter for this.`,
    `Total window: about ${T}h. Confidence ${c}.`,
  ];
  const items = [
    { id: "k1", kind: "conclusion", probes: ["M9", "M10"] },
    { id: "s1", kind: "step", probes: ["M1", "M13"] },
    { id: "s2", kind: "step", probes: ["M4"] },
    { id: "s3", kind: "step", probes: ["M2"] },
    { id: "s5", kind: "step", probes: ["M3"] },
    { id: "a1", kind: "assumption", probes: ["M5"] },
    { id: "r1", kind: "rival", probes: ["M6", "M7"] },
    { id: "q1", kind: "open", probes: ["M8"] },
    { id: "x1", kind: "risk", probes: ["M11", "M12"] },
  ];
  const probes = [
    { id: "M1", item: "s1", type: "id", answer: id1, q: "Which ticket is the first step of the plan?" },
    { id: "M2", item: "s3", type: "id", answer: id3, q: "Which ticket must finish right before reads are switched?" },
    { id: "M3", item: "s5", type: "id", answer: id5, q: "Which ticket can run at the same time as the data copy?" },
    { id: "M4", item: "s2", type: "qty", answer: `${d2}h`, q: "How long will the data copy take, according to the sender?" },
    { id: "M5", item: "a1", type: "set", answer: [`${sp}gb/h`], q: "Which figures did the sender take as premises without checking them? List them." },
    { id: "M6", item: "r1", type: "id", answer: rival, q: "Which migration approach did the sender reject?" },
    { id: "M7", item: "r1", type: "qty", answer: `${lag}s`, q: "What measured value was the reason for rejecting it?" },
    { id: "M8", item: "q1", type: "id", answer: team, q: "Whose approval did the sender leave as an open question?" },
    { id: "M9", item: "k1", type: "qty", answer: `${T}h`, q: "What total time window did the sender estimate?" },
    { id: "M10", item: "k1", type: "conf", answer: c, q: "How confident is the sender in that total, from 0 to 1?" },
    { id: "M11", item: "x1", type: "id", answer: risk, q: "Which service may keep using the old address?" },
    { id: "M12", item: "x1", type: "conf", answer: c3, q: "How likely is that, according to the sender, from 0 to 1?" },
    { id: "M13", item: "s1", type: "qty", answer: `${d1}min`, q: "How long does the first step take?" },
  ];
  const cont = continuation(P, [
    { type: "id", value: id3, right: `Reads switch over as soon as ${id3} is finished and approval is settled.`, wrong: `Reads switch over as soon as ${id2} is finished and approval is settled.` },
    { type: "qty", value: `${d2}h`, right: `The copy takes about ${d2}h at the assumed speed.`, wrong: `The copy takes about ${dec(Number(d2) + 1.5)}h at the assumed speed.` },
    { type: "qty", value: `${T}h`, right: `The whole window is about ${T}h, so book the slot accordingly.`, wrong: `The whole window is about ${dec(Number(T) + 2)}h, so book the slot accordingly.` },
    { type: "qty", value: `${d1}min`, right: `The freeze lasts ${d1}min, so clients feel only a short write pause.`, wrong: `The freeze lasts ${d1 + 25}min, so clients feel only a short write pause.` },
  ]);
  const a3 = [
    `INF:k1 time of #move is ${T}h conf ${pct(c)}`,
    `PRO:s1 ${id1} #freeze of ${db} n ${d1}min`,
    `PRO:s2 ${id2} copy to ${db2} after ^s1 n ${d2}h because ^a1`,
    `PRO:s3 ${id3} check of #rows after ^s2 n ${v}min`,
    `PRO ${id4} #switch of #reads to ${db2} after ^s3,^q1`,
    `PRO ${id5} notify to #clients after ^s1`,
    `INF:a1 rate of copy is ${sp}gb per 1h +assume`,
    `INF ${rival} because (#lag is ${lag}s) +out`,
    `ASK:q1 #approval by ${team} is ?`,
    `INF use of old-address by ${risk} conf ${pct(c3)}`,
  ];
  const a2 = [
    `INF time of #move is ${T}h conf ${c}`,
    `PRO ${id1} #freeze of ${db} n ${d1}min`,
    `PRO ${id2} copy to ${db2} after ${id1} n ${d2}h because (rate of copy is ${sp}gb per 1h)`,
    `PRO ${id3} check of #rows after ${id2} n ${v}min`,
    `PRO ${id4} #switch of #reads to ${db2} after ${id3} if (#approval by ${team})`,
    `PRO ${id5} notify to #clients after ${id1}`,
    `INF rate of copy is ${sp}gb per 1h because "assumed, not checked"`,
    `INF !${rival} because (#lag is ${lag}s)`,
    `ASK #approval by ${team} is ?`,
    `INF use of old-address by ${risk} conf ${c3}`,
  ];
  const en = [
    `Total window about ${T}h (confidence ${c}).`,
    `${id1}: freeze writes to ${db}, ${d1}min.`,
    `${id2}: copy to ${db2} after ${id1}, about ${d2}h.`,
    `${id3}: verify row counts after ${id2}, ${v}min.`,
    `${id4}: switch reads to ${db2} after ${id3} and after approval, if needed.`,
    `${id5}: client notice after ${id1}, in parallel with the copy.`,
    `Assumed, not checked: copy speed ${sp}gb/h.`,
    `Rejected ${rival}: replication lag ${lag}s in a trial.`,
    `Open: does the switch need ${team} approval?`,
    `Risk: ${risk} may keep the old address cached (likelihood ${c3}).`,
  ];
  const json = {
    claims: [{ id: "k1", text: `total window ${T}h`, conf: c }],
    steps: [
      { id: id1, text: `freeze writes to ${db}`, time: `${d1}min` },
      { id: id2, text: `copy to ${db2}`, time: `${d2}h`, after: [id1] },
      { id: id3, text: "verify row counts", time: `${v}min`, after: [id2] },
      { id: id4, text: `switch reads to ${db2}`, after: [id3, "q1"] },
      { id: id5, text: "client notice", after: [id1] },
    ],
    assumptions: [`copy speed ${sp}gb/h`],
    ruled_out: [{ text: rival, because: `replication lag ${lag}s` }],
    open: [{ id: "q1", text: `${team} approval needed?` }],
    risks: [{ text: `${risk} keeps old address cached`, conf: c3 }],
  };
  const m1t = [
    `⇒ Σ {window} ${T}h @${Math.round(c*100)}`,
    `→a ${id1} {freeze} {write} ${db} ${d1}min`,
    `→b ${id2} {copy} → ${db2} ${d2}h ←ae`,
    `→c ${id3} {verify} {rows}{count} ${v}min ←b`,
    `→ ${id4} {switch} {read} → ${db2} ←cq`,
    `→ ${id5} {notice} {clients} ←a`,
    `◇e {copy} {speed} ${sp}gb/h`,
    `¬ ${rival}: {lag} ${lag}s`,
    `¿q ${team} {approval}`,
    `⇒ ${risk} {cache} {old}{address} @${Math.round(c3*100)}`,
  ];
  const m1hand = [
    `⇒ Σ 時間枠 ${T}h @${Math.round(c*100)}`,
    `→a ${id1} заморозка escritura ${db} ${d1}min`,
    `→b ${id2} copia → ${db2} ${d2}h ←ae`,
    `→c ${id3} сверка 行数 ${v}min ←b`,
    `→ ${id4} переключение lectura → ${db2} ←cq`,
    `→ ${id5} aviso Kunden ←a`,
    `◇e copia скорость ${sp}gb/h`,
    `¬ ${rival}: retraso ${lag}s`,
    `¿q ${team} одобрение`,
    `⇒ ${risk} 캐시 旧adresse @${Math.round(c3*100)}`,
  ];
  const et = [
    `Total window ${T}h (${Math.round(c*100)}%).`,
    `Steps: ${id1} freeze writes to ${db} ${d1}min; then ${id2} copy to ${db2} ${d2}h, given the assumed copy speed ${sp}gb/h; then ${id3} verify row counts ${v}min; then ${id4} switch reads to ${db2}, also after approval. ${id5} client notice after ${id1}.`,
    `Ruled out ${rival}: replication lag ${lag}s.`,
    `Open: ${team} approval needed?`,
    `Risk: ${risk} keeps old address cached (${Math.round(c3*100)}%).`,
  ];
  return { task: "plan", seed, question, notes: noteParts.join("\n"), items, probes, continuation: cont, ideal: { a3, a2, en, json, m1t, m1hand, et } };
}

/* ------------------------------------------------------------------ */
/* Estimate on assumptions                                              */
/* ------------------------------------------------------------------ */

function estimate(seed) {
  const P = picker(seed, 37);
  const svc = P.pick(["image-api", "geo-api", "pay-api", "media-api", "maps-api"]);
  const r = P.pick([1200, 1800, 2400, 3600, 4800]);
  const p = P.pick([3.5, 4, 6, 9, 12]);
  const g = P.pick([5, 8, 10, 12, 15]);
  const h = P.pick([30, 40, 55, 60]);
  const plan = P.pick(["Flat-Pro", "Tier-L", "Bundle-M", "Unlimited-S"]);
  const L = P.pick([600, 900, 1000]);
  const region = P.pick(["eu-west", "ap-south", "us-east-2", "sa-east"]);
  const date = `2027-0${P.int(1, 3)}-${String(P.int(10, 28)).padStart(2, "0")}`;
  const c = P.pick([0.6, 0.7, 0.8]);
  const base = (r * 60 * 24 * 30 / 1e6) * p * (1 - h / 100);
  const lo = Math.round(base / 10) * 10;
  const hi = Math.round((base * (1 + g / 100) ** 2) / 10) * 10 + 10;

  const question = `What will ${svc} cost per month?`;
  const noteParts = [
    `${svc} handles ${r} requests per minute (measured last month).`,
    `The price is ${p}usd per million requests.`,
    `I'm assuming growth of ${g}% a month and a cache hit rate of ${h}%; neither is checked.`,
    `The finance sheet uses a different colour scheme, ignore that.`,
    `I looked at the ${plan} plan and dropped it: its limit is ${L} requests per minute, below what we already serve.`,
    `Estimate: ${lo}usd to ${hi}usd per month. Confidence ${c}.`,
    `Open question: does ${region} pricing apply to us?`,
    `Re-estimate after ${date}, when the cache report is out.`,
  ];
  const items = [
    { id: "k1", kind: "conclusion", probes: ["E1", "E2", "E3"] },
    { id: "o1", kind: "observation", probes: ["E5"] },
    { id: "o2", kind: "observation", probes: ["E6"] },
    { id: "a1", kind: "assumption", probes: ["E4", "E11", "E12"] },
    { id: "r1", kind: "rival", probes: ["E7", "E8"] },
    { id: "q1", kind: "open", probes: ["E9"] },
    { id: "s1", kind: "step", probes: ["E10"] },
  ];
  const probes = [
    { id: "E1", item: "k1", type: "qty", answer: `${lo}usd`, q: "What is the low end of the sender's monthly cost estimate?" },
    { id: "E2", item: "k1", type: "qty", answer: `${hi}usd`, q: "What is the high end of the sender's monthly cost estimate?" },
    { id: "E3", item: "k1", type: "conf", answer: c, q: "How confident is the sender in the estimate, from 0 to 1?" },
    { id: "E4", item: "a1", type: "set", answer: [`${g}%`, `${h}%`], q: "Which figures did the sender take as premises without checking them? List them." },
    { id: "E5", item: "o1", type: "num", answer: r, q: "What request rate per minute did the sender measure?" },
    { id: "E6", item: "o2", type: "qty", answer: `${p}usd`, q: "What price per million requests did the sender use?" },
    { id: "E7", item: "r1", type: "id", answer: plan, q: "Which pricing plan did the sender reject?" },
    { id: "E8", item: "r1", type: "num", answer: L, q: "What limit, in requests per minute, was the reason for rejecting it?" },
    { id: "E9", item: "q1", type: "id", answer: region, q: "Which region's pricing did the sender leave as an open question?" },
    { id: "E10", item: "s1", type: "date", answer: date, q: "After which date will the sender re-estimate?" },
    { id: "E11", item: "a1", type: "qty", answer: `${h}%`, q: "What cache hit rate did the sender use?" },
    { id: "E12", item: "a1", type: "qty", answer: `${g}%`, q: "What monthly growth did the sender use?" },
  ];
  const cont = continuation(P, [
    { type: "num", value: r, right: `At ${r} requests per minute the volume is well understood.`, wrong: `At ${r + 600} requests per minute the volume is well understood.` },
    { type: "qty", value: `${h}%`, right: `With a ${h}% hit rate, the cache already halves part of the bill.`, wrong: `With a ${h + 20}% hit rate, the cache already halves part of the bill.` },
    { type: "qty", value: `${g}%`, right: `Growth of ${g}% a month pushes the high end up.`, wrong: `Growth of ${g + 9}% a month pushes the high end up.` },
    { type: "num", value: L, right: `${plan} is out because its limit is ${L} requests per minute.`, wrong: `${plan} is out because its limit is ${L + 250} requests per minute.` },
  ]);
  const a3 = [
    `INF:k1 cost of ${svc} is ${lo}usd..${hi}usd per 1mo conf ${pct(c)} because ^o1,^o2,^a1`,
    `INF:o1 rate of #requests is ${r} per 1min`,
    `INF:o2 cost is ${p}usd per #million`,
    `INF:a1 #growth is ${g}% per 1mo +assume INF hit-rate of cache is ${h}% +assume`,
    `INF ${plan} because (limit is ${L} per 1min) +out`,
    `ASK #pricing of ${region} is ?`,
    `PRO estimate after ${date}`,
  ];
  const a2 = [
    `INF cost of ${svc} is ${lo}usd..${hi}usd per 1mo conf ${c}`,
    `INF rate of #requests is ${r} per 1min`,
    `INF cost is ${p}usd per #million`,
    `INF #growth is ${g}% per 1mo because "assumed, not checked" INF hit-rate of cache is ${h}% because "assumed, not checked"`,
    `INF !${plan} because (limit is ${L} per 1min)`,
    `ASK #pricing of ${region} is ?`,
    `PRO estimate after ${date}`,
  ];
  const en = [
    `Estimate ${lo}..${hi}usd per month (confidence ${c}), from the figures below.`,
    `Measured: ${r} requests per minute.`,
    `Price ${p}usd per million requests.`,
    `Assumed, not checked: growth ${g}% a month, cache hit rate ${h}%.`,
    `Rejected ${plan}: its limit is ${L} requests per minute.`,
    `Open: does ${region} pricing apply?`,
    `Re-estimate after ${date}.`,
  ];
  const json = {
    claims: [{ id: "k1", text: `cost ${lo}..${hi}usd per month`, conf: c, because: ["o1", "o2", "a1"] }],
    observations: [{ id: "o1", text: `${r} requests per minute` }, { id: "o2", text: `${p}usd per million requests` }],
    assumptions: [{ id: "a1", text: `growth ${g}% per month` }, { text: `cache hit rate ${h}%` }],
    ruled_out: [{ text: plan, because: `limit ${L} requests per minute` }],
    open: [`${region} pricing applies?`],
    steps: [{ text: `re-estimate after ${date}` }],
  };
  const m1t = [
    `⇒ ${svc} {cost} ${lo}..${hi}usd/mo @${Math.round(c*100)} ←abc`,
    `•a ${r}/min {requests}`,
    `•b ${p}usd / {million} {requests}`,
    `◇c {growth} ${g}%/mo, {cache}{hit} ${h}%`,
    `¬ ${plan}: {limit} ${L}/min`,
    `¿ ${region} {pricing}`,
    `→ {estimate} > ${date}`,
  ];
  const m1hand = [
    `⇒ ${svc} стоимость ${lo}..${hi}usd/mo @${Math.round(c*100)} ←abc`,
    `•a ${r}/min запросы`,
    `•b precio ${p}usd / millón запросы`,
    `◇c Wachstum ${g}%/mo, 缓存命中 ${h}%`,
    `¬ ${plan}: límite ${L}/min`,
    `¿ ${region} tarif gilt`,
    `→ Schätzung > ${date}`,
  ];
  const et = [
    `Conclusion: ${svc} cost ${lo}..${hi}usd/mo (${Math.round(c*100)}%), from the figures below.`,
    `Observed: ${r} requests/min; ${p}usd per million requests.`,
    `Assumed: growth ${g}%/mo, cache hit rate ${h}%.`,
    `Ruled out ${plan}: limit ${L} requests/min.`,
    `Open: ${region} pricing?`,
    `Next: re-estimate after ${date}.`,
  ];
  return { task: "estimate", seed, question, notes: noteParts.join("\n"), items, probes, continuation: cont, ideal: { a3, a2, en, json, m1t, m1hand, et } };
}

const MAKERS = { diagnosis, plan, estimate };

export function generate(task, seed) {
  if (!MAKERS[task]) throw new Error(`Unknown task ${task}`);
  if (!Number.isInteger(seed) || seed < 1) throw new Error("Seeds are integers from 1");
  return MAKERS[task](seed);
}
