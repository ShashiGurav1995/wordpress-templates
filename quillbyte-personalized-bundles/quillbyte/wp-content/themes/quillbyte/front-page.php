<?php
/**
 * Home page.
 *
 * @package Quillbyte
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$has_wc    = class_exists( 'WooCommerce' );
$occasions = quillbyte_occasions();
$formats   = quillbyte_formats();
$from      = quillbyte_format_from_prices();
$sample    = __( 'Their name', 'quillbyte' );
$lines     = array(
	'birthday'     => __( 'Happy birthday. Press play.', 'quillbyte' ),
	'wedding'      => __( 'On your wedding day. Press play.', 'quillbyte' ),
	'new-baby'     => __( 'Welcome to the world. Press play.', 'quillbyte' ),
	'anniversary'  => __( 'Still you, every year. Press play.', 'quillbyte' ),
	'graduation'   => __( 'You did it. Press play.', 'quillbyte' ),
	'remembrance'  => __( 'Always with us. Press play.', 'quillbyte' ),
	'just-because' => __( 'Thinking of you. Press play.', 'quillbyte' ),
);
?>

<section class="hero" aria-labelledby="hero-title">
	<div class="container hero__grid">
		<div class="hero__copy">
			<h1 id="hero-title"><?php echo esc_html( quillbyte_opt( 'hero_title' ) ); ?></h1>
			<p class="hero__lede"><?php echo esc_html( quillbyte_opt( 'hero_text' ) ); ?></p>

			<form class="hero-form" action="<?php echo esc_url( quillbyte_shop_url() ); ?>" method="get" data-hero-form>
				<p class="hero-form__field">
					<label for="hero-for"><?php esc_html_e( 'Who is it for?', 'quillbyte' ); ?></label>
					<input id="hero-for" type="text" name="for" maxlength="30" autocomplete="off" placeholder="<?php esc_attr_e( 'Type their name', 'quillbyte' ); ?>" data-hero-name>
				</p>
				<p class="hero-form__field">
					<label for="hero-occasion"><?php esc_html_e( 'What for?', 'quillbyte' ); ?></label>
					<select id="hero-occasion" name="occasion" data-hero-occasion>
						<option value=""><?php esc_html_e( 'Any occasion', 'quillbyte' ); ?></option>
						<?php foreach ( $occasions as $slug => $occ ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>" data-line="<?php echo esc_attr( isset( $lines[ $slug ] ) ? $lines[ $slug ] : '' ); ?>"><?php echo esc_html( $occ[0] ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<button class="button button--foil button--lg" type="submit" data-hero-submit><?php esc_html_e( 'Find a bundle', 'quillbyte' ); ?></button>
			</form>
			<p class="hero__proof"><?php quillbyte_the_icon( 'pen' ); ?><?php esc_html_e( 'Free proof on every keepsake. Nothing is made until you approve it.', 'quillbyte' ); ?></p>
		</div>

		<div class="hero__stage" aria-hidden="true">
			<div class="stage-half stage-half--hold">
				<span class="stage-label"><?php esc_html_e( 'The half you hold', 'quillbyte' ); ?></span>
				<div class="stage-print">
					<svg class="stage-print__wave" viewBox="0 0 240 60" preserveAspectRatio="none">
						<?php
						$bars = array( 12, 26, 40, 22, 50, 34, 18, 44, 56, 30, 14, 38, 52, 24, 46, 20, 36, 54, 28, 16, 42, 32, 48, 22, 12, 30, 44, 18, 38, 26 );
						foreach ( $bars as $i => $h ) {
							printf( '<rect x="%1$d" y="%2$d" width="4" height="%3$d" rx="2"/>', 4 + $i * 8, (int) ( 30 - $h / 2 ), (int) $h );
						}
						?>
					</svg>
					<p class="stage-print__name" data-hero-out><?php echo esc_html( $sample ); ?></p>
					<p class="stage-print__line" data-hero-occasion-out data-default="<?php esc_attr_e( 'Press play on the back.', 'quillbyte' ); ?>"><?php esc_html_e( 'Press play on the back.', 'quillbyte' ); ?></p>
				</div>
			</div>
			<div class="stage-half stage-half--play">
				<span class="stage-label"><?php esc_html_e( 'The half they play', 'quillbyte' ); ?></span>
				<div class="stage-phone">
					<span class="stage-phone__notch"></span>
					<p class="stage-phone__from"><?php esc_html_e( 'A message for', 'quillbyte' ); ?></p>
					<p class="stage-phone__name" data-hero-out><?php echo esc_html( $sample ); ?></p>
					<span class="stage-phone__play"><?php quillbyte_the_icon( 'play' ); ?></span>
					<span class="stage-phone__bar"><span></span></span>
					<p class="stage-phone__time">0:12 / 0:48</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section occasions" aria-labelledby="occasions-title">
	<div class="container">
		<div class="section-head">
			<h2 id="occasions-title"><?php esc_html_e( 'Shop by occasion', 'quillbyte' ); ?></h2>
			<a class="text-link" href="<?php echo esc_url( quillbyte_shop_url() ); ?>"><?php esc_html_e( 'All bundles', 'quillbyte' ); ?></a>
		</div>
		<ul class="occasion-grid">
			<?php foreach ( $occasions as $slug => $occ ) : ?>
				<?php $n = quillbyte_occasion_count( $slug ); ?>
				<li>
					<a class="occasion-tile" href="<?php echo esc_url( quillbyte_occasion_url( $slug ) ); ?>">
						<span class="occasion-tile__icon"><?php quillbyte_the_icon( $occ[2] ); ?></span>
						<strong><?php echo esc_html( $occ[0] ); ?></strong>
						<span><?php echo esc_html( $occ[1] ); ?></span>
						<?php if ( $n ) : ?>
							<?php /* translators: %d: number of bundles */ ?>
							<small><?php echo esc_html( sprintf( _n( '%d bundle', '%d bundles', $n, 'quillbyte' ), $n ) ); ?></small>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="section steps" aria-labelledby="steps-title">
	<div class="container">
		<h2 id="steps-title"><?php esc_html_e( 'From your words to their doorstep', 'quillbyte' ); ?></h2>
		<ol class="step-list">
			<li>
				<strong><?php esc_html_e( 'Personalise it', 'quillbyte' ); ?></strong>
				<p><?php esc_html_e( 'Add their name, the date and your message. Record a voice note or upload a video for the digital half.', 'quillbyte' ); ?></p>
			</li>
			<li>
				<strong><?php esc_html_e( 'Approve the proof', 'quillbyte' ); ?></strong>
				<p><?php esc_html_e( 'A designer emails your proof within 1 working day. Ask for changes as often as you need.', 'quillbyte' ); ?></p>
			</li>
			<li>
				<strong><?php esc_html_e( 'The studio makes it', 'quillbyte' ); ?></strong>
				<p><?php esc_html_e( 'Printed, bound or engraved by hand, gift boxed and shipped tracked.', 'quillbyte' ); ?></p>
			</li>
			<li>
				<strong><?php esc_html_e( 'The digital half lands on the day', 'quillbyte' ); ?></strong>
				<p><?php esc_html_e( 'We email it to them at 9am on the date you pick, so it arrives even if the parcel is early.', 'quillbyte' ); ?></p>
			</li>
		</ol>
	</div>
