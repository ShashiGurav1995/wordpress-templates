<?php
// Optional sample data. Run from the WordPress root using PHP CLI.
if(PHP_SAPI!=='cli') exit;
require_once getcwd().'/wp-load.php';
if(!defined('LF_CATEGORIES') || get_option('lf_demo_loaded')) exit("Activate Lotfold Market first. Sample data can be loaded once.\n");
$companies=[
    ['Arcwell Supply','Austin, TX','Consumer electronics and office technology from retail range changes.'],
    ['Northloom Trading','Los Angeles, CA','Cotton basics and footwear from independent apparel production runs.'],
    ['Oak & Basin','Portland, OR','Housewares and tableware sourced from seasonal range changes.'],
    ['Forgeway Industrial','Chicago, IL','Trade tools and workshop equipment in case quantities.'],
    ['Forma Office','Seattle, WA','Furniture, lighting and stationery from office relocations.'],
    ['Aster Packaging','Newark, NJ','Cosmetic containers, mailers and packing materials from production overruns.']
];
$lots=[
    ['Wireless over-ear headphones',0,0,120,18.50,50,0,'Sona','Matte black Bluetooth headphones with padded ear cups. Twelve master cartons with ten individually boxed pairs each.'],
    ['Heavyweight cotton T-shirts',1,1,500,3.80,10,0,'Northloom','Blank 240 gsm crewnecks in four earth tones. Mixed sizes S through XL, sorted by color.'],
    ['Insulated steel water bottles',2,2,240,5.40,12,0,'Basin','Double-wall 24 oz bottles with screw caps. Four matte finishes, 60 of each.'],
    ['18V cordless drill kits',3,3,48,36,90,1,'Forgeway','Display stock with batteries and chargers. Each kit has been checked and repacked.'],
    ['Ergonomic mesh office chairs',4,4,36,58,180,3,'Forma','Black mesh task chairs with adjustable arms and lumbar support. Light wear on the bases. Collection preferred.'],
    ['Amber glass dropper bottles',5,5,1500,.55,1.25,0,'Aster','Empty 30 ml amber glass containers with black pipette caps. Packed in dividers.'],
    ['Kraft mailer boxes',6,5,2000,.42,1,0,'Aster','Flat-packed corrugated kraft mailers in bundles of 50. Interior size 10 × 8 × 3 inches.'],
    ['14-inch business laptops',0,0,25,225,600,2,'Arcwell','Matched silver notebooks with 16 GB memory and 512 GB storage. Tested, reset and supplied with power adapters.'],
    ['Speckled stoneware sets',2,2,96,12,28,0,'Oak','Four-piece place settings with plates, bowl and mug in a speckled glaze. Packed in protective cartons.'],
    ['Classic low-top sneakers',7,1,150,11,35,0,'Northloom','White lace-up shoes in US sizes 6 to 11. Individually boxed and sorted by size.'],
    ['Adjustable metal desk lamps',4,4,72,14,40,1,'Forma','Green desk lighting with adjustable arms. Sample stock from a showroom, bulbs excluded.'],
    ['Carton sealing tape',6,5,640,1.10,2.5,0,'Aster','Mixed clear and tan rolls, 48 mm wide and 100 m long. Sold as one pallet.'],
    ['Frosted pump bottles',5,5,1200,.74,1.50,0,'Aster','Empty 250 ml cosmetic dispensers with matching pumps. Four cases of 300 units.'],
    ['Leather work gloves',3,3,300,3,8,0,'Forgeway','Tan leather work gloves sold in pairs. Mixed medium and large sizes.'],
    ['Portable Bluetooth speakers',0,0,180,9,24,0,'Sona','Black compact speakers with a wrist strap and USB cable. Individually boxed.'],
    ['Linen hardcover notebooks',4,4,400,2.60,8,0,'Forma','A5 ruled journals with forest green cloth covers, 160 pages and ribbon markers.']
];
$buyers=['Mason Retail','Brookfield Goods','Westside Stores'];
foreach(array_merge(array_column($companies,0),$buyers) as $i=>$name){
    $ids[$i]=wp_insert_user(['user_login'=>'lf_demo_'.$i,'user_pass'=>wp_generate_password(36),'display_name'=>$name,'role'=>$i<6?'lf_seller':'lf_buyer','user_email'=>"example$i@lotfold.test"]);
    if(is_wp_error($ids[$i]))exit("Sample user already exists.\n");
    update_user_meta($ids[$i],'lf_sample',1);
    if($i<6){
        update_user_meta($ids[$i],'lf_bio',$companies[$i][2]);
        update_user_meta($ids[$i],'lf_city',$companies[$i][1]);
    }
}
foreach(array_reverse($lots,true) as $photo=>[$title,$cat,$company,$units,$price,$retail,$g,$brand,$details]){
    wp_set_current_user($ids[$company]);
    $category=LF_CATEGORIES[$cat];
    $location=$companies[$company][1];
    $grade=LF_GRADES[$g];
    $lot=lf_create('lf_lot',$title,$details,compact('photo','units','price','retail','brand','category','location','grade'),'publish');
    lf_set($lot,'sample',1);
}
foreach(['The serial numbers matched the manifest and every case was sealed.','Color and size counts were accurate across all ten boxes.','The ceramics arrived well packed, with no chips.','We collected the tools on schedule. Two cartons needed new labels.','The chairs were just as described. Pickup took less than an hour.','They sent measurements before we reserved the bottles. A perfect fit for our labels.','One box was scuffed but everything inside worked.','Helpful sizing breakdown before we placed our order.','The matte finishes matched the samples.'] as $i=>$review){
    wp_set_current_user($ids[6+($i%3)]);
    $seller=$ids[$i%6];
    $stars=in_array($i,[3,6])?4:5;
    $id=lf_create('lf_review',lf_company($seller).' — '.$stars.'/5',$review,compact('seller','stars'),'publish');
    lf_set($id,'sample',1);
}
update_option('lf_demo_loaded',1);
echo "Demo loaded.\n";
