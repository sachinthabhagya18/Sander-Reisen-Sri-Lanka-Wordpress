<?php

defined( 'ABSPATH' ) || exit;

$GLOBALS['sr_collected_hero_slides'] = array();

function sr_hero_slide_shortcode( $atts ) {
	$a = shortcode_atts( array(
		'num'         => '',
		'short'       => '',
		'eyebrow'     => 'BOUTIQUE TAILOR-MADE TRAVEL · 40+ YEARS OF EXPERTISE',
		'eyebrow_de'  => 'MASSGESCHNEIDERTE REISEN · ÜBER 40 JAHRE ERFAHRUNG',
		'region'      => 'SRI LANKA',
		'title'       => '',
		'title_de'    => '',
		'subtitle'    => '',
		'subtitle_de' => '',
		'image'       => '',
		'thumb'       => '',
		'cta_link'    => '#dream-builder',
	), $atts );

	if ( empty( $a['image'] ) ) {
		return '';
	}

	$idx = count( $GLOBALS['sr_collected_hero_slides'] ) + 1;
	if ( empty( $a['num'] ) ) {
		$a['num'] = sprintf( '%02d', $idx );
	}
	if ( empty( $a['short'] ) ) {
		$a['short'] = strtoupper( $a['title'] ? $a['title'] : ( 'SLIDE ' . $a['num'] ) );
	}
	if ( empty( $a['title_de'] ) ) {
		$a['title_de'] = $a['title'];
	}
	if ( empty( $a['subtitle_de'] ) ) {
		$a['subtitle_de'] = $a['subtitle'];
	}
	if ( empty( $a['thumb'] ) ) {
		$a['thumb'] = $a['image'];
	}

	$GLOBALS['sr_collected_hero_slides'][] = $a;
	return '';
}
add_shortcode( 'sr_hero_slide', 'sr_hero_slide_shortcode' );
add_shortcode( 'sander_hero_slide', 'sr_hero_slide_shortcode' );

