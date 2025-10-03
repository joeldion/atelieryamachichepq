<?php
/*
 * Custom login screen
 */

function aypq_custom_login_logo() {

    if ( !THEME_LOGO_URL ) return;
    ?>
    <style type="text/css">
        h1 a {
            background-image:url(<?php echo THEME_LOGO_URL; ?>) !important;
            background-size: 100% !important;
            width: 250px !important;
            height: 80px !important;
        }
    </style>
    <?php
}
add_filter( 'login_head', 'aypq_custom_login_logo' );