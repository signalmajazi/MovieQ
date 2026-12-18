<?php
/**
 * Custom post types and taxonomies.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register movie, series and taxonomies.
 */
function namafilm_register_content() {
	$labels_movie = array(
		'name'               => __( 'فیلم‌ها', 'namafilm' ),
		'singular_name'      => __( 'فیلم', 'namafilm' ),
		'menu_name'          => __( 'فیلم‌ها', 'namafilm' ),
		'add_new'            => __( 'افزودن فیلم', 'namafilm' ),
		'add_new_item'       => __( 'افزودن فیلم جدید', 'namafilm' ),
		'edit_item'          => __( 'ویرایش فیلم', 'namafilm' ),
		'new_item'           => __( 'فیلم جدید', 'namafilm' ),
		'view_item'          => __( 'نمایش فیلم', 'namafilm' ),
		'search_items'       => __( 'جست‌وجوی فیلم‌ها', 'namafilm' ),
		'not_found'          => __( 'فیلمی یافت نشد.', 'namafilm' ),
		'not_found_in_trash' => __( 'فیلمی در زباله‌دان نیست.', 'namafilm' ),
		'all_items'          => __( 'همه فیلم‌ها', 'namafilm' ),
	);

	register_post_type(
		'movie',
		array(
			'labels'             => $labels_movie,
			'public'             => true,
			'has_archive'        => 'movies',
			'rewrite'            => array(
				'slug'       => 'movie',
				'with_front' => false,
			),
			'menu_icon'          => 'dashicons-video-alt2',
			'menu_position'      => 5,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'show_in_rest'       => true,
			'rest_base'          => 'movie',
			'publicly_queryable' => true,
			'show_ui'            => true,
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
		)
	);

	$labels_series = array(
		'name'               => __( 'سریال‌ها', 'namafilm' ),
		'singular_name'      => __( 'سریال', 'namafilm' ),
		'menu_name'          => __( 'سریال‌ها', 'namafilm' ),
		'add_new'            => __( 'افزودن سریال', 'namafilm' ),
		'add_new_item'       => __( 'افزودن سریال جدید', 'namafilm' ),
		'edit_item'          => __( 'ویرایش سریال', 'namafilm' ),
		'new_item'           => __( 'سریال جدید', 'namafilm' ),
		'view_item'          => __( 'نمایش سریال', 'namafilm' ),
		'search_items'       => __( 'جست‌وجوی سریال‌ها', 'namafilm' ),
		'not_found'          => __( 'سریالی یافت نشد.', 'namafilm' ),
		'not_found_in_trash' => __( 'سریالی در زباله‌دان نیست.', 'namafilm' ),
		'all_items'          => __( 'همه سریال‌ها', 'namafilm' ),
	);

	register_post_type(
		'series',
		array(
			'labels'             => $labels_series,
			'public'             => true,
			'has_archive'        => 'series',
			'rewrite'            => array(
				'slug'       => 'series',
				'with_front' => false,
			),
			'menu_icon'          => 'dashicons-desktop',
			'menu_position'      => 6,
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'show_in_rest'       => true,
			'rest_base'          => 'series',
			'publicly_queryable' => true,
			'show_ui'            => true,
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
		)
	);

	$taxonomies = array(
		'genre'      => array(
			'label'        => __( 'ژانر', 'namafilm' ),
			'plural'       => __( 'ژانرها', 'namafilm' ),
			'hierarchical' => true,
			'slug'         => 'genre',
		),
		'country'    => array(
			'label'        => __( 'کشور', 'namafilm' ),
			'plural'       => __( 'کشورها', 'namafilm' ),
			'hierarchical' => true,
			'slug'         => 'country',
		),
		'language'   => array(
			'label'        => __( 'زبان', 'namafilm' ),
			'plural'       => __( 'زبان‌ها', 'namafilm' ),
			'hierarchical' => true,
			'slug'         => 'language',
		),
		'quality'    => array(
			'label'        => __( 'کیفیت', 'namafilm' ),
			'plural'       => __( 'کیفیت‌ها', 'namafilm' ),
			'hierarchical' => false,
			'slug'         => 'quality',
		),
		'actor'      => array(
			'label'        => __( 'بازیگر', 'namafilm' ),
			'plural'       => __( 'بازیگران', 'namafilm' ),
			'hierarchical' => false,
			'slug'         => 'actor',
		),
		'director'   => array(
			'label'        => __( 'کارگردان', 'namafilm' ),
			'plural'       => __( 'کارگردان‌ها', 'namafilm' ),
			'hierarchical' => false,
			'slug'         => 'director',
		),
		'collection' => array(
			'label'        => __( 'کالکشن', 'namafilm' ),
			'plural'       => __( 'کالکشن‌ها', 'namafilm' ),
			'hierarchical' => true,
			'slug'         => 'collection',
		),
	);

	foreach ( $taxonomies as $name => $args ) {
		register_taxonomy(
			$name,
			array( 'movie', 'series' ),
			array(
				'labels'            => array(
					'name'          => $args['plural'],
					'singular_name' => $args['label'],
					'menu_name'     => $args['plural'],
				),
				'public'            => true,
				'hierarchical'      => $args['hierarchical'],
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => $args['slug'],
					'with_front' => false,
				),
			)
		);
	}
}
add_action( 'init', 'namafilm_register_content' );

/**
 * Add useful admin columns for movie/series.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function namafilm_admin_columns( $columns ) {
	$post_type = isset( $_GET['post_type'] ) ? sanitize_key( wp_unslash( $_GET['post_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $post_type, array( 'movie', 'series' ), true ) ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['nf_year']    = __( 'سال', 'namafilm' );
				$new['nf_rating']  = __( 'امتیاز IMDb', 'namafilm' );
				$new['nf_featured'] = __( 'ویژه', 'namafilm' );
			}
		}
		return $new;
	}
	return $columns;
}
add_filter( 'manage_posts_columns', 'namafilm_admin_columns' );

/**
 * Render custom admin column values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function namafilm_admin_column_value( $column, $post_id ) {
	if ( 'nf_year' === $column ) {
		$year = get_post_meta( $post_id, '_nf_year', true );
		echo $year ? esc_html( $year ) : '—';
	} elseif ( 'nf_rating' === $column ) {
		$rating = get_post_meta( $post_id, '_nf_imdb_rating', true );
		echo $rating ? esc_html( number_format_i18n( (float) $rating, 1 ) ) : '—';
	} elseif ( 'nf_featured' === $column ) {
		echo get_post_meta( $post_id, '_nf_featured', true ) ? '★' : '—';
	}
}
add_action( 'manage_posts_custom_column', 'namafilm_admin_column_value', 10, 2 );
