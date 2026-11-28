<?php
/**
 * Admin screens for the custom tables: Cairnwild → Messages / Subscribers / Stock alerts,
 * plus a dashboard "Store desk" widget.
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/**
 * Screen definitions.
 *
 * @return array
 */
function cairnwild_admin_screens() {
	return array(
		'cairnwild-messages'     => array(
			'table'    => 'messages',
			'title'    => __( 'Messages', 'cairnwild-core' ),
			'singular' => 'message',
			'columns'  => array(
				'name'       => __( 'From', 'cairnwild-core' ),
				'topic'      => __( 'Topic', 'cairnwild-core' ),
				'message'    => __( 'Message', 'cairnwild-core' ),
				'status'     => __( 'Status', 'cairnwild-core' ),
				'created_at' => __( 'Received', 'cairnwild-core' ),
			),
			'sortable' => array( 'name', 'topic', 'status', 'created_at' ),
			'search'   => array( 'name', 'email', 'message', 'order_ref' ),
			'statuses' => cairnwild_message_statuses(),
			'bulk'     => array(
				'mark_read'     => __( 'Mark as read', 'cairnwild-core' ),
				'mark_replied'  => __( 'Mark as replied', 'cairnwild-core' ),
				'mark_archived' => __( 'Archive', 'cairnwild-core' ),
				'delete'        => __( 'Delete permanently', 'cairnwild-core' ),
			),
		),
		'cairnwild-subscribers'  => array(
			'table'    => 'subscribers',
			'title'    => __( 'Trail Mail subscribers', 'cairnwild-core' ),
			'singular' => 'subscriber',
			'columns'  => array(
				'email'           => __( 'Email', 'cairnwild-core' ),
				'status'          => __( 'Status', 'cairnwild-core' ),
				'source'          => __( 'Source', 'cairnwild-core' ),
				'created_at'      => __( 'Subscribed', 'cairnwild-core' ),
				'unsubscribed_at' => __( 'Unsubscribed', 'cairnwild-core' ),
			),
			'sortable' => array( 'email', 'status', 'source', 'created_at' ),
			'search'   => array( 'email' ),
			'statuses' => array(
				'subscribed'   => __( 'Subscribed', 'cairnwild-core' ),
				'unsubscribed' => __( 'Unsubscribed', 'cairnwild-core' ),
			),
			'bulk'     => array(
				'mark_unsubscribed' => __( 'Unsubscribe', 'cairnwild-core' ),
				'mark_subscribed'   => __( 'Re-subscribe', 'cairnwild-core' ),
				'delete'            => __( 'Delete permanently', 'cairnwild-core' ),
			),
		),
		'cairnwild-stock-alerts' => array(
			'table'    => 'stock_alerts',
			'title'    => __( 'Back-in-stock alerts', 'cairnwild-core' ),
			'singular' => 'alert',
			'columns'  => array(
				'product_id'  => __( 'Product', 'cairnwild-core' ),
				'email'       => __( 'Email', 'cairnwild-core' ),
				'status'      => __( 'Status', 'cairnwild-core' ),
				'created_at'  => __( 'Requested', 'cairnwild-core' ),
				'notified_at' => __( 'Emailed', 'cairnwild-core' ),
			),
			'sortable' => array( 'product_id', 'email', 'status', 'created_at' ),
			'search'   => array( 'email' ),
			'statuses' => array(
				'waiting'  => __( 'Waiting', 'cairnwild-core' ),
				'notified' => __( 'Notified', 'cairnwild-core' ),
			),
			'bulk'     => array(
				'mark_waiting' => __( 'Re-arm (waiting)', 'cairnwild-core' ),
				'delete'       => __( 'Delete permanently', 'cairnwild-core' ),
			),
		),
	);
}

/**
 * Generic list table over one custom table.
 */
class Cairnwild_DB_List_Table extends WP_List_Table {

	/**
	 * Screen config.
	 *
	 * @var array
	 */
	protected $cfg;

	/**
	 * Page slug.
	 *
	 * @var string
	 */
	protected $page;

	/**
	 * Constructor.
	 *
	 * @param string $page Page slug.
	 * @param array  $cfg  Config.
	 */
	public function __construct( $page, $cfg ) {
		$this->cfg  = $cfg;
		$this->page = $page;
		parent::__construct(
			array(
				'singular' => $cfg['singular'],
				'plural'   => $cfg['singular'] . 's',
				'ajax'     => false,
			)
		);
	}

