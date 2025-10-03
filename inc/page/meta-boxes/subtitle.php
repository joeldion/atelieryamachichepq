<?php 
/*
 * Page Meta Box: Page Subtitle
 */

 function aypq_register_subtitle_meta() {
    register_post_meta( 'page', '_aypq_page_subtitle', array(
        'type'              => 'string',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => function() {
            return current_user_can( 'edit_posts' );
        },
    ) );
}
// add_action( 'init', 'aypq_register_subtitle_meta' );


add_action( 'add_meta_boxes', 'aypq_page_subtitle_meta_box' );
add_action( 'save_post', 'aypq_page_subtitle_meta_box_save' );

function aypq_page_subtitle_meta_box() {
    
    add_meta_box(
        'aypq_page_subtitle',
        esc_html__( 'Page Subtitle', THEME_DOMAIN ),
        'aypq_page_subtitle_meta_box_callback',
        'page',
        'normal',
        'high'
    );

}

function aypq_page_subtitle_meta_box_callback() {

    wp_nonce_field( 'aypq_page_subtitle', 'aypq_page_subtitle_nonce' );

    global $post;
    $subtitle = esc_html( get_post_meta( $post->ID, '_aypq_page_subtitle', true ) );
    ?>
    <table class="form-table">
        <tbody>
            <tr valign="top">
                <td>
                    <input type="text" size="100" name="aypq-page-subtitle" id="aypq-page-subtitle" value="<?php echo $subtitle; ?>">
                </td>
            </tr>
        </tbody>
    </table>
    <?php

}


function aypq_page_subtitle_meta_box_save( $post_id ) {

    if (! isset($_POST[ 'aypq_page_subtitle_nonce' ])) {
        return $post_id;
    }
    $nonce = $_POST[ 'aypq_page_subtitle_nonce' ];
    if (! wp_verify_nonce( $nonce, 'aypq_page_subtitle' )) {
        return $post_id;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }
    if (! current_user_can( 'edit_post', $post_id ) ) {
        return $post_id;
    }

    $page_subtitle = sanitize_text_field( $_POST[ 'aypq-page-subtitle' ] );
    update_post_meta( $post_id, '_aypq_page_subtitle', $page_subtitle );

}