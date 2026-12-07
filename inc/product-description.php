<?php
/**
 * Product description presentation.
 *
 * The catalogue was migrated from the old site, so the long descriptions still
 * carry Word/Elementor paste artefacts: inline styles, fixed pixel widths,
 * several <h1>s per product, key/value pairs split across divs and tables up to
 * eight columns wide. This file rewrites that markup into a small, predictable
 * vocabulary — h3/h4, definition-list spec rows, responsive tables — and adds a
 * "En bref" summary plus a table of contents, so every product reads the same.
 *
 * @package Inergix
 */

defined( 'ABSPATH' ) || exit;

/**
 * Normalise a description and return what the product template renders.
 *
 * @param WC_Product $product Product.
 * @return array{html:string,toc:array<int,array{id:string,text:string}>}
 */
function inergix_product_description_data( $product ) {
	$long  = (string) $product->get_description();
	$short = (string) $product->get_short_description();

	$short_parts = inergix_desc_short_parts( $short );
	$intro       = inergix_desc_intro_html( $short_parts );

	if ( '' !== trim( wp_strip_all_tags( $long ) ) ) {
		$normalised = inergix_desc_normalize( $long );
		$html       = $intro . $normalised['html'];
		$toc        = $normalised['toc'];
	} elseif ( '' !== $intro ) {
		$html = $intro;
		$toc  = array();
	} else {
		$html = inergix_desc_empty_html( $product );
		$toc  = array();
	}

	return array(
		'html' => $html,
		'toc'  => $toc,
	);
}

/**
 * Parse a short description into quick facts and an intro sentence.
 *
 * @param string $short Raw short description.
 * @return array{facts:array<int,array{0:string,1:string}>,prose:string}
 */
function inergix_desc_short_parts( $short ) {
	$short = trim( (string) $short );
	if ( '' === $short ) {
		return array(
			'facts' => array(),
			'prose' => '',
		);
	}

	// Drop any price note: the shop never advertises prices in copy.
	$short = preg_replace( '/<p\b[^>]*>(?:(?!<\/p>).)*prix(?:(?!<\/p>).)*<\/p>/isu', '', $short );
	$short = preg_replace( '/<br\s*\/?>/i', "\n", $short );
	$short = preg_replace( '/<\/(?:p|li|div|h[1-6]|tr)>/i', "\n", $short );
	$short = preg_replace( '/<(?:p|li|div|h[1-6]|tr)\b[^>]*>/i', "\n", $short );

	$text = html_entity_decode( wp_strip_all_tags( $short ), ENT_QUOTES, 'UTF-8' );
	$text = str_replace( "\xC2\xA0", ' ', $text );
	$text = preg_replace( '/[ \t]+/u', ' ', $text );

	$facts  = array();
	$prose  = array();
	$lines  = preg_split( '/\R+/', $text );

	foreach ( $lines as $line ) {
		$line = trim( $line, " \t\n\r\0\x0B·-–—" );
		if ( '' === $line ) {
			continue;
		}
		if ( preg_match( '/\b(?:prix|tarif|mad|dhs?)\b/iu', $line ) ) {
			continue;
		}
		// A bare reference code is not prose: it needs a digit to qualify, so a
		// product name in capitals is not mistaken for one.
		if ( preg_match( '/^(?:[Rr]éf(?:érence|erence)?\.?\s*:?\s*)?(?=[A-Z0-9\-\/\.]*\d)[A-Z0-9][A-Z0-9\-\/\.]{4,}$/u', $line ) ) {
			continue;
		}
		if ( preg_match( '/^([^:：]{2,45})\s*[:：]\s*(.+)$/u', $line, $m ) ) {
			$facts[] = array( trim( $m[1] ), trim( $m[2] ) );
		} else {
			$prose[] = $line;
		}
	}

	if ( count( $facts ) < 2 ) {
		foreach ( $facts as $fact ) {
			$prose[] = $fact[0] . ' : ' . $fact[1];
		}
		$facts = array();
	}

	return array(
		'facts' => $facts,
		'prose' => implode( ' ', $prose ),
	);
}

/**
 * Build the "En bref" block and intro paragraph.
 *
 * @param array{facts:array<int,array{0:string,1:string}>,prose:string} $parts Short-description parts.
 * @return string
 */
