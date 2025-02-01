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
defined( 'THEME_VERSION' ) or define( 'THEME_VERSION', '1.0.0' );
defined( 'THEME_DOMAIN' ) or define( 'THEME_DOMAIN', 'atelieryamachichepq' );

/*
 * Theme Support
 */
function aypq_add_theme_support() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', [ 'search-form' ] );
    add_theme_support( 'menus' );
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