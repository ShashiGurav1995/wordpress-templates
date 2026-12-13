<?php defined('ABSPATH') || exit; the_post(); $page=rb_screen(); ?>
<main class="wrap section guide"><a class="back" href="<?=esc_url(rb_url())?>"><?=rb_icon('arrow-left')?>All services</a>
<h1><?php the_title(); ?></h1><?php the_content(); ?>
<?php if($page==='pricing'){ ?>
<p>Compare prices per person in euros. Select a service to check its access details and see the total for your group. Providers collect payment directly.</p>
<?php foreach(rb_activities(['sort'=>'price']) as $item){$id=$item->ID; ?>
<a class="price-row" href="<?=esc_url(get_permalink($id))?>"><img alt="" src="<?=esc_url(rb_photo($id))?>"><span><?=esc_html($item->post_title)?><small><?=esc_html(rb_meta($id,'city').' · '.rb_duration(rb_meta($id,'duration')).' · Up to '.rb_meta($id,'capacity'))?></small><small><?=esc_html(implode(' · ',(array)rb_meta($id,'features')))?></small></span><b><?=rb_price($id)?></b><?=rb_icon('arrow-right')?></a>
<?php } ?>
<?php }elseif($page==='reviews'){ ?>
<div class="reviews"><?php if(!rb_reviews())echo '<p>No published reviews yet.</p>';
foreach(rb_reviews() as $review){$id=$review->comment_post_ID; ?>
<blockquote><a class="link" href="<?=esc_url(get_permalink($id))?>"><?=esc_html(get_the_title($id))?></a>
<p><?=esc_html($review->comment_content)?></p>
<strong><?=esc_html($review->comment_author)?></strong> <span class="stars"><?=str_repeat('★',min(5,absint(get_comment_meta($review->comment_ID,'rb_stars',true))))?></span><?=rb_meta($id,'demo')?' · Demo':''?></blockquote>
<?php } ?></div>
<?php }else{ ?>
<h2>1. Find a service that fits</h2><p>Search by destination, date or access need. Check the provider’s description for measurements, routes and limitations. <a class="link" href="<?=esc_url(rb_url('pricing'))?>">Compare prices</a> or <a class="link" href="<?=esc_url(rb_url('reviews'))?>">read traveler reviews</a>.</p>
<h2>2. Check details with the provider</h2><p>Sign in as a traveler. Select a service and send an enquiry to check anything essential, such as ramp width or the language used on a tour. Access details come from providers. Share only what they need to plan your visit.</p>
<h2>3. Request a booking</h2><p>Choose one date and your group size, check the total and send the request. Your booking is confirmed when the provider accepts it in Messages &amp; bookings. Agree on timing, cancellation terms and payment directly with the provider. Roambrio collects no payment.</p>
<h2>4. Manage your trip</h2><p>Open My account to read replies, cancel a request or see confirmed bookings. Once the provider marks a service complete, you can leave a rating and review for moderation.</p>
<a class="btn" href="<?=esc_url(rb_url())?>">Find a service <?=rb_icon('arrow-right')?></a>
<?php } ?></main>
