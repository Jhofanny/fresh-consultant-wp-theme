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

/* ============================================================
   CPT + taksonomi
   ============================================================ */

/**
 * Daftarkan CPT "pelatihan" + 4 taksonomi + CPT privat "pendaftaran".
 */
function fc_register_post_types() {
	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'          => __( 'Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Pelatihan', 'fresh-consultant' ),
				'edit_item'     => __( 'Ubah Pelatihan', 'fresh-consultant' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'pelatihan' ),
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
		)
	);

	$taxonomies = array(
		'kategori_pelatihan' => __( 'Kategori', 'fresh-consultant' ),
		'metode'             => __( 'Metode', 'fresh-consultant' ),
		'lokasi'             => __( 'Lokasi', 'fresh-consultant' ),
		'sertifikasi'        => __( 'Sertifikasi', 'fresh-consultant' ),
	);

	foreach ( $taxonomies as $slug => $label ) {
		register_taxonomy(
			$slug,
			'pelatihan',
			array(
				'labels'            => array(
					'name'          => $label,
					'singular_name' => $label,
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => $slug ),
			)
		);
	}

	// Pendaftaran: hanya terlihat di admin, tidak punya halaman publik.
	register_post_type(
		'pendaftaran',
		array(
			'labels'       => array(
				'name'          => __( 'Pendaftaran', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'supports'     => array( 'title' ),
			'menu_icon'    => 'dashicons-clipboard',
		)
	);
}
add_action( 'init', 'fc_register_post_types' );

/**
 * Kolom admin untuk daftar pendaftaran (nama, email, HP, judul).
 */
function fc_pendaftaran_columns( $columns ) {
	return array(
		'cb'      => $columns['cb'],
		'title'   => __( 'Nama', 'fresh-consultant' ),
		'fc_judul' => __( 'Judul Pelatihan', 'fresh-consultant' ),
		'fc_email' => __( 'Email', 'fresh-consultant' ),
		'fc_hp'    => __( 'No HP', 'fresh-consultant' ),
		'date'    => $columns['date'],
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_columns' );

function fc_pendaftaran_column_content( $column, $post_id ) {
	$map = array(
		'fc_judul' => '_fc_judul',
		'fc_email' => '_fc_email',
		'fc_hp'    => '_fc_hp',
	);
	if ( isset( $map[ $column ] ) ) {
		echo esc_html( get_post_meta( $post_id, $map[ $column ], true ) );
	}
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_column_content', 10, 2 );

/**
 * Flush rewrite rules saat tema diaktifkan (agar slug /pelatihan/ jalan).
 */
function fc_flush_on_activate() {
	fc_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_flush_on_activate' );

/* ============================================================
   Listing pelatihan: baca filter GET + bangun WP_Query
   ============================================================ */

/**
 * Baca & validasi parameter filter dari $_GET.
 * Nilai taksonomi yang tidak dikenal dibuang supaya query tidak rusak.
 */
function fc_get_filters() {
	// Nama param GET memakai prefix f_ supaya tidak bentrok dengan query var
	// taksonomi WP (mis. ?lokasi=jakarta akan di-redirect ke arsip taksonomi).
	$filters = array(
		'cari'        => isset( $_GET['cari'] ) ? sanitize_text_field( wp_unslash( $_GET['cari'] ) ) : '',
		'kategori'    => isset( $_GET['f_kategori'] ) ? sanitize_key( wp_unslash( $_GET['f_kategori'] ) ) : '',
		'metode'      => isset( $_GET['f_metode'] ) ? sanitize_key( wp_unslash( $_GET['f_metode'] ) ) : '',
		'sertifikasi' => isset( $_GET['f_sertifikasi'] ) ? sanitize_key( wp_unslash( $_GET['f_sertifikasi'] ) ) : '',
		'lokasi'      => isset( $_GET['f_lokasi'] ) ? sanitize_key( wp_unslash( $_GET['f_lokasi'] ) ) : '',
		'urutkan'     => isset( $_GET['urutkan'] ) ? sanitize_key( wp_unslash( $_GET['urutkan'] ) ) : 'terbaru',
	);

	// Validasi slug taksonomi — yang tidak ada diabaikan.
	$tax_map = array(
		'kategori'    => 'kategori_pelatihan',
		'metode'      => 'metode',
		'sertifikasi' => 'sertifikasi',
		'lokasi'      => 'lokasi',
	);
	foreach ( $tax_map as $key => $tax ) {
		if ( '' !== $filters[ $key ] && ! get_term_by( 'slug', $filters[ $key ], $tax ) ) {
			$filters[ $key ] = '';
		}
	}

	if ( ! in_array( $filters['urutkan'], array( 'terbaru', 'terlama', 'judul', 'tanggal' ), true ) ) {
		$filters['urutkan'] = 'terbaru';
	}

	return $filters;
}

/**
 * Bangun WP_Query daftar pelatihan untuk satu seksi sertifikasi.
 *
 * @param string $sert_slug Slug taksonomi sertifikasi seksi ini.
 * @param int    $paged     Halaman saat ini.
 * @param array  $filters   Hasil fc_get_filters().
 * @param int    $per_page  Jumlah kartu per halaman.
 */
function fc_listing_query( $sert_slug, $paged, $filters, $per_page = 12 ) {
	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => max( 1, (int) $paged ),
		'tax_query'      => array(
			'relation' => 'AND',
			array(
				'taxonomy' => 'sertifikasi',
				'field'    => 'slug',
				'terms'    => $sert_slug,
			),
		),
	);

	if ( '' !== $filters['cari'] ) {
		$args['s'] = $filters['cari'];
	}

	$extra_tax = array(
		'kategori' => 'kategori_pelatihan',
		'metode'   => 'metode',
		'lokasi'   => 'lokasi',
	);
	foreach ( $extra_tax as $key => $tax ) {
		if ( '' !== $filters[ $key ] ) {
			$args['tax_query'][] = array(
				'taxonomy' => $tax,
				'field'    => 'slug',
				'terms'    => $filters[ $key ],
			);
		}
	}

	// Filter sertifikasi dari select: bila beda dengan seksi, hasil kosong
	// (tidak ada pelatihan yang punya dua nilai sertifikasi sekaligus).
	if ( '' !== $filters['sertifikasi'] ) {
		$args['tax_query'][] = array(
			'taxonomy' => 'sertifikasi',
			'field'    => 'slug',
			'terms'    => $filters['sertifikasi'],
		);
	}

	switch ( $filters['urutkan'] ) {
		case 'terlama':
			// Pelatihan paling lama (tanggal pelaksanaan paling awal) dulu.
			$args['meta_key'] = '_fc_tanggal_sort';
			$args['orderby']  = 'meta_value';
			$args['order']    = 'ASC';
			break;
		case 'judul':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		case 'tanggal': // Alias lama: sama dengan terlama.
			$args['meta_key'] = '_fc_tanggal_sort';
			$args['orderby']  = 'meta_value';
			$args['order']    = 'ASC';
			break;
		default: // terbaru: tanggal pelatihan paling baru dulu.
			$args['meta_key'] = '_fc_tanggal_sort';
			$args['orderby']  = 'meta_value';
			$args['order']    = 'DESC';
			break;
	}

	return new WP_Query( $args );
}

/**
 * URL halaman $page dengan mempertahankan semua param GET saat ini.
 * Dipakai pagination dua seksi supaya tidak saling menimpa.
 */
function fc_page_url( $param, $page ) {
	$url = remove_query_arg( $param );
	if ( $page > 1 ) {
		$url = add_query_arg( $param, $page, $url );
	}
	return $url;
}

/**
 * Nomor halaman dari param GET (dipakai pagination dua seksi).
 */
function fc_page_param( $param ) {
	$page = isset( $_GET[ $param ] ) ? (int) $_GET[ $param ] : 1;
	return max( 1, $page );
}

// Handler form pendaftaran (admin-post.php).
require_once FC_DIR . '/inc/form-handler.php';
