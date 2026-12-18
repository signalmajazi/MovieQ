<?php
/**
 * Theme options via the native WordPress Customizer (no plugin dependency).
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get a theme mod with a default.
 *
 * @param string $key     Setting key.
 * @param string $default Default value.
 * @return string
 */
function namafilm_mod( $key, $default = '' ) {
	$value = get_theme_mod( $key, $default );
	return is_string( $value ) ? $value : $default;
}

/**
 * Register customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function namafilm_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'namafilm_panel',
		array(
			'title'    => __( 'تنظیمات قالب نمافیلم', 'namafilm' ),
			'priority' => 30,
		)
	);

	// Hero section.
	$wp_customize->add_section(
		'namafilm_hero',
		array(
			'title' => __( 'بخش هدر (Hero)', 'namafilm' ),
			'panel' => 'namafilm_panel',
		)
	);

	$wp_customize->add_setting(
		'namafilm_show_hero',
		array(
			'default'           => true,
			'sanitize_callback' => 'namafilm_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'namafilm_show_hero',
		array(
			'label'   => __( 'نمایش اسلایدر ویژه در صفحه اصلی', 'namafilm' ),
			'section' => 'namafilm_hero',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'namafilm_hero_title',
		array(
			'default'           => __( 'دنیای فیلم و سریال، در یک نگاه', 'namafilm' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'namafilm_hero_title',
		array(
			'label'   => __( 'عنوان هدر', 'namafilm' ),
			'section' => 'namafilm_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'namafilm_hero_subtitle',
		array(
			'default'           => __( 'تازه‌ترین فیلم‌ها و سریال‌ها را با کیفیت بالا تماشا کن.', 'namafilm' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'namafilm_hero_subtitle',
		array(
			'label'   => __( 'توضیح هدر', 'namafilm' ),
			'section' => 'namafilm_hero',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'namafilm_hero_image',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'namafilm_hero_image',
			array(
				'label'   => __( 'تصویر پس‌زمینه هدر (وقتی محتوای ویژه وجود ندارد)', 'namafilm' ),
				'section' => 'namafilm_hero',
			)
		)
	);

	// Footer section.
	$wp_customize->add_section(
		'namafilm_footer',
		array(
			'title' => __( 'فوتر', 'namafilm' ),
			'panel' => 'namafilm_panel',
		)
	);

	$wp_customize->add_setting(
		'namafilm_footer_about',
		array(
			'default'           => __( 'نمافیلم، خانه‌ای برای تماشای فیلم و سریال با کیفیت بالا و تجربه‌ای روان.', 'namafilm' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'namafilm_footer_about',
		array(
			'label'   => __( 'درباره ما در فوتر', 'namafilm' ),
			'section' => 'namafilm_footer',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'namafilm_footer_copyright',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'namafilm_footer_copyright',
		array(
			'label'       => __( 'متن کپی‌رایت', 'namafilm' ),
			'description' => __( 'اگر خالی باشد، نام سایت به‌صورت خودکار نمایش داده می‌شود.', 'namafilm' ),
			'section'     => 'namafilm_footer',
			'type'        => 'text',
		)
	);

	$socials = array(
		'telegram'  => __( 'لینک تلگرام', 'namafilm' ),
		'instagram' => __( 'لینک اینستاگرام', 'namafilm' ),
		'x'         => __( 'لینک ایکس (توییتر)', 'namafilm' ),
	);
	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting(
			'namafilm_social_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'namafilm_social_' . $key,
			array(
				'label'   => $label,
				'section' => 'namafilm_footer',
				'type'    => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'namafilm_customize_register' );

/**
 * Sanitize checkbox.
 *
 * @param mixed $checked Value.
 * @return bool
 */
function namafilm_sanitize_checkbox( $checked ) {
	return (bool) $checked;
}
