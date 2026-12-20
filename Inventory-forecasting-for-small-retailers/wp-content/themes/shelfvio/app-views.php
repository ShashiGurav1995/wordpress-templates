<?php
defined('ABSPATH') || exit;

function svt_tag($status){
    [$label,$tone]=SVP_STATUS[$status]??[ucfirst($status),'muted'];
    return '<span class="tag '.$tone.'">'.esc_html($label).'</span>';
}
function svt_otag($status){
    $tone=['draft'=>'muted','approved'=>'warn','sent'=>'info','received'=>'good','cancelled'=>'muted'][$status]??'muted';
    return '<span class="tag '.$tone.'">'.esc_html(SVP_ORDER_STATUS[$status]??$status).'</span>';
}
function svt_cover($f){
    if($f['status']==='new')return '—';
    if(!is_finite($f['cover']))return 'No recent sales';
    return svp_num(floor($f['cover'])).' days';
}
function svt_spark($vals){
    $vals=array_values(array_slice($vals,-12));
    if(count($vals)<2)return '';
    $max=max(1,max($vals));$n=count($vals);
    $pts=implode(' ',array_map(fn($v,$i)=>round($i*(80/($n-1)),1).','.round(26-$v/$max*22,1),$vals,array_keys($vals)));
    return '<svg class="spark" width="80" height="28" viewBox="0 0 80 28" aria-hidden="true"><polyline points="'.$pts.'"/></svg>';
}
function svt_head($title,$sub='',$actions=''){ ?>
<div class="view-head"><div><h1><?=esc_html($title)?></h1><?php if($sub):?><p class="muted"><?=$sub?></p><?php endif?></div><?php if($actions):?><div class="view-actions"><?=$actions?></div><?php endif?></div>
<?php }
function svt_meter($label,$used,$limit){
    $pct=$limit?min(100,round($used/$limit*100)):8; ?>
<div class="meter<?=$limit && $pct>=90?' full':''?>"><div class="meter-top"><span><?=esc_html($label)?></span><b><?=svp_num($used)?><?=$limit?' / '.svp_num($limit):' · no limit'?></b></div><span class="meter-bar"><i style="--w:<?=$pct?>%"></i></span></div>
<?php }
function svt_name($uid){ $u=get_userdata($uid); return $u?$u->display_name:'Someone'; }

/* ---------- Dashboard ---------- */
function svt_view_dashboard($ws){
    $board=svp_board($ws);
    if(!$board){svt_onboarding($ws);return;}
    $risk=array_filter($board,fn($r)=>in_array($r['f']['status'],['out','risk'],true));
    $reorder=array_filter($board,fn($r)=>$r['f']['suggest']>0);
    uasort($reorder,fn($a,$b)=>($a['f']['cover']<=>$b['f']['cover']));
    $value=array_sum(array_map(fn($r)=>$r['f']['suggest']*(float)svp_meta($r['p'],'cost'),$reorder));
    $stock=array_sum(array_map(fn($r)=>$r['f']['value'],$board));
    $acc=array_filter(array_map(fn($r)=>$r['f']['accuracy'],$board),fn($a)=>$a!==null);
    $totals=svp_totals($ws);
    $alerts=array_slice(svp_alerts($ws),0,5);
    $log=array_slice((array)svp_meta($ws,'log'),0,7);
    $hour=(int)wp_date('G');
    $hello=$hour<12?'Good morning':($hour<18?'Good afternoon':'Good evening');
    $first=svp_ctx('demo')?'Maya':strtok(wp_get_current_user()->display_name,' ');
    svt_head($hello.', '.$first,'Week of '.esc_html(wp_date('F j',strtotime(svp_week_start().' 12:00'))).' · '.count($board).' products forecast',
        svp_can('draft') && $reorder?'<a class="btn" href="'.esc_url(svp_app_url('reorder')).'">'.svt_icon('package-plus',17).'Review '.count($reorder).' reorders</a>':'');
    ?>
<div class="kpi-grid">
    <div class="kpi-card reveal" style="--d:0"><span class="ic orange"><?=svt_icon('alert',20)?></span><p>At risk of stockout</p><b data-count="<?=count($risk)?>">0</b><small><?=count(array_filter($board,fn($r)=>$r['f']['status']==='out'))?> already out</small></div>
    <div class="kpi-card reveal" style="--d:1"><span class="ic violet"><?=svt_icon('package-plus',20)?></span><p>Suggested reorder value</p><b data-count="<?=round($value)?>" data-prefix="$">$0</b><small><?=count($reorder)?> products</small></div>
    <div class="kpi-card reveal" style="--d:2"><span class="ic mint"><?=svt_icon('boxes',20)?></span><p>Stock on hand at cost</p><b data-count="<?=round($stock)?>" data-prefix="$">$0</b><small><?=svp_num(array_sum(array_map(fn($r)=>$r['f']['on_hand'],$board)))?> units</small></div>
    <div class="kpi-card reveal" style="--d:3"><span class="ic blue"><?=svt_icon('badge-check',20)?></span><p>Forecast accuracy</p><b data-count="<?=$acc?round(array_sum($acc)/count($acc)):0?>" data-suffix="%">0%</b><small>Last 8 weeks, one week ahead</small></div>
</div>
<div class="dash-grid">
    <section class="panel chart-panel reveal">
        <div class="panel-head"><h2>Units sold per week, all products</h2><span class="legend"><i class="lh"></i>Sold<i class="lf"></i>Forecast<i class="lb"></i>Likely range</span></div>
        <?=svt_chart($totals['history'],$totals['fc'],$totals['band'],['w'=>720,'h'=>260])?>
    </section>
    <section class="panel reveal" style="--d:1">
        <div class="panel-head"><h2>Needs attention</h2><a class="text-link small" href="<?=esc_url(svp_app_url('alerts'))?>">All alerts</a></div>
        <?php if($alerts):?><ul class="alert-list"><?php foreach($alerts as $i=>$a):?>
            <li class="alert-row <?=esc_attr(['out'=>'danger','risk'=>'danger','reorder'=>'warn','over'=>'info','count'=>'muted','late'=>'muted'][$a['type']])?>" style="--d:<?=$i?>"><i></i><span><a href="<?=esc_url(svp_app_url($a['type']==='late'?'order':'product',['item'=>$a['id']]))?>"><b><?=esc_html($a['title'])?></b></a><small><?=esc_html($a['text'])?></small></span></li>
        <?php endforeach?></ul>
        <?php else:?><p class="empty-mini"><?=svt_icon('check-circle',22)?>Nothing needs attention. Nice.</p><?php endif?>
    </section>
    <section class="panel reveal" style="--d:2">
        <div class="panel-head"><h2>Reorder next</h2><a class="text-link small" href="<?=esc_url(svp_app_url('reorder'))?>">Reorder list</a></div>
        <?php if($reorder):?><table class="table compact"><thead><tr><th>Product</th><th>Cover</th><th class="num">Order</th></tr></thead><tbody>
        <?php foreach(array_slice($reorder,0,6,true) as $id=>$r):?>
            <tr><td><a href="<?=esc_url(svp_app_url('product',['item'=>$id]))?>"><?=esc_html($r['p']->post_title)?></a></td><td><?=svt_tag($r['f']['status'])?></td><td class="num"><b><?=svp_num($r['f']['suggest'])?></b></td></tr>
        <?php endforeach?></tbody></table>
        <?php else:?><p class="empty-mini"><?=svt_icon('check-circle',22)?>No reorders suggested this week.</p><?php endif?>
    </section>
    <section class="panel reveal" style="--d:3">
        <div class="panel-head"><h2>Team activity</h2></div>
        <ol class="feed"><?php foreach($log as [$t,$uid,$text]):?><li><?=svt_avatar(svt_name($uid),28)?><span><b><?=esc_html(svt_name($uid))?></b> <?=esc_html(preg_match("/^[A-Z][a-z]/",$text)?lcfirst($text):$text)?><small><?=esc_html(human_time_diff($t))?> ago</small></span></li><?php endforeach?></ol>
    </section>
</div>
<?php }
function svt_onboarding($ws){ ?>
<div class="onboard reveal">
    <span class="ic violet big"><?=svt_icon('sparkles',30)?></span>
    <h1>Let's forecast your first products</h1>
    <p class="muted">Shelfvio needs products with a few weeks of sales. Choose how to start. You can change everything later.</p>
    <?php if(svp_can('products')):?>
    <div class="onboard-grid">
        <a class="card tilt" href="<?=esc_url(svp_app_url('import'))?>"><span class="ic mint"><?=svt_icon('upload',22)?></span><h3>Paste a CSV</h3><p>From your POS or spreadsheet: SKU, name, stock, lead time, cost, supplier and weekly sales.</p></a>
        <a class="card tilt" href="<?=esc_url(svp_app_url('new'))?>"><span class="ic violet"><?=svt_icon('plus',22)?></span><h3>Add a product</h3><p>Type in one product and its recent weekly sales by hand.</p></a>
        <form method="post" class="card tilt as-card"><?php svt_nonce('examples')?><span class="ic orange"><?=svt_icon('package',22)?></span><h3>Try example products</h3><p>Twelve products with six months of sales. Delete them when you are ready.</p><button class="btn small">Add examples</button></form>
    </div>
    <?php else:?><p>Ask a manager or the owner to add products.</p><?php endif?>
</div>
<?php }

