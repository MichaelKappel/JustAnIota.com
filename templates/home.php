<?php
/**
 * Front page (ported from template-parts/home-surface.php).
 */

defined( 'JAI_ROOT' ) || exit;

$logo        = image_asset( 'assets/brand/justaniota-official-lockup-640.png' );
$logo_srcset = [];

foreach ( [ 640, 1280 ] as $logo_width ) {
	$candidate = 'assets/brand/justaniota-official-lockup-' . $logo_width . '.png';

	if ( is_file( JAI_ROOT . '/' . $candidate ) ) {
		$logo_srcset[] = asset_url( $candidate ) . ' ' . $logo_width . 'w';
	}
}

$status_items = [
	[ 'Brand', 'ɩ.com' ],
	[ 'Canonical domain', 'JustAnIota.com' ],
	[ 'Protocol authority', 'UAIX.org / UAI-1' ],
	[ 'IOTA-1 authority', 'ɩ≃1 profile and tools' ],
];

$record_cards = [
	[ 'Specification', 'IOTA-1 (ɩ≃1) 1.0.0-alpha.2', 'The compact line, its exact JSON form, sessions, errors, registry core@1 and conformance vectors.', 'specification/iota-1' ],
	[ 'Registry', 'Meaning lives in mappings', 'Unicode carries text. Registry records, schemas, examples, and validators carry public meaning.', 'registry' ],
	[ 'Tools', 'IOTA-1 converter and validator', 'Turn English into IOTA-1 lines, compare sizes, validate lines, JSON and whole sessions, and search the registry.', 'tools' ],
	[ 'Governance', 'IOTA-1 and UAI boundary', 'JustAnIota governs IOTA-1 profile records, tools, registries, and claims. UAIX.org controls UAI-1.', 'governance' ],
];

$strategy_cards = [
	[ 'Position', 'Compact messages with evidence attached', 'JustAnIota is best framed as implementation infrastructure for reviewable AI handoffs, not as a model provider or universal language.', 'about/strategic-positioning' ],
	[ 'Best fit', 'Agents, edge AI, and regulated workflows', 'The approach is strongest where compact payloads still need provenance, registry meaning, validator output, and human review.', 'about/strategic-positioning' ],
	[ 'Measured', 'Results published as measured', 'IOTA-1 lines use far fewer tokens than the same messages as JSON. In the first agent test, IOTA-1 completed every task and kept every literal, but used more tokens than concise English.', 'specification/agent-test-kit' ],
	[ 'Evidence next', 'Protocol5 ranking and vector evidence', 'Protocol5 can feed read-only status, seed-vs-SQL ranking, source-atlas counts, vector coverage, unknown rate, and drift back into the IOTA-1 record.', 'implementations/wordpress-and-protocol5' ],
];
?>

<main id="primary" class="site-content site-content--home">
	<section class="front-masthead">
		<div class="uaix-container front-masthead__grid">
			<div class="front-masthead__main">
				<p class="entry-kicker">ɩ.com JustAnIota public surface</p>

				<div class="front-plate">
					<p class="front-plate__label">Plain-English definition</p>
					<p class="front-plate__statement">JustAnIota is the public authority surface for IOTA-1 (ɩ≃1), a compact, structured AI-message profile built on Unicode constraints, registries, canonicalization, and validation.</p>
					<div class="front-plate__meta">
						<span>Unicode-native</span>
						<span>Registry-backed</span>
						<span>Validator-first</span>
					</div>
				</div>

				<?php if ( $logo ) : ?>
					<img class="iota-lockup iota-lockup--official" src="<?php echo h( $logo['url'] ); ?>"<?php echo $logo_srcset ? ' srcset="' . h( implode( ', ', $logo_srcset ) ) . '"' : ''; ?> sizes="(max-width: 760px) 92vw, 640px" width="<?php echo (int) $logo['width']; ?>" height="<?php echo (int) $logo['height']; ?>" alt="Official JustAnIota / ɩ.com logo" decoding="async" fetchpriority="high">
				<?php else : ?>
					<div class="iota-lockup iota-lockup--text" role="img" aria-label="ɩ.com JustAnIota, canonical host JustAnIota.com">
						<div class="iota-lockup__glyph" aria-hidden="true">ɩ</div>
						<div class="iota-lockup__copy">
							<p class="iota-lockup__domain">ɩ.com</p>
							<p class="iota-lockup__protocol">JustAnIota</p>
							<p class="iota-lockup__host">JustAnIota.com canonical host</p>
						</div>
					</div>
				<?php endif; ?>

				<h1 class="front-masthead__title">ɩ.com is the authority home for IOTA-1 (ɩ≃1).</h1>
				<?php
				$jai_bench    = json_decode( (string) @file_get_contents( JAI_ROOT . '/iota-1/benchmark.json' ), true );
				$jai_vs_json  = isset( $jai_bench['summary']['o200k_base']['line_session_vs_json_pct'] ) ? (int) round( $jai_bench['summary']['o200k_base']['line_session_vs_json_pct'] ) : 0;
				?>
				<p class="front-masthead__lede">IOTA-1 lets AI agents hand work to each other in short, exact lines that any program can check<?php echo $jai_vs_json ? h( ', using ' . $jai_vs_json . '% fewer tokens than the same messages as JSON' ) : ''; ?>, with every name, number and time kept exactly. JustAnIota publishes the format, its registry, tests and tools; UAIX.org controls UAI-1.</p>

				<div class="front-masthead__actions">
					<a class="uaix-button uaix-button--primary" href="<?php echo h( page_url( 'tools/encoder' ) ); ?>">Open JustAnIota Converter</a>
					<a class="uaix-button uaix-button--secondary" href="<?php echo h( page_url( 'tools/validator' ) ); ?>">Open Validator</a>
					<a class="uaix-button uaix-button--ghost" href="<?php echo h( page_url( 'specification/iota-1' ) ); ?>">Read the IOTA-1 Specification</a>
				</div>

				<div class="front-facts">
					<?php foreach ( $status_items as $item ) : ?>
						<div class="front-facts__item">
							<span><?php echo h( $item[0] ); ?></span>
							<strong><?php echo h( $item[1] ); ?></strong>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<aside class="front-masthead__aside">
				<section class="institutional-card institutional-card--accent institutional-card--dense">
					<p class="institutional-card__label">Current authority surface</p>
					<h2>IOTA-1 profile and tool record</h2>
					<p>The public record is organized around explicit semantics, Unicode and ISO 10646 constraints, deterministic registries, phrase-aware review, seed-vs-SQL evidence, read-only API boundaries, canonicalization, and validator-backed examples.</p>
					<dl class="front-release-panel">
						<div>
							<dt>Status</dt>
							<dd>Local Studio build</dd>
						</div>
						<div>
							<dt>Active host</dt>
							<dd>JustAnIota.com</dd>
						</div>
						<div>
							<dt>IOTA-1 role</dt>
							<dd>Profile authority</dd>
						</div>
						<div>
							<dt>Attribution</dt>
							<dd>Michael Joseph Kappel, MCP</dd>
						</div>
					</dl>
					<p class="iota-rail-note">The short domain ɩ.com redirects to JustAnIota.com.</p>
				</section>

				<section class="institutional-card institutional-card--dense">
					<p class="institutional-card__label">Example message</p>
					<h2>One message, three forms</h2>
					<div class="iota-sample">
						<pre><code>ɩ1 REQ review result by human before release

