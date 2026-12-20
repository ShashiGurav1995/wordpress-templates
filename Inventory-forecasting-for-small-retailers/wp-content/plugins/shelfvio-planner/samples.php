<?php
/* Sample data. The demo store, its people, suppliers, sales and reviews are fictional.
 * Everything created here carries _svp_sample so it can be removed in one step. */
defined('ABSPATH') || exit;

// name, sku, category, supplier, cost, price, lead days, case pack, weekly base, weekly trend, season amplitude, cover in weeks
const SVP_SAMPLE_PRODUCTS=[
    ['Canvas low-top sneaker, rust','FW-CLT-RST','Footwear','Northfold Supply Co.',31,79,28,6,14,0.35,0.15,1.1],
    ['Over-ear headphones, lilac','EL-OEH-LIL','Electronics','Marlow Trading',42,119,21,4,7,0.2,0.1,0],
    ['Insulated bottle 750 ml, sage','HG-IB7-SGE','Home & gift','Copperleaf Wholesale',9.5,32,14,12,26,0.6,0.2,0.9],
    ['Kraft gift box, medium','HG-KGB-MED','Home & gift','Bramble & Co. Imports',1.2,4,10,50,48,1.2,0.35,1.5],
    ['Merino beanie, charcoal','AP-MBN-CHR','Apparel','Northfold Supply Co.',11,34,35,10,18,0.9,0.4,7],
    ['Soy candle, fig & cedar','HG-SCF-CED','Home & gift','Copperleaf Wholesale',6.8,26,14,12,22,0.4,0.25,4],
    ['Linen tote, natural','AC-LTT-NAT','Accessories','Bramble & Co. Imports',5.5,24,21,20,12,-0.1,0.1,24],
    ['Stoneware mug, speckled','KT-SWM-SPK','Kitchen','Copperleaf Wholesale',4.2,18,14,24,20,0.1,0.15,3.5],
    ['Dot-grid notebook A5','ST-DGN-A5','Stationery','Marlow Trading',3.1,14,10,25,30,0.2,0.1,2.2],
    ['Wool hiking socks','AP-WHS-GRY','Apparel','Northfold Supply Co.',5,19,28,12,24,0.7,0.35,5],
    ['Hand cream, oat 75 ml','HG-HCO-75','Home & gift','Copperleaf Wholesale',3.9,16,10,24,16,0,0.1,0.4],
    ['Loose-leaf tea tin, chai','FD-LTT-CHI','Food & drink','Bramble & Co. Imports',4.6,15,21,12,11,0.15,0.2,7],
    ['Packable rain shell','OD-PRS-OLV','Outdoor','Northfold Supply Co.',38,110,42,6,5,-0.08,0.3,16],
    ['Braided USB-C cable 2 m','EL-BUC-2M','Electronics','Marlow Trading',2.4,15,14,50,19,0.05,0.05,3],
    ['500-piece puzzle, harbour','HG-PZ5-HBR','Home & gift','Marlow Trading',7.5,25,21,8,6,0.4,0.4,1.4],
    ['Enamel pin set','AC-EPS-SET','Accessories','Bramble & Co. Imports',2.2,12,28,25,9,-0.05,0.1,30],
    ['Terracotta planter, small','HG-TPS-SML','Home & gift','Copperleaf Wholesale',3.4,14,14,18,13,0.3,0.2,2.3],
    ['Leather card wallet, tan','AC-LCW-TAN','Accessories','Marlow Trading',8.9,35,28,10,8,0.1,0.15,0.8],
];
const SVP_SAMPLE_PEOPLE=[
    ['Maya Ortiz','owner','maya.ortiz'],
    ['Devin Clarke','manager','devin.clarke'],
    ['Priya Raman','clerk','priya.raman'],
];
const SVP_SAMPLE_REVIEWS=[
    [5,'We stopped running out of our best sellers','Before this I reordered from memory on Sunday nights. Now the reorder list is waiting for me on Monday and the suggested quantities are close to what I would have picked after an hour in a spreadsheet.','Hollis Street Gifts','Gift shop','Owner'],
    [5,'The clerk role is exactly right','Our weekend staff log sales and receive deliveries, but they cannot change product settings or approve orders. That alone saved us two awkward mistakes this autumn.','Fernway Outfitters','Outdoor shop','Manager'],
    [4,'Clear about what it does not know','New products show "needs history" instead of making up a forecast. I wish it handled bundles, but the reorder points for everything else have been sensible.','Quarry Lane Books','Bookshop','Owner'],
    [5,'Overstock alerts paid for the year','It flagged nine months of cover on our tote bags. We ran a promotion and freed up the cash for winter knitwear instead of ordering more by habit.','Pellmere Home','Home & lifestyle','Owner'],
    [4,'Setup call made the import painless','We pasted a POS export into the importer during the call. By the end we had forecasts for 300 products. The purchase order flow took a week to become a habit.','Bright Ivy Boutique','Apparel boutique','Manager'],
    [5,'Finally a forecast I can explain','It shows the weekly history, the forecast and the safety stock side by side, so I can tell my business partner why we are ordering 48 and not 100.','Tallow & Wick','Candle and gift shop','Owner'],
];

