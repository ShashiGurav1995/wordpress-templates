<?php
/**
 * [wynd_dashboard] — the single front-end home for buyers and makers.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tabs available to the current user.
 *
 * @return array<string,string>
 */
function wynd_dashboard_tabs() {
	$uid   = get_current_user_id();
	$maker = wynd_maker_id_for_user( $uid );
	$tabs  = array();
	if ( $maker ) {
		$tabs['overview'] = __( 'Overview', 'wyndwares-core' );
		$tabs['requests'] = __( 'Requests', 'wyndwares-core' );
		$tabs['listings'] = __( 'Listings', 'wyndwares-core' );
	}
	$tabs['orders']   = $maker ? __( 'My purchases', 'wyndwares-core' ) : __( 'Orders & bookings', 'wyndwares-core' );
	$tabs['messages'] = __( 'Messages', 'wyndwares-core' );
	if ( $maker ) {
		$tabs['profile'] = __( 'Shop profile', 'wyndwares-core' );
		$tabs['reviews'] = __( 'Reviews', 'wyndwares-core' );
	}
	$tabs['saved']   = __( 'Saved', 'wyndwares-core' );
	$tabs['account'] = __( 'Account', 'wyndwares-core' );
	if ( ! $maker ) {
		$tabs['sell'] = __( 'Sell on the lane', 'wyndwares-core' );
	}
	return $tabs;
}

/**
 * Status pill.
 *
 * @param string $status Order status.
 * @return string
 */
function wynd_status_pill( $status ) {
	$labels = wynd_order_statuses();
	return '<span class="wynd-pill wynd-pill--' . esc_attr( $status ) . '">' . esc_html( isset( $labels[ $status ] ) ? $labels[ $status ] : $status ) . '</span>';
}

/**
 * The shortcode.
 *
 * @return string
 */
function wynd_dashboard_shortcode() {
	if ( ! is_user_logged_in() ) {
		return '<div class="wynd-card wynd-auth"><h2>' . esc_html__( 'Sign in to see your dashboard', 'wyndwares-core' ) . '</h2><p>' . esc_html__( 'Track orders and workshop bookings, message makers and manage your shop.', 'wyndwares-core' ) . '</p><p class="wynd-btn-row"><a class="wynd-btn" href="' . esc_url( wynd_login_url( wynd_dashboard_url() ) ) . '">' . esc_html__( 'Sign in', 'wyndwares-core' ) . '</a> <a class="wynd-btn wynd-btn--ghost" href="' . esc_url( wynd_page_url( 'join' ) ) . '">' . esc_html__( 'Create an account', 'wyndwares-core' ) . '</a></p></div>';
	}
	$tabs = wynd_dashboard_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'listing-edit' !== $tab && ! isset( $tabs[ $tab ] ) ) {
		$tab = (string) key( $tabs );
	}
	$uid     = get_current_user_id();
	$unread  = wynd_unread_total( $uid );
	$pending = wynd_maker_id_for_user( $uid ) ? count( wynd_user_orders( $uid, 'maker', array( 'requested' ) ) ) : 0;

	ob_start();
	?>
	<div class="wynd-dash">
		<nav class="wynd-dash__nav" aria-label="<?php esc_attr_e( 'Dashboard', 'wyndwares-core' ); ?>">
			<ul>
				<?php foreach ( $tabs as $k => $label ) : ?>
					<?php
					$current = $k === $tab || ( 'listing-edit' === $tab && 'listings' === $k );
					$badge   = 'messages' === $k ? $unread : ( 'requests' === $k ? $pending : 0 );
					?>
					<li><a href="<?php echo esc_url( wynd_dashboard_url( $k ) ); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?><?php if ( $badge ) : ?> <span class="wynd-badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?></a></li>
				<?php endforeach; ?>
				<li class="wynd-dash__out"><a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Sign out', 'wyndwares-core' ); ?></a></li>
			</ul>
		</nav>
		<div class="wynd-dash__main">
			<?php
			echo wynd_flash_render(); // phpcs:ignore WordPress.Security.EscapeOutput
			$fn = 'wynd_dash_' . str_replace( '-', '_', $tab );
			if ( function_exists( $fn ) ) {
				call_user_func( $fn );
			}
			?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'wynd_dashboard', 'wynd_dashboard_shortcode' );

/**
 * Maker overview.
 */
