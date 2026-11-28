<?php
/**
 * Starter content used by fableboard_core_setup_store(). Loaded only when setup runs.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a block-markup product description.
 */
function fableboard_demo_description( $intro, $how, array $box ) {
	$items = '';
	foreach ( $box as $item ) {
		$items .= '<li>' . esc_html( $item ) . '</li>';
	}
	return "<!-- wp:paragraph --><p>" . esc_html( $intro ) . "</p><!-- /wp:paragraph -->\n\n"
		. "<!-- wp:heading {\"level\":3} --><h3 class=\"wp-block-heading\">How it plays</h3><!-- /wp:heading -->\n\n"
		. "<!-- wp:paragraph --><p>" . esc_html( $how ) . "</p><!-- /wp:paragraph -->\n\n"
		. "<!-- wp:heading {\"level\":3} --><h3 class=\"wp-block-heading\">In the box</h3><!-- /wp:heading -->\n\n"
		. "<!-- wp:list --><ul class=\"wp-block-list\">$items</ul><!-- /wp:list -->";
}

/**
 * Per-SKU product extras: description, artwork colours [bg, box, arch], tagline, dimensions.
 */
function fableboard_demo_games() {
	return array(
		'FB-001' => array(
			'colors' => array( 'c7ddc6', 'e36f56', 'f2c653' ), 'tagline' => 'A woodland of tricks', 'featured' => true, 'sales' => 41,
			'weight' => '1.4', 'size' => array( '11', '11', '3' ),
			'description' => fableboard_demo_description(
				'Moss & Myth drops you into an enchanted forest where every glade hides a spirit with its own agenda. Grow the woods, court the spirits and make sure the forest remembers your name.',
				'Each turn you place a forest tile and either plant a sapling or summon a spirit. Spirits score in odd, delightful ways — the Owl loves quiet clearings, the Fox wants to be next to everyone — so the board becomes a puzzle you build together and compete over.',
				array( '72 forest tiles', '24 wooden spirit tokens', '4 player boards', 'Score pad and illustrated rulebook' )
			),
		),
		'FB-002' => array(
			'colors' => array( 'f3e2b8', 'aab6df', 'f2c9b6' ), 'tagline' => 'Castles, farms, windmills', 'featured' => true, 'sales' => 37,
			'weight' => '1.2', 'size' => array( '10', '10', '3' ),
			'description' => fableboard_demo_description(
				'Little Kingdoms is a cosy tile-laying game about building the tiniest, happiest realm in the land. It is quick to teach, lovely to look at and just competitive enough.',
				'Draft a tile, add it to your kingdom and watch the windmills, farms and castles line up into scoring patterns. A full game takes about half an hour and works brilliantly with mixed ages.',
				array( '90 kingdom tiles', '5 castle meeples', '20 wooden coins', 'Rulebook and quick-start card' )
			),
		),
		'FB-003' => array(
			'colors' => array( 'd4d4ed', 'f2c653', 'e36f56' ), 'tagline' => 'Haggle by lantern light', 'sales' => 22,
			'weight' => '1.6', 'size' => array( '12', '12', '3' ),
			'description' => fableboard_demo_description(
				'Night Market is a lively trading game set in a lantern-lit bazaar. Strike deals, bluff about what you are carrying and build the stall everyone wants to visit.',
				'Every round players secretly choose goods to bring to market, then open trading begins. Promises are binding only if you shake on them — everything else is fair game. Great for groups who enjoy table talk.',
				array( '120 goods cards', '6 stall boards', '60 lantern coins', 'Sand timer and rulebook' )
			),
		),
		'FB-004' => array(
			'colors' => array( 'f2c9b6', 'acd29c', 'aab6df' ), 'tagline' => 'Pocket-sized planets', 'featured' => true, 'sales' => 29,
			'weight' => '0.6', 'size' => array( '7', '5', '2' ),
			'description' => fableboard_demo_description(
				'Small Worlds is a gentle puzzle about tending a handful of tiny planets. It is calm, clever and plays solo just as well as with friends.',
				'Roll the shared dice, pick one and place its terrain on any of your planets. Balance oceans, forests and cities to complete planet goals. Twenty-five minutes, endless variety.',
				array( '4 planet boards', '8 custom dice', '40 goal cards', 'Solo campaign booklet' )
			),
		),
		'FB-005' => array(
			'colors' => array( 'e3dcd3', 'f2c653', 'aab6df' ), 'tagline' => 'Light against shadow', 'sales' => 18,
			'weight' => '0.8', 'size' => array( '9', '6', '2' ),
			'description' => fableboard_demo_description(
				'Lantern Duel is a tense two-player battle of light and shadow on a fold-out board. Easy to learn, very hard to put down.',
				'One player guards the lanterns, the other creeps through the dark. Each turn you play a card to move, reveal or hide — and every card you play hands your opponent information.',
				array( 'Fold-out game board', '30 action cards', '8 lantern pieces', '2 player screens' )
			),
		),
		'FB-006' => array(
			'colors' => array( 'c4dccc', 'aab6df', 'f3d07d' ), 'tagline' => 'Keep the lighthouse lit', 'featured' => true, 'sales' => 26,
			'weight' => '2.1', 'size' => array( '12', '12', '4' ),
			'description' => fableboard_demo_description(
				'Harbour Lights is our favourite medium-weight strategy game of the year. Schedule ships, manage the docks and keep the lighthouse burning through stormy nights.',
				'Worker placement meets logistics: send dockhands to load cargo, repair the light or bid for berths. Storms arrive on a timer, so plans that look perfect at dusk may sink by midnight.',
				array( 'Double-sided harbour board', '40 wooden workers', '60 cargo cubes', 'Storm deck, 4 player boards, rulebook' )
			),
		),
		'FB-007' => array(
			'colors' => array( 'f3d07d', 'e36f56', 'c7ddc6' ), 'tagline' => 'Words, laughs, snacks', 'sales' => 33,
			'weight' => '0.5', 'size' => array( '6', '4', '2' ),
			'description' => fableboard_demo_description(
				'Word Picnic is a fast party game of silly word associations. It plays up to eight people and is guaranteed to get the quiet ones talking.',
				'Flip a picnic card, then everyone writes the first word that comes to mind. Match with exactly one other player to score. Rounds take a minute; the arguments last all night.',
				array( '200 picnic cards', '8 dry-wipe boards and pens', 'Score track' )
			),
		),
		'FB-008' => array(
			'colors' => array( 'aab6df', 'f2c9b6', 'c4dccc' ), 'tagline' => 'Crabs, currents, cunning', 'sales' => 14,
			'weight' => '0.7', 'size' => array( '8', '6', '2' ),
			'description' => fableboard_demo_description(
				'Tidepool Tactics is a clever two-player duel along the shoreline. Crabs scuttle, currents shift and one good move can turn the tide.',
				'Move your creatures across a modular tidepool, using currents to push pieces around. Capture three of your opponent’s shells before the tide comes in.',
				array( '16 tidepool tiles', '12 creature pieces', '6 shell tokens', 'Tide tracker' )
			),
		),
		'FB-009' => array(
			'colors' => array( 'f2c9b6', 'acd29c', 'f3d07d' ), 'tagline' => 'Bees welcome', 'sales' => 24,
			'weight' => '1.3', 'size' => array( '11', '11', '3' ),
			'description' => fableboard_demo_description(
				'Meadow Builders is a sunny family game about planting flowers, welcoming bees and building the liveliest meadow in the valley.',
				'Pick flower cards from the river, plant them in your meadow and attract visitors who reward clever layouts. Friendly, colourful and perfect for younger players stepping up to “real” games.',
				array( '108 flower cards', '30 wooden bee tokens', '4 meadow boards', 'Rulebook' )
			),
		),
		'FB-010' => array(
			'colors' => array( 'd1d0e8', 'f3d07d', 'e36f56' ), 'tagline' => 'Every promise costs', 'sales' => 12,
			'weight' => '2.4', 'size' => array( '12', '12', '4' ),
			'description' => fableboard_demo_description(
				'Clockwork Council is a deep game of politics in a city of gears. Win votes, keep promises (or don’t) and steer the council before the great clock strikes.',
				'Spend influence to pass laws, each of which rewires the city’s clockwork engine. A solo mode with an automated rival councillor is included.',
				array( 'Clockwork city board', '4 influence decks', '80 wooden gears', 'Solo rival deck and rulebook' )
			),
		),
		'FB-011' => array(
			'colors' => array( 'f3e2b8', 'd4d4ed', 'e36f56' ), 'tagline' => 'One thief, many alibis', 'sales' => 30,
			'weight' => '0.6', 'size' => array( '7', '5', '2' ),
			'description' => fableboard_demo_description(
				'Guess Who Stole It is a quick deduction party game: one secret thief, lots of shaky alibis and a clock that keeps ticking.',
				'Everyone gets a secret role card. Ask questions, compare alibis and vote before time runs out. The thief wins by staying hidden — or by framing someone else.',
				array( '7 role decks', '50 alibi cards', 'Sand timer', 'Voting tokens' )
			),
		),
		'FB-012' => array(
			'colors' => array( 'c7ddc6', 'f8f3e9', 'aab6df' ), 'tagline' => 'Fold, sail, race', 'sales' => 19,
			'weight' => '0.3', 'size' => array( '5', '4', '1' ),
			'description' => fableboard_demo_description(
				'Paper Ships is a pocket-sized card duel about folding and racing tiny fleets. Fifteen minutes, endlessly replayable and fits in a coat pocket.',
				'Play cards to fold new ships or catch the wind with the ones you have. First fleet to round the lighthouse wins. A perfect café or travel game.',
				array( '54 fleet cards', '2 harbour cards', 'Rules sheet' )
			),
		),
	);
}

