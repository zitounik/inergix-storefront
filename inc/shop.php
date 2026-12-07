<?php
/**
 * INERGIX shop: archive and single-product rendering helpers.
 *
 * The whole storefront (shop, every product category, every product page) is
 * rendered by the same templates and the same CSS so that the design is
 * identical on all 61 category archives and all 120 product pages.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Loop settings (per page / columns)
 * ---------------------------------------------------------------------- */

/**
 * Allowed products-per-page values, mirroring the demo toolbar.
 *
 * @return int[]
 */
function inergix_shop_per_page_options() {
	return array( 9, 12, 18, 24 );
}

/**
 * Allowed grid column counts.
 *
 * @return int[]
 */
function inergix_shop_columns_options() {
	return array( 3, 4 );
}

/**
 * Products per page for the current request.
 *
 * @return int
 */
function inergix_shop_per_page() {
	$options = inergix_shop_per_page_options();
	$value   = isset( $_GET['per_page'] ) ? absint( wp_unslash( $_GET['per_page'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! in_array( $value, $options, true ) ) {
		$value = 24;
	}

	return $value;
}
add_filter( 'loop_shop_per_page', 'inergix_shop_per_page', 20 );

/**
 * Grid columns for the current request.
 *
 * @return int
 */
function inergix_shop_columns() {
	$value = isset( $_GET['cols'] ) ? absint( wp_unslash( $_GET['cols'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! in_array( $value, inergix_shop_columns_options(), true ) ) {
		$value = 4;
	}

	return $value;
}
add_filter( 'loop_shop_columns', 'inergix_shop_columns', 20 );

/* -------------------------------------------------------------------------
 * URLs
 * ---------------------------------------------------------------------- */

/**
 * Canonical URL of the archive currently displayed.
 *
 * @return string
 */
function inergix_shop_archive_url() {
	if ( is_product_taxonomy() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				return $link;
			}
		}
	}

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}

	return home_url( '/' );
}

/**
 * Query args that must survive a toolbar click.
 *
 * @param array $extra Extra args.
 * @return array
 */
function inergix_shop_query_args( $extra = array() ) {
	$args = array();

	foreach ( $_GET as $key => $value ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$key = (string) $key;

		if ( 'orderby' === $key ) {
			$args['orderby'] = wc_clean( wp_unslash( $value ) );
		} elseif ( in_array( $key, array( 'per_page', 'cols' ), true ) ) {
			$args[ $key ] = absint( wp_unslash( $value ) );
		} elseif ( 0 === strpos( $key, 'filter_' ) ) {
			$args[ $key ] = wc_clean( wp_unslash( $value ) );
		}
	}

	return array_merge( $args, $extra );
}

/**
 * Build an archive URL keeping the active ordering.
 *
 * @param array $extra Extra args.
 * @return string
 */
function inergix_shop_filter_url( $extra = array() ) {
	return add_query_arg( inergix_shop_query_args( $extra ), inergix_shop_archive_url() );
}

/* -------------------------------------------------------------------------
 * Product data
 * ---------------------------------------------------------------------- */

/**
 * Deepest product category of a product (used for cards and breadcrumbs).
 *
 * @param int $product_id Product ID.
 * @return WP_Term|null
 */
function inergix_product_primary_category( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}

	$default = (int) get_option( 'default_product_cat' );
	$best    = null;
	$depth   = -1;

	foreach ( $terms as $term ) {
		if ( (int) $term->term_id === $default ) {
			continue;
		}

		$current = count( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );

		if ( $current > $depth ) {
			$best  = $term;
			$depth = $current;
		}
	}

	return $best ? $best : $terms[0];
}

/**
 * Gallery image IDs of a product, main image first.
 *
 * @param WC_Product $product Product.
 * @return int[]
 */
function inergix_product_gallery_ids( $product ) {
	$ids = array( $product->get_image_id() );
	$ids = array_merge( $ids, $product->get_gallery_image_ids() );
	$ids = array_map( 'absint', $ids );
	$ids = array_values( array_unique( array_filter( $ids ) ) );

	return $ids;
}

/**
 * Specification groups shown on the product page.
 *
 * @param WC_Product $product Product.
 * @return array
 */
