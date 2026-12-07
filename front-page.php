<?php
/**
 * front-page.php — halaman daftar pelatihan (beranda).
 *
 * Hero + form cari/filter + dua seksi (Sertifikasi / Non Sertifikasi)
 * dengan pagination independen (pg_sert / pg_non).
 *
 * @package Fresh_Consultant
 */

get_header();

$filters  = fc_get_filters();
$q_sert   = fc_listing_query( 'sertifikasi', fc_page_param( 'pg_sert' ), $filters );
$q_non    = fc_listing_query( 'non-sertifikasi', fc_page_param( 'pg_non' ), $filters );
?>

<section class="fc-hero">
	<div class="fc-hero__overlay"></div>
	<div class="fc-wrap fc-hero__content">
		<p class="fc-hero__label"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></p>
		<h1 class="fc-hero__title"><?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ); ?></h1>
	</div>
</section>

<div class="fc-wrap fc-search-wrap">
	<?php get_template_part( 'template-parts/filter-form' ); ?>
</div>

<section class="fc-listing" id="sertifikasi">
	<div class="fc-wrap">
		<h2 class="fc-section-title"><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></h2>

		<?php if ( $q_sert->have_posts() ) : ?>
			<div class="fc-grid">
				<?php
				$i = 0;
				while ( $q_sert->have_posts() ) :
					$q_sert->the_post();
					get_template_part( 'template-parts/card-pelatihan', null, array( 'index' => $i ) );
					$i++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php get_template_part( 'template-parts/pagination', null, array( 'query' => $q_sert, 'param' => 'pg_sert' ) ); ?>
		<?php else : ?>
			<div class="fc-empty">
				<p><?php esc_html_e( 'Tidak ada pelatihan sertifikasi yang cocok dengan pencarian Anda.', 'fresh-consultant' ); ?></p>
				<a class="fc-btn fc-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Tampilkan Semua Pelatihan', 'fresh-consultant' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="fc-listing fc-listing--alt" id="non-sertifikasi">
	<div class="fc-wrap">
		<h2 class="fc-section-title"><?php esc_html_e( 'Non Sertifikasi', 'fresh-consultant' ); ?></h2>

		<?php if ( $q_non->have_posts() ) : ?>
			<div class="fc-grid">
				<?php
				$i = 0;
				while ( $q_non->have_posts() ) :
					$q_non->the_post();
					get_template_part( 'template-parts/card-pelatihan', null, array( 'index' => $i ) );
					$i++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php get_template_part( 'template-parts/pagination', null, array( 'query' => $q_non, 'param' => 'pg_non' ) ); ?>
		<?php else : ?>
			<div class="fc-empty">
				<p><?php esc_html_e( 'Tidak ada pelatihan non sertifikasi yang cocok dengan pencarian Anda.', 'fresh-consultant' ); ?></p>
				<a class="fc-btn fc-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Tampilkan Semua Pelatihan', 'fresh-consultant' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
