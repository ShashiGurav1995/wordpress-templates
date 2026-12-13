<?php
/**
 * Shared helpers: settings, reference data, money and quotes.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Marketplace settings with defaults.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function spw_setting( $key ) {
	$defaults = array(
		'currency'       => '$',
		'currency_code'  => 'USD',
		'city'           => 'Chicago',
		'driver_fee_pct' => 10,
		'driver_fee_min' => 1.5,
		'host_fee_pct'   => 15,
		'max_hours'      => 12,
		'max_days'       => 14,
		'max_months'     => 6,
		'book_ahead'     => 60,
	);
	$saved    = (array) get_option( 'spw_settings', array() );
	$all      = array_merge( $defaults, $saved );
	return $all[ $key ] ?? null;
}

/**
 * Pages the plugin owns, keyed by role.
 *
 * @return array<string,array{title:string,slug:string,template?:string,content?:string}>
 */
function spw_pages() {
	return array(
		'home'    => array( 'title' => __( 'Home', 'spotwren' ), 'slug' => 'home' ),
		'journal' => array( 'title' => __( 'Journal', 'spotwren' ), 'slug' => 'journal' ),
		'join'    => array( 'title' => __( 'Join Parkluma', 'spotwren' ), 'slug' => 'join', 'template' => 'page-templates/template-app.php', 'content' => '[spotwren_join]' ),
		'account' => array( 'title' => __( 'My account', 'spotwren' ), 'slug' => 'account', 'template' => 'page-templates/template-app.php', 'content' => '[spotwren_account]' ),
		'host'    => array( 'title' => __( 'Rent out your parking space', 'spotwren' ), 'slug' => 'list-your-space', 'template' => 'page-templates/template-host.php' ),
		'how'     => array( 'title' => __( 'How parking space booking works', 'spotwren' ), 'slug' => 'how-it-works', 'template' => 'page-templates/template-how.php' ),
		'pricing' => array( 'title' => __( 'Chicago parking prices', 'spotwren' ), 'slug' => 'parking-prices', 'template' => 'page-templates/template-pricing.php' ),
		'reviews' => array( 'title' => __( 'Parking space reviews', 'spotwren' ), 'slug' => 'parking-reviews', 'template' => 'page-templates/template-reviews.php' ),
		'compare' => array( 'title' => __( 'Compare parking spaces', 'spotwren' ), 'slug' => 'compare', 'template' => 'page-templates/template-compare.php' ),
		'saved'   => array( 'title' => __( 'Saved spaces', 'spotwren' ), 'slug' => 'saved', 'template' => 'page-templates/template-compare.php' ),
		'terms'   => array( 'title' => __( 'Marketplace rules', 'spotwren' ), 'slug' => 'marketplace-rules' ),
	);
}

/**
 * URL of a plugin page.
 *
 * @param string $key  Page key.
 * @param array  $args Query args.
 * @return string
 */
function spw_page_url( $key, $args = array() ) {
	$id  = (int) get_option( 'spw_page_' . $key );
	$url = $id ? get_permalink( $id ) : home_url( '/' . ( spw_pages()[ $key ]['slug'] ?? '' ) . '/' );
	return $args ? add_query_arg( $args, $url ) : $url;
}

/**
 * Whether the current request is a given plugin page.
 *
 * @param string $key Page key.
 * @return bool
 */
function spw_is_page( $key ) {
	$id = (int) get_option( 'spw_page_' . $key );
	return $id && is_page( $id );
}

/**
 * Chicago neighborhoods served by the MVP.
 *
 * @return array<string,array{name:string,lat:float,lng:float,landmark:string,blurb:string}>
 */
