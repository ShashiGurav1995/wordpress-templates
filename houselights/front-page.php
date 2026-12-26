<?php
get_header();
$cast = array_slice( array_reverse( hsl_providers( 5 ) ), 0, 5 );
$live = hsl_ready() ? lce_all_live( 3 ) : array();
$list = hsl_courses( 6 );
?>
<main id="main">
<section class="house" data-house>
	<div class="house__say wrap"><h1><?php echo esc_html( hsl_t( 'h1' ) ); ?></h1><p><?php echo esc_html( hsl_t( 'sub' ) ); ?></p><a class="btn" href="<?php echo esc_url( hsl_archive() ); ?>"><?php esc_html_e( 'Choose a class', 'houselights' ); ?></a></div>
	<?php if ( $cast ) : ?><ul class="cast" data-cast><?php foreach ( $cast as $p ) : ?><li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo hsl_figure( lce_term( $p->ID, 'subject', 'slug' ) ); // phpcs:ignore ?><strong><?php echo esc_html( $p->post_title ); ?></strong><span><?php echo esc_html( lce_meta( $p->ID, 'known', lce_meta( $p->ID, 'tagline' ) ) ); ?></span></a></li><?php endforeach; ?></ul><div class="beam" aria-hidden="true"></div><?php endif; ?>
	<div class="curtain curtain--l" aria-hidden="true"></div><div class="curtain curtain--r" aria-hidden="true"></div>
</section>

<?php if ( $live ) : ?><section class="band stubs"><div class="wrap"><div class="stubs__h"><h2><?php echo esc_html( hsl_t( 'live' ) ); ?></h2><?php lce_tpl( 'countdown', array( 'ts' => $live[0]['ts'] ) ); ?></div>
	<ul><?php foreach ( $live as $s ) : ?><li><a href="<?php echo esc_url( get_permalink( $s['course'] ) ); ?>#live"><span class="stub__d"><b><?php echo esc_html( lce_date( $s['ts'], 'j' ) ); ?></b><?php echo esc_html( lce_date( $s['ts'], 'M' ) ); ?></span><span class="stub__t"><strong><?php echo esc_html( $s['title'] ); ?></strong><span><?php echo esc_html( get_the_title( $s['course'] ) ); ?></span><span data-ts-full="<?php echo (int) $s['ts']; ?>"><?php echo esc_html( lce_date( $s['ts'], 'l j F, H:i T' ) ); ?></span></span></a></li><?php endforeach; ?></ul></div></section><?php endif; ?>

<?php if ( $list ) : ?><section class="band"><div class="wrap"><div class="split"><h2><?php echo esc_html( hsl_t( 'bills' ) ); ?></h2><a href="<?php echo esc_url( hsl_archive() ); ?>"><?php esc_html_e( 'See every class', 'houselights' ); ?></a></div><div class="lce-list"><?php foreach ( $list as $c ) { lce_tpl( 'card', array( 'id' => $c->ID ) ); } ?></div></div></section><?php endif; ?>

<section class="band acts"><div class="wrap"><h2><?php echo esc_html( hsl_t( 'acts' ) ); ?></h2><ol data-in><li><h3><?php esc_html_e( 'Act one: watch', 'houselights' ); ?></h3><p><?php esc_html_e( 'The expert works in front of you and says what they’re thinking, including the bits that go wrong.', 'houselights' ); ?></p></li><li><h3><?php esc_html_e( 'Act two: try', 'houselights' ); ?></h3><p><?php esc_html_e( 'A small job to do with your own hands, and a place to send it for notes.', 'houselights' ); ?></p></li><li><h3><?php esc_html_e( 'Act three: ask', 'houselights' ); ?></h3><p><?php esc_html_e( 'Post a question under any chapter, or bring it to the live session.', 'houselights' ); ?></p></li></ol></div></section>

<section class="band"><div class="wrap"><h2><?php echo esc_html( hsl_t( 'vs' ) ); ?></h2><div class="lce-scroll"><table class="cmp"><thead><tr><td></td><th scope="col"><?php esc_html_e( 'Masterclass', 'houselights' ); ?></th><th scope="col"><?php esc_html_e( 'Course', 'houselights' ); ?></th><th scope="col"><?php esc_html_e( 'Private coach', 'houselights' ); ?></th></tr></thead><tbody><?php foreach ( array(
	array( __( 'You get', 'houselights' ), __( 'One expert’s way of working', 'houselights' ), __( 'A subject, start to finish', 'houselights' ), __( 'Advice on your own work', 'houselights' ) ),
	array( __( 'Best when', 'houselights' ), __( 'You know the basics and want better judgement', 'houselights' ), __( 'You’re starting out', 'houselights' ), __( 'You’re stuck on something specific', 'houselights' ) ),
	array( __( 'Time', 'houselights' ), __( 'An evening or two', 'houselights' ), __( 'Weeks', 'houselights' ), __( 'An hour at a time', 'houselights' ) ),
	array( __( 'Cost', 'houselights' ), __( 'Low, once', 'houselights' ), __( 'Varies', 'houselights' ), __( 'Highest per hour', 'houselights' ) ),
) as $r ) : ?><tr><th scope="row"><?php echo esc_html( $r[0] ); ?></th><?php foreach ( array_slice( $r, 1 ) as $v ) : ?><td><?php echo esc_html( $v ); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div></div></section>

<?php $plans = hsl_ready() ? lce_plans() : array(); if ( $plans ) : ?><section class="band season"><div class="wrap"><h2><?php echo esc_html( hsl_t( 'pass' ) ); ?></h2><ul><?php foreach ( $plans as $k => $p ) : ?><li><a href="<?php echo esc_url( add_query_arg( 'item', 'pass-' . $k, hsl_link( 'checkout' ) ) ); ?>"><span><?php echo esc_html( $p['name'] ); ?></span><b><?php echo esc_html( lce_money( $p['price'] ) ); ?></b><small><?php /* translators: %d: days */ printf( esc_html__( '%d days, paid once', 'houselights' ), (int) $p['days'] ); ?></small></a></li><?php endforeach; ?></ul></div></section><?php endif; ?>
<?php hsl_reviews_html( __( 'From the audience', 'houselights' ) ); ?>
<section class="band"><div class="wrap duo"><div><h2><?php echo esc_html( hsl_t( 'faq' ) ); ?></h2><?php hsl_faq_html(); ?></div><aside><h2><?php echo esc_html( hsl_t( 'teach' ) ); ?></h2><p><?php echo esc_html( hsl_t( 'teach_sub' ) ); ?></p><a class="btn" href="<?php echo esc_url( hsl_link( 'studio' ) ); ?>"><?php esc_html_e( 'Teach a class', 'houselights' ); ?></a></aside></div></section>
<?php hsl_guides_html( __( 'From the journal', 'houselights' ) ); ?>
</main>
<?php
get_footer();
