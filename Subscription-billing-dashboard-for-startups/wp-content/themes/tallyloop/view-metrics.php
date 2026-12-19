<?php defined('ABSPATH') || exit;
$key=tlt_view()==='metric'?tlt_guide_key():'';
if(!$key):?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">SaaS metric calculators for subscription startups</h1>
        <p class="lead">Five free calculators for the numbers that come up in every board meeting. Each one shows the formula, explains what to leave out and cites 2025 benchmarks.</p>
    </div>
</section>
<section class="sec tight">
    <div class="wrap">
        <div class="calc-links big">
            <?php foreach(TL_GUIDES as $slug=>$g):?>
            <a href="<?=esc_url(tl_url('metrics/'.$slug))?>"><span class="cl-ico"><?=tlt_icon($g['icon'],24)?></span><b><?=esc_html($g['title'])?></b><span><?=esc_html($g['lede'])?></span><code><?=esc_html($g['formula'])?></code></a>
            <?php endforeach?>
        </div>
        <p class="fine">These calculators run in your browser. Nothing you type is sent anywhere.</p>
    </div>
</section>
<?php return; endif;
$g=TL_GUIDES[$key];
?>
<nav class="crumbs wrap" aria-label="Breadcrumb"><a href="<?=esc_url(tl_url('metrics'))?>">SaaS metric calculators</a><?=tlt_icon('chevron-right',16)?><span aria-current="page"><?=esc_html($g['short'])?></span></nav>
<section class="page-hero left">
    <div class="wrap guide-head">
        <h1 class="h-page"><?=esc_html($g['title'])?></h1>
        <p class="lead"><?=esc_html($g['lede'])?></p>
    </div>
</section>
<section class="sec tight">
    <div class="wrap calc-grid">
        <form class="calc" data-calc="<?=esc_attr($g['calc'])?>" onsubmit="return false">
            <h2>Your numbers</h2>
            <?php foreach($g['fields'] as [$f,$label,$def,$step,$pre,$suf]):?>
            <label class="field num-field"><span><?=esc_html($label)?></span>
                <span class="affix"><?php if($pre):?><i><?=esc_html($pre)?></i><?php endif?><input type="number" inputmode="decimal" min="0" step="<?=esc_attr($step)?>" name="<?=esc_attr($f)?>" value="<?=esc_attr($def)?>"><?php if($suf):?><i><?=esc_html($suf)?></i><?php endif?></span>
            </label>
            <?php endforeach?>
        </form>
        <div class="calc-out" aria-live="polite">
            <?php foreach($g['outputs'] as $i=>[$o,$label]):?>
            <div class="out<?=$i===0?' main':''?>"><span><?=esc_html($label)?></span><b data-out="<?=esc_attr($o)?>">–</b></div>
            <?php endforeach?>
            <p class="formula"><?=tlt_icon('calculator',18)?><span><?=esc_html($g['formula'])?></span></p>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap guide-body">
        <article class="prose">
            <?php foreach($g['body'] as [$h,$p]):?><h2><?=esc_html($h)?></h2><p><?=esc_html($p)?></p><?php endforeach?>
            <h2>Sources</h2>
            <ul class="sources"><?php foreach($g['sources'] as [$l,$u]):?><li><a href="<?=esc_url($u)?>" rel="noopener" target="_blank"><?=esc_html($l)?><?=tlt_icon('external-link',14)?></a></li><?php endforeach?></ul>
        </article>
        <aside class="guide-side">
            <div class="side-card">
                <h2>Stop calculating it by hand</h2>
                <p>Tallyloop works out <?=esc_html(strtolower($g['short']))?> from your real subscriptions every day.</p>
                <a class="btn primary block" href="<?=esc_url(tl_url('signup'))?>">Start free</a>
            </div>
            <nav class="side-card" aria-label="Other calculators">
                <h2>Other calculators</h2>
                <?php foreach(TL_GUIDES as $slug=>$o): if($slug===$key)continue;?>
                <a href="<?=esc_url(tl_url('metrics/'.$slug))?>"><?=tlt_icon($o['icon'],18)?><?=esc_html($o['title'])?></a>
                <?php endforeach?>
            </nav>
        </aside>
    </div>
</section>
