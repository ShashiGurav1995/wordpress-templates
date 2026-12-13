<?php
defined('ABSPATH') || exit;
add_action('admin_menu', function(){
    add_menu_page('Rovefold','Rovefold','manage_options','rovefold','rf_moderation','dashicons-store',25);
    add_submenu_page('rovefold','Moderation','Moderation','manage_options','rovefold','rf_moderation');
});
function rf_moderation() {
    echo '<div class="wrap"><h1>Rovefold moderation</h1><p>Review new submissions before publishing. Move published content to draft to hide it.</p>';
    foreach (['closet'=>'Seller profiles','piece'=>'Listings','rating'=>'Reviews'] as $slug=>$title) {
        echo '<h2>'.esc_html($title).'</h2>';
        $posts=rf_posts($slug,['post_status'=>'pending']);
        if (!$posts) echo '<p>Queue clear</p>';
        foreach ($posts as $p) {
            echo '<div class="card"><strong>'.esc_html($p->post_title).'</strong> · '.esc_html(get_the_author_meta('display_name',$p->post_author)).'<p>'.esc_html($p->post_content).'</p>';
            rf_admin_details($p);
            echo '<p><a class="button" href="'.esc_url(get_edit_post_link($p->ID)).'">Review and publish</a> <a class="button" href="'.esc_url(get_delete_post_link($p->ID)).'">Trash</a></p></div>';
        }
    }
    if (!get_option('rf_seeded')) {
        echo '<h2>Starter inventory</h2><form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
        wp_nonce_field('rf_seed');
        echo '<input type="hidden" name="action" value="rf_seed"><p>Three fictional shops and nine example pieces. Your admin account handles their enquiries in the front-end inbox.</p><button class="button">Add sample inventory</button></form>';
    }
    echo '</div>';
}
function rf_admin_details($p) {
    foreach (['city','brand','size','fit','category','condition','price','stars','seller','buyer','state','thread','closet','hold'] as $key) {
        $value=rf_meta($p->ID,$key);
        if ($value!=='') echo '<p>'.esc_html(ucfirst($key).' · '.$value).'</p>';
    }
    if ($photo=rf_photo($p->ID)) echo '<img width="170" src="'.esc_url($photo).'" alt="">';
}
add_action('add_meta_boxes',function(){
    add_meta_box('rf_details','Marketplace details','rf_admin_details',['rf_piece','rf_closet','rf_rating','rf_thread'],'normal','high');
});
add_action('admin_post_rf_seed',function(){
    check_admin_referer('rf_seed');
    if (!current_user_can('manage_options')) wp_die('Access denied');
    rf_seed();
    rf_go(admin_url('admin.php?page=rovefold'));
});
function rf_seed() {
    if (!add_option('rf_seeded',1)) return;
    $shops=[];
    foreach ([
        ['Studio Miri','Brooklyn, NY','Leather jackets, small bags and the occasional treasure from a late-night flea market.'],
        ['Off Hours','Portland, OR','Vintage sportswear, worn-in denim and everyday layers. Ask me for flat measurements.'],
        ['The Iris Edit','Austin, TX','A rotating rail of natural fibers, sculptural frames and shoes with a little history.']
    ] as $i=>[$name,$city,$bio]) {
        $shops[]=rf_insert('closet',$name,$bio,['city'=>$city,'demo'=>'seller'.($i+1).'.jpg'],'publish');
    }
    $data=[
        ['Vintage','Distressed leather bomber','Outerwear','Unisex','L',185,0,'Very good','Soft brown leather with rubbed edges, a ribbed hem and a roomy fit. A little fading along the sleeves.'],
        ['Fossil','Buckle shoulder bag','Bags','Women','One size',78,0,'Excellent','Soft black leather with contrast stitching, silver hardware and a short shoulder strap.'],
        ['Adidas','Red suede sneakers','Shoes','Unisex','US 8',96,1,'Excellent','Red suede, cream stripes and gum soles. Light wear on the outsoles.'],
        ["Levi’s",'Relaxed stonewash jeans','Denim','Men','32',64,1,'Good','Washed blue denim in a straight, relaxed cut with fading at the knees and pockets.'],
        ['Aran Crafts','Cable knit sweater','Tops','Women','M',72,2,'Excellent','Cream wool in a chunky cable knit with a classic crew neckline and ribbed cuffs.'],
        ['Vintage','Forest racing jacket','Outerwear','Men','M',154,1,'Very good','A cropped racing silhouette with contrast stripes and embroidered patches.'],
        ['Le Specs','Oval sunglasses','Accessories','Unisex','One size',48,2,'Like new','Glossy black oval frames with dark lenses and small metal details at the temples.'],
        ['Vintage','Cherry leather tote','Bags','Women','One size',128,0,'Very good','Structured leather with gold-tone hardware, two top handles and light creasing.'],
        ['Vagabond','Chunky penny loafers','Shoes','Women','US 7',89,2,'Excellent','Smooth black leather with a deep tread and sturdy heel. Light creasing at the toes.']
    ];
    foreach (array_reverse($data,true) as $i=>[$brand,$title,$category,$fit,$size,$price,$owner,$condition,$body]) {
        rf_insert('piece',$title,$body,compact('brand','category','fit','size','price','condition')+
            ['demo'=>($i+1).'.webp','closet'=>$shops[$owner]],'publish');
    }
}
