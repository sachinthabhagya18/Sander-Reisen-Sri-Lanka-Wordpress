<?php

defined( 'ABSPATH' ) || exit;

function sr_register_cpts() {
	register_post_type( 'sr_destination', array(
		'labels' => array(
			'name'          => __( 'Destinations', 'sanderreisen' ),
			'singular_name' => __( 'Destination', 'sanderreisen' ),
			'add_new_item'  => __( 'Add New Destination', 'sanderreisen' ),
			'edit_item'     => __( 'Edit Destination', 'sanderreisen' ),
		),
		'public'       => true,
		'menu_icon'    => 'dashicons-location-alt',
		'supports'     => array( 'title', 'thumbnail', 'excerpt', 'page-attributes' ),
		'has_archive'  => false,
		'show_in_rest' => false,
	) );

	register_post_type( 'sr_inspiration', array(
		'labels' => array(
			'name'          => __( 'Inspirations', 'sanderreisen' ),
			'singular_name' => __( 'Inspiration', 'sanderreisen' ),
			'add_new_item'  => __( 'Add New Inspiration', 'sanderreisen' ),
			'edit_item'     => __( 'Edit Inspiration', 'sanderreisen' ),
		),
		'public'       => true,
		'menu_icon'    => 'dashicons-palmtree',
		'supports'     => array( 'title', 'thumbnail', 'excerpt', 'page-attributes' ),
		'has_archive'  => false,
		'show_in_rest' => false,
	) );
}
add_action( 'init', 'sr_register_cpts' );

