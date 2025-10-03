<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$hidden_class = !is_mobile() ? ' hidden-right' : ''; 
$slide_duration = absint( get_option( 'aypq_carousel_slide_duration' ) ) ?: 5000;
$subtitle = esc_html( get_option( 'aypq_carousel_subtitle' ) );
$button_text = esc_html( get_option( 'aypq_carousel_button_text' ) );
$button_link = esc_url_raw( get_option( 'aypq_carousel_button_link' ) );
?>
<section class="aypq-home-carousel" data-slide-duration="<?php echo $slide_duration; ?>">
    <div class="aypq-home-carousel__content">
        <div class="aypq-home-carousel__content-wrapper">
            <h1 class="aypq-home-carousel__title<?php echo $hidden_class; ?>"><?php echo get_bloginfo( 'name' ); ?></h1>
            <?php if ( !empty( $subtitle ) ) : ?>
                <h2 class="aypq-home-carousel__subtitle<?php echo $hidden_class; ?>"><?php echo $subtitle; ?></h2>
            <?php endif; ?>
            <?php if ( !empty( $button_text ) && !empty( $button_link ) ) : ?>
                <a href="<?php echo $button_link; ?>" class="aypq-home-carousel__cta aypq-button aypq-button--l aypq-button--shadow<?php echo $hidden_class; ?>"><?php echo $button_text; ?></a>
            <?php endif; ?>
        </div>
    </div>
    <?php aypq_get_carousel_slides(); ?>
</section>