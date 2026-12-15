<?php
$topics=tt_compare_topics();
$topic=tt_topic();
$mark=fn($v)=>$v==='yes'?'<span class="yes">'.tt_icon('check',17).'<span class="sr">Yes</span></span>':($v==='part'?'<span class="part">'.tt_icon('circle-slash',16).'<span class="sr">Partly</span>Partly</span>':'<span class="no">'.tt_icon('x',16).'<span class="sr">No</span></span>');
if($topic && ($t=$topics[$topic]??null)):?>
<section class="page-hero">
    <div class="hero-sky soft" aria-hidden="true"><i class="blob b2"></i><i class="blob b3"></i></div>
    <div class="wrap narrow">
        <nav class="crumbs reveal" aria-label="Breadcrumb"><a href="<?=esc_url(home_url('/'))?>">Home</a><?=tt_icon('chevron-right',14)?><a href="<?=esc_url(tl_url('compare'))?>">Compare</a><?=tt_icon('chevron-right',14)?><span aria-current="page"><?=esc_html($t['short'])?></span></nav>
        <h1 class="split"><?=esc_html($t['title'])?></h1>
        <p class="lede reveal" style="--i:2"><?=esc_html($t['intro'])?></p>
    </div>
</section>
<section class="section pt0">
    <div class="wrap narrow">
        <div class="versus reveal">
            <div class="vs-side vs-us"><?=tt_mark(40)?><b>Tendlark</b></div>
            <span class="vs-badge">vs</span>
            <div class="vs-side"><span class="vs-ic"><?=tt_icon($t['icon'],24)?></span><b><?=esc_html($t['other'])?></b></div>
        </div>
        <div class="table-scroll reveal">
        <table class="compare-table vs-table">
            <thead><tr><th scope="col">What you need</th><th scope="col" class="hot">Tendlark</th><th scope="col"><?=esc_html($t['other'])?></th></tr></thead>
            <tbody><?php foreach($t['rows'] as $i=>[$label,$us,$them]):?><tr style="--r:<?=$i?>"><th scope="row"><?=esc_html($label)?></th><td class="hot"><?=$mark($us)?></td><td><?=$mark($them)?></td></tr><?php endforeach?></tbody>
        </table>
        </div>
        <div class="callout reveal"><?=tt_icon('info',20)?><p><b>When <?=esc_html(lcfirst($t['short']))?> is fine:</b> <?=esc_html($t['fine'])?></p></div>
        <h2 class="h3">Switching in three steps</h2>
        <ol class="steps-list"><?php foreach($t['switch'] as $i=>$s):?><li class="reveal" style="--i:<?=$i?>"><span><?=$i+1?></span><?=esc_html($s)?></li><?php endforeach?></ol>
        <div class="inline-cta reveal"><div><b>Try it with your own calendar.</b><p>14 days free on the Clinic plan. No card needed.</p></div><?=tt_cta()?></div>
        <h2 class="h3">Other comparisons</h2>
        <div class="link-cards"><?php foreach($topics as $slug=>$o): if($slug===$topic)continue;?><a class="link-card spot" href="<?=esc_url(tl_url('compare/'.$slug))?>"><?=tt_icon($o['icon'],20)?><span><?=esc_html($o['title'])?></span><?=tt_icon('arrow-up-right',16)?></a><?php endforeach?></div>
    </div>
</section>
<?php else:?>
<section class="page-hero">
    <div class="hero-sky soft" aria-hidden="true"><i class="blob b1"></i><i class="blob b2"></i></div>
    <div class="wrap narrow center">
        <p class="eyebrow reveal">Compare</p>
        <h1 class="split">Compare clinic scheduling <em>options, fairly.</em></h1>
        <p class="lede reveal" style="--i:2">Every way of running a clinic's appointments has a place. Here's where Tendlark fits, and where something else might suit you better.</p>
    </div>
</section>
<section class="section pt0">
    <div class="wrap">
        <div class="compare-cards">
        <?php $i=0; foreach($topics as $slug=>$t):?>
            <a class="cmp-card spot reveal" style="--i:<?=$i++?>" href="<?=esc_url(tl_url('compare/'.$slug))?>">
                <span class="cmp-top"><?=tt_mark(34)?><em>vs</em><span class="vs-ic"><?=tt_icon($t['icon'],22)?></span></span>
                <h2><?=esc_html($t['title'])?></h2>
                <p><?=esc_html($t['intro'])?></p>
                <span class="more">Read the comparison<?=tt_icon('arrow-right',16)?></span>
            </a>
        <?php endforeach?>
        </div>
    </div>
</section>
<?php endif;
