<?php // Vis navigationen, når en menu er tildelt placeringen Hovedmenu. ?>
<?php if ( has_nav_menu( 'primary' ) ) : ?>
    <nav class="site-navigation" aria-label="Hovedmenu" data-hover-effect="<?php echo esc_attr( hexcode_sanitize_menu_hover_effect( get_theme_mod( 'hexcode_menu_hover_effect', 'underline' ) ) ); ?>" data-tablet-burger="<?php echo get_theme_mod( 'hexcode_tablet_burger', false ) ? 'true' : 'false'; ?>">
        <button class="menu-knap" type="button" aria-label="Åbn hovedmenu" aria-controls="mobilmenu" aria-haspopup="dialog" aria-expanded="false" hidden>
            <span class="burger-ikon" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'primary',
                'menu_class'     => 'primary-menu',
                'menu_id'        => 'hovedmenu',
                'container'      => false,
                'fallback_cb'    => false,
            )
        );
        ?>
        <?php // Samme menu flyttes ind i panelet på mobil; links vedligeholdes kun ét sted. ?>
        <dialog id="mobilmenu" class="mobilmenu" aria-labelledby="mobilmenu-titel">
            <div class="mobilmenu-top">
                <span id="mobilmenu-titel">Menu</span>
                <button class="menu-knap menu-luk" type="button" aria-label="Luk hovedmenu" autofocus>
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="mobilmenu-links"></div>
        </dialog>
    </nav>
<?php endif; ?>
