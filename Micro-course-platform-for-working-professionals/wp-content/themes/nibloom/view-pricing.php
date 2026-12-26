<?php defined('ABSPATH') || exit;
$paid=array_values(array_filter(nb_public_courses(),fn($c)=>!nb_is_free($c)));
$avg=$paid?round(array_sum(array_map('nb_price',$paid))/count($paid)):25;
?>
<section class="page-hero wrap center">
    <p class="kicker"><?=nbt_icon('tag',16)?>Pricing</p>
    <h1 class="h-page">Pay for one course, or for <em>everything</em></h1>
    <p class="lead narrow">Free courses are free for good. Buy a single course and keep it, or get every course and office hours with Plus. Prices in US dollars.</p>
    <?php nbt_cycle_toggle()?>
</section>
<section class="wrap"><?php nbt_plans()?></section>

<section class="sec wrap">
    <div class="calc" data-calc-plus data-avg="<?=esc_attr((string)$avg)?>" data-month="<?=NB_PLUS['month']?>" data-year="<?=NB_PLUS['year']?>">
        <div data-reveal>
            <p class="kicker">Plus or per course?</p>
            <h2 class="h-sec">How many paid courses will you take this year?</h2>
            <p class="lead">Paid courses on Nibloom average <?=esc_html(nb_money($avg))?>. Move the slider to see which is cheaper.</p>
            <label class="range"><span>Paid courses a year <output data-out="n">4</output></span><input type="range" min="1" max="20" value="4" data-in="n"></label>
        </div>
        <div class="calc-out" data-reveal>
            <div class="co-row"><span>Buying each course</span><b data-out="buy">$100</b><i class="co-bar"><i data-bar="buy"></i></i></div>
            <div class="co-row"><span>Plus, billed yearly</span><b data-out="plus">$192</b><i class="co-bar"><i data-bar="plus"></i></i></div>
            <p class="co-verdict" data-out="verdict">Buy them one at a time.</p>
            <p class="muted small">Plus also includes free courses, office hours and every course added during the year.</p>
        </div>
    </div>
</section>

<section class="sec wrap">
    <?php nbt_section_head('What\'s included','Compare the ways to learn')?>
    <div class="table-wrap" data-reveal>
    <table class="compare-table">
        <thead><tr><th scope="col"><span class="sr">Feature</span></th><th scope="col">Free</th><th scope="col">One course</th><th scope="col" class="hl">Plus</th><th scope="col">Teams</th></tr></thead>
        <tbody>
        <?php foreach([
            ['Free courses',[true,true,true,true]],
            ['Paid courses','',['Preview lessons','The ones you buy','Every course','Every course']],
            ['Quizzes, progress, streaks and weekly goals',[true,true,true,true]],
            ['Assignments marked by the instructor',[true,true,true,true]],
            ['Certificates with a public check link',[true,true,true,true]],
            ['Office hours with instructors',[false,false,NB_HOUR_LIMIT.' a month',NB_HOUR_LIMIT.' a month']],
            ['Assign courses with due dates',[false,false,false,true]],
            ['Team progress report and CSV export',[false,false,false,true]],
            ['Price',['$0','From '.($paid?nb_money(min(array_map('nb_price',$paid))):'$9').' once','$'.NB_PLUS['month'].'/mo or $'.NB_PLUS['year'].'/mo yearly','$'.NB_TEAM['month'].' per person/mo, $'.NB_TEAM['year'].' yearly']],
        ] as $row): [$label,$vals]=$row; if(isset($row[2]))$vals=$row[2];?>
        <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td<?=$i===2?' class="hl"':''?>><?=is_bool($v)?nbt_check($v):esc_html($v)?></td><?php endforeach?></tr>
        <?php endforeach?>
        </tbody>
    </table>
    </div>
</section>

<section class="sec wrap teams-mini" data-reveal>
    <div><h2 class="h-sub">Buying for a team?</h2><p>Teams is $<?=NB_TEAM['year']?> per person a month billed yearly (or $<?=NB_TEAM['month']?> monthly), from <?=NB_TEAM['min']?> seats. Everyone gets Plus, and managers assign courses with due dates.</p></div>
    <a class="btn ink" href="<?=esc_url(nb_url('teams'))?>">See Teams<?=nbt_icon('arrow-right',17)?></a>
</section>

<section class="sec wrap narrow">
    <?php nbt_section_head('Billing questions','Plain answers')?>
    <?php nbt_faq()?>
</section>
