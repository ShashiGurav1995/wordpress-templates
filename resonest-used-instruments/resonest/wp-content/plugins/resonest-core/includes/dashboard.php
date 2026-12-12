<?php
/**
 * [resonest_dashboard] — the member area: overview, deals, messages, saved, listings, services, reviews, settings.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deals where the user is buyer or seller.
 *
 * @param int    $uid  User.
 * @param string $side buying|selling|all.
 * @param array  $statuses Status filter.
 * @return int[]
 */
function resonest_user_deals( $uid, $side = 'all', $statuses = array() ) {
	$who = array( 'relation' => 'OR' );
	if ( 'selling' !== $side ) {
		$who[] = array( 'key' => '_rn_buyer', 'value' => $uid );
	}
	if ( 'buying' !== $side ) {
		$who[] = array( 'key' => '_rn_seller', 'value' => $uid );
	}
	$meta = array( $who );
	if ( $statuses ) {
		$meta[] = array( 'key' => '_rn_status', 'value' => $statuses, 'compare' => 'IN' );
	}
	return resonest_find_deals( $meta, 100 );
}

/**
 * Dashboard tabs for the current user.
 *
 * @return array key => label.
 */
function resonest_dashboard_tabs() {
	$tabs = array(
		'overview' => __( 'Overview', 'resonest-core' ),
		'deals'    => __( 'Deals and bookings', 'resonest-core' ),
		'messages' => __( 'Messages', 'resonest-core' ),
		'saved'    => __( 'Saved', 'resonest-core' ),
	);
	if ( resonest_user_can( 'sell' ) ) {
		$tabs['listings'] = __( 'Your listings', 'resonest-core' );
	}
	if ( resonest_user_can( 'provide' ) ) {
		$tabs['services'] = __( 'Your services', 'resonest-core' );
	}
	$tabs['reviews']  = __( 'Reviews', 'resonest-core' );
	$tabs['settings'] = __( 'Profile and settings', 'resonest-core' );
	return $tabs;
}

/**
 * The dashboard shortcode.
 *
 * @return string
 */
function resonest_dashboard_shortcode() {
	ob_start();
	if ( ! is_user_logged_in() ) {
		resonest_print_notices();
		echo '<div class="rn-panel rn-empty"><h2>' . esc_html__( 'Sign in to see your deals, messages and listings', 'resonest-core' ) . '</h2><p><a class="rn-btn rn-btn--primary" href="' . esc_url( resonest_page_url( 'account', array( 'redirect_to' => get_permalink() ) ) ) . '">' . esc_html__( 'Sign in', 'resonest-core' ) . '</a> <a class="rn-btn" href="' . esc_url( resonest_page_url( 'account', array( 'mode' => 'join' ) ) ) . '">' . esc_html__( 'Join Resonest', 'resonest-core' ) . '</a></p></div>';
		return ob_get_clean();
	}
	$uid  = get_current_user_id();
	$tabs = resonest_dashboard_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'overview'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $tabs[ $tab ] ) ) {
		$tab = 'overview';
	}
	$unread = resonest_unread_count( $uid );
	$todo   = 0;
	foreach ( resonest_user_deals( $uid, 'all', resonest_open_statuses() ) as $id ) {
		if ( resonest_deal_actions( $id, $uid ) ) {
			++$todo;
		}
	}
	?>
	<div class="rn-dash">
		<nav class="rn-dash__nav" aria-label="<?php esc_attr_e( 'Your Resonest', 'resonest-core' ); ?>">
			<div class="rn-dash__me">
				<?php echo get_avatar( $uid, 56, '', '', array( 'class' => 'rn-avatar' ) ); ?>
				<div><strong><?php echo esc_html( resonest_member_name( $uid ) ); ?></strong><br><a href="<?php echo esc_url( resonest_member_url( $uid ) ); ?>"><?php esc_html_e( 'View public profile', 'resonest-core' ); ?></a></div>
			</div>
			<ul>
				<?php foreach ( $tabs as $key => $label ) : ?>
					<?php
					$count = 'messages' === $key ? $unread : ( 'deals' === $key ? $todo : 0 );
					?>
					<li><a href="<?php echo esc_url( resonest_dashboard_url( $key ) ); ?>" <?php echo $tab === $key ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?><?php if ( $count ) : ?> <span class="rn-count" <?php echo 'messages' === $key ? 'data-rn-unread' : ''; ?>><?php echo esc_html( $count ); ?><span class="screen-reader-text"> <?php esc_html_e( 'new', 'resonest-core' ); ?></span></span><?php endif; ?></a></li>
				<?php endforeach; ?>
				<li><a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Sign out', 'resonest-core' ); ?></a></li>
			</ul>
		</nav>
		<div class="rn-dash__body">
			<?php resonest_print_notices(); ?>
			<?php call_user_func( 'resonest_dash_' . $tab, $uid ); ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'resonest_dashboard', 'resonest_dashboard_shortcode' );

