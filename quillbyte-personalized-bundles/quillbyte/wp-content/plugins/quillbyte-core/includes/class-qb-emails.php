<?php
/**
 * Customer emails: "Your proof is ready" and "Your order has shipped".
 * Both appear under WooCommerce → Settings → Emails, where subject, heading and text can be edited.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'QB_Email_Base' ) && class_exists( 'WC_Email' ) ) :

	/**
	 * Shared plumbing for Quillbyte customer emails.
	 */
	abstract class QB_Email_Base extends WC_Email {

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
		 * Template variables.
		 *
		 * @param bool $plain Plain text.
		 * @return array
		 */
		protected function template_args( $plain ) {
			return array(
				'order'              => $this->object,
				'email_heading'      => $this->get_heading(),
				'additional_content' => $this->get_additional_content(),
				'tracking'           => $this->object ? quillbyte_core_tracking( $this->object ) : null,
				'proof_url'          => $this->object ? $this->object->get_meta( '_qb_proof_url' ) : '',
				'status_url'         => $this->object ? quillbyte_core_order_link( $this->object ) : '',
				'sent_to_admin'      => false,
				'plain_text'         => $plain,
				'email'              => $this,
			);
		}

		/**
		 * HTML content.
		 *
		 * @return string
		 */
		public function get_content_html() {
			return wc_get_template_html( $this->template_html, $this->template_args( false ), '', $this->template_base );
		}

		/**
		 * Plain content.
		 *
		 * @return string
		 */
		public function get_content_plain() {
			return wc_get_template_html( $this->template_plain, $this->template_args( true ), '', $this->template_base );
		}
	}

	/**
	 * Proof ready email.
	 */
	class QB_Email_Proof_Ready extends QB_Email_Base {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->id             = 'qb_customer_proof_ready';
			$this->customer_email = true;
			$this->title          = __( 'Proof ready', 'quillbyte-core' );
			$this->description    = __( 'Sent to the customer when an order is set to “Proof sent”. Links to the proof with Approve and Ask for changes buttons.', 'quillbyte-core' );
			$this->template_base  = QUILLBYTE_CORE_DIR . 'templates/';
			$this->template_html  = 'emails/customer-proof-ready.php';
			$this->template_plain = 'emails/plain/customer-proof-ready.php';
			$this->placeholders   = array(
				'{order_date}'   => '',
				'{order_number}' => '',
			);
			add_action( 'woocommerce_order_status_proofing_notification', array( $this, 'trigger' ), 10, 2 );
			parent::__construct();
		}

		/**
		 * Default subject.
		 *
		 * @return string
		 */
		public function get_default_subject() {
			return __( 'Your proof is ready to check (order #{order_number})', 'quillbyte-core' );
		}

		/**
		 * Default heading.
		 *
		 * @return string
		 */
		public function get_default_heading() {
			return __( 'Take a look before we make it', 'quillbyte-core' );
		}

		/**
		 * Default additional content.
		 *
		 * @return string
		 */
		public function get_default_additional_content() {
			return __( 'Read names and dates aloud: it is the easiest way to catch a typo. We start making your keepsake as soon as you approve.', 'quillbyte-core' );
		}
	}

	/**
	 * Shipped email.
	 */
	class QB_Email_Customer_Shipped extends QB_Email_Base {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->id             = 'qb_customer_shipped_order';
			$this->customer_email = true;
			$this->title          = __( 'Order shipped', 'quillbyte-core' );
			$this->description    = __( 'Sent to the customer when an order is marked Shipped. Includes the tracking link.', 'quillbyte-core' );
			$this->template_base  = QUILLBYTE_CORE_DIR . 'templates/';
			$this->template_html  = 'emails/customer-shipped-order.php';
			$this->template_plain = 'emails/plain/customer-shipped-order.php';
			$this->placeholders   = array(
				'{order_date}'   => '',
				'{order_number}' => '',
			);
			add_action( 'woocommerce_order_status_shipped_notification', array( $this, 'trigger' ), 10, 2 );
			parent::__construct();
		}

		/**
		 * Default subject.
		 *
		 * @return string
		 */
		public function get_default_subject() {
			return __( 'Your {site_title} keepsake is on its way (order #{order_number})', 'quillbyte-core' );
		}

		/**
		 * Default heading.
		 *
		 * @return string
		 */
		public function get_default_heading() {
			return __( 'Your keepsake has shipped', 'quillbyte-core' );
		}

		/**
		 * Default additional content.
		 *
		 * @return string
		 */
		public function get_default_additional_content() {
			return __( 'Giving it as a gift? The QR code or tap tag works as soon as it arrives, and the digital half stays in your account.', 'quillbyte-core' );
		}
	}

endif;
