<?php 
/*
 * Front Page
 */
?>
<?php get_header(); ?>
    <main id="main" class="aypq-main">
        <?php get_template_part( 'template-parts/content', 'home-carousel' ); ?>
        <?php get_template_part( 'template-parts/content', 'home-intro' ); ?>
        <?php //get_template_part( 'template-parts/content', 'instagram-feed' ); ?>
        <?php get_template_part( 'template-parts/content', 'partners' ); ?>
    </main>
<?php get_footer(); ?>