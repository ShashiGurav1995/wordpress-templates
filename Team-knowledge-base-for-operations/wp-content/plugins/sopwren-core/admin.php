<?php
defined('ABSPATH') || exit;
/* wp-admin: an overview of every workspace, upcoming demo calls and the sample data switch. */

add_action('admin_menu',function(){
    add_menu_page('Sopwren','Sopwren','manage_options','sopwren','sw_admin_page','dashicons-book-alt',3);
    add_submenu_page('sopwren','Overview','Overview','manage_options','sopwren','sw_admin_page');
});
add_action('admin_post_sw_sample',function(){
    if(!current_user_can('manage_options'))wp_die('Not allowed.');
    check_admin_referer('sw_sample');
    if(($_POST['do']??'')==='remove'){
        sw_sample_remove();
        wp_safe_redirect(admin_url('admin.php?page=sopwren&sample=removed'));
        exit;
    }
    $r=sw_sample_load();
    if(is_string($r)){
        set_transient('sw_sample_msg_'.get_current_user_id(),$r,300);
        wp_safe_redirect(admin_url('admin.php?page=sopwren&sample=error'));
        exit;
    }
    // The passwords are shown once, then forgotten.
    if(is_array($r))set_transient('sw_sample_creds_'.get_current_user_id(),$r,300);
    wp_safe_redirect(admin_url('admin.php?page=sopwren&sample=loaded'));
    exit;
});

function sw_admin_page(){
    $orgs=get_posts(['post_type'=>'sw_org','post_status'=>'private','numberposts'=>-1]);
    $mrr=0;
    foreach($orgs as $o)if(sw_meta($o,'status')==='active')$mrr+=sw_price(sw_plan($o->ID),(string)sw_meta($o,'cycle'));
    $demos=get_posts(['post_type'=>'sw_demo','post_status'=>'private','numberposts'=>50,'meta_key'=>'_sw_date','orderby'=>'meta_value','order'=>'ASC','meta_query'=>[['key'=>'_sw_date','value'=>sw_today(),'compare'=>'>=']]]);
    $creds=get_transient('sw_sample_creds_'.get_current_user_id());
    delete_transient('sw_sample_creds_'.get_current_user_id());
    $err=get_transient('sw_sample_msg_'.get_current_user_id());
    delete_transient('sw_sample_msg_'.get_current_user_id());
    ?>
    <div class="wrap">
        <h1>Sopwren overview</h1>
        <?php if(($_GET['sample']??'')==='removed'):?><div class="notice notice-success"><p>The sample workspace, its users and its documents were removed.</p></div><?php endif?>
        <?php if($err):?><div class="notice notice-error"><p><?=esc_html($err)?></p></div><?php endif?>
        <?php if(is_array($creds)):?>
        <div class="notice notice-success"><p><strong>Sample workspace loaded.</strong> These passwords are shown only once. Log in at <a href="<?=esc_url(sw_url('login'))?>"><?=esc_html(sw_url('login'))?></a>.</p>
            <table class="widefat striped" style="max-width:640px;margin:0 0 12px"><thead><tr><th>Role</th><th>Name</th><th>Username</th><th>Password</th></tr></thead><tbody>
            <?php foreach($creds as [$role,$login,$pass,$name]):?><tr><td><?=esc_html(SW_ROLES[$role][0])?></td><td><?=esc_html($name)?></td><td><code><?=esc_html($login)?></code></td><td><code><?=esc_html($pass)?></code></td></tr><?php endforeach?>
            </tbody></table></div>
        <?php endif?>
        <p>Every workspace on this site. Test-mode monthly recurring revenue: <strong><?=esc_html(sw_money($mrr))?></strong>. Billing runs in test mode until a payment provider is connected with the <code>sopwren_checkout_url</code> filter.</p>
        <table class="widefat striped">
            <thead><tr><th>Workspace</th><th>Plan</th><th>Status</th><th>Teammates</th><th>Documents</th><th>In review</th><th>Due for review</th><th>Created</th></tr></thead>
            <tbody>
            <?php if(!$orgs):?><tr><td colspan="8">No workspaces yet. They appear here when someone signs up.</td></tr><?php endif?>
            <?php foreach($orgs as $o):
                $docs=sw_docs($o->ID);
                $review=count(array_filter($docs,fn($d)=>sw_work_state($d)==='review'));
                $stale=count(array_filter($docs,fn($d)=>sw_state($d)==='stale'));?>
                <tr>
                    <td><strong><?=esc_html(sw_name($o->ID))?></strong><?=sw_meta($o,'sample')?' <em>(sample)</em>':''?></td>
                    <td><?=esc_html(SW_PLANS[sw_plan($o->ID)]['name'])?><?=sw_meta($o,'status')==='active'?', '.esc_html(sw_meta($o,'cycle')==='year'?'yearly':'monthly'):''?></td>
                    <td><?=esc_html(sw_status_label($o->ID))?></td>
                    <td><?=count(sw_members($o->ID))?></td>
                    <td><?=count($docs)?></td>
                    <td><?=$review?></td>
                    <td><?=$stale?></td>
                    <td><?=esc_html(get_the_date('M j, Y',$o))?></td>
                </tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Upcoming demo calls</h2>
        <p>Booked from the <a href="<?=esc_url(sw_url('book-a-demo'))?>">Book a demo</a> page. Send each person the video link yourself.</p>
        <table class="widefat striped">
            <thead><tr><th>When</th><th>Name</th><th>Business</th><th>Email</th><th>Procedures live in</th><th>Note</th></tr></thead>
            <tbody>
            <?php if(!$demos):?><tr><td colspan="6">No demos booked.</td></tr><?php endif?>
            <?php foreach($demos as $d):?>
                <tr><td><?=esc_html(sw_date_label(sw_meta($d,'date'),'D, M j').', '.sw_time_label(sw_meta($d,'time')))?></td><td><?=esc_html(strtok(sw_name($d->ID),','))?></td><td><?=esc_html(sw_meta($d,'company'))?></td><td><a href="mailto:<?=esc_attr(sw_meta($d,'email'))?>"><?=esc_html(sw_meta($d,'email'))?></a></td><td><?=esc_html(sw_meta($d,'where')?:'Not given')?></td><td><?=esc_html(sw_meta($d,'note'))?></td></tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Sample data</h2>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
            <?php wp_nonce_field('sw_sample')?>
            <input type="hidden" name="action" value="sw_sample">
            <?php if(sw_sample_loaded()):?>
                <p>The sample workspace <em>Larkspur Linen Service</em> is loaded, with four sample logins. Remove it before going live.</p>
                <input type="hidden" name="do" value="remove">
                <?php submit_button('Remove sample data','delete','submit',false)?>
            <?php else:?>
                <p>Loads <em>Larkspur Linen Service</em>, a fictional commercial laundry with five spaces, documents at every stage, required reading, flags, alerts and test invoices. Use it on a test site only.</p>
                <input type="hidden" name="do" value="load">
                <?php submit_button('Load sample data','primary','submit',false)?>
            <?php endif?>
        </form>
    </div>
<?php }
