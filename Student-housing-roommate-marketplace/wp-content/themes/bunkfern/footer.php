</main>
<footer class="site-foot">
<div class="wrap">
<div class="foot-grid">
<div class="stack">
<a class="brand" href="<?=esc_url(home_url('/'))?>"><?=bk_logo(36)?><span>Roomivy</span></a>
<p class="muted">Verified student rooms and compatible roommates near Boston campuses. No student fees.</p>
</div>
<?php if(bk_market()): ?>
<nav aria-label="Students"><h4>Students</h4><a href="<?=bk_link()?>#results">Find rooms</a><a href="<?=bk_link('roommates')?>">Find roommates</a><a href="<?=bk_link('how-it-works')?>">How booking works</a><a href="<?=bk_link('saved')?>">Saved rooms</a><a href="<?=bk_link('compare')?>">Compare rooms</a></nav>
<nav aria-label="Hosts"><h4>Hosts</h4><a href="<?=esc_url(add_query_arg('role','host',bf_url('join')))?>">List your room</a><a href="<?=bk_link('how-it-works')?>#hosts">Hosting guide</a><a href="<?=bk_link('account')?>">Host dashboard</a></nav>
<nav aria-label="Guides"><h4>Guides</h4><a href="<?=bk_link('room-prices')?>">Boston room prices</a><a href="<?=bk_link('room-reviews')?>">Room reviews</a><?php foreach(array_slice(BF_AREAS,0,3) as $a): ?><a href="<?=esc_url(add_query_arg('area',$a,bf_url()))?>#results">Rooms in <?=esc_html($a)?></a><?php endforeach; ?></nav>
<?php endif; ?>
</div>
<div class="between muted foot-base"><small>© <?=esc_html(wp_date('Y'))?> Roomivy · Boston, MA</small>
<?php if(get_option('bf_demo')): ?><small>Demo site · Sample hosts, rooms, verification badges and reviews are fictional.</small><?php endif; ?></div>
</div>
</footer>
<div class="toast" role="status" aria-live="polite" hidden></div>
<?php wp_footer(); ?>
</body></html>
