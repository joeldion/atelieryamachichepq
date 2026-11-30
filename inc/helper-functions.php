<?php 
/* 
 * Helper functions
 */

// Detect Mobile Devices
function is_mobile() {

    $agent = $_SERVER[ 'HTTP_USER_AGENT' ];
    $is_mobile = false;
    if ( strpos( $agent, 'Mobile' ) !== false
        // many mobile devices (all iPhone, iPad, etc.)
        || strpos( $agent, 'Android' ) !== false
        || strpos( $agent, 'Silk/' ) !== false
        || strpos( $agent, 'Kindle' ) !== false
        || strpos( $agent, 'BlackBerry' ) !== false
        || strpos( $agent, 'Opera Mini' ) !== false
        || strpos( $agent, 'Opera Mobi' ) !== false) {
        $is_mobile = true;

    }
    return $is_mobile;

}

// Simple image uploader for admin settings
function aypq_image_uploader( $image_id, $image_name, $image_size = 'aypq-page-standard' ) {

    $has_image = $image_id > 0 ? true : false;
    $image_preview    = $has_image ? wp_get_attachment_image_url( $image_id, $image_size ) : '';
    //$image_attributes = wp_get_attachment_image_src( $image_id, $image_size );
    ob_start();
    ?>
    <a href="#" class="media-upload-btn button button-secondary" data-target="<?php echo $image_name; ?>">
        <?php esc_html_e( 'Upload' ); ?>
    </a>
    <a href="#" class="media-upload-remove button button-secondary<?php echo $has_image ? ' visible' : ''; ?>" id="<?php echo $image_name; ?>-remove">
        <?php esc_html_e( 'Remove' ); ?>
    </a>
    <br /><br />
    <div class="media-upload__preview<?php echo $has_image ? ' visible' : ''; ?>" id="<?php echo $image_name; ?>-preview" style="background-image: url(<?php echo $image_preview; ?>);">
    </div>
    <input type="hidden" name="<?php echo $image_name; ?>" id="<?php echo $image_name; ?>" value="<?php echo $has_image ? $image_id : ''; ?>">
    <?php
    echo ob_get_clean();

}