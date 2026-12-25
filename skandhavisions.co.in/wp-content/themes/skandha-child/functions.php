
<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Skandha Visions Theme Setup
 */
function skandha_child_setup() {

    add_theme_support('woocommerce');
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'skandha-child'),
    ));

}
add_action('after_setup_theme', 'skandha_child_setup');


/**
 * Load CSS and JavaScript Assets
 */
function skandha_enqueue_assets() {

    // Bootstrap 5 CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
        array(),
        '5.3.8'
    );

    // Bootstrap Icons
    wp_enqueue_style(
        'bootstrap-icons',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
        array(),
        '1.11.3'
    );

    // Child Theme CSS
    wp_enqueue_style(
        'skandha-style',
        get_stylesheet_uri(),
        array('storefront-style', 'bootstrap-css'),
        '1.0.0'
    );

    // Custom CSS
    wp_enqueue_style(
        'skandha-custom-css',
        get_stylesheet_directory_uri() . '/assets/css/custom.css',
        array('skandha-style', 'bootstrap-icons'),
        '1.0.0'
    );

    // Bootstrap JavaScript Bundle
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.8',
        true
    );

    // Custom JavaScript
    wp_enqueue_script(
        'skandha-custom-js',
        get_stylesheet_directory_uri() . '/assets/js/custom.js',
        array('bootstrap-js'),
        '1.0.0',
        true
    );

}
add_action('wp_enqueue_scripts', 'skandha_enqueue_assets');


/* =================================
   SKANDHA SHOP PAGE CUSTOMIZATION
================================= */

function skandha_shop_custom_layout() {

    if (
        is_shop() ||
        is_product_category() ||
        is_product_tag()
    ) {

        // Remove default Storefront sidebar
        remove_action(
            'storefront_sidebar',
            'storefront_get_sidebar',
            10
        );

    }

}
add_action('wp', 'skandha_shop_custom_layout');


/* =================================
   REGISTER SHOP SIDEBAR
================================= */

function skandha_register_shop_sidebar() {

    register_sidebar(array(
        'name'          => __('Shop Filters', 'skandha-child'),
        'id'            => 'shop-filters',
        'description'   => __('WooCommerce shop filters sidebar.', 'skandha-child'),
        'before_widget' => '<div id="%1$s" class="widget %2$s skandha-filter-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="filter-widget-title">',
        'after_title'   => '</h4>',
    ));

}
add_action('widgets_init', 'skandha_register_shop_sidebar');

add_action('wp_footer', function () {

    if (is_shop() || is_product_category()) {
        ?>
        <script>
        document.querySelectorAll('.storefront-sorting').forEach(function(element, index) {
            console.log('Sorting section ' + (index + 1), element);
            console.log('Parent:', element.parentElement);
            console.log('HTML:', element.outerHTML);
        });
        </script>
        <?php
    }

});

/**
 * Skandha Visions - Live WooCommerce Cart Count
 */

// Load WooCommerce cart fragments
add_action('wp_enqueue_scripts', 'skandha_load_cart_fragments', 20);

function skandha_load_cart_fragments() {

    if (class_exists('WooCommerce')) {
        wp_enqueue_script('wc-cart-fragments');
    }
}

// Update header cart count
add_filter(
    'woocommerce_add_to_cart_fragments',
    'skandha_update_cart_count'
);

function skandha_update_cart_count($fragments) {

    $count = WC()->cart
        ? WC()->cart->get_cart_contents_count()
        : 0;

    $fragments['.skandha-cart-count'] =
        '<span class="skandha-cart-count">' .
        esc_html($count) .
        '</span>';

    return $fragments;
}


/* =====================================
   SKANDHA VISIONS CUSTOM CART ASSETS
===================================== */

add_action( 'wp_enqueue_scripts', 'sv_enqueue_custom_cart_assets' );

