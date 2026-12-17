<?php
/**
 * Document head and site header (ported from header.php).
 *
 * @var array $view
 */

defined( 'JAI_ROOT' ) || exit;

$brand_mark = image_asset( 'assets/brand/justaniota-official-mark-256.png' );
?><!doctype html>
<html lang="<?php echo h( config( 'language', 'en-US' ) ); ?>">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo h( document_title( $view ) ); ?></title>
<?php render_brand_icons(); ?>
<?php render_seo_meta( $view ); ?>
	<link rel="stylesheet" href="<?php echo h( asset_url( 'assets/css/base.css' ) ); ?>" media="all">
	<link rel="stylesheet" id="uaix-authority-style-css" href="<?php echo h( asset_url( 'assets/css/style.css' ) ); ?>" media="all">
<?php render_analytics_tag(); ?>
</head>
<body class="<?php echo h( body_classes( $view ) ); ?>">
<a class="skip-link screen-reader-text" href="#primary">Skip to content</a>

<header class="site-header">
	<div class="site-header__utility">
		<div class="uaix-container site-header__utility-inner">
			<div class="site-header__utility-copy">
				<span class="site-header__utility-line site-header__utility-line--primary">We build compact AI messaging tools.</span>
			</div>
			<div class="site-header__utility-tools">
				<div class="site-header__search">
					<?php require JAI_ROOT . '/templates/searchform.php'; ?>
				</div>
				<nav class="utility-nav" aria-label="Utility menu">
					<?php render_menu( 'utility', 'utility-nav__list' ); ?>
				</nav>
			</div>
		</div>
	</div>

	<div class="site-header__main-sentinel" aria-hidden="true"></div>

	<div class="site-header__main">
		<div class="uaix-container site-header__main-inner">
			<div class="site-branding">
				<a class="site-branding__home" href="/" rel="home">
					<span class="site-branding__mark<?php echo $brand_mark ? ' site-branding__mark--image' : ' site-branding__mark--glyph'; ?>">
						<?php if ( $brand_mark ) : ?>
							<img class="site-branding__mark-image" src="<?php echo h( $brand_mark['url'] ); ?>" alt="JustAnIota official shield mark" width="<?php echo (int) $brand_mark['width']; ?>" height="<?php echo (int) $brand_mark['height']; ?>" decoding="async">
						<?php else : ?>
							ɩ
						<?php endif; ?>
					</span>
					<span class="site-branding__copy">
						<span class="site-branding__record">JustAnIota UAI tooling</span>
						<span class="site-branding__textual">
							<span class="site-branding__eyebrow">ɩ.com</span>
							<span class="site-branding__title">Compact AI messaging tools</span>
							<span class="site-branding__subline">Language-neutral AI messaging: registries, schemas, validation.</span>
						</span>
					</span>
				</a>
			</div>

			<div class="site-header__navigation">
				<a class="site-header__current-pill" href="<?php echo h( page_url( 'governance/changelog' ) ); ?>">
					<span>Draft</span>
					<strong>IOTA-1 tools</strong>
				</a>

				<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu">
					Menu
				</button>

				<nav id="site-navigation" class="primary-nav" aria-label="Primary menu">
					<?php render_menu( 'primary', 'menu' ); ?>
				</nav>
			</div>
		</div>
	</div>

	<div class="site-header__record-strip">
		<div class="uaix-container">
			<ul class="site-header__records">
				<li>
					<span>Current surface</span>
					<strong>JustAnIota tooling draft</strong>
				</li>
				<li>
					<span>Plain-English definition</span>
					<strong>Compact, structured AI messaging tools</strong>
				</li>
				<li>
					<span>Current attribution</span>
					<strong>Michael Joseph Kappel, MCP</strong>
				</li>
				<li>
					<span>Short-domain status</span>
					<strong>ɩ.com redirects to JustAnIota.com</strong>
				</li>
			</ul>
		</div>
	</div>
</header>
