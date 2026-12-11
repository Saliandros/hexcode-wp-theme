<?php

// Ansvar: Felter under Udseende → Logo og titel: tekstfarver, hover og skillelinje.


function hexcode_customize_appearance_logo_og_titel( $wp_customize ) {
    $colors = array(
        'hexcode_header_text'       => array( 'label' => 'Webstedstitel', 'default' => '#000000', 'description' => 'Farven på titlen, skillelinjen og hovedmenuens links.' ),
        'hexcode_header_motto_color' => array( 'label' => 'Motto', 'default' => '#000000', 'description' => 'Farven på teksten under webstedstitlen.' ),
    );
    foreach ( $colors as $id => $color ) {
        $wp_customize->add_setting( $id, array(
            'default' => $color['default'],
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control(
            $wp_customize,
            $id,
            array( 'label' => $color['label'], 'description' => $color['description'], 'section' => 'hexcode_appearance_logo' )
        ) );
    }
    $wp_customize->add_setting( 'hexcode_title_hover', array(
        'default' => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );
    $wp_customize->add_control( 'hexcode_title_hover', array(
        'label' => 'Hover på webstedstitel',
        'description' => 'Lad titel og motto skifte farve ved hover og tastaturfokus.',
        'section' => 'hexcode_appearance_logo',
        'type' => 'checkbox',
    ) );
    // Linjen er valgfri og skjult som standard.
    $wp_customize->add_setting(
        'hexcode_title_motto_line',
        array(
            'default'           => false,
            'sanitize_callback' => 'rest_sanitize_boolean',
        )
    );
    $wp_customize->add_control(
        'hexcode_title_motto_line',
        array(
            'label'       => 'Vis linje mellem titel og motto',
            'description' => 'Vises kun, når både titel og motto er synlige.',
            'section'     => 'hexcode_appearance_logo',
            'type'        => 'checkbox',
        )
    );

    $wp_customize->add_setting(
        'hexcode_title_motto_line_width',
        array(
            'default'           => 1,
            'sanitize_callback' => 'hexcode_sanitize_line_width',
        )
    );
    $wp_customize->add_control(
        'hexcode_title_motto_line_width',
        array(
            'label'           => 'Linjetykkelse (px)',
            'description'     => 'Tykkelsen på linjen mellem titel og motto.',
            'section'         => 'hexcode_appearance_logo',
            'type'            => 'number',
            'input_attrs'     => array( 'min' => 0.5, 'max' => 16, 'step' => 0.5 ),
            'active_callback' => 'hexcode_title_motto_line_enabled',
        )
    );


}
add_action( 'customize_register', 'hexcode_customize_appearance_logo_og_titel', 30 );

// Vis kun feltet, når den tilhørende linje er slået til.
function hexcode_title_motto_line_enabled( $control ) {
    return (bool) $control->manager->get_setting( 'hexcode_title_motto_line' )->value();
}

