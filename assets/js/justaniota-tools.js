/*
 * JustAnIota browser tools: Converter, Concept Bridge, Validator / Encoder,
 * Registry Explorer and HTML Keyless Extractor. They run on the IOTA-1
 * reference implementation (iota-1/iota1.js, window.IOTA1) and registry core@1.
 * Nothing is sent to a server.
 */
(function () {
  "use strict";

  const script = document.currentScript;
  const registryUrl = (script && script.getAttribute("data-registry")) || "/iota-1/core-registry.json";

  /* ------------------------------------------------------------------ */
  /* DOM helpers                                                         */
  /* ------------------------------------------------------------------ */

  function textOf(scope, selector) {
    const node = scope.querySelector(selector);
    return node ? node.value || node.textContent || "" : "";
  }

  function write(scope, selector, value) {
    const node = scope.querySelector(selector);

    if (node) {
      node.textContent = value;
    }
  }

  function writeHtml(scope, selector, value) {
    const node = scope.querySelector(selector);

    if (node) {
      node.innerHTML = value;
    }
  }

  function escapeHtml(value) {
    return String(value === undefined || value === null ? "" : value)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function on(scope, selector, event, handler) {
    const node = scope.querySelector(selector);

    if (node) {
      node.addEventListener(event, handler);
    }
  }

  function bytes(text) {
    return new TextEncoder().encode(String(text || "")).length;
  }

  function glyphOf(entry) {
    return entry && entry.glyph ? String.fromCodePoint(parseInt(entry.glyph.slice(2), 16)) : "";
  }

  /* ------------------------------------------------------------------ */
  /* Unicode notes                                                       */
  /* ------------------------------------------------------------------ */

  function normalizeText(value, form) {
    if (!value || typeof value.normalize !== "function") {
      return value || "";
    }

    try {
      return value.normalize(form === "NFKC" ? "NFKC" : "NFC");
    } catch (error) {
      return value;
    }
  }

  function hasCodePoint(value, ranges) {
    for (const char of value) {
      const codePoint = char.codePointAt(0);

      if (ranges.some(([start, end]) => codePoint >= start && codePoint <= end)) {
        return true;
      }
    }

    return false;
  }

  function unicodeNotes(value) {
    const notes = [];

    if (!value.trim()) {
      notes.push("Input is empty.");
    }

    if (value !== value.normalize("NFC")) {
      notes.push("Not in NFC. IOTA-1 lines are NFC; the canonical form normalizes.");
    }

    if (hasCodePoint(value, [[0xe000, 0xf8ff], [0xf0000, 0xffffd], [0x100000, 0x10fffd]])) {
      notes.push("Private-use characters found. They carry no public meaning; keep them inside text literals only.");
    }

    if (hasCodePoint(value, [[0x202a, 0x202e], [0x2066, 0x2069]])) {
      notes.push("Bidirectional control characters found. They change how text displays without changing what it says.");
    }

    if (hasCodePoint(value, [[0xfe00, 0xfe0f], [0xe0100, 0xe01ef]])) {
      notes.push("Variation selectors found. They change glyph appearance only.");
    }

    if (hasCodePoint(value, [[0x200b, 0x200f], [0x2060, 0x2064], [0xfeff, 0xfeff]])) {
      notes.push("Invisible formatting characters found.");
    }

    return notes;
  }

  /* ------------------------------------------------------------------ */
  /* Converter                                                           */
  /* ------------------------------------------------------------------ */

  function percent(part, whole) {
    if (!whole) {
      return "";
    }
    const saved = Math.round((1 - part / whole) * 100);
    return saved >= 0 ? `${saved}% smaller` : `${-saved}% larger`;
  }

  function showMessage(scope, envelope, I) {
    const line = I.toLine(envelope);
    write(scope, "[data-jai-converter-decoded]", `${I.gloss(envelope, null, "en-US")}\n${I.gloss(envelope, null, "zh-CN")}`);
    write(scope, "[data-jai-converter-envelope]", `${JSON.stringify(envelope, null, 2)}\n\ndigest ${I.digest(envelope)}`);
    write(scope, "[data-jai-converter-pua]", I.glyphLine(envelope));
    return line;
  }

  function initConverter(scope, I) {
    const samples = Array.from(scope.querySelectorAll("[data-jai-converter-sample] option")).map((o) => o.textContent);

    const convert = () => {
      const source = textOf(scope, "[data-jai-converter-source]").trim();
      const result = I.fromText(source);

      if (!result.envelope) {
        write(scope, "[data-jai-converter-encoded]", "Type an English message to convert.");
        ["analysis", "decoded", "envelope", "pua"].forEach((k) => write(scope, `[data-jai-converter-${k}]`, ""));
        return;
      }

      const line = showMessage(scope, result.envelope, I);
      const session = I.toLine(result.envelope, { marker: false });
      const json = I.jcs(result.envelope);
      const report = I.validate(result.envelope);
      const issues = report.issues.map((x) => `${x.level} ${x.code}: ${x.message}`);

      write(scope, "[data-jai-converter-encoded]", [
        line,
        "",
        `Coverage ${Math.round(result.coverage * 100)}%${result.unmatched.length ? ` · not matched: ${result.unmatched.join(" ")}` : ""}`,
        issues.length ? issues.join("\n") : "Valid IOTA-1 1.0.0-alpha.2."
      ].join("\n"));

      const english = bytes(source);
      write(scope, "[data-jai-converter-analysis]", [
        `English: ${english} bytes`,
        `JSON (L1): ${bytes(json)} bytes`,
        `IOTA-1 line: ${bytes(line)} bytes`,
        `  ${percent(bytes(line), bytes(json))} than JSON`,
        `  ${percent(bytes(line), english)} than English`,
        `In an open session: ${bytes(session)} bytes (no marker)`,
        "",
        "Token counts from real tokenizers are on the Benchmarks page."
      ].join("\n"));
    };

    const decode = () => {
      const input = textOf(scope, "[data-jai-converter-decode]").trim();

      if (!input) {
        write(scope, "[data-jai-converter-decoded]", "Paste an IOTA-1 line or JSON envelope to decode.");
        return;
      }

      const report = I.validate(input);

      if (!report.envelope) {
        write(scope, "[data-jai-converter-decoded]", report.issues.map((x) => `${x.level} ${x.code}: ${x.message}`).join("\n"));
        return;
      }

      const line = showMessage(scope, report.envelope, I);
      write(scope, "[data-jai-converter-encoded]", [line, "", report.issues.length ? report.issues.map((x) => `${x.level} ${x.code}: ${x.message}`).join("\n") : "Valid IOTA-1 1.0.0-alpha.2."].join("\n"));
    };

    on(scope, "[data-jai-converter-run]", "click", convert);
    on(scope, "[data-jai-converter-decode-run]", "click", decode);
    on(scope, "[data-jai-converter-sample]", "change", (event) => {
      const node = scope.querySelector("[data-jai-converter-source]");
      if (node) {
        node.value = samples[Number(event.target.value)] || "";
      }
      convert();
    });
    convert();
  }

  /* ------------------------------------------------------------------ */
  /* Concept Bridge                                                      */
  /* ------------------------------------------------------------------ */

  function initBridge(scope, I) {
    const run = () => {
      const source = textOf(scope, "[data-jai-bridge-source]");
      const locale = textOf(scope, "[data-jai-bridge-locale]") || "en-US";
      const lang = /^zh/.test(locale) ? "zh" : "en";
      const normalization = textOf(scope, "[data-jai-bridge-normalization]") || "NFC";
      const normalized = normalizeText(source, normalization);
      const found = I.findConcepts(normalized);
      const concepts = found.filter((x) => x.type === "concept");
      const literals = found.filter((x) => x.type === "literal");
      const words = (normalized.match(/[\p{L}\p{N}][\p{L}\p{N}'_-]*/gu) || []).length;

      write(scope, "[data-jai-bridge-plain]", [
        `Words: ${words}`,
        `Registry concepts: ${concepts.length} (core@1)`,
        `Exact literals: ${literals.length}`,
        normalization === "NFKC" && normalized !== source.normalize("NFC") ? "NFKC changed this text; IOTA-1 keeps NFC, so check the difference before reuse." : `Normalization: ${normalization}`
      ].join("\n"));

      write(scope, "[data-jai-bridge-registry]", found.length ? found.map((x) => {
        if (x.type === "literal") {
          return `literal  ${x.text}`;
        }
        const c = I.concept(x.code);
        return `${(glyphOf(c) || " ").padEnd(2)} ${x.code.padEnd(14)} ${c.kind.padEnd(8)} ${c[lang]}  ← "${x.phrase}"`;
      }).join("\n") : "No registry concepts or literals found.");

      const notes = unicodeNotes(source);
      write(scope, "[data-jai-bridge-warnings]", notes.length ? notes.join("\n") : "No Unicode issues.");
    };

    on(scope, "[data-jai-bridge-run]", "click", run);
    on(scope, "[data-jai-bridge-source]", "input", run);
    on(scope, "[data-jai-bridge-locale]", "change", run);
    on(scope, "[data-jai-bridge-normalization]", "change", run);
    run();
  }

  /* ------------------------------------------------------------------ */
  /* Validator / Encoder                                                 */
  /* ------------------------------------------------------------------ */

  function describe(report) {
    return report.issues.length ? report.issues.map((x) => `  ${x.level} ${x.code}${x.at !== undefined ? ` at ${x.at}` : ""}: ${x.message}`).join("\n") : "  no issues";
  }

  function initValidator(scope, I) {
    const input = scope.querySelector("[data-jai-validator-input]");

    const run = () => {
      const raw = textOf(scope, "[data-jai-validator-input]").replace(/\r/g, "").trim();

      if (!raw) {
        write(scope, "[data-jai-validator-report]", "Paste a line, a JSON envelope or a transcript.");
        write(scope, "[data-jai-validator-encoded]", "");
        return;
      }

      const lines = /^\s*\{/.test(raw) ? [raw] : raw.split("\n").filter((l) => l.trim());

      if (lines.length === 1) {
        const report = I.validate(lines[0]);
        write(scope, "[data-jai-validator-report]", [
          report.ok ? "VALID" : "INVALID",
          `level ${report.level}${report.marker === false ? " (no marker)" : ""}`,
          describe(report)
        ].join("\n"));
        write(scope, "[data-jai-validator-encoded]", report.line ? [
          "Canonical line", report.line, "",
          "RFC 8785 JSON", report.json, "",
          "Digest", report.digest, "",
          "Gloss", report.gloss["en-US"], report.gloss["zh-CN"]
        ].join("\n") : "Fix the syntax error to see canonical forms.");
        return;
      }

      const session = I.createSession();
      const out = [];
      let ok = 0;
      let level = null;
      lines.forEach((line, k) => {
        const report = session.receive(line);
        level = session.level || level;
        ok += report.ok ? 1 : 0;
        out.push(`${String(k + 1).padStart(2)} ${report.ok ? "ok  " : "FAIL"} ${line}`);
        if (report.issues.length) {
          out.push(describe(report).replace(/^ {2}/gm, "      "));
        }
      });
      write(scope, "[data-jai-validator-report]", [`Session: ${ok} of ${lines.length} messages valid`, `negotiated level: ${level || "none (no HI exchange)"}`, "", ...out].join("\n"));
      const last = session.log[session.log.length - 1];
      write(scope, "[data-jai-validator-encoded]", [
        `Aliases: ${Object.keys(session.aliases).map((a) => `$${a}`).join(" ") || "none"}`,
        `Session concepts: ${Object.keys(session.concepts).join(" ") || "none"}`,
        "",
        "Glosses",
        ...session.log.filter((r) => r.gloss).map((r) => r.gloss["en-US"]),
        last && last.session && !last.session.open ? "\nSession closed." : ""
      ].join("\n"));
    };

    const load = (attribute) => () => {
      if (input) {
        input.value = scope.getAttribute(attribute) || "";
      }
      run();
    };

    on(scope, "[data-jai-validator-run]", "click", run);
    on(scope, "[data-jai-validator-sample]", "click", load("data-jai-validator-sample"));
    on(scope, "[data-jai-validator-invalid]", "click", load("data-jai-validator-invalid-sample"));
    on(scope, "[data-jai-validator-session]", "click", load("data-jai-validator-session-sample"));
    run();
  }

  /* ------------------------------------------------------------------ */
  /* Registry Explorer                                                   */
  /* ------------------------------------------------------------------ */

  function initRegistry(scope, I, registry) {
    const card = (title, rows, copy) => `
      <article class="jai-registry-card">
        <h3>${escapeHtml(title)}</h3>
        <dl>${rows.filter((r) => r[1] !== undefined && r[1] !== "").map((r) => `<dt>${escapeHtml(r[0])}</dt><dd>${r[2] ? r[1] : escapeHtml(r[1])}</dd>`).join("")}</dl>
        ${copy ? `<button type="button" class="uaix-button uaix-button--secondary jai-copy-mini" data-jai-copy="${escapeHtml(copy)}">Copy</button>` : ""}
      </article>`;

    const run = () => {
      const query = textOf(scope, "[data-jai-registry-query]").trim().toLowerCase();
      const mode = textOf(scope, "[data-jai-registry-mode]") || "all";
      const match = (fields) => !query || fields.join(" ").toLowerCase().includes(query);
      let cards = [];
      let count = 0;

      if (mode === "acts") {
        const hits = registry.acts.filter((a) => match([a.code, a.en, a.zh, a.gloss]));
        count = hits.length;
        cards = hits.map((a) => card(a.code, [["Meaning", a.gloss], ["English", a.en], ["Chinese", a.zh]], a.code));
      } else if (mode === "roles") {
        const hits = registry.roles.filter((r) => match([r.code, r.en, r.zh, r.gloss]));
        count = hits.length;
        cards = hits.map((r) => card(r.code, [["Meaning", r.gloss], ["Order", String(r.order)], ["English", r.en_t.replace("{}", "…")], ["Chinese", r.zh_t.replace("{}", "…")]], r.code));
      } else if (mode === "units") {
        const hits = registry.units.filter((u) => match([u.code, u.en, u.zh]));
        count = hits.length;
        cards = hits.map((u) => card(u.code, [["English", u.en], ["Chinese", u.zh], ["Example", `30${u.code}`]], u.code));
      } else {
        const hits = registry.concepts.filter((c) => (mode === "all" || c.kind === mode) && match([c.code, c.en, c.zh, c.gloss, (c.syn || []).join(" ")]));
        count = hits.length;
        cards = hits.slice(0, 60).map((c) => card(`${glyphOf(c) ? glyphOf(c) + " " : ""}${c.code}`, [
          ["Kind", c.kind],
          ["English", c.en],
          ["Chinese", c.zh],
          ["Definition", c.gloss],
          ["Synonyms", (c.syn || []).join(", ")],
          ["Glyph", c.glyph ? `${c.glyph} (display only)` : ""]
        ], c.code));
      }

      write(scope, "[data-jai-registry-results]", [
        `${registry.id} · ${count} match${count === 1 ? "" : "es"}${count > 60 && cards.length === 60 ? " (first 60 shown)" : ""}`,
        `Registry: ${registry.concepts.length} concepts, ${registry.acts.length} acts, ${registry.roles.length} role words, ${registry.units.length} units.`,
        "Codes are never reused with a different meaning; new versions only add."
      ].join("\n"));
      writeHtml(scope, "[data-jai-registry-cards]", cards.join("") || "<p>No matches.</p>");
    };

    on(scope, "[data-jai-registry-run]", "click", run);
    on(scope, "[data-jai-registry-query]", "input", run);
    on(scope, "[data-jai-registry-mode]", "change", run);
    run();
  }

  /* ------------------------------------------------------------------ */
  /* HTML Keyless Extractor                                              */
  /* ------------------------------------------------------------------ */

  function cleanWhitespace(value) {
    return String(value || "").replace(/\s+/g, " ").trim();
  }

  function tagInventory(source) {
    const tags = {};

    String(source || "").replace(/<\/?\s*([a-z][a-z0-9:-]*)\b/gi, (match, tag) => {
      const key = String(tag || "").toLowerCase();
      tags[key] = (tags[key] || 0) + 1;

      return match;
    });

    return Object.keys(tags).sort().map((tag) => [tag, tags[tag]]);
  }

  function visibleHtmlText(source) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(String(source || ""), "text/html");
    const warnings = [];

    if (/<script\b/i.test(source)) {
      warnings.push("Raw source contains script. Script is excluded from the cleaned visible-text candidate.");
    }

    if (/\son[a-z]+\s*=/i.test(source)) {
      warnings.push("Raw source contains inline event attributes. Treat the source as untrusted until reviewed.");
    }

    const walker = doc.createTreeWalker(doc, NodeFilter.SHOW_COMMENT);
    const comments = [];

    while (walker.nextNode()) {
      comments.push(walker.currentNode);
    }

    comments.forEach((node) => node.parentNode && node.parentNode.removeChild(node));
    doc.querySelectorAll("script, style, noscript, template, input[type='hidden'], [hidden], [aria-hidden='true']").forEach((node) => node.remove());

    const links = Array.from(doc.querySelectorAll("a[href]")).slice(0, 12).map((link) => [
      cleanWhitespace(link.textContent),
      link.getAttribute("href") || ""
    ]);

    return {
      text: cleanWhitespace(doc.body ? doc.body.textContent || "" : doc.documentElement.textContent || ""),
      title: cleanWhitespace(doc.querySelector("title") ? doc.querySelector("title").textContent : ""),
      links,
      warnings
    };
  }

  function splitTextUnits(value) {
    const matches = cleanWhitespace(value).match(/[^.!?\n]+[.!?]?/g) || [];

    return matches.map(cleanWhitespace).filter(Boolean);
  }

  function unitSpans(text, units) {
    let cursor = 0;

    return units.map((unit, index) => {
      const start = text.indexOf(unit, cursor);
      const offset = start >= 0 ? start : cursor;
      cursor = offset + unit.length;

      return [index, offset, unit.length];
    });
  }

  function buildHtmlKeylessArtifact(scope, I, registry) {
    const source = textOf(scope, "[data-jai-html-source]");
    const normalization = textOf(scope, "[data-jai-html-normalization]") || "NFC";
    const view = textOf(scope, "[data-jai-html-view]") || "optimized";
    const parsed = visibleHtmlText(source);
    const normalized = normalizeText(parsed.text, normalization);
    const units = splitTextUnits(normalized);
    const concepts = [];
    I.findConcepts(normalized).forEach((x) => {
      if (x.type === "concept" && concepts.indexOf(x.code) === -1) {
        concepts.push(x.code);
      }
    });
    const warnings = [
      ...parsed.warnings,
      ...unicodeNotes(normalized).filter((note) => note !== "Input is empty.")
    ];

    if (!units.length) {
      warnings.push("No visible text units were extracted from the HTML source.");
    }

    warnings.push("Keyless array order is defined by the jai.html.keyless.v0 layout; it is not self-describing without it.");

    const tags = tagInventory(source);
    const raw = {
      source_chars: source.length,
      tag_inventory: tags,
      title: parsed.title,
      links: parsed.links,
      parser: "browser DOMParser text/html",
      raw_is_untrusted_input: true
    };
    const cleaned = {
      normalization,
      visible_text: normalized,
      units,
      registry_concepts: concepts.map((code) => ({ code, en: I.concept(code).en })),
      warnings
    };
    const keyless = [
      "jai.html.keyless.v0",
      ["iota", I.VERSION, registry.id],
      ["html", source.length, tags],
      ["text", normalization, units],
      ["concepts", concepts],
      ["warnings", warnings]
    ];

    if (view === "lossless") {
      keyless.push(["spans", unitSpans(normalized, units)]);
      keyless.push(["links", parsed.links]);
    }

    return { raw, cleaned, keyless };
  }

  function initHtmlKeyless(scope, I, registry) {
    const run = () => {
      const artifact = buildHtmlKeylessArtifact(scope, I, registry);

      write(scope, "[data-jai-html-raw]", JSON.stringify(artifact.raw, null, 2));
      write(scope, "[data-jai-html-clean]", JSON.stringify(artifact.cleaned, null, 2));
      write(scope, "[data-jai-html-keyless-output]", JSON.stringify(artifact.keyless, null, 2));
    };

    on(scope, "[data-jai-html-run]", "click", run);
    on(scope, "[data-jai-html-source]", "input", run);
    on(scope, "[data-jai-html-normalization]", "change", run);
    on(scope, "[data-jai-html-view]", "change", run);
    run();
  }

  /* ------------------------------------------------------------------ */
  /* Copy buttons and start-up                                           */
  /* ------------------------------------------------------------------ */

  document.addEventListener("click", (event) => {
    const button = event.target && event.target.closest ? event.target.closest("[data-jai-copy]") : null;

    if (!button || !navigator.clipboard || !navigator.clipboard.writeText) {
      return;
    }

    navigator.clipboard.writeText(button.getAttribute("data-jai-copy") || "").then(() => {
      const label = button.textContent;
      button.textContent = "Copied";
      window.setTimeout(() => {
        button.textContent = label;
      }, 1200);
    });
  });

  function start(registry) {
    const I = window.IOTA1;
    I.useRegistry(registry);
    document.querySelectorAll("[data-jai-converter]").forEach((scope) => initConverter(scope, I));
    document.querySelectorAll("[data-jai-bridge]").forEach((scope) => initBridge(scope, I));
    document.querySelectorAll("[data-jai-validator]").forEach((scope) => initValidator(scope, I));
    document.querySelectorAll("[data-jai-registry]").forEach((scope) => initRegistry(scope, I, registry));
    document.querySelectorAll("[data-jai-html-keyless]").forEach((scope) => initHtmlKeyless(scope, I, registry));
  }

  function failAll(message) {
    document.querySelectorAll(".jai-tool-console .jai-tool-output pre").forEach((node) => {
      node.textContent = message;
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    if (!document.querySelector(".jai-tool-console")) {
      return;
    }

    if (!window.IOTA1) {
      failAll("The IOTA-1 reference implementation (iota1.js) did not load.");
      return;
    }

    fetch(registryUrl)
      .then((response) => {
        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
      })
      .then(start)
      .catch((error) => failAll(`Registry core@1 could not be loaded (${error.message}).`));
  });
})();
