<?php get_header(); ?>

<div class="page-hero page-hero--inner">
	<div class="container">
		<h1 class="page-hero__title"><?php the_title(); ?></h1>
		<?php
		if ( function_exists( 'woocommerce_breadcrumb' ) ) {
			woocommerce_breadcrumb();
		}
		?>
	</div>
</div>

<div class="container section-padding">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php get_footer(); ?>
