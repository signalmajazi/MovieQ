<?php
/**
 * Site header.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?> dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="nf-skip-link" href="#nf-main"><?php esc_html_e( 'رفتن به محتوای اصلی', 'namafilm' ); ?></a>

<header class="nf-header" data-nf-header>
	<div class="nf-container nf-header__inner">
		<a class="nf-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<span class="nf-brand__mark"><?php namafilm_icon( 'play' ); ?></span>
				<span class="nf-brand__text"><?php bloginfo( 'name' ); ?></span>
				<?php
			}
			?>
		</a>

		<nav class="nf-nav" id="nf-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'namafilm' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nf-menu',
					'fallback_cb'    => 'namafilm_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="nf-actions">
			<button type="button" class="nf-icon-btn" data-nf-open-search aria-label="<?php esc_attr_e( 'جست‌وجو', 'namafilm' ); ?>" aria-expanded="false" aria-controls="nf-search">
				<?php namafilm_icon( 'search' ); ?>
			</button>
			<button type="button" class="nf-icon-btn nf-icon-btn--count" data-nf-open-watchlist aria-label="<?php esc_attr_e( 'لیست علاقه‌مندی‌ها', 'namafilm' ); ?>" aria-expanded="false" aria-controls="nf-watchlist">
				<?php namafilm_icon( 'heart' ); ?>
				<span class="nf-badge" data-nf-watchlist-count>0</span>
			</button>
			<button type="button" class="nf-icon-btn nf-menu-toggle" data-nf-menu-toggle aria-label="<?php esc_attr_e( 'منو', 'namafilm' ); ?>" aria-expanded="false" aria-controls="nf-nav">
				<?php namafilm_icon( 'menu' ); ?>
			</button>
		</div>
	</div>
</header>

<div class="nf-overlay" id="nf-search" data-nf-search hidden>
	<div class="nf-overlay__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'جست‌وجو', 'namafilm' ); ?>">
		<button type="button" class="nf-overlay__close" data-nf-close-overlay aria-label="<?php esc_attr_e( 'بستن', 'namafilm' ); ?>">
			<?php namafilm_icon( 'close' ); ?>
		</button>
		<form class="nf-searchbox" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="nf-search-input"><?php esc_html_e( 'جست‌وجو', 'namafilm' ); ?></label>
			<input id="nf-search-input" type="search" name="s" placeholder="<?php esc_attr_e( 'نام فیلم، سریال یا بازیگر…', 'namafilm' ); ?>" autocomplete="off" data-nf-search-input>
			<button type="submit" class="nf-btn nf-btn--primary"><?php esc_html_e( 'جست‌وجو', 'namafilm' ); ?></button>
		</form>
		<p class="nf-overlay__hint" data-nf-search-hint><?php esc_html_e( 'حداقل ۲ حرف بنویسید تا نتیجه‌ها نمایش داده شوند.', 'namafilm' ); ?></p>
		<div class="nf-search-results" data-nf-search-results aria-live="polite"></div>
	</div>
</div>

<aside class="nf-drawer" id="nf-watchlist" data-nf-watchlist hidden aria-label="<?php esc_attr_e( 'لیست علاقه‌مندی‌ها', 'namafilm' ); ?>">
	<div class="nf-drawer__head">
		<h2><?php esc_html_e( 'لیست علاقه‌مندی‌ها', 'namafilm' ); ?></h2>
		<button type="button" class="nf-icon-btn" data-nf-close-overlay aria-label="<?php esc_attr_e( 'بستن', 'namafilm' ); ?>">
			<?php namafilm_icon( 'close' ); ?>
		</button>
	</div>
	<p class="nf-drawer__empty" data-nf-watchlist-empty><?php esc_html_e( 'هنوز چیزی به لیست علاقه‌مندی‌ها اضافه نکرده‌اید.', 'namafilm' ); ?></p>
	<ul class="nf-drawer__list" data-nf-watchlist-list></ul>
</aside>

<main id="nf-main" class="nf-main">
