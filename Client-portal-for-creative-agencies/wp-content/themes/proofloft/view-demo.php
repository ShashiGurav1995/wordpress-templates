<?php defined('ABSPATH') || exit;
$booked=isset($_GET['booked'])?pfl_demo_by_token(sanitize_text_field(wp_unslash($_GET['booked']))):null;
?>
<section class="page-hero">
  <div class="wrap split">
    <div>
      <p class="eyebrow" data-reveal>Book a demo</p>
      <h1 class="display-sm" data-split>Twenty minutes. <em>Your first project, set up.</em></h1>
      <p class="lede" data-reveal style="--d:.4s">We'll share a screen, add one of your real clients and walk through a review round together. Bring a piece of work you're about to send.</p>
      <ul class="ticks" data-reveal style="--d:.5s">
        <li><?php echo pft_icon('check'); ?>A video call with someone who has run an agency</li>
        <li><?php echo pft_icon('check'); ?>Your workspace, client and first proof, set up live</li>
        <li><?php echo pft_icon('check'); ?>No sales deck, no follow-up sequence</li>
      </ul>
    </div>
    <div class="card form-card" data-reveal="scale" style="--d:.2s">
      <?php if($booked&&pfl_meta($booked,'state')==='booked'): ?>
        <div class="booked">
          <span class="booked-ico"><?php echo pft_icon('calendar-check'); ?></span>
          <h2 class="h3">You're booked</h2>
          <p><strong><?php echo esc_html(wp_date('l j F, g:i a T',(int)pfl_meta($booked,'slot'))); ?></strong></p>
          <p class="muted">We've emailed <?php echo esc_html(pfl_meta($booked,'email')); ?> with the details. Can't make it any more?</p>
          <form method="post" action="<?php echo esc_url(pfl_url('demo')); ?>"><?php echo pft_form('demo_cancel'); ?><input type="hidden" name="token" value="<?php echo esc_attr(pfl_meta($booked,'token')); ?>"><button class="btn btn-ghost" data-confirm="Cancel this demo call?">Cancel the call</button></form>
        </div>
      <?php elseif(isset($_GET['cancelled'])||$booked): ?>
        <div class="booked"><h2 class="h3">Your call is cancelled</h2><p class="muted">The time is free again. Pick another below whenever suits.</p><a class="btn btn-ink" href="<?php echo esc_url(pfl_url('demo')); ?>">Pick a new time</a></div>
      <?php else: ?>
        <?php echo pft_error_box(); ?>
        <form method="post" action="<?php echo esc_url(pfl_url('demo')); ?>" class="form" data-slots>
          <?php echo pft_form('demo_book',pft_human_fields()); ?>
          <fieldset class="slots"><legend>Pick a time <small>(<?php echo esc_html(wp_date('T')); ?>)</small></legend>
            <div class="slot-days">
              <?php $first=true; foreach(pfl_demo_slots() as $day=>$times): $dt=new DateTimeImmutable($day,wp_timezone()); ?>
                <div class="slot-day">
                  <p><b><?php echo esc_html($dt->format('D')); ?></b><span><?php echo esc_html($dt->format('j M')); ?></span></p>
                  <?php foreach($times as $ts=>$taken): ?>
                    <label class="slot<?php echo $taken?' taken':''; ?>"><input type="radio" name="slot" value="<?php echo (int)$ts; ?>" <?php disabled($taken); checked((int)pfl_old('slot'),$ts); ?> required><span><?php echo esc_html(wp_date('g:i a',$ts)); ?></span></label>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <div class="grid-2">
            <label class="field"><span>Your name</span><input name="your_name" required autocomplete="name" value="<?php echo esc_attr(pfl_old('your_name')); ?>"></label>
            <label class="field"><span>Work email</span><input type="email" name="email" required autocomplete="email" value="<?php echo esc_attr(pfl_old('email')); ?>"></label>
            <label class="field"><span>Agency</span><input name="f_agency" autocomplete="organization" value="<?php echo esc_attr(pfl_old('f_agency')); ?>"></label>
            <label class="field"><span>Team size</span><select name="team_size"><?php foreach(['Just me','2–5','6–15','16–40','40+'] as $s): ?><option <?php selected(pfl_old('team_size'),$s); ?>><?php echo esc_html($s); ?></option><?php endforeach; ?></select></label>
          </div>
          <label class="field"><span>Anything we should know? <small>Optional</small></span><textarea name="notes" rows="2"><?php echo esc_textarea(pfl_old('notes')); ?></textarea></label>
          <button class="btn btn-red btn-block" data-magnetic>Book the call</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>
