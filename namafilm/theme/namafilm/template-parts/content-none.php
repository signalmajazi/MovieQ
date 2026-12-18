<?php
/**
 * Empty state for archives/search.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="nf-empty">
	<span class="nf-empty__icon"><?php namafilm_icon( 'search' ); ?></span>
	<h2><?php esc_html_e( 'چیزی برای نمایش نیست', 'namafilm' ); ?></h2>
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'عبارت دیگری را امتحان کنید.', 'namafilm' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'هنوز محتوایی در این بخش منتشر نشده است.', 'namafilm' ); ?></p>
	<?php endif; ?>
	<?php get_search_form(); ?>
</div>