function svp_sample_ws(){
    return (int)(get_posts(['post_type'=>'svp_workspace','post_status'=>'publish','numberposts'=>1,'fields'=>'ids','meta_key'=>'_svp_sample','meta_value'=>1])[0]??0);
}
// Deterministic weekly sales: base, trend, a winter bump and noise.
function svp_sample_sales($row,$weeks,$seed){
    mt_srand($seed);
    [, , , , , , , , $base,$trend,$amp]=$row;
    $end=svp_last_week();
    $out=[];
    for($i=$weeks-1;$i>=0;$i--){
        $k=svp_week_add($end,-$i);
        $t=$weeks-1-$i;
        $doy=(int)gmdate('z',strtotime($k.' UTC'));
        $season=1+$amp*cos(($doy-345)/365*2*M_PI);
        $v=($base+$trend*$t)*$season*(0.82+mt_rand(0,36)/100);
        $out[$k]=max(0,(int)round($v));
    }
    return $out;
}
function svp_seed_products($ws,$sample,$count=12){
    $ids=[];
    foreach(array_slice(SVP_SAMPLE_PRODUCTS,0,$sample?count(SVP_SAMPLE_PRODUCTS):$count) as $n=>$row){
        [$name,$sku,$cat,$sup,$cost,$price,$lead,$pack,$base,,,$cover]=$row;
        $id=wp_insert_post(['post_type'=>'svp_product','post_status'=>'publish','post_title'=>$name,'post_author'=>(int)get_post_field('post_author',$ws)]);
        $sales=svp_sample_sales($row,$sample?20:26,1000+$n);
        $recent=array_sum(array_slice($sales,-4))/4;
        foreach(['ws'=>$ws,'sku'=>$sku,'category'=>$cat,'supplier'=>$sup,'cost'=>$cost,'price'=>$price,'lead'=>$lead,'pack'=>$pack,
            'sales'=>$sales,'on_hand'=>(int)round($recent*$cover),'counted'=>time()-($n%7===3?60:($n%5)+1)*DAY_IN_SECONDS] as $k=>$v)svp_set($id,$k,$v);
        if($sample)svp_set($id,'sample',1); else svp_set($id,'example',1);
        $ids[$sku]=$id;
    }
    return $ids;
}
function svp_load_samples(){
    if(svp_sample_ws())return 'Sample data is already loaded.';
    $uids=[];
    foreach(SVP_SAMPLE_PEOPLE as [$name,$role,$login]){
        $uid=username_exists($login)?:wp_insert_user(['user_login'=>$login,'user_email'=>$login.'@example.com','user_pass'=>wp_generate_password(32),
            'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'svp_member']);
        if(is_wp_error($uid))return $uid->get_error_message();
        update_user_meta($uid,'_svp_sample',1);
        $uids[$role]=$uid;
    }
    $ws=svp_create_workspace('Wrenfield Goods',$uids['owner']);
    svp_set($ws,'sample',1);
    svp_set_plan($ws,'growth','month','sample');
    svp_set($ws,'events',[[time()-40*DAY_IN_SECONDS,'Growth plan, billed monthly',39],[time()-54*DAY_IN_SECONDS,'Started a 14-day Growth trial',0]]);
    foreach(['manager','clerk'] as $r){update_user_meta($uids[$r],'_svp_ws',$ws);update_user_meta($uids[$r],'_svp_role',$r);}
    $ids=svp_seed_products($ws,true);
    $line=fn($sku,$qty,$got=null)=>['pid'=>$ids[$sku],'name'=>get_the_title($ids[$sku]),'sku'=>$sku,'qty'=>$qty,'cost'=>(float)svp_meta($ids[$sku],'cost')]+($got===null?[]:['received'=>$got]);
    $orders=[
        ['Marlow Trading','sent',[$line('EL-OEH-LIL',24),$line('ST-DGN-A5',75)],-9,12],
        ['Copperleaf Wholesale','approved',[$line('HG-HCO-75',48),$line('KT-SWM-SPK',48)],-1,null],
        ['Bramble & Co. Imports','draft',[$line('HG-KGB-MED',150)],0,null],
        ['Northfold Supply Co.','received',[$line('AP-MBN-CHR',60,60),$line('AP-WHS-GRY',72,70)],-34,null],
        ['Copperleaf Wholesale','received',[$line('HG-SCF-CED',72,72),$line('HG-IB7-SGE',96,96)],-21,null],
    ];
    svp_set($ws,'po_seq',1040);
    foreach(array_reverse($orders) as [$sup,$status,$lines,$ago,$due]){
        $o=svp_new_order($ws,$sup,$lines);
        wp_update_post(['ID'=>$o,'post_author'=>$uids[$status==='draft'?'clerk':'manager']]);
        svp_set($o,'status',$status);
        svp_set($o,'sample',1);
        $t=time()+$ago*DAY_IN_SECONDS;
        $h=[[$t,$uids['clerk'],'draft']];
        if($status!=='draft')$h[]=[$t+3600,$uids['manager'],'approved'];
        if(in_array($status,['sent','received'],true))$h[]=[$t+7200,$uids['manager'],'sent'];
        if($status==='received'){$h[]=[$t+16*DAY_IN_SECONDS,$uids['clerk'],'received'];svp_set($o,'received_at',$t+16*DAY_IN_SECONDS);}
        svp_set($o,'history',$h);
        if($status==='sent')svp_set($o,'expected',time()+$due*DAY_IN_SECONDS);
    }
    $log=[
        [3,'clerk','Logged sales for 18 products, week of '.wp_date('M j',strtotime(svp_last_week().' 12:00'))],
        [5,'manager','PO-1044 approved'],
        [26,'clerk','Counted Canvas low-top sneaker, rust: 9 on hand (was 11)'],
        [50,'manager','Updated forecast and alert rules'],
        [74,'clerk','Received PO-1042 into stock'],
        [98,'owner','Invited devin.clarke@example.com as Manager'],
    ];
    svp_set($ws,'log',array_map(fn($l)=>[time()-$l[0]*HOUR_IN_SECONDS,$uids[$l[1]],$l[2]],$log));
    foreach(SVP_SAMPLE_REVIEWS as $i=>[$rating,$title,$text,$store,$type,$role]){
        $r=wp_insert_post(['post_type'=>'svp_review','post_status'=>'publish','post_title'=>$title,'post_content'=>$text,'post_date'=>wp_date('Y-m-d H:i:s',time()-($i*11+4)*DAY_IN_SECONDS)]);
        foreach(['rating'=>$rating,'store'=>$store,'store_type'=>$type,'role'=>$role,'sample'=>1] as $k=>$v)svp_set($r,$k,$v);
    }
    return '';
}
function svp_remove_samples(){
    $ws=svp_sample_ws();
    if($ws)svp_delete_workspace($ws);
    foreach(get_posts(['post_type'=>['svp_review','svp_product','svp_order'],'post_status'=>'any','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_svp_sample','meta_value'=>1]) as $id)wp_delete_post($id,true);
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(get_users(['meta_key'=>'_svp_sample','meta_value'=>1,'fields'=>'ID']) as $uid){
        delete_user_meta($uid,'_svp_ws');   // The workspace is already gone.
        wp_delete_user($uid);
    }
}
