<?php
/**
 * Inerboard page media: the top banner slides and the PDF brochure.
 *
 * Both are optional. The page falls back to a designed placeholder banner and
 * to a "coming soon" note on the PDF button, so the layout never breaks while
 * the client prepares the final assets.
 *
 * @package Inergix
 */

/**
 * ID of the Inerboard page.
 *
 * @return int
 */
function ix_brand_page_id() {
	static $id = null;

	if ( null !== $id ) {
		return $id;
	}

	$page = get_page_by_path( 'inerboard' );
	$id   = $page ? (int) $page->ID : 0;

	return $id;
}

/**
 * Banner slide IDs, in display order.
 *
 * Sources, first match wins: the multi-image meta, the legacy single-image
 * meta, then the page featured image.
 *
 * @return int[]
 */
function ix_brand_slide_ids() {
	$page_id = ix_brand_page_id();
	if ( ! $page_id ) {
		return array();
	}

	$ids = get_post_meta( $page_id, '_ix_brand_slide_ids', true );

	if ( is_string( $ids ) ) {
		$ids = explode( ',', $ids );
	}

	$ids = is_array( $ids ) ? array_values( array_filter( array_map( 'absint', $ids ) ) ) : array();

	if ( empty( $ids ) ) {
		$single = (int) get_post_meta( $page_id, '_ix_brand_slide_id', true );
		if ( $single ) {
			$ids = array( $single );
		}
	}

	if ( empty( $ids ) ) {
		$thumb = (int) get_post_thumbnail_id( $page_id );
		if ( $thumb ) {
			$ids = array( $thumb );
		}
	}

	return array_slice( $ids, 0, 6 );
}

/**
 * First banner slide ID (backward-compatible helper).
 *
 * @return int
 */
function ix_brand_slide_id() {
	$ids = ix_brand_slide_ids();

	return $ids ? (int) $ids[0] : 0;
}

/**
 * PDF brochure URL, or an empty string when none is set.
 *
 * @return string
 */
function ix_brand_pdf_url() {
	$page_id = ix_brand_page_id();
	if ( ! $page_id ) {
		return '';
	}

	$pdf_id = (int) get_post_meta( $page_id, '_ix_brand_pdf_id', true );
	if ( ! $pdf_id ) {
		return '';
	}

	$url = wp_get_attachment_url( $pdf_id );

	return $url ? $url : '';
}

/**
 * Register the media box on the Inerboard page only.
 *
 * @param WP_Post $post Current post.
 */
