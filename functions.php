<?php
/**
 * TemuShop Theme Functions
 *
 * @package TemuShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ============================================================
// SETUP WIZARD & DEMO IMPORTER
// ============================================================

require_once get_template_directory() . '/inc/admin/class-setup-wizard.php';

// ============================================================
// THEME SETUP
// ============================================================

if ( ! function_exists( 'temushop_setup' ) ) :
    function temushop_setup() {

        load_theme_textdomain( 'temushop', get_template_directory() . '/languages' );

        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );

        // WooCommerce support
        add_theme_support( 'woocommerce', array(
            'thumbnail_image_width' => 450,
            'single_image_width'    => 800,
            'product_grid'          => array(
                'default_rows'    => 4,
                'min_rows'        => 1,
                'default_columns' => 5,
                'min_columns'     => 2,
                'max_columns'     => 6,
            ),
        ) );
        add_theme_support( 'wc-product-gallery-zoom' );
        add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support( 'wc-product-gallery-slider' );

        // HTML5 support
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ) );

        // Custom logo
        add_theme_support( 'custom-logo', array(
            'height'      => 60,
            'width'       => 200,
            'flex-width'  => true,
            'flex-height' => true,
        ) );

        // Selective refresh for widgets
        add_theme_support( 'customize-selective-refresh-widgets' );

        // Register nav menus
        register_nav_menus( array(
            'primary'  => esc_html__( 'Primary Navigation', 'temushop' ),
            'footer'   => esc_html__( 'Footer Navigation', 'temushop' ),
            'top-bar'  => esc_html__( 'Top Bar Navigation', 'temushop' ),
        ) );

        // Set content width
        if ( ! isset( $content_width ) ) {
            $content_width = 1200;
        }
    }
endif;
add_action( 'after_setup_theme', 'temushop_setup' );

// ============================================================
// ENQUEUE SCRIPTS & STYLES
// ============================================================

function temushop_scripts() {
    $version = wp_get_theme()->get( 'Version' );

    // Main stylesheet
    wp_enqueue_style(
        'temushop-style',
        get_stylesheet_uri(),
        array(),
        $version
    );

    // Google Fonts
    wp_enqueue_style(
        'temushop-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    // Main JS
    wp_enqueue_script(
        'temushop-theme',
        get_template_directory_uri() . '/assets/js/theme.js',
        array( 'jquery' ),
        $version,
        true
    );

    // Localize script with AJAX data
    wp_localize_script( 'temushop-theme', 'temushopData', array(
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'temushop_nonce' ),
        'cartUrl'   => wc_get_cart_url(),
        'wishlistNonce' => wp_create_nonce( 'temushop_wishlist' ),
        'currency'  => get_woocommerce_currency_symbol(),
        'i18n'      => array(
            'addedToCart'    => esc_html__( 'Added to cart!', 'temushop' ),
            'addingToCart'   => esc_html__( 'Adding...', 'temushop' ),
            'addToCart'      => esc_html__( 'Add to Cart', 'temushop' ),
            'addedToWishlist' => esc_html__( 'Added to wishlist', 'temushop' ),
            'removedWishlist' => esc_html__( 'Removed from wishlist', 'temushop' ),
            'viewCart'       => esc_html__( 'View Cart', 'temushop' ),
        ),
    ) );

    // Comment reply
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'temushop_scripts' );

// ============================================================
// WIDGET AREAS
// ============================================================

function temushop_widgets_init() {
    // Shop Sidebar
    register_sidebar( array(
        'name'          => esc_html__( 'Shop Sidebar', 'temushop' ),
        'id'            => 'shop-sidebar',
        'description'   => esc_html__( 'Widgets in the shop sidebar.', 'temushop' ),
        'before_widget' => '<div class="sidebar-widget widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    // Footer Column 1
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 1', 'temushop' ),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );

    // Footer Column 2
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 2', 'temushop' ),
        'id'            => 'footer-2',
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'temushop_widgets_init' );

// ============================================================
// WOOCOMMERCE CUSTOMIZATIONS
// ============================================================

// Remove default WooCommerce styles
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Remove default WooCommerce wrappers
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function temushop_woocommerce_wrapper_before() {
    echo '<div class="woocommerce-content-wrap">';
}
function temushop_woocommerce_wrapper_after() {
    echo '</div>';
}
add_action( 'woocommerce_before_main_content', 'temushop_woocommerce_wrapper_before', 10 );
add_action( 'woocommerce_after_main_content', 'temushop_woocommerce_wrapper_after', 10 );

// Remove default breadcrumb
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

// Remove sidebar from WooCommerce pages (we use custom layout)
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

// Set default columns for product loop
add_filter( 'loop_shop_columns', function() {
    return 5;
} );

// Set number of products per page
add_filter( 'loop_shop_per_page', function() {
    return 20;
}, 20 );

// ============================================================
// CUSTOM PRODUCT BADGE
// ============================================================

function temushop_get_sale_percentage( $product ) {
    if ( ! $product->is_on_sale() ) {
        return 0;
    }
    $regular = floatval( $product->get_regular_price() );
    $sale    = floatval( $product->get_sale_price() );
    if ( $regular <= 0 ) {
        return 0;
    }
    return round( ( ( $regular - $sale ) / $regular ) * 100 );
}

// ============================================================
// WISHLIST FUNCTIONALITY (Session-based)
// ============================================================

function temushop_get_wishlist() {
    if ( ! WC()->session ) {
        return array();
    }
    return WC()->session->get( 'temushop_wishlist', array() );
}

function temushop_toggle_wishlist() {
    check_ajax_referer( 'temushop_wishlist', 'nonce' );
    $product_id = intval( $_POST['product_id'] );
    $wishlist   = temushop_get_wishlist();

    if ( in_array( $product_id, $wishlist ) ) {
        $wishlist = array_diff( $wishlist, array( $product_id ) );
        $added    = false;
    } else {
        $wishlist[] = $product_id;
        $added      = true;
    }

    WC()->session->set( 'temushop_wishlist', array_values( $wishlist ) );

    wp_send_json_success( array(
        'added'    => $added,
        'count'    => count( $wishlist ),
        'wishlist' => $wishlist,
    ) );
}
add_action( 'wp_ajax_temushop_toggle_wishlist', 'temushop_toggle_wishlist' );
add_action( 'wp_ajax_nopriv_temushop_toggle_wishlist', 'temushop_toggle_wishlist' );

// ============================================================
// AJAX ADD TO CART (already built into WC but ensure setup)
// ============================================================

function temushop_add_to_cart_fragment( $fragments ) {
    ob_start();
    ?>
    <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
    <?php
    $fragments['.cart-count'] = ob_get_clean();
    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'temushop_add_to_cart_fragment' );

// ============================================================
// CUSTOM BODY CLASSES
// ============================================================

function temushop_body_classes( $classes ) {
    if ( is_shop() || is_product_category() || is_product_tag() ) {
        $classes[] = 'temushop-shop';
    }
    if ( is_product() ) {
        $classes[] = 'temushop-single-product';
    }
    if ( is_cart() ) {
        $classes[] = 'temushop-cart';
    }
    if ( is_checkout() ) {
        $classes[] = 'temushop-checkout';
    }
    return $classes;
}
add_filter( 'body_class', 'temushop_body_classes' );

// ============================================================
// CUSTOM EXCERPT LENGTH
// ============================================================

add_filter( 'excerpt_length', function() {
    return 20;
} );

// ============================================================
// HELPER: RENDER STARS
// ============================================================

function temushop_render_stars( $rating = 0, $count = 0 ) {
    $output = '<div class="product-rating">';
    $output .= '<div class="stars">';
    for ( $i = 1; $i <= 5; $i++ ) {
        if ( $i <= floor( $rating ) ) {
            $output .= '<span class="star filled">★</span>';
        } elseif ( $i - 0.5 <= $rating ) {
            $output .= '<span class="star half">★</span>';
        } else {
            $output .= '<span class="star">★</span>';
        }
    }
    $output .= '</div>';
    if ( $count > 0 ) {
        $output .= '<span class="rating-count">(' . esc_html( $count ) . ')</span>';
    }
    $output .= '</div>';
    return $output;
}

// ============================================================
// HELPER: FORMAT PRICE WITH ORIGINAL
// ============================================================

function temushop_format_price( $product ) {
    $output = '<div class="product-pricing">';
    $output .= '<div class="product-price-wrapper">';
    $output .= '<span class="product-price-current">' . wc_price( $product->get_price() ) . '</span>';
    if ( $product->is_on_sale() && $product->get_regular_price() ) {
        $output .= '<span class="product-price-original">' . wc_price( $product->get_regular_price() ) . '</span>';
    }
    $output .= '</div>';
    $output .= '</div>';
    return $output;
}

// ============================================================
// CUSTOM PAGE TEMPLATE SUPPORT
// ============================================================

function temushop_page_templates( $templates ) {
    $templates['page-templates/home.php'] = esc_html__( 'TemuShop Homepage', 'temushop' );
    return $templates;
}
add_filter( 'theme_page_templates', 'temushop_page_templates' );

// ============================================================
// FLASH SALE COUNTDOWN - Get end time from option
// ============================================================

function temushop_get_flash_sale_end() {
    $end = get_option( 'temushop_flash_sale_end' );
    if ( ! $end ) {
        // Default: 24 hours from now, stored
        $end = time() + ( 24 * 60 * 60 );
        update_option( 'temushop_flash_sale_end', $end );
    }
    // Reset if expired
    if ( $end < time() ) {
        $end = time() + ( 24 * 60 * 60 );
        update_option( 'temushop_flash_sale_end', $end );
    }
    return $end;
}

// ============================================================
// CUSTOMIZER SETTINGS
// ============================================================

function temushop_customize_register( $wp_customize ) {
    // Flash Sale Section
    $wp_customize->add_section( 'temushop_flash_sale', array(
        'title'    => esc_html__( 'Flash Sale', 'temushop' ),
        'priority' => 130,
    ) );

    $wp_customize->add_setting( 'flash_sale_text', array(
        'default'           => esc_html__( 'Flash Sale', 'temushop' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'flash_sale_text', array(
        'label'   => esc_html__( 'Flash Sale Text', 'temushop' ),
        'section' => 'temushop_flash_sale',
        'type'    => 'text',
    ) );

    // Hero Section
    $wp_customize->add_section( 'temushop_hero', array(
        'title'    => esc_html__( 'Hero Banner', 'temushop' ),
        'priority' => 131,
    ) );

    $wp_customize->add_setting( 'hero_title', array(
        'default'           => esc_html__( 'Millions of Items, Incredible Prices', 'temushop' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'hero_title', array(
        'label'   => esc_html__( 'Hero Title', 'temushop' ),
        'section' => 'temushop_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'hero_subtitle', array(
        'default'           => esc_html__( 'Shop direct from manufacturers. Save up to 90% every day.', 'temushop' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'hero_subtitle', array(
        'label'   => esc_html__( 'Hero Subtitle', 'temushop' ),
        'section' => 'temushop_hero',
        'type'    => 'text',
    ) );
}
add_action( 'customize_register', 'temushop_customize_register' );

// ============================================================
// NEWSLETTER AJAX HANDLER
// ============================================================

function temushop_newsletter_signup() {
    check_ajax_referer( 'temushop_nonce', 'nonce' );

    $email = sanitize_email( $_POST['email'] ?? '' );

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => esc_html__( 'Please enter a valid email address.', 'temushop' ) ) );
    }

    // Store in options for demo (in production, integrate with email service)
    $subscribers = get_option( 'temushop_newsletter_subscribers', array() );
    if ( ! in_array( $email, $subscribers ) ) {
        $subscribers[] = $email;
        update_option( 'temushop_newsletter_subscribers', $subscribers );
    }

    wp_send_json_success( array( 'message' => esc_html__( 'Thank you for subscribing!', 'temushop' ) ) );
}
add_action( 'wp_ajax_temushop_newsletter', 'temushop_newsletter_signup' );
add_action( 'wp_ajax_nopriv_temushop_newsletter', 'temushop_newsletter_signup' );

// ============================================================
// CUSTOM IMAGE SIZES
// ============================================================

add_action( 'after_setup_theme', function() {
    add_image_size( 'temushop-product-thumb', 450, 450, true );
    add_image_size( 'temushop-product-large', 800, 800, false );
    add_image_size( 'temushop-hero', 1280, 600, true );
    add_image_size( 'temushop-category', 200, 200, true );
} );

// ============================================================
// WooCommerce: Remove unnecessary elements
// ============================================================

// Remove the "result count" default display (we add it ourselves in toolbar)
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

// ============================================================
// SECURITY: Remove WordPress version from head
// ============================================================

remove_action( 'wp_head', 'wp_generator' );

// ============================================================
// PERFORMANCE: Defer non-critical JS
// ============================================================

function temushop_defer_scripts( $tag, $handle ) {
    $defer_handles = array( 'temushop-theme' );
    if ( in_array( $handle, $defer_handles ) ) {
        return str_replace( ' src', ' defer src', $tag );
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'temushop_defer_scripts', 10, 2 );
