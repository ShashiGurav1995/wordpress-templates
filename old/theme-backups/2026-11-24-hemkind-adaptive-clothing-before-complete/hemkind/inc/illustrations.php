<?php
/**
 * Original flat garment illustrations used as product-image fallbacks and decorative art.
 * Each shows the adaptive detail (magnets, side zips, wrap ties, pull tabs) in an accent colour.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Garment illustration SVG.
 *
 * @param string $type    top|pants|dress|shoe|jacket|bag.
 * @param int    $variant Colour variant.
 * @return string
 */
function hemkind_illustration( $type = 'top', $variant = 0 ) {
	$ink    = '#13303A';
	$paper  = '#FBF7F0';
	$accent = '#F2A65A';

	$schemes = array(
		'top'    => array( array( '#D6E8DC', '#2E6B6B' ), array( '#E6DEF6', '#5C6FB0' ), array( '#F3EADB', '#B4452B' ) ),
		'pants'  => array( array( '#DCE9F6', '#34507F' ), array( '#F8DF92', '#5E7350' ), array( '#D6E8DC', '#4A4A68' ) ),
		'dress'  => array( array( '#F6D9D2', '#C8604A' ), array( '#DCE9F6', '#2E6B6B' ), array( '#F3EADB', '#7D5BA6' ) ),
		'shoe'   => array( array( '#F8DF92', '#4F8466' ), array( '#F6D9D2', '#34507F' ), array( '#E6DEF6', '#13303A' ) ),
		'jacket' => array( array( '#E6DEF6', '#6B5BA8' ), array( '#D6E8DC', '#B4452B' ), array( '#DCE9F6', '#2E6B6B' ) ),
		'bag'    => array( array( '#F3EADB', '#B66A35' ), array( '#D6E8DC', '#34507F' ), array( '#F8DF92', '#2E6B6B' ) ),
	);
	if ( ! isset( $schemes[ $type ] ) ) {
		$type = 'top';
	}
	$scheme = $schemes[ $type ][ absint( $variant ) % count( $schemes[ $type ] ) ];
	$bg     = $scheme[0];
	$g      = $scheme[1];

	$s  = 'stroke="' . $ink . '" stroke-width="6" stroke-linejoin="round" stroke-linecap="round"';
	$s3 = 'stroke="' . $ink . '" stroke-width="3.5" stroke-linecap="round"';
	$dz = 'stroke="' . $paper . '" stroke-width="3.5" stroke-dasharray="6 8" stroke-linecap="round" fill="none"';

	switch ( $type ) {
		case 'pants':
			$art = '<rect x="128" y="74" width="144" height="34" rx="8" fill="' . $g . '" ' . $s . '/>'
				. '<path d="M140 91q8-8 16 0t16 0 16 0 16 0 16 0 16 0 16 0 16 0" fill="none" stroke="' . $paper . '" stroke-width="3.5"/>'
				. '<path d="M128 108h144l18 222h-74l-16-154-16 154h-74z" fill="' . $g . '" ' . $s . '/>'
				. '<path d="M134 118 118 320M266 118l16 202" ' . $dz . '/>'
				. '<rect x="111" y="296" width="13" height="22" rx="5" fill="' . $accent . '" ' . $s3 . '/>'
				. '<rect x="276" y="296" width="13" height="22" rx="5" fill="' . $accent . '" ' . $s3 . '/>'
				. '<path d="M152 120q18 24 40 26M248 120q-18 24-40 26" fill="none" ' . $s3 . '/>';
			break;

		case 'dress':
			$art = '<path d="M164 70h14l22 40 22-40h14l14 80 54 186q-104 16-208 0l54-186z" fill="' . $g . '" ' . $s . '/>'
				. '<path d="M178 70l84 144" fill="none" ' . $s . ' stroke-width="4.5"/>'
				. '<path d="M150 150q50 12 100 0" ' . $dz . '/>'
				. '<path d="M262 214q32 6 36 42M262 214q12 26 2 52" fill="none" ' . $s3 . '/>'
				. '<circle cx="262" cy="214" r="9" fill="' . $accent . '" ' . $s3 . '/>';
			break;

		case 'shoe':
			$art = '<path d="M70 268q0-58 50-68l58-8q28-42 62-42l28 6q16 44 50 58 26 12 26 40v14z" fill="' . $g . '" ' . $s . '/>'
				. '<rect x="62" y="266" width="290" height="28" rx="14" fill="' . $paper . '" ' . $s . '/>'
				. '<path d="M112 238q88-16 196-8" ' . $dz . '/>'
				. '<path d="M178 192q42 8 90-36" fill="none" ' . $s . ' stroke-width="5"/>'
				. '<rect x="186" y="186" width="78" height="26" rx="11" transform="rotate(-24 225 199)" fill="' . $accent . '" ' . $s . ' stroke-width="5"/>'
				. '<path d="M244 152q6-30 28-12" fill="none" ' . $s . ' stroke-width="5"/>';
			break;

		case 'jacket':
			$art = '<path d="M150 96q0-46 50-46t50 46q-50 22-100 0z" fill="' . $g . '" ' . $s . '/>'
				. '<path d="M150 96l-32 10-48 70 2 124 36 4 10-108h8v134h148V196h8l10 108 36-4 2-124-48-70-32-10q-50 22-100 0z" fill="' . $g . '" ' . $s . '/>'
				. '<path d="M200 116v210" ' . $dz . '/>'
				. '<rect x="192" y="128" width="16" height="28" rx="6" fill="' . $accent . '" ' . $s3 . '/>'
				. '<path d="M140 250h40v40M260 250h-40v40" fill="none" ' . $s3 . '/>'
				. '<circle cx="160" cy="250" r="6" fill="' . $accent . '" ' . $s3 . '/><circle cx="240" cy="250" r="6" fill="' . $accent . '" ' . $s3 . '/>';
			break;

		case 'bag':
			$art = '<rect x="128" y="70" width="36" height="78" rx="14" fill="none" ' . $s . ' stroke-width="8"/>'
				. '<rect x="236" y="70" width="36" height="78" rx="14" fill="none" ' . $s . ' stroke-width="8"/>'
				. '<rect x="100" y="128" width="200" height="196" rx="34" fill="' . $g . '" ' . $s . '/>'
				. '<path d="M100 166q0-38 36-38h128q36 0 36 38v30q-100 40-200 0z" fill="' . $paper . '" fill-opacity=".28" ' . $s . '/>'
				. '<circle cx="200" cy="214" r="13" fill="' . $accent . '" ' . $s3 . ' stroke-width="4"/>'
				. '<path d="M128 278h144" ' . $dz . '/>'
				. '<path d="M272 278q18 0 18 20" fill="none" ' . $s3 . ' stroke-width="4"/>';
			break;

		case 'top':
		default:
			$art = '<path d="M150 92l-30 10-56 56 34 38 28-24v150q74 12 148 0V172l28 24 34-38-56-56-30-10q-50 32-100 0z" fill="' . $g . '" ' . $s . '/>'
				. '<path d="M150 92l32 48 18-20 18 20 32-48" fill="' . $paper . '" ' . $s . ' stroke-width="5"/>'
				. '<path d="M200 128v190" ' . $dz . '/>'
				. '<circle cx="200" cy="164" r="8" fill="' . $accent . '" ' . $s3 . '/>'
				. '<circle cx="200" cy="208" r="8" fill="' . $accent . '" ' . $s3 . '/>'
				. '<circle cx="200" cy="252" r="8" fill="' . $accent . '" ' . $s3 . '/>'
				. '<circle cx="200" cy="296" r="8" fill="' . $accent . '" ' . $s3 . '/>'
				. '<path d="M78 176q-12 16 6 26" fill="none" ' . $s3 . ' stroke-width="4"/>';
			break;
	}

	return '<svg class="hk-illustration hk-illustration--' . esc_attr( $type ) . '" viewBox="0 0 400 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">'
		. '<rect width="400" height="400" fill="' . $bg . '"/>'
		. '<circle cx="318" cy="86" r="52" fill="#fff" fill-opacity=".45"/>'
		. '<circle cx="70" cy="330" r="34" fill="#fff" fill-opacity=".35"/>'
		. '<ellipse cx="200" cy="350" rx="132" ry="11" fill="' . $ink . '" fill-opacity=".08"/>'
		. $art
		. '</svg>';
}

/**
 * Choose an illustration for a product based on its categories.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function hemkind_product_art( $product ) {
	$type = 'top';
	$id   = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$map  = wp_list_pluck( hemkind_categories(), 'art' );
	$cats = get_the_terms( $id, 'product_cat' );
	if ( $cats && ! is_wp_error( $cats ) ) {
		foreach ( $cats as $cat ) {
			if ( isset( $map[ $cat->slug ] ) ) {
				$type = $map[ $cat->slug ];
				break;
			}
			if ( $cat->parent ) {
				$parent = get_term( $cat->parent, 'product_cat' );
				if ( $parent && ! is_wp_error( $parent ) && isset( $map[ $parent->slug ] ) ) {
					$type = $map[ $parent->slug ];
					break;
				}
			}
		}
	}
	return hemkind_illustration( $type, $id );
}
