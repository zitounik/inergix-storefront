<?php
/**
 * INERGIX theme helpers.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of a theme image.
 *
 * @param string $file Relative file inside assets/img.
 * @return string
 */
function ix_theme_img( $file ) {
	return get_stylesheet_directory_uri() . '/assets/img/' . ltrim( $file, '/' );
}

/**
 * Path of a theme image.
 *
 * @param string $file Relative file inside assets/img.
 * @return string
 */
function ix_theme_img_path( $file ) {
	return get_stylesheet_directory() . '/assets/img/' . ltrim( $file, '/' );
}

/**
 * Permalink of a page by slug, with fallback.
 *
 * @param string $slug Page slug.
 * @param string $fallback Fallback URL.
 * @return string
 */
function ix_page_url( $slug, $fallback = '#' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return $fallback;
}

/**
 * URL of a product category.
 *
 * @param string $slug Category slug.
 * @return string
 */
function ix_cat_url( $slug ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return ix_page_url( 'boutique', home_url( '/boutique/' ) );
}

/**
 * Shop URL.
 *
 * @param array $args Query arguments.
 * @return string
 */
function ix_shop_url( $args = array() ) {
	$url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/boutique/' );
	return $args ? add_query_arg( $args, $url ) : $url;
}

/**
 * Cart URL.
 *
 * @return string
 */
function ix_cart_url() {
	return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : ix_page_url( 'panier', home_url( '/panier/' ) );
}

/**
 * Cart item count.
 *
 * @return int
 */
function ix_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Inline SVG icon.
 *
 * @param string $name Icon name.
 * @param int    $size Pixel size.
 * @return string
 */
