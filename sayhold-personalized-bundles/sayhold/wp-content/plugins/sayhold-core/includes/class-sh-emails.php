<?php
/**
 * WooCommerce email classes for the Sayhold order flow. Loaded by the woocommerce_email_classes filter.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared base: one template, an intro paragraph, an optional button and the order table.
 */
abstract class SH_Email_Base extends WC_Email {

	/**
	 * Intro paragraph for the current send.
	 *
	 * @var string
	 */
	public $intro = '';

	/**
	 * Button URL for the current send.
	 *
	 * @var string
	 */
	public $button_url = '';

	/**
	 * Button text for the current send.
	 *
	 * @var string
	 */
	public $button_text = '';

	/**
	 * Extra HTML under the intro.
	 *
	 * @var string
	 */
	public $extra_html = '';

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->template_base  = SAYHOLD_CORE_DIR . 'templates/';
		$this->template_html  = 'emails/sayhold-status.php';
		$this->template_plain = 'emails/plain/sayhold-status.php';
		$this->placeholders   = array(
			'{order_date}'   => '',
			'{order_number}' => '',
		);
		parent::__construct();
	}

	/**
	 * Prepare for an order.
	 *
	 * @param WC_Order $order Order.
	 * @return bool
	 */
	protected function prepare_order( $order ) {
		if ( ! $order instanceof WC_Order ) {
			return false;
		}
		$this->object                         = $order;
		$this->placeholders['{order_date}']   = wc_format_datetime( $order->get_date_created() );
		$this->placeholders['{order_number}'] = $order->get_order_number();
		if ( $this->customer_email ) {
			$this->recipient = $order->get_billing_email();
		}
		return true;
	}

	/**
	 * Send if enabled.
	 */
	protected function maybe_send() {
		if ( $this->is_enabled() && $this->get_recipient() ) {
			$this->send( $this->get_recipient(), $this->get_subject(), $this->get_content(), $this->get_headers(), $this->get_attachments() );
		}
	}

	/**
	 * Template arguments.
	 *
	 * @return array
	 */
	protected function template_args() {
		return array(
			'order'              => $this->object,
			'email_heading'      => $this->get_heading(),
			'intro'              => $this->intro,
			'button_url'         => $this->button_url,
			'button_text'        => $this->button_text,
			'extra_html'         => $this->extra_html,
			'additional_content' => $this->get_additional_content(),
			'sent_to_admin'      => ! $this->customer_email,
			'plain_text'         => false,
			'email'              => $this,
		);
	}

	/**
	 * HTML content.
	 *
	 * @return string
	 */
	public function get_content_html() {
		return wc_get_template_html( $this->template_html, $this->template_args(), '', $this->template_base );
	}

	/**
	 * Plain content.
	 *
	 * @return string
	 */
	public function get_content_plain() {
		$args               = $this->template_args();
		$args['plain_text'] = true;
		return wc_get_template_html( $this->template_plain, $args, '', $this->template_base );
	}

	/**
	 * Default additional content.
	 *
	 * @return string
	 */
	public function get_default_additional_content() {
		return __( 'Questions? Reply to this email and a person at the studio will answer.', 'sayhold-core' );
	}
}

/**
 * Proof ready: customer approves or asks for changes.
 */
class SH_Email_Proof_Ready extends SH_Email_Base {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id             = 'sh_proof_ready';
		$this->customer_email = true;
		$this->title          = __( 'Sayhold: proof ready', 'sayhold-core' );
		$this->description    = __( 'Sent when an order moves to "Proof sent". It links to the proof page where the customer approves or asks for changes.', 'sayhold-core' );
		add_action( 'woocommerce_order_status_sh-proof_notification', array( $this, 'trigger' ), 10, 2 );
		add_action( 'sayhold_resend_proof_notification', array( $this, 'trigger' ), 10, 1 );
		parent::__construct();
	}

	/**
	 * Default subject.
	 *
	 * @return string
	 */
	public function get_default_subject() {
		return __( 'Your proof for order #{order_number} is ready', 'sayhold-core' );
	}

	/**
	 * Default heading.
	 *
	 * @return string
	 */
	public function get_default_heading() {
		return __( 'Check it, then we make it', 'sayhold-core' );
	}

	/**
	 * Trigger.
	 *
	 * @param int           $order_id Order ID.
	 * @param WC_Order|bool $order    Order.
	 */
	public function trigger( $order_id, $order = false ) {
		$this->setup_locale();
		$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
		if ( $this->prepare_order( $order ) ) {
			$this->intro       = __( 'Here is exactly how your piece will be engraved and what the tag will open. Check the spelling and dates. Nothing is made until you approve.', 'sayhold-core' );
			$note              = $order->get_meta( '_sh_proof_note' );
			$this->extra_html  = $note ? '<p><strong>' . esc_html__( 'From the studio:', 'sayhold-core' ) . '</strong> ' . esc_html( $note ) . '</p>' : '';
			$this->button_url  = sayhold_proof_url( $order );
			$this->button_text = __( 'Review your proof', 'sayhold-core' );
			$this->maybe_send();
		}
		$this->restore_locale();
	}
}

