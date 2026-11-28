<?php
/**
 * Store setup screen + one-click demo store: categories, safety terms, 20 products
 * with photos and safety passports, parent reviews, SEO landing pages, journal posts,
 * menus and store settings. Everything created is tagged so it can be removed again.
 *
 * Demo photos are downloaded from Unsplash (free to use under the Unsplash License).
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Unsplash photo URL.
 *
 * @param string $id Photo ID.
 * @param int    $w  Width.
 * @param int    $h  Height.
 * @return string
 */
function lhc_unsplash( $id, $w = 1200, $h = 1200 ) {
	return 'https://images.unsplash.com/photo-' . rawurlencode( $id ) . '?auto=format&fit=crop&w=' . (int) $w . '&h=' . (int) $h . '&q=80&fm=jpg';
}

/* --------------------------------------------------------------------------
 * Demo data
 * ------------------------------------------------------------------------ */

/**
 * Product categories: slug => [name, description, unsplash id].
 *
 * @return array
 */
function lhc_demo_categories() {
	return array(
		'sleep-nursery' => array( 'Sleep & Nursery', 'Organic crib sheets, sleep sacks and GREENGUARD Gold mattresses for a safe-sleep setup that follows the ABCs: Alone, on their Back, in a Crib.', '1544126592-807ade215a0b' ),
		'feeding'       => array( 'Feeding', 'Silicone and stainless feeding essentials made without BPA, PVC or phthalates — built for messy first bites.', '1491013516836-7db643ee125a' ),
		'bath-care'     => array( 'Bath & Care', 'Fragrance-free, EWG Verified washes, oils and soaps for brand-new skin.', '1537673156864-5d2c72de7824' ),
		'play'          => array( 'Play', 'Wooden and non-toxic toys tested to ASTM F963 — no lead paint, no phthalates, no small-part surprises.', '1515488042361-ee00e0ddd4e4' ),
		'babyproofing'  => array( 'Babyproofing', 'No-drill locks, soft corner guards and everything you need to make each room crawl-ready.', '1618220179428-22790b461013' ),
		'clothing'      => array( 'Clothing', 'Organic, OEKO-TEX tested layers that are gentle on skin and tough in the wash.', '1622290291468-a28f7a7dc6a8' ),
		'bundles'       => array( 'Bundles', 'Curated sets that cover the essentials in one go — and cost less than buying separately.', '1510154221590-ff63e90a136f' ),
		'services'      => array( 'Services', 'Expert, judgement-free help setting up a safer home.', '1476703993599-0035a21b17a9' ),
	);
}

/**
 * Demo products.
 *
 * @return array
 */
