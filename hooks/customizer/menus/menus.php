<?php

// Ansvar: Tilpasser den indbyggede menu-editor og tilføjer valget af burgermenu på tablet.


// Bevar WordPress' menu-editor med oprettelse, links og menuplaceringer.
function hexcode_customize_menus( $wp_customize ) {
    $panel = $wp_customize->get_panel( 'nav_menus' );
    if ( $panel ) {
        $panel->title = 'Menuer';
    }

    $locations = $wp_customize->get_section( 'menu_locations' );
    if ( $locations ) {
        $locations->title = 'Menuplaceringer';
    }

    // Gem tabletvalget. primary.php sender det videre til menu.js via data-tablet-burger.
    $wp_customize->add_setting( 'hexcode_tablet_burger', array(
        'default' => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );
    $wp_customize->add_control( 'hexcode_tablet_burger', array(
        'label' => 'Brug burgermenu på tablet',
        'section' => 'menu_locations',
        'type' => 'checkbox',
        'priority' => 100,
    ) );
}
add_action( 'customize_register', 'hexcode_customize_menus', 30 );
