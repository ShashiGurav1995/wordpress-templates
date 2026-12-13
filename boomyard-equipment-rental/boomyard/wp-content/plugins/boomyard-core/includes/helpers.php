<?php
/**
 * Shared helpers: settings, page links, money, condition grades, people, ratings and notices.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default marketplace settings.
 *
 * @return array
 */
function boomyard_default_settings() {
	return array(
		'currency'          => '$',
		'currency_code'     => 'USD',
		'fee_pct'           => 12,
		'fee_min'           => 5,
		'pro_fee_pct'       => 10,
		'protection_pct'    => 12,
		'return_hours'      => 24,
		'request_hours'     => 24,
		'max_days'          => 90,
		'moderate_listings' => 1,
		'moderate_reviews'  => 0,
		'max_photos'        => 10,
		'payment_note'      => __( 'Pay through the secure link Boomyard sends you. The rental and deposit are held until the machine is returned, and the deposit is released once the owner confirms it came back in the same condition.', 'boomyard-core' ),
		'support_email'     => get_option( 'admin_email' ),
	);
}

/**
 * Read one setting.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function boomyard_setting( $key ) {
	$settings = wp_parse_args( (array) get_option( 'boomyard_settings', array() ), boomyard_default_settings() );
	return apply_filters( 'boomyard_setting_' . $key, $settings[ $key ] ?? null );
}

/**
 * Pages the plugin creates and links to.
 *
 * @return array key => default title.
 */
function boomyard_page_keys() {
	return array(
		'account'   => __( 'Sign in or join', 'boomyard-core' ),
		'dashboard' => __( 'Your Boomyard', 'boomyard-core' ),
		'sell'      => __( 'List your equipment', 'boomyard-core' ),
		'how'       => __( 'How Boomyard works', 'boomyard-core' ),
		'pricing'   => __( 'Equipment rental rates and fees', 'boomyard-core' ),
		'compare'   => __( 'Compare construction equipment', 'boomyard-core' ),
		'reviews'   => __( 'Owner and operator reviews', 'boomyard-core' ),
		'booking'   => __( 'Book equipment for this week', 'boomyard-core' ),
		'safety'    => __( 'Damage protection and site safety', 'boomyard-core' ),
	);
}

/**
 * URL of a plugin page, with optional query args.
 *
 * @param string $key  Page key.
 * @param array  $args Query args.
 * @return string
 */
function boomyard_page_url( $key, $args = array() ) {
	$pages = (array) get_option( 'boomyard_pages', array() );
	$url   = ! empty( $pages[ $key ] ) ? get_permalink( $pages[ $key ] ) : '';
	if ( ! $url ) {
		$url = home_url( '/' );
	}
	return $args ? add_query_arg( $args, $url ) : $url;
}

/**
 * Dashboard URL for a tab.
 *
 * @param string $tab  Tab key.
 * @param array  $args Extra args.
 * @return string
 */
function boomyard_dashboard_url( $tab = '', $args = array() ) {
	if ( $tab ) {
		$args = array_merge( array( 'tab' => $tab ), $args );
	}
	return boomyard_page_url( 'dashboard', $args );
}

/**
 * Format money.
 *
 * @param float $amount Amount.
 * @param bool  $cents  Show cents.
 * @return string
 */
function boomyard_money( $amount, $cents = null ) {
	$amount = (float) $amount;
	if ( null === $cents ) {
		$cents = floor( $amount ) != $amount; // phpcs:ignore Universal.Operators.StrictComparisons
	}
	return boomyard_setting( 'currency' ) . number_format_i18n( $amount, $cents ? 2 : 0 );
}

/**
 * Boomyard commission on a booking amount (paid by the owner or pro).
 *
 * @param float  $amount Amount.
 * @param string $kind   Booking kind.
 * @return float
 */
function boomyard_fee_for( $amount, $kind = 'rental' ) {
	$pct = 'service' === $kind ? (float) boomyard_setting( 'pro_fee_pct' ) : (float) boomyard_setting( 'fee_pct' );
	$fee = round( $amount * $pct / 100, 2 );
	return (float) apply_filters( 'boomyard_fee', max( $fee, (float) boomyard_setting( 'fee_min' ) ), $amount, $kind );
}

