<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$id = get_option('page_on_front'); // Front page ID
$intro_text = esc_html( get_post_meta( $id, '_aypq_home_page_intro', true ) );
$intro_btn_text = esc_html( get_post_meta( $id, '_aypq_home_page_intro_btn_text', true ) );
$intro_btn_link = esc_url( get_post_meta( $id, '_aypq_home_page_intro_btn_link', true ) );
?>
<section class="aypq-home-intro">
    <div class="aypq-home-intro__overlay"></div>
    <div class="aypq-home-intro__content<?php echo !is_mobile() ? ' hidden' : ''; ?>">
        <p class="aypq-home-intro__text"><?php echo $intro_text; ?></p>
        <a href="<?php echo $intro_btn_link; ?>" class="aypq-home-intro__cta aypq-button aypq-button--l aypq-button--shadow">
            <?php echo $intro_btn_text; ?>
        </a>
    </div>
</section>