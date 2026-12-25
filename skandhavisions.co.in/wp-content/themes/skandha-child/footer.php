
<?php
/**
 * Skandha Visions Custom Footer
 */
?>

            </main><!-- #main -->
        </div><!-- #primary -->
    </div><!-- .col-full -->
</div><!-- #content -->

<?php
// WooCommerce pages
$shop_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/shop/');

$account_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('myaccount')
    : home_url('/my-account/');

$cart_url = function_exists('wc_get_cart_url')
    ? wc_get_cart_url()
    : home_url('/cart/');

// Product categories
$eyeglasses = get_term_by('slug', 'eyeglasses', 'product_cat');
$sunglasses = get_term_by('slug', 'sunglasses', 'product_cat');
$lenses = get_term_by('slug', 'contact-lenses', 'product_cat');

$about_page = get_page_by_path('about-us');
$contact_page = get_page_by_path('contact-us');
$help_page = get_page_by_path('help-support');
?>

<footer class="skandha-footer">

    <div class="container">

        <div class="row py-5">

            <!-- Brand -->
            <div class="col-lg-4 col-md-6">

                <div class="footer-brand mb-3">

                    <?php if (has_custom_logo()) : ?>

                        <?php the_custom_logo(); ?>

                    <?php else : ?>

                        <h3>SKANDHA VISIONS</h3>

                    <?php endif; ?>

                </div>

                <p class="footer-description">
                    Discover eyewear that defines your style.
                    Explore our collection of eyeglasses,
                    sunglasses and contact lenses.
                </p>

                <p class="footer-tagline">
                    SEE THE WORLD DIFFERENTLY.
                </p>

            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">

                <h5 class="footer-heading">Quick Links</h5>

                <ul class="footer-links">

                    <li>
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url($about_page ? get_permalink($about_page) : home_url('/about-us/')); ?>">
                            About Us
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url($contact_page ? get_permalink($contact_page) : home_url('/contact-us/')); ?>">
                            Contact Us
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url($shop_url); ?>">
                            Shop
                        </a>
                    </li>

                </ul>

            </div>

            <!-- Collections -->
            <div class="col-lg-3 col-md-6">

                <h5 class="footer-heading">Our Collections</h5>

                <ul class="footer-links">

                    <li>
                        <a href="<?php echo esc_url($eyeglasses ? get_term_link($eyeglasses) : $shop_url); ?>">
                            Eyeglasses
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url($sunglasses ? get_term_link($sunglasses) : $shop_url); ?>">
                            Sunglasses
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url($lenses ? get_term_link($lenses) : $shop_url); ?>">
                            Contact Lenses
                        </a>
                    </li>

                </ul>

            </div>

            <!-- Customer Service -->
            <div class="col-lg-3 col-md-6">

                <h5 class="footer-heading">Customer Service</h5>

                <ul class="footer-links">

                    <li>
                        <a href="<?php echo esc_url($account_url); ?>">
                            My Account
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url($cart_url); ?>">
                            Shopping Cart
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">
                            Privacy Policy
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url($help_page ? get_permalink($help_page->ID) : home_url('/help-support/')); ?>">
                            Help & Support
                        </a>
                    </li>

                </ul>

            </div>

        </div>

        <!-- Bottom Footer -->
        <div class="footer-bottom">

            <div class="row align-items-center py-3">

                <div class="col-md-6 text-center text-md-start">

                    <p class="mb-0">
                        &copy; <?php echo esc_html(wp_date('Y')); ?>
                        Skandha Visions. All Rights Reserved.
                    </p>

                </div>

                <div class="col-md-6 text-center text-md-end">

                    <p class="mb-0">
                        Designed with care for your vision.
                    </p>

                </div>

            </div>

        </div>

    </div>

</footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
