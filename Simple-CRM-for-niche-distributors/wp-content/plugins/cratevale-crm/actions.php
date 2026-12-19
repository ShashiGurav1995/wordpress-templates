<?php
defined('ABSPATH') || exit;

function cv_membership($uid,$wid,$role) {
    update_user_meta($uid,'_cv_role',$role);
    update_user_meta($uid,'_cv_workspace',$wid);
}
function cv_capacity($wid) {
    if (count(cv_team($wid)) >= CV_PLANS[cv_plan($wid)['plan']][2]) {
        cv_fail('This workspace has no seats left. The owner can change plans in Billing.');
    }
}
function cv_invite($token) {
    return preg_match('/^[a-zA-Z0-9]{40}$/D',$token) ? get_transient('cv_invite_'.$token) : false;
}
function cv_auth($action) {
    $email=cv_value('email');
    $pass=is_string($_POST['password']??null) ? wp_unslash($_POST['password']) : '';
    $uid=get_current_user_id();
    if (!$uid) {
        $key='cv_attempts_'.md5($_SERVER['REMOTE_ADDR']??'');
        $tries=(int)get_transient($key);
        if ($tries>=15) cv_fail('Too many attempts. Try again in ten minutes.');
        set_transient($key,$tries+1,600);
        if (!is_email($email) || !$pass || strlen($pass)>256) cv_fail('Check your email and password.');
        if ($action==='login') {
            $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>isset($_POST['remember'])],is_ssl());
            if (is_wp_error($user)) cv_fail('Check your email and password or reset your password.');
            delete_transient($key);
            cv_go('workspace');
        }
    }
    if ($uid && cv_wid()) cv_fail('This account already belongs to a workspace.');
    $org=cv_value('organization');
    $token=cv_value('token');
    if ($action==='join') {
        $invite=cv_invite($token);
        if (!$invite) cv_fail('Ask your team for a new invitation.');
        $wid=$invite['workspace'];
        cv_lock($wid);
        if (!cv_invite($token)) cv_fail('Invitation already used.');
        if (strcasecmp($invite['email'],$uid ? wp_get_current_user()->user_email : $email)) cv_fail('Use the email address on the invitation.');
        cv_capacity($wid);
    } elseif (!$org || mb_strlen($org)>100) cv_fail('Enter a workspace name up to 100 characters.');
    if (!$uid) {
        $name=cv_value('full_name');
        if (!$name || mb_strlen($name)>80 || strlen(trim($pass))<10 || trim($pass)!==$pass) cv_fail('Enter your name and a password of at least 10 characters without leading or trailing spaces.');
        if (email_exists($email)) cv_fail('An account already exists. Log in with your email.');
        $uid=wp_insert_user(['user_login'=>'cv_'.wp_generate_password(18,false),'user_email'=>$email,
            'user_pass'=>$pass,'display_name'=>$name,'role'=>'subscriber']);
        if (is_wp_error($uid)) cv_fail('Could not create this account. Check the email.');
        wp_set_current_user($uid);
        wp_set_auth_cookie($uid,false,is_ssl());
    }
    if ($action==='join') {
        cv_membership($uid,$wid,$invite['role']);
        delete_transient('cv_invite_'.$token);
    } else {
        update_option('cv_org_'.$uid,$org,false);
        cv_membership($uid,$uid,'Owner');
    }
    $plan=cv_value('plan');
    cv_go('workspace',in_array($plan,['team','business'],true) ? ['tab'=>'billing','select'=>$plan] : []);
}
function cv_change_team($wid,$action) {
    if (cv_role()!=='Owner') cv_fail();
    cv_lock($wid);
    $role=cv_value('role');
    if ($action==='rename') {
        $name=cv_value('organization');
        if (!$name || mb_strlen($name)>100) cv_fail('Enter a workspace name up to 100 characters.');
        update_option('cv_org_'.$wid,$name,false);
    } elseif ($action==='invite') {
        cv_capacity($wid);
        $email=cv_value('email');
        if (!is_email($email) || !in_array($role,CV_ROLES,true)) cv_fail('Choose a role and enter a valid email.');
        $user=email_exists($email);
        if ($user && cv_wid($user)) cv_fail('That account is already in a workspace.');
        $old=get_transient('cv_recent_'.$wid);
        if ($old) delete_transient('cv_invite_'.$old);
        $token=wp_generate_password(40,false);
        set_transient('cv_invite_'.$token,['workspace'=>$wid,'role'=>$role,'email'=>$email],DAY_IN_SECONDS);
        set_transient('cv_recent_'.$wid,$token,DAY_IN_SECONDS);
        cv_go('workspace',['tab'=>'team','notice'=>'invited']);
    } elseif ($action==='revoke') {
        delete_transient('cv_invite_'.get_transient('cv_recent_'.$wid));
        delete_transient('cv_recent_'.$wid);
    } else {
        $id=absint(cv_value('member'));
        if (!$id || cv_wid($id)!==$wid || cv_role($id)==='Owner') cv_fail();
        if ($action==='remove') {
            delete_user_meta($id,'_cv_workspace');
            delete_user_meta($id,'_cv_role');
        } elseif (in_array($role,CV_ROLES,true)) update_user_meta($id,'_cv_role',$role);
        else cv_fail('Choose a valid role.');
    }
    cv_go('workspace',['tab'=>'team','notice'=>'saved']);
}
function cv_change_sale($wid,$action) {
    global $wpdb;
    if (!in_array(cv_role(),['Owner','Sales rep'],true)) cv_fail();
    $id=absint(cv_value('sale'));
    $table=$wpdb->prefix.'cv_sales';
    $where=['workspace'=>$wid,'id'=>$id,'revision'=>absint(cv_value('revision'))];
    if ($action==='delete') {
        $ok=$wpdb->delete($table,$where);
    } else {
        $row=['workspace'=>$wid,'updated'=>current_time('mysql')];
        foreach (['customer'=>130,'contact'=>150,'item'=>200] as $field=>$len) {
            $row[$field]=cv_value($field);
            if ((!$row[$field] && $field!=='contact') || mb_strlen($row[$field])>$len) cv_fail('Check the '.$field.' field.');
        }
        $row['amount']=cv_value('amount');
        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/D',$row['amount'])) cv_fail('Enter a positive USD amount or zero.');
        $row['stage']=cv_value('stage');
        if (!in_array($row['stage'],CV_STAGES,true)) cv_fail('Choose a sales stage.');
        $date=cv_value('followup');
        if ($date && (!preg_match('/^(\d{4})-(\d\d)-(\d\d)$/D',$date,$m) || $m[1]<1000 || !checkdate($m[2],$m[3],$m[1]))) cv_fail('Check the follow-up date.');
        $row['followup']=$date ?: null;
        $row['notes']=sanitize_textarea_field(wp_unslash(is_string($_POST['notes']??null) ? $_POST['notes'] : ''));
        if (mb_strlen($row['notes'])>3000) cv_fail('Keep notes under 3,000 characters.');
        if ($id) {
            $row['revision']=$where['revision']+1;
            $ok=$wpdb->update($table,$row,$where);
        } else $ok=$wpdb->insert($table,$row);
    }
    if (!$ok) cv_fail('This sale could not be changed. Reload Sales to check for updates.');
    cv_go('workspace',['tab'=>'sales','notice'=>$action==='delete'?'deleted':'saved']);
}
add_action('template_redirect',function() {
    if (!is_page(['signup','login','join','workspace'])) return;
    nocache_headers();
    header('Referrer-Policy: same-origin');
    if (is_page('workspace') && !is_user_logged_in()) cv_go('login');
    if (is_page(['login','signup']) && is_user_logged_in()) cv_go('workspace');
    if ($_SERVER['REQUEST_METHOD']!=='POST') return;
    $action=cv_value('cv_action');
    try {
        if (!wp_verify_nonce(cv_value('_cv'),'cv_'.$action)) cv_fail('Session expired. Reload this page and try again.');
        if (in_array($action,['login','signup','join','setup'],true)) cv_auth($action);
        $wid=cv_wid();
        if (!$wid || !is_page('workspace')) cv_fail();
        if ($action==='billing') cv_billing($wid);
        if (in_array($action,['save','delete'],true)) cv_change_sale($wid,$action);
        if (in_array($action,['rename','invite','role','remove','revoke'],true)) cv_change_team($wid,$action);
        cv_fail();
    } catch (RuntimeException $e) {
        $GLOBALS['cv_error']=$e->getMessage();
    }
});
