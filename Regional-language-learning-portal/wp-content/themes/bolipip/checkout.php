<?php
defined('ABSPATH') || exit;
const PIP_PRICE=49900;
function pip_billing(){
    return defined('BOLIPIP_STRIPE_SECRET') && BOLIPIP_STRIPE_SECRET!=='';
}
function pip_paid($user){
    $payment=get_user_meta($user,'pip_payment',true);
    return $payment && (!empty($payment['live']) || (pip_billing() && str_starts_with(BOLIPIP_STRIPE_SECRET,'sk_test_')));
}
function pip_plus(){
    $id=get_current_user_id();
    return $id && (pip_paid($id) || (!pip_billing() && get_user_meta($id,'pip_preview',true)));
}
function pip_stripe($path,$body=[]){
    if(!pip_billing())return null;
    $res=wp_remote_request('https://api.stripe.com/v1/checkout/sessions'.$path,[
        'method'=>$body?'POST':'GET','headers'=>['Authorization'=>'Bearer '.BOLIPIP_STRIPE_SECRET],
        'body'=>$body?:null,'timeout'=>15,'redirection'=>0
    ]);
    if(is_wp_error($res)||wp_remote_retrieve_response_code($res)!==200)return null;
    return json_decode(wp_remote_retrieve_body($res),true);
}
// Confirm the order directly with Stripe, including when a buyer closes the browser.
function pip_reconcile($user){
    $pending=get_user_meta($user,'pip_checkout',true);
    if(!$pending||!pip_billing()||pip_paid($user))return;
    $session=pip_stripe('/'.rawurlencode($pending['id']));
    if(!$session||$session['id']!==$pending['id']||($session['client_reference_id']??'')!==(string)$user)return;
    if($session['payment_status']==='paid' && $session['status']==='complete' && $session['currency']==='inr' &&
        (int)$session['amount_total']===PIP_PRICE && ($session['metadata']['product']??'')==='bolipip_plus'){
        update_user_meta($user,'pip_payment',['id'=>$session['id'],'live'=>(bool)$session['livemode'],'date'=>time()]);
        delete_user_meta($user,'pip_checkout');
    }elseif($session['status']==='expired'){
        delete_user_meta($user,'pip_checkout');
    }
}
add_action('pip_check_pending',function($user){
    pip_reconcile($user);
    if(pip_billing()&&get_user_meta($user,'pip_checkout',true))wp_schedule_single_event(time()+900,'pip_check_pending',[$user]);
});
function pip_payment($op){
    $user=get_current_user_id();
    if($op==='stop-preview'){
        delete_user_meta($user,'pip_preview');wp_send_json_success();
    }
    if($op==='preview'&&!pip_billing()){
        update_user_meta($user,'pip_preview',1);wp_send_json_success();
    }
    if(!pip_billing()||!in_array($op,['check','buy'],true))pip_err('Checkout is not configured.');
    pip_reconcile($user);
    if(pip_paid($user))wp_send_json_success();
    if($op==='check')pip_err('Payment has not been confirmed yet. Try checking again shortly.');
    $pending=get_user_meta($user,'pip_checkout',true);
    if($pending)wp_send_json_success(['url'=>$pending['url']]);
    $session=pip_stripe('',[
        'mode'=>'payment','client_reference_id'=>(string)$user,'customer_email'=>wp_get_current_user()->user_email,
        'success_url'=>pip_url('my-learning',['checkout'=>'return']),'cancel_url'=>pip_url('pricing',['checkout'=>'cancel']),
        'metadata[product]'=>'bolipip_plus','payment_method_types[0]'=>'card',
        'line_items[0][quantity]'=>1,'line_items[0][price_data][currency]'=>'inr',
        'line_items[0][price_data][unit_amount]'=>PIP_PRICE,'line_items[0][price_data][product_data][name]'=>'Bolipip Plus'
    ]);
    if(empty($session['url'])||empty($session['id']))pip_err('Could not open checkout. Please try again later.');
    update_user_meta($user,'pip_checkout',['id'=>$session['id'],'url'=>$session['url']]);
    wp_schedule_single_event(time()+180,'pip_check_pending',[$user]);
    wp_send_json_success(['url'=>$session['url']]);
}
