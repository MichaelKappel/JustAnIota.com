<?php
/**
 * News archive (ported from the non-home branch of index.php).
 *
 * @var array $view
 */

defined( 'JAI_ROOT' ) || exit;

$news_page  = $view['record'];
$title      = $news_page ? $news_page['title'] : 'News';
$subtitle   = $news_page && '' !== trim( (string) $news_page['excerpt'] )
	? $news_page['excerpt']
	: 'Release-note-led archive for public changes, implementation updates, and launch-surface clarifications across JustAnIota tooling.';
$intro_html = $news_page ? record_source_html( $news_page ) : '';
?>
<main id="primary" class="site-content site-content--document">
	<div class="uaix-container">
		<?php render_breadcrumbs( $view ); ?>
	</div>

	<div class="content-grid">
		<div class="site-main">
			<header class="archive-header archive-frame">
				<p class="entry-kicker">Publication Index</p>
				<h1 class="page-title"><?php echo h( $title ); ?></h1>
				<p class="page-subtitle"><?php echo h( $subtitle ); ?></p>
			</header>

			<?php if ( '' !== $intro_html ) : ?>
				<div class="archive-frame entry-content">
					<?php echo $intro_html; // Built from escaped record fields. ?>
				</div>
			<?php endif; ?>

			<section class="archive-support-grid" aria-label="Archive support paths">
				<?php foreach ( data( 'news' ) as $path_group ) : ?>
					<article class="archive-support-card archive-frame">
						<p class="entry-kicker"><?php echo h( $path_group['title'] ); ?></p>
						<p class="archive-support-card__summary"><?php echo h( $path_group['summary'] ); ?></p>
						<ul class="archive-support-card__links">
							<?php foreach ( $path_group['links'] as $link ) : ?>
								<li><a href="<?php echo h( $link['url'] ); ?>"><?php echo h( $link['label'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</article>
				<?php endforeach; ?>
			</section>

			<?php if ( $view['posts'] ) : ?>
				<div class="post-list">
					<?php foreach ( $view['posts'] as $post ) : ?>
						<article id="post-<?php echo (int) $post['id']; ?>" class="post-card post type-post status-publish hentry">
							<header class="entry-header">
								<div class="post-card__badges">
									<span class="post-card__badge post-card__badge--code"><?php echo h( document_code( $post ) ); ?></span>
								</div>
								<h2 class="entry-title"><a href="<?php echo h( post_url( $post ) ); ?>"><?php echo h( $post['title'] ); ?></a></h2>
								<div class="entry-meta post-card__meta">
									<?php echo h( post_date( $post ) ); ?>
								</div>
							</header>

							<div class="entry-content">
								<p><?php echo h( record_excerpt( $post ) ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<?php render_posts_navigation( $view['page'], $view['total_pages'], '/news/' ); ?>
			<?php else : ?>
				<article class="not-found">
					<header class="entry-header">
						<h1 class="entry-title">No publication entries found</h1>
					</header>
					<div class="entry-content">
						<p>The news archive does not currently have entries for this view. Continue with the canonical public records for JustAnIota tools, validation, citation, and release context.</p>
						<?php render_public_record_recovery( 'Use the canonical record path' ); ?>
					</div>
				</article>
			<?php endif; ?>
		</div>

		<?php require JAI_ROOT . '/templates/sidebar.php'; ?>
	</div>
</main>
