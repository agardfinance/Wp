<?php
/**
 * TemuShop Theme Setup Wizard
 *
 * @package TemuShop
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class TemuShop_Setup_Wizard {

    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_page' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
        add_action( 'after_switch_theme', array( $this, 'redirect_to_wizard' ) );
        add_action( 'wp_ajax_temushop_import_demo', array( $this, 'ajax_import_demo' ) );
        add_action( 'wp_ajax_temushop_install_plugins', array( $this, 'ajax_install_plugins' ) );
        add_action( 'wp_ajax_temushop_setup_pages', array( $this, 'ajax_setup_pages' ) );
        add_action( 'wp_ajax_temushop_setup_menus', array( $this, 'ajax_setup_menus' ) );
        add_action( 'wp_ajax_temushop_setup_widgets', array( $this, 'ajax_setup_widgets' ) );
    }

    public function redirect_to_wizard() {
        if ( ! is_child_theme() ) {
            set_transient( 'temushop_activation_redirect', true, 30 );
        }
        add_action( 'admin_init', array( $this, 'do_redirect' ) );
    }

    public function do_redirect() {
        if ( get_transient( 'temushop_activation_redirect' ) ) {
            delete_transient( 'temushop_activation_redirect' );
            wp_safe_redirect( admin_url( 'themes.php?page=temushop-setup' ) );
            exit;
        }
    }

    public function add_admin_page() {
        add_theme_page(
            __( 'TemuShop Setup', 'temushop' ),
            __( 'TemuShop Setup', 'temushop' ),
            'manage_options',
            'temushop-setup',
            array( $this, 'render_page' )
        );
    }

    public function enqueue_scripts( $hook ) {
        if ( 'appearance_page_temushop-setup' !== $hook ) return;

        wp_enqueue_style(
            'temushop-wizard',
            get_template_directory_uri() . '/assets/css/wizard.css',
            array(),
            '1.0.0'
        );
        wp_enqueue_script(
            'temushop-wizard',
            get_template_directory_uri() . '/assets/js/wizard.js',
            array( 'jquery' ),
            '1.0.0',
            true
        );
        wp_localize_script( 'temushop-wizard', 'temuWizard', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'temushop_wizard' ),
            'strings'  => array(
                'importing'  => __( 'Importing demo content...', 'temushop' ),
                'success'    => __( 'Done!', 'temushop' ),
                'error'      => __( 'Error occurred. Please try again.', 'temushop' ),
            ),
        ) );
    }

    public function render_page() {
        $steps = array(
            'welcome'  => __( 'Welcome', 'temushop' ),
            'plugins'  => __( 'Plugins', 'temushop' ),
            'demo'     => __( 'Demo Content', 'temushop' ),
            'finish'   => __( 'Finish', 'temushop' ),
        );

        $current_step = isset( $_GET['step'] ) ? sanitize_key( $_GET['step'] ) : 'welcome';
        if ( ! array_key_exists( $current_step, $steps ) ) $current_step = 'welcome';
        ?>
        <div class="temushop-wizard-wrap">
            <div class="ts-wizard-header">
                <div class="ts-wizard-logo">
                    <span class="ts-logo-icon">🛍</span>
                    <span class="ts-logo-text">TemuShop</span>
                </div>
                <p class="ts-wizard-tagline"><?php esc_html_e( 'Your marketplace theme setup', 'temushop' ); ?></p>
            </div>

            <div class="ts-wizard-steps">
                <?php $i = 1; foreach ( $steps as $key => $label ) : ?>
                <div class="ts-step <?php echo $key === $current_step ? 'active' : ( array_search( $key, array_keys( $steps ) ) < array_search( $current_step, array_keys( $steps ) ) ? 'done' : '' ); ?>">
                    <div class="ts-step-num"><?php echo $i; ?></div>
                    <div class="ts-step-label"><?php echo esc_html( $label ); ?></div>
                </div>
                <?php $i++; endforeach; ?>
            </div>

            <div class="ts-wizard-body">
                <?php $this->render_step( $current_step ); ?>
            </div>
        </div>
        <?php
    }

    private function render_step( $step ) {
        switch ( $step ) {
            case 'welcome':
                $this->step_welcome();
                break;
            case 'plugins':
                $this->step_plugins();
                break;
            case 'demo':
                $this->step_demo();
                break;
            case 'finish':
                $this->step_finish();
                break;
        }
    }

    private function step_welcome() {
        ?>
        <div class="ts-step-content ts-step-welcome">
            <div class="ts-welcome-icon">🎉</div>
            <h2><?php esc_html_e( 'Welcome to TemuShop!', 'temushop' ); ?></h2>
            <p><?php esc_html_e( 'Thank you for installing TemuShop — a high-converting WooCommerce marketplace theme. This wizard will help you set everything up in just a few steps.', 'temushop' ); ?></p>

            <div class="ts-features-grid">
                <div class="ts-feature">
                    <span class="ts-feat-icon">⚡</span>
                    <h3><?php esc_html_e( 'Flash Sales', 'temushop' ); ?></h3>
                    <p><?php esc_html_e( 'Countdown timers to drive urgency', 'temushop' ); ?></p>
                </div>
                <div class="ts-feature">
                    <span class="ts-feat-icon">📦</span>
                    <h3><?php esc_html_e( 'Product Grid', 'temushop' ); ?></h3>
                    <p><?php esc_html_e( 'Dense marketplace-style layouts', 'temushop' ); ?></p>
                </div>
                <div class="ts-feature">
                    <span class="ts-feat-icon">📱</span>
                    <h3><?php esc_html_e( 'Mobile First', 'temushop' ); ?></h3>
                    <p><?php esc_html_e( 'Optimized for mobile shoppers', 'temushop' ); ?></p>
                </div>
                <div class="ts-feature">
                    <span class="ts-feat-icon">🎨</span>
                    <h3><?php esc_html_e( 'Customizable', 'temushop' ); ?></h3>
                    <p><?php esc_html_e( 'Colors, fonts, layout options', 'temushop' ); ?></p>
                </div>
            </div>

            <div class="ts-step-actions">
                <a href="<?php echo esc_url( admin_url( 'themes.php?page=temushop-setup&step=plugins' ) ); ?>" class="ts-btn ts-btn-primary">
                    <?php esc_html_e( 'Get Started →', 'temushop' ); ?>
                </a>
                <a href="<?php echo esc_url( admin_url() ); ?>" class="ts-btn ts-btn-secondary">
                    <?php esc_html_e( 'Skip Setup', 'temushop' ); ?>
                </a>
            </div>
        </div>
        <?php
    }

    private function step_plugins() {
        $required_plugins = array(
            array(
                'name'   => 'WooCommerce',
                'slug'   => 'woocommerce',
                'file'   => 'woocommerce/woocommerce.php',
                'desc'   => __( 'The core eCommerce plugin powering your store.', 'temushop' ),
                'req'    => true,
            ),
        );

        $recommended_plugins = array(
            array(
                'name'   => 'YITH WooCommerce Wishlist',
                'slug'   => 'yith-woocommerce-wishlist',
                'file'   => 'yith-woocommerce-wishlist/init.php',
                'desc'   => __( 'Lets customers save products to a wishlist.', 'temushop' ),
                'req'    => false,
            ),
            array(
                'name'   => 'WooCommerce Product Slider',
                'slug'   => 'woo-product-slider',
                'file'   => 'woo-product-slider/woo-product-slider.php',
                'desc'   => __( 'Beautiful product carousels for your homepage.', 'temushop' ),
                'req'    => false,
            ),
            array(
                'name'   => 'Smush – Image Optimization',
                'slug'   => 'wp-smushit',
                'file'   => 'wp-smushit/wp-smush.php',
                'desc'   => __( 'Compress and optimize product images.', 'temushop' ),
                'req'    => false,
            ),
        );
        ?>
        <div class="ts-step-content">
            <h2><?php esc_html_e( 'Required & Recommended Plugins', 'temushop' ); ?></h2>
            <p><?php esc_html_e( 'These plugins are needed for full theme functionality.', 'temushop' ); ?></p>

            <h3 class="ts-plugin-group-title"><?php esc_html_e( 'Required', 'temushop' ); ?></h3>
            <div class="ts-plugins-list">
                <?php foreach ( $required_plugins as $plugin ) : ?>
                    <?php $active = is_plugin_active( $plugin['file'] ); ?>
                    <div class="ts-plugin-item <?php echo $active ? 'is-active' : ''; ?>">
                        <div class="ts-plugin-info">
                            <span class="ts-plugin-name"><?php echo esc_html( $plugin['name'] ); ?></span>
                            <span class="ts-plugin-badge ts-badge-required"><?php esc_html_e( 'Required', 'temushop' ); ?></span>
                            <p class="ts-plugin-desc"><?php echo esc_html( $plugin['desc'] ); ?></p>
                        </div>
                        <div class="ts-plugin-status">
                            <?php if ( $active ) : ?>
                                <span class="ts-status ts-status-active">✓ <?php esc_html_e( 'Active', 'temushop' ); ?></span>
                            <?php else : ?>
                                <button class="ts-btn ts-btn-install ts-btn-sm" data-slug="<?php echo esc_attr( $plugin['slug'] ); ?>">
                                    <?php esc_html_e( 'Install & Activate', 'temushop' ); ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <h3 class="ts-plugin-group-title"><?php esc_html_e( 'Recommended', 'temushop' ); ?></h3>
            <div class="ts-plugins-list">
                <?php foreach ( $recommended_plugins as $plugin ) : ?>
                    <?php $active = is_plugin_active( $plugin['file'] ); ?>
                    <div class="ts-plugin-item <?php echo $active ? 'is-active' : ''; ?>">
                        <div class="ts-plugin-info">
                            <span class="ts-plugin-name"><?php echo esc_html( $plugin['name'] ); ?></span>
                            <span class="ts-plugin-badge ts-badge-recommended"><?php esc_html_e( 'Recommended', 'temushop' ); ?></span>
                            <p class="ts-plugin-desc"><?php echo esc_html( $plugin['desc'] ); ?></p>
                        </div>
                        <div class="ts-plugin-status">
                            <?php if ( $active ) : ?>
                                <span class="ts-status ts-status-active">✓ <?php esc_html_e( 'Active', 'temushop' ); ?></span>
                            <?php else : ?>
                                <button class="ts-btn ts-btn-install ts-btn-sm ts-btn-outline" data-slug="<?php echo esc_attr( $plugin['slug'] ); ?>">
                                    <?php esc_html_e( 'Install', 'temushop' ); ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="ts-step-actions">
                <a href="<?php echo esc_url( admin_url( 'themes.php?page=temushop-setup&step=demo' ) ); ?>" class="ts-btn ts-btn-primary">
                    <?php esc_html_e( 'Continue →', 'temushop' ); ?>
                </a>
                <a href="<?php echo esc_url( admin_url( 'themes.php?page=temushop-setup&step=welcome' ) ); ?>" class="ts-btn ts-btn-secondary">
                    <?php esc_html_e( '← Back', 'temushop' ); ?>
                </a>
            </div>
        </div>
        <?php
    }

    private function step_demo() {
        ?>
        <div class="ts-step-content">
            <h2><?php esc_html_e( 'Install Demo Content', 'temushop' ); ?></h2>
            <p><?php esc_html_e( 'Import sample products, categories, pages, and menus to get started quickly. You can replace the demo content with your own at any time.', 'temushop' ); ?></p>

            <div class="ts-demo-preview">
                <div class="ts-demo-preview-items">
                    <div class="ts-demo-stat">
                        <span class="ts-demo-num">50+</span>
                        <span class="ts-demo-label"><?php esc_html_e( 'Sample Products', 'temushop' ); ?></span>
                    </div>
                    <div class="ts-demo-stat">
                        <span class="ts-demo-num">8</span>
                        <span class="ts-demo-label"><?php esc_html_e( 'Categories', 'temushop' ); ?></span>
                    </div>
                    <div class="ts-demo-stat">
                        <span class="ts-demo-num">5</span>
                        <span class="ts-demo-label"><?php esc_html_e( 'WP Pages', 'temushop' ); ?></span>
                    </div>
                    <div class="ts-demo-stat">
                        <span class="ts-demo-num">2</span>
                        <span class="ts-demo-label"><?php esc_html_e( 'Menus', 'temushop' ); ?></span>
                    </div>
                </div>
            </div>

            <div class="ts-import-warning">
                <strong>⚠ <?php esc_html_e( 'Note:', 'temushop' ); ?></strong>
                <?php esc_html_e( 'Importing demo content will add sample data to your site. This will NOT delete existing content.', 'temushop' ); ?>
            </div>

            <div id="ts-import-progress" style="display:none;">
                <div class="ts-progress-bar-wrap">
                    <div class="ts-progress-bar" style="width:0%"></div>
                </div>
                <div class="ts-progress-status"><?php esc_html_e( 'Preparing...', 'temushop' ); ?></div>
                <ul class="ts-progress-steps">
                    <li id="ts-ps-pages"><?php esc_html_e( 'Creating pages', 'temushop' ); ?></li>
                    <li id="ts-ps-cats"><?php esc_html_e( 'Creating categories', 'temushop' ); ?></li>
                    <li id="ts-ps-products"><?php esc_html_e( 'Importing products', 'temushop' ); ?></li>
                    <li id="ts-ps-menus"><?php esc_html_e( 'Setting up menus', 'temushop' ); ?></li>
                    <li id="ts-ps-settings"><?php esc_html_e( 'Configuring settings', 'temushop' ); ?></li>
                </ul>
            </div>

            <div id="ts-import-success" style="display:none;">
                <div class="ts-success-icon">✅</div>
                <h3><?php esc_html_e( 'Demo content imported successfully!', 'temushop' ); ?></h3>
            </div>

            <div class="ts-step-actions">
                <button id="ts-btn-import-demo" class="ts-btn ts-btn-primary ts-btn-large">
                    <?php esc_html_e( '⚡ Install Demo Content', 'temushop' ); ?>
                </button>
                <a href="<?php echo esc_url( admin_url( 'themes.php?page=temushop-setup&step=finish' ) ); ?>" class="ts-btn ts-btn-secondary" id="ts-btn-skip-demo">
                    <?php esc_html_e( 'Skip →', 'temushop' ); ?>
                </a>
                <a href="<?php echo esc_url( admin_url( 'themes.php?page=temushop-setup&step=plugins' ) ); ?>" class="ts-btn ts-btn-ghost">
                    <?php esc_html_e( '← Back', 'temushop' ); ?>
                </a>
            </div>

            <div id="ts-import-done-actions" style="display:none;">
                <a href="<?php echo esc_url( admin_url( 'themes.php?page=temushop-setup&step=finish' ) ); ?>" class="ts-btn ts-btn-primary">
                    <?php esc_html_e( 'Continue →', 'temushop' ); ?>
                </a>
            </div>
        </div>
        <?php
    }

    private function step_finish() {
        ?>
        <div class="ts-step-content ts-step-finish">
            <div class="ts-finish-icon">🚀</div>
            <h2><?php esc_html_e( 'You\'re All Set!', 'temushop' ); ?></h2>
            <p><?php esc_html_e( 'TemuShop is configured and ready to use. Start customizing your store!', 'temushop' ); ?></p>

            <div class="ts-finish-links">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="ts-finish-card">
                    <span class="ts-fc-icon">👁</span>
                    <span class="ts-fc-title"><?php esc_html_e( 'View Site', 'temushop' ); ?></span>
                    <span class="ts-fc-desc"><?php esc_html_e( 'See your store live', 'temushop' ); ?></span>
                </a>
                <a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="ts-finish-card">
                    <span class="ts-fc-icon">🎨</span>
                    <span class="ts-fc-title"><?php esc_html_e( 'Customizer', 'temushop' ); ?></span>
                    <span class="ts-fc-desc"><?php esc_html_e( 'Colors, fonts, layout', 'temushop' ); ?></span>
                </a>
                <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>" class="ts-finish-card">
                    <span class="ts-fc-icon">📦</span>
                    <span class="ts-fc-title"><?php esc_html_e( 'Products', 'temushop' ); ?></span>
                    <span class="ts-fc-desc"><?php esc_html_e( 'Add your products', 'temushop' ); ?></span>
                </a>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings' ) ); ?>" class="ts-finish-card">
                    <span class="ts-fc-icon">⚙️</span>
                    <span class="ts-fc-title"><?php esc_html_e( 'WooCommerce', 'temushop' ); ?></span>
                    <span class="ts-fc-desc"><?php esc_html_e( 'Store settings', 'temushop' ); ?></span>
                </a>
            </div>
        </div>
        <?php
    }

    // ─── AJAX Handlers ───────────────────────────────────────────

    public function ajax_setup_pages() {
        check_ajax_referer( 'temushop_wizard', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        $pages = array(
            array( 'title' => 'Home',        'slug' => 'home',        'template' => 'page-templates/home.php' ),
            array( 'title' => 'Shop',        'slug' => 'shop',        'template' => '' ),
            array( 'title' => 'Cart',        'slug' => 'cart',        'template' => '' ),
            array( 'title' => 'Checkout',    'slug' => 'checkout',    'template' => '' ),
            array( 'title' => 'My Account',  'slug' => 'my-account',  'template' => '' ),
        );

        $created = array();
        foreach ( $pages as $page ) {
            $existing = get_page_by_path( $page['slug'] );
            if ( ! $existing ) {
                $args = array(
                    'post_title'  => $page['title'],
                    'post_name'   => $page['slug'],
                    'post_status' => 'publish',
                    'post_type'   => 'page',
                );
                if ( $page['template'] ) {
                    $args['page_template'] = $page['template'];
                }
                $id = wp_insert_post( $args );
                $created[] = $id;
            } else {
                $created[] = $existing->ID;
            }
        }

        // Set front page
        $home = get_page_by_path( 'home' );
        if ( $home ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $home->ID );
        }

        // Set WooCommerce pages
        $wc_pages = array(
            'woocommerce_shop_page_id'       => 'shop',
            'woocommerce_cart_page_id'       => 'cart',
            'woocommerce_checkout_page_id'   => 'checkout',
            'woocommerce_myaccount_page_id'  => 'my-account',
        );
        foreach ( $wc_pages as $option => $slug ) {
            $page = get_page_by_path( $slug );
            if ( $page ) update_option( $option, $page->ID );
        }

        wp_send_json_success( array( 'created' => count( $created ), 'ids' => $created ) );
    }

    public function ajax_setup_menus() {
        check_ajax_referer( 'temushop_wizard', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        // Primary menu
        $primary_id = wp_create_nav_menu( 'Primary Menu' );
        if ( ! is_wp_error( $primary_id ) ) {
            $menu_items = array( 'Home' => 'home', 'Shop' => 'shop', 'Flash Sale' => 'shop' );
            foreach ( $menu_items as $label => $slug ) {
                $page = get_page_by_path( $slug );
                if ( $page ) {
                    wp_update_nav_menu_item( $primary_id, 0, array(
                        'menu-item-title'     => $label,
                        'menu-item-object'    => 'page',
                        'menu-item-object-id' => $page->ID,
                        'menu-item-type'      => 'post_type',
                        'menu-item-status'    => 'publish',
                    ) );
                }
            }
        }

        // Footer menu
        $footer_id = wp_create_nav_menu( 'Footer Menu' );
        if ( ! is_wp_error( $footer_id ) ) {
            $footer_items = array( 'About Us' => 'home', 'Shop' => 'shop', 'My Account' => 'my-account' );
            foreach ( $footer_items as $label => $slug ) {
                $page = get_page_by_path( $slug );
                if ( $page ) {
                    wp_update_nav_menu_item( $footer_id, 0, array(
                        'menu-item-title'     => $label,
                        'menu-item-object'    => 'page',
                        'menu-item-object-id' => $page->ID,
                        'menu-item-type'      => 'post_type',
                        'menu-item-status'    => 'publish',
                    ) );
                }
            }
        }

        // Assign menus to locations
        $locations = get_theme_mod( 'nav_menu_locations', array() );
        if ( ! is_wp_error( $primary_id ) ) $locations['primary'] = $primary_id;
        if ( ! is_wp_error( $footer_id ) )  $locations['footer']  = $footer_id;
        set_theme_mod( 'nav_menu_locations', $locations );

        wp_send_json_success();
    }

    public function ajax_import_demo() {
        check_ajax_referer( 'temushop_wizard', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        require_once get_template_directory() . '/inc/admin/class-demo-importer.php';
        $importer = new TemuShop_Demo_Importer();
        $result   = $importer->import();

        wp_send_json_success( $result );
    }

    public function ajax_setup_widgets() {
        check_ajax_referer( 'temushop_wizard', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();
        // Widgets are optional; just return success.
        wp_send_json_success();
    }

    public function ajax_install_plugins() {
        check_ajax_referer( 'temushop_wizard', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();
        wp_send_json_success( array( 'message' => 'Please install plugins manually from the Plugins screen.' ) );
    }
}

TemuShop_Setup_Wizard::get_instance();
