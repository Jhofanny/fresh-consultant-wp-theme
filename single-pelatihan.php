<?php
/**
 * single-pelatihan.php — halaman detail pelatihan.
 *
 * @package Fresh_Consultant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$post_id    = get_the_ID();
	$tanggal    = get_post_meta( $post_id, '_fc_tanggal', true );
	$modul      = get_post_meta( $post_id, '_fc_modul', true );
	$syarat     = get_post_meta( $post_id, '_fc_persyaratan', true );
	$fasilitas  = get_post_meta( $post_id, '_fc_fasilitas', true );
	$metode_lth = get_post_meta( $post_id, '_fc_metode_latih', true );
	$jadwal     = get_post_meta( $post_id, '_fc_jadwal', true );

	if ( ! is_array( $modul ) ) {
		$modul = array();
	}
	if ( ! is_array( $syarat ) ) {
		$syarat = array();
	}
	if ( ! is_array( $fasilitas ) ) {
		$fasilitas = array();
	}
	if ( ! is_array( $metode_lth ) ) {
		$metode_lth = array();
	}
	if ( ! is_array( $jadwal ) ) {
		$jadwal = array();
	}

	$metode = get_the_terms( $post_id, 'metode' );
	$metode = ( $metode && ! is_wp_error( $metode ) ) ? $metode[0]->name : __( 'Online', 'fresh-consultant' );

	$lokasi = get_the_terms( $post_id, 'lokasi' );
	$lokasi = ( $lokasi && ! is_wp_error( $lokasi ) ) ? $lokasi[0]->name : '';

	$is_sert = has_term( 'sertifikasi', 'sertifikasi', $post_id );

	$foto = has_post_thumbnail()
		? get_the_post_thumbnail_url( $post_id, 'large' )
		: FC_URI . '/assets/img/photo-detail.jpg';

	// Status hasil submit form (fallback tanpa JS).
	$fc_status = isset( $_GET['fc_status'] ) ? sanitize_key( wp_unslash( $_GET['fc_status'] ) ) : '';
	$fc_error  = isset( $_GET['fc_error'] ) ? sanitize_text_field( wp_unslash( $_GET['fc_error'] ) ) : '';
	?>

	<section class="fc-detail-hero">
		<div class="fc-wrap fc-detail-hero__inner">
			<div class="fc-detail-hero__text">
				<h1><?php echo esc_html( get_the_title() ); ?></h1>

				<?php if ( $is_sert ) : ?>
					<p class="fc-detail-hero__badge">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="m8.5 12.5 2.5 2.5 5-5.5" /></svg>
						<?php esc_html_e( 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)', 'fresh-consultant' ); ?>
					</p>
				<?php endif; ?>

				<a class="fc-btn" href="#daftar"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></a>
			</div>

			<div class="fc-detail-hero__foto">
				<img src="<?php echo esc_url( $foto ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
			</div>
		</div>
	</section>

	<div class="fc-detail-meta">
		<div class="fc-wrap fc-detail-meta__inner">
			<div class="fc-detail-meta__item">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" /><path d="M16 2v4M8 2v4M3 10h18" /></svg>
				<span><?php echo esc_html( $tanggal ? $tanggal : get_the_date( 'j F Y' ) ); ?></span>
			</div>
			<div class="fc-detail-meta__item">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" /><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" /></svg>
				<span><?php echo esc_html( 'Offline' === $metode ? __( 'Tatap Muka (Offline)', 'fresh-consultant' ) : __( 'Daring (Online)', 'fresh-consultant' ) ); ?></span>
			</div>
			<div class="fc-detail-meta__item">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" /><circle cx="12" cy="10" r="3" /></svg>
				<span><?php echo esc_html( $lokasi ); ?></span>
			</div>
		</div>
	</div>

	<nav class="fc-tabs" aria-label="<?php esc_attr_e( 'Bagian pelatihan', 'fresh-consultant' ); ?>">
		<div class="fc-wrap fc-tabs__inner">
			<a href="#overview" class="fc-tabs__link is-active" data-tab="overview"><?php esc_html_e( 'Overview', 'fresh-consultant' ); ?></a>
			<a href="#kurikulum" class="fc-tabs__link" data-tab="kurikulum"><?php esc_html_e( 'Kurikulum', 'fresh-consultant' ); ?></a>
			<a href="#persyaratan" class="fc-tabs__link" data-tab="persyaratan"><?php esc_html_e( 'Persyaratan', 'fresh-consultant' ); ?></a>
			<a href="#fasilitas" class="fc-tabs__link" data-tab="fasilitas"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></a>
			<a href="#metode-latih" class="fc-tabs__link" data-tab="metode-latih"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></a>
			<a href="#jadwal" class="fc-tabs__link" data-tab="jadwal"><?php esc_html_e( 'Jadwal', 'fresh-consultant' ); ?></a>
		</div>
	</nav>

	<div class="fc-wrap fc-detail-layout">
		<div class="fc-detail-content">

			<section id="overview" class="fc-detail-section" data-section="overview">
				<h2><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<?php the_content(); ?>
				<?php else : ?>
					<p><?php esc_html_e( 'Deskripsi lengkap pelatihan ini belum dilengkapi. Silakan hubungi tim kami untuk informasi lebih lanjut mengenai materi dan jadwal pelaksanaan.', 'fresh-consultant' ); ?></p>
				<?php endif; ?>
			</section>

			<?php if ( ! empty( $modul ) ) : ?>
			<section id="kurikulum" class="fc-detail-section" data-section="kurikulum">
				<h2><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
				<?php foreach ( $modul as $gi => $grup ) : ?>
					<div class="fc-acc<?php echo 0 === $gi ? ' is-open' : ''; ?>">
						<button type="button" class="fc-acc__head" aria-expanded="<?php echo 0 === $gi ? 'true' : 'false'; ?>">
							<span><?php echo esc_html( $grup['judul'] ); ?></span>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
						</button>
						<div class="fc-acc__body">
							<div class="fc-acc__inner">
								<ul class="fc-checklist">
									<?php foreach ( (array) $grup['items'] as $item ) : ?>
										<li>
											<span class="fc-check" aria-hidden="true">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m4.5 12.5 5 5 10-11" /></svg>
											</span>
											<span><?php echo esc_html( $item['teks'] ); ?><?php echo ! empty( $item['jp'] ) ? ' (' . esc_html( $item['jp'] ) . ')' : ''; ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $syarat ) ) : ?>
			<section id="persyaratan" class="fc-detail-section" data-section="persyaratan">
				<h2><?php esc_html_e( 'Persyaratan Peserta', 'fresh-consultant' ); ?></h2>
				<ul class="fc-checklist fc-checklist--card">
					<?php foreach ( $syarat as $item ) : ?>
						<li>
							<span class="fc-check" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m4.5 12.5 5 5 10-11" /></svg>
							</span>
							<span><?php echo esc_html( $item ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $fasilitas ) ) : ?>
			<section id="fasilitas" class="fc-detail-section" data-section="fasilitas">
				<h2><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></h2>
				<ul class="fc-checklist fc-checklist--card">
					<?php foreach ( $fasilitas as $item ) : ?>
						<li>
							<span class="fc-check" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m4.5 12.5 5 5 10-11" /></svg>
							</span>
							<span><?php echo esc_html( $item ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $metode_lth ) ) : ?>
			<section id="metode-latih" class="fc-detail-section" data-section="metode-latih">
				<h2><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></h2>
				<ul class="fc-checklist fc-checklist--card">
					<?php foreach ( $metode_lth as $item ) : ?>
						<li>
							<span class="fc-check" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m4.5 12.5 5 5 10-11" /></svg>
							</span>
							<span><?php echo esc_html( $item ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
			<?php endif; ?>

			<?php if ( ! empty( $jadwal ) ) : ?>
			<section id="jadwal" class="fc-detail-section" data-section="jadwal">
				<h2><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
				<div class="fc-table-wrap">
					<table class="fc-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
								<th><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
								<th><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $jadwal as $row ) : ?>
								<tr>
									<td data-label="<?php esc_attr_e( 'Tanggal', 'fresh-consultant' ); ?>"><?php echo esc_html( $row['tanggal'] ); ?></td>
									<td data-label="<?php esc_attr_e( 'Tempat', 'fresh-consultant' ); ?>"><?php echo esc_html( ! empty( $row['tempat'] ) ? $row['tempat'] : '–' ); ?></td>
									<td data-label="<?php esc_attr_e( 'Kota', 'fresh-consultant' ); ?>"><?php echo esc_html( $row['kota'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</section>
			<?php endif; ?>

		</div>

		<aside class="fc-detail-sidebar">
			<form id="daftar" class="fc-form-card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<div class="fc-notice fc-notice--success" data-fc-notice hidden></div>
				<?php if ( 'sukses' === $fc_status ) : ?>
					<p class="fc-notice fc-notice--success"><?php esc_html_e( 'Pendaftaran berhasil dikirim. Tim kami akan segera menghubungi Anda.', 'fresh-consultant' ); ?></p>
				<?php elseif ( 'gagal' === $fc_status ) : ?>
					<p class="fc-notice fc-notice--error"><?php echo esc_html( $fc_error ? $fc_error : __( 'Pendaftaran gagal. Mohon periksa kembali isian Anda.', 'fresh-consultant' ) ); ?></p>
				<?php endif; ?>

				<input type="hidden" name="action" value="fc_daftar">
				<input type="hidden" name="ajax" value="1">
				<input type="hidden" name="fc_sumber" value="sidebar">
				<?php wp_nonce_field( 'fc_daftar_nonce' ); ?>

				<div class="fc-field">
					<label for="fc_nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="req">*</span></label>
					<input type="text" id="fc_nama" name="fc_nama" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>" autocomplete="name">
					<span class="fc-field-msg"></span>
				</div>

				<div class="fc-field">
					<label for="fc_perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="req">*</span></label>
					<input type="text" id="fc_perusahaan" name="fc_perusahaan" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" autocomplete="organization">
					<span class="fc-field-msg"></span>
				</div>

				<div class="fc-field">
					<label for="fc_email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="req">*</span></label>
					<input type="email" id="fc_email" name="fc_email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh-consultant' ); ?>" autocomplete="email">
					<span class="fc-field-msg"></span>
				</div>

				<div class="fc-field">
					<label for="fc_hp"><?php esc_html_e( 'No Hp', 'fresh-consultant' ); ?> <span class="req">*</span></label>
					<input type="tel" id="fc_hp" name="fc_hp" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'fresh-consultant' ); ?>" autocomplete="tel">
					<span class="fc-field-msg"></span>
				</div>

				<div class="fc-field">
					<label for="fc_judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?> <span class="req">*</span></label>
					<input type="text" id="fc_judul" name="fc_judul" value="<?php echo esc_attr( get_the_title() ); ?>" readonly>
					<span class="fc-field-msg"></span>
				</div>

				<div class="fc-field">
					<label for="fc_pesan"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?> <span class="req">*</span></label>
					<textarea id="fc_pesan" name="fc_pesan" rows="3" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'fresh-consultant' ); ?>"></textarea>
					<span class="fc-field-msg"></span>
				</div>

				<button class="fc-btn" type="submit" style="width:100%"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></button>
			</form>
		</aside>
	</div>

	<?php
	// Pelatihan terkait: kategori sama, selain yang sedang dibuka.
	$kats   = get_the_terms( $post_id, 'kategori_pelatihan' );
	$rel    = new WP_Query(
		array(
			'post_type'      => 'pelatihan',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'post__not_in'   => array( $post_id ),
			'tax_query'      => ( $kats && ! is_wp_error( $kats ) ) ? array(
				array(
					'taxonomy' => 'kategori_pelatihan',
					'field'    => 'term_id',
					'terms'    => $kats[0]->term_id,
				),
			) : array(),
		)
	);
	?>

	<?php if ( $rel->have_posts() ) : ?>
	<section class="fc-related">
		<div class="fc-wrap">
			<h2 class="fc-section-title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
			<div class="fc-grid">
				<?php
				$i = 0;
				while ( $rel->have_posts() ) :
					$rel->the_post();
					get_template_part( 'template-parts/card-pelatihan', null, array( 'index' => $i ) );
					$i++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php endif; ?>

<?php endwhile; ?>

<?php
get_footer();
