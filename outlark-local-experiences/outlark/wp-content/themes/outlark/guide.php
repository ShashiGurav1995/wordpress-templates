<?php the_post();$s=ol_screen(); ?>
<main class="wrap section guide">
<h1><?php the_title(); ?></h1>
<?php the_content();
if($s==='booking'){ ?>
<div class="split">
<div><h2>1. Pick a place and date</h2>
<p>Search Lisbon, Sintra or Cascais. Add a date and group size to see experiences with enough open spots. Save favorites with the heart button.</p>
<h2>2. Get to know your host</h2><p>Compare <a class="link" href="<?=esc_url(ol_url('pricing'))?>">prices per person</a>, read <a class="link" href="<?=esc_url(ol_url('reviews'))?>">guest reviews</a> and check what’s included. Sign up as a guest to ask the host questions before you book.</p>
<h2>3. Request your spots</h2><p>Select a day and group size. Review the total in euros and send your request. Seats are reserved once the host accepts. Check Messages & bookings to confirm timing, accessibility, payment and cancellation terms directly with your host.</p>
<a class="btn orange" href="<?=esc_url(ol_url())?>">Find an experience <?=ol_icon('arrow-right')?></a>
</div><img class="portfolio" src="<?=esc_url(OL_MARKET.'photos/113.jpg')?>" alt="Alfama, Lisbon"></div>
<?php }elseif($s==='pricing'){ ?>
<p>Compare local experiences by price per guest, duration and group size. Open any listing to calculate the total for your party.</p>
<?php foreach(ol_categories() as $cat=>$icon){$items=ol_activities(['category'=>$cat,'sort'=>'price']);if(!$items)continue; ?>
<h2><?=esc_html($cat)?></h2>
<?php foreach($items as $p){$id=$p->ID; ?><a class="price-row" href="<?=esc_url(get_permalink($p))?>"><img src="<?=esc_url(ol_photo($id))?>" alt="" loading="lazy"><span><?=esc_html($p->post_title)?><small><?=esc_html(ol_meta($id,'city').' · '.ol_duration(ol_meta($id,'duration')).' · Up to '.ol_meta($id,'capacity'))?></small></span><b><?=ol_price($id)?></b><?=ol_icon('arrow-right')?></a><?php } } ?>
<?php }else{ ?>
<p>Guests can leave feedback after a completed booking. Site administrators review submissions before publication.</p>
<div class="reviews">
<?php foreach(ol_reviews() as $c){$id=$c->comment_post_ID; ?>
<blockquote class="panel"><a href="<?=esc_url(get_permalink($id))?>"><h3><?=esc_html(get_the_title($id))?> <?=ol_icon('arrow-up-right')?></h3></a><small><?=esc_html(ol_meta($id,'city'))?> <?=ol_meta($id,'demo')?'· Example':''?></small><p><?=esc_html($c->comment_content)?></p><strong><?=esc_html($c->comment_author)?></strong> <span class="stars"><?=str_repeat('★',min(5,absint(get_comment_meta($c->comment_ID,'ol_stars',true))))?></span></blockquote>
<?php } ?>
</div>
<?php } ?>
</main>
