<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="page-hero page-hero--inner">
	<div class="container">
		<?php woocommerce_page_title(); ?>
		<?php woocommerce_breadcrumb(); ?>
	</div>
</div>
<div class="container section-padding">
	<div class="shop-layout">
		<aside class="shop-sidebar">
			<?php dynamic_sidebar( 'shop-sidebar' ); ?>
		</aside>
		<div class="shop-main">
			<?php
			if ( woocommerce_product_loop() ) {
				do_action( 'woocommerce_before_shop_loop' );
				woocommerce_product_loop_start();
				if ( wc_get_loop_prop( 'total' ) ) {
					while ( have_posts() ) {
						the_post();
						do_action( 'woocommerce_shop_loop' );
						get_template_part( 'template-parts/product-card' );
					}
				}
				woocommerce_product_loop_end();
				do_action( 'woocommerce_after_shop_loop' );
			} else {
				do_action( 'woocommerce_no_products_found' );
			}
			?>
		</div>
	</div>
</div>
<?php get_footer(); ?>
