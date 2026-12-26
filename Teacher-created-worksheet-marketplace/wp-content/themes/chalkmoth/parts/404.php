<?php defined('ABSPATH') || exit; ?>
<div class="wrap account">
    <div class="account-sheet">
        <span class="holes"><i></i><i></i></span>
        <h1>This page isn't on the shelf</h1>
        <p>The link may be old, or the unit was taken down by its teacher.</p>
        <form class="hero-search small-search" action="<?=esc_url(cm_url('worksheets'))?>" role="search"><label for="nf-find" class="sr">Search worksheets</label><?=cmt_icon('search',18)?><input id="nf-find" name="find" placeholder="Search worksheets"><button class="btn btn-pencil">Search</button></form>
        <p><a class="text-link" href="<?=esc_url(home_url('/'))?>">Go to the home page</a></p>
    </div>
</div>