/**
 * The inspection grade scale, best to worst. Owners grade each machine and list its service history.
 *
 * @return array
 */
function boomyard_conditions() {
	return apply_filters(
		'boomyard_conditions',
		array(
			'late-model' => array(
				'label' => __( 'Late model', 'boomyard-core' ),
				'grade' => 5,
				'desc'  => __( 'Under 3 years old or 1,500 hours. Dealer serviced on schedule.', 'boomyard-core' ),
			),
			'excellent'  => array(
				'label' => __( 'Excellent', 'boomyard-core' ),
				'grade' => 4,
				'desc'  => __( 'Light wear, no faults, recent service with records.', 'boomyard-core' ),
			),
			'good'       => array(
				'label' => __( 'Good', 'boomyard-core' ),
				'grade' => 3,
				'desc'  => __( 'Normal working wear. Everything works and the service is up to date.', 'boomyard-core' ),
			),
			'fair'       => array(
				'label' => __( 'Fair', 'boomyard-core' ),
				'grade' => 2,
				'desc'  => __( 'Heavy wear or cosmetic damage. Mechanically sound, quirks listed.', 'boomyard-core' ),
			),
			'workhorse'  => array(
				'label' => __( 'Workhorse', 'boomyard-core' ),
				'grade' => 1,
				'desc'  => __( 'Older, high-hour machine priced to match. Does the job; see known issues.', 'boomyard-core' ),
			),
		)
	);
}

/**
 * Number of steps on the grade scale.
 *
 * @return int
 */
function boomyard_grade_max() {
	$max = 0;
	foreach ( boomyard_conditions() as $c ) {
		$max = max( $max, (int) $c['grade'] );
	}
	return $max;
}

/**
 * Condition label.
 *
 * @param string $key Condition key.
 * @return string
 */
function boomyard_condition_label( $key ) {
	$c = boomyard_conditions();
	return $c[ $key ]['label'] ?? '';
}

/**
 * How the renter gets the machine.
 *
 * @return array
 */
function boomyard_fulfilment_options() {
	return array(
		'both'     => __( 'Delivery or yard pickup', 'boomyard-core' ),
		'delivery' => __( 'Delivered to site only', 'boomyard-core' ),
		'pickup'   => __( 'Yard pickup only', 'boomyard-core' ),
	);
}

/**
 * Yard inspection time slots.
 *
 * @return array
 */
function boomyard_slots() {
	return apply_filters(
		'boomyard_slots',
		array(
			'07:00' => __( '7:00 am', 'boomyard-core' ),
			'09:00' => __( '9:00 am', 'boomyard-core' ),
			'12:00' => __( '12:00 pm', 'boomyard-core' ),
			'15:00' => __( '3:00 pm', 'boomyard-core' ),
			'17:00' => __( '5:00 pm', 'boomyard-core' ),
		)
	);
}

/**
 * Listing meta with defaults. "price" is the day rate.
 *
 * @param int $post_id Listing ID.
 * @return array
 */
function boomyard_listing( $post_id ) {
	$keys = array(
		'price'        => 0,
		'week_rate'    => 0,
		'month_rate'   => 0,
		'condition'    => 'good',
		'year'         => '',
		'model'        => '',
		'hours'        => 0,
		'city'         => '',
		'region'       => '',
		'fulfil'       => 'both',
		'delivery_fee' => 0,
		'radius'       => 0,
		'quotes'       => 0,
		'viewing'      => 0,
		'instant'      => 0,
		'operator'     => 0,
		'operator_day' => 0,
		'deposit'      => 0,
		'min_days'     => 1,
		'specs'        => '',
		'flaws'        => '',
		'serviced'     => '',
		'gallery'      => '',
		'inspected'    => 0,
		'paused'       => 0,
		'views'        => 0,
		'reject'       => '',
	);
	$out  = array();
	foreach ( $keys as $k => $default ) {
		$v         = get_post_meta( $post_id, '_by_' . $k, true );
		$out[ $k ] = ( '' === $v || null === $v ) ? $default : $v;
	}
	foreach ( array( 'price', 'week_rate', 'month_rate', 'delivery_fee', 'operator_day', 'deposit' ) as $k ) {
		$out[ $k ] = (float) $out[ $k ];
	}
	foreach ( array( 'hours', 'radius', 'min_days' ) as $k ) {
		$out[ $k ] = (int) $out[ $k ];
	}
	$out['min_days'] = max( 1, $out['min_days'] );
	return $out;
}

