<?php
/**
 * File: class-pgp-ecp-activator.php
 * Path: blockstream-technologies-encrypted-contact-form-for-pgp/includes/class-pgp-ecp-activator.php
 *
 * @package PGP_ECP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Plugin activation routines.
 */
class PGP_ECP_Activator {

	/**
	 * Activate the plugin.
	 *
	 * @return void
	 */
	public static function activate() {
		pgp_ecp_log( 'Activating Blockstream Technologies Encrypted Contact Form for PGP' );

		if ( ! extension_loaded( 'gnupg' ) ) {
			pgp_ecp_log( 'Activation failed - PHP gnupg extension not loaded.' );
			wp_die( esc_html__( 'Blockstream Technologies Encrypted Contact Form for PGP requires the PHP gnupg extension. Please install it and try again.', 'blockstream-technologies-encrypted-contact-form-for-pgp' ) );
		}

		pgp_ecp_migrate_option_keys();

		// Set default options.
		$options = get_option( 'pgp_ecp_options', array() );
		if ( empty( $options ) ) {
			$options = array(
				'pgp_ecp_public_key'           => '',
				'pgp_ecp_recipient_email'      => '',
				'pgp_ecp_admin_url'            => '',
				'pgp_ecp_enable_debugging'     => 0,
				'pgp_ecp_enable_turnstile'     => 0,
				'pgp_ecp_turnstile_site_key'   => '',
				'pgp_ecp_turnstile_secret_key' => '',
				'pgp_ecp_show_powered_by'      => 0,
			);
			update_option( 'pgp_ecp_options', $options );
			pgp_ecp_log( 'Default options set during activation' );
		}

		pgp_ecp_log( 'Plugin activated successfully' );
	}
}
