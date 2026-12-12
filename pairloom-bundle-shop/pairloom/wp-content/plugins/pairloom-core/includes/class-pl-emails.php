<?php
/**
 * Email classes. Loaded from the woocommerce_email_classes filter, when WC_Email exists.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared base for the three order update emails.
 */
abstract class PL_Email_Order_Update extends WC_Email {

	/**
	 * Status that triggers this email.
	 *
	 * @var string
	 */
	protected $pl_status = '';

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->customer_email = true;
		$this->template_base  = PAIRLOOM_CORE_DIR . 'templates/';
		$this->template_html  = 'emails/pl-order-update.php';
		$this->template_plain = 'emails/plain/pl-order-update.php';
		$this->placeholders   = array(
			'{order_date}'   => '',
			'{order_number}' => '',
		);
		add_action( 'woocommerce_order_status_' . $this->pl_status . '_notification', array( $this, 'trigger' ), 10, 2 );
		parent::__construct();
	}

	/**
	 * Intro paragraph(s) for the order.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	abstract public function get_intro( $order );

	/**
	 * Optional HTML block (button, tracking).
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public function get_extra_html( $order ) {
		return '';
	}

	/**
	 * Optional plain text block.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public function get_extra_plain( $order ) {
		return '';
	}

	/**
	 * Trigger.
	 *
	 * @param int           $order_id Order ID.
	 * @param WC_Order|bool $order    Order.
	 */
	public function trigger( $order_id, $order = false ) {
		$this->setup_locale();
		if ( $order_id && ! is_a( $order, 'WC_Order' ) ) {
			$order = wc_get_order( $order_id );
		}
		if ( is_a( $order, 'WC_Order' ) ) {
			$this->object                         = $order;
			$this->recipient                      = $order->get_billing_email();
			$this->placeholders['{order_date}']   = wc_format_datetime( $order->get_date_created() );
			$this->placeholders['{order_number}'] = $order->get_order_number();
		}
		if ( $this->is_enabled() && $this->get_recipient() ) {
			$this->send( $this->get_recipient(), $this->get_subject(), $this->get_content(), $this->get_headers(), $this->get_attachments() );
		}
		$this->restore_locale();
	}

	/**
	 * HTML content.
	 *
	 * @return string
	 */
	public function get_content_html() {
		return wc_get_template_html(
			$this->template_html,
			array(
				'order'              => $this->object,
				'email_heading'      => $this->get_heading(),
				'intro'              => $this->get_intro( $this->object ),
				'extra'              => $this->get_extra_html( $this->object ),
				'additional_content' => $this->get_additional_content(),
				'sent_to_admin'      => false,
				'plain_text'         => false,
				'email'              => $this,
			),
			'',
			$this->template_base
		);
	}

	/**
	 * Plain content.
	 *
	 * @return string
	 */
	public function get_content_plain() {
		return wc_get_template_html(
			$this->template_plain,
			array(
				'order'              => $this->object,
				'email_heading'      => $this->get_heading(),
				'intro'              => $this->get_intro( $this->object ),
				'extra'              => $this->get_extra_plain( $this->object ),
				'additional_content' => $this->get_additional_content(),
				'sent_to_admin'      => false,
				'plain_text'         => true,
				'email'              => $this,
			),
			'',
			$this->template_base
		);
	}

	/**
	 * Default additional content.
	 *
	 * @return string
	 */
	public function get_default_additional_content() {
		return __( 'Questions? Just reply to this email. A real person reads every one.', 'pairloom-core' );
	}

	/**
	 * A pill button.
	 *
	 * @param string $url   URL.
	 * @param string $label Label.
	 * @return string
	 */
	protected function button( $url, $label ) {
		return '<p style="margin:0 0 24px"><a href="' . esc_url( $url ) . '" style="display:inline-block;background:#1e5b4a;color:#ffffff;text-decoration:none;font-weight:600;padding:12px 20px;border-radius:999px">' . esc_html( $label ) . '</a></p>';
	}
}

/**
 * Proof ready.
 */
