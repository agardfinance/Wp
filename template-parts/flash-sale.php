<?php
/**
 * Flash Sale Section with Countdown Timer
 *
 * @package TemuShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get flash sale end time
$flash_sale_end = function_exists( 'temushop_get_flash_sale_end' ) ? temushop_get_flash_sale_end() : ( time() + 86400 );
$flash_sale_text = get_theme_mod( 'flash_sale_text', __( 'Flash Sale', 'temushop' ) );

// Get sale products
$sale_products = wc_get_products( array(
    'status'   => 'publish',
    'limit'    => 10,
    'on_sale'  => true,
    'orderby'  => 'date',
    'order'    => 'DESC',
) );
?>

<section class="flash-sale-section products-section" style="padding-top:0; margin-bottom: 8px;">

    <!-- Flash Sale Header Bar -->
    <div class="flash-sale-bar">
        <div class="container">
            <div class="flash-sale-inner">
                <div class="flash-sale-title">
                    <span class="flash-sale-icon">⚡</span>
                    <?php echo esc_html( $flash_sale_text ); ?>
                </div>

                <!-- Countdown Timer -->
                <div class="countdown-timer"
                     data-end="<?php echo esc_attr( $flash_sale_end ); ?>"
                     id="flashSaleCountdown">
                    <div class="time-block">
                        <span class="time-num" id="countdown-hours">00</span>
                        <span class="time-label"><?php esc_html_e( 'HRS', 'temushop' ); ?></span>
                    </div>
                    <span class="time-sep">:</span>
                    <div class="time-block">
                        <span class="time-num" id="countdown-minutes">00</span>
                        <span class="time-label"><?php esc_html_e( 'MIN', 'temushop' ); ?></span>
                    </div>
                    <span class="time-sep">:</span>
                    <div class="time-block">
                        <span class="time-num" id="countdown-seconds">00</span>
                        <span class="time-label"><?php esc_html_e( 'SEC', 'temushop' ); ?></span>
                    </div>
                </div>

                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <a href="<?php echo esc_url( add_query_arg( 'on_sale', 1, get_permalink( wc_get_page_id( 'shop' ) ) ) ); ?>"
                       class="flash-sale-link">
                        <?php esc_html_e( 'Shop All Deals →', 'temushop' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Flash Sale Products -->
    <div style="background: #fff8f6; padding: 20px 0;">
        <div class="container">
            <?php if ( ! empty( $sale_products ) ) : ?>
                <div class="product-grid" style="grid-template-columns: repeat(5, 1fr);">
                    <?php
                    $wishlist = function_exists( 'temushop_get_wishlist' ) ? temushop_get_wishlist() : array();
                    foreach ( $sale_products as $product ) :
                        $product_id    = $product->get_id();
                        $pct           = function_exists( 'temushop_get_sale_percentage' ) ? temushop_get_sale_percentage( $product ) : 0;
                        $in_wishlist   = in_array( $product_id, $wishlist );
                        $rating        = $product->get_average_rating();
                        $review_count  = $product->get_review_count();
                        $image         = $product->get_image( 'temushop-product-thumb', array( 'class' => '', 'loading' => 'lazy' ) );
                        ?>
                        <div class="product-card" data-product-id="<?php echo esc_attr( $product_id ); ?>">
                            <div class="product-card-image">
                                <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
                                    <?php echo wp_kses_post( $image ); ?>
                                </a>

                                <?php if ( $pct > 0 ) : ?>
                                    <span class="product-badge badge-sale">-<?php echo esc_html( $pct ); ?>%</span>
                                <?php endif; ?>

                                <button class="wishlist-btn <?php echo $in_wishlist ? 'active' : ''; ?>"
                                        data-product-id="<?php echo esc_attr( $product_id ); ?>"
                                        aria-label="<?php esc_attr_e( 'Toggle wishlist', 'temushop' ); ?>">
                                    <svg viewBox="0 0 24 24" fill="<?php echo $in_wishlist ? 'currentColor' : 'none'; ?>" stroke="currentColor" stroke-width="2">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="product-card-body">
                                <h3 class="product-card-title">
                                    <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" style="color:inherit; text-decoration:none;">
                                        <?php echo esc_html( $product->get_name() ); ?>
                                    </a>
                                </h3>

                                <?php if ( $rating > 0 ) : ?>
                                    <?php echo wp_kses_post( temushop_render_stars( $rating, $review_count ) ); ?>
                                <?php endif; ?>

                                <div class="product-pricing">
                                    <div class="product-price-wrapper">
                                        <span class="product-price-current">
                                            <?php echo wc_price( $product->get_price() ); ?>
                                        </span>
                                        <?php if ( $product->is_on_sale() && $product->get_regular_price() ) : ?>
                                            <span class="product-price-original">
                                                <?php echo wc_price( $product->get_regular_price() ); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="product-shipping">
                                    ✓ <?php esc_html_e( 'Free Shipping', 'temushop' ); ?>
                                </div>

                                <div class="product-card-actions">
                                    <button class="add-to-cart-btn js-add-to-cart"
                                            data-product-id="<?php echo esc_attr( $product_id ); ?>"
                                            data-nonce="<?php echo esc_attr( wp_create_nonce( 'temushop_nonce' ) ); ?>">
                                        🛒 <?php esc_html_e( 'Add to Cart', 'temushop' ); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else : ?>

                <!-- Placeholder products if no sale products exist -->
                <div class="product-grid">
                    <?php for ( $i = 0; $i < 5; $i++ ) : ?>
                        <div class="product-card">
                            <div class="product-card-image" style="background: var(--gray-100); display:flex; align-items:center; justify-content:center; aspect-ratio:1;">
                                <span style="font-size:48px;">🛍️</span>
                                <span class="product-badge badge-sale">-<?php echo esc_html( 20 + $i * 10 ); ?>%</span>
                            </div>
                            <div class="product-card-body">
                                <h3 class="product-card-title"><?php esc_html_e( 'Sample Product — Flash Deal', 'temushop' ); ?></h3>
                                <div class="product-pricing">
                                    <div class="product-price-wrapper">
                                        <span class="product-price-current">$<?php echo esc_html( 9 + $i * 5 ); ?>.99</span>
                                        <span class="product-price-original">$<?php echo esc_html( 19 + $i * 8 ); ?>.99</span>
                                    </div>
                                </div>
                                <div class="product-shipping">✓ <?php esc_html_e( 'Free Shipping', 'temushop' ); ?></div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

            <?php endif; ?>
        </div>
    </div>
</section>
