<?php
/**
 * One-click demo store: departments, dietary labels, bake types, specialty ingredients, Pantry Box plan
 * products, sample reviews, SEO landing pages, journal posts, menus and reading settings.
 * Safe to run more than once (existing items matched by SKU, slug or title are skipped).
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Departments.
 *
 * @return array slug => array( name, description )
 */
function crumbwright_core_demo_categories() {
	return array(
		'flours-grains'      => array( 'Flours & Grains', 'Stone-milled bread flour, Italian “00”, French T65, heritage einkorn and a gluten-free 1:1 blend — every flour listed with its protein %, origin and price per 100 g.' ),
		'leaveners-cultures' => array( 'Yeast, Leaveners & Cultures', 'Heirloom sourdough starter, osmotolerant gold yeast for sweet doughs, diastatic malt and aluminium-free baking powder.' ),
		'chocolate-cocoa'    => array( 'Chocolate & Cocoa', 'Couverture callets by cacao %, blond chocolate, Dutch-process and natural cocoa powders. Ships with a cold pack in warm months.' ),
		'vanilla-extracts'   => array( 'Vanilla & Extracts', 'Grade A Madagascar vanilla beans, vanilla bean paste and double-fold extract — real vanilla, never vanillin.' ),
		'sugars-syrups'      => array( 'Sugars & Syrups', 'Unrefined muscovado, Belgian pearl sugar and specialty sugars that change how a bake tastes, spreads and browns.' ),
		'nuts-pastes'        => array( 'Nut Flours & Pastes', 'Macaron-grade almond flour, pure Sicilian pistachio paste and Piedmont hazelnut praliné.' ),
		'decorating'         => array( 'Colours & Decorating', 'Freeze-dried fruit powders and plant-based colours — bright bakes without synthetic dyes.' ),
		'pastry-essentials'  => array( 'Pastry Essentials', 'The ingredients pastry kitchens rely on: gelatin sheets, pectin NH, cocoa butter and glucose syrup, in home-baker sizes.' ),
		'baking-kits'        => array( 'Bake Kits & Gifts', 'Weekend project kits with every specialty ingredient pre-weighed and a tested recipe — great gifts for bakers.' ),
	);
}

/**
 * Dietary labels and bake types.
 *
 * @return array taxonomy => slug => array( name, description )
 */
function crumbwright_core_demo_terms() {
	return array(
		'cw_diet' => array(
			'gluten-free' => array( 'Gluten-free', 'Certified gluten-free or naturally free of gluten-containing grains, packed away from wheat.' ),
			'vegan'       => array( 'Vegan', 'No animal-derived ingredients.' ),
			'organic'     => array( 'Organic', 'Certified organic ingredients.' ),
			'nut-free'    => array( 'Nut-free', 'Contains no tree nuts or peanuts and is packed in a nut-free area.' ),
			'fair-trade'  => array( 'Fair trade', 'Fair-trade certified or direct-trade with published farmgate prices.' ),
			'kosher'      => array( 'Kosher', 'Kosher certified.' ),
		),
		'cw_bake' => array(
			'bread-sourdough'    => array( 'Bread & Sourdough', 'Flours, cultures and improvers for open-crumb loaves, baguettes and pizza.' ),
			'viennoiserie'       => array( 'Croissants & Viennoiserie', 'Everything for laminated doughs: strong flour, gold yeast, malt and fillings.' ),
			'cakes'              => array( 'Cakes & Cupcakes', 'Cocoa, vanilla, leaveners and flours for tender, even crumbs.' ),
			'cookies-bars'       => array( 'Cookies & Bars', 'Chocolate, sugars and nut flours for chewy, crisp and everything-in-between cookies.' ),
			'macarons-meringues' => array( 'Macarons & Meringues', 'Super-fine almond flour, fruit powders and natural colours for macarons that rise with feet.' ),
			'chocolate-work'     => array( 'Chocolate Work', 'Couverture, cocoa butter and pralinés for tempering, bonbons and ganache.' ),
		),
	);
}

/**
 * Products.
 * name, sku, category, regular, sale, short, diets, bakes,
 * meta( badge, keyspec, origin, size, grams, unit, storage, shelf, allergens, heat, restock ), featured, stock, notes.
 *
 * @return array
 */
