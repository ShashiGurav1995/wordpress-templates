<?php defined('ABSPATH') || exit;
$q=lw_query('q');
$fs=lw_query('status');
$fc=lw_query('category');
$fo=(int)lw_query('owner');
$view=lw_query('view')==='timeline'?'timeline':'table';
$arch=lw_query('archived')==='1';
$all=lw_sort_by_expiry(lw_visible_docs($org,$uid));
$docs=array_filter($all,function($d) use($q,$fs,$fc,$fo,$arch){
    if($arch!==(lw_meta($d,'state')==='archived'))return false;
    if($fs==='due30'){
        if(!lw_due_in_30_days($d))return false;
    }elseif($fs==='renewed30'){
        if(!lw_renewed_recently($d))return false;
    }elseif($fs==='renewing'){
        if(lw_meta($d,'state')!=='renewing')return false;
    }elseif($fs && lw_status($d)!==$fs)return false;
    if($fc && lw_meta($d,'category')!==$fc)return false;
    if($fo && (int)lw_meta($d,'owner')!==$fo)return false;
    if($q!==''){
        $hay=mb_strtolower(lw_name($d->ID).' '.lw_meta($d,'holder_name').' '.lw_meta($d,'ref').' '.lw_type_label(lw_type($d)).' '.lw_meta($d,'holder_email'));
        if(!str_contains($hay,mb_strtolower($q)))return false;
    }
    return true;
});
$groups=$arch?['archived'=>$docs]:['expired'=>[],'critical'=>[],'due'=>[],'valid'=>[]];
if(!$arch)foreach($docs as $d)$groups[lw_status($d)][]=$d;
$members=lw_members($org);
$filtered=$q!=='' || $fs || $fc || $fo;
$base=['q'=>$q,'status'=>$fs,'category'=>$fc,'owner'=>$fo?:'','archived'=>$arch?'1':''];
?>
<div class="page-head">
    <div>
        <h1 class="h-app"><?=$arch?'Archived documents':'Documents'?></h1>
        <p class="sub"><?=count($docs)?> <?=count($docs)===1?'document':'documents'?><?=$filtered?' match your filters':''?><?=lw_can('doc.view')?'':' assigned to you'?>.</p>
    </div>
    <div class="head-actions">
        <div class="seg" role="group" aria-label="View">
            <a href="<?=esc_url(lw_app_url('documents',0,$base))?>" aria-current="<?=$view==='table'?'true':'false'?>"><?=lwt_icon('layout-list',17)?>Board</a>
            <a href="<?=esc_url(lw_app_url('documents',0,$base+['view'=>'timeline']))?>" aria-current="<?=$view==='timeline'?'true':'false'?>"><?=lwt_icon('calendar-range',17)?>Timeline</a>
        </div>
        <?php if(lw_can('doc.create')):?><a class="btn primary" href="<?=esc_url(lw_app_url('new'))?>"><?=lwt_icon('plus',17)?>Add document</a><?php endif?>
    </div>
</div>

