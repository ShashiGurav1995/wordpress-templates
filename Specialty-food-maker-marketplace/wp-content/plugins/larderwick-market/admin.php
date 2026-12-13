<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    $pending=array_sum(lwk_moderation_counts());
    $badge=$pending?' <span class="awaiting-mod">'.(int)$pending.'</span>':'';
    add_menu_page('Larderwick moderation','Larderwick'.$badge,'lwk_moderate','larderwick','lwk_moderation_page','dashicons-carrot',26);
    add_submenu_page('larderwick','Larderwick moderation','Moderation'.$badge,'lwk_moderate','larderwick','lwk_moderation_page');
    add_submenu_page('larderwick','Sample data','Sample data','manage_options','larderwick-samples','lwk_samples_page');
});

function lwk_admin_button($op,$id,$label,$primary=false,$reason=false,$target='post'){
    ?>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-flex;gap:6px;margin:0 6px 6px 0">
        <?php wp_nonce_field('lwk_moderate_'.$target.$id)?>
        <input type="hidden" name="action" value="lwk_moderate"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="id" value="<?=(int)$id?>"><input type="hidden" name="target" value="<?=esc_attr($target)?>">
        <?php if($reason):?><input name="reason" required maxlength="200" placeholder="Reason the member will see" style="min-width:240px"><?php endif?>
        <button class="button <?=$primary?'button-primary':''?>"><?=esc_html($label)?></button>
    </form>
    <?php
}

