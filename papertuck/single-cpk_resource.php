<?php
/**
 * One checklist.
 *
 * @package Papertuck
 */

get_header();
while ( have_posts() ) :
	the_post();
	$papertuck_id = get_the_ID();
	$papertuck_l  = cpk_profile( 'labels.resource' );
	get_template_part( 'parts/page-head', null, array( 'up' => array( $papertuck_l[1], get_post_type_archive_link( 'cpk_resource' ) ) ) );
	?>
	<div class="wrap page-body page-body--wide twocol">
		<div class="folder folder--single copy-<?php echo esc_attr( strtolower( cpk_meta( $papertuck_id, 'copy', 'canary' ) ) ); ?>"><div class="folder__sheet"><?php papertuck_checklist( $papertuck_id, 'h2' ); ?>
			<p class="folder__do no-print"><button type="button" class="btn btn--small" onclick="window.print()"><?php esc_html_e( 'Print this list', 'papertuck' ); ?></button> <button type="button" class="cpk-link" data-clear="<?php echo (int) $papertuck_id; ?>"><?php esc_html_e( 'Clear ticks', 'papertuck' ); ?></button></p></div></div>
		<aside>
			<dl class="facts facts--tall"><div><dt><?php esc_html_e( 'Start', 'papertuck' ); ?></dt><dd><?php echo esc_html( cpk_meta( $papertuck_id, 'when' ) ); ?></dd></div><div><dt><?php esc_html_e( 'Time limit', 'papertuck' ); ?></dt><dd><?php echo esc_html( cpk_meta( $papertuck_id, 'clock' ) ); ?></dd></div></dl>
			<div class="prose"><?php the_content(); ?></div>
			<p><a class="btn" href="<?php echo esc_url( papertuck_url( 'book', array( 'for' => $papertuck_id ) ) ); ?>"><?php esc_html_e( 'Have a helper check it', 'papertuck' ); ?></a></p>
			<p><a href="<?php echo esc_url( papertuck_url( 'account', array( 'tab' => 'documents' ) ) ); ?>"><?php esc_html_e( 'Put the papers in my folders', 'papertuck' ); ?></a></p>
			<p class="cpk-help"><?php esc_html_e( 'Ticks stay in this browser. We do not see them.', 'papertuck' ); ?></p>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
