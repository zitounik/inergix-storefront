<?php
/**
 * Homepage promo: reserved video slot + Inerboard screen grid.
 *
 * The editorial slot keeps the exact footprint of the former Inerboard banner
 * (see promo-video.php) and the side grid still contains only Inerboard
 * interactive screens. No random catalogue products are rendered.
 *
 * @package Inergix
 */

$args = wp_parse_args(
	$args ?? array(),
	array(
		'minis' => array(),
	)
);
?>
<section class="ix-promo">
	<div class="ix-promo-grid">
		<?php get_template_part( 'template-parts/home/promo-video' ); ?>

		<div class="ix-promo-side">
			<div class="ix-mini-grid">
				<?php foreach ( $args['minis'] as $mini ) : ?>
					<?php ix_mini_product( $mini, 'promo' ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