/**
 * In the workshop.
 */
class SH_Email_In_Workshop extends SH_Email_Base {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id             = 'sh_in_workshop';
		$this->customer_email = true;
		$this->title          = __( 'Sayhold: in the workshop', 'sayhold-core' );
		$this->description    = __( 'Sent when an order moves to "In the workshop" (after proof approval).', 'sayhold-core' );
		add_action( 'woocommerce_order_status_sh-making_notification', array( $this, 'trigger' ), 10, 2 );
		parent::__construct();
	}

	/**
	 * Default subject.
	 *
	 * @return string
	 */
	public function get_default_subject() {
		return __( 'Order #{order_number} is in the workshop', 'sayhold-core' );
	}

	/**
	 * Default heading.
	 *
	 * @return string
	 */
	public function get_default_heading() {
		return __( 'Proof approved. Making it now.', 'sayhold-core' );
	}

	/**
	 * Trigger.
	 *
	 * @param int           $order_id Order ID.
	 * @param WC_Order|bool $order    Order.
	 */
	public function trigger( $order_id, $order = false ) {
		$this->setup_locale();
		$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
		if ( $this->prepare_order( $order ) ) {
			$lead = 1;
			foreach ( $order->get_items() as $item ) {
				$sh = sayhold_item_data( $item );
				$b  = sayhold_bundle( $item->get_product_id() );
				$d  = $b['lead_days'];
				if ( $sh && ! empty( $sh['rush'] ) ) {
					$d = max( 1, $d - (int) sayhold_setting( 'rush_days' ) );
				}
				$lead = max( $lead, $d );
			}
			/* translators: %s: date. */
			$this->intro       = sprintf( __( 'Your studio has started making your piece and fitting its tap tag. We expect to ship it by %s. While you wait, you can still add or change the recording on your Say page.', 'sayhold-core' ), sayhold_ship_by_label( $lead ) );
			$this->button_url  = sayhold_page_url( 'order-status' );
			$this->button_text = __( 'Track your order', 'sayhold-core' );
			$this->maybe_send();
		}
		$this->restore_locale();
	}
}

/**
 * Shipped, with tracking.
 */
class SH_Email_Shipped extends SH_Email_Base {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id             = 'sh_shipped';
		$this->customer_email = true;
		$this->title          = __( 'Sayhold: shipped', 'sayhold-core' );
		$this->description    = __( 'Sent when an order moves to "Shipped". Includes the carrier and tracking number from the Sayhold studio box.', 'sayhold-core' );
		add_action( 'woocommerce_order_status_sh-shipped_notification', array( $this, 'trigger' ), 10, 2 );
		parent::__construct();
	}

	/**
	 * Default subject.
	 *
	 * @return string
	 */
	public function get_default_subject() {
		return __( 'Order #{order_number} is on its way', 'sayhold-core' );
	}

	/**
	 * Default heading.
	 *
	 * @return string
	 */
	public function get_default_heading() {
		return __( 'It is on its way', 'sayhold-core' );
	}

	/**
	 * Trigger.
	 *
	 * @param int           $order_id Order ID.
	 * @param WC_Order|bool $order    Order.
	 */
	public function trigger( $order_id, $order = false ) {
		$this->setup_locale();
		$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
		if ( $this->prepare_order( $order ) ) {
			$this->intro      = __( 'Your piece has left the workshop. When it arrives, tap a phone on the tag (or scan the printed code) to open the Say page.', 'sayhold-core' );
			$track            = sayhold_tracking_html( $order );
			$this->extra_html = $track ? '<p><strong>' . esc_html__( 'Tracking:', 'sayhold-core' ) . '</strong> ' . $track . '</p>' : '';
			$this->button_url  = sayhold_page_url( 'order-status' );
			$this->button_text = __( 'See order status', 'sayhold-core' );
			$this->maybe_send();
		}
		$this->restore_locale();
	}
}

/**
 * Say page published.
 */
