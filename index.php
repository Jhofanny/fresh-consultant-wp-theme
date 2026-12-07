<?php
/**
 * index.php — fallback loop sederhana (dipakai bila tidak ada template
 * yang lebih spesifik).
 *
 * @package Fresh_Consultant
 */

get_header();
?>

<div class="fc-wrap" style="padding-top:48px;padding-bottom:64px;">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h1><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ); ?></a></h1>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; ?>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Belum ada konten.', 'fresh-consultant' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
