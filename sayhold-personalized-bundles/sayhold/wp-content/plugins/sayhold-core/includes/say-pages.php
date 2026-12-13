<?php
/**
 * Say pages: the digital half of every bundle. Each personalised order line gets a private page at
 * /say/CODE/ that the tap tag and printed code open. The buyer edits it from a secret link
 * (/say/CODE/?key=…) or from My account → Say pages. Pages can stay locked until a reveal date,
 * and the recipient can be emailed when the page opens.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Say page post type (private, managed through the Sayhold menu).
 */
function sayhold_register_say_cpt() {
	register_post_type(
		'sh_say',
		array(
			'labels'              => array(
				'name'          => __( 'Say pages', 'sayhold-core' ),
				'singular_name' => __( 'Say page', 'sayhold-core' ),
				'edit_item'     => __( 'Edit Say page', 'sayhold-core' ),
				'search_items'  => __( 'Search Say pages', 'sayhold-core' ),
				'not_found'     => __( 'No Say pages yet. They are created when an order is placed.', 'sayhold-core' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => 'sayhold',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'sayhold_register_say_cpt' );

/**
 * Rewrite rule and query var for /say/CODE/.
 */
function sayhold_say_rewrite() {
	add_rewrite_rule( '^say/([A-Za-z0-9-]{6,12})/?$', 'index.php?sh_say_code=$matches[1]', 'top' );
	add_rewrite_rule( '^say/?$', 'index.php?sh_say_code=enter', 'top' );
}
add_action( 'init', 'sayhold_say_rewrite' );
add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'sh_say_code';
		return $vars;
	}
);

/**
 * A new unique code, 8 characters without look-alike letters.
 *
 * @return string
 */
function sayhold_new_code() {
	$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	do {
		$code = '';
		for ( $i = 0; $i < 8; $i++ ) {
			$code .= $chars[ random_int( 0, strlen( $chars ) - 1 ) ];
		}
	} while ( sayhold_say_by_code( $code ) );
	return $code;
}

/**
 * Code formatted for people: K7F2-QM9D.
 *
 * @param string $code Code.
 * @return string
 */
function sayhold_pretty_code( $code ) {
	return substr( $code, 0, 4 ) . '-' . substr( $code, 4 );
}

/**
 * Find a Say page by code.
 *
 * @param string $code Code with or without the dash.
 * @return int Post ID or 0.
 */
function sayhold_say_by_code( $code ) {
	$code = strtoupper( preg_replace( '/[^A-Za-z0-9]/', '', (string) $code ) );
	if ( strlen( $code ) < 6 ) {
		return 0;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'sh_say',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_sh_code', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $code, // phpcs:ignore WordPress.DB.SlowDBQuery
			'no_found_rows'  => true,
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Public URL of a Say page (what the tag opens).
 *
 * @param int $id Say page ID.
 * @return string
 */
function sayhold_say_url( $id ) {
	return home_url( '/say/' . sayhold_pretty_code( get_post_meta( $id, '_sh_code', true ) ) . '/' );
}

/**
 * Owner edit URL.
 *
 * @param int $id Say page ID.
 * @return string
 */
function sayhold_say_edit_url( $id ) {
	return add_query_arg( 'key', get_post_meta( $id, '_sh_key', true ), sayhold_say_url( $id ) );
}

/**
 * State: recording (not published yet), locked (published, reveal date ahead) or live.
 *
 * @param int $id Say page ID.
 * @return string
 */
function sayhold_say_state( $id ) {
	if ( 'live' !== get_post_meta( $id, '_sh_state', true ) ) {
		return 'recording';
	}
	$reveal = get_post_meta( $id, '_sh_reveal', true );
	if ( $reveal && $reveal > wp_date( 'Y-m-d' ) ) {
		return 'locked';
	}
	return 'live';
}

/**
 * Label for a state.
 *
 * @param string $state State.
 * @return string
 */
function sayhold_say_state_label( $state ) {
	$labels = array(
		'recording' => __( 'Waiting for your recording', 'sayhold-core' ),
		'locked'    => __( 'Published, locked until reveal date', 'sayhold-core' ),
		'live'      => __( 'Live', 'sayhold-core' ),
	);
	return isset( $labels[ $state ] ) ? $labels[ $state ] : $state;
}

/**
 * Create Say pages for every personalised line of an order. Safe to call repeatedly.
 *
 * @param WC_Order|int $order Order.
 */
function sayhold_ensure_say_pages( $order ) {
	$order = is_object( $order ) ? $order : wc_get_order( $order );
	if ( ! $order ) {
		return;
	}
	$changed = false;
	foreach ( $order->get_items() as $item_id => $item ) {
		$sh = sayhold_item_data( $item );
		if ( ! $sh || $item->get_meta( '_sh_say_id' ) ) {
			continue;
		}
		$code = sayhold_new_code();
		$id   = wp_insert_post(
			array(
				'post_type'   => 'sh_say',
				'post_status' => 'publish',
				/* translators: 1: recipient, 2: order number. */
				'post_title'  => sprintf( __( 'For %1$s (order #%2$s)', 'sayhold-core' ), $sh['for'], $order->get_order_number() ),
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$meta = array(
			'_sh_code'     => $code,
			'_sh_key'      => wp_generate_password( 20, false ),
			'_sh_order_id' => $order->get_id(),
			'_sh_item_id'  => $item_id,
			'_sh_product'  => $item->get_product_id(),
			'_sh_for'      => $sh['for'],
			'_sh_from'     => $sh['from'],
			'_sh_format'   => $sh['format'],
			'_sh_message'  => $sh['message'],
			'_sh_link'     => $sh['link'],
			'_sh_reveal'   => $sh['reveal'],
			'_sh_notify'   => $sh['notify'],
			'_sh_state'    => 'draft',
			'_sh_views'    => 0,
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		$item->update_meta_data( '_sh_say_id', $id );
		$item->update_meta_data( __( 'Say page code', 'sayhold-core' ), sayhold_pretty_code( $code ) );
		$item->save();
		$changed = true;
	}
	if ( $changed ) {
		$order->add_order_note( __( 'Say pages created for the personalised items.', 'sayhold-core' ) );
	}
}
add_action( 'woocommerce_checkout_order_processed', 'sayhold_ensure_say_pages', 20 );
add_action( 'woocommerce_order_status_processing', 'sayhold_ensure_say_pages', 5 );
add_action( 'woocommerce_order_status_on-hold', 'sayhold_ensure_say_pages', 5 );

/**
 * Say page IDs for an order.
 *
 * @param WC_Order $order Order.
 * @return int[] item_id => say id
 */
function sayhold_order_say_ids( $order ) {
	$out = array();
	foreach ( $order->get_items() as $item_id => $item ) {
		$id = (int) $item->get_meta( '_sh_say_id' );
		if ( $id && get_post( $id ) ) {
			$out[ $item_id ] = $id;
		}
	}
	return $out;
}

/**
 * Publish a Say page (first time sends the "Say page is live" email).
 *
 * @param int $id Say page ID.
 */
function sayhold_publish_say( $id ) {
	if ( 'live' === get_post_meta( $id, '_sh_state', true ) ) {
		return;
	}
	update_post_meta( $id, '_sh_state', 'live' );
	update_post_meta( $id, '_sh_published', time() );
	do_action( 'sayhold_say_published', $id );
	sayhold_maybe_notify_recipient( $id );
}

/**
 * Email the recipient once the page is live and unlocked.
 *
 * @param int $id Say page ID.
 */
function sayhold_maybe_notify_recipient( $id ) {
	$email = get_post_meta( $id, '_sh_notify', true );
	if ( ! $email || get_post_meta( $id, '_sh_notified', true ) || 'live' !== sayhold_say_state( $id ) ) {
		return;
	}
	$for  = get_post_meta( $id, '_sh_for', true );
	$from = get_post_meta( $id, '_sh_from', true );
	$who  = $from ? $from : __( 'Someone', 'sayhold-core' );
	/* translators: 1: sender, 2: recipient. */
	$html  = '<p>' . esc_html( sprintf( __( 'Hi %2$s, %1$s made you something with a message inside. It is ready to open now.', 'sayhold-core' ), $who, $for ) ) . '</p>';
	$html .= '<p><a href="' . esc_url( sayhold_say_url( $id ) ) . '" style="display:inline-block;padding:12px 22px;background:#b4462a;color:#fff;border-radius:999px;text-decoration:none;font-weight:600">' . esc_html__( 'Open your Say page', 'sayhold-core' ) . '</a></p>';
	$html .= '<p style="color:#6e6477">' . esc_html__( 'If a parcel arrives too, tap your phone on the tag to open the same page any time.', 'sayhold-core' ) . '</p>';
	/* translators: %s: sender. */
	if ( sayhold_mail( $email, sprintf( __( '%s sent you a Say page', 'sayhold-core' ), $who ), __( 'You have a message waiting', 'sayhold-core' ), $html ) ) {
		update_post_meta( $id, '_sh_notified', time() );
	}
}

/**
 * Hourly: notify recipients of pages whose reveal date has arrived.
 */
add_action(
	'sayhold_hourly',
	function () {
		$ids = get_posts(
			array(
				'post_type'      => 'sh_say',
				'posts_per_page' => 50,
				'fields'         => 'ids',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'   => '_sh_state',
						'value' => 'live',
					),
					array(
						'key'     => '_sh_notify',
						'value'   => '',
						'compare' => '!=',
					),
					array(
						'key'     => '_sh_notified',
						'compare' => 'NOT EXISTS',
					),
				),
			)
		);
		foreach ( $ids as $id ) {
			sayhold_maybe_notify_recipient( $id );
		}
	}
);

/**
 * Media markup for a recording link.
 *
 * @param string $link URL.
 * @return string
 */
function sayhold_say_media_html( $link ) {
	if ( ! $link ) {
		return '';
	}
	$path = strtolower( (string) wp_parse_url( $link, PHP_URL_PATH ) );
	if ( preg_match( '/\.(mp3|m4a|ogg|wav)$/', $path ) ) {
		return wp_audio_shortcode( array( 'src' => esc_url( $link ) ) );
	}
	if ( preg_match( '/\.(mp4|webm|mov)$/', $path ) ) {
		return wp_video_shortcode( array( 'src' => esc_url( $link ) ) );
	}
	$embed = wp_oembed_get( $link, array( 'width' => 640 ) );
	if ( $embed ) {
		return '<div class="sh-say__embed">' . $embed . '</div>';
	}
	return '<p><a class="sh-btn" href="' . esc_url( $link ) . '" target="_blank" rel="noopener nofollow">' . esc_html__( 'Play the recording', 'sayhold-core' ) . '</a></p>';
}

/**
 * Save owner edits and route /say/CODE/ to the Say page template.
 */
add_action(
	'template_redirect',
	function () {
		$code = get_query_var( 'sh_say_code' );
		if ( ! $code ) {
			return;
		}
		$id = sayhold_say_by_code( $code );
		if ( ! $id ) {
			status_header( 'enter' === $code ? 200 : 404 );
			nocache_headers();
			$GLOBALS['sayhold_say'] = array( 'id' => 0 );
			sayhold_load_say_template();
			exit;
		}
		$key     = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$is_edit = $key && hash_equals( (string) get_post_meta( $id, '_sh_key', true ), $key );
		$notice  = '';

		if ( $is_edit && 'POST' === ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) && isset( $_POST['sh_say_nonce'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sh_say_nonce'] ) ), 'sh_say_edit_' . $id ) ) {
				$notice = 'error';
			} else {
				$link = isset( $_POST['sh_link'] ) ? trim( esc_url_raw( wp_unslash( $_POST['sh_link'] ) ) ) : '';
				update_post_meta( $id, '_sh_link', $link );
				update_post_meta( $id, '_sh_message', isset( $_POST['sh_message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['sh_message'] ) ), 0, 400 ) : '' );
				update_post_meta( $id, '_sh_from', isset( $_POST['sh_from'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['sh_from'] ) ), 0, 40 ) : '' );
				$reveal = isset( $_POST['sh_reveal'] ) ? sanitize_text_field( wp_unslash( $_POST['sh_reveal'] ) ) : '';
				update_post_meta( $id, '_sh_reveal', preg_match( '/^\d{4}-\d{2}-\d{2}$/', $reveal ) ? $reveal : '' );
				$notify = isset( $_POST['sh_notify'] ) ? sanitize_email( wp_unslash( $_POST['sh_notify'] ) ) : '';
				if ( $notify !== get_post_meta( $id, '_sh_notify', true ) ) {
					delete_post_meta( $id, '_sh_notified' );
				}
				update_post_meta( $id, '_sh_notify', $notify );
				$notice = 'saved';
				if ( ! empty( $_POST['sh_publish'] ) ) {
					if ( $link ) {
						sayhold_publish_say( $id );
						$notice = 'published';
					} else {
						$notice = 'needlink';
					}
				} elseif ( ! empty( $_POST['sh_unpublish'] ) ) {
					update_post_meta( $id, '_sh_state', 'draft' );
					$notice = 'unpublished';
				} else {
					sayhold_maybe_notify_recipient( $id );
				}
			}
		}

		if ( ! $is_edit && ! current_user_can( 'edit_post', $id ) ) {
			update_post_meta( $id, '_sh_views', (int) get_post_meta( $id, '_sh_views', true ) + 1 );
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow', true );
		$GLOBALS['sayhold_say'] = array(
			'id'      => $id,
			'edit'    => $is_edit,
			'notice'  => $notice,
			'state'   => sayhold_say_state( $id ),
		);
		sayhold_load_say_template();
		exit;
	},
	5
);

/**
 * Load the Say page template. A theme can override it with sayhold/say-page.php.
 */
function sayhold_load_say_template() {
	$file = locate_template( 'sayhold/say-page.php' );
	if ( ! $file ) {
		$file = SAYHOLD_CORE_DIR . 'templates/say-page.php';
	}
	include $file;
}

add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( get_query_var( 'sh_say_code' ) ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}
		return $robots;
	}
);

/**
 * Say page details box in the admin.
 */
add_action(
	'add_meta_boxes_sh_say',
	function () {
		add_meta_box(
			'sayhold_say_details',
			__( 'Say page', 'sayhold-core' ),
			function ( $post ) {
				$id    = $post->ID;
				$order = wc_get_order( (int) get_post_meta( $id, '_sh_order_id', true ) );
				$rows  = array(
					__( 'Code', 'sayhold-core' )       => sayhold_pretty_code( get_post_meta( $id, '_sh_code', true ) ),
					__( 'State', 'sayhold-core' )      => sayhold_say_state_label( sayhold_say_state( $id ) ),
					__( 'For / from', 'sayhold-core' ) => get_post_meta( $id, '_sh_for', true ) . ' / ' . get_post_meta( $id, '_sh_from', true ),
					__( 'Format', 'sayhold-core' )     => sayhold_format_label( get_post_meta( $id, '_sh_format', true ) ),
					__( 'Recording', 'sayhold-core' )  => get_post_meta( $id, '_sh_link', true ) ? get_post_meta( $id, '_sh_link', true ) : '—',
					__( 'Reveal date', 'sayhold-core' ) => get_post_meta( $id, '_sh_reveal', true ) ? get_post_meta( $id, '_sh_reveal', true ) : '—',
					__( 'Recipient email', 'sayhold-core' ) => get_post_meta( $id, '_sh_notify', true ) ? get_post_meta( $id, '_sh_notify', true ) : '—',
					__( 'Views', 'sayhold-core' )      => (int) get_post_meta( $id, '_sh_views', true ),
				);
				echo '<table class="widefat striped" style="max-width:720px"><tbody>';
				foreach ( $rows as $k => $v ) {
					echo '<tr><th style="width:180px">' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>';
				}
				echo '</tbody></table><p>';
				echo '<a class="button" target="_blank" href="' . esc_url( sayhold_say_url( $id ) ) . '">' . esc_html__( 'View as recipient', 'sayhold-core' ) . '</a> ';
				echo '<a class="button" target="_blank" href="' . esc_url( sayhold_say_edit_url( $id ) ) . '">' . esc_html__( 'Open owner edit page', 'sayhold-core' ) . '</a> ';
				if ( $order ) {
					echo '<a class="button" href="' . esc_url( $order->get_edit_order_url() ) . '">' . esc_html__( 'Open order', 'sayhold-core' ) . '</a>';
				}
				echo '</p><p class="description">' . esc_html__( 'The edit link is private: only share it with the buyer. Program the tag with the public link.', 'sayhold-core' ) . '</p>';
			},
			'sh_say',
			'normal',
			'high'
		);
	}
);

add_filter(
	'manage_sh_say_posts_columns',
	function ( $cols ) {
		return array(
			'cb'       => $cols['cb'],
			'title'    => __( 'Say page', 'sayhold-core' ),
			'sh_code'  => __( 'Code', 'sayhold-core' ),
			'sh_state' => __( 'State', 'sayhold-core' ),
			'sh_views' => __( 'Views', 'sayhold-core' ),
			'date'     => $cols['date'],
		);
	}
);
add_action(
	'manage_sh_say_posts_custom_column',
	function ( $col, $id ) {
		if ( 'sh_code' === $col ) {
			echo '<code>' . esc_html( sayhold_pretty_code( get_post_meta( $id, '_sh_code', true ) ) ) . '</code>';
		} elseif ( 'sh_state' === $col ) {
			echo esc_html( sayhold_say_state_label( sayhold_say_state( $id ) ) );
		} elseif ( 'sh_views' === $col ) {
			echo (int) get_post_meta( $id, '_sh_views', true );
		}
	},
	10,
	2
);

/**
 * My account → Say pages.
 */
add_action(
	'init',
	function () {
		add_rewrite_endpoint( 'say-pages', EP_ROOT | EP_PAGES );
	}
);
add_filter(
	'woocommerce_get_query_vars',
	function ( $vars ) {
		$vars['say-pages'] = 'say-pages';
		return $vars;
	}
);
add_filter(
	'woocommerce_account_menu_items',
	function ( $items ) {
		$new = array();
		foreach ( $items as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'orders' === $k ) {
				$new['say-pages'] = __( 'Say pages', 'sayhold-core' );
			}
		}
		return $new;
	}
);
add_filter(
	'woocommerce_endpoint_say-pages_title',
	function () {
		return __( 'Say pages', 'sayhold-core' );
	}
);
add_action(
	'woocommerce_account_say-pages_endpoint',
	function () {
		$orders = wc_get_orders(
			array(
				'customer_id' => get_current_user_id(),
				'limit'       => 50,
				'return'      => 'objects',
			)
		);
		$rows   = array();
		foreach ( $orders as $order ) {
			foreach ( sayhold_order_say_ids( $order ) as $sid ) {
				$rows[] = array( $order, $sid );
			}
		}
		if ( ! $rows ) {
			echo '<p>' . esc_html__( 'Your Say pages appear here after you order a personalised piece.', 'sayhold-core' ) . '</p>';
			return;
		}
		echo '<div class="sh-saylist">';
		foreach ( $rows as $row ) {
			list( $order, $sid ) = $row;
			$state = sayhold_say_state( $sid );
			echo '<article class="sh-saylist__item">';
			echo '<div><strong>' . esc_html( get_the_title( $sid ) ) . '</strong>';
			echo '<span class="sh-badge sh-badge--' . esc_attr( $state ) . '">' . esc_html( sayhold_say_state_label( $state ) ) . '</span>';
			echo '<p class="sh-saylist__meta"><code>' . esc_html( sayhold_pretty_code( get_post_meta( $sid, '_sh_code', true ) ) ) . '</code> · ' . esc_html( sayhold_format_label( get_post_meta( $sid, '_sh_format', true ) ) );
			/* translators: %d: views. */
			echo ' · ' . esc_html( sprintf( _n( '%d view', '%d views', (int) get_post_meta( $sid, '_sh_views', true ), 'sayhold-core' ), (int) get_post_meta( $sid, '_sh_views', true ) ) ) . '</p></div>';
			echo '<div class="sh-saylist__actions"><a class="button" href="' . esc_url( sayhold_say_edit_url( $sid ) ) . '">' . esc_html__( 'Edit', 'sayhold-core' ) . '</a> <a class="button sh-btn--ghost" target="_blank" href="' . esc_url( sayhold_say_url( $sid ) ) . '">' . esc_html__( 'View', 'sayhold-core' ) . '</a></div>';
			echo '</article>';
		}
		echo '</div>';
	}
);
