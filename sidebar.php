<?php
/**
 * Sidebar Template
 *
 * @package TemuShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<aside class="shop-sidebar" id="shopSidebar">

    <!-- Filter Header (Mobile) -->
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px;"
         class="sidebar-mobile-header">
        <h2 style="font-size:18px; font-weight:700; color:var(--dark);">
            🔧 <?php esc_html_e( 'Filters', 'temushop' ); ?>
        </h2>
        <button id="sidebarClose"
                style="background:none; border:none; font-size:20px; cursor:pointer; color:var(--gray-600);">
            ✕
        </button>
    </div>

    <!-- Categories Widget -->
    <div class="sidebar-widget">
        <h3 class="widget-title">
            <?php esc_html_e( 'Categories', 'temushop' ); ?>
        </h3>
        <ul class="widget-list">
            <?php if ( class_exists( 'WooCommerce' ) ) :
                $current_cat = is_product_category() ? get_queried_object() : null;
                $categories = get_terms( array(
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => true,
                    'parent'     => 0,
                ) );
                if ( $categories && ! is_wp_error( $categories ) ) :
                    foreach ( $categories as $cat ) :
                        $active = ( $current_cat && $current_cat->term_id === $cat->term_id ) ? 'style="color:var(--primary); font-weight:700;"' : '';
                        ?>
                        <li class="widget-list-item">
                            <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
                               <?php echo $active; ?>
                               style="display:flex; justify-content:space-between; align-items:center; width:100%; text-decoration:none; color:inherit;">
                                <?php echo esc_html( $cat->name ); ?>
                                <span class="count"><?php echo esc_html( $cat->count ); ?></span>
                            </a>
                        </li>
                    <?php endforeach;
                else : ?>
                    <li class="widget-list-item">
                        <a href="#"><?php esc_html_e( 'Electronics', 'temushop' ); ?></a>
                        <span class="count">142</span>
                    </li>
                    <li class="widget-list-item">
                        <a href="#"><?php esc_html_e( 'Fashion', 'temushop' ); ?></a>
                        <span class="count">389</span>
                    </li>
                    <li class="widget-list-item">
                        <a href="#"><?php esc_html_e( 'Home & Garden', 'temushop' ); ?></a>
                        <span class="count">256</span>
                    </li>
                    <li class="widget-list-item">
                        <a href="#"><?php esc_html_e( 'Sports & Outdoors', 'temushop' ); ?></a>
                        <span class="count">178</span>
                    </li>
                    <li class="widget-list-item">
                        <a href="#"><?php esc_html_e( 'Beauty & Health', 'temushop' ); ?></a>
                        <span class="count">203</span>
                    </li>
                <?php endif;
            endif; ?>
        </ul>
    </div>

    <!-- Price Range Widget -->
    <div class="sidebar-widget">
        <h3 class="widget-title"><?php esc_html_e( 'Price Range', 'temushop' ); ?></h3>
        <div class="price-range-slider">
            <input type="range" class="range-slider" id="priceRangeMax"
                   min="0" max="500" value="200"
                   oninput="document.getElementById('maxPriceDisplay').value = '$' + this.value">
            <div class="price-range-inputs">
                <input type="text" id="minPriceDisplay" value="$0" placeholder="Min"
                       style="padding:8px 10px; border:1px solid var(--gray-300); border-radius:4px; font-size:13px; text-align:center; outline:none; width:100%;">
                <span style="align-self:center; color:var(--gray-400);">—</span>
                <input type="text" id="maxPriceDisplay" value="$200" placeholder="Max"
                       style="padding:8px 10px; border:1px solid var(--gray-300); border-radius:4px; font-size:13px; text-align:center; outline:none; width:100%;">
            </div>
            <form method="get" action="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
                <input type="hidden" name="min_price" id="minPriceInput" value="0">
                <input type="hidden" name="max_price" id="maxPriceInput" value="200">
                <?php
                // Preserve existing query vars
                if ( isset( $_GET['orderby'] ) ) {
                    echo '<input type="hidden" name="orderby" value="' . esc_attr( $_GET['orderby'] ) . '">';
                }
                ?>
                <button type="submit" class="filter-apply-btn">
                    <?php esc_html_e( 'Apply Price Filter', 'temushop' ); ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Rating Filter -->
    <div class="sidebar-widget">
        <h3 class="widget-title"><?php esc_html_e( 'Rating', 'temushop' ); ?></h3>
        <div class="rating-filter">
            <?php for ( $i = 4; $i >= 1; $i-- ) : ?>
                <div class="stars-row">
                    <a href="<?php echo esc_url( add_query_arg( 'rating_filter', $i ) ); ?>"
                       style="display:flex; align-items:center; gap:6px; text-decoration:none; color:var(--gray-700); font-size:13px;">
                        <div class="stars" style="gap:1px;">
                            <?php for ( $s = 1; $s <= 5; $s++ ) : ?>
                                <span class="star <?php echo $s <= $i ? 'filled' : ''; ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <span>&amp; up</span>
                    </a>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Sale Filter -->
    <div class="sidebar-widget">
        <h3 class="widget-title"><?php esc_html_e( 'Deals', 'temushop' ); ?></h3>
        <ul class="widget-list">
            <li class="widget-list-item">
                <input type="checkbox" id="filterOnSale" value="1">
                <label for="filterOnSale"><?php esc_html_e( 'On Sale', 'temushop' ); ?></label>
            </li>
            <li class="widget-list-item">
                <input type="checkbox" id="filterFreeShipping" value="1">
                <label for="filterFreeShipping"><?php esc_html_e( 'Free Shipping', 'temushop' ); ?></label>
            </li>
            <li class="widget-list-item">
                <input type="checkbox" id="filterNewArrivals" value="1">
                <label for="filterNewArrivals"><?php esc_html_e( 'New Arrivals', 'temushop' ); ?></label>
            </li>
        </ul>
    </div>

    <!-- Registered Sidebar Widgets -->
    <?php if ( is_active_sidebar( 'shop-sidebar' ) ) :
        dynamic_sidebar( 'shop-sidebar' );
    endif; ?>

    <!-- Clear Filters -->
    <?php if ( is_filtered() || isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) ) : ?>
        <div class="sidebar-widget" style="text-align:center;">
            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"
               style="display:inline-flex; align-items:center; gap:6px; color:var(--gray-600); font-size:13px; text-decoration:none;">
                ✕ <?php esc_html_e( 'Clear All Filters', 'temushop' ); ?>
            </a>
        </div>
    <?php endif; ?>

</aside>
