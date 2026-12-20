<?php
/**
 * Plugin Name: Swapfinch Core
 * Description: Returns and exchanges, workspace membership, invitations and subscription access.
 * Version: 1.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;
require_once __DIR__ . '/billing.php';

function swf_table() {
    global $wpdb;
    return $wpdb->prefix . 'swf_workspaces';
}
register_activation_hook(__FILE__, function () {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta('CREATE TABLE ' . swf_table() . " (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        revision bigint unsigned NOT NULL DEFAULT 1,
        payload longtext NOT NULL,
        PRIMARY KEY  (id)
    ) " . $wpdb->get_charset_collate() . ';');
    foreach (['dashboard','demo','pricing','compare','signup','login'] as $page) {
        if (!get_page_by_path($page)) wp_insert_post([
            'post_type'=>'page', 'post_status'=>'publish', 'post_title'=>ucfirst($page), 'post_name'=>$page,
        ]);
    }
});

function swf_url($slug = '') {
    return $slug ? get_permalink(get_page_by_path($slug)) : home_url('/');
}
function swf_read($id) {
    global $wpdb;
    $row = $wpdb->get_row($wpdb->prepare('SELECT * FROM '.swf_table().' WHERE id=%d', $id));
    return $row ? ['id'=>(int)$row->id,'revision'=>(int)$row->revision] + json_decode($row->payload, true) : null;
}
// Compare revisions atomically so concurrent edits cannot silently overwrite another user's changes.
function swf_save(&$space) {
    global $wpdb;
    $data = $space;
    unset($data['id'], $data['revision']);
    $changed = $wpdb->update(swf_table(), [
        'payload'=>wp_json_encode($data), 'revision'=>$space['revision']+1,
    ], ['id'=>$space['id'], 'revision'=>$space['revision']]);
    if ($changed !== 1) return false;
    $space['revision']++;
    return true;
}
function swf_new_space($uid, $name) {
    global $wpdb;
    $data = ['name'=>$name,'next'=>1001,'hours'=>48,'requests'=>[], 'members'=>[$uid=>'owner'],
        'plan'=>'free','customer'=>'','invites'=>[]];
    if (!$wpdb->insert(swf_table(), ['payload'=>wp_json_encode($data)])) return false;
    $id = $wpdb->insert_id;
    update_user_meta($uid, 'swf_space', $id);
    return swf_read($id);
}
function swf_current() {
    $uid = get_current_user_id();
    if (!$uid) return null;
    $space = swf_read(get_user_meta($uid, 'swf_space', true));
    return isset($space['members'][$uid]) ? $space : null;
}
function swf_public_state($space) {
    $uid = get_current_user_id();
    $space['role'] = $space['members'][$uid];
    $space['user'] = wp_get_current_user()->display_name;
    $space['configured'] = swf_configured();
    $space['subscribed'] = !empty($space['subscription']);
    $space['pendingInvites']=count(array_filter($space['invites'],fn($item)=>$item['until']>time()));
    unset($space['customer'], $space['subscription'], $space['invites']);
    $team = [];
    foreach ($space['members'] as $id=>$role) {
        $user = get_userdata($id);
        if ($user) $team[] = ['id'=>$id,'name'=>$user->display_name,'role'=>$role];
    }
    $space['members'] = $team;
    $space['requests'] = array_values($space['requests']);
    return $space;
}

function swf_invitation($invite) {
    $parts = explode('-', $invite, 2);
    if (count($parts) !== 2 || !ctype_digit($parts[0])) return null;
    $space = swf_read($parts[0]);
    $key = hash('sha256', $parts[1]);
    if (($space['invites'][$key]['until'] ?? 0) < time() || count($space['members']) >= swf_seats($space)) return null;
    return [$space, $key];
}
add_action('admin_post_nopriv_swf_auth', function () {
    check_admin_referer('swf_auth');
    $signup = !empty($_POST['signup']);
    $input = wp_unslash($_POST);
    $email = sanitize_email($input['email'] ?? '');
    $password = (string)($input['password'] ?? '');
    $invite = sanitize_text_field($input['invite'] ?? '');
    $fail = function ($error) use ($signup,$invite) {
        wp_safe_redirect(add_query_arg(['issue'=>$error,'invite'=>$invite],swf_url($signup?'signup':'login')));
        exit;
    };
    if (!is_email($email) || !$password) $fail('fields');
    if ($signup) {
        $name = sanitize_text_field($input['name'] ?? '');
        $company = sanitize_text_field($input['company'] ?? '');
        if (!$name || (!$invite && !$company) || strlen($password)<10 || strlen($password)>256) $fail('fields');
        if ($invite && !($join = swf_invitation($invite))) $fail('invite');
        $uid = wp_insert_user(['user_login'=>'swf_'.wp_generate_password(16,false),'user_pass'=>$password,
            'display_name'=>$name,'user_email'=>$email,'role'=>'subscriber']);
        if (is_wp_error($uid)) $fail('account');
        if ($invite) {
            [$space,$key] = $join;
            $space['members'][$uid] = $space['invites'][$key]['role'];
            unset($space['invites'][$key]);
            $ok = swf_save($space);
            if ($ok) update_user_meta($uid,'swf_space',$space['id']);
        } else $ok = swf_new_space($uid,$company);
        if (!$ok) {
            require_once ABSPATH.'wp-admin/includes/user.php';
            wp_delete_user($uid);
            $fail('retry');
        }
        wp_set_auth_cookie($uid, false, is_ssl());
    } else {
        $user = wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>!empty($input['remember'])], is_ssl());
        if (is_wp_error($user)) $fail('login');
    }
    wp_safe_redirect(swf_url('dashboard'));
    exit;
});

function swf_error($message, $status=400) {
    return new WP_Error('swapfinch', $message, ['status'=>$status]);
}
function swf_cents($value, $min=0) {
    return is_int($value) && $value >= $min && $value <= 99999999999;
}
function swf_update(WP_REST_Request $request) {
    $space = swf_current();
    $role = $space['members'][get_current_user_id()] ?? '';
    $input = $request->get_json_params();
    $action = $input['action'] ?? '';
    $id = (string)($input['id'] ?? '');
    if (!$space || !in_array($role,['owner','agent'],true)) return swf_error('You have read-only access.',403);
    if (($input['revision'] ?? null) !== $space['revision']) return swf_error('Your workspace changed. Reload this page before editing.',409);
    if ($role !== 'owner' && !in_array($action,['save','delete'],true)) return swf_error('Owner access required.',403);
    $response = [];
    switch ($action) {
        case 'save':
            if ($id !== '' && !isset($space['requests'][$id])) return swf_error('Request not found.',404);
            $prior = $space['requests'][$id] ?? [];
            $item = [];
            foreach (['order','customerName','product','replacement','reason','channel','type','status','notes'] as $field) {
                $value = $input[$field] ?? '';
                if (!is_string($value) || strlen($value)>($field==='notes'?2000:240)) return swf_error('Check your request details.');
                $item[$field] = $field==='notes' ? sanitize_textarea_field($value) : sanitize_text_field($value);
            }
            $item['email'] = sanitize_email($input['email'] ?? '');
            $item['amount'] = $input['amount'] ?? null;
            if (!$item['order'] || !$item['product'] || !$item['customerName'] || !$item['reason'] ||
                !swf_cents($item['amount']) || !is_email($item['email']) ||
                !in_array($item['type'],['Refund','Exchange'],true) ||
                ($item['type']==='Exchange' && !$item['replacement']) ||
                !in_array($item['channel'],['Shopify','WooCommerce','Amazon','Etsy','eBay','Other'],true)) {
                return swf_error('Complete the order, customer and product details. Exchanges need a replacement item.');
            }
            $allowed = [
                'New'=>['New','Approved','Declined'],
                'Approved'=>['Approved','Received','Declined'],
                'Received'=>['Received','Completed'],
                'Declined'=>['Declined','New'],
                'Completed'=>['Completed']
            ];
            $old = $prior['status'] ?? 'New';
            if ((!$prior && $item['status']!=='New') || !in_array($item['status'],$allowed[$old],true)) return swf_error('Invalid status change.');
            if ($item['type']==='Refund') $item['replacement']='';
            if (!$prior) $id = (string)$space['next']++;
            $stamp = time();
            $item['id']=$id;
            $item['created']=$prior['created'] ?? $stamp;
            $item['changed']=$prior && $old===$item['status'] ? $prior['changed'] : $stamp;
            $item['history']=$prior['history'] ?? [];
            if (!$prior || $old!==$item['status']) $item['history'][]=['by'=>wp_get_current_user()->display_name, 'at'=>$stamp,'status'=>$item['status']];
            $space['requests'][$id]=$item;
            break;
        case 'delete':
            if (!isset($space['requests'][$id])) return swf_error('Request not found.',404);
            unset($space['requests'][$id]);
            break;
        case 'settings':
            $name = sanitize_text_field($input['name'] ?? '');
            if (!$name || !in_array($input['hours'] ?? null,[12,24,48,72,168],true)) return swf_error('Check workspace settings.');
            $space['name']=$name;
            $space['hours']=$input['hours'];
            break;
        case 'invite':
            if (!in_array($input['role'] ?? '',['agent','viewer'],true)) return swf_error('Invalid role.');
            $space['invites'] = array_filter($space['invites'],fn($item)=>$item['until'] > time());
            if (count($space['members']) + count($space['invites']) >= swf_seats($space)) return swf_error('All seats are assigned. Revoke unused invitations or change your plan.');
            $token = bin2hex(random_bytes(24));
            $space['invites'][hash('sha256',$token)] = ['role'=>$input['role'],'until'=>time()+DAY_IN_SECONDS];
            $response['link'] = add_query_arg('invite',$space['id'].'-'.$token,swf_url('signup'));
            break;
        case 'revoke':
            $space['invites'] = [];
            break;
        case 'member':
            if (!isset($space['members'][$id]) || $space['members'][$id]==='owner') return swf_error('Invalid member.');
            if (($input['role'] ?? '') === 'remove') unset($space['members'][$id]);
            elseif (in_array($input['role'] ?? '',['agent','viewer'],true)) $space['members'][$id] = $input['role'];
            else return swf_error('Invalid role.');
            break;
        case 'billing':
            return swf_checkout($space);
        default: return swf_error('Unknown action.');
    }
    if (!swf_save($space)) return swf_error('Could not save changes. Reload and try again.',409);
    return $response + ['state'=>swf_public_state($space)];
}
add_action('rest_api_init', function () {
    register_rest_route('swapfinch/v1','/workspace',[
        'methods'=>'POST','permission_callback'=>fn()=>is_user_logged_in(),'callback'=>'swf_update'
    ]);
    register_rest_route('swapfinch/v1','/stripe',[
        'methods'=>'POST','permission_callback'=>'swf_verify_stripe','callback'=>'swf_stripe_event'
    ]);
});
