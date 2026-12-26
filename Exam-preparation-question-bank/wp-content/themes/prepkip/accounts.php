<?php
defined('ABSPATH') || exit;

function pk_plus(){
    return current_user_can('edit_posts')||get_user_meta(get_current_user_id(),'pk_paid',true);
}
function pk_progress(){
    return get_user_meta(get_current_user_id(),'pk_progress',true)?:['answers'=>[],'saved'=>[],'lessons'=>[]];
}
function pk_record(){
    check_ajax_referer('pk_action');
    $id=absint($_POST['course']??0);
    if(!$id||get_post_type($id)!=='pk_course'||get_post_status($id)!=='publish') wp_send_json_error('Course unavailable.',404);
    $c=pk_course($id);
    $state=pk_progress();
    $type=sanitize_key($_POST['kind']??'');
    $reply=[];
    if($type==='lessons'){
        $state['lessons'][$id]=true;
    }else{
        if($c['plus']&&!pk_plus())wp_send_json_error('Plus access required.',403);
        $uid=sanitize_key($_POST['uid']??'');
        $item=array_column($c['items'],null,'uid')[$uid]??null;
        if(!$item)wp_send_json_error('The questions changed. Reload this page.',400);
        $key=$id.'-'.$uid;
        if($type==='answers'){
            $choice=filter_var($_POST['answer']??null,FILTER_VALIDATE_INT);
            if($choice===false||!isset($item['answers'][$choice]))wp_send_json_error('Choose an answer.',400);
            $reply=['correct'=>$item['correct'],'why'=>$item['why']];
            $state['answers'][$key]=$choice===$item['correct'];
        }elseif($type==='saved'){
            $state['saved'][$key]=($_POST['save']??'')==='1';
        }else wp_send_json_error('Invalid operation.',400);
    }
    if(is_user_logged_in())update_user_meta(get_current_user_id(),'pk_progress',$state);
    wp_send_json_success($reply);
}
add_action('wp_ajax_pk_record','pk_record');
add_action('wp_ajax_nopriv_pk_record','pk_record');

function pk_redirect($url){
    wp_safe_redirect($url);
    exit;
}
function pk_stripe($path,$data=[]){
    if(!defined('PREPKIP_STRIPE_KEY')||!PREPKIP_STRIPE_KEY)return [];
    $args=['timeout'=>15,'headers'=>['Authorization'=>'Bearer '.PREPKIP_STRIPE_KEY]];
    if($data){
        $args+=['method'=>'POST','body'=>$data];
        $args['headers']['Idempotency-Key']='prepkip-'.get_current_user_id().'-'.wp_create_nonce('pk_checkout');
    }
    $response=wp_remote_request('https://api.stripe.com/v1/checkout/sessions'.$path,$args);
    if(is_wp_error($response)||wp_remote_retrieve_response_code($response)!==200)return [];
    return json_decode(wp_remote_retrieve_body($response),true)?:[];
}
function pk_confirm($uid,$sid,$s){
    if(!$sid||($s['id']??'')!==$sid||($s['payment_status']??'')!=='paid'||intval($s['client_reference_id']??0)!==$uid||
        ($s['currency']??'')!=='usd'||($s['amount_total']??0)!==1900||($s['metadata']['site']??'')!==home_url())return false;
    update_user_meta($uid,'pk_paid',$sid);
    delete_user_meta($uid,'pk_pending');
    return true;
}
add_action('template_redirect',function(){
    global $pk_error;
    $uid=get_current_user_id();
    if(is_page(['account','progress','pricing'])||is_singular('pk_course')||is_front_page())nocache_headers();
    if($uid&&is_page('account'))pk_redirect(pk_url('progress'));
    if($uid&&is_page(['progress','pricing'])&&!pk_plus()&&($sid=get_user_meta($uid,'pk_pending',true))){
        $pending=pk_stripe('/'.rawurlencode($sid));
        if(pk_confirm($uid,$sid,$pending))pk_redirect(pk_url('progress').'?welcome=1');
        if(($pending['status']??'')==='expired'){
            delete_user_meta($uid,'pk_pending');
            unset($pending);
        }elseif(($pending['status']??'')!=='open'){
            $pk_error='We could not confirm payment yet. Reopen this page to check again before trying another payment.';
            return;
        }
    }
    if(!isset($_POST['pk_do']))return;
    check_admin_referer('pk_submit');
    $act=sanitize_key($_POST['pk_do']);
    if($act==='buy'&&$uid&&is_page('pricing')&&!pk_plus()){
        $url=pk_url('pricing');
        $s=$pending??pk_stripe('',['mode'=>'payment','payment_method_types[0]'=>'card','success_url'=>$url.'?paid=1','cancel_url'=>$url,
            'customer_email'=>wp_get_current_user()->user_email,'client_reference_id'=>$uid,'metadata[site]'=>home_url(),
            'line_items[0][price_data][currency]'=>'usd','line_items[0][price_data][unit_amount]'=>1900,
            'line_items[0][price_data][product_data][name]'=>'PrepKip Plus','line_items[0][quantity]'=>1]);
        if(isset($s['id'],$s['url'])&&str_starts_with($s['url'],'https://checkout.stripe.com/')){
            update_user_meta($uid,'pk_pending',$s['id']);
            wp_redirect($s['url']);exit;
        }
        $pk_error='Checkout is unavailable. No payment was taken.';
    }
    if($uid||!is_page('account')||!in_array($act,['join','login'],true))return;
    $email=sanitize_email(wp_unslash($_POST['email']??''));
    $password=wp_unslash($_POST['password']??'');
    if(!is_email($email)||!is_string($password)||!$password){$pk_error='Enter your email and password.';return;}
    if($act==='join'){
        if(!get_option('users_can_register')){$pk_error='Registration is closed.';return;}
        if(strlen($password)<10){$pk_error='Use at least 10 characters for your password.';return;}
        $uid=wp_insert_user(['user_login'=>'learner_'.wp_generate_password(12,false),'user_email'=>$email,'user_pass'=>$password,'role'=>'subscriber',
            'display_name'=>sanitize_text_field(wp_unslash($_POST['pk_first']??''))]);
        if(is_wp_error($uid)){$pk_error='Unable to register. If you already have an account, log in.';return;}
        wp_set_auth_cookie($uid,true);
    }else{
        $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
        if(is_wp_error($user)){$pk_error='Check your email and password and try again.';return;}
    }
    pk_redirect(pk_url(isset($_GET['upgrade'])?'pricing':'progress'));
});
