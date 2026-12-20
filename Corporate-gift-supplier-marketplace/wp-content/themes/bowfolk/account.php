<?php
defined('ABSPATH') || exit;
$uid=get_current_user_id();
if(is_page(['login','join'])):
    $join=is_page('join');
    $gift=(int)bf_read('gift');
    $args=$gift?['gift'=>$gift]:[];
    $seller=bf_read('role')==='seller'; ?>
    <section class="panel narrow stack">
    <h1><?=$join?'Join Bowfolk':'Log in'?></h1>
    <?php if(bf_visible($gift)): ?><p>Continue to request a quote for <?=esc_html(get_the_title($gift))?>.</p><?php endif;
    bow_form($join?'join':'login',$args);
    if($join): ?>
        <div class="pair roles">
        <label><input type="radio" name="role" value="buyer" <?php checked(!$seller); ?>> Buyer</label>
        <label><input type="radio" name="role" value="seller" <?php checked($seller); ?>> Supplier</label>
        </div>
        <label>Company or display name<input required name="company" maxlength="80" autocomplete="organization"></label>
        <div id="business" class="stack" <?=$seller?'':'hidden'?>>
            <label>Business location<input name="location" placeholder="City, state or country" maxlength="90" <?=$seller?'required':''?>></label>
            <label>Public supplier profile<textarea name="bio" maxlength="1000" placeholder="What do you make? Describe your services." <?=$seller?'required':''?>></textarea></label>
            <small>Admins review profiles and listings before publication.</small>
        </div>
    <?php endif; ?>
    <label>Email<input type="email" autocomplete="email" required name="email"></label>
    <label>Password<input type="password" autocomplete="<?=$join?'new':'current'?>-password" required name="password" <?=$join?'minlength="10" placeholder="At least 10 characters"':''?>></label>
    <button class="btn"><?=$join?'Create account':'Log in'?></button></form>
    <?php if($join): ?><p>Already registered? <a class="under" href="<?=bow_link('login',$args)?>">Log in</a></p>
    <?php else: ?><p>New here? <a class="under" href="<?=bow_link('join',$args)?>">Sign up</a></p><a class="under" href="<?=esc_url(wp_lostpassword_url())?>">Forgot password?</a><?php endif; ?>
    </section>
<?php elseif(is_page('list-a-gift')): ?>
    <section class="panel narrow stack"><h1>List a gift</h1>
    <?php if(!bf_seller()): ?><p>Use a supplier account to submit a gift. <a class="under" href="<?=esc_url(wp_logout_url(bf_url('join',['role'=>'seller'])))?>">Switch accounts</a></p>
    <?php else: bow_form('listing'); ?>
        <label>Gift name<input required name="title" maxlength="100"></label>
        <label>Category<select name="category"><?php foreach(BF_CATS as $k=>$v): ?><option value="<?=$k?>"><?=esc_html($v)?></option><?php endforeach; ?></select></label>
        <label>Description<textarea required name="body" maxlength="2000"></textarea></label>
        <div class="pair"><label>Price per gift ($)<input type="number" required min="0.01" max="100000" step="0.01" name="price"></label>
        <label>Minimum order<input type="number" required min="1" max="100000" name="minimum"></label></div>
        <label>Lead time (days)<input type="number" required min="1" max="365" name="days"></label>
        <label>Branding options<input required name="branding" placeholder="e.g. Embroidery or none" maxlength="100"></label>
        <label>Photo (JPG, PNG or WebP, up to 5 MB)<input required type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
        <button class="btn">Submit for review</button>
        </form>
    <?php endif; ?></section>
