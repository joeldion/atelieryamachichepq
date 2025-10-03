<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$page_id = is_shop() ? wc_get_page_id( 'shop' ) : get_the_ID();
$subtitle = get_post_meta( $page_id, '_aypq_page_subtitle', true );
?>
<?php if ( $subtitle ): ?>
    <div class="aypq-page-subtitle__wrapper">
        <h2 class="aypq-page-subtitle"><?php echo $subtitle; ?></h2>
    </div>
<?php endif; ?>