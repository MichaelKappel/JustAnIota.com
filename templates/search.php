<?php
/**
 * Search results (ported from search.php).
 *
 * @var array $view
 */

defined( 'JAI_ROOT' ) || exit;

$search_query    = $view['query'];
$results_count   = (int) $view['found'];
$lane            = $view['lane'];
$lanes           = search_lanes();
$current_lane    = $lanes[ $lane ] ?? $lanes['all'];
$lane_counts     = search_lane_counts( $search_query );
$support_links   = search_lane_support_links( $lane );
$search_base_url = search_url( $search_query );
?>

<main id="primary" class="site-content">
	<div class="content-grid content-grid--single">
		<div class="site-main">
			<header class="archive-header archive-frame">
				<p class="entry-kicker">Search</p>
				<h1 class="page-title">
					<?php echo h( sprintf( 'Search Results for "%s"', $search_query ) ); ?>
				</h1>
				<?php if ( $results_count > 0 ) : ?>
					<p class="page-subtitle">
						<?php if ( 'all' === $lane ) : ?>
							<?php echo h( sprintf( 1 === $results_count ? '%1$s public record matched "%2$s" across the current JustAnIota surface.' : '%1$s public records matched "%2$s" across the current JustAnIota surface.', number( $results_count ), $search_query ) ); ?>
						<?php else : ?>
							<?php echo h( sprintf( 1 === $results_count ? '%1$s match in %2$s for "%3$s".' : '%1$s matches in %2$s for "%3$s".', number( $results_count ), strtolower( $current_lane['label'] ), $search_query ) ); ?>
						<?php endif; ?>
					</p>
				<?php else : ?>
					<p class="page-subtitle">Search spans the public JustAnIota record, including standards pages, launch tools, trust records, and release updates.</p>
				<?php endif; ?>
				<p class="uaix-search-surface-note"><?php echo h( $current_lane['description'] ); ?></p>
			</header>

			<div class="uaix-search-utility archive-frame">
				<nav class="uaix-search-lanes" aria-label="Search lanes">
					<?php foreach ( $lanes as $lane_key => $lane_definition ) : ?>
						<?php
						$lane_url   = 'all' === $lane_key ? $search_base_url : $search_base_url . '?surface=' . rawurlencode( $lane_key );
						$lane_class = $lane === $lane_key ? ' uaix-search-lane--active' : '';
						?>
						<a class="uaix-search-lane<?php echo h( $lane_class ); ?>" href="<?php echo h( $lane_url ); ?>">
							<span class="uaix-search-lane__label"><?php echo h( $lane_definition['label'] ); ?></span>
							<span class="uaix-search-lane__count"><?php echo h( number( $lane_counts[ $lane_key ] ?? 0 ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>

				<div class="uaix-search-callouts">
					<?php foreach ( $support_links as $link ) : ?>
						<a class="uaix-search-callout" href="<?php echo h( $link['url'] ); ?>">
							<span class="uaix-search-callout__eyebrow">Open</span>
							<strong><?php echo h( $link['label'] ); ?></strong>
							<small><?php echo h( $link['detail'] ); ?></small>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( $view['results'] ) : ?>
				<div class="post-list uaix-search-results">
					<?php foreach ( $view['results'] as $record ) : ?>
						<?php
						$record_lane = $lanes[ search_lane_for( $record ) ] ?? $lanes['all'];
						$record_meta = [ record_url( $record ) ];

						if ( 'post' === $record['type'] ) {
							$record_meta[] = post_date( $record );
						}
						?>
						<article id="post-<?php echo (int) $record['id']; ?>" class="post-card search-record-card <?php echo 'post' === $record['type'] ? 'post type-post' : 'page type-page'; ?> status-publish hentry">
							<header class="entry-header">
								<div class="search-record-card__badges">
									<span class="search-record-card__badge search-record-card__badge--surface"><?php echo h( $record_lane['label'] ); ?></span>
									<span class="search-record-card__badge"><?php echo h( document_label( $record ) ); ?></span>
									<span class="search-record-card__badge search-record-card__badge--code"><?php echo h( document_code( $record ) ); ?></span>
								</div>
								<h2 class="entry-title"><a href="<?php echo h( record_url( $record ) ); ?>"><?php echo h( $record['title'] ); ?></a></h2>
								<div class="entry-meta post-card__meta"><?php echo h( implode( ' | ', array_filter( $record_meta ) ) ); ?></div>
							</header>
							<div class="entry-content">
								<p><?php echo h( record_excerpt( $record ) ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
				<?php render_posts_navigation( $view['page'], $view['total_pages'], $search_base_url, isset( $_GET['surface'] ) ? 'surface=' . rawurlencode( (string) $_GET['surface'] ) : '' ); ?>
			<?php else : ?>
				<article class="not-found">
					<header class="entry-header">
						<h1 class="entry-title">No matching content</h1>
					</header>
					<div class="entry-content">
						<?php if ( 'all' !== $lane && ! empty( $lane_counts['all'] ) ) : ?>
							<p><?php echo h( sprintf( 'No %1$s records matched "%3$s", but %2$s related records still exist in the broader public search surface.', strtolower( $current_lane['label'] ), number( $lane_counts['all'] ), $search_query ) ); ?></p>
						<?php else : ?>
							<p>Try a specification name, profile or schema identifier, registry term, reference page, news entry, or implementation track. If you are evaluating UAI-oriented JustAnIota tooling, the links above keep the canonical review path intact.</p>
						<?php endif; ?>
						<?php require JAI_ROOT . '/templates/searchform.php'; ?>
						<?php render_public_record_recovery( 'Search again through public records' ); ?>
					</div>
				</article>
			<?php endif; ?>
		</div>
	</div>
</main>
