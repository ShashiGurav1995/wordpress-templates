<?php
/**
 * [boomyard_dashboard] — the member area: overview, bookings, messages, saved, listings, services, reviews, settings.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bookings where the user is renter or owner.
 *
 * @param int    $uid  User.
 * @param string $side buying|selling|all.
 * @param array  $statuses Status filter.
 * @return int[]
 */
function boomyard_user_deals( $uid, $side = 'all', $statuses = array() ) {
	$who = array( 'relation' => 'OR' );
	if ( 'selling' !== $side ) {
		$who[] = array( 'key' => '_by_buyer', 'value' => $uid );
	}
	if ( 'buying' !== $side ) {
		$who[] = array( 'key' => '_by_seller', 'value' => $uid );
	}
	$meta = array( $who );
	if ( $statuses ) {
		$meta[] = array( 'key' => '_by_status', 'value' => $statuses, 'compare' => 'IN' );
	}
	return boomyard_find_deals( $meta, 100 );
}

/**
 * Dashboard tabs for the current user.
 *
 * @return array key => label.
 */
function boomyard_dashboard_tabs() {
	$tabs = array(
		'overview' => __( 'Overview', 'boomyard-core' ),
		'deals'    => __( 'Bookings', 'boomyard-core' ),
		'messages' => __( 'Messages', 'boomyard-core' ),
		'saved'    => __( 'Saved', 'boomyard-core' ),
	);
	if ( boomyard_user_can( 'sell' ) ) {
		$tabs['listings'] = __( 'Your fleet', 'boomyard-core' );
	}
	if ( boomyard_user_can( 'provide' ) ) {
		$tabs['services'] = __( 'Your services', 'boomyard-core' );
	}
	$tabs['reviews']  = __( 'Reviews', 'boomyard-core' );
	$tabs['settings'] = __( 'Profile and settings', 'boomyard-core' );
	return $tabs;
}

/**
 * The dashboard shortcode.
 *
 * @return string
 */
function boomyard_dashboard_shortcode() {
	ob_start();
	if ( ! is_user_logged_in() ) {
		boomyard_print_notices();
		echo '<div class="by-panel by-empty"><h2>' . esc_html__( 'Sign in to see your bookings, messages and fleet', 'boomyard-core' ) . '</h2><p><a class="by-btn by-btn--primary" href="' . esc_url( boomyard_page_url( 'account', array( 'redirect_to' => get_permalink() ) ) ) . '">' . esc_html__( 'Sign in', 'boomyard-core' ) . '</a> <a class="by-btn" href="' . esc_url( boomyard_page_url( 'account', array( 'mode' => 'join' ) ) ) . '">' . esc_html__( 'Join Boomyard', 'boomyard-core' ) . '</a></p></div>';
		return ob_get_clean();
	}
	$uid  = get_current_user_id();
	$tabs = boomyard_dashboard_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'overview'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $tabs[ $tab ] ) ) {
		$tab = 'overview';
	}
	$unread = boomyard_unread_count( $uid );
	$todo   = 0;
	foreach ( boomyard_user_deals( $uid, 'all', boomyard_open_statuses() ) as $id ) {
		if ( boomyard_deal_actions( $id, $uid ) ) {
			++$todo;
		}
	}
	?>
	<div class="by-dash">
		<nav class="by-dash__nav" aria-label="<?php esc_attr_e( 'Your Boomyard', 'boomyard-core' ); ?>">
			<div class="by-dash__me">
				<?php echo get_avatar( $uid, 56, '', '', array( 'class' => 'by-avatar' ) ); ?>
				<div><strong><?php echo esc_html( boomyard_member_name( $uid ) ); ?></strong><br><a href="<?php echo esc_url( boomyard_member_url( $uid ) ); ?>"><?php esc_html_e( 'View public profile', 'boomyard-core' ); ?></a></div>
			</div>
			<ul>
				<?php foreach ( $tabs as $key => $label ) : ?>
					<?php
					$count = 'messages' === $key ? $unread : ( 'deals' === $key ? $todo : 0 );
					?>
					<li><a href="<?php echo esc_url( boomyard_dashboard_url( $key ) ); ?>" <?php echo $tab === $key ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?><?php if ( $count ) : ?> <span class="by-count" <?php echo 'messages' === $key ? 'data-by-unread' : ''; ?>><?php echo esc_html( $count ); ?><span class="screen-reader-text"> <?php esc_html_e( 'new', 'boomyard-core' ); ?></span></span><?php endif; ?></a></li>
				<?php endforeach; ?>
				<li><a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Sign out', 'boomyard-core' ); ?></a></li>
			</ul>
		</nav>
		<div class="by-dash__body">
			<?php boomyard_print_notices(); ?>
			<?php call_user_func( 'boomyard_dash_' . $tab, $uid ); ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'boomyard_dashboard', 'boomyard_dashboard_shortcode' );

