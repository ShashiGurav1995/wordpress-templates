<?php
$page=rv_page();
$user=wp_get_current_user();
$uid=$user->ID;
$shop=rf_my_closet();
$selling=$page==='sell'||rv_get('role')==='seller';
$item=absint(rv_get('item'));
if (!$uid) $page=$selling?'join':($page==='join'?'join':'login');
elseif (in_array($page,['login','join'])) $page='account';
function rv_shop_fields(){ ?>
<div class="shop-fields stack">
<?php rv_field('store','Shop name','text',70); rv_field('city','City','text',70); ?>
<label>About your shop<textarea name="bio" maxlength="600" required></textarea></label>
</div>
<?php }
if (rv_get('notice')==='submitted') echo '<p class="panel" role="status">Submitted for admin review.</p>';
if (rv_get('notice')==='withdrawn') echo '<p class="panel" role="status">Listing withdrawn. You can resubmit it for review.</p>';
if ($page==='login'||$page==='join'): ?>
<div class="narrow">
<h1><?= $page==='login'?'Log in':($selling?'Start selling':'Join Rovefold') ?></h1>
<?php rv_form($page,$item);
if ($page==='join'): ?>
<label>I want to<select name="role"><option value="buyer">Buy fashion</option><option value="seller" <?= selected($selling,true,false) ?>>Sell and buy</option></select></label>
<label hidden>Website<input name="website" tabindex="-1" autocomplete="off"></label>
<?php rv_field('name','Display name','text',60); rv_shop_fields(); endif;
rv_field('email','Email address','email',200);
rv_field('password','Password'.($page==='join'?' (10+ characters)':''),'password',250,$page==='join'?'minlength="10" autocomplete="new-password"':'autocomplete="current-password"'); ?>
<button class="btn"><?= $page==='login'?'Log in':'Create account' ?> <?= rv_icon('arrow') ?></button>
</form>
<?php if ($page==='login'): ?><p>New here? <a class="text" href="<?= rv_link('join',['item'=>$item]) ?>">Sign up</a></p>
<a class="text" href="<?= esc_url(wp_lostpassword_url()) ?>">Forgot password?</a>
<?php else: ?><p>Already a member? <a class="text" href="<?= rv_link('login',['item'=>$item]) ?>">Log in</a></p><?php endif; ?>
</div>
<?php elseif ($page==='sell'): ?>
<div class="narrow">
<?php if (!$shop && in_array('rf_buyer',$user->roles,true)): ?><h1>Open a shop</h1>
<?php rv_form('upgrade'); rv_shop_fields(); ?><button class="btn">Submit for review</button></form>
<?php elseif (!$shop): ?><h1>Seller account required</h1><p>Sign up with a buyer or seller account to open a shop.</p>
<?php elseif (get_post_status($shop)!=='publish'): ?><h1>Seller profile</h1><p>Status · <?= esc_html(get_post_status($shop)) ?>. Listing opens once your shop is approved.</p>
<?php else: ?><h1>List a piece</h1>
<?php rv_form('list');
rv_field('title','Listing title');rv_field('brand','Brand','text',60);
rv_select('category','Category',RF_CATEGORIES);rv_select('fit','Department',RF_FITS);
rv_select('condition','Condition',RF_WEAR);rv_field('size','Size','text',20);
rv_field('price','Price in USD','number',6,'min="1" max="999999"');
rv_field('photo','Photo (JPEG, PNG or WebP, up to 5 MB)','file',255,'accept="image/jpeg,image/png,image/webp"'); ?>
<label>Description<textarea name="description" maxlength="1500" placeholder="Include measurements and any signs of wear" required></textarea></label>
<button class="btn">Submit for review</button></form>
<?php endif; ?></div>
<?php elseif ($page==='account'): ?>
<div class="row heading"><h1>Hi, <?= esc_html($user->display_name) ?></h1><a class="text" href="<?= esc_url(wp_logout_url(home_url('/'))) ?>">Log out</a></div>
<div class="actions"><a class="btn" href="<?= rv_link('inbox') ?>">Messages &amp; reservations</a>
<a class="btn light" href="<?= rv_link('saved') ?>">Saved pieces</a>
<?php if (current_user_can('manage_options')): ?><a class="text" href="<?= esc_url(admin_url('admin.php?page=rovefold')) ?>">Moderation</a>
<?php else: ?><a class="text" href="<?= rv_link('sell') ?>"><?= $shop?'List a piece':'Open a shop' ?></a><?php endif; ?></div>
<?php if ($shop): ?>
<h2><?= esc_html(get_the_title($shop)) ?></h2>
<?php if (get_post_status($shop)==='publish'): ?><a class="text" href="<?= esc_url(get_permalink($shop)) ?>">View public profile</a>
<?php else: ?><p>Profile status · <?= esc_html(get_post_status($shop)) ?></p><?php endif; ?>
<h2>Your listings</h2>
<?php foreach(rf_posts('piece',['author'=>$uid,'post_status'=>['pending','draft','publish','trash']]) as $p):
$hold=(int)rf_meta($p->ID,'hold'); ?>
<div class="row panel"><b><?= esc_html($p->post_title) ?></b>
<span><?= esc_html($hold?rf_meta($hold,'state'):($p->post_status==='publish'?'Published':ucfirst($p->post_status))) ?></span>
<?php if (!$hold && $p->post_status!=='trash'):
    $draft=$p->post_status==='draft';
    rv_form($draft?'resubmit':'withdraw',$p->ID); ?>
