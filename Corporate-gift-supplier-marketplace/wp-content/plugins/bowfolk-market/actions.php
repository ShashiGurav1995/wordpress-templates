<?php
defined('ABSPATH') || exit;

function bf_field($key){return bf_read($key,$_POST);}
function bf_go($url){
    wp_safe_redirect($url,303);
    exit;
}
function bf_error($text){
    $url=remove_query_arg(['notice','error'],wp_get_referer() ?: bf_url());
    bf_go(add_query_arg('error',rawurlencode($text),$url));
}
function bf_auth($mode,$gift){
    $email=bf_field('email');
    $pass=is_string($_POST['password'] ?? null) ? wp_unslash($_POST['password']) : '';
    if(!is_email($email) || $pass==='') bf_error('Enter a valid email and password.');
    if($mode==='join'){
        $company=bf_field('company');
        $seller=bf_field('role')==='seller';
        $location=bf_field('location');
        $bio=bf_field('bio');
        if(!$company || strlen($pass)<10 || ($seller && (!$location || !$bio))) bf_error('Complete the required fields and use at least 10 characters for your password.');
        $id=wp_insert_user(['user_login'=>'member_'.wp_generate_password(18,false),'user_pass'=>$pass,
            'user_email'=>$email,'display_name'=>$company,'role'=>$seller?'bf_seller':'bf_buyer']);
        if(is_wp_error($id)) bf_error('Registration failed. If you already have an account, please log in.');
        if($seller){
            $shop=bf_insert('supplier',$company,$bio,compact('location'),'pending',$id);
            if(!$shop){
                require_once ABSPATH.'wp-admin/includes/user.php';
                wp_delete_user($id);
                bf_error('Could not create the supplier profile. Please try again.');
            }
            update_user_meta($id,'_bf_shop',$shop);
        }
    }
    $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true],is_ssl());
    if(is_wp_error($user)) bf_error('Check your email and password.');
    if(bf_visible($gift) && !bf_seller($user->ID)) bf_go(get_permalink($gift).'#enquire');
    bf_go(bf_url('account'));
}

function bf_listing(){
    $shop=bf_shop();
    if(!bf_seller() || !$shop || !in_array(get_post_status($shop),['publish','pending'],true)) bf_error('A supplier profile is required.');
    $title=bf_field('title');
    $body=bf_field('body');
    $price=round((float)bf_field('price'),2);
    $minimum=(int)bf_field('minimum');
    $days=(int)bf_field('days');
    $category=bf_field('category');
    $branding=bf_field('branding');
    if(!$title || !$body || $price<0.01 || $price>100000 || $minimum<1 || $minimum>100000 ||
        $days<1 || $days>365 || !isset(BF_CATS[$category]) || !$branding) bf_error('Check the gift details, minimum order, price and lead time.');
    $file=$_FILES['photo'] ?? [];
    if(empty($file['tmp_name']) || $file['size']>5000000 || !is_uploaded_file($file['tmp_name']) ||
       !in_array(wp_get_image_mime($file['tmp_name']),['image/jpeg','image/png','image/webp'],true)) bf_error('Choose a JPG, PNG or WebP photo under 5 MB.');
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    $image=media_handle_upload('photo',0,[],['test_form'=>false,'mimes'=>['jpg|jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']]);
    if(is_wp_error($image)) bf_error('Image upload failed. Check the file size and try again.');
    $id=bf_insert('gift',$title,$body,compact('shop','price','minimum','days','category','branding'));
    if(!$id || !set_post_thumbnail($id,$image)){
        if($id) wp_delete_post($id,true);
        wp_delete_attachment($image,true);
        bf_error('Could not save this listing. Please try again.');
    }
    bf_go(bf_url('account',['notice'=>'submitted']));
}

