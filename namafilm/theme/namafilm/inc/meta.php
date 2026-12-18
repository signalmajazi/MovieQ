<?php
/**
 * Native meta boxes for movie/series details (no ACF dependency).
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta boxes.
 */
function namafilm_add_meta_boxes() {
	foreach ( array( 'movie', 'series' ) as $post_type ) {
		add_meta_box(
			'namafilm_details',
			__( 'اطلاعات اصلی', 'namafilm' ),
			'namafilm_render_details_box',
			$post_type,
			'normal',
			'high'
		);

		add_meta_box(
			'namafilm_media',
			__( 'پخش، دانلود و تصاویر', 'namafilm' ),
			'namafilm_render_media_box',
			$post_type,
			'normal',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'namafilm_add_meta_boxes' );

/**
 * Render the details meta box.
 *
 * @param WP_Post $post Current post.
 */
function namafilm_render_details_box( $post ) {
	wp_nonce_field( 'namafilm_save_meta', 'namafilm_meta_nonce' );

	$original_title = namafilm_meta( $post->ID, 'original_title' );
	$year           = namafilm_meta( $post->ID, 'year' );
	$runtime        = namafilm_meta( $post->ID, 'runtime' );
	$rating         = namafilm_meta( $post->ID, 'imdb_rating' );
	$status         = namafilm_meta( $post->ID, 'status' );
	$featured       = namafilm_is_featured( $post->ID );
	?>
	<div class="nf-admin-grid">
		<p class="nf-field">
			<label for="nf_original_title"><strong><?php esc_html_e( 'عنوان اصلی (لاتین)', 'namafilm' ); ?></strong></label>
			<input type="text" class="widefat" id="nf_original_title" name="nf_original_title" value="<?php echo esc_attr( $original_title ); ?>" dir="ltr">
		</p>

		<p class="nf-field">
			<label for="nf_year"><strong><?php esc_html_e( 'سال انتشار', 'namafilm' ); ?></strong></label>
			<input type="number" class="small-text" id="nf_year" name="nf_year" min="1888" max="2100" step="1" value="<?php echo esc_attr( $year ); ?>">
		</p>

		<p class="nf-field">
			<label for="nf_runtime"><strong><?php esc_html_e( 'مدت زمان', 'namafilm' ); ?></strong></label>
			<input type="text" class="regular-text" id="nf_runtime" name="nf_runtime" value="<?php echo esc_attr( $runtime ); ?>" placeholder="<?php esc_attr_e( 'مثلاً ۱۴۲ دقیقه', 'namafilm' ); ?>">
		</p>

		<p class="nf-field">
			<label for="nf_imdb_rating"><strong><?php esc_html_e( 'امتیاز IMDb (۰ تا ۱۰)', 'namafilm' ); ?></strong></label>
			<input type="number" class="small-text" id="nf_imdb_rating" name="nf_imdb_rating" min="0" max="10" step="0.1" value="<?php echo esc_attr( $rating ); ?>" dir="ltr">
		</p>

		<p class="nf-field">
			<label for="nf_status"><strong><?php esc_html_e( 'وضعیت پخش', 'namafilm' ); ?></strong></label>
			<select id="nf_status" name="nf_status">
				<option value="" <?php selected( $status, '' ); ?>><?php esc_html_e( 'انتخاب کنید', 'namafilm' ); ?></option>
				<option value="completed" <?php selected( $status, 'completed' ); ?>><?php esc_html_e( 'پایان‌یافته', 'namafilm' ); ?></option>
				<option value="ongoing" <?php selected( $status, 'ongoing' ); ?>><?php esc_html_e( 'در حال پخش', 'namafilm' ); ?></option>
				<option value="upcoming" <?php selected( $status, 'upcoming' ); ?>><?php esc_html_e( 'به‌زودی', 'namafilm' ); ?></option>
			</select>
		</p>

		<p class="nf-field nf-field--check">
			<label>
				<input type="checkbox" id="nf_featured" name="nf_featured" value="1" <?php checked( $featured ); ?>>
				<?php esc_html_e( 'نمایش در اسلایدر ویژه صفحه اصلی', 'namafilm' ); ?>
			</label>
		</p>
	</div>
	<?php
}

/**
 * Render the media/player meta box.
 *
 * @param WP_Post $post Current post.
 */
function namafilm_render_media_box( $post ) {
	$trailer    = namafilm_meta( $post->ID, 'trailer_url' );
	$watch      = namafilm_meta( $post->ID, 'watch_url' );
	$poster     = namafilm_meta( $post->ID, 'poster_url' );
	$backdrop   = namafilm_meta( $post->ID, 'backdrop_url' );
	$downloads  = namafilm_meta( $post->ID, 'download_links' );
	$episodes   = namafilm_meta( $post->ID, 'episodes' );
	?>
	<p class="nf-field">
		<label for="nf_watch_url"><strong><?php esc_html_e( 'لینک پخش اصلی', 'namafilm' ); ?></strong></label>
		<input type="url" class="widefat" id="nf_watch_url" name="nf_watch_url" value="<?php echo esc_attr( $watch ); ?>" dir="ltr" placeholder="https://example.com/video.m3u8">
		<span class="description"><?php esc_html_e( 'لینک مستقیم MP4/WebM/M3U8 یا لینک صفحهٔ ویدیو در یوتیوب، ویمئو و آپارات.', 'namafilm' ); ?></span>
	</p>

	<p class="nf-field">
		<label for="nf_trailer_url"><strong><?php esc_html_e( 'لینک تریلر', 'namafilm' ); ?></strong></label>
		<input type="url" class="widefat" id="nf_trailer_url" name="nf_trailer_url" value="<?php echo esc_attr( $trailer ); ?>" dir="ltr" placeholder="https://www.youtube.com/watch?v=...">
	</p>

	<p class="nf-field">
		<label for="nf_poster_url"><strong><?php esc_html_e( 'آدرس پوستر خارجی (اختیاری)', 'namafilm' ); ?></strong></label>
		<input type="url" class="widefat" id="nf_poster_url" name="nf_poster_url" value="<?php echo esc_attr( $poster ); ?>" dir="ltr">
		<span class="description"><?php esc_html_e( 'اگر تصویر شاخص انتخاب شده باشد، همان اولویت دارد.', 'namafilm' ); ?></span>
	</p>

	<p class="nf-field">
		<label for="nf_backdrop_url"><strong><?php esc_html_e( 'آدرس تصویر پس‌زمینه (اختیاری)', 'namafilm' ); ?></strong></label>
		<input type="url" class="widefat" id="nf_backdrop_url" name="nf_backdrop_url" value="<?php echo esc_attr( $backdrop ); ?>" dir="ltr">
	</p>

	<p class="nf-field">
		<label for="nf_download_links"><strong><?php esc_html_e( 'لینک‌های دانلود', 'namafilm' ); ?></strong></label>
		<textarea class="widefat" id="nf_download_links" name="nf_download_links" rows="5" dir="ltr" placeholder="1080p | 2.1GB | https://example.com/movie-1080p.mp4"><?php echo esc_textarea( $downloads ); ?></textarea>
		<span class="description"><?php esc_html_e( 'هر خط یک لینک: کیفیت | حجم | لینک (حجم اختیاری است).', 'namafilm' ); ?></span>
	</p>

	<p class="nf-field">
		<label for="nf_episodes"><strong><?php esc_html_e( 'فهرست قسمت‌ها (برای سریال)', 'namafilm' ); ?></strong></label>
		<textarea class="widefat" id="nf_episodes" name="nf_episodes" rows="6" placeholder="فصل ۱ | قسمت ۱ | عنوان قسمت | https://example.com/ep1.m3u8"><?php echo esc_textarea( $episodes ); ?></textarea>
		<span class="description"><?php esc_html_e( 'هر خط یک قسمت: فصل | قسمت | عنوان | لینک پخش.', 'namafilm' ); ?></span>
	</p>
	<?php
}

/**
 * Save meta box values securely.
 *
 * @param int $post_id Post ID.
 */
function namafilm_save_meta( $post_id ) {
	if ( ! isset( $_POST['namafilm_meta_nonce'] ) || ! is_scalar( $_POST['namafilm_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( (string) $_POST['namafilm_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'namafilm_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );
	if ( ! in_array( $post_type, array( 'movie', 'series' ), true ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Text fields.
	$text_fields = array(
		'original_title' => 'sanitize_text_field',
		'runtime'        => 'sanitize_text_field',
	);
	foreach ( $text_fields as $key => $sanitize ) {
		$raw   = ( isset( $_POST[ 'nf_' . $key ] ) && is_scalar( $_POST[ 'nf_' . $key ] ) ) ? wp_unslash( (string) $_POST[ 'nf_' . $key ] ) : '';
		$value = sanitize_text_field( $raw );
		update_post_meta( $post_id, '_nf_' . $key, $value );
	}

	// Year.
	$year = ( isset( $_POST['nf_year'] ) && is_scalar( $_POST['nf_year'] ) ) ? absint( wp_unslash( (string) $_POST['nf_year'] ) ) : 0;
	if ( $year > 0 && $year <= 2100 && $year >= 1888 ) {
		update_post_meta( $post_id, '_nf_year', $year );
	} else {
		delete_post_meta( $post_id, '_nf_year' );
	}

	// Rating.
	$rating = ( isset( $_POST['nf_imdb_rating'] ) && is_scalar( $_POST['nf_imdb_rating'] ) ) ? (float) wp_unslash( (string) $_POST['nf_imdb_rating'] ) : 0.0;
	if ( $rating > 0 ) {
		$rating = min( 10.0, max( 0.0, $rating ) );
		update_post_meta( $post_id, '_nf_imdb_rating', round( $rating, 1 ) );
	} else {
		delete_post_meta( $post_id, '_nf_imdb_rating' );
	}

	// Status allow-list.
	$status  = ( isset( $_POST['nf_status'] ) && is_scalar( $_POST['nf_status'] ) ) ? sanitize_key( wp_unslash( (string) $_POST['nf_status'] ) ) : '';
	$allowed = array( '', 'completed', 'ongoing', 'upcoming' );
	if ( in_array( $status, $allowed, true ) ) {
		update_post_meta( $post_id, '_nf_status', $status );
	}

	// Featured checkbox.
	if ( isset( $_POST['nf_featured'] ) ) {
		update_post_meta( $post_id, '_nf_featured', '1' );
	} else {
		delete_post_meta( $post_id, '_nf_featured' );
	}

	// URL fields.
	$url_fields = array( 'watch_url', 'trailer_url', 'poster_url', 'backdrop_url' );
	foreach ( $url_fields as $key ) {
		$raw   = ( isset( $_POST[ 'nf_' . $key ] ) && is_scalar( $_POST[ 'nf_' . $key ] ) ) ? wp_unslash( (string) $_POST[ 'nf_' . $key ] ) : '';
		$value = namafilm_safe_url( $raw );
		if ( '' !== $value ) {
			update_post_meta( $post_id, '_nf_' . $key, $value );
		} else {
			delete_post_meta( $post_id, '_nf_' . $key );
		}
	}

	// Multi-line fields.
	$textarea_fields = array( 'download_links', 'episodes' );
	foreach ( $textarea_fields as $key ) {
		$raw   = ( isset( $_POST[ 'nf_' . $key ] ) && is_scalar( $_POST[ 'nf_' . $key ] ) ) ? wp_unslash( (string) $_POST[ 'nf_' . $key ] ) : '';
		$value = sanitize_textarea_field( $raw );
		update_post_meta( $post_id, '_nf_' . $key, $value );
	}
}
add_action( 'save_post', 'namafilm_save_meta' );

/**
 * Small admin styles for the meta boxes.
 */
function namafilm_admin_meta_styles() {
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, array( 'movie', 'series' ), true ) ) {
		return;
	}
	echo '<style>.nf-admin-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:4px 20px}.nf-field{margin:10px 0}.nf-field label{display:block;margin-bottom:5px}.nf-field .description{display:block;margin-top:4px;color:#646970}</style>';
}
add_action( 'admin_head', 'namafilm_admin_meta_styles' );
