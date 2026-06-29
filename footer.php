</div><!-- #page-wrap -->

<footer id="colophon">

    <!-- Newsletter Section -->
    <div class="footer-newsletter">
        <div class="container">
            <div class="newsletter-inner">
                <div class="newsletter-text">
                    <h3>📧 <?php esc_html_e( 'Get Exclusive Deals & Offers', 'temushop' ); ?></h3>
                    <p><?php esc_html_e( 'Subscribe and get 15% off your first order + early access to flash sales', 'temushop' ); ?></p>
                </div>
                <form class="newsletter-form" id="newsletterForm" novalidate>
                    <input
                        type="email"
                        class="newsletter-input"
                        id="newsletterEmail"
                        placeholder="<?php esc_attr_e( 'Enter your email address...', 'temushop' ); ?>"
                        required
                    >
                    <button type="submit" class="newsletter-btn">
                        <?php esc_html_e( 'Subscribe', 'temushop' ); ?>
                    </button>
                    <?php wp_nonce_field( 'temushop_nonce', 'newsletter_nonce', false ); ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Trust Badges -->
    <div class="container">
        <div class="trust-badges-row">
            <div class="trust-badge-item">
                <span class="trust-badge-icon">🔒</span>
                <span><?php esc_html_e( 'Secure Payment', 'temushop' ); ?></span>
            </div>
            <div class="trust-badge-item">
                <span class="trust-badge-icon">🚚</span>
                <span><?php esc_html_e( 'Free Shipping', 'temushop' ); ?></span>
            </div>
            <div class="trust-badge-item">
                <span class="trust-badge-icon">↩️</span>
                <span><?php esc_html_e( '30-Day Returns', 'temushop' ); ?></span>
            </div>
            <div class="trust-badge-item">
                <span class="trust-badge-icon">⭐</span>
                <span><?php esc_html_e( '4.8/5 Rating', 'temushop' ); ?></span>
            </div>
            <div class="trust-badge-item">
                <span class="trust-badge-icon">🎁</span>
                <span><?php esc_html_e( 'Daily Deals', 'temushop' ); ?></span>
            </div>
            <div class="trust-badge-item">
                <span class="trust-badge-icon">💬</span>
                <span><?php esc_html_e( '24/7 Support', 'temushop' ); ?></span>
            </div>
        </div>
    </div>

    <!-- Footer Main -->
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">

                <!-- Brand Column -->
                <div class="footer-col footer-brand">
                    <div class="logo-text">
                        Temu<span>Shop</span>
                    </div>
                    <p>
                        <?php esc_html_e( 'Your one-stop marketplace for incredible deals. Shop from millions of products at prices you\'ve never seen before. Quality goods, direct from manufacturers.', 'temushop' ); ?>
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook">f</a>
                        <a href="#" class="social-link" aria-label="Instagram">📷</a>
                        <a href="#" class="social-link" aria-label="Twitter">𝕏</a>
                        <a href="#" class="social-link" aria-label="YouTube">▶</a>
                        <a href="#" class="social-link" aria-label="TikTok">♪</a>
                        <a href="#" class="social-link" aria-label="Pinterest">P</a>
                    </div>
                </div>

                <!-- Shop Links -->
                <div class="footer-col">
                    <h4><?php esc_html_e( 'Shop', 'temushop' ); ?></h4>
                    <nav class="footer-links">
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>">
                                <?php esc_html_e( 'All Products', 'temushop' ); ?>
                            </a>
                            <?php
                            $footer_cats = get_terms( array(
                                'taxonomy'   => 'product_cat',
                                'hide_empty' => true,
                                'number'     => 6,
                            ) );
                            if ( $footer_cats && ! is_wp_error( $footer_cats ) ) :
                                foreach ( $footer_cats as $cat ) :
                                    ?>
                                    <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
                                        <?php echo esc_html( $cat->name ); ?>
                                    </a>
                                <?php endforeach;
                            endif;
                            ?>
                        <?php else : ?>
                            <a href="#"><?php esc_html_e( 'Flash Sale', 'temushop' ); ?></a>
                            <a href="#"><?php esc_html_e( 'New Arrivals', 'temushop' ); ?></a>
                            <a href="#"><?php esc_html_e( 'Best Sellers', 'temushop' ); ?></a>
                            <a href="#"><?php esc_html_e( 'Electronics', 'temushop' ); ?></a>
                            <a href="#"><?php esc_html_e( 'Fashion', 'temushop' ); ?></a>
                            <a href="#"><?php esc_html_e( 'Home & Garden', 'temushop' ); ?></a>
                        <?php endif; ?>
                    </nav>
                </div>

                <!-- Help Links -->
                <div class="footer-col">
                    <h4><?php esc_html_e( 'Help', 'temushop' ); ?></h4>
                    <nav class="footer-links">
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">
                                <?php esc_html_e( 'Track My Order', 'temushop' ); ?>
                            </a>
                        <?php endif; ?>
                        <a href="#"><?php esc_html_e( 'Shipping Info', 'temushop' ); ?></a>
                        <a href="#"><?php esc_html_e( 'Returns & Exchanges', 'temushop' ); ?></a>
                        <a href="#"><?php esc_html_e( 'Size Guide', 'temushop' ); ?></a>
                        <a href="#"><?php esc_html_e( 'FAQ', 'temushop' ); ?></a>
                        <a href="#"><?php esc_html_e( 'Contact Us', 'temushop' ); ?></a>
                    </nav>
                </div>

                <!-- Company Links -->
                <div class="footer-col">
                    <h4><?php esc_html_e( 'Company', 'temushop' ); ?></h4>
                    <nav class="footer-links">
                        <a href="#"><?php esc_html_e( 'About Us', 'temushop' ); ?></a>
                        <a href="#"><?php esc_html_e( 'Careers', 'temushop' ); ?></a>
                        <a href="#"><?php esc_html_e( 'Affiliate Program', 'temushop' ); ?></a>
                        <a href="#"><?php esc_html_e( 'Sell on TemuShop', 'temushop' ); ?></a>
                        <a href="#"><?php esc_html_e( 'Privacy Policy', 'temushop' ); ?></a>
                        <a href="#"><?php esc_html_e( 'Terms of Service', 'temushop' ); ?></a>
                    </nav>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-inner">
                <p class="copyright">
                    &copy; <?php echo esc_html( date( 'Y' ) ); ?>
                    <?php bloginfo( 'name' ); ?>.
                    <?php esc_html_e( 'All rights reserved.', 'temushop' ); ?>
                    <?php esc_html_e( 'Powered by', 'temushop' ); ?>
                    <a href="https://woocommerce.com" style="color:rgba(255,255,255,0.6);">WooCommerce</a>.
                </p>

                <!-- Payment Icons -->
                <div class="payment-icons">
                    <span class="payment-icon-badge">VISA</span>
                    <span class="payment-icon-badge">MC</span>
                    <span class="payment-icon-badge">AMEX</span>
                    <span class="payment-icon-badge">PayPal</span>
                    <span class="payment-icon-badge">Apple Pay</span>
                    <span class="payment-icon-badge">Google Pay</span>
                </div>
            </div>
        </div>
    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>
