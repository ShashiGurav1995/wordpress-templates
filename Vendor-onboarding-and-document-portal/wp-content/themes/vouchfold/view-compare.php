<?php defined('ABSPATH') || exit;
$fits=[
    ['Email and spreadsheets','mail','Fine for your first handful of vendors. It breaks when a certificate expires unnoticed, a W-9 can\'t be found at 1099 time, or new bank details arrive by email and nobody can confirm them.','Free, but someone pays in hours'],
    ['Shared drive folders','folder-open','A folder per vendor keeps files together. Nobody is told when a file arrives or expires, there is no sign-off, and vendors need access to the right folder, or they email it anyway.','Usually part of a storage plan you already have'],
    ['Procurement suites','building-2','Purchasing, contracts, supplier risk, spend analysis and approvals in one system. Built for procurement teams with hundreds of suppliers and an implementation project.','Often annual contracts, priced per user or by spend, plus setup'],
    ['Vouchfold','stamp','A checklist per kind of vendor, one private link, uploads, signatures, kickoff calls, review and expiry reminders. Nothing else. Set up in an afternoon.','Free up to 15 vendors, then $49 or $129 a month flat'],
];
?>
<section class="page-hero">
    <div class="wrap narrow">
        <p class="eyebrow" data-reveal>Compare</p>
        <h1 class="h-page" data-words><?=vft_words('Ways to onboard vendors, *compared*')?></h1>
        <p class="lead" data-reveal style="--d:.3s">Small and mid-sized businesses usually collect vendor paperwork one of four ways. Here's what each does well, by kind of tool rather than by brand, so you can pick the lightest one that does the job.</p>
    </div>
</section>

<section class="wrap table-sec">
    <div class="table-wrap" data-reveal>
        <table class="ftable compare">
            <thead><tr><th scope="col"><span class="sr">What you need</span></th><?php foreach(VFT_COMPARE_COLS as $i=>$c):?><th scope="col"<?=$i===3?' class="hl"':''?>><?=esc_html($c)?></th><?php endforeach?></tr></thead>
            <tbody>
            <?php foreach(VFT_COMPARE as [$label,$vals]):?>
                <tr><th scope="row"><?=esc_html($label)?></th><?php foreach($vals as $i=>$v):?><td<?=$i===3?' class="hl"':''?>><?=vft_check($v)?></td><?php endforeach?></tr>
            <?php endforeach?>
            </tbody>
        </table>
    </div>
    <p class="small-note">"Partly" means the kind of tool often covers it, but not in every product or not without extra setup. Columns describe kinds of tool, not any named product.</p>
</section>

<section class="wrap fit-sec">
    <h2 class="h-sec" data-reveal>When each one makes sense</h2>
    <div class="fit-cards">
        <?php foreach($fits as $i=>[$h,$icon,$p,$cost]):?>
        <article class="fit fold<?=$i===3?' us':''?>" data-reveal style="--d:<?=$i*0.08?>s">
            <span class="g-ico"><?=vft_icon($icon,22)?></span>
            <h3><?=esc_html($h)?></h3>
            <p><?=esc_html($p)?></p>
            <p class="fit-cost"><?=vft_icon('badge-dollar-sign',16)?><?=esc_html($cost)?></p>
        </article>
        <?php endforeach?>
    </div>
</section>

<section class="wrap narrow switch-sec" data-reveal>
    <h2 class="h-sec">Moving off email takes one afternoon</h2>
    <ol class="switch">
        <li><b>Create the workspace.</b> Name it and pick your industry. Three ready-made checklists are added for you, such as <em>Food supplier</em> and <em>On-site contractor</em>.</li>
        <li><b>Shape the checklists.</b> Turn documents on or off, mark which are required, and add anything specific to you, like a vehicle registration.</li>
        <li><b>Invite your current vendors.</b> Start with the ones whose insurance runs out soonest. Each gets a private link and a due date.</li>
        <li><b>Invite your team.</b> Give buyers and site managers the Requester role, and the people who check paperwork the Reviewer role.</li>
    </ol>
    <p class="actions"><a class="btn primary" href="<?=esc_url(vf_url('signup'))?>">Start free</a> <a class="btn ghost" href="<?=esc_url(vf_url('guides/vendor-onboarding-checklist'))?>">Build a checklist first</a></p>
</section>
