
<?php
/**
 * Skandha Visions Custom WooCommerce Shop
 */

defined('ABSPATH') || exit;

get_header('shop');
?>

<div class="skandha-shop-page">

    <div class="container">

        <!-- SHOP BANNER -->
        <section class="skandha-shop-banner">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <span class="shop-subtitle">
                        SKANDHA VISIONS COLLECTION
                    </span>

                    <h1>
                        Find Your Perfect Look.
                    </h1>

                    <p>
                        Explore premium eyeglasses,
                        stylish sunglasses and contact lenses.
                    </p>

                </div>

            </div>

        </section>


        <!-- PRODUCT CATEGORIES -->
        <section class="skandha-shop-categories">

            <h2>Shop By Category</h2>

            <div class="skandha-category-list">

                <?php

                $categories = get_terms(array(
                    'taxonomy'   => 'product_cat',
                    'hide_empty' => true,
                    'number'     => 8,
                ));

                if (!empty($categories) && !is_wp_error($categories)) :

                    foreach ($categories as $category) :

                        $category_url = get_term_link($category);

                        if (is_wp_error($category_url)) {
                            continue;
                        }

                ?>

                    <a href="<?php echo esc_url($category_url); ?>"
                       class="skandha-category-link">

                        <?php echo esc_html($category->name); ?>

                    </a>

                <?php

                    endforeach;

                endif;

                ?>

            </div>

        </section>


        <!-- SHOP CONTENT -->
        <section class="skandha-shop-content">

            <?php wc_print_notices(); ?>

            <div class="row">

                <!-- LEFT FILTER SIDEBAR -->
                <aside class="col-lg-3 col-md-4">

                    <div class="skandha-shop-sidebar">

                        <h3>Filter Products</h3>

                        <!-- PRODUCT CATEGORY FILTER -->

<div class="skandha-filter-widget">

    <h4 class="filter-widget-title">Categories</h4>

    <?php
    the_widget(
        'WC_Widget_Product_Categories',
        array(
            'title' => '',
            'count' => true,
            'hierarchical' => true,
        )
    );
    ?>

</div>


<!-- PRICE FILTER -->

<div class="skandha-filter-widget">

    <h4 class="filter-widget-title">Filter By Price</h4>

    <?php
if (class_exists('WC_Widget_Price_Filter')) {

    the_widget(
        'WC_Widget_Price_Filter',
        array(
            'title' => 'Filter By Price',
        )
    );

}
?>

</div>


<!-- ACTIVE FILTERS -->

<div class="skandha-filter-widget">

    <?php
    the_widget(
        'WC_Widget_Layered_Nav_Filters',
        array(
            'title' => 'Active Filters',
        )
    );
    ?>

</div>

                    </div>

                </aside>


                <!-- RIGHT PRODUCT SECTION -->
                <div class="col-lg-9 col-md-8">

                    <div class="skandha-shop-products">

                        <?php $has_products = woocommerce_product_loop(); ?>

<div class="skandha-shop-toolbar">

    <?php if ($has_products) : ?>

        <?php do_action('woocommerce_before_shop_loop'); ?>

    <?php endif; ?>

</div>


                        <?php if ($has_products) : ?>

                            <?php woocommerce_product_loop_start(); ?>

                                <?php while (have_posts()) : ?>

                                    <?php the_post(); ?>

                                    <?php
                                    wc_get_template_part(
                                        'content',
                                        'product'
                                    );
                                    ?>

                                <?php endwhile; ?>

                            <?php woocommerce_product_loop_end(); ?>

                            <?php do_action('woocommerce_after_shop_loop'); ?>

                        <?php else : ?>

                            <?php do_action('woocommerce_no_products_found'); ?>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </section>

    </div>

</div>

<?php
get_footer('shop');
