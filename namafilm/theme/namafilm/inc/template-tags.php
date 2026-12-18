<?php
/**
 * Template helper functions.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a NamaFilm meta value safely.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key without prefix.
 * @param string $default Default value.
 * @return string
 */
function namafilm_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, '_nf_' . $key, true );
	return '' !== $value ? (string) $value : $default;
}

/**
 * Get poster image URL (featured image first, then external poster field).
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 * @return string
 */
function namafilm_get_poster( $post_id, $size = 'namafilm-poster' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, $size );
		if ( $url ) {
			return $url;
		}
	}
	return namafilm_safe_url( get_post_meta( $post_id, '_nf_poster_url', true ) );
}

/**
 * Get backdrop image URL.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 * @return string
 */
function namafilm_get_backdrop( $post_id, $size = 'namafilm-backdrop' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, $size );
		if ( $url ) {
			return $url;
		}
	}
	$backdrop = namafilm_safe_url( get_post_meta( $post_id, '_nf_backdrop_url', true ) );
	if ( $backdrop ) {
		return $backdrop;
	}
	return namafilm_get_poster( $post_id, 'full' );
}

/**
 * Get IMDb-style rating (0–10).
 *
 * @param int $post_id Post ID.
 * @return float
 */
function namafilm_get_rating( $post_id ) {
	return (float) get_post_meta( $post_id, '_nf_imdb_rating', true );
}

/**
 * Get release year.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function namafilm_get_year( $post_id ) {
	$year = (int) get_post_meta( $post_id, '_nf_year', true );
	return $year > 0 ? (string) $year : '';
}

/**
 * Human label for content type.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function namafilm_type_label( $post_id ) {
	$type = get_post_type( $post_id );
	if ( 'movie' === $type ) {
		return __( 'فیلم', 'namafilm' );
	}
	if ( 'series' === $type ) {
		return __( 'سریال', 'namafilm' );
	}
	if ( 'post' === $type ) {
		return __( 'مقاله', 'namafilm' );
	}
	return '';
}

/**
 * Get linked taxonomy terms.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy name.
 * @param string $sep      Separator.
 * @return string
 */
function namafilm_term_list( $post_id, $taxonomy, $sep = '، ' ) {
	$terms = get_the_term_list( $post_id, $taxonomy, '', $sep );
	if ( is_wp_error( $terms ) || ! $terms ) {
		return '';
	}
	return $terms;
}

/**
 * Parse download link lines: "کیفیت | حجم | لینک" or "کیفیت | لینک".
 *
 * @param int $post_id Post ID.
 * @return array<int, array{label:string,size:string,url:string}>
 */
function namafilm_get_download_links( $post_id ) {
	$raw = (string) get_post_meta( $post_id, '_nf_download_links', true );
	if ( '' === trim( $raw ) ) {
		return array();
	}

	$links = array();
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	if ( ! is_array( $lines ) ) {
		return array();
	}

	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) >= 3 ) {
			$label = sanitize_text_field( $parts[0] );
			$size  = sanitize_text_field( $parts[1] );
			$url   = namafilm_safe_url( $parts[2] );
		} elseif ( 2 === count( $parts ) ) {
			$label = sanitize_text_field( $parts[0] );
			$size  = '';
			$url   = namafilm_safe_url( $parts[1] );
		} else {
			continue;
		}

		if ( '' !== $url ) {
			$links[] = array(
				'label' => $label ? $label : __( 'دانلود', 'namafilm' ),
				'size'  => $size,
				'url'   => $url,
			);
		}
	}

	return $links;
}

/**
 * Parse episode lines: "فصل | قسمت | عنوان | لینک".
 *
 * @param int $post_id Post ID.
 * @return array<int, array{season:string,episode:string,title:string,url:string}>
 */
function namafilm_get_episodes( $post_id ) {
	$raw = (string) get_post_meta( $post_id, '_nf_episodes', true );
	if ( '' === trim( $raw ) ) {
		return array();
	}

	$episodes = array();
	$lines    = preg_split( '/\r\n|\r|\n/', $raw );
	if ( ! is_array( $lines ) ) {
		return array();
	}

	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) < 4 ) {
			continue;
		}
		$url = namafilm_safe_url( $parts[3] );
		if ( '' === $url ) {
			continue;
		}
		$episodes[] = array(
			'season'  => sanitize_text_field( $parts[0] ),
			'episode' => sanitize_text_field( $parts[1] ),
			'title'   => sanitize_text_field( $parts[2] ),
			'url'     => $url,
		);
	}

	return $episodes;
}

