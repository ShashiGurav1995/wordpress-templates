<?php defined('ABSPATH') || exit;
$is_new=$screen==='new';
$v=fn($k,$d='')=>lw_old($k,$is_new?$d:(string)lw_meta($doc,$k));
$type=lw_old('doc_type',$is_new?lw_query('type','business_license'):lw_type($doc));
if(!isset(LW_TYPES[$type]))$type='other';
$members=lw_members($org);
$file=$is_new?null:lw_meta($doc,'file');
$types_js=[];
foreach(LW_TYPES as $k=>[$label,$ic,$cat,$months,$days])$types_js[$k]=['cat'=>$cat,'months'=>$months,'days'=>$days];
$rules_js=array_values(array_map(fn($r)=>['scope'=>$r['scope'],'match'=>$r['match'],'text'=>lw_rule_sentence($r)],array_filter(lw_rules($org),fn($r)=>!empty($r['on']))));
$upload_err=lw_query('done')==='file_failed';
?>
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?=esc_url(lw_app_url('documents'))?>">Documents</a><?=lwt_icon('chevron-right',14)?><?php if(!$is_new):?><a href="<?=esc_url(lw_app_url('doc',$doc->ID))?>"><?=esc_html(lw_name($doc->ID))?></a><?=lwt_icon('chevron-right',14)?><?php endif?><span><?=$is_new?'Add':'Edit'?></span></nav>
<div class="page-head"><div><h1 class="h-app"><?=$is_new?'Add a document':'Edit document'?></h1><p class="sub"><?=$is_new?'Anything with an expiry date: a license, policy, permit, certificate, card or contract.':'Changing the expiry date restarts its reminder schedule.'?></p></div></div>
<?php lwt_error('doc_save')?>
<form method="post" enctype="multipart/form-data" class="edit-grid" data-docform data-types="<?=esc_attr(wp_json_encode($types_js))?>" data-rules="<?=esc_attr(wp_json_encode($rules_js))?>">
    <?php lwt_nonce('doc_save')?>
    <input type="hidden" name="doc_id" value="<?=$is_new?0:$doc->ID?>">
    <div class="edit-main">
        <section class="panel">
            <h2 class="h-panel">What is it?</h2>
            <div class="form-grid">
                <label class="span2">Document type
                    <select name="doc_type" data-type required>
                        <?php foreach(LW_TYPES as $k=>[$label]):?><option value="<?=$k?>" <?=selected($type,$k,false)?>><?=esc_html($label)?></option><?php endforeach?>
                    </select>
                </label>
                <label class="span2">Name <small>What you'd search for</small><input name="item_title" required maxlength="140" value="<?=esc_attr(lw_old('item_title',$is_new?'':lw_name($doc->ID)))?>" placeholder="Dana Ruiz: CPR and first aid" data-title></label>
                <label>Category<select name="category" data-cat><?php foreach(lw_categories($org) as $c):?><option <?=selected($v('category',LW_TYPES[$type][2]),$c,false)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
                <label>Number <small>Optional</small><input name="ref_no" maxlength="60" value="<?=esc_attr(lw_old('ref_no',$is_new?'':(string)lw_meta($doc,'ref')))?>" placeholder="License or policy number"></label>
            </div>
        </section>
        <section class="panel">
            <h2 class="h-panel">Dates</h2>
            <div class="form-grid">
                <label>Issue date <small>Optional</small><input type="date" name="issued" value="<?=esc_attr($v('issued'))?>" data-issued></label>
                <label>Expiry date<input type="date" name="expires" required value="<?=esc_attr($v('expires'))?>" data-expires></label>
                <p class="span2 hint" data-type-hint></p>
            </div>
        </section>
        <section class="panel">
            <h2 class="h-panel">Who it belongs to</h2>
            <div class="form-grid">
                <label>Holder <small>Person, vehicle, site or company</small><input name="holder_name" maxlength="100" value="<?=esc_attr($v('holder_name'))?>" placeholder="Dana Ruiz"></label>
                <label>Holder email <small>For reminders and upload links</small><input type="email" name="holder_email" value="<?=esc_attr($v('holder_email'))?>" placeholder="dana@example.com"></label>
                <label class="span2">Owner <small>The teammate responsible for the renewal</small><select name="owner"><?php foreach($members as $m):?><option value="<?=$m->ID?>" <?=selected((int)lw_old('owner',$is_new?(string)$uid:(string)lw_meta($doc,'owner')),$m->ID,false)?>><?=esc_html($m->display_name.' ('.LW_ROLES[lw_role($m->ID)][0].')')?></option><?php endforeach?></select></label>
                <label class="span2">Notes <small>Optional</small><textarea name="notes" rows="3" maxlength="2000"><?=esc_textarea(lw_old_text('notes',$is_new?'':(string)lw_meta($doc,'notes')))?></textarea></label>
            </div>
        </section>
        <section class="panel<?=$upload_err?' has-error':''?>">
            <h2 class="h-panel">File</h2>
            <?php if($upload_err):?><p class="form-error" role="alert"><?=lwt_icon('triangle-alert',18)?><span><?=esc_html((string)get_transient('lw_upload_error_'.$uid)?:'The file wasn\'t saved.')?> Try another file.</span></p><?php endif?>
            <?php if(is_array($file)):?>
                <p class="file-card"><?=lwt_icon('file-text',20)?><span><b><?=esc_html($file['name'])?></b><small><?=esc_html(lw_size_label($file['size']))?></small></span></p>
                <label class="check"><input type="checkbox" name="remove_file" value="1">Remove this file</label>
            <?php endif?>
            <label class="drop-zone small" data-drop>
                <input type="file" name="doc_file" accept=".pdf,.jpg,.jpeg,.png" data-drop-input>
                <span class="dz-ico"><?=lwt_icon('cloud-upload',24)?></span>
                <b data-drop-name><?=is_array($file)?'Replace the file':'Attach the current copy'?></b>
                <small>PDF, JPG or PNG, up to <?=esc_html(lw_size_label(lw_upload_limit()))?>. Stored privately.</small>
            </label>
        </section>
    </div>
    <aside class="edit-side">
        <section class="panel sticky">
            <h2 class="h-panel"><?=lwt_icon('bell-ring',17)?>Reminders</h2>
            <p class="sub">These rules will remind people about this document:</p>
            <ul class="rule-preview" data-rule-preview><li class="sub">Pick a type and category.</li></ul>
            <p class="small-print">Suggested for this type: <b data-type-days></b> days before. <?=lw_can('rules.edit')?'<a href="'.esc_url(lw_app_url('rules')).'">Edit rules</a>':''?></p>
            <button class="btn primary wide" type="submit"><?=$is_new?lwt_icon('plus',17).'Add document':lwt_icon('save',17).'Save changes'?></button>
            <a class="btn ghost wide" href="<?=esc_url($is_new?lw_app_url('documents'):lw_app_url('doc',$doc->ID))?>">Cancel</a>
        </section>
    </aside>
</form>
