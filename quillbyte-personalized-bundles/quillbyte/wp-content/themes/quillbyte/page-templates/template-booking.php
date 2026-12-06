<?php
/**
 * Template Name: Design Studio booking
 *
 * SEO angle: booking ("personalised gift design help", "record a voice message gift", "group gift ideas").
 *
 * @package Quillbyte
 */

get_header();

$quillbyte_voice = (int) quillbyte_opt( 'voice_price' );
$quillbyte_faqs  = array(
	array( __( 'What happens on a free design call?', 'quillbyte' ), __( 'Twenty minutes on video with one of our designers. Tell us who the gift is for and we will help with the wording, choose photos, and suggest the bundle that fits your budget and date. There is no obligation to buy.', 'quillbyte' ) ),
	array( __( 'Why book a voice recording session?', 'quillbyte' ), __( 'Phone voice notes often pick up echo and background noise. In a session we record the message with you, clean up the audio and save it to your account, ready for a soundwave print, a talking storybook or any bundle with a digital half.', 'quillbyte' ) ),
	array( __( 'When do I pay for a voice session?', 'quillbyte' ), __( 'Nothing is charged when you book. Your confirmation email shows the price, and you pay at the end of the session once you are happy with the recording.', 'quillbyte' ) ),
	array( __( 'How does group gift planning work?', 'quillbyte' ), __( 'We set up a private link where friends and family can add messages, photos and video. We gather everything into one guest book, video montage or memory box, and the organiser approves the proof.', 'quillbyte' ) ),
	array( __( 'What if I need to move my booking?', 'quillbyte' ), __( 'Reply to your confirmation email at least 24 hours before and we will move or cancel it at no cost.', 'quillbyte' ) ),
);
?>
<div class="container page-wrap page-wrap--wide">
	<?php quillbyte_breadcrumbs(); ?>
	<header class="landing-hero">
		<div>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'The Design Studio is where a person helps you with the words. Book a call to plan a gift, record a voice message properly, or collect messages from a whole group.', 'quillbyte' ); ?></p>
		</div>
		<dl class="price-list price-list--compact">
			<div><dt><?php esc_html_e( 'Design call, 20 minutes', 'quillbyte' ); ?></dt><dd><?php esc_html_e( 'Free', 'quillbyte' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Voice session, 30 minutes', 'quillbyte' ); ?></dt><dd><?php echo esc_html( $quillbyte_voice ? quillbyte_money( $quillbyte_voice ) : __( 'Free', 'quillbyte' ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Group gift planning, 30 minutes', 'quillbyte' ); ?></dt><dd><?php esc_html_e( 'Free', 'quillbyte' ); ?></dd></div>
		</dl>
	</header>

	<div class="session-grid">
		<article class="session-card">
			<?php quillbyte_the_icon( 'pen' ); ?>
			<h2><?php esc_html_e( 'Free design call', 'quillbyte' ); ?></h2>
			<p class="session-card__price"><?php esc_html_e( 'Free, 20 minutes, by video', 'quillbyte' ); ?></p>
			<p><?php esc_html_e( 'Wording, photos and which bundle suits the occasion. Bring a rough idea and leave with a plan.', 'quillbyte' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( add_query_arg( 'session', 'design' ) ); ?>#book"><?php esc_html_e( 'Book a design call', 'quillbyte' ); ?></a>
		</article>
		<article class="session-card session-card--feature">
			<?php quillbyte_the_icon( 'wave' ); ?>
			<h2><?php esc_html_e( 'Voice recording session', 'quillbyte' ); ?></h2>
			<?php /* translators: %s: price */ ?>
			<p class="session-card__price"><?php echo esc_html( sprintf( __( '%s, 30 minutes, paid at the session', 'quillbyte' ), $quillbyte_voice ? quillbyte_money( $quillbyte_voice ) : __( 'Free', 'quillbyte' ) ) ); ?></p>
			<p><?php esc_html_e( 'We record your message with you, by video call or in the studio, then clean the audio for a print, book or keepsake box.', 'quillbyte' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( add_query_arg( 'session', 'voice' ) ); ?>#book"><?php esc_html_e( 'Book a voice session', 'quillbyte' ); ?></a>
		</article>
		<article class="session-card">
			<?php quillbyte_the_icon( 'heart' ); ?>
			<h2><?php esc_html_e( 'Group gift planning', 'quillbyte' ); ?></h2>
			<p class="session-card__price"><?php esc_html_e( 'Free, 30 minutes, by video', 'quillbyte' ); ?></p>
			<p><?php esc_html_e( 'For leaving gifts, weddings and big birthdays. We set up a link so everyone can add a message, photo or video.', 'quillbyte' ); ?></p>
			<a class="text-link" href="<?php echo esc_url( add_query_arg( 'session', 'group' ) ); ?>#book"><?php esc_html_e( 'Plan a group gift', 'quillbyte' ); ?></a>
		</article>
	</div>

	<section class="booking-panel" id="book" aria-labelledby="book-form-title">
		<h2 id="book-form-title"><?php esc_html_e( 'Pick a time', 'quillbyte' ); ?></h2>
		<?php quillbyte_render_feature( 'quillbyte_booking' ); ?>
		<?php if ( quillbyte_opt( 'studio_address' ) ) : ?>
			<p class="booking-panel__where"><?php quillbyte_the_icon( 'pin' ); ?><?php echo esc_html( quillbyte_opt( 'studio_address' ) ); ?></p>
		<?php endif; ?>
	</section>

	<?php quillbyte_faq_block( $quillbyte_faqs, __( 'Questions about the Design Studio', 'quillbyte' ) ); ?>
	<?php quillbyte_page_content(); ?>
</div>
<?php
quillbyte_faq_schema( $quillbyte_faqs );
if ( ! quillbyte_seo_plugin_active() ) {
	$quillbyte_currency = function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD';
	quillbyte_print_schema(
		array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => __( 'Personalised gift design and voice recording', 'quillbyte' ),
			'serviceType' => __( 'Gift personalisation and design consultation', 'quillbyte' ),
			'provider'    => array(
				'@type' => 'OnlineStore',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
			'offers'      => array(
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Free design call', 'quillbyte' ),
					'price'         => '0',
					'priceCurrency' => $quillbyte_currency,
				),
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Voice recording session', 'quillbyte' ),
					'price'         => (string) $quillbyte_voice,
					'priceCurrency' => $quillbyte_currency,
				),
				array(
					'@type'         => 'Offer',
					'name'          => __( 'Group gift planning call', 'quillbyte' ),
					'price'         => '0',
					'priceCurrency' => $quillbyte_currency,
				),
			),
		)
	);
}
get_footer();
