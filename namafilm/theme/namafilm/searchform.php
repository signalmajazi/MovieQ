<?php
/**
 * Search form.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$namafilm_search_id = wp_unique_id( 'nf-search-form-' );
?>
<form role="search" method="get" class="nf-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $namafilm_search_id ); ?>"><?php esc_html_e( 'جست‌وجو', 'namafilm' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $namafilm_search_id ); ?>" class="nf-searchform__input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'جست‌وجو…', 'namafilm' ); ?>">
	<button type="submit" class="nf-searchform__btn" aria-label="<?php esc_attr_e( 'جست‌وجو', 'namafilm' ); ?>">
		<?php namafilm_icon( 'search' ); ?>
	</button>
</form>
