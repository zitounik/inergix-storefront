<?php
/**
 * Template Name: Mon compte
 * Customer area: create an account, follow an order, contact support.
 *
 * @package Inergix
 */

get_header();

$ix_create_id = function_exists( 'ix_account_form_id' ) ? ix_account_form_id( 'create' ) : 0;
$ix_track_id  = function_exists( 'ix_account_form_id' ) ? ix_account_form_id( 'track' ) : 0;
$ix_help_id   = function_exists( 'ix_account_form_id' ) ? ix_account_form_id( 'help' ) : 0;
$ix_logged_in = is_user_logged_in();
?>
<main id="primary" class="ix-main ix-ac-main">
	<section class="ix-ac-hero">
		<div class="ix-container">
			<p class="ix-ac-eyebrow">Espace client</p>
			<h1 class="ix-ac-title">Mon compte</h1>
			<p class="ix-ac-lead">Créez votre compte, suivez vos commandes et échangez avec notre équipe. Votre espace reste simple, clair et toujours accessible.</p>
		</div>
	</section>

	<div class="ix-container ix-ac-body">
		<div class="ix-ac-tabs" role="tablist" aria-label="Sections de mon compte">
			<?php if ( ! $ix_logged_in ) : ?>
				<button class="ix-ac-tab is-active" type="button" role="tab" id="ix-tab-login" aria-controls="ix-panel-login" aria-selected="true" data-tab="login">Connexion</button>
				<button class="ix-ac-tab" type="button" role="tab" id="ix-tab-create" aria-controls="ix-panel-create" aria-selected="false" data-tab="create">Créer un compte</button>
			<?php endif; ?>
			<button class="ix-ac-tab" type="button" role="tab" id="ix-tab-track" aria-controls="ix-panel-track" aria-selected="false" data-tab="track">Suivre une commande</button>
			<?php if ( $ix_logged_in ) : ?>
				<button class="ix-ac-tab is-active" type="button" role="tab" id="ix-tab-orders" aria-controls="ix-panel-orders" aria-selected="true" data-tab="orders">Mes commandes</button>
			<?php endif; ?>
			<button class="ix-ac-tab" type="button" role="tab" id="ix-tab-help" aria-controls="ix-panel-help" aria-selected="false" data-tab="help">Besoin d’aide</button>
		</div>

		<div class="ix-ac-shell">
			<div class="ix-ac-panels">
				<?php if ( ! $ix_logged_in ) : ?>
					<section class="ix-ac-panel is-active" id="ix-panel-login" role="tabpanel" aria-labelledby="ix-tab-login" data-panel="login">
						<div class="ix-ac-panel-head">
							<h2>Connexion</h2>
							<p>Retrouvez vos commandes et votre espace client en vous connectant ci-dessous.</p>
						</div>
						<div class="ix-ac-form ix-ac-form--login">
							<form class="ix-ac-login-form" id="ix-ac-login-form">
								<p class="ix-ac-field">
									<label for="ix-ac-user-login">Adresse e-mail ou identifiant</label>
									<input type="text" name="log" id="ix-ac-user-login" class="ix-ac-input" autocomplete="username" placeholder="nom@exemple.ma" required>
								</p>
								<p class="ix-ac-field">
									<label for="ix-ac-user-pass">Mot de passe</label>
									<input type="password" name="pwd" id="ix-ac-user-pass" class="ix-ac-input" autocomplete="current-password" placeholder="Votre mot de passe" required>
								</p>
								<p class="ix-ac-remember">
									<label><input type="checkbox" name="rememberme" value="forever"> Se souvenir de moi</label>
									<button class="ix-ac-link" type="button" id="ix-ac-forgot">Mot de passe oublié ?</button>
								</p>
								<p class="ix-ac-submit">
									<button class="ix-btn ix-btn--primary" type="submit">Se connecter</button>
								</p>
							</form>
							<form class="ix-ac-reset-form" id="ix-ac-reset-form" hidden>
								<p class="ix-ac-field">
									<label for="ix-ac-reset-email">Votre adresse e-mail</label>
									<input type="email" name="email" id="ix-ac-reset-email" class="ix-ac-input" autocomplete="email" placeholder="nom@exemple.ma" required>
								</p>
								<p class="ix-ac-submit">
									<button class="ix-btn ix-btn--primary" type="submit">Envoyer le lien</button>
									<button class="ix-ac-link ix-ac-reset-back" type="button" id="ix-ac-reset-back">Retour à la connexion</button>
								</p>
							</form>
							<div class="ix-ac-login-result" id="ix-ac-login-result" aria-live="polite" hidden></div>
						</div>
						<p class="ix-ac-login ix-ac-switch">
							Pas encore de compte ?
							<button class="ix-ac-link" type="button" data-goto="create">Créer un compte</button>
						</p>
					</section>

					<section class="ix-ac-panel" id="ix-panel-create" role="tabpanel" aria-labelledby="ix-tab-create" data-panel="create">
						<div class="ix-ac-panel-head">
							<h2>Créer mon compte</h2>
							<p>Quelques informations suffisent. Vos identifiants vous seront envoyés par e-mail.</p>
						</div>
						<?php if ( $ix_create_id ) : ?>
							<div class="ix-ac-form">
								<?php echo do_shortcode( '[contact-form-7 id="' . esc_attr( $ix_create_id ) . '"]' ); ?>
							</div>
						<?php endif; ?>
						<p class="ix-ac-login ix-ac-switch">
							Déjà un compte ?
							<button class="ix-ac-link" type="button" data-goto="login">Connectez-vous</button>
							pour retrouver vos commandes.
						</p>
					</section>
				<?php endif; ?>

				<section class="ix-ac-panel" id="ix-panel-track" role="tabpanel" aria-labelledby="ix-tab-track" data-panel="track">
					<div class="ix-ac-panel-head">
						<h2>Suivre une commande</h2>
						<p>Indiquez le numéro de votre commande et l’adresse e-mail utilisée lors de votre demande.</p>
					</div>
					<?php if ( $ix_track_id ) : ?>
						<div class="ix-ac-form ix-ac-form--track">
							<?php echo do_shortcode( '[contact-form-7 id="' . esc_attr( $ix_track_id ) . '"]' ); ?>
						</div>
					<?php endif; ?>
					<div class="ix-ac-result" id="ix-ac-result" aria-live="polite" hidden></div>
				</section>

				<?php if ( $ix_logged_in ) : ?>
					<section class="ix-ac-panel is-active" id="ix-panel-orders" role="tabpanel" aria-labelledby="ix-tab-orders" data-panel="orders">
						<div class="ix-ac-panel-head ix-ac-panel-head--split">
							<div>
								<h2>Mes commandes</h2>
								<p>Retrouvez l’état de vos commandes et leurs étapes, sans information superflue.</p>
							</div>
							<a class="ix-ac-logout" href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>">Se déconnecter</a>
						</div>
						<?php
						$ix_orders = function_exists( 'wc_get_orders' ) ? wc_get_orders(
							array(
								'customer_id' => get_current_user_id(),
								'limit'       => 20,
								'orderby'     => 'date',
								'order'       => 'DESC',
								'status'      => array( 'publish', 'pending', 'processing', 'on-hold', 'completed', 'cancelled', 'refunded', 'failed' ),
							)
						) : array();
						?>
						<?php if ( $ix_orders ) : ?>
							<div class="ix-ac-orders">
								<?php foreach ( $ix_orders as $ix_order ) : ?>
									<?php $ix_data = ix_account_order_payload( $ix_order ); ?>
									<details class="ix-ac-order">
										<summary>
											<span class="ix-ac-order-id">#<?php echo esc_html( $ix_data['id'] ); ?></span>
											<span class="ix-ac-order-date"><?php echo esc_html( $ix_data['date'] ); ?></span>
											<span class="ix-ac-order-status ix-ac-status--<?php echo esc_attr( sanitize_html_class( $ix_data['status'] ) ); ?>"><?php echo esc_html( $ix_data['label'] ); ?></span>
											<span class="ix-ac-order-arrow" aria-hidden="true"></span>
										</summary>
										<div class="ix-ac-order-body">
											<p class="ix-ac-order-note"><?php echo esc_html( $ix_data['note'] ); ?></p>
											<ol class="ix-ac-steps">
												<?php foreach ( $ix_data['timeline'] as $ix_step ) : ?>
													<li class="ix-ac-step ix-ac-step--<?php echo esc_attr( $ix_step['state'] ); ?>">
														<span class="ix-ac-step-dot" aria-hidden="true"></span>
														<span><?php echo esc_html( $ix_step['label'] ); ?></span>
													</li>
												<?php endforeach; ?>
											</ol>
											<p class="ix-ac-order-items"><?php echo esc_html( sprintf( '%d article(s)', $ix_data['items'] ) ); ?></p>
										</div>
									</details>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<div class="ix-ac-empty">
								<p>Aucune commande n’est associée à votre compte pour le moment.</p>
							</div>
						<?php endif; ?>
					</section>
				<?php endif; ?>

				<section class="ix-ac-panel" id="ix-panel-help" role="tabpanel" aria-labelledby="ix-tab-help" data-panel="help">
					<div class="ix-ac-panel-head">
						<h2>Besoin d’aide</h2>
						<p>Une question sur votre compte ou une commande ? Écrivez-nous, notre équipe vous répond par e-mail.</p>
					</div>
					<?php if ( $ix_help_id ) : ?>
						<div class="ix-ac-form">
							<?php echo do_shortcode( '[contact-form-7 id="' . esc_attr( $ix_help_id ) . '"]' ); ?>
						</div>
					<?php endif; ?>
				</section>
			</div>

			<aside class="ix-ac-aside" aria-label="Informations utiles">
				<div class="ix-ac-aside-card">
					<span class="ix-ac-aside-icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></svg>
					</span>
					<h2>Votre espace, simplement</h2>
					<ul class="ix-ac-points">
						<li>Créez votre compte en quelques secondes.</li>
						<li>Consultez le statut de vos commandes à tout moment.</li>
						<li>Contactez notre équipe directement depuis votre espace.</li>
					</ul>
				</div>
				<div class="ix-ac-aside-help">
					<p class="ix-ac-aside-help-title">Une question ?</p>
					<p><?php echo esc_html( function_exists( 'ix_account_phone_note' ) ? ix_account_phone_note() : 'Appelez le +212 522 992 910 en indiquant votre numéro de commande.' ); ?></p>
					<a class="ix-btn ix-btn--white" href="tel:+212522992910">+212 522 992 910</a>
					<a class="ix-ac-aside-mail" href="mailto:contact@inergix.ma">contact@inergix.ma</a>
				</div>
			</aside>
		</div>
	</div>
</main>
<?php
get_footer();
