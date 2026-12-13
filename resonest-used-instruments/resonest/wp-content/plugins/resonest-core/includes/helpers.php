<?php
/**
 * Shared helpers: settings, page links, money, condition grades, people, ratings and notices.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default marketplace settings.
 *
 * @return array
 */
function resonest_default_settings() {
	return array(
		'currency'          => '$',
		'currency_code'     => 'USD',
		'fee_pct'           => 6,
		'fee_min'           => 1,
		'pro_fee_pct'       => 10,
		'inspection_hours'  => 48,
		'request_hours'     => 72,
		'moderate_listings' => 1,
		'moderate_reviews'  => 0,
		'max_photos'        => 8,
		'payment_note'      => __( 'Pay through the payment link Resonest sends you. Your money is held until you confirm the instrument arrived as described, or until the inspection window ends.', 'resonest-core' ),
		'support_email'     => get_option( 'admin_email' ),
	);
}

/**
 * Read one setting.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function resonest_setting( $key ) {
	$settings = wp_parse_args( (array) get_option( 'resonest_settings', array() ), resonest_default_settings() );
	return apply_filters( 'resonest_setting_' . $key, $settings[ $key ] ?? null );
}

/**
 * Pages the plugin creates and links to.
 *
 * @return array key => default title.
 */
function resonest_page_keys() {
	return array(
		'account'   => __( 'Sign in or join', 'resonest-core' ),
		'dashboard' => __( 'Your Resonest', 'resonest-core' ),
		'sell'      => __( 'Sell an instrument', 'resonest-core' ),
		'how'       => __( 'How Resonest works', 'resonest-core' ),
		'pricing'   => __( 'Fees and used instrument price guide', 'resonest-core' ),
		'compare'   => __( 'Compare used instruments', 'resonest-core' ),
		'reviews'   => __( 'Seller and pro reviews', 'resonest-core' ),
		'booking'   => __( 'Book a play-test, rental or pro', 'resonest-core' ),
		'safety'    => __( 'Trust and safety', 'resonest-core' ),
	);
}

/**
 * URL of a plugin page, with optional query args.
 *
 * @param string $key  Page key.
 * @param array  $args Query args.
 * @return string
 */
