<?php
defined('ABSPATH') || exit;
function kr_install_demo(){
    if(get_option('kr_demo'))return;
    $uids=[];
    foreach([
        ['Alex Morgan','Silver Lake, Los Angeles, CA','I shoot portraits and live music around Los Angeles. Happy to walk you through my camera settings at pickup.'],
        ['Sam Chen','Brooklyn, New York, NY','Documentary filmmaker based in Brooklyn. I keep a small kit for interviews and short films.'],
        ['Maya Lee','Mission District, San Francisco, CA','Travel photographer and aerial filmmaker. I check batteries and accessories with you before each shoot.'],
        ['Jordan Davis','Venice, Los Angeles, CA','Independent cinematographer working on short films, music videos and branded projects.']
    ] as $i=>[$name,$city,$bio]){
        $uid=wp_insert_user(['user_login'=>'kr_demo_'.wp_generate_password(10,false),'user_pass'=>wp_generate_password(32),'display_name'=>$name,'role'=>'kr_owner','user_email'=>wp_generate_password(14,false).'@kitroam.test']);
        if(is_wp_error($uid))wp_die(esc_html($uid->get_error_message()));
        $uids[]=$uid;
        update_user_meta($uid,'kr_city',$city);
        update_user_meta($uid,'kr_bio',$bio);
        update_user_meta($uid,'kr_sample',1);
    }
    foreach([
        ['Sony Alpha a7 IV',0,65,0,'Full-frame mirrorless camera with a 50mm f/1.8 lens, two charged batteries, strap and padded shoulder bag. Bring your own SD card.','The second battery came in handy for our evening portraits.'],
        ['Canon RF 24-70mm f/2.8L',1,38,1,'A fast zoom for Canon RF cameras. Includes front and rear caps, hood and lens pouch.','Clean glass and a smooth zoom. Pickup was right on time.'],
        ['DJI Mavic 3 Pro',2,85,2,'Folding drone kit with controller, three batteries, charger, spare propellers and travel case.','All three batteries were charged and labeled.'],
        ['Sony FX3 Cinema Kit',0,95,3,'Compact cinema camera with XLR top handle, 35mm lens and two batteries. Includes a hard case for transport.','The handle made our interview setup so much easier.'],
        ['Sony FE 70-200mm GM',1,45,0,'E-mount telephoto zoom with tripod collar, lens hood and soft case.','Great for shooting a match from the sidelines.'],
        ['Aputure LS 300d',3,35,1,'Daylight studio light with reflector, controller and mains cable. Stand rented separately.','Very bright and easy to set up in a small studio.'],
        ['RØDE VideoMic Pro',4,15,3,'On-camera shotgun microphone with foam windshield and integrated shock mount.','The mount kept handling noise down on our walk.'],
        ['DJI RS 3 Pro',5,30,2,'Three-axis stabilizer with battery grip, mounting plates and tabletop tripod.','The owner helped me balance the rig before pickup.'],
        ['Manfrotto Tripod',6,12,0,'Travel tripod with ball head, quick release plate and carrying bag.','Steady on uneven ground and easy to carry.']
    ] as $i=>[$title,$type,$price,$who,$description,$review]){
        $uid=$uids[$who];
        $id=wp_insert_post(['post_type'=>'kr_gear','post_title'=>$title,'post_content'=>$description,'post_status'=>'publish','post_author'=>$uid,'menu_order'=>$i+1,'comment_status'=>'closed']);
        foreach(['sample'=>$i+1,'type'=>KR_TYPES[$type],'price'=>$price,'city'=>get_user_meta($uid,'kr_city',true)] as $k=>$v)kr_set($id,$k,$v);
        $rid=wp_insert_post(['post_type'=>'kr_review','post_title'=>$title.' sample review','post_content'=>$review,'post_status'=>'publish','post_author'=>$uids[($who+1)%4]]);
        kr_set($rid,'sample',1);kr_set($rid,'gear',$id);kr_set($rid,'stars',$i===1||$i===6?4:5);
    }
    update_option('kr_demo',1);
}
add_action('admin_menu',function(){
    add_theme_page('Kitroam demo','Kitroam demo','manage_options','kr-demo',function(){
        echo '<div class="wrap"><h1>Kitroam demo</h1>';
        if(isset($_POST['kr_demo_setup'])&&current_user_can('manage_options')){
            check_admin_referer('kr_demo_setup');
            kr_install_demo();
        }
        if(get_option('kr_demo'))echo '<p>Demo inventory installed. These sample owners cannot answer requests. Use two real test accounts to try both sides of a booking.</p>';
        else {
            echo '<p>For test sites only. Adds four fictional owners, nine listings and nine example reviews.</p><form method="post">';
            wp_nonce_field('kr_demo_setup');
            submit_button('Add sample inventory','primary','kr_demo_setup');
            echo '</form>';
        }
        echo '</div>';
    });
});
