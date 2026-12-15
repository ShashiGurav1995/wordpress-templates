<?php
defined('ABSPATH') || exit;

/* wp-admin: review moderation, demo calls, workspaces and sample data. */
add_action('admin_menu',function(){
    $pending=count(get_posts(['post_type'=>'pfl_review','post_status'=>'pending','numberposts'=>50,'fields'=>'ids']));
    add_menu_page('Proofloft','Proofloft'.($pending?' <span class="awaiting-mod">'.$pending.'</span>':''),'pfl_support','proofloft','pfl_admin_page','dashicons-yes-alt',26);
});
add_action('admin_post_pfl_admin',function(){
    if(!current_user_can('pfl_support'))wp_die('Not allowed.');
    $do=sanitize_key($_POST['do']??'');
    check_admin_referer('pfl_admin_'.$do);
    $id=(int)($_POST['id']??0); $msg='';
    switch($do){
        case 'review_publish': if(get_post_type($id)==='pfl_review'){ wp_update_post(['ID'=>$id,'post_status'=>'publish']); $msg='Review published.'; } break;
        case 'review_delete': if(get_post_type($id)==='pfl_review'){ wp_delete_post($id,true); $msg='Review deleted.'; } break;
        case 'demo_done': if(get_post_type($id)==='pfl_demo'){ pfl_set($id,'state','done'); $msg='Marked as done.'; } break;
        case 'samples_load': $msg=pfl_samples_load(); break;
        case 'samples_remove': pfl_samples_remove(); $msg='Sample data removed.'; break;
    }
    wp_safe_redirect(add_query_arg(['page'=>'proofloft','msg'=>rawurlencode($msg)],admin_url('admin.php'))); exit;
});
function pfl_admin_button($do,$label,$id=0,$class='button'){
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" style="display:inline">';
    wp_nonce_field('pfl_admin_'.$do);
    echo '<input type="hidden" name="action" value="pfl_admin"><input type="hidden" name="do" value="'.esc_attr($do).'"><input type="hidden" name="id" value="'.(int)$id.'">';
    echo '<button class="'.esc_attr($class).'">'.esc_html($label).'</button></form> ';
}
function pfl_admin_page(){
    $msg=sanitize_text_field(wp_unslash($_GET['msg']??''));
    echo '<div class="wrap"><h1>Proofloft</h1>';
    if($msg)echo '<div class="notice notice-success"><p>'.esc_html($msg).'</p></div>';

    echo '<h2>Reviews waiting for a check</h2>';
    $reviews=get_posts(['post_type'=>'pfl_review','post_status'=>'pending','numberposts'=>50]);
    if(!$reviews)echo '<p>Nothing to check.</p>';
    else{
        echo '<table class="widefat striped"><thead><tr><th>Review</th><th>From</th><th>Rating</th><th></th></tr></thead><tbody>';
        foreach($reviews as $r){
            echo '<tr><td><strong>'.esc_html($r->post_title).'</strong><br>'.esc_html(wp_trim_words($r->post_content,40)).'</td><td>'.esc_html(pfl_user_name($r->post_author)).'<br>'.esc_html(pfl_meta($r,'role').', '.pfl_meta($r,'agency')).'</td><td>'.str_repeat('★',(int)pfl_meta($r,'rating',5)).'</td><td>';
            pfl_admin_button('review_publish','Publish',$r->ID,'button button-primary');
            pfl_admin_button('review_delete','Delete',$r->ID);
            echo '</td></tr>';
        }
        echo '</tbody></table>';
    }

    echo '<h2>Demo calls</h2>';
    $demos=get_posts(['post_type'=>'pfl_demo','post_status'=>'publish','numberposts'=>40,'meta_key'=>'_pfl_slot','orderby'=>'meta_value_num','order'=>'ASC','meta_query'=>[['key'=>'_pfl_state','value'=>'booked']]]);
    if(!$demos)echo '<p>No calls booked.</p>';
    else{
        echo '<table class="widefat striped"><thead><tr><th>When</th><th>Who</th><th>Team</th><th>Notes</th><th></th></tr></thead><tbody>';
        foreach($demos as $d){
            echo '<tr><td>'.esc_html(wp_date('D j M, g:i a',(int)pfl_meta($d,'slot'))).'</td><td>'.esc_html($d->post_title).'<br><a href="mailto:'.esc_attr(pfl_meta($d,'email')).'">'.esc_html(pfl_meta($d,'email')).'</a></td><td>'.esc_html(pfl_meta($d,'size')).'</td><td>'.esc_html(wp_trim_words($d->post_content,25)).'</td><td>';
            pfl_admin_button('demo_done','Mark done',$d->ID);
            echo '</td></tr>';
        }
        echo '</tbody></table>';
    }

    echo '<h2>Workspaces</h2>';
    $all=get_posts(['post_type'=>'pfl_workspace','post_status'=>'publish','numberposts'=>100]);
    if(!$all)echo '<p>No workspaces yet.</p>';
    else{
        echo '<table class="widefat striped"><thead><tr><th>Agency</th><th>Plan</th><th>Status</th><th>Seats</th><th>Clients</th><th>Proofs</th><th>Created</th></tr></thead><tbody>';
        foreach($all as $ws){
            echo '<tr><td>'.esc_html($ws->post_title).(pfl_is_sample($ws)?' <em>(sample)</em>':'').'</td><td>'.esc_html(pfl_plan_info($ws)['label'].', '.pfl_meta($ws,'cycle','month').'ly').'</td><td>'.esc_html(pfl_sub_status($ws)).'</td><td>'.pfl_seats_used($ws).' / '.pfl_plan_info($ws)['seats'].'</td><td>'.count(pfl_clients($ws)).'</td><td>'.count(pfl_proofs($ws)).'</td><td>'.esc_html(get_the_date('j M Y',$ws)).'</td></tr>';
        }
        echo '</tbody></table>';
    }

    echo '<h2>Sample data</h2><p>Loads a fictional agency, Hollow Pine Studio, with two clients, three projects, proofs at every stage, comments and alerts. Use it on a local or staging site only.</p>';
    if(pfl_has_samples()){
        $logins=get_option('pfl_sample_logins',[]);
        if($logins){
            echo '<table class="widefat striped" style="max-width:760px"><thead><tr><th>Sample login</th><th>Role</th><th>Email</th><th>Password</th></tr></thead><tbody>';
            foreach($logins as $l)echo '<tr><td>'.esc_html($l['name']).'</td><td>'.esc_html($l['role']).'</td><td><code>'.esc_html($l['email']).'</code></td><td><code>'.esc_html($l['pass']).'</code></td></tr>';
            echo '</tbody></table><p>Log in at <a href="'.esc_url(pfl_url('login')).'">'.esc_html(pfl_url('login')).'</a> in a private window to see each role.</p>';
        }
        pfl_admin_button('samples_remove','Remove sample data',0,'button button-link-delete');
    } else pfl_admin_button('samples_load','Load sample data',0,'button button-primary');
    echo '</div>';
}
