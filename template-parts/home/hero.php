<?php
/**
 * Hero: category menu, slider and hot deals panel.
 *
 * @package Inergix
 */

$slides   = ix_hero_slides();
$hot_mini = array();

$ix_brand_url     = ix_page_url( 'inerboard', home_url( '/inerboard/' ) );
$ix_brand_product = ix_product_by_slug( 'inerboard-ifp98' );
$ix_brand_image   = $ix_brand_product ? (int) $ix_brand_product->get_image_id() : 0;
$ix_brand_name    = $ix_brand_product ? $ix_brand_product->get_name() : 'Inerboard IFP98';

foreach ( array( 'inerboard-ifp75', 'inerboard-ifp86' ) as $ix_mini_slug ) {
	$ix_mini_product = ix_product_by_slug( $ix_mini_slug );

	if ( ! $ix_mini_product ) {
		continue;
	}

	$ix_mini_item = ix_normalize_product( $ix_mini_product->get_id() );

	if ( $ix_mini_item ) {
		$hot_mini[] = $ix_mini_item;
	}
}

if ( empty( $hot_mini ) ) {
	$hot_mini = ix_products( 'informatique', 2 );
}
?>
<section class="ix-hero">
	<h1 class="ix-sr-only">INERGIX — Informatique, smartphones et multimédia au Maroc</h1>
	<div class="ix-hero-row">
		<div class="ix-hero-col ix-hero-col--left">
			<nav class="ix-cats" aria-label="Catégories de produits">
				<?php foreach ( ix_menu_categories() as $cat ) : ?>
					<a class="ix-cat" href="<?php echo esc_url( ix_cat_url( $cat['slug'] ) ); ?>">
						<?php echo ix_icon( $cat['icon'], 28 ); // phpcs:ignore ?>
						<span><?php echo esc_html( $cat['label'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		</div>

		<div class="ix-hero-col ix-hero-col--center">
			<div class="ix-slider">
				<div class="ix-slider-viewport" data-hero-slider>
					<div class="ix-slider-track">
						<?php foreach ( $slides as $index => $slide ) : ?>
							<?php if ( ! empty( $slide['art'] ) ) : ?>
								<?php
								/* Client slide: the supplied photo is the background;
								   the existing wording, link and CTA stay untouched. */
								$ix_art_alt = ! empty( $slide['alt'] ) ? $slide['alt'] : $slide['title'] . ' — ' . $slide['sub'];
								$ix_art_tone = ! empty( $slide['tone'] ) ? $slide['tone'] : 'light';
								?>
								<div class="ix-slide ix-slide--art ix-slide--art-<?php echo esc_attr( $ix_art_tone ); ?>" data-pagination-text="<?php echo esc_attr( $slide['label'] ); ?>">
									<a class="ix-slide-art" href="<?php echo esc_url( $slide['url'] ); ?>" aria-label="<?php echo esc_attr( $ix_art_alt ); ?>">
										<img src="<?php echo esc_url( ix_theme_img( $slide['img'] ) ); ?>" alt="<?php echo esc_attr( $ix_art_alt ); ?>" width="760" height="537" loading="lazy">
									</a>
									<div class="ix-slide-container ix-slide-container--art">
										<div class="ix-slide-inner">
											<h2 class="ix-slide-title"><?php echo esc_html( $slide['title'] ); ?></h2>
											<?php if ( ! empty( $slide['sub'] ) ) : ?>
												<p class="ix-slide-sub"><?php echo esc_html( $slide['sub'] ); ?></p>
											<?php endif; ?>
											<div class="ix-slide-btn-wrap">
												<a class="ix-slide-btn" href="<?php echo esc_url( $slide['url'] ); ?>"><?php echo esc_html( $slide['cta'] ); ?></a>
											</div>
										</div>
									</div>
								</div>
							<?php else : ?>
								<div class="ix-slide" data-pagination-text="<?php echo esc_attr( $slide['label'] ); ?>">
									<div class="ix-slide-bg">
										<img src="<?php echo esc_url( ix_theme_img( $slide['img'] ) ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>" width="760" height="539" loading="lazy">
									</div>
									<div class="ix-slide-container">
										<div class="ix-slide-inner">
											<h2 class="ix-slide-title"><?php echo esc_html( $slide['title'] ); ?></h2>
											<p class="ix-slide-sub"><?php echo esc_html( $slide['sub'] ); ?></p>
											<div class="ix-slide-btn-wrap">
												<a class="ix-slide-btn" href="<?php echo esc_url( $slide['url'] ); ?>"><?php echo esc_html( $slide['cta'] ); ?></a>
											</div>
										</div>
									</div>
								</div>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="ix-slider-arrows">
					<button class="ix-slider-arrow ix-slider-arrow--prev" type="button" aria-label="Diapositive précédente">
						<span class="ix-slider-arrow-inner" aria-hidden="true"></span>
					</button>
					<button class="ix-slider-arrow ix-slider-arrow--next" type="button" aria-label="Diapositive suivante">
						<span class="ix-slider-arrow-inner" aria-hidden="true"></span>
					</button>
				</div>

				<div class="ix-slider-pagin" role="tablist" aria-label="Diapositives"></div>
			</div>
		</div>

		<div class="ix-hero-col ix-hero-col--right">
			<div class="ix-hot">
				<div class="ix-hot-head">
					<div class="ix-hot-title ix-hot-title--brand">
						<?php echo ix_icon( 'screen', 20 ); // phpcs:ignore ?>
						<span>Inerboard</span>
					</div>
					<span class="ix-hot-badge">Nouveau</span>
				</div>

				<a class="ix-hot-banner ix-hot-banner--brand" href="<?php echo esc_url( $ix_brand_url ); ?>" aria-label="Découvrir la gamme Inerboard">
					<span class="ix-hot-banner-content">
						<span class="ix-hot-banner-sub">Écrans interactifs</span>
						<span class="ix-hot-banner-title">Inerboard</span>
						<span class="ix-hot-banner-tagline">L’écran qui fait vivre vos idées.</span>
						<span class="ix-hot-banner-specs">4K · Tactile · 55 à 110 pouces</span>
						<span class="ix-btn ix-btn--white ix-hot-banner-btn">Découvrir <?php echo ix_icon( 'arrow-up-right', 14 ); // phpcs:ignore ?></span>
					</span>
					<?php if ( $ix_brand_image ) : ?>
						<span class="ix-hot-banner-visual" aria-hidden="true">
							<?php
							echo wp_get_attachment_image(
								$ix_brand_image,
								'medium',
								false,
								array(
									'class'    => 'ix-hot-banner-img',
									'alt'      => $ix_brand_name . ', écran interactif Inerboard',
									'loading'  => 'lazy',
									'decoding' => 'async',
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
							<span class="ix-hot-banner-tag">4K UHD</span>
						</span>
					<?php endif; ?>
				</a>

				<div class="ix-hot-minis" data-rotate>
					<?php foreach ( $hot_mini as $index => $mini ) : ?>
						<div class="ix-hot-mini<?php echo 0 === $index ? ' is-active' : ''; ?>">
							<?php ix_mini_product( $mini, 'hot' ); ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
