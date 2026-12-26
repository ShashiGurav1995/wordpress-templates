<?php defined('ABSPATH') || exit; ?>
<section class="section wrap plans">
<?php if($dl_view==='pricing'): ?>
<div class="eyebrow">Dishlark pricing</div><h1>Start small. Grow your team.</h1>
<p>Every plan includes a digital menu, QR ordering, kitchen alerts and team roles.</p>
<div class="switch"><button data-cycle="monthly" aria-pressed="true">Monthly</button><button data-cycle="yearly" aria-pressed="false">Yearly</button></div>
<div class="steps">
<?php foreach(dl_plans() as $slug=>$plan): ?>
<article><h3><?=$plan['name']?></h3><div class="price" data-monthly="<?=$plan['price']?>" data-yearly="<?=$plan['annual']?>">$<?=$plan['price']?><small> / month</small></div>
<p><?=$plan['seats']?> team members<br><?=$plan['dishes']?> menu items<br>Unlimited orders</p>
<a data-plan="<?=$slug?>" class="btn" href="<?=esc_url(add_query_arg('plan',$slug,$start))?>"><?=$slug==='starter'?'Start free':'Preview '.$plan['name']?> <?php dl_icon('arrow'); ?></a></article>
<?php endforeach; ?></div><p class="muted">Prices in USD. Paid plans are in preview. No card details or charges.</p>
<a class="link" href="<?=esc_url(dl_url('compare'))?>">Compare digital and paper menus <?php dl_icon('arrow'); ?></a>
<?php else: ?>
<div class="eyebrow">Restaurant menu comparison</div><h1>QR menus vs. paper menus</h1>
<p>Which fits the way your team takes orders?</p>
<table><thead><tr><th>Task</th><th>Paper menu</th><th>Dishlark QR menu</th></tr></thead><tbody>
<?php foreach([
    ['Update prices','Print or mark up each copy.','Edit once for all future menu views.'],
    ['Handle sold-out dishes','Brief the team and tell each table.','Hide a dish until the kitchen restocks.'],
    ['Take orders','Write down requests and relay them.','Guests send tickets straight to the kitchen.'],
    ['Serve offline','Works without a phone or connection.','Guests and staff need internet access.'],
    ['Get started','Budget for design and printing.','Start free with up to 20 items.']
] as $row) echo '<tr><th>'.$row[0].'</th><td>'.$row[1].'</td><td>'.$row[2].'</td></tr>'; ?>
</tbody></table>
<p>Keep a few printed copies for guests who prefer them. Use the QR menu for daily specials and busy shifts.</p>
<a class="btn" href="<?=esc_url(dl_url('pricing'))?>">Compare plans <?php dl_icon('arrow'); ?></a>
<?php endif; ?></section>