/**
 * Effective weekly and monthly rates (owners may leave them empty).
 *
 * @param array $l Listing data.
 * @return array day, week, month.
 */
function boomyard_rates( $l ) {
	$day   = (float) $l['price'];
	$week  = $l['week_rate'] > 0 ? (float) $l['week_rate'] : $day * 5;
	$month = $l['month_rate'] > 0 ? (float) $l['month_rate'] : $week * 3.5;
	return array(
		'day'   => $day,
		'week'  => $week,
		'month' => $month,
	);
}

/**
 * Cheapest rate for a number of days, using day, week (7 days) and month (28 days) rates.
 * The same logic runs in core.js so the price on the page matches the booking.
 *
 * @param array $l    Listing data.
 * @param int   $days Days.
 * @return array amount, label.
 */
function boomyard_rate_for_days( $l, $days ) {
	$r      = boomyard_rates( $l );
	$days   = max( 1, (int) $days );
	$months = intdiv( $days, 28 );
	$rest   = $days - $months * 28;
	$weeks  = intdiv( $rest, 7 );
	$odd    = $rest - $weeks * 7;
	$tail   = min( $odd * $r['day'], $r['week'] );
	$mixed  = $months * $r['month'] + $weeks * $r['week'] + $tail;
	$best   = min( $mixed, $days * $r['day'], (int) ceil( $days / 7 ) * $r['week'], (int) ceil( $days / 28 ) * $r['month'] );
	$parts  = array();
	if ( $best === $days * $r['day'] ) {
		/* translators: 1: days, 2: day rate */
		$parts[] = sprintf( _n( '%1$d day at %2$s', '%1$d days at %2$s', $days, 'boomyard-core' ), $days, boomyard_money( $r['day'] ) );
	} elseif ( $best === (int) ceil( $days / 28 ) * $r['month'] && $best !== $mixed ) {
		/* translators: %d: months */
		$parts[] = sprintf( _n( '%d month rate', '%d month rates', (int) ceil( $days / 28 ), 'boomyard-core' ), (int) ceil( $days / 28 ) );
	} elseif ( $best === (int) ceil( $days / 7 ) * $r['week'] && $best !== $mixed ) {
		/* translators: %d: weeks */
		$parts[] = sprintf( _n( '%d week rate', '%d week rates', (int) ceil( $days / 7 ), 'boomyard-core' ), (int) ceil( $days / 7 ) );
	} else {
		if ( $months ) {
			/* translators: %d: months */
			$parts[] = sprintf( _n( '%d month', '%d months', $months, 'boomyard-core' ), $months );
		}
		if ( $weeks || ( $odd && $tail === $r['week'] ) ) {
			$w = $weeks + ( $odd && $tail === $r['week'] ? 1 : 0 );
			/* translators: %d: weeks */
			$parts[] = sprintf( _n( '%d week', '%d weeks', $w, 'boomyard-core' ), $w );
		}
		if ( $odd && $tail < $r['week'] ) {
			/* translators: %d: days */
			$parts[] = sprintf( _n( '%d day', '%d days', $odd, 'boomyard-core' ), $odd );
		}
	}
	return array(
		'amount' => round( $best, 2 ),
		'label'  => implode( ' + ', $parts ),
	);
}

/**
 * Full price of a rental: hire, delivery, operator, damage protection and deposit.
 *
 * @param array $l    Listing data.
 * @param int   $days Days.
 * @param array $opts delivery (bool), operator (bool), protection ('standard'|'own').
 * @return array
 */