function sr_get_hero_slides() {
	$GLOBALS['sr_collected_hero_slides'] = array();
	$sc = trim( get_theme_mod( 'sr_hero_shortcode', '[sc name="hero-slides"]' ) );

	if ( ! empty( $sc ) ) {
		$rendered = do_shortcode( $sc );
		if ( empty( $GLOBALS['sr_collected_hero_slides'] ) && ! empty( $rendered ) && stripos( $rendered, '<img' ) !== false ) {
			preg_match_all( '/<img[^>]+>/i', $rendered, $matches );
			foreach ( $matches[0] as $idx => $img_tag ) {
				preg_match( '/src=["\']([^"\']+)["\']/i', $img_tag, $src );
				preg_match( '/alt=["\']([^"\']*)["\']/i', $img_tag, $alt );
				preg_match( '/title=["\']([^"\']*)["\']/i', $img_tag, $ttl );
				if ( ! empty( $src[1] ) ) {
					$label = ! empty( $alt[1] ) ? $alt[1] : ( 'Destination ' . ( $idx + 1 ) );
					$desc  = ! empty( $ttl[1] ) ? $ttl[1] : 'Tailor-made private journeys guided by forty years of botanical, cultural, and wildlife mastery.';
					$GLOBALS['sr_collected_hero_slides'][] = array(
						'num'         => sprintf( '%02d', $idx + 1 ),
						'short'       => strtoupper( $label ),
						'eyebrow'     => 'BOUTIQUE TAILOR-MADE TRAVEL · 40+ YEARS OF EXPERTISE',
						'eyebrow_de'  => 'MASSGESCHNEIDERTE REISEN · ÜBER 40 JAHRE ERFAHRUNG',
						'region'      => 'SANDER REISEN · SRI LANKA',
						'title'       => $label,
						'title_de'    => $label,
						'subtitle'    => $desc,
						'subtitle_de' => $desc,
						'image'       => $src[1],
						'thumb'       => $src[1],
						'cta_link'    => '#dream-builder',
					);
				}
			}
		}
	}

	if ( ! empty( $GLOBALS['sr_collected_hero_slides'] ) ) {
		return $GLOBALS['sr_collected_hero_slides'];
	}

	return array(
		array(
			'num'      => '01',
			'short'    => 'SRI LANKA',
			'eyebrow'  => 'BOUTIQUE TAILOR-MADE TRAVEL · 40+ YEARS OF EXPERTISE',
			'eyebrow_de' => 'MASSGESCHNEIDERTE REISEN · ÜBER 40 JAHRE ERFAHRUNG',
			'region'   => 'BONNY SUDUSINGHE · 1ST BATCH NTGL',
			'title'    => 'Sri Lanka Through the Eyes of a Master',
			'title_de' => 'Sri Lanka mit den Augen eines Meisters',
			'subtitle' => 'Not a package. A masterpiece. We tailor-make every journey around your interests in botany, wildlife, culture, and unhurried comfort.',
			'subtitle_de' => 'Kein Paket. Ein Meisterwerk. Wir gestalten jede Reise individuell nach Ihren Interessen an Botanik, Tierwelt, Kultur und Komfort.',
			'image'    => 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1800&q=80',
			'thumb'    => 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=320&q=75',
			'cta_link' => '#dream-builder',
		),
		array(
			'num'      => '02',
			'short'    => 'BOTANY & GARDENS',
			'eyebrow'  => 'THE BOTANIST’S EYE · ROYAL GARDENS',
			'eyebrow_de' => 'DAS AUGE DES BOTANIKERS · KÖNIGLICHE GÄRTEN',
			'region'   => 'PERADENIYA & KANDY',
			'title'    => 'Peradeniya',
			'title_de' => 'Peradeniya',
			'subtitle' => 'Stroll flat, shaded botanical avenues among rare orchids, endemic palms, and ancient spice gardens guided by a master naturalist.',
			'subtitle_de' => 'Spazieren Sie auf ebenen, schattigen Gartenwegen zwischen seltenen Orchideen, endemischen Palmen und Gewürzgärten.',
			'image'    => 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1800&q=80',
			'thumb'    => 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=320&q=75',
			'cta_link' => '#destinations',
		),
		array(
			'num'      => '03',
			'short'    => 'WILDLIFE SAFARI',
			'eyebrow'  => 'ETHICAL PRIVATE SAFARIS · LUXURY 4X4',
			'eyebrow_de' => 'ETHISCHE PRIVATSAFARIS · KOMFORT-JEEP',
			'region'   => 'YALA & UDAWALAWE',
			'title'    => 'Wild Sri Lanka',
			'title_de' => 'Wilde Tierwelt',
			'subtitle' => 'Private, unhurried wildlife encounters with elephants, leopards, and endemic birds from comfortable, expertly guided safari vehicles.',
			'subtitle_de' => 'Private, entspannte Begegnungen mit Elefanten, Leoparden und endemischen Vögeln in komfortablen Safari-Fahrzeugen.',
			'image'    => 'https://images.unsplash.com/photo-1564760055775-d63b17a55c44?auto=format&fit=crop&w=1800&q=80',
			'thumb'    => 'https://images.unsplash.com/photo-1564760055775-d63b17a55c44?auto=format&fit=crop&w=320&q=75',
			'cta_link' => '#destinations',
		),
		array(
			'num'      => '04',
			'short'    => 'TEA HIGHLANDS',
			'eyebrow'  => 'SCENIC DRIVES · COLONIAL TEA BUNGALOWS',
			'eyebrow_de' => 'PANORAMAFAHRTEN · TEEPLANTAGEN',
			'region'   => 'NUWARA ELIYA & KANDY HILLS',
			'title'    => 'Hill Country',
			'title_de' => 'Hochland & Tee',
			'subtitle' => 'Breathe cool highland air from serene tea bungalow terraces, winding past emerald plantations and historic colonial estates.',
			'subtitle_de' => 'Genießen Sie die kühle Hochlandluft von ruhigen Teebungalow-Terrassen inmitten smaragdgrüner Plantagen.',
			'image'    => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=1800&q=80',
			'thumb'    => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=320&q=75',
			'cta_link' => '#destinations',
		),
		array(
			'num'      => '05',
			'short'    => 'COASTAL SERENITY',
			'eyebrow'  => 'BOUTIQUE OCEAN VILLAS · CALM HORIZONS',
			'eyebrow_de' => 'BOUTIQUE-VILLEN · RUHIGE KÜSTE',
			'region'   => 'GALLE FORT & SOUTH COAST',
			'title'    => 'Coastal Serenity',
			'title_de' => 'Küstenruhe',
			'subtitle' => 'Unwind in handpicked oceanfront boutique villas, wander historic Dutch colonial lanes in Galle Fort, and savor gentle Indian Ocean sunsets.',
			'subtitle_de' => 'Entspannen Sie in handverlesenen Boutique-Villen am Indischen Ozean und flanieren Sie durch das historische Galle Fort.',
			'image'    => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1800&q=80',
			'thumb'    => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=320&q=75',
			'cta_link' => '#destinations',
		),
	);
}

