<?php

defined( 'ABSPATH' ) || exit;

get_header();

$inspirations     = sr_get_inspirations();
$top_inspirations = array_slice( $inspirations, 0, 4 );
$gallery_data     = sr_get_gallery_items();
$gallery_preview  = array_slice( $gallery_data['photos'], 0, 6 );

$about_url        = sr_get_page_url_by_template( 'page-templates/page-about.php', home_url( '/about-us/' ) );
$insp_url         = sr_get_page_url_by_template( 'page-templates/page-inspirations.php', home_url( '/inspirations/' ) );
$promise_url      = sr_get_page_url_by_template( 'page-templates/page-our-promise.php', home_url( '/our-promise/' ) );
$gallery_url      = sr_get_page_url_by_template( 'page-templates/page-gallery.php', home_url( '/gallery/' ) );
$contact_url      = sr_get_page_url_by_template( 'page-templates/page-contact.php', home_url( '/contact/' ) );
$sltda_label      = sr_option( 'sr_sltda_license', 'SLTDA Licensed & Certified • 1st Batch NTGL' );
$ceylon_today_url = sr_option( 'sr_ceylon_today_url', '#' );
?>

<?php get_template_part( 'template-parts/hero-slider' ); ?>

<section class="sr-trust-bar border-bottom bg-white">
	<div class="container-xxl px-4 px-lg-5 py-3">
		<div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
			<span class="sr-badge-red"><i class="bi bi-patch-check-fill me-1"></i><?php echo esc_html( $sltda_label ); ?></span>
			<a href="<?php echo esc_url( $ceylon_today_url ); ?>" target="_blank" rel="noopener noreferrer" class="small text-dark text-decoration-none fw-medium">
				<i class="bi bi-newspaper text-sr-red me-2"></i>
				<span data-en="Selected to guide the 2023 Official German Travel Trade Delegation" data-de="Ausgewählt zur Führung der offiziellen deutschen Reise-Delegation 2023">Selected to guide the 2023 Official German Travel Trade Delegation</span>
				<i class="bi bi-arrow-up-right ms-1 text-sr-red"></i>
			</a>
		</div>
	</div>
</section>

<section id="philosophy" class="sr-section bg-white">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row g-5 align-items-center">
			<div class="col-lg-6 pe-lg-4">
				<span class="sr-ribbon-pill mb-3" data-en="ABOUT US" data-de="ÜBER UNS · SEIT 40+ JAHREN">
					<i class="bi bi-compass me-1"></i>ABOUT US
				</span>
				<h2 class="sr-display-title mb-4">
					The Sunderisen <span class="sr-text-accent">Philosophy</span>
				</h2>
				<p class="sr-lead-muted mb-4">
					With over four decades of experience, Bonny Sudusinghe isn't just a guide; he is a storyteller and a guardian of Sri Lanka's natural heritage. At Sunderisen, we move away from mass tourism — offering mature travelers and families a safe, insightful, and profoundly comfortable way to discover the island's hidden botany, vibrant wildlife, and ancient soul.
				</p>

				
				<div class="row g-3 mb-4">
					<div class="col-sm-6">
						<div class="sr-phil-mini-card sr-phil-mini-terra h-100">
							<h3 class="h6 fw-bold mb-2">Our Vision</h3>
							<p class="small text-muted mb-0">To be the ultimate gateway for elite travelers, setting the standard for expert-led, safe, and authentically crafted luxury journeys.</p>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="sr-phil-mini-card sr-phil-mini-teal h-100">
							<h3 class="h6 fw-bold mb-2">Our Mission</h3>
							<p class="small text-muted mb-0">Transforming forty years of expertise into tailor-made journeys showcasing Sri Lanka's botany, wildlife, and culture with unmatched safety.</p>
						</div>
					</div>
				</div>

				
				<div class="sr-master-quote-card mb-4">
					<div class="sr-quote-label mb-2"><i class="bi bi-quote me-1"></i>The Master Behind Your Journey</div>
					<p class="mb-0 text-white-75 small lh-lg">
						&ldquo;With 40 years of experience as a premier National Guide, I don't just show you Sri Lanka. I unveil its hidden botany, vibrant wildlife, and ancient soul through masterfully crafted journeys.&rdquo;
					</p>
				</div>

				<div class="d-flex flex-wrap align-items-center gap-3 pt-1">
					<a href="<?php echo esc_url( $about_url ); ?>" class="sr-btn sr-btn-dark-pill">
						<span data-en="More About Us" data-de="Mehr über uns">More About Us</span>
						<span class="sr-btn-circle"><i class="bi bi-arrow-right"></i></span>
					</a>
					<a href="<?php echo esc_url( $promise_url ); ?>" class="sr-btn sr-btn-outline-red">
						<span data-en="Our Quality Promise" data-de="Unser Versprechen">Our Quality Promise</span>
					</a>
				</div>
			</div>

			
			<div class="col-lg-6">
				<div class="sr-phil-bento">
					<div class="sr-phil-photo-tall">
						<img src="https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Hill-Country-Rolling-Tea-Estates-04-1.webp" alt="Sri Lanka Heritage & Coast" loading="lazy" decoding="async">
						<div class="sr-phil-photo-tag"><i class="bi bi-award-fill me-1"></i>1st Batch NTGL</div>
					</div>
					<div class="sr-phil-stat-crimson">
						<span class="sr-bento-num">01</span>
						<div class="sr-phil-stat-big">40+</div>
						<div class="small text-white-75">Years of Master-Led Guiding Excellence</div>
					</div>
					<div class="sr-phil-stat-gold">
						<span class="sr-bento-num text-dark opacity-50">02</span>
						<div class="sr-phil-stat-big text-dark">650+</div>
						<div class="small text-dark opacity-75">Tailor-Made Private Journeys Completed</div>
					</div>
					<div class="sr-phil-photo-wide">
						<img src="https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Galle-Fort.webp" alt="Galle Fort & Indian Ocean" loading="lazy" decoding="async">
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/destinations-section' ); ?>