function inergix_desc_intro_html( $parts ) {
	$html = '';

	if ( ! empty( $parts['facts'] ) ) {
		$html .= '<div class="ix-desc-facts"><p class="ix-desc-facts-title">' . esc_html__( 'En bref', 'inergix' ) . '</p><dl class="ix-desc-specs">';
		foreach ( $parts['facts'] as $fact ) {
			$html .= '<div class="ix-desc-spec"><dt>' . esc_html( $fact[0] ) . '</dt><dd>' . esc_html( $fact[1] ) . '</dd></div>';
		}
		$html .= '</dl></div>';
	}

	if ( '' !== $parts['prose'] ) {
		$html .= '<p class="ix-desc-lead">' . esc_html( $parts['prose'] ) . '</p>';
	}

	return $html;
}

/**
 * Friendly empty state for products that have no description at all.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function inergix_desc_empty_html( $product ) {
	$contact = ix_page_url( 'contact', home_url( '/contact/' ) );
	$contact = add_query_arg( 'produit', rawurlencode( $product->get_name() ), $contact );

	$html  = '<div class="ix-desc-empty">';
	$html .= '<p class="ix-desc-empty-eyebrow">' . esc_html__( 'Fiche produit', 'inergix' ) . '</p>';
	$html .= '<h3 class="ix-desc-empty-title">' . esc_html__( 'Disponible sur demande', 'inergix' ) . '</h3>';
	$html .= '<p>' . esc_html__( 'Notre équipe vous communique la fiche technique complète, les options de configuration et un devis personnalisé pour ce produit.', 'inergix' ) . '</p>';
	$html .= '<a class="ix-desc-empty-cta" href="' . esc_url( $contact ) . '">' . esc_html__( 'Demander la fiche technique', 'inergix' ) . '</a>';
	$html .= '</div>';

	return $html;
}

/**
 * Rewrite one description body.
 *
 * @param string $html Raw description HTML.
 * @return array{html:string,toc:array<int,array{id:string,text:string}>}
 */
