<?php
/*
 * Theme custom WooCommerce functions
 */

/*
 * Add custom WC classes
 */
function aypq_custom_woocommerce_body_class( $classes ) {
    if ( in_array( 'woocommerce', $classes ) ) {
        $classes[] = 'aypq-woocommerce';
    }
    if ( is_cart() ) {
        $classes[] = 'aypq-woocommerce-cart';
    }
    return $classes;
}
add_filter( 'body_class', 'aypq_custom_woocommerce_body_class' );

// function aypq_replace_default_product_class( $classes ) {
//     $classes = str_replace('product', 'aypq-product', $classes);
//     return $classes;
// }
// add_filter( 'woocommerce_post_class', 'aypq_replace_default_product_class', 10, 2 );


/**
 * Product title in the loop
 */
function woocommerce_template_loop_product_title() {
    echo '<h3 class="' . esc_attr( apply_filters( 'woocommerce_product_loop_title_classes', 'woocommerce-loop-product__title' ) ) . '">' . get_the_title() . '</h3>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/*
 * Sale price
 */
function aypq_override_wc_format_sale_price( $price, $regular_price, $sale_price ) {

    $formatted_regular_price = is_numeric( $regular_price ) ? wc_price( $regular_price ) : $regular_price;
    $formatted_sale_price    = is_numeric( $sale_price ) ? wc_price( $sale_price ) : $sale_price;

    // Replace the del and ins elements with .aypq-price__regular and .aypq-price__sale span elements
    $price = '<span class="aypq-price__regular">' . $formatted_regular_price . '</span>';
    $price .= '<span class="screen-reader-text">';
    $price .= esc_html( sprintf( __( 'Original price was: %s.', 'woocommerce' ), wp_strip_all_tags( $formatted_regular_price ) ) );
    $price .= '</span>';
    $price .= '<span class="aypq-price__sale">' . $formatted_sale_price . '</span>';
    $price .= '<span class="screen-reader-text">';
    $price .= esc_html( sprintf( __( 'Current price is: %s.', 'woocommerce' ), wp_strip_all_tags( $formatted_sale_price ) ) );
    $price .= '</span>';

    return $price;

}
add_filter( 'woocommerce_format_sale_price', 'aypq_override_wc_format_sale_price', 10, 3 );

/*
 * Product sorting options
 */
function woocommerce_catalog_ordering() {
    if ( ! wc_get_loop_prop( 'is_paginated' ) || ! woocommerce_products_will_display() ) {
        return;
    }
    $show_default_orderby    = 'menu_order' === apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', 'menu_order' ) );
    $catalog_orderby_options = apply_filters(
        'woocommerce_catalog_orderby',
        array(
            'menu_order'      => esc_html__( 'Alphabetical, A to Z', 'aypq' ),
            'menu_order-desc' => esc_html__( 'Alphabetical, Z to A', 'aypq' ),
            'price'           => esc_html__( 'Price: low to high', 'aypq' ),
            'price-desc'      => esc_html__( 'Price: high to low', 'aypq' ),
        )
    );

    $default_orderby = wc_get_loop_prop( 'is_search' ) ? 'relevance' : apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', '' ) );
    // phpcs:disable WordPress.Security.NonceVerification.Recommended
    $orderby = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : $default_orderby;
    // phpcs:enable WordPress.Security.NonceVerification.Recommended

    if ( wc_get_loop_prop( 'is_search' ) ) {
        $catalog_orderby_options = array_merge( array( 'relevance' => __( 'Relevance', 'woocommerce' ) ), $catalog_orderby_options );

        unset( $catalog_orderby_options['menu_order'] );
    }

    if ( ! $show_default_orderby ) {
        unset( $catalog_orderby_options['menu_order'] );
    }

    if ( ! wc_review_ratings_enabled() ) {
        unset( $catalog_orderby_options['rating'] );
    }

    if ( ! array_key_exists( $orderby, $catalog_orderby_options ) ) {
        $orderby = current( array_keys( $catalog_orderby_options ) );
    }

    wc_get_template(
        'loop/orderby.php',
        array(
            'catalog_orderby_options' => $catalog_orderby_options,
            'orderby'                 => $orderby,
            'show_default_orderby'    => $show_default_orderby,
        )
    );
}

/*
 * Get the product thumbnail for the loop
 */
function woocommerce_template_loop_product_thumbnail() {

    $image_id = get_post_thumbnail_id( get_the_ID() );
    if ( $image_id ) {
        $src = wp_get_attachment_image_url( $image_id, 'aypq-product-loop' );
        $srcset = aypq_get_image_srcset( $image_id, 'aypq-product-loop' );
    } else {
        $src = wp_upload_dir()['baseurl'] . '/woocommerce-placeholder.png';
        $srcset = '';
    }
    ?>
    <img width="500" 
         height="500" 
         src="<?php echo $src; ?>" 
         alt="<?php the_title(); ?>" 
         class="aypq-product__thumbnail" 
         srcset="<?php echo $srcset; ?>">
    <?php

}

/*
 * Change number of products per page
 */
function aypq_products_per_page() {
    return 30;
}
add_filter( 'loop_shop_per_page', 'aypq_products_per_page' );

/*
 * Add custom product class
 */
function aypq_product_classes( $classes ) {
    $classes[] = 'aypq-product';
    if ( !is_product() ) $classes[] = 'aypq-product--loop hidden';
    return $classes;
}
add_filter( 'woocommerce_post_class', 'aypq_product_classes' );

/*
 * Add custom product info
 */
function aypq_single_product_info() {
    get_template_part( 'template-parts/content', 'single-product-info' );
}

/*
 * Add custom product details
 */
function aypq_single_product_details() {
    get_template_part( 'template-parts/content', 'single-product-details' );
}

/*
 * Add custom product cart
 */
function aypq_single_product_cart() {
    get_template_part( 'template-parts/content', 'single-product-cart' );
}

/*
 * Add custom product share
 */
function aypq_single_product_share() {
    get_template_part( 'template-parts/content', 'single-product-share' );
}

/*
 * Add custom add to cart message
 */
function aypq_add_to_cart_message( $message ) {
    $button_classes = 'woocommerce-message__button aypq-button aypq-button--s';
    $message = str_replace( 'class="button wc-forward', 'class="' . $button_classes, $message );
    // Replace double quotes for french quotes
    if ( THEME_LANG_IS_FR ) {
        $message = str_replace( [ '&ldquo;', '&rdquo;' ], [ '&laquo;&nbsp;', '&nbsp;&raquo;' ], $message );
    }
    return $message;
}
add_filter('wc_add_to_cart_message', 'aypq_add_to_cart_message', 10, 2);

/*
 * Add cart product thumbnail class
 */
function aypq_cart_item_thumbnail_class($thumbnail, $cart_item, $cart_item_key) {
    $thumbnail = str_replace('<img', '<img class="aypq-cart-form__product-thumbnail"', $thumbnail);
    return $thumbnail;
}
add_filter('woocommerce_cart_item_thumbnail', 'aypq_cart_item_thumbnail_class', 10, 3);

function aypq_get_product_quantity_input( $args ) {

    ob_start();
    ?>
    <div class="aypq-number-input">
        <a href="#" class="aypq-number-input__modifier aypq-number-input__modifier--subtract" data-action="subtract" data-input="<?php esc_attr_e( $args['input_id'] ); ?>"></a>
        <input type="text" 
            id="<?php esc_attr_e( $args['input_id'] ); ?>" 
            class="input-text qty text" 
            name="<?php esc_html_e( $args['input_name'] ); ?>" 
            value="<?php esc_attr_e( $args['input_value'] ); ?>" 
            aria-label="Quantité de produits" 
            min="<?php esc_attr_e( $args['min_value'] ); ?>" 
            max="<?php esc_attr_e( $args['max_value'] ); ?>" 
            inputmode="numeric" 
            autocomplete="off">
        <a href="#" class="aypq-number-input__modifier aypq-number-input__modifier--add" data-action="add" data-input="<?php esc_attr_e( $args['input_id'] ); ?>"></a>
    </div>
    <?php
    echo ob_get_clean();

}

/*
 * Apply coupon on cart update
 */
function aypq_apply_coupon_on_update_cart() {
    if ( ! empty( $_POST['coupon_code'] ) ) {
        WC()->cart->apply_coupon( $_POST['coupon_code'] );
    }
}
add_action( 'woocommerce_update_cart_action_cart_updated', 'aypq_apply_coupon_on_update_cart' );

/*
 * Save customer note
 */
function aypq_save_customer_note( $order_id ) {
    if ( !empty( $_POST['aypq-customer-note'] ) ) {
        update_post_meta( $order_id, '_customer_note', sanitize_text_field( $_POST['aypq-customer-note'] ) );
    }
}
add_action( 'woocommerce_checkout_update_order_meta', 'aypq_save_customer_note' );

/*
 * Remove shipping method label
 */
function aypq_remove_shipping_method_label( $label, $method ) {
    $label = str_replace( $method->get_label() . ':', '', $label );
    return $label;
}
add_filter( 'woocommerce_cart_shipping_method_full_label', 'aypq_remove_shipping_method_label', 10, 2 );


// 'woocommerce_form_field' function override
/**
 * Outputs a checkout/address form field.
 *
 * @param string $key Key.
 * @param mixed  $args Arguments.
 * @param string $value (default: null).
 * @return string
 */
function woocommerce_form_field( $key, $args, $value = null ) {
    $defaults = array(
        'type'              => 'text',
        'label'             => '',
        'description'       => '',
        'placeholder'       => '',
        'maxlength'         => false,
        'minlength'         => false,
        'required'          => false,
        'autocomplete'      => false,
        'id'                => $key,
        'class'             => array(),
        'label_class'       => array(),
        'input_class'       => array(),
        'return'            => false,
        'options'           => array(),
        'custom_attributes' => array(),
        'validate'          => array(),
        'default'           => '',
        'autofocus'         => '',
        'priority'          => '',
        'unchecked_value'   => null,
        'checked_value'     => '1',
    );

    $args = wp_parse_args( $args, $defaults );
    $args = apply_filters( 'woocommerce_form_field_args', $args, $key, $value );

    if ( is_string( $args['class'] ) ) {
        $args['class'] = array( $args['class'] );
    }

    if ( $args['required'] ) {
        // hidden inputs are the only kind of inputs that don't need an `aria-required` attribute.
        // checkboxes apply the `custom_attributes` to the label - we need to apply the attribute on the input itself, instead.
        if ( ! in_array( $args['type'], array( 'hidden', 'checkbox' ), true ) ) {
            $args['custom_attributes']['aria-required'] = 'true';
        }

        $args['class'][] = 'validate-required';
        $required        = '&nbsp;<abbr class="required" title="' . esc_attr__( 'required', 'woocommerce' ) . '">*</abbr>';
    } else {
        $required = '&nbsp;<span class="optional">(' . esc_html__( 'optional', 'woocommerce' ) . ')</span>';
    }

    if ( is_string( $args['label_class'] ) ) {
        $args['label_class'] = array( $args['label_class'] );
    }

    if ( is_null( $value ) ) {
        $value = $args['default'];
    }

    // Custom attribute handling.
    $custom_attributes         = array();
    $args['custom_attributes'] = array_filter( (array) $args['custom_attributes'], 'strlen' );

    if ( $args['maxlength'] ) {
        $args['custom_attributes']['maxlength'] = absint( $args['maxlength'] );
    }

    if ( $args['minlength'] ) {
        $args['custom_attributes']['minlength'] = absint( $args['minlength'] );
    }

    if ( ! empty( $args['autocomplete'] ) ) {
        $args['custom_attributes']['autocomplete'] = $args['autocomplete'];
    }

    if ( true === $args['autofocus'] ) {
        $args['custom_attributes']['autofocus'] = 'autofocus';
    }

    if ( $args['description'] ) {
        $args['custom_attributes']['aria-describedby'] = $args['id'] . '-description';
    }

    if ( ! empty( $args['custom_attributes'] ) && is_array( $args['custom_attributes'] ) ) {
        foreach ( $args['custom_attributes'] as $attribute => $attribute_value ) {
            $custom_attributes[] = esc_attr( $attribute ) . '="' . esc_attr( $attribute_value ) . '"';
        }
    }

    if ( ! empty( $args['validate'] ) ) {
        foreach ( $args['validate'] as $validate ) {
            $args['class'][] = 'validate-' . $validate;
        }
    }

    $field           = '';
    $label_id        = $args['id'];
    $sort            = $args['priority'] ? $args['priority'] : '';
    $field_container = '<p class="form-row %1$s" id="%2$s" data-priority="' . esc_attr( $sort ) . '">%3$s</p>';

    switch ( $args['type'] ) {
        case 'country':
            $countries = 'shipping_country' === $key ? WC()->countries->get_shipping_countries() : WC()->countries->get_allowed_countries();

            if ( 1 === count( $countries ) ) {

                $field .= '<strong>' . current( array_values( $countries ) ) . '</strong>';

                $field .= '<input type="hidden" name="' . esc_attr( $key ) . '" id="' . esc_attr( $args['id'] ) . '" value="' . current( array_keys( $countries ) ) . '" ' . implode( ' ', $custom_attributes ) . ' class="country_to_state" readonly="readonly" />';

            } else {
                $data_label = ! empty( $args['label'] ) ? 'data-label="' . esc_attr( $args['label'] ) . '"' : '';

                $field = '<select name="' . esc_attr( $key ) . '" id="' . esc_attr( $args['id'] ) . '" class="country_to_state country_select ' . esc_attr( implode( ' ', $args['input_class'] ) ) . '" ' . implode( ' ', $custom_attributes ) . ' data-placeholder="' . esc_attr( $args['placeholder'] ? $args['placeholder'] : esc_attr__( 'Select a country / region&hellip;', 'woocommerce' ) ) . '" ' . $data_label . '><option value="">' . esc_html__( 'Select a country / region&hellip;', 'woocommerce' ) . '</option>';

                foreach ( $countries as $ckey => $cvalue ) {
                    $field .= '<option value="' . esc_attr( $ckey ) . '" ' . selected( $value, $ckey, false ) . '>' . esc_html( $cvalue ) . '</option>';
                }

                $field .= '</select>';

                $field .= '<noscript><button type="submit" name="woocommerce_checkout_update_totals" value="' . esc_attr__( 'Update country / region', 'woocommerce' ) . '">' . esc_html__( 'Update country / region', 'woocommerce' ) . '</button></noscript>';

            }

            break;
        case 'state':
            /* Get country this state field is representing */
            $for_country = isset( $args['country'] ) ? $args['country'] : WC()->checkout->get_value( 'billing_state' === $key ? 'billing_country' : 'shipping_country' );
            $states      = WC()->countries->get_states( $for_country );

            if ( is_array( $states ) && empty( $states ) ) {

                $field_container = '<p class="form-row %1$s" id="%2$s" style="display: none">%3$s</p>';

                $field .= '<input type="hidden" class="hidden" name="' . esc_attr( $key ) . '" id="' . esc_attr( $args['id'] ) . '" value="" ' . implode( ' ', $custom_attributes ) . ' placeholder="' . esc_attr( $args['placeholder'] ) . '" readonly="readonly" data-input-classes="' . esc_attr( implode( ' ', $args['input_class'] ) ) . '"/>';

            } elseif ( ! is_null( $for_country ) && is_array( $states ) ) {
                $data_label = ! empty( $args['label'] ) ? 'data-label="' . esc_attr( $args['label'] ) . '"' : '';

                $field .= '<select name="' . esc_attr( $key ) . '" id="' . esc_attr( $args['id'] ) . '" class="state_select ' . esc_attr( implode( ' ', $args['input_class'] ) ) . '" ' . implode( ' ', $custom_attributes ) . ' data-placeholder="' . esc_attr( $args['placeholder'] ? $args['placeholder'] : esc_html__( 'Select an option&hellip;', 'woocommerce' ) ) . '"  data-input-classes="' . esc_attr( implode( ' ', $args['input_class'] ) ) . '" ' . $data_label . '>
                    <option value="">' . esc_html__( 'Select an option&hellip;', 'woocommerce' ) . '</option>';

                foreach ( $states as $ckey => $cvalue ) {
                    $field .= '<option value="' . esc_attr( $ckey ) . '" ' . selected( $value, $ckey, false ) . '>' . esc_html( $cvalue ) . '</option>';
                }

                $field .= '</select>';

            } else {

                $field .= '<input type="text" class="input-text ' . esc_attr( implode( ' ', $args['input_class'] ) ) . '" value="' . esc_attr( $value ) . '"  placeholder="' . esc_attr( $args['placeholder'] ) . '" name="' . esc_attr( $key ) . '" id="' . esc_attr( $args['id'] ) . '" ' . implode( ' ', $custom_attributes ) . ' data-input-classes="' . esc_attr( implode( ' ', $args['input_class'] ) ) . '"/>';

            }

            break;
        case 'textarea':
            $field .= '<textarea name="' . esc_attr( $key ) . '" class="aypq-textarea ' . esc_attr( implode( ' ', $args['input_class'] ) ) . '" id="' . esc_attr( $args['id'] ) . '" placeholder="' . esc_attr( $args['placeholder'] ) . '" ' . ( empty( $args['custom_attributes']['rows'] ) ? ' rows="2"' : '' ) . ( empty( $args['custom_attributes']['cols'] ) ? ' cols="5"' : '' ) . implode( ' ', $custom_attributes ) . '>' . esc_textarea( $value ) . '</textarea>';

            break;
        case 'checkbox':
            $field = '<label class="checkbox ' . esc_attr( implode( ' ', $args['label_class'] ) ) . '" ' . implode( ' ', $custom_attributes ) . '>';

            // Output a hidden field so a value is POSTed if the box is not checked.
            if ( ! is_null( $args['unchecked_value'] ) ) {
                $field .= sprintf( '<input type="hidden" name="%1$s" value="%2$s" />', esc_attr( $key ), esc_attr( $args['unchecked_value'] ) );
            }

            $field .= sprintf(
                '<input type="checkbox" name="%1$s" id="%2$s" value="%3$s" class="%4$s" %5$s%6$s /> %7$s',
                esc_attr( $key ),
                esc_attr( $args['id'] ),
                esc_attr( $args['checked_value'] ),
                esc_attr( 'input-checkbox ' . implode( ' ', $args['input_class'] ) ),
                checked( $value, $args['checked_value'], false ),
                $args['required'] ? ' aria-required="true"' : '',
                wp_kses_post( $args['label'] )
            );

            $field .= $required . '</label>';

            break;
        case 'text':
        case 'password':
        case 'datetime':
        case 'datetime-local':
        case 'date':
        case 'month':
        case 'time':
        case 'week':
        case 'number':
        case 'email':
        case 'url':
        case 'tel':
            $field .= '<input type="' . esc_attr( $args['type'] ) . '" class="' . esc_attr( implode( ' ', $args['input_class'] ) ) . '" name="' . esc_attr( $key ) . '" id="' . esc_attr( $args['id'] ) . '" placeholder="' . esc_attr( $args['placeholder'] ) . '"  value="' . esc_attr( $value ) . '" ' . implode( ' ', $custom_attributes ) . ' />';

            break;
        case 'hidden':
            $field .= '<input type="' . esc_attr( $args['type'] ) . '" class="input-hidden ' . esc_attr( implode( ' ', $args['input_class'] ) ) . '" name="' . esc_attr( $key ) . '" id="' . esc_attr( $args['id'] ) . '" value="' . esc_attr( $value ) . '" ' . implode( ' ', $custom_attributes ) . ' />';

            break;
        case 'select':
            $field   = '';
            $options = '';

            if ( ! empty( $args['options'] ) ) {
                foreach ( $args['options'] as $option_key => $option_text ) {
                    if ( '' === $option_key ) {
                        // If we have a blank option, select2 needs a placeholder.
                        if ( empty( $args['placeholder'] ) ) {
                            $args['placeholder'] = $option_text ? $option_text : __( 'Choose an option', 'woocommerce' );
                        }
                        $custom_attributes[] = 'data-allow_clear="true"';
                    }
                    $options .= '<option value="' . esc_attr( $option_key ) . '" ' . selected( $value, $option_key, false ) . '>' . esc_html( $option_text ) . '</option>';
                }

                $field .= '<select name="' . esc_attr( $key ) . '" id="' . esc_attr( $args['id'] ) . '" class="select ' . esc_attr( implode( ' ', $args['input_class'] ) ) . '" ' . implode( ' ', $custom_attributes ) . ' data-placeholder="' . esc_attr( $args['placeholder'] ) . '">
                        ' . $options . '
                    </select>';
            }

            break;
        case 'radio':
            $label_id .= '_' . current( array_keys( $args['options'] ) );

            if ( ! empty( $args['options'] ) ) {
                foreach ( $args['options'] as $option_key => $option_text ) {
                    $field .= '<input type="radio" class="input-radio ' . esc_attr( implode( ' ', $args['input_class'] ) ) . '" value="' . esc_attr( $option_key ) . '" name="' . esc_attr( $key ) . '" ' . implode( ' ', $custom_attributes ) . ' id="' . esc_attr( $args['id'] ) . '_' . esc_attr( $option_key ) . '"' . checked( $value, $option_key, false ) . ' />';
                    $field .= '<label for="' . esc_attr( $args['id'] ) . '_' . esc_attr( $option_key ) . '" class="radio ' . implode( ' ', $args['label_class'] ) . '">' . esc_html( $option_text ) . '</label>';
                }
            }

            break;
    }

    if ( ! empty( $field ) ) {
        $field_html = '';

        if ( $args['label'] && 'checkbox' !== $args['type'] ) {
            $field_html .= '<label for="' . esc_attr( $label_id ) . '" class="' . esc_attr( implode( ' ', $args['label_class'] ) ) . '">' . wp_kses_post( $args['label'] ) . $required . '</label>';
        }

        $field_wrapper_classes = 'woocommerce-input-wrapper';
        if ( in_array( $args['type'], [ 'country', 'state', 'text', 'email', 'tel', 'select' ] ) ) {
            $field_wrapper_classes .= ' aypq-input aypq-input--s aypq-input--full-width';
        }
        $field_html .= '<span class="' . esc_attr( $field_wrapper_classes ) . '">' . $field;

        if ( $args['description'] ) {
            $field_html .= '<span class="description" id="' . esc_attr( $args['id'] ) . '-description" aria-hidden="true">' . wp_kses_post( $args['description'] ) . '</span>';
        }

        $field_html .= '</span>';

        $container_class = esc_attr( implode( ' ', $args['class'] ) );
        $container_id    = esc_attr( $args['id'] ) . '_field';
        $field           = sprintf( $field_container, $container_class, $container_id, $field_html );
    }

    /**
     * Filter by type.
     */
    $field = apply_filters( 'woocommerce_form_field_' . $args['type'], $field, $key, $args, $value );

    /**
     * General filter on form fields.
     *
     * @since 3.4.0
     */
    $field = apply_filters( 'woocommerce_form_field', $field, $key, $args, $value );

    if ( $args['return'] ) {
        return $field;
    } else {
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo $field;
    }
}

// Add &nbsp; to price empty spaces
function aypq_wc_price_nbsp( $return, $price, $args, $unformatted_price, $original_price ) {
    return preg_replace_callback('/(?![^<]*>)(\s+)/', function($matches) {
        return str_replace(' ', '&nbsp;', $matches[0]);
    }, $return);
}
add_filter( 'wc_price', 'aypq_wc_price_nbsp', 10, 5 );

// Remove default WC cart quantity input
function aypq_remove_quantity_input( $args, $product ) {
    $args['input_value'] = 1; // Default to 1
    $args['min_value']   = 1; // Prevent changing quantity
    $args['max_value']   = 1; // Prevent changing quantity
    $args['type']        = 'hidden'; // Hide input
    return $args;
}
add_filter( 'woocommerce_quantity_input_args', 'aypq_remove_quantity_input', 10, 2 );

// Remove default WC add to cart button
function aypq_remove_variation_add_to_cart_button() {
    remove_action( 'woocommerce_single_variation', 'woocommerce_single_variation_add_to_cart_button', 20 );
}
add_action( 'wp', 'aypq_remove_variation_add_to_cart_button' );

/**
 * Display item meta data.
 *
 * @since  3.0.0
 * @param  WC_Order_Item $item Order Item.
 * @param  array         $args Arguments.
 * @return string|void
 */
function wc_display_item_meta( $item, $args = array() ) {
    $empty_space = THEME_LANG_IS_FR ? '&nbsp;' : '';
    $strings = array();
    $html    = '';
    $args    = wp_parse_args(
        $args,
        array(
            'before'       => '<ul class="wc-item-meta"><li>',
            'after'        => '</li></ul>',
            'separator'    => '</li><li>',
            'echo'         => true,
            'autop'        => false,
            'label_before' => '<span class="wc-item-meta-label">',
            'label_after'  => $empty_space . ':</span> ',
        )
    );

    foreach ( $item->get_all_formatted_meta_data() as $meta_id => $meta ) {
        $value     = $args['autop'] ? wp_kses_post( $meta->display_value ) : wp_kses_post( make_clickable( trim( $meta->display_value ) ) );
        $strings[] = $args['label_before'] . wp_kses_post( $meta->display_key ) . $args['label_after'] . $value;
    }

    if ( $strings ) {
        $html = $args['before'] . implode( $args['separator'], $strings ) . $args['after'];
    }

    $html = apply_filters( 'woocommerce_display_item_meta', $html, $item, $args );

    if ( $args['echo'] ) {
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo $html;
    } else {
        return $html;
    }
}

// Redirect customer to orders page
function aypq_redirect_after_customer_login( $redirect, $user ) {
    return wc_get_account_endpoint_url( 'orders' ); 
}
add_filter( 'woocommerce_login_redirect', 'aypq_redirect_after_customer_login', 10, 2 );

// Disable default WooCommerce Schema.org
add_filter('woocommerce_structured_data_enabled', '__return_false');

// Disable WooCommerce cart item removed notice
add_filter( 'woocommerce_cart_item_removed_notice_type', function( $notice_type, $cart_item_key ) {
    // Return false to prevent WooCommerce from adding the undo notice.
    return false;
}, 10, 2 );

// Disable Brands
add_action( 'init', function() {
    update_option( 'wc_feature_woocommerce_brands_enabled', 'no' );
} );
