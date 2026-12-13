<?php
defined('ABSPATH') || exit;

const BF_CHECKS = ['Host identity confirmed by video call or campus ID check','Right to rent or sublet confirmed (lease, owner or landlord permission)','Photos, rent and neighborhood match the real room'];

add_action('add_meta_boxes',function(){
    add_meta_box('bf_checks','Room verification',function($post){
        $id=$post->ID;
        wp_nonce_field('bf_checks','bf_checks_token');
        echo '<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px">';
        foreach(bf_gallery($id) as $img) echo wp_get_attachment_image($img,[160,120]);
        echo '</div>';
        $owner=get_userdata($post->post_author);
        echo '<p><strong>Host</strong> &nbsp; '.esc_html(($owner->display_name??'').' · '.($owner->user_email??'')).'</p>';
        foreach(['area','campus','type','term','rent','deposit','available','minutes','housemates','habits','perks','days','start','end'] as $k){
            $val=bf_meta($id,$k);
            if($k==='days') $val=array_map(fn($x)=>BF_DAYS[$x]??'',(array)$val);
            if($k==='habits') $val=array_map(fn($x)=>BF_HABITS[$x]??'',(array)$val);
            if($k==='perks') $val=array_map(fn($x)=>BF_PERKS[$x]??'',(array)$val);
            echo '<p><strong>'.esc_html(ucfirst($k)).'</strong> &nbsp; '.esc_html(implode(', ',(array)$val)).'</p>';
        }
        $reports=bf_report_count($id);
        if($reports) echo '<p style="color:#b32d2e"><strong>'.(int)$reports.' open report(s).</strong> <a href="'.esc_url(admin_url('edit.php?post_type=bf_report')).'">Review reports</a></p>';
        echo '<hr><p>Contact the host using their account email. Confirm each item independently before publishing. Edits by the host return the listing to pending. Leave a check unticked to keep the room off the marketplace.</p>';
        foreach(BF_CHECKS as $i=>$label){
            echo '<p><label><input type="checkbox" name="bf_check_'.$i.'" value="1" '.checked(bf_meta($id,'checked'),1,false).'> '.esc_html($label).'</label></p>';
        }
    },'bf_room','normal','high');
    add_meta_box('bf_intro_box','Public roommate information',function($post){
        $habits=array_intersect_key(BF_HABITS,array_flip((array)bf_meta($post->ID,'habits')));
        echo '<p>'.esc_html(bf_meta($post->ID,'campus').' · $'.bf_meta($post->ID,'rent').'/month · '.implode(', ',$habits)).'</p>';
        echo '<p>Check for contact details, exact addresses, inappropriate language and discriminatory preferences before publishing. Leave withdrawn introductions in Draft.</p>';
    },'bf_intro','normal','high');
    add_meta_box('bf_review_box','Review details',function($post){
        $id=$post->ID;
        $room=(int)bf_meta($id,'room');
        echo '<p><a href="'.esc_url(get_edit_post_link($room)).'">'.esc_html(get_the_title($room)).'</a></p>';
        echo '<p>Overall '.(int)bf_meta($id,'stars').'/5 · Accuracy '.(int)bf_meta($id,'accuracy').'/5 · Communication '.(int)bf_meta($id,'communication').'/5</p>';
        echo '<p>'.esc_html(bf_meta($id,'kind')==='stay'?'Verified stay':'Verified viewing').' · Thread '.esc_html(bf_meta($id,'thread')?:'sample').'</p>';
        echo '<p>Publish reviews that describe a real viewing or stay. Remove personal data, contact details and abusive language before publishing.</p>';
    },'bf_review','normal','high');
    add_meta_box('bf_report_box','Report details',function($post){
        $id=$post->ID;
        $room=(int)bf_meta($id,'room');
        $who=get_userdata((int)bf_meta($id,'reporter'));
        echo '<p><strong>Room</strong> &nbsp; <a href="'.esc_url(get_edit_post_link($room)).'">'.esc_html(get_the_title($room)).'</a> · <a href="'.esc_url(get_permalink($room)).'">View</a></p>';
        echo '<p><strong>Reason</strong> &nbsp; '.esc_html(BF_REASONS[bf_meta($id,'reason')]??'').'</p>';
        echo '<p><strong>Reporter</strong> &nbsp; '.esc_html(($who->display_name??'Deleted user').' · '.($who->user_email??'')).'</p>';
        echo '<p>To hide the room while you investigate, open it and switch it to Draft. Publish or trash this report once handled so it leaves the queue.</p>';
    },'bf_report','normal','high');
});

