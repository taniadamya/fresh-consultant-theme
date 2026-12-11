<?php
/**
 * Custom Post Type "Pelatihan", "Pendaftaran", dan taksonominya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_register_pelatihan() {

	register_post_type( 'pelatihan', array(
		'labels' => array(
			'name'          => 'Pelatihan',
			'singular_name' => 'Pelatihan',
			'add_new_item'  => 'Tambah Pelatihan',
			'edit_item'     => 'Edit Pelatihan',
			'menu_name'     => 'Pelatihan',
		),
		'public'       => true,
		'has_archive'  => 'pelatihan',
		'rewrite'      => array( 'slug' => 'pelatihan' ),
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
	) );

	// Kategori (K3 & Safety, dst.)
	register_taxonomy( 'kategori-pelatihan', 'pelatihan', array(
		'labels'       => array( 'name' => 'Kategori', 'singular_name' => 'Kategori' ),
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'kategori-pelatihan' ),
		'show_in_rest' => true,
	) );

	// Jenis (Sertifikasi / Non Sertifikasi)
	register_taxonomy( 'jenis-pelatihan', 'pelatihan', array(
		'labels'       => array( 'name' => 'Jenis', 'singular_name' => 'Jenis' ),
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'jenis-pelatihan' ),
		'show_in_rest' => true,
	) );

	// Metode (Online / Offline / Hybrid)
	register_taxonomy( 'metode-pelatihan', 'pelatihan', array(
		'labels'       => array( 'name' => 'Metode', 'singular_name' => 'Metode' ),
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'metode-pelatihan' ),
		'show_in_rest' => true,
	) );

	// Lokasi (Yogyakarta, dst.)
	register_taxonomy( 'lokasi-pelatihan', 'pelatihan', array(
		'labels'       => array( 'name' => 'Lokasi', 'singular_name' => 'Lokasi' ),
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'lokasi-pelatihan' ),
		'show_in_rest' => true,
	) );

	// Menyimpan data pendaftar (hanya terlihat di dashboard)
	register_post_type( 'pendaftaran', array(
		'labels'    => array( 'name' => 'Pendaftaran', 'singular_name' => 'Pendaftaran' ),
		'public'    => false,
		'show_ui'   => true,
		'menu_icon' => 'dashicons-clipboard',
		'supports'  => array( 'title', 'editor' ),
	) );
}
add_action( 'init', 'fc_register_pelatihan' );