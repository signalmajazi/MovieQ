<?php
/**
 * Site footer.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$about     = namafilm_mod( 'namafilm_footer_about' );
$copyright = namafilm_mod( 'namafilm_footer_copyright' );
$socials   = array(
	'telegram'  => __( 'تلگرام', 'namafilm' ),
	'instagram' => __( 'اینستاگرام', 'namafilm' ),
	'x'         => __( 'ایکس', 'namafilm' ),
);
?>
</main>

<footer class="nf-footer">
	<div class="nf-container nf-footer__grid">
		<div class="nf-footer__col nf-footer__about">
			<a class="nf-brand nf-brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="nf-brand__mark"><?php namafilm_icon( 'play' ); ?></span>
				<span class="nf-brand__text"><?php bloginfo( 'name' ); ?></span>
			</a>
			<?php if ( $about ) : ?>
				<p><?php echo esc_html( $about ); ?></p>
			<?php endif; ?>
			<?php
			$social_links = '';
			foreach ( $socials as $key => $label ) {
				$url = namafilm_mod( 'namafilm_social_' . $key );
				if ( $url ) {
					$social_links .= '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $label ) . '</a>';
				}
			}
			if ( $social_links ) :
				?>
				<div class="nf-socials"><?php echo wp_kses_post( $social_links ); ?></div>
			<?php endif; ?>
		</div>

		<div class="nf-footer__col">
			<h2 class="nf-footer__title"><?php esc_html_e( 'دسترسی سریع', 'namafilm' ); ?></h2>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'nf-footer__menu',
						'depth'          => 1,
					)
				);
			} else {
				namafilm_menu_fallback();
			}
			?>
		</div>

		<div class="nf-footer__col">
			<h2 class="nf-footer__title"><?php esc_html_e( 'ژانرهای محبوب', 'namafilm' ); ?></h2>
			<?php
			$genres = get_terms(
				array(
					'taxonomy'   => 'genre',
					'hide_empty' => true,
					'number'     => 8,
					'orderby'    => 'count',
					'order'      => 'DESC',
				)
			);
			if ( ! is_wp_error( $genres ) && ! empty( $genres ) ) :
				?>
				<ul class="nf-footer__terms">
					<?php foreach ( $genres as $genre ) : ?>
						<li><a href="<?php echo esc_url( get_term_link( $genre ) ); ?>"><?php echo esc_html( $genre->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p class="nf-footer__muted"><?php esc_html_e( 'هنوز ژانری ثبت نشده است.', 'namafilm' ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="nf-container nf-footer__bottom">
		<p>
			<?php
			if ( $copyright ) {
				echo esc_html( $copyright );
			} else {
				echo esc_html( sprintf( /* translators: 1: year, 2: site name */ __( '© %1$s %2$s — همه حقوق محفوظ است.', 'namafilm' ), wp_date( 'Y' ), get_bloginfo( 'name' ) ) );
			}
			?>
		</p>
		<button type="button" class="nf-top-btn" data-nf-top aria-label="<?php esc_attr_e( 'بازگشت به بالا', 'namafilm' ); ?>">
			<?php namafilm_icon( 'arrow-up' ); ?>
		</button>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
