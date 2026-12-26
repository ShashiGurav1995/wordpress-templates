<?php
/**
 * Page heading.
 *
 * @package Papertuck
 */

$title = $args['title'] ?? get_the_title();
$intro = $args['intro'] ?? ( is_singular() && has_excerpt() ? get_the_excerpt() : '' );
?>
<header class="page-head">
	<div class="wrap page-head__in">
		<div>
			<?php if ( ! empty( $args['up'] ) ) : ?>
				<p class="page-head__up"><a href="<?php echo esc_url( $args['up'][1] ); ?>"><?php echo esc_html( $args['up'][0] ); ?></a></p>
			<?php endif; ?>
			<h1><?php echo esc_html( $title ); ?></h1>
			<?php if ( $intro ) : ?>
				<p class="page-head__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>
		<?php get_template_part( 'parts/page-head-art' ); ?>
	</div>
</header>
