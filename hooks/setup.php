<?php

// Ansvar: Registrerer temaets WordPress-funktioner og de steder, hvor menuer kan vises.


// Registrer temaets logo og menuplacering, når WordPress starter temaet.
function hexcode_theme_setup() {
    add_theme_support( 'custom-logo' );
    // Lad WordPress generere sidens title-element i head.
    add_theme_support( 'title-tag' );
    // Lad indlejrede blokke som YouTube-videoer skalere med indholdets bredde.
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/blocks.css' );

    register_nav_menus(
        array(
            'primary' => 'Hovedmenu',
            'secondary' => 'Sidemenu',
            'footer' => 'Footermenu',
            'footer_2' => 'Footermenu 2 (lodret)',
            'footer_3' => 'Footermenu 3 (lodret)',
            'footer_4' => 'Footermenu 4 (lodret)',
            'footer_5' => 'Footermenu 5 (lodret)',
        )
    );
}

add_action( 'after_setup_theme', 'hexcode_theme_setup' );
