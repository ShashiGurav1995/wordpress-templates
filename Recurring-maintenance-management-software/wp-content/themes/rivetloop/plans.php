<div class="plans">
<?php foreach(rl_plans() as $key=>$plan):
$active = $billing && $current['key']===$key; ?>
<article class="plan <?=($active || (!$billing && $key==='team'))?'highlight':''?>">
<h3><?=esc_html($plan['label'])?></h3><p><?=esc_html($plan['description'])?></p>
<div class="price"><b>$<?=(int)$plan['price']?></b> / month</div>
<ul><li><?=rv_icon('check')?> <?=(int)$plan['seats']?> team members</li><li><?=rv_icon('check')?> <?=(int)$plan['jobs']?> recurring jobs</li></ul>
<?php if ($active): ?><strong class="pill">Current plan</strong>
<?php elseif ($billing && $current['key']==='starter'): ?>
<form method="post"><?php rl_form('checkout'); ?><input type="hidden" name="plan" value="<?=esc_attr($key)?>">
<button class="btn compact" <?=rl_stripe_ready()?'':'disabled'?>><?=rl_stripe_ready()?'Choose '.esc_html($plan['label']):'Checkout unavailable'?></button></form>
<?php elseif (!$billing): ?>
<a class="btn compact <?=$key==='team'?'':'outline'?>" href="<?=esc_url(is_user_logged_in()?rl_app('billing',['plan'=>$key]):rl_url('signup',['plan'=>$key]))?>"><?=$key==='starter'?'Get started free':'Explore '.esc_html($plan['label'])?> <?=rv_icon('arrow-right',18)?></a>
<?php endif; ?>
</article>
<?php endforeach; ?></div>