function lhc_demo_products() {
	$all_ages = array( 'newborn', '3-6-months', '6-12-months', '12-24-months', '2-years-plus' );
	return array(
		array(
			'slug'      => 'cloudrest-organic-crib-sheet',
			'name'      => 'Cloudrest Organic Cotton Crib Sheet',
			'cat'       => 'sleep-nursery',
			'price'     => '34',
			'sale'      => '29',
			'stock'     => 48,
			'img'       => '1555252333-9f8e92e65df9',
			'featured'  => true,
			'short'     => 'Breathable, buttery-soft organic percale with an all-around elastic fit that stays put — no bunching, no loose fabric.',
			'desc'      => 'Safe sleep starts with a firm, flat surface and a sheet that fits like a glove. Cloudrest is cut from GOTS-certified organic cotton percale and finished with a full elastic edge so it hugs the mattress tightly, even after dozens of washes. Tested to OEKO-TEX Standard 100, Product Class I — the strictest class, intended for baby articles.',
			'age'       => array( 'newborn', '3-6-months', '6-12-months', '12-24-months' ),
			'std'       => array( 'gots-organic', 'oeko-tex-100' ),
			'free'      => array( 'flame-retardants', 'formaldehyde' ),
			'highlight' => 'Parent favourite',
			'materials' => '100% GOTS organic cotton percale, low-impact dyes',
			'tested'    => 'OEKO-TEX Standard 100, Class I (demo data)',
			'care'      => "Wash warm before first use.\nFitted sheets only — keep the crib free of pillows, bumpers and loose bedding.\nTumble dry low to limit shrinkage.",
			'specs'     => "Fits: Standard crib mattress (28 × 52 in)\nPocket depth: 6 in\nWeave: Percale, 200 thread count\nMade in: Portugal",
		),
		array(
			'slug'      => 'hush-muslin-sleep-sack',
			'name'      => 'Hush Muslin Sleep Sack, TOG 0.5',
			'cat'       => 'sleep-nursery',
			'price'     => '42',
			'stock'     => 36,
			'img'       => '1546015720-b8b30df5aa27',
			'featured'  => true,
			'short'     => 'A wearable blanket in airy two-layer muslin — keeps little ones cosy without loose bedding in the crib.',
			'desc'      => 'Sleep sacks replace loose blankets, one of the simplest safe-sleep upgrades you can make. Hush is sleeveless for airflow, has room for hips to move naturally and opens with an inverted two-way zip for easy night changes.',
			'age'       => array( 'newborn', '3-6-months', '6-12-months' ),
			'std'       => array( 'oeko-tex-100', 'gots-organic' ),
			'free'      => array( 'flame-retardants', 'formaldehyde' ),
			'highlight' => 'Safe-sleep pick',
			'materials' => 'Two-layer organic cotton muslin, covered two-way zip',
			'tested'    => 'Third-party textile lab, 2026 (demo data)',
			'care'      => "Pick the TOG for your room temperature and dress baby in one light layer underneath.\nNever use with a hood or weighted inserts.\nCheck the zip garage is closed before sleep.",
			'specs'     => "TOG rating: 0.5 (24–27 °C rooms)\nSizes: 0–6 m, 6–12 m\nZip: Two-way, covered pull\nArms: Sleeveless",
		),
		array(
			'slug'      => 'breathe-easy-organic-crib-mattress',
			'name'      => 'Breathe-Easy Organic Crib Mattress',
			'cat'       => 'sleep-nursery',
			'price'     => '289',
			'sale'      => '259',
			'stock'     => 14,
			'img'       => '1544126592-807ade215a0b',
			'featured'  => true,
			'short'     => 'Extra-firm infant side, firm toddler side and a wipe-clean, PVC-free waterproof cover. GREENGUARD Gold certified for low emissions.',
			'desc'      => 'Babies spend up to 16 hours a day on their mattress, so what it is made of — and what it gives off — matters. Breathe-Easy uses an organic cotton cover, a recyclable steel spring core and a plant-based fire barrier instead of chemical flame retardants.',
			'age'       => $all_ages,
			'std'       => array( 'greenguard-gold', 'gots-organic', 'cpsia-compliant' ),
			'free'      => array( 'flame-retardants', 'pvc', 'phthalates', 'formaldehyde' ),
			'highlight' => 'GREENGUARD Gold',
			'materials' => 'Organic cotton cover, food-grade polyethylene waterproofing, steel spring core, silica fire barrier',
			'tested'    => 'UL GREENGUARD Gold program (demo data)',
			'care'      => "Use the firmer infant side for babies under 12 months.\nThere should be no gap wider than two fingers between mattress and crib.\nAir out for a few hours after unboxing.",
			'specs'     => "Size: 27.25 × 51.63 × 6 in\nFirmness: Extra-firm / firm (dual-sided)\nWeight: 7.9 kg\nWaterproof: Yes, PVC-free",
		),
		array(
			'slug'      => 'suction-stay-silicone-plate-set',
			'name'      => 'Suction-Stay Silicone Plate & Spoon Set',
			'cat'       => 'feeding',
			'price'     => '26',
			'stock'     => 60,
			'img'       => '1491013516836-7db643ee125a',
			'featured'  => true,
			'short'     => 'A divided plate that grips the tray, plus two soft-tip spoons sized for first bites. Platinum food-grade silicone.',
			'desc'      => 'The suction base keeps dinner on the tray (mostly). Made from platinum-cured, food-grade silicone with no fillers, so it is safe in the dishwasher and microwave and will not crack, chip or leach.',
			'age'       => array( '6-12-months', '12-24-months', '2-years-plus' ),
			'std'       => array( 'cpsia-compliant' ),
			'free'      => array( 'bpa', 'phthalates', 'pvc', 'lead' ),
			'highlight' => 'Mess-proof',
			'materials' => '100% platinum food-grade silicone',
			'tested'    => 'CPSC-accepted third-party lab (demo data)',
			'care'      => "Stick to a clean, smooth, dry surface.\nAlways supervise meals and cut food to age-appropriate sizes.\nInspect for tears before each use.",
			'specs'     => "Pieces: Divided plate + 2 spoons\nDishwasher safe: Yes, top rack\nMicrowave safe: Yes\nSuction base: Yes",
		),
		array(
			'slug'      => 'first-bites-silicone-bib',
			'name'      => 'First Bites Catch-All Silicone Bib',
			'cat'       => 'feeding',
			'price'     => '16',
			'stock'     => 80,
			'img'       => '1617331140180-e8262094733a',
			'short'     => 'A soft, wipe-clean bib with a wide pocket that actually catches the peas.',
			'desc'      => 'Four neck settings grow with your baby, and the flexible silicone rinses clean in seconds — no stains, no mildew, no plastic coating.',
			'age'       => array( '6-12-months', '12-24-months' ),
			'std'       => array( 'cpsia-compliant' ),
			'free'      => array( 'bpa', 'phthalates', 'pvc', 'lead' ),
			'materials' => 'Food-grade silicone, 4-setting adjustable neck',
			'tested'    => 'CPSC-accepted third-party lab (demo data)',
			'care'      => "Remove after meals — not for sleep or unsupervised wear.\nRinse and air dry.",
			'specs'     => "Pocket: Wide catch-all\nDishwasher safe: Yes",
		),
		array(
			'slug'      => 'calm-botanicals-baby-wash',
			'name'      => 'Calm Botanicals Fragrance-Free Baby Wash',
			'cat'       => 'bath-care',
			'price'     => '16',
			'stock'     => 70,
			'img'       => '1631729371254-42c2892f0e6e',
			'featured'  => true,
			'short'     => 'A tear-free, fragrance-free hair & body wash with colloidal oatmeal for brand-new skin.',
			'desc'      => 'Formulated without synthetic fragrance, parabens or phthalates, and with every ingredient disclosed on the label. Gentle plant-derived cleansers rinse clean without stripping the skin barrier.',
			'age'       => $all_ages,
			'std'       => array( 'ewg-verified' ),
			'free'      => array( 'fragrance', 'parabens', 'phthalates' ),
			'highlight' => 'Fragrance-free',
			'materials' => 'Plant-derived cleansers, colloidal oatmeal, glycerin',
			'tested'    => 'Dermatologist-reviewed, EWG Verified (demo data)',
			'care'      => "Patch test on a small area first.\nNever leave baby unattended in the bath, even for a moment.\nRinse thoroughly.",
			'specs'     => "Size: 8 fl oz / 236 ml\npH: 5.5, skin-balanced\nPump: Yes, lockable",
		),
		array(
			'slug'      => 'pure-castile-baby-bar-soap',
			'name'      => 'Pure Castile Baby Bar Soap, 3-pack',
			'cat'       => 'bath-care',
			'price'     => '18',
			'stock'     => 55,
			'img'       => '1600857544200-b2f666a9a2ec',
			'short'     => 'Cold-processed olive oil castile bars — unscented, plastic-free and gentle enough for daily baths.',
			'desc'      => 'Made in small batches with just a handful of ingredients and cured for six weeks for a mild, creamy lather.',
			'age'       => array( '3-6-months', '6-12-months', '12-24-months', '2-years-plus' ),
			'std'       => array(),
			'free'      => array( 'fragrance', 'parabens' ),
			'materials' => 'Saponified olive oil, water — unscented',
			'tested'    => 'Batch-tested for pH (demo data)',
			'care'      => "Store on a draining dish to keep bars firm.\nAvoid eyes; rinse with water if contact occurs.",
			'specs'     => "Pack: 3 × 100 g bars\nPackaging: Paper, plastic-free",
		),
		array(
			'slug'      => 'gentle-baby-massage-oil',
			'name'      => 'Gentle Baby Massage Oil, Unscented',
			'cat'       => 'bath-care',
			'price'     => '22',
			'stock'     => 40,
			'img'       => '1608571423902-eed4a5ad8108',
			'short'     => 'Cold-pressed sunflower oil with vitamin E for calming bedtime massage — nothing else.',
			'desc'      => 'A single-ingredient-style oil in amber glass, chosen because sunflower seed oil is gentle and fragrance-free.',
			'age'       => array( 'newborn', '3-6-months', '6-12-months', '12-24-months' ),
			'std'       => array( 'ewg-verified' ),
			'free'      => array( 'fragrance', 'parabens', 'phthalates' ),
			'materials' => 'Cold-pressed sunflower seed oil, vitamin E',
			'tested'    => 'EWG Verified (demo data)',
			'care'      => "Patch test first; stop if redness appears.\nKeep the glass bottle away from little hands.",
			'specs'     => "Size: 100 ml\nBottle: Amber glass with dropper",
		),
		array(
			'slug'      => 'maple-stacking-blocks',
			'name'      => 'Maple Stacking Blocks, 24 pieces',
			'cat'       => 'play',
			'price'     => '46',
			'stock'     => 25,
			'img'       => '1575364289437-fb1479d52732',
			'featured'  => true,
			'short'     => 'Heirloom maple blocks in soft colours, finished with water-based paints and beeswax.',
			'desc'      => 'Blocks teach balance, cause-and-effect and patience. Ours are sanded smooth, sized well above small-parts limits and tested to ASTM F963 and CPSIA lead limits.',
			'age'       => array( '12-24-months', '2-years-plus' ),
			'std'       => array( 'astm-f963', 'cpsia-compliant', 'fsc-wood' ),
			'free'      => array( 'lead', 'bpa', 'phthalates' ),
			'highlight' => 'Heirloom wood',
			'materials' => 'FSC-certified maple, water-based paints, beeswax finish',
			'tested'    => 'ASTM F963 + CPSIA, CPSC-accepted lab (demo data)',
			'care'      => "Wipe with a damp cloth; do not soak.\nCheck for chips or splinters regularly.\nSupervise play.",
			'specs'     => "Pieces: 24\nBlock size: 4 cm\nFinish: Water-based paint, beeswax",
		),
		array(
			'slug'      => 'little-loco-wooden-train-set',
			'name'      => 'Little Loco Wooden Train Set',
			'cat'       => 'play',
			'price'     => '58',
			'stock'     => 18,
			'img'       => '1596461404969-9ae70f2830c1',
			'short'     => 'A 32-piece beechwood railway with fully enclosed magnetic couplers.',
			'desc'      => 'Every magnet is sealed inside the wood, so no loose magnets can ever be swallowed. Compatible with most wooden rail systems.',
			'age'       => array( '2-years-plus' ),
			'std'       => array( 'astm-f963', 'cpsia-compliant', 'fsc-wood' ),
			'free'      => array( 'lead', 'bpa', 'phthalates', 'pvc' ),
			'materials' => 'FSC beech wood, water-based stains, enclosed magnets',
			'tested'    => 'ASTM F963 (incl. magnet requirements) (demo data)',
			'care'      => "Discard any piece if a magnet becomes exposed.\nWipe clean; do not submerge.",
			'specs'     => "Pieces: 32\nMagnets: Fully enclosed\nCompatible: Standard wooden rail",
		),
		array(
			'slug'      => 'roll-along-beechwood-cars',
			'name'      => 'Roll-Along Beechwood Cars, set of 4',
			'cat'       => 'play',
			'price'     => '28',
			'stock'     => 40,
			'img'       => '1560859251-d563a49c5e4a',
			'short'     => 'Chunky, easy-grip cars with quiet latex-free tyres for first push-and-go play.',
			'desc'      => 'Solid beech bodies with rounded edges and an unpainted, plant-oil finish — nothing to chip and nothing to chew off.',
			'age'       => array( '12-24-months', '2-years-plus' ),
			'std'       => array( 'astm-f963', 'cpsia-compliant' ),
			'free'      => array( 'lead', 'bpa' ),
			'materials' => 'Solid beech, latex-free TPE tyres, plant-oil finish',
			'tested'    => 'ASTM F963 (demo data)',
			'care'      => "Wipe clean.\nCheck wheels and axles regularly.",
			'specs'     => "Pieces: 4 cars\nLength: 9 cm each",
		),
		array(
			'slug'      => 'soft-landing-reversible-play-mat',
			'name'      => 'Soft Landing Reversible Play Mat',
			'cat'       => 'play',
			'price'     => '119',
			'sale'      => '99',
			'stock'     => 22,
			'img'       => '1515488042361-ee00e0ddd4e4',
			'featured'  => true,
			'short'     => 'A thick, waterproof, PVC-free foam mat for tummy time, first sits and wobbly first steps.',
			'desc'      => 'Most foam mats are PVC with plasticisers. Ours uses an XPE foam core with a TPU skin — no PVC, no phthalates, no formaldehyde — and folds flat for storage.',
			'age'       => $all_ages,
			'std'       => array( 'cpsia-compliant' ),
			'free'      => array( 'pvc', 'phthalates', 'bpa', 'formaldehyde', 'lead' ),
			'highlight' => 'PVC-free',
			'materials' => 'XPE foam core, TPU coating',
			'tested'    => 'Third-party chemical testing (demo data)',
			'care'      => "Use on a flat floor away from stairs and furniture edges.\nWipe with mild soap and water.\nTummy time is supervised time.",
			'specs'     => "Size: 200 × 140 cm\nThickness: 1.5 cm\nWaterproof: Yes\nFolds: 4 panels",
		),
		array(
			'slug'      => 'magnetic-cabinet-lock-kit',
			'name'      => 'Magnetic Cabinet Lock Kit, 8 locks',
			'cat'       => 'babyproofing',
			'price'     => '32',
			'stock'     => 50,
			'img'       => '1513694203232-719a280e022f',
			'featured'  => true,
			'short'     => 'Invisible, no-drill magnetic locks for kitchen and bathroom cabinets.',
			'desc'      => 'Locks mount inside the cabinet with strong adhesive and open only with the magnetic key, so cleaning products and sharp objects stay out of reach.',
			'age'       => array( '6-12-months', '12-24-months', '2-years-plus' ),
			'std'       => array(),
			'free'      => array( 'bpa' ),
			'highlight' => 'No-drill install',
			'materials' => 'ABS housing, adhesive mount, magnetic key',
			'tested'    => 'Pull-force tested (demo data)',
			'care'      => "Keep the magnetic key out of children's reach.\nLet adhesive cure 24 hours before use.\nTest each latch weekly.",
			'specs'     => "Locks: 8 + 2 keys\nInstall: Adhesive, no drilling\nFits: Doors up to 2 cm thick",
		),
		array(
			'slug'      => 'clear-rounded-corner-guards',
			'name'      => 'Clear Rounded Corner Guards, 12-pack',
			'cat'       => 'babyproofing',
			'price'     => '15',
			'stock'     => 90,
			'img'       => '1600210492486-724fe5c67fb0',
			'short'     => 'Soft, odour-free silicone guards that cushion sharp table and shelf corners.',
			'desc'      => 'Clear and low-profile so they blend into your furniture, with pre-applied adhesive that holds without damaging finishes.',
			'age'       => array( '6-12-months', '12-24-months', '2-years-plus' ),
			'std'       => array(),
			'free'      => array( 'pvc', 'phthalates', 'bpa' ),
			'materials' => 'Silicone, pre-applied adhesive',
			'tested'    => 'Adhesion tested (demo data)',
			'care'      => "Clean surfaces with alcohol before applying.\nCheck adhesion monthly and replace loose guards — they can be a choking hazard.",
			'specs'     => "Pack: 12\nColour: Clear",
		),
		array(
			'slug'      => 'little-bear-organic-footed-sleeper',
			'name'      => 'Little Bear Organic Footed Sleeper',
			'cat'       => 'clothing',
			'price'     => '38',
			'stock'     => 30,
			'img'       => '1522771930-78848d9293e8',
			'short'     => 'Snug-fit organic cotton sleeper with a two-way zip — warm, soft and made without flame retardants.',
			'desc'      => 'Children’s sleepwear must either be flame resistant or snug-fitting. We choose snug-fit, so there are no chemical flame retardants touching your baby’s skin all night.',
			'age'       => array( '3-6-months', '6-12-months', '12-24-months' ),
			'std'       => array( 'gots-organic', 'cpsia-compliant' ),
			'free'      => array( 'flame-retardants', 'formaldehyde' ),
			'materials' => 'Organic cotton fleece, nickel-free zip',
			'tested'    => 'CPSIA + 16 CFR 1615/1616 snug-fit (demo data)',
			'care'      => "Snug-fit sleepwear should fit closely to the body.\nWash inside out, cold.\nCheck zips and seams regularly.",
			'specs'     => "Closure: Two-way zip\nFit: Snug-fit\nSizes: 3–24 months",
		),
		array(
			'slug'      => 'newborn-organic-knit-beanie',
			'name'      => 'Newborn Organic Knit Beanie',
			'cat'       => 'clothing',
			'price'     => '19',
			'stock'     => 45,
			'img'       => '1604917621956-10dfa7cce2e7',
			'short'     => 'A soft, stretchy organic cotton knit for daytime outings and first photos.',
			'desc'      => 'Hand-finished seams sit flat against delicate skin.',
			'age'       => array( 'newborn' ),
			'std'       => array( 'gots-organic', 'oeko-tex-100' ),
			'free'      => array( 'formaldehyde' ),
			'materials' => 'Organic cotton rib knit',
			'tested'    => 'OEKO-TEX Standard 100 (demo data)',
			'care'      => "For daytime wear only — remove hats for sleep.\nHand wash cool, dry flat.",
			'specs'     => "Size: 0–3 months\nKnit: 2×2 rib",
		),
		array(
			'slug'      => 'take-home-organic-layette-set',
			'name'      => 'Take-Home Organic Layette Set',
			'cat'       => 'clothing',
			'price'     => '64',
			'stock'     => 20,
			'img'       => '1622290291468-a28f7a7dc6a8',
			'short'     => 'Everything for the first ride home: kimono bodysuit, footed pant, mitts and hat.',
			'desc'      => 'Kimono-style wrap means nothing goes over baby’s head; nickel-free snaps keep changes quick.',
			'age'       => array( 'newborn', '3-6-months' ),
			'std'       => array( 'gots-organic', 'oeko-tex-100', 'cpsia-compliant' ),
			'free'      => array( 'formaldehyde', 'flame-retardants' ),
			'materials' => 'Organic cotton interlock, nickel-free snaps',
			'tested'    => 'OEKO-TEX Standard 100 + CPSIA (demo data)',
			'care'      => "Wash before first wear.\nRemove hat and mitts for sleep.",
			'specs'     => "Includes: Bodysuit, pant, mitts, hat\nSizes: Newborn, 0–3 m",
		),
		array(
			'slug'      => 'newborn-safe-sleep-bundle',
			'name'      => 'Newborn Safe Sleep Bundle',
			'cat'       => 'bundles',
			'price'     => '159',
			'sale'      => '129',
			'stock'     => 12,
			'img'       => '1510154221590-ff63e90a136f',
			'featured'  => true,
			'short'     => '<ul><li>2 × Cloudrest organic crib sheets</li><li>Hush muslin sleep sack (TOG 0.5)</li><li>Newborn organic knit beanie (daytime)</li><li>Printable safe-sleep checklist</li></ul>',
			'desc'      => 'Our most-gifted set: everything you need for a bare, safe crib from night one.',
			'age'       => array( 'newborn', '3-6-months' ),
			'std'       => array( 'gots-organic', 'oeko-tex-100' ),
			'free'      => array( 'flame-retardants', 'formaldehyde' ),
			'highlight' => 'Bundle & save',
			'materials' => 'Organic cotton throughout',
			'tested'    => 'See individual products (demo data)',
			'care'      => 'Remember the ABCs of safe sleep: Alone, on their Back, in a Crib.',
			'specs'     => "Items: 4\nGift-ready box: Yes",
		),
		array(
			'slug'      => 'starter-babyproofing-kit',
			'name'      => 'Starter Babyproofing Kit',
			'cat'       => 'bundles',
			'price'     => '59',
			'sale'      => '49',
			'stock'     => 16,
			'img'       => '1586023492125-27b2c045efd7',
			'short'     => '<ul><li>8 magnetic cabinet locks</li><li>12 clear corner guards</li><li>24 outlet covers</li><li>Room-by-room checklist</li></ul>',
			'desc'      => 'Get crawl-ready in an afternoon. Everything installs without drilling.',
			'age'       => array( '6-12-months', '12-24-months' ),
			'std'       => array(),
			'free'      => array( 'pvc', 'phthalates', 'bpa' ),
			'highlight' => 'Bundle & save',
			'materials' => 'See individual products',
			'tested'    => 'See individual products (demo data)',
			'care'      => 'Store magnetic keys out of reach and re-check every lock and guard monthly.',
			'specs'     => "Items: 44 pieces\nInstall: No drilling",
		),
		array(
			'slug'      => 'in-home-babyproofing-audit',
			'name'      => 'In-Home Babyproofing Audit (90 min)',
			'cat'       => 'services',
			'price'     => '79',
			'virtual'   => true,
			'img'       => '1476703993599-0035a21b17a9',
			'short'     => '<ul><li>90-minute room-by-room visit</li><li>Written report with prioritised fixes</li><li>10% off products we recommend</li><li>Local areas only — we confirm by email</li></ul>',
			'desc'      => 'A Lullhaven safety specialist walks your home with you, from stair gates to blind cords, and leaves you with a clear, prioritised plan. After checkout we will email you to schedule.',
			'age'       => $all_ages,
			'std'       => array(),
			'free'      => array(),
			'materials' => '',
			'tested'    => '',
			'care'      => '',
			'specs'     => "Duration: 90 minutes\nIncludes: Written report",
		),
	);
}