function fableboard_demo_category_descriptions() {
	return array(
		'strategy-games'   => 'Meaty, satisfying games for players who love a plan coming together.',
		'party-games'      => 'Big groups, quick rules, loud laughter. Games that get everyone talking.',
		'two-player-games' => 'Head-to-head duels for date nights, siblings and best friends.',
		'family-games'     => 'Easy to teach, fun for every age and lovely on the table.',
	);
}

/**
 * Reviews per SKU: [author, rating, text].
 */
function fableboard_demo_reviews() {
	return array(
		'FB-001' => array(
			array( 'Priya S.', 5, 'Gorgeous tiles and the spirit scoring is so clever. Our new Friday game.' ),
			array( 'Tom H.', 5, 'Teaches in ten minutes and still feels different every time we play.' ),
			array( 'Alex M.', 4, 'Lovely game. A little long with four first-timers, but worth it.' ),
		),
		'FB-002' => array(
			array( 'Dana K.', 5, 'My kids (8 and 11) and my parents all loved it. That never happens!' ),
			array( 'Leo R.', 4, 'Cosy and quick. The castle meeples are adorable.' ),
		),
		'FB-004' => array(
			array( 'Hannah W.', 5, 'The solo campaign is brilliant. Small box, big game.' ),
			array( 'Marcus J.', 5, 'Calm, thinky and pretty. Exactly what I wanted.' ),
		),
		'FB-006' => array(
			array( 'Sofia L.', 5, 'The storm timer makes every round tense. Best strategy game we own.' ),
			array( 'Ben C.', 4, 'Rules took a game to click, then it was fantastic.' ),
		),
		'FB-007' => array(
			array( 'Jamie R.', 5, 'Played it at a birthday with ten people — tears of laughter.' ),
		),
		'FB-011' => array(
			array( 'Noor A.', 4, 'Great with six. The framing rule creates some wonderful moments.' ),
		),
	);
}

