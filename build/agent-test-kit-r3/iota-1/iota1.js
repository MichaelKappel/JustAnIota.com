/*!
 * IOTA-1 (ɩ≃1) reference implementation, version 1.0.0-alpha.2
 * JustAnIota.com — https://justaniota.com/en-us/specification/iota-1/
 *
 * One file, no dependencies. Browsers: window.IOTA1. Node: require("./iota1.js")
 * or run it as a command line (node iota1.js help).
 *
 * Unpublished candidate 1.0.0-alpha.3.c1 behind a version switch: pass
 * { version: IOTA1.CANDIDATE } to parseLine, normalizeEnvelope, toLine, validate,
 * gloss or createSession. Without it every function behaves as 1.0.0-alpha.2.
 */
(function (root, factory) {
  "use strict";
  const api = factory();
  if (typeof module === "object" && module.exports) {
    module.exports = api;
    if (typeof require === "function" && require.main === module) {
      process.exitCode = api.cli(process.argv.slice(2));
    }
  } else {
    root.IOTA1 = api;
  }
})(typeof globalThis !== "undefined" ? globalThis : this, function () {
  "use strict";

  /* ------------------------------------------------------------------ */
  /* Grammar constants                                                   */
  /* ------------------------------------------------------------------ */

  const VERSION = "1.0.0-alpha.2";
  // Unpublished candidate, only active when a caller asks for it by version.
  const CANDIDATE = "1.0.0-alpha.3.c1";
  const VERSIONS = [VERSION, CANDIDATE];
  // Candidate additions: statement labels (ACT:label), ^label citations anywhere in a
  // message, the flags +assume and +out, confidence on any value (value~80%), and conf
  // limited to 0..1 or 0..100%.
  const CANDIDATE_CONCEPTS = [
    { code: "assume", kind: "flag", en: "assumed, not checked", zh: "假设，未核实", gloss: "Taken as a premise without checking it." },
    { code: "out", kind: "flag", en: "ruled out", zh: "已排除", gloss: "Considered and ruled out; the reason goes in because." }
  ];
  const CANDIDATE_WARNINGS = [
    { code: "unresolved_ref", en: "unresolved reference", zh: "未解析的引用", gloss: "A ^reference matches no label in the message; outside a session it may point to an earlier message." }
  ];
  let CAND = false;
  const MARKER = "ɩ1"; // ɩ1
  const ACTS = ["HI", "ASK", "REQ", "INF", "PRO", "ACC", "REJ", "ACK", "DONE", "ERR", "CAN", "DEF", "BYE"];
  const ROLES = ["of", "is", "by", "to", "from", "in", "at", "with", "via", "as", "for", "about", "if", "because", "before", "after", "due", "eta", "n", "max", "min", "per", "prog", "pri", "conf"];
  const META = ["id", "re", "from", "to", "t", "v", "reg", "lvl", "dg", "tp", "hop"];
  const LEVELS = ["line", "json", "text"];
  const LIMITS = { lineBytes: 4096, statements: 32, depth: 4, listItems: 256 };
  const ROLE_SET = new Set(ROLES);
  const ACT_SET = new Set(ACTS);
  const STATEMENT_KEYS = new Set(["act", "head", "neg", "obj", "ext", "flags"].concat(ROLES));
  const FRAME_KEYS = new Set(["head", "neg", "obj", "ext", "flags"].concat(ROLES));
  const TYPED = ["text", "id", "alias", "ref", "qty", "time", "range"];

  const RX = {
    concept: /^[a-z][a-z0-9_]*$/,
    ext: /^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/,
    idBody: /^[A-Za-z0-9](?:[A-Za-z0-9_:\/@-]|\.(?!\.))*$/,
    bareId: /^[A-Za-z](?:[A-Za-z0-9_:\/@-]|\.(?!\.))*$/,
    aliasBody: /^[a-z][a-z0-9_]*$/,
    refBody: /^[A-Za-z0-9][A-Za-z0-9._-]{0,63}$/,
    number: /^-?(?:0|[1-9][0-9]*)(?:\.[0-9]+)?$/,
    qty: /^(-?(?:0|[1-9][0-9]*)(?:\.[0-9]+)?)([a-z]+|%)$/,
    date: /^(\d{4})-(\d{2})-(\d{2})$/,
    datetime: /^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})(?::(\d{2})(?:\.\d{1,9})?)?(Z|[+-](\d{2}):(\d{2}))?$/,
    time: /^(\d{2}):(\d{2})(?::(\d{2}))?(Z|[+-](\d{2}):(\d{2}))?$/,
    key: /^[a-z][a-z0-9_]*$/,
    label: /^[A-Za-z0-9][A-Za-z0-9_-]{0,31}$/,
    msgId: /^[A-Za-z0-9][A-Za-z0-9._-]{0,63}$/,
    party: /^[A-Za-z0-9][A-Za-z0-9._:@\/-]{0,127}$/,
    regItem: /^[a-z][a-z0-9_]*@[1-9][0-9]*$/,
    semver: /^(0|[1-9]\d*)\.(0|[1-9]\d*)\.(0|[1-9]\d*)(?:-[0-9A-Za-z.-]+)?$/,
    tp: /^[0-9a-f]{2}-[0-9a-f]{32}-[0-9a-f]{16}-[0-9a-f]{2}$/,
    reason: /^[a-z][a-z0-9_]*$/,
    hop: /^(0|[1-9][0-9]{0,2})$/,
    hidden: /[­؜᠎​-‏‪-‮⁠-⁤⁦-⁩﻿]/,
    pua: /[-]|[\uDB80-\uDBFF][\uDC00-\uDFFF]/
  };

  class IotaError extends Error {
    constructor(code, message, at) {
      super(message);
      this.name = "IotaError";
      this.code = code;
      this.at = at;
    }
  }

  function fail(code, message, at) {
    throw new IotaError(code, message, at);
  }

  /* ------------------------------------------------------------------ */
  /* Small helpers                                                       */
  /* ------------------------------------------------------------------ */

  const encoder = typeof TextEncoder !== "undefined" ? new TextEncoder() : null;

  function utf8(text) {
    if (encoder) {
      return encoder.encode(text);
    }
    return Uint8Array.from(Buffer.from(text, "utf8"));
  }

  function utf8Length(text) {
    return utf8(text).length;
  }

  function isPlainObject(value) {
    return value !== null && typeof value === "object" && !Array.isArray(value);
  }

  function clone(value) {
    return value === undefined ? undefined : JSON.parse(JSON.stringify(value));
  }

  function daysIn(year, month) {
    return [31, (year % 4 === 0 && year % 100 !== 0) || year % 400 === 0 ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31][month - 1];
  }

  function checkZone(sign, hh, mm, word, at) {
    if (sign && (Number(hh) > 23 || Number(mm) > 59)) {
      fail("bad_literal", `Bad time zone offset in "${word}".`, at);
    }
  }

  function checkTimeLiteral(word, at) {
    let m = RX.date.exec(word);
    if (m) {
      const y = Number(m[1]), mo = Number(m[2]), d = Number(m[3]);
      if (mo < 1 || mo > 12 || d < 1 || d > daysIn(y, mo)) {
        fail("bad_literal", `"${word}" is not a real date.`, at);
      }
      return true;
    }
    m = RX.datetime.exec(word);
    if (m) {
      const y = Number(m[1]), mo = Number(m[2]), d = Number(m[3]);
      if (mo < 1 || mo > 12 || d < 1 || d > daysIn(y, mo) || Number(m[4]) > 23 || Number(m[5]) > 59 || (m[6] !== undefined && Number(m[6]) > 60)) {
        fail("bad_literal", `"${word}" is not a real date-time.`, at);
      }
      checkZone(m[7] && m[7] !== "Z", m[8], m[9], word, at);
      return true;
    }
    m = RX.time.exec(word);
    if (m) {
      if (Number(m[1]) > 23 || Number(m[2]) > 59 || (m[3] !== undefined && Number(m[3]) > 60)) {
        fail("bad_literal", `"${word}" is not a real time.`, at);
      }
      checkZone(m[4] && m[4] !== "Z", m[5], m[6], word, at);
      return true;
    }
    return false;
  }

  function timeHasZone(word) {
    return RX.date.test(word) || /(Z|[+-]\d{2}:\d{2})$/.test(word);
  }

  function canonicalNumber(lexeme) {
    return RX.number.test(lexeme) && String(Number(lexeme)) === lexeme;
  }

  function numberText(n, at) {
    if (typeof n !== "number" || !isFinite(n)) {
      fail("bad_number", "Numbers must be finite.", at);
    }
    const text = String(n);
    if (!canonicalNumber(text)) {
      fail("bad_number", `${text} cannot be written as a plain decimal; use a text literal.`, at);
    }
    return text;
  }

  /* ------------------------------------------------------------------ */
  /* L0 line parser                                                      */
  /* ------------------------------------------------------------------ */

  const STOP = new Set([" ", "\t", "(", ")", "\"", ";", "|", ",", "="]);

  function Parser(text) {
    this.s = text;
    this.i = 0;
    this.marker = false;
  }

  Parser.prototype = {
    end() {
      return this.i >= this.s.length;
    },
    ws() {
      const start = this.i;
      while (this.s[this.i] === " " || this.s[this.i] === "\t") {
        this.i++;
      }
      return this.i - start;
    },
    bare() {
      const start = this.i;
      while (this.i < this.s.length && !STOP.has(this.s[this.i]) && !(CAND && this.s[this.i] === "~")) {
        this.i++;
      }
      return this.s.slice(start, this.i);
    },
    atBoundary() {
      return this.end() || this.s[this.i] === "|" || this.peekAct();
    },
    peekAct() {
      const save = this.i;
      const word = this.bare();
      this.i = save;
      return ACT_SET.has(word) || (CAND && labeledAct(word) !== null);
    },
    message() {
      this.ws();
      if (this.s.startsWith(MARKER, this.i) && (this.s.length === this.i + MARKER.length || this.s[this.i + MARKER.length] === " " || this.s[this.i + MARKER.length] === "\t")) {
        this.marker = true;
        this.i += MARKER.length;
      }
      const env = { iota: 1, msg: [] };
      for (;;) {
        this.ws();
        env.msg.push(this.statement());
        if (env.msg.length > LIMITS.statements) {
          fail("too_big", `More than ${LIMITS.statements} statements.`, this.i);
        }
        this.ws();
        if (this.end()) {
          break;
        }
        const c = this.s[this.i];
        if (c === "|") {
          this.i++;
          Object.assign(env, this.meta());
          break;
        }
        if (c === ";") {
          fail("bad_syntax", "Statements are separated by their act word; remove \";\".", this.i);
        }
        if (!this.peekAct()) {
          fail("bad_syntax", `Unexpected "${c}".`, this.i);
        }
      }
      return env;
    },
    statement() {
      const at = this.i;
      const word = this.bare();
      if (!word) {
        fail("bad_syntax", this.end() ? "Expected a statement." : `Unexpected "${this.s[this.i]}"; a statement starts with an act such as REQ, ASK or INF.`, at);
      }
      const labeled = CAND ? labeledAct(word) : null;
      if (labeled) {
        if (!RX.label.test(labeled.label)) {
          fail("bad_literal", `"${labeled.label}" is not a valid label (letters, digits, _ and -, at most 32).`, at);
        }
        const stmt = { act: labeled.act, label: labeled.label };
        this.ws();
        if (this.atBoundary()) {
          return stmt;
        }
        return Object.assign(stmt, this.frame(0, false));
      }
      if (!ACT_SET.has(word)) {
        if (/^[A-Z]+$/.test(word)) {
          fail("unknown_act", `"${word}" is not an act. Acts: ${ACTS.join(" ")}.`, at);
        }
        if (/1$/.test(word) && at === 0) {
          fail("bad_syntax", `The only line marker is ${MARKER} (U+0269 then 1).`, at);
        }
        fail("bad_syntax", `A statement starts with an act such as REQ, ASK or INF, not "${word}".`, at);
      }
      const stmt = { act: word };
      this.ws();
      if (this.atBoundary()) {
        return stmt;
      }
      return Object.assign(stmt, this.frame(0, false));
    },
    frame(depth, nested) {
      if (depth > LIMITS.depth) {
        fail("too_big", `Frames nest more than ${LIMITS.depth} deep.`, this.i);
      }
      const f = {};
      let state = 0; // 0: head next, 1: object next, 2: roles only
      for (;;) {
        this.ws();
        if (this.end() || this.s[this.i] === "|" || this.peekAct()) {
          if (nested) {
            fail("bad_syntax", "Missing \")\".", this.i);
          }
          break;
        }
        if (this.s[this.i] === ";") {
          fail("bad_syntax", "Statements are separated by their act word; remove \";\".", this.i);
        }
        const c = this.s[this.i];
        const at = this.i;
        if (c === ")") {
          if (!nested) {
            fail("bad_syntax", "Unexpected \")\".", at);
          }
          break;
        }
        if (c === "+") {
          this.i++;
          const flag = this.bare();
          if (!RX.concept.test(flag) && !RX.ext.test(flag)) {
            fail("bad_syntax", `"+${flag}" is not a flag; flags are +code.`, at);
          }
          f.flags = f.flags || [];
          if (f.flags.indexOf(flag) !== -1) {
            fail("duplicate_key", `Flag +${flag} appears twice.`, at);
          }
          f.flags.push(flag);
          continue;
        }
        if (c === "!") {
          if (state !== 0) {
            fail("bad_syntax", "\"!\" may only come before the head.", at);
          }
          this.i++;
          f.neg = true;
          f.head = this.head(depth, at);
          state = 1;
          continue;
        }
        const word = this.bare();
        if (word && ROLE_SET.has(word)) {
          if (this.s[this.i] === "=") {
            fail("reserved_key", `"${word}" is a role word: write "${word} value", not "${word}=value".`, at);
          }
          if (Object.prototype.hasOwnProperty.call(f, word)) {
            fail("duplicate_key", `Role "${word}" appears twice.`, at);
          }
          if (!this.ws() || this.atBoundary() || this.s[this.i] === ")") {
            fail("missing_part", `Role "${word}" needs a value.`, at);
          }
          f[word] = this.value(depth);
          state = 2;
          continue;
        }
        if (word && this.s[this.i] === "=") {
          if (!RX.key.test(word)) {
            fail("bad_syntax", `"${word}" is not a valid key.`, at);
          }
          this.i++;
          f.ext = f.ext || {};
          if (Object.prototype.hasOwnProperty.call(f.ext, word)) {
            fail("duplicate_key", `Key "${word}" appears twice.`, at);
          }
          f.ext[word] = this.value(depth);
          state = 2;
          continue;
        }
        this.i = at;
        if (state === 0) {
          f.head = this.head(depth, at);
          state = 1;
        } else if (state === 1) {
          f.obj = this.value(depth);
          state = 2;
        } else {
          fail("bad_syntax", "Unexpected value; after the object use \"role value\", \"key=value\" or \"+flag\".", at);
        }
      }
      if (nested && !Object.prototype.hasOwnProperty.call(f, "head")) {
        fail("missing_part", "A nested frame needs a head.", this.i);
      }
      return f;
    },
    head(depth, at) {
      const v = this.item(depth);
      if (this.s[this.i] === ",") {
        fail("bad_syntax", "A head cannot be a list.", at);
      }
      checkHead(v, at);
      return v;
    },
    value(depth) {
      const first = this.item(depth);
      if (this.s[this.i] !== ",") {
        return first;
      }
      const list = [first];
      while (this.s[this.i] === ",") {
        this.i++;
        list.push(this.item(depth));
        if (list.length > LIMITS.listItems) {
          fail("too_big", `A list holds more than ${LIMITS.listItems} items.`, this.i);
        }
      }
      return list;
    },
    item(depth) {
      const v = this.plainItem(depth);
      if (!CAND || this.s[this.i] !== "~") {
        return v;
      }
      const at = this.i;
      this.i++;
      const word = this.bare();
      if (v === null || (isPlainObject(v) && "conf" in v)) {
        fail("bad_literal", "\"~\" follows a value, not \"?\".", at);
      }
      return { value: v, conf: confLiteral(word ? classify(word, at + 1) : undefined, at) };
    },
    plainItem(depth) {
      const at = this.i;
      const c = this.s[at];
      if (c === undefined) {
        fail("missing_part", "Expected a value.", at);
      }
      if (c === "\"") {
        return { text: this.string() };
      }
      if (c === "(") {
        this.i++;
        const f = this.frame(depth + 1, true);
        this.i++; // ")"
        return f;
      }
      const word = this.bare();
      if (!word) {
        fail("bad_syntax", `Unexpected "${c}".`, at);
      }
      return classify(word, at);
    },
    string() {
      const start = this.i;
      this.i++;
      while (this.i < this.s.length) {
        const c = this.s[this.i];
        if (c === "\\") {
          this.i += 2;
          continue;
        }
        if (c === "\"") {
          this.i++;
          const raw = this.s.slice(start, this.i);
          try {
            return JSON.parse(raw);
          } catch (e) {
            fail("bad_literal", "Malformed text literal; text uses JSON string rules.", start);
          }
        }
        this.i++;
      }
      fail("bad_literal", "Unterminated text literal.", start);
    },
    meta() {
      const meta = {};
      let count = 0;
      for (;;) {
        this.ws();
        if (this.end()) {
          break;
        }
        const at = this.i;
        while (this.i < this.s.length && this.s[this.i] !== " " && this.s[this.i] !== "\t") {
          this.i++;
        }
        const token = this.s.slice(at, this.i);
        const eq = token.indexOf("=");
        if (eq < 1) {
          fail("bad_meta", `Header fields are key=value, not "${token}".`, at);
        }
        const key = token.slice(0, eq);
        if (Object.prototype.hasOwnProperty.call(meta, key)) {
          fail("duplicate_key", `Header field "${key}" appears twice.`, at);
        }
        meta[key] = metaFromText(key, token.slice(eq + 1), at);
        count++;
      }
      if (!count) {
        fail("bad_meta", "\"|\" must be followed by at least one key=value field.", this.i);
      }
      return meta;
    }
  };

  /** Candidate: "INF:c1" is the act INF with the label c1. */
  function labeledAct(word) {
    const k = word.indexOf(":");
    if (k < 1 || !ACT_SET.has(word.slice(0, k))) {
      return null;
    }
    return { act: word.slice(0, k), label: word.slice(k + 1) };
  }

  /** Candidate: a confidence is a number from 0 to 1 or a percentage from 0% to 100%. */
  function confLiteral(v, at) {
    if (typeof v === "number" && v >= 0 && v <= 1) {
      return v;
    }
    if (isPlainObject(v) && v.unit === "%" && typeof v.qty === "number" && v.qty >= 0 && v.qty <= 100) {
      return { qty: v.qty, unit: "%" };
    }
    return fail("bad_literal", "A confidence is a number from 0 to 1 or a percentage from 0% to 100%.", at);
  }

  function confText(c) {
    return typeof c === "number" ? numberText(c) : numberText(c.qty) + "%";
  }

  function classify(word, at) {
    if (word === "?") {
      return null;
    }
    if (word === "true") {
      return true;
    }
    if (word === "false") {
      return false;
    }
    if (ROLE_SET.has(word)) {
      fail("bad_syntax", `"${word}" is a role word and cannot be a value.`, at);
    }
    const dots = word.indexOf("..");
    if (dots > 0) {
      return { range: checkRange([classify(word.slice(0, dots), at), classify(word.slice(dots + 2), at)], word, at) };
    }
    if (RX.concept.test(word) || RX.ext.test(word)) {
      return word;
    }
    const sigil = word[0];
    if (sigil === "#") {
      return RX.idBody.test(word.slice(1)) ? { id: word.slice(1) } : fail("bad_literal", `"${word}" is not a valid #identifier.`, at);
    }
    if (sigil === "$") {
      return RX.aliasBody.test(word.slice(1)) ? { alias: word.slice(1) } : fail("bad_literal", `"${word}" is not a valid $alias.`, at);
    }
    if (sigil === "^") {
      return RX.refBody.test(word.slice(1)) ? { ref: word.slice(1) } : fail("bad_literal", `"${word}" is not a valid ^reference.`, at);
    }
    if (RX.number.test(word)) {
      if (!canonicalNumber(word)) {
        fail("bad_number", `"${word}" is not a canonical number (no trailing zeros, no -0, at most 15 significant digits).`, at);
      }
      return Number(word);
    }
    const q = RX.qty.exec(word);
    if (q) {
      if (!canonicalNumber(q[1])) {
        fail("bad_number", `"${q[1]}" in "${word}" is not a canonical number.`, at);
      }
      return { qty: Number(q[1]), unit: q[2] };
    }
    if (checkTimeLiteral(word, at)) {
      return { time: word };
    }
    if (RX.bareId.test(word) && !ACT_SET.has(word)) {
      return { id: word };
    }
    if (/^-?\d+(?:\.\d+)?[eE][+-]?\d+$/.test(word)) {
      fail("bad_number", `"${word}" uses an exponent; write a plain decimal or a text literal.`, at);
    }
    if (/^-?\d/.test(word)) {
      fail(/[A-Za-z]/.test(word) ? "bad_literal" : "bad_number", `"${word}" is not a valid number, quantity or time.`, at);
    }
    fail("bad_literal", `"${word}" is not a value. Use a registry code, an identifier, "text", a number, a quantity, a date or time, a range, $alias, ^ref or ?.`, at);
  }

  function rangeKind(v) {
    if (typeof v === "number") {
      return "number";
    }
    if (isPlainObject(v) && "qty" in v) {
      return "qty:" + v.unit;
    }
    if (isPlainObject(v) && "time" in v) {
      return RX.date.test(v.time) ? "date" : RX.time.test(v.time) ? "clock" : "datetime";
    }
    return null;
  }

  /** a..b: numbers, same-unit quantities, dates, date-times or times; a date-time may end at a time on the same day. */
  function checkRange(pair, word, at) {
    const a = rangeKind(pair[0]);
    const b = rangeKind(pair[1]);
    const ok = a && b && (a === b || (a === "datetime" && b === "clock"));
    if (!ok) {
      fail("bad_literal", `"${word}" is not a range: both ends must be numbers, quantities with the same unit, dates, date-times or times.`, at);
    }
    if ((a === "number" || a.indexOf("qty:") === 0) && (a === "number" ? pair[0] : pair[0].qty) > (b === "number" ? pair[1] : pair[1].qty)) {
      fail("bad_literal", `"${word}" starts after it ends.`, at);
    }
    return pair;
  }

  /** How an identifier is written: bare when it cannot be read as anything else. */
  function idText(id) {
    if (RX.bareId.test(id) && !ACT_SET.has(id) && !ROLE_SET.has(id) && id !== "true" && id !== "false" && !RX.concept.test(id) && !RX.ext.test(id)) {
      return id;
    }
    return "#" + id;
  }

  function checkHead(v, at) {
    const ok = typeof v === "string" || (isPlainObject(v) && ("text" in v || "id" in v || "alias" in v || "ref" in v));
    if (!ok) {
      fail("bad_syntax", "A head is a registry code, \"text\", #id, $alias or ^ref.", at);
    }
  }

  function metaFromText(key, raw, at) {
    switch (key) {
      case "id":
      case "re":
        return RX.msgId.test(raw) ? raw : fail("bad_meta", `${key}= takes a message id (letters, digits, . _ -).`, at);
      case "from":
      case "to":
        return RX.party.test(raw) ? raw : fail("bad_meta", `${key}= takes a party name.`, at);
      case "t": {
        const m = RX.datetime.exec(raw);
        if (!m || !m[7]) {
          fail("bad_meta", "t= takes an RFC 3339 date-time with a zone.", at);
        }
        checkTimeLiteral(raw, at);
        return raw;
      }
      case "v":
        return RX.semver.test(raw) ? raw : fail("bad_meta", "v= takes a version such as 1.0.0-alpha.2.", at);
      case "reg": {
        const items = raw.split(",");
        if (!items.every((r) => RX.regItem.test(r)) || new Set(items).size !== items.length) {
          fail("bad_meta", "reg= takes registries as name@version, comma separated.", at);
        }
        return items;
      }
      case "lvl": {
        const items = raw.split(",");
        if (!items.every((l) => LEVELS.indexOf(l) !== -1) || new Set(items).size !== items.length) {
          fail("bad_meta", "lvl= takes line, json and/or text, comma separated.", at);
        }
        return items;
      }
      case "dg":
        return RX.reason.test(raw) ? raw : fail("bad_meta", "dg= takes a reason code.", at);
      case "tp":
        return RX.tp.test(raw) ? raw : fail("bad_meta", "tp= takes a W3C traceparent.", at);
      case "hop":
        if (!RX.hop.test(raw) || Number(raw) > 255) {
          fail("bad_meta", "hop= takes an integer from 0 to 255.", at);
        }
        return Number(raw);
      default:
        fail("bad_meta", `Unknown header field "${key}". Fields: ${META.join(" ")}.`, at);
    }
  }

  function checkVersion(version) {
    if (VERSIONS.indexOf(version) === -1) {
      fail("bad_version", `Unknown IOTA-1 version ${version}; this implementation knows ${VERSIONS.join(" and ")}.`);
    }
  }

  /** Run fn with the grammar of the given version (default 1.0.0-alpha.2). */
  function inMode(version, fn) {
    const v = version || VERSION;
    checkVersion(v);
    const prev = CAND;
    CAND = v === CANDIDATE;
    try {
      return fn();
    } finally {
      CAND = prev;
    }
  }

  /**
   * Parse an L0 line into a normalized L1 envelope.
   * Returns { envelope, marker, warnings }; throws IotaError.
   */
  function parseLine(input) {
    if (typeof input !== "string") {
      fail("bad_syntax", "A line is a string.", 0);
    }
    let text = input.replace(/[\r\n]+$/, "");
    if (/[\r\n]/.test(text)) {
      fail("bad_syntax", "One message per line.", text.search(/[\r\n]/));
    }
    const warnings = [];
    const nfc = text.normalize("NFC");
    if (nfc !== text) {
      warnings.push(issue("warning", "not_nfc", "The line was not NFC; it was normalized."));
      text = nfc;
    }
    if (utf8Length(text) > LIMITS.lineBytes) {
      fail("too_big", `A line holds at most ${LIMITS.lineBytes} bytes.`, 0);
    }
    const p = new Parser(text);
    const env = p.message();
    return { envelope: normalizeEnvelope(env), marker: p.marker, warnings };
  }

  /* ------------------------------------------------------------------ */
  /* L1 envelope: structure check and normalization                      */
  /* ------------------------------------------------------------------ */

  function normalizeValue(v, path, depth) {
    if (v === null || typeof v === "boolean") {
      return v;
    }
    if (typeof v === "number") {
      numberText(v, path);
      return v;
    }
    if (typeof v === "string") {
      if (ROLE_SET.has(v)) {
        fail("bad_syntax", `${path}: "${v}" is a role word, not a value.`, path);
      }
      if (v === "true" || v === "false" || !(RX.concept.test(v) || RX.ext.test(v))) {
        fail("bad_literal", `${path}: a bare string must be a registry code; wrap other text as {"text": ...}.`, path);
      }
      return v;
    }
    if (Array.isArray(v)) {
      if (v.length < 2) {
        fail("bad_syntax", `${path}: a list has at least two items.`, path);
      }
      if (v.length > LIMITS.listItems) {
        fail("too_big", `${path}: a list holds at most ${LIMITS.listItems} items.`, path);
      }
      return v.map((x, i) => {
        if (Array.isArray(x)) {
          fail("bad_syntax", `${path}[${i}]: lists do not nest.`, path);
        }
        return normalizeValue(x, `${path}[${i}]`, depth);
      });
    }
    if (!isPlainObject(v)) {
      fail("bad_syntax", `${path}: unsupported value.`, path);
    }
    if (Object.prototype.hasOwnProperty.call(v, "head")) {
      return normalizeFrame(v, path, depth + 1, false);
    }
    if (CAND && Object.prototype.hasOwnProperty.call(v, "value")) {
      if (Object.keys(v).length !== 2 || !("conf" in v)) {
        fail("bad_syntax", `${path}: a value with a confidence is {"value": ..., "conf": ...}.`, path);
      }
      if (v.value === null || Array.isArray(v.value) || (isPlainObject(v.value) && "value" in v.value)) {
        fail("bad_literal", `${path}: a confidence belongs to one value, not to ?, a list or another confidence.`, path);
      }
      return { value: normalizeValue(v.value, `${path}.value`, depth), conf: confLiteral(normalizeValue(v.conf, `${path}.conf`, depth), path) };
    }
    const keys = Object.keys(v);
    const kind = TYPED.find((k) => Object.prototype.hasOwnProperty.call(v, k));
    if (!kind || (kind === "qty" ? keys.length !== 2 || !("unit" in v) : keys.length !== 1)) {
      fail("bad_syntax", `${path}: unknown value object ${JSON.stringify(v)}.`, path);
    }
    const x = v[kind];
    switch (kind) {
      case "text":
        if (typeof x !== "string") {
          fail("bad_literal", `${path}: text must be a string.`, path);
        }
        return { text: x.normalize("NFC") };
      case "id":
        return typeof x === "string" && RX.idBody.test(x) ? { id: x } : fail("bad_literal", `${path}: bad id.`, path);
      case "alias":
        return typeof x === "string" && RX.aliasBody.test(x) ? { alias: x } : fail("bad_literal", `${path}: bad alias.`, path);
      case "ref":
        return typeof x === "string" && RX.refBody.test(x) ? { ref: x } : fail("bad_literal", `${path}: bad reference.`, path);
      case "qty":
        numberText(x, path);
        if (typeof v.unit !== "string" || !/^([a-z]+|%)$/.test(v.unit)) {
          fail("bad_literal", `${path}: bad unit.`, path);
        }
        return { qty: x, unit: v.unit };
      case "time":
        if (typeof x !== "string" || !checkTimeLiteral(x, path)) {
          fail("bad_literal", `${path}: bad date or time.`, path);
        }
        return { time: x };
      case "range": {
        if (!Array.isArray(x) || x.length !== 2) {
          fail("bad_literal", `${path}: a range is [start, end].`, path);
        }
        const pair = x.map((e, i) => normalizeValue(e, `${path}.range[${i}]`, depth));
        return { range: checkRange(pair, JSON.stringify(x), path) };
      }
    }
    return v;
  }

  function normalizeFrame(f, path, depth, isStatement) {
    if (depth > LIMITS.depth + 1) {
      fail("too_big", `${path}: frames nest more than ${LIMITS.depth} deep.`, path);
    }
    const allowed = isStatement ? STATEMENT_KEYS : FRAME_KEYS;
    const out = {};
    Object.keys(f).forEach((k) => {
      if (!allowed.has(k) && !(CAND && isStatement && k === "label")) {
        fail("bad_syntax", `${path}: unknown field "${k}".`, path);
      }
    });
    if (isStatement) {
      if (!ACT_SET.has(f.act)) {
        fail(typeof f.act === "string" && /^[A-Z]+$/.test(f.act) ? "unknown_act" : "bad_syntax", `${path}: act must be one of ${ACTS.join(" ")}.`, path);
      }
      out.act = f.act;
      if (Object.prototype.hasOwnProperty.call(f, "label")) {
        if (typeof f.label !== "string" || !RX.label.test(f.label)) {
          fail("bad_literal", `${path}.label: letters, digits, _ and -, at most 32.`, path);
        }
        out.label = f.label;
      }
    } else if (!Object.prototype.hasOwnProperty.call(f, "head")) {
      fail("missing_part", `${path}: a nested frame needs a head.`, path);
    }
    if (Object.prototype.hasOwnProperty.call(f, "head")) {
      const head = normalizeValue(f.head, `${path}.head`, depth);
      checkHead(head, `${path}.head`);
      out.head = head;
    }
    if (Object.prototype.hasOwnProperty.call(f, "neg")) {
      if (f.neg !== true || !("head" in out)) {
        fail("bad_syntax", `${path}: neg is true or absent, and needs a head.`, path);
      }
      out.neg = true;
    }
    if (Object.prototype.hasOwnProperty.call(f, "obj")) {
      if (!("head" in out)) {
        fail("bad_syntax", `${path}: an object needs a head.`, path);
      }
      out.obj = normalizeValue(f.obj, `${path}.obj`, depth);
    }
    ROLES.forEach((r) => {
      if (Object.prototype.hasOwnProperty.call(f, r)) {
        out[r] = normalizeValue(f[r], `${path}.${r}`, depth);
      }
    });
    if (CAND && "conf" in out) {
      confLiteral(out.conf, `${path}.conf`);
    }
    if (Object.prototype.hasOwnProperty.call(f, "ext")) {
      if (!isPlainObject(f.ext) || !Object.keys(f.ext).length) {
        fail("bad_syntax", `${path}.ext: an object with at least one key.`, path);
      }
      out.ext = {};
      Object.keys(f.ext).sort().forEach((k) => {
        if (ROLE_SET.has(k)) {
          fail("reserved_key", `${path}.ext: "${k}" is a role word.`, path);
        }
        if (!RX.key.test(k)) {
          fail("bad_syntax", `${path}.ext: bad key "${k}".`, path);
        }
        out.ext[k] = normalizeValue(f.ext[k], `${path}.ext.${k}`, depth);
      });
    }
    if (Object.prototype.hasOwnProperty.call(f, "flags")) {
      if (!Array.isArray(f.flags) || !f.flags.length) {
        fail("bad_syntax", `${path}.flags: a non-empty list.`, path);
      }
      f.flags.forEach((x) => {
        if (typeof x !== "string" || !(RX.concept.test(x) || RX.ext.test(x))) {
          fail("bad_syntax", `${path}.flags: flags are codes.`, path);
        }
      });
      if (new Set(f.flags).size !== f.flags.length) {
        fail("duplicate_key", `${path}.flags: a flag appears twice.`, path);
      }
      out.flags = f.flags.slice().sort();
    }
    return out;
  }

  function normalizeMeta(key, v, path) {
    if (key === "reg" || key === "lvl") {
      if (!Array.isArray(v) || !v.length) {
        fail("bad_meta", `${path}: a non-empty list.`, path);
      }
      return metaFromText(key, v.join(","), path);
    }
    if (key === "hop") {
      if (typeof v !== "number" || !Number.isInteger(v)) {
        fail("bad_meta", `${path}: an integer.`, path);
      }
      return metaFromText(key, String(v), path);
    }
    if (typeof v !== "string") {
      fail("bad_meta", `${path}: a string.`, path);
    }
    return metaFromText(key, v, path);
  }

  /**
   * Check and normalize an L1 envelope (object or JSON text). Throws IotaError.
   */
  function normalizeEnvelope(input) {
    let env = input;
    if (typeof env === "string") {
      try {
        env = JSON.parse(env);
      } catch (e) {
        fail("bad_syntax", "Not valid JSON.", 0);
      }
    }
    if (!isPlainObject(env)) {
      fail("bad_syntax", "An envelope is a JSON object.", "$");
    }
    if (env.iota !== 1) {
      fail("bad_syntax", "An envelope has \"iota\": 1.", "$.iota");
    }
    Object.keys(env).forEach((k) => {
      if (k !== "iota" && k !== "msg" && META.indexOf(k) === -1) {
        fail(k.length && RX.key.test(k) ? "bad_meta" : "bad_syntax", `Unknown envelope field "${k}".`, "$");
      }
    });
    if (!Array.isArray(env.msg) || !env.msg.length) {
      fail("missing_part", "An envelope has a non-empty msg list.", "$.msg");
    }
    if (env.msg.length > LIMITS.statements) {
      fail("too_big", `More than ${LIMITS.statements} statements.`, "$.msg");
    }
    const out = { iota: 1, msg: env.msg.map((s, i) => {
      if (!isPlainObject(s)) {
        fail("bad_syntax", `$.msg[${i}]: a statement is an object.`, `$.msg[${i}]`);
      }
      return normalizeFrame(s, `$.msg[${i}]`, 0, true);
    }) };
    META.forEach((k) => {
      if (Object.prototype.hasOwnProperty.call(env, k)) {
        out[k] = normalizeMeta(k, env[k], `$.${k}`);
      }
    });
    return out;
  }

  /* ------------------------------------------------------------------ */
  /* Canonical L0 serialization                                          */
  /* ------------------------------------------------------------------ */

  function valueText(v, map) {
    if (v === null) {
      return "?";
    }
    if (typeof v === "boolean") {
      return v ? "true" : "false";
    }
    if (typeof v === "number") {
      return numberText(v);
    }
    if (typeof v === "string") {
      return map ? map(v) : v;
    }
    if (Array.isArray(v)) {
      return v.map((x) => valueText(x, map)).join(",");
    }
    if ("head" in v) {
      return "(" + frameText(v, map) + ")";
    }
    if ("value" in v && "conf" in v) {
      return valueText(v.value, map) + "~" + confText(v.conf);
    }
    if ("text" in v) {
      return JSON.stringify(v.text);
    }
    if ("id" in v) {
      return idText(v.id);
    }
    if ("alias" in v) {
      return "$" + v.alias;
    }
    if ("ref" in v) {
      return "^" + v.ref;
    }
    if ("qty" in v) {
      return numberText(v.qty) + v.unit;
    }
    if ("range" in v) {
      return valueText(v.range[0]) + ".." + valueText(v.range[1]);
    }
    return v.time;
  }

  function frameText(f, map) {
    const parts = [];
    if ("head" in f) {
      parts.push((f.neg ? "!" : "") + valueText(f.head, map));
    }
    if ("obj" in f) {
      parts.push(valueText(f.obj, map));
    }
    ROLES.forEach((r) => {
      if (r in f) {
        parts.push(r + " " + valueText(f[r], map));
      }
    });
    if (f.ext) {
      Object.keys(f.ext).sort().forEach((k) => parts.push(k + "=" + valueText(f.ext[k], map)));
    }
    if (f.flags) {
      f.flags.slice().sort().forEach((x) => parts.push("+" + (map ? map(x) : x)));
    }
    return parts.join(" ");
  }

  function metaText(key, v) {
    return Array.isArray(v) ? v.join(",") : String(v);
  }

  /**
   * Canonical L0 line for an envelope (object, JSON text, or line).
   * options.marker: false drops the marker (for negotiated channels).
   */
  function toLine(input, options) {
    const env = typeof input === "string" && !/^\s*\{/.test(input) ? parseLine(input).envelope : normalizeEnvelope(input);
    const marker = !options || options.marker !== false;
    let out = (marker ? MARKER + " " : "") + env.msg.map((s) => {
      const frame = frameText(s);
      const act = s.label ? s.act + ":" + s.label : s.act;
      return frame ? act + " " + frame : act;
    }).join(" ");
    const meta = META.filter((k) => k in env).map((k) => k + "=" + metaText(k, env[k]));
    if (meta.length) {
      out += " | " + meta.join(" ");
    }
    return out.normalize("NFC");
  }

  /* ------------------------------------------------------------------ */
  /* RFC 8785 JSON canonicalization and SHA-256                          */
  /* ------------------------------------------------------------------ */

  function jcs(v) {
    if (v === null) {
      return "null";
    }
    if (typeof v === "boolean") {
      return v ? "true" : "false";
    }
    if (typeof v === "number") {
      if (!isFinite(v)) {
        fail("bad_number", "JSON numbers must be finite.");
      }
      return Object.is(v, -0) ? "0" : String(v);
    }
    if (typeof v === "string") {
      return JSON.stringify(v);
    }
    if (Array.isArray(v)) {
      return "[" + v.map(jcs).join(",") + "]";
    }
    return "{" + Object.keys(v).sort().map((k) => JSON.stringify(k) + ":" + jcs(v[k])).join(",") + "}";
  }

  const K = new Uint32Array([
    0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5,
    0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174,
    0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da,
    0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967,
    0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85,
    0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070,
    0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3,
    0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2
  ]);

  function sha256Hex(text) {
    const bytes = utf8(text);
    const bitLength = bytes.length * 8;
    const padded = new Uint8Array(((bytes.length + 9 + 63) >> 6) << 6);
    padded.set(bytes);
    padded[bytes.length] = 0x80;
    const view = new DataView(padded.buffer);
    view.setUint32(padded.length - 8, Math.floor(bitLength / 0x100000000));
    view.setUint32(padded.length - 4, bitLength >>> 0);
    const h = new Uint32Array([0x6a09e667, 0xbb67ae85, 0x3c6ef372, 0xa54ff53a, 0x510e527f, 0x9b05688c, 0x1f83d9ab, 0x5be0cd19]);
    const w = new Uint32Array(64);
    for (let off = 0; off < padded.length; off += 64) {
      for (let t = 0; t < 16; t++) {
        w[t] = view.getUint32(off + t * 4);
      }
      for (let t = 16; t < 64; t++) {
        const a = w[t - 15], b = w[t - 2];
        const s0 = ((a >>> 7) | (a << 25)) ^ ((a >>> 18) | (a << 14)) ^ (a >>> 3);
        const s1 = ((b >>> 17) | (b << 15)) ^ ((b >>> 19) | (b << 13)) ^ (b >>> 10);
        w[t] = (w[t - 16] + s0 + w[t - 7] + s1) >>> 0;
      }
      let [a, b, c, d, e, f, g, hh] = h;
      for (let t = 0; t < 64; t++) {
        const S1 = ((e >>> 6) | (e << 26)) ^ ((e >>> 11) | (e << 21)) ^ ((e >>> 25) | (e << 7));
        const ch = (e & f) ^ (~e & g);
        const t1 = (hh + S1 + ch + K[t] + w[t]) >>> 0;
        const S0 = ((a >>> 2) | (a << 30)) ^ ((a >>> 13) | (a << 19)) ^ ((a >>> 22) | (a << 10));
        const maj = (a & b) ^ (a & c) ^ (b & c);
        const t2 = (S0 + maj) >>> 0;
        hh = g; g = f; f = e; e = (d + t1) >>> 0; d = c; c = b; b = a; a = (t1 + t2) >>> 0;
      }
      h[0] = (h[0] + a) >>> 0; h[1] = (h[1] + b) >>> 0; h[2] = (h[2] + c) >>> 0; h[3] = (h[3] + d) >>> 0;
      h[4] = (h[4] + e) >>> 0; h[5] = (h[5] + f) >>> 0; h[6] = (h[6] + g) >>> 0; h[7] = (h[7] + hh) >>> 0;
    }
    return Array.from(h, (x) => x.toString(16).padStart(8, "0")).join("");
  }

  /** "sha256:" + SHA-256 of the RFC 8785 form of the L1 envelope. */
  function digest(input) {
    const env = typeof input === "string" && !/^\s*\{/.test(input) ? parseLine(input).envelope : normalizeEnvelope(input);
    return "sha256:" + sha256Hex(jcs(env));
  }

  /* ------------------------------------------------------------------ */
  /* Registry                                                            */
  /* ------------------------------------------------------------------ */

  const indexes = typeof WeakMap !== "undefined" ? new WeakMap() : null;
  const candidateIndexes = typeof WeakMap !== "undefined" ? new WeakMap() : null;
  let defaultRegistry = null;

  function useRegistry(registry) {
    defaultRegistry = registry;
    return registry;
  }

  function index(registry) {
    if (!CAND) {
      return baseIndex(registry);
    }
    const reg = registry || defaultRegistry;
    const base = baseIndex(registry);
    if (candidateIndexes && candidateIndexes.has(reg)) {
      return candidateIndexes.get(reg);
    }
    const ix = Object.assign({}, base, {
      concepts: new Map(base.concepts),
      warnings: new Map(base.warnings),
      lexicon: null
    });
    CANDIDATE_CONCEPTS.forEach((c) => {
      if (!ix.concepts.has(c.code)) {
        ix.concepts.set(c.code, c);
      }
    });
    CANDIDATE_WARNINGS.forEach((w) => ix.warnings.set(w.code, w));
    if (candidateIndexes) {
      candidateIndexes.set(reg, ix);
    }
    return ix;
  }

  function baseIndex(registry) {
    const reg = registry || defaultRegistry;
    if (!reg) {
      fail("registry_mismatch", "No registry loaded. Call IOTA1.useRegistry(json) first.");
    }
    if (indexes && indexes.has(reg)) {
      return indexes.get(reg);
    }
    const ix = {
      id: reg.id,
      concepts: new Map(reg.concepts.map((c) => [c.code, c])),
      units: new Map(reg.units.map((u) => [u.code, u])),
      roles: new Map(reg.roles.map((r) => [r.code, r])),
      acts: new Map(reg.acts.map((a) => [a.code, a])),
      meta: new Map((reg.meta || []).map((m) => [m.code, m])),
      warnings: new Map((reg.warnings || []).map((w) => [w.code, w])),
      lexicon: null
    };
    const roleCodes = reg.roles.map((r) => r.code).join(" ");
    if (roleCodes !== ROLES.join(" ") || reg.acts.map((a) => a.code).join(" ") !== ACTS.join(" ")) {
      fail("registry_mismatch", `Registry ${reg.id} does not match the acts and roles of IOTA-1 ${VERSION}.`);
    }
    if (indexes) {
      indexes.set(reg, ix);
    }
    return ix;
  }

  function label(ix, code, lang) {
    const c = ix.concepts.get(code);
    return c ? c[lang] : code;
  }

  /* ------------------------------------------------------------------ */
  /* Validation                                                          */
  /* ------------------------------------------------------------------ */

  function issue(level, code, message, where) {
    const out = { level: level, code: code, message: message };
    if (where !== undefined) {
      out.at = where;
    }
    return out;
  }

  function walkValues(v, visit, path) {
    visit(v, path);
    if (Array.isArray(v)) {
      v.forEach((x, i) => walkValues(x, visit, `${path}[${i}]`));
    } else if (isPlainObject(v) && "head" in v) {
      walkFrame(v, visit, path);
    } else if (isPlainObject(v) && "value" in v && "conf" in v) {
      walkValues(v.value, visit, `${path}.value`);
    }
  }

  function walkFrame(f, visit, path) {
    ["head", "obj"].concat(ROLES).forEach((k) => {
      if (k in f) {
        walkValues(f[k], visit, `${path}.${k}`);
      }
    });
    if (f.ext) {
      Object.keys(f.ext).forEach((k) => walkValues(f.ext[k], visit, `${path}.ext.${k}`));
    }
  }

  function frameEmpty(s) {
    return !Object.keys(s).some((k) => k !== "act" && k !== "flags");
  }

  /**
   * Validate a message (line, JSON text, or envelope object).
   * options: { registry, session, locale } — session (from createSession) adds
   * alias, reference, negotiation and level checks.
   */
  function validate(input, options) {
    const opts = options || {};
    const report = { ok: false, level: null, marker: null, issues: [] };
    let env;
    try {
      if (isPlainObject(input) || (typeof input === "string" && /^\s*\{/.test(input))) {
        report.level = "json";
        env = normalizeEnvelope(input);
      } else {
        report.level = "line";
        const parsed = parseLine(String(input));
        env = parsed.envelope;
        report.marker = parsed.marker;
        report.issues.push.apply(report.issues, parsed.warnings);
      }
    } catch (e) {
      if (!(e instanceof IotaError)) {
        throw e;
      }
      report.issues.push(issue("error", e.code, e.message, e.at));
      return report;
    }

    const ix = index(opts.registry);
    const session = opts.session || null;
    const declared = new Set((env.reg || (session && session.reg) || [ix.id]).map((r) => r.split("@")[0]));
    const aliases = Object.assign({}, session ? session.aliases : {});
    const concepts = Object.assign({}, session ? session.concepts : {});
    const errors = report.issues;

    function err(code, message, where) {
      errors.push(issue("error", code, message, where));
    }

    // Candidate: labels are unique in a session; ^name may point to any label in
    // the same message, before or after it.
    const labels = new Set();
    if (CAND) {
      env.msg.forEach((s, i) => {
        if (!s.label) {
          return;
        }
        if (labels.has(s.label) || (session && (session.labels.has(s.label) || session.ids.has(s.label)))) {
          err("conflict", `Label ${s.label} is already used.`, `msg[${i}].label`);
        }
        labels.add(s.label);
      });
    }

    function checkConcept(code, where, flag) {
      if (RX.ext.test(code)) {
        const ns = code.split(".")[0];
        if (ns === "x") {
          if (!concepts[code]) {
            err("unknown_concept", `Session concept ${code} is used before DEF.`, where);
          }
        } else if (!declared.has(ns)) {
          err("unknown_concept", `Namespace "${ns}" is not a declared registry (reg=). If ${code} is a name, write #${code}.`, where);
        }
        return;
      }
      const c = ix.concepts.get(code);
      if (!c) {
        err("unknown_concept", `"${code}" is not in ${ix.id}.`, where);
      } else if (flag && c.kind !== "flag") {
        err("unknown_concept", `"${code}" is not a flag concept.`, where);
      }
    }

    env.msg.forEach((s, i) => {
      const where = `msg[${i}]`;
      walkFrame(s, (v, path) => {
        if (typeof v === "string") {
          if (!(s.act === "DEF" && path === `${where}.head` && /^x\./.test(v))) {
            checkConcept(v, path, false);
          }
        } else if (v === null && s.act !== "ASK") {
          err("bad_literal", "\"?\" marks the asked slot and is only valid in ASK.", path);
        } else if (isPlainObject(v)) {
          if ("qty" in v && !ix.units.has(v.unit)) {
            err("unknown_unit", `Unit "${v.unit}" is not in ${ix.id}.`, path);
          } else if ("alias" in v && !(s.act === "DEF" && path === `${where}.head`) && !Object.prototype.hasOwnProperty.call(aliases, v.alias)) {
            err("unknown_alias", `$${v.alias} is used before DEF.`, path);
          } else if ("ref" in v && CAND && !labels.has(v.ref) && !(session && (session.ids.has(v.ref) || session.labels.has(v.ref)))) {
            if (session) {
              err("unknown_ref", `^${v.ref} matches no label in this message and no earlier label or message id.`, path);
            } else {
              errors.push(issue("warning", "unresolved_ref", `^${v.ref} matches no label in this message.`, path));
            }
          } else if ("ref" in v && !CAND && session && !session.ids.has(v.ref)) {
            err("unknown_ref", `^${v.ref} does not match an earlier message id.`, path);
          } else if ("time" in v && !timeHasZone(v.time)) {
            errors.push(issue("warning", "no_tz", `${v.time} has no time zone.`, path));
          } else if ("id" in v && (ix.concepts.has(v.id.toLowerCase()) || ACT_SET.has(v.id.toUpperCase()))) {
            errors.push(issue("warning", "case_mismatch", `${v.id} is read as an identifier; registry codes and acts are case-sensitive.`, path));
          } else if ("text" in v) {
            if (RX.hidden.test(v.text)) {
              errors.push(issue("warning", "hidden_chars", "Text contains bidirectional controls or invisible characters.", path));
            }
            if (RX.pua.test(v.text)) {
              errors.push(issue("warning", "pua_text", "Text contains private-use characters.", path));
            }
          }
        }
      }, where);
      (s.flags || []).forEach((x) => checkConcept(x, `${where}.flags`, true));
      if (s.head && isPlainObject(s.head) && "text" in s.head) {
        errors.push(issue("warning", "text_head", "The head is text, not a registry concept.", `${where}.head`));
      }
      switch (s.act) {
        case "ASK":
        case "REQ":
        case "INF":
        case "PRO":
          if (frameEmpty(s)) {
            err("missing_part", `${s.act} needs a head or a role.`, where);
          }
          break;
        case "ERR": {
          const code = s.head;
          const c = typeof code === "string" ? ix.concepts.get(code) : null;
          if (!(c && c.kind === "error") && !(typeof code === "string" && RX.ext.test(code))) {
            err("missing_part", "ERR needs an error code from the registry as its head.", where);
          }
          break;
        }
        case "DEF":
          if (isPlainObject(s.head) && "alias" in s.head && "obj" in s) {
            aliases[s.head.alias] = s.obj;
          } else if (typeof s.head === "string" && /^x\.[a-z][a-z0-9_]*$/.test(s.head) && isPlainObject(s.obj) && "text" in s.obj) {
            concepts[s.head] = s.obj.text;
          } else {
            err("missing_part", "DEF takes $alias value, or x.name \"gloss\".", where);
          }
          break;
      }
    });
    if (env.v && !env.msg.some((s) => s.act === "HI")) {
      err("bad_meta", "v= belongs on HI messages only.", "v");
    }

    if (session) {
      session.check(env, report, err);
    }

    report.envelope = env;
    report.ok = !errors.some((x) => x.level === "error");
    if (report.ok || errors.every((x) => x.code !== "bad_syntax")) {
      report.line = toLine(env);
      report.json = jcs(env);
      report.digest = "sha256:" + sha256Hex(report.json);
      report.gloss = { "en-US": gloss(env, opts.registry, "en-US", session), "zh-CN": gloss(env, opts.registry, "zh-CN", session) };
    }
    report._pending = { aliases: aliases, concepts: concepts, labels: labels };
    return report;
  }

  /* ------------------------------------------------------------------ */
  /* Sessions: HI negotiation, DEF, references, levels                   */
  /* ------------------------------------------------------------------ */

  function createSession(options) {
    const opts = options || {};
    const version = opts.version || (CAND ? CANDIDATE : VERSION);
    checkVersion(version);
    const session = {
      registry: opts.registry || null,
      version: version,
      aliases: {},
      concepts: {},
      ids: new Set(),
      labels: new Set(),
      offer: null,
      agreed: null,
      level: null,
      reg: null,
      open: false,
      log: [],
      check(env, report, err) {
        if (report.level === "line" && report.marker === false && !this.open && !env.msg.some((s) => s.act === "HI")) {
          report.issues.push(issue("warning", "no_marker", "Lines without the marker are for channels opened with HI."));
        }
        if (env.id && this.ids.has(env.id)) {
          err("conflict", `Message id ${env.id} was already used.`, "id");
        }
        if (env.re && !this.ids.has(env.re)) {
          err("unknown_ref", `re=${env.re} does not match an earlier message id.`, "re");
        }
        env.msg.forEach((s) => {
          if (s.act !== "HI") {
            return;
          }
          if (!this.offer) {
            if (!env.v) {
              err("missing_part", "The HI that opens a session carries v=.", "v");
            }
            return;
          }
          if (env.v && env.v !== this.offer.v) {
            err("bad_version", `Version ${env.v} does not match offered ${this.offer.v}.`, "v");
          }
          (env.lvl || []).forEach((l) => {
            if (this.offer.lvl.indexOf(l) === -1) {
              err("bad_level", `Level ${l} was not offered.`, "lvl");
            }
          });
          (env.reg || ["core@1"]).forEach((r) => {
            if ((this.offer.reg || ["core@1"]).indexOf(r) === -1) {
              err("registry_mismatch", `Registry ${r} was not offered.`, "reg");
            }
          });
        });
        if (this.open && this.level && !env.msg.some((s) => s.act === "HI" || s.act === "BYE")) {
          const rank = { line: 0, json: 1, text: 2 };
          if (rank[report.level] > rank[this.level] && !env.dg) {
            err("silent_downgrade", `The session uses ${this.level}; a ${report.level} message needs dg=reason.`, "dg");
          }
          if (this.agreed.indexOf(report.level) === -1) {
            err("bad_level", `Level ${report.level} was not agreed.`, "lvl");
          }
        }
      },
      receive(input) {
        return inMode(this.version, () => this.receiveIn(input));
      },
      receiveIn(input) {
        const report = validate(input, { registry: this.registry, session: this });
        if (report.ok) {
          const env = report.envelope;
          this.aliases = report._pending.aliases;
          this.concepts = report._pending.concepts;
          report._pending.labels.forEach((l) => this.labels.add(l));
          if (env.id) {
            this.ids.add(env.id);
          }
          env.msg.forEach((s) => {
            if (s.act === "HI") {
              if (!this.offer) {
                this.offer = { v: env.v, lvl: env.lvl || ["line", "json"], reg: env.reg || ["core@1"], id: env.id || null };
              } else {
                this.agreed = (env.lvl || this.offer.lvl).slice();
                this.reg = env.reg || this.offer.reg;
                this.level = LEVELS.find((l) => this.agreed.indexOf(l) !== -1);
                this.open = true;
              }
            } else if (s.act === "BYE") {
              this.aliases = {};
              this.concepts = {};
              this.open = false;
              this.offer = null;
              this.agreed = null;
              this.level = null;
            }
          });
        }
        delete report._pending;
        report.session = { open: this.open, level: this.level, aliases: Object.keys(this.aliases).sort(), concepts: Object.keys(this.concepts).sort() };
        this.log.push(report);
        return report;
      },
      resolve(input) {
        return inMode(this.version, () => this.resolveIn(input));
      },
      resolveIn(input) {
        const env = clone(typeof input === "string" && !/^\s*\{/.test(input) ? parseLine(input).envelope : normalizeEnvelope(input));
        const sub = (v) => {
          if (Array.isArray(v)) {
            return v.map(sub);
          }
          if (isPlainObject(v)) {
            if ("alias" in v && Object.prototype.hasOwnProperty.call(this.aliases, v.alias)) {
              return clone(this.aliases[v.alias]);
            }
            if ("head" in v) {
              return subFrame(v);
            }
          }
          return v;
        };
        const subFrame = (f) => {
          const out = Object.assign({}, f);
          ["obj"].concat(ROLES).forEach((k) => {
            if (k in out) {
              out[k] = sub(out[k]);
            }
          });
          if (out.ext) {
            Object.keys(out.ext).forEach((k) => {
              out.ext[k] = sub(out.ext[k]);
            });
          }
          return out;
        };
        env.msg = env.msg.map((s) => (s.act === "DEF" ? s : subFrame(s)));
        return normalizeEnvelope(env);
      }
    };
    return session;
  }

  /* ------------------------------------------------------------------ */
  /* L2 gloss                                                            */
  /* ------------------------------------------------------------------ */

  function gloss(input, registry, locale, session) {
    const env = typeof input === "string" && !/^\s*\{/.test(input) ? parseLine(input).envelope : normalizeEnvelope(input);
    const ix = index(registry);
    const lang = /^zh/i.test(locale || "") ? "zh" : "en";
    const zh = lang === "zh";

    function val(v) {
      if (v === null) {
        return zh ? "？" : "?";
      }
      if (typeof v === "boolean") {
        return zh ? (v ? "是" : "否") : (v ? "yes" : "no");
      }
      if (typeof v === "number") {
        return String(v);
      }
      if (typeof v === "string") {
        if (RX.ext.test(v)) {
          const g = session && session.concepts[v];
          return g ? `${v} (${g})` : v;
        }
        return label(ix, v, lang);
      }
      if (Array.isArray(v)) {
        return v.map(val).join(zh ? "、" : ", ");
      }
      if ("head" in v) {
        return "(" + frame(v) + ")";
      }
      if ("value" in v && "conf" in v) {
        return val(v.value) + (zh ? "（置信度" + confText(v.conf) + "）" : " (confidence " + confText(v.conf) + ")");
      }
      if ("range" in v) {
        return val(v.range[0]) + (zh ? "至" : " to ") + val(v.range[1]);
      }
      if ("alias" in v) {
        const a = session && Object.prototype.hasOwnProperty.call(session.aliases, v.alias) ? session.aliases[v.alias] : undefined;
        return a !== undefined ? `$${v.alias} (${valueText(a)})` : "$" + v.alias;
      }
      return valueText(v);
    }

    function frame(f) {
      const lead = [];
      if ("head" in f) {
        lead.push((f.neg ? (zh ? "不" : "not ") : "") + val(f.head));
      }
      if ("obj" in f) {
        lead.push(val(f.obj));
      }
      const parts = [];
      if (lead.length) {
        parts.push(lead.join(zh ? "" : " "));
      }
      ROLES.forEach((r) => {
        if (r in f) {
          parts.push(ix.roles.get(r)[lang + "_t"].replace("{}", val(f[r])));
        }
      });
      if (f.ext) {
        Object.keys(f.ext).sort().forEach((k) => parts.push(`${k}=${val(f.ext[k])}`));
      }
      if (f.flags) {
        parts.push((zh ? "［" : "[") + f.flags.map((x) => val(x)).join(zh ? "、" : ", ") + (zh ? "］" : "]"));
      }
      return parts.join(zh ? "，" : " ");
    }

    const out = env.msg.map((s) => {
      const act = ix.acts.get(s.act)[lang] + (s.label ? (zh ? "［" + s.label + "］" : " [" + s.label + "]") : "");
      const body = frame(s);
      const ask = s.act === "ASK";
      const end = zh ? (ask ? "？" : "。") : (ask ? "?" : ".");
      if (!body) {
        return act + end;
      }
      return act + (zh ? "：" : ": ") + body + (/[?？]$/.test(body) ? "" : end);
    }).join(zh ? "" : " ");
    const meta = META.filter((k) => k in env).map((k) => {
      const m = ix.meta.get(k);
      return (m ? m[lang] : k) + (zh ? "" : " ") + metaText(k, env[k]);
    });
    return meta.length ? out + (zh ? "（" + meta.join("，") + "）" : " (" + meta.join(", ") + ")") : out;
  }

  /** Display-only view: concept codes with an assigned glyph shown as that glyph. */
  function glyphLine(input, registry) {
    const env = typeof input === "string" && !/^\s*\{/.test(input) ? parseLine(input).envelope : normalizeEnvelope(input);
    const ix = index(registry);
    const swap = (code) => {
      const c = ix.concepts.get(code);
      return c && c.glyph ? String.fromCodePoint(parseInt(c.glyph.slice(2), 16)) : code;
    };
    return MARKER + " " + env.msg.map((s) => {
      const frame = frameText(s, swap);
      return frame ? s.act + " " + frame : s.act;
    }).join(" ");
  }

  /* ------------------------------------------------------------------ */
  /* Approximate English to IOTA-1 converter (informative)               */
  /* ------------------------------------------------------------------ */

  const ROLE_PHRASES = [
    ["no later than", "due"], ["at the latest", "due"], ["at most", "max"], ["no more than", "max"], ["up to", "max"],
    ["at least", "min"], ["no less than", "min"], ["because of", "because"], ["due to", "because"], ["prior to", "before"],
    ["instead of", "from"], ["on behalf of", "for"], ["regarding", "about"], ["about", "about"], ["because", "because"],
    ["since", "because"], ["before", "before"], ["until", "before"], ["after", "after"], ["following", "after"],
    ["by", "by"], ["to", "to"], ["into", "to"], ["from", "from"], ["in", "in"], ["inside", "in"], ["within", "in"],
    ["on", "in"], ["at", "at"], ["with", "with"], ["using", "with"], ["via", "via"], ["through", "via"],
    ["as", "as"], ["for", "for"], ["if", "if"], ["unless", "if"], ["of", "of"], ["is", "is"], ["are", "is"],
    ["was", "is"], ["were", "is"], ["per", "per"], ["each", "per"], ["priority", "pri"], ["eta", "eta"],
    ["expected", "eta"], ["due", "due"], ["deadline", "due"], ["progress", "prog"], ["confidence", "conf"]
  ];
  const STOPWORDS = new Set("a an the please kindly could would can will shall you your yours i we us our it its this that these those there here and then so just also really very some any my mine their them they he she his her be been being am do does did done's let's lets hey hi hello thanks thank ok okay".split(" "));
  const UNIT_WORDS = { "%": "%", percent: "%", ms: "ms", millisecond: "ms", milliseconds: "ms", s: "s", sec: "s", secs: "s", second: "s", seconds: "s", min: "min", mins: "min", minute: "min", minutes: "min", h: "h", hr: "h", hrs: "h", hour: "h", hours: "h", d: "d", day: "d", days: "d", wk: "wk", week: "wk", weeks: "wk", mo: "mo", month: "mo", months: "mo", y: "y", year: "y", years: "y", b: "b", byte: "b", bytes: "b", kb: "kb", mb: "mb", gb: "gb", tb: "tb", token: "tok", tokens: "tok", usd: "usd", dollar: "usd", dollars: "usd", eur: "eur", euro: "eur", euros: "eur", px: "px", pixels: "px", x: "x", times: "x" };
  const ID_NOUNS = "job|task|ticket|issue|pr|build|run|order|step|item|record|commit|version|test|bug|incident|page|release|invoice|case|row|node|server";

  function lexicon(ix) {
    if (ix.lexicon) {
      return ix.lexicon;
    }
    const map = new Map();
    let max = 1;
    ix.concepts.forEach((c) => {
      [c.code.replace(/_/g, " "), c.en.toLowerCase()].concat(c.syn || []).forEach((phrase) => {
        const key = phrase.toLowerCase().replace(/[^a-z0-9 ;']/g, " ").replace(/\s+/g, " ").trim();
        if (key && !map.has(key) && !ROLE_SET.has(key) && !STOPWORDS.has(key)) {
          map.set(key, c.code);
          max = Math.max(max, key.split(" ").length);
        }
      });
    });
    ix.lexicon = { map: map, max: max };
    return ix.lexicon;
  }

  function lemmas(word) {
    const out = [word];
    const rules = [[/ies$/, "y"], [/ied$/, "y"], [/sses$/, "ss"], [/ches$/, "ch"], [/shes$/, "sh"], [/s$/, ""], [/ed$/, ""], [/ed$/, "e"], [/ing$/, ""], [/ing$/, "e"], [/([a-z])\1ing$/, "$1"], [/([a-z])\1ed$/, "$1"], [/d$/, ""]];
    rules.forEach(([rx, rep]) => {
      if (rx.test(word)) {
        out.push(word.replace(rx, rep));
      }
    });
    return out;
  }

  function englishTokens(sentence) {
    const tokens = [];
    const rx = new RegExp([
      "\"([^\"]*)\"|“([^”]*)”",
      "(https?:\\/\\/[^\\s\"<>]+[^\\s\"<>.,;:!?)])",
      "(\\d{4}-\\d{2}-\\d{2}(?:[T ]\\d{2}:\\d{2}(?::\\d{2})?(?:Z|[+-]\\d{2}:\\d{2})?)?)",
      "\\b(\\d{1,2}):(\\d{2})\\s*(am|pm)?(?:\\s*(utc|gmt|z)\\b)?",
      "\\b(\\d{1,2})\\s*(am|pm)\\b(?:\\s*(utc|gmt|z)\\b)?",
      "\\$(\\d+(?:\\.\\d+)?)",
      "(\\d+(?:\\.\\d+)?)\\s*(%|percent\\b|[a-z]+\\b)",
      "\\b(" + ID_NOUNS + ")\\s*#?\\s*(\\d+)\\b",
      "(#?[A-Za-z][A-Za-z0-9]*(?:[-_./:][A-Za-z0-9]+)+|[A-Za-z]+\\d[A-Za-z0-9]*|#[A-Za-z0-9][A-Za-z0-9._-]*)",
      "(-?\\d+(?:\\.\\d+)?)",
      "([A-Za-z]+(?:'[a-z]+)?)",
      "([;,:?!])"
    ].join("|"), "gi");
    let m;
    while ((m = rx.exec(sentence))) {
      if (m[1] !== undefined || m[2] !== undefined) {
        tokens.push({ t: "lit", v: { text: m[1] !== undefined ? m[1] : m[2] } });
      } else if (m[3]) {
        tokens.push({ t: "lit", v: { text: m[3] } });
      } else if (m[4]) {
        const iso = m[4].replace(" ", "T");
        let ok = true;
        try {
          checkTimeLiteral(iso);
        } catch (e) {
          ok = false;
        }
        tokens.push({ t: "lit", v: ok ? { time: iso } : { text: m[4] } });
      } else if (m[5]) {
        let hh = Number(m[5]);
        if (m[7]) {
          hh = (hh % 12) + (/pm/i.test(m[7]) ? 12 : 0);
        }
        const t = String(hh).padStart(2, "0") + ":" + m[6] + (m[8] ? "Z" : "");
        tokens.push(hh < 24 && Number(m[6]) < 60 ? { t: "lit", v: { time: t } } : { t: "lit", v: { text: m[0] } });
      } else if (m[9]) {
        const hh = (Number(m[9]) % 12) + (/pm/i.test(m[10]) ? 12 : 0);
        tokens.push({ t: "lit", v: { time: String(hh).padStart(2, "0") + ":00" + (m[11] ? "Z" : "") } });
      } else if (m[12]) {
        tokens.push({ t: "lit", v: { qty: Number(m[12]), unit: "usd" } });
      } else if (m[13]) {
        const unit = UNIT_WORDS[m[14].toLowerCase()];
        if (unit) {
          tokens.push({ t: "lit", v: { qty: Number(m[13]), unit: unit } });
        } else {
          tokens.push({ t: "lit", v: Number(m[13]) });
          rx.lastIndex = m.index + m[13].length;
        }
      } else if (m[15]) {
        tokens.push({ t: "lit", v: { id: m[15].toLowerCase() + "-" + m[16] } });
      } else if (m[17]) {
        tokens.push({ t: "lit", v: { id: m[17].replace(/^#/, "") } });
      } else if (m[18]) {
        tokens.push({ t: "lit", v: Number(m[18]) });
      } else if (m[19]) {
        tokens.push({ t: "word", w: m[19].toLowerCase(), raw: m[19] });
      } else if (m[20]) {
        tokens.push({ t: "punct", w: m[20] });
      }
    }
    return tokens.map((tk) => {
      if (tk.t === "lit" && typeof tk.v === "number" && !canonicalNumber(String(tk.v))) {
        return { t: "lit", v: { text: String(tk.v) } };
      }
      return tk;
    });
  }

  function sentenceAct(words, punctEnd, startsWithWord) {
    const first = words[0] || "";
    const two = words.slice(0, 2).join(" ");
    const three = words.slice(0, 3).join(" ");
    if (/^(i propose|we propose|let's|lets|let us|i suggest|we suggest|how about|suggest|propose)\b/.test(three)) {
      return ["PRO", /^(let us|how about|i propose|we propose|i suggest|we suggest)/.test(three) ? 2 : 1];
    }
    if (/^(will do|sounds good|go ahead)\b/.test(three) || /^(ok|okay|sure|agreed|accepted|yes|approved|deal)$/.test(first)) {
      return ["ACC", /^(will do|sounds good|go ahead)/.test(two) ? 2 : 1];
    }
    if (/^(no|cannot|can't|won't|declined|rejected|reject|decline|refuse)$/.test(first)) {
      return ["REJ", 1];
    }
    if (/^(got it|received|noted|acknowledged|thanks)\b/.test(two)) {
      return ["ACK", two === "got it" ? 2 : 1];
    }
    if (/^(cancel|stop that|never mind|nevermind)\b/.test(two) && words.length <= 3) {
      return ["CAN", 1];
    }
    if (/^(done|finished|completed|complete)$/.test(first)) {
      return ["DONE", 1];
    }
    if (/^(request|requesting)$/.test(first)) {
      return ["REQ", 1];
    }
    if (/^(please|kindly)$/.test(first) || /^(can you|could you|would you|will you|can we|could we)\b/.test(two)) {
      return ["REQ", 0];
    }
    if (/^(do not|don't|dont|never)\b/.test(two) && punctEnd !== "?") {
      return ["REQ", 0];
    }
    if (punctEnd === "?" || (startsWithWord && /^(what|which|who|whom|whose|when|where|why|how|is|are|was|were|does|do|did|has|have|can|could|will|should)$/.test(first))) {
      return ["ASK", 0];
    }
    return [null, 0];
  }

  /**
   * Approximate English to IOTA-1. Returns { line, envelope, coverage,
   * unmatched, statements }. Exact literals (numbers, quantities, times,
   * identifiers, quoted text, URLs) are kept verbatim; unmatched words go to
   * a rest="..." field so nothing is dropped silently.
   */
  function fromText(text, registry) {
    const ix = index(registry);
    const lex = lexicon(ix);
    const source = String(text || "").normalize("NFC").trim();
    const sentences = source.split(/(?<=[.!?])\s+|\n+/).map((s) => s.trim()).filter(Boolean);
    const msg = [];
    let content = 0;
    let matched = 0;
    const unmatchedAll = [];

    sentences.forEach((sentence) => {
      const punctEnd = /[?]\s*$/.test(sentence) ? "?" : "";
      const tokens = englishTokens(sentence.replace(/[.!]+$/, ""));
      const words = tokens.filter((t) => t.t === "word").map((t) => t.w);
      let [act, skip] = sentenceAct(words, punctEnd, tokens.length > 0 && tokens[0].t === "word");
      if (!act) {
        const firstWord = words.find((w) => !STOPWORDS.has(w)) || "";
        const firstCode = lemmas(firstWord).map((w) => lex.map.get(w)).find(Boolean);
        const next = words[words.indexOf(firstWord) + 1] || "";
        act = firstCode && ix.concepts.get(firstCode).kind === "action" && !/(s|ed|ing)$/.test(firstWord) && !/^(is|are|was|were|has|have|had)$/.test(next) && !/ed$/.test(next) ? "REQ" : "INF";
      }
      const whWord = words.find((w) => /^(what|which|who|when|where|why|how)$/.test(w));
      let skipped = 0;
      const items = [];
      let negPending = false;
      for (let i = 0; i < tokens.length; i++) {
        const tk = tokens[i];
        if (tk.t === "word" && skipped < skip) {
          skipped++;
          continue;
        }
        if (tk.t === "punct") {
          if (tk.w === ";") {
            items.push({ t: "split" });
          }
          continue;
        }
        if (tk.t === "lit") {
          content++;
          matched++;
          items.push({ t: "val", v: tk.v });
          continue;
        }
        // phrase matching, longest first
        let done = false;
        for (let n = Math.min(lex.max, 4); n >= 1 && !done; n--) {
          const slice = tokens.slice(i, i + n);
          if (slice.length < n || slice.some((x) => x.t !== "word")) {
            continue;
          }
          const phrase = slice.map((x) => x.w).join(" ");
          const role = ROLE_PHRASES.find((rp) => rp[0] === phrase);
          if (role) {
            items.push({ t: "role", r: role[1] });
            i += n - 1;
            done = true;
            break;
          }
          const candidates = n === 1 ? lemmas(phrase) : [phrase];
          for (const cand of candidates) {
            if (lex.map.has(cand)) {
              const code = lex.map.get(cand);
              content += n;
              matched += n;
              items.push({ t: "val", v: code, kind: ix.concepts.get(code).kind });
              i += n - 1;
              done = true;
              break;
            }
          }
        }
        if (done) {
          continue;
        }
        const w = tk.w;
        if (/^(not|don't|dont|never|no|doesn't|didn't|isn't|aren't|shouldn't|mustn't)$/.test(w)) {
          negPending = true;
          continue;
        }
        if (/^(and|then)$/.test(w)) {
          items.push({ t: "and" });
          continue;
        }
        if (/^(what|which|who|whom|whose|when|where|why|how|many|much|need|want|wants|needs|going|have|has|had|should|must|may|might)$/.test(w) || STOPWORDS.has(w)) {
          continue;
        }
        content++;
        items.push({ t: "word", w: tk.raw, neg: negPending });
      }

      // split clauses at ";" or at "and/then" followed by an action concept
      const clauses = [[]];
      items.forEach((it, k) => {
        if (it.t === "split" || (it.t === "and" && items[k + 1] && items[k + 1].t === "val" && items[k + 1].kind === "action")) {
          clauses.push([]);
        } else if (it.t !== "and") {
          clauses[clauses.length - 1].push(it);
        }
      });

      clauses.filter((c) => c.length).forEach((clause, ci) => {
        const hasAction = clause.some((it) => it.t === "val" && it.kind === "action");
        const stmtAct = act;
        const f = { act: stmtAct };
        // A copula right after a question word ("what is ...") is not a role.
        while (stmtAct === "ASK" && clause[0] && clause[0].t === "role" && clause[0].r === "is") {
          clause.shift();
        }
        // "branch feature-x": the identifier carries the noun.
        for (let k = clause.length - 2; k >= 0; k--) {
          if (clause[k].t === "val" && clause[k].kind === "thing" && clause[k + 1].t === "val" && isPlainObject(clause[k + 1].v) && "id" in clause[k + 1].v) {
            clause.splice(k, 1);
          }
        }
        const isCode = (it) => it && it.t === "val" && typeof it.v === "string";
        const findHead = () => (stmtAct === "REQ" || stmtAct === "PRO" ? clause.findIndex((it) => isCode(it) && it.kind === "action") : -1);
        // "validator result" becomes (result of check), except at the head.
        for (let k = clause.length - 2; k >= 0; k--) {
          const headIdx = findHead();
          if (k !== headIdx && k + 1 !== headIdx && isCode(clause[k]) && isCode(clause[k + 1]) && clause[k + 1].kind === "thing" && (clause[k].kind === "thing" || clause[k].kind === "action")) {
            clause.splice(k, 2, { t: "val", v: { head: clause[k + 1].v, of: clause[k].v }, kind: "thing" });
          }
        }
        // "human review": a party right before the action does it.
        const headAt = findHead();
        if (headAt > 0 && isCode(clause[headAt - 1]) && clause[headAt - 1].kind === "party") {
          const party = clause.splice(headAt - 1, 1)[0];
          clause.splice(headAt, 0, { t: "role", r: "by" }, party);
        }
        let pending = null;
        let lastRole = null;
        const unmatched = [];
        const pre = [];
        clause.forEach((it) => {
          if (it.t === "role") {
            pending = it.r;
            return;
          }
          if (it.t === "word") {
            unmatched.push(it.w);
            return;
          }
          let v = it.v;
          if (typeof v === "string" && it.kind === "flag") {
            f.flags = f.flags || [];
            if (f.flags.indexOf(v) === -1) {
              f.flags.push(v);
            }
            return;
          }
          if (pending) {
            let role = pending;
            if (role === "by" && isPlainObject(v) && "time" in v) {
              role = "due";
            }
            if (role in f) {
              f[role] = [].concat(f[role], [v]);
            } else {
              f[role] = v;
            }
            lastRole = role;
            pending = null;
            return;
          }
          const wantsAction = stmtAct === "REQ" || stmtAct === "PRO";
          if (!("head" in f)) {
            if (wantsAction && hasAction && it.kind !== "action") {
              pre.push(v);
              return;
            }
            if (typeof v === "number" || (isPlainObject(v) && ("qty" in v || "time" in v))) {
              pre.push(v);
              return;
            }
            f.head = v;
            if (negPending) {
              f.neg = true;
            }
            return;
          }
          if (!("obj" in f)) {
            f.obj = v;
            return;
          }
          if (lastRole && !Array.isArray(f[lastRole]) && !isPlainObject(f[lastRole])) {
            f[lastRole] = [f[lastRole], v];
          } else if (lastRole && Array.isArray(f[lastRole])) {
            f[lastRole].push(v);
          } else if (!("is" in f)) {
            f.is = v;
          } else {
            unmatched.push(valueText(v));
          }
        });
        pre.forEach((v) => {
          if (!("head" in f)) {
            f.head = v;
          } else if (!("obj" in f)) {
            f.obj = v;
          } else if (!("is" in f)) {
            f.is = v;
          } else {
            unmatched.push(valueText(v));
          }
        });
        if ("head" in f && !(typeof f.head === "string" || (isPlainObject(f.head) && ("text" in f.head || "id" in f.head)))) {
          const h = f.head;
          delete f.head;
          if (!("is" in f)) {
            f.is = h;
          } else {
            unmatched.push(valueText(h));
          }
        }
        if (!("head" in f) && "obj" in f) {
          f.head = f.obj;
          delete f.obj;
        }
        // "review for X": the purpose of a bare action is its object.
        if (typeof f.head === "string" && !("obj" in f) && "for" in f && ix.concepts.get(f.head) && ix.concepts.get(f.head).kind === "action") {
          f.obj = f.for;
          delete f.for;
        }
        if (stmtAct === "ASK" && whWord && ci === 0 && !JSON.stringify(f).includes("null")) {
          const slot = { what: "is", which: "is", who: "by", when: "at", where: "in", why: "because", how: "is" }[whWord] || "is";
          const role = whWord === "how" && /how (many|much)/.test(words.join(" ")) ? "n" : slot;
          if (!(role in f)) {
            f[role] = null;
          }
        }
        if (unmatched.length) {
          unmatchedAll.push.apply(unmatchedAll, unmatched);
          f.ext = { rest: { text: unmatched.join(" ") } };
        }
        ROLES.forEach((r) => {
          if (Array.isArray(f[r]) && f[r].length > LIMITS.listItems) {
            f[r] = f[r].slice(0, LIMITS.listItems);
          }
        });
        if (Object.keys(f).length === 1 && !/^(ACC|REJ|ACK|DONE|CAN|BYE)$/.test(stmtAct)) {
          f.head = { text: clause.map((it) => (it.t === "word" ? it.w : valueText(it.v || "?"))).join(" ") || sentence };
        }
        msg.push(f);
      });
      if (!items.length && act) {
        msg.push({ act: act });
      }
    });

    if (!msg.length) {
      return { line: "", envelope: null, coverage: 0, unmatched: [], statements: 0 };
    }
    let env;
    try {
      env = normalizeEnvelope({ iota: 1, msg: msg.slice(0, LIMITS.statements) });
    } catch (e) {
      env = normalizeEnvelope({ iota: 1, msg: [{ act: "INF", head: { text: source } }] });
    }
    return {
      line: toLine(env),
      envelope: env,
      coverage: content ? Math.round((matched / content) * 100) / 100 : 1,
      unmatched: unmatchedAll,
      statements: env.msg.length
    };
  }

  /**
   * Registry concepts and exact literals found in English text, in order.
   * Returns [{ type: "concept", phrase, code } | { type: "literal", value, text }].
   */
  function findConcepts(text, registry) {
    const ix = index(registry);
    const lex = lexicon(ix);
    const tokens = englishTokens(String(text || "").normalize("NFC"));
    const out = [];
    for (let i = 0; i < tokens.length; i++) {
      const tk = tokens[i];
      if (tk.t === "lit") {
        out.push({ type: "literal", value: tk.v, text: valueText(tk.v) });
        continue;
      }
      if (tk.t !== "word") {
        continue;
      }
      for (let n = Math.min(lex.max, 4); n >= 1; n--) {
        const slice = tokens.slice(i, i + n);
        if (slice.length < n || slice.some((x) => x.t !== "word")) {
          continue;
        }
        const phrase = slice.map((x) => x.w).join(" ");
        const hit = (n === 1 ? lemmas(phrase) : [phrase]).find((c) => lex.map.has(c));
        if (hit) {
          out.push({ type: "concept", phrase: slice.map((x) => x.raw).join(" "), code: lex.map.get(hit) });
          i += n - 1;
          break;
        }
      }
    }
    return out;
  }

  /* ------------------------------------------------------------------ */
  /* Conformance vectors                                                 */
  /* ------------------------------------------------------------------ */

  function codesOf(issues) {
    return issues.map((x) => x.code).sort();
  }

  function sameCodes(a, b) {
    return JSON.stringify(a.slice().sort()) === JSON.stringify(b.slice().sort());
  }

  /** Run a vectors document under its own version (doc.iota). Returns { passed, failed, results }. */
  function runVectors(doc, registry) {
    return inMode(doc.iota || VERSION, () => runVectorsIn(doc, registry));
  }

  function runVectorsIn(doc, registry) {
    const results = [];
    (doc.vectors || []).forEach((vec) => {
      const problems = [];
      try {
        if (vec.kind === "parse" || vec.kind === "canonical") {
          const parsed = parseLine(vec.input);
          const line = toLine(parsed.envelope);
          if (vec.line !== undefined && line !== vec.line) {
            problems.push(`line: got ${line}`);
          }
          if (vec.json !== undefined && jcs(parsed.envelope) !== jcs(normalizeEnvelope(vec.json))) {
            problems.push(`json: got ${jcs(parsed.envelope)}`);
          }
          if (vec.json !== undefined && toLine(vec.json) !== line) {
            problems.push("json to line differs");
          }
          if (toLine(parseLine(line).envelope) !== line) {
            problems.push("line round trip differs");
          }
          if (vec.digest !== undefined && digest(parsed.envelope) !== vec.digest) {
            problems.push(`digest: got ${digest(parsed.envelope)}`);
          }
          if (vec.gloss_en !== undefined && gloss(parsed.envelope, registry, "en-US") !== vec.gloss_en) {
            problems.push(`gloss_en: got ${gloss(parsed.envelope, registry, "en-US")}`);
          }
          if (vec.gloss_zh !== undefined && gloss(parsed.envelope, registry, "zh-CN") !== vec.gloss_zh) {
            problems.push(`gloss_zh: got ${gloss(parsed.envelope, registry, "zh-CN")}`);
          }
          if (vec.warnings !== undefined && !sameCodes(codesOf(parsed.warnings), vec.warnings)) {
            problems.push(`warnings: got ${codesOf(parsed.warnings).join(",")}`);
          }
        } else if (vec.kind === "json") {
          const line = toLine(vec.input);
          if (line !== vec.line) {
            problems.push(`line: got ${line}`);
          }
        } else if (vec.kind === "error") {
          const report = validate(vec.input, { registry: registry });
          const errs = report.issues.filter((x) => x.level === "error").map((x) => x.code);
          if (errs[0] !== vec.error) {
            problems.push(`error: got ${errs.join(",") || "none"}`);
          }
        } else if (vec.kind === "validate") {
          const report = validate(vec.input, { registry: registry });
          if (!sameCodes(codesOf(report.issues), vec.issues)) {
            problems.push(`issues: got ${codesOf(report.issues).join(",") || "none"}`);
          }
          if (vec.ok !== undefined && report.ok !== vec.ok) {
            problems.push(`ok: got ${report.ok}`);
          }
        } else if (vec.kind === "session") {
          const session = createSession({ registry: registry });
          vec.input.forEach((msgIn, k) => {
            const report = session.receive(msgIn);
            const want = vec.issues[k] || [];
            if (!sameCodes(codesOf(report.issues), want)) {
              problems.push(`message ${k + 1}: got ${codesOf(report.issues).join(",") || "none"}`);
            }
          });
          if (vec.resolved !== undefined) {
            const resolved = toLine(session.resolve(vec.resolve));
            if (resolved !== vec.resolved) {
              problems.push(`resolved: got ${resolved}`);
            }
          }
          if (vec.level !== undefined && session.level !== vec.level) {
            problems.push(`level: got ${session.level}`);
          }
        } else {
          problems.push(`unknown kind ${vec.kind}`);
        }
      } catch (e) {
        problems.push(`threw ${e.code || e.name}: ${e.message}`);
      }
      results.push({ id: vec.id, ok: !problems.length, problems: problems });
    });
    return { passed: results.filter((r) => r.ok).length, failed: results.filter((r) => !r.ok).length, results: results };
  }

  /* ------------------------------------------------------------------ */
  /* Command line (Node)                                                 */
  /* ------------------------------------------------------------------ */

  function cli(argv) {
    const cand = argv.indexOf("--candidate") !== -1;
    return inMode(cand ? CANDIDATE : VERSION, () => cliIn(argv.filter((a) => a !== "--candidate")));
  }

  function cliIn(args) {
    const fs = require("fs");
    const path = require("path");
    const regPath = path.join(__dirname, "core-registry.json");
    const registry = useRegistry(JSON.parse(fs.readFileSync(regPath, "utf8")));
    const [command, ...rest] = args;
    const arg = rest.join(" ");
    const out = (x) => process.stdout.write((typeof x === "string" ? x : JSON.stringify(x, null, 2)) + "\n");
    try {
      switch (command) {
        case "parse": {
          const p = parseLine(arg);
          out({ line: toLine(p.envelope), json: p.envelope, digest: digest(p.envelope), warnings: p.warnings });
          return 0;
        }
        case "line":
          out(toLine(arg));
          return 0;
        case "json":
          out(jcs(normalizeEnvelope(/^\s*\{/.test(arg) ? arg : parseLine(arg).envelope)));
          return 0;
        case "check": {
          const r = validate(arg, { registry: registry });
          delete r._pending;
          out(r);
          return r.ok ? 0 : 1;
        }
        case "gloss":
          out(gloss(rest[0], registry, rest[1] || "en-US"));
          return 0;
        case "digest":
          out(digest(arg));
          return 0;
        case "from-text":
          out(fromText(arg, registry));
          return 0;
        case "session": {
          const lines = fs.readFileSync(rest[0], "utf8").split(/\r?\n/).filter((l) => l.trim());
          const s = createSession({ registry: registry, version: CAND ? CANDIDATE : VERSION });
          let ok = true;
          lines.forEach((l, i) => {
            const r = s.receive(l);
            ok = ok && r.ok;
            out(`${i + 1} ${r.ok ? "ok  " : "FAIL"} ${r.level} ${codesOf(r.issues).join(",")}  ${l}`);
          });
          return ok ? 0 : 1;
        }
        case "vectors": {
          const doc = JSON.parse(fs.readFileSync(rest[0] || path.join(__dirname, "vectors.json"), "utf8"));
          const r = runVectors(doc, registry);
          r.results.filter((x) => !x.ok).forEach((x) => out(`FAIL ${x.id}: ${x.problems.join("; ")}`));
          out(`${r.passed} passed, ${r.failed} failed (IOTA-1 ${doc.iota || VERSION}, ${registry.id})`);
          return r.failed ? 1 : 0;
        }
        default:
          out([
            `IOTA-1 ${VERSION} reference implementation`,
            "  node iota1.js parse \"ɩ1 REQ review result by human\"   L1 JSON, canonical line, digest",
            "  node iota1.js line '{\"iota\":1,\"msg\":[...]}'           canonical line from L1 JSON",
            "  node iota1.js json \"<line>\"                              RFC 8785 JSON",
            "  node iota1.js check \"<line or JSON>\"                     validation report",
            "  node iota1.js gloss \"<line>\" [en-US|zh-CN]               natural-language gloss",
            "  node iota1.js digest \"<line or JSON>\"                    sha256 digest",
            "  node iota1.js from-text \"<English>\"                      approximate conversion",
            "  node iota1.js session transcript.txt                     check a session, one message per line",
            "  node iota1.js vectors [vectors.json]                     run the conformance vectors (under the file's version)",
            `  add --candidate to use the unpublished candidate ${CANDIDATE}`
          ].join("\n"));
          return command ? 2 : 0;
      }
    } catch (e) {
      if (e instanceof IotaError) {
        out(`error ${e.code}: ${e.message}`);
        return 1;
      }
      throw e;
    }
  }

  const versionOf = (o) => (o && (o.version || (o.session && o.session.version))) || VERSION;

  return {
    VERSION: VERSION,
    CANDIDATE: CANDIDATE,
    VERSIONS: VERSIONS.slice(),
    MARKER: MARKER,
    ACTS: ACTS.slice(),
    ROLES: ROLES.slice(),
    META: META.slice(),
    LEVELS: LEVELS.slice(),
    LIMITS: Object.assign({}, LIMITS),
    IotaError: IotaError,
    useRegistry: useRegistry,
    parseLine: (input, options) => inMode(versionOf(options), () => parseLine(input)),
    normalizeEnvelope: (input, options) => inMode(versionOf(options), () => normalizeEnvelope(input)),
    toLine: (input, options) => inMode(versionOf(options), () => toLine(input, options)),
    jcs: jcs,
    sha256Hex: sha256Hex,
    digest: (input, options) => inMode(versionOf(options), () => digest(input)),
    validate: function (input, options) {
      const r = inMode(versionOf(options), () => validate(input, options));
      delete r._pending;
      return r;
    },
    createSession: createSession,
    gloss: (input, registry, locale, session, options) => inMode(session ? session.version : versionOf(options), () => gloss(input, registry, locale, session)),
    glyphLine: glyphLine,
    fromText: fromText,
    findConcepts: findConcepts,
    concept: function (code, registry) {
      return index(registry).concepts.get(code) || null;
    },
    runVectors: runVectors,
    cli: cli
  };
});
