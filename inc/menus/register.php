<?php
/*
 * Register Nav Menus
 */

register_nav_menus( 
    [ 
        'aypq-main-menu'     =>  esc_html__( 'Main Menu', THEME_DOMAIN ),
        'aypq-footer-menu'   =>  esc_html__( 'Footer Menu', THEME_DOMAIN ),
        'aypq-footer-legal'  =>  esc_html__( 'Footer Legal Menu', THEME_DOMAIN )
    ] 
);