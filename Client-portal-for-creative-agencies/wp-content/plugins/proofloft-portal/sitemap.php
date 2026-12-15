<?php
defined('ABSPATH') || exit;

/** Topic pages: /compare/<slug>/ and /for/<slug>/. The theme writes their copy; the slugs live here so the sitemap and router agree. */
function pfl_topics($group){
    $topics=[
        'compare'=>['email-and-drives'=>'Proofloft vs email and shared drives','project-boards'=>'Proofloft vs general project boards','spreadsheets'=>'Proofloft vs approval spreadsheets'],
        'for'=>['branding-studios'=>'Client portal for branding studios','web-design-agencies'=>'Client portal for web design agencies','video-production'=>'Client portal for video production companies','marketing-agencies'=>'Client portal for marketing agencies'],
    ];
    return apply_filters('pfl_topics',$topics[$group]??[],$group);
}

if(class_exists('WP_Sitemaps_Provider')):
class PFL_Sitemap extends WP_Sitemaps_Provider {
    public function __construct(){ $this->name='proofloft'; $this->object_type='proofloft'; }
    public function get_url_list($page_num,$object_subtype=''){
        $out=[];
        foreach(['compare','for'] as $group){
            foreach(array_keys(pfl_topics($group)) as $slug)$out[]=['loc'=>pfl_url("$group/$slug")];
        }
        return $out;
    }
    public function get_max_num_pages($object_subtype=''){ return 1; }
}
endif;
