<?php
/**
 * Plugin Name: Branchlume Operations
 * Description: Location checklists, workspace permissions, alerts and subscriptions for the Branchlume theme.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

const BL_PLANS = [
    'starter' => ['Starter', 0, 3],
    'team' => ['Team', 39, 10],
    'business' => ['Business', 99, 30],
];

function bl_install() {
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$wpdb->prefix}bl_checks (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint unsigned NOT NULL,
        location bigint unsigned NOT NULL,
        title varchar(160) NOT NULL,
        due date NOT NULL,
        state varchar(25) NOT NULL,
        items text NOT NULL,
        notes text NOT NULL,
        updated_by bigint unsigned NOT NULL,
        modified datetime NOT NULL,
        revision int unsigned NOT NULL DEFAULT 1,
        PRIMARY KEY  (id),
        KEY location_due (workspace,location,due)
    ) $charset;");
    dbDelta("CREATE TABLE {$wpdb->prefix}bl_alerts (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint unsigned NOT NULL,
        recipient bigint unsigned NOT NULL,
        message varchar(500) NOT NULL,
        created datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY inbox (workspace,recipient,id)
    ) $charset;");
    foreach (['demo'=>'Interactive dashboard demo', 'pricing'=>'Franchise software pricing', 'compare'=>'Franchise operations software vs spreadsheets', 'checklists'=>'Franchise operations checklists', 'signup'=>'Sign up', 'login'=>'Log in', 'workspace'=>'Workspace'] as $slug=>$title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(['post_title'=>$title, 'post_name'=>$slug, 'post_type'=>'page', 'post_status'=>'publish']);
        }
    }
}
register_activation_hook(__FILE__, 'bl_install');

function bl_url($page='', $query=[]) {
    $post = $page ? get_page_by_path($page) : null;
    return add_query_arg($query, $post ? get_permalink($post) : home_url('/'));
}
function bl_workspace() {
    return (int)get_user_meta(get_current_user_id(), '_bl_workspace', true);
}
function bl_role($id=0) {
    return get_user_meta($id ?: get_current_user_id(), '_bl_role', true);
}
function bl_team($wid) {
    return get_users(['meta_key'=>'_bl_workspace', 'meta_value'=>$wid, 'fields'=>['ID','display_name','user_email']]);
}
function bl_org($wid) {
    return get_option('bl_org_'.$wid, []);
}
function bl_plan($wid) {
    $free=['plan'=>'starter','status'=>'Free'];
    $plan=get_option('bl_subscription_'.$wid, $free);
    return $plan['status']==='Preview' && bl_stripe_enabled() ? $free : $plan;
}
function bl_locations($wid) {
    $all=bl_org($wid)['locations']??[];
    if (bl_role()==='Location lead') {
        $id=(int)get_user_meta(get_current_user_id(),'_bl_location',true);
        return array_intersect_key($all,[$id=>1]);
    }
    return $all;
}
function bl_checks($wid,$id=0) {
    global $wpdb;
    $sql=$wpdb->prepare("SELECT * FROM {$wpdb->prefix}bl_checks WHERE workspace=%d",$wid);
    if (bl_role()==='Location lead') {
        $sql.=$wpdb->prepare(' AND location=%d',get_user_meta(get_current_user_id(),'_bl_location',true));
    }
    if ($id) return $wpdb->get_row($sql.$wpdb->prepare(' AND id=%d',$id));
    return $wpdb->get_results($sql.' ORDER BY due, id DESC');
}
function bl_notify($wid, $text, $location) {
    global $wpdb;
    foreach (bl_team($wid) as $user) {
        if (bl_role($user->ID)==='Location lead' && get_user_meta($user->ID,'_bl_location',true)!=(string)$location) continue;
        $wpdb->insert($wpdb->prefix.'bl_alerts', ['workspace'=>$wid,'recipient'=>$user->ID,'message'=>$text,'created'=>current_time('mysql')]);
    }
}
function bl_alerts($wid) {
    global $wpdb;
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}bl_alerts WHERE workspace=%d AND recipient=%d ORDER BY id DESC LIMIT 50", $wid, get_current_user_id()));
}
function bl_value($key,$source=null) {
    $raw = ($source ?? $_POST)[$key] ?? '';
    return is_string($raw) ? sanitize_text_field(wp_unslash($raw)) : '';
}
function bl_go($page, $params=[]) {
    wp_safe_redirect(bl_url($page,$params),303);
    exit;
}
function bl_fail($message='You do not have permission for that action.') {
    throw new RuntimeException($message);
}
function bl_form($action) {
    echo '<input type="hidden" name="bl_action" value="'.esc_attr($action).'">';
    wp_nonce_field('bl_'.$action, '_bl_nonce', false);
}
function bl_invite($key) {
    if (!preg_match('/^[a-zA-Z0-9]{40}$/D',$key)) return false;
    return get_transient('bl_invite_'.$key);
}
require __DIR__.'/billing.php';
require __DIR__.'/actions.php';
