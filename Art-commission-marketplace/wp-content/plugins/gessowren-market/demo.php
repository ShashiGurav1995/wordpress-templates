<?php
defined('ABSPATH') || exit;

// studio, name, country, city, since, reply, slots a month, media, bio, will draw, won't draw
function gsw_demo_artists(){
    return [
        ['Hollis Reed Drawing','Hollis R.','United States','Portland, OR','2014','within a day',6,['Graphite & charcoal'],
            'I draw people in charcoal and graphite from the photos you send, on heavy Stonehenge paper. Most of my clients are giving a portrait as a gift, so I send a progress photo halfway through and leave time for one round of changes.',
            'Adults, children, couples, memorial portraits from older photos','Celebrities, nudes, photos you don’t have permission to use'],
        ['Whiskerline Studio','Mara T.','United Kingdom','Leeds','2017','within a few hours',8,['Oil','Acrylic & gouache'],
            'Oil paintings of cats, dogs and the occasional rabbit, painted in the Victorian animal-painting tradition but from your phone photos. Every pet gets a proper background: a favourite cushion, a sunny windowsill, a pile of books.',
            'Cats, dogs, rabbits, two or three pets together, pets with their favourite things','People, wildlife from stock photos'],
        ['Fieldhare Watercolours','Anneke V.','Netherlands','Utrecht','2019','within a day',5,['Watercolour'],
            'Close, fur-by-fur watercolour studies of animals on cotton paper. I work from several photos of the same animal, so send me as many as you have.',
            'Pets, farm animals, small wildlife','Group scenes, cartoon styles'],
        ['Kennel & Easel','Callum B.','Canada','Halifax','2016','within a day',4,['Oil'],
            'Classic oil portraits of dogs, the kind that hang over a fireplace. I paint on linen panels and varnish everything before it ships.',
            'Dogs of every size, working dogs, memorial portraits','Cats (sorry), digital-only orders'],
        ['Verandah Portraits','Signe L.','Sweden','Falun','2015','within two days',4,['Watercolour','Ink & pen'],
            'House portraits and family scenes in pen and watercolour. Send me photos of the front of the house and any details you love, like the bench by the door or the climbing rose, and I’ll make sure they’re in.',
            'Homes, cottages, holiday houses, families in their garden','Commercial buildings, architectural plans'],
        ['Saltmarsh Paintworks','Joel H.','United States','Gloucester, MA','2012','within a day',5,['Watercolour'],
            'Loose coastal watercolours of the beaches, harbours and headlands that mean something to you. I paint wet-in-wet, so skies and water stay soft and full of light.',
            'Beaches, harbours, boats, lake houses, people small in a landscape','Close-up portraits'],
        ['Mossdeep Illustration','Elin B.','Sweden','Jönköping','2020','within a few hours',6,['Acrylic & gouache','Watercolour'],
            'Storybook gouache paintings of trolls, forest spirits and your own characters. Tell me about your character’s personality, not only what they look like.',
            'Original characters, tabletop characters, fairy-tale scenes, book covers for self-published authors','Gore, fan art of trademarked characters for sale'],
        ['Blackline Ink','Theo W.','United Kingdom','Brighton','2018','within a few hours',10,['Ink & pen','Digital'],
            'Ink illustration with long, unbroken lines and flat black shapes, drawn by hand with a dip pen and scanned at 1200 dpi. Good for bookplates, invitations, posters and tattoo designs.',
            'Portraits, pets, bookplates, wedding invitations, tattoo designs','Logos for resale, photo-real shading'],
        ['Leaf & Feather Studio','Inês M.','Portugal','Porto','2021','within a day',6,['Watercolour'],
            'Botanical and natural-history plates in watercolour: your wedding bouquet, a garden plant, or a bird you love, painted the way the old field guides did.',
            'Bouquets, garden plants, birds, insects','Landscapes, people'],
        ['Hearthlight Portraits','Rosa C.','United States','Philadelphia','2023','within a few hours',3,['Pastel','Oil'],
            'Soft pastel portraits of parents and children, from the photos you already love. I take just three commissions a month so each one gets my full attention.',
            'Parents and children, siblings, grandparents','Group photos of more than four people'],
    ];
}

