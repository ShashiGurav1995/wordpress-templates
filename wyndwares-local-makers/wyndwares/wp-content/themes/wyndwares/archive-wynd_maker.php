<?php
/**
 * Makers directory.
 *
 * @package Wyndwares
 */

get_header();
$wynd_core  = wyndwares_core();
$wynd_total = (int) $GLOBALS['wp_query']->found_posts;
?>

<header class="page-head page-head--browse">
	<div class="wrap">
		<?php wyndwares_breadcrumbs(); ?>
		<h1><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Makers in %s', 'wyndwares' ), $wynd_core ? wynd_city() : '' ) ); ?></h1>
		<div class="page-head__lead"><p><?php esc_html_e( 'Potters, woodworkers, knitters, jewellers and more, each one local and each shop read by a person before it opened.', 'wyndwares' ); ?></p></div>
	</div>
</header>

<div class="wrap browse">
	<?php wyndwares_filter_rail( 'makers' ); ?>

	<section class="browse__results" aria-labelledby="results-title">
		<div class="toolbar">
			<h2 class="toolbar__count" id="results-title">
				<?php /* translators: %s: count */ echo esc_html( sprintf( _n( '%s maker', '%s makers', $wynd_total, 'wyndwares' ), number_format_i18n( $wynd_total ) ) ); ?>
			</h2>
			<button class="btn btn--ghost btn--small toolbar__filters" type="button" data-rail-open aria-controls="filters"><?php echo wyndwares_icon( 'filter' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Filters', 'wyndwares' ); ?></button>
		</div>
		<?php wyndwares_active_chips(); ?>

		<?php if ( have_posts() && $wynd_core ) : ?>
			<div class="wynd-grid wynd-grid--makers">
				<?php
				while ( have_posts() ) {
					the_post();
					echo wynd_maker_card( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
			<?php wyndwares_pagination(); ?>
		<?php elseif ( ! $wynd_core ) : ?>
			<?php wyndwares_needs_core(); ?>
		<?php else : ?>
			<div class="empty">
				<h3><?php esc_html_e( 'No makers match yet', 'wyndwares' ); ?></h3>
				<p><?php esc_html_e( 'Try another neighbourhood or craft. If you make things here yourself, this is your gap in the market.', 'wyndwares' ); ?></p>
				<p><a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'wynd_maker' ) ); ?>"><?php esc_html_e( 'Clear filters', 'wyndwares' ); ?></a> <a class="link-more" href="<?php echo esc_url( wynd_page_url( 'sell' ) ); ?>"><?php esc_html_e( 'Open a shop', 'wyndwares' ); ?></a></p>
			</div>
		<?php endif; ?>
	</section>
</div>

<?php
get_footer();
