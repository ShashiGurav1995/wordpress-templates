<?php
/**
 * Plugin Name: Floatgrove Core
 * Description: Private cash ledgers, workspace membership, invitations and subscription access.
 * Version: 1.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;
require_once __DIR__ . '/billing.php';

function fg_table() {
    global $wpdb;
    return $wpdb->prefix . 'fg_workspaces';
}
register_activation_hook(__FILE__, function () {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta('CREATE TABLE ' . fg_table() . " (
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

function fg_url($slug = '') {
    return $slug ? get_permalink(get_page_by_path($slug)) : home_url('/');
}
function fg_read($id) {
    global $wpdb;
    $row = $wpdb->get_row($wpdb->prepare('SELECT * FROM '.fg_table().' WHERE id=%d', $id));
    return $row ? ['id'=>(int)$row->id,'revision'=>(int)$row->revision] + json_decode($row->payload, true) : null;
}
// Compare revisions atomically so concurrent edits cannot silently overwrite another user's changes.
function fg_save(&$space) {
    global $wpdb;
    $data = $space;
    unset($data['id'], $data['revision']);
    $changed = $wpdb->update(fg_table(), [
        'payload'=>wp_json_encode($data), 'revision'=>$space['revision']+1,
    ], ['id'=>$space['id'], 'revision'=>$space['revision']]);
    if ($changed !== 1) return false;
    $space['revision']++;
    return true;
}
function fg_new_space($uid, $name) {
    global $wpdb;
    $data = ['name'=>$name,'opening'=>0,'threshold'=>0,'entries'=>[], 'members'=>[$uid=>'owner'],
        'plan'=>'free','customer'=>'','invites'=>[]];
    if (!$wpdb->insert(fg_table(), ['payload'=>wp_json_encode($data)])) return false;
    $id = $wpdb->insert_id;
    update_user_meta($uid, 'fg_space', $id);
    return fg_read($id);
}
function fg_current() {
    $uid = get_current_user_id();
    if (!$uid) return null;
    $space = fg_read(get_user_meta($uid, 'fg_space', true));
    return isset($space['members'][$uid]) ? $space : null;
}
function fg_public_state($space) {
    $uid = get_current_user_id();
    $space['role'] = $space['members'][$uid];
    $space['user'] = wp_get_current_user()->display_name;
    $space['configured'] = fg_configured();
    $space['subscribed'] = !empty($space['subscription']);
    unset($space['customer'], $space['subscription'], $space['invites']);
    $team = [];
    foreach ($space['members'] as $id=>$role) {
        $user = get_userdata($id);
        if ($user) $team[] = ['id'=>$id,'name'=>$user->display_name,'role'=>$role];
    }
    $space['members'] = $team;
    $space['entries'] = array_values($space['entries']);
    return $space;
}

function fg_invitation($invite) {
    $parts = explode('-', $invite, 2);
    if (count($parts) !== 2 || !ctype_digit($parts[0])) return null;
    $space = fg_read($parts[0]);
    $key = hash('sha256', $parts[1]);
    if (($space['invites'][$key]['until'] ?? 0) < time() || count($space['members']) >= fg_seats($space)) return null;
    return [$space, $key];
}
add_action('admin_post_nopriv_fg_auth', function () {
    check_admin_referer('fg_auth');
    $signup = !empty($_POST['signup']);
    $input = wp_unslash($_POST);
    $email = sanitize_email($input['email'] ?? '');
    $password = (string)($input['password'] ?? '');
    $invite = sanitize_text_field($input['invite'] ?? '');
    $fail = function ($error) use ($signup,$invite) {
        wp_safe_redirect(add_query_arg(['issue'=>$error,'invite'=>$invite],fg_url($signup?'signup':'login')));
        exit;
    };
    if (!is_email($email) || !$password) $fail('fields');
    if ($signup) {
        $name = sanitize_text_field($input['name'] ?? '');
        $company = sanitize_text_field($input['company'] ?? '');
        if (!$name || (!$invite && !$company) || strlen($password)<10 || strlen($password)>256) $fail('fields');
        if ($invite && !($join = fg_invitation($invite))) $fail('invite');
        $uid = wp_insert_user(['user_login'=>'fg_'.wp_generate_password(16,false),'user_pass'=>$password,
            'display_name'=>$name,'user_email'=>$email,'role'=>'subscriber']);
        if (is_wp_error($uid)) $fail('account');
        if ($invite) {
            [$space,$key] = $join;
            $space['members'][$uid] = $space['invites'][$key]['role'];
            unset($space['invites'][$key]);
            $ok = fg_save($space);
            if ($ok) update_user_meta($uid,'fg_space',$space['id']);
        } else $ok = fg_new_space($uid,$company);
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
    wp_safe_redirect(fg_url('dashboard'));
    exit;
});

function fg_error($message, $status=400) {
    return new WP_Error('floatgrove', $message, ['status'=>$status]);
}
function fg_cents($value, $min=0) {
    return is_int($value) && $value >= $min && $value <= 99999999999;
}
function fg_update(WP_REST_Request $request) {
    $space = fg_current();
    $role = $space['members'][get_current_user_id()] ?? '';
    $input = $request->get_json_params();
    $action = $input['action'] ?? '';
    $id = (string)($input['id'] ?? '');
    if (!$space || !in_array($role,['owner','editor'],true)) return fg_error('You have read-only access.',403);
    if (($input['revision'] ?? null) !== $space['revision']) return fg_error('Your workspace changed. Reload this page before editing.',409);
    if ($role !== 'owner' && !in_array($action,['save','delete'],true)) return fg_error('Owner access required.',403);
    $response = [];
    switch ($action) {
        case 'save':
            $title = sanitize_text_field($input['title'] ?? '');
            $date = $input['date'] ?? '';
            $parsed = is_string($date) ? DateTimeImmutable::createFromFormat('!Y-m-d',$date) : false;
            $kind = $input['kind'] ?? '';
            $status = $input['status'] ?? '';
            $amount = $input['amount'] ?? 0;
            if (!$title || !$parsed || $parsed->format('Y-m-d') !== $date || !fg_cents($amount,1)
                || !in_array($kind,['in','out'],true) || !in_array($status,['paid','pending'],true)
                || ($status === 'paid' && $date > current_time('Y-m-d'))) return fg_error('Check the amount and date. Future transactions must be pending.');
            if ($id && !isset($space['entries'][$id])) return fg_error('Transaction not found.');
            if (!$id) $id = wp_generate_uuid4();
            $space['entries'][$id] = compact('id','title','date','kind','status','amount');
            break;
        case 'delete':
            if (!isset($space['entries'][$id])) return fg_error('Transaction not found.');
            unset($space['entries'][$id]);
            break;
        case 'settings':
            $name = sanitize_text_field($input['name'] ?? '');
            if (!$name || !fg_cents($input['opening'] ?? null,-99999999999) || !fg_cents($input['threshold'] ?? null)) return fg_error('Check the workspace details.');
            $space['name'] = $name;
            $space['opening'] = $input['opening'];
            $space['threshold'] = $input['threshold'];
            break;
        case 'invite':
            if (!in_array($input['role'] ?? '',['editor','viewer'],true)) return fg_error('Invalid role.');
            $space['invites'] = array_filter($space['invites'],fn($item)=>$item['until'] > time());
            if (count($space['members']) + count($space['invites']) >= fg_seats($space)) return fg_error('All seats are assigned. Revoke unused invitations or change your plan.');
            $token = bin2hex(random_bytes(24));
            $space['invites'][hash('sha256',$token)] = ['role'=>$input['role'],'until'=>time()+DAY_IN_SECONDS];
            $response['link'] = add_query_arg('invite',$space['id'].'-'.$token,fg_url('signup'));
            break;
        case 'revoke':
            $space['invites'] = [];
            break;
        case 'member':
            if (!isset($space['members'][$id]) || $space['members'][$id]==='owner') return fg_error('Invalid member.');
            if (($input['role'] ?? '') === 'remove') unset($space['members'][$id]);
            elseif (in_array($input['role'] ?? '',['editor','viewer'],true)) $space['members'][$id] = $input['role'];
            else return fg_error('Invalid role.');
            break;
        case 'billing':
            return fg_checkout($space);
        default: return fg_error('Unknown action.');
    }
    if (!fg_save($space)) return fg_error('Could not save changes. Reload and try again.',409);
    return $response + ['state'=>fg_public_state($space)];
}
add_action('rest_api_init', function () {
    register_rest_route('floatgrove/v1','/workspace',[
        'methods'=>'POST','permission_callback'=>fn()=>is_user_logged_in(),'callback'=>'fg_update'
    ]);
    register_rest_route('floatgrove/v1','/stripe',[
        'methods'=>'POST','permission_callback'=>'fg_verify_stripe','callback'=>'fg_stripe_event'
    ]);
});