/**
 * Overview tab.
 *
 * @param int $uid User.
 */
function boomyard_dash_overview( $uid ) {
	$u       = get_userdata( $uid );
	$rating  = boomyard_rating( $uid );
	$live    = boomyard_user_can( 'sell' ) ? count( get_posts( array( 'post_type' => 'by_listing', 'author' => $uid, 'post_status' => 'publish', 'fields' => 'ids', 'numberposts' => -1 ) ) ) : 0;
	$pending = boomyard_user_can( 'sell' ) ? count( get_posts( array( 'post_type' => array( 'by_listing', 'by_service' ), 'author' => $uid, 'post_status' => 'pending', 'fields' => 'ids', 'numberposts' => -1 ) ) ) : 0;
	$todo    = array();
	foreach ( boomyard_user_deals( $uid, 'all', boomyard_open_statuses() ) as $id ) {
		if ( boomyard_deal_actions( $id, $uid ) ) {
			$todo[] = $id;
		}
	}
	/* translators: %s: first name */
	echo '<h1 class="by-dash__title">' . esc_html( sprintf( __( 'Hello, %s', 'boomyard-core' ), $u->first_name ? $u->first_name : $u->display_name ) ) . '</h1>';
	?>
	<ul class="by-stats">
		<li><strong><?php echo esc_html( count( $todo ) ); ?></strong> <?php esc_html_e( 'bookings waiting for you', 'boomyard-core' ); ?></li>
		<li><strong><?php echo esc_html( boomyard_unread_count( $uid ) ); ?></strong> <?php esc_html_e( 'unread messages', 'boomyard-core' ); ?></li>
		<?php if ( boomyard_user_can( 'sell' ) ) : ?>
			<li><strong><?php echo esc_html( $live ); ?></strong> <?php esc_html_e( 'live listings', 'boomyard-core' ); ?><?php if ( $pending ) { /* translators: %d: count */ echo ' <span class="by-muted">' . esc_html( sprintf( __( '(%d in review)', 'boomyard-core' ), $pending ) ) . '</span>'; } ?></li>
		<?php endif; ?>
		<li><strong><?php echo $rating['count'] ? esc_html( number_format_i18n( $rating['avg'], 1 ) ) : '–'; ?></strong> <?php /* translators: %d: count */ echo esc_html( sprintf( _n( 'rating from %d review', 'rating from %d reviews', $rating['count'], 'boomyard-core' ), $rating['count'] ) ); ?></li>
	</ul>

	<section class="by-dash__section">
		<h2><?php esc_html_e( 'Waiting for you', 'boomyard-core' ); ?></h2>
		<?php if ( $todo ) : ?>
			<?php foreach ( array_slice( $todo, 0, 6 ) as $id ) { boomyard_render_deal( $id, $uid ); } ?>
		<?php else : ?>
			<p class="by-empty-line"><?php esc_html_e( 'Nothing needs your reply right now.', 'boomyard-core' ); ?> <a href="<?php echo esc_url( get_post_type_archive_link( 'by_listing' ) ); ?>"><?php esc_html_e( 'Browse equipment', 'boomyard-core' ); ?></a></p>
		<?php endif; ?>
	</section>

	<section class="by-dash__section by-dash__next">
		<h2><?php esc_html_e( 'Next steps', 'boomyard-core' ); ?></h2>
		<ul class="by-checklist">
			<?php $has_photo = (bool) get_user_meta( $uid, '_by_avatar', true ); ?>
			<li class="<?php echo $has_photo ? 'is-done' : ''; ?>"><a href="<?php echo esc_url( boomyard_dashboard_url( 'settings' ) ); ?>"><?php esc_html_e( 'Add a profile photo and a short bio', 'boomyard-core' ); ?></a></li>
			<?php $v = get_user_meta( $uid, '_by_verified', true ); ?>
			<li class="<?php echo 'verified' === $v ? 'is-done' : ''; ?>"><a href="<?php echo esc_url( boomyard_dashboard_url( 'settings' ) . '#by-verify' ); ?>"><?php echo 'pending' === $v ? esc_html__( 'ID check requested. We will call you soon.', 'boomyard-core' ) : esc_html__( 'Get the ID verified badge', 'boomyard-core' ); ?></a></li>
			<?php if ( boomyard_user_can( 'sell' ) ) : ?>
				<li class="<?php echo $live ? 'is-done' : ''; ?>"><a href="<?php echo esc_url( boomyard_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'List a machine', 'boomyard-core' ); ?></a></li>
			<?php else : ?>
				<li><?php boomyard_upgrade_button( 'seller', __( 'Turn on hiring out', 'boomyard-core' ) ); ?></li>
			<?php endif; ?>
			<?php if ( ! boomyard_user_can( 'provide' ) ) : ?>
				<li><?php boomyard_upgrade_button( 'pro', __( 'Offer operator or site services', 'boomyard-core' ) ); ?></li>
			<?php endif; ?>
		</ul>
	</section>
	<?php
}