function sr_get_philosophy_sides() {
	return array(
		array(
			'num'      => '01',
			'label'    => 'Botanical',
			'label_de' => 'Botanisch',
			'desc'     => 'Rare orchids, ancient medicinal flora, and shaded royal botanical garden walks.',
			'desc_de'  => 'Seltene Orchideen, Heilpflanzen und schattige Spaziergänge in königlichen Gärten.',
			'caption'  => 'Peradeniya & Hakgala Gardens',
			'title'    => 'Botanical Sri Lanka',
			'image'    => 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=900&q=80',
		),
		array(
			'num'      => '02',
			'label'    => 'Wildlife',
			'label_de' => 'Tierwelt',
			'desc'     => 'Ethical private 4x4 safaris with wild elephants, leopards, and vibrant endemic birdlife.',
			'desc_de'  => 'Ethische Privatsafaris zu Elefanten, Leoparden und farbenprächtigen endemischen Vögeln.',
			'caption'  => 'Yala & Udawalawe National Parks',
			'title'    => 'Wild & Ethical Safaris',
			'image'    => 'https://images.unsplash.com/photo-1564760055775-d63b17a55c44?auto=format&fit=crop&w=900&q=80',
		),
		array(
			'num'      => '03',
			'label'    => 'Ancient',
			'label_de' => 'Historisch',
			'desc'     => 'Accessible cultural triangle visits — sacred temples, royal water gardens, and 2,000 years of living stories.',
			'desc_de'  => 'Barrierearme Kulturstätten, heilige Tempel und über 2.000 Jahre lebendige Geschichte.',
			'caption'  => 'Anuradhapura, Polonnaruwa & Kandy',
			'title'    => 'The Ancient Soul',
			'image'    => 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=900&q=80',
		),
		array(
			'num'      => '04',
			'label'    => 'Highland',
			'label_de' => 'Hochland',
			'desc'     => 'Cool misty tea estates, private bungalow verandahs, and unhurried scenic drives.',
			'desc_de'  => 'Kühle Teeplantagen, private Veranden und entspannte Panoramafahrten.',
			'caption'  => 'Nuwara Eliya & Hatton Tea Estates',
			'title'    => 'Misty Tea Highlands',
			'image'    => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=900&q=80',
		),
		array(
			'num'      => '05',
			'label'    => 'Coastal',
			'label_de' => 'Küste',
			'desc'     => 'Boutique villas overlooking calm turquoise bays, Ayurveda retreats, and Galle Fort heritage.',
			'desc_de'  => 'Boutique-Villen am ruhigen Ozean, Ayurveda-Erholung und kolonialer Charme in Galle.',
			'caption'  => 'Galle Fort & Bentota Coast',
			'title'    => 'Coastal Serenity',
			'image'    => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
		),
	);
}

