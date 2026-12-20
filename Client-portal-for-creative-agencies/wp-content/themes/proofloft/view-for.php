<?php defined('ABSPATH') || exit;
$topics=pft_for_topics(); $slug=pft_route()['topic'];
if(!$slug): ?>
<section class="page-hero">
  <div class="wrap">
    <p class="eyebrow" data-reveal>Who it's for</p>
    <h1 class="display-sm" data-split>A client portal for <em>every kind of studio.</em></h1>
    <p class="lede" data-reveal style="--d:.4s">Proofloft fits small and mid-sized agencies that make visual work and need clients to say yes to it. Start narrow, with one client and one project, and grow from there.</p>
  </div>
</section>
<section class="sec pt0">
  <div class="wrap who-grid big">
    <?php $i=0; foreach($topics as $k=>$t): ?>
      <a class="who-card" href="<?php echo esc_url(pfl_url('for/'.$k)); ?>" data-reveal style="--d:<?php echo $i++*0.08; ?>s">
        <span class="who-img"><?php echo pft_photo($t['photo'][0],$t['photo'][1],'data-parallax'); ?></span>
        <span class="who-txt"><b><?php echo esc_html(ucfirst(preg_replace('/^A client portal for /','',$t['h1']))); ?></b><?php echo pft_icon('arrow-up-right'); ?></span>
        <span class="who-sub"><?php echo esc_html($t['lede']); ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php return; endif;
$t=$topics[$slug]; ?>
<section class="page-hero">
  <div class="wrap split">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb" data-reveal><a href="<?php echo esc_url(pfl_url('for')); ?>">Who it's for</a><?php echo pft_icon('chevron-right'); ?><span aria-current="page"><?php echo esc_html(ucfirst(preg_replace('/^A client portal for /','',$t['h1']))); ?></span></nav>
      <h1 class="display-sm" data-split><?php echo esc_html($t['h1']); ?></h1>
      <p class="lede" data-reveal style="--d:.4s"><?php echo esc_html($t['lede']); ?></p>
      <div class="row-btns" data-reveal style="--d:.5s"><a class="btn btn-red" href="<?php echo esc_url(pfl_url('signup')); ?>" data-magnetic>Start free trial</a><a class="btn btn-ghost" href="<?php echo esc_url(pfl_url('demo')); ?>">Book a demo</a></div>
    </div>
    <figure class="photo-frame" data-reveal="wipe"><?php echo pft_photo($t['photo'][0],$t['photo'][1],'data-parallax'); ?><span class="crop tl"></span><span class="crop br"></span></figure>
  </div>
</section>
<section class="sec">
  <div class="wrap two-col">
    <div data-reveal><p class="eyebrow">Sound familiar?</p><h2 class="h2">What slows these projects down</h2></div>
    <ul class="pain-list" data-reveal style="--d:.1s"><?php foreach($t['pains'] as $i=>$p): ?><li style="--i:<?php echo $i; ?>"><?php echo pft_icon('x'); ?><?php echo esc_html($p); ?></li><?php endforeach; ?></ul>
  </div>
</section>
<section class="sec ink">
  <div class="wrap">
    <div class="sec-head" data-reveal><p class="eyebrow">How it runs in Proofloft</p><h2 class="h2">Three stages, one page per piece of work.</h2></div>
    <ol class="flow"><?php foreach($t['flow'] as $i=>[$h,$d]): ?><li data-reveal style="--d:<?php echo $i*0.12; ?>s"><span class="mono">0<?php echo $i+1; ?></span><h3><?php echo esc_html($h); ?></h3><p><?php echo esc_html($d); ?></p></li><?php endforeach; ?></ol>
  </div>
</section>
<section class="sec faq-sec">
  <div class="wrap faq-grid">
    <div data-reveal><p class="eyebrow">Questions</p><h2 class="h2">Asked by studios like yours.</h2></div>
    <div class="faq" data-reveal><?php foreach($t['faq'] as $q): ?><details><summary><?php echo esc_html($q[0]); ?><?php echo pft_icon('plus'); ?></summary><p><?php echo esc_html($q[1]); ?></p></details><?php endforeach; ?></div>
  </div>
</section>
<section class="sec pt0"><div class="wrap"><p class="mono">Also built for</p><div class="chips-row"><?php foreach($topics as $k=>$o){ if($k!==$slug)echo '<a class="pill" href="'.esc_url(pfl_url('for/'.$k)).'">'.esc_html(ucfirst(preg_replace('/^A client portal for /','',$o['h1']))).'</a>'; } ?></div></div></section>
