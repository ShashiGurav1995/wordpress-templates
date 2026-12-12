<?php
/**
 * Template Name: Pricing & fees
 *
 * @package Wyndwares
 */

get_header();

$wynd_core  = wyndwares_core();
$wynd_cur   = $wynd_core ? wynd_opt( 'currency' ) : '£';
$wynd_fee   = $wynd_core ? (float) wynd_opt( 'fee_percent' ) : 6;
$wynd_sfee  = $wynd_core ? (float) wynd_opt( 'studio_fee' ) : 9;
$wynd_spct  = $wynd_core ? (float) wynd_opt( 'studio_percent' ) : 3;
$wynd_money = static function ( $n ) use ( $wynd_core ) {
	return $wynd_core ? wynd_money( $n ) : '£' . number_format_i18n( $n, 2 );
};

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head">
		<div class="wrap">
			<?php wyndwares_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<div class="page-head__lead"><p><?php echo esc_html( get_the_excerpt() ); ?></p></div>
			<?php endif; ?>
		</div>
	</header>

	<div class="wrap">
		<section class="plans" aria-label="<?php esc_attr_e( 'Plans', 'wyndwares' ); ?>">
			<article class="plan">
				<h2><?php esc_html_e( 'Buyers', 'wyndwares' ); ?></h2>
				<p class="plan__price"><?php esc_html_e( 'Free', 'wyndwares' ); ?></p>
				<p class="plan__note"><?php esc_html_e( 'Always. You pay makers for what you buy, nothing more.', 'wyndwares' ); ?></p>
				<ul class="ticks" role="list">
					<li><?php esc_html_e( 'Browse, save and compare', 'wyndwares' ); ?></li>
					<li><?php esc_html_e( 'Message any maker', 'wyndwares' ); ?></li>
					<li><?php esc_html_e( 'Request, book and track orders', 'wyndwares' ); ?></li>
				</ul>
				<?php if ( $wynd_core ) : ?><a class="btn btn--ghost btn--wide" href="<?php echo esc_url( wynd_page_url( 'join' ) ); ?>"><?php esc_html_e( 'Create an account', 'wyndwares' ); ?></a><?php endif; ?>
			</article>
			<article class="plan plan--main">
				<h2><?php esc_html_e( 'Starter', 'wyndwares' ); ?></h2>
				<p class="plan__price"><?php echo esc_html( number_format_i18n( $wynd_fee, $wynd_fee == (int) $wynd_fee ? 0 : 1 ) ); ?>% <small><?php esc_html_e( 'per completed order', 'wyndwares' ); ?></small></p>
				<p class="plan__note"><?php esc_html_e( 'For makers. No monthly fee, no listing fees.', 'wyndwares' ); ?></p>
				<ul class="ticks" role="list">
					<li><?php esc_html_e( 'Unlimited listings and workshops', 'wyndwares' ); ?></li>
					<li><?php esc_html_e( 'Requests, quotes and seat booking', 'wyndwares' ); ?></li>
					<li><?php esc_html_e( 'Shop page, reviews and messaging', 'wyndwares' ); ?></li>
				</ul>
				<?php if ( $wynd_core ) : ?><a class="btn btn--primary btn--wide" href="<?php echo esc_url( wynd_page_url( 'join', array( 'as' => 'maker' ) ) ); ?>"><?php esc_html_e( 'Apply for a shop', 'wyndwares' ); ?></a><?php endif; ?>
			</article>
			<article class="plan">
				<h2><?php esc_html_e( 'Studio', 'wyndwares' ); ?></h2>
				<p class="plan__price"><?php echo esc_html( $wynd_money( $wynd_sfee ) ); ?> <small><?php /* translators: %s: percent */ echo esc_html( sprintf( __( 'a month + %s%%', 'wyndwares' ), number_format_i18n( $wynd_spct, $wynd_spct == (int) $wynd_spct ? 0 : 1 ) ) ); ?></small></p>
				<p class="plan__note"><?php esc_html_e( 'For busy shops and regular workshops.', 'wyndwares' ); ?></p>
				<ul class="ticks" role="list">
					<li><?php esc_html_e( 'Everything in Starter', 'wyndwares' ); ?></li>
					<li><?php esc_html_e( 'Lower commission on every order', 'wyndwares' ); ?></li>
					<li><?php esc_html_e( 'Switch back any month', 'wyndwares' ); ?></li>
				</ul>
				<?php if ( $wynd_core ) : ?><a class="btn btn--ghost btn--wide" href="<?php echo esc_url( wynd_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Ask to switch', 'wyndwares' ); ?></a><?php endif; ?>
			</article>
		</section>

		<section class="section calc" aria-labelledby="calc-title" data-fee-calc data-fee="<?php echo esc_attr( $wynd_fee ); ?>" data-studio-fee="<?php echo esc_attr( $wynd_sfee ); ?>" data-studio-pct="<?php echo esc_attr( $wynd_spct ); ?>" data-currency="<?php echo esc_attr( $wynd_cur ); ?>">
			<div class="calc__intro">
				<h2 id="calc-title"><?php esc_html_e( 'Work out your fees', 'wyndwares' ); ?></h2>
				<p><?php esc_html_e( 'Move the slider to your typical monthly sales, including workshop bookings.', 'wyndwares' ); ?></p>
				<label class="calc__label" for="calc-sales"><?php esc_html_e( 'Monthly sales', 'wyndwares' ); ?> <output for="calc-sales" data-calc-sales><?php echo esc_html( $wynd_money( 400 ) ); ?></output></label>
				<input id="calc-sales" type="range" min="0" max="3000" step="25" value="400" data-calc-input>
			</div>
			<dl class="calc__out">
				<div><dt><?php esc_html_e( 'On Starter you’d pay', 'wyndwares' ); ?></dt><dd data-calc-starter><?php echo esc_html( $wynd_money( 400 * $wynd_fee / 100 ) ); ?></dd></div>
				<div><dt><?php esc_html_e( 'On Studio you’d pay', 'wyndwares' ); ?></dt><dd data-calc-studio><?php echo esc_html( $wynd_money( $wynd_sfee + 400 * $wynd_spct / 100 ) ); ?></dd></div>
				<div class="calc__verdict"><dt class="screen-reader-text"><?php esc_html_e( 'Best plan', 'wyndwares' ); ?></dt><dd data-calc-verdict aria-live="polite"><?php esc_html_e( 'Starter is cheaper for you.', 'wyndwares' ); ?></dd></div>
			</dl>
		</section>

		<section class="section section--line faq" aria-labelledby="faq-title">
			<h2 id="faq-title"><?php esc_html_e( 'Fees, answered', 'wyndwares' ); ?></h2>
			<?php foreach ( wyndwares_faqs( 'pricing' ) as $wynd_f ) : ?>
				<details class="faq__item">
					<summary><?php echo esc_html( $wynd_f[0] ); ?></summary>
					<p><?php echo esc_html( $wynd_f[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</section>

		<?php if ( get_the_content() ) : ?>
			<div class="prose section section--flush"><?php the_content(); ?></div>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
