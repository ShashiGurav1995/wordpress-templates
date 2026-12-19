<?php defined('ABSPATH') || exit;
$key=dst_view()==='guide'?dst_guide_key():'';
if(!$key):?>
<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Guides</p>
        <h1 class="h-page" data-words><?=dst_words('Leave and attendance guides for small businesses')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Plain answers and free tools for the owner, manager or office lead who looks after time off and timesheets alongside everything else.</p>
    </div>
</section>
<section class="wrap guide-cards big">
    <?php $i=0; foreach(DS_GUIDES as $slug=>$g):?>
    <a class="guide-card" href="<?=esc_url(ds_url('guides/'.$slug))?>" data-reveal style="--d:<?=($i++)*0.07?>s">
        <span class="g-ico"><?=dst_icon($g['icon'],22)?></span>
        <h2><?=esc_html(dst_guide_title($slug))?></h2>
        <p><?=esc_html($g['desc'])?></p>
        <span class="link-arrow">Read the guide<?=dst_icon('arrow-right',16)?></span>
    </a>
    <?php endforeach?>
</section>
<?php return; endif;
$g=DS_GUIDES[$key];
$yr=ds_guide_year();
?>
<article class="guide">
    <header class="page-hero">
        <div class="wrap narrow">
            <nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(ds_url('guides'))?>">Guides</a><?=dst_icon('chevron-right',14)?><span aria-current="page"><?=esc_html($g['short'])?></span></nav>
            <h1 class="h-page" data-words><?=dst_words(dst_guide_title($key))?></h1>
            <p class="lead" data-reveal style="--d:.3s"><?=esc_html($g['lead'])?></p>
            <p class="updated" data-reveal style="--d:.4s"><?=dst_icon('history',15)?>Updated <?=esc_html(get_the_modified_date('F Y'))?></p>
        </div>
    </header>
    <div class="wrap narrow prose">
<?php if($key==='pto-accrual-calculator'):?>
        <div class="tool" data-accrual data-reveal>
            <div class="tool-in">
                <label>Paid days off a year<input type="number" min="0" max="60" step="0.5" value="15" data-a-days inputmode="decimal"></label>
                <label>Hours in a workday<input type="number" min="1" max="12" step="0.5" value="8" data-a-hours inputmode="decimal"></label>
                <label>How often you run payroll<select data-a-freq><?php foreach(DS_PAY_PERIODS as $k=>[$l,$n]):?><option value="<?=$n?>" <?=selected($k,'biweekly',false)?>><?=esc_html($l)?> (<?=$n?> a year)</option><?php endforeach?></select></label>
            </div>
            <div class="tool-out">
                <p><b data-a-out><?=esc_html(number_format(ds_accrual(15,8,26),2))?></b><span>hours earned each payday</span></p>
                <p class="sub"><span data-a-year>120</span> hours a year · <span data-a-hourly><?=esc_html(number_format(120/2080,4))?></span> hours per hour worked (on a 2,080-hour year)</p>
            </div>
        </div>
        <h2>How PTO accrual works</h2>
        <p>Accrual means an employee earns time off gradually instead of getting the whole year's allowance on January 1. The usual way is to add a fixed number of hours every pay period:</p>
        <p class="formula">Hours per pay period = days off a year × hours in a workday ÷ pay periods a year</p>
        <p>Fifteen days a year, eight-hour days and a payroll every two weeks gives 15 × 8 ÷ 26 = <b>4.62 hours</b> each payday. By the end of the year that adds up to the full 120 hours.</p>
        <h3>Worked examples</h3>
        <div class="table-wrap"><table class="plain">
            <thead><tr><th>Policy</th><th>Weekly</th><th>Every two weeks</th><th>Twice a month</th><th>Monthly</th></tr></thead>
            <tbody>
            <?php foreach([[10,8],[15,8],[20,8],[15,7.5]] as [$d,$h]):?>
                <tr><th scope="row"><?=esc_html($d)?> days, <?=esc_html($h)?>h days</th><?php foreach(DS_PAY_PERIODS as [$l,$n]):?><td><?=esc_html(number_format(ds_accrual($d,$h,$n),2))?>h</td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table></div>
        <h2>How many days is normal?</h2>
        <p>The Bureau of Labor Statistics found that US private industry workers with paid vacation received an average of <b>10 days after one year</b> of service, <b>15 after five years</b>, 17 after ten and 20 after twenty (March 2017). Many small employers start at 10 to 15 days and add a day for each year of service up to a cap.</p>
        <h2>Accrue or give it all up front?</h2>
        <ul>
            <li><b>Up front</b> is simpler, and it's how Dayglint works by default: each leave type has a yearly allowance that's available from the start of the year.</li>
            <li><b>Accrual</b> protects you if someone takes three weeks in February and leaves in March. If you accrue, use this calculator to set the hours, and adjust balances on the Team page as the year goes on.</li>
            <li>Whatever you choose, check your state's rules on paying out unused vacation when someone leaves; they differ from state to state.</li>
        </ul>
