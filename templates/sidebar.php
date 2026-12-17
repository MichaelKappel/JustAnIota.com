<?php
/**
 * Archive / post sidebar (ported from sidebar.php).
 *
 * @var array $view
 */

defined( 'JAI_ROOT' ) || exit;

$is_release_post = 'post' === $view['type'];
?>

<aside id="secondary" class="widget-area widget-area--fallback<?php echo $is_release_post ? ' widget-area--release' : ''; ?>">
	<?php if ( $is_release_post ) : ?>
		<?php $sidebar_headings = $view['headings'] ?? []; ?>
		<div class="section-sidebar__stack">
			<?php if ( count( $sidebar_headings ) > 1 ) : ?>
				<nav class="section-nav section-nav--toc" aria-label="On this page">
					<p class="section-nav__eyebrow">On this record</p>
					<ul class="section-nav__list section-nav__list--toc">
						<?php foreach ( $sidebar_headings as $heading ) : ?>
							<li class="section-nav__item section-nav__item--toc section-nav__item--toc-level-<?php echo (int) $heading['level']; ?>">
								<a href="#<?php echo h( $heading['id'] ); ?>"><?php echo h( $heading['label'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>

			<section class="section-nav section-nav--support" aria-label="Release trail links">
				<p class="section-nav__eyebrow">Release trail</p>
				<ul class="section-nav__list section-nav__list--support">
					<?php
					foreach (
						[
							[ 'News archive', 'Browse the dated public release trail.', 'news' ],
							[ 'Changelog', 'Read migration posture and compatibility notes.', 'governance/changelog' ],
							[ 'Implementations', 'Match this record to the named support lane.', 'implementations' ],
							[ 'References', 'Use the public citation and attribution packet.', 'about/references' ],
						] as $link
					) :
						?>
						<li class="section-nav__item section-nav__item--support">
							<a href="<?php echo h( page_url( $link[2] ) ); ?>">
								<span class="section-nav__support-title"><?php echo h( $link[0] ); ?></span>
								<span class="section-nav__detail"><?php echo h( $link[1] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		</div>

		<section class="widget">
			<h2 class="widget-title">Publication model</h2>
			<p>Release notes explain the change, but support claims still live on the canonical pages, the machine-facing evidence, and the dated release trail together.</p>
		</section>
	<?php else : ?>
		<section class="widget">
			<h2 class="widget-title">Browse JustAnIota</h2>
			<?php render_menu( 'sidebar', 'section-nav__list' ); ?>
		</section>

		<section class="widget">
			<h2 class="widget-title">Public records</h2>
			<ul class="institutional-list">
				<li><a href="<?php echo h( page_url( 'specification/iota-1' ) ); ?>">IOTA-1 profile</a></li>
				<li><a href="<?php echo h( page_url( 'schemas' ) ); ?>">Schemas and records</a></li>
				<li><a href="<?php echo h( page_url( 'tools/registry-explorer' ) ); ?>">Registry Explorer</a></li>
				<li><a href="<?php echo h( page_url( 'tools/encoder' ) ); ?>">JustAnIota Converter</a></li>
				<li><a href="<?php echo h( page_url( 'governance/policy-and-security' ) ); ?>">Policy and security</a></li>
				<li><a href="<?php echo h( page_url( 'about/references' ) ); ?>">References and contributors</a></li>
				<li><a href="<?php echo h( page_url( 'implementations' ) ); ?>">Implementation tracks</a></li>
				<li><a href="<?php echo h( page_url( 'news' ) ); ?>">News and release notes</a></li>
			</ul>
		</section>

		<section class="widget">
			<h2 class="widget-title">Publication model</h2>
			<p>Stable paths, tool pages, reusable examples, visible governance, and release evidence define the JustAnIota public surface.</p>
		</section>
	<?php endif; ?>
</aside>
