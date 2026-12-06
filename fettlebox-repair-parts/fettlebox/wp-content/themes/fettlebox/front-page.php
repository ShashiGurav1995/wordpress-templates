<?php
/**
 * Home page.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// A static "latest posts" front page falls back to the blog list.
if ( 'posts' === get_option( 'show_on_front' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();

$fb_has_wc   = class_exists( 'WooCommerce' );
$fb_apps     = fettlebox_appliances();
$fb_symptoms = taxonomy_exists( 'fb_symptom' ) ? get_terms(
	array(
		'taxonomy'   => 'fb_symptom',
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 10,
	)
) : array();
$fb_totals   = function_exists( 'fettlebox_core_review_totals' ) ? fettlebox_core_review_totals() : null;
$fb_types    = function_exists( 'fettlebox_core_booking_types' ) ? fettlebox_core_booking_types() : array();
?>

<section class="hero section--grid">
	<div class="wrap">
		<div class="hero__copy">
			<p class="hero__kicker"><?php fettlebox_the_icon( 'wrench' ); ?><?php echo esc_html( fettlebox_opt( 'hero_eyebrow' ) ); ?></p>
			<h1><?php echo esc_html( fettlebox_opt( 'hero_title' ) ); ?></h1>
			<p class="lede"><?php echo esc_html( fettlebox_opt( 'hero_text' ) ); ?></p>
			<?php get_template_part( 'template-parts/model-finder', null, array( 'id' => 'hero' ) ); ?>
			<ul class="hero__proof">
				<li><?php fettlebox_the_icon( 'shield' ); ?><?php esc_html_e( 'Wrong part? We pay the return', 'fettlebox' ); ?></li>
				<li><?php fettlebox_the_icon( 'video' ); ?><?php esc_html_e( 'Free 15-min fit-check call', 'fettlebox' ); ?></li>
				<li><?php fettlebox_the_icon( 'return' ); ?><?php esc_html_e( '365-day returns', 'fettlebox' ); ?></li>
			</ul>
		</div>
		<div class="hero__art">
			<?php echo fettlebox_hero_art(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
		</div>
	</div>
</section>

<?php if ( $fb_apps ) : ?>
	<section class="section">
		<div class="wrap">
			<div class="section__head">
				<h2><?php esc_html_e( 'What needs fixing?', 'fettlebox' ); ?></h2>
				<a class="section__link" href="<?php echo esc_url( fettlebox_shop_url() ); ?>"><?php esc_html_e( 'Browse all parts', 'fettlebox' ); ?></a>
			</div>
			<ul class="appliances">
				<?php
				foreach ( $fb_apps as $fb_term ) :
					$fb_thumb = (int) get_term_meta( $fb_term->term_id, 'thumbnail_id', true );
					?>
					<li>
						<a class="appliance" href="<?php echo esc_url( get_term_link( $fb_term ) ); ?>">
							<span class="appliance__img">
								<?php
								if ( $fb_thumb ) {
									echo wp_get_attachment_image( $fb_thumb, 'woocommerce_thumbnail', false, array( 'alt' => '' ) );
								} else {
									fettlebox_the_icon( fettlebox_appliance_icon( $fb_term ) );
								}
								?>
							</span>
							<span class="appliance__body">
								<span class="appliance__name"><?php echo esc_html( $fb_term->name ); ?></span>
								<?php /* translators: %s: number of parts */ ?>
								<span class="appliance__count"><?php echo esc_html( sprintf( _n( '%s part', '%s parts', $fb_term->count, 'fettlebox' ), number_format_i18n( $fb_term->count ) ) ); ?></span>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( $fb_symptoms && ! is_wp_error( $fb_symptoms ) ) : ?>
	<section class="section section--blue">
		<div class="wrap">
			<div class="section__head">
				<h2><?php esc_html_e( 'No model number to hand? Start with the symptom', 'fettlebox' ); ?></h2>
			</div>
			<ul class="symptoms">
				<?php foreach ( $fb_symptoms as $fb_s ) : ?>
					<li><a href="<?php echo esc_url( get_term_link( $fb_s ) ); ?>"><?php echo esc_html( $fb_s->name ); ?> <small><?php echo esc_html( number_format_i18n( $fb_s->count ) ); ?></small></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<section class="section">
	<div class="wrap">
		<div class="section__head">
			<h2><?php esc_html_e( 'How a repair goes', 'fettlebox' ); ?></h2>
		</div>
		<ol class="steps">
			<li>
				<h3><?php esc_html_e( 'Read the label', 'fettlebox' ); ?></h3>
				<p><?php esc_html_e( 'Type the model number from the sticker inside the door or lid. We hide every part that does not fit it.', 'fettlebox' ); ?></p>
			</li>
			<li>
				<h3><?php esc_html_e( 'Get the exact part', 'fettlebox' ); ?></h3>
				<?php /* translators: %s: cut-off time */ ?>
				<p><?php echo esc_html( sprintf( __( 'Order by %s and it ships the same day, with the install guide in your confirmation email.', 'fettlebox' ), fettlebox_opt( 'cutoff' ) ) ); ?></p>
			</li>
			<li>
				<h3><?php esc_html_e( 'Fix it, with backup', 'fettlebox' ); ?></h3>
				<p><?php esc_html_e( 'Follow the step-by-step guide. If you get stuck, a technician can talk you through it on video.', 'fettlebox' ); ?></p>
			</li>
		</ol>
	</div>
</section>

