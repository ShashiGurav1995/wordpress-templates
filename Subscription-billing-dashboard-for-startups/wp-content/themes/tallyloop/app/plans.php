<?php defined('ABSPATH') || exit;
$plans=tl_posts('plan',$org,['orderby'=>'title','order'=>'ASC']);
$edit=tl_can('catalog.edit');
$open=tl_query('open');
$sel=$open && $open!=='new'?tl_get('plan',(int)$open):null;
$show=$edit && ($open==='new' || $sel || tl_error('plan_save'));
$use=[];
foreach(tl_posts('sub',$org,['meta_query'=>[['key'=>'_tl_status','value'=>TL_LIVE,'compare'=>'IN']]]) as $s){
    $p=(int)tl_meta($s,'plan');
    $use[$p]['n']=($use[$p]['n']??0)+1;
    $use[$p]['mrr']=($use[$p]['mrr']??0)+(float)tl_meta($s,'mrr');
}
$max=tl_limit($org,'plans');
$active_n=count(array_filter($plans,fn($p)=>tl_meta($p,'active')));
?>
<div class="list-head">
    <p class="muted">The plans you sell. Changing a price affects new subscriptions and changes; existing subscriptions keep the price they started on.<?=$max?' '.$active_n.' of '.$max.' active plans on Seed.':''?></p>
    <?php if($edit):?><a class="btn primary" href="<?=esc_url(tl_app_url('plans',0,['open'=>'new']))?>"><?=tlt_icon('plus',17)?>New plan</a><?php endif?>
</div>
<?php tlt_error('plan_delete')?>
<div class="split<?=$show?' has-side':''?>">
    <div class="plan-grid">
    <?php foreach($plans as $p): $u=$use[$p->ID]??['n'=>0,'mrr'=>0];?>
        <article class="pcard<?=tl_meta($p,'active')?'':' archived'?>">
            <header><h3><?=esc_html($p->post_title)?></h3><?=tl_meta($p,'active')?'':'<span class="pill s-paused">Archived</span>'?></header>
            <p class="pc-price"><b class="mono"><?=esc_html(tl_money(tl_meta($p,'price')))?></b> / <?=tl_meta($p,'interval')==='year'?'year':'month'?></p>
            <p class="pc-desc"><?=esc_html(tl_meta($p,'desc'))?></p>
            <dl class="pc-stats"><div><dt>Live</dt><dd><?=(int)$u['n']?></dd></div><div><dt>MRR</dt><dd class="mono"><?=esc_html(tl_money($u['mrr'],false))?></dd></div><div><dt>Trial</dt><dd><?=(int)tl_meta($p,'trial_days')?(int)tl_meta($p,'trial_days').' days':'None'?></dd></div></dl>
            <?php if($edit):?><a class="btn ghost small" href="<?=esc_url(tl_app_url('plans',0,['open'=>$p->ID]))?>"><?=tlt_icon('pencil',15)?>Edit</a><?php endif?>
        </article>
    <?php endforeach; if(!$plans):?><div class="empty-state"><?=tlt_icon('tag',28)?><p>No plans yet. Add what you sell, with its price and billing period.</p></div><?php endif?>
    </div>
    <?php if($show):?>
    <aside class="panel side-panel">
        <a class="icon-btn close-side" href="<?=esc_url(tl_app_url('plans'))?>" title="Close"><?=tlt_icon('x',18)?><span class="sr">Close</span></a>
        <h2><?=$sel?'Edit '.esc_html($sel->post_title):'New plan'?></h2>
        <form method="post" class="stack">
            <?php tlt_nonce('plan_save'); tlt_error('plan_save')?>
            <?php if($sel):?><input type="hidden" name="plan_id" value="<?=(int)$sel->ID?>"><?php endif?>
            <label class="field"><span>Plan name</span><input name="plan_label" required maxlength="60" value="<?=esc_attr(tl_old('plan_label',$sel?$sel->post_title:''))?>"></label>
            <div class="field-row">
                <label class="field"><span>Price</span><span class="affix"><i>$</i><input type="number" name="price" min="0.01" step="0.01" required value="<?=esc_attr(tl_old('price',$sel?tl_meta($sel,'price'):''))?>"></span></label>
                <label class="field"><span>Billed</span><select name="interval"><?php foreach(TL_INTERVALS as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(tl_old('interval',$sel?tl_meta($sel,'interval'):'month'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            </div>
            <label class="field"><span>Free trial <em>Days, 0 for none</em></span><input type="number" name="trial_days" min="0" max="90" value="<?=esc_attr(tl_old('trial_days',$sel?tl_meta($sel,'trial_days'):14))?>"></label>
            <label class="field"><span>Short description</span><input name="plan_desc" maxlength="140" value="<?=esc_attr(tl_old('plan_desc',$sel?tl_meta($sel,'desc'):''))?>"></label>
            <label class="check"><input type="hidden" name="plan_active" value="0"><input type="checkbox" name="plan_active" value="1" <?=checked(tl_old('plan_active',$sel?(tl_meta($sel,'active')?'1':'0'):'1'),'1',false)?>> Available for new subscriptions</label>
            <button class="btn primary block" type="submit">Save plan</button>
        </form>
        <?php if($sel):?>
        <form method="post" data-confirm="<?=!empty($use[$sel->ID]['n'])?'This plan has subscriptions, so it will be archived instead.':'Delete this plan?'?>"><?php tlt_nonce('plan_delete')?><input type="hidden" name="plan_id" value="<?=(int)$sel->ID?>"><button class="link-btn danger" type="submit"><?=tlt_icon('trash-2',15)?>Delete plan</button></form>
        <?php endif?>
    </aside>
    <?php endif?>
</div>
