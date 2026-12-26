<?php
/**
 * Home page.
 *
 * @package Lamplane
 */

defined( 'ABSPATH' ) || exit;
get_header();
$cbt_all    = crb_featured( 7 );
$cbt_topics = get_terms( array( 'taxonomy' => 'crb_topic', 'hide_empty' => true, 'number' => 7 ) );
$cbt_chips  = is_wp_error( $cbt_topics ) ? array() : wp_list_pluck( $cbt_topics, 'name', 'slug' );
$cbt_chips += array( 'is-online' => __( 'Online', 'lamplane' ), 'is-evening' => __( 'Evenings', 'lamplane' ) );
$cbt_check  = array(
	array( __( 'They give us a number', 'lamplane' ), __( 'And the name of the register it belongs to.', 'lamplane' ) ),
	array( __( 'We look it up', 'lamplane' ), __( 'On the public register, not on their website.', 'lamplane' ) ),
	array( __( 'We write down the date', 'lamplane' ), __( 'You see it on the profile, next to the tick.', 'lamplane' ) ),
	array( __( 'A year later, we look again', 'lamplane' ), __( 'If we have not, the tick goes out by itself.', 'lamplane' ) ),
);
?>
<main id="main">
	<section class="ll-hero" data-street>
		<div class="ll-wrap ll-hero-in">
			<h1><?php echo esc_html( cbt_t( 'hero_title' ) ); ?></h1>
			<div><p><?php echo esc_html( cbt_t( 'hero_text' ) ); ?></p>
			<div class="ll-chips" role="group" aria-label="<?php esc_attr_e( 'What is on your mind?', 'lamplane' ); ?>">
				<?php foreach ( $cbt_chips as $cbt_key => $cbt_name ) : ?>
					<button type="button" aria-pressed="false" data-key="<?php echo esc_attr( $cbt_key ); ?>"><?php echo esc_html( $cbt_name ); ?></button>
				<?php endforeach; ?>
			</div></div>
		</div>
		<p class="ll-count ll-wrap" role="status" data-one="<?php esc_attr_e( '1 lamp is on', 'lamplane' ); ?>" data-many="<?php /* translators: %d: number of therapists. */ esc_attr_e( '%d lamps are on', 'lamplane' ); ?>"><?php echo esc_html( sprintf( __( '%d lamps are on', 'lamplane' ), count( $cbt_all ) ) ); ?></p>
		<ul class="ll-street" tabindex="0" aria-label="<?php esc_attr_e( 'Therapists', 'lamplane' ); ?>">
			<?php foreach ( $cbt_all as $cbt_i => $cbt_post ) : ?>
				<li class="ll-house is-<?php echo (int) ( $cbt_i % 7 ); ?>" style="--i:<?php echo (int) $cbt_i; ?>" data-keys="<?php echo esc_attr( implode( ' ', cbt_lamp_keys( $cbt_post->ID ) ) ); ?>">
					<a href="<?php echo esc_url( get_permalink( $cbt_post ) ); ?>">
						<span class="ll-roof" aria-hidden="true"></span>
						<span class="ll-attic" aria-hidden="true"><i></i><i></i></span>
						<span class="ll-window"><?php echo crb_cover( $cbt_post->ID ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span class="ll-sign"><strong><?php echo esc_html( get_the_title( $cbt_post ) ); ?></strong><span><?php echo esc_html( crb_meta( $cbt_post->ID, 'headline' ) ); ?></span></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php cbt_none(); ?>
	</section>

	<section class="ll-check"><div class="ll-wrap ll-check-in">
		<div><h2><?php echo esc_html( cbt_t( 'verify_title' ) ); ?></h2><p><?php echo esc_html( cbt_t( 'verify_text' ) ); ?></p>
			<p><a href="<?php echo esc_url( cbt_url( 'verify' ) ); ?>"><?php esc_html_e( 'Read what verified means here', 'lamplane' ); ?></a></p></div>
		<ol data-check>
			<?php foreach ( $cbt_check as $cbt_i => $cbt_step ) : ?>
				<li style="--i:<?php echo (int) $cbt_i; ?>"><i aria-hidden="true"></i><div><h3><?php echo esc_html( $cbt_step[0] ); ?></h3><p><?php echo esc_html( $cbt_step[1] ); ?></p></div></li>
			<?php endforeach; ?>
		</ol>
	</div></section>

	<section class="ll-first"><div class="ll-wrap">
		<h2><?php echo esc_html( cbt_t( 'first_title' ) ); ?></h2>
		<div class="ll-first-in">
			<figure><?php echo cbt_img( 'house' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
			<div><h3><?php esc_html_e( 'Before', 'lamplane' ); ?></h3><p><?php esc_html_e( 'You answer a few questions at home, or none. You decide whether your therapist sees them.', 'lamplane' ); ?></p></div>
			<figure><?php echo cbt_img( 'tea' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
			<div><h3><?php esc_html_e( 'The first ten minutes', 'lamplane' ); ?></h3><p><?php esc_html_e( 'They explain how they work, what stays private and what does not. You can ask anything.', 'lamplane' ); ?></p></div>
			<figure><?php echo cbt_img( 'peonies' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
			<div><h3><?php esc_html_e( 'At the end', 'lamplane' ); ?></h3><p><?php esc_html_e( 'You choose whether to come back. "I will think about it" is a complete answer.', 'lamplane' ); ?></p></div>
		</div>
	</div></section>

	<section class="crb ll-wrap ll-rooms">
		<div class="ll-rooms-head"><h2><?php esc_html_e( 'See the room before the person', 'lamplane' ); ?></h2><a href="<?php echo esc_url( cbt_catalogue() ); ?>"><?php esc_html_e( 'See every therapist', 'lamplane' ); ?></a></div>
		<div class="crb-grid"><?php foreach ( array_slice( $cbt_all, 0, 6 ) as $cbt_post ) { crb_card( $cbt_post->ID ); } ?></div>
	</section>

	<section class="ll-ask"><div class="crb ll-wrap ll-ask-in">
		<figure><?php echo cbt_img( 'lamp' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
		<div><h2><?php esc_html_e( 'Things people wonder first', 'lamplane' ); ?></h2><?php cbt_faq_html(); ?><?php echo crb_crisis(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div></section>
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
