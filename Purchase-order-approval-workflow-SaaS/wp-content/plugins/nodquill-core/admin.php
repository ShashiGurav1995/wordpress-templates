<?php
defined('ABSPATH') || exit;
/* wp-admin: an overview of every workspace, upcoming demo calls and the sample data switch. */

add_action('admin_menu',function(){
    add_menu_page('Nodquill','Nodquill','manage_options','nodquill','nq_admin_page','dashicons-yes-alt',3);
    add_submenu_page('nodquill','Overview','Overview','manage_options','nodquill','nq_admin_page');
});
add_action('admin_post_nq_sample',function(){
    if(!current_user_can('manage_options'))wp_die('Not allowed.');
    check_admin_referer('nq_sample');
    if(($_POST['do']??'')==='remove'){
        nq_sample_remove();
        wp_safe_redirect(admin_url('admin.php?page=nodquill&sample=removed'));
        exit;
    }
    $r=nq_sample_load();
    if(is_string($r)){
        set_transient('nq_sample_msg_'.get_current_user_id(),$r,300);
        wp_safe_redirect(admin_url('admin.php?page=nodquill&sample=error'));
        exit;
    }
    // The passwords are shown once, then forgotten.
    if(is_array($r))set_transient('nq_sample_creds_'.get_current_user_id(),$r,300);
    wp_safe_redirect(admin_url('admin.php?page=nodquill&sample=loaded'));
    exit;
});

function nq_admin_page(){
    $orgs=get_posts(['post_type'=>'nq_org','post_status'=>'private','numberposts'=>-1]);
    $mrr=0;
    foreach($orgs as $o)if(nq_meta($o,'status')==='active')$mrr+=nq_price(nq_plan($o->ID),(string)nq_meta($o,'cycle'));
    $demos=get_posts(['post_type'=>'nq_demo','post_status'=>'private','numberposts'=>50,'meta_key'=>'_nq_date','orderby'=>'meta_value','order'=>'ASC','meta_query'=>[['key'=>'_nq_date','value'=>nq_today(),'compare'=>'>=']]]);
    $creds=get_transient('nq_sample_creds_'.get_current_user_id());
    delete_transient('nq_sample_creds_'.get_current_user_id());
    $err=get_transient('nq_sample_msg_'.get_current_user_id());
    delete_transient('nq_sample_msg_'.get_current_user_id());
    ?>
    <div class="wrap">
        <h1>Nodquill overview</h1>
        <?php if(($_GET['sample']??'')==='removed'):?><div class="notice notice-success"><p>The sample workspace, its users and its files were removed.</p></div><?php endif?>
        <?php if($err):?><div class="notice notice-error"><p><?=esc_html($err)?></p></div><?php endif?>
        <?php if(is_array($creds)):?>
        <div class="notice notice-success"><p><strong>Sample workspace loaded.</strong> These passwords are shown only once. Log in at <a href="<?=esc_url(nq_url('login'))?>"><?=esc_html(nq_url('login'))?></a>.</p>
            <table class="widefat striped" style="max-width:640px;margin:0 0 12px"><thead><tr><th>Role</th><th>Name</th><th>Username</th><th>Password</th></tr></thead><tbody>
            <?php foreach($creds as [$role,$login,$pass,$name]):?><tr><td><?=esc_html(NQ_ROLES[$role][0])?></td><td><?=esc_html($name)?></td><td><code><?=esc_html($login)?></code></td><td><code><?=esc_html($pass)?></code></td></tr><?php endforeach?>
            </tbody></table></div>
        <?php endif?>
        <p>Every workspace on this site. Test-mode monthly recurring revenue: <strong><?=esc_html(nq_money($mrr))?></strong>. Billing runs in test mode until a payment provider is connected with the <code>nodquill_checkout_url</code> filter.</p>
        <table class="widefat striped">
            <thead><tr><th>Workspace</th><th>Plan</th><th>Status</th><th>Teammates</th><th>Orders</th><th>Waiting for approval</th><th>Approved this month</th><th>Created</th></tr></thead>
            <tbody>
            <?php if(!$orgs):?><tr><td colspan="8">No workspaces yet. They appear here when someone signs up.</td></tr><?php endif?>
            <?php foreach($orgs as $o):
                $pos=nq_posts('po',$o->ID);
                $pending=count(array_filter($pos,fn($p)=>nq_status($p)==='pending'));
                $month=array_sum(array_map(fn($p)=>in_array(nq_status($p),NQ_COMMITTED,true) && nq_month_key((string)nq_meta($p,'approved_at'))===nq_month_key()?nq_total($p):0,$pos));?>
                <tr>
                    <td><strong><?=esc_html(nq_name($o->ID))?></strong><?=nq_meta($o,'sample')?' <em>(sample)</em>':''?></td>
                    <td><?=esc_html(NQ_PLANS[nq_plan($o->ID)]['name'])?><?=nq_meta($o,'status')==='active'?', '.esc_html(nq_meta($o,'cycle')==='year'?'yearly':'monthly'):''?></td>
                    <td><?=esc_html(nq_status_label($o->ID))?></td>
                    <td><?=count(nq_members($o->ID))?></td>
                    <td><?=count($pos)?></td>
                    <td><?=$pending?></td>
                    <td><?=esc_html(nq_money($month))?></td>
                    <td><?=esc_html(get_the_date('M j, Y',$o))?></td>
                </tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Upcoming demo calls</h2>
        <p>Booked from the <a href="<?=esc_url(nq_url('book-a-demo'))?>">Book a demo</a> page. Send each person the video link yourself.</p>
        <table class="widefat striped">
            <thead><tr><th>When</th><th>Name</th><th>Business</th><th>Email</th><th>Orders a month</th><th>Note</th></tr></thead>
            <tbody>
            <?php if(!$demos):?><tr><td colspan="6">No demos booked.</td></tr><?php endif?>
            <?php foreach($demos as $d):?>
                <tr><td><?=esc_html(nq_date_label(nq_meta($d,'date'),'D, M j').', '.nq_time_label(nq_meta($d,'time')))?></td><td><?=esc_html(strtok(nq_name($d->ID),','))?></td><td><?=esc_html(nq_meta($d,'company'))?></td><td><a href="mailto:<?=esc_attr(nq_meta($d,'email'))?>"><?=esc_html(nq_meta($d,'email'))?></a></td><td><?=esc_html(nq_meta($d,'volume')?:'Not given')?></td><td><?=esc_html(nq_meta($d,'note'))?></td></tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Sample data</h2>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
            <?php wp_nonce_field('nq_sample')?>
            <input type="hidden" name="action" value="nq_sample">
            <?php if(nq_sample_loaded()):?>
                <p>The sample workspace <em>Copperline Brewing Co.</em> is loaded, with four sample logins. Remove it before going live.</p>
                <input type="hidden" name="do" value="remove">
                <?php submit_button('Remove sample data','delete','submit',false)?>
            <?php else:?>
                <p>Loads <em>Copperline Brewing Co.</em>, a fictional brewery with purchase orders at every stage, three approval steps, five departments with budgets, eight vendors, alerts and test invoices. Use it on a test site only.</p>
                <input type="hidden" name="do" value="load">
                <?php submit_button('Load sample data','primary','submit',false)?>
            <?php endif?>
        </form>
    </div>
<?php }
