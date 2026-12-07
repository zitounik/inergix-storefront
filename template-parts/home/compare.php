<?php
/**
 * Homepage — Inerboard highlight band.
 *
 * Two Inerboard in-situation photos under a linked heading pointing to the
 * Inerboard range page, with per-card scroll reveal.
 *
 * @package Inergix
 */

$ix_compare_page = get_post( 8235 );
$ix_compare_link = $ix_compare_page ? get_permalink( $ix_compare_page ) : home_url( '/inerboard/' );
$ix_compare_dir  = get_stylesheet_directory() . '/assets/img/inerboard';
$ix_compare_uri  = get_stylesheet_directory_uri() . '/assets/img/inerboard';

$ix_compare_photos = array(
	array(
		'file' => 'home-scene-1.jpg',
		'w'    => 800,
		'h'    => 800,
		'alt'  => __( 'Écran interactif Inerboard en réunion et visioconférence', 'inergix' ),
	),
	array(
		'file' => 'home-scene-2.jpg',
		'w'    => 2560,
		'h'    => 1440,
		'alt'  => __( 'Présentation collaborative sur écran interactif Inerboard', 'inergix' ),
	),
);

foreach ( $ix_compare_photos as $ix_photo ) {
	if ( ! file_exists( $ix_compare_dir . '/' . $ix_photo['file'] ) ) {
		return;
	}
}
?>
<script>document.documentElement.classList.add('ix-compare-js');</script>
<section class="ix-compare" id="comparer" data-ix-compare>
	<div class="ix-container">
		<div class="ix-compare-head">
			<h2 class="ix-compare-title">
				<a class="ix-compare-title-link" href="<?php echo esc_url( $ix_compare_link ); ?>">
					<span><?php esc_html_e( 'Découvrez le meilleur de l’écran interactif', 'inergix' ); ?></span>
					<svg class="ix-compare-title-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<line x1="7" y1="17" x2="17" y2="7"></line>
						<polyline points="7 7 17 7 17 17"></polyline>
					</svg>
				</a>
			</h2>
			<p class="ix-compare-intro">
				<?php
				printf(
					/* translators: %s: link to the Inerboard range page. */
					esc_html__( 'Un seul écran pour enseigner, collaborer et former. %s et choisissez la diagonale adaptée à votre salle.', 'inergix' ),
					'<a href="' . esc_url( $ix_compare_link ) . '">' . esc_html__( 'Découvrez la gamme Inerboard', 'inergix' ) . '</a>'
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</p>
		</div>

		<div class="ix-compare-grid">
			<?php foreach ( $ix_compare_photos as $ix_index => $ix_photo ) : ?>
				<article class="ix-compare-card">
					<a class="ix-compare-media" href="<?php echo esc_url( $ix_compare_link ); ?>" data-compare-reveal style="--compare-delay: <?php echo esc_attr( $ix_index * 150 ); ?>ms;" aria-label="<?php echo esc_attr( $ix_photo['alt'] . ' — ' . __( 'Découvrir la gamme Inerboard', 'inergix' ) ); ?>">
						<img
							src="<?php echo esc_url( $ix_compare_uri . '/' . $ix_photo['file'] ); ?>"
							alt="<?php echo esc_attr( $ix_photo['alt'] ); ?>"
							width="<?php echo esc_attr( $ix_photo['w'] ); ?>"
							height="<?php echo esc_attr( $ix_photo['h'] ); ?>"
							loading="lazy"
							decoding="async"
						>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
