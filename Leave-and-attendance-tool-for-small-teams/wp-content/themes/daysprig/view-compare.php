<?php defined('ABSPATH') || exit;
$fits=[
    ['Paper calendar and spreadsheet','file-spreadsheet','Fine for two or three people who sit together. It breaks the first time two people ask for the same week, or someone asks how many days they have left.','Free, but the owner pays in time'],
    ['Payroll add-on time clock','clock','Good at hours, because it feeds payroll. Leave is usually a balance field rather than a request with an approval, and there\'s rarely a shared calendar.','Usually a monthly base fee plus a per-person fee'],
    ['Full HR suite','building-2','Onboarding, documents, reviews, benefits and leave in one system. Worth it at a hundred people; heavy for a café with twelve.','Often sold per person with annual contracts and setup'],
    ['Dayglint','sprout','Leave requests, approvals, balances, holidays, a shared calendar and a time clock. Nothing else. Set up in under an hour.','Free up to 5 people, then $4 or $7 per person'],
];
?>
<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Compare</p>
        <h1 class="h-page" data-words><?=dst_words('Leave and attendance tools for small teams, compared')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Most teams of 3 to 50 are choosing between four kinds of tool. Here's what each does well, by category rather than by brand, so you can pick the lightest one that covers your team.</p>
    </div>
</section>

<section class="wrap table-sec">
    <div class="table-wrap" data-reveal>
        <table class="ftable compare">
            <thead><tr><th scope="col"><span class="sr">What you need</span></th><?php foreach(DST_COMPARE_COLS as $i=>$c):?><th scope="col"<?=$i===3?' class="hl"':''?>><?=esc_html($c)?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach(DST_COMPARE as [$label,$vals]):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td<?=$i===3?' class="hl"':''?>><?=dst_check($v)?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
    </div>
    <p class="small-note">"Partly" means the category usually covers it, but not in every product or not without extra setup. Columns describe kinds of tool, not any named product.</p>
</section>

<section class="wrap fit-sec">
    <h2 class="h-sec" data-reveal>When each one makes sense</h2>
    <div class="fit-cards">
        <?php foreach($fits as $i=>[$h,$icon,$p,$cost]):?>
        <article class="fit<?=$i===3?' us':''?>" data-reveal style="--d:<?=$i*0.08?>s">
            <span class="g-ico"><?=dst_icon($icon,22)?></span>
            <h3><?=esc_html($h)?></h3>
            <p><?=esc_html($p)?></p>
            <p class="fit-cost"><?=dst_icon('badge-dollar-sign',16)?><?=esc_html($cost)?></p>
        </article>
        <?php endforeach?>
    </div>
</section>

<section class="wrap narrow switch-sec" data-reveal>
    <h2 class="h-sec">Switching from a spreadsheet takes one afternoon</h2>
    <ol class="switch">
        <li><b>Create the workspace.</b> Name it, pick your kind of business. US federal holidays and four leave types are added for you.</li>
        <li><b>Match your policy.</b> Set each type's yearly allowance, which ones need approval, your work week and start time.</li>
        <li><b>Bring balances across.</b> On the Team page, add each person's adjustment for days already taken this year.</li>
        <li><b>Invite the team.</b> They get an email, join with their own password and can request time off straight away.</li>
    </ol>
    <p class="actions"><a class="btn primary" href="<?=esc_url(ds_url('signup'))?>">Start free</a> <a class="btn ghost" href="<?=esc_url(ds_url('guides/leave-policy-template'))?>">Get the leave policy template</a></p>
</section>
