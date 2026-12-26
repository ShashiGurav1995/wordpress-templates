<?php
get_header();
$day  = array(
	array( __( 'Ada', 'porchbell' ), 0, __( 'Read aloud, chapter 4', 'porchbell' ), 20 ),
	array( __( 'Both', 'porchbell' ), 2, __( 'Weigh flour for bread', 'porchbell' ), 25 ),
	array( __( 'Ben', 'porchbell' ), 1, __( 'Halves and quarters', 'porchbell' ), 30 ),
	array( __( 'Ada', 'porchbell' ), 0, __( 'Letter to Grandad', 'porchbell' ), 15 ),
	array( __( 'Both', 'porchbell' ), 2, __( 'Birds from the window', 'porchbell' ), 20 ),
);
$ages = array(
	array( '5', __( 'Tear the dough into two, then four. Count the pieces. Which plate has more?', 'porchbell' ), __( 'Counting, sharing, new words', 'porchbell' ) ),
	array( '8', __( 'The recipe makes two loaves. We only want one. Halve every ingredient and write it out.', 'porchbell' ), __( 'Halving, weighing, handwriting', 'porchbell' ) ),
	array( '11', __( 'Put one ball of dough somewhere warm and one somewhere cool. Measure both every ten minutes and draw the graph.', 'porchbell' ), __( 'Fair tests, measuring, graphs', 'porchbell' ) ),
	array( '14', __( 'Work out what our loaf cost, then find the price of three in the shop. What are you paying for?', 'porchbell' ), __( 'Unit costs, percentages, argument', 'porchbell' ) ),
);
?>
<main id="main">
<section class="table" data-day><div class="wrap">
	<div class="table__say"><h1><?php echo esc_html( pbl_t( 'h1' ) ); ?></h1><p><?php echo esc_html( pbl_t( 'sub' ) ); ?></p><p class="table__go"><a class="btn" href="<?php echo esc_url( pbl_link( 'family' ) ); ?>"><?php esc_html_e( 'Plan our week', 'porchbell' ); ?></a> <a class="btn btn--line" href="<?php echo esc_url( pbl_archive() ); ?>"><?php esc_html_e( 'Browse unit studies', 'porchbell' ); ?></a></p></div>
	<div class="table__bell"><button type="button" data-ring aria-describedby="today-h"><span class="screen-reader-text"><?php esc_html_e( 'Ring the bell to finish the next lesson', 'porchbell' ); ?></span>
		<svg viewBox="0 0 200 250" fill="none" aria-hidden="true"><path d="M12 14v70M12 26h92" stroke="#1f3a5f" stroke-width="13" stroke-linecap="round"/><path d="M14 74 58 28" stroke="#1f3a5f" stroke-width="8" stroke-linecap="round"/><g class="waves" stroke="#c93f24" stroke-width="6" stroke-linecap="round"><path d="M34 118c-10 14-10 36 0 50M174 118c10 14 10 36 0 50M18 104c-17 24-17 54 0 78M190 104c17 24 17 54 0 78"/></g><g class="bell"><path d="M104 28v14" stroke="#1f3a5f" stroke-width="7"/><g class="clap"><path d="M104 60v112" stroke="#1f3a5f" stroke-width="6"/><circle cx="104" cy="180" r="13" fill="#c93f24" stroke="#1f3a5f" stroke-width="6"/><path d="M104 193v38" stroke="#1f3a5f" stroke-width="5"/><path d="M96 226h16l-3 16h-10Z" fill="#c93f24" stroke="#1f3a5f" stroke-width="5" stroke-linejoin="round"/></g><path d="M104 42c-28 0-38 24-38 52 0 34-10 44-22 60v12h120v-12c-12-16-22-26-22-60 0-28-10-52-38-52Z" fill="#f2b92e" stroke="#1f3a5f" stroke-width="7" stroke-linejoin="round"/><path d="M84 66c-6 8-7 20-7 34" stroke="#fff3c4" stroke-width="7" stroke-linecap="round"/><path d="M52 150h104" stroke="#1f3a5f" stroke-width="5"/></g></svg></button><p aria-hidden="true"><?php esc_html_e( 'Go on, ring it', 'porchbell' ); ?></p></div>
	<div class="slate"><h2 id="today-h"><?php echo esc_html( wp_date( 'l' ) ); ?></h2><ol><?php foreach ( $day as $x ) : ?><li><i></i><span><?php echo esc_html( $x[2] ); ?></span><small class="k<?php echo (int) $x[1]; ?>"><?php echo esc_html( $x[0] ); ?></small></li><?php endforeach; ?></ol><p data-say role="status" data-out="<?php esc_attr_e( 'School’s out. Go and play.', 'porchbell' ); ?>" data-left="<?php /* translators: %: number */ esc_attr_e( '% to go', 'porchbell' ); ?>"><?php echo esc_html( sprintf( /* translators: %d: number */ __( '%d to go', 'porchbell' ), count( $day ) ) ); ?></p></div>
</div></section>

