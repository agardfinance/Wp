<?php
/**
 * Hero Banner Template Part
 *
 * @package TemuShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$hero_title    = get_theme_mod( 'hero_title', __( 'Millions of Items, Incredible Prices', 'temushop' ) );
$hero_subtitle = get_theme_mod( 'hero_subtitle', __( 'Shop direct from manufacturers. Save up to 90% every day.', 'temushop' ) );
$shop_url      = class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' );
$sale_url      = class_exists( 'WooCommerce' ) ? add_query_arg( 'on_sale', 1, get_permalink( wc_get_page_id( 'shop' ) ) ) : home_url( '/' );
?>

<section class="hero-banner">
    <div class="container">
        <div class="hero-inner">

            <!-- Hero Content -->
            <div class="hero-content">
                <span class="hero-badge">🔥 <?php esc_html_e( 'Deals Up To 90% Off', 'temushop' ); ?></span>
                <h1 class="hero-title"><?php echo esc_html( $hero_title ); ?></h1>
                <p class="hero-subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>

                <div class="hero-features">
                    <div class="hero-feature"><?php esc_html_e( 'Free Shipping', 'temushop' ); ?></div>
                    <div class="hero-feature"><?php esc_html_e( '30-Day Returns', 'temushop' ); ?></div>
                    <div class="hero-feature"><?php esc_html_e( 'Secure Payment', 'temushop' ); ?></div>
                    <div class="hero-feature"><?php esc_html_e( 'Daily Deals', 'temushop' ); ?></div>
                </div>

                <div class="hero-cta">
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="btn-white">
                        🛍️ <?php esc_html_e( 'Shop Now', 'temushop' ); ?>
                    </a>
                    <a href="<?php echo esc_url( $sale_url ); ?>" class="btn-outline-white">
                        ⚡ <?php esc_html_e( 'Flash Sale', 'temushop' ); ?>
                    </a>
                </div>
            </div>

            <!-- Hero Promo Cards -->
            <div class="hero-image-area">
                <div class="hero-promo-cards">
                    <div class="hero-promo-card">
                        <span class="promo-value">90%</span>
                        <span class="promo-label"><?php esc_html_e( 'Max Savings', 'temushop' ); ?></span>
                    </div>
                    <div class="hero-promo-card">
                        <span class="promo-value">1M+</span>
                        <span class="promo-label"><?php esc_html_e( 'Products', 'temushop' ); ?></span>
                    </div>
                    <div class="hero-promo-card">
                        <span class="promo-value">FREE</span>
                        <span class="promo-label"><?php esc_html_e( 'Shipping', 'temushop' ); ?></span>
                    </div>
                    <div class="hero-promo-card">
                        <span class="promo-value">24/7</span>
                        <span class="promo-label"><?php esc_html_e( 'Support', 'temushop' ); ?></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Promo Strip -->
<div class="promo-strip">
    <div class="container">
        <div class="promo-strip-inner">
            <div class="promo-strip-item">
                <span class="promo-strip-icon">🚚</span>
                <div class="promo-strip-text">
                    <strong><?php esc_html_e( 'Free Delivery', 'temushop' ); ?></strong>
                    <span><?php esc_html_e( 'On orders over $29', 'temushop' ); ?></span>
                </div>
            </div>
            <div class="promo-strip-item" style="border-left:1px solid var(--gray-300);">
                <span class="promo-strip-icon">↩️</span>
                <div class="promo-strip-text">
                    <strong><?php esc_html_e( 'Easy Returns', 'temushop' ); ?></strong>
                    <span><?php esc_html_e( '30 days hassle-free', 'temushop' ); ?></span>
                </div>
            </div>
            <div class="promo-strip-item" style="border-left:1px solid var(--gray-300);">
                <span class="promo-strip-icon">🔒</span>
                <div class="promo-strip-text">
                    <strong><?php esc_html_e( 'Secure Shopping', 'temushop' ); ?></strong>
                    <span><?php esc_html_e( 'SSL encrypted checkout', 'temushop' ); ?></span>
                </div>
            </div>
            <div class="promo-strip-item" style="border-left:1px solid var(--gray-300);">
                <span class="promo-strip-icon">⭐</span>
                <div class="promo-strip-text">
                    <strong><?php esc_html_e( '4.8★ Rated', 'temushop' ); ?></strong>
                    <span><?php esc_html_e( '50,000+ happy customers', 'temushop' ); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
