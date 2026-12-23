<?php
/* Template Name: About Us (Über Uns) */

defined( 'ABSPATH' ) || exit;

get_header();

$contact_url = sr_get_page_url_by_template( 'page-templates/page-contact.php', home_url( '/contact/' ) );
?>

<section class="sr-inner-hero" style="background-image:url('https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Minneriya-National-Park-Elephants-02.webp');">
	<div class="sr-inner-hero-overlay"></div>
	<div class="container-xxl px-4 px-lg-5 position-relative text-center text-white">
		<h1 class="sr-display-title text-white mb-3">Forty Years of Storytelling</h1>
		<p class="lead text-white-75 max-w-680 mx-auto mb-4">
			Meet Bonny Sudusinghe, a first-generation National Tourist Guide Lecturer dedicated to revealing the true soul of Sri Lanka.
		</p>
		<div class="sr-breadcrumb-pill d-inline-flex align-items-center gap-2">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white text-decoration-none"><i class="bi bi-house-door me-1"></i>Home</a>
			<span>/</span>
			<span>About Us</span>
		</div>
	</div>
</section>

<section class="sr-section bg-white">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row g-5 align-items-center">
			<div class="col-lg-6 pe-lg-4">
				<span class="sr-ribbon-pill mb-3"></i>OUR STORY</span>
				<h2 class="sr-display-title mb-4">A Legacy of <span class="sr-text-accent">Expertise</span></h2>
				<p class="sr-lead-muted mb-3">
					<strong class="text-dark">The Sunderisen Standard:</strong> After four decades of leading VIP delegations from Europe, Bonny founded Sunderisen to move away from mass tourism and return to the art of the &ldquo;Master-led&rdquo; journey.
				</p>
				<p class="sr-lead-muted mb-4">
					<strong class="text-dark">A Trusted Partner:</strong> Recognized for excellence, Bonny was selected as the preferred lead guide for the 2023 Official German Travel Trade Delegation.
				</p>

				<div class="sr-master-quote-card">
					<div class="sr-quote-label mb-2"><i class="bi bi-award-fill me-1"></i>THE FOUNDER</div>
					<p class="small text-white-75 mb-0 lh-lg">
						Bonny Sudusinghe is not just a travel planner; he is a veteran of the Sri Lankan tourism industry, belonging to the prestigious 1st Batch of National Tourist Guide Lecturers.
					</p>
				</div>
			</div>

			<div class="col-lg-6">
				<div class="row g-3 mb-3">
					<div class="col-6">
						<img src="https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Koggala-Beach-Stilt-Fishing.webp" alt="Sri Lanka Highlands" class="w-100 rounded-4 sr-about-img" loading="lazy" decoding="async">
					</div>
					<div class="col-6">
						<img src="https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Edited-56.webp" alt="Sri Lanka Coast" class="w-100 rounded-4 sr-about-img" loading="lazy" decoding="async">
					</div>
				</div>
				<div class="row g-3">
					<div class="col-sm-6">
						<div class="sr-phil-mini-card sr-phil-mini-terra h-100">
							<h3 class="h6 fw-bold mb-2">Our Vision</h3>
							<p class="small text-muted mb-0">To be the ultimate gateway for elite travelers, setting the standard for expert-led, safe, and authentically crafted luxury journeys that showcase the true soul of Sri Lanka.</p>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="sr-phil-mini-card sr-phil-mini-teal h-100">
							<h3 class="h6 fw-bold mb-2">Our Mission</h3>
							<p class="small text-muted mb-0">We transform forty years of expertise into tailor-made journeys ensuring every guest experiences Sri Lanka's unique botany, wildlife, and culture with unparalleled safety, and professional insight.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sr-dark-bento-section text-white">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row align-items-end justify-content-between mb-5 g-4">
			<div class="col-lg-6">
				<span class="sr-ribbon-gold mb-3">NON-NEGOTIABLE STANDARDS</span>
				<h2 class="sr-display-title text-white mb-0">Our Core <span class="sr-text-gold-grad">Pillars</span></h2>
			</div>
			<div class="col-lg-5 text-lg-end">
				<p class="small text-white-75 mb-0 lh-lg">Our approach to travel is built on three non-negotiable standards, ensuring every guest experiences the absolute best of Sri Lanka.</p>
			</div>
		</div>

		<div class="row g-4">
			<div class="col-md-4">
				<div class="sr-bento-card sr-bento-terra h-100" style="min-height:280px;">
					<div class="sr-bento-top">
						<span class="sr-bento-idx">01</span>
					</div>
					<div class="sr-bento-bottom">
						<h3 class="sr-bento-heading text-white mb-2">Master-Led Depth</h3>
						<p class="small text-white-75 mb-0">Every itinerary is designed personally by Bonny Sudusinghe and delivered with academic-level insight into Sri Lanka's botany, wildlife, and history.</p>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="sr-bento-card sr-bento-gold h-100" style="min-height:280px;">
					<div class="sr-bento-top">
						<span class="sr-bento-idx text-dark">02</span>
					</div>
					<div class="sr-bento-bottom">
						<h3 class="sr-bento-heading text-dark mb-2">Accessible Safety</h3>
						<p class="small text-dark opacity-75 mb-0">Gentle botanical walks, secure viewpoints, European-standard air-conditioned fleet, and a dedicated 2-person team (National Guide + Chauffeur).</p>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="sr-bento-card sr-bento-teal h-100" style="min-height:280px;">
					<div class="sr-bento-top">
						<span class="sr-bento-idx">03</span>
					</div>
					<div class="sr-bento-bottom">
						<h3 class="sr-bento-heading text-white mb-2">100% Bespoke Privacy</h3>
						<p class="small text-white-75 mb-0">Zero fixed packages and zero forced shopping stops — every day unfolds calmly around your personal pace and interests.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sr-section sr-bg-ivory">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row align-items-end mb-5 g-4">
			<div class="col-lg-7">
				<span class="sr-ribbon-pill mb-3"><i class="bi bi-chat-quote me-1"></i>GUEST REFLECTIONS</span>
				<h2 class="sr-display-title mb-2">Reflections on a <span class="sr-text-accent">Masterpiece</span></h2>
				<p class="sr-lead-muted mb-0">Hear from our guests who discovered Sri Lanka through the expert lens of Bonny Sudusinghe. Not just a tour, but a safely curated educational experience.</p>
			</div>
			<div class="col-lg-5 text-lg-end text-warning fs-5">
				<i class="bi bi-star-fill"></i>
				<i class="bi bi-star-fill"></i>
				<i class="bi bi-star-fill"></i>
				<i class="bi bi-star-fill"></i>
				<i class="bi bi-star-fill"></i>
			</div>
		</div>

		<div class="row g-4">
			<div class="col-md-4">
				<div class="sr-testimonial-v3 h-100 d-flex flex-column justify-content-between">
					<div>
						<div class="sr-quote-mark mb-2">&ldquo;</div>
						<p class="small text-muted mb-4 lh-lg">
							As a lifelong botany enthusiast, I was amazed by Bonny's deep knowledge of endemic flora. Every garden visit felt like a masterclass in nature. His 40 years of experience truly shine through in every story.
						</p>
					</div>
					<div class="d-flex align-items-center gap-3 pt-3 border-top">
						<span class="sr-avatar-pill sr-tone-crimson">KW</span>
						<div>
							<div class="fw-bold text-dark">Dr. Klaus Weber</div>
							<div class="small text-muted">Retired Professor, Munich</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="sr-testimonial-v3 h-100 d-flex flex-column justify-content-between">
					<div>
						<div class="sr-quote-mark mb-2">&ldquo;</div>
						<p class="small text-muted mb-4 lh-lg">
							We were worried about accessibility, but Sunderisen made everything effortless. The paths were gentle, the luxury vehicle was superb, and having both a guide and a chauffeur made us feel incredibly safe.
						</p>
					</div>
					<div class="d-flex align-items-center gap-3 pt-3 border-top">
						<span class="sr-avatar-pill sr-tone-teal">HM</span>
						<div>
							<div class="fw-bold text-dark">Helga &amp; Dieter M&uuml;ller</div>
							<div class="small text-muted">Mature Travelers, Hamburg</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="sr-testimonial-v3 h-100 d-flex flex-column justify-content-between">
					<div>
						<div class="sr-quote-mark mb-2">&ldquo;</div>
						<p class="small text-muted mb-4 lh-lg">
							A truly bespoke experience. We didn't want the standard tourist traps, and Bonny delivered a cultural journey that felt personal and exclusive. The delegation-level service is unmatched in Sri Lanka.
						</p>
					</div>
					<div class="d-flex align-items-center gap-3 pt-3 border-top">
						<span class="sr-avatar-pill sr-tone-terra">BS</span>
						<div>
							<div class="fw-bold text-dark">Beatrix von Stein</div>
							<div class="small text-muted">Luxury Travel Consultant, Berlin</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		
		<div class="sr-cta-banner text-center text-white mt-5">
			<span class="sr-ribbon-gold mb-3">TAILOR-MADE SRI LANKA</span>
			<h2 class="sr-display-title text-white mb-2">Experience Sri Lanka with Confidence.</h2>
			<p class="fst-italic text-white-75 fs-5 mb-4">&ldquo;Kostenloses &amp; unverbindliches Angebot&rdquo;</p>
			<a href="<?php echo esc_url( $contact_url ); ?>#dream-builder" class="sr-btn sr-btn-white-pill">
				<span>Plan My Trip</span>
				<span class="sr-btn-circle-gold"><i class="bi bi-arrow-right"></i></span>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
