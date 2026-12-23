<?php

defined( 'ABSPATH' ) || exit;

$phone        = sr_option( 'sr_phone', '+94 77 761 5974' );
$whatsapp_raw = preg_replace( '/[^0-9]/', '', sr_option( 'sr_whatsapp', '+94777615974' ) );
$contact_url  = sr_get_page_url_by_template( 'page-templates/page-contact.php', home_url( '/contact/' ) );
$about_url    = sr_get_page_url_by_template( 'page-templates/page-about.php', home_url( '/about-us/' ) );
$insp_url     = sr_get_page_url_by_template( 'page-templates/page-inspirations.php', home_url( '/inspirations/' ) );
$promise_url  = sr_get_page_url_by_template( 'page-templates/page-our-promise.php', home_url( '/our-promise/' ) );
$gallery_url  = sr_get_page_url_by_template( 'page-templates/page-gallery.php', home_url( '/gallery/' ) );
$has_dark_top = is_front_page() || is_page();

$logo_light   = sr_option( 'sr_logo_light_url', '' );
$logo_dark    = sr_option( 'sr_logo_dark_url', '' );
$has_dual_img = ! empty( $logo_light ) && ! empty( $logo_dark );
$single_logo  = ! empty( $logo_light ) ? $logo_light : $logo_dark;
$site_name    = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Sander Reisen Sri Lanka';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#9E0B0F">
	<?php wp_head(); ?>
</head>
<body <?php body_class( $has_dark_top ? 'sr-has-hero' : 'sr-inner-page' ); ?>>
<?php wp_body_open(); ?>

<header id="srHeader" class="sr-navbar navbar navbar-expand-xl fixed-top <?php echo $has_dark_top ? 'sr-navbar-transparent' : 'sr-navbar-solid'; ?>">
	<div class="container-xxl px-3 px-lg-4">
		
		<a class="navbar-brand sr-brand d-flex align-items-center gap-2 <?php echo $has_dual_img ? 'sr-brand-dual' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $has_dual_img ) : ?>
				<img src="<?php echo esc_url( $logo_light ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" class="sr-logo-img sr-logo-light" decoding="async">
				<img src="<?php echo esc_url( $logo_dark ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" class="sr-logo-img sr-logo-dark" decoding="async">
			<?php elseif ( ! empty( $single_logo ) ) : ?>
				<img src="<?php echo esc_url( $single_logo ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" class="sr-logo-img" decoding="async">
			<?php elseif ( has_custom_logo() ) : ?>
				<span class="sr-custom-logo-wrap"><?php the_custom_logo(); ?></span>
			<?php else : ?>
				<span class="sr-brand-text">
					<span class="sr-brand-main">Sander</span>
					<span class="sr-brand-sub">Reisen Sri Lanka</span>
				</span>
			<?php endif; ?>
		</a>

		
		<div class="d-flex align-items-center gap-2 d-xl-none">
			<button class="navbar-toggler sr-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#srMobileNav" aria-controls="srMobileNav" aria-label="Toggle navigation">
				<i class="bi bi-list fs-4"></i>
			</button>
		</div>

		
		<div class="collapse navbar-collapse justify-content-between" id="srDesktopNav">
			<nav class="mx-auto" aria-label="Primary Navigation">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'navbar-nav sr-nav-pill gap-1',
						'fallback_cb'    => false,
					) );
				} else {
					?>
					<ul class="navbar-nav sr-nav-pill gap-1">
						<li class="nav-item">
							<a class="nav-link <?php echo is_front_page() ? 'active' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-en="Home" data-de="Startseite">Home</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <?php echo is_page_template( 'page-templates/page-about.php' ) ? 'active' : ''; ?>" href="<?php echo esc_url( $about_url ); ?>" data-en="About Us" data-de="Über Uns">About Us</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <?php echo is_page_template( 'page-templates/page-inspirations.php' ) ? 'active' : ''; ?>" href="<?php echo esc_url( $insp_url ); ?>" data-en="Inspirations" data-de="Inspirationen">Inspirations</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <?php echo is_page_template( 'page-templates/page-our-promise.php' ) ? 'active' : ''; ?>" href="<?php echo esc_url( $promise_url ); ?>" data-en="Our Promise" data-de="Qualität">Our Promise</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <?php echo is_page_template( 'page-templates/page-gallery.php' ) ? 'active' : ''; ?>" href="<?php echo esc_url( $gallery_url ); ?>" data-en="Gallery" data-de="Galerie">Gallery</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <?php echo is_page_template( 'page-templates/page-contact.php' ) ? 'active' : ''; ?>" href="<?php echo esc_url( $contact_url ); ?>" data-en="Contact" data-de="Kontakt">Contact</a>
						</li>
					</ul>
					<?php
				}
				?>
			</nav>

			
			<div class="d-flex align-items-center gap-2">
				<a href="<?php echo esc_url( $contact_url ); ?>#dream-builder" class="sr-btn sr-btn-primary">
					<span data-en="Plan My Trip" data-de="Reise planen">Plan My Trip</span>
					<i class="bi bi-arrow-up-right"></i>
				</a>
			</div>
		</div>
	</div>
</header>

<div class="offcanvas offcanvas-end sr-offcanvas" tabindex="-1" id="srMobileNav" aria-labelledby="srMobileNavLabel">
	<div class="offcanvas-header border-bottom">
		<div id="srMobileNavLabel">
			<?php if ( ! empty( $logo_dark ) ) : ?>
				<img src="<?php echo esc_url( $logo_dark ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" class="sr-logo-img" decoding="async">
			<?php elseif ( ! empty( $logo_light ) ) : ?>
				<img src="<?php echo esc_url( $logo_light ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" class="sr-logo-img" decoding="async">
			<?php else : ?>
				<div class="sr-brand-text text-dark">
					<span class="sr-brand-main text-sr-red">Sander</span>
					<span class="sr-brand-sub text-muted">Reisen Sri Lanka</span>
				</div>
			<?php endif; ?>
		</div>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
	</div>
	<div class="offcanvas-body d-flex flex-column justify-content-between">
		<ul class="nav flex-column gap-2 sr-mobile-links">
			<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-en="Home" data-de="Startseite">Home</a></li>
			<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( $about_url ); ?>" data-en="About Us" data-de="Über Uns">About Us</a></li>
			<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( $insp_url ); ?>" data-en="Inspirations" data-de="Inspirationen">Inspirations</a></li>
			<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( $promise_url ); ?>" data-en="Our Promise" data-de="Qualitätsversprechen">Our Promise</a></li>
			<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( $gallery_url ); ?>" data-en="Gallery" data-de="Galerie">Gallery</a></li>
			<li class="nav-item"><a class="nav-link" href="<?php echo esc_url( $contact_url ); ?>" data-en="Contact" data-de="Kontakt">Contact</a></li>
		</ul>
		<div class="pt-4 border-top d-grid gap-2">
			<a href="<?php echo esc_url( $contact_url ); ?>#dream-builder" class="sr-btn sr-btn-primary w-100">
				<span data-en="Plan My Trip" data-de="Reise planen">Plan My Trip</span>
				<i class="bi bi-arrow-up-right"></i>
			</a>
			<a href="https://wa.me/<?php echo esc_attr( $whatsapp_raw ); ?>" target="_blank" rel="noopener noreferrer" class="sr-btn sr-btn-outline-red w-100">
				<i class="bi bi-whatsapp"></i> <?php echo esc_html( $phone ); ?>
			</a>
		</div>
	</div>
</div>

<main id="main-content">
