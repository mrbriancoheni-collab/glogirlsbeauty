<?php
/**
 * WooCommerce main template wrapper.
 */
get_header();
?>
<div class="page-hero page-hero--inner">
	<div class="container">
		<?php woocommerce_page_title(); ?>
		<?php woocommerce_breadcrumb(); ?>
	</div>
</div>
<div class="container section-padding">
	<?php woocommerce_content(); ?>
</div>
<?php get_footer(); ?>
