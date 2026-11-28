<?php
/**
 * Template Name: Customer reviews
 * Description: SEO landing page aggregating real WooCommerce product reviews, filterable by reviewer role and rating.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wpdb;

// Aggregate stats (cached for 10 minutes).
$hemkind_stats = get_transient( 'hemkind_review_stats' );
if ( false === $hemkind_stats ) {
	$hemkind_dist = array_fill( 1, 5, 0 );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$hemkind_rows = $wpdb->get_results(
		"SELECT CAST(cm.meta_value AS UNSIGNED) AS r, COUNT(*) AS n
		FROM {$wpdb->commentmeta} cm
		INNER JOIN {$wpdb->comments} c ON c.comment_ID = cm.comment_id
		INNER JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID
		WHERE cm.meta_key = 'rating' AND c.comment_approved = '1' AND p.post_type = 'product' AND p.post_status = 'publish'
		GROUP BY r"
	);
	foreach ( (array) $hemkind_rows as $hemkind_row ) {
		$hemkind_r = (int) $hemkind_row->r;
		if ( $hemkind_r >= 1 && $hemkind_r <= 5 ) {
			$hemkind_dist[ $hemkind_r ] = (int) $hemkind_row->n;
		}
	}
	$hemkind_total = array_sum( $hemkind_dist );
	$hemkind_sum   = 0;
	foreach ( $hemkind_dist as $hemkind_star => $hemkind_n ) {
		$hemkind_sum += $hemkind_star * $hemkind_n;
	}
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$hemkind_ease  = (float) $wpdb->get_var(
		"SELECT AVG(CAST(cm.meta_value AS DECIMAL(3,1)))
		FROM {$wpdb->commentmeta} cm
		INNER JOIN {$wpdb->comments} c ON c.comment_ID = cm.comment_id
		WHERE cm.meta_key = 'hk_ease' AND c.comment_approved = '1'"
	);
	$hemkind_stats = array(
		'dist'  => $hemkind_dist,
		'total' => $hemkind_total,
		'avg'   => $hemkind_total ? round( $hemkind_sum / $hemkind_total, 1 ) : 0,
		'ease'  => round( $hemkind_ease, 1 ),
	);
	set_transient( 'hemkind_review_stats', $hemkind_stats, 10 * MINUTE_IN_SECONDS );
}

// Filters.
// phpcs:disable WordPress.Security.NonceVerification
$hemkind_roles     = array(
	'wearer'    => __( 'Wearers', 'hemkind' ),
	'carer'     => __( 'Carers & family', 'hemkind' ),
	'clinician' => __( 'Clinicians', 'hemkind' ),
);
$hemkind_role      = isset( $_GET['role'] ) ? sanitize_key( $_GET['role'] ) : '';
$hemkind_role      = isset( $hemkind_roles[ $hemkind_role ] ) ? $hemkind_role : '';
$hemkind_rating    = isset( $_GET['stars'] ) ? min( 5, max( 0, absint( $_GET['stars'] ) ) ) : 0;
$hemkind_page      = isset( $_GET['rp'] ) ? max( 1, absint( $_GET['rp'] ) ) : 1;
// phpcs:enable
$hemkind_per_page  = 10;
$hemkind_meta      = array( array( 'key' => 'rating', 'compare' => 'EXISTS' ) );
if ( $hemkind_rating ) {
	$hemkind_meta[] = array( 'key' => 'rating', 'value' => $hemkind_rating );
}
if ( $hemkind_role ) {
	$hemkind_meta[] = array( 'key' => 'hk_role', 'value' => $hemkind_role );
}
$hemkind_query_args = array(
	'post_type'  => 'product',
	'status'     => 'approve',
	'meta_query' => $hemkind_meta, // phpcs:ignore WordPress.DB.SlowDBQuery
);
$hemkind_found   = (int) get_comments( array_merge( $hemkind_query_args, array( 'count' => true ) ) );
$hemkind_reviews = get_comments( array_merge( $hemkind_query_args, array( 'number' => $hemkind_per_page, 'offset' => ( $hemkind_page - 1 ) * $hemkind_per_page ) ) );
$hemkind_base    = get_permalink();

ob_start();
?>
<div class="rating-summary">
	<p class="rating-big"><?php echo esc_html( $hemkind_stats['total'] ? number_format_i18n( $hemkind_stats['avg'], 1 ) : '—' ); ?></p>
	<?php echo hemkind_stars( $hemkind_stats['avg'] ); // phpcs:ignore ?>
	<p class="rating-total"><?php echo esc_html( sprintf( /* translators: %s: count */ _n( 'from %s review', 'from %s reviews', $hemkind_stats['total'], 'hemkind' ), number_format_i18n( $hemkind_stats['total'] ) ) ); ?></p>
	<?php if ( $hemkind_stats['ease'] ) : ?>
		<?php /* translators: %s: ease score */ ?>
		<p class="rating-ease"><?php echo esc_html( sprintf( __( 'Average dressing ease %s/5', 'hemkind' ), number_format_i18n( $hemkind_stats['ease'], 1 ) ) ); ?></p>
	<?php endif; ?>
