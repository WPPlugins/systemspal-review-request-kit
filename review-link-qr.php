<?php
/**
 * Plugin Name: SystemsPal Review Request Kit – QR Codes for Google Reviews
 * Description: Create Google review links, QR codes, customer message templates and printable review cards on your own site.
 * Version: 1.0.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: systemspal-review-request-kit
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'SP_REVIEW_QR_VERSION', '1.0.0' );
define( 'SP_REVIEW_QR_FILE', __FILE__ );

function sp_review_qr_defaults() {
	return array( 'business_name' => '', 'place_id' => '', 'review_url' => '', 'button_label' => __( 'Leave us a Google review', 'systemspal-review-request-kit' ) );
}

function sp_review_qr_settings() {
	return wp_parse_args( get_option( 'sp_review_qr_settings', array() ), sp_review_qr_defaults() );
}

function sp_review_qr_link( $settings = null ) {
	$s = $settings ? $settings : sp_review_qr_settings();
	$url = trim( $s['review_url'] );
	if ( $url ) { return esc_url_raw( $url ); }
	if ( $s['place_id'] ) { return 'https://search.google.com/local/writereview?placeid=' . rawurlencode( $s['place_id'] ); }
	return '';
}

add_action( 'admin_menu', function() {
	add_options_page( __( 'Google Review QR', 'systemspal-review-request-kit' ), __( 'Google Review QR', 'systemspal-review-request-kit' ), 'manage_options', 'systemspal-review-qr', 'sp_review_qr_admin_page' );
} );

add_action( 'admin_init', function() {
	register_setting( 'sp_review_qr_group', 'sp_review_qr_settings', array( 'sanitize_callback' => 'sp_review_qr_sanitize' ) );
} );

function sp_review_qr_sanitize( $input ) {
	$out = sp_review_qr_defaults();
	$out['business_name'] = sanitize_text_field( $input['business_name'] ?? '' );
	$out['place_id'] = sanitize_text_field( $input['place_id'] ?? '' );
	$out['review_url'] = esc_url_raw( trim( $input['review_url'] ?? '' ), array( 'https' ) );
	$out['button_label'] = sanitize_text_field( $input['button_label'] ?? $out['button_label'] );
	return $out;
}

function sp_review_qr_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	wp_enqueue_script( 'sp-review-qr-vendor', plugins_url( 'assets/qrcode.js', __FILE__ ), array(), '1.4.4', true );
	wp_enqueue_script( 'sp-review-qr-admin', plugins_url( 'assets/admin.js', __FILE__ ), array( 'sp-review-qr-vendor' ), SP_REVIEW_QR_VERSION, true );
	wp_enqueue_style( 'sp-review-qr-admin', plugins_url( 'assets/admin.css', __FILE__ ), array(), SP_REVIEW_QR_VERSION );
	$s = sp_review_qr_settings();
	wp_localize_script( 'sp-review-qr-admin', 'spReviewQr', array( 'link' => sp_review_qr_link( $s ), 'business' => $s['business_name'], 'strings' => array( 'noLink' => __( 'Add a Place ID or review URL in settings to generate your QR code.', 'systemspal-review-request-kit' ), 'copied' => __( 'Copied', 'systemspal-review-request-kit' ) ) ) );
	?>
	<div class="wrap sp-review-wrap"><h1><?php esc_html_e( 'SystemsPal Review Request Kit – QR Codes for Google Reviews', 'systemspal-review-request-kit' ); ?></h1>
	<p><?php esc_html_e( 'Create review materials on this site.', 'systemspal-review-request-kit' ); ?></p>
	<form method="post" action="options.php" class="sp-review-settings"><?php settings_fields( 'sp_review_qr_group' ); ?>
	<h2><?php esc_html_e( 'Business settings', 'systemspal-review-request-kit' ); ?></h2>
	<label><?php esc_html_e( 'Business name', 'systemspal-review-request-kit' ); ?><input type="text" name="sp_review_qr_settings[business_name]" value="<?php echo esc_attr( $s['business_name'] ); ?>" class="regular-text"></label>
	<label><?php esc_html_e( 'Google Place ID', 'systemspal-review-request-kit' ); ?><input type="text" name="sp_review_qr_settings[place_id]" value="<?php echo esc_attr( $s['place_id'] ); ?>" class="regular-text" placeholder="ChIJ…"></label>
	<p class="description"><?php esc_html_e( 'A Place ID creates a direct Google review link. Find it in Google’s Place ID Finder.', 'systemspal-review-request-kit' ); ?></p>
	<label><?php esc_html_e( 'Existing Google review URL (optional)', 'systemspal-review-request-kit' ); ?><input type="url" name="sp_review_qr_settings[review_url]" value="<?php echo esc_attr( $s['review_url'] ); ?>" class="large-text" placeholder="https://g.page/r/…/review"></label>
	<label><?php esc_html_e( 'Website button label', 'systemspal-review-request-kit' ); ?><input type="text" name="sp_review_qr_settings[button_label]" value="<?php echo esc_attr( $s['button_label'] ); ?>" class="regular-text"></label>
	<?php submit_button( __( 'Save settings', 'systemspal-review-request-kit' ) ); ?></form>
	<div class="sp-review-grid"><section class="sp-review-card"><h2><?php esc_html_e( 'Your review link', 'systemspal-review-request-kit' ); ?></h2><p class="sp-review-link" id="sp-review-link"></p><button type="button" class="button" data-copy="link"><?php esc_html_e( 'Copy link', 'systemspal-review-request-kit' ); ?></button>
	<h3><?php esc_html_e( 'QR code', 'systemspal-review-request-kit' ); ?></h3><div id="sp-review-qr"></div><div class="sp-actions"><button type="button" class="button" data-download="svg">Download SVG</button><button type="button" class="button" data-download="png">Download PNG</button></div><button type="button" class="button" id="sp-print-card"><?php esc_html_e( 'Print review card', 'systemspal-review-request-kit' ); ?></button></section>
	<section class="sp-review-card"><h2><?php esc_html_e( 'Ready-to-send messages', 'systemspal-review-request-kit' ); ?></h2>
	<?php foreach ( array( 'after' => __( 'After the job', 'systemspal-review-request-kit' ), 'followup' => __( 'A few days later', 'systemspal-review-request-kit' ), 'email' => __( 'By email', 'systemspal-review-request-kit' ) ) as $key => $label ) : ?><div class="sp-template"><h3><?php echo esc_html( $label ); ?></h3><textarea id="sp-template-<?php echo esc_attr( $key ); ?>" readonly></textarea><button type="button" class="button" data-copy="<?php echo esc_attr( $key ); ?>"><?php esc_html_e( 'Copy', 'systemspal-review-request-kit' ); ?></button></div><?php endforeach; ?>
	</section></div>
	<p class="sp-shortcode"><strong><?php esc_html_e( 'Website button shortcode:', 'systemspal-review-request-kit' ); ?></strong> <code>[systemspal_google_review_button]</code></p>
	</div><?php
}

add_action( 'wp_enqueue_scripts', function() {
	wp_register_style( 'sp-review-qr-public', plugins_url( 'assets/public.css', __FILE__ ), array(), SP_REVIEW_QR_VERSION );
} );

add_shortcode( 'systemspal_google_review_button', function( $atts ) {
	$s = sp_review_qr_settings(); $url = sp_review_qr_link( $s );
	if ( ! $url ) { return ''; }
	wp_enqueue_style( 'sp-review-qr-public' );
	$a = shortcode_atts( array( 'label' => $s['button_label'], 'class' => '' ), $atts, 'systemspal_google_review_button' );
	return '<a class="sp-review-button ' . esc_attr( $a['class'] ) . '" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $a['label'] ) . '</a>';
} );
