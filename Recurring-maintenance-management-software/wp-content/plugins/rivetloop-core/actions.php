<?php
defined('ABSPATH') || exit;

add_action('template_redirect', function () {
    if (!is_page(['signup','login','workspace'])) return;
    nocache_headers();
    if (is_page('workspace') && !is_user_logged_in()) rl_go(rl_url('login'));
    if (!is_page('workspace') && is_user_logged_in()) rl_go(rl_app());
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $op = rl_post('rl_action');
    if (!wp_verify_nonce(rl_post('rl_nonce'),'rl_'.$op)) wp_die('Session expired. Please reload.', '', ['response'=>403]);
    if (!is_user_logged_in()) rl_auth($op);
    if ($op==='start' && !rl_org() && rl_post('workspace_name')) {
        rl_start(get_current_user_id(),rl_post('workspace_name'));
        rl_go(rl_app());
    }
    if (!rl_org()) rl_go(rl_app());
    if (in_array($op,['create','edit','delete','complete'],true)) rl_work($op);
    if (rl_owner()) {
        if (in_array($op,['checkout','portal'],true)) rl_billing($op);
        if (in_array($op,['invite','revoke','member','remove','rename'],true)) rl_team($op);
    }
    rl_go(rl_app(),'denied');
});

function rl_invite($code) {
    if (!preg_match('/^[a-zA-Z0-9]{36}$/D',$code)) return false;
    $inv = get_transient('rl_inv_'.$code);
    return $inv && get_user_meta($inv['org'],'rl_invite',true)===$code ? $inv : false;
}
function rl_auth($op) {
    $email = trim(rl_post('email'));
    $password = is_string($_POST['password']??null) ? wp_unslash($_POST['password']) : '';
    $plan = rl_post('plan');
    $code = rl_post('invite');
    $back = rl_url(is_page('login')?'login':'signup',array_filter(['invite'=>$code,'plan'=>$plan]));
    if (!is_email($email) || trim($password)==='') rl_go($back,'invalid');
    if ($op==='login' && is_page('login')) {
        $user = wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>isset($_POST['remember'])],is_ssl());
        if (is_wp_error($user)) rl_go($back,'credentials');
    } elseif ($op==='signup' && is_page('signup')) {
        $inv = rl_invite($code);
        if ($code && !$inv) rl_go($back,'expired');
        if (strlen($password)<10 || strlen($password)>256 || !rl_post('person') || (!$inv && !rl_post('workspace_name'))) rl_go($back,'invalid');
        if ($inv) {
            $org = (int)$inv['org'];
            $count = count(get_users(['meta_key'=>'rl_org','meta_value'=>$org,'fields'=>'ID']));
            if ($count >= rl_plan($org)['seats']) rl_go($back,'limit');
            if (!delete_user_meta($org,'rl_invite',$code)) rl_go($back,'expired');
        }
        $uid = wp_insert_user(['user_login'=>'rl_'.wp_generate_password(20,false),'user_email'=>$email,'user_pass'=>$password,'display_name'=>rl_post('person'),'role'=>'subscriber']);
        if (is_wp_error($uid)) {
            if ($inv) add_user_meta($org,'rl_invite',$code,true);
            rl_go($back,'account');
        }
        if ($inv) {
            delete_transient('rl_inv_'.$code);
            update_user_meta($uid,'rl_org',$org);
            update_user_meta($uid,'rl_role',$inv['role']);
        } else rl_start($uid,rl_post('workspace_name'));
        wp_set_current_user($uid);
        wp_set_auth_cookie($uid,false,is_ssl());
    } else rl_go($back,'invalid');
    rl_go(in_array($plan,['team','business'],true) ? rl_app('billing',['plan'=>$plan]) : rl_app());
}
function rl_team($op) {
    global $wpdb;
    $back = rl_app('team');
    $org = rl_org();
    $role = rl_post('role');
    if ($op==='rename' && rl_post('workspace_name')) {
        update_user_meta($org,'rl_name',rl_post('workspace_name'));
        rl_go($back,'saved');
    }
    if ($op==='revoke') {
        delete_user_meta($org,'rl_invite');
        rl_go($back,'saved');
    }
    if ($op!=='remove' && !in_array($role,['manager','technician'],true)) rl_go($back,'invalid');
    if ($op==='invite') {
        if (count(rl_members()) >= rl_plan($org)['seats']) rl_go($back,'limit');
        $code = wp_generate_password(36,false);
        set_transient('rl_inv_'.$code,compact('org','role'),DAY_IN_SECONDS);
        update_user_meta($org,'rl_invite',$code);
        rl_go($back,'invited');
    }
    $id = absint(rl_post('member'));
    if (!$id || $id===$org || (int)get_user_meta($id,'rl_org',true)!==$org) rl_go($back,'denied');
    if ($op==='remove') {
        delete_user_meta($id,'rl_org');
        delete_user_meta($id,'rl_role');
        $wpdb->update($wpdb->prefix.'rl_jobs',['assignee'=>$org],['org'=>$org,'assignee'=>$id]);
    } elseif ($op==='member') update_user_meta($id,'rl_role',$role);
    rl_go($back,'saved');
}
function rl_work($op) {
    global $wpdb;
    $table = $wpdb->prefix.'rl_jobs';
    $org = rl_org();
    $id = absint(rl_post('id'));
    $back = rl_app(in_array(rl_post('tab'),['dashboard','jobs','alerts'],true)?rl_post('tab'):'jobs');
    $job = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE org=%d AND id=%d",$org,$id));
    if ($op!=='create' && !$job) rl_go($back,'missing');
    $where = compact('org','id');
    if ($op==='complete') {
        if (!rl_manager()) $where['assignee'] = get_current_user_id();
        $where['due'] = rl_post('due');
        if ($job->due!==$where['due']) rl_go($back,'stale');
        $wpdb->query('START TRANSACTION');
        $ok = $wpdb->update($table,['due'=>rl_next($job)],$where);
        if ($ok && $wpdb->insert($wpdb->prefix.'rl_history',[
            'org'=>$org,'job'=>$id,'title'=>$job->title,'actor'=>wp_get_current_user()->display_name,
            'due'=>$job->due,'finished'=>current_time('mysql')
        ])) {
            $wpdb->query('COMMIT');
            rl_go($back,'done');
        }
        $wpdb->query('ROLLBACK');
        rl_go($back,'stale');
    }
    if (!rl_manager()) rl_go($back,'denied');
    if ($op==='delete') rl_go($back,$wpdb->delete($table,$where)?'deleted':'missing');
    $title = rl_post('title');
    $location = rl_post('location');
    $assignee = absint(rl_post('assignee'));
    $notes = sanitize_textarea_field(wp_unslash($_POST['notes']??''));
    $cadence = rl_post('cadence');
    $due = rl_post('due');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d',$due,wp_timezone());
    if (!$title || !$date || $date->format('Y-m-d')!==$due || $due<'1000-01-01' || $due>'9998-12-31' || !isset(rl_cadences()[$cadence]) ||
        (int)get_user_meta($assignee,'rl_org',true)!==$org) rl_go($back,'invalid');
    $anchor = $op==='edit' && $job->due===$due && $job->cadence===$cadence ? $job->anchor : $date->format('j');
    $data = compact('org','title','location','assignee','notes','cadence','due','anchor');
    if ($op==='create') {
        if (count(rl_jobs()) >= rl_plan($org)['jobs']) rl_go($back,'limit');
        $result = $wpdb->insert($table,$data);
    } else $result = $wpdb->update($table,$data,$where);
    rl_go($back,$result===false?'invalid':'saved');
}
