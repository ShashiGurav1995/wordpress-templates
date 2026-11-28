<?php
/**
 * Home page.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hemkind_wc        = function_exists( 'wc_get_products' );
$hemkind_return    = (int) hemkind_option( 'hemkind_return_days' );
$hemkind_products  = array();
if ( $hemkind_wc ) {
	$hemkind_products = wc_get_products( array( 'status' => 'publish', 'limit' => 8, 'featured' => true, 'visibility' => 'catalog' ) );
	if ( count( $hemkind_products ) < 8 ) {
		$hemkind_more     = wc_get_products(
			array(
				'status'     => 'publish',
				'limit'      => 8 - count( $hemkind_products ),
				'orderby'    => 'date',
				'order'      => 'DESC',
				'visibility' => 'catalog',
				'exclude'    => array_map(
					function ( $p ) {
						return $p->get_id();
					},
					$hemkind_products
				),
			)
		);
		$hemkind_products = array_merge( $hemkind_products, $hemkind_more );
	}
}
?>

<section class="hero">
	<div class="wrap hero-grid">
		<div class="hero-copy">
			<span class="eyebrow eyebrow--pill"><?php echo hemkind_icon( 'sparkle' ); // phpcs:ignore ?><?php esc_html_e( 'Adaptive clothing & accessories', 'hemkind' ); ?></span>
			<h1><?php echo esc_html( hemkind_option( 'hemkind_hero_title' ) ); ?></h1>
			<p class="lead"><?php echo esc_html( hemkind_option( 'hemkind_hero_text' ) ); ?></p>
			<div class="hero-actions">
				<a class="button button--dark button--lg" href="#needs"><?php esc_html_e( 'Shop by need', 'hemkind' ); ?><?php echo hemkind_icon( 'arrow' ); // phpcs:ignore ?></a>
				<a class="button button--lg" href="<?php echo esc_url( hemkind_url( 'booking' ) ); ?>"><?php echo hemkind_icon( 'video' ); // phpcs:ignore ?><?php esc_html_e( 'Book a free fit call', 'hemkind' ); ?></a>
			</div>
			<ul class="hero-proof">
				<li><?php echo hemkind_icon( 'return' ); // phpcs:ignore ?><?php echo esc_html( sprintf( /* translators: %d: days */ __( '%d-day try-at-home', 'hemkind' ), $hemkind_return ) ); ?></li>
				<li><?php echo hemkind_icon( 'shield' ); // phpcs:ignore ?><?php esc_html_e( 'OT-informed design', 'hemkind' ); ?></li>
				<li><?php echo hemkind_icon( 'truck' ); // phpcs:ignore ?><?php esc_html_e( 'Free returns', 'hemkind' ); ?></li>
			</ul>
		</div>
		<div class="hero-art" aria-hidden="true">
			<div class="hero-card hero-card--main"><?php echo hemkind_illustration( 'top', 0 ); // phpcs:ignore ?></div>
			<div class="hero-card hero-card--side"><?php echo hemkind_illustration( 'shoe', 0 ); // phpcs:ignore ?></div>
			<div class="hero-card hero-card--small"><?php echo hemkind_illustration( 'pants', 0 ); // phpcs:ignore ?></div>
			<span class="hero-tag hero-tag--a"><?php echo hemkind_icon( 'magnet' ); // phpcs:ignore ?><?php esc_html_e( 'Magnets close it for you', 'hemkind' ); ?></span>
			<span class="hero-tag hero-tag--b"><?php echo hemkind_icon( 'wheelchair' ); // phpcs:ignore ?><?php esc_html_e( 'Cut for sitting', 'hemkind' ); ?></span>
			<span class="hero-tag hero-tag--c"><?php echo hemkind_icon( 'hand' ); // phpcs:ignore ?><?php esc_html_e( 'One-hand zip-around', 'hemkind' ); ?></span>
		</div>
	</div>
</section>

