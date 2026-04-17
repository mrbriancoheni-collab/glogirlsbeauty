<?php
if ( class_exists( 'WooCommerce' ) ) {
	$shop_url    = get_permalink( wc_get_page_id( 'shop' ) );
	$cart_url    = wc_get_cart_url();
	$account_url = get_permalink( get_option( 'woocommerce_myaccount_page_id' ) );
	$cart_count  = is_object( WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
} else {
	$shop_url    = home_url( '/shop' );
	$cart_url    = home_url( '/cart' );
	$account_url = home_url( '/my-account' );
	$cart_count  = 0;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php if ( function_exists( 'wp_body_open' ) ) wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php _e( 'Skip to content', 'glogirls' ); ?></a>

<!-- ===================== TOP PROMO BAR ===================== -->
<div class="promo-bar" id="promo-bar">
	<div class="container">
		<div class="promo-bar__inner">
			<p class="promo-bar__text">
				<?php echo wp_kses_post( get_theme_mod( 'glogirls_promo_text', '✨ Free Shipping on Orders Over $50 | Use Code: <strong>GLOGIRLS10</strong> for 10% Off ✨' ) ); ?>
			</p>
			<button class="promo-bar__close" aria-label="<?php esc_attr_e( 'Close promo bar', 'glogirls' ); ?>">&#10005;</button>
		</div>
	</div>
</div>

<!-- ===================== SITE HEADER ===================== -->
<header class="site-header" id="site-header" role="banner">
	<div class="container">
		<div class="site-header__inner">

			<!-- Logo -->
			<div class="site-header__logo">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-logo" rel="home">
						<span class="text-logo__glo">Glo</span><span class="text-logo__girls">Girls</span>
						<small>Beauty Supply</small>
					</a>
				<?php endif; ?>
			</div>

			<!-- Primary Navigation -->
			<nav class="site-header__nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary', 'glogirls' ); ?>">
				<ul class="nav-menu" id="primary-menu">

					<li class="nav-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Home', 'glogirls' ); ?></a></li>

					<!-- Shop mega-dropdown -->
					<li class="nav-item nav-item--has-mega">
						<a href="<?php echo esc_url( $shop_url ); ?>" class="nav-link">
							<?php _e( 'Shop', 'glogirls' ); ?>
							<span class="nav-arrow">&#8964;</span>
						</a>
						<div class="mega-menu">
							<div class="container">
								<div class="mega-menu__grid">
									<div class="mega-menu__col">
										<h4 class="mega-menu__heading"><?php _e( 'Hair Care', 'glogirls' ); ?></h4>
										<ul>
											<li><a href="<?php echo esc_url( glogirls_term_url( 'shampoo-conditioner', 'product_cat' ) ); ?>"><?php _e( 'Shampoo & Conditioner', 'glogirls' ); ?></a></li>
											<li><a href="<?php echo esc_url( glogirls_term_url( 'hair-treatments', 'product_cat' ) ); ?>"><?php _e( 'Treatments & Masks', 'glogirls' ); ?></a></li>
											<li><a href="<?php echo esc_url( glogirls_term_url( 'hair-styling', 'product_cat' ) ); ?>"><?php _e( 'Styling Products', 'glogirls' ); ?></a></li>
											<li><a href="<?php echo esc_url( glogirls_term_url( 'hair-color', 'product_cat' ) ); ?>"><?php _e( 'Hair Color', 'glogirls' ); ?></a></li>
											<li><a href="<?php echo esc_url( glogirls_term_url( 'wigs-extensions', 'product_cat' ) ); ?>"><?php _e( 'Wigs & Extensions', 'glogirls' ); ?></a></li>
										</ul>
									</div>
									<div class="mega-menu__col">
										<h4 class="mega-menu__heading"><?php _e( 'Skin Care', 'glogirls' ); ?></h4>
										<ul>
											<li><a href="#"><?php _e( 'Cleansers & Toners', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Moisturizers', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Serums & Oils', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Sunscreen & SPF', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Body Care', 'glogirls' ); ?></a></li>
										</ul>
									</div>
									<div class="mega-menu__col">
										<h4 class="mega-menu__heading"><?php _e( 'Makeup', 'glogirls' ); ?></h4>
										<ul>
											<li><a href="#"><?php _e( 'Foundation & Concealer', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Lip Color', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Eyes', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Bronzer & Highlight', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Brushes & Tools', 'glogirls' ); ?></a></li>
										</ul>
									</div>
									<div class="mega-menu__col">
										<h4 class="mega-menu__heading"><?php _e( 'Nails', 'glogirls' ); ?></h4>
										<ul>
											<li><a href="#"><?php _e( 'Nail Polish', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Gel & Acrylics', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Nail Art', 'glogirls' ); ?></a></li>
											<li><a href="#"><?php _e( 'Nail Tools', 'glogirls' ); ?></a></li>
										</ul>
									</div>
									<div class="mega-menu__featured">
										<div class="mega-menu__promo">
											<span class="mega-menu__promo-label"><?php _e( 'New Arrivals', 'glogirls' ); ?></span>
											<h5><?php _e( 'Fresh Glo Drops 🌟', 'glogirls' ); ?></h5>
											<a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $shop_url ) ); ?>" class="btn btn-primary"><?php _e( 'Shop New', 'glogirls' ); ?></a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</li>

					<li class="nav-item"><a href="#"><?php _e( 'Brands', 'glogirls' ); ?></a></li>
					<li class="nav-item"><a href="#"><?php _e( 'Deals', 'glogirls' ); ?></a></li>
					<?php $about_page = get_page_by_path( 'about' ); ?>
					<li class="nav-item"><a href="<?php echo $about_page ? esc_url( get_permalink( $about_page ) ) : '#'; ?>"><?php _e( 'About', 'glogirls' ); ?></a></li>
					<li class="nav-item"><a href="mailto:glogirlsbeautysupply@gmail.com"><?php _e( 'Contact', 'glogirls' ); ?></a></li>
				</ul>
			</nav>

			<!-- Header Actions -->
			<div class="site-header__actions">

				<!-- Search -->
				<button class="header-icon-btn header-icon-btn--search" aria-label="<?php esc_attr_e( 'Search', 'glogirls' ); ?>" id="search-toggle">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
					</svg>
				</button>

				<!-- Account -->
				<a href="<?php echo esc_url( $account_url ); ?>" class="header-icon-btn" aria-label="<?php esc_attr_e( 'My Account', 'glogirls' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
						<circle cx="12" cy="7" r="4"/>
					</svg>
				</a>

				<!-- Wishlist -->
				<a href="#" class="header-icon-btn" aria-label="<?php esc_attr_e( 'Wishlist', 'glogirls' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
					</svg>
				</a>

				<!-- Cart -->
				<a href="<?php echo esc_url( $cart_url ); ?>" class="header-icon-btn header-icon-btn--cart" aria-label="<?php esc_attr_e( 'Cart', 'glogirls' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
						<line x1="3" y1="6" x2="21" y2="6"/>
						<path d="M16 10a4 4 0 0 1-8 0"/>
					</svg>
					<span class="cart-count"><?php echo $cart_count; ?></span>
				</a>

				<!-- Mobile menu toggle -->
				<button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Menu', 'glogirls' ); ?>" aria-expanded="false">
					<span></span><span></span><span></span>
				</button>
			</div>

		</div><!-- /.site-header__inner -->
	</div><!-- /.container -->

	<!-- Search overlay -->
	<div class="search-overlay" id="search-overlay" role="search" aria-hidden="true">
		<div class="search-overlay__inner">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="search-overlay__form">
				<input type="search" name="s" placeholder="<?php esc_attr_e( 'Search for products, brands...', 'glogirls' ); ?>" class="search-overlay__input" autocomplete="off" value="<?php echo get_search_query(); ?>">
				<input type="hidden" name="post_type" value="product">
				<button type="submit" class="search-overlay__btn" aria-label="<?php esc_attr_e( 'Search', 'glogirls' ); ?>">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
					</svg>
				</button>
			</form>
			<button class="search-overlay__close" id="search-close" aria-label="<?php esc_attr_e( 'Close search', 'glogirls' ); ?>">&#10005;</button>
		</div>
	</div>

