<?php
/**
 * Front-end maker tools: create / edit / pause / delete listings, edit the
 * shop profile, upload photos.
 *
 * Listings from unverified makers (and edits to them) go to the moderation
 * queue as "pending". Verified makers publish straight away when the
 * "auto-publish" setting is on.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Upload images from a file field (single or multiple) into the media library.
 *
 * @param string $field   $_FILES key.
 * @param int    $post_id Parent post.
 * @param int    $max     Maximum files.
 * @return int[] Attachment IDs.
 */
function wynd_handle_image_uploads( $field, $post_id, $max = 6 ) {
	// phpcs:disable WordPress.Security.NonceVerification -- callers verify nonces.
	if ( empty( $_FILES[ $field ] ) || empty( $_FILES[ $field ]['name'] ) ) {
		return array();
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$files = $_FILES[ $field ]; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( ! is_array( $files['name'] ) ) {
		foreach ( $files as $k => $v ) {
			$files[ $k ] = array( $v );
		}
	}
	$ids       = array();
	$overrides = array(
		'test_form' => false,
		'mimes'     => array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'webp'         => 'image/webp',
		),
	);
	$count = count( $files['name'] );
	for ( $i = 0; $i < $count && count( $ids ) < $max; $i++ ) {
		if ( empty( $files['name'][ $i ] ) || UPLOAD_ERR_OK !== (int) $files['error'][ $i ] ) {
			continue;
		}
		if ( (int) $files['size'][ $i ] > 8 * MB_IN_BYTES ) {
			wynd_flash( __( 'One photo was larger than 8 MB and was skipped.', 'wyndwares-core' ), 'error' );
			continue;
		}
		$_FILES['wynd_one'] = array(
			'name'     => sanitize_file_name( $files['name'][ $i ] ),
			'type'     => $files['type'][ $i ],
			'tmp_name' => $files['tmp_name'][ $i ],
			'error'    => $files['error'][ $i ],
			'size'     => $files['size'][ $i ],
		);
		$id = media_handle_upload( 'wynd_one', $post_id, array(), $overrides );
		if ( is_wp_error( $id ) ) {
			wynd_flash( $id->get_error_message(), 'error' );
			continue;
		}
		$ids[] = (int) $id;
	}
	unset( $_FILES['wynd_one'] );
	// phpcs:enable
	return $ids;
}

/**
 * Parse "YYYY-MM-DD HH:MM | seats" lines into sessions.
 *
 * @param string $text Lines.
 * @return array<int,array{start:string,seats:int}>
 */
function wynd_parse_sessions( $text ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line ) );
		$d     = date_create_immutable( $parts[0], wp_timezone() );
		if ( ! $d ) {
			continue;
		}
		$out[] = array(
			'start' => $d->format( 'Y-m-d H:i' ),
			'seats' => max( 1, isset( $parts[1] ) ? (int) $parts[1] : 6 ),
		);
	}
	return array_slice( $out, 0, 40 );
}

/**
 * Sessions as editable text.
 *
 * @param int $listing_id Listing ID.
 * @return string
 */
function wynd_sessions_text( $listing_id ) {
	$lines = array();
	foreach ( (array) get_post_meta( $listing_id, '_wynd_sessions', true ) as $s ) {
		if ( ! empty( $s['start'] ) ) {
			$lines[] = $s['start'] . ' | ' . (int) $s['seats'];
		}
	}
	return implode( "\n", $lines );
}

/**
 * Status a maker's listing should get on submit.
 *
 * @param int $maker_id Maker post ID.
 * @return string
 */
function wynd_submit_status( $maker_id ) {
	$live = 'publish' === get_post_status( $maker_id );
	return ( $live && wynd_is_verified( $maker_id ) && wynd_opt( 'auto_publish' ) ) ? 'publish' : 'pending';
}

/**
 * Save a listing from the dashboard editor.
 */
