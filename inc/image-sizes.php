<?php
/*
 * Custom Image Sizes
 */

function aypq_image_sizes() {
    $crop = [ 'center', 'center' ];
    add_image_size( 'aypq-product-loop', 500, 500, $crop );
    add_image_size( 'aypq-product-loop-2x', 1000, 1000, $crop );
    add_image_size( 'aypq-page-standard', 580, 700, $crop );
    add_image_size( 'aypq-page-standard-2x', 1160, 1400, $crop );
    add_image_size( 'aypq-slide', 1920, 1080, $crop );
    add_image_size( 'aypq-slide-mobile', 430, 900, $crop );
    add_filter( 'big_image_size_threshold', '__return_false' );
}
add_action( 'after_setup_theme', 'aypq_image_sizes', 1 );

function aypq_get_image_srcset( $image_id, $size ) {

    if ( !$image_id || !$size || !has_image_size( $size ) ) return '';

    $url_1x = wp_get_attachment_image_url( $image_id, $size );
    if ( has_image_size( $size . '-2x' ) ) {
        $url_2x = wp_get_attachment_image_url( $image_id, $size . '-2x' );
    }
    $srcset = $url_1x . ' 1x';
    if ( isset( $url_2x ) ) {
        $srcset .= ', ' . $url_2x . ' 2x';
    }
    return $srcset;

}