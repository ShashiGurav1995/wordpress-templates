<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/market.php';
require_once __DIR__.'/icons.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['script','style','gallery','caption']);
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('tavolune', get_stylesheet_uri(), [], filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('tavolune', get_theme_file_uri('app.js'), [], filemtime(__DIR__.'/app.js'), true);
    wp_localize_script('tavolune', 'tvData', [
        'endpoint'=>admin_url('admin-ajax.php'), 'nonce'=>wp_create_nonce('tv'),
        'home'=>home_url('/'), 'today'=>current_time('Y-m-d'), 'user'=>get_current_user_id(),
        'chef'=>tv_is_chef(), 'admin'=>current_user_can('manage_options'),
    ]);
});
add_filter('show_admin_bar', function ($show) { return current_user_can('manage_options') && $show; });
add_action('template_redirect', function () {
    if (!is_admin()) nocache_headers();
});
add_filter('pre_get_document_title', function ($title) {
    if (is_front_page()) return 'Tavolune | Home Chef Booking Marketplace – Private Chefs at Home';
    if (is_singular('tv_chef')) {
        $c = tv_profile(get_queried_object());
        return $c['name'].' | '.$c['cuisine'].' private chef in '.$c['city'].' – Pricing & reviews | Tavolune';
    }
    return $title;
});
add_action('wp_head', function () {
    $description='Book a private chef at home. Compare local chefs by cuisine, price per guest and reviews, then request a date and plan your menu.';
    if (is_singular('tv_chef')) {
        $c=tv_profile(get_queried_object());
        $description="Book {$c['name']} for a {$c['cuisine']} dinner in {$c['city']} from $" . $c['price'] . ' per guest. Explore the menu, read reviews and message the chef.';
        $data=['@context'=>'https://schema.org','@type'=>'Service','name'=>get_the_title().' private dining',
            'provider'=>['@type'=>'Person','name'=>$c['name']],'areaServed'=>$c['city'],
            'offers'=>['@type'=>'Offer','url'=>get_permalink(),'price'=>$c['price'],'priceCurrency'=>'USD']];
        if (!$c['demo']) echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_HEX_TAG).'</script>';
    }
    echo '<meta name="description" content="'.esc_attr($description).'">';
    echo '<link rel="icon" href="'.esc_url(get_theme_file_uri('assets/mark.svg')).'" type="image/svg+xml">';
    if (is_front_page()) echo '<link rel="preload" as="image" href="'.esc_url(get_theme_file_uri('assets/pasta.webp')).'">';
});
function tv_compare_link() {
    return get_permalink((int)get_option('tv_compare_page')) ?: home_url('/');
}
function tv_cuisines() {
    return ['Italian','Japanese','Mexican','Indian','French','Mediterranean','American','Korean'];
}
function tv_chefs() {
    return get_posts(['post_type'=>'tv_chef','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function tv_profile($p) {
    $id=$p->ID;
    $meta=get_post_meta($id,'_tv_info',true) ?: [];
    $reviews=get_posts(['post_type'=>'tv_review','post_parent'=>$id,'numberposts'=>-1,'post_status'=>'publish']);
    $n=$meta['count']??0;
    $sum=($meta['rating']??0)*$n;
    foreach ($reviews as $review) $sum+=(int)get_post_meta($review->ID,'_tv_stars',true);
    $n+=count($reviews);
    $img=get_the_post_thumbnail_url($id,'large') ?: get_theme_file_uri('assets/'.($meta['photo']??'pasta').'.webp');
    return array_merge(['price'=>0,'max'=>12,'city'=>'','cuisine'=>'','menu'=>'','demo'=>false],$meta,[
        'name'=>$p->post_title,'bio'=>$p->post_content,'id'=>$id,'img'=>$img,'url'=>get_permalink($id),
        'rating'=>$n?round($sum/$n,2):0,'count'=>$n,'reviews'=>$reviews,
    ]);
}
function tv_rating($c) {
    echo '<span class="rating">'.tv_icon('star').($c['count']?number_format($c['rating'],2).' <small>('.(int)$c['count'].')</small>':'New').'</span>';
}
function tv_save($c) {
    echo '<button type="button" class="save" aria-label="Save '.esc_attr($c['name']).'" aria-pressed="false" data-save="'.(int)$c['id'].'">'.tv_icon('heart').'</button>';
}
function tv_card($c) {
    $busy=tv_busy($c['id']);
    ?>
    <article class="card" data-chef="<?= $c['id'] ?>" data-city="<?=esc_attr($c['city'])?>" data-cuisine="<?=esc_attr($c['cuisine'])?>" data-price="<?= (int)$c['price'] ?>" data-max="<?= (int)$c['max'] ?>" data-rating="<?= (float)$c['rating'] ?>" data-busy="<?= esc_attr(implode(',',$busy)) ?>">
        <a class="profile-link" href="<?=esc_url($c['url'])?>">
            <div class="portrait">
                <img width="440" height="440" src="<?=esc_url($c['img'])?>" alt="<?=esc_attr($c['name'])?>">
                <?php if ($c['rating']>=4.95 && $c['count']>=5): ?><span class="badge"><?=tv_icon('award')?>Top rated</span><?php endif; ?>
            </div>
            <div class="card-title"><h3><?=esc_html($c['name'])?></h3><?php tv_rating($c); ?></div>
            <div class="details"><?=esc_html($c['cuisine'])?> <span>·</span> <?=esc_html($c['city'])?></div>
            <div class="price">From <strong>$<?= (int)$c['price']?></strong> / guest</div>
        </a>
        <?php tv_save($c); ?>
    </article>
    <?php
}
