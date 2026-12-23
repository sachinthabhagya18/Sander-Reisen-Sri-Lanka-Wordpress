<?php
defined( 'ABSPATH' ) || exit;

$phone        = sr_option( 'sr_phone', '+94 77 761 5974' );
$whatsapp_raw = preg_replace( '/[^0-9]/', '', sr_option( 'sr_whatsapp', '+94777615974' ) );
$email        = sr_option( 'sr_email', 'info@sanderreisen-srilanka.de' );
$address      = sr_option( 'sr_address', '23/7A Lokuwatta Gangagawa watta, Sirimalwatta, Gunnapana, Sirimalwatta 20000' );
$facebook     = sr_option( 'sr_facebook', 'https://facebook.com/' );
$instagram    = sr_option( 'sr_instagram', 'https://instagram.com/' );

$logo_light   = sr_option( 'sr_logo_light_url', '' );
$logo_dark    = sr_option( 'sr_logo_dark_url', '' );
$footer_logo  = ! empty( $logo_light ) ? $logo_light : $logo_dark;
$site_name    = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Sander Reisen Sri Lanka';

$about_url       = sr_get_page_url_by_template( 'page-templates/page-about.php', home_url( '/about-us/' ) );
$insp_url        = sr_get_page_url_by_template( 'page-templates/page-inspirations.php', home_url( '/inspirations/' ) );
$promise_url     = sr_get_page_url_by_template( 'page-templates/page-our-promise.php', home_url( '/our-promise/' ) );
$gallery_url     = sr_get_page_url_by_template( 'page-templates/page-gallery.php', home_url( '/gallery/' ) );
$contact_url     = sr_get_page_url_by_template( 'page-templates/page-contact.php', home_url( '/contact/' ) );
$impressum_page  = get_page_by_path( 'impressum' );
$datenschutz_pg  = get_page_by_path( 'datenschutz' );
$impressum_url   = $impressum_page ? get_permalink( $impressum_page ) : home_url( '/impressum/' );
$datenschutz_url = $datenschutz_pg ? get_permalink( $datenschutz_pg ) : home_url( '/datenschutz/' );
?>
</main>