function lwk_moderation_page(){
    if(!current_user_can('lwk_moderate'))return;
    $items=lwk_posts('item',['post_status'=>'pending']);
    $makers=lwk_unchecked_makers();
    $shops=lwk_pending_shops();
    $reviews=lwk_posts('review',['post_status'=>'pending']);
    $reports=lwk_posts('report',['post_status'=>'pending']);
    $card='class="card" style="max-width:none"';
    ?>
    <div class="wrap">
    <h1>Larderwick moderation</h1>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Saved.</p></div><?php endif?>
    <p>New and edited listings stay hidden until they’re approved here. Check that each listing names its ingredients and allergens, and that the category matches the maker’s licence. Checking a licence confirms the number looks right against the state’s public records. It isn’t a kitchen inspection.</p>

    <h2>Listings waiting for review (<?=count($items)?>)</h2>
    <?php if(!$items):?><p>No listings are waiting.</p><?php endif?>
    <?php foreach($items as $p):$maker=get_userdata($p->post_author);$tasting=lwk_is_tasting($p);?>
    <div <?=$card?>>
        <h3><?=esc_html($p->post_title)?> <small>(<?=$tasting?'tasting or class':'food'?>, <?=esc_html(LWK_CATEGORIES[lwk_meta($p,'cat')][0]??'')?>)</small></h3>
        <p><strong>Maker:</strong> <?=esc_html($maker?lwk_kitchen($maker->ID).', '.$maker->display_name.' ('.$maker->user_email.')':'Unknown')?>. <strong>Licence:</strong> <?=esc_html(lwk_umeta($p->post_author,'licence').' '.lwk_umeta($p->post_author,'licence_no'))?><?=lwk_umeta($p->post_author,'verified')?' (checked)':' (not checked yet)'?></p>
        <?php if($tasting):?>
        <p><strong>Session:</strong> <?=esc_html(implode(', ',(array)lwk_meta($p,'days')).' at '.lwk_hour_label(lwk_meta($p,'start')).', '.lwk_meta($p,'duration').' minutes, '.lwk_meta($p,'seats').' seats, '.lwk_money(lwk_meta($p,'price')).' a seat')?>. <strong>Private address:</strong> <?=esc_html(lwk_meta($p,'address'))?></p>
        <?php else:?>
        <p><strong>Pack:</strong> <?=esc_html(lwk_meta($p,'unit').', '.lwk_money(lwk_meta($p,'price')).', batch '.lwk_meta($p,'batch').' of '.lwk_meta($p,'batch_size').' made '.lwk_meta($p,'made'))?><?php if((float)lwk_meta($p,'wholesale')):?>. <strong>Wholesale:</strong> <?=esc_html(lwk_money(lwk_meta($p,'wholesale')).' a unit in cases of '.lwk_meta($p,'case_qty'))?><?php endif?></p>
        <p><strong>Ingredients:</strong> <?=esc_html(lwk_meta($p,'ingredients'))?>. <strong>Allergens:</strong> <?=esc_html(lwk_meta($p,'allergens')?:'none declared')?></p>
        <?php endif?>
        <p><?=nl2br(esc_html($p->post_content))?></p>
        <?php if(lwk_media($p)):?><p><img src="<?=esc_url(lwk_media($p))?>" alt="" style="max-width:320px;height:auto;border-radius:6px"></p><?php endif?>
        <?php lwk_admin_button('approve',$p->ID,'Approve and publish',true); lwk_admin_button('reject',$p->ID,'Return to maker',false,true)?>
    </div>
    <?php endforeach?>

    <h2>Maker licences to check (<?=count($makers)?>)</h2>
    <?php if(!$makers):?><p>Every maker with a listing has a checked licence.</p><?php endif?>
    <?php foreach($makers as $u):?>
    <div <?=$card?>>
        <p><strong><?=esc_html(lwk_kitchen($u->ID))?></strong>, <?=esc_html($u->display_name.' in '.lwk_umeta($u->ID,'town'))?> (<?=esc_html($u->user_email)?>)</p>
        <p><?=esc_html(lwk_umeta($u->ID,'licence'))?>, number <b><?=esc_html(lwk_umeta($u->ID,'licence_no'))?></b></p>
        <?php lwk_admin_button('verify',$u->ID,'Mark licence checked',true,false,'user'); lwk_admin_button('unverify',$u->ID,'Ask for a correction',false,true,'user')?>
    </div>
    <?php endforeach?>

    <h2>Shops asking for wholesale prices (<?=count($shops)?>)</h2>
    <?php if(!$shops):?><p>No shop applications are waiting.</p><?php endif?>
    <?php foreach($shops as $u):?>
    <div <?=$card?>>
        <p><strong><?=esc_html(lwk_umeta($u->ID,'shop'))?></strong>, <?=esc_html(lwk_umeta($u->ID,'shop_type')?:'type not given')?> in <?=esc_html(lwk_umeta($u->ID,'shop_town')?:'town not given')?>. Applied by <?=esc_html($u->display_name.' ('.$u->user_email.')')?>.</p>
        <?php if($site=lwk_umeta($u->ID,'shop_site')):?><p><a href="<?=esc_url($site)?>" target="_blank" rel="noopener noreferrer"><?=esc_html($site)?></a></p><?php endif?>
        <?php lwk_admin_button('shop_ok',$u->ID,'Verify shop',true,false,'user'); lwk_admin_button('shop_no',$u->ID,'Decline',false,true,'user')?>
    </div>
    <?php endforeach?>

    <h2>Reviews waiting for review (<?=count($reviews)?>)</h2>
    <?php if(!$reviews):?><p>No reviews are waiting.</p><?php endif?>
    <?php foreach($reviews as $r):?>
    <div <?=$card?>>
        <p><strong><?=(int)lwk_meta($r,'stars')?> of 5 stars</strong> from <?=esc_html($r->post_title)?> for <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a></p>
        <p><?=nl2br(esc_html($r->post_content))?></p>
        <?php lwk_admin_button('publish_review',$r->ID,'Publish review',true); lwk_admin_button('delete_review',$r->ID,'Delete review')?>
    </div>
    <?php endforeach?>

    <h2>Open reports (<?=count($reports)?>)</h2>
    <?php if(!$reports):?><p>No open reports.</p><?php endif?>
    <?php foreach($reports as $r):$by=get_userdata((int)lwk_meta($r,'reporter'));?>
    <div <?=$card?>>
        <p><strong><?=esc_html(lwk_meta($r,'reason'))?></strong>, about <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a>, from <?=esc_html($by?$by->display_name:'a member')?></p>
        <?php if($r->post_content):?><p><?=nl2br(esc_html($r->post_content))?></p><?php endif?>
        <?php lwk_admin_button('hide',$r->ID,'Hide listing',true,true); lwk_admin_button('resolve',$r->ID,'Close report')?>
    </div>
    <?php endforeach?>

    <h2>Everything else</h2>
    <p><a href="<?=esc_url(admin_url('edit.php?post_type=lwk_item'))?>">All listings</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=lwk_thread&post_status=private'))?>">Orders, bookings and questions</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=lwk_review'))?>">All reviews</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=lwk_report'))?>">All reports</a><?php if(current_user_can('manage_options')):?> | <a href="<?=esc_url(admin_url('admin.php?page=larderwick-samples'))?>">Sample data</a><?php endif?></p>
    </div>
    <?php
}

