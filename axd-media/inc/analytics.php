<?php
/**
 * Google Analytics 4 and search-engine verification.
 *
 * Settings → General → "AXD Media analytics": GA4 Measurement ID plus optional
 * Google Search Console and Bing Webmaster verification codes. All three are
 * also available through the REST settings endpoint.
 *
 * The GA4 tag:
 * - loads only when a valid Measurement ID is saved;
 * - is skipped for logged-in staff (anyone who can edit posts), so their own
 *   visits aren't counted;
 * - loads after the page has finished loading, so it doesn't slow the first
 *   view or the animated hero;
 * - sends `generate_lead` on /contact/thank-you/ and `support_case_submitted`
 *   on /support/case-submitted/. The Support Desk shows those pages only once
 *   per submission (refreshes and revisits are redirected), so each event is
 *   counted once.
 *
 * @package AXD_Media
 */

defined( 'ABSPATH' ) || exit;

/**
 * Setting definitions: option name => [ label, pattern, help ].
 *
 * @return array
 */
function axd_analytics_fields() {
	return array(
		'axd_ga4_id'          => array( __( 'Google Analytics 4 Measurement ID', 'axd-media' ), '/^G-[A-Z0-9]{4,16}$/', __( 'Starts with G-. Leave empty to turn Google Analytics off.', 'axd-media' ) ),
		'axd_gsc_verification' => array( __( 'Google Search Console verification code', 'axd-media' ), '/^[A-Za-z0-9_-]{10,100}$/', __( 'Only the content value of the HTML tag. Optional.', 'axd-media' ) ),
		'axd_bing_verification' => array( __( 'Bing Webmaster verification code', 'axd-media' ), '/^[A-Za-z0-9]{10,64}$/', __( 'Only the content value of the msvalidate.01 tag. Optional.', 'axd-media' ) ),
	);
}

/**
 * Keep a value only if it matches its pattern (a pasted full tag is reduced to
 * its content value first).
 *
 * @param string $pattern Allowed pattern.
 * @param mixed  $value   Submitted value.
 * @return string
 */
function axd_analytics_clean( $pattern, $value ) {
	$value = trim( (string) $value );
	if ( preg_match( '/content=["\']([^"\']+)["\']/', $value, $m ) ) {
		$value = $m[1];
	}
	if ( 0 === strpos( $pattern, '/^G-' ) ) {
		$value = strtoupper( $value );
	}
	return preg_match( $pattern, $value ) ? $value : '';
}

/**
 * Register the settings (General screen + REST).
 */
function axd_analytics_register() {
	foreach ( axd_analytics_fields() as $name => $def ) {
		register_setting(
			'general',
			$name,
			array(
				'type'              => 'string',
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => static function ( $value ) use ( $def ) {
					return axd_analytics_clean( $def[1], $value );
				},
			)
		);
	}
}
add_action( 'init', 'axd_analytics_register' );

/**
 * Fields on Settings → General.
 */
function axd_analytics_admin_fields() {
	add_settings_section( 'axd_analytics', __( 'AXD Media analytics', 'axd-media' ), '__return_false', 'general' );
	foreach ( axd_analytics_fields() as $name => $def ) {
		add_settings_field(
			$name,
			$def[0],
			static function () use ( $name, $def ) {
				printf(
					'<input type="text" class="regular-text code" id="%1$s" name="%1$s" value="%2$s" autocomplete="off" spellcheck="false"><p class="description">%3$s</p>',
					esc_attr( $name ),
					esc_attr( get_option( $name, '' ) ),
					esc_html( $def[2] )
				);
			},
			'general',
			'axd_analytics',
			array( 'label_for' => $name )
		);
	}
}
add_action( 'admin_init', 'axd_analytics_admin_fields' );

/**
 * Verification meta tags (front page only, as Google and Bing expect).
 */
function axd_analytics_verification_tags() {
	if ( ! is_front_page() ) {
		return;
	}
	$gsc  = get_option( 'axd_gsc_verification', '' );
	$bing = get_option( 'axd_bing_verification', '' );
	if ( $gsc ) {
		echo '<meta name="google-site-verification" content="' . esc_attr( $gsc ) . '">' . "\n";
	}
	if ( $bing ) {
		echo '<meta name="msvalidate.01" content="' . esc_attr( $bing ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'axd_analytics_verification_tags', 1 );

/**
 * Whether the GA4 tag should load for this request.
 *
 * @return string Measurement ID, or '' when it should not load.
 */
function axd_ga4_active_id() {
	$id = get_option( 'axd_ga4_id', '' );
	if ( '' === $id || is_admin() || is_preview() || is_customize_preview() ) {
		return '';
	}
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return '';
	}
	return (string) apply_filters( 'axd_ga4_id', $id );
}

/**
 * The lead event for a thank-you page, if this is one.
 *
 * @return array|null [ event name, params ].
 */
function axd_ga4_page_event() {
	if ( ! is_page() || ! class_exists( 'AXD_SD_Forms' ) ) {
		return null;
	}
	$map = array(
		'contact/thank-you'      => array( 'generate_lead', array( 'form_type' => 'contact' ) ),
		'support/case-submitted' => array( 'support_case_submitted', array( 'form_type' => 'support' ) ),
	);
	$path = get_page_uri( get_queried_object_id() );
	return $map[ $path ] ?? null;
}

/**
 * Print the GA4 tag. gtag() calls are queued in dataLayer straight away and
 * gtag.js itself is fetched after the window load event.
 */
function axd_ga4_tag() {
	$id = axd_ga4_active_id();
	if ( '' === $id ) {
		return;
	}
	$event = axd_ga4_page_event();
	$js    = 'window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}'
		. 'gtag("js",new Date());gtag("config",' . wp_json_encode( $id ) . ');';
	if ( $event ) {
		$js .= 'gtag("event",' . wp_json_encode( $event[0] ) . ',' . wp_json_encode( $event[1] ) . ');';
	}
	$js .= '(function(){function l(){var s=document.createElement("script");s.async=true;'
		. 's.src="https://www.googletagmanager.com/gtag/js?id="+' . wp_json_encode( rawurlencode( $id ) ) . ';document.head.appendChild(s);}'
		. 'if(document.readyState==="complete"){setTimeout(l,1)}else{window.addEventListener("load",function(){setTimeout(l,1)})}})();';
	wp_print_inline_script_tag( $js, array( 'id' => 'axd-ga4' ) );
}
add_action( 'wp_head', 'axd_ga4_tag', 20 );
