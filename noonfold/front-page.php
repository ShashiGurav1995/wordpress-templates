<?php
/**
 * Home page.
 *
 * @package Noonfold
 */

get_header();
$noonfold_day = array();
foreach ( noonfold_items( 'cpk_resource', 12 ) as $noonfold_item ) {
	if ( preg_match( '/^(\d{1,2}):(\d{2})$/', cpk_meta( $noonfold_item->ID, 'hour' ), $noonfold_m ) ) {
		$noonfold_day[] = array(
			'at'   => $noonfold_m[1] + $noonfold_m[2] / 60,
			'min'  => (int) cpk_meta( $noonfold_item->ID, 'minutes', 15 ),
			'time' => cpk_meta( $noonfold_item->ID, 'hour' ),
			'post' => $noonfold_item,
		);
	}
}
usort(
	$noonfold_day,
	function ( $a, $b ) {
		return $a['at'] <=> $b['at'];
	}
);
$noonfold_meet = array( array( 9, 9.45, 'Sync' ), array( 11.65, 12.9, 'Review' ), array( 13.8, 14.45, 'Client call' ), array( 16.85, 17.45, 'Wrap-up' ) );
?>
<section class="hero" data-day>
	<div class="wrap hero__in">
		<div class="hero__text">
			<h1><?php noonfold_e( 'hero_title' ); ?></h1>
			<p><?php noonfold_e( 'hero_text' ); ?></p>
			<p class="hero__do"><a class="btn" href="<?php echo esc_url( noonfold_url( 'cpk_resource' ) ); ?>"><?php noonfold_e( 'hero_cta' ); ?></a> <a class="textlink" href="<?php echo esc_url( noonfold_url( 'join' ) ); ?>"><?php noonfold_e( 'hero_cta2' ); ?></a></p>
		</div>
		<?php if ( $noonfold_day ) : ?>
		<div class="hero__slip" aria-live="polite">
			<?php foreach ( $noonfold_day as $noonfold_i => $noonfold_s ) : ?>
				<div class="tip" data-tip="<?php echo (int) $noonfold_i; ?>"<?php echo $noonfold_i ? ' hidden' : ''; ?>>
					<?php echo get_the_post_thumbnail( $noonfold_s['post'], 'noonfold-card', array( 'alt' => '', 'loading' => $noonfold_i ? 'lazy' : 'eager' ) ); ?>
					<p class="tip__time"><?php echo esc_html( $noonfold_s['time'] ); ?></p>
					<h2><?php echo esc_html( $noonfold_s['post']->post_title ); ?></h2>
					<p><?php echo esc_html( $noonfold_s['post']->post_excerpt ); ?></p>
					<a class="textlink" href="<?php echo esc_url( get_permalink( $noonfold_s['post'] ) ); ?>"><?php /* translators: %d: minutes */ printf( esc_html__( 'Open this %d-minute session', 'noonfold' ), (int) $noonfold_s['min'] ); ?></a>
				</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>
	<?php if ( $noonfold_day ) : ?>
	<div class="day">
		<svg class="day__arc" viewBox="0 0 1000 200" preserveAspectRatio="none" aria-hidden="true"><path d="M0 196 Q500 -170 1000 196" vector-effect="non-scaling-stroke"/></svg>
		<div class="day__sun" aria-hidden="true"></div>
		<div class="day__strip">
			<?php foreach ( $noonfold_meet as $noonfold_b ) : ?>
				<span class="day__meet" style="--a:<?php echo esc_attr( $noonfold_b[0] ); ?>;--b:<?php echo esc_attr( $noonfold_b[1] ); ?>"><?php echo esc_html( $noonfold_b[2] ); ?></span>
			<?php endforeach; ?>
			<?php foreach ( $noonfold_day as $noonfold_i => $noonfold_s ) : ?>
				<button type="button" class="flap" data-at="<?php echo esc_attr( $noonfold_s['at'] ); ?>" data-i="<?php echo (int) $noonfold_i; ?>" style="--a:<?php echo esc_attr( $noonfold_s['at'] ); ?>;--b:<?php echo esc_attr( $noonfold_s['at'] + max( 0.28, $noonfold_s['min'] / 60 ) ); ?>"><span class="flap__lid" aria-hidden="true"></span><span class="screen-reader-text"><?php echo esc_html( $noonfold_s['time'] . ' ' . $noonfold_s['post']->post_title ); ?></span></button>
			<?php endforeach; ?>
		</div>
		<div class="day__hours" aria-hidden="true">
			<?php foreach ( range( 9, 18 ) as $noonfold_h ) : ?>
				<span style="--a:<?php echo (int) $noonfold_h; ?>"><?php echo esc_html( $noonfold_h > 12 ? ( $noonfold_h - 12 ) . ' pm' : $noonfold_h . ( 12 === $noonfold_h ? ' pm' : ' am' ) ); ?></span>
			<?php endforeach; ?>
		</div>
		<label class="screen-reader-text" for="sun"><?php esc_html_e( 'Hour of the working day', 'noonfold' ); ?></label>
		<input class="day__range" id="sun" type="range" min="9" max="18" step="0.05" value="12.5">
	</div>
	<p class="wrap day__hint"><?php noonfold_e( 'day_hint' ); ?></p>
	<?php endif; ?>
