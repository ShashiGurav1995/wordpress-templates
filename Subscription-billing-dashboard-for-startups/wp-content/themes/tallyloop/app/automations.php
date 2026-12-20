<?php defined('ABSPATH') || exit;
$edit=tl_can('automation.edit');
if($edit && !tl_meta($org,'automations_seen'))tl_set($org,'automations_seen',1);
$paid=tl_limit($org,'dunning');
$days=array_values((array)tl_oset($org,'retry_days',[3,5,7]));
while(count($days)<3)$days[]='';
$dis=$edit?'':'disabled';
$failed=tl_posts('invoice',$org,['fields'=>'ids','meta_query'=>[['key'=>'_tl_status','value'=>'failed']]]);
$recovered=tl_posts('invoice',$org,['meta_query'=>[['key'=>'_tl_recovered','value'=>1]]]);
$lost=tl_posts('sub',$org,['fields'=>'ids','meta_query'=>[['key'=>'_tl_involuntary','value'=>1]]]);
?>
<?php if(!$paid):?><p class="banner warn"><?=tlt_icon('lock',19)?><span>Automatic retries and reminder emails are part of Growth and Scale. On Seed you can still retry failed payments yourself from each invoice. <a href="<?=esc_url(tl_app_url('billing'))?>">See plans</a></span></p><?php endif?>
<?php if(!$edit):?><p class="banner"><?=tlt_icon('lock',19)?><span>Only owners and admins can change automations.</span></p><?php endif?>
<section class="kpi-row small">
    <div class="kpi"><span>Being retried now</span><b><?=count($failed)?></b></div>
    <div class="kpi"><span>Recovered all time</span><b class="mono"><?=esc_html(tl_money(array_sum(array_map(fn($i)=>(float)tl_meta($i,'total'),$recovered)),false))?></b><small><?=count($recovered)?> invoices</small></div>
    <div class="kpi"><span>Lost to failed payments</span><b><?=count($lost)?></b><small>subscriptions canceled after the last retry</small></div>
</section>
<form method="post" class="recipes-form" data-dirty>
    <?php tlt_nonce('automation_save'); tlt_error('automation_save')?>
    <ul class="recipes app-recipes">
        <li class="recipe<?=$paid && tl_oset($org,'auto_retry',1)?' on':''?>" data-recipe>
            <label class="sw-wrap"><?php if($paid):?><input type="hidden" name="auto_retry" value="0"><?php endif?><input type="checkbox" class="sw-input" name="auto_retry" value="1" <?=checked((int)tl_oset($org,'auto_retry',1),1,false)?> <?=$paid?$dis:'disabled'?>><span class="sw" aria-hidden="true"></span><span class="sr">Retry failed payments</span></label>
            <div><p>When a payment fails, retry it on day
                <?php foreach($days as $i=>$d):?><input class="inline-num" type="number" name="retry_days[]" min="1" max="60" value="<?=esc_attr($d)?>" aria-label="Retry <?=$i+1?>, days after the invoice" <?=$paid?$dis:'disabled'?>><?=$i<count($days)-1?($i===count($days)-2?' and ':', '):''?><?php endforeach?>
                after the invoice date.</p><small>Each retry charges the card on file again. Leave a box empty to use fewer retries.</small></div>
        </li>
        <li class="recipe<?=$paid && tl_oset($org,'auto_remind',1)?' on':''?>" data-recipe>
            <label class="sw-wrap"><?php if($paid):?><input type="hidden" name="auto_remind" value="0"><?php endif?><input type="checkbox" class="sw-input" name="auto_remind" value="1" <?=checked((int)tl_oset($org,'auto_remind',1),1,false)?> <?=$paid?$dis:'disabled'?>><span class="sw" aria-hidden="true"></span><span class="sr">Email reminders</span></label>
            <div><p>Each time a payment fails, email the customer a link to pay or update their card.</p><small>Sent from your WordPress mail settings, with your company name.</small></div>
        </li>
        <li class="recipe on" data-recipe>
            <span class="sw-wrap fixed"><span class="sw" aria-hidden="true"></span></span>
            <div><p>After the last retry,
                <select name="final_action" <?=$dis?>><option value="cancel" <?=selected(tl_oset($org,'final_action','cancel'),'cancel',false)?>>cancel the subscription</option><option value="keep" <?=selected(tl_oset($org,'final_action','cancel'),'keep',false)?>>leave it past due for us to decide</option></select>
                and alert the team.</p><small>Canceled this way, it's counted as involuntary churn, separate from customers who chose to leave.</small></div>
        </li>
        <li class="recipe on" data-recipe>
            <span class="sw-wrap fixed"><span class="sw" aria-hidden="true"></span></span>
            <div><p>When a trial has <input class="inline-num" type="number" name="trial_alert_days" min="1" max="14" value="<?=esc_attr(tl_oset($org,'trial_alert_days',3))?>" aria-label="Days before the trial ends" <?=$dis?>> days left, alert the team and say whether a card is on file.</p></div>
        </li>
        <li class="recipe<?=tl_oset($org,'renewal_alert',1)?' on':''?>" data-recipe>
            <label class="sw-wrap"><input type="hidden" name="renewal_alert" value="0"><input type="checkbox" class="sw-input" name="renewal_alert" value="1" <?=checked((int)tl_oset($org,'renewal_alert',1),1,false)?> <?=$dis?>><span class="sw" aria-hidden="true"></span><span class="sr">Yearly renewal alerts</span></label>
            <div><p>A week before a yearly plan renews, alert the team with the amount.</p><small>A good moment to check in before a large charge.</small></div>
        </li>
    </ul>
    <?php if($edit):?><div class="save-bar"><span data-dirty-note hidden>You have unsaved changes.</span><button class="btn primary" type="submit">Save automations</button></div><?php endif?>
</form>
<section class="panel how-panel">
    <h2>How a failed payment moves</h2>
    <ol class="flow">
        <li><span class="pill i-failed">Payment failed</span><p>The subscription becomes past due and still counts in MRR.</p></li>
        <li><span class="pill i-open">Retrying</span><p>Retries run overnight on the days above. Each one emails a pay link.</p></li>
        <li><span class="pill i-paid">Recovered</span><p>A successful retry, a payment through the link, or a manual payment brings it back to active.</p></li>
        <li><span class="pill s-canceled">Churned</span><p>After the last retry, your final rule applies.</p></li>
    </ol>
</section>
