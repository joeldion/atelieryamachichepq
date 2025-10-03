        <footer class="aypq-footer">

            <picture class="aypq-footer__logo">
                <a href="<?php echo home_url(); ?>">
                    <img src="<?php echo THEME_ASSETS; ?>img/logos/logo-atelier-yamachiche-pq.svg" alt="<?php echo get_bloginfo( 'name' ) . ' | ' . get_bloginfo( 'description' ); ?>">
                </a>
            </picture>
            <div class="aypq-footer__contact">
                <a href="tel:+18192690119" class="aypq-footer__phone">819 269-0119</a>
                <a href="<?php echo get_site_url(); ?>/nous-joindre" class="aypq-footer__email">Écrivez-nous</a>
                <div class="aypq-social aypq-social--footer">
                    <a href="https://www.facebook.com/yamachichepq" class="aypq-social__icon aypq-social__icon--facebook aypq-social__icon--footer" aria-label="Facebook" target="_blank"></a>
                    <a href="https://www.instagram.com/yamachichepq/" class="aypq-social__icon aypq-social__icon--instagram aypq-social__icon--footer" aria-label="Instagram" target="_blank"></a>
                </div>
            </div>
    
            <?php 
                wp_nav_menu([
                    'theme_location'        =>  'aypq-footer-menu',
                    'container'             =>  'nav',
                    'container_class'       =>  'aypq-footer__nav',
                    'container_id'          =>  'aypq-footer-nav',
                    'container_aria_label'  =>  esc_html__( 'Footer menu', THEME_DOMAIN ),
                    'menu_id'               =>  'aypq-footer-menu',
                    'menu_class'            =>  'aypq-footer-menu',
                    'walker'                =>  new THEME_Walker_Footer_Menu()
                ]);
            ?>
            <?php 
                wp_nav_menu([
                    'theme_location'        =>  'aypq-footer-legal',
                    'container'             =>  'nav',
                    'container_class'       =>  'aypq-footer__legal',
                    'container_id'          =>  'aypq-footer-legal',
                    'container_aria_label'  =>  esc_html__( 'Legal menu', THEME_DOMAIN ),
                    'menu_id'               =>  'aypq-footer-legal',
                    'menu_class'            =>  'aypq-footer-legal',
                    'walker'                =>  new THEME_Walker_Legal_Menu()
                ]);
            ?>

            <div class="aypq-footer__colophon">
                <span class="aypq-footer__author">Conception : Joël Dion Web</span>
                <span class="aypq-footer__copyright">&copy;&nbsp;<?php echo date( 'Y' ); ?> <?php echo get_bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', THEME_DOMAIN ); ?></span>
            </div>

        </footer>
        <?php get_template_part( 'template-parts/content', 'consent-banner' ); ?>
        <?php wp_footer(); ?>
    </body>
</html>