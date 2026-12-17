<?php
/**
 * Not found (ported from 404.php).
 */

defined( 'JAI_ROOT' ) || exit;
?>

<main id="primary" class="site-content">
	<div class="page-shell">
		<article class="not-found">
			<p class="entry-kicker">Error</p>
			<header class="entry-header">
				<h1 class="entry-title">Page not found</h1>
			</header>

			<div class="entry-content">
				<p>The path you requested does not match a current public JustAnIota page. Search the public record, or continue through the main standards and release surfaces below.</p>
				<?php require JAI_ROOT . '/templates/searchform.php'; ?>
				<?php render_public_record_recovery( 'Recommended public paths' ); ?>
			</div>
		</article>
	</div>
</main>
