<?php
defined('ABSPATH') || exit;
function cv_demo_install(){
    if(cv_posts('editor',['post_status'=>'any']))cv_error('Use an empty editor directory.');
    if(get_template()!=='cutrove')cv_error('Activate the Cutrove theme first.');
    if(get_option('blog_public'))cv_error('Turn off indexing under Settings → Reading before importing the sample directory.');
    $rows=[
        ['Lucas Reed','Lisbon, Portugal','YouTube','Cinematic travel & adventure films',180,5,4.9,127,'DaVinci Resolve','I turn travel footage into a story with a sense of place. My base package covers up to five finished minutes, a custom color grade, ambient sound and one revision.','Lucas gave our dive footage a rhythm that made the whole trip feel fresh again.'],
        ['Mia Chen','Toronto, Canada','Music videos','Music videos & fashion films',250,7,5,94,'Premiere Pro','I cut performance footage and fashion campaigns around the beat. Send a track and your selects for a three-minute edit with transitions, color and two rounds of notes.','The timing of the cuts on the chorus was spot on.'],
        ['Andre Brooks','Austin, USA','Ads & promos','Automotive & brand commercials',320,4,4.9,86,'After Effects','I build 30-second spots from car, sports and lifestyle shoots. Titles, sound design and widescreen and vertical exports are included.','We used both versions of the spot for launch day.'],
        ['Ella Morgan','Brighton, UK','Weddings','Wedding highlights & love stories',280,10,5,112,'Final Cut Pro','I weave vows, speeches and quiet moments into a three-minute wedding film. Send up to two hours of footage and your preferred music.','Ella found a moment between my parents that I had missed.'],
        ['Anya Kapoor','Mumbai, India','Short-form','Fitness reels & vertical shorts',65,2,4.8,71,'Premiere Pro','I make energetic vertical edits for coaches and creators. One 45-second reel includes captions, a hook and two alternative endings.','The captions are easy to read even during fast drills.'],
        ['Noah Hill','Bristol, UK','Podcasts','Video podcasts & interviews',120,3,4.9,56,'DaVinci Resolve','I sync two cameras and clean up dialogue for a polished interview up to 30 minutes. Intro, outro and chapter titles included.','Noah matched two very different microphones beautifully.'],
        ['Zoe Park','Boston, USA','Gaming','Gaming highlights & esports',95,3,4.9,73,'After Effects','Send your favorite stream timestamps. I cut five minutes of highlights, keeping the team chat and adding callouts for the best plays.','The match recap captured the energy in the room.'],
        ['Ken Ito','Tokyo, Japan','Film & TV','Documentary & short films',450,14,5,39,'DaVinci Resolve','I shape rough assemblies into focused short documentaries. My starting price covers a ten-minute film from a supplied paper edit and organized footage.','Ken made space for the city sounds between interviews.'],
        ['Alma Diaz','Madrid, Spain','Ads & promos','Food & product promos',145,4,4.9,62,'Premiere Pro','I edit product stories for independent brands. A 20-second spot includes a sound pass, custom titles and one social crop.','Our café launch video felt warm and inviting.'],
        ['Dev Rao','Pune, India','Music videos','Concert films & live sessions',200,6,4.8,41,'Final Cut Pro','I match up to three live camera feeds with your mixed track. My package includes one song, color matching and credits.','The crowd reactions made the final bridge really land.'],
        ['Ruby Woods','Dublin, Ireland','YouTube','Nature & lifestyle vlogs',135,5,4.9,83,'Premiere Pro','I cut slow travel and lifestyle stories with natural pacing. Up to six minutes of edited video, subtitles and a thumbnail still are included.','We loved the quiet opening and the natural transitions.'],
        ['Eli James','Denver, USA','Sports','Race recaps & sports highlights',160,3,5,47,'DaVinci Resolve','I make 90-second recaps from on-board footage and spectator angles. Includes title graphics and a vertical teaser.','Our sponsors loved the in-car shots.']
    ];
    foreach($rows as $i=>$row){
        [$name,$city,$category,$service,$price,$days,$sample_rating,$sample_count,$software,$bio,$comment]=$row;
        $uid=wp_insert_user(['user_login'=>'demo_cutrove_'.$i,'user_email'=>'editor'.$i.'@cutrove.invalid','user_pass'=>wp_generate_password(40),'display_name'=>$name,'role'=>'cv_seller']);
        if(is_wp_error($uid))cv_error($uid->get_error_message());
        $id=cv_save(['post_type'=>'cv_editor','post_author'=>$uid,'post_title'=>$name,'post_content'=>$bio,'post_status'=>'publish']);
        foreach(compact('city','category','service','price','days','sample_rating','sample_count','software')+[
            'photo'=>"person$i.webp",'video'=>"reel$i.mp4",'cover'=>"reel$i.webp",'sample'=>1,
            'duration'=>[12,15,12,15,9,10,12,12,9,12,15,9][$i]
        ] as $key=>$value)cv_set($id,$key,$value);
        $review=cv_save(['post_type'=>'cv_review','post_parent'=>$id,'post_title'=>['Cam J.','Alex R.','Sam D.','Sarah B.','Jordan P.','Jean W.','Max K.','Ash L.','Em T.','Morgan V.','Dylan F.','Mel C.'][$i],'post_content'=>$comment,'post_status'=>'publish']);
        cv_set($review,'sample',1);
        cv_set($review,'stars',5);
    }
}

if(defined('WP_CLI') && WP_CLI){
    WP_CLI::add_command('cutrove demo',function(){
        try{cv_demo_install();}catch(RuntimeException $e){WP_CLI::error($e->getMessage());}
        WP_CLI::success('Created twelve sample portfolios.');
    });
}

add_action('admin_menu',function(){
    add_management_page('Cutrove','Cutrove','manage_options','cutrove',function(){
        if(!current_user_can('manage_options'))return;
        ?>
        <div class="wrap">
        <h1>Cutrove marketplace</h1>
        <p>Enable membership in <a href="<?=esc_url(admin_url('options-general.php'))?>">General settings</a> to open registration on this single-site installation. Keep the default role set to Subscriber.</p>
        <p>Open Video editors or Editor reviews and publish pending entries to make them visible. Save as draft to hide an entry. Open Conversations to inspect bookings and messages.</p>
        <h2>Sample directory</h2>
        <?php if(cv_posts('editor',['post_status'=>'any','numberposts'=>1])):?>
        <p>The directory already has listings. <a href="<?=esc_url(cv_url('editors'))?>">View editors</a></p>
        <?php else:?>
        <p>On an empty demo site, activate the Cutrove theme and discourage indexing under Settings → Reading. This adds 12 fictional accounts, public profiles and sample reviews. Keep these separate from your live site.</p>
        <form action="<?=esc_url(admin_url('admin-post.php'))?>" method="post">
        <?php wp_nonce_field('cv_demo')?>
        <input type="hidden" name="action" value="cv_demo">
        <?php submit_button('Import sample editors')?>
        </form>
        <?php endif?>
        </div>
        <?php
    });
});
add_action('admin_post_cv_demo',function(){
    if(!current_user_can('manage_options'))wp_die('Administrator access required.');
    check_admin_referer('cv_demo');
    try{cv_demo_install();}catch(RuntimeException $e){wp_die(esc_html($e->getMessage()),'Cutrove',['back_link'=>true]);}
    cv_go(admin_url('tools.php?page=cutrove'));
});