<?php else:
    $seller=bf_seller();
    $shop=bf_shop();
    $tid=(int)bf_read('thread');
    $thread=bf_thread($tid,$uid); ?>
    <div class="row sectiontitle"><h1>My account</h1><a class="under" href="<?=esc_url(wp_logout_url(home_url('/')))?>">Log out</a></div>
    <?php if($thread):
        $arg=['thread'=>$tid];
        $state=bf_meta($tid,'state');
        $total=bf_meta($tid,'total');
        $shop=(int)bf_meta($tid,'shop');
        $gift=(int)bf_meta($tid,'gift'); ?>
        <section class="panel conversation stack">
            <a class="under" href="<?=bow_link('account')?>">← All conversations</a>
            <div class="row"><h2><?=esc_html($thread->post_title)?></h2><strong><?=esc_html($state)?></strong></div>
            <p><?=esc_html(get_the_title($shop))?> · Delivery by <?=esc_html(bf_meta($tid,'date'))?></p>
            <?php if(bf_meta($shop,'demo')): ?><small>This demo supplier cannot reply.</small><?php endif; ?>
            <div class="bubble"><strong><?=esc_html(get_the_author_meta('display_name',$thread->post_author))?></strong><p><?=esc_html($thread->post_content)?></p></div>
            <?php foreach(get_post_meta($tid,'_bf_message') as $m): ?>
                <div class="bubble"><strong><?=esc_html($m['name'])?></strong> <small><?=esc_html($m['time'])?></small><p><?=esc_html($m['body'])?></p></div>
            <?php endforeach; ?>
            <div id="latest"></div>
            <?php bow_form('message',$arg); ?>
            <label>Message<textarea required name="body" maxlength="2000" rows="2"></textarea></label><button class="outline">Send message</button></form>
            <?php if($total): ?><h3>Quote total <?=bf_price($total)?></h3><?php endif;
            if(in_array($state,['Enquiry','Quoted'],true)):
                if($seller): bow_form('quote',$arg); ?>
                    <label>Final total including tax and shipping ($)<input type="number" name="total" min=".01" max="100000000" step=".01" required></label>
                    <label>Quote details<input name="body" placeholder="Delivery, terms and customization"></label>
                    <button class="btn">Send quote</button></form>
                <?php elseif($state==='Quoted'): bow_form('book',$arg+['total'=>$total]); ?>
                    <p>Accepting confirms your booking. Arrange payment directly with the supplier.</p>
                    <button class="btn">Accept quote & book</button></form>
                <?php endif;
            elseif($seller && $state==='Booked'): bow_form('complete',$arg); ?>
                <button class="btn">Mark complete</button></form>
            <?php elseif(!$seller && $state==='Completed'):
                if(bf_meta($tid,'review')): ?><p>Thank you for reviewing this supplier.</p>
                <?php else: bow_form('review',$arg); ?>
                    <label>Rate your supplier<select name="stars"><?php foreach(range(5,1) as $n): ?><option value="<?=$n?>"><?=$n?> / 5</option><?php endforeach; ?></select></label>
                    <label>Public review<textarea name="body" maxlength="1000" required></textarea></label>
                    <button class="btn">Submit review</button></form>
                <?php endif;
            endif;
            if(in_array($state,['Enquiry','Quoted','Booked'],true)): bow_form('cancel',$arg); ?>
                <button class="under" data-confirm="Cancel this request?">Cancel request</button></form>
            <?php endif; ?>
        </section>
    <?php else:
        $query=$seller ? ['meta_key'=>'_bf_seller','meta_value'=>$uid] : ['author'=>$uid];
        $threads=bf_posts('booking',['post_status'=>'private']+$query); ?>
        <div class="row band"><div><h2><?=esc_html(wp_get_current_user()->display_name)?></h2>
        <?php if($seller): ?><p>Supplier profile · <?=get_post_status($shop)==='publish'?'<a class="under" href="'.esc_url(get_permalink($shop)).'">Published</a>':esc_html(ucfirst((string)get_post_status($shop)))?></p>
        <?php else: ?><p>Buyer account</p><?php endif; ?></div>
        <a class="btn" href="<?=bow_link($seller?'list-a-gift':'saved')?>"><?=$seller?'List a gift':'Saved gifts'?></a></div>
        <h2 class="sectiontitle">Messages & bookings</h2>
        <?php if(!$threads): ?><p>No enquiries yet. <?=$seller?'New buyer requests will appear here.':'Request a quote from a gift page to get started.'?></p><?php endif;
        foreach($threads as $t): ?>
            <a class="row record" href="<?=bow_link('account',['thread'=>$t->ID])?>"><div><strong><?=esc_html($t->post_title)?></strong>
            <p><?=esc_html($seller?get_the_author_meta('display_name',$t->post_author):get_the_title((int)bf_meta($t->ID,'shop')))?> · <?=esc_html(bf_meta($t->ID,'date'))?></p></div><span class="view"><?=esc_html(bf_meta($t->ID,'state'))?> <?=bow_icon('right',16)?></span></a>
        <?php endforeach;
        if($seller): ?><h2 class="sectiontitle">Your listings</h2>
        <?php $listings=bf_posts('gift',['author'=>$uid,'post_status'=>['pending','publish','draft']]);
        if(!$listings) echo '<p>Submit your first listing for admin review.</p>';
        foreach($listings as $g): ?>
            <div class="row record"><div><strong><?=esc_html($g->post_title)?></strong><p><?=esc_html(ucfirst($g->post_status))?></p></div>
            <?php bow_form('withdraw',['gift'=>$g->ID]); ?><button class="under" data-confirm="Withdraw this gift from the catalog?">Withdraw</button></form></div>
        <?php endforeach; endif; endif; endif; ?>