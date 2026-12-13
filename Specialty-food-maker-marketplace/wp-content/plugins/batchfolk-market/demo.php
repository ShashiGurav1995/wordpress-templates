<?php
// Run once with wp eval-file from an installed site.
if (!defined('WP_CLI') || !WP_CLI || get_option('bf_sample_data')) return;
$makers=[
    ['Meadowgold Apiary','Portland, OR','Our hives follow the bloom from clover to blackberry in the Willamette Valley. We strain each harvest by hand and bottle it without blending seasons.'],
    ['Ember & Grain','Portland, OR','We mill regional wheat and bake each morning in a stone hearth oven. Our country loaves ferment overnight for a deep, mellow tang.'],
    ['Juniper Orchard','Hood River, OR','We cook orchard fruit in small copper pans, stopping as soon as the jam sets so every spoonful tastes freshly picked.'],
    ['Cacao & Kin','Seattle, WA','Our two-person chocolate kitchen roasts cacao in small batches and folds in nuts sourced from farms along the West Coast.'],
    ['Clover Hill Dairy','Salem, OR','We turn milk from our family herd into farmhouse cheeses, from soft bloomy wheels to clothbound cheddar.'],
    ['Grove & Stone','Dundee, OR','We press fruit from our hillside olive grove on harvest day and roast nuts in our own oil.'],
    ['Low Tide Coffee','Seattle, WA','We roast seasonal beans in a tiny waterfront workshop, building each blend around the sweetness of ripe fruit.']
];
$foods=[
    ['Raw Wildflower Honey',0,4,18,'12 oz','Amber honey with a delicate floral finish and a hint of citrus. Drizzle over toast, fruit or a soft wheel of brie.'],
    ['Country Sourdough',1,0,10,'800 g loaf','A slow-fermented loaf made with stoneground wheat, sea salt and a lively rye starter. A crisp crust gives way to a chewy, open crumb. Contains gluten.'],
    ['Strawberry Preserves',2,1,14,'9 oz','Ripe strawberries, lemon and cane sugar, gently simmered to leave generous pieces of fruit.'],
    ['Dark Hazelnut Chocolate',3,3,12,'90 g bar','Toasted Oregon hazelnuts in snappy 70% dark chocolate with a pinch of sea salt. Contains tree nuts.'],
    ['Clothbound Cheddar',4,2,16,'8 oz','Aged for 14 months for a crumbly bite and a sharp, buttery finish. Contains milk.'],
    ['Extra Virgin Olive Oil',5,5,28,'375 ml','A peppery cold-pressed oil with notes of green almond and fresh herbs.'],
    ['Rosemary Roasted Cashews',5,6,11,'6 oz','Cashews tossed with olive oil, rosemary and flaky salt, roasted until golden. Contains tree nuts.'],
    ['Harbor House Blend',6,7,19,'12 oz','A medium roast with a mellow cocoa aroma and notes of cherry. Whole beans, roasted weekly.'],
    ['Butter Croissants',1,0,15,'4 pastries','Hand-laminated pastry with cultured butter and a crisp, honeycomb center. Contains wheat, eggs and milk.'],
    ['Sweet Orange Marmalade',2,1,13,'9 oz','Fine ribbons of orange peel suspended in a bright, bittersweet preserve.'],
    ['Farmhouse Brie',4,2,17,'7 oz wheel','Soft-ripened cow’s milk cheese with an edible white rind and a silky center. Contains milk.'],
    ['Pistachio Truffles',3,3,24,'Box of 8','Velvety ganache coated in dark chocolate and finished with chopped pistachios. Contains milk and tree nuts.']
];
$owner=(int)get_users(['role'=>'administrator','fields'=>'ID','number'=>1])[0];
foreach ($makers as $i=>[$name,$city,$story]) {
    $id=bf_create(['post_title'=>$name,'post_content'=>$story,'post_type'=>'bf_maker','post_status'=>'publish','post_author'=>$owner]);
    bf_store($id,['city'=>$city,'demo'=>1]);
    $ids[$i]=$id;
}
foreach (array_reverse($foods,true) as $i=>[$name,$m,$cat,$price,$pack,$description]) {
    $id=bf_create(['post_title'=>$name,'post_content'=>$description,'post_type'=>'bf_food','post_status'=>'publish','post_author'=>$owner]);
    bf_store($id,['maker'=>$ids[$m],'kind'=>$cat,'price'=>$price,'pack'=>$pack,'image'=>'products'.$i,'demo'=>1]);
    $review=['Lovely floral flavor on my morning toast.','The crust still crackled when I got home.','Full of whole berries. Just sweet enough.','The hazelnuts have a great toasted crunch.','Sharp and crumbly, perfect with apples.','Very peppery. Best as a finishing oil.','The rosemary really comes through.','A smooth, chocolatey cup.','Light, flaky layers right to the middle.','Bright and tangy with a soft set.','Very creamy after a few minutes on the counter.','A beautiful gift for a pistachio fan.'][$i];
    $cid=wp_insert_comment(['comment_post_ID'=>$id,'comment_author'=>['Alex R.','Jan S.','Maya T.','Sam B.'][$i%4],'comment_content'=>$review,'comment_approved'=>1]);
    add_comment_meta($cid,'bf_stars',in_array($i,[2,5,9])?4:5);
    add_comment_meta($cid,'bf_demo',1);
}
update_option('bf_sample_data',1);
