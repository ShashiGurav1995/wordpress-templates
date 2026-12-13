<?php
/**
 * Generic page.
 *
 * @package Spotwren
 */

get_header();
the_post();
?>
<header class="page-head">
	<div class="wrap--narrow">
		<?php spotwren_breadcrumbs(); ?>
		<h1 data-reveal><?php the_title(); ?></h1>
	</div>
</header>
<section class="section--tight">
	<div class="wrap--narrow entry"><?php the_content(); ?></div>
</section>
<?php
get_footer();