/* ---------- Products ---------- */
function svt_view_products($ws){
    $board=svp_board($ws);
    $q=mb_strtolower(svp_query('q'));
    $st=svp_query('status');
    $counts=array_count_values(array_map(fn($r)=>$r['f']['status'],$board));
    $rows=array_filter($board,function($r)use($q,$st){
        if($st && $r['f']['status']!==$st)return false;
        return !$q || str_contains(mb_strtolower($r['p']->post_title.' '.svp_meta($r['p'],'sku').' '.svp_meta($r['p'],'supplier')),$q);
    });
    $order=array_flip(array_keys(SVP_STATUS));
    uasort($rows,fn($a,$b)=>$order[$a['f']['status']]<=>$order[$b['f']['status']] ?: $a['f']['cover']<=>$b['f']['cover']);
    $plan=svp_plan($ws);
    $acts=svp_can('products')?'<a class="btn ghost" href="'.esc_url(svp_app_url('import')).'">'.svt_icon('upload',17).'Import</a><a class="btn" href="'.esc_url(svp_app_url('new')).'">'.svt_icon('plus',17).'Add product</a>':'';
    svt_head('Products',svp_num(count($board)).' of '.svp_num($plan['skus']).' on your plan',$acts);
    ?>
<div class="chips" role="list">
    <a role="listitem" class="chip<?=!$st?' on':''?>" href="<?=esc_url(svp_app_url('products',['q'=>svp_query('q')]))?>">All <b><?=count($board)?></b></a>
    <?php foreach(SVP_STATUS as $k=>[$label]):if(empty($counts[$k]))continue;?>
    <a role="listitem" class="chip<?=$st===$k?' on':''?>" href="<?=esc_url(svp_app_url('products',['status'=>$k,'q'=>svp_query('q')]))?>"><?=esc_html($label)?> <b><?=(int)$counts[$k]?></b></a>
    <?php endforeach?>
</div>
<?php if(!$board){svt_onboarding($ws);return;}?>
<div class="panel flush">
<table class="table products-table"><thead><tr><th>Product</th><th>Status</th><th class="num">On hand</th><th class="num">Forecast / wk</th><th>Last 12 weeks</th><th class="num">Cover</th><th class="num">Suggest</th></tr></thead><tbody>
<?php foreach($rows as $id=>['p'=>$p,'f'=>$f]):?>
<tr><td><a class="row-link" href="<?=esc_url(svp_app_url('product',['item'=>$id]))?>"><b><?=esc_html($p->post_title)?></b><small><?=esc_html(svp_meta($p,'sku'))?> · <?=esc_html(svp_meta($p,'supplier'))?></small></a></td>
<td><?=svt_tag($f['status'])?></td><td class="num"><?=svp_num($f['on_hand'])?><?php if($f['on_order']):?><small>+<?=svp_num($f['on_order'])?> coming</small><?php endif?></td>
<td class="num"><?=$f['status']==='new'?'—':svp_num($f['weekly'],1)?></td><td><?=svt_spark($f['history'])?></td><td class="num"><?=esc_html(svt_cover($f))?></td>
<td class="num"><?=$f['suggest']?'<b>'.svp_num($f['suggest']).'</b>':'—'?></td></tr>
<?php endforeach; if(!$rows):?><tr><td colspan="7" class="empty-mini">No products match. <a href="<?=esc_url(svp_app_url('products'))?>">Clear filters</a></td></tr><?php endif?>
</tbody></table>
</div>
<?php }
function svt_view_product($ws){
    $p=svp_product_in(svp_query('item'),$ws);
    if(!$p){echo '<p class="notice error">That product was not found. <a href="'.esc_url(svp_app_url('products')).'">Back to products</a></p>';return;}
    $f=svp_board($ws)[$p->ID]['f']??svp_forecast($p);
    $acts='';
    if(svp_can('products'))$acts.='<a class="btn ghost" href="'.esc_url(svp_app_url('edit',['item'=>$p->ID])).'">'.svt_icon('pencil',16).'Edit</a>';
    svt_head($p->post_title,esc_html(svp_meta($p,'sku').' · '.svp_meta($p,'category').' · '.svp_meta($p,'supplier')).' &nbsp;'.svt_tag($f['status']),$acts);
    $tiles=[
        ['On hand',svp_num($f['on_hand']),$f['on_order']?'+'.svp_num($f['on_order']).' on order':'Counted '.human_time_diff((int)svp_meta($p,'counted')?:time()).' ago'],
        ['Forecast per week',$f['status']==='new'?'—':svp_num($f['weekly'],1),$f['trend']?($f['trend']>0?'+':'').$f['trend'].'% vs prior 4 weeks':'Steady'],
        ['Reorder point',$f['status']==='new'?'—':svp_num($f['rop']),'Includes '.svp_num($f['safety']).' safety stock'],
        ['Days of cover',svt_cover($f),$f['stockout']&&is_finite($f['cover'])?'Runs out around '.wp_date('M j',$f['stockout']):'Lead time '.$f['lead'].' days'],
    ];
    ?>
<div class="kpi-grid">
<?php foreach($tiles as $i=>[$l,$v,$s]):?><div class="kpi-card reveal" style="--d:<?=$i?>"><p><?=esc_html($l)?></p><b><?=esc_html($v)?></b><small><?=esc_html($s)?></small></div><?php endforeach?>
</div>
<div class="dash-grid product-grid">
    <section class="panel chart-panel reveal">
        <div class="panel-head"><h2>Weekly sales and forecast</h2><span class="legend"><i class="lh"></i>Sold<i class="lf"></i>Forecast<i class="lb"></i>Likely range</span></div>
        <?php $band=array_map(fn($i)=>$f['sigma']*sqrt($i+1)*0.8,array_keys($f['fc']));
        echo svt_chart(array_slice($f['history'],-16),array_map('round',$f['fc']),$band,['w'=>720,'h'=>260,'label'=>'Weekly units sold for '.$p->post_title.' and forecast']);?>
        <?php if($f['status']==='new'):?><p class="muted">Add at least four weeks of sales to get a forecast.</p><?php else:?>
        <p class="explain">Forecast <?=svp_num($f['weekly'],1)?> a week. Over the <?=$f['lead']?>-day lead time you will likely sell <?=svp_num($f['rop']-$f['safety'])?>, plus <?=svp_num($f['safety'])?> safety stock for a <?=(int)svp_meta($ws,'service')?>% service level: reorder at <?=svp_num($f['rop'])?>.<?php if($f['accuracy']!==null):?> Accuracy over the last 8 weeks: <?=$f['accuracy']?>%.<?php endif?></p><?php endif?>
    </section>
    <div class="stack-col">
    <?php if($f['suggest']>0 || svp_can('draft')):?>
    <section class="panel reveal accent" style="--d:1">
        <h2><?=svt_icon('package-plus',19)?>Reorder</h2>
        <?php if($f['suggest']):?><p>Suggested order: <b><?=svp_num($f['suggest'])?> units</b> (case pack <?=(int)svp_meta($p,'pack')?>), about <?=svp_money($f['suggest']*(float)svp_meta($p,'cost'))?> at cost.</p><?php else:?><p class="muted">No order needed yet. Stock plus open orders is above the reorder point.</p><?php endif?>
        <?php if(svp_can('draft')):?>
        <form method="post" class="inline-form"><?php svt_nonce('add-line')?><input type="hidden" name="item" value="<?=$p->ID?>">
            <label class="sr" for="qty">Quantity</label><input id="qty" name="qty" type="number" min="1" step="1" value="<?=max((int)svp_meta($p,'pack'),$f['suggest'])?>">
            <button class="btn small">Add to draft order</button></form>
        <?php endif?>
    </section>
    <?php endif?>
    <?php if(svp_can('count')):?>
    <section class="panel reveal" style="--d:2">
        <h2><?=svt_icon('clipboard-check',19)?>Stock count</h2>
        <form method="post" class="inline-form"><?php svt_nonce('count')?><input type="hidden" name="item" value="<?=$p->ID?>">
            <label class="sr" for="on_hand">Units counted</label><input id="on_hand" name="on_hand" type="number" min="0" value="<?=(int)$f['on_hand']?>">
            <button class="btn small ghost">Save count</button></form>
    </section>
    <?php endif?>
    <section class="panel reveal" style="--d:3">
        <h2>Details</h2>
        <dl class="dl">
            <dt>Supplier</dt><dd><?=esc_html(svp_meta($p,'supplier'))?></dd>
            <dt>Lead time</dt><dd><?=(int)svp_meta($p,'lead')?> days</dd>
            <dt>Case pack</dt><dd><?=(int)svp_meta($p,'pack')?></dd>
            <dt>Unit cost</dt><dd><?=svp_money(svp_meta($p,'cost'),2)?></dd>
            <dt>Retail price</dt><dd><?=svp_money(svp_meta($p,'price'),2)?></dd>
        </dl>
    </section>
    </div>
</div>
<?php }
function svt_view_new($ws){ svt_product_form($ws,null); }
function svt_view_edit($ws){
    $p=svp_product_in(svp_query('item'),$ws);
    if(!$p){echo '<p class="notice error">That product was not found.</p>';return;}
    svt_product_form($ws,$p);
}
function svt_product_form($ws,$p){
    if(!svp_can('products')){echo '<p class="notice error">Only owners and managers can add or edit products.</p>';return;}
    $m=fn($k,$d='')=>$p?svp_meta($p,$k):$d;
    svt_head($p?'Edit '.$p->post_title:'Add a product',$p?'':'Plan '.esc_html(svp_plan($ws)['name']).': '.svp_num(svp_usage($ws)['skus']).' of '.svp_num(svp_plan($ws)['skus']).' products used');
    $hist=$p?implode(', ',array_values(svp_series($p,12))):'';
    ?>
<form method="post" class="panel form-grid reveal"><?php svt_nonce('product')?><?php if($p):?><input type="hidden" name="item" value="<?=$p->ID?>"><?php endif?>
    <label class="span2">Product name<input name="item_title" required value="<?=svt_val('item_title',$p?$p->post_title:'')?>"></label>
    <label>SKU<input name="sku" required pattern="[A-Za-z0-9._\-]+" value="<?=svt_val('sku',$m('sku'))?>"></label>
    <label>Category<select name="category"><?php foreach(SVP_CATEGORIES as $c):?><option<?=selected(svt_val('category',$m('category','Other')),$c,false)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
    <label>Supplier<input name="supplier" value="<?=svt_val('supplier',$m('supplier'))?>" placeholder="Who you buy it from"></label>
    <label>Units on hand<input name="on_hand" type="number" min="0" required value="<?=svt_val('on_hand',$m('on_hand','0'))?>"></label>
    <label>Lead time (days)<input name="lead" type="number" min="1" max="180" required value="<?=svt_val('lead',$m('lead','14'))?>"><small>From placing an order to it being on the shelf.</small></label>
    <label>Case pack<input name="pack" type="number" min="1" required value="<?=svt_val('pack',$m('pack','1'))?>"><small>Orders round up to this.</small></label>
    <label>Unit cost ($)<input name="cost" type="number" min="0" step="0.01" value="<?=svt_val('cost',$m('cost','0'))?>"></label>
    <label>Retail price ($)<input name="price" type="number" min="0" step="0.01" value="<?=svt_val('price',$m('price','0'))?>"></label>
    <label class="span2">Weekly units sold, oldest first, ending last week<textarea name="history" rows="2" placeholder="e.g. 12, 15, 11, 18, 16, 20"><?=esc_textarea(isset($_POST['history'])?wp_unslash($_POST['history']):$hist)?></textarea><small><?=$p?'Edits replace these weeks. Leave as is to keep them.':'Four or more weeks gives a forecast. You can also log sales week by week.'?></small></label>
    <div class="span2 form-actions"><button class="btn"><?=$p?'Save changes':'Add product'?></button><a class="text-link" href="<?=esc_url($p?svp_app_url('product',['item'=>$p->ID]):svp_app_url('products'))?>">Cancel</a></div>
</form>
<?php if($p):?>
<form method="post" class="danger-zone reveal" data-confirm="Delete <?=esc_attr($p->post_title)?>? Its sales history is deleted too."><?php svt_nonce('product-delete')?><input type="hidden" name="item" value="<?=$p->ID?>">
    <span><b>Delete this product</b><small>Removes it from draft orders. Sent orders keep the line.</small></span><button class="btn danger small"><?=svt_icon('trash-2',16)?>Delete</button></form>
<?php endif;
}
function svt_view_import($ws){
    if(!svp_can('products')){echo '<p class="notice error">Only owners and managers can import products.</p>';return;}
    svt_head('Import products','Paste rows from your POS export or spreadsheet. Existing SKUs are updated.');
    ?>
<div class="dash-grid product-grid">
<form method="post" class="panel reveal"><?php svt_nonce('import')?>
    <label>CSV rows<textarea name="csv" rows="12" class="mono" required placeholder="sku,name,on_hand,lead_days,unit_cost,supplier,weekly_sales"><?=esc_textarea(isset($_POST['csv'])?wp_unslash($_POST['csv']):'')?></textarea></label>
    <div class="form-actions"><button class="btn"><?=svt_icon('upload',17)?>Import</button></div>
</form>
<section class="panel reveal" style="--d:1"><h2>Format</h2>
    <p>One product per line, columns in this order. A header row is skipped.</p>
    <ol class="cols"><li><b>sku</b> required</li><li><b>name</b></li><li><b>on_hand</b> units</li><li><b>lead_days</b> default 14</li><li><b>unit_cost</b></li><li><b>supplier</b></li><li><b>weekly_sales</b> oldest first, separated by <code>|</code></li></ol>
    <pre class="mono small">sku,name,on_hand,lead_days,unit_cost,supplier,weekly_sales
TS-ORG-M,Organic tee M,34,21,7.5,Fieldhouse,12|14|11|16|15|18</pre>
    <p class="muted small">Your plan allows <?=svp_num(svp_plan($ws)['skus'])?> products. Rows past the limit are skipped.</p>
</section>
</div>
<?php }

