<?php
/**
 * Homepage — Multi-screen & wireless sharing showcase.
 *
 * Placed between "Populaires en Informatique" and the SEO section. Combines:
 * 1. An animated multi-device motion graphic (laptop + smartphone casting live
 *    to an Inerboard 4K display, built in pure HTML/CSS/SVG with reduced-motion
 *    fallback — same technique as the /inerboard/ use-case screens).
 * 2. Two real human-in-action photos (people sharing from a phone and from a
 *    laptop to an interactive display) with per-card scroll reveal.
 *
 * @package Inergix
 */

$ix_multi_brand_page = get_post( 8235 );
$ix_multi_brand_url  = $ix_multi_brand_page ? get_permalink( $ix_multi_brand_page ) : home_url( '/inerboard/' );
$ix_multi_it_url     = function_exists( 'ix_cat_url' ) ? ix_cat_url( 'informatique-et-materiel' ) : home_url( '/boutique/' );
$ix_multi_img_dir    = get_stylesheet_directory() . '/assets/img/inerboard';
$ix_multi_img_uri    = get_stylesheet_directory_uri() . '/assets/img/inerboard';

$ix_multi_photos = array(
	array(
		'file'    => 'slide-reunions-entreprise.jpg',
		'w'       => 1600,
		'h'       => 600,
		'badge'   => __( 'Réunion · Partage sans fil', 'inergix' ),
		'title'   => __( 'Projetez depuis un téléphone ou un PC portable', 'inergix' ),
		'caption' => __( 'Un collaborateur partage son écran en direct : la réunion continue, sans câble ni adaptateur.', 'inergix' ),
		'alt'     => __( 'Collaborateurs réunis autour d’un écran interactif Inerboard pendant un partage d’écran', 'inergix' ),
	),
	array(
		'file'    => 'slide-education.jpg',
		'w'       => 1600,
		'h'       => 600,
		'badge'   => __( 'Formation · Classe connectée', 'inergix' ),
		'title'   => __( 'Faites participer toute la salle', 'inergix' ),
		'caption' => __( 'Chaque participant peut annoter et manipuler la dalle tactile multipoint pendant la session.', 'inergix' ),
		'alt'     => __( 'Participants utilisant un écran tactile interactif Inerboard pendant une formation', 'inergix' ),
	),
);

