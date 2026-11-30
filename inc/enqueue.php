<?php 
/*
 * Enqueue styles and scripts
 */

function aypq_enqueue_admin() {
    
    /*
     *  Styles
     */
    wp_enqueue_style(
        'aypq-admin-style',
        THEME_ASSETS . 'css/aypq-admin.css',
        [],
        THEME_FILE_VERSION,
        'all'
    );

    /*
     *  Scripts
     */
    wp_enqueue_script( 'media-upload' );
    wp_enqueue_media();

    wp_enqueue_script(
        'aypq-admin-script',
        THEME_ASSETS . 'js/aypq-admin.js',
        ['jquery'],
        THEME_FILE_VERSION,
        true
    );

    wp_localize_script(
        'aypq-admin-script',
        'aypq_globals',
        THEME_GLOBALS
    );

    wp_localize_script(
        'aypq-admin-script',
        'aypq_locals',
        THEME_LOCALS
    );

}
add_action( 'admin_enqueue_scripts', 'aypq_enqueue_admin' );

function aypq_enqueue_public() {
    
    /*
     *  Styles
     */
    wp_enqueue_style(
        'aypq-style',
        THEME_ASSETS . 'css/aypq-public.css',
        [],
        THEME_FILE_VERSION,
        'all'
    );

    /*
     * Scripts
     */
    wp_enqueue_script(
        'aypq-public-script',
        THEME_ASSETS . 'js/aypq-public' . THEME_JS_EXTENSION,
        ['jquery'],
        THEME_FILE_VERSION,
        true
    );

    wp_localize_script(
        'aypq-public-script',
        'aypq_globals',
        THEME_GLOBALS
    );

    // Consent Banner
    wp_enqueue_script(
        'tma-script-consent',
        THEME_ASSETS . 'js/aypq-consent' . THEME_JS_EXTENSION,
        [],
        THEME_FILE_VERSION,
        true
    );

    // WooCommerce 
    if ( is_product() ) {
        wp_enqueue_script('wc-add-to-cart-variation');
        wp_enqueue_script('wc-cart-fragments');
        wp_enqueue_script('wc-single-product');
    }

}
add_action( 'wp_enqueue_scripts', 'aypq_enqueue_public' );