add_action(
	'admin_post_wynd_save_listing',
	function () {
		check_admin_referer( 'wynd_save_listing' );
		$uid   = get_current_user_id();
		$maker = wynd_maker_id_for_user( $uid );
		if ( ! $maker || ! current_user_can( 'wynd_sell' ) ) {
			wynd_back( wynd_dashboard_url() );
		}
		$id = isset( $_POST['listing_id'] ) ? absint( $_POST['listing_id'] ) : 0;
		if ( $id && ( 'wynd_listing' !== get_post_type( $id ) || (int) get_post_field( 'post_author', $id ) !== $uid ) ) {
			wp_die( esc_html__( 'You can only edit your own listings.', 'wyndwares-core' ), 403 );
		}

		$title = wynd_post_text( 'title' );
		$desc  = wynd_post_textarea( 'description' );
		$kind  = wynd_post_text( 'kind' );
		$kind  = isset( wynd_kinds()[ $kind ] ) ? $kind : 'product';
		if ( '' === $title || mb_strlen( $desc ) < 40 ) {
			wynd_flash( __( 'Please add a title and a description of at least a couple of sentences.', 'wyndwares-core' ), 'error' );
			wynd_back( wynd_dashboard_url( 'listings' ) );
		}

		$draft  = isset( $_POST['save_draft'] );
		$status = $draft ? 'draft' : wynd_submit_status( $maker );

		$data = array(
			'post_type'    => 'wynd_listing',
			'post_title'   => $title,
			'post_content' => $desc,
			'post_excerpt' => wp_trim_words( $desc, 26 ),
			'post_status'  => $status,
			'post_author'  => $uid,
		);
		if ( $id ) {
			$data['ID'] = $id;
			$id         = wp_update_post( $data, true );
		} else {
			$id = wp_insert_post( $data, true );
		}
		if ( is_wp_error( $id ) ) {
			wynd_flash( $id->get_error_message(), 'error' );
			wynd_back( wynd_dashboard_url( 'listings' ) );
		}

		$craft = sanitize_title( wynd_post_text( 'craft' ) );
		if ( $craft && term_exists( $craft, 'wynd_craft' ) ) {
			wp_set_object_terms( $id, $craft, 'wynd_craft' );
		}
		$areas = wp_get_object_terms( $maker, 'wynd_area', array( 'fields' => 'ids' ) );
		if ( $areas && ! is_wp_error( $areas ) ) {
			wp_set_object_terms( $id, $areas, 'wynd_area' );
		}

		// phpcs:disable WordPress.Security.NonceVerification -- verified above.
		$stock  = isset( $_POST['stock'] ) && '' !== $_POST['stock'] ? max( 0, (int) $_POST['stock'] ) : '';
		$fulfil = isset( $_POST['fulfil'] ) ? array_values( array_intersect( array_keys( wynd_fulfilment_options() ), array_map( 'sanitize_key', (array) wp_unslash( $_POST['fulfil'] ) ) ) ) : array();
		// phpcs:enable
		if ( 'workshop' === $kind ) {
			$fulfil = array();
		} elseif ( ! $fulfil ) {
			$fulfil = array( 'pickup' );
		}

		$meta = array(
			'_wynd_maker'        => $maker,
			'_wynd_kind'         => $kind,
			'_wynd_price'        => round( max( 0, (float) wynd_post_text( 'price' ) ), 2 ),
			'_wynd_price_from'   => ( 'custom' === $kind || ! empty( $_POST['price_from'] ) ) ? 1 : 0, // phpcs:ignore WordPress.Security.NonceVerification
			'_wynd_stock'        => 'product' === $kind ? $stock : '',
			'_wynd_lead_days'    => absint( wynd_post_text( 'lead_days' ) ),
			'_wynd_fulfil'       => $fulfil,
			'_wynd_delivery_fee' => round( max( 0, (float) wynd_post_text( 'delivery_fee' ) ), 2 ),
			'_wynd_post_fee'     => round( max( 0, (float) wynd_post_text( 'post_fee' ) ), 2 ),
			'_wynd_materials'    => wynd_post_text( 'materials' ),
			'_wynd_dimensions'   => wynd_post_text( 'dimensions' ),
			'_wynd_care'         => wynd_post_textarea( 'care' ),
			'_wynd_duration'     => absint( wynd_post_text( 'duration' ) ),
			'_wynd_venue'        => wynd_post_text( 'venue' ),
			'_wynd_sessions'     => 'workshop' === $kind ? wynd_parse_sessions( wynd_post_textarea( 'sessions' ) ) : array(),
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		delete_post_meta( $id, '_wynd_rejected' );
		delete_post_meta( $id, '_wynd_paused' ); // Edited listings lose their approved-while-paused status.

		// Photo removals.
		$gallery = array_filter( array_map( 'intval', (array) get_post_meta( $id, '_wynd_gallery', true ) ) );
		$remove  = isset( $_POST['remove_photo'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['remove_photo'] ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
		foreach ( $remove as $att ) {
			if ( (int) get_post_field( 'post_author', $att ) === $uid || (int) get_post_field( 'post_parent', $att ) === $id ) {
				$gallery = array_diff( $gallery, array( $att ) );
				if ( (int) get_post_thumbnail_id( $id ) === $att ) {
					delete_post_thumbnail( $id );
				}
			}
		}
		// New photos: first becomes the cover if none.
		$new = wynd_handle_image_uploads( 'photos', $id, max( 0, 6 - count( $gallery ) - ( has_post_thumbnail( $id ) ? 1 : 0 ) ) );
		foreach ( $new as $att ) {
			if ( ! has_post_thumbnail( $id ) ) {
				set_post_thumbnail( $id, $att );
			} else {
				$gallery[] = $att;
			}
		}
		if ( ! has_post_thumbnail( $id ) && $gallery ) {
			set_post_thumbnail( $id, array_shift( $gallery ) );
		}
		update_post_meta( $id, '_wynd_gallery', array_values( $gallery ) );

		wynd_sync_listing_meta( $id );

		if ( 'pending' === $status ) {
			wynd_mail(
				wynd_moderation_email(),
				__( 'Listing waiting for review', 'wyndwares-core' ),
				/* translators: 1: listing, 2: shop */
				sprintf( __( '“%1$s” from %2$s', 'wyndwares-core' ), $title, get_the_title( $maker ) ),
				__( 'A maker has submitted a listing. Check it is handmade, accurately described and allowed on the marketplace.', 'wyndwares-core' ),
				wynd_mod_url(),
				__( 'Review listing', 'wyndwares-core' )
			);
		}

		$msgs = array(
			'draft'   => __( 'Draft saved.', 'wyndwares-core' ),
			'pending' => __( 'Submitted! Our team will review your listing shortly — usually within a day.', 'wyndwares-core' ),
			'publish' => __( 'Your listing is live.', 'wyndwares-core' ),
		);
		wynd_flash( $msgs[ $status ] );
		wp_safe_redirect( wynd_dashboard_url( 'listings' ) );
		exit;
	}
);

/**
 * Pause / resume / delete a listing.
 */
add_action(
	'admin_post_wynd_listing_action',
	function () {
		check_admin_referer( 'wynd_listing_action' );
		$uid = get_current_user_id();
		$id  = isset( $_POST['listing_id'] ) ? absint( $_POST['listing_id'] ) : 0;
		$do  = wynd_post_text( 'do' );
		if ( ! $id || 'wynd_listing' !== get_post_type( $id ) || (int) get_post_field( 'post_author', $id ) !== $uid ) {
			wynd_back( wynd_dashboard_url( 'listings' ) );
		}
		if ( 'pause' === $do && 'publish' === get_post_status( $id ) ) {
			wp_update_post(
				array(
					'ID'          => $id,
					'post_status' => 'draft',
				)
			);
			update_post_meta( $id, '_wynd_paused', 1 );
			wynd_flash( __( 'Listing paused. It’s hidden until you resume it.', 'wyndwares-core' ) );
		} elseif ( 'resume' === $do ) {
			$maker  = wynd_maker_id_for_user( $uid );
			// A paused listing was already approved; anything else goes through review.
			$status = ( get_post_meta( $id, '_wynd_paused', true ) && 'publish' === get_post_status( $maker ) ) ? 'publish' : wynd_submit_status( $maker );
			wp_update_post(
				array(
					'ID'          => $id,
					'post_status' => $status,
				)
			);
			delete_post_meta( $id, '_wynd_paused' );
			wynd_flash( 'publish' === $status ? __( 'Listing is live again.', 'wyndwares-core' ) : __( 'Sent for review.', 'wyndwares-core' ) );
		} elseif ( 'delete' === $do ) {
			wp_trash_post( $id );
			wynd_flash( __( 'Listing deleted.', 'wyndwares-core' ) );
		}
		wp_safe_redirect( wynd_dashboard_url( 'listings' ) );
		exit;
	}
);

/**
 * Save the maker's shop profile.
 */
add_action(
	'admin_post_wynd_save_profile',
	function () {
		check_admin_referer( 'wynd_save_profile' );
		$uid   = get_current_user_id();
		$maker = wynd_maker_id_for_user( $uid );
		if ( ! $maker || (int) get_post_field( 'post_author', $maker ) !== $uid ) {
			wynd_back( wynd_dashboard_url() );
		}
		$shop = wynd_post_text( 'shop' );
		$bio  = wynd_post_textarea( 'bio' );
		$post = array(
			'ID'           => $maker,
			'post_content' => $bio,
			'post_excerpt' => wynd_post_text( 'tagline' ) ? wynd_post_text( 'tagline' ) : wp_trim_words( $bio, 22 ),
		);
		if ( $shop ) {
			$post['post_title'] = $shop;
		}
		wp_update_post( $post );

		// phpcs:disable WordPress.Security.NonceVerification -- verified above.
		$crafts = isset( $_POST['crafts'] ) ? array_map( 'sanitize_title', (array) wp_unslash( $_POST['crafts'] ) ) : array();
		// phpcs:enable
		$crafts = array_values( array_filter( $crafts, static function ( $c ) {
			return (bool) term_exists( $c, 'wynd_craft' );
		} ) );
		if ( $crafts ) {
			wp_set_object_terms( $maker, $crafts, 'wynd_craft' );
		}
		$area = sanitize_title( wynd_post_text( 'area' ) );
		if ( $area && term_exists( $area, 'wynd_area' ) ) {
			wp_set_object_terms( $maker, $area, 'wynd_area' );
		}

		$fields = array(
			'_wynd_tagline'   => wynd_post_text( 'tagline' ),
			'_wynd_pickup'    => wynd_post_textarea( 'pickup' ),
			'_wynd_payment'   => wynd_post_textarea( 'payment' ),
			'_wynd_policies'  => wynd_post_textarea( 'policies' ),
			'_wynd_website'   => esc_url_raw( wynd_post_text( 'website' ) ),
			'_wynd_instagram' => ltrim( sanitize_user( wynd_post_text( 'instagram' ), true ), '@' ),
			'_wynd_since'     => min( (int) gmdate( 'Y' ), max( 1950, absint( wynd_post_text( 'since' ) ) ) ),
		);
		foreach ( $fields as $k => $v ) {
			update_post_meta( $maker, $k, $v );
		}

		$cover = wynd_handle_image_uploads( 'cover', $maker, 1 );
		if ( $cover ) {
			set_post_thumbnail( $maker, $cover[0] );
		}
		$logo = wynd_handle_image_uploads( 'avatar', $maker, 1 );
		if ( $logo ) {
			update_post_meta( $maker, '_wynd_avatar', $logo[0] );
		}

		// Keep listings in the maker's neighbourhood.
		if ( $area && term_exists( $area, 'wynd_area' ) ) {
			$ids = get_posts(
				array(
					'post_type'      => 'wynd_listing',
					'post_status'    => 'any',
					'author'         => $uid,
					'posts_per_page' => -1,
					'fields'         => 'ids',
				)
			);
			foreach ( $ids as $lid ) {
				wp_set_object_terms( $lid, $area, 'wynd_area' );
			}
		}

		wynd_flash( __( 'Shop profile saved.', 'wyndwares-core' ) );
		wp_safe_redirect( wynd_dashboard_url( 'profile' ) );
		exit;
	}
);