<footer class="sr-footer-grand text-white">
	<div class="container-xxl px-4 px-lg-5 position-relative z-2">

		<div class="row align-items-end justify-content-between g-5 pb-5 mb-5 border-bottom border-white border-opacity-20">
			<div class="col-lg-7">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="d-inline-block text-decoration-none mb-4">
					<?php if ( ! empty( $footer_logo ) ) : ?>
						<img src="<?php echo esc_url( $footer_logo ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" class="sr-logo-img sr-footer-logo-grand" loading="lazy" decoding="async">
					<?php elseif ( has_custom_logo() ) : ?>
						<span class="sr-custom-logo-wrap"><?php the_custom_logo(); ?></span>
					<?php else : ?>
						<div class="sr-brand-text">
							<span class="sr-brand-main text-white fs-1">Sander</span>
							<span class="sr-brand-sub text-white-50">Reisen Sri Lanka</span>
						</div>
					<?php endif; ?>
				</a>
				<h2 class="sr-footer-headline mb-0" data-en="Forty years of crafting Sri Lanka at your pace." data-de="Vierzig Jahre maßgeschneiderte Reisen durch Sri Lanka.">
					Forty years of crafting Sri Lanka at your pace.
				</h2>
			</div>

			<div class="col-lg-5 text-lg-end">
				<div class="sr-footer-direct-label mb-2" data-en="Direct Inquiries" data-de="Direktkontakt">Direct Inquiries</div>
				<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="sr-footer-big-link d-block mb-2">
					<?php echo esc_html( $phone ); ?>
				</a>
				<a href="mailto:<?php echo esc_attr( $email ); ?>" class="sr-footer-big-link sr-footer-big-email d-inline-block mb-3">
					<?php echo esc_html( $email ); ?>
				</a>
				<p class="small text-white-75 mb-0 ms-lg-auto" style="max-width:340px;">
					<i class="bi bi-geo-alt me-1"></i><?php echo esc_html( $address ); ?>
				</p>
			</div>
		</div>

		<div class="row g-5 pb-5">
			<div class="col-lg-5">
				<p class="sr-footer-story mb-4" data-en="Mastering the art of boutique travel for over 40 years. We specialize in safe, expert-led, and tailor-made journeys that unveil the natural and cultural soul of Sri Lanka." data-de="Seit über 40 Jahren meistern wir die Kunst individueller Boutique-Reisen. Wir gestalten sichere, fachkundig geführte und maßgeschneiderte Reisen durch Natur und Kultur Sri Lankas.">
					Mastering the art of boutique travel for over 40 years. We specialize in safe, expert-led, and tailor-made journeys that unveil the natural and cultural soul of Sri Lanka.
				</p>
				<div class="d-flex flex-wrap gap-2">
					<?php if ( $facebook ) : ?>
						<a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer" class="sr-footer-social-pill">
							<i class="bi bi-facebook"></i>
						</a>
					<?php endif; ?>
					<?php if ( $instagram ) : ?>
						<a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer" class="sr-footer-social-pill">
							<i class="bi bi-instagram"></i>
						</a>
					<?php endif; ?>
					<a href="https://wa.me/<?php echo esc_attr( $whatsapp_raw ); ?>" target="_blank" rel="noopener noreferrer" class="sr-footer-social-pill">
						<i class="bi bi-whatsapp"></i>
					</a>
				</div>
			</div>

			<div class="col-lg-3 col-sm-6">
				<h6 class="sr-footer-col-title" data-en="Navigation" data-de="Navigation">Navigation</h6>
				<ul class="list-unstyled sr-footer-nav-list mb-0">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><span data-en="Home" data-de="Startseite">Home</span><i class="bi bi-arrow-right"></i></a></li>
					<li><a href="<?php echo esc_url( $about_url ); ?>"><span data-en="About Us" data-de="Über Uns">About Us</span><i class="bi bi-arrow-right"></i></a></li>
					<li><a href="<?php echo esc_url( $insp_url ); ?>"><span data-en="Inspirations" data-de="Inspirationen">Inspirations</span><i class="bi bi-arrow-right"></i></a></li>
					<li><a href="<?php echo esc_url( $promise_url ); ?>"><span data-en="Our Promise" data-de="Qualitätsversprechen">Our Promise</span><i class="bi bi-arrow-right"></i></a></li>
					<li><a href="<?php echo esc_url( $gallery_url ); ?>"><span data-en="Gallery" data-de="Galerie">Gallery</span><i class="bi bi-arrow-right"></i></a></li>
					<li><a href="<?php echo esc_url( $contact_url ); ?>"><span data-en="Contact" data-de="Kontakt">Contact</span><i class="bi bi-arrow-right"></i></a></li>
				</ul>
			</div>

			<div class="col-lg-4 col-sm-6">
				<h6 class="sr-footer-col-title" data-en="Curated Inspirations" data-de="Reiseinspirationen">Curated Inspirations</h6>
				<ul class="list-unstyled sr-footer-nav-list mb-4">
					<li><a href="<?php echo esc_url( $insp_url ); ?>#botanist-eye"><span>The Botanist's Eye</span><i class="bi bi-arrow-right"></i></a></li>
					<li><a href="<?php echo esc_url( $insp_url ); ?>#ancient-soul"><span>The Ancient Soul</span><i class="bi bi-arrow-right"></i></a></li>
					<li><a href="<?php echo esc_url( $insp_url ); ?>#comfort-leisure"><span>Comfort &amp; Leisure</span><i class="bi bi-arrow-right"></i></a></li>
					<li><a href="<?php echo esc_url( $promise_url ); ?>"><span>Accessible Nature Tours</span><i class="bi bi-arrow-right"></i></a></li>
				</ul>
				<div class="sr-footer-trust-chip">
					<i class="bi bi-patch-check-fill"></i>
					<span>SLTDA Licensed &middot; 1st Batch NTGL</span>
				</div>
			</div>
		</div>

		<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 pt-4 border-top border-white border-opacity-20 small text-white-75">
			<div>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Sunderisen Sri Lanka &middot; Powered by Sunderisen Sri Lanka</div>
			<div class="d-flex flex-wrap align-items-center gap-3">
				<a href="<?php echo esc_url( $impressum_url ); ?>" class="text-white-75 text-decoration-none sr-legal-link">Impressum</a>
				<span>&middot;</span>
				<a href="<?php echo esc_url( $datenschutz_url ); ?>" class="text-white-75 text-decoration-none sr-legal-link">Datenschutz (GDPR)</a>
				<a href="#top" class="sr-footer-top-btn" id="srBackToTop"><span data-en="Back to top" data-de="Nach oben">Back to top</span> <i class="bi bi-arrow-up"></i></a>
			</div>
		</div>

	</div>
</footer>

<a href="https://wa.me/<?php echo esc_attr( $whatsapp_raw ); ?>" target="_blank" rel="noopener noreferrer" class="sr-floating-wa" aria-label="Chat on WhatsApp">
	<i class="bi bi-whatsapp"></i>
</a>

<?php wp_footer(); ?>
</body>
</html>