function spw_areas() {
	return array(
		'the-loop'     => array( 'name' => 'The Loop', 'lat' => 41.8837, 'lng' => -87.6290, 'landmark' => 'Millennium Park', 'blurb' => 'Office-hours garages and early-bird bays a short walk from Millennium Park, the Theatre District and Union Station.' ),
		'river-north'  => array( 'name' => 'River North', 'lat' => 41.8924, 'lng' => -87.6341, 'landmark' => 'the Riverwalk', 'blurb' => 'Condo garage stalls and valet-free spots near galleries, the Riverwalk and Magnificent Mile dinners.' ),
		'west-loop'    => array( 'name' => 'West Loop', 'lat' => 41.8820, 'lng' => -87.6476, 'landmark' => 'Fulton Market', 'blurb' => 'Alley pads and loft garages for Fulton Market reservations, United Center nights and daily commuters.' ),
		'south-loop'   => array( 'name' => 'South Loop', 'lat' => 41.8580, 'lng' => -87.6260, 'landmark' => 'Soldier Field', 'blurb' => 'Event-day parking for Soldier Field and the Museum Campus, plus monthly bays for residents without a garage.' ),
		'lincoln-park' => array( 'name' => 'Lincoln Park', 'lat' => 41.9214, 'lng' => -87.6513, 'landmark' => 'Lincoln Park Zoo', 'blurb' => 'Coach-house garages and permit-zone relief near the zoo, DePaul and Armitage boutiques.' ),
		'wrigleyville' => array( 'name' => 'Wrigleyville', 'lat' => 41.9484, 'lng' => -87.6553, 'landmark' => 'Wrigley Field', 'blurb' => 'Driveways and two-flat garages within a few blocks of Wrigley Field for game days, concerts and Clark Street nights.' ),
		'wicker-park'  => array( 'name' => 'Wicker Park', 'lat' => 41.9088, 'lng' => -87.6796, 'landmark' => 'the 606 trail', 'blurb' => 'Alley parking pads and garages near the Blue Line, the 606 trail and the six-corner bars.' ),
		'logan-square' => array( 'name' => 'Logan Square', 'lat' => 41.9234, 'lng' => -87.7083, 'landmark' => 'the Logan Square farmers market', 'blurb' => 'Long-term garage spots and EV-ready driveways along the boulevards and Blue Line stops.' ),
		'bridgeport'   => array( 'name' => 'Bridgeport', 'lat' => 41.8381, 'lng' => -87.6513, 'landmark' => 'Rate Field', 'blurb' => 'Garage blocks and alley spots for White Sox games, with easy Dan Ryan access.' ),
		'hyde-park'    => array( 'name' => 'Hyde Park', 'lat' => 41.7943, 'lng' => -87.5907, 'landmark' => 'the Museum of Science and Industry', 'blurb' => 'Quiet garages near the University of Chicago, the Obama Presidential Center and the lakefront museums.' ),
	);
}

/**
 * Space types.
 *
 * @return array<string,string>
 */
function spw_types() {
	return array(
		'driveway'       => __( 'Driveway', 'spotwren' ),
		'private-garage' => __( 'Private garage', 'spotwren' ),
		'alley-pad'      => __( 'Alley parking pad', 'spotwren' ),
		'carport'        => __( 'Carport', 'spotwren' ),
		'garage-deck'    => __( 'Garage deck', 'spotwren' ),
		'surface-lot'    => __( 'Surface lot', 'spotwren' ),
		'motorcycle-bay' => __( 'Motorcycle bay', 'spotwren' ),
	);
}

/**
 * Amenity features.
 *
 * @return array<string,string>
 */
function spw_features() {
	return array(
		'covered'    => __( 'Covered', 'spotwren' ),
		'ev-charger' => __( 'EV charger', 'spotwren' ),
		'gated'      => __( 'Gated', 'spotwren' ),
		'24-7'       => __( '24/7 access', 'spotwren' ),
		'cctv'       => __( 'CCTV', 'spotwren' ),
		'well-lit'   => __( 'Well lit', 'spotwren' ),
		'keyless'    => __( 'Keyless entry', 'spotwren' ),
		'in-out'     => __( 'In-and-out', 'spotwren' ),
		'tall-ok'    => __( 'Tall vehicles OK', 'spotwren' ),
	);
}

/**
 * Largest vehicle a space fits.
 *
 * @return array<string,string>
 */
function spw_vehicle_sizes() {
	return array(
		'moto'     => __( 'Motorcycle', 'spotwren' ),
		'compact'  => __( 'Compact car', 'spotwren' ),
		'standard' => __( 'Sedan or small SUV', 'spotwren' ),
		'large'    => __( 'Full-size SUV or pickup', 'spotwren' ),
		'van'      => __( 'Van or tall vehicle', 'spotwren' ),
	);
}

/**
 * Cancellation policies.
 *
 * @return array<string,array{label:string,hours:int,text:string}>
 */
function spw_policies() {
	return array(
		'flexible' => array( 'label' => __( 'Flexible', 'spotwren' ), 'hours' => 1, 'text' => __( 'Free cancellation up to 1 hour before the start.', 'spotwren' ) ),
		'moderate' => array( 'label' => __( 'Moderate', 'spotwren' ), 'hours' => 24, 'text' => __( 'Free cancellation up to 24 hours before the start.', 'spotwren' ) ),
		'strict'   => array( 'label' => __( 'Strict', 'spotwren' ), 'hours' => 72, 'text' => __( 'Free cancellation up to 3 days before the start. Monthly bookings need 7 days.', 'spotwren' ) ),
	);
}

