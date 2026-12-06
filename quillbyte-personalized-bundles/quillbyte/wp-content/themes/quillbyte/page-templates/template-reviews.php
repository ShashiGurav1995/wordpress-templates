<?php
/**
 * Template Name: Reviews hub
 *
 * SEO angle: reviews ("personalised gift reviews", "star map print reviews").
 *
 * @package Quillbyte
 */

get_header();
?>
<div class="container page-wrap page-wrap--wide">
	<?php quillbyte_breadcrumbs(); ?>
	<header class="landing-hero landing-hero--simple">
		<div>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Reviews from people who gave a Quillbyte bundle, and sometimes from the people who opened one. Every rating is published, and we reply where we can do better.', 'quillbyte' ); ?></p>
		</div>
	</header>

	<?php quillbyte_render_feature( 'quillbyte_reviews', 'per_page="12"' ); ?>
	<?php quillbyte_page_content(); ?>
</div>
<?php
get_footer();