/**
 * Review pool: [rating, author, text, child age key].
 *
 * @return array
 */
function lhc_demo_reviews() {
	return array(
		array( 5, 'Priya S.', 'Washed it five times already and it still fits tight on the mattress. Love that there is nothing loose in the crib.', '0-3' ),
		array( 5, 'Marcus T.', 'Exactly what I wanted to find — clear info on what it is made of and what it was tested to. Quality is lovely.', '3-6' ),
		array( 4, 'Hannah L.', 'Really soft and well made. Took off one star because it shrank a little in the dryer, but it still fits.', '6-12' ),
		array( 5, 'Jo M.', 'Our daughter sleeps so much better since we switched. The zip from the bottom is genius for night changes.', '0-3' ),
		array( 5, 'Daniel R.', 'We compared five options on the compare page and this ticked every box. Arrived fast and well packed.', 'expecting' ),
		array( 4, 'Aisha K.', 'Great product. Would love more colour options but the safety details are what sold me.', '12-24' ),
		array( 5, 'Lena W.', 'No smell at all out of the box, which was a big deal for us after a previous purchase from elsewhere.', '3-6' ),
		array( 5, 'Tom B.', 'Sturdy, beautifully finished and my son has not managed to chip a single piece yet — and he has tried.', '24+' ),
		array( 3, 'Grace P.', 'Does the job. The suction is strong on our high chair tray but not on our wooden table.', '6-12' ),
		array( 5, 'Sofia G.', 'The free safety consult recommended this and I am so glad. Installed in ten minutes, no drilling.', '6-12' ),
		array( 5, 'Ben A.', 'Gentle on my baby’s eczema-prone skin. No fragrance means no flare-ups.', '0-3' ),
		array( 4, 'Chloe D.', 'Lovely quality. Delivery took a day longer than expected but customer service kept me updated.', '12-24' ),
		array( 5, 'Ravi N.', 'Bought the bundle as a shower gift and the parents-to-be loved it. Beautiful packaging too.', 'expecting' ),
		array( 5, 'Emma F.', 'Finally a store that explains certifications in plain English. This is our go-to now.', '3-6' ),
	);
}

