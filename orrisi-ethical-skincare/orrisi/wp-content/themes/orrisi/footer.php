</main><footer class="footer"><div class="wrap"><div class="foot"><div><a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><i class="mark"></i>orrisi</a><p>Ingredient-led care for skin, people, and the places plants grow.</p></div><div><h4>Shop</h4><ul><li><a href="<?php echo esc_url( home_url( '/product-category/cleansers/' ) ); ?>">Cleansers</a></li><li><a href="<?php echo esc_url( home_url( '/product-category/concentrates/' ) ); ?>">Concentrates</a></li><li><a href="<?php echo esc_url( home_url( '/product-category/oils/' ) ); ?>">Oils</a></li><li><a href="<?php echo esc_url( home_url( '/product-category/ritual-sets/' ) ); ?>">Ritual sets</a></li></ul></div><div><h4>Learn</h4><ul><li><a href="<?php echo esc_url( home_url( '/#shop' ) ); ?>">Ingredient library</a></li><li><a href="<?php echo esc_url( home_url( '/skin-session/' ) ); ?>">Skin sessions</a></li><li><a href="<?php echo esc_url( orrisi_page_url( 'journal' ) ?: home_url( '/#journal' ) ); ?>">Journal</a></li><li><a href="<?php echo esc_url( home_url( '/#reviews' ) ); ?>">Reviews</a></li></ul></div><div><h4>Help</h4>
<ul>
    <?php if ( $tracking = orrisi_page_url( 'order-tracking' ) ) : ?>
        <li><a href="<?php echo esc_url( $tracking ); ?>">Track order</a></li>
    <?php elseif ( function_exists( 'wc_get_account_endpoint_url' ) ) : ?>
        <li><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">My orders</a></li>
    <?php endif; ?>
    <?php foreach ( array( 'returns' => 'Shipping & returns', 'contact' => 'Contact' ) as $slug => $label ) : ?>
        <?php if ( $url = orrisi_page_url( $slug ) ) : ?>
            <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul></div></div><div class="copy">© <?php echo esc_html(date('Y')); ?> Orrisi. Considered from source to skin.</div></div></footer><?php wp_footer(); ?></body></html>
