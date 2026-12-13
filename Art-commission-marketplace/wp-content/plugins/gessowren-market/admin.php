<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    $pending=array_sum(gsw_moderation_counts());
    $badge=$pending?' <span class="awaiting-mod">'.(int)$pending.'</span>':'';
    add_menu_page('Gessowren moderation','Gessowren'.$badge,'gsw_moderate','gessowren','gsw_moderation_page','dashicons-art',26);
    add_submenu_page('gessowren','Gessowren moderation','Moderation'.$badge,'gsw_moderate','gessowren','gsw_moderation_page');
    add_submenu_page('gessowren','Sample data','Sample data','manage_options','gessowren-samples','gsw_samples_page');
});

function gsw_admin_button($op,$id,$label,$primary=false,$reason=false,$target='post'){
    ?>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-flex;gap:6px;margin:0 6px 6px 0">
        <?php wp_nonce_field('gsw_moderate_'.$target.$id)?>
        <input type="hidden" name="action" value="gsw_moderate"><input type="hidden" name="op" value="<?=esc_attr($op)?>"><input type="hidden" name="id" value="<?=(int)$id?>"><input type="hidden" name="target" value="<?=esc_attr($target)?>">
        <?php if($reason):?><input name="reason" required maxlength="200" placeholder="Reason the member will see" style="min-width:240px"><?php endif?>
        <button class="button <?=$primary?'button-primary':''?>"><?=esc_html($label)?></button>
    </form>
    <?php
}