function inergix_desc_normalize( $html ) {
	$html = trim( (string) $html );
	if ( '' === $html ) {
		return array(
			'html' => '',
			'toc'  => array(),
		);
	}

	// Drop comments, including Word's conditional comments, before parsing.
	$html = preg_replace( '/<!--.*?-->/s', '', $html );

	$loaded = inergix_desc_load( $html );
	$dom    = $loaded[0];
	$root   = $loaded[1];

	if ( ! $root ) {
		return array(
			'html' => wpautop( $html ),
			'toc'  => array(),
		);
	}

	// 1. Remove elements that never belong in a product description.
	foreach ( array( 'script', 'style', 'meta', 'link', 'form', 'input', 'button', 'iframe', 'object', 'embed', 'noscript' ) as $tag ) {
		foreach ( iterator_to_array( $root->getElementsByTagName( $tag ) ) as $node ) {
			if ( $node->parentNode ) {
				$node->parentNode->removeChild( $node );
			}
		}
	}

	// 2. Unwrap wrappers that only exist to carry inline styling.
	foreach ( array( 'span', 'font', 'section', 'article', 'header', 'footer', 'main', 'aside', 'center', 'big', 'small' ) as $tag ) {
		foreach ( iterator_to_array( $root->getElementsByTagName( $tag ) ) as $node ) {
			if ( $node->parentNode ) {
				inergix_desc_unwrap( $node );
			}
		}
	}

	// 3. Canon-style key/value lists become definition-list spec rows.
	foreach ( iterator_to_array( $root->getElementsByTagName( 'ul' ) ) as $ul ) {
		$rows = inergix_desc_canon_rows( $ul );
		if ( $rows ) {
			inergix_desc_replace_with_specs( $dom, $ul, $rows );
		}
	}

	// 4. Existing definition lists keep their pairs but get the same layout.
	foreach ( iterator_to_array( $root->getElementsByTagName( 'dl' ) ) as $dl ) {
		$rows = inergix_desc_dl_rows( $dl );
		if ( $rows ) {
			inergix_desc_replace_with_specs( $dom, $dl, $rows );
		}
	}

	// 5. Two-column tables are really spec tables: render them as rows.
	foreach ( iterator_to_array( $root->getElementsByTagName( 'table' ) ) as $table ) {
		if ( inergix_desc_table_is_kv( $table ) ) {
			$rows = inergix_desc_table_kv_rows( $table );
			if ( $rows ) {
				inergix_desc_replace_with_specs( $dom, $table, $rows );
			}
		}
	}

	// 5b. Tables grouped by a rowspan label (Inerboard screens) become
	// headed spec sections, which also feeds the summary.
	foreach ( iterator_to_array( $root->getElementsByTagName( 'table' ) ) as $table ) {
		if ( ! $table->parentNode ) {
			continue;
		}
		$groups = inergix_desc_table_groups( $table );
		if ( $groups ) {
			inergix_desc_replace_with_groups( $dom, $table, $groups );
		}
	}

	// 6. Remaining tables get responsive chrome and mobile labels.
	foreach ( iterator_to_array( $root->getElementsByTagName( 'table' ) ) as $table ) {
		if ( $table->parentNode ) {
			inergix_desc_decorate_table( $dom, $table );
		}
	}

	// 7. Headings inside table cells are labels, not sections.
	foreach ( iterator_to_array( $root->getElementsByTagName( '*' ) ) as $node ) {
		if ( ! preg_match( '/^h[1-6]$/', $node->nodeName ) ) {
			continue;
		}
		if ( ! inergix_desc_in_cell( $node, $root ) || ! $node->parentNode ) {
			continue;
		}
		$strong = $dom->createElement( 'strong' );
		while ( $node->firstChild ) {
			$strong->appendChild( $node->firstChild );
		}
		$node->parentNode->replaceChild( $strong, $node );
	}

	// 8. Flatten the heading scale: the page already owns the h2.
	$headings = array();
	foreach ( array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) as $tag ) {
		foreach ( $root->getElementsByTagName( $tag ) as $node ) {
			$headings[] = $node;
		}
	}

	$min_level = 6;
	foreach ( $headings as $heading ) {
		$min_level = min( $min_level, (int) substr( $heading->nodeName, 1 ) );
	}

	if ( $headings ) {
		$shift = 3 - $min_level;
		foreach ( $headings as $heading ) {
			$level = (int) substr( $heading->nodeName, 1 );
			$new   = max( 3, min( 4, $level + $shift ) );
			if ( $new === $level ) {
				continue;
			}
			$replacement = $dom->createElement( 'h' . $new );
			while ( $heading->firstChild ) {
				$replacement->appendChild( $heading->firstChild );
			}
			if ( $heading->parentNode ) {
				$heading->parentNode->replaceChild( $replacement, $heading );
			}
		}
	}

	// 9. Remove duplicated/junk headings left over from the old template.
	$junk = array( 'description', 'produits similaires', 'produits associés', 'produits connexes', 'vous aimerez aussi', 'related products' );
	foreach ( iterator_to_array( $root->getElementsByTagName( '*' ) ) as $node ) {
		if ( ! preg_match( '/^h[3-4]$/', $node->nodeName ) ) {
			continue;
		}
		$text = inergix_desc_text( $node );
		if ( '' === $text || in_array( mb_strtolower( $text, 'UTF-8' ), $junk, true ) ) {
			if ( $node->parentNode ) {
				$node->parentNode->removeChild( $node );
			}
		}
	}

	// 10. Short label paragraphs followed by a block are section titles.
	foreach ( iterator_to_array( $root->getElementsByTagName( 'p' ) ) as $p ) {
		if ( $p->getElementsByTagName( 'img' )->length || $p->getElementsByTagName( 'a' )->length || inergix_desc_in_cell( $p, $root ) ) {
			continue;
		}
		$text = inergix_desc_text( $p );
		if ( '' === $text || mb_strlen( $text ) > 48 || preg_match( '/[.!?;:…]$/u', $text ) ) {
			continue;
		}
		$next        = inergix_desc_next_element( $p );
		$followed_by = $next && in_array( $next->nodeName, array( 'table', 'dl', 'ul', 'ol' ), true );
		$only_strong = 1 === $p->childNodes->length && in_array( $p->firstChild->nodeName, array( 'strong', 'b' ), true );
		if ( ! $followed_by && ! $only_strong ) {
			continue;
		}
		$heading = $dom->createElement( 'h4' );
		while ( $p->firstChild ) {
			$heading->appendChild( $p->firstChild );
		}
		if ( $p->parentNode ) {
			$p->parentNode->replaceChild( $heading, $p );
		}
	}

	// 11. Drop empty wrappers and nbsp-only paragraphs.
	for ( $pass = 0; $pass < 3; $pass++ ) {
		$removed = false;
		foreach ( iterator_to_array( $root->getElementsByTagName( '*' ) ) as $node ) {
			$tag = strtolower( $node->nodeName );
			if ( ! in_array( $tag, array( 'p', 'div', 'span', 'li', 'ul', 'ol', 'dl', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'section', 'figure' ), true ) ) {
				continue;
			}
			foreach ( array( 'img', 'br', 'hr', 'table', 'ul', 'ol', 'dl', 'figure' ) as $keep ) {
				if ( $node->getElementsByTagName( $keep )->length ) {
					continue 2;
				}
			}
			$text = inergix_desc_text( $node );
			if ( '' !== $text ) {
				continue;
			}
			if ( $node->parentNode ) {
				$node->parentNode->removeChild( $node );
				$removed = true;
			}
		}
		if ( ! $removed ) {
			break;
		}
	}

	// 12. Strip every presentational attribute and unknown class.
	$allowed = array( 'href', 'src', 'alt', 'title', 'colspan', 'rowspan', 'data-label', 'role', 'tabindex', 'aria-label', 'loading', 'decoding', 'class', 'datetime', 'cite' );

	foreach ( iterator_to_array( $root->getElementsByTagName( '*' ) ) as $node ) {
		$names = array();
		foreach ( $node->attributes as $attribute ) {
			$names[] = $attribute->name;
		}

		foreach ( $names as $name ) {
			$lower = strtolower( $name );
			if ( 'class' === $lower ) {
				$class = trim( (string) $node->getAttribute( 'class' ) );
				if ( '' === $class || 0 !== strpos( $class, 'ix-desc-' ) ) {
					$node->removeAttribute( 'class' );
				}
				continue;
			}
			if ( ! in_array( $lower, $allowed, true ) ) {
				$node->removeAttribute( $name );
			}
		}

		if ( 'a' === strtolower( $node->nodeName ) ) {
			$href = trim( (string) $node->getAttribute( 'href' ) );
			if ( '' === $href || 0 === stripos( $href, 'javascript:' ) ) {
				inergix_desc_unwrap( $node );
			}
		}
	}

	// 13. Give section headings stable ids and collect the summary.
	$toc    = array();
	$h3s    = $root->getElementsByTagName( 'h3' );
	$h4s    = $root->getElementsByTagName( 'h4' );
	$source = array();

	if ( $h3s->length >= 2 ) {
		$source = iterator_to_array( $h3s );
	} elseif ( $h4s->length >= 2 ) {
		$source = iterator_to_array( $h4s );
	}

	$used = array();
	foreach ( $source as $heading ) {
		$text = inergix_desc_text( $heading );
		if ( '' === $text ) {
			continue;
		}
		$base = sanitize_title( remove_accents( $text ) );
		if ( '' === $base ) {
			$base = 'section';
		}
		$base = 'desc-' . $base;
		$id   = $base;
		$n    = 2;
		while ( isset( $used[ $id ] ) ) {
			$id = $base . '-' . $n;
			++$n;
		}
		$used[ $id ] = true;
		$heading->setAttribute( 'id', $id );

		if ( count( $toc ) < 16 ) {
			$toc[] = array(
				'id'   => $id,
				'text' => $text,
			);
		}
	}

	// 13. Serialise and run the normal content filters (wpautop, texturize…).
	$out = '';
	foreach ( $root->childNodes as $child ) {
		$out .= $dom->saveHTML( $child );
	}

	$out = trim( $out );
	if ( '' === $out ) {
		return array(
			'html' => '',
			'toc'  => array(),
		);
	}

	$out = apply_filters( 'the_content', $out );

	return array(
		'html' => $out,
		'toc'  => $toc,
	);
}

