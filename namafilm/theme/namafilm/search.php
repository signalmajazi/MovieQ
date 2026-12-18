<?php
/**
 * Search results template.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<header class="nf-archive-head">
	<div class="nf-container">
		<?php namafilm_breadcrumb(); ?>
		<h1 class="nf-archive-title">
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'نتایج جست‌وجو برای: %s', 'namafilm' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
	</div>
</header>

<section class="nf-section nf-section--archive">
	<div class="nf-container">
		<?php if ( have_posts() ) : ?>
			<div class="nf-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					namafilm_render_card( get_the_ID() );
				endwhile;
				?>
			</div>
			<?php namafilm_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
