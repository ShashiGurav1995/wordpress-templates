<?php
/**
 * One-click demo store: departments, materials, makers, specialty kitchen tools, Keep Sharp plan
 * products, sample reviews, SEO landing pages, journal posts, menus and reading settings.
 * Safe to run more than once (existing items matched by SKU, slug or title are skipped).
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Departments.
 *
 * @return array slug => array( name, description )
 */
function panforge_core_demo_categories() {
	return array(
		'knives'             => array( 'Kitchen Knives', 'Japanese and German chef’s knives, santokus, nakiris, petty and bread knives — each listed with its steel, hardness (HRC), blade length and weight in hand. Free sharpening for life on every knife.' ),
		'sharpening-storage' => array( 'Sharpening & Knife Care', 'Whetstones, honing rods, flattening plates and magnetic strips: everything that keeps an edge sharp and safe between professional sharpenings.' ),
		'cookware'           => array( 'Pans & Cookware', 'Carbon-steel and cast-iron skillets, enamelled Dutch ovens, tri-ply stainless and hammered copper — with heat-source and oven-safe ratings on every pan.' ),
		'bakeware'           => array( 'Bakeware', 'Heavy-gauge sheet pans, stoneware and a baking steel for blistered pizza at home. Built to stay flat for decades.' ),
		'prep-tools'         => array( 'Prep Tools & Utensils', 'End-grain boards, mandolines, rasps, fish spatulas and tongs — the small tools cooks reach for every single day.' ),
		'measure'            => array( 'Thermometers & Scales', 'Instant-read and leave-in probe thermometers and 0.1 g precision scales. Stop guessing doneness and start cooking to the degree.' ),
		'pasta-dough'        => array( 'Pasta & Dough Tools', 'Beechwood boards and long pins, brass ravioli stamps and gnocchi paddles from a family bottega in Emilia-Romagna.' ),
		'coffee-tea'         => array( 'Coffee & Tea Tools', 'Gooseneck kettles and burr grinders for a better cup — morning tools that deserve the same care as your knives.' ),
		'kits-gifts'         => array( 'Starter Kits & Gifts', 'Curated kits that skip the research: a first real knife, a carbon-steel pan setup, a sharpening starter. Engraving available.' ),
	);
}

/**
 * Materials and makers.
 *
 * @return array taxonomy => slug => array( name, description )
 */
function panforge_core_demo_terms() {
	return array(
		'pf_material' => array(
			'carbon-steel'   => array( 'Carbon steel', 'Takes a keen edge and builds a protective patina. Wipe dry after use; it rewards a little care with decades of service.' ),
			'stainless'      => array( 'Stainless steel', 'Low-maintenance, rust-resistant and forgiving. Tri-ply stainless spreads heat evenly through an aluminium core.' ),
			'damascus'       => array( 'Damascus & clad steel', 'A hard cutting core wrapped in softer layered steel: a tough, easy-to-sharpen blade with a rippled finish.' ),
			'cast-iron'      => array( 'Cast iron', 'Holds heat like nothing else. Bare cast iron builds seasoning; enamelled cast iron needs none.' ),
			'copper-brass'   => array( 'Copper & brass', 'The most responsive cookware metal, plus solid brass for pasta stamps and fittings.' ),
			'wood'           => array( 'Wood', 'Maple, walnut and beech: end-grain boards that are kind to edges and handles that warm to the hand.' ),
			'stone-ceramic'  => array( 'Stone & ceramic', 'Whetstones, ceramic hones and glazed stoneware.' ),
			'silicone-other' => array( 'Silicone & polymer', 'Heat-proof grips, seals and electronics housings.' ),
		),
		'pf_maker'    => array(
			'kanemura-forge'    => array( 'Kanemura Forge', 'A third-generation family forge in Seki, Japan, hand-finishing every blade on a water-cooled wheel.' ),
			'kessler-rhee'      => array( 'Kessler & Rhee', 'Solingen cutlers making full-tang German knives, hones and tri-ply cookware since 1961.' ),
			'ironvale-foundry'  => array( 'Ironvale Foundry', 'A small Vermont foundry pouring cast iron in sand moulds and milling every cooking surface smooth.' ),
			'atelier-rocher'    => array( 'Atelier Rocher', 'Normandy coppersmiths and carbon-steel spinners — hammered by hand, tin- and stainless-lined.' ),
			'boreal-blockworks' => array( 'Boreal Blockworks', 'Quebec woodworkers turning sustainably harvested maple and walnut into end-grain boards and knife strips.' ),
			'tensile-labs'      => array( 'Tensile Labs', 'Oregon engineers building fast thermometers, precise scales and temperature-aware kettles.' ),
			'pianura-bottega'   => array( 'Pianura Bottega', 'A family bottega near Modena making pasta boards, pins and brass stamps the way their nonna’s village did.' ),
			'hollins-hearth'    => array( 'Hollins & Hearth', 'Sheffield bakeware: heavy aluminised steel and kiln-fired stoneware that stays flat and true.' ),
			'panforge-workshop' => array( 'Panforge Workshop', 'Our own bench: whetstones, kits and sharpening, tested in our workshop kitchen.' ),
		),
	);
}

/**
 * Products.
 * name, sku, category, regular, sale, short, materials, makers,
 * meta( badge, keyspec, made in, size, weight g, care, warranty, heat & oven, blade, induction, sharpen, engrave ), featured, stock, notes.
 *
 * @return array
 */
