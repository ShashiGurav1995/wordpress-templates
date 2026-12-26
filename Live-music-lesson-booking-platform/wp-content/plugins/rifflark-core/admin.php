<?php
defined('ABSPATH') || exit;
function rl_numbers($str,$min,$max){
    $out=[];
    foreach(explode(',',$str) as $n){
        $n=trim($n);
        if(ctype_digit($n) && $n >= $min && $n <= $max) $out[]=(int)$n;
    }
    sort($out);
    return array_unique($out);
}
function rl_fields(){
    $fields=[
        'teacher'=>'Teacher name','instrument'=>'Instrument','level'=>'Skill level','rate'=>'Price per 45 minutes in whole USD',
        'style'=>'Musical styles','days'=>'Weekdays, Monday = 1 to Sunday = 7 (comma separated)',
        'hours'=>'Start hours, 0–23 (comma separated) in '.wp_timezone_string(),
        'room'=>'HTTPS video meeting link for enrolled learners',
        'step1'=>'First exercise','step2'=>'Second exercise','step3'=>'Third exercise',
        'question'=>'Quiz question','a'=>'Choice A','b'=>'Choice B','c'=>'Choice C','answer'=>'Correct choice'
    ];
    if(current_user_can('manage_options')) $fields+=['owner'=>'Instructor account','image'=>'Sample photo (featured image takes priority)','review'=>'Review text','by'=>'Reviewer name','score'=>'Rating (1 to 5)'];
    return $fields;
}
add_action('add_meta_boxes_rl_course',function(){
    add_meta_box('rl-course','Lesson settings',function($post){
        $d=rl_data($post->ID);
        wp_nonce_field('rl_details','rl_details_nonce');
        $owners=[0=>'Site administrator'];
        foreach(get_users(['role'=>'rl_instructor']) as $user) $owners[$user->ID]=$user->display_name;
        $options=[
            'owner'=>$owners,'image'=>['Maya','Eli','Hana','Theo','Clara','Andre','Ruby'],
            'instrument'=>array_combine(rl_instruments(),rl_instruments()),
            'level'=>['Beginner'=>'Beginner','Intermediate'=>'Intermediate','Advanced'=>'Advanced'],
            'answer'=>['a'=>'A','b'=>'B','c'=>'C']
        ];
        foreach(rl_fields() as $key=>$label){
            echo '<p><label><b>'.esc_html($label).'</b><br>';
            $attr='class="widefat" name="rl['.$key.']"';
            if(isset($options[$key])){
                echo '<select '.$attr.'>';
                foreach($options[$key] as $v=>$name) echo '<option value="'.esc_attr($v).'" '.selected($d[$key],$v,false).'>'.esc_html($name).'</option>';
                echo '</select>';
            } elseif(str_starts_with($key,'step') || $key==='review'){
                echo '<textarea rows="3" '.$attr.'>'.esc_textarea($d[$key]).'</textarea>';
            } else echo '<input '.$attr.' value="'.esc_attr($d[$key]).'">';
            echo '</label></p>';
        }
    },'rl_course');
});
add_action('save_post_rl_course',function($id){
    if(!isset($_POST['rl_details_nonce'],$_POST['rl']) || !wp_verify_nonce($_POST['rl_details_nonce'],'rl_details') || !current_user_can('edit_post',$id) || wp_is_post_revision($id)) return;
    $d=rl_data($id);
    foreach(rl_fields() as $k=>$label) $d[$k]=sanitize_textarea_field(wp_unslash($_POST['rl'][$k]??''));
    $d['rate']=max(1,min(10000,(int)$d['rate']));
    $d['image']=min(6,absint($d['image']));
    $d['score']=min(5,absint($d['score']));
    $d['room']=esc_url_raw($d['room'],['https']);
    $d['hours']=implode(',',rl_numbers($d['hours'],0,23));
    $d['days']=implode(',',rl_numbers($d['days'],1,7));
    if(!in_array($d['instrument'],rl_instruments(),true)) $d['instrument']='Guitar';
    $owner=absint($d['owner']);
    if(current_user_can('manage_options')){
        $d['owner']=$owner && user_can($owner,'edit_rl_courses')?$owner:0;
        $author=$d['owner']?:get_current_user_id();
        if((int)get_post_field('post_author',$id)!==$author){
            global $wpdb;
            $wpdb->update($wpdb->posts,['post_author'=>$author],['ID'=>$id]);
            clean_post_cache($id);
        }
    }
    update_post_meta($id,'_rl_data',$d);
});
add_action('admin_menu',function(){
    add_submenu_page('edit.php?post_type=rl_course','Bookings','Bookings','edit_rl_courses','rl-bookings','rl_booking_admin');
});
function rl_booking_admin(){
    global $wpdb;
    $table=rl_table();
    if(isset($_POST['mark_paid'])){
        $id=absint($_POST['mark_paid']);
        check_admin_referer('paid-'.$id);
        $course=$wpdb->get_var($wpdb->prepare("SELECT course FROM $table WHERE id=%d",$id));
        if(current_user_can('edit_post',$course)) $wpdb->update($table,['state'=>'paid'],['id'=>$id,'state'=>'reserved']);
    }
    echo '<div class="wrap"><h1>Live lesson bookings</h1><p>Times shown in '.esc_html(wp_timezone_string()).'. Payment mode is '.(rl_stripe()?'Stripe Checkout':'pay at lesson').'.</p><table class="widefat striped"><thead><tr><th>Start</th><th>Teacher / course</th><th>Learner</th><th>Price</th><th>Status</th></tr></thead><tbody>';
    foreach($wpdb->get_results("SELECT * FROM $table ORDER BY starts DESC") as $b){
        if(!current_user_can('edit_post',$b->course)) continue;
        $user=get_userdata($b->learner);
        echo '<tr><td>'.esc_html(wp_date('M j Y, H:i',$b->starts)).'</td><td><a href="'.esc_url(get_edit_post_link($b->course)).'">'.esc_html(rl_data($b->course)['teacher'].' / '.get_the_title($b->course)).'</a></td><td>'.esc_html($user?$user->display_name.' · '.$user->user_email:'Deleted account').'</td><td>$'.(int)$b->price.'</td><td>'.esc_html($b->state);
        if($b->state==='reserved'){
            echo '<form method="post">';
            wp_nonce_field('paid-'.$b->id);
            echo '<button class="button" name="mark_paid" value="'.(int)$b->id.'">Mark paid</button></form>';
        }
        echo '</td></tr>';
    }
    echo '</tbody></table></div>';
}
