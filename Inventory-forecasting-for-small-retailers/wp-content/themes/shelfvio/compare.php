<?php
defined('ABSPATH') || exit;
$slug=get_post_field('post_name',get_queried_object_id());
// Each comparison: rival label, intro, rows [criterion, shelfvio, rival] with 2 = yes, 1 = partly, 0 = no, when the rival is enough, moving steps.
$pages=[
    'shelfvio-vs-spreadsheets'=>['A reorder spreadsheet','file-spreadsheet',
        'Most shops start with a spreadsheet: last month\'s sales, a minimum per product, a column for "order?". It works until the catalogue, the team or the number of suppliers grows.',
        [['Forecast that follows trends',2,1,'Possible with formulas you maintain'],['Safety stock from sales variability',2,1,'Usually a fixed minimum'],['Lead time per product',2,2,''],['Alerts before stockouts',2,0,'You have to open the sheet'],['Purchase orders by supplier',2,1,'Copy and paste into email'],['Roles and approval',2,0,'Anyone can edit any cell'],['Works offline, fully custom',0,2,'Spreadsheets win here'],['Cost',1,2,'Free, plus your time']],
        'A spreadsheet is enough when you have under 30 products, one supplier and one person ordering.',
        ['Export your sheet as CSV with SKU, name, stock, lead time, cost, supplier and recent weekly sales.','Paste it into Shelfvio\'s importer. Existing SKUs update instead of duplicating.','Check the first reorder list against your sheet for a week or two, then retire the sheet.']],
    'shelfvio-vs-pos-reports'=>['POS stock reports','store',
        'Your point-of-sale system knows exactly what sold and what is on hand. Its low-stock report tells you what has already dropped below a number you typed in once.',
        [['Accurate sales and stock',2,2,'The POS is the source of truth'],['Forecast of future demand',2,0,'Reports look backwards'],['Reorder point from lead time',2,1,'A fixed minimum per product'],['Suggested order quantity',2,1,'Some suggest a "par" level'],['Overstock alerts',2,0,''],['Purchase order approval',2,1,'Varies by POS'],['Live sync, no import',0,2,'Shelfvio uses CSV import today']],
        'POS reports are enough when demand is steady, lead times are short and you reorder little and often.',
        ['Export a product and sales report from your POS for the last 3 to 6 months.','Import it into Shelfvio and set lead times for your main suppliers.','Each week, log units sold (or re-import) and work from the reorder list.']],
    'shelfvio-vs-erp'=>['An ERP system','boxes',
        'ERP systems run purchasing, accounting, warehousing and more. They are powerful, and they usually come with a long setup, consultants and per-user pricing to match.',
        [['Demand forecasting',2,2,'Often an add-on module'],['Setup time',2,0,'Weeks to months'],['Built for a single shop',2,1,'Usually built for larger firms'],['Accounting and invoicing',0,2,'Shelfvio does not do accounting'],['Multi-warehouse logistics',0,2,''],['Roles and approvals',2,2,''],['Monthly cost for a small shop',2,0,'Shelfvio starts free']],
        'An ERP makes sense once you run several locations or a warehouse, and need purchasing tied to accounting.',
        ['Start Shelfvio on your best-selling 40 products for free.','Use the forecasts for a season to see if they match how you buy.','Revisit an ERP if you outgrow 5,000 products or need accounting in one system.']],
];
$cell=fn($v)=>$v===2?'<span class="yes">'.svt_icon('check',18).'<span class="sr">Yes</span></span>':($v===1?'<span class="part">'.svt_icon('minus',18).'<span class="sr">Partly</span></span>':'<span class="no">'.svt_icon('x',18).'<span class="sr">No</span></span>');
if($slug==='compare'):?>
<section class="page-hero">
<div class="hero-glow" aria-hidden="true"></div>
<div class="wrap narrow center">
    <p class="pill reveal"><span class="pill-dot"></span>Compare</p>
    <h1 class="split"><?=svt_split('How small retailers plan reorders')?></h1>
    <p class="lede reveal" style="--d:3">Spreadsheets, POS reports, ERP systems and forecasting tools all have a place. Here is an honest look at each, including when you do not need Shelfvio.</p>