function inergix_product_spec_groups( $product ) {
	$groups = array();

	$general = array();

	$category = inergix_product_primary_category( $product->get_id() );
	if ( $category ) {
		$general[] = array(
			'label' => 'Catégorie',
			'value' => $category->name,
		);
	}

	if ( $product->get_sku() ) {
		$general[] = array(
			'label' => 'Référence',
			'value' => $product->get_sku(),
		);
	}

	$general[] = array(
		'label' => 'Disponibilité',
		'value' => $product->is_in_stock() ? 'En stock' : 'Rupture de stock',
	);

	$groups[] = array(
		'title' => 'Informations générales',
		'icon'  => 'box',
		'rows'  => $general,
	);

	$facet_taxonomies = array( 'pa_marque', 'pa_color', 'pa_connectivite', 'pa_taille-ecran', 'pa_systeme' );

	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute->get_visible() ) {
			continue;
		}

		if ( $attribute->is_taxonomy() && in_array( $attribute->get_name(), $facet_taxonomies, true ) ) {
			continue;
		}

		if ( $attribute->is_taxonomy() ) {
			$values = wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) );
		} else {
			$values = $attribute->get_options();
		}

		$values = array_filter( array_map( 'trim', array_map( 'strval', (array) $values ) ) );

		if ( ! $values ) {
			continue;
		}

		$label = wc_attribute_label( $attribute->get_name() );

		$groups[] = array(
			'title' => $label,
			'icon'  => 'check',
			'rows'  => array(
				array(
					'label' => $label,
					'value' => implode( ', ', $values ),
				),
			),
		);
	}

	return $groups;
}

/**
 * Related products for the "Vous aimerez aussi" carousel.
 *
 * @param WC_Product $product Product.
 * @param int        $limit   Max products.
 * @return WC_Product[]
 */
function inergix_related_products( $product, $limit = 7 ) {
	$ids = wc_get_related_products( $product->get_id(), $limit );

	if ( empty( $ids ) ) {
		$args = array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'post__not_in'   => array( $product->get_id() ),
			'orderby'        => 'rand',
			'fields'         => 'ids',
			'no_found_rows'  => true,
		);

		$category = inergix_product_primary_category( $product->get_id() );
		if ( $category ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => $category->term_id,
				),
			);
		}

		$ids = get_posts( $args );
	}

	$products = array();

	foreach ( (array) $ids as $id ) {
		$related = wc_get_product( $id );
		if ( $related ) {
			$products[] = $related;
		}
	}

	return $products;
}

/**
 * Anchor sections of the product page (also used by the pill navigation).
 *
 * @param WC_Product $product Product.
 * @return array
 */
function inergix_product_sections( $product ) {
	$sections = array(
		array(
			'id'    => 'Information',
			'label' => 'Information',
		),
	);

	$sections[] = array(
		'id'    => 'Description',
		'label' => 'Description',
	);

	if ( inergix_product_spec_groups( $product ) ) {
		$sections[] = array(
			'id'    => 'Specifications',
			'label' => 'Spécifications',
		);
	}

	$sections[] = array(
		'id'    => 'Reviews',
		'label' => 'Avis clients',
	);

	return $sections;
}

/* -------------------------------------------------------------------------
 * Buy now
 * ---------------------------------------------------------------------- */

/**
 * Send "Commander maintenant" straight to the checkout.
 *
 * @param string $url Default redirect.
 * @return string
 */
