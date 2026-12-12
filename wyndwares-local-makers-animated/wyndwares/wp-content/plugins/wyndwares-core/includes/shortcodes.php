<?php
/**
 * Reusable markup (cards, request form, ask-the-maker form) and shortcodes:
 * [wynd_listings], [wynd_makers], [wynd_workshops].
 *
 * The Wyndwares theme styles all of this; other themes get assets/core.css.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Listing card.
 *
 * @param int $id Listing.
 * @return string
 */
function wynd_listing_card( $id ) {
	$d     = wynd_listing_data( $id );
	$maker = $d['maker'];
	$area  = wynd_post_area( $id );
	$badge = '';
	if ( 'workshop' === $d['kind'] ) {
		$next  = $d['sessions'] ? $d['sessions'][0] : null;
		$badge = $next ? wynd_session_label( $next['start'] ) : __( 'New dates soon', 'wyndwares-core' );
	} elseif ( 'custom' === $d['kind'] ) {
		$badge = __( 'Made to order', 'wyndwares-core' );
	} elseif ( null !== $d['stock'] && 0 === $d['stock'] ) {
		$badge = __( 'Sold out', 'wyndwares-core' );
	} elseif ( null !== $d['stock'] && $d['stock'] <= 2 ) {
		/* translators: %d: stock */
		$badge = sprintf( __( 'Only %d left', 'wyndwares-core' ), $d['stock'] );
	}
	ob_start();
	?>
	<article class="wynd-lcard wynd-lcard--<?php echo esc_attr( $d['kind'] ); ?>" data-compare-id="<?php echo esc_attr( $id ); ?>">
		<div class="wynd-lcard__media">
			<a href="<?php echo esc_url( get_permalink( $id ) ); ?>" tabindex="-1" aria-hidden="true">
				<?php echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) ) : '<span class="wynd-lcard__ph"></span>'; ?>
			</a>
			<?php if ( $badge ) : ?><span class="wynd-lcard__badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
			<?php echo wynd_save_button( $id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<div class="wynd-lcard__body">
			<h3 class="wynd-lcard__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
			<p class="wynd-lcard__maker">
				<?php if ( $maker ) : ?>
					<a href="<?php echo esc_url( get_permalink( $maker ) ); ?>"><?php echo esc_html( get_the_title( $maker ) ); ?></a>
					<?php if ( wynd_is_verified( $maker ) ) : ?><span class="wynd-verified" title="<?php esc_attr_e( 'Verified local maker', 'wyndwares-core' ); ?>"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 1l1.8 1.3 2.2-.1.7 2.1 1.8 1.3-.7 2.1.7 2.1-1.8 1.3-.7 2.1-2.2-.1L8 15l-1.8-1.3-2.2.1-.7-2.1L1.5 10.4l.7-2.1-.7-2.1 1.8-1.3.7-2.1 2.2.1z"/><path d="M5.2 8.2l1.9 1.9 3.8-3.9" fill="none" stroke="#fff" stroke-width="1.6"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Verified', 'wyndwares-core' ); ?></span></span><?php endif; ?>
				<?php endif; ?>
				<?php if ( $area ) : ?><span class="wynd-lcard__area"><?php echo esc_html( $area->name ); ?></span><?php endif; ?>
			</p>
			<p class="wynd-lcard__foot">
				<span class="wynd-lcard__price"><?php echo esc_html( wynd_price_label( $id ) ); ?></span>
				<?php if ( $d['reviews'] ) : ?><span class="wynd-lcard__rating"><?php echo wynd_stars( $d['rating'], $d['reviews'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php endif; ?>
			</p>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Maker card.
 *
 * @param int $id Maker.
 * @return string
 */
function wynd_maker_card( $id ) {
	$area   = wynd_post_area( $id );
	$crafts = get_the_terms( $id, 'wynd_craft' );
	$count  = (int) ( new WP_Query(
		array(
			'post_type'      => 'wynd_listing',
			'author'         => (int) get_post_field( 'post_author', $id ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	) )->found_posts;
	ob_start();
	?>
	<article class="wynd-mcard">
		<a class="wynd-mcard__cover" href="<?php echo esc_url( get_permalink( $id ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) ) : ''; ?></a>
		<div class="wynd-mcard__body">
			<?php echo wynd_maker_avatar( $id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<h3><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a><?php if ( wynd_is_verified( $id ) ) : ?> <span class="wynd-tag wynd-tag--ok"><?php esc_html_e( 'Verified', 'wyndwares-core' ); ?></span><?php endif; ?></h3>
			<p class="wynd-mcard__tag"><?php echo esc_html( get_post_meta( $id, '_wynd_tagline', true ) ? get_post_meta( $id, '_wynd_tagline', true ) : get_the_excerpt( $id ) ); ?></p>
			<p class="wynd-mcard__meta">
				<?php if ( $area ) : ?><span class="wynd-plate"><?php echo esc_html( $area->name ); ?></span><?php endif; ?>
				<?php if ( $crafts && ! is_wp_error( $crafts ) ) : ?><span><?php echo esc_html( $crafts[0]->name ); ?></span><?php endif; ?>
				<span><?php /* translators: %d: listings */ echo esc_html( sprintf( _n( '%d listing', '%d listings', $count, 'wyndwares-core' ), $count ) ); ?></span>
				<?php if ( (int) get_post_meta( $id, '_wynd_rating_count', true ) ) : ?><span><?php echo wynd_stars( (float) get_post_meta( $id, '_wynd_rating_avg', true ), (int) get_post_meta( $id, '_wynd_rating_count', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php endif; ?>
			</p>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Request-to-buy / booking form for a listing.
 *
 * @param int $id Listing.
 * @return string
 */
function wynd_request_form( $id ) {
	$d      = wynd_listing_data( $id );
	$owner  = (int) get_post_field( 'post_author', $id ) === get_current_user_id();
	$sold   = 'product' === $d['kind'] && null !== $d['stock'] && $d['stock'] < 1;
	$fees   = array(
		'pickup'   => 0,
		'delivery' => $d['delivery_fee'],
		'post'     => $d['post_fee'],
	);
	$labels = array(
		'product'  => __( 'Request to buy', 'wyndwares-core' ),
		'custom'   => __( 'Request a quote', 'wyndwares-core' ),
		'workshop' => __( 'Request to book', 'wyndwares-core' ),
	);
	ob_start();
	?>
	<form class="wynd-request wynd-form" id="request" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-wynd-request data-price="<?php echo esc_attr( $d['price'] ); ?>" data-currency="<?php echo esc_attr( wynd_opt( 'currency' ) ); ?>">
		<input type="hidden" name="action" value="wynd_request">
		<input type="hidden" name="listing_id" value="<?php echo esc_attr( $id ); ?>">
		<?php wp_nonce_field( 'wynd_request_' . $id ); ?>
		<p class="wynd-request__price"><strong><?php echo esc_html( wynd_price_label( $id ) ); ?></strong><?php if ( $d['reviews'] ) : ?> <a href="#reviews"><?php echo wynd_stars( $d['rating'], $d['reviews'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a><?php endif; ?></p>
		<?php echo wynd_flash_render(); // phpcs:ignore WordPress.Security.EscapeOutput ?>

		<?php if ( 'workshop' === $d['kind'] ) : ?>
			<?php if ( ! $d['sessions'] ) : ?>
				<p class="wynd-empty"><?php esc_html_e( 'No dates scheduled right now — ask the maker when the next one is.', 'wyndwares-core' ); ?></p>
			<?php else : ?>
				<fieldset class="wynd-sessions">
					<legend><?php esc_html_e( 'Choose a date', 'wyndwares-core' ); ?></legend>
					<?php foreach ( array_slice( $d['sessions'], 0, 8 ) as $i => $s ) : ?>
						<label class="wynd-session<?php echo $s['left'] < 1 ? ' is-full' : ''; ?>">
							<input type="radio" name="session" value="<?php echo esc_attr( $s['start'] ); ?>" <?php disabled( $s['left'] < 1 ); ?> <?php checked( 0 === $i && $s['left'] > 0 ); ?> data-left="<?php echo esc_attr( $s['left'] ); ?>">
							<span><strong><?php echo esc_html( wynd_session_label( $s['start'] ) ); ?></strong><small><?php echo $s['left'] < 1 ? esc_html__( 'Full', 'wyndwares-core' ) : esc_html( sprintf( /* translators: %d seats */ _n( '%d seat left', '%d seats left', $s['left'], 'wyndwares-core' ), $s['left'] ) ); ?></small></span>
						</label>
					<?php endforeach; ?>
				</fieldset>
			<?php endif; ?>
		<?php elseif ( $d['fulfil'] ) : ?>
			<fieldset class="wynd-fulfil">
				<legend><?php esc_html_e( 'Get it by', 'wyndwares-core' ); ?></legend>
				<?php foreach ( $d['fulfil'] as $i => $f ) : ?>
					<label class="wynd-check"><input type="radio" name="fulfil" value="<?php echo esc_attr( $f ); ?>" data-fee="<?php echo esc_attr( $fees[ $f ] ); ?>" <?php checked( 0, $i ); ?>> <?php echo esc_html( wynd_fulfilment_options()[ $f ] ); ?> <small><?php echo $fees[ $f ] > 0 ? esc_html( '+' . wynd_money( $fees[ $f ] ) ) : esc_html__( 'free', 'wyndwares-core' ); ?></small></label>
				<?php endforeach; ?>
			</fieldset>
			<p class="wynd-field" data-wynd-address hidden><label for="wr-addr"><?php esc_html_e( 'Delivery address', 'wyndwares-core' ); ?></label><textarea id="wr-addr" name="address" rows="2" autocomplete="street-address"></textarea></p>
		<?php endif; ?>

		<?php if ( 'custom' !== $d['kind'] ) : ?>
			<p class="wynd-field wynd-qty"><label for="wr-qty"><?php echo 'workshop' === $d['kind'] ? esc_html__( 'Seats', 'wyndwares-core' ) : esc_html__( 'Quantity', 'wyndwares-core' ); ?></label><input id="wr-qty" name="qty" type="number" min="1" max="<?php echo esc_attr( 'product' === $d['kind'] && null !== $d['stock'] ? max( 1, $d['stock'] ) : 10 ); ?>" value="1"></p>
		<?php else : ?>
			<input type="hidden" name="qty" value="1">
		<?php endif; ?>

		<p class="wynd-field"><label for="wr-note"><?php echo 'custom' === $d['kind'] ? esc_html__( 'Describe what you’d like', 'wyndwares-core' ) : esc_html__( 'Note to the maker (optional)', 'wyndwares-core' ); ?></label><textarea id="wr-note" name="note" rows="3"<?php echo 'custom' === $d['kind'] ? ' required minlength="10"' : ''; ?> placeholder="<?php echo 'custom' === $d['kind'] ? esc_attr__( 'Size, colours, quantity, when you need it by…', 'wyndwares-core' ) : esc_attr__( 'Gift wrap? Collection time that suits you?', 'wyndwares-core' ); ?>"></textarea></p>

		<?php if ( 'custom' !== $d['kind'] ) : ?>
			<p class="wynd-request__total"><span><?php esc_html_e( 'Total', 'wyndwares-core' ); ?></span> <strong data-wynd-total><?php echo esc_html( wynd_money( $d['price'] ) ); ?></strong></p>
		<?php elseif ( $d['lead_days'] ) : ?>
			<p class="wynd-small"><?php /* translators: %d: days */ echo esc_html( sprintf( __( 'Usually ready in about %d days.', 'wyndwares-core' ), $d['lead_days'] ) ); ?></p>
		<?php endif; ?>

		<?php if ( $owner ) : ?>
			<p class="wynd-small"><?php esc_html_e( 'This is your listing.', 'wyndwares-core' ); ?> <a href="<?php echo esc_url( wynd_dashboard_url( 'listing-edit', array( 'id' => $id ) ) ); ?>"><?php esc_html_e( 'Edit it', 'wyndwares-core' ); ?></a></p>
		<?php elseif ( $sold ) : ?>
			<p><button class="wynd-btn wynd-btn--wide" type="button" disabled><?php esc_html_e( 'Sold out', 'wyndwares-core' ); ?></button></p>
		<?php elseif ( ! is_user_logged_in() ) : ?>
			<p><a class="wynd-btn wynd-btn--wide" href="<?php echo esc_url( wynd_login_url( get_permalink( $id ) . '#request' ) ); ?>"><?php echo esc_html( $labels[ $d['kind'] ] ); ?></a></p>
			<p class="wynd-small"><?php esc_html_e( 'You’ll sign in or create a free account first.', 'wyndwares-core' ); ?></p>
		<?php elseif ( 'workshop' !== $d['kind'] || $d['sessions'] ) : ?>
			<p><button class="wynd-btn wynd-btn--wide" type="submit"><?php echo esc_html( $labels[ $d['kind'] ] ); ?></button></p>
		<?php endif; ?>
		<p class="wynd-small wynd-request__how"><?php esc_html_e( 'You won’t pay anything yet. The maker confirms first, then you pay them on collection or as they arrange.', 'wyndwares-core' ); ?></p>
	</form>
	<?php
	return ob_get_clean();
}

/**
 * "Ask the maker" form.
 *
 * @param int $listing_id Listing (0 for a general enquiry).
 * @param int $maker_id   Maker.
 * @return string
 */
function wynd_ask_form( $listing_id, $maker_id ) {
	ob_start();
	?>
	<details class="wynd-ask" id="ask">
		<summary class="wynd-btn wynd-btn--ghost wynd-btn--wide"><?php esc_html_e( 'Ask the maker', 'wyndwares-core' ); ?></summary>
		<?php if ( ! is_user_logged_in() ) : ?>
			<p class="wynd-small"><a href="<?php echo esc_url( wynd_login_url( ( $listing_id ? get_permalink( $listing_id ) : get_permalink( $maker_id ) ) . '#ask' ) ); ?>"><?php esc_html_e( 'Sign in to send a message', 'wyndwares-core' ); ?></a></p>
		<?php else : ?>
			<form class="wynd-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wynd_message">
				<input type="hidden" name="listing_id" value="<?php echo esc_attr( $listing_id ); ?>">
				<input type="hidden" name="maker_id" value="<?php echo esc_attr( $maker_id ); ?>">
				<?php wp_nonce_field( 'wynd_message' ); ?>
				<p class="wynd-field"><label for="wa-msg-<?php echo esc_attr( $listing_id . '-' . $maker_id ); ?>" class="screen-reader-text"><?php esc_html_e( 'Message', 'wyndwares-core' ); ?></label><textarea id="wa-msg-<?php echo esc_attr( $listing_id . '-' . $maker_id ); ?>" name="message" rows="3" required placeholder="<?php esc_attr_e( 'Hi! Could you make this in blue? When could I collect?', 'wyndwares-core' ); ?>"></textarea></p>
				<p><button class="wynd-btn wynd-btn--small"><?php esc_html_e( 'Send message', 'wyndwares-core' ); ?></button></p>
			</form>
		<?php endif; ?>
	</details>
	<?php
	return ob_get_clean();
}

/**
 * [wynd_listings craft="" area="" kind="" maker="" limit="8" sort="" ids=""]
 *
 * @param array $atts Attributes.
 * @return string
 */
function wynd_listings_shortcode( $atts ) {
	$a    = shortcode_atts(
		array(
			'craft' => '',
			'area'  => '',
			'kind'  => '',
			'maker' => 0,
			'limit' => 8,
			'sort'  => '',
			'ids'   => '',
			'class' => '',
		),
		$atts
	);
	$args = array( 'posts_per_page' => (int) $a['limit'] );
	if ( $a['maker'] ) {
		$args['author'] = (int) get_post_field( 'post_author', (int) $a['maker'] );
	}
	if ( $a['ids'] ) {
		$args['post__in'] = array_map( 'intval', explode( ',', $a['ids'] ) );
		$args['orderby']  = 'post__in';
	}
	$q = wynd_listing_query(
		$args,
		array(
			'craft' => sanitize_title( $a['craft'] ),
			'area'  => sanitize_title( $a['area'] ),
			'kind'  => isset( wynd_kinds()[ $a['kind'] ] ) ? $a['kind'] : '',
			'sort'  => sanitize_key( $a['sort'] ),
		)
	);
	if ( ! $q->posts ) {
		return '';
	}
	$out = '<div class="wynd-grid ' . esc_attr( $a['class'] ) . '">';
	foreach ( $q->posts as $p ) {
		$out .= wynd_listing_card( $p->ID );
	}
	return $out . '</div>';
}
add_shortcode( 'wynd_listings', 'wynd_listings_shortcode' );

/**
 * [wynd_makers craft="" area="" limit="6"]
 *
 * @param array $atts Attributes.
 * @return string
 */
function wynd_makers_shortcode( $atts ) {
	$a   = shortcode_atts(
		array(
			'craft' => '',
			'area'  => '',
			'limit' => 6,
		),
		$atts
	);
	$tax = array();
	foreach ( array(
		'craft' => 'wynd_craft',
		'area'  => 'wynd_area',
	) as $k => $t ) {
		if ( $a[ $k ] ) {
			$tax[] = array(
				'taxonomy' => $t,
				'field'    => 'slug',
				'terms'    => sanitize_title( $a[ $k ] ),
			);
		}
	}
	$ids = get_posts(
		array(
			'post_type'      => 'wynd_maker',
			'posts_per_page' => (int) $a['limit'],
			'fields'         => 'ids',
			'tax_query'      => $tax, // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
	if ( ! $ids ) {
		return '';
	}
	$out = '<div class="wynd-grid wynd-grid--makers">';
	foreach ( $ids as $id ) {
		$out .= wynd_maker_card( $id );
	}
	return $out . '</div>';
}
add_shortcode( 'wynd_makers', 'wynd_makers_shortcode' );

/**
 * Upcoming workshop sessions across the marketplace, soonest first.
 *
 * @param int    $limit Max sessions.
 * @param string $craft Craft slug filter.
 * @return array<int,array{listing:int,start:string,left:int,seats:int,ts:int}>
 */
function wynd_upcoming_sessions( $limit = 20, $craft = '' ) {
	$args = array(
		'post_type'      => 'wynd_listing',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => '_wynd_kind', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => 'workshop', // phpcs:ignore WordPress.DB.SlowDBQuery
	);
	if ( $craft ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'wynd_craft',
				'field'    => 'slug',
				'terms'    => $craft,
			),
		);
	}
	$all = array();
	foreach ( get_posts( $args ) as $lid ) {
		foreach ( wynd_listing_sessions( $lid ) as $s ) {
			$all[] = array_merge( $s, array( 'listing' => $lid ) );
		}
	}
	usort(
		$all,
		static function ( $a, $b ) {
			return $a['ts'] - $b['ts'];
		}
	);
	return array_slice( $all, 0, $limit );
}

/**
 * [wynd_workshops limit="12" craft=""] — a dated list of upcoming sessions.
 *
 * @param array $atts Attributes.
 * @return string
 */
function wynd_workshops_shortcode( $atts ) {
	$a        = shortcode_atts(
		array(
			'limit' => 12,
			'craft' => '',
		),
		$atts
	);
	$sessions = wynd_upcoming_sessions( (int) $a['limit'], sanitize_title( $a['craft'] ) );
	if ( ! $sessions ) {
		return '<p class="wynd-empty">' . esc_html__( 'No workshops scheduled right now — check back soon.', 'wyndwares-core' ) . '</p>';
	}
	ob_start();
	echo '<ol class="wynd-sched">';
	foreach ( $sessions as $s ) {
		$l     = $s['listing'];
		$maker = wynd_listing_maker( $l );
		$dur   = (int) get_post_meta( $l, '_wynd_duration', true );
		?>
		<li class="wynd-sched__row">
			<time class="wynd-sched__date" datetime="<?php echo esc_attr( wp_date( 'c', $s['ts'] ) ); ?>"><span><?php echo esc_html( wp_date( 'M', $s['ts'] ) ); ?></span><strong><?php echo esc_html( wp_date( 'j', $s['ts'] ) ); ?></strong><small><?php echo esc_html( wp_date( 'D H:i', $s['ts'] ) ); ?></small></time>
			<a class="wynd-sched__img" href="<?php echo esc_url( get_permalink( $l ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail( $l, 'thumbnail', array( 'alt' => '' ) ); ?></a>
			<div class="wynd-sched__body">
				<h3><a href="<?php echo esc_url( get_permalink( $l ) ); ?>"><?php echo esc_html( get_the_title( $l ) ); ?></a></h3>
				<p><?php echo esc_html( ( $maker ? get_the_title( $maker ) : '' ) . ( $dur ? ' · ' . wynd_duration_label( $dur ) : '' ) ); ?></p>
			</div>
			<div class="wynd-sched__cta">
				<strong><?php echo esc_html( wynd_price_label( $l ) ); ?></strong>
				<span class="<?php echo $s['left'] <= 2 ? 'is-low' : ''; ?>"><?php echo $s['left'] < 1 ? esc_html__( 'Full', 'wyndwares-core' ) : esc_html( sprintf( /* translators: %d seats */ _n( '%d seat left', '%d seats left', $s['left'], 'wyndwares-core' ), $s['left'] ) ); ?></span>
				<a class="wynd-btn wynd-btn--small" href="<?php echo esc_url( get_permalink( $l ) . '#request' ); ?>"><?php esc_html_e( 'Book', 'wyndwares-core' ); ?></a>
			</div>
		</li>
		<?php
	}
	echo '</ol>';
	return ob_get_clean();
}
add_shortcode( 'wynd_workshops', 'wynd_workshops_shortcode' );
