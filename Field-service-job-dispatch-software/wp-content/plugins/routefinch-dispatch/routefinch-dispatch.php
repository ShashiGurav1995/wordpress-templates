<?php
/**
 * Plugin Name: Routefinch Dispatch
 * Description: Workspace membership, booking, dispatch and subscriptions for the Routefinch theme.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

const RF_STATES = ['Booked', 'Assigned', 'En route', 'On site', 'Completed'];
const RF_PLANS = [
    'starter' => ['Starter', 0, 2],
    'team' => ['Team', 29, 10],
    'business' => ['Business', 79, 30],
];

function rf_install() {
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$wpdb->prefix}rf_jobs (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint unsigned NOT NULL,
        service varchar(160) NOT NULL,
        customer varchar(160) NOT NULL,
        contact varchar(160) NOT NULL,
        address varchar(250) NOT NULL,
        scheduled datetime NOT NULL,
        technician bigint unsigned NOT NULL DEFAULT 0,
        state varchar(20) NOT NULL,
        notes text NOT NULL,
        revision int unsigned NOT NULL DEFAULT 1,
        PRIMARY KEY  (id),
        KEY schedule (workspace,scheduled),
        KEY assigned (workspace,technician)
    ) $charset;");
    dbDelta("CREATE TABLE {$wpdb->prefix}rf_alerts (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint unsigned NOT NULL,
        recipient bigint unsigned NOT NULL,
        message varchar(500) NOT NULL,
        created datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY inbox (workspace,recipient,id)
    ) $charset;");
    foreach (['booking'=>'Field service booking', 'pricing'=>'Dispatch software pricing', 'compare'=>'Dispatch software vs spreadsheets', 'signup'=>'Sign up', 'login'=>'Log in', 'workspace'=>'Workspace', 'request-service'=>'Request service'] as $slug=>$title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(['post_title'=>$title, 'post_name'=>$slug, 'post_type'=>'page', 'post_status'=>'publish']);
        }
    }
}
register_activation_hook(__FILE__, 'rf_install');

function rf_url($page='', $query=[]) {
    $post = $page ? get_page_by_path($page) : null;
    return add_query_arg($query, $post ? get_permalink($post) : home_url('/'));
}
function rf_workspace() {
    return (int)get_user_meta(get_current_user_id(), '_rf_workspace', true);
}
function rf_role($id=0) {
    return get_user_meta($id ?: get_current_user_id(), '_rf_role', true);
}
function rf_team($wid) {
    return get_users(['meta_key'=>'_rf_workspace', 'meta_value'=>$wid, 'fields'=>['ID','display_name','user_email']]);
}
function rf_org($wid) {
    return get_option('rf_org_'.$wid, []);
}
function rf_plan($wid) {
    $free=['plan'=>'starter','status'=>'Free'];
    $plan=get_option('rf_subscription_'.$wid, $free);
    return $plan['status']==='Preview' && rf_stripe_enabled() ? $free : $plan;
}
function rf_jobs($wid, $single=0) {
    global $wpdb;
    $sql = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}rf_jobs WHERE workspace=%d", $wid);
    if (rf_role()==='Technician') {
        $sql .= $wpdb->prepare(' AND technician=%d', get_current_user_id());
    }
    if ($single) return $wpdb->get_row($sql.$wpdb->prepare(' AND id=%d', $single));
    return $wpdb->get_results($sql.' ORDER BY scheduled, id');
}
function rf_notify($wid, $text, $tech=0) {
    global $wpdb;
    foreach (rf_team($wid) as $user) {
        if (rf_role($user->ID)==='Technician' && $user->ID!=$tech) continue;
        $wpdb->insert($wpdb->prefix.'rf_alerts', ['workspace'=>$wid,'recipient'=>$user->ID,'message'=>$text,'created'=>current_time('mysql')]);
    }
}
function rf_alerts($wid) {
    global $wpdb;
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}rf_alerts WHERE workspace=%d AND recipient=%d ORDER BY id DESC LIMIT 50", $wid, get_current_user_id()));
}
function rf_value($key,$source=null) {
    $raw = ($source ?? $_POST)[$key] ?? '';
    return is_string($raw) ? sanitize_text_field(wp_unslash($raw)) : '';
}
function rf_go($page, $params=[]) {
    wp_safe_redirect(rf_url($page,$params),303);
    exit;
}
function rf_fail($message='You do not have permission for that action.') {
    throw new RuntimeException($message);
}
function rf_form($action) {
    echo '<input type="hidden" name="rf_action" value="'.esc_attr($action).'">';
    wp_nonce_field('rf_'.$action, '_rf_nonce', false);
}
function rf_invite($key) {
    if (!preg_match('/^[a-zA-Z0-9]{40}$/D',$key)) return false;
    return get_transient('rf_invite_'.$key);
}
require __DIR__.'/billing.php';
require __DIR__.'/actions.php';
