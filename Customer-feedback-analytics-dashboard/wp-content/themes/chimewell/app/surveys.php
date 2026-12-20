<?php defined('ABSPATH') || exit;
global $wpdb;
$manage=cw_can('surveys.manage');
$surveys=cw_posts('survey',$org);
$max=(int)cw_limit($org,'surveys');
$full=$max && count($surveys)>=$max;
$edit_id=(int)cw_query('edit');
$edit=$edit_id?cw_get('survey',$edit_id):null;
$creating=cw_query('new')==='1' || (cw_error('survey_save') && !(int)cw_post('survey_id'));
if($edit && cw_error('survey_save'))$creating=false;
$locs=cw_locations($org);
[$from,$to]=cw_range('30');
$stats=[];
foreach($wpdb->get_results($wpdb->prepare('SELECT survey, COUNT(*) n, SUM(created>=%s) recent, SUM(kind=\'nps\' AND created>=%s) nps_n, SUM(kind=\'nps\' AND score>=9 AND created>=%s) prom, SUM(kind=\'nps\' AND score<=6 AND created>=%s) det, SUM(kind=\'csat\' AND created>=%s) csat_n, SUM(kind=\'csat\' AND score>=4 AND created>=%s) sat, MAX(created) last FROM '.cw_table().' WHERE org=%d AND survey>0 GROUP BY survey',
    $from,$from,$from,$from,$from,$from,$org)) as $s){
    $stats[(int)$s->survey]=['n'=>(int)$s->n,'recent'=>(int)$s->recent,'nps'=>$s->nps_n?cw_nps($s->prom,$s->det,$s->nps_n):null,'csat'=>$s->csat_n?cw_csat($s->sat,$s->csat_n):null,'last'=>$s->last];
}
$v=function($key,$default='') use ($edit){
    if(cw_error('survey_save'))return cw_old($key,$default);
    return $edit?(string)cw_meta($edit,$key):$default;
};

if(($creating && $manage && !$full) || ($edit && $manage)):
    $kind=$v('kind','nps');
    $question=$edit && !cw_error('survey_save')?(string)cw_meta($edit,'question'):cw_old('question','How likely are you to recommend '.cw_name($org).' to a friend?');
    $title=cw_error('survey_save')?cw_old('survey_title'):($edit?cw_name($edit->ID):'');
    $active=cw_error('survey_save')?cw_old('active'):($edit?(string)cw_meta($edit,'active'):'1');
    $url=$edit?cw_survey_url($edit):'';
