<?php
defined('ABSPATH') || exit;
$spaces=rl_spaces();
$day=rl_field('day');
$where=rl_field('where');
$type=in_array(rl_field('type'),RL_TYPES,true)?rl_field('type'):'';
$features=array_intersect(RL_FEATURES,(array)($_GET['features']??[]));
$capacity=absint(rl_field('capacity'));
$max=absint(rl_field('max'));
$sort=rl_field('order_by');
$filters=count($features)+!!$capacity+!!$max+!!$sort;
$query=array_filter(compact('day','where','type','features','capacity','max')+['order_by'=>$sort]);
$filtered=$query || isset($_GET['browse']);
$saved=$view==='saved';
$host=$view==='host'?absint(rl_field('provider')):0;
$price=$view==='pricing';
$discover=!$saved && !$host && !$price;
$places=[];
foreach($spaces as $p){
    $d=rl_data($p->ID);
    $places[]=$d['city'];
    $places[]=$d['area'];
}
if($discover):
    $featured=[];
    foreach([13,19,0] as $img) foreach($spaces as $p) if(rl_data($p->ID)['image']===(int)$img) $featured[]=$p;
    if(!$featured) $featured=array_slice($spaces,0,3);
?>
<section class="hero">
    <?php if(!$featured): ?><img class="scene on" src="<?= esc_url(plugins_url('images/13.jpg',WP_PLUGIN_DIR.'/riffloft-market/riffloft-market.php')) ?>" alt=""><?php endif; ?>
    <?php foreach($featured as $i=>$p): ?>
        <img class="scene <?= !$i?'on':'' ?>" src="<?= esc_url(rl_image($p->ID)) ?>" alt="" fetchpriority="<?= $i?'low':'high' ?>">
    <?php endforeach; ?>
    <div class="wrap hero-inner">
        <h1>Find your <em>space.</em></h1>
        <p>Book studios and rehearsal spaces by the hour.</p>
        <form id="finder" action="<?= esc_url(rl_url()) ?>#spaces" class="finder" autocomplete="off">
            <input type="hidden" name="browse" value="1">
            <div class="field location"><?= riff_icon('pin',23) ?>
                <label>Location<input id="where" name="where" value="<?= esc_attr($where) ?>" placeholder="City or neighborhood"></label>
                <div id="places" hidden>
                    <button type="button" data-place="">All locations</button>
                    <?php foreach(array_unique($places) as $place): ?>
                    <button type="button" data-place="<?= esc_attr($place) ?>"><?= riff_icon('pin',16).esc_html($place) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="field"><?= riff_icon('layers',23) ?>
                <label>Space type<select name="type"><option value="">All spaces</option>
                    <?php foreach(RL_TYPES as $t): ?><option <?= selected($type,$t,false) ?>><?= $t ?></option><?php endforeach; ?>
                </select></label>
            </div>
            <div class="field date"><?= riff_icon('calendar',22) ?>
                <label>Date<span id="dateText">Any date</span><input aria-label="Session date" type="date" name="day" min="<?= esc_attr(wp_date('Y-m-d')) ?>" value="<?= esc_attr($day) ?>"></label>
            </div>
            <button class="btn search"><?= riff_icon('search',21) ?> Search</button>
        </form>
        <?php if($featured): ?>
        <div class="slidenav">
            <?php foreach($featured as $i=>$p): ?>
                <a class="credit" <?= $i?'hidden':'' ?> href="<?= esc_url(get_permalink($p)) ?>"><?= riff_icon('pin',16) ?> <?= esc_html($p->post_title.', '.rl_data($p->ID)['city']) ?></a>
            <?php endforeach; ?>
            <?php if(count($featured)>1): ?><button aria-label="Previous featured studio" data-move="-1"><?= riff_icon('left') ?></button><button aria-label="Next featured studio" data-move="1"><?= riff_icon('right') ?></button><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
<section class="wrap catalogue" id="spaces">
<?php if($discover): ?>
    <div class="tools">
        <div class="types">
            <?php foreach(array_merge([''],RL_TYPES) as $t):
                $link=rl_url(array_filter(['type'=>$t]+$query)); ?>
                <a class="chip <?= $t===$type?'selected':'' ?>" href="<?= esc_url($link) ?>#spaces"><?= riff_icon($t?:'grid',19) ?><?= $t?:'All spaces' ?></a>
            <?php endforeach; ?>
        </div>
        <button class="chip filter" aria-label="Filters" data-open="filters"><?= riff_icon('filter',19) ?> Filters <?= $filters?'('.$filters.')':'' ?></button>
    </div>
    <dialog id="filters" aria-labelledby="filterTitle">
        <button data-close aria-label="Close" class="x"><?= riff_icon('close') ?></button>
        <h2 id="filterTitle">Filters</h2>
        <div class="stack">
            <div class="pair">
                <label>Max price per hour ($)<input form="finder" type="number" name="max" min="1" placeholder="Any price" value="<?= $max?:'' ?>"></label>
                <label>Group size<input form="finder" type="number" min="1" name="capacity" placeholder="Any size" value="<?= $capacity?:'' ?>"></label>
            </div>
            <label>Sort by<select form="finder" name="order_by">
                <?php foreach([''=>'Recommended','low'=>'Price, low to high','high'=>'Price, high to low','stars'=>'Highest rated'] as $val=>$label): ?>
                    <option value="<?= $val ?>" <?= selected($sort,$val,false) ?>><?= esc_html($label) ?></option>
                <?php endforeach; ?>
            </select></label>
            <strong>Amenities</strong><div class="checks">
            <?php foreach(RL_FEATURES as $v): ?><label><input type="checkbox" form="finder" name="features[]" value="<?= esc_attr($v) ?>" <?= checked(in_array($v,$features),true,false) ?>> <?= $v ?></label><?php endforeach; ?>
            </div>
            <div class="row"><a class="link" href="<?= esc_url(rl_url()) ?>#spaces">Clear all</a><button form="finder" class="btn">Show spaces</button></div>
        </div>
    </dialog>
