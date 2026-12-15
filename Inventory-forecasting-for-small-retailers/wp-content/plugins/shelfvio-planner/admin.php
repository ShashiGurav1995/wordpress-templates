<?php
defined('ABSPATH') || exit;

add_action('admin_menu',function(){
    add_menu_page('Shelfvio','Shelfvio','manage_options','shelfvio','svp_admin_page','dashicons-chart-area',26);
    add_submenu_page('shelfvio','Shelfvio overview','Overview','manage_options','shelfvio','svp_admin_page');
});
// Pending member reviews show as a count on the menu.
add_action('admin_menu',function(){
    global $menu;
    $n=(int)(wp_count_posts('svp_review')->pending??0);
    if(!$n)return;
    foreach($menu as &$m)if(($m[2]??'')==='shelfvio')$m[0].=' <span class="awaiting-mod">'.$n.'</span>';
},99);

add_action('admin_post_svp_admin',function(){
    if(!current_user_can('manage_options'))wp_die('Not allowed.');
    check_admin_referer('svp_admin');
    $msg='';
    switch($_POST['task']??''){
        case 'load':
            if(!get_option('blog_public')||!svp_products_exist())$msg=svp_load_samples()?:'Sample data loaded.';
            else $msg='Sample data is meant for a test site. Turn on "Discourage search engines" under Settings → Reading first.';
            break;
        case 'remove':svp_remove_samples();$msg='Sample data removed.';break;
        case 'billing':update_option('svp_demo_billing',empty($_POST['demo'])?0:1);$msg='Billing setting saved.';break;
    }
    wp_safe_redirect(add_query_arg('msg',rawurlencode($msg),admin_url('admin.php?page=shelfvio')));
    exit;
});
function svp_products_exist(){
    return (bool)get_posts(['post_type'=>'svp_workspace','post_status'=>'publish','numberposts'=>1,'fields'=>'ids']);
}

function svp_admin_page(){
    $sample=svp_sample_ws();
    $workspaces=get_posts(['post_type'=>'svp_workspace','post_status'=>'publish','numberposts'=>200]);
    $calls=get_posts(['post_type'=>'svp_booking','post_status'=>'private','numberposts'=>50,'meta_key'=>'_svp_slot','orderby'=>'meta_value_num','order'=>'ASC',
        'meta_query'=>[['key'=>'_svp_slot','value'=>time()-HOUR_IN_SECONDS,'compare'=>'>=','type'=>'NUMERIC']]]);
    $pending=(int)(wp_count_posts('svp_review')->pending??0);
    $form=function($task,$label,$class='button',$extra=''){ ?>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" style="display:inline-block;margin-right:8px">
            <?php wp_nonce_field('svp_admin')?><input type="hidden" name="action" value="svp_admin"><input type="hidden" name="task" value="<?=esc_attr($task)?>">
            <?=$extra?><button class="<?=esc_attr($class)?>"><?=esc_html($label)?></button>
        </form>
    <?php };
    ?>
<div class="wrap">
<h1>Shelfvio</h1>
<?php if(!empty($_GET['msg'])):?><div class="notice notice-info"><p><?=esc_html(wp_unslash($_GET['msg']))?></p></div><?php endif?>
<?php if($pending):?><div class="notice notice-warning"><p><?=(int)$pending?> member review<?=$pending>1?'s':''?> waiting. <a href="<?=esc_url(admin_url('edit.php?post_status=pending&post_type=svp_review'))?>">Read and publish or trash them</a>.</p></div><?php endif?>

<h2>Workspaces (<?=count($workspaces)?>)</h2>
<table class="widefat striped"><thead><tr><th>Store</th><th>Plan</th><th>Status</th><th>Members</th><th>Products</th><th>Open orders</th><th>Alerts</th><th>Created</th></tr></thead><tbody>
<?php foreach($workspaces as $w):$u=svp_usage($w->ID);?>
<tr><td><strong><?=esc_html($w->post_title)?></strong><?=svp_meta($w,'sample')?' <em>(sample)</em>':''?></td>
<td><?=esc_html(svp_plan($w->ID)['name'])?> · <?=esc_html(svp_meta($w,'cycle')==='year'?'yearly':'monthly')?></td>
<td><?=esc_html(svp_meta($w,'status')==='trialing'?svp_trial_days($w->ID).' trial days left':ucfirst(svp_meta($w,'status')))?></td>
<td><?=count(svp_members($w->ID))?></td><td><?=(int)$u['skus']?></td><td><?=(int)$u['orders']?></td><td><?=count(svp_alerts($w->ID))?></td>
<td><?=esc_html(get_the_date('M j, Y',$w))?></td></tr>
<?php endforeach; if(!$workspaces):?><tr><td colspan="8">No workspaces yet. They appear when retailers sign up.</td></tr><?php endif?>
</tbody></table>

<h2>Upcoming setup calls</h2>
<table class="widefat striped"><thead><tr><th>When</th><th>Name</th><th>Email</th><th>Store</th><th>Products</th><th>Note</th></tr></thead><tbody>
<?php foreach($calls as $c):?>
<tr><td><?=esc_html(wp_date('D M j, g:i a',(int)svp_meta($c,'slot')))?></td><td><?=esc_html(strtok($c->post_title,'·'))?></td>
<td><a href="mailto:<?=esc_attr(svp_meta($c,'email'))?>"><?=esc_html(svp_meta($c,'email'))?></a></td><td><?=esc_html(svp_meta($c,'store'))?></td>
<td><?=esc_html(svp_meta($c,'catalogue'))?></td><td><?=esc_html(wp_trim_words($c->post_content,20))?></td></tr>
<?php endforeach; if(!$calls):?><tr><td colspan="6">No upcoming calls.</td></tr><?php endif?>
</tbody></table>
<p class="description">To cancel a call, trash it under Setup calls and delete its <code>svp_slot_…</code> option so the time opens again, or email the person to rebook.</p>

<h2>Billing</h2>
<p>Plans and limits live in <code>SVP_PLANS</code>. To take payments, return a hosted checkout URL from the <code>svp_checkout_url</code> filter and call <code>svp_set_plan( $workspace_id, $plan, $cycle, 'stripe' )</code> from your payment webhook.</p>
<?php $form('billing','Save billing setting','button','<label style="margin-right:8px"><input type="checkbox" name="demo" value="1" '.checked(get_option('svp_demo_billing'),1,false).'> Demo billing: paid plans switch without a payment. Turn off before launch.</label>')?>

<h2>Sample data</h2>
<p>A fictional store, Wrenfield Goods, with 18 products, 20 weeks of sales, purchase orders, three team members and six illustrative reviews. It powers the public <a href="<?=esc_url(svp_url('demo'))?>">demo workspace</a>.</p>
<?php if($sample){$form('remove','Remove sample data','button button-secondary');}else{$form('load','Load sample data','button button-primary');}?>
</div>
<?php }