/**
 * Booking modes and their rate meta keys.
 *
 * @return array<string,array{label:string,meta:string,unit:string,units:string}>
 */
function spw_modes() {
	return array(
		'hourly'  => array( 'label' => __( 'Hourly', 'spotwren' ), 'meta' => '_spw_hourly', 'unit' => __( 'hour', 'spotwren' ), 'units' => __( 'hours', 'spotwren' ) ),
		'daily'   => array( 'label' => __( 'Daily', 'spotwren' ), 'meta' => '_spw_daily', 'unit' => __( 'day', 'spotwren' ), 'units' => __( 'days', 'spotwren' ) ),
		'monthly' => array( 'label' => __( 'Monthly', 'spotwren' ), 'meta' => '_spw_monthly', 'unit' => __( 'month', 'spotwren' ), 'units' => __( 'months', 'spotwren' ) ),
	);
}

/**
 * Format money.
 *
 * @param float $amount Amount.
 * @return string
 */
function spw_money( $amount ) {
	$amount = (float) $amount;
	$dec    = ( floor( $amount ) == $amount ) ? 0 : 2; // phpcs:ignore Universal.Operators.StrictComparisons.LooseEqual
	return spw_setting( 'currency' ) . number_format_i18n( $amount, $dec );
}

/**
 * Rates of a space.
 *
 * @param int $id Space ID.
 * @return array<string,float>
 */
function spw_rates( $id ) {
	$out = array();
	foreach ( spw_modes() as $mode => $m ) {
		$v = (float) get_post_meta( $id, $m['meta'], true );
		if ( $v > 0 ) {
			$out[ $mode ] = $v;
		}
	}
	return $out;
}

/**
 * Headline price for cards: the first available of hourly, daily, monthly.
 *
 * @param int    $id   Space ID.
 * @param string $mode Preferred mode.
 * @return array{amount:float,unit:string,mode:string}|null
 */
function spw_headline_price( $id, $mode = '' ) {
	$rates = spw_rates( $id );
	if ( $mode && isset( $rates[ $mode ] ) ) {
		return array( 'amount' => $rates[ $mode ], 'unit' => spw_modes()[ $mode ]['unit'], 'mode' => $mode );
	}
	foreach ( $rates as $m => $amount ) {
		return array( 'amount' => $amount, 'unit' => spw_modes()[ $m ]['unit'], 'mode' => $m );
	}
	return null;
}

/**
 * Driver service fee for a subtotal.
 *
 * @param float $subtotal Subtotal.
 * @return float
 */
function spw_driver_fee( $subtotal ) {
	if ( $subtotal <= 0 ) {
		return 0.0;
	}
	return round( max( (float) spw_setting( 'driver_fee_min' ), $subtotal * (float) spw_setting( 'driver_fee_pct' ) / 100 ), 2 );
}

/**
 * Host commission for a subtotal.
 *
 * @param float $subtotal Subtotal.
 * @return float
 */
function spw_host_fee( $subtotal ) {
	return round( $subtotal * (float) spw_setting( 'host_fee_pct' ) / 100, 2 );
}

/**
 * Build a quote and the booked interval for a request.
 *
 * @param int    $space_id Space ID.
 * @param string $mode     hourly|daily|monthly.
 * @param string $date     Y-m-d start date.
 * @param string $time     H:i start time (hourly only).
 * @param int    $units    Hours, days or months.
 * @return array|WP_Error
 */
