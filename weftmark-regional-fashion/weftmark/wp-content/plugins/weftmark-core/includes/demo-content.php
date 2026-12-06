<?php
/**
 * One-click demo store: garment categories, regions, crafts, colours and makers, 32 handmade
 * pieces (sized pieces are real variable products with per-size stock), Circle membership
 * products, fit-aware sample reviews, SEO landing pages, journal posts, menus and settings.
 * Safe to run more than once (existing items matched by SKU, slug or title are skipped).
 *
 * All makers, people and reviews are fictional sample content.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Garment categories.
 *
 * @return array slug => array( name, description )
 */
function weftmark_core_demo_categories() {
	return array(
		'sarees'      => array( 'Handloom Sarees', 'Hand-woven and hand-printed sarees from India’s craft clusters — Ajrakh from Kutch, double ikat from Pochampally, sheer Chanderi, Banarasi brocade and Phulia jamdani. Every saree lists its maker, loom days and the share that goes back to the weavers.' ),
		'kurtas'      => array( 'Kurtas & Tunics', 'Everyday and festive kurtas in block-printed, chikankari, kantha and bandhani — cut in true sizes XS to XXL, with free Home Try-On and optional hem tailoring.' ),
		'dresses'     => array( 'Dresses & Co-ords', 'Wrap dresses in ikat, tiered Dabu midis and Chanderi co-ord sets: regional textiles cut for modern wardrobes.' ),
		'shirts'      => array( 'Shirts & Menswear', 'Kala cotton handloom shirts, chikankari short kurtas and ikat camp collars for men, in sizes S to XXL.' ),
		'drapes'      => array( 'Dupattas, Stoles & Shawls', 'Kullu pit-loom shawls, Ajrakh silk stoles, bandhani and Chanderi dupattas — the easiest way to wear a region.' ),
		'jackets'     => array( 'Jackets & Layers', 'Kullu wool Nehru jackets, reversible kantha quilts and indigo overshirts for cooler evenings.' ),
		'footwear'    => array( 'Footwear', 'Hand-stitched Kolhapuri chappals in vegetable-tanned leather and Kutch mirror-work juttis, UK sizes 4–10.' ),
		'accessories' => array( 'Jewellery & Bags', 'Dhokra lost-wax brass jewellery from Odisha, brocade potlis from Varanasi and block-printed totes.' ),
	);
}

/**
 * Regions, crafts, colours and makers.
 *
 * @return array taxonomy => slug => array( name, description )
 */
function weftmark_core_demo_terms() {
	return array(
		'wm_region'  => array(
			'kutch'       => array( 'Kutch, Gujarat', 'The salt desert of western Gujarat, home to Ajrakh block printing with indigo and madder, bandhani tie-dye, mirror-work embroidery and rain-fed Kala cotton. Our Kutch pieces come from printers in Ajrakhpur and embroiderers of the Banni grasslands.' ),
			'bagru'       => array( 'Bagru, Rajasthan', 'A printing village outside Jaipur known for Dabu — a mud-resist paste of clay, lime and gum, block-printed onto cotton before indigo dipping — and for its earthy syahi-begar prints.' ),
			'pochampally' => array( 'Pochampally, Telangana', 'India’s best-known ikat cluster, where warp and weft threads are tie-dyed before weaving so the pattern appears, softly blurred, as the cloth is woven.' ),
			'chanderi'    => array( 'Chanderi, Madhya Pradesh', 'A hill town of handlooms weaving feather-light silk-cotton with gold zari butis, prized for its sheen and sheerness since the Mughal era.' ),
			'varanasi'    => array( 'Varanasi, Uttar Pradesh', 'The centre of Banarasi brocade, where kadhwa and cutwork motifs are woven in silk and zari on jacquard handlooms.' ),
			'lucknow'     => array( 'Lucknow, Uttar Pradesh', 'Home of chikankari: delicate white-on-white shadow work and raised stitches embroidered by hand on fine mul and georgette.' ),
			'bengal'      => array( 'Phulia & Birbhum, West Bengal', 'Bengal’s weaving and stitching belt: jamdani motifs inlaid on the loom in Phulia, and kantha running-stitch quilting by women’s groups in Birbhum.' ),
			'kullu'       => array( 'Kullu, Himachal Pradesh', 'A Himalayan valley of pit looms weaving merino and local wool into shawls and jackets with bright geometric Kullu borders.' ),
			'kolhapur'    => array( 'Kolhapur, Maharashtra', 'The home of the Kolhapuri chappal: vegetable-tanned leather, hand-braided and hand-stitched without a single nail — a GI-tagged craft.' ),
			'odisha'      => array( 'Western Odisha', 'Sambalpuri ikat from the Bargarh looms and Dhokra lost-wax brass casting, one of the oldest metal crafts in the world.' ),
		),
		'wm_craft'   => array(
			'block-print' => array( 'Hand block print', 'Carved wooden blocks pressed by hand, one colour at a time.' ),
			'natural-dye' => array( 'Natural dye & indigo', 'Indigo, madder, pomegranate, iron and turmeric — colours that soften rather than fade.' ),
			'ikat'        => array( 'Ikat', 'Threads resist-dyed before weaving; the pattern is woven in, not printed on.' ),
			'handloom'    => array( 'Handloom weave', 'Woven on a hand- or foot-powered loom — slower, softer and more breathable than powerloom.' ),
			'embroidery'  => array( 'Hand embroidery', 'Chikankari, kantha and mirror work, stitched entirely by hand.' ),
			'bandhani'    => array( 'Bandhani tie-dye', 'Thousands of tiny knots tied by fingernail before dyeing.' ),
			'brocade'     => array( 'Zari & brocade', 'Silk and metallic zari woven into raised motifs.' ),
			'leather'     => array( 'Leatherwork', 'Vegetable-tanned leather, cut, braided and stitched by hand.' ),
			'metalcraft'  => array( 'Dhokra metalcraft', 'Lost-wax brass casting: each piece is a one-off mould.' ),
		),
		'wm_palette' => array(
			'indigo'   => array( 'Indigo', '' ),
			'madder'   => array( 'Madder & rust', '' ),
			'ivory'    => array( 'Ivory & natural', '' ),
			'charcoal' => array( 'Black & charcoal', '' ),
			'saffron'  => array( 'Mustard & saffron', '' ),
			'leaf'     => array( 'Leaf & sage', '' ),
			'rose'     => array( 'Rose & pink', '' ),
			'earth'    => array( 'Tan & earth', '' ),
		),
		'wm_maker'   => array(
			'rann-indigo-collective' => array( 'Rann Indigo Collective', 'Ninth-generation Ajrakh printers in Ajrakhpur, Kutch, working with indigo, madder and alizarin in a 14-stage resist-and-dye process. 22 printers and dyers.' ),
			'banni-mirror-collective' => array( 'Banni Mirror-Work Collective', 'Women embroiderers from the Banni grasslands of Kutch who also tie bandhani — 60 members paid per piece, with a shared savings fund.' ),
			'bagru-dabu-works'       => array( 'Bagru Dabu Works', 'A family print yard in Bagru using hand-mixed Dabu mud resist and natural indigo vats, sun-dried on the open ground.' ),
			'telia-looms'            => array( 'Telia Looms', 'A cooperative of 30 ikat weaving families around Pochampally, tying and dyeing warp and weft by hand.' ),
			'chanderi-weavers-guild' => array( 'Chanderi Weavers’ Guild', 'Master weavers in the old town of Chanderi producing silk-cotton with hand-thrown zari butis.' ),
			'ghat-brocade-house'     => array( 'Ghat Brocade House', 'Varanasi kadhwa brocade specialists; each saree takes two weavers up to five weeks.' ),
			'chowk-chikan-studio'    => array( 'Chowk Chikan Studio', 'A Lucknow atelier coordinating 80 home-based chikan embroiderers in the old Chowk neighbourhood.' ),
			'phulia-jamdani-coop'    => array( 'Phulia Jamdani Co-op', 'Jamdani weavers in Phulia working with a Birbhum women’s kantha group on quilted pieces.' ),
			'beas-valley-looms'      => array( 'Beas Valley Looms', 'Pit-loom weavers in the Kullu valley spinning and weaving local and merino wool.' ),
			'panhala-leather'        => array( 'Panhala Leather Co.', 'Kolhapuri cobblers using vegetable-tanned leather, hand-braided straps and no nails.' ),
			'sambal-dhokra-guild'    => array( 'Sambal & Dhokra Guild', 'Bargarh ikat weavers and Dhokra brass casters in western Odisha.' ),
			'weftmark-studio'        => array( 'Weftmark Studio', 'Our Bengaluru studio: pattern cutting, tailoring, quality checks and packing.' ),
		),
	);
}

