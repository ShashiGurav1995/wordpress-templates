<?php defined('ABSPATH') || exit; ?>
<div class="wrap page-plain prose">
<?php while(have_posts()):the_post();?><h1><?php the_title();?></h1><?php the_content();endwhile;?>
</div>
