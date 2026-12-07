<?php
/**
 * Partner brands carousel (Woodmart Electronics-3 markup, powered by Swiper).
 *
 * @package Inergix
 */
?>
<section class="ix-brands" aria-label="Marques partenaires">
	<div class="ix-brands-carousel">
		<div class="ix-brands-viewport" data-brands-carousel>
			<div class="ix-brands-track">
				<?php foreach ( ix_brands() as $brand ) : ?>
					<div class="ix-brands-slide">
						<div class="ix-brand-item">
							<img src="<?php echo esc_url( ix_theme_img( $brand['img'] ) ); ?>" alt="<?php echo esc_attr( $brand['name'] ); ?>" width="200" height="100" loading="lazy">
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<button type="button" class="ix-brands-arrow ix-brands-arrow--prev" aria-label="Marques précédentes">
			<span class="ix-brands-arrow-glyph" aria-hidden="true"></span>
		</button>
		<button type="button" class="ix-brands-arrow ix-brands-arrow--next" aria-label="Marques suivantes">
			<span class="ix-brands-arrow-glyph" aria-hidden="true"></span>
		</button>
	</div>
</section>
