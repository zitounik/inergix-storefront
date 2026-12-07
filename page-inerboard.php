<?php
/**
 * Template Name: Inerboard (marque)
 *
 * Brand landing page for the Inerboard interactive displays: the whole range,
 * with no category sidebar and no partner block.
 *
 * @package Inergix
 */

require_once get_stylesheet_directory() . '/inc/inerboard-usecases.php';

get_header();

$ix_contact_url = ix_page_url( 'contact', home_url( '/contact/' ) );
$ix_phone       = '+212 522 992 910';
$ix_phone_href  = 'tel:+212522992910';
$ix_page_url    = get_permalink();
$ix_slide_ids   = ix_brand_slide_ids();
$ix_pdf_url     = ix_brand_pdf_url();
if ( ! $ix_pdf_url ) {
	$ix_pdf_url = home_url( '/wp-content/uploads/2026/inerboard-brochure.pdf' );
}

$ix_items = array();

if ( function_exists( 'wc_get_product' ) && taxonomy_exists( 'pa_marque' ) ) {
	$ix_posts = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'pa_marque',
					'field'    => 'slug',
					'terms'    => array( 'inerboard' ),
				),
			),
		)
	);

	foreach ( $ix_posts as $ix_post ) {
		$ix_product = wc_get_product( $ix_post->ID );

		if ( ! $ix_product ) {
			continue;
		}

		$ix_terms = wp_get_post_terms( $ix_post->ID, 'pa_taille-ecran', array( 'fields' => 'names' ) );
		$ix_size  = 0;
		$ix_label = '';

		if ( $ix_terms && ! is_wp_error( $ix_terms ) ) {
			$ix_label = $ix_terms[0];
			$ix_size  = (int) preg_replace( '/[^0-9]/', '', $ix_label );
		}

		$ix_items[] = array(
			'product' => $ix_product,
			'size'    => $ix_size,
			'label'   => $ix_label,
		);
	}

	usort(
		$ix_items,
		static function ( $a, $b ) {
			return $a['size'] <=> $b['size'];
		}
	);
}

$ix_count  = count( $ix_items );
$ix_sizes  = array();
$ix_hero   = 0;
$ix_hero_name = '';
$ix_figure = 0;
$ix_figure_name = '';
$ix_figure_size = 0;

foreach ( $ix_items as $ix_item ) {
	if ( $ix_item['size'] && ! in_array( $ix_item['size'], $ix_sizes, true ) ) {
		$ix_sizes[] = $ix_item['size'];
	}

	if ( 98 === $ix_item['size'] ) {
		$ix_hero      = (int) $ix_item['product']->get_image_id();
		$ix_hero_name = $ix_item['product']->get_name();
	}

	if ( 75 === $ix_item['size'] ) {
		$ix_figure      = (int) $ix_item['product']->get_image_id();
		$ix_figure_name = $ix_item['product']->get_name();
		$ix_figure_size = $ix_item['size'];
	}
}

if ( ! $ix_hero && $ix_count ) {
	$ix_hero      = (int) $ix_items[ $ix_count - 1 ]['product']->get_image_id();
	$ix_hero_name = $ix_items[ $ix_count - 1 ]['product']->get_name();
}

if ( ! $ix_figure ) {
	$ix_figure      = $ix_hero;
	$ix_figure_name = $ix_hero_name;
	$ix_figure_size = $ix_count ? $ix_items[ $ix_count - 1 ]['size'] : 0;
}

$ix_count_label = 1 === $ix_count ? '1 écran' : $ix_count . ' écrans';
$ix_range_label = '';

if ( $ix_sizes ) {
	$ix_range_label = sprintf(
		'%d diagonales, de %d à %d pouces.',
		count( $ix_sizes ),
		min( $ix_sizes ),
		max( $ix_sizes )
	);
}

$ix_usp = array(
	array(
		'icon'  => 'screen',
		'title' => '4K UHD',
		'text'  => '3840 × 2160, 450 nits, format 16:9.',
	),
	array(
		'icon'  => 'touch',
		'title' => 'Tactile multipoint',
		'text'  => 'Écriture au doigt ou au stylet, à plusieurs.',
	),
	array(
		'icon'  => 'layers',
		'title' => 'Android + OPS',
		'text'  => 'Système intégré, module Windows en option.',
	),
	array(
		'icon'  => 'share',
		'title' => 'Partage sans fil',
		'text'  => 'Diffusion depuis un PC, une tablette ou un mobile.',
	),
);

