<?php
/**
 * Front page.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// A static front page (Settings > Reading) keeps its own block content.
if ( 'page' === get_option( 'show_on_front' ) && is_page() ) {
	while ( have_posts() ) {
		the_post();
		?>
		<article <?php post_class( 'nf-article' ); ?>>
			<header class="nf-container nf-article__head">
				<?php namafilm_breadcrumb(); ?>
				<h1 class="nf-article__title"><?php the_title(); ?></h1>
			</header>
			<div class="nf-container">
				<div class="nf-prose nf-article__content">
					<?php the_content(); ?>
				</div>
			</div>
		</article>
		<?php
	}
	get_footer();
	return;
}

$show_hero  = (bool) get_theme_mod( 'namafilm_show_hero', true );
$hero_title = namafilm_mod( 'namafilm_hero_title', __( 'دنیای فیلم و سریال، در یک نگاه', 'namafilm' ) );
$hero_sub   = namafilm_mod( 'namafilm_hero_subtitle', __( 'تازه‌ترین فیلم‌ها و سریال‌ها را با کیفیت بالا تماشا کن.', 'namafilm' ) );
$hero_image = namafilm_safe_url( namafilm_mod( 'namafilm_hero_image' ) );

$movie_count  = (int) wp_count_posts( 'movie' )->publish;
$series_count = (int) wp_count_posts( 'series' )->publish;
$post_count   = (int) wp_count_posts( 'post' )->publish;
$has_content  = ( $movie_count + $series_count + $post_count ) > 0;

$featured_query = new WP_Query(
	array(
		'post_type'           => array( 'movie', 'series' ),
		'post_status'         => 'publish',
		'posts_per_page'      => 6,
		'meta_key'            => '_nf_featured', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'meta_value'          => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
$slides = $featured_query->posts;
if ( empty( $slides ) ) {
	$slides = get_posts(
		array(
			'post_type'      => array( 'movie', 'series' ),
			'post_status'    => 'publish',
			'posts_per_page' => 5,
			'no_found_rows'  => true,
		)
	);
}
?>

<?php if ( $show_hero ) : ?>
	<?php if ( ! empty( $slides ) ) : ?>
		<section class="nf-hero" data-nf-slider aria-label="<?php esc_attr_e( 'محتوای ویژه', 'namafilm' ); ?>">
			<div class="nf-hero__slides">
				<?php
				foreach ( $slides as $index => $slide_post ) :
					$slide_id  = (int) $slide_post->ID;
					$backdrop  = namafilm_get_backdrop( $slide_id );
					$rating    = namafilm_get_rating( $slide_id );
					$year      = namafilm_get_year( $slide_id );
					$excerpt   = $slide_post->post_excerpt ? $slide_post->post_excerpt : $slide_post->post_content;
					$genres    = namafilm_term_list( $slide_id, 'genre', ' • ' );
					$is_first  = ( 0 === $index );
					?>
					<article class="nf-hero__slide<?php echo $is_first ? ' is-active' : ''; ?>" data-nf-slide aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>"<?php echo $is_first ? '' : ' inert'; ?>>
						<?php if ( $backdrop ) : ?>
							<img class="nf-hero__bg" src="<?php echo esc_url( $backdrop ); ?>" alt="" loading="<?php echo $is_first ? 'eager' : 'lazy'; ?>" decoding="async">
						<?php endif; ?>
						<span class="nf-hero__shade" aria-hidden="true"></span>
						<div class="nf-container nf-hero__content">
							<p class="nf-kicker">
								<span class="nf-kicker__type"><?php echo esc_html( namafilm_type_label( $slide_id ) ); ?></span>
								<?php if ( $year ) : ?>
									<span aria-hidden="true">•</span><span><?php echo esc_html( $year ); ?></span>
								<?php endif; ?>
							</p>
							<h2 class="nf-hero__title">
								<a href="<?php echo esc_url( get_permalink( $slide_id ) ); ?>"><?php echo esc_html( get_the_title( $slide_id ) ); ?></a>
							</h2>
							<div class="nf-hero__meta">
								<?php echo namafilm_rating_badge( $slide_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside helper. ?>
								<?php if ( $genres ) : ?>
									<span class="nf-hero__genres"><?php echo wp_kses_post( $genres ); ?></span>
								<?php endif; ?>
							</div>
							<?php if ( $excerpt ) : ?>
								<p class="nf-hero__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( strip_shortcodes( $excerpt ) ), 22, '…' ) ); ?></p>
							<?php endif; ?>
							<div class="nf-hero__actions">
								<a class="nf-btn nf-btn--primary" href="<?php echo esc_url( get_permalink( $slide_id ) ); ?>">
									<?php namafilm_icon( 'play' ); ?>
									<?php esc_html_e( 'مشاهده و پخش', 'namafilm' ); ?>
								</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ( count( $slides ) > 1 ) : ?>
				<button type="button" class="nf-hero__nav nf-hero__nav--prev" data-nf-slider-prev aria-label="<?php esc_attr_e( 'اسلاید قبلی', 'namafilm' ); ?>">
					<?php namafilm_icon( 'chevron-right' ); ?>
				</button>
				<button type="button" class="nf-hero__nav nf-hero__nav--next" data-nf-slider-next aria-label="<?php esc_attr_e( 'اسلاید بعدی', 'namafilm' ); ?>">
					<?php namafilm_icon( 'chevron-left' ); ?>
				</button>
				<div class="nf-hero__dots" data-nf-slider-dots role="tablist" aria-label="<?php esc_attr_e( 'انتخاب اسلاید', 'namafilm' ); ?>"></div>
			<?php endif; ?>
		</section>
	<?php else : ?>
		<section class="nf-hero nf-hero--static">
			<?php if ( $hero_image ) : ?>
				<img class="nf-hero__bg" src="<?php echo esc_url( $hero_image ); ?>" alt="" loading="eager" decoding="async">
			<?php endif; ?>
			<span class="nf-hero__shade" aria-hidden="true"></span>
			<div class="nf-container nf-hero__content">
				<p class="nf-kicker"><?php esc_html_e( 'نمافیلم', 'namafilm' ); ?></p>
				<h1 class="nf-hero__title"><?php echo esc_html( $hero_title ); ?></h1>
				<p class="nf-hero__excerpt"><?php echo esc_html( $hero_sub ); ?></p>
				<div class="nf-hero__actions">
					<a class="nf-btn nf-btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'movie' ) ?: home_url( '/movies/' ) ); ?>">
						<?php namafilm_icon( 'film' ); ?>
						<?php esc_html_e( 'مرور فیلم‌ها', 'namafilm' ); ?>
					</a>
					<a class="nf-btn nf-btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'series' ) ?: home_url( '/series/' ) ); ?>">
						<?php namafilm_icon( 'tv' ); ?>
						<?php esc_html_e( 'مرور سریال‌ها', 'namafilm' ); ?>
					</a>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>

<?php if ( ! $has_content && current_user_can( 'manage_options' ) ) : ?>
	<section class="nf-section">
		<div class="nf-container">
			<div class="nf-onboarding">
				<h2><?php esc_html_e( 'به نمافیلم خوش آمدید', 'namafilm' ); ?></h2>
				<p><?php esc_html_e( 'قالب آماده است. برای شروع محتوا را اضافه کنید:', 'namafilm' ); ?></p>
				<ol>
					<li><?php esc_html_e( 'از پیشخوان، «فیلم‌ها» → «افزودن فیلم» یا «سریال‌ها» → «افزودن سریال» را باز کنید.', 'namafilm' ); ?></li>
					<li><?php esc_html_e( 'عنوان، توضیح، تصویر شاخص و اطلاعات فیلم (سال، امتیاز، ژانر) را وارد کنید.', 'namafilm' ); ?></li>
					<li><?php esc_html_e( 'در جعبه «پخش، دانلود و تصاویر» لینک پخش (M3U8/MP4 یا یوتیوب/آپارات) و لینک‌های دانلود را بگذارید.', 'namafilm' ); ?></li>
					<li><?php esc_html_e( 'برای نمایش در اسلایدر صفحه اصلی، تیک «نمایش در اسلایدر ویژه» را بزنید.', 'namafilm' ); ?></li>
				</ol>
				<a class="nf-btn nf-btn--primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=movie' ) ); ?>"><?php esc_html_e( 'افزودن اولین فیلم', 'namafilm' ); ?></a>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
$sections = array(
	array(
		'title' => __( 'تازه‌ترین فیلم‌ها', 'namafilm' ),
		'link'  => get_post_type_archive_link( 'movie' ),
		'query' => new WP_Query(
			array(
				'post_type'           => 'movie',
				'post_status'         => 'publish',
				'posts_per_page'      => 8,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		),
	),
	array(
		'title' => __( 'سریال‌های تازه', 'namafilm' ),
		'link'  => get_post_type_archive_link( 'series' ),
		'query' => new WP_Query(
			array(
				'post_type'           => 'series',
				'post_status'         => 'publish',
				'posts_per_page'      => 8,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		),
	),
	array(
		'title' => __( 'برترین‌ها بر اساس امتیاز', 'namafilm' ),
		'link'  => '',
		'query' => new WP_Query(
			array(
				'post_type'           => array( 'movie', 'series' ),
				'post_status'         => 'publish',
				'posts_per_page'      => 8,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'meta_key'            => '_nf_imdb_rating', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'orderby'             => 'meta_value_num',
				'order'               => 'DESC',
			)
		),
	),
);

foreach ( $sections as $section ) :
	if ( ! $section['query']->have_posts() ) {
		continue;
	}
	?>
	<section class="nf-section">
		<div class="nf-container">
			<div class="nf-section__head">
				<h2 class="nf-section__title"><?php echo esc_html( $section['title'] ); ?></h2>
				<?php if ( $section['link'] ) : ?>
					<a class="nf-more" href="<?php echo esc_url( $section['link'] ); ?>">
						<?php esc_html_e( 'مشاهده همه', 'namafilm' ); ?>
						<?php namafilm_icon( 'chevron-left' ); ?>
					</a>
				<?php endif; ?>
			</div>
			<div class="nf-grid">
				<?php
				while ( $section['query']->have_posts() ) :
					$section['query']->the_post();
					namafilm_render_card( get_the_ID() );
				endwhile;
				?>
			</div>
		</div>
	</section>
	<?php
	wp_reset_postdata();
endforeach;

$genres = get_terms(
	array(
		'taxonomy'   => 'genre',
		'hide_empty' => true,
		'number'     => 12,
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
);
if ( ! is_wp_error( $genres ) && ! empty( $genres ) ) :
	?>
	<section class="nf-section nf-section--genres">
		<div class="nf-container">
			<div class="nf-section__head">
				<h2 class="nf-section__title"><?php esc_html_e( 'ژانرها', 'namafilm' ); ?></h2>
			</div>
			<div class="nf-genres">
				<?php foreach ( $genres as $genre ) : ?>
					<a class="nf-genre-chip" href="<?php echo esc_url( get_term_link( $genre ) ); ?>">
						<?php namafilm_icon( 'film' ); ?>
						<span><?php echo esc_html( $genre->name ); ?></span>
						<em><?php echo esc_html( number_format_i18n( $genre->count ) ); ?></em>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
$latest_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $latest_posts->have_posts() ) :
	?>
	<section class="nf-section">
		<div class="nf-container">
			<div class="nf-section__head">
				<h2 class="nf-section__title"><?php esc_html_e( 'تازه‌ترین مطالب', 'namafilm' ); ?></h2>
			</div>
			<div class="nf-grid nf-grid--articles">
				<?php
				while ( $latest_posts->have_posts() ) :
					$latest_posts->the_post();
					namafilm_render_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