/* ---------- Weekly sales ---------- */
function svt_view_sales($ws){
    if(!svp_can('count')){echo '<p class="notice error">Your role cannot log sales.</p>';return;}
    $weeks=array_map(fn($i)=>svp_week_add(svp_last_week(),-$i),range(0,3));
    $week=in_array(svp_query('week'),$weeks,true)?svp_query('week'):$weeks[0];
    $products=svp_products($ws);
    svt_head('Log weekly sales','Enter units sold per product. Forecasts update as soon as you save.');
    if(!$products){svt_onboarding($ws);return;}
    ?>
<div class="chips">
<?php foreach($weeks as $w):?><a class="chip<?=$w===$week?' on':''?>" href="<?=esc_url(svp_app_url('sales',['week'=>$w]))?>">Week of <?=esc_html(wp_date('M j',strtotime($w.' 12:00')))?></a><?php endforeach?>
</div>
<form method="post" class="panel flush reveal"><?php svt_nonce('sales')?><input type="hidden" name="week" value="<?=esc_attr($week)?>">
<table class="table"><thead><tr><th>Product</th><th class="num">Forecast</th><th class="num">Units sold</th></tr></thead><tbody>
<?php foreach($products as $p):$sales=(array)svp_meta($p,'sales');$f=svp_board($ws)[$p->ID]['f'];?>
<tr><td><label for="u<?=$p->ID?>"><b><?=esc_html($p->post_title)?></b><small><?=esc_html(svp_meta($p,'sku'))?></small></label></td>
<td class="num muted"><?=$f['status']==='new'?'—':svp_num($f['weekly'],1)?></td>
<td class="num"><input id="u<?=$p->ID?>" class="qty" name="units[<?=$p->ID?>]" type="number" min="0" inputmode="numeric" value="<?=isset($sales[$week])?(int)$sales[$week]:''?>" placeholder="—"></td></tr>
<?php endforeach?>
</tbody></table>
<div class="form-foot"><label class="check"><input type="checkbox" name="deduct" value="1"> Also take these units off stock on hand</label><button class="btn">Save sales</button></div>
</form>
<?php }

