<?php
/**
 * News post (ported from single.php; the theme's build-record context is
 * empty for JustAnIota, so its fallback copy is used).
 *
 * @var array $view
 */

defined( 'JAI_ROOT' ) || exit;

$post             = $view['record'];
$document_code    = document_code( $post );
$prepared         = prepare_document_content( texturize_dashes( append_keyless_json_examples( (string) $post['content'] ) ), $post );
$view['headings'] = $prepared['headings'];
$record_summary   = trim_words( '' !== trim( (string) $post['excerpt'] ) ? $post['excerpt'] : strip_tags( (string) $post['content'] ), 28 );
$reader_paths     = data( 'news' );
$reader_links     = $reader_paths['following']['links'] ?? [];
$all_posts        = posts();
$index            = array_search( $post['path'], array_column( $all_posts, 'path' ), true );
$previous_post    = false !== $index && isset( $all_posts[ $index + 1 ] ) ? $all_posts[ $index + 1 ] : null;
$next_post        = false !== $index && $index > 0 ? $all_posts[ $index - 1 ] : null;
?>

<main id="primary" class="site-content site-content--document">
	<div class="uaix-container">
		<?php render_breadcrumbs( $view ); ?>
	</div>

	<header class="document-header document-header--post">
		<div class="uaix-container document-header__inner">
			<div class="document-header__copy">
				<p class="entry-kicker"><?php echo h( document_label( $post ) ); ?></p>
				<h1 class="page-title"><?php echo h( $post['title'] ); ?></h1>
				<div class="entry-meta">
					<span>Published <?php echo h( post_date( $post ) ); ?></span>
				</div>
				<ul class="document-folio" aria-label="Publication folio">
					<li>
						<span>Record</span>
						<strong><?php echo h( $document_code ); ?></strong>
					</li>
					<li>
						<span>Path</span>
						<strong><?php echo h( post_url( $post ) ); ?></strong>
					</li>
					<li>
						<span>Use</span>
						<strong>Public release record</strong>
					</li>
				</ul>
			</div>

			<div class="document-status">
				<p class="document-status__label">Publication record</p>
				<strong><?php echo h( post_date( $post ) ); ?></strong>
				<span>News, implementation updates, and public release records on the JustAnIota surface.</span>
				<dl class="document-register">
					<div class="document-register__row">
						<dt>Code</dt>
						<dd><?php echo h( $document_code ); ?></dd>
					</div>
					<div class="document-register__row">
						<dt>Type</dt>
						<dd>News entry</dd>
					</div>
					<div class="document-register__row">
						<dt>Access</dt>
						<dd>Public archive</dd>
					</div>
				</dl>
			</div>
		</div>
	</header>

	<div class="uaix-container document-shell">
		<?php require JAI_ROOT . '/templates/sidebar.php'; ?>

		<div class="entry-shell">
			<article id="post-<?php echo (int) $post['id']; ?>" class="entry-frame entry-frame--document post type-post status-publish hentry">
				<div class="entry-dossier">
					<p class="entry-dossier__label">How to use this update</p>
					<p class="entry-dossier__text"><?php echo h( document_guidance( $post ) ); ?></p>
				</div>

				<section class="entry-support-panel entry-support-panel--release" aria-label="Release context">
					<div class="entry-support-panel__header">
						<p class="entry-support-panel__eyebrow">Release context</p>
						<h2>Read this update as one record inside a wider release trail</h2>
						<p class="entry-support-panel__summary">This dated post is useful on its own, but launch review depends on the build record, changed routes, validation links, and public evidence surfaces that travel with it.</p>
					</div>

					<div class="entry-support-panel__grid entry-support-panel__grid--release">
						<article class="entry-support-panel__card">
							<p class="entry-support-panel__card-eyebrow">What this record covers</p>
							<h3>One dated summary inside the public launch archive</h3>
							<p><?php echo h( '' !== $record_summary ? $record_summary : 'Use this note as the dated explanation layer above the canonical public pages, machine-readable artifacts, and release evidence it references.' ); ?></p>
						</article>

						<article class="entry-support-panel__card">
							<p class="entry-support-panel__card-eyebrow">Release build packet</p>
							<h3>What the wider build changed</h3>
							<p>Use the build packet to see which durable public surfaces moved together and which support lanes another reviewer should verify next.</p>
						</article>

						<article class="entry-support-panel__card">
							<p class="entry-support-panel__card-eyebrow">Build source history</p>
							<h3>This record stands alone in its build history</h3>
							<p>If you need wider migration posture, jump next to the changelog and implementations surface rather than inferring hidden release notes.</p>
						</article>

						<article class="entry-support-panel__card">
							<p class="entry-support-panel__card-eyebrow">Verify and follow</p>
							<h3>Cross-check the durable records behind this release</h3>
							<p>Use the verification routes below to confirm the packet from the canonical public surface instead of relying on the dated narrative alone.</p>
							<ul class="entry-support-panel__link-list">
								<?php foreach ( array_slice( $reader_links, 0, 5 ) as $link ) : ?>
									<li><a href="<?php echo h( $link['url'] ); ?>"><?php echo h( $link['label'] ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</article>
					</div>
				</section>

				<?php render_document_outline_bar( $prepared['headings'], $post ); ?>

				<div class="entry-content">
					<?php echo $prepared['content']; // Trusted HTML from content/posts.php. ?>
				</div>

				<footer class="entry-footer"></footer>
			</article>

			<?php if ( $previous_post || $next_post ) : ?>
				<nav class="navigation post-navigation" aria-label="Post navigation">
					<h2 class="screen-reader-text">Post navigation</h2>
					<div class="nav-links">
						<?php if ( $previous_post ) : ?>
							<div class="nav-previous"><a href="<?php echo h( post_url( $previous_post ) ); ?>" rel="prev"><span class="nav-subtitle">Previous entry</span> <span class="nav-title"><?php echo h( $previous_post['title'] ); ?></span></a></div>
						<?php endif; ?>
						<?php if ( $next_post ) : ?>
							<div class="nav-next"><a href="<?php echo h( post_url( $next_post ) ); ?>" rel="next"><span class="nav-subtitle">Next entry</span> <span class="nav-title"><?php echo h( $next_post['title'] ); ?></span></a></div>
						<?php endif; ?>
					</div>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</main>