// artist, style, medium, title, tiers, extra subject, commercial, rush, formats, size, rating, count, description, photo, credit, slots taken (this month, next), reviews
function gsw_demo_offers(){
    $t=fn($p,$d,$r,$x)=>[$p,$d,$r,$x];
    return [
        [0,'portrait','Graphite & charcoal','Charcoal portrait from your photo',
            ['sketch'=>$t(85,5,1,'Head study in charcoal on 9 × 12 in paper'),'finished'=>$t(240,14,2,'Fully worked head and shoulders on 14 × 17 in paper')],
            60,0,1,['file','original'],'9 × 12 in to 14 × 17 in',4.9,71,
            'A charcoal portrait of one person, drawn from your photo. The finished tier is a fully worked head and shoulders with a soft background tone. Send a well-lit photo where you can see the eyes clearly.',
            'charcoal-russell.webp','Henry Sturgis Russell by John Singer Sargent, 1924. Public domain.',[3,2],
            [['Dana P.',5,'My dad cried when he opened it. Hollis caught his expression exactly.'],['Will K.',5,'The progress photo halfway through was a nice touch.']]],
        [0,'portrait','Graphite & charcoal','Graphite portrait sketch for a gift',
            ['sketch'=>$t(65,4,1,'Quick graphite sketch, one face'),'colour'=>$t(120,7,1,'Graphite with a single colour wash')],
            45,0,1,['file','original'],'8 × 10 in',4.8,38,
            'A lighter, quicker portrait in graphite pencil, good for birthdays and thank-you gifts. Ships flat in a rigid mailer with a protective sleeve.',
            'charcoal-horner.webp','Katharine Horner by John Singer Sargent, 1907. Public domain.',[2,1],
            [['Aisha N.',5,'Arrived in four days and looks lovely framed.'],['Sam T.',4,'Beautiful. I’d have liked a bit more background.']]],
        [1,'pet','Oil','Oil painting of two pets together',
            ['colour'=>$t(220,12,1,'Painted study on 8 × 10 in board'),'finished'=>$t(460,28,2,'Finished oil on 12 × 16 in canvas with background')],
            120,150,0,['file','print','original'],'8 × 10 in to 12 × 16 in',5.0,54,
            'Two pets side by side, painted in oil with a proper background. Tell me who’s bossy and who’s shy, and I’ll pose them that way.',
            'two-friends.webp','Two Friends by Henriëtte Ronner-Knip, before 1909. Public domain.',[7,3],
            [['Fiona G.',5,'She got the cat’s grumpy face exactly right. Framed it the day it arrived.'],['Olu A.',5,'Brilliant communication. The sketch stage made it easy to tweak the pose.']]],
        [1,'pet','Oil','Storybook pet scene with props',
            ['sketch'=>$t(90,6,1,'Composition sketch with props'),'finished'=>$t(540,30,2,'Finished oil scene on 16 × 20 in canvas')],
            110,180,0,['file','print','original'],'16 × 20 in',4.9,22,
            'Your pet as the star of a busy, playful scene: books, a globe, a fishbowl, whatever they get into. We plan the props together at the sketch stage.',
            'globetrotters.webp','Globetrotters by Henriëtte Ronner-Knip, 1883. Public domain.',[6,2],
            [['Lena M.',5,'Pure joy. Our kittens knocking over a teacup is now on the wall.'],['Rob S.',5,'Worth every penny and every week of waiting.']]],
        [2,'pet','Watercolour','Detailed watercolour animal study',
            ['sketch'=>$t(70,5,1,'Pencil and wash study, 6 × 8 in'),'finished'=>$t(310,18,2,'Detailed watercolour, 10 × 12 in')],
            90,120,1,['file','print','original'],'6 × 8 in to 10 × 12 in',4.9,47,
            'A close, detailed watercolour of one animal, painted fur by fur on cotton paper. Rabbits, guinea pigs, dogs and cats all welcome.',
            'hare.webp','Young Hare by Albrecht Dürer, 1502. Public domain.',[2,1],
            [['Pia R.',5,'You can almost feel the fur. Anneke sent three progress photos.'],['Jon E.',5,'A perfect memorial for our old rabbit.']]],
        [3,'pet','Oil','Classic oil dog portrait',
            ['colour'=>$t(260,14,1,'Oil study on 9 × 12 in panel'),'finished'=>$t(520,30,2,'Finished oil on 16 × 20 in linen panel')],
            140,0,0,['print','original'],'9 × 12 in to 16 × 20 in',4.8,36,
            'A traditional oil portrait of your dog, lying or sitting, with a warm, simple background. Varnished and ready to hang.',
            'watching-dog.webp','Watching Dog by Briton Rivière, 1875. Public domain.',[4,4],
            [['Megan L.',5,'It looks like it’s been in the family for a hundred years. In the best way.'],['Tariq H.',4,'Lovely painting. Shipping to the US took a little longer than expected.']]],
        [4,'house','Watercolour','Watercolour house portrait',
            ['sketch'=>$t(95,6,1,'Pen sketch of the front of the house'),'colour'=>$t(190,10,1,'Pen and light watercolour wash'),'finished'=>$t(340,20,2,'Detailed watercolour with garden and details')],
            0,200,0,['file','print','original'],'A4 or A3',4.9,63,
            'Your home in pen and watercolour, with the details that make it yours. A popular gift when someone moves, retires or sells the family house.',
            'veranda.webp','The Veranda by Carl Larsson, from A Home. Public domain.',[2,1],
            [['Karin S.',5,'We gave it to my parents when they sold the summer house. Perfect.'],['Ben W.',5,'Signe noticed the little bench we’d forgotten to mention.']]],
        [4,'family','Watercolour','Family garden scene in watercolour',
            ['colour'=>$t(280,14,1,'Watercolour scene, family small in the garden'),'finished'=>$t(520,28,2,'Detailed scene with every family member recognisable')],
            45,0,0,['file','print','original'],'A3',4.8,19,
            'The whole family, pets included, around the table in the garden or on the porch. I combine several photos into one scene, so nobody has to be in the same picture.',
            'birch-breakfast.webp','Breakfast under the Big Birch by Carl Larsson, 1896. Public domain.',[2,1],
            [['Ingrid P.',5,'Three generations and the dog, all at one table. My favourite present ever.'],['Mark D.',4,'Took a little longer than quoted, but Signe kept us updated.']]],
        [5,'landscape','Watercolour','Coastal watercolour of your favourite place',
            ['sketch'=>$t(80,5,1,'Plein-air style sketch, 6 × 9 in'),'finished'=>$t(290,14,2,'Finished watercolour, 12 × 16 in')],
            40,160,1,['file','print','original'],'6 × 9 in to 12 × 16 in',4.9,58,
            'A loose, light-filled watercolour of a beach, harbour or headland you love. Send your photos and tell me the time of day you remember it.',
            'gloucester.webp','Watching the Ships, Gloucester by Winslow Homer, 1875. Public domain.',[1,2],
            [['Carla V.',5,'Exactly the light of the evening we got engaged.'],['Dev K.',5,'Fast, friendly and beautiful.']]],
        [5,'landscape','Watercolour','Beach day memory painting',
            ['colour'=>$t(160,8,1,'Quick colour study'),'finished'=>$t(330,16,2,'Finished watercolour with figures')],
            30,0,1,['file','print','original'],'11 × 15 in',4.7,24,
            'A day at the beach, with your family as small figures in the scene. Good for holidays and anniversaries.',
            'on-the-sands.webp','On the Sands by Winslow Homer, 1881. Public domain.',[1,0],
            [['Hannah B.',5,'He even got my daughter’s red bucket in.'],['Luis F.',4,'Lovely, a little looser than I imagined, but I’ve grown to love it.']]],
        [6,'character','Acrylic & gouache','Your fantasy character in gouache',
            ['sketch'=>$t(60,4,2,'Character sketch with two pose ideas'),'colour'=>$t(150,9,1,'Gouache character on a plain ground'),'finished'=>$t(310,18,2,'Character in a painted woodland scene')],
            70,220,1,['file','print','original'],'8 × 10 in',5.0,49,
            'Your original or tabletop character painted in a dark, mossy storybook style. Send a description, any sketches you have, and three words about their personality.',
            'forest-troll.webp','A Forest Troll by John Bauer, 1909. Public domain.',[4,3],
            [['Riley J.',5,'My D&D character has never looked so dignified and so gross at once.'],['Noa S.',5,'Elin asked such good questions about the character.']]],
        [6,'character','Acrylic & gouache','Storybook scene for a book cover',
            ['colour'=>$t(240,14,1,'Cover rough in colour'),'finished'=>$t(680,35,2,'Finished cover painting at print size')],
            0,350,0,['file'],'Print-ready, up to 6 × 9 in trim',4.9,17,
            'A painted scene for a self-published book cover or a picture-book spread. The commercial licence covers print and ebook covers.',
            'tuvstarr.webp','Princess Tuvstarr by John Bauer, 1913. Public domain.',[4,2],
            [['A. Okafor',5,'Readers comment on the cover in their reviews. Worth it.'],['Mei L.',5,'Hit every deadline.']]],
        [7,'ink','Ink & pen','Art nouveau ink illustration',
            ['sketch'=>$t(55,4,1,'Pencil layout'),'finished'=>$t(190,10,2,'Finished dip-pen ink drawing, scanned at 1200 dpi')],
            50,120,1,['file','original'],'A4 drawing, scan up to A2',4.8,66,
            'A dip-pen ink drawing in a flowing, decorative style. Portraits, pets, bookplates or invitation art. You get the scan and, if you like, the original.',
            'dressing-table.webp','The Lady at the Dressing Table by Aubrey Beardsley, 1897. CC0, Yale Center for British Art.',[5,4],
            [['Sophie R.',5,'Our wedding invitations got so many compliments.'],['Ash P.',5,'Incredibly clean linework. Easy to print large.']]],
        [8,'botanical','Watercolour','Botanical study of your bouquet',
            ['colour'=>$t(150,10,1,'Single stem or small posy'),'finished'=>$t(360,21,2,'Full bouquet plate with labels')],
            0,0,0,['file','print','original'],'A4 or A3',4.9,44,
            'Your wedding bouquet or garden flowers painted as an old-fashioned botanical plate, labelled by hand in pencil. Send photos before the flowers fade.',
            'narcissus.webp','Narcissus, forget-me-not and butterfly by Maria Sibylla Merian, around 1657–1659. Public domain.',[3,2],
            [['Clara H.',5,'Our bouquet will never wilt now.'],['Joana P.',5,'Inês even painted the little ribbon.']]],
        [8,'botanical','Watercolour','Bird portrait in watercolour',
            ['sketch'=>$t(75,5,1,'Pencil study'),'finished'=>$t(280,16,2,'Finished natural-history plate')],
            90,0,1,['file','print','original'],'A3',4.8,29,
            'A pet parrot, a backyard robin or your favourite species, painted as a natural-history plate on a branch.',
            'cockatoo.webp','Greater Sulphur-crested Cockatoo by Edward Lear, 1832. Public domain.',[2,1],
            [['Gary M.',5,'Our cockatoo, Pickle, has a portrait now. He’s unimpressed.'],['Lu Y.',4,'Beautiful detail. I wish I’d ordered the larger size.']]],
        [9,'family','Pastel','Parent and child portrait in pastel',
            ['colour'=>$t(240,14,1,'Pastel study, 12 × 16 in'),'finished'=>$t(480,28,2,'Finished pastel, 18 × 24 in, framed under glass')],
            110,0,0,['original'],'12 × 16 in to 18 × 24 in',4.9,12,
            'A soft pastel portrait of a parent and child, or grandparent and grandchild, from your favourite photo.',
            'mother-child.webp','Mother and Child by Mary Cassatt, around 1905. CC0, National Gallery of Art.',[2,1],
            [['Tasha W.',5,'I sobbed. It looks just like the photo but softer, somehow.']]],
    ];
}

