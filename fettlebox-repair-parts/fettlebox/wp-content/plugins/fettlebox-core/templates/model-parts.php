<?php
/**
 * /parts-for/{model}/ landing page (fallback; the Fettlebox theme ships its own
 * fettlebox-model.php that takes over).
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fbc_ctx = fettlebox_core_model_page_context();
get_header();
?>
<main id="primary" class="fbc-model-page" style="max-width:1200px;margin:0 auto;padding:24px 16px">
	<?php if ( $fbc_ctx && $fbc_ctx['known'] && have_posts() ) : ?>
		<h1><?php echo esc_html( $fbc_ctx['title'] ); ?></h1>
		<?php /* translators: %s: model */ ?>
		<p><?php echo esc_html( sprintf( __( 'Every part below is confirmed to fit model %s, plus universal parts.', 'fettlebox-core' ), $fbc_ctx['display'] ) ); ?></p>
		<?php
		woocommerce_product_loop_start();
		while ( have_posts() ) {
			the_post();
			wc_get_template_part( 'content', 'product' );
		}
		woocommerce_product_loop_end();
		?>
	<?php else : ?>
		<h1><?php esc_html_e( 'We could not find that model yet', 'fettlebox-core' ); ?></h1>
		<p><?php esc_html_e( 'Check the model number on the rating label, or book a free fit-check call and we will find the part for you.', 'fettlebox-core' ); ?></p>
		<?php echo do_shortcode( '[fettlebox_model_finder]' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
