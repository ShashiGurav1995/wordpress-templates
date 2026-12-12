<?php
/**
 * Pro services archive: setups, inspections, tuning, repairs and lessons.
 *
 * @package Resonest
 */

get_header();
global $wp_query;
$term   = is_tax( 'rn_skill' ) ? get_queried_object() : null;
$skills = get_terms( array( 'taxonomy' => 'rn_skill', 'hide_empty' => true ) );
$base   = get_post_type_archive_link( 'rn_service' );
$action = $term ? get_term_link( $term ) : $base;
$total  = (int) $wp_query->found_posts;
?>
<div class="rn-wrap rn-archive rn-archive--pros">
	<?php resonest_breadcrumbs(); ?>
	<header class="rn-archive__head">
		<h1><?php echo esc_html( $term ? $term->name : __( 'Pros who know instruments', 'resonest' ) ); ?></h1>
		<p class="rn-archive__intro"><?php echo esc_html( $term && $term->description ? $term->description : __( 'Luthiers, tuners, repair benches and teachers. Book a setup, have a used instrument checked before you buy, or get help choosing.', 'resonest' ) ); ?></p>
		<?php if ( $skills && ! is_wp_error( $skills ) ) : ?>
			<nav class="rn-subnav" aria-label="<?php esc_attr_e( 'Services', 'resonest' ); ?>">
				<a class="rn-chip" href="<?php echo esc_url( $base ); ?>" <?php echo $term ? '' : 'aria-current="page"'; ?>><?php esc_html_e( 'All services', 'resonest' ); ?></a>
				<?php foreach ( $skills as $t ) : ?>
					<a class="rn-chip" href="<?php echo esc_url( get_term_link( $t ) ); ?>" <?php echo $term && $term->term_id === $t->term_id ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $t->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</header>

	<form class="rn-filterbar" method="get" action="<?php echo esc_url( $action ); ?>">
		<label class="rn-check"><input type="checkbox" name="onsite" value="1" <?php checked( (bool) resonest_filter( 'onsite' ) ); ?>> <span><?php esc_html_e( 'Comes to you', 'resonest' ); ?></span></label>
		<label class="rn-check"><input type="checkbox" name="dropoff" value="1" <?php checked( (bool) resonest_filter( 'dropoff' ) ); ?>> <span><?php esc_html_e( 'Workshop drop-off', 'resonest' ); ?></span></label>
		<label class="rn-check"><input type="checkbox" name="remote" value="1" <?php checked( (bool) resonest_filter( 'remote' ) ); ?>> <span><?php esc_html_e( 'Video call', 'resonest' ); ?></span></label>
		<label class="rn-filterbar__max"><span><?php esc_html_e( 'Starting under', 'resonest' ); ?></span><span class="rn-input-money"><span><?php echo esc_html( resonest_setting( 'currency' ) ); ?></span><input type="number" name="max" min="0" step="5" value="<?php echo esc_attr( resonest_filter( 'max' ) ); ?>"></span></label>
		<label class="rn-filterbar__sort"><span class="screen-reader-text"><?php esc_html_e( 'Sort', 'resonest' ); ?></span>
			<select name="sort">
				<option value=""><?php esc_html_e( 'Newest', 'resonest' ); ?></option>
				<option value="price-low" <?php selected( resonest_filter( 'sort' ), 'price-low' ); ?>><?php esc_html_e( 'Lowest starting price', 'resonest' ); ?></option>
			</select>
		</label>
		<button type="submit" class="rn-btn rn-btn--small"><?php esc_html_e( 'Update', 'resonest' ); ?></button>
	</form>

	<p class="rn-toolbar__count" role="status"><?php /* translators: %s: count */ echo esc_html( sprintf( _n( '%s service', '%s services', $total, 'resonest' ), number_format_i18n( $total ) ) ); ?></p>

	<?php if ( have_posts() ) : ?>
		<div class="rn-grid rn-grid--cards rn-grid--three">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/service-card', null, array( 'id' => get_the_ID() ) );
			}
			?>
		</div>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Previous', 'resonest' ), 'next_text' => __( 'Next', 'resonest' ) ) ); ?>
	<?php else : ?>
		<div class="rn-empty">
			<h2><?php esc_html_e( 'No pros match those filters', 'resonest' ); ?></h2>
			<p><a class="rn-btn" href="<?php echo esc_url( $action ); ?>"><?php esc_html_e( 'Clear filters', 'resonest' ); ?></a></p>
		</div>
	<?php endif; ?>

	<section class="rn-cta-band">
		<div>
			<h2><?php esc_html_e( 'Fix, tune or teach instruments?', 'resonest' ); ?></h2>
			<p><?php /* translators: %s: fee */ echo esc_html( sprintf( __( 'List your services with three packages and take bookings from buyers who need a check before they pay. Resonest takes %s%% of completed bookings.', 'resonest' ), resonest_setting( 'pro_fee_pct' ) ) ); ?></p>
		</div>
		<a class="rn-btn rn-btn--primary" href="<?php echo esc_url( resonest_page_url( 'account', array( 'mode' => 'join', 'as' => 'pro' ) ) ); ?>"><?php esc_html_e( 'Join as a pro', 'resonest' ); ?></a>
	</section>
</div>
<?php
get_footer();
