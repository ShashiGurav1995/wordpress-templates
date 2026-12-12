<?php
/**
 * Header.
 *
 * @package Pairloom
 */

$pl_has_wc  = class_exists( 'WooCommerce' );
$pl_announce = pairloom_mod( 'announcement' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="pl-skip" href="#main"><?php esc_html_e( 'Skip to content', 'pairloom' ); ?></a>

<?php if ( $pl_announce ) : ?>
	<div class="pl-announce"><p class="pl-wrap"><?php echo esc_html( $pl_announce ); ?></p></div>
<?php endif; ?>

<header class="pl-header" data-pl-header>
	<div class="pl-wrap pl-header__inner">
		<button class="pl-iconbtn pl-header__menu" type="button" aria-expanded="false" aria-controls="pl-drawer" data-pl-drawer-open>
			<?php pairloom_the_icon( 'menu', 22 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'pairloom' ); ?></span>
		</button>

		<?php pairloom_logo(); ?>

		<nav class="pl-nav" aria-label="<?php esc_attr_e( 'Main', 'pairloom' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'pl-menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
			} else {
				echo '<ul class="pl-menu">';
				wp_list_pages(
					array(
						'title_li' => '',
						'depth'    => 1,
						'number'   => 6,
					)
				);
				echo '</ul>';
			}
			?>
		</nav>

		<div class="pl-header__actions">
			<button class="pl-iconbtn" type="button" aria-expanded="false" aria-controls="pl-search" data-pl-search-open>
				<?php pairloom_the_icon( 'search', 21 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'pairloom' ); ?></span>
			</button>
			<?php if ( $pl_has_wc ) : ?>
				<a class="pl-iconbtn pl-hide-sm" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
					<?php pairloom_the_icon( 'user', 21 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Account', 'pairloom' ); ?></span>
				</a>
				<a class="pl-iconbtn pl-cartbtn" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php pairloom_the_icon( 'bag', 21 ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Cart', 'pairloom' ); ?></span>
					<?php echo pairloom_cart_count_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>
			<?php endif; ?>
		</div>
	</div>

	<div class="pl-search" id="pl-search" hidden data-pl-search>
		<div class="pl-wrap">
			<form role="search" method="get" class="pl-search__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="pl-search-input"><?php esc_html_e( 'Search Pairs', 'pairloom' ); ?></label>
				<?php pairloom_the_icon( 'search', 22 ); ?>
				<input type="search" id="pl-search-input" name="s" placeholder="<?php esc_attr_e( 'Search Pairs: star map, storybook, anniversary…', 'pairloom' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
				<?php if ( $pl_has_wc ) : ?>
					<input type="hidden" name="post_type" value="product">
				<?php endif; ?>
				<button type="submit" class="pl-btn pl-btn--dark"><?php esc_html_e( 'Search', 'pairloom' ); ?></button>
				<button type="button" class="pl-iconbtn" data-pl-search-close><?php pairloom_the_icon( 'close', 20 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close search', 'pairloom' ); ?></span></button>
			</form>
			<?php if ( taxonomy_exists( 'pl_occasion' ) ) : ?>
				<p class="pl-search__popular"><span><?php esc_html_e( 'Popular:', 'pairloom' ); ?></span>
					<?php
					$pl_popular = get_terms(
						array(
							'taxonomy'   => 'pl_occasion',
							'number'     => 5,
							'orderby'    => 'count',
							'order'      => 'DESC',
							'hide_empty' => true,
						)
					);
					if ( ! is_wp_error( $pl_popular ) ) {
						foreach ( $pl_popular as $pl_term ) {
							echo '<a href="' . esc_url( get_term_link( $pl_term ) ) . '">' . esc_html( $pl_term->name ) . '</a>';
						}
					}
					?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</header>

<div class="pl-drawer" id="pl-drawer" hidden data-pl-drawer>
	<div class="pl-drawer__backdrop" data-pl-drawer-close></div>
	<div class="pl-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'pairloom' ); ?>">
		<div class="pl-drawer__head">
			<?php pairloom_logo(); ?>
			<button class="pl-iconbtn" type="button" data-pl-drawer-close><?php pairloom_the_icon( 'close', 22 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'pairloom' ); ?></span></button>
		</div>
		<form role="search" method="get" class="pl-drawer__search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="pl-drawer-search"><?php esc_html_e( 'Search Pairs', 'pairloom' ); ?></label>
			<input type="search" id="pl-drawer-search" name="s" placeholder="<?php esc_attr_e( 'Search Pairs', 'pairloom' ); ?>">
			<?php if ( $pl_has_wc ) : ?>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<button type="submit" class="pl-iconbtn"><?php pairloom_the_icon( 'search', 20 ); ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'pairloom' ); ?></span></button>
		</form>
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'pairloom' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'pl-drawer__menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
			}
			?>
		</nav>
		<?php if ( $pl_has_wc ) : ?>
			<ul class="pl-drawer__links">
				<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php pairloom_the_icon( 'user', 18 ); ?> <?php esc_html_e( 'My account', 'pairloom' ); ?></a></li>
				<?php if ( function_exists( 'pairloom_page_url' ) ) : ?>
					<li><a href="<?php echo esc_url( pairloom_page_url( 'order_status' ) ); ?>"><?php pairloom_the_icon( 'truck', 18 ); ?> <?php esc_html_e( 'Track an order', 'pairloom' ); ?></a></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
	</div>
</div>
