<?php
defined('ABSPATH') || exit;

// Serialize membership changes so simultaneous invitations cannot overfill a plan.
function rf_lock($wid) {
    global $wpdb;
    $key = 'rf_'.md5(DB_NAME.$wpdb->prefix.$wid);
    if (!$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 5)', $key))) rf_fail('Workspace busy. Please try again.');
    register_shutdown_function(function() use ($wpdb,$key) {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $key));
    });
}

function rf_account($action) {
    if (is_user_logged_in()) rf_fail('Please sign out first.');
    $email = rf_value('email');
    $pw = isset($_POST['password']) && is_string($_POST['password']) ? wp_unslash($_POST['password']) : '';
    if (!is_email($email) || !$pw) rf_fail('Enter a valid email and password.');
    if ($action==='login') {
        $user = wp_signon(['user_login'=>$email,'user_password'=>$pw,'remember'=>isset($_POST['remember'])], is_ssl());
        if (is_wp_error($user)) rf_fail('Email or password did not match. Try again.');
        rf_go('workspace');
    }
    $name = rf_value('fullname');
    $org = rf_value('business');
    $key = rf_value('invite');
    $invite = rf_invite($key);
    if (!$name || (!$invite && !$org) || strlen($pw)<10) rf_fail('Enter your details and a password of at least 10 characters.');
    if ($key && !$invite) rf_fail('This invitation has expired. Request a new link.');
    if ($invite) {
        $wid = $invite['workspace'];
        rf_lock($wid);
        if (!rf_invite($key) || strcasecmp($email,$invite['email'])) rf_fail('Use the email on your active invitation.');
        if (count(rf_team($wid))>=RF_PLANS[rf_plan($wid)['plan']][2]) rf_fail('This workspace is full. Contact the owner.');
    }
    $id = wp_insert_user(['user_login'=>'rf_'.wp_generate_password(16,false),'display_name'=>$name,'user_email'=>$email,'user_pass'=>$pw,'role'=>'subscriber']);
    if (is_wp_error($id)) rf_fail('Could not create that account. If your email is registered, log in instead.');
    if ($invite) {
        delete_transient('rf_invite_'.$key);
    } else {
        $wid = $id;
        add_option('rf_org_'.$wid, ['name'=>$org, 'key'=>wp_generate_password(24,false)], '', false);
    }
    update_user_meta($id,'_rf_workspace',$wid);
    update_user_meta($id,'_rf_role',$invite ? $invite['role'] : 'Owner');
    wp_set_current_user($id);
    wp_set_auth_cookie($id);
    $plan=rf_value('plan');
    rf_go('workspace', !$invite && isset(RF_PLANS[$plan]) && $plan!=='starter' ? ['tab'=>'billing','pick'=>$plan] : []);
}

function rf_manage_team($action,$wid) {
    if (rf_role()!=='Owner') rf_fail();
    rf_lock($wid);
    $role=rf_value('role');
    if ($action==='rename') {
        $org=rf_org($wid);
        $org['name']=rf_value('business');
        if (!$org['name']) rf_fail('Enter a business name.');
        update_option('rf_org_'.$wid,$org);
    } else {
        if (!in_array($role,['Dispatcher','Technician'],true)) rf_fail();
        if ($action==='invite') {
            $email=rf_value('email');
            if (!is_email($email) || email_exists($email)) rf_fail('Invite a new team member using an unregistered email.');
            if (count(rf_team($wid))>=RF_PLANS[rf_plan($wid)['plan']][2]) rf_fail('All seats are in use. Choose a larger plan first.');
            $key=wp_generate_password(40,false);
            set_transient('rf_invite_'.$key,['workspace'=>$wid,'email'=>$email,'role'=>$role],2*DAY_IN_SECONDS);
            set_transient('rf_latest_'.$wid,$key,2*DAY_IN_SECONDS);
            rf_go('workspace',['tab'=>'team','notice'=>'invited']);
        }
        $member=absint(rf_value('member'));
        if (!$member || $member==get_current_user_id() || get_user_meta($member,'_rf_workspace',true)!=(string)$wid) rf_fail();
        update_user_meta($member,'_rf_role',$role);
    }
    rf_go('workspace',['tab'=>'team','notice'=>'updated']);
}

