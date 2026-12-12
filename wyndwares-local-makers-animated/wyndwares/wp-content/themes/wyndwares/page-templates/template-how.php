<?php
/**
 * Template Name: How it works
 *
 * @package Wyndwares
 */

get_header();

$wynd_core = wyndwares_core();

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
		<section class="section section--flush" aria-labelledby="buyers-title">
			<h2 id="buyers-title"><?php esc_html_e( 'Buying and booking', 'wyndwares' ); ?></h2>
			<ol class="steps">
				<li class="step"><h3><?php esc_html_e( 'Search close to home', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Filter by craft, neighbourhood, price and how you want to get it. Save anything you like with the heart.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'Ask the maker', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Questions about size, colour or timing go straight to the maker’s inbox. Replies arrive in your dashboard and by email.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'Send a request', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Request to buy, request a quote for a commission, or request a workshop seat. You aren’t charged anything.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'The maker confirms', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Once they accept, you see their collection address and how to pay. For commissions they send the final price first.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'Collect, pay and review', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Collect it, have it hand-delivered or posted, or go to the class. When it’s complete you can leave a review.', 'wyndwares' ); ?></p></li>
			</ol>
		</section>

		<section class="section section--line" aria-labelledby="makers-title">
			<h2 id="makers-title"><?php esc_html_e( 'Selling and teaching', 'wyndwares' ); ?></h2>
			<ol class="steps">
				<li class="step"><h3><?php esc_html_e( 'Apply for a shop', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Tell us what you make and where. A moderator reads every application, usually within two working days.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'List your work', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Add ready-made pieces with stock, made-to-order work with lead times, or workshops with dates and seat limits.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'Accept requests that suit you', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Nothing is sold until you accept, so you’re never caught out by stock or a full kiln. Decline with a note if you can’t do it.', 'wyndwares' ); ?></p></li>
				<li class="step"><h3><?php esc_html_e( 'Get verified', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Show us your workshop and you get the verified badge, and your new listings go live without waiting for review.', 'wyndwares' ); ?></p></li>
			</ol>
		</section>

		<section class="section section--line trust" aria-labelledby="mod-title">
			<div class="trust__intro">
				<h2 id="mod-title"><?php esc_html_e( 'How we keep it local and handmade', 'wyndwares' ); ?></h2>
				<p><?php esc_html_e( 'A small moderation team reads applications, checks first listings, and answers every report.', 'wyndwares' ); ?></p>
				<a class="link-more" href="<?php echo esc_url( wyndwares_page_url( 'trust-safety' ) ); ?>"><?php esc_html_e( 'Read the marketplace rules', 'wyndwares' ); ?></a>
			</div>
			<ul class="trust__list" role="list">
				<li><?php echo wyndwares_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><div><h3><?php esc_html_e( 'New shops wait for approval', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Resellers and drop-shippers are turned away.', 'wyndwares' ); ?></p></div></li>
				<li><?php echo wyndwares_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><div><h3><?php esc_html_e( 'Unverified makers’ listings are checked', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Each listing is read before it appears in search.', 'wyndwares' ); ?></p></div></li>
				<li><?php echo wyndwares_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><div><h3><?php esc_html_e( 'Reviews need a completed order', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Reviews with links are held for a moderator.', 'wyndwares' ); ?></p></div></li>
				<li><?php echo wyndwares_icon( 'chat' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><div><h3><?php esc_html_e( '“Report this” on every page', 'wyndwares' ); ?></h3><p><?php esc_html_e( 'Reports are private and go straight to the moderation queue.', 'wyndwares' ); ?></p></div></li>
			</ul>
		</section>

		<section class="section section--line faq" aria-labelledby="faq-title">
			<h2 id="faq-title"><?php esc_html_e( 'Common questions', 'wyndwares' ); ?></h2>
			<?php foreach ( wyndwares_faqs( 'how' ) as $wynd_f ) : ?>
				<details class="faq__item">
					<summary><?php echo esc_html( $wynd_f[0] ); ?></summary>
					<p><?php echo esc_html( $wynd_f[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</section>

		<?php if ( get_the_content() ) : ?>
			<div class="prose section section--flush"><?php the_content(); ?></div>
		<?php endif; ?>

		<?php if ( $wynd_core ) : ?>
			<p class="section section--flush center-row">
				<a class="btn btn--primary" href="<?php echo esc_url( wynd_browse_url() ); ?>"><?php esc_html_e( 'Start browsing', 'wyndwares' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( wynd_page_url( 'join' ) ); ?>"><?php esc_html_e( 'Create a free account', 'wyndwares' ); ?></a>
			</p>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