class SH_Email_Say_Live extends SH_Email_Base {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id             = 'sh_say_live';
		$this->customer_email = true;
		$this->title          = __( 'Sayhold: Say page live', 'sayhold-core' );
		$this->description    = __( 'Sent to the buyer the first time one of their Say pages is published.', 'sayhold-core' );
		add_action( 'sayhold_say_published_notification', array( $this, 'trigger' ), 10, 1 );
		parent::__construct();
	}

	/**
	 * Default subject.
	 *
	 * @return string
	 */
	public function get_default_subject() {
		return __( 'Your Say page is live', 'sayhold-core' );
	}

	/**
	 * Default heading.
	 *
	 * @return string
	 */
	public function get_default_heading() {
		return __( 'The tag now plays your message', 'sayhold-core' );
	}

	/**
	 * Trigger.
	 *
	 * @param int $say_id Say page ID.
	 */
	public function trigger( $say_id ) {
		$this->setup_locale();
		$order = wc_get_order( (int) get_post_meta( $say_id, '_sh_order_id', true ) );
		if ( $this->prepare_order( $order ) ) {
			$for    = get_post_meta( $say_id, '_sh_for', true );
			$reveal = get_post_meta( $say_id, '_sh_reveal', true );
			/* translators: %s: recipient. */
			$this->intro = sprintf( __( 'The Say page for %s is published. Anyone who taps the tag or enters the code will see it.', 'sayhold-core' ), $for );
			if ( $reveal && $reveal > wp_date( 'Y-m-d' ) ) {
				/* translators: %s: date. */
				$this->intro .= ' ' . sprintf( __( 'It stays locked until %s.', 'sayhold-core' ), wp_date( get_option( 'date_format' ), strtotime( $reveal ) ) );
			}
			$this->extra_html  = '<p>' . esc_html__( 'Public link:', 'sayhold-core' ) . ' <a href="' . esc_url( sayhold_say_url( $say_id ) ) . '">' . esc_html( sayhold_say_url( $say_id ) ) . '</a></p>';
			$this->button_url  = sayhold_say_edit_url( $say_id );
			$this->button_text = __( 'Edit your Say page', 'sayhold-core' );
			$this->maybe_send();
		}
		$this->restore_locale();
	}
}

/**
 * Proof approved or changes requested (to the shop).
 */
class SH_Email_Proof_Response extends SH_Email_Base {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id             = 'sh_proof_response';
		$this->customer_email = false;
		$this->title          = __( 'Sayhold: proof response (shop)', 'sayhold-core' );
		$this->description    = __( 'Sent to the studio when a customer approves a proof or asks for changes.', 'sayhold-core' );
		add_action( 'sayhold_proof_response_notification', array( $this, 'trigger' ), 10, 3 );
		parent::__construct();
		$this->recipient = $this->get_option( 'recipient', sayhold_setting( 'studio_email' ) );
	}

	/**
	 * Default subject.
	 *
	 * @return string
	 */
	public function get_default_subject() {
		return __( '[{site_title}] Proof response on order #{order_number}', 'sayhold-core' );
	}

	/**
	 * Default heading.
	 *
	 * @return string
	 */
	public function get_default_heading() {
		return __( 'Proof response', 'sayhold-core' );
	}

	/**
	 * Trigger.
	 *
	 * @param int    $order_id Order ID.
	 * @param string $type     approved|changes.
	 * @param string $note     Customer note.
	 */
	public function trigger( $order_id, $type = 'approved', $note = '' ) {
		$this->setup_locale();
		$order = wc_get_order( $order_id );
		if ( $this->prepare_order( $order ) ) {
			if ( 'changes' === $type ) {
				$this->intro      = __( 'The customer asked for changes before approving:', 'sayhold-core' );
				$this->extra_html = '<blockquote style="border-left:3px solid #b4462a;margin:0 0 16px;padding:8px 12px">' . nl2br( esc_html( $note ) ) . '</blockquote>';
			} else {
				$this->intro      = __( 'The customer approved the proof. The order is now In the workshop.', 'sayhold-core' );
				$this->extra_html = '';
			}
			$this->button_url  = $order->get_edit_order_url();
			$this->button_text = __( 'Open the order', 'sayhold-core' );
			$this->maybe_send();
		}
		$this->restore_locale();
	}

	/**
	 * Settings fields: add a recipient field.
	 */
	public function init_form_fields() {
		parent::init_form_fields();
		$this->form_fields = array_merge(
			array(
				'recipient' => array(
					'title'       => __( 'Recipient(s)', 'sayhold-core' ),
					'type'        => 'text',
					/* translators: %s: default email. */
					'description' => sprintf( __( 'Comma separated. Defaults to %s.', 'sayhold-core' ), esc_html( sayhold_setting( 'studio_email' ) ) ),
					'placeholder' => '',
					'default'     => '',
				),
			),
			$this->form_fields
		);
	}
}
