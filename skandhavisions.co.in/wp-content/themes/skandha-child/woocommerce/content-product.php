
<?php
/**
 * Skandha Visions Custom Product Card
 */

defined('ABSPATH') || exit;

global $product;

if (!$product || !$product->is_visible()) {
    return;
}
?>

<li <?php wc_product_class('skandha-product-card', $product); ?>>

    <!-- PRODUCT IMAGE -->
    <div class="skandha-product-image">

        <a href="<?php echo esc_url(get_permalink()); ?>">

            <?php woocommerce_show_product_loop_sale_flash(); ?>

            <?php woocommerce_template_loop_product_thumbnail(); ?>

        </a>

    </div>


    <!-- PRODUCT DETAILS -->
    <div class="skandha-product-details">

        <h2 class="woocommerce-loop-product__title">

            <a href="<?php echo esc_url(get_permalink()); ?>">

                <?php echo esc_html(get_the_title()); ?>

            </a>

        </h2>

        <!-- RATING -->
        <?php woocommerce_template_loop_rating(); ?>


        <!-- PRICE -->
        <?php woocommerce_template_loop_price(); ?>


        <!-- ADD TO CART -->
        <div class="skandha-product-actions">

            <?php woocommerce_template_loop_add_to_cart(); ?>

        </div>

    </div>

</li>
