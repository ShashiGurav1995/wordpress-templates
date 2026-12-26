<?php
/**
 * Home page.
 *
 * @package Nearvein
 */

get_header();
?>
<section class="hero">
	<div class="hero__text">
		<h1><?php nearvein_e( 'hero_title' ); ?></h1>
		<p><?php nearvein_e( 'hero_text' ); ?></p>
		<p class="hero__do"><a class="btn btn--light" href="<?php echo esc_url( nearvein_url( 'book' ) ); ?>"><?php nearvein_e( 'hero_cta' ); ?></a> <a href="<?php echo esc_url( nearvein_url( 'eligible' ) ); ?>"><?php nearvein_e( 'hero_cta2' ); ?></a></p>
	</div>
	<figure class="hero__pic"><?php nearvein_photo( 'hero_photo', 'bag', __( 'A blood bag with its line running down out of the picture', 'nearvein' ), '(max-width: 900px) 100vw, 46vw', false ); ?></figure>
</section>
<section class="finder">
	<svg class="finder__line" viewBox="0 0 1000 170" preserveAspectRatio="none" aria-hidden="true"><path d="M724 0 C724 90 700 100 560 104 S90 96 78 170" vector-effect="non-scaling-stroke"/></svg>
	<div class="wrap">
		<h2><?php nearvein_e( 'match_title' ); ?></h2>
		<?php get_template_part( 'parts/match' ); ?>
		<p class="finder__note"><?php nearvein_e( 'match_note' ); ?></p>
	</div>
</section>

<?php if ( nearvein_portal() ) : ?>
<section class="board">
	<div class="wrap">
		<div class="lead"><h2><?php nearvein_e( 'needs_title' ); ?></h2><p><?php nearvein_e( 'needs_text' ); ?></p></div>
		<div class="cards cards--resource">
			<?php
			$nearvein_needs = nearvein_needs( 'Need', 5 );
			foreach ( $nearvein_needs as $nearvein_item ) {
				cpk_card( $nearvein_item->ID );
			}
			?>
		</div>
		<?php if ( ! $nearvein_needs ) : ?>
			<p><?php esc_html_e( 'No centre has posted a need right now. Regular donors keep it that way, so a booked slot still helps.', 'nearvein' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="when">
	<figure class="when__pic"><?php nearvein_photo( 'date_photo', 'arm', __( 'A donor squeezes a ball while a line runs from the arm', 'nearvein' ), '(max-width: 900px) 100vw, 50vw' ); ?></figure>
	<div class="when__in"><h2><?php nearvein_e( 'date_title' ); ?></h2><p><?php nearvein_e( 'date_text' ); ?></p><?php get_template_part( 'parts/datecheck' ); ?></div>
</section>

<?php if ( nearvein_portal() ) : ?>
<section class="wrap block">
	<div class="lead"><h2><?php nearvein_e( 'drives_title' ); ?></h2><p><a href="<?php echo esc_url( nearvein_url( 'cpk_resource', array( 'about' => 'drives' ) ) ); ?>"><?php esc_html_e( 'See all drives', 'nearvein' ); ?></a></p></div>
	<div class="cards cards--resource">
		<?php
		foreach ( nearvein_needs( 'Drive', 4 ) as $nearvein_item ) {
			cpk_card( $nearvein_item->ID );
		}
		?>
	</div>
</section>
<?php endif; ?>

<section class="visit" data-visit>
	<div class="wrap">
		<h2><?php nearvein_e( 'visit_title' ); ?></h2>
		<ol style="--n:4">
			<li style="--w:10"><strong><?php esc_html_e( '10 min', 'nearvein' ); ?></strong><h3><?php esc_html_e( 'Sign in', 'nearvein' ); ?></h3><p><?php esc_html_e( 'Show an ID. Your screening answers are already there if you filled them in.', 'nearvein' ); ?></p></li>
			<li style="--w:15"><strong><?php esc_html_e( '15 min', 'nearvein' ); ?></strong><h3><?php esc_html_e( 'Health check', 'nearvein' ); ?></h3><p><?php esc_html_e( 'Haemoglobin, blood pressure, pulse and weight.', 'nearvein' ); ?></p></li>
			<li style="--w:10"><strong><?php esc_html_e( '10 min', 'nearvein' ); ?></strong><h3><?php esc_html_e( 'Donation', 'nearvein' ); ?></h3><p><?php esc_html_e( 'You lie back while the bag fills.', 'nearvein' ); ?></p></li>
			<li style="--w:20"><strong><?php esc_html_e( '20 min', 'nearvein' ); ?></strong><h3><?php esc_html_e( 'Rest', 'nearvein' ); ?></h3><p><?php esc_html_e( 'Drink something and leave when you feel steady.', 'nearvein' ); ?></p></li>
		</ol>
	</div>
</section>

<?php if ( nearvein_portal() ) : ?>
<section class="wrap block">
	<div class="lead"><h2><?php esc_html_e( 'Blood centres nearby', 'nearvein' ); ?></h2><p><a href="<?php echo esc_url( nearvein_url( 'cpk_provider' ) ); ?>"><?php esc_html_e( 'See all blood centres', 'nearvein' ); ?></a></p></div>
	<div class="cards cards--provider">
		<?php
		foreach ( nearvein_items( 'cpk_provider', 3 ) as $nearvein_item ) {
			cpk_card( $nearvein_item->ID );
		}
		?>
	</div>
</section>
<section class="desk"><div class="wrap desk__in"><h2><?php esc_html_e( 'For the people who keep it moving', 'nearvein' ); ?></h2>
	<dl>
		<div><dt><?php esc_html_e( 'Blood centres', 'nearvein' ); ?></dt><dd><?php esc_html_e( 'Set slots and places, post a need with its closing date, and read screening answers donors chose to share.', 'nearvein' ); ?></dd></div>
		<div><dt><?php esc_html_e( 'Coordinators', 'nearvein' ); ?></dt><dd><?php esc_html_e( 'See every request that waits for an answer, message donors and pair drives with centres.', 'nearvein' ); ?></dd></div>
		<div><dt><?php esc_html_e( 'Donors', 'nearvein' ); ?></dt><dd><?php esc_html_e( 'Keep bookings, reminders and consents in one account. Withdraw a consent and the answers go with it.', 'nearvein' ); ?></dd></div>
	</dl>
	<a class="btn btn--light" href="<?php echo esc_url( nearvein_url( 'workspace' ) ); ?>"><?php esc_html_e( 'Open the workspace', 'nearvein' ); ?></a></div></section>
<section class="wrap block asks"><h2><?php esc_html_e( 'Before your first time', 'nearvein' ); ?></h2><div><?php nearvein_questions( 5 ); ?></div></section>
<?php endif; ?>

<section class="end"><div class="end__text"><h2><?php nearvein_e( 'end_title' ); ?></h2><p><?php nearvein_e( 'end_text' ); ?></p><a class="btn" href="<?php echo esc_url( nearvein_url( 'join' ) ); ?>"><?php esc_html_e( 'Host a drive', 'nearvein' ); ?></a></div><figure><?php nearvein_photo( 'end_photo', 'nurse', __( 'A nurse tapes a donor’s arm at a busy donation drive', 'nearvein' ), '(max-width: 900px) 100vw, 55vw' ); ?></figure></section>
<?php
get_footer();
