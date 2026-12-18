<?php
/**
 * Security hardening and safe output helpers.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove version and discovery metadata from the head.
 */
function namafilm_remove_head_clutter() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
}
add_action( 'init', 'namafilm_remove_head_clutter' );

/**
 * Disable XML-RPC (not used by this theme or the mobile app).
 *
 * @return bool
 */
function namafilm_disable_xmlrpc() {
	return false;
}
add_filter( 'xmlrpc_enabled', 'namafilm_disable_xmlrpc' );

/**
 * Remove user enumeration endpoints from the default REST API.
 *
 * The theme's own app API does not expose user lists.
 *
 * @param array $endpoints Registered endpoints.
 * @return array
 */
function namafilm_filter_rest_endpoints( $endpoints ) {
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'namafilm_filter_rest_endpoints' );

/**
 * Block author archive enumeration via ?author=ID for guests.
 */
function namafilm_block_author_enumeration() {
	if ( is_author() && ! is_user_logged_in() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'namafilm_block_author_enumeration' );

/**
 * Add conservative security headers on front-end responses.
 */
function namafilm_security_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	header( 'X-Frame-Options: SAMEORIGIN' );
}
add_action( 'send_headers', 'namafilm_security_headers' );

/**
 * Validate an HTTP(S) URL coming from post meta or user input.
 *
 * @param string $url Raw URL.
 * @return string Clean URL or empty string.
 */
function namafilm_safe_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}

	$scheme = wp_parse_url( $url, PHP_URL_SCHEME );
	if ( ! in_array( strtolower( (string) $scheme ), array( 'http', 'https' ), true ) ) {
		return '';
	}

	return esc_url_raw( $url, array( 'http', 'https' ) );
}

/**
 * List of hosts that may be embedded in an iframe player.
 *
 * @return string[]
 */
function namafilm_allowed_embed_hosts() {
	return apply_filters(
		'namafilm_allowed_embed_hosts',
		array(
			'www.youtube.com',
			'youtube.com',
			'www.youtube-nocookie.com',
			'youtube-nocookie.com',
			'youtu.be',
			'player.vimeo.com',
			'vimeo.com',
			'www.aparat.com',
			'aparat.com',
		)
	);
}

/**
 * Check whether a host is in the embed allow-list.
 *
 * @param string $url URL.
 * @return bool
 */
function namafilm_is_allowed_embed( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	return in_array( $host, namafilm_allowed_embed_hosts(), true );
}

/**
 * Build an embeddable player URL for supported providers.
 *
 * @param string $url Raw URL.
 * @return string Embed URL or empty string.
 */
function namafilm_get_embed_url( $url ) {
	$url = namafilm_safe_url( $url );
	if ( '' === $url ) {
		return '';
	}

	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$path = (string) wp_parse_url( $url, PHP_URL_PATH );

	if ( in_array( $host, array( 'www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'youtube-nocookie.com', 'youtu.be' ), true ) ) {
		$id = '';
		if ( 'youtu.be' === $host ) {
			$id = ltrim( $path, '/' );
		} elseif ( preg_match( '#^/(?:embed|shorts|live)/([A-Za-z0-9_-]{11})#', $path, $m ) ) {
			$id = $m[1];
		} else {
			parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $query );
			$id = isset( $query['v'] ) ? (string) $query['v'] : '';
		}
		if ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $id ) ) {
			return 'https://www.youtube-nocookie.com/embed/' . $id . '?rel=0';
		}
		return '';
	}

	if ( in_array( $host, array( 'player.vimeo.com', 'vimeo.com', 'www.vimeo.com' ), true ) ) {
		if ( preg_match( '#^/(?:video/)?(\d+)#', $path, $m ) ) {
			return 'https://player.vimeo.com/video/' . $m[1];
		}
		return '';
	}

	if ( in_array( $host, array( 'www.aparat.com', 'aparat.com' ), true ) ) {
		if ( preg_match( '#^/v/([A-Za-z0-9]+)#', $path, $m ) ) {
			return 'https://www.aparat.com/video/video/embed/videohash/' . $m[1] . '/vt/frame';
		}
		return '';
	}

	if ( namafilm_is_allowed_embed( $url ) ) {
		return $url;
	}

	return '';
}

/**
 * Check whether a URL points to a direct media file.
 *
 * @param string $url URL.
 * @return string 'hls', 'file' or empty string.
 */
function namafilm_media_type( $url ) {
	$path = strtolower( (string) wp_parse_url( $url, PHP_URL_PATH ) );
	if ( preg_match( '/\.m3u8$/', $path ) ) {
		return 'hls';
	}
	if ( preg_match( '/\.(mp4|webm|ogg|ogv|m4v)$/', $path ) ) {
		return 'file';
	}
	return '';
}