{"iota":1,"msg":[{"act":"REQ","head":"review",
 "obj":"result","by":"human","before":"release"}]}

Request: review result by human before release.
请求：审查结果，由人类，在发布之前。</code></pre>
					</div>
				</section>
			</aside>
		</div>
	</section>

	<section class="institutional-band">
		<div class="uaix-container institutional-main institutional-main--full">
			<section class="institutional-section">
				<div class="institutional-section__header">
					<p class="section__eyebrow">Public record map</p>
					<h2>A standards-style structure for the IOTA-1 authority record.</h2>
				</div>
				<p>The site keeps canonical IOTA-1 records first, visible tools second, Protocol5 experiment evidence clearly routed, and UAI-1 protocol ownership outside JustAnIota.</p>

				<div class="front-record-grid" aria-label="JustAnIota public records">
					<?php foreach ( $record_cards as $card ) : ?>
						<a class="front-record-card" href="<?php echo h( page_url( $card[3] ) ); ?>">
							<span><?php echo h( $card[0] ); ?></span>
							<strong><?php echo h( $card[1] ); ?></strong>
							<small><?php echo h( $card[2] ); ?></small>
						</a>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="institutional-section">
				<div class="institutional-section__header">
					<p class="section__eyebrow">Strategic positioning</p>
					<h2>A middleware authority for reviewable AI handoffs.</h2>
				</div>
				<p>The strategic story is narrow on purpose: JustAnIota turns compact AI messages into inspectable records with registry meaning, validation evidence, and implementation boundaries. The site should display real tooling and evidence fields before making broader platform claims.</p>

				<div class="front-record-grid" aria-label="JustAnIota strategic positioning and technology display">
					<?php foreach ( $strategy_cards as $card ) : ?>
						<a class="front-record-card" href="<?php echo h( page_url( $card[3] ) ); ?>">
							<span><?php echo h( $card[0] ); ?></span>
							<strong><?php echo h( $card[1] ); ?></strong>
							<small><?php echo h( $card[2] ); ?></small>
						</a>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="institutional-section institutional-section--dual">
				<div>
					<div class="institutional-section__header">
						<p class="section__eyebrow">Three-layer communication</p>
						<h2>Plain English, technical summary, deep spec.</h2>
					</div>
					<p>Every core record starts with a short explanation, then a developer-facing summary, then an expandable detail layer for researchers and implementers.</p>
				</div>
				<div>
					<div class="institutional-section__header">
						<p class="section__eyebrow">Technical boundary</p>
						<h2>Unicode is the substrate, not the semantic promise.</h2>
					</div>
					<p>Private-use characters and compact strings are allowed only inside controlled profiles. Meaning must come from registries, schemas, examples, canonicalization, and validation systems.</p>
				</div>
			</section>
		</div>
	</section>
</main>