<?php elseif($key==='leave-policy-template'):?>
        <div class="tool policy-tool" data-policy data-reveal>
            <div class="tool-in">
                <label>Business name<input value="Your business" data-p="biz" maxlength="60"></label>
                <label>Vacation days a year<input type="number" min="0" max="40" value="15" data-p="vac"></label>
                <label>Sick days a year<input type="number" min="0" max="30" value="6" data-p="sick"></label>
                <label>Notice for vacation (days)<input type="number" min="0" max="60" value="14" data-p="notice"></label>
                <label>Most people off at once<input type="number" min="1" max="20" value="2" data-p="max"></label>
                <label>Unused vacation carried over (days)<input type="number" min="0" max="20" value="5" data-p="carry"></label>
            </div>
            <div class="policy-out">
                <div class="policy-text" data-policy-text tabindex="0" aria-live="polite">
                    <h3><span data-v="biz">Your business</span> leave policy</h3>
                    <p><b>Vacation.</b> Full-time team members get <span data-v="vac">15</span> paid vacation days a year, available from January 1. Part-time team members get the same number of days in proportion to their usual hours.</p>
                    <p><b>Sick leave.</b> You get <span data-v="sick">6</span> paid sick days a year. You don't need approval: log the day in Dayglint as soon as you can, before your shift if possible. Where local law gives you more, the law applies.</p>
                    <p><b>Asking for time off.</b> Request vacation in Dayglint at least <span data-v="notice">14</span> days ahead. Your manager approves or declines within two working days. Approved leave appears on the team calendar.</p>
                    <p><b>Coverage.</b> No more than <span data-v="max">2</span> people can be off on the same day. Requests are approved in the order they arrive, so ask early for busy weeks.</p>
                    <p><b>Holidays.</b> We close on the public holidays listed in Dayglint. They don't count against your vacation.</p>
                    <p><b>Carry-over.</b> Up to <span data-v="carry">5</span> unused vacation days move into the next year. Anything above that is lost on December 31.</p>
                    <p><b>Changes.</b> You can cancel approved leave before it starts. If plans change after it starts, talk to your manager.</p>
                </div>
                <button type="button" class="btn primary" data-copy-policy><?=dst_icon('copy',17)?><span>Copy the policy</span></button>
            </div>
        </div>
        <h2>What a small-team leave policy needs</h2>
        <p>A policy for a team of 3 to 50 doesn't need ten pages. It needs to answer the five questions people actually ask: how many days do I get, how do I ask, who says yes, what happens on holidays, and what if I don't use them?</p>
        <h3>Things to decide before you publish it</h3>
        <ul>
            <li><b>Paid or unpaid sick leave, and how much.</b> Several states and cities require paid sick leave. The Department of Labor notes there's no federal requirement for paid sick leave for most private employers, so your local rules decide the minimum.</li>
            <li><b>Vacation is a benefit you choose to offer.</b> The Department of Labor's guidance is that the FLSA doesn't require payment for time not worked, such as vacations or holidays; it's an agreement between you and your team.</li>
            <li><b>Payout when someone leaves.</b> Some states treat earned vacation as wages that must be paid out. Check yours before you write a "use it or lose it" rule.</li>
            <li><b>Who approves.</b> Name the role, not the person, so the policy survives a staff change.</li>
        </ul>
        <p>This template is a starting point, not legal advice.</p>
