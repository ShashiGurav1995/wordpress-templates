<?php
defined('ABSPATH') || exit;
/*
 * Payments. One checkout page sells three kinds of item: a paid unit, the Classroom Pass, or a held session booking.
 * Set CHALKMOTH_STRIPE_KEY in wp-config.php to take real payments. With no key, purchases are simulated, but only on a
 * local install (WP_ENVIRONMENT_TYPE local on localhost). Simulated, test and live grants are stored under separate keys.
 */
function cm_stripe_key(){return defined('CHALKMOTH_STRIPE_KEY')?(string)CHALKMOTH_STRIPE_KEY:'';}
function cm_demo(){
    return !cm_stripe_key()&&wp_get_environment_type()==='local'&&in_array(wp_parse_url(home_url(),PHP_URL_HOST),['localhost','127.0.0.1'],true);
}

/* What an item is and costs, or null when it can't be bought by this user right now. */
function cm_item($ref,$uid){
    if($ref==='pass')return ['kind'=>'pass','id'=>0,'amount'=>CM_PASS_PRICE,'label'=>'Classroom Pass, 12 months','teacher'=>0];
    if(!preg_match('/^(unit|session)-(\d+)$/',(string)$ref,$m))return null;
    $id=(int)$m[2];
    if($m[1]==='unit'){
        if(!cm_live_unit($id)||!cm_price($id))return null;
        return ['kind'=>'unit','id'=>$id,'amount'=>cm_price($id),'label'=>get_the_title($id),'teacher'=>(int)get_post_field('post_author',$id)];
    }
    if(get_post_type($id)!=='cm_booking'||(int)get_post_field('post_author',$id)!==(int)$uid)return null;
    $t=(int)cm_meta($id,'teacher');
    return ['kind'=>'session','id'=>$id,'amount'=>(int)cm_meta($id,'amount'),'label'=>CM_SESSION_MINUTES.'-minute session with '.cm_name($t).', '.cm_when(cm_meta($id,'start')),'teacher'=>$t];
}

/* Grant an item once. The paid_ claim makes the success page and the webhook unable to grant the same order twice. */
function cm_grant($order_id,$uid,$item){
    if(!cm_claim('cm_paid_'.$order_id,$uid))return true;
    $mode=cm_mode();
    if($item['kind']==='unit'){
        $owned=cm_owned($uid);$owned[]=$item['id'];
        update_user_meta($uid,cm_mkey('owned'),array_values(array_unique($owned)));
    }elseif($item['kind']==='pass'){
        update_user_meta($uid,cm_mkey('pass'),max(time(),cm_pass_until($uid))+CM_PASS_DAYS*DAY_IN_SECONDS);
    }else{
        $b=$item['id'];
        // If the hold ran out and somebody else took the time, keep the payment on record for a manual refund.
        $state=cm_take_slot(cm_meta($b,'teacher'),cm_meta($b,'start'),$b)?'confirmed':'conflict';
        update_post_meta($b,'_cm_state',$state);
        update_post_meta($b,'_cm_paid',$mode);
    }
    if($item['teacher'])add_user_meta($item['teacher'],'_cm_sale',['amount'=>$item['amount'],'share'=>(int)round($item['amount']*CM_SHARE),'kind'=>$item['kind'],'label'=>$item['label'],'at'=>time(),'mode'=>$mode,'buyer'=>$uid]);
    return true;
}

