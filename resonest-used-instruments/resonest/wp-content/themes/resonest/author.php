<?php
/**
 * Member profile: who they are, what they sell or offer, and what others say.
 *
 * @package Resonest
 */

get_header();

if ( ! resonest_core_active() ) {
	get_template_part( 'index' );
	return;
}

$uid      = get_queried_object_id();
$u        = get_userdata( $uid );
$r        = resonest_rating( $uid );
$bio      = get_user_meta( $uid, '_rn_bio', true );
$tagline  = get_user_meta( $uid, '_rn_tagline', true );
$city     = get_user_meta( $uid, '_rn_city', true );
$sales    = (int) get_user_meta( $uid, '_rn_sales', true );
$services = get_posts( array( 'post_type' => 'rn_service', 'post_status' => 'publish', 'author' => $uid, 'numberposts' => 12, 'fields' => 'ids' ) );
$reviews  = resonest_get_reviews( array( 'reviewee' => $uid, 'per_page' => 30 ) );
$bars     = resonest_star_breakdown( $uid );
$is_me    = get_current_user_id() === $uid;
?>
<div class="rn-wrap rn-profile">
	<?php resonest_breadcrumbs(); ?>
	<header class="rn-profile__head">
		<?php echo get_avatar( $uid, 120, '', '', array( 'class' => 'rn-avatar rn-profile__avatar' ) ); ?>
		<div class="rn-profile__who">
			<p class="rn-kicker"><?php echo esc_html( resonest_member_kind( $uid ) ); ?><?php echo $city ? ', ' . esc_html( $city ) : ''; ?></p>
			<h1><?php echo esc_html( resonest_member_name( $uid ) ); ?></h1>
			<?php if ( $tagline ) : ?><p class="rn-profile__tagline"><?php echo esc_html( $tagline ); ?></p><?php endif; ?>
			<?php echo resonest_badges_html( $uid ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<dl class="rn-profile__stats">
			<div><dt><?php esc_html_e( 'Rating', 'resonest' ); ?></dt><dd><?php echo $r['count'] ? esc_html( number_format_i18n( $r['avg'], 1 ) ) : '–'; ?><span class="rn-muted"><?php /* translators: %d: reviews */ echo esc_html( sprintf( _n( '%d review', '%d reviews', $r['count'], 'resonest' ), $r['count'] ) ); ?></span></dd></div>
			<div><dt><?php esc_html_e( 'Deals done', 'resonest' ); ?></dt><dd><?php echo esc_html( number_format_i18n( $sales ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Replies', 'resonest' ); ?></dt><dd class="rn-profile__small"><?php echo esc_html( resonest_reply_time( $uid ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Member since', 'resonest' ); ?></dt><dd class="rn-profile__small"><?php echo esc_html( $u ? date_i18n( 'F Y', strtotime( $u->user_registered ) ) : '' ); ?></dd></div>
		</dl>
	</header>

	<div class="rn-profile__layout">
		<div class="rn-profile__main">
			<?php if ( have_posts() ) : ?>
				<section class="rn-section" aria-labelledby="rn-prof-listings">
					<h2 id="rn-prof-listings"><?php esc_html_e( 'Instruments', 'resonest' ); ?></h2>
					<div class="rn-grid rn-grid--cards rn-grid--three">
						<?php
						while ( have_posts() ) {
							the_post();
							get_template_part( 'template-parts/listing-card', null, array( 'id' => get_the_ID() ) );
						}
						?>
					</div>
					<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
				</section>
			<?php endif; ?>

			<?php if ( $services ) : ?>
				<section class="rn-section" aria-labelledby="rn-prof-services">
					<h2 id="rn-prof-services"><?php esc_html_e( 'Services', 'resonest' ); ?></h2>
					<div class="rn-grid rn-grid--cards rn-grid--three">
						<?php foreach ( $services as $sid ) { get_template_part( 'template-parts/service-card', null, array( 'id' => $sid ) ); } ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( ! have_posts() && ! $services ) : ?>
				<p class="rn-empty-line"><?php /* translators: %s: name */ echo esc_html( sprintf( __( '%s has nothing listed right now.', 'resonest' ), resonest_member_name( $uid ) ) ); ?></p>
			<?php endif; ?>

			<section class="rn-section" id="reviews" aria-labelledby="rn-prof-reviews">
				<h2 id="rn-prof-reviews"><?php esc_html_e( 'Reviews', 'resonest' ); ?></h2>
				<?php if ( $reviews['rows'] ) : ?>
					<div class="rn-reviewsum">
						<p class="rn-big-rating"><strong><?php echo esc_html( number_format_i18n( $r['avg'], 1 ) ); ?></strong> <?php echo resonest_stars( $r['avg'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						<ul class="rn-bars">
							<?php
							$max = max( 1, max( $bars ) );
							foreach ( $bars as $star => $n ) :
								?>
								<li><span><?php /* translators: %d: stars */ echo esc_html( sprintf( _n( '%d star', '%d stars', $star, 'resonest' ), $star ) ); ?></span><span class="rn-bar"><span style="width:<?php echo esc_attr( round( $n / $max * 100 ) ); ?>%"></span></span><span class="rn-muted"><?php echo esc_html( $n ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
					<?php foreach ( $reviews['rows'] as $row ) { resonest_render_review( $row ); } ?>
				<?php else : ?>
					<p class="rn-empty-line"><?php esc_html_e( 'No reviews yet. Reviews appear after a completed deal.', 'resonest' ); ?></p>
				<?php endif; ?>
			</section>
		</div>

		<aside class="rn-profile__side">
			<?php if ( $bio ) : ?>
				<section class="rn-panel">
					<h2><?php esc_html_e( 'About', 'resonest' ); ?></h2>
					<?php echo wpautop( esc_html( $bio ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</section>
			<?php endif; ?>
			<?php if ( $is_me ) : ?>
				<p><a class="rn-btn rn-btn--wide" href="<?php echo esc_url( resonest_dashboard_url( 'settings' ) ); ?>"><?php esc_html_e( 'Edit your profile', 'resonest' ); ?></a></p>
			<?php else : ?>
				<div class="rn-askbox">
					<h2><?php /* translators: %s: name */ echo esc_html( sprintf( __( 'Message %s', 'resonest' ), strtok( resonest_member_name( $uid ), ' ' ) ) ); ?></h2>
					<?php resonest_message_form( $uid, 0, __( 'Looking for something specific? Ask here.', 'resonest' ), true ); ?>
				</div>
				<?php resonest_report_form( 'member', $uid ); ?>
			<?php endif; ?>
		</aside>
	</div>
</div>
<?php
get_footer();
