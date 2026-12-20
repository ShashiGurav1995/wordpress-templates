<?php
defined('ABSPATH') || exit;
/* Sample workspace: Thimbleway Facility Services, a fictional cleaning, maintenance and delivery company in Columbus, Ohio.
 * Dates are relative to the day the sample is loaded. Every sample record is flagged so it can be removed in one go. */

function lw_sample_pdf($title,$lines=[]){
    $esc=fn($t)=>str_replace(['\\','(',')'],['\\\\','\\(','\\)'],$t);
    $y=740;
    $body="BT /F1 22 Tf 72 $y Td (".$esc($title).") Tj ET\n";
    foreach(array_merge($lines,['','SAMPLE ONLY. Not a real document.']) as $l){
        $y-=28;
        $body.="BT /F1 12 Tf 72 $y Td (".$esc($l).") Tj ET\n";
    }
    $body.="0.85 0.2 0.2 RG 4 w 60 60 492 680 re S\n";
    $objs=['<< /Type /Catalog /Pages 2 0 R >>','<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>','<< /Length '.strlen($body)." >>\nstream\n".$body."endstream"];
    $pdf="%PDF-1.4\n";$off=[];
    foreach($objs as $i=>$o){$off[]=strlen($pdf);$pdf.=($i+1)." 0 obj\n$o\nendobj\n";}
    $x=strlen($pdf);
    $pdf.="xref\n0 ".(count($objs)+1)."\n0000000000 65535 f \n";
    foreach($off as $o)$pdf.=sprintf("%010d 00000 n \n",$o);
    return $pdf."trailer\n<< /Size ".(count($objs)+1)." /Root 1 0 R >>\nstartxref\n$x\n%%EOF\n";
}
function lw_sample_file($org,$doc,$title,$lines,$name){
    $rel=(int)$org.'/'.(int)$doc.'/'.strtolower(lw_token(24)).'.pdf';
    lw_storage_dir((int)$org.'/'.(int)$doc);
    $pdf=lw_sample_pdf($title,$lines);
    file_put_contents(lw_storage_dir().'/'.$rel,$pdf);
    return ['file'=>$rel,'name'=>$name,'mime'=>'application/pdf','size'=>strlen($pdf),'at'=>current_time('mysql')];
}
function lw_sample_loaded(){ return (int)get_option('lw_sample_org'); }

