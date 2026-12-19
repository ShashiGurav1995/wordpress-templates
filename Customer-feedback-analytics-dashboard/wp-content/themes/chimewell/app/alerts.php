<?php defined('ABSPATH') || exit;
$tab=cw_query('tab')==='rules' || cw_error('rule_save')?'rules':'feed';
$manage=cw_can('rules.manage');
$rules=cw_rules($org);
$topics=cw_topics($org);
$max=(int)cw_limit($org,'rules');
$email_ok=cw_limit($org,'email_alerts');
?>
<nav class="tabs" aria-label="Alerts">
    <a href="<?=esc_url(cw_app_url('alerts'))?>" <?=$tab==='feed'?'aria-current="true"':''?>><?=cwt_icon('bell',16)?>Feed<?php if($unread):?><em><?=(int)$unread?></em><?php endif?></a>
    <a href="<?=esc_url(cw_app_url('alerts',0,['tab'=>'rules']))?>" <?=$tab==='rules'?'aria-current="true"':''?>><?=cwt_icon('sliders-horizontal',16)?>Rules<em class="soft"><?=count($rules)?></em></a>
</nav>

<?php if($tab==='feed'):
    $kind=cw_query('kind');
    $all=cw_alerts($org,$uid,120);
    $list=$kind?array_values(array_filter($all,fn($a)=>cw_meta($a,'kind')===$kind)):$all;
    $labels=['rule'=>'Rules','assigned'=>'Assigned to you','team'=>'Team','billing'=>'Billing'];
    $groups=[];
    foreach($list as $a){
        $d=substr($a->post_date,0,10);
        $g=$d===cw_today()?'Today':($d===cw_now()->modify('-1 day')->format('Y-m-d')?'Yesterday':mysql2date('l, M j',$a->post_date));
        $groups[$g][]=$a;
    }
?>
<div class="screen-head">
    <div class="pills" role="group" aria-label="Filter alerts">
        <a class="pill" href="<?=esc_url(cw_app_url('alerts'))?>" <?=$kind===''?'aria-current="true"':''?>>All</a>
        <?php foreach($labels as $k=>$l):?><a class="pill" href="<?=esc_url(cw_app_url('alerts',0,['kind'=>$k]))?>" <?=$kind===$k?'aria-current="true"':''?>><?=esc_html($l)?></a><?php endforeach?>
    </div>
    <?php if($unread):?><form method="post"><?php cwt_nonce('alerts_read')?><button class="btn ghost small" type="submit"><?=cwt_icon('check-check',16)?>Mark all as read</button></form><?php endif?>
</div>
<?php foreach($groups as $g=>$items):?>
<section class="feed-group" data-reveal>
    <h2 class="group-label"><?=esc_html($g)?></h2>
    <ul class="feed card">
        <?php foreach($items as $i=>$a): $k=(string)cw_meta($a,'kind');?>
        <li class="k-<?=esc_attr($k)?><?=$a->ID>$seen?' unread':''?>" style="--i:<?=min($i,10)?>">
            <?=cwt_alert_icon($k)?>
            <a href="<?=esc_url(cwt_alert_link($a))?>"><?=esc_html(cw_name($a->ID))?></a>
            <time datetime="<?=esc_attr($a->post_date)?>"><?=esc_html(mysql2date('g:i a',$a->post_date))?></time>
        </li>
        <?php endforeach?>
    </ul>
</section>
<?php endforeach?>
<?php if(!$list):?>
<div class="empty-state big card"><span class="quiet-bell"><?=cwt_icon('bell',34)?></span><h2>All quiet</h2><p>Low scores, urgent words, topic spikes and anything assigned to you show up here as they happen.</p><?php if($manage):?><p class="actions"><a class="btn ghost" href="<?=esc_url(cw_app_url('alerts',0,['tab'=>'rules']))?>">Review your alert rules</a></p><?php endif?></div>
<?php endif?>

<?php else:
    $edit_id=cw_error('rule_save')?cw_post('rule_id'):cw_query('rule');
    $editing=null;
    foreach($rules as $r)if($r['id']===$edit_id)$editing=$r;
    $show_form=$manage && ($editing || cw_query('rule')==='new' || cw_error('rule_save'));
    $full=$max && count($rules)>=$max;
    $type=cw_error('rule_save')?cw_old('rule_type','detractor'):(string)($editing['type']??'detractor');
    // After a failed save, show what was typed; an unticked checkbox isn't posted at all.
    $val=fn($k,$d='')=>cw_error('rule_save')?cw_old($k==='value'?'value_'.$type:$k,$k==='email'?'':$d):(string)($editing[$k]??$d);
?>
<div class="screen-head">
    <p class="muted">Rules watch every response and the trend behind them. Low scores and urgent words alert the moment feedback arrives; NPS drops, topic spikes and negative share are checked every hour, at most once a day each.</p>
    <?php if($manage):?>
        <?php if($full):?><a class="btn ghost" href="<?=esc_url(cw_app_url('billing'))?>"><?=cwt_icon('lock',16)?><?=$max?> rules on your plan. Upgrade for more</a>
        <?php else:?><a class="btn primary" href="<?=esc_url(cw_app_url('alerts',0,['tab'=>'rules','rule'=>'new']))?>"><?=cwt_icon('plus',18)?>New rule</a><?php endif?>
    <?php endif?>
</div>
<?php if(!$email_ok):?><p class="hint-line"><?=cwt_icon('mail-x',15)?><span>Email alerts are on Growth and Scale. On Starter, alerts show here and on the bell.</span></p><?php endif?>

