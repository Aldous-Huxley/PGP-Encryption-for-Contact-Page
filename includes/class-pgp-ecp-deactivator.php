<?php
/**
 * File: class-pgp-ecp-deactivator.php
 * Path: blockstream-technologies-encrypted-contact-form-for-pgp/includes/class-pgp-ecp-deactivator.php
 *
 * @package PGP_ECP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Plugin deactivation routines.
 */
class PGP_ECP_Deactivator {

	/**
	 * Deactivate the plugin.
	 *
	 * @return void
	 */
	public static function deactivate() {
		pgp_ecp_log( 'Deactivating Blockstream Technologies Encrypted Contact Form for PGP' );

		// Clean up temporary data.
		delete_transient( 'pgp_ecp_temp_data' );

		pgp_ecp_log( 'Plugin deactivated successfully' );
	}
}