<form class="filters" method="get" action="<?=esc_url(lw_app_url('documents'))?>" data-autosubmit>
    <label class="f-search"><?=lwt_icon('search',17)?><span class="sr">Search</span><input type="search" name="q" value="<?=esc_attr($q)?>" placeholder="Search"></label>
    <label><span class="sr">Status</span><select name="status"><option value="">Any status</option><?php foreach(['expired'=>'Expired','critical'=>'Expires this week','due'=>'Due soon','due30'=>'Due in 30 days','valid'=>'Valid','renewing'=>'Renewal in progress','renewed30'=>'Renewed in 30 days'] as $k=>$l):?><option value="<?=$k?>" <?=selected($fs,$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
    <label><span class="sr">Category</span><select name="category"><option value="">All categories</option><?php foreach(lw_categories($org) as $c):?><option <?=selected($fc,$c,false)?>><?=esc_html($c)?></option><?php endforeach?></select></label>
    <?php if(lw_can('doc.view')):?><label><span class="sr">Owner</span><select name="owner"><option value="">Any owner</option><?php foreach($members as $m):?><option value="<?=$m->ID?>" <?=selected($fo,$m->ID,false)?>><?=esc_html($m->display_name)?></option><?php endforeach?></select></label><?php endif?>
    <?php if($view==='timeline'):?><input type="hidden" name="view" value="timeline"><?php endif?>
    <?php if($arch):?><input type="hidden" name="archived" value="1"><?php endif?>
    <button class="btn ghost small" type="submit">Filter</button>
    <?php if($filtered):?><a class="link" href="<?=esc_url(lw_app_url('documents',0,['view'=>$view==='timeline'?'timeline':'','archived'=>$arch?'1':'']))?>">Clear</a><?php endif?>
    <a class="link push" href="<?=esc_url(lw_app_url('documents',0,['archived'=>$arch?'':'1']))?>"><?=lwt_icon('archive',15)?><?=$arch?'Back to active':'Archived'?></a>
</form>

<?php if(!$docs):?>
    <div class="empty big">
        <?=lwt_icon($filtered?'search':'files',40)?>
        <h2 class="h-panel"><?=$filtered?'Nothing matches':($arch?'Nothing archived':'No documents yet')?></h2>
        <p><?=$filtered?'Try another search or clear the filters.':($arch?'Archived documents stop sending reminders and don\'t count toward your plan.':'Add a license, policy or certificate, or import your spreadsheet.')?></p>
        <?php if(!$filtered && !$arch && lw_can('doc.create')):?><p class="actions"><a class="btn primary" href="<?=esc_url(lw_app_url('new'))?>">Add document</a> <?php if(lw_can('data.export')):?><a class="btn ghost" href="<?=esc_url(lw_app_url('import'))?>">Import CSV</a><?php endif?></p><?php endif?>
    </div>
<?php elseif($view==='timeline'):
    $start=lw_now()->setTime(0,0)->modify('first day of this month');
    $end=$start->modify('+12 months');
    $span=(int)$start->diff($end)->format('%a');
    $later=0;
    $lanes=[];
    foreach($docs as $d){
        $e=lw_date((string)lw_meta($d,'expires'));
        if(!$e)continue;
        if($e>=$end){$later++;continue;}
        $x=max(0,(int)$start->diff($e)->format('%r%a'))/$span*100;
        $lanes[lw_meta($d,'category')][]=[$d,$x];
    }
    $today=(int)$start->diff(lw_now()->setTime(0,0))->format('%a')/$span*100;?>
    <section class="panel tl" data-reveal>
        <div class="tl-scroll">
            <div class="tl-inner">
                <div class="tl-head"><span></span><div><?php for($m=0;$m<12;$m++):?><span><?=esc_html($start->modify('+'.$m.' months')->format($m===0 || $start->modify('+'.$m.' months')->format('n')==='1'?'M Y':'M'))?></span><?php endfor?></div></div>
                <?php foreach(lw_categories($org) as $i=>$cat): if(empty($lanes[$cat]))continue;?>
                <div class="tl-row" style="--i:<?=$i?>">
                    <span class="tl-cat"><?=esc_html($cat)?><small><?=count($lanes[$cat])?></small></span>
                    <div class="tl-track">
                        <?php foreach($lanes[$cat] as $j=>[$d,$x]):?>
                        <a class="tl-dot st-<?=esc_attr(lw_status($d))?>" style="--x:<?=round($x,2)?>%;--j:<?=$j?>" href="<?=esc_url(lw_app_url('doc',$d->ID))?>"><span class="tl-tip"><b><?=esc_html(lw_name($d->ID))?></b><?=esc_html(lw_date_label(lw_meta($d,'expires'),'M j, Y').' · '.lw_countdown(lw_days_until(lw_meta($d,'expires'))))?></span><span class="sr"><?=esc_html(lw_name($d->ID).', '.lw_date_label(lw_meta($d,'expires'),'M j, Y'))?></span></a>
                        <?php endforeach?>
                    </div>
                </div>
                <?php endforeach?>
                <span class="tl-now" style="--x:<?=round($today,2)?>%"><span>Today</span></span>
            </div>
        </div>
        <?php if($later):?><p class="sub tl-later"><?=$later?> more <?=$later===1?'document expires':'documents expire'?> after <?=esc_html($end->modify('-1 day')->format('F Y'))?>.</p><?php endif?>
    </section>
<?php else:?>
    <div class="groups">
    <?php foreach($groups as $st=>$list): if(!$list)continue;?>
        <details class="group g-<?=$st?>" open>
            <summary><span class="g-bar"></span><h2><?=esc_html($st==='due'?'Due soon':LW_STATUS[$st])?></h2><span class="g-count"><?=count($list)?></span><?=lwt_icon('chevron-down',18)?></summary>
            <div class="table" role="table" aria-label="<?=esc_attr(LW_STATUS[$st])?>">
                <div class="tr th" role="row"><span role="columnheader">Document</span><span role="columnheader">Holder</span><span role="columnheader">Category</span><span role="columnheader">Owner</span><span role="columnheader">Expires</span><span role="columnheader">Status</span><span role="columnheader">Next reminder</span></div>
                <?php foreach($list as $i=>$d):$t=lw_type($d);$next=lw_next_reminder($d);?>
                <a class="tr" role="row" href="<?=esc_url(lw_app_url('doc',$d->ID))?>" style="--i:<?=min($i,12)?>">
                    <span class="td-doc" role="cell"><span class="t-ico"><?=lwt_icon(lw_type_icon($t),17)?></span><span><b><?=esc_html(lw_name($d->ID))?></b><small><?=esc_html(lw_type_label($t))?><?=lw_meta($d,'ref')?' · '.esc_html(lw_meta($d,'ref')):''?></small></span><?php if(is_array(lw_meta($d,'file'))):?><span class="clip" title="File attached"><?=lwt_icon('paperclip',14)?></span><?php endif?><?php if(is_array(lw_meta($d,'submission'))):?><span class="pill st-renewing small">New upload</span><?php endif?></span>
                    <span role="cell" class="td-holder"><?=esc_html(lw_meta($d,'holder_name')?:'—')?></span>
                    <span role="cell"><span class="tag"><?=esc_html(lw_meta($d,'category'))?></span></span>
                    <span role="cell" class="td-owner"><?=lwt_avatar(lw_member_name(lw_meta($d,'owner')),26)?><span class="sr-m"><?=esc_html(lw_member_name(lw_meta($d,'owner')))?></span></span>
                    <span role="cell" class="td-date"><?=esc_html(lw_date_label(lw_meta($d,'expires'),'M j, Y'))?></span>
                    <span role="cell" class="td-st"><?=lwt_status($d)?></span>
                    <span role="cell" class="td-next"><?=$st==='archived'?'—':($next?esc_html(lw_date_label($next['date'])):(lw_meta($d,'snooze')?'Paused':'—'))?></span>
                </a>
                <?php endforeach?>
            </div>
        </details>
    <?php endforeach?>
    </div>
    <?php if(lw_can('data.export') && lw_limit($org,'csv')):?><p class="sub center"><a class="link" href="<?=esc_url(lw_app_url('export'))?>"><?=lwt_icon('download',15)?>Export all as CSV</a></p><?php endif?>
<?php endif?>
