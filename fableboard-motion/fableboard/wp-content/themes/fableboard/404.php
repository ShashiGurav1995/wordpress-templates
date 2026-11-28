<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<section class="not-found">
	<div class="wrap">
		<div class="die" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
		<span class="eyebrow">Error 404</span>
		<h1 class="title">You rolled a four… oh four.</h1>
		<p class="lede">That page has wandered off the board. Try a search, or head back to the shelves.</p>
		<?php echo fableboard_search_form( 'notfound-search-input' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<p><a class="button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop games</a><a class="button alt" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back home</a></p>
	</div>
</section>
<?php
get_footer();
