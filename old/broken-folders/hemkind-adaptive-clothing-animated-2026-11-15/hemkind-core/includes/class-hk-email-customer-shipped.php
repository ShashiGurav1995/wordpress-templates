<?php
/**
 * Customer "Shipped" email with tracking details.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'HK_Email_Customer_Shipped' ) && class_exists( 'WC_Email' ) ) :

	/**
	 * Shipped order email.
	 */
	class HK_Email_Customer_Shipped extends WC_Email {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->id             = 'hk_customer_shipped_order';
			$this->customer_email = true;
			$this->title          = __( 'Shipped order', 'hemkind-core' );
			$this->description    = __( 'Sent to the customer when an order is marked “Shipped”, including the carrier and tracking link.', 'hemkind-core' );
			$this->template_html  = 'emails/customer-shipped-order.php';
			$this->template_plain = 'emails/plain/customer-shipped-order.php';
			$this->template_base  = HEMKIND_CORE_DIR . 'templates/';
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
			return __( 'Your {site_title} order #{order_number} is on its way', 'hemkind-core' );
		}

		/**
		 * Default heading.
		 *
		 * @return string
		 */
		public function get_default_heading() {
			return __( 'Your order has shipped', 'hemkind-core' );
		}

		/**
		 * Default additional content.
		 *
		 * @return string
		 */
		public function get_default_additional_content() {
			return __( 'Thanks for shopping with us. If anything isn’t quite right, just reply to this email — real people read every message.', 'hemkind-core' );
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
		 * Template args.
		 *
		 * @param bool $plain Plain text.
		 * @return array
		 */
		protected function template_args( $plain ) {
			return array(
				'order'              => $this->object,
				'email_heading'      => $this->get_heading(),
				'additional_content' => $this->get_additional_content(),
				'sent_to_admin'      => false,
				'plain_text'         => $plain,
				'email'              => $this,
				'tracking'           => hemkind_core_get_tracking( $this->object ),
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

endif;
