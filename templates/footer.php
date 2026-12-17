<?php
/**
 * Site footer and scripts (ported from footer.php).
 */

defined( 'JAI_ROOT' ) || exit;

$footer_brand_mark = image_asset( 'assets/brand/justaniota-official-mark-256.png' );
?>
<footer class="site-footer">
	<div class="uaix-container site-footer__inner">
		<div class="site-footer__intro">
			<div class="site-footer__intro-brand">
				<?php if ( $footer_brand_mark ) : ?>
					<span class="site-footer__seal">
						<img src="<?php echo h( $footer_brand_mark['url'] ); ?>" alt="JustAnIota official shield mark" width="<?php echo (int) $footer_brand_mark['width']; ?>" height="<?php echo (int) $footer_brand_mark['height']; ?>" loading="lazy" decoding="async">
					</span>
				<?php endif; ?>
				<div class="site-footer__intro-copy">
					<p class="site-footer__eyebrow">Public implementation site</p>
					<p class="site-footer__brand">ɩ.com</p>
				</div>
			</div>
			<p class="site-footer__summary">ɩ.com is the public brand for JustAnIota. JustAnIota.com is the canonical host for compact, structured, language-agnostic AI messaging tools built on Unicode constraints, registries, canonicalization, validation systems, and UAI-oriented implementation work.</p>
			<p class="site-footer__attribution">
				Current published attribution:
				<a href="<?php echo h( page_url( 'about/references' ) ); ?>">Michael Joseph Kappel, MCP</a>.
			</p>
			<dl class="site-footer__register">
				<div class="site-footer__register-row">
					<dt>Protocol authority</dt>
					<dd>UAIX.org controls UAI-1</dd>
				</div>
				<div class="site-footer__register-row">
					<dt>Concrete proof</dt>
					<dd>Registry records, examples, validator results, and named implementation boundaries</dd>
				</div>
				<div class="site-footer__register-row">
					<dt>Stable pages</dt>
					<dd>Clean locale-prefixed paths, discovery files, and the changelog carry current JustAnIota truth</dd>
				</div>
				<div class="site-footer__register-row">
					<dt>Read first</dt>
					<dd>Specification, Registry, Validator, Roadmap, and Press</dd>
				</div>
			</dl>
		</div>

		<div class="site-footer__columns">
			<div class="site-footer__column">
				<h2>Core Record</h2>
				<ul>
					<?php
					foreach (
						[
							[ 'get-started', 'Get Started', 'GUID-01' ],
							[ 'about', 'About', 'ABOU-01' ],
							[ 'specification/iota-1', 'IOTA-1 Specification', 'SPEC-01' ],
							[ 'registry', 'Registry', 'REGI-01' ],
							[ 'schemas', 'Schemas', 'SCHE-01' ],
							[ 'examples', 'Examples', 'EXAM-01' ],
							[ 'implementations', 'Implementation docs', 'IMPL-01' ],
						] as $footer_link
					) :
						?>
						<li><a href="<?php echo h( page_url( $footer_link[0] ) ); ?>"><?php echo h( $footer_link[1] ); ?></a><span class="site-footer__record-code"><?php echo h( $footer_link[2] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="site-footer__column">
				<h2>Launch Kit</h2>
				<ul>
					<?php
					foreach (
						[
							[ 'tools/validator', 'Validator', 'VAL-01' ],
							[ 'tools/concept-bridge', 'Concept Bridge', 'BRDG-01' ],
							[ 'tools/encoder', 'JustAnIota Converter', 'CONV-01' ],
							[ 'tools/registry-explorer', 'Registry Explorer', 'REGX-01' ],
							[ 'roadmap', 'Roadmap', 'ROAD-01' ],
							[ 'press', 'Press', 'PRES-01' ],
							[ 'governance/policy-and-security', 'Policy and Security', 'POL-01' ],
						] as $footer_link
					) :
						?>
						<li><a href="<?php echo h( page_url( $footer_link[0] ) ); ?>"><?php echo h( $footer_link[1] ); ?></a><span class="site-footer__record-code"><?php echo h( $footer_link[2] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="site-footer__column">
				<h2>Internal Links</h2>
				<nav class="footer-nav" aria-label="Footer menu">
					<?php render_menu( 'footer', 'menu' ); ?>
				</nav>
			</div>
		</div>
	</div>

	<div class="site-footer__meta">
		<div class="uaix-container site-footer__meta-inner">
			<p>JustAnIota.com is the active public host; ɩ.com is inactive as a standalone content site and redirects here.</p>
			<p>Use References and Contributors for current attribution and public handoff records.</p>
			<p class="site-footer__version">Site version <?php echo h( JAI_VERSION ); ?></p>
		</div>
	</div>
</footer>

<script>
var uaixNavigationLabels = {"open":"Menu","close":"Close Menu"};
</script>
<script defer id="uaix-authority-navigation-js" src="<?php echo h( asset_url( 'assets/js/navigation.js' ) ); ?>"></script>
<?php if ( tools_on_page() ) : ?>
<script id="iota1-js" src="<?php echo h( asset_url( 'iota-1/iota1.js' ) ); ?>"></script>
<script id="justaniota-tools-js" src="<?php echo h( asset_url( 'assets/js/justaniota-tools.js' ) ); ?>" data-registry="<?php echo h( '/iota-1/core-registry.json?ver=' . (int) @filemtime( JAI_ROOT . '/iota-1/core-registry.json' ) ); ?>"></script>
<?php endif; ?>
</body>
</html>
