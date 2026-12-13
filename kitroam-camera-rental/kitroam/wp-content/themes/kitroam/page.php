<?php get_header(); the_post();
$slug=get_post_field('post_name');
if($slug==='explore'): ?>
    <div class="explore-search"><div class="wrap"><?php kr_search_form(); ?></div></div>
    <?php kr_categories();
    $items=kr_catalog(); ?>
    <section class="wrap block">
        <div class="row title"><h1><?=esc_html(kr_get('gear_type')?:'All gear')?> <small>(<?=count($items)?>)</small></h1>
            <a href="<?=esc_url(kr_url('explore'))?>">Reset filters <?=kr_icon('x',17)?></a></div>
        <?php if(array_filter(kr_dates())&&!kr_days(...array_values(kr_dates()))):?><p>Choose both dates, with pickup today or later and return on or after pickup.</p><?php endif;?>
        <?php kr_grid($items);?>
    </section>
<?php else: ?>
<div class="wrap body">
<?php switch($slug):
    case 'join': case 'login': kr_auth($slug==='join');break;
    case 'account':kr_account();break;
    case 'list-gear':kr_new_listing();break;
    case 'saved': ?>
        <h1>Saved gear</h1><p>Favorites saved on this device.</p>
        <div id="favorites" hidden><?php kr_grid(kr_posts()); ?></div>
        <div id="none-saved" class="empty" hidden><p>Tap the heart on a listing to save it here.</p><a class="btn yellow" href="<?=esc_url(kr_url('explore'))?>">Find gear</a></div>
    <?php break;
    case 'owner':
        $uid=absint(kr_get('person'));
        if(!$uid||!kr_owner($uid)){echo '<h1>Owner unavailable</h1>';break;} ?>
        <h1>Owner profile</h1><?php kr_person($uid); ?>
        <h2>Available gear</h2><?php kr_grid(kr_posts('kr_gear',['author'=>$uid]));?>
    <?php break;
    case 'reviews': ?>
        <div class="reading"><h1>Camera gear rental reviews</h1><p>Renters can leave a rating and review after the owner confirms the return.</p>
        <?php kr_review_list();?></div>
    <?php break;
    case 'pricing': ?>
        <div class="reading"><h1>Camera gear rental pricing</h1>
        <p>Compare daily and seven-day rates in US dollars. Owners set their own prices. Pickup and return each count as a rental day, so Friday to Sunday costs three days.</p>
        <table><thead><tr><th>Gear</th><th>1 day</th><th>7 days</th></tr></thead><tbody>
        <?php foreach(kr_posts() as $p):$rate=(int)kr_meta($p->ID,'price');?>
            <tr><td><a class="under" href="<?=esc_url(get_permalink($p))?>"><?=esc_html($p->post_title)?></a></td><td>$<?=$rate?></td><td>$<?=$rate*7?></td></tr>
        <?php endforeach;?></tbody></table></div>
    <?php break;
    case 'how':?>
        <div class="reading">
            <h1>How Kitroam works</h1>
            <p>Rent camera gear directly from local photographers and filmmakers.</p>
            <h2>1. Find gear for your shoot</h2><p>Search by model, city and dates. Compare daily rates and renter reviews. Check what comes with each kit and message the owner about anything you need.</p>
            <h2>2. Request your dates</h2><p>Choose pickup and return dates, check your total and send a request. Open Messages &amp; bookings in your account to see the owner’s reply. A booking is confirmed only after the owner accepts.</p>
            <h2>3. Meet the owner</h2><p>Agree on a meeting place and payment method in your conversation. Inspect the gear together and pay the owner directly at pickup. Kitroam does not process payments or provide insurance.</p>
            <h2>4. Return and review</h2><p>Bring the complete kit back on time. Once the owner marks it returned, you can rate the gear in your booking thread.</p>
            <a href="<?=esc_url(kr_url('explore'))?>" class="btn yellow">Browse gear</a>
            <h2>Want to rent out your own gear?</h2><p>Add a photo, pickup area, daily price and kit details. An administrator reviews each new listing. Once published, it’s yours to manage through the booking inbox.</p>
            <a href="<?=esc_url(kr_url('list-gear'))?>" class="btn black">List your gear</a>
        </div>
    <?php break;
    default: ?><h1><?php the_title();?></h1><?php the_content();
endswitch;?>
</div>
<?php endif;get_footer(); ?>
