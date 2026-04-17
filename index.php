<?php get_header(); ?>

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
							<h2 class="blog-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="blog-card__excerpt"><?php the_excerpt(); ?></p>
							<a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm"><?php _e( 'Read More', 'glogirls' ); ?></a>
						</div>
					</article>
					<?php endwhile; ?>
				</div>
				<div class="pagination-wrap">
					<?php the_posts_pagination( [
						'mid_size'           => 2,
						'prev_text'          => '&laquo; ' . __( 'Prev', 'glogirls' ),
						'next_text'          => __( 'Next', 'glogirls' ) . ' &raquo;',
						'before_page_number' => '<span class="screen-reader-text">' . __( 'Page', 'glogirls' ) . ' </span>',
					] ); ?>
				</div>
			<?php else : ?>
				<div class="no-results">
					<h2><?php _e( 'Nothing found', 'glogirls' ); ?></h2>
					<p><?php _e( 'It seems we can\'t find what you\'re looking for. Try searching.', 'glogirls' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</div>
		<aside class="content-sidebar">
			<?php get_sidebar(); ?>
		</aside>
	</div>
</div>

<?php get_footer(); ?>
