<?php
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'FABLEBOARD_VERSION', '1.1.0' );

function fableboard_setup(){
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5',array('search-form','comment-form','comment-list','gallery','caption','style','script'));
	add_theme_support('responsive-embeds');
	add_theme_support('woocommerce',array('thumbnail_image_width'=>600,'single_image_width'=>900,'product_grid'=>array('default_columns'=>4,'default_rows'=>3)));
	add_theme_support('wc-product-gallery-zoom');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');
	register_nav_menus(array('primary'=>__('Primary menu','fableboard')));
}
add_action('after_setup_theme','fableboard_setup');

function fableboard_assets(){
	wp_enqueue_style('fableboard-fonts','https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap',array(),null);
	wp_enqueue_style('fableboard',get_template_directory_uri().'/style.css',array('fableboard-fonts'),FABLEBOARD_VERSION);
	wp_enqueue_style('fableboard-components',get_template_directory_uri().'/assets/css/components.css',array('fableboard'),FABLEBOARD_VERSION);
	wp_enqueue_script('fableboard',get_template_directory_uri().'/assets/js/theme.js',array(),FABLEBOARD_VERSION,true);
}
add_action('wp_enqueue_scripts','fableboard_assets');

function fableboard_cart_count(){return function_exists('WC')&&WC()->cart?WC()->cart->get_cart_contents_count():0;}

/**
 * Top-bar message: free-shipping progress once something is in the cart.
 */
function fableboard_notice_message(){
	$shop='<a href="'.esc_url(fableboard_shop_url()).'">'.esc_html__('Find your next favourite','fableboard').'</a>';
	if(function_exists('fableboard_free_shipping_remaining')&&fableboard_cart_count()){
		$left=fableboard_free_shipping_remaining();
		if(null!==$left){
			if($left<=0)return '<span class="notice-msg">'.esc_html__('🎉 Your order ships free in the US','fableboard').' · <a href="'.esc_url(wc_get_cart_url()).'">'.esc_html__('View cart','fableboard').'</a></span>';
			/* translators: %s: amount */
			return '<span class="notice-msg">'.sprintf(esc_html__('You are %s away from free US shipping','fableboard'),'<b>'.wp_strip_all_tags(wc_price($left)).'</b>').' · '.$shop.'</span>';
		}
	}
	return '<span class="notice-msg">'.esc_html__('Free shipping on US orders over $60','fableboard').' · '.$shop.'</span>';
}

function fableboard_fragments($f){
	$f['.cart-count']='<span class="cart-count">'.esc_html(fableboard_cart_count()).'</span>';
	$f['.notice-msg']=fableboard_notice_message();
	return $f;
}
add_filter('woocommerce_add_to_cart_fragments','fableboard_fragments');

function fableboard_shop_url(){return function_exists('wc_get_page_permalink')?wc_get_page_permalink('shop'):home_url('/shop/');}
function fableboard_page_url($slug){$p=get_page_by_path($slug);return $p?get_permalink($p):home_url('/'.$slug.'/');}
function fableboard_cat_url($slug){$t=get_term_by('slug',$slug,'product_cat');if($t){$l=get_term_link($t);if(!is_wp_error($l))return $l;}return fableboard_shop_url();}
function fableboard_cat_count($slug){$t=get_term_by('slug',$slug,'product_cat');return $t?(int)$t->count:0;}

function fableboard_menu(){echo '<ul class="nav-menu"><li><a href="'.esc_url(fableboard_shop_url()).'">Shop games</a></li><li><a href="'.esc_url(fableboard_page_url('game-table')).'">Game Table</a></li><li><a href="'.esc_url(fableboard_page_url('stories')).'">Stories</a></li><li><a href="'.esc_url(fableboard_page_url('contact')).'">Visit us</a></li></ul>';}

/**
 * Header search panel (product search when WooCommerce is active).
 */
function fableboard_search_form(){
	$wc=class_exists('WooCommerce');
	echo '<form role="search" method="get" class="site-search" action="'.esc_url(home_url('/')).'"><label class="screen-reader-text" for="site-search-input">'.esc_html__('Search games','fableboard').'</label>';
	echo '<input id="site-search-input" type="search" name="s" value="'.esc_attr(get_search_query()).'" placeholder="'.esc_attr__('Search games, e.g. “two player”','fableboard').'">';
	if($wc)echo '<input type="hidden" name="post_type" value="product">';
	echo '<button type="submit" class="button">'.esc_html__('Search','fableboard').'</button></form>';
}

function fableboard_meta(){
	if(is_front_page())echo '<meta name="description" content="Independent board games, memorable game nights and curious new favourites from Fableboard.">' . "\n";
	elseif(is_singular()&&has_excerpt())echo '<meta name="description" content="'.esc_attr(wp_strip_all_tags(get_the_excerpt())).'">' . "\n";
}
add_action('wp_head','fableboard_meta',2);

function fableboard_excerpt_length(){return 26;}
add_filter('excerpt_length','fableboard_excerpt_length');
function fableboard_excerpt_more(){return '…';}
add_filter('excerpt_more','fableboard_excerpt_more');

/* WooCommerce layout tweaks */
add_filter('loop_shop_per_page',function(){return 12;});
add_filter('loop_shop_columns',function(){return 4;});
add_filter('woocommerce_output_related_products_args',function($a){$a['posts_per_page']=4;$a['columns']=4;return $a;});
remove_action('woocommerce_before_main_content','woocommerce_output_content_wrapper',10);
remove_action('woocommerce_after_main_content','woocommerce_output_content_wrapper_end',10);

/**
 * Legal links (privacy, returns, terms) for the footer.
 */
function fableboard_legal_links(){
	$links=array();
	$privacy=(int)get_option('wp_page_for_privacy_policy');
	if($privacy&&'publish'===get_post_status($privacy))$links[get_permalink($privacy)]=__('Privacy','fableboard');
	$refund=get_page_by_path('refund-returns');
	if($refund&&'publish'===$refund->post_status)$links[get_permalink($refund)]=__('Returns policy','fableboard');
	$terms=function_exists('wc_terms_and_conditions_page_id')?wc_terms_and_conditions_page_id():0;
	if($terms&&'publish'===get_post_status($terms))$links[get_permalink($terms)]=__('Terms','fableboard');
	$out='';
	foreach($links as $url=>$label)$out.='<a href="'.esc_url($url).'">'.esc_html($label).'</a>';
	return $out;
}

/**
 * Names of enabled payment gateways for the footer note.
 */
function fableboard_payment_note(){
	if(!function_exists('WC'))return '';
	$names=array();
	foreach(WC()->payment_gateways()->payment_gateways() as $g){if('yes'===$g->enabled)$names[]=wp_strip_all_tags($g->get_title());}
	return $names?implode(' · ',$names):'';
}
