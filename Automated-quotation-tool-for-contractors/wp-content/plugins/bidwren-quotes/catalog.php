<?php
defined('ABSPATH') || exit;
/* Starter price book and job templates.
 * Rates are set so a typical job lands inside the 2026 US national ranges published by homeowner cost guides
 * (see the theme's CREDITS.md). Every workspace can change them.
 */
// key => [name, unit, sell rate, cost, kind]
const BW_ITEMS=[
    'prep'=>['Surface prep, patching and caulk','sq ft',0.35,0.18,'labor'],
    'paint_labor'=>['Wall painting labor, two coats','sq ft',1.85,1.10,'labor'],
    'paint'=>['Premium interior paint and primer','sq ft',0.55,0.32,'material'],
    'protect'=>['Floor and furniture protection','each',85,30,'fee'],
    'trim'=>['Trim and door painting','lin ft',2.25,1.20,'labor'],
    'dw_hang'=>['Hang 1/2 in. drywall','sq ft',0.95,0.55,'labor'],
    'dw_board'=>['Drywall board, screws and tape','sq ft',0.55,0.38,'material'],
    'dw_finish'=>['Tape, mud and sand to level 4','sq ft',0.90,0.50,'labor'],
    'deck_frame'=>['Deck framing, footings and ledger','sq ft',11,6.5,'labor'],
    'deck_lumber'=>['Pressure-treated framing lumber','sq ft',4.5,3.1,'material'],
    'deck_board'=>['Composite decking boards','sq ft',12.5,8.75,'material'],
    'deck_rail'=>['Railing system','lin ft',38,22,'material'],
    'tearoff'=>['Tear-off and disposal','sq ft',0.85,0.45,'labor'],
    'shingles'=>['Architectural shingles and underlayment','sq ft',2.6,1.85,'material'],
    'roof_labor'=>['Roofing labor','sq ft',2.4,1.35,'labor'],
    'flashing'=>['Flashing, vents and drip edge','each',650,380,'material'],
    'excavate'=>['Excavation and gravel base','sq ft',3,1.6,'labor'],
    'forms'=>['Forms and rebar','sq ft',1.75,0.95,'material'],
    'concrete'=>['4 in. slab, 4,000 psi concrete','sq ft',4.75,3.4,'material'],
    'finish'=>['Broom finish and control joints','sq ft',2.5,1.3,'labor'],
    'posts'=>['Fence posts set in concrete','lin ft',9,5.2,'material'],
    'panels'=>['Cedar privacy panels','lin ft',19,12.5,'material'],
    'fence_labor'=>['Fence installation labor','lin ft',12,6.8,'labor'],
    'gate'=>['Walk gate with hardware','each',425,240,'material'],
    'can_light'=>['Recessed LED light, installed','each',165,72,'labor'],
    'circuit'=>['New 15A lighting circuit','each',340,160,'labor'],
    'permit'=>['Permit and inspection fees','each',250,250,'fee'],
    'haul'=>['Debris haul-away','each',175,90,'fee'],
    'labor_hour'=>['General labor','hour',68,38,'labor'],
];
// key => [name, measure label, unit, typical size, [[item, factor, fixed qty?]], trades that get it by default]
const BW_TEMPLATES=[
    'interior-painting'=>['Interior painting','Wall area','sq ft',1200,[['prep',1],['paint_labor',1],['paint',1],['protect',1,true]],['painting','remodeling','general','drywall']],
    'drywall-installation'=>['Drywall installation','Wall and ceiling area','sq ft',600,[['dw_hang',1],['dw_board',1.08],['dw_finish',1],['haul',1,true]],['drywall','remodeling','general']],
    'deck-building'=>['Composite deck','Deck area','sq ft',300,[['deck_frame',1],['deck_lumber',1],['deck_board',1.1],['deck_rail',0.18],['permit',1,true]],['decks','general','remodeling']],
    'roof-replacement'=>['Asphalt roof replacement','Roof area','sq ft',2200,[['tearoff',1],['shingles',1.1],['roof_labor',1],['flashing',1,true],['permit',1,true]],['roofing','general']],
    'concrete-patio'=>['Concrete patio','Patio area','sq ft',250,[['excavate',1],['forms',1],['concrete',1],['finish',1],['haul',1,true]],['concrete','general']],
    'fence-installation'=>['Cedar privacy fence','Fence length','lin ft',150,[['posts',1],['panels',1],['fence_labor',1],['gate',1,true]],['decks','general']],
    'recessed-lighting'=>['Recessed lighting','Number of lights','each',8,[['can_light',1],['circuit',1,true],['permit',1,true]],['electrical','remodeling','general']],
];
// Public cost guides. Ranges are installed prices for the US in 2026.
const BW_GUIDES=[
    'interior-painting'=>['title'=>'Interior painting cost per square foot','short'=>'Interior painting','low'=>2,'high'=>6,'unit'=>'sq ft of wall',
        'range_note'=>'Professional interior painting runs about $2 to $6 per square foot of wall, with national averages near $2.75 for walls alone and closer to $4.70 when trim and ceilings are included. Ceilings over 10 feet add 20 to 40 percent.',
        'drivers'=>['Prep work: patching, sanding and caulking can be a third of the labor','Paint grade and the number of coats','Ceiling height and how much furniture has to move','Trim, doors and color changes from dark to light'],
        'source'=>['HouseCall Pro painting price guide and Angi 2026 room painting data','https://www.housecallpro.com/resources/painting-price-guide/']],
    'drywall-installation'=>['title'=>'Drywall installation cost per square foot','short'=>'Drywall','low'=>1.5,'high'=>3.5,'unit'=>'sq ft',
        'range_note'=>'Hung, taped and finished drywall costs about $1.50 to $3.50 per square foot. A standard level 4 finish sits near the middle; a level 5 skim coat pushes toward the top. Labor is around 70 percent of the price.',
        'drivers'=>['Finish level, from a basic hang to a level 5 skim coat','Ceilings and stairwells, which slow the crew down','Moisture or fire-rated board','Demolition and haul-away of the old wall'],
        'source'=>['Angi drywall installation cost (2026 data) and Inch Calculator drywall cost guide','https://www.angi.com/articles/what-cost-install-drywall.htm']],
    'deck-building'=>['title'=>'Deck building cost per square foot','short'=>'Deck building','low'=>15,'high'=>43,'unit'=>'sq ft',
        'range_note'=>'A 300 square foot deck typically costs $4,500 to $13,000 in 2026, which works out to roughly $15 to $43 per square foot. Composite boards and a railing system put a job near the top of that range.',
        'drivers'=>['Pressure-treated wood versus composite boards','Height off the ground, footings and stairs','Railing length and style','Permits and inspections where you live'],
        'source'=>['2026 homeowner deck cost guides compiled from public sources','https://remodelai.io/guides']],
    'roof-replacement'=>['title'=>'Roof replacement cost','short'=>'Roof replacement','low'=>8500,'high'=>22000,'unit'=>'job','per_label'=>'for a 2,000 sq ft home',
        'range_note'=>'Replacing an asphalt shingle roof on a typical 2,000 square foot home costs about $8,500 to $22,000 in 2026. Roof pitch, layers to tear off and the shingle line move the price most.',
        'drivers'=>['Roof area and pitch, measured in squares of 100 sq ft','How many old layers come off','Shingle line and underlayment','Flashing, vents, skylights and chimneys'],
        'source'=>['2026 homeowner roof replacement cost guides','https://www.angi.com/articles/2026-home-trends-and-costs.htm']],
    'concrete-patio'=>['title'=>'Concrete patio cost per square foot','short'=>'Concrete patio','low'=>8,'high'=>30,'unit'=>'sq ft',
        'range_note'=>'A finished concrete patio costs about $8 to $30 per square foot installed. A plain broom-finished slab sits near the low end; stamped or colored concrete costs more.',
        'drivers'=>['Excavation and base preparation','Slab thickness and reinforcement','Finish: broom, exposed aggregate, stamped or colored','Access for the truck or pump'],
        'source'=>['2026 homeowner patio cost guides','https://www.angi.com/articles/2026-home-trends-and-costs.htm']],
    'fence-installation'=>['title'=>'Fence installation cost per linear foot','short'=>'Fence installation','low'=>15,'high'=>75,'unit'=>'lin ft',
        'range_note'=>'Installed fencing runs about $15 to $75 per linear foot, depending on material and height. A six foot cedar privacy fence usually lands in the middle of that range.',
        'drivers'=>['Material: chain link, wood, vinyl or aluminum','Fence height and post spacing','Gates and hardware','Slope, rock and old fence removal'],
        'source'=>['Angi fence cost data and 2026 homeowner fence guides','https://www.angi.com/articles/2026-home-trends-and-costs.htm']],
];

