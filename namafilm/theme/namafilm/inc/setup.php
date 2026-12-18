<?php
/**
 * Theme setup, assets and menus.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports.
 */
function namafilm_setup() {
	load_theme_textdomain( 'namafilm', NAMAFILM_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'comment-form', 'comment-list' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'namafilm-poster', 420, 630, true );
	add_image_size( 'namafilm-poster-sm', 210, 315, true );
	add_image_size( 'namafilm-backdrop', 1600, 900, true );
	add_image_size( 'namafilm-wide', 720, 405, true );

	register_nav_menus(
		array(
			'primary' => __( 'منوی اصلی', 'namafilm' ),
			'footer'  => __( 'منوی فوتر', 'namafilm' ),
		)
	);
}
add_action( 'after_setup_theme', 'namafilm_setup' );

/**
 * Content width for embeds.
 */
function namafilm_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'namafilm_content_width', 1200 );
}
add_action( 'after_setup_theme', 'namafilm_content_width', 0 );

/**
 * Enqueue front-end assets.
 */
function namafilm_enqueue_assets() {
	$main_css = NAMAFILM_DIR . '/assets/css/main.css';
	$main_js  = NAMAFILM_DIR . '/assets/js/main.js';

	wp_enqueue_style(
		'namafilm-main',
		NAMAFILM_URI . '/assets/css/main.css',
		array(),
		file_exists( $main_css ) ? (string) filemtime( $main_css ) : NAMAFILM_VERSION
	);

	$deps = array();
	if ( namafilm_current_post_has_hls() ) {
		$hls_js = NAMAFILM_DIR . '/assets/js/vendor/hls.min.js';
		if ( file_exists( $hls_js ) ) {
			wp_enqueue_script(
				'namafilm-hls',
				NAMAFILM_URI . '/assets/js/vendor/hls.min.js',
				array(),
				(string) filemtime( $hls_js ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
			$deps[] = 'namafilm-hls';
		}
	}

	wp_enqueue_script(
		'namafilm-main',
		NAMAFILM_URI . '/assets/js/main.js',
		$deps,
		file_exists( $main_js ) ? (string) filemtime( $main_js ) : NAMAFILM_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'namafilm-main',
		'namaFilm',
		array(
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'restUrl'  => esc_url_raw( rest_url( 'namafilm/v1/' ) ),
			'nonce'    => wp_create_nonce( 'namafilm_search' ),
			'homeUrl'  => esc_url_raw( home_url( '/' ) ),
			'isRtl'    => is_rtl(),
			'strings'  => array(
				'searchEmpty'    => __( 'عبارتی برای جست‌وجو بنویسید.', 'namafilm' ),
				'searchNoResult' => __( 'نتیجه‌ای پیدا نشد.', 'namafilm' ),
				'searchError'    => __( 'جست‌وجو انجام نشد. دوباره تلاش کنید.', 'namafilm' ),
				'watchlistEmpty' => __( 'هنوز چیزی به لیست علاقه‌مندی‌ها اضافه نکرده‌اید.', 'namafilm' ),
				'addedToList'    => __( 'به لیست علاقه‌مندی‌ها اضافه شد.', 'namafilm' ),
				'removedFromList' => __( 'از لیست علاقه‌مندی‌ها حذف شد.', 'namafilm' ),
				'addToListLabel'  => __( 'افزودن به لیست من', 'namafilm' ),
				'removeFromListLabel' => __( 'حذف از لیست من', 'namafilm' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'namafilm_enqueue_assets' );

/**
 * Check whether the current singular movie/series uses an HLS stream.
 *
 * @return bool
 */
function namafilm_current_post_has_hls() {
	if ( ! is_singular( array( 'movie', 'series' ) ) ) {
		return false;
	}

	$url = (string) get_post_meta( get_queried_object_id(), '_nf_watch_url', true );
	return (bool) preg_match( '/\.m3u8(\?.*)?$/i', $url );
}

/**
 * Add helpful body classes.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function namafilm_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'nf-archive-view';
	}
	if ( is_singular( array( 'movie', 'series' ) ) ) {
		$classes[] = 'nf-single-video';
	}
	return $classes;
}
add_filter( 'body_class', 'namafilm_body_classes' );

/**
 * Excerpt length for blog cards.
 *
 * @param int $length Default length.
 * @return int
 */
function namafilm_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'namafilm_excerpt_length' );

/**
 * Excerpt more sign.
 *
 * @param string $more Default more string.
 * @return string
 */
function namafilm_excerpt_more( $more ) {
	return is_rtl() ? ' …' : '…';
}
add_filter( 'excerpt_more', 'namafilm_excerpt_more' );

/**
 * Remove emoji detection script and styles (performance/privacy).
 */
function namafilm_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'namafilm_disable_emoji' );

/**
 * Add a pingback URL header only when needed (kept minimal).
 */
function namafilm_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'namafilm_pingback_header' );