/**
 * Overview tab.
 *
 * @param int $uid User.
 */
function resonest_dash_overview( $uid ) {
	$u       = get_userdata( $uid );
	$rating  = resonest_rating( $uid );
	$live    = resonest_user_can( 'sell' ) ? count( get_posts( array( 'post_type' => 'rn_listing', 'author' => $uid, 'post_status' => 'publish', 'fields' => 'ids', 'numberposts' => -1 ) ) ) : 0;
	$pending = resonest_user_can( 'sell' ) ? count( get_posts( array( 'post_type' => array( 'rn_listing', 'rn_service' ), 'author' => $uid, 'post_status' => 'pending', 'fields' => 'ids', 'numberposts' => -1 ) ) ) : 0;
	$todo    = array();
	foreach ( resonest_user_deals( $uid, 'all', resonest_open_statuses() ) as $id ) {
		if ( resonest_deal_actions( $id, $uid ) ) {
			$todo[] = $id;
		}
	}
	/* translators: %s: first name */
	echo '<h1 class="rn-dash__title">' . esc_html( sprintf( __( 'Hello, %s', 'resonest-core' ), $u->first_name ? $u->first_name : $u->display_name ) ) . '</h1>';
	?>
	<ul class="rn-stats">
		<li><strong><?php echo esc_html( count( $todo ) ); ?></strong> <?php esc_html_e( 'deals waiting for you', 'resonest-core' ); ?></li>
		<li><strong><?php echo esc_html( resonest_unread_count( $uid ) ); ?></strong> <?php esc_html_e( 'unread messages', 'resonest-core' ); ?></li>
		<?php if ( resonest_user_can( 'sell' ) ) : ?>
			<li><strong><?php echo esc_html( $live ); ?></strong> <?php esc_html_e( 'live listings', 'resonest-core' ); ?><?php if ( $pending ) { /* translators: %d: count */ echo ' <span class="rn-muted">' . esc_html( sprintf( __( '(%d in review)', 'resonest-core' ), $pending ) ) . '</span>'; } ?></li>
		<?php endif; ?>
		<li><strong><?php echo $rating['count'] ? esc_html( number_format_i18n( $rating['avg'], 1 ) ) : '–'; ?></strong> <?php /* translators: %d: count */ echo esc_html( sprintf( _n( 'rating from %d review', 'rating from %d reviews', $rating['count'], 'resonest-core' ), $rating['count'] ) ); ?></li>
	</ul>

	<section class="rn-dash__section">
		<h2><?php esc_html_e( 'Waiting for you', 'resonest-core' ); ?></h2>
		<?php if ( $todo ) : ?>
			<?php foreach ( array_slice( $todo, 0, 6 ) as $id ) { resonest_render_deal( $id, $uid ); } ?>
		<?php else : ?>
			<p class="rn-empty-line"><?php esc_html_e( 'Nothing needs your reply right now.', 'resonest-core' ); ?> <a href="<?php echo esc_url( get_post_type_archive_link( 'rn_listing' ) ); ?>"><?php esc_html_e( 'Browse instruments', 'resonest-core' ); ?></a></p>
		<?php endif; ?>
	</section>

	<section class="rn-dash__section rn-dash__next">
		<h2><?php esc_html_e( 'Next steps', 'resonest-core' ); ?></h2>
		<ul class="rn-checklist">
			<?php $has_photo = (bool) get_user_meta( $uid, '_rn_avatar', true ); ?>
			<li class="<?php echo $has_photo ? 'is-done' : ''; ?>"><a href="<?php echo esc_url( resonest_dashboard_url( 'settings' ) ); ?>"><?php esc_html_e( 'Add a profile photo and a short bio', 'resonest-core' ); ?></a></li>
			<?php $v = get_user_meta( $uid, '_rn_verified', true ); ?>
			<li class="<?php echo 'verified' === $v ? 'is-done' : ''; ?>"><a href="<?php echo esc_url( resonest_dashboard_url( 'settings' ) . '#rn-verify' ); ?>"><?php echo 'pending' === $v ? esc_html__( 'ID check requested. We will call you soon.', 'resonest-core' ) : esc_html__( 'Get the ID verified badge', 'resonest-core' ); ?></a></li>
			<?php if ( resonest_user_can( 'sell' ) ) : ?>
				<li class="<?php echo $live ? 'is-done' : ''; ?>"><a href="<?php echo esc_url( resonest_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'List an instrument', 'resonest-core' ); ?></a></li>
			<?php else : ?>
				<li><?php resonest_upgrade_button( 'seller', __( 'Turn on selling', 'resonest-core' ) ); ?></li>
			<?php endif; ?>
			<?php if ( ! resonest_user_can( 'provide' ) ) : ?>
				<li><?php resonest_upgrade_button( 'pro', __( 'Offer pro services (setups, repairs, lessons)', 'resonest-core' ) ); ?></li>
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
function resonest_upgrade_button( $to, $label ) {
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="rn-inline-form">
		<input type="hidden" name="action" value="resonest_upgrade">
		<input type="hidden" name="rn_to" value="<?php echo esc_attr( $to ); ?>">
		<?php wp_nonce_field( 'resonest_upgrade', 'rn_nonce' ); ?>
		<button type="submit" class="rn-linkbtn"><?php echo esc_html( $label ); ?></button>
	</form>
	<?php
}

/**
 * Deals tab.
 *
 * @param int $uid User.
 */
function resonest_dash_deals( $uid ) {
	$deal = isset( $_GET['deal'] ) ? absint( $_GET['deal'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $deal && 'rn_deal' === get_post_type( $deal ) ) {
		$d = resonest_deal( $deal );
		if ( in_array( $uid, array( $d['buyer'], $d['seller'] ), true ) ) {
			echo '<p><a href="' . esc_url( resonest_dashboard_url( 'deals' ) ) . '">' . esc_html__( 'All deals and bookings', 'resonest-core' ) . '</a></p>';
			resonest_render_deal( $deal, $uid, true );
			return;
		}
	}
	$side  = isset( $_GET['side'] ) ? sanitize_key( $_GET['side'] ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification
	$state = isset( $_GET['state'] ) ? sanitize_key( $_GET['state'] ) : 'open'; // phpcs:ignore WordPress.Security.NonceVerification
	$ids   = resonest_user_deals( $uid, $side, 'open' === $state ? resonest_open_statuses() : array( 'completed', 'declined', 'cancelled', 'expired' ) );
	echo '<h1 class="rn-dash__title">' . esc_html__( 'Deals and bookings', 'resonest-core' ) . '</h1>';
	echo '<div class="rn-filters-inline">';
	foreach ( array( 'all' => __( 'All', 'resonest-core' ), 'buying' => __( 'Buying and booking', 'resonest-core' ), 'selling' => __( 'Selling and providing', 'resonest-core' ) ) as $k => $v ) {
		printf( '<a class="rn-chip" href="%1$s" %2$s>%3$s</a>', esc_url( resonest_dashboard_url( 'deals', array( 'side' => $k, 'state' => $state ) ) ), $side === $k ? 'aria-current="true"' : '', esc_html( $v ) );
	}
	echo '<span class="rn-sep"></span>';
	foreach ( array( 'open' => __( 'In progress', 'resonest-core' ), 'closed' => __( 'Finished', 'resonest-core' ) ) as $k => $v ) {
		printf( '<a class="rn-chip" href="%1$s" %2$s>%3$s</a>', esc_url( resonest_dashboard_url( 'deals', array( 'side' => $side, 'state' => $k ) ) ), $state === $k ? 'aria-current="true"' : '', esc_html( $v ) );
	}
	echo '</div>';
	if ( ! $ids ) {
		echo '<div class="rn-empty"><p>' . esc_html__( 'No deals here yet. When you buy, make an offer or book a play-test, it shows up here.', 'resonest-core' ) . '</p><p><a class="rn-btn" href="' . esc_url( get_post_type_archive_link( 'rn_listing' ) ) . '">' . esc_html__( 'Browse instruments', 'resonest-core' ) . '</a></p></div>';
		return;
	}
	foreach ( $ids as $id ) {
		resonest_render_deal( $id, $uid );
	}
}

/**
 * Messages tab.
 *
 * @param int $uid User.
 */
function resonest_dash_messages( $uid ) {
	$thread  = isset( $_GET['thread'] ) ? sanitize_text_field( wp_unslash( $_GET['thread'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$threads = resonest_threads( $uid );
	echo '<h1 class="rn-dash__title">' . esc_html__( 'Messages', 'resonest-core' ) . '</h1>';
	echo '<div class="rn-inbox' . ( $thread ? ' has-thread' : '' ) . '">';
	echo '<ul class="rn-inbox__list">';
	if ( ! $threads ) {
		echo '<li class="rn-empty-line">' . esc_html__( 'No messages yet. Ask a seller a question from any listing.', 'resonest-core' ) . '</li>';
	}
	foreach ( $threads as $t ) {
		list( $obj, $other ) = resonest_thread_parts( $t->thread, $uid );
		printf(
			'<li><a href="%1$s" %2$s class="%3$s">%4$s<span class="rn-inbox__who"><strong>%5$s</strong><span class="rn-inbox__item">%6$s</span><span class="rn-inbox__snip">%7$s</span></span>%8$s</a></li>',
			esc_url( resonest_dashboard_url( 'messages', array( 'thread' => $t->thread ) ) ),
			$thread === $t->thread ? 'aria-current="true"' : '',
			$t->unread ? 'is-unread' : '',
			get_avatar( $other, 40, '', '', array( 'class' => 'rn-avatar' ) ),
			esc_html( resonest_member_name( $other ) ),
			esc_html( $obj ? get_the_title( $obj ) : __( 'Direct message', 'resonest-core' ) ),
			esc_html( wp_trim_words( $t->body, 10, '…' ) ),
			$t->unread ? '<span class="rn-count">' . esc_html( $t->unread ) . '</span>' : ''
		);
	}
	echo '</ul><div class="rn-inbox__thread">';
	if ( $thread ) {
		$rows = resonest_thread_messages( $thread, $uid );
		list( $obj, $other ) = resonest_thread_parts( $thread, $uid );
		if ( ! $rows && ! $other ) {
			echo '<p class="rn-empty-line">' . esc_html__( 'Conversation not found.', 'resonest-core' ) . '</p>';
		} else {
			resonest_mark_read( $thread, $uid );
			echo '<header class="rn-thread__head"><a class="rn-thread__back" href="' . esc_url( resonest_dashboard_url( 'messages' ) ) . '">' . esc_html__( 'All messages', 'resonest-core' ) . '</a>';
			echo '<p><strong><a href="' . esc_url( resonest_member_url( $other ) ) . '">' . esc_html( resonest_member_name( $other ) ) . '</a></strong>';
			if ( $obj ) {
				echo '<br><a href="' . esc_url( get_permalink( $obj ) ) . '">' . esc_html( get_the_title( $obj ) ) . '</a>';
			}
			echo '</p></header>';
			$last = $rows ? (int) end( $rows )->id : 0;
			echo '<ol class="rn-thread" data-rn-thread="' . esc_attr( $thread ) . '" data-last="' . esc_attr( $last ) . '" aria-live="polite">' . resonest_render_messages( $rows, $uid ) . '</ol><span id="rn-latest"></span>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( ! resonest_have_deal( $uid, $other ) ) {
				echo '<p class="rn-help">' . esc_html__( 'For your safety, phone numbers, emails and links are hidden until you agree a deal. Never pay outside Resonest.', 'resonest-core' ) . '</p>';
			}
			resonest_message_form( $other, $obj, __( 'Write a reply', 'resonest-core' ) );
		}
	} else {
		echo '<p class="rn-empty-line">' . esc_html__( 'Choose a conversation.', 'resonest-core' ) . '</p>';
	}
	echo '</div></div>';
}

/**
 * Saved tab.
 *
 * @param int $uid User.
 */
function resonest_dash_saved( $uid ) {
	echo '<h1 class="rn-dash__title">' . esc_html__( 'Saved instruments', 'resonest-core' ) . '</h1>';
	$ids = resonest_saved_ids( $uid );
	if ( ! $ids ) {
		echo '<div class="rn-empty"><p>' . esc_html__( 'Tap the heart on any listing to keep it here. We show price drops and sales on saved items.', 'resonest-core' ) . '</p><p><a class="rn-btn" href="' . esc_url( get_post_type_archive_link( 'rn_listing' ) ) . '">' . esc_html__( 'Browse instruments', 'resonest-core' ) . '</a></p></div>';
		return;
	}
	$q = new WP_Query(
		array(
			'post_type'      => 'rn_listing',
			'post__in'       => array_reverse( $ids ),
			'orderby'        => 'post__in',
			'posts_per_page' => 48,
		)
	);
	echo '<div class="rn-grid rn-grid--cards">';
	while ( $q->have_posts() ) {
		$q->the_post();
		resonest_listing_card( get_the_ID() );
	}
	wp_reset_postdata();
	echo '</div>';
}

/**
 * Card output: the theme can provide its own template part; this is the fallback.
 *
 * @param int $id Listing.
 */
function resonest_listing_card( $id ) {
	if ( locate_template( 'template-parts/listing-card.php' ) ) {
		get_template_part( 'template-parts/listing-card', null, array( 'id' => $id ) );
		return;
	}
	$l = resonest_listing( $id );
	printf( '<article class="rn-card"><a href="%1$s">%2$s<h3>%3$s</h3></a><p>%4$s</p></article>', esc_url( get_permalink( $id ) ), get_the_post_thumbnail( $id, 'rn-card' ), esc_html( get_the_title( $id ) ), esc_html( resonest_money( $l['price'] ) ) );
}

/**
 * Listings tab.
 *
 * @param int $uid User.
 */
function resonest_dash_listings( $uid ) {
	echo '<div class="rn-dash__head"><h1 class="rn-dash__title">' . esc_html__( 'Your listings', 'resonest-core' ) . '</h1><a class="rn-btn rn-btn--primary" href="' . esc_url( resonest_page_url( 'sell' ) ) . '">' . esc_html__( 'List an instrument', 'resonest-core' ) . '</a></div>';
	$posts = get_posts(
		array(
			'post_type'   => 'rn_listing',
			'author'      => $uid,
			'post_status' => array( 'publish', 'pending', 'draft', 'rn_rejected' ),
			'numberposts' => 100,
		)
	);
	if ( ! $posts ) {
		echo '<div class="rn-empty"><p>' . esc_html__( 'You have not listed anything yet. Listing is free; you pay a fee only when it sells.', 'resonest-core' ) . '</p></div>';
		return;
	}
	$labels = array(
		'publish'     => __( 'Live', 'resonest-core' ),
		'pending'     => __( 'In review', 'resonest-core' ),
		'draft'       => __( 'Draft or paused', 'resonest-core' ),
		'rn_rejected' => __( 'Changes requested', 'resonest-core' ),
	);
	echo '<table class="rn-table"><thead><tr><th scope="col">' . esc_html__( 'Listing', 'resonest-core' ) . '</th><th scope="col">' . esc_html__( 'Price', 'resonest-core' ) . '</th><th scope="col">' . esc_html__( 'Status', 'resonest-core' ) . '</th><th scope="col">' . esc_html__( 'Views and saves', 'resonest-core' ) . '</th><th scope="col"><span class="screen-reader-text">' . esc_html__( 'Actions', 'resonest-core' ) . '</span></th></tr></thead><tbody>';
	foreach ( $posts as $p ) {
		$l      = resonest_listing( $p->ID );
		$status = $l['sold'] ? __( 'Sold', 'resonest-core' ) : ( get_post_meta( $p->ID, '_rn_reserved', true ) ? __( 'Reserved', 'resonest-core' ) : ( $labels[ $p->post_status ] ?? $p->post_status ) );
		echo '<tr><td class="rn-table__item">' . get_the_post_thumbnail( $p->ID, 'thumbnail' ) . '<a href="' . esc_url( get_permalink( $p->ID ) ) . '">' . esc_html( $p->post_title ) . '</a>';
		if ( 'rn_rejected' === $p->post_status && $l['reject'] ) {
			echo '<br><span class="rn-help">' . esc_html( $l['reject'] ) . '</span>';
		}
		echo '</td><td data-label="' . esc_attr__( 'Price', 'resonest-core' ) . '">' . esc_html( resonest_money( $l['price'] ) ) . '</td>';
		echo '<td data-label="' . esc_attr__( 'Status', 'resonest-core' ) . '"><span class="rn-status rn-status--' . esc_attr( $l['sold'] ? 'completed' : $p->post_status ) . '">' . esc_html( $status ) . '</span></td>';
		echo '<td data-label="' . esc_attr__( 'Views and saves', 'resonest-core' ) . '">' . esc_html( (int) $l['views'] . ' / ' . resonest_save_count( $p->ID ) ) . '</td><td class="rn-table__actions">';
		echo '<a class="rn-btn rn-btn--small" href="' . esc_url( resonest_page_url( 'sell', array( 'listing' => $p->ID ) ) ) . '">' . esc_html__( 'Edit', 'resonest-core' ) . '</a> ';
		$acts = array();
		if ( 'publish' === $p->post_status ) {
			$acts = $l['sold'] ? array( 'relist' => __( 'Relist', 'resonest-core' ) ) : array( 'sold' => __( 'Mark sold', 'resonest-core' ), 'pause' => __( 'Pause', 'resonest-core' ) );
		}
		$acts['delete'] = __( 'Delete', 'resonest-core' );
		foreach ( $acts as $do => $label ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="rn-inline-form"' . ( 'delete' === $do ? ' data-rn-confirm="' . esc_attr__( 'Delete this listing? This cannot be undone.', 'resonest-core' ) . '"' : '' ) . '><input type="hidden" name="action" value="resonest_listing_action"><input type="hidden" name="listing_id" value="' . esc_attr( $p->ID ) . '"><input type="hidden" name="rn_do" value="' . esc_attr( $do ) . '">';
			wp_nonce_field( 'resonest_listing_action_' . $p->ID, 'rn_nonce' );
			echo '<button class="rn-linkbtn" type="submit">' . esc_html( $label ) . '</button></form> ';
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
function resonest_dash_services( $uid ) {
	$edit = isset( $_GET['edit'] ) ? sanitize_text_field( wp_unslash( $_GET['edit'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $edit ) {
		$id = 'new' === $edit ? 0 : absint( $edit );
		if ( $id && ( 'rn_service' !== get_post_type( $id ) || (int) get_post_field( 'post_author', $id ) !== $uid ) ) {
			echo '<p class="rn-notice rn-notice--error">' . esc_html__( 'You can only edit your own services.', 'resonest-core' ) . '</p>';
			return;
		}
		echo '<p><a href="' . esc_url( resonest_dashboard_url( 'services' ) ) . '">' . esc_html__( 'All your services', 'resonest-core' ) . '</a></p>';
		echo '<h1 class="rn-dash__title">' . ( $id ? esc_html__( 'Edit service', 'resonest-core' ) : esc_html__( 'New service', 'resonest-core' ) ) . '</h1>';
		resonest_service_form( $id );
		return;
	}
	echo '<div class="rn-dash__head"><h1 class="rn-dash__title">' . esc_html__( 'Your services', 'resonest-core' ) . '</h1><a class="rn-btn rn-btn--primary" href="' . esc_url( resonest_dashboard_url( 'services', array( 'edit' => 'new' ) ) ) . '">' . esc_html__( 'Add a service', 'resonest-core' ) . '</a></div>';
	$posts = get_posts(
		array(
			'post_type'   => 'rn_service',
			'author'      => $uid,
			'post_status' => array( 'publish', 'pending', 'draft', 'rn_rejected' ),
			'numberposts' => 50,
		)
	);
	if ( ! $posts ) {
		echo '<div class="rn-empty"><p>' . esc_html__( 'Add your first service. Most pros start with one service and three packages.', 'resonest-core' ) . '</p></div>';
		return;
	}
	echo '<table class="rn-table"><tbody>';
	foreach ( $posts as $p ) {
		echo '<tr><td class="rn-table__item">' . get_the_post_thumbnail( $p->ID, 'thumbnail' ) . '<a href="' . esc_url( get_permalink( $p->ID ) ) . '">' . esc_html( $p->post_title ) . '</a></td><td>' . esc_html__( 'From', 'resonest-core' ) . ' ' . esc_html( resonest_money( resonest_service_from( $p->ID ) ) ) . '</td><td><span class="rn-status rn-status--' . esc_attr( $p->post_status ) . '">' . esc_html( 'publish' === $p->post_status ? __( 'Live', 'resonest-core' ) : ( 'pending' === $p->post_status ? __( 'In review', 'resonest-core' ) : __( 'Not live', 'resonest-core' ) ) ) . '</span></td><td class="rn-table__actions"><a class="rn-btn rn-btn--small" href="' . esc_url( resonest_dashboard_url( 'services', array( 'edit' => $p->ID ) ) ) . '">' . esc_html__( 'Edit', 'resonest-core' ) . '</a></td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Reviews tab.
 *
 * @param int $uid User.
 */
function resonest_dash_reviews( $uid ) {
	echo '<h1 class="rn-dash__title">' . esc_html__( 'Reviews about you', 'resonest-core' ) . '</h1>';
	$res = resonest_get_reviews(
		array(
			'reviewee' => $uid,
			'per_page' => 50,
		)
	);
	if ( ! $res['rows'] ) {
		echo '<div class="rn-empty"><p>' . esc_html__( 'Reviews appear after a completed deal. Both sides can review each other.', 'resonest-core' ) . '</p></div>';
		return;
	}
	foreach ( $res['rows'] as $r ) {
		resonest_render_review( $r );
		if ( ! $r->reply ) {
			?>
			<details class="rn-reply-box"><summary><?php esc_html_e( 'Reply publicly', 'resonest-core' ); ?></summary>
				<form class="rn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="resonest_review_reply"><input type="hidden" name="review_id" value="<?php echo esc_attr( $r->id ); ?>">
					<?php wp_nonce_field( 'resonest_reply_' . $r->id, 'rn_nonce' ); ?>
					<p class="rn-field"><label><?php esc_html_e( 'Your reply', 'resonest-core' ); ?><textarea name="reply" rows="2" maxlength="800" required></textarea></label></p>
					<button class="rn-btn rn-btn--small" type="submit"><?php esc_html_e( 'Post reply', 'resonest-core' ); ?></button>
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
function resonest_dash_settings( $uid ) {
	$u      = get_userdata( $uid );
	$notify = wp_parse_args( (array) get_user_meta( $uid, '_rn_notify', true ), array( 'messages' => 1, 'deals' => 1 ) );
	$v      = get_user_meta( $uid, '_rn_verified', true );
	echo '<h1 class="rn-dash__title">' . esc_html__( 'Profile and settings', 'resonest-core' ) . '</h1>';
	?>
	<form class="rn-form rn-panel" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="resonest_profile">
		<?php wp_nonce_field( 'resonest_profile', 'rn_nonce' ); ?>
		<div class="rn-profile-photo"><?php echo get_avatar( $uid, 96, '', '', array( 'class' => 'rn-avatar' ) ); ?>
			<p class="rn-field"><label for="rn-avatar"><?php esc_html_e( 'Profile photo', 'resonest-core' ); ?></label><input id="rn-avatar" type="file" name="rn_avatar" accept="image/jpeg,image/png,image/webp"></p></div>
		<div class="rn-grid-2">
			<p class="rn-field"><label for="rn-pname"><?php esc_html_e( 'Your name', 'resonest-core' ); ?></label><input id="rn-pname" name="rn_name" type="text" maxlength="60" value="<?php echo esc_attr( $u->display_name ); ?>"></p>
			<p class="rn-field"><label for="rn-pcity"><?php esc_html_e( 'Town or city', 'resonest-core' ); ?></label><input id="rn-pcity" name="rn_city" type="text" maxlength="60" value="<?php echo esc_attr( get_user_meta( $uid, '_rn_city', true ) ); ?>"></p>
		</div>
		<?php if ( resonest_user_can( 'sell' ) ) : ?>
			<div class="rn-grid-2">
				<p class="rn-field"><label for="rn-pshop"><?php esc_html_e( 'Shop or workshop name (optional)', 'resonest-core' ); ?></label><input id="rn-pshop" name="rn_shop" type="text" maxlength="60" value="<?php echo esc_attr( get_user_meta( $uid, '_rn_shop', true ) ); ?>"></p>
				<p class="rn-field"><label for="rn-ptag"><?php esc_html_e( 'One-line description', 'resonest-core' ); ?></label><input id="rn-ptag" name="rn_tagline" type="text" maxlength="80" value="<?php echo esc_attr( get_user_meta( $uid, '_rn_tagline', true ) ); ?>"></p>
			</div>
		<?php endif; ?>
		<p class="rn-field"><label for="rn-pbio"><?php esc_html_e( 'About you', 'resonest-core' ); ?></label><textarea id="rn-pbio" name="rn_bio" rows="4" maxlength="1200"><?php echo esc_textarea( get_user_meta( $uid, '_rn_bio', true ) ); ?></textarea>
			<span class="rn-help"><?php esc_html_e( 'What you play, how long you have been playing, and how you look after your gear.', 'resonest-core' ); ?></span></p>
		<fieldset class="rn-field"><legend><?php esc_html_e( 'Email me about', 'resonest-core' ); ?></legend>
			<label><input type="checkbox" name="rn_notify_messages" value="1" <?php checked( $notify['messages'], 1 ); ?>> <?php esc_html_e( 'New messages', 'resonest-core' ); ?></label>
			<label><input type="checkbox" name="rn_notify_deals" value="1" <?php checked( $notify['deals'], 1 ); ?>> <?php esc_html_e( 'Deal and booking updates', 'resonest-core' ); ?></label>
		</fieldset>
		<button class="rn-btn rn-btn--primary" type="submit"><?php esc_html_e( 'Save profile', 'resonest-core' ); ?></button>
	</form>

	<section class="rn-panel" id="rn-verify">
		<h2><?php esc_html_e( 'ID verified badge', 'resonest-core' ); ?></h2>
		<?php if ( 'verified' === $v ) : ?>
			<p><?php esc_html_e( 'Your ID is verified. The badge shows on your profile and listings.', 'resonest-core' ); ?></p>
		<?php elseif ( 'pending' === $v ) : ?>
			<p><?php esc_html_e( 'Your request is with our team. We will call you to confirm your ID, usually within two working days.', 'resonest-core' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'Verified members get more replies. A moderator calls you and checks a photo ID over video. Your phone number is never shown to other members.', 'resonest-core' ); ?></p>
			<form class="rn-form rn-inline-fields" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="resonest_verify">
				<?php wp_nonce_field( 'resonest_verify', 'rn_nonce' ); ?>
				<p class="rn-field"><label for="rn-phone"><?php esc_html_e( 'Phone number', 'resonest-core' ); ?></label><input id="rn-phone" name="rn_phone" type="tel" autocomplete="tel" required></p>
				<button class="rn-btn" type="submit"><?php esc_html_e( 'Request ID check', 'resonest-core' ); ?></button>
			</form>
		<?php endif; ?>
	</section>
	<?php
}
