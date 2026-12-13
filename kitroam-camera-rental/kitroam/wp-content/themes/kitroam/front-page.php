<?php get_header(); ?>
<section class="hero">
    <div class="wrap">
        <h1>Rent gear.<br><span>Create more.</span></h1>
        <p>Rent cameras, lenses, and more from local creators.</p>
        <?php kr_search_form(); ?>
    </div>
</section>
<?php kr_categories(); ?>
<section class="wrap block">
    <div class="row title"><h2>Popular gear</h2><a href="<?=esc_url(kr_url('explore'))?>">View all <?=kr_icon('arrow-right',18)?></a></div>
    <?php kr_grid(array_slice(kr_posts(),0,8)); ?>
</section>
<section class="wrap pitch"><div><h2>Own gear that’s sitting idle?</h2><p>Set your daily rate and choose which requests to accept.</p></div>
<a class="btn yellow" href="<?=esc_url(kr_url('list-gear'))?>">List your gear <?=kr_icon('arrow-up-right')?></a></section>
<?php get_footer(); ?>
