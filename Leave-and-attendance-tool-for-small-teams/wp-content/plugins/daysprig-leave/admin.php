<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    add_menu_page('Dayglint','Dayglint','manage_options','daysprig','ds_admin_page','dashicons-calendar-alt',26);
    add_submenu_page('daysprig','Overview','Overview','manage_options','daysprig','ds_admin_page');
});

function ds_admin_page(){
    $orgs=get_posts(['post_type'=>'ds_org','post_status'=>'private','numberposts'=>-1]);
    $demos=get_posts(['post_type'=>'ds_demo','post_status'=>'private','numberposts'=>40,'meta_key'=>'_ds_date','orderby'=>'meta_value','order'=>'ASC',
        'meta_query'=>[['key'=>'_ds_date','value'=>ds_now()->format('Y-m-d'),'compare'=>'>=']]]);
    $mrr=0;
    foreach($orgs as $o){
        if(ds_meta($o,'status')==='active')$mrr+=ds_seat_price(ds_plan($o->ID),ds_meta($o,'cycle')==='year'?'year':'month')*count(ds_members($o->ID));
    }
    ?>
<div class="wrap">
    <h1>Dayglint</h1>
    <p><?=count($orgs)?> workspaces. Monthly recurring revenue in test mode: <strong><?=esc_html(ds_money($mrr))?></strong> (people × the plan's per-person price).</p>
    <h2>Workspaces</h2>
    <table class="widefat striped">
        <thead><tr><th>Workspace</th><th>Business</th><th>Plan</th><th>Status</th><th>People</th><th>Pending requests</th><th>Clocked in now</th></tr></thead>
        <tbody>
        <?php foreach($orgs as $o):
            $pending=count(ds_posts('leave',$o->ID,['fields'=>'ids','meta_query'=>[['key'=>'_ds_state','value'=>'pending']]]));
            $in=count(ds_posts('day',$o->ID,['fields'=>'ids','meta_query'=>[['key'=>'_ds_date','value'=>ds_now()->format('Y-m-d')],['key'=>'_ds_out','value'=>'']]]));?>
            <tr>
                <td><strong><?=esc_html($o->post_title)?></strong><?=ds_meta($o,'sample')?' <em>(sample)</em>':''?></td>
                <td><?=esc_html(DS_INDUSTRIES[ds_meta($o,'industry')][0]??'')?></td>
                <td><?=esc_html(DS_PLANS[ds_plan($o->ID)]['name'])?> <?=ds_plan($o->ID)!=='sprout'?esc_html('('.ds_meta($o,'cycle').'ly)'):''?></td>
                <td><?=esc_html(ds_status_label($o->ID))?></td>
                <td><?=count(ds_members($o->ID))?></td>
                <td><?=(int)$pending?></td>
                <td><?=(int)$in?></td>
            </tr>
        <?php endforeach; if(!$orgs):?><tr><td colspan="7">No workspaces yet.</td></tr><?php endif?>
        </tbody>
    </table>
    <h2 style="margin-top:2em">Upcoming demo calls</h2>
    <table class="widefat striped">
        <thead><tr><th>When</th><th>Name</th><th>Email</th><th>Business</th><th>Type</th><th>Team size</th><th>Note</th></tr></thead>
        <tbody>
        <?php foreach($demos as $d):?>
            <tr>
                <td><?=esc_html(ds_date_label(ds_meta($d,'date'),'D, M j').' '.ds_meta($d,'time'))?></td>
                <td><?=esc_html(strtok($d->post_title,','))?></td>
                <td><a href="mailto:<?=esc_attr(ds_meta($d,'email'))?>"><?=esc_html(ds_meta($d,'email'))?></a></td>
                <td><?=esc_html(ds_meta($d,'company'))?></td>
                <td><?=esc_html(DS_INDUSTRIES[ds_meta($d,'industry')][0]??'')?></td>
                <td><?=esc_html(ds_meta($d,'team'))?></td>
                <td><?=esc_html(ds_meta($d,'note'))?></td>
            </tr>
        <?php endforeach; if(!$demos):?><tr><td colspan="7">No demo calls booked.</td></tr><?php endif?>
        </tbody>
    </table>
    <h2 style="margin-top:2em">Connecting payments</h2>
    <p>Plan changes run in test mode: they apply at once and record a test invoice. To take payment, hook <code>daysprig_checkout_url</code> and return your provider's checkout URL, then call <code>ds_change_plan($org, $plan, $cycle, true)</code> from the provider's webhook once payment succeeds. <code>ds_charge($plan, $cycle, $people)</code> returns the amount.</p>
    <h2 style="margin-top:2em" id="sample">Sample data</h2>
    <?php
    $notice=sanitize_key($_GET['sample']??'');
    $creds=get_transient('ds_sample_creds_'.get_current_user_id());
    if($creds){delete_transient('ds_sample_creds_'.get_current_user_id());?>
        <div class="notice notice-success inline"><p>Sample workspace loaded. These passwords are shown once, so copy them now.</p><pre style="padding:0 12px 12px;white-space:pre-wrap"><?=esc_html($creds)?></pre></div>
    <?php } elseif($notice==='removed'){?>
        <div class="notice notice-success inline"><p>Sample workspace, its requests, timesheets and its nine users were removed.</p></div>
    <?php } elseif($notice==='exists'){?>
        <div class="notice notice-warning inline"><p>The sample workspace is already loaded.</p></div>
    <?php }
    $sample=ds_demo_org();?>
    <p>Bramble &amp; Bean Café is a fictional Portland café with nine people across three teams, leave requests in every state, two weeks of timesheets and a shared kiosk. Load it on a test site to see the app with data in it, and remove it before going live. Sample users have <code>.invalid</code> email addresses, so nothing is ever sent.</p>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
        <input type="hidden" name="action" value="ds_sample">
        <?php wp_nonce_field('ds_sample')?>
        <?php if($sample):?>
            <button class="button" name="do" value="remove" onclick="return confirm('Remove the sample workspace and its users?')">Remove sample data</button>
        <?php else:?>
            <button class="button button-primary" name="do" value="load">Load sample data</button>
        <?php endif?>
    </form>
</div>
<?php }

add_action('admin_post_ds_sample',function(){
    if(!current_user_can('manage_options'))wp_die('You can’t manage sample data.',403);
    check_admin_referer('ds_sample');
    $result='';
    if(($_POST['do']??'')==='remove'){
        ds_demo_remove();
        $result='removed';
    }else{
        try{
            ds_demo_install();
            set_transient('ds_sample_creds_'.get_current_user_id(),$GLOBALS['ds_demo_creds'],10*MINUTE_IN_SECONDS);
            $result='loaded';
        }catch(RuntimeException $e){ $result='exists'; }
    }
    wp_safe_redirect(admin_url('admin.php?page=daysprig&sample='.$result.'#sample'));
    exit;
});

add_action('add_meta_boxes',function(){
    foreach(['ds_leave','ds_org','ds_demo','ds_day','ds_alert'] as $type){
        add_meta_box('ds_details','Details',function($post){
            foreach(get_post_meta($post->ID) as $k=>$vals){
                if(!str_starts_with($k,'_ds_') || in_array($k,['_ds_kiosk'],true))continue;
                foreach($vals as $v){
                    $v=maybe_unserialize($v);
                    echo '<p><strong>'.esc_html(substr($k,4)).'</strong> '.esc_html(is_array($v)?wp_json_encode($v):$v).'</p>';
                }
            }
        },$type,'normal','high');
    }
});