/* ---------- Reorder list ---------- */
function svt_view_reorder($ws){
    $rows=array_filter(svp_board($ws),fn($r)=>$r['f']['suggest']>0);
    uasort($rows,fn($a,$b)=>strcmp(svp_meta($a['p'],'supplier'),svp_meta($b['p'],'supplier')) ?: $a['f']['cover']<=>$b['f']['cover']);
    $total=array_sum(array_map(fn($r)=>$r['f']['suggest']*(float)svp_meta($r['p'],'cost'),$rows));
    svt_head('Reorder list',$rows?count($rows).' products at or below their reorder point · '.svp_money($total).' at cost':'Nothing to reorder right now.');
    if(!$rows){echo '<div class="panel empty reveal">'.svt_icon('package-check',36).'<p>Every product has enough stock and open orders to cover its lead time.</p></div>';return;}
    $can=svp_can('draft');
    ?>
<form method="post" class="panel flush reveal"><?php if($can)svt_nonce('suggest')?>
<table class="table"><thead><tr><?php if($can):?><th class="cb"><input type="checkbox" checked data-all aria-label="Select all"></th><?php endif?><th>Product</th><th>Supplier</th><th>Status</th><th class="num">On hand</th><th class="num">Reorder point</th><th class="num">Order</th><th class="num">Cost</th></tr></thead><tbody>
<?php foreach($rows as $id=>['p'=>$p,'f'=>$f]):?>
<tr><?php if($can):?><td class="cb"><input type="checkbox" name="pick[]" value="<?=$id?>" checked aria-label="Order <?=esc_attr($p->post_title)?>"></td><?php endif?>
<td><a href="<?=esc_url(svp_app_url('product',['item'=>$id]))?>"><b><?=esc_html($p->post_title)?></b></a><small><?=esc_html(svt_cover($f))?> of cover</small></td>
<td><?=esc_html(svp_meta($p,'supplier'))?></td><td><?=svt_tag($f['status'])?></td><td class="num"><?=svp_num($f['on_hand'])?></td><td class="num"><?=svp_num($f['rop'])?></td>
<td class="num"><b><?=svp_num($f['suggest'])?></b></td><td class="num"><?=svp_money($f['suggest']*(float)svp_meta($p,'cost'))?></td></tr>
<?php endforeach?>
</tbody></table>
<?php if($can):?><div class="form-foot"><span class="muted">Ticked products go onto one draft order per supplier. You can change quantities before approval.</span><button class="btn"><?=svt_icon('clipboard-check',17)?>Create draft orders</button></div><?php endif?>
</form>
<?php }

