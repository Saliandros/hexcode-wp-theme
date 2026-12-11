<?php

// Ansvar: Felter under Udseende → Footer: farve, menuplacering, navigationstype og højde.


function hexcode_customize_footer( WP_Customize_Manager $wp_customize ) {
    // Sektionen oprettes sammen med resten af Udseende i appearance.php.
    
    // Baggrundsfarven gemmes her og bliver til CSS i hooks/styles.php.
    $wp_customize->add_setting(
        'hexcode_footer_background',
        array(
            'default'           => '#222222',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

$wp_customize->add_control(
    new WP_Customize_Color_Control(
        $wp_customize,
        'hexcode_footer_background',
        array(
            'label'   => 'Baggrundsfarve',
            'section' => 'hexcode_footer_colors',
        )
    )
);

// Menuplaceringen bliver til data-menu-alignment i footerens markup.
$wp_customize->add_setting(
    'hexcode_footer_menu_alignment',
    array(
        'default'           => 'center',
        'sanitize_callback' => function ( $value ) {
            return in_array( $value, array( 'center', 'right' ), true )
                ? $value
                : 'center';
        },
    )
);

$wp_customize->add_control(
    'hexcode_footer_menu_alignment',
    array(
        'label'   => 'Menuplacering',
        'section' => 'hexcode_footer_colors',
        'type'    => 'select',
        'choices' => array(
            'center' => 'Midten',
            'right'  => 'Højre',
        ),
    )
);
    // Navigationstypen bestemmer både CSS-layoutet og om op til fem menuer kan vises.
    $wp_customize->add_setting( 'hexcode_footer_navigation_type', array(
        'default' => 'horizontal',
        'sanitize_callback' => function ( $value ) {
            return in_array( $value, array( 'horizontal', 'sidebar' ), true ) ? $value : 'horizontal';
        },
    ) );
    $wp_customize->add_control( 'hexcode_footer_navigation_type', array(
        'label' => 'Navigationstype',
        'description' => 'Ved lodret menu kan du tildele op til fem forskellige menuer under Menuer → Menuplaceringer. Tomme placeringer vises ikke.',
        'section' => 'hexcode_footer_colors',
        'type' => 'select',
        'choices' => array(
            'horizontal' => 'Vandret menu',
            'sidebar' => 'Lodret menu (sidebar)',
        ),
    ) );

    // Gem et fast størrelsesvalg. hooks/styles.php oversætter normal og large til minimumshøjder.
    $wp_customize->add_setting( 'hexcode_footer_size', array(
        'default' => 'normal',
        'sanitize_callback' => function ( $value ) {
            return in_array( $value, array( 'normal', 'large' ), true ) ? $value : 'normal';
        },
    ) );
    $wp_customize->add_control( 'hexcode_footer_size', array(
        'label' => 'Footerhøjde',
        'section' => 'hexcode_footer_colors',
        'type' => 'select',
        'choices' => array(
            'normal' => 'Normal',
            'large' => 'Lang',
        ),
        'description' => 'Minimumshøjde. Footeren vokser, hvis indholdet kræver mere plads.',
    ) );

}

add_action( 'customize_register', 'hexcode_customize_footer', 30 );
