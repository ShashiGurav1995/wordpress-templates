<?php defined('ABSPATH') || exit; ?>
<section class="page-hero">
    <div class="wrap">
        <h1 class="h-page">How contractors quote today, compared</h1>
        <p class="lead">Most small contractors quote with a spreadsheet and email, an invoicing app with quotes added on, or an estimating suite built for large general contractors. Here is how they compare for a crew of one to fifteen people.</p>
    </div>
</section>
<section class="wrap">
    <div class="table-scroll">
        <table class="compare-table wide">
            <thead><tr><th scope="col">What you need</th><?php foreach(BWT_COMPARE_COLS as $i=>$c):?><th scope="col" class="<?=$i===3?'ours':''?>"><?=esc_html($c)?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach(BWT_COMPARE as [$label,$vals]):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td class="<?=$i===3?'ours':''?>"><?=bwt_check($v)?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
    </div>
    <p class="note">Columns describe typical tools in each category, not one named product. Check any tool you're considering against your own jobs.</p>
</section>
<section class="wrap compare-notes">
    <article>
        <h2>When a spreadsheet is enough</h2>
        <p>If you send a handful of quotes a month and every job is different, a good spreadsheet template and an email work. You lose the alerts and the signed acceptance, and you re-type rates every time they change.</p>
    </article>
    <article>
        <h2>When an invoicing app fits better</h2>
        <p>If most of your work is small service calls billed after the fact, an invoicing app with quotes attached keeps payment in one place. Quotes there usually start from a blank list rather than a measurement.</p>
    </article>
    <article>
        <h2>When you need an estimating suite</h2>
        <p>Commercial bids with plan takeoffs, subcontractor packages and bid leveling need a full estimating suite. They take weeks to set up and are priced for estimating departments.</p>
    </article>
    <article>
        <h2>Where Bidwren fits</h2>
        <p>Residential and light commercial jobs priced by area, length or count, quoted by the owner or a few estimators, where speed to the client wins the job. Starter is free, so you can price three real jobs before deciding.</p>
    </article>
</section>
<section class="end-cta">
    <div class="wrap end-grid">
        <h2 class="h-sec">Price your last three jobs in Bidwren and compare</h2>
        <p class="actions"><a class="btn yellow big" href="<?=esc_url(bw_url('signup'))?>">Start free</a><a class="btn line big" href="<?=esc_url(bw_url('pricing'))?>">See pricing</a></p>
    </div>
</section>