<section id="inspirations" class="sr-section bg-white border-top">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row align-items-end mb-5 g-4">
			<div class="col-lg-7">
				<span class="sr-ribbon-pill mb-3" data-en="CURATED THEMES" data-de="REISEINSPIRATIONEN">
					<i class="bi bi-stars me-1"></i>CURATED THEMES
				</span>
				<h2 class="sr-display-title mb-3">Curated <span class="sr-text-accent">Inspirations</span></h2>
				<p class="sr-lead-muted mb-0">We don't sell fixed packages. These themes serve as the creative foundation for your personalized Sri Lankan journey.</p>
			</div>
			<div class="col-lg-5 text-lg-end">
				<a href="<?php echo esc_url( $insp_url ); ?>" class="sr-btn sr-btn-dark-pill">
					<span data-en="Explore All Inspirations" data-de="Alle Inspirationen">Explore All Inspirations</span>
					<span class="sr-btn-circle"><i class="bi bi-arrow-right"></i></span>
				</a>
			</div>
		</div>

		<div class="row g-4">
			<?php
			$col_classes = array( 'col-lg-7', 'col-lg-5', 'col-lg-5', 'col-lg-7' );
			$badge_tones = array( 'sr-tone-gold', 'sr-tone-terra', 'sr-tone-teal', 'sr-tone-crimson' );
			foreach ( $top_inspirations as $i => $item ) :
				$col_cls   = isset( $col_classes[ $i ] ) ? $col_classes[ $i ] : 'col-lg-6';
				$tone_cls  = isset( $badge_tones[ $i ] ) ? $badge_tones[ $i ] : 'sr-tone-gold';
				$num_label = sprintf( '%02d', $i + 1 );
				?>
				<div class="<?php echo esc_attr( $col_cls ); ?>">
					<a href="<?php echo esc_url( $insp_url ); ?>" class="sr-insp-bento-card d-block text-decoration-none">
						<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" decoding="async">
						<div class="sr-insp-bento-grad"></div>
						<div class="sr-insp-bento-top">
							<span class="sr-insp-pill <?php echo esc_attr( $tone_cls ); ?>"><?php echo esc_html( $item['tag'] ); ?></span>
							<span class="sr-insp-num"><?php echo esc_html( $num_label ); ?></span>
						</div>
						<div class="sr-insp-bento-bottom">
							<div>
								<h3 class="sr-insp-bento-title text-white mb-2"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="small text-white-75 mb-0" style="max-width:44ch;"><?php echo esc_html( $item['excerpt'] ); ?></p>
							</div>
							<span class="sr-insp-arrow"><i class="bi bi-arrow-up-right"></i></span>
						</div>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sr-dark-bento-section text-white">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row align-items-end justify-content-between mb-5 g-4">
			<div class="col-lg-7">
				<span class="sr-ribbon-gold mb-3">
					PERSONALISED ISLAND TRAVEL
				</span>
				<h2 class="sr-display-title text-white mb-0">
					Why travel with <span class="sr-text-gold-grad">Sander Reisen?</span>
				</h2>
			</div>
			<div class="col-lg-4 text-lg-end">
				<p class="small text-white-75 mb-0 lh-lg">
					Genuine Sri Lankan hospitality, 40+ years of academic guiding, and seamless private logistics that turn an island holiday into a lifelong masterpiece.
				</p>
			</div>
		</div>

		
		<div class="sr-bento-grid">
			
			<div class="sr-bento-card sr-bento-photo sr-bento-span-1">
				<img src="https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Kithulgala-White-Water-Rafting-01-1.webp" alt="Journeys Designed Around You" loading="lazy" decoding="async">
				<div class="sr-bento-scrim"></div>
				<div class="sr-bento-top">
					<span class="sr-bento-idx">01</span>
				</div>
				<div class="sr-bento-bottom">
					<h3 class="sr-bento-heading-lg text-white mb-2">Journeys Designed Around You</h3>
					<p class="small text-white-75 mb-0">100% tailor-made itineraries sculpted around your timeframe, unhurried pace, and personal interests.</p>
				</div>
			</div>

			
			<div class="sr-bento-card sr-bento-terra sr-bento-span-2">
				<div class="sr-bento-top">
					<span class="sr-bento-idx">02</span>
				</div>
				<div class="sr-bento-bottom">
					<h3 class="sr-bento-heading text-white mb-2">40+ Years Master Insight</h3>
					<p class="small text-white-75 mb-0">Guided by Bonny Sudusinghe (1st Batch NTGL) with deep academic knowledge of Botany, Wildlife &amp; History.</p>
				</div>
			</div>

			
			<div class="sr-bento-card sr-bento-photo sr-bento-span-3">
				<img src="https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Edited-10.webp" alt="Double-Staffed Comfort" loading="lazy" decoding="async">
				<div class="sr-bento-scrim"></div>
				<div class="sr-bento-top">
					<span class="sr-bento-idx">03</span>
				</div>
				<div class="sr-bento-bottom">
					<h3 class="sr-bento-heading text-white mb-2">Double-Staffed Comfort</h3>
					<p class="small text-white-75 mb-0">Every journey includes both a National Guide Lecturer and a dedicated Chauffeur in a private luxury vehicle.</p>
				</div>
			</div>

			
			<div class="sr-bento-card sr-bento-gold sr-bento-span-4">
				<div class="sr-bento-top">
					<span class="sr-bento-idx text-dark">04</span>
				</div>
				<div class="sr-bento-bottom">
					<h3 class="sr-bento-heading text-dark mb-2">Accessible &amp; Safe Routes</h3>
					<p class="small text-dark opacity-75 mb-0">Zero steep cliffs or strenuous trekking curated flat, scenic routes crafted for calm comfort.</p>
				</div>
			</div>

			
			<div class="sr-bento-card sr-bento-teal sr-bento-span-5">
				<div class="sr-bento-top">
					<span class="sr-bento-idx">05</span>
				</div>
				<div class="sr-bento-bottom">
					<h3 class="sr-bento-heading text-white mb-2">Zero Forced Shopping</h3>
					<p class="small text-white-75 mb-0">No tourist traps or hidden commissions 100% honest, transparent planning around your wishes.</p>
				</div>
			</div>

			
			<div class="sr-bento-card sr-bento-photo sr-bento-span-6">
				<img src="https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/79847bdce0f92fe3293cef2b0967f93baea3b7ecb6ed8cf097c5d36d12ffee5d.avif" alt="Official German Delegation Standard" loading="lazy" decoding="async">
				<div class="sr-bento-scrim"></div>
				<div class="sr-bento-top">
					<span class="sr-bento-idx">06</span>
				</div>
				<div class="sr-bento-bottom d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
					<div>
						<h3 class="sr-bento-heading text-white mb-1">Official German Delegation Standard</h3>
						<p class="small text-white-75 mb-0" style="max-width:48ch;">Preferred lead guide for the 2023 Official German Travel Trade Delegation fluent German &amp; English service.</p>
					</div>
					<a href="<?php echo esc_url( $promise_url ); ?>" class="sr-btn sr-btn-white-pill flex-shrink-0">
						<span>Our Promise</span>
						<span class="sr-btn-circle-gold"><i class="bi bi-arrow-right"></i></span>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sr-section sr-bg-ivory">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row align-items-end justify-content-between mb-5 g-4">
			<div class="col-lg-7">
				<span class="sr-ribbon-pill mb-3"></i>HOW IT WORKS</span>
				<h2 class="sr-display-title mb-2">How We Craft Your <span class="sr-text-accent">Masterpiece</span></h2>
				<p class="sr-lead-muted mb-0">A calm, personal three-step journey from your first idea to landing in Sri Lanka.</p>
			</div>
			<div class="col-lg-4 text-lg-end">
				<a href="<?php echo esc_url( $contact_url ); ?>#dream-builder" class="sr-btn sr-btn-primary">
					<span data-en="Start Dream Builder" data-de="Reise anfragen">Start Dream Builder</span>
					<i class="bi bi-arrow-up-right"></i>
				</a>
			</div>
		</div>

		<div class="row g-4">
			<div class="col-md-4">
				<div class="sr-step-card sr-step-accent-crimson h-100">
					<span class="sr-step-pill">STEP 01</span>
					<h3 class="h5 fw-bold mb-2">Share Your Interests</h3>
					<p class="small text-muted mb-0">Use our Dream Builder Quiz to tell us what you love — whether it's rare orchids, wildlife, or peaceful beaches.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="sr-step-card sr-step-accent-terra h-100">
					<span class="sr-step-pill">STEP 02</span>
					<h3 class="h5 fw-bold mb-2">Expert Consultation</h3>
					<p class="small text-muted mb-0">Bonny Sudusinghe personally reviews your request to design an itinerary balancing comfort with your passions.</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="sr-step-card sr-step-accent-teal h-100">
					<span class="sr-step-pill">STEP 03</span>
					<h3 class="h5 fw-bold mb-2">Refine &amp; Travel</h3>
					<p class="small text-muted mb-0">We adjust every detail together until it's perfect. Once you're happy, we handle everything while you prepare to fly.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sr-section bg-white border-top">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row align-items-end mb-5 g-4">
			<div class="col-lg-7">
				<span class="sr-ribbon-pill mb-3"></i>GALLERY</span>
				<h2 class="sr-display-title mb-2">Sri Lanka in <span class="sr-text-accent">Frames</span></h2>
				<p class="sr-lead-muted mb-0">Moments from our private journeys across Sri Lanka's gardens, national parks, highlands, and serene coast.</p>
			</div>
			<div class="col-lg-5 text-lg-end">
				<a href="<?php echo esc_url( $gallery_url ); ?>" class="sr-btn sr-btn-dark-pill">
					<span data-en="Open Photo Gallery" data-de="Zur Fotogalerie">Open Photo Gallery</span>
					<span class="sr-btn-circle"><i class="bi bi-arrow-right"></i></span>
				</a>
			</div>
		</div>

		<div class="row g-4">
			<?php foreach ( $gallery_preview as $photo ) : ?>
				<div class="col-sm-6 col-lg-4">
					<a href="<?php echo esc_url( $gallery_url ); ?>" class="sr-gallery-card d-block text-decoration-none">
						<div class="sr-gallery-btn">
							<img src="<?php echo esc_url( $photo['image'] ); ?>" alt="<?php echo esc_attr( $photo['title'] ); ?>" loading="lazy" decoding="async">
						</div>
						<?php if ( ! empty( $photo['title'] ) ) : ?>
							<div class="sr-gallery-meta">
								<h3 class="h6 fw-bold text-dark mb-0"><?php echo esc_html( $photo['title'] ); ?></h3>
							</div>
						<?php endif; ?>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sr-section sr-bg-ivory border-top">
	<div class="container-xxl px-4 px-lg-5">
		<div class="sr-cta-banner text-center text-white">
			<span class="sr-ribbon-gold mb-3">BESPOKE SRI LANKA</span>
			<h2 class="sr-display-title text-white mb-2">Experience Sri Lanka with Confidence.</h2>
			<p class="fst-italic text-white-75 fs-5 mb-4">&ldquo;Kostenloses &amp; unverbindliches Angebot&rdquo;</p>
			<a href="<?php echo esc_url( $contact_url ); ?>#dream-builder" class="sr-btn sr-btn-white-pill">
				<span data-en="Plan My Trip" data-de="Reise planen">Plan My Trip</span>
				<span class="sr-btn-circle-gold"><i class="bi bi-arrow-right"></i></span>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
