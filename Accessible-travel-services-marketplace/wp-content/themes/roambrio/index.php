<?php
get_header();
$rb_screen=rb_screen();
if(in_array($rb_screen,['home','activities','saved']))get_template_part('directory');
elseif($rb_screen==='account')get_template_part('account');
elseif($rb_screen==='activity')get_template_part('profile');
elseif($rb_screen==='host')get_template_part('host');
elseif(in_array($rb_screen,['pricing','booking','reviews']))get_template_part('guide');
else { ?>
<main class="wrap section">
<?php if($rb_screen==='missing'){ ?><h1>Roambrio</h1><p>Activate the Roambrio Market plugin to open your service directory.</p><?php }
elseif(is_404()){ ?><h1>Page not found</h1><a href="<?=esc_url(home_url('/'))?>">Back home</a><?php }
else while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();} ?>
</main>
<?php }
get_footer();
