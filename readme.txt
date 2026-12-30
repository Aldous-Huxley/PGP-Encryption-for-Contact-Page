=== BST Encrypted Contact Form for PGP ===
Contributors: jwebber74
Donate link: https://buymeacoffee.com/stanghellini
Tags: pgp, encryption, contact form, security, turnstile
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.1.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Standalone contact form that encrypts each message with your OpenPGP public key. Optional Cloudflare Turnstile CAPTCHA.

== Description ==
BST Encrypted Contact Form for PGP provides a standalone contact form for your WordPress site. When a visitor submits the form, the plugin encrypts the message on your server with your OpenPGP public key and emails only the encrypted text. Place the form on any page or post with the `[bst_encrypted_contact_form_for_pgp]` shortcode.

This plugin does not retrofit, extend, or modify Contact Form 7 or any other third-party contact form plugin. It supplies its own form, settings page, and shortcodes.

Optional Cloudflare Turnstile CAPTCHA helps prevent spam. Debugging controls write to a private plugin log with email addresses redacted.

Requires PHP 7.4 or later (tested up to PHP 8.4) and the PHP gnupg extension. See Requirements below.

**Key Features:**
* Standalone shortcode contact form: `[bst_encrypted_contact_form_for_pgp]`
* Display your OpenPGP public key: `[bst_encrypted_contact_form_for_pgp_public_key]` (shows the armored public key saved in the settings, or "No public key available.")
* Admin settings for your OpenPGP public key, recipient email, and optional Cloudflare Turnstile
* Enable/disable Turnstile CAPTCHA via a checkbox in Settings > BST Encrypted Contact
* Enable/disable detailed debugging logs (no `WP_DEBUG` needed); logs go to a private, protected plugin log file with email addresses redacted, and can be viewed or deleted from the settings page
* Optional "Powered by" credit on the public form, off by default
* Optional custom admin URL for WordPress admin login obfuscation
* AJAX-powered form submission for seamless user experience
* Responsive, styled form that integrates with your theme
* Uses the GnuPG PHP extension for encryption (requires server support)

Once installed, configure the plugin in **Settings > BST Encrypted Contact**, then add the shortcodes to any page or post.

== Requirements ==
* WordPress 6.0 or later (tested up to 7.2).
* PHP 7.4 or later. Tested up to PHP 8.4 (8.4.26).
* The PHP `gnupg` extension (PECL gnupg), which uses the GnuPG library on the server. Tested with gnupg extension 1.5.2 (GPGME 1.24.2) and GnuPG 2.4.7.

