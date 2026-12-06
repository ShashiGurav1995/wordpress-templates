<?php
/**
 * "Your parts have shipped" customer email.
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Fettlebox_Email_Shipped' ) && class_exists( 'WC_Email' ) ) :

	/**
	 * Customer email sent when an order moves to "Shipped".
	 */
	class Fettlebox_Email_Shipped extends WC_Email {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->id             = 'fettlebox_customer_shipped';
			$this->customer_email = true;
			$this->title          = __( 'Order shipped', 'fettlebox-core' );
			$this->description    = __( 'Sent to the customer when an order is marked Shipped. Includes the carrier tracking link and install-guide links.', 'fettlebox-core' );
			$this->template_html  = 'emails/customer-shipped-order.php';
			$this->template_plain = 'emails/plain/customer-shipped-order.php';
			$this->template_base  = FETTLEBOX_CORE_DIR . 'templates/';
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
			return __( 'Your parts are on the way – order #{order_number}', 'fettlebox-core' );
		}

		/**
		 * Default heading.
		 *
		 * @return string
		 */
		public function get_default_heading() {
			return __( 'Your parts have shipped', 'fettlebox-core' );
		}

		/**
		 * Default additional content.
		 *
		 * @return string
		 */
		public function get_default_additional_content() {
			return __( 'Stuck mid-repair? Reply to this email or book a free fit-check call. We are glad to help.', 'fettlebox-core' );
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
					'additional_content' => $this->get_additional_content(),
					'sent_to_admin'      => false,
					'plain_text'         => true,
					'email'              => $this,
				),
				'',
				$this->template_base
			);
		}
	}

endif;