function spw_quote( $space_id, $mode, $date, $time, $units ) {
	$rates = spw_rates( $space_id );
	if ( ! isset( $rates[ $mode ] ) ) {
		return new WP_Error( 'mode', __( 'This space does not offer that booking type.', 'spotwren' ) );
	}
	$limits = array( 'hourly' => (int) spw_setting( 'max_hours' ), 'daily' => (int) spw_setting( 'max_days' ), 'monthly' => (int) spw_setting( 'max_months' ) );
	$units  = (int) $units;
	if ( $units < 1 || $units > $limits[ $mode ] ) {
		/* translators: %d: maximum units */
		return new WP_Error( 'units', sprintf( __( 'Choose between 1 and %d.', 'spotwren' ), $limits[ $mode ] ) );
	}
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $date ) ) {
		return new WP_Error( 'date', __( 'Choose a start date.', 'spotwren' ) );
	}
	$tz = wp_timezone();
	if ( 'hourly' === $mode ) {
		if ( ! preg_match( '/^([01]\d|2[0-3]):(00|30)$/', (string) $time ) ) {
			return new WP_Error( 'time', __( 'Choose a start time.', 'spotwren' ) );
		}
		$start = date_create_immutable( $date . ' ' . $time, $tz );
	} else {
		$start = date_create_immutable( $date . ' 00:00', $tz );
	}
	if ( ! $start || $date !== $start->format( 'Y-m-d' ) || ( 'hourly' === $mode && $time !== $start->format( 'H:i' ) ) ) {
		return new WP_Error( 'date', __( 'Choose a valid date.', 'spotwren' ) );
	}
	$now = new DateTimeImmutable( 'now', $tz );
	if ( ( 'hourly' === $mode && $start < $now ) || ( 'hourly' !== $mode && $start->format( 'Y-m-d' ) < $now->format( 'Y-m-d' ) ) ) {
		return new WP_Error( 'past', __( 'That start time has already passed.', 'spotwren' ) );
	}
	if ( $date > $now->modify( '+' . (int) spw_setting( 'book_ahead' ) . ' days' )->format( 'Y-m-d' ) ) {
		/* translators: %d: days */
		return new WP_Error( 'ahead', sprintf( __( 'Bookings open %d days ahead.', 'spotwren' ), (int) spw_setting( 'book_ahead' ) ) );
	}
	$step = array( 'hourly' => 'hours', 'daily' => 'days', 'monthly' => 'months' );
	$end  = $start->modify( '+' . $units . ' ' . $step[ $mode ] );

	$subtotal = round( $rates[ $mode ] * $units, 2 );
	$fee      = spw_driver_fee( $subtotal );
	return array(
		'mode'       => $mode,
		'units'      => $units,
		'rate'       => $rates[ $mode ],
		'start'      => $start,
		'end'        => $end,
		'subtotal'   => $subtotal,
		'driver_fee' => $fee,
		'host_fee'   => spw_host_fee( $subtotal ),
		'total'      => round( $subtotal + $fee, 2 ),
	);
}

/**
 * Human label for an interval.
 *
 * @param string $start MySQL datetime (site time).
 * @param string $end   MySQL datetime (site time).
 * @param string $mode  Mode.
 * @return string
 */
function spw_interval_label( $start, $end, $mode ) {
	$s = strtotime( $start );
	$e = strtotime( $end );
	if ( 'hourly' === $mode ) {
		return wp_date( 'D j M, g:i a', $s, new DateTimeZone( 'UTC' ) ) . ' – ' . wp_date( 'g:i a', $e, new DateTimeZone( 'UTC' ) );
	}
	return wp_date( 'D j M Y', $s, new DateTimeZone( 'UTC' ) ) . ' → ' . wp_date( 'D j M Y', $e - 1, new DateTimeZone( 'UTC' ) );
}

/**
 * Current site-local time as MySQL datetime.
 *
 * @return string
 */
function spw_now() {
	return current_time( 'mysql' );
}

/**
 * Whether a user can act as host.
 *
 * @param int $user_id User ID (0 = current).
 * @return bool
 */
function spw_is_host( $user_id = 0 ) {
	$user = $user_id ? get_userdata( $user_id ) : wp_get_current_user();
	return $user && $user->exists() && ( in_array( 'spw_host', (array) $user->roles, true ) || user_can( $user, 'manage_options' ) );
}

/**
 * Host verification state.
 *
 * @param int $user_id User ID.
 * @return bool
 */
function spw_is_verified( $user_id ) {
	return (bool) get_user_meta( $user_id, 'spw_verified', true );
}

/**
 * Host rating aggregate across all spaces.
 *
 * @param int $user_id Host ID.
 * @return array{avg:float,count:int}
 */
function spw_host_rating( $user_id ) {
	return array(
		'avg'   => (float) get_user_meta( $user_id, 'spw_rating', true ),
		'count' => (int) get_user_meta( $user_id, 'spw_review_count', true ),
	);
}

/**
 * "Top host" badge: verified, rating 4.8+ from 3+ reviews.
 *
 * @param int $user_id Host ID.
 * @return bool
 */
function spw_is_top_host( $user_id ) {
	$r = spw_host_rating( $user_id );
	return spw_is_verified( $user_id ) && $r['count'] >= 3 && $r['avg'] >= 4.8;
}

/**
 * Space gallery attachment IDs (featured image first).
 *
 * @param int $id Space ID.
 * @return int[]
 */
