<?php
/**
 * Shared store vocabulary: needs, adaptive features, categories and landing pages.
 * Live taxonomy terms (from Hemkind Core) are preferred; these arrays are the fallback.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "Shop by need" groups.
 *
 * @return array slug => data
 */
function hemkind_needs() {
	return array(
		'limited-dexterity'   => array(
			'label' => __( 'Limited hand dexterity', 'hemkind' ),
			'short' => __( 'Hand dexterity', 'hemkind' ),
			'icon'  => 'hand',
			'tone'  => 'butter',
			'desc'  => __( 'Magnetic plackets, pull loops and one-hand closures.', 'hemkind' ),
		),
		'seated-wear'         => array(
			'label' => __( 'Wheelchair & seated wear', 'hemkind' ),
			'short' => __( 'Seated wear', 'hemkind' ),
			'icon'  => 'wheelchair',
			'tone'  => 'sky',
			'desc'  => __( 'Higher back rise, no back pockets, side-zip legs.', 'hemkind' ),
		),
		'sensory-friendly'    => array(
			'label' => __( 'Sensory-friendly', 'hemkind' ),
			'short' => __( 'Sensory', 'hemkind' ),
			'icon'  => 'wave',
			'tone'  => 'lilac',
			'desc'  => __( 'Tagless, flat seams and soft brushed fabrics.', 'hemkind' ),
		),
		'recovery'            => array(
			'label' => __( 'Surgery & recovery', 'hemkind' ),
			'short' => __( 'Recovery', 'hemkind' ),
			'icon'  => 'heart',
			'tone'  => 'rose',
			'desc'  => __( 'Open-shoulder and drain-friendly styles that go on over dressings.', 'hemkind' ),
		),
		'dressing-assistance' => array(
			'label' => __( 'Assisted dressing', 'hemkind' ),
			'short' => __( 'Assisted', 'hemkind' ),
			'icon'  => 'people',
			'tone'  => 'sage',
			'desc'  => __( 'Open-back and wrap styles that help carers help.', 'hemkind' ),
		),
		'medical-devices'     => array(
			'label' => __( 'Ports, prosthetics & ostomy', 'hemkind' ),
			'short' => __( 'Device access', 'hemkind' ),
			'icon'  => 'device',
			'tone'  => 'cream',
			'desc'  => __( 'Discreet access openings and roomy, secure fits.', 'hemkind' ),
		),
	);
}

/**
 * Adaptive features (closures and construction).
 *
 * @return array slug => label
 */
function hemkind_features() {
	return array(
		'magnetic-closures' => __( 'Magnetic closures', 'hemkind' ),
		'hook-and-loop'     => __( 'Hook & loop', 'hemkind' ),
		'side-zip'          => __( 'Side zips', 'hemkind' ),
		'open-back'         => __( 'Open back', 'hemkind' ),
		'pull-on'           => __( 'Pull-on / elastic', 'hemkind' ),
		'seated-cut'        => __( 'Seated cut', 'hemkind' ),
		'tagless'           => __( 'Tagless & flat seams', 'hemkind' ),
		'one-handed'        => __( 'One-handed fastening', 'hemkind' ),
		'easy-access'       => __( 'Access openings', 'hemkind' ),
	);
}

/**
 * Product categories used on the home page and as illustration hints.
 *
 * @return array slug => data
 */
function hemkind_categories() {
	return array(
		'tops'          => array( 'label' => __( 'Tops & shirts', 'hemkind' ), 'art' => 'top' ),
		'bottoms'       => array( 'label' => __( 'Trousers & joggers', 'hemkind' ), 'art' => 'pants' ),
		'dresses-wraps' => array( 'label' => __( 'Dresses & wraps', 'hemkind' ), 'art' => 'dress' ),
		'footwear'      => array( 'label' => __( 'Footwear', 'hemkind' ), 'art' => 'shoe' ),
		'outerwear'     => array( 'label' => __( 'Outerwear', 'hemkind' ), 'art' => 'jacket' ),
		'accessories'   => array( 'label' => __( 'Aids & accessories', 'hemkind' ), 'art' => 'bag' ),
	);
}

/**
 * Landing pages provided as page templates, with fallback slugs.
 *
 * @return array key => array( template, slug )
 */
function hemkind_landing_pages() {
	return array(
		'booking' => array( 'page-templates/template-booking.php', 'fit-consultation' ),
		'pricing' => array( 'page-templates/template-pricing.php', 'pricing' ),
		'reviews' => array( 'page-templates/template-reviews.php', 'reviews' ),
		'compare' => array( 'page-templates/template-compare.php', 'compare' ),
		'track'   => array( 'page-templates/template-track-order.php', 'track-order' ),
	);
}
