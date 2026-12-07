<?php
/**
 * INERGIX child theme functions.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INERGIX_VERSION', '1.0.0' );

/**
 * Whether the current request is one of the hand-built inner pages.
 *
 * IDs: Services 27, À propos 28, Contact 29.
 *
 * @return bool
 */
function inergix_is_inner_page() {
	return is_page( array( 27, 28, 29 ) );
}

/**
 * Whether the current request is the hand-built FAQ page.
 *
 * @return bool
 */
function inergix_is_faq_page() {
	return is_page( 'faq' );
}

/**
 * Whether the current request is the all-categories index page.
 *
 * @return bool
 */
function inergix_is_categories_page() {
	return is_page( 'toutes-les-categories' );
}

/**
 * Whether the current request is the Inerboard brand page.
 *
 * @return bool
 */
function inergix_is_brand_page() {
	return is_page( 'inerboard' );
}

/**
 * Whether the current request is the customer account page.
 *
 * @return bool
 */
function inergix_is_account_page() {
	return is_page( 'mon-compte' );
}

/**
 * Theme setup.
 */
function inergix_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 40, 'width' => 250, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'inergix' ),
			'top'     => __( 'Menu haut de page', 'inergix' ),
		)
	);

	add_image_size( 'ix-card', 300, 300, true );
}
add_action( 'after_setup_theme', 'inergix_setup' );

/**
 * Keep WordPress' native lazy loading switched on.
 *
 * Elementor's "Optimized Image Loading" experiment (and LiteSpeed's media lazy
 * load) both hook `wp_lazy_loading_enabled` with `__return_false`, which removes
 * the `loading="lazy"` attribute from every image WordPress renders through
 * `wp_get_attachment_image()` / `wp_filter_content_tags()`. That silently leaves
 * blog archive thumbnails, product gallery thumbnails and cart thumbnails eager.
 *
 * Running at a late priority makes native lazy loading win. Every image on the
 * site is lazy-loaded; there are no eager exceptions.
 *
 * @param bool $default Whether lazy loading is enabled.
 * @return bool
 */
function inergix_enable_native_lazy_loading( $default ) {
	return true;
}
add_filter( 'wp_lazy_loading_enabled', 'inergix_enable_native_lazy_loading', 99 );

/**
 * Do not exempt any content image from lazy loading.
 *
 * WordPress defaults to omitting `loading="lazy"` on the first three content
 * images (see `wp_omit_loading_attr_threshold`). The site must lazy-load every
 * image, so the threshold is 0.
 *
 * @return int
 */
function inergix_lazy_load_omit_threshold() {
	return 0;
}
add_filter( 'wp_omit_loading_attr_threshold', 'inergix_lazy_load_omit_threshold' );

/**
 * Transparent 1x1 placeholder shown while an image waits for its turn.
 *
 * @return string
 */
function inergix_lazy_placeholder() {
	return 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
}

/**
 * Move one <img> tag's real source into `data-ix-src` and add a no-JS copy.
 *
 * @param string $tag      Complete <img ...> tag.
 * @param int    $deferred Counter of deferred images.
 * @return string
 */
function inergix_defer_img_tag( $tag, &$deferred ) {
	if ( preg_match( '/\bdata-ix-src\s*=/i', $tag ) ) {
		return $tag;
	}

	if ( ! preg_match( '/(?<![-\w])src\s*=\s*("([^"]*)"|\'([^\']*)\'|([^\s>]+))/i', $tag, $match ) ) {
		return $tag;
	}

	$src = '';

	foreach ( array( 2, 3, 4 ) as $index ) {
		if ( isset( $match[ $index ] ) && '' !== $match[ $index ] ) {
			$src = $match[ $index ];
			break;
		}
	}

	$src = html_entity_decode( $src, ENT_QUOTES, 'UTF-8' );

	if ( '' === $src || 0 === stripos( $src, 'data:' ) ) {
		return $tag;
	}

	$original = $tag;

	// Responsive candidates must be deferred as well, otherwise the browser
	// picks from srcset and downloads the image straight away.
	$tag = preg_replace( '/(?<![-\w])srcset\s*=\s*("[^"]*"|\'[^\']*\')/i', 'data-ix-srcset=$1', $tag, 1 );
	$tag = preg_replace( '/(?<![-\w])sizes\s*=\s*("[^"]*"|\'[^\']*\')/i', 'data-ix-sizes=$1', $tag, 1 );

	$tag = preg_replace(
		'/(?<![-\w])src\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i',
		'src="' . inergix_lazy_placeholder() . '" data-ix-src="' . esc_attr( $src ) . '"',
		$tag,
		1
	);

	if ( ! is_string( $tag ) ) {
		return $original;
	}

	// Mark the deferred image so CSS can fade it in once it starts loading.
	// The noscript copy above keeps the original class list, so a browser
	// without JavaScript never sees an animated image.
	$tag = preg_replace_callback(
		'/\bclass\s*=\s*(["\'])(.*?)\1/is',
		static function ( $m ) {
			return 'class="' . trim( $m[2] ) . ' ix-lazy"';
		},
		$tag,
		1
	);

	if ( ! preg_match( '/\bclass\s*=/i', (string) $tag ) ) {
		$tag = preg_replace( '/^<img\b/i', '<img class="ix-lazy"', (string) $tag, 1 );
	}

	++$deferred;

	// Without JavaScript the placeholder would stay empty, so the original tag
	// is kept as a fallback. Browsers with JavaScript never parse it.
	return $tag . '<noscript>' . $original . '</noscript>';
}

