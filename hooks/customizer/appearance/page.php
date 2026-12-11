<?php

// Ansvar: Baggrundsfarven under Udseende → Side. hooks/styles.php bruger den på sidens body-element.


function hexcode_customize_appearance_side( $wp_customize ) {
    $colors = array(
        'hexcode_page_background' => array( 'label' => 'Sidens Baggrund', 'default' => '#f5f5f5', 'description' => 'Baggrundsfarven på selve siden.' ),
    );
    foreach ( $colors as $id => $color ) {
        $wp_customize->add_setting( $id, array(
            'default' => $color['default'],
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control(
            $wp_customize,
            $id,
            array( 'label' => $color['label'], 'description' => $color['description'], 'section' => 'hexcode_appearance_page' )
        ) );
    }

}
add_action( 'customize_register', 'hexcode_customize_appearance_side', 30 );
