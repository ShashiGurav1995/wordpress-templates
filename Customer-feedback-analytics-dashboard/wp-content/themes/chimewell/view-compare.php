<?php defined('ABSPATH') || exit; ?>
<section class="wrap page-pad">
    <header class="sec-head center page-head">
        <p class="eyebrow" data-reveal>Compare</p>
        <h1 class="h-page"><?=cwt_words('Feedback tools for *small and mid-sized* businesses, compared')?></h1>
        <p class="lead" data-reveal>Most small businesses collect feedback with one of three kinds of tools. Here's what each does well, where it falls short, and where Chimewell fits. We compare categories, not named products.</p>
    </header>
    <div class="cats">
        <?php foreach([
            ['file-spreadsheet','Spreadsheets','Free and flexible. Someone copies survey answers and reviews in, colors the bad ones and builds a chart once a quarter. It works until there are more comments than time to read them, and nobody is told when a customer is upset today.'],
            ['clipboard-list','Survey form builders','Great for building any questionnaire. You get a results page and a CSV, but comments aren\'t grouped into topics, there are no alerts or replies, and every survey is its own island.'],
            ['building-2','Enterprise CX suites','Powerful text analytics, many channels and dashboards for large companies. They usually need annual contracts, per-seat pricing and weeks of setup with a consultant.'],
        ] as $i=>[$ico,$t,$d]):?>
            <article class="cat" data-reveal style="--d:<?=$i*80?>ms"><span class="f-ico"><?=cwt_icon($ico,22)?></span><h2><?=esc_html($t)?></h2><p><?=esc_html($d)?></p></article>
        <?php endforeach?>
    </div>
</section>
<section class="wrap section">
    <div class="table-wrap" data-reveal>
        <table class="compare-table">
            <thead><tr><th scope="col">What you get</th><?php foreach(CWT_COMPARE_COLS as $i=>$c):?><th scope="col" class="<?=$i===3?'hl':''?>"><?=esc_html($c)?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach(CWT_COMPARE as [$label,$vals]):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td class="<?=$i===3?'hl':''?>"><?=cwt_check($v)?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
    </div>
    <p class="small center" data-reveal>"Partly" means the category usually needs extra tools, manual work or a higher tier for this.</p>
</section>
<section class="section tint">
    <div class="wrap narrow">
        <header class="sec-head" data-reveal><p class="eyebrow">Switching</p><h2 class="h-sec">Moving to Chimewell in an afternoon</h2></header>
        <ol class="switch">
            <?php foreach([
                ['Create your workspace','Pick your industry and you start with the topics people in your trade talk about, plus two alert rules: low scores and urgent words.'],
                ['Bring your history','On Growth or Scale, import your old survey export or review export as a CSV with a date, score and comment column. Chimewell tags it all, so your trend chart starts with months of data.'],
                ['Swap the link','Replace the old survey link on receipts, emails and texts with your Chimewell link. Add the pre-filled 0 to 10 buttons to your email footer.'],
                ['Invite the team','Give the front desk the Agent role, managers Analyst or Admin, and anyone who just needs the numbers Viewer.'],
            ] as $i=>[$t,$d]):?>
                <li data-reveal style="--d:<?=$i*70?>ms"><span><?=$i+1?></span><div><h3><?=esc_html($t)?></h3><p><?=esc_html($d)?></p></div></li>
            <?php endforeach?>
        </ol>
        <p class="actions" data-reveal><a class="btn primary" href="<?=esc_url(cw_url('signup'))?>">Start free</a> <a class="btn ghost" href="<?=esc_url(cw_url('pricing'))?>">See pricing</a></p>
    </div>
</section>
