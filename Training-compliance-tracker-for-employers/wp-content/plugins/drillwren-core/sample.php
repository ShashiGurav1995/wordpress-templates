<?php
defined('ABSPATH') || exit;
/* Sample workspace: Fernhaven Freight & Storage, a fictional warehouse and delivery business in Tacoma, Washington.
 * Dates are relative to the moment the sample is loaded. Every sample record is flagged so it can be removed in one go. */

function dw_sample_pdf($title,$lines=[]){
    $esc=fn($t)=>str_replace(['\\','(',')'],['\\\\','\\(','\\)'],$t);
    $y=500;
    $body="0.06 0.32 0.34 rg 0 552 792 60 re f\n1 1 1 rg BT /F1 24 Tf 48 572 Td (CERTIFICATE OF COMPLETION) Tj ET\n0 0 0 rg BT /F1 26 Tf 48 $y Td (".$esc($title).") Tj ET\n";
    foreach(array_merge($lines,['','SAMPLE ONLY. Not a real certificate.']) as $l){
        $y-=30;
        $body.="BT /F1 14 Tf 48 $y Td (".$esc($l).") Tj ET\n";
    }
    $body.="1 0.42 0.24 RG 4 w 24 24 744 564 re S\n";
    $objs=['<< /Type /Catalog /Pages 2 0 R >>','<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 792 612] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>','<< /Length '.strlen($body)." >>\nstream\n".$body."endstream"];
    $pdf="%PDF-1.4\n";$off=[];
    foreach($objs as $i=>$o){$off[]=strlen($pdf);$pdf.=($i+1)." 0 obj\n$o\nendobj\n";}
    $x=strlen($pdf);
    $pdf.="xref\n0 ".(count($objs)+1)."\n0000000000 65535 f \n";
    foreach($off as $o)$pdf.=sprintf("%010d 00000 n \n",$o);
    return $pdf."trailer\n<< /Size ".(count($objs)+1)." /Root 1 0 R >>\nstartxref\n$x\n%%EOF\n";
}
function dw_sample_file($org,$person,$course,$name,$done,$provider){
    $rel=(int)$org.'/'.(int)$person.'/'.strtolower(dw_token(24)).'.pdf';
    dw_storage_dir((int)$org.'/'.(int)$person);
    $pdf=dw_sample_pdf($course,['Awarded to '.$name,'Completed '.dw_date_label($done,'F j, Y'),'Provider: '.$provider]);
    file_put_contents(dw_storage_dir().'/'.$rel,$pdf);
    return ['file'=>$rel,'name'=>sanitize_file_name(strtolower(str_replace(' ','-',$course.'-'.$name)).'.pdf'),'mime'=>'application/pdf','size'=>strlen($pdf),'at'=>current_time('mysql')];
}
function dw_sample_loaded(){ return (int)get_option('dw_sample_org'); }

