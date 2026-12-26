<?php
/**
 * Home page.
 *
 * @package Farstill
 */

defined( 'ABSPATH' ) || exit;
get_header();
$cbt_all    = crb_featured( 24 );
$cbt_levels = cbt_get( 'levels' );
$cbt_keys   = array_keys( $cbt_levels );
$cbt_line   = array( // Photo => [where the horizon sits in it, width divided by height, which part to centre on].
	'h2' => array( 0.335, 0.97 ),
	'h1' => array( 0.265, 2.46, 0.18 ),
	'h3' => array( 0.480, 1.45 ),
	'h4' => array( 0.560, 0.75 ),
	'patchy' => array( 0.420, 1.54 ),
);
$cbt_dates  = array_slice( cbt_all_dates( $cbt_all ), 0, 40 );
$cbt_months = array();
foreach ( $cbt_dates as $cbt_d ) {
	$cbt_months[ substr( $cbt_d['from'], 0, 7 ) ] = date_i18n( 'F', strtotime( $cbt_d['from'] . ' 12:00 UTC' ) );
}
$cbt_months = array_slice( $cbt_months, 0, 5, true );
?>
<main id="main">
	<section class="fs-hero" data-quiet data-level="1">
		<div class="fs-views" aria-hidden="true"><?php foreach ( $cbt_keys as $cbt_i => $cbt_key ) { echo '<div class="' . ( 1 === $cbt_i ? 'is-on' : '' ) . '">' . cbt_img( $cbt_key, '', 1 === $cbt_i ) . '</div>'; } // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<div class="fs-wrap fs-hero-in">
			<h1><?php echo esc_html( cbt_t( 'hero_title' ) ); ?></h1>
			<p><?php echo esc_html( cbt_t( 'hero_text' ) ); ?></p>
			<div class="fs-dial">
				<label class="screen-reader-text" for="fs-range"><?php esc_html_e( 'How quiet?', 'farstill' ); ?></label>
				<input type="range" id="fs-range" min="0" max="2" step="1" value="1" aria-valuetext="<?php echo esc_attr( $cbt_levels['patchy'] ); ?>">
				<div class="fs-marks" aria-hidden="true"><?php foreach ( $cbt_levels as $cbt_key => $cbt_name ) { echo '<span class="fs-signal is-' . esc_attr( $cbt_key ) . '"><i><b></b><b></b><b></b><b></b></i>' . esc_html( $cbt_name ) . '</span>'; } ?></div>
			</div>
			<div class="fs-found" aria-live="polite">
				<?php foreach ( $cbt_keys as $cbt_i => $cbt_key ) : ?>
					<ul data-for="<?php echo (int) $cbt_i; ?>" data-name="<?php echo esc_attr( $cbt_levels[ $cbt_key ] ); ?>"<?php echo 1 === $cbt_i ? '' : ' hidden'; ?>>
						<?php
						foreach ( $cbt_all as $cbt_post ) {
							if ( $cbt_key === crb_meta( $cbt_post->ID, 'level' ) ) {
								echo '<li><a href="' . esc_url( get_permalink( $cbt_post ) ) . '"><strong>' . esc_html( get_the_title( $cbt_post ) ) . '</strong><span>' . crb_price_html( $cbt_post->ID ) . '</span></a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
							}
						}
						?>
						<li class="fs-all"><a href="<?php echo esc_url( add_query_arg( 'level', $cbt_key, cbt_catalogue() ) ); ?>"><?php esc_html_e( 'See them all', 'farstill' ); ?></a></li>
					</ul>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="fs-horizon" data-horizon>
		<div class="fs-wrap"><h2><?php echo esc_html( cbt_t( 'horizon_title' ) ); ?></h2></div>
		<div class="fs-line" tabindex="0" role="group" aria-label="<?php esc_attr_e( 'Photos lined up along the horizon', 'farstill' ); ?>">
			<?php
			foreach ( $cbt_line as $cbt_key => $cbt_h ) {
				// Zoom just enough that every horizon meets the same line and the photo still fills its frame.
				$cbt_zoom = max( 1.02, 0.40 / $cbt_h[0], 0.60 / ( 1 - $cbt_h[0] ) );
				printf( '<figure style="--z:%.3f;--t:%.3f;--w:%.3f;--x:%d%%"><div>%s</div></figure>', $cbt_zoom, 0.40 - $cbt_h[0] * $cbt_zoom, min( 1.15, $cbt_h[1] * $cbt_zoom ), 100 * ( isset( $cbt_h[2] ) ? $cbt_h[2] : 0.5 ), cbt_img( $cbt_key ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
			<i aria-hidden="true"></i>
		</div>
	</section>

	<section class="crb fs-wrap fs-places">
		<div class="fs-head-row"><h2><?php esc_html_e( 'Places to disappear to', 'farstill' ); ?></h2><a href="<?php echo esc_url( cbt_url( 'compare' ) ); ?>"><?php esc_html_e( 'Compare them side by side', 'farstill' ); ?></a></div>
		<div class="fs-grid"><?php foreach ( array_slice( $cbt_all, 0, 7 ) as $cbt_post ) { crb_card( $cbt_post->ID ); } ?></div>
		<?php cbt_none(); ?>
	</section>

	<?php if ( $cbt_dates ) : ?>
	<section class="fs-when" data-when><div class="fs-wrap">
		<div class="fs-head-row"><h2><?php echo esc_html( cbt_t( 'dates_title' ) ); ?></h2>
		<div class="fs-months" role="group" aria-label="<?php esc_attr_e( 'Month', 'farstill' ); ?>"><?php $cbt_n = 0; foreach ( $cbt_months as $cbt_key => $cbt_name ) { echo '<button type="button" aria-pressed="' . ( $cbt_n++ ? 'false' : 'true' ) . '" data-month="' . esc_attr( $cbt_key ) . '">' . esc_html( $cbt_name ) . '</button>'; } ?></div></div>
		<ul>
			<?php foreach ( $cbt_dates as $cbt_d ) : ?>
				<li data-m="<?php echo esc_attr( substr( $cbt_d['from'], 0, 7 ) ); ?>"<?php echo substr( $cbt_d['from'], 0, 7 ) === key( $cbt_months ) ? '' : ' hidden'; ?>><a href="<?php echo esc_url( cbt_url( 'book', array( 'with' => $cbt_d['post']->ID ) ) ); ?>">
					<b><?php echo esc_html( date_i18n( 'j M', strtotime( $cbt_d['from'] . ' 12:00 UTC' ) ) . ' - ' . date_i18n( 'j M', strtotime( $cbt_d['to'] . ' 12:00 UTC' ) ) ); ?></b><strong><?php echo esc_html( get_the_title( $cbt_d['post'] ) ); ?></strong>
					<?php /* translators: %d: places. */ ?>
					<span><?php echo esc_html( sprintf( _n( '%d place left', '%d places left', $cbt_d['places'] - $cbt_d['taken'], 'farstill' ), $cbt_d['places'] - $cbt_d['taken'] ) ); ?></span><em><?php echo esc_html( null === $cbt_d['price'] ? '' : crb_money( $cbt_d['price'] ) ); ?></em>
				</a></li>
			<?php endforeach; ?>
		</ul>
	</div></section>
	<?php endif; ?>

	<section class="fs-care"><figure><?php echo cbt_img( 'mushroom' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure><div><h2><?php echo esc_html( cbt_t( 'care_title' ) ); ?></h2><p><?php echo esc_html( cbt_t( 'care_text' ) ); ?></p></div></section>

	<section class="fs-faq"><div class="crb fs-wrap fs-faq-in"><div><h2><?php esc_html_e( 'Before you switch it off', 'farstill' ); ?></h2><?php cbt_faq_html(); ?><?php echo crb_crisis(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><figure><?php echo cbt_img( 'friends' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure></div></section>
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
