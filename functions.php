<?php
/**
 * Fresh Consultant Theme - functions.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Cegah akses langsung ke file ini.
}

define( 'FC_VERSION', '1.0.0' );

/**
 * 1. Pengaturan dasar tema
 */
function fc_theme_setup() {
	add_theme_support( 'title-tag' );          // <title> diatur WordPress
	add_theme_support( 'post-thumbnails' );    // Featured image
	add_theme_support( 'html5', array(
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
	) );

	// Lokasi menu yang bisa diatur dari Appearance > Menus
	register_nav_menus( array(
		'primary' => 'Menu Utama (Header)',
		'footer'  => 'Menu Footer (Navigasi)',
	) );
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * 2. Memuat CSS, font, dan JavaScript
 */
function fc_enqueue_assets() {
	// Font Montserrat (judul) dan Inter (teks)
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap',
		array(),
		null
	);

	// CSS utama tema (style.css)
	wp_enqueue_style( 'fc-style', get_stylesheet_uri(), array( 'fc-google-fonts' ), FC_VERSION );

	// JavaScript utama (menu mobile, animasi, validasi form)
	wp_enqueue_script(
		'fc-main',
		get_theme_file_uri( '/assets/js/main.js' ),
		array(),
		FC_VERSION,
		true // dimuat di bawah halaman (sebelum </body>)
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * 3. Helper: alamat file gambar di assets/images
 *    Pemakaian di template: <img src="<?php echo fc_img( 'logo-biru.png' ); ?>">
 */
function fc_img( $file ) {
	return esc_url( get_theme_file_uri( '/assets/images/' . $file ) );
}

/**
 * 4. Menu cadangan jika menu belum dibuat di Appearance > Menus
 */
function fc_menu_fallback() {
	echo '<ul class="nav-list">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Beranda</a></li>';
	echo '<li><a href="#">Tentang Kami</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/pelatihan' ) ) . '">Pelatihan</a></li>';
	echo '<li><a href="#">Artikel</a></li>';
	echo '<li><a href="#">Aktivitas</a></li>';
	echo '<li><a href="#">Kontak</a></li>';
	echo '</ul>';
}

require_once get_theme_file_path( '/inc/post-types.php' );