/**
 * Size sets for variable products.
 *
 * @return array key => array( attribute slug, term slugs )
 */
function weftmark_core_demo_size_sets() {
	return array(
		'apparel'   => array( 'size', array( 'xs', 's', 'm', 'l', 'xl', 'xxl' ) ),
		'apparel-s' => array( 'size', array( 'xs', 's', 'm', 'l', 'xl' ) ),
		'men'       => array( 'size', array( 's', 'm', 'l', 'xl', 'xxl' ) ),
		'shoe'      => array( 'shoe-size', array( 'uk-4', 'uk-5', 'uk-6', 'uk-7', 'uk-8', 'uk-9', 'uk-10' ) ),
	);
}

/**
 * Products.
 * name, sku, category, regular, sale, short, regions, crafts, colours, makers,
 * meta( badge, made in, fabric, craft line, fit, length, days, share %, care, size guide, try-on, tailor, handmade ),
 * featured, stock (per size for sized pieces), maker's story, size set ('' = one size).
 *
 * @return array
 */
function weftmark_core_demo_products() {
	return array(
		// Sarees.
		array( 'Ajrakh Modal-Silk Saree, Indigo & Madder', 'WM-SAR-AJR01', 'sarees', '7800', '', 'A fluid modal-silk saree printed on both sides in the 14-stage Ajrakh process — indigo grounds, madder-red medallions and a dark border that frames the pleats.', array( 'kutch' ), array( 'block-print', 'natural-dye' ), array( 'indigo', 'madder' ), array( 'rann-indigo-collective' ), array( 'Curator’s pick', 'Ajrakhpur, Kutch', 'Modal silk', 'Ajrakh printed in 14 stages with indigo, madder & alizarin', 'Free size', '5.5 m + 0.8 m blouse piece', 21, 38, 'natural', 'drapes', 'yes', 'no', 'yes' ), true, 6, 'Printed by a ninth-generation Ajrakh family. The cloth is washed in the river, resist-printed with lime and gum, dyed in indigo, printed again with alum and iron, then boiled with madder root — 21 days and 14 stages for one saree.', '' ),
		array( 'Pochampally Double-Ikat Cotton Saree', 'WM-SAR-IKT02', 'sarees', '6400', '', 'Charcoal and madder diamonds woven in true double ikat: both warp and weft are tie-dyed before a single thread is woven, so the pattern lives on both faces.', array( 'pochampally' ), array( 'ikat', 'handloom' ), array( 'charcoal', 'madder' ), array( 'telia-looms' ), array( 'Small batch', 'Koyalagudem, Pochampally', 'Handloom cotton, 80s count', 'Double ikat — warp and weft tie-dyed before weaving', 'Free size', '5.5 m + 0.8 m blouse piece', 18, 40, 'handwash', 'drapes', 'yes', 'no', 'yes' ), true, 5, 'The Telia Looms families tie each section of yarn by hand with rubber strips before dyeing — a misalignment of one thread blurs the motif, which is why you’ll see the characteristic soft “feathered” edges of real ikat.', '' ),
		array( 'Chanderi Silk-Cotton Saree, Gold Buti', 'WM-SAR-CHN03', 'sarees', '5600', '4900', 'Feather-light ivory Chanderi with 2,400 hand-thrown gold zari butis and a slim temple border. Sheer, cool and right for summer weddings.', array( 'chanderi' ), array( 'handloom', 'brocade' ), array( 'ivory', 'saffron' ), array( 'chanderi-weavers-guild' ), array( '', 'Chanderi, Ashoknagar', 'Silk warp, cotton weft', 'Hand-woven sheer with zari buti, 2,400 motifs', 'Free size', '5.5 m + 0.8 m blouse piece', 12, 36, 'dryclean', 'drapes', 'yes', 'no', 'no' ), false, 8, 'Each buti is thrown by hand with a small separate shuttle — the weaver counts them as she goes. A slightly uneven buti is the mark of a handloom; powerloom copies are perfectly regular.', '' ),
		array( 'Banarasi Kadhwa Silk Saree, Rose', 'WM-SAR-BNR04', 'sarees', '18500', '', 'A pure mulberry silk heirloom in dusty rose, with kadhwa brocade where every motif is woven separately — no loose floats on the back.', array( 'varanasi' ), array( 'brocade', 'handloom' ), array( 'rose', 'saffron' ), array( 'ghat-brocade-house' ), array( 'Heirloom', 'Sarai Mohana, Varanasi', 'Pure mulberry silk, tested zari', 'Kadhwa brocade — each motif woven separately by hand', 'Free size', '5.5 m + 0.8 m blouse piece', 35, 42, 'dryclean', 'drapes', 'no', 'no', 'no' ), true, 3, 'Two weavers sit side by side at the loom for five weeks. Kadhwa means “embroidered” — the technique weaves each motif in place, so the reverse is as clean as the front and the saree drapes without stiffness.', '' ),
		array( 'Phulia Jamdani Saree, Ivory on Ivory', 'WM-SAR-JAM05', 'sarees', '8900', '', 'Fine 100s-count cotton with tonal jamdani flowers inlaid on the loom — quiet, luminous and soft enough to sleep in.', array( 'bengal' ), array( 'handloom' ), array( 'ivory' ), array( 'phulia-jamdani-coop' ), array( '', 'Phulia, Nadia', 'Fine cotton, 100s count', 'Jamdani — motifs inlaid by hand on the loom', 'Free size', '5.5 m + 0.8 m blouse piece', 28, 41, 'handwash', 'drapes', 'yes', 'no', 'yes' ), false, 4, 'Jamdani motifs are not embroidered: the weaver lays each extra-weft thread by hand with a bamboo needle as the cloth grows — a UNESCO-recognised technique.', '' ),
		array( 'Sambalpuri Ikat Cotton Saree, Leaf', 'WM-SAR-SAM06', 'sarees', '4800', '', 'Leaf-green Sambalpuri with charcoal conch and flower bandha borders — an everyday handloom that gets softer with every wash.', array( 'odisha' ), array( 'ikat', 'handloom' ), array( 'leaf', 'charcoal' ), array( 'sambal-dhokra-guild' ), array( '', 'Bargarh, Odisha', 'Handloom cotton, 60s count', 'Single ikat with conch & flower bandha', 'Free size', '5.5 m + 0.8 m blouse piece', 14, 39, 'handwash', 'drapes', 'yes', 'no', 'yes' ), false, 7, 'The conch (sankha) and flower (phula) motifs are traditional Sambalpuri bandha patterns, tied and dyed into the weft before weaving.', '' ),

		// Kurtas.
		array( 'Dabu Indigo A-line Kurta', 'WM-KUR-DAB01', 'kurtas', '2400', '', 'Our best-selling everyday kurta: soft handloom cotton, mud-resist printed in Bagru and dipped in indigo six times for a deep, even blue.', array( 'bagru' ), array( 'block-print', 'natural-dye' ), array( 'indigo' ), array( 'bagru-dabu-works', 'weftmark-studio' ), array( 'Best seller', 'Bagru, Jaipur', 'Handloom cotton cambric', 'Mud-resist printed, dipped in indigo 6 times', 'Relaxed A-line · model is 5′6″ wearing S', '112 cm long', 9, 34, 'natural', 'tops', 'yes', 'yes', 'yes' ), true, 8, 'Dabu paste — black clay, lime, gum and wheat chaff — is block-printed on the cloth, sprinkled with sawdust and sun-dried. In the indigo vat the paste resists the dye; washed off, it leaves the pale, crackled pattern.', 'apparel' ),
		array( 'Ajrakh Straight Kurta with Side Slits', 'WM-KUR-AJR02', 'kurtas', '2900', '', 'A straight, slim-sleeved kurta in madder-red Ajrakh with indigo yoke borders and deep side slits for easy movement.', array( 'kutch' ), array( 'block-print', 'natural-dye' ), array( 'madder', 'indigo' ), array( 'rann-indigo-collective', 'weftmark-studio' ), array( 'Curator’s pick', 'Ajrakhpur, Kutch', 'Handloom cotton', 'Double-sided Ajrakh print, natural dyes', 'Straight cut · model is 5′7″ wearing S', '116 cm long', 11, 35, 'natural', 'tops', 'yes', 'yes', 'yes' ), true, 7, 'Cut and stitched in our Bengaluru studio from Ajrakh yardage printed in Kutch. Expect the madder to soften to a warm rust over the first few washes.', 'apparel' ),
		array( 'Chikankari Mul Kurta, White on White', 'WM-KUR-CHK03', 'kurtas', '3600', '3200', 'Semi-sheer mul cotton with white shadow-work chikankari across the yoke and hem — the coolest thing you can wear in May. Matching slip included.', array( 'lucknow' ), array( 'embroidery' ), array( 'ivory' ), array( 'chowk-chikan-studio' ), array( 'Summer cool', 'Chowk, Lucknow', 'Mul cotton', '32 stitch types of shadow-work chikan by hand', 'Relaxed straight · semi-sheer, slip included', '110 cm long', 20, 37, 'handwash', 'tops', 'yes', 'yes', 'no' ), false, 6, 'Printed with washable blue outlines, then embroidered by home-based artisans in Lucknow’s old city over three weeks, and finally washed to remove the outlines and give chikan its soft texture.', 'apparel' ),
		array( 'Kantha Stitch Short Kurta, Rust', 'WM-KUR-KAN04', 'kurtas', '2200', '', 'A hip-length rust kurta with rows of running-stitch kantha down the placket — perfect over jeans.', array( 'bengal' ), array( 'embroidery' ), array( 'madder' ), array( 'phulia-jamdani-coop' ), array( '', 'Bolpur, Birbhum', 'Handloom cotton', 'Running-stitch kantha by a Birbhum women’s group', 'Straight, hip length · model is 5′5″ wearing XS', '76 cm long', 7, 36, 'gentle', 'tops', 'yes', 'no', 'yes' ), false, 9, 'Kantha began as a way to layer old saris into quilts. Today the Birbhum group uses the same running stitch decoratively; each kurta carries the initials of the woman who stitched it on the inside label.', 'apparel-s' ),
		array( 'Bandhani Kurta Set with Straight Pants', 'WM-KUR-BAN05', 'kurtas', '3400', '', 'Saffron modal bandhani with thousands of hand-tied dots, paired with madder straight pants. A festive set that packs flat.', array( 'kutch' ), array( 'bandhani' ), array( 'saffron', 'madder' ), array( 'banni-mirror-collective', 'weftmark-studio' ), array( 'Festive', 'Bhuj, Kutch', 'Modal satin', 'Thousands of hand-tied bandhani dots', 'Kurta 106 cm + straight pants with drawstring', 'Kurta 106 cm', 15, 35, 'handwash', 'tops', 'yes', 'yes', 'yes' ), true, 6, 'Each dot is pinched up with a fingernail and tied with thread before dyeing. When the knots are untied after drying, the cloth keeps a light crinkle — don’t iron it flat.', 'apparel' ),

		// Dresses & co-ords.
		array( 'Pochampally Ikat Wrap Dress', 'WM-DRS-IKT01', 'dresses', '3900', '', 'A midi wrap dress in indigo and ivory ikat with flutter sleeves and a long tie — adjustable through every size change.', array( 'pochampally' ), array( 'ikat', 'handloom' ), array( 'indigo', 'ivory' ), array( 'telia-looms', 'weftmark-studio' ), array( 'New in', 'Pochampally, Telangana', 'Handloom cotton ikat', 'Single ikat, hand-tied warp', 'Wrap, adjustable · model is 5′8″ wearing M', 'Midi, 120 cm', 10, 36, 'handwash', 'tops', 'yes', 'yes', 'yes' ), true, 7, 'Our studio cut this pattern so the ikat diamonds run straight down the centre front — it takes an extra half-metre of cloth per dress, and we think it’s worth it.', 'apparel' ),
		array( 'Dabu Print Tiered Midi Dress', 'WM-DRS-DAB02', 'dresses', '3200', '', 'Three soft tiers of leaf-green Dabu print with deep pockets and a smocked back.', array( 'bagru' ), array( 'block-print', 'natural-dye' ), array( 'leaf', 'charcoal' ), array( 'bagru-dabu-works', 'weftmark-studio' ), array( '', 'Bagru, Jaipur', 'Handloom cotton cambric', 'Mud-resist print, iron-black and harda green', 'Relaxed tiers, smocked back · model is 5′6″ wearing S', '122 cm long', 8, 34, 'natural', 'tops', 'yes', 'yes', 'yes' ), false, 6, 'The green comes from a harda (myrobalan) bath over-dyed with indigo; the black from fermented iron and jaggery.', 'apparel' ),
		array( 'Chanderi Co-ord Set, Saffron', 'WM-DRS-CHN03', 'dresses', '4600', '', 'A boxy lined Chanderi top and wide-leg pants in saffron with a fine gold stripe — dinner to sangeet.', array( 'chanderi' ), array( 'handloom' ), array( 'saffron' ), array( 'chanderi-weavers-guild', 'weftmark-studio' ), array( '', 'Chanderi, Ashoknagar', 'Silk-cotton, cotton lining', 'Hand-woven Chanderi with zari stripe', 'Boxy top + wide-leg pants, fully lined', 'Top 62 cm · pants 100 cm', 9, 35, 'dryclean', 'tops', 'yes', 'yes', 'no' ), false, 5, 'Woven in Chanderi, cut and lined in our studio so the sheer fabric works for evenings without a slip.', 'apparel-s' ),
		array( 'Ajrakh Belted Shirt Dress, Indigo', 'WM-DRS-AJR04', 'dresses', '3500', '2990', 'A belted indigo shirt dress with a classic Ajrakh grid and horn buttons — work-ready, weekend-easy.', array( 'kutch' ), array( 'block-print', 'natural-dye' ), array( 'indigo' ), array( 'rann-indigo-collective', 'weftmark-studio' ), array( '', 'Ajrakhpur, Kutch', 'Handloom cotton', 'Ajrakh grid print with natural indigo', 'Shirt dress with self belt · model is 5′7″ wearing S', '110 cm long', 10, 35, 'natural', 'tops', 'yes', 'yes', 'yes' ), false, 4, 'The grid motif is called “jaal” — a net — and is printed with a set of three carved teak blocks that must line up by eye.', 'apparel-s' ),

		// Shirts & menswear.
		array( 'Kala Cotton Handloom Shirt', 'WM-SHT-KAL01', 'shirts', '2600', '', 'An undyed shirt in Kala cotton — an old-world, rain-fed cotton grown without irrigation or pesticides in Kutch, hand-spun and hand-woven.', array( 'kutch' ), array( 'handloom' ), array( 'ivory' ), array( 'rann-indigo-collective', 'weftmark-studio' ), array( 'Rain-fed cotton', 'Bhujodi, Kutch', 'Kala cotton, organic & rain-fed', 'Hand-spun, hand-woven Kala cotton', 'Regular fit, mandarin collar · model is 6′0″ wearing L', '74 cm back length', 6, 33, 'gentle', 'shirts', 'yes', 'no', 'yes' ), true, 8, 'Kala cotton is one of the few native Indian cottons still grown. Its short, strong fibres make a slightly textured cloth that gets softer, never thinner, with wear.', 'men' ),
		array( 'Chikankari Short Kurta for Men, Powder Blue', 'WM-SHT-CHK02', 'shirts', '2900', '', 'A powder-blue short kurta with tonal chikankari down the placket and cuffs — festive without trying.', array( 'lucknow' ), array( 'embroidery' ), array( 'indigo' ), array( 'chowk-chikan-studio' ), array( '', 'Chowk, Lucknow', 'Cotton voile', 'Hand chikankari on placket and cuffs', 'Straight, hip length · model is 5′11″ wearing M', '80 cm long', 9, 35, 'handwash', 'shirts', 'yes', 'no', 'no' ), false, 6, 'Embroidered with bakhiya (shadow) and murri (knot) stitches by artisans in Lucknow’s Chowk neighbourhood.', 'men' ),
		array( 'Sambalpuri Ikat Camp-Collar Shirt', 'WM-SHT-IKT03', 'shirts', '2400', '', 'A relaxed camp-collar shirt in charcoal and madder Sambalpuri ikat. Boxy, breathable and very easy to wear.', array( 'odisha' ), array( 'ikat', 'handloom' ), array( 'charcoal', 'madder' ), array( 'sambal-dhokra-guild', 'weftmark-studio' ), array( '', 'Bargarh, Odisha', 'Handloom cotton ikat', 'Single ikat, hand-tied weft', 'Relaxed, boxy camp collar · model is 5′10″ wearing M', '72 cm back length', 7, 34, 'handwash', 'shirts', 'yes', 'no', 'yes' ), false, 7, 'Woven as yardage in Bargarh, then cut so the ikat stripes line up across the front placket.', 'men' ),

		// Dupattas, stoles & shawls.
		array( 'Kullu Hand-Woven Wool Shawl', 'WM-DRP-KUL01', 'drapes', '4200', '', 'A warm charcoal shawl in merino and Himachali wool with a bright saffron-and-madder Kullu geometric border.', array( 'kullu' ), array( 'handloom' ), array( 'charcoal', 'saffron' ), array( 'beas-valley-looms' ), array( 'Winter', 'Bhuntar, Kullu', 'Merino & Himachali wool', 'Pit-loom woven with a Kullu geometric border', 'One size', '2.0 × 1.0 m', 10, 40, 'wool', 'drapes', 'yes', 'no', 'yes' ), true, 10, 'Kullu borders are woven with extra-weft patterning; the traditional motifs — diamonds, steps and the “cheel” kite — once identified a weaver’s village.', '' ),
		array( 'Ajrakh Silk Stole', 'WM-DRP-AJR02', 'drapes', '2100', '', 'An indigo-and-madder Ajrakh stole in light mashru silk — the easiest way to add Kutch to a white shirt.', array( 'kutch' ), array( 'block-print', 'natural-dye' ), array( 'indigo', 'madder' ), array( 'rann-indigo-collective' ), array( '', 'Ajrakhpur, Kutch', 'Mashru silk', 'Ajrakh printed with natural dyes', 'One size', '2.0 × 0.7 m', 9, 37, 'natural', 'drapes', 'yes', 'no', 'yes' ), false, 14, 'Mashru is a silk-and-cotton weave from Gujarat: silk on the outside, cotton against the skin.', '' ),
		array( 'Bandhani Georgette Dupatta, Rose', 'WM-DRP-BAN03', 'drapes', '1900', '', 'A rose-pink bandhani dupatta in georgette with a saffron border — light, crinkly and endlessly packable.', array( 'kutch' ), array( 'bandhani' ), array( 'rose', 'saffron' ), array( 'banni-mirror-collective' ), array( '', 'Bhuj, Kutch', 'Georgette', 'Hand-tied bandhani in two colours', 'One size', '2.4 × 0.9 m', 8, 36, 'handwash', 'drapes', 'yes', 'no', 'yes' ), false, 12, 'Tied by women from the Banni grasslands, who learned bandhani from their mothers and now teach it in the collective’s training shed.', '' ),
		array( 'Chanderi Zari-Border Dupatta', 'WM-DRP-CHN04', 'drapes', '2300', '1950', 'An ivory Chanderi dupatta with a broad gold zari border and scattered butis.', array( 'chanderi' ), array( 'handloom', 'brocade' ), array( 'ivory', 'saffron' ), array( 'chanderi-weavers-guild' ), array( '', 'Chanderi, Ashoknagar', 'Silk-cotton', 'Zari border and buti, hand-woven', 'One size', '2.4 × 0.9 m', 6, 35, 'dryclean', 'drapes', 'yes', 'no', 'no' ), false, 9, 'Chanderi zari borders are woven with tested zari — silver-coated copper thread — so they hold their shine for years.', '' ),

		// Jackets & layers.
		array( 'Kullu Wool Nehru Jacket', 'WM-JKT-KUL01', 'jackets', '3800', '', 'A tailored charcoal Nehru jacket in hand-woven Kullu wool with a narrow patterned trim. Unisex sizing.', array( 'kullu' ), array( 'handloom' ), array( 'charcoal' ), array( 'beas-valley-looms', 'weftmark-studio' ), array( 'Curator’s pick', 'Kullu, Himachal Pradesh', 'Hand-woven Kullu wool, cotton lining', 'Pit-loom tweed with Kullu trim', 'Tailored, hip length · unisex', '68 cm back length', 8, 36, 'wool', 'tops', 'yes', 'no', 'no' ), true, 6, 'The tweed is woven in Kullu and tailored in our studio with a cotton lining and horn buttons.', 'apparel' ),
		array( 'Reversible Kantha Quilted Jacket', 'WM-JKT-KAN02', 'jackets', '4400', '', 'A boxy reversible jacket made from layered vintage-sari cotton and hand-quilted in kantha — no two are alike.', array( 'bengal' ), array( 'embroidery' ), array( 'madder', 'indigo' ), array( 'phulia-jamdani-coop' ), array( 'One of a kind', 'Bolpur, Birbhum', 'Upcycled cotton sari layers', 'Layered and hand-quilted in kantha stitch', 'Boxy, reversible', '64 cm back length', 12, 38, 'gentle', 'tops', 'yes', 'no', 'yes' ), false, 4, 'Every jacket uses three to four pre-loved cotton saris, layered and stitched together over twelve days. The print on yours will differ from the photo — that’s the point.', 'apparel-s' ),
		array( 'Indigo Dabu Overshirt', 'WM-JKT-DAB03', 'jackets', '3200', '', 'A heavyweight indigo overshirt with Dabu print, patch pockets and a boxy cut — layer it all year.', array( 'bagru' ), array( 'block-print', 'natural-dye' ), array( 'indigo' ), array( 'bagru-dabu-works', 'weftmark-studio' ), array( '', 'Bagru, Jaipur', 'Heavy handloom cotton twill', 'Mud-resist printed, triple-dipped indigo', 'Boxy, unisex', '72 cm back length', 9, 34, 'natural', 'shirts', 'yes', 'no', 'yes' ), false, 6, 'Heavier cloth takes longer to dye: each overshirt panel spends a full week between the indigo vat and the sun.', 'men' ),

		// Footwear.
		array( 'Kolhapuri Chappals, Natural Tan', 'WM-FTW-KOL01', 'footwear', '1800', '', 'Classic hand-stitched Kolhapuris in vegetable-tanned leather with a braided toe strap. Stiff for a week, moulded to you forever.', array( 'kolhapur' ), array( 'leather' ), array( 'earth' ), array( 'panhala-leather' ), array( 'GI-tagged craft', 'Kolhapur, Maharashtra', 'Vegetable-tanned buffalo leather', 'Hand-stitched, braided toe strap, no nails', 'Runs true to size; go up if between sizes', 'Flat, 1 cm sole', 3, 40, 'leather', 'shoes', 'yes', 'no', 'yes' ), true, 6, 'Tanned with babul bark and myrobalan, then cut, braided and stitched with leather thread — the soles are stitched, not nailed, so they can be resoled.', 'shoe' ),
		array( 'Kolhapuri Slip-ons, Black', 'WM-FTW-KOL02', 'footwear', '1600', '1390', 'Minimal black Kolhapuri slip-ons with a cushioned footbed for office days.', array( 'kolhapur' ), array( 'leather' ), array( 'charcoal' ), array( 'panhala-leather' ), array( '', 'Kolhapur, Maharashtra', 'Vegetable-tanned leather, cushioned insole', 'Hand-stitched, no nails', 'Runs true to size', 'Flat, 1.5 cm cushioned sole', 3, 38, 'leather', 'shoes', 'yes', 'no', 'no' ), false, 5, 'A modern last made by the same Panhala cobblers, with a thin cushion layer added under the footbed.', 'shoe' ),
		array( 'Mirror-Work Leather Juttis', 'WM-FTW-JUT03', 'footwear', '2200', '', 'Soft leather juttis embroidered in Kutch mirror work with madder and saffron thread.', array( 'kutch' ), array( 'leather', 'embroidery' ), array( 'madder', 'saffron' ), array( 'banni-mirror-collective' ), array( 'Festive', 'Banni, Kutch', 'Soft goat leather, cotton lining', 'Hand embroidered mirror work', 'Snug at first; leather relaxes in a few wears', 'Flat', 6, 39, 'leather', 'shoes', 'yes', 'no', 'yes' ), false, 4, 'Each pair carries 24 small mirrors (abhla) stitched in place with interlocking buttonhole stitches.', 'shoe' ),

		// Jewellery & bags.
		array( 'Dhokra Brass Statement Earrings', 'WM-ACC-DHK01', 'accessories', '1400', '', 'Lightweight lost-wax brass earrings with a tribal sun motif — each cast from its own one-off mould.', array( 'odisha' ), array( 'metalcraft' ), array( 'earth', 'saffron' ), array( 'sambal-dhokra-guild' ), array( '', 'Sadeibereni, Odisha', 'Recycled brass, hypoallergenic hooks', 'Lost-wax cast — a 4,000-year-old technique', 'One size', 'Drop 6 cm · 18 g a pair', 4, 45, 'jewellery', '', 'no', 'no', 'yes' ), false, 15, 'A wax model is wrapped in clay, the wax is melted out and molten brass poured in; the mould is broken to release the piece, so no two pairs are identical.', '' ),
		array( 'Ajrakh Cotton Tote', 'WM-ACC-AJR02', 'accessories', '950', '', 'A sturdy indigo Ajrakh tote with an inner pocket and long handles — fits a laptop and lunch.', array( 'kutch' ), array( 'block-print', 'natural-dye' ), array( 'indigo' ), array( 'rann-indigo-collective', 'weftmark-studio' ), array( '', 'Ajrakhpur, Kutch', 'Heavy cotton canvas, Ajrakh lining', 'Ajrakh printed with natural dyes', 'One size', '40 × 38 cm', 3, 35, 'natural', '', 'no', 'no', 'yes' ), false, 25, 'Made from the ends of our Ajrakh yardage so nothing goes to waste.', '' ),
		array( 'Banarasi Brocade Potli Bag', 'WM-ACC-BNR03', 'accessories', '1650', '', 'A drawstring potli in rose Banarasi brocade with a tassel finish — the wedding-season essential.', array( 'varanasi' ), array( 'brocade' ), array( 'rose' ), array( 'ghat-brocade-house', 'weftmark-studio' ), array( 'Gift pick', 'Varanasi, Uttar Pradesh', 'Silk brocade, cotton lining', 'Brocade woven on a jacquard handloom', 'One size', '22 × 18 cm', 2, 36, 'dryclean', '', 'no', 'no', 'no' ), false, 18, 'Cut from brocade lengths woven for our sarees, lined and finished in our studio.', '' ),
	);
}