foreach ( $ix_multi_photos as $ix_m_photo ) {
	if ( ! file_exists( $ix_multi_img_dir . '/' . $ix_m_photo['file'] ) ) {
		return;
	}
}
?>
<script>document.documentElement.classList.add('ix-compare-js');</script>
<section class="ix-section ix-multiscreen" id="ix-multiscreen" data-ix-compare aria-labelledby="ix-multiscreen-title">
	<div class="ix-multiscreen-panel">
		<div class="ix-multiscreen-copy">
			<p class="ix-multiscreen-eyebrow">
				<span class="ix-multiscreen-dot" aria-hidden="true"></span>
				<?php esc_html_e( 'Écosystème connecté · PC, mobile & écran 4K', 'inergix' ); ?>
			</p>
			<h2 class="ix-multiscreen-title" id="ix-multiscreen-title">
				<?php esc_html_e( 'Du smartphone et du laptop au grand écran, sans câble', 'inergix' ); ?>
			</h2>
			<p class="ix-multiscreen-lead">
				<?php esc_html_e( 'Passez instantanément de votre téléphone ou de votre ordinateur portable à l’écran interactif Inerboard. Jusqu’à 9 appareils connectés en simultané pour présenter, annoter et décider ensemble.', 'inergix' ); ?>
			</p>

			<ul class="ix-multiscreen-points">
				<li>
					<span class="ix-multiscreen-check" aria-hidden="true">✓</span>
					<span><?php esc_html_e( 'Partage d’écran sans fil depuis Windows, macOS, iOS et Android', 'inergix' ); ?></span>
				</li>
				<li>
					<span class="ix-multiscreen-check" aria-hidden="true">✓</span>
					<span><?php esc_html_e( 'Annotations tactiles en direct et retour de contrôle sur le PC', 'inergix' ); ?></span>
				</li>
				<li>
					<span class="ix-multiscreen-check" aria-hidden="true">✓</span>
					<span><?php esc_html_e( 'Jusqu’à 9 écrans partagés simultanément en 4K UHD', 'inergix' ); ?></span>
				</li>
			</ul>

			<div class="ix-multiscreen-actions">
				<a class="ix-btn ix-btn--primary" href="<?php echo esc_url( $ix_multi_brand_url ); ?>">
					<?php esc_html_e( 'Découvrir Inerboard', 'inergix' ); ?>
				</a>
				<a class="ix-btn ix-btn--soft" href="<?php echo esc_url( $ix_multi_it_url ); ?>">
					<?php esc_html_e( 'Voir l’informatique & mobiles', 'inergix' ); ?>
				</a>
			</div>
		</div>

		<div class="ix-multiscreen-stage" aria-hidden="true">
			<div class="ix-ms-scene">
				<span class="ix-ms-glow"></span>

				<!-- Main Inerboard 4K board -->
				<div class="ix-ms-board">
					<div class="ix-ms-board-top">
						<span class="ix-ms-cam"></span>
						<span class="ix-ms-url">partage.inergix.ma · 4K UHD</span>
						<span class="ix-ms-live"><i></i><?php esc_html_e( '2 appareils actifs', 'inergix' ); ?></span>
					</div>
					<div class="ix-ms-board-body">
						<div class="ix-ms-tile ix-ms-tile--laptop">
							<div class="ix-ms-tile-head">
								<span class="ix-ms-tag">PC Portable</span>
								<span class="ix-ms-sync">● Sync</span>
							</div>
							<div class="ix-ms-bars">
								<i></i><i></i><i></i><i></i><i></i><i></i>
							</div>
							<svg class="ix-ms-spark" viewBox="0 0 120 36" preserveAspectRatio="none">
								<polyline points="2,30 24,22 46,25 68,14 92,16 118,5" />
							</svg>
						</div>

						<div class="ix-ms-tile ix-ms-tile--phone">
							<div class="ix-ms-tile-head">
								<span class="ix-ms-tag">Smartphone 5G</span>
								<span class="ix-ms-sync">● Cast</span>
							</div>
							<div class="ix-ms-lines">
								<span class="ix-ms-l ix-ms-l--1"></span>
								<span class="ix-ms-l ix-ms-l--2"></span>
								<span class="ix-ms-l ix-ms-l--3"></span>
							</div>
							<div class="ix-ms-kpis">
								<span><strong>4K</strong> 60 fps</span>
								<span><strong>0</strong> câble</span>
							</div>
						</div>
					</div>
				</div>

				<!-- Animated wireless beams -->
				<svg class="ix-ms-beams" viewBox="0 0 400 260" preserveAspectRatio="none">
					<path class="ix-ms-beam ix-ms-beam--1" d="M 95 215 Q 130 155 168 128" />
					<path class="ix-ms-beam ix-ms-beam--2" d="M 315 210 Q 285 155 245 128" />
				</svg>

				<!-- Laptop device -->
				<div class="ix-ms-laptop">
					<div class="ix-ms-laptop-screen">
						<div class="ix-ms-laptop-bar">
							<i></i><i></i><i></i>
							<span>laptop.local</span>
						</div>
						<div class="ix-ms-laptop-ui">
							<span class="ix-ms-mini-chart">
								<i></i><i></i><i></i><i></i>
							</span>
							<span class="ix-ms-cast-pill"><i></i><?php esc_html_e( 'Partage actif', 'inergix' ); ?></span>
						</div>
					</div>
					<div class="ix-ms-laptop-base"></div>
				</div>

				<!-- Smartphone device -->
				<div class="ix-ms-phone">
					<span class="ix-ms-phone-notch"></span>
					<div class="ix-ms-phone-ui">
						<span class="ix-ms-phone-badge">5G · Cast</span>
						<span class="ix-ms-phone-wave"><i></i><i></i><i></i></span>
						<span class="ix-ms-phone-line"></span>
						<span class="ix-ms-phone-line ix-ms-phone-line--s"></span>
						<span class="ix-ms-phone-ok">✓ Connecté</span>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="ix-multiscreen-grid">
		<?php foreach ( $ix_multi_photos as $ix_m_index => $ix_m_photo ) : ?>
			<article class="ix-compare-card ix-multiscreen-card">
				<a class="ix-multiscreen-media" href="<?php echo esc_url( $ix_multi_brand_url ); ?>" data-compare-reveal style="--compare-delay: <?php echo esc_attr( $ix_m_index * 150 ); ?>ms;">
					<img
						src="<?php echo esc_url( $ix_multi_img_uri . '/' . $ix_m_photo['file'] ); ?>"
						alt="<?php echo esc_attr( $ix_m_photo['alt'] ); ?>"
						width="<?php echo esc_attr( $ix_m_photo['w'] ); ?>"
						height="<?php echo esc_attr( $ix_m_photo['h'] ); ?>"
						loading="lazy"
						decoding="async"
					>
					<span class="ix-multiscreen-badge"><?php echo esc_html( $ix_m_photo['badge'] ); ?></span>
				</a>
				<div class="ix-multiscreen-meta">
					<h3 class="ix-multiscreen-card-title">
						<a href="<?php echo esc_url( $ix_multi_brand_url ); ?>"><?php echo esc_html( $ix_m_photo['title'] ); ?></a>
					</h3>
					<p class="ix-multiscreen-card-text"><?php echo esc_html( $ix_m_photo['caption'] ); ?></p>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