	/**
	 * Columns.
	 *
	 * @return array
	 */
	public function get_columns() {
		return array( 'cb' => '<input type="checkbox">' ) + $this->cfg['columns'];
	}

	/**
	 * Sortable.
	 *
	 * @return array
	 */
	protected function get_sortable_columns() {
		$out = array();
		foreach ( $this->cfg['sortable'] as $col ) {
			$out[ $col ] = array( $col, 'created_at' === $col );
		}
		return $out;
	}

	/**
	 * Bulk actions.
	 *
	 * @return array
	 */
	protected function get_bulk_actions() {
		return $this->cfg['bulk'];
	}

	/**
	 * Status filter links.
	 *
	 * @return array
	 */
	protected function get_views() {
		$current = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$base    = admin_url( 'admin.php?page=' . $this->page );
		$views   = array(
			'all' => sprintf( '<a href="%s"%s>%s <span class="count">(%d)</span></a>', esc_url( $base ), '' === $current ? ' class="current"' : '', esc_html__( 'All', 'cairnwild-core' ), cairnwild_db_count( $this->cfg['table'] ) ),
		);
		foreach ( $this->cfg['statuses'] as $key => $label ) {
			$views[ $key ] = sprintf( '<a href="%s"%s>%s <span class="count">(%d)</span></a>', esc_url( add_query_arg( 'status', $key, $base ) ), $current === $key ? ' class="current"' : '', esc_html( $label ), cairnwild_db_count( $this->cfg['table'], $key ) );
		}
		return $views;
	}

