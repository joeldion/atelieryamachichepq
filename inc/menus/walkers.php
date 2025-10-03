<?php 
/*
 * Walker menu
 */

// Main menu
class THEME_Walker_Main_Menu extends Walker_Nav_Menu {

    function start_lvl( &$output, $depth = 0, $args = [] ) {

        $indent  = str_repeat( "\t", $depth );
        $classes = ($depth > 1) ? 'sub-menu sub-menu--depth-' . $depth : 'sub-menu';
        $output .= "\n$indent<ul class=\"$classes\">\n";
    
    }

    function start_el( &$output, $item, $depth = 0, $args = [], $id = 0 ) {

        $indent = ($depth) ? str_repeat( "\t", $depth ) : '';
        $has_children = !empty($args) ? $args->walker->has_children : '';
        $class_prefix = ( $depth > 0 ) ? 'sub-menu' : $args->menu_class;

        $classes = $class_prefix . '__item';

        $id = esc_attr( apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args ) );

        $output .= $indent . '<li id="' . $id . '" class="' . $classes . '">';

        $link_attributes  = !empty( $item->attr_title ) ? 'title="' . $item->attr_title . '"' : '';
        $link_attributes .= !empty( $item->target ) ? 'target="' . $item->target . '"' : '';
        $link_attributes .= !empty( $item->xfn ) ? 'rel="' . $item->xfn . '"' : '';
        $link_attributes .= !empty( $item->url ) ? 'href="' . $item->url . '"' : '';
        
        $link_classes = $class_prefix . '__link';
        $link_classes .= ( $has_children ) ? ' menu-toggler' : '';

        $menu_items  = $args->before;
        $menu_items .= '<a class="' . $link_classes . '"' . $link_attributes . '>';
        $menu_items .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
        $menu_items .= '</a>';
        $menu_items .= $args->after;

        $output .= apply_filters( 'walker_nav_menu_start_el', $menu_items, $item, $depth, $args );

    }

    function end_el( &$output, $data_object, $depth = 0, $args = [] ) {

        $output .= '</li>';

    }

    function end_lvl( &$output, $depth = 0, $args = [] ) {

        $output .= '</ul>';

    }

}

// Side menu
class THEME_Walker_Side_Menu extends Walker_Nav_Menu {

    function start_lvl( &$output, $depth = 0, $args = [] ) {

        $indent  = str_repeat( "\t", $depth );
        $output .= "\n$indent<ul class=\"sidebar-menu__list\">\n";
    
    }

    function start_el( &$output, $item, $depth = 0, $args = [], $id = 0 ) {

        $indent = ($depth) ? str_repeat( "\t", $depth ) : '';
        $classes = 'sidebar-menu__item';

        $id = esc_attr( apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args ) );

        $output .= $indent . '<li id="' . $id . '" class="' . $classes . '">';

        $link_attributes  = !empty( $item->attr_title ) ? 'title="' . $item->attr_title . '"' : '';
        $link_attributes .= !empty( $item->target ) ? 'target="' . $item->target . '"' : '';
        $link_attributes .= !empty( $item->xfn ) ? 'rel="' . $item->xfn . '"' : '';
        $link_attributes .= !empty( $item->url ) ? 'href="' . $item->url . '"' : '';
        
        $link_classes  = 'sidebar-menu__link';
        $link_classes .= ( $item->current ) ? ' sidebar-menu__link--current' : '';

        $menu_items  = $args->before;
        $menu_items .= '<a class="' . $link_classes . '"' . $link_attributes . '>';
        $menu_items .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
        $menu_items .= '</a>';
        $menu_items .= $args->after;

        $output .= apply_filters( 'walker_nav_menu_start_el', $menu_items, $item, $depth, $args );

    }

    function end_el( &$output, $data_object, $depth = 0, $args = [] ) {

        $output .= '</li>';

    }

    function end_lvl( &$output, $depth = 0, $args = [] ) {

        $output .= '</ul>';

    }

}

// Footer menu
class THEME_Walker_Footer_Menu extends Walker_Nav_Menu {

