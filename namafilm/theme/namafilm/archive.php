<?php
/**
 * Archive template (movies, series, taxonomies, dates).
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
		<h1 class="nf-archive-title"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<div class="nf-archive-desc"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
		<?php endif; ?>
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