function wynd_dash_overview() {
	$uid   = get_current_user_id();
	$maker = wynd_maker_id_for_user( $uid );
	$st    = get_post_status( $maker );
	$live  = count(
		get_posts(
			array(
				'post_type'      => 'wynd_listing',
				'author'         => $uid,
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		)
	);
	$open  = wynd_user_orders( $uid, 'maker', array( 'requested', 'accepted', 'ready' ) );
	$earn  = wynd_maker_earnings( $uid );
	$avg   = (float) get_post_meta( $maker, '_wynd_rating_avg', true );
	$cnt   = (int) get_post_meta( $maker, '_wynd_rating_count', true );
	?>
	<header class="wynd-dash__head">
		<h2><?php /* translators: %s: shop */ echo esc_html( sprintf( __( 'Hello, %s', 'wyndwares-core' ), get_the_title( $maker ) ) ); ?></h2>
		<p><a class="wynd-btn wynd-btn--small" href="<?php echo esc_url( wynd_dashboard_url( 'listing-edit' ) ); ?>"><?php esc_html_e( '+ New listing', 'wyndwares-core' ); ?></a> <?php if ( 'publish' === $st ) : ?><a class="wynd-btn wynd-btn--ghost wynd-btn--small" href="<?php echo esc_url( get_permalink( $maker ) ); ?>"><?php esc_html_e( 'View my shop', 'wyndwares-core' ); ?></a><?php endif; ?></p>
	</header>

	<?php if ( 'pending' === $st ) : ?>
		<div class="wynd-notice wynd-notice--info"><?php esc_html_e( 'Your shop is waiting for approval. You can complete your profile and draft listings now — they go live once you’re approved.', 'wyndwares-core' ); ?></div>
	<?php elseif ( 'draft' === $st && get_post_meta( $maker, '_wynd_rejected', true ) ) : ?>
		<div class="wynd-notice wynd-notice--error"><?php echo esc_html( get_post_meta( $maker, '_wynd_rejected', true ) ); ?></div>
	<?php elseif ( ! wynd_is_verified( $maker ) ) : ?>
		<div class="wynd-notice wynd-notice--info"><?php esc_html_e( 'Tip: verified makers get a badge and publish without waiting. We verify after a short studio visit or video call — reply to your approval email to book one.', 'wyndwares-core' ); ?></div>
	<?php endif; ?>

	<div class="wynd-stats">
		<div class="wynd-stat"><span><?php esc_html_e( 'Live listings', 'wyndwares-core' ); ?></span><strong><?php echo esc_html( $live ); ?></strong></div>
		<div class="wynd-stat"><span><?php esc_html_e( 'Open requests', 'wyndwares-core' ); ?></span><strong><?php echo esc_html( count( $open ) ); ?></strong></div>
		<div class="wynd-stat"><span><?php esc_html_e( 'Rating', 'wyndwares-core' ); ?></span><strong><?php echo $cnt ? esc_html( number_format_i18n( $avg, 1 ) ) . ' <small>(' . esc_html( $cnt ) . ')</small>' : '—'; ?></strong></div>
		<div class="wynd-stat"><span><?php esc_html_e( 'Sales this month', 'wyndwares-core' ); ?></span><strong><?php echo esc_html( wynd_money( $earn['month'] ) ); ?></strong></div>
		<div class="wynd-stat"><span><?php esc_html_e( 'All-time sales', 'wyndwares-core' ); ?></span><strong><?php echo esc_html( wynd_money( $earn['gross'] ) ); ?></strong><small><?php /* translators: %s: fees */ echo esc_html( sprintf( __( 'Marketplace fees: %s', 'wyndwares-core' ), wynd_money( $earn['fees'] ) ) ); ?></small></div>
	</div>

	<h3><?php esc_html_e( 'Needs your attention', 'wyndwares-core' ); ?></h3>
	<?php
	$todo = wynd_user_orders( $uid, 'maker', array( 'requested' ), 5 );
	if ( ! $todo ) {
		echo '<p class="wynd-empty">' . esc_html__( 'All caught up — no requests waiting.', 'wyndwares-core' ) . '</p>';
	}
	foreach ( $todo as $oid ) {
		wynd_order_card( $oid, 'maker' );
	}

	$workshops = get_posts(
		array(
			'post_type'      => 'wynd_listing',
			'author'         => $uid,
			'posts_per_page' => -1,
			'meta_key'       => '_wynd_kind', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => 'workshop', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $workshops ) :
		?>
		<h3><?php esc_html_e( 'Upcoming workshop sessions', 'wyndwares-core' ); ?></h3>
		<table class="wynd-table">
			<thead><tr><th><?php esc_html_e( 'Workshop', 'wyndwares-core' ); ?></th><th><?php esc_html_e( 'When', 'wyndwares-core' ); ?></th><th><?php esc_html_e( 'Booked', 'wyndwares-core' ); ?></th></tr></thead>
			<tbody>
			<?php
			foreach ( $workshops as $w ) {
				foreach ( array_slice( wynd_listing_sessions( $w->ID ), 0, 3 ) as $s ) {
					echo '<tr><td>' . esc_html( get_the_title( $w ) ) . '</td><td>' . esc_html( wynd_session_label( $s['start'] ) ) . '</td><td>' . esc_html( ( $s['seats'] - $s['left'] ) . ' / ' . $s['seats'] ) . '</td></tr>';
				}
			}
			?>
			</tbody>
		</table>
		<?php
	endif;
}

/**
 * One order card with actions for buyer or maker.
 *
 * @param int    $oid Order.
 * @param string $as  buyer|maker.
 */
function wynd_order_card( $oid, $as ) {
	$o     = wynd_order_data( $oid );
	$other = 'maker' === $as ? get_userdata( $o['buyer'] ) : null;
	$shop  = $o['maker'] ? get_the_title( $o['maker'] ) : '';
	$thumb = $o['listing'] ? get_the_post_thumbnail( $o['listing'], 'thumbnail', array( 'alt' => '' ) ) : '';
	$hl    = isset( $_GET['order'] ) && (int) $_GET['order'] === $oid; // phpcs:ignore WordPress.Security.NonceVerification
	$thread = wynd_thread_for( $o['buyer'], $o['maker_user'], 0, false );
	?>
	<article class="wynd-order<?php echo $hl ? ' is-highlight' : ''; ?>" id="order-<?php echo esc_attr( $oid ); ?>">
		<div class="wynd-order__thumb"><?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<div class="wynd-order__body">
			<header>
				<span class="wynd-order__ref"><?php echo esc_html( $o['ref'] ); ?></span>
				<?php echo wynd_status_pill( $o['status'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="wynd-order__date"><?php echo esc_html( wynd_ago( $o['date'] ) ); ?></span>
			</header>
			<h4><?php if ( $o['listing'] && get_post_status( $o['listing'] ) ) : ?><a href="<?php echo esc_url( get_permalink( $o['listing'] ) ); ?>"><?php echo esc_html( $o['title'] ); ?></a><?php else : echo esc_html( $o['title'] ); endif; ?></h4>
			<ul class="wynd-order__facts">
				<li><?php echo esc_html( 'maker' === $as ? ( $other ? $other->display_name : '' ) : $shop ); ?></li>
				<li><?php echo 'workshop' === $o['kind'] ? esc_html( sprintf( /* translators: %d seats */ _n( '%d seat', '%d seats', $o['qty'], 'wyndwares-core' ), $o['qty'] ) . ' · ' . wynd_session_label( $o['session'] ) ) : esc_html( '× ' . $o['qty'] . ( $o['fulfil'] ? ' · ' . wynd_fulfilment_short()[ $o['fulfil'] ] : '' ) ); ?></li>
				<li><strong><?php echo esc_html( wynd_money( $o['total'] ) ); ?></strong><?php echo $o['estimate'] ? ' <small>' . esc_html__( '(estimate)', 'wyndwares-core' ) . '</small>' : ''; ?></li>
			</ul>
			<?php if ( $o['note'] ) : ?>
				<p class="wynd-order__note">“<?php echo esc_html( $o['note'] ); ?>”</p>
			<?php endif; ?>
			<?php if ( 'maker' === $as && $o['address'] && in_array( $o['status'], array( 'accepted', 'ready' ), true ) ) : ?>
				<p class="wynd-order__addr"><strong><?php esc_html_e( 'Deliver to:', 'wyndwares-core' ); ?></strong> <?php echo esc_html( $o['address'] ); ?></p>
			<?php endif; ?>
			<?php if ( 'buyer' === $as && in_array( $o['status'], array( 'accepted', 'ready' ), true ) ) : ?>
				<?php $pay = (string) get_post_meta( $o['maker'], '_wynd_payment', true ); ?>
				<?php $pick = (string) get_post_meta( $o['maker'], '_wynd_pickup', true ); ?>
				<div class="wynd-order__info">
					<?php if ( $pay ) : ?><p><strong><?php esc_html_e( 'How to pay:', 'wyndwares-core' ); ?></strong> <?php echo esc_html( $pay ); ?></p><?php endif; ?>
					<?php if ( $pick && 'pickup' === $o['fulfil'] ) : ?><p><strong><?php esc_html_e( 'Collection:', 'wyndwares-core' ); ?></strong> <?php echo esc_html( $pick ); ?></p><?php endif; ?>
					<?php if ( 'workshop' === $o['kind'] && $o['listing'] ) : ?><p><strong><?php esc_html_e( 'Where:', 'wyndwares-core' ); ?></strong> <?php echo esc_html( (string) get_post_meta( $o['listing'], '_wynd_venue', true ) ); ?></p><?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="wynd-order__actions">
				<?php
				$form = static function ( $to, $label, $class = 'wynd-btn wynd-btn--small', $extra = '' ) use ( $oid ) {
					echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="wynd-inline-form">';
					echo '<input type="hidden" name="action" value="wynd_order_status"><input type="hidden" name="order_id" value="' . esc_attr( $oid ) . '"><input type="hidden" name="to" value="' . esc_attr( $to ) . '">';
					wp_nonce_field( 'wynd_order_' . $oid );
					echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput
					echo '<button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
				};
				if ( 'maker' === $as ) {
					if ( 'requested' === $o['status'] ) {
						$extra = '';
						if ( $o['estimate'] ) {
							$extra .= '<label class="wynd-inline-field">' . esc_html__( 'Your quote', 'wyndwares-core' ) . ' <input type="number" step="0.01" min="0" name="quote" value="' . esc_attr( $o['total'] ) . '"></label>';
						}
						$extra .= '<input type="text" name="note" class="wynd-inline-note" placeholder="' . esc_attr__( 'Optional note to the buyer', 'wyndwares-core' ) . '">';
						$form( 'accepted', __( 'Accept', 'wyndwares-core' ), 'wynd-btn wynd-btn--small', $extra );
						$form( 'declined', __( 'Decline', 'wyndwares-core' ), 'wynd-btn wynd-btn--ghost wynd-btn--small', '<input type="hidden" name="note" value="">' );
					} elseif ( 'accepted' === $o['status'] ) {
						$form( 'ready', 'workshop' === $o['kind'] ? __( 'Confirm session', 'wyndwares-core' ) : ( 'pickup' === $o['fulfil'] ? __( 'Ready to collect', 'wyndwares-core' ) : __( 'Mark sent', 'wyndwares-core' ) ) );
						$form( 'completed', __( 'Mark completed', 'wyndwares-core' ), 'wynd-btn wynd-btn--ghost wynd-btn--small' );
					} elseif ( 'ready' === $o['status'] ) {
						$form( 'completed', __( 'Mark completed', 'wyndwares-core' ) );
					}
				} else {
					if ( in_array( $o['status'], array( 'requested', 'accepted' ), true ) ) {
						$form( 'cancelled', __( 'Cancel', 'wyndwares-core' ), 'wynd-btn wynd-btn--ghost wynd-btn--small' );
					}
					if ( 'ready' === $o['status'] ) {
						$form( 'completed', 'workshop' === $o['kind'] ? __( 'I attended', 'wyndwares-core' ) : __( 'I’ve received it', 'wyndwares-core' ) );
					}
				}
				if ( $thread ) {
					echo '<a class="wynd-link" href="' . esc_url( wynd_dashboard_url( 'messages', array( 'thread' => $thread ) ) ) . '">' . esc_html__( 'Message', 'wyndwares-core' ) . '</a>';
				}
				?>
			</div>

			<?php if ( 'buyer' === $as && 'completed' === $o['status'] && ! $o['reviewed'] && $o['listing'] ) : ?>
				<form class="wynd-review-form wynd-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="wynd_review"><input type="hidden" name="order_id" value="<?php echo esc_attr( $oid ); ?>">
					<?php wp_nonce_field( 'wynd_review_' . $oid ); ?>
					<fieldset class="wynd-star-input">
						<legend><?php esc_html_e( 'How was it?', 'wyndwares-core' ); ?></legend>
						<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
							<input type="radio" id="r<?php echo esc_attr( $oid . '-' . $i ); ?>" name="rating" value="<?php echo esc_attr( $i ); ?>" <?php checked( 5, $i ); ?>><label for="r<?php echo esc_attr( $oid . '-' . $i ); ?>" title="<?php /* translators: %d: stars */ echo esc_attr( sprintf( _n( '%d star', '%d stars', $i, 'wyndwares-core' ), $i ) ); ?>">★</label>
						<?php endfor; ?>
					</fieldset>
					<p class="wynd-field"><label for="rv<?php echo esc_attr( $oid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Your review', 'wyndwares-core' ); ?></label><textarea id="rv<?php echo esc_attr( $oid ); ?>" name="review" rows="3" placeholder="<?php esc_attr_e( 'What did you love? How was the maker to deal with?', 'wyndwares-core' ); ?>" required></textarea></p>
					<p><button class="wynd-btn wynd-btn--small"><?php esc_html_e( 'Post review', 'wyndwares-core' ); ?></button></p>
				</form>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * Maker: incoming requests.
 */
function wynd_dash_requests() {
	$uid  = get_current_user_id();
	$view = isset( $_GET['view'] ) && 'past' === $_GET['view'] ? 'past' : 'open'; // phpcs:ignore WordPress.Security.NonceVerification
	$ids  = wynd_user_orders( $uid, 'maker', 'past' === $view ? array( 'completed', 'declined', 'cancelled' ) : array( 'requested', 'accepted', 'ready' ) );
	?>
	<header class="wynd-dash__head">
		<h2><?php esc_html_e( 'Requests & bookings', 'wyndwares-core' ); ?></h2>
		<p class="wynd-seg">
			<a href="<?php echo esc_url( wynd_dashboard_url( 'requests' ) ); ?>"<?php echo 'open' === $view ? ' aria-current="true"' : ''; ?>><?php esc_html_e( 'Open', 'wyndwares-core' ); ?></a>
			<a href="<?php echo esc_url( wynd_dashboard_url( 'requests', array( 'view' => 'past' ) ) ); ?>"<?php echo 'past' === $view ? ' aria-current="true"' : ''; ?>><?php esc_html_e( 'Past', 'wyndwares-core' ); ?></a>
		</p>
	</header>
	<p class="wynd-small"><?php esc_html_e( 'Reply to new requests within 48 hours. Buyers can’t pay or plan until you do.', 'wyndwares-core' ); ?></p>
	<?php
	if ( ! $ids ) {
		echo '<p class="wynd-empty">' . esc_html__( 'Nothing here yet.', 'wyndwares-core' ) . '</p>';
	}
	foreach ( $ids as $id ) {
		wynd_order_card( $id, 'maker' );
	}
}

/**
 * Buyer: orders and bookings.
 */
function wynd_dash_orders() {
	$ids = wynd_user_orders( get_current_user_id(), 'buyer' );
	?>
	<header class="wynd-dash__head"><h2><?php esc_html_e( 'Your orders & bookings', 'wyndwares-core' ); ?></h2></header>
	<?php
	if ( ! $ids ) {
		echo '<div class="wynd-empty"><p>' . esc_html__( 'No orders yet.', 'wyndwares-core' ) . '</p><p><a class="wynd-btn" href="' . esc_url( wynd_browse_url() ) . '">' . esc_html__( 'Find something handmade', 'wyndwares-core' ) . '</a></p></div>';
	}
	foreach ( $ids as $id ) {
		wynd_order_card( $id, 'buyer' );
	}
}

/**
 * Maker: own listings.
 */
function wynd_dash_listings() {
	$uid = get_current_user_id();
	$ids = get_posts(
		array(
			'post_type'      => 'wynd_listing',
			'author'         => $uid,
			'post_status'    => array( 'publish', 'pending', 'draft' ),
			'posts_per_page' => 200,
			'orderby'        => 'modified',
		)
	);
	?>
	<header class="wynd-dash__head">
		<h2><?php esc_html_e( 'Your listings', 'wyndwares-core' ); ?></h2>
		<p><a class="wynd-btn wynd-btn--small" href="<?php echo esc_url( wynd_dashboard_url( 'listing-edit' ) ); ?>"><?php esc_html_e( '+ New listing', 'wyndwares-core' ); ?></a></p>
	</header>
	<?php if ( ! $ids ) : ?>
		<div class="wynd-empty"><p><?php esc_html_e( 'You haven’t listed anything yet. Start with your best-selling piece — three good photos and an honest description is all it takes.', 'wyndwares-core' ); ?></p></div>
	<?php endif; ?>
	<ul class="wynd-mylist">
		<?php
		foreach ( $ids as $p ) :
			$st  = $p->post_status;
			$rej = get_post_meta( $p->ID, '_wynd_rejected', true );
			if ( 'publish' === $st ) {
				$pill = array( 'completed', __( 'Live', 'wyndwares-core' ) );
			} elseif ( 'pending' === $st ) {
				$pill = array( 'requested', __( 'In review', 'wyndwares-core' ) );
			} elseif ( get_post_meta( $p->ID, '_wynd_paused', true ) ) {
				$pill = array( 'cancelled', __( 'Paused', 'wyndwares-core' ) );
			} elseif ( $rej ) {
				$pill = array( 'declined', __( 'Needs changes', 'wyndwares-core' ) );
			} else {
				$pill = array( 'cancelled', __( 'Draft', 'wyndwares-core' ) );
			}
			$d = wynd_listing_data( $p->ID );
			?>
			<li class="wynd-mylist__item">
				<div class="wynd-mylist__thumb"><?php echo get_the_post_thumbnail( $p->ID, 'thumbnail', array( 'alt' => '' ) ); ?></div>
				<div class="wynd-mylist__body">
					<strong><?php echo esc_html( get_the_title( $p ) ); ?></strong>
					<span class="wynd-pill wynd-pill--<?php echo esc_attr( $pill[0] ); ?>"><?php echo esc_html( $pill[1] ); ?></span>
					<small><?php echo esc_html( wynd_kinds()[ $d['kind'] ] . ' · ' . wp_strip_all_tags( wynd_price_label( $p->ID ) ) . ( 'product' === $d['kind'] && null !== $d['stock'] ? ' · ' . sprintf( /* translators: %d stock */ __( '%d in stock', 'wyndwares-core' ), $d['stock'] ) : '' ) ); ?></small>
					<?php if ( $rej && 'publish' !== $st ) : ?><small class="wynd-error-text"><?php echo esc_html( $rej ); ?></small><?php endif; ?>
				</div>
				<div class="wynd-mylist__actions">
					<a class="wynd-link" href="<?php echo esc_url( wynd_dashboard_url( 'listing-edit', array( 'id' => $p->ID ) ) ); ?>"><?php esc_html_e( 'Edit', 'wyndwares-core' ); ?></a>
					<?php if ( 'publish' === $st ) : ?>
						<a class="wynd-link" href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php esc_html_e( 'View', 'wyndwares-core' ); ?></a>
					<?php endif; ?>
					<?php
					$act = static function ( $do, $label, $confirm = '' ) use ( $p ) {
						echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="wynd-inline-form"' . ( $confirm ? ' data-wynd-confirm="' . esc_attr( $confirm ) . '"' : '' ) . '>';
						echo '<input type="hidden" name="action" value="wynd_listing_action"><input type="hidden" name="listing_id" value="' . esc_attr( $p->ID ) . '"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
						wp_nonce_field( 'wynd_listing_action' );
						echo '<button class="wynd-link">' . esc_html( $label ) . '</button></form>';
					};
					if ( 'publish' === $st ) {
						$act( 'pause', __( 'Pause', 'wyndwares-core' ) );
					} elseif ( 'draft' === $st ) {
						$act( 'resume', get_post_meta( $p->ID, '_wynd_paused', true ) ? __( 'Resume', 'wyndwares-core' ) : __( 'Submit', 'wyndwares-core' ) );
					}
					$act( 'delete', __( 'Delete', 'wyndwares-core' ), __( 'Delete this listing? This can’t be undone.', 'wyndwares-core' ) );
					?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/**
 * Maker: create / edit listing.
 */
function wynd_dash_listing_edit() {
	$uid   = get_current_user_id();
	$maker = wynd_maker_id_for_user( $uid );
	if ( ! $maker ) {
		wynd_dash_sell();
		return;
	}
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $id && ( 'wynd_listing' !== get_post_type( $id ) || (int) get_post_field( 'post_author', $id ) !== $uid ) ) {
		$id = 0;
	}
	$d      = $id ? wynd_listing_data( $id ) : array_merge(
		array(
			'kind'         => 'product',
			'price'        => '',
			'price_from'   => false,
			'stock'        => 1,
			'lead_days'    => 0,
			'fulfil'       => array( 'pickup' ),
			'delivery_fee' => 3,
			'post_fee'     => 4.5,
			'materials'    => '',
			'dimensions'   => '',
			'care'         => '',
			'duration'     => 120,
			'venue'        => '',
			'gallery'      => array(),
		)
	);
	$craft  = $id ? wynd_post_craft( $id ) : wynd_post_craft( $maker );
	$photos = array_filter( array_merge( array( $id ? (int) get_post_thumbnail_id( $id ) : 0 ), $d['gallery'] ) );
	?>
	<header class="wynd-dash__head"><h2><?php echo $id ? esc_html__( 'Edit listing', 'wyndwares-core' ) : esc_html__( 'New listing', 'wyndwares-core' ); ?></h2></header>
	<form class="wynd-form wynd-editor" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-wynd-editor>
		<input type="hidden" name="action" value="wynd_save_listing">
		<input type="hidden" name="listing_id" value="<?php echo esc_attr( $id ); ?>">
		<?php wp_nonce_field( 'wynd_save_listing' ); ?>

		<fieldset class="wynd-kind-pick">
			<legend><?php esc_html_e( 'What are you listing?', 'wyndwares-core' ); ?></legend>
			<?php
			$help = array(
				'product'  => __( 'Finished pieces in stock', 'wyndwares-core' ),
				'custom'   => __( 'Commissions — buyers send a brief, you quote', 'wyndwares-core' ),
				'workshop' => __( 'Classes with dates and seats', 'wyndwares-core' ),
			);
			foreach ( wynd_kinds() as $k => $l ) :
				?>
				<label class="wynd-role"><input type="radio" name="kind" value="<?php echo esc_attr( $k ); ?>" <?php checked( $d['kind'], $k ); ?>><span><strong><?php echo esc_html( $l ); ?></strong><small><?php echo esc_html( $help[ $k ] ); ?></small></span></label>
			<?php endforeach; ?>
		</fieldset>

		<p class="wynd-field"><label for="wl-title"><?php esc_html_e( 'Title', 'wyndwares-core' ); ?></label><input id="wl-title" name="title" type="text" required maxlength="90" value="<?php echo esc_attr( $id ? get_the_title( $id ) : '' ); ?>" placeholder="<?php esc_attr_e( 'e.g. Speckled stoneware mug, 350 ml', 'wyndwares-core' ); ?>"></p>
		<p class="wynd-field"><label for="wl-desc"><?php esc_html_e( 'Description', 'wyndwares-core' ); ?></label><textarea id="wl-desc" name="description" rows="7" required placeholder="<?php esc_attr_e( 'How you make it, what it’s like to use, what makes each one different.', 'wyndwares-core' ); ?>"><?php echo esc_textarea( $id ? get_post_field( 'post_content', $id ) : '' ); ?></textarea></p>

		<div class="wynd-field-row">
			<p class="wynd-field"><label for="wl-craft"><?php esc_html_e( 'Craft', 'wyndwares-core' ); ?></label><select id="wl-craft" name="craft"><?php echo wynd_term_options( 'wynd_craft', $craft ? $craft->slug : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></select></p>
			<p class="wynd-field"><label for="wl-price"><?php esc_html_e( 'Price', 'wyndwares-core' ); ?> (<?php echo esc_html( wynd_opt( 'currency' ) ); ?>)</label><input id="wl-price" name="price" type="number" min="0" step="0.01" required value="<?php echo esc_attr( $d['price'] ); ?>"></p>
			<p class="wynd-field" data-show-kind="product"><label for="wl-stock"><?php esc_html_e( 'In stock', 'wyndwares-core' ); ?></label><input id="wl-stock" name="stock" type="number" min="0" value="<?php echo esc_attr( null === $d['stock'] ? '' : $d['stock'] ); ?>"><small><?php esc_html_e( 'Leave empty if you make to demand.', 'wyndwares-core' ); ?></small></p>
			<p class="wynd-field" data-show-kind="custom"><label for="wl-lead"><?php esc_html_e( 'Typical lead time (days)', 'wyndwares-core' ); ?></label><input id="wl-lead" name="lead_days" type="number" min="0" value="<?php echo esc_attr( $d['lead_days'] ); ?>"></p>
		</div>
		<p class="wynd-check" data-show-kind="product"><label><input type="checkbox" name="price_from" value="1" <?php checked( $d['price_from'] ); ?>> <?php esc_html_e( 'Show as “From” price (sizes or options vary)', 'wyndwares-core' ); ?></label></p>

		<fieldset class="wynd-fieldset" data-hide-kind="workshop">
			<legend><?php esc_html_e( 'How buyers can get it', 'wyndwares-core' ); ?></legend>
			<?php foreach ( wynd_fulfilment_options() as $k => $l ) : ?>
				<label class="wynd-check"><input type="checkbox" name="fulfil[]" value="<?php echo esc_attr( $k ); ?>" <?php checked( in_array( $k, $d['fulfil'], true ) ); ?>> <?php echo esc_html( $l ); ?></label>
			<?php endforeach; ?>
			<div class="wynd-field-row">
				<p class="wynd-field"><label for="wl-dfee"><?php esc_html_e( 'Local delivery fee', 'wyndwares-core' ); ?></label><input id="wl-dfee" name="delivery_fee" type="number" min="0" step="0.01" value="<?php echo esc_attr( $d['delivery_fee'] ); ?>"></p>
				<p class="wynd-field"><label for="wl-pfee"><?php esc_html_e( 'Postage', 'wyndwares-core' ); ?></label><input id="wl-pfee" name="post_fee" type="number" min="0" step="0.01" value="<?php echo esc_attr( $d['post_fee'] ); ?>"></p>
			</div>
		</fieldset>

		<fieldset class="wynd-fieldset" data-show-kind="workshop">
			<legend><?php esc_html_e( 'Workshop details', 'wyndwares-core' ); ?></legend>
			<div class="wynd-field-row">
				<p class="wynd-field"><label for="wl-dur"><?php esc_html_e( 'Length (minutes)', 'wyndwares-core' ); ?></label><input id="wl-dur" name="duration" type="number" min="15" step="15" value="<?php echo esc_attr( $d['duration'] ); ?>"></p>
				<p class="wynd-field"><label for="wl-venue"><?php esc_html_e( 'Where', 'wyndwares-core' ); ?></label><input id="wl-venue" name="venue" type="text" value="<?php echo esc_attr( $d['venue'] ); ?>" placeholder="<?php esc_attr_e( 'Studio address or venue', 'wyndwares-core' ); ?>"></p>
			</div>
			<p class="wynd-field"><label for="wl-sessions"><?php esc_html_e( 'Dates — one per line: YYYY-MM-DD HH:MM | seats', 'wyndwares-core' ); ?></label><textarea id="wl-sessions" name="sessions" rows="4" placeholder="<?php echo esc_attr( wp_date( 'Y-m-d', strtotime( '+10 days' ) ) . ' 10:00 | 6' ); ?>"><?php echo esc_textarea( $id ? wynd_sessions_text( $id ) : '' ); ?></textarea></p>
		</fieldset>

		<div class="wynd-field-row">
			<p class="wynd-field"><label for="wl-mat"><?php esc_html_e( 'Materials', 'wyndwares-core' ); ?></label><input id="wl-mat" name="materials" type="text" value="<?php echo esc_attr( $d['materials'] ); ?>"></p>
			<p class="wynd-field" data-hide-kind="workshop"><label for="wl-dim"><?php esc_html_e( 'Size', 'wyndwares-core' ); ?></label><input id="wl-dim" name="dimensions" type="text" value="<?php echo esc_attr( $d['dimensions'] ); ?>"></p>
		</div>
		<p class="wynd-field"><label for="wl-care"><?php esc_html_e( 'Care / what to bring', 'wyndwares-core' ); ?></label><textarea id="wl-care" name="care" rows="2"><?php echo esc_textarea( $d['care'] ); ?></textarea></p>

		<fieldset class="wynd-fieldset">
			<legend><?php esc_html_e( 'Photos', 'wyndwares-core' ); ?></legend>
			<?php if ( $photos ) : ?>
				<ul class="wynd-photos">
					<?php foreach ( $photos as $i => $att ) : ?>
						<li><?php echo wp_get_attachment_image( $att, 'thumbnail' ); ?><label class="wynd-check"><input type="checkbox" name="remove_photo[]" value="<?php echo esc_attr( $att ); ?>"> <?php esc_html_e( 'Remove', 'wyndwares-core' ); ?></label><?php echo 0 === $i ? '<small>' . esc_html__( 'Cover', 'wyndwares-core' ) . '</small>' : ''; ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<p class="wynd-field"><label for="wl-photos"><?php esc_html_e( 'Add photos (JPG, PNG or WebP, up to 6)', 'wyndwares-core' ); ?></label><input id="wl-photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-wynd-preview></p>
			<div class="wynd-preview" data-wynd-preview-out></div>
			<p class="wynd-small"><?php esc_html_e( 'Natural light, a plain background, and one photo showing scale (in a hand, on a table) work best. Photos must be of your own work.', 'wyndwares-core' ); ?></p>
		</fieldset>

		<p class="wynd-btn-row">
			<button class="wynd-btn" type="submit" name="submit_listing" value="1"><?php echo ( 'publish' === wynd_submit_status( $maker ) ) ? esc_html__( 'Publish', 'wyndwares-core' ) : esc_html__( 'Submit for review', 'wyndwares-core' ); ?></button>
			<button class="wynd-btn wynd-btn--ghost" type="submit" name="save_draft" value="1" formnovalidate><?php esc_html_e( 'Save draft', 'wyndwares-core' ); ?></button>
			<a class="wynd-link" href="<?php echo esc_url( wynd_dashboard_url( 'listings' ) ); ?>"><?php esc_html_e( 'Cancel', 'wyndwares-core' ); ?></a>
		</p>
	</form>
	<?php
}

/**
 * Messages: thread list + open thread.
 */
function wynd_dash_messages() {
	$uid     = get_current_user_id();
	$threads = wynd_user_threads( $uid );
	$open    = isset( $_GET['thread'] ) ? absint( $_GET['thread'] ) : ( $threads ? $threads[0] : 0 ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( $open && ( 'wynd_thread' !== get_post_type( $open ) || ! wynd_thread_member( $open, $uid ) ) ) {
		$open = 0;
	}
	?>
	<header class="wynd-dash__head"><h2><?php esc_html_e( 'Messages', 'wyndwares-core' ); ?></h2></header>
	<?php if ( ! $threads && ! $open ) : ?>
		<div class="wynd-empty"><p><?php esc_html_e( 'No conversations yet. Use “Ask the maker” on any listing to start one.', 'wyndwares-core' ); ?></p></div>
		<?php
		return;
	endif;
	?>
	<div class="wynd-inbox<?php echo $open ? ' has-open' : ''; ?>">
		<ul class="wynd-inbox__list">
			<?php
			foreach ( $threads as $t ) :
				$other  = wynd_thread_other( $t, $uid );
				$name   = wynd_thread_name( $t, $other );
				$msgs   = get_comments(
					array(
						'post_id' => $t,
						'type'    => 'wynd_message',
						'number'  => 1,
						'orderby' => 'comment_ID',
						'order'   => 'DESC',
					)
				);
				$unread = wynd_thread_unread( $t, $uid );
				?>
				<li><a href="<?php echo esc_url( wynd_dashboard_url( 'messages', array( 'thread' => $t ) ) ); ?>"<?php echo $t === $open ? ' aria-current="true"' : ''; ?> class="<?php echo $unread ? 'is-unread' : ''; ?>">
					<span class="wynd-avatar wynd-avatar--small wynd-avatar--initials" style="--hue:<?php echo esc_attr( absint( crc32( $name ) ) % 360 ); ?>" aria-hidden="true"><?php echo esc_html( wynd_initials( $name ) ); ?></span>
					<span class="wynd-inbox__meta"><strong><?php echo esc_html( $name ); ?></strong><small><?php echo $msgs ? esc_html( wp_trim_words( $msgs[0]->comment_content, 9 ) ) : ''; ?></small></span>
					<?php if ( $unread ) : ?><span class="wynd-badge"><?php echo esc_html( $unread ); ?></span><?php endif; ?>
				</a></li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $open ) : ?>
			<?php
			update_user_meta( $uid, '_wynd_seen_' . $open, time() );
			$other   = wynd_thread_other( $open, $uid );
			$listing = (int) get_post_meta( $open, '_wynd_listing', true );
			?>
			<section class="wynd-thread" aria-label="<?php esc_attr_e( 'Conversation', 'wyndwares-core' ); ?>">
				<header class="wynd-thread__head">
					<a class="wynd-thread__back" href="<?php echo esc_url( wynd_dashboard_url( 'messages', array( 'thread' => 0 ) ) ); ?>">←</a>
					<strong><?php echo esc_html( wynd_thread_name( $open, $other ) ); ?></strong>
					<?php if ( $listing && 'publish' === get_post_status( $listing ) ) : ?>
						<a class="wynd-thread__about" href="<?php echo esc_url( get_permalink( $listing ) ); ?>"><?php echo esc_html( get_the_title( $listing ) ); ?></a>
					<?php endif; ?>
				</header>
				<ol class="wynd-thread__msgs">
					<?php
					$all = wynd_thread_messages( $open );
					foreach ( $all as $i => $m ) :
						$mine = (int) $m->user_id === $uid;
						$sys  = 0 === (int) $m->user_id;
						?>
						<li class="wynd-msg<?php echo $mine ? ' is-mine' : ''; ?><?php echo $sys ? ' is-system' : ''; ?>"<?php echo ( count( $all ) - 1 === $i ) ? ' id="latest"' : ''; ?>>
							<div class="wynd-msg__bubble"><?php echo wp_kses_post( wpautop( esc_html( $m->comment_content ) ) ); ?></div>
							<time datetime="<?php echo esc_attr( mysql2date( 'c', $m->comment_date_gmt ) ); ?>"><?php echo esc_html( wynd_ago( $m->comment_date_gmt ) ); ?></time>
						</li>
					<?php endforeach; ?>
				</ol>
				<form class="wynd-thread__reply wynd-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="wynd_message"><input type="hidden" name="thread_id" value="<?php echo esc_attr( $open ); ?>">
					<?php wp_nonce_field( 'wynd_message' ); ?>
					<label for="wynd-reply" class="screen-reader-text"><?php esc_html_e( 'Your reply', 'wyndwares-core' ); ?></label>
					<textarea id="wynd-reply" name="message" rows="3" required placeholder="<?php esc_attr_e( 'Write a reply…', 'wyndwares-core' ); ?>"></textarea>
					<button class="wynd-btn"><?php esc_html_e( 'Send', 'wyndwares-core' ); ?></button>
				</form>
				<p class="wynd-small"><?php esc_html_e( 'Keep payments and arrangements in this conversation — it protects you if anything goes wrong.', 'wyndwares-core' ); ?></p>
				<?php echo wynd_report_form( $open, 'thread' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</section>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Maker: shop profile.
 */
function wynd_dash_profile() {
	$uid   = get_current_user_id();
	$maker = wynd_maker_id_for_user( $uid );
	if ( ! $maker ) {
		wynd_dash_sell();
		return;
	}
	$mine = wp_get_object_terms( $maker, 'wynd_craft', array( 'fields' => 'slugs' ) );
	$area = wynd_post_area( $maker );
	$m    = static function ( $k ) use ( $maker ) {
		return (string) get_post_meta( $maker, $k, true );
	};
	?>
	<header class="wynd-dash__head">
		<h2><?php esc_html_e( 'Shop profile', 'wyndwares-core' ); ?></h2>
		<p><?php echo wynd_is_verified( $maker ) ? '<span class="wynd-tag wynd-tag--ok">' . esc_html__( 'Verified maker', 'wyndwares-core' ) . '</span>' : ''; ?> <?php echo 'publish' === get_post_status( $maker ) ? '<a class="wynd-link" href="' . esc_url( get_permalink( $maker ) ) . '">' . esc_html__( 'View public profile', 'wyndwares-core' ) . '</a>' : '<span class="wynd-pill wynd-pill--requested">' . esc_html__( 'Awaiting approval', 'wyndwares-core' ) . '</span>'; ?></p>
	</header>
	<form class="wynd-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="wynd_save_profile">
		<?php wp_nonce_field( 'wynd_save_profile' ); ?>
		<div class="wynd-field-row">
			<p class="wynd-field"><label for="wp-shop"><?php esc_html_e( 'Shop name', 'wyndwares-core' ); ?></label><input id="wp-shop" name="shop" type="text" required value="<?php echo esc_attr( get_the_title( $maker ) ); ?>"></p>
			<p class="wynd-field"><label for="wp-since"><?php esc_html_e( 'Making since', 'wyndwares-core' ); ?></label><input id="wp-since" name="since" type="number" min="1950" max="<?php echo esc_attr( gmdate( 'Y' ) ); ?>" value="<?php echo esc_attr( $m( '_wynd_since' ) ); ?>"></p>
		</div>
		<p class="wynd-field"><label for="wp-tag"><?php esc_html_e( 'One-line tagline', 'wyndwares-core' ); ?></label><input id="wp-tag" name="tagline" type="text" maxlength="110" value="<?php echo esc_attr( $m( '_wynd_tagline' ) ); ?>" placeholder="<?php esc_attr_e( 'Wood-fired stoneware from a garden studio on Mill Lane', 'wyndwares-core' ); ?>"></p>
		<p class="wynd-field"><label for="wp-bio"><?php esc_html_e( 'Your story', 'wyndwares-core' ); ?></label><textarea id="wp-bio" name="bio" rows="7"><?php echo esc_textarea( get_post_field( 'post_content', $maker ) ); ?></textarea></p>
		<fieldset class="wynd-fieldset"><legend><?php esc_html_e( 'Crafts', 'wyndwares-core' ); ?></legend>
			<div class="wynd-chips">
				<?php
				foreach ( get_terms(
					array(
						'taxonomy'   => 'wynd_craft',
						'hide_empty' => false,
					)
				) as $t ) :
					?>
					<label class="wynd-chip-check"><input type="checkbox" name="crafts[]" value="<?php echo esc_attr( $t->slug ); ?>" <?php checked( in_array( $t->slug, $mine, true ) ); ?>> <span><?php echo esc_html( $t->name ); ?></span></label>
				<?php endforeach; ?>
			</div>
		</fieldset>
		<p class="wynd-field"><label for="wp-area"><?php esc_html_e( 'Neighbourhood', 'wyndwares-core' ); ?></label><select id="wp-area" name="area"><?php echo wynd_term_options( 'wynd_area', $area ? $area->slug : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></select></p>
		<p class="wynd-field"><label for="wp-pick"><?php esc_html_e( 'Collection details (shown to buyers after you accept)', 'wyndwares-core' ); ?></label><textarea id="wp-pick" name="pickup" rows="2"><?php echo esc_textarea( $m( '_wynd_pickup' ) ); ?></textarea></p>
		<p class="wynd-field"><label for="wp-pay"><?php esc_html_e( 'How buyers pay you', 'wyndwares-core' ); ?></label><textarea id="wp-pay" name="payment" rows="2"><?php echo esc_textarea( $m( '_wynd_payment' ) ); ?></textarea></p>
		<p class="wynd-field"><label for="wp-pol"><?php esc_html_e( 'Shop policies (returns, commissions, cancellations)', 'wyndwares-core' ); ?></label><textarea id="wp-pol" name="policies" rows="3"><?php echo esc_textarea( $m( '_wynd_policies' ) ); ?></textarea></p>
		<div class="wynd-field-row">
			<p class="wynd-field"><label for="wp-web"><?php esc_html_e( 'Website', 'wyndwares-core' ); ?></label><input id="wp-web" name="website" type="url" value="<?php echo esc_attr( $m( '_wynd_website' ) ); ?>"></p>
			<p class="wynd-field"><label for="wp-ig"><?php esc_html_e( 'Instagram handle', 'wyndwares-core' ); ?></label><input id="wp-ig" name="instagram" type="text" value="<?php echo esc_attr( $m( '_wynd_instagram' ) ); ?>"></p>
		</div>
		<div class="wynd-field-row">
			<p class="wynd-field"><label for="wp-cover"><?php esc_html_e( 'Cover photo (your studio or work)', 'wyndwares-core' ); ?></label><input id="wp-cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp"><?php echo has_post_thumbnail( $maker ) ? get_the_post_thumbnail( $maker, 'thumbnail' ) : ''; ?></p>
			<p class="wynd-field"><label for="wp-avatar"><?php esc_html_e( 'Logo or portrait', 'wyndwares-core' ); ?></label><input id="wp-avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp"><?php echo wynd_maker_avatar( $maker ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		</div>
		<p><button class="wynd-btn"><?php esc_html_e( 'Save profile', 'wyndwares-core' ); ?></button></p>
	</form>
	<?php
}

/**
 * Maker: reviews received, with reply.
 */
function wynd_dash_reviews() {
	$maker   = wynd_maker_id_for_user();
	$reviews = wynd_get_reviews(
		array(
			'maker' => $maker,
			'limit' => 50,
		)
	);
	?>
	<header class="wynd-dash__head"><h2><?php esc_html_e( 'Reviews', 'wyndwares-core' ); ?></h2><p><?php echo wynd_stars( (float) get_post_meta( $maker, '_wynd_rating_avg', true ), (int) get_post_meta( $maker, '_wynd_rating_count', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p></header>
	<?php
	if ( ! $reviews ) {
		echo '<p class="wynd-empty">' . esc_html__( 'No reviews yet. Buyers can review once an order is completed.', 'wyndwares-core' ) . '</p>';
	}
	foreach ( $reviews as $c ) {
		echo wynd_review_html( $c, true ); // phpcs:ignore WordPress.Security.EscapeOutput
		?>
		<details class="wynd-reply-box"><summary><?php echo get_comment_meta( $c->comment_ID, '_wynd_reply', true ) ? esc_html__( 'Edit reply', 'wyndwares-core' ) : esc_html__( 'Reply publicly', 'wyndwares-core' ); ?></summary>
			<form class="wynd-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wynd_review_reply"><input type="hidden" name="review_id" value="<?php echo esc_attr( $c->comment_ID ); ?>">
				<?php wp_nonce_field( 'wynd_reply_' . $c->comment_ID ); ?>
				<textarea name="reply" rows="3" aria-label="<?php esc_attr_e( 'Reply', 'wyndwares-core' ); ?>"><?php echo esc_textarea( (string) get_comment_meta( $c->comment_ID, '_wynd_reply', true ) ); ?></textarea>
				<p><button class="wynd-btn wynd-btn--small"><?php esc_html_e( 'Save reply', 'wyndwares-core' ); ?></button></p>
			</form>
		</details>
		<?php
	}
}

/**
 * Saved listings and makers.
 */
function wynd_dash_saved() {
	$ids = wynd_saved_ids();
	?>
	<header class="wynd-dash__head"><h2><?php esc_html_e( 'Saved', 'wyndwares-core' ); ?></h2></header>
	<?php
	$ids = array_values(
		array_filter(
			$ids,
			static function ( $id ) {
				return 'publish' === get_post_status( $id );
			}
		)
	);
	if ( ! $ids ) {
		echo '<p class="wynd-empty">' . esc_html__( 'Tap the heart on anything you like and it’ll wait for you here.', 'wyndwares-core' ) . '</p>';
		return;
	}
	echo '<div class="wynd-grid">';
	foreach ( array_reverse( $ids ) as $id ) {
		echo 'wynd_maker' === get_post_type( $id ) ? wynd_maker_card( $id ) : wynd_listing_card( $id ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
}

/**
 * Account settings.
 */
function wynd_dash_account() {
	$u = wp_get_current_user();
	?>
	<header class="wynd-dash__head"><h2><?php esc_html_e( 'Account', 'wyndwares-core' ); ?></h2></header>
	<form class="wynd-form wynd-narrow" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="wynd_account">
		<?php wp_nonce_field( 'wynd_account' ); ?>
		<p class="wynd-field"><label for="wa-name"><?php esc_html_e( 'Name', 'wyndwares-core' ); ?></label><input id="wa-name" name="name" type="text" value="<?php echo esc_attr( $u->display_name ); ?>"></p>
		<p class="wynd-field"><label for="wa-email"><?php esc_html_e( 'Email', 'wyndwares-core' ); ?></label><input id="wa-email" name="email" type="email" value="<?php echo esc_attr( $u->user_email ); ?>"></p>
		<fieldset class="wynd-fieldset"><legend><?php esc_html_e( 'Email me about', 'wyndwares-core' ); ?></legend>
			<label class="wynd-check"><input type="checkbox" name="notify_orders" value="1" <?php checked( wynd_wants_email( $u->ID, 'orders' ) ); ?>> <?php esc_html_e( 'Orders, bookings and reviews', 'wyndwares-core' ); ?></label>
			<label class="wynd-check"><input type="checkbox" name="notify_messages" value="1" <?php checked( wynd_wants_email( $u->ID, 'messages' ) ); ?>> <?php esc_html_e( 'New messages', 'wyndwares-core' ); ?></label>
		</fieldset>
		<p class="wynd-btn-row"><button class="wynd-btn"><?php esc_html_e( 'Save', 'wyndwares-core' ); ?></button> <a class="wynd-link" href="<?php echo esc_url( wp_lostpassword_url( wynd_dashboard_url( 'account' ) ) ); ?>"><?php esc_html_e( 'Change password', 'wyndwares-core' ); ?></a></p>
	</form>
	<?php
}

/**
 * Buyer → apply to sell.
 */
function wynd_dash_sell() {
	?>
	<header class="wynd-dash__head"><h2><?php esc_html_e( 'Open a maker shop', 'wyndwares-core' ); ?></h2></header>
	<p><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Sell what you make to people near %s. No listing fees — we only take a small commission when an order completes.', 'wyndwares-core' ), wynd_city() ) ); ?> <a href="<?php echo esc_url( wynd_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See pricing', 'wyndwares-core' ); ?></a></p>
	<form class="wynd-form wynd-narrow" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="wynd_become_maker">
		<?php wp_nonce_field( 'wynd_become_maker' ); ?>
		<p class="wynd-field"><label for="ws-shop"><?php esc_html_e( 'Shop name', 'wyndwares-core' ); ?></label><input id="ws-shop" name="shop" type="text" required></p>
		<div class="wynd-field-row">
			<p class="wynd-field"><label for="ws-craft"><?php esc_html_e( 'Main craft', 'wyndwares-core' ); ?></label><select id="ws-craft" name="craft"><?php echo wynd_term_options( 'wynd_craft' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></select></p>
			<p class="wynd-field"><label for="ws-area"><?php esc_html_e( 'Neighbourhood', 'wyndwares-core' ); ?></label><select id="ws-area" name="area"><?php echo wynd_term_options( 'wynd_area' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></select></p>
		</div>
		<p class="wynd-field"><label for="ws-pitch"><?php esc_html_e( 'What do you make, and how?', 'wyndwares-core' ); ?></label><textarea id="ws-pitch" name="pitch" rows="4" required minlength="30"></textarea></p>
		<p class="wynd-check"><label><input type="checkbox" name="pledge" value="1" required> <?php /* translators: %s: city */ echo esc_html( sprintf( __( 'I make (or co-make) everything I sell, and I’m based in or near %s.', 'wyndwares-core' ), wynd_city() ) ); ?></label></p>
		<p><button class="wynd-btn"><?php esc_html_e( 'Apply to sell', 'wyndwares-core' ); ?></button></p>
	</form>
	<?php
}
