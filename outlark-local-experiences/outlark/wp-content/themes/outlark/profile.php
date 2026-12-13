<?php
the_post();$id=get_the_ID();$cap=(int)ol_meta($id,'capacity');$day=ol_get('trip_date');
$guests=max(1,min($cap,absint(ol_get('guests'))));$slots=ol_remaining($id,$day);
$days=ol_meta($id,'days')?:range(1,7);$host=ol_meta($id,'host');
$when=implode(', ',array_map(fn($d)=>['Mon','Tue','Wed','Thu','Fri','Sat','Sun'][$d-1],$days));
?>
<main class="wrap section">
<a class="back" href="<?=esc_url(ol_url())?>"><?=ol_icon('arrow-left')?> All experiences</a>
<div class="between"><h1><?php the_title(); ?></h1><button class="save circle" aria-label="Save activity" data-save="<?=$id?>" aria-pressed="false"><?=ol_icon('heart')?></button></div>
<div class="facts"><a href="#reviews"><?php ol_card_score($id); ?></a>
<span><?=ol_icon('map-pin')?><?=esc_html(ol_meta($id,'city'))?></span><span><?=ol_icon('clock')?><?=ol_duration(ol_meta($id,'duration'))?></span><span><?=ol_icon('users')?>Up to <?=$cap?></span></div>
<div class="split">
<div class="bio">
<img class="portfolio" src="<?=esc_url(ol_photo($id))?>" alt="<?=esc_attr(get_the_title())?>">
<h2>What you’ll do</h2><?php the_content(); ?>
<div class="host"><span><?=esc_html(mb_substr($host,0,1))?></span><div><h3>Meet <?=esc_html($host)?></h3><p><?=nl2br(esc_html(ol_meta($id,'bio')))?></p>
<a class="link" href="<?=esc_url(ol_url('activities',['local_host'=>$id]))?>">View host profile</a></div></div>
<section id="reviews"><h2>Guest reviews</h2>
<?php if(!ol_reviews($id))echo '<p>No reviews yet.</p>';
foreach(ol_reviews($id) as $c){ ?><blockquote><strong><?=esc_html($c->comment_author)?></strong> <span class="stars"><?=str_repeat('★',min(5,absint(get_comment_meta($c->comment_ID,'ol_stars',true))))?></span><p><?=esc_html($c->comment_content)?></p></blockquote><?php } ?>
</section></div>
<aside class="panel sticky" id="enquire">
<h2><?=ol_price($id)?> <small>/ person</small></h2>
<p><?=count($days)===7?'Every day':esc_html($when)?> · <?=esc_html(ol_duration(ol_meta($id,'duration')))?></p>
<?php if(ol_meta($id,'demo'))echo '<p class="fine">Example listing and reviews. The administrator handles demo requests.</p>'; ?>
<?php if(ol_is_host() || get_current_user_id()==get_the_author_meta('ID')){ ?>
<p>Sign in with a guest account to send a message or request a booking.</p>
<?php }else{ ?>
<form class="stack booking" method="post" action="<?=ol_action_url()?>" data-price="<?=absint(ol_meta($id,'price'))?>" data-spots="<?=esc_url(rest_url('outlark/v1/spots/'.$id))?>">
<?php ol_form('request'); ?><input type="hidden" name="activity" value="<?=$id?>">
<label>Date<input type="date" name="day" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr($day)?>"></label>
<label>Guests<select name="guests"><?php for($i=1;$i<=$cap;$i++){ ?><option value="<?=$i?>" <?php selected($guests,$i); ?>><?=$i?> <?=$i===1?'guest':'guests'?></option><?php } ?></select></label>
<small class="availability" aria-live="polite" data-date="<?=esc_attr($day)?>" data-slots="<?=$slots?>"><?=$day?$slots.' spots left on this date':'Pick a date to request a booking.'?></small>
<?php if(is_user_logged_in()){ ?><label>Message to your host<textarea name="message" rows="3" placeholder="Ask a question or share any requests" maxlength="3000"></textarea></label><?php } ?>
<div class="between total">Total <strong aria-live="polite">€<?=number_format($guests*(int)ol_meta($id,'price'))?></strong></div>
<?php if(!is_user_logged_in()){ ?>
<button type="button" class="btn orange" data-auth="login">Log in to book</button><button type="button" class="link" data-auth="signup">Create a guest account</button>
<?php }else{ ?>
<button class="btn orange" name="kind" value="book">Request booking</button>
<button class="btn outline" name="kind" value="enquire">Send enquiry</button>
<?php } ?>
<small>Confirm the start time and meeting point with your host. Pay the host directly.</small>
</form>
<?php } ?>
</aside></div></main>
