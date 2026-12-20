<?php defined('ABSPATH') || exit;
update_user_meta($uid,'lw_seen_rules',1);
$rules=lw_rules($org);
$can=lw_can('rules.edit');
$max=lw_limit($org,'rules');
$active=count(array_filter($rules,fn($r)=>!empty($r['on'])));
$holder_ok=lw_limit($org,'holder');
$docs=lw_posts('doc',$org,['meta_query'=>[['key'=>'_lw_state','value'=>'archived','compare'=>'!=']]]);
$edit=lw_query('edit');
$failed=lw_error('rule_save')!=='';
function lwt_rule_form($rule,$org,$holder_ok){
    $r=$rule+['id'=>'','scope'=>'all','match'=>'','days'=>[30,7],'to'=>['owner'],'emails'=>''];
    $old=isset($GLOBALS['lw_form']) && lw_post('rule_id')===$r['id'];
    if($old){
        $r['scope']=lw_post('scope');$r['match']=lw_post('scope')==='type'?lw_post('match_type'):lw_post('match_cat');
        $r['days']=array_map('intval',lw_post_list('days'));$r['to']=lw_post_list('to');$r['emails']=lw_post('emails');
    }
    $fid='rf'.($r['id']?:'new');?>
    <form method="post" class="rule-form" data-ruleform>
        <?php lwt_nonce('rule_save')?>
        <input type="hidden" name="rule_id" value="<?=esc_attr($r['id'])?>">
        <fieldset><legend>When</legend>
            <div class="radio-row">
                <label class="pick"><input type="radio" name="scope" value="all" <?=checked($r['scope'],'all',false)?>><span>Any document</span></label>
                <label class="pick"><input type="radio" name="scope" value="type" <?=checked($r['scope'],'type',false)?>><span>A type</span></label>
                <label class="pick"><input type="radio" name="scope" value="cat" <?=checked($r['scope'],'cat',false)?>><span>A category</span></label>
            </div>
            <div class="scope-pick">
                <label data-scope-for="type"><span class="sr">Type</span><select name="match_type"><?php foreach(LW_TYPES as $k=>[$label]):?><option value="<?=$k?>" <?=selected($r['scope']==='type'?$r['match']:'',$k,false)?>><?=esc_html($label)?></option><?php endforeach?></select></label>
                <label data-scope-for="cat"><span class="sr">Category</span><select name="match_cat"><?php foreach(lw_categories($org) as $c):?><option <?=selected($r['scope']==='cat'?$r['match']:'',$c,false)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
            </div>
        </fieldset>
        <fieldset><legend>is this many days from expiry</legend>
            <div class="chip-row">
                <?php foreach(LW_RULE_DAYS as $d):?><label class="chip-check"><input type="checkbox" name="days[]" value="<?=$d?>" <?=checked(in_array($d,array_map('intval',$r['days']),true),true,false)?>><span><?=$d===0?'On the day':$d?></span></label><?php endforeach?>
                <label class="chip-custom">Other<input name="custom_days" inputmode="numeric" pattern="\d*" maxlength="3" placeholder="days"></label>
            </div>
        </fieldset>
        <fieldset><legend>remind</legend>
            <div class="chip-row">
                <?php foreach(LW_RECIPIENTS as $k=>$label):$locked=!$holder_ok && in_array($k,['holder','emails'],true);?>
                <label class="chip-check<?=$locked?' locked':''?>"><input type="checkbox" name="to[]" value="<?=$k?>" <?=checked(in_array($k,$r['to'],true),true,false)?> <?=$locked?'disabled':''?> <?=$k==='emails'?'data-emails-toggle':''?>><span><?=esc_html(ucfirst($label))?><?=$locked?' '.lwt_icon('lock',12):''?></span></label>
                <?php endforeach?>
            </div>
            <label class="emails-in" data-emails>Extra emails <small>Comma separated, such as your insurance broker</small><input name="emails" value="<?=esc_attr($r['emails'])?>" placeholder="broker@example.com"></label>
            <?php if(!$holder_ok):?><p class="small-print"><?=lwt_icon('lock',13)?>Reminding holders and extra emails is on Team and Business.</p><?php endif?>
        </fieldset>
        <p class="rule-live" data-rule-live aria-live="polite"></p>
        <div class="row-actions"><button class="btn primary" type="submit"><?=$r['id']?'Save rule':'Add rule'?></button><?php if($r['id']):?><a class="btn ghost" href="<?=esc_url(lw_app_url('rules'))?>">Cancel</a><?php endif?></div>
    </form>
<?php }
?>
<div class="page-head">
    <div>
        <h1 class="h-app">Reminder rules</h1>
        <p class="sub">Each rule picks documents, the days to send, and who to tell. Reminders are checked every hour and also show up in alerts.</p>
    </div>
    <?php if($max):?><span class="pill st-<?=$active>=$max?'due':'valid'?>"><?=$active?> of <?=$max?> rules on</span><?php endif?>
