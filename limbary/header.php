<?php
/**
 * Site header.
 *
 * @package Limbary
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'limbary' ); ?></a>
<?php get_template_part( 'parts/header-top' ); ?>
<header class="site-head">
	<div class="wrap site-head__in">
		<?php limbary_brand(); ?>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><span class="nav-toggle__bars" aria-hidden="true"></span><?php esc_html_e( 'Menu', 'limbary' ); ?></button>
		<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Main', 'limbary' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
			<?php if ( limbary_portal() ) : ?>
				<div class="site-nav__do">
					<a class="site-nav__in" href="<?php echo esc_url( limbary_url( 'account' ) ); ?>"><?php echo is_user_logged_in() ? esc_html__( 'Your account', 'limbary' ) : esc_html__( 'Sign in', 'limbary' ); ?></a>
					<a class="btn btn--small" href="<?php echo esc_url( limbary_url( 'book' ) ); ?>"><?php echo esc_html( cpk_profile( 'labels.book' ) ); ?></a>
				</div>
			<?php endif; ?>
		</nav>
	</div>
</header>
<main id="main" tabindex="-1">