function inergix_buy_now_redirect( $url ) {
	if ( ! empty( $_REQUEST['ix_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return wc_get_checkout_url();
	}

	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'inergix_buy_now_redirect', 20 );

/* -------------------------------------------------------------------------
 * Breadcrumb
 * ---------------------------------------------------------------------- */

/**
 * Breadcrumb trail for the current store page.
 *
 * @return array List of label/url pairs (last item has no url).
 */
function inergix_store_breadcrumb() {
	$items = array(
		array(
			'label' => 'Accueil',
			'url'   => home_url( '/' ),
		),
	);

	$term = null;

	if ( is_product() ) {
		$term = inergix_product_primary_category( get_the_ID() );
	} elseif ( is_product_taxonomy() ) {
		$queried = get_queried_object();
		if ( $queried instanceof WP_Term ) {
			$term = $queried;
		}
	}

	if ( $term instanceof WP_Term ) {
		$ancestors = array_reverse( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );

		foreach ( $ancestors as $ancestor_id ) {
			$ancestor = get_term( $ancestor_id, 'product_cat' );
			if ( $ancestor && ! is_wp_error( $ancestor ) ) {
				$items[] = array(
					'label' => $ancestor->name,
					'url'   => get_term_link( $ancestor ),
				);
			}
		}

		$items[] = array(
			'label' => $term->name,
			'url'   => is_product() ? get_term_link( $term ) : '',
		);
	} elseif ( ! is_product() ) {
		$items[] = array(
			'label' => 'Boutique',
			'url'   => '',
		);
	}

	if ( is_product() ) {
		$items[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	}

	return $items;
}

/**
 * Render the store breadcrumb.
 *
 * @return void
 */
function inergix_store_breadcrumb_html() {
	$items = inergix_store_breadcrumb();
	$last  = count( $items ) - 1;

	echo '<nav class="ix-crumb" aria-label="Fil d’Ariane">';

	foreach ( $items as $index => $item ) {
		if ( $index > 0 ) {
			echo '<span class="ix-crumb-delim" aria-hidden="true">/</span>';
		}

		if ( $item['url'] && $index !== $last ) {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
		} else {
			echo '<span class="ix-crumb-last">' . esc_html( $item['label'] ) . '</span>';
		}
	}

	echo '</nav>';
}

/* -------------------------------------------------------------------------
 * Product card (shared by the archive, related carousel and wishlist)
 * ---------------------------------------------------------------------- */

/**
 * Render one product card.
 *
 * The markup is the homepage `.ix-card` component; `shop.css` scopes the
 * measured demo values (7:8 media, 15px paddings, bordered footer…).
 *
 * @param WC_Product $product Product.
 * @param string     $class   Extra wrapper classes.
 * @param array      $args    Optional: image_size, badge, attributes.
 * @return void
 */
function inergix_shop_card( $product, $class = '', $args = array() ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$args = wp_parse_args(
		$args,
		array(
			'image_size' => 'woocommerce_thumbnail',
			'badge'      => '',
			'attributes' => array(),
		)
	);

	$extra = '';

	foreach ( (array) $args['attributes'] as $attr_name => $attr_value ) {
		$extra .= ' ' . sanitize_key( $attr_name ) . '="' . esc_attr( $attr_value ) . '"';
	}

	$id           = $product->get_id();
	$url          = get_permalink( $id );
	$name         = $product->get_name();
	$category     = inergix_product_primary_category( $id );
	$rating       = (float) $product->get_average_rating();
	$review_count = (int) $product->get_review_count();
	$rating_label = 0 === $review_count
		? '0 avis'
		: sprintf( '%1$s (%2$d avis)', number_format( $rating, 1 ), $review_count );

	$image_id = $product->get_image_id();
	$image    = $image_id
		? wp_get_attachment_image(
			$image_id,
			$args['image_size'],
			false,
			array(
				'loading' => 'lazy',
				'alt'     => $name,
			)
		)
		: '<img src="' . esc_url( wc_placeholder_img_src( 'woocommerce_thumbnail' ) ) . '" alt="' . esc_attr( $name ) . '" loading="lazy" decoding="async" />';

	?>
	<li class="ix-card ix-shop-card <?php echo esc_attr( $class ); ?>"<?php echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="ix-card-media">
			<a class="ix-card-img" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $name ); ?>">
				<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<?php if ( '' !== (string) $args['badge'] ) : ?>
				<span class="ix-card-label"><?php echo esc_html( $args['badge'] ); ?></span>
			<?php endif; ?>
		</div>
		<div class="ix-card-body">
			<div class="ix-card-meta">
				<?php if ( $category ) : ?>
					<div class="ix-card-cat"><a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a></div>
				<?php endif; ?>
			</div>
			<div class="ix-card-rating" aria-label="<?php echo esc_attr( $rating_label ); ?>">
				<span class="ix-stars" aria-hidden="true"><?php inergix_stars( $rating, 12 ); ?></span>
				<span class="ix-card-rating-count"><?php echo esc_html( $rating_label ); ?></span>
			</div>
			<h3 class="ix-card-title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a></h3>
		</div>
		<div class="ix-card-foot">
			<div class="ix-card-price price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
		</div>
	</li>
	<?php
}

/* -------------------------------------------------------------------------
 * Archive sidebar
 * ---------------------------------------------------------------------- */

/**
 * Product categories with at least one product.
 *
 * @return WP_Term[]
 */
function inergix_shop_categories() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	return $terms;
}

/**
 * Keep the WooCommerce price filter button at the demo's visible string.
 *
 * The drawer reproduces the reference pixel-for-pixel, including the button
 * width produced by the English word "Filter". The French aria-facing copy is
 * left untouched.
 *
 * @param string $translated Translated string.
 * @param string $text       Original string.
 * @param string $domain     Text domain.
 * @return string
 */
function inergix_shop_price_filter_label( $translated, $text, $domain ) {
	if ( 'woocommerce' === $domain && 'Filter' === $text && 'Filtrer' === $translated ) {
		return 'Filter';
	}

	return $translated;
}

/**
 * Provide paired French/demo widget titles without escaped HTML in the title.
 *
 * @param string $title Widget title.
 * @return string
 */
function inergix_shop_widget_title( $title ) {
	$titles = array(
		'Filtrer par prix' => '<span class="ix-widget-title-fr">Filtrer par prix</span><span class="ix-widget-title-demo">Filter by price</span>',
		'Filter by price'  => '<span class="ix-widget-title-fr">Filtrer par prix</span><span class="ix-widget-title-demo">Filter by price</span>',
		'Produits récents' => '<span class="ix-widget-title-fr">Produits récents</span><span class="ix-widget-title-demo">Recent products</span>',
		'Recent products'  => '<span class="ix-widget-title-fr">Produits récents</span><span class="ix-widget-title-demo">Recent products</span>',
	);

	return isset( $titles[ $title ] ) ? $titles[ $title ] : $title;
}

/* -------------------------------------------------------------------------
 * Layered navigation facets
 * ---------------------------------------------------------------------- */

/**
 * Facet definitions used by the sidebar and the mobile drawer.
 *
 * @return array
 */
function inergix_shop_facets() {
	return array(
		'brand'        => array(
			'key'      => 'brand',
			'title'    => 'Marque',
			'demo'     => 'Brand',
			'taxonomy' => 'pa_marque',
			'filter'   => 'filter_marque',
			'style'    => 'brand',
		),
		'color'        => array(
			'key'      => 'color',
			'title'    => 'Couleur',
			'demo'     => 'Color',
			'taxonomy' => 'pa_color',
			'filter'   => 'filter_color',
			'style'    => 'color',
		),
		'connectivity' => array(
			'key'      => 'connectivity',
			'title'    => 'Connectivité',
			'demo'     => 'Connectivity',
			'taxonomy' => 'pa_connectivite',
			'filter'   => 'filter_connectivite',
			'style'    => 'text',
		),
		'screen'       => array(
			'key'      => 'screen',
			'title'    => "Taille d'écran",
			'demo'     => 'Screen diagonal',
			'taxonomy' => 'pa_taille-ecran',
			'filter'   => 'filter_taille-ecran',
			'style'    => 'text',
		),
		'os'           => array(
			'key'      => 'os',
			'title'    => "Système d'exploitation",
			'demo'     => 'Operating system',
			'taxonomy' => 'pa_systeme',
			'filter'   => 'filter_systeme',
			'style'    => 'text',
		),
	);
}

/**
 * Terms for one facet, sorted naturally.
 *
 * @param string $taxonomy Taxonomy name.
 * @return WP_Term[]
 */
function inergix_shop_facet_terms( $taxonomy ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
			'orderby'    => 'none',
		)
	);

	if ( is_wp_error( $terms ) || ! $terms ) {
		return array();
	}

	usort(
		$terms,
		function ( $a, $b ) {
			return strnatcasecmp( $a->name, $b->name );
		}
	);

	return $terms;
}

