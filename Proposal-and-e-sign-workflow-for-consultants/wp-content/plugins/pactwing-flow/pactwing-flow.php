<?php
/**
 * Plugin Name: Pactwing Flow
 * Description: Workspace membership, proposals, signing and subscription administration for Pactwing.
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

function pw_table($name) {
    global $wpdb;
    return $wpdb->prefix . 'pactwing_' . $name;
}

register_activation_hook(__FILE__, function () {
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();
    $docs = pw_table('docs');
    $alerts = pw_table('alerts');
    dbDelta("CREATE TABLE $docs (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        space bigint unsigned NOT NULL,
        author bigint unsigned NOT NULL,
        title varchar(200) NOT NULL,
        client varchar(150) NOT NULL,
        email varchar(150) NOT NULL,
        scope text NOT NULL,
        cents bigint unsigned NOT NULL,
        status varchar(16) NOT NULL DEFAULT 'Draft',
        version int unsigned NOT NULL DEFAULT 1,
        created bigint NOT NULL,
        sent bigint DEFAULT NULL,
        viewed bigint DEFAULT NULL,
        signed bigint DEFAULT NULL,
        signer varchar(150) DEFAULT NULL,
        sender varchar(150) DEFAULT NULL,
        PRIMARY KEY  (id),
        KEY workspace (space,status)
    ) $charset;");
    dbDelta("CREATE TABLE $alerts (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        space bigint unsigned NOT NULL,
        doc bigint unsigned NOT NULL DEFAULT 0,
        message varchar(500) NOT NULL,
        stamp bigint NOT NULL,
        PRIMARY KEY  (id),
        KEY workspace (space,id)
    ) $charset;");
    foreach (['pricing'=>'Pricing', 'compare'=>'Compare proposal workflows', 'login'=>'Log in', 'signup'=>'Get started', 'workspace'=>'Workspace', 'sign'=>'Review proposal', 'join'=>'Join a team'] as $slug=>$title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(['post_title'=>$title,'post_name'=>$slug,'post_status'=>'publish','post_type'=>'page','comment_status'=>'closed']);
        }
    }
});

function pw_url($slug='', $params=[]) {
    $page = $slug ? get_page_by_path($slug) : null;
    return add_query_arg($params, $page ? get_permalink($page) : home_url('/'));
}
function pw_app($tab='dashboard',$id=0) {
    return pw_url('workspace',array_filter(['tab'=>$tab,'doc'=>$id]));
}
function pw_query($key) {
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : '';
}
function pw_field($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
}
function pw_go($url,$msg='') {
    if ($msg) {
        $key=wp_generate_password(24,false);
        set_transient('pw_note_'.$key,$msg,5*MINUTE_IN_SECONDS);
        $url=add_query_arg('notice',$key,$url);
    }
    wp_safe_redirect($url,303);
    exit;
}
function pw_name($space) {
    return get_user_meta($space,'pw_name',true) ?: 'My workspace';
}
function pw_role($space) {
    $uid=get_current_user_id();
    if (!$uid || !$space) return '';
    return $space===$uid ? 'Owner' : (get_user_meta($space,'pw_team',true)[$uid] ?? '');
}
function pw_space() {
    $space=(int)get_user_meta(get_current_user_id(),'pw_active',true);
    return pw_role($space) ? $space : get_current_user_id();
}
function pw_editable($space) {
    return in_array(pw_role($space), ['Owner','Editor'],true);
}
function pw_alert($space,$message,$doc=0) {
    global $wpdb;
    $wpdb->insert(pw_table('alerts'),['space'=>$space,'doc'=>$doc,'message'=>$message,'stamp'=>time()]);
}
function pw_doc($id,$space) {
    global $wpdb;
    return $wpdb->get_row($wpdb->prepare('SELECT * FROM '.pw_table('docs').' WHERE space=%d AND id=%d',$space,$id));
}
function pw_money($cents) {
    return '$'.number_format($cents/100,$cents%100 ? 2 : 0);
}
function pw_key($doc) {
    return hash_hmac('sha256',implode('|',[$doc->space,$doc->id,$doc->version,$doc->sent]),wp_salt('secure_auth'));
}
function pw_link($doc) {
    return pw_url('sign',['doc'=>$doc->id,'space'=>$doc->space,'key'=>pw_key($doc)]);
}
function pw_public_doc() {
    $doc=pw_doc(absint(pw_query('doc')),absint(pw_query('space')));
    if (!$doc || !$doc->sent || $doc->status==='Withdrawn' || !hash_equals(pw_key($doc),pw_query('key'))) return null;
    if (!$doc->signed && $doc->sent < time()-30*DAY_IN_SECONDS) return null;
    return $doc;
}

// Public links are capabilities. Keep them out of search results, caches and referrers.
add_action('template_redirect',function () {
    global $wpdb;
    if (!is_page(['sign','workspace','join','login','signup'])) return;
    nocache_headers();
    header('Referrer-Policy: no-referrer');
    header('X-Robots-Tag: noindex, nofollow');
    if (is_page('workspace') && !is_user_logged_in()) pw_go(pw_url('login'));
    if (is_page(['login','signup']) && is_user_logged_in()) pw_go(pw_app());
    if (is_page('sign') && ($d=pw_public_doc()) && $d->status==='Sent' && !pw_role((int)$d->space)) {
        if ($wpdb->update(pw_table('docs'),['status'=>'Viewed','viewed'=>time()],['id'=>$d->id,'status'=>'Sent','version'=>$d->version])) {
            pw_alert($d->space,$d->title.' was opened.',$d->id);
        }
    }
    if ($_SERVER['REQUEST_METHOD']==='POST' && pw_field('pw_action')) {
        require __DIR__.'/actions.php';
    }
}, 1);

add_filter('wp_sitemaps_posts_query_args',function($args,$type) {
    if ($type==='page') {
        foreach(['login','signup','sign','workspace','join'] as $slug) {
            if($p=get_page_by_path($slug)) $args['post__not_in'][]=$p->ID;
        }
    }
    return $args;
},10,2);
require __DIR__.'/subscriptions.php';