function ix_icon( $name, $size = 18 ) {
	$paths = array(
		'categories'   => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
		'user'         => '<circle cx="12" cy="8" r="3.6"/><path d="M4.8 20.2c0-3.8 3.2-6.4 7.2-6.4s7.2 2.6 7.2 6.4"/>',
		'compare'      => '<path d="M4 8h13l-3.4-3.4"/><path d="M20 16H7l3.4 3.4"/>',
		'heart'        => '<path d="M12 20.3S4.6 15.7 2.9 11.7C1.5 8.4 3.5 5.3 6.6 5.3c2 0 3.5 1.1 4.4 2.4.9-1.3 2.4-2.4 4.4-2.4 3.1 0 5.1 3.1 3.7 6.4C17.4 15.7 12 20.3 12 20.3z"/>',
		'cart'         => '<path d="M3 4h2.2l2.3 11.2h10.1L20 7H6"/><circle cx="9" cy="19" r="1.6"/><circle cx="17.5" cy="19" r="1.6"/>',
		'search'       => '<circle cx="11" cy="11" r="6.2"/><path d="M15.8 15.8 21 21"/>',
		'fire'         => '<path d="M12 21.5c4 0 6.3-2.8 6.3-6.2 0-4-3.1-5.2-3.1-9.3 0 0-3.2 2.1-3.2 5.2 0 1.5-.9 2.1-1.5 1.2-.7-1-.9-3.5-.9-3.5-2 2.1-3.2 4.2-3.2 7.1 0 3.4 2.2 5.5 5.6 5.5z"/>',
		'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
		'chevron-right'=> '<path d="m9 6 6 6-6 6"/>',
		'arrow-left'   => '<path d="M19 12H5"/><path d="m11 18-6-6 6-6"/>',
		'arrow-right'  => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
		'close'        => '<path d="M6 6l12 12M18 6 6 18"/>',
		'plus'         => '<path d="M12 5v14M5 12h14"/>',
		'minus'        => '<path d="M5 12h14"/>',
		'check'        => '<path d="m5 13 4 4L19 7"/>',
		'eye'          => '<path d="M2 12s3.8-6.4 10-6.4S22 12 22 12s-3.8 6.4-10 6.4S2 12 2 12z"/><circle cx="12" cy="12" r="2.7"/>',
		'filter'       => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'grid-3'       => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
		'grid-4'       => '<rect x="2.5" y="4" width="4.6" height="16" rx="1"/><rect x="9.7" y="4" width="4.6" height="16" rx="1"/><rect x="16.9" y="4" width="4.6" height="16" rx="1"/>',
		'share'        => '<circle cx="18" cy="5.5" r="2.6"/><circle cx="6" cy="12" r="2.6"/><circle cx="18" cy="18.5" r="2.6"/><path d="m8.4 10.7 7.2-3.9M8.4 13.3l7.2 3.9"/>',
		'chat'         => '<path d="M20.5 11.5c0 4.2-3.8 7.5-8.5 7.5-1 0-2-.15-2.9-.42L4 20.5l1.4-3.7A7 7 0 0 1 3.5 11.5C3.5 7.3 7.3 4 12 4s8.5 3.3 8.5 7.5z"/>',
		'truck'        => '<path d="M2.5 6.5h10.5v10H2.5z"/><path d="M13 10h4.2l3.3 3.2v3.3H13z"/><circle cx="6.4" cy="18.4" r="1.7"/><circle cx="17.2" cy="18.4" r="1.7"/>',
		'store'        => '<path d="M4 9.3V20h16V9.3"/><path d="M2.6 9.3 4.6 4h14.8l2 5.3"/><path d="M2.6 9.3h18.8"/><path d="M9.4 20v-5.6h5.2V20"/>',
		'box'          => '<path d="m12 3 8.5 4.6v8.8L12 21l-8.5-4.6V7.6z"/><path d="M3.5 7.6 12 12.2l8.5-4.6M12 12.2V21"/>',
		'arrow-up-right' => '<path d="M7 17 17 7"/><path d="M8.6 7H17v8.4"/>',
		'star'         => '<path d="m12 3.4 2.65 5.37 5.93.86-4.29 4.18 1.01 5.9L12 16.93l-5.3 2.79 1.01-5.9L3.42 9.63l5.93-.86z"/>',
		'screen'       => '<rect x="2.5" y="4" width="19" height="12.5" rx="2"/><path d="M8.5 20.5h7M12 16.5v4"/>',
		'touch'        => '<circle cx="12" cy="12" r="4.2"/><path d="M12 3v2.2M12 18.8V21M3 12h2.2M18.8 12H21M5.6 5.6 7.2 7.2M16.8 16.8l1.6 1.6M18.4 5.6 16.8 7.2M7.2 16.8 5.6 18.4"/>',
		'layers'       => '<path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/>',
		'shield'       => '<path d="M12 3 5 6v5.5c0 4.2 2.9 7.6 7 9.5 4.1-1.9 7-5.3 7-9.5V6z"/><path d="m9 12 2.2 2.2L15.5 10"/>',
		'graduation'   => '<path d="m12 4 9 4.5-9 4.5L3 8.5z"/><path d="M6 10.5V15c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5"/>',
		'building'     => '<path d="M4 20V5.5A1.5 1.5 0 0 1 5.5 4h6A1.5 1.5 0 0 1 13 5.5V20"/><path d="M13 9h5.5A1.5 1.5 0 0 1 20 10.5V20"/><path d="M2.5 20h19M7 8h2M7 12h2M7 16h2M16 12h1M16 16h1"/>',
		'presentation' => '<rect x="3" y="4" width="18" height="11" rx="1.8"/><path d="M12 15v3M8 21l4-3 4 3"/>',
		'download'     => '<path d="M12 3.5v11"/><path d="m7.5 10 4.5 4.5L16.5 10"/><path d="M4.5 20.5h15"/>',
		'image'        => '<rect x="3" y="4" width="18" height="16" rx="2.2"/><circle cx="8.6" cy="9.6" r="1.7"/><path d="m21 15.5-5.2-5.2L6 20"/>',
		'wifi'         => '<path d="M2.5 8.5a14 14 0 0 1 19 0"/><path d="M5.8 12.2a9.2 9.2 0 0 1 12.4 0"/><path d="M9 15.8a4.4 4.4 0 0 1 6 0"/><circle cx="12" cy="19.2" r="1"/>',
		'bluetooth'    => '<path d="M6.5 8.5 17.5 15.5 12 21V3l5.5 5.5L6.5 15.5"/>',
		'cast'         => '<path d="M3 18.5h.01"/><path d="M3 14.5a5.5 5.5 0 0 1 5.5 5.5"/><path d="M3 10.5a9.5 9.5 0 0 1 9.5 9.5"/><path d="M4.5 6.5h15v9h-7"/>',
		'play'         => '<path d="M8 5.4 18.5 12 8 18.6z"/>',
		'expand'       => '<path d="M9 4H4v5M15 4h5v5M20 15v5h-5M4 15v5h5"/>',
		'compress'     => '<path d="M4 9h5V4M20 9h-5V4M15 20v-5h5M9 20v-5H4"/>',

		// Category icons — one per French label in ix_menu_categories().
		'cat-smartphone' => '<rect x="7" y="2.5" width="10" height="19" rx="2"/><path d="M10.4 5.2h3.2"/><circle cx="12" cy="19" r="0.9"/>',
		'cat-laptop'     => '<rect x="4.5" y="5" width="15" height="10" rx="1.5"/><path d="M2.6 18.4h18.8l-1.7-2.7H4.3z"/>',
		'cat-desktop'    => '<rect x="2.4" y="4" width="13.4" height="10.4" rx="1.5"/><path d="M7 17.4h4.4M9.2 14.4v3"/><rect x="17" y="5" width="4.6" height="14" rx="1"/><path d="M19.3 8h.01"/>',
		'cat-monitor'    => '<rect x="2.5" y="4" width="19" height="12.5" rx="2"/><path d="M9 20.5h6M12 16.5v4"/>',
		'cat-printer'    => '<path d="M7 8V3.5h10V8"/><rect x="3" y="8" width="18" height="8.5" rx="1.6"/><path d="M7 13.5h10v7H7z"/><path d="M17.2 11.1h.01"/>',
		'cat-interactive'=> '<rect x="2.5" y="3.5" width="19" height="13" rx="2"/><path d="M9 20h6M12 16.5V20"/><circle cx="12" cy="9.8" r="1.5"/><path d="M9.3 7.2a3.7 3.7 0 0 0 0 5.2M14.7 7.2a3.7 3.7 0 0 1 0 5.2"/>',
		'cat-tablet'     => '<rect x="5" y="2.5" width="14" height="19" rx="2"/><path d="M10.4 5.2h3.2"/><circle cx="12" cy="19" r="0.9"/>',
		'cat-edtech'     => '<rect x="2.5" y="4" width="19" height="12" rx="1.8"/><path d="m10.4 7.6 4.4 2.4-4.4 2.4z"/><path d="M9 20h6M12 16v4"/>',
	);
	$d = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['plus'];
	return '<svg class="ix-icon ix-icon--' . esc_attr( $name ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
}

/**
 * Main category menu (8 entries).
 *
 * Each icon is an inline SVG key from ix_icon(), chosen to match its French
 * label. The old demo bitmaps depicted unrelated categories (a house for
 * "Tablettes", a washing machine for "Impression", etc.).
 *
 * @return array
 */
function ix_menu_categories() {
	return array(
		array( 'label' => 'Smartphones', 'icon' => 'cat-smartphone', 'slug' => 'smartphones' ),
		array( 'label' => 'PC portables', 'icon' => 'cat-laptop', 'slug' => 'pc-portables' ),
		array( 'label' => 'PC de bureau', 'icon' => 'cat-desktop', 'slug' => 'pc-de-bureau' ),
		array( 'label' => 'Moniteurs', 'icon' => 'cat-monitor', 'slug' => 'moniteurs' ),
		array( 'label' => 'Impression & MPS', 'icon' => 'cat-printer', 'slug' => 'impression-et-mps' ),
		array( 'label' => 'Écrans interactifs', 'icon' => 'cat-interactive', 'slug' => 'ecrans-interactifs-et-affichage-led' ),
		array( 'label' => 'Tablettes', 'icon' => 'cat-tablet', 'slug' => 'tablettes' ),
		array( 'label' => 'Multimédia & EdTech', 'icon' => 'cat-edtech', 'slug' => 'inergix-multimedia-et-edtech' ),
	);
}

/**
 * Full product-category tree for the "Toutes les catégories" index.
 *
 * Returns the real migrated `product_cat` hierarchy (Uncategorized excluded)
 * as nested arrays: array( 'term' => WP_Term, 'url' => string, 'children' => array() ).
 *
 * @return array
 */
function ix_category_tree() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $terms ) || ! $terms ) {
		return array();
	}

	$by_id    = array();
	$children = array();

	foreach ( $terms as $term ) {
		if ( 'uncategorized' === $term->slug ) {
			continue;
		}
		// Term names imported from the old site store HTML entities.
		$term->name          = html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' );
		$by_id[ $term->term_id ] = $term;
		$children[ $term->parent ][] = $term->term_id;
	}

	$build = function ( $parent ) use ( &$build, $by_id, $children ) {
		$nodes = array();
		if ( empty( $children[ $parent ] ) ) {
			return $nodes;
		}
		// Most populated families first, then alphabetical.
		usort(
			$children[ $parent ],
			function ( $a, $b ) use ( $by_id ) {
				if ( $by_id[ $a ]->count === $by_id[ $b ]->count ) {
					return strcasecmp( $by_id[ $a ]->name, $by_id[ $b ]->name );
				}
				return $by_id[ $b ]->count <=> $by_id[ $a ]->count;
			}
		);
		foreach ( $children[ $parent ] as $term_id ) {
			$term = $by_id[ $term_id ];
			$link = get_term_link( $term );
			$nodes[] = array(
				'term'     => $term,
				'url'      => is_wp_error( $link ) ? '#' : $link,
				'children' => $build( $term_id ),
			);
		}
		return $nodes;
	};

	return $build( 0 );
}