</section>

<?php if ( $has_wc ) : ?>
	<?php
	$featured = wc_get_featured_product_ids();
	$atts     = $featured ? 'limit="6" columns="3" visibility="featured"' : 'limit="6" columns="3" orderby="popularity"';
	?>
	<section class="section featured" aria-labelledby="featured-title">
		<div class="container">
			<div class="section-head">
				<h2 id="featured-title"><?php esc_html_e( 'Bundles people come back for', 'quillbyte' ); ?></h2>
				<a class="text-link" href="<?php echo esc_url( quillbyte_shop_url() ); ?>"><?php esc_html_e( 'Shop all bundles', 'quillbyte' ); ?></a>
			</div>
			<?php echo do_shortcode( '[products ' . $atts . ']' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</section>
<?php endif; ?>

<section class="section halves-band" aria-labelledby="halves-title">
	<div class="container">
		<div class="halves-band__intro">
			<h2 id="halves-title"><?php esc_html_e( 'Two halves, one gift', 'quillbyte' ); ?></h2>
			<p><?php esc_html_e( 'The paper, wood or cloth is made to last on a shelf. The digital half is made to be passed around: a voice they can replay, a video for the family chat, a page with every photo. Each keepsake carries a printed code or a tap tag that opens it.', 'quillbyte' ); ?></p>
		</div>
		<ul class="category-grid">
			<?php foreach ( quillbyte_default_categories() as $slug => $cat ) : ?>
				<li>
					<a class="category-card" href="<?php echo esc_url( quillbyte_category_url( $slug ) ); ?>">
						<?php echo quillbyte_art( $cat[2] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<strong><?php echo esc_html( $cat[0] ); ?></strong>
						<span><?php echo esc_html( $cat[1] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="section formats" aria-labelledby="formats-title">
	<div class="container">
		<div class="section-head">
			<h2 id="formats-title"><?php esc_html_e( 'Pick how much to hold', 'quillbyte' ); ?></h2>
			<a class="text-link" href="<?php echo esc_url( quillbyte_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Full pricing', 'quillbyte' ); ?></a>
		</div>
		<ul class="format-grid">
			<?php foreach ( $formats as $slug => $fmt ) : ?>
				<li class="format-card format-card--<?php echo esc_attr( $slug ); ?>">
					<h3><?php echo esc_html( $fmt[0] ); ?></h3>
					<p><?php echo esc_html( $fmt[1] ); ?></p>
					<?php if ( null !== $from[ $slug ] ) : ?>
						<?php /* translators: %s: price */ ?>
						<p class="format-card__price"><?php echo esc_html( sprintf( __( 'From %s', 'quillbyte' ), quillbyte_money( $from[ $slug ] ) ) ); ?></p>
					<?php endif; ?>
					<a class="button button--ghost" href="<?php echo esc_url( add_query_arg( 'format', $slug, quillbyte_shop_url() ) ); ?>">
						<?php /* translators: %s: format name */ ?>
						<?php echo esc_html( sprintf( __( 'Shop %s', 'quillbyte' ), strtolower( $fmt[0] ) ) ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="formats__compare"><?php quillbyte_the_icon( 'columns' ); ?><a href="<?php echo esc_url( quillbyte_page_url( 'compare' ) ); ?>"><?php esc_html_e( 'Compare bundles side by side', 'quillbyte' ); ?></a></p>
	</div>
</section>

<section class="section studio-band" aria-labelledby="studio-title">
	<div class="container studio-band__grid">
		<div>
			<h2 id="studio-title"><?php esc_html_e( 'Stuck on the words? Talk to the Design Studio.', 'quillbyte' ); ?></h2>
			<p><?php esc_html_e( 'Book a free 20-minute call and a designer will help with wording, photos and which bundle fits. Need a clean recording? Book a voice session and we record it with you.', 'quillbyte' ); ?></p>
			<p class="button-row">
				<a class="button button--foil" href="<?php echo esc_url( add_query_arg( 'session', 'design', quillbyte_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Book a free design call', 'quillbyte' ); ?></a>
				<a class="button button--ghost-light" href="<?php echo esc_url( add_query_arg( 'session', 'voice', quillbyte_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Book a voice session', 'quillbyte' ); ?></a>
			</p>
		</div>
		<ul class="studio-band__list">
			<li><?php quillbyte_the_icon( 'video' ); ?><span><?php esc_html_e( 'Video call or in the studio, Monday to Saturday', 'quillbyte' ); ?></span></li>
			<li><?php quillbyte_the_icon( 'wave' ); ?><span><?php esc_html_e( 'Voice sessions cleaned up and ready for any bundle', 'quillbyte' ); ?></span></li>
			<li><?php quillbyte_the_icon( 'heart' ); ?><span><?php esc_html_e( 'Group gift planning: collect messages from everyone', 'quillbyte' ); ?></span></li>
		</ul>
	</div>
</section>

<?php
$reviews = $has_wc ? get_comments(
	array(
		'post_type'  => 'product',
		'status'     => 'approve',
		'type'       => 'review',
		'number'     => 3,
		'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => 'rating',
				'value'   => 4,
				'compare' => '>=',
				'type'    => 'NUMERIC',
			),
		),
	)
) : array();
?>
<?php if ( $reviews ) : ?>
	<section class="section home-reviews" aria-labelledby="reviews-title">
		<div class="container">
			<div class="section-head">
				<h2 id="reviews-title"><?php esc_html_e( 'What it was like to open one', 'quillbyte' ); ?></h2>
				<a class="text-link" href="<?php echo esc_url( quillbyte_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'Read all reviews', 'quillbyte' ); ?></a>
			</div>
			<ul class="review-grid">
				<?php foreach ( $reviews as $review ) : ?>
					<li class="review-card">
						<?php echo quillbyte_stars( (int) get_comment_meta( $review->comment_ID, 'rating', true ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<blockquote><p><?php echo esc_html( wp_trim_words( $review->comment_content, 40 ) ); ?></p></blockquote>
						<p class="review-card__by">
							<strong><?php echo esc_html( $review->comment_author ); ?></strong>
							<a href="<?php echo esc_url( get_permalink( $review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $review->comment_post_ID ) ); ?></a>
						</p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<section class="section promise-strip" aria-labelledby="promise-title">
	<div class="container">
		<h2 id="promise-title" class="screen-reader-text"><?php esc_html_e( 'Our promise', 'quillbyte' ); ?></h2>
		<ul class="promise-grid">
			<li><?php quillbyte_the_icon( 'pen' ); ?><strong><?php esc_html_e( 'Free proofs', 'quillbyte' ); ?></strong><span><?php esc_html_e( 'See it before it is made.', 'quillbyte' ); ?></span></li>
			<li><?php quillbyte_the_icon( 'refresh' ); ?><strong><?php esc_html_e( 'Free reprints', 'quillbyte' ); ?></strong><span><?php esc_html_e( 'Our mistake, our cost.', 'quillbyte' ); ?></span></li>
			<li><?php quillbyte_the_icon( 'calendar' ); ?><strong><?php esc_html_e( 'On-the-day delivery', 'quillbyte' ); ?></strong><span><?php esc_html_e( 'Digital halves sent at 9am.', 'quillbyte' ); ?></span></li>
			<li><?php quillbyte_the_icon( 'shield' ); ?><strong><?php esc_html_e( 'Kept for 10 years', 'quillbyte' ); ?></strong><span><?php esc_html_e( 'Files stay in your account.', 'quillbyte' ); ?></span></li>
		</ul>
		<p class="promise-strip__link"><a class="text-link" href="<?php echo esc_url( quillbyte_page_url( 'promise' ) ); ?>"><?php esc_html_e( 'Read the Quillbyte promise', 'quillbyte' ); ?></a></p>
	</div>
</section>

<?php
$posts = get_posts(
	array(
		'numberposts'      => 3,
		'post_status'      => 'publish',
		'suppress_filters' => false,
	)
);
?>
<?php if ( $posts ) : ?>
	<section class="section journal" aria-labelledby="journal-title">
		<div class="container">
			<div class="section-head">
				<h2 id="journal-title"><?php esc_html_e( 'From the journal', 'quillbyte' ); ?></h2>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All stories', 'quillbyte' ); ?></a>
				<?php endif; ?>
			</div>
			<div class="post-grid">
				<?php
				global $post;
				foreach ( $posts as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride
					setup_postdata( $post );
					get_template_part( 'template-parts/post-card' );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