function sr_get_destinations() {
	$query = new WP_Query( array(
		'post_type'      => 'sr_destination',
		'posts_per_page' => 8,
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	) );

	if ( $query->have_posts() ) {
		$items = array();
		$idx   = 1;
		while ( $query->have_posts() ) {
			$query->the_post();
			$id      = get_the_ID();
			$badge   = get_post_meta( $id, '_sr_badge', true ) ?: 'Curated Region';
			$items[] = array(
				'num'        => sprintf( '%02d', $idx++ ),
				'title'      => get_the_title(),
				'tab_label'  => $badge,
				'region'     => get_post_meta( $id, '_sr_region', true ) ?: 'Sri Lanka',
				'category'   => get_post_meta( $id, '_sr_category', true ) ?: 'heritage',
				'best_time'  => get_post_meta( $id, '_sr_best_time', true ) ?: 'Year-round',
				'badge'      => $badge,
				'excerpt'    => get_the_excerpt() ?: wp_trim_words( get_the_content(), 22 ),
				'details'    => apply_filters( 'the_content', get_the_content() ),
				'image'      => get_the_post_thumbnail_url( $id, 'sr-card' ) ?: 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1200&q=80',
				'highlights' => array(
					'Private luxury air-conditioned vehicle',
					'National Guide Lecturer & Chauffeur',
					'Accessible, gentle walking routes',
					'100% tailored to your pace',
				),
			);
		}
		wp_reset_postdata();
		return $items;
	}

	return array(
		array(
			'num'        => '01',
			'title'      => 'Peradeniya Royal Botanical Gardens',
			'tab_label'  => 'Botanical Heritage',
			'region'     => 'Kandy · Central Highlands',
			'category'   => 'botany',
			'best_time'  => 'Dec – Apr · 3 Hours',
			'badge'      => 'Botany & Flora',
			'excerpt'    => 'Stroll flat, palm-lined avenues among 4,000+ rare plant species, orchid houses, and historic spice collections.',
			'details'    => '<p>Guided personally through the 147-acre Royal Botanic Gardens, guests discover endemic Sri Lankan flora, medicinal plants, and century-old Javan fig trees along completely level, shaded walkways.</p>',
			'image'      => 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1200&q=80',
			'highlights' => array(
				'Level, shaded botanical avenues',
				'Rare endemic orchid collection',
				'40-year naturalist storytelling',
				'Private unhurried morning visit',
			),
		),
		array(
			'num'        => '02',
			'title'      => 'Udawalawe & Yala Wildlife Safaris',
			'tab_label'  => 'Wildlife Safari',
			'region'     => 'Southern Wilderness',
			'category'   => 'wildlife',
			'best_time'  => 'Feb – Jul · Half Day',
			'badge'      => 'Ethical Safari',
			'excerpt'    => 'Unhurried private 4x4 safaris offering close, respectful sightings of wild Asian elephants, leopards, and endemic birds.',
			'details'    => '<p>Travel in cushioned, private safari jeeps with both your National Guide Lecturer and an experienced tracker. We avoid crowded park corridors so you enjoy wildlife in calm silence.</p>',
			'image'      => 'https://images.unsplash.com/photo-1564760055775-d63b17a55c44?auto=format&fit=crop&w=1200&q=80',
			'highlights' => array(
				'Private cushioned 4x4 safari jeep',
				'Low-traffic ethical wildlife zones',
				'Wild elephant herds & birdlife',
				'Dedicated guide & expert tracker',
			),
		),
		array(
			'num'        => '03',
			'title'      => 'Sigiriya & Ancient Royal Cities',
			'tab_label'  => 'UNESCO Heritage',
			'region'     => 'Cultural Triangle',
			'category'   => 'heritage',
			'best_time'  => 'Jan – Apr · Full Day',
			'badge'      => 'UNESCO Heritage',
			'excerpt'    => 'Explore 2,500 years of civilization across monumental stupas, sacred trees, and Sigiriya’s serene royal water gardens.',
			'details'    => '<p>Walk flat, shaded monastic paths in Anuradhapura and Polonnaruwa, and admire the Sigiriya Royal Water Gardens from scenic viewpoints without any strenuous climbs required.</p>',
			'image'      => 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1200&q=80',
			'highlights' => array(
				'Accessible water garden walks',
				'Anuradhapura & Polonnaruwa ruins',
				'Academic historical narratives',
				'Private shaded rest stops',
			),
		),
		array(
			'num'        => '04',
			'title'      => 'Ceylon Tea Estates & Colonial Living',
			'tab_label'  => 'Tea Culture',
			'region'     => 'Nuwara Eliya & Hatton',
			'category'   => 'hill-country',
			'best_time'  => 'Jan – Apr · 2 to 3 Hours',
			'badge'      => 'Tea Culture',
			'excerpt'    => 'Walk emerald estates, experience orthodox Ceylon tea crafting, and unwind on historic colonial bungalow verandahs.',
			'details'    => '<p>Enjoy unhurried scenic drives through emerald tea hills with stops at historic factories and serene boutique planter bungalows offering sweeping valley views from safe terraces.</p>',
			'image'      => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=1200&q=80',
			'highlights' => array(
				'Working orthodox tea factory tour',
				'Private single-estate tea tasting',
				'Historic colonial estate bungalows',
				'Hakgala highland botanical walk',
			),
		),
		array(
			'num'        => '05',
			'title'      => 'Kandy Sacred City & Lakefront',
			'tab_label'  => 'Sacred Capital',
			'region'     => 'Central Province',
			'category'   => 'heritage',
			'best_time'  => 'Dec – Apr · Half Day',
			'badge'      => 'Royal Capital',
			'excerpt'    => 'Sri Lanka’s lakeside hill capital home to the Temple of the Sacred Tooth Relic and living Kandyan craftsmanship.',
			'details'    => '<p>Experience the evening ceremony at the Temple of the Sacred Tooth Relic with insider historical context, private lake-view terraces, and authentic artisan visits away from tourist traps.</p>',
			'image'      => 'https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?auto=format&fit=crop&w=1200&q=80',
			'highlights' => array(
				'Temple of the Sacred Tooth Relic',
				'Tranquil Kandy Lake promenade',
				'Zero forced shopping stops',
				'Private cultural performance',
			),
		),
		array(
			'num'        => '06',
			'title'      => 'Galle Fort & Southern Coast',
			'tab_label'  => 'Ocean & Coast',
			'region'     => 'Galle & Bentota',
			'category'   => 'coastal',
			'best_time'  => 'Nov – Apr · 2 to 3 Days',
			'badge'      => 'Ocean & Coast',
			'excerpt'    => 'A living 16th-century UNESCO seaside fort with level cobblestone lanes, Dutch colonial boutiques, and tranquil turquoise bays.',
			'details'    => '<p>Conclude your journey at an exclusive coastal villa, with private sunset walks along Galle Fort ramparts and calm mangrove boat excursions.</p>',
			'image'      => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
			'highlights' => array(
				'UNESCO 16th-century Dutch Fort',
				'Boutique oceanfront luxury villas',
				'Gentle mangrove river safari',
				'Sunset rampart heritage walk',
			),
		),
		array(
			'num'        => '07',
			'title'      => 'Sinharaja Rainforest & Spice Groves',
			'tab_label'  => 'Endemic Nature',
			'region'     => 'Southwest Rainforest',
			'category'   => 'botany',
			'best_time'  => 'Jan – Apr · Half Day',
			'badge'      => 'Endemic Nature',
			'excerpt'    => 'Discover Sri Lanka’s UNESCO biosphere reserve and aromatic spice groves along curated, accessible forest fringe trails.',
			'details'    => '<p>Explore the rich biodiversity of Sri Lanka’s lowland rainforest fringe with Bonny’s deep botanical expertise, identifying rare medicinal plants, butterflies, and endemic birds safely.</p>',
			'image'      => 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=1200&q=80',
			'highlights' => array(
				'UNESCO rainforest fringe walks',
				'Endemic birds & butterflies',
				'Authentic cinnamon & spice study',
				'Safe, unhurried guided pacing',
			),
		),
		array(
			'num'        => '08',
			'title'      => 'Ayurveda & Coastal Wellness Retreats',
			'tab_label'  => 'Ayurveda & Spa',
			'region'     => 'Southwest Sanctuary',
			'category'   => 'coastal',
			'best_time'  => 'Year-round · 3 to 7 Days',
			'badge'      => 'Wellness & Leisure',
			'excerpt'    => 'Restore body and mind at certified boutique Ayurvedic sanctuaries overlooking palm-fringed Indian Ocean beaches.',
			'details'    => '<p>Unwind with personalized Ayurvedic physician consultations, herbal oil therapies, gentle yoga pavilions, and bespoke nutritious cuisine in serene, private garden resorts.</p>',
			'image'      => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1200&q=80',
			'highlights' => array(
				'Certified Ayurvedic physicians',
				'Private oceanfront wellness suites',
				'Tailored herbal spa therapies',
				'Peaceful, crowd-free sanctuaries',
			),
		),
	);
}