function spw_gallery( $id ) {
	$ids   = array_filter( array_map( 'absint', (array) get_post_meta( $id, '_spw_gallery', true ) ) );
	$thumb = (int) get_post_thumbnail_id( $id );
	if ( $thumb ) {
		$ids = array_values( array_unique( array_merge( array( $thumb ), $ids ) ) );
	}
	return $ids;
}

/**
 * Space area term.
 *
 * @param int $id Space ID.
 * @return WP_Term|null
 */
function spw_space_area( $id ) {
	$t = get_the_terms( $id, 'spw_area' );
	return ( $t && ! is_wp_error( $t ) ) ? $t[0] : null;
}

/**
 * Space type term.
 *
 * @param int $id Space ID.
 * @return WP_Term|null
 */
function spw_space_type( $id ) {
	$t = get_the_terms( $id, 'spw_type' );
	return ( $t && ! is_wp_error( $t ) ) ? $t[0] : null;
}

/**
 * Flash notice via query arg, rendered by spw_notice().
 *
 * @param string $url  Redirect URL.
 * @param string $code Notice code.
 * @param string $type ok|error.
 */
function spw_redirect( $url, $code, $type = 'ok' ) {
	wp_safe_redirect( add_query_arg( array( 'spw_msg' => $code, 'spw_t' => $type ), $url ) );
	exit;
}

/**
 * Notice messages.
 *
 * @return array<string,string>
 */
function spw_notice_texts() {
	return array(
		'busy'        => __( 'Could not reserve that space. Please try again.', 'spotwren' ),
		'welcome'     => __( 'Welcome to Parkluma. Your account is ready.', 'spotwren' ),
		'space_saved' => __( 'Thanks. Your space is in review and goes live once a moderator approves it.', 'spotwren' ),
		'space_pause' => __( 'Your space is paused and hidden from search.', 'spotwren' ),
		'space_live'  => __( 'Your space was sent back to review to go live again.', 'spotwren' ),
		'booked'      => __( 'Booking confirmed. Access details are in your trips.', 'spotwren' ),
		'requested'   => __( 'Request sent. The host has until the start time to accept.', 'spotwren' ),
		'accepted'    => __( 'Booking accepted. The driver can see the access instructions now.', 'spotwren' ),
		'declined'    => __( 'Request declined.', 'spotwren' ),
		'cancelled'   => __( 'Booking cancelled.', 'spotwren' ),
		'full'        => __( 'Those times are no longer free at this space.', 'spotwren' ),
		'reviewed'    => __( 'Thanks for your review. It appears after moderation.', 'spotwren' ),
		'replied'     => __( 'Reply published.', 'spotwren' ),
		'profile'     => __( 'Profile updated.', 'spotwren' ),
		'host_on'     => __( 'Hosting is switched on. Add your first space below.', 'spotwren' ),
		'verify_sent' => __( 'Verification requested. A moderator will contact you by email.', 'spotwren' ),
		'reported'    => __( 'Thanks. A moderator will review your report.', 'spotwren' ),
		'denied'      => __( 'You cannot do that.', 'spotwren' ),
		'invalid'     => __( 'Please check the form and try again.', 'spotwren' ),
	);
}

/**
 * Render the flash notice, if any.
 *
 * @return string
 */
function spw_notice() {
	$code = isset( $_GET['spw_msg'] ) ? sanitize_key( wp_unslash( $_GET['spw_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$type = isset( $_GET['spw_t'] ) && 'error' === $_GET['spw_t'] ? 'error' : 'ok'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$text = spw_notice_texts()[ $code ] ?? '';
	if ( ! $text ) {
		return '';
	}
	return '<div class="spw-notice spw-notice--' . esc_attr( $type ) . '" role="status">' . esc_html( $text ) . '</div>';
}

/**
 * Stars markup.
 *
 * @param float $rating Rating 0-5.
 * @return string
 */
function spw_stars( $rating ) {
	$pct = max( 0, min( 100, $rating / 5 * 100 ) );
	/* translators: %s: rating */
	$label = sprintf( __( 'Rated %s out of 5', 'spotwren' ), number_format_i18n( $rating, 1 ) );
	return '<span class="spw-stars" role="img" aria-label="' . esc_attr( $label ) . '"><span class="spw-stars__fill" style="width:' . esc_attr( $pct ) . '%"></span></span>';
}

/**
 * Whether a space belongs to the demo catalog.
 *
 * @param int $id Space ID.
 * @return bool
 */
function spw_is_demo( $id ) {
	return (bool) get_post_meta( $id, '_spw_demo', true );
}
