<?php
/**
 * template-parts/filter-form.php — form cari + filter (GET).
 * Dipakai front-page.php dan archive-pelatihan.php.
 *
 * @package Fresh_Consultant
 */

$filters = fc_get_filters();

/**
 * Cetak <option> untuk satu taksonomi.
 */
function fc_filter_options( $taxonomy, $selected ) {
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);
	if ( is_wp_error( $terms ) ) {
		return;
	}
	foreach ( $terms as $term ) {
		printf(
			'<option value="%s"%s>%s</option>',
			esc_attr( $term->slug ),
			selected( $selected, $term->slug, false ),
			esc_html( $term->name )
		);
	}
}
?>

<form class="fc-filter" id="cari" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
	<div class="fc-filter__search">
		<div class="fc-filter__search-box">
			<span class="fc-filter__search-ico" aria-hidden="true">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
			</span>
			<label class="screen-reader-text" for="fc-cari"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
			<input type="search" id="fc-cari" name="cari" value="<?php echo esc_attr( $filters['cari'] ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>">
		</div>
		<button class="fc-btn" type="submit"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
	</div>

	<div class="fc-filter__row">
		<label class="screen-reader-text" for="fc-kategori"><?php esc_html_e( 'Kategori', 'fresh-consultant' ); ?></label>
		<select id="fc-kategori" name="f_kategori">
			<option value=""><?php esc_html_e( 'Kategori', 'fresh-consultant' ); ?></option>
			<?php fc_filter_options( 'kategori_pelatihan', $filters['kategori'] ); ?>
		</select>

		<label class="screen-reader-text" for="fc-metode"><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></label>
		<select id="fc-metode" name="f_metode">
			<option value=""><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></option>
			<?php fc_filter_options( 'metode', $filters['metode'] ); ?>
		</select>

		<label class="screen-reader-text" for="fc-sertifikasi"><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></label>
		<select id="fc-sertifikasi" name="f_sertifikasi">
			<option value=""><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></option>
			<?php fc_filter_options( 'sertifikasi', $filters['sertifikasi'] ); ?>
		</select>

		<label class="screen-reader-text" for="fc-lokasi"><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></label>
		<select id="fc-lokasi" name="f_lokasi">
			<option value=""><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></option>
			<?php fc_filter_options( 'lokasi', $filters['lokasi'] ); ?>
		</select>

		<label class="screen-reader-text" for="fc-urutkan"><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></label>
		<select id="fc-urutkan" name="urutkan">
			<option value="terbaru"<?php selected( $filters['urutkan'], 'terbaru' ); ?>><?php esc_html_e( 'Urutkan: Terbaru', 'fresh-consultant' ); ?></option>
			<option value="terlama"<?php selected( $filters['urutkan'], 'terlama' ); ?>><?php esc_html_e( 'Urutkan: Terlama', 'fresh-consultant' ); ?></option>
			<option value="judul"<?php selected( $filters['urutkan'], 'judul' ); ?>><?php esc_html_e( 'Urutkan: Judul A–Z', 'fresh-consultant' ); ?></option>
			<option value="tanggal"<?php selected( $filters['urutkan'], 'tanggal' ); ?>><?php esc_html_e( 'Urutkan: Tanggal Pelatihan', 'fresh-consultant' ); ?></option>
		</select>
	</div>
</form>
