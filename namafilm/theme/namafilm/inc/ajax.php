<?php
/**
 * AJAX handlers (nonce protected).
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Live search for the header overlay.
 */
function namafilm_ajax_search() {
	check_ajax_referer( 'namafilm_search', 'nonce' );

	$query = isset( $_POST['q'] ) ? sanitize_text_field( wp_unslash( $_POST['q'] ) ) : '';
	$len   = function_exists( 'mb_strlen' ) ? mb_strlen( $query ) : strlen( $query );

	if ( $len < 2 ) {
		wp_send_json_success( array( 'items' => array() ) );
	}

	$search = new WP_Query(
		array(
			'post_type'           => array( 'movie', 'series', 'post' ),
			'post_status'         => 'publish',
			's'                   => $query,
			'posts_per_page'      => 8,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	$items = array();
	foreach ( $search->posts as $item_post ) {
		$items[] = array(
			'id'         => $item_post->ID,
			'title'      => wp_strip_all_tags( get_the_title( $item_post ) ),
			'url'        => get_permalink( $item_post ),
			'poster'     => namafilm_get_poster( $item_post->ID, 'namafilm-poster-sm' ),
			'year'       => namafilm_get_year( $item_post->ID ),
			'rating'     => namafilm_get_rating( $item_post->ID ),
			'type_label' => namafilm_type_label( $item_post->ID ),
		);
	}
	wp_reset_postdata();

	wp_send_json_success( array( 'items' => $items ) );
}
add_action( 'wp_ajax_namafilm_search', 'namafilm_ajax_search' );
add_action( 'wp_ajax_nopriv_namafilm_search', 'namafilm_ajax_search' );