/**
 * Count every node in a category tree.
 *
 * @param array $nodes Tree nodes.
 * @return int
 */
function ix_category_tree_count( $nodes ) {
	$count = 0;
	foreach ( $nodes as $node ) {
		$count++;
		if ( ! empty( $node['children'] ) ) {
			$count += ix_category_tree_count( $node['children'] );
		}
	}
	return $count;
}

/**
 * Price HTML for a raw amount.
 *
 * @param float $amount Amount.
 * @return string
 */
function ix_price( $amount ) {
	if ( function_exists( 'wc_price' ) ) {
		return wc_price( $amount );
	}
	return '<span class="woocommerce-Price-amount amount">' . number_format( (float) $amount, 2, ',', '.' ) . '&nbsp;د.م.</span>';
}

/**
 * Normalize a WooCommerce product for our card renderer.
 *
 * @param int $id Product ID.
 * @return array
 */
function ix_normalize_product( $id ) {
	$product = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
	if ( ! $product ) {
		return array();
	}

	$img = get_the_post_thumbnail_url( $id, 'woocommerce_thumbnail' );
	if ( ! $img ) {
		$img = ix_theme_img( 'products/acer-conceptd-ct300-1.jpg' );
	}

	$cat_name = '';
	$cat_url  = '';
	$terms    = get_the_terms( $id, 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$cat_name = $terms[0]->name;
		$cat_url  = get_term_link( $terms[0] );
	}

	$label = get_post_meta( $id, '_ix_label', true );
	if ( ! $label && $product->is_on_sale() ) {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
		if ( $regular > 0 && $sale > 0 ) {
			$label = '-' . round( ( ( $regular - $sale ) / $regular ) * 100 ) . '%';
		}
	}

	$price_html = $product->get_price_html();
	if ( ! $price_html ) {
		$price_html = '<span class="price">' . ix_price( (float) $product->get_price() ) . '</span>';
	}

	return array(
		'id'       => $id,
		'name'     => $product->get_name(),
		'cat'      => $cat_name,
		'cat_url'  => $cat_url,
		'url'      => get_permalink( $id ),
		'price'    => $price_html,
		'img'      => $img,
		'label'    => $label,
		'add_url'  => $product->add_to_cart_url(),
		'is_demo'  => false,
	);
}