function dw_sample_load(){
    if(dw_sample_loaded())return null;
    $staff=[
        'owner'=>['demo_owner','Maya Okafor','maya@fernhaven.invalid'],
        'admin'=>['demo_admin','Grace Lindqvist','grace@fernhaven.invalid'],
        'manager'=>['demo_manager','Tomás Herrera','tomas@fernhaven.invalid'],
        'employee'=>['demo_employee','Jordan Ellis','jordan@fernhaven.invalid'],
    ];
    foreach($staff as [$login,$name,$email]){
        if(username_exists($login) || email_exists($email))return 'A user called '.$login.' or '.$email.' already exists. Remove it first.';
    }
    mt_srand(4207);
    $today=dw_today();
    $day=fn($n)=>dw_add_days($today,$n);
    $creds=[];$u=[];
    foreach($staff as $role=>[$login,$name,$email]){
        $pass=wp_generate_password(14,false,false);
        $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'dw_member']);
        if(is_wp_error($uid))return $uid->get_error_message();
        update_user_meta($uid,'dw_sample',1);
        $u[$role]=$uid;
        $creds[]=[$role,$login,$pass,$name];
    }
    $org=dw_create_org('Fernhaven Freight & Storage',$u['owner'],'11-50');
    update_option('dw_sample_org',$org,false);
    dw_set($org,'sample',1);
    foreach(['admin','manager','employee'] as $r){update_user_meta($u[$r],'dw_org',$org);update_user_meta($u[$r],'dw_role',$r);}
    dw_set($org,'address',"Fernhaven Freight & Storage\n4410 Marine View Dr\nTacoma, WA 98422");
    $sites=['Tacoma warehouse','Kent depot'];
    $positions=['Warehouse lead','Forklift operator','Picker packer','Delivery driver','Office'];
    dw_set($org,'sites',$sites);
    dw_set($org,'positions',$positions);
    $old=gmdate('Y-m-d H:i:s',strtotime('-3 years'));
    $courses=[
        'fork'=>['Forklift operator','Equipment & licences',36,'classroom',7,['Forklift operator','Warehouse lead'],'FLT','Evergreen Lift Training','US OSHA 29 CFR 1910.178(l): operator evaluation at least every three years, refresher after any incident or near miss.',8],
        'aid'=>['First aid, CPR and AED','First aid',24,'classroom',60,['Warehouse lead','Office'],'FA','Puget Sound First Aid','Two-year certificate. One certified first aider per shift at each site.',6],
        'hcs'=>['Hazard communication (GHS)','Health & safety',0,'onthejob',10,['Warehouse lead','Forklift operator','Picker packer'],'HCS','In house','US OSHA 29 CFR 1910.1200: at initial assignment and when a new chemical hazard comes in.',1],
        'fire'=>['Fire extinguisher use','Fire & emergency',12,'classroom',30,[],'FIRE','Fernhaven safety team','US OSHA 29 CFR 1910.157(g): on hire and at least once a year.',1],
        'harass'=>['Harassment prevention','HR & conduct',24,'online',90,[],'HR','Online course','Company policy: every two years for everyone, every year for leads.',1],
        'drive'=>['Defensive driving','Industry specific',24,'external',30,['Delivery driver'],'DRV','Cascade Driver Academy','Required by our fleet insurer for anyone driving a company van.',4],
        'lift'=>['Manual handling and lifting','Health & safety',12,'onthejob',14,['Forklift operator','Picker packer','Delivery driver'],'MH','In house','Company policy after two back injuries in 2023.',1],
        'dock'=>['Loading dock safety','Health & safety',12,'classroom',14,['Warehouse lead','Forklift operator','Picker packer','Delivery driver'],'DOCK','Fernhaven safety team','Dock locks, wheel chocks, trailer creep and the dock plate.',1.5],
    ];
    $cid=[];
    foreach($courses as $k=>[$title,$cat,$renew,$delivery,$grace,$applies,$code,$provider,$rule,$hours]){
        $cid[$k]=dw_insert('course',$org,$title,['category'=>$cat,'renew'=>$renew,'delivery'=>$delivery,'grace'=>$grace,'applies'=>$applies,'code'=>$code,'provider'=>$provider,'rule'=>$rule,'hours'=>$hours,'evidence'=>in_array($k,['fork','aid','drive'],true)?'cert':'any'],['post_date'=>get_date_from_gmt($old),'post_date_gmt'=>$old]);
        dw_history($cid[$k],'Course added',$u['admin']);
    }
    // [name, position, site, manager key, started days ago, has email]
    $people=[
        ['Tomás Herrera','Warehouse lead','Tacoma warehouse','owner',2240],
        ['Jordan Ellis','Forklift operator','Tacoma warehouse','manager',1180],
        ['Luis Romero','Forklift operator','Tacoma warehouse','manager',1620],
        ['Keisha Moore','Forklift operator','Tacoma warehouse','manager',900],
        ['Ben Carter','Picker packer','Tacoma warehouse','manager',9],
        ['Hana Sato','Picker packer','Tacoma warehouse','manager',44],
        ['Dmitri Volkov','Picker packer','Tacoma warehouse','manager',760],
        ['Fatima Noor','Picker packer','Tacoma warehouse','manager',530],
        ['Sam Whitaker','Forklift operator','Tacoma warehouse','manager',1410],
        ['Rosa Jiménez','Picker packer','Tacoma warehouse','manager',610],
        ['Ethan Clarke','Picker packer','Tacoma warehouse','manager',350],
        ['Lily Tran','Forklift operator','Tacoma warehouse','manager',1050],
        ['Marisol Vega','Warehouse lead','Kent depot','admin',1900],
        ['Aaliyah Brooks','Delivery driver','Kent depot','admin',980],
        ['Owen Price','Delivery driver','Kent depot','admin',1330],
        ['Victor Mensah','Delivery driver','Kent depot','admin',700],
        ['Chloe Bennett','Delivery driver','Kent depot','admin',420],
        ['Ravi Kapoor','Picker packer','Kent depot','admin',820],
        ['Nora Fitzgerald','Forklift operator','Kent depot','admin',1260],
        ['Isaac Webb','Delivery driver','Kent depot','admin',260],
        ['Mei Lin','Picker packer','Kent depot','admin',122],
        ['Grace Lindqvist','Office','Tacoma warehouse','owner',1500],
        ['Paul Andersen','Office','Tacoma warehouse','admin',640],
        ['Maya Okafor','Office','Tacoma warehouse','',2600],
    ];
    $pid=[];
    foreach($people as $i=>[$name,$pos,$site,$mgr,$ago]){
        $slug=strtolower(preg_replace('/[^a-z]/i','',iconv('UTF-8','ASCII//TRANSLIT',strtok($name,' '))));
        $id=dw_insert('person',$org,$name,['email'=>$slug.'@fernhaven.invalid','position'=>$pos,'site'=>$site,'start'=>$day(-$ago),'manager'=>$mgr?$u[$mgr]:0,'empno'=>'FH-'.(1040+$i*7),'phone'=>'']);
        dw_history($id,'Added to the roster',$u['admin']);
        $pid[$name]=$id;
    }
    $link=['Tomás Herrera'=>'manager','Jordan Ellis'=>'employee','Grace Lindqvist'=>'admin','Maya Okafor'=>'owner'];
    foreach($link as $n=>$r){dw_set($pid[$n],'user',$u[$r]);update_user_meta($u[$r],'dw_person',$pid[$n]);}
    dw_set($pid['Jordan Ellis'],'token',dw_token(32));

    // Special cases: [person, course] => [state, days offset]. "exp" sets the expiry that many days from today, "pend" adds an upload waiting for a check.
    $special=[
        'Jordan Ellis|fork'=>['exp',12],'Jordan Ellis|harass'=>['pend',-6],
        'Luis Romero|fork'=>['exp',-9],
        'Keisha Moore|dock'=>['exp',27],
        'Aaliyah Brooks|drive'=>['exp',19],
        'Owen Price|drive'=>['reject',-41],
        'Marisol Vega|aid'=>['exp_pend',24],
        'Grace Lindqvist|harass'=>['exp',5],
        'Victor Mensah|fire'=>['exp',-3],
        'Chloe Bennett|lift'=>['exp',16],
        'Sam Whitaker|lift'=>['none',0],
        'Nora Fitzgerald|fork'=>['exp',33],
        'Ravi Kapoor|hcs'=>['pend',-2],
        'Isaac Webb|drive'=>['pend',-4],
    ];
    $files=0;
    $rec=function($p,$c,$done,$exp,$state,$extra=[])use($org,$u,$courses,$cid,&$files){
        $ck=array_search($c,$cid,true);
        $prov=$courses[$ck][7];
        $meta=['person'=>$p,'course'=>$c,'done'=>$done,'expires'=>$exp,'provider'=>$prov,'certno'=>in_array($ck,['fork','aid','drive'],true)?strtoupper(substr($ck,0,2)).'-'.mt_rand(10000,99999):'','by'=>$extra['by']??$u['admin'],'source'=>$extra['source']??'upload','state'=>$state];
        if($state!=='pending'){$meta['verified_by']=$extra['vby']??$u['admin'];$meta['verified_at']=$done.' 15:'.str_pad((string)mt_rand(10,59),2,'0',STR_PAD_LEFT).':00';}
        if(!empty($extra['note']))$meta['reject_note']=$extra['note'];
        if(!empty($extra['session']))$meta['session']=$extra['session'];
        $id=dw_insert('record',$org,$courses[$ck][0].' for '.dw_name($p),$meta,['post_date'=>$done.' 12:00:00','post_date_gmt'=>get_gmt_from_date($done.' 12:00:00')]);
        if(!empty($extra['file']) || $state==='pending' || (in_array($ck,['fork','aid','drive'],true))){
            dw_set($id,'file',dw_sample_file($org,$p,$courses[$ck][0],dw_name($p),$done,$prov));
            $files++;
        }
        dw_history($id,$state==='pending'?'Uploaded for a manager to check':($state==='rejected'?'Sent back: "'.($extra['note']??'').'"':'Recorded and accepted'),$meta['by'],$state==='pending'?'submitted':($state==='rejected'?'rejected':'verified'));
        return $id;
    };
    foreach($people as [$name,$pos,$site,$mgr,$ago]){
        $p=$pid[$name];
        foreach($courses as $k=>$c){
            $applies=!$c[5] || in_array($pos,$c[5],true);
            if(!$applies)continue;
            $renew=$c[2];$grace=$c[4];
            $sp=$special[$name.'|'.$k]??null;
            // New starters: Ben is still inside every window, Hana has gone past the short ones.
            if($ago<$grace)continue;
            if($name==='Hana Sato' && in_array($k,['lift','dock','hcs'],true))continue;
            if($sp && $sp[0]==='none')continue;
            if($sp && in_array($sp[0],['exp','exp_pend'],true)){
                $exp=$day($sp[1]);
                $done=dw_add_months($exp,-$renew);
                $rec($p,$cid[$k],$done,$exp,'verified');
                if($sp[0]==='exp_pend'){
                    $nd=$day(-3);
                    $rec($p,$cid[$k],$nd,dw_add_months($nd,$renew),'pending',['by'=>$u['admin'],'file'=>1]);
                }
                continue;
            }
            if($sp && $sp[0]==='reject'){
                $exp=$day($sp[1]);
                $rec($p,$cid[$k],dw_add_months($exp,-$renew),$exp,'verified');
                $nd=$day(-5);
                $rec($p,$cid[$k],$nd,dw_add_months($nd,$renew),'rejected',['by'=>$u['admin'],'vby'=>$u['admin'],'note'=>'The photo is too blurry to read the expiry date. Please upload a clearer scan.','file'=>1]);
                continue;
            }
            if($sp && $sp[0]==='pend'){
                if($renew || $k==='hcs'){
                    $nd=$day($sp[1]);
                    $by=$name==='Jordan Ellis'?$u['employee']:$u['admin'];
                    $rec($p,$cid[$k],$nd,$renew?dw_add_months($nd,$renew):'','pending',['by'=>$by,'file'=>1]);
                    if($name==='Jordan Ellis'){
                        // Jordan's old harassment certificate is still valid for a few weeks.
                        $exp=$day(21);$rec($p,$cid[$k],dw_add_months($exp,-$renew),$exp,'verified');
                    }
                }
                continue;
            }
            // Everyone else is in date with room to spare.
            $span=$renew?$renew*30:600;
            $back=(int)round($span*(0.12+mt_rand(0,55)/100));
            $back=min($back,max(1,$ago-mt_rand(1,max(1,min(20,$ago-1)))));
            if($renew && $span-$back<45)$back=$span-60-mt_rand(0,40);
            $done=$day(-max(1,$back));
            $rec($p,$cid[$k],$done,$renew?dw_add_months($done,$renew):'','verified');
        }
    }
    // A course Mei Lin needs that she hasn't done: manual handling, past its 14-day window, so it shows as overdue.
    foreach(dw_posts('record',$org,['meta_query'=>[['key'=>'_dw_person','value'=>$pid['Mei Lin']],['key'=>'_dw_course','value'=>$cid['lift']]]]) as $r)wp_delete_post($r->ID,true);
    // One finished session with attendance: last month's fire extinguisher class at Kent.
    $past=dw_insert('session',$org,'Fire extinguisher use, '.dw_date_label($day(-24),'M j'),['course'=>$cid['fire'],'date'=>$day(-24),'time'=>'14:00','minutes'=>60,'seats'=>10,'location'=>'Yard, Kent depot','trainer'=>'Fernhaven safety team','details'=>'Hands-on with the training extinguisher. Wear closed shoes.','state'=>'done']);
    $came=[];
    foreach(['Aaliyah Brooks','Chloe Bennett','Ravi Kapoor','Isaac Webb','Mei Lin','Nora Fitzgerald'] as $n){
        $p=get_post($pid[$n]);
        dw_book(get_post($past),$p);
        foreach(dw_posts('record',$org,['meta_query'=>[['key'=>'_dw_person','value'=>$p->ID],['key'=>'_dw_course','value'=>$cid['fire']]]]) as $r)wp_delete_post($r->ID,true);
        $rec($p->ID,$cid['fire'],$day(-24),dw_add_months($day(-24),12),'verified',['source'=>'session','session'=>$past,'by'=>$u['admin']]);
        $came[]=$p->ID;
    }
    dw_set($past,'attended',$came);
    dw_history($past,'Scheduled by Grace Lindqvist',$u['admin']);
    dw_history($past,'Attendance taken: 6 of 6 attended',$u['admin'],'done');
    // Yesterday's dock class still needs its attendance taken.
    $yday=dw_insert('session',$org,'Loading dock safety, '.dw_date_label($day(-1),'M j'),['course'=>$cid['dock'],'date'=>$day(-1),'time'=>'07:30','minutes'=>90,'seats'=>6,'location'=>'Dock 4, Tacoma warehouse','trainer'=>'Tomás Herrera','details'=>'Before the first trailer. Meet at the dock 4 board.','state'=>'open']);
    foreach(['Keisha Moore','Ethan Clarke','Fatima Noor'] as $n)dw_book(get_post($yday),get_post($pid[$n]));
    dw_history($yday,'Scheduled by Tomás Herrera',$u['manager']);
    // Upcoming sessions with bookings.
    $up=[
        ['fork',6,'08:00',240,6,'Training bay, Tacoma warehouse','Evergreen Lift Training','Refresher and practical evaluation. Bring your current card.',['Jordan Ellis','Luis Romero']],
        ['aid',12,'09:00',360,10,'Break room, Tacoma warehouse','Puget Sound First Aid','Full day. Lunch is provided.',['Marisol Vega','Paul Andersen','Tomás Herrera']],
        ['drive',9,'13:00',240,8,'Cascade Driver Academy, Auburn','Cascade Driver Academy','Classroom and an on-road assessment in a company van.',['Aaliyah Brooks','Owen Price']],
        ['lift',3,'06:45',45,12,'Shift huddle area, Kent depot','Marisol Vega','Short practical before the morning shift.',['Chloe Bennett','Mei Lin']],
        ['fire',19,'14:00',60,10,'Yard, Tacoma warehouse','Fernhaven safety team','Hands-on with the training extinguisher.',['Victor Mensah','Ben Carter','Hana Sato']],
    ];
    foreach($up as [$k,$in,$time,$mins,$seats,$loc,$trainer,$details,$who]){
        $s=dw_insert('session',$org,$courses[$k][0].', '.dw_date_label($day($in),'M j'),['course'=>$cid[$k],'date'=>$day($in),'time'=>$time,'minutes'=>$mins,'seats'=>$seats,'location'=>$loc,'trainer'=>$trainer,'details'=>$details,'state'=>'open']);
        dw_history($s,'Scheduled by '.($k==='lift'?'Grace Lindqvist':'Tomás Herrera'),$k==='lift'?$u['admin']:$u['manager']);
        foreach($who as $n){dw_book(get_post($s),get_post($pid[$n]));dw_history($s,$n.' booked',$u['manager'],'booked');dw_history($pid[$n],'Booked on '.dw_name($s),$u['manager'],'booked');}
    }
    // Plan: Team, paid monthly in test mode for a few months.
    dw_change_plan($org,'team','month');
    $inv=[];
    for($m=3;$m>=0;$m--)$inv[]=['date'=>dw_add_months($today,-$m),'plan'=>'team','cycle'=>'month','amount'=>dw_charge('team','month'),'number'=>'DW-'.$org.'-'.(4-$m),'status'=>'Paid (test mode)'];
    dw_set($org,'invoices',array_reverse($inv));
    dw_alert($org,'team','Tomás Herrera joined the workspace as Manager.','admins');
    dw_alert($org,'team','Jordan Ellis joined the workspace as Employee.','admins');
    dw_sweep_org($org,true);
    // People who already saw their alerts start with only the latest few unread.
    $all=dw_posts('alert',$org,['fields'=>'ids']);
    sort($all);
    foreach($u as $uid)update_user_meta($uid,'dw_seen_alert',$all[max(0,count($all)-6)]??0);
    foreach(dw_posts('alert',$org,['fields'=>'ids']) as $a)update_post_meta($a,'_dw_sample',1);
    return $creds;
}
function dw_sample_remove(){
    $org=dw_sample_loaded();
    if($org && get_post_type($org)==='dw_org')wp_delete_post($org,true);
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(get_users(['meta_key'=>'dw_sample','meta_value'=>1]) as $u)wp_delete_user($u->ID);
    delete_option('dw_sample_org');
}