/**
 * Stories (blog posts) keyed by slug.
 */
function fableboard_demo_posts() {
	return array(
		'five-games-for-mixed-tables' => array(
			'title'         => 'Five excellent games for a table of mixed tastes',
			'eyebrow'       => 'Game night guide',
			'category'      => 'game-night-guides',
			'category_name' => 'Game night guides',
			'date'          => '-20 days',
			'colors'        => array( 'f1ceb9', 'f2c653', 'aab6df' ),
			'excerpt'       => 'One friend wants strategy, another wants laughs, someone just wants snacks. These five games keep everyone happy.',
			'content'       => "<!-- wp:paragraph --><p>Not everyone wants the same thing from game night. Some players love a long-term plan, others want a quick laugh and a few just want to chat while they play. These five games bridge the gap.</p><!-- /wp:paragraph -->\n\n<!-- wp:heading --><h2 class=\"wp-block-heading\">1. Little Kingdoms</h2><!-- /wp:heading -->\n\n<!-- wp:paragraph --><p>Tile-laying with just enough choice to keep planners busy and short enough turns that nobody waits around.</p><!-- /wp:paragraph -->\n\n<!-- wp:heading --><h2 class=\"wp-block-heading\">2. Word Picnic</h2><!-- /wp:heading -->\n\n<!-- wp:paragraph --><p>The best warm-up we know. Everyone plays at once, so there is no downtime and no one is left out.</p><!-- /wp:paragraph -->\n\n<!-- wp:heading --><h2 class=\"wp-block-heading\">3. Moss &amp; Myth</h2><!-- /wp:heading -->\n\n<!-- wp:paragraph --><p>Beautiful enough to win over sceptics, deep enough for the strategists. The spirit scoring rewards both careful planning and happy accidents.</p><!-- /wp:paragraph -->\n\n<!-- wp:heading --><h2 class=\"wp-block-heading\">4. Guess Who Stole It</h2><!-- /wp:heading -->\n\n<!-- wp:paragraph --><p>Social deduction without the hurt feelings: rounds are short and the framing rule keeps it playful.</p><!-- /wp:paragraph -->\n\n<!-- wp:heading --><h2 class=\"wp-block-heading\">5. Meadow Builders</h2><!-- /wp:heading -->\n\n<!-- wp:paragraph --><p>A gentle closer. Friendly enough for tired brains at the end of the night, satisfying enough to play twice.</p><!-- /wp:paragraph -->\n\n<!-- wp:paragraph --><p>Not sure which fits your group? Book a <a href=\"" . esc_url( home_url( "/game-table/" ) ) . "\">Game Table</a> and try them before you buy.</p><!-- /wp:paragraph -->",
		),
		'why-rulebooks-matter'        => array(
			'title'         => 'Why a well-made rulebook changes everything',
			'eyebrow'       => 'Maker spotlight',
			'category'      => 'maker-spotlights',
			'category_name' => 'Maker spotlights',
			'date'          => '-12 days',
			'colors'        => array( 'd1d0e8', 'e36f56', 'c7ddc6' ),
			'excerpt'       => 'The difference between playing tonight and putting the box back on the shelf is often the rulebook. Here is what good ones do.',
			'content'       => "<!-- wp:paragraph --><p>A clear rulebook is the difference between playing tonight and putting the box back on the shelf. We asked the small studios we stock what they have learned about writing rules people actually enjoy reading.</p><!-- /wp:paragraph -->\n\n<!-- wp:heading --><h2 class=\"wp-block-heading\">Start with the goal</h2><!-- /wp:heading -->\n\n<!-- wp:paragraph --><p>The best rulebooks tell you how to win on page one. Every rule that follows then has a reason to exist, and players remember it.</p><!-- /wp:paragraph -->\n\n<!-- wp:heading --><h2 class=\"wp-block-heading\">Teach with an example turn</h2><!-- /wp:heading -->\n\n<!-- wp:paragraph --><p>A fully illustrated first turn does more than five pages of edge cases. Many of our favourite games now ship with a quick-start card for exactly this reason.</p><!-- /wp:paragraph -->\n\n<!-- wp:heading --><h2 class=\"wp-block-heading\">Put the reference where you need it</h2><!-- /wp:heading -->\n\n<!-- wp:paragraph --><p>Player aids, an index and a back-page summary save a lot of flipping mid-game. When we review games for the shop, a good reference sheet earns real points.</p><!-- /wp:paragraph -->",
		),
		'teach-any-game-in-five-minutes' => array(
			'title'         => 'How to teach any board game in five minutes',
			'eyebrow'       => 'From the game room',
			'category'      => 'game-night-guides',
			'category_name' => 'Game night guides',
			'date'          => '-4 days',
			'colors'        => array( 'c4dccc', 'f3d07d', 'e36f56' ),
			'excerpt'       => 'Our game guides teach dozens of games a week at the Game Table. This is the five-step routine they swear by.',
			'content'       => "<!-- wp:paragraph --><p>Our game guides teach dozens of games every week at the Game Table. Here is the routine they use to get a table playing in five minutes flat.</p><!-- /wp:paragraph -->\n\n<!-- wp:list {\"ordered\":true} --><ol class=\"wp-block-list\"><li><strong>Theme first.</strong> One sentence about who you are and what you are trying to do.</li><li><strong>How to win.</strong> Say it plainly before anything else.</li><li><strong>A turn, out loud.</strong> Take an example turn with real pieces.</li><li><strong>Skip the edge cases.</strong> Explain them when they come up.</li><li><strong>Play a practice round.</strong> Promise everyone it does not count.</li></ol><!-- /wp:list -->\n\n<!-- wp:paragraph --><p>Want to watch it in action? Book a table and ask for a guided pick.</p><!-- /wp:paragraph -->",
		),
	);
}

