<?php
/** Site header. */
$header_class = ( is_front_page() || is_home() ) ? 'fc-header' : 'fc-header fc-header--solid';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="<?php echo esc_attr( $header_class ); ?>">
	<div class="fc-container fc-nav">
		<?php fresh_consultant_footer_logo(); ?>
		<nav aria-label="<?php esc_attr_e( 'Navigasi utama', 'fresh-consultant' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container' => false,
				'menu_class' => 'fc-menu',
				'fallback_cb' => function() {
					echo '<ul class="fc-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">Beranda</a></li><li><a href="' . esc_url( home_url( '/tentang-kami/' ) ) . '">Tentang Kami</a></li><li><a href="' . esc_url( get_post_type_archive_link( 'fc_training' ) ) . '">Pelatihan</a></li><li><a href="' . esc_url( home_url( '/artikel/' ) ) . '">Artikel</a></li><li><a href="' . esc_url( home_url( '/aktivitas/' ) ) . '">Aktivitas</a></li><li><a href="' . esc_url( home_url( '/kontak/' ) ) . '">Kontak</a></li></ul>';
				},
			) );
			?>
		</nav>
		<div class="fc-nav__actions">
			<button class="fc-search-toggle" type="button" aria-label="<?php esc_attr_e( 'Buka pencarian', 'fresh-consultant' ); ?>" aria-expanded="false"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16 16 5 5"/></svg></button>
			<a class="fc-button" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
			<button class="fc-menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Buka menu', 'fresh-consultant' ); ?>" aria-expanded="false"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
		</div>
		<div class="fc-search-panel" aria-hidden="true">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label class="screen-reader-text" for="fc-search"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label><input class="fc-input" id="fc-search" type="search" name="s" placeholder="Cari pelatihan atau kompetensi…"><button class="fc-button" type="submit"><?php esc_html_e( 'Cari', 'fresh-consultant' ); ?></button></form>
		</div>
	</div>
</header>