/**
 * Products for a homepage group, with static demo fallback.
 *
 * @param string $group  Group key (informatique|smartphones|multimedia).
 * @param int    $limit  Number of products.
 * @param int    $offset Offset.
 * @return array
 */
function ix_products( $group, $limit = 12, $offset = 0 ) {
	$items = array();

	if ( post_type_exists( 'product' ) ) {
		$query = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => $limit,
				'offset'         => $offset,
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
				'meta_query'     => array(
					array(
						'key'   => '_ix_group',
						'value' => $group,
					),
				),
				'no_found_rows'  => true,
			)
		);
		foreach ( $query->posts as $post ) {
			$item = ix_normalize_product( $post->ID );
			if ( $item ) {
				$items[] = $item;
			}
		}
		wp_reset_postdata();
	}

	if ( empty( $items ) ) {
		$demo = ix_demo_products( $group );
		$items = array_slice( $demo, $offset, $limit );
	}

	return $items;
}

/**
 * Fetch a published product by its slug.
 *
 * Used by the homepage Inerboard promo so the panel always points at the
 * real catalogue entry instead of a hard-coded demo image.
 *
 * @param string $slug Product slug.
 * @return WC_Product|null
 */
function ix_product_by_slug( $slug ) {
	if ( ! function_exists( 'wc_get_product' ) || ! post_type_exists( 'product' ) ) {
		return null;
	}

	$posts = get_posts(
		array(
			'name'           => $slug,
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		)
	);

	return $posts ? wc_get_product( $posts[0]->ID ) : null;
}

