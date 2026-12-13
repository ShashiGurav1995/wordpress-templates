<?php
get_header();
$ol_screen=ol_screen();
if(in_array($ol_screen,['home','activities','saved']))get_template_part('directory');
elseif($ol_screen==='account')get_template_part('account');
elseif($ol_screen==='activity')get_template_part('profile');
elseif($ol_screen==='host')get_template_part('host');
elseif(in_array($ol_screen,['pricing','booking','reviews']))get_template_part('guide');
else { ?>
<main class="wrap section">
<?php if($ol_screen==='missing'){ ?><h1>Outlark</h1><p>Activate the Outlark Market plugin to open your activity directory.</p><?php }
elseif(is_404()){ ?><h1>Page not found</h1><a href="<?=esc_url(home_url('/'))?>">Back home</a><?php }
else while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();} ?>
</main>
<?php }
get_footer();
