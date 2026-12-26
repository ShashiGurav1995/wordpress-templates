<?php defined('ABSPATH') || exit;
$reviews=[
['Sarah Mitchell',47,'Google',5,'2m ago','Absolutely loved the experience! The staff was incredibly friendly and the coffee was some of the best I’ve ever had. Will definitely be back!','Thanks so much, Sarah! We’re glad the coffee and our team made your visit special. We’d love to see you again soon.','New'],
['James Wilson',11,'Trustpilot',4,'18m ago','Great service and such a cozy spot. Would love a few more breakfast options.','Thanks for stopping by, James. We’ll share your breakfast suggestions with our kitchen team.','Drafts'],
['Emily Davis',44,'Yelp',5,'32m ago','The pastries were amazing! I can’t wait to bring my friends here.','We’re so glad you loved the pastries, Emily. We look forward to meeting your friends!','Approvals'],
['Daniel Kim',12,'Facebook',3,'1h ago','Loved the cold brew but our order took a while this morning.','Thanks for your patience, Daniel. We’re sorry for the wait and will look into our morning service.','New'],
['Sophia Chen',5,'Google',5,'2h ago','My favorite neighborhood spot for a quick lunch.','Thank you, Sophia. We love being part of your lunch routine!','Replied'],
['Alex Carter',60,'Google',4,'3h ago','Lovely atmosphere and great coffee.','Thanks for the kind words, Alex!','New']
]; ?>
<div class="frame" id="inbox">
<div class="sample">
<aside><?=rv_logo()?>
<?php foreach(['Review inbox'=>'inbox','Drafts'=>'file-pen-line','Approvals'=>'clock-3','Replied'=>'circle-check','Overview'=>'layout-dashboard'] as $tab=>$icon): ?>
<button data-folder="<?=$tab?>" class="<?=$tab==='Review inbox'?'on':''?>"><?=rv_icon($icon)?><?=$tab?><?php if($tab==='Review inbox'):?><b>6</b><?php endif;?></button>
<?php endforeach; ?>
<div class="sources">Platforms</div>
<?php foreach(['Google','Facebook','Yelp','Trustpilot'] as $s):?><button data-source="<?=$s?>"><img width="17" height="17" alt="" src="<?=rv_asset(strtolower($s).'.svg')?>"><?=$s?></button><?php endforeach; ?>
</aside>
<div class="inbox-top"><strong>Review inbox</strong><div class="tools">
<button aria-label="Search reviews" class="find"><?=rv_icon('search',19)?></button>
<button aria-label="Show inbox alerts" class="alerts"><?=rv_icon('bell',19)?></button>
<div class="profile"><img src="<?=rv_asset('32.jpg')?>" width="32" height="32" alt="">Olivia Bennett</div></div></div>
<div class="feed"><div class="filters"><select aria-label="Filter sample reviews"><option>All reviews</option><option>New</option><option>Drafts</option><option>Approvals</option><option>Replied</option></select><input type="search" placeholder="Search reviews" aria-label="Search by name or review" hidden><button aria-label="Filter by rating" title="Filter by rating"><?=rv_icon('sliders-horizontal',17)?></button></div>
<div class="ratings" hidden><?php foreach([0,5,4,3] as $n):?><button data-rating="<?=$n?>"><?=$n?"$n ★":'All'?></button><?php endforeach;?></div>
<div class="rows">
<?php foreach($reviews as $i=>[$name,$pic,$src,$rating,$time,$body,$reply,$state]):?>
<button class="row <?=$i===0?'chosen':''?>" data-record="<?=esc_attr(wp_json_encode($reviews[$i]))?>">
<span class="avatar"><img alt="" src="<?=rv_asset($pic.'.jpg')?>"><img class="badge" alt="<?=$src?>" src="<?=rv_asset(strtolower($src).'.svg')?>"></span>
<span><span class="row-top"><strong><?=$name?></strong><small><?=$time?></small></span><?=rv_stars($rating)?><span class="snippet"><?=$body?></span></span>
</button><?php endforeach; ?>
</div><p class="none" hidden>No matching reviews.</p></div>
<div class="reading">
<button class="mobile-back"><?=rv_icon('arrow-left')?> All reviews</button>
<div class="letter"></div>
<div class="composer"><label for="sample-reply"><?=rv_icon('reply',17)?> Your reply</label>
<textarea id="sample-reply" rows="4" placeholder="Write a reply…"></textarea><div class="bar"><button class="suggest"><?=rv_icon('sparkles',15)?>Use suggestion</button><button class="btn save">Save draft</button></div></div>
<small class="sample-msg" role="status">Interactive preview · Changes stay on this page</small>
</div>
<div class="summary" hidden></div>
</div></div>