<?php
/**
 * Header.
 *
 * @package Nextward
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="cbt-skip" href="#main"><?php esc_html_e( 'Skip to content', 'nextward' ); ?></a>
<header class="nw-head"><div class="nw-wrap nw-head-in"><?php cbt_logo(); ?><?php cbt_nav(); ?></div></header>