function boomyard_rental_quote( $l, $days, $opts = array() ) {
	$opts       = wp_parse_args( $opts, array( 'delivery' => false, 'operator' => false, 'protection' => 'standard' ) );
	$rate       = boomyard_rate_for_days( $l, $days );
	$delivery   = ( $opts['delivery'] && 'pickup' !== $l['fulfil'] ) || 'delivery' === $l['fulfil'] ? (float) $l['delivery_fee'] : 0;
	$operator   = $opts['operator'] && $l['operator'] && $l['operator_day'] > 0 ? $days * (float) $l['operator_day'] : 0;
	$protection = 'own' === $opts['protection'] ? 0 : round( $rate['amount'] * (float) boomyard_setting( 'protection_pct' ) / 100, 2 );
	$hire       = $rate['amount'] + $operator;
	return array(
		'days'       => (int) $days,
		'rate'       => $rate['amount'],
		'rate_label' => $rate['label'],
		'delivery'   => $delivery,
		'operator'   => $operator,
		'protection' => $protection,
		'deposit'    => (float) $l['deposit'],
		'hire'       => $hire,
		'total'      => round( $hire + $delivery + $protection + (float) $l['deposit'], 2 ),
	);
}

/**
 * Parse "Key: value" spec lines.
 *
 * @param string $text Raw text.
 * @return array
 */
function boomyard_parse_specs( $text ) {
	$rows = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts  = array_map( 'trim', explode( ':', $line, 2 ) );
		$rows[] = array( $parts[0], $parts[1] ?? '' );
	}
	return $rows;
}

/**
 * Gallery attachment IDs for a listing, featured image first.
 *
 * @param int $post_id Listing ID.
 * @return int[]
 */
function boomyard_gallery_ids( $post_id ) {
	$ids   = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, '_by_gallery', true ) ) ) );
	$thumb = get_post_thumbnail_id( $post_id );
	if ( $thumb ) {
		array_unshift( $ids, $thumb );
	}
	return array_values( array_unique( $ids ) );
}

/* -------------------------------------------------------------------------
 * People
 * ---------------------------------------------------------------------- */

/**
 * Does the user have one of the marketplace roles (or is an admin)?
 *
 * @param string   $what    sell|provide|moderate.
 * @param int|null $user_id User ID.
 * @return bool
 */
function boomyard_user_can( $what, $user_id = null ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	if ( ! $user_id ) {
		return false;
	}
	$map = array(
		'sell'     => 'by_sell',
		'provide'  => 'by_provide',
		'moderate' => 'by_moderate',
	);
	return isset( $map[ $what ] ) && user_can( $user_id, $map[ $what ] );
}

/**
 * Public name: the shop name if set, otherwise the display name.
 *
 * @param int $user_id User ID.
 * @return string
 */
function boomyard_member_name( $user_id ) {
	$shop = get_user_meta( $user_id, '_by_shop', true );
	if ( $shop ) {
		return $shop;
	}
	$u = get_userdata( $user_id );
	return $u ? $u->display_name : __( 'Former member', 'boomyard-core' );
}

/**
 * Public profile URL.
 *
 * @param int $user_id User ID.
 * @return string
 */
function boomyard_member_url( $user_id ) {
	return get_author_posts_url( $user_id );
}

/**
 * What a member does, for labels.
 *
 * @param int $user_id User ID.
 * @return string
 */
function boomyard_member_kind( $user_id ) {
	if ( user_can( $user_id, 'by_provide' ) ) {
		return __( 'Operator', 'boomyard-core' );
	}
	if ( user_can( $user_id, 'by_sell' ) ) {
		return __( 'Owner', 'boomyard-core' );
	}
	return __( 'Renter', 'boomyard-core' );
}

/**
 * Rating summary.
 *
 * @param int $user_id User ID.
 * @return array avg, count.
 */
function boomyard_rating( $user_id ) {
	return array(
		'avg'   => round( (float) get_user_meta( $user_id, '_by_rating_avg', true ), 1 ),
		'count' => (int) get_user_meta( $user_id, '_by_rating_count', true ),
	);
}

/**
 * Trust badges a member has earned.
 *
 * @param int $user_id User ID.
 * @return array key => label.
 */
function boomyard_badges( $user_id ) {
	$b = array();
	if ( 'verified' === get_user_meta( $user_id, '_by_verified', true ) ) {
		$b['verified'] = __( 'ID verified', 'boomyard-core' );
	}
	$r = boomyard_rating( $user_id );
	if ( $r['count'] >= 3 && $r['avg'] >= 4.8 ) {
		$b['top'] = __( 'Top rated', 'boomyard-core' );
	}
	$hours = (float) get_user_meta( $user_id, '_by_reply_hours', true );
	if ( $hours > 0 && $hours <= 3 ) {
		$b['quick'] = __( 'Replies within hours', 'boomyard-core' );
	}
	return apply_filters( 'boomyard_badges', $b, $user_id );
}

