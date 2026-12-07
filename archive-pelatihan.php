<?php
/**
 * archive-pelatihan.php — arsip semua pelatihan (satu grid + filter).
 *
 * @package Fresh_Consultant
 */

get_header();

$filters = fc_get_filters();
// Param ?paged= diutamakan (dipakai pagination helper); bila tidak ada,
// pakai nomor halaman dari URL cantik /pelatihan/page/N/.
$paged = isset( $_GET['paged'] ) ? fc_page_param( 'paged' ) : max( 1, (int) get_query_var( 'paged', 1 ) );

$args = array(
	'post_type'      => 'pelatihan',
	'post_status'    => 'publish',
	'posts_per_page' => 12,
	'paged'          => $paged,
);

if ( '' !== $filters['cari'] ) {
	$args['s'] = $filters['cari'];
}

$tax_map = array(
	'kategori'    => 'kategori_pelatihan',
	'metode'      => 'metode',
	'sertifikasi' => 'sertifikasi',
	'lokasi'      => 'lokasi',
);
foreach ( $tax_map as $key => $tax ) {
	if ( '' !== $filters[ $key ] ) {
		$args['tax_query'][] = array(
			'taxonomy' => $tax,
			'field'    => 'slug',
			'terms'    => $filters[ $key ],
		);
	}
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

$query = new WP_Query( $args );
?>

<div class="fc-wrap fc-search-wrap fc-search-wrap--page">
	<?php get_template_part( 'template-parts/filter-form' ); ?>
</div>

<section class="fc-listing">
	<div class="fc-wrap">
		<h1 class="fc-section-title"><?php esc_html_e( 'Semua Pelatihan', 'fresh-consultant' ); ?></h1>

		<?php if ( $query->have_posts() ) : ?>
			<div class="fc-grid">
				<?php
				$i = 0;
				while ( $query->have_posts() ) :
					$query->the_post();
					get_template_part( 'template-parts/card-pelatihan', null, array( 'index' => $i ) );
					$i++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php get_template_part( 'template-parts/pagination', null, array( 'query' => $query, 'param' => 'paged' ) ); ?>
		<?php else : ?>
			<div class="fc-empty">
				<p><?php esc_html_e( 'Tidak ada pelatihan yang cocok dengan pencarian Anda.', 'fresh-consultant' ); ?></p>
				<a class="fc-btn fc-btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Tampilkan Semua Pelatihan', 'fresh-consultant' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
