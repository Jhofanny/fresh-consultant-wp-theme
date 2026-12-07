<?php
/**
 * 404.php — halaman tidak ditemukan.
 *
 * @package Fresh_Consultant
 */

get_header();
?>

<div class="fc-wrap" style="padding-top:64px;padding-bottom:64px;text-align:center;">
	<h1><?php esc_html_e( 'Halaman Tidak Ditemukan', 'fresh-consultant' ); ?></h1>
	<p><?php esc_html_e( 'Maaf, halaman yang Anda cari tidak ada atau sudah dipindahkan.', 'fresh-consultant' ); ?></p>
	<p>
		<a class="fc-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?></a>
		<a class="fc-btn fc-btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Semua Pelatihan', 'fresh-consultant' ); ?></a>
	</p>
</div>

<?php
get_footer();