</div>
<?php
$hemkind_summary = ob_get_clean();

hemkind_page_hero(
	array(
		'eyebrow' => __( 'Honest, unfiltered feedback', 'hemkind' ),
		'title'   => get_the_title(),
		'lead'    => __( 'Real reviews of our adaptive clothing and accessories from wearers, carers and clinicians — including how easy each piece is to put on. We publish every review that follows our guidelines, good or bad.', 'hemkind' ),
		'tone'    => 'sage',
		'art'     => $hemkind_summary,
		'art_alt' => true,
	)
);
?>

<section class="section">
	<div class="wrap reviews-layout">
		<aside class="reviews-aside">
			<h2 class="hk-filter-title"><?php esc_html_e( 'Rating breakdown', 'hemkind' ); ?></h2>
			<ul class="rating-bars">
				<?php for ( $hemkind_s = 5; $hemkind_s >= 1; $hemkind_s-- ) : ?>
					<?php $hemkind_pct = $hemkind_stats['total'] ? round( $hemkind_stats['dist'][ $hemkind_s ] / $hemkind_stats['total'] * 100 ) : 0; ?>
					<li>
						<a href="<?php echo esc_url( add_query_arg( array( 'stars' => $hemkind_s, 'role' => $hemkind_role ? $hemkind_role : false ), $hemkind_base ) ); ?>" <?php echo $hemkind_rating === $hemkind_s ? 'aria-current="true"' : ''; ?>>
							<span><?php echo esc_html( sprintf( /* translators: %d: stars */ _n( '%d star', '%d stars', $hemkind_s, 'hemkind' ), $hemkind_s ) ); ?></span>
							<span class="bar"><i style="width:<?php echo esc_attr( $hemkind_pct ); ?>%"></i></span>
							<span><?php echo esc_html( $hemkind_stats['dist'][ $hemkind_s ] ); ?></span>
						</a>
					</li>
				<?php endfor; ?>
			</ul>
			<h2 class="hk-filter-title"><?php esc_html_e( 'Reviewed by', 'hemkind' ); ?></h2>
			<ul class="hk-cat-links">
				<li><a href="<?php echo esc_url( add_query_arg( 'stars', $hemkind_rating ? $hemkind_rating : false, $hemkind_base ) ); ?>" <?php echo $hemkind_role ? '' : 'aria-current="true"'; ?>><?php esc_html_e( 'Everyone', 'hemkind' ); ?></a></li>
				<?php foreach ( $hemkind_roles as $hemkind_key => $hemkind_label ) : ?>
					<li><a href="<?php echo esc_url( add_query_arg( array( 'role' => $hemkind_key, 'stars' => $hemkind_rating ? $hemkind_rating : false ), $hemkind_base ) ); ?>" <?php echo $hemkind_role === $hemkind_key ? 'aria-current="true"' : ''; ?>><?php echo esc_html( $hemkind_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $hemkind_role || $hemkind_rating ) : ?>
				<a class="hk-clear-filters" href="<?php echo esc_url( $hemkind_base ); ?>"><?php esc_html_e( 'Clear filters', 'hemkind' ); ?></a>
			<?php endif; ?>
			<div class="aside-card aside-card--tone">
				<h3><?php esc_html_e( 'Bought from us?', 'hemkind' ); ?></h3>
				<p><?php esc_html_e( 'Review any item from its product page. Verified purchases are labelled automatically.', 'hemkind' ); ?></p>
				<a class="button button--small" href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'orders' ) : hemkind_wc_url( 'myaccount' ) ); ?>"><?php esc_html_e( 'Find my orders', 'hemkind' ); ?></a>
			</div>
		</aside>

		<div class="reviews-list">
			<?php if ( $hemkind_reviews ) : ?>
				<p class="reviews-count"><?php echo esc_html( sprintf( /* translators: %s: count */ _n( 'Showing %s review', 'Showing %s reviews', $hemkind_found, 'hemkind' ), number_format_i18n( $hemkind_found ) ) ); ?></p>
				<?php
				foreach ( $hemkind_reviews as $hemkind_review ) :
					$hemkind_pid   = (int) $hemkind_review->comment_post_ID;
					$hemkind_prod  = function_exists( 'wc_get_product' ) ? wc_get_product( $hemkind_pid ) : null;
					$hemkind_rmeta = function_exists( 'hemkind_core_review_meta' ) ? hemkind_core_review_meta( $hemkind_review->comment_ID ) : array();
					$hemkind_stars = (int) get_comment_meta( $hemkind_review->comment_ID, 'rating', true );
					?>
					<article class="review-item">
						<a class="review-product" href="<?php echo esc_url( get_permalink( $hemkind_pid ) ); ?>">
							<span class="review-thumb"><?php echo $hemkind_prod ? $hemkind_prod->get_image( 'thumbnail' ) : ''; // phpcs:ignore ?></span>
							<span><?php echo esc_html( get_the_title( $hemkind_pid ) ); ?></span>
						</a>
						<div class="review-body">
							<div class="review-top">
								<?php echo hemkind_stars( $hemkind_stars ); // phpcs:ignore ?>
								<?php if ( ! empty( $hemkind_rmeta['ease'] ) ) : ?>
									<?php /* translators: %d: ease score */ ?>
									<span class="review-pill"><?php echo esc_html( sprintf( __( 'Dressing ease %d/5', 'hemkind' ), $hemkind_rmeta['ease'] ) ); ?></span>
								<?php endif; ?>
							</div>
							<div class="review-text"><?php echo wp_kses_post( wpautop( $hemkind_review->comment_content ) ); ?></div>
							<p class="review-by">
								<strong><?php echo esc_html( $hemkind_review->comment_author ); ?></strong>
								<?php if ( ! empty( $hemkind_rmeta['role_label'] ) ) : ?><span><?php echo esc_html( $hemkind_rmeta['role_label'] ); ?></span><?php endif; ?>
								<?php if ( get_comment_meta( $hemkind_review->comment_ID, 'verified', true ) ) : ?><span class="verified"><?php echo hemkind_icon( 'shield' ); // phpcs:ignore ?><?php esc_html_e( 'Verified buyer', 'hemkind' ); ?></span><?php endif; ?>
								<time datetime="<?php echo esc_attr( get_comment_date( 'c', $hemkind_review ) ); ?>"><?php echo esc_html( get_comment_date( '', $hemkind_review ) ); ?></time>
							</p>
						</div>
					</article>
				<?php endforeach; ?>
				<nav class="pagination" aria-label="<?php esc_attr_e( 'Reviews pages', 'hemkind' ); ?>">
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'base'    => str_replace( '999999999', '%#%', esc_url( add_query_arg( 'rp', 999999999 ) ) ),
								'format'  => '',
								'current' => $hemkind_page,
								'total'   => (int) ceil( $hemkind_found / $hemkind_per_page ),
							)
						)
					);
					?>
				</nav>
			<?php else : ?>
				<div class="hk-empty">
					<h2><?php echo ( $hemkind_role || $hemkind_rating ) ? esc_html__( 'No reviews match those filters yet.', 'hemkind' ) : esc_html__( 'No reviews yet — be the first.', 'hemkind' ); ?></h2>
					<p><?php esc_html_e( 'Reviews appear here as soon as customers share them on product pages.', 'hemkind' ); ?></p>
					<a class="button button--dark" href="<?php echo esc_url( hemkind_shop_url() ); ?>"><?php esc_html_e( 'Browse products', 'hemkind' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php hemkind_editor_content(); ?>

<section class="section section--cream">
	<div class="wrap narrow">
		<div class="section-head section-head--center">
			<span class="eyebrow"><?php esc_html_e( 'Our review policy', 'hemkind' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'How reviews work', 'hemkind' ); ?></h2>
		</div>
		<?php
		hemkind_faq(
			array(
				array( __( 'Are negative reviews published?', 'hemkind' ), __( 'Yes. We publish every review that follows our community guidelines, whatever the rating. We only remove spam, personal data or abusive language.', 'hemkind' ) ),
				array( __( 'What is the dressing-ease score?', 'hemkind' ), __( 'Reviewers rate from 1 (still hard) to 5 (genuinely easy) how simple the item is to put on and take off. It helps people with similar needs compare quickly.', 'hemkind' ) ),
				array( __( 'What does “Verified buyer” mean?', 'hemkind' ), __( 'The reviewer bought the item from Hemkind using the email address on the review.', 'hemkind' ) ),
				array( __( 'Are reviewers paid or given free products?', 'hemkind' ), __( 'No. If we ever send products for testing, those reviews are clearly labelled.', 'hemkind' ) ),
			)
		);
		?>
	</div>
</section>

<?php
get_footer();
