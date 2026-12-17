<?php
/**
 * Press page (ported from page-press.php).
 *
 * @var array $view
 */

defined( 'JAI_ROOT' ) || exit;

$record        = $view['record'];
$document_path = record_url( $record );
$document_code = document_code( $record );
$resources     = [];

foreach ( data( 'press' ) as $definition ) {
	$file = JAI_ROOT . '/' . $definition['path'];

	if ( ! is_file( $file ) ) {
		continue;
	}

	$size                     = @getimagesize( $file );
	$definition['url']        = asset_url( $definition['path'] );
	$definition['filename']   = basename( $definition['path'] );
	$definition['dimensions'] = is_array( $size ) && $size[0] && $size[1] ? sprintf( '%1$d x %2$d px', $size[0], $size[1] ) : '';
	$definition['filesize']   = format_file_size( filesize( $file ) );
	$resources[ $definition['path'] ] = $definition;
}

$small_mark_set = [];

foreach ( [ 'assets/brand/justaniota-official-mark-64.png' => '64 px', 'assets/brand/justaniota-official-mark-32.png' => '32 px', 'assets/brand/justaniota-official-mark-16.png' => '16 px' ] as $path => $preview_label ) {
	if ( isset( $resources[ $path ] ) ) {
		$small_mark_set[] = $resources[ $path ] + [ 'preview_label' => $preview_label ];
	}
}

$master_mark     = $resources['assets/brand/justaniota-official-mark-master.png'] ?? null;
$compact_mark    = $master_mark ? $master_mark : image_asset( 'assets/brand/justaniota-official-mark-256.png' );
$favicon_mark    = $resources['assets/brand/justaniota-official-mark-32.png'] ?? null;
$surface_preview = is_file( JAI_ROOT . '/assets/screenshot.png' ) ? asset_url( 'assets/screenshot.png' ) : '';

$reference_notes = [
	'Use "ɩ.com" as the visible public brand and "JustAnIota" as the product and platform name.',
	'Describe JustAnIota.com as the canonical host for ɩ.com while the short-domain install redirects here.',
	'For document citations, name the specific JustAnIota record, link to the exact JustAnIota.com page path, and include the page-level record code shown in the header folio.',
	'Use the References and Contributors page when a reader needs the public link index, discovery files, attribution, or contributor guidance.',
	'Use News for public release summaries and the Changelog for migration and compatibility notes.',
	'When UAI-1 is discussed, state that UAIX.org controls the protocol and JustAnIota implements, demonstrates, and builds tools on top of it.',
	'In live headers and websites, use the official transparent raster shield mark from assets/brand and keep the active host relationship visible.',
	'Do not replace the official transparent PNG-derived assets with alternate shield files, generated lockups, or text-only placeholder marks.',
];
$naming_rules = [
	'Use ɩ.com for the visible website brand.',
	'Use JustAnIota for the platform and product surface.',
	'Use JustAnIota.com for the canonical domain.',
	'Use UAI-1 only as the UAIX.org-controlled protocol target.',
	'Avoid calling JustAnIota the owner, publisher, certifier, or controller of UAI-1.',
];
$mark_specs = [
	[ 'Canonical name', 'ɩ.com / JustAnIota' ],
	[ 'Authority path', $document_path ],
	[ 'Primary source', 'E:/JustAnIota/Just_An_Iota_Offical_Logo.png' ],
	[ 'Short-domain status', 'ɩ.com redirects to JustAnIota.com' ],
	[ 'Search previews', 'PNG and WebP variants generated from the official logo' ],
	[ 'Logo background', 'Transparent for mark, lockup, wordmark, favicon, and compact UI exports' ],
];
$copy_samples = [
	'Short reference'  => 'ɩ.com',
	'Formal reference' => 'ɩ.com, the public brand for JustAnIota, hosted canonically at JustAnIota.com for compact, structured, language-agnostic AI messaging tools',
	'Citation example' => sprintf( 'ɩ.com. "IOTA-1 Implementation Profile." JustAnIota, %s.', absolute_url( page_url( 'specification/iota-1' ) ) ),
];
$authority_copy = 'ɩ.com is the visible public brand for JustAnIota. JustAnIota.com is the canonical host for compact AI messaging tools, registry records, schemas, examples, validation workflows, implementation notes, governance, and release notes.';
?>

