<?php
/* Template Name: Inspirations */

defined( 'ABSPATH' ) || exit;

get_header();

$phone       = sr_option( 'sr_phone', '+94 77 761 5974' );
$email       = sr_option( 'sr_email', 'info@sanderreisen-srilanka.de' );
$contact_url = sr_get_page_url_by_template( 'page-templates/page-contact.php', home_url( '/contact/' ) );

$themes = array(
	array(
		'id'         => 'botanist-eye',
		'num'        => '01',
		'eyebrow'    => 'BOTANY & ENDEMIC FLORA',
		'title'      => "The Botanist's Eye",
		'desc'       => "Delve into the lush, endemic greenery of Sri Lanka. Guided by Bonny's 40 years of botanical expertise, explore rare orchids, ancient medicinal gardens, and the secret life of Sinharaja's rainforest.",
		'image'      => 'https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Peridenya-Gardens-kandy-sri-lanka1-1.webp',
		'highlights' => array(
			'Private tours of Peradeniya Royal Botanical Gardens.',
			'In-depth look at traditional Ayurvedic medicinal plants.',
			'Accessible nature walks through primary forests.',
		),
	),
	array(
		'id'         => 'ancient-soul',
		'num'        => '02',
		'eyebrow'    => 'CULTURAL TRIANGLE & HERITAGE',
		'title'      => 'The Ancient Soul',
		'desc'       => 'Walk through the corridors of time. Discover the stories behind the Cultural Triangle’s sacred ruins and colonial legacies through historical narratives that only a master guide can provide.',
		'image'      => 'https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Sigiriya-04.webp',
		'highlights' => array(
			'Accessible visits to the rock fortress of Sigiriya.',
			'The spiritual grandeur of Anuradhapura and Polonnaruwa.',
			'Insightful narratives on Sri Lanka’s 2,500-year-old civilization.',
		),
	),
	array(
		'id'         => 'comfort-leisure',
		'num'        => '03',
		'eyebrow'    => 'COASTAL VILLAS & HIGHLANDS',
		'title'      => 'Comfort & Leisure',
		'desc'       => 'Experience the island at a slow, sophisticated pace. From private villas with breathtaking ocean views to scenic drives through the mist-covered tea highlands, your comfort is our priority.',
		'image'      => 'https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Nilaweli-Beach-1.webp',
		'highlights' => array(
			'Stays in exclusive, hand-picked boutique luxury villas.',
			'Private whale watching and serene coastal experiences.',
			'Scenic drives in premium, climate-controlled vehicles.',
		),
	),
);
?>

<section class="sr-inner-hero" style="background-image:url('https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Minneriya-National-Park-Elephants-02.webp');">
	<div class="sr-inner-hero-overlay"></div>
	<div class="container-xxl px-4 px-lg-5 position-relative text-center text-white">
		<h1 class="sr-display-title text-white mb-3">Curated Inspirations</h1>
		<p class="lead text-white-75 max-w-680 mx-auto mb-4">
			Use these concepts as a starting point. Every detail from the pace to the destinations will be masterfully tailored to your vision by Bonny Sudusinghe.
		</p>
		<div class="sr-breadcrumb-pill d-inline-flex align-items-center gap-2">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white text-decoration-none"><i class="bi bi-house-door me-1"></i>Home</a>
			<span>/</span>
			<span>Inspiration</span>
		</div>
	</div>
</section>

<section class="sr-insp-nav-bar bg-white border-bottom">
	<div class="container-xxl px-4 px-lg-5 py-3">
		<div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
			<div class="d-flex flex-wrap align-items-center gap-2">
				<?php foreach ( $themes as $t ) : ?>
					<a href="#<?php echo esc_attr( $t['id'] ); ?>" class="sr-insp-jump-pill">
						<span class="sr-jump-num"><?php echo esc_html( $t['num'] ); ?></span>
						<span><?php echo esc_html( $t['title'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
			<a href="#plan-adventure" class="sr-btn sr-btn-primary">
				<span>Request Custom Proposal</span>
				<i class="bi bi-arrow-down-right"></i>
			</a>
		</div>
	</div>
</section>

<section class="sr-section sr-bg-ivory">
	<div class="container-xxl px-4 px-lg-5">
		<div class="d-grid gap-5">
			<?php foreach ( $themes as $t ) : ?>
				<article id="<?php echo esc_attr( $t['id'] ); ?>" class="sr-editorial-feature">
					<div class="sr-editorial-banner">
						<img src="<?php echo esc_url( $t['image'] ); ?>" alt="<?php echo esc_attr( $t['title'] ); ?>" loading="lazy" decoding="async">
						<div class="sr-editorial-banner-grad"></div>
						<span class="sr-editorial-index"><?php echo esc_html( $t['num'] ); ?></span>
					</div>

					<div class="sr-editorial-sheet">
						<div class="row align-items-end justify-content-between g-4 pb-4 border-bottom">
							<div class="col-lg-8">
								<span class="sr-ribbon-pill mb-2"><?php echo esc_html( $t['eyebrow'] ); ?></span>
								<h2 class="sr-display-title mb-3"><?php echo esc_html( $t['title'] ); ?></h2>
								<p class="sr-lead-muted mb-0"><?php echo esc_html( $t['desc'] ); ?></p>
							</div>
							<div class="col-lg-4 text-lg-end">
								<a href="#plan-adventure" class="sr-btn sr-btn-dark-pill">
									<span>Customize This Journey</span>
									<span class="sr-btn-circle"><i class="bi bi-arrow-right"></i></span>
								</a>
							</div>
						</div>

						<div class="row g-3 pt-4">
							<?php foreach ( $t['highlights'] as $h_idx => $hl ) : ?>
								<div class="col-md-4">
									<div class="sr-editorial-hl h-100">
										<span class="sr-editorial-hl-dot"><i class="bi bi-check-lg"></i></span>
										<p class="small mb-0 text-dark fw-medium"><?php echo esc_html( $hl ); ?></p>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section id="plan-adventure" class="sr-dark-bento-section text-white">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row align-items-center g-5">
			<div class="col-lg-5">
				<span class="sr-ribbon-gold mb-3">FREE PERSONAL PROPOSAL</span>
				<h2 class="sr-display-title text-white mb-4">Plan Your Next <span class="sr-text-gold-grad">Unforgettable</span> Adventure</h2>

				<div class="d-grid gap-3 mb-4">
					<div class="sr-founder-badge">
						<i class="bi bi-telephone-fill"></i>
						<div>
							<div class="small text-white-75">If You Will Need Any Help?</div>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="fw-bold text-white text-decoration-none"><?php echo esc_html( $phone ); ?></a>
						</div>
					</div>
					<div class="sr-founder-badge">
						<i class="bi bi-envelope-fill"></i>
						<div>
							<div class="small text-white-75">Email Address</div>
							<a href="mailto:<?php echo esc_attr( $email ); ?>" class="fw-bold text-white text-decoration-none"><?php echo esc_html( $email ); ?></a>
						</div>
					</div>
				</div>

				<a href="<?php echo esc_url( $contact_url ); ?>" class="sr-btn sr-btn-white-pill">
					<span>Contact now</span>
					<span class="sr-btn-circle-gold"><i class="bi bi-arrow-right"></i></span>
				</a>
			</div>

			<div class="col-lg-7">
				<div class="sr-crimson-form-card">
					<h3 class="sr-display-sub h2 text-white mb-4">Send us a message</h3>
					<?php get_template_part( 'template-parts/dream-builder-quiz', null, array( 'variant' => 'crimson' ) ); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
