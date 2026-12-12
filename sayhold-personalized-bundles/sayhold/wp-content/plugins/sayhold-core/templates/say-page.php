<?php
/**
 * Say page: what the tap tag opens. Recipient view, locked view, "still recording" view,
 * and the owner edit view (with ?key=). Override in a theme at sayhold/say-page.php.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sh      = isset( $GLOBALS['sayhold_say'] ) ? $GLOBALS['sayhold_say'] : array( 'id' => 0 );
$sid     = (int) $sh['id'];
$is_edit = ! empty( $sh['edit'] );
$state   = isset( $sh['state'] ) ? $sh['state'] : 'recording';
$for     = $sid ? get_post_meta( $sid, '_sh_for', true ) : '';
$from    = $sid ? get_post_meta( $sid, '_sh_from', true ) : '';
$msg     = $sid ? get_post_meta( $sid, '_sh_message', true ) : '';
$link    = $sid ? get_post_meta( $sid, '_sh_link', true ) : '';
$format  = $sid ? get_post_meta( $sid, '_sh_format', true ) : '';
$reveal  = $sid ? get_post_meta( $sid, '_sh_reveal', true ) : '';
$notify  = $sid ? get_post_meta( $sid, '_sh_notify', true ) : '';
$code    = $sid ? sayhold_pretty_code( get_post_meta( $sid, '_sh_code', true ) ) : '';
$product = $sid ? wc_get_product( (int) get_post_meta( $sid, '_sh_product', true ) ) : null;
$notices = array(
	'saved'       => __( 'Saved.', 'sayhold-core' ),
	'published'   => __( 'Published. Anyone with the tag or code can open it now (or on the reveal date).', 'sayhold-core' ),
	'unpublished' => __( 'Unpublished. The tag shows a "still recording" page until you publish again.', 'sayhold-core' ),
	'needlink'    => __( 'Saved, but add a recording link before publishing.', 'sayhold-core' ),
	'error'       => __( 'That form expired. Please try again.', 'sayhold-core' ),
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php
	$sh_title = $sid
		/* translators: %s: recipient. */
		? sprintf( __( 'For %s', 'sayhold-core' ), $for )
		: ( 'enter' === get_query_var( 'sh_say_code' ) ? __( 'Open a Say page', 'sayhold-core' ) : __( 'Say page not found', 'sayhold-core' ) );
	add_filter(
		'pre_get_document_title',
		function () use ( $sh_title ) {
			return $sh_title . ' · ' . get_bloginfo( 'name' );
		},
		99
	);
	add_filter( 'wp_robots', 'wp_robots_no_robots', 99 );
	if ( ! current_theme_supports( 'title-tag' ) ) {
		echo '<title>' . esc_html( $sh_title . ' · ' . get_bloginfo( 'name' ) ) . '</title>';
	}
	?>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'sh-saypage-body' ); ?>>