/**
 * Sample reviews by category: author, rating, text, size bought, fit, first worn.
 *
 * @return array
 */
function weftmark_core_demo_reviews() {
	return array(
		'sarees'      => array(
			array( 'Ananya R.', 5, 'The colours are even richer in person, and you can smell the natural dyes when you first open it. Drapes beautifully and doesn’t slip.', 'Free size', 'true', 'My cousin’s mehendi' ),
			array( 'Kavitha S.', 5, 'I could see the slight misalignment of the ikat — which is exactly how I knew it was real. The maker card in the box was a lovely touch.', 'Free size', 'true', 'Pongal at home' ),
			array( 'Ritu M.', 4, 'Gorgeous and light. One star off only because the blouse piece is a little short for long sleeves.', 'Free size', 'true', 'Office Diwali party' ),
		),
		'kurtas'      => array(
			array( 'Sneha P.', 5, 'True to size and the length is perfect at 5′4″. The indigo did bleed a little in the first wash, as the card said — none since.', 'S', 'true', 'A Monday at the office' ),
			array( 'Farah K.', 5, 'I ordered two sizes in the Try-On box and kept the M. The tailor shortened it for free with my membership.', 'M', 'true', 'Eid lunch' ),
			array( 'Divya N.', 4, 'Beautiful embroidery. Runs a touch roomy across the shoulders — I could have taken an XS.', 'S', 'large', 'Sunday brunch' ),
		),
		'dresses'     => array(
			array( 'Ishita B.', 5, 'The wrap means it actually fits my bust and waist at the same time. Pockets! The ikat lines up perfectly down the front.', 'M', 'true', 'Friend’s housewarming' ),
			array( 'Megha T.', 4, 'Lovely fabric, a little long for me at 5′2″, so I used the hem tailoring option. Worth it.', 'S', 'true', 'Weekend in Goa' ),
		),
		'shirts'      => array(
			array( 'Rohan D.', 5, 'The Kala cotton feels like nothing else I own — textured but soft. Wore it all day in 34°C and stayed cool.', 'L', 'true', 'Client meeting' ),
			array( 'Vikram S.', 4, 'Slightly snug across the chest; size up if you’re between sizes. Great quality though.', 'M', 'small', 'Sangeet night' ),
		),
		'drapes'      => array(
			array( 'Neha G.', 5, 'The Kullu shawl is thick and warm without being scratchy. The border colours are so cheerful.', 'One size', 'true', 'Delhi winter mornings' ),
			array( 'Aditi V.', 5, 'The silk stole makes every plain outfit look considered. It’s my most complimented piece.', 'One size', 'true', 'Gallery opening' ),
		),
		'jackets'     => array(
			array( 'Karan J.', 5, 'Beautifully tailored Nehru jacket. Tried two sizes at home and the studio exchanged it in two days.', 'L', 'true', 'Brother’s engagement' ),
			array( 'Pooja L.', 5, 'My kantha jacket is completely unique — the inside is as pretty as the outside.', 'S', 'large', 'Bengaluru evenings' ),
		),
		'footwear'    => array(
			array( 'Ayesha M.', 4, 'Stiff for the first week, as promised, then like slippers. Go up a size if you’re in between.', 'UK 6', 'small', 'Every day since' ),
			array( 'Siddharth P.', 5, 'Proper Kolhapuris — stitched, no nails. Smell amazing.', 'UK 9', 'true', 'Durga Puja pandal hopping' ),
		),
		'accessories' => array(
			array( 'Tanvi C.', 5, 'The Dhokra earrings are surprisingly light. Each one is slightly different, which I love.', 'One size', 'true', 'A friend’s wedding' ),
			array( 'Maya H.', 5, 'The tote is my everyday bag now. Strong handles, lovely print.', 'One size', 'true', 'Farmers’ market' ),
		),
	);
}

