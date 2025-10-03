<?php
/**
 * Cart totals
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-totals.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 2.3.6
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="aypq-order-totals cart_totals <?php echo ( WC()->customer->has_calculated_shipping() ) ? 'calculated_shipping' : ''; ?>">

	<?php do_action( 'woocommerce_before_cart_totals' ); ?>

	<h2><?php echo esc_html_x( 'Order', 'Order noun', THEME_DOMAIN ); ?></h2>

    <div class="aypq-order-totals__items">

        <div class="aypq-order-totals__item">
            <h3 class="aypq-order-totals__label"><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></h3>
            <span class="aypq-order-totals__amount"><?php echo WC()->cart->get_cart_subtotal(); ?></span>
        </div>

        <?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
            <?php 
                $amount = WC()->cart->get_coupon_discount_amount( $coupon->get_code(), WC()->cart->display_cart_ex_tax ); 
                $has_discount = !$coupon->get_free_shipping() && !empty( $amount );
            ?>
            <div class="aypq-order-totals__item">
                <h3 class="aypq-order-totals__label">
                    <?php esc_html_e( 'Coupon code', 'woocommerce' ) ?>
                    <span class="aypq-order-totals__coupon-code"><?php echo $coupon->get_code(); ?></span>
                </h3>
                <span class="aypq-order-totals__amount<?php echo $has_discount ? ' aypq-order-totals__amount--discount' : ''; ?>">
                    <?php wc_cart_totals_coupon_html( $coupon ); ?>
                </span>
            </div>
        <?php endforeach; ?>

        <div class="aypq-order-totals__item">
            <p class="aypq-order-totals__message"><?php esc_html_e( 'Taxes and shipping costs will be calculated at checkout.', THEME_DOMAIN ); ?></p>
        </div>
        <?php /*
        <div class="aypq-order-totals__item aypq-order-totals__item--total">
            <h3 class="aypq-order-totals__label aypq-order-totals__label--big"><?php esc_html_e( 'Total', 'woocommerce' ); ?></h3>
            <span class="aypq-order-totals__amount aypq-order-totals__amount--big"><?php wc_cart_totals_order_total_html(); ?></span>
        </div>
        */ ?>

    </div>

	<div class="wc-proceed-to-checkout">
		<?php do_action( 'woocommerce_proceed_to_checkout' ); ?>
	</div>

	<?php do_action( 'woocommerce_after_cart_totals' ); ?>

</div>
