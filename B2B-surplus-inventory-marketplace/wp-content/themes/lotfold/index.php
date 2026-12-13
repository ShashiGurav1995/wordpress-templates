<?php
get_header();
if(is_404()){
    lf_empty('Page not found');
}elseif(is_page('marketplace')){
    $results=lf_shop_results(); ?>
    <div class="light"><div class="wrap row market"><h1>Browse inventory</h1><?php lf_search(); ?></div></div>
    <?php lf_categories(); ?>
    <section class="wrap content">
    <div class="row">
    <h2><?=lf_get('q')?'Results for “'.esc_html(lf_get('q')).'”':esc_html(lf_get('sector')?:'All lots')?> <small><?=count($results)?></small></h2>
    <a class="textlink" href="<?=lf_link('compare')?>"><?=lf_icon('scale')?> Compare lots</a>
    </div>
    <div class="tags">
    <?php foreach(['q','sector','condition','place','maxprice','minqty','order_by'] as $filter):
        if(!lf_get($filter))continue;
        $prefix=['maxprice'=>'Max $','minqty'=>'Min. units '][$filter]??''; ?>
        <a href="<?=esc_url(remove_query_arg($filter))?>"><?=esc_html($prefix.lf_get($filter))?> <?=lf_icon('x',15)?></a>
    <?php endforeach; if(!empty($_GET) && !isset($_GET['page_id'])): ?><a class="textlink" href="<?=lf_link('marketplace')?>">Clear all</a><?php endif; ?>
    </div>
    <?php lf_grid($results); ?>
    </section>
<?php }elseif(is_page('saved')){ ?>
    <section class="wrap content" id="saved-lots">
    <h1>Saved lots</h1><p>Your available favorites on this browser.</p>
    <div class="grid"><?php foreach(lf_stock() as $p)lf_card($p); ?></div>
    <?php lf_empty('No saved lots yet'); ?>
    </section>
<?php }elseif(is_page(['account','sell','log-in','sign-up'])){
    require __DIR__.'/account.php';
}elseif(is_page(['sellers','reviews','pricing','booking','compare','how-it-works'])){
    require __DIR__.'/directory.php';
}else{
    echo '<div class="wrap content">';
    while(have_posts()){the_post();the_title('<h1>','</h1>');the_content();}
    echo '</div>';
}
get_footer();
