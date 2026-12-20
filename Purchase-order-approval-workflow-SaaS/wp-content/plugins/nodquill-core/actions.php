<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with nq_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['nq_form'] so the page re-renders with what was typed. */

function nq_fail($action,$message){
    $GLOBALS['nq_form']=['action'=>$action,'error'=>$message];
    return null;
}
function nq_error($action){
    $f=$GLOBALS['nq_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function nq_old($key,$default=''){
    return isset($GLOBALS['nq_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function nq_old_text($key,$default=''){
    return isset($GLOBALS['nq_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : $default;
}
function nq_done($url,$key){
    wp_safe_redirect(add_query_arg('done',$key,$url));
    exit;
}

const NQ_PUBLIC_ACTIONS=['signup','login','demo_book','vendor_ack'];
add_action('template_redirect',function(){
    if(get_query_var('nq_app') && !is_user_logged_in()){
        wp_safe_redirect(nq_url('login',['next'=>nq_app_url(get_query_var('nq_app')==='dashboard'?'':get_query_var('nq_app'),(int)get_query_var('nq_id'))]));
        exit;
    }
    if(is_user_logged_in() && nq_org()){
        if(get_query_var('nq_app')==='export')nq_export();
        if(get_query_var('nq_app')==='file')nq_app_file();
    }
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['nq_action']))return;
    $action=nq_post('nq_action');
    if(!wp_verify_nonce($_POST['nq_nonce']??'','nq_form'))return nq_fail($action,'This form expired. Reload the page and try again.');
    if(in_array($action,NQ_PUBLIC_ACTIONS,true)){
        $fn='nq_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return nq_fail($action,'Log in to continue.');
    if($action==='org_create')return nq_do_org_create();
    if($action==='invite_accept')return nq_do_invite_accept();
    if(!nq_org())return nq_fail($action,'You are not part of a workspace yet.');
    $fn='nq_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn))return $fn();
    return nq_fail($action,'Unknown action.');
},5);
// An upload larger than post_max_size empties $_POST entirely. Catch it so the page can say what happened.
add_action('template_redirect',function(){
    if($_SERVER['REQUEST_METHOD']==='POST' && empty($_POST) && (int)($_SERVER['CONTENT_LENGTH']??0)>0){
        nq_fail(get_query_var('nq_app')==='order'?'po_receive':'po_save','That file is larger than '.nq_size_label(nq_upload_limit()).'. Save it as a smaller PDF or photo and try again.');
    }
},4);

/* Authentication */
function nq_password_ok($pass){ return strlen($pass)>=10; }
function nq_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('nq_invite_'.$token);
    $inv=$org?(nq_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function nq_join($uid,$invite,$token){
    update_user_meta($uid,'nq_org',$invite['org']);
    update_user_meta($uid,'nq_role',$invite['role']);
    $all=nq_pending_invites($invite['org']);
    unset($all[$token]);
    nq_set($invite['org'],'invites',$all);
    delete_option('nq_invite_'.$token);
    $u=get_userdata($uid);
    nq_alert($invite['org'],'team',$u->display_name.' joined the workspace as '.NQ_ROLES[$invite['role']][0].'.','admins');
}
function nq_do_signup(){
    if(nq_post('website')!=='')return nq_fail('signup','Sign-up could not be completed.');
    $name=nq_post('your_name');
    $email=sanitize_email(nq_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=nq_post('invite');
    $invite=nq_find_invite($token);
    if(mb_strlen($name)<2)return nq_fail('signup','Enter your name.');
    if(!is_email($email))return nq_fail('signup','Enter a valid work email.');
    if(email_exists($email))return nq_fail('signup','That email already has an account. Log in instead.');
    if(!nq_password_ok($pass))return nq_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return nq_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=nq_post('company');
        if(mb_strlen($company)<2)return nq_fail('signup','Enter your business name.');
        if(!isset(NQ_SIZES[nq_post('team_size')]))return nq_fail('signup','Choose your team size.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'nq_member']);
    if(is_wp_error($uid))return nq_fail('signup',$uid->get_error_message());
    if($invite)nq_join($uid,$invite,$token);
    else{
        $org=nq_create_org($company,$uid,nq_post('team_size'));
        if(nq_post('plan')==='business')nq_set($org,'plan','business'); // Business sign-ups trial the plan they picked.
    }
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    nq_done(nq_app_url(),$invite?'joined':'welcome');
}
function nq_do_login(){
    $email=nq_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return nq_fail('login','That email and password don\'t match an account.');
    // wp_validate_redirect() passes an empty string straight through, so fall back explicitly.
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    $next=$next!==''?wp_validate_redirect($next,nq_app_url()):nq_app_url();
    if(user_can($signed,'manage_options') && !nq_org($signed->ID))$next=admin_url('admin.php?page=nodquill');
    wp_safe_redirect($next);
    exit;
}
function nq_do_org_create(){
    if(nq_org())return nq_fail('org_create','You already belong to a workspace.');
    $company=nq_post('company');
    if(mb_strlen($company)<2)return nq_fail('org_create','Enter your business name.');
    nq_create_org($company,get_current_user_id(),isset(NQ_SIZES[nq_post('team_size')])?nq_post('team_size'):'1-10');
    nq_done(nq_app_url(),'welcome');
}
function nq_do_invite_accept(){
    $token=nq_post('invite');
    $invite=nq_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return nq_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(nq_org())return nq_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return nq_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    nq_join($u->ID,$invite,$token);
    nq_done(nq_app_url(),'joined');
}

/* Purchase orders */
function nq_po_for_action($perm='po.view'){
    $p=nq_get('po',(int)nq_post('po_id'));
    return $p && nq_can_po($p,$perm)?$p:null;
}
// Reads the line item rows. Blank rows are dropped; a row with a description needs a quantity and a price.
function nq_posted_lines(&$error){
    $desc=nq_post_list('line_desc');$sku=nq_post_list('line_sku');$qty=nq_post_list('line_qty');$price=nq_post_list('line_price');
    $lines=[];
    foreach($desc as $i=>$d){
        $d=mb_substr(trim($d),0,200);
        $q=nq_amount($qty[$i]??'');$p=nq_amount($price[$i]??'');
        if($d==='' && ($qty[$i]??'')==='' && ($price[$i]??'')==='')continue;
        if($d===''){$error='Line '.($i+1).' needs a description.';return [];}
        if($q===null || $q<=0){$error='Enter a quantity above zero for "'.$d.'".';return [];}
        if($p===null || $p<0){$error='Enter a unit price for "'.$d.'".';return [];}
        $lines[]=['desc'=>$d,'sku'=>mb_substr(trim($sku[$i]??''),0,40),'qty'=>$q,'price'=>$p,'got'=>0];
    }
    if(count($lines)>50){$error='Keep an order to 50 lines or fewer.';return [];}
    return $lines;
}
function nq_do_po_save(){
    $org=nq_org();
    $uid=get_current_user_id();
    $id=(int)nq_post('po_id');
    $po=$id?nq_get('po',$id):null;
    $submit=nq_post('intent')==='submit';
    if($id){
        if(!$po || !nq_can_po($po,'po.edit'))return nq_fail('po_save','You can\'t edit this order.');
        if(!in_array(nq_status($po),['draft','changes'],true))return nq_fail('po_save','Only drafts and returned orders can be edited.');
    }else{
        if(!nq_can('po.create'))return nq_fail('po_save','Your role can\'t raise purchase orders.');
        if(!nq_po_room($org))return nq_fail('po_save','Starter includes '.nq_limit($org,'pos').' purchase orders a month. Upgrade for unlimited orders.');
    }
    $title=nq_post('item_title');
    $vendor=nq_get('vendor',(int)nq_post('vendor_id'));
    $dept=nq_post('department');
    $cat=nq_post('category');
    $need=nq_post('needed_by');
    $tax=nq_amount(nq_post('tax','0'));
    $ship=nq_amount(nq_post('shipping','0'));
    if(mb_strlen($title)<3)return nq_fail('po_save','Say what this order is for, such as "Grain for the October brew schedule".');
    if(!$vendor)return nq_fail('po_save','Choose a vendor, or add one first.');
    if(!isset(nq_departments($org)[$dept]))return nq_fail('po_save','Choose a department.');
    if(!in_array($cat,NQ_CATEGORIES,true))return nq_fail('po_save','Choose a category.');
    if($need!=='' && !nq_date($need))return nq_fail('po_save','The needed-by date isn\'t a real date.');
    if($tax===null || $tax<0 || $tax>30)return nq_fail('po_save','Sales tax must be a percentage from 0 to 30.');
    if($ship===null || $ship<0)return nq_fail('po_save','Shipping must be zero or more.');
    $err='';
    $lines=nq_posted_lines($err);
    if($err)return nq_fail('po_save',$err);
    if($submit && !$lines)return nq_fail('po_save','Add at least one line before sending the order for approval.');
    $fields=['vendor'=>$vendor->ID,'dept'=>$dept,'category'=>$cat,'needed_by'=>$need,'ship_to'=>mb_substr(nq_post_text('ship_to'),0,300),'notes'=>mb_substr(nq_post_text('notes'),0,1000),'reason'=>mb_substr(nq_post_text('reason'),0,1000),'tax'=>$tax,'shipping'=>$ship,'lines'=>$lines];
    if($po){
        wp_update_post(['ID'=>$po->ID,'post_title'=>wp_slash($title)]);
        foreach($fields as $k=>$v)nq_set($po,$k,$v);
        nq_history($po,'Edited, total '.nq_money(nq_total($po),true),$uid);
    }else{
        $id=nq_insert('po',$org,$title,$fields+['status'=>'draft','requester'=>$uid,'number'=>nq_next_number($org),'created'=>current_time('mysql')]);
        if(!$id)return nq_fail('po_save','The order couldn\'t be saved. Try again.');
        $po=get_post($id);
        nq_history($po,'Created as a draft',$uid);
    }
    if(!empty($_POST['remove_quote']) && is_array(nq_meta($po,'quote'))){
        nq_delete_file(nq_meta($po,'quote')['file']??'');
        nq_unset($po,'quote');
    }
    $file=nq_store_upload('quote_file',$org,$po->ID);
    if(is_string($file)){
        // The details are already saved, so go to the saved record rather than re-showing a form that would add it twice.
        set_transient('nq_upload_error_'.$uid,$file,5*MINUTE_IN_SECONDS);
        nq_done(nq_app_url('edit',$po->ID),'file_failed');
    }
    if($file){
        $old=nq_meta($po,'quote');
        if(is_array($old))nq_delete_file($old['file']??'');
        nq_set($po,'quote',$file);
        nq_history($po,'Attached the quote '.$file['name'],$uid);
    }
    if($submit)nq_submit($po);
    nq_done(nq_app_url('order',$po->ID),$submit?(nq_status($po)==='approved'?'auto':'submitted'):'saved');
}
// Builds the route and hands the order to the first approver. With no step to run, the order is approved at once.
function nq_submit($po){
    $org=(int)nq_meta($po,'org');
    $uid=get_current_user_id();
    $chain=nq_build_chain($po);
    $now=current_time('mysql');
    if($chain)$chain[0]['since']=$now;
    nq_set($po,'chain',$chain);
    nq_set($po,'submitted_at',$now);
    nq_unset($po,'return_note');
    if(!$chain){
        nq_set($po,'status','approved');
        nq_set($po,'approved_at',$now);
        nq_history($po,'Sent for approval. Under every approval threshold, so approved automatically',$uid,'approved');
        nq_alert($org,'approved',nq_label($po).' for '.nq_money(nq_total($po)).' was approved automatically.','po',['po'=>$po->ID]);
        return;
    }
    nq_set($po,'status','pending');
    nq_history($po,'Sent for approval: '.implode(', then ',array_map(fn($s)=>$s['name'],$chain)),$uid,'submitted');
    if($note=nq_budget_note($org,(string)nq_meta($po,'dept'),nq_total($po)))nq_alert($org,'budget',nq_label($po).': '.$note,'admins',['po'=>$po->ID]);
    nq_notify_step(get_post($po->ID));
}
function nq_do_po_submit(){
    $po=nq_po_for_action('po.edit');
    if(!$po || !in_array(nq_status($po),['draft','changes'],true))return nq_fail('po_submit','This order can\'t be sent for approval.');
    if(!nq_lines($po))return nq_fail('po_submit','Add at least one line first.');
    nq_submit($po);
    nq_done(nq_app_url('order',$po->ID),nq_status(get_post($po->ID))==='approved'?'auto':'submitted');
}
function nq_do_po_withdraw(){
    $po=nq_po_for_action('po.edit');
    if(!$po || nq_status($po)!=='pending')return nq_fail('po_withdraw','Only an order waiting for approval can be pulled back.');
    nq_set($po,'status','draft');
    nq_set($po,'chain',[]);
    nq_history($po,'Pulled back to draft',get_current_user_id());
    nq_done(nq_app_url('order',$po->ID),'withdrawn');
}
// An approver signs the current step by typing their name. A step they also own next is signed in the same go.
function nq_do_po_approve(){
    $po=nq_get('po',(int)nq_post('po_id'));
    $uid=get_current_user_id();
    $org=nq_org();
    if(!$po || !nq_can_act($po,$uid))return nq_fail('po_decide','This order isn\'t waiting for you.');
    $sig=mb_substr(nq_post('signature'),0,80);
    if(mb_strlen($sig)<2)return nq_fail('po_decide','Type your name to sign.');
    $chain=nq_chain($po);
    $i=nq_current_step($po);
    $now=current_time('mysql');
    $note=mb_substr(nq_post_text('decision_note'),0,600);
    do{
        $chain[$i]=array_merge($chain[$i],['state'=>'approved','by'=>$uid,'at'=>$now,'sig'=>$sig,'note'=>$note]);
        nq_history($po,'Approved: '.$chain[$i]['name'].($note?'. "'.$note.'"':''),$uid,'approved');
        $i++;
        if(isset($chain[$i]))$chain[$i]['since']=$now;
        nq_set($po,'chain',$chain);
        $again=isset($chain[$i]) && in_array($uid,nq_step_signers($po,$chain[$i]),true) && str_starts_with($chain[$i]['who'],'u:') && (int)substr($chain[$i]['who'],2)===$uid;
    }while($again);
    $req=(int)nq_meta($po,'requester');
    if(nq_current_step($po)===null){
        nq_set($po,'status','approved');
        nq_set($po,'approved_at',$now);
        nq_history($po,'Fully approved after '.nq_duration(nq_hours_since((string)nq_meta($po,'submitted_at'))),0,'approved');
        nq_alert($org,'approved',nq_label($po).' for '.nq_money(nq_total($po)).' is approved and ready to send to '.nq_name((int)nq_meta($po,'vendor')).'.','po',['po'=>$po->ID]);
        if($req!==$uid)nq_mail_user($req,nq_number($po).' is approved',nq_label($po).' for '.nq_money(nq_total($po)).' is approved.',nq_app_url('order',$po->ID),$org);
        nq_done(nq_app_url('order',$po->ID),'approved');
    }
    nq_notify_step(get_post($po->ID));
    nq_done(nq_app_url('order',$po->ID),'step_approved');
}
// "Return" sends the order back to the requester to fix; "reject" closes it.
function nq_do_po_return(){ nq_decline('changes'); }
function nq_do_po_reject(){ nq_decline('rejected'); }
function nq_decline($to){
    $po=nq_get('po',(int)nq_post('po_id'));
    $uid=get_current_user_id();
    $org=nq_org();
    if(!$po || !nq_can_act($po,$uid))return nq_fail('po_decide','This order isn\'t waiting for you.');
    $note=mb_substr(nq_post_text('decision_note'),0,600);
    if(mb_strlen(trim($note))<3)return nq_fail('po_decide',$to==='changes'?'Say what needs to change.':'Give a reason so the requester knows why.');
    $chain=nq_chain($po);
    $i=nq_current_step($po);
    $chain[$i]=array_merge($chain[$i],['state'=>$to==='changes'?'returned':'rejected','by'=>$uid,'at'=>current_time('mysql'),'note'=>$note]);
    nq_set($po,'chain',$chain);
    nq_set($po,'status',$to);
    nq_set($po,'return_note',$note);
    $who=wp_get_current_user()->display_name;
    nq_history($po,($to==='changes'?'Returned for changes: ':'Rejected: ').'"'.$note.'"',$uid,$to==='changes'?'returned':'rejected');
    $req=(int)nq_meta($po,'requester');
    nq_alert($org,$to==='changes'?'changes':'rejected',$who.($to==='changes'?' asked for changes to ':' rejected ').nq_label($po).': "'.$note.'"',(string)$req,['po'=>$po->ID]);
    nq_mail_user($req,($to==='changes'?'Changes requested on ':'Rejected: ').nq_number($po),$who.($to==='changes'?' asked for changes to ':' rejected ').nq_label($po).".\n\n\"".$note.'"',nq_app_url('order',$po->ID),$org);
    nq_done(nq_app_url('order',$po->ID),$to==='changes'?'returned':'rejected');
}
// Sending an approved order creates the vendor's private link and, when the vendor has an email, sends it.
function nq_do_po_issue(){
    $po=nq_po_for_action('po.issue');
    $org=nq_org();
    if(!$po || nq_status($po)!=='approved')return nq_fail('po_issue','Only an approved order can be sent to the vendor.');
    nq_set($po,'token',nq_token(32));
    nq_set($po,'status','issued');
    nq_set($po,'issued_at',current_time('mysql'));
    $vendor=(int)nq_meta($po,'vendor');
    $email=(string)nq_meta($vendor,'email');
    $sent=false;
    if(nq_post('send')==='1' && is_email($email)){
        $sent=nq_mail($email,'Purchase order '.nq_number($po).' from '.nq_name($org),'Hello'.(nq_meta($vendor,'contact')?' '.strtok((string)nq_meta($vendor,'contact'),' '):'').",\n\n".nq_name($org).' has sent you purchase order '.nq_number($po).' for '.nq_money(nq_total($po),true).'. Open it, print it or acknowledge it here. No account is needed:',nq_vendor_url($po),$org);
    }
    nq_history($po,'Sent to '.nq_name($vendor).($sent?' by email ('.$email.')':'. Link ready to share'),get_current_user_id(),'issued');
    nq_alert($org,'issued',nq_label($po).' was sent to '.nq_name($vendor).'.','po',['po'=>$po->ID]);
    nq_done(nq_app_url('order',$po->ID),$sent?'issued_mail':'issued');
}
function nq_do_po_relink(){
    $po=nq_po_for_action('po.issue');
    if(!$po || !in_array(nq_status($po),['issued','partial'],true))return nq_fail('po_issue','This order has no vendor link.');
    nq_set($po,'token',nq_token(32));
    nq_history($po,'Vendor link replaced. The old link no longer works',get_current_user_id());
    nq_done(nq_app_url('order',$po->ID),'relinked');
}
// Receiving: each line records how many arrived. A full delivery moves the order to Received.
function nq_do_po_receive(){
    $po=nq_po_for_action('po.receive');
    if(!$po || !in_array(nq_status($po),['issued','partial','approved'],true))return nq_fail('po_receive','This order isn\'t waiting for a delivery.');
    $got=nq_post_list('got');
    $lines=nq_lines($po);
    $changed=[];$full=true;
    foreach($lines as $i=>$l){
        $n=nq_amount($got[$i]??'');
        if($n===null)$n=(float)($l['got']??0);
        if($n<0 || $n>(float)$l['qty']*2)return nq_fail('po_receive','Check the quantity received for "'.$l['desc'].'".');
        if($n!=(float)($l['got']??0))$changed[]=$l['desc'].': '.rtrim(rtrim(number_format($n,2),'0'),'.').' of '.rtrim(rtrim(number_format((float)$l['qty'],2),'0'),'.');
        $lines[$i]['got']=$n;
        if($n<(float)$l['qty'])$full=false;
    }
    if(!$changed)return nq_fail('po_receive','Change at least one received quantity.');
    nq_set($po,'lines',$lines);
    $st=$full?'received':'partial';
    nq_set($po,'status',$st);
    if($full)nq_set($po,'received_at',current_time('mysql'));
    nq_history($po,($full?'Received in full. ':'Partly received. ').implode('; ',$changed),get_current_user_id(),'received');
    nq_alert(nq_org(),'received',wp_get_current_user()->display_name.($full?' received all of ':' received part of ').nq_label($po).'.','po',['po'=>$po->ID]);
    nq_done(nq_app_url('order',$po->ID).'#receive',$full?'received':'partial');
}
// The vendor's bill, checked against what arrived. Inside the tolerance the order can be closed.
function nq_do_po_invoice(){
    $po=nq_po_for_action('po.receive');
    if(!$po || !nq_can('po.receive') || !in_array(nq_status($po),['issued','partial','received'],true))return nq_fail('po_invoice','Your role can\'t record invoices for this order.');
    $no=mb_substr(nq_post('invoice_no'),0,40);
    $amt=nq_amount(nq_post('invoice_amount'));
    $date=nq_post('invoice_date');
    if(mb_strlen($no)<1)return nq_fail('po_invoice','Enter the invoice number.');
    if($amt===null || $amt<0)return nq_fail('po_invoice','Enter the invoice total.');
    if($date!=='' && !nq_date($date))return nq_fail('po_invoice','The invoice date isn\'t a real date.');
    $file=nq_store_upload('invoice_upload',nq_org(),$po->ID);
    if(is_string($file))return nq_fail('po_invoice',$file);
    if($file){$old=nq_meta($po,'invoice_file');if(is_array($old))nq_delete_file($old['file']??'');nq_set($po,'invoice_file',$file);}
    nq_set($po,'invoice',['no'=>$no,'amount'=>$amt,'date'=>$date,'by'=>get_current_user_id(),'at'=>current_time('mysql')]);
    $m=nq_match(get_post($po->ID));
    nq_history($po,'Invoice '.$no.' recorded for '.nq_money($amt,true).'. '.($m['ok']?'Matches what was received':'Differs from what was received by '.nq_money($m['diff'],true)),get_current_user_id(),$m['ok']?'matched':'held');
    if(!$m['ok'])nq_alert(nq_org(),'held','Invoice '.$no.' for '.nq_label($po).' is '.nq_money(abs($m['diff']),true).($m['diff']>0?' more':' less').' than what was received. Check it before paying.','admins',['po'=>$po->ID]);
    nq_done(nq_app_url('order',$po->ID).'#match',$m['ok']?'matched':'held');
}
function nq_do_po_close(){
    $po=nq_po_for_action('po.receive');
    if(!$po || !nq_can('po.receive') || nq_status($po)!=='received')return nq_fail('po_invoice','Only a fully received order can be closed.');
    $m=nq_match($po);
    if(!$m)return nq_fail('po_invoice','Record the vendor\'s invoice first.');
    if(!$m['ok'] && nq_post('override')!=='1')return nq_fail('po_invoice','The invoice doesn\'t match. Tick "Close anyway" if the difference is agreed.');
    nq_set($po,'status','closed');
    nq_set($po,'closed_at',current_time('mysql'));
    nq_history($po,'Closed'.($m['ok']?'':' with an agreed difference of '.nq_money($m['diff'],true)),get_current_user_id(),'closed');
    nq_done(nq_app_url('order',$po->ID),'closed');
}
function nq_do_po_cancel(){
    $po=nq_get('po',(int)nq_post('po_id'));
    if(!$po)return nq_fail('po_cancel','This order no longer exists.');
    $st=nq_status($po);
    $own=(int)nq_meta($po,'requester')===get_current_user_id();
    $ok=nq_can_po($po,'po.cancel') && in_array($st,['approved','issued','partial'],true);
    $ok=$ok || (($own || nq_can('po.edit')) && in_array($st,['draft','changes','pending'],true) && nq_can_po($po,'po.view'));
    if(!$ok)return nq_fail('po_cancel','You can\'t cancel this order.');
    $note=mb_substr(nq_post_text('cancel_note'),0,400);
    if(in_array($st,['issued','partial'],true) && mb_strlen(trim($note))<3)return nq_fail('po_cancel','Say why, so the vendor knows. They see this note on their link.');
    nq_set($po,'status','cancelled');
    nq_set($po,'cancel_note',$note);
    nq_history($po,'Cancelled'.($note?': "'.$note.'"':''),get_current_user_id(),'cancelled');
    if(in_array($st,['issued','partial'],true)){
        $email=(string)nq_meta((int)nq_meta($po,'vendor'),'email');
        if(is_email($email))nq_mail($email,'Cancelled: purchase order '.nq_number($po),nq_name(nq_org()).' cancelled purchase order '.nq_number($po).".\n\n\"".$note.'"',nq_vendor_url($po),nq_org());
    }
    nq_alert(nq_org(),'cancelled',wp_get_current_user()->display_name.' cancelled '.nq_label($po).'.','po',['po'=>$po->ID]);
    nq_done(nq_app_url('order',$po->ID),'cancelled');
}
function nq_do_po_copy(){
    $po=nq_po_for_action('po.view');
    $org=nq_org();
    if(!$po || !nq_can('po.create'))return nq_fail('po_copy','You can\'t copy this order.');
    if(!nq_po_room($org))return nq_fail('po_copy','Starter includes '.nq_limit($org,'pos').' purchase orders a month. Upgrade for unlimited orders.');
    $lines=array_map(fn($l)=>array_merge($l,['got'=>0]),nq_lines($po));
    $meta=['status'=>'draft','requester'=>get_current_user_id(),'number'=>nq_next_number($org),'created'=>current_time('mysql'),'lines'=>$lines];
    foreach(['vendor','dept','category','ship_to','notes','reason','tax','shipping'] as $k)$meta[$k]=nq_meta($po,$k);
    $id=nq_insert('po',$org,nq_name($po->ID),$meta);
    nq_history($id,'Copied from '.nq_number($po),get_current_user_id());
    nq_done(nq_app_url('edit',$id),'copied');
}
function nq_do_po_delete(){
    $po=nq_po_for_action('po.edit');
    if(!$po || !in_array(nq_status($po),['draft','changes','cancelled','rejected'],true) || ((int)nq_meta($po,'requester')!==get_current_user_id() && !nq_can('po.cancel')))return nq_fail('po_delete','Only drafts, rejected and cancelled orders can be deleted.');
    if(nq_status($po)!=='draft' && !nq_can('po.cancel'))return nq_fail('po_delete','Only finance admins and owners delete orders that went through approval.');
    wp_delete_post($po->ID,true);
    nq_done(nq_app_url('orders'),'deleted');
}
function nq_do_po_comment(){
    $po=nq_po_for_action('po.view');
    $note=nq_post_text('comment');
    if(!$po)return nq_fail('po_comment','You can\'t comment on this order.');
    if(mb_strlen(trim($note))<1)return nq_fail('po_comment','Write a comment first.');
    nq_history($po,mb_substr($note,0,1000),get_current_user_id(),'note');
    $req=(int)nq_meta($po,'requester');
    if($req!==get_current_user_id())nq_alert(nq_org(),'comment',wp_get_current_user()->display_name.' commented on '.nq_label($po).'.',(string)$req,['po'=>$po->ID]);
    nq_done(nq_app_url('order',$po->ID).'#activity','commented');
}

/* The vendor's page: no account, only the 32-character link. */
function nq_vendor_po($token=null){
    $token??=(string)get_query_var('nq_po');
    if(!preg_match('/^[A-Za-z0-9]{32}$/',$token))return null;
    $found=get_posts(['post_type'=>'nq_po','post_status'=>'private','numberposts'=>1,'meta_query'=>[['key'=>'_nq_token','value'=>$token]]]);
    $po=$found[0]??null;
    return $po && hash_equals((string)nq_meta($po,'token'),$token)?$po:null;
}
function nq_do_vendor_ack(){
    $po=nq_vendor_po();
    if(!$po || !in_array(nq_status($po),['issued','partial'],true))return nq_fail('vendor_ack','This order can no longer be acknowledged.');
    if(nq_meta($po,'ack'))return nq_fail('vendor_ack','This order was already acknowledged.');
    $name=mb_substr(nq_post('ack_name'),0,80);
    $ship=nq_post('ship_date');
    if(mb_strlen($name)<2)return nq_fail('vendor_ack','Enter your name.');
    if(!nq_date($ship) || $ship<nq_today())return nq_fail('vendor_ack','Pick the date you expect to ship, from today on.');
    $org=(int)nq_meta($po,'org');
    nq_set($po,'ack',['name'=>$name,'ship'=>$ship,'note'=>mb_substr(nq_post_text('ack_note'),0,500),'at'=>current_time('mysql'),'ip'=>sanitize_text_field($_SERVER['REMOTE_ADDR']??'')]);
    nq_history($po,$name.' at '.nq_name((int)nq_meta($po,'vendor')).' acknowledged the order and expects to ship '.nq_date_label($ship,'M j'),0,'ack');
    nq_alert($org,'ack',nq_name((int)nq_meta($po,'vendor')).' acknowledged '.nq_label($po).' and expects to ship '.nq_date_label($ship).'.','po',['po'=>$po->ID]);
    nq_done(nq_vendor_url($po),'ack');
}

/* Vendors */
function nq_do_vendor_save(){
    $org=nq_org();
    if(!nq_can('vendors.edit'))return nq_fail('vendor_save','Your role can\'t add or edit vendors. Ask a finance admin.');
    $id=(int)nq_post('vendor_id');
    $v=$id?nq_get('vendor',$id):null;
    if($id && !$v)return nq_fail('vendor_save','That vendor no longer exists.');
    $name=nq_post('vendor_name');
    $email=sanitize_email(nq_post('vendor_email'));
    $terms=nq_post('terms');
    if(mb_strlen($name)<2)return nq_fail('vendor_save','Enter the vendor\'s name.');
    if(nq_post('vendor_email')!=='' && !is_email($email))return nq_fail('vendor_save','The vendor email doesn\'t look right.');
    if(!in_array($terms,NQ_TERMS,true))return nq_fail('vendor_save','Choose payment terms.');
    foreach(nq_vendors($org) as $x)if($x->ID!==$id && strcasecmp(nq_name($x->ID),$name)===0)return nq_fail('vendor_save','A vendor called '.$name.' already exists.');
    $fields=['contact'=>mb_substr(nq_post('contact'),0,80),'email'=>$email,'phone'=>mb_substr(nq_post('phone'),0,30),'terms'=>$terms,'address'=>mb_substr(nq_post_text('vendor_address'),0,300),'vnotes'=>mb_substr(nq_post_text('vendor_notes'),0,600),'category'=>in_array(nq_post('vendor_category'),NQ_CATEGORIES,true)?nq_post('vendor_category'):'Other'];
    if($v){
        wp_update_post(['ID'=>$v->ID,'post_title'=>wp_slash($name)]);
        foreach($fields as $k=>$val)nq_set($v,$k,$val);
    }else{
        $id=nq_insert('vendor',$org,$name,$fields);
        if(!$id)return nq_fail('vendor_save','The vendor couldn\'t be saved.');
    }
    $back=nq_post('back');
    if($back==='new')nq_done(nq_app_url('new',0,['vendor'=>$id]),'vendor_added');
    nq_done(nq_app_url('vendor',$id),$v?'vendor_saved':'vendor_added');
}
function nq_do_vendor_archive(){
    $v=nq_get('vendor',(int)nq_post('vendor_id'));
    if(!$v || !nq_can('vendors.edit'))return nq_fail('vendor_save','You can\'t change this vendor.');
    $off=!nq_meta($v,'archived');
    if($off)nq_set($v,'archived',1);else nq_unset($v,'archived');
    nq_done(nq_app_url('vendor',$v->ID),$off?'vendor_archived':'vendor_restored');
}

/* Approval rules */
function nq_do_rule_save(){
    $org=nq_org();
    if(!nq_can('rules.edit'))return nq_fail('rule_save','Your role can\'t change approval rules.');
    $rules=nq_rules($org);
    $id=nq_post('rule_id');
    if($id!=='' && !isset($rules[$id]))return nq_fail('rule_save','That step no longer exists.');
    $name=mb_substr(nq_post('rule_name'),0,40);
    $min=nq_amount(nq_post('min'));
    $dept=nq_post('rule_dept');
    $who=nq_post('who');
    if(mb_strlen($name)<2)return nq_fail('rule_save','Name the step, such as "Finance review".');
    if($min===null || $min<0)return nq_fail('rule_save','Enter the amount from which this step applies. Use 0 for every order.');
    if($dept!=='' && !isset(nq_departments($org)[$dept]))return nq_fail('rule_save','Choose a department or "Every department".');
    if(str_starts_with($who,'u:')){
        $u=(int)substr($who,2);
        if(!nq_is_member_of($u,$org) || !nq_can('po.approve',$u))return nq_fail('rule_save','That person can\'t approve orders. Make them an approver first.');
    }elseif(!isset(NQ_APPROVERS[$who]))return nq_fail('rule_save','Choose who approves this step.');
    $on=$id!==''?(int)$rules[$id]['on']:1;
    $cap=nq_limit($org,'steps');
    if($on && $cap && count(array_filter($rules,fn($r)=>!empty($r['on']) && $r['id']!==$id))>=$cap){
        if($id==='')$on=0;
    }
    $id=$id!==''?$id:'s'.strtolower(nq_token(6));
    $rules[$id]=['id'=>$id,'name'=>$name,'min'=>$min,'dept'=>$dept,'who'=>$who,'on'=>$on];
    nq_set($org,'rules',$rules);
    nq_done(nq_app_url('rules'),$on?'rule_saved':'rule_saved_off');
}
function nq_do_rule_toggle(){
    $org=nq_org();
    if(!nq_can('rules.edit'))return nq_fail('rule_save','Your role can\'t change approval rules.');
    $rules=nq_rules($org);
    $id=nq_post('rule_id');
    if(!isset($rules[$id]))return nq_fail('rule_save','That step no longer exists.');
    $turn_on=empty($rules[$id]['on']);
    if($turn_on && nq_limit($org,'steps') && count(nq_active_rules($org))>=nq_limit($org,'steps'))return nq_fail('rule_save','Starter runs one approval step. Turn the other one off, or upgrade for multi-step rules.');
    $rules[$id]['on']=$turn_on?1:0;
    nq_set($org,'rules',$rules);
    nq_done(nq_app_url('rules'),$turn_on?'rule_on':'rule_off');
}
function nq_do_rule_move(){
    $org=nq_org();
    if(!nq_can('rules.edit'))return nq_fail('rule_save','Your role can\'t change approval rules.');
    $rules=nq_rules($org);
    $keys=array_keys($rules);
    $i=array_search(nq_post('rule_id'),$keys,true);
    if($i===false)return nq_fail('rule_save','That step no longer exists.');
    $j=nq_post('dir')==='up'?$i-1:$i+1;
    if($j<0 || $j>=count($keys))nq_done(nq_app_url('rules'),'rule_moved');
    [$keys[$i],$keys[$j]]=[$keys[$j],$keys[$i]];
    $out=[];
    foreach($keys as $k)$out[$k]=$rules[$k];
    nq_set($org,'rules',$out);
    nq_done(nq_app_url('rules'),'rule_moved');
}
function nq_do_rule_delete(){
    $org=nq_org();
    if(!nq_can('rules.edit'))return nq_fail('rule_save','Your role can\'t change approval rules.');
    $rules=nq_rules($org);
    unset($rules[nq_post('rule_id')]);
    nq_set($org,'rules',$rules);
    nq_done(nq_app_url('rules'),'rule_deleted');
}

/* Departments and budgets */
function nq_do_dept_save(){
    $org=nq_org();
    if(!nq_can('budgets.edit'))return nq_fail('dept_save','Your role can\'t change departments.');
    $names=nq_post_list('dept_name');$budgets=nq_post_list('dept_budget');$heads=nq_post_list('dept_head');$was=nq_post_list('dept_was');
    $old=nq_departments($org);
    $new=[];$renames=[];
    foreach($names as $i=>$n){
        $n=mb_substr(trim($n),0,40);
        if($n==='')continue;
        if(isset($new[$n]))return nq_fail('dept_save','Two departments are called '.$n.'.');
        $b=nq_amount($budgets[$i]??'0');
        if($b===null || $b<0)return nq_fail('dept_save','Enter a budget of zero or more for '.$n.'.');
        $h=(int)($heads[$i]??0);
        if($h && (!nq_is_member_of($h,$org) || !nq_can('po.approve',$h)))return nq_fail('dept_save','The head of '.$n.' must be someone who can approve orders.');
        $new[$n]=['budget'=>nq_limit($org,'budgets')?$b:(float)($old[$was[$i]??'']['budget']??0),'head'=>$h];
        if(($was[$i]??'')!=='' && $was[$i]!==$n && isset($old[$was[$i]]))$renames[$was[$i]]=$n;
    }
    if(!$new)return nq_fail('dept_save','Keep at least one department.');
    if(count($new)>30)return nq_fail('dept_save','Keep 30 departments or fewer.');
    foreach(nq_posts('po',$org) as $p){
        $d=(string)nq_meta($p,'dept');
        if(isset($renames[$d])){nq_set($p,'dept',$renames[$d]);continue;}
        if(!isset($new[$d]) && in_array(nq_status($p),NQ_OPEN,true))return nq_fail('dept_save','"'.$d.'" still has open orders, such as '.nq_number($p).'. Keep it until they close.');
    }
    $rules=nq_rules($org);
    foreach($rules as $k=>$r)if($r['dept']!=='' && isset($renames[$r['dept']]))$rules[$k]['dept']=$renames[$r['dept']];
    nq_set($org,'rules',$rules);
    nq_set($org,'departments',$new);
    nq_done(nq_app_url('budgets'),'depts');
}

/* Team */
function nq_do_team_invite(){
    $org=nq_org();
    if(!nq_can('team.manage'))return nq_fail('team_invite','Your role can\'t invite teammates.');
    $email=sanitize_email(nq_post('invite_email'));
    $role=nq_post('role');
    if(!is_email($email))return nq_fail('team_invite','Enter a valid email.');
    if(!isset(NQ_ROLES[$role]))return nq_fail('team_invite','Choose a role.');
    if($role==='owner' && nq_role()!=='owner')return nq_fail('team_invite','Only an owner can invite another owner.');
    foreach(nq_members($org) as $m)if(strcasecmp($m->user_email,$email)===0)return nq_fail('team_invite','That person is already on the team.');
    foreach(nq_pending_invites($org) as $i)if(strcasecmp($i['email'],$email)===0)return nq_fail('team_invite','That person already has an invite.');
    if(nq_limit($org,'seats') && nq_seats_used($org)>=nq_limit($org,'seats'))return nq_fail('team_invite','Your plan includes '.nq_limit($org,'seats').' teammates, counting open invites. Upgrade to add more.');
    $existing=get_user_by('email',$email);
    if($existing && nq_org($existing->ID))return nq_fail('team_invite','That email already belongs to another workspace.');
    $token=nq_token(24);
    $all=nq_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'by'=>get_current_user_id(),'at'=>current_time('mysql')];
    nq_set($org,'invites',$all);
    update_option('nq_invite_'.$token,$org,false);
    nq_mail($email,wp_get_current_user()->display_name.' invited you to '.nq_name($org),wp_get_current_user()->display_name.' invited you to join '.nq_name($org).' on Nodquill as '.NQ_ROLES[$role][0].'. Nodquill routes purchase orders to the right people for approval and sends them to vendors.',nq_url('signup',['invite'=>$token]),$org);
    nq_done(nq_app_url('team'),'invited');
}
function nq_do_invite_cancel(){
    $org=nq_org();
    if(!nq_can('team.manage'))return nq_fail('team_invite','Your role can\'t change invites.');
    $all=nq_pending_invites($org);
    $token=nq_post('token');
    if(isset($all[$token])){unset($all[$token]);nq_set($org,'invites',$all);delete_option('nq_invite_'.$token);}
    nq_done(nq_app_url('team'),'invite_cancelled');
}
function nq_owner_count($org){ return count(array_filter(nq_members($org),fn($m)=>nq_role($m->ID)==='owner')); }
// Where someone is named in a rule or as a department head, they must keep the right to approve.
function nq_role_blockers($org,$uid){
    $out=[];
    foreach(nq_rules($org) as $r)if($r['who']==='u:'.$uid)$out[]='the "'.$r['name'].'" step';
    foreach(nq_departments($org) as $n=>$d)if((int)$d['head']===(int)$uid)$out[]='head of '.$n;
    return $out;
}
function nq_do_member_role(){
    $org=nq_org();
    $uid=(int)nq_post('member');
    $role=nq_post('role');
    if(!nq_can('team.manage'))return nq_fail('team_role','Your role can\'t change roles.');
    if(!nq_is_member_of($uid,$org) || !isset(NQ_ROLES[$role]))return nq_fail('team_role','Choose a teammate and a role.');
    if(nq_role()!=='owner' && ($role==='owner' || nq_role($uid)==='owner'))return nq_fail('team_role','Only an owner can change an owner\'s role or make someone an owner.');
    if(nq_role($uid)==='owner' && $role!=='owner' && nq_owner_count($org)<=1)return nq_fail('team_role','A workspace needs at least one owner. Make someone else an owner first.');
    if(!in_array('po.approve',NQ_ROLES[$role][2],true) && ($b=nq_role_blockers($org,$uid)))return nq_fail('team_role',nq_member_name($uid).' is named as '.implode(' and ',$b).'. Change that first, because a requester can\'t approve.');
    update_user_meta($uid,'nq_role',$role);
    nq_alert($org,'team','Your role is now '.NQ_ROLES[$role][0].'.',(string)$uid);
    nq_done(nq_app_url('team'),'role');
}
function nq_do_member_remove(){
    $org=nq_org();
    $uid=(int)nq_post('member');
    if(!nq_can('team.manage'))return nq_fail('team_role','Your role can\'t remove teammates.');
    if(!nq_is_member_of($uid,$org))return nq_fail('team_role','That person isn\'t on the team.');
    if($uid===get_current_user_id())return nq_fail('team_role','You can\'t remove yourself.');
    if(nq_role($uid)==='owner' && nq_role()!=='owner')return nq_fail('team_role','Only an owner can remove an owner.');
    if(nq_role($uid)==='owner' && nq_owner_count($org)<=1)return nq_fail('team_role','A workspace needs at least one owner.');
    if($b=nq_role_blockers($org,$uid))return nq_fail('team_role',nq_member_name($uid).' is named as '.implode(' and ',$b).'. Change that first.');
    $name=nq_member_name($uid);
    foreach(nq_posts('po',$org,['fields'=>'ids','meta_query'=>[['key'=>'_nq_requester','value'=>$uid]]]) as $p)nq_set($p,'requester',get_current_user_id());
    foreach(['nq_org','nq_role','nq_seen_alert','nq_mute','nq_away_until','nq_delegate'] as $k)delete_user_meta($uid,$k);
    foreach(nq_members($org) as $m)if((int)get_user_meta($m->ID,'nq_delegate',true)===$uid){delete_user_meta($m->ID,'nq_delegate');delete_user_meta($m->ID,'nq_away_until');}
    nq_alert($org,'team',$name.' was removed from the workspace. Their orders now belong to '.wp_get_current_user()->display_name.'.','admins');
    nq_done(nq_app_url('team'),'removed');
}

/* Settings, profile and alerts */
function nq_do_settings_save(){
    $org=nq_org();
    if(!nq_can('settings.edit'))return nq_fail('settings_save','Your role can\'t change settings.');
    $name=nq_post('org_name');
    if(mb_strlen($name)<2)return nq_fail('settings_save','Enter the workspace name.');
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($name)]);
    nq_set($org,'address',mb_substr(nq_post_text('address'),0,300));
    if(nq_limit($org,'brand')){
        $prefix=strtoupper(nq_post('prefix'));
        if(!preg_match('/^[A-Z0-9]{1,6}$/',$prefix))return nq_fail('settings_save','The PO prefix can have 1 to 6 letters and numbers.');
        $sla=(int)nq_post('sla');
        if($sla<1 || $sla>168)return nq_fail('settings_save','The approval deadline must be between 1 and 168 hours.');
        nq_set($org,'prefix',$prefix);
        nq_set($org,'sla',$sla);
        if(in_array(nq_post('color'),NQ_COLORS,true))nq_set($org,'color',nq_post('color'));
        nq_set($org,'terms_text',mb_substr(nq_post_text('terms_text'),0,1200));
    }
    nq_done(nq_app_url('settings'),'settings');
}
function nq_do_profile_save(){
    $uid=get_current_user_id();
    $org=nq_org();
    $name=nq_post('display_name');
    if(mb_strlen($name)<2)return nq_fail('profile_save','Enter your name.');
    $away=nq_post('away_until');
    $to=(int)nq_post('delegate');
    if(nq_limit($org,'delegate') && nq_can('po.approve')){
        if($away!==''){
            if(!nq_date($away) || $away<nq_today())return nq_fail('profile_save','Pick the last day you\'re away, from today on.');
            if(!$to || $to===$uid || !nq_is_member_of($to,$org) || !nq_can('po.approve',$to))return nq_fail('profile_save','Choose a teammate who can approve orders to cover for you.');
            if((int)get_user_meta($to,'nq_delegate',true)===$uid && (string)get_user_meta($to,'nq_away_until',true)>=nq_today())return nq_fail('profile_save',nq_member_name($to).' is away and handing approvals to you. Pick someone else.');
            if(get_user_meta($uid,'nq_away_until',true)!==$away || (int)get_user_meta($uid,'nq_delegate',true)!==$to)nq_alert($org,'delegate',$name.' is away until '.nq_date_label($away).'. Their approvals go to you.',(string)$to);
            update_user_meta($uid,'nq_away_until',$away);
            update_user_meta($uid,'nq_delegate',$to);
        }else{
            delete_user_meta($uid,'nq_away_until');
            delete_user_meta($uid,'nq_delegate');
        }
    }
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'first_name'=>strtok($name,' ')]);
    if(nq_post('mute')==='1')update_user_meta($uid,'nq_mute',1);
    else delete_user_meta($uid,'nq_mute');
    nq_done(nq_app_url('settings').'#profile','profile');
}
function nq_do_alerts_read(){
    $top=nq_alerts(nq_org(),get_current_user_id(),1);
    if($top)update_user_meta(get_current_user_id(),'nq_seen_alert',$top[0]->ID);
    nq_done(nq_app_url('alerts'),'read');
}

/* Billing */
function nq_do_plan_change(){
    $org=nq_org();
    if(!nq_can('billing.manage'))return nq_fail('plan_change','Only an owner can change the plan.');
    $plan=nq_post('plan');
    $cycle=nq_post('cycle')==='year'?'year':'month';
    if(!isset(NQ_PLANS[$plan]))return nq_fail('plan_change','Choose a plan.');
    if($plan===nq_plan($org) && $cycle===nq_meta($org,'cycle') && nq_meta($org,'status')!=='trialing')return nq_fail('plan_change','You are already on that plan.');
    if($why=nq_plan_fits($org,$plan))return nq_fail('plan_change',$why);
    $url=nq_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    nq_alert($org,'billing',wp_get_current_user()->display_name.' moved the workspace to '.NQ_PLANS[$plan]['name'].($plan!=='starter'?', billed '.($cycle==='year'?'yearly':'monthly'):'').'.','billing');
    nq_done(nq_app_url('billing'),'plan');
}
function nq_do_plan_cancel(){
    $org=nq_org();
    if(!nq_can('billing.manage'))return nq_fail('plan_change','Only an owner can cancel.');
    if(nq_meta($org,'status')!=='active')return nq_fail('plan_change','There is no paid plan to cancel.');
    nq_set($org,'cancel_at',nq_meta($org,'period_end'));
    nq_alert($org,'billing','The '.NQ_PLANS[nq_plan($org)]['name'].' plan will end on '.nq_date_label(nq_meta($org,'period_end'),'M j, Y').'.','billing');
    nq_done(nq_app_url('billing'),'cancelled_plan');
}
function nq_do_plan_resume(){
    $org=nq_org();
    if(!nq_can('billing.manage'))return nq_fail('plan_change','Only an owner can change billing.');
    nq_unset($org,'cancel_at');
    nq_done(nq_app_url('billing'),'resumed');
}

/* CSV export and files */
function nq_csv_cell($v){
    $v=(string)$v;
    // Stop spreadsheet apps from running a cell as a formula.
    return !is_numeric($v) && preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v;
}
function nq_export(){
    $org=nq_org();
    if(!nq_can('data.export'))wp_die('Your role can\'t export orders.','Not allowed',403);
    if(!nq_limit($org,'csv'))wp_die('CSV export is on the Team and Business plans.','Upgrade needed',403);
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="nodquill-orders-'.nq_today().'.csv"');
    $out=fopen('php://output','w');
    fwrite($out,"\xEF\xBB\xBF");
    fputcsv($out,['number','title','status','vendor','department','category','requester','created','submitted','approved','approved_by','total','received_value','invoice_no','invoice_amount','needed_by'],',','"','');
    foreach(nq_posts('po',$org) as $p){
        $by=array_map(fn($s)=>nq_member_name((int)$s['by']).' ('.$s['name'].')',array_filter(nq_chain($p),fn($s)=>$s['state']==='approved'));
        $inv=nq_meta($p,'invoice');
        fputcsv($out,array_map('nq_csv_cell',[nq_number($p),nq_name($p->ID),NQ_STATUS[nq_status($p)],nq_name((int)nq_meta($p,'vendor')),nq_meta($p,'dept'),nq_meta($p,'category'),nq_member_name((int)nq_meta($p,'requester')),substr((string)nq_meta($p,'created'),0,10),substr((string)nq_meta($p,'submitted_at'),0,10),substr((string)nq_meta($p,'approved_at'),0,10),implode('; ',$by),number_format(nq_total($p),2,'.',''),number_format(nq_received_value($p),2,'.',''),is_array($inv)?$inv['no']:'',is_array($inv)?number_format((float)$inv['amount'],2,'.',''):'',nq_meta($p,'needed_by')]),',','"','');
    }
    fclose($out);
    exit;
}
function nq_app_file(){
    $po=nq_get('po',(int)get_query_var('nq_id'));
    if(!$po || !nq_can_po($po,'po.view'))wp_die('You can\'t open this file.','Not allowed',403);
    $file=nq_meta($po,nq_query('f')==='invoice'?'invoice_file':'quote');
    if(!is_array($file))wp_die('This file is no longer available.','Not found',404);
    nq_send_file($file);
}

/* Demo booking */
function nq_do_demo_book(){
    if(nq_post('website')!=='')return nq_fail('demo_book','The booking could not be completed.');
    // The picker posts one "date|time" value.
    [$date,$time]=array_pad(explode('|',nq_post('slot'),2),2,'');
    $name=nq_post('your_name');$email=sanitize_email(nq_post('work_email'));$company=nq_post('company');
    if(!nq_demo_ok($date,$time))return nq_fail('demo_book','Pick one of the open times.');
    if(mb_strlen($name)<2)return nq_fail('demo_book','Enter your name.');
    if(!is_email($email))return nq_fail('demo_book','Enter a valid work email.');
    if(mb_strlen($company)<2)return nq_fail('demo_book','Enter your business name.');
    $id=nq_insert('demo',0,$name.', '.$company,['date'=>$date,'time'=>$time,'email'=>$email,'company'=>$company,'volume'=>nq_post('po_volume'),'note'=>mb_substr(nq_post_text('note'),0,600)]);
    if(!$id || !nq_claim(nq_demo_key($date,$time),$id)){
        if($id)wp_delete_post($id,true);
        return nq_fail('demo_book','Someone just booked that time. Pick another one.');
    }
    $when=nq_date_label($date,'l, F j').' at '.nq_time_label($time);
    $confirmed=nq_mail($email,'Your Nodquill demo on '.$when,'Hi '.strtok($name,' ').",\n\nYou're booked for a 25-minute Nodquill walkthrough on ".$when.' ('.wp_timezone_string().'). We\'ll email the video link the day before. Bring your current approval limits, even if they only live in someone\'s head, and we\'ll turn them into rules together.');
    nq_set($id,'confirmation_mail',$confirmed?'sent':'failed');
    nq_mail(get_option('admin_email'),'Demo booked: '.$company.' on '.$when,$name.' <'.$email.'> from '.$company.' booked a demo for '.$when.'. Orders a month: '.(nq_post('po_volume')?:'not given').'.');
    wp_safe_redirect(add_query_arg(['done'=>'booked','when'=>rawurlencode($date.' '.$time)],nq_url('book-a-demo')));
    exit;
}
