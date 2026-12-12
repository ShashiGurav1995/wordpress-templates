<?php
/**
 * Instrument archive: all listings, a family, or a maker. Filters in the sidebar.
 *
 * @package Resonest
 */

get_header();
global $wp_query;
$term  = ( is_tax( 'rn_family' ) || is_tax( 'rn_brand' ) ) ? get_queried_object() : null;
$total = (int) $wp_query->found_posts;
$s     = resonest_filter( 's' );
if ( $term && 'rn_family' === $term->taxonomy ) {
	/* translators: %s: family */
	$title = sprintf( __( 'Used %s', 'resonest' ), strtolower( $term->name ) );
} elseif ( $term ) {
	/* translators: %s: maker */
	$title = sprintf( __( 'Used %s instruments', 'resonest' ), $term->name );
} else {
	$title = __( 'Used instruments for sale', 'resonest' );
}
$on = resonest_active_filters();
?>
<div class="rn-wrap rn-archive">
	<?php resonest_breadcrumbs(); ?>
	<header class="rn-archive__head">
		<h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $term && $term->description ) : ?>
			<p class="rn-archive__intro"><?php echo esc_html( $term->description ); ?></p>
		<?php elseif ( ! $term ) : ?>
			<p class="rn-archive__intro"><?php esc_html_e( 'Every instrument is listed by the person who played it, graded for condition and covered by held payment until you say it arrived as described.', 'resonest' ); ?></p>
		<?php endif; ?>
		<?php
		$subs = $term && 'rn_family' === $term->taxonomy ? get_terms( array( 'taxonomy' => 'rn_family', 'parent' => $term->term_id, 'hide_empty' => true ) ) : ( $term ? array() : get_terms( array( 'taxonomy' => 'rn_family', 'parent' => 0, 'hide_empty' => true ) ) );
		if ( $subs && ! is_wp_error( $subs ) ) :
			?>
			<nav class="rn-subnav" aria-label="<?php esc_attr_e( 'Browse by type', 'resonest' ); ?>">
				<?php foreach ( $subs as $t ) : ?>
					<a class="rn-chip" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</header>

	<div class="rn-archive__layout">
		<aside class="rn-archive__side" data-rn-filters><?php get_template_part( 'template-parts/filters' ); ?></aside>

		<div class="rn-archive__main">
			<div class="rn-toolbar">
				<p class="rn-toolbar__count" role="status">
					<?php
					if ( $s ) {
						/* translators: 1: count, 2: search */
						echo esc_html( sprintf( _n( '%1$s instrument matching “%2$s”', '%1$s instruments matching “%2$s”', $total, 'resonest' ), number_format_i18n( $total ), $s ) );
					} else {
						/* translators: %s: count */
						echo esc_html( sprintf( _n( '%s instrument', '%s instruments', $total, 'resonest' ), number_format_i18n( $total ) ) );
					}
					?>
				</p>
				<button type="button" class="rn-btn rn-btn--small rn-toolbar__filters" data-rn-filters-open aria-controls="rn-filters"><?php echo resonest_icon( 'filter', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Filters', 'resonest' ); ?><?php if ( $on ) : ?> <span class="rn-count"><?php echo esc_html( count( $on ) ); ?></span><?php endif; ?></button>
				<form class="rn-sort" method="get" action="">
					<?php resonest_keep_filters( array( 'sort' ) ); ?>
					<label for="rn-sort"><?php esc_html_e( 'Sort', 'resonest' ); ?></label>
					<select id="rn-sort" name="sort" data-rn-autosubmit>
						<?php foreach ( resonest_sort_options() as $k => $label ) : ?>
							<option value="<?php echo esc_attr( $k ); ?>" <?php selected( resonest_filter( 'sort' ), $k ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
					<noscript><button type="submit" class="rn-btn rn-btn--small"><?php esc_html_e( 'Sort', 'resonest' ); ?></button></noscript>
				</form>
			</div>

			<?php if ( $on ) : ?>
				<ul class="rn-active-filters" aria-label="<?php esc_attr_e( 'Active filters', 'resonest' ); ?>">
					<?php foreach ( $on as $k => $label ) : ?>
						<li><a href="<?php echo esc_url( resonest_remove_filter_url( $k ) ); ?>"><?php echo esc_html( $label ); ?><?php echo resonest_icon( 'close', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Remove filter', 'resonest' ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="rn-grid rn-grid--cards">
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
						'prev_text'          => __( 'Previous', 'resonest' ),
						'next_text'          => __( 'Next', 'resonest' ),
						'screen_reader_text' => __( 'More instruments', 'resonest' ),
					)
				);
				?>
			<?php else : ?>
				<div class="rn-empty">
					<h2><?php esc_html_e( 'Nothing matches those filters yet', 'resonest' ); ?></h2>
					<p><?php esc_html_e( 'Remove a filter or widen the price range. New instruments are listed every day, so save a search by bookmarking this page.', 'resonest' ); ?></p>
					<p><a class="rn-btn" href="<?php echo esc_url( $term ? get_term_link( $term ) : get_post_type_archive_link( 'rn_listing' ) ); ?>"><?php esc_html_e( 'Clear filters', 'resonest' ); ?></a></p>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php
	// Price notes and FAQs on family pages give buyers context and search engines something to cite.
	if ( $term && 'rn_family' === $term->taxonomy && ! $on && ! is_paged() ) :
		$anc = get_ancestors( $term->term_id, 'rn_family' );
		$top = $anc ? get_term( end( $anc ), 'rn_family' ) : $term;
		$row = null;
		foreach ( resonest_price_guide() as $r ) {
			if ( $r['term']->term_id === $top->term_id ) {
				$row = $r;
			}
		}
		$name = strtolower( $term->name );
		?>
		<section class="rn-familynotes" aria-labelledby="rn-familynotes-h">
			<div class="rn-familynotes__prices">
				<h2 id="rn-familynotes-h"><?php /* translators: %s: family */ echo esc_html( sprintf( __( 'What used %s sell for', 'resonest' ), $name ) ); ?></h2>
				<?php if ( $row ) : ?>
					<dl class="rn-pricefacts">
						<div><dt><?php esc_html_e( 'Typical asking price', 'resonest' ); ?></dt><dd><?php echo esc_html( resonest_money( round( $row['median'] ) ) ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Range on Resonest', 'resonest' ); ?></dt><dd><?php echo esc_html( resonest_money( $row['min'] ) . '–' . resonest_money( $row['max'] ) ); ?></dd></div>
						<?php if ( $row['sold'] ) : ?><div><dt><?php esc_html_e( 'Typical sold price', 'resonest' ); ?></dt><dd><?php echo esc_html( resonest_money( round( $row['sold_median'] ) ) ); ?></dd></div><?php endif; ?>
						<?php if ( $row['common'] ) : ?><div><dt><?php esc_html_e( 'Most common condition', 'resonest' ); ?></dt><dd><?php echo esc_html( resonest_condition_label( $row['common'] ) ); ?></dd></div><?php endif; ?>
					</dl>
				<?php endif; ?>
				<p><a href="<?php echo esc_url( resonest_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See the full used instrument price guide', 'resonest' ); ?></a>. <a href="<?php echo esc_url( resonest_page_url( 'compare', array( 'family' => $top->slug ) ) ); ?>"><?php /* translators: %s: family */ echo esc_html( sprintf( __( 'Compare %s side by side', 'resonest' ), strtolower( $top->name ) ) ); ?></a>.</p>
			</div>
			<div class="rn-familynotes__faq">
				<h2><?php /* translators: %s: family */ echo esc_html( sprintf( __( 'Buying used %s on Resonest', 'resonest' ), $name ) ); ?></h2>
				<?php
				resonest_faq(
					array(
						/* translators: %s: family */
						array( sprintf( __( 'Can I try a used %s before I buy it?', 'resonest' ), rtrim( $name, 's' ) ), __( 'Many sellers offer a free play-test at their home or a shop, and some offer rent-to-try for up to 14 days. Use the filters to show only instruments you can try first.', 'resonest' ) ),
						array( __( 'How do condition grades work?', 'resonest' ), __( 'Sellers grade every instrument from Mint to Project, and list known issues and repairs separately. If it arrives in worse condition than described, report a problem during the inspection window and your payment stays held.', 'resonest' ) ),
						array( __( 'Can a pro check it for me?', 'resonest' ), __( 'Yes. Book a pre-purchase inspection with a local luthier, tuner or repair tech. They can join your play-test or look over the instrument on a video call.', 'resonest' ) ),
						/* translators: 1: fee */
						array( __( 'What does it cost to buy?', 'resonest' ), __( 'Buyers pay the listed price plus any shipping shown on the listing. Sellers pay the Resonest fee when the instrument sells.', 'resonest' ) ),
					)
				);
				?>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php
get_footer();