/**
 * Published Inerboard screens, normalized for the compact promo cards.
 *
 * Keeps the homepage promo strictly on-brand: every card in the side grid is
 * an Inerboard interactive display, never a random catalogue product.
 *
 * @param int $limit Number of products.
 * @return array
 */
function ix_brand_products( $limit = 6 ) {
	$items = array();

	if ( ! function_exists( 'wc_get_product' ) || ! taxonomy_exists( 'pa_marque' ) ) {
		return $items;
	}

	$posts = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'pa_marque',
					'field'    => 'slug',
					'terms'    => array( 'inerboard' ),
				),
			),
			'no_found_rows'  => true,
		)
	);

	foreach ( $posts as $post ) {
		$item = ix_normalize_product( $post->ID );
		if ( $item ) {
			$items[] = $item;
		}
	}

	return $items;
}

/**
 * Render a product card.
 *
 * @param array  $p     Normalized product.
 * @param string $class Extra class.
 * @return void
 */
function ix_product_card( $p, $class = '' ) {
	if ( empty( $p ) ) {
		return;
	}
	$img = $p['img'];
	if ( $img && 0 === strpos( $img, 'products/' ) ) {
		$img = ix_theme_img( $img );
	}
	?>
	<div class="ix-card <?php echo esc_attr( $class ); ?>">
		<div class="ix-card-media">
			<a class="ix-card-img" href="<?php echo esc_url( $p['url'] ); ?>" aria-label="<?php echo esc_attr( $p['name'] ); ?>">
				<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $p['name'] ); ?>" loading="lazy" decoding="async" width="300" height="300">
			</a>
			<?php if ( ! empty( $p['label'] ) ) : ?>
				<span class="ix-card-label"><?php echo esc_html( $p['label'] ); ?></span>
			<?php endif; ?>
		</div>
		<div class="ix-card-body">
			<?php if ( ! empty( $p['cat'] ) ) : ?>
				<div class="ix-card-cat"><a href="<?php echo esc_url( $p['cat_url'] ); ?>"><?php echo esc_html( $p['cat'] ); ?></a></div>
			<?php endif; ?>
			<h3 class="ix-card-title"><a href="<?php echo esc_url( $p['url'] ); ?>"><?php echo esc_html( $p['name'] ); ?></a></h3>
		</div>
		<div class="ix-card-foot">
			<div class="ix-card-price price"><?php echo wp_kses_post( $p['price'] ); ?></div>
		</div>
	</div>
	<?php
}

/**
 * Mini product row (used in the hot deals panel and promo grid).
 *
 * @param array  $p    Normalized product.
 * @param string $type mini|promo.
 * @return void
 */
function ix_mini_product( $p, $type = 'promo' ) {
	if ( empty( $p ) ) {
		return;
	}
	$img = $p['img'];
	if ( $img && 0 === strpos( $img, 'products/' ) ) {
		$img = ix_theme_img( $img );
	}
	?>
	<a class="ix-mini ix-mini--<?php echo esc_attr( $type ); ?>" href="<?php echo esc_url( $p['url'] ); ?>">
		<span class="ix-mini-img"><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $p['name'] ); ?>" loading="lazy" decoding="async" width="65" height="74"></span>
		<span class="ix-mini-body">
			<span class="ix-mini-title"><?php echo esc_html( $p['name'] ); ?></span>
			<span class="ix-mini-price"><?php echo wp_kses_post( $p['price'] ); ?></span>
		</span>
	</a>
	<?php
}

/**
 * Deadline for the deals countdown.
 *
 * @return int Unix timestamp.
 */
