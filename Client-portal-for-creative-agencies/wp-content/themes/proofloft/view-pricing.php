<?php defined('ABSPATH') || exit; ?>
<section class="page-hero">
  <div class="wrap center">
    <p class="eyebrow" data-reveal>Pricing</p>
    <h1 class="display-sm" data-split>Pay for your team. <em>Clients are free.</em></h1>
    <p class="lede center" data-reveal style="--d:.4s">Every plan has unlimited proofs, versions and client logins. Start with 14 days free on any plan, no card needed.</p>
    <div class="cycle" data-cycle data-reveal style="--d:.5s" role="radiogroup" aria-label="Billing cycle">
      <button type="button" role="radio" aria-checked="true" data-c="month">Monthly</button>
      <button type="button" role="radio" aria-checked="false" data-c="year">Yearly <span class="save">2 months free</span></button>
      <span class="cycle-thumb" aria-hidden="true"></span>
    </div>
  </div>
</section>
<section class="sec pt0">
  <div class="wrap plans">
    <?php $i=0; foreach(PFL_PLANS as $k=>$p): ?>
      <article class="plan<?php echo $k==='studio'?' plan-hot':''; ?>" data-reveal style="--d:<?php echo $i++*0.1; ?>s" data-tilt>
        <?php if($k==='studio'): ?><span class="plan-flag">Most agencies pick this</span><?php endif; ?>
        <h2 class="plan-name"><?php echo esc_html($p['label']); ?></h2>
        <p class="plan-blurb"><?php echo esc_html($p['blurb']); ?></p>
        <p class="plan-price"><span class="cur">$</span><span class="num" data-month="<?php echo (int)$p['month']; ?>" data-year="<?php echo (int)round($p['month']*10/12); ?>"><?php echo (int)$p['month']; ?></span><span class="per">/month</span></p>
        <p class="plan-bill" data-month="Billed monthly" data-year="<?php echo esc_attr(pfl_money($p['month']*10).' billed yearly'); ?>">Billed monthly</p>
        <a class="btn <?php echo $k==='studio'?'btn-red':'btn-ink'; ?> btn-block" href="<?php echo esc_url(pfl_url('signup',['plan'=>$k])); ?>" data-magnetic>Start free on <?php echo esc_html($p['label']); ?></a>
        <ul class="ticks"><?php foreach($p['points'] as $pt): ?><li><?php echo pft_icon('check'); ?><?php echo esc_html($pt); ?></li><?php endforeach; ?></ul>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<section class="sec">
  <div class="wrap">
    <div class="sec-head" data-reveal><p class="eyebrow">Side by side</p><h2 class="h2">What each plan includes</h2></div>
    <div class="table-wrap" data-reveal>
      <table class="cmp">
        <thead><tr><th scope="col">Feature</th><?php foreach(PFL_PLANS as $p): ?><th scope="col"><?php echo esc_html($p['label']); ?></th><?php endforeach; ?></tr></thead>
        <tbody>
          <?php
          $yes=pft_icon('check','yes').'<span class="sr">Included</span>'; $no='<span class="no" aria-hidden="true">–</span><span class="sr">Not included</span>';
          $rows=[
            ['Agency seats',fn($p)=>esc_html($p['seats'])],
            ['Client companies',fn($p)=>$p['clients']?esc_html($p['clients']):'Unlimited'],
            ['Client logins',fn($p)=>'Unlimited, free'],
            ['Proofs, versions, comments',fn($p)=>'Unlimited'],
            ['Pinned comments and internal notes',fn($p)=>$yes],
            ['Roles: owner, account manager, creative, client',fn($p)=>$yes],
            ['Dashboard, in-app and email alerts',fn($p)=>$yes],
            ['Portal accent color and welcome note',fn($p)=>$p['brand']?$yes:$no],
            ['CSV export of approvals',fn($p)=>$p['export']?$yes:$no],
            ['Uploads per file',fn($p)=>PFL_MAX_UPLOAD.' MB, or any link'],
          ];
          foreach($rows as [$label,$fn]): ?>
            <tr><th scope="row"><?php echo esc_html($label); ?></th><?php foreach(PFL_PLANS as $p): ?><td><?php echo $fn($p); ?></td><?php endforeach; ?></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<section class="sec faq-sec">
  <div class="wrap faq-grid">
    <div data-reveal><p class="eyebrow">Billing questions</p><h2 class="h2">Plain answers about money.</h2><p class="muted">Prices are in US dollars, before any sales tax.</p></div>
    <div class="faq" data-reveal style="--d:.1s">
      <?php foreach(pft_pricing_faq() as $q): ?><details><summary><?php echo esc_html($q[0]); ?><?php echo pft_icon('plus'); ?></summary><p><?php echo esc_html($q[1]); ?></p></details><?php endforeach; ?>
    </div>
  </div>
</section>
