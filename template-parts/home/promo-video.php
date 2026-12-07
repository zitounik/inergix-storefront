<?php
/**
 * Homepage promo video slot.
 *
 * This panel occupies the exact space of the former Inerboard banner artwork.
 * A source URL can be supplied through the `ix_home_promo_video_url` filter
 * (a YouTube/Vimeo link or a direct MP4/WebM file). The designed cover stays in
 * place until the visitor presses play; playback then happens inline in the
 * panel. The Plein écran control opens the separate edge-to-edge viewer.
 *
 * @package Inergix
 */

$ix_video_url  = trim( (string) apply_filters( 'ix_home_promo_video_url', '' ) );
$ix_poster_url = trim( (string) apply_filters( 'ix_home_promo_video_poster', '' ) );
$ix_brand_url  = ix_page_url( 'inerboard', home_url( '/inerboard/' ) );
$ix_is_embed   = (bool) preg_match( '~(youtube\.com|youtu\.be|vimeo\.com)~i', $ix_video_url );
?>
<div class="ix-promo-banner ix-promo-video" data-ix-video-panel>
	<span class="ix-promo-stage" aria-hidden="true"></span>
	<span class="ix-promo-glow" aria-hidden="true"></span>

	<?php if ( '' !== $ix_video_url ) : ?>
		<?php if ( $ix_is_embed ) : ?>
			<iframe
				class="ix-promo-video-media"
				data-ix-video-embed
				data-src="<?php echo esc_url( add_query_arg( 'autoplay', 1, $ix_video_url ) ); ?>"
				title="<?php esc_attr_e( 'Présentation vidéo Inerboard', 'inergix' ); ?>"
				loading="lazy"
				allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
				allowfullscreen
			></iframe>
		<?php else : ?>
			<video
				class="ix-promo-video-media"
				data-ix-video
				poster="<?php echo esc_url( $ix_poster_url ); ?>"
				controls
				playsinline
				preload="none"
			>
				<source src="<?php echo esc_url( $ix_video_url ); ?>" type="video/mp4">
				<span class="ix-video-fallback"><?php esc_html_e( 'Votre navigateur ne prend pas en charge la lecture vidéo.', 'inergix' ); ?></span>
			</video>
		<?php endif; ?>

		<div class="ix-promo-banner-content ix-promo-video-content" data-ix-video-cover>
			<span class="ix-promo-eyebrow"><span class="ix-promo-eyebrow-line" aria-hidden="true"></span>Inerboard · Vidéo</span>
			<button class="ix-promo-video-play" type="button" data-ix-video-play aria-label="<?php esc_attr_e( 'Lire la vidéo de présentation Inerboard', 'inergix' ); ?>">
				<?php echo ix_icon( 'play', 30 ); // phpcs:ignore ?>
			</button>
			<span class="ix-promo-video-title"><?php esc_html_e( 'Inerboard en vidéo', 'inergix' ); ?></span>
			<span class="ix-promo-video-copy"><?php esc_html_e( 'Découvrez la gamme Inerboard en quelques instants.', 'inergix' ); ?></span>
			<a class="ix-btn ix-btn--white ix-promo-cta" href="<?php echo esc_url( $ix_brand_url ); ?>">
				<?php esc_html_e( 'Découvrir Inerboard', 'inergix' ); ?> <?php echo ix_icon( 'arrow-up-right', 14 ); // phpcs:ignore ?>
			</a>
		</div>

		<div class="ix-promo-video-actions" data-ix-video-actions hidden>
			<button class="ix-promo-video-full" type="button" data-ix-video-fullscreen aria-label="<?php esc_attr_e( 'Afficher la vidéo en plein écran', 'inergix' ); ?>">
				<?php echo ix_icon( 'expand', 15 ); // phpcs:ignore ?>
				<span><?php esc_html_e( 'Plein écran', 'inergix' ); ?></span>
			</button>
			<button class="ix-promo-video-close" type="button" data-ix-video-close>
				X <?php esc_html_e( 'Fermer', 'inergix' ); ?>
			</button>
		</div>
	<?php else : ?>
		<div class="ix-promo-banner-content ix-promo-video-content">
			<span class="ix-promo-eyebrow"><span class="ix-promo-eyebrow-line" aria-hidden="true"></span>Inerboard · Vidéo</span>
			<span class="ix-promo-video-play" aria-hidden="true"><?php echo ix_icon( 'play', 30 ); // phpcs:ignore ?></span>
			<span class="ix-promo-video-title"><?php esc_html_e( 'Bientôt en vidéo', 'inergix' ); ?></span>
			<span class="ix-promo-video-copy"><?php esc_html_e( 'Une courte présentation arrivera ici. En attendant, découvrez la gamme Inerboard.', 'inergix' ); ?></span>
			<a class="ix-btn ix-btn--white ix-promo-cta" href="<?php echo esc_url( $ix_brand_url ); ?>">
				<?php esc_html_e( 'Découvrir Inerboard', 'inergix' ); ?> <?php echo ix_icon( 'arrow-up-right', 14 ); // phpcs:ignore ?>
			</a>
		</div>
	<?php endif; ?>
</div>

<?php if ( '' !== $ix_video_url ) : ?>
	<div class="ix-video-lightbox is-fullview" data-ix-video-lightbox hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Vidéo de présentation Inerboard en plein écran', 'inergix' ); ?>">
		<button class="ix-video-lightbox-backdrop" type="button" data-ix-lightbox-back aria-label="<?php esc_attr_e( 'Quitter le plein écran', 'inergix' ); ?>"></button>

		<div class="ix-video-lightbox-stage" data-ix-lightbox-stage>
			<?php if ( $ix_is_embed ) : ?>
				<iframe
					class="ix-video-lightbox-media"
					data-ix-lightbox-embed
					data-src="<?php echo esc_url( add_query_arg( 'autoplay', 1, $ix_video_url ) ); ?>"
					title="<?php esc_attr_e( 'Présentation vidéo Inerboard', 'inergix' ); ?>"
					loading="lazy"
					allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
					allowfullscreen
				></iframe>
			<?php else : ?>
				<video
					class="ix-video-lightbox-media"
					data-ix-lightbox-video
					poster="<?php echo esc_url( $ix_poster_url ); ?>"
					controls
					playsinline
					preload="none"
				>
					<source src="<?php echo esc_url( $ix_video_url ); ?>" type="video/mp4">
					<span class="ix-video-fallback"><?php esc_html_e( 'Votre navigateur ne prend pas en charge la lecture vidéo.', 'inergix' ); ?></span>
				</video>
			<?php endif; ?>

			<div class="ix-video-lightbox-bar">
				<span class="ix-video-lightbox-label">Inerboard · Vidéo</span>
				<div class="ix-video-lightbox-actions">
					<button class="ix-video-lightbox-full" type="button" data-ix-lightbox-back aria-label="<?php esc_attr_e( 'Quitter le plein écran', 'inergix' ); ?>">
						<?php echo ix_icon( 'compress', 16 ); // phpcs:ignore ?>
						<span><?php esc_html_e( 'Quitter', 'inergix' ); ?></span>
					</button>
					<button class="ix-video-lightbox-close" type="button" data-ix-lightbox-close>
						X <?php esc_html_e( 'Fermer', 'inergix' ); ?>
					</button>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>
