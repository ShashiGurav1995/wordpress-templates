<?php
/**
 * Demo content for one-click setup: categories, occasions, Say formats, products, review text,
 * pages and journal posts. All copy is original to this template.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product categories (by kind of object).
 *
 * @return array slug => [ name, description ]
 */
function sayhold_demo_categories() {
	return array(
		'wood-stone'     => array( 'Wood & Stone', 'Walnut boards, turned dishes, coasters and river stones, made by Fernway Woodshop and Tidestone Studio. Heavy enough to keep on a shelf for decades, with the tag set flush into the underside.' ),
		'ceramics'       => array( 'Ceramics', 'Hand-glazed dishes, trinket boxes and ornaments from Kilnhouse Ceramics in Portland. Each one is thrown, glazed and fired in small batches, then fitted with a tap tag under the foot.' ),
		'books-paper'    => array( 'Books & Paper', 'Linen albums, guest books, letters, prints and postcards from Bindery Row and Little Ledger Press. Paper you can hold, with pages that play.' ),
		'keepsake-boxes' => array( 'Keepsake Boxes', 'Wooden chests and boxes for first-year treasures and family keepsakes. The lid carries the engraving and the tag, so the box plays its story before you open it.' ),
		'small-tokens'   => array( 'Small Tokens', 'Key tags, bookmarks and other everyday things that go everywhere with someone, each one carrying a voice note or video.' ),
	);
}

/**
 * Occasions and Say formats.
 *
 * @return array taxonomy => [ slug => [ name, seo title, description, image key ] ]
 */
function sayhold_demo_terms() {
	return array(
		'sh_occasion' => array(
			'wedding'       => array( 'Wedding', 'Personalised wedding gifts with a video message inside', 'Vow dishes, guest voice books and framed song prints for the couple, the wedding party and the parents. Record your vows, a toast or every guest\'s voice, and keep it on the piece itself. Every wedding gift is proofed before it is made and can be engraved with names and the date.', 'guestwrite' ),
			'anniversary'   => array( 'Anniversary', 'Anniversary gifts that play your voice', 'Gifts for a first, tenth or fortieth anniversary that hold a voice note, your song or a video of the two of you. Engrave the date on walnut, ceramic or linen and tap it to hear why it still matters.', 'heartbox' ),
			'birthday'      => array( 'Birthday', 'Personalised birthday gifts with a recorded message', 'Birthday gifts that say "happy birthday" in your own voice, every time they are tapped: mixtape coasters, key tags, bookmarks and boards for any age.', 'coasters' ),
			'new-baby'      => array( 'New baby', 'New baby keepsakes with voice notes from family', 'Keepsake chests, ornaments and bedtime books that hold the voices of grandparents, aunts and friends. Add a note now and another every birthday.', 'baby' ),
			'memorial'      => array( 'Memorial', 'Memorial keepsakes with a recorded tribute', 'River stones and story albums that keep a voice, a video tribute or a gathering of memories. We take extra care with memorial orders, and our studio can help you collect recordings from family.', 'stone' ),
			'graduation'    => array( 'Graduation', 'Graduation gifts with timed letters and video messages', 'Open-when letters, bookmarks and albums for graduates. Lock messages until the first day of the new job or the first night away from home.', 'letters' ),
			'long-distance' => array( 'Long distance', 'Long-distance gifts that say what you would say in person', 'For partners, parents and friends who live far away: a key tag, a bedtime book or a set of letters that plays your voice when they miss you.', 'keys2' ),
			'thank-you'     => array( 'Thank you', 'Thank-you gifts for teachers, teams and helpers', 'Small, useful thank-you gifts with a message from the whole class or team. Team pricing applies from ten pieces.', 'bookmark' ),
			'holidays'      => array( 'Holidays', 'Holiday gifts and ornaments with a message inside', 'Ornaments and family albums that come out once a year and play a new message each time. Order by early December for holiday delivery.', 'ornament' ),
		),
		'sh_format'   => array(
			'video-message' => array( 'Video message', 'Gifts with a video message inside', 'Record a video on your phone, or with us on a call, and the tag plays it. Up to the minutes listed on each piece, hosted for life.', '' ),
			'voice-note'    => array( 'Voice note', 'Gifts that play a voice note', 'The simplest and often the most moving: your voice saying exactly what you mean. Record it in the browser after checkout.', '' ),
			'playlist'      => array( 'Playlist', 'Gifts that play a playlist or your song', 'Link a Spotify or YouTube playlist, or the one song that matters, and the tag opens it with your note.', '' ),
			'photo-story'   => array( 'Photo story', 'Gifts with a photo story inside', 'A short slideshow or video of photos with your words, linked from YouTube, Vimeo or Google Photos.', '' ),
			'timed-letters' => array( 'Timed letters', 'Gifts with timed letters that unlock on a date', 'Messages that stay locked until the date you choose: a birthday, a first day or an anniversary years from now.', '' ),
		),
	);
}

/**
 * Studios.
 *
 * @return array key => [ name, place ]
 */