$ix_features = array(
	array(
		'icon'  => 'screen',
		'title' => 'Une image nette en toutes conditions',
		'text'  => 'Dalle 4K UHD de 450 nits : les supports, les schémas et les vidéos restent lisibles même dans une salle lumineuse.',
	),
	array(
		'icon'  => 'touch',
		'title' => 'Une écriture naturelle',
		'text'  => 'Le tactile multipoint reconnaît le doigt comme le stylet : annotez, soulignez et travaillez à plusieurs sur le même écran.',
	),
	array(
		'icon'  => 'layers',
		'title' => 'Android et Windows sur le même écran',
		'text'  => 'Démarrez directement sous Android, ou ajoutez un module OPS pour retrouver vos logiciels Windows métier.',
	),
	array(
		'icon'  => 'share',
		'title' => 'Un partage d’écran instantané',
		'text'  => 'Projetez sans fil depuis un ordinateur, une tablette ou un téléphone, sans câble supplémentaire ni logiciel lourd.',
	),
);

$ix_uses = ix_inerboard_uses();

/**
 * Connectivity and collaboration details from the Inerboard product sheet.
 */
$ix_connect = array(
	array(
		'icon'  => 'wifi',
		'title' => 'Connexion Wi-Fi',
		'text'  => 'Connectez l’écran à votre réseau sans fil, sans câble superflu.',
	),
	array(
		'icon'  => 'bluetooth',
		'title' => 'Connexion Bluetooth',
		'text'  => 'Associez vos accessoires et appareils en quelques secondes.',
	),
	array(
		'icon'  => 'screen',
		'title' => 'Écran partagé',
		'text'  => 'Diffusez le contenu d’un ordinateur, d’une tablette ou d’un mobile.',
	),
	array(
		'icon'  => 'layers',
		'title' => 'Whiteboard et autres programmes',
		'text'  => 'Utilisez simultanément le tableau blanc et vos applications métier.',
	),
	array(
		'icon'  => 'download',
		'title' => 'Google Play',
		'text'  => 'Téléchargez toutes vos applications favorites depuis le store Android.',
	),
	array(
		'icon'  => 'cast',
		'title' => 'Réflecteur intégré',
		'text'  => 'Affichez jusqu’à 9 écrans sans fil simultanément.',
	),
);

/**
 * Key technical specifications from the Inerboard product sheet.
 */
