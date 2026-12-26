<?php
get_header();
$qs = array( __( 'So, tell me about yourself.', 'warmchair' ), __( 'Why do you want to work here?', 'warmchair' ), __( 'What’s your biggest weakness?', 'warmchair' ), __( 'Tell me about a time you failed.', 'warmchair' ), __( 'Where do you see yourself in five years?', 'warmchair' ), __( 'Why should we choose you?', 'warmchair' ) );
$st = array( 's' => __( 'Situation', 'warmchair' ), 't' => __( 'Task', 'warmchair' ), 'a' => __( 'Action', 'warmchair' ), 'r' => __( 'Result', 'warmchair' ) );
$an = array(
	array( 's', __( 'Last December our café lost two people in the same week, right before the holiday rush.', 'warmchair' ) ),
	array( 't', __( 'I was the most senior person left, so the rota was mine to fix.', 'warmchair' ) ),
	array( 'a', __( 'I rang everyone that evening and asked what they could do, not what they couldn’t. I split the day into shorter shifts, swapped the slowest dishes off the menu for a fortnight, and put myself on the two worst mornings.', 'warmchair' ) ),
	array( 'r', __( 'We opened every day, waiting times stayed under ten minutes, and my manager kept the short shifts for good.', 'warmchair' ) ),
);
?>
<main id="main">
<section class="hot" data-hot data-qs="<?php echo esc_attr( wp_json_encode( $qs, JSON_UNESCAPED_UNICODE ) ); ?>" data-str="<?php echo esc_attr( wp_json_encode( array( 'go' => __( 'Answer it now', 'warmchair' ), 'stop' => __( 'I’m done', 'warmchair' ), 'end' => __( 'That was % seconds. Good answers usually run between one and two minutes.', 'warmchair' ), 'long' => __( 'Two minutes. That’s the point where people stop listening, so finish there.', 'warmchair' ), 'talk' => __( 'Go on, out loud. Nobody’s recording.', 'warmchair' ) ), JSON_UNESCAPED_UNICODE ) ); ?>"><div class="wrap">
	<h1><?php echo esc_html( wmc_t( 'h1' ) ); ?></h1>
	<p class="hot__q" data-q><?php echo esc_html( $qs[0] ); ?></p>
	<div class="hot__do"><button type="button" class="btn" data-go><?php esc_html_e( 'Answer it now', 'warmchair' ); ?></button><button type="button" class="btn btn--line" data-another><?php esc_html_e( 'Ask me something else', 'warmchair' ); ?></button><b data-t hidden></b><p data-say role="status"></p></div>
	<svg class="hot__room" viewBox="0 0 900 190" fill="none" aria-hidden="true"><path d="M0 178h900" stroke="#19161f" stroke-width="6"/><g stroke="#19161f" stroke-width="6" stroke-linejoin="round" stroke-linecap="round"><path d="M96 40h12l10 72h54M118 112l-10 62M172 112l10 62M108 40c-2-18 24-18 22 0l8 72" fill="none"/><path d="M400 96h170M418 96v78M552 96v78"/><path d="M500 96V62h26v34Z" fill="#c4e6f3"/><path d="M440 94h40l-6-8h-40Z" fill="#fff"/><path d="M702 104V48a30 30 0 0 1 30-30h36a30 30 0 0 1 30 30v56" fill="#fff"/><path d="M676 100a16 16 0 0 1 32 0v26h84v-26a16 16 0 0 1 32 0v58H676Z" fill="#fff"/><path d="M696 160v14M804 160v14"/></g></svg>
</div></section>

<?php $list = wmc_courses( 6 ); if ( $list ) : ?><section class="band"><div class="wrap"><div class="split"><h2><?php echo esc_html( wmc_t( 'sets' ) ); ?></h2><a href="<?php echo esc_url( wmc_archive() ); ?>"><?php esc_html_e( 'See every question set', 'warmchair' ); ?></a></div><div class="lce-list"><?php foreach ( $list as $c ) { lce_tpl( 'card', array( 'id' => $c->ID ) ); } ?></div></div></section><?php endif; ?>

