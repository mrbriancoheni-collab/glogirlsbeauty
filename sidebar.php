<?php
if ( is_woocommerce() || is_shop() || is_product_category() || is_product_tag() ) {
	$sidebar_id = 'shop-sidebar';
} else {
	$sidebar_id = 'blog-sidebar';
}

if ( ! is_active_sidebar( $sidebar_id ) ) {
	return;
}
?>
<div class="sidebar-widgets">
	<?php dynamic_sidebar( $sidebar_id ); ?>
</div>