function lw_sample_load(){
    if(lw_sample_loaded())return null;
    $today=lw_now()->setTime(0,0);
    $day=fn($n)=>$today->modify(($n>=0?'+':'').$n.' days')->format('Y-m-d');
    $people=[
        'owner'=>['demo_owner','Maya Okafor','maya@thimbleway.invalid'],
        'admin'=>['demo_admin','Luis Ferreira','luis@thimbleway.invalid'],
        'manager'=>['demo_manager','Hannah Brooks','hannah@thimbleway.invalid'],
        'member'=>['demo_member','Theo Lindqvist','theo@thimbleway.invalid'],
    ];
    $creds=[];$u=[];
    foreach($people as $role=>[$login,$name,$email]){
        if(username_exists($login) || email_exists($email))return 'A user called '.$login.' or '.$email.' already exists. Remove it first.';
    }
    foreach($people as $role=>[$login,$name,$email]){
        $pass=wp_generate_password(14,false,false);
        $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'lw_member']);
        if(is_wp_error($uid))return $uid->get_error_message();
        update_user_meta($uid,'lw_sample',1);
        $u[$role]=$uid;
        $creds[]=[$role,$login,$pass,$name];
    }
    $org=lw_create_org('Thimbleway Facility Services',$u['owner'],'51-200');
    update_option('lw_sample_org',$org,false);
    lw_set($org,'sample',1);
    update_user_meta($u['admin'],'lw_org',$org);update_user_meta($u['admin'],'lw_role','admin');
    update_user_meta($u['manager'],'lw_org',$org);update_user_meta($u['manager'],'lw_role','manager');
    update_user_meta($u['member'],'lw_org',$org);update_user_meta($u['member'],'lw_role','member');
    lw_set($org,'rules',[
        'r1'=>['id'=>'r1','scope'=>'all','match'=>'','days'=>[30,7],'to'=>['owner'],'emails'=>'','on'=>1],
        'r2'=>['id'=>'r2','scope'=>'all','match'=>'','days'=>[0],'to'=>['owner','admins'],'emails'=>'','on'=>1],
        'r3'=>['id'=>'r3','scope'=>'cat','match'=>'Fleet & vehicles','days'=>[60,14],'to'=>['owner','holder'],'emails'=>'','on'=>1],
        'r4'=>['id'=>'r4','scope'=>'type','match'=>'insurance','days'=>[90,45],'to'=>['admins','emails'],'emails'=>'policies@riverbend-brokers.invalid','on'=>1],
        'r5'=>['id'=>'r5','scope'=>'type','match'=>'cpr','days'=>[60,30],'to'=>['holder'],'emails'=>'','on'=>0],
    ]);
    // Team plan, paid monthly for three months.
    lw_set($org,'plan','team');lw_set($org,'cycle','month');lw_set($org,'status','active');
    lw_set($org,'period_end',$day(17));lw_unset($org,'trial_ends');
    $inv=[];
    foreach([13,44,74] as $i=>$ago)$inv[]=['date'=>$day(-$ago),'plan'=>'team','cycle'=>'month','amount'=>29,'number'=>'LW-'.$org.'-'.(3-$i),'status'=>'Paid (test mode)'];
    lw_set($org,'invoices',$inv);
    $tok=lw_token(24);
    lw_set($org,'invites',[$tok=>['email'=>'jo.tran@thimbleway.invalid','role'=>'member','by'=>$u['admin'],'at'=>current_time('mysql')]]);
    update_option('lw_invite_'.$tok,$org,false);

    // [title, type, category, holder, holder email, days to expiry, owner, ref, extras]
    $docs=[
        ['CPR and first aid: Dana Ruiz','cpr','People & HR','Dana Ruiz','dana.ruiz@thimbleway.invalid',5,'admin','ARC-4471902',['renew'=>['member',4,'Dana is booked on the Saturday class.']]],
        ['CPR and first aid: Marcus Bell','cpr','People & HR','Marcus Bell','',212,'admin','ARC-3390218',['versions'=>1]],
        ['CPR and first aid: Priya Shah','cpr','People & HR','Priya Shah','',-4,'admin','ARC-2918811',[]],
        ['Work authorization: Andrei Popescu','work_auth','People & HR','Andrei Popescu','',84,'admin','',['note'=>'Reverify on the new card before the expiry date. Keep a copy with the I-9, not in the general file.']],
        ['Passport: Maya Okafor','passport','People & HR','Maya Okafor','',410,'owner','',[]],
        ['Food handler card: Jo Tran','food_handler','People & HR','Jo Tran','',18,'manager','FH-55120',[]],
        ['Electrician license: Lena Ortiz','professional','People & HR','Lena Ortiz','',150,'manager','EL-48812',[]],
        ['DOT medical card: Carl Jensen','dot_medical','Fleet & vehicles','Carl Jensen','carl.jensen@thimbleway.invalid',12,'manager','',['token'=>1,'sub'=>[730,'Renewed at the clinic on Tuesday. The examiner\'s copy is attached.']]],
        ['DOT medical card: Rosa Mills','dot_medical','Fleet & vehicles','Rosa Mills','rosa.mills@thimbleway.invalid',330,'manager','',[]],
        ['Driver\'s license: Carl Jensen','driver_license','Fleet & vehicles','Carl Jensen','carl.jensen@thimbleway.invalid',640,'manager','',[]],
        ['Vehicle registration: Van 07','vehicle_reg','Fleet & vehicles','Van 07','',2,'manager','PLT-HXD 4471',[]],
        ['Vehicle registration: Box truck 03','vehicle_reg','Fleet & vehicles','Box truck 03','',96,'manager','PLT-KRV 9025',['versions'=>1]],
        ['Commercial auto policy','insurance','Insurance','All vehicles','',44,'admin','CA-77-310452',[]],
        ['Columbus business license','business_license','Licenses & permits','Thimbleway Facility Services','',27,'admin','BL-2026-11873',['renew'=>['admin',20,'Online renewal opens 30 days before. Fee is in the budget.']]],
        ['Food service permit: Riverside Plaza cafe','permit','Licenses & permits','Riverside Plaza cafe','',190,'manager','FSP-30981',[]],
        ['Sign permit: Main yard','permit','Licenses & permits','Main yard','',-11,'manager','SP-5521',['renew'=>['manager',-2,'Waiting on the city to schedule the inspection.']]],
        ['State contractor registration','business_license','Licenses & permits','Thimbleway Facility Services','',260,'admin','OH-CR-118392',[]],
        ['General liability policy','insurance','Insurance','Thimbleway Facility Services','',61,'admin','GL-91-004417',['versions'=>2]],
        ['Workers\' compensation policy','insurance','Insurance','Thimbleway Facility Services','',118,'admin','WC-1182-0391',[]],
        ['Umbrella policy','insurance','Insurance','Thimbleway Facility Services','',301,'admin','UMB-55-2093',[]],
        ['Certificate of insurance: Brightline Elevator','insurance','Insurance','Brightline Elevator Co.','office@brightline-elevator.invalid',6,'admin','',['token'=>1,'note'=>'Subcontractor for the Riverside Plaza lifts. They can\'t work on site without a current certificate.']],
        ['Forklift evaluation: Theo Lindqvist','forklift','Facilities & safety','Theo Lindqvist','',23,'member','',[]],
        ['Forklift evaluation: Sam Achebe','forklift','Facilities & safety','Sam Achebe','',540,'member','',[]],
        ['Fire extinguisher inspection: Warehouse B','inspection','Facilities & safety','Warehouse B','',9,'member','',[]],
        ['Fire alarm inspection: Main office','inspection','Facilities & safety','Main office','',172,'manager','',[]],
        ['Boiler certificate: Riverside Plaza','inspection','Facilities & safety','Riverside Plaza','',-1,'manager','BC-77120',[]],
        ['Scissor lift operator card: Sam Achebe','training','Facilities & safety','Sam Achebe','',75,'member','',[]],
        ['Warehouse B lease','contract','Contracts & IT','Warehouse B','',128,'owner','',['note'=>'Notice to renew is due 90 days before the end date.']],
        ['Janitorial supply contract','contract','Contracts & IT','Northfield Supply','',33,'owner','',[]],
        ['thimbleway.example domain','domain','Contracts & IT','Website','',19,'admin','',[]],
        ['SSL certificate: client portal','domain','Contracts & IT','Client portal','',51,'admin','',[]],
        ['Storage unit lease (ended)','contract','Contracts & IT','Unit 14, Easton Storage','',-80,'owner','',['archived'=>1]],
    ];
    $ids=[];
    foreach($docs as $n=>[$title,$type,$cat,$holder,$hemail,$days,$owner,$ref,$x]){
        $exp=$day($days);
        $months=LW_TYPES[$type][3]?:12;
        $issued=lw_date($exp)->modify('-'.$months.' months')->format('Y-m-d');
        $id=lw_insert('doc',$org,$title,['type'=>$type,'category'=>$cat,'expires'=>$exp,'issued'=>$issued,'holder_name'=>$holder,'holder_email'=>$hemail,'owner'=>$u[$owner],'ref'=>$ref,'notes'=>$x['note']??'','state'=>empty($x['archived'])?'active':'archived','sample'=>1],['post_author'=>$u['admin'],'post_date'=>$day(-60-($n*3)%90).' 09:'.sprintf('%02d',$n%60).':00']);
        $ids[$title]=$id;
        lw_history($id,'Added, expiring '.lw_date_label($exp,'M j, Y'),$u['admin']);
        if($n%3!==1)lw_set($id,'file',lw_sample_file($org,$id,$title,['Holder: '.$holder,'Issued: '.lw_date_label($issued,'F j, Y'),'Expires: '.lw_date_label($exp,'F j, Y'),$ref?'Reference: '.$ref:''],sanitize_title($title).'.pdf'));
        for($v=0;$v<($x['versions']??0);$v++){
            $vexp=lw_date($issued)->modify('-'.($v*$months).' months')->format('Y-m-d');
            $vissued=lw_date($vexp)->modify('-'.$months.' months')->format('Y-m-d');
            $versions=lw_versions($id);
            $versions[]=['issued'=>$vissued,'expires'=>$vexp,'file'=>lw_sample_file($org,$id,$title,['Issued: '.lw_date_label($vissued,'F j, Y'),'Expires: '.lw_date_label($vexp,'F j, Y')],sanitize_title($title).'-'.lw_date_label($vexp,'Y').'.pdf'),'replaced'=>$vexp,'by'=>$u['admin']];
            lw_set($id,'versions',$versions);
        }
        if(!empty($x['renew'])){
            [$who,$due,$note]=$x['renew'];
            lw_set($id,'state','renewing');
            lw_set($id,'renewal',['to'=>$u[$who],'due'=>$day($due),'note'=>$note,'by'=>$u['admin'],'at'=>$day(-6).' 10:12:00']+($due<0?['late'=>1]:[]));
            lw_history($id,'Renewal started, assigned to '.$people[$who][1].', due '.lw_date_label($day($due)),$u['admin']);
        }
        if(!empty($x['token']))lw_set($id,'token',lw_token(32));
        if(!empty($x['sub'])){
            [$plus,$hnote]=$x['sub'];
            $sexp=$day($plus);
            lw_set($id,'submission',['file'=>lw_sample_file($org,$id,$title.' (renewed)',['Holder: '.$holder,'Expires: '.lw_date_label($sexp,'F j, Y')],'medical-card-renewed.pdf'),'expires'=>$sexp,'issued'=>$day(-2),'note'=>$hnote,'at'=>$day(-1).' 16:40:00']);
            lw_history($id,$holder.' uploaded a renewed copy, expiring '.lw_date_label($sexp,'M j, Y'),0,'upload');
        }
        // Reminders that came due before today count as sent, so the first sweep doesn't send a backlog.
        if(empty($x['archived'])){
            $sent=[];$last=null;
            foreach(lw_schedule(get_post($id)) as $s)if($s['date']<=$day(0)){$sent[$s['key']]=$s['date'];$last=$s;}
            if($sent)lw_set($id,'sent',$sent);
            if($last)lw_history($id,'Reminder sent ('.($last['days']===0?'on the day':$last['days'].' days before').')',0,'reminder');
            if($days<0){lw_set($id,'expired_flag',1);lw_history($id,'Expired on '.lw_date_label($exp,'M j, Y'),0,'expired');}
        }
    }
    lw_history($ids['General liability policy'],'Broker says the renewal quote is coming next week. Premium likely up 6%.',$u['owner'],'note');
    lw_history($ids['Vehicle registration: Van 07'],'Van 07 is in the shop until Thursday. Renew online once it\'s back.',$u['manager'],'note');
    lw_history($ids['Forklift evaluation: Theo Lindqvist'],'Booked with the trainer for the 14th.',$u['member'],'note');

    $alerts=[
        [-0.1,'upload','Carl Jensen uploaded a renewed DOT medical card: Carl Jensen. Check it and record the renewal.','doc','DOT medical card: Carl Jensen'],
        [-0.3,'expiring','Vehicle registration: Van 07 for Van 07 expires in 2 days ('.lw_date_label($day(2)).').','doc','Vehicle registration: Van 07'],
        [-0.6,'expired','Boiler certificate: Riverside Plaza for Riverside Plaza expired on '.lw_date_label($day(-1)).'.','doc','Boiler certificate: Riverside Plaza'],
        [-1,'overdue','The renewal of Sign permit: Main yard was due '.lw_date_label($day(-2)).' and isn\'t done yet.','doc','Sign permit: Main yard'],
        [-1.2,'expiring','Certificate of insurance: Brightline Elevator expires in 7 days ('.lw_date_label($day(6)).').','doc','Certificate of insurance: Brightline Elevator'],
        [-1.5,'assigned','Luis Ferreira asked you to renew CPR and first aid: Dana Ruiz by '.lw_date_label($day(4)).'.',(string)$u['member'],'CPR and first aid: Dana Ruiz'],
        [-2,'expiring','Fire extinguisher inspection: Warehouse B for Warehouse B expires in 11 days ('.lw_date_label($day(9)).').','doc','Fire extinguisher inspection: Warehouse B'],
        [-3,'renewed','Hannah Brooks renewed Vehicle registration: Box truck 03 until '.lw_date_label($day(96),'M j, Y').'.','doc','Vehicle registration: Box truck 03'],
        [-4,'expired','CPR and first aid: Priya Shah for Priya Shah expired on '.lw_date_label($day(-4)).'.','doc','CPR and first aid: Priya Shah'],
        [-5,'team','Hannah Brooks joined the workspace as Manager.','admins',''],
        [-6,'import','Luis Ferreira imported 24 documents from a CSV.','doc',''],
        [-13,'billing','Maya Okafor moved the workspace to Team, billed monthly.','billing',''],
    ];
    // Insert oldest first so alert IDs run in time order (unread counts compare IDs), then backdate each one.
    foreach(array_reverse($alerts) as [$ago,$kind,$text,$aud,$doc]){
        $id=lw_alert($org,$kind,$text,$aud,($doc?['doc'=>$ids[$doc]]:[]));
        $t=lw_now()->modify(sprintf('%+d minutes',(int)round($ago*1440)))->format('Y-m-d H:i:s');
        wp_update_post(['ID'=>$id,'post_date'=>$t,'post_date_gmt'=>get_gmt_from_date($t)]);
    }
    // The owner has read all but the newest five.
    $list=lw_posts('alert',$org,['order'=>'ASC']);
    update_user_meta($u['owner'],'lw_seen_alert',$list[count($list)-6]->ID??0);

    // Two booked demo calls, so the overview's demo list has something in it.
    $slots=0;
    foreach(lw_demo_calendar() as $date=>$times){
        if(!$times || $slots>=2)continue;
        $t=$times[min(2,count($times)-1)];
        $id=lw_insert('demo',0,$slots?'Ana Whitlock, Whitlock Home Care':'Ben Carver, Carver Plumbing',['date'=>$date,'time'=>$t,'email'=>$slots?'ana@whitlock-care.invalid':'ben@carver-plumbing.invalid','company'=>$slots?'Whitlock Home Care':'Carver Plumbing','docs'=>$slots?'101-500':'26-100','note'=>'','sample'=>1]);
        if(lw_claim(lw_demo_key($date,$t),$id))$slots++;
        else wp_delete_post($id,true);
    }
    lw_sweep_org($org,true);
    return $creds;
}

function lw_sample_remove(){
    $org=lw_sample_loaded();
    if($org && get_post_type($org)==='lw_org')wp_delete_post($org,true);
    foreach(get_posts(['post_type'=>'lw_demo','post_status'=>'private','numberposts'=>-1,'fields'=>'ids','meta_query'=>[['key'=>'_lw_sample','value'=>1]]]) as $d)wp_delete_post($d,true);
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(get_users(['meta_key'=>'lw_sample','meta_value'=>1,'fields'=>'ID']) as $uid)wp_delete_user((int)$uid);
    delete_option('lw_sample_org');
}
