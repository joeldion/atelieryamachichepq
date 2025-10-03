<?php get_header(); ?>
    <main id="main" class="aypq-main">
        <?php get_template_part( 'template-parts/content', 'page-header' ); ?>
        <section class="aypq-content aypq-content--narrow">
            <?php get_template_part( 'template-parts/content', 'none' ); ?>
        </section>
        <?php //get_template_part( 'template-parts/content', 'instagram-feed' ); ?>
        <?php get_template_part( 'template-parts/content', 'partners' ); ?>
    </main>
<?php get_footer(); ?>