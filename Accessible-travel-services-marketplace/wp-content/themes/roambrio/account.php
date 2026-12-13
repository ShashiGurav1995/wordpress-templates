<?php
nocache_headers();
$uid=get_current_user_id();
?>
<main class="wrap section">
<?php if(!$uid){ ?><h1>My account</h1><button class="btn" data-auth="login">Log in</button> <button class="btn outline" data-auth="signup">Sign up</button>
<?php }else{ $profile=rb_is_host() && rb_get('tab')==='profile'; ?>
<div class="between"><h1><?=esc_html(wp_get_current_user()->display_name)?></h1><a class="link" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></div>
<div class="chips"><a href="<?=esc_url(rb_url('account'))?>"><?=rb_icon('message-circle')?>Messages & bookings</a>
<?php if(rb_is_host()){ ?><a href="<?=esc_url(rb_url('account',['tab'=>'profile']))?>"><?=rb_icon('store')?>My listings</a><?php }else{ ?><a href="<?=esc_url(rb_url('saved'))?>"><?=rb_icon('heart')?>Saved services</a><?php } ?>
<?php if(current_user_can('manage_options')){ ?><a href="<?=esc_url(admin_url('edit.php?post_type=rb_activity'))?>">Review services</a><a href="<?=esc_url(admin_url('edit-comments.php'))?>">Moderate reviews</a><?php } ?>
</div>
<?php if($profile){
    $list=get_posts(['post_type'=>'rb_activity','author'=>$uid,'post_status'=>['publish','pending','draft'],'numberposts'=>-1]);
    $id=absint(rb_get('listing'));
    if(!in_array($id,wp_list_pluck($list,'ID'),true))$id=0;
    ?>
<div class="split inbox">
<nav class="threads"><a class="btn" href="<?=esc_url(rb_url('account',['tab'=>'profile']))?>">+ New service</a>
<?php foreach($list as $entry){ ?><a class="panel" href="<?=esc_url(rb_url('account',['tab'=>'profile','listing'=>$entry->ID]))?>"><strong><?=esc_html($entry->post_title)?></strong><br><?=esc_html(get_post_status_object($entry->post_status)->label)?></a><?php } ?></nav>
<div class="panel">
<h2><?=$id?'Edit service':'List a service'?></h2>
<?php if($id){ ?><p>Status: <?=esc_html(get_post_status_object(get_post_status($id))->label)?> <?php if(get_post_status($id)==='publish'){ ?><a class="link" href="<?=esc_url(get_permalink($id))?>">View listing</a><?php } ?></p><?php } ?>
<p>New listings and edits go to an administrator for approval. Your listing is hidden during review.</p>
<form class="stack" method="post" action="<?=rb_action_url()?>" enctype="multipart/form-data">
<?php rb_form('profile'); ?>
<input type="hidden" name="listing" value="<?=$id?>">
<label>Provider name<input name="host" required maxlength="80" value="<?=esc_attr(rb_meta($id,'host')?:wp_get_current_user()->display_name)?>"></label>
<label>About the provider<textarea name="bio" required maxlength="600"><?=esc_textarea(rb_meta($id,'bio'))?></textarea></label>
<label>Service title<input name="business" maxlength="100" value="<?=$id?esc_attr(get_the_title($id)):''?>" required></label>
<label>Service type<select name="category"><?php foreach(rb_categories() as $cat=>$icon){ ?><option <?php selected($cat,rb_meta($id,'category')); ?>><?=esc_html($cat)?></option><?php } ?></select></label>
<label>Location<input name="city" placeholder="Lisbon" value="<?=esc_attr(rb_meta($id,'city'))?>" required maxlength="60"></label>
<label>Price per guest (€)<input type="number" name="price" min="1" max="9999999" value="<?=esc_attr(rb_meta($id,'price'))?>" required></label>
<div class="pair"><label>Minutes<input name="duration" type="number" min="1" max="1440" value="<?=esc_attr(rb_meta($id,'duration')?:120)?>" required></label>
<label>Spots per day<input name="capacity" type="number" min="1" max="30" value="<?=esc_attr(rb_meta($id,'capacity')?:8)?>" required></label></div>
<fieldset><legend>Available weekdays</legend><div class="days"><?php foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $i=>$day){ ?><label><input type="checkbox" name="days[]" value="<?=$i+1?>" <?php checked(in_array($i+1,rb_meta($id,'days')?:range(1,7))); ?>><?=$day?></label><?php } ?></div></fieldset>
<fieldset><legend>Access features</legend><div class="days"><?php foreach(rb_features() as $feature){ ?><label><input type="checkbox" name="features[]" value="<?=esc_attr($feature)?>" <?php checked(in_array($feature,(array)rb_meta($id,'features'),true)); ?>><?=esc_html($feature)?></label><?php } ?></div></fieldset>
<label>Accessibility details<textarea name="access" required maxlength="1500" placeholder="Include dimensions, access limitations and any advance arrangements."><?=esc_textarea(rb_meta($id,'access'))?></textarea></label>
<label>What’s included?<textarea rows="6" name="about" required maxlength="3000"><?=$id?esc_textarea(get_post_field('post_content',$id)):''?></textarea></label>
<?php if($id){ ?><img src="<?=esc_url(rb_photo($id))?>" width="170" alt="Your current photo"><?php } ?>
<label>Portfolio photo (JPG, PNG or WebP, up to 5 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$id?'':'required'?>></label>
<button class="btn">Submit for review</button>
</form></div></div>
<?php }else{ $threads=rb_threads(); $thread=null; ?>
<h2>Messages & bookings</h2>
<?php if(!$threads){ ?><p>Your inbox is empty. New enquiries and booking requests will appear here.</p>
<a class="btn" href="<?=esc_url(rb_is_host()?rb_url('account',['tab'=>'profile']):rb_url())?>"><?=rb_is_host()?'Manage listing':'Find services'?></a>
<?php }else{ ?>
<div class="split inbox">
<nav class="threads">
<?php foreach($threads as $t){
    $active=rb_get('thread')?$t->ID===absint(rb_get('thread')):$t===$threads[0];
    if($active)$thread=$t;
    ?>
<a class="panel <?=$active?'selected':''?>" href="<?=esc_url(rb_url('account',['thread'=>$t->ID]))?>">
<strong><?=esc_html(get_the_title($t->post_parent))?></strong><br><?=esc_html(get_the_author_meta('display_name',$t->post_author))?> · <?=esc_html(rb_meta($t->ID,'date')?:'No date')?> <br><small><?=esc_html(rb_meta($t->ID,'status'))?></small></a>
<?php } ?>
</nav>
<?php if($thread){
    $id=$thread->ID;$status=rb_meta($id,'status');$date=rb_meta($id,'date');$buyer=$uid===(int)$thread->post_author;
    $manage=rb_can_manage($thread->post_parent);
    ?>
<section class="panel">
<h3><?=esc_html(get_the_title($thread->post_parent))?></h3>
<p><?=esc_html($status.' · '.($date?:'Date open').' · '.rb_meta($id,'guests').' guest(s) · €'.number_format((int)rb_meta($id,'price')))?></p>
<form method="post" action="<?=rb_action_url()?>" class="controls">
<?php rb_form('thread'); ?><input type="hidden" name="thread" value="<?=$id?>">
<?php if($manage && $status==='Requested'){ ?><button class="btn" name="change" value="confirm">Confirm booking</button><button class="btn outline" name="change" value="decline">Decline</button><?php } ?>
<?php if($manage && $status==='Confirmed'){if($date<=current_time('Y-m-d')){ ?><button class="btn" name="change" value="complete">Mark completed</button><?php }else echo '<small>Mark completed on or after the service date.</small>'; } ?>
<?php if($buyer && in_array($status,['Requested','Confirmed'])){ ?><button class="btn outline" name="change" value="cancel">Cancel booking</button><?php } ?>
<?php if($buyer && $status==='Enquiry'){ ?><input required type="date" name="day" aria-label="Service date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr($date)?>"><button class="btn" name="change" value="book">Request booking</button><?php } ?>
</form>
<?php if($buyer && $status==='Completed' && !rb_meta($id,'review')){ ?>
<form class="stack review" method="post" action="<?=rb_action_url()?>">
<?php rb_form('thread'); ?><input type="hidden" name="thread" value="<?=$id?>">
<label>Rate this service<select name="stars"><?php foreach(range(5,1) as $v)echo "<option value='$v'>$v / 5</option>"; ?></select></label>
<label>Public review<textarea name="message" required maxlength="1500"></textarea></label>
<button class="btn" name="change" value="review">Submit review</button>
</form>
<?php } ?>
<div class="messages">
<?php foreach(get_post_meta($id,'_rb_message') as $msg){ ?><div class="bubble <?=$msg['from']==$uid?'mine':''?>"><small><?=esc_html(get_the_author_meta('display_name',$msg['from']).' · '.$msg['time'])?></small><p><?=nl2br(esc_html($msg['text']))?></p></div><?php } ?>
</div>
<form class="stack" action="<?=rb_action_url()?>" method="post">
<?php rb_form('thread'); ?><input type="hidden" name="thread" value="<?=$id?>">
<label>Reply<textarea name="message" rows="3" required maxlength="3000"></textarea></label>
<button class="btn" name="change" value="reply">Send message <?=rb_icon('send')?></button>
</form>
</section>
<?php } ?>
</div>
<?php } } } ?>
</main>