/**
 * Inline loader that swaps `data-ix-src` back into `src` at the viewport edge.
 *
 * Native `loading="lazy"` is kept on every image, but browsers preload lazy
 * images up to ~2000px ahead, which makes a long homepage look eager. This
 * loader is strict: an image is only requested when it touches the viewport,
 * so nothing below the fold is downloaded on load.
 *
 * The image fades in once it starts loading (`ix-lazy-done`), which makes the
 * lazy behaviour visible while scrolling.
 *
 * It is inline so it cannot be blocked or deferred, it falls back to loading
 * everything if IntersectionObserver is missing or throws, and a
 * MutationObserver covers images injected later (slider clones, AJAX carts,
 * gallery swaps).
 *
 * @return string
 */
function inergix_lazy_loader_script() {
	$placeholder = inergix_lazy_placeholder();

	return <<<HTML
<script id="ix-lazy-loader">
(function () {
	var SEL = 'img[data-ix-src]';
	var PH = '{$placeholder}';
	function mark(img) {
		if (!img || !img.classList) { return; }
		img.classList.add('ix-lazy-done');
	}
	function load(img) {
		if (!img || !img.getAttribute) { return; }
		var want = img.getAttribute('data-ix-src');
		if (!want) { mark(img); return; }
		var current = img.getAttribute('src') || '';
		var srcset = img.getAttribute('data-ix-srcset');
		var sizes = img.getAttribute('data-ix-sizes');
		img.removeAttribute('data-ix-src');
		img.removeAttribute('data-ix-srcset');
		img.removeAttribute('data-ix-sizes');
		// Another script already put a real image there (gallery, variations).
		if (current && current !== PH && current.indexOf('data:') !== 0) { mark(img); return; }
		img.addEventListener('load', function () { mark(img); });
		img.addEventListener('error', function () { mark(img); });
		if (srcset) { img.setAttribute('srcset', srcset); }
		if (sizes) { img.setAttribute('sizes', sizes); }
		img.setAttribute('src', want);
		if (img.complete && img.naturalWidth > 1) { mark(img); }
	}
	function each(root, fn) {
		if (!root || !root.querySelectorAll) { return; }
		var list = root.querySelectorAll(SEL);
		for (var i = 0; i < list.length; i++) { fn(list[i]); }
	}
	var io = null;
	try {
		if ('IntersectionObserver' in window) {
			io = new IntersectionObserver(function (entries) {
				for (var i = 0; i < entries.length; i++) {
					if (entries[i].isIntersecting) {
						io.unobserve(entries[i].target);
						load(entries[i].target);
					}
				}
			}, { rootMargin: '0px' });
		}
	} catch (e) { io = null; }
	function watch(img) { if (io) { io.observe(img); } else { load(img); } }
	each(document, watch);
	if ('MutationObserver' in window) {
		new MutationObserver(function (records) {
			for (var i = 0; i < records.length; i++) {
				var added = records[i].addedNodes;
				for (var j = 0; j < added.length; j++) {
					var node = added[j];
					if (node.nodeType !== 1) { continue; }
					if (node.tagName === 'IMG' && node.getAttribute('data-ix-src')) { watch(node); }
					else { each(node, watch); }
				}
			}
		}).observe(document.documentElement, { childList: true, subtree: true });
	}
})();
</script>
HTML;
}

/**
 * Force strict lazy loading on every <img> in the final page HTML.
 *
 * WordPress only controls images it renders itself. Markup that comes straight
 * from a template, a shortcode, WPForms, Elementor or a cached fragment can
 * still ship without a `loading` attribute (or with `eager`). This final pass
 * makes the rule absolute:
 *
 * 1. every image gets `loading="lazy"` and loses `loading` / `fetchpriority`
 *    values that contradict it;
 * 2. the real URL is moved to `data-ix-src` (and `srcset`/`sizes` to
 *    `data-ix-srcset` / `data-ix-sizes`) so nothing is downloaded until the
 *    inline loader decides the image is close to the viewport;
 * 3. a `<noscript>` copy keeps the image working without JavaScript.
 *
 * Scripts, styles, textareas, noscript blocks and comments are masked first so
 * `<img` strings inside code are never touched, and 1x1 tracking pixels are
 * left alone.
 *
 * @param string $html Full page HTML.
 * @return string
 */
