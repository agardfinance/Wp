<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FF4800">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Toast Notification Container -->
<div class="toast-container" id="toastContainer" aria-live="polite"></div>

<!-- Back to Top Button -->
<button class="back-to-top" id="backToTop" aria-label="<?php esc_attr_e( 'Back to top', 'temushop' ); ?>">↑</button>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobileMenuOverlay">
    <div class="mobile-menu-panel">
        <div class="mobile-menu-header">
            <span class="font-bold" style="font-size:18px;">
                <?php bloginfo( 'name' ); ?>
            </span>
            <button class="close-btn" id="mobileMenuClose" aria-label="<?php esc_attr_e( 'Close menu', 'temushop' ); ?>">✕</button>
        </div>

        <!-- Mobile Search -->
        <div style="padding: 16px; border-bottom: 1px solid var(--gray-200);">
            <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"
                  style="display:flex; border: 2px solid var(--primary); border-radius: 24px; overflow: hidden;">
                <input type="search" name="s" placeholder="<?php esc_attr_e( 'Search products...', 'temushop' ); ?>"
                       value="<?php echo get_search_query(); ?>"
                       style="flex:1; padding:10px 14px; border:none; outline:none; font-size:14px;">
                <input type="hidden" name="post_type" value="product">
                <button type="submit" style="background:var(--primary); color:#fff; border:none; padding:10px 16px; cursor:pointer; font-weight:600;">
                    🔍
                </button>
            </form>
        </div>

        <!-- Mobile Navigation -->
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'menu_class'     => 'mobile-nav-list',
            'container'      => false,
            'fallback_cb'    => function() {
                echo '<ul class="mobile-nav-list">';
                echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'temushop' ) . '</a></li>';
                echo '<li><a href="' . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . '">' . esc_html__( 'Shop', 'temushop' ) . '</a></li>';
                echo '<li><a href="' . esc_url( get_permalink( wc_get_page_id( 'cart' ) ) ) . '">' . esc_html__( 'Cart', 'temushop' ) . '</a></li>';
                echo '<li><a href="' . esc_url( get_permalink( wc_get_page_id( 'myaccount' ) ) ) . '">' . esc_html__( 'My Account', 'temushop' ) . '</a></li>';
                echo '</ul>';
            },
        ) );
        ?>

        <!-- Mobile Account Links -->
        <div style="padding:16px; border-top: 1px solid var(--gray-200);">
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'myaccount' ) ) ); ?>"
                   style="display:flex; align-items:center; gap:8px; padding:10px; background:var(--gray-100); border-radius:8px; font-weight:600; color:var(--dark); text-decoration:none;">
                    👤 <?php esc_html_e( 'My Account', 'temushop' ); ?>
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'myaccount' ) ) ); ?>"
                   style="display:flex; align-items:center; justify-content:center; padding:12px; background:var(--primary); border-radius:8px; font-weight:700; color:#fff; text-decoration:none;">
                    <?php esc_html_e( 'Sign In / Register', 'temushop' ); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<header id="masthead">

    <!-- Top Promotional Bar -->
    <div class="header-top-bar">
        <div class="container">
            🚀 <?php esc_html_e( 'Free shipping on orders over $29! Use code:', 'temushop' ); ?>
            <strong>FREESHIP</strong> &nbsp;|&nbsp;
            <?php esc_html_e( 'Download our app for extra 10% off', 'temushop' ); ?>
        </div>
    </div>

    <!-- Main Header -->
    <div class="header-main">
        <div class="container">
            <div class="header-inner">

                <!-- Hamburger Menu (Mobile) -->
                <button class="hamburger-menu" id="hamburgerMenu" aria-label="<?php esc_attr_e( 'Open menu', 'temushop' ); ?>">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <!-- Logo -->
                <div class="site-logo">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                        <?php
                        if ( has_custom_logo() ) :
                            the_custom_logo();
                        else :
                            ?>
                            <span class="logo-text">
                                Temu<span>Shop</span>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Search Bar -->
                <div class="header-search">
                    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <input
                            type="search"
                            name="s"
                            placeholder="<?php esc_attr_e( 'Search for products, brands, and more...', 'temushop' ); ?>"
                            value="<?php echo get_search_query(); ?>"
                            autocomplete="off"
                            id="headerSearchInput"
                        >
                        <input type="hidden" name="post_type" value="product">
                        <button type="submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="m21 21-4.35-4.35"/>
                            </svg>
                            <?php esc_html_e( 'Search', 'temushop' ); ?>
                        </button>
                    </form>
                </div>

                <!-- Header Actions -->
                <div class="header-actions">

                    <?php if ( class_exists( 'WooCommerce' ) ) : ?>

                        <!-- My Account -->
                        <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'myaccount' ) ) ); ?>"
                           class="header-action-btn" aria-label="<?php esc_attr_e( 'My Account', 'temushop' ); ?>">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span><?php is_user_logged_in() ? esc_html_e( 'Account', 'temushop' ) : esc_html_e( 'Sign In', 'temushop' ); ?></span>
                        </a>

                        <!-- Orders -->
                        <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"
                           class="header-action-btn" aria-label="<?php esc_attr_e( 'Orders', 'temushop' ); ?>">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                                <rect x="9" y="3" width="6" height="4" rx="1"/>
                                <path d="M9 12h6M9 16h4"/>
                            </svg>
                            <span><?php esc_html_e( 'Orders', 'temushop' ); ?></span>
                        </a>

                        <!-- Wishlist -->
                        <a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>"
                           class="header-action-btn" aria-label="<?php esc_attr_e( 'Wishlist', 'temushop' ); ?>">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                            <span><?php esc_html_e( 'Wishlist', 'temushop' ); ?></span>
                        </a>

                        <!-- Cart -->
                        <div class="header-action-btn cart-wrapper">
                            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>"
                               class="header-action-btn" style="padding:0; background:none; box-shadow:none;"
                               aria-label="<?php esc_attr_e( 'Shopping Cart', 'temushop' ); ?>">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="9" cy="21" r="1"/>
                                    <circle cx="20" cy="21" r="1"/>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                </svg>
                                <span class="cart-count">
                                    <?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?>
                                </span>
                                <span><?php esc_html_e( 'Cart', 'temushop' ); ?></span>
                            </a>

                            <!-- Mini Cart Dropdown -->
                            <div class="mini-cart-dropdown">
                                <div class="mini-cart-header">
                                    🛒 <?php esc_html_e( 'Your Cart', 'temushop' ); ?>
                                    (<?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?>)
                                </div>
                                <div class="mini-cart-items">
                                    <?php if ( WC()->cart && ! WC()->cart->is_empty() ) :
                                        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                                            $product = $cart_item['data'];
                                            if ( ! $product ) continue;
                                            $thumbnail = $product->get_image( 'thumbnail' );
                                            ?>
                                            <div class="mini-cart-item">
                                                <div class="mini-cart-img"><?php echo wp_kses_post( $thumbnail ); ?></div>
                                                <div class="mini-cart-details">
                                                    <div class="mini-cart-name"><?php echo esc_html( $product->get_name() ); ?></div>
                                                    <div class="mini-cart-price">
                                                        <?php echo $cart_item['quantity'] . ' × ' . wc_price( $product->get_price() ); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach;
                                    else : ?>
                                        <div style="padding: 20px; text-align: center; color: var(--gray-500); font-size: 13px;">
                                            <?php esc_html_e( 'Your cart is empty', 'temushop' ); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mini-cart-footer">
                                    <div class="mini-cart-total">
                                        <span><?php esc_html_e( 'Total:', 'temushop' ); ?></span>
                                        <span style="color:var(--primary);">
                                            <?php echo WC()->cart ? WC()->cart->get_cart_total() : wc_price( 0 ); ?>
                                        </span>
                                    </div>
                                    <div class="mini-cart-actions">
                                        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn btn-outline btn-sm">
                                            <?php esc_html_e( 'View Cart', 'temushop' ); ?>
                                        </a>
                                        <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn-primary btn-sm">
                                            <?php esc_html_e( 'Checkout', 'temushop' ); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Primary Navigation -->
    <nav class="header-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'temushop' ); ?>">
        <div class="container">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_class'     => 'nav-menu',
                'container'      => false,
                'depth'          => 2,
                'fallback_cb'    => function() {
                    echo '<ul class="nav-menu">';
                    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'temushop' ) . '</a></li>';
                    if ( class_exists( 'WooCommerce' ) ) {
                        echo '<li><a href="' . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . '">' . esc_html__( 'All Products', 'temushop' ) . '</a></li>';
                        $categories = get_terms( array(
                            'taxonomy' => 'product_cat',
                            'hide_empty' => true,
                            'number' => 8,
                            'exclude' => array( get_option( 'default_product_cat' ) ),
                        ) );
                        if ( $categories && ! is_wp_error( $categories ) ) {
                            foreach ( $categories as $cat ) {
                                echo '<li><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
                            }
                        }
                    }
                    echo '<li><a href="' . esc_url( home_url( '/?sale=1' ) ) . '" style="color:var(--primary); font-weight:700;">' . esc_html__( '🔥 Sale', 'temushop' ) . '</a></li>';
                    echo '</ul>';
                },
            ) );
            ?>
        </div>
    </nav>
</header>

<!-- Free Shipping Banner -->
<div class="free-shipping-banner">
    🚚 <?php esc_html_e( 'FREE SHIPPING on orders over', 'temushop' ); ?>
    <strong>$29</strong> &nbsp;|&nbsp;
    <?php esc_html_e( '30-day free returns', 'temushop' ); ?> &nbsp;|&nbsp;
    <?php esc_html_e( 'Secure payments', 'temushop' ); ?>
</div>

<div id="page-wrap">