/**
 * Landing / SEO pages: slug => [title, excerpt, blocks, template].
 * Product IDs are substituted for {id:slug} tokens.
 *
 * @return array
 */
function lhc_demo_pages() {
	$p  = function ( $text ) {
		return "<!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph -->\n\n";
	};
	$h  = function ( $text ) {
		return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $text . "</h2>\n<!-- /wp:heading -->\n\n";
	};
	$sc = function ( $code ) {
		return "<!-- wp:shortcode -->\n" . $code . "\n<!-- /wp:shortcode -->\n\n";
	};
	$faq = function ( $items, $title = 'Frequently asked questions' ) use ( $sc ) {
		$inner = '';
		foreach ( $items as $q => $a ) {
			$inner .= '[lullhaven_faq_item question="' . esc_attr( $q ) . '"]' . $a . '[/lullhaven_faq_item]' . "\n";
		}
		return $sc( '[lullhaven_faq title="' . esc_attr( $title ) . "\"]\n" . $inner . '[/lullhaven_faq]' );
	};
	$landing = 'templates/landing.php';

	return array(
		'home'                     => array( 'Home', '', '', '' ),
		'journal'                  => array( 'Journal', 'Safety guides, product explainers and honest advice for new parents.', '', '' ),
		'compare'                  => array( 'Compare', 'Line up safety standards, materials, ages and price side by side.', $sc( '[lullhaven_compare]' ), $landing ),
		'safety-consult'           => array(
			'Free Nursery Safety Consult',
			'Book a free 20-minute video call with a Lullhaven safety specialist. We’ll walk your nursery with you and send a personalised shortlist.',
			$h( 'Book in under a minute' )
			. $p( 'Tell us a little about your home and when suits you. We’ll confirm a time by email within one business day — no sales pitch, no obligation.' )
			. $sc( '[lullhaven_booking]' )
			. $faq(
				array(
					'Is the consult really free?' => 'Yes. Video and phone consults are free. If you would like someone to visit your home, see our In-Home Babyproofing Audit on the pricing page.',
					'What should I have ready?'   => 'Your phone or laptop camera, and access to the nursery, stairs and any furniture you want checked.',
					'Is this medical advice?'     => 'No. We offer general product-safety guidance. Always follow your pediatrician’s advice for your child.',
				)
			),
			$landing,
		),
		'bundles-pricing'          => array(
			'Bundles & Pricing',
			'Simple, transparent pricing on our safety-checked bundles and services — start free with a nursery safety call.',
			$sc( '[lullhaven_pricing ids="{id:starter-babyproofing-kit},{id:newborn-safe-sleep-bundle},{id:in-home-babyproofing-audit}" featured="{id:newborn-safe-sleep-bundle}"]' )
			. $h( 'What every order includes' )
			. $p( 'Free shipping over the threshold shown at checkout, 60-day returns on unused items, a safety passport for every product and real humans on chat and email seven days a week.' )
			. $faq(
				array(
					'Are bundles cheaper than buying separately?' => 'Yes — every bundle is priced below the combined price of its items. The saving is shown on each card.',
					'Can I swap items in a bundle?'              => 'Message us after ordering and we will happily swap sizes or colours of equal value.',
					'How do I pay?'                             => 'All major cards and digital wallets at our secure checkout. You will receive an order confirmation email straight away.',
				)
			),
			$landing,
		),
		'reviews'                  => array(
			'Parent Reviews',
			'Real reviews from verified Lullhaven parents — the good, the bad and the messy.',
			$sc( '[lullhaven_reviews limit="18"]' ),
			$landing,
		),
		'track-order'              => array(
			'Track Your Order',
			'Check where your order is — from packing to your doorstep.',
			$sc( '[lullhaven_order_status]' ),
			$landing,
		),
		'safety-standards'         => array(
			'Our Safety Standards',
			'What “baby-safe” means at Lullhaven: the certifications we look for, the chemicals we avoid and how we check every product.',
			$h( 'Our three-step check' )
			. $p( '<strong>1. Paperwork first.</strong> We ask every maker for current test reports and certificates, not just marketing claims. <strong>2. Materials disclosed.</strong> If a brand will not tell us what something is made of, we do not stock it. <strong>3. Hands-on testing.</strong> Our team uses every product at home — washes, drops, chews and all.' )
			. $h( 'The standards we look for' )
			. $sc( '[lullhaven_standards]' )
			. $faq(
				array(
					'Does “certified” mean a product is 100% risk-free?' => 'No product is risk-free. Certifications show a product met specific test criteria. Always follow age guidance and supervise children.',
					'What does “made without” mean?'                      => 'It means the maker has told us — and where possible shown test results — that the substance is not intentionally added.',
					'Can I see test reports?'                            => 'Where a maker allows it, we link the certificate in the product’s Safety & materials tab. Just ask if you need more.',
				)
			),
			$landing,
		),
		'best-organic-crib-sheets' => array(
			'Best Organic Crib Sheets & Sleep Gear, Compared',
			'We compared our safe-sleep essentials on certifications, materials, fit and price so you can choose in minutes.',
			$p( 'A safe crib is a bare crib: a firm mattress, a tight fitted sheet and a wearable blanket instead of loose bedding. Here is how our sleep essentials compare on the things that matter.' )
			. $sc( '[lullhaven_compare ids="{id:cloudrest-organic-crib-sheet},{id:hush-muslin-sleep-sack},{id:breathe-easy-organic-crib-mattress}" title="Sleep essentials side by side"]' )
			. $h( 'How to choose' )
			. $p( '<strong>Mattress first:</strong> look for low-emission certification such as GREENGUARD Gold and a snug fit. <strong>Then the sheet:</strong> organic, fitted all the way around. <strong>Finally warmth:</strong> pick a sleep sack TOG that matches your room temperature.' )
			. $faq(
				array(
					'Do I need an organic crib sheet?' => 'Not strictly, but organic and OEKO-TEX tested fabrics limit exposure to pesticide residues and harmful finishing chemicals on something your baby breathes against for hours.',
					'What TOG sleep sack should I use?' => 'Roughly: TOG 0.5 for warm rooms (24–27 °C), TOG 1.0 for 20–24 °C and TOG 2.5 for cooler rooms (16–20 °C).',
				)
			),
			$landing,
		),
		'wooden-vs-plastic-toys'   => array(
			'Wooden vs. Plastic Baby Toys: A Safety Comparison',
			'Wood or plastic? We compare finishes, chemicals and durability — with the toys we trust side by side.',
			$p( 'Both wooden and plastic toys can be safe when they are tested to ASTM F963 and CPSIA. The differences are in finishes, plasticisers and how they wear over time.' )
			. $sc( '[lullhaven_compare ids="{id:maple-stacking-blocks},{id:little-loco-wooden-train-set},{id:roll-along-beechwood-cars},{id:soft-landing-reversible-play-mat}" title="Our toy picks compared"]' )
			. $faq(
				array(
					'Is painted wood safe?'            => 'Yes, when the paint meets ASTM F963 heavy-metal limits and CPSIA lead limits. Look for water-based finishes and check for chips.',
					'Which plastics should I avoid?'   => 'Many parents avoid PVC (vinyl) and toys with phthalate plasticisers. Look for “PVC-free” and “phthalate-free” claims backed by testing.',
				)
			),
			$landing,
		),
		'fragrance-free-baby-bath' => array(
			'Fragrance-Free Baby Bath Products, Compared',
			'Gentle, fragrance-free washes, soaps and oils for sensitive newborn skin — compared on ingredients and certifications.',
			$sc( '[lullhaven_compare ids="{id:calm-botanicals-baby-wash},{id:pure-castile-baby-bar-soap},{id:gentle-baby-massage-oil}" title="Bath & care compared"]' )
			. $faq(
				array(
					'Why fragrance-free?' => '“Fragrance” can hide dozens of undisclosed ingredients and is a common trigger for skin irritation. Fragrance-free is the gentlest starting point.',
				)
			),
			$landing,
		),
		'our-promise'              => array(
			'Our Promise',
			'We started Lullhaven because shopping for a baby should not require a chemistry degree.',
			$h( 'Fewer, better, safer' )
			. $p( 'We stock a deliberately small range. Every product has a safety passport that lists its materials, the standards it meets and how to use it safely. If we cannot verify it, we do not sell it.' )
			. $h( 'Radical transparency' )
			. $p( 'We publish what we look for, what we avoid and where we fall short. When a maker changes a formula, we re-check it.' )
			. $h( 'Real humans, seven days a week' )
			. $p( 'Questions about a product, an order or a safety worry? Our team answers by chat and email every day — or book a free consult.' ),
			$landing,
		),
		'shipping-returns'         => array(
			'Shipping & Returns',
			'Fast, tracked shipping and 60-day returns on unused items.',
			$h( 'Shipping' )
			. $p( 'Orders placed before 2pm on weekdays ship the same day. Every order is tracked and you will get an email the moment it ships.' )
			. $h( 'Returns' )
			. $p( 'Unused items in original packaging can be returned within 60 days. For hygiene, opened bath & care products and used mattresses cannot be returned unless faulty.' ),
			'',
		),
		'help-faq'                 => array(
			'Help & FAQ',
			'Answers to common questions about orders, products and safety.',
			$faq(
				array(
					'Where is my order?'                 => 'Use the Track Your Order page with your order number and email, or sign in to your account.',
					'Which payment methods do you take?' => 'All major credit and debit cards plus digital wallets through our secure checkout.',
					'How do you choose products?'        => 'Every product passes our three-step check. See Our Safety Standards for details.',
					'Do you ship internationally?'       => 'We currently ship within the country shown at checkout.',
				),
				'Orders & products'
			),
			'',
		),
	);
}

