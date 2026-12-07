<?php
/**
 * footer.php — Fresh Consultant
 *
 * @package Fresh_Consultant
 */
?>

</main>

<footer class="fc-footer" id="kontak">
	<div class="fc-footer__top">
		<div class="fc-footer__brand">
			<a class="fc-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( FC_URI . '/assets/img/logo-white.png' ); ?>" alt="Fresh Consultant" width="142" height="73">
			</a>
			<strong>PT FRESH GALANG MANDIRI</strong>
			<address>
				No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan,
				Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
			</address>
			<div class="fc-footer__certs">
				<div>
					<span class="fc-footer__certs-label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span>
					<span class="fc-footer__badge">ALPK3 INDONESIA</span>
				</div>
				<div>
					<span class="fc-footer__certs-label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
					<span class="fc-footer__iso-row">
						<span class="fc-footer__badge fc-footer__badge--iso">ISO</span>
						<span class="fc-footer__badge fc-footer__badge--iso">ISO</span>
					</span>
				</div>
			</div>
		</div>

		<div>
			<h3><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h3>
			<nav class="fc-footer__nav" aria-label="<?php esc_attr_e( 'Navigasi footer', 'fresh-consultant' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a>
				<a href="#"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></a>
				<a href="#kontak"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a>
				<a href="#"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></a>
				<a href="#"><?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?></a>
			</nav>
		</div>

		<div>
			<h3><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h3>
			<ul class="fc-footer__help">
				<li>
					<span class="fc-ico" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" /></svg>
					</span>
					<div>
						<strong><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></strong>
						<a href="tel:+622744221986">(0274) 422-1986</a>
					</div>
				</li>
				<li>
					<span class="fc-ico" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2" /><path d="m22 7-10 6L2 7" /></svg>
					</span>
					<div>
						<strong>Email</strong>
						<a href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a>
					</div>
				</li>
			</ul>
		</div>
	</div>

	<div class="fc-footer__bottom">
		<div class="fc-footer__bottom-inner">
			<span>Copyright <?php echo esc_html( date_i18n( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</span>
			<div class="fc-footer__social">
				<a href="#"><span aria-hidden="true">in</span><span class="fc-sr-only">LinkedIn</span></a>
				<a href="#">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" /><circle cx="12" cy="12" r="4" /><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" /></svg>
					<span class="fc-sr-only">Instagram</span>
				</a>
				<a href="#"><span aria-hidden="true">f</span><span class="fc-sr-only">Facebook</span></a>
				<a href="#">
					<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23 12s0-3.85-.49-5.7a2.9 2.9 0 0 0-2.05-2.05C18.6 3.75 12 3.75 12 3.75s-6.6 0-8.46.5A2.9 2.9 0 0 0 1.5 6.3C1 8.15 1 12 1 12s0 3.85.5 5.7a2.9 2.9 0 0 0 2.04 2.05c1.86.5 8.46.5 8.46.5s6.6 0 8.46-.5a2.9 2.9 0 0 0 2.05-2.05C23 15.85 23 12 23 12ZM9.75 15.5v-7L15.5 12l-5.75 3.5Z" /></svg>
					<span class="fc-sr-only">YouTube</span>
				</a>
				<a href="#">
					<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 3c.37 2.07 1.75 3.45 3.9 3.62v3.05a6.6 6.6 0 0 1-3.9-1.27v6.6a5.5 5.5 0 1 1-5.5-5.5c.3 0 .6.03.9.07v3.12a2.4 2.4 0 1 0 1.6 2.26V3h3Z" /></svg>
					<span class="fc-sr-only">TikTok</span>
				</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
