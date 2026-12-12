<?php
/**
 * FAQs: one source for the FAQ page, the home page, product tabs and FAQPage structured data.
 * Filter `pairloom_faqs` to edit them, or replace [pairloom_faq] with your own content.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * FAQs grouped by topic.
 *
 * @param string $group Group key or '' for all.
 * @return array[] Each [question, answer].
 */
function pairloom_faqs( $group = '' ) {
	$faqs = apply_filters(
		'pairloom_faqs',
		array(
			'pairs'    => array(
				array( __( 'What is a digital-physical bundle?', 'pairloom-core' ), __( 'Every Pairloom gift is a Pair: a physical keepsake you can hold (a print, book, album or engraved piece) and a digital half that plays (a video, a voice recording, a playlist page or an e-book). A QR card in the box links the two, so the gift keeps working long after it is unwrapped.', 'pairloom-core' ) ),
				array( __( 'Do they need an app or an account to open the digital half?', 'pairloom-core' ), __( 'No. The digital half opens in any phone or computer browser. Files can also be downloaded and kept forever.', 'pairloom-core' ) ),
				array( __( 'How long do you host the digital half?', 'pairloom-core' ), __( 'Web pages and playlists stay online for at least ten years, and every file is downloadable so it never depends on us.', 'pairloom-core' ) ),
			),
			'ordering' => array(
				array( __( 'Will I see a proof before you make it?', 'pairloom-core' ), __( 'Yes. For personalised Pairs a designer sends a free proof, usually within one business day. Nothing is printed or engraved until you approve it on your order page.', 'pairloom-core' ) ),
				array( __( 'Can I schedule the digital half to arrive on the day?', 'pairloom-core' ), __( 'Yes. Choose "Schedule it for them" on the product page, pick a date and add their email. We send it at 9am on that day, with your message and no prices.', 'pairloom-core' ) ),
				array( __( 'How do I track my order?', 'pairloom-core' ), __( 'Use the order status page with your order number and email, or the link in any of our emails. You will see each step: proof, studio, shipped and delivered.', 'pairloom-core' ) ),
			),
			'shipping' => array(
				array( __( 'How fast do you ship?', 'pairloom-core' ), __( 'Most Pairs leave the studio within 2 to 8 business days after you approve the proof. The exact "ships by" date is on every product page. Rush studio slots are available on many Pairs.', 'pairloom-core' ) ),
				array( __( 'How much is shipping?', 'pairloom-core' ), __( 'Standard US shipping is $6.95 and free on orders over $75. Express is $14.95. International tracked shipping is $18.', 'pairloom-core' ) ),
				array( __( 'What if something is wrong?', 'pairloom-core' ), __( 'If we made a mistake, or it arrives damaged, we remake it free. Because each Pair is personalised we cannot take back items that match the approved proof, but get in touch and we will always try to help.', 'pairloom-core' ) ),
			),
			'teams'    => array(
				array( __( 'Do you do team and corporate gifts?', 'pairloom-core' ), __( 'Yes. Orders of 10 or more Pairs get 10% off automatically, 25 or more get 15% and 50 or more get 20%. Book a free team call and we will set up one shared proof sheet for every name.', 'pairloom-core' ) ),
			),
		)
	);
	if ( $group ) {
		return isset( $faqs[ $group ] ) ? $faqs[ $group ] : array();
	}
	return array_merge( ...array_values( $faqs ) );
}

/**
 * Record which FAQs a page printed, so the theme can output matching FAQPage structured data.
 *
 * @param array[] $items FAQs.
 */
function pairloom_faq_seen( $items ) {
	$GLOBALS['pairloom_faq_seen'] = array_merge( isset( $GLOBALS['pairloom_faq_seen'] ) ? $GLOBALS['pairloom_faq_seen'] : array(), $items );
}

/**
 * Accordion markup.
 *
 * @param array[] $items FAQs.
 * @return string
 */
function pairloom_faq_html( $items ) {
	pairloom_faq_seen( $items );
	$html = '<div class="pl-faq">';
	foreach ( $items as $i => $faq ) {
		$html .= '<details class="pl-faq__item"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $faq[0] ) . '</summary><div class="pl-faq__a"><p>' . esc_html( $faq[1] ) . '</p></div></details>';
	}
	return $html . '</div>';
}

/**
 * [pairloom_faq group="ordering"] shortcode.
 *
 * @param array $atts group.
 * @return string
 */
function pairloom_faq_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'group' => '' ), $atts );
	return pairloom_faq_html( pairloom_faqs( sanitize_key( $atts['group'] ) ) );
}
add_shortcode( 'pairloom_faq', 'pairloom_faq_shortcode' );
