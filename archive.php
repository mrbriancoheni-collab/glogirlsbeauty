<?php get_header(); ?>

<div class="page-hero page-hero--inner">
	<div class="container">
		<h1 class="page-hero__title">
			<?php
			if ( is_category() ) {
				echo single_cat_title( '', false );
			} elseif ( is_tag() ) {
				printf( __( 'Tag: %s', 'glogirls' ), single_tag_title( '', false ) );
			} elseif ( is_author() ) {
				printf( __( 'Author: %s', 'glogirls' ), get_the_author() );
			} elseif ( is_date() ) {
				echo get_the_date( 'F Y' );
			} else {
				_e( 'Archives', 'glogirls' );
			}
			?>
		</h1>
	</div>
</div>

<div class="container section-padding">
	<div class="content-layout">
		<div class="content-main">
			<?php if ( have_posts() ) : ?>
				<div class="blog-grid">
					<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="blog-card__image-link">
							<?php the_post_thumbnail( 'glogirls-category', [ 'class' => 'blog-card__image', 'alt' => get_the_title() ] ); ?>
						</a>
						<?php endif; ?>
						<div class="blog-card__content">
							<div class="blog-card__meta">
								<span class="blog-card__cat"><?php the_category( ', ' ); ?></span>
								<span class="blog-card__date"><?php echo get_the_date(); ?></span>
							</div>
							<h2 class="blog-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="blog-card__excerpt"><?php the_excerpt(); ?></p>
							<a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm"><?php _e( 'Read More', 'glogirls' ); ?></a>
						</div>
					</article>
					<?php endwhile; ?>
				</div>
				<div class="pagination-wrap">
					<?php the_posts_pagination( [ 'mid_size' => 2 ] ); ?>
				</div>
			<?php else : ?>
				<p><?php _e( 'No posts found.', 'glogirls' ); ?></p>
			<?php endif; ?>
		</div>
		<aside class="content-sidebar">
			<?php get_sidebar( 'blog' ); ?>
		</aside>
	</div>
</div>

<?php get_footer(); ?>