/**
 * Typical reply time as text.
 *
 * @param int $user_id User ID.
 * @return string
 */
function boomyard_reply_time( $user_id ) {
	$hours = (float) get_user_meta( $user_id, '_by_reply_hours', true );
	if ( $hours <= 0 ) {
		return __( 'New to Boomyard', 'boomyard-core' );
	}
	if ( $hours < 1 ) {
		return __( 'Usually replies within an hour', 'boomyard-core' );
	}
	if ( $hours <= 24 ) {
		/* translators: %d: hours */
		return sprintf( _n( 'Usually replies within %d hour', 'Usually replies within %d hours', (int) ceil( $hours ), 'boomyard-core' ), (int) ceil( $hours ) );
	}
	return __( 'Usually replies within a few days', 'boomyard-core' );
}

/**
 * Initials avatar colours, chosen from the user ID so they stay stable.
 *
 * @param int $user_id User ID.
 * @return string SVG markup.
 */
function boomyard_initials_svg( $user_id, $size = 96 ) {
	$name     = boomyard_member_name( $user_id );
	$words    = preg_split( '/\s+/', trim( $name ) );
	$initials = strtoupper( mb_substr( $words[0] ?? '?', 0, 1 ) . ( isset( $words[1] ) ? mb_substr( $words[1], 0, 1 ) : '' ) );
	$pairs    = array( array( '#0e3a33', '#ffd23f' ), array( '#ecdfbf', '#0e3a33' ), array( '#16201d', '#ecdfbf' ), array( '#2f5d55', '#fafaf6' ), array( '#ffd23f', '#16201d' ) );
	$p        = $pairs[ $user_id % count( $pairs ) ];
	return sprintf(
		'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96" width="%1$d" height="%1$d"><rect width="96" height="96" fill="%2$s"/><text x="48" y="60" text-anchor="middle" font-family="Archivo, Arial, sans-serif" font-weight="800" font-size="38" fill="%3$s">%4$s</text></svg>',
		(int) $size,
		$p[0],
		$p[1],
		esc_html( $initials )
	);
}

/**
 * Use an uploaded profile photo or an initials avatar instead of Gravatar for members.
 */