/**
 * Journal posts: [title, excerpt, content, image unsplash id].
 *
 * @return array
 */
function lhc_demo_posts() {
	return array(
		array(
			'The Safe-Sleep Checklist for the First Year',
			'Firm, flat, bare and on their back: a simple, printable checklist for a safer crib.',
			"<!-- wp:paragraph -->\n<p>Most safe-sleep advice fits on a sticky note: <strong>Alone, on their Back, in a Crib</strong>. Here is how to put it into practice.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul><li>Use a firm, flat mattress that fits the crib with no gaps.</li><li>Use only a tight fitted sheet — no pillows, bumpers, blankets or toys.</li><li>Dress baby in a sleep sack instead of loose blankets.</li><li>Keep the room comfortably cool and choose a TOG to match.</li><li>Always place baby on their back for every sleep.</li></ul>\n<!-- /wp:list -->\n\n<!-- wp:paragraph -->\n<p>Not sure your setup is right? Book a free nursery safety consult and we will check it with you on video.</p>\n<!-- /wp:paragraph -->",
			'1544126592-807ade215a0b',
		),
		array(
			'How to Read a Toy Safety Label',
			'ASTM F963, CPSIA, CE, “non-toxic”… what the marks on a toy box actually tell you.',
			"<!-- wp:paragraph -->\n<p>Toy packaging is crowded with claims. Some are tested standards, some are marketing. Here is a quick decoder.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul><li><strong>ASTM F963</strong> — the U.S. toy safety standard covering small parts, sharp edges, magnets and heavy metals in paint.</li><li><strong>CPSIA</strong> — the law behind third-party lead and phthalate testing for children’s products.</li><li><strong>Age grading</strong> — “0–3” warnings usually mean small parts. Take them seriously.</li><li><strong>“Non-toxic”</strong> — not a regulated term on its own. Look for the tests behind it.</li></ul>\n<!-- /wp:list -->",
			'1575364289437-fb1479d52732',
		),
		array(
			'Babyproofing by Age: What to Do and When',
			'From newborn to toddler, a timeline of babyproofing jobs so you are always one step ahead.',
			"<!-- wp:paragraph -->\n<p>You do not need to babyproof everything on day one. Here is when each job tends to matter.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list -->\n<ul><li><strong>Before birth:</strong> safe crib setup, smoke and CO alarms, water heater at a safe temperature.</li><li><strong>4–6 months (rolling):</strong> never leave baby on raised surfaces; start anchoring furniture.</li><li><strong>6–10 months (crawling):</strong> cabinet locks, outlet covers, corner guards, stair gates.</li><li><strong>10+ months (cruising):</strong> secure blind cords, lock toilet lids, move breakables up high.</li></ul>\n<!-- /wp:list -->",
			'1586023492125-27b2c045efd7',
		),
	);
}

/* --------------------------------------------------------------------------
 * Installer helpers
 * ------------------------------------------------------------------------ */

/**
 * Download an Unsplash photo into the media library (cached by photo ID).
 *
 * @param string $photo_id Unsplash photo ID.
 * @param string $title    Title/alt text.
 * @param int    $parent   Parent post ID.
 * @return int Attachment ID or 0.
 */
