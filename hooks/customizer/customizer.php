<?php

// Ansvar: Samler Customizer-filerne og bestemmer menuernes og felternes rækkefølge.


// Filerne følger Customizers synlige punkter og underpunkter.
require_once __DIR__ . '/general/logo-and-title.php';
require_once __DIR__ . '/general/company.php';
require_once __DIR__ . '/menus/menus.php';
require_once __DIR__ . '/general/text-sizes.php';
require_once __DIR__ . '/appearance/appearance.php';
require_once __DIR__ . '/appearance/page.php';
require_once __DIR__ . '/appearance/typography.php';
require_once __DIR__ . '/appearance/header.php';
require_once __DIR__ . '/appearance/logo-and-title.php';
require_once __DIR__ . '/appearance/navigation.php';
require_once __DIR__ . '/appearance/footer.php';
require_once __DIR__ . '/general/seo.php';

// Opret panelerne før de tilhørende sektioner og felter.
function hexcode_customize_panels( $wp_customize ) {
    $panels = array(
        'hexcode_general_panel' => array( 'title' => 'Generel', 'priority' => 0 ),
    );

    // WordPress skjuler automatisk paneler uden indstillinger.
    foreach ( $panels as $id => $panel ) {
        $wp_customize->add_panel( $id, $panel );
    }
}

// WordPress opretter sine standardfelter ved prioritet 10; vores kommer bagefter.
add_action( 'customize_register', 'hexcode_customize_panels', 20 );

// Fastlæg rækkefølgen, når alle paneler, sektioner og felter er oprettet.
function hexcode_customize_order( $wp_customize ) {
    foreach ( array( 'nav_menus', 'hexcode_appearance', 'hexcode_general_panel' ) as $position => $id ) {
        $panel = $wp_customize->get_panel( $id );
        if ( $panel ) {
            $panel->priority = 'hexcode_general_panel' === $id ? 0 : ( $position + 1 ) * 10;
        }
    }

    $sections = array( 'title_tagline' );
    foreach ( $sections as $position => $id ) {
        $section = $wp_customize->get_section( $id );
        if ( $section ) {
            $section->priority = ( $position + 1 ) * 10;
        }
    }
    $seo = $wp_customize->get_section( 'hexcode_general' );
    if ( $seo ) {
        $seo->priority = 50;
    }

    $control_groups = array(
        array( 'custom_logo', 'hexcode_show_logo', 'hexcode_logo_width_desktop', 'hexcode_logo_width_tablet', 'hexcode_logo_width_mobile', 'blogname', 'hexcode_show_site_title', 'blogdescription' ),
        array( 'hexcode_font_family', 'hexcode_custom_font_file', 'hexcode_text_color' ),
        array( 'hexcode_meta_title', 'hexcode_meta_description', 'site_icon' ),
    );
    foreach ( $control_groups as $controls ) {
        foreach ( $controls as $position => $id ) {
            $control = $wp_customize->get_control( $id );
            if ( $control ) {
                $control->priority = ( $position + 1 ) * 10;
            }
        }
    }
}
add_action( 'customize_register', 'hexcode_customize_order', 100 );
