<?php
/**
 * Home page.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;
get_header();
$cbt_all    = crb_featured( 6 );
$cbt_slices = array(
	array( 'toast', __( 'Eat breakfast sitting down', 'ladlewise' ) ),
	array( 'greens', __( 'Add something green to lunch', 'ladlewise' ) ),
	array( 'berries', __( 'Keep fruit where you can see it', 'ladlewise' ) ),
	array( 'carrots', __( 'Try one new vegetable a week', 'ladlewise' ) ),
	array( 'season', __( 'Cook once with the radio on', 'ladlewise' ) ),
	array( 'board', __( 'Share a meal with someone', 'ladlewise' ) ),
);
$cbt_strip  = array( 'carrots', 'berries', 'purple', 'physalis', 'greens' );
$cbt_days   = array( __( 'M', 'ladlewise' ), __( 'T', 'ladlewise' ), __( 'W', 'ladlewise' ), __( 'T', 'ladlewise' ), __( 'F', 'ladlewise' ), __( 'S', 'ladlewise' ), __( 'S', 'ladlewise' ) );
?>
<main id="main">
	<section class="lw-hero"><div class="lw-wrap lw-hero-in">
		<div class="lw-hero-text">
			<h1><?php echo esc_html( cbt_t( 'hero_title' ) ); ?></h1>
			<p><?php echo esc_html( cbt_t( 'hero_text' ) ); ?></p>
			<ul class="lw-picks" data-picks>
				<?php foreach ( $cbt_slices as $cbt_i => $cbt_slice ) : ?>
					<li><button type="button" aria-pressed="<?php echo in_array( $cbt_i, array( 0, 1, 3 ), true ) ? 'true' : 'false'; ?>" data-slice="<?php echo (int) $cbt_i; ?>"><i aria-hidden="true"></i><?php echo esc_html( $cbt_slice[1] ); ?></button></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="lw-bowl-side">
			<div class="lw-bowl" aria-hidden="true">
				<?php foreach ( $cbt_slices as $cbt_i => $cbt_slice ) : ?>
					<div class="lw-slice<?php echo in_array( $cbt_i, array( 0, 1, 3 ), true ) ? ' is-on' : ''; ?>" style="--a:<?php echo (int) $cbt_i * 60; ?>deg;--i:<?php echo (int) $cbt_i; ?>"><?php echo cbt_img( $cbt_slice[0], '', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php endforeach; ?>
			</div>
			<?php /* translators: %d: number of habits. */ ?>
			<p class="lw-say" role="status" data-0="<?php esc_attr_e( 'An empty bowl is a fine place to start', 'ladlewise' ); ?>" data-few="<?php esc_attr_e( 'That is a week you could keep', 'ladlewise' ); ?>" data-many="<?php esc_attr_e( 'Generous. Most people start with two or three', 'ladlewise' ); ?>"><?php esc_html_e( 'That is a week you could keep', 'ladlewise' ); ?></p>
			<a class="crb-btn" href="<?php echo esc_url( cbt_catalogue() ); ?>"><?php esc_html_e( 'Find a coach to help', 'ladlewise' ); ?></a>
		</div>
	</div></section>

	<section class="lw-never" data-never><div class="lw-wrap lw-never-in">
		<h2><?php echo esc_html( cbt_t( 'never_title' ) ); ?></h2>
		<ul><?php foreach ( crb_lines( cbt_t( 'never' ) ) as $cbt_i => $cbt_line ) { echo '<li style="--i:' . (int) $cbt_i . '"><span>' . esc_html( $cbt_line ) . '</span></li>'; } ?></ul>
	</div><figure><?php echo cbt_img( 'market' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure></section>

	<section class="lw-table"><div class="lw-wrap">
		<h2><?php echo esc_html( cbt_t( 'table_title' ) ); ?></h2>
		<div class="lw-table-in">
			<div class="lw-plate lw-week" data-week>
				<h3><?php esc_html_e( 'Your week, in circles', 'ladlewise' ); ?></h3>
				<p><?php esc_html_e( 'Tap a day to try it. This one is only an example.', 'ladlewise' ); ?></p>
				<?php foreach ( array( array( __( 'Breakfast sitting down', 'ladlewise' ), '1101000' ), array( __( 'Something green at lunch', 'ladlewise' ), '0110100' ) ) as $cbt_row ) : ?>
					<p class="lw-row"><strong><?php echo esc_html( $cbt_row[0] ); ?></strong><span role="group" aria-label="<?php echo esc_attr( $cbt_row[0] ); ?>"><?php foreach ( $cbt_days as $cbt_i => $cbt_day ) { echo '<button type="button" aria-pressed="' . ( '1' === $cbt_row[1][ $cbt_i ] ? 'true' : 'false' ) . '" aria-label="' . esc_attr( date_i18n( 'l', strtotime( '2027-01-04 +' . $cbt_i . ' day' ) ) ) . '">' . esc_html( $cbt_day ) . '</button>'; } ?></span></p>
				<?php endforeach; ?>
			</div>
			<div class="lw-plate lw-talk"><h3><?php esc_html_e( 'A coach who writes back', 'ladlewise' ); ?></h3>
				<p class="lw-them"><?php esc_html_e( 'The kids ate the spinach. Nobody is more surprised than me.', 'ladlewise' ); ?></p><p class="lw-us"><?php esc_html_e( 'Quick, make it again before they notice.', 'ladlewise' ); ?></p>
				<p><?php esc_html_e( 'Messages are private and encrypted. (These two are made up.)', 'ladlewise' ); ?></p></div>
			<div class="lw-plate lw-meet"><figure><?php echo cbt_img( 'skillet' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure><div><h3><?php esc_html_e( 'Sessions that fit round dinner', 'ladlewise' ); ?></h3><p><?php esc_html_e( 'Book by video, phone or in person. The first chat is free.', 'ladlewise' ); ?></p></div></div>
		</div>
	</div></section>

	<section class="crb lw-wrap lw-coaches">
		<h2><?php esc_html_e( 'Pull up a chair with', 'ladlewise' ); ?></h2>
		<div class="crb-grid"><?php foreach ( $cbt_all as $cbt_post ) { crb_card( $cbt_post->ID ); } ?></div>
		<?php cbt_none(); ?>
	</section>

	<div class="lw-strip" aria-hidden="true"><?php foreach ( $cbt_strip as $cbt_key ) { echo '<span>' . cbt_img( $cbt_key ) . '</span>'; } // phpcs:ignore WordPress.Security.EscapeOutput ?></div>

	<section class="crb lw-wrap lw-faq"><h2><?php esc_html_e( 'Good questions', 'ladlewise' ); ?></h2><div><?php cbt_faq_html(); ?><?php echo crb_crisis(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></section>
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