function inergix_force_lazy_images( $html ) {
	if ( ! is_string( $html ) || '' === $html || false === stripos( $html, '<img' ) ) {
		return $html;
	}

	$masked = array();
	$html   = preg_replace_callback(
		'/<(script|style|textarea|noscript)\b[\s\S]*?<\/\1>|<!--[\s\S]*?-->/i',
		static function ( $matches ) use ( &$masked ) {
			$key            = '<!--IXMASK' . count( $masked ) . '-->';
			$masked[ $key ] = $matches[0];

			return $key;
		},
		$html
	);

	if ( ! is_string( $html ) ) {
		return $html;
	}

	$deferred = 0;

	$html = preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $matches ) use ( &$deferred ) {
			$tag = $matches[0];

			// 1x1 tracking pixels are not photos; leave them untouched.
			if (
				preg_match( '/\bwidth\s*=\s*["\']?1["\']?[\s>]/i', $tag ) &&
				preg_match( '/\bheight\s*=\s*["\']?1["\']?[\s>]/i', $tag )
			) {
				return $tag;
			}

			$tag = preg_replace( '/\sloading\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $tag );
			$tag = preg_replace( '/\sfetchpriority\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $tag );
			$tag = preg_replace( '/^<img\b/i', '<img loading="lazy"', (string) $tag, 1 );

			return inergix_defer_img_tag( (string) $tag, $deferred );
		},
		$html
	);

	if ( ! is_string( $html ) ) {
		return $html;
	}

	if ( $deferred > 0 && false !== stripos( $html, '</body>' ) ) {
		$script = inergix_lazy_loader_script();

		$html = preg_replace_callback(
			'/<\/body>/i',
			static function () use ( $script ) {
				return $script . '</body>';
			},
			$html,
			1
		);
	}

	return $masked ? strtr( $html, $masked ) : $html;
}

/**
 * Start the output buffer that runs inergix_force_lazy_images().
 */
function inergix_start_lazy_buffer() {
	if (
		is_admin() ||
		is_feed() ||
		is_robots() ||
		wp_doing_ajax() ||
		( defined( 'REST_REQUEST' ) && REST_REQUEST ) ||
		( defined( 'DOING_CRON' ) && DOING_CRON )
	) {
		return;
	}

	ob_start( 'inergix_force_lazy_images' );
}
add_action( 'template_redirect', 'inergix_start_lazy_buffer', 100 );

/**
 * Enqueue styles and scripts.
 */
