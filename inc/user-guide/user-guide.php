<?php 
/*
 * User Guide
 */

// defined( 'CSP_USER_GUIDE_ASSETS' ) or define( 'CSP_USER_GUIDE_ASSETS', CSP_URL . 'assets/img/user-guide/' );

// function aypq_user_guide_image( $file_name ) {
//     echo '<img class="csp-guide__image" src="' . CSP_URL . 'assets/img/user-guide/' . $file_name . '">';
// }

function aypq_user_guide_menu() {

    add_menu_page(
        esc_html__( 'User Guide', THEME_DOMAIN ),
        esc_html__( 'User Guide', THEME_DOMAIN ),
        'edit_posts',
        'aypq-user-guide',
        'aypq_user_guide_menu_markup',
        'dashicons-book-alt',
        2
    );

}
add_action( 'admin_menu', 'aypq_user_guide_menu' );

function aypq_user_guide_menu_markup() {
    get_template_part( 'template-parts/content', 'admin-user-guide' );
}

function aypq_get_user_guide_image( $file_name, $align = 'none' ) {
    echo '<img class="aypq-guide__image" src="' . THEME_URL . 'inc/user-guide/assets/img/' . $file_name . '" style="float: ' . $align . '">';
}