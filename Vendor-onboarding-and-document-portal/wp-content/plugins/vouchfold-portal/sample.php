<?php
defined('ABSPATH') || exit;
/* Sample workspace: Juniper & Rye Restaurant Group, a fictional Denver restaurant group. Every date is relative to the day it's loaded,
 * so the dashboard always looks current. Sample people use .invalid email addresses, so nothing is ever sent to them. */

function vf_sample_org(){
    $o=get_posts(['post_type'=>'vf_org','post_status'=>'private','numberposts'=>1,'fields'=>'ids','meta_key'=>'_vf_sample','meta_value'=>1]);
    return $o?(int)$o[0]:0;
}
function vf_sample_remove(){
    $org=vf_sample_org();
    $users=get_users(['meta_key'=>'vf_sample','meta_value'=>1,'fields'=>'ID']);
    if($org){
        foreach(vf_posts('vendor',$org) as $v){
            $k=vf_meta($v,'kickoff');
            if(is_array($k) && !empty($k['date']))delete_option(vf_slot_key($org,$k['date'],$k['time']));
        }
        wp_delete_post($org,true);
    }
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach($users as $uid)wp_delete_user((int)$uid);
}
// A one-page PDF marked as a sample, so the review screens have real files to open.
function vf_sample_pdf($title,$lines){
    $esc=fn($s)=>str_replace(['\\','(',')'],['\\\\','\\(','\\)'],(string)$s);
    $c="q 0.94 0.36 0.24 rg BT /F1 64 Tf 0.7071 0.7071 -0.7071 0.7071 170 260 Tm (SAMPLE ONLY) Tj ET Q\n";
    $c.="q 0.055 0.102 0.2 rg 0 742 612 50 re f Q\n";
    $c.="BT 1 1 1 rg /F1 13 Tf 54 760 Td (".$esc('Vouchfold sample document').") Tj ET\n";
    $c.="BT 0.055 0.102 0.2 rg /F1 22 Tf 54 690 Td (".$esc($title).") Tj ET\n";
    $y=650;
    foreach($lines as $l){
        $c.="BT 0.2 0.24 0.32 rg /F2 12 Tf 54 $y Td (".$esc($l).") Tj ET\n";
        $y-=22;
    }
    $c.="BT 0.45 0.48 0.55 rg /F2 9 Tf 54 60 Td (".$esc('Fictional record generated for the Vouchfold WordPress template. Not a real certificate, tax form or bank document.').") Tj ET\n";
    $objs=['<</Type/Catalog/Pages 2 0 R>>','<</Type/Pages/Kids[3 0 R]/Count 1>>',
        '<</Type/Page/Parent 2 0 R/MediaBox[0 0 612 792]/Resources<</Font<</F1 4 0 R/F2 5 0 R>>>>/Contents 6 0 R>>',
        '<</Type/Font/Subtype/Type1/BaseFont/Helvetica-Bold>>','<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>',
        '<</Length '.strlen($c).">>\nstream\n".$c."endstream"];
    $pdf="%PDF-1.4\n";$off=[];
    foreach($objs as $i=>$o){ $off[]=strlen($pdf); $pdf.=($i+1)." 0 obj\n".$o."\nendobj\n"; }
    $x=strlen($pdf);
    $pdf.="xref\n0 ".(count($objs)+1)."\n0000000000 65535 f \n";
    foreach($off as $o)$pdf.=sprintf("%010d 00000 n \n",$o);
    return $pdf."trailer\n<</Size ".(count($objs)+1)."/Root 1 0 R>>\nstartxref\n$x\n%%EOF\n";
}
function vf_sample_install(){
    if(vf_sample_org())throw new RuntimeException('exists');
    $now=vf_now();
    $day=fn($n)=>$now->modify(($n>=0?'+':'').$n.' days')->format('Y-m-d');
    $at=fn($n,$hm='10:00')=>$now->modify(($n>=0?'+':'').$n.' days')->format('Y-m-d').' '.$hm.':00';
    $creds=[];
    $people=[
        'owner'=>['demo_owner','Priya Raman','priya@juniper-rye.invalid'],
        'admin'=>['demo_admin','Marcus Bell','marcus@juniper-rye.invalid'],
        'reviewer'=>['demo_reviewer','Hannah Cho','hannah@juniper-rye.invalid'],
        'requester'=>['demo_requester','Diego Alvarez','diego@juniper-rye.invalid'],
    ];
    $uid=[];
    foreach($people as $role=>[$login,$name,$email]){
        if(username_exists($login))throw new RuntimeException('exists');
        $pass=wp_generate_password(16,false);
        $id=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'vf_member']);
        if(is_wp_error($id))throw new RuntimeException($id->get_error_message());
        update_user_meta($id,'vf_sample',1);
        $uid[$role]=$id;
        $creds[]=str_pad(VF_ROLES[$role][0],10).$login.'  '.$pass;
    }
    $org=vf_create_org('Juniper & Rye Restaurant Group',$uid['owner'],'hospitality',['city'=>'Denver, CO','sample'=>1]);
    $packets=vf_packets($org);
    $packets['supplier']=vf_packet_from_preset('supplier');
    vf_set($org,'packets',$packets);
    vf_set($org,'categories',['Produce','Seafood','Bakery','Coffee & drinks','Linens & paper','Kitchen equipment','Facilities','Professional services']);
    foreach($uid as $role=>$id){
        update_user_meta($id,'vf_org',$org);
        update_user_meta($id,'vf_role',$role);
    }
    vf_set($org,'plan','growth');vf_set($org,'cycle','year');vf_set($org,'status','active');
    vf_set($org,'period_end',$day(300));
    vf_set($org,'invoices',[['date'=>$day(-65),'plan'=>'growth','cycle'=>'year','amount'=>vf_charge('growth','year'),'number'=>'VF-'.$org.'-1','status'=>'Paid (test mode)']]);
    wp_update_post(['ID'=>$org,'post_date'=>$at(-260)]);

    $ev=function($v,$n,$hm,$text,$u=0,$who='')use($at){ add_post_meta($v,'_vf_event',['t'=>$at($n,$hm),'text'=>$text,'uid'=>$u,'who'=>$who]); };
    $docs_made=0;
    $mkdoc=function($v,$item,$state,$n,$o=[]) use($org,$at,&$docs_made){
        $vendor=get_post($v);
        $name=vf_name($v);
        if($item['kind']==='sign'){
            $signer=$o['signer']??vf_meta($v,'contact_name');
            return vf_insert('doc',$org,$name.', '.$item['label'],['vendor'=>$v,'item'=>$item['key'],'label'=>$item['label'],'kind'=>'sign','state'=>'approved',
                'signer'=>$signer,'signer_title'=>$o['title']??'Owner','signed_at'=>$at($n,'11:20'),'ip'=>'192.0.2.'.(10+$docs_made++),'text_hash'=>hash('sha256',VF_AGREEMENTS[$item['key']]??''),
                'company'=>vf_meta($v,'legal_name')?:$name,'note'=>'','reviewed_by'=>0,'reviewed_at'=>$at($n,'11:20')],['post_date'=>$at($n,'11:20')]);
        }
        $exp=$o['expires']??'';
        $lines=['Vendor: '.(vf_meta($v,'legal_name')?:$name),'Document: '.$item['label'],'Prepared for: Juniper & Rye Restaurant Group, Denver, CO'];
        if($exp)$lines[]='Valid until: '.vf_date_label($exp,'F j, Y');
        if($item['key']==='coi')array_push($lines,'General liability: $1,000,000 each occurrence / $2,000,000 aggregate','Certificate holder: Juniper & Rye Restaurant Group');
        if($item['key']==='w9')array_push($lines,'Taxpayer ID: xx-xxx'.vf_meta($v,'tax_last4'),'Signed and dated by the vendor');
        if($item['key']==='bank')array_push($lines,'Bank: '.vf_meta($v,'bank_name'),'Routing: 123456780 (test number)','Account ending '.vf_meta($v,'acct_last4'));
        $dir=vf_storage_dir($org.'/'.$v);
        $file=strtolower(wp_generate_password(24,false)).'.pdf';
        $pdf=vf_sample_pdf($item['label'],$lines);
        file_put_contents($dir.'/'.$file,$pdf);
        $slug=sanitize_file_name(strtolower(str_replace([' ','&'],['-','and'],$name.'-'.$item['label']))).'.pdf';
        return vf_insert('doc',$org,$name.', '.$item['label'],['vendor'=>$v,'item'=>$item['key'],'label'=>$item['label'],'kind'=>'upload','state'=>$state,
            'file'=>$org.'/'.$v.'/'.$file,'filename'=>$slug,'mime'=>'application/pdf','size'=>strlen($pdf),'stated_expires'=>$o['stated']??$exp,
            'expires'=>$state==='uploaded'?'':$exp,'reviewed_by'=>$o['by']??0,'reviewed_at'=>isset($o['by'])?$at($o['rn']??$n,'15:10'):'','note'=>$o['note']??'',
            'reminded'=>$o['reminded']??''],['post_date'=>$at($n,'09:4'.($docs_made++%10))]);
    };
    $profile=function($v,$p){
        foreach(['legal_name'=>$p[0],'dba'=>$p[1],'entity'=>$p[2],'tax_kind'=>$p[2]==='sole'?'ssn':'ein','tax_last4'=>$p[3],'address1'=>$p[4],'address2'=>'','city'=>$p[5],'addr_state'=>'CO','zip'=>$p[6],
            'country'=>'US','phone'=>$p[7],'website'=>'','remit_email'=>$p[8],'bank_name'=>$p[9],'routing'=>'123456780','acct_last4'=>$p[10]] as $k=>$val)vf_set($v,$k,$val);
    };
    $H=$uid['reviewer'];$M=$uid['admin'];$P=$uid['owner'];$D=$uid['requester'];
    $kick=vf_kick_calendar($org);
    $slots=[];
    foreach($kick as $date=>$times)foreach($times as $t)$slots[]=[$date,$t];
    // company, contact, email, category, checklist, state, invited (days ago), invited by
    $list=[
        ['Front Range Produce Co.','Lena Ortiz','lena@frontrange-produce.invalid','Produce','food','approved',-52,$H],
        ['Mile High Linen Supply','Tom Becker','tom@milehigh-linen.invalid','Linens & paper','supplier','approved',-34,$M],
        ['Coldline Refrigeration Services','Andre Kim','andre@coldline.invalid','Kitchen equipment','contractor','submitted',-6,$D],
        ['Bluebird Coffee Roasters','Sasha Patel','sasha@bluebird-roasters.invalid','Coffee & drinks','food','started',-3,$P],
        ['Summit Hood Cleaning','Ray Dominguez','ray@summit-hood.invalid','Facilities','contractor','changes',-9,$M],
        ['Prairie Paper Goods','Joan Whitaker','joan@prairie-paper.invalid','Linens & paper','supplier','invited',-2,$H],
        ['Clearwater Fish Market','Mei Lin','mei@clearwater-fish.invalid','Seafood','food','approved',-128,$P],
        ['Canyon Electric LLC','Ben Okafor','ben@canyon-electric.invalid','Facilities','contractor','submitted',-4,$D],
        ['Ledgerlight Bookkeeping','Clara Holm','clara@ledgerlight.invalid','Professional services','consultant','approved',-75,$P],
        ['Alder Street Bakery','Owen Fitch','owen@alder-bakery.invalid','Bakery','food','started',-12,$D],
        ['Brightline Pest Control','Gus Moreno','gus@brightline-pest.invalid','Facilities','contractor','rejected',-21,$M],
        ['Harvest Table Farms','Nora Lindqvist','nora@harvest-table.invalid','Produce','food','approved',-210,$H],
    ];
    $profiles=[
        'Front Range Produce Co.'=>['Front Range Produce Company LLC','Front Range Produce Co.','llc','4418','4800 Brighton Blvd','Denver','80216','(303) 555-0141','ar@frontrange-produce.invalid','First Example Bank','2210'],
        'Mile High Linen Supply'=>['Mile High Linen Supply Inc.','','corp','9031','1260 W Evans Ave','Denver','80223','(303) 555-0117','billing@milehigh-linen.invalid','First Example Bank','7754'],
        'Coldline Refrigeration Services'=>['Coldline Refrigeration Services LLC','Coldline','llc','6620','3355 Walnut St','Denver','80205','(720) 555-0188','office@coldline.invalid','Sample Credit Union','0912'],
        'Bluebird Coffee Roasters'=>['Bluebird Roasting Collective LLC','Bluebird Coffee Roasters','llc','1287','2901 Larimer St','Denver','80205','(720) 555-0163','sasha@bluebird-roasters.invalid','Sample Credit Union','4401'],
        'Summit Hood Cleaning'=>['Summit Hood & Duct Cleaning LLC','Summit Hood Cleaning','llc','5502','780 Kalamath St','Denver','80204','(303) 555-0129','ray@summit-hood.invalid','First Example Bank','3368'],
        'Clearwater Fish Market'=>['Clearwater Seafood Distributors Inc.','Clearwater Fish Market','corp','7744','5150 Race St','Denver','80216','(303) 555-0172','orders@clearwater-fish.invalid','First Example Bank','6120'],
        'Canyon Electric LLC'=>['Canyon Electric LLC','','llc','3091','1800 W 38th Ave','Denver','80211','(720) 555-0155','ben@canyon-electric.invalid','Sample Credit Union','8805'],
        'Ledgerlight Bookkeeping'=>['Clara Holm','Ledgerlight Bookkeeping','sole','2468','615 E 17th Ave','Denver','80203','(720) 555-0134','clara@ledgerlight.invalid','First Example Bank','5099'],
        'Harvest Table Farms'=>['Harvest Table Farms LLC','','llc','8152','12400 County Road 2','Brighton','80603','(303) 555-0196','nora@harvest-table.invalid','Sample Credit Union','2677'],
    ];
    $made=[];
    foreach($list as [$company,$contact,$email,$cat,$pk,$state,$n,$by]){
        $p=$packets[$pk];
        $v=vf_insert('vendor',$org,$company,['state'=>$state,'token'=>wp_generate_password(32,false),'contact_name'=>$contact,'contact_email'=>$email,'category'=>$cat,
            'packet'=>$p['name'],'items'=>$p['items'],'due'=>$day($n+10),'message'=>'','terms'=>$pk==='consultant'?'net15':'net30','track1099'=>in_array($pk,['consultant','contractor'],true)?1:0,
            'country'=>'US','invited_at'=>$at($n,'09:05'),'nudges'=>1,'last_mail'=>$at(min(-1,$n+4),'09:00'),'sample'=>1],['post_author'=>$by,'post_date'=>$at($n,'09:05')]);
        $made[$company]=$v;
        $ev($v,$n,'09:05','Invited by '.get_userdata($by)->display_name.' with the '.$p['name'].' checklist',$by);
        if($state!=='invited'){
            vf_set($v,'opened_at',$at($n,'13:30'));
            $ev($v,$n,'13:30',$contact.' opened the portal',0,$contact);
        }
        if(isset($profiles[$company])){
            $profile($v,$profiles[$company]);
            $ev($v,$n,'13:52',$contact.' saved the company details',0,$contact);
        }
    }
    $items=fn($v)=>array_column(vf_items($v),null,'key');
    // Approved vendors with everything on file.
    foreach(['Front Range Produce Co.'=>[-52,-45,['coi'=>18,'food'=>140]],'Mile High Linen Supply'=>[-34,-29,['coi'=>210]],'Ledgerlight Bookkeeping'=>[-75,-71,[]],
        'Clearwater Fish Market'=>[-128,-120,['coi'=>95,'food'=>-3]],'Harvest Table Farms'=>[-210,-204,['coi'=>6,'food'=>160]]] as $company=>[$n,$done,$exps]){
        $v=$made[$company];
        foreach($items($v) as $k=>$it){
            $exp=$it['expires']?$day($exps[$k]??300):'';
            $expired=$exp && $exp<vf_today();
            $mkdoc($v,$it,$expired?'expired':'approved',$n+1,['expires'=>$exp,'by'=>$H,'rn'=>$done-1]);
            if($it['kind']==='upload')$ev($v,$done-1,'15:10',$it['label'].' approved by Hannah Cho'.($exp?', valid until '.vf_date_label($exp,'M j, Y'):''),$H);
        }
        vf_set($v,'submitted_at',$at($n+1,'16:00'));
        vf_set($v,'approved_at',$at($done,'10:30'));
        vf_set($v,'decided_by',$P);
        $ev($v,$n+1,'16:00',vf_meta($v,'contact_name').' sent everything for review',0,vf_meta($v,'contact_name'));
        $ev($v,$done,'10:30','Vendor approved by Priya Raman',$P);
    }
    $ev($made['Clearwater Fish Market'],-3,'00:05','Food safety certificate expired on '.vf_date_label($day(-3),'M j, Y'));
    // Harvest Table Farms uploaded a renewed certificate of insurance before the old one runs out.
    $ht=$made['Harvest Table Farms'];
    $mkdoc($ht,$items($ht)['coi'],'uploaded',-1,['stated'=>$day(371)]);
    $ev($ht,-1,'08:12','Nora Lindqvist uploaded Certificate of insurance (harvest-table-farms-certificate-of-insurance.pdf) as a renewal',0,'Nora Lindqvist');
    // Coldline: in review, one document approved so far, kickoff booked.
    $v=$made['Coldline Refrigeration Services'];
    foreach($items($v) as $k=>$it){
        if($k==='w9'){ $mkdoc($v,$it,'approved',-2,['by'=>$H,'rn'=>-1]); continue; }
        $mkdoc($v,$it,'uploaded',-2,['stated'=>$it['expires']?$day($k==='coi'?290:($k==='license'?410:180)):'']);
    }
    vf_set($v,'submitted_at',$at(-1,'17:40'));
    $ev($v,-2,'10:15','Andre Kim uploaded 5 documents and signed the Mutual NDA',0,'Andre Kim');
    $ev($v,-1,'17:40','Andre Kim sent everything for review',0,'Andre Kim');
    $ev($v,-1,'15:10','Form W-9 approved by Hannah Cho',$H);
    // Canyon Electric: just sent everything in, also booked a call.
    $v=$made['Canyon Electric LLC'];
    foreach($items($v) as $k=>$it)$mkdoc($v,$it,'uploaded',-1,['stated'=>$it['expires']?$day($k==='coi'?330:($k==='license'?520:240)):'','signer'=>'Ben Okafor','title'=>'Managing member']);
    vf_set($v,'submitted_at',$at(0,'07:55'));
    $ev($v,0,'07:55','Ben Okafor sent everything for review',0,'Ben Okafor');
    foreach([['Coldline Refrigeration Services',0],['Canyon Electric LLC',2]] as [$company,$i]){
        if(!isset($slots[$i]))continue;
        [$date,$time]=$slots[$i];
        $v=$made[$company];
        add_option(vf_slot_key($org,$date,$time),$v,'',false);
        vf_set($v,'kickoff',['date'=>$date,'time'=>$time,'len'=>30]);
        $ev($v,-1,'18:02',vf_meta($v,'contact_name').' booked the kickoff call for '.vf_date_label($date,'l, F j').' at '.vf_time_label($time),0,vf_meta($v,'contact_name'));
    }
    // Bluebird: halfway through.
    $v=$made['Bluebird Coffee Roasters'];
    $it=$items($v);
    $mkdoc($v,$it['w9'],'uploaded',-1);
    $mkdoc($v,$it['code'],'approved',-1,['signer'=>'Sasha Patel','title'=>'Founder']);
    $ev($v,-1,'14:20','Sasha Patel uploaded Form W-9 and signed the Supplier code of conduct',0,'Sasha Patel');
    // Summit Hood: changes requested on the insurance certificate.
    $v=$made['Summit Hood Cleaning'];
    foreach($items($v) as $k=>$it){
        if($k==='coi'){ $mkdoc($v,$it,'rejected',-5,['by'=>$H,'rn'=>-4,'stated'=>$day(150),'note'=>'Juniper & Rye isn\'t listed as certificate holder, and general liability is $500,000. We need $1,000,000 each occurrence.']); continue; }
        $mkdoc($v,$it,'approved',-5,['expires'=>$it['expires']?$day($k==='license'?400:200):'','by'=>$H,'rn'=>-4,'signer'=>'Ray Dominguez','title'=>'Owner']);
    }
    vf_set($v,'submitted_at',$at(-5,'16:30'));
    vf_set($v,'changes_note','Thanks Ray. Everything else is approved. Please ask your insurance agent for a new certificate that names Juniper & Rye Restaurant Group as certificate holder, with at least $1,000,000 general liability each occurrence.');
    $ev($v,-5,'16:30','Ray Dominguez sent everything for review',0,'Ray Dominguez');
    $ev($v,-4,'15:10','Certificate of insurance rejected by Hannah Cho: Juniper & Rye isn\'t listed as certificate holder, and general liability is $500,000.',$H);
    $ev($v,-4,'15:22','Changes requested by Hannah Cho: please send a new certificate naming us as certificate holder, with $1,000,000 general liability.',$H);
    // Alder Street Bakery: started late, now overdue.
    $v=$made['Alder Street Bakery'];
    vf_set($v,'due',$day(-2));
    $mkdoc($v,$items($v)['w9'],'uploaded',-8);
    $ev($v,-8,'11:00','Owen Fitch uploaded Form W-9',0,'Owen Fitch');
    // Brightline: rejected.
    $v=$made['Brightline Pest Control'];
    vf_set($v,'decided_by',$M);
    $ev($v,-15,'09:40','Vendor rejected by Marcus Bell: no state pesticide applicator license, which we need for pest control in our kitchens.',$M);
    add_post_meta($made['Front Range Produce Co.'],'_vf_event',['t'=>$at(-20,'12:10'),'text'=>'Lena confirmed Tuesday and Friday deliveries to all four restaurants. Terms agreed at Net 30.','uid'=>$D,'who'=>'','note'=>1]);
    add_post_meta($made['Coldline Refrigeration Services'],'_vf_event',['t'=>$at(-1,'16:02'),'text'=>'They service the walk-ins at Larimer and Tennyson. Need them approved before the Jan maintenance window.','uid'=>$D,'who'=>'','note'=>1]);

    // Alerts, oldest first so ids follow time.
    $alerts=[
        [-9,'09:05','invited','Marcus Bell invited Summit Hood Cleaning (On-site contractor)','vendor','Summit Hood Cleaning'],
        [-6,'09:05','invited','Diego Alvarez invited Coldline Refrigeration Services (On-site contractor)','vendor','Coldline Refrigeration Services'],
        [-5,'16:30','submitted','Summit Hood Cleaning finished onboarding. 4 documents are waiting for review.','vendor','Summit Hood Cleaning'],
        [-4,'15:22','changes','Hannah Cho asked Summit Hood Cleaning for changes','vendor','Summit Hood Cleaning'],
        [-3,'00:05','expired','Clearwater Fish Market\'s Food safety certificate expired on '.vf_date_label($day(-3)).'.','vendor','Clearwater Fish Market'],
        [-3,'13:30','opened','Sasha Patel from Bluebird Coffee Roasters opened their portal','vendor','Bluebird Coffee Roasters'],
        [-2,'00:05','overdue','Alder Street Bakery hasn\'t finished onboarding. It was due '.vf_date_label($day(-2)).'.','vendor','Alder Street Bakery'],
        [-2,'09:05','invited','Hannah Cho invited Prairie Paper Goods (Goods supplier)','vendor','Prairie Paper Goods'],
        [-1,'08:12','renewal','Harvest Table Farms uploaded a new Certificate of insurance. It\'s waiting for review.','vendor','Harvest Table Farms'],
        [-1,'17:40','submitted','Coldline Refrigeration Services finished onboarding. 4 documents are waiting for review.','vendor','Coldline Refrigeration Services'],
        [-1,'18:02','kickoff','Coldline Refrigeration Services booked a 30-minute kickoff call','vendor','Coldline Refrigeration Services'],
        [0,'07:55','submitted','Canyon Electric LLC finished onboarding. 5 documents are waiting for review.','vendor','Canyon Electric LLC'],
    ];
    $first_new=0;
    foreach($alerts as $i=>[$n,$hm,$kind,$text,$aud,$company]){
        $v=$made[$company];
        $id=vf_insert('alert',$org,$text,['kind'=>$kind,'aud'=>$aud,'vendor'=>$v,'owner'=>(int)get_post_field('post_author',$v)],['post_date'=>$at($n,$hm)]);
        if($i===7)$first_new=$id;
    }
    foreach($uid as $id)update_user_meta($id,'vf_seen_alert',$first_new);
    // Reminder flags so the sweep doesn't repeat what the sample already shows.
    foreach(vf_posts('doc',$org) as $d){
        if(vf_doc_state($d)==='approved' && vf_meta($d,'expires') && vf_days_until(vf_meta($d,'expires'))<=30)vf_set($d,'reminded',$day(-2));
    }
    foreach(['Alder Street Bakery'] as $c)vf_set($made[$c],'overdue_flag',1);
    set_transient('vf_swept_'.$org,1,5*MINUTE_IN_SECONDS);
    $GLOBALS['vf_sample_creds']="Juniper & Rye Restaurant Group (sample workspace)\n".implode("\n",$creds)."\n\nVendor portal for Bluebird Coffee Roasters (half done):\n".vf_portal_url($made['Bluebird Coffee Roasters'])."\nVendor portal for Prairie Paper Goods (not opened yet):\n".vf_portal_url($made['Prairie Paper Goods']);
    return $org;
}
