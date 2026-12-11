<?php get_header(); ?>

<?php
$paged_s = max( 1, isset( $_GET['ps'] ) ? absint( $_GET['ps'] ) : 1 );
$paged_n = max( 1, isset( $_GET['pn'] ) ? absint( $_GET['pn'] ) : 1 );
$cari    = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
$kat_get = isset( $_GET['kategori'] ) ? sanitize_title( $_GET['kategori'] ) : '';
$urut    = isset( $_GET['urutkan'] ) ? sanitize_key( $_GET['urutkan'] ) : 'terbaru';
$kat_all = get_terms( array( 'taxonomy' => 'kategori-pelatihan', 'hide_empty' => false ) );
$base    = get_post_type_archive_link( 'pelatihan' );
?>

<!-- HERO -->
<section class="archive-hero" style="background-image:url('<?php echo fc_img( 'hero-pelatihan.jpg' ); ?>')">
	<div class="container">
		<p class="archive-sub">Program Pelatihan</p>
		<h1>Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
	</div>
</section>

<!-- PENCARIAN + FILTER -->
<section class="archive-search">
	<div class="container">
		<form class="search-form" method="get" action="<?php echo esc_url( $base ); ?>">
			<div class="search-row">
				<div class="search-input">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
					<input type="text" name="s" placeholder="Cari pelatihan atau kompetensi..." value="<?php echo esc_attr( $cari ); ?>">
				</div>
				<button type="submit" class="btn btn-primary">Cari Pelatihan</button>
			</div>

			<div class="filter-row">
				<select name="kategori" onchange="this.form.submit()">
					<option value="">Kategori</option>
					<?php foreach ( $kat_all as $k ) : ?>
						<option value="<?php echo esc_attr( $k->slug ); ?>" <?php selected( $kat_get, $k->slug ); ?>><?php echo esc_html( $k->name ); ?></option>
					<?php endforeach; ?>
				</select>
				<select name="urutkan" onchange="this.form.submit()">
					<option value="terbaru" <?php selected( $urut, 'terbaru' ); ?>>Urutkan: Terbaru</option>
					<option value="terlama" <?php selected( $urut, 'terlama' ); ?>>Urutkan: Terlama</option>
					<option value="judul" <?php selected( $urut, 'judul' ); ?>>Urutkan: Judul A-Z</option>
				</select>
			</div>
		</form>
	</div>
</section>

<?php
$jenis_list = array(
	'sertifikasi'     => array( 'label' => 'Sertifikasi', 'param' => 'ps', 'page' => $paged_s ),
	'non-sertifikasi' => array( 'label' => 'Non Sertifikasi', 'param' => 'pn', 'page' => $paged_n ),
);
$i = 0;
foreach ( $jenis_list as $slug => $j ) :
	$i++;
	$tax = array( array( 'taxonomy' => 'jenis-pelatihan', 'field' => 'slug', 'terms' => $slug ) );
	if ( $kat_get ) {
		$tax[] = array( 'taxonomy' => 'kategori-pelatihan', 'field' => 'slug', 'terms' => $kat_get );
	}
	$args = array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 12,
		'paged'          => $j['page'],
		's'              => $cari,
		'tax_query'      => $tax,
		'orderby'        => ( 'judul' === $urut ) ? 'title' : 'date',
		'order'          => ( 'terlama' === $urut || 'judul' === $urut ) ? 'ASC' : 'DESC',
	);
	$q = new WP_Query( $args );
?>
<section class="archive-section <?php echo $i % 2 ? '' : 'alt'; ?>">
	<div class="container">
		<h2><?php echo esc_html( $j['label'] ); ?></h2>

		<?php if ( $q->have_posts() ) : ?>
			<div class="card-grid">
				<?php while ( $q->have_posts() ) : $q->the_post();
					get_template_part( 'template-parts/card', 'pelatihan' );
				endwhile; ?>
			</div>

			<?php
			$total = $q->max_num_pages;
			if ( $total > 1 ) :
				$qs = $_GET;
			?>
				<nav class="pagination" aria-label="Halaman">
					<?php
					$prev = max( 1, $j['page'] - 1 );
					$next = min( $total, $j['page'] + 1 );
					$link = function ( $n ) use ( $qs, $j, $base ) {
						$qs[ $j['param'] ] = $n;
						return esc_url( add_query_arg( $qs, $base ) );
					};
					?>
					<a class="pg pg-arrow" href="<?php echo $link( $prev ); ?>" aria-label="Sebelumnya">&lsaquo;</a>
					<?php for ( $n = 1; $n <= $total; $n++ ) : ?>
						<a class="pg <?php echo $n === $j['page'] ? 'current' : ''; ?>" href="<?php echo $link( $n ); ?>"><?php echo $n; ?></a>
					<?php endfor; ?>
					<a class="pg pg-arrow" href="<?php echo $link( $next ); ?>" aria-label="Berikutnya">&rsaquo;</a>
				</nav>
			<?php endif; ?>

		<?php else : ?>
			<p class="empty-msg">Belum ada pelatihan di kategori ini.</p>
		<?php endif; wp_reset_postdata(); ?>
	</div>
</section>
<?php endforeach; ?>

<?php get_footer(); ?>