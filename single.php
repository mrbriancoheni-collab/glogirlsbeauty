<?php get_header(); ?>

<div class="container section-padding">
	<div class="content-layout">
		<div class="content-main">
			<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-post__hero">
					<?php the_post_thumbnail( 'glogirls-hero', [ 'class' => 'single-post__image', 'alt' => get_the_title() ] ); ?>
				</div>
				<?php endif; ?>
				<div class="single-post__content">
					<div class="single-post__meta">
						<span><?php the_category( ', ' ); ?></span>
						<span><?php echo get_the_date(); ?></span>
						<span><?php printf( __( 'By %s', 'glogirls' ), get_the_author() ); ?></span>
					</div>
					<h1 class="single-post__title"><?php the_title(); ?></h1>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
					<div class="post-tags">
						<?php the_tags( '<span class="tag-label">' . __( 'Tags:', 'glogirls' ) . '</span> ', ', ' ); ?>
					</div>
					<div class="post-nav">
						<?php
						previous_post_link( '<div class="post-nav__prev">%link</div>', '← %title' );
						next_post_link( '<div class="post-nav__next">%link</div>', '%title →' );
						?>
					</div>
				</div>
			</article>
			<?php endwhile; ?>
		</div>
		<aside class="content-sidebar">
			<?php get_sidebar( 'blog' ); ?>
		</aside>
	</div>
</div>

<?php get_footer(); ?>
