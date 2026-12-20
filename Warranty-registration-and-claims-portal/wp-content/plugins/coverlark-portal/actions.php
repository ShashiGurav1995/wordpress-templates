<?php
defined('ABSPATH') || exit;
function clk_required($key,$label) {
    $v=clk_value($key);
    if ($v==='' || mb_strlen($v)>160) clk_fail("Enter a valid $label (up to 160 characters).");
    return $v;
}
function clk_email() {
    $email=clk_value('email');
    if (!is_email($email) || strlen($email)>100) clk_fail('Enter a valid email address.');
    return strtolower($email);
}
function clk_check_seats($wid) {
    if (count(clk_team($wid))>=CLK_PLANS[clk_plan($wid)['plan']][2]) clk_fail('No staff seats available. The owner can change plans in Billing.');
}
function clk_password() {
    return is_string($_POST['password']??null)?wp_unslash($_POST['password']):'';
}
function clk_signup() {
    $email=clk_email();
    $name=clk_required('full_name','name');
    $pass=clk_password();
    if (strlen($pass)<10 || trim($pass)!==$pass || strlen($pass)>256) clk_fail('Use 10–256 characters with no leading or trailing spaces.');
    $token=clk_get('invite');
    $key=clk_get('portal');
    if ($token || is_page('join')) {
        $inv=clk_invite($token);
        if (!$inv) clk_fail('This link is invalid.');
        $wid=$inv['wid'];
        clk_lock($wid);
        $inv=clk_invite($token);
        if (!$inv || $inv['until']<time() || $email!==$inv['email']) clk_fail('Check your invitation email or ask for a new link.');
        clk_check_seats($wid);
        $role=$inv['role'];
    } elseif ($key) {
        $wid=clk_portal($key);
        if (!$wid) clk_fail('This customer portal link is invalid.');
        $role='Customer';
    } else {
        $org=clk_required('organization','workspace name');
        $role='Owner';
    }
    $uid=wp_insert_user(['user_login'=>'lark_'.wp_generate_password(24,false),'display_name'=>$name,'user_email'=>$email,'user_pass'=>$pass,'role'=>'subscriber']);
    if (is_wp_error($uid)) clk_fail('Could not create your account. If this email is registered, log in instead.');
    if ($role==='Owner') clk_new_workspace($uid,$org);
    else clk_member($uid,$wid,$role);
    if ($token) delete_option('clk_inv_'.hash('sha256',$token));
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid);
    $plan=clk_get('plan');
    if ($role==='Customer') clk_go('workspace',['tab'=>'warranties','edit'=>'new']);
    if ($role==='Owner' && isset(CLK_PLANS[$plan]) && $plan!=='starter') clk_go('workspace',['tab'=>'billing','plan'=>$plan]);
    clk_go('workspace',['notice'=>'welcome']);
}
function clk_action($action) {
    if (!is_user_logged_in()) {
        if ($action==='signup' && is_page(['join','signup'])) clk_signup();
        if ($action==='login' && is_page('login')) {
            $user=wp_signon(['user_login'=>clk_email(),'user_password'=>clk_password(),'remember'=>isset($_POST['remember'])],is_ssl());
            if (is_wp_error($user)) clk_fail('Check your email and password and try again.');
            clk_go('workspace');
        }
        clk_fail('Please log in first.');
    }
    if ($action==='logout') { wp_logout(); clk_go(); }
    $wid=clk_wid();
    $role=clk_role();
    if (!$wid && $action==='create' && !get_user_meta(get_current_user_id(),'clk_removed',true)) {
        clk_new_workspace(get_current_user_id(),clk_required('organization','workspace name'));
        clk_go('workspace');
    }
    if (!$wid || !$role || !is_page('workspace')) clk_fail();
    if ($action==='billing') clk_billing($wid);
    clk_lock($wid);
    if ($action==='read' && $role!=='Customer') {
        update_user_meta(get_current_user_id(),'clk_read',absint(clk_value('latest')));
        clk_go('workspace',['tab'=>'alerts']);
    }
    $id=absint(clk_value('record'));
    if (in_array($action,['invite','role','remove','rename'],true)) {
        if ($role!=='Owner') clk_fail();
        $newrole=clk_value('role');
        if (in_array($action,['invite','role']) && !in_array($newrole,['Viewer','Agent'],true)) clk_fail();
        if ($action==='invite') {
            $email=clk_email();
            if (email_exists($email)) clk_fail('This email is already attached to an account.');
            clk_check_seats($wid);
            $key=wp_generate_password(40,false);
            $hash=hash('sha256',$key);
            update_option('clk_inv_'.$hash,['email'=>$email,'role'=>$newrole,'wid'=>$wid,'until'=>time()+7*DAY_IN_SECONDS],false);
            set_transient('clk_last_'.$wid,$key,15*MINUTE_IN_SECONDS);
            clk_go('workspace',['tab'=>'team','notice'=>'invite']);
        } elseif ($action==='rename') {
            update_option('clk_name_'.$wid,clk_required('organization','workspace name'),false);
        } else {
            if ($id===$wid || (int)get_user_meta($id,'clk_wid',true)!==$wid || !in_array(get_user_meta($id,'clk_role',true),['Viewer','Agent'],true)) clk_fail();
            if ($action==='role') update_user_meta($id,'clk_role',$newrole);
            else {
                delete_user_meta($id,'clk_wid');
                delete_user_meta($id,'clk_role');
                update_user_meta($id,'clk_removed',1);
            }
        }
        clk_event('Workspace settings updated');
        clk_go('workspace',['tab'=>'team','notice'=>'saved']);
    }
    if (!in_array($role,['Agent','Owner','Customer'],true)) clk_fail();
    $kind=clk_value('kind');
    if (!in_array($kind,['warranty','claim'],true)) clk_fail();
    $tab=$kind==='claim'?'claims':'warranties';
    $existing=clk_record($kind,$id);
    if ($id && !$existing) clk_fail();
    if ($action==='delete' && $id && $role==='Owner') {
        global $wpdb;
        if ($kind==='warranty' && clk_rows('claim',0,$id)) clk_fail('Remove the linked claims before deleting this warranty.');
        if (!$wpdb->delete(clk_table(),['workspace'=>$wid,'id'=>$id,'kind'=>$kind])) clk_fail('Delete failed.');
        clk_event(clk_number($kind,$id).' deleted');
        clk_go('workspace',compact('tab')+['notice'=>'deleted']);
    }
    if ($action!=='save' || ($role==='Customer' && $id)) clk_fail();
    if ($kind==='warranty') {
        $product=clk_required('product','product');
        $serial=clk_required('serial','serial number');
        $customer=$role==='Customer'?wp_get_current_user()->display_name:clk_required('customer','customer name');
        $email=$role==='Customer'?wp_get_current_user()->user_email:clk_email();
        $purchase=clk_value('purchase');
        $months=(int)clk_value('months');
        $dt=DateTimeImmutable::createFromFormat('!Y-m-d',$purchase);
        if (!$dt || $dt->format('Y-m-d')!==$purchase || $purchase>current_time('Y-m-d') || $purchase<'1900-01-01' || $months<1 || $months>120) clk_fail('Check the purchase date and coverage term (1–120 months).');
        $end=$dt->modify('first day of this month')->modify("+$months months");
        $expires=$end->format('Y-m-').sprintf('%02d',min($dt->format('d'),$end->format('t')));
        foreach(clk_rows('warranty') as $r) if ($id!=(int)$r['id'] && strcasecmp($serial,$r['serial'])===0) clk_fail('This serial number is already registered.');
        $data=compact('product','serial','customer','email','purchase','months','expires');
        $state=$role==='Customer'?'Pending':'Verified';
        $saved=clk_save($kind,$data,$state,0,$id);
    } else {
        $parent=$existing['parent_id']??absint(clk_value('warranty'));
        $w=clk_record('warranty',$parent);
        if (!$w || (!$id && (clk_expired($w)||$w['state']!=='Verified'))) clk_fail('Select a verified warranty within its coverage period.');
        $issue=clk_required('issue','claim summary');
        $description=sanitize_textarea_field(wp_unslash($_POST['description']??''));
        $note=$role==='Customer'?'':sanitize_textarea_field(wp_unslash($_POST['note']??''));
        $state=$role==='Customer'?'Submitted':clk_value('state');
        if (!in_array($state,CLK_STATES,true) || !$description || mb_strlen($description)>3000 || mb_strlen($note)>3000) clk_fail('Check the status and description. Notes and description must each be under 3,001 characters.');
        $history=$existing['history']??[];
        if (!$id || $state!==$existing['state']) $history[]=['state'=>$state,'time'=>current_time('mysql',true)];
        $data=compact('issue','description','note','history');
        $saved=clk_save($kind,$data,$state,$parent,$id,$w['creator']);
    }
    clk_event(clk_number($kind,$saved).($id?' updated · ':' created · ').$state,$kind,$saved);
    clk_go('workspace',['tab'=>$tab,'view'=>$saved,'notice'=>'saved']);
}