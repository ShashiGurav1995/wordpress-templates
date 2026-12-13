<?php the_post();$id=get_the_ID();[$score,$count]=vf_score($id); ?>
<main class="wrap section">
<a class="back" href="<?=esc_url(vf_url())?>"><?=vf_icon('arrow-left')?> All vendors</a>
<div class="split">
<div class="bio">
<div class="between"><h1><?php the_title(); ?></h1><button class="save circle" data-save="<?=$id?>" aria-label="Save vendor" aria-pressed="false"><?=vf_icon('heart')?></button></div>
<p><?=esc_html(vf_meta($id,'category').' · '.vf_meta($id,'city'))?> · <a href="#reviews" class="rating"><?=vf_icon('star')?><?=$count?number_format($score,1).' ('.$count.' reviews)':'New'?></a></p>
<img class="portfolio" src="<?=esc_url(vf_photo($id))?>" alt="<?=esc_attr(get_the_title())?>">
<h2>About <?php the_title(); ?></h2>
<?php the_content(); ?>
<section id="reviews"><h2>Couple reviews</h2>
<?php if(!$count)echo '<p>No reviews yet.</p>';
foreach(vf_reviews($id) as $c){ ?>
<blockquote><strong><?=esc_html($c->comment_author)?></strong> <span class="stars"><?=str_repeat('★',min(5,absint(get_comment_meta($c->comment_ID,'vf_stars',true))))?></span><p><?=esc_html($c->comment_content)?></p></blockquote>
<?php } ?>
</section></div>
<aside class="panel sticky" id="enquire">
<p>Starting at</p><h2><?=vf_price($id)?></h2>
<?php if(vf_meta($id,'demo'))echo '<p class="fine">Demo listing and reviews. Requests go to the site administrator.</p>'; ?>
<?php if(!is_user_logged_in()){ ?>
<p>Log in to message this vendor or request your wedding date.</p>
<div class="stack"><button class="btn" data-auth="login">Log in to enquire</button><button class="link" data-auth="signup">Create a couple account</button></div>
<?php }elseif(vf_is_provider() || get_current_user_id()==get_the_author_meta('ID')){ ?>
<p>Use a couple account to enquire or request a booking.</p>
<?php }else{ ?>
<form class="stack" method="post" action="<?=vf_action_url()?>">
<?php vf_form('request'); ?><input type="hidden" name="vendor" value="<?=$id?>">
<label>Wedding date<input type="date" name="day" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr(vf_get('wedding_date'))?>"></label>
<label>Message<textarea rows="5" name="message" placeholder="Share your plans, guest count and questions…" required maxlength="3000"></textarea></label>
<button class="btn" name="kind" value="book">Request booking</button><button class="btn outline" name="kind" value="enquire">Send enquiry only</button>
<small>Choose a date to request a booking. Enquiries can be sent without a date. Confirm packages and pay the vendor directly.</small>
</form>
<?php } ?>
</aside></div></main>