class PL_Email_Proof_Ready extends PL_Email_Order_Update {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id          = 'pl_proof_ready';
		$this->title       = __( 'Pairloom: proof ready', 'pairloom-core' );
		$this->description = __( 'Sent when an order is set to "Proof sent". Includes the proof link and an approve button.', 'pairloom-core' );
		$this->pl_status   = 'pl-proofing';
		parent::__construct();
	}

	/**
	 * Subject.
	 *
	 * @return string
	 */
	public function get_default_subject() {
		return __( 'Your Pairloom proof is ready (order #{order_number})', 'pairloom-core' );
	}

	/**
	 * Heading.
	 *
	 * @return string
	 */
	public function get_default_heading() {
		return __( 'Take a look at your proof', 'pairloom-core' );
	}

	/**
	 * Intro.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public function get_intro( $order ) {
		return sprintf(
			/* translators: %s: first name */
			__( "Hi %s,\n\nA designer has laid out your personalisation. Check names, dates and spelling, then approve it and we start making your Pair. Nothing is printed or engraved until you say yes.", 'pairloom-core' ),
			$order->get_billing_first_name() ? $order->get_billing_first_name() : __( 'there', 'pairloom-core' )
		);
	}

	/**
	 * Buttons.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public function get_extra_html( $order ) {
		$html = '';
		if ( $order->get_meta( '_pl_proof_url' ) ) {
			$html .= $this->button( $order->get_meta( '_pl_proof_url' ), __( 'View your proof', 'pairloom-core' ) );
		}
		$html .= $this->button( pairloom_order_status_link( $order ), __( 'Approve or request changes', 'pairloom-core' ) );
		return $html;
	}

	/**
	 * Plain.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public function get_extra_plain( $order ) {
		$out = '';
		if ( $order->get_meta( '_pl_proof_url' ) ) {
			$out .= __( 'View your proof:', 'pairloom-core' ) . ' ' . $order->get_meta( '_pl_proof_url' ) . "\n";
		}
		return $out . __( 'Approve or request changes:', 'pairloom-core' ) . ' ' . pairloom_order_status_link( $order ) . "\n";
	}
}

/**
 * In the studio.
 */
class PL_Email_Crafting extends PL_Email_Order_Update {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id          = 'pl_crafting';
		$this->title       = __( 'Pairloom: in the studio', 'pairloom-core' );
		$this->description = __( 'Sent when an order is set to "In the studio".', 'pairloom-core' );
		$this->pl_status   = 'pl-crafting';
		parent::__construct();
	}

	/**
	 * Subject.
	 *
	 * @return string
	 */
	public function get_default_subject() {
		return __( 'Your Pair is being made (order #{order_number})', 'pairloom-core' );
	}

	/**
	 * Heading.
	 *
	 * @return string
	 */
	public function get_default_heading() {
		return __( 'Your Pair is in the studio', 'pairloom-core' );
	}

	/**
	 * Intro.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public function get_intro( $order ) {
		$days = 1;
		foreach ( $order->get_items() as $item ) {
			$b    = pairloom_bundle( $item->get_product_id() );
			$pl   = pairloom_item_data( $item );
			$days = max( $days, empty( $pl['rush'] ) && $b ? (int) $b['lead_days'] : 1 );
		}
		return sprintf(
			/* translators: 1: first name, 2: date */
			__( "Hi %1\$s,\n\nGood news: your Pair is now being printed, engraved and packed by hand. We expect to ship it by %2\$s and will email tracking as soon as it leaves the studio.", 'pairloom-core' ),
			$order->get_billing_first_name() ? $order->get_billing_first_name() : __( 'there', 'pairloom-core' ),
			pairloom_ship_by_label( $days )
		);
	}
}

/**
 * Shipped.
 */
class PL_Email_Shipped extends PL_Email_Order_Update {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id          = 'pl_shipped';
		$this->title       = __( 'Pairloom: shipped', 'pairloom-core' );
		$this->description = __( 'Sent when an order is set to "Shipped". Includes the carrier and tracking from the order screen.', 'pairloom-core' );
		$this->pl_status   = 'pl-shipped';
		parent::__construct();
	}

	/**
	 * Subject.
	 *
	 * @return string
	 */
	public function get_default_subject() {
		return __( 'Your Pair is on its way (order #{order_number})', 'pairloom-core' );
	}

	/**
	 * Heading.
	 *
	 * @return string
	 */
	public function get_default_heading() {
		return __( 'It is on its way', 'pairloom-core' );
	}

	/**
	 * Intro.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public function get_intro( $order ) {
		return sprintf(
			/* translators: %s: first name */
			__( "Hi %s,\n\nYour Pair has left the studio. The QR card inside the box opens the digital half, so it is ready to play the moment it is unwrapped.", 'pairloom-core' ),
			$order->get_billing_first_name() ? $order->get_billing_first_name() : __( 'there', 'pairloom-core' )
		);
	}

	/**
	 * Tracking block.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public function get_extra_html( $order ) {
		$tracking = $order->get_meta( '_pl_tracking' );
		if ( ! $tracking ) {
			return '';
		}
		$html = '<p style="margin:0 0 12px"><strong>' . esc_html( trim( $order->get_meta( '_pl_carrier' ) . ' ' . __( 'tracking number:', 'pairloom-core' ) ) ) . '</strong> ' . esc_html( $tracking ) . '</p>';
		if ( $order->get_meta( '_pl_tracking_url' ) ) {
			$html .= $this->button( $order->get_meta( '_pl_tracking_url' ), __( 'Track the parcel', 'pairloom-core' ) );
		}
		return $html;
	}

	/**
	 * Plain.
	 *
	 * @param WC_Order $order Order.
	 * @return string
	 */
	public function get_extra_plain( $order ) {
		$tracking = $order->get_meta( '_pl_tracking' );
		if ( ! $tracking ) {
			return '';
		}
		return trim( $order->get_meta( '_pl_carrier' ) . ' ' . __( 'tracking number:', 'pairloom-core' ) ) . ' ' . $tracking . "\n" . ( $order->get_meta( '_pl_tracking_url' ) ? $order->get_meta( '_pl_tracking_url' ) . "\n" : '' );
	}
}

