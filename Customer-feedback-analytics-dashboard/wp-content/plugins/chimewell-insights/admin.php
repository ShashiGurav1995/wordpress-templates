<?php
defined('ABSPATH') || exit;
/* wp-admin: one overview screen for the site owner. Workspaces, plans and test-mode revenue, upcoming demos, and sample data. */

add_action('admin_menu',function(){
    add_menu_page('Chimewell','Chimewell','manage_options','chimewell','cw_admin_page','dashicons-chart-area',26);
    add_submenu_page('chimewell','Overview','Overview','manage_options','chimewell','cw_admin_page');
});
add_action('admin_post_cw_sample',function(){
    if(!current_user_can('manage_options'))wp_die('Not allowed.');
    check_admin_referer('cw_sample');
    $do=sanitize_key($_POST['do']??'');
    if($do==='load'){
        if(get_option('cw_sample_org'))wp_safe_redirect(admin_url('admin.php?page=chimewell&sample=exists'));
        else{
            cw_sample_install();
            set_transient('cw_sample_creds_'.get_current_user_id(),$GLOBALS['cw_sample_creds']??'',10*MINUTE_IN_SECONDS);
            wp_safe_redirect(admin_url('admin.php?page=chimewell&sample=loaded'));
        }
        exit;
    }
    if($do==='remove'){
        cw_sample_remove();
        wp_safe_redirect(admin_url('admin.php?page=chimewell&sample=removed'));
        exit;
    }
    wp_safe_redirect(admin_url('admin.php?page=chimewell'));
    exit;
});

function cw_admin_page(){
    global $wpdb;
    $orgs=get_posts(['post_type'=>'cw_org','post_status'=>'private','numberposts'=>-1]);
    $mrr=0;
    $demos=get_posts(['post_type'=>'cw_demo','post_status'=>'private','numberposts'=>50]);
    usort($demos,fn($a,$b)=>strcmp(cw_meta($a,'date').cw_meta($a,'time'),cw_meta($b,'date').cw_meta($b,'time')));
    $sample=(int)get_option('cw_sample_org');
    $msg=['loaded'=>'Sample data loaded. Copy the logins below now; they are shown once.','removed'=>'Sample data removed.','exists'=>'Sample data is already loaded.'][sanitize_key($_GET['sample']??'')]??'';
    $creds=$msg && ($_GET['sample']??'')==='loaded'?get_transient('cw_sample_creds_'.get_current_user_id()):'';
    if($creds)delete_transient('cw_sample_creds_'.get_current_user_id());
    ?>
    <div class="wrap">
        <h1>Chimewell</h1>
        <p>Customer feedback analytics. Members use the app at <a href="<?=esc_url(cw_app_url())?>"><?=esc_html(cw_app_url())?></a>, never wp-admin.</p>
        <?php if($msg):?><div class="notice notice-success"><p><?=esc_html($msg)?></p></div><?php endif?>
        <?php if($creds):?><textarea readonly rows="12" style="width:100%;max-width:760px;font-family:monospace"><?=esc_textarea($creds)?></textarea><?php endif?>
        <h2>Workspaces</h2>
        <table class="widefat striped">
            <thead><tr><th>Workspace</th><th>Plan</th><th>Status</th><th>Members</th><th>Responses this month</th><th>All feedback</th><th>Open</th><th>MRR (test mode)</th></tr></thead>
            <tbody>
            <?php foreach($orgs as $o):
                $plan=cw_plan($o->ID);
                $m=(cw_meta($o->ID,'status')==='active')?cw_price($plan,(string)cw_meta($o->ID,'cycle')):0;
                $mrr+=$m;
                $all=(int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.cw_table().' WHERE org=%d',$o->ID));
                $open=(int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM '.cw_table()." WHERE org=%d AND status<>'closed'",$o->ID));?>
                <tr>
                    <td><b><?=esc_html(cw_name($o->ID))?></b><?=$o->ID===$sample?' <em>(sample)</em>':''?><br><small><?=esc_html(CW_INDUSTRIES[cw_meta($o->ID,'industry')][0]??'')?></small></td>
                    <td><?=esc_html(CW_PLANS[$plan]['name'])?></td>
                    <td><?=esc_html(cw_status_label($o->ID))?></td>
                    <td><?=count(cw_members($o->ID))?></td>
                    <td><?=number_format(cw_month_responses($o->ID))?><?php if(cw_limit($o->ID,'responses')):?> / <?=number_format(cw_limit($o->ID,'responses'))?><?php endif?></td>
                    <td><?=number_format($all)?></td>
                    <td><?=number_format($open)?></td>
                    <td><?=esc_html(cw_money($m))?></td>
                </tr>
            <?php endforeach; if(!$orgs):?><tr><td colspan="8">No workspaces yet. People create one at <a href="<?=esc_url(cw_url('signup'))?>">/signup/</a>.</td></tr><?php endif?>
            </tbody>
            <tfoot><tr><th colspan="7">Monthly recurring revenue (test mode)</th><th><?=esc_html(cw_money($mrr))?></th></tr></tfoot>
        </table>

        <h2>Demo bookings</h2>
        <table class="widefat striped">
            <thead><tr><th>When</th><th>Who</th><th>Email</th><th>Team size</th><th>Notes</th></tr></thead>
            <tbody>
            <?php foreach($demos as $d):?>
                <tr><td><?=esc_html(cw_date_label(cw_meta($d,'date'),'D M j').' '.cw_time_label(cw_meta($d,'time')))?></td><td><?=esc_html(cw_name($d->ID))?></td><td><a href="mailto:<?=esc_attr(cw_meta($d,'email'))?>"><?=esc_html(cw_meta($d,'email'))?></a></td><td><?=esc_html(cw_meta($d,'size'))?></td><td><?=esc_html(cw_meta($d,'notes'))?></td></tr>
            <?php endforeach; if(!$demos):?><tr><td colspan="5">No demos booked yet. Visitors book them at <a href="<?=esc_url(cw_url('book-a-demo'))?>">/book-a-demo/</a>; send the meeting link from your own calendar.</td></tr><?php endif?>
            </tbody>
        </table>

        <h2>Sample data</h2>
        <p>Loads <b>Larkspur &amp; Lane Coffee</b>, a fictional three-café business on the Growth plan, with five teammates (one per role), four survey links and about 120 days of feedback. Use it on a test site only, with search engines discouraged.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
            <?php wp_nonce_field('cw_sample')?>
            <input type="hidden" name="action" value="cw_sample">
            <?php if($sample && get_post_type($sample)==='cw_org'):?>
                <button class="button" name="do" value="remove" onclick="return confirm('Remove the sample workspace, its users and its feedback?')">Remove sample data</button>
            <?php else:?>
                <button class="button button-primary" name="do" value="load">Load sample data</button>
            <?php endif?>
        </form>

        <h2>Connecting payments</h2>
        <p>Plan changes apply at once in test mode and create invoices marked <i>Paid (test mode)</i>. To take real payments, return your provider's checkout URL from the <code>chimewell_checkout_url</code> filter, and call <code>cw_change_plan($org, $plan, $cycle, true)</code> from your provider's verified webhook.</p>
    </div>
<?php }
