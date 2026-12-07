<?php
/**
 * WooCommerce dispatcher.
 *
 * WooCommerce looks for this file first (both for product archives and single
 * products), which lets the theme render the whole storefront with its own
 * templates while Astra keeps handling carts, checkouts and accounts.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div id="primary" class="ix-store-primary">
	<main id="main" class="ix-store-main">
		<?php
		if ( is_singular( 'product' ) ) {
			wc_get_template( 'single-product.php' );
		} else {
			wc_get_template( 'archive-product.php' );
		}
		?>
	</main>
</div>
<?php
get_footer();
