<?php
defined('ABSPATH') || exit;
/* The vendor portal: /portal/<32-character code>/. Vendors don't need an account; the private link is the key.
 * A new link can be made at any time from the vendor's page, which stops the old one working. */

function vf_portal_vendor($token=null){
    $token??=(string)get_query_var('vf_portal');
    if(!preg_match('/^[A-Za-z0-9]{32}$/',$token))return null;
    $v=get_posts(['post_type'=>'vf_vendor','post_status'=>'private','numberposts'=>1,'meta_key'=>'_vf_token','meta_value'=>$token]);
    if(!$v || vf_meta($v[0],'state')==='archived' || !get_post((int)vf_meta($v[0],'org')))return null;
    return $v[0];
}
// Company details can change while the vendor is still filling things in. Once submitted they are locked,
// so nobody can quietly swap the bank account on an approved vendor; the team reopens the setup instead.
function vf_portal_can_edit($v){ return in_array(vf_meta($v,'state'),VF_OPEN_STATES,true); }
// Uploads are open during onboarding; once approved, only items that are missing, rejected, expired or close to expiry.
function vf_portal_can_upload($v,$item,$doc){
    $state=vf_meta($v,'state');
    if(in_array($state,VF_OPEN_STATES,true))return vf_doc_state($doc)!=='approved' || ($item['expires'] && vf_doc_expiring($doc,(int)vf_meta($v,'org')));
    if($state==='approved')return in_array(vf_doc_state($doc),['missing','rejected','expired'],true) || vf_doc_expiring($doc,(int)vf_meta($v,'org'));
    return false;
}

add_action('template_redirect',function(){
    if(!get_query_var('vf_portal'))return;
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow');
    header('Referrer-Policy: no-referrer');
    $v=vf_portal_vendor();
    if(!$v){
        status_header(404);
        return;
    }
    // The first visit moves an invited vendor to "In progress" and tells the team.
    // A teammate checking the link from the app doesn't count as the vendor opening it.
    $teammate=is_user_logged_in() && vf_org()===(int)vf_meta($v,'org');
    if($_SERVER['REQUEST_METHOD']==='GET' && vf_meta($v,'state')==='invited' && !$teammate){
        vf_set($v,'state','started');
        vf_set($v,'opened_at',current_time('mysql'));
        vf_history($v,vf_meta($v,'contact_name').' opened the portal','0',vf_meta($v,'contact_name'));
        vf_alert((int)vf_meta($v,'org'),'opened',vf_meta($v,'contact_name').' from '.vf_name($v->ID).' opened their portal','vendor',['vendor'=>$v->ID]);
    }
},6);

function vf_portal_done($v,$key,$anchor=''){
    wp_safe_redirect(add_query_arg('done',$key,vf_portal_url($v)).($anchor?'#'.$anchor:''));
    exit;
}
function vf_portal_for_action($action){
    $v=vf_portal_vendor();
    if(!$v)return [null,vf_fail($action,'This link no longer works. Ask your contact for a new one.')];
    if(vf_meta($v,'state')==='rejected')return [null,vf_fail($action,'This vendor setup is closed.')];
    return [$v,null];
}
function vf_portal_item($v,$key){
    foreach(vf_items($v) as $it)if($it['key']===$key)return $it;
    return null;
}