<?php endif;
$results=[];
foreach($spaces as $p){
    $d=rl_data($p->ID);
    if($host && (int)$p->post_author!==$host) continue;
    if($type && $d['type']!==$type) continue;
    if($where && stripos($d['area'].', '.$d['city'].(!empty($d['samples'])?', New York City NYC':'').' '.$p->post_title,$where)===false) continue;
    if(($max && $d['rate']>$max) || $d['guests']<$capacity || array_diff($features,$d['features'])) continue;
    if($day && !rl_available($p->ID,$day)) continue;
    $results[]=$p;
}
if($sort==='stars') usort($results,fn($a,$b)=>rl_score($b->ID)[0]<=>rl_score($a->ID)[0]);
if(in_array($sort,['low','high'])) usort($results,fn($a,$b)=>($sort==='low'?1:-1)*(rl_data($a->ID)['rate']<=>rl_data($b->ID)['rate']));
if($price): ?>
    <h1>Studio pricing & reviews</h1>
    <p>Compare hourly rates for short-term studio and rehearsal space rentals. Select a space to see equipment, reviews and booking times.</p>
    <div class="table"><table><thead><tr><th>Space</th><th>Type</th><th>Area</th><th>Per hour</th><th>Rating</th></tr></thead>
    <tbody><?php foreach($results as $p): $d=rl_data($p->ID); [$avg,$n]=rl_score($p->ID); ?>
    <tr><td><a class="link" href="<?= esc_url(get_permalink($p)) ?>"><?= esc_html($p->post_title) ?></a></td><td><?= esc_html($d['type']) ?></td><td><?= esc_html($d['area']) ?></td><td>$<?= (int)$d['rate'] ?></td><td><?= $avg?"$avg ($n)":'New' ?></td></tr>
    <?php endforeach; ?></tbody></table></div>
<?php else:
if($host && $results): ?>
    <div class="intro"><span class="eyebrow">Studio host</span><h1><?= esc_html(riff_host_name($host)) ?></h1>
    <p><?= esc_html(get_the_author_meta('description',$host)) ?></p></div>
<?php endif;
$title=$saved?'Saved spaces':($host?'Hosted spaces':($filtered?($type?"$type spaces":'All spaces'):'Popular spaces'));
?>
    <div class="row heading">
    <?php if($saved): ?>
        <h1><?= esc_html($title) ?></h1>
    <?php else: ?>
        <h2><?= esc_html($title) ?><?php if($filtered && $discover): ?> <span class="muted">(<?= count($results) ?>)</span><?php endif; ?></h2>
    <?php endif; ?>
    <?php if($discover && $query): ?><a class="link" href="<?= esc_url(rl_url()) ?>#spaces">Clear search</a>
    <?php elseif($discover && !$filtered && count($results)>8): ?><a class="more" href="<?= esc_url(rl_url(['browse'=>1])) ?>#spaces">View all <?= riff_icon('arrow',18) ?></a>
    <?php elseif(!$discover): ?><a class="link" href="<?= esc_url(rl_url()) ?>">Explore spaces</a><?php endif; ?></div>
    <div class="grid <?= $saved?'saved':'' ?>">
        <?php foreach(($discover && !$filtered?array_slice($results,0,8):$results) as $p) riff_card($p); ?>
    </div>
    <?php if(!$results || $saved): ?><div class="empty" <?= $saved?'id="noSaved" hidden':'' ?>>
        <h3><?= $saved?'Save a space for later':'No matching spaces' ?></h3>
        <p><?= $saved?'Select the heart on a space to save it on this device.':'Try another location, date or filter.' ?></p>
        <a class="btn" href="<?= esc_url(rl_url()) ?>">Explore spaces</a>
    </div><?php endif; ?>
    <?php if($discover && !$filtered && count($results)>8): ?><div class="center"><a class="btn outline" href="<?= esc_url(rl_url(['browse'=>1])) ?>#spaces">Show all spaces</a></div><?php endif; ?>
<?php endif; ?>
</section>