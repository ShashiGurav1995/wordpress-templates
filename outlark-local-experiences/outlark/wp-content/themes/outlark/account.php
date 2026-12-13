<?php
nocache_headers();
$uid=get_current_user_id();
?>
<main class="wrap section">
<?php if(!$uid){ ?><h1>My account</h1><button class="btn" data-auth="login">Log in</button> <button class="btn outline" data-auth="signup">Sign up</button>
<?php }else{ $profile=ol_is_host() && ol_get('tab')==='profile'; ?>
<div class="between"><h1><?=esc_html(wp_get_current_user()->display_name)?></h1><a class="link" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></div>
<div class="chips"><a href="<?=esc_url(ol_url('account'))?>"><?=ol_icon('message-circle')?>Messages & bookings</a>
<?php if(ol_is_host()){ ?><a href="<?=esc_url(ol_url('account',['tab'=>'profile']))?>"><?=ol_icon('store')?>Host listings</a><?php }else{ ?><a href="<?=esc_url(ol_url('saved'))?>"><?=ol_icon('heart')?>Saved activities</a><?php } ?>
<?php if(current_user_can('manage_options')){ ?><a href="<?=esc_url(admin_url('edit.php?post_type=ol_activity'))?>">Review activities</a><a href="<?=esc_url(admin_url('edit-comments.php'))?>">Moderate reviews</a><?php } ?>
</div>
<?php if($profile){
    $list=get_posts(['post_type'=>'ol_activity','author'=>$uid,'post_status'=>['publish','pending','draft'],'numberposts'=>-1]);
    $id=absint(ol_get('listing'));
    if(!in_array($id,wp_list_pluck($list,'ID'),true))$id=0;
    ?>
<div class="split inbox">
<nav class="threads"><a class="btn" href="<?=esc_url(ol_url('account',['tab'=>'profile']))?>">+ New experience</a>
<?php foreach($list as $entry){ ?><a class="panel" href="<?=esc_url(ol_url('account',['tab'=>'profile','listing'=>$entry->ID]))?>"><strong><?=esc_html($entry->post_title)?></strong><br><?=esc_html(get_post_status_object($entry->post_status)->label)?></a><?php } ?></nav>
<div class="panel">
<h2><?=$id?'Edit experience':'List an experience'?></h2>
<?php if($id){ ?><p>Status: <?=esc_html(get_post_status_object(get_post_status($id))->label)?> <?php if(get_post_status($id)==='publish'){ ?><a class="link" href="<?=esc_url(get_permalink($id))?>">View listing</a><?php } ?></p><?php } ?>
<p>New listings and edits go to an administrator for approval. Your listing is hidden during review.</p>
<form class="stack" method="post" action="<?=ol_action_url()?>" enctype="multipart/form-data">
<?php ol_form('profile'); ?>
<input type="hidden" name="listing" value="<?=$id?>">
<label>Host name<input name="host" required maxlength="80" value="<?=esc_attr(ol_meta($id,'host')?:wp_get_current_user()->display_name)?>"></label>
<label>About the host<textarea name="bio" required maxlength="600"><?=esc_textarea(ol_meta($id,'bio'))?></textarea></label>
<label>Experience title<input name="business" maxlength="100" value="<?=$id?esc_attr(get_the_title($id)):''?>" required></label>
<label>Activity type<select name="category"><?php foreach(ol_categories() as $cat=>$icon){ ?><option <?php selected($cat,ol_meta($id,'category')); ?>><?=esc_html($cat)?></option><?php } ?></select></label>
<label>Location<input name="city" placeholder="Lisbon" value="<?=esc_attr(ol_meta($id,'city'))?>" required maxlength="60"></label>
<label>Price per guest (€)<input type="number" name="price" min="1" max="9999999" value="<?=esc_attr(ol_meta($id,'price'))?>" required></label>
<div class="pair"><label>Minutes<input name="duration" type="number" min="1" max="1440" value="<?=esc_attr(ol_meta($id,'duration')?:120)?>" required></label>
<label>Spots per day<input name="capacity" type="number" min="1" max="30" value="<?=esc_attr(ol_meta($id,'capacity')?:8)?>" required></label></div>
<fieldset><legend>Available weekdays</legend><div class="days"><?php foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $i=>$day){ ?><label><input type="checkbox" name="days[]" value="<?=$i+1?>" <?php checked(in_array($i+1,ol_meta($id,'days')?:range(1,7))); ?>><?=$day?></label><?php } ?></div></fieldset>
<label>What will guests do?<textarea rows="6" name="about" required maxlength="3000"><?=$id?esc_textarea(get_post_field('post_content',$id)):''?></textarea></label>
<?php if($id){ ?><img src="<?=esc_url(ol_photo($id))?>" width="170" alt="Your current photo"><?php } ?>
<label>Portfolio photo (JPG, PNG or WebP, up to 5 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$id?'':'required'?>></label>
<button class="btn">Submit for review</button>
</form></div></div>
<?php }else{ $threads=ol_threads(); $thread=null; ?>
<h2>Messages & bookings</h2>
<?php if(!$threads){ ?><p>Your inbox is empty. New enquiries and booking requests will appear here.</p>
<a class="btn" href="<?=esc_url(ol_is_host()?ol_url('account',['tab'=>'profile']):ol_url())?>"><?=ol_is_host()?'Manage listing':'Find activities'?></a>
<?php }else{ ?>
<div class="split inbox">
<nav class="threads">
<?php foreach($threads as $t){
    $active=ol_get('thread')?$t->ID===absint(ol_get('thread')):$t===$threads[0];
    if($active)$thread=$t;
    ?>
<a class="panel <?=$active?'selected':''?>" href="<?=esc_url(ol_url('account',['thread'=>$t->ID]))?>">
<strong><?=esc_html(get_the_title($t->post_parent))?></strong><br><?=esc_html(get_the_author_meta('display_name',$t->post_author))?> · <?=esc_html(ol_meta($t->ID,'date')?:'No date')?> <br><small><?=esc_html(ol_meta($t->ID,'status'))?></small></a>
<?php } ?>
</nav>
<?php if($thread){
    $id=$thread->ID;$status=ol_meta($id,'status');$date=ol_meta($id,'date');$buyer=$uid===(int)$thread->post_author;
    $manage=ol_can_manage($thread->post_parent);
    ?>
<section class="panel">
<h3><?=esc_html(get_the_title($thread->post_parent))?></h3>
<p><?=esc_html($status.' · '.($date?:'Date open').' · '.ol_meta($id,'guests').' guest(s) · €'.number_format((int)ol_meta($id,'price')))?></p>
<form method="post" action="<?=ol_action_url()?>" class="controls">
<?php ol_form('thread'); ?><input type="hidden" name="thread" value="<?=$id?>">
<?php if($manage && $status==='Requested'){ ?><button class="btn" name="change" value="confirm">Confirm booking</button><button class="btn outline" name="change" value="decline">Decline</button><?php } ?>
<?php if($manage && $status==='Confirmed'){if($date<=current_time('Y-m-d')){ ?><button class="btn" name="change" value="complete">Mark completed</button><?php }else echo '<small>Mark completed on or after the experience date.</small>'; } ?>
<?php if($buyer && in_array($status,['Requested','Confirmed'])){ ?><button class="btn outline" name="change" value="cancel">Cancel booking</button><?php } ?>
<?php if($buyer && $status==='Enquiry'){ ?><input required type="date" name="day" aria-label="Experience date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr($date)?>"><button class="btn" name="change" value="book">Request booking</button><?php } ?>
</form>
<?php if($buyer && $status==='Completed' && !ol_meta($id,'review')){ ?>
<form class="stack review" method="post" action="<?=ol_action_url()?>">
<?php ol_form('thread'); ?><input type="hidden" name="thread" value="<?=$id?>">
<label>Rate this experience<select name="stars"><?php foreach(range(5,1) as $v)echo "<option value='$v'>$v / 5</option>"; ?></select></label>
<label>Public review<textarea name="message" required maxlength="1500"></textarea></label>
<button class="btn" name="change" value="review">Submit review</button>
</form>
<?php } ?>
<div class="messages">
<?php foreach(get_post_meta($id,'_ol_message') as $msg){ ?><div class="bubble <?=$msg['from']==$uid?'mine':''?>"><small><?=esc_html(get_the_author_meta('display_name',$msg['from']).' · '.$msg['time'])?></small><p><?=nl2br(esc_html($msg['text']))?></p></div><?php } ?>
</div>
<form class="stack" action="<?=ol_action_url()?>" method="post">
<?php ol_form('thread'); ?><input type="hidden" name="thread" value="<?=$id?>">
<label>Reply<textarea name="message" rows="3" required maxlength="3000"></textarea></label>
<button class="btn" name="change" value="reply">Send message <?=ol_icon('send')?></button>
</form>
</section>
<?php } ?>
</div>
<?php } } } ?>
</main>
