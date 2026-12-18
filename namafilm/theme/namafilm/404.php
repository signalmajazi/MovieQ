<?php
/**
 * 404 template.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="nf-404">
	<div class="nf-container nf-404__inner">
		<p class="nf-404__code" aria-hidden="true">404</p>
		<h1 class="nf-404__title"><?php esc_html_e( 'این صفحه پیدا نشد', 'namafilm' ); ?></h1>
		<p class="nf-404__text"><?php esc_html_e( 'شاید آدرس تغییر کرده یا محتوا حذف شده باشد. می‌توانید جست‌وجو کنید یا به صفحه اصلی برگردید.', 'namafilm' ); ?></p>
		<?php get_search_form(); ?>
		<a class="nf-btn nf-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php namafilm_icon( 'arrow-left' ); ?>
			<?php esc_html_e( 'بازگشت به صفحه اصلی', 'namafilm' ); ?>
		</a>
	</div>
</section>
<?php
get_footer();
