<?php
/**
 * Plugin Name: Coverlark Portal
 * Description: Workspace membership, customer warranties, claim decisions, alerts and subscriptions.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

const CLK_PLANS = [
    'starter'=>['Starter',0,2],
    'team'=>['Team',29,8],
    'business'=>['Business',79,30],
];
const CLK_STATES = ['Submitted','In review','Approved','Declined','Resolved'];
function clk_table() {
    global $wpdb;
    return $wpdb->prefix.'coverlark';
}
register_activation_hook(__FILE__, function(){
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    dbDelta("CREATE TABLE ".clk_table()." (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        workspace bigint(20) unsigned NOT NULL,
        creator bigint(20) unsigned NOT NULL,
        parent_id bigint(20) unsigned NOT NULL DEFAULT 0,
        kind varchar(20) NOT NULL,
        state varchar(30) NOT NULL DEFAULT '',
        detail longtext NOT NULL,
        updated datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY org_kind (workspace,kind),
        KEY related (parent_id)
    ) ".$wpdb->get_charset_collate().";");
    foreach(['pricing'=>'Warranty software pricing','compare'=>'Warranty portal vs spreadsheets','login'=>'Log in','signup'=>'Sign up','workspace'=>'Workspace','join'=>'Join your team'] as $path=>$title) {
        if (!get_page_by_path($path)) wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_name'=>$path]);
    }
});
function clk_url($page='', $args=[]) {
    $url=home_url('/');
    if ($page && ($p=get_page_by_path($page))) $url=get_permalink($p);
    return $args ? add_query_arg($args,$url) : $url;
}
function clk_go($page='', $args=[]) {
    wp_safe_redirect(clk_url($page,$args),303);
    exit;
}
function clk_value($key,$source=null) {
    $value=($source??$_POST)[$key]??'';
    return is_string($value)?sanitize_text_field(wp_unslash($value)):'';
}
function clk_get($key) { return clk_value($key,$_GET); }
function clk_fail($reason='You do not have permission for this action.') { throw new RuntimeException($reason); }
function clk_wid() { return (int)get_user_meta(get_current_user_id(),'clk_wid',true); }
function clk_role() { return get_user_meta(get_current_user_id(),'clk_role',true); }
function clk_member($id,$wid,$role) {
    update_user_meta($id,'clk_role',$role);
    update_user_meta($id,'clk_wid',$wid);
}
function clk_team($wid) {
    return get_users(['meta_query'=>[
        ['key'=>'clk_wid','value'=>$wid],['key'=>'clk_role','compare'=>'IN','value'=>['Owner','Agent','Viewer']]
    ]]);
}
function clk_plan($wid) {
    $default=['plan'=>'starter','status'=>'Free'];
    $sub=get_option('clk_subscription_'.$wid,$default);
    if (($sub['status']==='Preview' && clk_stripe_enabled()) || ($sub['status']==='Preview' && wp_get_environment_type()!=='local')) return $default;
    return $sub;
}
function clk_lock($wid) {
    global $wpdb;
    $name='clk-'.md5(DB_NAME.clk_table().$wid);
    if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)',$name))) clk_fail('Workspace busy. Please retry.');
    register_shutdown_function(function()use($wpdb,$name){$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$name));});
}
function clk_rows($kind,$id=0,$parent=0,$limit=0) {
    global $wpdb;
    $wid=clk_wid();
    if (!$wid || !clk_role()) return [];
    $where=$wpdb->prepare('workspace=%d AND kind=%s',$wid,$kind);
    if (clk_role()==='Customer') {
        if (!in_array($kind,['warranty','claim'],true)) return [];
        $where.=' AND creator='.get_current_user_id();
    }
    if ($id) $where.=' AND id='.(int)$id;
    if ($parent) $where.=' AND parent_id='.(int)$parent;
    $sql='SELECT * FROM '.clk_table().' WHERE '.$where.' ORDER BY updated DESC, id DESC';
    if ($limit) $sql.=' LIMIT '.(int)$limit;
    $items=[];
    foreach ($wpdb->get_results($sql,ARRAY_A) as $row) $items[$row['id']]=$row+json_decode($row['detail'],true);
    return $items;
}
function clk_record($kind,$id) { return $id ? (clk_rows($kind,$id)[$id]??null) : null; }
function clk_save($kind,$data,$state='',$parent=0,$id=0,$creator=null) {
    global $wpdb;
    $row=['workspace'=>clk_wid(),'detail'=>wp_json_encode($data),'state'=>$state,'parent_id'=>$parent,'kind'=>$kind,'updated'=>current_time('mysql',true)];
    if ($id) {
        if ($wpdb->update(clk_table(),$row,['workspace'=>clk_wid(),'kind'=>$kind,'id'=>$id])===false) clk_fail('Update failed.');
        return $id;
    }
    $row['creator']=$creator??get_current_user_id();
    if (!$wpdb->insert(clk_table(),$row)) clk_fail('Unable to save. Please retry.');
    return (int)$wpdb->insert_id;
}
function clk_number($kind,$id) { return ($kind==='claim'?'CL-':'WR-').str_pad($id,4,'0',STR_PAD_LEFT); }
function clk_event($message,$kind='',$id=0) {
    clk_save('event',['message'=>$message,'actor'=>wp_get_current_user()->display_name,'target'=>$kind],'',$id);
}
function clk_invite($token) {
    return $token ? get_option('clk_inv_'.hash('sha256',$token)) : false;
}
function clk_portal($token) {
    return $token ? (int)get_option('clk_portal_'.hash('sha256',$token)) : 0;
}
function clk_new_workspace($uid,$name) {
    clk_member($uid,$uid,'Owner');
    update_option('clk_name_'.$uid,$name,false);
    $key=wp_generate_password(32,false);
    update_option('clk_key_'.$uid,$key,false);
    update_option('clk_portal_'.hash('sha256',$key),$uid,false);
}
function clk_expired($item) { return $item['expires']<current_time('Y-m-d'); }
require_once __DIR__.'/actions.php';
require_once __DIR__.'/billing.php';
add_action('template_redirect',function(){
    if (!is_page(['workspace','signup','login','join'])) return;
    nocache_headers();
    header('Referrer-Policy: same-origin');
    if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['clk_do'])) {
        try {
            if (!wp_verify_nonce(clk_value('_clk'),'portal_'.clk_value('clk_do'))) clk_fail('Session expired. Please reload and try again.');
            clk_action(clk_value('clk_do'));
        } catch(RuntimeException $e) { $GLOBALS['clk_error']=$e->getMessage(); }
    }
    if (is_page('workspace') && !is_user_logged_in()) clk_go('login');
    if (is_page(['signup','login','join']) && is_user_logged_in()) clk_go('workspace');
},2);
add_filter('show_admin_bar',function($show){return is_admin() && $show;});
