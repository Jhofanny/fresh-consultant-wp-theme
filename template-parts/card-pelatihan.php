<?php
/**
 * template-parts/card-pelatihan.php — kartu horizontal pelatihan.
 *
 * $args['index'] dipakai untuk menggilir foto cadangan bila pelatihan
 * belum punya featured image.
 *
 * @package Fresh_Consultant
 */

$index    = isset( $args['index'] ) ? (int) $args['index'] : 0;
$fallback = array(
	'photo-detail.jpg',
	'thumb-card.jpg',
	'photo-registration.jpg',
);
$thumb_url = FC_URI . '/assets/img/' . $fallback[ $index % count( $fallback ) ];

if ( has_post_thumbnail() ) {
	$thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
}

$metode = get_the_terms( get_the_ID(), 'metode' );
$metode = ( $metode && ! is_wp_error( $metode ) ) ? $metode[0]->name : __( 'Online', 'fresh-consultant' );

$kategori = get_the_terms( get_the_ID(), 'kategori_pelatihan' );
$kategori = ( $kategori && ! is_wp_error( $kategori ) ) ? $kategori[0]->name : '';

$lokasi = get_the_terms( get_the_ID(), 'lokasi' );
$lokasi = ( $lokasi && ! is_wp_error( $lokasi ) ) ? $lokasi[0]->name : '';

$tanggal = get_post_meta( get_the_ID(), '_fc_tanggal', true );
if ( '' === $tanggal ) {
	$tanggal = get_the_date( 'j F Y' );
}
?>

<article class="fc-card reveal">
	<a class="fc-card__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<img src="<?php echo esc_url( $thumb_url ); ?>" alt="" loading="lazy">
		<span class="fc-card__badge"><?php echo esc_html( $metode ); ?></span>
	</a>
	<div class="fc-card__body">
		<h3 class="fc-card__title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a>
		</h3>
		<p class="fc-card__meta">
			<?php echo esc_html( $kategori ); ?>
			<?php if ( $kategori && $lokasi ) : ?> | <?php endif; ?>
			<?php echo esc_html( $lokasi ); ?>
		</p>
		<p class="fc-card__date">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" /><path d="M16 2v4M8 2v4M3 10h18" /></svg>
			<?php echo esc_html( $tanggal ); ?>
		</p>
	</div>
</article>