<button class="text"><?= $draft?'Resubmit for review':'Withdraw' ?></button></form><?php endif; ?></div>
<?php endforeach; endif;
elseif ($page==='inbox'):
$threads=rf_posts('thread',['post_status'=>'private','meta_query'=>['relation'=>'OR',['key'=>'_rf_buyer','value'=>$uid],['key'=>'_rf_seller','value'=>$uid]]]);
$chat=absint(rv_get('chat')) ?: ($threads[0]->ID ?? 0); ?>
<h1>Messages &amp; reservations</h1>
<?php if (!$threads): ?><p>Ask about a piece or request a reservation to start a conversation.</p><a class="btn" href="<?= rv_link('shop') ?>">Shop pieces</a>
<?php else: ?>
<div class="inbox"><aside>
<?php foreach($threads as $thread): $tid=$thread->ID; $piece=(int)rf_meta($tid,'piece'); ?>
<a class="panel <?= $chat===$tid?'active':'' ?>" href="<?= rv_link('inbox',['chat'=>$tid]) ?>">
<b><?= esc_html(get_the_title($piece)) ?></b>
<small><?= esc_html(rf_meta($tid,'state').' · #'.$tid) ?></small></a>
<?php endforeach; ?></aside>
<?php if (in_array($chat,wp_list_pluck($threads,'ID'),true) && rf_party($chat)):
$piece=(int)rf_meta($chat,'piece'); $seller=$uid===(int)rf_meta($chat,'seller'); ?>
<div class="panel conversation">
<small><?= $seller?'Buyer · '.esc_html(get_the_author_meta('display_name',rf_meta($chat,'buyer'))):'Seller · '.esc_html(get_the_title(rf_meta($piece,'closet'))) ?></small>
<h3><?= esc_html(get_the_title($piece).' · $'.rf_meta($chat,'price')) ?></h3>
<b><?= esc_html(rf_meta($chat,'state')) ?></b>
<?php if (rf_meta($chat,'state')==='Reserved'): ?><p>Arrange pickup or delivery and payment with each other here. <?= $seller?'Mark complete after the sale.':'' ?></p><?php endif; ?>
<div class="messages">
<?php foreach(get_post_meta($chat,'_rf_message') as $msg): $mine=$uid===$msg['user']; ?>
<div class="bubble <?= $mine?'mine':'' ?>"><small><?= $mine?'You':($seller?'Buyer':'Seller') ?> · <?= esc_html(wp_date('M j, H:i',$msg['time'])) ?></small><?= nl2br(esc_html($msg['text'])) ?></div>
<?php endforeach; ?></div>
<?php rv_form('reply',$chat); ?><label>Message<textarea required maxlength="1500" name="message"></textarea></label><button class="btn">Send message</button></form>
<div class="actions">
<?php foreach(rf_options($chat) as $act=>$state): rv_form($act,$chat);
if ($act==='review'): rv_select('stars','Your rating',['5','4','3','2','1']); ?>
<label>Review<textarea name="message" maxlength="900" required></textarea></label>
<?php endif; ?>
<button class="btn light"><?= ['review'=>'Submit review','request'=>'Request reservation','complete'=>'Mark completed'][$act] ?? ucfirst($act) ?></button></form>
<?php endforeach; ?></div>
</div><?php endif; ?></div><?php endif; endif; ?>
