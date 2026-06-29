<?php
/**
 * Template Name: TemuShop Homepage
 * Template Post Type: page
 *
 * Full homepage layout with hero, flash sale, categories, featured products.
 *
 * @package TemuShop
 */

get_header();

$shop_url = class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' );

// ============================================================
// HERO BANNER
// ============================================================
get_template_part( 'template-parts/hero-banner' );

// ============================================================
// FLASH SALE SECTION
// ============================================================
if ( class_exists( 'WooCommerce' ) ) :
    get_template_part( 'template-parts/flash-sale' );
endif;

// ============================================================
// CATEGORY BUBBLES
// ============================================================
if ( class_exists( 'WooCommerce' ) ) :
    $categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'number'     => 16,
    ) );
    $cat_icons = array(
        'electronics' => '📱', 'fashion' => '👗', 'clothing' => '👕',
        'home' => '🏠', 'garden' => '🌱', 'sports' => '⚽',
        'beauty' => '💄', 'health' => '💊', 'toys' => '🎮',
        'books' => '📚', 'food' => '🍕', 'jewelry' => '💍',
        'automotive' => '🚗', 'pet' => '🐾', 'office' => '💼',
        'baby' => '👶',
    );
    if ( $categories && ! is_wp_error( $categories ) ) : ?>
        <div class="categories-section">
            <div class="container">
                <div class="section-title">
                    <span>🛍️ <?php esc_html_e( 'Shop by Category', 'temushop' ); ?></span>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="view-all">
                        <?php esc_html_e( 'View All', 'temushop' ); ?> →
                    </a>
                </div>
                <div class="categories-scroll">
                    <!-- "All" bubble -->
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="category-bubble">
                        <div class="category-bubble-img">🏪</div>
                        <span class="category-bubble-name"><?php esc_html_e( 'All', 'temushop' ); ?></span>
                    </a>
                    <?php foreach ( $categories as $cat ) :
                        $thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
                        $cat_lower = strtolower( $cat->slug );
                        $icon = '🛍️';
                        foreach ( $cat_icons as $key => $emoji ) {
                            if ( strpos( $cat_lower, $key ) !== false ) {
                                $icon = $emoji;
                                break;
                            }
                        }
                        ?>
                        <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="category-bubble">
                            <div class="category-bubble-img">
                                <?php if ( $thumbnail_id ) : ?>
                                    <img src="<?php echo esc_url( wp_get_attachment_image_url( $thumbnail_id, 'temushop-category' ) ); ?>"
                                         alt="<?php echo esc_attr( $cat->name ); ?>" loading="lazy">
                                <?php else : ?>
                                    <?php echo esc_html( $icon ); ?>
                                <?php endif; ?>
                            </div>
                            <span class="category-bubble-name"><?php echo esc_html( $cat->name ); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif;
endif;

// ============================================================
// FEATURED PRODUCTS SECTION
// ============================================================
if ( class_exists( 'WooCommerce' ) ) :
    $featured_products = wc_get_products( array(
        'status'     => 'publish',
        'limit'      => 10,
        'featured'   => true,
        'orderby'    => 'date',
        'order'      => 'DESC',
    ) );

    // If no featured, fall back to latest
    if ( empty( $featured_products ) ) {
        $featured_products = wc_get_products( array(
            'status'  => 'publish',
            'limit'   => 10,
            'orderby' => 'date',
            'order'   => 'DESC',
        ) );
    }

    if ( ! empty( $featured_products ) ) : ?>
        <section class="products-section">
            <div class="container">
                <div class="section-title">
                    <span>⭐ <?php esc_html_e( 'Featured Products', 'temushop' ); ?></span>
                    <a href="<?php echo esc_url( $shop_url ); ?>" class="view-all">
                        <?php esc_html_e( 'View All', 'temushop' ); ?> →
                    </a>
                </div>

                <div class="product-grid">
                    <?php
                    $wishlist = function_exists( 'temushop_get_wishlist' ) ? temushop_get_wishlist() : array();
                    foreach ( $featured_products as $product ) :
                        $product_id   = $product->get_id();
                        $pct          = function_exists( 'temushop_get_sale_percentage' ) ? temushop_get_sale_percentage( $product ) : 0;
                        $in_wishlist  = in_array( $product_id, $wishlist );
                        $rating       = $product->get_average_rating();
                        $review_count = $product->get_review_count();
                        $image        = $product->get_image( 'temushop-product-thumb', array( 'class' => '', 'loading' => 'lazy' ) );
                        ?>
                        <div class="product-card" data-product-id="<?php echo esc_attr( $product_id ); ?>">
                            <div class="product-card-image">
                                <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
                                    <?php echo wp_kses_post( $image ); ?>
                                </a>
                                <?php if ( $pct > 0 ) : ?>
                                    <span class="product-badge badge-sale">-<?php echo esc_html( $pct ); ?>%</span>
                                <?php elseif ( $product->is_featured() ) : ?>
                                    <span class="product-badge badge-hot">HOT</span>
                                <?php endif; ?>
                                <button class="wishlist-btn <?php echo $in_wishlist ? 'active' : ''; ?>"
                                        data-product-id="<?php echo esc_attr( $product_id ); ?>">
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
                                        <span class="product-price-current"><?php echo wc_price( $product->get_price() ); ?></span>
                                        <?php if ( $product->is_on_sale() && $product->get_regular_price() ) : ?>
                                            <span class="product-price-original"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="product-shipping">✓ <?php esc_html_e( 'Free Shipping', 'temushop' ); ?></div>
                                <div class="product-card-actions">
                                    <button class="add-to-cart-btn js-add-to-cart"
                                            data-product-id="<?php echo esc_attr( $product_id ); ?>">
                                        🛒 <?php esc_html_e( 'Add to Cart', 'temushop' ); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif;
