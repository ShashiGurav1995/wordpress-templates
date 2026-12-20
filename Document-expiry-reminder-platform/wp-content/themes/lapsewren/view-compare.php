<?php defined('ABSPATH') || exit; ?>
<section class="page-hero">
    <div class="wrap narrow center">
        <p class="eyebrow" data-reveal>Compare</p>
        <h1 class="h-page"><?=lwt_words('Spreadsheet, calendar, suite, or *something in between?*')?></h1>
        <p class="lead" data-reveal>How Lapsewren compares with the three ways small businesses usually track expiry dates. Each column describes a kind of tool, not a named product.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <div class="table-wrap" data-reveal>
            <table class="cmp-table">
                <thead><tr><th scope="col"><span class="sr">What you need</span></th><?php foreach(LWT_COMPARE_COLS as $i=>$c):?><th scope="col" class="<?=$i===3?'hl':''?>"><?=$i===3?lwt_mark(26).' ':''?><?=esc_html($c)?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach(LWT_COMPARE as [$label,$vals]):?>
                    <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td class="<?=$i===3?'hl':''?>"><?=lwt_check($v)?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<section class="section">
    <div class="wrap cards-3">
        <?php foreach([
            ['file-spreadsheet','When a spreadsheet is enough','If you track a dozen documents, one person owns them all and that person checks the sheet every week, a spreadsheet with a days-left column works. Our spreadsheet guide has the formulas.',['Spreadsheet formulas','guides/expiry-tracking-spreadsheet']],
            ['calendar-days','When calendar reminders fall short','A calendar event reminds one person on one day. It can\'t tell the holder, doesn\'t notice when the renewal never came in, and forgets everything once the date passes.',null],
            ['building-2','When you need a suite','If you need payroll, onboarding, training courses and document storage in one system, an HR or document suite may fit better. Expect a longer setup and per-person pricing.',null],
        ] as $i=>[$ic,$t,$p,$link]):?>
        <article class="card" data-reveal style="--i:<?=$i?>">
            <span class="card-ico"><?=lwt_icon($ic,22)?></span>
            <h2 class="h-card"><?=esc_html($t)?></h2>
            <p><?=esc_html($p)?></p>
            <?php if($link):?><a class="link" href="<?=esc_url(lw_url($link[1]))?>"><?=esc_html($link[0])?><?=lwt_icon('arrow-right',16)?></a><?php endif?>
        </article>
        <?php endforeach?>
    </div>
</section>
<section class="section switch-sec">
    <div class="wrap two">
        <div class="copy" data-reveal>
            <p class="eyebrow">Switching</p>
            <h2 class="h-sec">Moving off a spreadsheet takes an afternoon</h2>
            <p class="lead">You don't need to clean everything up first. Bring what you have and tidy it up in Lapsewren.</p>
        </div>
        <ol class="steps-list" data-reveal-group>
            <?php foreach([
                ['Save your sheet as CSV','Keep a title column and an expiry column. Holder, type, category and owner email help but are optional.'],
                ['Import it','Lapsewren matches the columns and reports any row it couldn\'t read, such as a date written as "next June".'],
                ['Check the rules','Two rules come ready: 30 and 7 days before to the owner, and on the day to the owner and admins. Add your own.'],
                ['Invite the team','Give each person a role. Members only see the documents assigned to them.'],
            ] as $i=>[$t,$p]):?>
            <li data-reveal style="--i:<?=$i?>"><b><?=esc_html($t)?></b><span><?=esc_html($p)?></span></li>
            <?php endforeach?>
        </ol>
    </div>
</section>
<section class="cta-band">
    <div class="wrap cta-inner" data-reveal>
        <div class="cta-wren" aria-hidden="true"><?=lwt_mark(110,'hop')?></div>
        <div><h2 class="h-sec">Try it with your own list</h2><p>Free for 25 documents. Team is free for the first 14 days.</p></div>
        <p class="actions"><a class="btn coral big" href="<?=esc_url(lw_url('signup'))?>">Start free</a><a class="btn on-dark big" href="<?=esc_url(lw_url('pricing'))?>">See pricing</a></p>
    </div>
</section>
