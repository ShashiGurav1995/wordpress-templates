<?php
/**
 * Static preview of the Panforge home page (header, hero, departments, product cards, metals)
 * rendered with the theme's real template helpers and stylesheet — used to make screenshot.png
 * and to review the design without a running WordPress.
 *
 * Usage: php preview.php > out/preview.html
 */

define( 'ABSPATH', __DIR__ . '/' );
$theme = realpath( __DIR__ . '/../../panforge/wp-content/themes/panforge' );
$demo  = realpath( __DIR__ . '/../../panforge/wp-content/plugins/panforge-core/assets/demo' );

// Minimal WordPress stubs.
function __( $s ) { return $s; }
function esc_html__( $s ) { return htmlspecialchars( $s ); }
function esc_html( $s ) { return htmlspecialchars( (string) $s ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function apply_filters( $tag, $v ) { return $v; }
function get_bloginfo() { return 'Panforge'; }
function has_custom_logo() { return false; }
function home_url( $p = '' ) { return '#'; }
require $theme . '/inc/template-tags.php';

$u   = static function ( $p ) { return 'file:///' . str_replace( '\\', '/', $p ); };
$img = static function ( $sku ) use ( $demo, $u ) { return '<img src="' . $u( $demo . '/products/' . $sku . '.jpg' ) . '" alt="">'; };

$depts = array(
	array( 'Kitchen Knives', 6, 'PF-KNF-GYU210' ),
	array( 'Sharpening & Knife Care', 4, 'PF-SHP-WS1060' ),
	array( 'Pans & Cookware', 5, 'PF-PAN-CS28' ),
	array( 'Bakeware', 3, 'PF-BAK-STEEL' ),
	array( 'Prep Tools & Utensils', 5, 'PF-PRP-BRD45' ),
	array( 'Thermometers & Scales', 3, 'PF-MSR-THERM' ),
	array( 'Pasta & Dough Tools', 3, 'PF-PST-BOARD' ),
	array( 'Coffee & Tea Tools', 2, 'PF-COF-KETTLE' ),
	array( 'Starter Kits & Gifts', 2, 'PF-KIT-KNIFE' ),
);
$cards = array(
	array( 'PF-KNF-GYU210', 'Gyuto Chef’s Knife 210 mm, VG-10 Damascus', 'Kanemura Forge', 'VG-10 · 61 HRC · 210 mm', '$189.00', '', '180 g', 'Best seller', array( 'Damascus & clad steel', 'damascus', 'Wood', 'wood' ), false, true ),
	array( 'PF-PAN-CS28', 'Carbon-Steel Skillet 28 cm', 'Atelier Rocher', '2.5 mm carbon steel · pre-seasoned', '$89.00', '', '1.6 kg', 'Best seller', array( 'Carbon steel', 'carbon-steel' ), true, false ),
	array( 'PF-PAN-DO52', 'Enamelled Cast-Iron Dutch Oven 5.2 L', 'Ironvale Foundry', '5.2 L · self-basting lid', '$249.00', '$289.00', '4.9 kg', 'Gift pick', array( 'Cast iron', 'cast-iron' ), true, false ),
	array( 'PF-MSR-THERM', 'Instant-Read Thermometer, 2-Second', 'Tensile Labs', 'Reads in 2 s · ±0.5 °C', '$69.00', '', '120 g', 'Best seller', array( 'Stainless steel', 'stainless' ), false, false ),
);
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Public+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=IBM+Plex+Mono:wght@400;500&display=swap">
<link rel="stylesheet" href="<?php echo esc_url( $u( $theme . '/style.css' ) ); ?>">
</head>
<body class="home">
<div class="pf-announce"><div class="pf-wrap"><p>Free shipping over $99 · Free knife sharpening for life · 60-day Forged-for-Life returns</p><nav><a href="#">Track order</a><a href="#">Sharpening &amp; classes</a><a href="#">Keep Sharp plans</a></nav></div></div>
<header class="pf-header"><div class="pf-wrap pf-header__main">
	<button class="pf-nav-toggle" type="button"><?php echo panforge_icon( 'menu' ); ?></button>
	<?php panforge_brand(); ?>
	<form class="pf-search"><select><option>All</option></select><input type="search" placeholder="Search “gyuto”, “carbon steel”, “VG-10”, SKU…"><button type="button"><?php echo panforge_icon( 'search' ); ?></button></form>
	<nav class="pf-header__actions"><a class="pf-header__icon" href="#"><?php echo panforge_icon( 'user' ); ?><span>Sign in</span></a><a class="pf-header__icon pf-header__cart" href="#"><?php echo panforge_icon( 'cart' ); ?><span>Cart</span><span class="pf-cart-count">2</span></a></nav>
</div>
<nav class="pf-catbar"><div class="pf-wrap"><ul class="pf-catbar__menu"><?php foreach ( array( 'Knives', 'Sharpening', 'Cookware', 'Bakeware', 'Prep Tools', 'Thermometers', 'Pasta Tools', 'Kits & Gifts', 'Sharpening & Classes', 'Compare' ) as $l ) { echo '<li><a href="#">' . esc_html( $l ) . '</a></li>'; } ?></ul></div></nav>
</header>
<main class="pf-main pf-home">
<section class="pf-hero"><div class="pf-wrap pf-hero__grid">
	<div class="pf-hero__copy">
		<p class="pf-eyebrow">Specialty kitchen tools</p>
		<h1>Fewer, better tools. Kept sharp for life.</h1>
		<p class="pf-lede">Hand-forged knives, carbon-steel and cast-iron pans, whetstones and the small prep tools cooks reach for daily — every one named by its maker and listed with its steel, weight and care. We sharpen every knife we sell, free, forever.</p>
		<div class="pf-hero__ctas"><a class="pf-btn" href="#">Shop the tools</a><a class="pf-btn pf-btn--ghost" href="#">Book a sharpening slot</a></div>
		<ul class="pf-hero__proof"><li><?php echo panforge_icon( 'knife' ); ?>Free sharpening for life</li><li><?php echo panforge_icon( 'pin' ); ?>Every maker named</li><li><?php echo panforge_icon( 'shield' ); ?>60-day returns, even used</li></ul>
	</div>
	<div class="pf-hero__art">
		<div class="pf-hero__tile pf-hero__tile--a"><?php echo $img( 'PF-KNF-GYU210' ); ?></div>
		<div class="pf-hero__tile pf-hero__tile--b"><?php echo $img( 'PF-PAN-CS28' ); ?></div>
		<div class="pf-hero__tile pf-hero__tile--c"><?php echo $img( 'PF-SHP-WS1060' ); ?></div>
		<a class="pf-hero__tag" href="#"><span>Seki, Japan</span><strong>Gyuto Chef’s Knife 210 mm, VG-10 Damascus</strong><code>VG-10 · 61 HRC · 210 mm</code><span class="pf-weight">180 g</span></a>
	</div>
</div></section>

<section class="pf-section"><div class="pf-wrap">
	<?php panforge_section_head( 'Departments', 'A short rack of very good tools', '#', 'Shop all' ); ?>
	<ul class="pf-depts"><?php foreach ( $depts as $d ) : ?><li><a href="#"><span class="pf-depts__media"><?php echo $img( $d[2] ); ?></span><strong><?php echo esc_html( $d[0] ); ?></strong><span><?php echo (int) $d[1]; ?> tools</span></a></li><?php endforeach; ?></ul>
</div></section>

<section class="pf-section pf-section--tint"><div class="pf-wrap">
	<?php panforge_section_head( 'Cooks’ favourites', 'The tools that never go back in the drawer', '#' ); ?>
	<ul class="products columns-4">
	<?php foreach ( $cards as $c ) : ?>
		<li class="pf-card product">
			<a class="pf-card__media" href="#"><?php echo $img( $c[0] ); ?></a>
			<div class="pf-card__flags"><?php if ( $c[5] ) : ?><span class="pf-flag pf-flag--sale">Sale</span><?php endif; ?><span class="pf-flag"><?php echo esc_html( $c[7] ); ?></span></div>
			<?php if ( $c[9] ) : ?><span class="pf-card__cool"><?php echo panforge_icon( 'induction' ); ?></span><?php endif; ?>
			<div class="pf-card__body">
				<div class="pf-pills"><?php for ( $i = 0; $i < count( $c[8] ); $i += 2 ) { echo '<a class="pf-pill pf-pill--' . esc_attr( $c[8][ $i + 1 ] ) . '" href="#">' . esc_html( $c[8][ $i ] ) . '</a>'; } ?></div>
				<p class="pf-card__maker"><?php echo esc_html( $c[2] ); ?></p>
				<h2 class="pf-card__title"><a href="#"><?php echo esc_html( $c[1] ); ?></a></h2>
				<p class="pf-card__spec"><?php echo esc_html( $c[3] ); ?></p>
				<p class="pf-card__rating"><span class="pf-stars" style="--pf-rating:4.8">★★★★★</span><span>(2)</span></p>
				<div class="pf-card__price"><span class="price"><?php if ( $c[5] ) : ?><del><?php echo esc_html( $c[5] ); ?></del> <ins><?php echo esc_html( $c[4] ); ?></ins><?php else : echo esc_html( $c[4] ); endif; ?></span><span class="pf-weight"><?php echo esc_html( $c[6] ); ?></span></div>
				<?php if ( $c[10] ) : ?><p class="pf-card__restock"><?php echo panforge_icon( 'repeat' ); ?>Free sharpening for life</p><?php endif; ?>
				<div class="pf-card__actions"><a class="pf-btn pf-btn--small" href="#">Add to cart</a><button type="button" class="pf-compare-toggle"><?php echo panforge_icon( 'compare' ); ?><span>Compare</span></button></div>
			</div>
		</li>
	<?php endforeach; ?>
	</ul>
</div></section>

<section class="pf-section pf-section--origin"><div class="pf-wrap">
	<?php panforge_section_head( 'Know your metal', 'Pick by how much care you want to give', '#', 'Compare materials' ); ?>
	<div class="pf-origins pf-metals">
	<?php foreach ( array( array( 'Stainless steel', 'Forgiving', 1, 'Rust-resistant, dishwasher-tolerant pans and tough German knives. Hone often, sharpen yearly.' ), array( 'Carbon steel', 'A little love', 2, 'Sharper knives and lighter pans that season like cast iron. Wipe dry and they last a lifetime.' ), array( 'Cast iron', 'A little love', 2, 'Unmatched heat retention for searing and baking. Bare iron seasons; enamel needs nothing.' ), array( 'Copper', 'Devoted', 3, 'The fastest-reacting metal in the kitchen — for sauces, sugar and custards.' ) ) as $m ) : ?>
		<article><p class="pf-origin"><span class="pf-care-meter" data-level="<?php echo (int) $m[2]; ?>"><i></i><i></i><i></i></span>Care: <?php echo esc_html( $m[1] ); ?></p><h3><a href="#"><?php echo esc_html( $m[0] ); ?></a></h3><p><?php echo esc_html( $m[3] ); ?></p></article>
	<?php endforeach; ?>
	</div>
</div></section>

<section class="pf-section pf-section--tint"><div class="pf-wrap">
	<?php panforge_section_head( 'Shop by maker', 'Small forges, foundries and workshops — all named', '#', 'Meet our makers' ); ?>
	<ul class="pf-bakes pf-makers">
	<?php foreach ( array( array( 'KF', 'Kanemura Forge', 'A third-generation family forge in Seki, Japan, hand-finishing every blade…', 6 ), array( 'IF', 'Ironvale Foundry', 'A small Vermont foundry pouring cast iron in sand moulds…', 4 ), array( 'AR', 'Atelier Rocher', 'Normandy coppersmiths and carbon-steel spinners — hammered by hand…', 3 ) ) as $mk ) : ?>
		<li><a href="#"><span class="pf-bakes__emoji pf-makers__mono"><?php echo esc_html( $mk[0] ); ?></span><strong><?php echo esc_html( $mk[1] ); ?></strong><span><?php echo esc_html( $mk[2] ); ?></span><em class="pf-makers__count"><?php echo (int) $mk[3]; ?> tools</em></a></li>
	<?php endforeach; ?>
	</ul>
</div></section>
</main>
</body></html>
