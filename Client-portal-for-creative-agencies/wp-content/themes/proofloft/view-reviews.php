<?php defined('ABSPATH') || exit;
$all=get_posts(['post_type'=>'pfl_review','post_status'=>'publish','numberposts'=>60]);
$real=pft_real_reviews();
$avg=$real?round(array_sum(array_map(fn($x)=>(int)pfl_meta($x,'rating',5),$real))/count($real),1):0;
$can=is_user_logged_in()&&pfl_ws();
$flash=pfl_take_flash();
?>
<section class="page-hero">
  <div class="wrap">
    <p class="eyebrow" data-reveal>Reviews</p>
    <h1 class="display-sm" data-split>Reviews from the agencies <em>using Proofloft.</em></h1>
    <p class="lede" data-reveal style="--d:.4s">Only people with a Proofloft workspace can post a review, and our team checks each one before it appears.
      <?php if($real): ?>Average rating: <strong><?php echo esc_html($avg); ?> out of 5</strong> from <?php echo count($real); ?> <?php echo count($real)===1?'review':'reviews'; ?>.<?php endif; ?></p>
  </div>
</section>
<section class="sec pt0">
  <div class="wrap">
    <?php if(!$all): ?><p class="empty">No reviews yet. Be the first.</p><?php else: ?>
    <div class="masonry">
      <?php foreach($all as $i=>$rv): ?>
        <figure class="quote" data-reveal style="--d:<?php echo ($i%3)*0.08; ?>s">
          <?php echo pft_stars((int)pfl_meta($rv,'rating',5)); ?>
          <blockquote><p><strong><?php echo esc_html($rv->post_title); ?></strong></p><p><?php echo esc_html($rv->post_content); ?></p></blockquote>
          <figcaption><?php echo esc_html(pfl_meta($rv,'role').', '.pfl_meta($rv,'agency')); ?> · <?php echo esc_html(get_the_date('M Y',$rv)); ?><?php if(pfl_is_sample($rv)): ?> <span class="tag">Sample review</span><?php endif; ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
    <?php if(array_filter($all,'pfl_is_sample')): ?><p class="note"><?php echo pft_icon('circle-alert'); ?> Reviews marked "Sample review" are fictional examples that ship with this template. They're never counted in the rating or shown to search engines.</p><?php endif; ?>
    <?php endif; ?>
  </div>
</section>
<section class="sec" id="write">
  <div class="wrap narrow">
    <div class="card form-card" data-reveal>
      <h2 class="h3">Write a review</h2>
      <?php if($flash): ?><div class="notice notice-<?php echo esc_attr($flash[1]); ?>" role="status"><?php echo pft_icon('circle-check'); ?><span><?php echo esc_html($flash[0]); ?></span></div><?php endif; ?>
      <?php if(!$can): ?>
        <p class="muted">Reviews come from people who use a Proofloft workspace. <a href="<?php echo esc_url(pfl_url('login',['redirect_to'=>pfl_url('reviews').'#write'])); ?>">Log in</a> to write one.</p>
      <?php else: ?>
        <?php echo pft_error_box(); ?>
        <form method="post" action="<?php echo esc_url(pfl_url('reviews')); ?>#write" class="form">
          <?php echo pft_form('review_submit'); ?>
          <fieldset class="rate"><legend>Your rating</legend>
            <?php for($s=5;$s>=1;$s--): ?><input type="radio" id="r<?php echo $s; ?>" name="rating" value="<?php echo $s; ?>" <?php checked((int)pfl_old('rating',5),$s); ?>><label for="r<?php echo $s; ?>" title="<?php echo $s; ?> stars">★<span class="sr"><?php echo $s; ?> stars</span></label><?php endfor; ?>
          </fieldset>
          <label class="field"><span>Headline</span><input name="headline" maxlength="90" value="<?php echo esc_attr(pfl_old('headline')); ?>" placeholder="The one-line version"></label>
          <label class="field"><span>Your review</span><textarea name="review_body" rows="5" required minlength="30"><?php echo esc_textarea(pfl_old('review_body')); ?></textarea></label>
          <button class="btn btn-ink">Send for checking</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>
