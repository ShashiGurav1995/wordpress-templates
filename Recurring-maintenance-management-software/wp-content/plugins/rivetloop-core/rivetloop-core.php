<?php
/**
 * Plugin Name: Rivetloop Core
 * Description: Workspaces, recurring jobs, team access and subscription plans for Rivetloop.
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

function rl_install() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$wpdb->prefix}rl_jobs (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        org bigint unsigned NOT NULL,
        title varchar(180) NOT NULL,
        location varchar(180) NOT NULL,
        notes text NOT NULL,
        assignee bigint unsigned NOT NULL,
        cadence varchar(20) NOT NULL,
        due date NOT NULL,
        anchor tinyint unsigned NOT NULL,
        PRIMARY KEY  (id),
        KEY schedule (org,due)
    ) $charset;");
    dbDelta("CREATE TABLE {$wpdb->prefix}rl_history (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        org bigint unsigned NOT NULL,
        job bigint unsigned NOT NULL,
        title varchar(180) NOT NULL,
        actor varchar(250) NOT NULL,
        due date NOT NULL,
        finished datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY recent (org,finished)
    ) $charset;");
    foreach ([
        'pricing'=>'Pricing', 'compare'=>'Rivetloop vs spreadsheets', 'product-tour'=>'Product tour',
        'login'=>'Log in', 'signup'=>'Sign up', 'workspace'=>'Workspace', 'industries'=>'Industries',
    ] as $slug=>$label) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$label,'post_name'=>$slug]);
        }
    }
}
register_activation_hook(__FILE__, 'rl_install');

function rl_url($slug='', $args=[]) {
    $page = $slug ? get_page_by_path($slug) : null;
    return add_query_arg($args, $page ? get_permalink($page) : home_url('/'));
}
function rl_app($tab='dashboard', $args=[]) {
    return rl_url('workspace', ['tab'=>$tab]+$args);
}
function rl_org() {
    return (int)get_user_meta(get_current_user_id(), 'rl_org', true);
}
function rl_role() {
    return get_user_meta(get_current_user_id(), 'rl_role', true);
}
function rl_owner() {
    return rl_org() && rl_org() === get_current_user_id() && rl_role()==='owner';
}
function rl_manager() {
    return rl_owner() || (rl_org() && rl_role()==='manager');
}
function rl_members() {
    return get_users(['meta_key'=>'rl_org','meta_value'=>rl_org(),'orderby'=>'display_name']);
}
function rl_start($uid, $name) {
    update_user_meta($uid, 'rl_name', $name);
    update_user_meta($uid, 'rl_org', $uid);
    update_user_meta($uid, 'rl_role', 'owner');
}
function rl_cadences() {
    return ['daily'=>'Daily', 'weekly'=>'Weekly', 'fortnightly'=>'Every 2 weeks', 'monthly'=>'Monthly', 'quarterly'=>'Quarterly', 'yearly'=>'Yearly'];
}
function rl_next($job) {
    $date = new DateTimeImmutable($job->due, wp_timezone());
    $days = ['daily'=>1,'weekly'=>7,'fortnightly'=>14];
    if (isset($days[$job->cadence])) {
        return $date->modify('+'.$days[$job->cadence].' days')->format('Y-m-d');
    }
    $months = ['monthly'=>1,'quarterly'=>3,'yearly'=>12][$job->cadence];
    $next = $date->modify('first day of this month')->modify("+$months months");
    return $next->format('Y-m-').sprintf('%02d', min((int)$job->anchor,(int)$next->format('t')));
}
function rl_jobs() {
    global $wpdb;
    if (!rl_org()) return [];
    $query = $wpdb->prepare("SELECT * FROM {$wpdb->prefix}rl_jobs WHERE org=%d",rl_org());
    if (!rl_manager()) $query .= $wpdb->prepare(" AND assignee=%d",get_current_user_id());
    return $wpdb->get_results($query.' ORDER BY due,id');
}
function rl_history() {
    global $wpdb;
    if (!rl_manager()) return [];
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}rl_history WHERE org=%d ORDER BY id DESC LIMIT 100",rl_org()));
}
function rl_post($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
}
function rl_go($url, $notice='') {
    wp_safe_redirect($notice ? add_query_arg('notice',$notice,$url) : $url,303);
    exit;
}
function rl_form($action, $tab='dashboard') {
    echo '<input type="hidden" name="rl_action" value="'.esc_attr($action).'"><input type="hidden" name="tab" value="'.esc_attr($tab).'">';
    wp_nonce_field('rl_'.$action,'rl_nonce',false);
}
require_once __DIR__.'/billing.php';
require_once __DIR__.'/actions.php';