function sr_get_inspirations() {
	$query = new WP_Query( array(
		'post_type'      => 'sr_inspiration',
		'posts_per_page' => 12,
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	) );

	if ( $query->have_posts() ) {
		$items = array();
		while ( $query->have_posts() ) {
			$query->the_post();
			$id = get_the_ID();
			$title_txt = get_the_title();
			$items[] = array(
				'title'    => $title_txt,
				'title_de' => $title_txt,
				'tag'      => get_post_meta( $id, '_sr_insp_tag', true ) ?: 'Tailor-Made Theme',
				'interest' => get_post_meta( $id, '_sr_insp_interest', true ) ?: 'botany',
				'excerpt'  => get_the_excerpt() ?: wp_trim_words( get_the_content(), 24 ),
				'image'    => get_the_post_thumbnail_url( $id, 'sr-card' ) ?: 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=800&q=80',
			);
		}
		wp_reset_postdata();
		return $items;
	}

	return array(
		array(
			'title'    => "The Botanist's Eye",
			'title_de' => 'Das Auge des Botanikers',
			'tag'      => 'Rare Flora, Endemic Trees & Medicinal Gardens',
			'interest' => 'botany',
			'excerpt'  => "Discover Sri Lanka's rare flora, royal botanical gardens, and ancient medicinal plants through the lens of an expert naturalist.",
			'image'    => 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'title'    => 'Wildlife in the Wild',
			'title_de' => 'Tierwelt in Freiheit',
			'tag'      => 'Private Safaris & Ethical Encounters',
			'interest' => 'wildlife',
			'excerpt'  => "Private, ethical encounters with the island's majestic inhabitants — from leopard and elephant safaris to rare bird sightings in absolute comfort.",
			'image'    => 'https://images.unsplash.com/photo-1564760055775-d63b17a55c44?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'title'    => 'The Ancient Soul',
			'title_de' => 'Die alte Seele',
			'tag'      => 'Accessible Heritage Sites & Historical Narratives',
			'interest' => 'history',
			'excerpt'  => 'Walk through history with accessible visits to sacred heritage sites. Uncover the stories, architecture, and legends that shaped a civilization.',
			'image'    => 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'title'    => 'Coastal Serenity',
			'title_de' => 'Küstenruhe',
			'tag'      => 'Exclusive Villas & Relaxed Beach Life',
			'interest' => 'beach',
			'excerpt'  => 'Relax in exclusive boutique villas overlooking the Indian Ocean. Enjoy calm bays, colonial Galle Fort walks, and the gentle pace of island life.',
			'image'    => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'title'    => 'Ayurveda & Wellness',
			'title_de' => 'Ayurveda & Wellness',
			'tag'      => 'Traditional Healing & Rejuvenation',
			'interest' => 'ayurveda',
			'excerpt'  => 'Authentic physician-led Ayurvedic retreats in serene tropical sanctuaries, combining herbal therapies, balanced cuisine, and restorative calm.',
			'image'    => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=800&q=80',
		),
		array(
			'title'    => 'Comfort & Leisure',
			'title_de' => 'Komfort & Genuss',
			'tag'      => 'Luxury Villas, Scenic Drives & Premium Service',
			'interest' => 'beach',
			'excerpt'  => 'Unhurried scenic drives in spacious air-conditioned vehicles, handpicked colonial tea bungalows, and seamless care by a Guide + Chauffeur team.',
			'image'    => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=800&q=80',
		),
	);
}

