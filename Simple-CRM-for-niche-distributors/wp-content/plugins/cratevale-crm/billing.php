<?php
defined('ABSPATH') || exit;

function cv_stripe_enabled() {
    return defined('CV_STRIPE_SECRET') && defined('CV_STRIPE_WEBHOOK') && defined('CV_PRICE_TEAM') && defined('CV_PRICE_BUSINESS')
        && CV_STRIPE_SECRET && CV_STRIPE_WEBHOOK && CV_PRICE_TEAM && CV_PRICE_BUSINESS;
}
function cv_stripe($endpoint, $body=null, $key='') {
    $headers=['Authorization'=>'Bearer '.CV_STRIPE_SECRET];
    if ($key) $headers['Idempotency-Key']=$key;
    $response=wp_remote_request('https://api.stripe.com/v1/'.$endpoint,[
        'method'=>$body===null?'GET':'POST', 'headers'=>$headers,'body'=>$body,'timeout'=>15,'redirection'=>0,
    ]);
    if (is_wp_error($response) || wp_remote_retrieve_response_code($response)!==200) cv_fail('Unable to connect to Stripe. Try again later.');
    return json_decode(wp_remote_retrieve_body($response),true);
}
function cv_billing($wid) {
    if (cv_role()!=='Owner') cv_fail();
    cv_lock($wid);
    $plan=cv_value('plan');
    if (!isset(CV_PLANS[$plan])) cv_fail('Select a plan.');
    if (!cv_stripe_enabled()) {
        if (!cv_preview()) cv_fail('Billing is not connected. Contact the site administrator.');
        if (count(cv_team($wid))>CV_PLANS[$plan][2]) cv_fail('This plan is too small for your current team.');
        update_option('cv_subscription_'.$wid,['plan'=>$plan,'status'=>$plan==='starter'?'Free':'Preview'],false);
        cv_go('workspace',['tab'=>'billing','notice'=>'preview']);
    }
    $url=cv_url('workspace',['tab'=>'billing']);
    $customer=get_option('cv_customer_'.$wid);
    if (!$customer) {
        $record=cv_stripe('customers',['email'=>wp_get_current_user()->user_email,'metadata'=>['workspace'=>$wid]],'cv-'.md5(home_url()).'-'.$wid);
        $customer=$record['id'];
        update_option('cv_customer_'.$wid,$customer,false);
        update_option('cv_owner_'.$customer,$wid,false);
    }
    if ($plan==='starter' || cv_plan($wid)['status']==='Stripe') {
        $session=cv_stripe('billing_portal/sessions',['customer'=>$customer,'return_url'=>$url]);
    } else {
        $pending=get_option('cv_pending_'.$wid);
        if ($pending) {
            $previous=cv_stripe('checkout/sessions/'.rawurlencode($pending['id']));
            if ($previous['status']==='complete') cv_fail('A payment was received. Wait for subscription confirmation before trying again.');
            if ($previous['status']==='open' && $pending['plan']===$plan) $session=$previous;
            elseif ($previous['status']==='open') cv_stripe('checkout/sessions/'.rawurlencode($pending['id']).'/expire',[]);
        }
        if (!isset($session)) {
            $session=cv_stripe('checkout/sessions',[
                'mode'=>'subscription','customer'=>$customer,'line_items'=>[['price'=>$plan==='team'?CV_PRICE_TEAM:CV_PRICE_BUSINESS,'quantity'=>1]],
                'success_url'=>add_query_arg('notice','checkout',$url),'cancel_url'=>$url,
            ],'cv-checkout-'.$customer.'-'.$plan.'-'.($pending['id']??'first').'-'.floor(time()/900));
            update_option('cv_pending_'.$wid,['id'=>$session['id'],'plan'=>$plan],false);
        }
    }
    if (wp_parse_url($session['url'],PHP_URL_SCHEME)!=='https' || !in_array(wp_parse_url($session['url'],PHP_URL_HOST),['checkout.stripe.com','billing.stripe.com'],true)) cv_fail('Unexpected billing link.');
    wp_redirect($session['url'],303);
    exit;
}

// Re-read current subscriptions so a delayed delivery cannot restore an old plan.
function cv_webhook(WP_REST_Request $request) {
    if (!cv_stripe_enabled()) return new WP_REST_Response(null,404);
    $raw=$request->get_body();
    $signature=$request->get_header('stripe-signature');
    preg_match('/(?:^|,)t=(\d+)/',$signature,$time);
    preg_match_all('/(?:^|,)v1=([a-f0-9]+)/',$signature,$signatures);
    $valid=false;
    if (isset($time[1]) && abs(time()-$time[1])<=300) {
        $expected=hash_hmac('sha256',$time[1].'.'.$raw,CV_STRIPE_WEBHOOK);
        foreach ($signatures[1] as $sig) if (hash_equals($expected,$sig)) $valid=true;
    }
    if (!$valid) return new WP_REST_Response(null,400);
    $event=json_decode($raw,true);
    $customer=$event['data']['object']['customer']??'';
    $wid=(int)get_option('cv_owner_'.$customer);
    if (!$wid || !str_starts_with($event['type'],'customer.subscription.')) return ['received'=>true];
    try {
        cv_lock($wid);
        $subs=cv_stripe('subscriptions?customer='.rawurlencode($customer).'&status=all&limit=100');
        if (!isset($subs['data']) || !is_array($subs['data'])) cv_fail();
        $plan='starter';
        foreach ($subs['data'] as $sub) {
            if (!in_array($sub['status'],['active','trialing'],true)) continue;
            $price=$sub['items']['data'][0]['price']['id']??'';
            if ($price===CV_PRICE_BUSINESS) { $plan='business'; break; }
            if ($price===CV_PRICE_TEAM) $plan='team';
        }
        update_option('cv_subscription_'.$wid,['plan'=>$plan,'status'=>$plan==='starter'?'Free':'Stripe'],false);
        if ($plan!=='starter' || $event['type']==='customer.subscription.deleted') delete_option('cv_pending_'.$wid);
    } catch (RuntimeException $e) {
        return new WP_REST_Response(null,503);
    }
    return ['received'=>true];
}
add_action('rest_api_init',function(){
    register_rest_route('cratevale/v1','/stripe',['methods'=>'POST','callback'=>'cv_webhook','permission_callback'=>'__return_true']);
});