<section class="band star"><div class="wrap"><div><h2><?php echo esc_html( wmc_t( 'star' ) ); ?></h2><p class="band-lead"><?php echo esc_html( wmc_t( 'star_sub' ) ); ?></p></div>
	<div data-star><div class="star__k" role="group" aria-label="<?php esc_attr_e( 'Parts of the answer', 'warmchair' ); ?>"><?php foreach ( $st as $k => $l ) : ?><button type="button" class="p-<?php echo esc_attr( $k ); ?>" data-part="<?php echo esc_attr( $k ); ?>" aria-pressed="false"><?php echo esc_html( $l ); ?></button><?php endforeach; ?></div><p class="star__q"><?php esc_html_e( 'Tell me about a time you solved a problem under pressure.', 'warmchair' ); ?></p><p class="star__a"><?php foreach ( $an as $x ) : ?><span class="p-<?php echo esc_attr( $x[0] ); ?>" data-is="<?php echo esc_attr( $x[0] ); ?>"><span class="screen-reader-text"><?php echo esc_html( $st[ $x[0] ] ); ?>: </span><?php echo esc_html( $x[1] ); ?></span> <?php endforeach; ?></p></div>
</div></section>

<section class="band room"><div class="wrap"><h2><?php echo esc_html( wmc_t( 'room' ) ); ?></h2><ol data-in>
	<li style="--w:7%"><b>0:00</b><h3><?php esc_html_e( 'Think', 'warmchair' ); ?></h3><p><?php esc_html_e( 'Eight seconds. It feels longer than it is, and that’s the lesson.', 'warmchair' ); ?></p></li>
	<li style="--w:100%"><b>0:08</b><h3><?php esc_html_e( 'Talk', 'warmchair' ); ?></h3><p><?php esc_html_e( 'Up to two minutes, out loud, with the clock where you can see it.', 'warmchair' ); ?></p></li>
	<li style="--w:46%"><b>2:08</b><h3><?php esc_html_e( 'Listen', 'warmchair' ); ?></h3><p><?php esc_html_e( 'Play it back. You’ll hear the filler words before anyone has to tell you.', 'warmchair' ); ?></p></li>
	<li style="--w:28%"><b>3:30</b><h3><?php esc_html_e( 'Mark', 'warmchair' ); ?></h3><p><?php esc_html_e( 'Tick what you covered. Your score shows what to fix next time.', 'warmchair' ); ?></p></li>
</ol><a class="btn" href="<?php echo esc_url( wmc_link( 'simulator' ) ); ?>"><?php esc_html_e( 'Go to the practice room', 'warmchair' ); ?></a></div></section>

<?php $co = wmc_providers( 3 ); if ( $co ) : ?><section class="band"><div class="wrap"><h2><?php echo esc_html( wmc_t( 'who' ) ); ?></h2><div class="lce-plist"><?php foreach ( $co as $p ) { lce_tpl( 'provider-card', array( 'id' => $p->ID ) ); } ?></div></div></section><?php endif; ?>

<section class="band water"><div class="wrap"><h2><?php echo esc_html( wmc_t( 'vs' ) ); ?></h2><div class="lce-scroll"><table class="cmp"><thead><tr><td></td><th scope="col"><?php esc_html_e( 'Practice room', 'warmchair' ); ?></th><th scope="col"><?php esc_html_e( 'Mock with a person', 'warmchair' ); ?></th><th scope="col"><?php esc_html_e( 'Friend at the kitchen table', 'warmchair' ); ?></th></tr></thead><tbody><?php foreach ( array(
	array( __( 'When', 'warmchair' ), __( 'Any time, as often as you like', 'warmchair' ), __( 'When you book', 'warmchair' ), __( 'When they’re free', 'warmchair' ) ),
	array( __( 'Nerves', 'warmchair' ), __( 'A ticking clock', 'warmchair' ), __( 'Close to the real thing', 'warmchair' ), __( 'You’ll both laugh', 'warmchair' ) ),
	array( __( 'Feedback', 'warmchair' ), __( 'Your own ears and a checklist', 'warmchair' ), __( 'Someone who’s hired people', 'warmchair' ), __( 'Kind, sometimes too kind', 'warmchair' ) ),
	array( __( 'Use it for', 'warmchair' ), __( 'Finding the words', 'warmchair' ), __( 'The last week before', 'warmchair' ), __( 'Your first attempt', 'warmchair' ) ),
) as $r ) : ?><tr><th scope="row"><?php echo esc_html( $r[0] ); ?></th><?php foreach ( array_slice( $r, 1 ) as $v ) : ?><td><?php echo esc_html( $v ); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div></div></section>
<?php wmc_reviews_html( __( 'After the interview', 'warmchair' ) ); ?>
<section class="band"><div class="wrap"><h2><?php echo esc_html( wmc_t( 'faq' ) ); ?></h2><?php wmc_faq_html(); ?></div></section>
<?php wmc_guides_html( __( 'Interview advice', 'warmchair' ) ); ?>
</main>
<?php
get_footer();
