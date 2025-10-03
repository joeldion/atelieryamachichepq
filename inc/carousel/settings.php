<?php

function aypq_carousel_settings_menu() {

    add_submenu_page(
        'edit.php?post_type=aypq_slide',
        esc_html__( 'Settings' ),
        esc_html__( 'Settings' ),
        'manage_options',
        'aypq_carousel_settings',
        'aypq_carousel_settings_page'
    );

}
add_action( 'admin_menu', 'aypq_carousel_settings_menu' );

function aypq_carousel_settings_page() {
    ?>
        <div id="agroa-carousel-settings">
            <form action="options.php" method="post">
                <?php
                    do_settings_sections( 'aypq_carousel_settings_page' );
                    settings_fields( 'aypq_carousel_settings' );
                    submit_button();
                ?>
            </form>
        </div>
    <?php
}

function aypq_carousel_settings_init() {

    add_settings_section(
        'aypq_carousel_settings_section',
        esc_html__( 'Carousel Settings', THEME_DOMAIN ),
        'aypq_carousel_settings_section_callback',
        'aypq_carousel_settings_page'
    );

    // Slide duration
    add_settings_field(
        'aypq_carousel_slide_duration',
        esc_html__( 'Slide duration', THEME_DOMAIN ),
        'aypq_carousel_slide_duration_markup',
        'aypq_carousel_settings_page',
        'aypq_carousel_settings_section',
        [ 'sanitize_callback' => 'absint' ]
    );
    register_setting( 'aypq_carousel_settings', 'aypq_carousel_slide_duration' );

    // Slide transition duration
    add_settings_field(
        'aypq_carousel_transition_duration',
        esc_html__( 'Slide transition duration', THEME_DOMAIN ),
        'aypq_carousel_transition_duration_markup',
        'aypq_carousel_settings_page',
        'aypq_carousel_settings_section',
        [ 'sanitize_callback' => 'absint' ]
    );
    register_setting( 'aypq_carousel_settings', 'aypq_carousel_transition_duration' );

    // Subtitle
    add_settings_field(
        'aypq_carousel_subtitle',
        esc_html__( 'Subtitle', THEME_DOMAIN ),
        'aypq_carousel_subtitle_markup',
        'aypq_carousel_settings_page',
        'aypq_carousel_settings_section',
        [ 'sanitize_callback' => 'sanitize_text_field' ]
    );
    register_setting( 'aypq_carousel_settings', 'aypq_carousel_subtitle' );

    // Button Text
    add_settings_field(
        'aypq_carousel_button_text',
        esc_html__( 'Button Text', THEME_DOMAIN ),
        'aypq_carousel_button_text_markup',
        'aypq_carousel_settings_page',
        'aypq_carousel_settings_section',
        [ 'sanitize_callback' => 'sanitize_text_field' ]
    );
    register_setting( 'aypq_carousel_settings', 'aypq_carousel_button_text' );

    // Button Link
    add_settings_field(
        'aypq_carousel_button_link',
        esc_html__( 'Button Link', THEME_DOMAIN ),
        'aypq_carousel_button_link_markup',
        'aypq_carousel_settings_page',
        'aypq_carousel_settings_section',
        [ 'sanitize_callback' => 'esc_url_raw' ]
    );
    register_setting( 'aypq_carousel_settings', 'aypq_carousel_button_link' );

}
add_action( 'admin_init', 'aypq_carousel_settings_init' );

function aypq_carousel_settings_section_callback() {}

function aypq_carousel_slide_duration_markup() {
    $duration = absint( get_option( 'aypq_carousel_slide_duration' ) ) ?: 5000;
    ?>
        <input type="number" size="20" min="1000" max="20000" name="aypq_carousel_slide_duration" value="<?php echo $duration; ?>">
        <?php esc_html_e( 'milliseconds', THEME_DOMAIN ); ?>
    <?php
}

function aypq_carousel_transition_duration_markup() {
    $duration = absint( get_option( 'aypq_carousel_transition_duration' ) ) ?: 1000;
    ?>
        <input type="number" size="20" min="0" max="5000" name="aypq_carousel_transition_duration" value="<?php echo $duration; ?>">
        <?php esc_html_e( 'milliseconds', THEME_DOMAIN ); ?>
    <?php
}

function aypq_carousel_subtitle_markup() {
    $subtitle = esc_html( get_option( 'aypq_carousel_subtitle' ) );
    ?>
        <input type="text" size="70" maxlength="70" name="aypq_carousel_subtitle" value="<?php echo $subtitle; ?>">
    <?php
}

function aypq_carousel_button_text_markup() {
    $button_text = esc_html( get_option( 'aypq_carousel_button_text' ) );
    ?>
        <input type="text" size="30" maxlength="20" name="aypq_carousel_button_text" value="<?php echo $button_text; ?>">
    <?php
}

function aypq_carousel_button_link_markup() {
    $button_link = esc_url_raw( get_option( 'aypq_carousel_button_link' ) );
    ?>
        <input type="url" size="70" maxlength="2048" name="aypq_carousel_button_link" value="<?php echo $button_link; ?>">
    <?php
}