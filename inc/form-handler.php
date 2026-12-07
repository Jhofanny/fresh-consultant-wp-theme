<?php
/**
 * inc/form-handler.php — Fresh Consultant
 *
 * Menerima form pendaftaran (sidebar detail + form 3 langkah) lewat
 * admin-post.php. Alur: cek nonce → sanitasi → validasi server →
 * simpan sebagai post "pendaftaran" (privat).
 *
 * - Bila field `ajax=1`: balas JSON (dipakai form sidebar).
 * - Bila bukan AJAX: redirect kembali ke halaman form dengan
 *   `?fc_status=sukses` atau `?fc_status=gagal`.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_post_fc_daftar', 'fc_handle_daftar' );
add_action( 'admin_post_nopriv_fc_daftar', 'fc_handle_daftar' );

/**
 * Validasi nomor HP: boleh diawali +, lalu digit/spasi/dash, min. 8 digit.
 */
function fc_valid_hp( $hp ) {
	$digits = preg_replace( '/\D/', '', $hp );
	return strlen( $digits ) >= 8 && strlen( $digits ) <= 15;
}

function fc_handle_daftar() {
	// 1. Nonce — tolak bila tidak ada / tidak cocok.
	if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'fc_daftar_nonce' ) ) {
		fc_daftar_respond( false, __( 'Sesi tidak valid. Silakan muat ulang halaman lalu coba lagi.', 'fresh-consultant' ) );
	}

	// 2. Sanitasi semua input.
	$data = array(
		'nama'           => isset( $_POST['fc_nama'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_nama'] ) ) : '',
		'perusahaan'     => isset( $_POST['fc_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_perusahaan'] ) ) : '',
		'email'          => isset( $_POST['fc_email'] ) ? sanitize_email( wp_unslash( $_POST['fc_email'] ) ) : '',
		'hp'             => isset( $_POST['fc_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_hp'] ) ) : '',
		'judul'          => isset( $_POST['fc_judul'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_judul'] ) ) : '',
		'pesan'          => isset( $_POST['fc_pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fc_pesan'] ) ) : '',
		'jumlah_peserta' => isset( $_POST['fc_jumlah_peserta'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_jumlah_peserta'] ) ) : '',
		'sumber'         => isset( $_POST['fc_sumber'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_sumber'] ) ) : 'sidebar',
	);

	// 3. Validasi server-side.
	$errors = array();

	if ( '' === $data['nama'] ) {
		$errors['fc_nama'] = __( 'Nama lengkap wajib diisi.', 'fresh-consultant' );
	}
	if ( '' === $data['perusahaan'] ) {
		$errors['fc_perusahaan'] = __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' );
	}
	if ( '' === $data['email'] ) {
		$errors['fc_email'] = __( 'Email wajib diisi.', 'fresh-consultant' );
	} elseif ( ! is_email( $data['email'] ) ) {
		$errors['fc_email'] = __( 'Format email tidak valid.', 'fresh-consultant' );
	}
	if ( '' === $data['hp'] ) {
		$errors['fc_hp'] = __( 'Nomor HP wajib diisi.', 'fresh-consultant' );
	} elseif ( ! fc_valid_hp( $data['hp'] ) ) {
		$errors['fc_hp'] = __( 'Nomor HP tidak valid (minimal 8 digit angka).', 'fresh-consultant' );
	}
	// Form sidebar selalu membawa judul pelatihan; form 3 langkah boleh kosong.
	if ( 'sidebar' === $data['sumber'] && '' === $data['judul'] ) {
		$errors['fc_judul'] = __( 'Judul pelatihan wajib diisi.', 'fresh-consultant' );
	}

	if ( ! empty( $errors ) ) {
		fc_daftar_respond( false, __( 'Mohon periksa kembali isian Anda.', 'fresh-consultant' ), $errors );
	}

	// 4. Simpan sebagai post privat "pendaftaran".
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_status' => 'private',
			'post_title'  => $data['nama'] . ( $data['judul'] ? ' — ' . $data['judul'] : '' ),
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		fc_daftar_respond( false, __( 'Pendaftaran gagal disimpan. Silakan coba lagi.', 'fresh-consultant' ) );
	}

	foreach ( $data as $key => $value ) {
		update_post_meta( $post_id, '_fc_' . $key, $value );
	}

	fc_daftar_respond( true, __( 'Pendaftaran berhasil dikirim. Tim kami akan segera menghubungi Anda.', 'fresh-consultant' ) );
}

/**
 * Balas sesuai jenis request: JSON untuk AJAX, redirect untuk POST biasa.
 */
function fc_daftar_respond( $ok, $message, $errors = array() ) {
	$is_ajax = isset( $_POST['ajax'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['ajax'] ) );

	if ( $is_ajax ) {
		if ( $ok ) {
			wp_send_json_success( array( 'message' => $message ) );
		}
		wp_send_json_error(
			array(
				'message' => $message,
				'errors'  => $errors,
			)
		);
	}

	// Redirect kembali ke halaman asal dengan status.
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/pendaftaran/' );
	$back = remove_query_arg( array( 'fc_status', 'fc_error' ), $back );
	$back = add_query_arg( 'fc_status', $ok ? 'sukses' : 'gagal', $back );
	if ( ! $ok && ! empty( $errors ) ) {
		$back = add_query_arg( 'fc_error', rawurlencode( reset( $errors ) ), $back );
	}

	wp_safe_redirect( $back );
	exit;
}
