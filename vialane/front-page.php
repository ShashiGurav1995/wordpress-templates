<?php
/**
 * Home page.
 *
 * @package Vialane
 */

get_header();
$vialane_data = vialane_portal() ? vialane_prices() : array( 'tests' => array(), 'labs' => array() );
?>
<section class="hero">
	<figure class="hero__pic"><?php vialane_photo( 'hero_photo', 'caps', __( 'Hundreds of sample tubes with lavender, gold, blue and grey caps', 'vialane' ), '100vw', false ); ?></figure>
	<div class="wrap hero__in">
		<h1><?php vialane_e( 'hero_title' ); ?></h1>
		<p><?php vialane_e( 'hero_text' ); ?></p>
		<form class="find" action="<?php echo esc_url( vialane_url( 'cpk_resource' ) ); ?>" method="get" role="search">
			<label for="find"><?php vialane_e( 'hero_find' ); ?></label>
			<div><input type="search" id="find" name="find" list="tests" autocomplete="off" placeholder="<?php esc_attr_e( 'Thyroid, sugar, cholesterol', 'vialane' ); ?>"><button class="btn"><?php esc_html_e( 'Find test', 'vialane' ); ?></button></div>
			<datalist id="tests"><?php foreach ( $vialane_data['tests'] as $vialane_t ) : ?><option value="<?php echo esc_attr( $vialane_t['title'] ); ?>"><?php endforeach; ?></datalist>
		</form>
	</div>
</section>

<?php if ( $vialane_data['tests'] ) : ?>
<section class="racksec"><div class="wrap">
	<div class="lead"><h2><?php vialane_e( 'rack_title' ); ?></h2><p><?php vialane_e( 'rack_text' ); ?></p></div>
	<ul class="rack">
		<?php foreach ( array_slice( $vialane_data['tests'], 0, 12, true ) as $vialane_id => $vialane_t ) : ?>
			<li><a href="<?php echo esc_url( $vialane_t['url'] ); ?>"><?php vialane_tube( $vialane_t['cap'] ); ?><span class="rack__name"><?php echo esc_html( $vialane_t['title'] ); ?></span><span class="rack__from"><?php echo esc_html( cpk_money( vialane_from( $vialane_id ) ) ); ?></span></a></li>
		<?php endforeach; ?>
	</ul>
	<p class="rack__note"><?php esc_html_e( 'Lowest price nearby shown under each tube. Caps vary between makers.', 'vialane' ); ?></p>
</div></section>

<section class="wrap block">
	<div class="lead"><h2><?php vialane_e( 'basket_title' ); ?></h2><p><?php vialane_e( 'basket_text' ); ?></p></div>
	<?php get_template_part( 'parts/basket' ); ?>
</section>

<section class="town"><div class="wrap town__in">
	<div class="town__map">
		<svg viewBox="0 0 600 460" aria-hidden="true"><path class="river" d="M-10 250C120 210 170 300 290 262S470 180 610 226"/><g class="lanes"><path d="M40 0c20 120 60 200 40 460M190 0c-10 160 30 260 10 460M330 0c30 130-20 300 20 460M470 0c-20 170 20 290 0 460M560 0c-10 200 10 300 0 460M0 70c200 20 380-20 600 10M0 160c180-20 420 30 600-10M0 350c220 20 400-10 600 20M0 420c200-10 420 10 600-10M80 160l110 190M330 70l140 90M200 350l130 70M330 262l140 88"/></g></svg>
		<?php foreach ( $vialane_data['labs'] as $vialane_id => $vialane_d ) : ?>
			<button type="button" class="pin" data-pin="<?php echo (int) $vialane_id; ?>" aria-pressed="false" style="left:<?php echo esc_attr( $vialane_d['map'][0] ); ?>%;top:<?php echo esc_attr( $vialane_d['map'][1] ); ?>%"><svg viewBox="0 0 40 52" aria-hidden="true"><path d="M20 50C8 36 2 28 2 19a18 18 0 0 1 36 0c0 9-6 17-18 31z"/><path class="pin__v" d="M13 12l7 16 7-16"/></svg><span><?php echo esc_html( $vialane_d['area'] ); ?></span></button>
		<?php endforeach; ?>
	</div>
	<div class="town__side"><h2><?php vialane_e( 'map_title' ); ?></h2>
		<div aria-live="polite"><?php foreach ( array_keys( $vialane_data['labs'] ) as $vialane_id ) : ?><div class="town__card" data-lab="<?php echo (int) $vialane_id; ?>" hidden><?php cpk_card( $vialane_id ); ?></div><?php endforeach; ?></div>
		<p class="cpk-help"><?php vialane_e( 'map_note' ); ?></p></div>
