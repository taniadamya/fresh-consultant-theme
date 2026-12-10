<?php
/**
 * Custom Post Type "Pelatihan" dan taksonominya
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
}
add_action( 'init', 'fc_register_pelatihan' );