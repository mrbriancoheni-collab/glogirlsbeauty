<?php
/**
 * Homepage Template
 */
if ( class_exists( 'WooCommerce' ) ) {
	$wc_active = true;
	$shop_url  = get_permalink( wc_get_page_id( 'shop' ) );
} else {
	$wc_active = false;
	$shop_url  = home_url( '/shop' );
}
get_header();
?>

<!-- ===================== HERO SECTION ===================== -->
<section class="hero" aria-label="<?php esc_attr_e( 'Hero', 'glogirls' ); ?>">
	<div class="hero__bg" aria-hidden="true">
		<div class="hero__orb hero__orb--1"></div>
		<div class="hero__orb hero__orb--2"></div>
		<div class="hero__orb hero__orb--3"></div>
		<div class="hero__particles" id="hero-particles"></div>
	</div>

	<div class="container">
		<div class="hero__inner">
			<div class="hero__content">
				<span class="hero__eyebrow">
					<span class="hero__eyebrow-sparkle">✦</span>
					<?php _e( 'Welcome to Glo Girls Beauty Supply', 'glogirls' ); ?>
					<span class="hero__eyebrow-sparkle">✦</span>
				</span>
				<h1 class="hero__heading">
					<?php echo wp_kses_post( get_theme_mod( 'glogirls_hero_heading', '<em>Glow Up</em> Your Beauty Routine' ) ); ?>
				</h1>
				<p class="hero__subheading">
					<?php echo esc_html( get_theme_mod( 'glogirls_hero_subheading', 'Premium beauty supplies for every girl who wants to shine — hair care, skin care, makeup & more.' ) ); ?>
				</p>
				<div class="hero__actions">
					<a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn-primary btn-lg">
						<?php echo esc_html( get_theme_mod( 'glogirls_hero_btn_text', 'Shop Now' ) ); ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
					</a>
					<a href="#featured-products" class="btn btn-white btn-lg">
						<?php _e( 'Explore Products', 'glogirls' ); ?>
					</a>
				</div>
				<div class="hero__stats">
					<div class="hero__stat">
						<strong>5,000+</strong>
						<span><?php _e( 'Products', 'glogirls' ); ?></span>
					</div>
					<div class="hero__stat-divider" aria-hidden="true">✦</div>
					<div class="hero__stat">
						<strong>50+</strong>
						<span><?php _e( 'Brands', 'glogirls' ); ?></span>
					</div>
					<div class="hero__stat-divider" aria-hidden="true">✦</div>
					<div class="hero__stat">
						<strong>10K+</strong>
						<span><?php _e( 'Happy Customers', 'glogirls' ); ?></span>
					</div>
				</div>
			</div>
			<div class="hero__visual" aria-hidden="true">
				<div class="hero__image-frame">
					<div class="hero__image-glow"></div>
					<div class="hero__image-ring hero__image-ring--outer"></div>
					<div class="hero__image-ring hero__image-ring--inner"></div>
					<?php
					$logo_url = get_theme_mod( 'custom_logo' );
					if ( $logo_url ) {
						$logo_src = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
						echo '<img src="' . esc_url( $logo_src ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="hero__logo-img">';
					} else {
						?>
						<div class="hero__logo-placeholder">
							<span class="hero__logo-text"><em>Glo</em>Girls</span>
							<span class="hero__logo-sub">Beauty Supply</span>
						</div>
						<?php
					}
					?>
				</div>
				<div class="hero__float-badge hero__float-badge--top">
					<span class="float-badge-icon">✨</span>
					<div>
						<strong><?php _e( 'New Arrivals', 'glogirls' ); ?></strong>
						<span><?php _e( 'Weekly drops', 'glogirls' ); ?></span>
					</div>
				</div>
				<div class="hero__float-badge hero__float-badge--bottom">
					<span class="float-badge-icon">🎁</span>
					<div>
						<strong><?php _e( 'Free Shipping', 'glogirls' ); ?></strong>
						<span><?php _e( 'Orders over $50', 'glogirls' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="hero__wave" aria-hidden="true">
		<svg viewBox="0 0 1440 80" preserveAspectRatio="none">
			<path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="var(--color-off-white)"/>
		</svg>
	</div>
</section>

<!-- ===================== CATEGORY STRIP ===================== -->
<section class="category-strip section-padding-sm">
	<div class="container">
		<div class="category-strip__grid">
			<?php
			$cats = [
				[ 'icon' => '💆‍♀️', 'name' => __( 'Hair Care',  'glogirls' ), 'slug' => 'hair-care',   'count' => '320+' ],
				[ 'icon' => '✨',     'name' => __( 'Skin Care',  'glogirls' ), 'slug' => 'skin-care',   'count' => '180+' ],
				[ 'icon' => '💄',     'name' => __( 'Makeup',     'glogirls' ), 'slug' => 'makeup',      'count' => '250+' ],
				[ 'icon' => '💅',     'name' => __( 'Nails',      'glogirls' ), 'slug' => 'nails',       'count' => '120+' ],
				[ 'icon' => '🌺',     'name' => __( 'Fragrance',  'glogirls' ), 'slug' => 'fragrance',   'count' => '80+'  ],
				[ 'icon' => '🛁',     'name' => __( 'Bath & Body','glogirls' ), 'slug' => 'bath-body',   'count' => '150+' ],
				[ 'icon' => '🪄',     'name' => __( 'Tools',      'glogirls' ), 'slug' => 'tools',       'count' => '90+'  ],
				[ 'icon' => '🎀',     'name' => __( 'Accessories','glogirls' ), 'slug' => 'accessories', 'count' => '200+' ],
			];
			foreach ( $cats as $cat ) :
				$term_link = get_term_link( $cat['slug'], 'product_cat' );
				$link = is_wp_error( $term_link ) ? '#' : $term_link;
			?>
			<a href="<?php echo esc_url( $link ); ?>" class="category-chip">
				<span class="category-chip__icon"><?php echo $cat['icon']; ?></span>
				<span class="category-chip__name"><?php echo esc_html( $cat['name'] ); ?></span>
				<span class="category-chip__count"><?php echo esc_html( $cat['count'] ); ?></span>
			</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ===================== FEATURED PRODUCTS ===================== -->
<section class="featured-products section-padding" id="featured-products">
	<div class="container">
		<div class="section-header">
			<span class="eyebrow"><?php _e( 'Best Sellers', 'glogirls' ); ?></span>
			<h2><?php _e( 'Fan Favorites ⭐', 'glogirls' ); ?></h2>
			<div class="sparkle-divider" aria-hidden="true"><span>✦</span><span>✦</span><span>✦</span></div>
			<p><?php _e( 'Discover the products our customers can\'t live without.', 'glogirls' ); ?></p>
		</div>

		<?php
		$featured_query = new WP_Query( [
			'post_type'      => 'product',
			'posts_per_page' => 8,
			'meta_query'     => [
				[
					'key'   => '_featured',
					'value' => 'yes',
				],
			],
			'orderby' => 'rand',
		] );

		if ( ! $featured_query->have_posts() ) {
			$featured_query = new WP_Query( [
				'post_type'      => 'product',
				'posts_per_page' => 8,
				'orderby'        => 'popularity',
			] );
		}
		?>

		<div class="products-grid products-grid--4">
			<?php while ( $featured_query->have_posts() ) : $featured_query->the_post(); global $product; ?>
				<?php get_template_part( 'template-parts/product-card' ); ?>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>

		<div class="section-cta">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn-primary">
				<?php _e( 'View All Products', 'glogirls' ); ?>
			</a>
		</div>
	</div>
</section>

<!-- ===================== PROMO BANNER ===================== -->
<section class="promo-banner">
	<div class="promo-banner__inner">
		<div class="promo-banner__bg" aria-hidden="true">
			<div class="promo-banner__orb promo-banner__orb--1"></div>
			<div class="promo-banner__orb promo-banner__orb--2"></div>
		</div>
		<div class="container">
			<div class="promo-banner__content">
				<div class="promo-banner__text">
					<span class="eyebrow-white"><?php _e( 'Limited Time Offer', 'glogirls' ); ?></span>
					<h2><?php _e( 'Get 20% Off Your First Order 🎉', 'glogirls' ); ?></h2>
					<p><?php _e( 'Use code GLOGIRLS20 at checkout. New customers only.', 'glogirls' ); ?></p>
				</div>
				<div class="promo-banner__action">
					<div class="promo-code-box">
						<span><?php _e( 'Code:', 'glogirls' ); ?></span>
						<strong>GLOGIRLS20</strong>
						<button class="copy-code-btn" data-code="GLOGIRLS20" aria-label="<?php esc_attr_e( 'Copy code', 'glogirls' ); ?>">
							<?php _e( 'Copy', 'glogirls' ); ?>
						</button>
					</div>
					<a href="<?php echo esc_url( $shop_url ); ?>" class="btn btn-white btn-lg">
						<?php _e( 'Shop & Save', 'glogirls' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ===================== SHOP BY CATEGORY ===================== -->
<section class="shop-categories section-padding">
	<div class="container">
		<div class="section-header">
			<span class="eyebrow"><?php _e( 'Collections', 'glogirls' ); ?></span>
			<h2><?php _e( 'Shop by Category', 'glogirls' ); ?></h2>
			<div class="sparkle-divider" aria-hidden="true"><span>✦</span><span>✦</span><span>✦</span></div>
		</div>
		<div class="category-bento">
			<div class="category-bento__large">
				<a href="#" class="bento-card bento-card--purple">
					<div class="bento-card__content">
						<span class="bento-card__icon">💆‍♀️</span>
						<h3><?php _e( 'Hair Care', 'glogirls' ); ?></h3>
						<p><?php _e( 'Shampoos, conditioners, treatments & more', 'glogirls' ); ?></p>
						<span class="bento-card__cta"><?php _e( 'Shop Now →', 'glogirls' ); ?></span>
					</div>
				</a>
			</div>
			<div class="category-bento__right">
				<a href="#" class="bento-card bento-card--pink">
					<div class="bento-card__content">
						<span class="bento-card__icon">✨</span>
						<h3><?php _e( 'Skin Care', 'glogirls' ); ?></h3>
						<p><?php _e( 'Glow from the inside out', 'glogirls' ); ?></p>
						<span class="bento-card__cta"><?php _e( 'Shop Now →', 'glogirls' ); ?></span>
					</div>
				</a>
				<a href="#" class="bento-card bento-card--magenta">
					<div class="bento-card__content">
						<span class="bento-card__icon">💄</span>
						<h3><?php _e( 'Makeup', 'glogirls' ); ?></h3>
						<p><?php _e( 'Bold looks for every vibe', 'glogirls' ); ?></p>
						<span class="bento-card__cta"><?php _e( 'Shop Now →', 'glogirls' ); ?></span>
					</div>
				</a>
			</div>
			<div class="category-bento__bottom">
				<a href="#" class="bento-card bento-card--violet">
					<div class="bento-card__content">
						<span class="bento-card__icon">💅</span>
						<h3><?php _e( 'Nails', 'glogirls' ); ?></h3>
						<span class="bento-card__cta"><?php _e( 'Shop Now →', 'glogirls' ); ?></span>
					</div>
				</a>
				<a href="#" class="bento-card bento-card--rose">
					<div class="bento-card__content">
						<span class="bento-card__icon">🛁</span>
						<h3><?php _e( 'Bath & Body', 'glogirls' ); ?></h3>
						<span class="bento-card__cta"><?php _e( 'Shop Now →', 'glogirls' ); ?></span>
					</div>
				</a>
				<a href="#" class="bento-card bento-card--purple-light">
					<div class="bento-card__content">
						<span class="bento-card__icon">🪄</span>
						<h3><?php _e( 'Tools', 'glogirls' ); ?></h3>
						<span class="bento-card__cta"><?php _e( 'Shop Now →', 'glogirls' ); ?></span>
					</div>
				</a>
			</div>
		</div>
	</div>
</section>

<!-- ===================== NEW ARRIVALS ===================== -->
<section class="new-arrivals section-padding" style="background: var(--color-purple-pale);">
	<div class="container">
		<div class="section-header">
			<span class="eyebrow"><?php _e( 'Just Landed', 'glogirls' ); ?></span>
			<h2><?php _e( 'New Arrivals 🌟', 'glogirls' ); ?></h2>
			<div class="sparkle-divider" aria-hidden="true"><span>✦</span><span>✦</span><span>✦</span></div>
			<p><?php _e( 'Fresh drops every week — be the first to glow.', 'glogirls' ); ?></p>
		</div>
		<?php
		$new_query = new WP_Query( [
			'post_type'      => 'product',
			'posts_per_page' => 4,
			'orderby'        => 'date',
			'order'          => 'DESC',
		] );
		?>
		<div class="products-grid products-grid--4">
			<?php while ( $new_query->have_posts() ) : $new_query->the_post(); global $product; ?>
				<?php get_template_part( 'template-parts/product-card' ); ?>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<div class="section-cta">
			<a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $shop_url ) ); ?>" class="btn btn-primary">
				<?php _e( 'See All New Arrivals', 'glogirls' ); ?>
			</a>
		</div>
	</div>
</section>

<!-- ===================== BRANDS / TRUSTED BY ===================== -->
<section class="brands-section section-padding-sm">
	<div class="container">
		<div class="section-header">
			<span class="eyebrow"><?php _e( 'Our Brands', 'glogirls' ); ?></span>
			<h2><?php _e( 'Trusted Brands We Carry', 'glogirls' ); ?></h2>
		</div>
		<div class="brands-ticker">
			<div class="brands-ticker__track">
				<?php
				$brands = [ 'SheaMoisture', 'ORS', 'Cantu', 'Dark & Lovely', 'Carol\'s Daughter', 'Mielle', 'Aunt Jackie\'s', 'As I Am', 'Design Essentials', 'African Pride', 'Garnier', 'L\'Oréal' ];
				foreach ( $brands as $brand ) : ?>
					<span class="brand-chip"><?php echo esc_html( $brand ); ?></span>
				<?php endforeach; ?>
				<?php foreach ( $brands as $brand ) : ?>
					<span class="brand-chip"><?php echo esc_html( $brand ); ?></span>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- ===================== WHY CHOOSE US ===================== -->
<section class="why-us section-padding" style="background: var(--gradient-hero);">
	<div class="container">
		<div class="section-header">
			<span class="eyebrow" style="color: var(--color-pink-light);"><?php _e( 'Why Glo Girls?', 'glogirls' ); ?></span>
			<h2 style="color: white;"><?php _e( 'Beauty Shopping, Elevated ✨', 'glogirls' ); ?></h2>
		</div>
		<div class="why-us__grid">
			<?php
			$features = [
				[ 'icon' => '🚀', 'title' => __( 'Fast Shipping',     'glogirls' ), 'desc' => __( 'Orders ship within 24 hours. Free shipping on orders over $50.', 'glogirls' ) ],
				[ 'icon' => '💯', 'title' => __( '100% Authentic',    'glogirls' ), 'desc' => __( 'Every product is authentic and sourced directly from brands.', 'glogirls' ) ],
				[ 'icon' => '👑', 'title' => __( 'Expert Curation',   'glogirls' ), 'desc' => __( 'Hand-picked products tested by our beauty experts.', 'glogirls' ) ],
				[ 'icon' => '💬', 'title' => __( 'Real Reviews',      'glogirls' ), 'desc' => __( 'Honest reviews from our Glo Girls community.', 'glogirls' ) ],
				[ 'icon' => '🔄', 'title' => __( 'Easy Returns',      'glogirls' ), 'desc' => __( '30-day hassle-free returns on all unopened products.', 'glogirls' ) ],
				[ 'icon' => '🎁', 'title' => __( 'Loyalty Rewards',   'glogirls' ), 'desc' => __( 'Earn points on every purchase and redeem for discounts.', 'glogirls' ) ],
			];
			foreach ( $features as $feature ) : ?>
			<div class="why-card">
				<span class="why-card__icon"><?php echo $feature['icon']; ?></span>
				<h3><?php echo esc_html( $feature['title'] ); ?></h3>
				<p><?php echo esc_html( $feature['desc'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ===================== SALE PRODUCTS ===================== -->
<section class="sale-products section-padding">
	<div class="container">
		<div class="section-header">
			<span class="eyebrow"><?php _e( 'Hot Deals', 'glogirls' ); ?></span>
			<h2><?php _e( 'On Sale Now 🔥', 'glogirls' ); ?></h2>
			<div class="sparkle-divider" aria-hidden="true"><span>✦</span><span>✦</span><span>✦</span></div>
		</div>
		<?php
		$on_sale_ids = $wc_active ? wc_get_product_ids_on_sale() : [];
		$sale_query  = new WP_Query( [
			'post_type'      => 'product',
			'posts_per_page' => 4,
			'post__in'       => $on_sale_ids ?: [ 0 ],
			'orderby'        => 'rand',
		] );
		if ( $sale_query->have_posts() ) : ?>
		<div class="products-grid products-grid--4">
			<?php while ( $sale_query->have_posts() ) : $sale_query->the_post(); global $product; ?>
				<?php get_template_part( 'template-parts/product-card' ); ?>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<div class="section-cta">
			<a href="<?php echo esc_url( add_query_arg( 'on_sale', '1', $shop_url ) ); ?>" class="btn btn-primary">
				<?php _e( 'View All Deals', 'glogirls' ); ?>
			</a>
		</div>
		<?php else : ?>
			<p class="no-products-msg"><?php _e( 'Check back soon for amazing deals!', 'glogirls' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="testimonials section-padding" style="background: var(--color-purple-pale);">
	<div class="container">
		<div class="section-header">
			<span class="eyebrow"><?php _e( 'Customer Love', 'glogirls' ); ?></span>
			<h2><?php _e( 'What Our Glo Girls Say 💜', 'glogirls' ); ?></h2>
			<div class="sparkle-divider" aria-hidden="true"><span>✦</span><span>✦</span><span>✦</span></div>
		</div>
		<div class="testimonials-grid">
			<?php
			$reviews = [
				[
					'name'   => 'Jasmine T.',
					'rating' => 5,
					'text'   => 'I absolutely love Glo Girls! The quality of their hair products is unmatched, and shipping was super fast. My curls have never looked this good! 💜',
					'date'   => '2 days ago',
					'avatar' => 'J',
				],
				[
					'name'   => 'Brianna M.',
					'rating' => 5,
					'text'   => 'This is my go-to beauty supply shop. The selection is amazing and prices are so reasonable. I ordered the Mielle collection and I\'m obsessed! ✨',
					'date'   => '1 week ago',
					'avatar' => 'B',
				],
				[
					'name'   => 'Destiny R.',
					'rating' => 5,
					'text'   => 'Customer service was incredible! I had a question about a product and they responded so quickly. Plus the packaging was so cute and luxurious!',
					'date'   => '2 weeks ago',
					'avatar' => 'D',
				],
				[
					'name'   => 'Kayla P.',
					'rating' => 5,
					'text'   => 'Found so many products I couldn\'t find anywhere else! Glo Girls has everything. Already placed my third order this month 😍',
					'date'   => '3 weeks ago',
					'avatar' => 'K',
				],
			];
			foreach ( $reviews as $review ) : ?>
			<div class="testimonial-card">
				<div class="testimonial-card__stars">
					<?php for ( $i = 0; $i < $review['rating']; $i++ ) : ?>
						<span class="star-gold">★</span>
					<?php endfor; ?>
				</div>
				<p class="testimonial-card__text"><?php echo esc_html( $review['text'] ); ?></p>
				<div class="testimonial-card__author">
					<div class="testimonial-card__avatar"><?php echo esc_html( $review['avatar'] ); ?></div>
					<div>
						<strong><?php echo esc_html( $review['name'] ); ?></strong>
						<span><?php echo esc_html( $review['date'] ); ?></span>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ===================== BEAUTY BLOG ===================== -->
<?php
$blog_posts = new WP_Query( [
	'post_type'      => 'post',
	'posts_per_page' => 3,
	'orderby'        => 'date',
	'order'          => 'DESC',
] );
if ( $blog_posts->have_posts() ) : ?>
<section class="beauty-blog section-padding">
	<div class="container">
		<div class="section-header">
			<span class="eyebrow"><?php _e( 'Beauty Tips', 'glogirls' ); ?></span>
			<h2><?php _e( 'From the Glo Blog ✍️', 'glogirls' ); ?></h2>
			<div class="sparkle-divider" aria-hidden="true"><span>✦</span><span>✦</span><span>✦</span></div>
		</div>
		<div class="blog-grid">
			<?php while ( $blog_posts->have_posts() ) : $blog_posts->the_post(); ?>
			<article class="blog-card">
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
					<h3 class="blog-card__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>
					<p class="blog-card__excerpt"><?php echo glogirls_excerpt( get_the_excerpt(), 18 ); ?></p>
					<a href="<?php the_permalink(); ?>" class="blog-card__link">
						<?php _e( 'Read More', 'glogirls' ); ?> →
					</a>
				</div>
			</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<div class="section-cta">
			<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog' ) ); ?>" class="btn btn-secondary">
				<?php _e( 'View All Posts', 'glogirls' ); ?>
			</a>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
