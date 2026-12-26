<?php
get_header();
$try  = array( array( __( 'What’s the capital of Australia?', 'cardamemo' ), __( 'Canberra', 'cardamemo' ) ), array( __( 'Spanish: la cuchara', 'cardamemo' ), __( 'the spoon', 'cardamemo' ) ), array( __( 'Seven eights?', 'cardamemo' ), '56' ), array( __( 'Which gas do plants take in to make sugar?', 'cardamemo' ), __( 'Carbon dioxide', 'cardamemo' ) ), array( __( 'French: le citron', 'cardamemo' ), __( 'the lemon', 'cardamemo' ) ), array( __( 'Chemical symbol for iron?', 'cardamemo' ), 'Fe' ), array( __( 'How many sides has a hexagon?', 'cardamemo' ), __( 'Six', 'cardamemo' ) ) );
$days = function_exists( 'lce_box_days' ) ? lce_box_days() : array( 1 => 1, 2 => 3, 3 => 7, 4 => 16, 5 => 35 );
$faq  = cdm_faq();
?>
<main id="main">
<section class="table" data-try="<?php echo esc_attr( wp_json_encode( $try, JSON_UNESCAPED_UNICODE ) ); ?>" data-str="<?php echo esc_attr( wp_json_encode( array( 'flip' => __( 'Turn it over', 'cardamemo' ), 'yes' => __( 'Got it', 'cardamemo' ), 'no' => __( 'Missed it', 'cardamemo' ), 'up' => __( 'On to box %.', 'cardamemo' ), 'down' => __( 'Back to box one.', 'cardamemo' ) ), JSON_UNESCAPED_UNICODE ) ); ?>"><div class="wrap">
	<div class="table__say"><h1><?php echo esc_html( cdm_t( 'h1' ) ); ?></h1><p><?php echo esc_html( cdm_t( 'sub' ) ); ?></p><a class="btn" href="<?php echo esc_url( cdm_archive() ); ?>"><?php esc_html_e( 'Choose a deck', 'cardamemo' ); ?></a></div>
	<div class="table__play"><div class="stack"><span aria-hidden="true"></span><span aria-hidden="true"></span><button type="button" class="big" data-card><span data-f><?php echo esc_html( $try[0][0] ); ?></span><span data-b aria-hidden="true"><?php echo esc_html( $try[0][1] ); ?></span></button></div><div class="table__acts" data-acts><button type="button" data-flip><?php esc_html_e( 'Turn it over', 'cardamemo' ); ?></button></div><p class="screen-reader-text" role="status" data-say></p></div>
	<ol class="tins" aria-label="<?php esc_attr_e( 'The five boxes', 'cardamemo' ); ?>"><?php foreach ( $days as $b => $d ) : ?><li data-tin="<?php echo (int) $b; ?>"><b data-n><?php echo (int) array( 1 => 2, 2 => 2, 3 => 1, 4 => 1, 5 => 1 )[ $b ]; ?></b><span><?php /* translators: %d: box number */ printf( esc_html__( 'Box %d', 'cardamemo' ), (int) $b ); ?></span><small><?php echo esc_html( 1 === $d ? __( 'tomorrow', 'cardamemo' ) : sprintf( /* translators: %d: days */ __( '%d days', 'cardamemo' ), $d ) ); ?></small></li><?php endforeach; ?></ol>
</div></section>

<section class="band rule"><div class="wrap"><div><h2><?php echo esc_html( cdm_t( 'box' ) ); ?></h2><p class="band-lead"><?php echo esc_html( cdm_t( 'box_sub' ) ); ?></p></div>
	<div class="days" data-in role="img" aria-label="<?php esc_attr_e( 'One card over two months: seen on day 0, 1, 4, 11, 27 and 62.', 'cardamemo' ); ?>"><?php $hit = array( 0, 1, 4, 11, 27, 62 ); for ( $i = 0; $i < 63; $i++ ) : $k = array_search( $i, $hit, true ); ?><i<?php echo false !== $k ? ' class="on" style="--i:' . (int) $k . '"' : ''; ?>><?php echo false !== $k ? (int) $i : ''; ?></i><?php endfor; ?><p><?php esc_html_e( 'One card, two months, six looks. The numbers are days.', 'cardamemo' ); ?></p></div>
</div></section>

