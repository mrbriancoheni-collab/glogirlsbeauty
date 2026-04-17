<?php
if ( class_exists( 'WooCommerce' ) ) {
	$shop_url    = get_permalink( wc_get_page_id( 'shop' ) );
	$account_url = get_permalink( get_option( 'woocommerce_myaccount_page_id' ) );
} else {
	$shop_url    = home_url( '/shop' );
	$account_url = home_url( '/my-account' );
}
?>
</main><!-- /#main-content -->

<!-- ===================== NEWSLETTER SECTION ===================== -->
<section class="newsletter-section">
	<div class="container">
		<div class="newsletter-card">
			<div class="newsletter-card__sparkles" aria-hidden="true">
				<span class="sparkle s1">✦</span>
				<span class="sparkle s2">✦</span>
				<span class="sparkle s3">✦</span>
				<span class="sparkle s4">✦</span>
				<span class="sparkle s5">✦</span>
			</div>
			<div class="newsletter-card__content">
				<span class="eyebrow-accent"><?php _e( 'Join the Glo Squad', 'glogirls' ); ?></span>
				<h2><?php _e( 'Get 10% Off Your First Order', 'glogirls' ); ?></h2>
				<p><?php _e( 'Subscribe for exclusive deals, beauty tips, and new arrival alerts.', 'glogirls' ); ?></p>
				<form class="newsletter-form" id="newsletter-form" novalidate>
					<div class="newsletter-form__row">
						<input
							type="email"
							name="email"
							class="newsletter-form__input"
							placeholder="<?php esc_attr_e( 'Enter your email address', 'glogirls' ); ?>"
							required
							aria-label="<?php esc_attr_e( 'Email address', 'glogirls' ); ?>"
						>
						<button type="submit" class="btn btn-white newsletter-form__btn">
							<?php _e( 'Subscribe ✨', 'glogirls' ); ?>
						</button>
					</div>
					<p class="newsletter-form__legal">
						<?php _e( 'By subscribing you agree to our privacy policy. Unsubscribe anytime.', 'glogirls' ); ?>
					</p>
					<div class="newsletter-form__msg" aria-live="polite"></div>
				</form>
			</div>
		</div>
	</div>
</section>

