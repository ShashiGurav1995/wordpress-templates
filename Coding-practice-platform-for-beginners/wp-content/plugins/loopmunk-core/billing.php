<?php
defined('ABSPATH') || exit;
function lm_stripe_key(){return defined('LOOPMUNK_STRIPE_KEY')?LOOPMUNK_STRIPE_KEY:'';}
function lm_demo(){
    return !lm_stripe_key() && wp_get_environment_type()==='local' && in_array(wp_parse_url(home_url(),PHP_URL_HOST),['localhost','127.0.0.1'],true);
}
function lm_payment_field(){
    return str_starts_with(lm_stripe_key(),'sk_test_') || str_starts_with(lm_stripe_key(),'rk_test_')?'_lm_test_paid':'_lm_paid';
}
function lm_plus(){
    $uid=get_current_user_id();
    return $uid && (get_user_meta($uid,lm_payment_field(),true) || (lm_demo() && get_user_meta($uid,'_lm_preview',true)));
}
function lm_stripe($session='', $body=[]){
    $args=['headers'=>['Authorization'=>'Bearer '.lm_stripe_key()],'timeout'=>15,'redirection'=>0];
    $url='https://api.stripe.com/v1/checkout/sessions';
    $r=$body?wp_remote_post($url,$args+['body'=>$body]):wp_remote_get($url.'/'.rawurlencode($session),$args);
    if(is_wp_error($r)||wp_remote_retrieve_response_code($r)!==200)return [];
    return json_decode(wp_remote_retrieve_body($r),true)?:[];
}
function lm_fulfill($sid,$uid=0){
    if(!lm_stripe_key()||!is_string($sid)||!preg_match('/^cs_[a-zA-Z0-9_]+$/',$sid))return false;
    $owner=(int)get_option('lm_order_'.$sid);
    if(!$owner||($uid&&$owner!==$uid))return false;
    if(get_user_meta($owner,lm_payment_field(),true)===$sid)return true;
    // Always retrieve payment details directly from Stripe, including on webhook notifications.
    $s=lm_stripe($sid);
    if(($s['payment_status']??'')!=='paid'||$s['mode']!=='payment'||$s['amount_total']!==1900||$s['currency']!=='usd'||(int)$s['client_reference_id']!==$owner||$s['id']!==$sid)return false;
    update_user_meta($owner,lm_payment_field(),$sid);
    return true;
}
add_action('rest_api_init',function(){
    register_rest_route('loopmunk/v1','checkout',['methods'=>'POST','permission_callback'=>'__return_true','callback'=>function($request){
        $payload=$request->get_json_params();
        if(($payload['type']??'')!=='checkout.session.completed')return new WP_REST_Response(null,204);
        return new WP_REST_Response(null,lm_fulfill($payload['data']['object']['id']??'')?200:400);
    }]);
});
add_action('template_redirect',function(){
    if(!is_page('checkout'))return;
    if(!is_user_logged_in()){wp_safe_redirect(add_query_arg('next','checkout',lm_url('signup')));exit;}
    global $lm_error;
    $uid=get_current_user_id();
    if(isset($_GET['session_id'])){
        if(!lm_fulfill(wp_unslash($_GET['session_id']),$uid))$lm_error='Payment could not be verified yet. Refresh to check again before making another purchase.';
    }
    if(lm_plus()||$_SERVER['REQUEST_METHOD']!=='POST')return;
    check_admin_referer('lm_checkout');
    if(lm_demo()){
        update_user_meta($uid,'_lm_preview',1);
        wp_safe_redirect(lm_url('checkout'));exit;
    }
    if(!lm_stripe_key())return;
    $session=lm_stripe('',[
        'mode'=>'payment','payment_method_types[0]'=>'card','customer_email'=>wp_get_current_user()->user_email,
        'client_reference_id'=>(string)$uid,'success_url'=>lm_url('checkout').'?session_id={CHECKOUT_SESSION_ID}','cancel_url'=>lm_url('pricing'),
        'line_items[0][quantity]'=>1,'line_items[0][price_data][unit_amount]'=>1900,'line_items[0][price_data][currency]'=>'usd',
        'line_items[0][price_data][product_data][name]'=>'Loopmunk Plus'
    ]);
    if(!empty($session['id'])&&str_starts_with($session['url']??'','https://checkout.stripe.com/')){
        add_option('lm_order_'.$session['id'],$uid,'',false);
        wp_redirect($session['url'],303);exit;
    }
    $lm_error='Checkout is unavailable right now. Please try again later.';
});
