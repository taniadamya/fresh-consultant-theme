<?php get_header(); ?>

<?php
$paged_s = max( 1, isset( $_GET['ps'] ) ? absint( $_GET['ps'] ) : 1 );
$paged_n = max( 1, isset( $_GET['pn'] ) ? absint( $_GET['pn'] ) : 1 );
$cari    = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
$urut    = isset( $_GET['urutkan'] ) ? sanitize_key( $_GET['urutkan'] ) : '';
$base    = get_post_type_archive_link( 'pelatihan' );

// Filter taksonomi: parameter URL => taksonomi + label
$filters = array(
	'kategori'    => array( 'tax' => 'kategori-pelatihan', 'label' => 'Kategori' ),
	'metode'      => array( 'tax' => 'metode-pelatihan',   'label' => 'Metode' ),
	'sertifikasi' => array( 'tax' => 'jenis-pelatihan',    'label' => 'Sertifikasi' ),
	'lokasi'      => array( 'tax' => 'lokasi-pelatihan',   'label' => 'Lokasi' ),
);
$pilih = array();
foreach ( $filters as $param => $f ) {
	$pilih[ $param ] = isset( $_GET[ $param ] ) ? sanitize_title( $_GET[ $param ] ) : '';
}
?>

<!-- HERO -->
<?php
$hero = 'hero-pelatihan.jpg';
foreach ( array( 'jpg', 'jpeg', 'png', 'webp' ) as $ext ) {
	if ( file_exists( get_theme_file_path( '/assets/images/hero-pelatihan.' . $ext ) ) ) {
		$hero = 'hero-pelatihan.' . $ext;
		break;
	}
}
?>
<section class="archive-hero" style="background-image:url('<?php echo fc_img( $hero ); ?>')">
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
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
					<input type="text" name="s" placeholder="Cari pelatihan atau kompetensi..." value="<?php echo esc_attr( $cari ); ?>">
				</div>
				<button type="submit" class="btn btn-primary">Cari Pelatihan</button>
			</div>

			<div class="filter-row">
				<?php foreach ( $filters as $param => $f ) :
					$terms = get_terms( array( 'taxonomy' => $f['tax'], 'hide_empty' => false ) );
					if ( is_wp_error( $terms ) ) {
						$terms = array();
					}
				?>
					<div class="filter-pill">
						<select name="<?php echo esc_attr( $param ); ?>" onchange="this.form.submit()" aria-label="<?php echo esc_attr( $f['label'] ); ?>">
							<option value=""><?php echo esc_html( $f['label'] ); ?></option>
							<?php foreach ( $terms as $t ) : ?>
								<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( $pilih[ $param ], $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				<?php endforeach; ?>

				<div class="filter-pill">
					<select name="urutkan" onchange="this.form.submit()" aria-label="Urutkan">
						<option value="">Urutkan</option>
						<option value="terbaru" <?php selected( $urut, 'terbaru' ); ?>>Terbaru</option>
						<option value="terlama" <?php selected( $urut, 'terlama' ); ?>>Terlama</option>
						<option value="judul" <?php selected( $urut, 'judul' ); ?>>Judul A-Z</option>
					</select>
				</div>
			</div>
		</form>
	</div>
</section>

<?php
$jenis_list = array(
	'sertifikasi'     => array( 'label' => 'Sertifikasi',     'param' => 'ps', 'page' => $paged_s ),
	'non-sertifikasi' => array( 'label' => 'Non Sertifikasi', 'param' => 'pn', 'page' => $paged_n ),
);
$i = 0;
foreach ( $jenis_list as $slug => $j ) :
	$i++;

	// Filter Sertifikasi: sembunyikan bagian yang tidak dipilih
	if ( $pilih['sertifikasi'] && $pilih['sertifikasi'] !== $slug ) {
		continue;
	}

	$tax = array(
		'relation' => 'AND',
		array( 'taxonomy' => 'jenis-pelatihan', 'field' => 'slug', 'terms' => $slug ),
	);
	foreach ( $filters as $param => $f ) {
		if ( $pilih[ $param ] && 'sertifikasi' !== $param ) {
			$tax[] = array( 'taxonomy' => $f['tax'], 'field' => 'slug', 'terms' => $pilih[ $param ] );
		}
	}

	$q = new WP_Query( array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 12,
		'paged'          => $j['page'],
		's'              => $cari,
		'tax_query'      => $tax,
		'orderby'        => ( 'judul' === $urut ) ? 'title' : 'date',
		'order'          => ( 'terlama' === $urut || 'judul' === $urut ) ? 'ASC' : 'DESC',
	) );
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
				$qs   = $_GET;
				$prev = max( 1, $j['page'] - 1 );
				$next = min( $total, $j['page'] + 1 );
				$link = function ( $n ) use ( $qs, $j, $base ) {
					$qs[ $j['param'] ] = $n;
					return esc_url( add_query_arg( $qs, $base ) );
				};
			?>
				<nav class="pagination" aria-label="Halaman">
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