<?php
defined('ABSPATH') || exit;

function bf_input($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
}
function bf_finish($message,$path='account/',$error=false) {
    $url=$path ? home_url('/'.$path) : (wp_get_referer() ?: home_url('/account/'));
    $token=wp_generate_password(24,false);
    set_transient('bf_flash_'.$token,['message'=>$message,'error'=>$error,'booked'=>!$error && bf_input('task')==='request'],5*MINUTE_IN_SECONDS);
    wp_safe_redirect(add_query_arg('flash',$token,$url),303);
    exit;
}
function bf_error($message) { bf_finish($message,'',true); }
function bf_create($fields) {
    $id=wp_insert_post(wp_slash($fields+['post_status'=>'pending','comment_status'=>'closed','post_author'=>get_current_user_id()]),true);
    if (is_wp_error($id)) bf_error('Could not save your changes. Please try again.');
    return $id;
}
function bf_my_maker($user) {
    return bf_posts('bf_maker',['author'=>$user,'post_status'=>['pending','publish','draft'],'numberposts'=>1])[0]??null;
}
function bf_photo($id) {
    if (empty($_FILES['photo']['name'])) return;
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    $file=$_FILES['photo'];
    if (!empty($file['error']) || !is_uploaded_file($file['tmp_name']) || $file['size']>5*MB_IN_BYTES || !in_array(wp_get_image_mime($file['tmp_name']),['image/jpeg','image/png','image/webp'],true)) {
        wp_delete_post($id,true);
        bf_error('Choose a JPG, PNG or WebP image under 5 MB.');
    }
    $photo=media_handle_upload('photo',$id,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if (is_wp_error($photo)) {
        wp_delete_post($id,true);
        bf_error('The image could not be saved. Try a smaller file.');
    }
    set_post_thumbnail($id,$photo);
}
function bf_message($id,$message) {
    add_post_meta($id,'_bf_message',wp_slash(['name'=>wp_get_current_user()->display_name,'time'=>current_time('M j, Y g:i a'),'body'=>$message]));
}
function bf_action() {
    check_admin_referer('bf_market','bf_token');
    $task=bf_input('task');
    $user=get_current_user_id();
    $id=(int)bf_input('id');
    $body=sanitize_textarea_field(wp_unslash((string)($_POST['body']??'')));
    $name=bf_input('full_name');
    $city=bf_input('city');
    if (!$user && in_array($task,['register','login'],true)) {
        $email=sanitize_email(bf_input('email'));
        $password=wp_unslash((string)($_POST['password']??''));
        if (!is_email($email)) bf_error('Enter a valid email address.');
        if ($task==='register') {
            if (!$name || strlen($password)<10 || strlen($password)>4096) bf_error('Enter your name and a password of at least 10 characters.');
            $seller=bf_input('role')==='seller';
            if ($seller && (!$city || !$body)) bf_error('Tell us about your business and pickup city.');
            $new=wp_insert_user(['user_login'=>'bf_'.wp_generate_password(14,false),'display_name'=>$name,'user_email'=>$email,'user_pass'=>$password,'role'=>$seller?'bf_seller':'bf_buyer']);
            if (is_wp_error($new)) bf_error('Unable to register. If you already have an account, sign in.');
            if ($seller) {
                $profile=bf_create(['post_type'=>'bf_maker','post_title'=>$name,'post_content'=>$body,'post_author'=>$new]);
                bf_store($profile,['city'=>$city]);
            }
            wp_set_current_user($new);
            wp_set_auth_cookie($new);
        } else {
            $result=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
            if (is_wp_error($result)) bf_error('The email or password was incorrect.');
        }
        $path=bf_input('next')==='bag'?'bag/':'account/';
        if (bf_live($id)) $path='food/'.get_post_field('post_name',$id).'/';
        bf_finish('Welcome to Batchfolk.',$path);
    }
    if (!$user) bf_error('Please sign in first.');
    if ($task==='profile' || $task==='listing') {
        $profile=bf_my_maker($user);
        if (!$name || !$body) bf_error('Enter a name and description.');
        if ($task==='profile') {
            if (!$city || $profile) bf_error('Check your profile and pickup city.');
            $maker=bf_create(['post_type'=>'bf_maker','post_title'=>$name,'post_content'=>$body]);
            bf_store($maker,['city'=>$city]);
            $account=wp_get_current_user();
            if (in_array('bf_buyer',$account->roles,true)) $account->set_role('bf_seller');
            bf_finish('Your maker profile was submitted for review.');
        }
        if (!$profile) bf_error('Create a maker profile first.');
        $price=round((float)bf_input('price'),2);
        $kind=(int)bf_input('kind');
        if ($price<0.01 || $price>99999 || !isset(bf_categories()[$kind]) || !bf_input('pack') || empty($_FILES['photo']['name'])) bf_error('Include a valid price, pack size, category and photo.');
        $food=bf_create(['post_type'=>'bf_food','post_title'=>$name,'post_content'=>$body]);
        bf_photo($food);
        bf_store($food,['price'=>$price,'kind'=>$kind,'pack'=>bf_input('pack'),'maker'=>$profile->ID]);
        bf_finish('Your listing is waiting for admin review.');
    }
    if ($task==='review') {
        $stars=(int)bf_input('stars');
        if (!bf_live($id) || !$body || $stars<1 || $stars>5 || get_post_field('post_author',$id)==$user) bf_error('Choose a product made by someone else and rate it from 1 to 5.');
        if (get_comments(['post_id'=>$id,'user_id'=>$user,'count'=>true,'status'=>'all','meta_key'=>'bf_stars'])) bf_error('You have already submitted a review.');
        $cid=wp_insert_comment(wp_slash(['comment_post_ID'=>$id,'user_id'=>$user,'comment_author'=>wp_get_current_user()->display_name,'comment_content'=>$body,'comment_approved'=>0]));
        if (!$cid) bf_error('Could not save your review.');
        add_comment_meta($cid,'bf_stars',$stars);
        bf_finish('Thanks! Your review is waiting for approval.','');
    }
    if ($task==='request' || $task==='ask') {
        $ask=$task==='ask';
        $items=$ask ? [$id=>1] : json_decode(bf_input('items'),true);
        if (!is_array($items) || !$items || count($items)>100) bf_error('Check your bag and try again.');
        $day=bf_input('pickup');
        $date=DateTimeImmutable::createFromFormat('!Y-m-d',$day,wp_timezone());
        if (!$ask && (!$date || $date->format('Y-m-d')!==$day || $day<=current_time('Y-m-d'))) bf_error('Choose a future pickup date.');
        if ($ask && !$body) bf_error('Enter your question.');
        $groups=[];
        foreach ($items as $item=>$quantity) {
            if (!is_int($item) || !bf_live($item) || !is_int($quantity) || $quantity<1 || $quantity>99) bf_error('An item is unavailable or has an invalid quantity.');
            $maker=(int)bf_meta($item,'maker');
            if (get_post_field('post_author',$maker)==$user && !current_user_can('manage_options')) bf_error('You cannot send requests to yourself.');
            $groups[$maker][]=get_the_title($item).($ask?'':' × '.$quantity.' ($'.number_format($quantity*bf_meta($item,'price'),2).')');
        }
        foreach ($groups as $maker=>$lines) {
            $summary=implode(', ',$lines);
            $order=bf_create(['post_type'=>'bf_order','post_status'=>'private','post_title'=>get_the_title($maker).' — '.$summary]);
            bf_store($order,['maker'=>$maker,'seller'=>(int)get_post_field('post_author',$maker),'buyer'=>$user,'date'=>$ask?'':$day,'summary'=>$summary,'state'=>$ask?'Enquiry':'Requested']);
            if ($body) bf_message($order,$body);
        }
        bf_finish($ask?'Your message was sent.':'Pickup requested. Watch your inbox for confirmation.',$ask?'account/':'account/');
    }
    if (in_array($task,['reply','confirm','decline','cancel'],true) && get_post_type($id)==='bf_order' && get_post_status($id)==='private') {
        $seller=(int)bf_meta($id,'seller')===$user;
        $buyer=(int)bf_meta($id,'buyer')===$user;
        if (!$seller && !$buyer) bf_error('Access denied.');
        if ($task==='reply' && $body) {
            bf_message($id,$body);
            bf_finish('Reply sent.');
        }
        $new=['confirm'=>'Confirmed','decline'=>'Declined','cancel'=>'Cancelled'][$task]??'';
        if ($new && ($task==='cancel'?$buyer:$seller) && update_post_meta($id,'_bf_state',$new,'Requested')) bf_finish('Request updated.');
    }
    bf_error('This action is unavailable. Please refresh the page.');
}
add_action('admin_post_bf_market','bf_action');
add_action('admin_post_nopriv_bf_market','bf_action');
