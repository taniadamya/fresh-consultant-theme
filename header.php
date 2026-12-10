<?php
/**
 * Header tema Fresh Consultant
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
	<div class="container header-inner">

		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo fc_img( 'logo-biru.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="logo-biru">
			<img src="<?php echo fc_img( 'logo-putih.png' ); ?>" alt="" class="logo-putih">
		</a>

		<button class="nav-toggle" id="nav-toggle" aria-label="Buka menu" aria-expanded="false">
			<span></span><span></span><span></span>
		</button>

		<nav class="main-nav" id="main-nav" aria-label="Menu utama">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-list',
				'fallback_cb'    => 'fc_menu_fallback',
			) );
			?>
		</nav>

		<div class="header-actions">
			<button class="icon-btn" aria-label="Cari">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
			</button>
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/kontak' ) ); ?>">Hubungi Kami</a>
		</div>

	</div>
</header>

<main id="main">