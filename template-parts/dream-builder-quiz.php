<?php

defined( 'ABSPATH' ) || exit;

$cf7_shortcode = trim( sr_option( 'sr_cf7_shortcode', '' ) );
$variant       = isset( $args['variant'] ) ? $args['variant'] : 'light';
?>
<div class="sr-cf7-container sr-cf7-<?php echo esc_attr( $variant ); ?>">
	<?php
	if ( ! empty( $cf7_shortcode ) && shortcode_exists( 'contact-form-7' ) ) {
		echo do_shortcode( wp_kses_post( $cf7_shortcode ) );
	} else {
		?>
		<div class="p-4 rounded-4 border <?php echo 'crimson' === $variant ? 'border-white border-opacity-25 text-white' : 'bg-light text-dark'; ?>">
			<h4 class="sr-serif h5 mb-2 <?php echo 'crimson' === $variant ? 'text-white' : 'text-sr-red'; ?>">Contact Form 7 Shortcode Required</h4>
			<p class="small mb-2 <?php echo 'crimson' === $variant ? 'text-white-75' : 'text-muted'; ?>">
				To display your Dream Builder Inquiry Form here:
			</p>
			<ol class="small mb-0 ps-3 <?php echo 'crimson' === $variant ? 'text-white-75' : 'text-muted'; ?>">
				<li>Paste the form markup from <code>cf7-dream-builder-code.txt</code> into your <strong>Contact Form 7</strong> form and click Save.</li>
				<li>Copy your CF7 shortcode (e.g. <code>[contact-form-7 id="123" title="Dream Builder"]</code>).</li>
				<li>Paste it in <strong>Appearance &rarr; Customize &rarr; Sander Reisen Settings &rarr; Dream Builder Quiz (Contact Form 7)</strong> and Publish.</li>
			</ol>
		</div>
		<?php
	}
	?>
</div>
