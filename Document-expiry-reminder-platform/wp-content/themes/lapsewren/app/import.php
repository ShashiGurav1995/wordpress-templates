<?php defined('ABSPATH') || exit;
$ok=lw_limit($org,'csv');
$result=get_transient('lw_import_'.$uid);
if(lw_query('done')==='imported')delete_transient('lw_import_'.$uid);
else $result=null;
$sample="title,type,category,holder,holder email,expires,reference\nGeneral liability policy,Insurance policy or certificate,Insurance,Whole company,,2027-06-30,GL-1182\nDana Ruiz: CPR card,CPR and first aid certificate,People & HR,Dana Ruiz,dana@example.com,1/4/2027,\nVan 07 registration,Vehicle registration,Fleet & vehicles,Van 07,,12/22/2026,PLT-4471";
?>
<div class="page-head"><div><h1 class="h-app">Import and export</h1><p class="sub">Bring in your spreadsheet, or take a clean list out for an auditor, insurer or inspector.</p></div></div>
<?php if(!$ok):?>
<section class="panel locked-panel">
    <?=lwt_icon('lock',28)?>
    <div><h2 class="h-panel">CSV import and export are on Team and Business</h2><p class="sub">Your documents stay exactly as they are. Upgrading unlocks import, export, holder reminders and upload links.</p></div>
    <?php if(lw_can('team.manage')):?><a class="btn primary" href="<?=esc_url(lw_app_url('billing'))?>">See plans</a><?php endif?>
</section>
<?php else:?>
<?php if(is_array($result)):?>
<section class="panel result <?=$result['skipped']?'warn':''?>" role="status">
    <h2 class="h-panel"><?=lwt_icon($result['added']?'circle-check':'triangle-alert',19)?><?=(int)$result['added']?> <?=$result['added']===1?'document':'documents'?> imported</h2>
    <?php if($result['skipped']):?><p class="sub"><?=count($result['skipped'])?> <?=count($result['skipped'])===1?'row was':'rows were'?> skipped:</p><ul class="skip-list"><?php foreach(array_slice($result['skipped'],0,12) as $s):?><li><?=esc_html($s)?></li><?php endforeach?></ul><?php endif?>
    <a class="btn ghost small" href="<?=esc_url(lw_app_url('documents'))?>">See documents</a>
</section>
<?php endif?>
<div class="import-grid">
    <section class="panel">
        <h2 class="h-panel"><?=lwt_icon('cloud-upload',18)?>Import a CSV</h2>
        <?php lwt_error('import_csv')?>
        <form method="post" enctype="multipart/form-data" class="stack" data-import>
            <?php lwt_nonce('import_csv')?>
            <label class="drop-zone small" data-drop><input type="file" name="csv_file" accept=".csv,text/csv" data-drop-input><span class="dz-ico"><?=lwt_icon('file-spreadsheet',24)?></span><b data-drop-name>Choose a CSV file</b><small>Up to 1 MB and 500 rows. In Excel or Google Sheets: File, then Save as or Download, then CSV.</small></label>
            <p class="or"><span>or paste it</span></p>
            <label class="sr" for="csv_text">CSV text</label>
            <textarea id="csv_text" name="csv_text" rows="7" class="mono" placeholder="<?=esc_attr($sample)?>" data-csv-text><?=esc_textarea(lw_old_text('csv_text'))?></textarea>
            <div class="csv-preview" data-csv-preview aria-live="polite"></div>
            <button class="btn primary" type="submit"><?=lwt_icon('file-plus',17)?>Import documents</button>
        </form>
    </section>
    <aside class="panel">
        <h2 class="h-panel">Columns we read</h2>
        <dl class="cols">
            <dt>title <em>required</em></dt><dd>The document's name</dd>
            <dt>expires <em>required</em></dt><dd>2027-06-30, 6/30/2027 or 6/30/27</dd>
            <dt>type</dt><dd>Matched to a type by name, such as "CPR" or "Vehicle registration". Anything else becomes Other.</dd>
            <dt>category</dt><dd>One of your categories. If it doesn't match, the type's usual category is used.</dd>
            <dt>holder, holder email</dt><dd>Who or what it belongs to</dd>
            <dt>issued, reference</dt><dd>Issue date and number</dd>
            <dt>owner email</dt><dd>A teammate's email. Otherwise you become the owner.</dd>
        </dl>
        <button class="btn ghost small" type="button" data-fill-sample><?=lwt_icon('clipboard-list',15)?>Paste an example</button>
    </aside>
</div>
<section class="panel export-panel" data-reveal>
    <div><h2 class="h-panel"><?=lwt_icon('download',18)?>Export</h2><p class="sub">Every document with its holder, owner, number, dates, days left and status, as a CSV that opens in Excel or Google Sheets.</p></div>
    <a class="btn primary" href="<?=esc_url(lw_app_url('export'))?>"><?=lwt_icon('download',17)?>Download CSV</a>
</section>
<?php endif?>