function resonest_page_url( $key, $args = array() ) {
	$pages = (array) get_option( 'resonest_pages', array() );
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
function resonest_dashboard_url( $tab = '', $args = array() ) {
	if ( $tab ) {
		$args = array_merge( array( 'tab' => $tab ), $args );
	}
	return resonest_page_url( 'dashboard', $args );
}

/**
 * Format money.
 *
 * @param float $amount Amount.
 * @param bool  $cents  Show cents.
 * @return string
 */
function resonest_money( $amount, $cents = null ) {
	$amount = (float) $amount;
	if ( null === $cents ) {
		$cents = floor( $amount ) != $amount; // phpcs:ignore Universal.Operators.StrictComparisons
	}
	return resonest_setting( 'currency' ) . number_format_i18n( $amount, $cents ? 2 : 0 );
}

/**
 * Seller fee for a sale amount.
 *
 * @param float  $amount Amount.
 * @param string $kind   Deal kind.
 * @return float
 */
function resonest_fee_for( $amount, $kind = 'buy' ) {
	$pct = 'service' === $kind ? (float) resonest_setting( 'pro_fee_pct' ) : (float) resonest_setting( 'fee_pct' );
	$fee = round( $amount * $pct / 100, 2 );
	return (float) apply_filters( 'resonest_fee', max( $fee, (float) resonest_setting( 'fee_min' ) ), $amount, $kind );
}

/**
 * The condition scale, best to worst. Each grade has a short label and what it means.
 *
 * @return array
 */
function resonest_conditions() {
	return apply_filters(
		'resonest_conditions',
		array(
			'mint'      => array(
				'label' => __( 'Mint', 'resonest-core' ),
				'grade' => 6,
				'desc'  => __( 'Looks and plays as new. No marks, no repairs.', 'resonest-core' ),
			),
			'excellent' => array(
				'label' => __( 'Excellent', 'resonest-core' ),
				'grade' => 5,
				'desc'  => __( 'Light play wear you have to look for. Plays perfectly.', 'resonest-core' ),
			),
			'very-good' => array(
				'label' => __( 'Very good', 'resonest-core' ),
				'grade' => 4,
				'desc'  => __( 'Visible wear such as small dings or buckle rash. Fully working.', 'resonest-core' ),
			),
			'good'      => array(
				'label' => __( 'Good', 'resonest-core' ),
				'grade' => 3,
				'desc'  => __( 'Clearly used, with wear or old repairs. Fully working.', 'resonest-core' ),
			),
			'fair'      => array(
				'label' => __( 'Fair', 'resonest-core' ),
				'grade' => 2,
				'desc'  => __( 'Heavy wear or a known issue the seller describes. Playable.', 'resonest-core' ),
			),
			'project'   => array(
				'label' => __( 'Project', 'resonest-core' ),
				'grade' => 1,
				'desc'  => __( 'Needs repair before it can be played. Sold as described.', 'resonest-core' ),
			),
		)
	);
}

/**
 * Condition label.
 *
 * @param string $key Condition key.
 * @return string
 */
function resonest_condition_label( $key ) {
	$c = resonest_conditions();
	return $c[ $key ]['label'] ?? '';
}

/**
 * How the buyer can receive an item.
 *
 * @return array
 */
function resonest_fulfilment_options() {
	return array(
		'both'   => __( 'Shipping or local pickup', 'resonest-core' ),
		'ship'   => __( 'Shipping only', 'resonest-core' ),
		'pickup' => __( 'Local pickup only', 'resonest-core' ),
	);
}

/**
 * Play-test time slots.
 *
 * @return array
 */
function resonest_slots() {
	return apply_filters(
		'resonest_slots',
		array(
			'10:00' => __( '10:00 am', 'resonest-core' ),
			'12:00' => __( '12:00 pm', 'resonest-core' ),
			'14:00' => __( '2:00 pm', 'resonest-core' ),
			'16:00' => __( '4:00 pm', 'resonest-core' ),
			'18:00' => __( '6:00 pm', 'resonest-core' ),
		)
	);
}

/**
 * Listing meta with defaults.
 *
 * @param int $post_id Listing ID.
 * @return array
 */
function resonest_listing( $post_id ) {
	$keys = array(
		'price'      => 0,
		'orig_price' => 0,
		'condition'  => 'very-good',
		'year'       => '',
		'maker'      => '',
		'model'      => '',
		'city'       => '',
		'region'     => '',
		'fulfil'     => 'both',
		'ship_cost'  => 0,
		'offers'     => 0,
		'min_offer'  => 0,
		'playtest'   => 0,
		'rental'     => 0,
		'rent_day'   => 0,
		'deposit'    => 0,
		'specs'      => '',
		'flaws'      => '',
		'gallery'    => '',
		'sold'       => 0,
		'inspected'  => 0,
		'views'      => 0,
		'reject'     => '',
	);
	$out  = array();
	foreach ( $keys as $k => $default ) {
		$v         = get_post_meta( $post_id, '_rn_' . $k, true );
		$out[ $k ] = ( '' === $v || null === $v ) ? $default : $v;
	}
	$out['price']      = (float) $out['price'];
	$out['orig_price'] = (float) $out['orig_price'];
	$out['ship_cost']  = (float) $out['ship_cost'];
	$out['rent_day']   = (float) $out['rent_day'];
	$out['deposit']    = (float) $out['deposit'];
	$out['min_offer']  = (float) $out['min_offer'];
	return $out;
}

/**
 * Parse "Key: value" spec lines.
 *
 * @param string $text Raw text.
 * @return array
 */
function resonest_parse_specs( $text ) {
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
function resonest_gallery_ids( $post_id ) {
	$ids   = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, '_rn_gallery', true ) ) ) );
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
function resonest_user_can( $what, $user_id = null ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	if ( ! $user_id ) {
		return false;
	}
	$map = array(
		'sell'     => 'rn_sell',
		'provide'  => 'rn_provide',
		'moderate' => 'rn_moderate',
	);
	return isset( $map[ $what ] ) && user_can( $user_id, $map[ $what ] );
}

/**
 * Public name: the shop name if set, otherwise the display name.
 *
 * @param int $user_id User ID.
 * @return string
 */
function resonest_member_name( $user_id ) {
	$shop = get_user_meta( $user_id, '_rn_shop', true );
	if ( $shop ) {
		return $shop;
	}
	$u = get_userdata( $user_id );
	return $u ? $u->display_name : __( 'Former member', 'resonest-core' );
}

/**
 * Public profile URL.
 *
 * @param int $user_id User ID.
 * @return string
 */
function resonest_member_url( $user_id ) {
	return get_author_posts_url( $user_id );
}

/**
 * What a member does, for labels.
 *
 * @param int $user_id User ID.
 * @return string
 */
function resonest_member_kind( $user_id ) {
	if ( user_can( $user_id, 'rn_provide' ) ) {
		return __( 'Pro', 'resonest-core' );
	}
	if ( user_can( $user_id, 'rn_sell' ) ) {
		return __( 'Seller', 'resonest-core' );
	}
	return __( 'Buyer', 'resonest-core' );
}

/**
 * Rating summary.
 *
 * @param int $user_id User ID.
 * @return array avg, count.
 */
function resonest_rating( $user_id ) {
	return array(
		'avg'   => round( (float) get_user_meta( $user_id, '_rn_rating_avg', true ), 1 ),
		'count' => (int) get_user_meta( $user_id, '_rn_rating_count', true ),
	);
}

/**
 * Trust badges a member has earned.
 *
 * @param int $user_id User ID.
 * @return array key => label.
 */