/* ---------- Purchase orders ---------- */
function svt_view_orders($ws){
    $st=svp_query('status');
    $all=svp_orders($ws);
    $counts=array_count_values(array_map(fn($o)=>svp_meta($o,'status'),$all));
    $list=$st?array_filter($all,fn($o)=>svp_meta($o,'status')===$st):$all;
    $plan=svp_plan($ws);
    svt_head('Purchase orders',$plan['orders']?svp_usage($ws)['orders'].' of '.$plan['orders'].' open orders on Starter':'Draft, approve, send and receive.',
        svp_can('draft')?'<a class="btn" href="'.esc_url(svp_app_url('reorder')).'">'.svt_icon('package-plus',17).'From reorder list</a>':'');
    ?>
<div class="chips"><a class="chip<?=!$st?' on':''?>" href="<?=esc_url(svp_app_url('orders'))?>">All <b><?=count($all)?></b></a>
<?php foreach(SVP_ORDER_STATUS as $k=>$l):if(empty($counts[$k]))continue;?><a class="chip<?=$st===$k?' on':''?>" href="<?=esc_url(svp_app_url('orders',['status'=>$k]))?>"><?=esc_html($l)?> <b><?=(int)$counts[$k]?></b></a><?php endforeach?></div>
<?php if(!$all){echo '<div class="panel empty reveal">'.svt_icon('clipboard-check',36).'<p>No purchase orders yet. Start from the reorder list or add a product to a draft.</p></div>';return;}?>
<div class="panel flush reveal"><table class="table"><thead><tr><th>Order</th><th>Supplier</th><th>Status</th><th class="num">Lines</th><th class="num">Total</th><th>Expected</th></tr></thead><tbody>
<?php foreach($list as $o):$s=svp_meta($o,'status');$due=(int)svp_meta($o,'expected');?>
<tr><td><a href="<?=esc_url(svp_app_url('order',['item'=>$o->ID]))?>"><b><?=esc_html($o->post_title)?></b></a><small>by <?=esc_html(svt_name($o->post_author))?>, <?=esc_html(human_time_diff(strtotime($o->post_date_gmt.' UTC')))?> ago</small></td>
<td><?=esc_html(svp_meta($o,'supplier'))?></td><td><?=svt_otag($s)?></td><td class="num"><?=count((array)svp_meta($o,'lines'))?></td><td class="num"><?=svp_money(svp_order_total($o),2)?></td>
<td><?=$s==='sent'&&$due?esc_html(wp_date('M j',$due)).($due<time()?' <span class="tag danger">Late</span>':''):'—'?></td></tr>
<?php endforeach?></tbody></table></div>
<?php }
function svt_view_order($ws){
    $o=svp_order_in(svp_query('item'),$ws);
    if(!$o){echo '<p class="notice error">That order was not found.</p>';return;}
    $s=svp_meta($o,'status');
    $lines=(array)svp_meta($o,'lines');
    $edit=$s==='draft' && svp_can('draft');
    $steps=['draft','approved','sent','received'];
    $at=array_search($s,$steps,true);
    svt_head($o->post_title.' · '.svp_meta($o,'supplier'),svt_otag($s).' &nbsp;Total '.svp_money(svp_order_total($o),2));
    ?>
<?php if($s!=='cancelled'):?>
<div class="pipeline big live reveal"><?php foreach($steps as $i=>$st):?><span class="<?=$i<=$at?'done':''?>" style="--d:<?=$i?>"><i><?=svt_icon('check',14)?></i><?=SVP_ORDER_STATUS[$st]?></span><?php endforeach?></div>
<?php endif?>
<div class="dash-grid product-grid">
<form method="post" class="panel flush reveal"><?php if($edit)svt_nonce('lines'); elseif($s==='sent' && svp_can('receive'))svt_nonce('receive');?><input type="hidden" name="order" value="<?=$o->ID?>">
<table class="table"><thead><tr><th>Product</th><th class="num">Unit cost</th><th class="num">Qty</th><?php if($s==='received'):?><th class="num">Received</th><?php elseif($s==='sent' && svp_can('receive')):?><th class="num">Receiving</th><?php endif?><th class="num">Line total</th></tr></thead><tbody>
<?php foreach($lines as $l):?>
<tr><td><b><?=esc_html($l['name'])?></b><small><?=esc_html($l['sku'])?></small></td><td class="num"><?=svp_money($l['cost'],2)?></td>
<td class="num"><?php if($edit):?><input class="qty" type="number" min="0" name="qty[<?=(int)$l['pid']?>]" value="<?=(int)$l['qty']?>" aria-label="Quantity of <?=esc_attr($l['name'])?>"><?php else:?><?=svp_num($l['qty'])?><?php endif?></td>
<?php if($s==='received'):?><td class="num"><?=svp_num($l['received']??$l['qty'])?></td><?php elseif($s==='sent' && svp_can('receive')):?><td class="num"><input class="qty" type="number" min="0" name="got[<?=(int)$l['pid']?>]" value="<?=(int)$l['qty']?>" aria-label="Units received of <?=esc_attr($l['name'])?>"></td><?php endif?>
<td class="num"><?=svp_money($l['qty']*$l['cost'],2)?></td></tr>
<?php endforeach?></tbody></table>
<?php if($edit):?>
<div class="form-grid pad"><label>Supplier<input name="supplier" value="<?=esc_attr(svp_meta($o,'supplier'))?>"></label><label>Note for the supplier<input name="note" value="<?=esc_attr(svp_meta($o,'note'))?>"></label></div>
<div class="form-foot"><span class="muted">Set a quantity to 0 to remove a line.</span><button class="btn ghost">Save draft</button></div>
<?php elseif($s==='sent' && svp_can('receive')):?>
<div class="form-foot"><span class="muted">Adjust for short deliveries. Received units are added to stock.</span><button class="btn"><?=svt_icon('package-check',17)?>Receive into stock</button></div>
<?php endif?>
</form>
<div class="stack-col">
<?php if(svp_can('approve') && in_array($s,['draft','approved','sent'],true)):?>
<section class="panel reveal accent" style="--d:1"><h2>Next step</h2>
<div class="btn-col">
<?php $next=['draft'=>['approved','Approve order','check'],'approved'=>['sent','Mark as sent to supplier','send']][$s]??null;
if($next):?><form method="post"><?php svt_nonce('order-status')?><input type="hidden" name="order" value="<?=$o->ID?>"><input type="hidden" name="to" value="<?=$next[0]?>"><button class="btn block"><?=svt_icon($next[2],17)?><?=$next[1]?></button></form><?php endif?>
<?php if($s==='approved'):?><form method="post"><?php svt_nonce('order-status')?><input type="hidden" name="order" value="<?=$o->ID?>"><input type="hidden" name="to" value="draft"><button class="btn ghost block">Back to draft</button></form><?php endif?>
<form method="post" data-confirm="Cancel <?=esc_attr($o->post_title)?>?"><?php svt_nonce('order-status')?><input type="hidden" name="order" value="<?=$o->ID?>"><input type="hidden" name="to" value="cancelled"><button class="btn danger-ghost block">Cancel order</button></form>
</div></section>
<?php elseif($s==='draft' && svp_can('draft')):?>
<section class="panel reveal accent" style="--d:1"><h2>Waiting for approval</h2><p class="muted">A manager or the owner approves drafts before they go to the supplier.</p></section>
<?php endif?>
<?php if($note=svp_meta($o,'note')):?><section class="panel reveal"><h2>Note</h2><p><?=esc_html($note)?></p></section><?php endif?>
<section class="panel reveal" style="--d:2"><h2>History</h2>
<ol class="timeline"><?php foreach(array_reverse((array)svp_meta($o,'history')) as [$t,$uid,$st]):?><li><b><?=esc_html(SVP_ORDER_STATUS[$st]??$st)?></b> by <?=esc_html(svt_name($uid))?><small><?=esc_html(wp_date('M j, g:i a',$t))?></small></li><?php endforeach?></ol>
</section>
</div>
</div>
<?php }

