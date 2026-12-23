<?php

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="sr-inner-hero" style="background-image:url('https://images.unsplash.com/photo-1588598198321-9735fd52455b?auto=format&fit=crop&w=1600&q=80');">
		<div class="sr-inner-hero-overlay"></div>
		<div class="container-xxl px-3 px-lg-4 position-relative text-center text-white">
			<h1 class="sr-serif display-4 text-white mb-2"><?php the_title(); ?></h1>
			<div class="sr-breadcrumb-pill d-inline-flex align-items-center gap-2">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white text-decoration-none"><i class="bi bi-house-door me-1"></i>Home</a>
				<span>/</span>
				<span><?php the_title(); ?></span>
			</div>
		</div>
	</section>

	<section class="sr-section bg-white">
		<div class="container-xxl px-3 px-lg-4">
			<div class="sr-prose mx-auto">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