/**
 * Get or create a term.
 *
 * @param string $taxonomy Taxonomy.
 * @param string $slug     Slug.
 * @param string $name     Name.
 * @param string $desc     Description.
 * @return int Term id (0 on failure).
 */
function weftmark_core_demo_term( $taxonomy, $slug, $name, $desc = '' ) {
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$res = wp_insert_term(
		$name,
		$taxonomy,
		array(
			'slug'        => $slug,
			'description' => $desc,
		)
	);
	return is_wp_error( $res ) ? 0 : (int) $res['term_id'];
}

/**
 * Create a global attribute (pa_*) with ordered terms. Returns the taxonomy name.
 *
 * @param string $slug  Attribute slug (size, shoe-size).
 * @param string $label Label.
 * @param array  $terms slug => name.
 * @return string
 */
function weftmark_core_demo_attribute( $slug, $label, $terms ) {
	if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
		wc_create_attribute(
			array(
				'name'         => $label,
				'slug'         => $slug,
				'type'         => 'select',
				'order_by'     => 'menu_order',
				'has_archives' => false,
			)
		);
	}
	$tax = wc_attribute_taxonomy_name( $slug );
	if ( ! taxonomy_exists( $tax ) ) {
		// WooCommerce registers attribute taxonomies on init; register now so terms can be added in this request.
		register_taxonomy(
			$tax,
			array( 'product', 'product_variation' ),
			array(
				'hierarchical' => false,
				'show_ui'      => false,
				'query_var'    => true,
				'rewrite'      => false,
			)
		);
	}
	$i = 0;
	foreach ( $terms as $term_slug => $name ) {
		$id = weftmark_core_demo_term( $tax, $term_slug, $name );
		if ( $id ) {
			update_term_meta( $id, 'order', $i );
		}
		$i++;
	}
	return $tax;
}

