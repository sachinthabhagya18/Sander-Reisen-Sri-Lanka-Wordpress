<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="sr-page-header">
	<div class="container-xxl px-3 px-lg-4">
		<span class="sr-eyebrow">JOURNAL &amp; UPDATES</span>
		<h1 class="sr-serif display-5 mb-2"><?php bloginfo( 'name' ); ?></h1>
		<p class="text-muted mb-0"><?php bloginfo( 'description' ); ?></p>
	</div>
</section>

<section class="sr-section bg-white">
	<div class="container-xxl px-3 px-lg-4">
		<?php if ( have_posts() ) : ?>
			<div class="row g-4">
				<?php while ( have_posts() ) : the_post(); ?>
					<div class="col-md-6 col-lg-4">
						<article <?php post_class( 'sr-card h-100 overflow-hidden d-flex flex-column' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="d-block">
									<?php the_post_thumbnail( 'sr-card', array( 'class' => 'w-100 sr-blog-thumb', 'loading' => 'lazy' ) ); ?>
								</a>
							<?php endif; ?>
							<div class="p-4 flex-grow-1 d-flex flex-column justify-content-between">
								<div>
									<div class="small text-muted mb-2"><?php echo esc_html( get_the_date() ); ?></div>
									<h2 class="sr-serif h5 mb-2"><a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none"><?php the_title(); ?></a></h2>
									<p class="small text-muted mb-3"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
								</div>
								<a href="<?php the_permalink(); ?>" class="sr-link-red small fw-semibold text-decoration-none">Read More <i class="bi bi-arrow-right"></i></a>
							</div>
						</article>
					</div>
				<?php endwhile; ?>
			</div>
			<div class="mt-5"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p class="text-muted">No posts found.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