function sayhold_demo_studios() {
	return array(
		'fernway'    => array( 'Fernway Woodshop', 'Asheville, NC' ),
		'kilnhouse'  => array( 'Kilnhouse Ceramics', 'Portland, OR' ),
		'bindery'    => array( 'Bindery Row', 'Providence, RI' ),
		'ledger'     => array( 'Little Ledger Press', 'Austin, TX' ),
		'copperline' => array( 'Copperline Metalworks', 'Pittsburgh, PA' ),
		'tidestone'  => array( 'Tidestone Studio', 'Duluth, MN' ),
	);
}

/**
 * Products.
 *
 * @return array[]
 */
function sayhold_demo_products() {
	return array(
		array(
			'sku' => 'SH-BOARD', 'name' => 'Walnut Say Board', 'price' => 68, 'cat' => 'wood-stone', 'img' => 'plaque', 'gallery' => array( 'coasters2' ),
			'occasions' => array( 'anniversary', 'birthday', 'thank-you', 'long-distance' ), 'formats' => array( 'voice-note', 'video-message' ),
			'short' => 'A square of oiled black walnut, engraved on the face, with a tap tag set into the back. Tap it and it plays your voice.',
			'desc' => 'Our first piece and still the one people buy most. Fernway Woodshop cuts each board from walnut offcuts left over from furniture work, sands it by hand and finishes it with plant-based oil. We engrave up to two lines on the face and set an NFC tag flush into the back, so any phone can open the Say page with a tap. A printed code on the back works for phones without NFC.',
			'meta' => array( 'shape' => 'board', 'studio' => 'fernway', 'material' => 'Black walnut offcut, oiled', 'size' => '15 × 15 × 2 cm', 'lead_days' => 5, 'engrave_lines' => 2, 'engrave_chars' => 22, 'finishes' => "Natural oil | 0\nCharcoal stain | 6\nWhite wash | 4", 'say_minutes' => 5, 'inbox' => "Engraved walnut board with a tap tag\nPrinted code on the back\nLinen pouch and a card that explains how to tap", 'indigital' => "Your voice note or video (up to 5 minutes)\nYour note and who it is from\nOptional reveal date and recipient email", 'eco' => 'FSC walnut offcuts · plant-based oil · plastic-free pack' ),
			'featured' => true, 'sales' => 140, 'reviews' => array( 5, 5, 4, 5, 5 ), 'weight' => 0.6,
		),
		array(
			'sku' => 'SH-MIXTAPE', 'name' => 'Mixtape Coaster Set', 'price' => 46, 'cat' => 'wood-stone', 'img' => 'coasters', 'gallery' => array(),
			'occasions' => array( 'birthday', 'anniversary', 'long-distance' ), 'formats' => array( 'playlist' ),
			'short' => 'Four record-groove coasters, each with a tap tag that opens your playlist and the note that goes with it.',
			'desc' => 'A set of four coasters turned with fine grooves like a record. Every coaster has a tap tag, so whichever one is on the table opens your playlist: the song from the first date, the road-trip song, the one you sing badly. Your note sits under the playlist.',
			'meta' => array( 'shape' => 'disc', 'studio' => 'fernway', 'material' => 'Walnut or maple, food-safe finish', 'size' => '4 × 10 cm diameter', 'lead_days' => 4, 'engrave_lines' => 1, 'engrave_chars' => 18, 'finishes' => "Walnut | 0\nMaple | 0", 'say_minutes' => 30, 'inbox' => "Four grooved coasters, each with a tap tag\nCork backing\nGift sleeve", 'indigital' => "Your Spotify or YouTube playlist\nYour note and who it is from", 'eco' => 'FSC hardwood · cork from recycled stoppers · plastic-free pack' ),
			'featured' => true, 'sales' => 120, 'reviews' => array( 5, 4, 5, 5 ), 'weight' => 0.5,
		),
		array(
			'sku' => 'SH-DISH-W', 'name' => 'Turned Bedside Dish', 'price' => 54, 'cat' => 'wood-stone', 'img' => 'coasters2', 'gallery' => array( 'plaque' ),
			'occasions' => array( 'anniversary', 'wedding', 'birthday' ), 'formats' => array( 'voice-note' ),
			'short' => 'A shallow turned walnut dish for rings and watches, with a voice note that plays when you tap the rim.',
			'desc' => 'Turned on the lathe from a single piece of walnut, this dish lives on a bedside table and holds the things you take off at night. Engrave a word or a date on the rim and record something to hear at the end of the day.',
			'meta' => array( 'shape' => 'dish', 'studio' => 'fernway', 'material' => 'Black walnut, oiled', 'size' => '16 cm diameter', 'lead_days' => 6, 'engrave_lines' => 1, 'engrave_chars' => 20, 'finishes' => "Natural oil | 0\nEbonised | 6", 'say_minutes' => 3, 'inbox' => "Turned walnut dish with a tap tag\nCare card", 'indigital' => "Your voice note (up to 3 minutes)\nYour note", 'eco' => 'FSC walnut · plant-based oil · plastic-free pack' ),
			'featured' => false, 'sales' => 45, 'reviews' => array( 5, 4, 4 ), 'weight' => 0.4,
		),
		array(
			'sku' => 'SH-STONE', 'name' => 'River Stone Tribute', 'price' => 64, 'cat' => 'wood-stone', 'img' => 'stone', 'gallery' => array(),
			'occasions' => array( 'memorial' ), 'formats' => array( 'video-message', 'photo-story' ),
			'short' => 'A smooth river stone, engraved by hand, that opens a tribute: a video, photos and words from the people who loved them.',
			'desc' => 'Tidestone Studio picks each stone from the shore of Lake Superior, engraves it by hand and seals a small tag into the base. The Say page can hold a video tribute or a photo story, and you can add to it as family send recordings. Memorial orders get a call from our studio if you would like help gathering messages, at no cost.',
			'meta' => array( 'shape' => 'stone', 'studio' => 'tidestone', 'material' => 'Lake Superior basalt or granite', 'size' => 'About 9 × 7 cm (each stone is different)', 'lead_days' => 6, 'engrave_lines' => 2, 'engrave_chars' => 16, 'finishes' => "Grey basalt | 0\nPale granite | 0", 'say_minutes' => 10, 'inbox' => "Hand-engraved river stone with a sealed tag\nFelt base and a small linen bag", 'indigital' => "Video tribute or photo story (up to 10 minutes)\nWords from family\nAdd more recordings any time", 'eco' => 'Collected with permission · no plastic · recyclable box' ),
			'featured' => false, 'sales' => 60, 'reviews' => array( 5, 5, 5 ), 'weight' => 0.5,
		),
		array(
			'sku' => 'SH-VOWDISH', 'name' => 'Ceramic Vow Dish', 'price' => 42, 'cat' => 'ceramics', 'img' => 'tile', 'gallery' => array(),
			'occasions' => array( 'wedding', 'anniversary' ), 'formats' => array( 'video-message' ),
			'short' => 'A small hand-glazed ring dish with your names and date on the rim, and your vows on video when you tap it.',
			'desc' => 'Thrown and glazed at Kilnhouse Ceramics in Portland, each dish is a little different. Use it for rings on the wedding day and on the dresser after. The tag sits under the foot; the Say page plays your vows, the first dance or a message from your wedding party.',
			'meta' => array( 'shape' => 'dish', 'studio' => 'kilnhouse', 'material' => 'Stoneware, food-safe glaze', 'size' => '11 cm diameter', 'lead_days' => 7, 'engrave_lines' => 2, 'engrave_chars' => 14, 'finishes' => "Cobalt glaze | 0\nSage glaze | 0\nSpeckled white | 0", 'say_minutes' => 5, 'inbox' => "Glazed stoneware ring dish with a tap tag\nWrapped in recycled paper", 'indigital' => "Vows or wedding video (up to 5 minutes)\nNames and date\nNote from the giver", 'eco' => 'Small-batch kiln firing · recycled paper wrap' ),
			'featured' => true, 'sales' => 90, 'reviews' => array( 5, 5, 4, 5 ), 'weight' => 0.4,
		),
		array(
			'sku' => 'SH-HEARTBOX', 'name' => 'Heart Trinket Box', 'price' => 38, 'cat' => 'ceramics', 'img' => 'heartbox', 'gallery' => array(),
			'occasions' => array( 'anniversary', 'birthday', 'thank-you' ), 'formats' => array( 'voice-note' ),
			'short' => 'A porcelain heart box with a hand-painted rose. Lift the lid for small things; tap it for your voice.',
			'desc' => 'A little porcelain box for earrings, notes or a lock of hair. The lid can carry one engraved word, and the tag inside plays a voice note. It is the piece people most often say made someone cry, in a good way.',
			'meta' => array( 'shape' => 'box', 'studio' => 'kilnhouse', 'material' => 'Porcelain, hand-painted', 'size' => '8 × 7 × 4 cm', 'lead_days' => 5, 'engrave_lines' => 1, 'engrave_chars' => 12, 'finishes' => '', 'say_minutes' => 3, 'inbox' => "Porcelain heart box with a tap tag\nGift box", 'indigital' => "Your voice note (up to 3 minutes)\nYour note", 'eco' => 'Lead-free glaze · plastic-free pack' ),
			'featured' => false, 'sales' => 75, 'reviews' => array( 5, 4, 5 ), 'weight' => 0.3,
		),
		array(
			'sku' => 'SH-ORNAMENT', 'name' => 'Glazed Tree Ornament', 'price' => 28, 'sale' => 24, 'cat' => 'ceramics', 'img' => 'ornament', 'gallery' => array(),
			'occasions' => array( 'holidays', 'new-baby' ), 'formats' => array( 'voice-note' ),
			'short' => 'A glazed ceramic tree for the mantel or the branch, with a new voice note each year. Re-record it every December.',
			'desc' => 'Comes out once a year, plays something new each time. Record a message for the family this year and a new one next year: the tag stays the same, only the message changes. A favourite first-Christmas gift for a new baby.',
			'meta' => array( 'shape' => 'ornament', 'studio' => 'kilnhouse', 'material' => 'Glazed stoneware', 'size' => '12 cm tall', 'lead_days' => 4, 'engrave_lines' => 2, 'engrave_chars' => 12, 'finishes' => "Forest green | 0\nSnow white | 0", 'say_minutes' => 2, 'inbox' => "Glazed ceramic tree with a tap tag\nRibbon loop\nGift box", 'indigital' => "This year's voice note (up to 2 minutes)\nRe-record it every year", 'eco' => 'Small-batch firing · recycled card box' ),
			'featured' => true, 'sales' => 210, 'reviews' => array( 5, 5, 4, 4, 5 ), 'weight' => 0.2,
		),
		array(
			'sku' => 'SH-CHEST', 'name' => 'First Year Keepsake Chest', 'price' => 89, 'cat' => 'keepsake-boxes', 'img' => 'babybox', 'gallery' => array( 'baby' ),
			'occasions' => array( 'new-baby' ), 'formats' => array( 'voice-note', 'photo-story', 'timed-letters' ),
			'short' => 'A small wooden chest for hospital bands, first shoes and the first lock of hair, with voice notes from the family and letters for later.',
			'desc' => 'Fernway builds each chest from reclaimed wood with brass corners. Engrave the name and birth date on the lid. The Say page collects voice notes from grandparents and friends, a photo story of the first year, and letters you lock until the child turns 18.',
			'meta' => array( 'shape' => 'box', 'studio' => 'fernway', 'material' => 'Reclaimed wood, brass fittings', 'size' => '20 × 14 × 12 cm', 'lead_days' => 7, 'engrave_lines' => 2, 'engrave_chars' => 18, 'finishes' => "Honey | 0\nDark walnut | 0", 'say_minutes' => 15, 'inbox' => "Wooden keepsake chest with a tap tag in the lid\nFabric lining\nTwo spare cards for family to write on", 'indigital' => "Voice notes from family (up to 15 minutes)\nA photo story of the first year\nLetters locked until a date you choose", 'eco' => 'Reclaimed wood · recycled brass · plastic-free pack' ),
			'featured' => true, 'sales' => 85, 'reviews' => array( 5, 5, 5, 4 ), 'weight' => 1.1,
		),
		array(
			'sku' => 'SH-ALBUM', 'name' => 'Linen Memory Album', 'price' => 96, 'cat' => 'books-paper', 'img' => 'book', 'gallery' => array(),
			'occasions' => array( 'wedding', 'graduation', 'birthday', 'anniversary' ), 'formats' => array( 'photo-story', 'video-message' ),
			'short' => 'A hand-bound linen album with 40 heavy pages for photos and notes, and a video or photo story behind the cover.',
			'desc' => 'Bindery Row sews each album by hand and covers it in washed linen. Foil-stamp a title on the cover. The tag sits inside the back board, so tapping the closed book opens the Say page: a video, a photo story, or both.',
			'meta' => array( 'shape' => 'book', 'studio' => 'bindery', 'material' => 'Washed linen, 300gsm recycled pages', 'size' => '25 × 25 cm, 40 pages', 'lead_days' => 8, 'engrave_lines' => 2, 'engrave_chars' => 24, 'finishes' => "Oat linen | 0\nClay linen | 0\nInk linen | 0", 'say_minutes' => 10, 'inbox' => "Hand-bound linen album with a tap tag in the back board\nGlassine interleaves\nPhoto corners", 'indigital' => "Video or photo story (up to 10 minutes)\nYour note on the first page", 'eco' => 'Recycled paper · water-based adhesive · plastic-free pack' ),
			'featured' => true, 'sales' => 70, 'reviews' => array( 5, 4, 5, 5 ), 'weight' => 1.2,
		),
		array(
			'sku' => 'SH-FAMILY', 'name' => 'Family Story Album', 'price' => 112, 'cat' => 'books-paper', 'img' => 'book2', 'gallery' => array(),
			'occasions' => array( 'memorial', 'anniversary', 'holidays' ), 'formats' => array( 'video-message', 'voice-note', 'photo-story' ),
			'short' => 'For old photographs and the stories behind them. Thirty minutes of recordings: a grandparent telling the stories, page by page.',
			'desc' => 'Our biggest album, made for family history. Mount the old prints, then record whoever knows the stories. The Say page can hold up to 30 minutes of recordings. If the storyteller is not comfortable with technology, book a free session and we will record them over the phone.',
			'meta' => array( 'shape' => 'book', 'studio' => 'bindery', 'material' => 'Bookcloth over board, archival pages', 'size' => '30 × 24 cm, 60 pages', 'lead_days' => 10, 'engrave_lines' => 2, 'engrave_chars' => 24, 'finishes' => "Forest bookcloth | 0\nBrick bookcloth | 0", 'say_minutes' => 30, 'inbox' => "Archival album with a tap tag\nPhoto corners and a white pencil", 'indigital' => "Up to 30 minutes of voice or video\nPhoto story\nSwap or update recordings any time", 'eco' => 'Archival acid-free paper · recycled board' ),
			'featured' => false, 'sales' => 30, 'reviews' => array( 5, 5 ), 'weight' => 1.6,
		),
		array(
			'sku' => 'SH-LETTERS', 'name' => 'Open-When Letter Bundle', 'price' => 59, 'cat' => 'books-paper', 'img' => 'letters', 'gallery' => array(),
			'occasions' => array( 'graduation', 'long-distance', 'birthday' ), 'formats' => array( 'timed-letters', 'video-message' ),
			'short' => 'Six letterpress "open when…" envelopes, plus a Say page that stays locked until the date you set.',
			'desc' => 'Little Ledger Press prints six envelopes and cards on cotton paper. You choose the "open when" lines (open when you start the new job, open when you miss home) and write the cards by hand. The bundle band carries a tap tag that opens your video message, locked until the date you choose.',
			'meta' => array( 'shape' => 'card', 'studio' => 'ledger', 'material' => 'Letterpress on cotton paper', 'size' => 'Six C6 envelopes and cards', 'lead_days' => 5, 'engrave_lines' => 1, 'engrave_chars' => 20, 'finishes' => '', 'say_minutes' => 10, 'inbox' => "Six letterpress envelopes and cards\nA tap tag in the bundle band\nTwine", 'indigital' => "A video or written message, locked until your chosen date\nRecipient email when it opens", 'eco' => 'Cotton rag paper · soy ink · plastic-free pack' ),
			'featured' => false, 'sales' => 66, 'reviews' => array( 5, 5, 4 ), 'weight' => 0.3,
		),
		array(
			'sku' => 'SH-POSTCARDS', 'name' => 'Postcard Story Set', 'price' => 34, 'cat' => 'books-paper', 'img' => 'postcards', 'gallery' => array(),
			'occasions' => array( 'long-distance', 'thank-you', 'birthday' ), 'formats' => array( 'photo-story' ),
			'short' => 'A tiny boxed set of printed postcards from your photos, with a photo story that plays from the box.',
			'desc' => 'Send us ten photos and we print them as a set of postcards in a matchbook-style box. The tag in the box opens a photo story with your captions. Good for a trip, a summer or a year apart.',
			'meta' => array( 'shape' => 'card', 'studio' => 'ledger', 'material' => 'Recycled card, matchbook box', 'size' => '10 postcards, 10 × 7 cm', 'lead_days' => 4, 'engrave_lines' => 0, 'engrave_chars' => 0, 'finishes' => '', 'say_minutes' => 3, 'inbox' => "Ten printed postcards\nMatchbook-style box with a tap tag", 'indigital' => "A photo story with your captions (up to 3 minutes)", 'eco' => '100% recycled card · soy ink' ),
			'featured' => false, 'sales' => 40, 'reviews' => array( 4, 5, 4 ), 'weight' => 0.2,
		),
		array(
			'sku' => 'SH-PRINT', 'name' => 'Framed Song Print', 'price' => 84, 'cat' => 'books-paper', 'img' => 'print', 'gallery' => array(),
			'occasions' => array( 'anniversary', 'wedding' ), 'formats' => array( 'playlist', 'video-message' ),
			'short' => 'Your song\'s lyrics or a line that matters, letterpress printed and framed. Tap the frame to play the song and your message.',
			'desc' => 'A quiet print for the wall: the words that matter, letterpress printed on cotton paper and framed in solid wood. The tag sits in the frame corner and opens the song and a video message, so the print plays the moment it was made for.',
			'meta' => array( 'shape' => 'print', 'studio' => 'ledger', 'material' => 'Cotton paper, solid wood frame', 'size' => 'A4 print in a 30 × 40 cm frame', 'lead_days' => 7, 'engrave_lines' => 2, 'engrave_chars' => 28, 'finishes' => "Oak frame | 0\nBlack frame | 0\nWalnut frame | 10", 'say_minutes' => 5, 'inbox' => "Letterpress print in a wooden frame with a tap tag\nWall fixings", 'indigital' => "Your song or playlist\nA video message (up to 5 minutes)", 'eco' => 'FSC frame · cotton rag paper · plastic-free pack' ),
			'featured' => true, 'sales' => 95, 'reviews' => array( 5, 5, 4, 5 ), 'weight' => 1.4,
		),
		array(
			'sku' => 'SH-GUESTBOOK', 'name' => 'Guest Voice Book', 'price' => 129, 'cat' => 'books-paper', 'img' => 'guestwrite', 'gallery' => array( 'guestbook' ),
			'occasions' => array( 'wedding' ), 'formats' => array( 'voice-note', 'video-message' ),
			'short' => 'A linen guest book plus a table card where guests leave voice messages. After the wedding, every message ends up behind the cover.',
			'desc' => 'Guests sign the book and follow the table card to leave a voice message. After the wedding our studio gathers every message onto the book\'s Say page, so tapping the cover plays up to two hours of your friends and family. Includes a free setup session.',
			'meta' => array( 'shape' => 'book', 'studio' => 'bindery', 'material' => 'Washed linen, cotton pages', 'size' => '23 × 23 cm, 80 pages', 'lead_days' => 10, 'engrave_lines' => 2, 'engrave_chars' => 24, 'finishes' => "Oat linen | 0\nSage linen | 0", 'say_minutes' => 120, 'inbox' => "Linen guest book with a tap tag\nTable card with guest instructions\nTwo pens", 'indigital' => "Up to 120 minutes of guest voice messages\nGuest names and the date", 'eco' => 'Recycled cotton paper · plastic-free pack' ),
			'featured' => true, 'sales' => 55, 'reviews' => array( 5, 5, 5 ), 'weight' => 1.0,
		),
		array(
			'sku' => 'SH-BEDTIME', 'name' => 'Bedtime Reader Book', 'price' => 36, 'cat' => 'books-paper', 'img' => 'recipe', 'gallery' => array(),
			'occasions' => array( 'new-baby', 'long-distance', 'birthday' ), 'formats' => array( 'voice-note' ),
			'short' => 'A cloth-bound blank storybook. A grandparent writes a story in it and records reading it aloud, so it can be read in their voice.',
			'desc' => 'For grandparents and parents who travel. Write a story (or copy out a favourite) in the cloth-bound book, then record yourself reading it. Tapping the book plays your reading, page by page, at bedtime.',
			'meta' => array( 'shape' => 'book', 'studio' => 'bindery', 'material' => 'Cloth-bound, cream pages', 'size' => '20 × 20 cm, 32 pages', 'lead_days' => 5, 'engrave_lines' => 1, 'engrave_chars' => 20, 'finishes' => "Navy cloth | 0\nRust cloth | 0", 'say_minutes' => 20, 'inbox' => "Cloth-bound blank storybook with a tap tag\nA soft pencil", 'indigital' => "Your reading (up to 20 minutes)\nA note for the child", 'eco' => 'Recycled paper · cotton cloth' ),
			'featured' => false, 'sales' => 50, 'reviews' => array( 5, 4, 5 ), 'weight' => 0.5,
		),
		array(
			'sku' => 'SH-KEYTAG', 'name' => 'Brass Key Tag', 'price' => 32, 'cat' => 'small-tokens', 'img' => 'keys2', 'gallery' => array(),
			'occasions' => array( 'long-distance', 'birthday', 'thank-you' ), 'formats' => array( 'voice-note' ),
			'short' => 'A solid brass key tag that gets better with age. Tap it for a voice note: for a new home, a first car or a long trip.',
			'desc' => 'Copperline cuts each tag from solid brass and stamps it by hand. The tag carries a small sealed chip and a code on the back. It goes on the keys and goes everywhere, which is the point.',
			'meta' => array( 'shape' => 'tag', 'studio' => 'copperline', 'material' => 'Solid brass, sealed chip', 'size' => '6 × 2.5 cm', 'lead_days' => 3, 'engrave_lines' => 2, 'engrave_chars' => 10, 'finishes' => "Raw brass | 0\nBlackened | 4", 'say_minutes' => 2, 'inbox' => "Hand-stamped brass key tag with a split ring\nCard sleeve", 'indigital' => "Your voice note (up to 2 minutes)", 'eco' => 'Recycled brass · card sleeve, no plastic' ),
			'featured' => false, 'sales' => 100, 'reviews' => array( 5, 4, 4, 5 ), 'weight' => 0.05,
		),
		array(
			'sku' => 'SH-BOOKMARK', 'name' => 'Leather Say Bookmark', 'price' => 26, 'cat' => 'small-tokens', 'img' => 'bookmark', 'gallery' => array(),
			'occasions' => array( 'graduation', 'thank-you' ), 'formats' => array( 'voice-note', 'video-message' ),
			'short' => 'A vegetable-tanned leather bookmark with a short message inside. A thank-you that gets used every day.',
			'desc' => 'Cut and stitched at Bindery Row from vegetable-tanned leather, with a slim tag between the layers. A good teacher gift: the whole class records a line each and we join them into one message.',
			'meta' => array( 'shape' => 'tag', 'studio' => 'bindery', 'material' => 'Vegetable-tanned leather', 'size' => '18 × 4 cm', 'lead_days' => 3, 'engrave_lines' => 1, 'engrave_chars' => 16, 'finishes' => "Tan | 0\nOxblood | 0\nBlack | 0", 'say_minutes' => 3, 'inbox' => "Stitched leather bookmark with a slim tag\nCard sleeve", 'indigital' => "Voice note or short video (up to 3 minutes)\nYour note", 'eco' => 'Vegetable-tanned leather · no plastic' ),
			'featured' => false, 'sales' => 80, 'reviews' => array( 5, 4, 5 ), 'weight' => 0.03,
		),
	);
}

