<?php

defined( 'ABSPATH' ) || exit;

$slides      = sr_get_hero_slides();
$video_url   = sr_option( 'sr_hero_video_url', '' );
$contact_url = sr_get_page_url_by_template( 'page-templates/page-contact.php', home_url( '/contact/' ) );
$insp_url    = sr_get_page_url_by_template( 'page-templates/page-inspirations.php', home_url( '/inspirations/' ) );
$total       = count( $slides );
?>
<div id="top" class="sr-hero-scroll-track" data-sr-hero-track>
	<section class="sr-hero" data-sr-hero>
		
		<div class="sr-hero-parallax" id="srHeroParallax">
			<?php foreach ( $slides as $index => $slide ) : ?>
				<div class="sr-hero-slide <?php echo 0 === $index ? 'is-active' : ''; ?>" data-slide-index="<?php echo esc_attr( $index ); ?>">
					<?php if ( 0 === $index && ! empty( $video_url ) ) : ?>
						<video id="srHeroVideo" class="sr-hero-media" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( $slide['image'] ); ?>">
							<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
						</video>
					<?php else : ?>
						<img
							src="<?php echo esc_url( $slide['image'] ); ?>"
							alt="<?php echo esc_attr( $slide['title'] ); ?>"
							class="sr-hero-media"
							<?php echo 0 === $index ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"'; ?>
						>
					<?php endif; ?>
					<div class="sr-hero-overlay"></div>
				</div>
			<?php endforeach; ?>
		</div>

		
		<div class="container-xxl px-3 px-lg-4 sr-hero-inner">
			<div class="row align-items-end">
				<div class="col-lg-8">
					<?php foreach ( $slides as $index => $slide ) : ?>
						<div class="sr-hero-copy <?php echo 0 === $index ? 'is-active' : ''; ?>" data-copy-index="<?php echo esc_attr( $index ); ?>">
							<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
								<span class="sr-hero-pill"><?php echo esc_html( $slide['region'] ); ?></span>
							</div>
							<h1 class="sr-hero-title" data-en="<?php echo esc_attr( $slide['title'] ); ?>" data-de="<?php echo esc_attr( $slide['title_de'] ); ?>">
								<?php echo esc_html( $slide['title'] ); ?>
							</h1>
							<p class="sr-hero-subtitle" data-en="<?php echo esc_attr( $slide['subtitle'] ); ?>" data-de="<?php echo esc_attr( $slide['subtitle_de'] ); ?>">
								<?php echo esc_html( $slide['subtitle'] ); ?>
							</p>
						</div>
					<?php endforeach; ?>

					
					<div class="d-flex flex-wrap align-items-center gap-3 mt-4">
						<a href="<?php echo esc_url( $contact_url ); ?>#dream-builder" class="sr-btn sr-btn-primary">
							<span data-en="Plan My Trip" data-de="Reise planen">Plan My Trip</span>
							<i class="bi bi-arrow-up-right"></i>
						</a>
						<a href="<?php echo esc_url( $insp_url ); ?>" class="sr-btn sr-btn-outline-light">
							<span data-en="Explore Inspirations" data-de="Inspirationen entdecken">Explore Inspirations</span>
						</a>
					</div>
				</div>

				
				<div class="col-lg-4 d-flex flex-lg-column align-items-center align-items-lg-end justify-content-between mt-4 mt-lg-0 gap-3">
					<div class="sr-hero-counter">
						<span id="srHeroCurrent">01</span><span class="sr-hero-total"> / <?php echo esc_html( sprintf( '%02d', $total ) ); ?></span>
					</div>
					<div class="d-flex align-items-center gap-2">
						<button type="button" class="sr-hero-arrow" id="srHeroPrev" aria-label="Previous slide">
							<i class="bi bi-chevron-left"></i>
						</button>
						<button type="button" class="sr-hero-arrow" id="srHeroNext" aria-label="Next slide">
							<i class="bi bi-chevron-right"></i>
						</button>
					</div>
				</div>
			</div>

			
			<div class="sr-hero-thumbs-wrap mt-4 pt-3">
				<div class="sr-hero-thumbs" role="tablist" aria-label="Hero Slides">
					<?php foreach ( $slides as $index => $slide ) : ?>
						<button
							type="button"
							class="sr-hero-thumb <?php echo 0 === $index ? 'is-active' : ''; ?>"
							data-target-slide="<?php echo esc_attr( $index ); ?>"
							role="tab"
							aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
						>
							<img src="<?php echo esc_url( $slide['thumb'] ); ?>" alt="<?php echo esc_attr( $slide['short'] ); ?>" loading="lazy" decoding="async">
							<div class="sr-hero-thumb-text">
								<span class="sr-thumb-num"><?php echo esc_html( $slide['num'] ); ?></span>
								<span class="sr-thumb-label"><?php echo esc_html( $slide['short'] ); ?></span>
							</div>
							<span class="sr-thumb-progress"></span>
						</button>
					<?php endforeach; ?>
				</div>

				<a href="#philosophy" class="sr-scroll-cue d-none d-md-inline-flex align-items-center gap-2">
					<span data-en="Scroll" data-de="Scrollen">Scroll</span>
					<i class="bi bi-arrow-down"></i>
				</a>
			</div>
		</div>
	</section>
</div>