function vf_do_portal_profile(){
    [$v]=vf_portal_for_action('portal_profile');
    if(!$v)return null;
    if(!vf_portal_can_edit($v))return vf_fail('portal_profile','Your details are with the team for review, so they are locked. Ask your contact if something needs to change.');
    $f=fn($k,$max=100)=>mb_substr(vf_post($k),0,$max);
    $legal=$f('vf_legal');$entity=vf_post('vf_entity');$kind=vf_post('vf_taxkind');
    $country=strtoupper(vf_post('vf_country'))?:'US';
    $tax=preg_replace('/[^0-9A-Za-z]/','',vf_post('vf_taxid'));
    $acct=preg_replace('/\D/','',vf_post('vf_acct'));$acct2=preg_replace('/\D/','',vf_post('vf_acct2'));
    $routing=preg_replace('/\D/','',vf_post('vf_routing'));
    $zip=strtoupper(trim($f('vf_zip',12)));
    $phone=$f('vf_phone',30);
    $remit=sanitize_email(vf_post('vf_remit'));
    if(mb_strlen($legal)<2)return vf_fail('portal_profile','Enter your legal business name, as it appears on your tax return.');
    if(!isset(VF_ENTITIES[$entity]))return vf_fail('portal_profile','Choose your type of business.');
    if(!preg_match('/^[A-Z]{2}$/',$country))return vf_fail('portal_profile','Choose your country.');
    if(!in_array($kind,['ein','ssn','foreign'],true))return vf_fail('portal_profile','Choose the kind of taxpayer ID.');
    $last4=(string)vf_meta($v,'tax_last4');
    if($tax!==''){
        if($kind!=='foreign' && !preg_match('/^\d{9}$/',$tax))return vf_fail('portal_profile','A US taxpayer ID has nine digits.');
        if($kind==='foreign' && strlen($tax)<4)return vf_fail('portal_profile','Enter your tax ID from your home country.');
        if($kind!=='foreign' && preg_match('/^(\d)\1{8}$/',$tax))return vf_fail('portal_profile','That taxpayer ID doesn\'t look real. Check the number on your W-9.');
        $last4=substr($tax,-4);
    }elseif($last4==='' || $kind!==vf_meta($v,'tax_kind'))return vf_fail('portal_profile','Enter your taxpayer ID.');
    if(mb_strlen($f('vf_addr1'))<3 || mb_strlen($f('vf_city',60))<2)return vf_fail('portal_profile','Enter your street address and city.');
    $region=strtoupper($f('vf_region',40));
    if($country==='US'){
        if(!preg_match('/^[A-Z]{2}$/',$region))return vf_fail('portal_profile','Use the two-letter state code, for example CO.');
        if(!preg_match('/^\d{5}(-?\d{4})?$/',$zip))return vf_fail('portal_profile','A US ZIP code has five digits.');
    }elseif($zip==='')return vf_fail('portal_profile','Enter your postal code.');
    if(strlen(preg_replace('/\D/','',$phone))<7)return vf_fail('portal_profile','Enter a phone number we can reach you on.');
    if(!is_email($remit))return vf_fail('portal_profile','Enter the email where remittance advice should go.');
    if(mb_strlen($f('vf_bank',60))<2)return vf_fail('portal_profile','Enter the name of your bank.');
    if($country==='US' && !vf_routing_ok($routing))return vf_fail('portal_profile','That routing number doesn\'t check out. It\'s the nine digits at the bottom left of a check.');
    $acct_last4=(string)vf_meta($v,'acct_last4');
    if($acct!==''){
        if(strlen($acct)<4 || strlen($acct)>17)return vf_fail('portal_profile','An account number is between 4 and 17 digits.');
        if($acct!==$acct2)return vf_fail('portal_profile','The two account numbers don\'t match.');
        $acct_last4=substr($acct,-4);
    }elseif($acct_last4==='')return vf_fail('portal_profile','Enter your account number twice.');
    $bank_changed=$acct!=='' && vf_meta($v,'acct_last4')!=='' && vf_meta($v,'acct_last4')!==$acct_last4;
    // Only the last four digits of the taxpayer ID and account number are kept. The full numbers stay on the W-9 and the bank letter.
    foreach(['legal_name'=>$legal,'dba'=>$f('vf_dba'),'entity'=>$entity,'tax_kind'=>$kind,'tax_last4'=>$last4,'address1'=>$f('vf_addr1'),'address2'=>$f('vf_addr2'),
        'city'=>$f('vf_city',60),'addr_state'=>$region,'zip'=>$zip,'country'=>$country,'phone'=>$phone,'website'=>esc_url_raw(vf_post('vf_site')),'remit_email'=>$remit,
        'bank_name'=>$f('vf_bank',60),'routing'=>$country==='US'?$routing:'','acct_last4'=>$acct_last4] as $k=>$val)vf_set($v,$k,$val);
    vf_history($v,vf_meta($v,'contact_name').' saved the company details'.($bank_changed?' and changed the bank account to one ending '.$acct_last4:''),'0',vf_meta($v,'contact_name'));
    vf_portal_done($v,'profile','documents');
}

