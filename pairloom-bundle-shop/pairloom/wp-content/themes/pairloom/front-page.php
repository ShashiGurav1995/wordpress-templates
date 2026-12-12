<?php
/**
 * Home page.
 *
 * @package Pairloom
 */

get_header();

$pl_has_wc  = class_exists( 'WooCommerce' );
$pl_rating  = pairloom_rating_summary();
$pl_hero_id = (int) get_theme_mod( 'pairloom_hero_image' );
$pl_shop    = $pl_has_wc ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$pl_page    = function ( $key ) {
	return function_exists( 'pairloom_page_url' ) ? pairloom_page_url( $key ) : home_url( '/' );
};
?>
<main id="main" class="pl-main pl-home">

	<section class="pl-hero" aria-labelledby="pl-hero-title">
		<div class="pl-wrap pl-hero__grid">
			<div class="pl-hero__copy">
				<p class="pl-eyebrow pl-eyebrow--pill"><?php pairloom_the_icon( 'spark', 14 ); ?> <?php echo esc_html( pairloom_mod( 'hero_eyebrow' ) ); ?></p>
				<h1 id="pl-hero-title" class="pl-display"><?php echo wp_kses( pairloom_mod( 'hero_title' ), array( 'em' => array() ) ); ?></h1>
				<p class="pl-hero__text"><?php echo esc_html( pairloom_mod( 'hero_text' ) ); ?></p>
				<div class="pl-hero__ctas">
					<a class="pl-btn pl-btn--primary pl-btn--lg" href="<?php echo esc_url( $pl_shop ); ?>"><?php esc_html_e( 'Shop all Pairs', 'pairloom' ); ?> <?php pairloom_the_icon( 'arrow', 18 ); ?></a>
					<a class="pl-btn pl-btn--ghost pl-btn--lg" href="<?php echo esc_url( $pl_page( 'how' ) ); ?>"><?php esc_html_e( 'How it works', 'pairloom' ); ?></a>
				</div>
				<ul class="pl-hero__proof">
					<?php if ( $pl_rating['count'] ) : ?>
						<li>
							<?php echo pairloom_stars( $pl_rating['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<a href="<?php echo esc_url( $pl_page( 'reviews' ) ); ?>">
								<?php
								/* translators: 1: rating, 2: count */
								echo esc_html( sprintf( __( '%1$s from %2$s reviews', 'pairloom' ), number_format_i18n( $pl_rating['average'], 1 ), number_format_i18n( $pl_rating['count'] ) ) );
								?>
							</a>
						</li>
					<?php endif; ?>
					<li><?php pairloom_the_icon( 'pen', 16 ); ?> <?php esc_html_e( 'Free proof first', 'pairloom' ); ?></li>
					<li><?php pairloom_the_icon( 'truck', 16 ); ?> <?php esc_html_e( 'Ships in 2–8 days', 'pairloom' ); ?></li>
				</ul>
			</div>
			<div class="pl-hero__art" aria-hidden="true">
				<div class="pl-hero__box">
					<?php
					if ( $pl_hero_id ) {
						echo wp_get_attachment_image( $pl_hero_id, 'large', false, array( 'loading' => 'eager', 'fetchpriority' => 'high' ) );
					} else {
						echo '<img src="' . esc_url( pairloom_img( 'hero.jpg' ) ) . '" alt="" width="700" height="800" fetchpriority="high">';
					}
					?>
					<span class="pl-hero__tag pl-hero__tag--hold"><?php pairloom_the_icon( 'box', 14 ); ?> <?php esc_html_e( 'To hold', 'pairloom' ); ?></span>
				</div>
				<div class="pl-hero__play">
					<span class="pl-hero__tag pl-hero__tag--play"><?php pairloom_the_icon( 'play', 14 ); ?> <?php esc_html_e( 'To play', 'pairloom' ); ?></span>
					<div class="pl-player">
						<span class="pl-player__btn"><?php pairloom_the_icon( 'play', 22 ); ?></span>
						<div>
							<strong><?php esc_html_e( 'The night we met', 'pairloom' ); ?></strong>
							<span class="pl-mono">00:42 / 01:00</span>
						</div>
					</div>
					<span class="pl-player__wave"><?php echo str_repeat( '<i></i>', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span class="pl-mono pl-player__sched"><?php pairloom_the_icon( 'calendar', 12 ); ?> <?php esc_html_e( 'Scheduled · 14 Feb, 9:00', 'pairloom' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<?php
	if ( $pl_has_wc ) :
		$pl_cats = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				'orderby'    => 'meta_value_num',
				'meta_key'   => 'order', // phpcs:ignore WordPress.DB.SlowDBQuery
				'number'     => 6,
			)
		);
		if ( $pl_cats && ! is_wp_error( $pl_cats ) ) :
			?>
			<section class="pl-section pl-cats" aria-labelledby="pl-cats-title">
				<div class="pl-wrap">
					<?php pairloom_section_head( __( 'Shop by kind', 'pairloom' ), __( 'Pick the half <em>you can hold</em>', 'pairloom' ), '', $pl_shop, __( 'Shop all Pairs', 'pairloom' ), 'pl-cats-title' ); ?>
					<ul class="pl-cats__grid">
						<?php
						foreach ( $pl_cats as $pl_cat ) :
							$pl_thumb = (int) get_term_meta( $pl_cat->term_id, 'thumbnail_id', true );
							?>
							<li class="pl-cat pl-reveal">
								<a href="<?php echo esc_url( get_term_link( $pl_cat ) ); ?>">
									<span class="pl-cat__img"><?php echo $pl_thumb ? wp_get_attachment_image( $pl_thumb, 'woocommerce_thumbnail', false, array( 'alt' => '' ) ) : ''; ?></span>
									<span class="pl-cat__name"><?php echo esc_html( $pl_cat->name ); ?></span>
									<span class="pl-cat__count">
										<?php
										/* translators: %d: count */
										echo esc_html( sprintf( _n( '%d Pair', '%d Pairs', $pl_cat->count, 'pairloom' ), $pl_cat->count ) );
										?>
									</span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
			<?php
		endif;
	endif;
	?>

	<section class="pl-section pl-steps" aria-labelledby="pl-steps-title">
		<div class="pl-wrap">
			<?php pairloom_section_head( __( 'How a Pair comes together', 'pairloom' ), __( 'Personal on paper. <em>Alive on a screen.</em>', 'pairloom' ), __( 'No design skills, no apps, no guesswork. Here is everything between "Personalise" and the moment it is opened.', 'pairloom' ), $pl_page( 'how' ), __( 'The full story', 'pairloom' ), 'pl-steps-title' ); ?>
			<ol class="pl-steps__list">
				<li class="pl-step pl-reveal"><span class="pl-step__n">01</span><h3><?php esc_html_e( 'Personalise it', 'pairloom' ); ?></h3><p><?php esc_html_e( 'Names, a date, a few true words. The live preview shows exactly how they sit.', 'pairloom' ); ?></p></li>
				<li class="pl-step pl-reveal"><span class="pl-step__n">02</span><h3><?php esc_html_e( 'Approve your free proof', 'pairloom' ); ?></h3><p><?php esc_html_e( 'A designer sends a proof within a day. One click to approve, or ask for changes.', 'pairloom' ); ?></p></li>
				<li class="pl-step pl-reveal"><span class="pl-step__n">03</span><h3><?php esc_html_e( 'We make it by hand', 'pairloom' ); ?></h3><p><?php esc_html_e( 'Printed, bound or engraved in small batches, then packed in plastic-free boxes.', 'pairloom' ); ?></p></li>
				<li class="pl-step pl-reveal"><span class="pl-step__n">04</span><h3><?php esc_html_e( 'Unwrap, scan, play', 'pairloom' ); ?></h3><p><?php esc_html_e( 'The QR card opens the digital half. Or we email it to them at 9am on the day.', 'pairloom' ); ?></p></li>
			</ol>
		</div>
	</section>

	<?php
	if ( $pl_has_wc ) :
		$pl_ids = wc_get_products(
			array(
				'status'   => 'publish',
				'limit'    => 8,
				'featured' => true,
				'return'   => 'ids',
			)
		);
		if ( count( $pl_ids ) < 8 ) {
			$pl_ids = array_unique(
				array_merge(
					$pl_ids,
					function_exists( 'pairloom_top_rated_ids' ) ? pairloom_top_rated_ids( 8 ) : array()
				)
			);
			$pl_ids = array_slice( $pl_ids, 0, 8 );
		}
		if ( $pl_ids ) :
			$pl_occasions = get_terms(
				array(
					'taxonomy'   => 'pl_occasion',
					'hide_empty' => true,
					'number'     => 6,
					'orderby'    => 'count',
					'order'      => 'DESC',
				)
			);
			?>
			<section class="pl-section pl-best" aria-labelledby="pl-best-title">
				<div class="pl-wrap">
					<?php pairloom_section_head( __( 'Most-loved Pairs', 'pairloom' ), __( 'Gifts people <em>replay</em>', 'pairloom' ), '', $pl_shop, __( 'See all', 'pairloom' ), 'pl-best-title' ); ?>
					<?php if ( $pl_occasions && ! is_wp_error( $pl_occasions ) ) : ?>
						<p class="pl-chiprow">
							<?php foreach ( $pl_occasions as $pl_o ) : ?>
								<a class="pl-pill" href="<?php echo esc_url( get_term_link( $pl_o ) ); ?>"><?php echo esc_html( $pl_o->name ); ?></a>
							<?php endforeach; ?>
						</p>
					<?php endif; ?>
					<ul class="products columns-4 pl-grid-products">
						<?php
						foreach ( $pl_ids as $pl_id ) {
							$GLOBALS['post'] = get_post( $pl_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
							setup_postdata( $GLOBALS['post'] );
							wc_get_template_part( 'content', 'product' );
						}
						wp_reset_postdata();
						?>
					</ul>
				</div>
			</section>
			<?php
		endif;
	endif;
	?>

	<section class="pl-section pl-digital" aria-labelledby="pl-digital-title">
		<div class="pl-wrap pl-digital__grid">
			<div>
				<p class="pl-eyebrow pl-eyebrow--light"><?php esc_html_e( 'The digital half', 'pairloom' ); ?></p>
				<h2 id="pl-digital-title" class="pl-h2"><?php echo wp_kses( __( 'The part that <em>keeps playing</em>', 'pairloom' ), array( 'em' => array() ) ); ?></h2>
				<p class="pl-lede"><?php esc_html_e( 'Every Pair comes with something to watch, hear or use. It opens from a QR card on any phone, needs no app, and every file is yours to download and keep.', 'pairloom' ); ?></p>
				<?php
				$pl_formats = taxonomy_exists( 'pl_format' ) ? get_terms(
					array(
						'taxonomy'   => 'pl_format',
						'hide_empty' => true,
					)
				) : array();
				if ( $pl_formats && ! is_wp_error( $pl_formats ) ) :
					?>
					<ul class="pl-formats">
						<?php foreach ( $pl_formats as $pl_f ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $pl_f ) ); ?>"><span class="pl-mono"><?php echo esc_html( $pl_f->name ); ?></span><span><?php echo esc_html( sprintf( /* translators: %d: count */ _n( '%d Pair', '%d Pairs', $pl_f->count, 'pairloom' ), $pl_f->count ) ); ?></span></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<div class="pl-schedule-card pl-reveal">
				<p class="pl-mono pl-schedule-card__k"><?php pairloom_the_icon( 'calendar', 14 ); ?> <?php esc_html_e( 'Scheduled delivery', 'pairloom' ); ?></p>
				<h3><?php esc_html_e( 'Box early. Surprise on time.', 'pairloom' ); ?></h3>
				<p><?php esc_html_e( 'Pick the morning. We email the digital half to them at 9am with your message, and never the price.', 'pairloom' ); ?></p>
				<ol class="pl-schedule-card__list">
					<li class="is-done"><span><?php esc_html_e( 'Box delivered', 'pairloom' ); ?></span><span class="pl-mono"><?php esc_html_e( '12 Feb', 'pairloom' ); ?></span></li>
					<li class="is-now"><span><?php esc_html_e( 'Digital half sent to them', 'pairloom' ); ?></span><span class="pl-mono"><?php esc_html_e( '14 Feb · 9:00', 'pairloom' ); ?></span></li>
					<li><span><?php esc_html_e( 'Played for the first time', 'pairloom' ); ?></span><span class="pl-mono">♥</span></li>
				</ol>
			</div>
		</div>
	</section>

	<?php if ( $pl_has_wc && function_exists( 'pairloom_store_rating' ) && $pl_rating['count'] ) : ?>
		<?php
		$pl_reviews = get_comments(
			array(
				'status'     => 'approve',
				'type'       => 'review',
				'post_type'  => 'product',
				'number'     => 20,
				'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'   => 'rating',
						'value' => 5,
					),
				),
			)
		);
		// One quote per text and per product, so the strip never repeats itself.
		$pl_seen    = array();
		$pl_reviews = array_slice(
			array_filter(
				$pl_reviews,
				static function ( $c ) use ( &$pl_seen ) {
					$keys = array( 't' . md5( $c->comment_content ), 'p' . $c->comment_post_ID );
					if ( array_intersect( $keys, $pl_seen ) ) {
						return false;
					}
					$pl_seen = array_merge( $pl_seen, $keys );
					return true;
				}
			),
			0,
			3
		);
		?>
		<section class="pl-section pl-love" aria-labelledby="pl-love-title">
			<div class="pl-wrap">
				<?php pairloom_section_head( __( 'Reviews', 'pairloom' ), __( 'Opened, scanned, <em>replayed</em>', 'pairloom' ), '', $pl_page( 'reviews' ), __( 'Read all reviews', 'pairloom' ), 'pl-love-title' ); ?>
				<div class="pl-love__grid">
					<div class="pl-love__score">
						<p class="pl-love__big"><?php echo esc_html( number_format_i18n( $pl_rating['average'], 1 ) ); ?></p>
						<?php echo pairloom_stars( $pl_rating['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<p>
							<?php
							/* translators: %s: count */
							echo esc_html( sprintf( __( 'Average from %s reviews', 'pairloom' ), number_format_i18n( $pl_rating['count'] ) ) );
							?>
						</p>
					</div>
					<?php
					foreach ( $pl_reviews as $pl_c ) :
						$pl_p = wc_get_product( $pl_c->comment_post_ID );
						?>
						<figure class="pl-quote pl-reveal">
							<?php pairloom_the_icon( 'quote', 22 ); ?>
							<blockquote><p><?php echo esc_html( wp_trim_words( $pl_c->comment_content, 34 ) ); ?></p></blockquote>
							<figcaption><strong><?php echo esc_html( $pl_c->comment_author ); ?></strong><?php if ( $pl_p ) : ?> · <a href="<?php echo esc_url( $pl_p->get_permalink() ); ?>"><?php echo esc_html( $pl_p->get_name() ); ?></a><?php endif; ?></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="pl-section pl-vs" aria-labelledby="pl-vs-title">
		<div class="pl-wrap">
			<?php pairloom_section_head( __( 'Compare', 'pairloom' ), __( 'A Pair vs. the usual gift', 'pairloom' ), __( 'Why a digital-physical bundle lands better than a gift card or a print on its own.', 'pairloom' ), $pl_page( 'compare' ), __( 'Compare Pairs side by side', 'pairloom' ), 'pl-vs-title' ); ?>
			<div class="pl-table-scroll" role="region" aria-label="<?php esc_attr_e( 'Gift comparison', 'pairloom' ); ?>" tabindex="0">
				<table class="pl-vs__table">
					<thead><tr><th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Feature', 'pairloom' ); ?></span></th><th scope="col" class="is-us"><?php esc_html_e( 'Pairloom Pair', 'pairloom' ); ?></th><th scope="col"><?php esc_html_e( 'Personalised print', 'pairloom' ); ?></th><th scope="col"><?php esc_html_e( 'Gift card', 'pairloom' ); ?></th></tr></thead>
					<tbody>
						<?php
						$pl_rows = array(
							array( __( 'Made for one person', 'pairloom' ), 1, 1, 0 ),
							array( __( 'Something to keep on a shelf', 'pairloom' ), 1, 1, 0 ),
							array( __( 'Plays: video, voice or music', 'pairloom' ), 1, 0, 0 ),
							array( __( 'Arrives on the exact morning', 'pairloom' ), 1, 0, 1 ),
							array( __( 'Proof before it is made', 'pairloom' ), 1, 2, 0 ),
							array( __( 'Files you keep forever', 'pairloom' ), 1, 0, 0 ),
						);
						foreach ( $pl_rows as $pl_r ) :
							?>
							<tr>
								<th scope="row"><?php echo esc_html( $pl_r[0] ); ?></th>
								<?php for ( $pl_i = 1; $pl_i <= 3; $pl_i++ ) : ?>
									<td class="<?php echo 1 === $pl_i ? 'is-us' : ''; ?>">
										<?php
										if ( 1 === $pl_r[ $pl_i ] ) {
											echo '<span class="pl-yes">' . pairloom_icon( 'check', 18 ) . '<span class="screen-reader-text">' . esc_html__( 'Yes', 'pairloom' ) . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput
										} elseif ( 2 === $pl_r[ $pl_i ] ) {
											echo '<span class="pl-maybe">' . esc_html__( 'Sometimes', 'pairloom' ) . '</span>';
										} else {
											echo '<span class="pl-no">&ndash;<span class="screen-reader-text">' . esc_html__( 'No', 'pairloom' ) . '</span></span>';
										}
										?>
									</td>
								<?php endfor; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</section>

	<section class="pl-section pl-call" aria-labelledby="pl-call-title">
		<div class="pl-wrap pl-call__grid">
			<div class="pl-call__img"><img src="<?php echo esc_url( pairloom_img( 'exchange.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Two hands passing a wrapped gift box', 'pairloom' ); ?>" width="600" height="600" loading="lazy"></div>
			<div class="pl-call__copy">
				<p class="pl-eyebrow"><?php esc_html_e( 'Free 15-minute call', 'pairloom' ); ?></p>
				<h2 id="pl-call-title" class="pl-h2"><?php echo wp_kses( __( 'Not sure what to say? <em>Say it to us first.</em>', 'pairloom' ), array( 'em' => array() ) ); ?></h2>
				<p class="pl-lede"><?php esc_html_e( 'Book a call with a Pairloom designer for help with ideas, wording, photos or recording a voice note. Planning gifts for a team? We set up one proof sheet for every name.', 'pairloom' ); ?></p>
				<ul class="pl-ticks">
					<li><?php esc_html_e( 'Design consult, voice-note session or team planning', 'pairloom' ); ?></li>
					<li><?php esc_html_e( 'Monday to Saturday, slots every 30 minutes', 'pairloom' ); ?></li>
					<li><?php esc_html_e( 'Free, with no obligation to order', 'pairloom' ); ?></li>
				</ul>
				<a class="pl-btn pl-btn--primary" href="<?php echo esc_url( $pl_page( 'booking' ) ); ?>"><?php pairloom_the_icon( 'calendar', 18 ); ?> <?php esc_html_e( 'Book a design call', 'pairloom' ); ?></a>
			</div>
		</div>
	</section>

	<section class="pl-promise" aria-labelledby="pl-promise-title">
		<div class="pl-wrap">
			<h2 id="pl-promise-title" class="pl-promise__title"><?php echo wp_kses( __( 'Made to keep. <em>Built to replay.</em>', 'pairloom' ), array( 'em' => array() ) ); ?></h2>
			<ul class="pl-promise__grid">
				<li><?php pairloom_the_icon( 'leaf', 26 ); ?><h3><?php esc_html_e( 'Paper, not plastic', 'pairloom' ); ?></h3><p><?php esc_html_e( 'Recycled boxes, paper tape and no plastic fillers, ever.', 'pairloom' ); ?></p></li>
				<li><?php pairloom_the_icon( 'lock', 26 ); ?><h3><?php esc_html_e( 'Yours forever', 'pairloom' ); ?></h3><p><?php esc_html_e( 'Every digital half downloads, and hosted pages stay up for ten years or more.', 'pairloom' ); ?></p></li>
				<li><?php pairloom_the_icon( 'refresh', 26 ); ?><h3><?php esc_html_e( 'Remade if we slip', 'pairloom' ); ?></h3><p><?php esc_html_e( 'If we got anything wrong, we make it again, free, no forms.', 'pairloom' ); ?></p></li>
			</ul>
		</div>
	</section>

	<?php
	$pl_posts = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $pl_posts->have_posts() ) :
		?>
		<section class="pl-section pl-journal" aria-labelledby="pl-journal-title">
			<div class="pl-wrap">
				<?php pairloom_section_head( __( 'Journal', 'pairloom' ), __( 'Ideas for the <em>next big day</em>', 'pairloom' ), '', get_permalink( get_option( 'page_for_posts' ) ), __( 'All stories', 'pairloom' ), 'pl-journal-title' ); ?>
				<div class="pl-posts">
					<?php
					while ( $pl_posts->have_posts() ) {
						$pl_posts->the_post();
						get_template_part( 'template-parts/post-card' );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( function_exists( 'pairloom_faq_html' ) ) : ?>
		<section class="pl-section pl-home-faq" aria-labelledby="pl-faq-title">
			<div class="pl-wrap pl-faq-grid">
				<div>
					<p class="pl-eyebrow"><?php esc_html_e( 'Questions', 'pairloom' ); ?></p>
					<h2 id="pl-faq-title" class="pl-h2"><?php esc_html_e( 'Good to know', 'pairloom' ); ?></h2>
					<p class="pl-lede"><?php esc_html_e( 'Still wondering? Book a free call and ask a designer.', 'pairloom' ); ?></p>
					<a class="pl-link-arrow" href="<?php echo esc_url( $pl_page( 'faq' ) ); ?>"><?php esc_html_e( 'All questions', 'pairloom' ); ?> <?php pairloom_the_icon( 'arrow', 18 ); ?></a>
				</div>
				<?php echo pairloom_faq_html( array_merge( pairloom_faqs( 'pairs' ), array_slice( pairloom_faqs( 'ordering' ), 0, 2 ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</section>
	<?php endif; ?>

</main>
<?php
get_footer();
