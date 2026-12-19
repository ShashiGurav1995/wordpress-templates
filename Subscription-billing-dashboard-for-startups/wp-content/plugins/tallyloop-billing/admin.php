<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    add_menu_page('Tallyloop','Tallyloop','manage_options','tallyloop','tl_admin_page','dashicons-update',26);
    add_submenu_page('tallyloop','Overview','Overview','manage_options','tallyloop','tl_admin_page');
});

function tl_admin_page(){
    $orgs=get_posts(['post_type'=>'tl_org','post_status'=>'private','numberposts'=>-1]);
    $demos=get_posts(['post_type'=>'tl_demo','post_status'=>'private','numberposts'=>40,'meta_key'=>'_tl_date','orderby'=>'meta_value','order'=>'ASC',
        'meta_query'=>[['key'=>'_tl_date','value'=>tl_today(),'compare'=>'>=']]]);
    $mrr=0;
    foreach($orgs as $o){
        if(tl_meta($o,'status')==='active'){
            $p=TL_PLANS[tl_plan($o->ID)];
            $mrr+=tl_meta($o,'cycle')==='year'?$p['year']:$p['month'];
        }
    }
    ?>
<div class="wrap">
    <h1>Tallyloop</h1>
    <p><?=count($orgs)?> workspaces. Tallyloop's own monthly recurring revenue in test mode: <strong><?=esc_html(tl_money($mrr))?></strong>.</p>
    <h2>Workspaces</h2>
    <table class="widefat striped">
        <thead><tr><th>Workspace</th><th>Sells</th><th>Plan</th><th>Status</th><th>Members</th><th>Live subscriptions</th><th>Their MRR</th></tr></thead>
        <tbody>
        <?php foreach($orgs as $o):?>
            <tr>
                <td><strong><?=esc_html($o->post_title)?></strong><?=tl_meta($o,'sample')?' <em>(sample)</em>':''?></td>
                <td><?=esc_html(TL_MODELS[tl_meta($o,'model')][0]??'')?></td>
                <td><?=esc_html(TL_PLANS[tl_plan($o->ID)]['name'])?> <?=tl_plan($o->ID)!=='seed'?esc_html('('.tl_meta($o,'cycle').'ly)'):''?></td>
                <td><?=esc_html(tl_status_label($o->ID))?></td>
                <td><?=count(tl_members($o->ID))?></td>
                <td><?=tl_live_subs($o->ID)?></td>
                <td><?=esc_html(tl_money(tl_mrr($o->ID)))?></td>
            </tr>
        <?php endforeach; if(!$orgs):?><tr><td colspan="7">No workspaces yet.</td></tr><?php endif?>
        </tbody>
    </table>
    <h2 style="margin-top:2em">Upcoming demo calls</h2>
    <table class="widefat striped">
        <thead><tr><th>When</th><th>Name</th><th>Email</th><th>Company</th><th>Stage</th><th>Note</th></tr></thead>
        <tbody>
        <?php foreach($demos as $d):?>
            <tr>
                <td><?=esc_html(tl_date_label(tl_meta($d,'date'),'D, M j').' '.tl_meta($d,'time'))?></td>
                <td><?=esc_html(strtok($d->post_title,','))?></td>
                <td><a href="mailto:<?=esc_attr(tl_meta($d,'email'))?>"><?=esc_html(tl_meta($d,'email'))?></a></td>
                <td><?=esc_html(tl_meta($d,'company'))?></td>
                <td><?=esc_html(TL_STAGES[tl_meta($d,'stage')]??'')?></td>
                <td><?=esc_html(tl_meta($d,'note'))?></td>
            </tr>
        <?php endforeach; if(!$demos):?><tr><td colspan="6">No demo calls booked.</td></tr><?php endif?>
        </tbody>
    </table>
    <h2 style="margin-top:2em">Connecting payments</h2>
    <p>Everything runs in test mode until a developer connects a payment provider. Three filters do it:</p>
    <ul style="list-style:disc;padding-left:2em">
        <li><code>tallyloop_collect</code>: charge a workspace's customer for a renewal invoice and return <code>true</code> or <code>false</code>.</li>
        <li><code>tallyloop_pay_url</code>: send a customer from the hosted invoice page to the provider's checkout; the webhook then calls <code>tl_invoice_paid($inv, 'link')</code>.</li>
        <li><code>tallyloop_checkout_url</code>: take payment for a workspace's own Tallyloop plan; the webhook calls <code>tl_change_plan($org, $plan, $cycle, true)</code>.</li>
    </ul>
    <h2 style="margin-top:2em" id="sample">Sample data</h2>
    <?php
    $notice=sanitize_key($_GET['sample']??'');
    $creds=get_transient('tl_sample_creds_'.get_current_user_id());
    if($creds){delete_transient('tl_sample_creds_'.get_current_user_id());?>
        <div class="notice notice-success inline"><p>Sample workspace loaded. These passwords are shown once, so copy them now.</p><pre style="padding:0 12px 12px"><?=esc_html($creds)?></pre></div>
    <?php } elseif($notice==='removed'){?>
        <div class="notice notice-success inline"><p>Sample workspace, its records and its four users were removed.</p></div>
    <?php } elseif($notice==='exists'){?>
        <div class="notice notice-warning inline"><p>The sample workspace is already loaded.</p></div>
    <?php }
    $sample=tl_sample_org();?>
    <p>Quillstack Labs is a fictional Denver startup with four users (owner, admin, finance, viewer), 29 customers, a year of MRR history and subscriptions in every state, including failed payments being retried. Load it on a test site to see the dashboard with data in it, and remove it before going live. Sample emails end in <code>.invalid</code>, so nothing is ever sent.</p>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
        <input type="hidden" name="action" value="tl_sample">
        <?php wp_nonce_field('tl_sample')?>
        <?php if($sample):?>
            <button class="button" name="do" value="remove" onclick="return confirm('Remove the sample workspace and its users?')">Remove sample data</button>
        <?php else:?>
            <button class="button button-primary" name="do" value="load">Load sample data</button>
        <?php endif?>
    </form>
</div>
<?php }

add_action('admin_post_tl_sample',function(){
    if(!current_user_can('manage_options'))wp_die('You can’t manage sample data.',403);
    check_admin_referer('tl_sample');
    if(($_POST['do']??'')==='remove'){
        tl_sample_remove();
        $result='removed';
    }else{
        try{
            tl_sample_install();
            set_transient('tl_sample_creds_'.get_current_user_id(),$GLOBALS['tl_sample_creds'],10*MINUTE_IN_SECONDS);
            $result='loaded';
        }catch(RuntimeException $e){ $result='exists'; }
    }
    wp_safe_redirect(admin_url('admin.php?page=tallyloop&sample='.$result.'#sample'));
    exit;
});

add_action('add_meta_boxes',function(){
    foreach(['tl_org','tl_customer','tl_plan','tl_sub','tl_invoice','tl_alert','tl_demo'] as $type){
        add_meta_box('tl_details','Details',function($post){
            foreach(get_post_meta($post->ID) as $k=>$vals){
                if(!str_starts_with($k,'_tl_') || $k==='_tl_token')continue;
                foreach($vals as $v){
                    $v=maybe_unserialize($v);
                    echo '<p><strong>'.esc_html(substr($k,4)).'</strong> '.esc_html(is_array($v)?wp_json_encode($v):$v).'</p>';
                }
            }
        },$type,'normal','high');
    }
});