/**
 * Load an HTML fragment into a document, wrapped in a stable root.
 *
 * @param string $html Fragment.
 * @return array{0:DOMDocument,1:DOMElement|null}
 */
function inergix_desc_load( $html ) {
	$dom  = new DOMDocument( '1.0', 'UTF-8' );
	$prev = libxml_use_internal_errors( true );

	$dom->loadHTML(
		'<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="ix-desc-root">' . $html . '</div></body></html>',
		LIBXML_NOWARNING | LIBXML_NOERROR
	);

	libxml_clear_errors();
	libxml_use_internal_errors( $prev );

	$root = $dom->getElementById( 'ix-desc-root' );
	if ( ! $root ) {
		$xpath = new DOMXPath( $dom );
		$found = $xpath->query( '//*[@id="ix-desc-root"]' );
		$root  = $found && $found->length ? $found->item( 0 ) : null;
	}

	return array( $dom, $root );
}

/**
 * Collapsed text of a node, with non-breaking spaces normalised.
 *
 * @param DOMNode $node Node.
 * @return string
 */
function inergix_desc_text( $node ) {
	$text = str_replace( "\xC2\xA0", ' ', inergix_desc_text_nodes( $node ) );
	$text = preg_replace( '/\s+/u', ' ', $text );
	return trim( (string) $text );
}

