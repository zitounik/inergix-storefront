<?php
/**
 * Template Name: Inerboard — cas d’usage
 *
 * Standalone child page for one Inerboard use case (enseignement, entreprise,
 * formation). It reuses the brand shell, the white panel and the animated
 * screen mockup built for the Inerboard page.
 *
 * @package Inergix
 */

require_once get_stylesheet_directory() . '/inc/inerboard-usecases.php';

add_action(
	'wp_enqueue_scripts',
	static function () {
		$dir = get_stylesheet_directory();
		$uri = get_stylesheet_directory_uri();
		$css = '/assets/css/brand.css';

		wp_enqueue_style(
			'inergix-brand',
			$uri . $css,
			array( 'inergix-base' ),
			file_exists( $dir . $css ) ? filemtime( $dir . $css ) : INERGIX_VERSION
		);
	},
	20
);

get_header();

$ix_slug = get_post_field( 'post_name', get_queried_object_id() );
$ix_use  = ix_inerboard_use( $ix_slug );

if ( ! $ix_use ) {
	$ix_uses = ix_inerboard_uses();
	$ix_use  = $ix_uses[0];
}

$ix_others = array();
foreach ( ix_inerboard_uses() as $ix_candidate ) {
	if ( $ix_candidate['id'] !== $ix_use['id'] ) {
		$ix_others[] = $ix_candidate;
	}
}

