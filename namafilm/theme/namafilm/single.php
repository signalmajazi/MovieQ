<?php
/**
 * Single post/router template.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	if ( in_array( get_post_type(), array( 'movie', 'series' ), true ) ) {
		get_template_part( 'template-parts/single', 'video' );
	} else {
		get_template_part( 'template-parts/single', 'post' );
	}
endwhile;

get_footer();