/**
 * Collect text, turning <br> into a space so words do not run together.
 *
 * @param DOMNode $node Node.
 * @return string
 */
function inergix_desc_text_nodes( $node ) {
	$out = '';

	foreach ( $node->childNodes as $child ) {
		if ( $child instanceof DOMElement ) {
			if ( 'br' === strtolower( $child->nodeName ) ) {
				$out .= ' ';
				continue;
			}
			$out .= inergix_desc_text_nodes( $child );
		} elseif ( XML_TEXT_NODE === $child->nodeType || XML_CDATA_SECTION_NODE === $child->nodeType ) {
			$out .= $child->nodeValue;
		}
	}

	return $out;
}

/**
 * Unwrap an element, keeping its children in place.
 *
 * @param DOMNode $node Node.
 * @return void
 */
function inergix_desc_unwrap( $node ) {
	$parent = $node->parentNode;
	if ( ! $parent ) {
		return;
	}
	while ( $node->firstChild ) {
		$parent->insertBefore( $node->firstChild, $node );
	}
	$parent->removeChild( $node );
}

/**
 * True when a node lives inside a table cell.
 *
 * @param DOMNode    $node Node.
 * @param DOMElement $root Description root.
 * @return bool
 */
function inergix_desc_in_cell( $node, $root ) {
	$ancestor = $node->parentNode;

	while ( $ancestor && $ancestor !== $root ) {
		if ( in_array( strtolower( $ancestor->nodeName ), array( 'td', 'th' ), true ) ) {
			return true;
		}
		$ancestor = $ancestor->parentNode;
	}

	return false;
}

/**
 * Next element sibling, skipping whitespace text nodes.
 *
 * @param DOMNode $node Node.
 * @return DOMElement|null
 */
function inergix_desc_next_element( $node ) {
	$next = $node->nextSibling;
	while ( $next && XML_ELEMENT_NODE !== $next->nodeType ) {
		$next = $next->nextSibling;
	}
	return $next instanceof DOMElement ? $next : null;
}

/**
 * Direct child elements of a node with a given tag.
 *
 * @param DOMNode $node Parent.
 * @param string  $tag  Tag name.
 * @return array<int,DOMElement>
 */
function inergix_desc_children( $node, $tag ) {
	$out = array();
	foreach ( $node->childNodes as $child ) {
		if ( $child instanceof DOMElement && strtolower( $child->nodeName ) === $tag ) {
			$out[] = $child;
		}
	}
	return $out;
}

/**
 * True when an element carries a class fragment.
 *
 * @param DOMElement $node  Element.
 * @param string     $class Class fragment.
 * @return bool
 */
function inergix_desc_has_class( $node, $class ) {
	return false !== strpos( $node->getAttribute( 'class' ), $class );
}

/**
 * Canon product pages store specs as li > div.list-key + div.list-value.
 *
 * @param DOMElement $ul List.
 * @return array<int,array{0:string,1:string}>
 */