</div></section>
<?php endif; ?>

<section class="wrap block fasting" data-fast>
	<div><h2><?php vialane_e( 'fast_title' ); ?></h2><p><?php vialane_e( 'fast_text' ); ?></p>
		<div class="fasting__set">
			<div class="cpk-field"><label for="slot"><?php esc_html_e( 'My slot', 'vialane' ); ?></label><input type="time" id="slot" value="07:30" step="900"></div>
			<div class="cpk-field"><label for="hours"><?php esc_html_e( 'Fasting', 'vialane' ); ?></label><select id="hours"><option value="8"><?php esc_html_e( '8 hours', 'vialane' ); ?></option><option value="10" selected><?php esc_html_e( '10 hours', 'vialane' ); ?></option><option value="12"><?php esc_html_e( '12 hours', 'vialane' ); ?></option></select></div>
		</div>
		<p class="fasting__say" aria-live="polite" data-say="<?php esc_attr_e( 'Finish eating by %s the evening before.', 'vialane' ); ?>" data-same="<?php esc_attr_e( 'Finish eating by %s the same day.', 'vialane' ); ?>"></p>
	</div>
	<svg class="night" viewBox="0 0 480 270" role="img" aria-label="<?php esc_attr_e( 'Night timeline from the last meal to the sample', 'vialane' ); ?>"><path class="night__sky" d="M20 240a220 220 0 0 1 440 0z"/><path class="night__arc" d="M62 240a178 178 0 0 1 356 0"/><path class="night__on" d="M62 240a178 178 0 0 1 356 0" pathLength="24"/><g class="night__stars"><circle cx="190" cy="130" r="2.500"/><circle cx="250" cy="110" r="2"/><circle cx="300" cy="150" r="2.500"/><circle cx="220" cy="175" r="1.800"/><circle cx="160" cy="185" r="2"/></g><circle class="night__a" r="12"/><circle class="night__b" r="12"/><text class="night__ta"></text><text class="night__tb"></text><text x="62" y="262" text-anchor="middle">noon</text><text x="240" y="41" text-anchor="middle">midnight</text><text x="418" y="262" text-anchor="middle">noon</text></svg>
</section>

<?php if ( $vialane_data['labs'] ) : ?>
<section class="wrap block block--tight">
	<div class="lead"><h2><?php vialane_e( 'labs_title' ); ?></h2><p><a href="<?php echo esc_url( vialane_url( 'cpk_provider' ) ); ?>"><?php esc_html_e( 'See all labs', 'vialane' ); ?></a></p></div>
	<div class="cards cards--provider"><?php foreach ( array_slice( array_keys( $vialane_data['labs'] ), 0, 4 ) as $vialane_id ) { cpk_card( $vialane_id ); } ?></div>
</section>
<section class="wrap block block--tight asks"><h2><?php esc_html_e( 'Before you book', 'vialane' ); ?></h2><div><?php vialane_questions( 5 ); ?></div></section>
<?php endif; ?>

<section class="end"><figure><?php vialane_photo( 'end_photo', 'lab', __( 'A scientist in blue gloves works at a microscope beside red-capped tubes', 'vialane' ), '(max-width: 900px) 100vw, 55vw' ); ?></figure><div class="end__text"><h2><?php vialane_e( 'end_title' ); ?></h2><p><?php vialane_e( 'end_text' ); ?></p><a class="btn" href="<?php echo esc_url( vialane_url( 'join' ) ); ?>"><?php esc_html_e( 'List your lab', 'vialane' ); ?></a></div></section>
<?php
get_footer();
