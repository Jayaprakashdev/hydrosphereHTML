
<?php
/**
 * Skandha Visions Homepage
 */

get_header();
?>

<!-- =================================
     HERO SECTION
================================= -->

<section class="skandha-hero">

    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">

                <span class="hero-subtitle">
                    SKANDHA VISIONS COLLECTION
                </span>

                <h1>
                    SEE THE WORLD
                    <span>DIFFERENTLY.</span>
                </h1>

                <p>
                    Discover stylish eyeglasses, premium sunglasses
                    and comfortable contact lenses.
                    Find the perfect look for your vision.
                </p>

                <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>"
                   class="btn btn-skandha">
                    SHOP COLLECTION
                </a>

                <a href="<?php echo esc_url(home_url('/contact-us/')); ?>"
                   class="hero-secondary-link">
                    Contact Us
                </a>

            </div>

            <div class="col-lg-5 hero-visual">

                <div class="hero-circle">
                    <i class="bi bi-eyeglasses"></i>
                </div>

                <span class="hero-decoration">
                    STYLE YOUR VISION
                </span>

            </div>

        </div>
    </div>

</section>


<!-- =================================
     SHOP BY CATEGORY
================================= -->

<section class="skandha-section">

    <div class="container">

        <div class="section-heading text-center">

            <span>EXPLORE OUR COLLECTION</span>

            <h2>Shop By Category</h2>

            <p>Find eyewear that matches your personality.</p>

        </div>

        <div class="row g-4">

            <?php
            $categories = array(
                array(
                    'name' => 'Eyeglasses',
                    'slug' => 'eyeglasses',
                    'icon' => 'bi-eyeglasses'
                ),
                array(
                    'name' => 'Sunglasses',
                    'slug' => 'sunglasses',
                    'icon' => 'bi-sunglasses'
                ),
                array(
                    'name' => 'Contact Lenses',
                    'slug' => 'contact-lenses',
                    'icon' => 'bi-eye'
                )
            );

            foreach ($categories as $category) :

                $term = get_term_by(
                    'slug',
                    $category['slug'],
                    'product_cat'
                );

                $category_url = $term
                    ? get_term_link($term)
                    : (function_exists('wc_get_page_permalink')
                        ? wc_get_page_permalink('shop')
                        : home_url('/shop/'));

                if (is_wp_error($category_url)) {
                    $category_url = home_url('/shop/');
                }

                $thumbnail_id = $term
                    ? get_term_meta($term->term_id, 'thumbnail_id', true)
                    : 0;
            ?>

                <div class="col-md-4">

                    <a href="<?php echo esc_url($category_url); ?>"
                       class="skandha-category-card">

                        <div class="category-image">

                            <?php if ($thumbnail_id) : ?>

                                <?php echo wp_get_attachment_image(
                                    $thumbnail_id,
                                    'large'
                                ); ?>

                            <?php else : ?>

                                <i class="bi <?php echo esc_attr($category['icon']); ?>"></i>

                            <?php endif; ?>

                        </div>

                        <h3>
                            <?php echo esc_html($category['name']); ?>
                        </h3>

                        <span>EXPLORE NOW →</span>

                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<!-- =================================
     FEATURED PRODUCTS
================================= -->

<section class="skandha-featured-section">

    <div class="container">

        <div class="section-heading text-center">

            <span>OUR SELECTION</span>

            <h2>Featured Products</h2>

            <p>Discover our latest eyewear collection.</p>

        </div>

        <?php if (class_exists('WooCommerce')) : ?>

            <?php echo do_shortcode(
                '[products limit="8" columns="4" visibility="featured" orderby="date" order="DESC"]'
            ); ?>

        <?php else : ?>

            <p>Our product collection is coming soon.</p>

        <?php endif; ?>

        <div class="text-center mt-4">

            <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>"
               class="btn btn-skandha">
                VIEW ALL PRODUCTS
            </a>

        </div>

    </div>

</section>


<!-- =================================
     EYE TEST APPOINTMENT
================================= -->

<section class="skandha-appointment">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <span>CARE FOR YOUR VISION</span>

                <h2>Your Vision Deserves Expert Care.</h2>

                <p>
                    Take the next step towards better vision.
                    Contact Skandha Visions to arrange your eye test.
                </p>

            </div>

            <div class="col-lg-4 text-lg-end">

                <a href="<?php echo esc_url(home_url('/book-appointment/')); ?>"
                   class="btn btn-skandha appointment-button">

                    BOOK APPOINTMENT

                </a>

            </div>

        </div>

    </div>

</section>


<!-- =================================
     WHY CHOOSE US
================================= -->

<section class="skandha-section">

    <div class="container">

        <div class="section-heading text-center">

            <span>WHY SKANDHA VISIONS</span>

            <h2>Experience Better Eyewear</h2>

        </div>

        <div class="row g-4 text-center">

            <div class="col-md-4">

                <div class="skandha-benefit-card">

                    <i class="bi bi-eyeglasses"></i>

                    <h4>Stylish Eyewear</h4>

                    <p>
                        Explore eyewear styles for different
                        preferences and occasions.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="skandha-benefit-card">

                    <i class="bi bi-eye"></i>

                    <h4>Vision Care</h4>

                    <p>
                        Get in touch with us to arrange
                        your eye test appointment.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="skandha-benefit-card">

                    <i class="bi bi-bag-check"></i>

                    <h4>Easy Shopping</h4>

                    <p>
                        Browse our collections and shop
                        your favourite eyewear online.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<?php get_footer(); ?>
