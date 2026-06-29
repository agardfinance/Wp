<?php
/**
 * WooCommerce Archive Product Template
 * Shop page with filter sidebar, product grid, sorting
 *
 * @package TemuShop
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="container">

    <!-- Breadcrumb -->
    <div class="breadcrumb-wrap">
        <nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'temushop' ); ?>">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'temushop' ); ?></a>
            <span class="separator">›</span>
            <?php if ( is_product_category() ) : ?>
                <?php $current_cat = get_queried_object(); ?>
                <?php if ( $current_cat->parent ) : ?>
                    <?php $parent = get_term( $current_cat->parent, 'product_cat' ); ?>
                    <a href="<?php echo esc_url( get_term_link( $parent ) ); ?>"><?php echo esc_html( $parent->name ); ?></a>
                    <span class="separator">›</span>
                <?php endif; ?>
                <span class="current"><?php echo esc_html( $current_cat->name ); ?></span>
            <?php elseif ( is_search() ) : ?>
                <span class="current">
                    <?php printf( esc_html__( 'Search: "%s"', 'temushop' ), esc_html( get_search_query() ) ); ?>
                </span>
            <?php else : ?>
                <span class="current"><?php esc_html_e( 'Shop', 'temushop' ); ?></span>
            <?php endif; ?>
        </nav>
    </div>

    <!-- Page Title for categories -->
    <?php if ( is_product_category() ) : ?>
        <?php $current_cat = get_queried_object(); ?>
        <div style="margin-bottom: 16px;">
            <h1 style="font-size: 24px; font-weight: 800; color: var(--dark);">
                <?php echo esc_html( $current_cat->name ); ?>
            </h1>
            <?php if ( $current_cat->description ) : ?>
                <p style="color: var(--gray-600); font-size: 14px; margin-top: 6px;">
                    <?php echo wp_kses_post( $current_cat->description ); ?>
                </p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Mobile Filter Toggle Button -->
    <div style="display:none;" class="mobile-filter-bar" id="mobileFilterBar">
        <button id="openSidebarBtn"
                style="display:flex; align-items:center; gap:8px; padding:10px 16px; background:var(--white); border:1px solid var(--gray-300); border-radius:8px; font-weight:600; cursor:pointer; font-size:13px; width:100%; margin-bottom:12px;">
            🔧 <?php esc_html_e( 'Filter & Sort', 'temushop' ); ?>
        </button>
    </div>

    <div class="shop-layout">

        <!-- Sidebar with Filters -->
        <?php get_sidebar(); ?>

        <!-- Main Shop Content -->
        <main class="shop-main">

            <?php if ( woocommerce_product_loop() ) : ?>

                <!-- Shop Toolbar -->
                <div class="shop-toolbar">
                    <div class="shop-toolbar-left">
                        <!-- Result Count -->
                        <span class="product-count">
                            <?php
                            global $wp_query;
                            $total = $wp_query->found_posts;
                            printf(
                                /* translators: %d: number of products */
                                esc_html( _n( '%d Product', '%d Products', $total, 'temushop' ) ),
                                esc_html( $total )
                            );
                            ?>
                        </span>

                        <!-- Active Filters Chips -->
                        <?php if ( isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) ) : ?>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <?php if ( isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) ) : ?>
                                    <span style="background: #FFF0ED; color: var(--primary); padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; display:flex; align-items:center; gap:4px;">
                                        <?php
                                        $min = isset( $_GET['min_price'] ) ? '$' . intval( $_GET['min_price'] ) : '$0';
                                        $max = isset( $_GET['max_price'] ) ? '$' . intval( $_GET['max_price'] ) : '∞';
                                        echo esc_html( $min . ' – ' . $max );
                                        ?>
                                        <a href="<?php echo esc_url( remove_query_arg( array( 'min_price', 'max_price' ) ) ); ?>"
                                           style="color:inherit; font-weight:700; text-decoration:none; margin-left:2px;">✕</a>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Sort & View -->
                    <div style="display:flex; align-items:center; gap:10px;">
                        <!-- Sort Dropdown -->
                        <form method="get">
                            <?php foreach ( $_GET as $key => $value ) :
                                if ( $key !== 'orderby' ) :
                                    echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
                                endif;
                            endforeach; ?>
                            <select name="orderby" class="sort-select" onchange="this.form.submit()">
                                <option value="menu_order" <?php selected( isset( $_GET['orderby'] ) ? $_GET['orderby'] : '', 'menu_order' ); ?>>
                                    <?php esc_html_e( 'Default Sorting', 'temushop' ); ?>
                                </option>
                                <option value="popularity" <?php selected( isset( $_GET['orderby'] ) ? $_GET['orderby'] : '', 'popularity' ); ?>>
                                    <?php esc_html_e( 'Best Selling', 'temushop' ); ?>
                                </option>
                                <option value="rating" <?php selected( isset( $_GET['orderby'] ) ? $_GET['orderby'] : '', 'rating' ); ?>>
                                    <?php esc_html_e( 'Top Rated', 'temushop' ); ?>
                                </option>
                                <option value="date" <?php selected( isset( $_GET['orderby'] ) ? $_GET['orderby'] : '', 'date' ); ?>>
                                    <?php esc_html_e( 'Newest First', 'temushop' ); ?>
                                </option>
                                <option value="price" <?php selected( isset( $_GET['orderby'] ) ? $_GET['orderby'] : '', 'price' ); ?>>
                                    <?php esc_html_e( 'Price: Low to High', 'temushop' ); ?>
                                </option>
                                <option value="price-desc" <?php selected( isset( $_GET['orderby'] ) ? $_GET['orderby'] : '', 'price-desc' ); ?>>
                                    <?php esc_html_e( 'Price: High to Low', 'temushop' ); ?>
                                </option>
                            </select>
                        </form>

                        <!-- View Toggle -->
                        <div class="view-toggle">
                            <button class="view-btn active" id="gridViewBtn" title="<?php esc_attr_e( 'Grid View', 'temushop' ); ?>">
                                ⊞
                            </button>
                            <button class="view-btn" id="listViewBtn" title="<?php esc_attr_e( 'List View', 'temushop' ); ?>">
                                ≡
                            </button>
                        </div>
                    </div>
                </div>

                <!-- WooCommerce Notices -->
                <?php do_action( 'woocommerce_before_shop_loop' ); ?>

                <!-- Product Grid -->
                <div class="product-grid" id="productsGrid">
                    <?php
                    $wishlist = function_exists( 'temushop_get_wishlist' ) ? temushop_get_wishlist() : array();

                    while ( have_posts() ) :
                        the_post();
                        global $product;
                        if ( ! $product || ! $product->is_visible() ) continue;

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
                                <?php elseif ( $product->get_date_created() && $product->get_date_created()->getTimestamp() > ( time() - 7 * 86400 ) ) : ?>
                                    <span class="product-badge badge-new">NEW</span>
                                <?php endif; ?>

                                <button class="wishlist-btn <?php echo $in_wishlist ? 'active' : ''; ?>"
                                        data-product-id="<?php echo esc_attr( $product_id ); ?>"
                                        aria-label="<?php esc_attr_e( 'Add to wishlist', 'temushop' ); ?>">
                                    <svg viewBox="0 0 24 24" fill="<?php echo $in_wishlist ? 'currentColor' : 'none'; ?>" stroke="currentColor" stroke-width="2">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="product-card-body">
                                <h2 class="product-card-title">
                                    <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"
                                       style="color: inherit; text-decoration: none;">
                                        <?php echo esc_html( $product->get_name() ); ?>
                                    </a>
                                </h2>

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
                                    <?php if ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) : ?>
                                        <button class="add-to-cart-btn js-add-to-cart"
                                                data-product-id="<?php echo esc_attr( $product_id ); ?>">
                                            🛒 <?php esc_html_e( 'Add to Cart', 'temushop' ); ?>
                                        </button>
                                    <?php else : ?>
                                        <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"
                                           class="add-to-cart-btn" style="text-align:center; text-decoration:none;">
                                            <?php esc_html_e( 'View Product', 'temushop' ); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                </div>

                <?php do_action( 'woocommerce_after_shop_loop' ); ?>

                <!-- Pagination -->
                <div class="pagination">
                    <?php
                    $paginate_links = paginate_links( array(
                        'total'     => $wp_query->max_num_pages,
                        'current'   => max( 1, get_query_var( 'paged' ) ),
                        'prev_text' => '‹',
                        'next_text' => '›',
                        'type'      => 'array',
                    ) );

                    if ( $paginate_links ) :
                        foreach ( $paginate_links as $link ) :
                            $is_current = strpos( $link, 'current' ) !== false;
                            echo '<span class="page-link ' . ( $is_current ? 'active' : '' ) . '">' . wp_kses_post( $link ) . '</span>';
                        endforeach;
                    endif;
                    ?>
                </div>

            <?php else : ?>

                <!-- No Products Found -->
                <div style="text-align: center; padding: 60px 20px; background: var(--white); border-radius: 12px;">
                    <div style="font-size: 64px; margin-bottom: 16px;">🔍</div>
                    <h2 style="font-size: 22px; font-weight: 700; color: var(--dark); margin-bottom: 8px;">
                        <?php esc_html_e( 'No Products Found', 'temushop' ); ?>
                    </h2>
                    <p style="color: var(--gray-600); margin-bottom: 24px;">
                        <?php esc_html_e( 'Try adjusting your filters or search for something else.', 'temushop' ); ?>
                    </p>
                    <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"
                       class="btn btn-primary">
                        <?php esc_html_e( 'Browse All Products', 'temushop' ); ?>
                    </a>
                </div>

                <?php do_action( 'woocommerce_no_products_found' ); ?>

            <?php endif; ?>

        </main>
    </div>
</div>

<script>
// View toggle for grid/list
document.addEventListener('DOMContentLoaded', function() {
    const gridBtn = document.getElementById('gridViewBtn');
    const listBtn = document.getElementById('listViewBtn');
    const grid    = document.getElementById('productsGrid');

    if ( gridBtn && listBtn && grid ) {
        gridBtn.addEventListener('click', function() {
            grid.style.gridTemplateColumns = '';
            gridBtn.classList.add('active');
            listBtn.classList.remove('active');
            localStorage.setItem('shopView', 'grid');
        });

        listBtn.addEventListener('click', function() {
            grid.style.gridTemplateColumns = '1fr';
            listBtn.classList.add('active');
            gridBtn.classList.remove('active');
            localStorage.setItem('shopView', 'list');
        });

        // Restore saved preference
        if ( localStorage.getItem('shopView') === 'list' ) {
            listBtn.click();
        }
    }

    // Mobile filter bar visibility
    const mobileFilterBar = document.getElementById('mobileFilterBar');
    if ( mobileFilterBar ) {
        if ( window.innerWidth <= 768 ) {
            mobileFilterBar.style.display = 'block';
        }
    }
});
</script>

<?php get_footer(); ?>
