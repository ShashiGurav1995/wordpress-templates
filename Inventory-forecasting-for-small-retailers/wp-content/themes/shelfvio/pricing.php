<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/app-views.php';
$rows=[
    ['Products forecast',fn($p)=>svp_num($p['skus'])],
    ['Team seats',fn($p)=>$p['seats']],
    ['Open purchase orders',fn($p)=>$p['orders']?:'Unlimited'],
    ['Forecast horizon',fn($p)=>$p['horizon'].' weeks'],
    ['Weekly forecasts, reorder points, safety stock',fn($p)=>true],
    ['Alerts in the app',fn($p)=>true],
    ['Daily alert email digest',fn($p)=>$p['digest']],
    ['CSV import and weekly sales logging',fn($p)=>true],
    ['Owner, Manager and Clerk roles',fn($p)=>true],
    ['Free 25-minute setup call',fn($p)=>true],
];
?>
<section class="page-hero">
<div class="hero-glow" aria-hidden="true"></div>
<div class="wrap narrow center">
    <p class="pill reveal"><span class="pill-dot"></span>Pricing</p>
    <h1 class="split"><?=svt_split('Simple plans that grow with your catalogue')?></h1>
    <p class="lede reveal" style="--d:3">Start free with 40 products. Every new workspace gets 14 days of Growth, no card needed.</p>
    <div class="cycle-toggle reveal" style="--d:4" data-cycle><span>Monthly</span><button type="button" role="switch" aria-checked="false" aria-label="Show yearly prices"><i></i></button><span>Yearly <em class="tag good">2 months free</em></span></div>
</div>
</section>
<section class="section pt0">
<div class="wrap">
<div class="plans">
<?php foreach(SVP_PLANS as $k=>$p):?>
<article class="plan reveal<?=$k==='growth'?' featured':''?>" style="--d:<?=array_search($k,array_keys(SVP_PLANS))?>">
    <?php if($k==='growth'):?><span class="ribbon">Most shops pick this</span><?php endif?>
    <h2><?=esc_html($p['name'])?></h2>
    <p class="muted"><?=esc_html($p['blurb'])?></p>
    <p class="price"><?php if($p['month']):?><b data-month="$<?=$p['month']?>" data-year="$<?=$p['year']?>">$<?=$p['month']?></b><span data-month="per month" data-year="per year">per month</span><?php else:?><b>$0</b><span>free forever</span><?php endif?></p>
    <a class="btn block<?=$k==='growth'?' magnetic':' ghost'?>" href="<?=esc_url(svp_url('signup'))?>"><?=$p['month']?'Try '.$p['name'].' free':'Start on Starter'?></a>
    <ul><li><?=svt_icon('check',16)?>Up to <?=svp_num($p['skus'])?> products</li><li><?=svt_icon('check',16)?><?=$p['seats']?> team seats</li><li><?=svt_icon('check',16)?><?=$p['orders']?$p['orders'].' open purchase orders':'Unlimited purchase orders'?></li><li><?=svt_icon('check',16)?><?=$p['horizon']?>-week forecast horizon</li><li><?=svt_icon($p['digest']?'check':'minus',16)?>Daily alert digest by email</li></ul>
</article>
<?php endforeach?>
</div>
<p class="center muted small reveal">Prices in US dollars, before any sales tax. Change or cancel any time from Billing in your workspace.</p>
</div>
</section>
<section class="section">
<div class="wrap">
<div class="section-head reveal"><h2>Compare plans</h2></div>
<div class="table-scroll reveal"><table class="table compare-table"><thead><tr><th>Feature</th><?php foreach(SVP_PLANS as $p):?><th><?=esc_html($p['name'])?></th><?php endforeach?></tr></thead><tbody>
<?php foreach($rows as [$label,$fn]):?><tr><td><?=esc_html($label)?></td><?php foreach(SVP_PLANS as $p):$v=$fn($p);?><td><?=$v===true?'<span class="yes">'.svt_icon('check',18).'<span class="sr">Included</span></span>':($v===false?'<span class="no">'.svt_icon('minus',18).'<span class="sr">Not included</span></span>':esc_html($v))?></td><?php endforeach?></tr><?php endforeach?>
</tbody></table></div>
</div>
</section>
<section class="section tint" id="roles">
<div class="wrap narrow">
<div class="section-head reveal"><p class="eyebrow">Role-based access</p><h2>Every plan includes three roles</h2><p class="lede">Give staff what they need for the job, nothing more.</p></div>
<div class="panel reveal"><?php svt_perm_matrix()?></div>
</div>
</section>
<?php svt_faq('Billing questions')?>
