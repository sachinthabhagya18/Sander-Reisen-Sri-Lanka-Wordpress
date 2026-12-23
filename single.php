<?php

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="sr-page-header">
		<div class="container-xxl px-3 px-lg-4">
			<span class="sr-eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
			<h1 class="sr-serif display-5 mb-0"><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="sr-section bg-white">
		<div class="container-xxl px-3 px-lg-4">
			<div class="sr-prose mx-auto">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mb-4 rounded-4 overflow-hidden">
						<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid w-100' ) ); ?>
					</div>
				<?php endif; ?>
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
