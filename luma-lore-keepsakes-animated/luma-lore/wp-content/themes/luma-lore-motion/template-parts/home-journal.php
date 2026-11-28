<?php
/* Home journal strip: the three latest posts. */
if ( ! defined( 'ABSPATH' ) ) exit;
$luma_posts = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish' ) );
if ( ! $luma_posts ) return;
$luma_blog = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/journal/' );
?>
<section class="section section--soft"><div class="wrap"><div class="section-head"><div><span class="eyebrow">The little things</span><h2 class="section-title">Notes from the keepsake table.</h2></div><a class="text-link" href="<?php echo esc_url( $luma_blog ); ?>">Visit the journal &rarr;</a></div>
<div class="journal-grid">
<?php foreach ( $luma_posts as $p ) : $cat = get_the_category( $p->ID ); ?>
	<article class="journal-card"><a class="journal-image" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo has_post_thumbnail( $p ) ? get_the_post_thumbnail( $p, 'medium_large', array( 'alt' => '' ) ) : ''; ?></a><div class="journal-copy"><span class="eyebrow"><?php echo esc_html( $cat ? $cat[0]->name : get_the_date( '', $p ) ); ?></span><h3><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3></div></article>
<?php endforeach; ?>
</div></div></section>
