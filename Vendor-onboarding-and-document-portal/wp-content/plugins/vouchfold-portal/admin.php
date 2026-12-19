<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    add_menu_page('Vouchfold','Vouchfold','manage_options','vouchfold','vf_admin_page','dashicons-portfolio',26);
    add_submenu_page('vouchfold','Overview','Overview','manage_options','vouchfold','vf_admin_page');
});

function vf_admin_page(){
    $orgs=get_posts(['post_type'=>'vf_org','post_status'=>'private','numberposts'=>-1]);
    $demos=get_posts(['post_type'=>'vf_demo','post_status'=>'private','numberposts'=>40,'meta_key'=>'_vf_date','orderby'=>'meta_value','order'=>'ASC',
        'meta_query'=>[['key'=>'_vf_date','value'=>vf_today(),'compare'=>'>=']]]);
    $mrr=0;
    foreach($orgs as $o)if(vf_meta($o,'status')==='active')$mrr+=vf_price(vf_plan($o->ID),vf_meta($o,'cycle')==='year'?'year':'month');
    ?>
<div class="wrap">
    <h1>Vouchfold</h1>
    <p><?=count($orgs)?> workspaces. Monthly recurring revenue in test mode: <strong><?=esc_html(vf_money($mrr))?></strong>.</p>
    <h2>Workspaces</h2>
    <table class="widefat striped">
        <thead><tr><th>Workspace</th><th>Industry</th><th>Plan</th><th>Status</th><th>Team</th><th>Vendors</th><th>Approved</th><th>Waiting for review</th><th>Documents expiring</th></tr></thead>
        <tbody>
        <?php foreach($orgs as $o):
            $vendors=vf_posts('vendor',$o->ID);
            $approved=count(array_filter($vendors,fn($v)=>vf_meta($v,'state')==='approved'));
            $review=count(vf_posts('doc',$o->ID,['fields'=>'ids','meta_query'=>[['key'=>'_vf_state','value'=>'uploaded']]]));
            $exp=0;
            foreach($vendors as $v)foreach(vf_current_docs($v) as $d)if(vf_doc_expiring($d,$o->ID) || vf_doc_state($d)==='expired')$exp++;?>
            <tr>
                <td><strong><?=esc_html($o->post_title)?></strong><?=vf_meta($o,'sample')?' <em>(sample)</em>':''?></td>
                <td><?=esc_html(VF_INDUSTRIES[vf_meta($o,'industry')][0]??'')?></td>
                <td><?=esc_html(VF_PLANS[vf_plan($o->ID)]['name'])?> <?=vf_plan($o->ID)!=='starter'?esc_html('('.vf_meta($o,'cycle').'ly)'):''?></td>
                <td><?=esc_html(vf_status_label($o->ID))?></td>
                <td><?=count(vf_members($o->ID))?></td>
                <td><?=count($vendors)?></td>
                <td><?=(int)$approved?></td>
                <td><?=(int)$review?></td>
                <td><?=(int)$exp?></td>
            </tr>
        <?php endforeach; if(!$orgs):?><tr><td colspan="9">No workspaces yet.</td></tr><?php endif?>
        </tbody>
    </table>
    <h2 style="margin-top:2em">Upcoming demo calls</h2>
    <table class="widefat striped">
        <thead><tr><th>When</th><th>Name</th><th>Email</th><th>Business</th><th>Industry</th><th>Vendors a year</th><th>Note</th></tr></thead>
        <tbody>
        <?php foreach($demos as $d):?>
            <tr>
                <td><?=esc_html(vf_date_label(vf_meta($d,'date'),'D, M j').' '.vf_meta($d,'time'))?></td>
                <td><?=esc_html(strtok($d->post_title,','))?></td>
                <td><a href="mailto:<?=esc_attr(vf_meta($d,'email'))?>"><?=esc_html(vf_meta($d,'email'))?></a></td>
                <td><?=esc_html(vf_meta($d,'company'))?></td>
                <td><?=esc_html(VF_INDUSTRIES[vf_meta($d,'industry')][0]??'')?></td>
                <td><?=esc_html(vf_meta($d,'volume'))?></td>
                <td><?=esc_html(vf_meta($d,'note'))?></td>
            </tr>
        <?php endforeach; if(!$demos):?><tr><td colspan="7">No demo calls booked.</td></tr><?php endif?>
        </tbody>
    </table>
    <h2 style="margin-top:2em">Connecting payments</h2>
    <p>Plan changes run in test mode: they apply at once and record a test invoice. To take payment, hook <code>vouchfold_checkout_url</code> and return your provider's checkout URL, then call <code>vf_change_plan($org, $plan, $cycle, true)</code> from the provider's webhook once payment succeeds. <code>vf_charge($plan, $cycle)</code> returns the amount.</p>
    <h2 style="margin-top:2em">Private files</h2>
    <p>Vendor documents are stored in <code><?=esc_html(str_replace(ABSPATH,'',vf_storage_dir()))?></code>, which has a <code>.htaccess</code> that refuses direct requests on Apache. On nginx, add <code>location ^~ /wp-content/uploads/vouchfold-private/ { deny all; }</code>. Upload limit on this server: <strong><?=esc_html(vf_file_size_label(vf_upload_limit()))?></strong>.</p>
    <h2 style="margin-top:2em" id="sample">Sample data</h2>
    <?php
    $notice=sanitize_key($_GET['sample']??'');
    $creds=get_transient('vf_sample_creds_'.get_current_user_id());
    if($creds){delete_transient('vf_sample_creds_'.get_current_user_id());?>
        <div class="notice notice-success inline"><p>Sample workspace loaded. These passwords are shown once, so copy them now.</p><pre style="padding:0 12px 12px;white-space:pre-wrap"><?=esc_html($creds)?></pre></div>
    <?php } elseif($notice==='removed'){?>
        <div class="notice notice-success inline"><p>The sample workspace, its vendors, documents and four users were removed.</p></div>
    <?php } elseif($notice==='exists'){?>
        <div class="notice notice-warning inline"><p>The sample workspace is already loaded.</p></div>
    <?php }
    $sample=vf_sample_org();?>
    <p>Juniper &amp; Rye Restaurant Group is a fictional Denver restaurant group with four teammates and twelve vendors in every state, sample documents (PDFs marked as samples), expiring and expired certificates and booked kickoff calls. Load it on a test site to see the app with data in it, and remove it before going live. Sample email addresses end in <code>.invalid</code>, so nothing is ever sent.</p>
    <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>">
        <input type="hidden" name="action" value="vf_sample">
        <?php wp_nonce_field('vf_sample')?>
        <?php if($sample):?>
            <button class="button" name="do" value="remove" onclick="return confirm('Remove the sample workspace and its users?')">Remove sample data</button>
        <?php else:?>
            <button class="button button-primary" name="do" value="load">Load sample data</button>
        <?php endif?>
    </form>
</div>
<?php }