/**
 * Review text by rating, and reviewer names.
 *
 * @return array
 */
function sayhold_demo_review_pool() {
	return array(
		5       => array(
			'My mum tapped it and heard my dad\'s voice. She keeps it by the bed now. I cannot thank the studio enough for the care they took.',
			'The proof email was really clear and they caught a typo in the date I had not noticed. Arrived early and looks better than the photos.',
			'Bought it for my partner\'s birthday. He thought it was just a nice coaster until he tapped it. Worth every penny.',
			'We recorded the message on a free session with the studio because I was nervous. They made it so easy.',
			'Beautiful piece. The tag works with both of our phones and the printed code is a nice backup for my grandad\'s old phone.',
			'I changed the recording twice after it arrived and the tag just kept working. Love that it is not a subscription.',
			'Ordered ten for my team as thank-you gifts and the team pricing kicked in automatically. Everyone loved them.',
		),
		4       => array(
			'Lovely quality. Took a day longer than the estimate, but they emailed me about it before I had to ask.',
			'Really pleased. I wish there were more finishes to choose from, but the one I picked is gorgeous.',
			'Great idea and well made. Recording the video took me a few goes, but the edit page made it easy to swap.',
			'Arrived well packed with no plastic. The engraving is crisp. Would have liked a slightly bigger size option.',
		),
		'names' => array( 'Priya N.', 'Marcus T.', 'Elena R.', 'Jonah W.', 'Aisha K.', 'Tom B.', 'Grace L.', 'Diego M.', 'Hannah S.', 'Olu A.', 'Sofia P.', 'Ben C.', 'Mei H.', 'Rachel D.', 'Sam O.', 'Leah F.' ),
	);
}

