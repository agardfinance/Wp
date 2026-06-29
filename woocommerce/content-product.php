<?php
/**
 * WooCommerce Product Card Template
 *
 * Used in loops. Displays image, title, rating, price, add-to-cart, wishlist.
 *
 * @package TemuShop
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}

$product_id   = $product->get_id();
$pct          = function_exists( 'temushop_get_sale_percentage' ) ? temushop_get_sale_percentage( $product ) : 0;
$wishlist     = function_exists( 'temushop_get_wishlist' ) ? temushop_get_wishlist() : array();
$in_wishlist  = in_array( $product_id, $wishlist );
$rating       = $product->get_average_rating();
$review_count = $product->get_review_count();
$image        = $product->get_image( 'temushop-product-thumb', array( 'class' => '', 'loading' => 'lazy' ) );
$is_new       = $product->get_date_created() && $product->get_date_created()->getTimestamp() > ( time() - 7 * 86400 );
?>

<div <?php wc_product_class( 'product-card', $product ); ?> data-product-id="<?php echo esc_attr( $product_id ); ?>">

    <div class="product-card-image">
        <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" tabindex="-1">
            <?php echo wp_kses_post( $image ); ?>
        </a>

        <!-- Sale/Badge -->
        <?php if ( $pct > 0 ) : ?>
            <span class="product-badge badge-sale" aria-label="<?php printf( esc_attr__( '%d%% off', 'temushop' ), $pct ); ?>">
                -<?php echo esc_html( $pct ); ?>%
            </span>
        <?php elseif ( $product->is_featured() ) : ?>
            <span class="product-badge badge-hot">🔥 HOT</span>
        <?php elseif ( $is_new ) : ?>
            <span class="product-badge badge-new">NEW</span>
        <?php endif; ?>

        <!-- Wishlist Button -->
        <button
            class="wishlist-btn <?php echo $in_wishlist ? 'active' : ''; ?>"
            data-product-id="<?php echo esc_attr( $product_id ); ?>"
            aria-label="<?php $in_wishlist ? esc_attr_e( 'Remove from wishlist', 'temushop' ) : esc_attr_e( 'Add to wishlist', 'temushop' ); ?>"
            aria-pressed="<?php echo $in_wishlist ? 'true' : 'false'; ?>">
            <svg viewBox="0 0 24 24"
                 fill="<?php echo $in_wishlist ? 'currentColor' : 'none'; ?>"
                 stroke="currentColor"
                 stroke-width="2"
                 aria-hidden="true">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
        </button>

        <!-- Quick View Overlay -->
        <div class="product-quick-view" style="
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: rgba(0,0,0,0.7);
            color: #fff;
            text-align: center;
            padding: 8px;
            font-size: 12px;
            font-weight: 600;
            opacity: 0;
            transition: opacity 0.2s;
            pointer-events: none;
        ">
            <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"
               style="color: #fff; text-decoration: none;">
                👁 <?php esc_html_e( 'Quick View', 'temushop' ); ?>
            </a>
        </div>
    </div>

    <div class="product-card-body">

        <!-- Product Title -->
        <h2 class="product-card-title">
            <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"
               style="color: inherit; text-decoration: none;">
                <?php echo esc_html( $product->get_name() ); ?>
            </a>
        </h2>

        <!-- Star Rating -->
        <?php if ( $rating > 0 ) : ?>
            <div class="product-rating" itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
                <div class="stars" aria-hidden="true">
                    <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                        <span class="star <?php echo $i <= floor( $rating ) ? 'filled' : ( $i - 0.5 <= $rating ? 'half' : '' ); ?>">★</span>
                    <?php endfor; ?>
                </div>
                <span class="rating-count" itemprop="ratingCount">
                    <?php echo esc_html( '(' . $review_count . ')' ); ?>
                </span>
                <meta itemprop="ratingValue" content="<?php echo esc_attr( $rating ); ?>">
            </div>
        <?php else : ?>
            <!-- Show empty stars for visual consistency -->
            <div class="product-rating">
                <div class="stars" aria-hidden="true">
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                    <span class="star">★</span>
                </div>
                <span class="rating-count" style="color: var(--gray-400);">
                    <?php esc_html_e( 'No reviews', 'temushop' ); ?>
                </span>
            </div>
        <?php endif; ?>

        <!-- Pricing -->
        <div class="product-pricing" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
            <div class="product-price-wrapper">
                <span class="product-price-current" itemprop="price" content="<?php echo esc_attr( $product->get_price() ); ?>">
                    <?php echo wc_price( $product->get_price() ); ?>
                </span>
                <?php if ( $product->is_on_sale() && $product->get_regular_price() && $product->get_regular_price() !== $product->get_price() ) : ?>
                    <span class="product-price-original">
                        <?php echo wc_price( $product->get_regular_price() ); ?>
                    </span>
                <?php endif; ?>
            </div>
            <meta itemprop="priceCurrency" content="<?php echo esc_attr( get_woocommerce_currency() ); ?>">
            <link itemprop="availability" href="<?php echo $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'; ?>">
        </div>

        <!-- Shipping -->
        <div class="product-shipping">
            ✓ <?php esc_html_e( 'Free Shipping', 'temushop' ); ?>
        </div>

        <!-- Add to Cart -->
        <div class="product-card-actions">
            <?php if ( ! $product->is_in_stock() ) : ?>
                <span style="display:block; text-align:center; font-size:12px; color:var(--gray-400); padding:8px;">
                    <?php esc_html_e( 'Out of Stock', 'temushop' ); ?>
                </span>
            <?php elseif ( $product->is_type( 'simple' ) && $product->is_purchasable() ) : ?>
                <button
                    class="add-to-cart-btn js-add-to-cart"
                    data-product-id="<?php echo esc_attr( $product_id ); ?>"
                    aria-label="<?php printf( esc_attr__( 'Add %s to cart', 'temushop' ), esc_attr( $product->get_name() ) ); ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                    <?php esc_html_e( 'Add to Cart', 'temushop' ); ?>
                </button>
            <?php else : ?>
                <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"
                   class="add-to-cart-btn"
                   style="text-decoration: none; justify-content: center; display: flex;">
                    <?php esc_html_e( 'View Options', 'temushop' ); ?>
                </a>
            <?php endif; ?>
        </div>

    </div>
</div>

<style>
.product-card:hover .product-quick-view {
    opacity: 1 !important;
    pointer-events: all !important;
}
</style>
