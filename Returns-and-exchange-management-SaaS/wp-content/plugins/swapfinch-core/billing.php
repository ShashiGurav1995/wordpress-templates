<?php
defined('ABSPATH') || exit;
function swf_seats($space) {
    return $space['plan'] === 'growth' ? 15 : 3;
}
function swf_configured() {
    return defined('SWF_STRIPE_SECRET') && SWF_STRIPE_SECRET && defined('SWF_STRIPE_PRICE') && SWF_STRIPE_PRICE
        && defined('SWF_STRIPE_WEBHOOK') && SWF_STRIPE_WEBHOOK;
}
function swf_stripe($path, $body=null, $key='') {
    $args = ['timeout'=>15, 'headers'=>['Authorization'=>'Bearer '.SWF_STRIPE_SECRET]];
    if ($key) $args['headers']['Idempotency-Key'] = $key;
    if ($body !== null) {
        $args['method'] = 'POST';
        $args['body'] = $body;
    }
    $r = wp_remote_request('https://api.stripe.com/v1/'.$path,$args);
    if (is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200) return swf_error('Stripe is unavailable. Try again later.',502);
    return json_decode(wp_remote_retrieve_body($r), true);
}
function swf_checkout($space) {
    if (!swf_configured()) return swf_error('Billing is not configured.');
    $key = 'swf-'.md5(home_url()).'-'.$space['id'];
    if (!$space['customer']) {
        $customer = swf_stripe('customers',['email'=>wp_get_current_user()->user_email],$key);
        if (is_wp_error($customer)) return $customer;
        $space['customer'] = $customer['id'];
        if (!swf_save($space)) return swf_error('Reload and try again.',409);
    }
    $url = swf_url('dashboard').'#billing';
    if (!empty($space['subscription'])) {
        $session = swf_stripe('billing_portal/sessions',['customer'=>$space['customer'],'return_url'=>$url]);
    } else {
        $session = swf_stripe('checkout/sessions',[
            'customer'=>$space['customer'],'mode'=>'subscription','success_url'=>$url,'cancel_url'=>$url,
            'line_items[0][quantity]'=>1,'line_items[0][price]'=>SWF_STRIPE_PRICE,
            'subscription_data[metadata][workspace]'=>$space['id']
        ], $key.'-checkout-'.floor(time()/3600));
    }
    return is_wp_error($session) ? $session : ['url'=>$session['url']];
}
function swf_verify_stripe($req) {
    if (!swf_configured()) return false;
    $parts = explode(',',(string)$req->get_header('stripe-signature'));
    $t = 0;
    foreach ($parts as $part) if (str_starts_with($part,'t=')) $t = (int)substr($part,2);
    if (abs(time()-$t)>300) return false;
    $signature = hash_hmac('sha256', $t.'.'.$req->get_body(), SWF_STRIPE_WEBHOOK);
    foreach ($parts as $part) if (hash_equals('v1='.$signature,trim($part))) return true;
    return false;
}
function swf_stripe_event($req) {
    $event = $req->get_json_params();
    if (!in_array($event['type'],['customer.subscription.created','customer.subscription.updated','customer.subscription.deleted'],true)) return ['ignored'=>true];
    $sub = $event['data']['object'];
    $space = swf_read((int)($sub['metadata']['workspace'] ?? 0));
    if (!$space || !$space['customer'] || $space['customer'] !== $sub['customer']) return ['ignored'=>true];
    // Fetch current status so a late event cannot reactivate a cancelled subscription.
    $latest = swf_stripe('subscriptions/'.rawurlencode($sub['id']));
    if (is_wp_error($latest)) return $latest;
    if (!empty($space['subscription']) && $space['subscription'] !== $sub['id']) return ['ignored'=>true];
    $active = in_array($latest['status'],['active','trialing'],true) && $latest['items']['data'][0]['price']['id'] === SWF_STRIPE_PRICE;
    $space['plan'] = $active ? 'growth' : 'free';
    $space['subscription'] = in_array($latest['status'],['canceled','incomplete_expired'],true) ? '' : $sub['id'];
    return swf_save($space) ? ['ok'=>true] : swf_error('Retry',409);
}