function lhc_sideload_photo( $photo_id, $title, $parent = 0 ) {
	$cache = (array) get_option( 'lhc_demo_media', array() );
	if ( ! empty( $cache[ $photo_id ] ) && get_post( $cache[ $photo_id ] ) ) {
		return (int) $cache[ $photo_id ];
	}
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = download_url( lhc_unsplash( $photo_id ), 60 );
	if ( is_wp_error( $tmp ) ) {
		return 0;
	}
	$file = array(
		'name'     => sanitize_file_name( 'lullhaven-' . sanitize_title( $title ) . '.jpg' ),
		'tmp_name' => $tmp,
	);
	$id   = media_handle_sideload( $file, $parent, $title );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	update_post_meta( $id, '_lh_demo', 1 );
	wp_update_post(
		array(
			'ID'           => $id,
			'post_excerpt' => 'Photo: Unsplash (unsplash.com/photos/' . $photo_id . ')',
		)
	);
	$cache[ $photo_id ] = $id;
	update_option( 'lhc_demo_media', $cache, false );
	return (int) $id;
}

/**
 * Add a tracked ID to the demo registry.
 *
 * @param string $type Type key.
 * @param int    $id   ID.
 */
function lhc_track_demo( $type, $id ) {
	$ids = (array) get_option( 'lhc_demo_ids', array() );
	if ( ! isset( $ids[ $type ] ) ) {
		$ids[ $type ] = array();
	}
	$ids[ $type ][] = (int) $id;
	$ids[ $type ]   = array_values( array_unique( $ids[ $type ] ) );
	update_option( 'lhc_demo_ids', $ids, false );
}

/**
 * Get existing page by path.
 *
 * @param string $slug Slug.
 * @return int
 */
function lhc_page_id_by_slug( $slug ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	return $page ? (int) $page->ID : 0;
}

/**
 * Install the demo store.
 *
 * @param array $opts Options.
 * @return array Log lines.
 */
function lhc_install_demo( $opts ) {
	$log = array();
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 600 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged
	}
	$photos = ! empty( $opts['photos'] );

	lhc_register_taxonomies();
	lhc_install_default_terms();
	$log[] = __( 'Safety standards, age ranges and free-from terms ready.', 'lullhaven-core' );

	// Categories.
	$cat_ids   = array();
	$cat_order = 0;
	foreach ( lhc_demo_categories() as $slug => $cat ) {
		$term = term_exists( $slug, 'product_cat' );
		if ( ! $term ) {
			$term = wp_insert_term(
				$cat[0],
				'product_cat',
				array(
					'slug'        => $slug,
					'description' => $cat[1],
				)
			);
			if ( is_wp_error( $term ) ) {
				continue;
			}
			lhc_track_demo( 'terms', $term['term_id'] );
		}
		$cat_ids[ $slug ] = (int) $term['term_id'];
		// WooCommerce sorts categories by this "order" meta (drag-and-drop order in admin).
		update_term_meta( $cat_ids[ $slug ], 'order', $cat_order++ );
		if ( $photos && ! get_term_meta( $cat_ids[ $slug ], 'thumbnail_id', true ) ) {
			$img = lhc_sideload_photo( $cat[2], $cat[0] );
			if ( $img ) {
				update_term_meta( $cat_ids[ $slug ], 'thumbnail_id', $img );
			}
		}
	}
	$log[] = sprintf( /* translators: %d: count */ __( '%d product categories ready.', 'lullhaven-core' ), count( $cat_ids ) );

	// Products.
	$product_ids = array();
	$created     = 0;
	foreach ( lhc_demo_products() as $i => $d ) {
		$existing = get_page_by_path( $d['slug'], OBJECT, 'product' );
		if ( $existing ) {
			$product_ids[ $d['slug'] ] = (int) $existing->ID;
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_name( $d['name'] );
		$product->set_slug( $d['slug'] );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'visible' );
		$product->set_regular_price( $d['price'] );
		if ( ! empty( $d['sale'] ) ) {
			$product->set_sale_price( $d['sale'] );
		}
		$product->set_sku( 'LH-' . str_pad( (string) ( $i + 101 ), 4, '0', STR_PAD_LEFT ) );
		$product->set_short_description( $d['short'] );
		$product->set_description( $d['desc'] );
		$product->set_featured( ! empty( $d['featured'] ) );
		$product->set_reviews_allowed( true );
		$product->set_menu_order( $i );
		if ( ! empty( $d['virtual'] ) ) {
			$product->set_virtual( true );
			$product->set_manage_stock( false );
			$product->set_stock_status( 'instock' );
		} else {
			$product->set_manage_stock( true );
			$product->set_stock_quantity( $d['stock'] );
			$product->set_low_stock_amount( 5 );
		}
		if ( isset( $cat_ids[ $d['cat'] ] ) ) {
			$product->set_category_ids( array( $cat_ids[ $d['cat'] ] ) );
		}
		$product->update_meta_data( '_lh_demo', 1 );
		$product->update_meta_data( '_lh_highlight', isset( $d['highlight'] ) ? $d['highlight'] : '' );
		$product->update_meta_data( '_lh_materials', $d['materials'] );
		$product->update_meta_data( '_lh_tested_by', $d['tested'] );
		$product->update_meta_data( '_lh_care', $d['care'] );
		$product->update_meta_data( '_lh_specs', $d['specs'] );
		$id = $product->save();
		if ( ! $id ) {
			continue;
		}
		if ( $photos ) {
			$img = lhc_sideload_photo( $d['img'], $d['name'], $id );
			if ( $img ) {
				$product->set_image_id( $img );
				$product->save();
			}
		}
		wp_set_object_terms( $id, $d['age'], 'lh_age' );
		wp_set_object_terms( $id, $d['std'], 'lh_standard' );
		wp_set_object_terms( $id, $d['free'], 'lh_free' );
		lhc_track_demo( 'posts', $id );
		$product_ids[ $d['slug'] ] = $id;
		$created++;
	}
	$log[] = sprintf( /* translators: %d: count */ __( '%d products created (existing ones kept).', 'lullhaven-core' ), $created );

	// Reviews.
	if ( ! empty( $opts['reviews'] ) ) {
		$pool    = lhc_demo_reviews();
		$n       = 0;
		$cursor  = 0;
		foreach ( $product_ids as $slug => $pid ) {
			if ( get_comments(
				array(
					'post_id' => $pid,
					'count'   => true,
					'type'    => 'review',
				)
			) ) {
				continue;
			}
			$per = 2 + ( abs( crc32( $slug ) ) % 3 ); // 2–4 reviews each.
			for ( $r = 0; $r < $per; $r++ ) {
				$review = $pool[ $cursor % count( $pool ) ];
				$cursor++;
				$cid = wp_insert_comment(
					array(
						'comment_post_ID'      => $pid,
						'comment_author'       => $review[1],
						'comment_author_email' => sanitize_title( $review[1] ) . '@example.com',
						'comment_content'      => $review[2],
						'comment_type'         => 'review',
						'comment_approved'     => 1,
						'comment_date'         => gmdate( 'Y-m-d H:i:s', time() - ( ( $cursor * 3 + 2 ) * DAY_IN_SECONDS ) ),
					)
				);
				if ( $cid ) {
					add_comment_meta( $cid, 'rating', $review[0], true );
					add_comment_meta( $cid, 'verified', 0, true );
					add_comment_meta( $cid, 'lh_child_age', $review[3], true );
					add_comment_meta( $cid, '_lh_demo', 1, true );
					$n++;
				}
			}
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $pid );
			}
		}
		delete_transient( 'lhc_review_stats' );
		$log[] = sprintf( /* translators: %d: count */ __( '%d parent reviews added.', 'lullhaven-core' ), $n );
	}

	// Pages.
	$page_ids = array();
	if ( ! empty( $opts['pages'] ) ) {
		$tokens = array();
		foreach ( $product_ids as $slug => $pid ) {
			$tokens[ '{id:' . $slug . '}' ] = $pid;
		}
		foreach ( lhc_demo_pages() as $slug => $page ) {
			$existing = lhc_page_id_by_slug( $slug );
			if ( $existing ) {
				$page_ids[ $slug ] = $existing;
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $page[0],
					'post_excerpt' => $page[1],
					'post_content' => strtr( $page[2], $tokens ),
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				if ( $page[3] ) {
					update_post_meta( $id, '_wp_page_template', $page[3] );
				}
				update_post_meta( $id, '_lh_demo', 1 );
				lhc_track_demo( 'posts', $id );
				$page_ids[ $slug ] = $id;
			}
		}
		if ( ! empty( $page_ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_ids['home'] );
		}
		if ( ! empty( $page_ids['journal'] ) ) {
			update_option( 'page_for_posts', $page_ids['journal'] );
		}
		$log[] = __( 'Home, landing, comparison, booking, pricing, reviews and help pages created.', 'lullhaven-core' );

		// Journal posts.
		foreach ( lhc_demo_posts() as $post ) {
			if ( get_page_by_path( sanitize_title( $post[0] ), OBJECT, 'post' ) ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_title'   => $post[0],
					'post_excerpt' => $post[1],
					'post_content' => $post[2],
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_lh_demo', 1 );
				lhc_track_demo( 'posts', $id );
				if ( $photos ) {
					$img = lhc_sideload_photo( $post[3], $post[0], $id );
					if ( $img ) {
						set_post_thumbnail( $id, $img );
					}
				}
			}
		}
		$log[] = __( 'Journal posts added.', 'lullhaven-core' );

		// Menus.
		lhc_install_menus( $page_ids, $cat_ids );
		$log[] = __( 'Header, utility and footer menus assigned.', 'lullhaven-core' );
	}

	// Classic cart & checkout for full theme integration.
	if ( ! empty( $opts['classic'] ) ) {
		$cart     = wc_get_page_id( 'cart' );
		$checkout = wc_get_page_id( 'checkout' );
		if ( $cart > 0 ) {
			wp_update_post(
				array(
					'ID'           => $cart,
					'post_content' => "<!-- wp:shortcode -->\n[woocommerce_cart]\n<!-- /wp:shortcode -->",
				)
			);
		}
		if ( $checkout > 0 ) {
			wp_update_post(
				array(
					'ID'           => $checkout,
					'post_content' => "<!-- wp:shortcode -->\n[woocommerce_checkout]\n<!-- /wp:shortcode -->",
				)
			);
		}
		$log[] = __( 'Cart and checkout switched to the classic layout styled by the theme.', 'lullhaven-core' );
	}

	// Store settings.
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_required', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	update_option( 'woocommerce_thumbnail_cropping', '1:1' );
	if ( ! empty( $opts['emails'] ) ) {
		foreach ( lhc_email_brand_options() as $key => $value ) {
			update_option( $key, $value );
		}
		$logo = apply_filters( 'lhc_email_logo_url', '' );
		if ( $logo ) {
			update_option( 'woocommerce_email_header_image', $logo );
		}
		$log[] = __( 'Order emails styled with Lullhaven colours and logo.', 'lullhaven-core' );
	}
	if ( ! empty( $opts['cod'] ) ) {
		$cod            = (array) get_option( 'woocommerce_cod_settings', array() );
		$cod['enabled'] = 'yes';
		$cod['title']   = isset( $cod['title'] ) ? $cod['title'] : __( 'Cash on delivery', 'lullhaven-core' );
		update_option( 'woocommerce_cod_settings', $cod );
		$log[] = __( 'Test payment method (cash on delivery) enabled — disable it before launch.', 'lullhaven-core' );
	}

	update_option( 'lhc_demo_installed', time() );
	delete_option( 'lhc_compare_page_id' );
	delete_option( 'lhc_booking_page_id' );
	delete_option( 'lhc_order_status_page_id' );
	flush_rewrite_rules();
	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}
	return $log;
}