<?php wp_body_open(); ?>
<main class="sh-saypage">
	<header class="sh-saypage__brand">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sh-saypage__logo">
			<?php
			$logo = get_theme_file_uri( 'assets/img/logo.svg' );
			if ( 'sayhold' === get_template() ) {
				echo '<img src="' . esc_url( $logo ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" width="132" height="36">';
			} else {
				echo esc_html( get_bloginfo( 'name' ) );
			}
			?>
		</a>
		<?php if ( $code ) : ?>
			<span class="sh-saypage__code"><?php echo sayhold_icon( 'tap' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $code ); ?></span>
		<?php endif; ?>
	</header>

	<?php if ( ! $sid ) : ?>
		<section class="sh-saycard">
			<?php if ( 'enter' === get_query_var( 'sh_say_code' ) ) : ?>
				<h1><?php esc_html_e( 'Open a Say page', 'sayhold-core' ); ?></h1>
				<p><?php esc_html_e( 'Type the eight characters printed on the back of the piece or its card.', 'sayhold-core' ); ?></p>
			<?php else : ?>
				<h1><?php esc_html_e( 'We could not find that code', 'sayhold-core' ); ?></h1>
				<p><?php esc_html_e( 'Check the eight characters printed on the tag or card and try again.', 'sayhold-core' ); ?></p>
			<?php endif; ?>
			<form class="sh-codeform" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" onsubmit="var c=this.querySelector('input').value.replace(/[^a-z0-9]/gi,'');if(c.length>5){window.location=this.action+'say/'+c+'/';}return false;">
				<label for="sh-code-in" class="screen-reader-text"><?php esc_html_e( 'Code', 'sayhold-core' ); ?></label>
				<input id="sh-code-in" type="text" maxlength="12" placeholder="K7F2-QM9D" autocomplete="off">
				<button type="submit" class="sh-btn"><?php esc_html_e( 'Open', 'sayhold-core' ); ?></button>
			</form>
		</section>
	<?php else : ?>

		<?php if ( $is_edit ) : ?>
			<section class="sh-saycard sh-saycard--edit">
				<p class="sh-eyebrow"><?php esc_html_e( 'Only you can see this edit view', 'sayhold-core' ); ?></p>
				<h1><?php esc_html_e( 'Your Say page', 'sayhold-core' ); ?></h1>
				<p class="sh-saystate sh-badge sh-badge--<?php echo esc_attr( $state ); ?>"><?php echo esc_html( sayhold_say_state_label( $state ) ); ?></p>
				<?php if ( ! empty( $sh['notice'] ) && isset( $notices[ $sh['notice'] ] ) ) : ?>
					<p class="sh-notice<?php echo 'error' === $sh['notice'] || 'needlink' === $sh['notice'] ? ' sh-notice--warn' : ''; ?>" role="status"><?php echo esc_html( $notices[ $sh['notice'] ] ); ?></p>
				<?php endif; ?>
				<form method="post" class="sh-sayform">
					<?php wp_nonce_field( 'sh_say_edit_' . $sid, 'sh_say_nonce' ); ?>
					<label for="sh_link"><?php esc_html_e( 'Recording link', 'sayhold-core' ); ?></label>
					<input type="url" id="sh_link" name="sh_link" value="<?php echo esc_attr( $link ); ?>" placeholder="https://youtu.be/…">
					<p class="sh-hint"><?php esc_html_e( 'YouTube (unlisted works), Vimeo, Spotify, SoundCloud, or a direct MP3 or MP4 link. Change it any time: the tag keeps working.', 'sayhold-core' ); ?></p>
					<label for="sh_message"><?php esc_html_e( 'Note under the recording', 'sayhold-core' ); ?></label>
					<textarea id="sh_message" name="sh_message" rows="4" maxlength="400"><?php echo esc_textarea( $msg ); ?></textarea>
					<div class="sh-field-row">
						<div>
							<label for="sh_from"><?php esc_html_e( 'Signed from', 'sayhold-core' ); ?></label>
							<input type="text" id="sh_from" name="sh_from" maxlength="40" value="<?php echo esc_attr( $from ); ?>">
						</div>
						<div>
							<label for="sh_reveal"><?php esc_html_e( 'Locked until (optional)', 'sayhold-core' ); ?></label>
							<input type="date" id="sh_reveal" name="sh_reveal" value="<?php echo esc_attr( $reveal ); ?>">
						</div>
					</div>
					<label for="sh_notify"><?php esc_html_e( 'Email the recipient when it opens (optional)', 'sayhold-core' ); ?></label>
					<input type="email" id="sh_notify" name="sh_notify" value="<?php echo esc_attr( $notify ); ?>" placeholder="name@example.com">
					<div class="sh-sayform__actions">
						<button type="submit" class="sh-btn sh-btn--ghost"><?php esc_html_e( 'Save', 'sayhold-core' ); ?></button>
						<?php if ( 'recording' === $state ) : ?>
							<button type="submit" name="sh_publish" value="1" class="sh-btn"><?php esc_html_e( 'Save and publish', 'sayhold-core' ); ?></button>
						<?php else : ?>
							<button type="submit" name="sh_unpublish" value="1" class="sh-btn sh-btn--ghost"><?php esc_html_e( 'Unpublish', 'sayhold-core' ); ?></button>
						<?php endif; ?>
					</div>
				</form>
				<div class="sh-sayhelp">
					<p><strong><?php esc_html_e( 'Need help recording?', 'sayhold-core' ); ?></strong> <?php esc_html_e( 'Book a free 20-minute session and we will record it with you over video.', 'sayhold-core' ); ?> <a href="<?php echo esc_url( sayhold_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a session', 'sayhold-core' ); ?></a></p>
					<p><?php esc_html_e( 'Public link (what the tag opens):', 'sayhold-core' ); ?> <a href="<?php echo esc_url( sayhold_say_url( $sid ) ); ?>"><?php echo esc_html( sayhold_say_url( $sid ) ); ?></a></p>
				</div>
			</section>
			<h2 class="sh-saypage__sub"><?php esc_html_e( 'What they will see', 'sayhold-core' ); ?></h2>
		<?php endif; ?>

		<?php if ( 'live' === $state || $is_edit ) : ?>
			<article class="sh-saycard sh-saycard--live">
				<p class="sh-eyebrow"><?php echo sayhold_icon( $format ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( sayhold_format_label( $format ) ); ?></p>
				<h1 class="sh-saycard__for">
					<?php
					/* translators: %s: recipient. */
					echo esc_html( sprintf( __( 'For %s', 'sayhold-core' ), $for ) );
					?>
				</h1>
				<?php if ( $link ) : ?>
					<div class="sh-saycard__media"><?php echo sayhold_say_media_html( $link ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php elseif ( $is_edit ) : ?>
					<div class="sh-saycard__placeholder"><?php echo sayhold_icon( 'mic' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Your recording appears here.', 'sayhold-core' ); ?></span></div>
				<?php endif; ?>
				<?php if ( $msg ) : ?>
					<blockquote class="sh-saycard__msg"><?php echo nl2br( esc_html( $msg ) ); ?></blockquote>
				<?php endif; ?>
				<?php if ( $from ) : ?>
					<p class="sh-saycard__from">— <?php echo esc_html( $from ); ?></p>
				<?php endif; ?>
			</article>
		<?php elseif ( 'locked' === $state ) : ?>
			<article class="sh-saycard sh-saycard--locked">
				<span class="sh-saycard__lock" aria-hidden="true"><?php echo sayhold_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<h1>
					<?php
					/* translators: %s: recipient. */
					echo esc_html( sprintf( __( 'Something is waiting for %s', 'sayhold-core' ), $for ) );
					?>
				</h1>
				<p class="sh-saycard__opens">
					<?php
					/* translators: %s: date. */
					echo esc_html( sprintf( __( 'It opens on %s.', 'sayhold-core' ), wp_date( 'l j F Y', strtotime( $reveal ) ) ) );
					?>
				</p>
				<p><?php esc_html_e( 'Keep this tag safe and tap it again on the day.', 'sayhold-core' ); ?></p>
			</article>
		<?php else : ?>
			<article class="sh-saycard sh-saycard--recording">
				<span class="sh-rings" aria-hidden="true"><i></i><i></i><i></i></span>
				<h1>
					<?php
					/* translators: %s: recipient. */
					echo esc_html( sprintf( __( 'A message for %s is still being recorded', 'sayhold-core' ), $for ) );
					?>
				</h1>
				<p><?php esc_html_e( 'This tag works. The person who gave it to you is finishing what it says. Tap it again soon.', 'sayhold-core' ); ?></p>
			</article>
		<?php endif; ?>

		<?php if ( ! $is_edit ) : ?>
			<footer class="sh-saypage__foot">
				<?php if ( $product ) : ?>
					<p>
						<?php
						/* translators: %s: product name. */
						echo esc_html( sprintf( __( 'This Say page belongs to a %s.', 'sayhold-core' ), $product->get_name() ) );
						?>
					</p>
				<?php endif; ?>
				<p><?php esc_html_e( 'Made with Sayhold: gifts you can hold that say something back.', 'sayhold-core' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'See how it works', 'sayhold-core' ); ?></a></p>
			</footer>
		<?php endif; ?>
	<?php endif; ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
