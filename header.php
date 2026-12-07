<?php
/**
 * Custom header for the INERGIX theme.
 *
 * @package Inergix
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="hfeed site ix-site">
	<a class="skip-link screen-reader-text" href="#content">Aller au contenu</a>

	<header class="ix-header" id="ix-header">
		<div class="ix-topbar">
			<div class="ix-container ix-topbar-inner">
				<nav class="ix-topbar-nav" aria-label="Liens utiles">
					<ul>
						<li><a href="<?php echo esc_url( ix_page_url( 'blog', home_url( '/blog/' ) ) ); ?>">Blog</a></li>
						<li><a href="<?php echo esc_url( ix_page_url( 'a-propos', home_url( '/a-propos/' ) ) ); ?>">À propos</a></li>
						<li><a href="<?php echo esc_url( ix_page_url( 'contact', home_url( '/contact/' ) ) ); ?>">Contact</a></li>
						<li><a href="<?php echo esc_url( ix_page_url( 'faq', home_url( '/faq/' ) ) ); ?>">FAQ</a></li>
					</ul>
				</nav>
			</div>
		</div>

		<div class="ix-mainbar">
			<div class="ix-container ix-mainbar-inner">
				<div class="ix-brand">
					<a class="ix-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="INERGIX">
						<img src="<?php echo esc_url( ix_theme_img( 'logo.png' ) ); ?>" width="600" height="92" alt="INERGIX" loading="lazy" decoding="async">
					</a>
				</div>

				<div class="ix-catnav">
					<button class="ix-catbtn" type="button" aria-expanded="false" aria-controls="ix-mega">
						<?php echo ix_icon( 'categories', 14 ); // phpcs:ignore ?>
						<span>Catégories</span>
					</button>
				</div>

				<div class="ix-search">
					<form role="search" method="get" class="ix-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="screen-reader-text" for="ix-s">Rechercher un produit</label>
						<input type="search" id="ix-s" class="ix-search-input" placeholder="Rechercher un produit" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" required>
						<input type="hidden" name="post_type" value="product">
						<button type="submit" class="ix-search-submit" aria-label="Rechercher"><?php echo ix_icon( 'search', 18 ); // phpcs:ignore ?></button>
					</form>
				</div>

				<div class="ix-tools">
					<div class="ix-promo-wrap" role="group" aria-label="Promotions et Inerboard">
						<a class="ix-promo-btn" href="<?php echo esc_url( ix_shop_url( array( 'on_sale' => '1' ) ) ); ?>">Promotions</a>
						<span class="ix-promo-sep" aria-hidden="true"></span>
						<a class="ix-inerboard-btn" href="<?php echo esc_url( ix_page_url( 'inerboard', home_url( '/inerboard/' ) ) ); ?>">Inerboard</a>
					</div>

					<a class="ix-tool" href="<?php echo esc_url( ix_page_url( 'mon-compte', home_url( '/mon-compte/' ) ) ); ?>" aria-label="Mon compte">
						<span class="ix-tool-icon"><?php echo ix_icon( 'user', 20 ); // phpcs:ignore ?></span>
					</a>
					<a class="ix-tool ix-tool--cart" href="<?php echo esc_url( ix_cart_url() ); ?>" data-ix-cart-open>
						<span class="ix-sr-only">Panier</span>
						<span class="ix-tool-icon ix-tool-icon--dark"><?php echo ix_icon( 'cart', 20 ); // phpcs:ignore ?><span class="ix-cart-count ix-cart-badge"><?php echo esc_html( ix_cart_count() ); ?></span></span>
					</a>
				</div>
			</div>
		</div>

		<div class="ix-mobilebar">
			<div class="ix-mobilebar-inner">
				<button class="ix-mobilebar-btn ix-mnav-toggle" type="button" aria-expanded="false" aria-controls="ix-mnav" aria-label="Menu">
					<span class="ix-mi ix-mi--menu" aria-hidden="true"></span>
				</button>
				<a class="ix-mobilebar-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="INERGIX">
					<img src="<?php echo esc_url( ix_theme_img( 'logo.png' ) ); ?>" width="600" height="92" alt="INERGIX" loading="lazy" decoding="async">
				</a>
				<a class="ix-mobilebar-btn" href="<?php echo esc_url( ix_page_url( 'mon-compte', home_url( '/mon-compte/' ) ) ); ?>" aria-label="Mon compte">
					<span class="ix-mi ix-mi--user" aria-hidden="true"></span>
				</a>
			</div>
		</div>

		<div class="ix-mega" id="ix-mega" aria-hidden="true">
			<div class="ix-container">
				<div class="ix-mega-panel">
					<div class="ix-mega-cats">
						<?php foreach ( ix_menu_categories() as $cat ) : ?>
							<a class="ix-mega-link" href="<?php echo esc_url( ix_cat_url( $cat['slug'] ) ); ?>">
								<?php echo ix_icon( $cat['icon'], 36 ); // phpcs:ignore ?>
								<span><?php echo esc_html( $cat['label'] ); ?></span>
							</a>
						<?php endforeach; ?>
						<a class="ix-mega-all" href="<?php echo esc_url( ix_page_url( 'toutes-les-categories', home_url( '/toutes-les-categories/' ) ) ); ?>">
							<span>Toutes les catégories</span>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</div>
					<?php
					$ix_mega_brand_url = ix_page_url( 'inerboard', home_url( '/inerboard/' ) );
					$ix_mega_product   = function_exists( 'ix_product_by_slug' ) ? ix_product_by_slug( 'inerboard-ifp98' ) : null;
					$ix_mega_image     = $ix_mega_product ? (int) $ix_mega_product->get_image_id() : 0;
					?>
					<a class="ix-mega-promo ix-mega-promo--inerboard" href="<?php echo esc_url( $ix_mega_brand_url ); ?>">
						<?php if ( $ix_mega_image ) : ?>
							<?php
							echo wp_get_attachment_image(
								$ix_mega_image,
								'medium',
								false,
								array(
									'class'    => 'ix-mega-promo-img',
									'alt'      => 'Écran interactif Inerboard',
									'loading'  => 'lazy',
									'decoding' => 'async',
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						<?php endif; ?>
						<span class="ix-mega-promo-text">
							<span class="ix-mega-promo-sub">Écrans interactifs</span>
							<span class="ix-mega-promo-title">Inerboard</span>
							<span class="ix-mega-promo-cta">Découvrir</span>
						</span>
					</a>
				</div>
			</div>
		</div>
	</header>

	<?php if ( function_exists( 'woocommerce_mini_cart' ) ) : ?>
		<div class="ix-cart-overlay" data-ix-cart-overlay hidden></div>
		<aside class="ix-cart-drawer" data-ix-cart-drawer role="dialog" aria-modal="true" aria-label="Panier" aria-hidden="true">
			<div class="ix-cart-drawer-head">
				<p class="ix-cart-drawer-title"><?php esc_html_e( 'Panier', 'inergix' ); ?></p>
				<button class="ix-cart-drawer-close" type="button" data-ix-cart-close aria-label="<?php esc_attr_e( 'Fermer le panier', 'inergix' ); ?>">
					<span class="ix-cart-drawer-close-x" aria-hidden="true">X</span>
					<span><?php esc_html_e( 'Fermer', 'inergix' ); ?></span>
				</button>
			</div>
			<div class="ix-cart-drawer-body">
				<div class="widget_shopping_cart_content" data-ix-cart-content>
					<?php woocommerce_mini_cart(); ?>
				</div>
			</div>
		</aside>
	<?php endif; ?>

	<div class="ix-mnav" id="ix-mnav" role="navigation" aria-label="Navigation mobile" aria-hidden="true">
		<div class="ix-mnav-search">
			<form role="search" method="get" class="ix-mnav-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="ix-mnav-s">Rechercher un produit</label>
				<input type="search" id="ix-mnav-s" class="ix-mnav-input" placeholder="Rechercher un produit" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" autocomplete="off">
				<input type="hidden" name="post_type" value="product">
				<button type="submit" class="ix-mnav-submit" aria-label="Rechercher"><span class="ix-mi ix-mi--search" aria-hidden="true"></span></button>
			</form>
		</div>

		<div class="ix-mnav-tabs" role="tablist">
			<button class="ix-mnav-tab is-active" type="button" role="tab" aria-selected="true" data-ix-mtab="cats"><span class="ix-mnav-tab-text">Catégories</span></button>
			<button class="ix-mnav-tab" type="button" role="tab" aria-selected="false" data-ix-mtab="pages"><span class="ix-mnav-tab-text">Menu</span></button>
		</div>

		<div class="ix-mnav-panel is-active" data-ix-mpanel="cats">
			<?php foreach ( ix_menu_categories() as $cat ) : ?>
				<a class="ix-mnav-link" href="<?php echo esc_url( ix_cat_url( $cat['slug'] ) ); ?>">
					<?php echo ix_icon( $cat['icon'], 18 ); // phpcs:ignore ?>
					<span><?php echo esc_html( $cat['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
			<a class="ix-mnav-link ix-mnav-all" href="<?php echo esc_url( ix_page_url( 'toutes-les-categories', home_url( '/toutes-les-categories/' ) ) ); ?>">
				<span>Toutes les catégories</span>
				<span aria-hidden="true">&rarr;</span>
			</a>
		</div>

		<div class="ix-mnav-panel" data-ix-mpanel="pages">
			<a class="ix-mnav-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span>Accueil</span></a>
			<a class="ix-mnav-link" href="<?php echo esc_url( ix_page_url( 'boutique', home_url( '/boutique/' ) ) ); ?>"><span>Boutique</span></a>
			<a class="ix-mnav-link" href="<?php echo esc_url( ix_page_url( 'toutes-les-categories', home_url( '/toutes-les-categories/' ) ) ); ?>"><span>Toutes les catégories</span></a>
			<div class="ix-mnav-cta" role="group" aria-label="Promotions et Inerboard">
				<a class="ix-mnav-cta-btn" href="<?php echo esc_url( ix_shop_url( array( 'on_sale' => '1' ) ) ); ?>"><span>Promotions</span></a>
				<span class="ix-promo-sep" aria-hidden="true"></span>
				<a class="ix-mnav-cta-btn" href="<?php echo esc_url( ix_page_url( 'inerboard', home_url( '/inerboard/' ) ) ); ?>"><span>Inerboard</span></a>
			</div>
			<a class="ix-mnav-link" href="<?php echo esc_url( ix_page_url( 'services', home_url( '/services/' ) ) ); ?>"><span>Services</span></a>
			<a class="ix-mnav-link" href="<?php echo esc_url( ix_page_url( 'a-propos', home_url( '/a-propos/' ) ) ); ?>"><span>À propos</span></a>
			<a class="ix-mnav-link" href="<?php echo esc_url( ix_page_url( 'contact', home_url( '/contact/' ) ) ); ?>"><span>Contact</span></a>
			<a class="ix-mnav-link" href="<?php echo esc_url( ix_page_url( 'blog', home_url( '/blog/' ) ) ); ?>"><span>Blog</span></a>
			<a class="ix-mnav-link" href="<?php echo esc_url( ix_page_url( 'faq', home_url( '/faq/' ) ) ); ?>"><span>FAQ</span></a>
		</div>
	</div>

	<div class="ix-mnav-overlay" aria-hidden="true"></div>

	<div class="ix-toolbar">
		<button class="ix-toolbar-item ix-mnav-toggle" type="button" aria-expanded="false" aria-controls="ix-mnav">
			<span class="ix-mi ix-mi--menu" aria-hidden="true"></span>
			<span class="ix-toolbar-label">Menu</span>
		</button>
		<a class="ix-toolbar-item" href="<?php echo esc_url( ix_cart_url() ); ?>" data-ix-cart-open>
			<span class="ix-mi ix-mi--cart" aria-hidden="true"></span>
			<span class="ix-toolbar-label">Panier</span>
		</a>
	</div>

	<div id="content" class="site-content ix-content">
