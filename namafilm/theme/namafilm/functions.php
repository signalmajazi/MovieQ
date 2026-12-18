<?php
/**
 * NamaFilm theme bootstrap.
 *
 * @package NamaFilm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NAMAFILM_VERSION', '1.0.0' );
define( 'NAMAFILM_DIR', get_template_directory() );
define( 'NAMAFILM_URI', get_template_directory_uri() );

require_once NAMAFILM_DIR . '/inc/setup.php';
require_once NAMAFILM_DIR . '/inc/post-types.php';
require_once NAMAFILM_DIR . '/inc/security.php';
require_once NAMAFILM_DIR . '/inc/icons.php';
require_once NAMAFILM_DIR . '/inc/template-tags.php';
require_once NAMAFILM_DIR . '/inc/meta.php';
require_once NAMAFILM_DIR . '/inc/customizer.php';
require_once NAMAFILM_DIR . '/inc/ajax.php';
require_once NAMAFILM_DIR . '/inc/rest-api.php';
require_once NAMAFILM_DIR . '/inc/admin.php';