function sv_enqueue_custom_cart_assets() {

    if ( is_cart() ) {

        $css_file = get_stylesheet_directory() . '/assets/css/custom-cart.css';

        wp_enqueue_style(
            'sv-custom-cart',
            get_stylesheet_directory_uri() . '/assets/css/custom-cart.css',
            array(),
            file_exists( $css_file ) ? filemtime( $css_file ) : '1.0'
        );

        // Bootstrap Icons
        wp_enqueue_style(
            'bootstrap-icons',
            'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',
            array(),
            '1.11.3'
        );
    }
}

/* =====================================
   SKANDHA VISIONS - CART PAGE LAYOUT
===================================== */

add_action('wp', 'skandha_custom_cart_layout');

function skandha_custom_cart_layout() {

    if (is_cart()) {

        // Remove Storefront sidebar
        remove_action(
            'storefront_sidebar',
            'storefront_get_sidebar',
            10
        );

    }

}

/* Remove Storefront sidebar from Checkout page */
add_action('wp', 'sv_custom_checkout_layout');

function sv_custom_checkout_layout() {
    if (is_checkout()) {
        remove_action(
            'storefront_sidebar',
            'storefront_get_sidebar',
            10
        );
    }
}


/* Load Skandha Visions custom checkout CSS */
add_action('wp_enqueue_scripts', 'sv_enqueue_custom_checkout_css', 30);

function sv_enqueue_custom_checkout_css() {

    if (is_checkout() && !is_order_received_page()) {

        $css_file = get_stylesheet_directory() . '/assets/css/custom-checkout.css';

        wp_enqueue_style(
            'sv-custom-checkout',
            get_stylesheet_directory_uri() . '/assets/css/custom-checkout.css',
            array(),
            file_exists($css_file) ? filemtime($css_file) : '1.0'
        );
    }
}


/* ==========================================
   SKANDHA VISIONS - CUSTOM THANK YOU PAGE
========================================== */

add_action('woocommerce_before_thankyou', 'skandha_custom_thankyou_page', 5);

function skandha_custom_thankyou_page($order_id) {

    $order = wc_get_order($order_id);

    if (!$order) {
        return;
    }

    $shop_url = wc_get_page_permalink('shop');

    ?>

    <div class="sv-thankyou-wrapper">

        <div class="sv-success-card">

            <div class="sv-success-icon">
                <span>&#10003;</span>
            </div>

            <h2>Thank You For Your Order!</h2>

            <p>
                Your order has been successfully placed.
                We appreciate your trust in Skandha Visions.
            </p>

            <div class="sv-order-info">

                <div>
                    <small>ORDER NUMBER</small>
                    <strong>#<?php echo esc_html($order->get_order_number()); ?></strong>
                </div>

                <div>
                    <small>ORDER DATE</small>
                    <strong>
                        <?php echo esc_html(wc_format_datetime($order->get_date_created(), 'd M Y')); ?>
                    </strong>
                </div>

                <div>
                    <small>PAYMENT METHOD</small>
                    <strong>
                        <?php echo esc_html($order->get_payment_method_title()); ?>
                    </strong>
                </div>

                <div>
                    <small>ORDER TOTAL</small>
                    <strong>
                        <?php echo wp_kses_post($order->get_formatted_order_total()); ?>
                    </strong>
                </div>

            </div>

            <div class="sv-next-step">
                <strong>What's next?</strong>
                <p>
                    Our team will contact you regarding your order.
                    Please keep your phone available.
                </p>
            </div>

            <a href="<?php echo esc_url($shop_url); ?>" class="sv-continue-btn">
                Continue Shopping
            </a>

        </div>

    </div>

    <?php
}



/* =================================
   SKANDHA VISIONS WHATSAPP BUTTON
================================= */

add_action('wp_footer', function () {

    $whatsapp_number = '91XXXXXXXXXX';

    $message = rawurlencode(
        'Hello Skandha Visions! I need assistance with your products.'
    );

    $whatsapp_url = 'https://wa.me/' .
        $whatsapp_number . '?text=' . $message;

    ?>

    <a href="<?php echo esc_url($whatsapp_url); ?>"
       class="sv-whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat with Skandha Visions on WhatsApp">

        <span class="sv-whatsapp-icon">☏</span>
        <span>Chat with us</span>

    </a>

    <?php
});


