<?php
/**
 * Blog carousel (full width band).
 *
 * @package Inergix
 */

$posts = ix_home_posts( 6 );
$blog  = get_page_by_path( 'blog' );
$url   = $blog ? get_permalink( $blog ) : home_url( '/blog/' );

// Keep the band in place but hide it while the blog has no published article.
if ( empty( $posts ) ) {
	return;
}
?>
<section class="ix-blog">
	<div class="ix-container">
		<div class="ix-sec-head">
			<h2 class="ix-sec-title"><u>Articles</u> utiles</h2>
			<div class="ix-sec-head-action">
				<a class="ix-btn ix-btn--soft" href="<?php echo esc_url( $url ); ?>">Tous les articles</a>
			</div>
		</div>

		<div class="ix-carousel ix-carousel--posts" data-carousel>
			<div class="ix-carousel-track">
				<?php foreach ( $posts as $post ) : ?>
					<div class="ix-carousel-slide">
						<?php ix_post_card( $post ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
