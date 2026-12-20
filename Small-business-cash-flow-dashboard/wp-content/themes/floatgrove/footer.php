<?php if (!in_array(grove_page(),['dashboard','demo','signup','login'])): ?>
<footer class="wrap"><?=grove_logo()?><a href="<?=grove_link('demo')?>">Live demo</a><a href="<?=grove_link('compare')?>">Compare</a><a href="<?=grove_link('pricing')?>">Pricing</a><small>© <?=esc_html(wp_date('Y'))?> Floatgrove</small></footer>
<?php endif; wp_footer(); ?>
</body></html>
