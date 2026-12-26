<?php
/**
 * One test: preparation and price at every lab.
 *
 * @package Vialane
 */

get_header();
while ( have_posts() ) :
	the_post();
	$vialane_id   = get_the_ID();
	$vialane_l    = cpk_profile( 'labels.resource' );
	$vialane_fast = (int) cpk_meta( $vialane_id, 'fasting', 0 );
	$vialane_rows = array();
	foreach ( vialane_prices()['labs'] as $vialane_lab => $vialane_d ) {
		if ( isset( $vialane_d['prices']->$vialane_id ) ) {
			$vialane_rows[ $vialane_lab ] = $vialane_d['prices']->$vialane_id;
		}
	}
	asort( $vialane_rows );
	$vialane_max = $vialane_rows ? max( $vialane_rows ) : 1;
	?>
	<header class="page-head"><div class="wrap page-head__in"><div>
		<p class="page-head__up"><a href="<?php echo esc_url( get_post_type_archive_link( 'cpk_resource' ) ); ?>"><?php echo esc_html( $vialane_l[1] ); ?></a></p>
		<h1><?php the_title(); ?></h1><p class="page-head__intro"><?php echo esc_html( get_the_excerpt() ); ?></p></div>
		<div class="headtube"><?php vialane_tube( cpk_meta( $vialane_id, 'cap', 'Red' ) ); ?></div>
	</div></header>
	<div class="wrap page-body page-body--wide twocol">
		<div>
			<h2><?php esc_html_e( 'Prices nearby', 'vialane' ); ?></h2>
			<ol class="ranks ranks--fixed">
				<?php foreach ( $vialane_rows as $vialane_lab => $vialane_price ) : ?>
					<li><div class="ranks__lab"><a href="<?php echo esc_url( get_permalink( $vialane_lab ) ); ?>"><?php echo esc_html( get_the_title( $vialane_lab ) ); ?></a><small><?php echo esc_html( cpk_terms( $vialane_lab, 'cpk_area', true ) ); ?></small></div><span class="ranks__bar"><i style="width:<?php echo esc_attr( round( $vialane_price / $vialane_max * 100 ) ); ?>%"></i></span><strong><?php echo esc_html( cpk_money( $vialane_price ) ); ?></strong><a class="btn btn--small" href="<?php echo esc_url( vialane_url( 'book', array( 'provider' => $vialane_lab, 'for' => $vialane_id ) ) ); ?>"><?php esc_html_e( 'Book', 'vialane' ); ?></a></li>
				<?php endforeach; ?>
			</ol>
			<p><a href="<?php echo esc_url( vialane_url( 'basket', array( 'tests' => $vialane_id ) ) ); ?>"><?php esc_html_e( 'Add more tests and compare the total', 'vialane' ); ?></a></p>
			<div class="prose"><?php the_content(); ?></div>
		</div>
		<aside class="prep">
			<h2><?php esc_html_e( 'Before the sample', 'vialane' ); ?></h2>
			<p class="prep__fast"><strong><?php echo $vialane_fast ? (int) $vialane_fast . ' h' : esc_html__( 'None', 'vialane' ); ?></strong> <?php esc_html_e( 'fasting', 'vialane' ); ?></p>
			<p><?php echo esc_html( cpk_meta( $vialane_id, 'prep' ) ); ?></p>
			<dl><div><dt><?php esc_html_e( 'Sample', 'vialane' ); ?></dt><dd><?php echo esc_html( cpk_meta( $vialane_id, 'sample' ) ); ?></dd></div><div><dt><?php esc_html_e( 'Usual cap', 'vialane' ); ?></dt><dd><?php echo esc_html( cpk_meta( $vialane_id, 'cap' ) ); ?></dd></div><div><dt><?php esc_html_e( 'Report', 'vialane' ); ?></dt><dd><?php /* translators: %d: hours */ echo esc_html( sprintf( __( 'about %d hours', 'vialane' ), (int) cpk_meta( $vialane_id, 'report', 24 ) ) ); ?></dd></div><div><dt><?php esc_html_e( 'Also called', 'vialane' ); ?></dt><dd><?php echo esc_html( cpk_meta( $vialane_id, 'alias' ) ); ?></dd></div></dl>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
