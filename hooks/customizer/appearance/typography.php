<?php

// Ansvar: Felter under Udseende → Typografi: skrifttype, fontfil og grundtekstfarve.


// Grundtypografi for hele siden. Headerens egne tekstfarver har stadig forrang.
function hexcode_customize_typography( $wp_customize ) {
    $wp_customize->add_setting( 'hexcode_font_family', array(
        'default'           => 'nunito',
        'sanitize_callback' => 'hexcode_sanitize_font_family',
    ) );
    $wp_customize->add_control( 'hexcode_font_family', array(
        'label'       => 'Skrifttype',
        'section'     => 'hexcode_appearance_typography',
        'type'        => 'select',
        'choices'     => wp_list_pluck( hexcode_font_catalog(), 'label' ),
    ) );

    $wp_customize->add_setting( 'hexcode_custom_font_file', array(
        'default'           => 0,
        'sanitize_callback' => 'hexcode_sanitize_font_attachment',
        'validate_callback' => 'hexcode_validate_font_attachment',
    ) );
    $wp_customize->add_control( new WP_Customize_Media_Control(
        $wp_customize,
        'hexcode_custom_font_file',
        array(
            'label'           => 'Upload skrifttype',
            'description'     => 'Vælg en WOFF2-, WOFF-, TTF- eller OTF-fil.',
            'section'         => 'hexcode_appearance_typography',
            'active_callback' => 'hexcode_custom_font_selected',
        )
    ) );

    $wp_customize->add_setting( 'hexcode_text_color', array(
        'default'           => '#000000',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'hexcode_text_color',
        array(
            'label'       => 'Tekstfarve',
            'description' => 'Sidens tekstfarve. Headerens farver vælges separat.',
            'section'     => 'hexcode_appearance_typography',
        )
    ) );
}
add_action( 'customize_register', 'hexcode_customize_typography', 40 );

function hexcode_custom_font_selected( $control ) {
    return 'custom' === $control->manager->get_setting( 'hexcode_font_family' )->value();
}
