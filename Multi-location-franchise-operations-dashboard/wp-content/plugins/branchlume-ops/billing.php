<?php
defined('ABSPATH') || exit;

function bl_stripe_enabled() {
    return defined('BL_STRIPE_SECRET') && defined('BL_STRIPE_WEBHOOK') && defined('BL_PRICE_TEAM') && defined('BL_PRICE_BUSINESS')
        && BL_STRIPE_SECRET && BL_STRIPE_WEBHOOK && BL_PRICE_TEAM && BL_PRICE_BUSINESS;
}
function bl_stripe($endpoint, $body=null, $key='') {
    $headers=['Authorization'=>'Bearer '.BL_STRIPE_SECRET];
    if ($key) $headers['Idempotency-Key']=$key;
    $response=wp_remote_request('https://api.stripe.com/v1/'.$endpoint,[
        'method'=>$body===null?'GET':'POST', 'headers'=>$headers,'body'=>$body,'timeout'=>15,'redirection'=>0,
    ]);
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response)!==200) bl_fail('Unable to connect to Stripe. Try again later.');
    return json_decode(wp_remote_retrieve_body($response),true);
}
function bl_billing($wid) {
    if (bl_role()!=='Owner') bl_fail();
    bl_lock($wid);
    $plan=bl_value('plan');
    if (!isset(BL_PLANS[$plan])) bl_fail('Select a plan.');
    if (!bl_stripe_enabled()) {
        if (count(bl_team($wid))>BL_PLANS[$plan][2]) bl_fail('This plan is too small for your current team.');
        update_option('bl_subscription_'.$wid,['plan'=>$plan,'status'=>$plan==='starter'?'Free':'Preview'],false);
        bl_go('workspace',['tab'=>'billing','notice'=>'preview']);
    }
    $url=bl_url('workspace',['tab'=>'billing']);
    $customer=get_option('bl_customer_'.$wid);
    if (!$customer) {
        $record=bl_stripe('customers',['email'=>wp_get_current_user()->user_email,'metadata'=>['workspace'=>$wid]],'rf-'.md5(home_url()).'-'.$wid);
        $customer=$record['id'];
        update_option('bl_customer_'.$wid,$customer,false);
        update_option('bl_owner_'.$customer,$wid,false);
    }
    if ($plan==='starter' || bl_plan($wid)['status']==='Stripe') {
        $session=bl_stripe('billing_portal/sessions',['customer'=>$customer,'return_url'=>$url]);
    } else {
        $session=bl_stripe('checkout/sessions',[
            'mode'=>'subscription','customer'=>$customer,'line_items'=>[['price'=>$plan==='team'?BL_PRICE_TEAM:BL_PRICE_BUSINESS,'quantity'=>1]],
            'success_url'=>add_query_arg('notice','checkout',$url),'cancel_url'=>$url,
        ],'rf-checkout-'.$customer.'-'.$plan.'-'.floor(time()/900));
    }
    if (!in_array(wp_parse_url($session['url'],PHP_URL_HOST),['checkout.stripe.com','billing.stripe.com'],true)) bl_fail('Unexpected billing link.');
    wp_redirect($session['url'],303);
    exit;
}

// Re-read current subscriptions so a delayed delivery cannot restore an old plan.
function bl_webhook(WP_REST_Request $request) {
    if (!bl_stripe_enabled()) return new WP_REST_Response(null,404);
    $raw=$request->get_body();
    $signature=$request->get_header('stripe-signature');
    preg_match('/(?:^|,)t=(\d+)/',$signature,$time);
    preg_match_all('/(?:^|,)v1=([a-f0-9]+)/',$signature,$signatures);
    $valid=false;
    if (isset($time[1]) && abs(time()-$time[1])<=300) {
        $expected=hash_hmac('sha256',$time[1].'.'.$raw,BL_STRIPE_WEBHOOK);
        foreach ($signatures[1] as $sig) if (hash_equals($expected,$sig)) $valid=true;
    }
    if (!$valid) return new WP_REST_Response(null,400);
    $event=json_decode($raw,true);
    $customer=$event['data']['object']['customer']??'';
    $wid=(int)get_option('bl_owner_'.$customer);
    if (!$wid || !str_starts_with($event['type'],'customer.subscription.')) return ['received'=>true];
    try {
        bl_lock($wid);
        $subs=bl_stripe('subscriptions?customer='.rawurlencode($customer).'&status=all&limit=100');
        $plan='starter';
        foreach ($subs['data'] as $sub) {
            if (!in_array($sub['status'],['active','trialing'],true)) continue;
            $price=$sub['items']['data'][0]['price']['id']??'';
            if ($price===BL_PRICE_BUSINESS) { $plan='business'; break; }
            if ($price===BL_PRICE_TEAM) $plan='team';
        }
        update_option('bl_subscription_'.$wid,['plan'=>$plan,'status'=>$plan==='starter'?'Free':'Stripe'],false);
    } catch (RuntimeException $e) {
        return new WP_REST_Response(null,503);
    }
    return ['received'=>true];
}
add_action('rest_api_init',function(){
    register_rest_route('branchlume/v1','/stripe',['methods'=>'POST','callback'=>'bl_webhook','permission_callback'=>'__return_true']);
});
