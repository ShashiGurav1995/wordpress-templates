<?php defined('ABSPATH') || exit;
$reviews=get_posts(['post_type'=>'pfl_review','post_status'=>'publish','numberposts'=>3]);
?>
<section class="hero">
  <div class="hero-bg" aria-hidden="true"><span class="blob b1"></span><span class="blob b2"></span><span class="grid-lines"></span></div>
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <p class="eyebrow" data-reveal><span class="dot-live"></span>Client portal for creative agencies</p>
      <h1 class="display" data-split>Creative work, reviewed and <em>approved</em> in one place.</h1>
      <p class="lede" data-reveal style="--d:.5s">Share designs, cuts and pages with clients in a portal that wears your brand. They pin feedback on the exact spot, you upload the next version, and every approval is on record.</p>
      <div class="row-btns" data-reveal style="--d:.65s">
        <a class="btn btn-red btn-lg" href="<?php echo esc_url(pfl_url('signup')); ?>" data-magnetic>Start your free trial <?php echo pft_icon('arrow-right'); ?></a>
        <a class="btn btn-ghost btn-lg" href="<?php echo esc_url(pfl_url('demo')); ?>"><?php echo pft_icon('calendar'); ?> Book a demo</a>
      </div>
      <ul class="hero-ticks" data-reveal style="--d:.8s">
        <li><?php echo pft_icon('check'); ?>14 days free, no card</li>
        <li><?php echo pft_icon('check'); ?>Clients never need a paid seat</li>
        <li><?php echo pft_icon('check'); ?>Set up in an afternoon</li>
      </ul>
    </div>

    <div class="hero-stage" data-reveal="scale" style="--d:.3s">
      <div class="mock" data-mock data-phase="0" aria-label="Animated example: a client pins feedback on a coffee bag label, the designer uploads version 2, and the client approves it." role="img">
        <div class="mock-bar"><i></i><i></i><i></i><span>hollowpine.proofloft.app/proofs/bag-labels</span></div>
        <div class="mock-head">
          <div>
            <small>Larkspur Coffee · Spring packaging</small>
            <strong>Bag label</strong>
          </div>
          <span class="mock-ver"><b class="v1">v1</b><b class="v2">v2</b></span>
          <span class="mock-status">
            <span class="chip chip-in_review s0"><i></i>In review</span>
            <span class="chip chip-changes s1"><i></i>Changes requested</span>
            <span class="chip chip-approved s2"><i></i>Approved</span>
          </span>
        </div>
        <div class="mock-body">
          <span class="cursor" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 2l16 9-7 2-3 7z"/></svg><em>Elena</em></span>
          <div class="mock-art">
            <div class="bag">
              <div class="bag-top"></div>
              <div class="label">
                <span class="label-origin">Huila, Colombia</span>
                <span class="label-name">Morning<br>Field</span>
                <span class="label-leaf"></span>
                <span class="label-note">Honey · Red apple · Cocoa</span>
              </div>
            </div>
            <span class="pin p1"><b>1</b></span>
            <span class="stamp">Approved<small>v2 · Elena V.</small></span>
          </div>
          <div class="mock-side">
            <div class="mock-msg m1">
              <span class="avatar sm" style="--h:12">EV</span>
              <p><b>Elena · Client</b><span class="typed" data-typed="Can the roast name be bigger? It needs to read from the shelf."></span></p>
            </div>
            <div class="mock-msg m2">
              <span class="avatar sm" style="--h:210">PR</span>
              <p><b>Priya · Designer</b>Uploaded v2 with a bigger name and the origin on its own line.</p>
            </div>
            <div class="mock-actions">
              <span class="mbtn mbtn-ghost">Request changes</span>
              <span class="mbtn mbtn-go"><?php echo pft_icon('check'); ?> Approve</span>
            </div>
          </div>
        </div>
      </div>
      <div class="toast-float t1"><?php echo pft_icon('bell'); ?><span><b>Elena</b> asked for changes</span></div>
      <div class="toast-float t2"><?php echo pft_icon('upload'); ?><span><b>Priya</b> uploaded v2</span></div>
      <div class="toast-float t3"><?php echo pft_icon('badge-check'); ?><span><b>Approved</b>, recorded 10:42</span></div>
    </div>
  </div>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <?php for($k=0;$k<2;$k++): foreach(['Brand identity','Packaging','Web design','Motion','Video','Campaigns','Editorial','Social','Illustration','Photography'] as $w): ?><span><?php echo esc_html($w); ?></span><b>✳</b><?php endforeach; endfor; ?>
  </div>
