<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    add_menu_page('Bidwren','Bidwren','manage_options','bidwren','bw_admin_page','dashicons-clipboard',26);
    add_submenu_page('bidwren','Overview','Overview','manage_options','bidwren','bw_admin_page');
});

function bw_admin_page(){
    $orgs=get_posts(['post_type'=>'bw_org','post_status'=>'private','numberposts'=>-1]);
    $demos=get_posts(['post_type'=>'bw_demo','post_status'=>'private','numberposts'=>40,'meta_key'=>'_bw_date','orderby'=>'meta_value','order'=>'ASC',
        'meta_query'=>[['key'=>'_bw_date','value'=>bw_now()->format('Y-m-d'),'compare'=>'>=']]]);
    $mrr=0;
    foreach($orgs as $o){
        if(bw_meta($o,'status')==='active'){
            $p=BW_PLANS[bw_plan($o->ID)];
            $mrr+=bw_meta($o,'cycle')==='year'?$p['year']:$p['month'];
        }
    }
    ?>
<div class="wrap">
    <h1>Bidwren</h1>
    <p><?=count($orgs)?> workspaces. Monthly recurring revenue in test mode: <strong><?=esc_html(bw_money($mrr))?></strong>.</p>
    <h2>Workspaces</h2>
    <table class="widefat striped">
        <thead><tr><th>Workspace</th><th>Trade</th><th>Plan</th><th>Status</th><th>Members</th><th>Quotes</th><th>Open value</th></tr></thead>
        <tbody>
        <?php foreach($orgs as $o):
            $quotes=bw_posts('quote',$o->ID);
            $open=array_sum(array_map(fn($q)=>in_array(bw_meta($q,'state'),BW_OPEN,true)?(float)bw_meta($q,'total'):0,$quotes));?>
            <tr>
                <td><strong><?=esc_html($o->post_title)?></strong><?=bw_meta($o,'sample')?' <em>(sample)</em>':''?></td>
                <td><?=esc_html(BW_TRADES[bw_meta($o,'trade')][0]??'')?></td>
                <td><?=esc_html(BW_PLANS[bw_plan($o->ID)]['name'])?> <?=bw_plan($o->ID)!=='starter'?esc_html('('.bw_meta($o,'cycle').'ly)'):''?></td>
                <td><?=esc_html(bw_status_label($o->ID))?></td>
                <td><?=count(bw_members($o->ID))?></td>
                <td><?=count($quotes)?></td>
                <td><?=esc_html(bw_money($open))?></td>
            </tr>
        <?php endforeach; if(!$orgs):?><tr><td colspan="7">No workspaces yet.</td></tr><?php endif?>
        </tbody>
    </table>
    <h2 style="margin-top:2em">Upcoming demo calls</h2>
    <table class="widefat striped">
        <thead><tr><th>When</th><th>Name</th><th>Email</th><th>Company</th><th>Trade</th><th>Team</th><th>Note</th></tr></thead>
        <tbody>
        <?php foreach($demos as $d):?>
            <tr>
                <td><?=esc_html(bw_date_label(bw_meta($d,'date'),'D, M j').' '.bw_meta($d,'time'))?></td>
                <td><?=esc_html(strtok($d->post_title,','))?></td>
                <td><a href="mailto:<?=esc_attr(bw_meta($d,'email'))?>"><?=esc_html(bw_meta($d,'email'))?></a></td>
                <td><?=esc_html(bw_meta($d,'company'))?></td>
                <td><?=esc_html(BW_TRADES[bw_meta($d,'trade')][0]??'')?></td>
                <td><?=esc_html(bw_meta($d,'team'))?></td>
                <td><?=esc_html(bw_meta($d,'note'))?></td>
            </tr>
        <?php endforeach; if(!$demos):?><tr><td colspan="7">No demo calls booked.</td></tr><?php endif?>
        </tbody>
    </table>
    <h2 style="margin-top:2em">Connecting payments</h2>
    <p>Plan changes run in test mode: they apply at once and record a test invoice. To take payment, hook <code>bidwren_checkout_url</code> and return your provider's checkout URL, then call <code>bw_change_plan($org, $plan, $cycle, true)</code> from the provider's webhook once payment succeeds.</p>
    <h2 style="margin-top:2em" id="sample">Sample data</h2>
    <?php
    $notice=sanitize_key($_GET['sample']??'');
    $creds=get_transient('bw_sample_creds_'.get_current_user_id());
    if($creds){delete_transient('bw_sample_creds_'.get_current_user_id());?>
        <div class="notice notice-success inline"><p>Sample workspace loaded. These passwords are shown once, so copy them now.</p><pre style="padding:0 12px 12px"><?=esc_html($creds)?></pre></div>
    <?php } elseif($notice==='removed'){?>
        <div class="notice notice-success inline"><p>Sample workspace, its quotes and its four users were removed.</p></div>
    <?php } elseif($notice==='exists'){?>
        <div class="notice notice-warning inline"><p>The sample workspace is already loaded.</p></div>
    <?php }
    $sample=bw_demo_org();?>
    <p>Harbor &amp; Pine Remodeling is a fictional Austin contractor with four users (owner, admin, estimator, viewer) and 13 quotes in every state. Load it on a test site to see the dashboard with data in it, and remove it before going live. Sample users have <code>.invalid</code> email addresses, so nothing is ever sent.</p>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
        <input type="hidden" name="action" value="bw_sample">
        <?php wp_nonce_field('bw_sample')?>
        <?php if($sample):?>
            <button class="button" name="do" value="remove" onclick="return confirm('Remove the sample workspace and its users?')">Remove sample data</button>
        <?php else:?>
            <button class="button button-primary" name="do" value="load">Load sample data</button>
        <?php endif?>
    </form>
</div>
<?php }

add_action('admin_post_bw_sample',function(){
    if(!current_user_can('manage_options'))wp_die('You can’t manage sample data.',403);
    check_admin_referer('bw_sample');
    $result='';
    if(($_POST['do']??'')==='remove'){
        bw_demo_remove();
        $result='removed';
    }else{
        try{
            bw_demo_install();
            set_transient('bw_sample_creds_'.get_current_user_id(),$GLOBALS['bw_demo_creds'],10*MINUTE_IN_SECONDS);
            $result='loaded';
        }catch(RuntimeException $e){ $result='exists'; }
    }
    wp_safe_redirect(admin_url('admin.php?page=bidwren&sample='.$result.'#sample'));
    exit;
});

add_action('add_meta_boxes',function(){
    foreach(['bw_quote','bw_org','bw_demo','bw_item','bw_tpl','bw_alert'] as $type){
        add_meta_box('bw_details','Details',function($post){
            foreach(get_post_meta($post->ID) as $k=>$vals){
                if(!str_starts_with($k,'_bw_') || in_array($k,['_bw_token','_bw_signed_ip'],true))continue;
                foreach($vals as $v){
                    $v=maybe_unserialize($v);
                    echo '<p><strong>'.esc_html(substr($k,4)).'</strong> '.esc_html(is_array($v)?wp_json_encode($v):$v).'</p>';
                }
            }
        },$type,'normal','high');
    }
});