function ix_brand_media_box( $post ) {
	$template = get_post_meta( $post->ID, '_wp_page_template', true );

	if ( 'page-inerboard.php' !== $template && (int) $post->ID !== ix_brand_page_id() ) {
		return;
	}

	add_meta_box(
		'ix-brand-media',
		__( 'Inerboard — visuels et brochure', 'inergix' ),
		'ix_brand_media_box_html',
		'page',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes_page', 'ix_brand_media_box' );

/**
 * Render the media box.
 *
 * @param WP_Post $post Current post.
 */
function ix_brand_media_box_html( $post ) {
	$slide_ids = ix_brand_slide_ids();
	$pdf_id    = (int) get_post_meta( $post->ID, '_ix_brand_pdf_id', true );
	$pdf_url   = $pdf_id ? wp_get_attachment_url( $pdf_id ) : '';
	$data      = array();

	foreach ( $slide_ids as $slide_id ) {
		$thumb = wp_get_attachment_image_url( $slide_id, 'medium' );
		$full  = wp_get_attachment_image_url( $slide_id, 'full' );

		if ( ! $thumb ) {
			continue;
		}

		$data[] = array(
			'id'    => (int) $slide_id,
			'thumb' => $thumb,
			'url'   => $full ? $full : $thumb,
		);
	}

	wp_nonce_field( 'ix_brand_media', 'ix_brand_media_nonce' );
	?>
	<style>
		.ix-media-box hr { margin: 18px 0; border: 0; border-top: 1px solid #e5e5e5; }
		.ix-media-label { margin: 0 0 10px; }
		.ix-media-label span { color: #666; }
		.ix-media-grid { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; }
		.ix-media-thumb { position: relative; width: 168px; height: 84px; border: 1px solid #dcdcde; border-radius: 4px; background: #f6f7f7; overflow: hidden; }
		.ix-media-thumb img { display: block; width: 100%; height: 100%; object-fit: cover; }
		.ix-media-thumb button { position: absolute; top: 4px; right: 4px; width: 22px; height: 22px; padding: 0; border: 0; border-radius: 50%; background: rgba(0, 0, 0, 0.65); color: #fff; font-size: 14px; line-height: 22px; cursor: pointer; }
		.ix-media-thumb button:hover { background: #b32d2e; }
		.ix-media-empty { display: flex; align-items: center; min-height: 84px; padding: 0 12px; border: 1px dashed #c3c4c7; border-radius: 4px; color: #777; font-size: 12px; }
		.ix-media-hint { margin: 0 0 10px; color: #666; }
		.ix-media-preview { display: flex; align-items: center; min-height: 46px; margin-bottom: 10px; padding: 8px; border: 1px dashed #c3c4c7; border-radius: 4px; background: #fafafa; }
		.ix-media-preview a { word-break: break-all; }
		.ix-media-preview span { color: #777; font-size: 12px; }
	</style>
	<div class="ix-media-box">
		<div class="ix-media-field">
			<p class="ix-media-label">
				<strong><?php esc_html_e( 'Visuels du diaporama', 'inergix' ); ?></strong><br>
				<span><?php esc_html_e( 'Affichés en haut de la page Inerboard, dans l’ordre. Format conseillé : 1920 × 480 px (ou 2560 × 640 px) par image.', 'inergix' ); ?></span>
			</p>
			<input type="hidden" name="ix_brand_slide_ids" id="ix-brand-slide-ids" value="<?php echo esc_attr( implode( ',', wp_list_pluck( $data, 'id' ) ) ); ?>">
			<div class="ix-media-grid" data-ix-slide-grid>
				<?php if ( empty( $data ) ) : ?>
					<div class="ix-media-empty" data-ix-slide-empty><?php esc_html_e( 'Aucune image', 'inergix' ); ?></div>
				<?php endif; ?>
			</div>
			<p class="ix-media-hint"><?php esc_html_e( 'Le diaporama démarre automatiquement (5 s) et s’arrête au survol. 3 images suffisent pour un rendu optimal.', 'inergix' ); ?></p>
			<p>
				<button type="button" class="button button-primary" data-ix-pick-slides><?php esc_html_e( 'Choisir les images', 'inergix' ); ?></button>
				<button type="button" class="button-link-delete" data-ix-clear-slides<?php echo $data ? '' : ' hidden'; ?>><?php esc_html_e( 'Tout retirer', 'inergix' ); ?></button>
			</p>
			<script type="application/json" id="ix-brand-slides-data"><?php echo wp_json_encode( $data ); ?></script>
		</div>

		<hr>

		<div class="ix-media-field">
			<p class="ix-media-label">
				<strong><?php esc_html_e( 'Brochure PDF', 'inergix' ); ?></strong><br>
				<span><?php esc_html_e( 'Fichier servi par le bouton « Télécharger le PDF » du haut de page.', 'inergix' ); ?></span>
			</p>
			<input type="hidden" name="ix_brand_pdf_id" id="ix-brand-pdf-id" value="<?php echo esc_attr( $pdf_id ); ?>">
			<div class="ix-media-preview" data-ix-preview="pdf">
				<?php if ( $pdf_url ) : ?>
					<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( wp_basename( $pdf_url ) ); ?></a>
				<?php else : ?>
					<span><?php esc_html_e( 'Aucun fichier', 'inergix' ); ?></span>
				<?php endif; ?>
			</div>
			<p>
				<button type="button" class="button" data-ix-pick="pdf"><?php esc_html_e( 'Choisir un PDF', 'inergix' ); ?></button>
				<button type="button" class="button-link-delete" data-ix-clear="pdf"<?php echo $pdf_id ? '' : ' hidden'; ?>><?php esc_html_e( 'Retirer', 'inergix' ); ?></button>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Load the media frame on the Inerboard page editor.
 *
 * @param string $hook Current admin page.
 */
function ix_brand_media_admin_assets( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'page' !== $screen->post_type ) {
		return;
	}

	$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $post_id !== ix_brand_page_id() ) {
		return;
	}

	wp_enqueue_media();
	add_action( 'admin_print_footer_scripts', 'ix_brand_media_admin_js' );
}
add_action( 'admin_enqueue_scripts', 'ix_brand_media_admin_assets' );

/**
 * Media picker behaviour for the box.
 */
function ix_brand_media_admin_js() {
	?>
	<script>
	( function () {
		var input = document.getElementById( 'ix-brand-slide-ids' );
		var grid = document.querySelector( '[data-ix-slide-grid]' );
		var dataEl = document.getElementById( 'ix-brand-slides-data' );
		var clearAll = document.querySelector( '[data-ix-clear-slides]' );
		var slides = [];

		try {
			slides = JSON.parse( dataEl.textContent || '[]' ) || [];
		} catch ( e ) {
			slides = [];
		}

		function render() {
			if ( ! grid ) { return; }

			grid.textContent = '';

			if ( ! slides.length ) {
				var empty = document.createElement( 'div' );
				empty.className = 'ix-media-empty';
				empty.textContent = 'Aucune image';
				grid.appendChild( empty );
			}

			slides.forEach( function ( slide, index ) {
				var box = document.createElement( 'div' );
				box.className = 'ix-media-thumb';

				var img = document.createElement( 'img' );
				img.src = slide.thumb || slide.url;
				img.alt = '';
				box.appendChild( img );

				var remove = document.createElement( 'button' );
				remove.type = 'button';
				remove.setAttribute( 'aria-label', 'Retirer l’image ' + ( index + 1 ) );
				remove.textContent = '×';
				remove.addEventListener( 'click', function () {
					slides.splice( index, 1 );
					sync();
				} );
				box.appendChild( remove );

				grid.appendChild( box );
			} );

			if ( clearAll ) {
				clearAll.hidden = ! slides.length;
			}
		}

		function sync() {
			if ( input ) {
				input.value = slides.map( function ( slide ) { return slide.id; } ).join( ',' );
			}
			render();
		}

		var pick = document.querySelector( '[data-ix-pick-slides]' );

		if ( pick ) {
			pick.addEventListener( 'click', function () {
				var frame = wp.media( {
					title: 'Visuels du diaporama Inerboard',
					button: { text: 'Utiliser ces images' },
					library: { type: 'image' },
					multiple: true
				} );

				frame.on( 'open', function () {
					var selection = frame.state().get( 'selection' );

					slides.forEach( function ( slide ) {
						var attachment = wp.media.attachment( slide.id );
						if ( attachment ) {
							attachment.fetch();
							selection.add( attachment );
						}
					} );
				} );

				frame.on( 'select', function () {
					var chosen = frame.state().get( 'selection' ).toJSON();
					var known = {};

					slides.forEach( function ( slide ) { known[ slide.id ] = true; } );

					chosen.forEach( function ( attachment ) {
						if ( known[ attachment.id ] ) { return; }
						known[ attachment.id ] = true;

						slides.push( {
							id: attachment.id,
							thumb: attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url,
							url: attachment.url
						} );
					} );

					sync();
				} );

				frame.open();
			} );
		}

		if ( clearAll ) {
			clearAll.addEventListener( 'click', function () {
				slides = [];
				sync();
			} );
		}

		render();

		/* PDF brochure (single file). */
		document.querySelectorAll( '[data-ix-pick="pdf"]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				var frame = wp.media( {
					title: 'Brochure PDF Inerboard',
					button: { text: 'Utiliser ce fichier' },
					library: { type: 'application/pdf' },
					multiple: false
				} );

				frame.on( 'select', function () {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					var preview = document.querySelector( '[data-ix-preview="pdf"]' );

					document.getElementById( 'ix-brand-pdf-id' ).value = attachment.id;

					if ( preview ) {
						preview.textContent = '';
						var link = document.createElement( 'a' );
						link.href = attachment.url;
						link.target = '_blank';
						link.rel = 'noopener';
						link.textContent = attachment.filename || attachment.url.split( '/' ).pop();
						preview.appendChild( link );
					}

					var clear = document.querySelector( '[data-ix-clear="pdf"]' );
					if ( clear ) { clear.hidden = false; }
				} );

				frame.open();
			} );
		} );

		document.querySelectorAll( '[data-ix-clear="pdf"]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				document.getElementById( 'ix-brand-pdf-id' ).value = '';

				var preview = document.querySelector( '[data-ix-preview="pdf"]' );
				if ( preview ) {
					preview.textContent = '';
					var span = document.createElement( 'span' );
					span.textContent = 'Aucun fichier';
					preview.appendChild( span );
				}

				button.hidden = true;
			} );
		} );
	}() );
	</script>
	<?php
}

/**
 * Persist the slide IDs and the PDF attachment ID.
 *
 * @param int $post_id Post ID.
 */
function ix_brand_media_save( $post_id ) {
	if ( ! isset( $_POST['ix_brand_media_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['ix_brand_media_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'ix_brand_media' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw  = isset( $_POST['ix_brand_slide_ids'] ) ? sanitize_text_field( wp_unslash( $_POST['ix_brand_slide_ids'] ) ) : '';
	$ids  = array_values( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) );
	$ids  = array_slice( array_values( array_unique( $ids ) ), 0, 6 );

	if ( $ids ) {
		update_post_meta( $post_id, '_ix_brand_slide_ids', $ids );
	} else {
		delete_post_meta( $post_id, '_ix_brand_slide_ids' );
	}

	// The single-image meta is superseded by the slider.
	delete_post_meta( $post_id, '_ix_brand_slide_id' );

	$pdf_id = isset( $_POST['ix_brand_pdf_id'] ) ? absint( wp_unslash( $_POST['ix_brand_pdf_id'] ) ) : 0;

	if ( $pdf_id ) {
		update_post_meta( $post_id, '_ix_brand_pdf_id', $pdf_id );
	} else {
		delete_post_meta( $post_id, '_ix_brand_pdf_id' );
	}
}
add_action( 'save_post_page', 'ix_brand_media_save' );
