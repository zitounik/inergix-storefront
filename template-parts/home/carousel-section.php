<?php
/**
 * Homepage product carousel section.
 *
 * @package Inergix
 */

$args = wp_parse_args(
	$args ?? array(),
	array(
		'id'       => 'ix-carousel',
		'title'    => '',
		'products' => array(),
		'button'   => 'Tous les produits',
		'url'      => ix_shop_url(),
		'class'    => '',
	)
);
?>
<section class="ix-section ix-carousel-section <?php echo esc_attr( $args['class'] ); ?>" id="<?php echo esc_attr( $args['id'] ); ?>">
	<div class="ix-sec-head">
		<h2 class="ix-sec-title"><?php echo wp_kses_post( $args['title'] ); ?></h2>
		<div class="ix-sec-head-action">
			<a class="ix-btn ix-btn--soft" href="<?php echo esc_url( $args['url'] ); ?>"><?php echo esc_html( $args['button'] ); ?></a>
		</div>
	</div>

	<div class="ix-carousel" data-carousel>
		<div class="ix-carousel-track">
			<?php foreach ( $args['products'] as $product ) : ?>
				<div class="ix-carousel-slide">
					<?php ix_product_card( $product ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
