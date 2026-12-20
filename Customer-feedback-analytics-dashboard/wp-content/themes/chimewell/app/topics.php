<?php defined('ABSPATH') || exit;
$manage=cw_can('topics.manage');
$topics=cw_topics($org);
$range=in_array(cw_query('range'),['7','30','90','365'],true)?cw_query('range'):'30';
[$from,$to]=cw_range($range);
$stats=[];foreach(cw_topic_stats($org,$from,$to) as $s)$stats[$s['key']]=$s;
$top=max([1,...array_values(array_map(fn($s)=>$s['n'],$stats))]);
$ek=cw_query('edit');
$editing=$manage && ($ek==='new' || isset($topics[$ek]) || cw_error('topic_save'));
if(cw_error('topic_save'))$ek=cw_post('topic_key')?:'new';
$cur=$topics[$ek]??['name'=>'','color'=>CW_TOPIC_COLORS[count($topics)%count(CW_TOPIC_COLORS)],'words'=>[]];
global $wpdb;
$untagged=(int)$wpdb->get_var('SELECT COUNT(*) FROM '.cw_table().' WHERE '.cw_feedback_where($org,['from'=>$from,'to'=>$to])." AND topics='' AND comment<>''");
?>
<div class="screen-head">
    <p class="muted">A topic is a list of keywords. Every comment that uses one gets the topic, so you can count and chart what customers talk about. A <code>*</code> at the end matches any ending: <code>wait*</code> finds wait, waited and waiting.</p>
    <div class="head-actions">
        <div class="seg small" role="group" aria-label="Range"><?php foreach(['7'=>'7 days','30'=>'30 days','90'=>'90 days','365'=>'Year'] as $k=>$l):?><a href="<?=esc_url(cw_app_url('topics',0,['range'=>$k]))?>" <?=$range===$k?'aria-current="true"':''?>><?=$l?></a><?php endforeach?></div>
        <?php if($manage):?><a class="btn primary" href="<?=esc_url(cw_app_url('topics',0,['edit'=>'new','range'=>$range]))?>"><?=cwt_icon('plus',18)?>New topic</a><?php endif?>
    </div>
</div>

<?php if($editing):?>
<form method="post" class="card topic-form" data-reveal>
    <?php cwt_nonce('topic_save')?>
    <input type="hidden" name="topic_key" value="<?=esc_attr($ek==='new'?'':$ek)?>">
    <h2><?=$ek==='new'?'New topic':'Edit “'.esc_html($cur['name']).'”'?></h2>
    <?php cwt_error('topic_save')?>
    <div class="field-row">
        <label class="field grow"><span>Name</span><input type="text" name="topic_name" required maxlength="40" value="<?=esc_attr(cw_error('topic_save')?cw_old('topic_name'):$cur['name'])?>" placeholder="e.g. Parking"></label>
        <fieldset class="color-pick">
            <legend>Color</legend>
            <?php $col=cw_error('topic_save')?cw_old('color'):$cur['color']; foreach(CW_TOPIC_COLORS as $c):?><label style="--c:<?=$c?>"><input type="radio" name="color" value="<?=$c?>" <?=checked(strtolower($col),strtolower($c),false)?>><span class="sr"><?=$c?></span></label><?php endforeach?>
        </fieldset>
    </div>
    <label class="field"><span>Keywords <em>separated by commas or new lines</em></span><textarea name="words" rows="3" required data-words><?=esc_textarea(cw_error('topic_save')?cw_old_text('words'):implode(', ',$cur['words']))?></textarea></label>
    <p class="small muted">Saving re-tags every comment, except ones someone corrected by hand.</p>
    <div class="form-foot">
        <a class="btn ghost" href="<?=esc_url(cw_app_url('topics',0,['range'=>$range]))?>">Cancel</a>
        <button class="btn primary" type="submit">Save topic</button>
    </div>
</form>
<?php if($ek!=='new' && isset($topics[$ek])):?>
<form method="post" class="danger-zone" data-confirm="Delete the topic “<?=esc_attr($cur['name'])?>”? Comments lose this tag, and alert rules watching it are removed.">
    <?php cwt_nonce('topic_delete')?><input type="hidden" name="topic_key" value="<?=esc_attr($ek)?>">
    <button class="link-btn danger" type="submit"><?=cwt_icon('trash-2',15)?>Delete this topic</button>
</form>
<?php endif?>
<?php endif?>
<?php cwt_error('topic_delete')?>

<div class="card topic-table" data-reveal>
    <div class="tt-row tt-head"><span>Topic</span><span>Mentions</span><span class="hide-s">Change</span><span>Negative</span><span class="hide-m">NPS</span><span class="hide-m">Keywords</span><span></span></div>
    <?php $i=0; foreach($topics as $k=>$t): $s=$stats[$k]??['n'=>0,'delta'=>0,'neg_pct'=>0,'nps'=>null,'prev'=>0];?>
    <div class="tt-row" style="--i:<?=$i++?>">
        <a class="tt-name" href="<?=esc_url(cw_app_url('feedback',0,['topic'=>$k,'from'=>$from]))?>"><span class="dot" style="--c:<?=esc_attr($t['color'])?>"></span><?=esc_html($t['name'])?></a>
        <span class="tt-n"><b><?=number_format($s['n'])?></b><i class="tbar" style="--w:<?=round($s['n']/$top*100)?>%;--c:<?=esc_attr($t['color'])?>"></i></span>
        <span class="hide-s"><?=$s['n']||$s['prev']?cwt_delta($s['delta'],'%',true):'<span class="muted">–</span>'?></span>
        <span class="tt-neg <?=$s['neg_pct']>=50?'bad':($s['neg_pct']<=20 && $s['n']?'good':'')?>"><?=$s['n']?$s['neg_pct'].'%':'–'?></span>
        <span class="hide-m"><?=$s['nps']===null?'–':esc_html($s['nps'])?></span>
        <span class="hide-m tt-words"><?=esc_html(implode(', ',array_slice($t['words'],0,6)).(count($t['words'])>6?' +'.(count($t['words'])-6):''))?></span>
        <span><?php if($manage):?><a class="icon-btn" href="<?=esc_url(cw_app_url('topics',0,['edit'=>$k,'range'=>$range]))?>" title="Edit"><?=cwt_icon('pencil',16)?><span class="sr">Edit <?=esc_html($t['name'])?></span></a><?php endif?></span>
    </div>
    <?php endforeach?>
    <?php if(!$topics):?><p class="empty-state">No topics yet.<?=$manage?' Add one to start sorting comments.':''?></p><?php endif?>
</div>
<?php if($untagged>0):?>
<p class="hint-line"><?=cwt_icon('info',15)?><span><b><?=number_format($untagged)?></b> <?=$untagged===1?'comment':'comments'?> in this range matched no topic. <a href="<?=esc_url(cw_app_url('feedback',0,['from'=>$from]))?>">Read a few</a> and add the words they use.</span></p>
<?php endif?>
