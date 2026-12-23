<?php
/* Template Name: Contact & Dream Builder (Kontakt) */

defined( 'ABSPATH' ) || exit;

get_header();

$phone        = sr_option( 'sr_phone', '+94 77 761 5974' );
$whatsapp_raw = preg_replace( '/[^0-9]/', '', sr_option( 'sr_whatsapp', '+94777615974' ) );
$email        = sr_option( 'sr_email', 'info@sanderreisen-srilanka.de' );
$address      = sr_option( 'sr_address', '23/7A Lokuwatta Gangagawa watta, Sirimalwatta, Gunnapana, Sirimalwatta 20000' );
?>

<section class="sr-inner-hero" style="background-image:url('https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Nilaweli-Beach-1.webp');">
	<div class="sr-inner-hero-overlay"></div>
	<div class="container-xxl px-4 px-lg-5 position-relative text-center text-white">
		<h1 class="sr-display-title text-white mb-3" data-en="Plan Your Tailor-Made Journey" data-de="Planen Sie Ihre Traumreise">Plan Your Tailor-Made Journey</h1>
		<p class="lead text-white-75 max-w-680 mx-auto mb-4">
			Share your interests below for a free, non-binding personal proposal (&ldquo;Kostenloses &amp; unverbindliches Angebot&rdquo;).
		</p>
		<div class="sr-breadcrumb-pill d-inline-flex align-items-center gap-2">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white text-decoration-none"><i class="bi bi-house-door me-1"></i>Home</a>
			<span>/</span>
			<span>Contact</span>
		</div>
	</div>
</section>

<section id="dream-builder" class="sr-section sr-bg-ivory">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row g-4 align-items-start">
			
			<div class="col-lg-8">
				<div class="sr-card p-4 p-md-5">
					<span class="sr-ribbon-pill mb-3">FREE PROPOSAL</span>
					<h2 class="sr-display-sub h2 mb-2">Send Us Your Travel Wishes</h2>
					<p class="small text-muted mb-4">Bonny Sudusinghe personally reviews every inquiry and replies within 24 hours.</p>
					<?php get_template_part( 'template-parts/dream-builder-quiz', null, array( 'variant' => 'light' ) ); ?>
				</div>
			</div>

			
			<div class="col-lg-4">
				<div class="d-grid gap-4">
					<div class="sr-bento-card sr-bento-teal p-4 p-md-5" style="min-height:auto;">
						<span class="sr-ribbon-gold mb-3">DIRECT CONSULTATION</span>
						<h3 class="sr-bento-heading text-white mb-2">Speak with Bonny's Team</h3>
						<p class="small text-white-75 mb-4">Prefer a quick voice call or WhatsApp message in German or English?</p>
						<div class="d-grid gap-2">
							<a href="https://wa.me/<?php echo esc_attr( $whatsapp_raw ); ?>" target="_blank" rel="noopener noreferrer" class="sr-btn sr-btn-white-pill w-100 justify-content-between">
								<span><i class="bi bi-whatsapp me-2 text-success"></i>Chat on WhatsApp</span>
								<span class="sr-btn-circle-gold"><i class="bi bi-arrow-right"></i></span>
							</a>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="sr-btn sr-btn-glass-pill w-100 justify-content-center">
								<i class="bi bi-telephone"></i> <?php echo esc_html( $phone ); ?>
							</a>
						</div>
					</div>

					<div class="sr-card p-4">
						<div class="d-flex gap-3 mb-4">
							<span class="sr-mini-icon sr-tone-terra flex-shrink-0"><i class="bi bi-envelope-fill"></i></span>
							<div>
								<div class="fw-bold small mb-1">Email Address</div>
								<a href="mailto:<?php echo esc_attr( $email ); ?>" class="small sr-link-red text-decoration-none fw-medium"><?php echo esc_html( $email ); ?></a>
							</div>
						</div>
						<div class="d-flex gap-3">
							<span class="sr-mini-icon sr-tone-gold flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></span>
							<div>
								<div class="fw-bold small mb-1">Our Office Location</div>
								<div class="small text-muted"><?php echo esc_html( $address ); ?></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
