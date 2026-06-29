<?php
/**
 * WooCommerce Single Product Template
 *
 * @package TemuShop
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
    the_post();
    global $product;

    if ( ! $product ) {
        get_footer();
        return;
    }

    $product_id   = $product->get_id();
    $pct          = function_exists( 'temushop_get_sale_percentage' ) ? temushop_get_sale_percentage( $product ) : 0;
    $rating       = $product->get_average_rating();
    $review_count = $product->get_review_count();
    $wishlist     = function_exists( 'temushop_get_wishlist' ) ? temushop_get_wishlist() : array();
    $in_wishlist  = in_array( $product_id, $wishlist );

    // Gallery images
    $gallery_ids = $product->get_gallery_image_ids();
    $main_img_id = $product->get_image_id();
    $all_img_ids = array_merge( $main_img_id ? array( $main_img_id ) : array(), $gallery_ids );
    ?>

<div class="container">

    <!-- Breadcrumb -->
    <div class="breadcrumb-wrap">
        <nav class="breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'temushop' ); ?></a>
            <span class="separator">›</span>
            <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"><?php esc_html_e( 'Shop', 'temushop' ); ?></a>
            <?php
            $categories = $product->get_category_ids();
            if ( ! empty( $categories ) ) :
                $cat = get_term( $categories[0], 'product_cat' );
                if ( $cat && ! is_wp_error( $cat ) ) :
                    ?>
                    <span class="separator">›</span>
                    <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
                <?php endif;
            endif;
            ?>
            <span class="separator">›</span>
            <span class="current"><?php echo esc_html( $product->get_name() ); ?></span>
        </nav>
    </div>

    <?php do_action( 'woocommerce_before_single_product' ); ?>

    <article id="product-<?php the_ID(); ?>" <?php post_class( '' ); ?> itemscope itemtype="https://schema.org/Product">

        <div class="single-product-layout">

            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="gallery-main" id="galleryMain">
                    <?php if ( $main_img_id ) : ?>
                        <img
                            src="<?php echo esc_url( wp_get_attachment_image_url( $main_img_id, 'temushop-product-large' ) ); ?>"
                            alt="<?php echo esc_attr( $product->get_name() ); ?>"
                            id="mainProductImage"
                            itemprop="image"
                        >
                    <?php else : ?>
                        <img src="<?php echo esc_url( wc_placeholder_img_src( 'temushop-product-large' ) ); ?>"
                             alt="<?php esc_attr_e( 'Product Image', 'temushop' ); ?>"
                             id="mainProductImage">
                    <?php endif; ?>
                    <div class="gallery-zoom-hint"><?php esc_html_e( '🔍 Click to zoom', 'temushop' ); ?></div>
                </div>

                <?php if ( count( $all_img_ids ) > 1 ) : ?>
                    <div class="gallery-thumbnails">
                        <?php foreach ( $all_img_ids as $index => $img_id ) : ?>
                            <div class="gallery-thumb <?php echo $index === 0 ? 'active' : ''; ?>"
                                 data-full="<?php echo esc_url( wp_get_attachment_image_url( $img_id, 'temushop-product-large' ) ); ?>">
                                <img src="<?php echo esc_url( wp_get_attachment_image_url( $img_id, 'thumbnail' ) ); ?>"
                                     alt="<?php printf( esc_attr__( 'Product image %d', 'temushop' ), $index + 1 ); ?>"
                                     loading="lazy">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Product Information -->
            <div class="product-info">

                <h1 class="product-title" itemprop="name"><?php echo esc_html( $product->get_name() ); ?></h1>

                <!-- Badges -->
                <div class="product-meta-badges">
                    <?php if ( $pct > 0 ) : ?>
                        <span class="meta-badge badge-sale">🔥 -<?php echo esc_html( $pct ); ?>% OFF</span>
                    <?php endif; ?>
                    <?php if ( $product->is_in_stock() ) : ?>
                        <span class="meta-badge badge-stock">✓ <?php esc_html_e( 'In Stock', 'temushop' ); ?></span>
                    <?php else : ?>
                        <span class="meta-badge" style="background:#FFF8E1; color:#FF8F00; border:1px solid #FFCC02;">
                            <?php esc_html_e( 'Out of Stock', 'temushop' ); ?>
                        </span>
                    <?php endif; ?>
                    <?php if ( $product->is_featured() ) : ?>
                        <span class="meta-badge" style="background:#E8EAF6; color:#3F51B5; border:1px solid #C5CAE9;">⭐ <?php esc_html_e( 'Featured', 'temushop' ); ?></span>
                    <?php endif; ?>
                </div>

                <!-- Rating Bar -->
                <div class="product-rating-bar" itemprop="aggregateRating" itemscope itemtype="https://schema.org/AggregateRating">
                    <div class="rating-score"><?php echo esc_html( number_format( $rating, 1 ) ); ?></div>
                    <div class="rating-details">
                        <div class="stars">
                            <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                <span class="star <?php echo $i <= floor( $rating ) ? 'filled' : ( $i - 0.5 <= $rating ? 'half' : '' ); ?>" style="font-size:16px;">★</span>
                            <?php endfor; ?>
                        </div>
                        <div class="review-count">
                            <meta itemprop="ratingValue" content="<?php echo esc_attr( $rating ); ?>">
                            <meta itemprop="reviewCount" content="<?php echo esc_attr( $review_count ); ?>">
                            <?php printf(
                                /* translators: %d: number of reviews */
                                esc_html( _n( '%d review', '%d reviews', $review_count, 'temushop' ) ),
                                esc_html( $review_count )
                            ); ?>
                        </div>
                    </div>
                    <div>
                        <?php if ( comments_open() ) : ?>
                            <a href="#reviews" style="font-size:12px; color:var(--primary); text-decoration:underline;">
                                <?php esc_html_e( 'Write a review', 'temushop' ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Price Block -->
                <div class="price-block" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                    <meta itemprop="priceCurrency" content="<?php echo esc_attr( get_woocommerce_currency() ); ?>">
                    <meta itemprop="price" content="<?php echo esc_attr( $product->get_price() ); ?>">
                    <link itemprop="availability" href="<?php echo $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'; ?>">

                    <div class="price-current-large">
                        <?php echo wc_price( $product->get_price() ); ?>
                    </div>

                    <?php if ( $product->is_on_sale() && $product->get_regular_price() ) : ?>
                        <div class="price-meta">
                            <span class="price-original-large"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                            <?php if ( $pct > 0 ) : ?>
                                <span class="price-discount-pct">Save <?php echo esc_html( $pct ); ?>%</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div style="margin-top: 10px; font-size: 13px; color: var(--green); font-weight: 600; display:flex; align-items:center; gap:6px;">
                        🚚 <?php esc_html_e( 'Free shipping on this item', 'temushop' ); ?>
                    </div>
                </div>

                <!-- Product Short Description -->
                <?php if ( $product->get_short_description() ) : ?>
                    <div style="font-size: 14px; color: var(--gray-700); line-height: 1.7; margin-bottom: 20px;"
                         itemprop="description">
                        <?php echo wp_kses_post( $product->get_short_description() ); ?>
                    </div>
                <?php endif; ?>

                <!-- Variable Product Attributes -->
                <?php if ( $product->is_type( 'variable' ) ) : ?>
                    <div class="product-options">
                        <?php
                        $variations = $product->get_variation_attributes();
                        foreach ( $variations as $attribute_name => $options ) :
                            $label = wc_attribute_label( $attribute_name );
                            ?>
                            <div class="option-group">
                                <div class="option-label">
                                    <?php echo esc_html( $label ); ?>:
                                    <span class="selected-value" id="selected-<?php echo esc_attr( $attribute_name ); ?>"></span>
                                </div>
                                <div class="option-swatches">
                                    <?php foreach ( $options as $option ) : ?>
                                        <button class="option-swatch"
                                                data-attribute="<?php echo esc_attr( $attribute_name ); ?>"
                                                data-value="<?php echo esc_attr( $option ); ?>">
                                            <?php echo esc_html( $option ); ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Add to Cart Form -->
                <?php if ( $product->is_purchasable() ) : ?>
                    <form class="cart" method="post" enctype='multipart/form-data'>
                        <?php
                        // Nonce for add to cart
                        wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' );
                        ?>

                        <div class="quantity-add-row">
                            <!-- Quantity -->
                            <?php if ( ! $product->is_sold_individually() ) : ?>
                                <div class="quantity-control">
                                    <button type="button" class="qty-btn" id="qtyDecrease" aria-label="<?php esc_attr_e( 'Decrease quantity', 'temushop' ); ?>">−</button>
                                    <input
                                        type="number"
                                        class="qty-input"
                                        id="qtyInput"
                                        name="quantity"
                                        value="1"
                                        min="1"
                                        max="<?php echo esc_attr( $product->get_max_purchase_quantity() ); ?>"
                                        step="1"
                                    >
                                    <button type="button" class="qty-btn" id="qtyIncrease" aria-label="<?php esc_attr_e( 'Increase quantity', 'temushop' ); ?>">+</button>
                                </div>
                            <?php else : ?>
                                <input type="hidden" name="quantity" value="1">
                            <?php endif; ?>

                            <!-- Add to Cart Button -->
                            <?php if ( $product->is_in_stock() ) : ?>
                                <button type="submit"
                                        name="add-to-cart"
                                        value="<?php echo esc_attr( $product_id ); ?>"
                                        class="add-to-cart-large js-add-to-cart"
                                        data-product-id="<?php echo esc_attr( $product_id ); ?>">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="9" cy="21" r="1"/>
                                        <circle cx="20" cy="21" r="1"/>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                    </svg>
                                    <?php esc_html_e( 'Add to Cart', 'temushop' ); ?>
                                </button>
                            <?php else : ?>
                                <button type="button" class="add-to-cart-large" disabled style="opacity:0.5; cursor:not-allowed;">
                                    <?php esc_html_e( 'Out of Stock', 'temushop' ); ?>
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- Wishlist + Buy Now Row -->
                        <div style="display:flex; gap:10px; margin-bottom:20px;">
                            <button type="button"
                                    class="wishlist-btn-full <?php echo $in_wishlist ? 'active' : ''; ?>"
                                    data-product-id="<?php echo esc_attr( $product_id ); ?>"
                                    style="flex:1; padding:12px; background:<?php echo $in_wishlist ? 'var(--primary)' : 'var(--white)'; ?>; color:<?php echo $in_wishlist ? '#fff' : 'var(--gray-700)'; ?>; border:2px solid <?php echo $in_wishlist ? 'var(--primary)' : 'var(--gray-300)'; ?>; border-radius:6px; font-weight:600; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px; font-size:14px; transition:all 0.2s;">
                                ♥ <?php $in_wishlist ? esc_html_e( 'In Wishlist', 'temushop' ) : esc_html_e( 'Add to Wishlist', 'temushop' ); ?>
                            </button>
                            <a href="<?php echo esc_url( wc_get_checkout_url() . '?add-to-cart=' . $product_id ); ?>"
                               class="buy-now-btn" style="flex:1; text-align:center; text-decoration:none; display:flex; align-items:center; justify-content:center;">
                                <?php esc_html_e( 'Buy Now', 'temushop' ); ?>
                            </a>
                        </div>

                    </form>
                <?php endif; ?>

                <!-- Product Guarantees -->
                <div class="product-guarantees">
                    <div class="guarantee-item">
                        <span class="guarantee-icon">🔒</span>
                        <span><?php esc_html_e( 'Secure Payment', 'temushop' ); ?></span>
                    </div>
                    <div class="guarantee-item">
                        <span class="guarantee-icon">🚚</span>
                        <span><?php esc_html_e( 'Free Shipping', 'temushop' ); ?></span>
                    </div>
                    <div class="guarantee-item">
                        <span class="guarantee-icon">↩️</span>
                        <span><?php esc_html_e( '30-Day Returns', 'temushop' ); ?></span>
                    </div>
                    <div class="guarantee-item">
                        <span class="guarantee-icon">✅</span>
                        <span><?php esc_html_e( 'Quality Checked', 'temushop' ); ?></span>
                    </div>
                </div>

                <!-- Product Meta -->
                <div style="font-size:12px; color:var(--gray-500); padding:12px 0; border-top:1px solid var(--gray-100);">
                    <?php if ( $product->get_sku() ) : ?>
                        <div style="margin-bottom:4px;">
                            <strong><?php esc_html_e( 'SKU:', 'temushop' ); ?></strong>
                            <span itemprop="sku"><?php echo esc_html( $product->get_sku() ); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php $cats = $product->get_category_ids(); ?>
                    <?php if ( ! empty( $cats ) ) : ?>
                        <div style="margin-bottom:4px;">
                            <strong><?php esc_html_e( 'Category:', 'temushop' ); ?></strong>
                            <?php
                            $cat_links = array();
                            foreach ( $cats as $cat_id ) {
                                $cat = get_term( $cat_id, 'product_cat' );
                                if ( $cat && ! is_wp_error( $cat ) ) {
                                    $cat_links[] = '<a href="' . esc_url( get_term_link( $cat ) ) . '" style="color:var(--primary);">' . esc_html( $cat->name ) . '</a>';
                                }
                            }
                            echo implode( ', ', $cat_links );
                            ?>
                        </div>
                    <?php endif; ?>

                    <!-- Share -->
                    <div style="margin-top:8px; display:flex; align-items:center; gap:8px;">
                        <strong><?php esc_html_e( 'Share:', 'temushop' ); ?></strong>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( get_permalink() ); ?>"
                           target="_blank" rel="noopener"
                           style="color:var(--primary); font-size:13px; text-decoration:none;">Facebook</a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( get_permalink() ); ?>&text=<?php echo urlencode( $product->get_name() ); ?>"
                           target="_blank" rel="noopener"
                           style="color:var(--primary); font-size:13px; text-decoration:none;">Twitter</a>
                        <a href="https://pinterest.com/pin/create/button/?url=<?php echo urlencode( get_permalink() ); ?>"
                           target="_blank" rel="noopener"
                           style="color:var(--primary); font-size:13px; text-decoration:none;">Pinterest</a>
                    </div>
                </div>

            </div><!-- .product-info -->
        </div><!-- .single-product-layout -->

        <!-- Product Tabs -->
        <div class="product-tabs" style="margin-bottom:32px;">
            <div class="tab-nav">
                <button class="tab-btn active" data-tab="description">
                    <?php esc_html_e( 'Description', 'temushop' ); ?>
                </button>
                <?php if ( $product->get_attributes() ) : ?>
                    <button class="tab-btn" data-tab="specifications">
                        <?php esc_html_e( 'Specifications', 'temushop' ); ?>
                    </button>
                <?php endif; ?>
                <?php if ( comments_open() ) : ?>
                    <button class="tab-btn" data-tab="reviews" id="reviewsTabBtn">
                        <?php printf( esc_html__( 'Reviews (%d)', 'temushop' ), esc_html( $review_count ) ); ?>
                    </button>
                <?php endif; ?>
                <button class="tab-btn" data-tab="shipping">
                    <?php esc_html_e( 'Shipping', 'temushop' ); ?>
                </button>
            </div>

            <!-- Description Tab -->
            <div class="tab-content active" id="tab-description">
                <?php
                $description = $product->get_description();
                if ( $description ) :
                    echo wp_kses_post( apply_filters( 'the_content', $description ) );
                else :
                    ?>
                    <p style="color:var(--gray-500);">
                        <?php esc_html_e( 'No description available for this product.', 'temushop' ); ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Specifications Tab -->
            <?php if ( $product->get_attributes() ) : ?>
                <div class="tab-content" id="tab-specifications">
                    <table style="width:100%; border-collapse:collapse; font-size:14px;">
                        <tbody>
                            <?php foreach ( $product->get_attributes() as $attribute ) :
                                if ( ! $attribute->get_visible() ) continue;
                                ?>
                                <tr>
                                    <th style="padding:10px 16px; background:var(--gray-100); font-weight:600; text-align:left; width:30%; border-bottom:1px solid var(--gray-200); color:var(--gray-700);">
                                        <?php echo esc_html( wc_attribute_label( $attribute->get_name() ) ); ?>
                                    </th>
                                    <td style="padding:10px 16px; border-bottom:1px solid var(--gray-200); color:var(--dark);">
                                        <?php
                                        $values = array_map( 'esc_html', $attribute->get_terms()
                                            ? wp_list_pluck( $attribute->get_terms(), 'name' )
                                            : array_map( 'trim', explode( '|', $attribute->get_options()[0] ?? '' ) )
                                        );
                                        echo implode( ', ', $values );
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <!-- Reviews Tab -->
            <?php if ( comments_open() ) : ?>
                <div class="tab-content" id="tab-reviews">
                    <div id="reviews">
                        <?php comments_template(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Shipping Tab -->
            <div class="tab-content" id="tab-shipping">
                <div style="display:grid; gap:16px;">
                    <div style="display:flex; gap:12px; align-items:flex-start;">
                        <span style="font-size:28px;">🚚</span>
                        <div>
                            <strong style="display:block; margin-bottom:4px;"><?php esc_html_e( 'Free Standard Shipping', 'temushop' ); ?></strong>
                            <p style="font-size:13px; color:var(--gray-600);"><?php esc_html_e( 'Estimated delivery: 7-14 business days. Free on all orders over $29.', 'temushop' ); ?></p>
                        </div>
                    </div>
                    <div style="display:flex; gap:12px; align-items:flex-start;">
                        <span style="font-size:28px;">⚡</span>
                        <div>
                            <strong style="display:block; margin-bottom:4px;"><?php esc_html_e( 'Express Shipping', 'temushop' ); ?></strong>
                            <p style="font-size:13px; color:var(--gray-600);"><?php esc_html_e( 'Estimated delivery: 3-5 business days. Available for $7.99.', 'temushop' ); ?></p>
                        </div>
                    </div>
                    <div style="display:flex; gap:12px; align-items:flex-start;">
                        <span style="font-size:28px;">↩️</span>
                        <div>
                            <strong style="display:block; margin-bottom:4px;"><?php esc_html_e( 'Free Returns', 'temushop' ); ?></strong>
                            <p style="font-size:13px; color:var(--gray-600);"><?php esc_html_e( 'Return within 30 days for a full refund. No questions asked.', 'temushop' ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php do_action( 'woocommerce_after_single_product' ); ?>

    </article>

    <!-- Related Products -->
    <?php
    $related_ids = wc_get_related_products( $product_id, 5 );
    if ( ! empty( $related_ids ) ) :
        $related_products = array_filter( array_map( 'wc_get_product', $related_ids ) );
        if ( ! empty( $related_products ) ) : ?>
            <section class="products-section" style="background:var(--white); padding:24px 0; margin: 0 -16px; padding-left:16px; padding-right:16px;">
                <div class="section-title">
                    <span>🔗 <?php esc_html_e( 'You May Also Like', 'temushop' ); ?></span>
                    <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="view-all">
                        <?php esc_html_e( 'View All', 'temushop' ); ?> →
                    </a>
                </div>
                <div class="product-grid">
                    <?php foreach ( $related_products as $rel_product ) :
                        $rel_id   = $rel_product->get_id();
                        $rel_pct  = function_exists( 'temushop_get_sale_percentage' ) ? temushop_get_sale_percentage( $rel_product ) : 0;
                        $rel_img  = $rel_product->get_image( 'temushop-product-thumb', array( 'class' => '', 'loading' => 'lazy' ) );
                        ?>
                        <div class="product-card" data-product-id="<?php echo esc_attr( $rel_id ); ?>">
                            <div class="product-card-image">
                                <a href="<?php echo esc_url( get_permalink( $rel_id ) ); ?>">
                                    <?php echo wp_kses_post( $rel_img ); ?>
                                </a>
                                <?php if ( $rel_pct > 0 ) : ?>
                                    <span class="product-badge badge-sale">-<?php echo esc_html( $rel_pct ); ?>%</span>
                                <?php endif; ?>
                                <button class="wishlist-btn" data-product-id="<?php echo esc_attr( $rel_id ); ?>">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="product-card-body">
                                <h3 class="product-card-title">
                                    <a href="<?php echo esc_url( get_permalink( $rel_id ) ); ?>" style="color:inherit; text-decoration:none;">
                                        <?php echo esc_html( $rel_product->get_name() ); ?>
                                    </a>
                                </h3>
                                <div class="product-pricing">
                                    <div class="product-price-wrapper">
                                        <span class="product-price-current"><?php echo wc_price( $rel_product->get_price() ); ?></span>
                                        <?php if ( $rel_product->is_on_sale() && $rel_product->get_regular_price() ) : ?>
                                            <span class="product-price-original"><?php echo wc_price( $rel_product->get_regular_price() ); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="product-shipping">✓ <?php esc_html_e( 'Free Shipping', 'temushop' ); ?></div>
                                <div class="product-card-actions">
                                    <button class="add-to-cart-btn js-add-to-cart"
                                            data-product-id="<?php echo esc_attr( $rel_id ); ?>">
                                        🛒 <?php esc_html_e( 'Add to Cart', 'temushop' ); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif;
    endif; ?>

</div><!-- .container -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery thumbnails
    const thumbs = document.querySelectorAll('.gallery-thumb');
    const mainImg = document.getElementById('mainProductImage');

    thumbs.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
            thumbs.forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
            if (mainImg) {
                mainImg.src = thumb.dataset.full;
            }
        });
    });

    // Quantity controls
    const qtyInput = document.getElementById('qtyInput');
    const qtyDec = document.getElementById('qtyDecrease');
    const qtyInc = document.getElementById('qtyIncrease');

    if (qtyInput && qtyDec && qtyInc) {
        qtyDec.addEventListener('click', function() {
            const current = parseInt(qtyInput.value) || 1;
            if (current > 1) qtyInput.value = current - 1;
        });
        qtyInc.addEventListener('click', function() {
            const current = parseInt(qtyInput.value) || 1;
            const max = parseInt(qtyInput.max) || 9999;
            if (current < max) qtyInput.value = current + 1;
        });
    }

    // Product tabs
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const target = btn.dataset.tab;
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            const content = document.getElementById('tab-' + target);
            if (content) content.classList.add('active');
        });
    });

    // Scroll to reviews tab
    const reviewsLink = document.querySelector('a[href="#reviews"]');
    if (reviewsLink) {
        reviewsLink.addEventListener('click', function(e) {
            e.preventDefault();
            const reviewsBtn = document.getElementById('reviewsTabBtn');
            if (reviewsBtn) reviewsBtn.click();
            document.getElementById('reviews').scrollIntoView({ behavior: 'smooth' });
        });
    }

    // Variation swatches
    const swatches = document.querySelectorAll('.option-swatch');
    swatches.forEach(function(swatch) {
        swatch.addEventListener('click', function() {
            const attr = swatch.dataset.attribute;
            document.querySelectorAll('.option-swatch[data-attribute="' + attr + '"]').forEach(s => s.classList.remove('active'));
            swatch.classList.add('active');
            const label = document.getElementById('selected-' + attr);
            if (label) label.textContent = swatch.dataset.value;
        });
    });

    // Wishlist button (full-size, single product)
    const wishlistBtnFull = document.querySelector('.wishlist-btn-full');
    if (wishlistBtnFull) {
        wishlistBtnFull.addEventListener('click', function() {
            if (typeof temushopData !== 'undefined' && typeof jQuery !== 'undefined') {
                jQuery.post(temushopData.ajaxUrl, {
                    action: 'temushop_toggle_wishlist',
                    product_id: wishlistBtnFull.dataset.productId,
                    nonce: temushopData.wishlistNonce
                }, function(res) {
                    if (res.success) {
                        const added = res.data.added;
                        wishlistBtnFull.style.background = added ? 'var(--primary)' : 'var(--white)';
                        wishlistBtnFull.style.color = added ? '#fff' : 'var(--gray-700)';
                        wishlistBtnFull.style.borderColor = added ? 'var(--primary)' : 'var(--gray-300)';
                        wishlistBtnFull.classList.toggle('active', added);
                        wishlistBtnFull.innerHTML = '♥ ' + (added ? temushopData.i18n.addedToWishlist : 'Add to Wishlist');
                    }
                });
            }
        });
    }
});
</script>

<?php
endwhile;
get_footer();
?>