<main id="primary" class="site-content site-content--document site-content--press">
	<div class="uaix-container">
		<?php render_breadcrumbs( $view ); ?>
	</div>

	<header class="document-header document-header--press">
		<div class="uaix-container document-header__inner">
			<div class="document-header__copy">
				<p class="entry-kicker"><?php echo h( document_label( $record ) ); ?></p>
				<h1 class="page-title"><?php echo h( $record['title'] ); ?></h1>
				<?php if ( '' !== trim( (string) $record['excerpt'] ) ) : ?>
					<p class="page-subtitle"><?php echo h( $record['excerpt'] ); ?></p>
				<?php endif; ?>
				<ul class="document-folio" aria-label="Press folio">
					<li>
						<span>Record</span>
						<strong><?php echo h( $document_code ); ?></strong>
					</li>
					<li>
						<span>Path</span>
						<strong><?php echo h( $document_path ); ?></strong>
					</li>
					<li>
						<span>Use</span>
						<strong>Press and reference copy</strong>
					</li>
				</ul>
			</div>

			<div class="document-status">
				<p class="document-status__label">Page status</p>
				<strong>Public identity reference page</strong>
				<span>Naming guidance for ɩ.com, JustAnIota, JustAnIota.com, and the UAI authority boundary.</span>
				<dl class="document-register">
					<div class="document-register__row">
						<dt>Assets</dt>
						<dd><?php echo count( $resources ); ?></dd>
					</div>
					<div class="document-register__row">
						<dt>Preferred mark</dt>
						<dd>Live ɩ.com text</dd>
					</div>
					<div class="document-register__row">
						<dt>Access</dt>
						<dd>Public and linkable</dd>
					</div>
				</dl>
			</div>
		</div>
	</header>

	<div class="uaix-container press-shell">
		<?php render_document_support_panel( $record ); ?>

		<section class="press-hero">
			<div class="institutional-card institutional-card--accent press-preview">
				<p class="institutional-card__label">Live identity</p>
				<h2>Official transparent shield artwork for JustAnIota.</h2>
				<p>The active website templates use the official PNG-derived brand assets under assets/brand. JustAnIota.com remains the active host while ɩ.com redirects here.</p>

				<div class="press-preview__stack">
					<?php if ( $compact_mark ) : ?>
						<figure class="press-preview__sample press-preview__sample--shield">
							<img src="<?php echo h( $compact_mark['url'] ); ?>" alt="Configured JustAnIota mark asset">
							<figcaption>Configured mark asset</figcaption>
						</figure>
					<?php endif; ?>

					<?php if ( $small_mark_set ) : ?>
						<div class="press-preview__sample press-preview__sample--micro">
							<div class="press-preview__micro-grid" aria-label="Small-format JustAnIota mark previews">
								<?php foreach ( $small_mark_set as $small_mark ) : ?>
									<figure class="press-preview__micro-chip">
										<span class="press-preview__micro-art">
											<img src="<?php echo h( $small_mark['url'] ); ?>" alt="<?php echo h( $small_mark['title'] ); ?>">
										</span>
										<figcaption><?php echo h( $small_mark['preview_label'] ); ?></figcaption>
									</figure>
								<?php endforeach; ?>
							</div>
							<p class="press-preview__micro-note">Thumbnail-ready exports for tabs, avatars, partner listings, and dense navigation surfaces.</p>
						</div>
					<?php elseif ( $favicon_mark ) : ?>
						<figure class="press-preview__sample press-preview__sample--favicon">
							<img src="<?php echo h( $favicon_mark['url'] ); ?>" alt="JustAnIota favicon preview">
							<figcaption>Favicon preview</figcaption>
						</figure>
					<?php endif; ?>
				</div>

				<div class="press-spec-grid">
					<?php foreach ( $mark_specs as $spec ) : ?>
						<div class="press-spec">
							<span><?php echo h( $spec[0] ); ?></span>
							<strong><?php echo h( $spec[1] ); ?></strong>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<aside class="press-summary">
				<section class="institutional-card institutional-card--accent institutional-card--dense press-reference">
					<p class="institutional-card__label">Authority reference</p>
					<p class="press-reference__quote"><?php echo h( $authority_copy ); ?></p>
					<div class="press-reference__meta">
						<span>Preferred site reference</span>
						<strong>ɩ.com / JustAnIota</strong>
						<span>Canonical press path</span>
						<strong><?php echo h( $document_path ); ?></strong>
					</div>
				</section>

				<section class="institutional-card institutional-card--dense">
					<p class="institutional-card__label">Usage guidance</p>
					<ul class="institutional-list">
						<li>In live interfaces, use the official transparent shield mark and full lockup from assets/brand, with the active-host note visible where context needs it.</li>
						<li>Do not use alternate shield files, generated lockups, or text-only placeholder marks as current live branding.</li>
						<li>Regenerate preview, favicon, and compact UI exports from E:/JustAnIota/Just_An_Iota_Offical_Logo.png when the official logo changes.</li>
						<li>Keep the palette restrained and publication-oriented while preserving transparent logo backgrounds.</li>
					</ul>
				</section>

				<section class="institutional-card institutional-card--dense">
					<p class="institutional-card__label">Naming rules</p>
					<ul class="institutional-list">
						<?php foreach ( $naming_rules as $rule ) : ?>
							<li><?php echo h( $rule ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>

				<?php if ( '' !== $surface_preview ) : ?>
					<section class="institutional-card institutional-card--dense">
						<p class="institutional-card__label">Publication preview</p>
						<a class="press-summary__preview" href="<?php echo h( $surface_preview ); ?>" target="_blank" rel="noopener">
							<img src="<?php echo h( $surface_preview ); ?>" alt="JustAnIota publication site preview">
						</a>
					</section>
				<?php endif; ?>
			</aside>
		</section>

		<section class="institutional-section">
		</section>

		<section class="institutional-section">
			<div class="institutional-section__header">
				<p class="section__eyebrow">Resources</p>
				<h2>Approved press assets, search previews, and icon sizes</h2>
			</div>

			<div class="press-resource-grid">
				<?php foreach ( $resources as $resource ) : ?>
					<article class="press-resource<?php echo 'assets/brand/justaniota-official-mark-master.png' === $resource['path'] ? ' press-resource--primary' : ''; ?>">
						<div class="press-resource__preview">
							<img src="<?php echo h( $resource['url'] ); ?>" alt="<?php echo h( $resource['title'] ); ?>" loading="lazy">
						</div>
						<p class="institutional-card__label"><?php echo h( $resource['code'] ); ?></p>
						<h3><?php echo h( $resource['title'] ); ?></h3>
						<p><?php echo h( $resource['description'] ); ?></p>
						<dl class="press-resource__register">
							<div>
								<dt>Format</dt>
								<dd><?php echo h( $resource['format'] ); ?></dd>
							</div>
							<div>
								<dt>Role</dt>
								<dd><?php echo h( $resource['kind'] ); ?></dd>
							</div>
							<?php if ( '' !== $resource['dimensions'] ) : ?>
								<div>
									<dt>Pixels</dt>
									<dd><?php echo h( $resource['dimensions'] ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( '' !== $resource['filesize'] ) : ?>
								<div>
									<dt>Size</dt>
									<dd><?php echo h( $resource['filesize'] ); ?></dd>
								</div>
							<?php endif; ?>
							<div>
								<dt>File</dt>
								<dd><?php echo h( $resource['filename'] ); ?></dd>
							</div>
						</dl>
						<div class="press-resource__actions">
							<a class="uaix-button uaix-button--secondary" href="<?php echo h( $resource['url'] ); ?>" target="_blank" rel="noopener">Open full size</a>
							<a class="uaix-button uaix-button--ghost" href="<?php echo h( $resource['url'] ); ?>" download="<?php echo h( $resource['filename'] ); ?>">Download asset</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="institutional-section institutional-section--dual">
			<div class="press-guidance">
				<div class="institutional-section__header">
					<p class="section__eyebrow">Brand language</p>
					<h2>How to reference ɩ.com and JustAnIota</h2>
				</div>
				<ul class="institutional-list press-guidance__list">
					<?php foreach ( $reference_notes as $note ) : ?>
						<li><?php echo h( $note ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="press-copy">
				<div class="institutional-section__header">
					<p class="section__eyebrow">Approved copy</p>
					<h2>Suggested attribution</h2>
				</div>
				<div class="press-copy-panel">
					<?php foreach ( $copy_samples as $sample_label => $sample ) : ?>
						<div class="press-copy-panel__row">
							<span><?php echo h( $sample_label ); ?></span>
							<p><?php echo h( $sample ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="institutional-section">
			<div class="institutional-section__header">
				<p class="section__eyebrow">Page notes</p>
				<h2>Press surface context</h2>
			</div>
			<div class="entry-content">
				<?php echo render_record_content( $record ); // Built from escaped record fields. ?>
			</div>
		</section>
	</div>
</main>