</header><!-- /#site-header -->

<!-- Mobile Drawer -->
<div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
	<div class="mobile-drawer__inner">
		<div class="mobile-drawer__header">
			<span class="text-logo"><span class="text-logo__glo">Glo</span><span class="text-logo__girls">Girls</span></span>
			<button class="mobile-drawer__close" id="mobile-drawer-close" aria-label="<?php esc_attr_e( 'Close menu', 'glogirls' ); ?>">&#10005;</button>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'glogirls' ); ?>">
			<ul class="mobile-nav">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Home', 'glogirls' ); ?></a></li>
				<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php _e( 'Shop', 'glogirls' ); ?></a></li>
				<li><a href="#"><?php _e( 'Hair Care', 'glogirls' ); ?></a></li>
				<li><a href="#"><?php _e( 'Skin Care', 'glogirls' ); ?></a></li>
				<li><a href="#"><?php _e( 'Makeup', 'glogirls' ); ?></a></li>
				<li><a href="#"><?php _e( 'Nails', 'glogirls' ); ?></a></li>
				<li><a href="#"><?php _e( 'Brands', 'glogirls' ); ?></a></li>
				<li><a href="#"><?php _e( 'Deals', 'glogirls' ); ?></a></li>
				<li><a href="#"><?php _e( 'About', 'glogirls' ); ?></a></li>
				<li><a href="mailto:glogirlsbeautysupply@gmail.com"><?php _e( 'Contact', 'glogirls' ); ?></a></li>
			</ul>
		</nav>
		<div class="mobile-drawer__actions">
			<a href="<?php echo esc_url( $account_url ); ?>" class="btn btn-secondary"><?php _e( 'My Account', 'glogirls' ); ?></a>
			<a href="<?php echo esc_url( $cart_url ); ?>" class="btn btn-primary"><?php _e( 'View Cart', 'glogirls' ); ?> <span class="cart-count"><?php echo $cart_count; ?></span></a>
		</div>
	</div>
</div>
<div class="mobile-overlay" id="mobile-overlay"></div>

<main id="main-content" class="site-main">