/* ---------- Alerts ---------- */
function svt_view_alerts($ws){
    $alerts=svp_alerts($ws);
    $plan=svp_plan($ws);
    $tone=['out'=>'danger','risk'=>'danger','reorder'=>'warn','over'=>'info','count'=>'muted','late'=>'muted'];
    $label=['out'=>'Out of stock','risk'=>'Stockout risk','reorder'=>'Reorder now','over'=>'Overstock','count'=>'Count due','late'=>'Late delivery'];
    svt_head('Alerts',count($alerts).' open · '.($plan['digest'] && svp_meta($ws,'digest')?'daily email digest is on':'email digest '.($plan['digest']?'is off':'is on Growth and Pro')),
        svp_can('alerts')?'<a class="btn ghost" href="'.esc_url(svp_app_url('settings')).'">'.svt_icon('sliders-horizontal',17).'Alert rules</a>':'');
    if(!$alerts){echo '<div class="panel empty reveal">'.svt_icon('check-circle',36).'<p>All clear. New alerts appear when sales or stock change.</p></div>';return;}
    ?>
<ul class="alert-cards">
<?php foreach($alerts as $i=>$a):?>
<li class="alert-card <?=$tone[$a['type']]?> reveal" style="--d:<?=min($i,6)?>">
    <span class="ac-type"><?=esc_html($label[$a['type']])?></span>
    <div><a href="<?=esc_url(svp_app_url($a['type']==='late'?'order':'product',['item'=>$a['id']]))?>"><b><?=esc_html($a['title'])?></b></a><p><?=esc_html($a['text'])?></p></div>
    <?php if(svp_can('alerts')):?>
    <form method="post" class="snooze"><?php svt_nonce('snooze')?><input type="hidden" name="key" value="<?=esc_attr($a['key'])?>">
        <label class="sr" for="sn<?=$i?>">Snooze for</label><select id="sn<?=$i?>" name="days"><option value="1">1 day</option><option value="7" selected>7 days</option><option value="30">30 days</option></select>
        <button class="btn ghost small"><?=svt_icon('clock',15)?>Snooze</button></form>
    <?php endif?>
</li>
<?php endforeach?>
</ul>
<?php }

