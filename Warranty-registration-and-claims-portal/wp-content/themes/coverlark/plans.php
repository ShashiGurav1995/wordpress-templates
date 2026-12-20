<?php
defined('ABSPATH') || exit;
$billing=is_page('workspace');
if(is_page('compare')):?>
<section class="wrap section center">
<h1>Warranty portal vs. spreadsheets</h1>
<p class="lead">A spreadsheet can track a short product list. When customers start asking for updates, a shared portal gives each claim a history and a place to check its status.</p>
<div class="panel comparison">
<table>
<thead><tr><th>Workflow</th><th>Spreadsheet</th><th>Coverlark</th></tr></thead><tbody>
<?php foreach([
['Registration','Copy purchase details into a row','Let customers register from your link'],
['Coverage','Maintain expiry formulas','Calculate expiry from the purchase date and term'],
['Claims','Match serial numbers by hand','Link claims to verified warranties'],
['Updates','Reply to individual emails','Share status and notes through a customer login'],
['Permissions','Control access to files or ranges','Assign staff roles and separate customer accounts']
] as $row):?><tr><?php foreach($row as $value):?><td><?=$value?></td><?php endforeach;?></tr><?php endforeach;?>
</tbody></table></div>
<a class="btn" href="<?=cl_link('pricing')?>">Compare plans <?=cl_icon('arrow-right')?></a>
</section>
<?php else:
if(!$billing):?>
<section class="wrap section center">
<h1>Warranty portal pricing</h1>
<p class="lead">Start with two staff seats. Add more as your team grows.<br>Customer accounts are included in every plan.</p>
<?php else:
$current=clk_plan($wid);$live=clk_stripe_enabled();?>
<p>Current plan · <b><?=CLK_PLANS[$current['plan']][0]?></b> · <?=count(clk_team($wid))?> of <?=CLK_PLANS[$current['plan']][2]?> staff seats in use</p>
<?php if(!$live):?><p class="message"><?=wp_get_environment_type()==='local'?'Local billing preview. Plan changes are saved here without a charge.':'Paid subscriptions are unavailable until Stripe is configured.'?></p><?php endif;endif;?>
<div class="cards">
<?php foreach(CLK_PLANS as $slug=>[$name,$price,$seats]):?>
<article class="panel plan <?=$slug==='team'?'highlight':''?>">
<h3><?=$name?></h3><p class="price"><b>$<?=$price?></b> / month</p>
<?php foreach(["$seats staff seats",'Customer portal','Registration and claims','Team alerts and roles'] as $feature):?><div><?=cl_icon('check',18)?><?=$feature?></div><?php endforeach;?>
<?php if(!$billing):?>
<a class="btn <?=$slug==='team'?'':'secondary'?>" href="<?=is_user_logged_in()?cl_app('billing'):cl_link('signup',['plan'=>$slug])?>"><?=$price?'Choose '.$name:'Get started free'?></a>
<?php elseif($current['plan']===$slug):?><span class="btn secondary">Current plan</span>
<?php elseif($current['status']!=='Stripe' && ($live||wp_get_environment_type()==='local')):cl_form('billing',['plan'=>$slug]);?><button class="btn"><?=$live?'Subscribe':'Preview '.$name?></button></form><?php endif;?>
</article><?php endforeach;?>
</div>
<p>Prices in US dollars per workspace, billed monthly.</p>
<?php if(!$billing):?><a class="textlink" href="<?=cl_link('compare')?>">Compare with spreadsheets <?=cl_icon('arrow-right')?></a></section>
<?php elseif($current['status']==='Stripe'):cl_form('billing',['plan'=>$current['plan']]);?><button class="btn">Manage subscription</button></form><?php endif;endif;?>
