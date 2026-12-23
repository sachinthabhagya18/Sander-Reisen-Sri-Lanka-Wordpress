<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="sr-section bg-white text-center" style="padding-top: 9rem; padding-bottom: 7rem;">
	<div class="container-xxl px-3 px-lg-4">
		<span class="sr-eyebrow">404</span>
		<h1 class="sr-serif display-4 mb-3">Page Not Found</h1>
		<p class="text-muted mb-4">The page you are looking for may have been moved. Let us guide you back to Sri Lanka.</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sr-btn sr-btn-primary">Return Home</a>
	</div>
</section>
<?php
get_footer();
