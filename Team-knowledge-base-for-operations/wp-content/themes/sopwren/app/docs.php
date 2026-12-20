<?php defined('ABSPATH') || exit;
$all=sw_visible_docs($org,$uid);
$state=sw_query('state');
$space=sw_query('space');
$type=sw_query('type');
$q=sw_query('q');
$tabs=[''=>'All current','review'=>'In review','stale'=>'Due for review','flagged'=>'Flagged','drafts'=>'Drafts','archived'=>'Archived'];
if(!isset($tabs[$state]))$state='';
if(!sw_can('doc.edit') && !sw_can('doc.archive'))unset($tabs['archived']);
$match=function($d,$st){
    $s=sw_state($d);
    return match($st){
        ''=>$s!=='archived' && sw_live($d),
        'review'=>sw_work_state($d)==='review' && !sw_meta($d,'archived'),
        'stale'=>$s==='stale',
        'flagged'=>$s!=='archived' && sw_open_flags($d),
        'drafts'=>in_array(sw_work_state($d),['draft','changes'],true) && !sw_meta($d,'archived'),
        'archived'=>$s==='archived',
        default=>false
    };
};
$counts=[];
foreach(array_keys($tabs) as $t)$counts[$t]=count(array_filter($all,fn($d)=>$match($d,$t)));
$list=array_values(array_filter($all,function($d)use($match,$state,$space,$type,$q){
    if(!$match($d,$state))return false;
    if($space!=='' && sw_meta($d,'space')!==$space)return false;
    if($type!=='' && sw_type($d)!==$type)return false;
    if($q!==''){
        $hay=mb_strtolower(sw_plain(sw_shown($d)).' '.sw_meta($d,'space'));
        foreach(preg_split('/\s+/',mb_strtolower($q)) as $w)if($w!=='' && !str_contains($hay,$w))return false;
    }
    return true;
}));
$sort=sw_query('sort')==='title'?'title':(sw_query('sort')==='due'?'due':'recent');
if($sort==='title')usort($list,fn($a,$b)=>strcasecmp(sw_shown($a)['title'],sw_shown($b)['title']));
if($sort==='due')usort($list,fn($a,$b)=>strcmp((string)sw_meta($a,'review_due')?:'9',(string)sw_meta($b,'review_due')?:'9'));
$args=fn($extra)=>array_merge(['state'=>$state,'space'=>$space,'type'=>$type,'q'=>$q,'sort'=>$sort==='recent'?'':$sort],$extra);
?>
<header class="app-head">
    <div>
        <h1 class="h-app"><?=$space!==''?esc_html($space):'Library'?></h1>
        <p class="sub"><?=$space!=='' && isset($spaces[$space])?esc_html($spaces[$space]['about']):'Every procedure, checklist, policy and reference your team works from.'?></p>
    </div>
    <div class="head-actions">
        <?php if(sw_can('data.export') && sw_limit($org,'csv')):?><a class="btn ghost" href="<?=esc_url(sw_app_url('export'))?>"><?=swt_icon('download',18)?>Export register</a><?php endif?>
        <?php if(sw_can('doc.create')):?><a class="btn primary" href="<?=esc_url(sw_app_url('new',0,['space'=>$space]))?>"><?=swt_icon('plus',18)?>New document</a><?php endif?>
    </div>
</header>

<nav class="state-tabs" aria-label="Filter by state">
    <?php foreach($tabs as $k=>$label):?><a href="<?=esc_url(sw_app_url('docs',0,$args(['state'=>$k])))?>" <?=$state===$k?'aria-current="page"':''?>><?=esc_html($label)?><em><?=$counts[$k]?></em></a><?php endforeach?>
</nav>

<form class="filters" method="get" action="<?=esc_url(sw_app_url('docs'))?>">
    <?php if($state!==''):?><input type="hidden" name="state" value="<?=esc_attr($state)?>"><?php endif?>
    <label class="f-search"><span class="sr">Search</span><?=swt_icon('search',17)?><input type="search" name="q" value="<?=esc_attr($q)?>" placeholder="Search titles and steps"></label>
    <label><span class="sr">Space</span><select name="space" data-autosubmit><option value="">All spaces</option><?php foreach($spaces as $n=>$s):?><option <?=selected($space,$n,false)?>><?=esc_html($n)?></option><?php endforeach?></select></label>
    <label><span class="sr">Type</span><select name="type" data-autosubmit><option value="">All types</option><?php foreach(SW_TYPES as $k=>[$l]):?><option value="<?=esc_attr($k)?>" <?=selected($type,$k,false)?>><?=esc_html($l)?></option><?php endforeach?></select></label>
    <label><span class="sr">Sort</span><select name="sort" data-autosubmit><option value="">Recently changed</option><option value="title" <?=selected($sort,'title',false)?>>Title, A to Z</option><option value="due" <?=selected($sort,'due',false)?>>Next review date</option></select></label>
    <button class="btn ghost small no-js-only" type="submit">Filter</button>
</form>

<?php if(!$list):?>
<div class="empty">
    <?=swt_icon($q!==''?'file-search':'library',40)?>
    <h2 class="h-card"><?=$q!==''?'Nothing matches "'.esc_html($q).'"':'Nothing here yet'?></h2>
    <p><?=$q!==''?'Try fewer words, or search all spaces.':($state==='review'?'Changes waiting for review show up here.':($state==='stale'?'Every published document is inside its review date.':'Documents show up here once they exist.'))?></p>
    <?php if(sw_can('doc.create') && $q===''):?><a class="btn primary" href="<?=esc_url(sw_app_url('new',0,['space'=>$space]))?>">Write a document</a><?php endif?>
</div>
<?php else:?>
<ul class="lib">
    <?php foreach($list as $d): $c=sw_shown($d);$sp=(string)sw_meta($d,'space');$f=count(sw_open_flags($d));$reads=sw_reads_on($d)?sw_read_stats($d):null;?>
    <li class="lib-item" style="--tab:<?=esc_attr(sw_space_color($org,$sp))?>">
        <a href="<?=esc_url(sw_app_url('doc',$d->ID))?>">
            <span class="li-type"><?=swt_type_icon($d,20)?></span>
            <span class="li-main">
                <b><?=esc_html($c['title'])?></b>
                <small><?=esc_html($sp)?>, <?=esc_html(strtolower(SW_TYPES[sw_type($d)][0]))?><?=sw_live($d)?', version '.sw_version($d):''?>, owner <?=esc_html(sw_member_name((int)sw_meta($d,'owner')))?></small>
                <?php if($c['summary']):?><span class="li-sum"><?=esc_html(wp_trim_words($c['summary'],22))?></span><?php endif?>
            </span>
            <span class="li-end">
                <?=swt_state($d)?><?=swt_work_chip($d)?>
                <?php if($f):?><span class="chip st-flag"><?=swt_icon('flag',13)?><?=$f?></span><?php endif?>
                <?php if($reads):?><span class="li-reads" title="Read and signed"><span class="meter"><i style="width:<?=$reads['pct']?>%"></i></span><?=$reads['done']?>/<?=$reads['total']?></span><?php endif?>
                <?php if(sw_live($d) && !sw_meta($d,'archived')):?><small><?=esc_html(sw_due_label($d))?></small><?php endif?>
            </span>
        </a>
    </li>
    <?php endforeach?>
</ul>
<?php endif?>
