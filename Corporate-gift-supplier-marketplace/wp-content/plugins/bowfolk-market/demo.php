<?php
// Run from the WordPress root after activating Bowfolk Market.
if(PHP_SAPI!=='cli') exit;
require_once getcwd().'/wp-load.php';
if(!function_exists('bf_insert') || get_option('bf_seeded') || bf_posts('gift',['post_status'=>'any'])) exit("Requires an empty Bowfolk catalog.\n");
$shops=[
    ['Parcel & Pine','Portland, OR','We assemble small-batch welcome boxes in Portland. Choose your colors, include a team note and ship to one office or a list of home addresses.'],
    ['Stillwater Goods','Seattle, WA','Everyday reusable goods for teams on the go. We offer tone-on-tone printing and precise laser engraving on small runs.'],
    ['Petal Confections','Brooklyn, NY','Our pastry team hand-finishes each box and packs it to order. Ask us about custom sleeves and seasonal flavors.'],
    ['Fieldwork Studio','Austin, TX','A textile workshop specializing in screen printing and embroidery for offsites, launches and employee milestones.'],
    ['Forma Desk','Chicago, IL','Practical office gifts chosen for hybrid teams. We can match a brand palette across stationery and desk accessories.'],
    ['Quiet Ritual','Los Angeles, CA','A small collective making fragrant gifts for slower evenings. We pour candles and wrap each care package by hand.'],
];
foreach($shops as $k=>[$title,$location,$bio]){
    $user=wp_insert_user(['user_login'=>'bf_example_'.$k,'user_pass'=>wp_generate_password(38),'user_email'=>'studio'.$k.'@example.invalid','display_name'=>$title,'role'=>'bf_seller']);
    if(is_wp_error($user)) exit("Example user exists.\n");
    $shop=bf_insert('supplier',$title,$bio,['location'=>$location,'demo'=>1],'publish',$user);
    update_user_meta($user,'_bf_shop',$shop);
    $owners[$k]=[$shop,$user];
}
$gifts=[
    [0,'The Welcome Box','box',48,10,7,'Foil stamp & printed card','A first-day kit with a matte flask, hardbound journal, brass pen and a personal welcome card. We pack each set in kraft paper with a botanical accent.','Bestseller'],
    [1,'Alpine Insulated Bottle','bottle',24,25,10,'Laser engraving','A 20 oz double-wall bottle in sage or ivory with a stainless carry loop. Each price covers one bottle in your chosen color.',''],
    [2,'Artisan Truffle Collection','food',32,12,5,'Custom sleeve','Nine hand-finished truffles in a ribboned box. The assortment includes pistachio, raspberry and dark chocolate. Contains milk and nuts.','Top rated'],
    [3,'Everyday Canvas Tote','bag',18,50,14,'Screen printing','A structured cotton canvas tote with contrast handles and a reinforced base. Send a one-color illustration or company mark for the front panel.',''],
    [4,'Linen Journal & Pen','book',16,25,8,'Debossing','A deep blue cloth journal with lined pages, elastic closure and a brushed silver pen. Add a subtle debossed logo to the cover.',''],
    [4,'Pebble Bluetooth Speaker','tech',39,15,12,'Printed logo','A compact wireless speaker with soft woven mesh and a carry strap. Includes a charging cable and a recyclable paper carton.',''],
    [3,'Studio Crewneck','shirt',42,20,16,'Embroidery','A soft cotton crewneck available in oatmeal, clay and pine. Mix sizes in one order and add a small embroidered emblem at the chest.',''],
    [5,'Lavender & Cedar Candle','spa',22,15,6,'Custom label','A hand-poured soy candle in amber glass. Choose a welcome, birthday or thank-you message for the illustrated paper box.',''],
    [0,'Monday Morning Coffee Kit','box',36,10,7,'Printed insert','A speckled stoneware mug and whole bean coffee from a local roaster. We include a brewing guide with a message from your team.',''],
    [1,'Bamboo Desk Essentials','leaf',29,20,10,'Laser engraving','A cork pen pot, coaster pair and angled bamboo phone stand made for a small workspace. Stationery is for display only.',''],
    [3,'Commuter Laptop Backpack','bag',65,15,15,'Embroidery','A padded laptop sleeve, front zip pocket and adjustable straps make this charcoal daypack an easy choice for travel.',''],
    [5,'The Unwind Basket','spa',56,8,7,'Gift tag','A cotton hand towel, botanical soap and reed diffuser packed in a reusable woven basket. Finish the gift with a handwritten tag.','']
];
foreach($gifts as $i=>[$owner,$title,$category,$price,$minimum,$days,$branding,$body,$badge]){
    [$shop,$user]=$owners[$owner];
    bf_insert('gift',$title,$body,compact('shop','category','price','minimum','days','branding','badge')+['sample'=>$i+1],'publish',$user);
}
foreach([
    [0,5,'North Studio','The individual notes were beautifully printed. Our remote team all received their kits before orientation.'],
    [1,5,'Shore & Co.','The engraving looked sharp even with our small logo.'],
    [2,5,'Grove Events','The ribbon colors matched our event and every box arrived intact.'],
    [3,4,'Studio West','Thick canvas and clean printing. Allow an extra day for the color proof.'],
    [4,5,'Peak Planning','We added initials to each journal and the team caught a spelling error before printing.'],
    [5,5,'Vine House','The candles were packed with care and smelled wonderful.'],
    [0,5,'Port Works','It was easy to split our delivery between two offices.'],
    [1,4,'Flight Design','We liked the sage finish and the sturdy lids.'],
    [2,5,'Eastside','A good mix of flavors for our speakers and volunteers.'],
    [3,5,'Hedge Partners','The mixed sizes were labeled clearly for our retreat.']
] as [$owner,$stars,$name,$review]){
    $shop=$owners[$owner][0];
    bf_insert('review',$name,$review,compact('shop','stars')+['demo'=>1],'publish',1);
}
update_option('bf_seeded',1);
echo "Bowfolk demo ready.\n";