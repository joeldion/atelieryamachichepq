<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$heading_tag = is_product() ? 'h2' : 'h1';
$page_id = is_shop() ? wc_get_page_id( 'shop' ) : get_the_ID();
$page_title = is_shop() || is_product() ? get_the_title( wc_get_page_id( 'shop' ) ) : get_the_title();
$header_image = get_the_post_thumbnail_url( $page_id ) ?: THEME_ASSETS . 'img/page-header/jean-noel-default-page-header.jpg';
if ( is_404() ) $page_title = esc_html__( '404: Page Not Found', THEME_DOMAIN );
if ( is_product() ) $header_image = get_the_post_thumbnail_url( wc_get_page_id( 'shop' ) );
?>
<section class="aypq-page-header" style="background-image: url(<?php echo $header_image; ?>);">
    <div class="aypq-page-header__wrapper">
        <<?php echo $heading_tag; ?> class="aypq-page-title">
            <?php echo $page_title; ?>
        </<?php echo $heading_tag; ?>>
    </div>
</section>