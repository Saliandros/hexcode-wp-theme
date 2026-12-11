<?php

// Ansvar: Viser headerens forsidelink med logo, titel og motto. Tomme eller fravalgte dele udelades.

$show_logo = (bool) get_theme_mod( 'hexcode_show_logo', true );
$title = trim( get_bloginfo( 'name' ) );
$motto = trim( get_bloginfo( 'description' ) );
$show_title = get_theme_mod( 'hexcode_show_site_title', true ) && '' !== $title;
// Når titlen er synlig, behøver skærmlæseren ikke samme navn fra billedet.
$logo_alt = $show_title ? '' : ( '' !== $title ? $title : 'Forside' );
$link_class = get_theme_mod( 'hexcode_title_hover', true ) ? 'site-branding titel-hover' : 'site-branding';

// Udelad hele komponenten, hvis der ikke er noget at vise i linket.
if ( ! $show_logo && ! $show_title ) {
    return;
}
?>
<?php // Logo, titel og motto deler samme link til forsiden. ?>
<a class="<?php echo esc_attr( $link_class ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
    <?php // Logoets synlighed styres uafhængigt af titel og motto. ?>
    <?php if ( $show_logo ) : ?>
        <?php if ( has_custom_logo() ) : ?>
            <?php
            // Hent kun billedet: the_custom_logo() ville tilføje et ekstra link.
            echo wp_get_attachment_image(
                get_theme_mod( 'custom_logo' ),
                'full',
                false,
                array( 'class' => 'custom-logo', 'alt' => $logo_alt )
            );
            ?>
        <?php else : ?>
            <?php // Brug temaets standardlogo, indtil et logo er valgt i Customizer. ?>
            <img
                class="custom-logo"
                src="<?php echo esc_url( get_theme_file_uri( 'assets/images/Logo/HexCode Logo.png' ) ); ?>"
                alt="<?php echo esc_attr( $logo_alt ); ?>"
            >
        <?php endif; ?>
    <?php endif; ?>
    <?php // Mottoet er en del af tekstlogoet og vises kun sammen med titlen. ?>
    <?php if ( $show_title ) : ?>
    <span class="logo-tekst">
        <span class="site-title"><?php echo esc_html( $title ); ?></span>
        <?php // Mottoet hentes fra WordPress' slogan og skjules, hvis feltet er tomt. ?>
        <?php if ( '' !== $motto ) : ?>
            <?php // En dekorativ linje, som følger tekstfarven og skjules for skærmlæsere. ?>
            <?php if ( get_theme_mod( 'hexcode_title_motto_line', false ) ) : ?>
                <span class="titel-motto-linje" aria-hidden="true"></span>
            <?php endif; ?>
            <span class="site-motto"><?php echo esc_html( $motto ); ?></span>
        <?php endif; ?>
    </span>
    <?php endif; ?>
</a>
