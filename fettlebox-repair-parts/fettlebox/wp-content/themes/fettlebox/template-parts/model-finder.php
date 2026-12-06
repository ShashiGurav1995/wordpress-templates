<?php
/**
 * The rating-plate model finder.
 *
 * Args: id (string), title (string), examples (bool), hint (bool).
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fb_args  = wp_parse_args(
	isset( $args ) ? (array) $args : array(),
	array(
		'id'       => 'finder',
		'title'    => __( 'Find parts for your model', 'fettlebox' ),
		'examples' => true,
		'hint'     => true,
	)
);
$fb_id    = sanitize_key( $fb_args['id'] );
$fb_model = fettlebox_my_model();
$fb_reg   = function_exists( 'fettlebox_core_model_registry' ) ? fettlebox_core_model_registry() : array();
?>
<form class="plate" role="search" method="get" action="<?php echo esc_url( fettlebox_shop_url() ); ?>" data-model-ac data-model-form>
	<div class="plate__head">
		<p class="plate__title"><?php echo esc_html( $fb_args['title'] ); ?></p>
		<?php /* translators: %s: number of model numbers */ ?>
		<span class="plate__spec"><?php echo esc_html( $fb_reg ? sprintf( _n( '%s model on file', '%s models on file', count( $fb_reg ), 'fettlebox' ), number_format_i18n( count( $fb_reg ) ) ) : __( 'Rating label', 'fettlebox' ) ); ?></span>
	</div>
	<label for="<?php echo esc_attr( $fb_id ); ?>-model"><?php esc_html_e( 'Model number', 'fettlebox' ); ?></label>
	<div class="plate__field">
		<input id="<?php echo esc_attr( $fb_id ); ?>-model" type="text" name="fb_model" required maxlength="40" autocomplete="off" spellcheck="false" aria-autocomplete="list" aria-controls="<?php echo esc_attr( $fb_id ); ?>-ac" placeholder="<?php esc_attr_e( 'e.g. AWT-5200', 'fettlebox' ); ?>" value="<?php echo esc_attr( $fb_model ); ?>">
		<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Find my parts', 'fettlebox' ); ?></button>
		<ul class="ac-list" id="<?php echo esc_attr( $fb_id ); ?>-ac" role="listbox" hidden></ul>
	</div>
	<?php if ( $fb_args['examples'] && $fb_reg ) : ?>
		<ul class="plate__examples">
			<li><?php esc_html_e( 'Try:', 'fettlebox' ); ?></li>
			<?php foreach ( array_slice( $fb_reg, 0, 4, true ) as $fb_m ) : ?>
				<li><a href="<?php echo esc_url( fettlebox_core_model_url( $fb_m['display'] ) ); ?>"><?php echo esc_html( $fb_m['display'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php if ( $fb_args['hint'] ) : ?>
		<p class="plate__hint"><?php fettlebox_the_icon( 'info' ); ?>
			<?php if ( fettlebox_page_url( 'lookup' ) ) : ?>
				<span><?php esc_html_e( 'It is on a sticker inside the door or lid.', 'fettlebox' ); ?> <a href="<?php echo esc_url( fettlebox_page_url( 'lookup' ) . '#where' ); ?>"><?php esc_html_e( 'Where to look', 'fettlebox' ); ?></a></span>
			<?php else : ?>
				<span><?php esc_html_e( 'It is on a sticker inside the door or lid.', 'fettlebox' ); ?></span>
			<?php endif; ?>
		</p>
	<?php endif; ?>
</form>
