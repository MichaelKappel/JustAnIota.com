<?php
/**
 * Search form (ported from searchform.php). navigation.js turns submissions
 * into clean /search/term/ URLs; without JavaScript the router redirects ?s=.
 */

defined( 'JAI_ROOT' ) || exit;

$search_lane  = search_lane_filter();
$search_lane  = 'all' === $search_lane ? '' : $search_lane;
$search_value = isset( $GLOBALS['jai_view']['query'] ) ? (string) $GLOBALS['jai_view']['query'] : '';
?>
<form
	role="search"
	method="get"
	class="search-form"
	action="/"
	data-search-base="/search/"
	data-search-surface="<?php echo h( $search_lane ); ?>"
>
	<label class="search-form__label">
		<span class="screen-reader-text">Search for:</span>
		<input type="search" class="search-field" placeholder="Search IOTA-1, registry, validator, and tools" value="<?php echo h( $search_value ); ?>" name="s">
	</label>
	<?php if ( '' !== $search_lane ) : ?>
		<input type="hidden" name="surface" value="<?php echo h( $search_lane ); ?>">
	<?php endif; ?>
	<button type="submit" class="search-submit">Search</button>
</form>
