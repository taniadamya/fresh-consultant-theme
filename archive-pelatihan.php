<?php get_header(); ?>

<!-- HERO -->
<section class="archive-hero">
	<div class="container">
		<p class="archive-sub">Program Pelatihan</p>
		<h1>Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
	</div>
</section>

<!-- PENCARIAN -->
<section class="archive-search">
	<div class="container">
		<form class="search-row" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">
			<input type="text" name="s" placeholder="Cari pelatihan atau kompetensi..." value="<?php echo esc_attr( get_search_query() ); ?>">
			<input type="hidden" name="post_type" value="pelatihan">
			<button type="submit" class="btn btn-primary">Cari Pelatihan</button>
		</form>
	</div>
</section>

<?php
$jenis_list = array(
	'sertifikasi'     => 'Sertifikasi',
	'non-sertifikasi' => 'Non Sertifikasi',
);
$i = 0;
foreach ( $jenis_list as $slug => $label ) :
	$i++;
	$q = new WP_Query( array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 12,
		's'              => get_search_query(),
		'tax_query'      => array( array(
			'taxonomy' => 'jenis-pelatihan',
			'field'    => 'slug',
			'terms'    => $slug,
		) ),
	) );
?>
<section class="archive-section <?php echo $i % 2 ? '' : 'alt'; ?>">
	<div class="container">
		<h2><?php echo esc_html( $label ); ?></h2>
		<?php if ( $q->have_posts() ) : ?>
			<div class="card-grid">
				<?php while ( $q->have_posts() ) : $q->the_post();
					get_template_part( 'template-parts/card', 'pelatihan' );
				endwhile; ?>
			</div>
		<?php else : ?>
			<p class="empty-msg">Belum ada pelatihan di kategori ini.</p>
		<?php endif; wp_reset_postdata(); ?>
	</div>
</section>
<?php endforeach; ?>

<?php get_footer(); ?>