add_action('admin_post_vf_sample',function(){
    if(!current_user_can('manage_options'))wp_die('You can’t manage sample data.',403);
    check_admin_referer('vf_sample');
    $result='';
    if(($_POST['do']??'')==='remove'){
        vf_sample_remove();
        $result='removed';
    }else{
        try{
            vf_sample_install();
            set_transient('vf_sample_creds_'.get_current_user_id(),$GLOBALS['vf_sample_creds'],10*MINUTE_IN_SECONDS);
            $result='loaded';
        }catch(RuntimeException $e){ $result='exists'; }
    }
    wp_safe_redirect(admin_url('admin.php?page=vouchfold&sample='.$result.'#sample'));
    exit;
});

add_action('add_meta_boxes',function(){
    foreach(['vf_vendor','vf_org','vf_demo','vf_doc','vf_alert'] as $type){
        add_meta_box('vf_details','Details',function($post){
            foreach(get_post_meta($post->ID) as $k=>$vals){
                if(!str_starts_with($k,'_vf_') || in_array($k,['_vf_token','_vf_ip'],true))continue;
                foreach($vals as $v){
                    $v=maybe_unserialize($v);
                    echo '<p><strong>'.esc_html(substr($k,4)).'</strong> '.esc_html(is_array($v)?wp_json_encode($v):$v).'</p>';
                }
            }
        },$type,'normal','high');
    }
});