function bf_report_count($room){
    return count(get_posts(['post_type'=>'bf_report','post_status'=>'pending','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_bf_room','meta_value'=>$room]));
}
function bf_checks_pass($id){
    if(!$id || !current_user_can('manage_options') || !isset($_POST['bf_checks_token'])) return false;
    if(!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bf_checks_token'])),'bf_checks')) return false;
    foreach(array_keys(BF_CHECKS) as $i) if(empty($_POST['bf_check_'.$i])) return false;
    return bf_meta($id,'rent') && bf_meta($id,'area');
}
add_filter('wp_insert_post_data',function($data,$fields){
    if($data['post_type']==='bf_room' && in_array($data['post_status'],['publish','future','private'],true)){
        if(!bf_checks_pass($fields['ID']??0) && !defined('BF_INSTALL_SAMPLES')) $data['post_status']='pending';
    }
    return $data;
},10,2);
add_action('save_post_bf_room',function($id,$post){
    if(defined('BF_INSTALL_SAMPLES')) return;
    if($post->post_status==='publish' && bf_checks_pass($id)) bf_set($id,['checked'=>1]);
    elseif($post->post_status!=='publish') delete_post_meta($id,'_bf_checked');
},10,2);
add_filter('post_updated_messages',function($messages){
    if(get_post_type()==='bf_room' && get_post_status()==='pending') $messages['bf_room']=array_fill(0,12,'Pending verification. Tick all three checks and publish to list this room.');
    return $messages;
});

add_filter('manage_bf_room_posts_columns',fn($c)=>array_slice($c,0,2)+['bf_area'=>'Area','bf_rent'=>'Rent','bf_state'=>'Verification','bf_reports'=>'Reports']+$c);
add_action('manage_bf_room_posts_custom_column',function($col,$id){
    if($col==='bf_area') echo esc_html(bf_meta($id,'area').' · '.bf_meta($id,'type'));
    if($col==='bf_rent') echo '$'.(int)bf_meta($id,'rent').'/mo';
    if($col==='bf_state') echo bf_verified($id)?'<span style="color:#1e7a4d">Verified</span>':'<span style="color:#996800">Awaiting checks</span>';
    if($col==='bf_reports'){ $n=bf_report_count($id); echo $n?'<strong style="color:#b32d2e">'.(int)$n.'</strong>':'0'; }
},10,2);
add_filter('manage_bf_review_posts_columns',fn($c)=>array_slice($c,0,2)+['bf_room'=>'Room','bf_stars'=>'Rating']+$c);
add_action('manage_bf_review_posts_custom_column',function($col,$id){
    if($col==='bf_room') echo esc_html(get_the_title((int)bf_meta($id,'room')));
    if($col==='bf_stars') echo (int)bf_meta($id,'stars').'/5';
},10,2);
add_filter('manage_bf_report_posts_columns',fn($c)=>array_slice($c,0,2)+['bf_reason'=>'Reason']+$c);
add_action('manage_bf_report_posts_custom_column',function($col,$id){
    if($col==='bf_reason') echo esc_html(BF_REASONS[bf_meta($id,'reason')]??'');
},10,2);

add_action('wp_dashboard_setup',function(){
    if(!current_user_can('manage_options')) return;
    wp_add_dashboard_widget('bf_queue','Roomivy moderation queue',function(){
        $count=fn($type)=>(int)(wp_count_posts($type)->pending??0);
        $rows=[['bf_intro','Roommate introductions'],['bf_room','Rooms awaiting verification'],['bf_review','Reviews awaiting moderation'],['bf_report','Open listing reports']];
        echo '<ul>';
        foreach($rows as [$type,$label]) echo '<li><a href="'.esc_url(admin_url('edit.php?post_status=pending&post_type='.$type)).'"><strong>'.$count($type).'</strong> '.esc_html($label).'</a></li>';
        echo '</ul>';
    });
});
add_filter('add_menu_classes',function($menu){
    $n=(int)(wp_count_posts('bf_intro')->pending??0)+(int)(wp_count_posts('bf_room')->pending??0)+(int)(wp_count_posts('bf_report')->pending??0)+(int)(wp_count_posts('bf_review')->pending??0);
    foreach($menu as &$item){
        if(($item[2]??'')==='edit.php?post_type=bf_room' && $n) $item[0].=' <span class="awaiting-mod"><span class="pending-count">'.$n.'</span></span>';
    }
    return $menu;
});