	/**
	 * Query rows.
	 */
	public function prepare_items() {
		global $wpdb;
		$table    = cairnwild_table( $this->cfg['table'] );
		$per_page = 25;
		$paged    = $this->get_pagenum();
		$where    = array( '1=1' );
		$args     = array();

		// phpcs:disable WordPress.Security.NonceVerification
		$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
		if ( $status && isset( $this->cfg['statuses'][ $status ] ) ) {
			$where[] = 'status = %s';
			$args[]  = $status;
		}
		$s = isset( $_REQUEST['s'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['s'] ) ) : '';
		if ( '' !== $s ) {
			$like  = '%' . $wpdb->esc_like( $s ) . '%';
			$parts = array();
			foreach ( $this->cfg['search'] as $col ) {
				$parts[] = "{$col} LIKE %s";
				$args[]  = $like;
			}
			$where[] = '(' . implode( ' OR ', $parts ) . ')';
		}
		$orderby = isset( $_GET['orderby'] ) && in_array( $_GET['orderby'], $this->cfg['sortable'], true ) ? sanitize_key( $_GET['orderby'] ) : 'created_at';
		$order   = isset( $_GET['order'] ) && 'asc' === strtolower( sanitize_key( $_GET['order'] ) ) ? 'ASC' : 'DESC';
		// phpcs:enable

		$where_sql = implode( ' AND ', $where );
		$count_sql = "SELECT COUNT(*) FROM {$table} WHERE {$where_sql}";
		$total     = (int) ( $args ? $wpdb->get_var( $wpdb->prepare( $count_sql, $args ) ) : $wpdb->get_var( $count_sql ) ); // phpcs:ignore WordPress.DB.PreparedSQL

		$sql         = "SELECT * FROM {$table} WHERE {$where_sql} ORDER BY {$orderby} {$order}, id DESC LIMIT %d OFFSET %d";
		$this->items = $wpdb->get_results( $wpdb->prepare( $sql, array_merge( $args, array( $per_page, ( $paged - 1 ) * $per_page ) ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL

		$this->_column_headers = array( $this->get_columns(), array(), $this->get_sortable_columns() );
		$this->set_pagination_args(
			array(
				'total_items' => $total,
				'per_page'    => $per_page,
			)
		);
	}

	/**
	 * Checkbox.
	 *
	 * @param object $item Row.
	 * @return string
	 */
	protected function column_cb( $item ) {
		return sprintf( '<input type="checkbox" name="ids[]" value="%d">', $item->id );
	}

	/**
	 * Row action link.
	 *
	 * @param string $action Action.
	 * @param int    $id     Id.
	 * @param string $label  Label.
	 * @param string $class  CSS class.
	 * @return string
	 */
	protected function action_link( $action, $id, $label, $class = '' ) {
		$url = wp_nonce_url( admin_url( 'admin.php?page=' . $this->page . '&cw_action=' . $action . '&ids[]=' . $id ), 'cairnwild_rows' );
		$js  = 'delete' === $action ? ' onclick="return confirm(\'' . esc_js( __( 'Delete permanently?', 'cairnwild-core' ) ) . '\')"' : '';
		return sprintf( '<a href="%s" class="%s"%s>%s</a>', esc_url( $url ), esc_attr( $class ), $js, esc_html( $label ) );
	}

	/**
	 * Status pill.
	 *
	 * @param string $status Status.
	 * @return string
	 */
	protected function pill( $status ) {
		$colors = array( 'new' => '#b26200', 'subscribed' => '#1e7a3c', 'waiting' => '#b26200', 'replied' => '#1e7a3c', 'notified' => '#1e7a3c', 'unsubscribed' => '#b32d2e' );
		$label  = isset( $this->cfg['statuses'][ $status ] ) ? $this->cfg['statuses'][ $status ] : $status;
		return sprintf( '<strong style="color:%s">%s</strong>', esc_attr( isset( $colors[ $status ] ) ? $colors[ $status ] : '#555' ), esc_html( $label ) );
	}

	/**
	 * Default cell.
	 *
	 * @param object $item Row.
	 * @param string $col  Column.
	 * @return string
	 */
	protected function column_default( $item, $col ) {
		switch ( $col ) {
			case 'status':
				return $this->pill( $item->status );
			case 'created_at':
			case 'unsubscribed_at':
			case 'notified_at':
				return $item->$col ? esc_html( mysql2date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $item->$col ) ) : '—';
			case 'topic':
				$topics = cairnwild_contact_topics();
				return esc_html( isset( $topics[ $item->topic ] ) ? $topics[ $item->topic ] : $item->topic );
			case 'message':
				$excerpt = wp_trim_words( $item->message, 18 );
				return 'new' === $item->status ? '<strong>' . esc_html( $excerpt ) . '</strong>' : esc_html( $excerpt );
			case 'product_id':
				$title = get_the_title( $item->product_id );
				$link  = get_edit_post_link( $item->product_id );
				$stock = function_exists( 'wc_get_product' ) && wc_get_product( $item->product_id ) ? wc_get_product( $item->product_id )->get_stock_status() : '';
				return ( $link ? sprintf( '<a href="%s">%s</a>', esc_url( $link ), esc_html( $title ) ) : esc_html( '#' . $item->product_id ) ) . ( $stock ? ' <span class="description">(' . esc_html( $stock ) . ')</span>' : '' );
			default:
				return isset( $item->$col ) ? esc_html( $item->$col ) : '';
		}
	}

	/**
	 * Primary column for messages.
	 *
	 * @param object $item Row.
	 * @return string
	 */
	protected function column_name( $item ) {
		$view = admin_url( 'admin.php?page=' . $this->page . '&view=' . $item->id );
		$out  = sprintf( '<a href="%s"><strong>%s</strong></a><br><span class="description">%s</span>', esc_url( $view ), esc_html( $item->name ), esc_html( $item->email ) );
		$acts = array(
			'view'   => sprintf( '<a href="%s">%s</a>', esc_url( $view ), esc_html__( 'View', 'cairnwild-core' ) ),
			'reply'  => sprintf( '<a href="mailto:%s">%s</a>', esc_attr( $item->email ), esc_html__( 'Reply', 'cairnwild-core' ) ),
			'delete' => $this->action_link( 'delete', $item->id, __( 'Delete', 'cairnwild-core' ), 'submitdelete' ),
		);
		return $out . $this->row_actions( $acts );
	}

	/**
	 * Primary column for subscribers / alerts.
	 *
	 * @param object $item Row.
	 * @return string
	 */
	protected function column_email( $item ) {
		$acts = array();
		if ( 'subscribers' === $this->cfg['table'] ) {
			$acts['toggle'] = 'subscribed' === $item->status
				? $this->action_link( 'mark_unsubscribed', $item->id, __( 'Unsubscribe', 'cairnwild-core' ) )
				: $this->action_link( 'mark_subscribed', $item->id, __( 'Re-subscribe', 'cairnwild-core' ) );
		}
		$acts['delete'] = $this->action_link( 'delete', $item->id, __( 'Delete', 'cairnwild-core' ), 'submitdelete' );
		return sprintf( '<a href="mailto:%1$s">%1$s</a>', esc_html( $item->email ) ) . $this->row_actions( $acts );
	}

	/**
	 * Empty state.
	 */
	public function no_items() {
		esc_html_e( 'Nothing here yet.', 'cairnwild-core' );
	}
}

/**
 * Register menus.
 */
function cairnwild_admin_menus() {
	$new = cairnwild_db_count( 'messages', 'new' );
	add_submenu_page( 'cairnwild-setup', __( 'Cairnwild setup', 'cairnwild-core' ), __( 'Setup', 'cairnwild-core' ), 'manage_options', 'cairnwild-setup', 'cairnwild_setup_page' );
	foreach ( cairnwild_admin_screens() as $slug => $cfg ) {
		$label = $cfg['title'];
		if ( 'cairnwild-messages' === $slug && $new ) {
			$label .= ' <span class="awaiting-mod">' . absint( $new ) . '</span>';
		} elseif ( 'cairnwild-subscribers' === $slug ) {
			$label = __( 'Subscribers', 'cairnwild-core' );
		} elseif ( 'cairnwild-stock-alerts' === $slug ) {
			$label = __( 'Stock alerts', 'cairnwild-core' );
		}
		$hook = add_submenu_page( 'cairnwild-setup', $cfg['title'], $label, 'manage_options', $slug, 'cairnwild_admin_render' );
		add_action( 'load-' . $hook, 'cairnwild_admin_process' );
	}
}
add_action( 'admin_menu', 'cairnwild_admin_menus', 20 );

/**
 * Current screen slug + config.
 *
 * @return array{0:string,1:array}|array{0:null,1:null}
 */
function cairnwild_admin_current() {
	$page    = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$screens = cairnwild_admin_screens();
	return isset( $screens[ $page ] ) ? array( $page, $screens[ $page ] ) : array( null, null );
}

/**
 * Handle row/bulk actions before output so we can redirect.
 */
function cairnwild_admin_process() {
	list( $page, $cfg ) = cairnwild_admin_current();
	if ( ! $page || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification
	$action = '';
	if ( ! empty( $_REQUEST['cw_action'] ) ) {
		$action = sanitize_key( wp_unslash( $_REQUEST['cw_action'] ) );
		check_admin_referer( 'cairnwild_rows' );
	} elseif ( ! empty( $_POST['action'] ) && '-1' !== $_POST['action'] ) {
		$action = sanitize_key( wp_unslash( $_POST['action'] ) );
		check_admin_referer( 'bulk-' . $cfg['singular'] . 's' );
	} elseif ( ! empty( $_POST['action2'] ) && '-1' !== $_POST['action2'] ) {
		$action = sanitize_key( wp_unslash( $_POST['action2'] ) );
		check_admin_referer( 'bulk-' . $cfg['singular'] . 's' );
	}
	$ids = isset( $_REQUEST['ids'] ) ? array_filter( array_map( 'absint', (array) wp_unslash( $_REQUEST['ids'] ) ) ) : array();
	// phpcs:enable
	if ( ! $action || ! $ids || ! isset( $cfg['bulk'][ $action ] ) ) {
		return;
	}

	global $wpdb;
	$table = cairnwild_table( $cfg['table'] );
	$in    = implode( ',', array_map( 'absint', $ids ) );
	if ( 'delete' === $action ) {
		$wpdb->query( "DELETE FROM {$table} WHERE id IN ({$in})" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	} elseif ( 0 === strpos( $action, 'mark_' ) ) {
		$status = substr( $action, 5 );
		if ( isset( $cfg['statuses'][ $status ] ) ) {
			$extra = '';
			if ( 'subscribers' === $cfg['table'] ) {
				$extra = 'unsubscribed' === $status ? ', unsubscribed_at = NOW()' : ', unsubscribed_at = NULL';
			} elseif ( 'stock_alerts' === $cfg['table'] && 'waiting' === $status ) {
				$extra = ', notified_at = NULL';
			}
			$wpdb->query( $wpdb->prepare( "UPDATE {$table} SET status = %s{$extra} WHERE id IN ({$in})", $status ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}
	}
	wp_safe_redirect( add_query_arg( array( 'page' => $page, 'cw_updated' => count( $ids ) ), admin_url( 'admin.php' ) ) );
	exit;
}

/**
 * Render list or single message.
 */
function cairnwild_admin_render() {
	list( $page, $cfg ) = cairnwild_admin_current();
	if ( ! $page ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification
	if ( 'cairnwild-messages' === $page && ! empty( $_GET['view'] ) ) {
		cairnwild_admin_render_message( absint( $_GET['view'] ) );
		return;
	}
	$table = new Cairnwild_DB_List_Table( $page, $cfg );
	$table->prepare_items();
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php echo esc_html( $cfg['title'] ); ?></h1>
		<?php if ( 'cairnwild-subscribers' === $page ) : ?>
			<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=cairnwild_export_subscribers' ), 'cairnwild_export' ) ); ?>"><?php esc_html_e( 'Download CSV', 'cairnwild-core' ); ?></a>
		<?php endif; ?>
		<hr class="wp-header-end">
		<?php if ( ! empty( $_GET['cw_updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( sprintf( /* translators: %d rows */ _n( '%d item updated.', '%d items updated.', absint( $_GET['cw_updated'] ), 'cairnwild-core' ), absint( $_GET['cw_updated'] ) ) ); ?></p></div>
		<?php endif; ?>
		<?php if ( 'cairnwild-stock-alerts' === $page ) : ?>
			<p class="description"><?php esc_html_e( 'Shoppers who asked to be emailed when an out-of-stock product returns. The email goes out automatically when the product stock status changes to "In stock".', 'cairnwild-core' ); ?></p>
		<?php endif; ?>
		<?php $table->views(); ?>
		<form method="get">
			<input type="hidden" name="page" value="<?php echo esc_attr( $page ); ?>">
			<?php if ( ! empty( $_GET['status'] ) ) : ?>
				<input type="hidden" name="status" value="<?php echo esc_attr( sanitize_key( wp_unslash( $_GET['status'] ) ) ); ?>">
			<?php endif; ?>
			<?php $table->search_box( __( 'Search', 'cairnwild-core' ), 'cw-search' ); ?>
		</form>
		<form method="post">
			<?php $table->display(); ?>
		</form>
	</div>
	<?php
	// phpcs:enable
}

/**
 * Single message view (marks it read).
 *
 * @param int $id Message id.
 */
function cairnwild_admin_render_message( $id ) {
	global $wpdb;
	$table = cairnwild_table( 'messages' );
	$msg   = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$back  = admin_url( 'admin.php?page=cairnwild-messages' );
	if ( ! $msg ) {
		echo '<div class="wrap"><p>' . esc_html__( 'Message not found.', 'cairnwild-core' ) . ' <a href="' . esc_url( $back ) . '">&larr;</a></p></div>';
		return;
	}
	if ( 'new' === $msg->status ) {
		$wpdb->update( $table, array( 'status' => 'read' ), array( 'id' => $id ) );
		$msg->status = 'read';
	}
	$topics   = cairnwild_contact_topics();
	$statuses = cairnwild_message_statuses();
	$act      = function ( $action, $label, $class = 'button' ) use ( $id ) {
		$url = wp_nonce_url( admin_url( 'admin.php?page=cairnwild-messages&cw_action=' . $action . '&ids[]=' . $id ), 'cairnwild_rows' );
		return sprintf( '<a class="%s" href="%s">%s</a>', esc_attr( $class ), esc_url( $url ), esc_html( $label ) );
	};
	$order_link = '';
	if ( $msg->order_ref && function_exists( 'wc_get_order' ) ) {
		$order = wc_get_order( absint( preg_replace( '/\D/', '', $msg->order_ref ) ) );
		if ( $order ) {
			$order_link = sprintf( ' <a href="%s">%s</a>', esc_url( $order->get_edit_order_url() ), esc_html__( 'Open order', 'cairnwild-core' ) );
		}
	}
	$subject = rawurlencode( 'Re: ' . ( isset( $topics[ $msg->topic ] ) ? $topics[ $msg->topic ] : $msg->topic ) );
	?>
	<div class="wrap">
		<h1><a href="<?php echo esc_url( $back ); ?>" style="text-decoration:none">&larr;</a> <?php echo esc_html( sprintf( /* translators: %s name */ __( 'Message from %s', 'cairnwild-core' ), $msg->name ) ); ?></h1>
		<div class="card" style="max-width:820px">
			<table class="form-table" role="presentation">
				<tr><th><?php esc_html_e( 'Email', 'cairnwild-core' ); ?></th><td><a href="mailto:<?php echo esc_attr( $msg->email ); ?>"><?php echo esc_html( $msg->email ); ?></a></td></tr>
				<?php if ( $msg->phone ) : ?>
					<tr><th><?php esc_html_e( 'Phone', 'cairnwild-core' ); ?></th><td><?php echo esc_html( $msg->phone ); ?></td></tr>
				<?php endif; ?>
				<tr><th><?php esc_html_e( 'Topic', 'cairnwild-core' ); ?></th><td><?php echo esc_html( isset( $topics[ $msg->topic ] ) ? $topics[ $msg->topic ] : $msg->topic ); ?></td></tr>
				<?php if ( $msg->order_ref ) : ?>
					<tr><th><?php esc_html_e( 'Order', 'cairnwild-core' ); ?></th><td><?php echo esc_html( $msg->order_ref ) . $order_link; // phpcs:ignore WordPress.Security.EscapeOutput ?></td></tr>
				<?php endif; ?>
				<tr><th><?php esc_html_e( 'Received', 'cairnwild-core' ); ?></th><td><?php echo esc_html( mysql2date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $msg->created_at ) ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Status', 'cairnwild-core' ); ?></th><td><?php echo esc_html( $statuses[ $msg->status ] ?? $msg->status ); ?></td></tr>
			</table>
			<div style="white-space:pre-wrap;font-size:14px;line-height:1.7;padding:14px 16px;background:#f6f7f7;border-radius:6px"><?php echo esc_html( $msg->message ); ?></div>
			<p style="display:flex;gap:8px;flex-wrap:wrap;margin-top:16px">
				<a class="button button-primary" href="mailto:<?php echo esc_attr( $msg->email ); ?>?subject=<?php echo esc_attr( $subject ); ?>"><?php esc_html_e( 'Reply by email', 'cairnwild-core' ); ?></a>
				<?php echo $act( 'mark_replied', __( 'Mark as replied', 'cairnwild-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo $act( 'mark_archived', __( 'Archive', 'cairnwild-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php echo $act( 'delete', __( 'Delete', 'cairnwild-core' ), 'button button-link-delete' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Dashboard widget.
 */
function cairnwild_dashboard_widget() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	wp_add_dashboard_widget(
		'cairnwild_store_desk',
		__( 'Cairnwild store desk', 'cairnwild-core' ),
		function () {
			$pending = get_posts(
				array(
					'post_type'      => 'cw_booking',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'meta_key'       => '_cw_status', // phpcs:ignore WordPress.DB.SlowDBQuery
					'meta_value'     => 'pending', // phpcs:ignore WordPress.DB.SlowDBQuery
				)
			);
			$rows    = array(
				array( __( 'New messages', 'cairnwild-core' ), cairnwild_db_count( 'messages', 'new' ), admin_url( 'admin.php?page=cairnwild-messages&status=new' ) ),
				array( __( 'Bookings to review', 'cairnwild-core' ), count( $pending ), admin_url( 'edit.php?post_type=cw_booking' ) ),
				array( __( 'Trail Mail subscribers', 'cairnwild-core' ), cairnwild_db_count( 'subscribers', 'subscribed' ), admin_url( 'admin.php?page=cairnwild-subscribers' ) ),
				array( __( 'Waiting stock alerts', 'cairnwild-core' ), cairnwild_db_count( 'stock_alerts', 'waiting' ), admin_url( 'admin.php?page=cairnwild-stock-alerts&status=waiting' ) ),
			);
			echo '<ul style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:0">';
			foreach ( $rows as $r ) {
				printf( '<li style="margin:0;padding:12px;border:1px solid #dcdcde;border-radius:6px"><a href="%s" style="text-decoration:none"><strong style="display:block;font-size:22px;line-height:1.2">%d</strong>%s</a></li>', esc_url( $r[2] ), absint( $r[1] ), esc_html( $r[0] ) );
			}
			echo '</ul>';
		}
	);
}
add_action( 'wp_dashboard_setup', 'cairnwild_dashboard_widget' );
