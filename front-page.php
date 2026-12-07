<?php
/**
 * INERGIX homepage.
 *
 * @package Inergix
 */

get_header();

$best = array(
	'informatique' => ix_products( 'informatique', 12 ),
	'smartphones'  => ix_products( 'smartphones', 12 ),
	'multimedia'   => ix_products( 'multimedia', 12 ),
);

$popular = ix_products( 'multimedia', 8, 4 );
$gaming  = ix_products( 'informatique', 8, 4 );

/* The promo panel is an Inerboard-only showcase: no random products. */
$promo_minis = function_exists( 'ix_brand_products' ) ? ix_brand_products( 6 ) : array();
?>
<main id="primary" class="ix-main">
	<div class="ix-container">

		<?php get_template_part( 'template-parts/home/hero' ); ?>

		<?php get_template_part( 'template-parts/home/brands' ); ?>

		<section class="ix-section ix-bestsellers">
			<div class="ix-sec-head">
				<h2 class="ix-sec-title"><u>Meilleures</u> ventes par catégorie</h2>
				<div class="ix-tabs" role="tablist" aria-label="Catégories de produits">
					<button class="ix-tab is-active" type="button" role="tab" aria-selected="true" data-ix-tab="informatique">Informatique</button>
					<button class="ix-tab" type="button" role="tab" aria-selected="false" data-ix-tab="smartphones">Smartphones</button>
					<button class="ix-tab" type="button" role="tab" aria-selected="false" data-ix-tab="multimedia">Multimédia</button>
				</div>
			</div>

			<?php foreach ( $best as $group => $products ) : ?>
				<div class="ix-tab-panel<?php echo 'informatique' === $group ? ' is-active' : ''; ?>" data-ix-panel="<?php echo esc_attr( $group ); ?>"<?php echo 'informatique' === $group ? '' : ' hidden'; ?>>
					<div class="ix-grid">
						<?php foreach ( $products as $product ) : ?>
							<?php ix_product_card( $product ); ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</section>

		<?php
		get_template_part(
			'template-parts/home/carousel-section',
			null,
			array(
				'id'       => 'ix-popular',
				'title'    => '<u>Populaires</u> en Multimédia',
				'products' => $popular,
				'button'   => 'Tous les produits',
				'url'      => ix_cat_url( 'inergix-multimedia-et-edtech' ),
			)
		);
		?>

		<?php get_template_part( 'template-parts/home/promo', null, array( 'minis' => $promo_minis ) ); ?>
	</div>

	<?php get_template_part( 'template-parts/home/compare' ); ?>

	<div class="ix-container">
		<?php
		get_template_part(
			'template-parts/home/carousel-section',
			null,
			array(
				'id'       => 'ix-gaming',
				'title'    => '<u>Populaires</u> en Informatique',
				'products' => $gaming,
				'button'   => 'Tous les produits',
				'url'      => ix_cat_url( 'informatique-et-materiel' ),
				'class'    => 'ix-section--gaming',
			)
		);
		?>

		<?php get_template_part( 'template-parts/home/multiscreen' ); ?>
	</div>

	<?php get_template_part( 'template-parts/home/blog' ); ?>

	<div class="ix-container">
		<?php get_template_part( 'template-parts/home/seo' ); ?>
	</div>
</main>
<?php
get_footer();
