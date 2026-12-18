<?php
/**
 * REST API for the mobile app (namespace namafilm/v1).
 *
 * Public read endpoints + authenticated watchlist endpoints.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register REST routes.
 */
function namafilm_register_rest_routes() {
	register_rest_route(
		'namafilm/v1',
		'/health',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'namafilm_rest_health',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'namafilm/v1',
		'/movies',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'namafilm_rest_movies',
			'permission_callback' => '__return_true',
			'args'                => namafilm_rest_movies_args(),
		)
	);

	register_rest_route(
		'namafilm/v1',
		'/movies/(?P<id>\d+)',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'namafilm_rest_movie',
			'permission_callback' => '__return_true',
			'args'                => array(
				'id' => array(
					'sanitize_callback' => 'absint',
					'required'          => true,
				),
			),
		)
	);

	register_rest_route(
		'namafilm/v1',
		'/search',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'namafilm_rest_search',
			'permission_callback' => '__return_true',
			'args'                => array(
				'q'        => array(
					'sanitize_callback' => 'sanitize_text_field',
					'required'          => true,
				),
				'page'     => array(
					'sanitize_callback' => 'absint',
					'default'           => 1,
				),
				'per_page' => array(
					'sanitize_callback' => 'absint',
					'default'           => 12,
				),
			),
		)
	);

	register_rest_route(
		'namafilm/v1',
		'/genres',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'namafilm_rest_genres',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'namafilm/v1',
		'/taxonomies/(?P<taxonomy>[a-z_]+)',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'namafilm_rest_taxonomy_terms',
			'permission_callback' => '__return_true',
			'args'                => array(
				'taxonomy' => array(
					'sanitize_callback' => 'sanitize_key',
					'required'          => true,
				),
			),
		)
	);

	register_rest_route(
		'namafilm/v1',
		'/watchlist',
		array(
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => 'namafilm_rest_watchlist_get',
				'permission_callback' => 'is_user_logged_in',
			),
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => 'namafilm_rest_watchlist_add',
				'permission_callback' => 'is_user_logged_in',
				'args'                => array(
					'id' => array(
						'sanitize_callback' => 'absint',
						'required'          => true,
					),
				),
			),
			array(
				'methods'             => WP_REST_Server::DELETABLE,
				'callback'            => 'namafilm_rest_watchlist_remove',
				'permission_callback' => 'is_user_logged_in',
				'args'                => array(
					'id' => array(
						'sanitize_callback' => 'absint',
						'required'          => true,
					),
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'namafilm_register_rest_routes' );

/**
 * Shared arguments for movie listing endpoints.
 *
 * @return array
 */
function namafilm_rest_movies_args() {
	return array(
		'page'     => array(
			'sanitize_callback' => 'absint',
			'default'           => 1,
		),
		'per_page' => array(
			'sanitize_callback' => 'absint',
			'default'           => 12,
		),
		'search'   => array(
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		),
		'genre'    => array(
			'sanitize_callback' => 'sanitize_title',
			'default'           => '',
		),
		'type'     => array(
			'sanitize_callback' => 'sanitize_key',
			'default'           => '',
		),
		'include'  => array(
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		),
		'orderby'  => array(
			'sanitize_callback' => 'sanitize_key',
			'default'           => 'latest',
		),
	);
}

/**
 * Health check endpoint.
 *
 * @return WP_REST_Response
 */
function namafilm_rest_health() {
	return rest_ensure_response(
		array(
			'ok'      => true,
			'site'    => wp_strip_all_tags( get_bloginfo( 'name' ) ),
			'version' => NAMAFILM_VERSION,
			'time'    => current_time( 'c' ),
		)
	);
}

/**
 * List movies/series.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function namafilm_rest_movies( $request ) {
	$page     = max( 1, (int) $request->get_param( 'page' ) );
	$per_page = min( 50, max( 1, (int) $request->get_param( 'per_page' ) ) );
	$type     = (string) $request->get_param( 'type' );

	$post_type = in_array( $type, array( 'movie', 'series' ), true ) ? $type : array( 'movie', 'series' );

	$args = array(
		'post_type'           => $post_type,
		'post_status'         => 'publish',
		'paged'               => $page,
		'posts_per_page'      => $per_page,
		'ignore_sticky_posts' => true,
	);

	$search = (string) $request->get_param( 'search' );
	if ( '' !== $search ) {
		$args['s'] = $search;
	}

	$genre = (string) $request->get_param( 'genre' );
	if ( '' !== $genre ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'genre',
				'field'    => 'slug',
				'terms'    => $genre,
			),
		);
	}

	$include = (string) $request->get_param( 'include' );
	if ( '' !== $include ) {
		$ids              = array_values( array_filter( array_map( 'absint', explode( ',', $include ) ) ) );
		$args['post__in'] = ! empty( $ids ) ? array_slice( $ids, 0, 200 ) : array( 0 );
		$args['orderby']  = 'post__in';
	}

	$orderby = (string) $request->get_param( 'orderby' );
	if ( '' === $include ) {
		if ( 'rating' === $orderby ) {
			$args['meta_key'] = '_nf_imdb_rating'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
		} elseif ( 'title' === $orderby ) {
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
		} else {
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
		}
	}

	$query = new WP_Query( $args );
	$items = array();
	foreach ( $query->posts as $item_post ) {
		$items[] = namafilm_rest_format_item( $item_post );
	}

	$response = rest_ensure_response(
		array(
			'items' => $items,
			'total' => (int) $query->found_posts,
			'pages' => (int) $query->max_num_pages,
			'page'  => $page,
		)
	);
	$response->header( 'X-WP-Total', (string) $query->found_posts );
	$response->header( 'X-WP-TotalPages', (string) $query->max_num_pages );

	return $response;
}

/**
 * Search movies/series.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function namafilm_rest_search( $request ) {
	$request->set_param( 'search', (string) $request->get_param( 'q' ) );
	return namafilm_rest_movies( $request );
}

/**
 * Single movie/series details.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function namafilm_rest_movie( $request ) {
	$post = get_post( (int) $request->get_param( 'id' ) );

	if ( ! $post || ! in_array( $post->post_type, array( 'movie', 'series' ), true ) || 'publish' !== $post->post_status ) {
		return new WP_Error( 'namafilm_not_found', __( 'موردی با این شناسه پیدا نشد.', 'namafilm' ), array( 'status' => 404 ) );
	}

	if ( '' !== $post->post_password ) {
		return new WP_Error( 'namafilm_forbidden', __( 'دسترسی به این محتوا محدود است.', 'namafilm' ), array( 'status' => 403 ) );
	}

	return rest_ensure_response( namafilm_rest_format_item( $post ) );
}

/**
 * Genre terms.
 *
 * @return WP_REST_Response
 */
function namafilm_rest_genres() {
	return namafilm_rest_terms_for( 'genre' );
}

/**
 * Terms for one allowed taxonomy.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function namafilm_rest_taxonomy_terms( $request ) {
	$allowed = array( 'genre', 'country', 'language', 'quality', 'actor', 'director', 'collection' );
	$tax     = sanitize_key( (string) $request->get_param( 'taxonomy' ) );

	if ( ! in_array( $tax, $allowed, true ) ) {
		return new WP_Error( 'namafilm_invalid_taxonomy', __( 'این دسته‌بندی پشتیبانی نمی‌شود.', 'namafilm' ), array( 'status' => 400 ) );
	}

	return namafilm_rest_terms_for( $tax );
}

/**
 * Build a terms response.
 *
 * @param string $taxonomy Taxonomy name.
 * @return WP_REST_Response
 */
function namafilm_rest_terms_for( $taxonomy ) {
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 200,
		)
	);

	if ( is_wp_error( $terms ) ) {
		$terms = array();
	}

	$items = array();
	foreach ( $terms as $term ) {
		$items[] = array(
			'id'    => (int) $term->term_id,
			'name'  => $term->name,
			'slug'  => $term->slug,
			'count' => (int) $term->count,
		);
	}

	return rest_ensure_response( array( 'items' => $items ) );
}