function inergix_desc_canon_rows( $ul ) {
	$rows = array();

	foreach ( inergix_desc_children( $ul, 'li' ) as $li ) {
		$key   = null;
		$value = null;

		foreach ( $li->getElementsByTagName( '*' ) as $node ) {
			if ( ! $node instanceof DOMElement ) {
				continue;
			}
			if ( null === $key && inergix_desc_has_class( $node, 'list-key' ) ) {
				$key = inergix_desc_text( $node );
			} elseif ( null === $value && inergix_desc_has_class( $node, 'list-value' ) ) {
				$value = inergix_desc_text( $node );
			}
		}

		if ( null === $key || '' === $key || null === $value || '' === $value ) {
			continue;
		}

		$rows[] = array( $key, $value );
	}

	return $rows;
}

/**
 * Read dt/dd pairs out of a definition list.
 *
 * @param DOMElement $dl Definition list.
 * @return array<int,array{0:string,1:string}>
 */
function inergix_desc_dl_rows( $dl ) {
	$rows    = array();
	$current = null;

	foreach ( $dl->childNodes as $child ) {
		if ( ! $child instanceof DOMElement ) {
			continue;
		}
		$tag = strtolower( $child->nodeName );
		if ( 'dt' === $tag ) {
			$current = inergix_desc_text( $child );
			continue;
		}
		if ( 'dd' === $tag && null !== $current && '' !== $current ) {
			$value = inergix_desc_text( $child );
			if ( '' !== $value ) {
				$rows[] = array( $current, $value );
			}
			$current = null;
		}
	}

	return $rows;
}

/**
 * A two-column, header-less table is a spec table.
 *
 * @param DOMElement $table Table.
 * @return bool
 */
function inergix_desc_table_is_kv( $table ) {
	if ( $table->parentNode && in_array( strtolower( $table->parentNode->nodeName ), array( 'td', 'th' ), true ) ) {
		return false;
	}

	$rows = iterator_to_array( $table->getElementsByTagName( 'tr' ) );
	if ( ! $rows ) {
		return false;
	}

	$data_rows = 0;
	$short_key = 0;

	foreach ( $rows as $row ) {
		$cells = array();
		foreach ( $row->childNodes as $child ) {
			if ( $child instanceof DOMElement && in_array( strtolower( $child->nodeName ), array( 'td', 'th' ), true ) ) {
				$cells[] = $child;
			}
		}

		if ( 2 !== count( $cells ) ) {
			return false;
		}
		foreach ( $cells as $cell ) {
			$colspan = (int) $cell->getAttribute( 'colspan' );
			$rowspan = (int) $cell->getAttribute( 'rowspan' );
			if ( $colspan > 1 || $rowspan > 1 ) {
				return false;
			}
		}
		if ( 'th' === strtolower( $cells[0]->nodeName ) || 'th' === strtolower( $cells[1]->nodeName ) ) {
			continue;
		}
		if ( '' === inergix_desc_text( $cells[1] ) ) {
			return false;
		}

		++$data_rows;
		if ( mb_strlen( inergix_desc_text( $cells[0] ) ) <= 90 ) {
			++$short_key;
		}
	}

	if ( 0 === $data_rows ) {
		return false;
	}

	return $short_key >= (int) ceil( $data_rows * 0.7 );
}

/**
 * Turn the rows of a two-column table into spec pairs.
 *
 * @param DOMElement $table Table.
 * @return array<int,array{0:string,1:string}>
 */
function inergix_desc_table_kv_rows( $table ) {
	$rows = array();

	foreach ( $table->getElementsByTagName( 'tr' ) as $row ) {
		$cells = array();
		foreach ( $row->childNodes as $child ) {
			if ( $child instanceof DOMElement && in_array( strtolower( $child->nodeName ), array( 'td', 'th' ), true ) ) {
				$cells[] = $child;
			}
		}
		if ( 2 !== count( $cells ) || 'th' === strtolower( $cells[0]->nodeName ) ) {
			continue;
		}
		$key   = inergix_desc_text( $cells[0] );
		$value = inergix_desc_text( $cells[1] );
		if ( '' === $key || '' === $value ) {
			continue;
		}
		$rows[] = array( $key, $value );
	}

	return $rows;
}

