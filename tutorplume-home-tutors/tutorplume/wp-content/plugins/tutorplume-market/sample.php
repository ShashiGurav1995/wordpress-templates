<?php
defined('ABSPATH') || exit;
WP_CLI::add_command('tutorplume sample',function(){
    if(get_option('blog_public') || get_option('tp_demo') || get_posts(['post_type'=>'tp_tutor','post_status'=>'any','numberposts'=>1])) WP_CLI::error('Sample data requires an empty catalogue with search engine visibility disabled.');
    define('TP_INSTALL_SAMPLES',true);
    $rows=[
        ['Olivia Bennett','Maths','Algebra & geometry','Islington','GCSE',38,7,'BSc Mathematics, PGCE','I start with a problem you find tricky, then work backwards together until we find the missing step. We use sketches and everyday examples before moving on to exam questions.','She made graphs click for my daughter by sketching out the route to school.'],
        ['Daniel Hughes','Science','Physics & chemistry','Camden','A-level',45,9,'MSc Physics','I help students connect the equations in their notes with real experiments. Bring a practice paper and we’ll work out which concepts need a closer look.','Daniel helped me understand circuits and plan my revision.'],
        ['Priya Shah','English','Literature & writing','Chelsea','Secondary',32,5,'MA English Literature','My lessons start with a short reading chosen around your interests. We use it to build vocabulary, discuss characters and practise clear, confident writing.','Our son now looks forward to reading out loud.'],
        ['Marcus Cole','Coding','Python & web development','Hackney','Secondary',42,6,'BSc Computer Science','We learn by building a small project together. I teach the basics of Python, how to debug, and how to turn a first idea into a working web page.','We finished a first website together and I can update it myself.'],
        ['Grace Chen','Art','Drawing & watercolour','Greenwich','Primary',30,5,'BA Fine Art','We explore colour and shape with materials you have at home. Each session finishes with a piece to keep in a personal sketchbook.','The sketchbook exercises were a big hit.'],
        ['Oliver Clarke','Exam prep','11+ entrance exams','Kensington','Primary',50,12,'PGCE Primary','I teach verbal reasoning, maths and timed practice in short, manageable blocks. I end each visit with a specific activity to practise together.','The timed questions helped our son pace himself.'],
        ['Sofia Martin','Music','Piano & music theory','Richmond','Adult',40,8,'BMus Performance','Learn to play songs you love on your own piano. I mix practical technique with ear training and simple arrangements for beginners.','My first piano lesson in years and I left with a song to practise.'],
        ['Arjun Patel','Languages','French & Spanish','Clapham','GCSE',35,4,'BA Modern Languages','Let’s build confidence speaking French or Spanish in everyday situations. We practise useful phrases, pronunciation and listening before each mock conversation.','My speaking test felt so much easier after a few sessions.']
    ];
    $notes=['We got a thoughtful plan for the next few weeks.','The practice exercises were just right for us.','A very patient teacher who takes questions seriously.','We appreciated the clear feedback after class.','A good first lesson. We would like more time for questions next time.','Great balance of explanation and independent practice.','We tried two approaches and found one that worked.','Flexible about scheduling around school.'];
    foreach($rows as $i=>[$name,$subject,$speciality,$area,$level,$price,$years,$qualification,$bio,$note]){
        $uid=wp_insert_user(['user_login'=>'sample_tutor_'.($i+1),'user_pass'=>wp_generate_password(48),'role'=>'tp_teacher','display_name'=>$name,'user_email'=>'sample'.($i+1).'@tutorplume.test']);
        if(is_wp_error($uid)) WP_CLI::error($uid->get_error_message());
        $id=wp_insert_post(['post_type'=>'tp_tutor','post_title'=>$name,'post_author'=>$uid,'post_status'=>'publish','post_content'=>$bio]);
        tp_set($id,compact('subject','speciality','area','level','price','years','qualification')+['sample'=>$i+1,'days'=>$i%2?[2,4,6]:[1,3,5,7],'start'=>15,'end'=>19,'checked'=>1]);
        $counts=[5,4,4,3,5,4,4,3];
        for($j=$counts[$i]-1;$j>=0;$j--){
            $stars=$j===$counts[$i]-1 && $i!==0 && $i!==2 ? 4:5;
            $r=wp_insert_post(['post_type'=>'tp_review','post_status'=>'publish','post_title'=>['Emma R.','Sam L.','Ben P.','Anna W.','Rose K.','Jules T.','Max D.','Claire A.'][($j+$i)%8],'post_content'=>$j?$notes[($i+$j)%8]:$note]);
            tp_set($r,['stars'=>$stars,'tutor'=>$id]);
        }
    }
    update_option('tp_demo',1);
    WP_CLI::success('Eight fictional London profiles ready.');
});
