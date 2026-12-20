<?php
defined('ABSPATH') || exit;

/* Fictional sample data: one agency, two clients, four projects, proofs at every stage. Everything is tagged _pfl_sample and kept out of structured data. */
function pfl_sample_user($email,$name,$role,$ws,$client=0,$title=''){
    $pass=wp_generate_password(14,false);
    $uid=wp_insert_user(['user_login'=>pfl_new_login($email),'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'pfl_member']);
    if(is_wp_error($uid))return 0;
    foreach(['pfl_ws'=>$ws,'pfl_role'=>$role,'pfl_client'=>$client,'pfl_sample'=>1,'pfl_title'=>$title,'pfl_mail'=>'0'] as $k=>$v)update_user_meta($uid,$k,$v);
    $GLOBALS['pfl_sample_logins'][]=['name'=>$name,'role'=>PFL_ROLES[$role],'email'=>$email,'pass'=>$pass];
    return $uid;
}
function pfl_sample_file($photo){
    $src=get_theme_root().'/proofloft/assets/photos/'.$photo;
    if(!is_file($src))return null;
    $stored=bin2hex(random_bytes(10)).'-'.$photo;
    copy($src,pfl_private_dir().'/'.$stored);
    return ['file'=>$stored,'mime'=>'image/webp','fname'=>$photo,'size'=>filesize($src)];
}
function pfl_samples_load(){
    if(pfl_has_samples())return 'Sample data is already loaded.';
    $GLOBALS['pfl_sample_logins']=[];
    $now=time(); $d=DAY_IN_SECONDS; $h=HOUR_IN_SECONDS;
    $ws=wp_insert_post(['post_type'=>'pfl_workspace','post_status'=>'publish','post_title'=>'Hollow Pine Studio']);
    foreach(['ws'=>$ws,'sample'=>1,'plan'=>'studio','cycle'=>'month','status'=>'active','renews'=>$now+18*$d,'trial_ends'=>$now-40*$d,'color'=>'#FF4D1F',
        'welcome'=>'Hi! Everything we make for you lands here first. Approve it, or tell us what to change, right on the work.'] as $k=>$v)pfl_set($ws,$k,$v);
    $wsp=get_post($ws);
    $inv=[];
    foreach([3,2,1] as $i=>$m)$inv[]=['no'=>sprintf('PFL-%04d-%03d',$ws,3-$i),'date'=>strtotime("-$m month +12 days"),'plan'=>'studio','cycle'=>'month','amount'=>79,'note'=>'Monthly subscription','status'=>'Test, not charged'];
    pfl_set($ws,'invoices',array_reverse($inv));

    $larkspur=wp_insert_post(['post_type'=>'pfl_client','post_status'=>'publish','post_title'=>'Larkspur Coffee Roasters']);
    $fernhill=wp_insert_post(['post_type'=>'pfl_client','post_status'=>'publish','post_title'=>'Fernhill Cycles']);
    foreach([$larkspur,$fernhill] as $c){ pfl_set($c,'ws',$ws); pfl_set($c,'sample',1); }

    $maya=pfl_sample_user('maya@hollowpine.example','Maya Okafor','owner',$ws,0,'Founder and creative director');
    $theo=pfl_sample_user('theo@hollowpine.example','Theo Brandt','manager',$ws,0,'Account manager');
    $priya=pfl_sample_user('priya@hollowpine.example','Priya Raman','creative',$ws,0,'Senior designer');
    $jonah=pfl_sample_user('jonah@hollowpine.example','Jonah Lee','creative',$ws,0,'Motion and video');
    $elena=pfl_sample_user('elena@larkspur.example','Elena Vasquez','client',$ws,$larkspur,'Marketing lead, Larkspur');
    $sam=pfl_sample_user('sam@fernhill.example','Sam Whitaker','client',$ws,$fernhill,'Co-founder, Fernhill');
    wp_update_post(['ID'=>$ws,'post_author'=>$maya]);
    update_option('pfl_sample_logins',$GLOBALS['pfl_sample_logins'],false);

    $projects=[];
    foreach([['Spring packaging refresh',$larkspur,'#FF4D1F'],['Café menu boards',$larkspur,'#C98A00'],['Website relaunch',$fernhill,'#2D5BFF'],['Launch film',$fernhill,'#12805C']] as [$t,$c,$col]){
        $id=wp_insert_post(['post_type'=>'pfl_project','post_status'=>'publish','post_title'=>$t,'post_author'=>$theo]);
        foreach(['ws'=>$ws,'client'=>$c,'color'=>$col,'state'=>'active','sample'=>1] as $k=>$v)pfl_set($id,$k,$v);
        $projects[]=$id;
    }
    [$pack,$menu,$site,$film]=$projects;

    // [title, project, kind, author, assignee, status, due offset (days), brief, versions [photo|link, note, days ago], activity [[user, kind, body, version, days ago, internal, pin]]]
    $proofs=[
        ['Packaging moodboard',$pack,'design',$priya,$priya,'approved',-6,'Direction for the spring bag range: warm paper stocks, botanical line work, one bright accent per roast.',
            [['moodboard.webp','First pass at three directions',12],['moodboard.webp','Narrowed to direction B, with the paper stock samples',8]],
            [[$priya,'status','sent version 1 for review',1,12,0,''],[$elena,'comment','Direction B feels most like us. Can we lose the neon pink?',1,11,0,'62,38'],[$elena,'changes','asked for changes to version 1: Go with B, drop the neon, keep the kraft paper.',1,11,0,''],[$priya,'version','uploaded version 2: Narrowed to direction B, with the paper stock samples',2,8,0,''],[$elena,'approved','approved version 2: Love it. Go ahead with labels.',2,7,0,'']]],
        ['Bag label sketches',$pack,'design',$priya,$priya,'in_review',2,'Pencil roughs for the 250 g and 1 kg labels. Looking for a yes on layout before we ink.',
            [['sketches.webp','Layout roughs',6],['sketches.webp','Bigger roast name, origin moved to the side panel',3],['sketches.webp','Tightened the grid and added the brew guide panel',0.2]],
            [[$priya,'status','sent version 1 for review',1,6,0,''],[$elena,'comment','The roast name needs to read from across the shelf.',1,5,0,'30,22'],[$elena,'changes','asked for changes to version 1: Bigger roast name please, and the origin can move.',1,5,0,''],[$priya,'version','uploaded version 2: Bigger roast name, origin moved to the side panel',2,3,0,''],[$theo,'comment','Elena, the brew guide panel is new in v3. Shout if it\'s too busy.',3,0.15,0,''],[$priya,'version','uploaded version 3: Tightened the grid and added the brew guide panel',3,0.2,0,''],[$priya,'comment','Internal: printer needs final files by the 20th.',3,0.18,1,'']]],
        ['Menu board layout',$menu,'design',$priya,$jonah,'changes',4,'Chalkboard-style menu for the Fifth Street café, three boards side by side.',
            [['whiteboard.webp','Workshop board from Tuesday, layout blocked out',2]],
            [[$theo,'status','sent version 1 for review',1,2,0,''],[$elena,'comment','Seasonal drinks should be on the middle board.',1,1,0,'48,54'],[$elena,'changes','asked for changes to version 1: Move seasonal drinks to the middle and add oat milk pricing.',1,1,0,'']]],
        ['Homepage wireframe',$site,'web',$theo,$priya,'in_review',1,'Homepage structure for the relaunch: hero, featured bikes, workshop booking, story.',
            [['wireframe.webp','Desktop wireframe',4],['wireframe.webp','Added the workshop booking strip under the hero',0.6]],
            [[$theo,'status','sent version 1 for review',1,4,0,''],[$sam,'comment','Can booking a service be above the fold?',1,3,0,'70,30'],[$sam,'changes','asked for changes to version 1: Booking needs to be much higher up.',1,3,0,''],[$priya,'version','uploaded version 2: Added the workshop booking strip under the hero',2,0.6,0,'']]],
        ['Product page copy',$site,'copy',$theo,$theo,'draft',6,'Copy for the six bike product pages, in the Fernhill voice: plain, a bit dry, never salesy.',
            [['https://docs.example.com/fernhill/product-page-copy','Shared doc, first draft of all six pages',1]],
            [[$theo,'created','created this proof',1,1,1,'']]],
        ['Launch film: rough cut',$film,'video',$jonah,$jonah,'changes',5,'Ninety-second film for the relaunch. Rough cut with temp music.',
            [['https://video.example.com/fernhill/launch-rough-cut','Rough cut, temp music, no grade',3]],
            [[$jonah,'status','sent version 1 for review',1,3,0,''],[$sam,'comment','At 0:42 the workshop shot is great, hold it longer.',1,2,0,''],[$sam,'changes','asked for changes to version 1: Hold the workshop shot, cut the drone section, and the music is too epic.',1,2,0,'']]],
        ['Shoot call sheet',$film,'document',$jonah,$jonah,'approved',-9,'Call sheet and shot list for the two-day shoot at the Fernhill workshop.',
            [['filmset.webp','Call sheet, locations and shot list',14]],
            [[$jonah,'status','sent version 1 for review',1,14,0,''],[$sam,'approved','approved version 1: All good. Coffee is on us.',1,13,0,'']]],
        ['Photography selects',$pack,'design',$maya,$maya,'draft',8,'Selects from the roastery shoot for the packaging and the web shop.',
            [['studio.webp','First selects, ungraded',0.4]],
            [[$maya,'created','created this proof',1,0.4,1,''],[$maya,'comment','Internal: grade warmer before this goes to Elena.',1,0.3,1,'']]],
    ];
    $made=[];
    foreach($proofs as [$title,$project,$kind,$author,$assignee,$status,$due,$brief,$versions,$activity]){
        $vrows=[];
        foreach($versions as $i=>[$src,$note,$ago]){
            $row=['n'=>$i+1,'by'=>$author,'at'=>(int)($now-$ago*$d),'note'=>$note,'sample'=>1];
            if(str_starts_with($src,'http'))$row['link']=$src;
            else $row+=(pfl_sample_file($src)?:[])+['link'=>''];
            $vrows[]=$row;
        }
        $last=end($versions)[2];
        $id=wp_insert_post(['post_type'=>'pfl_proof','post_status'=>'publish','post_title'=>$title,'post_content'=>$brief,'post_author'=>$author,
            'post_date'=>wp_date('Y-m-d H:i:s',(int)($now-$versions[0][2]*$d))]);
        $GLOBALS['wpdb']->update($GLOBALS['wpdb']->posts,['post_modified'=>wp_date('Y-m-d H:i:s',(int)($now-$last*$d)),'post_modified_gmt'=>gmdate('Y-m-d H:i:s',(int)($now-$last*$d))],['ID'=>$id]);
        clean_post_cache($id);
        foreach(['ws'=>$ws,'project'=>$project,'kind'=>$kind,'assignee'=>$assignee,'status'=>$status,'due'=>(int)($now+$due*$d),'versions'=>$vrows,'sample'=>1] as $k=>$v)pfl_set($id,$k,$v);
        foreach($activity as [$u,$k,$body,$ver,$ago,$internal,$pin]){
            pfl_log($ws,$id,$k,$body,$ver,$internal,$u,$pin,(int)($now-$ago*$d));
            if($k==='approved'){ pfl_set($id,'approved',(int)($now-$ago*$d)); pfl_set($id,'approved_by',$u); }
        }
        $made[$title]=$id;
    }
    pfl_log($ws,0,'joined','Sam Whitaker joined as Client',0,0,$sam,'',$now-20*$d);

    global $wpdb; $t=pfl_tables()['alerts'];
    $alerts=[
        [$elena,'review','"Bag label sketches" v3 is ready for your review','Bag label sketches',0.2,0],
        [$sam,'review','"Homepage wireframe" v2 is ready for your review','Homepage wireframe',0.6,0],
        [$sam,'due','"Homepage wireframe" needs your review by tomorrow','Homepage wireframe',0.1,0],
        [$priya,'changes','Elena Vasquez asked for changes to "Menu board layout"','Menu board layout',1,0],
        [$jonah,'changes','Sam Whitaker asked for changes to "Launch film: rough cut"','Launch film: rough cut',2,0],
        [$maya,'approved','Elena Vasquez approved "Packaging moodboard" v2','Packaging moodboard',7,1],
        [$theo,'approved','Elena Vasquez approved "Packaging moodboard" v2','Packaging moodboard',7,1],
        [$maya,'changes','Elena Vasquez asked for changes to "Menu board layout"','Menu board layout',1,0],
        [$theo,'comment','Sam Whitaker commented on "Launch film: rough cut"','Launch film: rough cut',2,0],
    ];
    foreach($alerts as [$u,$k,$msg,$proof,$ago,$seen])$wpdb->insert($t,['ws'=>$ws,'user_id'=>$u,'kind'=>$k,'msg'=>$msg,'url'=>pfl_app_url('proof',['id'=>$made[$proof]]),'created'=>(int)($now-$ago*$d),'seen'=>$seen]);

    $reviews=[
        [5,'Our clients stopped asking "which version is final?"','We used to send PDFs called final-v7-REAL. Now every client sees one link per piece of work and the history is right there. Approvals that took a week of chasing take a day.','Account director','a 12-person branding studio'],
        [5,'The pinned comments alone were worth it','Clients click on the exact spot they mean. No more "the thing on the left, near the top". Our designers spend their time designing, not decoding emails.','Senior designer','a packaging and identity studio'],
        [4,'Simple enough that clients actually use it','We tried big project tools and clients never logged in. This one they do, because they only see their own work and two buttons. I\'d like more integrations, but the basics are right.','Founder','a two-person web design practice'],
        [5,'Video review without the email ping-pong','We share rough cuts as links and every round of notes ends up in one thread with the version it was about. Producers love the overdue alerts.','Head of production','a video production company'],
        [5,'Billing by seats that ignores clients is fair','We invite every stakeholder on the client side and it costs nothing extra. That is the main reason we picked it over the alternatives.','Operations lead','a 30-person marketing agency'],
        [4,'A tidy audit trail when a client changes their mind','When a client said they never approved the banner, the approval was there with a date and version. That conversation lasted a minute.','Account manager','a performance marketing agency'],
    ];
    foreach($reviews as $i=>[$r,$head,$body,$role,$agency]){
        $id=wp_insert_post(['post_type'=>'pfl_review','post_status'=>'publish','post_title'=>$head,'post_content'=>$body,'post_date'=>wp_date('Y-m-d H:i:s',$now-($i*9+3)*$d)]);
        foreach(['rating'=>$r,'role'=>$role,'agency'=>$agency,'sample'=>1] as $k=>$v)pfl_set($id,$k,$v);
    }
    return 'Sample data loaded. The sample logins are listed below.';
}
function pfl_samples_remove(){
    foreach(get_posts(['post_type'=>'pfl_workspace','post_status'=>'any','numberposts'=>-1,'meta_key'=>'_pfl_sample','meta_value'=>1]) as $ws)wp_delete_post($ws->ID,true);
    foreach(get_posts(['post_type'=>['pfl_review','pfl_client','pfl_project','pfl_proof'],'post_status'=>'any','numberposts'=>-1,'fields'=>'ids','meta_key'=>'_pfl_sample','meta_value'=>1]) as $id)wp_delete_post($id,true);
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(get_users(['meta_key'=>'pfl_sample','meta_value'=>1,'fields'=>'ID']) as $uid)wp_delete_user((int)$uid);
    delete_option('pfl_sample_logins');
}
