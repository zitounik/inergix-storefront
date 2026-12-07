<?php
/**
 * Compact account-creation form rendered in the footer.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slug used to locate the Contact Form 7 footer account form.
 */
define( 'IX_FOOTER_ACCOUNT_FORM_SLUG', 'ix-cf7-footer-account' );

/**
 * Find the footer account CF7 form ID.
 *
 * @return int
 */
function ix_footer_account_form_id() {
	$option_id = (int) get_option( 'ix_cf7_footer_account', 0 );
	if ( $option_id && get_post( $option_id ) ) {
		return $option_id;
	}

	$cached = get_transient( 'ix_footer_account_form_id' );
	if ( $cached ) {
		return (int) $cached;
	}

	$forms = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'post_status'    => 'publish',
			'name'           => IX_FOOTER_ACCOUNT_FORM_SLUG,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	$id = ! empty( $forms ) ? (int) $forms[0] : 0;
	if ( $id ) {
		set_transient( 'ix_footer_account_form_id', $id, DAY_IN_SECONDS );
	}

	return $id;
}

/**
 * Render the compact account form, with a safe fallback if CF7 is inactive.
 */
function ix_footer_account_form() {
	$id = ix_footer_account_form_id();

	if ( $id && function_exists( 'wpcf7_contact_form' ) ) {
		echo do_shortcode( '[contact-form-7 id="' . $id . '" title="Créer mon compte"]' );
		return;
	}

	$account_url = function_exists( 'ix_page_url' )
		? ix_page_url( 'mon-compte', home_url( '/mon-compte/' ) )
		: home_url( '/mon-compte/' );

	echo '<a class="ix-footer-account-fallback" href="' . esc_url( $account_url ) . '">Créer mon compte</a>';
}
