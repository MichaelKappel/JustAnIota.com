<?php
/**
 * Standard document page (ported from page.php).
 *
 * @var array $view
 */

defined( 'JAI_ROOT' ) || exit;

$record   = $view['record'];
$prepared = prepare_document_content( render_record_content( $record ), $record );
$code     = document_code( $record );
$label    = document_label( $record );
?>

<main id="primary" class="site-content site-content--document">
	<div class="uaix-container">
		<?php render_breadcrumbs( $view ); ?>
	</div>

	<header class="document-header">
		<div class="uaix-container document-header__inner">
			<div class="document-header__copy">
				<p class="entry-kicker"><?php echo h( $label ); ?></p>
				<h1 class="page-title"><?php echo h( $record['title'] ); ?></h1>
				<?php if ( '' !== trim( (string) $record['excerpt'] ) ) : ?>
					<p class="page-subtitle"><?php echo h( $record['excerpt'] ); ?></p>
				<?php endif; ?>
				<ul class="document-folio" aria-label="Document folio">
					<li>
						<span>Record</span>
						<strong><?php echo h( $code ); ?></strong>
					</li>
					<li>
						<span>Path</span>
						<strong><?php echo h( record_url( $record ) ); ?></strong>
					</li>
					<li>
						<span>Use</span>
						<strong>Canonical public record</strong>
					</li>
				</ul>
			</div>

			<div class="document-status">
				<p class="document-status__label">Document status</p>
				<strong>Public standards page</strong>
				<span>Published on JustAnIota.com as part of the current public standards record</span>
				<dl class="document-register">
					<div class="document-register__row">
						<dt>Code</dt>
						<dd><?php echo h( $code ); ?></dd>
					</div>
					<div class="document-register__row">
						<dt>Surface</dt>
						<dd><?php echo h( $label ); ?></dd>
					</div>
					<div class="document-register__row">
						<dt>Access</dt>
						<dd>Public and linkable</dd>
					</div>
				</dl>
			</div>
		</div>
	</header>

	<div class="uaix-container document-shell">
		<aside class="section-sidebar">
			<?php render_document_sidebar( $record, $prepared['headings'] ); ?>
		</aside>

		<article id="post-<?php echo (int) $record['id']; ?>" class="entry-frame entry-frame--document page type-page status-publish hentry">
			<?php render_document_dossier( $record ); ?>
			<?php render_document_support_panel( $record ); ?>
			<?php render_document_operating_surface( $record ); ?>
			<?php render_document_outline_bar( $prepared['headings'], $record ); ?>

			<div class="entry-content">
				<?php echo $prepared['content']; // Built from escaped record fields. ?>
			</div>
		</article>
	</div>
</main>
