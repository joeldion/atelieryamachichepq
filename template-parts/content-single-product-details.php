<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $product;
$description = $product->get_description();

$variation_dimensions = [];
if ( $product->is_type('variable') ) {
    $variations = $product->get_children();
    if ( !empty( $variations ) ) {
        $first_variation = wc_get_product( $variations[0] );
        $variation_dimensions = [
            'width' => $first_variation->get_width(),
            'height' => $first_variation->get_height(),
            'length' => $first_variation->get_length(),
        ];
    }
}
$dimensions = [
    'width' => $variation_dimensions['width'] ?? $product->get_width(),
    'height' => $variation_dimensions['height'] ?? $product->get_height(),
    'length' => $variation_dimensions['length'] ?? $product->get_length(),
];
$attributes = $product->get_attributes();
?>
<div class="aypq-product__details">

    <?php if ( $description ): ?>
        <div class="aypq-product__description">
            <?php echo wpautop( $description ); ?>
        </div>
    <?php endif; ?>

    <?php if ( $dimensions ): ?>
        <div class="aypq-product__dimensions">
            <p>
                <?php foreach ( $dimensions as $key => $dimension ):
                    if ( !$dimension ) continue;
                    ?>
                    <span class="aypq-product__dimension">
                        <?php
                        $dimension = str_replace( '.', ',', $dimension );
                        echo esc_html__( ucfirst( $key ) . ':', THEME_DOMAIN ) . '&nbsp;';
                        ?>
                        <span id="aypq-product-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $dimension ); ?></span><?php echo '&nbsp;' . esc_html__( get_option('woocommerce_dimension_unit'), THEME_DOMAIN ); ?>
                    </span>
                <?php endforeach; ?>
            </p>
        </div>
    <?php endif; ?>

</div>