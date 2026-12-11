<?php

// Ansvar: Felter under Generel → Virksomhed. Værdierne vises i components/navigation/footer.php.


function hexcode_customize_company( $wp_customize ) {
    // Opret sektionen Generel → Virksomhed, som felterne placeres i.
    $wp_customize->add_section( 'hexcode_company', array(
        'title' => 'Virksomhed',
        'panel' => 'hexcode_general_panel',
        'priority' => 40,
    ) );

    // Beskriv kontaktfelterne ét sted, så løkken kan oprette dem ensartet.
    $fields = array(
        'hexcode_company_name' => array( 'label' => 'Virksomhedsnavn', 'type' => 'text' ),
        'hexcode_company_address' => array( 'label' => 'Adresse', 'type' => 'textarea' ),
        'hexcode_company_phone' => array( 'label' => 'Telefon', 'type' => 'text' ),
    );
    foreach ( $fields as $id => $field ) {
        // Registrer den gemte værdi og dens rensning. Kun adressen bevarer linjeskift.
        $wp_customize->add_setting( $id, array(
            'default' => '',
            'sanitize_callback' => 'textarea' === $field['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field',
        ) );
        // Vis feltet i Customizer. Samme ID forbinder feltet med indstillingen ovenfor.
        $wp_customize->add_control( $id, array(
            'label' => $field['label'],
            'type' => $field['type'],
            'section' => 'hexcode_company',
        ) );
    }

    // Styr kun footerlogoets synlighed; selve billedet genbruges fra webstedets logo.
    $wp_customize->add_setting( 'hexcode_footer_show_logo', array(
        'default' => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );
    $wp_customize->add_control( 'hexcode_footer_show_logo', array(
        'label' => 'Vis logo i footeren',
        'description' => 'Genbruger logoet fra Generel → Logo og titel.',
        'section' => 'hexcode_company',
        'type' => 'checkbox',
    ) );
}
// WordPress kalder funktionen, når Customizer bygges; felterne vises ikke på selve siden.
add_action( 'customize_register', 'hexcode_customize_company', 30 );
