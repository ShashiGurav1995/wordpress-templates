<?php
/**
 * One exercise.
 *
 * @package Limbary
 */

get_header();
while ( have_posts() ) :
	the_post();
	$limbary_id   = get_the_ID();
	$limbary_band = cpk_meta( $limbary_id, 'band', 'No band' );
	?>
	<div class="stage"><div class="wrap stage__in">
		<div class="stage__fig"><?php has_post_thumbnail() ? the_post_thumbnail( 'large' ) : limbary_figure( cpk_meta( $limbary_id, 'motion', 'mini-squat' ), $limbary_band, 'fig--big', get_the_title() ); ?>
			<button type="button" class="pause no-print" aria-pressed="false"><?php esc_html_e( 'Pause', 'limbary' ); ?></button></div>
		<div class="stage__text">
			<p class="page-head__up"><a href="<?php echo esc_url( get_post_type_archive_link( 'cpk_resource' ) ); ?>"><?php esc_html_e( 'All exercises', 'limbary' ); ?></a></p>
			<h1><?php the_title(); ?></h1>
			<p class="page-head__intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<ul class="dose">
				<li><strong><?php echo esc_html( cpk_meta( $limbary_id, 'sets', 1 ) ); ?></strong> <?php esc_html_e( 'sets', 'limbary' ); ?></li>
				<li><strong><?php echo esc_html( cpk_meta( $limbary_id, 'reps', 10 ) ); ?></strong> <?php esc_html_e( 'times', 'limbary' ); ?></li>
				<li><strong><?php echo esc_html( cpk_meta( $limbary_id, 'hold', 0 ) ); ?></strong> <?php esc_html_e( 'seconds hold', 'limbary' ); ?></li>
			</ul>
			<p class="stage__do"><button type="button" class="btn add" data-add="<?php echo (int) $limbary_id; ?>" aria-pressed="false"><span class="add__off"><?php esc_html_e( 'Add to plan', 'limbary' ); ?></span><span class="add__on"><?php esc_html_e( 'In your plan', 'limbary' ); ?></span></button> <a href="<?php echo esc_url( limbary_url( 'book', array( 'for' => $limbary_id ) ) ); ?>"><?php esc_html_e( 'Go through it with a physiotherapist', 'limbary' ); ?></a></p>
		</div>
	</div></div>
	<div class="wrap page-body page-body--wide twocol">
		<div>
			<h2><?php esc_html_e( 'How to do it', 'limbary' ); ?></h2>
			<ol class="steps"><?php foreach ( limbary_lines( $limbary_id, 'steps' ) as $limbary_line ) : ?><li><?php echo esc_html( $limbary_line ); ?></li><?php endforeach; ?></ol>
			<div class="prose"><?php the_content(); ?></div>
		</div>
		<aside>
			<dl class="facts"><div><dt><?php esc_html_e( 'You need', 'limbary' ); ?></dt><dd><?php echo esc_html( cpk_meta( $limbary_id, 'needs' ) ); ?></dd></div><div><dt><?php esc_html_e( 'Position', 'limbary' ); ?></dt><dd><?php echo esc_html( cpk_meta( $limbary_id, 'position' ) ); ?></dd></div><div><dt><?php esc_html_e( 'Band', 'limbary' ); ?></dt><dd><?php echo esc_html( $limbary_band ); ?></dd></div></dl>
			<h2><?php esc_html_e( 'Watch out for', 'limbary' ); ?></h2>
			<ul><?php foreach ( limbary_lines( $limbary_id, 'watch' ) as $limbary_line ) : ?><li><?php echo esc_html( $limbary_line ); ?></li><?php endforeach; ?></ul>
			<div class="stop"><h2><?php esc_html_e( 'Stop if', 'limbary' ); ?></h2><p><?php esc_html_e( 'you feel sharp pain, new numbness, dizziness or chest pain, or the joint gives way. Then ask a clinician before you go on.', 'limbary' ); ?></p></div>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