/**
 * Current user's watchlist IDs.
 *
 * @return int[]
 */
function namafilm_get_user_watchlist() {
	$ids = get_user_meta( get_current_user_id(), '_nf_watchlist', true );
	if ( ! is_array( $ids ) ) {
		return array();
	}
	$ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
	return $ids;
}

/**
 * GET watchlist.
 *
 * @return WP_REST_Response
 */
function namafilm_rest_watchlist_get() {
	return rest_ensure_response( array( 'items' => namafilm_get_user_watchlist() ) );
}

/**
 * Add an item to the watchlist.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function namafilm_rest_watchlist_add( $request ) {
	$post_id = absint( $request->get_param( 'id' ) );
	$post    = get_post( $post_id );

	if ( ! $post || ! in_array( $post->post_type, array( 'movie', 'series' ), true ) || 'publish' !== $post->post_status ) {
		return new WP_Error( 'namafilm_invalid_item', __( 'این محتوا قابل افزودن به لیست نیست.', 'namafilm' ), array( 'status' => 400 ) );
	}

	$ids = namafilm_get_user_watchlist();
	if ( ! in_array( $post_id, $ids, true ) ) {
		array_unshift( $ids, $post_id );
		$ids = array_slice( $ids, 0, 200 );
		update_user_meta( get_current_user_id(), '_nf_watchlist', $ids );
	}

	return rest_ensure_response( array( 'items' => $ids ) );
}

/**
 * Remove an item from the watchlist.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function namafilm_rest_watchlist_remove( $request ) {
	$post_id = absint( $request->get_param( 'id' ) );
	$ids     = array_values( array_diff( namafilm_get_user_watchlist(), array( $post_id ) ) );
	update_user_meta( get_current_user_id(), '_nf_watchlist', $ids );

	return rest_ensure_response( array( 'items' => $ids ) );
}

/**
 * Get terms as simple arrays for REST output.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy.
 * @return array<int, array{id:int,name:string,slug:string}>
 */
