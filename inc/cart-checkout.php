<?php
/**
 * Shared cart/checkout presentation helpers.
 *
 * The layout itself lives in the WooCommerce template overrides under
 * `woocommerce/cart/` and `woocommerce/checkout/`. This file only provides the
 * Electronics-3 title strip, the submit block and small option filters.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Page title strip + checkout steps
 * ---------------------------------------------------------------------- */

/**
 * The three labels used by the demo step bar.
 *
 * @param string $active Active step key.
 * @return array
 */
function inergix_wc_step_items( $active = 'cart' ) {
	$items = array(
		'cart'     => array(
			'label'  => __( 'Panier', 'inergix' ),
			'url'    => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/panier/' ),
			'active' => 'cart' === $active,
		),
		'checkout' => array(
			'label'  => __( 'Commande', 'inergix' ),
			'url'    => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/commande/' ),
			'active' => 'checkout' === $active,
		),
		'complete' => array(
			'label'  => __( 'Commande terminée', 'inergix' ),
			'url'    => '',
			'active' => 'complete' === $active,
		),
	);

	return $items;
}

/**
 * Render the full-width, navy title strip and the centred step bar.
 *
 * @param string $active Active step: cart, checkout or complete.
 */
function inergix_wc_titlebar( $active = 'cart' ) {
	$items = inergix_wc_step_items( $active );
	$title = isset( $items[ $active ]['label'] ) ? $items[ $active ]['label'] : __( 'Panier', 'inergix' );
	?>
	<div class="ix-wc-titlebar">
		<div class="ix-wc-titlebar-inner">
			<h1 class="ix-wc-page-title"><?php echo esc_html( $title ); ?></h1>
			<ul class="ix-checkout-steps">
				<?php foreach ( $items as $key => $item ) : ?>
					<li class="ix-step ix-step--<?php echo esc_attr( $key ); ?> <?php echo $item['active'] ? 'is-active' : 'is-inactive'; ?>">
						<?php if ( '' !== $item['url'] && ! $item['active'] ) : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>"><span><?php echo esc_html( $item['label'] ); ?></span></a>
						<?php else : ?>
							<span><?php echo esc_html( $item['label'] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<?php
}

/**
 * The demo has its own dark title strip, so Astra's page title is redundant.
 *
 * @param bool $enabled Whether Astra currently shows the title.
 * @return bool
 */
function inergix_wc_hide_astra_title( $enabled ) {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) ) {
		return false;
	}

	return $enabled;
}
add_filter( 'astra_the_title_enabled', 'inergix_wc_hide_astra_title', 20 );

/* -------------------------------------------------------------------------
 * Cart options
 * ---------------------------------------------------------------------- */

/**
 * Coupons are not offered on this store, so no coupon UI or coupon notice is
 * ever rendered.
 *
 * @param bool $enabled Whether coupons are enabled.
 * @return bool
 */
function inergix_wc_disable_coupons( $enabled ) {
	return false;
}
add_filter( 'woocommerce_coupons_enabled', 'inergix_wc_disable_coupons', 20 );

/**
 * Safety net: the cart override no longer calls `woocommerce_before_cart`,
 * but unhooking core notices here prevents any other template from printing
 * them on the cart page.
 */
function inergix_wc_remove_cart_notices() {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		remove_action( 'woocommerce_before_cart', 'woocommerce_output_all_notices', 10 );
		remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
	}
}
add_action( 'template_redirect', 'inergix_wc_remove_cart_notices', 20 );

/* -------------------------------------------------------------------------
 * Checkout options
 * ---------------------------------------------------------------------- */

/**
 * Delivery is confirmed by phone after the order, so no shipping address is
 * collected or validated at checkout. The free-shipping rate stays selected
 * internally so the classic checkout can still be completed.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function inergix_wc_checkout_fields( $fields ) {
	unset( $fields['shipping'] );

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'inergix_wc_checkout_fields', 20 );

/**
 * Render the terms checkbox and the place-order button at the bottom of the
 * order card. Kept in one helper so the nonce field name can never drift from
 * WooCommerce's `process_checkout()` expectation.
 */
function inergix_wc_place_order() {
	$text  = apply_filters( 'woocommerce_order_button_text', __( 'Place order', 'woocommerce' ) );
	$class = 'button alt';

	if ( function_exists( 'wc_wp_theme_get_element_class_name' ) && wc_wp_theme_get_element_class_name( 'button' ) ) {
		$class .= ' ' . wc_wp_theme_get_element_class_name( 'button' );
	}

	echo '<div class="form-row place-order ix-place-order">';

	wc_get_template( 'checkout/terms.php' );
	do_action( 'woocommerce_review_order_before_submit' );

	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core button markup.
	echo apply_filters(
		'woocommerce_order_button_html',
		'<button type="submit" class="' . esc_attr( $class ) . '" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr( $text ) . '" data-value="' . esc_attr( $text ) . '">' . esc_html( $text ) . '</button>'
	);

	do_action( 'woocommerce_review_order_after_submit' );
	wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' );

	echo '</div>';
}

/* -------------------------------------------------------------------------
 * Order confirmation
 * ---------------------------------------------------------------------- */

/**
 * The stock "Thank you. Your order has been received." notice is replaced by
 * the custom confirmation hero in `woocommerce/checkout/thankyou.php`.
 * The filter is a safety net for any other core template that might render it.
 *
 * @param string $message Default message.
 * @return string
 */
function inergix_wc_order_received_text( $message ) {
	return '';
}
add_filter( 'woocommerce_thankyou_order_received_text', 'inergix_wc_order_received_text', 20 );