<?php elseif($key==='federal-holidays'):?>
        <?php foreach([$yr,$yr+1] as $y):?>
        <h2><?=esc_html($y)?> federal holidays</h2>
        <div class="table-wrap" data-reveal><table class="plain holidays">
            <thead><tr><th>Holiday</th><th>Date</th><th>Day off (observed)</th></tr></thead>
            <tbody>
            <?php foreach(ds_federal_holidays($y) as $h): $a=ds_date($h['actual']);$o=ds_date($h['date']);?>
                <tr<?=$h['date']!==$h['actual']?' class="moved"':''?>><th scope="row"><?=esc_html(preg_replace('/ \(observed\)$/','',$h['name']))?></th><td><?=esc_html($a->format('l, F j, Y'))?></td><td><?=esc_html($o->format('D, M j'))?><?=$h['date']!==$h['actual']?' <em>moved</em>':''?></td></tr>
            <?php endforeach?>
            </tbody>
        </table></div>
        <?php endforeach?>
        <h2>How observed dates work</h2>
        <p>Federal law lists eleven holidays in 5 U.S.C. 6103. Most fall on a fixed weekday, like the third Monday of January. Five have fixed dates (New Year's Day, Juneteenth, Independence Day, Veterans Day and Christmas Day). For federal workers, when one of those falls on a Saturday the holiday is observed on the Friday before, and on a Sunday it's observed the Monday after.</p>
        <h2>Do private employers have to give these days off?</h2>
        <p>No. Federal holidays apply to federal employees. Private employers choose which holidays to close or pay for, and most small businesses pick six to ten. Retail and hospitality often stay open and give a different day off instead.</p>
        <p>Every new Dayglint workspace starts with this year's and next year's federal holidays already on the calendar. Remove the ones you work through, add your own, and the leave day count skips them automatically.</p>
<?php else:?>
        <h2>What you need to record</h2>
        <p>Under the Fair Labor Standards Act, every covered employer keeps records for each non-exempt worker. The Department of Labor's Fact Sheet #21 lists what's required. For attendance, the parts that matter are:</p>
        <ul>
            <li>The time and day of the week when the employee's workweek begins</li>
            <li>Hours worked each day</li>
            <li>Total hours worked each workweek</li>
        </ul>
        <p>Payroll adds the rest: pay rate, wages and pay dates. The law doesn't require a particular form or a time clock. The DOL says any timekeeping method is acceptable as long as it is complete and accurate, including employees writing down their own times.</p>
        <h2>How long to keep it</h2>
        <div class="table-wrap" data-reveal><table class="plain">
            <thead><tr><th>Record</th><th>Keep for at least</th></tr></thead>
            <tbody>
                <tr><th scope="row">Payroll records</th><td>3 years</td></tr>
                <tr><th scope="row">Time cards, work schedules and wage rate tables</th><td>2 years</td></tr>
            </tbody>
        </table></div>
        <p>Your state may ask for longer. Dayglint keeps every timesheet until you delete the workspace, and Team and Grove can export any date range as a CSV.</p>
        <h2>A routine that takes ten seconds a day</h2>
        <ol class="switch">
            <li><b>Clock in when you start.</b> From a phone, or on the shared kiosk with a four-digit PIN.</li>
            <li><b>Clock out for unpaid breaks, then back in.</b> The gap is counted as a break automatically.</li>
            <li><b>Clock out at the end of the shift.</b> Forget, and the shift closes at your end time with an alert to check it.</li>
            <li><b>Once a week, glance at the timesheet.</b> Admins fix anything wrong. The person is told, and the change is logged.</li>
        </ol>
        <h2>Sample timesheet</h2>
        <div class="table-wrap" data-reveal><table class="plain">
            <thead><tr><th>Day</th><th>In</th><th>Out</th><th>Break</th><th>Hours</th></tr></thead>
            <tbody>
                <tr><th scope="row">Monday</th><td>6:58 am</td><td>3:31 pm</td><td>30 min</td><td>8h 03m</td></tr>
                <tr><th scope="row">Tuesday</th><td>7:14 am <em>late</em></td><td>3:30 pm</td><td>30 min</td><td>7h 46m</td></tr>
                <tr><th scope="row">Wednesday</th><td>6:55 am</td><td>3:30 pm <em>auto</em></td><td>30 min</td><td>8h 05m</td></tr>
            </tbody>
        </table></div>
        <h2>Mistakes that cause trouble later</h2>
        <ul>
            <li><b>Rounding only in your favor.</b> If you round times, round both ways.</li>
            <li><b>Editing without a trail.</b> Fixes are normal; secret fixes aren't. Keep who changed what.</li>
            <li><b>Mixing leave and attendance.</b> A sick day is leave, not a missing timesheet. Keep them in one place so the two agree.</li>
        </ul>
<?php endif?>
        <aside class="sources">
            <h2>Sources</h2>
            <ul><?php foreach($g['sources'] as [$label,$url]):?><li><a href="<?=esc_url($url)?>" rel="noopener"><?=esc_html($label)?></a></li><?php endforeach?></ul>
        </aside>
        <div class="guide-cta" data-reveal>
            <h2>Let Dayglint keep track for you</h2>
            <p>Leave requests, balances, holidays and a time clock for teams of 3 to 50. Free for up to five people.</p>
            <a class="btn primary" href="<?=esc_url(ds_url('signup'))?>">Start free</a>
        </div>
        <nav class="more-guides" aria-label="More guides">
            <h2>More guides</h2>
            <?php foreach(DS_GUIDES as $slug=>$o): if($slug===$key)continue;?><a href="<?=esc_url(ds_url('guides/'.$slug))?>"><?=dst_icon($o['icon'],18)?><?=esc_html(dst_guide_title($slug))?></a><?php endforeach?>
        </nav>
    </div>
</article>