function vf_do_portal_upload(){
    [$v]=vf_portal_for_action('portal_upload');
    if(!$v)return null;
    $org=(int)vf_meta($v,'org');
    $item=vf_portal_item($v,vf_post('vf_item'));
    if(!$item || $item['kind']!=='upload')return vf_fail('portal_upload','Choose which document this is.');
    $docs=vf_current_docs($v);
    $prev=$docs[$item['key']]??null;
    if(!vf_portal_can_upload($v,$item,$prev))return vf_fail('portal_upload',vf_meta($v,'state')==='submitted'?'Your documents are with the team for review. You can add more if they ask for changes.':'This document is already approved.');
    $hits=(int)get_transient('vf_up_'.$v->ID);
    if($hits>=30)return vf_fail('portal_upload','That\'s a lot of uploads in a short time. Try again in an hour.');
    $file=$_FILES['vf_file']??null;
    if(!$file || !is_array($file) || is_array($file['name']??null))return vf_fail('portal_upload','Choose a file to upload.');
    $err=(int)($file['error']??UPLOAD_ERR_NO_FILE);
    if($err===UPLOAD_ERR_INI_SIZE || $err===UPLOAD_ERR_FORM_SIZE || (int)$file['size']>vf_upload_limit())return vf_fail('portal_upload','That file is larger than '.vf_file_size_label(vf_upload_limit()).'. Save it as a smaller PDF or photo and try again.');
    if($err===UPLOAD_ERR_NO_FILE)return vf_fail('portal_upload','Choose a file to upload.');
    if($err!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']))return vf_fail('portal_upload','The upload didn\'t finish. Try again.');
    if((int)$file['size']<100)return vf_fail('portal_upload','That file looks empty.');
    $check=wp_check_filetype_and_ext($file['tmp_name'],$file['name'],VF_UPLOAD_TYPES);
    $real=function_exists('finfo_open')?finfo_file(finfo_open(FILEINFO_MIME_TYPE),$file['tmp_name']):'';
    $ext=$check['ext'];$mime=$check['type'];
    // Office files are zip archives underneath, so finfo may call them that.
    $real_ok=!$real || $real===$mime || (in_array($ext,['docx','xlsx'],true) && in_array($real,['application/zip','application/octet-stream',$mime],true));
    if(!$ext || !$mime || !$real_ok)return vf_fail('portal_upload','Upload a PDF, a JPG or PNG photo, or a Word or Excel file.');
    $exp=vf_post('vf_expires');
    if($exp!=='' && !vf_date($exp))return vf_fail('portal_upload','The expiry date doesn\'t look right.');
    if($item['expires'] && $exp!=='' && $exp<=vf_today())return vf_fail('portal_upload','That document has already expired. Upload the current one.');
    $dir=vf_storage_dir($org.'/'.$v->ID);
    $stored=strtolower(wp_generate_password(24,false)).'.'.$ext;
    if(!move_uploaded_file($file['tmp_name'],$dir.'/'.$stored))return vf_fail('portal_upload','The file couldn\'t be saved. Try again.');
    @chmod($dir.'/'.$stored,0640);
    set_transient('vf_up_'.$v->ID,$hits+1,HOUR_IN_SECONDS);
    $orig=sanitize_file_name(wp_basename((string)$file['name']));
    $orig=mb_substr($orig?:'document.'.$ext,-80);
    // An upload nobody reviewed yet is simply replaced; reviewed ones stay as history.
    if($prev && vf_doc_state($prev)==='uploaded')wp_delete_post($prev->ID,true);
    $id=vf_insert('doc',$org,vf_name($v->ID).', '.$item['label'],['vendor'=>$v->ID,'item'=>$item['key'],'label'=>$item['label'],'kind'=>'upload','state'=>'uploaded',
        'file'=>$org.'/'.$v->ID.'/'.$stored,'filename'=>$orig,'mime'=>$mime,'size'=>(int)$file['size'],'stated_expires'=>$exp,'expires'=>'']);
    if(!$id)return vf_fail('portal_upload','The file couldn\'t be saved. Try again.');
    $renewal=vf_meta($v,'state')==='approved';
    vf_history($v,vf_meta($v,'contact_name').' uploaded '.$item['label'].' ('.$orig.')'.($renewal?' as a renewal':''),'0',vf_meta($v,'contact_name'));
    if($renewal){
        vf_alert($org,'renewal',vf_name($v->ID).' uploaded a new '.$item['label'].'. It\'s waiting for review.','vendor',['vendor'=>$v->ID]);
        vf_mail_team($v,vf_name($v->ID).' sent a new '.$item['label'],vf_meta($v,'contact_name').' uploaded a new '.$item['label'].' for '.vf_name($v->ID).'. Review it here:');
    }
    vf_portal_done($v,'uploaded','item-'.$item['key']);
}
function vf_do_portal_remove(){
    [$v]=vf_portal_for_action('portal_remove');
    if(!$v)return null;
    $doc=vf_get('doc',(int)vf_post('vf_doc'),(int)vf_meta($v,'org'));
    if(!$doc || (int)vf_meta($doc,'vendor')!==$v->ID || vf_doc_state($doc)!=='uploaded' || vf_meta($doc,'kind')!=='upload')return vf_fail('portal_remove','That file can\'t be removed now.');
    if(vf_meta($v,'state')==='submitted')return vf_fail('portal_remove','Your documents are with the team for review.');
    $label=vf_meta($doc,'label');$key=vf_meta($doc,'item');
    wp_delete_post($doc->ID,true);
    vf_history($v,vf_meta($v,'contact_name').' removed the file for '.$label,'0',vf_meta($v,'contact_name'));
    vf_portal_done($v,'removed','item-'.$key);
}
function vf_do_portal_sign(){
    [$v]=vf_portal_for_action('portal_sign');
    if(!$v)return null;
    $item=vf_portal_item($v,vf_post('vf_item'));
    if(!$item || $item['kind']!=='sign')return vf_fail('portal_sign','Choose the agreement to sign.');
    if(!vf_portal_can_edit($v) && vf_meta($v,'state')!=='approved')return vf_fail('portal_sign','Your setup is with the team for review.');
    $docs=vf_current_docs($v);
    if(vf_doc_state($docs[$item['key']]??null)==='approved')return vf_fail('portal_sign','This agreement is already signed.');
    $signer=mb_substr(vf_post('vf_signer'),0,80);
    $title=mb_substr(vf_post('vf_signer_title'),0,60);
    if(mb_strlen($signer)<3 || !str_contains(trim($signer),' '))return vf_fail('portal_sign','Type your full name to sign.');
    if(mb_strlen($title)<2)return vf_fail('portal_sign','Enter your job title.');
    if(vf_post('vf_agree')!=='1')return vf_fail('portal_sign','Tick the box to confirm you agree and can sign for your company.');
    $org=(int)vf_meta($v,'org');
    $text=VF_AGREEMENTS[$item['key']]??'';
    vf_insert('doc',$org,vf_name($v->ID).', '.$item['label'],['vendor'=>$v->ID,'item'=>$item['key'],'label'=>$item['label'],'kind'=>'sign','state'=>'approved',
        'signer'=>$signer,'signer_title'=>$title,'signed_at'=>current_time('mysql'),'ip'=>preg_replace('/[^0-9a-fA-F:.]/','',(string)($_SERVER['REMOTE_ADDR']??'')),
        'text_hash'=>hash('sha256',$text),'company'=>vf_meta($v,'legal_name')?:vf_name($v->ID),'note'=>'','reviewed_by'=>0,'reviewed_at'=>current_time('mysql')]);
    vf_history($v,$signer.' ('.$title.') signed the '.$item['label'],'0',$signer);
    vf_portal_done($v,'signed','item-'.$item['key']);
}
function vf_do_portal_book(){
    [$v]=vf_portal_for_action('portal_book');
    if(!$v)return null;
    $org=(int)vf_meta($v,'org');
    if(!vf_limit($org,'kickoff') || !vf_oset($org,'kick_on',1))return vf_fail('portal_book','Kickoff calls aren\'t available.');
    $date=vf_post('vf_date');$time=vf_post('vf_time');
    if(!vf_kick_ok($org,$date,$time))return vf_fail('portal_book','Pick a day and a time from the list.');
    $key=vf_slot_key($org,$date,$time);
    $old=vf_meta($v,'kickoff');
    if(is_array($old) && ($old['date']??'')===$date && ($old['time']??'')===$time)vf_portal_done($v,'booked','kickoff');
    if(!vf_claim($key,$v->ID))return vf_fail('portal_book','Someone just took that time. Pick another one.');
    if(is_array($old) && !empty($old['date'])){
        $ok=vf_slot_key($org,$old['date'],$old['time']);
        if((int)get_option($ok)===$v->ID)delete_option($ok);
    }
    $len=(int)vf_oset($org,'kick_len',30);
    vf_set($v,'kickoff',['date'=>$date,'time'=>$time,'len'=>$len]);
    $when=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    $label=$when->format('l, F j \a\t g:i a T');
    vf_history($v,vf_meta($v,'contact_name').($old?' moved':' booked').' the kickoff call to '.$label,'0',vf_meta($v,'contact_name'));
    vf_alert($org,'kickoff',vf_name($v->ID).' booked a '.$len.'-minute kickoff call for '.$when->format('D M j, g:i a'),'vendor',['vendor'=>$v->ID]);
    vf_mail(vf_meta($v,'contact_email'),'Kickoff call booked: '.$when->format('D M j, g:i a'),'Hi '.vf_meta($v,'contact_name').",\n\nYour ".$len.'-minute kickoff call with '.vf_name($org).' is booked for '.$label.'. You can move it from your portal.',vf_portal_url($v),$org);
    $by=get_userdata((int)$v->post_author);
    if($by && !get_user_meta($by->ID,'vf_mute',true))vf_mail($by->user_email,vf_name($v->ID).' booked a kickoff call',vf_meta($v,'contact_name').' booked a '.$len.'-minute kickoff call for '.$label.'.',vf_app_url('vendor',$v->ID));
    vf_portal_done($v,'booked','kickoff');
}
function vf_do_portal_unbook(){
    [$v]=vf_portal_for_action('portal_unbook');
    if(!$v)return null;
    $old=vf_meta($v,'kickoff');
    if(!is_array($old) || empty($old['date']))return vf_fail('portal_book','There\'s no call to cancel.');
    $ok=vf_slot_key((int)vf_meta($v,'org'),$old['date'],$old['time']);
    if((int)get_option($ok)===$v->ID)delete_option($ok);
    delete_post_meta($v->ID,'_vf_kickoff');
    vf_history($v,vf_meta($v,'contact_name').' cancelled the kickoff call','0',vf_meta($v,'contact_name'));
    vf_alert((int)vf_meta($v,'org'),'kickoff',vf_name($v->ID).' cancelled their kickoff call','vendor',['vendor'=>$v->ID]);
    vf_portal_done($v,'unbooked','kickoff');
}
function vf_do_portal_submit(){
    [$v]=vf_portal_for_action('portal_submit');
    if(!$v)return null;
    if(!vf_portal_can_edit($v))return vf_fail('portal_submit','This setup was already sent.');
    $p=vf_progress($v);
    if(!$p['profile'])return vf_fail('portal_submit','Fill in your company and payment details first.');
    if(!$p['ready'])return vf_fail('portal_submit','Send every required document and sign every agreement first. '.($p['need']-$p['sent']).' still to go.');
    $org=(int)vf_meta($v,'org');
    $again=vf_meta($v,'state')==='changes';
    vf_set($v,'state','submitted');
    vf_set($v,'submitted_at',current_time('mysql'));
    vf_history($v,vf_meta($v,'contact_name').($again?' sent the changes back for review':' sent everything for review'),'0',vf_meta($v,'contact_name'));
    vf_alert($org,'submitted',vf_name($v->ID).($again?' sent their changes back':' finished onboarding').'. '.$p['review'].' '.($p['review']===1?'document is':'documents are').' waiting for review.','vendor',['vendor'=>$v->ID]);
    vf_mail_team($v,vf_name($v->ID).' is ready for review',vf_meta($v,'contact_name').' sent '.vf_name($v->ID).'\'s details and documents. Review them here:');
    vf_portal_done($v,'submitted');
}
function vf_portal_file(){
    $v=vf_portal_vendor();
    $doc=$v?vf_get('doc',(int)get_query_var('vf_file'),(int)vf_meta($v,'org')):null;
    if(!$doc || (int)vf_meta($doc,'vendor')!==$v->ID || vf_meta($doc,'kind')!=='upload')wp_die('This file isn\'t available.','Not found',404);
    vf_send_file($doc);
}
