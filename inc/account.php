<?php
/**
 * INERGIX – customer account, order follow-up and assistance.
 *
 * The UI is rendered by page-mon-compte.php. Contact Form 7 supplies the three
 * forms; this module wires them to a real WooCommerce customer/order lookup
 * while staying inside the site's charte graphique and French copy.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact Form 7 form ID stored in a WordPress option.
 *
 * @param string $key create|track|help.
 * @return int
 */
function ix_account_form_id( $key ) {
	$options = array(
		'create' => 'ix_cf7_account_create',
		'track'  => 'ix_cf7_order_track',
		'help'   => 'ix_cf7_account_help',
	);

	return isset( $options[ $key ] ) ? (int) get_option( $options[ $key ], 0 ) : 0;
}

/**
 * Account-creation form IDs: the full page form and the compact footer form.
 *
 * @return int[]
 */
function ix_account_create_form_ids() {
	return array_filter(
		array(
			ix_account_form_id( 'create' ),
			(int) get_option( 'ix_cf7_footer_account', 0 ),
		)
	);
}

/**
 * Whether a CF7 form is one of the account-creation forms.
 *
 * @param int $form_id Submitted form ID.
 * @return bool
 */
function ix_account_is_create_form( $form_id ) {
	return in_array( (int) $form_id, ix_account_create_form_ids(), true );
}

/**
 * Friendly French labels for WooCommerce order statuses.
 *
 * No price and no shipping/delivery wording is ever exposed here.
 *
 * @return array
 */
function ix_account_status_labels() {
	return array(
		'pending'        => 'En attente de confirmation',
		'processing'     => 'Confirmée · en préparation',
		'on-hold'        => 'En attente',
		'completed'      => 'Terminée',
		'cancelled'      => 'Annulée',
		'refunded'       => 'Remboursée',
		'failed'         => 'Non confirmée',
		'checkout-draft' => 'Brouillon',
		'trash'          => 'Archivée',
	);
}

/**
 * Short explanatory notes, one per order status.
 *
 * @return array
 */
function ix_account_status_notes() {
	return array(
		'pending'        => 'Votre demande est enregistrée. La confirmation vous sera envoyée par e-mail.',
		'processing'     => 'Votre commande est confirmée et en cours de préparation.',
		'on-hold'        => 'Votre commande est en attente. Notre équipe la reprendra sous peu.',
		'completed'      => 'Votre commande est terminée. Pour toute question, appelez le +212 522 992 910.',
		'cancelled'      => 'Cette commande a été annulée. Contactez-nous pour en savoir plus.',
		'refunded'       => 'Cette commande a été remboursée. Contactez-nous pour en savoir plus.',
		'failed'         => 'La commande n’a pas été confirmée. Contactez-nous pour en savoir plus.',
		'checkout-draft' => 'Cette commande n’a pas été finalisée.',
		'trash'          => 'Cette commande a été archivée.',
	);
}

/**
 * Progress rank used by the four-step status timeline.
 *
 * @param string $status WooCommerce status slug.
 * @return int
 */
function ix_account_status_rank( $status ) {
	$ranks = array(
		'pending'    => 1,
		'processing' => 2,
		'on-hold'    => 2,
		'completed'  => 4,
	);

	return isset( $ranks[ $status ] ) ? (int) $ranks[ $status ] : 0;
}

/**
 * The confirmation-only shortcode used in the side panel and empty states.
 *
 * @return string
 */
function ix_account_phone_note() {
	return 'Une question sur votre compte ou votre commande ? Appelez le +212 522 992 910 en indiquant votre numéro de commande.';
}

/**
 * The order-tracking form must not send an e-mail on every lookup.
 *
 * CF7 still fires `wpcf7_mail_sent` when mail is skipped, which is the hook the
 * front-end uses to launch the AJAX lookup.
 *
 * @param bool            $skip Whether mail is skipped.
 * @param WPCF7_ContactForm $form Current form.
 * @return bool
 */
function ix_account_skip_tracking_mail( $skip, $form ) {
	$track_id = ix_account_form_id( 'track' );

	return $track_id && (int) $form->id() === $track_id ? true : $skip;
}
add_filter( 'wpcf7_skip_mail', 'ix_account_skip_tracking_mail', 10, 2 );

/**
 * Refuse a second account for an address that is already registered.
 *
 * @param WPCF7_Validation $result Validation result.
 * @param WPCF7_FormTag    $tag    Current field.
 * @return WPCF7_Validation
 */