/**
 * Create menus and assign them to theme locations.
 *
 * @param array $page_ids page slug => ID.
 * @param array $cat_ids  category slug => term ID.
 */
function lhc_install_menus( $page_ids, $cat_ids ) {
	$add_page = function ( $menu_id, $slug, $title = '' ) use ( $page_ids ) {
		if ( empty( $page_ids[ $slug ] ) ) {
			return;
		}
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $title,
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page_ids[ $slug ],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	};
	$add_cat  = function ( $menu_id, $slug ) use ( $cat_ids ) {
		if ( empty( $cat_ids[ $slug ] ) ) {
			return;
		}
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-object'    => 'product_cat',
				'menu-item-object-id' => $cat_ids[ $slug ],
				'menu-item-type'      => 'taxonomy',
				'menu-item-status'    => 'publish',
			)
		);
	};
	$add_url  = function ( $menu_id, $title, $url ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => $title,
				'menu-item-url'    => $url,
				'menu-item-type'   => 'custom',
				'menu-item-status' => 'publish',
			)
		);
	};

	$menus = array(
		'primary'        => array(
			'Lullhaven — Main',
			function ( $m ) use ( $add_url, $add_cat ) {
				// Link the Shop page object (not a URL captured at install time, which breaks
				// when the installer runs before pretty permalinks are active).
				$shop_id = wc_get_page_id( 'shop' );
				if ( $shop_id > 0 ) {
					wp_update_nav_menu_item(
						$m,
						0,
						array(
							'menu-item-title'     => __( 'Shop all', 'lullhaven-core' ),
							'menu-item-object'    => 'page',
							'menu-item-object-id' => $shop_id,
							'menu-item-type'      => 'post_type',
							'menu-item-status'    => 'publish',
						)
					);
				} else {
					$add_url( $m, __( 'Shop all', 'lullhaven-core' ), wc_get_page_permalink( 'shop' ) );
				}
				foreach ( array( 'sleep-nursery', 'feeding', 'bath-care', 'play', 'babyproofing', 'clothing', 'bundles' ) as $c ) {
					$add_cat( $m, $c );
				}
			},
		),
		'utility'        => array(
			'Lullhaven — Utility',
			function ( $m ) use ( $add_page ) {
				$add_page( $m, 'safety-consult', __( 'Free safety consult', 'lullhaven-core' ) );
				$add_page( $m, 'track-order', __( 'Track order', 'lullhaven-core' ) );
				$add_page( $m, 'reviews', __( 'Reviews', 'lullhaven-core' ) );
			},
		),
		'footer_shop'    => array(
			'Lullhaven — Footer Shop',
			function ( $m ) use ( $add_cat, $add_page ) {
				foreach ( array( 'sleep-nursery', 'feeding', 'bath-care', 'play', 'babyproofing' ) as $c ) {
					$add_cat( $m, $c );
				}
				$add_page( $m, 'bundles-pricing', __( 'Bundles & pricing', 'lullhaven-core' ) );
			},
		),
		'footer_help'    => array(
			'Lullhaven — Footer Help',
			function ( $m ) use ( $add_page ) {
				$add_page( $m, 'track-order', __( 'Track your order', 'lullhaven-core' ) );
				$add_page( $m, 'shipping-returns' );
				$add_page( $m, 'help-faq' );
				$add_page( $m, 'safety-consult', __( 'Book a safety consult', 'lullhaven-core' ) );
			},
		),
		'footer_company' => array(
			'Lullhaven — Footer Company',
			function ( $m ) use ( $add_page ) {
				$add_page( $m, 'our-promise' );
				$add_page( $m, 'safety-standards' );
				$add_page( $m, 'reviews', __( 'Parent reviews', 'lullhaven-core' ) );
				$add_page( $m, 'best-organic-crib-sheets', __( 'Crib sheets compared', 'lullhaven-core' ) );
				$add_page( $m, 'wooden-vs-plastic-toys', __( 'Wood vs. plastic toys', 'lullhaven-core' ) );
				$add_page( $m, 'journal' );
			},
		),
	);

	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $location => $menu ) {
		$existing = wp_get_nav_menu_object( $menu[0] );
		if ( $existing ) {
			$menu_id = (int) $existing->term_id;
		} else {
			$menu_id = wp_create_nav_menu( $menu[0] );
			if ( is_wp_error( $menu_id ) ) {
				continue;
			}
			call_user_func( $menu[1], $menu_id );
			lhc_track_demo( 'menus', $menu_id );
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Remove everything the demo installer created.
 *
 * @return int Items removed.
 */
function lhc_remove_demo() {
	$ids     = (array) get_option( 'lhc_demo_ids', array() );
	$removed = 0;
	foreach ( isset( $ids['posts'] ) ? $ids['posts'] : array() as $id ) {
		if ( get_post( $id ) ) {
			wp_delete_post( $id, true );
			$removed++;
		}
	}
	foreach ( (array) get_option( 'lhc_demo_media', array() ) as $id ) {
		if ( get_post( $id ) ) {
			wp_delete_attachment( $id, true );
			$removed++;
		}
	}
	foreach ( isset( $ids['terms'] ) ? $ids['terms'] : array() as $id ) {
		if ( term_exists( (int) $id, 'product_cat' ) ) {
			wp_delete_term( $id, 'product_cat' );
			$removed++;
		}
	}
	foreach ( isset( $ids['menus'] ) ? $ids['menus'] : array() as $id ) {
		if ( wp_get_nav_menu_object( $id ) ) {
			wp_delete_nav_menu( $id );
			$removed++;
		}
	}
	delete_option( 'lhc_demo_ids' );
	delete_option( 'lhc_demo_media' );
	delete_option( 'lhc_demo_installed' );
	delete_transient( 'lhc_review_stats' );
	if ( 'page' === get_option( 'show_on_front' ) && ! get_post( (int) get_option( 'page_on_front' ) ) ) {
		update_option( 'show_on_front', 'posts' );
	}
	return $removed;
}

/* --------------------------------------------------------------------------
 * Admin screen
 * ------------------------------------------------------------------------ */

add_action(
	'admin_post_lhc_install_demo',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'lhc_install_demo' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'lullhaven-core' ) );
		}
		if ( ! lhc_wc_active() ) {
			wp_safe_redirect( admin_url( 'admin.php?page=lullhaven&lhc_msg=nowc' ) );
			exit;
		}
		$opts = array();
		foreach ( array( 'photos', 'reviews', 'pages', 'classic', 'emails', 'cod' ) as $key ) {
			$opts[ $key ] = ! empty( $_POST[ 'lhc_' . $key ] );
		}
		$log = lhc_install_demo( $opts );
		set_transient( 'lhc_install_log', $log, 300 );
		wp_safe_redirect( admin_url( 'admin.php?page=lullhaven&lhc_msg=installed' ) );
		exit;
	}
);

