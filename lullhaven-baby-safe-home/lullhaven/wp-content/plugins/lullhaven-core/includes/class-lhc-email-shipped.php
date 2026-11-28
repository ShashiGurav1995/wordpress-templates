<?php
/**
 * "Order shipped" customer email. Appears in WooCommerce → Settings → Emails.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'LHC_Email_Customer_Shipped_Order' ) ) :

	/**
	 * Shipped order email.
	 */
	class LHC_Email_Customer_Shipped_Order extends WC_Email {

		/**
		 * Constructor.
		 */
		public function __construct() {
			$this->id             = 'lh_customer_shipped_order';
			$this->customer_email = true;
			$this->title          = __( 'Order shipped', 'lullhaven-core' );
			$this->description    = __( 'Sent to customers when their order status changes to Shipped, including carrier and tracking link.', 'lullhaven-core' );
			$this->template_html  = 'emails/customer-shipped-order.php';
			$this->template_plain = 'emails/plain/customer-shipped-order.php';
			$this->template_base  = LHC_DIR . 'templates/';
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
			return __( 'Your {site_title} order is on its way!', 'lullhaven-core' );
		}

		/**
		 * Default heading.
		 *
		 * @return string
		 */
		public function get_default_heading() {
			return __( 'Good news — it’s shipped', 'lullhaven-core' );
		}

		/**
		 * Default additional content.
		 *
		 * @return string
		 */
		public function get_default_additional_content() {
			return __( 'When it arrives, check the care & safe-use notes on each product page. Questions? Just reply to this email.', 'lullhaven-core' );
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
				$this->recipient                      = $this->object->get_billing_email();
				$this->placeholders['{order_date}']   = wc_format_datetime( $this->object->get_date_created() );
				$this->placeholders['{order_number}'] = $this->object->get_order_number();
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
					'tracking'           => lhc_get_tracking( $this->object ),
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
					'tracking'           => lhc_get_tracking( $this->object ),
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
