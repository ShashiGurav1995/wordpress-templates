<?php
/**
 * Home page.
 *
 * @package Nextward
 */

defined( 'ABSPATH' ) || exit;
get_header();
$cbt_all    = crb_featured( 12 );
$cbt_queues = crb_queue_listings();
$cbt_stops  = array(
	array( 'home', __( 'At home', 'nextward' ), 15, 40, __( 'Join from the sofa', 'nextward' ) ),
	array( 'breakfast', __( 'Breakfast', 'nextward' ), 18, 25, __( 'Time for breakfast', 'nextward' ) ),
	array( 'walk', __( 'A walk', 'nextward' ), 21, 12, __( 'Stretch your legs', 'nextward' ) ),
	array( 'room', __( 'Back here', 'nextward' ), 23, 4, __( 'Head back now', 'nextward' ) ),
);
$cbt_flap   = function ( $text ) {
	$out = '';
	foreach ( str_split( str_pad( (string) $text, 2, '0', STR_PAD_LEFT ) ) as $char ) {
		$out .= '<i>' . esc_html( $char ) . '</i>';
	}
	return $out;
};
$cbt_steps = array(
	array( 'phone', __( 'Take a number or book a time', 'nextward' ), __( 'The queue is live. So are the free times.', 'nextward' ) ),
	array( 'home', __( 'Answer the questions at home', 'nextward' ), __( 'No clipboard, no strangers reading over your shoulder.', 'nextward' ) ),
	array( 'walk', __( 'Go and do something else', 'nextward' ), __( 'Your ticket page counts down for you.', 'nextward' ) ),
	array( 'smile', __( 'Walk in when it is your turn', 'nextward' ), __( 'Your clinician has read what you shared.', 'nextward' ) ),
);
?>
<main id="main">
	<section class="nw-hero" data-board>
		<div class="nw-photos" aria-hidden="true">
			<?php foreach ( $cbt_stops as $cbt_i => $cbt_stop ) : ?>
				<div class="nw-photo<?php echo $cbt_i ? '' : ' is-on'; ?>"><?php echo cbt_img( $cbt_stop[0], '', 0 === $cbt_i ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endforeach; ?>
		</div>
		<div class="nw-ticket">
			<h1><?php echo esc_html( cbt_t( 'hero_title' ) ); ?></h1>
			<p><?php echo esc_html( cbt_t( 'hero_text' ) ); ?></p>
			<p class="crb-row"><a class="crb-btn" href="<?php echo esc_url( cbt_url( 'queue' ) ); ?>"><?php esc_html_e( 'Take a number', 'nextward' ); ?></a>
			<a class="crb-btn crb-btn-quiet" href="<?php echo esc_url( cbt_catalogue() ); ?>"><?php esc_html_e( 'Book a time', 'nextward' ); ?></a></p>
		</div>
		<div class="nw-flaps">
			<dl aria-label="<?php esc_attr_e( 'Example of a ticket counting down', 'nextward' ); ?>">
				<div><dt><?php esc_html_e( 'Now serving', 'nextward' ); ?></dt><dd data-f="now"><?php echo $cbt_flap( 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></dd></div>
				<div class="is-you"><dt><?php esc_html_e( 'You are', 'nextward' ); ?></dt><dd><?php echo $cbt_flap( 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></dd></div>
				<div><dt><?php esc_html_e( 'Minutes left', 'nextward' ); ?></dt><dd data-f="min"><?php echo $cbt_flap( 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></dd></div>
			</dl>
			<p class="nw-say" data-say><?php echo esc_html( $cbt_stops[0][4] ); ?></p>
			<div class="nw-stops" role="group" aria-label="<?php esc_attr_e( 'Where you could be while you wait', 'nextward' ); ?>">
				<?php foreach ( $cbt_stops as $cbt_i => $cbt_stop ) : ?>
					<button type="button" aria-pressed="<?php echo $cbt_i ? 'false' : 'true'; ?>" data-now="<?php echo (int) $cbt_stop[2]; ?>" data-min="<?php echo (int) $cbt_stop[3]; ?>" data-text="<?php echo esc_attr( $cbt_stop[4] ); ?>"><?php echo esc_html( $cbt_stop[1] ); ?></button>
				<?php endforeach; ?>
				<button type="button" class="nw-pause" data-pause data-play="<?php esc_attr_e( 'Play', 'nextward' ); ?>"><?php esc_html_e( 'Pause', 'nextward' ); ?></button>
			</div>
		</div>
	</section>

	<?php if ( $cbt_queues ) : ?>
	<section class="crb nw-live"><div class="nw-wrap">
		<h2><?php esc_html_e( 'Queues today', 'nextward' ); ?></h2>
		<ul>
			<?php foreach ( $cbt_queues as $cbt_post ) : ?>
				<?php $cbt_q = crb_queue_state( $cbt_post->ID ); ?>
				<li data-queue="<?php echo (int) $cbt_post->ID; ?>"><a href="<?php echo esc_url( cbt_url( 'queue', array( 'at' => $cbt_post->ID ) ) ); ?>">
					<strong><?php echo esc_html( get_the_title( $cbt_post ) ); ?></strong>
					<?php if ( $cbt_q['open'] ) : ?>
						<span><b data-waiting><?php echo (int) $cbt_q['waiting']; ?></b> <?php esc_html_e( 'waiting', 'nextward' ); ?></span>
						<span data-wait><?php echo esc_html( crb_wait_text( $cbt_q['wait'] ) ); ?></span>
					<?php else : ?>
						<span><?php esc_html_e( 'Closed right now', 'nextward' ); ?></span>
					<?php endif; ?>
				</a></li>
			<?php endforeach; ?>
		</ul>
	</div></section>
	<?php endif; ?>

	<section class="nw-board"><div class="nw-wrap">
		<div class="nw-board-head"><h2><?php echo esc_html( cbt_t( 'board_title' ) ); ?></h2><a href="<?php echo esc_url( add_query_arg( 'sort', 'soon', cbt_catalogue() ) ); ?>"><?php esc_html_e( 'See everyone', 'nextward' ); ?></a></div>
		<ol data-rows>
			<?php
			$cbt_rows = array_filter( $cbt_all, function ( $post ) { return crb_next_label( $post->ID ); } );
			usort( $cbt_rows, function ( $a, $b ) { return strcmp( crb_meta( $a->ID, 'next' ), crb_meta( $b->ID, 'next' ) ); } );
			foreach ( array_slice( $cbt_rows, 0, 7 ) as $cbt_i => $cbt_post ) :
				$cbt_next  = crb_meta( $cbt_post->ID, 'next' );
				$cbt_topic = get_the_terms( $cbt_post->ID, 'crb_topic' );
				?>
				<li style="--i:<?php echo (int) $cbt_i; ?>"><a href="<?php echo esc_url( cbt_url( 'book', array( 'with' => $cbt_post->ID ) ) ); ?>">
					<b><?php echo esc_html( crb_date( $cbt_next, 'H:i' ) ); ?></b><span class="nw-day"><?php echo esc_html( crb_date( $cbt_next, 'Y-m-d' ) === wp_date( 'Y-m-d' ) ? __( 'Today', 'nextward' ) : crb_date( $cbt_next, 'D j M' ) ); ?></span>
					<strong><?php echo esc_html( get_the_title( $cbt_post ) ); ?></strong><span><?php echo esc_html( $cbt_topic && ! is_wp_error( $cbt_topic ) ? $cbt_topic[0]->name : '' ); ?></span><em><?php echo crb_price_html( $cbt_post->ID ); // phpcs:ignore WordPress.Security.EscapeOutput ?></em>
				</a></li>
			<?php endforeach; ?>
		</ol>
		<?php cbt_none(); ?>
	</div></section>

	<section class="nw-visit"><div class="nw-wrap">
		<h2><?php echo esc_html( cbt_t( 'steps_title' ) ); ?></h2>
		<ol>
			<?php foreach ( $cbt_steps as $cbt_step ) : ?>
				<li><figure><?php echo cbt_img( $cbt_step[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure><h3><?php echo esc_html( $cbt_step[1] ); ?></h3><p><?php echo esc_html( $cbt_step[2] ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</div></section>

	<section class="nw-share"><div class="nw-wrap nw-share-in">
		<div><h2><?php echo esc_html( cbt_t( 'share_title' ) ); ?></h2><p><?php echo esc_html( cbt_t( 'share_text' ) ); ?></p>
			<p><a href="<?php echo esc_url( cbt_url( 'dashboard', array( 'tab' => 'privacy' ) ) ); ?>"><?php esc_html_e( 'See your privacy page', 'nextward' ); ?></a></p></div>
		<div class="nw-demo" data-share>
			<p class="nw-demo-label"><?php esc_html_e( 'What the clinic sees (an example)', 'nextward' ); ?></p>
			<dl aria-live="polite"><dt><?php esc_html_e( 'What would you like help with?', 'nextward' ); ?></dt><dd><?php esc_html_e( 'Knee pain when I climb stairs', 'nextward' ); ?></dd><dt><?php esc_html_e( 'Any allergies?', 'nextward' ); ?></dt><dd><?php esc_html_e( 'Penicillin', 'nextward' ); ?></dd></dl>
			<button type="button" role="switch" aria-checked="false"><i aria-hidden="true"></i><?php esc_html_e( 'Share with the clinic', 'nextward' ); ?></button>
		</div>
	</div></section>

	<section class="crb nw-wrap nw-people">
		<h2><?php esc_html_e( 'Who you can see', 'nextward' ); ?></h2>
		<div class="crb-grid"><?php foreach ( array_slice( $cbt_all, 1, 6 ) as $cbt_post ) { crb_card( $cbt_post->ID ); } ?></div>
	</section>

	<section class="crb nw-wrap nw-faq"><h2><?php esc_html_e( 'Before you ask at the desk', 'nextward' ); ?></h2><div><?php cbt_faq_html(); ?><?php echo crb_crisis(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></section>
	<section class="nw-staff"><div class="nw-wrap"><h2><?php esc_html_e( 'Run a clinic?', 'nextward' ); ?></h2><p><?php esc_html_e( 'Open a queue, call the next number, accept requests and read shared forms from one desk.', 'nextward' ); ?></p><a class="crb-btn" href="<?php echo esc_url( cbt_url( 'apply' ) ); ?>"><?php esc_html_e( 'List your clinic', 'nextward' ); ?></a></div></section>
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