<section class="band ages"><div class="wrap">
	<div><h2><?php echo esc_html( pbl_t( 'ages' ) ); ?></h2><p class="band-lead"><?php echo esc_html( pbl_t( 'ages_sub' ) ); ?></p></div>
	<div class="ages__box" data-ages><fieldset><legend class="screen-reader-text"><?php esc_html_e( 'Age', 'porchbell' ); ?></legend><?php foreach ( $ages as $i => $a ) : ?><label><input type="radio" name="age" value="<?php echo (int) $i; ?>" <?php checked( 1, $i ); ?>><span><?php /* translators: %s: age */ printf( esc_html__( 'Age %s', 'porchbell' ), esc_html( $a[0] ) ); ?></span></label><?php endforeach; ?></fieldset><?php foreach ( $ages as $i => $a ) : ?><div data-age="<?php echo (int) $i; ?>"><p><?php echo esc_html( $a[1] ); ?></p><small><?php echo esc_html( $a[2] ); ?></small></div><?php endforeach; ?></div>
</div></section>

<?php $list = pbl_courses( 6 ); if ( $list ) : ?><section class="band cloth"><div class="wrap"><h2><span><?php echo esc_html( pbl_t( 'units' ) ); ?></span></h2><div class="lce-list"><?php foreach ( $list as $c ) { lce_tpl( 'card', array( 'id' => $c->ID ) ); } ?></div><p class="more"><a href="<?php echo esc_url( pbl_archive() ); ?>"><?php esc_html_e( 'See every unit study', 'porchbell' ); ?></a></p></div></section><?php endif; ?>

<section class="band rec"><div class="wrap">
	<div class="rec__book" data-in aria-hidden="true"><table><thead><tr><th><?php esc_html_e( 'Subject', 'porchbell' ); ?></th><th>M</th><th>T</th><th>W</th><th>T</th><th>F</th></tr></thead><tbody><?php $n = 0; foreach ( array( __( 'Reading', 'porchbell' ) => '11111', __( 'Maths', 'porchbell' ) => '10111', __( 'Nature', 'porchbell' ) => '01001', __( 'Writing', 'porchbell' ) => '10101', __( 'Music', 'porchbell' ) => '00110' ) as $s => $m ) : ?><tr><th><?php echo esc_html( $s ); ?></th><?php foreach ( str_split( $m ) as $v ) : ?><td><?php if ( $v ) : ?><svg viewBox="0 0 24 24" style="--i:<?php echo (int) $n++; ?>"><path pathLength="1" d="M3 13l6 7L21 4"/></svg><?php endif; ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div>
	<div><h2><?php echo esc_html( pbl_t( 'rec' ) ); ?></h2><p class="band-lead"><?php echo esc_html( pbl_t( 'rec_sub' ) ); ?></p><a class="btn" href="<?php echo esc_url( pbl_link( 'family' ) ); ?>"><?php esc_html_e( 'Open the planner', 'porchbell' ); ?></a></div>
</div></section>

<section class="band"><div class="wrap"><h2><?php echo esc_html( pbl_t( 'ways' ) ); ?></h2><div class="lce-scroll"><table class="cmp"><thead><tr><td></td><th scope="col"><?php esc_html_e( 'Unit studies', 'porchbell' ); ?></th><th scope="col"><?php esc_html_e( 'Textbooks', 'porchbell' ); ?></th><th scope="col"><?php esc_html_e( 'Charlotte Mason', 'porchbell' ); ?></th><th scope="col"><?php esc_html_e( 'Unschooling', 'porchbell' ); ?></th></tr></thead><tbody><?php foreach ( array(
	array( __( 'The idea', 'porchbell' ), __( 'One topic, every subject', 'porchbell' ), __( 'A set course per subject', 'porchbell' ), __( 'Good books, short lessons, nature', 'porchbell' ), __( 'Follow the child’s interests', 'porchbell' ) ),
	array( __( 'Mixed ages', 'porchbell' ), __( 'Easy: same topic for all', 'porchbell' ), __( 'Harder: a level each', 'porchbell' ), __( 'Easy for reading and nature', 'porchbell' ), __( 'Easy, but separate', 'porchbell' ) ),
	array( __( 'Your preparation', 'porchbell' ), __( 'Some each week', 'porchbell' ), __( 'Little', 'porchbell' ), __( 'Choosing books', 'porchbell' ), __( 'Noticing and gathering', 'porchbell' ) ),
	array( __( 'Showing progress', 'porchbell' ), __( 'Projects and logs', 'porchbell' ), __( 'Tests and chapters', 'porchbell' ), __( 'Narration and notebooks', 'porchbell' ), __( 'Logs and portfolios', 'porchbell' ) ),
) as $r ) : ?><tr><th scope="row"><?php echo esc_html( $r[0] ); ?></th><?php foreach ( array_slice( $r, 1 ) as $v ) : ?><td><?php echo esc_html( $v ); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div><p class="more"><?php esc_html_e( 'Most families mix them.', 'porchbell' ); ?></p></div></section>

<?php $co = pbl_providers( 3 ); if ( $co ) : ?><section class="band skyb"><div class="wrap"><h2><?php echo esc_html( pbl_t( 'help' ) ); ?></h2><div class="lce-plist"><?php foreach ( $co as $p ) { lce_tpl( 'provider-card', array( 'id' => $p->ID ) ); } ?></div></div></section><?php endif; ?>
<?php pbl_reviews_html( __( 'From other families', 'porchbell' ) ); ?>
<section class="band"><div class="wrap"><h2><?php echo esc_html( pbl_t( 'faq' ) ); ?></h2><?php pbl_faq_html(); ?></div></section>
<?php pbl_guides_html( __( 'Guides for home teachers', 'porchbell' ) ); ?>
</main>
<?php
get_footer();
