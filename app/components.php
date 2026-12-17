<?php
/**
 * Interactive tool consoles placed into page content.
 *
 * assets/js/justaniota-tools.js drives them with the IOTA-1 reference
 * implementation (iota-1/iota1.js); everything runs in the browser.
 */

defined( 'JAI_ROOT' ) || exit;

/**
 * Render one component by id ('' when unknown).
 */
function render_component( $id ) {
	tools_on_page( true );

	switch ( (string) $id ) {
		case 'concept-bridge':
			return component_concept_bridge();
		case 'validator-encoder':
			return component_validator_encoder();
		case 'registry-explorer':
			return component_registry_explorer();
		case 'semantic-unit-converter':
			return component_semantic_unit_converter();
		case 'html-keyless-extractor':
			return component_html_keyless_extractor();
	}

	return '';
}

/**
 * Whether a tool console was rendered on this page (so the footer loads the
 * tool scripts). Pass true to record one.
 */
function tools_on_page( $mark = false ) {
	static $used = false;

	if ( $mark ) {
		$used = true;
	}

	return $used;
}

/**
 * Textarea default value: escaped, with newlines kept as &#10;.
 */
function textarea_value( $value ) {
	return str_replace( [ "\r\n", "\r", "\n" ], '&#10;', htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Sample messages offered by the converter.
 */
function converter_samples() {
	return [
		'Run the test suite on branch feature-x and report failures to me by 5pm UTC.',
		'Request human review for the validator result before release.',
		'What is the status of job 4821?',
		'Job 4821 is running and is 62% complete.',
		'Do not delete the backup files.',
		'Let us schedule a 30 minute meeting with the reviewer tomorrow.',
	];
}

function component_concept_bridge() {
	$sample = 'Please review the test results for job 4821 by 17:00 UTC and notify the team.';

	ob_start();
	?>
	<section class="jai-tool-console jai-tool-console--bridge" data-jai-bridge>
		<div class="jai-tool-console__header">
			<p class="section__eyebrow">Concept Bridge Console</p>
			<h2>See which registry concepts a text already contains</h2>
			<p>Paste any text. The console lists the registry core@1 concepts it recognizes, the exact literals it would keep (names, numbers, dates, times, URLs), and any Unicode characters that need attention, before you write an IOTA-1 line.</p>
		</div>
		<div class="jai-tool-console__grid">
			<label class="jai-field">
				<span>Source text</span>
				<textarea data-jai-bridge-source rows="6"><?php echo textarea_value( $sample ); ?></textarea>
			</label>
			<div class="jai-field-row">
				<label class="jai-field">
					<span>Label language</span>
					<select data-jai-bridge-locale>
						<option value="en-US">en-US</option>
						<option value="zh-CN">zh-CN</option>
					</select>
				</label>
				<label class="jai-field">
					<span>Normalization</span>
					<select data-jai-bridge-normalization>
						<option value="NFC">NFC</option>
						<option value="NFKC">NFKC review</option>
					</select>
				</label>
			</div>
			<button class="uaix-button uaix-button--primary" type="button" data-jai-bridge-run>Find concepts</button>
		</div>
		<div class="jai-tool-output" aria-live="polite">
			<div>
				<strong>Summary</strong>
				<pre data-jai-bridge-plain></pre>
			</div>
			<div>
				<strong>Registry concepts and literals</strong>
				<pre data-jai-bridge-registry></pre>
			</div>
			<div>
				<strong>Unicode notes</strong>
				<pre data-jai-bridge-warnings></pre>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

function component_validator_encoder() {
	$sample  = 'ɩ1 REQ run test in feature-x REQ report fail to me due 17:00Z | id=m1';
	$invalid = 'ɩ1 REQ review result by human by agent max 5parsecs';
	$session = implode(
		"\n",
		[
			'ɩ1 HI | v=1.0.0-alpha.2',
			'HI',
			'DEF $b feature-x DEF x.triage "sort new issues by urgency" | id=m1',
			'REQ run test in $b | id=m2',
			'ACC',
			'DONE test in $b is fail n 3 INF fail is #test_login_timeout',
			'REQ x.triage issue',
			'BYE',
		]
	);

	ob_start();
	?>
	<section class="jai-tool-console jai-tool-console--validator" data-jai-validator data-jai-validator-sample="<?php echo h( $sample ); ?>" data-jai-validator-invalid-sample="<?php echo h( $invalid ); ?>" data-jai-validator-session-sample="<?php echo h( $session ); ?>">
		<div class="jai-tool-console__header">
			<p class="section__eyebrow">Validator / Encoder</p>
			<h2>Check an IOTA-1 message or a whole session</h2>
			<p>Paste one line, one JSON envelope, or several lines (a session transcript, one message per line). The validator runs the IOTA-1 1.0.0-alpha.2 reference implementation against registry core@1 and shows every issue code, the canonical line, the JSON form, the digest and the glosses.</p>
		</div>
		<label class="jai-field">
			<span>Line, JSON envelope or transcript</span>
			<textarea data-jai-validator-input rows="9"><?php echo textarea_value( $sample ); ?></textarea>
		</label>
		<div class="jai-tool-actions">
			<button class="uaix-button uaix-button--primary" type="button" data-jai-validator-run>Validate</button>
			<button class="uaix-button uaix-button--secondary" type="button" data-jai-validator-sample>Sample line</button>
			<button class="uaix-button uaix-button--secondary" type="button" data-jai-validator-invalid>Invalid sample</button>
			<button class="uaix-button uaix-button--secondary" type="button" data-jai-validator-session>Session sample</button>
		</div>
		<div class="jai-tool-output" aria-live="polite">
			<div>
				<strong>Report</strong>
				<pre data-jai-validator-report></pre>
			</div>
			<div>
				<strong>Canonical forms</strong>
				<pre data-jai-validator-encoded></pre>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

function component_registry_explorer() {
	ob_start();
	?>
	<section class="jai-tool-console jai-tool-console--registry" data-jai-registry>
		<div class="jai-tool-console__header">
			<p class="section__eyebrow">Registry Explorer</p>
			<h2>Search registry core@1</h2>
			<p>Every code an IOTA-1 line can use without a DEF. Search by code, English or Chinese label, synonym or definition, and filter by kind. Glyphs are shown for people; lines always use the codes.</p>
		</div>
		<div class="jai-tool-console__grid">
			<label class="jai-field">
				<span>Search registry</span>
				<input type="search" data-jai-registry-query value="review" autocomplete="off">
			</label>
			<label class="jai-field">
				<span>Kind</span>
				<select data-jai-registry-mode>
					<option value="all">All concepts</option>
					<option value="action">Actions</option>
					<option value="thing">Things</option>
					<option value="party">Parties</option>
					<option value="state">States</option>
					<option value="quality">Qualities</option>
					<option value="time">Times</option>
					<option value="flag">Flags</option>
					<option value="error">Error codes</option>
					<option value="acts">Acts</option>
					<option value="roles">Role words</option>
					<option value="units">Units</option>
				</select>
			</label>
			<button class="uaix-button uaix-button--primary" type="button" data-jai-registry-run>Search</button>
		</div>
		<div class="jai-tool-output" aria-live="polite">
			<div>
				<strong>Matches</strong>
				<pre data-jai-registry-results></pre>
			</div>
			<div>
				<strong>Records</strong>
				<div class="jai-registry-cards" data-jai-registry-cards></div>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

function component_semantic_unit_converter() {
	$samples = converter_samples();

	ob_start();
	?>
	<section class="jai-tool-console jai-tool-console--converter" data-jai-converter>
		<div class="jai-tool-console__header">
			<p class="section__eyebrow">JustAnIota Converter</p>
			<h2>English in, IOTA-1 out</h2>
			<p>Write a message the way you would send it to another agent. The converter builds the IOTA-1 line, shows any words it could not match, and compares sizes with the same message as English and as JSON. English to line is approximate; line to JSON and to English or Chinese is exact.</p>
		</div>
		<div class="jai-tool-console__grid">
			<label class="jai-field">
				<span>English message</span>
				<textarea data-jai-converter-source rows="4"><?php echo textarea_value( $samples[0] ); ?></textarea>
			</label>
			<div class="jai-field-row">
				<label class="jai-field">
					<span>Sample</span>
					<select data-jai-converter-sample>
						<?php foreach ( $samples as $i => $sample ) : ?>
							<option value="<?php echo (int) $i; ?>"><?php echo h( $sample ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label class="jai-field">
					<span>Decode a line or JSON envelope</span>
					<textarea data-jai-converter-decode rows="3" placeholder="<?php echo h( 'ɩ1 ASK status of job-4821 is ?' ); ?>"></textarea>
				</label>
			</div>
			<div class="jai-tool-actions">
				<button class="uaix-button uaix-button--primary" type="button" data-jai-converter-run>Convert</button>
				<button class="uaix-button uaix-button--secondary" type="button" data-jai-converter-decode-run>Decode</button>
			</div>
		</div>
		<div class="jai-tool-output" aria-live="polite">
			<div>
				<strong>IOTA-1 line</strong>
				<pre data-jai-converter-encoded></pre>
			</div>
			<div>
				<strong>Size</strong>
				<pre data-jai-converter-analysis></pre>
			</div>
			<div>
				<strong>Gloss</strong>
				<pre data-jai-converter-decoded></pre>
			</div>
			<div>
				<strong>JSON form (L1)</strong>
				<pre data-jai-converter-envelope></pre>
			</div>
			<div>
				<strong>Glyph view (display only)</strong>
				<pre data-jai-converter-pua></pre>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

function component_html_keyless_extractor() {
	$sample = '<article data-record="demo"><h1>Request human review</h1><p>Validate the registry result before release.</p><a href="/tools/validator">Open validator</a></article>';

	ob_start();
	?>
	<section class="jai-tool-console jai-tool-console--html-keyless" data-jai-html-keyless>
		<div class="jai-tool-console__header">
			<p class="section__eyebrow">HTML Keyless Extractor</p>
			<h2>Turn HTML into a reviewable keyless candidate</h2>
			<p>This browser-only prototype parses pasted HTML as untrusted source evidence, removes scripts, styles, comments, hidden fields, and other active markup from the visible-text candidate, normalizes the text, then emits a compact demonstration payload that still depends on declared registry meaning.</p>
		</div>
		<div class="jai-tool-console__grid">
			<label class="jai-field">
				<span>HTML source</span>
				<textarea data-jai-html-source rows="8"><?php echo textarea_value( $sample ); ?></textarea>
			</label>
			<div class="jai-field-row">
				<label class="jai-field">
					<span>Normalization</span>
					<select data-jai-html-normalization>
						<option value="NFC">NFC</option>
						<option value="NFKC">NFKC</option>
					</select>
				</label>
				<label class="jai-field">
					<span>Output view</span>
					<select data-jai-html-view>
						<option value="optimized">optimized keyless</option>
						<option value="lossless">lossless with spans</option>
					</select>
				</label>
			</div>
			<button class="uaix-button uaix-button--primary" type="button" data-jai-html-run>Extract keyless artifact</button>
		</div>
		<div class="jai-tool-output" aria-live="polite">
			<div>
				<strong>Raw DOM evidence</strong>
				<pre data-jai-html-raw></pre>
			</div>
			<div>
				<strong>Cleaned text record</strong>
				<pre data-jai-html-clean></pre>
			</div>
			<div>
				<strong>Keyless array</strong>
				<pre data-jai-html-keyless-output></pre>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
