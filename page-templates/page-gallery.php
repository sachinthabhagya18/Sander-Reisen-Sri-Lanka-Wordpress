<?php
/* Template Name: Gallery */

defined( 'ABSPATH' ) || exit;

get_header();

$gallery     = sr_get_gallery_items();
$photos      = $gallery['photos'];
$contact_url = sr_get_page_url_by_template( 'page-templates/page-contact.php', home_url( '/contact/' ) );

$used_cats = array();
foreach ( $photos as $p ) {
	if ( ! empty( $p['category'] ) && 'all' !== $p['category'] ) {
		$used_cats[ $p['category'] ] = true;
	}
}

$cat_labels = array(
	'botany'       => array( 'en' => 'Botany & Flora', 'de' => 'Botanik' ),
	'wildlife'     => array( 'en' => 'Wildlife', 'de' => 'Tierwelt' ),
	'heritage'     => array( 'en' => 'Heritage & Culture', 'de' => 'Kultur' ),
	'hill-country' => array( 'en' => 'Hill Country', 'de' => 'Hochland' ),
	'coastal'      => array( 'en' => 'Coastal & Ayurveda', 'de' => 'Küste' ),
);
?>

<section class="sr-inner-hero" style="background-image:url('https://sanderreisen-srilanka.de/wp-content/uploads/2026/12/Yala-National-Park-Sri-Lankan-Axis-Deer.webp');">
	<div class="sr-inner-hero-overlay"></div>
	<div class="container-xxl px-4 px-lg-5 position-relative text-center text-white">
		<h1 class="sr-display-title text-white mb-3" data-en="Sander Reisen in Frames" data-de="Sri Lanka in Bildern">Sander Reisen in Frames</h1>
		<p class="lead text-white-75 max-w-680 mx-auto mb-4" data-en="A curated collection of Sri Lanka's botany, ethical wildlife, sacred heritage, and calm coastal sanctuaries." data-de="Eine kuratierte Sammlung aus Botanik, Tierwelt, Kultur und ruhigen Küsten.">
			A curated collection of Sri Lanka's botany, ethical wildlife, sacred heritage, and calm coastal sanctuaries.
		</p>
		<div class="sr-breadcrumb-pill d-inline-flex align-items-center gap-2">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white text-decoration-none"><i class="bi bi-house-door me-1"></i>Home</a>
			<span>/</span>
			<span>Gallery</span>
		</div>
	</div>
</section>

<section class="sr-section sr-bg-ivory">
	<div class="container-xxl px-4 px-lg-5">
		<div class="row align-items-end justify-content-between mb-5 g-4">
			<div class="col-lg-7">
				<span class="sr-ribbon-pill mb-3">PHOTO ARCHIVE</span>
				<h2 class="sr-display-title mb-2">Captured Across <span class="sr-text-accent">Sri Lanka</span></h2>
				<p class="sr-lead-muted mb-0">Click any photograph to view it in full resolution.</p>
			</div>
			<div class="col-lg-4 text-lg-end">
				<div class="sr-gallery-count-pill d-inline-flex align-items-center gap-2 bg-white px-4 py-2 rounded-pill border">
					<span class="small fw-semibold"><strong><?php echo esc_html( count( $photos ) ); ?></strong> Curated Photographs</span>
				</div>
			</div>
		</div>

		<?php if ( ! empty( $used_cats ) ) : ?>
			<div class="d-flex flex-wrap gap-2 mb-5" data-sr-filter-group="gallery">
				<button type="button" class="sr-filter-btn active" data-filter="all" data-en="All Photos" data-de="Alle Fotos">All Photos</button>
				<?php foreach ( $cat_labels as $slug => $lbl ) : ?>
					<?php if ( isset( $used_cats[ $slug ] ) ) : ?>
						<button type="button" class="sr-filter-btn" data-filter="<?php echo esc_attr( $slug ); ?>" data-en="<?php echo esc_attr( $lbl['en'] ); ?>" data-de="<?php echo esc_attr( $lbl['de'] ); ?>">
							<?php echo esc_html( $lbl['en'] ); ?>
						</button>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="row g-4" id="srGalleryGrid">
			<?php foreach ( $photos as $photo ) :
				$full_img = ! empty( $photo['full'] ) ? $photo['full'] : $photo['image'];
				$cat_slug = ! empty( $photo['category'] ) ? $photo['category'] : 'all';
				$title    = ! empty( $photo['title'] ) ? $photo['title'] : '';
				?>
				<div class="col-sm-6 col-lg-4 sr-filter-item" data-category="<?php echo esc_attr( $cat_slug ); ?>">
					<figure class="sr-gallery-card m-0 rounded-4 overflow-hidden border bg-white h-100">
						<button
							type="button"
							class="sr-gallery-btn"
							style="height:300px;"
							data-bs-toggle="modal"
							data-bs-target="#srLightboxModal"
							data-lb-img="<?php echo esc_url( $full_img ); ?>"
							data-lb-title="<?php echo esc_attr( $title ); ?>"
						>
							<img src="<?php echo esc_url( $photo['image'] ); ?>" alt="<?php echo esc_attr( $title ?: 'Sri Lanka Gallery Photo' ); ?>" loading="lazy" decoding="async">
							<span class="sr-gallery-zoom"><i class="bi bi-arrows-fullscreen"></i></span>
						</button>
						<?php if ( '' !== $title ) : ?>
							<figcaption class="sr-gallery-meta px-4 py-3">
								<h3 class="h6 fw-bold text-dark mb-0"><?php echo esc_html( $title ); ?></h3>
							</figcaption>
						<?php endif; ?>
					</figure>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="sr-cta-banner text-center text-white mt-5">
			<span class="sr-ribbon-gold mb-3">BESPOKE SRI LANKA</span>
			<h2 class="sr-display-title text-white mb-2">Ready to Experience These Moments?</h2>
			<p class="fst-italic text-white-75 fs-5 mb-4">&ldquo;Kostenloses &amp; unverbindliches Angebot&rdquo;</p>
			<a href="<?php echo esc_url( $contact_url ); ?>#dream-builder" class="sr-btn sr-btn-white-pill">
				<span data-en="Plan My Trip" data-de="Reise planen">Plan My Trip</span>
				<span class="sr-btn-circle-gold"><i class="bi bi-arrow-right"></i></span>
			</a>
		</div>
	</div>
</section>

<div class="modal fade" id="srLightboxModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-centered">
		<div class="modal-content bg-dark text-white border-0 rounded-4 overflow-hidden shadow-lg">
			<div class="position-relative">
				<button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close"></button>
				<img id="srLbImg" src="" alt="" class="w-100 sr-lightbox-img">
			</div>
			<div class="p-3 p-md-4" id="srLbFooter">
				<h4 class="sr-display-sub h5 text-white mb-0" id="srLbTitle"></h4>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();