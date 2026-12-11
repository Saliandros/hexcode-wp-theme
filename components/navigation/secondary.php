<?php // Vis kun sidemenuen, hvis en menu er tildelt i WordPress. ?>
<?php if ( has_nav_menu( 'secondary' ) ) : ?>
    <nav class="secondary-navigation" aria-label="Sidebar Menu">
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'secondary',
                'menu_class'     => 'secondary-menu',
                'container'      => false,
                'fallback_cb'    => false,
            )
        );
        ?>
    </nav>
<?php endif; ?>
