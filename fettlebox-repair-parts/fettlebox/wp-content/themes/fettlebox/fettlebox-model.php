<?php
/**
 * /parts-for/{model}/ landing page. Loaded by Fettlebox Core's template_include.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fb_ctx = function_exists( 'fettlebox_core_model_page_context' ) ? fettlebox_core_model_page_context() : null;
get_header();

if ( $fb_ctx && $fb_ctx['known'] && have_posts() ) :
	// Group parts by part type so a long list scans like a parts diagram.
	$fb_groups = array();
	while ( have_posts() ) {
		the_post();
		$fb_t   = get_the_terms( get_the_ID(), 'fb_part_type' );
		$fb_key = ( $fb_t && ! is_wp_error( $fb_t ) ) ? $fb_t[0]->name : __( 'Other parts', 'fettlebox' );
		$fb_groups[ $fb_key ][] = get_the_ID();
	}
	ksort( $fb_groups );
	$fb_total = array_sum( array_map( 'count', $fb_groups ) );
	$fb_saved = fettlebox_core_normalize( fettlebox_my_model() ) === $fb_ctx['key'];
	?>
	<header class="page-head page-head--grid">
		<div class="wrap model-head">
			<div>
				<nav class="crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'fettlebox' ); ?>"><ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'fettlebox' ); ?></a></li>
					<?php if ( fettlebox_page_url( 'lookup' ) ) : ?>
						<li><a href="<?php echo esc_url( fettlebox_page_url( 'lookup' ) ); ?>"><?php esc_html_e( 'Model lookup', 'fettlebox' ); ?></a></li>
					<?php endif; ?>
					<li aria-current="page"><?php echo esc_html( $fb_ctx['display'] ); ?></li>
				</ol></nav>
				<h1>
					<?php
					/* translators: 1: brand, 2: model number, 3: appliance */
					echo wp_kses( trim( sprintf( __( '%1$s %2$s %3$s parts', 'fettlebox' ), esc_html( $fb_ctx['brand'] ), '<code>' . esc_html( $fb_ctx['display'] ) . '</code>', esc_html( strtolower( $fb_ctx['appliance'] ) ) ) ), array( 'code' => array() ) );
					?>
				</h1>
				<ul class="model-facts">
					<?php /* translators: %d: number of parts */ ?>
					<li><?php fettlebox_the_icon( 'check' ); ?><?php echo esc_html( sprintf( _n( '%d part confirmed to fit', '%d parts confirmed to fit', $fb_total, 'fettlebox' ), $fb_total ) ); ?></li>
					<li><?php fettlebox_the_icon( 'shield' ); ?><?php esc_html_e( 'Covered by the fit guarantee', 'fettlebox' ); ?></li>
					<li><?php fettlebox_the_icon( 'wrench' ); ?><?php esc_html_e( 'Install guide with every part', 'fettlebox' ); ?></li>
				</ul>
			</div>
			<div>
				<?php if ( $fb_saved ) : ?>
					<span class="mymodel"><?php fettlebox_the_icon( 'check' ); ?> <?php esc_html_e( 'Saved as your model', 'fettlebox' ); ?></span>
				<?php else : ?>
					<a class="btn" href="<?php echo esc_url( add_query_arg( 'fb_model', rawurlencode( $fb_ctx['display'] ), $fb_ctx['url'] ) ); ?>" data-save-model="<?php echo esc_attr( $fb_ctx['display'] ); ?>"><?php fettlebox_the_icon( 'check' ); ?><?php esc_html_e( 'Save as my model', 'fettlebox' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<div class="wrap" style="padding-bottom:56px">
		<?php foreach ( $fb_groups as $fb_name => $fb_ids ) : ?>
			<section class="model-group">
				<h2><?php echo esc_html( $fb_name ); ?> <small><?php echo esc_html( count( $fb_ids ) ); ?></small></h2>
				<ul class="products columns-4">
					<?php
					foreach ( $fb_ids as $fb_pid ) {
						$GLOBALS['post'] = get_post( $fb_pid ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $GLOBALS['post'] );
						wc_setup_product_data( $GLOBALS['post'] );
						wc_get_template_part( 'content', 'product' );
					}
					wp_reset_postdata();
					?>
				</ul>
			</section>
		<?php endforeach; ?>

		<div class="card card--ink" style="display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between">
			<div>
				<?php /* translators: %s: model */ ?>
				<h2 style="margin:0 0 4px;font-size:var(--fs-xl)"><?php echo esc_html( sprintf( __( 'Not sure what is wrong with your %s?', 'fettlebox' ), $fb_ctx['display'] ) ); ?></h2>
				<p style="margin:0;color:#c9d1d8"><?php esc_html_e( 'Describe the fault on a free 15-minute video call and we will point you to the right part.', 'fettlebox' ); ?></p>
			</div>
			<?php if ( fettlebox_page_url( 'booking' ) ) : ?>
				<a class="btn btn--primary" href="<?php echo esc_url( add_query_arg( 'type', 'fit-check', fettlebox_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Book a free fit check', 'fettlebox' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
<?php else : ?>
	<div class="wrap wrap--narrow not-found">
		<h1><?php esc_html_e( 'We do not have that model on file yet', 'fettlebox' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'Check the number on the rating label: O and 0, or I and 1, are easy to mix up. Or show us the label on a free fit-check call and we will find the part.', 'fettlebox' ); ?></p>
		<?php get_template_part( 'template-parts/model-finder', null, array( 'id' => 'nomodel' ) ); ?>
		<?php if ( fettlebox_page_url( 'booking' ) ) : ?>
			<p style="margin-top:24px"><a class="btn btn--primary" href="<?php echo esc_url( add_query_arg( 'type', 'fit-check', fettlebox_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Book a free fit check', 'fettlebox' ); ?></a></p>
		<?php endif; ?>
	</div>
<?php endif; ?>
<?php
get_footer();