function sr_add_meta_boxes() {
	add_meta_box( 'sr_dest_meta', __( 'Destination Details', 'sanderreisen' ), 'sr_dest_meta_callback', 'sr_destination', 'normal', 'high' );
	add_meta_box( 'sr_insp_meta', __( 'Inspiration Details', 'sanderreisen' ), 'sr_insp_meta_callback', 'sr_inspiration', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'sr_add_meta_boxes' );

function sr_dest_meta_callback( $post ) {
	wp_nonce_field( 'sr_save_meta', 'sr_meta_nonce' );
	$region   = get_post_meta( $post->ID, '_sr_region', true );
	$category = get_post_meta( $post->ID, '_sr_category', true );
	$best     = get_post_meta( $post->ID, '_sr_best_time', true );
	$badge    = get_post_meta( $post->ID, '_sr_badge', true );
	?>
	<p><label><strong>Region:</strong></label><br><input type="text" name="sr_region" value="<?php echo esc_attr( $region ); ?>" class="widefat" placeholder="e.g. Central Highlands"></p>
	<p><label><strong>Category (botany / wildlife / heritage / hill-country / coastal):</strong></label><br><input type="text" name="sr_category" value="<?php echo esc_attr( $category ); ?>" class="widefat" placeholder="botany"></p>
	<p><label><strong>Best Time to Visit:</strong></label><br><input type="text" name="sr_best_time" value="<?php echo esc_attr( $best ); ?>" class="widefat" placeholder="December to April"></p>
	<p><label><strong>Short Tag / Badge:</strong></label><br><input type="text" name="sr_badge" value="<?php echo esc_attr( $badge ); ?>" class="widefat" placeholder="Royal Botanical Heritage"></p>
	<?php
}

function sr_insp_meta_callback( $post ) {
	wp_nonce_field( 'sr_save_meta', 'sr_meta_nonce' );
	$tag      = get_post_meta( $post->ID, '_sr_insp_tag', true );
	$interest = strtolower( trim( (string) get_post_meta( $post->ID, '_sr_insp_interest', true ) ) );
	$keys     = array(
		'botany'   => 'botany (Flora & Gardens)',
		'wildlife' => 'wildlife (Safaris & Nature)',
		'history'  => 'history (Heritage & Culture)',
		'beach'    => 'beach (Coastal & Comfort)',
		'ayurveda' => 'ayurveda (Wellness & Healing)',
	);
	?>
	<p><label><strong>Subtitle / Tag:</strong></label><br><input type="text" name="sr_insp_tag" value="<?php echo esc_attr( $tag ); ?>" class="widefat" placeholder="Rare Flora, Endemic Trees &amp; Medicinal Gardens"></p>
	<p><label><strong>Quiz Pre-select Key:</strong></label><br>
		<select name="sr_insp_interest" class="widefat">
			<?php foreach ( $keys as $val => $lbl ) : ?>
				<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $interest, $val ); ?>><?php echo esc_html( $lbl ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

function sr_save_meta_boxes( $post_id ) {
	if ( ! isset( $_POST['sr_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sr_meta_nonce'] ) ), 'sr_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'sr_region'        => '_sr_region',
		'sr_category'      => '_sr_category',
		'sr_best_time'     => '_sr_best_time',
		'sr_badge'         => '_sr_badge',
		'sr_insp_tag'      => '_sr_insp_tag',
		'sr_insp_interest' => '_sr_insp_interest',
	);

	foreach ( $fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}
}
add_action( 'save_post', 'sr_save_meta_boxes' );

function sr_redirect_legacy_gallery_cpt() {
	if ( is_admin() && isset( $_GET['post_type'] ) && 'sr_gallery' === sanitize_key( wp_unslash( $_GET['post_type'] ) ) ) {
		wp_safe_redirect( admin_url( 'admin.php?page=sr-bulk-gallery' ) );
		exit;
	}
}
add_action( 'admin_init', 'sr_redirect_legacy_gallery_cpt' );

function sr_register_bulk_gallery_menu() {
	add_menu_page(
		__( 'Gallery Photos', 'sanderreisen' ),
		__( 'Gallery', 'sanderreisen' ),
		'manage_options',
		'sr-bulk-gallery',
		'sr_render_bulk_gallery_page',
		'dashicons-format-gallery',
		26
	);
}
add_action( 'admin_menu', 'sr_register_bulk_gallery_menu' );

function sr_bulk_gallery_admin_assets( $hook ) {
	if ( 'toplevel_page_sr-bulk-gallery' !== $hook ) {
		return;
	}
	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'sr_bulk_gallery_admin_assets' );

function sr_render_bulk_gallery_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$saved_notice = false;

	if ( isset( $_POST['sr_bulk_gallery_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sr_bulk_gallery_nonce'] ) ), 'sr_save_bulk_gallery' ) ) {
		$ids        = isset( $_POST['sr_gal_id'] ) ? (array) wp_unslash( $_POST['sr_gal_id'] ) : array();
		$titles     = isset( $_POST['sr_gal_title'] ) ? (array) wp_unslash( $_POST['sr_gal_title'] ) : array();
		$categories = isset( $_POST['sr_gal_cat'] ) ? (array) wp_unslash( $_POST['sr_gal_cat'] ) : array();

		$clean_items = array();
		foreach ( $ids as $idx => $att_id ) {
			$att_id = absint( $att_id );
			if ( ! $att_id ) {
				continue;
			}
			$title = isset( $titles[ $idx ] ) ? sanitize_text_field( $titles[ $idx ] ) : '';
			$cat   = isset( $categories[ $idx ] ) ? sanitize_key( $categories[ $idx ] ) : 'all';
			$clean_items[] = array(
				'id'       => $att_id,
				'title'    => $title,
				'category' => $cat,
			);
		}

		update_option( 'sr_bulk_gallery_photos', $clean_items, false );
		$saved_notice = true;
	}

	$items = get_option( 'sr_bulk_gallery_photos', array() );
	if ( ! is_array( $items ) ) {
		$items = array();
	}

	$cat_options = array(
		'all'          => 'General (All)',
		'botany'       => 'Botany & Flora',
		'wildlife'     => 'Wildlife',
		'heritage'     => 'Heritage & Culture',
		'hill-country' => 'Hill Country',
		'coastal'      => 'Coastal & Ayurveda',
	);
	?>
	<div class="wrap">
		<h1 style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
			<span class="dashicons dashicons-format-gallery" style="font-size:28px;width:28px;height:28px;color:#9E0B0F;"></span>
			<?php esc_html_e( 'Gallery Manager (Bulk Photo Upload)', 'sanderreisen' ); ?>
		</h1>
		<p style="color:#555;margin-bottom:18px;">
			<?php esc_html_e( 'Click "Add / Upload Multiple Photos" to select or upload as many photos as you want at once. Upload/select multiple photos at once. Title is completely optional — leave it blank to display clean photo-only cards, or type a title on any photo you want.', 'sanderreisen' ); ?>
		</p>

		<?php if ( $saved_notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><strong><?php esc_html_e( 'Gallery updated successfully!', 'sanderreisen' ); ?></strong></p></div>
		<?php endif; ?>

		<form method="post" action="">
			<?php wp_nonce_field( 'sr_save_bulk_gallery', 'sr_bulk_gallery_nonce' ); ?>

			<div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:20px;background:#fff;padding:14px 16px;border:1px solid #ddd;border-radius:8px;">
				<button type="button" id="srBulkUploadBtn" class="button button-primary button-large" style="background:#9E0B0F;border-color:#9E0B0F;">
					+ <?php esc_html_e( 'Add / Upload Multiple Photos', 'sanderreisen' ); ?>
				</button>
				<button type="submit" class="button button-secondary button-large">
					<?php esc_html_e( 'Save Gallery', 'sanderreisen' ); ?>
				</button>
				<button type="button" id="srClearAllBtn" class="button button-link-delete" style="margin-left:auto;">
					<?php esc_html_e( 'Clear All Photos', 'sanderreisen' ); ?>
				</button>
			</div>

			<div id="srBulkGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;">
				<?php foreach ( $items as $item ) :
					$att_id = absint( $item['id'] );
					$thumb  = wp_get_attachment_image_url( $att_id, 'medium' );
					if ( ! $thumb ) {
						continue;
					}
					$title  = isset( $item['title'] ) ? $item['title'] : '';
					$cat    = isset( $item['category'] ) ? $item['category'] : 'all';
					?>
					<div class="sr-admin-gal-card" style="background:#fff;border:1px solid #ddd;border-radius:10px;overflow:hidden;position:relative;display:flex;flex-direction:column;">
						<button type="button" class="sr-remove-photo" title="Remove" style="position:absolute;top:8px;right:8px;width:28px;height:28px;border-radius:50%;border:0;background:rgba(158,11,15,0.92);color:#fff;cursor:pointer;font-weight:bold;line-height:1;">&times;</button>
						<img src="<?php echo esc_url( $thumb ); ?>" alt="" style="width:100%;height:155px;object-fit:cover;display:block;background:#f4f4f4;">
						<div style="padding:10px;display:flex;flex-direction:column;gap:8px;">
							<input type="hidden" name="sr_gal_id[]" value="<?php echo esc_attr( $att_id ); ?>">
							<input type="text" name="sr_gal_title[]" value="<?php echo esc_attr( $title ); ?>" placeholder="Optional Title (leave blank for image only)" class="widefat">
							<select name="sr_gal_cat[]" class="widefat">
								<?php foreach ( $cat_options as $val => $label ) : ?>
									<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $cat, $val ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<p id="srEmptyHint" style="<?php echo ! empty( $items ) ? 'display:none;' : ''; ?>background:#fff;border:2px dashed #ccc;border-radius:10px;padding:40px;text-align:center;color:#666;">
				<?php esc_html_e( 'No custom photos added yet. Click "+ Add / Upload Multiple Photos" above to bulk-upload your gallery images.', 'sanderreisen' ); ?>
			</p>

			<p style="margin-top:20px;">
				<button type="submit" class="button button-primary button-large" style="background:#9E0B0F;border-color:#9E0B0F;">
					<?php esc_html_e( 'Save Gallery', 'sanderreisen' ); ?>
				</button>
			</p>
		</form>
	</div>

	<script>
	jQuery(function($) {
		var frame;
		var catOptionsHtml = <?php
			$opts = '';
			foreach ( $cat_options as $val => $label ) {
				$opts .= '<option value="' . esc_attr( $val ) . '">' . esc_html( $label ) . '</option>';
			}
			echo wp_json_encode( $opts );
		?>;

		function toggleEmpty() {
			$('#srEmptyHint').toggle($('#srBulkGrid .sr-admin-gal-card').length === 0);
		}

		$('#srBulkUploadBtn').on('click', function(e) {
			e.preventDefault();
			if (frame) {
				frame.open();
				return;
			}
			frame = wp.media({
				title: 'Select or Upload Multiple Gallery Photos',
				button: { text: 'Add Selected Photos to Gallery' },
				library: { type: 'image' },
				multiple: 'add'
			});

			frame.on('select', function() {
				var selection = frame.state().get('selection');
				selection.each(function(attachment) {
					var data = attachment.toJSON();
					var thumb = (data.sizes && data.sizes.medium) ? data.sizes.medium.url : data.url;
					var cleanTitle = '';
					var card = $(
						'<div class="sr-admin-gal-card" style="background:#fff;border:1px solid #ddd;border-radius:10px;overflow:hidden;position:relative;display:flex;flex-direction:column;">' +
							'<button type="button" class="sr-remove-photo" title="Remove" style="position:absolute;top:8px;right:8px;width:28px;height:28px;border-radius:50%;border:0;background:rgba(158,11,15,0.92);color:#fff;cursor:pointer;font-weight:bold;line-height:1;">&times;</button>' +
							'<img src="" alt="" style="width:100%;height:155px;object-fit:cover;display:block;background:#f4f4f4;">' +
							'<div style="padding:10px;display:flex;flex-direction:column;gap:8px;">' +
								'<input type="hidden" name="sr_gal_id[]" value="">' +
								'<input type="text" name="sr_gal_title[]" value="" placeholder="Optional Title (leave blank for image only)" class="widefat">' +
								'<select name="sr_gal_cat[]" class="widefat">' + catOptionsHtml + '</select>' +
							'</div>' +
						'</div>'
					);
					card.find('img').attr('src', thumb);
					card.find('input[name="sr_gal_id[]"]').val(data.id);
					card.find('input[name="sr_gal_title[]"]').val(cleanTitle);
					$('#srBulkGrid').append(card);
				});
				toggleEmpty();
			});

			frame.open();
		});

		$('#srBulkGrid').on('click', '.sr-remove-photo', function() {
			$(this).closest('.sr-admin-gal-card').remove();
			toggleEmpty();
		});

		$('#srClearAllBtn').on('click', function() {
			if (confirm('Remove all photos from the gallery? Click Save Gallery afterward to confirm.')) {
				$('#srBulkGrid').empty();
				toggleEmpty();
			}
		});
	});
	</script>
	<?php
}
