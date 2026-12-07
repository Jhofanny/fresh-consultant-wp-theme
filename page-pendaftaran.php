<?php
/**
 * Template Name: Pendaftaran Pelatihan
 * Template Post Type: page
 *
 * Halaman pendaftaran 3 langkah (POST biasa ke admin-post.php).
 *
 * @package Fresh_Consultant
 */

get_header();

// Status hasil submit (redirect dari handler).
$fc_status = isset( $_GET['fc_status'] ) ? sanitize_key( wp_unslash( $_GET['fc_status'] ) ) : '';
$fc_error  = isset( $_GET['fc_error'] ) ? sanitize_text_field( wp_unslash( $_GET['fc_error'] ) ) : '';

// Judul pelatihan boleh di-praisi dari ?judul= (mis. dari halaman detail).
$judul_awal = isset( $_GET['judul'] ) ? sanitize_text_field( wp_unslash( $_GET['judul'] ) ) : '';
?>

<section class="fc-reg">
	<div class="fc-wrap">
		<div class="fc-reg__card">
			<div class="fc-reg__panel">
				<h1><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></h1>
				<p><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>
				<img src="<?php echo esc_url( FC_URI . '/assets/img/photo-registration.jpg' ); ?>" alt="<?php esc_attr_e( 'Peserta pelatihan Fresh Consultant', 'fresh-consultant' ); ?>">
			</div>

			<form class="fc-reg__form" data-fc-steps method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<h2><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>

				<?php if ( 'sukses' === $fc_status ) : ?>
					<p class="fc-notice fc-notice--success"><?php esc_html_e( 'Pendaftaran berhasil dikirim. Tim kami akan segera menghubungi Anda.', 'fresh-consultant' ); ?></p>
				<?php elseif ( 'gagal' === $fc_status ) : ?>
					<p class="fc-notice fc-notice--error"><?php echo esc_html( $fc_error ? $fc_error : __( 'Pendaftaran gagal. Mohon periksa kembali isian Anda.', 'fresh-consultant' ) ); ?></p>
				<?php endif; ?>

				<input type="hidden" name="action" value="fc_daftar">
				<input type="hidden" name="fc_sumber" value="pendaftaran">
				<?php wp_nonce_field( 'fc_daftar_nonce' ); ?>

				<div class="fc-progress" aria-hidden="true">
					<span class="fc-progress__seg" data-fc-seg></span>
					<span class="fc-progress__seg" data-fc-seg></span>
					<span class="fc-progress__seg" data-fc-seg></span>
				</div>
				<div class="fc-reg__meta">
					<span data-fc-step-label><?php esc_html_e( 'Langkah 1 dari 3', 'fresh-consultant' ); ?></span>
					<span data-fc-step-name><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></span>
				</div>

				<!-- Langkah 1: Kebutuhan Pelatihan -->
				<div class="fc-step">
					<h3 class="fc-step__title"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></h3>

					<div class="fc-form-row">
						<div class="fc-field">
							<label for="fc_reg_judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></label>
							<input type="text" id="fc_reg_judul" name="fc_judul" data-summary="<?php esc_attr_e( 'Judul Pelatihan', 'fresh-consultant' ); ?>" value="<?php echo esc_attr( $judul_awal ); ?>" placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>">
							<span class="fc-field-msg"></span>
						</div>
						<div class="fc-field">
							<label for="fc_reg_jumlah"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></label>
							<input type="text" id="fc_reg_jumlah" name="fc_jumlah_peserta" data-summary="<?php esc_attr_e( 'Jumlah Peserta', 'fresh-consultant' ); ?>" placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'fresh-consultant' ); ?>">
							<span class="fc-field-msg"></span>
						</div>
					</div>

					<div class="fc-field">
						<label for="fc_reg_perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="req">*</span></label>
						<input type="text" id="fc_reg_perusahaan" name="fc_perusahaan" data-required data-summary="<?php esc_attr_e( 'Nama Perusahaan', 'fresh-consultant' ); ?>" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" autocomplete="organization">
						<span class="fc-field-msg"></span>
					</div>

					<div class="fc-step__actions fc-step__actions--end">
						<button class="fc-btn" type="button" data-next><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?> &rsaquo;</button>
					</div>
				</div>

				<!-- Langkah 2: Data Kontak -->
				<div class="fc-step" hidden>
					<h3 class="fc-step__title"><?php esc_html_e( 'Data Kontak', 'fresh-consultant' ); ?></h3>

					<div class="fc-field">
						<label for="fc_reg_nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="req">*</span></label>
						<input type="text" id="fc_reg_nama" name="fc_nama" data-required data-summary="<?php esc_attr_e( 'Nama Lengkap', 'fresh-consultant' ); ?>" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>" autocomplete="name">
						<span class="fc-field-msg"></span>
					</div>

					<div class="fc-form-row">
						<div class="fc-field">
							<label for="fc_reg_email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="req">*</span></label>
							<input type="email" id="fc_reg_email" name="fc_email" data-required data-summary="Email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh-consultant' ); ?>" autocomplete="email">
							<span class="fc-field-msg"></span>
						</div>
						<div class="fc-field">
							<label for="fc_reg_hp"><?php esc_html_e( 'No HP', 'fresh-consultant' ); ?> <span class="req">*</span></label>
							<input type="tel" id="fc_reg_hp" name="fc_hp" data-required data-summary="<?php esc_attr_e( 'No HP', 'fresh-consultant' ); ?>" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'fresh-consultant' ); ?>" autocomplete="tel">
							<span class="fc-field-msg"></span>
						</div>
					</div>

					<div class="fc-step__actions">
						<button class="fc-btn fc-btn--ghost" type="button" data-prev>&lsaquo; <?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
						<button class="fc-btn" type="button" data-next><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?> &rsaquo;</button>
					</div>
				</div>

				<!-- Langkah 3: Pesan & Konfirmasi -->
				<div class="fc-step" hidden>
					<h3 class="fc-step__title"><?php esc_html_e( 'Pesan & Konfirmasi', 'fresh-consultant' ); ?></h3>

					<div class="fc-field">
						<label for="fc_reg_pesan"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?></label>
						<textarea id="fc_reg_pesan" name="fc_pesan" data-summary="<?php esc_attr_e( 'Pesan', 'fresh-consultant' ); ?>" rows="3" placeholder="<?php esc_attr_e( 'Tulis pesan atau kebutuhan khusus Anda', 'fresh-consultant' ); ?>"></textarea>
						<span class="fc-field-msg"></span>
					</div>

					<h4 class="fc-summary__title"><?php esc_html_e( 'Ringkasan Pendaftaran', 'fresh-consultant' ); ?></h4>
					<div class="fc-summary" data-fc-summary></div>

					<div class="fc-step__actions">
						<button class="fc-btn fc-btn--ghost" type="button" data-prev>&lsaquo; <?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
						<button class="fc-btn" type="submit"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></button>
					</div>
				</div>
			</form>
		</div>
	</div>
</section>

<?php
get_footer();
