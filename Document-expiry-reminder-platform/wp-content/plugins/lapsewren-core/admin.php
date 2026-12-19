<?php
defined('ABSPATH') || exit;
/* wp-admin: an overview of every workspace, upcoming demo calls and the sample data switch. */

add_action('admin_menu',function(){
    add_menu_page('Lapsewren','Lapsewren','manage_options','lapsewren','lw_admin_page','dashicons-bell',3);
    add_submenu_page('lapsewren','Overview','Overview','manage_options','lapsewren','lw_admin_page');
});
add_action('admin_post_lw_sample',function(){
    if(!current_user_can('manage_options'))wp_die('Not allowed.');
    check_admin_referer('lw_sample');
    if(($_POST['do']??'')==='remove'){
        lw_sample_remove();
        wp_safe_redirect(admin_url('admin.php?page=lapsewren&sample=removed'));
        exit;
    }
    $r=lw_sample_load();
    if(is_string($r)){
        set_transient('lw_sample_msg_'.get_current_user_id(),$r,300);
        wp_safe_redirect(admin_url('admin.php?page=lapsewren&sample=error'));
        exit;
    }
    // The passwords are shown once, then forgotten.
    if(is_array($r))set_transient('lw_sample_creds_'.get_current_user_id(),$r,300);
    wp_safe_redirect(admin_url('admin.php?page=lapsewren&sample=loaded'));
    exit;
});

function lw_admin_page(){
    $orgs=get_posts(['post_type'=>'lw_org','post_status'=>'private','numberposts'=>-1]);
    $mrr=0;
    foreach($orgs as $o)if(lw_meta($o,'status')==='active')$mrr+=lw_price(lw_plan($o->ID),(string)lw_meta($o,'cycle'));
    $demos=get_posts(['post_type'=>'lw_demo','post_status'=>'private','numberposts'=>50,'meta_key'=>'_lw_date','orderby'=>'meta_value','order'=>'ASC','meta_query'=>[['key'=>'_lw_date','value'=>lw_today(),'compare'=>'>=']]]);
    $creds=get_transient('lw_sample_creds_'.get_current_user_id());
    delete_transient('lw_sample_creds_'.get_current_user_id());
    $err=get_transient('lw_sample_msg_'.get_current_user_id());
    delete_transient('lw_sample_msg_'.get_current_user_id());
    ?>
    <div class="wrap">
        <h1>Lapsewren overview</h1>
        <?php if(($_GET['sample']??'')==='removed'):?><div class="notice notice-success"><p>The sample workspace, its users and its files were removed.</p></div><?php endif?>
        <?php if($err):?><div class="notice notice-error"><p><?=esc_html($err)?></p></div><?php endif?>
        <?php if(is_array($creds)):?>
        <div class="notice notice-success"><p><strong>Sample workspace loaded.</strong> These passwords are shown only once. Log in at <a href="<?=esc_url(lw_url('login'))?>"><?=esc_html(lw_url('login'))?></a>.</p>
            <table class="widefat striped" style="max-width:640px;margin:0 0 12px"><thead><tr><th>Role</th><th>Name</th><th>Username</th><th>Password</th></tr></thead><tbody>
            <?php foreach($creds as [$role,$login,$pass,$name]):?><tr><td><?=esc_html(LW_ROLES[$role][0])?></td><td><?=esc_html($name)?></td><td><code><?=esc_html($login)?></code></td><td><code><?=esc_html($pass)?></code></td></tr><?php endforeach?>
            </tbody></table></div>
        <?php endif?>
        <p>Every workspace on this site. Test-mode monthly recurring revenue: <strong><?=esc_html(lw_money($mrr))?></strong>. Billing runs in test mode until a payment provider is connected with the <code>lapsewren_checkout_url</code> filter.</p>
        <table class="widefat striped">
            <thead><tr><th>Workspace</th><th>Plan</th><th>Status</th><th>Teammates</th><th>Documents</th><th>Expired</th><th>Due in 30 days</th><th>Created</th></tr></thead>
            <tbody>
            <?php if(!$orgs):?><tr><td colspan="8">No workspaces yet. They appear here when someone signs up.</td></tr><?php endif?>
            <?php foreach($orgs as $o):
                $docs=lw_posts('doc',$o->ID,['meta_query'=>[['key'=>'_lw_state','value'=>'archived','compare'=>'!=']]]);
                $st=array_count_values(array_map('lw_status',$docs));?>
                <tr>
                    <td><strong><?=esc_html(lw_name($o->ID))?></strong><?=lw_meta($o,'sample')?' <em>(sample)</em>':''?></td>
                    <td><?=esc_html(LW_PLANS[lw_plan($o->ID)]['name'])?><?=lw_meta($o,'status')==='active'?' · '.esc_html(lw_meta($o,'cycle')==='year'?'yearly':'monthly'):''?></td>
                    <td><?=esc_html(lw_status_label($o->ID))?></td>
                    <td><?=count(lw_members($o->ID))?></td>
                    <td><?=count($docs)?></td>
                    <td><?=(int)($st['expired']??0)?></td>
                    <td><?=(int)(($st['critical']??0)+($st['due']??0))?></td>
                    <td><?=esc_html(get_the_date('M j, Y',$o))?></td>
                </tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Upcoming demo calls</h2>
        <p>Booked from the <a href="<?=esc_url(lw_url('book-a-demo'))?>">Book a demo</a> page. Send each person the video link yourself.</p>
        <table class="widefat striped">
            <thead><tr><th>When</th><th>Name</th><th>Business</th><th>Email</th><th>Documents tracked</th><th>Note</th></tr></thead>
            <tbody>
            <?php if(!$demos):?><tr><td colspan="6">No demos booked.</td></tr><?php endif?>
            <?php foreach($demos as $d):?>
                <tr><td><?=esc_html(lw_date_label(lw_meta($d,'date'),'D, M j').' · '.lw_time_label(lw_meta($d,'time')))?></td><td><?=esc_html(strtok(lw_name($d->ID),','))?></td><td><?=esc_html(lw_meta($d,'company'))?></td><td><a href="mailto:<?=esc_attr(lw_meta($d,'email'))?>"><?=esc_html(lw_meta($d,'email'))?></a></td><td><?=esc_html(lw_meta($d,'docs')?:'—')?></td><td><?=esc_html(lw_meta($d,'note'))?></td></tr>
            <?php endforeach?>
            </tbody>
        </table>

        <h2 style="margin-top:28px">Sample data</h2>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
            <?php wp_nonce_field('lw_sample')?>
            <input type="hidden" name="action" value="lw_sample">
            <?php if(lw_sample_loaded()):?>
                <p>The sample workspace <em>Thimbleway Facility Services</em> is loaded, with four sample logins. Remove it before going live.</p>
                <input type="hidden" name="do" value="remove">
                <?php submit_button('Remove sample data','delete','submit',false)?>
            <?php else:?>
                <p>Loads <em>Thimbleway Facility Services</em>, a fictional facilities company with 31 documents in every state, five reminder rules, renewals in progress, a holder upload waiting for review, alerts and test invoices. Use it on a test site only.</p>
                <input type="hidden" name="do" value="load">
                <?php submit_button('Load sample data','primary','submit',false)?>
            <?php endif?>
        </form>
    </div>
<?php }