/* ---------- Team ---------- */
function svt_view_team($ws){
    $members=svp_members($ws);
    $invites=(array)svp_meta($ws,'invites');
    $owner=svp_can('team');
    $plan=svp_plan($ws);
    svt_head('Team',count($members)+count($invites).' of '.$plan['seats'].' seats used on '.esc_html($plan['name']));
    ?>
<div class="dash-grid product-grid">
<div class="stack-col">
<section class="panel flush reveal"><table class="table"><thead><tr><th>Person</th><th>Role</th><?php if($owner):?><th></th><?php endif?></tr></thead><tbody>
<?php foreach($members as $uid):$u=get_userdata($uid);$r=svp_user_role($uid);$me=$uid===get_current_user_id();?>
<tr><td><span class="person"><?=svt_avatar($u->display_name,34)?><span><b><?=esc_html($u->display_name)?><?=$me?' (you)':''?></b><small><?=esc_html($u->user_email)?></small></span></span></td>
<td><?php if($owner && !$me):?><form method="post" class="inline-form"><?php svt_nonce('role')?><input type="hidden" name="member" value="<?=$uid?>"><label class="sr" for="r<?=$uid?>">Role</label><select id="r<?=$uid?>" name="role" data-autosubmit><?php foreach(SVP_ROLES as $k=>$l):?><option value="<?=$k?>"<?=selected($r,$k,false)?>><?=$l?></option><?php endforeach?></select><noscript><button class="btn small ghost">Save</button></noscript></form><?php else:?><span class="tag <?=$r==='owner'?'violet':'muted'?>"><?=esc_html(SVP_ROLES[$r])?></span><?php endif?></td>
<?php if($owner):?><td class="num"><?php if(!$me):?><form method="post" data-confirm="Remove <?=esc_attr($u->display_name)?> from this workspace?"><?php svt_nonce('remove-member')?><input type="hidden" name="member" value="<?=$uid?>"><button class="icon-btn" aria-label="Remove <?=esc_attr($u->display_name)?>"><?=svt_icon('trash-2',17)?></button></form><?php endif?></td><?php endif?></tr>
<?php endforeach?>
<?php foreach($invites as $token=>$inv):?>
<tr class="pending"><td><span class="person"><span class="avatar ghosted"><?=svt_icon('mail',16)?></span><span><b><?=esc_html($inv['email'])?></b><small>Invited, expires <?=esc_html(wp_date('M j',$inv['expires']))?></small></span></span></td><td><span class="tag muted"><?=esc_html(SVP_ROLES[$inv['role']])?></span></td>
<?php if($owner):?><td class="num nowrap"><button type="button" class="icon-btn" data-copy="<?=esc_attr(svp_url('signup',['invite'=>$token]))?>" aria-label="Copy invitation link"><?=svt_icon('download',17)?></button><form method="post" class="inline"><?php svt_nonce('invite-cancel')?><input type="hidden" name="token" value="<?=esc_attr($token)?>"><button class="icon-btn" aria-label="Cancel invitation"><?=svt_icon('x',17)?></button></form></td><?php endif?></tr>
<?php endforeach?>
</tbody></table></section>
<section class="panel reveal" id="roles"><h2>What each role can do</h2><?php svt_perm_matrix()?></section>
</div>
<?php if($owner):?>
<form method="post" class="panel reveal accent stack" style="--d:1"><?php svt_nonce('invite')?>
    <h2><?=svt_icon('user-plus',19)?>Invite a teammate</h2>
    <label>Email<input type="email" name="user_email" required value="<?=svt_val('user_email')?>"></label>
    <fieldset class="radios"><legend>Role</legend>
    <?php foreach(['manager','clerk'] as $k):?><label class="radio-card"><input type="radio" name="role" value="<?=$k?>"<?=checked(svt_val('role','clerk'),$k,false)?>><span><b><?=SVP_ROLES[$k]?></b><small><?=esc_html(SVP_ROLE_NOTES[$k])?></small></span></label><?php endforeach?>
    </fieldset>
    <button class="btn">Send invitation</button>
    <p class="muted small">They get an email with a sign-up link that works for 14 days.</p>
</form>
<?php endif?>
</div>
<?php }
function svt_perm_matrix(){ ?>
<div class="table-scroll"><table class="table matrix"><thead><tr><th>Permission</th><?php foreach(SVP_ROLES as $l):?><th><?=esc_html($l)?></th><?php endforeach?></tr></thead><tbody>
<?php foreach(SVP_PERMS as [$label,$roles]):?><tr><td><?=esc_html($label)?></td><?php foreach(array_keys(SVP_ROLES) as $r):?><td><?=in_array($r,$roles,true)?'<span class="yes">'.svt_icon('check',17).'<span class="sr">Yes</span></span>':'<span class="no">'.svt_icon('minus',17).'<span class="sr">No</span></span>'?></td><?php endforeach?></tr><?php endforeach?>
</tbody></table></div>
<?php }

