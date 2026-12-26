<?php
get_header();
$up  = frw_ready() ? lce_projects( array( 'count' => 11 ) ) : array();
$top = array_slice( $up, 0, 5 );
$g   = get_post_type_archive_link( 'lce_project' );
?>
<main id="main">
<section class="door" data-door>
	<div class="door__in wrap">
		<div class="door__say"><h1><?php echo frw_magnets( frw_t( 'h1' ) ); // phpcs:ignore -- escaped inside. ?></h1><p><?php echo esc_html( frw_t( 'sub' ) ); ?></p><div><a class="btn" href="<?php echo esc_url( frw_link( 'share' ) ); ?>"><?php esc_html_e( 'Share a project', 'fridgeworthy' ); ?></a> <a class="btn btn--line" href="<?php echo esc_url( $g ? $g : home_url( '/' ) ); ?>"><?php esc_html_e( 'See them all', 'fridgeworthy' ); ?></a></div></div>
		<?php if ( $top ) : ?><ul class="pinned"><?php foreach ( $top as $i => $p ) : ?><li class="pin pin-<?php echo (int) $i; ?>" data-pin><i aria-hidden="true"></i><div class="pin__pic"><?php lce_tpl( 'project-visual', array( 'id' => $p->ID ) ); ?></div><a href="<?php echo esc_url( get_permalink( $p ) ); ?>" draggable="false"><?php echo esc_html( $p->post_title ); ?></a><span><?php echo esc_html( lce_maker( $p->ID ) ); ?></span></li><?php endforeach; ?></ul><p class="door__hint"><?php esc_html_e( 'Drag them about. It’s a fridge.', 'fridgeworthy' ); ?></p><?php endif; ?>
	</div><div class="handle" aria-hidden="true"></div>
</section>

<?php $list = frw_courses( 6 ); if ( $list ) : ?><section class="band"><div class="wrap"><div class="split"><h2><?php echo esc_html( frw_t( 'briefs' ) ); ?></h2><a href="<?php echo esc_url( frw_archive() ); ?>"><?php esc_html_e( 'See every brief', 'fridgeworthy' ); ?></a></div><div class="lce-list"><?php foreach ( $list as $c ) { lce_tpl( 'card', array( 'id' => $c->ID ) ); } ?></div></div></section><?php endif; ?>

<section class="band how"><div class="wrap"><h2><?php echo esc_html( frw_t( 'how' ) ); ?></h2><ol data-in>
	<li><h3><?php esc_html_e( 'Make it', 'fridgeworthy' ); ?></h3><p><?php esc_html_e( 'Take a brief or follow your own idea. Tape is allowed.', 'fridgeworthy' ); ?></p></li>
	<li><h3><?php esc_html_e( 'Say what went wrong', 'fridgeworthy' ); ?></h3><p><?php esc_html_e( 'That’s the part other students find most useful.', 'fridgeworthy' ); ?></p></li>
	<li><h3><?php esc_html_e( 'Send it in', 'fridgeworthy' ); ?></h3><p><?php esc_html_e( 'A person checks it before anyone else can see it.', 'fridgeworthy' ); ?></p></li>
	<li><h3><?php esc_html_e( 'Up it goes', 'fridgeworthy' ); ?></h3><p><?php esc_html_e( 'Collect cheers, answer questions, start the next one.', 'fridgeworthy' ); ?></p></li>
</ol></div></section>

<?php $rest = array_slice( $up, 5, 6 ); if ( $rest ) : ?><section class="band"><div class="wrap"><h2><?php echo esc_html( frw_t( 'new' ) ); ?></h2><div class="lce-projects"><?php foreach ( $rest as $p ) { lce_tpl( 'project-card', array( 'id' => $p->ID ) ); } ?></div></div></section><?php endif; ?>

<section class="band safe"><div class="wrap"><h2><?php echo esc_html( frw_t( 'safe' ) ); ?></h2><p><?php echo esc_html( frw_t( 'safe_sub' ) ); ?></p><a class="btn" href="<?php echo esc_url( frw_link( 'studio' ) ); ?>"><?php esc_html_e( 'Set a brief for your class', 'fridgeworthy' ); ?></a></div></section>

<section class="band"><div class="wrap"><h2><?php echo esc_html( frw_t( 'vs' ) ); ?></h2><div class="lce-scroll"><table class="cmp"><thead><tr><td></td><th scope="col"><?php bloginfo( 'name' ); ?></th><th scope="col"><?php esc_html_e( 'Portfolio site', 'fridgeworthy' ); ?></th><th scope="col"><?php esc_html_e( 'Social media', 'fridgeworthy' ); ?></th></tr></thead><tbody><?php foreach ( array(
	array( __( 'Who sees it', 'fridgeworthy' ), __( 'Other students and teachers', 'fridgeworthy' ), __( 'People you send the link to', 'fridgeworthy' ), __( 'Anyone, often strangers', 'fridgeworthy' ) ),
	array( __( 'Unfinished work', 'fridgeworthy' ), __( 'Welcome', 'fridgeworthy' ), __( 'Usually left out', 'fridgeworthy' ), __( 'Risky', 'fridgeworthy' ) ),
	array( __( 'Checked first', 'fridgeworthy' ), __( 'Yes, by a person', 'fridgeworthy' ), __( 'By you', 'fridgeworthy' ), __( 'Rarely', 'fridgeworthy' ) ),
	array( __( 'Best for', 'fridgeworthy' ), __( 'Trying things and getting ideas', 'fridgeworthy' ), __( 'Applying for a course or job', 'fridgeworthy' ), __( 'Reaching a wide audience', 'fridgeworthy' ) ),
) as $r ) : ?><tr><th scope="row"><?php echo esc_html( $r[0] ); ?></th><?php foreach ( array_slice( $r, 1 ) as $v ) : ?><td><?php echo esc_html( $v ); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div></div></section>
<?php frw_reviews_html( __( 'About the briefs', 'fridgeworthy' ) ); ?>
<section class="band"><div class="wrap"><h2><?php echo esc_html( frw_t( 'faq' ) ); ?></h2><?php frw_faq_html(); ?></div></section>
<?php frw_guides_html( __( 'Guides', 'fridgeworthy' ) ); ?>
</main>
<?php
get_footer();
