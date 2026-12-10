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
		</div>

		<aside class="detail-sidebar" id="form-daftar">
			<div class="form-card">
				<p>Form pendaftaran menyusul.</p>
			</div>
		</aside>
	</div>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>