function rf_handle_job($action,$wid,$public=false) {
    global $wpdb;
    $table=$wpdb->prefix.'rf_jobs';
    $id=$public ? 0 : absint(rf_value('job'));
    $job=$id ? rf_jobs($wid,$id) : null;
    $role=rf_role();
    if (!$public && $role==='Technician' && $action!=='advance') rf_fail();
    if ($id && !$job) rf_fail('Job unavailable.');
    $where=['workspace'=>$wid,'id'=>$id,'revision'=>absint(rf_value('revision'))];
    if ($action==='delete' && $job) {
        if (!$wpdb->delete($table,$where)) rf_fail('Job changed. Refresh and try again.');
        rf_notify($wid,"Job #$id · $job->service was deleted.",$job->technician);
        rf_go('workspace',['tab'=>'jobs','notice'=>'deleted']);
    }
    if ($action==='advance' && $job) {
        $next=array_search($job->state,RF_STATES,true)+1;
        if (!$job->technician || !isset(RF_STATES[$next])) rf_fail('Assign this job first or check its status.');
        $data=['state'=>RF_STATES[$next]];
    } elseif ($action==='save' || $public) {
        foreach (['service','customer','contact','address','scheduled'] as $field) {
            $data[$field]=rf_value($field);
            if (!$data[$field] || mb_strlen($data[$field])>($field==='address'?250:160)) rf_fail('Check all required job details.');
        }
        $time=DateTimeImmutable::createFromFormat('!Y-m-d\\TH:i',$data['scheduled'],wp_timezone());
        if (!$time || $time->format('Y-m-d\\TH:i')!==$data['scheduled'] || ($public && $time<=current_datetime())) rf_fail('Choose a valid visit time'.($public?' in the future.':'.'));
        $data['scheduled']=$time->format('Y-m-d H:i:s');
        $data['notes']=rf_notes();
        $tech=$public ? 0 : absint(rf_value('technician'));
        if ($tech && get_user_meta($tech,'_rf_workspace',true)!=(string)$wid) rf_fail();
        $data['technician']=$tech;
        $data['state']=$tech ? rf_value('state') : 'Booked';
        if ($tech && $data['state']==='Booked') $data['state']='Assigned';
        if (!in_array($data['state'],RF_STATES,true)) rf_fail('Choose a job status.');
    } else rf_fail();
    if ($job) {
        $data['revision']=$job->revision+1;
        if (!$wpdb->update($table,$data,$where)) rf_fail('This job changed. Reload it before saving again.');
        if (isset($tech) && $job->technician && $tech!=$job->technician) rf_notify($wid,"Job #$id was reassigned.",$job->technician);
    } else {
        $data['workspace']=$wid;
        if (!$wpdb->insert($table,$data)) rf_fail('Could not save the job. Check your details.');
        $id=$wpdb->insert_id;
    }
    $service=$data['service']??$job->service;
    rf_notify($wid,"#$id · $service · ".$data['state'].($public?' via booking link':''),$data['technician']??$job->technician);
    if ($public) rf_go('request-service',['org'=>$wid,'key'=>rf_org($wid)['key'],'notice'=>'requested']);
    rf_go('workspace',['tab'=>'jobs','notice'=>'saved']);
}

function rf_notes() {
    $raw=$_POST['notes']??'';
    return is_string($raw) ? mb_substr(sanitize_textarea_field(wp_unslash($raw)),0,3000) : '';
}
add_action('template_redirect',function() {
    if (!is_page(['signup','login','workspace','request-service'])) return;
    nocache_headers();
    if (is_page('workspace') && !is_user_logged_in()) rf_go('login');
    if (is_page(['login','signup']) && is_user_logged_in()) rf_go('workspace');
    $action=rf_value('rf_action');
    if (!$action || $_SERVER['REQUEST_METHOD']!=='POST') return;
    try {
        if (!wp_verify_nonce(rf_value('_rf_nonce'),'rf_'.$action)) rf_fail('This form expired. Please reload the page.');
        if (in_array($action,['signup','login'],true)) rf_account($action);
        if ($action==='request') {
            $wid=absint(rf_value('org',$_GET));
            $org=rf_org($wid);
            if (!$org || !hash_equals($org['key'],rf_value('key',$_GET))) rf_fail();
            rf_handle_job('request',$wid,true);
        }
        $wid=rf_workspace();
        if (!$wid || !is_user_logged_in() || !in_array(rf_role(),['Owner','Dispatcher','Technician'],true)) rf_fail();
        if (in_array($action,['rename','invite','role'],true)) rf_manage_team($action,$wid);
        if ($action==='billing') rf_billing($wid);
        if ($action==='read') {
            update_user_meta(get_current_user_id(),'_rf_seen',absint(rf_value('latest')));
            rf_go('workspace',['tab'=>'alerts']);
        }
        rf_handle_job($action,$wid);
    } catch (RuntimeException $e) {
        $GLOBALS['rf_error']=$e->getMessage();
    }
});