// Gives a new workspace a price book and the job templates for its trade.
function bw_seed_catalog($org,$trade,$uid){
    $ids=[];
    $keys=array_keys(BW_TEMPLATES);
    $mine=array_values(array_filter($keys,fn($k)=>in_array($trade,BW_TEMPLATES[$k][5],true)))?:['interior-painting'];
    $mine=array_slice($mine,0,bw_limit($org,'templates')?:99);
    $need=['permit','haul','labor_hour'];
    foreach($mine as $k)foreach(BW_TEMPLATES[$k][4] as $row)$need[]=$row[0];
    foreach(array_unique($need) as $key){
        [$name,$unit,$rate,$cost,$kind]=BW_ITEMS[$key];
        $ids[$key]=bw_insert('item',$org,$name,['unit'=>$unit,'rate'=>$rate,'cost'=>$cost,'kind'=>$kind,'key'=>$key],['post_author'=>$uid]);
    }
    foreach($mine as $k){
        [$name,$label,$unit,$typical,$rows]=BW_TEMPLATES[$k];
        $lines=array_map(fn($r)=>['item'=>$ids[$r[0]],'factor'=>$r[1],'fixed'=>!empty($r[2])],$rows);
        bw_insert('tpl',$org,$name,['measure'=>$label,'unit'=>$unit,'typical'=>$typical,'lines'=>$lines,'key'=>$k],['post_author'=>$uid]);
    }
}
// The total a template gives at a size, from the default catalog. Used by the cost guides and the homepage demo.
function bw_catalog_lines($key,$size){
    $out=[];
    foreach(BW_TEMPLATES[$key][4] as $r){
        [$name,$unit,$rate,$cost,$kind]=BW_ITEMS[$r[0]];
        $qty=!empty($r[2])?$r[1]:ceil($size*$r[1]*100)/100;
        $out[]=['label'=>$name,'unit'=>$unit,'qty'=>$qty,'rate'=>$rate,'kind'=>$kind,'fixed'=>!empty($r[2]),'factor'=>$r[1]];
    }
    return $out;
}
function bw_catalog_total($key,$size){
    return array_sum(array_map(fn($l)=>round($l['qty']*$l['rate'],2),bw_catalog_lines($key,$size)));
}