function gsw_moderation_page(){
    if(!current_user_can('gsw_moderate'))return;
    $offers=gsw_posts('offer',['post_status'=>'pending']);
    $artists=gsw_unchecked_artists();
    $reviews=gsw_posts('review',['post_status'=>'pending']);
    $reports=gsw_posts('report',['post_status'=>'pending']);
    $card='class="card" style="max-width:none"';
    ?>
    <div class="wrap">
    <h1>Gessowren moderation</h1>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Saved.</p></div><?php endif?>
    <p>New and edited listings stay hidden until they’re approved here. Check that the example image matches the artist’s portfolio, that the tiers say clearly what’s included, and that nothing suggests traced, copied or AI-generated work. A portfolio check confirms the linked portfolio shows the same hand over time. It isn’t a guarantee of quality.</p>

    <h2>Listings waiting for review (<?=count($offers)?>)</h2>
    <?php if(!$offers):?><p>No listings are waiting.</p><?php endif?>
    <?php foreach($offers as $p):$artist=get_userdata($p->post_author);?>
    <div <?=$card?>>
        <h3><?=esc_html($p->post_title)?> <small>(<?=esc_html(gsw_style($p).', '.gsw_meta($p,'medium'))?>)</small></h3>
        <p><strong>Artist:</strong> <?=esc_html($artist?gsw_studio($artist->ID).', '.$artist->display_name.' ('.$artist->user_email.')':'Unknown')?>.
            <strong>Portfolio:</strong> <?php if($link=gsw_umeta($p->post_author,'portfolio')):?><a href="<?=esc_url($link)?>" target="_blank" rel="noopener noreferrer"><?=esc_html($link)?></a><?php endif?><?=gsw_umeta($p->post_author,'verified')?' (checked)':' (not checked yet)'?></p>
        <p><strong>Tiers:</strong> <?=esc_html(implode('; ',array_map(fn($k,$t)=>GSW_TIERS[$k][0].' '.gsw_money($t[0]).', '.$t[1].' days, '.$t[2].' revisions: '.$t[3],array_keys(gsw_tiers($p)),gsw_tiers($p))))?></p>
        <p><strong>Add-ons:</strong> <?=esc_html('extra subject '.((float)gsw_meta($p,'extra')?gsw_money(gsw_meta($p,'extra')):'not offered').', commercial licence '.((float)gsw_meta($p,'commercial')?gsw_money(gsw_meta($p,'commercial')):'not offered').', rush '.(gsw_meta($p,'rush')?'allowed':'not offered'))?>. <strong>Delivery:</strong> <?=esc_html(implode(', ',array_map(fn($f)=>GSW_FORMATS[$f][0],(array)gsw_meta($p,'formats'))).', '.gsw_meta($p,'size'))?></p>
        <p><?=nl2br(esc_html($p->post_content))?></p>
        <?php if(gsw_media($p)):?><p><img src="<?=esc_url(gsw_media($p))?>" alt="" style="max-width:320px;height:auto;border-radius:4px"></p><?php endif?>
        <?php gsw_admin_button('approve',$p->ID,'Approve and publish',true); gsw_admin_button('reject',$p->ID,'Return to artist',false,true)?>
    </div>
    <?php endforeach?>

    <h2>Portfolios to check (<?=count($artists)?>)</h2>
    <?php if(!$artists):?><p>Every artist with a listing has a checked portfolio.</p><?php endif?>
    <?php foreach($artists as $u):?>
    <div <?=$card?>>
        <p><strong><?=esc_html(gsw_studio($u->ID))?></strong>, <?=esc_html($u->display_name.' in '.gsw_umeta($u->ID,'city').', '.gsw_umeta($u->ID,'country'))?> (<?=esc_html($u->user_email)?>)</p>
        <p>Portfolio: <a href="<?=esc_url(gsw_umeta($u->ID,'portfolio'))?>" target="_blank" rel="noopener noreferrer"><?=esc_html(gsw_umeta($u->ID,'portfolio'))?></a>. Media: <?=esc_html(implode(', ',(array)gsw_umeta($u->ID,'media')))?></p>
        <?php gsw_admin_button('verify',$u->ID,'Mark portfolio checked',true,false,'user'); gsw_admin_button('unverify',$u->ID,'Ask for a correction',false,true,'user')?>
    </div>
    <?php endforeach?>

    <h2>Reviews waiting for review (<?=count($reviews)?>)</h2>
    <?php if(!$reviews):?><p>No reviews are waiting.</p><?php endif?>
    <?php foreach($reviews as $r):?>
    <div <?=$card?>>
        <p><strong><?=(int)gsw_meta($r,'stars')?> of 5 stars</strong> from <?=esc_html($r->post_title)?> for <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a></p>
        <p><?=nl2br(esc_html($r->post_content))?></p>
        <?php gsw_admin_button('publish_review',$r->ID,'Publish review',true); gsw_admin_button('delete_review',$r->ID,'Delete review')?>
    </div>
    <?php endforeach?>

    <h2>Open reports (<?=count($reports)?>)</h2>
    <?php if(!$reports):?><p>No open reports.</p><?php endif?>
    <?php foreach($reports as $r):$by=get_userdata((int)gsw_meta($r,'reporter'));?>
    <div <?=$card?>>
        <p><strong><?=esc_html(gsw_meta($r,'reason'))?></strong>, about <a href="<?=esc_url(get_permalink($r->post_parent))?>"><?=esc_html(get_the_title($r->post_parent))?></a>, from <?=esc_html($by?$by->display_name:'a member')?></p>
        <?php if($r->post_content):?><p><?=nl2br(esc_html($r->post_content))?></p><?php endif?>
        <?php gsw_admin_button('hide',$r->ID,'Hide listing',true,true); gsw_admin_button('resolve',$r->ID,'Close report')?>
    </div>
    <?php endforeach?>

    <h2>Everything else</h2>
    <p><a href="<?=esc_url(admin_url('edit.php?post_type=gsw_offer'))?>">All listings</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=gsw_thread&post_status=private'))?>">Commissions and questions</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=gsw_review'))?>">All reviews</a> | <a href="<?=esc_url(admin_url('edit.php?post_type=gsw_report'))?>">All reports</a><?php if(current_user_can('manage_options')):?> | <a href="<?=esc_url(admin_url('admin.php?page=gessowren-samples'))?>">Sample data</a><?php endif?></p>
    </div>
    <?php
}

