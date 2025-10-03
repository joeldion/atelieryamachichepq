<?php
/*
 * Slide CPT
 */
function aypq_slide_cpt() {

    $args = [
        'labels'        =>  [
            'name'                  =>  esc_html__( 'Carousel', THEME_DOMAIN ),
            'singular_name'         =>  esc_html( _nx( 'Slide', 'Slides', 1, 'Slide name', THEME_DOMAIN ) ),
            'add_new_item'          =>  esc_html__( 'Add Slide', THEME_DOMAIN ),
            'edit_item'             =>  esc_html__( 'Edit Slide', THEME_DOMAIN ),
            'new_item'              =>  esc_html__( 'New Slide', THEME_DOMAIN ),
            'all_items'             =>  esc_html__( 'All Slides', THEME_DOMAIN ),
            'view_item'             =>  esc_html__( 'View Slide', THEME_DOMAIN ),
            'search_items'          =>  esc_html__( 'Search Slides', THEME_DOMAIN ),
            'not_found'             =>  esc_html__( 'No Slides found', THEME_DOMAIN ),
            'not_found_in_trash'    =>  esc_html__( 'No Slides found in trash', THEME_DOMAIN ),
            'menu_item'             =>  esc_html( _nx( 'Slide', 'Slides', 2, 'Slide name', THEME_DOMAIN ) )
        ],
        'rewrite'       => [ 'slug' => esc_html( strtolower( _nx( 'Slide', 'Slides', 1, 'Slide name', THEME_DOMAIN ) ) ) ],
        'public'        =>  false,
        'show_ui'       =>  true,
        'supports'      =>  [ 'title' ],
        'menu_position' =>  10,
        'menu_icon'     =>  'dashicons-slides'
    ];

    register_post_type( 'aypq_slide', $args );

}
add_action( 'init', 'aypq_slide_cpt', 9 );

/*
 * Includes
 */
$includes = [
    'meta-boxes/index',
    'settings'
];
foreach ( $includes as $inc ) {
    require_once( __DIR__ . '/' . $inc . '.php' );
}

function aypq_get_carousel_slides() {

    $args = [
        'post_type'     => 'aypq_slide',
        'post_status'   => 'publish',
        'order'         => 'ASC',
        'orderby'       => 'menu_order',
        'posts_per_page' => -1
    ];

    $slides = new WP_Query( $args );
    $transition_speed = absint( get_option( 'aypq_slider_transition_duration' ) ) ?: 1000;
    $counter = 0;
    
    ob_start();

    if ( $slides->have_posts() ) {

        while ( $slides->have_posts() ): $slides->the_post();
            ?>
                <div id="aypq-home-carousel-slide-<?php echo $counter; ?>" 
                     class="aypq-home-carousel__slide<?php echo $counter == 0 ? ' active' : ''; ?>" 
                     data-slide-url="<?php echo get_the_post_thumbnail_url( size: 'aypq-home-carousel' ); ?>"
                     data-slide-url-mobile="<?php echo get_the_post_thumbnail_url( size: 'aypq-home-carousel-mobile' ); ?>"
                     style="transition: all <?php echo $transition_speed; ?>ms ease-in-out"></div>
            <?php
            $counter++;
        endwhile;

    }

    echo ob_get_clean();

}