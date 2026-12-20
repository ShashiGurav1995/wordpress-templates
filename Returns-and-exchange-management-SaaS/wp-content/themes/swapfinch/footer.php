<?php if(!in_array(finch_page(),['demo','dashboard','login','signup'])):?>
<footer><div class="wrap"><?=finch_brand()?><a href="<?=finch_url('demo')?>">Demo</a><a href="<?=finch_url('compare')?>">Compare</a><a href="<?=finch_url('pricing')?>">Pricing</a><a href="<?=finch_url()?>#faq">FAQs</a><small>© <?=esc_html(wp_date('Y'))?> Swapfinch</small></div></footer>
<?php endif;wp_footer();?>
</body></html>