/**
 * Digital half to the gift recipient.
 */
class PL_Email_Digital_Gift extends WC_Email {

	/**
	 * Line item.
	 *
	 * @var WC_Order_Item_Product|null
	 */
	public $item = null;

	/**
	 * Personalisation.
	 *
	 * @var array
	 */
	public $pl = array();

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id             = 'pl_digital_gift';
		$this->customer_email = true;
		$this->title          = __( 'Pairloom: digital half to recipient', 'pairloom-core' );
		$this->description    = __( 'Sent to the gift recipient at 9am on the date the customer chose. Contains the download links, the sender name and their message. No prices.', 'pairloom-core' );
		$this->template_base  = PAIRLOOM_CORE_DIR . 'templates/';
		$this->template_html  = 'emails/pl-digital-gift.php';
		$this->template_plain = 'emails/plain/pl-digital-gift.php';
		$this->placeholders   = array(
			'{sender}' => '',
		);
		parent::__construct();
	}

	/**
	 * Subject.
	 *
	 * @return string
	 */
	public function get_default_subject() {
		return __( '{sender} sent you something to open today', 'pairloom-core' );
	}

	/**
	 * Heading.
	 *
	 * @return string
	 */
	public function get_default_heading() {
		return __( 'A gift from {sender}', 'pairloom-core' );
	}

	/**
	 * Trigger.
	 *
	 * @param WC_Order              $order Order.
	 * @param WC_Order_Item_Product $item  Item.
	 * @param array                 $pl    Personalisation.
	 * @return bool
	 */
	public function trigger( $order, $item, $pl ) {
		$this->setup_locale();
		$this->object                   = $order;
		$this->item                     = $item;
		$this->pl                       = $pl;
		$this->recipient                = $pl['recipient_email'];
		$sender                         = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
		$this->placeholders['{sender}'] = $sender ? $sender : __( 'Someone special', 'pairloom-core' );
		$sent                           = false;
		if ( $this->is_enabled() && $this->get_recipient() ) {
			$sent = $this->send( $this->get_recipient(), $this->get_subject(), $this->get_content(), $this->get_headers(), $this->get_attachments() );
		}
		$this->restore_locale();
		return $sent;
	}

	/**
	 * Template args.
	 *
	 * @param bool $plain Plain text.
	 * @return array
	 */
	protected function args( $plain ) {
		$downloads = array();
		if ( $this->item ) {
			foreach ( $this->item->get_item_downloads() as $dl ) {
				$downloads[] = array(
					'name' => $dl['name'],
					'url'  => $dl['download_url'],
				);
			}
		}
		return array(
			'order'              => $this->object,
			'item'               => $this->item,
			'pl'                 => $this->pl,
			'sender'             => $this->placeholders['{sender}'],
			'downloads'          => $downloads,
			'email_heading'      => $this->get_heading(),
			'additional_content' => $this->get_additional_content(),
			'sent_to_admin'      => false,
			'plain_text'         => $plain,
			'email'              => $this,
		);
	}

	/**
	 * HTML.
	 *
	 * @return string
	 */
	public function get_content_html() {
		return wc_get_template_html( $this->template_html, $this->args( false ), '', $this->template_base );
	}

	/**
	 * Plain.
	 *
	 * @return string
	 */
	public function get_content_plain() {
		return wc_get_template_html( $this->template_plain, $this->args( true ), '', $this->template_base );
	}

	/**
	 * Default additional content.
	 *
	 * @return string
	 */
	public function get_default_additional_content() {
		return __( 'The links work on any phone or computer. Save the files somewhere safe: they are yours to keep.', 'pairloom-core' );
	}
}