endif;

// ============================================================
// PROMOTIONAL BANNER (Middle of page)
// ============================================================
?>
<section style="padding: 24px 0; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); margin-bottom: 8px;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Promo Card 1 -->
            <div style="background: linear-gradient(135deg, var(--primary) 0%, #FF6A33 100%); border-radius: 12px; padding: 24px; color: #fff; display:flex; align-items:center; gap:16px;">
                <div style="font-size:48px;">🎉</div>
                <div>
                    <div style="font-size:22px; font-weight:800; margin-bottom:4px;">
                        <?php esc_html_e( 'New User Deals', 'temushop' ); ?>
                    </div>
                    <div style="font-size:13px; opacity:0.9; margin-bottom:12px;">
                        <?php esc_html_e( 'Save extra 15% on your first order', 'temushop' ); ?>
                    </div>
                    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                        <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'myaccount' ) ) ); ?>"
                           style="background:#fff; color:var(--primary); padding:8px 20px; border-radius:20px; font-weight:700; font-size:13px; text-decoration:none; display:inline-block;">
                            <?php esc_html_e( 'Get Offer', 'temushop' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Promo Card 2 -->
            <div style="background: linear-gradient(135deg, #1565C0 0%, #1976D2 100%); border-radius: 12px; padding: 24px; color: #fff; display:flex; align-items:center; gap:16px;">
                <div style="font-size:48px;">📱</div>
                <div>
                    <div style="font-size:22px; font-weight:800; margin-bottom:4px;">
                        <?php esc_html_e( 'Download App', 'temushop' ); ?>
                    </div>
                    <div style="font-size:13px; opacity:0.9; margin-bottom:12px;">
                        <?php esc_html_e( 'Get extra 10% off with our mobile app', 'temushop' ); ?>
                    </div>
                    <a href="#" style="background:#fff; color:#1565C0; padding:8px 20px; border-radius:20px; font-weight:700; font-size:13px; text-decoration:none; display:inline-block;">
                        <?php esc_html_e( 'Download Now', 'temushop' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// ============================================================
// NEW ARRIVALS SECTION
// ============================================================
if ( class_exists( 'WooCommerce' ) ) :
    $new_products = wc_get_products( array(
        'status'  => 'publish',
        'limit'   => 10,
        'orderby' => 'date',
        'order'   => 'DESC',
    ) );

    if ( ! empty( $new_products ) ) : ?>
        <section class="products-section">
            <div class="container">
                <div class="section-title">
                    <span>🆕 <?php esc_html_e( 'New Arrivals', 'temushop' ); ?></span>
                    <a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $shop_url ) ); ?>" class="view-all">
                        <?php esc_html_e( 'View All', 'temushop' ); ?> →
                    </a>
                </div>

                <div class="product-grid">
                    <?php
                    $wishlist = function_exists( 'temushop_get_wishlist' ) ? temushop_get_wishlist() : array();
                    foreach ( $new_products as $product ) :
                        $product_id   = $product->get_id();
                        $pct          = function_exists( 'temushop_get_sale_percentage' ) ? temushop_get_sale_percentage( $product ) : 0;
                        $in_wishlist  = in_array( $product_id, $wishlist );
                        $rating       = $product->get_average_rating();
                        $review_count = $product->get_review_count();
                        $image        = $product->get_image( 'temushop-product-thumb', array( 'class' => '', 'loading' => 'lazy' ) );
                        ?>
                        <div class="product-card" data-product-id="<?php echo esc_attr( $product_id ); ?>">
                            <div class="product-card-image">
                                <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
                                    <?php echo wp_kses_post( $image ); ?>
                                </a>
                                <span class="product-badge badge-new">NEW</span>
                                <button class="wishlist-btn <?php echo $in_wishlist ? 'active' : ''; ?>"
                                        data-product-id="<?php echo esc_attr( $product_id ); ?>">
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
                                        <span class="product-price-current"><?php echo wc_price( $product->get_price() ); ?></span>
                                        <?php if ( $product->is_on_sale() && $product->get_regular_price() ) : ?>
                                            <span class="product-price-original"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="product-shipping">✓ <?php esc_html_e( 'Free Shipping', 'temushop' ); ?></div>
                                <div class="product-card-actions">
                                    <button class="add-to-cart-btn js-add-to-cart"
                                            data-product-id="<?php echo esc_attr( $product_id ); ?>">
                                        🛒 <?php esc_html_e( 'Add to Cart', 'temushop' ); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif;