/**
 * Inline upgrade button.
 *
 * @param string $to    seller|pro.
 * @param string $label Label.
 */
function boomyard_upgrade_button( $to, $label ) {
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="by-inline-form">
		<input type="hidden" name="action" value="boomyard_upgrade">
		<input type="hidden" name="by_to" value="<?php echo esc_attr( $to ); ?>">
		<?php wp_nonce_field( 'boomyard_upgrade', 'by_nonce' ); ?>
		<button type="submit" class="by-linkbtn"><?php echo esc_html( $label ); ?></button>
	</form>
	<?php
}

/**
 * Deals tab.
 *
 * @param int $uid User.
 */
function boomyard_dash_deals( $uid ) {
	$deal = isset( $_GET['deal'] ) ? absint( $_GET['deal'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $deal && 'by_deal' === get_post_type( $deal ) ) {
		$d = boomyard_deal( $deal );
		if ( in_array( $uid, array( $d['buyer'], $d['seller'] ), true ) ) {
			echo '<p><a href="' . esc_url( boomyard_dashboard_url( 'deals' ) ) . '">' . esc_html__( 'All bookings', 'boomyard-core' ) . '</a></p>';
			boomyard_render_deal( $deal, $uid, true );
			return;
		}
	}
	$side  = isset( $_GET['side'] ) ? sanitize_key( $_GET['side'] ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification
	$state = isset( $_GET['state'] ) ? sanitize_key( $_GET['state'] ) : 'open'; // phpcs:ignore WordPress.Security.NonceVerification
	$ids   = boomyard_user_deals( $uid, $side, 'open' === $state ? boomyard_open_statuses() : array( 'completed', 'declined', 'cancelled', 'expired' ) );
	echo '<h1 class="by-dash__title">' . esc_html__( 'Bookings', 'boomyard-core' ) . '</h1>';
	echo '<div class="by-filters-inline">';
	foreach ( array( 'all' => __( 'All', 'boomyard-core' ), 'buying' => __( 'Renting', 'boomyard-core' ), 'selling' => __( 'Hiring out and services', 'boomyard-core' ) ) as $k => $v ) {
		printf( '<a class="by-chip" href="%1$s" %2$s>%3$s</a>', esc_url( boomyard_dashboard_url( 'deals', array( 'side' => $k, 'state' => $state ) ) ), $side === $k ? 'aria-current="true"' : '', esc_html( $v ) );
	}
	echo '<span class="by-sep"></span>';
	foreach ( array( 'open' => __( 'In progress', 'boomyard-core' ), 'closed' => __( 'Finished', 'boomyard-core' ) ) as $k => $v ) {
		printf( '<a class="by-chip" href="%1$s" %2$s>%3$s</a>', esc_url( boomyard_dashboard_url( 'deals', array( 'side' => $side, 'state' => $k ) ) ), $state === $k ? 'aria-current="true"' : '', esc_html( $v ) );
	}
	echo '</div>';
	if ( ! $ids ) {
		echo '<div class="by-empty"><p>' . esc_html__( 'No bookings here yet. When you book a machine, ask for a quote or book a yard inspection, it shows up here.', 'boomyard-core' ) . '</p><p><a class="by-btn" href="' . esc_url( get_post_type_archive_link( 'by_listing' ) ) . '">' . esc_html__( 'Browse equipment', 'boomyard-core' ) . '</a></p></div>';
		return;
	}
	foreach ( $ids as $id ) {
		boomyard_render_deal( $id, $uid );
	}
}

/**
 * Messages tab.
 *
 * @param int $uid User.
 */
function boomyard_dash_messages( $uid ) {
	$thread  = isset( $_GET['thread'] ) ? sanitize_text_field( wp_unslash( $_GET['thread'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$threads = boomyard_threads( $uid );
	echo '<h1 class="by-dash__title">' . esc_html__( 'Messages', 'boomyard-core' ) . '</h1>';
	echo '<div class="by-inbox' . ( $thread ? ' has-thread' : '' ) . '">';
	echo '<ul class="by-inbox__list">';
	if ( ! $threads ) {
		echo '<li class="by-empty-line">' . esc_html__( 'No messages yet. Ask an owner a question from any listing.', 'boomyard-core' ) . '</li>';
	}
	foreach ( $threads as $t ) {
		list( $obj, $other ) = boomyard_thread_parts( $t->thread, $uid );
		printf(
			'<li><a href="%1$s" %2$s class="%3$s">%4$s<span class="by-inbox__who"><strong>%5$s</strong><span class="by-inbox__item">%6$s</span><span class="by-inbox__snip">%7$s</span></span>%8$s</a></li>',
			esc_url( boomyard_dashboard_url( 'messages', array( 'thread' => $t->thread ) ) ),
			$thread === $t->thread ? 'aria-current="true"' : '',
			$t->unread ? 'is-unread' : '',
			get_avatar( $other, 40, '', '', array( 'class' => 'by-avatar' ) ),
			esc_html( boomyard_member_name( $other ) ),
			esc_html( $obj ? get_the_title( $obj ) : __( 'Direct message', 'boomyard-core' ) ),
			esc_html( wp_trim_words( $t->body, 10, '…' ) ),
			$t->unread ? '<span class="by-count">' . esc_html( $t->unread ) . '</span>' : ''
		);
	}
	echo '</ul><div class="by-inbox__thread">';
	if ( $thread ) {
		$rows = boomyard_thread_messages( $thread, $uid );
		list( $obj, $other ) = boomyard_thread_parts( $thread, $uid );
		if ( ! $rows && ! $other ) {
			echo '<p class="by-empty-line">' . esc_html__( 'Conversation not found.', 'boomyard-core' ) . '</p>';
		} else {
			boomyard_mark_read( $thread, $uid );
			echo '<header class="by-thread__head"><a class="by-thread__back" href="' . esc_url( boomyard_dashboard_url( 'messages' ) ) . '">' . esc_html__( 'All messages', 'boomyard-core' ) . '</a>';
			echo '<p><strong><a href="' . esc_url( boomyard_member_url( $other ) ) . '">' . esc_html( boomyard_member_name( $other ) ) . '</a></strong>';
			if ( $obj ) {
				echo '<br><a href="' . esc_url( get_permalink( $obj ) ) . '">' . esc_html( get_the_title( $obj ) ) . '</a>';
			}
			echo '</p></header>';
			$last = $rows ? (int) end( $rows )->id : 0;
			echo '<ol class="by-thread" data-by-thread="' . esc_attr( $thread ) . '" data-last="' . esc_attr( $last ) . '" aria-live="polite">' . boomyard_render_messages( $rows, $uid ) . '</ol><span id="by-latest"></span>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( ! boomyard_have_deal( $uid, $other ) ) {
				echo '<p class="by-help">' . esc_html__( 'For your safety, phone numbers, emails and links are hidden until a booking is confirmed. Never pay outside Boomyard.', 'boomyard-core' ) . '</p>';
			}
			boomyard_message_form( $other, $obj, __( 'Write a reply', 'boomyard-core' ) );
		}
	} else {
		echo '<p class="by-empty-line">' . esc_html__( 'Choose a conversation.', 'boomyard-core' ) . '</p>';
	}
	echo '</div></div>';
}

/**
 * Saved tab.
 *
 * @param int $uid User.
 */
function boomyard_dash_saved( $uid ) {
	echo '<h1 class="by-dash__title">' . esc_html__( 'Saved equipment', 'boomyard-core' ) . '</h1>';
	$ids = boomyard_saved_ids( $uid );
	if ( ! $ids ) {
		echo '<div class="by-empty"><p>' . esc_html__( 'Tap the heart on any listing to keep it here. We tell you when saved machines drop their rates.', 'boomyard-core' ) . '</p><p><a class="by-btn" href="' . esc_url( get_post_type_archive_link( 'by_listing' ) ) . '">' . esc_html__( 'Browse equipment', 'boomyard-core' ) . '</a></p></div>';
		return;
	}
	$q = new WP_Query(
		array(
			'post_type'      => 'by_listing',
			'post__in'       => array_reverse( $ids ),
			'orderby'        => 'post__in',
			'posts_per_page' => 48,
		)
	);
	echo '<div class="by-grid by-grid--cards">';
	while ( $q->have_posts() ) {
		$q->the_post();
		boomyard_listing_card( get_the_ID() );
	}
	wp_reset_postdata();
	echo '</div>';
}

/**
 * Card output: the theme can provide its own template part; this is the fallback.
 *
 * @param int $id Listing.
 */
function boomyard_listing_card( $id ) {
	if ( locate_template( 'template-parts/listing-card.php' ) ) {
		get_template_part( 'template-parts/listing-card', null, array( 'id' => $id ) );
		return;
	}
	$l = boomyard_listing( $id );
	printf( '<article class="by-card"><a href="%1$s">%2$s<h3>%3$s</h3></a><p>%4$s</p></article>', esc_url( get_permalink( $id ) ), get_the_post_thumbnail( $id, 'by-card' ), esc_html( get_the_title( $id ) ), esc_html( boomyard_money( $l['price'] ) ) );
}

/**
 * Listings tab.
 *
 * @param int $uid User.
 */
function boomyard_dash_listings( $uid ) {
	echo '<div class="by-dash__head"><h1 class="by-dash__title">' . esc_html__( 'Your fleet', 'boomyard-core' ) . '</h1><a class="by-btn by-btn--primary" href="' . esc_url( boomyard_page_url( 'sell' ) ) . '">' . esc_html__( 'List a machine', 'boomyard-core' ) . '</a></div>';
	$posts = get_posts(
		array(
			'post_type'   => 'by_listing',
			'author'      => $uid,
			'post_status' => array( 'publish', 'pending', 'draft', 'by_rejected' ),
			'numberposts' => 100,
		)
	);
	if ( ! $posts ) {
		echo '<div class="by-empty"><p>' . esc_html__( 'You have not listed a machine yet. Listing is free; you pay a commission only when it goes out on hire.', 'boomyard-core' ) . '</p></div>';
		return;
	}
	$labels = array(
		'publish'     => __( 'Live', 'boomyard-core' ),
		'pending'     => __( 'In review', 'boomyard-core' ),
		'draft'       => __( 'Draft', 'boomyard-core' ),
		'by_rejected' => __( 'Changes requested', 'boomyard-core' ),
	);
	echo '<table class="by-table"><thead><tr><th scope="col">' . esc_html__( 'Listing', 'boomyard-core' ) . '</th><th scope="col">' . esc_html__( 'Day rate', 'boomyard-core' ) . '</th><th scope="col">' . esc_html__( 'Status', 'boomyard-core' ) . '</th><th scope="col">' . esc_html__( 'Views and saves', 'boomyard-core' ) . '</th><th scope="col"><span class="screen-reader-text">' . esc_html__( 'Actions', 'boomyard-core' ) . '</span></th></tr></thead><tbody>';
	foreach ( $posts as $p ) {
		$l      = boomyard_listing( $p->ID );
		$status = ( 'publish' === $p->post_status && $l['paused'] ) ? __( 'Paused', 'boomyard-core' ) : ( $labels[ $p->post_status ] ?? $p->post_status );
		echo '<tr><td class="by-table__item">' . get_the_post_thumbnail( $p->ID, 'thumbnail' ) . '<a href="' . esc_url( get_permalink( $p->ID ) ) . '">' . esc_html( $p->post_title ) . '</a>';
		if ( 'by_rejected' === $p->post_status && $l['reject'] ) {
			echo '<br><span class="by-help">' . esc_html( $l['reject'] ) . '</span>';
		}
		echo '</td><td data-label="' . esc_attr__( 'Day rate', 'boomyard-core' ) . '">' . esc_html( boomyard_money( $l['price'] ) ) . '</td>';
		echo '<td data-label="' . esc_attr__( 'Status', 'boomyard-core' ) . '"><span class="by-status by-status--' . esc_attr( $l['paused'] ? 'expired' : $p->post_status ) . '">' . esc_html( $status ) . '</span></td>';
		echo '<td data-label="' . esc_attr__( 'Views and saves', 'boomyard-core' ) . '">' . esc_html( (int) $l['views'] . ' / ' . boomyard_save_count( $p->ID ) ) . '</td><td class="by-table__actions">';
		echo '<a class="by-btn by-btn--small" href="' . esc_url( boomyard_page_url( 'sell', array( 'listing' => $p->ID ) ) ) . '">' . esc_html__( 'Edit', 'boomyard-core' ) . '</a> ';
		$acts = array();
		if ( 'publish' === $p->post_status ) {
			$acts = $l['paused'] ? array( 'resume' => __( 'Resume bookings', 'boomyard-core' ) ) : array( 'pause' => __( 'Pause bookings', 'boomyard-core' ) );
		}
		$acts['delete'] = __( 'Delete', 'boomyard-core' );
		foreach ( $acts as $do => $label ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="by-inline-form"' . ( 'delete' === $do ? ' data-by-confirm="' . esc_attr__( 'Delete this listing? This cannot be undone.', 'boomyard-core' ) . '"' : '' ) . '><input type="hidden" name="action" value="boomyard_listing_action"><input type="hidden" name="listing_id" value="' . esc_attr( $p->ID ) . '"><input type="hidden" name="by_do" value="' . esc_attr( $do ) . '">';
			wp_nonce_field( 'boomyard_listing_action_' . $p->ID, 'by_nonce' );
			echo '<button class="by-linkbtn" type="submit">' . esc_html( $label ) . '</button></form> ';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Services tab.
 *
 * @param int $uid User.
 */
function boomyard_dash_services( $uid ) {
	$edit = isset( $_GET['edit'] ) ? sanitize_text_field( wp_unslash( $_GET['edit'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $edit ) {
		$id = 'new' === $edit ? 0 : absint( $edit );
		if ( $id && ( 'by_service' !== get_post_type( $id ) || (int) get_post_field( 'post_author', $id ) !== $uid ) ) {
			echo '<p class="by-notice by-notice--error">' . esc_html__( 'You can only edit your own services.', 'boomyard-core' ) . '</p>';
			return;
		}
		echo '<p><a href="' . esc_url( boomyard_dashboard_url( 'services' ) ) . '">' . esc_html__( 'All your services', 'boomyard-core' ) . '</a></p>';
		echo '<h1 class="by-dash__title">' . ( $id ? esc_html__( 'Edit service', 'boomyard-core' ) : esc_html__( 'New service', 'boomyard-core' ) ) . '</h1>';
		boomyard_service_form( $id );
		return;
	}
	echo '<div class="by-dash__head"><h1 class="by-dash__title">' . esc_html__( 'Your services', 'boomyard-core' ) . '</h1><a class="by-btn by-btn--primary" href="' . esc_url( boomyard_dashboard_url( 'services', array( 'edit' => 'new' ) ) ) . '">' . esc_html__( 'Add a service', 'boomyard-core' ) . '</a></div>';
	$posts = get_posts(
		array(
			'post_type'   => 'by_service',
			'author'      => $uid,
			'post_status' => array( 'publish', 'pending', 'draft', 'by_rejected' ),
			'numberposts' => 50,
		)
	);
	if ( ! $posts ) {
		echo '<div class="by-empty"><p>' . esc_html__( 'Add your first service. Most operators start with one service and three packages: half day, full day and a week.', 'boomyard-core' ) . '</p></div>';
		return;
	}
	echo '<table class="by-table"><tbody>';
	foreach ( $posts as $p ) {
		echo '<tr><td class="by-table__item">' . get_the_post_thumbnail( $p->ID, 'thumbnail' ) . '<a href="' . esc_url( get_permalink( $p->ID ) ) . '">' . esc_html( $p->post_title ) . '</a></td><td>' . esc_html__( 'From', 'boomyard-core' ) . ' ' . esc_html( boomyard_money( boomyard_service_from( $p->ID ) ) ) . '</td><td><span class="by-status by-status--' . esc_attr( $p->post_status ) . '">' . esc_html( 'publish' === $p->post_status ? __( 'Live', 'boomyard-core' ) : ( 'pending' === $p->post_status ? __( 'In review', 'boomyard-core' ) : __( 'Not live', 'boomyard-core' ) ) ) . '</span></td><td class="by-table__actions"><a class="by-btn by-btn--small" href="' . esc_url( boomyard_dashboard_url( 'services', array( 'edit' => $p->ID ) ) ) . '">' . esc_html__( 'Edit', 'boomyard-core' ) . '</a></td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Reviews tab.
 *
 * @param int $uid User.
 */
function boomyard_dash_reviews( $uid ) {
	echo '<h1 class="by-dash__title">' . esc_html__( 'Reviews about you', 'boomyard-core' ) . '</h1>';
	$res = boomyard_get_reviews(
		array(
			'reviewee' => $uid,
			'per_page' => 50,
		)
	);
	if ( ! $res['rows'] ) {
		echo '<div class="by-empty"><p>' . esc_html__( 'Reviews appear after a completed hire or job. Both sides can review each other.', 'boomyard-core' ) . '</p></div>';
		return;
	}
	foreach ( $res['rows'] as $r ) {
		boomyard_render_review( $r );
		if ( ! $r->reply ) {
			?>
			<details class="by-reply-box"><summary><?php esc_html_e( 'Reply publicly', 'boomyard-core' ); ?></summary>
				<form class="by-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="boomyard_review_reply"><input type="hidden" name="review_id" value="<?php echo esc_attr( $r->id ); ?>">
					<?php wp_nonce_field( 'boomyard_reply_' . $r->id, 'by_nonce' ); ?>
					<p class="by-field"><label><?php esc_html_e( 'Your reply', 'boomyard-core' ); ?><textarea name="reply" rows="2" maxlength="800" required></textarea></label></p>
					<button class="by-btn by-btn--small" type="submit"><?php esc_html_e( 'Post reply', 'boomyard-core' ); ?></button>
				</form>
			</details>
			<?php
		}
	}
}

/**
 * Settings tab.
 *
 * @param int $uid User.
 */
function boomyard_dash_settings( $uid ) {
	$u      = get_userdata( $uid );
	$notify = wp_parse_args( (array) get_user_meta( $uid, '_by_notify', true ), array( 'messages' => 1, 'deals' => 1 ) );
	$v      = get_user_meta( $uid, '_by_verified', true );
	echo '<h1 class="by-dash__title">' . esc_html__( 'Profile and settings', 'boomyard-core' ) . '</h1>';
	?>
	<form class="by-form by-panel" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="boomyard_profile">
		<?php wp_nonce_field( 'boomyard_profile', 'by_nonce' ); ?>
		<div class="by-profile-photo"><?php echo get_avatar( $uid, 96, '', '', array( 'class' => 'by-avatar' ) ); ?>
			<p class="by-field"><label for="by-avatar"><?php esc_html_e( 'Profile photo', 'boomyard-core' ); ?></label><input id="by-avatar" type="file" name="by_avatar" accept="image/jpeg,image/png,image/webp"></p></div>
		<div class="by-grid-2">
			<p class="by-field"><label for="by-pname"><?php esc_html_e( 'Your name', 'boomyard-core' ); ?></label><input id="by-pname" name="by_name" type="text" maxlength="60" value="<?php echo esc_attr( $u->display_name ); ?>"></p>
			<p class="by-field"><label for="by-pcity"><?php esc_html_e( 'Town or city', 'boomyard-core' ); ?></label><input id="by-pcity" name="by_city" type="text" maxlength="60" value="<?php echo esc_attr( get_user_meta( $uid, '_by_city', true ) ); ?>"></p>
		</div>
		<?php if ( boomyard_user_can( 'sell' ) ) : ?>
			<div class="by-grid-2">
				<p class="by-field"><label for="by-pshop"><?php esc_html_e( 'Company or yard name (optional)', 'boomyard-core' ); ?></label><input id="by-pshop" name="by_shop" type="text" maxlength="60" value="<?php echo esc_attr( get_user_meta( $uid, '_by_shop', true ) ); ?>"></p>
				<p class="by-field"><label for="by-ptag"><?php esc_html_e( 'One-line description', 'boomyard-core' ); ?></label><input id="by-ptag" name="by_tagline" type="text" maxlength="80" value="<?php echo esc_attr( get_user_meta( $uid, '_by_tagline', true ) ); ?>"></p>
			</div>
		<?php endif; ?>
		<p class="by-field"><label for="by-pbio"><?php esc_html_e( 'About you', 'boomyard-core' ); ?></label><textarea id="by-pbio" name="by_bio" rows="4" maxlength="1200"><?php echo esc_textarea( get_user_meta( $uid, '_by_bio', true ) ); ?></textarea>
			<span class="by-help"><?php esc_html_e( 'What you build, the kit you run, your tickets and how you look after machines.', 'boomyard-core' ); ?></span></p>
		<fieldset class="by-field"><legend><?php esc_html_e( 'Email me about', 'boomyard-core' ); ?></legend>
			<label><input type="checkbox" name="by_notify_messages" value="1" <?php checked( $notify['messages'], 1 ); ?>> <?php esc_html_e( 'New messages', 'boomyard-core' ); ?></label>
			<label><input type="checkbox" name="by_notify_deals" value="1" <?php checked( $notify['deals'], 1 ); ?>> <?php esc_html_e( 'Booking updates', 'boomyard-core' ); ?></label>
		</fieldset>
		<button class="by-btn by-btn--primary" type="submit"><?php esc_html_e( 'Save profile', 'boomyard-core' ); ?></button>
	</form>

	<section class="by-panel" id="by-verify">
		<h2><?php esc_html_e( 'ID verified badge', 'boomyard-core' ); ?></h2>
		<?php if ( 'verified' === $v ) : ?>
			<p><?php esc_html_e( 'Your ID is verified. The badge shows on your profile and listings.', 'boomyard-core' ); ?></p>
		<?php elseif ( 'pending' === $v ) : ?>
			<p><?php esc_html_e( 'Your request is with our team. We will call you to confirm your ID, usually within two working days.', 'boomyard-core' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'Verified members get more replies. A moderator calls you and checks a photo ID over video. Your phone number is never shown to other members.', 'boomyard-core' ); ?></p>
			<form class="by-form by-inline-fields" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="boomyard_verify">
				<?php wp_nonce_field( 'boomyard_verify', 'by_nonce' ); ?>
				<p class="by-field"><label for="by-phone"><?php esc_html_e( 'Phone number', 'boomyard-core' ); ?></label><input id="by-phone" name="by_phone" type="tel" autocomplete="tel" required></p>
				<button class="by-btn" type="submit"><?php esc_html_e( 'Request ID check', 'boomyard-core' ); ?></button>
			</form>
		<?php endif; ?>
	</section>
	<?php
}
