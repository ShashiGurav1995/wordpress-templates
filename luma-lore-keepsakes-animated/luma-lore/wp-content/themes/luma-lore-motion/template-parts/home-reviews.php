<?php
/* Home "kind words": real product reviews, with the original quotes as a fallback. */
if ( ! defined( 'ABSPATH' ) ) exit;
$luma_reviews = function_exists( 'llp_get_reviews' ) ? llp_get_reviews( 3, 5 ) : array();
if ( ! $luma_reviews ) {
	$luma_reviews = array(
		array( 'text' => 'I gave this to my sister after she had her baby. She cried before she even opened the card.', 'author' => 'Maia L.', 'rating' => 5, 'verified' => true, 'product' => '', 'url' => '' ),
		array( 'text' => 'The engraving is beautiful and the whole ordering process felt incredibly easy.', 'author' => 'Erin R.', 'rating' => 5, 'verified' => true, 'product' => '', 'url' => '' ),
		array( 'text' => 'A tiny, perfect way to carry my grandmother’s handwriting with me every day.', 'author' => 'Jess M.', 'rating' => 5, 'verified' => true, 'product' => '', 'url' => '' ),
	);
}
?>
<section class="section"><div class="wrap"><div class="section-head"><div><span class="eyebrow">The kind words</span><h2 class="section-title">Kept close, forever.</h2></div><a class="text-link" href="<?php echo esc_url( home_url( '/reviews/' ) ); ?>">Read every review &rarr;</a></div>
<div class="reviews">
<?php foreach ( $luma_reviews as $r ) : ?>
	<article class="review"><div class="stars" aria-label="<?php echo esc_attr( sprintf( 'Rated %d out of 5', $r['rating'] ) ); ?>"><?php echo esc_html( str_repeat( '★', (int) $r['rating'] ) ); ?></div><blockquote>&ldquo;<?php echo esc_html( $r['text'] ); ?>&rdquo;</blockquote><cite><?php echo esc_html( $r['author'] ); ?><?php echo $r['verified'] ? ' · Verified buyer' : ''; ?></cite><?php if ( $r['product'] ) : ?><a class="review-product" href="<?php echo esc_url( $r['url'] ); ?>"><?php echo esc_html( $r['product'] ); ?> &rarr;</a><?php endif; ?></article>
<?php endforeach; ?>
</div></div></section>
