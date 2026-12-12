<?php
/**
 * Pro services archive: setups, inspections, tuning, repairs and lessons.
 *
 * @package Boomyard
 */

get_header();
global $wp_query;
$term   = is_tax( 'by_skill' ) ? get_queried_object() : null;
$skills = get_terms( array( 'taxonomy' => 'by_skill', 'hide_empty' => true ) );
$base   = get_post_type_archive_link( 'by_service' );
$action = $term ? get_term_link( $term ) : $base;
$total  = (int) $wp_query->found_posts;
?>
<div class="by-wrap by-archive by-archive--pros">
	<?php boomyard_breadcrumbs(); ?>
	<header class="by-archive__head">
		<h1><?php echo esc_html( $term ? $term->name : __( 'Pros who know instruments', 'boomyard' ) ); ?></h1>
		<p class="by-archive__intro"><?php echo esc_html( $term && $term->description ? $term->description : __( 'Luthiers, tuners, repair benches and teachers. Book a setup, have a used instrument checked before you buy, or get help choosing.', 'boomyard' ) ); ?></p>
		<?php if ( $skills && ! is_wp_error( $skills ) ) : ?>
			<nav class="by-subnav" aria-label="<?php esc_attr_e( 'Services', 'boomyard' ); ?>">
				<a class="by-chip" href="<?php echo esc_url( $base ); ?>" <?php echo $term ? '' : 'aria-current="page"'; ?>><?php esc_html_e( 'All services', 'boomyard' ); ?></a>
				<?php foreach ( $skills as $t ) : ?>
					<a class="by-chip" href="<?php echo esc_url( get_term_link( $t ) ); ?>" <?php echo $term && $term->term_id === $t->term_id ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $t->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</header>

	<form class="by-filterbar" method="get" action="<?php echo esc_url( $action ); ?>">
		<label class="by-check"><input type="checkbox" name="onsite" value="1" <?php checked( (bool) boomyard_filter( 'onsite' ) ); ?>> <span><?php esc_html_e( 'Comes to you', 'boomyard' ); ?></span></label>
		<label class="by-check"><input type="checkbox" name="dropoff" value="1" <?php checked( (bool) boomyard_filter( 'dropoff' ) ); ?>> <span><?php esc_html_e( 'Workshop drop-off', 'boomyard' ); ?></span></label>
		<label class="by-check"><input type="checkbox" name="remote" value="1" <?php checked( (bool) boomyard_filter( 'remote' ) ); ?>> <span><?php esc_html_e( 'Video call', 'boomyard' ); ?></span></label>
		<label class="by-filterbar__max"><span><?php esc_html_e( 'Starting under', 'boomyard' ); ?></span><span class="by-input-money"><span><?php echo esc_html( boomyard_setting( 'currency' ) ); ?></span><input type="number" name="max" min="0" step="5" value="<?php echo esc_attr( boomyard_filter( 'max' ) ); ?>"></span></label>
		<label class="by-filterbar__sort"><span class="screen-reader-text"><?php esc_html_e( 'Sort', 'boomyard' ); ?></span>
			<select name="sort">
				<option value=""><?php esc_html_e( 'Newest', 'boomyard' ); ?></option>
				<option value="price-low" <?php selected( boomyard_filter( 'sort' ), 'price-low' ); ?>><?php esc_html_e( 'Lowest starting price', 'boomyard' ); ?></option>
			</select>
		</label>
		<button type="submit" class="by-btn by-btn--small"><?php esc_html_e( 'Update', 'boomyard' ); ?></button>
	</form>

	<p class="by-toolbar__count" role="status"><?php /* translators: %s: count */ echo esc_html( sprintf( _n( '%s service', '%s services', $total, 'boomyard' ), number_format_i18n( $total ) ) ); ?></p>

	<?php if ( have_posts() ) : ?>
		<div class="by-grid by-grid--cards by-grid--three">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/service-card', null, array( 'id' => get_the_ID() ) );
			}
			?>
		</div>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Previous', 'boomyard' ), 'next_text' => __( 'Next', 'boomyard' ) ) ); ?>
	<?php else : ?>
		<div class="by-empty">
			<h2><?php esc_html_e( 'No pros match those filters', 'boomyard' ); ?></h2>
			<p><a class="by-btn" href="<?php echo esc_url( $action ); ?>"><?php esc_html_e( 'Clear filters', 'boomyard' ); ?></a></p>
		</div>
	<?php endif; ?>

	<section class="by-cta-band">
		<div>
			<h2><?php esc_html_e( 'Fix, tune or teach instruments?', 'boomyard' ); ?></h2>
			<p><?php /* translators: %s: fee */ echo esc_html( sprintf( __( 'List your services with three packages and take bookings from buyers who need a check before they pay. Boomyard takes %s%% of completed bookings.', 'boomyard' ), boomyard_setting( 'pro_fee_pct' ) ) ); ?></p>
		</div>
		<a class="by-btn by-btn--primary" href="<?php echo esc_url( boomyard_page_url( 'account', array( 'mode' => 'join', 'as' => 'pro' ) ) ); ?>"><?php esc_html_e( 'Join as a pro', 'boomyard' ); ?></a>
	</section>
</div>
<?php
get_footer();