function panforge_core_demo_products() {
	return array(
		array( 'Gyuto Chef’s Knife 210 mm, VG-10 Damascus', 'PF-KNF-GYU210', 'knives', '189.00', '', 'A nimble Japanese chef’s knife with a VG-10 core clad in 33 layers of Damascus steel. Thin behind the edge, balanced at the bolster and light enough for a full prep shift.', array( 'damascus', 'wood' ), array( 'kanemura-forge' ), array( 'Best seller', 'VG-10 · 61 HRC · 210 mm', 'Seki, Japan', '210 mm blade · 48 mm heel', 180, 'hone', 'Lifetime against defects', '', 'yes', 'no', 'yes', 'yes' ), true, 24, 'Use a gentle rock or push cut — no twisting through bone or frozen food. Hone on a ceramic rod every few sessions and it will only need the stones once or twice a year.' ),
		array( 'Santoku 165 mm, Aogami #2 Carbon', 'PF-KNF-SAN165', 'knives', '149.00', '', 'Blue-paper carbon steel hand-forged to 62 HRC for a scary-sharp, easy-to-touch-up edge, with a rustic kurouchi finish and a chestnut handle.', array( 'carbon-steel', 'wood' ), array( 'kanemura-forge' ), array( 'Cook’s pick', 'Aogami #2 · 62 HRC · 165 mm', 'Seki, Japan', '165 mm blade', 155, 'handwash', 'Lifetime against defects', '', 'yes', 'no', 'yes', 'yes' ), true, 18, 'Wipe dry after every use. A grey-blue patina will form within weeks — it protects the steel. A drop of camellia oil before storage keeps rust away in humid kitchens.' ),
		array( 'German Chef’s Knife 20 cm, Full Tang', 'PF-KNF-DE20', 'knives', '129.00', '', 'A hefty, forgiving workhorse forged from one piece of X50CrMoV15 stainless. Tough enough for squash and chicken joints, with a full bolster for a safe pinch grip.', array( 'stainless' ), array( 'kessler-rhee' ), array( '', 'X50CrMoV15 · 57 HRC · full tang', 'Solingen, Germany', '20 cm blade', 250, 'hone', 'Lifetime against defects', '', 'yes', 'no', 'yes', 'yes' ), false, 30, 'Softer German steel rolls rather than chips, so a few strokes on a honing rod before each use straightens the edge. Sharpen at 20° per side.' ),
		array( 'Petty Utility Knife 135 mm, Damascus', 'PF-KNF-PET135', 'knives', '89.00', '79.00', 'The knife for everything too small for a chef’s knife: shallots, citrus segments, herbs and trimming silver skin.', array( 'damascus', 'wood' ), array( 'kanemura-forge' ), array( '', 'VG-10 · 61 HRC · 135 mm', 'Seki, Japan', '135 mm blade', 85, 'hone', 'Lifetime against defects', '', 'yes', 'no', 'yes', 'yes' ), false, 26, 'Pair it with a gyuto and a bread knife and you have the only three knives most home cooks ever need.' ),
		array( 'Bread Knife 24 cm, Wide Scallop', 'PF-KNF-BRD24', 'knives', '79.00', '', 'Wide, shallow scallops glide through crackly crusts and ripe tomatoes without tearing or shedding crumbs.', array( 'stainless' ), array( 'kessler-rhee' ), array( '', 'Wide scallop · 56 HRC · 24 cm', 'Solingen, Germany', '24 cm blade', 170, 'handwash', 'Lifetime against defects', '', 'yes', 'no', 'yes', 'no' ), false, 34, 'Let the knife do the work: long, light strokes. Scalloped edges stay sharp for years, and we resharpen them free with the rest of your knives.' ),
		array( 'Nakiri 165 mm, Kurouchi Carbon', 'PF-KNF-NAK165', 'knives', '135.00', '', 'A flat-edged Japanese vegetable knife for clean push cuts through onions, cabbage and herbs — no more accordion slices.', array( 'carbon-steel', 'wood' ), array( 'kanemura-forge' ), array( 'Small batch', 'Shirogami #2 · 61 HRC · 165 mm', 'Seki, Japan', '165 mm blade · 50 mm tall', 165, 'handwash', 'Lifetime against defects', '', 'yes', 'no', 'yes', 'yes' ), false, 12, 'Push straight down and forward — no rocking. The tall blade doubles as a bench scraper to carry what you’ve cut to the pan.' ),

		array( 'Combination Whetstone 1000/6000', 'PF-SHP-WS1060', 'sharpening-storage', '59.00', '', 'A medium 1000-grit side to set the edge and a fine 6000-grit side to polish it, on a non-slip bamboo base. The only stone most home cooks need.', array( 'stone-ceramic' ), array( 'panforge-workshop' ), array( 'Best seller', '#1000 / #6000 · splash-and-go', 'Okayama, Japan (for Panforge)', '180 × 60 × 27 mm', 640, 'wipe', '2 years', '', 'no', 'no', 'no', 'no' ), true, 60, 'Splash with water — no long soak. 10 strokes per side on 1000 until you raise a burr, then 10 on 6000. Flatten the stone every 5–6 sessions.' ),
		array( 'Ceramic Honing Rod 26 cm', 'PF-SHP-HONE', 'sharpening-storage', '45.00', '', 'A fine 2000-grit ceramic rod that realigns and very lightly refreshes the edge — safe for both German and Japanese knives.', array( 'stone-ceramic' ), array( 'kessler-rhee' ), array( '', '#2000 ceramic · 26 cm', 'Solingen, Germany', '26 cm rod', 210, 'wipe', '5 years', '', 'no', 'no', 'no', 'no' ), false, 40, 'Five light, alternating strokes at your sharpening angle. Pressure is the enemy — let the weight of the knife do it.' ),
		array( 'Diamond Flattening Plate', 'PF-SHP-FLAT', 'sharpening-storage', '39.00', '', 'A #140 diamond plate that resurfaces dished whetstones in a minute, so every bevel you sharpen stays flat and true.', array( 'stainless' ), array( 'panforge-workshop' ), array( '', '#140 diamond · 200 × 70 mm', 'Taiwan (for Panforge)', '200 × 70 mm', 380, 'wipe', '2 years', '', 'no', 'no', 'no', 'no' ), false, 35, 'Draw a pencil grid on the stone and rub under running water until the grid is gone. Done.' ),
		array( 'Walnut Magnetic Knife Strip 45 cm', 'PF-SHP-MAG45', 'sharpening-storage', '69.00', '', 'Rare-earth magnets hidden under solid black walnut hold up to six knives without scratching the blades.', array( 'wood' ), array( 'boreal-blockworks' ), array( '', 'Holds 6 knives · hidden screws', 'Quebec, Canada', '45 × 6.5 cm', 520, 'wood', '10 years', '', 'no', 'no', 'no', 'yes' ), false, 22, 'Place the spine on first, then roll the blade down onto the wood. Remove by rolling the edge away from the strip.' ),

		array( 'Carbon-Steel Skillet 28 cm', 'PF-PAN-CS28', 'cookware', '89.00', '', 'Spun from 2.5 mm French carbon steel with a riveted handle. Heats fast, sears like cast iron at half the weight, and turns naturally non-stick as it seasons.', array( 'carbon-steel' ), array( 'atelier-rocher' ), array( 'Best seller', '2.5 mm carbon steel · pre-seasoned', 'Normandy, France', '28 cm top · 20 cm base', 1600, 'season', 'Lifetime', 'Gas, electric, induction · oven-safe to 300 °C', 'no', 'yes', 'no', 'no' ), true, 40, 'First week: fry something fatty (potatoes, bacon) and avoid acidic sauces. Rinse with hot water, dry on the hob and wipe with a few drops of oil while warm.' ),
		array( 'Smooth-Milled Cast-Iron Skillet 26 cm', 'PF-PAN-CI26', 'cookware', '119.00', '', 'Sand-cast in Vermont, then milled glass-smooth like the antique pans collectors chase. Lighter than most modern cast iron and seasoned with flaxseed oil.', array( 'cast-iron' ), array( 'ironvale-foundry' ), array( 'Cook’s pick', 'Machined surface · 5 coats seasoning', 'Vermont, USA', '26 cm · 4.5 cm deep', 2300, 'season', 'Lifetime, heirloom', 'All hobs incl. induction · oven, grill, campfire', 'no', 'yes', 'no', 'yes' ), true, 28, 'Preheat for 5 minutes on medium before adding fat — cast iron rewards patience. Soap is fine; soaking is not.' ),
		array( 'Enamelled Cast-Iron Dutch Oven 5.2 L', 'PF-PAN-DO52', 'cookware', '289.00', '249.00', 'A heavy, tight-lidded casserole for braises, beans and no-knead bread. The sand-coloured interior makes fond easy to watch.', array( 'cast-iron' ), array( 'ironvale-foundry' ), array( 'Gift pick', '5.2 L · self-basting lid', 'Vermont, USA', '26 cm round', 4900, 'handwash', 'Lifetime', 'All hobs incl. induction · oven-safe to 260 °C', 'no', 'yes', 'no', 'no' ), true, 16, 'Medium heat is plenty — enamel doesn’t like an empty pan on full blast. Let it cool before washing to protect the glaze.' ),
		array( 'Tri-Ply Stainless Sauté Pan 28 cm with Lid', 'PF-PAN-TP28', 'cookware', '169.00', '', 'Stainless outside, aluminium core, stainless inside — bonded all the way up the walls for even heat. Straight sides hold a family-size braise or a pan sauce.', array( 'stainless' ), array( 'kessler-rhee' ), array( '', '3-ply · 2.6 mm · 4.2 L', 'Solingen, Germany', '28 cm · 4.2 L', 2100, 'dishwasher', '25 years', 'All hobs incl. induction · oven-safe to 260 °C', 'no', 'yes', 'no', 'no' ), false, 20, 'The water-drop test: preheat until a drop of water skates like mercury, then add oil. Food releases on its own once it has seared.' ),
		array( 'Hammered Copper Saucepan 1.8 L', 'PF-PAN-CU18', 'cookware', '245.00', '', '2 mm copper lined with stainless and hand-hammered in Normandy. Reacts the instant you change the flame — ideal for caramel, beurre blanc and custards.', array( 'copper-brass' ), array( 'atelier-rocher' ), array( 'Small batch', '2 mm copper · stainless lined', 'Normandy, France', '16 cm · 1.8 L', 1500, 'handwash', 'Lifetime', 'Gas, electric · oven-safe to 230 °C (not induction)', 'no', 'no', 'no', 'yes' ), false, 8, 'Polish with lemon and salt when you want the shine back. Patina is fine — it doesn’t change how it cooks.' ),

		array( 'Aluminised Half-Sheet Pans, Set of 2', 'PF-BAK-SHEET2', 'bakeware', '42.00', '', '18-gauge aluminised steel with rolled, wire-reinforced rims. They don’t warp at 260 °C and they brown evenly from edge to edge.', array( 'carbon-steel' ), array( 'hollins-hearth' ), array( '', '18-gauge · warp-resistant', 'Sheffield, UK', '45 × 33 cm each', 1700, 'handwash', '10 years', 'Oven-safe to 290 °C', 'no', 'no', 'no', 'no' ), false, 50, 'Line with parchment for cookies; go bare for roasting vegetables — the dark patina that builds up helps them brown.' ),
		array( 'Glazed Stoneware Pie Dish 24 cm', 'PF-BAK-PIE24', 'bakeware', '48.00', '', 'Kiln-fired stoneware with a deep fluted rim that crimps crusts for you. Goes from freezer to oven to table.', array( 'stone-ceramic' ), array( 'hollins-hearth' ), array( '', 'Freezer-to-oven · 4 cm deep', 'Stoke-on-Trent, UK', '24 cm · 1.3 L', 1250, 'dishwasher', '5 years', 'Oven-safe to 260 °C · not for hobs', 'no', 'no', 'no', 'no' ), false, 30, 'Put the dish on a preheated sheet pan for a crisp bottom crust.' ),
		array( 'Pizza Baking Steel 38 × 35 cm', 'PF-BAK-STEEL', 'bakeware', '129.00', '', 'A 6 mm slab of seasoned steel that stores and transfers far more heat than a pizza stone — leopard-spotted crusts in 6 minutes in a home oven.', array( 'carbon-steel' ), array( 'ironvale-foundry' ), array( 'Cook’s pick', '6 mm steel · pre-seasoned', 'Vermont, USA', '38 × 35 cm', 7200, 'season', 'Lifetime', 'Oven, grill and induction griddle', 'no', 'yes', 'no', 'no' ), false, 14, 'Preheat on the top rack for 45 minutes at max, then switch to the grill for the last 5 minutes before you launch.' ),

		array( 'End-Grain Maple Cutting Board 45 × 30', 'PF-PRP-BRD45', 'prep-tools', '139.00', '', 'Hand-glued end-grain maple that lets knife edges slip between the fibres instead of cutting across them, so your edge — and the board — last longer.', array( 'wood' ), array( 'boreal-blockworks' ), array( 'Gift pick', 'End grain · 4 cm thick', 'Quebec, Canada', '45 × 30 × 4 cm', 4800, 'wood', '10 years', '', 'no', 'no', 'no', 'yes' ), true, 18, 'Oil once a week for the first month, then monthly. Never soak or dishwash it; wipe, stand on edge and let it air dry.' ),
		array( 'Adjustable Japanese Mandoline', 'PF-PRP-MAND', 'prep-tools', '54.00', '', 'A diagonal stainless blade with a dial for 0.5–5 mm slices and a julienne insert. Comes with a cut-resistant glove — please wear it.', array( 'stainless', 'silicone-other' ), array( 'kanemura-forge' ), array( '', '0.5–5 mm dial · julienne', 'Niigata, Japan', '32 × 11 cm', 420, 'handwash', '2 years', '', 'yes', 'no', 'no', 'no' ), false, 25, 'Always use the guard or the glove for the last few centimetres. Rinse immediately — dried starch is what dulls the blade.' ),
		array( 'Fine Rasp Grater', 'PF-PRP-RASP', 'prep-tools', '22.00', '', 'Photo-etched razor teeth for snow-fine Parmesan, citrus zest and nutmeg, with a grippy soft-touch handle.', array( 'stainless', 'silicone-other' ), array( 'kessler-rhee' ), array( '', 'Photo-etched teeth', 'Solingen, Germany', '32 cm', 110, 'dishwasher', '5 years', '', 'no', 'no', 'no', 'no' ), false, 70, 'Grate in one direction only — back-and-forth wears the teeth twice as fast.' ),
		array( 'Offset Fish Spatula, Walnut Handle', 'PF-PRP-FISH', 'prep-tools', '28.00', '', 'A thin, flexible slotted blade that slides under a crisp-skinned fillet, a delicate egg or a smash-burger crust without breaking it.', array( 'stainless', 'wood' ), array( 'kessler-rhee' ), array( '', 'Flexible 0.6 mm blade', 'Solingen, Germany', '30 cm', 95, 'handwash', '5 years', '', 'no', 'no', 'no', 'no' ), false, 55, 'The bevelled leading edge goes down — slide, don’t shove.' ),
		array( 'Precision Locking Tongs 30 cm', 'PF-PRP-TONG', 'prep-tools', '18.00', '', 'Scalloped stainless tips that pick up a single caper or turn a whole chicken, with a pull-ring lock for drawer storage.', array( 'stainless' ), array( 'kessler-rhee' ), array( '', 'Scalloped tips · pull-lock', 'Solingen, Germany', '30 cm', 160, 'dishwasher', '5 years', '', 'no', 'no', 'no', 'no' ), false, 90, 'Hold them close to the hinge for control, at the end for reach.' ),

		array( 'Instant-Read Thermometer, 2-Second', 'PF-MSR-THERM', 'measure', '69.00', '', 'A thin 1.5 mm probe that reads in two seconds to ±0.5 °C, with an auto-rotating backlit display and a magnet for the fridge door.', array( 'silicone-other', 'stainless' ), array( 'tensile-labs' ), array( 'Best seller', 'Reads in 2 s · ±0.5 °C', 'Oregon, USA', '15 cm probe', 120, 'wipe', '5 years', '', 'no', 'no', 'no', 'no' ), true, 80, 'Probe the thickest part, away from bone. Pull steaks 3–5 °C below your target — they keep rising while they rest.' ),
		array( 'Precision Kitchen Scale 0.1 g / 5 kg', 'PF-MSR-SCALE', 'measure', '49.00', '', 'Two ranges in one: 0.1 g resolution for yeast, salt and coffee, up to 5 kg for doughs and brines. Tare, hold and baker’s-percentage modes.', array( 'stainless', 'silicone-other' ), array( 'tensile-labs' ), array( '', '0.1 g to 5 kg · % mode', 'Oregon, USA', '22 × 18 cm', 780, 'wipe', '3 years', '', 'no', 'no', 'no', 'no' ), false, 45, 'Weigh salt for brines and doughs — a teaspoon of flaky salt and a teaspoon of fine salt can differ by half.' ),
		array( 'Dual Leave-In Probe Thermometer', 'PF-MSR-PROBE', 'measure', '79.00', '', 'Two braided probes that stay in the roast or the smoker while an alarm tells you when you’ve hit temperature — and how long ago.', array( 'stainless', 'silicone-other' ), array( 'tensile-labs' ), array( '', '2 probes · −20 to 300 °C', 'Oregon, USA', '1.2 m cables', 260, 'wipe', '3 years', 'Probes oven- and grill-safe to 300 °C', 'no', 'no', 'no', 'no' ), false, 30, 'Use one probe in the meat and clip the other to the grate to watch your real oven or smoker temperature.' ),

		array( 'Beechwood Pasta Board & 80 cm Pin', 'PF-PST-BOARD', 'pasta-dough', '119.00', '', 'A generous beech spianatoia with a lip that hooks over the counter, and the long, thin mattarello Emilian sfogline use to roll sheets you can read through.', array( 'wood' ), array( 'pianura-bottega' ), array( 'Small batch', 'Beech · 80 × 60 cm board', 'Modena, Italy', 'Board 80 × 60 · pin 80 cm', 5200, 'wood', '10 years', '', 'no', 'no', 'no', 'yes' ), true, 10, 'Raw wood grips the dough and gives pasta its rough, sauce-holding texture. Scrape clean; never wash with soap.' ),
		array( 'Brass Ravioli Stamp & Wheel Set', 'PF-PST-BRASS', 'pasta-dough', '39.00', '', 'A solid brass fluted wheel and two stamps (round and square) with olive-wood handles — sharp enough to seal and crimp in one press.', array( 'copper-brass', 'wood' ), array( 'pianura-bottega' ), array( '', 'Solid brass · olive wood', 'Modena, Italy', '5 cm stamps', 240, 'handwash', '10 years', '', 'no', 'no', 'no', 'no' ), false, 40, 'Dust the stamp with semolina between presses. Brass darkens over time; polish it or let it age.' ),
		array( 'Garganelli Board & Gnocchi Paddle', 'PF-PST-GARG', 'pasta-dough', '24.00', '', 'A ridged beech paddle and dowel for garganelli, cavatelli and gnocchi that catch every bit of sauce.', array( 'wood' ), array( 'pianura-bottega' ), array( '', 'Beech · fine ridges', 'Modena, Italy', '20 × 7 cm', 90, 'wood', '5 years', '', 'no', 'no', 'no', 'no' ), false, 60, 'Roll with your thumb pressing down and forward in one confident motion.' ),

		array( 'Gooseneck Pour-Over Kettle 1 L', 'PF-COF-KETTLE', 'coffee-tea', '75.00', '', 'A slim gooseneck spout for a slow, steady pour and a dial thermometer in the lid. Works on gas, electric and induction.', array( 'stainless' ), array( 'tensile-labs' ), array( '', '1 L · lid thermometer', 'Oregon, USA', '1 L', 690, 'handwash', '3 years', 'Gas, electric, induction', 'no', 'yes', 'no', 'no' ), false, 35, 'Pour in slow spirals: 92–96 °C for most coffees, 80 °C for green tea.' ),
		array( 'Hand Burr Coffee Grinder', 'PF-COF-GRIND', 'coffee-tea', '129.00', '', 'Hardened 38 mm stainless conical burrs with 60 click-stops, from espresso-fine to French-press coarse, in a body that fits in a travel bag.', array( 'stainless' ), array( 'tensile-labs' ), array( '', '38 mm conical burrs · 60 clicks', 'Oregon, USA', '16 cm tall', 560, 'wipe', '5 years', '', 'no', 'no', 'no', 'yes' ), false, 25, 'Grind right before brewing. Start at 18 clicks for pour-over and adjust by taste: sour = finer, bitter = coarser.' ),

		array( 'First Real Knife Kit', 'PF-KIT-KNIFE', 'kits-gifts', '249.00', '219.00', 'The VG-10 gyuto, the 1000/6000 whetstone, a ceramic hone and a fitted blade guard, plus a video lesson on how to use them. Everything for a first serious knife.', array( 'damascus', 'stone-ceramic' ), array( 'panforge-workshop', 'kanemura-forge' ), array( 'Gift pick', 'Gyuto + stone + hone + guard', 'Packed in our workshop', 'Gift box', 1150, 'hone', 'Lifetime against defects', '', 'yes', 'no', 'yes', 'yes' ), true, 15, 'Engrave the blade for a gift: names, dates and short messages up to 20 characters.' ),
		array( 'Carbon-Steel Pan Starter Kit', 'PF-KIT-CARBON', 'kits-gifts', '109.00', '', 'The 28 cm carbon-steel skillet with a tin of beeswax seasoning paste, a chainmail scrubber and a linen handle sleeve.', array( 'carbon-steel' ), array( 'panforge-workshop', 'atelier-rocher' ), array( '', 'Skillet + wax + chainmail', 'Packed in our workshop', 'Gift box', 1900, 'season', 'Lifetime', 'Gas, electric, induction · oven-safe to 300 °C', 'no', 'yes', 'no', 'no' ), false, 20, 'Our printed seasoning guide is in the box. It takes 20 minutes and one open window.' ),
	);
}

