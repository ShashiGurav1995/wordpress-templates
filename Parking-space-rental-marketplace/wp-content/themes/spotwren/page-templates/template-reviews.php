<?php
/**
 * Template Name: Reviews
 *
 * @package Spotwren
 */

get_header();
the_post();
$per   = 12;
$paged = max( 1, (int) get_query_var( 'paged' ), isset( $_GET['pg'] ) ? absint( $_GET['pg'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$tot   = spw_review_totals();
$rows  = spw_reviews( array( 'limit' => $per, 'offset' => ( $paged - 1 ) * $per ) );
$page_count = (int) ceil( $tot['count'] / $per );
?>
<header class="page-head page-head--dark page-head--lines">
	<div class="wrap">
		<?php spotwren_breadcrumbs(); ?>
		<h1 data-reveal><?php esc_html_e( 'Parking space reviews', 'spotwren' ); ?></h1>
		<p class="lede" data-reveal><?php esc_html_e( 'Every review comes from a completed booking, one per stay, and is checked by a moderator before it appears.', 'spotwren' ); ?></p>
	</div>
</header>
<section class="section">
	<div class="wrap">
		<?php if ( $tot['count'] ) : ?>
			<div class="rating-sum" data-reveal style="max-width:640px">
				<div><div class="rating-sum__big"><?php echo esc_html( number_format_i18n( $tot['avg'], 2 ) ); ?></div><?php echo spw_stars( $tot['avg'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><p class="muted"><?php /* translators: %d: count */ printf( esc_html( _n( '%d review', '%d reviews', $tot['count'], 'spotwren' ) ), (int) $tot['count'] ); ?></p></div>
				<div class="bars" data-bars>
					<?php foreach ( $tot['dist'] as $star => $n ) : ?>
						<div><span><?php echo (int) $star; ?>★</span><i><b style="width:<?php echo esc_attr( round( $n / max( 1, $tot['count'] ) * 100 ) ); ?>%"></b></i><span><?php echo (int) $n; ?></span></div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="grid grid--2">
				<?php
				foreach ( $rows as $r ) {
					echo spw_review_html( $r, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
			<?php if ( $page_count > 1 ) : ?>
				<nav class="pagination" aria-label="<?php esc_attr_e( 'Review pages', 'spotwren' ); ?>">
					<?php for ( $i = 1; $i <= $page_count; $i++ ) : ?>
						<?php if ( $i === $paged ) : ?><span class="page-numbers current"><?php echo (int) $i; ?></span><?php else : ?><a class="page-numbers" href="<?php echo esc_url( add_query_arg( 'pg', $i, get_permalink() ) ); ?>"><?php echo (int) $i; ?></a><?php endif; ?>
					<?php endfor; ?>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<p class="muted"><?php esc_html_e( 'No reviews yet.', 'spotwren' ); ?></p>
		<?php endif; ?>
		<div class="entry"><?php the_content(); ?></div>
	</div>
</section>
<?php
get_footer();
