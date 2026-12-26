<?php defined('ABSPATH') || exit;
if(!function_exists('vale_plans')){echo '<p>Activate Replyvale Core to configure plans.</p>';return;}
$billing=$page==='workspace';
$year=vale_get('period')==='year';
?>
<div class="toggle"><button data-period="month" aria-pressed="<?=$year?'false':'true'?>">Monthly</button><button data-period="year" aria-pressed="<?=$year?'true':'false'?>">Annual</button></div>
<div class="grid plans">
<?php foreach(vale_plans() as $key=>$plan):
$active=$billing && $org->plan===$key;
?>
<article class="<?=$key==='team'?'highlight':''?>">
<h3><?=$plan['name']?></h3>
<p><?=$plan['description']?></p>
<div><strong data-price="<?=$plan['month']?>" data-annual="<?=$plan['year']?>">$<?=$plan[$year?'year':'month']?></strong> / month</div>
<small <?php if($key!=='free'):?>data-cost="<?=$plan['year']*12?>"<?php endif;?>><?=$key==='free'?'No card required':($year?'Billed annually at $'.($plan['year']*12):'Billed monthly')?></small>
<ul><?php foreach(['Up to '.$plan['seats'].' team members','Shared review inbox','Drafts and approvals','Dashboard and alerts'] as $text):?><li><?=rv_icon('check',17)?><?=$text?></li><?php endforeach;?></ul>
<?php if(!$billing):?><a data-plan-link class="btn <?=$key==='team'?'':'light'?>" href="<?=rv_url(is_user_logged_in()?'workspace':'signup',['tab'=>'billing','plan'=>$key,'period'=>$year?'year':'month'])?>"><?=$key==='free'?'Start free':'Choose '.$plan['name']?></a>
<?php elseif($active):?><strong>Current plan</strong>
<?php elseif($org->customer):?><span>Change in billing portal</span>
<?php elseif($key!=='free'):?><form method="post"><?php vale_form('billing');?>
<input type="hidden" name="period" value="<?=$year?'year':'month'?>"><input type="hidden" name="plan" value="<?=$key?>">
<button class="btn"><?=vale_stripe_ready()?'Choose':'Request'?> <?=$plan['name']?></button></form><?php endif;?>
</article>
<?php endforeach;?></div>