<?php
/**
 * Static demo content used before real products/posts are published.
 * Everything here is a visual fallback for the homepage only.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero slides.
 *
 * @return array
 */
function ix_hero_slides() {
	return array(
		array(
			'img'    => 'hero-4-v2.jpg',
			'title'  => 'L’ecran INERBOARD, c\'est un accélérateur de productivité !',
			'sub'    => 'Donnez à votre entreprise l’innovation qu’elle mérite !',
			'cta'    => 'Découvrir Inerboard',
			'url'    => ix_page_url( 'inerboard', home_url( '/inerboard/' ) ),
			'label'  => 'Inerboard',
			'art'    => true,
			'tone'   => 'navy',
			'alt'    => 'Inerboard — écran interactif accélérateur de productivité : ordinateur, projection, tablette, tableau blanc, vidéoconférence',
		),
		array(
			'img'   => 'hero-3.jpg',
			'title' => 'Découvrez le nouveau Surface Laptop',
			'sub'   => 'Élégant sous tous les angles',
			'cta'   => 'Acheter maintenant',
			'url'   => ix_shop_url(),
			'label' => 'Surface laptop',
		),
		array(
			'img'    => 'hero-5-v2.jpg',
			'title'  => 'MANAGED PRINT SERVICES',
			'sub'    => 'NOUS OFFRONS DES MANAGED PRINT SERVICES (MPS) POUR OPTIMISER VOS SOLUTIONS D\'IMPRESSION, ASSURER LA MAINTENANCE ET GARANTIR UN SUPPORT CONTINU.',
			'cta'    => 'En savoir plus',
			'url'    => home_url( '/categorie-produit/impression-et-mps/' ),
			'label'  => 'MPS',
			'art'    => true,
			'tone'   => 'light',
			'alt'    => 'Managed Print Services — solutions d’impression, réduction des coûts, maintenance, consommables et support continu (Canon, Toshiba, Samsung, Epson, Ricoh, Fujifilm, Kyocera, Lexmark, Xerox, Konica Minolta)',
		),
	);
}

/**
 * Partner brands.
 *
 * @return array
 */
function ix_brands() {
	return array(
		array( 'name' => 'INERGIX', 'img' => 'brands/partner-inergix.png' ),
		array( 'name' => 'LianTronics', 'img' => 'brands/partner-liantronics.png' ),
		array( 'name' => 'E101', 'img' => 'brands/partner-e101.png' ),
		array( 'name' => 'MSI', 'img' => 'brands/partner-msi.png' ),
		array( 'name' => 'Lenovo', 'img' => 'brands/partner-lenovo.png' ),
		array( 'name' => 'Asus', 'img' => 'brands/partner-asus.png' ),
		array( 'name' => 'INERBOARD', 'img' => 'brands/partner-inerboard.png' ),
		array( 'name' => 'Dell', 'img' => 'brands/partner-dell.png' ),
		array( 'name' => 'Canon', 'img' => 'brands/partner-canon.png' ),
		array( 'name' => '2235', 'img' => 'brands/partner-2235.png' ),
		array( 'name' => 'Acer Gadget', 'img' => 'brands/partner-acer-gadget.png' ),
		array( 'name' => 'E10', 'img' => 'brands/partner-e10.png' ),
	);
}

/**
 * Raw demo catalog.
 *
 * @param string $group Group key.
 * @return array
 */
