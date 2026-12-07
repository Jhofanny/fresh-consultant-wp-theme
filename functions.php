<?php
/**
 * functions.php — Fresh Consultant
 *
 * Setup tema, enqueue aset, registrasi menu, CPT, taksonomi,
 * dan form handler (dipecah ke inc/).
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_VERSION', '1.0.0' );
define( 'FC_DIR', get_template_directory() );
define( 'FC_URI', get_template_directory_uri() );

/**
 * Setup dasar tema.
 */
function fc_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_setup' );

/**
 * Enqueue CSS + JS tema.
 */
function fc_assets() {
	wp_enqueue_style(
		'fresh-consultant',
		get_stylesheet_uri(),
		array(),
		FC_VERSION
	);

	wp_enqueue_script(
		'fresh-consultant',
		FC_URI . '/js/main.js',
		array(),
		FC_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'fc_assets' );

/**
 * Menu cadangan bila menu "primary" belum diatur di admin:
 * tautan utama yang selalu ada.
 */
function fc_menu_fallback() {
	$items = array(
		home_url( '/' )              => __( 'Beranda', 'fresh-consultant' ),
		get_post_type_archive_link( 'pelatihan' ) ?: home_url( '/' ) => __( 'Pelatihan', 'fresh-consultant' ),
		home_url( '/pendaftaran/' ) => __( 'Pendaftaran', 'fresh-consultant' ),
		'#kontak'                    => __( 'Kontak', 'fresh-consultant' ),
	);

	echo '<ul class="fc-menu">';
	foreach ( $items as $url => $label ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Judul arsip CPT pelatihan.
 */
function fc_archive_title( $title ) {
	if ( is_post_type_archive( 'pelatihan' ) ) {
		return __( 'Pelatihan', 'fresh-consultant' );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'fc_archive_title' );
