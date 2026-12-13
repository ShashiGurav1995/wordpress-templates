<?php
defined('ABSPATH') || exit;
add_action('add_meta_boxes',function(){
    add_meta_box('tp_checks','Tutor verification',function($post){
        $id=$post->ID;
        wp_nonce_field('tp_checks','tp_checks_token');
        if(has_post_thumbnail($id)) echo get_the_post_thumbnail($id,'medium');
        $owner=get_userdata($post->post_author);
        echo '<p>Account email &nbsp; '.esc_html($owner->user_email??'').'</p>';
        foreach(['subject','speciality','area','level','price','years','qualification','days','start','end'] as $k){
            $val=tp_meta($id,$k);
            if($k==='days') $val=array_map(fn($x)=>TP_DAYS[$x]??'',(array)$val);
            echo '<p><strong>'.esc_html(ucfirst($k)).'</strong> &nbsp; '.esc_html(implode(', ',(array)$val)).'</p>';
        }
        echo '<p>Check the applicant’s identity and qualification independently before publishing. Unchecking either item returns the profile to pending.</p>';
        foreach(['Identity confirmed','Qualification confirmed'] as $i=>$label){
            echo '<p><label><input type="checkbox" name="tp_check_'.$i.'" value="1" '.checked(tp_meta($id,'checked'),1,false).'> '.esc_html($label).'</label></p>';
        }
    },'tp_tutor','normal','high');
    add_meta_box('tp_rating','Lesson review',function($post){
        $id=$post->ID;
        echo esc_html(get_the_title(tp_meta($id,'tutor')).' · '.tp_meta($id,'stars').'/5 · Booking '.(tp_meta($id,'thread')?:'sample'));
    },'tp_review','normal','high');
});
function tp_checks_pass($id){
    return $id && current_user_can('manage_options') && isset($_POST['tp_checks_token']) &&
        wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tp_checks_token'])),'tp_checks') &&
        !empty($_POST['tp_check_0']) && !empty($_POST['tp_check_1']) && tp_meta($id,'price') && tp_meta($id,'area');
}
add_filter('wp_insert_post_data',function($data,$fields){
    if($data['post_type']==='tp_tutor' && in_array($data['post_status'],['publish','future','private'],true)){
        if(!tp_checks_pass($fields['ID']??0) && !defined('TP_INSTALL_SAMPLES')) $data['post_status']='pending';
    }
    return $data;
},10,2);
add_action('save_post_tp_tutor',function($id,$post){
    if($post->post_status==='publish' && tp_checks_pass($id)) tp_set($id,['checked'=>1]);
    elseif($post->post_status!=='publish') delete_post_meta($id,'_tp_checked');
},10,2);
add_filter('post_updated_messages',function($messages){
    if(get_post_type()==='tp_tutor' && get_post_status()==='pending') $messages['tp_tutor']=array_fill(0,12,'Pending review. Complete both verification checks and publish to list this tutor.');
    return $messages;
});