<?php $list = cdm_courses( 6 ); if ( $list ) : ?><section class="band"><div class="wrap"><div class="split"><h2><?php echo esc_html( cdm_t( 'decks' ) ); ?></h2><a href="<?php echo esc_url( cdm_archive() ); ?>"><?php esc_html_e( 'See every deck', 'cardamemo' ); ?></a></div><div class="lce-list"><?php foreach ( $list as $c ) { lce_tpl( 'card', array( 'id' => $c->ID ) ); } ?></div></div></section><?php endif; ?>

<section class="band own"><div class="wrap"><div><h2><?php echo esc_html( cdm_t( 'own' ) ); ?></h2><p class="band-lead"><?php echo esc_html( cdm_t( 'own_sub' ) ); ?></p><label for="own-t"><?php esc_html_e( 'Your cards', 'cardamemo' ); ?></label><textarea id="own-t" rows="4" data-own>photosynthesis | plants make sugar from light
osmosis | water moves through a membrane
mitosis | one cell becomes two</textarea><a class="btn" href="<?php echo esc_url( cdm_link( 'decks' ) ); ?>"><?php esc_html_e( 'Make a deck', 'cardamemo' ); ?></a></div><ul data-dealt aria-hidden="true"></ul></div></section>

<section class="band load"><div class="wrap"><div><h2><?php echo esc_html( cdm_t( 'load' ) ); ?></h2><p class="band-lead"><?php esc_html_e( 'Move the slider to see what a deck costs you in minutes a day.', 'cardamemo' ); ?></p></div>
	<form data-load data-locale="<?php echo esc_attr( str_replace( '_', '-', get_locale() ) ); ?>"><label for="ld"><?php esc_html_e( 'New cards a day', 'cardamemo' ); ?> <output data-new>10</output></label><input id="ld" type="range" min="5" max="40" step="5" value="10"><dl aria-live="polite"><div><dt><?php esc_html_e( 'Minutes a day, once it settles', 'cardamemo' ); ?></dt><dd data-min></dd></div><div><dt><?php esc_html_e( 'Cards met in three months', 'cardamemo' ); ?></dt><dd data-all></dd></div></dl><p><?php esc_html_e( 'A rough guide: about eight seconds a card, with a few misses.', 'cardamemo' ); ?></p></form></div></section>

<section class="band"><div class="wrap"><h2><?php echo esc_html( cdm_t( 'vs' ) ); ?></h2><div class="lce-scroll"><table class="cmp"><thead><tr><td></td><th scope="col"><?php esc_html_e( 'Five boxes', 'cardamemo' ); ?></th><th scope="col"><?php esc_html_e( 'The night before', 'cardamemo' ); ?></th><th scope="col"><?php esc_html_e( 'Reading notes again', 'cardamemo' ); ?></th></tr></thead><tbody><?php foreach ( array(
	array( __( 'Time each day', 'cardamemo' ), __( 'Ten minutes or so', 'cardamemo' ), __( 'All of it, once', 'cardamemo' ), __( 'As long as you can stand', 'cardamemo' ) ),
	array( __( 'Next week you’ll remember', 'cardamemo' ), __( 'Most of it', 'cardamemo' ), __( 'Much less', 'cardamemo' ), __( 'The headings', 'cardamemo' ) ),
	array( __( 'Tells you what you don’t know', 'cardamemo' ), __( 'Every session', 'cardamemo' ), __( 'In the exam', 'cardamemo' ), __( 'No, it all looks familiar', 'cardamemo' ) ),
	array( __( 'Good for', 'cardamemo' ), __( 'Words, dates, formulas, facts', 'cardamemo' ), __( 'Emergencies', 'cardamemo' ), __( 'Seeing the big picture', 'cardamemo' ) ),
) as $r ) : ?><tr><th scope="row"><?php echo esc_html( $r[0] ); ?></th><?php foreach ( array_slice( $r, 1 ) as $v ) : ?><td><?php echo esc_html( $v ); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div></div></section>
<?php $co = cdm_providers( 3 ); if ( $co ) : ?><section class="band pale"><div class="wrap"><h2><?php esc_html_e( 'Meet the deck makers', 'cardamemo' ); ?></h2><div class="lce-plist"><?php foreach ( $co as $p ) { lce_tpl( 'provider-card', array( 'id' => $p->ID ) ); } ?></div></div></section><?php endif; ?>
<?php cdm_reviews_html( __( 'From people with full boxes', 'cardamemo' ) ); ?>
<section class="band"><div class="wrap"><h2><?php echo esc_html( cdm_t( 'faq' ) ); ?></h2><?php cdm_faq_html(); ?></div></section>
<?php cdm_guides_html( __( 'Guides', 'cardamemo' ) ); ?>
</main>
<?php
get_footer();