    function start_lvl( &$output, $depth = 0, $args = [] ) {
        $indent  = str_repeat( "\t", $depth );
        $output .= "\n$indent<ul class=\"aypq-footer-menu__list\">\n";
    }

    function start_el( &$output, $item, $depth = 0, $args = [], $id = 0 ) {
        $indent = ($depth) ? str_repeat( "\t", $depth ) : '';
        $classes = 'aypq-footer-menu__item' . ($depth > 0 ? ' aypq-footer-menu__item--sub' : '');

        $id = esc_attr( apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args ) );

        $output .= $indent . '<li id="' . $id . '" class="' . $classes . '">';

        $link_attributes  = '';
        $link_attributes .= !empty( $item->attr_title ) ? ' title="' . esc_attr( $item->attr_title ) . '"' : '';
        $link_attributes .= !empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
        $link_attributes .= !empty( $item->xfn ) ? ' rel="' . esc_attr( $item->xfn ) . '"' : '';
        $link_attributes .= !empty( $item->url ) ? ' href="' . esc_url( $item->url ) . '"' : '';

        $link_classes  = 'aypq-footer-menu__link';
        $link_classes .= ( $item->current || $item->current_item_ancestor ) ? ' aypq-footer-menu__link--current' : '';

        $menu_items  = $args->before ?? '';
        $menu_items .= '<a class="' . $link_classes . '"' . $link_attributes . '>';
        $menu_items .= ($args->link_before ?? '') . apply_filters( 'the_title', $item->title, $item->ID ) . ($args->link_after ?? '');
        $menu_items .= '</a>';
        $menu_items .= $args->after ?? '';

        $output .= apply_filters( 'walker_nav_menu_start_el', $menu_items, $item, $depth, $args );
    }

    function end_el( &$output, $data_object, $depth = 0, $args = [] ) {
        $output .= '</li>';
    }

    function end_lvl( &$output, $depth = 0, $args = [] ) {
        $output .= '</ul>';
    }
}


// Legal menu
class THEME_Walker_Legal_Menu extends Walker_Nav_Menu {

    function start_lvl( &$output, $depth = 0, $args = [] ) {
        $indent  = str_repeat( "\t", $depth );
        $output .= "\n$indent<ul class=\"aypq-legal-menu__list\">\n";
    }

    function start_el( &$output, $item, $depth = 0, $args = [], $id = 0 ) {
        $indent = ($depth) ? str_repeat( "\t", $depth ) : '';
        $classes = 'aypq-legal-menu__item' . ($depth > 0 ? ' aypq-legal-menu__item--sub' : '');

        $id = esc_attr( apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args ) );

        $output .= $indent . '<li id="' . $id . '" class="' . $classes . '">';

        $link_attributes  = '';
        $link_attributes .= !empty( $item->attr_title ) ? ' title="' . esc_attr( $item->attr_title ) . '"' : '';
        $link_attributes .= !empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
        $link_attributes .= !empty( $item->xfn ) ? ' rel="' . esc_attr( $item->xfn ) . '"' : '';
        $link_attributes .= !empty( $item->url ) ? ' href="' . esc_url( $item->url ) . '"' : '';

        $link_classes  = 'aypq-legal-menu__link';
        $link_classes .= ( $item->current || $item->current_item_ancestor ) ? ' aypq-legal-menu__link--current' : '';

        $menu_items  = $args->before ?? '';
        $menu_items .= '<a class="' . $link_classes . '"' . $link_attributes . '>';
        $menu_items .= ($args->link_before ?? '') . apply_filters( 'the_title', $item->title, $item->ID ) . ($args->link_after ?? '');
        $menu_items .= '</a>';
        $menu_items .= $args->after ?? '';

        $output .= apply_filters( 'walker_nav_menu_start_el', $menu_items, $item, $depth, $args );
    }

    function end_el( &$output, $data_object, $depth = 0, $args = [] ) {
        $output .= '</li>';
    }

    function end_lvl( &$output, $depth = 0, $args = [] ) {
        $output .= '</ul>';
    }
}