<!-- ===================== SITE FOOTER ===================== -->
<footer class="site-footer" role="contentinfo">
	<div class="container">

		<div class="site-footer__grid">

			<!-- Brand Column -->
			<div class="site-footer__brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo text-logo" rel="home">
					<span class="text-logo__glo">Glo</span><span class="text-logo__girls">Girls</span>
					<small>Beauty Supply</small>
				</a>
				<p class="footer-tagline"><?php _e( 'Your one-stop shop for all things beauty. Glow up, gorgeous. ✨', 'glogirls' ); ?></p>

				<div class="footer-contact">
					<a href="mailto:glogirlsbeautysupply@gmail.com" class="footer-email">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
						glogirlsbeautysupply@gmail.com
					</a>
				</div>

				<div class="footer-social">
					<a href="#" class="social-link" aria-label="Instagram" rel="noopener noreferrer">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
							<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
						</svg>
					</a>
					<a href="#" class="social-link" aria-label="TikTok" rel="noopener noreferrer">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
							<path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.28 6.28 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.79 1.53V6.77a4.85 4.85 0 01-1.02-.08z"/>
						</svg>
					</a>
					<a href="#" class="social-link" aria-label="Facebook" rel="noopener noreferrer">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
							<path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
						</svg>
					</a>
					<a href="#" class="social-link" aria-label="YouTube" rel="noopener noreferrer">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
							<path d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/>
						</svg>
					</a>
					<a href="#" class="social-link" aria-label="Pinterest" rel="noopener noreferrer">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
							<path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 0 1 .083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/>
						</svg>
					</a>
				</div>
			</div>

			<!-- Shop Links -->
			<div class="site-footer__col">
				<h4 class="footer-heading"><?php _e( 'Shop', 'glogirls' ); ?></h4>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php _e( 'All Products', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Hair Care', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Skin Care', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Makeup', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Nail Care', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Tools & Accessories', 'glogirls' ); ?></a></li>
					<li><a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $shop_url ) ); ?>"><?php _e( 'New Arrivals', 'glogirls' ); ?></a></li>
					<li><a href="<?php echo esc_url( add_query_arg( 'on_sale', '1', $shop_url ) ); ?>"><?php _e( 'Sale Items', 'glogirls' ); ?></a></li>
				</ul>
			</div>

			<!-- Help Links -->
			<div class="site-footer__col">
				<h4 class="footer-heading"><?php _e( 'Help', 'glogirls' ); ?></h4>
				<ul class="footer-links">
					<li><a href="#"><?php _e( 'FAQs', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Shipping Info', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Returns & Exchanges', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Order Tracking', 'glogirls' ); ?></a></li>
					<li><a href="mailto:glogirlsbeautysupply@gmail.com"><?php _e( 'Contact Us', 'glogirls' ); ?></a></li>
					<li><a href="<?php echo esc_url( $account_url ); ?>"><?php _e( 'My Account', 'glogirls' ); ?></a></li>
				</ul>
			</div>

			<!-- About Links -->
			<div class="site-footer__col">
				<h4 class="footer-heading"><?php _e( 'About', 'glogirls' ); ?></h4>
				<ul class="footer-links">
					<li><a href="#"><?php _e( 'Our Story', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Beauty Blog', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Ambassadors', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Careers', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Press', 'glogirls' ); ?></a></li>
					<li><a href="#"><?php _e( 'Affiliate Program', 'glogirls' ); ?></a></li>
				</ul>
			</div>

		</div><!-- /.site-footer__grid -->

		<!-- Trust Badges -->
		<div class="footer-trust">
			<div class="trust-badge">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
				<span><?php _e( 'Secure Checkout', 'glogirls' ); ?></span>
			</div>
			<div class="trust-badge">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
				<span><?php _e( 'Free Shipping $50+', 'glogirls' ); ?></span>
			</div>
			<div class="trust-badge">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.87"/></svg>
				<span><?php _e( 'Easy Returns', 'glogirls' ); ?></span>
			</div>
			<div class="trust-badge">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
				<span><?php _e( '100% Authentic', 'glogirls' ); ?></span>
			</div>
			<div class="trust-badge">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.18 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.56a16 16 0 0 0 5.53 5.53l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
				<span><?php _e( '24/7 Support', 'glogirls' ); ?></span>
			</div>
		</div>

		<!-- Footer Bottom -->
		<div class="site-footer__bottom">
			<p class="copyright">
				&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
				<?php _e( 'All rights reserved. Made with', 'glogirls' ); ?> <span aria-label="love">&#10084;</span> <?php _e( 'for beautiful girls everywhere.', 'glogirls' ); ?>
			</p>
			<div class="footer-bottom-links">
				<a href="#"><?php _e( 'Privacy Policy', 'glogirls' ); ?></a>
				<a href="#"><?php _e( 'Terms of Service', 'glogirls' ); ?></a>
				<a href="#"><?php _e( 'Cookie Policy', 'glogirls' ); ?></a>
			</div>
			<div class="payment-icons" aria-label="<?php esc_attr_e( 'Accepted payment methods', 'glogirls' ); ?>">
				<span class="payment-icon">VISA</span>
				<span class="payment-icon">MC</span>
				<span class="payment-icon">AMEX</span>
				<span class="payment-icon">PayPal</span>
				<span class="payment-icon">Apple Pay</span>
				<span class="payment-icon">GPay</span>
			</div>
		</div>

	</div><!-- /.container -->
</footer><!-- /.site-footer -->

<?php wp_footer(); ?>
</body>
</html>
