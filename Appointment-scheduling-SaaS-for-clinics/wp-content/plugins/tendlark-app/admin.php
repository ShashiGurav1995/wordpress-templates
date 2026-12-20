<?php
/* wp-admin: every workspace at a glance, review moderation, billing mode and sample data. */
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    $pending=count(get_posts(['post_type'=>'tl_review','post_status'=>'pending','numberposts'=>-1,'fields'=>'ids']));
    $badge=$pending?' <span class="awaiting-mod">'.$pending.'</span>':'';
    add_menu_page('Tendlark','Tendlark'.$badge,'tl_support','tendlark','tl_admin_page','dashicons-calendar-alt',26);
});
add_action('admin_post_tl_admin',function(){
    if(!current_user_can('tl_support'))wp_die('Not allowed.');
    check_admin_referer('tl_admin');
    $do=sanitize_key($_POST['do']??'');
    $msg='';
    if($do==='review_publish'||$do==='review_delete'){
        $r=get_post((int)($_POST['id']??0));
        if($r&&$r->post_type==='tl_review'){
            if($do==='review_publish'){wp_update_post(['ID'=>$r->ID,'post_status'=>'publish']);$msg='Review published.';}
            else{wp_delete_post($r->ID,true);$msg='Review deleted.';}
        }
    }elseif(current_user_can('manage_options')){
        if($do==='billing'){update_option('tl_test_billing',empty($_POST['test'])?0:1);$msg='Billing mode saved.';}
        if($do==='demo_load'){$msg=tl_demo_load();}
        if($do==='demo_remove'){tl_demo_remove();$msg='Sample data removed.';}
    }
    wp_safe_redirect(add_query_arg(['page'=>'tendlark','msg'=>rawurlencode($msg)],admin_url('admin.php')));
    exit;
});
function tl_admin_form($do,$label,$fields=[],$class='button'){
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" style="display:inline">';
    wp_nonce_field('tl_admin');
    echo '<input type="hidden" name="action" value="tl_admin"><input type="hidden" name="do" value="'.esc_attr($do).'">';
    foreach($fields as $k=>$v)echo '<input type="hidden" name="'.esc_attr($k).'" value="'.esc_attr($v).'">';
    echo '<button class="'.esc_attr($class).'">'.esc_html($label).'</button></form> ';
}
function tl_admin_page(){
    $msg=sanitize_text_field(wp_unslash($_GET['msg']??''));
    $workspaces=get_posts(['post_type'=>'tl_workspace','post_status'=>'publish','numberposts'=>200]);
    $pending=get_posts(['post_type'=>'tl_review','post_status'=>'pending','numberposts'=>50]);
    ?>
<div class="wrap">
<h1>Tendlark</h1>
<?php if($msg):?><div class="notice notice-success"><p><?=esc_html($msg)?></p></div><?php endif?>
<h2>Reviews waiting for a check (<?=count($pending)?>)</h2>
<?php if(!$pending):?><p>Nothing to check.</p><?php else:?>
<table class="widefat striped"><thead><tr><th>Clinic</th><th>Rating</th><th>Review</th><th>Sent</th><th></th></tr></thead><tbody>
<?php foreach($pending as $r):?>
<tr><td><b><?=esc_html(tl_meta($r,'clinic'))?></b><br><?=esc_html($r->post_title.', '.tl_meta($r,'role'))?></td><td><?=str_repeat('★',(int)tl_meta($r,'stars'))?></td><td><?=esc_html($r->post_content)?></td><td><?=esc_html(get_the_date('',$r))?></td>
<td><?php tl_admin_form('review_publish','Publish',['id'=>$r->ID],'button button-primary');tl_admin_form('review_delete','Delete',['id'=>$r->ID])?></td></tr>
<?php endforeach?>
</tbody></table>
<?php endif?>

<h2>Workspaces (<?=count($workspaces)?>)</h2>
<table class="widefat striped"><thead><tr><th>Clinic</th><th>Owner</th><th>Plan</th><th>Status</th><th>Team</th><th>Appointments this month</th><th>Booking page</th></tr></thead><tbody>
<?php foreach($workspaces as $ws): tl_billing_tick($ws); $state=tl_state($ws);?>
<tr>
<td><b><?=esc_html($ws->post_title)?></b><?=tl_is_sample($ws)?' <em>(sample)</em>':''?><br><small><?=esc_html(TL_SPECIALTIES[tl_meta($ws,'specialty','other')]??'')?> · <?=esc_html(tl_meta($ws,'tz'))?></small></td>
<td><?=esc_html(get_the_author_meta('display_name',$ws->post_author))?><br><small><?=esc_html(get_the_author_meta('user_email',$ws->post_author))?></small></td>
<td><?=esc_html(TL_PLANS[tl_plan($ws)]['label'].' ('.(tl_meta($ws,'cycle','month')==='year'?'yearly':'monthly').')')?></td>
<td><?=esc_html(ucfirst(str_replace('_',' ',$state)))?><?php if($state==='trialing'):?><br><small>ends <?=esc_html(tl_fmt(tl_meta($ws,'trial_end'),$ws,'j M Y'))?></small><?php endif?></td>
<td><?=count(tl_members($ws))?> (<?=tl_seats_used($ws)?> take appointments)</td>
<td><?=tl_bookings_this_month($ws)?></td>
<td><a href="<?=esc_url(tl_url('book/'.$ws->post_name))?>" target="_blank">/book/<?=esc_html($ws->post_name)?>/</a></td>
</tr>
<?php endforeach?>
</tbody></table>

<?php if(current_user_can('manage_options')):?>
<h2>Billing</h2>
<form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
<?php wp_nonce_field('tl_admin')?><input type="hidden" name="action" value="tl_admin"><input type="hidden" name="do" value="billing">
<label><input type="checkbox" name="test" value="1" <?php checked(get_option('tl_test_billing'))?>> Test billing: plan changes activate straight away and add a test invoice, without taking payment.</label>
<p class="description">For live payments, a payment plugin returns its checkout URL from the <code>tendlark_checkout_url</code> filter and calls <code>tl_charge()</code> when a payment succeeds. Turn test billing off once it is connected.</p>
<p><button class="button">Save</button></p>
</form>

<h2>Sample data</h2>
<?php if(tl_has_samples()):?>
<p>A sample physiotherapy clinic, its team, patients, appointments and sample reviews are loaded. Their logins are in the file named in the README.</p>
<?php tl_admin_form('demo_remove','Remove sample data')?>
<?php else:?>
<p>Loads a fictional clinic with five team members, 24 patients, three weeks of past appointments and ten days ahead, plus six sample reviews. Use this on a test site only.</p>
<?php tl_admin_form('demo_load','Load sample data',[],'button button-primary')?>
<?php endif?>
<?php endif?>
</div>
<?php }
