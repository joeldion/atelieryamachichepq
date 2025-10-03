<?php
/*
 * Template name: Checkout
 */
esc_html__( 'Checkout', THEME_DOMAIN );
?>
<?php get_header(); ?>
    <main id="main" class="aypq-main">
        <?php get_template_part( 'template-parts/content', 'page-header' ); ?>
        <?php get_template_part( 'template-parts/content', 'page-subtitle' ); ?>
        <section class="aypq-content aypq-content--narrow">
            <div class="aypq-checkout">
                <?php echo do_shortcode( '[woocommerce_checkout]' ); ?>
            </div>
        </section>
        <?php //get_template_part( 'template-parts/content', 'instagram-feed' ); ?>
        <?php get_template_part( 'template-parts/content', 'partners' ); ?>
    </main>
<?php get_footer(); ?>