/**
 * Get or create a page.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $content  Content.
 * @param string $excerpt  Excerpt (meta description).
 * @param string $template Page template path.
 * @return int
 */
function weftmark_core_demo_page( $slug, $title, $content, $excerpt = '', $template = '' ) {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		return (int) $existing->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
			'post_excerpt' => $excerpt,
		)
	);
	if ( $id && ! is_wp_error( $id ) && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Build a menu (once) and assign it to a theme location.
 *
 * @param string $name     Menu name.
 * @param string $location Theme location.
 * @param array  $items    Items: array( title, url ).
 */
function weftmark_core_demo_menu( $name, $location, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}
		foreach ( $items as $i => $item ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'    => $item[0],
					'menu-item-url'      => $item[1],
					'menu-item-status'   => 'publish',
					'menu-item-type'     => 'custom',
					'menu-item-position' => $i + 1,
				)
			);
		}
	} else {
		$menu_id = $menu->term_id;
	}
	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Create one product (simple or variable with size variations).
 *
 * @param array $row     Product row.
 * @param array $cat_ids Category slug => id.
 * @return int Product id (0 when skipped or failed).
 */
function weftmark_core_demo_create_product( $row, $cat_ids ) {
	list( $name, $sku, $cat, $regular, $sale, $short, $regions, $crafts, $colours, $makers, $meta, $featured, $stock, $story, $sizes ) = $row;
	if ( wc_get_product_id_by_sku( $sku ) ) {
		return 0;
	}
	$sets     = weftmark_core_demo_size_sets();
	$variable = $sizes && isset( $sets[ $sizes ] );
	$product  = $variable ? new WC_Product_Variable() : new WC_Product_Simple();

	$maker_names = array();
	foreach ( $makers as $m ) {
		$t = get_term_by( 'slug', $m, 'wm_maker' );
		if ( $t && 'weftmark-studio' !== $m ) {
			$maker_names[] = $t->name;
		}
	}
	$product->set_name( $name );
	$product->set_sku( $sku );
	$product->set_status( 'publish' );
	$product->set_short_description( $short );
	$product->set_description(
		'<p>' . esc_html( $short ) . '</p>'
		. '<h3>' . esc_html__( 'Why we chose it', 'weftmark-core' ) . '</h3>'
		/* translators: 1: makers, 2: made in, 3: craft line */
		. '<p>' . esc_html( sprintf( __( 'Made by %1$s in %2$s (%3$s). We visit every maker we work with, pay agreed rates before the cloth leaves the loom, and publish the share of the price that goes back to them.', 'weftmark-core' ), $maker_names ? implode( ' & ', $maker_names ) : get_bloginfo( 'name' ), $meta[1], $meta[3] ) ) . '</p>'
		. '<h3>' . esc_html__( 'The making', 'weftmark-core' ) . '</h3><p>' . esc_html( $story ) . '</p>'
	);
	$product->set_category_ids( isset( $cat_ids[ $cat ] ) ? array( $cat_ids[ $cat ] ) : array() );
	$product->set_featured( (bool) $featured );
	$product->set_reviews_allowed( true );
	if ( ! $variable ) {
		$product->set_regular_price( $regular );
		if ( $sale ) {
			$product->set_sale_price( $sale );
		}
		$product->set_manage_stock( true );
		$product->set_stock_quantity( (int) $stock );
		$product->set_stock_status( $stock > 0 ? 'instock' : 'outofstock' );
	}

	$size_tax = '';
	$size_ids = array();
	if ( $variable ) {
		list( $attr_slug, $term_slugs ) = $sets[ $sizes ];
		$size_tax                       = wc_attribute_taxonomy_name( $attr_slug );
		foreach ( $term_slugs as $s ) {
			$t = get_term_by( 'slug', $s, $size_tax );
			if ( $t ) {
				$size_ids[ $s ] = (int) $t->term_id;
			}
		}
		$attr = new WC_Product_Attribute();
		$attr->set_id( wc_attribute_taxonomy_id_by_name( $attr_slug ) );
		$attr->set_name( $size_tax );
		$attr->set_options( array_values( $size_ids ) );
		$attr->set_position( 0 );
		$attr->set_visible( true );
		$attr->set_variation( true );
		$product->set_attributes( array( $attr ) );
	}

	$keys = array( '_wm_badge', '_wm_origin', '_wm_fabric', '_wm_craftnote', '_wm_fit', '_wm_length', '_wm_days', '_wm_share', '_wm_care', '_wm_sizechart', '_wm_tryon', '_wm_tailor', '_wm_handmade' );
	foreach ( $keys as $i => $key ) {
		$product->update_meta_data( $key, $meta[ $i ] );
	}
	$product->update_meta_data( '_wm_story', $story );
	$id = $product->save();
	if ( ! $id ) {
		return 0;
	}
	wp_set_object_terms( $id, $regions, 'wm_region' );
	wp_set_object_terms( $id, $crafts, 'wm_craft' );
	wp_set_object_terms( $id, $colours, 'wm_palette' );
	wp_set_object_terms( $id, $makers, 'wm_maker' );

	if ( $variable && $size_ids ) {
		$n   = count( $size_ids );
		$mid = (int) floor( ( $n - 1 ) / 2 );
		$i   = 0;
		foreach ( $size_ids as $slug => $term_id ) {
			// Middle sizes carry the most stock; the largest size of every third product starts sold out.
			$qty = max( 0, (int) $stock - 2 * abs( $i - $mid ) );
			if ( $i === $n - 1 && 0 === crc32( $sku ) % 3 ) {
				$qty = 0;
			}
			$v = new WC_Product_Variation();
			$v->set_parent_id( $id );
			$v->set_attributes( array( $size_tax => $slug ) );
			$v->set_sku( $sku . '-' . strtoupper( str_replace( 'uk-', 'UK', $slug ) ) );
			$v->set_regular_price( $regular );
			if ( $sale ) {
				$v->set_sale_price( $sale );
			}
			$v->set_manage_stock( true );
			$v->set_stock_quantity( $qty );
			$v->set_stock_status( $qty > 0 ? 'instock' : 'outofstock' );
			$v->set_status( 'publish' );
			$v->save();
			$i++;
		}
		WC_Product_Variable::sync( $id );
		wc_delete_product_transients( $id );
	}
	return (int) $id;
}

