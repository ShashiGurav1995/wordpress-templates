<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$fb_categories = array(
	array( 'strategy-games', 'Strategy<br>games', '♟' ),
	array( 'party-games', 'Party<br>games', '✦' ),
	array( 'two-player-games', 'Two-player<br>games', '♜' ),
	array( 'family-games', 'Family<br>games', '⚀' ),
);
?>
<section class="hero">
	<div class="wrap hero-in">
		<div>
			<span class="eyebrow">Games worth gathering for</span>
			<h1>Make the table the best place to be.</h1>
			<p>Curious, beautiful, wildly replayable board games from independent makers and small studios.</p>
			<a class="button" href="#shop">Shop games →</a><a class="button alt" href="#club">Book a game table</a>
		</div>
		<div class="hero-art" role="img" aria-label="Illustration of a board game box and a meeple"><i class="meeple"></i><i class="box"></i></div>
	</div>
</section>

<section class="promises">
	<div class="wrap promises-in"><span>Picked by real game people</span><span>Free shipping over $60</span><span>Beginner-friendly recommendations</span><span>30-day returns</span></div>
</section>

<section class="section">
	<div class="wrap">
		<div class="section-head">
			<div><span class="eyebrow">Choose your adventure</span><h2>Find the right kind of fun.</h2></div>
			<a class="text-link" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Explore all games →</a>
		</div>
		<div class="categories">
			<?php
			foreach ( $fb_categories as $cat ) :
				$term = get_term_by( 'slug', $cat[0], 'product_cat' );
				?>
				<a class="category" href="<?php echo esc_url( fableboard_cat_url( $cat[0] ) ); ?>">
					<i class="token" aria-hidden="true"><?php echo esc_html( $cat[2] ); ?></i>
					<?php if ( $term && $term->count ) : ?><span class="category-count"><?php echo (int) $term->count; ?> games</span><?php endif; ?>
					<h3><?php echo wp_kses( $cat[1], array( 'br' => array() ) ); ?></h3>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section products-section" id="shop">
	<div class="wrap">
		<div class="section-head">
			<div><span class="eyebrow">Fresh from the shelf</span><h2>The ones we can’t stop playing.</h2></div>
			<a class="text-link" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">See the full shop →</a>
		</div>
		<div class="products">
			<?php
			$games = fableboard_front_games( 4 );
			foreach ( $games as $game ) :
				$ajax = $game->is_type( 'simple' ) && $game->is_purchasable() && $game->is_in_stock();
				?>
				<article class="product">
					<a href="<?php echo esc_url( $game->get_permalink() ); ?>">
						<div class="product-img">
							<?php
							if ( $game->is_on_sale() ) {
								echo '<b class="badge">On sale</b>';
							} elseif ( $game->is_featured() ) {
								echo '<b class="badge">Staff pick</b>';
							}
							echo $game->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput
							?>
						</div>
						<div class="product-info">
							<h3><?php echo esc_html( $game->get_name() ); ?></h3>
							<p><?php echo esc_html( fableboard_game_line( $game ) ); ?></p>
							<b class="price"><?php echo wp_kses_post( $game->get_price_html() ); ?></b>
						</div>
					</a>
					<a class="add<?php echo $ajax ? ' add_to_cart_button ajax_add_to_cart' : ''; ?>" href="<?php echo esc_url( $game->add_to_cart_url() ); ?>" data-product_id="<?php echo (int) $game->get_id(); ?>" data-quantity="1" rel="nofollow" aria-label="<?php echo esc_attr( 'Add ' . $game->get_name() . ' to your cart' ); ?>">+</a>
				</article>
			<?php endforeach; ?>
			<?php if ( ! $games ) : ?>
				<p>New games are on their way to the shelf. <a class="text-link" href="<?php echo esc_url( fableboard_url( 'contact' ) ); ?>">Ask us for a recommendation →</a></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="club" id="club">
	<div class="wrap club-in">
		<div>
			<span class="eyebrow">The Fableboard Game Table</span>
			<h2>Try something new. We’ll set the table.</h2>
			<p>Reserve our in-store game table for a low-key afternoon, a big birthday, or a guided “what should we play?” session with our game guides.</p>
			<a class="button" href="<?php echo esc_url( fableboard_url( 'game-table' ) ); ?>">Book a table →</a>
		</div>
		<aside class="booking">
			<span class="eyebrow">A little play date</span>
			<h3>Game Table</h3>
			<div class="booking-row"><b>90 minute table</b><span>$10 credit</span></div>
			<div class="booking-row"><b>Guided pick</b><span>Included</span></div>
			<div class="booking-row"><b>2–6 people</b><span>Wed–Sun</span></div>
		</aside>
	</div>
</section>

<section class="section" id="stories">
	<div class="wrap">
		<div class="section-head">
			<div><span class="eyebrow">From the game room</span><h2>Play a little differently.</h2></div>
			<a class="text-link" href="<?php echo esc_url( fableboard_stories_url() ); ?>">Read more stories →</a>
		</div>
		<div class="story">
			<?php
			$stories = get_posts(
				array(
					'numberposts' => 2,
					'post_status' => 'publish',
				)
			);
			foreach ( $stories as $story ) :
				$cats = get_the_category( $story->ID );
				?>
				<article class="story-card">
					<a href="<?php echo esc_url( get_permalink( $story ) ); ?>">
						<?php
						if ( has_post_thumbnail( $story ) ) {
							echo get_the_post_thumbnail( $story, 'large', array( 'class' => 'story-img' ) );
						}
						?>
						<div class="story-copy">
							<span class="eyebrow"><?php echo esc_html( $cats ? $cats[0]->name : 'Story' ); ?></span>
							<h3><?php echo esc_html( get_the_title( $story ) ); ?></h3>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
$quote = function_exists( 'fableboard_get_reviews' ) ? fableboard_get_reviews( 1, 5 ) : array();
$quote = $quote ? $quote[0] : null;
?>
<section class="quote">
	<span class="eyebrow">Word around the table</span>
	<?php if ( $quote ) : ?>
		<blockquote>“<?php echo esc_html( wp_trim_words( $quote->comment_content, 30 ) ); ?>”</blockquote>
		<small>— <?php echo esc_html( strtoupper( $quote->comment_author ) ); ?> · ★★★★★ ON <?php echo esc_html( strtoupper( get_the_title( $quote->comment_post_ID ) ) ); ?></small>
		<p><a class="text-link" href="<?php echo esc_url( fableboard_url( 'reviews' ) ); ?>">Read all reviews →</a></p>
	<?php else : ?>
		<blockquote>“The kind of shop that sends you home with exactly the game you didn’t know you needed.”</blockquote>
	<?php endif; ?>
</section>
<?php
get_footer();
