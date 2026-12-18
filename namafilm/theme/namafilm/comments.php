<?php
/**
 * Comments template.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="nf-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="nf-comments__title">
			<?php
			printf(
				/* translators: %s: comment count */
				esc_html( _n( '%s دیدگاه', '%s دیدگاه', get_comments_number(), 'namafilm' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="comment-list nf-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => namafilm_icon( 'chevron-right', false ) . '<span class="screen-reader-text">' . esc_html__( 'قبلی', 'namafilm' ) . '</span>',
				'next_text' => namafilm_icon( 'chevron-left', false ) . '<span class="screen-reader-text">' . esc_html__( 'بعدی', 'namafilm' ) . '</span>',
			)
		);
		?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'         => __( 'دیدگاه شما', 'namafilm' ),
			'title_reply_to'      => __( 'پاسخ به %s', 'namafilm' ),
			'cancel_reply_link'   => __( 'لغو پاسخ', 'namafilm' ),
			'label_submit'        => __( 'ارسال دیدگاه', 'namafilm' ),
			'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'ایمیل شما منتشر نمی‌شود.', 'namafilm' ) . '</p>',
			'class_submit'        => 'nf-btn nf-btn--primary',
		)
	);
	?>
</div>
