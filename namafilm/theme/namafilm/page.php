<?php
/**
 * Single page template.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'nf-article' ); ?>>
		<header class="nf-container nf-article__head">
			<?php namafilm_breadcrumb(); ?>
			<h1 class="nf-article__title"><?php the_title(); ?></h1>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="nf-container">
				<div class="nf-article__thumb">
					<?php the_post_thumbnail( 'namafilm-backdrop' ); ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="nf-container">
			<div class="nf-prose nf-article__content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="nf-page-links">',
						'after'  => '</div>',
					)
				);
				?>
			</div>
			<?php
			edit_post_link(
				__( 'ویرایش برگه', 'namafilm' ),
				'<p class="nf-edit-link">',
				'</p>'
			);
			?>
		</div>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
endwhile;

get_footer();