/**
 * Product IDs matching the current archive, excluding one facet's own filter.
 *
 * Mirrors WooCommerce layered-nav behaviour: a facet counts its terms against
 * the category/search context plus every other active facet, but not its own
 * selection, so additional terms can still be added.
 *
 * @param string $exclude_taxonomy Taxonomy of the facet being counted.
 * @return int[]
 */
function inergix_shop_facet_base_ids( $exclude_taxonomy = '' ) {
	static $cache = array();

	// Excluding a facet with no active selection cannot change the result set,
	// so every such facet can share one cached query.
	if ( $exclude_taxonomy ) {
		foreach ( inergix_shop_facets() as $facet ) {
			if ( $facet['taxonomy'] === $exclude_taxonomy && ! inergix_shop_facet_active_slugs( $facet['filter'] ) ) {
				$exclude_taxonomy = '';
				break;
			}
		}
	}

	$key = $exclude_taxonomy . '|';

	foreach ( inergix_shop_facets() as $facet ) {
		$key .= $facet['taxonomy'] . '=' . implode( ',', inergix_shop_facet_active_slugs( $facet['filter'] ) ) . ';';
	}

	if ( is_product_taxonomy() ) {
		$queried = get_queried_object();
		if ( $queried instanceof WP_Term ) {
			$key .= '|' . $queried->taxonomy . ':' . $queried->term_id;
		}
	}

	if ( is_search() ) {
		$key .= '|s:' . get_search_query();
	}

	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}

	$tax_query = array( 'relation' => 'AND' );

	if ( is_product_taxonomy() ) {
		$queried = get_queried_object();
		if ( $queried instanceof WP_Term ) {
			$tax_query[] = array(
				'taxonomy' => $queried->taxonomy,
				'field'    => 'term_id',
				'terms'    => array( (int) $queried->term_id ),
			);
		}
	}

	foreach ( inergix_shop_facets() as $facet ) {
		if ( $facet['taxonomy'] === $exclude_taxonomy ) {
			continue;
		}

		$slugs = inergix_shop_facet_active_slugs( $facet['filter'] );
		if ( ! $slugs ) {
			continue;
		}

		$tax_query[] = array(
			'taxonomy' => $facet['taxonomy'],
			'field'    => 'slug',
			'terms'    => $slugs,
			'operator' => 'AND',
		);
	}

	$visibility = function_exists( 'wc_get_product_visibility_term_ids' ) ? wc_get_product_visibility_term_ids() : array();
	if ( ! empty( $visibility['exclude-from-catalog'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'term_taxonomy_id',
			'terms'    => array( (int) $visibility['exclude-from-catalog'] ),
			'operator' => 'NOT IN',
		);
	}

	$args = array(
		'post_type'              => 'product',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'ignore_sticky_posts'    => true,
		'update_post_term_cache' => false,
		'update_post_meta_cache' => false,
	);

	if ( count( $tax_query ) > 1 ) {
		$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	}

	if ( is_search() ) {
		$args['s'] = get_search_query();
	}

	$query = new WP_Query( $args );

	$cache[ $key ] = array_map( 'intval', $query->posts );

	return $cache[ $key ];
}