</div>
</section>
<section class="section pt0"><div class="wrap cards3">
<?php $i=0; foreach($pages as $s=>[$rival,$ic,$intro]):?>
<a class="card link-card tilt reveal" style="--d:<?=$i++?>" href="<?=esc_url(svp_url($s))?>"><span class="ic violet"><?=svt_icon($ic,22)?></span><h2>Shelfvio vs <?=esc_html(lcfirst($rival))?></h2><p><?=esc_html($intro)?></p><span class="go"><?=svt_icon('arrow-up-right',20)?></span></a>
<?php endforeach?>
</div></section>
<?php return; endif;
[$rival,$ic,$intro,$rows,$enough,$steps]=$pages[$slug];
?>
<section class="page-hero">
<div class="hero-glow" aria-hidden="true"></div>
<div class="wrap narrow center">
    <p class="crumbs reveal"><a href="<?=esc_url(svp_url('compare'))?>">Compare</a><?=svt_icon('chevron-right',14)?><span><?=esc_html(get_the_title())?></span></p>
    <h1 class="split"><?=svt_split(get_the_title())?></h1>
    <p class="lede reveal" style="--d:3"><?=esc_html($intro)?></p>
</div>
</section>
<section class="section pt0">
<div class="wrap narrow">
<div class="vs reveal"><span class="vs-a"><?=svt_icon('trending-up',26)?>Shelfvio</span><b>vs</b><span class="vs-b"><?=svt_icon($ic,26)?><?=esc_html($rival)?></span></div>
<div class="table-scroll reveal"><table class="table compare-table"><thead><tr><th>What matters</th><th>Shelfvio</th><th><?=esc_html($rival)?></th></tr></thead><tbody>
<?php foreach($rows as $i=>[$c,$a,$b,$note]):?><tr style="--d:<?=$i?>"><td><?=esc_html($c)?><?php if($note):?><small><?=esc_html($note)?></small><?php endif?></td><td><?=$cell($a)?></td><td><?=$cell($b)?></td></tr><?php endforeach?>
</tbody></table></div>
</div>
</section>
<section class="section tint">
<div class="wrap split-2">
    <div class="reveal"><p class="eyebrow">Being fair</p><h2>When <?=esc_html(lcfirst($rival))?> is enough</h2><p class="lede"><?=esc_html($enough)?></p></div>
    <div class="reveal" style="--d:2"><h2>Moving to Shelfvio</h2><ol class="num-steps"><?php foreach($steps as $s):?><li><?=esc_html($s)?></li><?php endforeach?></ol>
    <a class="btn magnetic" href="<?=esc_url(svp_url('signup'))?>">Start free<?=svt_icon('arrow-right',17)?></a></div>
</div>
</section>
<section class="section"><div class="wrap cards3">
<?php $i=0; foreach($pages as $s=>[$r,$ic2]):if($s===$slug)continue;?>
<a class="card link-card tilt reveal" style="--d:<?=$i++?>" href="<?=esc_url(svp_url($s))?>"><span class="ic violet"><?=svt_icon($ic2,22)?></span><h3>Shelfvio vs <?=esc_html(lcfirst($r))?></h3><span class="go"><?=svt_icon('arrow-up-right',20)?></span></a>
<?php endforeach?>
<a class="card link-card tilt reveal" style="--d:<?=$i?>" href="<?=esc_url(svp_url('reorder-point-calculator'))?>"><span class="ic orange"><?=svt_icon('calculator',22)?></span><h3>Reorder point calculator</h3><span class="go"><?=svt_icon('arrow-up-right',20)?></span></a>
</div></section>