function ix_deal_deadline() {
	$ts = (int) get_option( 'ix_deal_deadline' );
	if ( $ts < time() ) {
		$ts = time() + ( 49 * DAY_IN_SECONDS );
		update_option( 'ix_deal_deadline', $ts );
	}
	return $ts;
}

/**
 * French short month label from a timestamp.
 *
 * @param int $ts Timestamp.
 * @return array Day and month.
 */
function ix_date_parts( $ts ) {
	$months = array( 'JANV', 'FÉVR', 'MARS', 'AVR', 'MAI', 'JUIN', 'JUIL', 'AOÛT', 'SEPT', 'OCT', 'NOV', 'DÉC' );
	$month  = (int) wp_date( 'n', $ts );
	return array(
		'day'   => wp_date( 'd', $ts ),
		'month' => $months[ $month - 1 ],
		'long'  => wp_date( 'j F Y', $ts ),
	);
}

/**
 * Latest posts for the blog carousel.
 *
 * Only real published posts are returned: the carousel is hidden entirely when
 * the blog is empty, so no placeholder article is ever shown on the homepage.
 *
 * @param int $limit Number of posts.
 * @return array
 */
function ix_home_posts( $limit = 6 ) {
	$items = array();

	if ( post_type_exists( 'post' ) ) {
		$query = new WP_Query(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => $limit,
				'no_found_rows'  => true,
				'ignore_sticky_posts' => true,
			)
		);
		foreach ( $query->posts as $post ) {
			$thumb = get_the_post_thumbnail_url( $post->ID, 'large' );
			if ( ! $thumb ) {
				$thumb = ix_theme_img( 'blog/blog-1.jpg' );
			}
			$cats = get_the_category( $post->ID );
			$date = ix_date_parts( get_post_timestamp( $post ) );
			$is_demo = (bool) get_post_meta( $post->ID, '_ix_demo', true );
			$items[] = array(
				'title'  => get_the_title( $post ),
				'url'    => get_permalink( $post ),
				'img'    => $thumb,
				'cat'    => $cats ? $cats[0]->name : 'Actualités',
				'day'    => $date['day'],
				'month'  => $date['month'],
				'author' => $is_demo ? 'INERGIX' : get_the_author_meta( 'display_name', $post->post_author ),
				'avatar' => $is_demo ? ix_theme_img( 'icons/user.svg' ) : get_avatar_url( $post->post_author, array( 'size' => 36 ) ),
			);
		}
		wp_reset_postdata();
	}

	return $items;
}

/**
 * Render one blog card.
 *
 * @param array $post Post data.
 * @return void
 */
function ix_post_card( $post ) {
	$img = $post['img'];
	if ( $img && 0 === strpos( $img, 'blog/' ) ) {
		$img = ix_theme_img( $img );
	}
	$avatar = ! empty( $post['avatar'] ) ? $post['avatar'] : ix_theme_img( 'icons/user.svg' );
	?>
	<article class="ix-post">
		<a class="ix-post-media" href="<?php echo esc_url( $post['url'] ); ?>" aria-label="<?php echo esc_attr( $post['day'] . ' ' . $post['month'] . ' — ' . $post['title'] ); ?>">
			<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $post['title'] ); ?>" width="1200" height="742" loading="lazy" decoding="async">
			<span class="ix-post-date"><span class="ix-post-day"><?php echo esc_html( $post['day'] ); ?></span> <span class="ix-post-month"><?php echo esc_html( $post['month'] ); ?></span></span>
		</a>
		<div class="ix-post-body">
			<span class="ix-post-cat"><?php echo esc_html( $post['cat'] ); ?></span>
			<h3 class="ix-post-title"><a href="<?php echo esc_url( $post['url'] ); ?>"><?php echo esc_html( $post['title'] ); ?></a></h3>
			<div class="ix-post-meta">
				<span>Publié par <?php echo esc_html( $post['author'] ); ?></span>
				<?php if ( $avatar ) : ?>
					<img class="ix-post-avatar" src="<?php echo esc_url( $avatar ); ?>" alt="" width="18" height="18" loading="lazy" decoding="async">
				<?php endif; ?>
			</div>
			<a class="ix-post-more" href="<?php echo esc_url( $post['url'] ); ?>">Lire la suite</a>
		</div>
	</article>
	<?php
}
