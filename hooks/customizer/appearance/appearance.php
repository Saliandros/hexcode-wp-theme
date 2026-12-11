<?php

// Ansvar: Opretter Udseende-panelet og dets sektioner. De øvrige filer i mappen tilføjer felterne.


function hexcode_customize_appearance_sections( $wp_customize ) {
    $wp_customize->add_panel( 'hexcode_appearance', array(
        'title'    => 'Udseende',
        'priority' => 40,
    ) );
    // Generelle valg først, derefter de enkelte dele af siden.
    $sections = array(
        'hexcode_appearance_page' => array( 'title' => 'Side', 'priority' => 10 ),
        'hexcode_appearance_typography' => array( 'title' => 'Typografi', 'priority' => 20 ),
        'hexcode_header_colors' => array( 'title' => 'Header', 'priority' => 30 ),
        'hexcode_appearance_logo' => array( 'title' => 'Logo og titel', 'priority' => 40 ),
        'hexcode_appearance_links' => array( 'title' => 'Navigation', 'priority' => 50 ),
        'hexcode_footer_colors' => array( 'title' => 'Footer', 'priority' => 60 ),
    );
    foreach ( $sections as $id => $section ) {
        $wp_customize->add_section( $id, array(
            'title'    => $section['title'],
            'priority' => $section['priority'],
            'panel'    => 'hexcode_appearance',
        ) );
    }


}
add_action( 'customize_register', 'hexcode_customize_appearance_sections', 30 );
