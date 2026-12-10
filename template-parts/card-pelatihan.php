<?php
/**
 * Kartu pelatihan (dipakai ulang)
 */
$kat   = get_the_terms( get_the_ID(), 'kategori-pelatihan' );
$nama  = ( $kat && ! is_wp_error( $kat ) ) ? $kat[0]->name : 'K3 & Safety';
?>
<a href="<?php the_permalink(); ?>" class="card-pelatihan">
	<div class="card-thumb">
		<span class="card-badge">Online</span>
		<?php if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'medium' );
		} else { ?>
			<img src="<?php echo fc_img( 'thumb-pelatihan.png' ); ?>" alt="">
		<?php } ?>
	</div>
	<div class="card-body">
		<h3><?php the_title(); ?></h3>
		<p class="card-meta"><?php echo esc_html( $nama ); ?> <span>|</span> Yogyakarta</p>
		<p class="card-date">12 September 2026</p>
	</div>
</a>