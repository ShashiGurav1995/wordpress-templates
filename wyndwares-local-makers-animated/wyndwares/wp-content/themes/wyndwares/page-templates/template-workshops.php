<?php
/**
 * Template Name: Workshops calendar
 *
 * @package Wyndwares
 */

get_header();

// phpcs:ignore WordPress.Security.NonceVerification
$wynd_craft = isset( $_GET['craft'] ) ? sanitize_title( wp_unslash( $_GET['craft'] ) ) : '';

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head">
		<div class="wrap">
			<?php wyndwares_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<div class="page-head__lead"><p><?php echo esc_html( get_the_excerpt() ); ?></p></div>
			<?php endif; ?>
		</div>
	</header>

	<div class="wrap section section--flush">
		<?php if ( wyndwares_core() ) : ?>
			<?php
			$wynd_crafts = get_terms(
				array(
					'taxonomy'   => 'wynd_craft',
					'hide_empty' => false,
				)
			);
			$wynd_with   = array();
			foreach ( (array) $wynd_crafts as $wynd_t ) {
				if ( $wynd_t instanceof WP_Term && wynd_upcoming_sessions( 1, $wynd_t->slug ) ) {
					$wynd_with[] = $wynd_t;
				}
			}
			?>
			<?php if ( $wynd_with ) : ?>
				<nav class="pills" aria-label="<?php esc_attr_e( 'Filter workshops by craft', 'wyndwares' ); ?>">
					<a class="pill<?php echo '' === $wynd_craft ? ' is-current' : ''; ?>" href="<?php echo esc_url( get_permalink() ); ?>" <?php echo '' === $wynd_craft ? 'aria-current="page"' : ''; ?>><?php esc_html_e( 'All crafts', 'wyndwares' ); ?></a>
					<?php foreach ( $wynd_with as $wynd_t ) : ?>
						<a class="pill<?php echo $wynd_craft === $wynd_t->slug ? ' is-current' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'craft', $wynd_t->slug, get_permalink() ) ); ?>" <?php echo $wynd_craft === $wynd_t->slug ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $wynd_t->name ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>

			<?php echo do_shortcode( '[wynd_workshops limit="40" craft="' . esc_attr( $wynd_craft ) . '"]' ); ?>

			<div class="split split--note">
				<div class="aside-note">
					<h2><?php esc_html_e( 'How booking works', 'wyndwares' ); ?></h2>
					<p><?php esc_html_e( 'Pick a date and send a booking request. The maker confirms your seat, usually within a day, and tells you how to pay. Cancel from your dashboard any time before the class.', 'wyndwares' ); ?></p>
				</div>
				<div class="aside-note">
					<h2><?php esc_html_e( 'Teach a class', 'wyndwares' ); ?></h2>
					<p><?php esc_html_e( 'Makers can add workshops with dates and seat limits from their dashboard. Bookings, reminders and messages are handled for you.', 'wyndwares' ); ?></p>
					<a class="link-more" href="<?php echo esc_url( wynd_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'Sell on Wyndwares', 'wyndwares' ); ?></a>
				</div>
			</div>
		<?php else : ?>
			<?php wyndwares_needs_core(); ?>
		<?php endif; ?>

		<?php if ( get_the_content() ) : ?>
			<div class="prose"><?php the_content(); ?></div>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