function ix_demo_catalog_raw( $group ) {
	$catalogs = array(
		'informatique' => array(
			array( 'Acer ConceptD CT300', 'Station de travail', 24990, 'acer-conceptd-ct300-1.jpg', 'HOT' ),
			array( 'Acer Veriton Z2740G', 'Tout-en-un', 13490, 'acer-veriton-z2740g-1.jpg', '' ),
			array( 'Alienware Aurora R10', 'PC gamer', 32990, 'alienware-aurora-r10-1.jpg', 'HOT' ),
			array( 'Apple iMac 24″ M1 Bleu', 'Tout-en-un', 21990, 'apple-imac-24-M1-blue-1.jpg', '' ),
			array( 'Apple iMac 24″ M1 Vert', 'Tout-en-un', 22490, 'apple-imac-24-M1-green-1.jpg', '' ),
			array( 'Apple Mac mini M1', 'Mini PC', 8990, 'apple-mac-mini-m1-1.jpg', '' ),
			array( 'MacBook Air 13″ M2 Minuit', 'PC portable', 15990, 'apple-macbook-air-13-m2-midnight-1.jpg', 'HOT' ),
			array( 'ASUS Vivobook 13', 'PC portable', 7490, 'asus-vivobook-13-1.jpg', '' ),
			array( 'HP ProBook 430 G8', 'PC portable', 11990, 'hp-probook-430-g8-1.jpg', '-15%' ),
			array( 'MSI MPG Trident AS 11TD', 'PC gamer', 27990, 'msi-mpg-trident-as-11td-1.jpg', 'HOT' ),
			array( 'Support tablette Ugreen', 'Accessoires', 349, 'ugreen-lazy-arm-tablet-holder-1.jpg', '' ),
			array( 'Station de charge Cygnett MagDesk', 'Accessoires', 899, 'cygnett-magdesk-3-in-1-1.jpg', '' ),
		),
		'smartphones' => array(
			array( 'Apple iPhone 17', 'Smartphones', 11990, 'apple-iphone-17-1.jpg', 'HOT' ),
			array( 'Apple iPhone 17 Bleu', 'Smartphones', 11990, 'apple-iphone-17-4.jpg', '' ),
			array( 'Apple iPhone 17 Rose', 'Smartphones', 11990, 'apple-iphone-17-5.jpg', '' ),
			array( 'Apple iPhone 17 Pro', 'Smartphones', 15990, 'apple-iphone-17-pro-1.jpg', 'HOT' ),
			array( 'Apple iPhone 17 Pro Max', 'Smartphones', 18990, 'apple-iphone-17-pro-3.jpg', 'NOUVEAU' ),
			array( 'Apple iPhone Air', 'Smartphones', 13990, 'apple-iphone-air-1.jpg', '' ),
			array( 'Apple iPhone Air Or', 'Smartphones', 13990, 'apple-iphone-air-4.jpg', '' ),
			array( 'Samsung Galaxy Fold7', 'Smartphones', 24990, 'samsung-fold7-1.jpg', 'HOT' ),
			array( 'Samsung Galaxy Fold7 Argent', 'Smartphones', 24990, 'samsung-fold7-4.jpg', '' ),
			array( 'Samsung Galaxy Z Fold5', 'Smartphones', 18990, 'samsung-galaxy-fold-5-1.jpg', '-20%' ),
			array( 'Poco Honor Magic V2', 'Smartphones', 9990, 'poco-magic-v2-1.jpg', '' ),
			array( 'Xiaomi 13T Pro', 'Smartphones', 6490, 'xiaomi-13t-pro-1.jpg', 'HOT' ),
		),
		'multimedia' => array(
			array( 'Apple iPad Air Wi-Fi', 'Tablettes', 7990, 'apple-ipad-air-blue-1.jpg', '' ),
			array( 'Apple iPad Pro Wi-Fi', 'Tablettes', 12490, 'apple-ipad-pro-silver-1.jpg', 'HOT' ),
			array( 'Apple iPad Pro Wi-Fi + Cellular', 'Tablettes', 14990, 'apple-ipad-pro-space-gray-1.jpg', '' ),
			array( 'Samsung Galaxy Tab S7 Plus', 'Tablettes', 8990, 'samsung-galaxy-tab-s7-plus-1.jpg', '' ),
			array( 'Support smartphone Ugreen', 'Accessoires', 199, 'ugreen-cell-phone-stand-1.jpg', '' ),
			array( 'Support voiture Baseus', 'Accessoires', 249, 'baseus-glaze-gravity-car-1.jpg', '' ),
			array( 'Remax Landon 20 000 mAh', 'Batterie externe', 499, 'remax-landon-1.jpg', '-25%' ),
			array( 'Carte microSD Samsung PRO Plus', 'Stockage', 299, 'samsung-pro-plus-1.jpg', '' ),
			array( 'SanDisk MAX ENDURANCE', 'Stockage', 349, 'sandisk-max-endurance-1.jpg', '' ),
			array( 'Coque Apple FineWoven', 'Accessoires', 699, 'apple-finewoven-case-1.jpg', '' ),
			array( 'Coque Apple FineWoven Bleu', 'Accessoires', 699, 'apple-finewoven-case-3.jpg', '' ),
			array( 'Coque Apple FineWoven Vert', 'Accessoires', 699, 'apple-finewoven-case-4.jpg', '' ),
		),
	);

	return isset( $catalogs[ $group ] ) ? $catalogs[ $group ] : array();
}

/**
 * Demo products normalized for the card renderer.
 *
 * @param string $group Group key.
 * @return array
 */
function ix_demo_products( $group ) {
	$items = array();
	foreach ( ix_demo_catalog_raw( $group ) as $row ) {
		list( $name, $cat, $price, $img, $label ) = $row;
		$items[] = array(
			'id'      => 0,
			'name'    => $name,
			'cat'     => $cat,
			'cat_url' => ix_shop_url(),
			'url'     => ix_shop_url(),
			'price'   => ix_price( $price ),
			'img'     => 'products/' . $img,
			'label'   => $label,
			'add_url' => ix_shop_url(),
			'is_demo' => true,
		);
	}
	return $items;
}

/**
 * Demo blog posts.
 *
 * @return array
 */
function ix_demo_posts() {
	$rows = array(
		array( 'Test du nouveau MacBook Pro avec la puce M3', 'blog/blog-1.jpg', '08', 'DÉC' ),
		array( 'PlayStation 5 Slim : nouveautés et date de sortie', 'blog/blog-2.jpg', '17', 'NOV' ),
		array( 'Top 5 des aspirateurs balais les plus puissants', 'blog/blog-3.jpg', '03', 'NOV' ),
		array( 'Comment partager un AirTag Apple avec d’autres personnes ?', 'blog/blog-4.jpg', '27', 'OCT' ),
		array( 'Montres connectées 2026 : le classement des meilleurs modèles', 'blog/blog-5.jpg', '20', 'OCT' ),
		array( 'Les meilleures tablettes pour le travail et les loisirs', 'blog/blog-6.jpg', '13', 'OCT' ),
	);

	$items = array();
	foreach ( $rows as $row ) {
		$items[] = array(
			'title'  => $row[0],
			'url'    => ix_page_url( 'blog', home_url( '/blog/' ) ),
			'img'    => $row[1],
			'cat'    => 'Tests',
			'day'    => $row[2],
			'month'  => $row[3],
			'author' => 'INERGIX',
			'avatar' => ix_theme_img( 'icons/user.svg' ),
		);
	}
	return $items;
}
