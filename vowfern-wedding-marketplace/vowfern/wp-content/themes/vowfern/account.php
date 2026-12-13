<?php
nocache_headers();
$uid=get_current_user_id();
?>
<main class="wrap section">
<?php if(!$uid){ ?><h1>My account</h1><button class="btn" data-auth="login">Log in</button> <button class="btn outline" data-auth="signup">Sign up</button>
<?php }else{ $profile=vf_is_provider() && vf_get('tab')==='profile'; ?>
<div class="between"><h1><?=esc_html(wp_get_current_user()->display_name)?></h1><a class="link" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></div>
<div class="chips"><a href="<?=esc_url(vf_url('account'))?>"><?=vf_icon('message-circle')?>Messages & bookings</a>
<?php if(vf_is_provider()){ ?><a href="<?=esc_url(vf_url('account',['tab'=>'profile']))?>"><?=vf_icon('store')?>Vendor profile</a><?php }else{ ?><a href="<?=esc_url(vf_url('saved'))?>"><?=vf_icon('heart')?>Saved vendors</a><?php } ?>
<?php if(current_user_can('manage_options')){ ?><a href="<?=esc_url(admin_url('edit.php?post_type=vf_vendor'))?>">Review vendors</a><a href="<?=esc_url(admin_url('edit-comments.php'))?>">Moderate reviews</a><?php } ?>
</div>
<?php if($profile){
    $id=(int)get_user_meta($uid,'vf_profile',true);
    if(!$id || get_post_type($id)!=='vf_vendor' || !vf_can_manage($id))$id=0;
    ?>
<div class="panel narrow">
<h2>Your vendor listing</h2>
<?php if($id){ ?><p>Status: <?=esc_html(get_post_status_object(get_post_status($id))->label)?> <?php if(get_post_status($id)==='publish'){ ?><a class="link" href="<?=esc_url(get_permalink($id))?>">View listing</a><?php } ?></p><?php } ?>
<p>New listings and edits go to an administrator for approval. Your listing is hidden during review.</p>
<form class="stack" method="post" action="<?=vf_action_url()?>" enctype="multipart/form-data">
<?php vf_form('profile'); ?>
<label>Business name<input name="business" maxlength="100" value="<?=$id?esc_attr(get_the_title($id)):''?>" required></label>
<label>Vendor type<select name="category"><?php foreach(vf_categories() as $cat=>$icon){ ?><option <?php selected($cat,vf_meta($id,'category')); ?>><?=esc_html($cat)?></option><?php } ?></select></label>
<label>Location<input name="city" placeholder="Napa, CA" value="<?=esc_attr(vf_meta($id,'city'))?>" required maxlength="60"></label>
<label>Starting price (USD)<input type="number" name="price" min="1" max="9999999" value="<?=esc_attr(vf_meta($id,'price'))?>" required></label>
<label>About your business and package<textarea rows="6" name="about" required maxlength="3000"><?=$id?esc_textarea(get_post_field('post_content',$id)):''?></textarea></label>
<?php if($id){ ?><img src="<?=esc_url(vf_photo($id))?>" width="170" alt="Your current photo"><?php } ?>
<label>Portfolio photo (JPG, PNG or WebP, up to 5 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" <?=$id?'':'required'?>></label>
<button class="btn">Submit for review</button>
</form></div>
<?php }else{ $threads=vf_threads(); $thread=null; ?>
<h2>Messages & bookings</h2>
<?php if(!$threads){ ?><p>Your inbox is empty. New enquiries and booking requests will appear here.</p>
<a class="btn" href="<?=esc_url(vf_is_provider()?vf_url('account',['tab'=>'profile']):vf_url())?>"><?=vf_is_provider()?'Manage listing':'Find vendors'?></a>
<?php }else{ ?>
<div class="split inbox">
<nav class="threads">
<?php foreach($threads as $t){
    $active=vf_get('thread')?$t->ID===absint(vf_get('thread')):$t===$threads[0];
    if($active)$thread=$t;
    ?>
<a class="panel <?=$active?'selected':''?>" href="<?=esc_url(vf_url('account',['thread'=>$t->ID]))?>">
<strong><?=esc_html(get_the_title($t->post_parent))?></strong><br><?=esc_html(get_the_author_meta('display_name',$t->post_author))?> · <?=esc_html(vf_meta($t->ID,'date')?:'No date')?> <br><small><?=esc_html(vf_meta($t->ID,'status'))?></small></a>
<?php } ?>
</nav>
<?php if($thread){
    $id=$thread->ID;$status=vf_meta($id,'status');$date=vf_meta($id,'date');$buyer=$uid===(int)$thread->post_author;
    $manage=vf_can_manage($thread->post_parent);
    ?>
<section class="panel">
<h3><?=esc_html(get_the_title($thread->post_parent))?></h3>
<p><?=esc_html($status.' · '.($date?:'Date open').' · From $'.number_format((int)vf_meta($id,'price')))?></p>
<form method="post" action="<?=vf_action_url()?>" class="controls">
<?php vf_form('thread'); ?><input type="hidden" name="thread" value="<?=$id?>">
<?php if($manage && $status==='Requested'){ ?><button class="btn" name="change" value="confirm">Confirm booking</button><button class="btn outline" name="change" value="decline">Decline</button><?php } ?>
<?php if($manage && $status==='Confirmed'){if($date<=current_time('Y-m-d')){ ?><button class="btn" name="change" value="complete">Mark completed</button><?php }else echo '<small>Mark completed on or after the wedding date.</small>'; } ?>
<?php if($buyer && in_array($status,['Requested','Confirmed'])){ ?><button class="btn outline" name="change" value="cancel">Cancel booking</button><?php } ?>
<?php if($buyer && $status==='Enquiry'){ ?><input required type="date" name="day" aria-label="Wedding date" min="<?=current_time('Y-m-d')?>" value="<?=esc_attr($date)?>"><button class="btn" name="change" value="book">Request booking</button><?php } ?>
</form>
<?php if($buyer && $status==='Completed' && !vf_meta($id,'review')){ ?>
<form class="stack review" method="post" action="<?=vf_action_url()?>">
<?php vf_form('thread'); ?><input type="hidden" name="thread" value="<?=$id?>">
<label>Rate this vendor<select name="stars"><?php foreach(range(5,1) as $v)echo "<option value='$v'>$v / 5</option>"; ?></select></label>
<label>Public review<textarea name="message" required maxlength="1500"></textarea></label>
<button class="btn" name="change" value="review">Submit review</button>
</form>
<?php } ?>
<div class="messages">
<?php foreach(get_post_meta($id,'_vf_message') as $msg){ ?><div class="bubble <?=$msg['from']==$uid?'mine':''?>"><small><?=esc_html(get_the_author_meta('display_name',$msg['from']).' · '.$msg['time'])?></small><p><?=nl2br(esc_html($msg['text']))?></p></div><?php } ?>
</div>
<form class="stack" action="<?=vf_action_url()?>" method="post">
<?php vf_form('thread'); ?><input type="hidden" name="thread" value="<?=$id?>">
<label>Reply<textarea name="message" rows="3" required maxlength="3000"></textarea></label>
<button class="btn" name="change" value="reply">Send message <?=vf_icon('send')?></button>
</form>
</section>
<?php } ?>
</div>
<?php } } } ?>
</main>
