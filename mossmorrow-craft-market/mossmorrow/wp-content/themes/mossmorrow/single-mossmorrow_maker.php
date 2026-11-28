<?php
/**
 * A maker's page: story, studio facts, their workshops and their pieces.
 */
get_header();
while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$crafts   = function_exists( 'mossmorrow_crafts' ) ? mossmorrow_crafts() : array();
	$craft    = get_post_meta( $id, '_mm_craft', true );
	$location = get_post_meta( $id, '_mm_location', true );
	$since    = get_post_meta( $id, '_mm_since', true );
	$products = function_exists( 'mossmorrow_maker_products' ) ? mossmorrow_maker_products( $id, 8 ) : array();
	$sessions = array();
	if ( function_exists( 'mossmorrow_upcoming_workshops' ) ) {
		foreach ( mossmorrow_upcoming_workshops( 40 ) as $s ) {
			if ( (int) $s->maker_id === $id && count( $sessions ) < 3 ) {
				$sessions[] = $s;
			}
		}
	}
	?>
	<section class="maker-hero">
		<div class="wrap maker-hero-in">
			<div>
				<a class="crumb-back" href="<?php echo esc_url( mossmorrow_url( 'makers' ) ); ?>">← All makers</a>
				<span class="tag"><?php echo esc_html( $crafts[ $craft ] ?? 'Maker' ); ?></span>
				<h1><?php the_title(); ?></h1>
				<p class="maker-sig"><?php echo esc_html( get_post_meta( $id, '_mm_signature', true ) ); ?></p>
				<dl class="maker-facts">
					<?php if ( $location ) : ?><div><dt>Based in</dt><dd><?php echo esc_html( $location ); ?></dd></div><?php endif; ?>
					<?php if ( $since ) : ?><div><dt>Making since</dt><dd><?php echo esc_html( $since ); ?></dd></div><?php endif; ?>
					<div><dt>In the market</dt><dd><?php echo (int) count( $products ); ?> pieces</dd></div>
				</dl>
			</div>
			<div class="maker-portrait"><?php the_post_thumbnail( 'large' ); ?></div>
		</div>
	</section>
	<div class="wrap narrow entry maker-story"><?php the_content(); ?></div>
	<?php if ( $sessions ) : ?>
		<section class="wrap section-sm">
			<div class="section-head"><div><span class="tag">Learn with <?php the_title(); ?></span><h2 class="h2">Upcoming workshops</h2></div><a class="link" href="<?php echo esc_url( mossmorrow_url( 'workshops' ) ); ?>">All workshops →</a></div>
			<div class="maker-sessions">
				<?php foreach ( $sessions as $s ) : ?>
					<a class="maker-session" href="<?php echo esc_url( add_query_arg( 'session', (int) $s->id, mossmorrow_url( 'workshops' ) ) . '#book' ); ?>"><strong><?php echo esc_html( $s->title ); ?></strong><span><?php echo esc_html( mossmorrow_workshop_when( $s ) ); ?></span><span><?php echo esc_html( mossmorrow_money( $s->price ) . ' · ' . ( $s->seats_left > 0 ? $s->seats_left . ' seats left' : 'Fully booked' ) ); ?></span></a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
	<?php if ( $products ) : ?>
		<section class="products-bg section-sm">
			<div class="wrap">
				<div class="section-head"><div><span class="tag">From the studio</span><h2 class="h2">Pieces by <?php the_title(); ?></h2></div></div>
				<div class="woocommerce"><ul class="products columns-4">
					<?php
					foreach ( $products as $p ) {
						$post_object = get_post( $p->get_id() );
						setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						wc_get_template_part( 'content', 'product' );
					}
					wp_reset_postdata();
					?>
				</ul></div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;
get_footer();