</div>

<section class="sec before-after">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="eyebrow">The problem with the inbox</p>
      <h2 class="h2">One page per piece of work, instead of one thread per opinion.</h2>
    </div>
    <div class="ba-grid">
      <div class="ba-card ba-before" data-reveal>
        <p class="ba-label"><?php echo pft_icon('mail'); ?> Before</p>
        <div class="mail-stack">
          <div class="mail" style="--i:0"><b>RE: RE: FW: labels</b><span>"is this the latest one??"</span></div>
          <div class="mail" style="--i:1"><b>final_v7_REALLY-final.pdf</b><span>"Mark says the green is off"</span></div>
          <div class="mail" style="--i:2"><b>Quick thought on the bag</b><span>"top left, near the thing"</span></div>
          <div class="mail" style="--i:3"><b>RE: approved?</b><span>"I thought Jo signed this off"</span></div>
        </div>
      </div>
      <div class="ba-arrow" aria-hidden="true" data-reveal><?php echo pft_icon('arrow-right'); ?></div>
      <div class="ba-card ba-after" data-reveal style="--d:.15s">
        <p class="ba-label"><?php echo pft_icon('sparkles'); ?> With Proofloft</p>
        <ul class="proof-rows">
          <li style="--i:0"><span class="sw" style="--c:#FF4D1F"></span><b>Bag label</b><em>v3</em><?php echo pft_status('in_review'); ?></li>
          <li style="--i:1"><span class="sw" style="--c:#C98A00"></span><b>Menu boards</b><em>v1</em><?php echo pft_status('changes'); ?></li>
          <li style="--i:2"><span class="sw" style="--c:#2D5BFF"></span><b>Homepage</b><em>v2</em><?php echo pft_status('in_review'); ?></li>
          <li style="--i:3"><span class="sw" style="--c:#12805C"></span><b>Shoot call sheet</b><em>v1</em><?php echo pft_status('approved'); ?></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="sec ink how" id="how">
  <div class="wrap how-grid">
    <div class="how-sticky">
      <p class="eyebrow">How it works</p>
      <h2 class="h2">From first upload to signed off, in five clear steps.</h2>
      <p class="muted">The same loop for a logo, a landing page or a ninety-second film. Everyone sees where each piece of work stands.</p>
      <a class="btn btn-red" href="<?php echo esc_url(pfl_url('signup')); ?>" data-magnetic>Try it with a real project</a>
    </div>
    <div class="how-steps" data-steps>
      <svg class="how-line" viewBox="0 0 40 1000" preserveAspectRatio="none" aria-hidden="true"><path d="M20 0 C 36 120, 4 240, 20 360 S 36 600, 20 720 S 4 900, 20 1000" pathLength="1"/></svg>
      <?php $steps=[
        ['building-2','Add the client','Create a client company and a project. Invite their people; they only ever see their own work.'],
        ['upload','Upload a version','Drop in an image, PDF or short video, or paste a link to a site, deck or cut. It\'s version 1.'],
        ['pin','Client pins feedback','They click the exact spot and type. No more "top left, near the thing".'],
        ['history','Upload the next version','Changes come back as version 2, with every comment kept beside the version it was about.'],
        ['stamp','Approved, on record','One click to approve. The name, version and time are recorded and the team is alerted.'],
      ];
      foreach($steps as $i=>[$ic,$t,$d]): ?>
        <div class="how-step" data-step style="--i:<?php echo $i; ?>">
          <span class="how-num"><?php echo pft_icon($ic); ?></span>
          <div><p class="mono">Step <?php echo $i+1; ?></p><h3><?php echo esc_html($t); ?></h3><p><?php echo esc_html($d); ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec features">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="eyebrow">What's inside</p>
      <h2 class="h2">Built around the review loop, not a to-do list.</h2>
    </div>
    <div class="bento">
      <article class="card tilt span-2" data-tilt data-reveal>
        <div class="card-ill ill-pins" aria-hidden="true"><span class="pin" style="--x:22%;--y:30%"><b>1</b></span><span class="pin" style="--x:64%;--y:58%"><b>2</b></span><span class="pin" style="--x:44%;--y:76%"><b>3</b></span></div>
        <h3><?php echo pft_icon('pin'); ?> Pinned comments</h3>
        <p>Clients click on the image to leave a numbered pin. Hover a comment and its pin lights up.</p>
      </article>
      <article class="card tilt" data-tilt data-reveal style="--d:.08s">
        <div class="card-ill ill-versions" aria-hidden="true"><span>v1</span><span>v2</span><span>v3</span></div>
        <h3><?php echo pft_icon('layers'); ?> Every version kept</h3>
        <p>Flip between versions. Feedback stays attached to the one it was about.</p>
      </article>
      <article class="card tilt" data-tilt data-reveal style="--d:.16s">
        <div class="card-ill ill-roles" aria-hidden="true"><span>Owner</span><span>Manager</span><span>Creative</span><span>Client</span></div>
        <h3><?php echo pft_icon('shield-check'); ?> Role permissions</h3>
        <p>Four roles with clear rights. Clients see their own company's work, nothing else.</p>
      </article>
      <article class="card tilt" data-tilt data-reveal>
        <div class="card-ill ill-bell" aria-hidden="true"><?php echo pft_icon('bell'); ?><b>3</b></div>
        <h3><?php echo pft_icon('zap'); ?> Alerts that chase for you</h3>
        <p>In-app and email alerts when work is ready, when changes come in, and the day before it's due.</p>
      </article>
      <article class="card tilt" data-tilt data-reveal style="--d:.08s">
        <div class="card-ill ill-bars" aria-hidden="true"><i style="--v:.42"></i><i style="--v:.7"></i><i style="--v:.55"></i><i style="--v:.9"></i></div>
        <h3><?php echo pft_icon('layout-dashboard'); ?> A dashboard per role</h3>
        <p>Clients see what's waiting for them. Creatives see what came back. Managers see what's late.</p>
      </article>
      <article class="card tilt" data-tilt data-reveal style="--d:.16s">
        <div class="card-ill ill-swatch" aria-hidden="true"><i style="--c:#FF4D1F"></i><i style="--c:#2D5BFF"></i><i style="--c:#12805C"></i><i style="--c:#9B51E0"></i></div>
        <h3><?php echo pft_icon('palette'); ?> Your colors, your welcome note</h3>
        <p>Set the portal's accent color and a welcome note clients read when they log in.</p>
      </article>
      <article class="card tilt span-2" data-tilt data-reveal>
        <div class="card-ill ill-lock" aria-hidden="true"><?php echo pft_icon('lock'); ?><span>proofloft-private/</span></div>
        <h3><?php echo pft_icon('file-text'); ?> Private files and an approval audit trail</h3>
        <p>Uploads sit in a private folder and are served only to people allowed to see that proof. Export every approval, with version and time, to CSV.</p>
      </article>
    </div>
  </div>
