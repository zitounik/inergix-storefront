<?php
/**
 * Custom 404 template for the INERGIX child theme.
 *
 * A quiet, on-brand "page not found" state: white background, one small
 * cyan mark, a product search using the exact header search component,
 * and two clear ways back. No database content is required.
 *
 * @package Inergix
 */

get_header();
?>
<main id="primary" class="ix-main ix-404-main">
	<section class="ix-404">
		<div class="ix-container">
			<div class="ix-404-card">
				<div class="ix-404-mark" aria-hidden="true">
					<span class="ix-404-code">404</span>
					<span class="ix-404-icon"><?php echo ix_icon( 'search', 20 ); // phpcs:ignore ?></span>
				</div>

				<h1 class="ix-404-title">Page introuvable</h1>
				<p class="ix-404-lead">Cette page ne semble pas exister ou a été déplacée. Recherchez un produit ou revenez à l'accueil.</p>

				<div class="ix-404-search ix-search">
					<form role="search" method="get" class="ix-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="screen-reader-text" for="ix-404-s">Rechercher un produit</label>
						<input type="search" id="ix-404-s" class="ix-search-input" placeholder="Rechercher un produit" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" required>
						<input type="hidden" name="post_type" value="product">
						<button type="submit" class="ix-search-submit" aria-label="Rechercher"><?php echo ix_icon( 'search', 18 ); // phpcs:ignore ?></button>
					</form>
				</div>

				<div class="ix-404-actions">
					<a class="ix-btn ix-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour à l'accueil</a>
					<a class="ix-btn ix-btn--soft" href="<?php echo esc_url( ix_page_url( 'boutique', home_url( '/boutique/' ) ) ); ?>">Voir la boutique</a>
				</div>

				<nav class="ix-404-links" aria-label="Liens utiles">
					<a href="<?php echo esc_url( ix_page_url( 'faq', home_url( '/faq/' ) ) ); ?>">FAQ</a>
					<span aria-hidden="true">&middot;</span>
					<a href="<?php echo esc_url( ix_page_url( 'contact', home_url( '/contact/' ) ) ); ?>">Contact</a>
				</nav>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
