<?php
/**
 * Home page.
 *
 * @package Sayhold
 */

get_header();

$sh_has_wc   = class_exists( 'WooCommerce' );
$sh_rating   = function_exists( 'sayhold_store_rating' ) ? sayhold_store_rating() : array( 'count' => 0, 'average' => 0 );
$sh_img      = get_template_directory_uri() . '/assets/img/';
$sh_occasion = taxonomy_exists( 'sh_occasion' ) ? get_terms(
	array(
		'taxonomy'   => 'sh_occasion',
		'hide_empty' => true,
		'number'     => 8,
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
) : array();
$sh_formats  = taxonomy_exists( 'sh_format' ) ? get_terms(
	array(
		'taxonomy'   => 'sh_format',
		'hide_empty' => true,
	)
) : array();
?>
<main id="main" class="sh-main sh-home">

	<section class="sh-hero">
		<div class="sh-wrap sh-hero__grid">
			<div class="sh-hero__copy">
				<p class="sh-eyebrow"><?php echo esc_html( sayhold_mod( 'hero_eyebrow' ) ); ?></p>
				<h1 class="sh-display"><?php echo esc_html( sayhold_mod( 'hero_title' ) ); ?></h1>
				<p class="sh-lede"><?php echo esc_html( sayhold_mod( 'hero_text' ) ); ?></p>
				<div class="sh-hero__cta">
					<a class="sh-btn sh-btn--lg" href="<?php echo esc_url( sayhold_shop_url() ); ?>"><?php echo esc_html( sayhold_mod( 'hero_cta' ) ); ?> <?php sayhold_the_icon( 'arrow', 18 ); ?></a>
					<a class="sh-btn sh-btn--ghost sh-btn--lg" href="<?php echo esc_url( sayhold_url( 'how' ) ); ?>"><?php esc_html_e( 'How it works', 'sayhold' ); ?></a>
				</div>
				<?php if ( $sh_rating['count'] ) : ?>
					<p class="sh-hero__rating">
						<?php echo sayhold_stars_html( $sh_rating['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<a href="<?php echo esc_url( sayhold_url( 'reviews' ) ); ?>">
							<?php
							/* translators: 1: average, 2: count. */
							echo esc_html( sprintf( __( '%1$s from %2$d reviews', 'sayhold' ), number_format_i18n( $sh_rating['average'], 1 ), $sh_rating['count'] ) );
							?>
						</a>
					</p>
				<?php endif; ?>
			</div>
			<div class="sh-hero__media">
				<img src="<?php echo esc_url( $sh_img . 'hero.jpg' ); ?>" width="1400" height="1050" alt="<?php esc_attr_e( 'A kraft-wrapped gift with a white tag', 'sayhold' ); ?>" fetchpriority="high">
				<div class="sh-hero__tap" aria-hidden="true">
					<span class="sh-hero__tapicon"><?php sayhold_the_icon( 'tap', 22 ); ?></span>
					<span><strong><?php esc_html_e( 'Tap to play', 'sayhold' ); ?></strong><small>sayhold.page/K7F2-QM9D</small></span>
				</div>
			</div>
		</div>
	</section>

	<section class="sh-trust-strip" aria-label="<?php esc_attr_e( 'Why Sayhold', 'sayhold' ); ?>">
		<div class="sh-wrap">
			<ul>
				<li><?php sayhold_the_icon( 'eye', 20 ); ?><span><strong><?php esc_html_e( 'Free proof', 'sayhold' ); ?></strong> <?php esc_html_e( 'before we make it', 'sayhold' ); ?></span></li>
				<li><?php sayhold_the_icon( 'infinity', 20 ); ?><span><strong><?php esc_html_e( 'Hosted for life', 'sayhold' ); ?></strong> <?php esc_html_e( 'no subscription', 'sayhold' ); ?></span></li>
				<li><?php sayhold_the_icon( 'pin', 20 ); ?><span><strong><?php esc_html_e( 'Six US studios', 'sayhold' ); ?></strong> <?php esc_html_e( 'named on every piece', 'sayhold' ); ?></span></li>
				<li><?php sayhold_the_icon( 'truck', 20 ); ?><span><strong><?php esc_html_e( 'Free shipping', 'sayhold' ); ?></strong>
				<?php
				/* translators: %s: amount. */
				echo esc_html( sprintf( __( 'over %s', 'sayhold' ), function_exists( 'sayhold_money' ) ? sayhold_money( sayhold_setting( 'free_ship_over' ) ) : '$75' ) );
				?>
				</span></li>
			</ul>
		</div>
	</section>

	<?php if ( $sh_occasion && ! is_wp_error( $sh_occasion ) ) : ?>
	<section class="sh-section sh-occasions" aria-labelledby="sh-occ-title">
		<div class="sh-wrap">
			<div class="sh-section__head">
				<div>
					<p class="sh-eyebrow"><?php esc_html_e( 'Shop by occasion', 'sayhold' ); ?></p>
					<h2 id="sh-occ-title" class="sh-h2"><?php esc_html_e( 'What are you marking?', 'sayhold' ); ?></h2>
				</div>
				<a class="sh-link" href="<?php echo esc_url( sayhold_shop_url() ); ?>"><?php esc_html_e( 'All gifts', 'sayhold' ); ?> <?php sayhold_the_icon( 'arrow', 16 ); ?></a>
			</div>
			<div class="sh-occasions__grid">
				<?php foreach ( $sh_occasion as $sh_t ) : ?>
					<?php $sh_tid = function_exists( 'sayhold_term_image_id' ) ? sayhold_term_image_id( $sh_t ) : 0; ?>
					<a class="sh-occasion sh-reveal" href="<?php echo esc_url( get_term_link( $sh_t ) ); ?>">
						<?php
						if ( $sh_tid ) {
							echo wp_get_attachment_image( $sh_tid, 'sayhold-card', false, array( 'loading' => 'lazy', 'alt' => '' ) );
						}
						?>
						<span class="sh-occasion__name"><?php echo esc_html( $sh_t->name ); ?></span>
						<span class="sh-occasion__count">
							<?php
							/* translators: %d: number of pieces. */
							echo esc_html( sprintf( _n( '%d piece', '%d pieces', $sh_t->count, 'sayhold' ), $sh_t->count ) );
							?>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="sh-section sh-section--bone sh-steps" aria-labelledby="sh-steps-title">
		<div class="sh-wrap">
			<div class="sh-section__head sh-section__head--center">
				<p class="sh-eyebrow"><?php esc_html_e( 'How it works', 'sayhold' ); ?></p>
				<h2 id="sh-steps-title" class="sh-h2"><?php esc_html_e( 'Four steps, one working day to your proof', 'sayhold' ); ?></h2>
			</div>
			<ol class="sh-steps__list">
				<?php foreach ( sayhold_steps() as $sh_i => $sh_s ) : ?>
					<li class="sh-steps__item sh-reveal">
						<span class="sh-steps__num"><?php echo esc_html( str_pad( (string) ( $sh_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<span class="sh-steps__icon"><?php sayhold_the_icon( $sh_s[0], 26 ); ?></span>
						<h3><?php echo esc_html( $sh_s[1] ); ?></h3>
						<p><?php echo esc_html( $sh_s[2] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<?php
	if ( $sh_has_wc ) :
		$sh_best = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 8,
				'orderby' => 'popularity',
				'order'   => 'DESC',
				'return'  => 'ids',
			)
		);
		if ( $sh_best ) :
			?>
	<section class="sh-section sh-best" aria-labelledby="sh-best-title">
		<div class="sh-wrap">
			<div class="sh-section__head">
				<div>
					<p class="sh-eyebrow"><?php esc_html_e( 'Most given', 'sayhold' ); ?></p>
					<h2 id="sh-best-title" class="sh-h2"><?php esc_html_e( 'The pieces people keep', 'sayhold' ); ?></h2>
				</div>
				<a class="sh-link" href="<?php echo esc_url( sayhold_shop_url( array( 'orderby' => 'popularity' ) ) ); ?>"><?php esc_html_e( 'Shop best sellers', 'sayhold' ); ?> <?php sayhold_the_icon( 'arrow', 16 ); ?></a>
			</div>
			<ul class="products columns-4 sh-grid sh-grid--4">
				<?php
				foreach ( $sh_best as $sh_pid ) {
					$GLOBALS['post'] = get_post( $sh_pid ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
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

	<?php if ( function_exists( 'sayhold_preview_markup' ) ) : ?>
	<section class="sh-section sh-section--plum sh-halves" aria-labelledby="sh-halves-title">
		<div class="sh-wrap sh-halves__grid">
			<div class="sh-halves__copy">
				<p class="sh-eyebrow"><?php esc_html_e( 'Try it', 'sayhold' ); ?></p>
				<h2 id="sh-halves-title" class="sh-h2"><?php esc_html_e( 'Two halves of one gift', 'sayhold' ); ?></h2>
				<p><?php esc_html_e( 'The hold is what they unwrap. The say is what plays when they tap it. Type a name and a note to see both.', 'sayhold' ); ?></p>
				<div class="sh-halves__form" data-sh-personaliser data-base="0">
					<div class="sh-field">
						<label class="sh-field__label" for="sh-demo-line1"><?php esc_html_e( 'Engraving', 'sayhold' ); ?></label>
						<input id="sh-demo-line1" type="text" maxlength="22" data-sh-in="line1" placeholder="<?php esc_attr_e( 'For Ama', 'sayhold' ); ?>">
					</div>
					<div class="sh-field">
						<label class="sh-field__label" for="sh-demo-for"><?php esc_html_e( 'For', 'sayhold' ); ?></label>
						<input id="sh-demo-for" type="text" maxlength="40" data-sh-in="for" placeholder="<?php esc_attr_e( 'Ama', 'sayhold' ); ?>">
					</div>
					<div class="sh-field">
						<label class="sh-field__label" for="sh-demo-msg"><?php esc_html_e( 'Your note', 'sayhold' ); ?></label>
						<textarea id="sh-demo-msg" rows="2" maxlength="200" data-sh-in="message" placeholder="<?php esc_attr_e( 'Happy birthday, kiddo. Press play when you miss home.', 'sayhold' ); ?>"></textarea>
					</div>
				</div>
				<?php if ( $sh_formats && ! is_wp_error( $sh_formats ) ) : ?>
					<ul class="sh-formatlist">
						<?php foreach ( $sh_formats as $sh_f ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $sh_f ) ); ?>"><?php sayhold_the_icon( $sh_f->slug, 18 ); ?><?php echo esc_html( $sh_f->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<div class="sh-halves__preview">
				<?php echo sayhold_preview_markup( null, array( 'shape' => 'board' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( sayhold_mod( 'show_quiz' ) && $sh_has_wc && $sh_occasion && ! is_wp_error( $sh_occasion ) ) : ?>
	<section class="sh-section sh-quiz" aria-labelledby="sh-quiz-title">
		<div class="sh-wrap">
			<form class="sh-quiz__card" method="get" action="<?php echo esc_url( sayhold_shop_url() ); ?>" data-sh-quiz>
				<div class="sh-quiz__intro">
					<p class="sh-eyebrow"><?php esc_html_e( 'Gift finder', 'sayhold' ); ?></p>
					<h2 id="sh-quiz-title" class="sh-h2"><?php esc_html_e( 'Three questions, a short list', 'sayhold' ); ?></h2>
					<p><?php esc_html_e( 'Answer what you can and we will show the pieces that fit.', 'sayhold' ); ?></p>
				</div>
				<fieldset class="sh-quiz__q">
					<legend><span>1</span><?php esc_html_e( 'What is the occasion?', 'sayhold' ); ?></legend>
					<div class="sh-quiz__opts">
						<?php foreach ( $sh_occasion as $sh_t ) : ?>
							<label class="sh-pill"><input type="radio" name="f_occasion" value="<?php echo esc_attr( $sh_t->slug ); ?>"><span><?php echo esc_html( $sh_t->name ); ?></span></label>
						<?php endforeach; ?>
					</div>
				</fieldset>
				<?php if ( $sh_formats && ! is_wp_error( $sh_formats ) ) : ?>
				<fieldset class="sh-quiz__q">
					<legend><span>2</span><?php esc_html_e( 'What would you like it to play?', 'sayhold' ); ?></legend>
					<div class="sh-quiz__opts">
						<?php foreach ( $sh_formats as $sh_f ) : ?>
							<label class="sh-pill"><input type="radio" name="f_format" value="<?php echo esc_attr( $sh_f->slug ); ?>"><span><?php sayhold_the_icon( $sh_f->slug, 16 ); ?><?php echo esc_html( $sh_f->name ); ?></span></label>
						<?php endforeach; ?>
					</div>
				</fieldset>
				<?php endif; ?>
				<fieldset class="sh-quiz__q">
					<legend><span>3</span><?php esc_html_e( 'Budget', 'sayhold' ); ?></legend>
					<div class="sh-quiz__opts">
						<?php foreach ( array( 40, 60, 100 ) as $sh_b ) : ?>
							<label class="sh-pill"><input type="radio" name="max_price" value="<?php echo esc_attr( $sh_b ); ?>"><span>
							<?php
							/* translators: %s: amount. */
							echo esc_html( sprintf( __( 'Under %s', 'sayhold' ), sayhold_money( $sh_b ) ) );
							?>
							</span></label>
						<?php endforeach; ?>
						<label class="sh-pill"><input type="radio" name="max_price" value="" checked><span><?php esc_html_e( 'Any', 'sayhold' ); ?></span></label>
					</div>
				</fieldset>
				<label class="sh-quiz__fast"><input type="checkbox" name="f_fast" value="1"> <?php esc_html_e( 'I need it soon (made in 3 days or less)', 'sayhold' ); ?></label>
				<button class="sh-btn sh-btn--lg" type="submit"><?php esc_html_e( 'Show my short list', 'sayhold' ); ?> <?php sayhold_the_icon( 'arrow', 18 ); ?></button>
			</form>
		</div>
	</section>
	<?php endif; ?>

	<section class="sh-section sh-section--bone sh-studios" aria-labelledby="sh-studios-title">
		<div class="sh-wrap sh-studios__grid">
			<div class="sh-studios__media">
				<img src="<?php echo esc_url( $sh_img . 'studio.jpg' ); ?>" width="1200" height="900" loading="lazy" alt="<?php esc_attr_e( 'A laser engraving a name into a piece of wood', 'sayhold' ); ?>">
			</div>
			<div class="sh-studios__copy">
				<p class="sh-eyebrow"><?php esc_html_e( 'Made by', 'sayhold' ); ?></p>
				<h2 id="sh-studios-title" class="sh-h2"><?php esc_html_e( 'Six small studios, named on every piece', 'sayhold' ); ?></h2>
				<p><?php esc_html_e( 'We do not run a factory. Each piece is made in small batches by an independent workshop we know by name, and paid for fairly.', 'sayhold' ); ?></p>
				<ul class="sh-studios__list">
					<?php
					$sh_studios = array(
						array( 'Fernway Woodshop', 'Asheville, NC', __( 'walnut boards, coasters, chests', 'sayhold' ) ),
						array( 'Kilnhouse Ceramics', 'Portland, OR', __( 'dishes, trinket boxes, ornaments', 'sayhold' ) ),
						array( 'Bindery Row', 'Providence, RI', __( 'albums, guest books, leather', 'sayhold' ) ),
						array( 'Little Ledger Press', 'Austin, TX', __( 'letterpress letters and prints', 'sayhold' ) ),
						array( 'Copperline Metalworks', 'Pittsburgh, PA', __( 'hand-stamped brass', 'sayhold' ) ),
						array( 'Tidestone Studio', 'Duluth, MN', __( 'engraved river stones', 'sayhold' ) ),
					);
					foreach ( $sh_studios as $sh_s ) :
						?>
						<li><strong><?php echo esc_html( $sh_s[0] ); ?></strong><span><?php echo esc_html( $sh_s[1] ); ?> · <?php echo esc_html( $sh_s[2] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
				<a class="sh-link" href="<?php echo esc_url( sayhold_url( 'about' ) ); ?>"><?php esc_html_e( 'About Sayhold', 'sayhold' ); ?> <?php sayhold_the_icon( 'arrow', 16 ); ?></a>
			</div>
		</div>
	</section>

	<section class="sh-section sh-keep" aria-labelledby="sh-keep-title">
		<div class="sh-wrap sh-keep__grid">
			<div class="sh-keep__copy">
				<p class="sh-eyebrow"><?php esc_html_e( 'Built to keep', 'sayhold' ); ?></p>
				<h2 id="sh-keep-title" class="sh-h2"><?php esc_html_e( 'A message should outlast the phone it was recorded on', 'sayhold' ); ?></h2>
				<div class="sh-promise">
					<?php foreach ( sayhold_promises() as $sh_p ) : ?>
						<div class="sh-promise__item"><?php sayhold_the_icon( $sh_p[0], 22 ); ?><strong><?php echo esc_html( $sh_p[1] ); ?></strong><span><?php echo esc_html( $sh_p[2] ); ?></span></div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="sh-keep__media">
				<img src="<?php echo esc_url( $sh_img . 'listen.jpg' ); ?>" width="1200" height="900" loading="lazy" alt="<?php esc_attr_e( 'Someone listening on headphones', 'sayhold' ); ?>">
			</div>
		</div>
	</section>

	<?php
	$sh_reviews = function_exists( 'sayhold_latest_reviews' ) ? sayhold_latest_reviews( 3, 5 ) : array();
	if ( $sh_reviews ) :
		?>
	<section class="sh-section sh-section--bone sh-homereviews" aria-labelledby="sh-rev-title">
		<div class="sh-wrap">
			<div class="sh-section__head">
				<div>
					<p class="sh-eyebrow"><?php esc_html_e( 'Reviews', 'sayhold' ); ?></p>
					<h2 id="sh-rev-title" class="sh-h2"><?php esc_html_e( 'The moment it was tapped', 'sayhold' ); ?></h2>
				</div>
				<a class="sh-link" href="<?php echo esc_url( sayhold_url( 'reviews' ) ); ?>">
					<?php
					/* translators: %d: count. */
					echo esc_html( sprintf( __( 'Read all %d reviews', 'sayhold' ), $sh_rating['count'] ) );
					?>
					<?php sayhold_the_icon( 'arrow', 16 ); ?>
				</a>
			</div>
			<div class="sh-reviewhub__list">
				<?php
				foreach ( $sh_reviews as $sh_c ) {
					echo sayhold_review_card( $sh_c ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	$sh_posts = get_posts(
		array(
			'numberposts' => 3,
			'post_status' => 'publish',
		)
	);
	if ( $sh_posts ) :
		?>
	<section class="sh-section sh-journal" aria-labelledby="sh-journal-title">
		<div class="sh-wrap">
			<div class="sh-section__head">
				<div>
					<p class="sh-eyebrow"><?php esc_html_e( 'Journal', 'sayhold' ); ?></p>
					<h2 id="sh-journal-title" class="sh-h2"><?php esc_html_e( 'What to say, and how to say it', 'sayhold' ); ?></h2>
				</div>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<a class="sh-link" href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All guides', 'sayhold' ); ?> <?php sayhold_the_icon( 'arrow', 16 ); ?></a>
				<?php endif; ?>
			</div>
			<div class="sh-postgrid">
				<?php
				foreach ( $sh_posts as $sh_post ) {
					sayhold_post_card( $sh_post );
				}
				?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="sh-cta-band">
		<div class="sh-wrap sh-cta-band__inner">
			<div>
				<h2 class="sh-h2"><?php esc_html_e( 'Not sure what to say?', 'sayhold' ); ?></h2>
				<p><?php esc_html_e( 'Book a free 20-minute call. We help you plan the message and record it with you.', 'sayhold' ); ?></p>
			</div>
			<a class="sh-btn sh-btn--light sh-btn--lg" href="<?php echo esc_url( sayhold_url( 'booking' ) ); ?>"><?php sayhold_the_icon( 'calendar', 18 ); ?> <?php esc_html_e( 'Book a session', 'sayhold' ); ?></a>
		</div>
	</section>

</main>
<?php
get_footer();
