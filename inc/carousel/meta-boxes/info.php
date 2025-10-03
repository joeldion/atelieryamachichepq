<?php
/*
 * Slide Meta Box: Info 
 */

add_action( 'add_meta_boxes', 'aypq_slide_info_meta_box' );
add_action( 'save_post', 'aypq_slide_info_meta_box_save' );

function aypq_slide_info_meta_box() {

    add_meta_box(
        'aypq_slide_info',
        esc_html__( 'Information', THEME_DOMAIN ),
        'aypq_slide_info_callback',
        'aypq_slide',
        'normal',
        'high'
    );

}

function aypq_slide_info_callback() {

    wp_nonce_field( 'aypq_slide_info', 'aypq_slide_info_nonce' );

    global $post;
    $image_id = get_post_thumbnail_id( $post->ID );
    ?>
    <table class="form-table">
        <tbody>
            <tr valign="top">
                <th>
                    <label for="aypq-slide-image">
                        <span class="option-title"><?php esc_html_e( 'Image' ); ?></span>
                    </label>
                </th>
                <td><?php aypq_image_uploader( $image_id, 'aypq-slide-image', 'aypq-slide' ); ?></td>
            </tr>
        </tbody>
    </table>
    <?php

}

function aypq_slide_info_meta_box_save( $post_id ) {

    if (! isset($_POST[ 'aypq_slide_info_nonce' ])) {
        return $post_id;
    }
    $nonce = $_POST[ 'aypq_slide_info_nonce' ];
    if (! wp_verify_nonce( $nonce, 'aypq_slide_info' )) {
        return $post_id;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }
    if (! current_user_can( 'edit_post', $post_id ) ) {
        return $post_id;
    }

    $image_id = absint( $_POST[ 'aypq-slide-image' ] );
    set_post_thumbnail( $post_id, $image_id );

}