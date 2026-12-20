<?php
/**
 * Machine archive: all listings, a family, or a maker. Filters in the sidebar.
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
	$title = sprintf( __( '%s for rent', 'boomyard' ), strtolower( $term->name ) );
} elseif ( $term ) {
	/* translators: %s: maker */
	$title = sprintf( __( '%s equipment rentals', 'boomyard' ), $term->name );
} else {
	$title = __( 'Construction equipment for rent', 'boomyard' );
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
			<p class="by-archive__intro"><?php esc_html_e( 'Compare equipment by daily rate, condition and yard location. Choose a machine to see discounts and availability.', 'boomyard' ); ?></p>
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
						echo esc_html( sprintf( _n( '%1$s machine matching “%2$s”', '%1$s machines matching “%2$s”', $total, 'boomyard' ), number_format_i18n( $total ), $s ) );
					} else {
						/* translators: %s: count */
						echo esc_html( sprintf( _n( '%s machine', '%s machines', $total, 'boomyard' ), number_format_i18n( $total ) ) );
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
						'screen_reader_text' => __( 'More machines', 'boomyard' ),
					)
				);
				?>
			<?php else : ?>
				<div class="by-empty">
					<h2><?php esc_html_e( 'Nothing matches those filters yet', 'boomyard' ); ?></h2>
					<p><?php esc_html_e( 'Remove a filter or widen the price range. New machines are listed every day, so save a search by bookmarking this page.', 'boomyard' ); ?></p>
					<p><a class="by-btn" href="<?php echo esc_url( $term ? get_term_link( $term ) : get_post_type_archive_link( 'by_listing' ) ); ?>"><?php esc_html_e( 'Clear filters', 'boomyard' ); ?></a></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php get_footer();
