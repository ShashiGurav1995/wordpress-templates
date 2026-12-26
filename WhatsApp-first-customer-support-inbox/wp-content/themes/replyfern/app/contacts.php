<?php defined('ABSPATH') || exit;
$q=rf_query('q');
$tag=rf_query('tag');
$all=rf_posts('contact',$org,['orderby'=>'title','order'=>'ASC']);
$tags=[];
foreach($all as $c)foreach(array_filter(array_map('trim',explode(',',(string)rf_meta($c,'tags')))) as $t)$tags[$t]=($tags[$t]??0)+1;
ksort($tags);
$list=array_values(array_filter($all,function($c)use($q,$tag){
    if($tag!=='' && !in_array($tag,array_map('trim',explode(',',(string)rf_meta($c,'tags'))),true))return false;
    if($q==='')return true;
    $qd=preg_replace('/\D/','',$q);
    return str_contains(mb_strtolower(rf_name($c->ID).' '.rf_meta($c,'email')),mb_strtolower($q)) || ($qd!=='' && str_contains((string)rf_meta($c,'phone'),$qd));
}));
?>
<header class="app-head">
    <div><h1 class="h-app">Contacts</h1><p class="sub"><?=count($all)?> <?=count($all)===1?'person':'people'?>. Anyone who messages your number is added here.</p></div>
    <?php if(rf_can('data.export') && rf_limit($org,'csv')):?><a class="btn ghost" href="<?=esc_url(rf_app_url('export',0,['what'=>'contacts']))?>"><?=rft_icon('download',17)?>Export CSV</a><?php endif?>
</header>
<div class="split wide-first">
    <section class="card">
        <form class="filters" method="get" action="<?=esc_url(rf_app_url('contacts'))?>">
            <label class="sr" for="cq">Search contacts</label><input id="cq" type="search" name="q" placeholder="Name, number or email" value="<?=esc_attr($q)?>">
            <?php if($tags):?><label class="sr" for="ctag">Tag</label><select id="ctag" name="tag" data-autosubmit><option value="">All tags</option><?php foreach($tags as $t=>$n):?><option value="<?=esc_attr($t)?>" <?=selected($tag,$t,false)?>><?=esc_html($t.' ('.$n.')')?></option><?php endforeach?></select><?php endif?>
            <button class="btn ghost small" type="submit">Search</button>
        </form>
        <?php if(!$list):?><p class="empty-line"><?=$all?'No contacts match.':'No contacts yet. They appear when customers message you.'?></p><?php else:?>
        <div class="table-scroll"><table class="list">
            <thead><tr><th>Name</th><th>Phone</th><th>Tags</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach($list as $c):?>
            <tr><td><a class="row-link" href="<?=esc_url(rf_app_url('contact',$c->ID))?>"><?=rft_avatar(rf_name($c->ID),28)?><?=esc_html(rf_name($c->ID))?></a></td><td class="nowrap"><?=esc_html(rf_phone_label(rf_meta($c,'phone')))?></td><td><?=esc_html(rf_meta($c,'tags'))?></td>
                <td><?=rf_meta($c,'blocked')?'<span class="chip st-spam">Blocked</span>':(rf_meta($c,'opted_out')?'<span class="chip st-pending">No marketing</span>':'')?></td></tr>
            <?php endforeach?>
            </tbody>
        </table></div>
        <?php endif?>
    </section>
    <?php if(rf_can('contacts.edit')):?>
    <section class="card">
        <h2 class="h-card">Add a contact</h2>
        <form method="post" class="form">
            <?php rft_nonce('contact_save')?><?php rft_error('contact_save')?>
            <label>Name<input name="contact_name" required value="<?=esc_attr(rf_old('contact_name'))?>"></label>
            <label>WhatsApp number<input name="phone" inputmode="tel" required placeholder="+1 512 555 0123" value="<?=esc_attr(rf_old('phone'))?>"></label>
            <label><span>Email <small>Optional</small></span><input type="email" name="contact_email" value="<?=esc_attr(rf_old('contact_email'))?>"></label>
            <label><span>Tags <small>Comma separated</small></span><input name="tags" value="<?=esc_attr(rf_old('tags'))?>"></label>
            <label><span>Notes <small>Only your team sees these</small></span><textarea name="contact_notes" rows="3"><?=esc_textarea(rf_old_text('contact_notes'))?></textarea></label>
            <button class="btn primary" type="submit"><?=rft_icon('user-round-plus',17)?>Add contact</button>
        </form>
    </section>
    <?php endif?>
</div>
