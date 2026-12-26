<?php
/**
 * Plan builder: the list lives in the browser, in the link or in the account.
 *
 * @package Limbary
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'parts/page-head' );
	$limbary_all = array();
	if ( limbary_portal() ) {
		foreach ( limbary_items( 'cpk_resource', 300 ) as $limbary_item ) {
			$limbary_all[ $limbary_item->ID ] = array(
				'title'  => $limbary_item->post_title,
				'url'    => get_permalink( $limbary_item ),
				'motion' => cpk_meta( $limbary_item->ID, 'motion', 'mini-squat' ),
				'band'   => strtolower( strtok( cpk_meta( $limbary_item->ID, 'band', 'No band' ), ' ' ) ),
				'sets'   => (int) cpk_meta( $limbary_item->ID, 'sets', 1 ),
				'reps'   => (int) cpk_meta( $limbary_item->ID, 'reps', 10 ),
				'hold'   => (int) cpk_meta( $limbary_item->ID, 'hold', 0 ),
				'dose'   => limbary_dose( $limbary_item->ID ),
				'needs'  => cpk_meta( $limbary_item->ID, 'needs' ),
			);
		}
	}
	$limbary_saved = is_user_logged_in() ? array_map( 'intval', array_filter( (array) get_user_meta( get_current_user_id(), '_cpk_plan', true ) ) ) : array();
	if ( limbary_portal() ) {
		wp_enqueue_script( 'cpk' );
	}
	?>
	<div class="wrap page-body page-body--wide" id="planner" data-all="<?php echo esc_attr( wp_json_encode( $limbary_all ) ); ?>" data-saved="<?php echo esc_attr( wp_json_encode( array_values( $limbary_saved ) ) ); ?>" data-user="<?php echo is_user_logged_in() ? 1 : 0; ?>">
		<div class="planner__empty"><h2><?php esc_html_e( 'Nothing in your plan yet', 'limbary' ); ?></h2><p><?php esc_html_e( 'Open the library and choose “Add to plan” on two or three exercises.', 'limbary' ); ?></p><a class="btn" href="<?php echo esc_url( limbary_url( 'cpk_resource' ) ); ?>"><?php limbary_e( 'hero_cta' ); ?></a></div>
		<div class="planner" hidden>
			<div class="coach no-print" aria-live="polite">
				<div class="coach__fig"></div>
				<div><h2 class="coach__name"></h2><p class="coach__say"></p>
				<p class="coach__time" role="timer">0:00</p>
				<p class="coach__do"><button type="button" class="btn" data-do="go"><?php esc_html_e( 'Start session', 'limbary' ); ?></button> <button type="button" class="cpk-link" data-do="skip"><?php esc_html_e( 'Skip', 'limbary' ); ?></button></p></div>
			</div>
			<ol class="planlist"></ol>
			<div class="planner__do no-print">
				<button type="button" class="btn btn--small" data-do="print"><?php esc_html_e( 'Print', 'limbary' ); ?></button>
				<button type="button" class="btn btn--small" data-do="share"><?php esc_html_e( 'Copy link', 'limbary' ); ?></button>
				<?php if ( is_user_logged_in() ) : ?>
					<button type="button" class="btn btn--small" data-do="save"><?php esc_html_e( 'Save to my account', 'limbary' ); ?></button>
				<?php elseif ( limbary_portal() ) : ?>
					<a href="<?php echo esc_url( limbary_url( 'account' ) ); ?>"><?php esc_html_e( 'Sign in to save it', 'limbary' ); ?></a>
				<?php endif; ?>
				<a data-check href="<?php echo esc_url( limbary_url( 'book' ) ); ?>"><?php esc_html_e( 'Have a physiotherapist check it', 'limbary' ); ?></a>
				<p class="cpk-status" role="status"></p>
			</div>
		</div>
	</div>
	<?php
endwhile;
get_footer();