$ix_specs = array(
	array(
		'label' => 'Système',
		'value' => 'Android 14 · Windows 11 installé sur le module OPS',
	),
	array(
		'label' => 'Mémoire',
		'value' => '8 Go de RAM · 128 Go de stockage',
	),
	array(
		'label' => 'Interactivité',
		'value' => 'Multi-utilisateurs · 20 points de toucher',
	),
	array(
		'label' => 'Audio',
		'value' => 'Micro et haut-parleurs 2 × 15 W',
	),
	array(
		'label' => 'Image',
		'value' => 'Ultra Haute Définition 4K · excellente qualité d’image',
	),
	array(
		'label' => 'Caméra',
		'value' => 'Caméra 4K 48 MP intégrée',
	),
	array(
		'label' => 'Partage',
		'value' => 'Jusqu’à 9 écrans sans fil simultanés',
	),
	array(
		'label' => 'Confort',
		'value' => 'Protection des yeux · réduction de la lumière bleue',
	),
	array(
		'label' => 'Gestes',
		'value' => 'Glisser, zoomer, dézoomer ou effacer · touche facile et contrôle',
	),
);
?>
<main id="primary" class="ix-brand-main">
	<div class="ix-container ix-brand-crumbs">
		<nav class="ix-brand-crumb" aria-label="Fil d’Ariane">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a>
			<span class="ix-brand-crumb-sep" aria-hidden="true">/</span>
			<span class="ix-brand-crumb-last" aria-current="page">Inerboard</span>
		</nav>
	</div>

	<div class="ix-container ix-brand-slide-wrap">
		<?php
		// Exact client slider: four 1600 × 600 photos supplied as the new
		// Inerboard banner. Slide 1 keeps the client copy/buttons; Contactez-nous
		// goes to the site contact page and Brochure downloads the local PDF copy.
		$ix_banner_base   = get_stylesheet_directory_uri() . '/assets/img/inerboard/';
		$ix_banner_slides = array(
			array(
				'file'    => 'slide-education.jpg',
				'alt'     => 'INERBOARD – Éducation',
				'caption' => 'Éducation',
				'hero'    => true,
			),
			array(
				'file'    => 'slide-universite.jpg',
				'alt'     => 'INERBOARD – Université',
				'caption' => 'Université',
			),
			array(
				'file'    => 'slide-college-lycee.jpg',
				'alt'     => 'INERBOARD – Collège et lycée',
				'caption' => 'Collège et lycée',
			),
			array(
				'file'    => 'slide-reunions-entreprise.jpg',
				'alt'     => 'INERBOARD – Réunions et entreprise',
				'caption' => 'Réunions et entreprise',
			),
		);
		?>
		<div class="ix-slider ix-brand-slider ix-brand-slider--client">
			<div class="ix-slider-viewport" data-hero-slider>
				<div class="ix-slider-track">
					<?php foreach ( $ix_banner_slides as $ix_index => $ix_slide ) : ?>
						<figure
							class="ix-slide ib-slide"
							data-pagination-text="<?php echo esc_attr( sprintf( '%02d', $ix_index + 1 ) ); ?>"
							data-pagination-aria="Image <?php echo esc_attr( $ix_index + 1 ); ?>"
							data-banner-index="<?php echo esc_attr( $ix_index + 1 ); ?>"
						>
							<div class="ix-slide-bg">
								<img
									class="ix-brand-slide-img ib-img"
									src="<?php echo esc_url( $ix_banner_base . $ix_slide['file'] ); ?>"
									alt="<?php echo esc_attr( $ix_slide['alt'] ); ?>"
									width="1600"
									height="600"
								>
							</div>

							<?php if ( ! empty( $ix_slide['hero'] ) ) : ?>
								<div class="ib-hero">
									<p class="ib-kicker">les écrans interactifs</p>
									<p class="ib-title">INERBOARD</p>
									<p class="ib-text"><?php echo wp_kses_post( 'L’écran <strong>INERBOARD</strong>, c’est un accélérateur de productivité ! Collaboration en temps réel, réunions interactives, présentations impactantes et formations engageantes : il transforme la manière dont vous travaillez. Donnez à votre entreprise l’innovation qu’elle mérite !' ); ?></p>
									<div class="ib-btns">
										<a class="ib-btn" href="https://inergix.ma/2026/contact/">Contactez-nous</a>
										<a class="ib-btn ib-btn-dark" href="https://inergix.ma/2026/wp-content/uploads/2026/inerboard-brochure.pdf" download="INERBOARD-25-All-Sizes.pdf">Télécharger brochure</a>
									</div>
								</div>
							<?php endif; ?>

							<figcaption class="ib-caption"><?php echo esc_html( $ix_slide['caption'] ); ?></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ix-slider-arrows ib-arrows">
				<button class="ix-slider-arrow ix-slider-arrow--prev" type="button" aria-label="Précédent">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
				</button>
				<button class="ix-slider-arrow ix-slider-arrow--next" type="button" aria-label="Suivant">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
				</button>
			</div>

			<div class="ix-slider-pagin ib-dots" role="tablist" aria-label="Images Inerboard"></div>
		</div>
	</div>

	<div class="ix-container">
		<section class="ix-brand-hero">
			<div class="ix-brand-hero-text">
				<p class="ix-brand-eyebrow"><span class="ix-brand-dot" aria-hidden="true"></span>Marque officielle INERGIX</p>
				<h1 class="ix-brand-title">Inerboard</h1>
				<p class="ix-brand-tagline">INSPIREZ ET INNOVEZ, ENSEMBLE</p>
				<p class="ix-brand-lead">
					Écrans tactiles interactifs 4K, de 55 à 110 pouces. Une seule gamme pour enseigner,
					présenter et collaborer — avec Android intégré et module OPS Windows en option.
				</p>

				<ul class="ix-brand-points">
					<li><?php echo ix_icon( 'check', 16 ); // phpcs:ignore ?><span>Dalle 4K UHD 3840 × 2160, 450 nits</span></li>
					<li><?php echo ix_icon( 'check', 16 ); // phpcs:ignore ?><span>Tactile multipoint, écriture au doigt ou au stylet</span></li>
					<li><?php echo ix_icon( 'check', 16 ); // phpcs:ignore ?><span>Android intégré, module OPS Windows en option</span></li>
					<li><?php echo ix_icon( 'check', 16 ); // phpcs:ignore ?><span>Installation, configuration et formation par INERGIX</span></li>
				</ul>

				<div class="ix-brand-actions">
					<?php if ( $ix_count ) : ?>
						<a class="ix-btn ix-btn--primary" href="#gamme">Voir les <?php echo esc_html( $ix_count ); ?> écrans</a>
					<?php else : ?>
						<a class="ix-btn ix-btn--primary" href="#gamme">Voir la gamme</a>
					<?php endif; ?>
					<a class="ix-btn ix-btn--soft" href="<?php echo esc_url( $ix_contact_url ); ?>">Demander un devis</a>
					<?php if ( $ix_pdf_url ) : ?>
						<a class="ix-btn ix-btn--white" href="<?php echo esc_url( $ix_pdf_url ); ?>" download="INERBOARD-25-All-Sizes.pdf">
							<?php echo ix_icon( 'download', 16 ); // phpcs:ignore ?>
							<span>Télécharger brochure</span>
						</a>
					<?php else : ?>
						<a class="ix-btn ix-btn--white ix-brand-pdf-pending" href="<?php echo esc_url( $ix_contact_url ); ?>" data-ix-pdf-pending aria-controls="ix-brand-pdf-note" aria-expanded="false">
							<?php echo ix_icon( 'download', 16 ); // phpcs:ignore ?>
							<span>Télécharger brochure</span>
							<span class="ix-brand-pdf-soon">Bientôt</span>
						</a>
					<?php endif; ?>
				</div>

				<?php if ( ! $ix_pdf_url ) : ?>
					<p class="ix-brand-pdf-note" id="ix-brand-pdf-note" tabindex="-1" hidden>
						La brochure PDF sera disponible très bientôt.
						<a href="<?php echo esc_url( $ix_contact_url ); ?>">Contactez-nous</a> pour la recevoir.
					</p>
				<?php endif; ?>

				<p class="ix-brand-trust">
					<?php echo ix_icon( 'shield', 16 ); // phpcs:ignore ?>
					<span>Garantie constructeur · Support et service après-vente assurés par INERGIX au Maroc</span>
				</p>
			</div>

			<div class="ix-brand-hero-visual">
				<div class="ix-brand-hero-card">
					<?php if ( $ix_hero ) : ?>
						<?php
						echo wp_get_attachment_image(
							$ix_hero,
							'large',
							false,
							array(
								'class'    => 'ix-brand-hero-img',
								'alt'      => $ix_hero_name ? $ix_hero_name . ', écran interactif Inerboard' : 'Écran interactif Inerboard',
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
					<?php endif; ?>
					<span class="ix-brand-tag ix-brand-tag--a">4K UHD</span>
					<span class="ix-brand-tag ix-brand-tag--b">Android + Windows</span>
				</div>
			</div>
		</section>

		<section class="ix-brand-usp" aria-label="Points clés de la gamme">
			<?php foreach ( $ix_usp as $ix_point ) : ?>
				<div class="ix-brand-usp-item">
					<span class="ix-brand-usp-icon"><?php echo ix_icon( $ix_point['icon'], 22 ); // phpcs:ignore ?></span>
					<div>
						<p class="ix-brand-usp-title"><?php echo esc_html( $ix_point['title'] ); ?></p>
						<p class="ix-brand-usp-text"><?php echo esc_html( $ix_point['text'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</section>

		<section class="ix-brand-section" id="gamme">
			<header class="ix-brand-head">
				<p class="ix-brand-eyebrow">La gamme</p>
				<h2 class="ix-brand-h2">Tous les écrans Inerboard</h2>
				<p class="ix-brand-sub">
					<?php echo esc_html( $ix_range_label ); ?> Chaque écran est configuré, installé et présenté
					à vos équipes par INERGIX.
				</p>
			</header>

			<?php if ( $ix_sizes ) : ?>
				<div class="ix-brand-filters" data-brand-filters hidden>
					<span class="ix-brand-filters-label">Taille d’écran</span>
					<div class="ix-brand-filter-list" role="group" aria-label="Filtrer par taille d’écran">
						<button class="ix-brand-filter is-active" type="button" data-brand-size="all" aria-pressed="true">Toutes</button>
						<?php foreach ( $ix_sizes as $ix_size ) : ?>
							<button class="ix-brand-filter" type="button" data-brand-size="<?php echo esc_attr( $ix_size ); ?>" aria-pressed="false">
								<?php echo esc_html( $ix_size . '"' ); ?>
							</button>
						<?php endforeach; ?>
					</div>
					<p class="ix-brand-count" data-brand-count aria-live="polite"><?php echo esc_html( $ix_count_label ); ?></p>
				</div>
			<?php endif; ?>

			<?php if ( $ix_items ) : ?>
				<ul class="ix-brand-grid" data-brand-grid>
					<?php
					foreach ( $ix_items as $ix_item ) {
						inergix_shop_card(
							$ix_item['product'],
							'ix-brand-card',
							array(
								'image_size' => 'large',
								'badge'      => $ix_item['size'] ? $ix_item['size'] . '"' : '',
								'attributes' => array( 'data-size' => $ix_item['size'] ? (string) $ix_item['size'] : '0' ),
							)
						);
					}
					?>
				</ul>

				<p class="ix-brand-note">
					Prix sur demande : le tarif dépend de la diagonale, du module OPS et du support choisi.
					Nous établissons un devis détaillé sous 24 à 48 heures ouvrées.
				</p>
			<?php else : ?>
				<p class="ix-brand-empty">La gamme Inerboard sera disponible très prochainement. Contactez-nous pour connaître les modèles disponibles.</p>
			<?php endif; ?>
		</section>

		<section class="ix-brand-why">
			<div class="ix-brand-why-text">
				<p class="ix-brand-eyebrow">Pourquoi Inerboard</p>
				<h2 class="ix-brand-h2">Conçu pour être utilisé tous les jours</h2>
				<p class="ix-brand-sub">
					Un écran interactif remplace le vidéoprojecteur, le tableau blanc et l’ordinateur de la salle.
					Inerboard réunit ces usages dans un seul appareil, simple à allumer et à partager.
				</p>

				<ul class="ix-brand-features">
					<?php foreach ( $ix_features as $ix_feature ) : ?>
						<li class="ix-brand-feature">
							<span class="ix-brand-feature-icon"><?php echo ix_icon( $ix_feature['icon'], 20 ); // phpcs:ignore ?></span>
							<div>
								<h3 class="ix-brand-feature-title"><?php echo esc_html( $ix_feature['title'] ); ?></h3>
								<p class="ix-brand-feature-text"><?php echo esc_html( $ix_feature['text'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="ix-brand-why-visual">
				<figure class="ix-brand-figure">
					<?php if ( $ix_figure ) : ?>
						<?php
						echo wp_get_attachment_image(
							$ix_figure,
							'large',
							false,
							array(
								'class'    => 'ix-brand-figure-img',
								'alt'      => 'Écran interactif Inerboard installé en salle',
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
					<?php endif; ?>
					<figcaption class="ix-brand-figure-cap">
						<span class="ix-brand-figure-name"><?php echo esc_html( $ix_figure_name ); ?></span>
						<span class="ix-brand-figure-spec">
							<?php echo esc_html( $ix_figure_size ? $ix_figure_size . ' pouces · 4K UHD · Android + OPS' : '4K UHD · Android + OPS' ); ?>
						</span>
					</figcaption>
				</figure>
			</div>
		</section>

		<section class="ix-brand-section ix-brand-connect" id="connectivite">
			<header class="ix-brand-head">
				<p class="ix-brand-eyebrow">Connectivité &amp; collaboration</p>
				<h2 class="ix-brand-h2">Tout ce qu’il faut pour travailler ensemble</h2>
				<p class="ix-brand-sub">
					Wi-Fi, Bluetooth, écran partagé et applications Android : l’Inerboard s’intègre
					à votre environnement et simplifie chaque cours, réunion ou présentation.
				</p>
			</header>

			<div class="ix-brand-connect-grid">
				<?php foreach ( $ix_connect as $ix_item ) : ?>
					<article class="ix-brand-connect-card">
						<span class="ix-brand-connect-icon"><?php echo ix_icon( $ix_item['icon'], 24 ); // phpcs:ignore ?></span>
						<h3 class="ix-brand-connect-title"><?php echo esc_html( $ix_item['title'] ); ?></h3>
						<p class="ix-brand-connect-text"><?php echo esc_html( $ix_item['text'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="ix-brand-section ix-brand-specs" id="caracteristiques">
			<header class="ix-brand-head">
				<p class="ix-brand-eyebrow">Caractéristiques</p>
				<h2 class="ix-brand-h2">Les chiffres et fonctions clés</h2>
				<p class="ix-brand-sub">
					Une configuration complète, pensée pour un usage quotidien en salle de classe
					comme en salle de réunion.
				</p>
			</header>

			<div class="ix-brand-spec-grid">
				<?php foreach ( $ix_specs as $ix_spec ) : ?>
					<div class="ix-brand-spec">
						<span class="ix-brand-spec-label"><?php echo esc_html( $ix_spec['label'] ); ?></span>
						<span class="ix-brand-spec-value"><?php echo esc_html( $ix_spec['value'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="ix-brand-section">
			<header class="ix-brand-head ix-brand-head--center">
				<p class="ix-brand-eyebrow">Usages</p>
				<h2 class="ix-brand-h2">Un écran pour chaque salle</h2>
			</header>

			<div class="ix-brand-uses">
				<?php foreach ( $ix_uses as $ix_use ) : ?>
					<a class="ix-brand-use" href="<?php echo esc_url( ix_inerboard_use_url( $ix_use['id'] ) ); ?>">
						<span class="ix-brand-use-icon"><?php echo ix_icon( $ix_use['icon'], 22 ); // phpcs:ignore ?></span>
						<h3 class="ix-brand-use-title"><?php echo esc_html( $ix_use['title'] ); ?></h3>
						<p class="ix-brand-use-text"><?php echo esc_html( $ix_use['text'] ); ?></p>
						<span class="ix-brand-use-more">
							<?php esc_html_e( 'Voir le cas d’usage', 'inergix' ); ?>
							<?php echo ix_icon( 'arrow-right', 16 ); // phpcs:ignore ?>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="ix-brand-cta">
			<div class="ix-brand-cta-text">
				<h2 class="ix-brand-cta-title">Quel écran pour votre salle ?</h2>
				<p class="ix-brand-cta-sub">
					Indiquez-nous la taille de la pièce, le nombre de participants et votre usage :
					nous recommandons la diagonale adaptée et préparons un devis complet.
				</p>
			</div>
			<div class="ix-brand-cta-actions">
				<a class="ix-btn ix-btn--white" href="<?php echo esc_url( $ix_contact_url ); ?>">Demander un devis</a>
				<a class="ix-brand-cta-phone" href="<?php echo esc_attr( $ix_phone_href ); ?>">Appeler le <?php echo esc_html( $ix_phone ); ?></a>
			</div>
		</section>
	</div>
</main>
<?php
$ix_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'       => 'Brand',
			'name'        => 'Inerboard',
			'url'         => $ix_page_url,
			'description' => 'Écrans tactiles interactifs 4K de 55 à 110 pouces, distribués par INERGIX au Maroc.',
		),
		array(
			'@type'           => 'ItemList',
			'name'            => 'Écrans interactifs Inerboard',
			'numberOfItems'   => $ix_count,
			'itemListElement' => array_values(
				array_map(
					static function ( $item, $index ) {
						return array(
							'@type'    => 'ListItem',
							'position' => $index + 1,
							'name'     => $item['product']->get_name(),
							'url'      => get_permalink( $item['product']->get_id() ),
						);
					},
					$ix_items,
					array_keys( $ix_items )
				)
			),
		),
	),
);
?>
<script type="application/ld+json"><?php echo wp_json_encode( $ix_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
<?php
get_footer();