/**
 * Pages: key => [ title, slug, template, content, seo meta description ].
 *
 * @return array
 */
function sayhold_demo_pages() {
	return array(
		'home'         => array( 'Home', 'home', '', '', '' ),
		'journal'      => array( 'Journal', 'journal', '', '', 'Ideas for what to say, how to record it and which piece to choose, from the Sayhold studio.' ),
		'how'          => array( 'How it works', 'how-it-works', 'page-templates/template-how.php', sayhold_blocks( array( array( 'p', 'Every Sayhold gift has two halves: something to hold, made by one of our partner studios, and a Say page that opens when you tap it. Here is how an order goes from idea to doorstep.' ) ) ), 'How Sayhold personalised gifts work: choose a piece, add your video or voice note, approve a free proof, and we make it with a tap tag that plays your message for life.' ),
		'pricing'      => array( 'Pricing', 'pricing', 'page-templates/template-pricing.php', sayhold_blocks( array( array( 'p', 'One price for the piece and its Say page. No subscription, no hosting fees, no surprises at checkout. Here is exactly what is included and what costs extra.' ) ) ), 'Sayhold pricing: what every personalised gift includes, add-on prices, shipping costs, team and wedding discounts, and a price calculator.' ),
		'booking'      => array( 'Book a recording session', 'book-a-session', 'page-templates/template-booking.php', sayhold_blocks( array( array( 'p', 'Not sure what to say, or how to record it? Book a video call with our studio. We help you plan it, record it with you and put it on your Say page.' ) ) ), 'Book a free voice note coaching or video recording session with the Sayhold studio. Pick a time, and we record your personalised gift message with you over a call.' ),
		'reviews'      => array( 'Reviews', 'reviews', 'page-templates/template-reviews.php', sayhold_blocks( array( array( 'p', 'What customers say about their Sayhold pieces, the proofs, the making and the moment the tag was tapped.' ) ) ), 'Read customer reviews of Sayhold personalised gifts with video and voice messages: ratings by piece, verified owners and photos of the moment.' ),
		'compare'      => array( 'Compare', 'compare', 'page-templates/template-compare.php', sayhold_blocks( array( array( 'p', 'Choosing between a gift with a message inside and the other ways to send something personal? Here is an honest comparison, and a side-by-side view of any pieces you are considering.' ) ) ), 'Compare personalised gifts with a video message against engraved-only gifts, video greeting apps and digital photo frames, and compare Sayhold pieces side by side.' ),
		'order-status' => array( 'Order status', 'order-status', 'page-templates/template-order-status.php', sayhold_blocks( array( array( 'p', 'Enter your order number and the email you used at checkout to see where your piece is, approve your proof and open your Say pages.' ) ) ), 'Track your Sayhold order: proof, workshop, shipping and delivery, plus your Say page status.' ),
		'proof'        => array( 'Your proof', 'proof', '', sayhold_blocks( array( array( 'shortcode', '[sayhold_proof]' ) ) ), '' ),
		'about'        => array( 'About Sayhold', 'about', '', sayhold_blocks(
			array(
				array( 'p', 'Sayhold started with a voicemail. One of us kept an old phone in a drawer for six years because it held the last message from her grandmother. We wanted a better place to keep a voice: something you could hold, put on a shelf, hand to someone.' ),
				array( 'h2', 'Six studios, one tag' ),
				array( 'p', 'We do not run a factory. Every piece is made by one of six independent studios we work with: Fernway Woodshop in Asheville, Kilnhouse Ceramics in Portland, Bindery Row in Providence, Little Ledger Press in Austin, Copperline Metalworks in Pittsburgh and Tidestone Studio in Duluth. We pay them fairly, order in small batches and name them on every product page.' ),
				array( 'h2', 'Built to keep' ),
				array( 'p', 'A message that matters should outlast the gadget it was recorded on. Every Say page is hosted for life with no subscription. If a tag ever stops working, we send a replacement free. And you can re-record the message whenever you like.' ),
				array( 'h2', 'Lighter on the planet' ),
				array( 'p', 'We use offcuts, reclaimed and recycled materials where we can, ship in plastic-free packaging, and list the materials and packaging for every piece so you can decide for yourself.' ),
			)
		), 'The story behind Sayhold, the six independent studios that make our personalised gifts, and our promise to host every message for life.' ),
		'contact'      => array( 'Contact', 'contact', '', sayhold_blocks(
			array(
				array( 'p', 'A person at the studio answers every message, usually within one working day.' ),
				array( 'h2', 'Email' ),
				array( 'p', 'hello@sayhold.example — orders, proofs and anything else.' ),
				array( 'h2', 'Studio' ),
				array( 'p', '214 Larkspur Street, Portland, OR 97209. Open for collections by appointment, Monday to Friday.' ),
				array( 'h2', 'Already ordered?' ),
				array( 'p', 'Check progress, approve your proof and open your Say pages on the order status page.' ),
			)
		), 'Contact the Sayhold studio about orders, proofs, recording sessions or a custom piece.' ),
		'shipping'     => array( 'Shipping & returns', 'shipping-returns', '', sayhold_blocks(
			array(
				array( 'h2', 'When will it arrive?' ),
				array( 'p', 'Each product page shows a "ships by" date. Making starts when you approve your proof, and most pieces take 3 to 10 business days. Rush making takes 3 days off for a small fee.' ),
				array( 'h2', 'Shipping costs' ),
				array( 'p', 'Standard US shipping is $6.95 (3 to 5 days) and free on orders over $75. Express is $14.95 (1 to 2 days). International tracked shipping is $18.' ),
				array( 'h2', 'Returns' ),
				array( 'p', 'Personalised pieces are made for you, so we cannot take them back for a change of mind. If anything arrives damaged, the engraving does not match your approved proof, or a tag does not work, tell us within 30 days and we will remake or refund it.' ),
				array( 'h2', 'Tags for life' ),
				array( 'p', 'If a tag stops working at any point, we send a replacement free. Your Say page and its code stay the same.' ),
			)
		), 'Sayhold shipping times and costs, free US shipping over $75, and our returns and tag-for-life policy for personalised gifts.' ),
	);
}