?>
<a class="back" href="<?=esc_url(cw_app_url('surveys'))?>"><?=cwt_icon('arrow-left',17)?>All survey links</a>
<div class="survey-edit">
    <form method="post" class="card survey-form" data-survey-form data-reveal>
        <?php cwt_nonce('survey_save')?>
        <input type="hidden" name="survey_id" value="<?=$edit?(int)$edit->ID:0?>">
        <h2><?=$edit?'Edit survey link':'New survey link'?></h2>
        <?php cwt_error('survey_save')?>
        <label class="field"><span>Name <em>only your team sees this</em></span><input type="text" name="survey_title" required maxlength="80" value="<?=esc_attr($title)?>" placeholder="e.g. Receipt QR – Alder Street"></label>
        <fieldset class="kind-pick two">
            <legend>Scale</legend>
            <label><input type="radio" name="kind" value="nps" <?=checked($kind,'nps',false)?> data-preview-kind><span><?=cwt_icon('gauge',18)?><b>NPS</b><small>0 to 10, “would you recommend us?” Best for loyalty over time.</small></span></label>
            <label><input type="radio" name="kind" value="csat" <?=checked($kind,'csat',false)?> data-preview-kind><span><?=cwt_icon('smile',18)?><b>CSAT</b><small>1 to 5, “how satisfied were you?” Best right after a visit or order.</small></span></label>
        </fieldset>
        <label class="field"><span>Question</span><input type="text" name="question" required maxlength="200" value="<?=esc_attr($question)?>" data-preview="q" data-nps-q="<?=esc_attr('How likely are you to recommend '.cw_name($org).' to a friend?')?>" data-csat-q="<?=esc_attr('How satisfied were you with your visit today?')?>"></label>
        <label class="field"><span>Follow-up question</span><input type="text" name="followup" maxlength="200" value="<?=esc_attr($v('followup','What\'s the main reason for your score?'))?>" data-preview="f"></label>
        <label class="field"><span>Thank-you message</span><textarea name="thanks" rows="2" maxlength="400" data-preview="t"><?=esc_textarea($v('thanks','Thank you. Someone on our team reads every comment.'))?></textarea></label>
        <div class="field-row">
            <?php if($locs):?><label class="field"><span>Location</span><select name="location" data-preview="l"><option value="">Every location</option><?php foreach($locs as $l):?><option <?=selected($v('location'),$l,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label><?php endif?>
        </div>
        <label class="check"><input type="checkbox" name="ask_email" value="1" <?=checked($v('ask_email',$edit?'0':'1'),'1',false)?> data-preview-email><span>Ask for an email address, so you can reply</span></label>
        <label class="check switch-row"><input type="checkbox" name="active" value="1" <?=checked($active,'1',false)?>><span>Accept responses</span></label>
        <?php if($edit):?><label class="check"><input type="checkbox" name="regen" value="1"><span>Replace the link with a new one <em class="muted">(the old link stops working)</em></span></label><?php endif?>
        <div class="form-foot"><button class="btn primary" type="submit"><?=$edit?'Save survey':'Create link'?></button></div>
    </form>

    <div class="survey-aside">
        <div class="phone" aria-label="Preview" data-reveal style="--d:.08s">
            <div class="phone-screen" style="--brand:<?=esc_attr(cw_limit($org,'branding')?cw_oset($org,'color','#0F6E6A'):'#0F6E6A')?>">
                <p class="pv-org"><?=esc_html(cw_name($org))?><span data-pv="l"><?=$v('location')?' · '.esc_html($v('location')):''?></span></p>
                <p class="pv-q" data-pv="q"><?=esc_html($question)?></p>
                <div class="pv-scale" data-pv-scale="nps" <?=$kind!=='nps'?'hidden':''?>><?php for($i=0;$i<=10;$i++):?><i class="<?=$i<=6?'n-d':($i<=8?'n-p':'n-r')?>"><?=$i?></i><?php endfor?></div>
                <div class="pv-scale faces" data-pv-scale="csat" <?=$kind!=='csat'?'hidden':''?>><?php for($i=1;$i<=5;$i++):?><i class="c-<?=$i?>"><?=cwt_icon($i<=2?'frown':($i===3?'meh':'smile'),16)?></i><?php endfor?></div>
                <p class="pv-f" data-pv="f"><?=esc_html($v('followup','What\'s the main reason for your score?'))?></p>
                <i class="pv-box"></i>
                <i class="pv-box short" data-pv-email <?=$v('ask_email',$edit?'0':'1')==='1'?'':'hidden'?>></i>
                <i class="pv-btn"></i>
                <?php if(!cw_limit($org,'branding')):?><p class="pv-foot">Feedback by Chimewell</p><?php endif?>
            </div>
        </div>

        <?php if($edit): $st=$stats[$edit->ID]??null;?>
        <section class="card share-card" data-reveal style="--d:.12s">
            <h2><?=cwt_icon('share-2',19)?>Share it</h2>
            <div class="copy-row"><input type="text" readonly value="<?=esc_attr($url)?>" id="sv-url" aria-label="Survey link"><button class="btn ghost small" type="button" data-copy="#sv-url"><?=cwt_icon('copy',15)?><span>Copy</span></button></div>
            <p class="share-links"><a href="<?=esc_url($url)?>" target="_blank" rel="noopener"><?=cwt_icon('external-link',15)?>Open it</a></p>
            <?php if(cw_meta($edit,'kind')==='nps'):
                $btn='';
                for($i=0;$i<=10;$i++){$c=$i<=6?'#E0546B':($i<=8?'#F2A93B':'#2F9E6B');$btn.='<a href="'.esc_url(cw_survey_url($edit,['score'=>$i])).'" style="display:inline-block;width:26px;padding:6px 0;margin:0 2px;border-radius:6px;background:'.$c.';color:#fff;font:600 13px Arial,sans-serif;text-align:center;text-decoration:none">'.$i.'</a>';}
                $snippet='<p style="font:14px Arial,sans-serif;color:#14212B">'.esc_html((string)cw_meta($edit,'question')).'</p><p>'.$btn.'</p>';?>
            <h3>Buttons for emails and receipts</h3>
            <p class="small muted">Each number opens the survey with that score picked, so customers answer in one tap.</p>
            <div class="email-preview"><?=wp_kses_post($snippet)?></div>
            <textarea readonly rows="3" id="sv-html" class="code" aria-label="Email HTML"><?=esc_textarea($snippet)?></textarea>
            <button class="btn ghost small" type="button" data-copy="#sv-html"><?=cwt_icon('code',15)?><span>Copy HTML</span></button>
            <?php endif?>
            <dl class="mini-stats">
                <div><dt>Responses</dt><dd><?=number_format($st['n']??0)?></dd></div>
                <div><dt>Last 30 days</dt><dd><?=number_format($st['recent']??0)?></dd></div>
                <div><dt><?=cw_meta($edit,'kind')==='nps'?'NPS':'CSAT'?> (30 d)</dt><dd><?php $val=cw_meta($edit,'kind')==='nps'?($st['nps']??null):($st['csat']??null); echo $val===null?'–':esc_html($val.(cw_meta($edit,'kind')==='csat'?'%':''));?></dd></div>
            </dl>
        </section>
        <form method="post" class="danger-zone" data-confirm="Delete this survey? Its link stops working. Feedback it collected stays.">
            <?php cwt_nonce('survey_delete')?>
            <input type="hidden" name="survey_id" value="<?=(int)$edit->ID?>">
            <button class="link-btn danger" type="submit"><?=cwt_icon('trash-2',15)?>Delete survey</button>
        </form>
        <?php endif?>
    </div>
</div>
<?php return; endif;?>

<div class="screen-head">
    <p class="muted">Each link is a short survey that opens on any phone. Put it on receipts, in follow-up texts or behind a QR code at the counter.</p>
    <?php if($manage):?>
        <?php if($full):?><a class="btn ghost" href="<?=esc_url(cw_app_url('billing'))?>"><?=cwt_icon('lock',16)?>Starter includes <?=$max?> link. Upgrade for more</a>
        <?php else:?><a class="btn primary" href="<?=esc_url(cw_app_url('surveys',0,['new'=>1]))?>"><?=cwt_icon('plus',18)?>New survey link</a><?php endif?>
    <?php endif?>
</div>
<?php cwt_error('survey_delete')?>
<?php if($surveys):?>
<div class="survey-grid">
    <?php foreach($surveys as $i=>$s): $st=$stats[$s->ID]??null; $k=(string)cw_meta($s,'kind'); $on=(bool)cw_meta($s,'active'); $val=$k==='nps'?($st['nps']??null):($st['csat']??null);?>
    <article class="card survey-card<?=$on?'':' paused'?>" data-reveal style="--d:<?=min($i,8)*.05?>s">
        <header>
            <span class="kind-tag k-<?=esc_attr($k)?>"><?=$k==='nps'?'NPS':'CSAT'?></span>
            <span class="live-dot<?=$on?' on':''?>"><?=$on?'Live':'Paused'?></span>
        </header>
        <h2><?=esc_html(cw_name($s->ID))?></h2>
        <p class="muted small"><?=esc_html((string)cw_meta($s,'question'))?></p>
        <?php if(cw_meta($s,'location')):?><p class="small"><?=cwt_icon('map-pin',13)?><?=esc_html((string)cw_meta($s,'location'))?></p><?php endif?>
        <dl class="mini-stats">
            <div><dt>Last 30 days</dt><dd><?=number_format($st['recent']??0)?></dd></div>
            <div><dt><?=$k==='nps'?'NPS':'CSAT'?></dt><dd class="<?=$val===null?'':($k==='nps'?($val>=30?'good':($val<0?'bad':'')):($val>=80?'good':($val<60?'bad':'')))?>"><?=$val===null?'–':esc_html($val.($k==='csat'?'%':''))?></dd></div>
            <div><dt>Last response</dt><dd><?=!empty($st['last'])?esc_html(cw_ago($st['last'])):'–'?></dd></div>
        </dl>
        <footer>
            <input type="text" readonly value="<?=esc_attr(cw_survey_url($s))?>" id="sv-<?=$s->ID?>" class="sr-input" aria-label="Survey link" tabindex="-1">
            <button class="btn ghost small" type="button" data-copy="#sv-<?=$s->ID?>"><?=cwt_icon('copy',15)?><span>Copy link</span></button>
            <a class="btn ghost small" href="<?=esc_url(cw_survey_url($s))?>" target="_blank" rel="noopener"><?=cwt_icon('external-link',15)?>Open</a>
            <?php if($manage):?><a class="btn ghost small" href="<?=esc_url(cw_app_url('surveys',0,['edit'=>$s->ID]))?>"><?=cwt_icon('pencil',15)?>Edit</a><?php endif?>
        </footer>
    </article>
    <?php endforeach?>
</div>
<?php else:?>
<div class="empty-state big card">
    <?=cwt_icon('link',34)?>
    <h2>No survey links yet</h2>
    <p>Create one in under a minute. Customers tap a score, add a comment if they like, and it lands on your dashboard already tagged.</p>
    <?php if($manage):?><p class="actions"><a class="btn primary" href="<?=esc_url(cw_app_url('surveys',0,['new'=>1]))?>">Create your first link</a></p><?php else:?><p class="muted">Ask an owner, admin or analyst to create one.</p><?php endif?>
</div>
<?php endif?>