</section>

<section class="sec roles">
  <div class="wrap roles-grid">
    <div data-reveal>
      <p class="eyebrow">Role-based access</p>
      <h2 class="h2">The right buttons for each person, and nothing more.</h2>
      <p class="muted">Owners run billing. Account managers run the accounts. Creatives make and upload. Clients review and approve. Change anyone's role in two clicks.</p>
    </div>
    <div class="roles-box" data-roles data-reveal style="--d:.1s">
      <div class="roles-tabs" role="tablist" aria-label="Roles">
        <?php $i=0; foreach(PFL_ROLES as $k=>$label): ?>
          <button type="button" role="tab" id="rt-<?php echo esc_attr($k); ?>" aria-controls="rp-<?php echo esc_attr($k); ?>" aria-selected="<?php echo $i===0?'true':'false'; ?>" data-role="<?php echo esc_attr($k); ?>"><?php echo esc_html($label); ?></button>
        <?php $i++; endforeach; ?>
        <span class="roles-ink" aria-hidden="true"></span>
      </div>
      <?php $i=0; foreach(PFL_ROLES as $k=>$label): ?>
        <div class="roles-panel" role="tabpanel" id="rp-<?php echo esc_attr($k); ?>" aria-labelledby="rt-<?php echo esc_attr($k); ?>" <?php if($i)echo 'hidden'; ?>>
          <p class="roles-note"><?php echo esc_html(PFL_ROLE_NOTES[$k]); ?></p>
          <ul>
            <?php $j=0; foreach(['see_all_work','edit_proofs','review_proofs','comment','manage_clients','manage_team','manage_billing'] as $perm): $on=in_array($k,PFL_PERMS[$perm],true); ?>
              <li class="<?php echo $on?'on':''; ?>" style="--i:<?php echo $j++; ?>"><span class="switch" aria-hidden="true"><i></i></span><?php echo esc_html(PFL_PERM_LABELS[$perm]); ?><span class="sr"><?php echo $on?': allowed':': not allowed'; ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>

