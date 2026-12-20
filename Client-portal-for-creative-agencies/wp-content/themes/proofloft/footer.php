<?php defined('ABSPATH') || exit; ?>
</main>
<footer class="site-foot">
  <div class="wrap">
    <div class="foot-cta" data-reveal>
      <p class="eyebrow">Ready when your next round is</p>
      <h2 class="foot-title">Send the work. Get the yes.</h2>
      <div class="row-btns">
        <a class="btn btn-red btn-lg" href="<?php echo esc_url(pfl_url('signup')); ?>" data-magnetic>Start your 14-day trial <?php echo pft_icon('arrow-right'); ?></a>
        <a class="btn btn-on-ink btn-lg" href="<?php echo esc_url(pfl_url('demo')); ?>">Book a 20-minute demo</a>
      </div>
    </div>
    <div class="foot-grid">
      <div class="foot-brand">
        <?php echo pft_logo(); ?>
        <p>The client portal for creative agencies. Share work, collect feedback on the exact spot, and keep a record of every approval.</p>
      </div>
      <nav aria-label="Product">
        <h3>Product</h3>
        <a href="<?php echo esc_url(home_url('/#how')); ?>">How it works</a>
        <a href="<?php echo esc_url(pfl_url('pricing')); ?>">Pricing</a>
        <a href="<?php echo esc_url(pfl_url('reviews')); ?>">Reviews</a>
        <a href="<?php echo esc_url(pfl_url('demo')); ?>">Book a demo</a>
      </nav>
      <nav aria-label="Who it's for">
        <h3>Who it's for</h3>
        <?php foreach(pft_for_topics() as $slug=>$t): ?><a href="<?php echo esc_url(pfl_url('for/'.$slug)); ?>"><?php echo esc_html(preg_replace('/^A client portal for /','',$t['h1'])); ?></a><?php endforeach; ?>
      </nav>
      <nav aria-label="Compare">
        <h3>Compare</h3>
        <?php foreach(pft_compare_topics() as $slug=>$t): ?><a href="<?php echo esc_url(pfl_url('compare/'.$slug)); ?>"><?php echo esc_html('vs '.lcfirst($t['them'])); ?></a><?php endforeach; ?>
      </nav>
    </div>
    <div class="foot-word" aria-hidden="true" data-letters>proofloft</div>
    <p class="foot-small">© <?php echo esc_html(wp_date('Y')); ?> Proofloft. A WordPress template. Sample agencies, people and reviews on this site are fictional.</p>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
