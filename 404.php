<?php get_header(); ?>

<section class="error-404 section-padding">
	<div class="container text-center">
		<div class="error-404__inner">
			<div class="error-404__icon" aria-hidden="true">✨</div>
			<h1 class="error-404__code">404</h1>
			<h2 class="error-404__title"><?php _e( 'Oops! Page Not Found', 'glogirls' ); ?></h2>
			<p class="error-404__desc">
				<?php _e( 'The page you\'re looking for must have taken a beauty break. Let\'s get you back on track!', 'glogirls' ); ?>
			</p>
			<div class="error-404__actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-lg">
					<?php _e( '← Go Home', 'glogirls' ); ?>
				</a>
				<a href="<?php echo esc_url( ( class_exists('WooCommerce') ? get_permalink( wc_get_page_id('shop') ) : home_url('/shop') ) ); ?>" class="btn btn-secondary btn-lg">
					<?php _e( 'Shop Now', 'glogirls' ); ?>
				</a>
			</div>
			<div class="error-404__search">
				<p><?php _e( 'Or search for what you need:', 'glogirls' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
