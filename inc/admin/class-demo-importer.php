<?php
/**
 * TemuShop Demo Content Importer
 * Creates sample categories, products, and configures WooCommerce settings.
 *
 * @package TemuShop
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class TemuShop_Demo_Importer {

    private $categories = array();

    // Picsum photo IDs for placeholder product images (square-ish items)
    private $photo_seeds = array(
        'electronics' => array( 'laptop', 'phone', 'headphones', 'watch', 'tablet', 'camera' ),
        'fashion'     => array( 'shoes', 'dress', 'jacket', 'hat', 'bag', 'sunglasses' ),
        'home'        => array( 'lamp', 'chair', 'plant', 'mug', 'pillow', 'clock' ),
        'beauty'      => array( 'perfume', 'lipstick', 'cream', 'serum', 'brush', 'palette' ),
        'toys'        => array( 'lego', 'puzzle', 'doll', 'car', 'blocks', 'robot' ),
        'sports'      => array( 'shoes', 'weights', 'yoga', 'bicycle', 'ball', 'gloves' ),
        'garden'      => array( 'tools', 'seeds', 'planter', 'hose', 'shovel', 'fork' ),
        'food'        => array( 'coffee', 'tea', 'snack', 'nuts', 'chocolate', 'candy' ),
    );

    public function import() {
        $this->create_categories();
        $products = $this->create_products();
        $this->configure_woocommerce();

        return array(
            'categories' => count( $this->categories ),
            'products'   => $products,
            'status'     => 'complete',
        );
    }

    private function create_categories() {
        $cats = array(
            array( 'name' => 'Electronics',    'slug' => 'electronics',    'desc' => 'Latest gadgets and electronics at unbeatable prices.' ),
            array( 'name' => 'Fashion',         'slug' => 'fashion',         'desc' => 'Trendy clothing, shoes, and accessories.' ),
            array( 'name' => 'Home & Garden',   'slug' => 'home-garden',     'desc' => 'Everything for your home and garden.' ),
            array( 'name' => 'Beauty',          'slug' => 'beauty',          'desc' => 'Skincare, makeup, and beauty essentials.' ),
            array( 'name' => 'Toys',            'slug' => 'toys',            'desc' => 'Fun toys for kids of all ages.' ),
            array( 'name' => 'Sports',          'slug' => 'sports',          'desc' => 'Fitness equipment and sports gear.' ),
            array( 'name' => 'Garden',          'slug' => 'garden',          'desc' => 'Gardening tools and accessories.' ),
            array( 'name' => 'Food & Drink',    'slug' => 'food-drink',      'desc' => 'Snacks, drinks, and gourmet foods.' ),
        );

        foreach ( $cats as $cat ) {
            $existing = get_term_by( 'slug', $cat['slug'], 'product_cat' );
            if ( $existing ) {
                $this->categories[ $cat['slug'] ] = $existing->term_id;
            } else {
                $result = wp_insert_term( $cat['name'], 'product_cat', array(
                    'slug'        => $cat['slug'],
                    'description' => $cat['desc'],
                ) );
                if ( ! is_wp_error( $result ) ) {
                    $this->categories[ $cat['slug'] ] = $result['term_id'];
                }
            }
        }
    }

    private function create_products() {
        $products_data = $this->get_products_data();
        $count = 0;

        foreach ( $products_data as $data ) {
            if ( $this->product_exists( $data['title'] ) ) {
                $count++;
                continue;
            }

            $post_id = wp_insert_post( array(
                'post_title'   => $data['title'],
                'post_content' => $data['desc'],
                'post_excerpt' => $data['short_desc'],
                'post_status'  => 'publish',
                'post_type'    => 'product',
            ) );

            if ( is_wp_error( $post_id ) ) continue;

            // Product meta
            update_post_meta( $post_id, '_price',         $data['price'] );
            update_post_meta( $post_id, '_regular_price', $data['regular_price'] );
            update_post_meta( $post_id, '_stock_status',  'instock' );
            update_post_meta( $post_id, '_manage_stock',  'no' );
            update_post_meta( $post_id, '_visibility',    'visible' );

            if ( isset( $data['sale_price'] ) && $data['sale_price'] ) {
                update_post_meta( $post_id, '_sale_price',    $data['sale_price'] );
                update_post_meta( $post_id, '_price',         $data['sale_price'] );
                update_post_meta( $post_id, '_on_sale',       'yes' );
            }

            // SKU
            update_post_meta( $post_id, '_sku', 'TS-' . strtoupper( substr( md5( $data['title'] ), 0, 6 ) ) );

            // Rating
            if ( isset( $data['rating'] ) ) {
                update_post_meta( $post_id, '_wc_average_rating', $data['rating'] );
                update_post_meta( $post_id, '_wc_review_count', rand( 10, 500 ) );
            }

            // Category
            if ( isset( $data['cat'] ) && isset( $this->categories[ $data['cat'] ] ) ) {
                wp_set_object_terms( $post_id, $this->categories[ $data['cat'] ], 'product_cat' );
            }

            // Featured product image (placeholder via picsum)
            if ( isset( $data['img_id'] ) ) {
                $image_id = $this->sideload_placeholder_image( $data['img_id'], $data['title'] );
                if ( $image_id ) {
                    set_post_thumbnail( $post_id, $image_id );
                }
            }

            // Featured products
            if ( isset( $data['featured'] ) && $data['featured'] ) {
                update_post_meta( $post_id, '_featured', 'yes' );
                wp_set_object_terms( $post_id, 'featured', 'product_visibility' );
            }

            // Tags
            if ( isset( $data['tags'] ) ) {
                wp_set_object_terms( $post_id, $data['tags'], 'product_tag' );
            }

            $count++;
        }

        return $count;
    }

    private function product_exists( $title ) {
        global $wpdb;
        return (bool) $wpdb->get_var( $wpdb->prepare(
            "SELECT ID FROM $wpdb->posts WHERE post_title = %s AND post_type = 'product' LIMIT 1",
            $title
        ) );
    }

    private function sideload_placeholder_image( $picsum_id, $title ) {
        // Use picsum.photos for reliable placeholder product images
        $url = 'https://picsum.photos/id/' . intval( $picsum_id ) . '/600/600';

        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';

        $tmp = download_url( $url );
        if ( is_wp_error( $tmp ) ) return false;

        $file_array = array(
            'name'     => 'product-' . $picsum_id . '.jpg',
            'tmp_name' => $tmp,
        );

        $id = media_handle_sideload( $file_array, 0, $title );
        @unlink( $tmp );

        return is_wp_error( $id ) ? false : $id;
    }

    private function configure_woocommerce() {
        // Currency
        update_option( 'woocommerce_currency', 'USD' );
        update_option( 'woocommerce_currency_pos', 'left' );

        // Catalog display
        update_option( 'woocommerce_catalog_columns', 5 );
        update_option( 'woocommerce_catalog_rows', 4 );

        // Shop defaults
        update_option( 'woocommerce_default_catalog_orderby', 'popularity' );

        // Enable reviews
        update_option( 'woocommerce_enable_reviews', 'yes' );

        // Thumbnail sizes
        update_option( 'woocommerce_thumbnail_cropping', '1:1' );
    }

    private function get_products_data() {
        return array(
            // Electronics
            array(
                'title'         => 'Wireless Bluetooth Earbuds Pro',
                'cat'           => 'electronics',
                'regular_price' => '89.99',
                'sale_price'    => '34.99',
                'price'         => '34.99',
                'rating'        => '4.8',
                'featured'      => true,
                'img_id'        => 1062,
                'tags'          => array( 'wireless', 'audio', 'bluetooth' ),
                'short_desc'    => 'Crystal clear sound with active noise cancellation. 30-hour battery life.',
                'desc'          => '<p>Experience premium audio with our Wireless Bluetooth Earbuds Pro. Featuring advanced active noise cancellation technology, these earbuds deliver an immersive listening experience wherever you go.</p><ul><li>Active Noise Cancellation (ANC)</li><li>30-hour total battery life</li><li>IPX5 water resistance</li><li>Touch controls</li><li>Compatible with iOS and Android</li></ul>',
            ),
            array(
                'title'         => 'Smart Watch Fitness Tracker',
                'cat'           => 'electronics',
                'regular_price' => '149.99',
                'sale_price'    => '59.99',
                'price'         => '59.99',
                'rating'        => '4.6',
                'featured'      => true,
                'img_id'        => 1080,
                'tags'          => array( 'smartwatch', 'fitness', 'health' ),
                'short_desc'    => 'Track heart rate, sleep, steps & 100+ sports modes.',
                'desc'          => '<p>Stay on top of your health with our Smart Watch Fitness Tracker. Monitor your heart rate 24/7, track your sleep patterns, and count your daily steps.</p><ul><li>Heart rate & SpO2 monitoring</li><li>GPS tracking</li><li>100+ sport modes</li><li>7-day battery life</li><li>Water resistant to 50m</li></ul>',
            ),
            array(
                'title'         => 'Portable Power Bank 20000mAh',
                'cat'           => 'electronics',
                'regular_price' => '49.99',
                'sale_price'    => '19.99',
                'price'         => '19.99',
                'rating'        => '4.7',
                'img_id'        => 3825,
                'tags'          => array( 'charger', 'portable', 'power' ),
                'short_desc'    => 'Charge up to 4 devices simultaneously. Fast charging 22.5W.',
                'desc'          => '<p>Never run out of battery with our Portable Power Bank. With 20000mAh capacity, charge your phone up to 5 times, or power a tablet and phone simultaneously.</p>',
            ),
            array(
                'title'         => 'Mechanical Gaming Keyboard RGB',
                'cat'           => 'electronics',
                'regular_price' => '120.00',
                'sale_price'    => '49.99',
                'price'         => '49.99',
                'rating'        => '4.5',
                'img_id'        => 2148,
                'tags'          => array( 'gaming', 'keyboard', 'rgb' ),
                'short_desc'    => 'Tactile mechanical switches, customizable RGB per-key backlight.',
                'desc'          => '<p>Dominate your games with our Mechanical Gaming Keyboard. Full RGB per-key illumination with 16.8 million color options. Anti-ghosting N-key rollover.</p>',
            ),
            array(
                'title'         => 'USB-C Hub 7-in-1 Multiport Adapter',
                'cat'           => 'electronics',
                'regular_price' => '45.00',
                'sale_price'    => '18.99',
                'price'         => '18.99',
                'rating'        => '4.4',
                'img_id'        => 442,
                'tags'          => array( 'usb', 'hub', 'adapter' ),
                'short_desc'    => '4K HDMI, 3x USB-A, SD card reader, USB-C PD 100W.',
                'desc'          => '<p>Expand your laptop connectivity with our 7-in-1 USB-C Hub. Connect up to 7 devices including 4K HDMI display, USB-A devices, and SD cards.</p>',
            ),
            array(
                'title'         => 'Wireless Charging Pad Qi Fast Charger',
                'cat'           => 'electronics',
                'regular_price' => '35.00',
                'sale_price'    => '12.99',
                'price'         => '12.99',
                'rating'        => '4.6',
                'img_id'        => 356,
                'tags'          => array( 'wireless', 'charger', 'qi' ),
                'short_desc'    => '15W fast wireless charging for iPhone and Android.',
                'desc'          => '<p>Charge your devices effortlessly with our Qi-certified wireless charging pad. Supports up to 15W fast charging for compatible devices.</p>',
            ),

            // Fashion
            array(
                'title'         => 'Classic Leather Belt Men\'s',
                'cat'           => 'fashion',
                'regular_price' => '35.00',
                'sale_price'    => '14.99',
                'price'         => '14.99',
                'rating'        => '4.5',
                'img_id'        => 1043,
                'tags'          => array( 'belt', 'leather', 'men' ),
                'short_desc'    => 'Genuine leather, automatic buckle, available in 3 colors.',
                'desc'          => '<p>Complete your outfit with our Classic Leather Belt. Made from genuine top-grain leather with a smooth, polished finish. Available in Black, Brown, and Tan.</p>',
            ),
            array(
                'title'         => 'Women\'s Canvas Sneakers Low-Top',
                'cat'           => 'fashion',
                'regular_price' => '65.00',
                'sale_price'    => '24.99',
                'price'         => '24.99',
                'rating'        => '4.7',
                'featured'      => true,
                'img_id'        => 978,
                'tags'          => array( 'shoes', 'sneakers', 'women' ),
                'short_desc'    => 'Lightweight canvas sneakers in 12 color options.',
                'desc'          => '<p>Step out in style with our Women\'s Canvas Sneakers. Lightweight, breathable canvas upper with a cushioned insole for all-day comfort.</p>',
            ),
            array(
                'title'         => 'Men\'s Slim-Fit Casual Shirt',
                'cat'           => 'fashion',
                'regular_price' => '55.00',
                'sale_price'    => '21.99',
                'price'         => '21.99',
                'rating'        => '4.3',
                'img_id'        => 669,
                'tags'          => array( 'shirt', 'casual', 'men' ),
                'short_desc'    => '100% cotton slim fit. Available S-3XL in 8 colors.',
                'desc'          => '<p>Look sharp in our Men\'s Slim-Fit Casual Shirt. Crafted from 100% premium cotton for breathability and comfort all day long.</p>',
            ),
            array(
                'title'         => 'Women\'s Oversized Knit Sweater',
                'cat'           => 'fashion',
                'regular_price' => '79.99',
                'sale_price'    => '29.99',
                'price'         => '29.99',
                'rating'        => '4.8',
                'img_id'        => 916,
                'tags'          => array( 'sweater', 'knit', 'women' ),
                'short_desc'    => 'Cozy oversized fit, soft knit fabric, ribbed cuffs.',
                'desc'          => '<p>Stay cozy and stylish with our Women\'s Oversized Knit Sweater. Perfect for layering on chilly days. Soft, chunky knit fabric with ribbed cuffs and hem.</p>',
            ),
            array(
                'title'         => 'Baseball Cap Adjustable Unisex',
                'cat'           => 'fashion',
                'regular_price' => '25.00',
                'sale_price'    => '9.99',
                'price'         => '9.99',
                'rating'        => '4.4',
                'img_id'        => 508,
                'tags'          => array( 'cap', 'hat', 'unisex' ),
                'short_desc'    => 'Structured 6-panel design, adjustable strap, 15 color options.',
                'desc'          => '<p>Top off your look with our Baseball Cap. Features an adjustable back strap for a perfect fit every time. Available in 15 colors.</p>',
            ),
            array(
                'title'         => 'Crossbody Bag Women Leather PU',
                'cat'           => 'fashion',
                'regular_price' => '59.99',
                'sale_price'    => '22.99',
                'price'         => '22.99',
                'rating'        => '4.6',
                'img_id'        => 3243,
                'tags'          => array( 'bag', 'crossbody', 'women' ),
                'short_desc'    => 'Vegan leather crossbody bag with adjustable strap.',
                'desc'          => '<p>Our Crossbody Bag is perfect for everyday use. Made from high-quality vegan leather with multiple compartments to keep you organized.</p>',
            ),

            // Home & Garden
            array(
                'title'         => 'LED Desk Lamp with USB Charging Port',
                'cat'           => 'home-garden',
                'regular_price' => '45.00',
                'sale_price'    => '18.99',
                'price'         => '18.99',
                'rating'        => '4.6',
                'featured'      => true,
                'img_id'        => 279,
                'tags'          => array( 'lamp', 'led', 'desk' ),
                'short_desc'    => '3 color modes, 10 brightness levels, USB charging.',
                'desc'          => '<p>Illuminate your workspace with our LED Desk Lamp. Features 3 color modes (warm, cool, daylight) and 10 brightness levels for perfect lighting in any situation.</p>',
            ),
            array(
                'title'         => 'Non-Stick Ceramic Fry Pan Set 3-Piece',
                'cat'           => 'home-garden',
                'regular_price' => '89.99',
                'sale_price'    => '39.99',
                'price'         => '39.99',
                'rating'        => '4.8',
                'img_id'        => 452,
                'tags'          => array( 'cookware', 'pan', 'kitchen' ),
                'short_desc'    => 'PFOA-free ceramic coating, oven safe to 450°F.',
                'desc'          => '<p>Cook healthier meals with our Non-Stick Ceramic Fry Pan Set. The PFOA-free ceramic coating ensures food slides right off with minimal oil needed.</p>',
            ),
            array(
                'title'         => 'Blackout Curtains 2 Panels 52"x84"',
                'cat'           => 'home-garden',
                'regular_price' => '55.00',
                'sale_price'    => '24.99',
                'price'         => '24.99',
                'rating'        => '4.5',
                'img_id'        => 1065,
                'tags'          => array( 'curtains', 'blackout', 'bedroom' ),
                'short_desc'    => '99% blackout, thermal insulated, noise reducing.',
                'desc'          => '<p>Get a perfect night\'s sleep with our Blackout Curtains. Block 99% of sunlight and reduce outside noise for a restful environment.</p>',
            ),
            array(
                'title'         => 'Indoor Plant Pot Set 4-Pack',
                'cat'           => 'home-garden',
                'regular_price' => '32.00',
                'sale_price'    => '14.99',
                'price'         => '14.99',
                'rating'        => '4.7',
                'img_id'        => 145,
                'tags'          => array( 'plants', 'pots', 'indoor' ),
                'short_desc'    => 'Set of 4 terracotta pots with drainage holes, saucers included.',
                'desc'          => '<p>Create your indoor garden oasis with our Plant Pot Set. Includes 4 terracotta-style pots in different sizes, each with drainage holes and matching saucers.</p>',
            ),
            array(
                'title'         => 'Scented Soy Wax Candles Gift Set',
                'cat'           => 'home-garden',
                'regular_price' => '42.00',
                'sale_price'    => '17.99',
                'price'         => '17.99',
                'rating'        => '4.9',
                'img_id'        => 674,
                'tags'          => array( 'candles', 'scented', 'gift' ),
                'short_desc'    => '6 candles, 6 scents, 50hr burn time each.',
                'desc'          => '<p>Transform your home into a spa-like sanctuary with our Scented Soy Wax Candles Gift Set. Each candle burns cleanly for up to 50 hours.</p>',
            ),

            // Beauty
            array(
                'title'         => 'Vitamin C Face Serum Anti-Aging',
                'cat'           => 'beauty',
                'regular_price' => '55.00',
                'sale_price'    => '19.99',
                'price'         => '19.99',
                'rating'        => '4.7',
                'featured'      => true,
                'img_id'        => 3807,
                'tags'          => array( 'serum', 'vitamin-c', 'skincare' ),
                'short_desc'    => '20% Vitamin C + Hyaluronic Acid. Brightens and firms.',
                'desc'          => '<p>Achieve radiant, youthful skin with our Vitamin C Face Serum. Formulated with 20% pure Vitamin C and Hyaluronic Acid to brighten, firm, and hydrate your skin.</p>',
            ),
            array(
                'title'         => 'Electric Face Massager Roller',
                'cat'           => 'beauty',
                'regular_price' => '45.00',
                'sale_price'    => '16.99',
                'price'         => '16.99',
                'rating'        => '4.5',
                'img_id'        => 2100,
                'tags'          => array( 'facial', 'massager', 'beauty' ),
                'short_desc'    => 'Vibrating facial roller for de-puffing and firming.',
                'desc'          => '<p>Elevate your skincare routine with our Electric Face Massager Roller. The vibrating roller helps boost circulation, reduce puffiness, and promote product absorption.</p>',
            ),
            array(
                'title'         => 'Matte Liquid Lipstick Set 12 Shades',
                'cat'           => 'beauty',
                'regular_price' => '48.00',
                'sale_price'    => '19.99',
                'price'         => '19.99',
                'rating'        => '4.6',
                'img_id'        => 1005,
                'tags'          => array( 'lipstick', 'makeup', 'matte' ),
                'short_desc'    => '12 long-lasting matte shades, waterproof formula.',
                'desc'          => '<p>Complete your makeup collection with our Matte Liquid Lipstick Set. 12 stunning shades from nudes to bold reds. Waterproof, long-lasting formula lasts up to 12 hours.</p>',
            ),

            // Toys
            array(
                'title'         => 'Building Blocks STEM Toy 600 Pieces',
                'cat'           => 'toys',
                'regular_price' => '45.00',
                'sale_price'    => '19.99',
                'price'         => '19.99',
                'rating'        => '4.8',
                'img_id'        => 1012,
                'tags'          => array( 'stem', 'blocks', 'kids' ),
                'short_desc'    => '600 compatible blocks in 12 colors. Ages 6+.',
                'desc'          => '<p>Inspire creativity and engineering skills with our Building Blocks STEM Toy. 600 brightly colored blocks are compatible with all major brands.</p>',
            ),
            array(
                'title'         => 'Remote Control Car Off-Road 4WD',
                'cat'           => 'toys',
                'regular_price' => '79.99',
                'sale_price'    => '34.99',
                'price'         => '34.99',
                'rating'        => '4.6',
                'img_id'        => 111,
                'tags'          => array( 'rc', 'car', 'remote-control' ),
                'short_desc'    => '1:16 scale, 4WD, 25km/h top speed, all terrain.',
                'desc'          => '<p>Race through any terrain with our Remote Control Car. Features 4WD system for excellent off-road performance on sand, grass, and rocky surfaces.</p>',
            ),

            // Sports
            array(
                'title'         => 'Resistance Bands Set 5-Pack',
                'cat'           => 'sports',
                'regular_price' => '35.00',
                'sale_price'    => '12.99',
                'price'         => '12.99',
                'rating'        => '4.7',
                'img_id'        => 416,
                'tags'          => array( 'resistance', 'bands', 'fitness' ),
                'short_desc'    => '5 resistance levels (10-50lb), includes carry bag.',
                'desc'          => '<p>Build strength and flexibility with our Resistance Bands Set. Five bands in different resistance levels for a complete full-body workout.</p>',
            ),
            array(
                'title'         => 'Yoga Mat Non-Slip 6mm Thick',
                'cat'           => 'sports',
                'regular_price' => '49.99',
                'sale_price'    => '21.99',
                'price'         => '21.99',
                'rating'        => '4.8',
                'featured'      => true,
                'img_id'        => 1031,
                'tags'          => array( 'yoga', 'mat', 'fitness' ),
                'short_desc'    => '6mm thick, eco-friendly TPE, non-slip both sides.',
                'desc'          => '<p>Practice yoga with confidence on our 6mm Thick Non-Slip Yoga Mat. Made from eco-friendly TPE material with double-sided non-slip texture.</p>',
            ),
            array(
                'title'         => 'Jump Rope Speed Rope Adjustable',
                'cat'           => 'sports',
                'regular_price' => '22.00',
                'sale_price'    => '8.99',
                'price'         => '8.99',
                'rating'        => '4.6',
                'img_id'        => 235,
                'tags'          => array( 'jump-rope', 'cardio', 'fitness' ),
                'short_desc'    => 'Adjustable length, ball-bearing handles, suitable for all.',
                'desc'          => '<p>Get a great cardio workout with our Speed Jump Rope. Adjustable cable length accommodates users of all heights. Ball-bearing handles ensure smooth, tangle-free rotation.</p>',
            ),

            // Food & Drink
            array(
                'title'         => 'Premium Ground Coffee Dark Roast 1kg',
                'cat'           => 'food-drink',
                'regular_price' => '28.00',
                'sale_price'    => '14.99',
                'price'         => '14.99',
                'rating'        => '4.8',
                'img_id'        => 766,
                'tags'          => array( 'coffee', 'dark-roast', 'beans' ),
                'short_desc'    => '100% Arabica beans, medium-fine grind, rich chocolate notes.',
                'desc'          => '<p>Start your day with our Premium Dark Roast Ground Coffee. Made from 100% Arabica beans sourced from sustainable farms. Rich chocolate and caramel notes.</p>',
            ),
            array(
                'title'         => 'Herbal Tea Variety Pack 60 Bags',
                'cat'           => 'food-drink',
                'regular_price' => '22.00',
                'sale_price'    => '9.99',
                'price'         => '9.99',
                'rating'        => '4.7',
                'img_id'        => 425,
                'tags'          => array( 'tea', 'herbal', 'wellness' ),
                'short_desc'    => '10 different herbal blends, 60 sachets total.',
                'desc'          => '<p>Explore the world of herbal teas with our Variety Pack. Features 10 different blends including Chamomile, Peppermint, Ginger, and more.</p>',
            ),

            // More Electronics
            array(
                'title'         => 'Ring Light 18" with Tripod Stand',
                'cat'           => 'electronics',
                'regular_price' => '79.99',
                'sale_price'    => '29.99',
                'price'         => '29.99',
                'rating'        => '4.6',
                'img_id'        => 326,
                'tags'          => array( 'ring-light', 'photography', 'vlog' ),
                'short_desc'    => '18" bi-color ring light, adjustable stand, phone holder.',
                'desc'          => '<p>Create professional-quality content with our 18" Ring Light. Features adjustable color temperature from warm to cool and 10 brightness levels.</p>',
            ),
            array(
                'title'         => 'Mini Projector 1080P Portable',
                'cat'           => 'electronics',
                'regular_price' => '199.99',
                'sale_price'    => '89.99',
                'price'         => '89.99',
                'rating'        => '4.5',
                'img_id'        => 317,
                'tags'          => array( 'projector', 'home-theater', 'portable' ),
                'short_desc'    => 'Native 1080P, 200" max screen, built-in speaker, WiFi.',
                'desc'          => '<p>Bring the cinema experience home with our Mini Projector. Supports native 1080P resolution with up to 200" projection. Built-in WiFi for wireless streaming.</p>',
            ),

            // More Fashion
            array(
                'title'         => 'Stainless Steel Watch Men\'s Classic',
                'cat'           => 'fashion',
                'regular_price' => '199.00',
                'sale_price'    => '49.99',
                'price'         => '49.99',
                'rating'        => '4.6',
                'img_id'        => 380,
                'tags'          => array( 'watch', 'stainless', 'men' ),
                'short_desc'    => 'Automatic movement, sapphire crystal glass, 10ATM water resist.',
                'desc'          => '<p>Make a statement with our Classic Stainless Steel Watch. Features an automatic movement, sapphire crystal glass, and 10ATM water resistance.</p>',
            ),
            array(
                'title'         => 'Polarized Sunglasses UV400 Protection',
                'cat'           => 'fashion',
                'regular_price' => '45.00',
                'sale_price'    => '14.99',
                'price'         => '14.99',
                'rating'        => '4.5',
                'img_id'        => 484,
                'tags'          => array( 'sunglasses', 'polarized', 'uv' ),
                'short_desc'    => 'Polarized UV400, lightweight TR90 frame, includes case.',
                'desc'          => '<p>Protect your eyes in style with our Polarized Sunglasses. UV400 protection blocks 100% of harmful UV rays. Lightweight TR90 frame for all-day comfort.</p>',
            ),
            array(
                'title'         => 'Waterproof Backpack 30L Hiking',
                'cat'           => 'sports',
                'regular_price' => '69.99',
                'sale_price'    => '29.99',
                'price'         => '29.99',
                'rating'        => '4.7',
                'img_id'        => 167,
                'tags'          => array( 'backpack', 'hiking', 'outdoor' ),
                'short_desc'    => '30L waterproof, USB charging port, ergonomic design.',
                'desc'          => '<p>Conquer any trail with our Waterproof Hiking Backpack. Crafted from 100% waterproof materials with an ergonomic suspension system for superior comfort.</p>',
            ),
            array(
                'title'         => 'Stainless Steel Water Bottle 1L',
                'cat'           => 'sports',
                'regular_price' => '30.00',
                'sale_price'    => '12.99',
                'price'         => '12.99',
                'rating'        => '4.8',
                'img_id'        => 225,
                'tags'          => array( 'water-bottle', 'hydration', 'sports' ),
                'short_desc'    => 'Double-wall insulated, keeps cold 24hr/hot 12hr.',
                'desc'          => '<p>Stay hydrated with our Stainless Steel Water Bottle. Double-wall vacuum insulation keeps beverages cold for 24 hours or hot for 12 hours.</p>',
            ),
            array(
                'title'         => 'Moisturizing Hand Cream Set 6-Pack',
                'cat'           => 'beauty',
                'regular_price' => '36.00',
                'sale_price'    => '15.99',
                'price'         => '15.99',
                'rating'        => '4.6',
                'img_id'        => 1080,
                'tags'          => array( 'hand-cream', 'moisturizer', 'skincare' ),
                'short_desc'    => '6 scents, shea butter & vitamin E formula, travel size.',
                'desc'          => '<p>Keep your hands soft and moisturized with our Hand Cream Set. 6 luxurious scents infused with shea butter and vitamin E for deep hydration.</p>',
            ),
        );
    }
}
