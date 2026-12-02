=== SystemsPal Review Request Kit – QR Codes for Google Reviews ===
Contributors: systemspal
Tags: google reviews, qr code, review link, shortcode
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A Google review link generator with downloadable QR codes, printable review cards, and SMS and email templates.

== Description ==

Save your business name, Google Place ID or an existing Google review URL. The plugin creates the Place ID review URL and encodes it in your browser using the bundled MIT-licensed qrcode-generator library. Copy one of two SMS templates for after a job or a follow-up, or copy an email template. Each includes your saved review link. You can also download the QR code as SVG or PNG, print a review card, or add the optional website button with [systemspal_google_review_button].

The plugin makes no requests to SystemsPal or third-party services. It has no account, API key, phone number, backend, subscription, or usage fee. An existing URL is used as entered. A Place ID is converted locally to Google's direct review URL.

Ask for honest reviews without offering rewards. Follow Google's review policies.

== Credits ==

Built by SystemsPal. Google is a trademark of Google LLC. SystemsPal is independent of Google. QR encoding uses qrcode-generator 1.4.4 by Kazuhiko Arase under the MIT license.

== Limitations ==

Short Google Maps share links that need Google's redirect resolution cannot be expanded offline. Use a Place ID or paste the final review URL instead. The plugin does not look up Place IDs, inspect Google listings, or validate links over the network. It does not include a block; the shortcode covers the optional site button.

== Installation ==

1. Upload the ZIP through Plugins > Add New > Upload Plugin, or extract this folder into wp-content/plugins.
2. Activate the plugin.
3. Open Settings > Google Review QR and add your business name and a Place ID or direct review URL.
4. Optionally add [systemspal_google_review_button] to a page.

== Frequently Asked Questions ==

= Does this plugin cost anything to run? =
No. QR generation and file creation are local. No API or external service is used.

= Where do I find a Place ID? =
Use Google's Place ID Finder in a browser and paste the ID here. This plugin does not call the finder.

= Can I use my existing review link? =
Yes. Paste it in the Existing Google review URL field.

== Changelog ==

= 1.0.0 =
* Initial release.
