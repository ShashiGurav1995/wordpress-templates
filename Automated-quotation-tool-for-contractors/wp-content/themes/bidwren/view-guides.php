<?php defined('ABSPATH') || exit;
$key=bwt_view()==='guide'?bwt_guide_key():'';
if(!$key): ?>
<section class="page-hero">
    <div class="wrap">
        <h1 class="h-page">Contractor cost guides for 2026</h1>
        <p class="lead">National price ranges for common residential jobs, with an example quote built from the same starter price book every Bidwren workspace gets. Use them to sanity-check your rates or to explain a price to a client.</p>
    </div>
</section>
<section class="wrap guide-cards">
    <?php foreach(BW_GUIDES as $slug=>$g):
        [$name,$label,$unit,$typical]=BW_TEMPLATES[$slug];?>
    <a class="guide-card" href="<?=esc_url(bw_url('cost-guides/'.$slug))?>">
        <h2><?=esc_html($g['title'])?></h2>
        <p class="gc-range"><b><?=esc_html(bwt_guide_range($g))?></b> <span><?=esc_html(bwt_guide_unit($g))?></span></p>
        <p class="gc-example">Example: <?=esc_html(number_format($typical).' '.$unit)?> comes to <?=esc_html(bw_money(bw_catalog_total($slug,$typical),false))?> before tax</p>
        <span class="gc-go">Read the guide<?=bwt_icon('chevron-right',18)?></span>
    </a>
    <?php endforeach?>
</section>
<?php return; endif;
$g=BW_GUIDES[$key];
[$name,$label,$unit,$typical,$rows]=BW_TEMPLATES[$key];
$lines=bw_catalog_lines($key,$typical);
$total=bw_catalog_total($key,$typical);
$ranges=['interior-painting'=>[200,4000,50],'drywall-installation'=>[100,3000,50],'deck-building'=>[80,800,10],'roof-replacement'=>[800,5000,50],'concrete-patio'=>[60,1200,10],'fence-installation'=>[20,600,5]][$key];
$calc=['lines'=>bw_catalog_lines($key,1),'unit'=>$unit,'measure'=>$label];
?>
<article class="guide">
    <header class="page-hero">
        <div class="wrap">
            <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(bw_url('cost-guides'))?>">Cost guides</a><?=bwt_icon('chevron-right',15)?><span aria-current="page"><?=esc_html($g['short'])?></span></nav>
            <h1 class="h-page"><?=esc_html($g['title'])?> in 2026</h1>
            <p class="range-big"><b><?=esc_html(bwt_guide_range($g))?></b> <span><?=esc_html(bwt_guide_unit($g))?></span></p>
            <p class="lead"><?=esc_html($g['range_note'])?></p>
        </div>
    </header>
    <div class="wrap guide-body">
        <section class="calc" data-calc='<?=esc_attr(wp_json_encode($calc))?>'>
            <h2>Price a <?=esc_html(strtolower($name))?></h2>
            <label class="field measure">
                <span><?=esc_html($label)?> <output data-calc-out><?=esc_html(number_format($typical).' '.$unit)?></output></span>
                <input type="range" min="<?=$ranges[0]?>" max="<?=$ranges[1]?>" step="<?=$ranges[2]?>" value="<?=$typical?>" data-calc-size aria-label="<?=esc_attr($label)?>">
                <span class="ruler" aria-hidden="true"></span>
            </label>
            <table class="pad-lines">
                <caption class="sr">Example quote lines</caption>
                <thead><tr><th scope="col">Line</th><th scope="col">Qty</th><th scope="col">Amount</th></tr></thead>
                <tbody data-calc-lines>
                <?php foreach($lines as $l):?>
                    <tr><td><?=esc_html($l['label'])?></td><td><?=esc_html(number_format($l['qty'],$l['qty']==floor($l['qty'])?0:2).' '.$l['unit'].' at '.bw_money($l['rate']))?></td><td><?=esc_html(bw_money($l['qty']*$l['rate']))?></td></tr>
                <?php endforeach?>
                </tbody>
            </table>
            <p class="pad-total"><span>Before tax</span><b data-calc-total><?=esc_html(bw_money($total,false))?></b></p>
            <p class="fine">Rates come from the Bidwren starter price book. Your workspace uses your own.</p>
            <a class="btn primary" href="<?=esc_url(bw_url('signup'))?>">Quote this job with your rates</a>
        </section>
        <div class="guide-text prose">
            <h2>What moves the price</h2>
            <ul class="ticks"><?php foreach($g['drivers'] as $d):?><li><?=bwt_icon('check',17)?><?=esc_html($d)?></li><?php endforeach?></ul>
            <h2>How contractors build this quote</h2>
            <p>Most contractors price a <?=esc_html(strtolower($name))?> from one measurement: <?=esc_html(strtolower($label))?> in <?=esc_html($unit)?>. Each line is a rate per unit times that measurement, plus fixed items that appear once per job.</p>
            <table class="ui-table">
                <thead><tr><th>Line</th><th>Quantity per <?=esc_html($unit)?></th></tr></thead>
                <tbody>
                <?php foreach($rows as $r):?><tr><td><?=esc_html(BW_ITEMS[$r[0]][0])?></td><td><?=!empty($r[2])?esc_html($r[1].' per job'):esc_html($r[1].' '.BW_ITEMS[$r[0]][1])?></td></tr><?php endforeach?>
                </tbody>
            </table>
            <p>Waste factors live in the quantity. That's why decking and shingles use a little more than one square foot per square foot measured.</p>
            <h2>Source</h2>
            <p>Range from <a href="<?=esc_url($g['source'][1])?>" rel="nofollow noopener" target="_blank"><?=esc_html($g['source'][0])?></a>. Prices vary by region, access and season; a local quote is the only reliable number.</p>
        </div>
    </div>
    <section class="wrap other-guides">
        <h2 class="h-sec">More cost guides</h2>
        <div class="guide-list">
            <?php foreach(BW_GUIDES as $slug=>$o): if($slug===$key)continue;?>
            <a class="guide-row" href="<?=esc_url(bw_url('cost-guides/'.$slug))?>"><span><?=esc_html($o['short'])?></span><b><?=esc_html(bwt_guide_range($o))?></b><small><?=esc_html(bwt_guide_unit($o))?></small><?=bwt_icon('chevron-right',18)?></a>
            <?php endforeach?>
        </div>
    </section>
</article>
