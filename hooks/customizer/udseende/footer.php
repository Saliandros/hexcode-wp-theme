<?php

function hexcode_customize_footer( WP_Customize_Manager $wp_customize ) {
    // Sektionen oprettes sammen med resten af Udseende i udseende.php.
    
$wp_customize->add_setting(
    'hexcode_footer_min_height',
    array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    )
);

$wp_customize->add_control(
    'hexcode_footer_min_height',
    array(
        'label'       => 'Minimumshøjde (px)',
        'section'     => 'hexcode_footer_colors',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 0,
            'step' => 10,
        ),
    )
);

$wp_customize->add_setting(
    'hexcode_footer_full_width',
    array(
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
    )
);

$wp_customize->add_control(
    'hexcode_footer_full_width',
    array(
        'label'   => 'Baggrund i fuld bredde',
        'section' => 'hexcode_footer_colors',
        'type'    => 'checkbox',
    )
);
}

add_action( 'customize_register', 'hexcode_customize_footer', 30 );