add_action('admin_post_lwk_moderate',function(){
    $id=(int)($_POST['id']??0);
    $target=($_POST['target']??'')==='user'?'user':'post';
    if(!current_user_can('lwk_moderate'))wp_die('Moderator access is required.');
    check_admin_referer('lwk_moderate_'.$target.$id);
    $op=sanitize_key($_POST['op']??'');
    $reason=sanitize_text_field(wp_unslash($_POST['reason']??''));
    $back=['back_link'=>true];
    if($target==='user'){
        $u=get_userdata($id);
        if(!$u)wp_die('That member no longer exists.');
        $url=lwk_url('account',['tab'=>$op==='verify'||$op==='unverify'?'profile':'shop']);
        switch($op){
            case 'verify':
                update_user_meta($id,'lwk_verified',1);
                lwk_notify($id,'Your licence is checked','Your listings now show “Licence checked”.',$url);
                break;
            case 'unverify':
                if(!$reason)wp_die('Add a reason for the maker.','Larderwick',$back);
                delete_user_meta($id,'lwk_verified');
                update_user_meta($id,'lwk_licence_note',$reason);
                lwk_notify($id,'Please check your licence details',$reason,$url);
                break;
            case 'shop_ok':
                update_user_meta($id,'lwk_shop_status','verified');
                lwk_notify($id,'Wholesale prices are on','Your shop is verified. Listings that offer cases now show wholesale prices.',$url);
                break;
            case 'shop_no':
                if(!$reason)wp_die('Add a reason for the shop.','Larderwick',$back);
                update_user_meta($id,'lwk_shop_status','declined');
                update_user_meta($id,'lwk_shop_note',$reason);
                lwk_notify($id,'Your wholesale application',$reason,$url);
                break;
            default:
                wp_die('That action isn’t available.');
        }
        wp_safe_redirect(admin_url('admin.php?page=larderwick&done=1'));
        exit;
    }
    $post=get_post($id);
    if(!$post)wp_die('That item no longer exists.');
    $notify=function($item,$subject,$text){
        lwk_notify((int)$item->post_author,$subject,$text,lwk_url('account',['tab'=>'listings']));
    };
    switch($post->post_type.':'.$op){
        case 'lwk_item:approve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            lwk_set($id,'approved',1);
            delete_post_meta($id,'_lwk_reject_reason');
            $notify($post,'Your listing is live',$post->post_title.' is now on Larderwick.');
            break;
        case 'lwk_item:reject':
            if(!$reason)wp_die('Add a reason for the maker.','Larderwick',$back);
            wp_update_post(['ID'=>$id,'post_status'=>'draft']);
            lwk_set($id,'reject_reason',$reason);
            lwk_set($id,'approved',0);
            $notify($post,'Your listing needs changes',$reason);
            break;
        case 'lwk_review:publish_review':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'lwk_review:delete_review':
            wp_trash_post($id);
            break;
        case 'lwk_report:hide':
            $item=get_post($post->post_parent);
            if(!$reason)wp_die('Add a reason for the maker.','Larderwick',$back);
            if($item){
                wp_update_post(['ID'=>$item->ID,'post_status'=>'draft']);
                lwk_set($item,'reject_reason',$reason);
                lwk_set($item,'approved',0);
                $notify($item,'Your listing was hidden',$reason);
            }
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'lwk_report:resolve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        default:
            wp_die('That action isn’t available.');
    }
    wp_safe_redirect(admin_url('admin.php?page=larderwick&done=1'));
    exit;
});

function lwk_samples_page(){
    if(!current_user_can('manage_options'))return;
    $has=(bool)lwk_posts('item',['post_status'=>'any','meta_key'=>'_lwk_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids']);
    ?>
    <div class="wrap"><h1>Larderwick sample data</h1>
    <?php if(isset($_GET['error'])):?><div class="notice notice-error"><p><?=esc_html(sanitize_text_field(wp_unslash($_GET['error'])))?></p></div><?php endif?>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Done.</p></div><?php endif?>
    <p>Sample data adds 10 fictional makers, 14 foods and 4 tastings with illustrative ratings and reviews. Use it on a test site only. Sample listings are left out of the sitemap and structured data, and are marked noindex.</p>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('lwk_samples')?>
        <input type="hidden" name="action" value="lwk_samples">
        <?php if($has):?><button class="button" name="op" value="remove">Remove sample data</button>
        <?php else:?><button class="button button-primary" name="op" value="install">Load sample data</button><?php endif?>
    </form></div>
    <?php
}
add_action('admin_post_lwk_samples',function(){
    if(!current_user_can('manage_options'))wp_die('Administrator access is required.');
    check_admin_referer('lwk_samples');
    try{
        ($_POST['op']??'')==='remove'?lwk_demo_remove():lwk_demo_install();
        wp_safe_redirect(admin_url('admin.php?page=larderwick-samples&done=1'));
    }catch(RuntimeException $e){
        wp_safe_redirect(admin_url('admin.php?page=larderwick-samples&error='.rawurlencode($e->getMessage())));
    }
    exit;
});
