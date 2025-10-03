<?php 
/*
 * Page Meta Box: Home Page Intro
 */

add_action( 'add_meta_boxes', 'aypq_home_page_intro_meta_box' );
add_action( 'save_post', 'aypq_home_page_intro_meta_box_save' );

function aypq_home_page_intro_meta_box() {

    global $post;
    if ( $post->ID == get_option( 'page_on_front' ) ) {
        add_meta_box(
            'aypq_home_page_intro',
            esc_html__( 'Introduction', THEME_DOMAIN ),
            'aypq_home_page_intro_meta_box_callback',
            'page',
            'normal',
            'high'
        );
    }

}

function aypq_home_page_intro_meta_box_callback() {

    wp_nonce_field( 'aypq_home_page_intro', 'aypq_home_page_intro_nonce' );

    global $post;
    $id = $post->ID;
    $intro_text = esc_html( get_post_meta( $id, '_aypq_home_page_intro', true ) );
    $intro_btn_text = esc_html( get_post_meta( $id, '_aypq_home_page_intro_btn_text', true ) );
    $intro_btn_link = esc_url( get_post_meta( $id, '_aypq_home_page_intro_btn_link', true ) );
    ?>
    <table class="form-table">
        <tbody>
            <tr valign="top">
                <th>
                    <label for="aypq-home-page-intro-text">
                        <?php esc_html_e( 'Introduction Text', THEME_DOMAIN ); ?>
                    </label>
                </th>
                <td>
                    <textarea name="aypq-home-page-intro-text" id="aypq-home-page-intro-text" rows="5" cols="100"><?php echo $intro_text; ?></textarea>
                </td>
            </tr>
            <tr valign="top">
                <th>
                    <label for="aypq-home-page-intro-btn-text">
                        <?php esc_html_e( 'Texte du bouton', THEME_DOMAIN ); ?>
                    </label>
                </th>
                <td>
                    <input type="text" size="30" name="aypq-home-page-intro-btn-text" id="aypq-home-page-intro-btn-text" value="<?php echo $intro_btn_text; ?>" maxlength="20">
                </td>
            </tr>
            <tr valign="top">
                <th>
                    <label for="aypq-home-page-intro-btn-link">
                        <?php esc_html_e( 'Lien du bouton', THEME_DOMAIN ); ?>
                    </label>
                </th>
                <td>
                    <input type="url" size="80" name="aypq-home-page-intro-btn-link" id="aypq-home-page-intro-btn-link" value="<?php echo $intro_btn_link; ?>"> 
                </td>
            </tr>
        </tbody>
    </table>
    <?php

}


function aypq_home_page_intro_meta_box_save( $post_id ) {

    if (! isset($_POST[ 'aypq_home_page_intro_nonce' ])) {
        return $post_id;
    }
    $nonce = $_POST[ 'aypq_home_page_intro_nonce' ];
    if (! wp_verify_nonce( $nonce, 'aypq_home_page_intro' )) {
        return $post_id;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }
    if (! current_user_can( 'edit_post', $post_id ) ) {
        return $post_id;
    }

    $home_page_intro = sanitize_text_field( $_POST[ 'aypq-home-page-intro-text' ] );
    $home_page_intro_btn_text = sanitize_text_field( $_POST[ 'aypq-home-page-intro-btn-text' ] );
    $home_page_intro_btn_link = esc_url_raw( $_POST[ 'aypq-home-page-intro-btn-link' ] );
    update_post_meta( $post_id, '_aypq_home_page_intro', $home_page_intro );    
    update_post_meta( $post_id, '_aypq_home_page_intro_btn_text', $home_page_intro_btn_text );
    update_post_meta( $post_id, '_aypq_home_page_intro_btn_link', $home_page_intro_btn_link );

}