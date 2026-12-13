<?php
get_header();
$vf_screen=vf_screen();
if(in_array($vf_screen,['home','vendors','saved']))get_template_part('directory');
elseif($vf_screen==='account')get_template_part('account');
elseif($vf_screen==='vendor')get_template_part('profile');
elseif(in_array($vf_screen,['pricing','booking','reviews']))get_template_part('guide');
else { ?>
<main class="wrap section">
<?php if($vf_screen==='missing'){ ?><h1>Vowfern</h1><p>Activate the Vowfern Market plugin to open your wedding directory.</p><?php }
elseif(is_404()){ ?><h1>Page not found</h1><a href="<?=esc_url(home_url('/'))?>">Back home</a><?php }
else while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();} ?>
</main>
<?php }
get_footer();
