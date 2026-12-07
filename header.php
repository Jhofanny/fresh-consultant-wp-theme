<?php
/**
 * header.php — Fresh Consultant
 *
 * Header gelap (logo putih, transparan di atas hero) dipakai di halaman
 * depan; halaman lain memakai header terang dengan logo biru.
 *
 * @package Fresh_Consultant
 */

$is_dark = is_front_page();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php
	/* Deskripsi meta: excerpt untuk detail pelatihan, teks tetap untuk
	   beranda dan arsip (tagline WP situs ini kosong). */
	$fc_desc = '';
	if ( is_singular( 'pelatihan' ) ) {
		$fc_desc = get_the_excerpt();
		if ( ! $fc_desc ) {
			$fc_desc = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', get_queried_object_id() ) ), 25 );
		}
	} elseif ( is_post_type_archive( 'pelatihan' ) ) {
		$fc_desc = __( 'Daftar program pelatihan dan sertifikasi K3 dari PT Fresh Galang Mandiri, Yogyakarta.', 'fresh-consultant' );
	} elseif ( is_page( 'pendaftaran' ) ) {
		$fc_desc = __( 'Daftar pelatihan K3 dari PT Fresh Galang Mandiri, Yogyakarta. Isi formulir 3 langkah dan tim kami akan segera menghubungi Anda.', 'fresh-consultant' );
	} elseif ( is_front_page() ) {
		$fc_desc = __( 'Program pelatihan dan sertifikasi K3 dari PT Fresh Galang Mandiri, Yogyakarta. Cari pelatihan, daftar, dan raih sertifikasi Anda.', 'fresh-consultant' );
	}
	if ( $fc_desc ) :
	?>
	<meta name="description" content="<?php echo esc_attr( $fc_desc ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="fc-header<?php echo $is_dark ? ' fc-header--dark' : ''; ?>">
	<div class="fc-header__inner">
		<a class="fc-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Beranda Fresh Consultant', 'fresh-consultant' ); ?>">
			<img src="<?php echo esc_url( FC_URI . '/assets/img/' . ( $is_dark ? 'logo-white.png' : 'logo-blue.png' ) ); ?>" alt="Fresh Consultant" width="142" height="73">
		</a>

		<nav class="fc-header__nav" id="fc-menu-utama" aria-label="<?php esc_attr_e( 'Menu utama', 'fresh-consultant' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'fc-menu',
					'fallback_cb'    => 'fc_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="fc-header__actions">
			<button class="fc-header__toggle" type="button" aria-expanded="false" aria-controls="fc-menu-utama" aria-label="Buka menu">
				<span></span><span></span><span></span>
			</button>
			<a class="fc-header__search" href="<?php echo esc_url( home_url( '/#cari' ) ); ?>" aria-label="<?php esc_attr_e( 'Cari pelatihan', 'fresh-consultant' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
			</a>
			<a class="fc-btn" href="#kontak"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
		</div>
	</div>
</header>

<main id="konten">
