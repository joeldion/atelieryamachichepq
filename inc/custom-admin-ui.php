<?php 

/*
 * Remove Admin Menus 
 */
function aypq_remove_admin_menus() {

    // Remove for everyone except administrators
    if ( !current_user_can( 'administrator' ) ) {    
        // remove_menu_page( 'profile.php' );
        remove_menu_page( 'tools.php' );
        // remove_menu_page( 'upload.php' );
        // remove_menu_page( 'edit.php?post_type=page' );
        remove_menu_page( 'post-new.php' );
        remove_menu_page( 'index.php' );
    }

    // Remove for everyone
    remove_menu_page( 'edit.php' );
    remove_menu_page( 'edit-comments.php' );

}
add_action( 'admin_menu', 'aypq_remove_admin_menus', 10 );

/*
 * Remove Admin Top Bar Items
 */
function aypq_remove_admin_top_bar_items( $wp_admin_bar ) {

    // Remove for Editors only
    if ( current_user_can( 'editor' ) && !current_user_can( 'administrator' ) ) {    
        $wp_admin_bar->remove_node('wp-logo');
        $wp_admin_bar->remove_node('updates');
        $wp_admin_bar->remove_node('comments');
        $wp_admin_bar->remove_node('new-content');
    }

}
add_action( 'admin_bar_menu', 'aypq_remove_admin_top_bar_items', 999 );

/*
 * Remove tags support from posts
 */ 
function aypq_unregister_post_tags() {
    unregister_taxonomy_for_object_type( 'post_tag', 'post' );
}
add_action( 'init', 'aypq_unregister_post_tags' );

/* 
 * Hide Admin bar for all users except Editors and Administrators 
 */
function aypq_remove_admin_bar() {
    if ( !current_user_can( 'administrator' ) && !current_user_can( 'editor' ) ) {
        show_admin_bar( false );
    }
}
add_action( 'after_setup_theme', 'aypq_remove_admin_bar' );

/*
 * Hide Dashboard Widgets
 */
function aypq_remove_dashboard_widgets() {

    if ( !current_user_can('administrator') ) {

        global $wp_meta_boxes;
        unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press']);
        unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_incoming_links']);
        unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now']);
        unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_plugins']);
        unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_drafts']);
        unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_comments']);
        unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_primary']);
        unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary']);

    }

}
add_action( 'wp_dashboard_setup', 'aypq_remove_dashboard_widgets' );

/*
 * Redirect Shop Manager to products after login
 */
function aypq_redirect_dashboard_to_products( $redirect_to, $request, $user ) {
    if ( isset($user->roles) && is_array($user->roles) && in_array('shop_manager', $user->roles) ) {
        return admin_url( 'edit.php?post_type=product' );
    }

    return $redirect_to;
}
add_filter( 'login_redirect', 'aypq_redirect_dashboard_to_products', 10, 3 );