/* ---------- Billing ---------- */
function svt_view_billing($ws){
    if(!svp_can('billing')){echo '<p class="notice error">Only the workspace owner can see billing.</p>';return;}
    $key=svp_plan_key($ws);$plan=SVP_PLANS[$key];
    $use=svp_usage($ws);$trial=svp_trial_days($ws);$cycle=svp_meta($ws,'cycle')==='year'?'year':'month';
    $renews=(int)svp_meta($ws,'renews');
    svt_head('Billing',$trial?'Growth trial: '.$trial.' day'.($trial>1?'s':'').' left. Then Starter, free, unless you pick a plan.':esc_html($plan['name']).($plan['month']?' · '.svp_money($plan[$cycle]).' per '.$cycle.($renews?' · renews '.esc_html(wp_date('M j, Y',$renews)):''):' · free'));
    ?>
<?php if(get_option('svp_demo_billing')):?><p class="notice info"><?=svt_icon('info',18)?>Demo billing is on: plan changes apply without a payment. The site owner connects a payment provider before launch.</p><?php endif?>
<section class="panel reveal usage"><h2>Usage</h2>
<?php svt_meter('Products',$use['skus'],$plan['skus']); svt_meter('Seats (members and invitations)',$use['seats'],$plan['seats']); svt_meter('Open purchase orders',$use['orders'],$plan['orders']);?>
</section>
<div class="cycle-toggle reveal" data-cycle><span>Monthly</span><button type="button" role="switch" aria-checked="<?=$cycle==='year'?'true':'false'?>" aria-label="Bill yearly"><i></i></button><span>Yearly <em class="tag good">2 months free</em></span></div>
<div class="plans">
<?php foreach(SVP_PLANS as $k=>$p):$current=$k===$key && !$trial;?>
<form method="post" class="plan reveal<?=$k==='growth'?' featured':''?><?=$current?' current':''?>" style="--d:<?=array_search($k,array_keys(SVP_PLANS))?>"><?php svt_nonce('plan')?><input type="hidden" name="plan" value="<?=$k?>"><input type="hidden" name="cycle" value="<?=$cycle?>" data-cycle-input>
    <h3><?=esc_html($p['name'])?></h3>
    <p class="price"><?php if($p['month']):?><b data-month="$<?=$p['month']?>" data-year="$<?=$p['year']?>">$<?=$p[$cycle]?></b><span data-month="/month" data-year="/year">/<?=$cycle?></span><?php else:?><b>Free</b><?php endif?></p>
    <ul><li><?=svt_icon('check',16)?><?=svp_num($p['skus'])?> products</li><li><?=svt_icon('check',16)?><?=$p['seats']?> seats</li><li><?=svt_icon('check',16)?><?=$p['orders']?$p['orders'].' open orders':'Unlimited orders'?></li><li><?=svt_icon('check',16)?><?=$p['horizon']?>-week forecast</li><li><?=svt_icon($p['digest']?'check':'minus',16)?>Daily email digest</li></ul>
    <?php if($current):?><span class="btn ghost block disabled">Current plan</span><?php else:?><button class="btn block<?=$k==='growth'?'':' ghost'?>"><?=$p['month']?($k===$key&&$trial?'Keep '.$p['name']:'Switch to '.$p['name']):'Move to Starter'?></button><?php endif?>
</form>
<?php endforeach?>
</div>
<section class="panel flush reveal"><div class="panel-head pad"><h2>Billing history</h2></div>
<table class="table"><thead><tr><th>Date</th><th>Event</th><th class="num">Amount</th></tr></thead><tbody>
<?php foreach((array)svp_meta($ws,'events') as [$t,$text,$amt]):?><tr><td><?=esc_html(wp_date('M j, Y',$t))?></td><td><?=esc_html($text)?></td><td class="num"><?=$amt?svp_money($amt,2):'—'?></td></tr><?php endforeach?>
</tbody></table></section>
<?php }

/* ---------- Settings ---------- */
function svt_view_settings($ws){
    if(!svp_can('alerts')){echo '<p class="notice error">Only owners and managers can change settings.</p>';return;}
    $plan=svp_plan($ws);
    svt_head('Settings','Forecast and alert rules for '.esc_html(get_the_title($ws)).'.');
    ?>
<form method="post" class="panel form-grid reveal"><?php svt_nonce('settings')?>
    <?php if(svp_can('billing')):?><label class="span2">Store name<input name="store_name" value="<?=esc_attr(get_the_title($ws))?>"></label><?php endif?>
    <fieldset class="span2 radios row"><legend>Service level: how often a customer should find the product on the shelf</legend>
    <?php foreach(SVP_SERVICE as $lvl=>$z):?><label class="radio-card"><input type="radio" name="service" value="<?=$lvl?>"<?=checked((int)svp_meta($ws,'service'),$lvl,false)?>><span><b><?=$lvl?>%</b><small><?=['90'=>'Leaner stock, more stockouts','95'=>'Balanced default','98'=>'Rarely out, more cash in stock'][$lvl]?></small></span></label><?php endforeach?>
    </fieldset>
    <label>Order cycle (days)<input type="number" name="review_days" min="1" max="60" value="<?=(int)svp_meta($ws,'review_days')?>"><small>How often you place orders. Suggested quantities cover lead time plus this.</small></label>
    <label>Overstock after (days of cover)<input type="number" name="over_days" min="14" max="365" value="<?=(int)svp_meta($ws,'over_days')?>"><small>Products with more cover than this get an overstock alert.</small></label>
    <label class="check span2"><input type="checkbox" name="digest" value="1"<?=checked((int)svp_meta($ws,'digest'),1,false)?><?=$plan['digest']?'':' disabled'?>> Email owners and managers a daily digest of open alerts<?=$plan['digest']?'':' (Growth and Pro)'?></label>
    <div class="span2 form-actions"><button class="btn">Save settings</button></div>
</form>
<section class="panel reveal" style="--d:1"><h2>Tell other retailers what you think</h2><p class="muted">Reviews from real workspaces help shops like yours decide. It takes two minutes.</p><a class="btn ghost" href="<?=esc_url(svp_url('reviews'))?>#write"><?=svt_icon('star',16)?>Write a review</a></section>
<?php }
