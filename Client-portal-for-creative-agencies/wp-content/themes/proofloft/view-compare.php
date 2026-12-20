<?php defined('ABSPATH') || exit;
$topics=pft_compare_topics(); $slug=pft_route()['topic'];
if(!$slug): ?>
<section class="page-hero">
  <div class="wrap">
    <p class="eyebrow" data-reveal>Compare</p>
    <h1 class="display-sm" data-split>How Proofloft compares with <em>what you use now.</em></h1>
    <p class="lede" data-reveal style="--d:.4s">Most agencies run client reviews through email, a shared drive, a project board or a spreadsheet. Each works up to a point. Here is where that point is.</p>
  </div>
</section>
<section class="sec pt0">
  <div class="wrap topic-cards">
    <?php $i=0; foreach($topics as $k=>$t): ?>
      <a class="topic-card" href="<?php echo esc_url(pfl_url('compare/'.$k)); ?>" data-reveal style="--d:<?php echo $i++*0.08; ?>s" data-tilt>
        <span class="mono">Proofloft vs</span>
        <h2><?php echo esc_html($t['them']); ?></h2>
        <p><?php echo esc_html($t['lede']); ?></p>
        <span class="link-arrow">Read the comparison <?php echo pft_icon('arrow-right'); ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php return; endif;
$t=$topics[$slug]; ?>
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb" data-reveal><a href="<?php echo esc_url(pfl_url('compare')); ?>">Compare</a><?php echo pft_icon('chevron-right'); ?><span aria-current="page"><?php echo esc_html($t['them']); ?></span></nav>
    <h1 class="display-sm" data-split><?php echo esc_html($t['h1']); ?></h1>
    <p class="lede" data-reveal style="--d:.4s"><?php echo esc_html($t['lede']); ?></p>
  </div>
</section>
<section class="sec pt0">
  <div class="wrap">
    <div class="table-wrap" data-reveal>
      <table class="cmp vs">
        <thead><tr><th scope="col"></th><th scope="col"><?php echo pft_mark(20); ?> Proofloft</th><th scope="col"><?php echo esc_html($t['them']); ?></th></tr></thead>
        <tbody><?php foreach($t['rows'] as [$k,$a,$b]): ?><tr><th scope="row"><?php echo esc_html($k); ?></th><td class="us"><?php echo esc_html($a); ?></td><td><?php echo esc_html($b); ?></td></tr><?php endforeach; ?></tbody>
      </table>
    </div>
    <div class="two-col">
      <div class="card" data-reveal><h2 class="h3"><?php echo pft_icon('circle-check'); ?> Where <?php echo esc_html(lcfirst($t['them'])); ?> works fine</h2><ul class="ticks"><?php foreach($t['fine'] as $x): ?><li><?php echo pft_icon('check'); ?><?php echo esc_html($x); ?></li><?php endforeach; ?></ul></div>
      <div class="card card-warn" data-reveal style="--d:.1s"><h2 class="h3"><?php echo pft_icon('circle-alert'); ?> Where it starts to break</h2><ul class="ticks"><?php foreach($t['breaks'] as $x): ?><li><?php echo pft_icon('x'); ?><?php echo esc_html($x); ?></li><?php endforeach; ?></ul></div>
    </div>
  </div>
</section>
<?php if(!empty($t['faq'])): ?>
<section class="sec faq-sec">
  <div class="wrap faq-grid">
    <div data-reveal><p class="eyebrow">Questions</p><h2 class="h2">Switching, answered.</h2></div>
    <div class="faq" data-reveal><?php foreach($t['faq'] as $q): ?><details><summary><?php echo esc_html($q[0]); ?><?php echo pft_icon('plus'); ?></summary><p><?php echo esc_html($q[1]); ?></p></details><?php endforeach; ?></div>
  </div>
</section>
<?php endif; ?>
<section class="sec pt0"><div class="wrap"><p class="mono">Other comparisons</p><div class="chips-row"><?php foreach($topics as $k=>$o){ if($k!==$slug)echo '<a class="pill" href="'.esc_url(pfl_url('compare/'.$k)).'">vs '.esc_html(lcfirst($o['them'])).'</a>'; } ?></div></div></section>
