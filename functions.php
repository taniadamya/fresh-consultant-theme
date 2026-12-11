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

/**
 * 5. Penerima form pendaftaran (AJAX)
 *    Data disimpan sebagai entri "Pendaftaran" dan dikirim ke email admin.
 */
function fc_handle_daftar() {
	if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'fc_daftar' ) ) {
		wp_send_json_error( array( 'message' => 'Sesi tidak valid. Muat ulang halaman.' ), 403 );
	}

	$nama       = sanitize_text_field( $_POST['nama'] ?? '' );
	$perusahaan = sanitize_text_field( $_POST['perusahaan'] ?? '' );
	$email      = sanitize_email( $_POST['email'] ?? '' );
	$hp         = sanitize_text_field( $_POST['hp'] ?? '' );
	$judul      = sanitize_text_field( $_POST['judul'] ?? '' );
	$pesan      = sanitize_textarea_field( $_POST['pesan'] ?? '' );

	if ( ! $nama || ! $perusahaan || ! is_email( $email ) || ! $hp || ! $judul || ! $pesan ) {
		wp_send_json_error( array( 'message' => 'Data belum lengkap atau tidak valid.' ), 422 );
	}

	$id = wp_insert_post( array(
		'post_type'    => 'pendaftaran',
		'post_status'  => 'publish',
		'post_title'   => $nama . ' - ' . $judul,
		'post_content' => "Perusahaan: $perusahaan\nEmail: $email\nNo HP: $hp\nPelatihan: $judul\n\nPesan:\n$pesan",
	) );

	if ( is_wp_error( $id ) ) {
		wp_send_json_error( array( 'message' => 'Gagal menyimpan data. Coba lagi.' ), 500 );
	}

	wp_mail( get_option( 'admin_email' ), 'Pendaftaran baru: ' . $judul, "Nama: $nama\nPerusahaan: $perusahaan\nEmail: $email\nHP: $hp\n\n$pesan" );

	wp_send_json_success( array( 'message' => 'Terima kasih! Pendaftaran Anda berhasil dikirim.' ) );
}
add_action( 'wp_ajax_fc_daftar_pelatihan', 'fc_handle_daftar' );
add_action( 'wp_ajax_nopriv_fc_daftar_pelatihan', 'fc_handle_daftar' );

/**
 * 6. Kirim alamat AJAX ke JavaScript
 */
function fc_localize_script() {
	wp_localize_script( 'fc-main', 'fcData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'fc_localize_script', 20 );

require_once get_theme_file_path( '/inc/post-types.php' );

/**
 * 7. Penerima form pendaftaran bertahap (halaman 3)
 */
function fc_handle_bertahap() {
	if ( ! wp_verify_nonce( $_POST['nonce'] ?? '', 'fc_daftar' ) ) {
		wp_send_json_error( array( 'message' => 'Sesi tidak valid. Muat ulang halaman.' ), 403 );
	}

	$judul      = sanitize_text_field( $_POST['judul'] ?? '' );
	$jumlah     = absint( $_POST['jumlah'] ?? 0 );
	$perusahaan = sanitize_text_field( $_POST['perusahaan'] ?? '' );
	$nama       = sanitize_text_field( $_POST['nama'] ?? '' );
	$email      = sanitize_email( $_POST['email'] ?? '' );
	$hp         = sanitize_text_field( $_POST['hp'] ?? '' );
	$pesan      = sanitize_textarea_field( $_POST['pesan'] ?? '' );

	if ( ! $judul || ! $jumlah || ! $perusahaan || ! $nama || ! is_email( $email ) || ! $hp || ! $pesan ) {
		wp_send_json_error( array( 'message' => 'Data belum lengkap atau tidak valid.' ), 422 );
	}

	$id = wp_insert_post( array(
		'post_type'    => 'pendaftaran',
		'post_status'  => 'publish',
		'post_title'   => $nama . ' - ' . $judul,
		'post_content' => "Perusahaan: $perusahaan\nJumlah peserta: $jumlah\nEmail: $email\nNo HP: $hp\nPelatihan: $judul\n\nKebutuhan:\n$pesan",
	) );

	if ( is_wp_error( $id ) ) {
		wp_send_json_error( array( 'message' => 'Gagal menyimpan data. Coba lagi.' ), 500 );
	}

	wp_send_json_success( array( 'message' => 'Terima kasih! Kebutuhan pelatihan Anda berhasil dikirim.' ) );
}
add_action( 'wp_ajax_fc_daftar_bertahap', 'fc_handle_bertahap' );
add_action( 'wp_ajax_nopriv_fc_daftar_bertahap', 'fc_handle_bertahap' );

/**
 * SEMENTARA: data contoh untuk demo grid dan pagination.
 * Jalankan sekali lewat: fresh-consultant.local/?fc_seed=1 (harus login admin).
 * Hapus kode ini setelah dipakai.
 */
function fc_seed_demo() {
	if ( ! isset( $_GET['fc_seed'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( get_option( 'fc_seeded' ) ) {
		wp_die( 'Data contoh sudah pernah dibuat.' );
	}
	set_time_limit( 180 );

	foreach ( array( 'Sertifikasi', 'Non Sertifikasi' ) as $jenis ) {
		for ( $i = 1; $i <= 50; $i++ ) {
			$id = wp_insert_post( array(
				'post_type'   => 'pelatihan',
				'post_status' => 'publish',
				'post_title'  => 'Pelatihan Ahli K3 Umum',
			) );
			if ( $id && ! is_wp_error( $id ) ) {
				wp_set_object_terms( $id, $jenis, 'jenis-pelatihan' );
				wp_set_object_terms( $id, 'K3 & Safety', 'kategori-pelatihan' );
				wp_set_object_terms( $id, 'Online', 'metode-pelatihan' );
				wp_set_object_terms( $id, 'Yogyakarta', 'lokasi-pelatihan' );
			}
		}
	}
	update_option( 'fc_seeded', 1 );
	wp_die( 'Selesai: 100 data contoh dibuat. <a href="' . esc_url( home_url( '/' ) ) . '">Lihat Beranda</a>' );
}
add_action( 'init', 'fc_seed_demo', 99 );