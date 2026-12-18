<?php
/**
 * Admin guide page and small onboarding notices.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme guide page under Appearance.
 */
function namafilm_admin_menu() {
	add_theme_page(
		__( 'راهنمای نمافیلم', 'namafilm' ),
		__( 'راهنمای نمافیلم', 'namafilm' ),
		'edit_theme_options',
		'namafilm-guide',
		'namafilm_render_guide_page'
	);
}
add_action( 'admin_menu', 'namafilm_admin_menu' );

/**
 * Render the guide page.
 */
function namafilm_render_guide_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$movie_count  = (int) wp_count_posts( 'movie' )->publish;
	$series_count = (int) wp_count_posts( 'series' )->publish;
	$permalinks   = (bool) get_option( 'permalink_structure' );
	$is_https     = 0 === strpos( home_url(), 'https://' );
	?>
	<div class="wrap nf-guide">
		<h1><?php esc_html_e( 'راهنمای قالب نمافیلم', 'namafilm' ); ?></h1>
		<p class="description">
			<?php esc_html_e( 'این صفحه نکات سریع راه‌اندازی و وضعیت فعلی سایت را نشان می‌دهد.', 'namafilm' ); ?>
		</p>

		<div class="nf-guide__cards">
			<div class="card">
				<h2><?php esc_html_e( 'آمار محتوا', 'namafilm' ); ?></h2>
				<ul>
					<li>
						<?php
						printf(
							/* translators: %s: number of movies */
							esc_html__( 'فیلم‌های منتشرشده: %s', 'namafilm' ),
							esc_html( number_format_i18n( $movie_count ) )
						);
						?>
					</li>
					<li>
						<?php
						printf(
							/* translators: %s: number of series */
							esc_html__( 'سریال‌های منتشرشده: %s', 'namafilm' ),
							esc_html( number_format_i18n( $series_count ) )
						);
						?>
					</li>
				</ul>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=movie' ) ); ?>">
						<?php esc_html_e( 'افزودن فیلم', 'namafilm' ); ?>
					</a>
					<a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=series' ) ); ?>">
						<?php esc_html_e( 'افزودن سریال', 'namafilm' ); ?>
					</a>
				</p>
			</div>

			<div class="card">
				<h2><?php esc_html_e( 'بهداشت سایت', 'namafilm' ); ?></h2>
				<ul>
					<li>
						<?php if ( $permalinks ) : ?>
							<span style="color:#008a20">✔</span>
							<?php esc_html_e( 'پیوندهای یکتا فعال است.', 'namafilm' ); ?>
						<?php else : ?>
							<span style="color:#d63638">✖</span>
							<?php esc_html_e( 'پیوندهای یکتا غیرفعال است؛ برای آدرس‌های تمیز آن را فعال کنید.', 'namafilm' ); ?>
						<?php endif; ?>
					</li>
					<li>
						<?php if ( $is_https ) : ?>
							<span style="color:#008a20">✔</span>
							<?php esc_html_e( 'اتصال سایت روی HTTPS است.', 'namafilm' ); ?>
						<?php else : ?>
							<span style="color:#d63638">✖</span>
							<?php esc_html_e( 'سایت روی HTTPS نیست؛ فعال‌سازی SSL توصیه می‌شود.', 'namafilm' ); ?>
						<?php endif; ?>
					</li>
					<li>
						<?php
						printf(
							/* translators: %s: WordPress version */
							esc_html__( 'نسخهٔ وردپرس: %s (قالب نیازمند ۶.۴ یا بالاتر است)', 'namafilm' ),
							esc_html( get_bloginfo( 'version' ) )
						);
						?>
					</li>
				</ul>
			</div>
		</div>

		<div class="card">
			<h2><?php esc_html_e( 'شروع سریع', 'namafilm' ); ?></h2>
			<ol>
				<li><?php esc_html_e( 'از «نمایش» → «سفارشی‌سازی» → «تنظیمات نمافیلم» متن اسلایدر، اطلاعات فوتر و شبکه‌های اجتماعی را وارد کنید.', 'namafilm' ); ?></li>
				<li><?php esc_html_e( 'برای هر فیلم یا سریال، تصویر شاخص (پوستر) و تصویر پس‌زمینه را تنظیم کنید؛ یا آدرس تصویر خارجی را در جعبهٔ «پخش، دانلود و تصاویر» بگذارید.', 'namafilm' ); ?></li>
				<li><?php esc_html_e( 'ژانر، کشور، زبان، کیفیت و بازیگران را از جعبهٔ «اطلاعات اصلی» یا ویرایشگر بلوک اضافه کنید (تاکسونومی‌ها در ویرایشگر هم فعال هستند).', 'namafilm' ); ?></li>
				<li><?php esc_html_e( 'برای نمایش در اسلایدر صفحه اصلی، گزینهٔ «نمایش در اسلایدر ویژه صفحه اصلی» را فعال کنید.', 'namafilm' ); ?></li>
				<li><?php esc_html_e( 'منوها را از «نمایش» → «فهرست‌ها» به جایگاه‌های «منوی اصلی» و «منوی فوتر» اختصاص دهید.', 'namafilm' ); ?></li>
			</ol>
		</div>

		<div class="card">
			<h2><?php esc_html_e( 'اتصال اپلیکیشن موبایل', 'namafilm' ); ?></h2>
			<p><?php esc_html_e( 'آدرس پایهٔ API اختصاصی قالب:', 'namafilm' ); ?></p>
			<p><code dir="ltr"><?php echo esc_html( esc_url_raw( rest_url( 'namafilm/v1/' ) ) ); ?></code></p>
			<p class="description">
				<?php esc_html_e( 'برای افزودن به لیست علاقه‌مندی از حساب کاربری و Application Password استفاده کنید. مستندات کامل در پوشهٔ docs مخزن قرار دارد.', 'namafilm' ); ?>
			</p>
		</div>
	</div>
	<style>
		.nf-guide__cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;margin:16px 0}
		.nf-guide .card{max-width:none;margin:16px 0;padding:16px 20px}
		.nf-guide .card h2{margin-top:0}
		.nf-guide ol,.nf-guide ul{padding-inline-start:1.5em}
	</style>
	<?php
}

/**
 * Warn admins when permalinks are plain (breaks pretty CPT URLs and the app API base).
 */
function namafilm_permalink_notice() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'permalink_structure' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	printf(
		/* translators: %s: link to permalink settings */
		esc_html__( 'قالب نمافیلم برای آدرس‌های تمیز فیلم و سریال به پیوندهای یکتا نیاز دارد. %s', 'namafilm' ),
		'<a href="' . esc_url( admin_url( 'options-permalink.php' ) ) . '">' . esc_html__( 'فعال‌سازی پیوندهای یکتا', 'namafilm' ) . '</a>'
	);
	echo '</p></div>';
}
add_action( 'admin_notices', 'namafilm_permalink_notice' );