/**
 * Page content for policy and info pages.
 */
function fableboard_demo_page_content() {
	$p = static fn( $t ) => '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->' . "\n\n";
	$h = static fn( $t ) => '<!-- wp:heading --><h2 class="wp-block-heading">' . $t . '</h2><!-- /wp:heading -->' . "\n\n";

	return array(
		'privacy'    => $p( 'Fableboard Game Shop (“we”) runs this website and our shop at 214 Meeple Lane, Oakland, CA. This page explains what we collect and why.' )
			. $h( 'What we collect' )
			. $p( 'When you order, we collect your name, email, phone, billing and shipping address so we can process payment and deliver your games. When you book a Game Table, send us a message or join our newsletter, we store the details you enter in that form.' )
			. $h( 'How we use it' )
			. $p( 'We use your details only to fulfil orders, reply to you, manage table bookings and — if you opted in — send our monthly Game Night Letter. We never sell your data.' )
			. $h( 'Cookies' )
			. $p( 'We use essential cookies to keep your cart and account working. If you leave a comment or review, your name and email may be stored in a cookie for convenience.' )
			. $h( 'Your choices' )
			. $p( 'You can unsubscribe from emails with the link in every message, and you can ask us to export or delete your data at any time by contacting us. Order records are kept for seven years for tax purposes.' ),
		'returns'    => $p( 'We want every game to earn its place on your table.' )
			. $h( 'Returns' )
			. $p( 'Unopened games can be returned within 30 days of delivery for a full refund. Start a return from your account or the contact page, and we will email you a prepaid label for US orders.' )
			. $h( 'Missing or damaged pieces' )
			. $p( 'Opened a game and something is missing or broken? Tell us within 60 days with a photo and we will replace the part with the publisher — or the whole game if we cannot.' )
			. $h( 'Refunds' )
			. $p( 'Refunds go back to your original payment method within 5 business days of the return arriving. Game Table store credit cannot be exchanged for cash.' ),
		'terms'      => $p( 'These terms apply to purchases from Fableboard Game Shop and bookings of our Game Table.' )
			. $h( 'Orders and pricing' )
			. $p( 'All prices are in US dollars. We confirm every order by email. If an item is out of stock after you order, we will offer a replacement or a full refund.' )
			. $h( 'Shipping' )
			. $p( 'We ship within two business days. US orders over $60 ship free; smaller US orders ship for a flat $6.95. Canada and international rates are shown at checkout. You can also pick up from the shop.' )
			. $h( 'Game Table bookings' )
			. $p( 'Table requests are confirmed by email. Sessions are 90 minutes for 2–6 people and include $10 in store credit valid that day. Please let us know at least 24 hours ahead if you need to cancel.' )
			. $h( 'Returns' )
			. $p( 'See our <a href="' . esc_url( home_url( '/refund-returns/' ) ) . '">refund and returns policy</a>.' ),
		'track'      => $p( 'Enter your order number and the email you used at checkout to see where your games are.' )
			. "<!-- wp:shortcode -->[woocommerce_order_tracking]<!-- /wp:shortcode -->\n\n"
			. $p( 'Have an account? <a href="' . esc_url( home_url( '/my-account/orders/' ) ) . '">View all your orders</a>.' ),
		'contact'    => $p( 'Questions about a game, an order or a table booking? Send us a note and a game guide will reply within one business day — or visit us in person.' )
			. "<!-- wp:columns --><div class=\"wp-block-columns\"><!-- wp:column --><div class=\"wp-block-column\">"
			. '<!-- wp:paragraph --><p><strong>Shop</strong><br>214 Meeple Lane<br>Oakland, CA 94612</p><!-- /wp:paragraph -->'
			. '</div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column">'
			. '<!-- wp:paragraph --><p><strong>Hours</strong><br>Wed–Fri 11am–8pm<br>Sat–Sun 10am–8pm</p><!-- /wp:paragraph -->'
			. '</div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column">'
			. '<!-- wp:paragraph --><p><strong>Email</strong><br><a href="mailto:hello@example.com">hello@example.com</a></p><!-- /wp:paragraph -->'
			. "</div><!-- /wp:column --></div><!-- /wp:columns -->\n\n"
			. "<!-- wp:shortcode -->[fableboard_contact]<!-- /wp:shortcode -->",
		'game_table' => $p( 'Reserve our in-store game table for a low-key afternoon, a big birthday, or a guided “what should we play?” session with our game guides.' )
			. '<!-- wp:html --><ul class="fb-steps"><li><b>90 minutes</b><span>A full session with the table to yourselves.</span></li><li><b>2–6 people</b><span>Bring friends, family or the whole team.</span></li><li><b>$10 credit</b><span>Spend it on any game you fall for.</span></li><li><b>Wed–Sun</b><span>Sessions at noon, 2pm, 4pm and 6pm.</span></li></ul><!-- /wp:html -->' . "\n\n"
			. $h( 'Request a table' )
			. "<!-- wp:shortcode -->[fableboard_table_booking]<!-- /wp:shortcode -->",
		'shipping'   => $h( 'Shipping' )
			. $p( 'Orders over $60 ship free within the US. Smaller US orders ship for a flat $6.95 (3–5 business days). Canada is $14.95 and international tracked shipping is $24.95. Most orders leave our shop within two business days.' )
			. $p( 'Local? Choose “Pick up at the shop” at checkout and collect from 214 Meeple Lane, Oakland.' )
			. $h( 'Returns' )
			. $p( 'Changed your mind? Unopened games can be returned within 30 days for a full refund. Missing pieces in a new game? Tell us and we will sort it out with the publisher. Read the full <a href="' . esc_url( home_url( '/refund-returns/' ) ) . '">returns policy</a>.' ),
	);
}