<?php if ( $fb_has_wc ) : ?>
	<section class="section section--blue">
		<div class="wrap">
			<div class="section__head">
				<h2><?php esc_html_e( 'Parts people fit most', 'fettlebox' ); ?></h2>
				<a class="section__link" href="<?php echo esc_url( fettlebox_shop_url() ); ?>"><?php esc_html_e( 'See every part', 'fettlebox' ); ?></a>
			</div>
			<?php echo do_shortcode( '[products limit="8" columns="4" orderby="popularity"]' ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $fb_types && fettlebox_page_url( 'booking' ) ) : ?>
	<section class="section section--ink">
		<div class="wrap help-band">
			<div>
				<h2><?php esc_html_e( 'A technician on video, when you need one', 'fettlebox' ); ?></h2>
				<p class="lede" style="color:#c9d1d8"><?php esc_html_e( 'Show us the label and the broken part. We confirm the part number before you buy, or talk you through the whole repair.', 'fettlebox' ); ?></p>
				<ul>
					<?php
					$fb_icons = array( 'fit-check' => 'check', 'guided' => 'video', 'fixer' => 'wrench' );
					foreach ( $fb_types as $fb_key => $fb_t ) :
						?>
						<li>
							<?php fettlebox_the_icon( isset( $fb_icons[ $fb_key ] ) ? $fb_icons[ $fb_key ] : 'info' ); ?>
							<div><strong><?php echo esc_html( $fb_t['label'] ); ?></strong><span><?php echo esc_html( $fb_t['desc'] ); ?></span></div>
							<span class="price"><?php echo $fb_t['price'] > 0 ? esc_html( ( 'fixer' === $fb_key ? __( 'from ', 'fettlebox' ) : '' ) . fettlebox_core_money( $fb_t['price'] ) ) : esc_html__( 'Free', 'fettlebox' ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<a class="btn btn--primary" href="<?php echo esc_url( fettlebox_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a call', 'fettlebox' ); ?></a>
			</div>
			<div class="help-band__img">
				<?php
				$fb_pages   = get_option( 'fettlebox_pages', array() );
				$fb_booking = ! empty( $fb_pages['booking'] ) ? (int) $fb_pages['booking'] : 0;
				if ( $fb_booking && has_post_thumbnail( $fb_booking ) ) {
					echo get_the_post_thumbnail( $fb_booking, 'large' );
				} else {
					echo fettlebox_part_art( 'belt', 'AW-8541' ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section">
	<div class="wrap trust">
		<div class="trust__item">
			<?php fettlebox_the_icon( 'shield' ); ?>
			<h3><?php esc_html_e( 'The fit guarantee', 'fettlebox' ); ?></h3>
			<p><?php esc_html_e( 'If a part we matched to your model number does not fit, we pay the return shipping and send the right one free.', 'fettlebox' ); ?></p>
			<?php if ( fettlebox_page_url( 'guarantee' ) ) : ?>
				<a href="<?php echo esc_url( fettlebox_page_url( 'guarantee' ) ); ?>"><?php esc_html_e( 'Read the guarantee', 'fettlebox' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="trust__item">
			<?php fettlebox_the_icon( 'star' ); ?>
			<?php if ( $fb_totals && $fb_totals['count'] ) : ?>
				<span class="trust__big"><?php echo esc_html( number_format_i18n( $fb_totals['avg'], 1 ) ); ?>/5</span>
				<?php if ( null !== $fb_totals['fixed_pct'] ) : ?>
					<?php /* translators: 1: percent, 2: review count */ ?>
					<p><?php echo esc_html( sprintf( __( '%1$d%% of reviewers say the part fixed it, across %2$s reviews.', 'fettlebox' ), $fb_totals['fixed_pct'], number_format_i18n( $fb_totals['count'] ) ) ); ?></p>
				<?php else : ?>
					<?php /* translators: %s: review count */ ?>
					<p><?php echo esc_html( sprintf( _n( 'From %s review.', 'From %s reviews.', $fb_totals['count'], 'fettlebox' ), number_format_i18n( $fb_totals['count'] ) ) ); ?></p>
				<?php endif; ?>
			<?php else : ?>
				<h3><?php esc_html_e( 'Did it fix it?', 'fettlebox' ); ?></h3>
				<p><?php esc_html_e( 'Every review asks whether the part actually solved the problem, so you can see which parts work.', 'fettlebox' ); ?></p>
			<?php endif; ?>
			<?php if ( fettlebox_page_url( 'reviews' ) ) : ?>
				<a href="<?php echo esc_url( fettlebox_page_url( 'reviews' ) ); ?>"><?php esc_html_e( 'Read the reviews', 'fettlebox' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="trust__item">
			<?php fettlebox_the_icon( 'leaf' ); ?>
			<h3><?php esc_html_e( 'Repair beats replace', 'fettlebox' ); ?></h3>
			<?php echo shortcode_exists( 'fettlebox_impact' ) ? do_shortcode( '[fettlebox_impact]' ) : ''; ?>
			<?php if ( fettlebox_page_url( 'pricing' ) ) : ?>
				<a href="<?php echo esc_url( fettlebox_page_url( 'pricing' ) . '#calculator' ); ?>"><?php esc_html_e( 'Should you repair or replace?', 'fettlebox' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
$fb_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $fb_posts->have_posts() ) :
	?>
	<section class="section section--rule">
		<div class="wrap">
			<div class="section__head">
				<h2><?php esc_html_e( 'Repair guides', 'fettlebox' ); ?></h2>
				<?php if ( get_option( 'page_for_posts' ) ) : ?>
					<a class="section__link" href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All guides', 'fettlebox' ); ?></a>
				<?php endif; ?>
			</div>
			<div class="posts">
				<?php
				while ( $fb_posts->have_posts() ) {
					$fb_posts->the_post();
					get_template_part( 'template-parts/post-card' );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part( 'template-parts/newsletter', null, array( 'source' => 'home' ) );
get_footer();
