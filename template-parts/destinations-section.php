<?php

defined( 'ABSPATH' ) || exit;

$destinations = sr_get_destinations();
$contact_url  = sr_get_page_url_by_template( 'page-templates/page-contact.php', home_url( '/contact/' ) );
$total_dest   = count( $destinations );
?>
<section id="destinations" class="sr-section sr-bg-ivory border-top">
	<div class="container-xxl px-4 px-lg-5">
		
		<div class="row align-items-end justify-content-between mb-5 g-4">
			<div class="col-lg-7">
				<span class="sr-eyebrow" data-en="SIGNATURE REGIONS" data-de="AUSGEWÄHLTE REGIONEN">SIGNATURE REGIONS</span>
				<h2 class="sr-display-title mb-3">
					<span data-en="Experience" data-de="Erleben Sie">Experience</span>
					<span class="sr-text-accent">Sri Lanka</span><br>
					<span data-en="with every sense." data-de="mit allen Sinnen.">with every sense.</span>
				</h2>
				<p class="sr-lead-muted mb-0" data-en="Royal botanical gardens, private wildlife safaris, sacred UNESCO cities, and misty tea estates. Pick the moments that shape your private journey." data-de="Botanische Gärten, private Safaris, UNESCO-Kulturschätze und neblige Teehochländer. Wählen Sie die Momente für Ihre Privatreise.">
					Royal botanical gardens, private wildlife safaris, sacred UNESCO cities, and misty tea estates. Pick the moments that shape your private journey.
				</p>
			</div>

			<div class="col-lg-5 d-flex flex-wrap align-items-center justify-content-lg-end gap-3">
				<div class="sr-exp-counter" aria-live="polite">
					<span class="sr-exp-counter-cur" id="srExpCurrent">01</span>
					<span class="sr-exp-counter-tot">/ <?php echo esc_html( sprintf( '%02d', $total_dest ) ); ?></span>
				</div>
				<a href="<?php echo esc_url( $contact_url ); ?>#dream-builder" class="sr-btn sr-btn-dark-pill">
					<span data-en="Plan your route" data-de="Route planen">Plan your route</span>
					<span class="sr-btn-circle"><i class="bi bi-arrow-right"></i></span>
				</a>
			</div>
		</div>

		
		<div class="sr-exp-accordion" id="srExpAccordion" data-sr-exp-accordion>
			<?php foreach ( $destinations as $idx => $dest ) :
				$is_active  = ( 0 === $idx );
				$highlights = ! empty( $dest['highlights'] ) && is_array( $dest['highlights'] )
					? array_slice( $dest['highlights'], 0, 4 )
					: array(
						'Private air-conditioned luxury vehicle',
						'National Guide Lecturer & Chauffeur',
						'Accessible, unhurried walking paths',
						'100% tailored to your personal pace',
					);
				$short_tab  = ! empty( $dest['tab_label'] ) ? $dest['tab_label'] : $dest['badge'];
				?>
				<article
					class="sr-exp-panel <?php echo $is_active ? 'is-active' : ''; ?>"
					data-exp-index="<?php echo esc_attr( $idx ); ?>"
					tabindex="0"
					role="button"
					aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>"
				>
					<img
						src="<?php echo esc_url( $dest['image'] ); ?>"
						alt="<?php echo esc_attr( $dest['title'] ); ?>"
						class="sr-exp-bg"
						loading="lazy"
						decoding="async"
					>
					<div class="sr-exp-scrim"></div>

					
					<div class="sr-exp-collapsed">
						<span class="sr-exp-num"><?php echo esc_html( $dest['num'] ); ?></span>
						<span class="sr-exp-vtitle"><?php echo esc_html( $short_tab ); ?></span>
						<span class="sr-exp-plus" aria-hidden="true"><i class="bi bi-plus-lg"></i></span>
					</div>

					
					<div class="sr-exp-expanded">
						<div class="sr-exp-top">
							<span class="sr-exp-badge"><?php echo esc_html( $dest['badge'] ); ?></span>
							<span class="sr-exp-watermark" aria-hidden="true"><?php echo esc_html( $dest['num'] ); ?></span>
						</div>

						<div class="sr-exp-body">
							<div class="d-flex flex-wrap gap-2 mb-3">
								<span class="sr-exp-meta-pill"><i class="bi bi-geo-alt-fill me-1"></i><?php echo esc_html( $dest['region'] ); ?></span>
							</div>

							<h3 class="sr-exp-title"><?php echo esc_html( $dest['title'] ); ?></h3>
							<p class="sr-exp-desc"><?php echo esc_html( $dest['excerpt'] ); ?></p>

							<ul class="sr-exp-highlights list-unstyled">
								<?php foreach ( $highlights as $hl ) : ?>
									<li><i class="bi bi-check-circle-fill"></i><span><?php echo esc_html( $hl ); ?></span></li>
								<?php endforeach; ?>
							</ul>

							<div class="d-flex flex-wrap align-items-center gap-2 mt-4">
								<button
									type="button"
									class="sr-btn sr-btn-white-pill"
									data-bs-toggle="modal"
									data-bs-target="#srDestModal"
									data-dest-title="<?php echo esc_attr( $dest['title'] ); ?>"
									data-dest-region="<?php echo esc_attr( $dest['region'] ); ?>"
									data-dest-img="<?php echo esc_url( $dest['image'] ); ?>"
									data-dest-desc="<?php echo esc_attr( wp_strip_all_tags( $dest['details'] ) ); ?>"
								>
									<span data-en="View destination details" data-de="Details ansehen">View destination details</span>
									<span class="sr-btn-circle-gold"><i class="bi bi-arrow-right"></i></span>
								</button>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<div class="modal fade" id="srDestModal" tabindex="-1" aria-labelledby="srDestModalTitle" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content border-0 overflow-hidden rounded-4 shadow-lg">
			<div class="position-relative">
				<img id="srDestModalImg" src="" alt="" class="w-100" style="height:290px;object-fit:cover;">
				<button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 bg-dark bg-opacity-50 p-2 rounded-circle" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body p-4 p-md-5">
				<div class="d-flex flex-wrap gap-2 mb-3">
					<span class="sr-badge-red" id="srDestModalRegion"></span>
					<span class="sr-badge-soft" id="srDestModalBest"></span>
				</div>
				<h3 class="sr-display-sub h2 mb-3" id="srDestModalTitle"></h3>
				<p class="text-muted mb-4 lh-lg" id="srDestModalDesc"></p>
				<div class="d-flex flex-wrap gap-3">
					<a href="<?php echo esc_url( $contact_url ); ?>#dream-builder" class="sr-btn sr-btn-primary">
						<span data-en="Include in My Private Trip" data-de="In meine Reise aufnehmen">Include in My Private Trip</span>
						<i class="bi bi-arrow-up-right"></i>
					</a>
					<button type="button" class="sr-btn sr-btn-outline-red" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
</div>
