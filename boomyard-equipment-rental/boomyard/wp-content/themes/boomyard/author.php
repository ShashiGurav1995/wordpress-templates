<?php
/**
 * Member profile: who they are, what they sell or offer, and what others say.
 *
 * @package Boomyard
 */

get_header();

if ( ! boomyard_core_active() ) {
	get_template_part( 'index' );
	return;
}

$uid      = get_queried_object_id();
$u        = get_userdata( $uid );
$r        = boomyard_rating( $uid );
$bio      = get_user_meta( $uid, '_by_bio', true );
$tagline  = get_user_meta( $uid, '_by_tagline', true );
$city     = get_user_meta( $uid, '_by_city', true );
$sales    = (int) get_user_meta( $uid, '_by_sales', true );
$services = get_posts( array( 'post_type' => 'by_service', 'post_status' => 'publish', 'author' => $uid, 'numberposts' => 12, 'fields' => 'ids' ) );
$reviews  = boomyard_get_reviews( array( 'reviewee' => $uid, 'per_page' => 30 ) );
$bars     = boomyard_star_breakdown( $uid );
$is_me    = get_current_user_id() === $uid;
?>
<div class="by-wrap by-profile">
	<?php boomyard_breadcrumbs(); ?>
	<header class="by-profile__head">
		<?php echo get_avatar( $uid, 120, '', '', array( 'class' => 'by-avatar by-profile__avatar' ) ); ?>
		<div class="by-profile__who">
			<p class="by-kicker"><?php echo esc_html( boomyard_member_kind( $uid ) ); ?><?php echo $city ? ', ' . esc_html( $city ) : ''; ?></p>
			<h1><?php echo esc_html( boomyard_member_name( $uid ) ); ?></h1>
			<?php if ( $tagline ) : ?><p class="by-profile__tagline"><?php echo esc_html( $tagline ); ?></p><?php endif; ?>
			<?php echo boomyard_badges_html( $uid ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<dl class="by-profile__stats">
			<div><dt><?php esc_html_e( 'Rating', 'boomyard' ); ?></dt><dd><?php echo $r['count'] ? esc_html( number_format_i18n( $r['avg'], 1 ) ) : '–'; ?><span class="by-muted"><?php /* translators: %d: reviews */ echo esc_html( sprintf( _n( '%d review', '%d reviews', $r['count'], 'boomyard' ), $r['count'] ) ); ?></span></dd></div>
			<div><dt><?php esc_html_e( 'Deals done', 'boomyard' ); ?></dt><dd><?php echo esc_html( number_format_i18n( $sales ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Replies', 'boomyard' ); ?></dt><dd class="by-profile__small"><?php echo esc_html( boomyard_reply_time( $uid ) ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Member since', 'boomyard' ); ?></dt><dd class="by-profile__small"><?php echo esc_html( $u ? date_i18n( 'F Y', strtotime( $u->user_registered ) ) : '' ); ?></dd></div>
		</dl>
	</header>

	<div class="by-profile__layout">
		<div class="by-profile__main">
			<?php if ( have_posts() ) : ?>
				<section class="by-section" aria-labelledby="by-prof-listings">
					<h2 id="by-prof-listings"><?php esc_html_e( 'Instruments', 'boomyard' ); ?></h2>
					<div class="by-grid by-grid--cards by-grid--three">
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
				<section class="by-section" aria-labelledby="by-prof-services">
					<h2 id="by-prof-services"><?php esc_html_e( 'Services', 'boomyard' ); ?></h2>
					<div class="by-grid by-grid--cards by-grid--three">
						<?php foreach ( $services as $sid ) { get_template_part( 'template-parts/service-card', null, array( 'id' => $sid ) ); } ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( ! have_posts() && ! $services ) : ?>
				<p class="by-empty-line"><?php /* translators: %s: name */ echo esc_html( sprintf( __( '%s has nothing listed right now.', 'boomyard' ), boomyard_member_name( $uid ) ) ); ?></p>
			<?php endif; ?>

			<section class="by-section" id="reviews" aria-labelledby="by-prof-reviews">
				<h2 id="by-prof-reviews"><?php esc_html_e( 'Reviews', 'boomyard' ); ?></h2>
				<?php if ( $reviews['rows'] ) : ?>
					<div class="by-reviewsum">
						<p class="by-big-rating"><strong><?php echo esc_html( number_format_i18n( $r['avg'], 1 ) ); ?></strong> <?php echo boomyard_stars( $r['avg'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
						<ul class="by-bars">
							<?php
							$max = max( 1, max( $bars ) );
							foreach ( $bars as $star => $n ) :
								?>
								<li><span><?php /* translators: %d: stars */ echo esc_html( sprintf( _n( '%d star', '%d stars', $star, 'boomyard' ), $star ) ); ?></span><span class="by-bar"><span style="width:<?php echo esc_attr( round( $n / $max * 100 ) ); ?>%"></span></span><span class="by-muted"><?php echo esc_html( $n ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
					<?php foreach ( $reviews['rows'] as $row ) { boomyard_render_review( $row ); } ?>
				<?php else : ?>
					<p class="by-empty-line"><?php esc_html_e( 'No reviews yet. Reviews appear after a completed deal.', 'boomyard' ); ?></p>
				<?php endif; ?>
			</section>
		</div>

		<aside class="by-profile__side">
			<?php if ( $bio ) : ?>
				<section class="by-panel">
					<h2><?php esc_html_e( 'About', 'boomyard' ); ?></h2>
					<?php echo wpautop( esc_html( $bio ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</section>
			<?php endif; ?>
			<?php if ( $is_me ) : ?>
				<p><a class="by-btn by-btn--wide" href="<?php echo esc_url( boomyard_dashboard_url( 'settings' ) ); ?>"><?php esc_html_e( 'Edit your profile', 'boomyard' ); ?></a></p>
			<?php else : ?>
				<div class="by-askbox">
					<h2><?php /* translators: %s: name */ echo esc_html( sprintf( __( 'Message %s', 'boomyard' ), strtok( boomyard_member_name( $uid ), ' ' ) ) ); ?></h2>
					<?php boomyard_message_form( $uid, 0, __( 'Looking for something specific? Ask here.', 'boomyard' ), true ); ?>
				</div>
				<?php boomyard_report_form( 'member', $uid ); ?>
			<?php endif; ?>
		</aside>
	</div>
</div>
<?php
get_footer();
