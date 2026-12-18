<?php
/**
 * Single blog post template part.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'nf-article' ); ?>>
	<header class="nf-container nf-article__head">
		<?php namafilm_breadcrumb(); ?>
		<h1 class="nf-article__title"><?php the_title(); ?></h1>
		<p class="nf-article__meta">
			<?php namafilm_icon( 'calendar' ); ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<span aria-hidden="true">•</span>
			<span><?php echo esc_html( get_the_author() ); ?></span>
		</p>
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
			__( 'ویرایش مطلب', 'namafilm' ),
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
