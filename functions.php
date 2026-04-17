<?php
/**
 * Glo Girls Beauty Supply - Theme Functions
 */

defined( 'ABSPATH' ) || exit;

define( 'GLOGIRLS_VERSION', '1.0.0' );
define( 'GLOGIRLS_DIR', get_template_directory() );
define( 'GLOGIRLS_URI', get_template_directory_uri() );

/* ============================================================
   THEME SETUP
   ============================================================ */
function glogirls_setup() {
	load_theme_textdomain( 'glogirls', GLOGIRLS_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
	] );
	add_theme_support( 'custom-logo', [
		'height'      => 80,
		'width'       => 220,
		'flex-width'  => true,
		'flex-height' => true,
	] );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	/* WooCommerce */
	add_theme_support( 'woocommerce', [
		'thumbnail_image_width' => 400,
		'single_image_width'    => 600,
		'product_grid'          => [
			'default_rows'    => 3,
			'min_rows'        => 1,
			'default_columns' => 4,
			'min_columns'     => 1,
			'max_columns'     => 6,
		],
	] );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( [
		'primary'   => __( 'Primary Navigation', 'glogirls' ),
		'footer'    => __( 'Footer Navigation', 'glogirls' ),
		'top-bar'   => __( 'Top Bar Links', 'glogirls' ),
	] );

	add_image_size( 'glogirls-hero',    1920, 900, true );
	add_image_size( 'glogirls-product', 400,  400, true );
	add_image_size( 'glogirls-category', 600, 400, true );
	add_image_size( 'glogirls-thumb',   300,  300, true );
}
add_action( 'after_setup_theme', 'glogirls_setup' );

/* ============================================================
   ENQUEUE STYLES & SCRIPTS
   ============================================================ */
function glogirls_enqueue_assets() {
	// Google Fonts
	wp_enqueue_style(
		'glogirls-google-fonts',
		'https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Nunito:wght@400;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap',
		[],
		null
	);

	// Theme stylesheet
	wp_enqueue_style(
		'glogirls-style',
		get_stylesheet_uri(),
		[ 'glogirls-google-fonts' ],
		GLOGIRLS_VERSION
	);

	// Main CSS
	wp_enqueue_style(
		'glogirls-main',
		GLOGIRLS_URI . '/assets/css/main.css',
		[ 'glogirls-style' ],
		GLOGIRLS_VERSION
	);

	// Main JS
	wp_enqueue_script(
		'glogirls-main',
		GLOGIRLS_URI . '/assets/js/main.js',
		[],
		GLOGIRLS_VERSION,
		true
	);

	wp_localize_script( 'glogirls-main', 'glogirls', [
		'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'glogirls_nonce' ),
		'cartUrl'  => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart' ),
		'currency' => function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '$',
	] );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'glogirls_enqueue_assets' );

/* ============================================================
   WIDGET AREAS
   ============================================================ */
function glogirls_register_sidebars() {
	$shared = [
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	];

	register_sidebar( array_merge( $shared, [
		'name' => __( 'Shop Sidebar', 'glogirls' ),
		'id'   => 'shop-sidebar',
		'description' => __( 'Widgets shown on shop & product pages.', 'glogirls' ),
	] ) );

	register_sidebar( array_merge( $shared, [
		'name' => __( 'Blog Sidebar', 'glogirls' ),
		'id'   => 'blog-sidebar',
		'description' => __( 'Widgets shown on blog pages.', 'glogirls' ),
	] ) );

	register_sidebar( array_merge( $shared, [
		'name' => __( 'Footer Column 1', 'glogirls' ),
		'id'   => 'footer-1',
	] ) );

	register_sidebar( array_merge( $shared, [
		'name' => __( 'Footer Column 2', 'glogirls' ),
		'id'   => 'footer-2',
	] ) );

	register_sidebar( array_merge( $shared, [
		'name' => __( 'Footer Column 3', 'glogirls' ),
		'id'   => 'footer-3',
	] ) );

	register_sidebar( array_merge( $shared, [
		'name' => __( 'Footer Column 4', 'glogirls' ),
		'id'   => 'footer-4',
	] ) );
}
add_action( 'widgets_init', 'glogirls_register_sidebars' );

/* ============================================================
   WOOCOMMERCE CUSTOMIZATIONS
   ============================================================ */

if ( class_exists( 'WooCommerce' ) ) {

	// Remove default WooCommerce styles and use our own
	add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

	// Breadcrumbs defaults
	add_filter( 'woocommerce_breadcrumb_defaults', function( $defaults ) {
		$defaults['delimiter']   = '<span class="bc-sep">&#8250;</span>';
		$defaults['wrap_before'] = '<nav class="woocommerce-breadcrumb" aria-label="breadcrumb"><ol>';
		$defaults['wrap_after']  = '</ol></nav>';
		$defaults['before']      = '<li>';
		$defaults['after']       = '</li>';
		return $defaults;
	} );

	// Product columns
	add_filter( 'loop_shop_columns', function() { return 4; } );
	add_filter( 'loop_shop_per_page', function() { return 12; }, 20 );

	// Related products
	add_filter( 'woocommerce_output_related_products_args', function( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	} );

	// Cart fragments — update cart count via AJAX
	add_filter( 'woocommerce_add_to_cart_fragments', function( $fragments ) {
		ob_start();
		?>
		<span class="cart-count"><?php echo intval( WC()->cart->get_cart_contents_count() ); ?></span>
		<?php
		$fragments['.cart-count'] = ob_get_clean();
		return $fragments;
	} );

} // end if WooCommerce

/* ============================================================
   HELPER FUNCTIONS
   ============================================================ */

