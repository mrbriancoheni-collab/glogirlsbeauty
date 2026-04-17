<?php
/**
 * Product Card Template Part
 */
if ( ! class_exists( 'WooCommerce' ) ) return;

if ( ! isset( $product ) ) {
	global $product;
}
if ( ! is_a( $product, 'WC_Product' ) ) {
	$product = wc_get_product( get_the_ID() );
}
if ( ! $product ) return;

$is_on_sale    = $product->is_on_sale();
$is_new        = ( time() - strtotime( $product->get_date_created() ) ) < ( 30 * DAY_IN_SECONDS );
$avg_rating    = $product->get_average_rating();
$review_count  = $product->get_review_count();
$sale_pct      = glogirls_sale_percentage( $product );
?>
<div class="product-card" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">

	<!-- Badges -->
	<div class="product-card__badges" aria-label="<?php esc_attr_e( 'Product badges', 'glogirls' ); ?>">
		<?php if ( $is_on_sale && $sale_pct ) : ?>
			<span class="badge badge--sale">-<?php echo esc_html( $sale_pct ); ?></span>
		<?php endif; ?>
		<?php if ( $is_new ) : ?>
			<span class="badge badge--new"><?php _e( 'New', 'glogirls' ); ?></span>
		<?php endif; ?>
		<?php if ( $product->is_featured() && ! $is_on_sale ) : ?>
			<span class="badge badge--featured"><?php _e( 'Top Pick', 'glogirls' ); ?></span>
		<?php endif; ?>
	</div>

	<!-- Wishlist button -->
	<button class="product-card__wishlist" aria-label="<?php esc_attr_e( 'Add to Wishlist', 'glogirls' ); ?>">
		<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
			<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
		</svg>
	</button>

	<!-- Image -->
	<a href="<?php the_permalink(); ?>" class="product-card__image-link" tabindex="-1" aria-hidden="true">
		<div class="product-card__image-wrap">
			<?php if ( $product->get_image_id() ) : ?>
				<?php echo $product->get_image( 'glogirls-product', [ 'class' => 'product-card__image', 'alt' => get_the_title() ] ); ?>
			<?php else : ?>
				<div class="product-card__image product-card__image--placeholder">
					<span>✨</span>
				</div>
			<?php endif; ?>
		</div>
		<!-- Quick View overlay -->
		<div class="product-card__overlay">
			<span class="product-card__quick-view"><?php _e( 'Quick View', 'glogirls' ); ?></span>
		</div>
	</a>

	<!-- Content -->
	<div class="product-card__content">

		<!-- Category -->
		<?php
		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) :
			$term = $terms[0];
		?>
			<a href="<?php echo esc_url( glogirls_term_url( $term ) ); ?>" class="product-card__cat">
				<?php echo esc_html( $term->name ); ?>
			</a>
		<?php endif; ?>

		<!-- Title -->
		<h3 class="product-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<!-- Rating -->
		<?php if ( $avg_rating > 0 ) : ?>
		<div class="product-card__rating" aria-label="<?php echo esc_attr( sprintf( __( 'Rated %s out of 5', 'glogirls' ), $avg_rating ) ); ?>">
			<?php echo glogirls_star_rating( $avg_rating ); ?>
			<span class="rating-count">(<?php echo esc_html( $review_count ); ?>)</span>
		</div>
		<?php endif; ?>

		<!-- Price & Actions -->
		<div class="product-card__footer">
			<div class="product-card__price">
				<?php echo $product->get_price_html(); ?>
			</div>

			<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
				<?php if ( $product->is_type( 'simple' ) ) : ?>
					<button
						class="btn-atc"
						data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
						aria-label="<?php echo esc_attr( sprintf( __( 'Add %s to cart', 'glogirls' ), get_the_title() ) ); ?>"
					>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
							<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
							<line x1="3" y1="6" x2="21" y2="6"/>
							<path d="M16 10a4 4 0 0 1-8 0"/>
						</svg>
					</button>
				<?php else : ?>
					<a href="<?php the_permalink(); ?>" class="btn-atc btn-atc--select" aria-label="<?php echo esc_attr( sprintf( __( 'Select options for %s', 'glogirls' ), get_the_title() ) ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
					</a>
				<?php endif; ?>
			<?php elseif ( ! $product->is_in_stock() ) : ?>
				<span class="out-of-stock-label"><?php _e( 'Out of Stock', 'glogirls' ); ?></span>
			<?php endif; ?>
		</div>

	</div><!-- /.product-card__content -->
</div><!-- /.product-card -->