/**
 * Sample reviews by department: author, rating, text, what they cooked first.
 *
 * @return array
 */
function panforge_core_demo_reviews() {
	return array(
		'knives'             => array(
			array( 'Hannah P.', 5, 'Falls through onions under its own weight. The listed weight was spot on and it feels as light as promised — no more sore wrist after Sunday prep.', 'Mirepoix for a big ragù' ),
			array( 'Marcus L.', 5, 'First carbon knife. The patina went blue-grey after a week of tomatoes and it looks gorgeous. The care card in the box was clear.', 'Tomato salad' ),
			array( 'Priya S.', 4, 'Very sharp out of the box. One star off because I wish the handle were a touch longer for my big hands.', 'Brunoise shallots' ),
		),
		'sharpening-storage' => array(
			array( 'Tom W.', 5, 'I was scared of whetstones. With the video and this stone I got a hair-shaving edge on my third try.', 'Paper-thin cucumber' ),
			array( 'Aiko T.', 5, 'The walnut strip is beautiful and strong — even the heavy German knife stays put.', 'Weeknight stir-fry' ),
		),
		'cookware'           => array(
			array( 'Elena R.', 5, 'Seasoned it with potatoes like the notes said; by week two eggs slid around. Lighter than my old cast iron.', 'Crispy fried eggs' ),
			array( 'Jordan K.', 5, 'The milled surface is the real deal. Best sear I’ve ever had at home.', 'Smash burgers' ),
			array( 'Sam O.', 4, 'Heavy, as expected, but the braise came out perfect and the lid seals tight.', 'Short ribs' ),
		),
		'bakeware'           => array(
			array( 'Ben D.', 5, 'The baking steel turned my oven into a pizzeria. Leopard spots in six minutes.', 'Margherita' ),
			array( 'Rachel M.', 5, 'The pans haven’t warped at all after months of 250 °C roasting.', 'Sheet-pan gnocchi' ),
		),
		'prep-tools'         => array(
			array( 'Claire F.', 5, 'The end-grain board is a showpiece, and my knives stay sharp longer on it.', 'Charcuterie board' ),
			array( 'Luca B.', 5, 'The fish spatula is so thin it slips under crispy salmon skin perfectly.', 'Crispy-skin salmon' ),
		),
		'measure'            => array(
			array( 'Mia H.', 5, 'Reads faster than I can blink. I’ve stopped overcooking chicken for good.', 'Roast chicken' ),
			array( 'Oscar N.', 4, 'Accurate to the gram, and the 0.1 g range is great for coffee.', 'Pour-over' ),
		),
		'pasta-dough'        => array(
			array( 'Grace A.', 5, 'The board grips the dough exactly like the one at my grandmother’s. The long pin takes practice, but wow.', 'Tagliatelle' ),
			array( 'Noah C.', 5, 'The brass stamps cut and seal in one press. Lovely weight.', 'Ricotta ravioli' ),
		),
		'coffee-tea'         => array(
			array( 'Imani J.', 5, 'The gooseneck pour is so controlled, and the lid thermometer means no more guessing.', 'V60 pour-over' ),
		),
		'kits-gifts'         => array(
			array( 'Daniel V.', 5, 'Gave the knife kit to my sister with her name engraved. She cried. Worth it.', 'Her first proper mise en place' ),
			array( 'Sofia G.', 4, 'The carbon pan kit had everything, and the seasoning guide was easy to follow.', 'Pancakes' ),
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
function panforge_core_demo_term( $taxonomy, $slug, $name, $desc = '' ) {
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
function panforge_core_demo_page( $slug, $title, $content, $excerpt = '', $template = '' ) {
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
function panforge_core_demo_menu( $name, $location, $items ) {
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
 * Department → SKU whose photo doubles as the department thumbnail.
 *
 * @return array
 */
function panforge_core_demo_category_images() {
	return array(
		'knives'             => 'PF-KNF-GYU210',
		'sharpening-storage' => 'PF-SHP-WS1060',
		'cookware'           => 'PF-PAN-CS28',
		'bakeware'           => 'PF-BAK-STEEL',
		'prep-tools'         => 'PF-PRP-BRD45',
		'measure'            => 'PF-MSR-THERM',
		'pasta-dough'        => 'PF-PST-BOARD',
		'coffee-tea'         => 'PF-COF-KETTLE',
		'kits-gifts'         => 'PF-KIT-KNIFE',
	);
}

/**
 * Import one bundled demo image into the Media Library (once) and return its attachment id.
 *
 * Images live in assets/demo/{products,posts}/ and are matched on re-runs by the
 * _panforge_demo_image meta, so running the importer again never duplicates them.
 *
 * @param string $rel       Path relative to assets/demo/, e.g. products/PF-PAN-CS28.jpg.
 * @param int    $parent_id Post the attachment belongs to (0 for none).
 * @param string $alt       Alt text.
 * @return int Attachment id, 0 when the file is missing or the import failed.
 */
function panforge_core_demo_image( $rel, $parent_id = 0, $alt = '' ) {
	$file = PANFORGE_CORE_DIR . 'assets/demo/' . $rel;
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_panforge_demo_image', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $rel, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	// media_handle_sideload() moves the file, so hand it a temporary copy.
	$tmp = wp_tempnam( basename( $file ) );
	if ( ! $tmp || ! copy( $file, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => strtolower( basename( $file ) ),
			'tmp_name' => $tmp,
		),
		$parent_id,
		$alt
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_panforge_demo_image', $rel );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

/**
 * Give demo products, departments, plan products and journal posts their images,
 * skipping anything that already has one (so your own photos are never replaced).
 *
 * @return int Number of images assigned.
 */
function panforge_core_demo_assign_images() {
	$assigned = 0;
	$by_sku   = array();

	foreach ( panforge_core_demo_products() as $row ) {
		$sku = $row[1];
		$pid = wc_get_product_id_by_sku( $sku );
		$p   = $pid ? wc_get_product( $pid ) : null;
		if ( ! $p ) {
			continue;
		}
		if ( $p->get_image_id() ) {
			$by_sku[ $sku ] = (int) $p->get_image_id();
			continue;
		}
		$att = panforge_core_demo_image( 'products/' . $sku . '.jpg', $pid, $p->get_name() );
		if ( $att ) {
			$p->set_image_id( $att );
			$p->save();
			$by_sku[ $sku ] = $att;
			$assigned++;
		}
	}

	foreach ( panforge_core_demo_category_images() as $slug => $sku ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term || empty( $by_sku[ $sku ] ) || (int) get_term_meta( $term->term_id, 'thumbnail_id', true ) ) {
			continue;
		}
		update_term_meta( $term->term_id, 'thumbnail_id', $by_sku[ $sku ] );
		$assigned++;
	}

	// Keep Sharp plans are a sharpening service: show the whetstone.
	if ( ! empty( $by_sku['PF-SHP-WS1060'] ) ) {
		foreach ( panforge_core_plans() as $slug => $plan ) {
			foreach ( array( 'M', 'Q' ) as $suffix ) {
				$pid = wc_get_product_id_by_sku( 'PF-PLAN-' . strtoupper( $slug ) . '-' . $suffix );
				$p   = $pid ? wc_get_product( $pid ) : null;
				if ( $p && ! $p->get_image_id() ) {
					$p->set_image_id( $by_sku['PF-SHP-WS1060'] );
					$p->save();
					$assigned++;
				}
			}
		}
	}

	foreach ( array( 'carbon-steel-vs-stainless-knives', 'how-to-season-a-carbon-steel-pan', 'whetstone-grits-explained' ) as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( ! $post || has_post_thumbnail( $post ) ) {
			continue;
		}
		$att = panforge_core_demo_image( 'posts/' . $slug . '.jpg', $post->ID, $post->post_title );
		if ( $att ) {
			set_post_thumbnail( $post, $att );
			$assigned++;
		}
	}
	return $assigned;
}

/**
 * Run everything.
 */
function panforge_core_run_demo() {
	wc_set_time_limit( 300 );
	panforge_core_register_taxonomies();
	$created = array(
		'products' => 0,
		'reviews'  => 0,
		'pages'    => 0,
	);

	// Departments + terms.
	$cat_ids = array();
	foreach ( panforge_core_demo_categories() as $slug => $cat ) {
		$cat_ids[ $slug ] = panforge_core_demo_term( 'product_cat', $slug, $cat[0], $cat[1] );
	}
	foreach ( panforge_core_demo_terms() as $taxonomy => $terms ) {
		foreach ( $terms as $slug => $t ) {
			panforge_core_demo_term( $taxonomy, $slug, $t[0], $t[1] );
		}
	}

	// Products.
	$reviews  = panforge_core_demo_reviews();
	$used_rev = array();
	foreach ( panforge_core_demo_products() as $row ) {
		list( $name, $sku, $cat, $regular, $sale, $short, $materials, $makers, $meta, $featured, $stock, $notes ) = $row;
		if ( wc_get_product_id_by_sku( $sku ) ) {
			continue;
		}
		$maker_names = array();
		foreach ( $makers as $m ) {
			$t = get_term_by( 'slug', $m, 'pf_maker' );
			if ( $t ) {
				$maker_names[] = $t->name;
			}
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
			. '<h3>' . esc_html__( 'Why cooks choose it', 'panforge-core' ) . '</h3>'
			/* translators: 1: maker, 2: made in, 3: key spec */
			. '<p>' . esc_html( sprintf( __( 'Made by %1$s (%2$s) and put through a month of daily cooking in our workshop kitchen before we listed it (%3$s). We only sell tools we would buy again, and we publish weights, steels and care so you can compare honestly.', 'panforge-core' ), implode( ' & ', $maker_names ), $meta[2], $meta[1] ) ) . '</p>'
			. '<h3>' . esc_html__( 'First-use tip', 'panforge-core' ) . '</h3><p>' . esc_html( $notes ) . '</p>'
		);
		$product->set_category_ids( isset( $cat_ids[ $cat ] ) ? array( $cat_ids[ $cat ] ) : array() );
		$product->set_featured( (bool) $featured );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( (int) $stock );
		$product->set_stock_status( $stock > 0 ? 'instock' : 'outofstock' );
		$product->set_reviews_allowed( true );
		$product->set_weight( wc_format_decimal( wc_get_weight( max( 50, $meta[4] ), get_option( 'woocommerce_weight_unit', 'kg' ), 'g' ), 2 ) );
		$keys = array( '_pf_badge', '_pf_keyspec', '_pf_origin', '_pf_size', '_pf_weight', '_pf_care', '_pf_warranty', '_pf_heatsrc', '_pf_blade', '_pf_induction', '_pf_sharpen', '_pf_engrave' );
		foreach ( $keys as $i => $key ) {
			$product->update_meta_data( $key, $meta[ $i ] );
		}
		$product->update_meta_data( '_pf_notes', $notes );
		$id = $product->save();
		if ( ! $id ) {
			continue;
		}
		wp_set_object_terms( $id, $materials, 'pf_material' );
		wp_set_object_terms( $id, $makers, 'pf_maker' );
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
					add_comment_meta( $cid, 'pf_cooked', $r[3], true );
					$created['reviews']++;
				}
			}
			$used_rev[ $cat ] = $start + $count;
			if ( class_exists( 'WC_Comments' ) ) {
				WC_Comments::clear_transients( $id );
			}
		}
	}
	delete_transient( 'panforge_store_rating' );

	// Keep Sharp plan products (hidden from the catalogue; reached from the Pricing page).
	foreach ( panforge_core_plans() as $slug => $plan ) {
		foreach ( array( 'M' => 'monthly', 'Q' => 'quarterly' ) as $suffix => $period ) {
			$sku = 'PF-PLAN-' . strtoupper( $slug ) . '-' . $suffix;
			if ( wc_get_product_id_by_sku( $sku ) ) {
				continue;
			}
			$p = new WC_Product_Simple();
			/* translators: 1: plan name, 2: period */
			$p->set_name( sprintf( __( 'Keep Sharp: %1$s (%2$s)', 'panforge-core' ), $plan['name'], 'M' === $suffix ? __( 'monthly', 'panforge-core' ) : __( 'yearly', 'panforge-core' ) ) );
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

	// Pages.
	$pages = array(
		'booking'      => array( 'knife-sharpening-classes', 'Knife Sharpening & Cooking Classes', '<p>Drop your knives off for whetstone sharpening while you shop, learn to use them properly at Knife Skills 101, rescue a rusty cast-iron pan, or roll pasta by hand. Small groups, tools provided.</p>', 'Book knife sharpening near you and hands-on cooking classes: Knife Skills 101, cast-iron rescue clinic, hand-rolled pasta workshop and free 1-to-1 kitchen kit consults.', 'page-templates/template-booking.php' ),
		'pricing'      => array( 'pricing', 'Pricing, Keep Sharp Plans & Kit Savings', '<p>Honest prices with the weight and steel listed on every tool, automatic savings when you build a kit, and Keep Sharp plans that send your knives back sharper than new.</p>', 'Panforge pricing: build-a-kit savings of 5–10%, Keep Sharp knife-sharpening plans from $9 a month, engraving and shipping rates — and what a good chef’s knife really costs.', 'page-templates/template-pricing.php' ),
		'reviews'      => array( 'reviews', 'Cook Reviews', '<p>Every review comes from a cook who bought the tool — and most tell you the first thing they made with it.</p>', 'Read honest reviews of specialty kitchen tools — Japanese knives, carbon-steel pans, whetstones and thermometers — and see what other cooks made with them first.', 'page-templates/template-reviews.php' ),
		'compare'      => array( 'compare', 'Compare Kitchen Tools', '<p>Side-by-side guides to the choices cooks ask about most, plus a tool to compare any four products by price, steel, weight, heat source and care.</p>', 'Compare kitchen tools side by side: carbon steel vs stainless knives, cast iron vs carbon-steel pans, whetstone vs pull-through sharpener — with weights and specs.', 'page-templates/template-compare.php' ),
		'order-status' => array( 'track-order', 'Track Your Order', '', 'Track your Panforge order without signing in — see when it’s edge-checked, packed, shipped and on its way to your kitchen.', 'page-templates/template-order-status.php' ),
	);
	$page_ids = array();
	foreach ( $pages as $key => $pg ) {
		$before           = get_page_by_path( $pg[0] );
		$page_ids[ $key ] = panforge_core_demo_page( $pg[0], $pg[1], $pg[2], $pg[3], $pg[4] );
		$created['pages'] += $before ? 0 : 1;
	}
	$shipping_id = panforge_core_demo_page(
		'shipping-delivery',
		'Shipping & Delivery',
		"<!-- wp:heading --><h2>Rates</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Flat-rate shipping is $7.95, free on orders over $99. Workshop pickup at 40 Foundry Row is always free.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Knives and sharp tools</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Every knife and mandoline ships in a fitted blade guard inside plain outer packaging. The courier asks an adult (18+) to sign; parcels with blades can’t be left in a safe place.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Heavy cookware</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Cast iron and baking steels ship double-boxed with recycled-paper corners. Dutch ovens over 4 kg may arrive a day after lighter items in the same order.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Forged-for-Life Promise</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Return any tool within 60 days, even after cooking with it. Defects are covered for life, and every knife gets free sharpening for life.</p><!-- /wp:paragraph -->",
		'Panforge shipping: $7.95 flat rate, free over $99, blade-safe packaging with adult signature for knives, and our 60-day Forged-for-Life Promise.'
	);
	$sourcing_id = panforge_core_demo_page(
		'our-makers',
		'Our Makers',
		"<!-- wp:paragraph --><p>We work directly with eight small forges, foundries and workshops, and we name every one of them on the product page. If we wouldn’t cook with it every day, we don’t sell it.</p><!-- /wp:paragraph -->\n<!-- wp:list --><ul><li>Kanemura Forge in Seki, Japan: third-generation blacksmiths who hand-finish each blade on a water-cooled wheel.</li><li>Ironvale Foundry in Vermont: sand-cast iron, milled smooth by hand.</li><li>Atelier Rocher in Normandy: hammered copper and spun carbon steel.</li><li>Pianura Bottega near Modena: pasta boards, pins and brass stamps.</li></ul><!-- /wp:list -->",
		'Meet the makers behind Panforge’s kitchen tools: a family knife forge in Seki, a Vermont cast-iron foundry, Normandy coppersmiths and a Modena pasta bottega.'
	);

	// Front page + journal.
	$home_id = panforge_core_demo_page( 'home', 'Home', '', '' );
	$blog_id = panforge_core_demo_page( 'journal', 'Journal', '', 'Knife skills, pan care, buying guides and kitchen-tool science from the Panforge workshop.' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );
	update_option( 'page_for_posts', $blog_id );

	$posts = array(
		array( 'carbon-steel-vs-stainless-knives', 'Carbon steel vs stainless knives: which edge suits your kitchen?', 'Carbon steel gets sharper and is easier to sharpen, but it will rust if you leave it wet. Stainless forgives neglect but asks for more time on the stones. Here’s how to choose by how you actually cook — and why clad knives give you a bit of both.' ),
		array( 'how-to-season-a-carbon-steel-pan', 'How to season a carbon-steel pan in 20 minutes', 'Wash off the factory coating, heat until the steel turns bronze, wipe on the thinnest film of oil you can, and repeat three times. Our step-by-step guide shows what each stage should look like — and how to fix a sticky or blotchy start.' ),
		array( 'whetstone-grits-explained', 'Whetstone grits explained: 400, 1000, 6000 and why most cooks need one stone', 'Low grits remove metal fast to repair chips; mid grits set a sharp edge; high grits polish it. For a home kitchen, a 1000/6000 combination stone covers almost everything you’ll ever need. Here’s when to add a coarse stone — and when to let us do it for free.' ),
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
		'knives'             => 'Knives',
		'sharpening-storage' => 'Sharpening',
		'cookware'           => 'Cookware',
		'bakeware'           => 'Bakeware',
		'prep-tools'         => 'Prep Tools',
		'measure'            => 'Thermometers',
		'pasta-dough'        => 'Pasta Tools',
		'kits-gifts'         => 'Kits & Gifts',
	);
	foreach ( $labels as $slug => $label ) {
		$link = ! empty( $cat_ids[ $slug ] ) ? get_term_link( $cat_ids[ $slug ], 'product_cat' ) : '';
		if ( $link && ! is_wp_error( $link ) ) {
			$primary[] = array( $label, $link );
		}
	}
	$primary[] = array( 'Sharpening & Classes', get_permalink( $page_ids['booking'] ) );
	$primary[] = array( 'Compare', get_permalink( $page_ids['compare'] ) );
	panforge_core_demo_menu( 'Panforge category bar', 'primary', $primary );
	panforge_core_demo_menu(
		'Panforge help',
		'footer',
		array(
			array( 'Shipping & delivery', get_permalink( $shipping_id ) ),
			array( 'Track your order', get_permalink( $page_ids['order-status'] ) ),
			array( 'Pricing & Keep Sharp', get_permalink( $page_ids['pricing'] ) ),
			array( 'Cook reviews', get_permalink( $page_ids['reviews'] ) ),
			array( 'Compare tools', get_permalink( $page_ids['compare'] ) ),
			array( 'Our makers', get_permalink( $sourcing_id ) ),
		)
	);

	// Store settings.
	foreach ( panforge_core_email_brand_options() as $option => $value ) {
		update_option( $option, $value );
	}
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	if ( ! get_option( 'blogdescription' ) || 'Just another WordPress site' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Specialty kitchen tools, chosen and sharpened by cooks' );
	}

	// Product photos, department thumbnails and journal covers.
	$created['images'] = panforge_core_demo_assign_images();
	flush_rewrite_rules();

	update_option(
		'panforge_demo_log',
		array(
			'date'    => current_time( 'mysql' ),
			/* translators: 1: products, 2: reviews, 3: pages, 4: images */
			'summary' => sprintf( __( '%1$d products, %2$d reviews, %3$d landing pages and %4$d images added', 'panforge-core' ), $created['products'], $created['reviews'], $created['pages'], $created['images'] ),
		),
		false
	);
}
