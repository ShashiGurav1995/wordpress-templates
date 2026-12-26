<?php
defined('ABSPATH') || exit;
/* wp-admin: an overview of every workspace, upcoming demo calls and the sample data switch. */

add_action('admin_menu',function(){
    add_menu_page('Drillwren','Drillwren','manage_options','drillwren','dw_admin_page','dashicons-awards',3);
    add_submenu_page('drillwren','Overview','Overview','manage_options','drillwren','dw_admin_page');
});
add_action('admin_post_dw_sample',function(){
    if(!current_user_can('manage_options'))wp_die('Not allowed.');
    check_admin_referer('dw_sample');
    if(($_POST['do']??'')==='remove'){
        dw_sample_remove();
        wp_safe_redirect(admin_url('admin.php?page=drillwren&sample=removed'));
        exit;
    }
    $r=dw_sample_load();
    if(is_string($r)){
        set_transient('dw_sample_msg_'.get_current_user_id(),$r,300);
        wp_safe_redirect(admin_url('admin.php?page=drillwren&sample=error'));
        exit;
    }
    // The passwords are shown once, then forgotten.
    if(is_array($r))set_transient('dw_sample_creds_'.get_current_user_id(),$r,300);
    wp_safe_redirect(admin_url('admin.php?page=drillwren&sample=loaded'));
    exit;
});

function dw_admin_page(){
    $orgs=get_posts(['post_type'=>'dw_org','post_status'=>'private','numberposts'=>-1]);
    $mrr=0;
    foreach($orgs as $o)if(dw_meta($o,'status')==='active')$mrr+=dw_price(dw_plan($o->ID),(string)dw_meta($o,'cycle'));
    $demos=get_posts(['post_type'=>'dw_demo','post_status'=>'private','numberposts'=>50,'meta_key'=>'_dw_date','orderby'=>'meta_value','order'=>'ASC','meta_query'=>[['key'=>'_dw_date','value'=>dw_today(),'compare'=>'>=']]]);
    $creds=get_transient('dw_sample_creds_'.get_current_user_id());
    delete_transient('dw_sample_creds_'.get_current_user_id());
    $err=get_transient('dw_sample_msg_'.get_current_user_id());
    delete_transient('dw_sample_msg_'.get_current_user_id());
    ?>
    <div class="wrap">
        <h1>Drillwren overview</h1>
        <?php if(($_GET['sample']??'')==='removed'):?><div class="notice notice-success"><p>The sample workspace, its logins and its certificates were removed.</p></div><?php endif?>
        <?php if($err):?><div class="notice notice-error"><p><?=esc_html($err)?></p></div><?php endif?>
        <?php if(is_array($creds)):?>
        <div class="notice notice-success"><p><strong>Sample workspace loaded.</strong> These passwords are shown only once. Log in at <a href="<?=esc_url(dw_url('login'))?>"><?=esc_html(dw_url('login'))?></a>.</p>
            <table class="widefat striped" style="max-width:640px;margin:0 0 12px"><thead><tr><th>Role</th><th>Name</th><th>Username</th><th>Password</th></tr></thead><tbody>
            <?php foreach($creds as [$role,$login,$pass,$name]):?><tr><td><?=esc_html(DW_ROLES[$role][0])?></td><td><?=esc_html($name)?></td><td><code><?=esc_html($login)?></code></td><td><code><?=esc_html($pass)?></code></td></tr><?php endforeach?>
            </tbody></table></div>
        <?php endif?>
        <p>Every workspace on this site. Test-mode monthly recurring revenue: <strong><?=esc_html(dw_money($mrr))?></strong>. Billing runs in test mode until a payment provider is connected with the <code>drillwren_checkout_url</code> filter.</p>
        <table class="widefat striped">
            <thead><tr><th>Workspace</th><th>Plan</th><th>Status</th><th>Staff logins</th><th>People tracked</th><th>Courses</th><th>Compliance</th><th>Overdue or expired</th><th>Created</th></tr></thead>
            <tbody>
            <?php if(!$orgs):?><tr><td colspan="9">No workspaces yet. They appear here when someone signs up.</td></tr><?php endif?>
            <?php foreach($orgs as $o):
                $sum=dw_summary($o->ID,dw_people($o->ID));?>
                <tr>
                    <td><strong><?=esc_html(dw_name($o->ID))?></strong><?=dw_meta($o,'sample')?' <em>(sample)</em>':''?></td>
                    <td><?=esc_html(DW_PLANS[dw_plan($o->ID)]['name'])?><?=dw_meta($o,'status')==='active'?', '.esc_html(dw_meta($o,'cycle')==='year'?'yearly':'monthly'):''?></td>
                    <td><?=esc_html(dw_status_label($o->ID))?></td>
                    <td><?=count(dw_staff($o->ID))?></td>
                    <td><?=count(dw_people($o->ID))?></td>
                    <td><?=count(dw_courses($o->ID))?></td>
                    <td><?=$sum['total']?(int)$sum['rate'].'%':'-'?></td>
                    <td><?=(int)($sum['n']['overdue']+$sum['n']['expired'])?></td>
                    <td><?=esc_html(get_the_date('M j, Y',$o))?></td>
                </tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Upcoming demo calls</h2>
        <p>Booked from the <a href="<?=esc_url(dw_url('book-a-demo'))?>">Book a demo</a> page. Send each person the video link yourself.</p>
        <table class="widefat striped">
            <thead><tr><th>When</th><th>Name</th><th>Business</th><th>Email</th><th>People to track</th><th>Industry</th><th>Note</th></tr></thead>
            <tbody>
            <?php if(!$demos):?><tr><td colspan="7">No demos booked.</td></tr><?php endif?>
            <?php foreach($demos as $d):?>
                <tr><td><?=esc_html(dw_date_label(dw_meta($d,'date'),'D, M j').', '.dw_time_label(dw_meta($d,'time')))?></td><td><?=esc_html(strtok(dw_name($d->ID),','))?></td><td><?=esc_html(dw_meta($d,'company'))?></td><td><a href="mailto:<?=esc_attr(dw_meta($d,'email'))?>"><?=esc_html(dw_meta($d,'email'))?></a></td><td><?=esc_html(dw_meta($d,'headcount')?:'Not given')?></td><td><?=esc_html(dw_meta($d,'industry')?:'Not given')?></td><td><?=esc_html(dw_meta($d,'note'))?></td></tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Sample data</h2>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
            <?php wp_nonce_field('dw_sample')?>
            <input type="hidden" name="action" value="dw_sample">
            <?php if(dw_sample_loaded()):?>
                <p>The sample workspace <em>Fernhaven Freight &amp; Storage</em> is loaded, with four sample logins. Remove it before going live.</p>
                <input type="hidden" name="do" value="remove">
                <?php submit_button('Remove sample data','delete','submit',false)?>
            <?php else:?>
                <p>Loads <em>Fernhaven Freight &amp; Storage</em>, a fictional warehouse and delivery business with two sites, 24 people, eight required courses, certificates in every state, training sessions with bookings, alerts and test invoices. Use it on a test site only.</p>
                <input type="hidden" name="do" value="load">
                <?php submit_button('Load sample data','primary','submit',false)?>
            <?php endif?>
        </form>
    </div>
<?php }
