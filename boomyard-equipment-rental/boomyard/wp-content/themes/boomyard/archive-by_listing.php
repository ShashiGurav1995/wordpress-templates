<?php
/**
 * Instrument archive: all listings, a family, or a maker. Filters in the sidebar.
 *
 * @package Boomyard
 */

get_header();
global $wp_query;
$term  = ( is_tax( 'by_category' ) || is_tax( 'by_make' ) ) ? get_queried_object() : null;
$total = (int) $wp_query->found_posts;
$s     = boomyard_filter( 's' );
if ( $term && 'by_category' === $term->taxonomy ) {
	/* translators: %s: family */
	$title = sprintf( __( 'Used %s', 'boomyard' ), strtolower( $term->name ) );
} elseif ( $term ) {
	/* translators: %s: maker */
	$title = sprintf( __( 'Used %s instruments', 'boomyard' ), $term->name );
} else {
	$title = __( 'Used instruments for sale', 'boomyard' );
}
$on = boomyard_active_filters();
?>
<div class="by-wrap by-archive">
	<?php boomyard_breadcrumbs(); ?>
	<header class="by-archive__head">
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $term && $term->description ) : ?>
			<p class="by-archive__intro"><?php echo esc_html( $term->description ); ?></p>
		<?php elseif ( ! $term ) : ?>
			<p class="by-archive__intro"><?php esc_html_e( 'Every instrument is listed by the person who played it, graded for condition and covered by held payment until you say it arrived as described.', 'boomyard' ); ?></p>
		<?php endif; ?>
		<?php
		$subs = $term && 'by_category' === $term->taxonomy ? get_terms( array( 'taxonomy' => 'by_category', 'parent' => $term->term_id, 'hide_empty' => true ) ) : ( $term ? array() : get_terms( array( 'taxonomy' => 'by_category', 'parent' => 0, 'hide_empty' => true ) ) );
		if ( $subs && ! is_wp_error( $subs ) ) :
			?>
			<nav class="by-subnav" aria-label="<?php esc_attr_e( 'Browse by type', 'boomyard' ); ?>">
				<?php foreach ( $subs as $t ) : ?>
					<a class="by-chip" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</header>

	<div class="by-archive__layout">
		<aside class="by-archive__side" data-by-filters><?php get_template_part( 'template-parts/filters' ); ?></aside>

		<div class="by-archive__main">
			<div class="by-toolbar">
				<p class="by-toolbar__count" role="status">
					<?php
					if ( $s ) {
						/* translators: 1: count, 2: search */
						echo esc_html( sprintf( _n( '%1$s instrument matching “%2$s”', '%1$s instruments matching “%2$s”', $total, 'boomyard' ), number_format_i18n( $total ), $s ) );
					} else {
						/* translators: %s: count */
						echo esc_html( sprintf( _n( '%s instrument', '%s instruments', $total, 'boomyard' ), number_format_i18n( $total ) ) );
					}
					?>
				</p>
				<button type="button" class="by-btn by-btn--small by-toolbar__filters" data-by-filters-open aria-controls="by-filters"><?php echo boomyard_icon( 'filter', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Filters', 'boomyard' ); ?><?php if ( $on ) : ?> <span class="by-count"><?php echo esc_html( count( $on ) ); ?></span><?php endif; ?></button>
				<form class="by-sort" method="get" action="">
					<?php boomyard_keep_filters( array( 'sort' ) ); ?>
					<label for="by-sort"><?php esc_html_e( 'Sort', 'boomyard' ); ?></label>
					<select id="by-sort" name="sort" data-by-autosubmit>
						<?php foreach ( boomyard_sort_options() as $k => $label ) : ?>
							<option value="<?php echo esc_attr( $k ); ?>" <?php selected( boomyard_filter( 'sort' ), $k ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
					<noscript><button type="submit" class="by-btn by-btn--small"><?php esc_html_e( 'Sort', 'boomyard' ); ?></button></noscript>
				</form>
			</div>

			<?php if ( $on ) : ?>
				<ul class="by-active-filters" aria-label="<?php esc_attr_e( 'Active filters', 'boomyard' ); ?>">
					<?php foreach ( $on as $k => $label ) : ?>
						<li><a href="<?php echo esc_url( boomyard_remove_filter_url( $k ) ); ?>"><?php echo esc_html( $label ); ?><?php echo boomyard_icon( 'close', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Remove filter', 'boomyard' ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="by-grid by-grid--cards">
					<?php
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/listing-card', null, array( 'id' => get_the_ID() ) );
					}
					?>
				</div>
				<?php
				the_posts_pagination(
					array(
						'mid_size'           => 1,
						'prev_text'          => __( 'Previous', 'boomyard' ),
						'next_text'          => __( 'Next', 'boomyard' ),
						'screen_reader_text' => __( 'More instruments', 'boomyard' ),
					)
				);
				?>
			<?php else : ?>
				<div class="by-empty">
					<h2><?php esc_html_e( 'Nothing matches those filters yet', 'boomyard' ); ?></h2>
					<p><?php esc_html_e( 'Remove a filter or widen the price range. New instruments are listed every day, so save a search by bookmarking this page.', 'boomyard' ); ?></p>
					<p><a class="by-btn" href="<?php echo esc_url( $term ? get_term_link( $term ) : get_post_type_archive_link( 'by_listing' ) ); ?>"><?php esc_html_e( 'Clear filters', 'boomyard' ); ?></a></p>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php
	// Price notes and FAQs on family pages give buyers context and search engines something to cite.
	if ( $term && 'by_category' === $term->taxonomy && ! $on && ! is_paged() ) :
		$anc = get_ancestors( $term->term_id, 'by_category' );
		$top = $anc ? get_term( end( $anc ), 'by_category' ) : $term;
		$row = null;
		foreach ( boomyard_price_guide() as $r ) {
			if ( $r['term']->term_id === $top->term_id ) {
				$row = $r;
			}
		}
		$name = strtolower( $term->name );
		?>
		<section class="by-familynotes" aria-labelledby="by-familynotes-h">
			<div class="by-familynotes__prices">
				<h2 id="by-familynotes-h"><?php /* translators: %s: family */ echo esc_html( sprintf( __( 'What used %s sell for', 'boomyard' ), $name ) ); ?></h2>
				<?php if ( $row ) : ?>
					<dl class="by-pricefacts">
						<div><dt><?php esc_html_e( 'Typical asking price', 'boomyard' ); ?></dt><dd><?php echo esc_html( boomyard_money( round( $row['median'] ) ) ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Range on Boomyard', 'boomyard' ); ?></dt><dd><?php echo esc_html( boomyard_money( $row['min'] ) . '–' . boomyard_money( $row['max'] ) ); ?></dd></div>
						<?php if ( $row['sold'] ) : ?><div><dt><?php esc_html_e( 'Typical sold price', 'boomyard' ); ?></dt><dd><?php echo esc_html( boomyard_money( round( $row['sold_median'] ) ) ); ?></dd></div><?php endif; ?>
						<?php if ( $row['common'] ) : ?><div><dt><?php esc_html_e( 'Most common condition', 'boomyard' ); ?></dt><dd><?php echo esc_html( boomyard_condition_label( $row['common'] ) ); ?></dd></div><?php endif; ?>
					</dl>
				<?php endif; ?>
				<p><a href="<?php echo esc_url( boomyard_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See the full used instrument price guide', 'boomyard' ); ?></a>. <a href="<?php echo esc_url( boomyard_page_url( 'compare', array( 'family' => $top->slug ) ) ); ?>"><?php /* translators: %s: family */ echo esc_html( sprintf( __( 'Compare %s side by side', 'boomyard' ), strtolower( $top->name ) ) ); ?></a>.</p>
			</div>
			<div class="by-familynotes__faq">
				<h2><?php /* translators: %s: family */ echo esc_html( sprintf( __( 'Buying used %s on Boomyard', 'boomyard' ), $name ) ); ?></h2>
				<?php
				boomyard_faq(
					array(
						/* translators: %s: family */
						array( sprintf( __( 'Can I try a used %s before I buy it?', 'boomyard' ), rtrim( $name, 's' ) ), __( 'Many sellers offer a free play-test at their home or a shop, and some offer rent-to-try for up to 14 days. Use the filters to show only instruments you can try first.', 'boomyard' ) ),
						array( __( 'How do condition grades work?', 'boomyard' ), __( 'Sellers grade every instrument from Mint to Project, and list known issues and repairs separately. If it arrives in worse condition than described, report a problem during the inspection window and your payment stays held.', 'boomyard' ) ),
						array( __( 'Can a pro check it for me?', 'boomyard' ), __( 'Yes. Book a pre-purchase inspection with a local luthier, tuner or repair tech. They can join your play-test or look over the instrument on a video call.', 'boomyard' ) ),
						/* translators: 1: fee */
						array( __( 'What does it cost to buy?', 'boomyard' ), __( 'Buyers pay the listed price plus any shipping shown on the listing. Sellers pay the Boomyard fee when the instrument sells.', 'boomyard' ) ),
					)
				);
				?>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php
get_footer();