/**
 * Whether the post is marked as featured in the hero slider.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function namafilm_is_featured( $post_id ) {
	return (bool) get_post_meta( $post_id, '_nf_featured', true );
}

/**
 * Render breadcrumb navigation.
 */
function namafilm_breadcrumb() {
	if ( is_front_page() ) {
		return;
	}

	echo '<nav class="nf-breadcrumb" aria-label="' . esc_attr__( 'مسیر صفحه', 'namafilm' ) . '"><ol>';

	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'خانه', 'namafilm' ) . '</a></li>';

	if ( is_singular( array( 'movie', 'series' ) ) ) {
		$archive = get_post_type_archive_link( get_post_type() );
		if ( $archive ) {
			echo '<li><a href="' . esc_url( $archive ) . '">' . esc_html( namafilm_type_label( get_the_ID() ) . '‌ها' ) . '</a></li>';
		}
		echo '<li aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( is_singular() ) {
		echo '<li aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( is_tax() || is_category() || is_tag() ) {
		echo '<li aria-current="page">' . esc_html( single_term_title( '', false ) ) . '</li>';
	} elseif ( is_post_type_archive() ) {
		echo '<li aria-current="page">' . esc_html( post_type_archive_title( '', false ) ) . '</li>';
	} elseif ( is_search() ) {
		echo '<li aria-current="page">' . esc_html__( 'جست‌وجو', 'namafilm' ) . '</li>';
	} elseif ( is_404() ) {
		echo '<li aria-current="page">' . esc_html__( 'صفحه پیدا نشد', 'namafilm' ) . '</li>';
	} elseif ( is_archive() ) {
		echo '<li aria-current="page">' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</li>';
	}

	echo '</ol></nav>';
}

/**
 * Render pagination for archive queries.
 */
function namafilm_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => namafilm_icon( 'chevron-right', false ) . '<span class="screen-reader-text">' . esc_html__( 'قبلی', 'namafilm' ) . '</span>',
			'next_text'          => namafilm_icon( 'chevron-left', false ) . '<span class="screen-reader-text">' . esc_html__( 'بعدی', 'namafilm' ) . '</span>',
			'screen_reader_text' => esc_html__( 'صفحه‌بندی نوشته‌ها', 'namafilm' ),
			'class'              => 'nf-pagination',
		)
	);
}

/**
 * Related movie/series query by shared genres.
 *
 * @param int $post_id Current post ID.
 * @param int $limit   Number of items.
 * @return WP_Query
 */
function namafilm_related_query( $post_id, $limit = 6 ) {
	$post_type = get_post_type( $post_id );
	if ( ! in_array( $post_type, array( 'movie', 'series' ), true ) ) {
		$post_type = 'post';
	}

	$args = array(
		'post_type'           => $post_type,
		'post_status'         => 'publish',
		'posts_per_page'      => absint( $limit ),
		'post__not_in'        => array( absint( $post_id ) ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( 'post' !== $post_type ) {
		$genres = wp_get_post_terms( $post_id, 'genre', array( 'fields' => 'ids' ) );
		if ( ! is_wp_error( $genres ) && ! empty( $genres ) ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'genre',
					'field'    => 'term_id',
					'terms'    => array_map( 'absint', $genres ),
				),
			);
		}
	}

	return new WP_Query( $args );
}

/**
 * Render a movie/series/post card.
 *
 * @param int $post_id Post ID.
 */
function namafilm_render_card( $post_id ) {
	get_template_part( 'template-parts/content', 'card', array( 'post_id' => $post_id ) );
}

/**
 * Fallback menu when no menu is assigned.
 */
function namafilm_menu_fallback() {
	$items = array(
		array(
			'label' => __( 'خانه', 'namafilm' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => __( 'فیلم‌ها', 'namafilm' ),
			'url'   => get_post_type_archive_link( 'movie' ) ?: home_url( '/movies/' ),
		),
		array(
			'label' => __( 'سریال‌ها', 'namafilm' ),
			'url'   => get_post_type_archive_link( 'series' ) ?: home_url( '/series/' ),
		),
	);

	echo '<ul class="nf-menu">';
	foreach ( $items as $item ) {
		echo '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Rating badge markup.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function namafilm_rating_badge( $post_id ) {
	$rating = namafilm_get_rating( $post_id );
	if ( $rating <= 0 ) {
		return '';
	}
	return '<span class="nf-rating" aria-label="' . esc_attr( sprintf( /* translators: %s: rating */ __( 'امتیاز %s از ۱۰', 'namafilm' ), number_format_i18n( $rating, 1 ) ) ) . '">'
		. namafilm_icon( 'star', false )
		. '<b>' . esc_html( number_format_i18n( $rating, 1 ) ) . '</b></span>';
}
