<?php
defined('ABSPATH') || exit;
add_action('add_meta_boxes_vf_vendor',function(){
    add_meta_box('vf_details','Listing details',function($post){
        wp_nonce_field('vf_details','vf_nonce');
        echo '<p>Publish to approve, or save as draft to hide. Review ratings under Comments. Manage sample booking requests in the front-end account.</p>';
        echo '<label>Category <select name="category">';
        foreach(vf_categories() as $cat=>$icon)printf('<option %s>%s</option>',selected($cat,vf_meta($post->ID,'category'),false),esc_html($cat));
        echo '</select></label> ';
        foreach(['city'=>'Location','price'=>'Starting price (USD)'] as $key=>$label)printf('<label>%s <input required name="%s" value="%s" type="%s"></label> ',$label,$key,esc_attr(vf_meta($post->ID,$key)),$key==='price'?'number':'text');
        echo '<p><label><input type="checkbox" name="vf_pick" value="1" '.checked(vf_meta($post->ID,'pick'),1,false).'> Show the Couples’ pick badge when there are at least two reviews and a 5.0 rating</label></p>';
        echo '<p><img width="250" src="'.esc_url(vf_photo($post->ID)).'"></p>';
    },'vf_vendor','normal','high');
});
add_action('save_post_vf_vendor',function($id){
    if(!isset($_POST['vf_nonce']) || !wp_verify_nonce(vf_input('vf_nonce'),'vf_details') || !current_user_can('edit_post',$id))return;
    if(isset(vf_categories()[vf_input('category')]))vf_set($id,'category',vf_input('category'));
    vf_set($id,'price',absint(vf_input('price')));
    vf_set($id,'city',vf_input('city'));
    vf_set($id,'pick',vf_input('vf_pick')==='1'?1:0);
});
add_action('admin_menu',function(){
    add_submenu_page('edit.php?post_type=vf_vendor','Sample vendors','Sample vendors','manage_options','vf-samples',function(){
        if(isset($_POST['vf_samples'])){
            check_admin_referer('vf_samples');
            if(vf_input('vf_samples')==='load')vf_import();
            else foreach(get_posts(['post_type'=>'vf_vendor','post_status'=>'publish','meta_key'=>'_vf_demo','meta_value'=>'1','numberposts'=>-1]) as $p)wp_update_post(['ID'=>$p->ID,'post_status'=>'draft']);
            echo '<div class="notice notice-success"><p>Sample directory updated.</p></div>';
        }
        echo '<div class="wrap"><h1>Vowfern sample vendors</h1><p>Fictional listings and reviews for testing. The administrator handles their requests. Hide before launch. Reloading restores hidden examples.</p><form method="post">';
        wp_nonce_field('vf_samples');
        echo '<button class="button button-primary" name="vf_samples" value="load">Load examples</button> <button class="button" name="vf_samples" value="hide">Hide examples</button></form></div>';
    });
});
function vf_import(){
    $items=[
        [33,'Elena Marlowe','Photographers','Sonoma',3200,'Sunlit portraits and candid moments on medium-format film and digital. Six hours of coverage includes a private gallery and a preview within two days.','Elena made us feel at ease in front of the camera. The candid photos from our dinner are our favorites.'],
        [18,'Villa Bellanova','Venues','Napa',8500,'Exchange vows beneath a garden pavilion, then gather for dinner on the terrace. Private grounds, seating for 120 and a dressing suite are included.','We held the ceremony and dinner outside. The garden was beautiful at sunset.'],
        [45,'Petal & Stem','Florists','San Francisco',1800,'Seasonal bouquets, airy installations and floral arrangements for the table. Our starting collection includes personal flowers and a ceremony arrangement.','They matched our peach and cream palette with local flowers and moved the ceremony blooms to the dinner tables.'],
        [7,'Olive Grove Events','Planners','Napa',2600,'From the first walk-through to the final toast, our team brings the day together. We start with a month of coordination, a vendor schedule and two on-site planners.','Our dinner ran late and they quietly adjusted the timeline so we could still have our first dance outside.'],
        [71,'Muse Bridal Studio','Beauty','Sonoma',450,'Soft, natural bridal hair and makeup for long celebrations. Includes a preview appointment, wedding morning styling and a touch-up kit.','My makeup lasted through the dancing and still looked like me.'],
        [110,'Field & Fig','Caterers','San Francisco',4800,'Seasonal California menus with family-style service. Includes a tasting, a three-course meal for forty guests and table service.','The handmade pasta was a highlight, and our guests loved the late-night snacks.'],
        [69,'June Sugarhouse','Cakes','Napa',580,'Hand-finished cakes with seasonal fruit, delicate buttercream and sugar flowers. A tasting box and delivery within Napa are included.','Our lemon cake arrived on time and was just the right amount of sweet.'],
        [91,'Golden Hour Sound','Music & DJs','Sonoma',1450,'Vinyl and digital DJ sets tailored to your guests. Four hours of music, a wireless microphone and reception sound are included.','The dance floor was full from our first song until the lights came on.'],
        [144,'Wildlight Films','Videographers','Oakland',3600,'Documentary wedding films with the sound of your vows and speeches woven into the edit. Includes six hours of filming and a highlight film.','Hearing the toasts again over the footage of our families made us both cry.'],
        [15,'The Alder Estate','Venues','Sonoma',6200,'A hillside garden for up to ninety guests. Our rental includes the outdoor ceremony lawn, dinner terrace and a rain plan.','The team helped us plan a beautiful outdoor ceremony.'],
        [29,'Aster House Photo','Photographers','Napa',2850,'Relaxed vineyard portraits and a documentary record of your celebration. Five hours of coverage and digital downloads.','We loved the vineyard portraits and got the gallery early.'],
        [49,'Fleur Meadow','Florists','Oakland',1200,'Textural arrangements, trailing bouquets and meadow-inspired centerpieces using flowers from Bay Area growers.','The arrangements looked like a wild garden.'],
        [79,'Alba Artistry','Beauty','San Francisco',650,'On-location hair and makeup for city ceremonies, with a personal trial and veil placement.','She was patient and kind at the trial and on our wedding morning.'],
        [107,'West Table','Caterers','Oakland',3000,'An abundant grazing table and passed bites for cocktail receptions of up to fifty guests.','Our vegetarian guests had so many choices.'],
        [65,'Miel Bakery','Cakes','Sonoma',475,'Modern, minimal cakes layered with local honey and fresh citrus. Includes a consultation and delivery.','Beautiful finish and a lovely citrus flavor.'],
        [87,'Encore Social','Music & DJs','Napa',2200,'A custom reception soundtrack with a DJ, dance floor lighting and an emcee for five hours.','The music brought all generations together.'],
        [39,'Alta Cinema','Videographers','San Francisco',4100,'Two filmmakers document the ceremony and reception with a focus on movement and natural light.','Our film captured the day exactly as it felt.'],
        [113,'Blush & Vine','Planners','Sonoma',3400,'Design and wedding day management including a custom color palette, tablescape and vendor coordination.','Every detail of our table was thoughtfully chosen.']
    ];
    
    foreach($items as $i=>[$photo,$name,$category,$city,$price,$description,$quote]){
        $old=get_posts(['post_type'=>'vf_vendor','post_status'=>'any','meta_key'=>'_vf_photo','meta_value'=>$photo,'numberposts'=>1]);
        if($old){wp_update_post(['ID'=>$old[0]->ID,'post_status'=>'publish']);continue;}
        $id=wp_insert_post(['post_type'=>'vf_vendor','post_title'=>$name,'post_content'=>$description,'post_status'=>'publish','post_author'=>get_current_user_id()?:1,'menu_order'=>10+$i]);
        if(!$id)continue;
        if(in_array($i,[0,3,7,10,13,16],true))vf_set($id,'pick',1);
        $city.=', CA';
        foreach(compact('photo','category','city','price')+['demo'=>1] as $key=>$value)vf_set($id,$key,$value);
        vf_review_add($id,['Mia','Lila','Rae','Jane','Grace','Noah'][$i%6],5,$quote,true);
        vf_review_add($id,['Jordan','Ellis','Avery','Casey','Alex'][$i%5],$i%3===2?4:5,[
            'We appreciated the clear quote and the quick answers to our questions.',
            'They worked seamlessly with our planner and kept everything on schedule.',
            'The end result was lovely. We needed an extra call to sort out timing.',
            'We changed our guest count twice and they were very helpful.',
            'They gave us a detailed plan before the wedding, which really helped.',
            'We loved the personal touches. Allow some extra time for replies in summer.'
        ][$i%6],true);
    }
}
