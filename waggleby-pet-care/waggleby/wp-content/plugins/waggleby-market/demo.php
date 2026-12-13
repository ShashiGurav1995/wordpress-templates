<?php
defined('ABSPATH') || exit;
function wgb_demo_install(){
    if(wgb_posts('sitter',['post_status'=>'any']))wgb_error('Use an empty sitter directory.');
    if(get_template()!=='waggleby')wgb_error('Activate the Waggleby theme first.');
    if(get_option('blog_public'))wgb_error('Turn off indexing under Settings → Reading before importing the sample directory.');
    $rows=[
        ['Sophie M.','Zilker',6,'Both',[22,65,24,52,0],5,87,'I walk the shaded trails around Zilker with one dog at a time. At home, I follow your feeding routine and send a photo after each visit.','Sophie took the quieter route for our nervous pup and sent a great update.'],
        ['Ethan R.','Hyde Park',8,'Dog',[20,60,0,48,34],4.99,63,'I grew up with herding dogs and love long sniff walks. My fenced yard has plenty of shade, and I only host one family at a time.','Our Aussie came home happy and ready for a nap.'],
        ['Maya J.','East Austin',5,'Both',[0,50,18,0,30],4.94,46,'I work from home and love getting to know shy cats on their terms. Drop-ins include feeding, litter care and a little wand play.','Maya got our shy cat to come out for a game by the second visit.'],
        ['Olivia B.','South Congress',9,'Dog',[25,0,26,58,40],4.94,79,'My home is a quiet spot for small and medium dogs. I send daily photos and keep their usual walk and bedtime schedules.','Olivia remembered every detail of our doodle’s bedtime routine.'],
        ['Leo T.','Mueller',4,'Both',[19,55,20,0,32],4.94,53,'I enjoy neighborhood walks and relaxed afternoons with older pets. Tell me about your pet’s favorite games and usual meal times.','Our terrier loved his afternoon walks with Leo.'],
        ['Isabel D.','Downtown',7,'Dog',[24,63,0,50,0],4.94,58,'I’m a regular on the lake trails with energetic dogs. I can also spend the night at your place so your dog can sleep in familiar surroundings.','Isabel sent us photos from the trail and took excellent care of our house.'],
        ['Marcus L.','Clarksville',3,'Dog',[16,0,19,0,28],4.92,39,'I’m an early riser who loves a good morning walk. Your dog sets the pace, with lots of time to explore the neighborhood.','Marcus was always punctual for our early walks.'],
        ['Lily K.','Allandale',6,'Cat',[0,45,17,40,0],4.89,31,'I welcome one cat at a time in a sunny, dog-free apartment. If your cat likes staying home, I also do visits and overnight care.','Our senior cat settled in quickly with Lily.'],
        ['Janet S.','Travis Heights',14,'Both',[23,70,21,55,35],4.84,66,'I’ve cared for cats and dogs for over a decade. I offer an easygoing daily routine, short walks and sunny spots for afternoon naps.','Janet helped us keep both pets on their regular schedules.']
    ];
    foreach($rows as $i=>$row){
        [$name,$area,$experience,$kind,$prices,$sample_rating,$sample_count,$bio,$comment]=$row;
        $pets=$kind==='Both'?['Dog','Cat']:[$kind];
        $days=$i%3===0?WGB_DAYS:array_slice(WGB_DAYS,$i%3===1?0:2,5);
        $rates=array_filter(array_combine(array_keys(WGB_SERVICES),$prices));
        $uid=wp_insert_user(['user_login'=>'demo_waggleby_'.$i,'user_email'=>'sitter'.$i.'@waggleby.invalid','user_pass'=>wp_generate_password(40),'display_name'=>$name,'role'=>'wgb_seller']);
        if(is_wp_error($uid))wgb_error($uid->get_error_message());
        $id=wgb_save(['post_type'=>'wgb_sitter','post_author'=>$uid,'post_title'=>$name,'post_content'=>$bio,'post_status'=>'publish']);
        foreach(compact('area','experience','pets','days','rates','sample_rating','sample_count')+[
            'photo'=>"sitter$i.webp",'sample'=>1
        ] as $key=>$value)wgb_set($id,$key,$value);
        $review=wgb_save(['post_type'=>'wgb_review','post_parent'=>$id,'post_title'=>['Cam J.','Alex R.','Sam D.','Sarah B.','Jordan P.','Jean W.','Max K.','Ash L.','Em T.','Morgan V.','Dylan F.','Mel C.'][$i],'post_content'=>$comment,'post_status'=>'publish']);
        wgb_set($review,'sample',1);
        wgb_set($review,'stars',5);
    }
}

if(defined('WP_CLI') && WP_CLI){
    WP_CLI::add_command('waggleby demo',function(){
        try{wgb_demo_install();}catch(RuntimeException $e){WP_CLI::error($e->getMessage());}
        WP_CLI::success('Created nine sample sitters.');
    });
}

add_action('admin_menu',function(){
    add_management_page('Waggleby','Waggleby','manage_options','waggleby',function(){
        if(!current_user_can('manage_options'))return;
        ?>
        <div class="wrap">
        <h1>Waggleby marketplace</h1>
        <p>Enable membership in <a href="<?=esc_url(admin_url('options-general.php'))?>">General settings</a> to open registration on this single-site installation. Keep the default role set to Subscriber.</p>
        <p>Open Pet sitters or Care reviews and publish pending entries to make them visible. Save as draft to hide an entry. Open Conversations to inspect bookings and messages.</p>
        <h2>Sample directory</h2>
        <?php if(wgb_posts('sitter',['post_status'=>'any','numberposts'=>1])):?>
        <p>The directory already has listings. <a href="<?=esc_url(wgb_url('sitters'))?>">View sitters</a></p>
        <?php else:?>
        <p>On an empty demo site, activate the Waggleby theme and discourage indexing under Settings → Reading. This adds 9 fictional accounts, public profiles and sample reviews. Keep these separate from your live site.</p>
        <form action="<?=esc_url(admin_url('admin-post.php'))?>" method="post">
        <?php wp_nonce_field('wgb_demo')?>
        <input type="hidden" name="action" value="wgb_demo">
        <?php submit_button('Import sample sitters')?>
        </form>
        <?php endif?>
        </div>
        <?php
    });
});
add_action('admin_post_wgb_demo',function(){
    if(!current_user_can('manage_options'))wp_die('Administrator access required.');
    check_admin_referer('wgb_demo');
    try{wgb_demo_install();}catch(RuntimeException $e){wp_die(esc_html($e->getMessage()),'Waggleby',['back_link'=>true]);}
    wgb_go(admin_url('tools.php?page=waggleby'));
});