add_action(
	'admin_post_lhc_remove_demo',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'lhc_remove_demo' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'lullhaven-core' ) );
		}
		$n = lhc_remove_demo();
		wp_safe_redirect( admin_url( 'admin.php?page=lullhaven&lhc_msg=removed&n=' . $n ) );
		exit;
	}
);

/**
 * Setup page.
 */
function lhc_render_setup_page() {
	$msg       = isset( $_GET['lhc_msg'] ) ? sanitize_key( wp_unslash( $_GET['lhc_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$installed = get_option( 'lhc_demo_installed' );
	$wc        = lhc_wc_active();
	$gateways  = $wc && WC()->payment_gateways() ? count( WC()->payment_gateways()->get_available_payment_gateways() ) : 0;
	$checks    = array(
		array( $wc, __( 'WooCommerce active (catalogue, cart, checkout, payments, order emails, reviews)', 'lullhaven-core' ), admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ),
		array( in_array( get_template(), array( 'lullhaven', 'lullhaven-motion' ), true ), __( 'Lullhaven or Lullhaven Motion theme active', 'lullhaven-core' ), admin_url( 'themes.php' ) ),
		array( (bool) $installed, __( 'Demo store installed (optional)', 'lullhaven-core' ), '' ),
		array( $gateways > 0, __( 'At least one payment method enabled', 'lullhaven-core' ), admin_url( 'admin.php?page=wc-settings&tab=checkout' ) ),
		array( 'yes' !== get_option( 'woocommerce_coming_soon' ), __( 'Store is live (WooCommerce “Coming soon” mode is off — otherwise visitors can’t reach cart & checkout)', 'lullhaven-core' ), admin_url( 'admin.php?page=wc-settings&tab=site-visibility' ) ),
		array( (bool) get_option( 'permalink_structure' ), __( 'Pretty permalinks on (needed for SEO landing URLs)', 'lullhaven-core' ), admin_url( 'options-permalink.php' ) ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Lullhaven store setup', 'lullhaven-core' ); ?></h1>

		<?php if ( 'installed' === $msg ) : ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Demo store installed.', 'lullhaven-core' ); ?></strong></p>
				<ul style="list-style:disc;margin-left:20px">
					<?php foreach ( (array) get_transient( 'lhc_install_log' ) as $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endforeach; ?>
				</ul>
				<p><a class="button button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'View your store', 'lullhaven-core' ); ?></a></p>
			</div>
		<?php elseif ( 'removed' === $msg ) : ?>
			<?php /* translators: %d: items */ ?>
			<div class="notice notice-success"><p><?php echo esc_html( sprintf( __( 'Demo content removed (%d items).', 'lullhaven-core' ), isset( $_GET['n'] ) ? absint( $_GET['n'] ) : 0 ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?></p></div>
		<?php elseif ( 'nowc' === $msg ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Please activate WooCommerce first.', 'lullhaven-core' ); ?></p></div>
		<?php endif; ?>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:20px;max-width:1100px">
			<div class="card" style="max-width:none">
				<h2><?php esc_html_e( 'Launch checklist', 'lullhaven-core' ); ?></h2>
				<ul>
					<?php foreach ( $checks as $check ) : ?>
						<li style="margin:8px 0">
							<span class="dashicons <?php echo $check[0] ? 'dashicons-yes-alt' : 'dashicons-marker'; ?>" style="color:<?php echo $check[0] ? '#24564f' : '#d9694a'; ?>"></span>
							<?php echo esc_html( $check[1] ); ?>
							<?php if ( ! $check[0] && $check[2] ) : ?>
								— <a href="<?php echo esc_url( $check[2] ); ?>"><?php esc_html_e( 'Fix', 'lullhaven-core' ); ?></a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<h3><?php esc_html_e( 'Manage', 'lullhaven-core' ); ?></h3>
				<p>
					<a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=product' ) ); ?>"><?php esc_html_e( 'Add product', 'lullhaven-core' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>"><?php esc_html_e( 'Products', 'lullhaven-core' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=email' ) ); ?>"><?php esc_html_e( 'Order emails', 'lullhaven-core' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=checkout' ) ); ?>"><?php esc_html_e( 'Payments', 'lullhaven-core' ); ?></a>
					<a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Customize theme', 'lullhaven-core' ); ?></a>
				</p>
			</div>

			<div class="card" style="max-width:none">
				<h2><?php esc_html_e( 'One-click demo store', 'lullhaven-core' ); ?></h2>
				<p><?php esc_html_e( 'Creates 8 categories, 20 products with safety passports, parent reviews, SEO comparison pages, booking, pricing, reviews and order-tracking pages, journal posts and menus. Existing items with the same slug are left untouched.', 'lullhaven-core' ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="lhc_install_demo">
					<?php wp_nonce_field( 'lhc_install_demo' ); ?>
					<p><label><input type="checkbox" name="lhc_photos" value="1" checked> <?php esc_html_e( 'Download demo photos from Unsplash (~5 MB, takes a minute)', 'lullhaven-core' ); ?></label></p>
					<p><label><input type="checkbox" name="lhc_reviews" value="1" checked> <?php esc_html_e( 'Add sample parent reviews', 'lullhaven-core' ); ?></label></p>
					<p><label><input type="checkbox" name="lhc_pages" value="1" checked> <?php esc_html_e( 'Create pages, set the homepage and assign menus', 'lullhaven-core' ); ?></label></p>
					<p><label><input type="checkbox" name="lhc_classic" value="1" checked> <?php esc_html_e( 'Use classic cart & checkout (fully styled by the theme, enables free-shipping bar and trust notes)', 'lullhaven-core' ); ?></label></p>
					<p><label><input type="checkbox" name="lhc_emails" value="1" checked> <?php esc_html_e( 'Apply Lullhaven colours and logo to order emails', 'lullhaven-core' ); ?></label></p>
					<p><label><input type="checkbox" name="lhc_cod" value="1"> <?php esc_html_e( 'Enable “Cash on delivery” so you can place test orders', 'lullhaven-core' ); ?></label></p>
					<?php submit_button( $installed ? __( 'Re-run installer', 'lullhaven-core' ) : __( 'Install demo store', 'lullhaven-core' ), 'primary', 'submit', false ); ?>
				</form>
				<?php if ( $installed ) : ?>
					<hr>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Delete all demo products, pages, posts, photos and menus?', 'lullhaven-core' ) ); ?>');">
						<input type="hidden" name="action" value="lhc_remove_demo">
						<?php wp_nonce_field( 'lhc_remove_demo' ); ?>
						<?php submit_button( __( 'Remove demo content', 'lullhaven-core' ), 'delete', 'submit', false ); ?>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}
