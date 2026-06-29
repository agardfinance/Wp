<?php
/**
 * 404 Error Page
 *
 * @package TemuShop
 */

get_header();
?>

<div class="container">
    <section class="error-404-section">
        <div class="error-404-content">

            <div class="error-404-num">404</div>

            <h1 class="error-404-title">
                <?php esc_html_e( 'Oops! Page Not Found', 'temushop' ); ?>
            </h1>

            <p class="error-404-desc">
                <?php esc_html_e( 'The page you\'re looking for doesn\'t exist or has been moved. Try searching for something else, or browse our products.', 'temushop' ); ?>
            </p>

            <!-- Search Form -->
            <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="error-search-form">
                <input
                    type="search"
                    name="s"
                    class="error-search-input"
                    placeholder="<?php esc_attr_e( 'Search products...', 'temushop' ); ?>"
                    value="<?php echo get_search_query(); ?>"
                >
                <input type="hidden" name="post_type" value="product">
                <button type="submit" class="error-search-btn">
                    🔍 <?php esc_html_e( 'Search', 'temushop' ); ?>
                </button>
            </form>

            <!-- Quick Links -->
            <div class="error-links">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
                    🏠 <?php esc_html_e( 'Go Home', 'temushop' ); ?>
                </a>
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn btn-outline">
                        🛍️ <?php esc_html_e( 'Browse Shop', 'temushop' ); ?>
                    </a>
                <?php endif; ?>
                <a href="#" onclick="window.history.back(); return false;" class="btn btn-outline">
                    ← <?php esc_html_e( 'Go Back', 'temushop' ); ?>
                </a>
            </div>

            <!-- Popular Categories -->
            <?php if ( class_exists( 'WooCommerce' ) ) :
                $categories = get_terms( array(
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => true,
                    'number'     => 6,
                ) );
                if ( $categories && ! is_wp_error( $categories ) ) : ?>
                    <div style="margin-top: 40px;">
                        <h3 style="font-size:16px; font-weight:700; color:var(--dark); margin-bottom:16px;">
                            <?php esc_html_e( 'Popular Categories', 'temushop' ); ?>
                        </h3>
                        <div style="display:flex; flex-wrap:wrap; gap:10px; justify-content:center;">
                            <?php foreach ( $categories as $cat ) : ?>
                                <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"
                                   style="padding:8px 16px; background:var(--gray-100); border-radius:20px; font-size:13px; font-weight:500; color:var(--dark); text-decoration:none; transition:all 0.2s;">
                                    <?php echo esc_html( $cat->name ); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif;
            endif; ?>

        </div>
    </section>
</div>

<?php get_footer(); ?>
