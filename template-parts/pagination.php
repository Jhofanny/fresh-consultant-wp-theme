<?php
/**
 * template-parts/pagination.php — pagination satu seksi listing.
 *
 * $args['query'] : WP_Query seksi tersebut.
 * $args['param'] : nama param GET halaman (mis. 'pg_sert' / 'pg_non').
 * Semua param GET lain dipertahankan, jadi dua pagination di satu
 * halaman tidak saling menimpa.
 *
 * @package Fresh_Consultant
 */

$query = isset( $args['query'] ) ? $args['query'] : null;
$param = isset( $args['param'] ) ? $args['param'] : 'paged';

if ( ! $query || $query->max_num_pages <= 1 ) {
	return;
}

$current = max( 1, (int) $query->get( 'paged' ) );
$total   = (int) $query->max_num_pages;

/**
 * URL halaman $page dengan mempertahankan semua param GET saat ini.
 * (fungsi fc_page_url ada di functions.php)
 */

// Jendela nomor halaman: tampilkan maksimal 5 nomor di sekitar halaman aktif.
$start = max( 1, min( $current - 2, $total - 4 ) );
$end   = min( $total, $start + 4 );
?>

<nav class="fc-pagination" aria-label="<?php esc_attr_e( 'Navigasi halaman', 'fresh-consultant' ); ?>">
	<?php if ( $current > 1 ) : ?>
		<a class="fc-pagination__arrow" href="<?php echo esc_url( fc_page_url( $param, $current - 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Halaman sebelumnya', 'fresh-consultant' ); ?>">&lsaquo;</a>
	<?php else : ?>
		<span class="fc-pagination__arrow fc-pagination__arrow--disabled" aria-hidden="true">&lsaquo;</span>
	<?php endif; ?>

	<?php for ( $i = $start; $i <= $end; $i++ ) : ?>
		<?php if ( $i === $current ) : ?>
			<span class="fc-pagination__num fc-pagination__num--current" aria-current="page"><?php echo esc_html( $i ); ?></span>
		<?php else : ?>
			<a class="fc-pagination__num" href="<?php echo esc_url( fc_page_url( $param, $i ) ); ?>"><?php echo esc_html( $i ); ?></a>
		<?php endif; ?>
	<?php endfor; ?>

	<?php if ( $current < $total ) : ?>
		<a class="fc-pagination__arrow" href="<?php echo esc_url( fc_page_url( $param, $current + 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Halaman berikutnya', 'fresh-consultant' ); ?>">&rsaquo;</a>
	<?php else : ?>
		<span class="fc-pagination__arrow fc-pagination__arrow--disabled" aria-hidden="true">&rsaquo;</span>
	<?php endif; ?>
</nav>