<section class="stats">
  <div class="wrap stats-grid">
    <div data-reveal><b data-count="0" data-prefix="$">$0</b><span>for every client login, on every plan</span></div>
    <div data-reveal style="--d:.08s"><b data-count="14">14</b><span>days free before you choose a plan</span></div>
    <div data-reveal style="--d:.16s"><b data-count="4">4</b><span>roles, from owner to client</span></div>
    <div data-reveal style="--d:.24s"><b data-count="1">1</b><span>link per piece of work, every version inside</span></div>
  </div>
</section>

<section class="sec who">
  <div class="wrap">
    <div class="sec-head row-head" data-reveal>
      <div><p class="eyebrow">Who it's for</p><h2 class="h2">Made for studios that ship visual work.</h2></div>
      <a class="link-arrow" href="<?php echo esc_url(pfl_url('for')); ?>">All agency types <?php echo pft_icon('arrow-right'); ?></a>
    </div>
    <div class="who-grid">
      <?php $i=0; foreach(pft_for_topics() as $slug=>$t): ?>
        <a class="who-card" href="<?php echo esc_url(pfl_url('for/'.$slug)); ?>" data-reveal style="--d:<?php echo $i++*0.08; ?>s">
          <span class="who-img"><?php echo pft_photo($t['photo'][0],$t['photo'][1],'data-parallax'); ?></span>
          <span class="who-txt"><b><?php echo esc_html(ucfirst(preg_replace('/^A client portal for /','',$t['h1']))); ?></b><?php echo pft_icon('arrow-up-right'); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if($reviews): ?>
<section class="sec quotes">
  <div class="wrap">
    <div class="sec-head row-head" data-reveal>
      <div><p class="eyebrow">Reviews</p><h2 class="h2">What agencies say after the first month.</h2></div>
      <a class="link-arrow" href="<?php echo esc_url(pfl_url('reviews')); ?>">Read all reviews <?php echo pft_icon('arrow-right'); ?></a>
    </div>
    <div class="quote-grid">
      <?php foreach($reviews as $i=>$rv): ?>
        <figure class="quote" data-reveal style="--d:<?php echo $i*0.1; ?>s">
          <?php echo pft_stars((int)pfl_meta($rv,'rating',5)); ?>
          <blockquote><p><strong><?php echo esc_html($rv->post_title); ?></strong> <?php echo esc_html(wp_trim_words($rv->post_content,32)); ?></p></blockquote>
          <figcaption><?php echo esc_html(pfl_meta($rv,'role').', '.pfl_meta($rv,'agency')); ?><?php if(pfl_is_sample($rv)): ?> <span class="tag">Sample review</span><?php endif; ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="sec plans-teaser">
  <div class="wrap">
    <div class="sec-head center" data-reveal>
      <p class="eyebrow">Pricing</p>
      <h2 class="h2">Pay for your team. Clients are on us.</h2>
    </div>
    <div class="mini-plans">
      <?php $i=0; foreach(PFL_PLANS as $k=>$p): ?>
        <a class="mini-plan<?php echo $k==='studio'?' hot':''; ?>" href="<?php echo esc_url(pfl_url('pricing')); ?>" data-reveal style="--d:<?php echo $i++*0.08; ?>s">
          <span class="mono"><?php echo esc_html($p['label']); ?></span>
          <b><?php echo esc_html(pfl_money($p['month'])); ?><small>/month</small></b>
          <span><?php echo esc_html($p['seats']); ?> seats · <?php echo $p['clients']?esc_html($p['clients']).' clients':'unlimited clients'; ?></span>
        </a>
      <?php endforeach; ?>
    </div>
    <p class="center"><a class="link-arrow" href="<?php echo esc_url(pfl_url('pricing')); ?>">Compare plans in detail <?php echo pft_icon('arrow-right'); ?></a></p>
  </div>
</section>

<section class="sec faq-sec">
  <div class="wrap faq-grid">
    <div data-reveal><p class="eyebrow">Questions</p><h2 class="h2">Short answers.</h2><p class="muted">Anything else? <a href="<?php echo esc_url(pfl_url('demo')); ?>">Book 20 minutes</a> and ask us.</p></div>
    <div class="faq" data-reveal style="--d:.1s">
      <?php foreach(array_merge([['What is a client portal for creative agencies?','A private website where your clients log in to see the work you\'re making for them, give feedback and approve it. Proofloft keeps every version, comment and approval for each piece of work on one page.']],pft_pricing_faq()) as $q): ?>
        <details><summary><?php echo esc_html($q[0]); ?><?php echo pft_icon('plus'); ?></summary><p><?php echo esc_html($q[1]); ?></p></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
