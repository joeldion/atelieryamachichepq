<?php 
/*
 * Gutenberg custom functions
 */

// Add custom Gutenberg button "aypq-button aypq-button--s" classes
function aypq_gutenberg_button_classes( $block_content, $block ) {
    if ( isset( $block['blockName'] ) && 'core/button' === $block['blockName'] ) {
        $block_content = preg_replace('/(wp-block-button__link)(?!\saypq-button aypq-button--s)/', 'wp-block-button__link aypq-button aypq-button--s', $block_content, 1);
    }
    return $block_content;
}
add_filter( 'render_block', 'aypq_gutenberg_button_classes', 10, 2 );