function bf_enquire($gift,$uid){
    if(!bf_visible($gift) || bf_seller()) bf_error('Choose an available gift from a buyer account.');
    $quantity=(int)bf_field('quantity');
    $date=bf_field('date');
    $shop=(int)bf_meta($gift,'shop');
    $body=bf_field('body');
    $soonest=current_datetime()->modify('+'.(int)bf_meta($gift,'days').' days')->format('Y-m-d');
    $valid=DateTimeImmutable::createFromFormat('!Y-m-d',$date);
    if(!$body || $quantity<(int)bf_meta($gift,'minimum') || $quantity>100000 || !$valid || $valid->format('Y-m-d')!==$date || $date<$soonest)
        bf_error('Check the minimum quantity, delivery date and message.');
    $seller=(int)get_post_field('post_author',$shop);
    $state='Enquiry';
    $id=bf_insert('booking',get_the_title($gift).' × '.$quantity,$body,compact('gift','shop','seller','quantity','date','state'),'private',$uid);
    if(!$id) bf_error('Could not send your request.');
    bf_go(bf_url('account',['thread'=>$id]));
}
function bf_thread($id,$uid){
    $p=$id ? get_post($id) : null;
    if(!$p || $p->post_type!=='bf_booking' || $p->post_status!=='private') return false;
    return $uid && in_array($uid,[(int)$p->post_author,(int)bf_meta($id,'seller')],true) ? $p : false;
}
function bf_change($mode,$uid){
    global $wpdb;
    $id=(int)bf_field('thread');
    $lock='bf_'.md5(DB_NAME.$wpdb->prefix.':'.$id);
    if(1!==(int)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 4)',$lock))) bf_error('Try again in a few seconds.');
    register_shutdown_function(static function()use($wpdb,$lock){$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));});
    clean_post_cache($id);
    $p=bf_thread($id,$uid);
    if(!$p) bf_error('Conversation unavailable.');
    $buyer=(int)$p->post_author===$uid;
    $state=bf_meta($id,'state');
    $body=bf_field('body');
    $next='';
    if($mode==='message' && $body){
        // Multiple rows preserve concurrent replies.
    } elseif(!$buyer && $mode==='quote' && in_array($state,['Enquiry','Quoted'],true)){
        $total=round((float)bf_field('total'),2);
        if($total<=0 || $total>100000000) bf_error('Enter a valid quote total.');
        bf_set($id,'total',$total);
        $next='Quoted';
        $body='Offered '.bf_price($total).' total. '.$body;
    } elseif($buyer && $mode==='book' && $state==='Quoted'){
        if((string)bf_meta($id,'total')!==bf_field('total')) bf_error('The quote changed. Review the new total.');
        if(bf_meta($id,'date')<current_datetime()->format('Y-m-d') || !bf_visible((int)bf_meta($id,'gift'))) bf_error('This quote is no longer available.');
        $next='Booked';
        $body='Accepted the quote for '.bf_price(bf_meta($id,'total')).'.';
    } elseif($mode==='cancel' && in_array($state,['Enquiry','Quoted','Booked'],true)){
        $next='Cancelled';
        $body='Cancelled this request.';
    } elseif(!$buyer && $mode==='complete' && $state==='Booked'){
        $next='Completed';
        $body='Marked this booking complete.';
    } elseif($buyer && $mode==='review' && $state==='Completed' && !bf_meta($id,'review') && $body){
        $stars=(int)bf_field('stars');
        if($stars<1 || $stars>5) bf_error('Select a rating.');
        $review=bf_insert('review',wp_get_current_user()->display_name,$body,['stars'=>$stars,'shop'=>bf_meta($id,'shop'),'booking'=>$id]);
        if(!$review) bf_error('Review could not be saved.');
        bf_set($id,'review',$review);
        bf_go(bf_url('account',['thread'=>$id,'notice'=>'submitted']));
    } else bf_error('This action is unavailable. Check your message or booking status.');
    if($next) bf_set($id,'state',$next);
    add_post_meta($id,'_bf_message',wp_slash(['name'=>wp_get_current_user()->display_name,'body'=>$body,'time'=>current_time('Y-m-d H:i')]));
    bf_go(bf_url('account',['thread'=>$id]).'#latest');
}
function bf_handle(){
    $mode=bf_field('mode');
    check_admin_referer('bf_'.$mode);
    $gift=(int)bf_field('gift');
    $uid=get_current_user_id();
    if(!$uid && in_array($mode,['login','join'],true)) bf_auth($mode,$gift);
    if(!$uid) bf_go(bf_url('login'));
    if($mode==='listing') bf_listing();
    if($mode==='enquire') bf_enquire($gift,$uid);
    if($mode==='withdraw' && bf_seller() && get_post_type($gift)==='bf_gift' && (int)get_post_field('post_author',$gift)===$uid){
        wp_trash_post($gift);
        bf_go(bf_url('account'));
    }
    bf_change($mode,$uid);
}
add_action('admin_post_bowfolk','bf_handle');
add_action('admin_post_nopriv_bowfolk','bf_handle');