function crumbwright_core_demo_products() {
	return array(
		array( 'Stone-Milled Bread Flour', 'CW-FLR-BREAD', 'flours-grains', '9.50', '', 'High-protein hard red wheat, stone-milled to order and sifted to keep the flavourful germ. Strong, extensible dough with a nutty, sweet crumb.', array( 'organic', 'vegan', 'nut-free' ), array( 'bread-sourdough', 'viennoiserie' ), array( 'Best seller', '13.2% protein', 'Skagit Valley, Washington', '2 kg bag', 2000, 'g', 'airtight', '6 months (store cool)', 'Contains: wheat.', 'no', 'yes' ), true, 120, 'Stone-milled flour absorbs more water: start at 75% hydration for sourdough and adjust. Autolyse 30–60 minutes for the most extensible dough.' ),
		array( 'Italian Tipo “00” Pizza Flour', 'CW-FLR-00', 'flours-grains', '7.95', '', 'Finely milled soft-wheat flour with a W300 strength rating for silky Neapolitan pizza and fresh pasta.', array( 'vegan', 'nut-free' ), array( 'bread-sourdough' ), array( '', 'W300 · 12.5% protein', 'Emilia-Romagna, Italy', '1 kg bag', 1000, 'g', 'airtight', '12 months unopened', 'Contains: wheat.', 'no', 'yes' ), false, 90, 'For a 48-hour cold-fermented pizza dough: 62% water, 2.8% salt, 0.1% instant yeast. Ball after 24 hours.' ),
		array( 'Heritage Einkorn Whole-Grain Flour', 'CW-FLR-EINK', 'flours-grains', '12.95', '', 'The original wheat: golden, buttery and sweet. Einkorn has a weak gluten network, so it shines in cookies, quick breads and as 20–30% of a sourdough.', array( 'organic', 'vegan', 'nut-free' ), array( 'bread-sourdough', 'cookies-bars' ), array( 'New harvest', 'Ancient grain · 15% protein', 'Montana, USA', '1 kg bag', 1000, 'g', 'freezer', '4 months (freeze for longer)', 'Contains: wheat (einkorn).', 'no', 'no' ), true, 40, 'Use 15% less water than with modern wheat and mix gently. In cookies, swap up to 50% of the all-purpose flour 1:1.' ),
		array( 'French T65 Baguette & Pastry Flour', 'CW-FLR-T65', 'flours-grains', '8.95', '', 'The flour behind Paris baguettes and croissants. Slightly higher ash for flavour, moderate protein for a crisp, shattering crust.', array( 'vegan', 'nut-free' ), array( 'bread-sourdough', 'viennoiserie' ), array( '', '11.5% protein · ash 0.65', 'Beauce, France', '1 kg bag', 1000, 'g', 'airtight', '9 months unopened', 'Contains: wheat.', 'no', 'yes' ), false, 70, 'For croissants, combine 70% T65 with 30% bread flour for extra lift. Keep the dough and butter at 4–6 °C while laminating.' ),
		array( 'Gluten-Free 1:1 Baking Blend', 'CW-FLR-GF', 'flours-grains', '11.50', '9.95', 'Brown rice, sorghum and tapioca with psyllium for structure. Swap cup-for-cup into cakes, cookies and muffins.', array( 'gluten-free', 'vegan', 'nut-free' ), array( 'cakes', 'cookies-bars' ), array( '', 'Certified GF · with psyllium', 'Blended in Oregon', '1.2 kg bag', 1200, 'g', 'airtight', '12 months unopened', 'Packed in a dedicated gluten-free facility.', 'no', 'yes' ), false, 60, 'Rest batters 20 minutes before baking so the starches hydrate — it removes any grittiness.' ),

		array( 'Heirloom Sourdough Starter (Dried)', 'CW-LEV-SOUR', 'leaveners-cultures', '9.00', '', 'A lively, mildly tangy culture kept alive since the 1850s, dried at low temperature. Revives in about five days with any flour.', array( 'organic', 'vegan', 'nut-free' ), array( 'bread-sourdough' ), array( 'Chef’s pick', 'Revives in ~5 days', 'Kept in our kitchen since 2014', '15 g sachet', 15, 'g', 'pantry', '12 months dried', 'Contains: wheat.', 'no', 'no' ), true, 150, 'Day 1: mix the starter with 25 g flour and 25 g water at 24–26 °C. Feed 1:1:1 every 24 hours until it doubles within 6 hours.' ),
		array( 'Osmotolerant Gold Instant Yeast', 'CW-LEV-GOLD', 'leaveners-cultures', '6.50', '', 'Instant yeast built for sweet doughs over 10% sugar — brioche, panettone and croissants rise on time instead of stalling.', array( 'vegan', 'gluten-free', 'nut-free', 'kosher' ), array( 'viennoiserie', 'bread-sourdough' ), array( '', 'For doughs with >10% sugar', 'France', '500 g vacuum brick', 500, 'g', 'fridge', '24 months sealed · 4 months opened', '', 'no', 'yes' ), false, 80, 'Use the same weight as regular instant yeast. Once opened, keep the brick sealed in the fridge or freezer.' ),
		array( 'Diastatic Malt Powder', 'CW-LEV-MALT', 'leaveners-cultures', '7.25', '', 'Active enzymes convert starch to sugar for better browning, a crisper crust and a more open crumb.', array( 'vegan', 'nut-free' ), array( 'bread-sourdough', 'viennoiserie' ), array( '', '60° Lintner', 'Wisconsin, USA', '227 g pouch', 227, 'g', 'airtight', '12 months', 'Contains: barley.', 'no', 'no' ), false, 45, 'Add 0.5–1% of flour weight. More makes a gummy crumb — a little goes a long way.' ),
		array( 'Aluminium-Free Baking Powder', 'CW-LEV-BP', 'leaveners-cultures', '5.50', '', 'Double-acting baking powder without aluminium, so no metallic aftertaste in delicate cakes.', array( 'gluten-free', 'vegan', 'nut-free', 'kosher' ), array( 'cakes', 'cookies-bars' ), array( '', 'Double-acting', 'USA', '227 g tin', 227, 'g', 'airtight', '18 months', '', 'no', 'yes' ), false, 100, 'Test freshness: stir ½ tsp into hot water. It should fizz immediately.' ),

		array( '70% Dark Couverture Callets', 'CW-CHO-70', 'chocolate-cocoa', '22.00', '', 'Single-origin Colombian cacao with notes of red fruit and roasted nuts. High cocoa butter for fluid tempering and glossy snap.', array( 'vegan', 'gluten-free', 'fair-trade' ), array( 'chocolate-work', 'cookies-bars', 'cakes' ), array( 'Best seller', '70% cacao · 38% cocoa butter', 'Tumaco, Colombia', '1 kg bag', 1000, 'g', 'cool', '18 months', 'May contain milk.', 'yes', 'yes' ), true, 70, 'Tempering curve: melt to 50–55 °C, cool to 28–29 °C, rework to 31–32 °C. In cookies, chop half and leave half whole for puddles and shards.' ),
		array( 'Blond Caramelised White Chocolate 35%', 'CW-CHO-BLOND', 'chocolate-cocoa', '14.50', '', 'White chocolate slowly caramelised for a toasty, shortbread-and-dulce-de-leche flavour. Spectacular in cookies and ganache.', array( 'gluten-free' ), array( 'chocolate-work', 'cookies-bars' ), array( 'New', '35% cocoa butter', 'Rhône Valley, France', '500 g bag', 500, 'g', 'cool', '12 months', 'Contains: milk. May contain tree nuts.', 'yes', 'no' ), true, 40, 'Temper at 26–27 °C working temperature. For ganache, use 1:1 with cream for a pipeable set.' ),
		array( 'Dutch-Process Cocoa Powder 22/24', 'CW-CHO-DUTCH', 'chocolate-cocoa', '12.00', '', 'Rich, high-fat alkalised cocoa with a deep red-brown colour and smooth, mellow chocolate flavour.', array( 'vegan', 'gluten-free', 'fair-trade', 'nut-free' ), array( 'cakes', 'cookies-bars' ), array( '', '22–24% fat · alkalised', 'Zaandam, Netherlands', '500 g tub', 500, 'g', 'airtight', '24 months', '', 'no', 'yes' ), false, 85, 'Pairs with baking powder (it is neutral, not acidic). Bloom it in hot coffee or water for the deepest chocolate flavour.' ),
		array( 'Natural Cocoa Powder', 'CW-CHO-NAT', 'chocolate-cocoa', '9.95', '', 'Non-alkalised cocoa with bright, fruity acidity — the right choice for recipes leavened with baking soda, like devil’s food cake.', array( 'vegan', 'gluten-free', 'fair-trade', 'nut-free' ), array( 'cakes', 'cookies-bars' ), array( '', '10–12% fat · pH ~5.5', 'Ghana', '500 g tub', 500, 'g', 'airtight', '24 months', '', 'no', 'no' ), false, 55, 'Reacts with baking soda — don’t swap for Dutch-process 1:1 without adjusting the leavening.' ),
		array( 'Roasted Cacao Nibs', 'CW-CHO-NIBS', 'chocolate-cocoa', '10.50', '', 'Crunchy, bittersweet pieces of roasted cacao bean. Fold into cookies and sourdough, or infuse into cream.', array( 'organic', 'vegan', 'gluten-free' ), array( 'cookies-bars', 'bread-sourdough' ), array( '', '100% cacao', 'Chiapas, Mexico', '250 g pouch', 250, 'g', 'airtight', '12 months', '', 'no', 'no' ), false, 50, 'Toast at 150 °C for 5 minutes to wake up the aroma before folding in.' ),

		array( 'Madagascar Bourbon Vanilla Beans, Grade A', 'CW-VAN-BEAN5', 'vanilla-extracts', '18.00', '', 'Plump, oily 16–18 cm beans cured by a growers’ cooperative in the SAVA region. Thousands of seeds per pod.', array( 'organic', 'vegan', 'gluten-free', 'fair-trade' ), array( 'cakes', 'macarons-meringues', 'viennoiserie' ), array( 'Chef’s pick', '16–18 cm · 30%+ moisture', 'Sambava, Madagascar', '5 beans (~20 g)', 20, 'g', 'airtight', '18 months in the tube', '', 'no', 'no' ), true, 60, 'Split lengthways and scrape. Dry the spent pod, then bury it in sugar for vanilla sugar.' ),
		array( 'Vanilla Bean Paste', 'CW-VAN-PASTE', 'vanilla-extracts', '16.50', '', 'Concentrated extract thickened with natural gum and packed with real vanilla seeds — the look of a bean, the ease of a spoon.', array( 'vegan', 'gluten-free' ), array( 'cakes', 'macarons-meringues', 'cookies-bars' ), array( '', '1 tsp = 1 bean', 'Madagascar', '100 ml jar', 100, 'ml', 'pantry', '36 months', '', 'no', 'yes' ), false, 75, 'Use 1 tsp in place of 1 vanilla bean or 1 tsp extract.' ),
		array( 'Pure Vanilla Extract, Double-Fold', 'CW-VAN-EXT2', 'vanilla-extracts', '21.00', '', 'Twice the beans per litre of a standard extract, aged for 12 months. Bold enough to survive long bakes.', array( 'vegan', 'gluten-free' ), array( 'cakes', 'cookies-bars' ), array( '', '2-fold · 35% alcohol', 'Madagascar beans, aged in Vermont', '118 ml bottle', 118, 'ml', 'pantry', 'Indefinite', '', 'no', 'yes' ), false, 65, 'Use half the amount of single-fold extract called for in a recipe.' ),

		array( 'Dark Muscovado Sugar', 'CW-SUG-MUSC', 'sugars-syrups', '6.95', '', 'Unrefined cane sugar with all its molasses — sticky, treacle-dark and wonderful in gingerbread, brownies and caramel.', array( 'vegan', 'gluten-free', 'fair-trade', 'nut-free' ), array( 'cookies-bars', 'cakes' ), array( '', 'Unrefined · full molasses', 'Mauritius', '500 g bag', 500, 'g', 'airtight', '24 months', '', 'no', 'yes' ), false, 90, 'Swap for brown sugar 1:1 for chewier cookies. If it hardens, seal with a slice of bread overnight.' ),
		array( 'Belgian Pearl Sugar P4', 'CW-SUG-PEARL', 'sugars-syrups', '8.50', '', 'Dense nibs of compressed sugar that don’t melt in the oven — the crunchy secret of Liège waffles and chouquettes.', array( 'vegan', 'gluten-free', 'nut-free' ), array( 'viennoiserie', 'cakes' ), array( '', 'Size P4 (4–6 mm)', 'Tienen, Belgium', '500 g bag', 500, 'g', 'pantry', '36 months', '', 'no', 'no' ), false, 45, 'Fold into brioche dough during the last minute of mixing so the pearls stay whole.' ),

		array( 'Super-Fine Blanched Almond Flour', 'CW-NUT-ALM', 'nuts-pastes', '15.50', '', 'Macaron-grade flour from blanched Californian almonds, milled under 0.5 mm so shells come out smooth.', array( 'vegan', 'gluten-free' ), array( 'macarons-meringues', 'cakes' ), array( 'Best seller', '<0.5 mm · blanched', 'Central Valley, California', '1 kg bag', 1000, 'g', 'fridge', '9 months refrigerated', 'Contains: almonds.', 'no', 'yes' ), true, 80, 'For macarons, blitz with powdered sugar and sift — discard anything that won’t pass through.' ),
		array( 'Pure Sicilian Pistachio Paste', 'CW-NUT-PIST', 'nuts-pastes', '24.00', '', '100% Bronte pistachios, lightly roasted and stone-ground. No sugar, no colouring — just intensely green, savoury-sweet pistachio.', array( 'vegan', 'gluten-free' ), array( 'viennoiserie', 'macarons-meringues', 'cakes' ), array( 'Small batch', '100% pistachio', 'Bronte, Sicily', '200 g jar', 200, 'g', 'fridge', '12 months · 2 months opened', 'Contains: pistachios.', 'no', 'no' ), true, 30, 'Stir before using — oil separation is natural. Use 10–15% of the cream weight for pistachio crème pâtissière.' ),
		array( 'Piedmont Hazelnut Praliné 50%', 'CW-NUT-PRAL', 'nuts-pastes', '16.00', '', 'Roasted Piedmont IGP hazelnuts and caramelised sugar ground to a smooth, pourable paste.', array( 'gluten-free', 'vegan' ), array( 'chocolate-work', 'viennoiserie' ), array( '', '50% hazelnut', 'Piedmont, Italy', '400 g jar', 400, 'g', 'cool', '12 months', 'Contains: hazelnuts.', 'no', 'no' ), false, 35, 'Mix 2:1 with melted milk chocolate and feuilletine for a crunchy praliné insert.' ),

		array( 'Freeze-Dried Raspberry Powder', 'CW-DEC-RASP', 'decorating', '13.50', '', '100% raspberries, freeze-dried and milled. Intense colour and real fruit tang without adding moisture.', array( 'vegan', 'gluten-free', 'nut-free' ), array( 'macarons-meringues', 'cakes' ), array( '', '100% fruit · no added sugar', 'Oregon, USA', '80 g pouch', 80, 'g', 'airtight', '12 months', '', 'no', 'no' ), false, 50, 'Add 5–8% of the buttercream weight for flavour and a natural pink.' ),
		array( 'Natural Colour Powder Trio', 'CW-DEC-TRIO', 'decorating', '15.00', '', 'Spirulina blue, beetroot pink and turmeric gold — plant-based powders that stay bright in buttercream and icing.', array( 'vegan', 'gluten-free', 'nut-free' ), array( 'macarons-meringues', 'cakes', 'cookies-bars' ), array( '', 'Plant-based · no synthetic dyes', 'Blended in France', '3 × 25 g jars', 75, 'g', 'airtight', '18 months', '', 'no', 'no' ), false, 45, 'Mix with a few drops of water to a paste before adding to icing for streak-free colour.' ),

		array( 'Silver Gelatin Sheets (160 Bloom)', 'CW-PAS-GEL', 'pastry-essentials', '9.95', '', 'Clear, odourless leaf gelatin for mousses, bavarois and mirror glazes — the pastry-chef standard.', array( 'gluten-free', 'nut-free' ), array( 'cakes', 'chocolate-work' ), array( '', '160 bloom · 2 g sheets', 'Germany', '50 sheets (100 g)', 100, 'g', 'pantry', '36 months', 'Bovine origin.', 'no', 'no' ), false, 60, 'Bloom in ice water for 5 minutes, squeeze, then melt into warm (not boiling) liquid.' ),
		array( 'Pectin NH for Glazes', 'CW-PAS-PECT', 'pastry-essentials', '11.00', '', 'Thermo-reversible pectin for shiny fruit glazes and nappage that can be melted and reset.', array( 'vegan', 'gluten-free', 'nut-free' ), array( 'cakes', 'viennoiserie' ), array( '', 'Thermo-reversible', 'France', '100 g tub', 100, 'g', 'airtight', '24 months', '', 'no', 'no' ), false, 40, 'Always mix with 5× its weight of sugar before adding to fruit purée to avoid lumps.' ),
		array( 'Deodorised Cocoa Butter Callets', 'CW-PAS-CBUT', 'pastry-essentials', '13.00', '', 'Pure cocoa butter for tempering with the seeding method, colouring bonbon shells and making chocolate spray.', array( 'vegan', 'gluten-free', 'nut-free' ), array( 'chocolate-work' ), array( '', '100% cocoa butter', 'Netherlands', '250 g bag', 250, 'g', 'cool', '24 months', '', 'yes', 'no' ), false, 35, 'For silk tempering, add 1% of the chocolate weight as finely grated cocoa butter at 34 °C.' ),
		array( 'Glucose Syrup DE 42', 'CW-PAS-GLUC', 'pastry-essentials', '8.50', '', 'Neutral syrup that keeps ganache silky, caramels chewy and sorbets scoopable by stopping sugar from crystallising.', array( 'vegan', 'gluten-free', 'nut-free' ), array( 'chocolate-work', 'cakes' ), array( '', 'DE 42', 'France', '500 g tub', 500, 'g', 'pantry', '24 months', '', 'no', 'yes' ), false, 55, 'Wet your spoon to scoop it cleanly. Swap 10% of the sugar in caramel for glucose to prevent graining.' ),

		array( 'Croissant Weekend Kit', 'CW-KIT-CROI', 'baking-kits', '39.00', '34.00', 'Everything except the butter for 24 croissants: T65 + bread flour, gold yeast, diastatic malt and a step-by-step lamination guide.', array( 'vegan', 'nut-free' ), array( 'viennoiserie' ), array( 'Gift pick', 'Makes 24 croissants', 'Packed in our kitchen', 'Kit (2.2 kg)', 2200, 'g', 'pantry', '6 months', 'Contains: wheat, barley.', 'no', 'no' ), true, 25, 'Plan for three days: mix on Friday, laminate on Saturday, bake Sunday morning.' ),
		array( 'Macaron Starter Kit', 'CW-KIT-MAC', 'baking-kits', '34.00', '', 'Super-fine almond flour, natural colour trio, freeze-dried raspberry and a silicone mat — with our no-fail Italian meringue method.', array( 'gluten-free', 'vegan' ), array( 'macarons-meringues' ), array( '', 'Makes ~60 shells', 'Packed in our kitchen', 'Kit (1.4 kg)', 1400, 'g', 'airtight', '9 months', 'Contains: almonds.', 'no', 'no' ), false, 20, 'Age your egg whites 24 hours in the fridge and bring to room temperature before whipping.' ),
	);
}