/**
 * Run everything.
 */
function weftmark_core_run_demo() {
	wc_set_time_limit( 300 );
	weftmark_core_register_taxonomies();
	weftmark_core_currency_settings();
	$created = array(
		'products' => 0,
		'reviews'  => 0,
		'pages'    => 0,
	);

	// Categories, terms and size attributes.
	$cat_ids = array();
	foreach ( weftmark_core_demo_categories() as $slug => $cat ) {
		$cat_ids[ $slug ] = weftmark_core_demo_term( 'product_cat', $slug, $cat[0], $cat[1] );
	}
	foreach ( weftmark_core_demo_terms() as $taxonomy => $terms ) {
		foreach ( $terms as $slug => $t ) {
			weftmark_core_demo_term( $taxonomy, $slug, $t[0], $t[1] );
		}
	}
	weftmark_core_demo_attribute(
		'size',
		'Size',
		array(
			'xs'  => 'XS',
			's'   => 'S',
			'm'   => 'M',
			'l'   => 'L',
			'xl'  => 'XL',
			'xxl' => 'XXL',
		)
	);
	weftmark_core_demo_attribute(
		'shoe-size',
		'Shoe size',
		array(
			'uk-4'  => 'UK 4',
			'uk-5'  => 'UK 5',
			'uk-6'  => 'UK 6',
			'uk-7'  => 'UK 7',
			'uk-8'  => 'UK 8',
			'uk-9'  => 'UK 9',
			'uk-10' => 'UK 10',
		)
	);

	// Products + reviews.
	$reviews  = weftmark_core_demo_reviews();
	$used_rev = array();
	foreach ( weftmark_core_demo_products() as $row ) {
		$id = weftmark_core_demo_create_product( $row, $cat_ids );
		if ( ! $id ) {
			continue;
		}
		$created['products']++;
		$cat      = $row[2];
		$featured = $row[11];
		$pool     = isset( $reviews[ $cat ] ) ? $reviews[ $cat ] : array();
		if ( ! $pool ) {
			continue;
		}
		$start = isset( $used_rev[ $cat ] ) ? $used_rev[ $cat ] : 0;
		$count = $featured ? 2 : 1;
		for ( $i = 0; $i < $count; $i++ ) {
			$r   = $pool[ ( $start + $i ) % count( $pool ) ];
			$cid = wp_insert_comment(
				array(
					'comment_post_ID'      => $id,
					'comment_author'       => $r[0],
					'comment_author_email' => sanitize_title( $r[0] ) . '@example.com',
					'comment_content'      => $r[2],
					'comment_type'         => 'review',
					'comment_approved'     => 1,
					'comment_date'         => wp_date( 'Y-m-d H:i:s', time() - wp_rand( 3, 120 ) * DAY_IN_SECONDS ),
				)
			);
			if ( $cid ) {
				add_comment_meta( $cid, 'rating', $r[1], true );
				add_comment_meta( $cid, 'verified', 0, true );
				add_comment_meta( $cid, 'wm_size', $r[3], true );
				add_comment_meta( $cid, 'wm_fit', $r[4], true );
				add_comment_meta( $cid, 'wm_occasion', $r[5], true );
				$created['reviews']++;
			}
		}
		$used_rev[ $cat ] = $start + $count;
		if ( class_exists( 'WC_Comments' ) ) {
			WC_Comments::clear_transients( $id );
		}
		delete_transient( 'weftmark_fit_' . $id );
	}
	delete_transient( 'weftmark_store_rating' );

	// Circle membership products (hidden from the catalogue; reached from the Pricing page).
	foreach ( weftmark_core_plans() as $slug => $plan ) {
		if ( empty( $plan['monthly'] ) ) {
			continue;
		}
		foreach ( array( 'M' => 'monthly', 'Y' => 'yearly' ) as $suffix => $period ) {
			$sku = 'WM-PLAN-' . strtoupper( $slug ) . '-' . $suffix;
			if ( wc_get_product_id_by_sku( $sku ) ) {
				continue;
			}
			$p = new WC_Product_Simple();
			/* translators: 1: plan name, 2: period */
			$p->set_name( sprintf( __( 'Weftmark %1$s membership (%2$s)', 'weftmark-core' ), $plan['name'], 'M' === $suffix ? __( '1 month', 'weftmark-core' ) : __( '1 year', 'weftmark-core' ) ) );
			$p->set_sku( $sku );
			$p->set_status( 'publish' );
			$p->set_catalog_visibility( 'hidden' );
			$p->set_regular_price( (string) $plan[ $period ] );
			$p->set_short_description( $plan['tagline'] );
			$p->set_sold_individually( true );
			$p->set_virtual( true );
			$p->set_reviews_allowed( false );
			$p->save();
		}
	}

	// Landing pages.
	$pages    = array(
		'booking'      => array( 'book-a-fitting', 'Book a Fitting, Styling Call or Home Try-On', '<!-- wp:paragraph --><p>Try regional fashion before you commit: get up to four pieces delivered free for five days, book a studio fitting with our tailor, learn three regional saree drapes, or print your own stole with a visiting master printer.</p><!-- /wp:paragraph -->', 'Book a free Home Try-On box, a studio fitting and styling session in Bengaluru, a video styling call, saree draping lessons or a meet-the-maker block-printing workshop.', 'page-templates/template-booking.php' ),
		'pricing'      => array( 'pricing', 'Pricing, Membership & Where Your Money Goes', '<!-- wp:paragraph --><p>Every product page shows exactly how its price splits between the artisans, materials, finishing, shipping and us. Here’s how our prices, savings and membership work.</p><!-- /wp:paragraph -->', 'Weftmark pricing: transparent price breakdowns, artisan shares of 33–45%, wardrobe savings, Circle membership from ₹199 a month, tailoring and shipping rates.', 'page-templates/template-pricing.php' ),
		'reviews'      => array( 'reviews', 'Customer Reviews & Fit Notes', '<!-- wp:paragraph --><p>Real reviews from people who wear our pieces — with the size they bought, how it fit and where they first wore it.</p><!-- /wp:paragraph -->', 'Read reviews of handloom sarees, block-printed kurtas, ikat dresses and Kolhapuris, with size and fit notes from verified buyers.', 'page-templates/template-reviews.php' ),
		'compare'      => array( 'compare', 'Compare Crafts, Fabrics & Pieces', '<!-- wp:paragraph --><p>Side-by-side guides to the questions we get most — and a tool to line up any four pieces by price, craft, fabric, fit, hand-work days and maker’s share.</p><!-- /wp:paragraph -->', 'Compare Indian textile crafts side by side: Ajrakh vs Dabu block print, ikat vs printed, handloom vs powerloom, Chanderi vs cotton vs silk — plus any four products.', 'page-templates/template-compare.php' ),
		'order-status' => array( 'track-order', 'Track Your Order', '', 'Track your Weftmark order without signing in — see when it’s checked, tailored, packed, shipped and delivered.', 'page-templates/template-order-status.php' ),
	);
	$page_ids = array();
	foreach ( $pages as $key => $pg ) {
		$before           = get_page_by_path( $pg[0] );
		$page_ids[ $key ] = weftmark_core_demo_page( $pg[0], $pg[1], $pg[2], $pg[3], $pg[4] );
		$created['pages'] += $before ? 0 : 1;
	}
	$shipping_id = weftmark_core_demo_page(
		'shipping-delivery',
		'Shipping & Delivery',
		"<!-- wp:heading --><h2>Rates</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Standard shipping anywhere in India is ₹99, free on orders over ₹2,999 and always free for Circle members. Pickup from our Indiranagar studio is free.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Delivery times</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Metros 3–4 working days, the rest of India 4–6. Hem-tailored pieces add 2 days. We ship internationally by DHL Express on request — write to us.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Packaging</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Every piece is folded in reusable muslin inside a recycled-paper box — no plastic polybags. Keep the muslin for storing silks.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Home Try-On</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Free in Bengaluru, Mumbai, Delhi NCR, Pune, Hyderabad, Chennai, Kolkata, Ahmedabad and Jaipur. Keep the box five days; we collect what you return.</p><!-- /wp:paragraph -->",
		'Weftmark shipping: ₹99 across India, free over ₹2,999, plastic-free muslin packaging, 3–6 day delivery and free Home Try-On in nine cities.'
	);
	$makers_id   = weftmark_core_demo_page(
		'our-makers',
		'Our Makers & Regions',
		"<!-- wp:paragraph --><p>We work with eleven artisan collectives across ten regions of India and name every one of them on the product page — with the village, the technique, the days of hand work and the share of the price they receive.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>How we work with makers</h2><!-- /wp:heading -->\n<!-- wp:list --><ul><li>We visit every collective before we list a single piece.</li><li>Prices are agreed with the makers and paid in full before the cloth leaves the loom — never on sale or return.</li><li>Artisan shares run from 33% to 45% of the retail price, and we publish the number on every product.</li><li>Patron memberships add ₹100 a month to an artisan healthcare fund.</li></ul><!-- /wp:list -->\n<!-- wp:paragraph --><p>Want to sell through Weftmark? If you run a craft collective, write to us from the Contact page.</p><!-- /wp:paragraph -->",
		'Meet the artisan collectives behind Weftmark — Ajrakh printers in Kutch, ikat weavers in Pochampally, chikan embroiderers in Lucknow and more — and how we pay them.'
	);
	$size_id     = weftmark_core_demo_page(
		'size-guide',
		'Size Guide',
		"<!-- wp:paragraph --><p>All measurements are body measurements in centimetres. Between sizes? Choose the larger for kurtas and the smaller for wrap dresses — or order both in a free Home Try-On box.</p><!-- /wp:paragraph -->\n<!-- wp:shortcode -->[weftmark_size_guide]<!-- /wp:shortcode -->",
		'Weftmark size guide for kurtas, dresses, shirts, jackets, Kolhapuri footwear, sarees and dupattas, with tips for handmade fits.'
	);

	// Front page + journal.
	$home_id = weftmark_core_demo_page( 'home', 'Home', '', '' );
	$blog_id = weftmark_core_demo_page( 'journal', 'Journal', '', 'Craft guides, maker stories and care advice from the Weftmark studio.' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );
	update_option( 'page_for_posts', $blog_id );

	$posts = array(
		array( 'ajrakh-vs-dabu-block-printing', 'Ajrakh vs Dabu: two block-print traditions, explained', 'Both are hand block-printed with natural dyes, but Ajrakh from Kutch is a 14-stage resist-and-mordant process printed on both sides, while Dabu from Bagru uses a mud-resist paste before indigo dipping. Here’s how to tell them apart — and how each should be washed.' ),
		array( 'handloom-or-powerloom-how-to-tell', 'Handloom or powerloom? Five ways to tell before you buy', 'Look for slight irregularities in the weave, a softer selvedge, motifs that are not perfectly repeated, a fringe or unfinished end, and the Handloom Mark. Our guide shows each sign up close.' ),
		array( 'how-to-wash-natural-dye-clothes', 'How to wash natural-dye and indigo clothes so they last decades', 'Cold water, mild soap, wash alone for the first three times, dry inside out in the shade, and never soak. Natural dyes soften rather than fade — here’s how to help them along.' ),
	);
	foreach ( $posts as $p ) {
		if ( get_page_by_path( $p[0], OBJECT, 'post' ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => $p[0],
				'post_title'   => $p[1],
				'post_content' => '<!-- wp:paragraph --><p>' . esc_html( $p[2] ) . '</p><!-- /wp:paragraph -->',
				'post_excerpt' => $p[2],
			)
		);
	}

	// Menus.
	$primary = array();
	$labels  = array(
		'sarees'      => 'Sarees',
		'kurtas'      => 'Kurtas',
		'dresses'     => 'Dresses',
		'shirts'      => 'Menswear',
		'drapes'      => 'Dupattas & Shawls',
		'jackets'     => 'Jackets',
		'footwear'    => 'Footwear',
		'accessories' => 'Jewellery & Bags',
	);
	foreach ( $labels as $slug => $label ) {
		$link = ! empty( $cat_ids[ $slug ] ) ? get_term_link( $cat_ids[ $slug ], 'product_cat' ) : '';
		if ( $link && ! is_wp_error( $link ) ) {
			$primary[] = array( $label, $link );
		}
	}
	$primary[] = array( 'Regions', get_permalink( $makers_id ) );
	$primary[] = array( 'Home Try-On', add_query_arg( 'service', 'home-tryon', get_permalink( $page_ids['booking'] ) ) );
	weftmark_core_demo_menu( 'Weftmark category bar', 'primary', $primary );
	weftmark_core_demo_menu(
		'Weftmark help',
		'footer',
		array(
			array( 'Shipping & delivery', get_permalink( $shipping_id ) ),
			array( 'Size guide', get_permalink( $size_id ) ),
			array( 'Track your order', get_permalink( $page_ids['order-status'] ) ),
			array( 'Pricing & membership', get_permalink( $page_ids['pricing'] ) ),
			array( 'Reviews & fit notes', get_permalink( $page_ids['reviews'] ) ),
			array( 'Compare crafts', get_permalink( $page_ids['compare'] ) ),
			array( 'Our makers', get_permalink( $makers_id ) ),
		)
	);

	// Store settings.
	foreach ( weftmark_core_email_brand_options() as $option => $value ) {
		update_option( $option, $value );
	}
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	update_option( 'woocommerce_hide_out_of_stock_items', 'no' );
	if ( ! get_option( 'blogdescription' ) || 'Just another WordPress site' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Curated regional fashion, traced to the loom' );
	}
	flush_rewrite_rules();

	update_option(
		'weftmark_demo_log',
		array(
			'date'    => current_time( 'mysql' ),
			/* translators: 1: products, 2: reviews, 3: pages */
			'summary' => sprintf( __( '%1$d products, %2$d reviews, %3$d landing pages created', 'weftmark-core' ), $created['products'], $created['reviews'], $created['pages'] ),
		),
		false
	);
}