function inergix_assets() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style(
		'inergix-fonts',
		'https://fonts.googleapis.com/css2?family=Albert+Sans:ital,wght@0,100..900;1,100..900&display=swap',
		array(),
		null
	);

	// The client Inerboard slider ships with Montserrat / Open Sans typography.
	if ( inergix_is_brand_page() ) {
		wp_enqueue_style(
			'inergix-brand-fonts',
			'https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;700&display=swap',
			array(),
			null
		);
	}

	$styles = array(
		'inergix-base'  => 'assets/css/base.css',
		'inergix-head'  => 'assets/css/header.css',
		'inergix-foot'  => 'assets/css/footer.css',
		'inergix-woo'   => 'assets/css/woocommerce.css',
		'inergix-mini'  => 'assets/css/mini-cart.css',
	);

	// Shared product-card component: homepage grids + the whole store.
	if ( is_front_page() || inergix_is_store_page() || inergix_is_brand_page() ) {
		$styles['inergix-cards'] = 'assets/css/cards.css';
	}
	if ( is_front_page() ) {
		$styles['inergix-home'] = 'assets/css/home.css';
	}
	if ( inergix_is_inner_page() ) {
		$styles['inergix-inner'] = 'assets/css/inner.css';
	}
	if ( inergix_is_faq_page() ) {
		$styles['inergix-faq'] = 'assets/css/faq.css';
	}
	if ( inergix_is_store_page() ) {
		$styles['inergix-shop'] = 'assets/css/shop.css';
	}
	if ( inergix_is_brand_page() ) {
		$styles['inergix-brand'] = 'assets/css/brand.css';
	}
	if ( inergix_is_account_page() ) {
		$styles['inergix-account'] = 'assets/css/account.css';
	}
	if ( is_404() ) {
		$styles['inergix-404'] = 'assets/css/404.css';
	}

	$deps = array( 'inergix-fonts' );
	foreach ( $styles as $handle => $file ) {
		$path = $dir . '/' . $file;
		wp_enqueue_style( $handle, $uri . '/' . $file, $deps, file_exists( $path ) ? filemtime( $path ) : INERGIX_VERSION );
		$deps = array( $handle );
	}

	$js = $dir . '/assets/js/main.js';
	$script_deps = array();

	if ( is_front_page() || inergix_is_brand_page() ) {
		$swiper = $dir . '/assets/js/vendor/swiper-bundle.min.js';
		wp_enqueue_script(
			'inergix-swiper',
			$uri . '/assets/js/vendor/swiper-bundle.min.js',
			array(),
			file_exists( $swiper ) ? filemtime( $swiper ) : '8.4.7',
			true
		);
		$script_deps[] = 'inergix-swiper';
	}

	wp_enqueue_script(
		'inergix-main',
		$uri . '/assets/js/main.js',
		$script_deps,
		file_exists( $js ) ? filemtime( $js ) : INERGIX_VERSION,
		true
	);

	if ( inergix_is_store_page() ) {
		$shop_js = $dir . '/assets/js/shop.js';

		wp_enqueue_script(
			'inergix-shop',
			$uri . '/assets/js/shop.js',
			array(),
			file_exists( $shop_js ) ? filemtime( $shop_js ) : INERGIX_VERSION,
			true
		);
	}

	if ( inergix_is_brand_page() ) {
		$brand_js = $dir . '/assets/js/brand.js';

		wp_enqueue_script(
			'inergix-brand',
			$uri . '/assets/js/brand.js',
			array(),
			file_exists( $brand_js ) ? filemtime( $brand_js ) : INERGIX_VERSION,
			true
		);
	}

	if ( inergix_is_account_page() ) {
		$account_js = $dir . '/assets/js/account.js';

		wp_enqueue_script(
			'inergix-account',
			$uri . '/assets/js/account.js',
			array(),
			file_exists( $account_js ) ? filemtime( $account_js ) : INERGIX_VERSION,
			true
		);

		wp_localize_script(
			'inergix-account',
			'ixAccountData',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'ix-account-nonce' ),
			)
		);
	}

	wp_localize_script(
		'inergix-main',
		'ixData',
		array(
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'cartUrl'  => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/panier/' ),
			'cartRest' => function_exists( 'WC' ) ? esc_url_raw( rest_url( 'wc/store/v1/cart' ) ) : '',
			'isRtl'    => is_rtl(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'inergix_assets' );

/**
 * Remove parent theme styling from the hand-built pages.
 */
function inergix_dequeue_parent_styles() {
	$is_account = inergix_is_account_page();

	if ( ! is_front_page() && ! inergix_is_inner_page() && ! inergix_is_faq_page() && ! inergix_is_categories_page() && ! inergix_is_brand_page() && ! $is_account ) {
		return;
	}
	global $wp_styles;
	if ( ! $wp_styles instanceof WP_Styles ) {
		return;
	}
	foreach ( (array) $wp_styles->queue as $handle ) {
		if ( empty( $wp_styles->registered[ $handle ]->src ) ) {
			continue;
		}
		$src = $wp_styles->registered[ $handle ]->src;

		if ( false !== strpos( $src, 'themes/astra/' ) ) {
			wp_dequeue_style( $handle );
			continue;
		}

		// The account page is fully themed; WooCommerce front styles would only
		// reintroduce its stock my-account look.
		if ( $is_account && ( 0 === strpos( $handle, 'woocommerce' ) || false !== strpos( $src, '/woocommerce/' ) ) ) {
			wp_dequeue_style( $handle );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'inergix_dequeue_parent_styles', 20 );

/**
 * Hide Astra's built-in page title on the inner pages: the hero carries the h1.
 *
 * @param bool $enabled Whether the title is printed.
 * @return bool
 */
function inergix_inner_page_title( $enabled ) {
	return ( inergix_is_inner_page() || inergix_is_account_page() ) ? false : $enabled;
}
add_filter( 'astra_the_title_enabled', 'inergix_inner_page_title' );

/**
 * Tag the customer account page so its dedicated stylesheet can scope styles.
 *
 * @param array $classes Body classes.
 * @return array
 */
function inergix_account_body_class( $classes ) {
	if ( inergix_is_account_page() ) {
		$classes[] = 'ix-account-page';
	}

	return $classes;
}
add_filter( 'body_class', 'inergix_account_body_class' );

/**
 * Add the missing archive heading on the blog index.
 *
 * Astra prints no archive header on the posts page, so the listing had no h1.
 * When the blog has no published article Astra prints nothing at all, so the
 * French empty state is rendered here and the layout stays in place for the
 * articles the client will add later.
 */
function inergix_blog_archive_heading() {
	if ( ! is_home() || is_front_page() ) {
		return;
	}

	$posts_page = (int) get_option( 'page_for_posts' );
	$title      = $posts_page ? get_the_title( $posts_page ) : '';

	if ( ! $title ) {
		$title = __( 'Blog', 'inergix' );
	}

	echo '<header class="ix-archive-head"><h1 class="ix-archive-title">' . esc_html( $title ) . '</h1></header>';

	if ( have_posts() ) {
		return;
	}

	echo '<section class="ix-blog-empty">';
	echo '<p class="ix-blog-empty__text">' . esc_html__( 'Aucun article pour le moment. Revenez bientôt.', 'inergix' ) . '</p>';
	echo '</section>';
}
add_action( 'astra_primary_content_top', 'inergix_blog_archive_heading' );

/**
 * French empty state when the blog has no published article yet.
 *
 * Astra prints its English "Nothing Found" block; the site is French, so the
 * message is replaced while the listing keeps its normal layout.
 *
 * @param array $strings Astra theme strings.
 * @return array
 */
function inergix_astra_empty_blog_strings( $strings ) {
	$strings['string-content-nothing-found-message'] = __( 'Aucun article pour le moment. Revenez bientôt.', 'inergix' );
	$strings['string-search-nothing-found']          = __( 'Aucun résultat', 'inergix' );
	$strings['string-search-nothing-found-message']  = __( 'Aucun résultat ne correspond à votre recherche. Essayez avec d’autres mots-clés.', 'inergix' );

	return $strings;
}
add_filter( 'astra_default_strings', 'inergix_astra_empty_blog_strings' );

require_once get_stylesheet_directory() . '/inc/helpers.php';
require_once get_stylesheet_directory() . '/inc/demo-content.php';
require_once get_stylesheet_directory() . '/inc/shop.php';
require_once get_stylesheet_directory() . '/inc/product-description.php';
require_once get_stylesheet_directory() . '/inc/brand-media.php';
require_once get_stylesheet_directory() . '/inc/account.php';
require_once get_stylesheet_directory() . '/inc/cart-checkout.php';
require_once get_stylesheet_directory() . '/inc/footer-account.php';

/**
 * Whether the current request is a WooCommerce store page rendered by
 * woocommerce.php (shop, product taxonomy or single product).
 *
 * @return bool
 */
function inergix_is_store_page() {
	if ( ! function_exists( 'is_shop' ) ) {
		return false;
	}

	return is_shop() || is_product_taxonomy() || is_product();
}

/**
 * Whether a product has no usable price and should be sold on request.
 *
 * The migrated catalog contains quote-only items (interactive displays, LED
 * walls) stored with an empty or zero price on the old site. They must not be
 * purchasable at 0 DH, and should read "Prix sur demande" instead of nothing.
 *
 * @param WC_Product|mixed $product Product object.
 * @return bool
 */
function inergix_is_quote_product( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return false;
	}

	$raw = $product->get_price( 'edit' );

	return '' === $raw || null === $raw || (float) $raw <= 0;
}

/**
 * Replace the empty/zero price with a French quote label.
 *
 * @param string               $price_html Formatted price HTML.
 * @param WC_Product|mixed     $product    Product object.
 * @return string
 */
function inergix_price_on_request( $price_html, $product ) {
	if ( ! inergix_is_quote_product( $product ) ) {
		return $price_html;
	}

	return '<span class="ix-price-quote">' . esc_html__( 'Prix sur demande', 'inergix' ) . '</span>';
}
add_filter( 'woocommerce_get_price_html', 'inergix_price_on_request', 20, 2 );

/**
 * Prevent ordering a quote-only product at 0 DH.
 *
 * @param bool             $purchasable Whether the product can be purchased.
 * @param WC_Product|mixed $product     Product object.
 * @return bool
 */
function inergix_quote_not_purchasable( $purchasable, $product ) {
	if ( inergix_is_quote_product( $product ) ) {
		return false;
	}

	return $purchasable;
}
add_filter( 'woocommerce_is_purchasable', 'inergix_quote_not_purchasable', 20, 2 );

/**
 * Hide the shipping line from order totals (thank-you page, emails, admin).
 *
 * Delivery is arranged by phone after the order is confirmed, so orders only
 * display product prices.
 *
 * @param array    $totals Order total rows.
 * @param WC_Order $order  Order object.
 * @return array
 */
function inergix_hide_order_shipping_total( $totals, $order ) {
	unset( $totals['shipping'] );

	return $totals;
}
add_filter( 'woocommerce_get_order_item_totals', 'inergix_hide_order_shipping_total', 20, 2 );

/**
 * Redirect retired URLs to their replacement page.
 *
 * The product-compare page and the wishlist page were dropped from the site,
 * but the addresses may still be linked or indexed, so send visitors to the
 * shop instead of a 404.
 *
 * @return void
 */
function inergix_redirect_retired_urls() {
	if ( is_admin() ) {
		return;
	}

	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$path    = trim( (string) wp_parse_url( $request, PHP_URL_PATH ), '/' );
	$base    = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );

	if ( '' !== $base && 0 === strpos( $path, $base . '/' ) ) {
		$path = trim( substr( $path, strlen( $base ) ), '/' );
	}

	$retired = array(
		'comparer'     => ix_shop_url(),
		'liste-envies' => ix_shop_url(),
	);

	if ( isset( $retired[ $path ] ) ) {
		wp_safe_redirect( $retired[ $path ], 301 );
		exit;
	}

	// Articles that were removed from the blog. Only used while the address is
	// really a 404, so a restored or re-created article keeps its own URL.
	if ( is_404() ) {
		$retired_posts = array(
			'test-du-nouveau-macbook-pro-avec-la-puce-m3',
			'playstation-5-slim-nouveautes-et-date-de-sortie',
			'top-5-des-aspirateurs-balais-les-plus-puissants',
			'comment-partager-un-airtag-apple-avec-dautres-personnes',
			'montres-connectees-2026-le-classement-des-meilleurs-modeles',
			'les-meilleures-tablettes-pour-le-travail-et-les-loisirs',
		);

		if ( in_array( $path, $retired_posts, true ) ) {
			wp_safe_redirect( home_url( '/blog/' ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'inergix_redirect_retired_urls', 1 );

/**
 * On-brand empty state for product categories that have no products yet.
 *
 * Replaces WooCommerce's bare "no products" notice so all 14 empty category
 * pages share the same card, copy and calls to action.
 */
function inergix_empty_category_state() {
	if ( ! is_product_taxonomy() ) {
		wc_no_products_found();
		return;
	}

	$term = get_queried_object();
	$name = ( $term && ! empty( $term->name ) ) ? $term->name : __( 'cette catégorie', 'inergix' );
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/boutique/' );
	$all  = home_url( '/toutes-les-categories/' );
	?>
	<div class="ix-empty-cat">
		<span class="ix-empty-cat-icon" aria-hidden="true">
			<svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
		</span>
		<h2 class="ix-empty-cat-title"><?php echo esc_html( sprintf( /* translators: %s: category name. */ __( 'Aucun produit dans « %s » pour le moment', 'inergix' ), $name ) ); ?></h2>
		<p class="ix-empty-cat-text"><?php esc_html_e( 'Notre catalogue évolue en permanence. Parcourez la boutique ou contactez-nous : nous vous aiderons à trouver la solution adaptée à votre projet.', 'inergix' ); ?></p>
		<div class="ix-empty-cat-actions">
			<a class="button" href="<?php echo esc_url( $shop ); ?>"><?php esc_html_e( 'Voir la boutique', 'inergix' ); ?></a>
			<a class="ix-empty-cat-link" href="<?php echo esc_url( $all ); ?>"><?php esc_html_e( 'Toutes les catégories', 'inergix' ); ?></a>
		</div>
	</div>
	<?php
}
remove_action( 'woocommerce_no_products_found', 'wc_no_products_found' );
add_action( 'woocommerce_no_products_found', 'inergix_empty_category_state' );

/**
 * Give every product a Description tab.
 *
 * Nine migrated products have no long description, which left their tab bar
 * with only "Avis (0)". A neutral fallback keeps the product layout consistent
 * across the whole catalogue.
 *
 * @param array $tabs Product tabs.
 * @return array
 */
function inergix_product_description_tab( $tabs ) {
	if ( ! is_product() || ! empty( $tabs['description'] ) ) {
		return $tabs;
	}

	$tabs['description'] = array(
		'title'    => __( 'Description', 'woocommerce' ),
		'priority' => 10,
		'callback' => 'inergix_product_description_fallback',
	);

	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'inergix_product_description_tab', 20 );

/**
 * Fallback copy for products without a long description.
 */
function inergix_product_description_fallback() {
	echo '<p>' . esc_html__( 'Ce produit est disponible sur demande. Contactez notre équipe pour obtenir la fiche technique complète, les options de configuration et un devis personnalisé.', 'inergix' ) . '</p>';
}

/**
 * Refresh the header cart badge through WooCommerce AJAX fragments.
 *
 * @param array $fragments Fragments keyed by selector.
 * @return array
 */
function inergix_cart_count_fragment( $fragments ) {
	ob_start();
	?>
	<span class="ix-cart-count ix-cart-badge"><?php echo esc_html( ix_cart_count() ); ?></span>
	<?php
	$fragments['.ix-cart-count'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'inergix_cart_count_fragment' );

/**
 * Body classes.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function inergix_body_classes( $classes ) {
	$classes[] = 'inergix-theme';
	if ( is_front_page() ) {
		$classes[] = 'ix-front';
	}
	if ( inergix_is_inner_page() ) {
		$classes[] = 'ix-inner-page';
	}
	if ( inergix_is_faq_page() ) {
		$classes[] = 'ix-faq-page';
	}
	if ( inergix_is_categories_page() ) {
		$classes[] = 'ix-categories-page';
	}
	if ( inergix_is_brand_page() ) {
		$classes[] = 'ix-brand-page';
	}
	if ( inergix_is_store_page() ) {
		$classes[] = 'ix-shop-page';
	}
	if ( is_404() ) {
		$classes[] = 'ix-404-page';
	}
	return $classes;
}
add_filter( 'body_class', 'inergix_body_classes' );

/**
 * Keep the default Astra container out of our custom front page.
 */
function inergix_front_page_template( $template ) {
	if ( is_front_page() ) {
		$custom = get_stylesheet_directory() . '/front-page.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	return $template;
}
add_filter( 'frontpage_template', 'inergix_front_page_template' );

/**
 * Presentation video used by the reserved Inerboard homepage promo slot.
 *
 * The MP4 is stored in uploads so it can be replaced without a theme deploy.
 *
 * @param string $url Existing video URL, if any.
 * @return string
 */
function inergix_home_promo_video_url( $url ) {
	if ( '' !== trim( (string) $url ) ) {
		return $url;
	}

	return content_url( '/uploads/2026/inerboard-video.mp4' );
}
add_filter( 'ix_home_promo_video_url', 'inergix_home_promo_video_url' );

/**
 * Poster frame for the Inerboard homepage video.
 *
 * @param string $url Existing poster URL, if any.
 * @return string
 */
function inergix_home_promo_video_poster( $url ) {
	if ( '' !== trim( (string) $url ) ) {
		return $url;
	}

	return content_url( '/uploads/2026/inerboard-video-poster.jpg' );
}
add_filter( 'ix_home_promo_video_poster', 'inergix_home_promo_video_poster' );

/**
 * Meta description for the homepage (only when no SEO plugin handles it).
 */
function inergix_meta_description() {
	if ( ! is_front_page() ) {
		return;
	}
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}
	$description = get_bloginfo( 'description' );
	if ( ! $description ) {
		$description = 'INERGIX, boutique en ligne de matériel informatique, smartphones et multimédia au Maroc : PC portables, PC de bureau, tablettes, écrans et accessoires. Conseil personnalisé et service après-vente réactif.';
	}
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
}
add_action( 'wp_head', 'inergix_meta_description', 1 );

/**
 * Early connection hints for the Google Fonts used on every page.
 */
function inergix_font_preconnect() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'inergix_font_preconnect', 0 );

/**
 * Whether a Yoast schema graph already contains a given node type.
 *
 * @param array  $graph Yoast schema graph.
 * @param string $type  Schema type to look for.
 * @return bool
 */
function inergix_seo_schema_has_type( $graph, $type ) {
	foreach ( (array) $graph as $node ) {
		if ( ! is_array( $node ) || empty( $node['@type'] ) ) {
			continue;
		}
		foreach ( (array) $node['@type'] as $node_type ) {
			if ( 0 === strcasecmp( (string) $node_type, $type ) ) {
				return true;
			}
		}
	}
	return false;
}

/**
 * Complete the existing Yoast Organization/LocalBusiness node and add Product
 * data only when no SEO plugin has already emitted a Product node. An Offer is
 * added only when the live WooCommerce price is a positive number.
 *
 * No reviews, delivery claims, opening hours, coordinates, ICE/RC or social
 * profiles are invented. Prices come directly from the live WooCommerce product.
 *
 * @param array  $graph   Yoast schema graph.
 * @param object $context Yoast meta-tags context.
 * @return array
 */
function inergix_seo_schema_graph( $graph, $context ) {
	if ( ! is_array( $graph ) ) {
		return $graph;
	}

	foreach ( $graph as &$node ) {
		if ( ! is_array( $node ) || empty( $node['@type'] ) ) {
			continue;
		}
		$is_org = false;
		foreach ( (array) $node['@type'] as $node_type ) {
			if ( 0 === strcasecmp( (string) $node_type, 'Organization' ) ) {
				$is_org = true;
				break;
			}
		}
		if ( ! $is_org ) {
			continue;
		}
		if ( empty( $node['telephone'] ) ) {
			$node['telephone'] = '+212 522 992 910';
		}
		if ( empty( $node['email'] ) ) {
			$node['email'] = 'contact@inergix.ma';
		}
		if ( empty( $node['address'] ) ) {
			$node['address'] = array(
				'@type'          => 'PostalAddress',
				'streetAddress'  => '45 Lot GUYNEMER, Bureau 3',
				'addressLocality' => 'Casablanca',
				'postalCode'     => '20200',
				'addressCountry' => 'MA',
			);
		}

		// Reuse the existing Yoast Organization node; no duplicate node is added.
		$types = array_values( array_unique( array_map( 'strval', (array) $node['@type'] ) ) );
		if ( ! in_array( 'LocalBusiness', $types, true ) ) {
			$types[]       = 'LocalBusiness';
			$node['@type'] = $types;
		}
		if ( empty( $node['name'] ) ) {
			$node['name'] = get_bloginfo( 'name' );
		}
		if ( empty( $node['url'] ) ) {
			$node['url'] = trailingslashit( home_url( '/' ) );
		}
		if ( empty( $node['logo'] ) ) {
			$node['logo'] = get_stylesheet_directory_uri() . '/assets/img/logo.png';
		}
	}
	unset( $node );

	if ( ! function_exists( 'wc_get_product' ) || ! function_exists( 'is_product' ) || ! is_product() ) {
		return $graph;
	}
	if ( inergix_seo_schema_has_type( $graph, 'Product' ) ) {
		return $graph;
	}

	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product || ! $product->get_id() ) {
		return $graph;
	}

	$raw_price = $product->get_price();
	$price     = '';
	$has_price = false;
	if ( '' !== $raw_price && null !== $raw_price ) {
		$price = function_exists( 'wc_format_decimal' )
			? wc_format_decimal( $raw_price, 2 )
			: number_format( (float) $raw_price, 2, '.', '' );
		$has_price = '' !== $price && (float) $price > 0;
	}

	$product_id  = $product->get_id();
	$product_url = get_permalink( $product_id );
	if ( ! $product_url ) {
		return $graph;
	}

	$description = wp_strip_all_tags( $product->get_short_description() );
	if ( '' === trim( (string) $description ) ) {
		$description = wp_strip_all_tags( $product->get_description() );
	}
	$description = trim( preg_replace( '/\s+/', ' ', (string) $description ) );
	if ( function_exists( 'mb_substr' ) && mb_strlen( $description ) > 300 ) {
		$description = mb_substr( $description, 0, 297 ) . '…';
	} elseif ( strlen( $description ) > 300 ) {
		$description = substr( $description, 0, 297 ) . '…';
	}

	$image = array();
	$image_id = $product->get_image_id();
	if ( $image_id ) {
		$src = wp_get_attachment_image_src( $image_id, 'full' );
		if ( $src && ! empty( $src[0] ) ) {
			$image = array(
				'@type'  => 'ImageObject',
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
			);
		}
	}

	$org_id = ! empty( $context->site_url ) ? $context->site_url . '#organization' : home_url( '/' ) . '#organization';
	$schema = array(
		'@type' => 'Product',
		'@id'   => $product_url . '#product',
		'name'  => wp_strip_all_tags( $product->get_name() ),
		'url'   => $product_url,
	);

	// Never output an Offer (or a 0.00 price) when no usable price exists.
	if ( $has_price ) {
		if ( $product->is_in_stock() ) {
			$availability = 'https://schema.org/InStock';
		} elseif ( method_exists( $product, 'is_on_backorder' ) && $product->is_on_backorder() ) {
			$availability = 'https://schema.org/BackOrder';
		} else {
			$availability = 'https://schema.org/OutOfStock';
		}

		$schema['offers'] = array(
			'@type'         => 'Offer',
			'@id'           => $product_url . '#offer',
			'url'           => $product_url,
			'price'         => $price,
			'priceCurrency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'MAD',
			'availability'  => $availability,
			'seller'        => array( '@id' => $org_id ),
		);
	}

	$sku = $product->get_sku();
	if ( $sku ) {
		$schema['sku'] = $sku;
	}
	if ( $image ) {
		$schema['image'] = $image;
	}
	if ( '' !== $description ) {
		$schema['description'] = $description;
	}

	$graph[] = $schema;
	return $graph;
}
add_filter( 'wpseo_schema_graph', 'inergix_seo_schema_graph', 10, 2 );

/**
 * Default 1200x630 share image for the five main public pages.
 *
 * The URL is intentionally empty until the client supplies the final image.
 * A filter is used so the URL can be set without editing Yoast or core files.
 *
 * @return string
 */
function inergix_default_share_image_url() {
	return (string) apply_filters( 'inergix_share_image_url', '' );
}

/**
 * Pages that use the default share image: home, Boutique, Contact,
 * À propos and Services.
 *
 * @return bool
 */
function inergix_is_default_share_page() {
	if ( is_front_page() ) {
		return true;
	}
	return is_page( array( 10, 29, 28, 27 ) );
}

/**
 * MIME type derived from the configured share image URL.
 *
 * @return string
 */
function inergix_share_image_mime() {
	$url = inergix_default_share_image_url();
	if ( '' === $url ) {
		return '';
	}
	$ext = strtolower( (string) pathinfo( (string) parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
	if ( 'png' === $ext ) {
		return 'image/png';
	}
	if ( 'webp' === $ext ) {
		return 'image/webp';
	}
	return 'image/jpeg';
}

/**
 * Replace Yoast's shared image data on the target pages only.
 * While no image is configured, this also stops the home page from falling
 * back to partner-inergix.png.
 *
 * @param object $presentation Yoast presentation.
 * @return object
 */
function inergix_share_presentation( $presentation ) {
	if ( ! inergix_is_default_share_page() ) {
		return $presentation;
	}

	$url = inergix_default_share_image_url();
	if ( '' === $url ) {
		$presentation->open_graph_images = array();
		return $presentation;
	}

	$presentation->open_graph_images = array(
		array(
			'url'    => $url,
			'width'  => 1200,
			'height' => 630,
			'type'   => inergix_share_image_mime(),
		),
	);
	return $presentation;
}
add_filter( 'wpseo_frontend_presentation', 'inergix_share_presentation', 20, 1 );

/**
 * Force the prepared 1200x630 dimensions when the share image is set.
 *
 * @param int $width Current width.
 * @return int
 */
function inergix_share_og_width( $width ) {
	if ( inergix_is_default_share_page() && '' !== inergix_default_share_image_url() ) {
		return 1200;
	}
	return $width;
}
add_filter( 'wpseo_opengraph_image_width', 'inergix_share_og_width', 20, 1 );

/**
 * Force the prepared 1200x630 dimensions when the share image is set.
 *
 * @param int $height Current height.
 * @return int
 */
function inergix_share_og_height( $height ) {
	if ( inergix_is_default_share_page() && '' !== inergix_default_share_image_url() ) {
		return 630;
	}
	return $height;
}
add_filter( 'wpseo_opengraph_image_height', 'inergix_share_og_height', 20, 1 );

/**
 * Keep the Open Graph image type consistent with the supplied file.
 *
 * @param string $type Current MIME type.
 * @return string
 */
function inergix_share_og_type( $type ) {
	if ( inergix_is_default_share_page() && '' !== inergix_default_share_image_url() ) {
		return inergix_share_image_mime();
	}
	return $type;
}
add_filter( 'wpseo_opengraph_image_type', 'inergix_share_og_type', 20, 1 );

/**
 * Use the same prepared image for Twitter cards on the target pages.
 *
 * @param string $image Current Twitter image URL.
 * @return string
 */
function inergix_share_twitter_image( $image ) {
	if ( ! inergix_is_default_share_page() ) {
		return $image;
	}
	return inergix_default_share_image_url();
}
add_filter( 'wpseo_twitter_image', 'inergix_share_twitter_image', 20, 1 );
