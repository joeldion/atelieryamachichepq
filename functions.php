<?php
setlocale(LC_ALL, 'fr_CA' );

/*
 * Constants
 */
defined( 'THEME_BASE' ) or define( 'THEME_BASE', __DIR__ . '/' );
defined( 'THEME_URL' ) or define( 'THEME_URL', get_template_directory_uri() . '/' );
defined( 'THEME_ASSETS' ) or define( 'THEME_ASSETS', THEME_URL . 'assets/' );
defined( 'THEME_INC' ) or define( 'THEME_INC', THEME_BASE . 'inc/' );
defined( 'THEME_BLOCKS' ) or define( 'THEME_BLOCKS', THEME_URL . 'inc/blocks/' );
defined( 'THEME_IS_DEV' ) or define( 'THEME_IS_DEV', false );
defined( 'THEME_IS_ADMIN' ) or define( 'THEME_IS_ADMIN', current_user_can( 'administrator' ) );
defined( 'THEME_IS_EDITOR' ) or define( 'THEME_IS_EDITOR', current_user_can( 'edit_posts' ) );
defined( 'THEME_VERSION' ) or define( 'THEME_VERSION', '1.1.0.6' );
defined( 'THEME_FILE_VERSION' ) or define( 'THEME_FILE_VERSION', THEME_IS_ADMIN ? time() : THEME_VERSION );
defined( 'THEME_JS_EXTENSION' ) or define( 'THEME_JS_EXTENSION', THEME_IS_ADMIN ? '.js' : '.min.js' );
defined( 'THEME_DOMAIN' ) or define( 'THEME_DOMAIN', 'aypq' );
defined( 'THEME_LOGO_URL' ) or define( 'THEME_LOGO_URL', THEME_ASSETS . 'img/logos/logo-atelier-yamachiche-pq.svg' );
defined( 'THEME_LANG_IS_FR' ) or define( 'THEME_LANG_IS_FR', substr( get_locale(), 0, 2 ) === 'fr' );

/*
 * Global variables and locals for JS
 */
function tm_load_globals_and_locals() {

    defined( 'THEME_GLOBALS' ) or define( 'THEME_GLOBALS', [
        'baseURL'             =>  get_site_url(),
        'ajaxURL'             =>  admin_url('admin-ajax.php'),
        'nonce'                =>  wp_create_nonce('nonce_aypq'),
    ]);

    defined( 'THEME_LOCALS' ) or define( 'THEME_LOCALS', [
        'select_file'   =>  esc_html__( 'Select file' ),
        'confirm'       =>  esc_html__( 'Select' ),
        'email_label'   =>  esc_html__( 'Email' ),
        'more_info'     =>  esc_html__( 'More info', THEME_DOMAIN )
    ]);

}
add_action( 'init', 'tm_load_globals_and_locals' );

/*
 * Theme Support
 */
function aypq_add_theme_support() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', [ 'search-form' ] );
    add_theme_support( 'menus' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' ); 
    add_theme_support( 'wc-product-gallery-lightbox' ); 
    add_theme_support( 'wc-product-gallery-slider' ); 
    load_theme_textdomain( 'aypq', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'aypq_add_theme_support' );

// Enable excerpt for pages
function aypq_enable_page_excerpts() {
    add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'aypq_enable_page_excerpts' );

/*
 * Includes
 */
require_once( THEME_INC . 'index.php' );

// No shipping option text
function custom_no_shipping_message( $message ) {
    return 'Prenez contact avec nous pour discuter des options de livraison.';
}
add_filter( 'woocommerce_no_shipping_available_html', 'custom_no_shipping_message', 10, 1 );
add_filter( 'woocommerce_cart_no_shipping_available_html', 'custom_no_shipping_message', 10, 1 );

/**
 * Produits WooCommerce avec visibilité "Caché" :
 * - noindex pour les moteurs de recherche
 * - redirection vers la boutique lors d'un accès direct
 */

// SEO : ajoute noindex.
add_filter( 'wp_robots', function ( $robots ) {

    if ( ! is_singular( 'product' ) ) {
        return $robots;
    }

    $product_id = get_queried_object_id();

    if (
        has_term( 'exclude-from-catalog', 'product_visibility', $product_id )
        && has_term( 'exclude-from-search', 'product_visibility', $product_id )
    ) {
        $robots['noindex'] = true;
    }

    return $robots;
} );