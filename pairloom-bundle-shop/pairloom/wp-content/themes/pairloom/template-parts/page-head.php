<?php
/**
 * Page header used by the landing templates.
 *
 * @package Pairloom
 *
 * @var array $args eyebrow, class, after (html)
 */

$pl_args = wp_parse_args(
	$args ?? array(),
	array(
		'eyebrow' => '',
		'class'   => '',
		'after'   => '',
	)
);
?>
<header class="pl-pagehead <?php echo esc_attr( $pl_args['class'] ); ?>">
	<div class="pl-wrap">
		<?php pairloom_breadcrumbs(); ?>
		<?php if ( $pl_args['eyebrow'] ) : ?>
			<p class="pl-eyebrow"><?php echo esc_html( $pl_args['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 class="pl-h1"><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p class="pl-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<?php echo $pl_args['after']; // phpcs:ignore WordPress.Security.EscapeOutput -- built by templates from escaped parts. ?>
	</div>
</header>
