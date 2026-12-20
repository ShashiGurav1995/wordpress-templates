<?php defined('ABSPATH') || exit; ?>
<section class="page-hero">
    <div class="wrap narrow center">
        <h1 class="h-page">What founders say about running billing with Recurveil</h1>
        <p class="lead">Explore sample reviews for SaaS teams, agencies and membership businesses. All names and stories are fictional.</p>
    </div>
</section>
<section class="sec tight" data-filter-scope>
    <div class="wrap">
        <div class="filters" role="group" aria-label="Filter reviews by what the company sells">
            <button type="button" data-filter="" aria-pressed="true">All</button>
            <?php foreach(TL_MODELS as $k=>[$label]):?><button type="button" data-filter="<?=esc_attr($k)?>" aria-pressed="false"><?=esc_html($label)?></button><?php endforeach?>
        </div>
        <div class="quotes all">
            <?php foreach(TLT_REVIEWS as $i=>[$name,$role,$co,$kind,$city,$quote,$hl]):?>
            <figure class="quote" data-kind="<?=esc_attr($kind)?>">
                <p class="q-hl"><?=esc_html($hl)?></p>
                <p class="stars" aria-label="5 out of 5"><?=str_repeat(tlt_icon('star',16),5)?></p>
                <blockquote><p><?=esc_html($quote)?></p></blockquote>
                <figcaption><?=tlt_avatar($name,$i,40)?><span><b><?=esc_html($name)?></b><?=esc_html($role.', '.$co.', '.$city)?></span></figcaption>
            </figure>
            <?php endforeach?>
        </div>
        <p class="fine">These are sample reviews written for this template. The people and companies are fictional, so replace them with real customer reviews before launch.</p>
    </div>
</section>
<section class="sec">
    <div class="wrap roles-grid">
        <figure class="photo-card">
            <img src="<?=esc_url(tlt_asset('photos/standup.webp'))?>" width="600" height="400" alt="A small team around a table with notebooks and coffee" loading="lazy">
            <figcaption>Photo: Startup Stock Photos, StockSnap (CC0)</figcaption>
        </figure>
        <div>
            <h2 class="h-sec">Try it with your own plans</h2>
            <p class="lead">Create a workspace, add your plans and one real customer, and run a renewal in test mode. It takes about fifteen minutes.</p>
            <p class="actions"><a class="btn primary" href="<?=esc_url(tl_url('signup'))?>">Start free</a> <a class="btn ghost" href="<?=esc_url(tl_url('book-a-demo'))?>">Book a demo</a></p>
        </div>
    </div>
</section>