function ix_account_validate_new_email( $result, $tag ) {
	if ( ! ix_account_is_create_form( $_POST['_wpcf7'] ?? 0 ) || 'ix-email' !== $tag->name ) {
		return $result;
	}

	$email = sanitize_email( wp_unslash( $_POST['ix-email'] ?? '' ) );

	if ( $email && email_exists( $email ) ) {
		$result->invalidate(
			$tag,
			'Un compte existe déjà avec cette adresse. Utilisez l’onglet « Mon espace » pour vous connecter.'
		);
	}

	return $result;
}
add_filter( 'wpcf7_validate_email', 'ix_account_validate_new_email', 10, 2 );

/**
 * Create the WooCommerce customer after a valid CF7 account request.
 *
 * @param WPCF7_ContactForm $form Submitted form.
 * @return void
 */
function ix_account_create_customer( $form ) {
	if ( ! ix_account_is_create_form( $form->id() ) ) {
		return;
	}

	$email = sanitize_email( wp_unslash( $_POST['ix-email'] ?? '' ) );
	$name  = sanitize_text_field( wp_unslash( $_POST['ix-name'] ?? '' ) );
	$phone = sanitize_text_field( wp_unslash( $_POST['ix-phone'] ?? '' ) );
	$company = sanitize_text_field( wp_unslash( $_POST['ix-company'] ?? '' ) );

	if ( ! $email || ! is_email( $email ) || email_exists( $email ) ) {
		return;
	}

	/* The compact footer form only asks for an e-mail address. */
	if ( '' === trim( $name ) ) {
		$local = strstr( $email, '@', true );
		$name  = ucwords( sanitize_text_field( str_replace( array( '.', '_', '-', '+' ), ' ', $local ) ) );
	}

	$names = preg_split( '/\s+/', trim( $name ) );
	$first = array_shift( $names );
	$last  = $names ? implode( ' ', $names ) : '';

	$customer_id = 0;

	if ( function_exists( 'wc_create_new_customer' ) ) {
		$customer_id = wc_create_new_customer( $email, '', '' );

		if ( is_wp_error( $customer_id ) ) {
			$customer_id = 0;
		}
	}

	if ( ! $customer_id ) {
		$customer_id = wp_create_user( $email, wp_generate_password( 20, true ), $email );
	}

	if ( is_wp_error( $customer_id ) || ! $customer_id ) {
		return;
	}

	update_user_meta( $customer_id, 'first_name', $first );
	update_user_meta( $customer_id, 'last_name', $last );
	update_user_meta( $customer_id, 'billing_first_name', $first );
	update_user_meta( $customer_id, 'billing_last_name', $last );
	update_user_meta( $customer_id, 'billing_email', $email );
	update_user_meta( $customer_id, 'billing_phone', $phone );
	update_user_meta( $customer_id, 'billing_company', $company );

	if ( function_exists( 'wc_new_customer_notification' ) ) {
		wc_new_customer_notification( get_userdata( $customer_id ) );
	} else {
		wp_new_user_notification( $customer_id, null, 'user' );
	}
}
add_action( 'wpcf7_mail_sent', 'ix_account_create_customer' );

/**
 * Build the shared payload for one WooCommerce order.
 *
 * @param WC_Order $order Order object.
 * @return array
 */
function ix_account_order_payload( $order ) {
	$status = $order->get_status();
	$labels = ix_account_status_labels();
	$notes  = ix_account_status_notes();
	$rank   = ix_account_status_rank( $status );

	$steps = array( 'Commande enregistrée', 'Confirmation', 'En préparation', 'Clôture' );
	$timeline = array();

	foreach ( $steps as $index => $label ) {
		$step_rank = $index + 1;
		$timeline[] = array(
			'label'  => $label,
			'state'  => $rank >= $step_rank ? 'done' : ( $rank + 1 === $step_rank ? 'current' : 'todo' ),
		);
	}

	$items = 0;
	foreach ( $order->get_items() as $item ) {
		$items += (int) $item->get_quantity();
	}

	$created = $order->get_date_created();

	return array(
		'id'        => (int) $order->get_order_number(),
		'date'      => $created ? $created->date_i18n( 'd/m/Y' ) : '',
		'status'    => $status,
		'label'     => isset( $labels[ $status ] ) ? $labels[ $status ] : ucfirst( str_replace( '-', ' ', $status ) ),
		'note'      => isset( $notes[ $status ] ) ? $notes[ $status ] : 'Le statut de votre commande est mis à jour par notre équipe.',
		'items'     => $items,
		'timeline'  => $timeline,
	);
}

/**
 * AJAX: look up one order with its number + the billing e-mail address.
 *
 * @return void
 */
