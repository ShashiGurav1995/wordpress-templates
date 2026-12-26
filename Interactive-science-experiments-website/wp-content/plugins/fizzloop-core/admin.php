<?php
defined('ABSPATH') || exit;
function fz_fields(){
    $fields=['model'=>'Simulation','subject'=>'Subject','path'=>'Course name (use the same name to group labs)','level'=>'Difficulty','minutes'=>'Estimated minutes','prompt'=>'Prediction and instructions','concept'=>'What happened?'];
    foreach([''=>'Core quiz','plus_'=>'Plus challenge'] as $prefix=>$heading){
        foreach(['question'=>'Question','a'=>'Choice A','b'=>'Choice B','c'=>'Choice C','correct'=>'Answer','hint'=>'Retry hint'] as $k=>$label) $fields[$prefix.$k]=$heading.' · '.$label;
    }
    return $fields;
}
add_action('add_meta_boxes_fz_lab',function(){
    add_meta_box('fz-settings','Experiment settings',function($p){
        $d=fz_data($p->ID);
        wp_nonce_field('fz_edit','fz_nonce');
        $options=['model'=>fz_models(),'level'=>['Beginner'=>'Beginner','Intermediate'=>'Intermediate','Advanced'=>'Advanced']];
        $options['correct']=$options['plus_correct']=['a'=>'A','b'=>'B','c'=>'C'];
        if(current_user_can('manage_options')){
            $options['owner']=[];
            foreach(get_users(['role__in'=>['fz_teacher','administrator']]) as $user) $options['owner'][$user->ID]=$user->display_name;
            $d['owner']=$p->post_author;
        }
        foreach(fz_fields()+(isset($options['owner'])?['owner'=>'Assigned instructor']:[]) as $k=>$label){
            $attrs='class="widefat" name="fz['.$k.']"';
            echo '<p><label><b>'.esc_html($label).'</b><br>';
            if(isset($options[$k])){
                echo '<select '.$attrs.'>';
                foreach($options[$k] as $value=>$text) echo '<option value="'.esc_attr($value).'" '.selected($d[$k],$value,false).'>'.esc_html($text).'</option>';
                echo '</select>';
            }elseif(in_array($k,['prompt','concept'],true)) echo '<textarea rows="3" '.$attrs.'>'.esc_textarea($d[$k]).'</textarea>';
            else echo '<input '.$attrs.' value="'.esc_attr($d[$k]).'">';
            echo '</label></p>';
        }
    },'fz_lab');
});
add_action('save_post_fz_lab',function($id){
    if(!isset($_POST['fz_nonce'],$_POST['fz']) || !wp_verify_nonce($_POST['fz_nonce'],'fz_edit') || !current_user_can('edit_post',$id) || wp_is_post_revision($id)) return;
    $d=[];
    foreach(fz_fields() as $k=>$label) $d[$k]=sanitize_textarea_field(wp_unslash($_POST['fz'][$k]??''));
    if(!isset(fz_models()[$d['model']])) $d['model']='volcano';
    $d['minutes']=max(1,min(180,absint($d['minutes'])));
    $d['path']=$d['path']?:'General science';
    update_post_meta($id,'_fz_lab',$d);
    $author=absint($_POST['fz']['owner']??0);
    if(current_user_can('manage_options') && $author && user_can($author,'edit_fz_labs') && $author!==(int)get_post_field('post_author',$id)){
        global $wpdb;
        $wpdb->update($wpdb->posts,['post_author'=>$author],['ID'=>$id]);
        clean_post_cache($id);
    }
});
add_action('admin_menu',function(){
    add_submenu_page('edit.php?post_type=fz_lab','Class progress','Class progress','edit_fz_labs','fz-progress',function(){
        global $wpdb;
        echo '<div class="wrap"><h1>Class progress</h1><p>Unique signed-in learners by experiment. Click a title to edit the lab.</p><table class="widefat striped"><thead><tr><th>Experiment</th><th>Attempted</th><th>Quiz passed</th><th>Challenge passed</th></tr></thead><tbody>';
        foreach(fz_labs() as $p){
            if(!current_user_can('edit_post',$p->ID)) continue;
            echo '<tr><td><a href="'.esc_url(get_edit_post_link($p->ID)).'">'.esc_html($p->post_title).'</a></td>';
            foreach(['tried','quiz','challenge'] as $key){
                $n=$wpdb->get_var($wpdb->prepare("SELECT COUNT(DISTINCT user_id) FROM $wpdb->usermeta WHERE meta_key=%s",'_fz_'.$key.'_'.$p->ID));
                echo '<td>'.(int)$n.'</td>';
            }
            echo '</tr>';
        }
        echo '</tbody></table></div>';
    });
});
function fz_access_field($user){
    if(!current_user_can('manage_options')) return;
    wp_nonce_field('fz_plus_'.$user->ID,'fz_access');
    echo '<h2>Fizzloop</h2><label><input name="grant_plus" type="checkbox" value="1" '.checked(get_user_meta($user->ID,'_fz_plus',true),1,false).'> Plus challenge access</label>';
    $receipt=get_user_meta($user->ID,'_fz_receipt',true);
    if($receipt) echo '<p>Stripe Checkout reference '.esc_html($receipt).'</p>';
}
add_action('edit_user_profile','fz_access_field');
add_action('edit_user_profile_update',function($uid){
    if(current_user_can('manage_options') && isset($_POST['fz_access']) && wp_verify_nonce($_POST['fz_access'],'fz_plus_'.$uid)){
        update_user_meta($uid,'_fz_plus',isset($_POST['grant_plus'])?1:0);
    }
});
