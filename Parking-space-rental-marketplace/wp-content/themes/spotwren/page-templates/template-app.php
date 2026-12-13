<?php
/**
 * Template Name: Spotwren app (account, join)
 *
 * @package Spotwren
 */

get_header();
the_post();
$narrow = function_exists( 'spw_is_page' ) && ( spw_is_page( 'join' ) || ! is_user_logged_in() );
?>
<div class="app-shell <?php echo $narrow ? 'app-shell--narrow' : ''; ?>">
	<div class="<?php echo $narrow ? 'app-shell__in' : 'wrap'; ?>">
		<?php if ( $narrow ) : ?>
			<div class="spw-center" style="margin-bottom:26px" data-reveal>
				<h1 style="font-size:clamp(2rem,4vw,2.8rem)"><?php echo spw_is_page( 'join' ) ? esc_html__( 'Join Spotwren', 'spotwren' ) : esc_html__( 'Welcome back', 'spotwren' ); ?></h1>
				<p class="muted"><?php echo spw_is_page( 'join' ) ? esc_html__( 'One account to book parking and, when you are ready, to host your own space.', 'spotwren' ) : esc_html__( 'Sign in to see your bookings, messages and spaces.', 'spotwren' ); ?></p>
			</div>
		<?php endif; ?>
		<?php the_content(); ?>
	</div>
</div>
<?php
get_footer();