/**
 * Read a table whose first column is a rowspan group label.
 *
 * Inerboard descriptions use one table per screen, with the group ("Écran",
 * "Tactile", "Android"…) in a rowspan cell and key/value pairs beside it.
 *
 * @param DOMElement $table Table.
 * @return array<int,array{label:string,rows:array<int,array{0:string,1:string}>}>
 */
function inergix_desc_table_groups( $table ) {
	if ( $table->parentNode && in_array( strtolower( $table->parentNode->nodeName ), array( 'td', 'th' ), true ) ) {
		return array();
	}

	$rows = array();
	foreach ( $table->getElementsByTagName( 'tr' ) as $tr ) {
		$cells = array();
		foreach ( $tr->childNodes as $child ) {
			if ( $child instanceof DOMElement && in_array( strtolower( $child->nodeName ), array( 'td', 'th' ), true ) ) {
				$cells[] = $child;
			}
		}
		if ( $cells ) {
			$rows[] = $cells;
		}
	}

	if ( count( $rows ) < 3 ) {
		return array();
	}

	$groups    = array();
	$remaining = 0;

	foreach ( $rows as $index => $cells ) {
		if ( 'th' === strtolower( $cells[0]->nodeName ) ) {
			continue;
		}

		// A rowspan cell in the first column opens a new labelled group.
		if ( 3 === count( $cells ) && (int) $cells[0]->getAttribute( 'rowspan' ) >= 2 ) {
			$span  = (int) $cells[0]->getAttribute( 'rowspan' );
			$label = inergix_desc_text( $cells[0] );
			$key   = inergix_desc_text( $cells[1] );
			$value = inergix_desc_text( $cells[2] );

			if ( '' === $label || '' === $key || '' === $value ) {
				return array();
			}

			$groups[]  = array(
				'label' => $label,
				'rows'  => array( array( $key, $value ) ),
			);
			$remaining = $span - 1;
			continue;
		}

		// Header row ("Article / Description / Modèle").
		if ( 0 === $index && 3 === count( $cells ) ) {
			continue;
		}

		// Key/value row; the value may span the two remaining columns.
		if ( 2 === count( $cells ) ) {
			$key   = inergix_desc_text( $cells[0] );
			$value = inergix_desc_text( $cells[1] );

			if ( '' === $key || '' === $value || ! $groups ) {
				return array();
			}

			if ( $remaining > 0 ) {
				$groups[ count( $groups ) - 1 ]['rows'][] = array( $key, $value );
				--$remaining;
			} else {
				$last = count( $groups ) - 1;
				if ( '' !== $groups[ $last ]['label'] ) {
					$groups[] = array(
						'label' => '',
						'rows'  => array(),
					);
					++$last;
				}
				$groups[ $last ]['rows'][] = array( $key, $value );
			}
			continue;
		}

		return array();
	}

	if ( count( $groups ) < 2 ) {
		return array();
	}

	$total = 0;
	foreach ( $groups as $group ) {
		$total += count( $group['rows'] );
	}

	return $total >= 4 ? $groups : array();
}

/**
 * Replace a grouped table with headed definition-list sections.
 *
 * @param DOMDocument $dom    Document.
 * @param DOMElement  $table  Table.
 * @param array       $groups Grouped rows.
 * @return void
 */
function inergix_desc_replace_with_groups( $dom, $table, $groups ) {
	$parent = $table->parentNode;
	if ( ! $parent || ! $groups ) {
		return;
	}

	$fragment = $dom->createDocumentFragment();

	foreach ( $groups as $group ) {
		$label = $group['label'];

		// Rows after the last rowspan label still need a heading so they are
		// readable and reachable from the summary.
		if ( '' === $label ) {
			$label = __( 'Autres caractéristiques', 'inergix' );
		}

		$heading = $dom->createElement( 'h4' );
		$heading->appendChild( $dom->createTextNode( $label ) );
		$fragment->appendChild( $heading );

		$dl = $dom->createElement( 'dl' );
		$dl->setAttribute( 'class', 'ix-desc-specs' );

		foreach ( $group['rows'] as $row ) {
			$wrap = $dom->createElement( 'div' );
			$wrap->setAttribute( 'class', 'ix-desc-spec' );

			$dt = $dom->createElement( 'dt' );
			$dt->appendChild( $dom->createTextNode( $row[0] ) );

			$dd = $dom->createElement( 'dd' );
			$dd->appendChild( $dom->createTextNode( $row[1] ) );

			$wrap->appendChild( $dt );
			$wrap->appendChild( $dd );
			$dl->appendChild( $wrap );
		}

		$fragment->appendChild( $dl );
	}

	$parent->insertBefore( $fragment, $table );
	$parent->removeChild( $table );
}

