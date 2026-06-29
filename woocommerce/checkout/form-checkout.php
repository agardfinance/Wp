<?php
/**
 * WooCommerce Checkout Form Template
 *
 * @package TemuShop
 */

defined( 'ABSPATH' ) || exit;

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
    return;
}

get_header();
?>

<div class="container">

    <!-- Breadcrumb -->
    <div class="breadcrumb-wrap">
        <nav class="breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'temushop' ); ?></a>
            <span class="separator">›</span>
            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'temushop' ); ?></a>
            <span class="separator">›</span>
            <span class="current"><?php esc_html_e( 'Checkout', 'temushop' ); ?></span>
        </nav>
    </div>

    <!-- Checkout Progress -->
    <div style="display:flex; align-items:center; gap:0; margin-bottom:24px; background:var(--white); border-radius:8px; overflow:hidden; box-shadow:var(--shadow-sm);">
        <div style="flex:1; text-align:center; padding:14px; background:var(--gray-100); font-size:13px; font-weight:600; color:var(--gray-500); display:flex; align-items:center; justify-content:center; gap:6px;">
            <span style="width:22px; height:22px; background:var(--gray-300); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:11px; color:#fff;">✓</span>
            <?php esc_html_e( 'Cart', 'temushop' ); ?>
        </div>
        <div style="width:0; height:0; border-top:22px solid transparent; border-bottom:22px solid transparent; border-left:12px solid var(--gray-100);"></div>
        <div style="flex:1; text-align:center; padding:14px; background:var(--primary); font-size:13px; font-weight:700; color:#fff; display:flex; align-items:center; justify-content:center; gap:6px;">
            <span style="width:22px; height:22px; background:rgba(255,255,255,0.3); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:11px; color:#fff;">2</span>
            <?php esc_html_e( 'Checkout', 'temushop' ); ?>
        </div>
        <div style="width:0; height:0; border-top:22px solid transparent; border-bottom:22px solid transparent; border-left:12px solid var(--primary);"></div>
        <div style="flex:1; text-align:center; padding:14px; background:var(--gray-100); font-size:13px; font-weight:600; color:var(--gray-400); display:flex; align-items:center; justify-content:center; gap:6px;">
            <span style="width:22px; height:22px; background:var(--gray-300); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:11px; color:#fff;">3</span>
            <?php esc_html_e( 'Confirmation', 'temushop' ); ?>
        </div>
    </div>

    <?php do_action( 'woocommerce_before_checkout_form', $checkout ); ?>

    <!-- Checkout Notices -->
    <?php wc_print_notices(); ?>

    <form name="checkout" method="post" class="checkout woocommerce-checkout"
          action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

        <?php if ( $checkout->get_checkout_fields() ) : ?>

            <div class="checkout-layout">

                <!-- Left: Checkout Form Sections -->
                <div class="checkout-form-wrap">

                    <!-- Guest Login Notice -->
                    <?php if ( is_user_logged_in() ) : ?>
                        <?php $current_user = wp_get_current_user(); ?>
                        <div style="background:var(--white); border-radius:8px; padding:16px 20px; margin-bottom:16px; box-shadow:var(--shadow-sm); display:flex; align-items:center; gap:12px; border-left:4px solid var(--green);">
                            <span style="font-size:28px;">👤</span>
                            <div>
                                <div style="font-weight:700; color:var(--dark); font-size:14px;">
                                    <?php printf( esc_html__( 'Hi, %s!', 'temushop' ), esc_html( $current_user->display_name ) ); ?>
                                </div>
                                <div style="font-size:12px; color:var(--gray-500);">
                                    <?php printf( esc_html__( 'Signed in as %s.', 'temushop' ), esc_html( $current_user->user_email ) ); ?>
                                    <a href="<?php echo esc_url( wp_logout_url( wc_get_checkout_url() ) ); ?>"
                                       style="color:var(--primary); margin-left:4px;">
                                        <?php esc_html_e( 'Log out', 'temushop' ); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Section 1: Contact Information -->
                    <div class="checkout-form-section">
                        <h2 class="checkout-section-title">
                            <span class="step-num">1</span>
                            <?php esc_html_e( 'Contact Information', 'temushop' ); ?>
                        </h2>

                        <?php if ( ! is_user_logged_in() && $checkout->is_registration_enabled() ) : ?>
                            <p style="font-size:13px; color:var(--gray-600); margin-bottom:16px;">
                                <?php esc_html_e( 'Already have an account?', 'temushop' ); ?>
                                <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'myaccount' ) ) ); ?>"
                                   style="color:var(--primary); font-weight:600;">
                                    <?php esc_html_e( 'Sign in', 'temushop' ); ?>
                                </a>
                            </p>
                        <?php endif; ?>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label required" for="billing_first_name">
                                    <?php esc_html_e( 'First Name', 'temushop' ); ?>
                                </label>
                                <input type="text" class="form-input" id="billing_first_name" name="billing_first_name"
                                       value="<?php echo esc_attr( $checkout->get_value( 'billing_first_name' ) ); ?>"
                                       placeholder="John" autocomplete="given-name" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label required" for="billing_last_name">
                                    <?php esc_html_e( 'Last Name', 'temushop' ); ?>
                                </label>
                                <input type="text" class="form-input" id="billing_last_name" name="billing_last_name"
                                       value="<?php echo esc_attr( $checkout->get_value( 'billing_last_name' ) ); ?>"
                                       placeholder="Doe" autocomplete="family-name" required>
                            </div>
                        </div>

                        <div class="form-row full">
                            <div class="form-group">
                                <label class="form-label required" for="billing_email">
                                    <?php esc_html_e( 'Email Address', 'temushop' ); ?>
                                </label>
                                <input type="email" class="form-input" id="billing_email" name="billing_email"
                                       value="<?php echo esc_attr( $checkout->get_value( 'billing_email' ) ); ?>"
                                       placeholder="john@example.com" autocomplete="email" required>
                            </div>
                        </div>

                        <div class="form-row full">
                            <div class="form-group">
                                <label class="form-label" for="billing_phone">
                                    <?php esc_html_e( 'Phone Number', 'temushop' ); ?>
                                </label>
                                <input type="tel" class="form-input" id="billing_phone" name="billing_phone"
                                       value="<?php echo esc_attr( $checkout->get_value( 'billing_phone' ) ); ?>"
                                       placeholder="+1 (555) 000-0000" autocomplete="tel">
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Shipping Address -->
                    <div class="checkout-form-section">
                        <h2 class="checkout-section-title">
                            <span class="step-num">2</span>
                            <?php esc_html_e( 'Shipping Address', 'temushop' ); ?>
                        </h2>

                        <div class="form-row full">
                            <div class="form-group">
                                <label class="form-label required" for="billing_address_1">
                                    <?php esc_html_e( 'Street Address', 'temushop' ); ?>
                                </label>
                                <input type="text" class="form-input" id="billing_address_1" name="billing_address_1"
                                       value="<?php echo esc_attr( $checkout->get_value( 'billing_address_1' ) ); ?>"
                                       placeholder="123 Main Street" autocomplete="address-line1" required>
                            </div>
                        </div>

                        <div class="form-row full">
                            <div class="form-group">
                                <label class="form-label" for="billing_address_2">
                                    <?php esc_html_e( 'Apartment, suite, etc. (optional)', 'temushop' ); ?>
                                </label>
                                <input type="text" class="form-input" id="billing_address_2" name="billing_address_2"
                                       value="<?php echo esc_attr( $checkout->get_value( 'billing_address_2' ) ); ?>"
                                       placeholder="Apt 4B" autocomplete="address-line2">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label required" for="billing_city">
                                    <?php esc_html_e( 'City', 'temushop' ); ?>
                                </label>
                                <input type="text" class="form-input" id="billing_city" name="billing_city"
                                       value="<?php echo esc_attr( $checkout->get_value( 'billing_city' ) ); ?>"
                                       placeholder="New York" autocomplete="address-level2" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="billing_state">
                                    <?php esc_html_e( 'State / Province', 'temushop' ); ?>
                                </label>
                                <input type="text" class="form-input" id="billing_state" name="billing_state"
                                       value="<?php echo esc_attr( $checkout->get_value( 'billing_state' ) ); ?>"
                                       placeholder="NY" autocomplete="address-level1">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label required" for="billing_postcode">
                                    <?php esc_html_e( 'ZIP / Postal Code', 'temushop' ); ?>
                                </label>
                                <input type="text" class="form-input" id="billing_postcode" name="billing_postcode"
                                       value="<?php echo esc_attr( $checkout->get_value( 'billing_postcode' ) ); ?>"
                                       placeholder="10001" autocomplete="postal-code" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label required" for="billing_country">
                                    <?php esc_html_e( 'Country', 'temushop' ); ?>
                                </label>
                                <select class="form-select" id="billing_country" name="billing_country"
                                        autocomplete="country" required>
                                    <?php
                                    $countries = WC()->countries->get_allowed_countries();
                                    $selected_country = $checkout->get_value( 'billing_country' ) ?: WC()->countries->get_base_country();
                                    foreach ( $countries as $code => $name ) :
                                        ?>
                                        <option value="<?php echo esc_attr( $code ); ?>"
                                                <?php selected( $code, $selected_country ); ?>>
                                            <?php echo esc_html( $name ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Ship to different address -->
                        <div style="margin-top:16px;">
                            <label style="display:flex; align-items:center; gap:8px; font-size:14px; cursor:pointer; font-weight:500; color:var(--gray-700);">
                                <input type="checkbox" id="ship-to-different-address-checkbox" name="ship_to_different_address"
                                       value="1" <?php checked( $checkout->get_value( 'ship_to_different_address' ) ); ?>
                                       style="accent-color:var(--primary); width:16px; height:16px;">
                                <?php esc_html_e( 'Ship to a different address?', 'temushop' ); ?>
                            </label>
                        </div>

                        <!-- Order notes -->
                        <div class="form-row full" style="margin-top:16px;">
                            <div class="form-group">
                                <label class="form-label" for="order_comments">
                                    <?php esc_html_e( 'Order Notes (optional)', 'temushop' ); ?>
                                </label>
                                <textarea class="form-input" id="order_comments" name="order_comments"
                                          rows="3" style="resize:vertical;"
                                          placeholder="<?php esc_attr_e( 'Notes about your order, e.g. special delivery instructions.', 'temushop' ); ?>"><?php echo esc_textarea( $checkout->get_value( 'order_comments' ) ); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Payment Method -->
                    <div class="checkout-form-section">
                        <h2 class="checkout-section-title">
                            <span class="step-num">3</span>
                            <?php esc_html_e( 'Payment Method', 'temushop' ); ?>
                        </h2>

                        <?php if ( WC()->cart->needs_payment() ) : ?>
                            <div class="payment-methods" id="payment">
                                <?php do_action( 'woocommerce_review_order_before_payment' ); ?>
                                <?php woocommerce_checkout_payment(); ?>
                                <?php do_action( 'woocommerce_review_order_after_payment' ); ?>
                            </div>
                        <?php endif; ?>

                        <!-- SSL Security Notice -->
                        <div style="display:flex; align-items:center; gap:8px; margin-top:16px; padding:12px; background:var(--gray-100); border-radius:6px;">
                            <span style="font-size:20px;">🔒</span>
                            <span style="font-size:12px; color:var(--gray-600);">
                                <?php esc_html_e( 'Your payment information is encrypted and secure. We never store your card details.', 'temushop' ); ?>
                            </span>
                        </div>
                    </div>

                </div><!-- .checkout-form-wrap -->

                <!-- Right: Order Summary -->
                <div class="checkout-order-summary">
                    <h3 class="checkout-section-title" style="margin-bottom:16px; font-size:16px; border-bottom:2px solid var(--gray-100); padding-bottom:12px;">
                        📦 <?php esc_html_e( 'Your Order', 'temushop' ); ?>
                    </h3>

                    <!-- Order Items List -->
                    <div class="order-items-list">
                        <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                            $product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                            if ( ! $product || ! $product->exists() ) continue;
                            ?>
                            <div class="order-item">
                                <div class="order-item-img">
                                    <?php echo wp_kses_post( $product->get_image( 'thumbnail' ) ); ?>
                                    <span class="order-item-qty-badge"><?php echo esc_html( $cart_item['quantity'] ); ?></span>
                                </div>
                                <div class="order-item-name">
                                    <?php echo esc_html( $product->get_name() ); ?>
                                    <?php echo wc_get_formatted_cart_item_data( $cart_item ); ?>
                                </div>
                                <div class="order-item-price">
                                    <?php echo wp_kses_post( WC()->cart->get_product_subtotal( $product, $cart_item['quantity'] ) ); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Coupon (if enabled) -->
                    <?php if ( wc_coupons_enabled() ) : ?>
                        <div style="margin-bottom:16px;">
                            <div style="display:flex; gap:8px;">
                                <input type="text" id="checkout_coupon_code"
                                       placeholder="<?php esc_attr_e( 'Coupon code', 'temushop' ); ?>"
                                       style="flex:1; padding:8px 12px; border:1px solid var(--gray-300); border-radius:6px; font-size:13px; outline:none;">
                                <button type="button" id="checkout_apply_coupon"
                                        style="padding:8px 14px; background:var(--dark); color:#fff; border:none; border-radius:6px; font-size:13px; font-weight:600; cursor:pointer;">
                                    <?php esc_html_e( 'Apply', 'temushop' ); ?>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Totals -->
                    <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
                    <?php do_action( 'woocommerce_checkout_order_review' ); ?>

                    <!-- Summary Rows (Fallback) -->
                    <div class="summary-row">
                        <span><?php esc_html_e( 'Subtotal', 'temushop' ); ?></span>
                        <span><?php echo WC()->cart->get_cart_subtotal(); ?></span>
                    </div>
                    <div class="summary-row">
                        <span><?php esc_html_e( 'Shipping', 'temushop' ); ?></span>
                        <span style="color:var(--green); font-weight:600;"><?php esc_html_e( 'FREE', 'temushop' ); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span><?php esc_html_e( 'Total', 'temushop' ); ?></span>
                        <span class="value"><?php echo WC()->cart->get_total(); ?></span>
                    </div>

                    <!-- Place Order Button -->
                    <div id="place_order_wrap">
                        <?php do_action( 'woocommerce_review_order_before_submit' ); ?>

                        <button type="submit" class="place-order-btn" id="place_order" name="woocommerce_checkout_place_order"
                                value="<?php esc_attr_e( 'Place order', 'temushop' ); ?>">
                            🔒 <?php esc_html_e( 'Place Order', 'temushop' ); ?>
                        </button>

                        <?php do_action( 'woocommerce_review_order_after_submit' ); ?>
                        <?php wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' ); ?>
                    </div>

                    <div class="secure-checkout-badge">
                        🔒 <?php esc_html_e( 'Secure & Encrypted Checkout', 'temushop' ); ?>
                    </div>

                    <!-- Payment logos -->
                    <div style="display:flex; justify-content:center; gap:6px; margin-top:14px; flex-wrap:wrap;">
                        <span style="background:var(--gray-100); border-radius:4px; padding:4px 8px; font-size:11px; font-weight:700; color:var(--gray-600);">VISA</span>
                        <span style="background:var(--gray-100); border-radius:4px; padding:4px 8px; font-size:11px; font-weight:700; color:var(--gray-600);">MC</span>
                        <span style="background:var(--gray-100); border-radius:4px; padding:4px 8px; font-size:11px; font-weight:700; color:var(--gray-600);">AMEX</span>
                        <span style="background:var(--gray-100); border-radius:4px; padding:4px 8px; font-size:11px; font-weight:700; color:var(--gray-600);">PayPal</span>
                        <span style="background:var(--gray-100); border-radius:4px; padding:4px 8px; font-size:11px; font-weight:700; color:var(--gray-600);">Apple Pay</span>
                    </div>

                    <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
                </div><!-- .checkout-order-summary -->

            </div><!-- .checkout-layout -->

        <?php endif; ?>

    </form>

    <?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payment method selection styling
    document.querySelectorAll('.payment_methods input[type="radio"]').forEach(function(radio) {
        const method = radio.closest('.payment_method');
        if (method) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.payment_method').forEach(function(m) {
                    m.classList.remove('active');
                    m.style.borderColor = 'var(--gray-200)';
                    m.style.background = '';
                });
                if (radio.checked) {
                    method.classList.add('active');
                    method.style.borderColor = 'var(--primary)';
                    method.style.background = '#FFF5F2';
                }
            });
            // Init
            if (radio.checked) {
                method.classList.add('active');
                method.style.borderColor = 'var(--primary)';
                method.style.background = '#FFF5F2';
            }
        }
    });

    // Place order button loading state
    const form = document.querySelector('form.checkout');
    const placeOrderBtn = document.getElementById('place_order');
    if (form && placeOrderBtn) {
        form.addEventListener('submit', function() {
            placeOrderBtn.disabled = true;
            placeOrderBtn.textContent = '⏳ Processing...';
        });
    }
});
</script>

<?php get_footer(); ?>
