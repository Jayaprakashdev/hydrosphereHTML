
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main">
    Skip to content
</a>

<div id="page" class="hfeed site">

<header class="site-header">

    <nav class="navbar navbar-expand-lg bg-white py-3 shadow-sm">
        <div class="container">

            
<!-- Skandha Visions Logo -->

<div class="navbar-brand">

    <?php if (has_custom_logo()) : ?>

        <?php the_custom_logo(); ?>

    <?php else : ?>

        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="site-brand-text">
            <?php bloginfo('name'); ?>
        </a>

    <?php endif; ?>

</div>


            <!-- Mobile Toggle -->
            <button
                class="navbar-toggler skandha_bmenu"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- Navigation -->
            <div class="collapse navbar-collapse" id="mainNavbar">

                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-3',
                    'fallback_cb'    => false,
                    'depth'          => 1,
                ));
                ?>

                <!-- Header Actions -->
                <div class="header-actions d-flex align-items-center gap-3 ms-lg-4">

                    
<form role="search"
      method="get"
      class="skandha-search-form"
      action="<?php echo esc_url(home_url('/')); ?>">

    <input
        type="search"
        class="form-control"
        placeholder="Search eyeglasses, sunglasses..."
        name="s"
        aria-label="Search products"
        required>

    <input type="hidden" name="post_type" value="product">

    <button type="submit" class="header-icon" aria-label="Search">
        <i class="bi bi-search"></i>
    </button>

</form>


                    <?php if (function_exists('wc_get_page_permalink')) : ?>

                        <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"
                           class="header-icon" aria-label="My Account">
                            <i class="bi bi-person"></i>
                        </a>

                        <a href="<?php echo esc_url(wc_get_cart_url()); ?>"
   class="skandha-header-cart">

    <i class="bi bi-bag"></i>

    <span class="skandha-cart-count">
        <?php
        echo WC()->cart
            ? WC()->cart->get_cart_contents_count()
            : 0;
        ?>
    </span>

</a>

                    <?php endif; ?>

                </div>
            </div>
        </div>
    </nav>

</header>

<?php do_action('storefront_before_content'); ?>

<div id="content" class="site-content">
    <div class="col-full">
        <div id="primary" class="content-area">
            <main id="main" class="site-main">