add_action('admin_post_gsw_moderate',function(){
    $id=(int)($_POST['id']??0);
    $target=($_POST['target']??'')==='user'?'user':'post';
    if(!current_user_can('gsw_moderate'))wp_die('Moderator access is required.');
    check_admin_referer('gsw_moderate_'.$target.$id);
    $op=sanitize_key($_POST['op']??'');
    $reason=sanitize_text_field(wp_unslash($_POST['reason']??''));
    $back=['back_link'=>true];
    if($target==='user'){
        if(!get_userdata($id))wp_die('That member no longer exists.');
        $url=gsw_url('account',['tab'=>'profile']);
        if($op==='verify'){
            update_user_meta($id,'gsw_verified',1);
            delete_user_meta($id,'gsw_check_note');
            gsw_notify($id,'Your portfolio is checked','Your listings now show “Portfolio checked”.',$url);
        }elseif($op==='unverify'){
            if(!$reason)wp_die('Add a reason for the artist.','Gessowren',$back);
            delete_user_meta($id,'gsw_verified');
            update_user_meta($id,'gsw_check_note',$reason);
            gsw_notify($id,'Please check your portfolio link',$reason,$url);
        }else wp_die('That action isn’t available.');
        wp_safe_redirect(admin_url('admin.php?page=gessowren&done=1'));
        exit;
    }
    $post=get_post($id);
    if(!$post)wp_die('That item no longer exists.');
    $notify=function($item,$subject,$text){
        gsw_notify((int)$item->post_author,$subject,$text,gsw_url('account',['tab'=>'listings']));
    };
    switch($post->post_type.':'.$op){
        case 'gsw_offer:approve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            gsw_set($id,'approved',1);
            delete_post_meta($id,'_gsw_reject_reason');
            $notify($post,'Your listing is live',$post->post_title.' is now open for commissions on Gessowren.');
            break;
        case 'gsw_offer:reject':
            if(!$reason)wp_die('Add a reason for the artist.','Gessowren',$back);
            wp_update_post(['ID'=>$id,'post_status'=>'draft']);
            gsw_set($id,'reject_reason',$reason);
            gsw_set($id,'approved',0);
            $notify($post,'Your listing needs changes',$reason);
            break;
        case 'gsw_review:publish_review':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'gsw_review:delete_review':
            wp_trash_post($id);
            break;
        case 'gsw_report:hide':
            $item=get_post($post->post_parent);
            if(!$reason)wp_die('Add a reason for the artist.','Gessowren',$back);
            if($item){
                wp_update_post(['ID'=>$item->ID,'post_status'=>'draft']);
                gsw_set($item,'reject_reason',$reason);
                gsw_set($item,'approved',0);
                $notify($item,'Your listing was hidden',$reason);
            }
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        case 'gsw_report:resolve':
            wp_update_post(['ID'=>$id,'post_status'=>'publish']);
            break;
        default:
            wp_die('That action isn’t available.');
    }
    wp_safe_redirect(admin_url('admin.php?page=gessowren&done=1'));
    exit;
});

function gsw_samples_page(){
    if(!current_user_can('manage_options'))return;
    $has=(bool)gsw_posts('offer',['post_status'=>'any','meta_key'=>'_gsw_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids']);
    ?>
    <div class="wrap"><h1>Gessowren sample data</h1>
    <?php if(isset($_GET['error'])):?><div class="notice notice-error"><p><?=esc_html(sanitize_text_field(wp_unslash($_GET['error'])))?></p></div><?php endif?>
    <?php if(isset($_GET['done'])):?><div class="notice notice-success"><p>Done.</p></div><?php endif?>
    <p>Sample data adds 10 fictional artists and 16 commission listings with illustrative ratings and reviews. The example images are public-domain museum works, credited on each listing. Use it on a test site only. Sample listings are left out of the sitemap and structured data, and are marked noindex.</p>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('gsw_samples')?>
        <input type="hidden" name="action" value="gsw_samples">
        <?php if($has):?><button class="button" name="op" value="remove">Remove sample data</button>
        <?php else:?><button class="button button-primary" name="op" value="install">Load sample data</button><?php endif?>
    </form></div>
    <?php
}
add_action('admin_post_gsw_samples',function(){
    if(!current_user_can('manage_options'))wp_die('Administrator access is required.');
    check_admin_referer('gsw_samples');
    try{
        ($_POST['op']??'')==='remove'?gsw_demo_remove():gsw_demo_install();
        wp_safe_redirect(admin_url('admin.php?page=gessowren-samples&done=1'));
    }catch(RuntimeException $e){
        wp_safe_redirect(admin_url('admin.php?page=gessowren-samples&error='.rawurlencode($e->getMessage())));
    }
    exit;
});
