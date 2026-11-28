<?php get_header(); ?><div class="wrap woo"><?php
if(is_home()&&!is_front_page()){echo '<h1 class="title">'.esc_html(single_post_title('',false)).'</h1>';}
elseif(is_archive()){the_archive_title('<h1 class="title">','</h1>');}
elseif(is_search()){echo '<h1 class="title">'.esc_html(sprintf(__('Results for “%s”','fableboard'),get_search_query())).'</h1>';}
elseif(is_404()){echo '<h1 class="title">'.esc_html__('Page not found','fableboard').'</h1>';}
if(have_posts()):while(have_posts()):the_post(); ?><article><?php if(is_singular()): ?><h1 class="title"><?php the_title(); ?></h1><?php the_content(); ?><?php else: ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?><?php endif; ?></article><?php endwhile; the_posts_pagination(); else: ?><p><?php esc_html_e('Nothing here yet. Try the shop instead.','fableboard'); ?> <a class="text-link" href="<?php echo esc_url(fableboard_shop_url()); ?>"><?php esc_html_e('Shop games →','fableboard'); ?></a></p><?php endif; ?></div><?php get_footer(); ?>
