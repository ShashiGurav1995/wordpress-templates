<?php defined('ABSPATH') || exit;
$rows=[
    ['Who writes it','Classroom teachers, reviewed by moderators','Anyone; quality varies','Course designers and instructors'],
    ['Answers checked online','Yes, as soon as you hand in','Rarely, usually a PDF answer key','Yes, in quizzes'],
    ['Written answers marked','By the teacher who wrote the sheet','No','Sometimes, often peer-graded'],
    ['Works on paper','Yes, every sheet prints with answer lines','Yes','Not usually'],
    ['Progress tracking','Per worksheet and per unit','No','Per course'],
    ['Talk to the author','Book a 30-minute session','No','Forums or office hours, if offered'],
    ['Typical price','Free, or $4–$8 a unit, or $79 a year','Free with ads, or small fees','Monthly subscription'],
    ['Time per piece','10–20 minutes a sheet','Varies','Hours to weeks'],
];
?>
<section class="page-head wrap">
    <h1>Teacher-made worksheet units, free printables or a course platform?</h1>
    <p class="lead">Three ways to get practice material for a class or a learner at home. Here is how they differ on who writes the material, how answers are checked, and what you pay.</p>
</section>
<div class="wrap block">
    <div class="table-scroll" tabindex="0" role="region" aria-label="Comparison table">
    <table class="data-table compare-table">
        <thead><tr><th scope="col"><span class="sr">Feature</span></th><th scope="col" class="us">Chalkmoth units</th><th scope="col">Free printable sites</th><th scope="col">Online course platforms</th></tr></thead>
        <tbody><?php foreach($rows as $r):?><tr><th scope="row"><?=esc_html($r[0])?></th><td class="us"><?=esc_html($r[1])?></td><td><?=esc_html($r[2])?></td><td><?=esc_html($r[3])?></td></tr><?php endforeach;?></tbody>
    </table>
    </div>
</div>
<section class="wrap block compare-cards" aria-labelledby="pick-h">
    <h2 id="pick-h" class="section-h">Which one fits</h2>
    <div class="pick-grid">
        <div><h3>Choose free printables when</h3><p>You need one quick sheet for tomorrow and will mark it yourself.</p></div>
        <div class="us"><h3>Choose a worksheet unit when</h3><p>You want a short sequence on one skill, checked answers, and a teacher who will read the written parts.</p><a class="btn btn-pencil" href="<?=esc_url(cm_url('worksheets'))?>">Browse units</a></div>
        <div><h3>Choose a course platform when</h3><p>The goal is a whole subject over months, with video lectures and a certificate.</p></div>
    </div>
</section>
<section class="wrap block" aria-labelledby="teach-cmp-h">
    <h2 id="teach-cmp-h" class="section-h">For teachers: where to sell worksheets</h2>
    <div class="table-scroll" tabindex="0" role="region" aria-label="Where to sell worksheets"><table class="data-table sell-table"><thead><tr><th scope="col"><span class="sr">Option</span></th><th scope="col">Your share</th><th scope="col">Answers checked for learners</th><th scope="col">Paid sessions</th></tr></thead><tbody>
        <tr><th scope="row">Chalkmoth</th><td>80% of each sale</td><td>Yes</td><td>Yes, at your price</td></tr>
        <tr><th scope="row">Your own website</th><td>100%, minus payment and hosting costs</td><td>Only if you build it</td><td>If you set up booking</td></tr>
        <tr><th scope="row">General download marketplaces</th><td>Varies by plan</td><td>Usually no</td><td>Usually no</td></tr>
    </tbody></table></div>
    <p><a class="text-link" href="<?=esc_url(cm_url('teach'))?>">How selling on Chalkmoth works</a></p>
</section>