$ix_contact_url = ix_page_url( 'contact', home_url( '/contact/' ) );
$ix_parent_url  = ix_page_url( 'inerboard', home_url( '/inerboard/' ) );
$ix_range_url   = $ix_parent_url . '#gamme';
$ix_phone       = '+212 522 992 910';
$ix_phone_href  = 'tel:+212522992910';
?>
<main id="primary" class="ix-brand-main ix-use-main">
	<div class="ix-container ix-brand-crumbs">
		<nav class="ix-brand-crumb" aria-label="Fil d’Ariane">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a>
			<span class="ix-brand-crumb-sep" aria-hidden="true">/</span>
			<a href="<?php echo esc_url( $ix_parent_url ); ?>">Inerboard</a>
			<span class="ix-brand-crumb-sep" aria-hidden="true">/</span>
			<span class="ix-brand-crumb-last" aria-current="page"><?php echo esc_html( $ix_use['title'] ); ?></span>
		</nav>
	</div>

	<div class="ix-container">
		<section class="ix-brand-usecase ix-use-hero" aria-labelledby="ix-use-title">
			<div class="ix-brand-usecase-copy">
				<p class="ix-brand-eyebrow"><span class="ix-brand-dot" aria-hidden="true"></span>Cas d’usage Inerboard</p>
				<h1 class="ix-brand-usecase-title" id="ix-use-title"><?php echo esc_html( $ix_use['title'] ); ?></h1>
				<p class="ix-brand-usecase-text ix-brand-usecase-text--lead"><?php echo esc_html( $ix_use['text'] ); ?></p>
				<?php foreach ( $ix_use['detail'] as $ix_paragraph ) : ?>
					<p class="ix-brand-usecase-text"><?php echo esc_html( $ix_paragraph ); ?></p>
				<?php endforeach; ?>
				<ul class="ix-brand-usecase-points">
					<?php foreach ( $ix_use['points'] as $ix_point ) : ?>
						<li><?php echo esc_html( $ix_point ); ?></li>
					<?php endforeach; ?>
				</ul>
				<div class="ix-brand-actions ix-use-actions">
					<a class="ix-btn ix-btn--primary" href="<?php echo esc_url( $ix_contact_url ); ?>"><?php echo esc_html( $ix_use['cta'] ); ?></a>
					<a class="ix-btn ix-btn--soft" href="<?php echo esc_url( $ix_range_url ); ?>">Voir la gamme Inerboard</a>
				</div>
			</div>

			<div class="ix-brand-usecase-visual">
				<div class="ix-brand-screen">
					<?php
					echo wp_get_attachment_image(
						$ix_use['image_id'],
						'large',
						false,
						array(
							'class'    => 'ix-brand-screen-img',
							'alt'      => $ix_use['image_alt'],
							'loading'  => 'lazy',
							'decoding' => 'async',
						)
					);
					?>
					<div class="ix-brand-screen-ui ix-brand-screen-ui--<?php echo esc_attr( $ix_use['id'] ); ?>" aria-hidden="true">
						<?php if ( 'enseignement' === $ix_use['id'] ) : ?>
							<div class="ix-mk">
								<div class="ix-mk-bar">
									<span class="ix-mk-dots"><i></i><i></i><i></i></span>
									<span class="ix-mk-addr">manuel.inergix.ma/histoire-geo</span>
									<span class="ix-mk-live"><i></i>En direct</span>
								</div>
								<div class="ix-mk-edu">
									<div class="ix-mk-edu-main">
										<p class="ix-mk-kicker">Chapitre 4 · Les villes durables</p>
										<span class="ix-mk-line ix-mk-line--lg"></span>
										<span class="ix-mk-line ix-mk-line--md"></span>
										<div class="ix-mk-diagram">
											<span class="ix-mk-ring"></span>
											<span class="ix-mk-ring ix-mk-ring--2"></span>
											<span class="ix-mk-node ix-mk-node--a"></span>
											<span class="ix-mk-node ix-mk-node--b"></span>
											<span class="ix-mk-node ix-mk-node--c"></span>
											<span class="ix-mk-draw"></span>
										</div>
										<div class="ix-mk-note">
											<span class="ix-mk-note-pin"></span>
											<span class="ix-mk-note-line"></span>
											<span class="ix-mk-note-text">Annotation</span>
										</div>
									</div>
									<aside class="ix-mk-side">
										<span class="ix-mk-side-title">Classe 2nde B</span>
										<div class="ix-mk-people">
											<span class="ix-mk-avatar"></span>
											<span class="ix-mk-avatar"></span>
											<span class="ix-mk-avatar"></span>
											<span class="ix-mk-avatar"></span>
										</div>
										<div class="ix-mk-quiz">
											<span class="ix-mk-quiz-label">Quiz · 72 %</span>
											<span class="ix-mk-quiz-bar"><i></i></span>
										</div>
										<div class="ix-mk-chips">
											<span>Manuel</span>
											<span>Exercices</span>
										</div>
									</aside>
								</div>
								<div class="ix-mk-foot">
									<span>Page 42</span>
									<span class="ix-mk-progress"><i></i></span>
									<span>4K</span>
								</div>
							</div>
						<?php elseif ( 'entreprise' === $ix_use['id'] ) : ?>
							<div class="ix-mk">
								<div class="ix-mk-bar">
									<span class="ix-mk-dots"><i></i><i></i><i></i></span>
									<span class="ix-mk-addr">tableau-de-bord.inergix.ma</span>
									<span class="ix-mk-live"><i></i>En direct</span>
								</div>
								<div class="ix-mk-biz">
									<aside class="ix-mk-nav">
										<span class="ix-mk-nav-dot"></span>
										<span class="ix-mk-nav-line is-active"></span>
										<span class="ix-mk-nav-line"></span>
										<span class="ix-mk-nav-line"></span>
										<span class="ix-mk-nav-line"></span>
									</aside>
									<div class="ix-mk-biz-main">
										<div class="ix-mk-kpis">
											<div class="ix-mk-kpi"><span>Projets</span><strong>12</strong><i>+3</i></div>
											<div class="ix-mk-kpi"><span>Équipe</span><strong>24</strong><i>En ligne</i></div>
											<div class="ix-mk-kpi"><span>Délai</span><strong>86 %</strong><i>+6</i></div>
										</div>
										<div class="ix-mk-chart">
											<div class="ix-mk-bars">
												<i></i><i></i><i></i><i></i><i></i><i></i><i></i>
											</div>
											<svg class="ix-mk-spark" viewBox="0 0 120 40" preserveAspectRatio="none">
												<polyline points="2,32 20,26 38,29 56,18 74,21 92,10 118,6" />
											</svg>
										</div>
										<div class="ix-mk-meetings">
											<div class="ix-mk-meeting">
												<span class="ix-mk-avatar"></span>
												<span><b>Revue projet</b><i>10:30 · Salle 2</i></span>
											</div>
											<div class="ix-mk-meeting">
												<span class="ix-mk-avatar ix-mk-avatar--2"></span>
												<span><b>Comité</b><i>14:00 · Visio</i></span>
											</div>
										</div>
									</div>
								</div>
							</div>
						<?php else : ?>
							<div class="ix-mk">
								<div class="ix-mk-bar">
									<span class="ix-mk-dots"><i></i><i></i><i></i></span>
									<span class="ix-mk-addr">atelier.inergix.ma/demo</span>
									<span class="ix-mk-live"><i></i>Atelier</span>
								</div>
								<div class="ix-mk-trn">
									<div class="ix-mk-editor">
										<div class="ix-mk-editor-head">
											<span class="ix-mk-dots"><i></i><i></i><i></i></span>
											<span>exercice.py</span>
										</div>
										<div class="ix-mk-code">
											<span class="ix-mk-code-line"><b>01</b><i class="k">def</i> <i class="f">compter</i>(liste):</span>
											<span class="ix-mk-code-line"><b>02</b>  total = <i class="n">0</i></span>
											<span class="ix-mk-code-line"><b>03</b>  <i class="k">for</i> x <i class="k">in</i> liste:</span>
											<span class="ix-mk-code-line"><b>04</b>    total += x</span>
											<span class="ix-mk-code-line"><b>05</b>  <i class="k">return</i> total</span>
											<span class="ix-mk-caret"></span>
										</div>
									</div>
									<div class="ix-mk-steps">
										<span class="ix-mk-step"><span>1</span>Ouvrir l’exercice</span>
										<span class="ix-mk-step"><span>2</span>Écrire la fonction</span>
										<span class="ix-mk-step"><span>3</span>Tester le résultat</span>
										<div class="ix-mk-run"><i></i><span>Exécution…</span></div>
									</div>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<section class="ix-brand-section ix-use-more" aria-labelledby="ix-use-more-title">
			<header class="ix-brand-head ix-brand-head--center">
				<p class="ix-brand-eyebrow">Autres usages</p>
				<h2 class="ix-brand-h2" id="ix-use-more-title">Continuer la visite</h2>
			</header>

			<div class="ix-brand-uses">
				<?php foreach ( $ix_others as $ix_other ) : ?>
					<a class="ix-brand-use" href="<?php echo esc_url( ix_inerboard_use_url( $ix_other['id'] ) ); ?>">
						<span class="ix-brand-use-icon"><?php echo ix_icon( $ix_other['icon'], 22 ); // phpcs:ignore ?></span>
						<h3 class="ix-brand-use-title"><?php echo esc_html( $ix_other['title'] ); ?></h3>
						<p class="ix-brand-use-text"><?php echo esc_html( $ix_other['text'] ); ?></p>
						<span class="ix-brand-use-more">
							<?php esc_html_e( 'Voir le cas d’usage', 'inergix' ); ?>
							<?php echo ix_icon( 'arrow-right', 16 ); // phpcs:ignore ?>
						</span>
					</a>
				<?php endforeach; ?>

				<a class="ix-brand-use" href="<?php echo esc_url( $ix_parent_url ); ?>">
					<span class="ix-brand-use-icon"><?php echo ix_icon( 'screen', 22 ); // phpcs:ignore ?></span>
					<h3 class="ix-brand-use-title">La gamme Inerboard</h3>
					<p class="ix-brand-use-text">Écrans interactifs 4K de 55 à 110 pouces, avec Android intégré et module OPS Windows en option.</p>
					<span class="ix-brand-use-more">
						<?php esc_html_e( 'Voir les écrans', 'inergix' ); ?>
						<?php echo ix_icon( 'arrow-right', 16 ); // phpcs:ignore ?>
					</span>
				</a>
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
get_footer();
