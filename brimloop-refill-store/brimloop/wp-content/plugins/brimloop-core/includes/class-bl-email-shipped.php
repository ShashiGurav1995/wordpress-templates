<?php
/**
 * "Your refills have shipped" customer email.
 *
 * @package BrimloopCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'BL_Email_Customer_Shipped' ) && class_exists( 'WC_Email' ) ) :

	/**
	 * Shipped email.
	 */
	class BL_Email_Customer_Shipped extends WC_Email {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->id             = 'bl_customer_shipped_order';
			$this->customer_email = true;
			$this->title          = __( 'Order shipped', 'brimloop-core' );
			$this->description    = __( 'Sent to the customer when an order is marked Shipped. Includes the tracking link.', 'brimloop-core' );
			$this->template_base  = BRIMLOOP_CORE_DIR . 'templates/';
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
			return __( 'Your {site_title} refills are on their way (order #{order_number})', 'brimloop-core' );
		}

		/**
		 * Default heading.
		 *
		 * @return string
		 */
		public function get_default_heading() {
			return __( 'Your refills have shipped', 'brimloop-core' );
		}

		/**
		 * Default additional content.
		 *
		 * @return string
		 */
		public function get_default_additional_content() {
			return __( 'While you wait: rinse out your forever bottles, and keep this box. It doubles as your pouch return mailer.', 'brimloop-core' );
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
					'tracking'           => $this->object ? brimloop_core_tracking( $this->object ) : null,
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
					'tracking'           => $this->object ? brimloop_core_tracking( $this->object ) : null,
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