<?php if($show_form):?>
<form method="post" class="card rule-form" data-rule-form data-reveal>
    <?php cwt_nonce('rule_save')?>
    <input type="hidden" name="rule_id" value="<?=esc_attr($editing['id']??'')?>">
    <h2><?=$editing?'Edit rule':'New alert rule'?></h2>
    <?php cwt_error('rule_save')?>
    <fieldset class="rule-types">
        <legend>Alert me when…</legend>
        <?php foreach(CW_RULE_TYPES as $k=>[$l,$d,$ic]):?>
        <label><input type="radio" name="rule_type" value="<?=$k?>" <?=checked($type,$k,false)?> data-rule-type><span><?=cwt_icon($ic,20)?><b><?=esc_html($l)?></b><small><?=esc_html($d)?></small></span></label>
        <?php endforeach?>
    </fieldset>
    <div class="rule-fields">
        <label class="field" data-for="detractor"><span>NPS score at or below</span><input type="number" name="value_detractor" min="0" max="8" value="<?=esc_attr($type==='detractor'?$val('value','6'):'6')?>" data-value-for="detractor"><small>CSAT scores of 1 or 2 always count.</small></label>
        <label class="field" data-for="keyword"><span>Urgent words <em>separated by commas</em></span><input type="text" name="words" maxlength="600" value="<?=esc_attr($val('words','refund, cancel, allergic, sick, unsafe'))?>"></label>
        <label class="field" data-for="nps_below"><span>NPS below</span><input type="number" name="value_nps_below" min="-100" max="100" value="<?=esc_attr($type==='nps_below'?$val('value','20'):'20')?>" data-value-for="nps_below"></label>
        <label class="field" data-for="topic_spike"><span>Topic</span><select name="topic"><?php foreach($topics as $k=>$t):?><option value="<?=esc_attr($k)?>" <?=selected($val('topic'),$k,false)?>><?=esc_html($t['name'])?></option><?php endforeach?></select></label>
        <label class="field" data-for="topic_spike"><span>Mentioned at least</span><input type="number" name="value_topic_spike" min="2" max="9999" value="<?=esc_attr($type==='topic_spike'?$val('value','10'):'10')?>" data-value-for="topic_spike"><small>times</small></label>
        <label class="field" data-for="negative_share"><span>Negative comments over</span><input type="number" name="value_negative_share" min="5" max="95" value="<?=esc_attr($type==='negative_share'?$val('value','40'):'40')?>" data-value-for="negative_share"><small>percent</small></label>
        <label class="field" data-for="nps_below topic_spike negative_share"><span>Over the last</span><input type="number" name="window" min="1" max="90" value="<?=esc_attr($val('window','7'))?>"><small>days</small></label>
    </div>
    <label class="check"><input type="checkbox" name="email" value="1" <?=checked($val('email','1'),'1',false)?> <?=$email_ok?'':'disabled'?>><span>Also email everyone who triages feedback<?=$email_ok?'':' (Growth and Scale)'?></span></label>
    <div class="form-foot">
        <a class="btn ghost" href="<?=esc_url(cw_app_url('alerts',0,['tab'=>'rules']))?>">Cancel</a>
        <button class="btn primary" type="submit">Save rule</button>
    </div>
</form>
<?php endif?>

<div class="rule-list">
<?php foreach($rules as $i=>$r): [$l,,$ic]=CW_RULE_TYPES[$r['type']];?>
    <article class="card rule-card<?=empty($r['on'])?' off':''?>" data-reveal style="--d:<?=min($i,8)*.05?>s">
        <span class="r-ico"><?=cwt_icon($ic,20)?></span>
        <div class="r-body">
            <h3><?=esc_html($l)?></h3>
            <p><?=esc_html(cw_rule_label($r,$org))?></p>
            <p class="small muted"><?=!empty($r['email']) && $email_ok?cwt_icon('mail',13).'In the app and by email':cwt_icon('bell',13).'In the app'?><?=$r['last']?' · Last fired '.esc_html(cw_ago($r['last'])):' · Hasn\'t fired yet'?></p>
        </div>
        <?php if($manage):?>
        <div class="r-actions">
            <form method="post"><?php cwt_nonce('rule_toggle')?><input type="hidden" name="rule_id" value="<?=esc_attr($r['id'])?>"><button class="switch<?=empty($r['on'])?'':' on'?>" type="submit" role="switch" aria-checked="<?=empty($r['on'])?'false':'true'?>" title="<?=empty($r['on'])?'Turn on':'Turn off'?>"><i></i><span class="sr"><?=empty($r['on'])?'Turn on':'Turn off'?></span></button></form>
            <a class="icon-btn" href="<?=esc_url(cw_app_url('alerts',0,['tab'=>'rules','rule'=>$r['id']]))?>" title="Edit"><?=cwt_icon('pencil',16)?><span class="sr">Edit</span></a>
            <form method="post" data-confirm="Delete this alert rule?"><?php cwt_nonce('rule_delete')?><input type="hidden" name="rule_id" value="<?=esc_attr($r['id'])?>"><button class="icon-btn" type="submit" title="Delete"><?=cwt_icon('trash-2',16)?><span class="sr">Delete</span></button></form>
        </div>
        <?php else:?><span class="live-dot<?=empty($r['on'])?'':' on'?>"><?=empty($r['on'])?'Off':'On'?></span><?php endif?>
    </article>
<?php endforeach?>
<?php if(!$rules):?><div class="empty-state card"><?=cwt_icon('sliders-horizontal',30)?><p>No rules yet.<?=$manage?' Start with “Low score”: it catches unhappy customers while there\'s still time to fix it.':''?></p></div><?php endif?>
</div>
<?php endif?>
