<?php
defined('ABSPATH') || exit;

function fz_plus(){
    return current_user_can('edit_fz_labs') || (bool)get_user_meta(get_current_user_id(),'_fz_plus',true);
}
function fz_stripe(){
    return defined('FIZZLOOP_STRIPE_KEY') && FIZZLOOP_STRIPE_KEY;
}
function fz_stripe_api($sid='',$payload=[]){
    if(!fz_stripe()) return [];
    $opts=['headers'=>['Authorization'=>'Bearer '.FIZZLOOP_STRIPE_KEY],'timeout'=>12,'redirection'=>0];
    if($payload){
        $opts['method']='POST';
        $opts['headers']['Content-Type']='application/x-www-form-urlencoded';
        $opts['headers']['Idempotency-Key']='fz-'.get_current_blog_id().'-'.get_current_user_id().'-'.floor(time()/60);
        $opts['body']=http_build_query($payload);
    }
    $res=wp_remote_request('https://api.stripe.com/v1/checkout/sessions'.($sid?'/'.rawurlencode($sid):''),$opts);
    return wp_remote_retrieve_response_code($res)===200?(array)json_decode(wp_remote_retrieve_body($res),true):[];
}
function fz_reconcile($uid){
    $id=get_user_meta($uid,'_fz_pending',true);
    if(!$id) return [];
    $s=fz_stripe_api($id);
    if(($s['id']??'')!==$id || ($s['client_reference_id']??'')!==(string)$uid) return [];
    if($s['status']==='expired'){
        delete_user_meta($uid,'_fz_pending',$id);
    }elseif($s['payment_status']==='paid' && $s['currency']==='usd' && $s['amount_total']===1200){
        update_user_meta($uid,'_fz_receipt',$id);
        update_user_meta($uid,'_fz_plus',1);
        delete_user_meta($uid,'_fz_pending',$id);
    }
    return $s;
}
function fz_poll($uid){
    fz_reconcile($uid);
    if(get_user_meta($uid,'_fz_pending',true) && !wp_next_scheduled('fz_check',[$uid])) wp_schedule_single_event(time()+900,'fz_check',[$uid]);
}
add_action('fz_check','fz_poll');
function fz_checkout(){
    if(!fz_stripe() || fz_plus()) fz_go('pricing');
    $uid=get_current_user_id();
    $session=fz_reconcile($uid);
    if(fz_plus()) fz_go('dashboard');
    if(!get_user_meta($uid,'_fz_pending',true)){
        $session=fz_stripe_api('',[
            'client_reference_id'=>(string)$uid,'mode'=>'payment','payment_method_types'=>['card'],
            'customer_email'=>wp_get_current_user()->user_email,
            'success_url'=>fz_url('dashboard',['paid'=>'check']),'cancel_url'=>fz_url('pricing'),
            'line_items'=>[['quantity'=>1,'price_data'=>['currency'=>'usd','unit_amount'=>1200,'product_data'=>['name'=>'Fizzloop Plus · Challenge pack']]]]
        ]);
        if(!empty($session['id'])){
            update_user_meta($uid,'_fz_pending',$session['id']);
            wp_schedule_single_event(time()+300,'fz_check',[$uid]);
        }
    }
    if(empty($session['url']) || !str_starts_with($session['url'],'https://checkout.stripe.com/')) fz_go('pricing',['error'=>'stripe']);
    wp_redirect(esc_url_raw($session['url']),303);
    exit;
}
add_action('template_redirect',function(){
    if(is_page('dashboard') && is_user_logged_in() && fz_input('paid')==='check') fz_reconcile(get_current_user_id());
});
