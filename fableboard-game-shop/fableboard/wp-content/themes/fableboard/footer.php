</main>
<?php if(function_exists('fableboard_newsletter_form')): ?>
<section class="letter" aria-labelledby="letter-title">
	<div class="wrap letter-in">
		<div><span class="eyebrow"><?php esc_html_e('The Game Night Letter','fableboard'); ?></span><h2 id="letter-title"><?php esc_html_e('New games, table dates & 10% off your first order.','fableboard'); ?></h2><p><?php esc_html_e('One friendly email a month. Unsubscribe any time.','fableboard'); ?></p></div>
		<?php echo fableboard_newsletter_form('footer'); // phpcs:ignore -- escaped in plugin. ?>
	</div>
</section>
<?php endif; ?>
<footer class="footer">
	<div class="wrap">
		<div class="footer-grid">
			<div><a href="<?php echo esc_url(home_url('/')); ?>" class="brand"><i class="logo-tile" aria-hidden="true"></i>fableboard</a><p><?php esc_html_e('Thoughtfully chosen board games for tables worth gathering around.','fableboard'); ?></p><p class="footer-address">214 Meeple Lane, Oakland, CA<br><?php esc_html_e('Wed–Sun · 10am–8pm','fableboard'); ?></p></div>
			<div><h4><?php esc_html_e('Shop','fableboard'); ?></h4><ul>
				<li><a href="<?php echo esc_url(fableboard_shop_url()); ?>"><?php esc_html_e('All games','fableboard'); ?></a></li>
				<li><a href="<?php echo esc_url(add_query_arg('orderby','date',fableboard_shop_url())); ?>"><?php esc_html_e('New arrivals','fableboard'); ?></a></li>
				<li><a href="<?php echo esc_url(fableboard_cat_url('family-games')); ?>"><?php esc_html_e('Family games','fableboard'); ?></a></li>
				<li><a href="<?php echo esc_url(add_query_arg('orderby','popularity',fableboard_shop_url())); ?>"><?php esc_html_e('Game night picks','fableboard'); ?></a></li>
			</ul></div>
			<div><h4><?php esc_html_e('Visit','fableboard'); ?></h4><ul>
				<li><a href="<?php echo esc_url(fableboard_page_url('game-table')); ?>"><?php esc_html_e('Game Table','fableboard'); ?></a></li>
				<li><a href="<?php echo esc_url(fableboard_page_url('stories')); ?>"><?php esc_html_e('Stories','fableboard'); ?></a></li>
				<li><a href="<?php echo esc_url(add_query_arg('orderby','rating',fableboard_shop_url())); ?>"><?php esc_html_e('Top rated','fableboard'); ?></a></li>
			</ul></div>
			<div><h4><?php esc_html_e('Help','fableboard'); ?></h4><ul>
				<li><a href="<?php echo esc_url(fableboard_page_url('shipping-returns')); ?>"><?php esc_html_e('Shipping &amp; returns','fableboard'); ?></a></li>
				<li><a href="<?php echo esc_url(get_page_by_path('track-order')?fableboard_page_url('track-order'):(function_exists('wc_get_account_endpoint_url')?wc_get_account_endpoint_url('orders'):home_url('/'))); ?>"><?php esc_html_e('Track an order','fableboard'); ?></a></li>
				<li><a href="<?php echo esc_url(fableboard_page_url('contact')); ?>"><?php esc_html_e('Contact us','fableboard'); ?></a></li>
			</ul></div>
		</div>
		<div class="copyright">
			<span>© <?php echo esc_html(date('Y')); ?> Fableboard. <?php esc_html_e('Roll kindly.','fableboard'); ?></span>
			<span class="legal"><?php echo fableboard_legal_links(); // phpcs:ignore -- escaped in function. ?></span>
			<?php $pay=fableboard_payment_note(); if($pay): ?><span class="pay"><?php echo esc_html__('We accept','fableboard').': '.esc_html($pay); ?></span><?php endif; ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
