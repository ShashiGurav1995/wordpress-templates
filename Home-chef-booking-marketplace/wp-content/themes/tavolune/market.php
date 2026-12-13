<?php
defined('ABSPATH') || exit;

function tv_register() {
    foreach (['tv_chef'=>['Chefs','Chef','food'], 'tv_booking'=>['Bookings','Booking','calendar-alt'],
              'tv_review'=>['Guest reviews','Review','star-filled'],'tv_note'=>['Messages','Message','email']] as $type=>[$label,$single,$icon]) {
        $public=$type==='tv_chef';
        register_post_type($type,[
            'labels'=>['name'=>$label,'singular_name'=>$single],
            'public'=>$public,'show_ui'=>true,'menu_icon'=>'dashicons-'.$icon,
            'rewrite'=>$public?['slug'=>'private-chef']:false,
            'supports'=>$public?['title','editor','thumbnail']:['title','editor'],
            'exclude_from_search'=>!$public,'show_in_rest'=>false,
            'map_meta_cap'=>false,'capabilities'=>array_fill_keys([
                'edit_post','read_post','delete_post','edit_posts','edit_others_posts','delete_posts',
                'publish_posts','read_private_posts','create_posts'
            ],'manage_options'),
        ]);
    }
}
add_action('init','tv_register');
add_action('after_switch_theme',function () {
    add_role('tv_guest','Guest',['read'=>true]);
    add_role('tv_provider','Private chef',['read'=>true]);
    tv_register();
    if (!get_option('tv_compare_page')) {
        $id=wp_insert_post(['post_type'=>'page','post_title'=>'Compare private chef prices and reviews','post_name'=>'chef-pricing','post_status'=>'publish']);
        update_option('tv_compare_page',$id);
    }
    if (!get_option('tv_seeded')) {
        require __DIR__.'/samples.php';
        update_option('tv_seeded',1);
    }
    flush_rewrite_rules();
});
function tv_is_chef() {
    return in_array('tv_provider',wp_get_current_user()->roles,true);
}
function tv_owner($id) {
    return (int)get_post_field('post_author',$id);
}
function tv_field($key) {
    return sanitize_text_field(wp_unslash($_POST[$key]??''));
}
function tv_text($key) {
    return sanitize_textarea_field(wp_unslash($_POST[$key]??''));
}
function tv_error($message) {
    wp_send_json_error($message);
}
function tv_new($type,$title,$text,$parent=0,$status='publish',$edit=0) {
    $id=wp_insert_post(wp_slash(['ID'=>$edit,'post_type'=>$type,'post_title'=>$title,'post_content'=>$text,
        'post_status'=>$status,'post_parent'=>$parent,'post_author'=>get_current_user_id()]),true);
    if(is_wp_error($id)) tv_error('Could not save this item. Please try again.');
    return $id;
}
function tv_busy($chef) {
    $ids=get_posts(['post_type'=>'tv_booking','post_parent'=>$chef,'numberposts'=>-1,'fields'=>'ids',
        'meta_key'=>'_tv_state','meta_value'=>'Confirmed']);
    return array_map(fn($id)=>get_post_meta($id,'_tv_date',true),$ids);
}
function tv_my_profile() {
    $posts=get_posts(['post_type'=>'tv_chef','author'=>get_current_user_id(),'post_status'=>['pending','draft','publish'],'numberposts'=>1]);
    return $posts[0]??null;
}
function tv_info_fields() {
    return ['city'=>tv_field('city'),'cuisine'=>tv_field('cuisine'),'price'=>(int)tv_field('price'),
        'max'=>(int)tv_field('max'),'menu'=>tv_text('menu')];
}
function tv_valid_info($m) {
    return $m['city'] && $m['cuisine'] && $m['price']>0 && $m['max']>=2 && $m['menu'];
}
add_action('add_meta_boxes',function () {
    add_meta_box('tv_info','Dining details',function ($post) {
        wp_nonce_field('tv_edit','tv_edit_token');
        $info=get_post_meta($post->ID,'_tv_info',true);
        foreach(['city'=>'City','cuisine'=>'Cuisine','price'=>'USD per guest','max'=>'Maximum guests','menu'=>'Sample menu'] as $key=>$label) {
            echo '<p><label>'.esc_html($label).'<textarea class="widefat" rows="'.($key==='menu'?4:1).'" name="'.$key.'" required>'.esc_textarea($info[$key]??'').'</textarea></label></p>';
        }
    },'tv_chef');
    foreach(['tv_booking','tv_review','tv_note'] as $type) {
        add_meta_box('tv_context','Marketplace details',function($post) {
            echo esc_html(get_the_title($post->post_parent)).' · '.esc_html(get_the_author_meta('display_name',$post->post_author));
            foreach(['stars','state','date','guests','total'] as $key) {
                $v=get_post_meta($post->ID,'_tv_'.$key,true);
                if ($v!=='') echo '<p>'.esc_html(ucfirst($key).' — '.$v).'</p>';
            }
        },$type,'side');
    }
});
add_action('save_post_tv_chef',function($id) {
    if (!current_user_can('manage_options') || !wp_verify_nonce(tv_field('tv_edit_token'),'tv_edit')) return;
    $info=tv_info_fields();
    if(tv_valid_info($info)) update_post_meta($id,'_tv_info',array_merge(get_post_meta($id,'_tv_info',true)?:[],$info));
});
function tv_threads() {
    $uid=get_current_user_id();
    $list=[];
    foreach(get_posts(['post_type'=>'tv_booking','numberposts'=>-1]) as $p) {
        $id=$p->ID;
        $seller=tv_owner($p->post_parent)===$uid || current_user_can('manage_options');
        if (!$seller && (int)$p->post_author!==$uid) continue;
        $notes=[['text'=>$p->post_content,'mine'=>(int)$p->post_author===$uid]];
        foreach(get_posts(['post_type'=>'tv_note','post_parent'=>$id,'numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']) as $note) {
            $notes[]=['text'=>$note->post_content,'mine'=>(int)$note->post_author===$uid];
        }
        $row=['id'=>$id,'seller'=>$seller,'buyer'=>(int)$p->post_author===$uid,'chef'=>get_the_title($p->post_parent),
            'guest'=>get_the_author_meta('display_name',$p->post_author),'notes'=>$notes];
        foreach(['state','guests','date','total','review'] as $key) $row[$key]=get_post_meta($id,'_tv_'.$key,true);
        $list[]=$row;
    }
    return $list;
}
add_action('wp_ajax_tv','tv_handle');
add_action('wp_ajax_nopriv_tv','tv_handle');
function tv_handle() {
    check_ajax_referer('tv','nonce');
    $op=tv_field('op');
    $uid=get_current_user_id();
    if (!$uid && in_array($op,['login','signup'],true)) {
        $email=sanitize_email(wp_unslash($_POST['email']??''));
        $pw=wp_unslash($_POST['password']??'');
        if (!is_email($email) || !$pw) tv_error('Enter your email and password.');
        if ($op==='signup') {
            if (!tv_field('name') || strlen($pw)<8) tv_error('Add your name and use at least eight characters for your password.');
            $id=wp_insert_user(['user_login'=>'member_'.wp_generate_password(14,false),'user_email'=>$email,
                'user_pass'=>$pw,'display_name'=>tv_field('name'),'role'=>tv_field('role')==='chef'?'tv_provider':'tv_guest']);
            if(is_wp_error($id)) tv_error('Could not create this account. If you already have one, log in.');
        }
        $user=wp_signon(['user_login'=>$email,'user_password'=>$pw,'remember'=>true],is_ssl());
        if (is_wp_error($user)) tv_error('Check your email and password and try again.');
        wp_send_json_success();
    }
    if (!$uid) tv_error('Log in to continue.');
    if ($op==='logout') {
        wp_logout();
        wp_send_json_success();
    }
    if ($op==='become') {
        wp_get_current_user()->add_role('tv_provider');
        wp_send_json_success();
    }
    if ($op==='dashboard') {
        $p=tv_is_chef()?tv_my_profile():null;
        $profile=$p?array_merge(get_post_meta($p->ID,'_tv_info',true)?:[],['name'=>$p->post_title,'bio'=>$p->post_content,'status'=>$p->post_status]):null;
        wp_send_json_success(['threads'=>tv_threads(),'profile'=>$profile,'name'=>wp_get_current_user()->display_name]);
    }
    if ($op==='listing' && tv_is_chef()) {
        $p=tv_my_profile();
        $info=tv_info_fields();
        if(!tv_valid_info($info) || !tv_text('bio') || !tv_field('name')) tv_error('Please complete all profile fields.');
        $image=0;
        if(!empty($_FILES['portrait']['name'])) {
            require_once ABSPATH.'wp-admin/includes/file.php';
            require_once ABSPATH.'wp-admin/includes/image.php';
            require_once ABSPATH.'wp-admin/includes/media.php';
            $file=$_FILES['portrait'];
            if ($file['error'] || $file['size']>4194304 || !in_array(wp_get_image_mime($file['tmp_name']),['image/jpeg','image/png','image/webp'],true)) tv_error('Choose a JPG, PNG or WebP image up to 4 MB.');
            $image=media_handle_upload('portrait',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
            if (is_wp_error($image)) tv_error('Please check the portrait file and try again.');
        } elseif (!$p || !has_post_thumbnail($p)) tv_error('Please upload a portrait.');
        $id=tv_new('tv_chef',tv_field('name'),tv_text('bio'),0,'pending',$p->ID??0);
        update_post_meta($id,'_tv_info',wp_slash($info));
        if ($image) set_post_thumbnail($id,$image);
        wp_send_json_success();
    }
    $id=(int)tv_field('id');
    $message=tv_text('message');
    if ($op==='request' || $op==='enquire') {
        if (get_post_type($id)!=='tv_chef' || get_post_status($id)!=='publish') tv_error('This chef is unavailable.');
        if (tv_owner($id)===$uid) tv_error('Choose another chef to send a request.');
        $info=get_post_meta($id,'_tv_info',true);
        $date=tv_field('date');
        $guests=(int)tv_field('guests');
        if ($op==='request') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date) || $date<current_time('Y-m-d') || gmdate('Y-m-d',strtotime($date.' UTC'))!==$date) tv_error('Choose a valid date.');
            if(in_array($date,tv_busy($id),true)) tv_error('This date has been booked. Please choose another.');
            if($guests<2 || $guests>$info['max']) tv_error('Check the number of guests.');
        } elseif (!$message) tv_error('Write a message to the chef.');
        $state=$op==='request'?'Requested':'Enquiry';
        $bid=tv_new('tv_booking',get_the_title($id).' — '.($op==='request'?$date:'Enquiry'),$message?:'I’d like to book this dinner.',$id);
        update_post_meta($bid,'_tv_state',$state);
        if ($op==='request') {
            update_post_meta($bid,'_tv_date',$date);
            update_post_meta($bid,'_tv_guests',$guests);
            update_post_meta($bid,'_tv_total',$guests*$info['price']);
        }
        wp_send_json_success($bid);
    }
    $p=get_post($id);
    if (!$p || $p->post_type!=='tv_booking' || $p->post_status!=='publish') tv_error('Booking not found.');
    $chef=$p->post_parent;
    $seller=tv_owner($chef)===$uid || current_user_can('manage_options');
    $buyer=$uid===(int)$p->post_author;
    if (!$seller && !$buyer) tv_error('This conversation is private.');
    $state=get_post_meta($id,'_tv_state',true);
    $date=get_post_meta($id,'_tv_date',true);
    if ($op==='reply' && $message) {
        tv_new('tv_note','Booking #'.$id,$message,$id);
    } elseif ($seller && $state==='Requested' && $op==='accept') {
        global $wpdb;
        $key='tv_'.md5($wpdb->prefix.$chef.$date);
        if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 3)',$key))) tv_error('Please try again.');
        $ok=$date>=current_time('Y-m-d') && !in_array($date,tv_busy($chef),true)
            && update_post_meta($id,'_tv_state','Confirmed','Requested');
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$key));
        if (!$ok) tv_error('This date or request is no longer available.');
    } elseif ($op==='decline' && $seller && $state==='Requested') {
        update_post_meta($id,'_tv_state','Declined',$state);
    } elseif ($op==='cancel' && in_array($state,['Requested','Confirmed'],true)) {
        update_post_meta($id,'_tv_state','Cancelled',$state);
    } elseif ($op==='complete' && $seller && $state==='Confirmed' && $date<=current_time('Y-m-d')) {
        update_post_meta($id,'_tv_state','Completed',$state);
    } elseif ($op==='review' && $buyer && $state==='Completed' && $message && (int)tv_field('stars')>=1 && (int)tv_field('stars')<=5 && !get_post_meta($id,'_tv_review',true)) {
        $review=tv_new('tv_review',get_the_title($chef).' — Booking #'.$id,$message,$chef,'pending');
        update_post_meta($review,'_tv_stars',(int)tv_field('stars'));
        update_post_meta($id,'_tv_review',$review);
    } else tv_error('That action is unavailable. Refresh your inbox.');
    wp_send_json_success();
}
