<?php
/**
 * Home page.
 *
 * @package Gatebell
 */

defined( 'ABSPATH' ) || exit;
get_header();
/* A sample day for the hero: time, sender, text, optional button. */
$cbt_day   = array(
	array( '08:20', __( 'School office', 'gatebell' ), __( 'Bus 4 is running 10 minutes late. Please wait at the usual stop.', 'gatebell' ), '' ),
	array( '09:05', __( 'Year 4 register', 'gatebell' ), __( 'Maya is present.', 'gatebell' ), '' ),
	array( '11:30', __( 'Year 4', 'gatebell' ), __( 'Museum trip on the 14th. We need your permission by Friday.', 'gatebell' ), __( 'Give permission', 'gatebell' ) ),
	array( '15:10', __( 'Reading', 'gatebell' ), __( 'Tonight: pages 12 to 14, then the five-question quiz.', 'gatebell' ), '' ),
	array( '16:25', __( 'Mr Osei', 'gatebell' ), __( 'Thanks for telling me about the new glasses. I have moved Maya to the front.', 'gatebell' ), '' ),
);
$cbt_roles = array(
	'parent'  => array( __( 'Parents and carers', 'gatebell' ), array( array( __( 'See every child together', 'gatebell' ), __( 'Classes, progress and attendance for each one, on a single page.', 'gatebell' ) ), array( __( 'Answer slips in a tap', 'gatebell' ), __( 'Give or decline permission. The teacher sees the list straight away.', 'gatebell' ) ), array( __( 'Write to the right teacher', 'gatebell' ), __( 'Only the teachers of your child\'s classes are on your list.', 'gatebell' ) ) ) ),
	'teacher' => array( __( 'Teachers', 'gatebell' ), array( array( __( 'Take the register', 'gatebell' ), __( 'Present, late or absent, saved for families to see.', 'gatebell' ) ), array( __( 'Write a notice once', 'gatebell' ), __( 'Post it to your class, email the families, and see who has replied.', 'gatebell' ) ), array( __( 'Mark work and quizzes', 'gatebell' ), __( 'Homework waits in one list. Quizzes mark themselves.', 'gatebell' ) ) ) ),
	'student' => array( __( 'Students', 'gatebell' ), array( array( __( 'Know what is due', 'gatebell' ), __( 'Each class shows the next lesson first.', 'gatebell' ) ), array( __( 'Hand in homework', 'gatebell' ), __( 'Type it or paste a link, then read the teacher\'s reply in the same place.', 'gatebell' ) ), array( __( 'Try quizzes again', 'gatebell' ), __( 'Notes under each answer explain what went wrong.', 'gatebell' ) ) ) ),
);
$cbt_staff = array_slice( cbn_instructors( true ), 0, 3 );
?>
<main id="main">
	<section class="gb-hero"><div class="cbn-wrap gb-hero-in" data-day>
		<div class="gb-hero-text">
			<h1><?php echo esc_html( cbt_t( 'hero_title' ) ); ?></h1>
			<p><?php echo esc_html( cbt_t( 'hero_text' ) ); ?></p>
			<p class="cbn-row"><a class="cbn-btn" href="<?php echo esc_url( cbt_url( 'login' ) ); ?>"><?php esc_html_e( 'Join as a parent', 'gatebell' ); ?></a>
			<a class="cbn-btn cbn-btn-quiet" href="<?php echo esc_url( cbt_url( 'board' ) ); ?>"><?php esc_html_e( 'Read the notices', 'gatebell' ); ?></a></p>
		</div>
		<button type="button" class="gb-bell" data-bell aria-describedby="gb-bell-text">
			<svg viewBox="0 0 160 210" aria-hidden="true"><path d="M80 0v30" stroke="#fff" stroke-width="6"/><g class="gb-swing"><circle cx="80" cy="36" r="10" fill="none" stroke="var(--brass)" stroke-width="7"/><circle class="gb-clap" cx="80" cy="176" r="13" fill="#a8741a"/><path fill="var(--brass)" d="M80 44c-34 0-46 26-46 58 0 30-6 44-22 54v12h136v-12c-16-10-22-24-22-54 0-32-12-58-46-58z"/><path fill="none" stroke="#fff" stroke-opacity=".5" stroke-width="7" stroke-linecap="round" d="M52 92c2-14 8-24 18-29"/></g></svg>
			<span id="gb-bell-text"><?php echo esc_html( cbt_t( 'bell' ) ); ?></span>
		</button>
		<div class="gb-board">
			<div class="gb-clock"><svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="46" fill="#fff" stroke="var(--ink)" stroke-width="6"/><g stroke="var(--ink)" stroke-width="3"><?php for ( $cbt_h = 0; $cbt_h < 12; $cbt_h++ ) { echo '<path d="M50 11v' . ( $cbt_h % 3 ? 5 : 9 ) . '" transform="rotate(' . (int) ( $cbt_h * 30 ) . ' 50 50)"/>'; } ?></g><path class="gb-hour" d="M50 53V29" stroke="var(--ink)" stroke-width="6" stroke-linecap="round"/><path class="gb-min" d="M50 55V18" stroke="var(--accent)" stroke-width="4" stroke-linecap="round"/><circle cx="50" cy="50" r="4" fill="var(--ink)"/></svg><b data-clock></b></div>
			<ol class="gb-pins" aria-live="polite">
				<?php foreach ( $cbt_day as $cbt_i => $cbt_item ) : ?>
					<li data-time="<?php echo esc_attr( $cbt_item[0] ); ?>"<?php echo $cbt_i ? ' hidden' : ''; ?>><p class="gb-from"><strong><?php echo esc_html( $cbt_item[1] ); ?></strong><time><?php echo esc_html( $cbt_item[0] ); ?></time></p><p><?php echo esc_html( $cbt_item[2] ); ?></p>
					<?php echo $cbt_item[3] ? '<button type="button" data-yes="' . esc_attr__( 'Permission given', 'gatebell' ) . '">' . esc_html( $cbt_item[3] ) . '</button>' : ''; ?></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div></section>

	<section class="cbn-wrap gb-roles" data-roles>
		<h2><?php echo esc_html( cbt_t( 'role_title' ) ); ?></h2>
		<div class="gb-role-tabs" role="tablist" aria-label="<?php echo esc_attr( cbt_t( 'role_title' ) ); ?>">
			<?php foreach ( $cbt_roles as $cbt_key => $cbt_role ) : ?>
				<button type="button" role="tab" id="gb-tab-<?php echo esc_attr( $cbt_key ); ?>" aria-controls="gb-<?php echo esc_attr( $cbt_key ); ?>" aria-selected="<?php echo 'parent' === $cbt_key ? 'true' : 'false'; ?>"<?php echo 'parent' === $cbt_key ? '' : ' tabindex="-1"'; ?>><?php echo esc_html( $cbt_role[0] ); ?></button>
			<?php endforeach; ?>
		</div>
		<?php foreach ( $cbt_roles as $cbt_key => $cbt_role ) : ?>
			<div class="gb-role" role="tabpanel" id="gb-<?php echo esc_attr( $cbt_key ); ?>" aria-labelledby="gb-tab-<?php echo esc_attr( $cbt_key ); ?>"<?php echo 'parent' === $cbt_key ? '' : ' hidden'; ?>>
				<?php foreach ( $cbt_role[1] as $cbt_point ) : ?>
					<div><h3><?php echo esc_html( $cbt_point[0] ); ?></h3><p><?php echo esc_html( $cbt_point[1] ); ?></p></div>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</section>

	<section class="gb-live"><div class="cbn cbn-wrap"><?php cbn_template( 'board' ); ?></div></section>

	<section class="cbn cbn-wrap gb-classes">
		<h2><?php echo esc_html( cbt_t( 'class_title' ) ); ?></h2>
		<div class="cbn-grid"><?php foreach ( cbn_featured( 6 ) as $cbt_course ) { cbn_card( $cbt_course->ID ); } ?></div>
		<?php cbt_none(); ?>
	</section>

	<section class="cbn cbn-wrap gb-ways">
		<h2><?php echo esc_html( cbt_t( 'ways_title' ) ); ?></h2>
		<div class="cbn-scroll" tabindex="0" role="region" aria-label="<?php echo esc_attr( cbt_t( 'ways_title' ) ); ?>"><table class="cbn-table">
			<thead><tr><td></td><th scope="col"><?php esc_html_e( 'Paper slips', 'gatebell' ); ?></th><th scope="col"><?php esc_html_e( 'Group chat', 'gatebell' ); ?></th><th scope="col"><?php bloginfo( 'name' ); ?></th></tr></thead>
			<tbody>
				<tr><th scope="row"><?php esc_html_e( 'You know who has answered', 'gatebell' ); ?></th><td><?php esc_html_e( 'After counting them', 'gatebell' ); ?></td><td><?php esc_html_e( 'If you scroll back', 'gatebell' ); ?></td><td><?php esc_html_e( 'A list beside the notice', 'gatebell' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Phone numbers stay private', 'gatebell' ); ?></th><td><?php esc_html_e( 'Yes', 'gatebell' ); ?></td><td><?php esc_html_e( 'Often no', 'gatebell' ); ?></td><td><?php esc_html_e( 'Yes', 'gatebell' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Each family sees only its own', 'gatebell' ); ?></th><td><?php esc_html_e( 'Yes', 'gatebell' ); ?></td><td><?php esc_html_e( 'No', 'gatebell' ); ?></td><td><?php esc_html_e( 'Yes', 'gatebell' ); ?></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Survives the bottom of a bag', 'gatebell' ); ?></th><td><?php esc_html_e( 'No', 'gatebell' ); ?></td><td><?php esc_html_e( 'Yes', 'gatebell' ); ?></td><td><?php esc_html_e( 'Yes', 'gatebell' ); ?></td></tr>
			</tbody></table></div>
	</section>

	<?php if ( $cbt_staff ) : ?>
	<section class="gb-meet"><div class="cbn-wrap gb-meet-in">
		<h2><?php echo esc_html( cbt_t( 'meet_title' ) ); ?></h2>
		<ul>
			<?php foreach ( $cbt_staff as $cbt_person ) : ?>
				<?php $cbt_slots = cbn_open_slots( $cbt_person->ID, 10 ); ?>
				<li><div><strong><?php echo esc_html( $cbt_person->display_name ); ?></strong><span><?php echo esc_html( get_user_meta( $cbt_person->ID, '_cbn_headline', true ) ); ?></span></div>
				<a class="cbn-btn" href="<?php echo esc_url( cbt_url( 'booking', array( 'with' => $cbt_person->ID ) ) ); ?>">
					<?php
					/* translators: %s: day and time. */
					echo esc_html( $cbt_slots ? sprintf( __( 'Next free: %s', 'gatebell' ), cbn_date( reset( $cbt_slots )[0], 'D H:i' ) ) : __( 'See times', 'gatebell' ) );
					?>
				</a></li>
			<?php endforeach; ?>
		</ul>
	</div></section>
	<?php endif; ?>

	<section class="cbn cbn-wrap gb-plans"><h2><?php esc_html_e( 'Clubs and fees', 'gatebell' ); ?></h2><?php cbn_template( 'pricing' ); ?></section>
	<section class="cbn cbt-narrow gb-faq"><h2><?php esc_html_e( 'Parents ask', 'gatebell' ); ?></h2><?php cbt_faq_html(); ?></section>
	<?php
	while ( have_posts() ) {
		the_post();
		if ( get_the_content() ) {
			echo '<section class="cbt-narrow cbt-prose">';
			the_content();
			echo '</section>';
		}
	}
	?>
</main>
<?php
get_footer();