function resonest_badges( $user_id ) {
	$b = array();
	if ( 'verified' === get_user_meta( $user_id, '_rn_verified', true ) ) {
		$b['verified'] = __( 'ID verified', 'resonest-core' );
	}
	$r = resonest_rating( $user_id );
	if ( $r['count'] >= 3 && $r['avg'] >= 4.8 ) {
		$b['top'] = __( 'Top rated', 'resonest-core' );
	}
	$hours = (float) get_user_meta( $user_id, '_rn_reply_hours', true );
	if ( $hours > 0 && $hours <= 3 ) {
		$b['quick'] = __( 'Replies within hours', 'resonest-core' );
	}
	return apply_filters( 'resonest_badges', $b, $user_id );
}

/**
 * Typical reply time as text.
 *
 * @param int $user_id User ID.
 * @return string
 */
function resonest_reply_time( $user_id ) {
	$hours = (float) get_user_meta( $user_id, '_rn_reply_hours', true );
	if ( $hours <= 0 ) {
		return __( 'New to Resonest', 'resonest-core' );
	}
	if ( $hours < 1 ) {
		return __( 'Usually replies within an hour', 'resonest-core' );
	}
	if ( $hours <= 24 ) {
		/* translators: %d: hours */
		return sprintf( _n( 'Usually replies within %d hour', 'Usually replies within %d hours', (int) ceil( $hours ), 'resonest-core' ), (int) ceil( $hours ) );
	}
	return __( 'Usually replies within a few days', 'resonest-core' );
}

/**
 * Initials avatar colours, chosen from the user ID so they stay stable.
 *
 * @param int $user_id User ID.
 * @return string SVG markup.
 */
function resonest_initials_svg( $user_id, $size = 96 ) {
	$name     = resonest_member_name( $user_id );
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
		$photo = (int) get_user_meta( $user_id, '_rn_avatar', true );
		if ( $photo ) {
			$src = wp_get_attachment_image_url( $photo, 'thumbnail' );
			if ( $src ) {
				$args['url'] = $src;
				return $args;
			}
		}
		$args['url'] = 'data:image/svg+xml;base64,' . base64_encode( resonest_initials_svg( $user_id ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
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
function resonest_notice( $message, $type = 'success' ) {
	$key = resonest_notice_key();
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
function resonest_notice_key() {
	if ( is_user_logged_in() ) {
		return 'rn_notice_u' . get_current_user_id();
	}
	if ( ! empty( $_COOKIE['rn_guest'] ) ) {
		return 'rn_notice_g' . substr( preg_replace( '/[^a-z0-9]/', '', sanitize_text_field( wp_unslash( $_COOKIE['rn_guest'] ) ) ), 0, 20 );
	}
	return '';
}

/**
 * Print and clear queued notices.
 */
function resonest_print_notices() {
	$key = resonest_notice_key();
	if ( ! $key ) {
		return;
	}
	$list = (array) get_transient( $key );
	delete_transient( $key );
	foreach ( array_filter( $list ) as $n ) {
		printf(
			'<div class="rn-notice rn-notice--%1$s" role="%2$s">%3$s</div>',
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
		if ( ! is_user_logged_in() && empty( $_COOKIE['rn_guest'] ) && ! headers_sent() && ! wp_doing_cron() && 'cli' !== PHP_SAPI ) {
			setcookie( 'rn_guest', wp_generate_password( 20, false ), time() + DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		}
	}
);

/**
 * Safe redirect back to the referring page (or a fallback) and stop.
 *
 * @param string $fallback URL.
 */
function resonest_back( $fallback = '' ) {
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
function resonest_ago( $mysql_gmt ) {
	$t = strtotime( $mysql_gmt . ' UTC' );
	/* translators: %s: time span */
	return sprintf( __( '%s ago', 'resonest-core' ), human_time_diff( $t, time() ) );
}

/**
 * Simple per-user rate limit.
 *
 * @param string $action Action key.
 * @param int    $max    Max attempts.
 * @param int    $window Seconds.
 * @return bool True when allowed.
 */
function resonest_rate_ok( $action, $max, $window ) {
	$who = is_user_logged_in() ? 'u' . get_current_user_id() : 'ip' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$key = 'rn_rl_' . md5( $action . $who );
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
function resonest_stars( $avg, $count = null ) {
	$avg  = max( 0, min( 5, (float) $avg ) );
	$pct  = $avg / 5 * 100;
	$html = sprintf(
		'<span class="rn-stars" role="img" aria-label="%1$s"><span class="rn-stars__fill" style="width:%2$s%%"></span></span>',
		/* translators: %s: rating */
		esc_attr( sprintf( __( 'Rated %s out of 5', 'resonest-core' ), number_format_i18n( $avg, 1 ) ) ),
		esc_attr( round( $pct, 1 ) )
	);
	if ( null !== $count ) {
		$html .= sprintf( ' <span class="rn-stars__count">%1$s <span class="rn-muted">(%2$s)</span></span>', esc_html( number_format_i18n( $avg, 1 ) ), esc_html( number_format_i18n( $count ) ) );
	}
	return $html;
}
