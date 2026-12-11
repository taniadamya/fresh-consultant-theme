<?php
/**
 * Kartu pelatihan (dipakai ulang di halaman detail dan daftar)
 */
$kat  = get_the_terms( get_the_ID(), 'kategori-pelatihan' );
$nama = ( $kat && ! is_wp_error( $kat ) ) ? $kat[0]->name : 'K3 & Safety';
?>
<a href="<?php the_permalink(); ?>" class="card-pelatihan">
	<span class="card-badge">Online</span>

	<div class="card-thumb">
		<?php if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'medium' );
		} else { ?>
			<img src="<?php echo fc_img( 'thumb-pelatihan.png' ); ?>" alt="">
		<?php } ?>
	</div>

	<div class="card-body">
		<h3><?php the_title(); ?></h3>
		<p class="card-meta"><?php echo esc_html( $nama ); ?> <span class="sep"></span> Yogyakarta</p>
		<p class="card-date">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
			12 September 2026
		</p>
	</div>
</a>