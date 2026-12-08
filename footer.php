<?php /** Site footer. */ ?>
<footer class="fc-footer">
	<div class="fc-container">
		<div class="fc-footer__grid">
			<div>
				<?php fresh_consultant_footer_logo(); ?>
				<strong>PT FRESH GALANG MANDIRI</strong>
				<address>No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</address>
				<p>Terdaftar di <strong> ALPK3 Indonesia </strong> &nbsp; · &nbsp; Tersertifikasi ISO 9001 &amp; ISO 45001</p>
			</div>
			<div><h3>Navigasi</h3><ul><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li><li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>">Tentang Kami</a></li><li><a href="<?php echo esc_url( get_post_type_archive_link( 'fc_training' ) ); ?>">Pelatihan</a></li><li><a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>">Artikel</a></li><li><a href="<?php echo esc_url( home_url( '/aktivitas/' ) ); ?>">Aktivitas</a></li></ul></div>
			<div><h3>Butuh bantuan?</h3><div class="fc-footer__contact"><a href="tel:+622744221986"><span class="fc-footer__icon">☎</span><span>Kontak<br><strong>(0274) 422-1986</strong></span></a><a href="mailto:fresh_consultant@yahoo.com"><span class="fc-footer__icon">✉</span><span>Email<br><strong>fresh_consultant@yahoo.com</strong></span></a></div></div>
		</div>
		<div class="fc-footer__bottom"><span>Copyright <?php echo esc_html( wp_date( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</span><div class="fc-socials" aria-label="Media sosial"><a href="#" aria-label="LinkedIn">in</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="Facebook">f</a><a href="#" aria-label="YouTube">▶</a><a href="#" aria-label="TikTok">♪</a></div></div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