function namafilm_rest_post_terms( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( is_wp_error( $terms ) || ! $terms ) {
		return array();
	}

	$out = array();
	foreach ( $terms as $term ) {
		$out[] = array(
			'id'   => (int) $term->term_id,
			'name' => $term->name,
			'slug' => $term->slug,
		);
	}
	return $out;
}

/**
 * Normalize a post for the app API.
 *
 * @param WP_Post $post Post object.
 * @return array
 */
function namafilm_rest_format_item( $post ) {
	$id = (int) $post->ID;

	if ( has_excerpt( $id ) ) {
		$excerpt = wp_strip_all_tags( get_the_excerpt( $id ) );
	} else {
		$excerpt = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 32, '…' );
	}

	$content = apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound

	return array(
		'id'             => $id,
		'slug'           => $post->post_name,
		'type'           => $post->post_type,
		'type_label'     => namafilm_type_label( $id ),
		'title'          => wp_strip_all_tags( wp_specialchars_decode( get_the_title( $id ), ENT_QUOTES ) ),
		'original_title' => namafilm_meta( $id, 'original_title' ),
		'excerpt'        => $excerpt,
		'content'        => wp_kses_post( $content ),
		'poster'         => namafilm_get_poster( $id, 'namafilm-poster' ),
		'backdrop'       => namafilm_get_backdrop( $id, 'namafilm-backdrop' ),
		'year'           => namafilm_get_year( $id ),
		'runtime'        => namafilm_meta( $id, 'runtime' ),
		'imdb_rating'    => namafilm_get_rating( $id ),
		'status'         => namafilm_meta( $id, 'status' ),
		'featured'       => namafilm_is_featured( $id ),
		'genres'         => namafilm_rest_post_terms( $id, 'genre' ),
		'countries'      => namafilm_rest_post_terms( $id, 'country' ),
		'languages'      => namafilm_rest_post_terms( $id, 'language' ),
		'qualities'      => namafilm_rest_post_terms( $id, 'quality' ),
		'cast'           => namafilm_rest_post_terms( $id, 'actor' ),
		'directors'      => namafilm_rest_post_terms( $id, 'director' ),
		'collections'    => namafilm_rest_post_terms( $id, 'collection' ),
		'watch_url'      => namafilm_safe_url( namafilm_meta( $id, 'watch_url' ) ),
		'trailer_url'    => namafilm_safe_url( namafilm_meta( $id, 'trailer_url' ) ),
		'download_links' => namafilm_get_download_links( $id ),
		'episodes'       => namafilm_get_episodes( $id ),
		'permalink'      => get_permalink( $id ),
		'date'           => get_the_date( 'c', $id ),
		'modified'       => get_the_modified_date( 'c', $id ),
	);
}