</div>
<?php if($failed && !$edit)lwt_error('rule_save')?>
<div class="rules">
    <?php foreach($rules as $r):
        $n=count(array_filter($docs,fn($d)=>lw_rule_matches(['on'=>1]+$r,$d)));?>
    <article class="rule-card<?=empty($r['on'])?' off':''?>" data-reveal>
        <span class="rule-ico"><?=lwt_icon('workflow',20)?></span>
        <div class="rule-body">
            <p class="rule-text"><?=esc_html(lw_rule_sentence($r))?></p>
            <p class="sub"><?=$n?> <?=$n===1?'document':'documents'?> covered<?=!empty($r['emails']) && in_array('emails',$r['to'],true)?' · extra: '.esc_html($r['emails']):''?><?=!$holder_ok && array_intersect($r['to'],['holder','emails'])?' · holder and extra emails need Team':''?></p>
        </div>
        <?php if($can):?>
        <div class="rule-actions">
            <form method="post"><?php lwt_nonce('rule_toggle')?><input type="hidden" name="rule_id" value="<?=esc_attr($r['id'])?>"><button type="submit" class="switch" role="switch" aria-checked="<?=empty($r['on'])?'false':'true'?>" aria-label="<?=empty($r['on'])?'Turn on':'Turn off'?>"><i></i></button></form>
            <a class="btn ghost small" href="<?=esc_url(lw_app_url('rules',0,['edit'=>$r['id']]))?>#edit-<?=esc_attr($r['id'])?>">Edit</a>
            <form method="post"><?php lwt_nonce('rule_delete')?><input type="hidden" name="rule_id" value="<?=esc_attr($r['id'])?>"><button class="btn ghost small icon-only" type="submit" aria-label="Delete rule" data-confirm="Delete this rule?"><?=lwt_icon('trash-2',16)?></button></form>
        </div>
        <?php endif?>
        <?php if($can && $edit===$r['id']):?><div class="rule-edit" id="edit-<?=esc_attr($r['id'])?>"><?php lwt_error('rule_save')?><?php lwt_rule_form($r,$org,$holder_ok)?></div><?php endif?>
    </article>
    <?php endforeach?>
    <?php if(!$rules):?><div class="empty big"><?=lwt_icon('bell-off',36)?><h2 class="h-panel">No rules yet</h2><p>Without a rule nobody gets reminded. Add one below.</p></div><?php endif?>
</div>
<?php if($can && !$edit):?>
<section class="panel new-rule" data-reveal>
    <h2 class="h-panel"><?=lwt_icon('plus',18)?>New rule</h2>
    <?php if($max && $active>=$max):?><p class="sub">Your plan includes <?=$max?> active rules. To add another, turn one off first or <?=lw_can('team.manage')?'<a href="'.esc_url(lw_app_url('billing')).'">upgrade for unlimited rules</a>':'ask an owner to upgrade'?>.</p><?php endif?>
    <?php lwt_rule_form([],$org,$holder_ok)?>
</section>
<?php elseif(!$can):?>
<p class="sub center"><?=lwt_icon('lock',14)?> Only owners and admins can change rules.</p>
<?php endif?>