add_filter(
	'pre_get_avatar_data',
	function ( $args, $id_or_email ) {
		$user_id = 0;
		if ( is_numeric( $id_or_email ) ) {
			$user_id = (int) $id_or_email;
		} elseif ( $id_or_email instanceof WP_User ) {
			$user_id = $id_or_email->ID;
		} elseif ( $id_or_email instanceof WP_Post ) {
			$user_id = (int) $id_or_email->post_author;
		} elseif ( $id_or_email instanceof WP_Comment ) {
			$user_id = (int) $id_or_email->user_id;
		}
		if ( ! $user_id ) {
			return $args;
		}
		$photo = (int) get_user_meta( $user_id, '_by_avatar', true );
		if ( $photo ) {
			$src = wp_get_attachment_image_url( $photo, 'thumbnail' );
			if ( $src ) {
				$args['url'] = $src;
				return $args;
			}
		}
		$args['url'] = 'data:image/svg+xml;base64,' . base64_encode( boomyard_initials_svg( $user_id ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
		return $args;
	},
	10,
	2
);

/**
 * esc_url() drops data: URLs, so put the initials avatar back into the final <img>.
 */
add_filter(
	'get_avatar',
	function ( $avatar, $id_or_email, $size ) {
		if ( false === strpos( $avatar, "src=''" ) && false === strpos( $avatar, 'src=""' ) ) {
			return $avatar;
		}
		$data = get_avatar_data( $id_or_email, array( 'size' => $size ) );
		if ( empty( $data['url'] ) || 0 !== strpos( $data['url'], 'data:image/svg+xml;base64,' ) ) {
			return $avatar;
		}
		$avatar = preg_replace( '/\ssrcset=([\'"])[^\'"]*\1/', '', $avatar );
		return preg_replace( '/src=([\'"])\1/', "src='" . $data['url'] . "'", $avatar, 1 );
	},
	10,
	3
);

/* -------------------------------------------------------------------------
 * Notices and redirects
 * ---------------------------------------------------------------------- */

/**
 * Queue a notice for the current visitor (shown once on the next page).
 *
 * @param string $message Text.
 * @param string $type    success|error|info.
 */
function boomyard_notice( $message, $type = 'success' ) {
	$key = boomyard_notice_key();
	if ( ! $key ) {
		return;
	}
	$list   = (array) get_transient( $key );
	$list[] = array(
		'm' => $message,
		't' => $type,
	);
	set_transient( $key, array_filter( $list ), 300 );
}

/**
 * Notice storage key, per user or per guest cookie.
 *
 * @return string
 */
function boomyard_notice_key() {
	if ( is_user_logged_in() ) {
		return 'by_notice_u' . get_current_user_id();
	}
	if ( ! empty( $_COOKIE['by_guest'] ) ) {
		return 'by_notice_g' . substr( preg_replace( '/[^a-z0-9]/', '', sanitize_text_field( wp_unslash( $_COOKIE['by_guest'] ) ) ), 0, 20 );
	}
	return '';
}

/**
 * Print and clear queued notices.
 */
function boomyard_print_notices() {
	$key = boomyard_notice_key();
	if ( ! $key ) {
		return;
	}
	$list = (array) get_transient( $key );
	delete_transient( $key );
	foreach ( array_filter( $list ) as $n ) {
		printf(
			'<div class="by-notice by-notice--%1$s" role="%2$s">%3$s</div>',
			esc_attr( $n['t'] ),
			'error' === $n['t'] ? 'alert' : 'status',
			wp_kses_post( $n['m'] )
		);
	}
}

/**
 * Give guests a random cookie so notices and form errors reach them.
 */
add_action(
	'init',
	function () {
		if ( ! is_user_logged_in() && empty( $_COOKIE['by_guest'] ) && ! headers_sent() && ! wp_doing_cron() && 'cli' !== PHP_SAPI ) {
			setcookie( 'by_guest', wp_generate_password( 20, false ), time() + DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		}
	}
);

/**
 * Safe redirect back to the referring page (or a fallback) and stop.
 *
 * @param string $fallback URL.
 */
function boomyard_back( $fallback = '' ) {
	$to = wp_get_referer();
	if ( ! $to ) {
		$to = $fallback ? $fallback : home_url( '/' );
	}
	wp_safe_redirect( $to );
	exit;
}

/**
 * Human time difference ("3 hours ago").
 *
 * @param string $mysql_gmt Date in GMT.
 * @return string
 */
function boomyard_ago( $mysql_gmt ) {
	$t = strtotime( $mysql_gmt . ' UTC' );
	/* translators: %s: time span */
	return sprintf( __( '%s ago', 'boomyard-core' ), human_time_diff( $t, time() ) );
}

/**
 * Simple per-user rate limit.
 *
 * @param string $action Action key.
 * @param int    $max    Max attempts.
 * @param int    $window Seconds.
 * @return bool True when allowed.
 */
function boomyard_rate_ok( $action, $max, $window ) {
	$who = is_user_logged_in() ? 'u' . get_current_user_id() : 'ip' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$key = 'by_rl_' . md5( $action . $who );
	$n   = (int) get_transient( $key );
	if ( $n >= $max ) {
		return false;
	}
	set_transient( $key, $n + 1, $window );
	return true;
}

/**
 * Star markup (text-based so it reads well to screen readers).
 *
 * @param float $avg   Average.
 * @param int   $count Count.
 * @return string
 */
function boomyard_stars( $avg, $count = null ) {
	$avg  = max( 0, min( 5, (float) $avg ) );
	$pct  = $avg / 5 * 100;
	$html = sprintf(
		'<span class="by-stars" role="img" aria-label="%1$s"><span class="by-stars__fill" style="width:%2$s%%"></span></span>',
		/* translators: %s: rating */
		esc_attr( sprintf( __( 'Rated %s out of 5', 'boomyard-core' ), number_format_i18n( $avg, 1 ) ) ),
		esc_attr( round( $pct, 1 ) )
	);
	if ( null !== $count ) {
		$html .= sprintf( ' <span class="by-stars__count">%1$s <span class="by-muted">(%2$s)</span></span>', esc_html( number_format_i18n( $avg, 1 ) ), esc_html( number_format_i18n( $count ) ) );
	}
	return $html;
}