== Installation ==
1. Confirm that the PHP `gnupg` extension is enabled on your server. Ask your host if you are unsure.
2. In WordPress, go to **Plugins > Add New > Upload Plugin**, choose the plugin zip, then click **Install Now** and **Activate**. Alternatively, upload the `bst-encrypted-contact-form-for-pgp` folder to `/wp-content/plugins/` and activate **BST Encrypted Contact Form for PGP** on the Plugins screen.
3. Go to **Settings > BST Encrypted Contact**.
4. Paste your ASCII-armored OpenPGP public key (it must include the line `-----BEGIN PGP PUBLIC KEY BLOCK-----`).
5. Enter the recipient email address that should receive the encrypted messages.
6. Optionally enable Cloudflare Turnstile and enter your Site Key and Secret Key from the [Cloudflare Dashboard](https://dash.cloudflare.com/turnstile).
7. Optionally enable debugging logs while you test, then turn them off when you are finished.
8. Optionally check **Show Powered By Credit** if you want a "Powered by" link at the bottom of the public form. This is off by default and is not required.
9. Click **Save Changes**.
10. Create or edit a page or post, add the shortcode `[bst_encrypted_contact_form_for_pgp]`, and publish it. The standalone encrypted contact form appears on that page.
11. Optionally add `[bst_encrypted_contact_form_for_pgp_public_key]` to a page if you want visitors to see your saved public key.

This plugin does not add encryption to Contact Form 7 or other third-party forms. Use the shortcode above to place this plugin's own form.

**Note:** Your server must have the GnuPG PHP extension enabled. Check with your host if encryption fails.

== Frequently Asked Questions ==

= What does this plugin do? =
It provides a standalone contact form. You place that form on any page with `[bst_encrypted_contact_form_for_pgp]`. Submitted messages are encrypted with your OpenPGP public key before they are emailed. The plugin does not change Contact Form 7 or any other third-party contact form plugin.

= What are the server requirements for this plugin to run? =
This plugin requires the following PHP extensions to be enabled on your webserver: `gnupg`, `json`, `mbstring`, `openssl`.

= How do I implement this contact form? =
1. Configure the plugin in **Settings > BST Encrypted Contact** in your WordPress admin panel.
2. Use the shortcode `[bst_encrypted_contact_form_for_pgp]` to embed this plugin's standalone form on any page or post.

= How do I enable Cloudflare Turnstile CAPTCHA? =
1. Go to **Settings > BST Encrypted Contact**.
2. Check the **Enable Cloudflare Turnstile** checkbox.
3. Enter your Site Key and Secret Key from the [Cloudflare Dashboard](https://dash.cloudflare.com/turnstile).
4. Save settings. The CAPTCHA will appear on the `[bst_encrypted_contact_form_for_pgp]` shortcode.

= Does this plugin work with Contact Form 7 or other contact form plugins? =
No. This plugin provides its own standalone contact form, placed on any page or post with the `[bst_encrypted_contact_form_for_pgp]` shortcode. It does not retrofit, extend, or modify Contact Form 7, WPForms, Gravity Forms, or any other third-party contact form plugin.

= What if the GnuPG extension is not available? =
The plugin shows an admin notice and does not load the form until the `gnupg` PHP extension is available. Contact your hosting provider to enable the extension.

= How do I get an OpenPGP public key? =
Generate one using tools like GnuPG (`gpg --gen-key`) or services like Proton Mail, then export it in armored format (`gpg --armor --export your-email@example.com`) and paste it into the plugin’s admin settings.

= How do I enable debugging logs? =
**Important:** "Enable Debugging Logs" only enables the plugin's own private log in `wp-content/uploads/pgp-ecp-logs/`. It does NOT enable WordPress's built-in debugging (`WP_DEBUG` in `wp-config.php`), does not change `WP_DEBUG`, and does not write to `wp-content/debug.log`. Email addresses are redacted in the log. Turn the option off when you have finished troubleshooting.

1. Go to **Settings > BST Encrypted Contact** and check **Enable Debugging Logs**.
2. Logs are written to the plugin's own file in `wp-content/uploads/pgp-ecp-logs/` (random file name, protected by `index.php` and a deny-all `.htaccess`; on Nginx, also deny that folder in your server config). The path and size are shown on the settings page.
3. Email addresses are always redacted in logs (e.g. `A********@*****.com`) and message contents are never logged.
4. Use **View debug log** (opens the most recent 500 KB in a new tab, administrators only) or **Delete debug log** on the settings page. If the log folder cannot be written, the settings page shows the reason. Neither button touches `wp-content/debug.log`. Front-end debug messages also appear in the browser console.

= Is the form secure? =
Yes, it uses WordPress nonces, sanitization, OpenPGP encryption, and optional Cloudflare Turnstile CAPTCHA. Always keep WordPress and plugins updated for maximum security.

== External services ==

This plugin can connect to Cloudflare Turnstile, a CAPTCHA service, to protect the contact form from spam. It is disabled by default and is only used when an administrator enables "Enable Cloudflare Turnstile" and enters Turnstile keys in Settings > BST Encrypted Contact.

* When enabled, the Turnstile script (https://challenges.cloudflare.com/turnstile/v0/api.js) is loaded on front-end pages. Cloudflare requires this script to be loaded from its servers; it cannot be bundled with the plugin. The visitor's browser sends data to Cloudflare (such as IP address, browser characteristics and interaction signals) so Cloudflare can decide whether the visitor is human.
* When the form is submitted, the server sends the Turnstile token and your Turnstile secret key to https://challenges.cloudflare.com/turnstile/v0/siteverify to verify it.

Service provided by Cloudflare, Inc.: [Terms of Service](https://www.cloudflare.com/website-terms/), [Privacy Policy](https://www.cloudflare.com/privacypolicy/), [Turnstile privacy addendum](https://www.cloudflare.com/turnstile-privacy-policy/).

== Credits ==

* The "Buy me a coffee" button on the settings page is plain local HTML/CSS. No Buy Me a Coffee script or remote font is loaded; it is only a link to https://buymeacoffee.com/stanghellini.
* Cookie font by Ania Kruk, licensed under the SIL Open Font License 1.1. It is bundled unmodified as `assets/fonts/Cookie-Regular.ttf`, with the license in `assets/fonts/Cookie-OFL.txt`. Source: https://github.com/google/fonts/tree/main/ofl/cookie (commit 90abd17b4f97671435798b6147b698aa9087612f).

== Screenshots ==
1. Admin settings page for configuring the OpenPGP public key, Turnstile, and debugging.
2. Frontend standalone contact form with optional Cloudflare Turnstile CAPTCHA.

== Changelog ==
= 2.1.0 =
* Added an optional "Powered by" credit on the public contact form. The setting is off by default and is never required.
* WordPress.org review: display name is BST Encrypted Contact Form for PGP; slug and text domain are `bst-encrypted-contact-form-for-pgp`.
* Description, installation, and FAQ now state that this is a standalone shortcode form and that it does not modify Contact Form 7 or other third-party contact form plugins.
* Nested setting keys and related CSS/HTML IDs use the `pgp_ecp` prefix. Shortcodes are `[bst_encrypted_contact_form_for_pgp]` and `[bst_encrypted_contact_form_for_pgp_public_key]`.
* WordPress.org Plugin Check compliance: GPL-2.0-or-later license, readme header fixes, escaping, sanitization and i18n (text domain bst-encrypted-contact-form-for-pgp).
* Debug logging (PHP and browser console) only runs when "Enable Debugging Logs" is checked; WP_DEBUG is no longer required.
* Removed duplicate inline admin script; admin stylesheet is now loaded on the settings page.
* Documented the optional Cloudflare Turnstile external service.
* Privacy: email addresses are redacted in all debug output (pgp_ecp_redact_email() plus automatic scrubbing of every log line).
* Debug output now goes to a private plugin log file in wp-content/uploads/pgp-ecp-logs/ instead of the shared debug.log.
* Restored the public-key shortcode (from 1.0.0; missing in 2.0.x), which displays your saved public key. It is now `[bst_encrypted_contact_form_for_pgp_public_key]`.
* Added a local "Buy me a coffee" button to the settings page (no remote script; bundled Cookie font, SIL OFL 1.1).
* Added "View debug log" and "Delete debug log" buttons to the settings page. Uninstall removes the log folder.

= 2.0.0 =
* Added Cloudflare Turnstile CAPTCHA integration with enable/disable checkbox.
* Added debugging control with **Enable Debugging Logs** checkbox.
* Updated version to 2.0.0.
* Improved form submission reliability and error handling.

= 1.0.0 =
* Initial release: standalone contact form with OpenPGP encryption.

== Upgrade Notice ==
= 2.1.0 =
Compliance and security hardening (GPL-2.0-or-later, escaping, sanitization, i18n). Debug logs are private and redact emails; WP_DEBUG is not required. Shortcodes are now [bst_encrypted_contact_form_for_pgp] and [bst_encrypted_contact_form_for_pgp_public_key]. Requires PHP 7.4+ and gnupg.

= 2.0.0 =
Adds optional Cloudflare Turnstile CAPTCHA and debugging controls in Settings > BST Encrypted Contact. Requires the GnuPG PHP extension.

= 1.0.0 =
Initial version. No upgrades needed.
