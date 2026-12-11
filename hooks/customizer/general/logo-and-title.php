<?php

// Ansvar: Felter under Generel → Logo og titel samt kontrol af, at headerens forsidelink har indhold.


function hexcode_customize_logo( $wp_customize ) {
    // Webstedets identitet samles under Generel.
    $section = $wp_customize->get_section( 'title_tagline' );
    if ( $section ) {
        $section->title = 'Logo og titel';
        $section->panel = 'hexcode_general_panel';
    }

    $motto = $wp_customize->get_control( 'blogdescription' );
    if ( $motto ) {
        $motto->label = 'Motto';
        $motto->priority = 40;
    }

    // Priority bestemmer rækkefølgen: logo, titel med størrelse, motto med størrelse.
    $logo = $wp_customize->get_control( 'custom_logo' );
    if ( $logo ) {
        $logo->priority = 10;
    }
    $title = $wp_customize->get_control( 'blogname' );
    if ( $title ) {
        $title->priority = 20;
    }

    // Skjul også standardlogoet, når man kun ønsker tekst i headeren.
    $wp_customize->add_setting(
        'hexcode_show_logo',
        array(
            'default'           => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
        )
    );
    $wp_customize->add_control(
        'hexcode_show_logo',
        array(
            'label'    => 'Vis logo',
            'section'  => 'title_tagline',
            'type'     => 'checkbox',
            'priority' => 11,
        )
    );

    // Separate bredder bevarer muligheden for et mindre logo på små skærme.
    foreach ( array(
        'desktop' => array( 'label' => 'Logobredde – Desktop (px)', 'default' => 150 ),
        'tablet'  => array( 'label' => 'Logobredde – Tablet (px)', 'default' => 80 ),
        'mobile'  => array( 'label' => 'Logobredde – Mobil (px)', 'default' => 80 ),
    ) as $device => $width ) {
        $id = 'hexcode_logo_width_' . $device;
        $wp_customize->add_setting( $id, array(
            'default'           => $width['default'],
            'sanitize_callback' => 'hexcode_sanitize_logo_width',
        ) );
        $wp_customize->add_control( $id, array(
            'label'       => $width['label'],
            'section'     => 'title_tagline',
            'priority'    => 12,
            'type'        => 'number',
            'input_attrs' => array( 'min' => 16, 'max' => 600, 'step' => 1 ),
        ) );
    }

    // Gem valget som en boolesk værdi; titlen vises som standard.
    $wp_customize->add_setting(
        'hexcode_show_site_title',
        array(
            'default'           => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
        )
    );

    // Vis et afkrydsningsfelt, som styrer indstillingen ovenfor.
    $wp_customize->add_control(
        'hexcode_show_site_title',
        array(
            'label'    => 'Vis titel',
            'section'  => 'title_tagline',
            'type'     => 'checkbox',
            'priority' => 22,
        )
    );
}

add_action( 'customize_register', 'hexcode_customize_logo', 30 );

// Kontrollér kombinationen af felter, før Customizer gemmer ændringerne.
function hexcode_validate_logo_content( $validity, $value, $setting ) {
    $manager = $setting->manager;
    $pending = $manager->unsanitized_post_values();
    $pending[ $setting->id ] = $value;
    $values = array();

    // Brug alle ventende ændringer, så flere felter kan ændres samtidig.
    foreach ( array( 'hexcode_show_logo', 'hexcode_show_site_title', 'blogname' ) as $id ) {
        $values[ $id ] = array_key_exists( $id, $pending )
            ? $pending[ $id ]
            : $manager->get_setting( $id )->value();
    }

    $has_logo = rest_sanitize_boolean( $values['hexcode_show_logo'] );
    $has_title = rest_sanitize_boolean( $values['hexcode_show_site_title'] )
        && '' !== trim( sanitize_text_field( $values['blogname'] ) );

    if ( ! $has_logo && ! $has_title ) {
        $validity->add(
            'hexcode_empty_logo',
            'Vis et logo eller en webstedstitel, så linket til forsiden har indhold.'
        );
    }

    return $validity;
}

foreach ( array( 'hexcode_show_logo', 'hexcode_show_site_title', 'blogname' ) as $id ) {
    add_filter( 'customize_validate_' . $id, 'hexcode_validate_logo_content', 10, 3 );
}
