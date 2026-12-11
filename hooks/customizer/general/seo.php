<?php

// Ansvar: Opretter SEO-felterne i Customizer. hooks/seo.php bruger værdierne på forsiden.


function hexcode_customize_seo( $wp_customize ) {
    // Saml webstedsikon og forsidens metadata i SEO-sektionen.
    $wp_customize->add_section(
        'hexcode_general',
        array(
            'title'    => 'SEO',
            'panel'    => 'hexcode_general_panel',
            'priority' => 40,
        )
    );

    $wp_customize->add_setting(
        'hexcode_meta_title',
        array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    $wp_customize->add_control(
        'hexcode_meta_title',
        array(
            'label'       => 'Meta title (forside)',
            'description' => 'Lad feltet stå tomt for at bruge den almindelige sidetitel.',
            'section'     => 'hexcode_general',
            'type'        => 'text',
        )
    );

    $wp_customize->add_setting(
        'hexcode_meta_description',
        array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        )
    );
    $wp_customize->add_control(
        'hexcode_meta_description',
        array(
            'label'       => 'Meta description (forside)',
            'description' => 'Beskriv kort, hvad hjemmesiden handler om.',
            'section'     => 'hexcode_general',
            'type'        => 'textarea',
        )
    );

    // Flyt WordPress' eksisterende ikonfelt uden at ændre det gemte ikon.
    $site_icon = $wp_customize->get_control( 'site_icon' );
    if ( $site_icon ) {
        $site_icon->section = 'hexcode_general';
    }
}

add_action( 'customize_register', 'hexcode_customize_seo', 30 );
