<?php
/**
 * WooCommerce Cart Page Template
 *
 * @package TemuShop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="container">

    <!-- Breadcrumb -->
    <div class="breadcrumb-wrap">
        <nav class="breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'temushop' ); ?></a>
            <span class="separator">›</span>
            <span class="current"><?php esc_html_e( 'Shopping Cart', 'temushop' ); ?></span>
        </nav>
    </div>

    <h1 style="font-size:26px; font-weight:800; color:var(--dark); margin-bottom:20px;">
        🛒 <?php esc_html_e( 'Your Shopping Cart', 'temushop' ); ?>
        <span style="font-size:16px; font-weight:500; color:var(--gray-500);">
            (<?php printf(
                /* translators: %d: cart items count */
                esc_html( _n( '%d item', '%d items', WC()->cart->get_cart_contents_count(), 'temushop' ) ),
                esc_html( WC()->cart->get_cart_contents_count() )
            ); ?>)
        </span>
    </h1>

    <?php do_action( 'woocommerce_before_cart' ); ?>

    <?php if ( ! WC()->cart->is_empty() ) : ?>

        <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
            <?php do_action( 'woocommerce_before_cart_table' ); ?>

            <div class="cart-page-layout">

                <!-- Cart Items -->
                <div class="cart-items-panel">

                    <!-- Cart Header -->
                    <div class="cart-header-row">
                        <div><?php esc_html_e( 'Product', 'temushop' ); ?></div>
                        <div style="text-align:center;"><?php esc_html_e( 'Price', 'temushop' ); ?></div>
                        <div style="text-align:center;"><?php esc_html_e( 'Qty', 'temushop' ); ?></div>
                        <div style="text-align:right;"><?php esc_html_e( 'Total', 'temushop' ); ?></div>
                        <div></div>
                    </div>

                    <?php do_action( 'woocommerce_before_cart_contents' ); ?>

                    <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                        $product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                        $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

                        if ( ! $product || ! $product->exists() || $cart_item['quantity'] === 0 ) {
                            continue;
                        }

                        $thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $product->get_image( 'thumbnail' ), $cart_item, $cart_item_key );
                        $product_name = apply_filters( 'woocommerce_cart_item_name', $product->get_name(), $cart_item, $cart_item_key );
                        $product_price = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $product ), $cart_item, $cart_item_key );
                        $product_subtotal = apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $product, $cart_item['quantity'] ), $cart_item, $cart_item_key );
                        $is_available = $product->is_purchasable() && $product->is_in_stock();
                        ?>

                        <div class="cart-item-row <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>"
                             data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>">

                            <!-- Product Info -->
                            <div class="cart-item-product">
                                <div class="cart-item-img">
                                    <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
                                        <?php echo wp_kses_post( $thumbnail ); ?>
                                    </a>
                                </div>
                                <div class="cart-item-details">
                                    <div class="item-name">
                                        <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"
                                           style="color: var(--dark); text-decoration: none;">
                                            <?php echo wp_kses_post( $product_name ); ?>
                                        </a>
                                    </div>
                                    <?php
                                    // Show variation data
                                    echo wc_get_formatted_cart_item_data( $cart_item );
                                    ?>
                                    <?php if ( ! $is_available ) : ?>
                                        <span style="color:#e53935; font-size:11px; font-weight:600;">
                                            <?php esc_html_e( 'Out of stock', 'temushop' ); ?>
                                        </span>
                                    <?php else : ?>
                                        <span style="color:var(--green); font-size:11px; font-weight:600;">
                                            ✓ <?php esc_html_e( 'Free Shipping', 'temushop' ); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="cart-item-price" style="text-align:center;">
                                <?php echo wp_kses_post( $product_price ); ?>
                            </div>

                            <!-- Quantity -->
                            <div style="display:flex; justify-content:center;">
                                <?php if ( $product->is_sold_individually() ) : ?>
                                    <input type="hidden" name="cart[<?php echo esc_attr( $cart_item_key ); ?>][qty]" value="1">
                                    <span>1</span>
                                <?php else : ?>
                                    <div class="cart-qty-control">
                                        <button type="button" class="cart-qty-btn" data-action="decrease"
                                                data-key="<?php echo esc_attr( $cart_item_key ); ?>">−</button>
                                        <input
                                            type="number"
                                            class="cart-qty-input"
                                            name="cart[<?php echo esc_attr( $cart_item_key ); ?>][qty]"
                                            value="<?php echo esc_attr( $cart_item['quantity'] ); ?>"
                                            min="0"
                                            max="<?php echo esc_attr( $product->get_max_purchase_quantity() ); ?>"
                                            step="1"
                                        >
                                        <button type="button" class="cart-qty-btn" data-action="increase"
                                                data-key="<?php echo esc_attr( $cart_item_key ); ?>">+</button>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Subtotal -->
                            <div class="cart-item-total" style="text-align:right;">
                                <?php echo wp_kses_post( $product_subtotal ); ?>
                            </div>

                            <!-- Remove -->
                            <div>
                                <a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>"
                                   class="cart-remove-btn"
                                   aria-label="<?php printf( esc_attr__( 'Remove %s from cart', 'temushop' ), esc_attr( $product->get_name() ) ); ?>">
                                    ✕
                                </a>
                            </div>

                        </div>

                    <?php endforeach; ?>

                    <?php do_action( 'woocommerce_after_cart_contents' ); ?>

                    <!-- Cart Actions -->
                    <div style="padding:16px; background:var(--gray-100); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <?php if ( wc_coupons_enabled() ) : ?>
                                <input type="text" name="coupon_code" id="coupon_code"
                                       value=""
                                       placeholder="<?php esc_attr_e( 'Coupon code', 'temushop' ); ?>"
                                       style="padding:9px 14px; border:1px solid var(--gray-300); border-radius:6px; font-size:13px; outline:none; width:180px;">
                                <button type="submit" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'temushop' ); ?>"
                                        class="btn btn-outline btn-sm">
                                    <?php esc_html_e( 'Apply Coupon', 'temushop' ); ?>
                                </button>
                            <?php endif; ?>
                        </div>
                        <button type="submit" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'temushop' ); ?>"
                                class="btn btn-outline btn-sm">
                            ↻ <?php esc_html_e( 'Update Cart', 'temushop' ); ?>
                        </button>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary-panel">
                    <h3 class="cart-summary-title">
                        📋 <?php esc_html_e( 'Order Summary', 'temushop' ); ?>
                    </h3>

                    <!-- Subtotal -->
                    <div class="summary-row">
                        <span><?php esc_html_e( 'Subtotal', 'temushop' ); ?></span>
                        <span><?php woocommerce_cart_totals_order_total_html(); ?></span>
                    </div>

                    <!-- Shipping -->
                    <?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
                        <div class="summary-row">
                            <span><?php esc_html_e( 'Shipping', 'temushop' ); ?></span>
                            <span style="color:var(--green); font-weight:600;">
                                <?php esc_html_e( 'FREE', 'temushop' ); ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <!-- Discounts -->
                    <?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
                        <div class="summary-row" style="color:var(--green);">
                            <span>
                                <?php printf( esc_html__( 'Coupon: %s', 'temushop' ), esc_html( $code ) ); ?>
                                <a href="<?php echo esc_url( add_query_arg( 'remove_coupon', rawurlencode( $code ), wc_get_cart_url() ) ); ?>"
                                   style="color:#e53935; font-size:11px; margin-left:4px;">[✕]</a>
                            </span>
                            <span>−<?php echo wc_price( WC()->cart->get_coupon_discount_amount( $code ) ); ?></span>
                        </div>
                    <?php endforeach; ?>

                    <!-- Total -->
                    <div class="summary-row total">
                        <span><?php esc_html_e( 'Total', 'temushop' ); ?></span>
                        <span class="value"><?php woocommerce_cart_totals_order_total_html(); ?></span>
                    </div>

                    <!-- Tax Note -->
                    <p style="font-size:11px; color:var(--gray-500); margin-top:8px; text-align:center;">
                        <?php esc_html_e( 'Tax included. Shipping calculated at checkout.', 'temushop' ); ?>
                    </p>

                    <!-- Checkout Button -->
                    <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>"
                       class="checkout-now-btn">
                        🔒 <?php esc_html_e( 'Proceed to Checkout', 'temushop' ); ?>
                    </a>

                    <!-- Continue Shopping -->
                    <div style="text-align:center; margin-top:12px;">
                        <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"
                           style="font-size:13px; color:var(--gray-500); text-decoration:none;">
                            ← <?php esc_html_e( 'Continue Shopping', 'temushop' ); ?>
                        </a>
                    </div>

                    <!-- Trust Badges -->
                    <div class="cart-trust-badges">
                        <div class="cart-trust-item">
                            <span>🔒</span> <?php esc_html_e( 'Secure', 'temushop' ); ?>
                        </div>
                        <div class="cart-trust-item">
                            <span>🚚</span> <?php esc_html_e( 'Free Ship', 'temushop' ); ?>
                        </div>
                        <div class="cart-trust-item">
                            <span>↩️</span> <?php esc_html_e( '30-day Return', 'temushop' ); ?>
                        </div>
                    </div>

                    <!-- Payment Icons -->
                    <div style="display:flex; justify-content:center; gap:6px; margin-top:16px; flex-wrap:wrap;">
                        <span style="background:var(--gray-100); border-radius:4px; padding:4px 8px; font-size:11px; font-weight:700; color:var(--gray-600);">VISA</span>
                        <span style="background:var(--gray-100); border-radius:4px; padding:4px 8px; font-size:11px; font-weight:700; color:var(--gray-600);">MC</span>
                        <span style="background:var(--gray-100); border-radius:4px; padding:4px 8px; font-size:11px; font-weight:700; color:var(--gray-600);">AMEX</span>
                        <span style="background:var(--gray-100); border-radius:4px; padding:4px 8px; font-size:11px; font-weight:700; color:var(--gray-600);">PayPal</span>
                    </div>
                </div>
            </div>

            <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
            <?php do_action( 'woocommerce_after_cart_table' ); ?>

        </form>

    <?php else : ?>

        <!-- Empty Cart -->
        <div style="text-align:center; padding:60px 20px; background:var(--white); border-radius:12px;">
            <div style="font-size:80px; margin-bottom:20px;">🛒</div>
            <h2 style="font-size:24px; font-weight:700; color:var(--dark); margin-bottom:8px;">
                <?php esc_html_e( 'Your cart is empty', 'temushop' ); ?>
            </h2>
            <p style="color:var(--gray-600); margin-bottom:28px; font-size:15px;">
                <?php esc_html_e( 'Looks like you haven\'t added anything to your cart yet. Start shopping to find amazing deals!', 'temushop' ); ?>
            </p>
            <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"
               class="btn btn-primary btn-lg">
                🛍️ <?php esc_html_e( 'Start Shopping', 'temushop' ); ?>
            </a>
        </div>

        <?php do_action( 'woocommerce_cart_is_empty' ); ?>

    <?php endif; ?>

    <?php do_action( 'woocommerce_after_cart' ); ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cart quantity controls
    document.querySelectorAll('.cart-qty-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const action = btn.dataset.action;
            const input  = btn.parentElement.querySelector('.cart-qty-input');
            if (!input) return;
            let val = parseInt(input.value) || 1;
            if (action === 'increase') {
                const max = parseInt(input.max) || 9999;
                if (val < max) input.value = val + 1;
            } else if (action === 'decrease') {
                if (val > 1) input.value = val - 1;
                else if (val === 1) {
                    // Set to 0 and submit to remove
                    input.value = 0;
                    input.closest('form').querySelector('[name="update_cart"]').click();
                }
            }
        });
    });
});
</script>

<?php get_footer(); ?>
