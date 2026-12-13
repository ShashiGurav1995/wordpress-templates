</main>
<footer><div class="wrap">
    <div class="foot-nav"><?php kr_brand(); ?>
        <?php foreach(['explore','how','pricing','reviews','list-gear'] as $link):?>
            <a href="<?=esc_url(kr_url($link))?>"><?=esc_html(KR_PAGES[$link])?></a>
        <?php endforeach;?>
    </div>
    <div class="copyright">© <?=esc_html(wp_date('Y'))?> Kitroam &nbsp; · &nbsp; Peer-to-peer camera gear rentals<?php if(get_option('kr_demo')): ?> &nbsp; · &nbsp; Demo inventory, owners and sample reviews<?php endif; ?></div>
</div></footer>
<div class="toast" role="status"></div>
<?php wp_footer(); ?>
</body></html>