/**
 * Scoped product counts per term for one facet.
 *
 * @param string $taxonomy Taxonomy name.
 * @return array<int,int> Term ID => product count.
 */
function inergix_shop_facet_counts( $taxonomy ) {
	static $cache = array();

	if ( isset( $cache[ $taxonomy ] ) ) {
		return $cache[ $taxonomy ];
	}

	$ids = inergix_shop_facet_base_ids( $taxonomy );

	if ( ! $ids ) {
		$cache[ $taxonomy ] = array();
		return $cache[ $taxonomy ];
	}

	global $wpdb;

	$in_clause = implode( ',', array_map( 'intval', $ids ) );
	$rows      = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$wpdb->prepare(
			"SELECT tt.term_id, COUNT( DISTINCT tr.object_id ) AS c
			 FROM {$wpdb->term_relationships} tr
			 INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
			 WHERE tt.taxonomy = %s AND tr.object_id IN ( {$in_clause} )
			 GROUP BY tt.term_id",
			$taxonomy
		)
	);

	$counts = array();
	foreach ( (array) $rows as $row ) {
		$counts[ (int) $row->term_id ] = (int) $row->c;
	}

	$cache[ $taxonomy ] = $counts;

	return $cache[ $taxonomy ];
}

/**
 * Active slugs for a facet filter.
 *
 * @param string $filter Filter query key.
 * @return string[]
 */
