<?php
/* Template Name: Legal Page (Impressum / Datenschutz GDPR) */

defined( 'ABSPATH' ) || exit;

get_header();

$email   = sr_option( 'sr_email', 'info@sanderreisen-srilanka.de' );
$phone   = sr_option( 'sr_phone', '+94 77 761 5974' );
$address = sr_option( 'sr_address', '23/7A Lokuwatta Gangagawa watta, Sirimalwatta, Gunnapana, Sirimalwatta 20000' );
?>

<section class="sr-inner-hero" style="background-image:url('https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1600&q=80');">
	<div class="sr-inner-hero-overlay"></div>
	<div class="container-xxl px-3 px-lg-4 position-relative text-center text-white">
		<h1 class="sr-serif display-4 text-white mb-2"><?php the_title(); ?></h1>
		<div class="sr-breadcrumb-pill d-inline-flex align-items-center gap-2">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white text-decoration-none"><i class="bi bi-house-door me-1"></i>Home</a>
			<span>/</span>
			<span><?php the_title(); ?></span>
		</div>
	</div>
</section>

<section class="sr-section bg-white">
	<div class="container-xxl px-3 px-lg-4">
		<div class="sr-prose mx-auto">
			<?php
			while ( have_posts() ) :
				the_post();
				if ( trim( get_the_content() ) !== '' ) {
					the_content();
				} else {
					?>
					<div class="alert alert-light border mb-4">
						<strong>Notice:</strong> Edit this page in WordPress Admin (<em>Pages &rarr; <?php the_title(); ?></em>) to insert your finalized German legal text reviewed by counsel.
					</div>
					<h3>Angaben gemäß § 5 TMG / Business Information</h3>
					<p>
						<strong>Sander Reisen Sri Lanka</strong><br>
						Bonny Sudusinghe (National Tourist Guide Lecturer — 1st Batch NTGL)<br>
						<?php echo esc_html( $address ); ?><br>
						Sri Lanka
					</p>
					<p>
						<strong>Kontakt / Contact:</strong><br>
						Telefon / WhatsApp: <?php echo esc_html( $phone ); ?><br>
						E-Mail: <?php echo esc_html( $email ); ?>
					</p>
					<h3>Datenschutz (DSGVO / GDPR)</h3>
					<p>
						We process personal data submitted via our inquiry form (name, email address, WhatsApp number, and travel preferences) exclusively to prepare your free, non-binding travel proposal (Art. 6 Abs. 1 lit. b DSGVO).
					</p>
					<?php
				}
			endwhile;
			?>
		</div>
	</div>
</section>

<?php
get_footer();
