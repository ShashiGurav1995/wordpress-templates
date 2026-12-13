<?php get_header(); the_post(); $id=get_the_ID(); $uid=(int)get_post_field('post_author',$id); ?>
<div class="wrap body">
    <a class="back" href="<?=esc_url(kr_url('explore',array_filter(kr_dates())))?>"><?=kr_icon('arrow-left',18)?> Browse gear</a>
    <div class="detail">
        <div><div class="shot large <?=kr_meta($id,'sample')?'studio':''?>"><img src="<?=esc_url(kr_image($id))?>" alt="<?=esc_attr(get_the_title())?>"><?php kr_save_button($id);?></div>
        <section class="about-gear"><h2>About this gear</h2><?php the_content();?>
        <h2>Gear owner</h2><?php kr_person($uid);?></section></div>
        <aside class="panel">
            <div class="row"><small><?=esc_html(kr_meta($id,'type'))?></small><a href="#reviews"><?=kr_rating_html($id)?></a></div>
            <h1><?php the_title();?></h1>
            <div class="place"><?=kr_icon('map-pin',17)?><?=esc_html(kr_meta($id,'city'))?></div>
            <p class="daily"><strong>$<?=esc_html(kr_meta($id,'price'))?></strong> / day</p>
            <?php if($uid===get_current_user_id()): ?>
                <a class="btn black" href="<?=esc_url(kr_url('account'))?>">Manage rentals</a>
            <?php else: ?>
            <form method="post" class="stack booking" data-rate="<?=(int)kr_meta($id,'price')?>">
                <?php kr_fields('request',$id); ?>
                <div class="pair"><?php kr_date_fields();?></div>
                <output>Select dates to see your rental total.</output>
                <label>Message to owner<textarea name="message" placeholder="Tell the owner about your shoot or ask a question." rows="3" maxlength="1600"></textarea></label>
                <button class="btn yellow" name="kind" value="booking">Request to book</button>
                <button class="btn outline" name="kind" value="enquiry"><?=kr_icon('messages-square',18)?>Message owner</button>
                <small>Pay the owner at pickup. Both dates count toward the total.<?=is_user_logged_in()?'':' Log in to send a request.'?></small>
            </form>
            <?php endif; ?>
        </aside>
    </div>
    <section id="reviews"><h2>Renter reviews</h2><?php kr_review_list($id);?></section>
</div>
<?php get_footer(); ?>