function ix_account_ajax_track_order() {
	check_ajax_referer( 'ix-account-nonce', 'nonce' );

	if ( ! function_exists( 'wc_get_order' ) ) {
		wp_send_json_error( array( 'message' => 'Le suivi des commandes est momentanément indisponible.' ) );
	}

	$order_id = absint( $_POST['order_id'] ?? 0 );
	$email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

	if ( ! $order_id || ! $email ) {
		wp_send_json_error( array( 'message' => 'Indiquez un numéro de commande et une adresse e-mail valides.' ) );
	}

	$ip       = md5( (string) ( $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$cache_key = 'ix_track_' . $ip;
	$attempts = (int) get_transient( $cache_key );

	if ( $attempts >= 12 ) {
		wp_send_json_error( array( 'message' => 'Trop de recherches. Réessayez dans quelques minutes ou appelez le +212 522 992 910.' ) );
	}

	set_transient( $cache_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );

	$order = wc_get_order( $order_id );
	$not_found = 'Aucune commande ne correspond à ces informations. Vérifiez le numéro et l’adresse e-mail, ou appelez le +212 522 992 910.';

	if ( ! $order ) {
		wp_send_json_error( array( 'message' => $not_found ) );
	}

	$billing = strtolower( trim( (string) $order->get_billing_email() ) );
	$wanted  = strtolower( trim( $email ) );
	$allowed = ( $billing && hash_equals( $billing, $wanted ) );

	if ( ! $allowed && is_user_logged_in() && (int) $order->get_customer_id() === get_current_user_id() ) {
		$allowed = true;
	}

	if ( ! $allowed ) {
		wp_send_json_error( array( 'message' => $not_found ) );
	}

	wp_send_json_success( ix_account_order_payload( $order ) );
}
add_action( 'wp_ajax_ix_track_order', 'ix_account_ajax_track_order' );
add_action( 'wp_ajax_nopriv_ix_track_order', 'ix_account_ajax_track_order' );

/**
 * AJAX: sign in without leaving the account page.
 *
 * Uses WordPress' own wp_signon() so all native password and cookie rules
 * apply. Failed attempts are throttled because this endpoint is public.
 *
 * @return void
 */
function ix_account_ajax_login() {
	check_ajax_referer( 'ix-account-nonce', 'nonce' );

	$ip        = md5( (string) ( $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$cache_key = 'ix_login_' . $ip;
	$attempts  = (int) get_transient( $cache_key );

	if ( $attempts >= 8 ) {
		wp_send_json_error( array( 'message' => 'Trop de tentatives. Réessayez dans quelques minutes ou réinitialisez votre mot de passe.' ) );
	}

	$login    = sanitize_user( wp_unslash( $_POST['log'] ?? '' ) );
	$password = (string) wp_unslash( $_POST['pwd'] ?? '' );
	$remember = ! empty( $_POST['rememberme'] );

	if ( '' === $login || '' === $password ) {
		wp_send_json_error( array( 'message' => 'Indiquez votre identifiant et votre mot de passe.' ) );
	}

	set_transient( $cache_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );

	$user = wp_signon(
		array(
			'user_login'    => $login,
			'user_password' => $password,
			'remember'      => $remember,
		),
		false
	);

	if ( is_wp_error( $user ) ) {
		wp_send_json_error( array( 'message' => 'Identifiant ou mot de passe incorrect.' ) );
	}

	wp_send_json_success(
		array(
			'redirect' => esc_url_raw( home_url( '/mon-compte/' ) ),
		)
	);
}
add_action( 'wp_ajax_nopriv_ix_account_login', 'ix_account_ajax_login' );

/**
 * AJAX: send a WordPress password-reset link without leaving the page.
 *
 * Always returns the same neutral message so an e-mail address cannot be
 * probed through this public endpoint.
 *
 * @return void
 */
function ix_account_ajax_lost_password() {
	check_ajax_referer( 'ix-account-nonce', 'nonce' );

	$ip        = md5( (string) ( $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$cache_key = 'ix_reset_' . $ip;
	$attempts  = (int) get_transient( $cache_key );

	if ( $attempts >= 5 ) {
		wp_send_json_error( array( 'message' => 'Trop de demandes. Réessayez dans quelques minutes.' ) );
	}

	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Indiquez une adresse e-mail valide.' ) );
	}

	set_transient( $cache_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );

	retrieve_password( $email );

	wp_send_json_success(
		array(
			'message' => 'Si cette adresse est associée à un compte, un lien de réinitialisation vient d’être envoyé.',
		)
	);
}
add_action( 'wp_ajax_nopriv_ix_account_lost_password', 'ix_account_ajax_lost_password' );