function sr_get_gallery_items() {
	$bulk_items = get_option( 'sr_bulk_gallery_photos', array() );
	if ( is_array( $bulk_items ) && ! empty( $bulk_items ) ) {
		$photos = array();
		foreach ( $bulk_items as $row ) {
			$att_id = isset( $row['id'] ) ? absint( $row['id'] ) : 0;
			if ( ! $att_id ) {
				continue;
			}
			$img_large = wp_get_attachment_image_url( $att_id, 'large' );
			$img_full  = wp_get_attachment_image_url( $att_id, 'full' );
			if ( ! $img_large ) {
				continue;
			}
			$photos[] = array(
				'title'    => isset( $row['title'] ) ? $row['title'] : '',
				'category' => ! empty( $row['category'] ) ? $row['category'] : 'all',
				'image'    => $img_large,
				'full'     => $img_full ? $img_full : $img_large,
			);
		}
		if ( ! empty( $photos ) ) {
			return array( 'photos' => $photos, 'videos' => array() );
		}
	}

	$photos = array(
		array(
			'title'    => 'Royal Palm Avenues of Peradeniya',
			'category' => 'botany',
			'image'    => 'https://images.unsplash.com/photo-1546708973-b339540b5162?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'Wild Asian Elephants in Calm Savanna',
			'category' => 'wildlife',
			'image'    => 'https://images.unsplash.com/photo-1564760055775-d63b17a55c44?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'Ancient Royal Water Gardens',
			'category' => 'heritage',
			'image'    => 'https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'Emerald Ceylon Tea Estates at Morning Mist',
			'category' => 'hill-country',
			'image'    => 'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'Golden Tranquility along the Southern Coast',
			'category' => 'coastal',
			'image'    => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'Kandy Lake & Temple of the Tooth Relic',
			'category' => 'heritage',
			'image'    => 'https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'Endemic Tropical Flora & Spice Blossoms',
			'category' => 'botany',
			'image'    => 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'Ayurvedic Herbal Wellness Sanctuary',
			'category' => 'coastal',
			'image'    => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1000&q=80',
		),
		array(
			'title'    => 'Sri Lankan Leopard Resting in Golden Light',
			'category' => 'wildlife',
			'image'    => 'https://images.unsplash.com/photo-1456926631375-92c8ce872def?auto=format&fit=crop&w=1000&q=80',
		),
	);

	return array( 'photos' => $photos, 'videos' => array() );
}
