<?php
/**
 * Reusable content card.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
if ( ! $post_id ) {
	return;
}

$poster    = namafilm_get_poster( $post_id, 'namafilm-poster' );
$type      = get_post_type( $post_id );
$is_video  = in_array( $type, array( 'movie', 'series' ), true );
$title     = get_the_title( $post_id );
$permalink = get_permalink( $post_id );
$year      = namafilm_get_year( $post_id );
$rating    = namafilm_rating_badge( $post_id );
?>
<article <?php post_class( 'nf-card', $post_id ); ?> data-nf-card>
	<a class="nf-card__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
		<?php if ( $poster ) : ?>
			<img src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async" width="210" height="315">
		<?php else : ?>
			<span class="nf-card__placeholder" aria-hidden="true"><?php namafilm_icon( $is_video ? 'film' : 'list' ); ?></span>
		<?php endif; ?>
		<?php if ( $is_video ) : ?>
			<span class="nf-card__type"><?php echo esc_html( namafilm_type_label( $post_id ) ); ?></span>
		<?php endif; ?>
		<?php echo $rating; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside helper. ?>
	</a>

	<?php if ( $is_video ) : ?>
		<button
			type="button"
			class="nf-card__fav"
			data-nf-fav="<?php echo esc_attr( $post_id ); ?>"
			data-title="<?php echo esc_attr( $title ); ?>"
			data-poster="<?php echo esc_url( $poster ); ?>"
			data-url="<?php echo esc_url( $permalink ); ?>"
			aria-pressed="false"
			aria-label="<?php echo esc_attr( sprintf( /* translators: %s: title */ __( 'افزودن «%s» به لیست علاقه‌مندی‌ها', 'namafilm' ), $title ) ); ?>"
		>
			<span class="nf-fav-on"><?php namafilm_icon( 'heart-fill' ); ?></span>
			<span class="nf-fav-off"><?php namafilm_icon( 'heart' ); ?></span>
		</button>
	<?php endif; ?>

	<div class="nf-card__body">
		<h3 class="nf-card__title">
			<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
		</h3>
		<?php if ( $year ) : ?>
			<p class="nf-card__meta"><?php echo esc_html( $year ); ?></p>
		<?php endif; ?>
	</div>
</article>
