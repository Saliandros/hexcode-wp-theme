<?php

// Ansvar: Viser virksomhed, logo, footermenuer og copyright ud fra de gemte indstillinger.

// Hent oplysningerne én gang. Teksten escapes dér, hvor den vises i markup.
$company_name = trim( get_theme_mod( 'hexcode_company_name', '' ) );
$company_address = trim( get_theme_mod( 'hexcode_company_address', '' ) );
$company_phone = trim( get_theme_mod( 'hexcode_company_phone', '' ) );
// Brug webstedets navn i copyrightlinjen, hvis virksomhedsnavnet er tomt.
$copyright_name = '' !== $company_name ? $company_name : get_bloginfo( 'name' );
// Telefonlinket får kun tal og plus; den læsbare telefontekst bevares separat.
$phone_uri = preg_replace( '/[^0-9+]/', '', $company_phone );
$navigation_type = get_theme_mod( 'hexcode_footer_navigation_type', 'horizontal' );
$footer_locations = 'sidebar' === $navigation_type
    ? array( 'footer', 'footer_2', 'footer_3', 'footer_4', 'footer_5' )
    : array( 'footer' );
// Udelad placeringer uden tildelt menu, så de ikke skaber tomme menukolonner.
$footer_locations = array_filter( $footer_locations, 'has_nav_menu' );
?>
<footer
    class="site-footer"
    data-navigation-type="<?php echo esc_attr( $navigation_type ); ?>"
    data-hover-effect="<?php echo esc_attr(hexcode_sanitize_menu_hover_effect(get_theme_mod('hexcode_menu_hover_effect', 'underline'))); ?>"
    data-menu-alignment="<?php echo esc_attr(get_theme_mod('hexcode_footer_menu_alignment', 'center')); ?>">
    <div class="footer-indhold">
        <div class="footer-virksomhed">
            <?php if ( get_theme_mod( 'hexcode_footer_show_logo', true ) ) : ?>
                <a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' – Forside' ); ?>">
                    <?php if ( has_custom_logo() ) : ?>
                        <?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'footer-logo-billede', 'alt' => '' ) ); ?>
                    <?php else : ?>
                        <img class="footer-logo-billede" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/Logo/HexCode Logo.png' ) ); ?>" alt="">
                    <?php endif; ?>
                </a>
            <?php endif; ?>
            <?php if ( '' !== $company_name ) : ?>
                <p class="footer-virksomhedsnavn"><?php echo esc_html( $company_name ); ?></p>
            <?php endif; ?>
            <?php if ( '' !== $company_address || '' !== $company_phone ) : ?>
                <address class="footer-kontakt">
                    <?php if ( '' !== $company_address ) : ?>
                        <p class="footer-adresse"><?php echo esc_html( $company_address ); ?></p>
                    <?php endif; ?>
                    <?php if ( '' !== $company_phone ) : ?>
                        <p><?php if ( preg_match( '/[0-9]/', $phone_uri ) ) : ?><a href="<?php echo esc_url( 'tel:' . $phone_uri ); ?>"><?php echo esc_html( $company_phone ); ?></a><?php else : ?><?php echo esc_html( $company_phone ); ?><?php endif; ?></p>
                    <?php endif; ?>
                </address>
            <?php endif; ?>
        </div>
        <?php if ( $footer_locations ) : ?>
        <div class="footer-menuer">
        <?php foreach ( $footer_locations as $location ) : ?>
        <nav class="footer-navigation" aria-label="<?php echo esc_attr( 'footer' === $location ? 'Footermenu' : 'Footermenu ' . substr( $location, -1 ) ); ?>">
    <?php
    // WordPress bygger linksene. Hver placering får eget liste-ID og ingen reservemenu.
    wp_nav_menu(
        array(
            'theme_location' => $location,
            'menu_id'        => 'menu-' . $location,
            'menu_class'     => 'footer-menu',
            'container'      => false,
            'fallback_cb'    => false,
        )
    );
    ?>
        </nav>
        <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <div class="footer-copyright">
        <small>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $copyright_name ); ?>. Alle rettigheder forbeholdes.</small>
    </div>
</footer>