function inergix_shop_facet_active_slugs( $filter ) {
	if ( empty( $_GET[ $filter ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return array();
	}

	$raw = wc_clean( wp_unslash( $_GET[ $filter ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	return array_values( array_filter( array_map( 'sanitize_title', explode( ',', $raw ) ) ) );
}

/**
 * URL that toggles one facet term.
 *
 * @param string   $filter Filter query key.
 * @param string   $slug   Term slug.
 * @param string[] $active Active slugs.
 * @return string
 */
function inergix_shop_facet_url( $filter, $slug, $active ) {
	$slugs = $active;

	if ( in_array( $slug, $slugs, true ) ) {
		$slugs = array_values( array_diff( $slugs, array( $slug ) ) );
	} else {
		$slugs[] = $slug;
	}

	$args = inergix_shop_query_args();
	unset( $args['paged'] );

	if ( $slugs ) {
		$args[ $filter ] = implode( ',', $slugs );
	} else {
		unset( $args[ $filter ] );
	}

	return add_query_arg( $args, inergix_shop_archive_url() );
}

/**
 * Swatch colour for a colour term.
 *
 * @param string $slug Term slug.
 * @param string $name Term name.
 * @return string
 */
function inergix_shop_color_hex( $slug, $name ) {
	$colors = array(
		'noir'    => '#000000',
		'black'   => '#000000',
		'blanc'   => '#ffffff',
		'white'   => '#ffffff',
		'gris'    => '#808080',
		'gray'    => '#808080',
		'grey'    => '#808080',
		'argent'  => '#c0c0c0',
		'silver'  => '#c0c0c0',
		'bleu'    => '#778195',
		'blue'    => '#778195',
		'rouge'   => '#b33a3a',
		'red'     => '#b33a3a',
		'vert'    => '#5b8a4a',
		'green'   => '#5b8a4a',
		'orange'  => '#d97b2b',
		'violet'  => '#6b4f8a',
		'purple'  => '#6b4f8a',
		'rose'    => '#d98a9a',
		'pink'    => '#d98a9a',
		'marron'  => '#6b4a2f',
		'brown'   => '#6b4a2f',
		'jaune'   => '#e0c341',
		'yellow'  => '#e0c341',
		'cyan'    => '#00a3a3',
		'magenta' => '#b52d7a',
	);

	$key = strtolower( $slug );
	if ( isset( $colors[ $key ] ) ) {
		return $colors[ $key ];
	}

	$key = sanitize_title( $name );

	return isset( $colors[ $key ] ) ? $colors[ $key ] : '#cccccc';
}

/**
 * Render one facet widget.
 *
 * @param array $facet Facet definition.
 * @return void
 */
function inergix_shop_facet_widget( $facet ) {
	$terms = inergix_shop_facet_terms( $facet['taxonomy'] );

	if ( ! $terms ) {
		return;
	}

	$active = inergix_shop_facet_active_slugs( $facet['filter'] );
	$counts = inergix_shop_facet_counts( $facet['taxonomy'] );

	$visible = array();
	foreach ( $terms as $term ) {
		$count = isset( $counts[ $term->term_id ] ) ? (int) $counts[ $term->term_id ] : 0;

		if ( $count > 0 || in_array( $term->slug, $active, true ) ) {
			$visible[] = array(
				'term'  => $term,
				'count' => $count,
			);
		}
	}

	if ( ! $visible ) {
		return;
	}
	?>
	<div class="ix-widget ix-widget--facet ix-widget--<?php echo esc_attr( $facet['key'] ); ?>">
		<h2 class="ix-widget-title"><span class="ix-widget-title-fr"><?php echo esc_html( $facet['title'] ); ?></span><span class="ix-widget-title-demo"><?php echo esc_html( $facet['demo'] ); ?></span></h2>
		<div class="ix-facet-scroll">
			<ul class="ix-facet-list ix-facet-list--<?php echo esc_attr( $facet['style'] ); ?>">
				<?php foreach ( $visible as $row ) : ?>
					<?php
					$term      = $row['term'];
					$is_active = in_array( $term->slug, $active, true );
					$url       = inergix_shop_facet_url( $facet['filter'], $term->slug, $active );
					?>
					<li class="ix-facet-item<?php echo $is_active ? ' is-active' : ''; ?>">
						<a class="ix-facet-link" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Filtrer par %s', 'inergix' ), $term->name ) ); ?>"<?php echo $is_active ? ' aria-current="true"' : ''; ?>>
							<?php if ( 'brand' === $facet['style'] ) : ?>
								<span class="ix-facet-swatch ix-facet-swatch--brand" aria-hidden="true"><?php echo esc_html( $term->name ); ?></span>
							<?php elseif ( 'color' === $facet['style'] ) : ?>
								<span class="ix-facet-swatch ix-facet-swatch--color" style="--ix-swatch: <?php echo esc_attr( inergix_shop_color_hex( $term->slug, $term->name ) ); ?>;" aria-hidden="true"><span class="ix-facet-swatch-inner"></span></span>
							<?php endif; ?>
							<span class="ix-facet-label"><?php echo esc_html( $term->name ); ?></span>
						</a>
						<span class="ix-facet-count"><?php echo esc_html( $row['count'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<?php
}

/**
 * Render the archive sidebar (grey card on desktop, drawer on tablet/mobile).
 *
 * @return void
 */
function inergix_shop_sidebar() {
	$categories = inergix_shop_categories();
	$current    = is_product_taxonomy() ? get_queried_object_id() : 0;
	$ancestors  = $current ? get_ancestors( $current, 'product_cat', 'taxonomy' ) : array();
	?>
	<aside id="ix-shop-filters" class="ix-shop-sidebar" aria-label="Filtres de la boutique">
		<div class="ix-shop-drawer-head">
			<span class="ix-shop-drawer-title" aria-hidden="true">Filtres</span>
			<button type="button" class="ix-shop-drawer-close" data-ix-filters-close aria-label="Fermer les filtres">
				<span class="ix-shop-drawer-close-icon" aria-hidden="true"></span>
				<span class="ix-shop-drawer-close-text" aria-hidden="true">Close</span>
			</button>
		</div>
		<div class="ix-shop-sidebar-inner">
			<div class="ix-shop-widgets">
				<?php if ( $categories ) : ?>
					<div class="ix-widget ix-widget--cats">
						<h2 class="ix-widget-title"><span class="ix-widget-title-fr">Catégories</span><span class="ix-widget-title-demo">Categories</span></h2>
						<ul class="ix-cat-list">
							<?php foreach ( $categories as $category ) : ?>
								<?php
								$is_active = ( (int) $category->term_id === (int) $current || in_array( (int) $category->term_id, array_map( 'intval', $ancestors ), true ) );
								?>
								<li class="ix-cat-item<?php echo $is_active ? ' is-active' : ''; ?>">
									<a class="ix-cat-link" href="<?php echo esc_url( get_term_link( $category ) ); ?>" title="<?php echo esc_attr( $category->name ); ?>">
										<span class="ix-cat-name"><?php echo esc_html( $category->name ); ?></span>
									</a>
									<span class="ix-cat-count"><?php echo esc_html( $category->count ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php
				if ( function_exists( 'wc_get_template' ) ) {
					add_filter( 'gettext', 'inergix_shop_price_filter_label', 10, 3 );
					add_filter( 'widget_title', 'inergix_shop_widget_title', 10, 1 );
					the_widget(
						'WC_Widget_Price_Filter',
						array(
							'title' => 'Filtrer par prix',
						),
						array(
							'before_widget' => '<div class="ix-widget ix-widget--price %s">',
							'after_widget'  => '</div>',
							'before_title'  => '<h2 class="ix-widget-title">',
							'after_title'   => '</h2>',
						)
					);

					foreach ( inergix_shop_facets() as $facet ) {
						inergix_shop_facet_widget( $facet );
					}

					the_widget(
						'WC_Widget_Recent_Products',
						array(
							'title'  => 'Produits récents',
							'number' => 4,
						),
						array(
							'before_widget' => '<div class="ix-widget ix-widget--recent %s">',
							'after_widget'  => '</div>',
							'before_title'  => '<h2 class="ix-widget-title">',
							'after_title'   => '</h2>',
						)
					);
					remove_filter( 'widget_title', 'inergix_shop_widget_title', 10 );
					remove_filter( 'gettext', 'inergix_shop_price_filter_label', 10 );
				}
				?>
			</div>
		</div>
	</aside>
	<div class="ix-shop-overlay" data-ix-filters-close hidden></div>
	<?php
}

/* -------------------------------------------------------------------------
 * Archive toolbar
 * ---------------------------------------------------------------------- */

/**
 * Per-page selector markup.
 *
 * @return void
 */
function inergix_shop_per_page_html() {
	$current = inergix_shop_per_page();
	$options = inergix_shop_per_page_options();
	$last    = count( $options ) - 1;
	?>
	<div class="ix-shop-perpage">
		<span class="ix-shop-perpage-label" aria-label="Afficher par page">Show</span>
		<?php foreach ( $options as $index => $option ) : ?>
			<a class="ix-shop-perpage-option<?php echo $option === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( inergix_shop_filter_url( array( 'per_page' => $option ) ) ); ?>" aria-current="<?php echo $option === $current ? 'true' : 'false'; ?>"><?php echo esc_html( $option ); ?></a>
			<?php if ( $index < $last ) : ?>
				<span class="ix-shop-perpage-sep" aria-hidden="true">/</span>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Column switcher markup.
 *
 * @return void
 */
function inergix_shop_view_html() {
	$current = inergix_shop_columns();
	?>
	<div class="ix-shop-view">
		<?php foreach ( array( 4, 3 ) as $cols ) : ?>
			<a class="ix-shop-view-btn<?php echo $cols === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( inergix_shop_filter_url( array( 'cols' => $cols ) ) ); ?>" aria-label="<?php echo esc_attr( $cols . ' colonnes' ); ?>" aria-current="<?php echo $cols === $current ? 'true' : 'false'; ?>"><?php echo ix_icon( 'grid-' . $cols, 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Render the archive toolbar.
 *
 * @return void
 */
function inergix_shop_toolbar() {
	?>
	<div class="ix-shop-toolbar">
		<button type="button" class="ix-shop-filter-btn" data-ix-filters aria-controls="ix-shop-filters" aria-expanded="false" aria-label="Afficher les filtres">
			<span class="ix-shop-filter-icon" aria-hidden="true"><?php echo ix_icon( 'filter', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="ix-shop-filter-text" aria-hidden="true">Filters</span>
		</button>
		<?php
		inergix_shop_per_page_html();
		inergix_shop_view_html();
		?>
		<div class="ix-shop-ordering">
			<?php woocommerce_catalog_ordering(); ?>
		</div>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * Pagination
 * ---------------------------------------------------------------------- */

/**
 * Page numbers to display (first 3, last 3, current ±2).
 *
 * @param int $current Current page.
 * @param int $total   Total pages.
 * @return array
 */
function inergix_pagination_items( $current, $total ) {
	$items = array();

	for ( $page = 1; $page <= $total; $page++ ) {
		if ( $page <= 3 || $page > $total - 3 || abs( $page - $current ) <= 2 ) {
			$items[] = $page;
		} elseif ( ! $items || 'dots' !== end( $items ) ) {
			$items[] = 'dots';
		}
	}

	return $items;
}

/**
 * Render the archive pagination.
 *
 * @return void
 */
function inergix_shop_pagination() {
	global $wp_query;

	$total = (int) $wp_query->max_num_pages;

	if ( $total < 2 ) {
		return;
	}

	$current = max( 1, (int) get_query_var( 'paged' ) );

	$link = function ( $page ) {
		return add_query_arg(
			inergix_shop_query_args(
				array_filter(
					array(
						'per_page' => 24 === inergix_shop_per_page() ? null : inergix_shop_per_page(),
						'cols'     => 4 === inergix_shop_columns() ? null : inergix_shop_columns(),
						'paged'    => $page > 1 ? $page : null,
					)
				)
			),
			inergix_shop_archive_url()
		);
	};

	?>
	<nav class="ix-pagination" aria-label="Pagination de la boutique">
		<?php if ( $current > 1 ) : ?>
			<a class="ix-page-link ix-page-arrow" href="<?php echo esc_url( $link( $current - 1 ) ); ?>" aria-label="Page précédente">&larr;</a>
		<?php else : ?>
			<span class="ix-page-link ix-page-arrow is-disabled" aria-hidden="true">&larr;</span>
		<?php endif; ?>

		<?php foreach ( inergix_pagination_items( $current, $total ) as $item ) : ?>
			<?php if ( 'dots' === $item ) : ?>
				<span class="ix-page-dots">…</span>
			<?php elseif ( (int) $item === $current ) : ?>
				<span class="ix-page-link is-active" aria-current="page"><?php echo esc_html( $item ); ?></span>
			<?php else : ?>
				<a class="ix-page-link" href="<?php echo esc_url( $link( (int) $item ) ); ?>"><?php echo esc_html( $item ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>

		<?php if ( $current < $total ) : ?>
			<a class="ix-page-link ix-page-arrow" href="<?php echo esc_url( $link( $current + 1 ) ); ?>" aria-label="Page suivante">&rarr;</a>
		<?php else : ?>
			<span class="ix-page-link ix-page-arrow is-disabled" aria-hidden="true">&rarr;</span>
		<?php endif; ?>
	</nav>
	<?php
}

/* -------------------------------------------------------------------------
 * Single product helpers
 * ---------------------------------------------------------------------- */

/**
 * Previous / next product links for the single navigation.
 *
 * @return array
 */
function inergix_product_nav() {
	$previous = get_previous_post();
	$next     = get_next_post();

	return array(
		'previous' => $previous ? get_permalink( $previous ) : '',
		'back'     => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ),
		'next'     => $next ? get_permalink( $next ) : '',
	);
}

/**
 * Stars markup for a rating (0–5).
 *
 * @param float $rating Rating.
 * @param int   $size   Icon size.
 * @return void
 */
function inergix_stars( $rating = 0, $size = 16 ) {
	$rating = (float) $rating;

	for ( $i = 1; $i <= 5; $i++ ) {
		$class = $i <= round( $rating ) ? 'is-on' : '';
		echo '<span class="ix-star ' . esc_attr( $class ) . '">' . ix_icon( 'star', $size ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
