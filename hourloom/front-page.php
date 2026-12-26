<?php
/**
 * Home page. The hero is this week's real timetable, drawn as cloth.
 *
 * @package Hourloom
 */

defined( 'ABSPATH' ) || exit;
get_header();
$cbt_all     = cbn_featured( 6 );
$cbt_today   = new DateTimeImmutable( 'today', wp_timezone() );
$cbt_classes = cbn_classes( cbn_now(), gmdate( 'Y-m-d H:i:s', $cbt_today->modify( '+7 day' )->getTimestamp() ) );
$cbt_threads = array();
foreach ( $cbt_classes as $cbt_class ) {
	$cbt_day = (int) floor( ( strtotime( cbn_date( $cbt_class->starts_at, 'Y-m-d' ) ) - strtotime( $cbt_today->format( 'Y-m-d' ) ) ) / DAY_IN_SECONDS + 0.1 );
	if ( ! isset( $cbt_threads[ $cbt_class->course_id ][ $cbt_day ] ) ) {
		$cbt_threads[ $cbt_class->course_id ][ $cbt_day ] = $cbt_class;
	}
}
$cbt_threads = array_slice( $cbt_threads, 0, 6, true );
preg_match( '/src="([^"]+)"/', cbt_img( 'cloth' ), $cbt_src );
$cbt_jobs = array(
	array( __( 'Plan a term in one go', 'hourloom' ), __( 'Add a class once, repeat it for weeks. Clashes are caught before they reach anyone.', 'hourloom' ) ),
	array( __( 'Know who is coming', 'hourloom' ), __( 'Live seats, a register for each class, and a reminder email the day before.', 'hourloom' ) ),
	array( __( 'Hours that add themselves up', 'hourloom' ), __( 'Classes and one-to-one sessions become a monthly pay sheet you can download.', 'hourloom' ) ),
	array( __( 'Find good people', 'hourloom' ), __( 'Tutors apply on the site. Accept one and they can open their own hours.', 'hourloom' ) ),
);
?>
<main id="main">
	<section class="hl-hero"><div class="hl-wrap hl-hero-in">
		<div class="hl-hero-text"><h1><?php echo esc_html( cbt_t( 'hero_title' ) ); ?></h1>
			<p><?php echo esc_html( cbt_t( 'hero_text' ) ); ?></p>
			<p class="cbn-row"><a class="cbn-btn" href="<?php echo esc_url( cbt_url( 'timetable' ) ); ?>"><?php esc_html_e( 'See the timetable', 'hourloom' ); ?></a><a class="cbn-btn cbn-btn-quiet" href="<?php echo esc_url( cbt_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a tutor', 'hourloom' ); ?></a></p></div>
		<div class="hl-cloth" data-cloth style="--photo:url('<?php echo esc_url( $cbt_src ? $cbt_src[1] : '' ); ?>');--rows:<?php echo max( 3, count( $cbt_threads ) ); ?>">
			<div class="hl-days" aria-hidden="true"><?php for ( $cbt_i = 0; $cbt_i < 7; $cbt_i++ ) { echo '<span>' . esc_html( $cbt_i ? wp_date( 'D', $cbt_today->modify( "+$cbt_i day" )->getTimestamp() ) : __( 'Today', 'hourloom' ) ) . '</span>'; } ?></div>
			<?php $cbt_r = 0; foreach ( array_keys( $cbt_threads ) as $cbt_course ) { echo '<i class="hl-thread tone-' . (int) cbt_tone( $cbt_course ) . '" style="--r:' . (int) $cbt_r++ . '" aria-hidden="true"></i>'; } ?>
			<div class="hl-warp" aria-hidden="true"><?php for ( $cbt_i = 0; $cbt_i < 7; $cbt_i++ ) { echo '<i style="--c:' . (int) $cbt_i . '"></i>'; } ?></div>
			<ul class="hl-weft">
				<?php $cbt_r = 0; foreach ( $cbt_threads as $cbt_course => $cbt_days ) : ?>
					<li class="tone-<?php echo (int) cbt_tone( $cbt_course ); ?>" style="--r:<?php echo (int) $cbt_r++; ?>">
						<strong><a href="<?php echo esc_url( get_permalink( $cbt_course ) ); ?>"><?php echo esc_html( get_the_title( $cbt_course ) ); ?></a></strong>
						<?php
						foreach ( $cbt_days as $cbt_day => $cbt_class ) {
							/* translators: 1: course, 2: day and time, 3: seats left. */
							$cbt_label = sprintf( __( '%1$s, %2$s, %3$d seats left', 'hourloom' ), get_the_title( $cbt_course ), cbn_date( $cbt_class->starts_at, 'l H:i' ), max( 0, $cbt_class->seats - $cbt_class->taken ) );
							echo '<a class="hl-over" style="--c:' . (int) $cbt_day . '" href="' . esc_url( cbt_url( 'timetable', array( 'week' => cbn_date( $cbt_class->starts_at, 'Y-m-d' ) ) ) ) . '" aria-label="' . esc_attr( $cbt_label ) . '">' . esc_html( cbn_date( $cbt_class->starts_at, 'H:i' ) ) . '</a>';
						}
						?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div></section>

	<?php if ( $cbt_classes ) : ?>
	<section class="cbn hl-soon"><div class="hl-wrap hl-soon-in"><h2><?php echo esc_html( cbt_t( 'soon_title' ) ); ?></h2><?php cbn_template( 'class-list', array( 'rows' => array_slice( $cbt_classes, 0, 4 ) ) ); ?></div></section>
	<?php endif; ?>

	<section class="cbn hl-wrap hl-courses">
		<div class="hl-head-row"><h2><?php esc_html_e( 'Pick up a thread', 'hourloom' ); ?></h2><a href="<?php echo esc_url( cbt_catalogue() ); ?>"><?php esc_html_e( 'See every course', 'hourloom' ); ?></a></div>
		<div class="cbn-grid"><?php foreach ( $cbt_all as $cbt_post ) { cbn_card( $cbt_post->ID ); } ?></div>
		<?php cbt_none(); ?>
	</section>

	<section class="hl-learn"><figure><?php echo cbt_img( 'laptop' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure><div>
		<h2><?php esc_html_e( 'Between classes, it keeps going', 'hourloom' ); ?></h2>
		<ul><li><?php esc_html_e( 'Short lessons you can reread before the next class', 'hourloom' ); ?></li><li><?php esc_html_e( 'Quizzes that tell you why, not just wrong', 'hourloom' ); ?></li><li><?php esc_html_e( 'Assignments your tutor answers in writing', 'hourloom' ); ?></li><li><?php esc_html_e( 'Your progress and your classes on one page', 'hourloom' ); ?></li></ul>
		<a class="cbn-btn" href="<?php echo esc_url( cbt_url( 'dashboard' ) ); ?>"><?php esc_html_e( 'Open my week', 'hourloom' ); ?></a></div></section>

	<section class="hl-run"><div class="hl-wrap">
		<h2><?php echo esc_html( cbt_t( 'tutor_title' ) ); ?></h2>
		<div class="hl-run-in"><ul><?php foreach ( $cbt_jobs as $cbt_i => $cbt_job ) { echo '<li class="tone-' . (int) $cbt_i . '"><h3>' . esc_html( $cbt_job[0] ) . '</h3><p>' . esc_html( $cbt_job[1] ) . '</p></li>'; } ?></ul>
		<figure><?php echo cbt_img( 'stairs' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><figcaption><a class="cbn-btn" href="<?php echo esc_url( cbt_url( 'tutor-apply' ) ); ?>"><?php esc_html_e( 'Teach with us', 'hourloom' ); ?></a></figcaption></figure></div>
	</div></section>

	<section class="cbn hl-wrap hl-plans"><h2><?php esc_html_e( 'One price, the whole timetable', 'hourloom' ); ?></h2><?php cbn_template( 'pricing' ); ?></section>
	<section class="hl-ask"><div class="cbn hl-wrap hl-ask-in"><h2><?php esc_html_e( 'Loose ends', 'hourloom' ); ?></h2><div><?php cbt_faq_html(); ?></div></div></section>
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
