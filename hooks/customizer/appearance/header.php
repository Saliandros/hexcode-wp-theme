<?php

// Ansvar: Felter under Udseende → Header: baggrund, bredde, hjørner og skygge.


function hexcode_customize_appearance_header( $wp_customize ) {
    $colors = array(
        'hexcode_header_background' => array( 'label' => 'Header Baggrund', 'default' => '#f5f5f5', 'description' => 'Baggrundsfarven på headeren.' ),
    );
    foreach ( $colors as $id => $color ) {
        $wp_customize->add_setting( $id, array(
            'default' => $color['default'],
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control(
            $wp_customize,
            $id,
            array( 'label' => $color['label'], 'description' => $color['description'], 'section' => 'hexcode_header_colors' )
        ) );
    }
    $dimensions = array(
        'hexcode_header_width'  => array( 'label' => 'Bredde (%)', 'default' => 100, 'min' => 20, 'max' => 100, 'step' => 1, 'description' => '100 fylder hele bredden. En smallere header centreres.' ),
        'hexcode_header_radius' => array( 'label' => 'Hjørneradius (rem)', 'default' => 0, 'min' => 0, 'max' => 10, 'step' => 0.05, 'description' => 'Afrunder headerens hjørner. 0 giver skarpe hjørner.' ),
    );
    foreach ( $dimensions as $id => $dimension ) {
        $wp_customize->add_setting( $id, array(
            'default' => $dimension['default'],
            'sanitize_callback' => 'hexcode_sanitize_header_dimension',
        ) );
        $wp_customize->add_control( $id, array(
            'label' => $dimension['label'],
            'description' => $dimension['description'],
            'section' => 'hexcode_header_colors',
            'type' => 'number',
            'input_attrs' => array( 'min' => $dimension['min'], 'max' => $dimension['max'], 'step' => $dimension['step'] ),
        ) );
    }

    $wp_customize->add_setting( 'hexcode_header_shadow', array(
        'default' => 'none',
        'sanitize_callback' => 'hexcode_sanitize_header_shadow',
    ) );
    $wp_customize->add_control( 'hexcode_header_shadow', array(
        'label' => 'Skygge',
        'description' => 'Skyggen rundt om hele headeren.',
        'section' => 'hexcode_header_colors',
        'type' => 'select',
        'choices' => array( 'none' => 'Ingen', 'small' => 'Lille', 'medium' => 'Mellem', 'large' => 'Stor' ),
    ) );


}
add_action( 'customize_register', 'hexcode_customize_appearance_header', 30 );

// Kontrollér tallene på serveren, så HTML-feltets grænser ikke kan omgås.
function hexcode_sanitize_header_dimension( $value, $setting ) {
    if ( ! is_numeric( $value ) ) {
        return $setting->default;
    }
    switch ( $setting->id ) {
        case 'hexcode_header_width':
            return max( 20, min( 100, (float) $value ) );
        case 'hexcode_header_radius':
            return max( 0, min( 10, (float) $value ) );
        default:
            return $setting->default;
    }
}

function hexcode_sanitize_header_shadow( $value ) {
    return in_array( $value, array( 'none', 'small', 'medium', 'large' ), true ) ? $value : 'none';
}

