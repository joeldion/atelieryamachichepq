<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <!-- <Favicon> -->
        <link rel="apple-touch-icon" sizes="180x180" href="<?php echo THEME_ASSETS; ?>img/favicon/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="<?php echo THEME_ASSETS; ?>img/favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="<?php echo THEME_ASSETS; ?>img/favicon/favicon-16x16.png">
        <link rel="manifest" href="<?php echo THEME_ASSETS; ?>img/favicon/site.webmanifest">
        <link rel="mask-icon" href="<?php echo THEME_ASSETS; ?>img/favicon/safari-pinned-tab.svg" color="#242021">
        <meta name="msapplication-TileColor" content="#242021">
        <meta name="theme-color" content="#fff">
        <!-- </Favicon> -->
        <?php wp_head(); ?>
    </head>
    <body <?php body_class( 'aypq-body' ); ?>>
        <div id="aypq-overlay" class="aypq-overlay"></div>
        <div id="aypq-loading" class="aypq-loading"></div>
        <header class="aypq-header<?php echo !is_mobile() ? ' hidden-top' : ''; ?>"
                <?php echo THEME_IS_EDITOR ? ' style="top: 32px !important;"' : ''; ?>>
            <div class="aypq-header__logo">
                <picture>
                    <a href="<?php echo home_url(); ?>" aria-label="<?php esc_html_e( 'Home' ); ?>">
                        <img src="<?php echo THEME_ASSETS; ?>img/logos/logo-atelier-yamachiche-pq.svg" alt="Logo : <?php echo get_bloginfo( 'name' ) . ' | ' . get_bloginfo( 'description' ); ?>" width="235" height="74">
                    </a>
                </picture>
            </div>
                <div id="aypq-header-wrapper" class="aypq-header__wrapper">
                <?php 
                    wp_nav_menu([
                        'theme_location'        =>  'aypq-main-menu',
                        'container'             =>  'nav',
                        'container_class'       =>  'aypq-header__nav',
                        'container_id'          =>  'aypq-header-nav',
                        'container_aria_label'  =>  esc_html__( 'Main menu', THEME_DOMAIN ),
                        'menu_id'               =>  'aypq-main-menu',
                        'menu_class'            =>  'aypq-main-menu',
                        'walker'                =>  new THEME_Walker_Main_Menu()
                    ]);
                ?>
                <a class="aypq-header__login" href="<?php echo wc_get_page_permalink( 'myaccount' ); ?>">
                    <?php esc_html_e( 'My Account', THEME_DOMAIN ); ?>
                </a>
                <div class="aypq-header__icons">
                    <div class="aypq-social">
                        <a href="https://www.facebook.com/yamachichepq" class="aypq-social__icon aypq-social__icon--facebook" aria-label="Facebook" title="Facebook" target="_blank"></a>
                        <a href="https://www.instagram.com/yamachichepq/" class="aypq-social__icon aypq-social__icon--instagram" aria-label="Instagram" title="Instagram" target="_blank"></a>
                    </div>
                    <div class="aypq-header-cart">
                        <a href="<?php echo wc_get_cart_url(); ?>" class="aypq-header-cart__icon" aria-label="<?php esc_html_e( 'Cart', THEME_DOMAIN ); ?>" title="<?php esc_html_e( 'Cart', THEME_DOMAIN ); ?>"></a>
                        <?php $cart_item_count = WC()->cart->get_cart_contents_count(); ?>
                        <?php if ( $cart_item_count ): ?>
                            <span class="aypq-header-cart__count"><?php echo $cart_item_count; ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <a href="#" id="aypq-header-menu-toggler" class="aypq-header__menu-toggler">
                <i></i>
                <i></i>
                <i></i>
            </a>
        </header>
    