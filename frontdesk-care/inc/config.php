<?php
/** Site profile: the nouns, questions and consents that make the same engine fit a dental, yoga, sleep, prenatal or senior-care site. */
defined( 'ABSPATH' ) || exit;

function fdc_default_profile() {
	return array(
		'kind'       => 'general',
		'provider'   => array( 'one' => 'provider', 'many' => 'providers', 'slug' => 'providers' ),
		'service'    => array( 'one' => 'service', 'many' => 'services', 'slug' => 'service' ),
		'city'       => array( 'one' => 'city', 'many' => 'cities', 'slug' => 'city' ),
		'class'      => array( 'one' => 'class', 'many' => 'classes', 'slug' => 'classes' ),
		'visit'      => 'appointment',
		'price_unit' => 'visit',
		'modes'      => array( 'clinic' => 'In person', 'video' => 'Video call' ),
		'features'   => array(),
		'intake'     => array(),
		'consents'   => array(),
		'schema'     => 'LocalBusiness',
		'classes'    => false,
		'for_whom'   => array( 'me' => 'Me', 'other' => 'Someone I care for' ),
		'disclaimer' => 'This site helps you find and request appointments. It does not give medical advice.',
	);
}

/** Built-in consents. Themes add their own; the version is bumped when an admin edits the wording. */
function fdc_base_consents() {
	return array(
		array( 'id' => 'contact', 'required' => true, 'version' => 1, 'label' => 'Contact me about this request', 'text' => 'I agree that my name and contact details are shared with the person I am booking, only to arrange and manage this request.' ),
		array( 'id' => 'health', 'required' => false, 'version' => 1, 'gates' => 'intake', 'label' => 'Share health details before the visit', 'text' => 'I agree that the answers I give below are shared with the person I am booking so they can prepare. I can say no and still send my request.' ),
		array( 'id' => 'reminders', 'required' => false, 'version' => 1, 'label' => 'Send me reminders', 'text' => 'I agree to get email reminders about this booking. Reminders never mention why I am coming.' ),
	);
}

function fdc_regions() {
	return array(
		'us' => array( 'label' => 'United States', 'currency' => '$', 'factor' => 1, 'round' => 5, 'emergency' => '911', 'cities' => array( 'Portland', 'Austin', 'Chicago', 'Denver' ) ),
		'uk' => array( 'label' => 'United Kingdom', 'currency' => '£', 'factor' => 0.7, 'round' => 5, 'emergency' => '999', 'cities' => array( 'London', 'Manchester', 'Bristol', 'Leeds' ) ),
		'eu' => array( 'label' => 'European Union', 'currency' => '€', 'factor' => 0.8, 'round' => 5, 'emergency' => '112', 'cities' => array( 'Berlin', 'Lyon', 'Amsterdam', 'Lisbon' ) ),
		'in' => array( 'label' => 'India', 'currency' => '₹', 'factor' => 12, 'round' => 50, 'emergency' => '112', 'cities' => array( 'Mumbai', 'Bengaluru', 'Pune', 'Delhi' ) ),
	);
}

function fdc_default_settings() {
	return array(
		'region'        => 'us',
		'currency'      => '$',
		'emergency'     => '911',
		'min_notice'    => 4,
		'horizon'       => 28,
		'reminders'     => array( 10080, 1440, 120 ),
		'retention'     => 180,
		'inbox'         => '',
		'auto_reviews'  => 0,
		'accept_guests' => 1,
	);
}

function fdc_setting( $key ) {
	$s = wp_parse_args( get_option( 'fdc_settings', array() ), fdc_default_settings() );
	return isset( $s[ $key ] ) ? $s[ $key ] : null;
}

function fdc_profile( $key = null ) {
	static $cache = null;
	if ( null === $cache || doing_action( 'update_option_fdc_profile' ) || isset( $GLOBALS['fdc_profile_reset'] ) ) {
		unset( $GLOBALS['fdc_profile_reset'] );
		$cache = apply_filters( 'fdc_profile', array_replace( fdc_default_profile(), (array) get_option( 'fdc_profile', array() ) ) );
	}
	return null === $key ? $cache : ( isset( $cache[ $key ] ) ? $cache[ $key ] : null );
}

/** Consents in display order, with any admin-edited wording applied. */
function fdc_consents() {
	$list  = array_merge( fdc_base_consents(), (array) fdc_profile( 'consents' ) );
	$edits = (array) get_option( 'fdc_consent_edits', array() );
	$out   = array();
	foreach ( $list as $c ) {
		if ( isset( $edits[ $c['id'] ] ) ) {
			$c['text']    = $edits[ $c['id'] ]['text'];
			$c['version'] = (int) $edits[ $c['id'] ]['version'];
		}
		$out[ $c['id'] ] = $c;
	}
	return $out;
}

function fdc_price( $amount ) {
	if ( '' === $amount || null === $amount ) {
		return '';
	}
	return 0.0 === (float) $amount ? __( 'Free', 'frontdesk-care' ) : fdc_setting( 'currency' ) . number_format_i18n( (float) $amount, fmod( (float) $amount, 1 ) ? 2 : 0 );
}

/** URL of one of the working pages created during set-up (book, manage, compare…). */
function fdc_page( $key, $args = array() ) {
	$pages = (array) get_option( 'fdc_pages', array() );
	$url   = ! empty( $pages[ $key ] ) && 'publish' === get_post_status( $pages[ $key ] ) ? get_permalink( $pages[ $key ] ) : home_url( '/' . $key . '/' );
	return $args ? add_query_arg( array_map( 'rawurlencode', $args ), $url ) : $url;
}

function fdc_statuses() {
	return array(
		'requested' => __( 'Waiting for reply', 'frontdesk-care' ),
		'confirmed' => __( 'Confirmed', 'frontdesk-care' ),
		'completed' => __( 'Completed', 'frontdesk-care' ),
		'declined'  => __( 'Declined', 'frontdesk-care' ),
		'cancelled' => __( 'Cancelled', 'frontdesk-care' ),
		'no_show'   => __( 'Missed', 'frontdesk-care' ),
	);
}
