<?php defined('ABSPATH') || exit; ?>
<section class="page-hero"><div class="wrap narrow">
<?php while(have_posts()): the_post(); ?>
  <h1 class="display-sm"><?php the_title(); ?></h1>
  <div class="prose"><?php the_content(); ?></div>
<?php endwhile; ?>
</div></section>
