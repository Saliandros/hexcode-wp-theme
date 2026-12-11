<?php

// Ansvar: Fælles valg af hoverfarve, aktivfarve og hovereffekt for hovedmenu og footermenu.


function hexcode_customize_appearance_navigation( $wp_customize ) {
    $colors = array(
        'hexcode_header_hover_color' => array( 'label' => 'Hover', 'default' => '#000000', 'description' => 'Linkfarven ved mus hen over eller fokus med tastaturet. Gælder også titel og motto.' ),
        'hexcode_header_active_color' => array( 'label' => 'Active', 'default' => '#000000', 'description' => 'Farven på den aktuelle menuside og på links, mens de trykkes ned.' ),
    );
    foreach ( $colors as $id => $color ) {
        $wp_customize->add_setting( $id, array(
            'default' => $color['default'],
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control(
            $wp_customize,
            $id,
            array( 'label' => $color['label'], 'description' => $color['description'], 'section' => 'hexcode_appearance_links' )
        ) );
    }
    $wp_customize->add_setting( 'hexcode_menu_hover_effect', array(
        'default'           => 'underline',
        'sanitize_callback' => 'hexcode_sanitize_menu_hover_effect',
    ) );
    $wp_customize->add_control( 'hexcode_menu_hover_effect', array(
        'label'       => 'Hovereffekt',
        'section'     => 'hexcode_appearance_links',
        'type'        => 'select',
        'priority'    => 30,
        'choices'     => array(
            'none' => 'Ingen',
            'underline' => 'Almindelig understregning',
            'left' => 'Understregning fra venstre',
            'right' => 'Understregning fra højre',
        ),
    ) );


}
add_action( 'customize_register', 'hexcode_customize_appearance_navigation', 30 );

function hexcode_sanitize_menu_hover_effect( $value ) {
    return in_array( $value, array( 'none', 'underline', 'left', 'right' ), true ) ? $value : 'underline';
}