</section>

<section class="wrap block">
	<div class="lead"><h2><?php noonfold_e( 'goals_title' ); ?></h2><p><?php noonfold_e( 'goals_text' ); ?></p></div>
	<?php if ( noonfold_portal() ) : ?>
		<?php $noonfold_goals = get_terms( array( 'taxonomy' => 'cpk_topic' ) ); ?>
		<?php if ( $noonfold_goals && ! is_wp_error( $noonfold_goals ) ) : ?>
			<ul class="goals">
				<?php foreach ( $noonfold_goals as $noonfold_goal ) : ?>
					<li><a href="<?php echo esc_url( noonfold_url( 'cpk_resource', array( 'about' => $noonfold_goal->slug ) ) ); ?>"><?php echo esc_html( $noonfold_goal->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<div class="cards cards--resource cards--feature">
			<?php
			foreach ( noonfold_items( 'cpk_resource', 5 ) as $noonfold_item ) {
				cpk_card( $noonfold_item->ID );
			}
			?>
		</div>
	<?php endif; ?>
</section>

<section class="seen" data-seen>
	<div class="wrap seen__in">
		<div class="lead"><h2><?php noonfold_e( 'seen_title' ); ?></h2><p><?php noonfold_e( 'seen_text' ); ?></p></div>
		<div class="sheet">
			<div class="sheet__open"><h3><?php esc_html_e( 'HR sees', 'noonfold' ); ?></h3><ul><?php foreach ( array_filter( explode( "\n", noonfold_t( 'seen_open' ) ) ) as $noonfold_line ) : ?><li><?php echo esc_html( $noonfold_line ); ?></li><?php endforeach; ?></ul></div>
			<div class="sheet__shut"><div class="sheet__back"><h3><?php esc_html_e( 'HR never sees', 'noonfold' ); ?></h3><ul><?php foreach ( array_filter( explode( "\n", noonfold_t( 'seen_closed' ) ) ) as $noonfold_line ) : ?><li><?php echo esc_html( $noonfold_line ); ?></li><?php endforeach; ?></ul></div></div>
		</div>
	</div>
</section>

<section class="wrap block roles" data-tabs>
	<h2><?php esc_html_e( 'One portal, four ways in', 'noonfold' ); ?></h2>
	<?php
	$noonfold_roles = array(
		__( 'Employees', 'noonfold' )    => array( __( 'Pick a session and an open time. It takes about two minutes on a phone.', 'noonfold' ), __( 'Decide what to share in the intake form. Skip what you like.', 'noonfold' ), __( 'Get a reminder, turn up, and message your provider afterwards.', 'noonfold' ), 'book' ),
		__( 'HR teams', 'noonfold' )     => array( __( 'Send headcount, sites and shifts.', 'noonfold' ), __( 'Approve a calendar for the quarter.', 'noonfold' ), __( 'Read totals each month and move sessions to the hours that fill.', 'noonfold' ), 'join' ),
		__( 'Providers', 'noonfold' )    => array( __( 'Set weekly hours, session length and places.', 'noonfold' ), __( 'Confirm or decline requests in the workspace.', 'noonfold' ), __( 'Read what the person agreed to share before you meet.', 'noonfold' ), 'workspace' ),
		__( 'Coordinators', 'noonfold' ) => array( __( 'See every request that still waits for an answer.', 'noonfold' ), __( 'Answer enquiries and assign staff to listings.', 'noonfold' ), __( 'Check the activity log when someone asks who opened what.', 'noonfold' ), 'workspace' ),
	);
	$noonfold_i     = 0;
	?>
	<div class="tabs" role="tablist" aria-label="<?php esc_attr_e( 'Choose a role', 'noonfold' ); ?>">
		<?php foreach ( array_keys( $noonfold_roles ) as $noonfold_name ) : ?>
			<button type="button" role="tab" id="role-<?php echo (int) $noonfold_i; ?>" aria-controls="panel-<?php echo (int) $noonfold_i; ?>" aria-selected="<?php echo $noonfold_i ? 'false' : 'true'; ?>"<?php echo $noonfold_i ? ' tabindex="-1"' : ''; ?>><?php echo esc_html( $noonfold_name ); ?></button>
			<?php $noonfold_i++; ?>
		<?php endforeach; ?>
	</div>
	<?php $noonfold_i = 0; ?>
	<?php foreach ( $noonfold_roles as $noonfold_name => $noonfold_steps ) : ?>
		<div class="panel" role="tabpanel" id="panel-<?php echo (int) $noonfold_i; ?>" aria-labelledby="role-<?php echo (int) $noonfold_i; ?>"<?php echo $noonfold_i ? ' hidden' : ''; ?>>
			<ol><?php foreach ( array_slice( $noonfold_steps, 0, 3 ) as $noonfold_step ) : ?><li><?php echo esc_html( $noonfold_step ); ?></li><?php endforeach; ?></ol>
			<a class="textlink" href="<?php echo esc_url( noonfold_url( $noonfold_steps[3] ) ); ?>"><?php echo esc_html( array( 'book' => __( 'Request a session', 'noonfold' ), 'join' => __( 'Plan a programme', 'noonfold' ), 'workspace' => __( 'Open the workspace', 'noonfold' ) )[ $noonfold_steps[3] ] ); ?></a>
		</div>
		<?php $noonfold_i++; ?>
	<?php endforeach; ?>
</section>

<section class="cost" data-cost data-currency="<?php echo esc_attr( noonfold_portal() ? cpk_setting( 'currency' ) : '₹' ); ?>">
	<div class="wrap">
		<div class="lead"><h2><?php noonfold_e( 'cost_title' ); ?></h2><p><?php noonfold_e( 'cost_text' ); ?></p></div>
		<div class="cost__set"><label for="people"><?php esc_html_e( 'Employees', 'noonfold' ); ?></label><input id="people" type="range" min="10" max="1000" step="10" value="120"><output for="people">120</output></div>
		<div class="plans">
			<?php foreach ( array( 1, 2, 3 ) as $noonfold_n ) : ?>
				<div class="plan" data-price="<?php echo esc_attr( (float) noonfold_t( "plan{$noonfold_n}_price" ) ); ?>">
					<h3><?php noonfold_e( "plan{$noonfold_n}_name" ); ?></h3>
					<p class="plan__sum"><strong></strong> <?php esc_html_e( 'a month', 'noonfold' ); ?></p>
					<p><?php noonfold_e( "plan{$noonfold_n}_text" ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<p><a class="textlink" href="<?php echo esc_url( noonfold_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Compare plans in full', 'noonfold' ); ?></a></p>
	</div>
</section>

<?php if ( noonfold_portal() ) : ?>
<section class="wrap block">
	<div class="lead"><h2><?php noonfold_e( 'people_title' ); ?></h2><p><a class="textlink" href="<?php echo esc_url( noonfold_url( 'cpk_provider' ) ); ?>"><?php esc_html_e( 'See all providers', 'noonfold' ); ?></a></p></div>
	<div class="cards cards--provider">
		<?php
		foreach ( noonfold_items( 'cpk_provider', 4 ) as $noonfold_item ) {
			cpk_card( $noonfold_item->ID );
		}
		?>
	</div>
</section>
<section class="wrap block asks"><h2><?php esc_html_e( 'Questions people ask first', 'noonfold' ); ?></h2><div><?php noonfold_questions( 5 ); ?></div></section>
<?php endif; ?>

<section class="end">
	<figure class="end__pic"><?php noonfold_photo( 'end_photo', 'team', __( 'Six colleagues laughing together around a table', 'noonfold' ), '(max-width: 900px) 100vw, 55vw' ); ?></figure>
	<div class="end__text"><h2><?php noonfold_e( 'end_title' ); ?></h2><p><?php noonfold_e( 'end_text' ); ?></p><a class="btn" href="<?php echo esc_url( noonfold_url( 'join' ) ); ?>"><?php noonfold_e( 'hero_cta2' ); ?></a></div>
</section>
<?php
get_footer();
