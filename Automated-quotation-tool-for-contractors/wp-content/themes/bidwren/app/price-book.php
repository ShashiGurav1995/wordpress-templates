<?php defined('ABSPATH') || exit;
$tab=bw_query('tab')==='templates'?'templates':'items';
$edit=bw_can('pricebook.edit');
$items=bw_posts('item',$org,['orderby'=>'title','order'=>'ASC']);
$tpls=bw_posts('tpl',$org,['orderby'=>'title','order'=>'ASC']);
$names=[];
foreach($items as $it)$names[$it->ID]=$it->post_title;
?>
<nav class="seg" aria-label="Price book sections">
    <a href="<?=esc_url(bw_app_url('price-book'))?>" <?=$tab==='items'?'aria-current="page"':''?>>Items <span><?=count($items)?></span></a>
    <a href="<?=esc_url(bw_app_url('price-book',0,['tab'=>'templates']))?>" <?=$tab==='templates'?'aria-current="page"':''?>>Job templates <span><?=count($tpls)?></span></a>
</nav>
<?php if(!$edit):?><p class="usage-line"><?=bwt_icon('lock',17)?>Only owners and admins can change rates and templates.</p><?php endif?>

<?php if($tab==='items'):?>
    <?php bwt_error('item_save'); bwt_error('item_delete')?>
    <div class="panel flush">
        <div class="pb-head pb-row" aria-hidden="true"><span>Item</span><span>Unit</span><span>Sell rate</span><span>Your cost</span><span>Type</span><span>Margin</span><span></span></div>
        <?php if($edit):?>
        <form method="post" class="pb-row pb-new">
            <?php bwt_nonce('item_save')?>
            <label><span class="sr">Item name</span><input name="item_label" placeholder="New item, e.g. Baseboard install" required value="<?=esc_attr(bw_error('item_save')&&!bw_post('item_id')?bw_old('item_label'):'')?>"></label>
            <label><span class="sr">Unit</span><select name="unit"><?php foreach(BW_UNITS as $u):?><option><?=esc_html($u)?></option><?php endforeach?></select></label>
            <label><span class="sr">Sell rate</span><input type="number" name="rate" min="0" step="0.01" placeholder="Rate" required></label>
            <label><span class="sr">Your cost</span><input type="number" name="cost" min="0" step="0.01" placeholder="Cost"></label>
            <label><span class="sr">Type</span><select name="kind"><?php foreach(BW_KINDS as $k=>$l):?><option value="<?=esc_attr($k)?>"><?=esc_html($l)?></option><?php endforeach?></select></label>
            <span></span>
            <button class="btn primary" type="submit"><?=bwt_icon('plus',17)?>Add</button>
        </form>
        <?php endif?>
        <?php foreach($items as $it):
            $rate=(float)bw_meta($it,'rate');$cost=(float)bw_meta($it,'cost');
            $m=$rate>0?round(($rate-$cost)/$rate*100):0;?>
        <form method="post" class="pb-row">
            <?php bwt_nonce('item_save')?>
            <input type="hidden" name="item_id" value="<?=$it->ID?>">
            <label><span class="sr">Item name</span><input name="item_label" value="<?=esc_attr($it->post_title)?>" <?=$edit?'':'readonly'?> required></label>
            <label><span class="sr">Unit</span><select name="unit" <?=$edit?'':'disabled'?>><?php foreach(BW_UNITS as $u):?><option <?=selected(bw_meta($it,'unit'),$u,false)?>><?=esc_html($u)?></option><?php endforeach?></select></label>
            <label><span class="sr">Sell rate</span><input type="number" name="rate" min="0" step="0.01" value="<?=esc_attr($rate)?>" <?=$edit?'':'readonly'?>></label>
            <label><span class="sr">Your cost</span><input type="number" name="cost" min="0" step="0.01" value="<?=esc_attr($cost)?>" <?=$edit?'':'readonly'?>></label>
            <label><span class="sr">Type</span><select name="kind" <?=$edit?'':'disabled'?>><?php foreach(BW_KINDS as $k=>$l):?><option value="<?=esc_attr($k)?>" <?=selected(bw_meta($it,'kind'),$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
            <span class="pb-margin <?=$m<20?'low':''?>"><?=$edit?(int)$m.'%':''?></span>
            <?php if($edit):?>
            <span class="pb-actions">
                <button class="icon-btn" type="submit" title="Save <?=esc_attr($it->post_title)?>"><?=bwt_icon('check',18)?><span class="sr">Save</span></button>
                <button class="icon-btn danger" type="submit" name="bw_action" value="item_delete" formnovalidate data-confirm-btn="Delete <?=esc_attr($it->post_title)?>? Templates that use it lose that line." title="Delete"><?=bwt_icon('trash-2',18)?><span class="sr">Delete</span></button>
            </span>
            <?php else:?><span></span><?php endif?>
        </form>
        <?php endforeach?>
    </div>
    <p class="fine">Quotes keep their own copy of every line, so changing a rate here only affects quotes you build from now on.</p>

<?php else:
    $open=bw_query('tpl');
    $cur=$open && $open!=='new'?bw_get('tpl',(int)$open):null;
    if($edit && ($open==='new' || $cur)):
        $rows=$cur?(array)bw_meta($cur,'lines'):[];
        if(isset($GLOBALS['bw_form'])){
            $rows=[];
            foreach(bw_post_list('tpl_item') as $i=>$iid)$rows[]=['item'=>(int)$iid,'factor'=>(float)(bw_post_list('tpl_factor')[$i]??1),'fixed'=>(bw_post_list('tpl_fixed')[$i]??'')==='1'];
        }
        $rows=array_merge($rows,[['item'=>0,'factor'=>1,'fixed'=>false]]);?>
    <form method="post" class="panel tpl-edit" data-tpl-editor>
        <?php bwt_nonce('tpl_save'); bwt_error('tpl_save')?>
        <input type="hidden" name="tpl_id" value="<?=(int)($cur->ID??0)?>">
        <div class="field-row">
            <label class="field"><span>Template name</span><input name="tpl_label" required value="<?=esc_attr(bw_old('tpl_label',$cur->post_title??''))?>" placeholder="Bathroom tile floor"></label>
            <label class="field"><span>What you measure</span><input name="measure_label" required value="<?=esc_attr(bw_old('measure_label',$cur?bw_meta($cur,'measure'):''))?>" placeholder="Floor area"></label>
            <label class="field"><span>Unit</span><select name="unit"><?php foreach(BW_UNITS as $u):?><option <?=selected(bw_old('unit',$cur?bw_meta($cur,'unit'):'sq ft'),$u,false)?>><?=esc_html($u)?></option><?php endforeach?></select></label>
            <label class="field"><span>Typical size</span><input type="number" name="typical" min="0" step="any" value="<?=esc_attr(bw_old('typical',$cur?bw_meta($cur,'typical'):''))?>"></label>
        </div>
        <h2>Lines</h2>
        <p class="fine">For each item, say how much is used per unit measured, or tick "Once per job" for things like permits.</p>
        <div class="tpl-lines" data-tpl-lines>
            <?php foreach($rows as $r):?>
            <div class="tpl-line" data-tpl-line>
                <label class="field"><span class="sr">Item</span><select name="tpl_item[]"><option value="">Choose an item</option><?php foreach($items as $it):?><option value="<?=$it->ID?>" <?=selected((int)$r['item'],$it->ID,false)?>><?=esc_html($it->post_title.' ('.bw_meta($it,'unit').')')?></option><?php endforeach?></select></label>
                <label class="field"><span class="sr">Quantity</span><input type="number" name="tpl_factor[]" min="0" step="any" value="<?=esc_attr($r['factor'])?>"></label>
                <label class="check"><input type="hidden" name="tpl_fixed[]" value="<?=!empty($r['fixed'])?'1':'0'?>" data-fixed-val><input type="checkbox" <?=!empty($r['fixed'])?'checked':''?> data-fixed> Once per job</label>
                <button type="button" class="icon-btn" data-tpl-remove title="Remove"><?=bwt_icon('x',17)?><span class="sr">Remove line</span></button>
            </div>
            <?php endforeach?>
        </div>
        <button type="button" class="btn ghost" data-tpl-add><?=bwt_icon('plus',17)?>Add a line</button>
        <div class="ed-actions row">
            <button class="btn primary" type="submit">Save template</button>
            <a class="btn link" href="<?=esc_url(bw_app_url('price-book',0,['tab'=>'templates']))?>">Cancel</a>
        </div>
    </form>
    <?php else:?>
    <?php bwt_error('tpl_delete')?>
    <div class="tpl-grid">
        <?php foreach($tpls as $t):?>
        <article class="panel tpl-card">
            <h2><?=esc_html($t->post_title)?></h2>
            <p class="muted">Measured in <?=esc_html(strtolower(bw_meta($t,'measure')).', '.bw_meta($t,'unit'))?>. Typical job <?=esc_html(number_format((float)bw_meta($t,'typical')).' '.bw_meta($t,'unit'))?>.</p>
            <ul class="tpl-rows">
                <?php foreach((array)bw_meta($t,'lines') as $r):?>
                <li><span><?=esc_html($names[$r['item']]??'Deleted item')?></span><b><?=!empty($r['fixed'])?esc_html($r['factor'].' per job'):esc_html($r['factor'].' per '.bw_meta($t,'unit'))?></b></li>
                <?php endforeach?>
            </ul>
            <p class="tpl-total">Typical total <b><?=esc_html(bw_money(array_sum(array_map(fn($l)=>round($l['qty']*$l['rate'],2),bw_template_lines($t,(float)bw_meta($t,'typical')))),false))?></b> before tax</p>
            <?php if($edit):?>
            <div class="tpl-actions">
                <a class="btn ghost" href="<?=esc_url(bw_app_url('price-book',0,['tab'=>'templates','tpl'=>$t->ID]))?>"><?=bwt_icon('pencil',16)?>Edit</a>
                <form method="post" data-confirm="Delete the <?=esc_attr($t->post_title)?> template? Quotes made from it keep their lines."><?php bwt_nonce('tpl_delete')?><input type="hidden" name="tpl_id" value="<?=$t->ID?>"><button class="btn link danger" type="submit">Delete</button></form>
            </div>
            <?php endif?>
        </article>
        <?php endforeach?>
        <?php if($edit):
            $cap=bw_limit($org,'templates');?>
        <a class="panel tpl-card add" href="<?=esc_url(bw_app_url('price-book',0,['tab'=>'templates','tpl'=>'new']))?>">
            <?=bwt_icon('plus',26)?><b>New job template</b>
            <span><?=$cap?esc_html(count($tpls).' of '.$cap.' on Starter'):'Unlimited on your plan'?></span>
        </a>
        <?php endif?>
    </div>
    <?php endif?>
<?php endif?>
