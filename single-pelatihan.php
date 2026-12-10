<?php get_header(); ?>

<?php while ( have_posts() ) : the_post();
	$kategori = get_the_terms( get_the_ID(), 'kategori-pelatihan' );
	$nama_kat = ( $kategori && ! is_wp_error( $kategori ) ) ? $kategori[0]->name : 'K3 & Safety';
?>

<!-- HERO -->
<section class="detail-hero">
	<div class="container detail-hero-inner">
		<div class="detail-hero-text">
			<h1><?php the_title(); ?></h1>
			<div class="detail-badge">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
				Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)
			</div>
			<a href="#form-daftar" class="btn btn-primary">Daftar Pelatihan Sekarang</a>
		</div>
		<div class="detail-hero-img">
			<?php if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large' );
			} else { ?>
				<img src="<?php echo fc_img( 'thumb-pelatihan.png' ); ?>" alt="<?php the_title_attribute(); ?>">
			<?php } ?>
		</div>
	</div>
</section>

<!-- BAR INFO -->
<section class="detail-info">
	<div class="container info-items">
		<div><strong>2 - 4 September 2026</strong></div>
		<div><strong>Tatap Muka (Offline)</strong></div>
		<div><strong><?php echo esc_html( $nama_kat ); ?> | Yogyakarta</strong></div>
	</div>
</section>

<!-- ISI -->
<section class="detail-body">
	<div class="container detail-layout">

		<div class="detail-content">

			<h2>Tentang Pelatihan</h2>
			<?php the_content(); ?>

			<h2>Modul yang Dipelajari</h2>
			<?php
			$modul = array(
				'Kelompok Dasar' => array(
					'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
				),
				'Kelompok Inti' => array(
					'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
					'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
					'Prinsip Penerapan Faktor Jatuh (1JP)',
					'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
					'Teori dan Praktek Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
				),
				'Kelompok Penunjang' => array(
					'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
				),
			);
			foreach ( $modul as $judul => $items ) : ?>
				<details class="accordion" open>
					<summary><?php echo esc_html( $judul ); ?></summary>
					<ul class="check-list">
						<?php foreach ( $items as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</details>
			<?php endforeach; ?>

			<?php
			$bagian = array(
				'Persyaratan Peserta' => array(
					'Berpendidikan sekurang-kurangnya berpendidikan SD',
					'Berbadan sehat',
					'Berkelakuan baik',
					'Bekerja penuh di instansi yang bersangkutan',
				),
				'Fasilitas' => array(
					'Training Kit', 'Handout', 'Sertifikat', '1x Makan Siang & 2x Coffee Break', 'Souvenir',
				),
				'Training Method' => array(
					'Pre Test', 'Presentation', 'Discussion', 'Case Study', 'Post Test', 'Evaluation',
				),
			);
			foreach ( $bagian as $judul => $items ) : ?>
				<h2><?php echo esc_html( $judul ); ?></h2>
				<ul class="check-list check-box">
					<?php foreach ( $items as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>

			<h2>Jadwal Pelatihan Tersedia</h2>
			<table class="jadwal-table">
				<thead>
					<tr><th>Tanggal</th><th>Tempat</th><th>Kota</th></tr>
				</thead>
				<tbody>
					<tr><td>12 – 16 Agustus 2026</td><td>-</td><td>Yogyakarta</td></tr>
				</tbody>
			</table>

		</div>

		<aside class="detail-sidebar" id="form-daftar">
			<div class="form-card">
				<form class="fc-form" id="form-pendaftaran" novalidate>
					<input type="hidden" name="action" value="fc_daftar_pelatihan">
					<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'fc_daftar' ) ); ?>">

					<div class="field">
						<label for="nama">Nama Lengkap <span>*</span></label>
						<input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required>
						<small class="error-msg"></small>
					</div>

					<div class="field">
						<label for="perusahaan">Nama Perusahaan <span>*</span></label>
						<input type="text" id="perusahaan" name="perusahaan" placeholder="Masukkan nama perusahaan" required>
						<small class="error-msg"></small>
					</div>

					<div class="field">
						<label for="email">Email <span>*</span></label>
						<input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
						<small class="error-msg"></small>
					</div>

					<div class="field">
						<label for="hp">No Hp <span>*</span></label>
						<input type="tel" id="hp" name="hp" placeholder="Masukkan nomor HP Anda" required>
						<small class="error-msg"></small>
					</div>

					<div class="field">
						<label for="judul">Judul Pelatihan <span>*</span></label>
						<input type="text" id="judul" name="judul" value="<?php echo esc_attr( get_the_title() ); ?>" required>
						<small class="error-msg"></small>
					</div>

					<div class="field">
						<label for="pesan">Pesan <span>*</span></label>
						<textarea id="pesan" name="pesan" rows="3" placeholder="Tulis pesan Anda" required></textarea>
						<small class="error-msg"></small>
					</div>

					<button type="submit" class="btn btn-primary btn-block">Daftar Pelatihan Sekarang</button>
				</form>
			</div>
		</aside>

	</div>
</section>

<!-- PELATIHAN LAIN -->
<section class="related">
	<div class="container">
		<h2>Pelatihan yang Mungkin Anda Butuhkan</h2>
		<div class="card-grid">
			<?php
			$lain = new WP_Query( array(
				'post_type'      => 'pelatihan',
				'posts_per_page' => 3,
				'post__not_in'   => array( get_the_ID() ),
			) );
			while ( $lain->have_posts() ) : $lain->the_post();
				get_template_part( 'template-parts/card', 'pelatihan' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>