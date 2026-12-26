<?php defined('ABSPATH') || exit; ?>
<section class="page-hero">
    <div class="wrap narrow center">
        <p class="eyebrow"><?=dwt_icon('scale',16)?>Compare</p>
        <h1 class="h-page">Compare training compliance software</h1>
        <p class="lead">Most small employers track training in one of three ways today. Here is what each does well, and where Drillwren fits.</p>
    </div>
</section>
<section class="section tight">
    <div class="wrap">
        <div class="table-wrap">
            <table class="compare-table">
                <thead><tr><th scope="col">What you need</th><?php foreach(DWT_COMPARE_COLS as $i=>$c):?><th scope="col"<?=$i===3?' class="us"':''?>><?=esc_html($c)?></th><?php endforeach?></tr></thead>
                <tbody>
                <?php foreach(DWT_COMPARE as [$label,$vals]):?>
                    <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td<?=$i===3?' class="us"':''?>><?=dwt_check($v)?></td><?php endforeach?></tr>
                <?php endforeach?>
                </tbody>
            </table>
        </div>
        <p class="small-print center">Compared by category, not against named products. Individual tools vary: check what yours does.</p>
    </div>
</section>
<section class="section">
    <div class="wrap cmp-grid">
        <article class="cmp-card reveal">
            <h2 class="h-card"><?=dwt_icon('sheet',22)?>Spreadsheets and binders</h2>
            <p>Free, familiar and flexible. They work while one person keeps them up to date and remembers to look at the dates. They don't warn anyone, they don't hold the certificate next to the row, and they can't tell you who checked it.</p>
            <p><b>Choose them if</b> you have a handful of people and one or two certificates each.</p>
        </article>
        <article class="cmp-card reveal">
            <h2 class="h-card"><?=dwt_icon('monitor-play',22)?>Learning management systems</h2>
            <p>Built to deliver online courses and track who finished them. Strong when most of your training is e-learning you author. Weaker for forklift tickets, first aid cards and other certificates from outside providers, and they usually price per learner.</p>
            <p><b>Choose one if</b> you build and deliver your own online courses at scale.</p>
        </article>
        <article class="cmp-card reveal">
            <h2 class="h-card"><?=dwt_icon('briefcase',22)?>HR and payroll suites</h2>
            <p>Your employee records already live there, and some include a training or certification field. They often stop at storing a date: no renewal intervals by position, no manager check and no sessions with seats.</p>
            <p><b>Choose one if</b> a date field per employee is all your auditors ask for.</p>
        </article>
        <article class="cmp-card us reveal">
            <h2 class="h-card"><?=dwt_mark(26)?>Drillwren</h2>
            <p>Made for one job: knowing who needs which training, who has it and when it runs out, with a warning to the right manager before it does. Sessions, certificate checks, passports and the audit CSV are part of it. Paste your roster from payroll and keep using your HR system for everything else.</p>
            <p><b>Choose it if</b> you have crews, shifts or sites and certificates that expire.</p>
        </article>
    </div>
</section>
<section class="cta-band">
    <?php dwt_tape()?>
    <div class="wrap cta-row">
        <div><h2 class="h-sec">Try it with your own roster</h2><p>Free for 15 people, with a 14-day Team trial and no card.</p></div>
        <p class="actions"><a class="btn signal big" href="<?=esc_url(dw_url('signup'))?>">Start free</a> <a class="btn ghost-light big" href="<?=esc_url(dw_url('book-a-demo'))?>">Book a demo</a></p>
    </div>
</section>
