<?php
/**
 * Custom footer for the INERGIX theme.
 *
 * @package Inergix
 */
?>
	</div><!-- #content -->

	<footer class="ix-footer">
		<div class="ix-footer-main">
			<div class="ix-container">
				<div class="ix-footer-grid">
					<div class="ix-footer-col">
						<a class="ix-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="INERGIX">
							<img src="<?php echo esc_url( ix_theme_img( 'logo.png' ) ); ?>" width="600" height="92" alt="INERGIX" loading="lazy">
						</a>
						<p class="ix-footer-label">Adresse :</p>
						<p class="ix-footer-value"><a href="<?php echo esc_url( ix_page_url( 'contact', home_url( '/contact/' ) ) ); ?>">45 Lot GUYNEMER, Bureau 3,<br>20200 Casablanca</a></p>
						<p class="ix-footer-label">Contact :</p>
						<p class="ix-footer-value ix-footer-value--tight"><a href="tel:+212522992910">+212 522 992 910</a></p>
						<p class="ix-footer-value ix-footer-value--last"><a href="mailto:contact@inergix.ma">contact@inergix.ma</a></p>
					</div>

					<div class="ix-footer-col">
						<button class="ix-footer-title" type="button" data-footer-toggle aria-expanded="false">
							<span>Liens utiles</span>
							<span class="ix-footer-toggle-icon" aria-hidden="true"></span>
						</button>
						<nav class="ix-footer-links" aria-label="Liens utiles">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a>
							<a href="<?php echo esc_url( ix_page_url( 'boutique', home_url( '/boutique/' ) ) ); ?>">Boutique</a>
							<a href="<?php echo esc_url( ix_page_url( 'inerboard', home_url( '/inerboard/' ) ) ); ?>">Inerboard</a>
							<a href="<?php echo esc_url( ix_page_url( 'services', home_url( '/services/' ) ) ); ?>">Services</a>
							<a href="<?php echo esc_url( ix_page_url( 'a-propos', home_url( '/a-propos/' ) ) ); ?>">À propos</a>
							<a href="<?php echo esc_url( ix_page_url( 'contact', home_url( '/contact/' ) ) ); ?>">Contact</a>
						</nav>
					</div>

					<div class="ix-footer-col">
						<button class="ix-footer-title" type="button" data-footer-toggle aria-expanded="false">
							<span>Catégories</span>
							<span class="ix-footer-toggle-icon" aria-hidden="true"></span>
						</button>
						<nav class="ix-footer-links" aria-label="Catégories populaires">
							<a href="<?php echo esc_url( ix_cat_url( 'smartphones' ) ); ?>">Smartphones</a>
							<a href="<?php echo esc_url( ix_cat_url( 'pc-portables' ) ); ?>">PC portables</a>
							<a href="<?php echo esc_url( ix_cat_url( 'pc-de-bureau' ) ); ?>">PC de bureau</a>
							<a href="<?php echo esc_url( ix_cat_url( 'moniteurs' ) ); ?>">Moniteurs</a>
							<a href="<?php echo esc_url( ix_cat_url( 'impression-et-mps' ) ); ?>">Impression &amp; MPS</a>
							<a href="<?php echo esc_url( ix_cat_url( 'tablettes' ) ); ?>">Tablettes</a>
						</nav>
					</div>

					<div class="ix-footer-col">
						<div class="ix-footer-account">
							<h3>Créer mon compte</h3>
							<p>Créez votre compte en quelques secondes.</p>
							<?php ix_footer_account_form(); ?>
							<small>Vos données sont utilisées conformément à notre <a href="<?php echo esc_url( ix_page_url( 'politique-de-confidentialite', home_url( '/politique-de-confidentialite/' ) ) ); ?>">Politique de confidentialité</a>.</small>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="ix-footer-bottom">
			<div class="ix-container">
				<div class="ix-footer-divider"></div>
				<div class="ix-footer-bar">
					<p>© 2026 INERGIX. Tous droits réservés.</p>
					<img class="ix-payment" src="<?php echo esc_url( ix_theme_img( 'payment.png' ) ); ?>" alt="Moyens de paiement acceptés" width="610" height="60" loading="lazy">
				</div>
			</div>
		</div>
	</footer>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
