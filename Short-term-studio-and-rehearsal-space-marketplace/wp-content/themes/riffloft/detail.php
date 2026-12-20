<?php
defined('ABSPATH') || exit;
$space=get_queried_object();
$id=$space->ID;
$data=rl_data($id);
$owner=(int)$space->post_author;
[$avg,$count]=rl_score($id);
$busy=[];
foreach(rl_threads(0,$id) as $thread){
    $r=rl_reservation($thread->ID);
    if(($r['state']??'')==='Confirmed') $busy[]=[$r['date'],$r['hour'],$r['hour']+$r['duration']];
}
$today=wp_date('Y-m-d');
$date=rl_day(rl_field('day')) && rl_field('day')>=$today?rl_field('day'):current_datetime()->modify('+1 day')->format('Y-m-d');
?>
<section class="wrap inner">
    <a class="back" href="<?= esc_url(rl_url()) ?>#spaces"><?= riff_icon('left',16) ?> Explore spaces</a>
    <div class="row"><h1><?= esc_html($space->post_title) ?></h1><?php riff_save($id); ?></div>
    <div class="summary">
        <a href="#reviews"><?= riff_icon('star',16) ?> <?= $avg?"$avg ($count ratings)":'New' ?></a>
        <span><?= riff_icon('pin',17) ?> <?= esc_html($data['area'].', '.$data['city']) ?></span>
        <span><?= riff_icon($data['type'],17) ?> <?= esc_html($data['type']) ?></span>
        <span><?= riff_icon('users',18) ?> Up to <?= intval($data['guests']) ?> guests</span>
    </div>
    <div class="split">
        <div class="story">
            <img class="cover" src="<?= esc_url(rl_image($id)) ?>" alt="<?= esc_attr($space->post_title) ?>">
            <div class="row">
                <a class="by" href="<?= esc_url(rl_url(['view'=>'host','provider'=>$owner])) ?>"><span class="eyebrow">Hosted by</span><h3><?= esc_html(riff_host_name($owner)) ?> <?= riff_icon('right',16) ?></h3></a>
                <?php if($owner!==$user):
                    if($user): ?><button class="btn outline" data-open="enquiry">Message host</button>
                    <?php else: riff_auth_button('Message host','login','btn outline'); endif;
                endif; ?>
            </div>
            <h2>About this space</h2>
            <p><?= nl2br(esc_html(wp_strip_all_tags($space->post_content))) ?></p>
            <p><b>Daily hours</b> &nbsp; <?= riff_time($data['open']).' – '.riff_time($data['close']) ?> (<?= esc_html(wp_timezone_string()) ?>)</p>
            <h2>Equipment & amenities</h2>
            <p><?= esc_html($data['gear']) ?></p>
            <div class="checks"><?php foreach($data['features'] as $thing): ?><span><?= riff_icon('check',17) ?> <?= esc_html($thing) ?></span><?php endforeach; ?></div>
            <h2 id="reviews">Reviews</h2>
            <?php if($avg): ?><p><?= riff_icon('star',17) ?> <b><?= $avg ?></b> from <?= $count ?> ratings<?= !empty($data['samples'])?' · Includes sample ratings':'' ?></p>
            <?php else: ?><p>No reviews yet. Guests can review a space after their session.</p><?php endif; ?>
            <?php foreach(get_comments(['post_id'=>$id,'status'=>'approve','type'=>'comment']) as $c):
                $stars=intval(get_comment_meta($c->comment_ID,'stars',true));
                if(!$stars) continue; ?>
                <div class="review"><b><?= esc_html($c->comment_author) ?></b> &nbsp; <?= str_repeat('★',$stars) ?>
                <?= get_comment_meta($c->comment_ID,'_sample',true)?'<small> · Sample review</small>':'' ?>
                <p><?= esc_html($c->comment_content) ?></p></div>
            <?php endforeach; ?>
        </div>
        <aside class="box book">
            <div class="rate"><b>$<?= (int)$data['rate'] ?></b> / hour</div>
            <?php if($user===$owner): ?>
                <a class="btn" href="<?= esc_url(rl_url(['view'=>'list','space'=>$id])) ?>">Edit your listing</a>
            <?php else: ?>
            <form method="post" action="<?= esc_url(admin_url('admin-post.php')) ?>" id="booking" class="stack" data-close-hour="<?= (int)$data['close'] ?>" data-today="<?= $today ?>" data-now="<?= wp_date('G') ?>" data-rate="<?= (int)$data['rate'] ?>" data-busy="<?= esc_attr(wp_json_encode($busy)) ?>">
                <?php riff_fields('book',['space'=>$id]); ?>
                <label>Session date<input name="day" type="date" value="<?= esc_attr($date) ?>" min="<?= $today ?>" required></label>
                <div class="pair">
                    <label>Start time<select name="hour" required><?php for($h=$data['open'];$h<$data['close'];$h++): ?><option value="<?= $h ?>"><?= riff_time($h) ?></option><?php endfor; ?></select></label>
                    <label>Duration<select name="duration"><?php for($n=1;$n<=min(12,$data['close']-$data['open']);$n++): ?><option value="<?= $n ?>"><?= $n ?> hour<?= $n>1?'s':'' ?></option><?php endfor; ?></select></label>
                </div>
                <p class="alert" hidden id="noTimes">No times available. Try a shorter session or another date.</p>
                <label>Guests<input type="number" min="1" max="<?= (int)$data['guests'] ?>" value="1" name="guests" required></label>
                <label>Note to host (optional)<textarea rows="2" name="message" maxlength="1500" placeholder="What are you working on?"></textarea></label>
                <div class="row"><strong>Session total</strong><b id="quote">$<?= (int)$data['rate'] ?></b></div>
                <?php if($user): ?><button class="btn submit">Request to book</button>
                <?php else: riff_auth_button('Request to book','signup','btn submit'); endif; ?>
                <small>Your host confirms the time. Arrange payment directly with them. All times are in <?= esc_html(wp_timezone_string()) ?>.</small>
            </form>
            <?php endif; ?>
        </aside>
    </div>
</section>
<?php if($user && $owner!==$user): ?>
<dialog id="enquiry" aria-labelledby="askTitle">
    <button data-close class="x" aria-label="Close"><?= riff_icon('close') ?></button>
    <h2 id="askTitle">Message host</h2>
    <?php riff_post('ask',['space'=>$id]); ?>
    <label>Ask about <?= esc_html($space->post_title) ?><textarea name="message" required rows="5" maxlength="1500"></textarea></label>
    <button class="btn">Send message</button></form>
</dialog>
<?php endif; ?>