<?php
/**
 * Plugin Name: Cratevale CRM
 * Description: Distributor workspaces, customer sales, reminders and subscriptions for Cratevale.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

const CV_PLANS = [
    'starter' => ['Starter', 0, 2],
    'team' => ['Team', 29, 10],
    'business' => ['Business', 79, 30],
];
const CV_STAGES = ['Inquiry', 'Quoted', 'Ordered', 'Delivered', 'Lost'];
const CV_ROLES = ['Sales rep', 'Viewer'];

register_activation_hook(__FILE__, function() {
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$wpdb->prefix}cv_sales (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint unsigned NOT NULL,
        customer varchar(130) NOT NULL,
        contact varchar(150) NOT NULL,
        item varchar(200) NOT NULL,
        amount decimal(12,2) NOT NULL,
        stage varchar(20) NOT NULL,
        followup date DEFAULT NULL,
        notes text NOT NULL,
        updated datetime NOT NULL,
        revision int unsigned NOT NULL DEFAULT 1,
        PRIMARY KEY  (id),
        KEY due (workspace, followup),
        KEY recent (workspace, updated)
    ) $charset;");
    foreach (['pricing'=>'Distributor CRM pricing', 'compare'=>'Distributor CRM vs spreadsheets',
        'industries'=>'Industries', 'signup'=>'Sign up', 'login'=>'Log in', 'workspace'=>'Workspace', 'join'=>'Join a team'] as $slug=>$title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(['post_title'=>$title,'post_name'=>$slug,'post_type'=>'page','post_status'=>'publish']);
        }
    }
});
function cv_url($slug='', $query=[]) {
    $page=$slug ? get_page_by_path($slug) : null;
    return add_query_arg($query, $page ? get_permalink($page) : home_url('/'));
}
function cv_go($slug, $query=[]) {
    wp_safe_redirect(cv_url($slug,$query),303);
    exit;
}
function cv_wid($id=0) {
    return (int)get_user_meta($id ?: get_current_user_id(),'_cv_workspace',true);
}
function cv_role($id=0) {
    return get_user_meta($id ?: get_current_user_id(),'_cv_role',true);
}
function cv_team($wid) {
    return get_users(['meta_key'=>'_cv_workspace','meta_value'=>$wid,'fields'=>['ID','display_name','user_email']]);
}
function cv_plan($wid) {
    $free=['plan'=>'starter','status'=>'Free'];
    $plan=get_option('cv_subscription_'.$wid,$free);
    if ($plan['status']==='Preview' && !cv_preview()) return $free;
    return $plan;
}
function cv_sales($wid, $id=0) {
    global $wpdb;
    $sql=$wpdb->prepare("SELECT * FROM {$wpdb->prefix}cv_sales WHERE workspace=%d",$wid);
    if ($id) return $wpdb->get_row($sql.$wpdb->prepare(' AND id=%d',$id));
    return $wpdb->get_results($sql.' ORDER BY updated DESC, id DESC');
}
function cv_preview() {
    return wp_get_environment_type()==='local' && !cv_stripe_enabled();
}
function cv_fail($message='You do not have permission for this action.') {
    throw new RuntimeException($message);
}
function cv_lock($wid) {
    global $wpdb;
    $key='cv_'.md5(DB_NAME.$wpdb->prefix.$wid);
    if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)',$key))) cv_fail('Please retry in a moment.');
    register_shutdown_function(function() use ($wpdb,$key) {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$key));
    });
}
function cv_value($key, $source=null) {
    $value=($source ?? $_POST)[$key] ?? '';
    return is_string($value) ? sanitize_text_field(wp_unslash($value)) : '';
}
function cv_query($key) { return cv_value($key,$_GET); }

require __DIR__.'/billing.php';
require __DIR__.'/actions.php';