function gsw_demo_install(){
    if(gsw_posts('offer',['post_status'=>'any','numberposts'=>1]))gsw_error('Load the samples on a site with no listings.');
    if(get_template()!=='gessowren')gsw_error('Activate the Gessowren theme first.');
    if(get_option('blog_public'))gsw_error('Turn on “Discourage search engines” under Settings → Reading before loading sample data.');
    $artists=[];
    foreach(gsw_demo_artists() as $i=>[$studio,$name,$country,$city,$since,$reply,$slots,$media,$bio,$will,$wont]){
        $uid=wp_insert_user(['user_login'=>'demo_gessowren_'.$i,'user_email'=>'artist'.$i.'@gessowren.invalid','user_pass'=>wp_generate_password(40),
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($studio).'-sample','role'=>'gsw_artist']);
        if(is_wp_error($uid))gsw_error($uid->get_error_message());
        $meta=['studio'=>$studio,'country'=>$country,'city'=>$city,'since'=>$since,'reply'=>$reply,'slots'=>$slots,'media'=>$media,'bio'=>$bio,
            'will'=>$will,'wont'=>$wont,'portfolio'=>'https://portfolio.example/'.sanitize_title($studio),'verified'=>$i===9?'':1,'sample'=>1];
        foreach($meta as $k=>$v)if($v!=='')update_user_meta($uid,'gsw_'.$k,$v);
        $artists[$i]=$uid;
    }
    $months=gsw_months();
    $booked=[];
    foreach(gsw_demo_offers() as [$a,$style,$medium,$title,$tiers,$extra,$commercial,$rush,$formats,$size,$rating,$count,$about,$photo,$credit,$taken,$reviews]){
        $uid=$artists[$a];
        $id=wp_insert_post(['post_type'=>'gsw_offer','post_status'=>'publish','post_author'=>$uid,'post_title'=>$title,'post_content'=>$about]);
        $fields=['style'=>$style,'medium'=>$medium,'tiers'=>$tiers,'extra'=>$extra,'commercial'=>$commercial,'rush'=>$rush,'formats'=>$formats,'size'=>$size,
            'photo'=>$photo,'credit'=>$credit,'human'=>1,'country'=>gsw_umeta($uid,'country'),'approved'=>1,'sample'=>1,'sample_rating'=>$rating,'sample_count'=>max(0,$count-count($reviews))];
        foreach($fields as $k=>$v)gsw_set($id,$k,$v);
        foreach($reviews as [$who,$stars,$text]){
            $r=wp_insert_post(['post_type'=>'gsw_review','post_status'=>'publish','post_author'=>0,'post_parent'=>$id,'post_title'=>$who,'post_content'=>$text]);
            gsw_set($r,'stars',$stars);
            gsw_set($r,'sample',1);
        }
        // Slots are per artist, so the busiest listing decides how full each month looks.
        foreach([0,1] as $m)$booked[$uid][$m]=max($booked[$uid][$m]??0,$taken[$m]);
    }
    foreach($booked as $uid=>$by_month){
        foreach($by_month as $m=>$n)update_option(gsw_slot_key($uid,$months[$m]),min($n,gsw_slots_total($uid)),false);
    }
}

function gsw_demo_remove(){
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(gsw_posts('offer',['post_status'=>'any','meta_key'=>'_gsw_sample','meta_value'=>1,'fields'=>'ids']) as $id){
        foreach(get_posts(['post_type'=>['gsw_review','gsw_thread','gsw_report'],'post_status'=>'any','post_parent'=>$id,'numberposts'=>-1,'fields'=>'ids']) as $child)wp_delete_post($child,true);
        wp_delete_post($id,true);
    }
    foreach(get_users(['meta_key'=>'gsw_sample','meta_value'=>1,'fields'=>'ID']) as $uid){
        $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",$wpdb->esc_like('gsw_slot_'.(int)$uid.'_').'%'));
        wp_delete_user((int)$uid);
    }
}
