<footer>
<div class="wrap bar">
<a class="brand" href="<?=esc_url(home_url('/'))?>"><img src="<?=esc_url(get_theme_file_uri('assets/mark.svg'))?>" alt="" width="38" height="34">Tavolune</a>
<a href="<?=esc_url(tv_compare_link())?>">Pricing &amp; reviews</a>
<button data-act="how">How it works</button>
<button data-act="provider"><?=tv_is_chef()?'Chef dashboard':'Become a chef'?></button>
<small>© <?=wp_date('Y')?> Tavolune</small>
</div>
</footer>
<dialog aria-labelledby="modalTitle">
    <button class="close" aria-label="Close" data-act="close"><?=tv_icon('close')?></button>
    <div id="panel"></div>
</dialog>
<div role="status" class="toast" hidden></div>
<template id="cuisineList"><?php foreach(tv_cuisines() as $cuisine) echo '<option>'.esc_html($cuisine).'</option>'; ?></template>
<?php wp_footer(); ?>
</body></html>