endif;

// ============================================================
// BEST SELLERS SECTION
// ============================================================
if ( class_exists( 'WooCommerce' ) ) :
    $bestsellers = wc_get_products( array(
        'status'  => 'publish',
        'limit'   => 10,
        'orderby' => 'popularity',
        'order'   => 'DESC',
    ) );

    if ( ! empty( $bestsellers ) ) : ?>
        <section class="products-section" style="background:#fff; padding:20px 0 28px;">
            <div class="container">
                <div class="section-title">
                    <span>🏆 <?php esc_html_e( 'Best Sellers', 'temushop' ); ?></span>
                    <a href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', $shop_url ) ); ?>" class="view-all">
                        <?php esc_html_e( 'View All', 'temushop' ); ?> →
                    </a>
                </div>

                <div class="product-grid">
                    <?php
                    $wishlist = function_exists( 'temushop_get_wishlist' ) ? temushop_get_wishlist() : array();
                    foreach ( $bestsellers as $product ) :
                        $product_id   = $product->get_id();
                        $pct          = function_exists( 'temushop_get_sale_percentage' ) ? temushop_get_sale_percentage( $product ) : 0;
                        $in_wishlist  = in_array( $product_id, $wishlist );
                        $rating       = $product->get_average_rating();
                        $review_count = $product->get_review_count();
                        $image        = $product->get_image( 'temushop-product-thumb', array( 'class' => '', 'loading' => 'lazy' ) );
                        ?>
                        <div class="product-card" data-product-id="<?php echo esc_attr( $product_id ); ?>">
                            <div class="product-card-image">
                                <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
                                    <?php echo wp_kses_post( $image ); ?>
                                </a>
                                <?php if ( $pct > 0 ) : ?>
                                    <span class="product-badge badge-sale">-<?php echo esc_html( $pct ); ?>%</span>
                                <?php else : ?>
                                    <span class="product-badge badge-hot">🏆 BEST</span>
                                <?php endif; ?>
                                <button class="wishlist-btn <?php echo $in_wishlist ? 'active' : ''; ?>"
                                        data-product-id="<?php echo esc_attr( $product_id ); ?>">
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
                                        <span class="product-price-current"><?php echo wc_price( $product->get_price() ); ?></span>
                                        <?php if ( $product->is_on_sale() && $product->get_regular_price() ) : ?>
                                            <span class="product-price-original"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="product-shipping">✓ <?php esc_html_e( 'Free Shipping', 'temushop' ); ?></div>
                                <div class="product-card-actions">
                                    <button class="add-to-cart-btn js-add-to-cart"
                                            data-product-id="<?php echo esc_attr( $product_id ); ?>">
                                        🛒 <?php esc_html_e( 'Add to Cart', 'temushop' ); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif;
endif;

get_footer();