<section class="trust-strip" aria-label="<?php esc_attr_e( 'Why shop with us', 'hemkind' ); ?>">
	<ul class="wrap trust-list">
		<li><?php echo hemkind_icon( 'magnet' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Easier closures', 'hemkind' ); ?></strong><?php esc_html_e( 'Magnets, hook & loop, side zips', 'hemkind' ); ?></span></li>
		<li><?php echo hemkind_icon( 'ruler' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Seated & standing sizing', 'hemkind' ); ?></strong><?php esc_html_e( 'Measurements for both', 'hemkind' ); ?></span></li>
		<li><?php echo hemkind_icon( 'return' ); // phpcs:ignore ?><span><strong><?php echo esc_html( sprintf( /* translators: %d: days */ __( '%d days to try', 'hemkind' ), $hemkind_return ) ); ?></strong><?php esc_html_e( 'Free returns, no fuss', 'hemkind' ); ?></span></li>
		<li><?php echo hemkind_icon( 'chat' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Free fit help', 'hemkind' ); ?></strong><?php esc_html_e( 'Video, phone or chat', 'hemkind' ); ?></span></li>
	</ul>
</section>

<?php hemkind_motion_marquee(); ?>

<section class="section" id="needs" aria-labelledby="needs-title">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Start with what’s tricky', 'hemkind' ); ?></span>
				<h2 class="section-title" id="needs-title"><?php esc_html_e( 'Shop by need', 'hemkind' ); ?></h2>
			</div>
			<p class="section-intro"><?php esc_html_e( 'Every piece is tagged by the challenge it solves, so you can skip straight to what works for your body, your routine or the person you care for.', 'hemkind' ); ?></p>
		</div>
		<div class="need-grid">
			<?php foreach ( hemkind_needs() as $hemkind_slug => $hemkind_need ) : ?>
				<a class="need-card tone-<?php echo esc_attr( $hemkind_need['tone'] ); ?>" href="<?php echo esc_url( hemkind_term_url( 'hk_need', $hemkind_slug ) ); ?>">
					<span class="need-icon"><?php echo hemkind_icon( $hemkind_need['icon'] ); // phpcs:ignore ?></span>
					<span class="need-name"><?php echo esc_html( $hemkind_need['label'] ); ?></span>
					<span class="need-desc"><?php echo esc_html( $hemkind_need['desc'] ); ?></span>
					<span class="need-go"><?php esc_html_e( 'Shop', 'hemkind' ); ?> <?php echo hemkind_icon( 'arrow' ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--tight" aria-labelledby="cats-title">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Browse the range', 'hemkind' ); ?></span>
				<h2 class="section-title" id="cats-title"><?php esc_html_e( 'Shop by category', 'hemkind' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( hemkind_shop_url() ); ?>"><?php esc_html_e( 'View everything', 'hemkind' ); ?> <?php echo hemkind_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
		<div class="cat-rail">
			<?php
			$hemkind_i = 0;
			foreach ( hemkind_categories() as $hemkind_slug => $hemkind_cat ) :
				?>
				<a class="cat-card" href="<?php echo esc_url( hemkind_term_url( 'product_cat', $hemkind_slug ) ); ?>">
					<span class="cat-art"><?php echo hemkind_illustration( $hemkind_cat['art'], $hemkind_i ); // phpcs:ignore ?></span>
					<span class="cat-name"><?php echo esc_html( $hemkind_cat['label'] ); ?></span>
				</a>
				<?php
				++$hemkind_i;
			endforeach;
			?>
		</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="featured-title">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'Loved for good reason', 'hemkind' ); ?></span>
				<h2 class="section-title" id="featured-title"><?php esc_html_e( 'Everyday favourites', 'hemkind' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( hemkind_shop_url() ); ?>"><?php esc_html_e( 'Shop all', 'hemkind' ); ?> <?php echo hemkind_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
		<?php if ( $hemkind_products ) : ?>
			<div class="card-grid">
				<?php
				foreach ( $hemkind_products as $hemkind_product ) {
					get_template_part( 'template-parts/product-card', null, array( 'product' => $hemkind_product ) );
				}
				?>
			</div>
		<?php else : ?>
			<div class="card-grid card-grid--preview">
				<?php
				$hemkind_preview = array(
					array( __( 'Easy Magnet Oxford Shirt', 'hemkind' ), 'top', __( 'Magnetic closures', 'hemkind' ), '$58' ),
					array( __( 'Seated-Rise Chino', 'hemkind' ), 'pants', __( 'Seated cut', 'hemkind' ), '$64' ),
					array( __( 'Open-Back Wrap Dress', 'hemkind' ), 'dress', __( 'Open back', 'hemkind' ), '$72' ),
					array( __( 'Zip-Around Trainer', 'hemkind' ), 'shoe', __( 'One-handed fastening', 'hemkind' ), '$89' ),
				);
				foreach ( $hemkind_preview as $hemkind_k => $hemkind_item ) :
					?>
					<article class="hk-card">
						<a class="hk-card-media" href="<?php echo esc_url( hemkind_shop_url() ); ?>" tabindex="-1" aria-hidden="true"><span class="hk-product-art"><?php echo hemkind_illustration( $hemkind_item[1], $hemkind_k ); // phpcs:ignore ?></span></a>
						<div class="hk-card-body">
							<h3 class="hk-card-title"><a href="<?php echo esc_url( hemkind_shop_url() ); ?>"><?php echo esc_html( $hemkind_item[0] ); ?></a></h3>
							<ul class="hk-chips"><li><?php echo esc_html( $hemkind_item[2] ); ?></li></ul>
							<div class="hk-card-foot"><span class="price"><?php echo esc_html( $hemkind_item[3] ); ?></span></div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<?php if ( current_user_can( 'manage_options' ) ) : ?>
				<p class="admin-hint"><?php esc_html_e( 'Preview cards are shown until you publish products. Use Tools → Hemkind setup to import the starter catalogue.', 'hemkind' ); ?></p>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>

<section class="section" aria-labelledby="how-title">
	<div class="wrap">
		<div class="section-head section-head--center">
			<span class="eyebrow"><?php esc_html_e( 'How Hemkind works', 'hemkind' ); ?></span>
			<h2 class="section-title" id="how-title"><?php esc_html_e( 'Less guesswork, more getting on with your day', 'hemkind' ); ?></h2>
		</div>
		<ol class="steps">
			<li>
				<span class="step-num">1</span>
				<h3><?php esc_html_e( 'Tell us what’s tricky', 'hemkind' ); ?></h3>
				<p><?php esc_html_e( 'Filter by need, closure and size — or tell our fit team about buttons, sitting, sensitivity or dressing with help.', 'hemkind' ); ?></p>
			</li>
			<li>
				<span class="step-num">2</span>
				<h3><?php esc_html_e( 'Get a free fit consultation', 'hemkind' ); ?></h3>
				<p><?php esc_html_e( 'A 20-minute video, phone or text chat with a fit specialist who suggests sizes and styles that suit how you dress.', 'hemkind' ); ?></p>
			</li>
			<li>
				<span class="step-num">3</span>
				<h3><?php esc_html_e( 'Try it at home', 'hemkind' ); ?></h3>
				<?php /* translators: %d: days */ ?>
				<p><?php echo esc_html( sprintf( __( 'Wear it through your real routine. If it isn’t easier, send it back free within %d days.', 'hemkind' ), $hemkind_return ) ); ?></p>
			</li>
		</ol>
	</div>
</section>

<section class="section section--cream" aria-labelledby="closures-title">
	<div class="wrap split">
		<div>
			<span class="eyebrow"><?php esc_html_e( 'Know your fastenings', 'hemkind' ); ?></span>
			<h2 class="section-title" id="closures-title"><?php esc_html_e( 'Magnets, hook & loop or zips?', 'hemkind' ); ?></h2>
			<p class="section-intro"><?php esc_html_e( 'Each closure suits different hands, strength and routines. Here’s the short version — the full comparison covers washing, noise, medical devices and more.', 'hemkind' ); ?></p>
			<a class="button button--dark" href="<?php echo esc_url( hemkind_url( 'compare' ) ); ?>"><?php esc_html_e( 'See the full comparison', 'hemkind' ); ?></a>
		</div>
		<div class="closure-cards">
			<div class="closure-card">
				<?php echo hemkind_icon( 'magnet' ); // phpcs:ignore ?>
				<h3><?php esc_html_e( 'Magnetic', 'hemkind' ); ?></h3>
				<p><?php esc_html_e( 'Self-aligning and quiet. Best for limited grip or tremor.', 'hemkind' ); ?></p>
				<span class="closure-meter" style="--v:5" aria-label="<?php esc_attr_e( 'Ease 5 of 5', 'hemkind' ); ?>"></span>
			</div>
			<div class="closure-card">
				<?php echo hemkind_icon( 'hand' ); // phpcs:ignore ?>
				<h3><?php esc_html_e( 'Hook & loop', 'hemkind' ); ?></h3>
				<p><?php esc_html_e( 'Adjustable and secure. Great for swelling and shoes.', 'hemkind' ); ?></p>
				<span class="closure-meter" style="--v:4" aria-label="<?php esc_attr_e( 'Ease 4 of 5', 'hemkind' ); ?>"></span>
			</div>
			<div class="closure-card">
				<?php echo hemkind_icon( 'ruler' ); // phpcs:ignore ?>
				<h3><?php esc_html_e( 'Side zips', 'hemkind' ); ?></h3>
				<p><?php esc_html_e( 'Open a whole leg or seam. Ideal for seated and assisted dressing.', 'hemkind' ); ?></p>
				<span class="closure-meter" style="--v:4" aria-label="<?php esc_attr_e( 'Ease 4 of 5', 'hemkind' ); ?>"></span>
			</div>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="booking-title">
	<div class="wrap booking-promo">
		<div class="booking-promo-art" aria-hidden="true">
			<div class="call-card">
				<span class="call-dot"></span>
				<?php echo hemkind_icon( 'video', 'icon icon--xl' ); // phpcs:ignore ?>
				<strong><?php esc_html_e( 'Fit call · 20 min', 'hemkind' ); ?></strong>
				<span><?php esc_html_e( 'Tue 10:30 — confirmed', 'hemkind' ); ?></span>
			</div>
			<?php echo hemkind_illustration( 'jacket', 0 ); // phpcs:ignore ?>
		</div>
		<div class="booking-promo-copy">
			<span class="eyebrow"><?php esc_html_e( 'Free, no obligation', 'hemkind' ); ?></span>
			<h2 class="section-title" id="booking-title"><?php esc_html_e( 'Book a fit consultation', 'hemkind' ); ?></h2>
			<p><?php esc_html_e( 'Talk through sizing while seated, fastenings for weaker hands, sensory triggers or dressing someone you care for. We’ll send a shortlist after the call.', 'hemkind' ); ?></p>
			<ul class="tick-list">
				<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Video, phone or text-only chat', 'hemkind' ); ?></li>
				<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Carers and clinicians welcome to join', 'hemkind' ); ?></li>
				<li><?php echo hemkind_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Captions and extra time on request', 'hemkind' ); ?></li>
			</ul>
			<a class="button button--dark button--lg" href="<?php echo esc_url( hemkind_url( 'booking' ) ); ?>"><?php echo hemkind_icon( 'calendar' ); // phpcs:ignore ?><?php esc_html_e( 'Choose a time', 'hemkind' ); ?></a>
		</div>
	</div>
</section>

<?php
$hemkind_reviews = $hemkind_wc ? get_comments(
	array(
		'post_type' => 'product',
		'status'    => 'approve',
		'number'    => 3,
		'meta_key'  => 'rating', // phpcs:ignore WordPress.DB.SlowDBQuery
	)
) : array();
?>
<section class="section section--sage" aria-labelledby="reviews-title">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'In their words', 'hemkind' ); ?></span>
				<h2 class="section-title" id="reviews-title"><?php esc_html_e( 'Reviewed by wearers and carers', 'hemkind' ); ?></h2>
			</div>
			<a class="text-link" href="<?php echo esc_url( hemkind_url( 'reviews' ) ); ?>"><?php esc_html_e( 'Read all reviews', 'hemkind' ); ?> <?php echo hemkind_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
		<?php if ( $hemkind_reviews ) : ?>
			<div class="review-grid">
				<?php
				foreach ( $hemkind_reviews as $hemkind_review ) :
					$hemkind_rating = (int) get_comment_meta( $hemkind_review->comment_ID, 'rating', true );
					$hemkind_meta   = function_exists( 'hemkind_core_review_meta' ) ? hemkind_core_review_meta( $hemkind_review->comment_ID ) : array();
					?>
					<figure class="review-card">
						<?php echo hemkind_stars( $hemkind_rating ); // phpcs:ignore ?>
						<blockquote><p><?php echo esc_html( wp_trim_words( $hemkind_review->comment_content, 40 ) ); ?></p></blockquote>
						<figcaption>
							<strong><?php echo esc_html( $hemkind_review->comment_author ); ?></strong>
							<?php if ( ! empty( $hemkind_meta['role_label'] ) ) : ?><span><?php echo esc_html( $hemkind_meta['role_label'] ); ?></span><?php endif; ?>
							<a href="<?php echo esc_url( get_permalink( $hemkind_review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $hemkind_review->comment_post_ID ) ); ?></a>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="review-empty">
				<div>
					<h3><?php esc_html_e( 'Reviews that actually help', 'hemkind' ); ?></h3>
					<p><?php esc_html_e( 'Every review records who wrote it (wearer, carer or clinician) and a dressing-ease score, so you can find feedback from people in your situation. Verified buyers are labelled.', 'hemkind' ); ?></p>
				</div>
				<a class="button button--dark" href="<?php echo esc_url( hemkind_shop_url() ); ?>"><?php esc_html_e( 'Shop and share your experience', 'hemkind' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section" aria-labelledby="values-title">
	<div class="wrap">
		<div class="section-head section-head--center">
			<span class="eyebrow"><?php esc_html_e( 'Our promise', 'hemkind' ); ?></span>
			<h2 class="section-title" id="values-title"><?php esc_html_e( 'Adaptive shouldn’t look clinical', 'hemkind' ); ?></h2>
		</div>
		<div class="value-grid">
			<div class="value"><span class="value-icon tone-butter"><?php echo hemkind_icon( 'people' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'Co-designed', 'hemkind' ); ?></h3><p><?php esc_html_e( 'Every style is tested by disabled wearers and carers before it reaches the shop.', 'hemkind' ); ?></p></div>
			<div class="value"><span class="value-icon tone-sky"><?php echo hemkind_icon( 'sparkle' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'Style first', 'hemkind' ); ?></h3><p><?php esc_html_e( 'Hidden magnets and seams mean nobody sees the adaptation unless you want them to.', 'hemkind' ); ?></p></div>
			<div class="value"><span class="value-icon tone-rose"><?php echo hemkind_icon( 'heart' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'Fair pricing', 'hemkind' ); ?></h3><p><?php esc_html_e( 'Adaptive details shouldn’t add a premium. See how we price on our pricing page.', 'hemkind' ); ?></p></div>
			<div class="value"><span class="value-icon tone-lilac"><?php echo hemkind_icon( 'return' ); // phpcs:ignore ?></span><h3><?php esc_html_e( 'Easy returns', 'hemkind' ); ?></h3><p><?php esc_html_e( 'Prepaid labels and courier pickup on request, because the post office isn’t easy for everyone.', 'hemkind' ); ?></p></div>
		</div>
	</div>
</section>

<section class="wrap newsletter" id="newsletter" aria-labelledby="news-title">
	<div>
		<span class="eyebrow"><?php esc_html_e( 'Join the Hemkind community', 'hemkind' ); ?></span>
		<h2 id="news-title"><?php esc_html_e( 'Get 15% off your first order', 'hemkind' ); ?></h2>
		<p><?php esc_html_e( 'Dressing tips from OTs, new adaptive styles and members-only offers. One email a fortnight, unsubscribe anytime.', 'hemkind' ); ?></p>
	</div>
	<?php
	/**
	 * Point the form at your email provider (Mailchimp, Klaviyo, MailPoet…):
	 * add_filter( 'hemkind_newsletter_action', fn() => 'https://…' );
	 */
	$hemkind_news_action = apply_filters( 'hemkind_newsletter_action', '' );
	?>
	<form class="newsletter-form" action="<?php echo esc_url( $hemkind_news_action ? $hemkind_news_action : '#' ); ?>" method="post"<?php echo $hemkind_news_action ? '' : ' data-hk-newsletter'; ?>>
		<label for="hk-news-email" class="screen-reader-text"><?php esc_html_e( 'Email address', 'hemkind' ); ?></label>
		<input id="hk-news-email" type="email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Your email address', 'hemkind' ); ?>" required>
		<?php do_action( 'hemkind_newsletter_fields' ); ?>
		<button type="submit" class="button button--accent"><?php esc_html_e( 'Sign up', 'hemkind' ); ?></button>
		<p class="newsletter-msg" role="status">
			<?php
			// phpcs:ignore WordPress.Security.NonceVerification
			$hemkind_sub = isset( $_GET['subscribed'] ) ? sanitize_key( $_GET['subscribed'] ) : '';
			// phpcs:ignore WordPress.Security.NonceVerification
			$hemkind_code = isset( $_GET['code'] ) ? strtoupper( sanitize_key( $_GET['code'] ) ) : '';
			if ( 'yes' === $hemkind_sub && $hemkind_code ) {
				/* translators: %s: coupon code */
				echo esc_html( sprintf( __( 'You’re on the list — welcome to Hemkind! Your 15%% code is %s (we’ve emailed it too).', 'hemkind' ), $hemkind_code ) );
			} elseif ( 'yes' === $hemkind_sub ) {
				esc_html_e( 'You’re on the list — welcome to Hemkind!', 'hemkind' );
			} elseif ( 'already' === $hemkind_sub ) {
				esc_html_e( 'You’re already subscribed — thank you!', 'hemkind' );
			} elseif ( 'unsubscribed' === $hemkind_sub ) {
				esc_html_e( 'You’ve been unsubscribed. You can sign up again any time.', 'hemkind' );
			} elseif ( 'invalid' === $hemkind_sub ) {
				esc_html_e( 'Please enter a valid email address.', 'hemkind' );
			}
			?>
		</p>
	</form>
</section>

<?php
get_footer();
