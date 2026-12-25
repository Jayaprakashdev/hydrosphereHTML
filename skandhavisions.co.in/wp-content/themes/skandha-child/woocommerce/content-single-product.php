
<?php
/**
 * Skandha Visions - Custom Single Product Layout
 */

defined('ABSPATH') || exit;

global $product;

do_action('woocommerce_before_single_product');

if (post_password_required()) {
    echo get_the_password_form();
    return;
}
?>

<div id="product-<?php the_ID(); ?>"
     <?php wc_product_class('skandha-single-product', $product); ?>>

    <div class="container">

        <!-- PRODUCT DETAILS -->
        <div class="row g-4 skandha-product-main">

            <!-- LEFT: PRODUCT GALLERY -->
            <div class="col-lg-6">

                <div class="skandha-product-gallery">

                    <?php
                    do_action('woocommerce_before_single_product_summary');
                    ?>

                </div>

            </div>

            <!-- RIGHT: PRODUCT INFORMATION -->
            <div class="col-lg-6">

                <div class="summary entry-summary skandha-product-summary">

                    <?php
                    do_action('woocommerce_single_product_summary');
                    ?>

                </div>

            </div>

        </div>

        <!-- DESCRIPTION, ATTRIBUTES, REVIEWS, RELATED PRODUCTS -->
        <div class="skandha-product-extra">

            <?php
            do_action('woocommerce_after_single_product_summary');
            ?>

        </div>

    </div>

</div>

<?php do_action('woocommerce_after_single_product'); ?>
