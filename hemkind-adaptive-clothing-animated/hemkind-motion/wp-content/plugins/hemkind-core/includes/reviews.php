<?php
/**
 * Review enhancements: reviewer role and dressing-ease score on product reviews.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reviewer roles.
 *
 * @return array
 */
function hemkind_core_review_roles() {
	return array(
		'wearer'    => __( 'I wear it', 'hemkind-core' ),
		'carer'     => __( 'I help someone wear it', 'hemkind-core' ),
		'clinician' => __( 'I’m a clinician / OT', 'hemkind-core' ),
	);
}

/**
 * Public labels for reviewer roles.
 *
 * @return array
 */
function hemkind_core_review_role_labels() {
	return array(
		'wearer'    => __( 'Wearer', 'hemkind-core' ),
		'carer'     => __( 'Carer / family', 'hemkind-core' ),
		'clinician' => __( 'Clinician', 'hemkind-core' ),
	);
}

/**
 * Meta for a review (used by the theme).
 *
 * @param int $comment_id Comment ID.
 * @return array
 */
function hemkind_core_review_meta( $comment_id ) {
	$role   = get_comment_meta( $comment_id, 'hk_role', true );
	$labels = hemkind_core_review_role_labels();
	return array(
		'role'       => $role,
		'role_label' => isset( $labels[ $role ] ) ? $labels[ $role ] : '',
		'ease'       => absint( get_comment_meta( $comment_id, 'hk_ease', true ) ),
	);
}

/**
 * Add fields to the product review form (before the comment textarea).
 *
 * @param array $form Comment form args.
 * @return array
 */
function hemkind_core_review_form( $form ) {
	ob_start();
	echo '<div class="hk-review-extra">';
	echo '<p><label for="hk_role">' . esc_html__( 'Who is reviewing?', 'hemkind-core' ) . '</label><select id="hk_role" name="hk_role"><option value="">' . esc_html__( 'Choose…', 'hemkind-core' ) . '</option>';
	foreach ( hemkind_core_review_roles() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="hk_ease">' . esc_html__( 'How easy is it to put on?', 'hemkind-core' ) . '</label><select id="hk_ease" name="hk_ease"><option value="">' . esc_html__( 'Choose…', 'hemkind-core' ) . '</option>';
	$scale = array(
		5 => __( '5 — Very easy', 'hemkind-core' ),
		4 => __( '4 — Easy', 'hemkind-core' ),
		3 => __( '3 — Okay', 'hemkind-core' ),
		2 => __( '2 — Some effort', 'hemkind-core' ),
		1 => __( '1 — Still hard', 'hemkind-core' ),
	);
	foreach ( $scale as $value => $label ) {
		echo '<option value="' . esc_attr( $value ) . '">' . esc_html( $label ) . '</option>';
	}
	echo '</select></p></div>';
	$form['comment_field'] = ob_get_clean() . $form['comment_field'];
	return $form;
}
add_filter( 'woocommerce_product_review_comment_form_args', 'hemkind_core_review_form' );

/**
 * Save review fields.
 *
 * @param int $comment_id Comment ID.
 */
function hemkind_core_save_review( $comment_id ) {
	$comment = get_comment( $comment_id );
	if ( ! $comment || 'product' !== get_post_type( $comment->comment_post_ID ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- core comment submission flow.
	if ( ! empty( $_POST['hk_role'] ) ) {
		$role = sanitize_key( wp_unslash( $_POST['hk_role'] ) );
		if ( array_key_exists( $role, hemkind_core_review_roles() ) ) {
			update_comment_meta( $comment_id, 'hk_role', $role );
		}
	}
	if ( ! empty( $_POST['hk_ease'] ) ) {
		update_comment_meta( $comment_id, 'hk_ease', min( 5, max( 1, absint( $_POST['hk_ease'] ) ) ) );
	}
	// phpcs:enable
	delete_transient( 'hemkind_review_stats' );
}
add_action( 'comment_post', 'hemkind_core_save_review' );

/**
 * Show role and ease under each review.
 *
 * @param WP_Comment $comment Comment.
 */
function hemkind_core_review_display( $comment ) {
	$meta = hemkind_core_review_meta( $comment->comment_ID );
	if ( ! $meta['role_label'] && ! $meta['ease'] ) {
		return;
	}
	echo '<div class="hk-review-meta">';
	if ( $meta['role_label'] ) {
		echo '<span>' . esc_html( $meta['role_label'] ) . '</span>';
	}
	if ( $meta['ease'] ) {
		/* translators: %d: score */
		echo '<span>' . esc_html( sprintf( __( 'Dressing ease %d/5', 'hemkind-core' ), $meta['ease'] ) ) . '</span>';
	}
	echo '</div>';
}
add_action( 'woocommerce_review_after_comment_text', 'hemkind_core_review_display' );

/**
 * Clear cached review stats whenever a review changes status.
 */
function hemkind_core_flush_review_stats() {
	delete_transient( 'hemkind_review_stats' );
}
add_action( 'transition_comment_status', 'hemkind_core_flush_review_stats' );
add_action( 'deleted_comment', 'hemkind_core_flush_review_stats' );