function cm_stripe($session='',$body=[]){
    $args=['headers'=>['Authorization'=>'Bearer '.cm_stripe_key()],'timeout'=>15,'redirection'=>0];
    $url='https://api.stripe.com/v1/checkout/sessions';
    $r=$body?wp_remote_post($url,$args+['body'=>$body]):wp_remote_get($url.'/'.rawurlencode($session),$args);
    if(is_wp_error($r)||wp_remote_retrieve_response_code($r)!==200)return [];
    return json_decode(wp_remote_retrieve_body($r),true)?:[];
}
/* Confirm a Stripe Checkout Session by fetching it from Stripe, never from the notification body. */
function cm_fulfill($sid,$uid=0){
    if(!cm_stripe_key()||!is_string($sid)||!preg_match('/^cs_[a-zA-Z0-9_]+$/',$sid))return false;
    $order=get_option('cm_order_'.$sid);
    if(!is_array($order)||($uid&&(int)$order['uid']!==(int)$uid))return false;
    if(get_option('cm_paid_'.$sid))return true;
    $s=cm_stripe($sid);
    if(($s['id']??'')!==$sid||($s['payment_status']??'')!=='paid'||($s['mode']??'')!=='payment'||(int)($s['amount_total']??0)!==(int)$order['amount']
        ||($s['currency']??'')!=='usd'||(int)($s['client_reference_id']??0)!==(int)$order['uid'])return false;
    return cm_grant($sid,(int)$order['uid'],$order['item']);
}
add_action('rest_api_init',function(){
    register_rest_route('chalkmoth/v1','stripe',['methods'=>'POST','permission_callback'=>'__return_true','callback'=>function($request){
        $payload=$request->get_json_params();
        if(($payload['type']??'')!=='checkout.session.completed')return new WP_REST_Response(null,204);
        return new WP_REST_Response(null,cm_fulfill($payload['data']['object']['id']??'')?200:400);
    }]);
});

/* The checkout page. Runs on template_redirect; the theme shows the summary. */
function cm_checkout(){
    if(!is_page('checkout'))return;
    global $cm_error,$cm_item;
    $ref=cm_get('item');
    if(!is_user_logged_in()){wp_safe_redirect(add_query_arg('redirect_to',rawurlencode(add_query_arg('item',$ref,cm_url('checkout'))),cm_url('signup')));exit;}
    $uid=get_current_user_id();
    if(isset($_GET['session_id'])&&!cm_fulfill(cm_get('session_id'),$uid))$cm_error='Your payment is not confirmed yet. Refresh this page in a minute before paying again.';
    $cm_item=cm_item($ref,$uid);
    if(!$cm_item)return;
    $paid=($cm_item['kind']==='unit'&&in_array($cm_item['id'],cm_owned($uid),true))||($cm_item['kind']==='session'&&cm_meta($cm_item['id'],'state')!=='held');
    $cm_item['done']=$paid;
    if($cm_item['kind']==='session'&&!$paid&&!cm_booking_live($cm_item['id'])){$cm_item['expired']=true;return;}
    if($paid||$_SERVER['REQUEST_METHOD']!=='POST')return;
    if(!wp_verify_nonce(cm_post('_cm_nonce'),'cm_checkout')){$cm_error='This page expired. Check the details and pay again.';return;}
    $done=['unit'=>'bought','pass'=>'pass','session'=>'booked'][$cm_item['kind']];
    $back=['unit'=>get_permalink($cm_item['id']),'pass'=>cm_url('desk'),'session'=>cm_url('desk')][$cm_item['kind']];
    if(cm_demo()){
        cm_grant('demo_'.wp_generate_password(20,false),$uid,$cm_item);
        wp_safe_redirect(add_query_arg('done',$done,$back));exit;
    }
    if(!cm_stripe_key()){$cm_error='Payments are not set up on this site yet.';return;}
    $session=cm_stripe('',[
        'mode'=>'payment','customer_email'=>wp_get_current_user()->user_email,'client_reference_id'=>(string)$uid,
        'success_url'=>add_query_arg('item',$ref,cm_url('checkout')).'&session_id={CHECKOUT_SESSION_ID}','cancel_url'=>add_query_arg('item',$ref,cm_url('checkout')),
        'line_items[0][quantity]'=>1,'line_items[0][price_data][currency]'=>'usd','line_items[0][price_data][unit_amount]'=>$cm_item['amount'],
        'line_items[0][price_data][product_data][name]'=>mb_substr('Chalkmoth: '.$cm_item['label'],0,250),
        'metadata[item]'=>$ref,
    ]);
    if(!empty($session['id'])&&str_starts_with($session['url']??'','https://checkout.stripe.com/')){
        add_option('cm_order_'.$session['id'],['uid'=>$uid,'amount'=>$cm_item['amount'],'item'=>$cm_item],'',false);
        wp_redirect($session['url'],303);exit;
    }
    $cm_error='Checkout is not responding. Try again in a few minutes.';
}
add_action('template_redirect','cm_checkout');