/**
 * Safe wrapper for get_term_link() — returns '#' on WP_Error instead
 * of passing the error object to esc_url(), which causes a fatal notice.
 *
 * @param int|string|WP_Term $term
 * @param string             $taxonomy  Required when $term is a slug/ID string.
 * @return string
 */
function glogirls_term_url( $term, $taxonomy = '' ) {
	$link = $taxonomy ? get_term_link( $term, $taxonomy ) : get_term_link( $term );
	return is_wp_error( $link ) ? '#' : $link;
}

/**
 * Return the sale badge percentage.
 */
function glogirls_sale_percentage( $product ) {
	if ( ! $product->is_on_sale() ) {
		return '';
	}
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	if ( $regular <= 0 ) {
		return '';
	}
	return round( ( ( $regular - $sale ) / $regular ) * 100 ) . '%';
}

/**
 * Render star rating HTML.
 */
function glogirls_star_rating( $rating, $count = 0 ) {
	$full  = floor( $rating );
	$half  = ( $rating - $full ) >= 0.5 ? 1 : 0;
	$empty = 5 - $full - $half;
	$html  = '<div class="star-rating" aria-label="' . esc_attr( sprintf( __( 'Rated %s out of 5', 'glogirls' ), $rating ) ) . '">';
	$html .= str_repeat( '<span class="star star-full">&#9733;</span>', $full );
	if ( $half ) $html .= '<span class="star star-half">&#9733;</span>';
	$html .= str_repeat( '<span class="star star-empty">&#9733;</span>', $empty );
	if ( $count ) $html .= '<span class="review-count">(' . $count . ')</span>';
	$html .= '</div>';
	return $html;
}

/**
 * Truncate text to a word limit.
 */
function glogirls_excerpt( $text, $words = 20 ) {
	return wp_trim_words( $text, $words, '&hellip;' );
}

/**
 * Get product categories for the shop menu.
 */
function glogirls_get_product_categories( $limit = 8 ) {
	return get_terms( [
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'number'     => $limit,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'exclude'    => get_option( 'default_product_cat' ),
	] );
}

/* ============================================================
   CUSTOM POST TYPES — TESTIMONIALS
   ============================================================ */
function glogirls_register_testimonials() {
	register_post_type( 'testimonial', [
		'labels'      => [
			'name'          => __( 'Testimonials', 'glogirls' ),
			'singular_name' => __( 'Testimonial', 'glogirls' ),
		],
		'public'      => false,
		'show_ui'     => true,
		'show_in_rest'=> true,
		'supports'    => [ 'title', 'editor', 'thumbnail' ],
		'menu_icon'   => 'dashicons-format-quote',
	] );
}
add_action( 'init', 'glogirls_register_testimonials' );

/* ============================================================
   CUSTOMIZER OPTIONS
   ============================================================ */
function glogirls_customizer( $wp_customize ) {

	/* --- Glo Girls Panel --- */
	$wp_customize->add_panel( 'glogirls_panel', [
		'title'    => __( 'Glo Girls Settings', 'glogirls' ),
		'priority' => 30,
	] );

	/* --- Hero Section --- */
	$wp_customize->add_section( 'glogirls_hero', [
		'title' => __( 'Hero Section', 'glogirls' ),
		'panel' => 'glogirls_panel',
	] );

	$hero_settings = [
		'hero_heading'    => [ 'default' => 'Glow Up Your Beauty Routine', 'label' => 'Hero Heading' ],
		'hero_subheading' => [ 'default' => 'Premium beauty supplies for every girl who wants to shine', 'label' => 'Hero Subheading' ],
		'hero_btn_text'   => [ 'default' => 'Shop Now', 'label' => 'Button Text' ],
		'hero_btn_link'   => [ 'default' => '/shop', 'label' => 'Button URL' ],
	];

	foreach ( $hero_settings as $id => $args ) {
		$wp_customize->add_setting( 'glogirls_' . $id, [ 'default' => $args['default'], 'sanitize_callback' => 'sanitize_text_field' ] );
		$wp_customize->add_control( 'glogirls_' . $id, [
			'label'   => __( $args['label'], 'glogirls' ),
			'section' => 'glogirls_hero',
			'type'    => 'text',
		] );
	}

	/* --- Promo Banner --- */
	$wp_customize->add_section( 'glogirls_topbar', [
		'title' => __( 'Top Promo Bar', 'glogirls' ),
		'panel' => 'glogirls_panel',
	] );

	$wp_customize->add_setting( 'glogirls_promo_text', [
		'default'           => '✨ Free Shipping on Orders Over $50 | Use Code: GLOGIRLS10 for 10% Off ✨',
		'sanitize_callback' => 'wp_kses_post',
	] );
	$wp_customize->add_control( 'glogirls_promo_text', [
		'label'   => __( 'Promo Text', 'glogirls' ),
		'section' => 'glogirls_topbar',
		'type'    => 'textarea',
	] );
}
add_action( 'customize_register', 'glogirls_customizer' );

/* ============================================================
   AJAX — NEWSLETTER SIGNUP
   ============================================================ */
function glogirls_newsletter_signup() {
	check_ajax_referer( 'glogirls_nonce', 'nonce' );
	$email = sanitize_email( $_POST['email'] ?? '' );
	if ( ! is_email( $email ) ) {
		wp_send_json_error( [ 'message' => __( 'Please enter a valid email address.', 'glogirls' ) ] );
	}
	// Hook your email service (Mailchimp, Klaviyo, etc.) here.
	do_action( 'glogirls_newsletter_subscribe', $email );
	wp_send_json_success( [ 'message' => __( 'Thank you! You\'re on the list. ✨', 'glogirls' ) ] );
}
add_action( 'wp_ajax_glogirls_newsletter',        'glogirls_newsletter_signup' );
add_action( 'wp_ajax_nopriv_glogirls_newsletter', 'glogirls_newsletter_signup' );
