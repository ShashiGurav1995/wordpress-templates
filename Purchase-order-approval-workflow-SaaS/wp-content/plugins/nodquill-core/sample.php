<?php
defined('ABSPATH') || exit;
/* Sample workspace: Copperline Brewing Co., a fictional brewery and taproom in Portland, Oregon.
 * Times are relative to the moment the sample is loaded. Every sample record is flagged so it can be removed in one go. */

function nq_sample_pdf($title,$lines=[]){
    $esc=fn($t)=>str_replace(['\\','(',')'],['\\\\','\\(','\\)'],$t);
    $y=740;
    $body="BT /F1 22 Tf 72 $y Td (".$esc($title).") Tj ET\n";
    foreach(array_merge($lines,['','SAMPLE ONLY. Not a real document.']) as $l){
        $y-=26;
        $body.="BT /F1 12 Tf 72 $y Td (".$esc($l).") Tj ET\n";
    }
    $body.="0.15 0.28 0.85 RG 3 w 60 60 492 680 re S\n";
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
function nq_sample_file($org,$po,$title,$lines,$name){
    $rel=(int)$org.'/'.(int)$po.'/'.strtolower(nq_token(24)).'.pdf';
    nq_storage_dir((int)$org.'/'.(int)$po);
    $pdf=nq_sample_pdf($title,$lines);
    file_put_contents(nq_storage_dir().'/'.$rel,$pdf);
    return ['file'=>$rel,'name'=>$name,'mime'=>'application/pdf','size'=>strlen($pdf),'at'=>current_time('mysql')];
}
function nq_sample_loaded(){ return (int)get_option('nq_sample_org'); }

function nq_sample_load(){
    if(nq_sample_loaded())return null;
    $people=[
        'owner'=>['demo_owner','Rosa Delgado','rosa@copperline.invalid'],
        'admin'=>['demo_finance','Marcus Bell','marcus@copperline.invalid'],
        'approver'=>['demo_approver','Priya Natarajan','priya@copperline.invalid'],
        'requester'=>['demo_requester','Jamie Okoro','jamie@copperline.invalid'],
    ];
    foreach($people as [$login,$name,$email]){
        if(username_exists($login) || email_exists($email))return 'A user called '.$login.' or '.$email.' already exists. Remove it first.';
    }
    $creds=[];$u=[];
    foreach($people as $role=>[$login,$name,$email]){
        $pass=wp_generate_password(14,false,false);
        $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'nq_member']);
        if(is_wp_error($uid))return $uid->get_error_message();
        update_user_meta($uid,'nq_sample',1);
        $u[$role]=$uid;
        $creds[]=[$role,$login,$pass,$name];
    }
    $org=nq_create_org('Copperline Brewing Co.',$u['owner'],'11-50');
    update_option('nq_sample_org',$org,false);
    nq_set($org,'sample',1);
    foreach(['admin','approver','requester'] as $r){update_user_meta($u[$r],'nq_org',$org);update_user_meta($u[$r],'nq_role',$r);}
    nq_set($org,'address',"Copperline Brewing Co.\n2140 SE Division St\nPortland, OR 97202");
    nq_set($org,'departments',[
        'Brewing'=>['budget'=>18000,'head'=>$u['approver']],
        'Taproom'=>['budget'=>6000,'head'=>$u['owner']],
        'Facilities'=>['budget'=>4000,'head'=>$u['admin']],
        'Marketing'=>['budget'=>3000,'head'=>$u['owner']],
        'Office'=>['budget'=>1500,'head'=>$u['admin']],
    ]);
    nq_set($org,'rules',[
        's1'=>['id'=>'s1','name'=>'Department head','min'=>500,'dept'=>'','who'=>'dept_head','on'=>1],
        's2'=>['id'=>'s2','name'=>'Finance review','min'=>2500,'dept'=>'','who'=>'role:admin','on'=>1],
        's3'=>['id'=>'s3','name'=>'Owner sign-off','min'=>10000,'dept'=>'','who'=>'role:owner','on'=>1],
    ]);
    // A paid Team workspace, so multi-step rules, budgets and late-approval reminders are all on.
    $start=nq_now()->modify('-40 days');
    nq_set($org,'plan','team');nq_set($org,'cycle','month');nq_set($org,'status','active');
    nq_set($org,'period_end',nq_now()->modify('+20 days')->format('Y-m-d'));
    nq_set($org,'invoices',[['date'=>$start->modify('+30 days')->format('Y-m-d'),'plan'=>'team','cycle'=>'month','amount'=>39,'number'=>'NQ-'.$org.'-2','status'=>'Paid (test mode)'],['date'=>$start->format('Y-m-d'),'plan'=>'team','cycle'=>'month','amount'=>39,'number'=>'NQ-'.$org.'-1','status'=>'Paid (test mode)']]);

    $vendors=[
        'hops'=>['Cascade Hop Growers','Dale Whitcomb','orders@cascadehops.invalid','(503) 555-0142','Net 30','Inventory & materials',"8800 Hopyard Rd NE\nWoodburn, OR 97071"],
        'malt'=>['Ridgeline Malt Supply','Teresa Pham','sales@ridgelinemalt.invalid','(509) 555-0177','Net 30','Inventory & materials',"410 Elevator St\nSpokane, WA 99202"],
        'keg'=>['Northwest Keg & Cask','Arjun Mehta','quotes@nwkeg.invalid','(503) 555-0110','Net 45','Equipment',"1525 NW 19th Ave\nPortland, OR 97209"],
        'glass'=>['Bridgetown Glassware','Lena Fischer','hello@bridgetownglass.invalid','(971) 555-0163','Net 15','Inventory & materials',"77 N Interstate Ave\nPortland, OR 97227"],
        'print'=>['Alder Street Printing','Sam Okafor','jobs@alderprint.invalid','(503) 555-0188','Net 30','Marketing',"915 SW Alder St\nPortland, OR 97205"],
        'chill'=>['Pacific Glycol & Refrigeration','Mike Ruiz','service@pacglycol.invalid','(503) 555-0131','Due on receipt','Services & repairs',"3300 NE Columbia Blvd\nPortland, OR 97211"],
        'clean'=>['Evergreen Janitorial Supply','Grace Liu','orders@evergreenjs.invalid','(360) 555-0154','Net 15','Office supplies',"2201 Main St\nVancouver, WA 98660"],
        'pos'=>['Tapline POS','Support desk','billing@taplinepos.invalid','(888) 555-0101','Prepaid','Software & subscriptions',''],
    ];
    $v=[];
    foreach($vendors as $k=>[$name,$contact,$email,$phone,$terms,$cat,$addr]){
        $v[$k]=nq_insert('vendor',$org,$name,['contact'=>$contact,'email'=>$email,'phone'=>$phone,'terms'=>$terms,'category'=>$cat,'address'=>$addr,'vnotes'=>'','sample'=>1]);
    }
    $at=fn($h)=>nq_now()->modify('-'.(int)round($h*60).' minutes')->format('Y-m-d H:i:s');
    $ev=function($po,$h,$text,$uid,$kind='event')use($at){ add_post_meta($po,'_nq_event',['t'=>$at($h),'text'=>$text,'uid'=>(int)$uid,'kind'=>$kind]); };
    // Each order: age in hours, requester, steps signed (role key and hours after submitting), then the stage it reached.
    $orders=[
        ['Canning run labels, autumn releases','requester','Marketing','print','Marketing',[['16 oz can labels, Harvest Pale, 4-color','LBL-HP16',6000,0.21],['16 oz can labels, Ember Red, 4-color','LBL-ER16',6000,0.21]],0,85,1060,[['owner',5],['admin',9]],'closed',['invoice'=>2605,'got'=>'all']],
        ['Citra and Mosaic hops, fall contract','approver','Brewing','hops','Inventory & materials',[['Citra T-90 pellets, 44 lb box','CIT-44',8,748],['Mosaic T-90 pellets, 44 lb box','MOS-44',6,770],['Cryo Citra, 22 lb box','CRY-22',2,690]],0,0,980,[['admin',3],['admin',3.2],['owner',20]],'closed',['invoice'=>11984,'got'=>'all']],
        ['Base malt, 2-row, 40 bags','admin','Brewing','malt','Inventory & materials',[['2-row pale malt, 55 lb bag','2R-55',40,46.5],['Crystal 60L, 55 lb bag','C60-55',4,58]],0,140,300,[['approver',2.5]],'received',['invoice'=>2412.5,'got'=>'all','held'=>1]],
        ['Glycol chiller service visit','approver','Facilities','chill','Services & repairs',[['Annual glycol chiller service and leak check','SVC-ANN',1,1290],['Glycol top-up, propylene, 5 gal','GLY-5',4,96]],8.4,180,200,[['admin',4]],'issued',['ack'=>1,'need'=>3]],
        ['Cleaning chemicals, quarterly','requester','Facilities','clean','Office supplies',[['Caustic CIP cleaner, 5 gal','CIP-5',2,89],['Acid sanitizer, 5 gal','SAN-5',2,104]],8.4,24,150,[],'partial',['got'=>[2,0],'need'=>-1]],
        ['POS terminals for the patio bar','requester','Taproom','pos','Software & subscriptions',[['Countertop POS terminal with card reader','TPL-CT2',2,1149],['Receipt printer','TPL-RP',2,219],['Setup and menu import','TPL-SET',1,340]],0,0,96,[['owner',6],['admin',30]],'approved',[]],
        ['Pint glasses and tasters for the patio','requester','Taproom','glass','Inventory & materials',[['Nonic pint glass, 20 oz, case of 24','NON-20',8,74],['Taster glass, 5 oz, case of 36','TAS-5',4,62],['Etching, Copperline mark, per glass','ETCH',192,1.25]],8.4,45,20,[],'pending',[]],
        ['Half-barrel kegs, 24 new','approver','Brewing','keg','Equipment',[['Stainless half-barrel keg, Sankey D','KEG-HB',24,128],['Keg caps, pack of 100','CAP-100',1,38]],0,180,52,[['owner',3]],'pending',['nudged'=>1]],
        ['Second brite tank, 15 bbl','approver','Brewing','keg','Equipment',[['15 bbl brite tank, jacketed, with carb stone','BT-15',1,22800],['Freight and rigging','FRT',1,1300]],0,0,30,[['admin',2],['admin',2.1]],'pending',['quote'=>1]],
        ['Taproom menu boards and coasters','requester','Marketing','print','Marketing',[['Menu board panels, 24x36, set of 4','MB-2436',1,520],['Coasters, 4-color, 1,000','CST-1K',2,170]],0,0,70,[],'changes',['note'=>'Can we get the second quote from Burnside Print before we commit? The coaster price looks high.','by'=>'owner','h'=>3]],
        ['Trade show booth banner','requester','Marketing','print','Marketing',[['Retractable banner stand, 33x81','BAN-3381',2,285],['Tablecloth, printed','TBL-6',1,95]],0,0,120,[],'rejected',['note'=>'We\'re skipping the October trade show this year. Let\'s revisit in spring.','by'=>'owner','h'=>8]],
        ['Office printer toner and paper','requester','Office','clean','Office supplies',[['Toner cartridge, black','TN-BK',2,64],['Copy paper, case of 10 reams','PPR-10',2,42]],8.4,0,4,[],'draft',[]],
    ];
    foreach($orders as [$title,$req,$dept,$vk,$cat,$lines,$tax,$ship,$age,$signed,$stage,$x]){
        $created=$at($age);
        $po=nq_insert('po',$org,$title,['status'=>'draft','requester'=>$u[$req],'number'=>nq_next_number($org),'created'=>$created,'vendor'=>$v[$vk],'dept'=>$dept,'category'=>$cat,'tax'=>$tax,'shipping'=>$ship,
            'lines'=>array_map(fn($l)=>['desc'=>$l[0],'sku'=>$l[1],'qty'=>$l[2],'price'=>$l[3],'got'=>0],$lines),
            'ship_to'=>"Copperline Brewing Co.\nReceiving dock, 2140 SE Division St\nPortland, OR 97202",'notes'=>'Please reference our PO number on the invoice and packing slip.','reason'=>'','sample'=>1],
            ['post_date'=>$created,'post_date_gmt'=>get_gmt_from_date($created),'post_author'=>$u[$req]]);
        $ev($po,$age,'Created as a draft',$u[$req]);
        if($stage==='draft')continue;
        $sub=$age-0.5;
        $chain=nq_build_chain(get_post($po));
        if($chain)$chain[0]['since']=$at($sub);
        nq_set($po,'submitted_at',$at($sub));
        $ev($po,$sub,$chain?'Sent for approval: '.implode(', then ',array_map(fn($s)=>$s['name'],$chain)):'Sent for approval. Under every approval threshold, so approved automatically',$u[$req],$chain?'submitted':'approved');
        $last=$sub;
        foreach($signed as $i=>[$who,$after]){
            if(!isset($chain[$i]))break;
            $h=$sub-$after;
            $chain[$i]=array_merge($chain[$i],['state'=>'approved','by'=>$u[$who],'at'=>$at($h),'sig'=>$people[$who][1],'note'=>'']);
            if(isset($chain[$i+1]))$chain[$i+1]['since']=$at($h);
            $ev($po,$h,'Approved: '.$chain[$i]['name'],$u[$who],'approved');
            $last=$h;
        }
        if(!empty($x['nudged'])){$chain[count($signed)]['nudges']=1;$chain[count($signed)]['nudged']=$at(20);$ev($po,20,'Reminder sent: '.$chain[count($signed)]['name'].' has waited '.nq_duration($last-20),0,'reminder');}
        if(in_array($stage,['changes','rejected'],true)){
            $h=$sub-$x['h'];
            $chain[0]=array_merge($chain[0],['state'=>$stage==='changes'?'returned':'rejected','by'=>$u[$x['by']],'at'=>$at($h),'note'=>$x['note']]);
            nq_set($po,'return_note',$x['note']);
            $ev($po,$h,($stage==='changes'?'Returned for changes: ':'Rejected: ').'"'.$x['note'].'"',$u[$x['by']],$stage==='changes'?'returned':'rejected');
            nq_alert($org,$stage==='changes'?'changes':'rejected',$people[$x['by']][1].($stage==='changes'?' asked for changes to ':' rejected ').nq_number(get_post($po)).' '.$title.': "'.$x['note'].'"',(string)$u[$req],['po'=>$po]);
        }
        nq_set($po,'chain',$chain);
        if($stage==='pending'){
            nq_set($po,'status','pending');
            if(!empty($x['quote']))nq_set($po,'quote',nq_sample_file($org,$po,'Quote Q-2291: 15 bbl brite tank',['Northwest Keg & Cask','15 bbl jacketed brite tank with carb stone: $22,800','Freight and rigging: $1,300','Lead time: 9 weeks'],'nwkeg-quote-Q-2291.pdf'));
            $p=get_post($po);
            foreach(nq_step_signers($p,$chain[nq_current_step($p)]) as $s)nq_alert($org,'submitted',nq_label($p).' for '.nq_money(nq_total($p)).' from '.$people[$req][1].' needs your approval ('.$chain[nq_current_step($p)]['name'].').',(string)$s,['po'=>$po]);
            continue;
        }
        if(in_array($stage,['changes','rejected'],true)){nq_set($po,'status',$stage);continue;}
        nq_set($po,'approved_at',$at($last));
        if($chain)$ev($po,$last,'Fully approved after '.nq_duration($sub-$last),0,'approved');
        if($stage==='approved'){nq_set($po,'status','approved');nq_alert($org,'approved',nq_label(get_post($po)).' is approved and ready to send to '.$vendors[$vk][0].'.','po',['po'=>$po]);continue;}
        $issued=$last-1;
        nq_set($po,'token',nq_token(32));
        nq_set($po,'issued_at',$at($issued));
        $ev($po,$issued,'Sent to '.$vendors[$vk][0].' by email ('.$vendors[$vk][2].')',$u['admin'],'issued');
        if(isset($x['need']))nq_set($po,'needed_by',nq_now()->modify(($x['need']>=0?'+':'').$x['need'].' days')->format('Y-m-d'));
        if(!empty($x['ack'])){
            $ship=nq_now()->modify('+2 days')->format('Y-m-d');
            nq_set($po,'ack',['name'=>$vendors[$vk][1],'ship'=>$ship,'note'=>'Tech is booked for the morning. We\'ll call 30 minutes out.','at'=>$at($issued-3),'ip'=>'']);
            $ev($po,$issued-3,$vendors[$vk][1].' at '.$vendors[$vk][0].' acknowledged the order and expects to ship '.nq_date_label($ship,'M j'),0,'ack');
            nq_alert($org,'ack',$vendors[$vk][0].' acknowledged '.nq_label(get_post($po)).' and expects to ship '.nq_date_label($ship).'.','po',['po'=>$po]);
        }
        if($stage==='issued'){nq_set($po,'status','issued');continue;}
        $ls=nq_lines($po);
        foreach($ls as $i=>$l)$ls[$i]['got']=$x['got']==='all'?$l['qty']:($x['got'][$i]??0);
        nq_set($po,'lines',$ls);
        $rh=$issued-($stage==='partial'?6:30);
        $ev($po,$rh,$stage==='partial'?'Partly received. Caustic CIP cleaner, 5 gal: 2 of 2':'Received in full',$u[$stage==='partial'?'requester':'admin'],'received');
        if($stage==='partial'){nq_set($po,'status','partial');nq_set($po,'late_flag',1);$ev($po,2,'Delivery is late. It was needed by '.nq_date_label(nq_meta($po,'needed_by'),'M j'),0,'late');nq_alert($org,'late',nq_label(get_post($po)).' from '.$vendors[$vk][0].' was needed by '.nq_date_label(nq_meta($po,'needed_by')).' and hasn\'t been fully received.','po',['po'=>$po]);continue;}
        nq_set($po,'received_at',$at($rh));
        $ih=$rh-20;
        $inv=['no'=>'INV-'.(4400+$po%500),'amount'=>$x['invoice'],'date'=>substr($at($ih),0,10),'by'=>$u['admin'],'at'=>$at($ih)];
        nq_set($po,'invoice',$inv);
        nq_set($po,'invoice_file',nq_sample_file($org,$po,'Invoice '.$inv['no'],[$vendors[$vk][0],'Bill to: Copperline Brewing Co.','PO reference: '.nq_number(get_post($po)),'Amount due: $'.number_format($x['invoice'],2)],strtolower(str_replace(' ','-',$vendors[$vk][0])).'-'.$inv['no'].'.pdf'));
        $m=nq_match(get_post($po));
        $ev($po,$ih,'Invoice '.$inv['no'].' recorded for '.nq_money($x['invoice'],true).'. '.($m['ok']?'Matches what was received':'Differs from what was received by '.nq_money($m['diff'],true)),$u['admin'],$m['ok']?'matched':'held');
        if(!$m['ok'])nq_alert($org,'held','Invoice '.$inv['no'].' for '.nq_label(get_post($po)).' is '.nq_money(abs($m['diff']),true).' more than what was received. Check it before paying.','admins',['po'=>$po]);
        if($stage==='closed'){nq_set($po,'status','closed');nq_set($po,'closed_at',$at($ih-2));$ev($po,$ih-2,'Closed',$u['admin'],'closed');}
        else nq_set($po,'status','received');
    }
    $p=get_posts(['post_type'=>'nq_po','post_status'=>'private','numberposts'=>1,'meta_query'=>[['key'=>'_nq_number','value'=>'PO-1009']]]);
    if($p)nq_alert($org,'budget',nq_label($p[0]).': '.(nq_budget_note($org,'Brewing',nq_total($p[0]))?:'This order is larger than the Brewing budget for the month.'),'admins',['po'=>$p[0]->ID]);
    nq_alert($org,'team','Jamie Okoro joined the workspace as Requester.','admins');
    // Approvers see their queue first; everyone starts with unread alerts.
    return $creds;
}

function nq_sample_remove(){
    $org=nq_sample_loaded();
    if($org && get_post_type($org)==='nq_org')wp_delete_post($org,true);
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(get_users(['meta_key'=>'nq_sample','meta_value'=>1,'fields'=>'ID']) as $uid)wp_delete_user((int)$uid);
    delete_option('nq_sample_org');
}
