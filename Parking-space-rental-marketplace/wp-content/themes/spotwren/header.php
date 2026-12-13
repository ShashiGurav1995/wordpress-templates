<?php
/**
 * Header.
 *
 * @package Spotwren
 */

$spw_ready = function_exists( 'spw_page_url' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'spotwren' ); ?></a>
<header class="site-header" data-header>
	<div class="wrap site-header__in">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/mark.svg' ); ?>" alt="" width="40" height="40">
			<span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
		</a>
		<nav class="nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'spotwren' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'spotwren_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
			<?php if ( $spw_ready ) : ?>
				<div class="mobile-links">
					<a href="<?php echo esc_url( spw_page_url( 'host' ) ); ?>">List your space</a>
					<?php if ( ! is_user_logged_in() ) : ?>
						<a href="<?php echo esc_url( spw_page_url( 'account' ) ); ?>">Sign in</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</nav>
		<div class="header-actions">
			<?php if ( $spw_ready ) : ?>
				<?php if ( ! is_user_logged_in() || ! spw_is_host() ) : ?>
					<a class="btn btn--ghost btn--sm host-link" href="<?php echo esc_url( spw_page_url( 'host' ) ); ?>"><?php echo spotwren_icon( 'plus' ); ?><?php esc_html_e( 'List your space', 'spotwren' ); ?></a>
				<?php endif; ?>
				<a class="icon-btn" href="<?php echo esc_url( spw_page_url( 'saved' ) ); ?>" aria-label="<?php esc_attr_e( 'Saved spaces', 'spotwren' ); ?>"><?php echo spotwren_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="count" data-saved-count hidden>0</span></a>
				<?php if ( is_user_logged_in() ) : ?>
					<?php $spw_unread = spw_unread_count( get_current_user_id() ); ?>
					<a class="icon-btn" href="<?php echo esc_url( spw_page_url( 'account' ) ); ?>" aria-label="<?php esc_attr_e( 'My account', 'spotwren' ); ?>"><?php echo spotwren_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php if ( $spw_unread ) : ?><span class="count"><?php echo (int) $spw_unread; ?></span><?php endif; ?></a>
				<?php else : ?>
					<a class="btn btn--ghost btn--sm signin" href="<?php echo esc_url( spw_page_url( 'account' ) ); ?>"><?php esc_html_e( 'Sign in', 'spotwren' ); ?></a>
					<a class="btn btn--primary btn--sm" href="<?php echo esc_url( spw_page_url( 'join' ) ); ?>"><?php esc_html_e( 'Sign up', 'spotwren' ); ?></a>
				<?php endif; ?>
			<?php endif; ?>
			<button class="icon-btn menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Menu', 'spotwren' ); ?>" data-menu><?php echo spotwren_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
	</div>
</header>
<main id="main">
