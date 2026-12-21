<?php
defined('ABSPATH') || exit;
/* wp-admin: an overview of every workspace, upcoming demo calls and the sample data switch. */

add_action('admin_menu',function(){
    add_menu_page('Replyfern','Replyfern','manage_options','replyfern','rf_admin_page','dashicons-format-chat',3);
    add_submenu_page('replyfern','Overview','Overview','manage_options','replyfern','rf_admin_page');
});
add_action('admin_post_rf_sample',function(){
    if(!current_user_can('manage_options'))wp_die('Not allowed.');
    check_admin_referer('rf_sample');
    if(($_POST['do']??'')==='remove'){
        rf_sample_remove();
        wp_safe_redirect(admin_url('admin.php?page=replyfern&sample=removed'));
        exit;
    }
    $r=rf_sample_load();
    if(is_string($r)){
        set_transient('rf_sample_msg_'.get_current_user_id(),$r,300);
        wp_safe_redirect(admin_url('admin.php?page=replyfern&sample=error'));
        exit;
    }
    // The passwords are shown once, then forgotten.
    if(is_array($r))set_transient('rf_sample_creds_'.get_current_user_id(),$r,300);
    wp_safe_redirect(admin_url('admin.php?page=replyfern&sample=loaded'));
    exit;
});

function rf_admin_page(){
    $orgs=get_posts(['post_type'=>'rf_org','post_status'=>'private','numberposts'=>-1]);
    $mrr=0;
    foreach($orgs as $o)if(rf_meta($o,'status')==='active')$mrr+=rf_price(rf_plan($o->ID),(string)rf_meta($o,'cycle'));
    $demos=get_posts(['post_type'=>'rf_demo','post_status'=>'private','numberposts'=>50,'meta_key'=>'_rf_date','orderby'=>'meta_value','order'=>'ASC','meta_query'=>[['key'=>'_rf_date','value'=>rf_today(),'compare'=>'>=']]]);
    $creds=get_transient('rf_sample_creds_'.get_current_user_id());
    delete_transient('rf_sample_creds_'.get_current_user_id());
    $err=get_transient('rf_sample_msg_'.get_current_user_id());
    delete_transient('rf_sample_msg_'.get_current_user_id());
    $has_sample=(bool)get_posts(['post_type'=>'rf_org','post_status'=>'private','numberposts'=>1,'fields'=>'ids','meta_query'=>[['key'=>'_rf_sample','value'=>'1']]]);
    ?>
    <div class="wrap">
        <h1>Replyfern overview</h1>
        <?php if(($_GET['sample']??'')==='removed'):?><div class="notice notice-success"><p>The sample workspace, its users, contacts and conversations were removed.</p></div><?php endif?>
        <?php if($err):?><div class="notice notice-error"><p><?=esc_html($err)?></p></div><?php endif?>
        <?php if(is_array($creds)):?>
        <div class="notice notice-success"><p><strong>Sample workspace loaded.</strong> These passwords are shown only once. Log in at <a href="<?=esc_url(rf_url('login'))?>"><?=esc_html(rf_url('login'))?></a>.</p>
            <table class="widefat striped" style="max-width:640px;margin:0 0 12px"><thead><tr><th>Role</th><th>Name</th><th>Username</th><th>Password</th></tr></thead><tbody>
            <?php foreach($creds as [$role,$login,$pass,$name]):?><tr><td><?=esc_html(RF_ROLES[$role][0])?></td><td><?=esc_html($name)?></td><td><code><?=esc_html($login)?></code></td><td><code><?=esc_html($pass)?></code></td></tr><?php endforeach?>
            </tbody></table></div>
        <?php endif?>
        <p>Every workspace on this site. Test-mode monthly recurring revenue: <strong><?=esc_html(rf_money($mrr))?></strong>. Billing runs in test mode until a payment provider is connected with the <code>replyfern_checkout_url</code> filter, and messages are recorded without being sent until a WhatsApp provider is connected with <code>replyfern_send_message</code>.</p>
        <table class="widefat striped">
            <thead><tr><th>Workspace</th><th>Plan</th><th>Status</th><th>Teammates</th><th>Numbers</th><th>Open</th><th>Unassigned</th><th>Contacts</th><th>Created</th></tr></thead>
            <tbody>
            <?php if(!$orgs):?><tr><td colspan="9">No workspaces yet. They appear here when someone signs up.</td></tr><?php endif?>
            <?php foreach($orgs as $o):
                $open=rf_posts('conv',$o->ID,['fields'=>'ids','meta_query'=>[['key'=>'_rf_status','value'=>'open']]]);
                $free=array_filter($open,fn($id)=>!rf_assignee($id));?>
                <tr>
                    <td><strong><?=esc_html(rf_name($o->ID))?></strong><?=rf_meta($o,'sample')?' <em>(sample)</em>':''?></td>
                    <td><?=esc_html(RF_PLANS[rf_plan($o->ID)]['name'])?><?=rf_meta($o,'status')==='active'?', '.esc_html(rf_meta($o,'cycle')==='year'?'yearly':'monthly'):''?></td>
                    <td><?=esc_html(rf_status_label($o->ID))?></td>
                    <td><?=count(rf_members($o->ID))?></td>
                    <td><?=count(rf_numbers($o->ID))?></td>
                    <td><?=count($open)?></td>
                    <td><?=count($free)?></td>
                    <td><?=count(rf_posts('contact',$o->ID,['fields'=>'ids']))?></td>
                    <td><?=esc_html(get_the_date('M j, Y',$o))?></td>
                </tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Upcoming demo calls</h2>
        <table class="widefat striped" style="max-width:900px">
            <thead><tr><th>When</th><th>Who</th><th>Email</th><th>Messages a day</th><th>Note</th></tr></thead>
            <tbody>
            <?php if(!$demos):?><tr><td colspan="5">No demos booked.</td></tr><?php endif?>
            <?php foreach($demos as $d):?>
                <tr><td><?=esc_html(rf_date_label(rf_meta($d,'date'),'D, M j').' '.rf_time_label(rf_meta($d,'time')))?></td><td><?=esc_html(rf_name($d->ID))?></td><td><?=esc_html(rf_meta($d,'email'))?></td><td><?=esc_html(rf_meta($d,'volume'))?></td><td><?=esc_html(rf_meta($d,'note'))?></td></tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Sample data</h2>
        <p>Loads <em>Marigold Lane Salon &amp; Spa</em>, a fictional salon with one WhatsApp number, three inboxes, five teammates, contacts and conversations in every state: new and unassigned, past the response target, with the reply window closing or closed, waiting on the customer, resolved with ratings, opted out and spam. Use it on a test site only. Search engines should be discouraged under Settings, Reading.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-block;margin-right:8px">
            <?php wp_nonce_field('rf_sample')?><input type="hidden" name="action" value="rf_sample"><input type="hidden" name="do" value="load">
            <button class="button button-primary"><?=$has_sample?'Reload sample data':'Load sample data'?></button>
        </form>
        <?php if($has_sample):?>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-block" onsubmit="return confirm('Remove the sample workspace and its users?')">
            <?php wp_nonce_field('rf_sample')?><input type="hidden" name="action" value="rf_sample"><input type="hidden" name="do" value="remove">
            <button class="button">Remove sample data</button>
        </form>
        <?php endif?>
    </div>
    <?php
}