/**
 * Sample reviews by department: author, rating, text, what they baked.
 *
 * @return array
 */
function crumbwright_core_demo_reviews() {
	return array(
		'flours-grains'      => array(
			array( 'Hannah P.', 5, 'Noticeably more flavour than supermarket flour, and my sourdough finally has that blistered, crackly crust. The protein % on the label made it easy to adjust my hydration.', 'Country sourdough' ),
			array( 'Marcus L.', 4, 'Great flour. It drinks more water than I expected, so read the baker’s notes first.', 'Pizza night dough' ),
		),
		'leaveners-cultures' => array(
			array( 'Priya S.', 5, 'Revived in four days in a chilly kitchen. Doubling like clockwork now.', 'First-ever sourdough' ),
			array( 'Tom W.', 5, 'The gold yeast fixed my sluggish brioche overnight. Wish I’d found it years ago.', 'Brioche buns' ),
		),
		'chocolate-cocoa'    => array(
			array( 'Elena R.', 5, 'Tempers beautifully and tastes like red berries. Arrived perfectly fine in July thanks to the cold pack.', 'Bonbons' ),
			array( 'Jordan K.', 5, 'These callets made the best cookies I’ve ever baked — big glossy puddles.', 'Brown-butter cookies' ),
			array( 'Sam O.', 4, 'Deep, dark and smooth. The price per 100 g is better than the fancy grocery store.', 'Devil’s food cake' ),
		),
		'vanilla-extracts'   => array(
			array( 'Aiko T.', 5, 'Plump, oily beans that smell incredible. Each one is packed with seeds.', 'Crème brûlée' ),
			array( 'Rachel M.', 5, 'The paste is my weeknight shortcut. Little black flecks in everything.', 'Vanilla bean cupcakes' ),
		),
		'sugars-syrups'      => array(
			array( 'Ben D.', 5, 'Muscovado changed my brownies — fudgy, caramel-y and dark.', 'Brownies' ),
		),
		'nuts-pastes'        => array(
			array( 'Claire F.', 5, 'Finally smooth macaron shells! Barely anything left in the sieve.', 'Raspberry macarons' ),
			array( 'Luca B.', 5, 'The pistachio paste tastes like Sicily. Pricey but a little goes a long way.', 'Pistachio croissants' ),
		),
		'decorating'         => array(
			array( 'Mia H.', 4, 'Gorgeous natural pink and real raspberry taste in my buttercream.', 'Birthday cake' ),
		),
		'pastry-essentials'  => array(
			array( 'Oscar N.', 5, 'Proper pastry-kitchen gelatin in a home size. My mirror glaze set perfectly.', 'Entremet' ),
		),
		'baking-kits'        => array(
			array( 'Grace A.', 5, 'Gave this to my dad and he’s now laminating every weekend. The guide is excellent.', 'Croissants' ),
			array( 'Noah C.', 4, 'Clear instructions and everything pre-weighed. Day three was a triumph.', 'Pain au chocolat' ),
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
function crumbwright_core_demo_term( $taxonomy, $slug, $name, $desc = '' ) {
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
 * Get or create a page.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $content  Content.
 * @param string $excerpt  Excerpt (meta description).
 * @param string $template Page template path.
 * @return int
 */
function crumbwright_core_demo_page( $slug, $title, $content, $excerpt = '', $template = '' ) {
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
 * Build a menu (once).
 *
 * @param string $name     Menu name.
 * @param string $location Theme location.
 * @param array  $items    Items: array( title, url ).
 */
function crumbwright_core_demo_menu( $name, $location, $items ) {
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
 * Run everything.
 */
function crumbwright_core_run_demo() {
	wc_set_time_limit( 300 );
	crumbwright_core_register_taxonomies();
	$created = array(
		'products' => 0,
		'reviews'  => 0,
		'pages'    => 0,
	);

	// Departments + terms.
	$cat_ids = array();
	foreach ( crumbwright_core_demo_categories() as $slug => $cat ) {
		$cat_ids[ $slug ] = crumbwright_core_demo_term( 'product_cat', $slug, $cat[0], $cat[1] );
	}
	foreach ( crumbwright_core_demo_terms() as $taxonomy => $terms ) {
		foreach ( $terms as $slug => $t ) {
			crumbwright_core_demo_term( $taxonomy, $slug, $t[0], $t[1] );
		}
	}

	// Products.
	$reviews  = crumbwright_core_demo_reviews();
	$used_rev = array();
	foreach ( crumbwright_core_demo_products() as $row ) {
		list( $name, $sku, $cat, $regular, $sale, $short, $diets, $bakes, $meta, $featured, $stock, $notes ) = $row;
		if ( wc_get_product_id_by_sku( $sku ) ) {
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_name( $name );
		$product->set_sku( $sku );
		$product->set_status( 'publish' );
		$product->set_regular_price( $regular );
		if ( $sale ) {
			$product->set_sale_price( $sale );
		}
		$product->set_short_description( $short );
		$product->set_description(
			'<p>' . esc_html( $short ) . '</p>'
			. '<h3>' . esc_html__( 'Why bakers choose it', 'crumbwright-core' ) . '</h3>'
			/* translators: 1: origin, 2: key spec */
			. '<p>' . esc_html( sprintf( __( 'Sourced from %1$s and checked lot by lot in our test kitchen (%2$s). We only list ingredients we bake with ourselves, in sizes that make sense for a home kitchen.', 'crumbwright-core' ), $meta[2], $meta[1] ) ) . '</p>'
			. '<h3>' . esc_html__( 'Quick tip', 'crumbwright-core' ) . '</h3><p>' . esc_html( $notes ) . '</p>'
		);
		$product->set_category_ids( isset( $cat_ids[ $cat ] ) ? array( $cat_ids[ $cat ] ) : array() );
		$product->set_featured( (bool) $featured );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( (int) $stock );
		$product->set_stock_status( $stock > 0 ? 'instock' : 'outofstock' );
		$product->set_reviews_allowed( true );
		$product->set_weight( wc_format_decimal( wc_get_weight( max( 50, $meta[4] ), get_option( 'woocommerce_weight_unit', 'kg' ), 'g' ), 2 ) );
		$keys = array( '_cw_badge', '_cw_keyspec', '_cw_origin', '_cw_size', '_cw_net_grams', '_cw_unit', '_cw_storage', '_cw_shelf', '_cw_allergens', '_cw_heat', '_cw_restock' );
		foreach ( $keys as $i => $key ) {
			$product->update_meta_data( $key, $meta[ $i ] );
		}
		$product->update_meta_data( '_cw_notes', $notes );
		$id = $product->save();
		if ( ! $id ) {
			continue;
		}
		wp_set_object_terms( $id, $diets, 'cw_diet' );
		wp_set_object_terms( $id, $bakes, 'cw_bake' );
		$created['products']++;

		// One or two reviews per product, rotating through the department pool.
		$pool = isset( $reviews[ $cat ] ) ? $reviews[ $cat ] : array();
		if ( $pool ) {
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
					add_comment_meta( $cid, 'cw_bake_made', $r[3], true );
					$created['reviews']++;
				}
			}
			$used_rev[ $cat ] = $start + $count;
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $id );
			}
		}
	}
	delete_transient( 'crumbwright_store_rating' );

	// Pantry Box plan products (hidden from the catalogue; reached from the Pricing page).
	foreach ( crumbwright_core_plans() as $slug => $plan ) {
		foreach ( array( 'M' => 'monthly', 'Q' => 'quarterly' ) as $suffix => $period ) {
			$sku = 'CW-PLAN-' . strtoupper( $slug ) . '-' . $suffix;
			if ( wc_get_product_id_by_sku( $sku ) ) {
				continue;
			}
			$p = new WC_Product_Simple();
			/* translators: 1: plan name, 2: period */
			$p->set_name( sprintf( __( 'Pantry Box: %1$s (%2$s)', 'crumbwright-core' ), $plan['name'], 'M' === $suffix ? __( 'monthly', 'crumbwright-core' ) : __( 'quarterly', 'crumbwright-core' ) ) );
			$p->set_sku( $sku );
			$p->set_status( 'publish' );
			$p->set_catalog_visibility( 'hidden' );
			$p->set_regular_price( (string) $plan[ $period ] );
			$p->set_short_description( $plan['tagline'] );
			$p->set_sold_individually( true );
			$p->set_reviews_allowed( false );
			$p->save();
		}
	}

	// Pages.
	$pages = array(
		'booking'      => array( 'baking-classes', 'Baking Classes & Chef Consults', '<p>Book a free 20-minute call with a pastry chef, join a sourdough starter clinic, or spend a Saturday morning laminating croissants in our kitchen. Small groups, all ingredients included.</p>', 'Book baking classes near you: croissant & lamination classes, sourdough starter clinics and free video consults with a pastry chef. Small groups, ingredients included.', 'page-templates/template-booking.php' ),
		'pricing'      => array( 'pricing', 'Pricing, Pantry Box & Bulk Savings', '<p>Honest, per-100 g pricing on every ingredient, automatic bulk savings when you stock up, and a monthly Pantry Box for bakers who like a surprise.</p>', 'Crumbwright pricing: price per 100 g on every baking ingredient, automatic 5–10% bulk savings, Pantry Box subscription plans and shipping rates.', 'page-templates/template-pricing.php' ),
		'reviews'      => array( 'reviews', 'Baker Reviews', '<p>Every review comes from a baker who bought the ingredient — and most tell you what they baked with it.</p>', 'Read honest reviews of specialty baking ingredients — couverture chocolate, vanilla, almond flour and heritage flours — and see what other bakers made with them.', 'page-templates/template-reviews.php' ),
		'compare'      => array( 'compare', 'Compare Baking Ingredients', '<p>Side-by-side guides to the swaps bakers ask about most, plus a tool to compare any four products by price per 100 g, key spec and dietary needs.</p>', 'Compare baking ingredients side by side: Dutch-process vs natural cocoa, vanilla bean vs paste vs extract, bread flour vs “00” vs T65 — with price per 100 g.', 'page-templates/template-compare.php' ),
		'order-status' => array( 'track-order', 'Track Your Order', '', 'Track your Crumbwright order without signing in — see when it’s weighed, packed, shipped and on its way to your kitchen.', 'page-templates/template-order-status.php' ),
	);
	$page_ids = array();
	foreach ( $pages as $key => $pg ) {
		$before           = get_page_by_path( $pg[0] );
		$page_ids[ $key ] = crumbwright_core_demo_page( $pg[0], $pg[1], $pg[2], $pg[3], $pg[4] );
		$created['pages'] += $before ? 0 : 1;
	}
	$shipping_id = crumbwright_core_demo_page(
		'shipping-cold-packs',
		'Shipping & Cold Packs',
		"<!-- wp:heading --><h2>Rates</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Flat-rate shipping is $6.95, free on orders over $59. Local kitchen-door pickup is always free — book a pickup slot on our Classes page.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Chocolate in summer</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>From May to September, heat-sensitive ingredients (marked ❄) travel with a compostable cold pack for $3.95 per order, and we ship them Monday to Wednesday only so nothing sits in a warm depot over the weekend.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Bake-Happy Promise</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>If an ingredient arrives damaged, bloomed or simply doesn’t perform, tell us within 30 days and we’ll replace or refund it.</p><!-- /wp:paragraph -->",
		'Crumbwright shipping rates, free shipping over $59, summer cold packs for chocolate and our 30-day Bake-Happy Promise.'
	);
	$sourcing_id = crumbwright_core_demo_page(
		'our-sourcing',
		'Our Sourcing',
		"<!-- wp:paragraph --><p>We buy from 40-odd mills, cooperatives and small producers, and we publish where every ingredient comes from on its product page. If we wouldn’t bake with it, we don’t sell it.</p><!-- /wp:paragraph -->\n<!-- wp:list --><ul><li>Vanilla bought directly from a growers’ cooperative in Sambava, Madagascar, at a published price above the market floor.</li><li>Cacao from a farmer-owned fermentary in Tumaco, Colombia.</li><li>Heritage wheat grown and stone-milled in Washington’s Skagit Valley.</li></ul><!-- /wp:list -->",
		'Where Crumbwright’s specialty baking ingredients come from: traceable vanilla, direct-trade cacao and heritage wheat from small mills and cooperatives.'
	);

	// Front page + journal.
	$home_id = crumbwright_core_demo_page( 'home', 'Home', '', '' );
	$blog_id = crumbwright_core_demo_page( 'journal', 'Journal', '', 'Recipes, ingredient guides and baking science from the Crumbwright test kitchen.' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );
	update_option( 'page_for_posts', $blog_id );

	$posts = array(
		array( 'dutch-process-vs-natural-cocoa', 'Dutch-process vs natural cocoa: when the swap matters', 'The short answer: it’s all about the leavening. Natural cocoa is acidic and reacts with baking soda; Dutch-process cocoa is neutral and needs baking powder. Swap one for the other without adjusting and you get a flat, soapy or overly dense cake. Here’s our cheat sheet, plus the recipes where it doesn’t matter at all.' ),
		array( 'revive-dried-sourdough-starter', 'How to revive a dried sourdough starter in five days', 'A dried starter is a sleeping starter. Keep it warm (24–26 °C), feed it on a schedule and don’t panic on day two when it goes quiet — that’s normal. Our day-by-day log, with photos of what “ready” really looks like.' ),
		array( 'why-we-show-price-per-100g', 'Why we show the price per 100 g on everything', 'Vanilla comes in beans, pastes and bottles; chocolate in 200 g bars and 1 kg bags. The only fair way to compare is per 100 g, so we calculate it for every product — and you’ll find it on every card, product page and comparison.' ),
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
		'flours-grains'      => 'Flours',
		'chocolate-cocoa'    => 'Chocolate',
		'vanilla-extracts'   => 'Vanilla',
		'leaveners-cultures' => 'Yeast & Cultures',
		'nuts-pastes'        => 'Nut Pastes',
		'pastry-essentials'  => 'Pastry Essentials',
		'baking-kits'        => 'Kits & Gifts',
	);
	foreach ( $labels as $slug => $label ) {
		$link = ! empty( $cat_ids[ $slug ] ) ? get_term_link( $cat_ids[ $slug ], 'product_cat' ) : '';
		if ( $link && ! is_wp_error( $link ) ) {
			$primary[] = array( $label, $link );
		}
	}
	$primary[] = array( 'Classes', get_permalink( $page_ids['booking'] ) );
	$primary[] = array( 'Compare', get_permalink( $page_ids['compare'] ) );
	crumbwright_core_demo_menu( 'Crumbwright category bar', 'primary', $primary );
	crumbwright_core_demo_menu(
		'Crumbwright help',
		'footer',
		array(
			array( 'Shipping & cold packs', get_permalink( $shipping_id ) ),
			array( 'Track your order', get_permalink( $page_ids['order-status'] ) ),
			array( 'Pricing & Pantry Box', get_permalink( $page_ids['pricing'] ) ),
			array( 'Baker reviews', get_permalink( $page_ids['reviews'] ) ),
			array( 'Compare ingredients', get_permalink( $page_ids['compare'] ) ),
			array( 'Our sourcing', get_permalink( $sourcing_id ) ),
		)
	);

	// Store settings.
	foreach ( crumbwright_core_email_brand_options() as $option => $value ) {
		update_option( $option, $value );
	}
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	if ( ! get_option( 'blogdescription' ) || 'Just another WordPress site' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Specialty baking ingredients, sold in home-baker sizes' );
	}
	flush_rewrite_rules();

	update_option(
		'crumbwright_demo_log',
		array(
			'date'    => current_time( 'mysql' ),
			/* translators: 1: products, 2: reviews, 3: pages */
			'summary' => sprintf( __( '%1$d products, %2$d reviews, %3$d landing pages created', 'crumbwright-core' ), $created['products'], $created['reviews'], $created['pages'] ),
		),
		false
	);
}
