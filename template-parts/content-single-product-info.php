<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $product; 
?>
<div class="aypq-product__info">
    <?php the_title( '<h1 class="aypq-product__title product_title entry-title">', '</h1>' ); ?>
    <span class="aypq-product__sku sku_wrapper">
        <?php esc_html_e( 'Product no.:', THEME_DOMAIN ); ?> <?php echo ( $sku = $product->get_sku() ) ? $sku : esc_html__( 'N/A', 'woocommerce' ); ?>
    </span>
    <span class="aypq-product__price <?php echo esc_attr( apply_filters( 'woocommerce_product_price_class', 'price' ) ); ?>">
        <?php echo $product->get_price_html(); ?>
    </span>
    <span class="aypq-product__categories">
        <?php echo wc_get_product_category_list( $product->get_id(), ', ', '<span class="posted_in">' . esc_html__( 'Categorie(s):', THEME_DOMAIN ) . ' ', '</span>' ); ?>
    </span>
</div>