/**
 * Replace a node with a definition-list spec block.
 *
 * @param DOMDocument $dom  Document.
 * @param DOMElement  $node Node to replace.
 * @param array       $rows Key/value pairs.
 * @return void
 */
function inergix_desc_replace_with_specs( $dom, $node, $rows ) {
	if ( ! $rows || ! $node->parentNode ) {
		return;
	}

	$dl = $dom->createElement( 'dl' );
	$dl->setAttribute( 'class', 'ix-desc-specs' );

	foreach ( $rows as $row ) {
		$wrap = $dom->createElement( 'div' );
		$wrap->setAttribute( 'class', 'ix-desc-spec' );

		$dt = $dom->createElement( 'dt' );
		$dt->appendChild( $dom->createTextNode( $row[0] ) );

		$dd = $dom->createElement( 'dd' );
		$dd->appendChild( $dom->createTextNode( $row[1] ) );

		$wrap->appendChild( $dt );
		$wrap->appendChild( $dd );
		$dl->appendChild( $wrap );
	}

	$node->parentNode->replaceChild( $dl, $node );
}

/**
 * Add responsive chrome to a table that stays a table.
 *
 * @param DOMDocument $dom   Document.
 * @param DOMElement  $table Table.
 * @return void
 */
function inergix_desc_decorate_table( $dom, $table ) {
	if ( $table->parentNode && in_array( strtolower( $table->parentNode->nodeName ), array( 'td', 'th' ), true ) ) {
		return;
	}

	$table->setAttribute( 'class', 'ix-desc-table' );

	$header  = array();
	$max_col = 0;
	$complex = false;

	$rows = iterator_to_array( $table->getElementsByTagName( 'tr' ) );
	foreach ( $rows as $row ) {
		$cells = array();
		foreach ( $row->childNodes as $child ) {
			if ( $child instanceof DOMElement && in_array( strtolower( $child->nodeName ), array( 'td', 'th' ), true ) ) {
				$cells[] = $child;
			}
		}
		$colspan = 0;
		foreach ( $cells as $cell ) {
			$span = (int) $cell->getAttribute( 'colspan' );
			if ( $span > 1 || (int) $cell->getAttribute( 'rowspan' ) > 1 ) {
				$complex = true;
			}
			$colspan += max( 1, $span );
		}
		$max_col = max( $max_col, $colspan );

		if ( ! $header && $cells && 'th' === strtolower( $cells[0]->nodeName ) ) {
			foreach ( $cells as $cell ) {
				$header[] = inergix_desc_text( $cell );
			}
		}
	}

	$stack = $header && ! $complex && $max_col <= 4;

	if ( $stack ) {
		$table->setAttribute( 'class', 'ix-desc-table ix-desc-table--stack' );

		foreach ( $rows as $row ) {
			$index = 0;
			foreach ( $row->childNodes as $child ) {
				if ( ! $child instanceof DOMElement || ! in_array( strtolower( $child->nodeName ), array( 'td', 'th' ), true ) ) {
					continue;
				}
				if ( 'td' === strtolower( $child->nodeName ) && isset( $header[ $index ] ) && '' !== $header[ $index ] ) {
					$child->setAttribute( 'data-label', $header[ $index ] );
				}
				++$index;
			}
		}
	}

	$wrap = $dom->createElement( 'div' );
	$wrap->setAttribute( 'class', 'ix-desc-table-wrap' );

	if ( ! $stack ) {
		$label = $header ? implode( ' / ', array_slice( array_filter( $header ), 0, 3 ) ) : __( 'Caractéristiques du produit', 'inergix' );
		$wrap->setAttribute( 'role', 'region' );
		$wrap->setAttribute( 'tabindex', '0' );
		$wrap->setAttribute( 'aria-label', $label );
	}

	$table->parentNode->insertBefore( $wrap, $table );
	$wrap->appendChild( $table );
}
