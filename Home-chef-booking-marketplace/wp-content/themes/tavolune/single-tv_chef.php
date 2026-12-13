<?php get_header(); the_post(); $c=tv_profile(get_post()); ?>
<main class="wrap inner">
<a class="back" href="<?=esc_url(home_url('/#explore'))?>">← Explore chefs</a>
<div class="profile">
    <section>
        <div class="bio">
            <div class="photo"><img src="<?=esc_url($c['img'])?>" alt="<?=esc_attr($c['name'])?>"><?php tv_save($c); ?></div>
            <div><p class="eyebrow"><?=esc_html($c['cuisine'])?> private chef</p><h1><?=esc_html($c['name'])?></h1>
            <p><?=esc_html($c['city'])?> · 2–<?=(int)$c['max']?> guests</p>
            <?php tv_rating($c); ?></div>
        </div>
        <p><?=nl2br(esc_html($c['bio']))?></p>
        <h2>Sample menu</h2>
        <ul class="menu-list"><?php foreach(preg_split('/\s*\|\s*|\R/',$c['menu']) as $dish) if(trim($dish)!=='') echo '<li>'.esc_html($dish).'</li>'; ?></ul>
        <h2 id="reviews">Guest reviews</h2>
        <?php foreach($c['reviews'] as $review): ?>
        <blockquote><b><?=esc_html(get_the_author_meta('display_name',$review->post_author))?> · <?=(int)get_post_meta($review->ID,'_tv_stars',true)?> / 5</b><p><?=esc_html($review->post_content)?></p></blockquote>
        <?php endforeach; if($c['demo']): ?><blockquote><?=esc_html($c['quote'])?><p>Sample review · 5 / 5</p></blockquote>
        <?php elseif(!$c['count']): ?><p>No reviews yet.</p><?php endif; ?>
    </section>
    <aside>
        <h2>$<?=(int)$c['price']?> <small>per guest</small></h2>
        <form id="request" data-price="<?=(int)$c['price']?>" data-id="<?=$c['id']?>" data-busy="<?=esc_attr(implode(',',tv_busy($c['id'])))?>">
            <div class="row"><label>Date<input name="date" type="date" min="<?=current_time('Y-m-d')?>" required></label>
            <label>Guests<input name="guests" type="number" min="2" max="<?=(int)$c['max']?>" value="2" required></label></div>
            <label>Notes for the chef<textarea name="message" rows="3" placeholder="Time, occasion or dietary requests"></textarea></label>
            <div class="total">Estimated total <b></b></div>
            <button class="btn">Request booking</button>
            <button class="chip" data-act="enquire" type="button">Message chef</button>
            <small>No payment now. Confirm the menu, time and payment directly with your chef.</small>
            <?php if($c['demo']) echo '<small>Demo profile. The site administrator receives these requests.</small>'; ?>
        </form>
    </aside>
</div>
</main>
<?php get_footer(); ?>