/**
 * Journal posts.
 *
 * @return array[]
 */
function sayhold_demo_posts() {
	return array(
		array(
			'title' => 'How to record a voice note that does not feel awkward',
			'slug'  => 'record-a-voice-note',
			'img'   => 'plaque',
			'body'  => array(
				array( 'p', 'Most people freeze when they press record. That is normal. Here is the simple method our studio uses in every session.' ),
				array( 'h2', 'Write three lines, not a speech' ),
				array( 'p', 'Write down one memory, one thing you admire and one wish. Read them once, then put the paper down and say them in your own words.' ),
				array( 'h2', 'Record in a small, soft room' ),
				array( 'p', 'A bedroom or a parked car sounds better than a kitchen. Hold the phone a hand\'s width from your mouth.' ),
				array( 'h2', 'Keep the second take' ),
				array( 'p', 'The first take is a warm-up. The second is usually the one. Stop at three: perfect is not the goal, you are.' ),
			),
		),
		array(
			'title' => 'What to say in a memorial keepsake',
			'slug'  => 'what-to-say-memorial-keepsake',
			'img'   => 'stone',
			'body'  => array(
				array( 'p', 'A memorial keepsake does not need to sum up a life. It needs to bring one person back for a minute.' ),
				array( 'h2', 'Gather voices, not facts' ),
				array( 'p', 'Ask three or four people for one story each. Short, specific stories (the way she hummed while she cooked) hold more than a list of dates.' ),
				array( 'h2', 'Use their own voice if you can' ),
				array( 'p', 'Old voicemails and home videos can go on a Say page. Our studio can clean up the sound.' ),
				array( 'h2', 'Leave room to add more' ),
				array( 'p', 'A Say page can grow. Add recordings on anniversaries, or when a grandchild is old enough to say something.' ),
			),
		),
		array(
			'title' => 'Wedding guest voice books: a planning guide',
			'slug'  => 'wedding-guest-voice-book-guide',
			'img'   => 'guestwrite',
			'body'  => array(
				array( 'p', 'A guest voice book collects the voices of everyone at your wedding in one place you can tap. Here is how to plan it.' ),
				array( 'h2', 'Six weeks before' ),
				array( 'p', 'Order the book and book a free setup session. We agree how guests will leave messages and send a printable table card.' ),
				array( 'h2', 'On the day' ),
				array( 'p', 'Put the card by the book with a short prompt, such as "Tell us your best advice". Ask your host to mention it once during the evening.' ),
				array( 'h2', 'After the wedding' ),
				array( 'p', 'We gather every message onto the book\'s Say page within a week. Tap the cover and listen together.' ),
			),
		),
	);
}

/**
 * Build simple block markup.
 *
 * @param array $rows Each: [ type, text ] where type is p, h2 or shortcode.
 * @return string
 */
function sayhold_blocks( $rows ) {
	$out = '';
	foreach ( $rows as $r ) {
		list( $type, $text ) = $r;
		if ( 'h2' === $type ) {
			$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $text ) . "</h2>\n<!-- /wp:heading -->\n\n";
		} elseif ( 'shortcode' === $type ) {
			$out .= "<!-- wp:shortcode -->\n" . $text . "\n<!-- /wp:shortcode -->\n\n";
		} else {
			$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return $out;
}
