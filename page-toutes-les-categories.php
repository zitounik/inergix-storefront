<?php
/**
 * Template Name: Toutes les catégories
 * Full product-category index for the INERGIX child theme.
 *
 * @package Inergix
 */

get_header();

$ix_tree       = ix_category_tree();
$ix_term_total = ix_category_tree_count( $ix_tree );
$ix_products   = (int) wp_count_posts( 'product' )->publish;
$ix_shop_url   = ix_shop_url();
$ix_contact    = ix_page_url( 'contact', home_url( '/contact/' ) );

/**
 * Render category chips (grandchildren and deeper) inside a top-level card.
 */
$ix_render_chips = function ( $nodes, $depth = 0 ) use ( &$ix_render_chips ) {
	foreach ( $nodes as $node ) {
		printf(
			'<a class="ix-cat-chip%s" href="%s"><span class="ix-cat-chip-name">%s</span><span class="ix-cat-chip-count">%d</span></a>',
			0 === $depth ? '' : ' is-sub',
			esc_url( $node['url'] ),
			esc_html( $node['term']->name ),
			(int) $node['term']->count
		);
		if ( ! empty( $node['children'] ) ) {
			$ix_render_chips( $node['children'], $depth + 1 );
		}
	}
};
?>
<main id="primary" class="ix-main ix-cat-index-main">
	<section class="ix-cat-index-hero">
		<div class="ix-container">
			<p class="ix-cat-index-eyebrow">Catalogue</p>
			<h1 class="ix-cat-index-title">Toutes les catégories</h1>
			<p class="ix-cat-index-lead">
				<?php echo esc_html( $ix_products ); ?> produits répartis dans <?php echo esc_html( $ix_term_total ); ?> catégories :
				informatique, impression, écrans interactifs, multimédia et services. Choisissez une famille pour affiner votre recherche.
			</p>
			<div class="ix-cat-index-actions">
				<a class="ix-btn ix-btn--primary" href="<?php echo esc_url( $ix_shop_url ); ?>">Voir tous les produits</a>
				<a class="ix-btn ix-cat-index-ghost" href="<?php echo esc_url( $ix_contact ); ?>">Demander un conseil</a>
			</div>
		</div>
	</section>

	<div class="ix-container ix-cat-index">
		<?php if ( $ix_tree ) : ?>
			<nav class="ix-cat-index-jump" aria-label="Accès rapide aux familles">
				<?php foreach ( $ix_tree as $ix_section ) : ?>
					<a href="#cat-<?php echo esc_attr( $ix_section['term']->slug ); ?>"><?php echo esc_html( $ix_section['term']->name ); ?></a>
				<?php endforeach; ?>
			</nav>

			<?php foreach ( $ix_tree as $ix_section ) : ?>
				<?php $ix_section_term = $ix_section['term']; ?>
				<section class="ix-cat-group" id="cat-<?php echo esc_attr( $ix_section_term->slug ); ?>">
					<div class="ix-cat-group-head">
						<h2><a href="<?php echo esc_url( $ix_section['url'] ); ?>"><?php echo esc_html( $ix_section_term->name ); ?></a></h2>
						<span class="ix-cat-group-count">
							<?php echo esc_html( (int) $ix_section_term->count ); ?> produits
							<?php if ( $ix_section['children'] ) : ?>
								· <?php echo esc_html( count( $ix_section['children'] ) ); ?> sous-catégories
							<?php endif; ?>
						</span>
					</div>

					<?php if ( $ix_section['children'] ) : ?>
						<div class="ix-cat-grid">
							<?php foreach ( $ix_section['children'] as $ix_card ) : ?>
								<?php $ix_card_term = $ix_card['term']; ?>
								<article class="ix-cat-card<?php echo $ix_card_term->count ? '' : ' is-empty'; ?>">
									<div class="ix-cat-card-head">
										<h3><a href="<?php echo esc_url( $ix_card['url'] ); ?>"><?php echo esc_html( $ix_card_term->name ); ?></a></h3>
										<span class="ix-cat-card-count">
											<?php echo $ix_card_term->count ? esc_html( (int) $ix_card_term->count ) . ' produits' : 'Bientôt'; ?>
										</span>
									</div>
									<?php if ( $ix_card['children'] ) : ?>
										<div class="ix-cat-card-links">
											<?php $ix_render_chips( $ix_card['children'] ); ?>
										</div>
									<?php endif; ?>
								</article>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<div class="ix-cat-grid ix-cat-grid--single">
							<article class="ix-cat-card<?php echo $ix_section_term->count ? '' : ' is-empty'; ?>">
								<div class="ix-cat-card-head">
									<h3><a href="<?php echo esc_url( $ix_section['url'] ); ?>"><?php echo esc_html( $ix_section_term->name ); ?></a></h3>
									<span class="ix-cat-card-count">
										<?php echo $ix_section_term->count ? esc_html( (int) $ix_section_term->count ) . ' produits' : 'Bientôt'; ?>
									</span>
								</div>
							</article>
						</div>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>
		<?php else : ?>
			<p class="ix-cat-index-empty">Le catalogue est en cours de mise en ligne. Revenez très bientôt.</p>
		<?php endif; ?>

		<section class="ix-cat-index-cta">
			<div>
				<h2>Vous ne trouvez pas votre produit ?</h2>
				<p>Notre équipe configure des postes de travail, des salles de réunion et des solutions d'impression sur mesure.</p>
			</div>
			<div class="ix-cat-index-cta-actions">
				<a class="ix-btn ix-btn--white" href="<?php echo esc_url( $ix_contact ); ?>">Nous contacter</a>
				<a class="ix-cat-index-cta-link" href="tel:+212522992910">+212 522 992 910</a>
			</div>
		</section>
	</div>
</main>
<?php
get_footer();
