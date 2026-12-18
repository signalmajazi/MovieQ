<?php
/**
 * Single movie/series template part.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id       = get_the_ID();
$backdrop      = namafilm_get_backdrop( $post_id );
$poster        = namafilm_get_poster( $post_id, 'namafilm-poster' );
$rating        = namafilm_get_rating( $post_id );
$year          = namafilm_get_year( $post_id );
$runtime       = namafilm_meta( $post_id, 'runtime' );
$original      = namafilm_meta( $post_id, 'original_title' );
$status        = namafilm_meta( $post_id, 'status' );
$watch         = namafilm_safe_url( namafilm_meta( $post_id, 'watch_url' ) );
$trailer       = namafilm_safe_url( namafilm_meta( $post_id, 'trailer_url' ) );
$watch_embed   = $watch ? namafilm_get_embed_url( $watch ) : '';
$watch_media   = $watch ? namafilm_media_type( $watch ) : '';
$trailer_embed = $trailer ? namafilm_get_embed_url( $trailer ) : '';
$trailer_media = $trailer ? namafilm_media_type( $trailer ) : '';
$downloads     = namafilm_get_download_links( $post_id );
$episodes      = namafilm_get_episodes( $post_id );
$genres        = namafilm_term_list( $post_id, 'genre', ' ' );
$countries     = namafilm_term_list( $post_id, 'country' );
$languages     = namafilm_term_list( $post_id, 'language' );
$qualities     = namafilm_term_list( $post_id, 'quality' );
$cast          = namafilm_term_list( $post_id, 'actor' );
$directors     = namafilm_term_list( $post_id, 'director' );

$status_labels = array(
	'completed' => __( 'پایان‌یافته', 'namafilm' ),
	'ongoing'   => __( 'در حال پخش', 'namafilm' ),
	'upcoming'  => __( 'به‌زودی', 'namafilm' ),
);
?>
<article <?php post_class( 'nf-single' ); ?>>
	<header class="nf-single__hero"<?php echo $backdrop ? ' style="' . esc_attr( "--nf-bg:url('" . esc_url_raw( $backdrop ) . "')" ) . '"' : ''; ?>>
		<span class="nf-single__hero-shade" aria-hidden="true"></span>
		<div class="nf-container">
			<?php namafilm_breadcrumb(); ?>
			<div class="nf-single__hero-inner">
				<div class="nf-single__poster">
					<?php if ( $poster ) : ?>
						<img src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" width="280" height="420" decoding="async">
					<?php else : ?>
						<span class="nf-card__placeholder"><?php namafilm_icon( 'film' ); ?></span>
					<?php endif; ?>
				</div>

				<div class="nf-single__info">
					<p class="nf-kicker">
						<span class="nf-kicker__type"><?php echo esc_html( namafilm_type_label( $post_id ) ); ?></span>
						<?php if ( $year ) : ?>
							<span aria-hidden="true">•</span><span><?php echo esc_html( $year ); ?></span>
						<?php endif; ?>
						<?php if ( $status && isset( $status_labels[ $status ] ) ) : ?>
							<span aria-hidden="true">•</span><span><?php echo esc_html( $status_labels[ $status ] ); ?></span>
						<?php endif; ?>
					</p>

					<h1 class="nf-single__title"><?php the_title(); ?></h1>

					<?php if ( $original ) : ?>
						<p class="nf-single__original" dir="ltr"><?php echo esc_html( $original ); ?></p>
					<?php endif; ?>

					<div class="nf-single__chips">
						<?php echo namafilm_rating_badge( $post_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside helper. ?>
						<?php if ( $year ) : ?>
							<span class="nf-chip"><?php namafilm_icon( 'calendar' ); ?><?php echo esc_html( $year ); ?></span>
						<?php endif; ?>
						<?php if ( $runtime ) : ?>
							<span class="nf-chip"><?php namafilm_icon( 'clock' ); ?><?php echo esc_html( $runtime ); ?></span>
						<?php endif; ?>
						<?php if ( $qualities ) : ?>
							<span class="nf-chip"><?php echo wp_kses_post( $qualities ); ?></span>
						<?php endif; ?>
					</div>

					<?php if ( $genres ) : ?>
						<div class="nf-single__genres"><?php echo wp_kses_post( $genres ); ?></div>
					<?php endif; ?>

					<?php if ( has_excerpt() || get_the_content() ) : ?>
						<p class="nf-single__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( has_excerpt() ? get_the_excerpt() : strip_shortcodes( get_the_content() ) ), 38, '…' ) ); ?></p>
					<?php endif; ?>

					<div class="nf-single__actions">
						<?php if ( $watch ) : ?>
							<a class="nf-btn nf-btn--primary" href="#nf-player">
								<?php namafilm_icon( 'play' ); ?>
								<?php esc_html_e( 'تماشا', 'namafilm' ); ?>
							</a>
						<?php endif; ?>
						<?php if ( $trailer ) : ?>
							<a class="nf-btn nf-btn--ghost" href="#nf-trailer">
								<?php namafilm_icon( 'film' ); ?>
								<?php esc_html_e( 'تریلر', 'namafilm' ); ?>
							</a>
						<?php endif; ?>
						<button
							type="button"
							class="nf-btn nf-btn--ghost"
							data-nf-fav="<?php echo esc_attr( $post_id ); ?>"
							data-title="<?php echo esc_attr( get_the_title() ); ?>"
							data-poster="<?php echo esc_url( $poster ); ?>"
							data-url="<?php echo esc_url( get_permalink() ); ?>"
							aria-pressed="false"
						>
							<span class="nf-fav-on"><?php namafilm_icon( 'heart-fill' ); ?></span>
							<span class="nf-fav-off"><?php namafilm_icon( 'heart' ); ?></span>
							<span data-nf-fav-label><?php esc_html_e( 'افزودن به لیست من', 'namafilm' ); ?></span>
						</button>
					</div>
				</div>
			</div>
		</div>
	</header>

	<div class="nf-container nf-single__layout">
		<div class="nf-single__main">
			<div id="nf-player" class="nf-player">
				<?php if ( $watch ) : ?>
					<?php if ( $watch_embed ) : ?>
						<div class="nf-player__frame">
							<iframe
								src="<?php echo esc_url( $watch_embed ); ?>"
								title="<?php echo esc_attr( sprintf( /* translators: %s: title */ __( 'پخش %s', 'namafilm' ), get_the_title() ) ); ?>"
								loading="lazy"
								allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
								allowfullscreen
								referrerpolicy="strict-origin-when-cross-origin"
							></iframe>
						</div>
					<?php elseif ( $watch_media ) : ?>
						<div class="nf-player__frame">
							<video
								id="nf-video"
								class="nf-player__video"
								controls
								preload="metadata"
								playsinline
								<?php if ( $poster ) : ?>poster="<?php echo esc_url( $poster ); ?>"<?php endif; ?>
								<?php if ( 'hls' === $watch_media ) : ?>data-nf-hls="<?php echo esc_url( $watch ); ?>"<?php endif; ?>
							>
								<source src="<?php echo esc_url( $watch ); ?>" type="<?php echo 'hls' === $watch_media ? 'application/vnd.apple.mpegurl' : esc_attr( 'video/' . pathinfo( (string) wp_parse_url( $watch, PHP_URL_PATH ), PATHINFO_EXTENSION ) ); ?>">
								<?php esc_html_e( 'مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.', 'namafilm' ); ?>
							</video>
						</div>
						<?php if ( 'hls' === $watch_media ) : ?>
							<p class="nf-player__note"><?php esc_html_e( 'این ویدیو با فرمت HLS پخش می‌شود. برای پخش روان، از پخش‌کننده داخلی قالب استفاده کنید.', 'namafilm' ); ?></p>
						<?php endif; ?>
					<?php else : ?>
						<div class="nf-notice">
							<?php esc_html_e( 'لینک پخش این محتوا روی منبع خارجی قرار دارد.', 'namafilm' ); ?>
							<a href="<?php echo esc_url( $watch ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'تماشا در منبع', 'namafilm' ); ?></a>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<div class="nf-notice nf-notice--muted">
						<?php namafilm_icon( 'info' ); ?>
						<?php esc_html_e( 'هنوز لینک پخش برای این محتوا ثبت نشده است.', 'namafilm' ); ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $trailer ) : ?>
				<details id="nf-trailer" class="nf-trailer">
					<summary>
						<?php namafilm_icon( 'play' ); ?>
						<?php esc_html_e( 'تماشای تریلر', 'namafilm' ); ?>
					</summary>
					<div class="nf-trailer__body">
						<?php if ( $trailer_embed ) : ?>
							<div class="nf-player__frame">
								<iframe
									src="<?php echo esc_url( $trailer_embed ); ?>"
									title="<?php echo esc_attr( sprintf( /* translators: %s: title */ __( 'تریلر %s', 'namafilm' ), get_the_title() ) ); ?>"
									loading="lazy"
									allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
									allowfullscreen
									referrerpolicy="strict-origin-when-cross-origin"
								></iframe>
							</div>
						<?php elseif ( $trailer_media ) : ?>
							<div class="nf-player__frame">
								<video class="nf-player__video" controls preload="metadata" playsinline<?php if ( $poster ) : ?> poster="<?php echo esc_url( $poster ); ?>"<?php endif; ?>>
									<source src="<?php echo esc_url( $trailer ); ?>" type="<?php echo esc_attr( 'video/' . pathinfo( (string) wp_parse_url( $trailer, PHP_URL_PATH ), PATHINFO_EXTENSION ) ); ?>">
								</video>
							</div>
						<?php else : ?>
							<p><a href="<?php echo esc_url( $trailer ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'تماشای تریلر', 'namafilm' ); ?></a></p>
						<?php endif; ?>
					</div>
				</details>
			<?php endif; ?>

			<?php if ( ! empty( $episodes ) ) : ?>
				<section class="nf-episodes" aria-labelledby="nf-episodes-title">
					<h2 id="nf-episodes-title" class="nf-block-title"><?php namafilm_icon( 'list' ); ?><?php esc_html_e( 'فهرست قسمت‌ها', 'namafilm' ); ?></h2>
					<ul class="nf-episodes__list">
						<?php foreach ( $episodes as $episode ) : ?>
							<li class="nf-episode">
								<span class="nf-episode__num">
									<?php
									echo esc_html(
										sprintf(
											/* translators: 1: season, 2: episode */
											__( 'فصل %1$s • قسمت %2$s', 'namafilm' ),
											$episode['season'],
											$episode['episode']
										)
									);
									?>
								</span>
								<span class="nf-episode__title"><?php echo esc_html( $episode['title'] ); ?></span>
								<button type="button" class="nf-btn nf-btn--ghost nf-btn--sm" data-nf-play-url="<?php echo esc_url( $episode['url'] ); ?>">
									<?php namafilm_icon( 'play' ); ?>
									<?php esc_html_e( 'پخش', 'namafilm' ); ?>
								</button>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>

			<?php if ( get_the_content() ) : ?>
				<section class="nf-content nf-prose">
					<?php the_content(); ?>
					<?php
					wp_link_pages(
						array(
							'before' => '<div class="nf-page-links">',
							'after'  => '</div>',
						)
					);
					?>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $downloads ) ) : ?>
				<section class="nf-downloads" aria-labelledby="nf-downloads-title">
					<h2 id="nf-downloads-title" class="nf-block-title"><?php namafilm_icon( 'download' ); ?><?php esc_html_e( 'لینک‌های دانلود', 'namafilm' ); ?><?php // phpcs:ignore ?></h2>
					<ul class="nf-downloads__list">
						<?php foreach ( $downloads as $download ) : ?>
							<li class="nf-download">
								<span class="nf-download__meta">
									<strong><?php echo esc_html( $download['label'] ); ?></strong>
									<?php if ( $download['size'] ) : ?>
										<em><?php echo esc_html( $download['size'] ); ?></em>
									<?php endif; ?>
								</span>
								<a class="nf-btn nf-btn--ghost nf-btn--sm" href="<?php echo esc_url( $download['url'] ); ?>" target="_blank" rel="nofollow noopener noreferrer">
									<?php namafilm_icon( 'download' ); ?>
									<?php esc_html_e( 'دانلود', 'namafilm' ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>

		<aside class="nf-single__side">
			<div class="nf-facts-card">
				<h2 class="nf-block-title"><?php esc_html_e( 'اطلاعات', 'namafilm' ); ?><?php // phpcs:ignore ?></h2>
				<dl class="nf-facts">
					<?php if ( $original ) : ?>
						<div><dt><?php esc_html_e( 'عنوان اصلی', 'namafilm' ); ?></dt><dd dir="ltr"><?php echo esc_html( $original ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $directors ) : ?>
						<div><dt><?php esc_html_e( 'کارگردان', 'namafilm' ); ?></dt><dd><?php echo wp_kses_post( $directors ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $cast ) : ?>
						<div><dt><?php esc_html_e( 'بازیگران', 'namafilm' ); ?></dt><dd><?php echo wp_kses_post( $cast ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $countries ) : ?>
						<div><dt><?php esc_html_e( 'کشور', 'namafilm' ); ?></dt><dd><?php echo wp_kses_post( $countries ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $languages ) : ?>
						<div><dt><?php esc_html_e( 'زبان', 'namafilm' ); ?></dt><dd><?php echo wp_kses_post( $languages ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $status && isset( $status_labels[ $status ] ) ) : ?>
						<div><dt><?php esc_html_e( 'وضعیت', 'namafilm' ); ?></dt><dd><?php echo esc_html( $status_labels[ $status ] ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $rating > 0 ) : ?>
						<div><dt><?php esc_html_e( 'امتیاز IMDb', 'namafilm' ); ?></dt><dd><?php echo esc_html( number_format_i18n( $rating, 1 ) . ' / 10' ); ?></dd></div>
					<?php endif; ?>
				</dl>
			</div>
		</aside>
	</div>

	<?php
	$related = namafilm_related_query( $post_id, 6 );
	if ( $related->have_posts() ) :
		?>
		<section class="nf-section nf-section--related">
			<div class="nf-container">
				<div class="nf-section__head">
					<h2 class="nf-section__title"><?php esc_html_e( 'محتوای مشابه', 'namafilm' ); ?></h2>
				</div>
				<div class="nf-grid">
					<?php
					while ( $related->have_posts() ) :
						$related->the_post();
						namafilm_render_card( get_the_ID() );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</article>
