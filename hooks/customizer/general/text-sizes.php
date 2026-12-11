<?php

// Ansvar: Opretter størrelsesfelter pr. skærmstørrelse. hooks/styles.php omsætter værdierne til CSS.


function hexcode_customize_font_sizes( $wp_customize ) {
    require_once __DIR__ . '/font-size-control.php';

    // Hver skærmstørrelse får sin egen undermenu under Generel.
    $devices = array( 'desktop' => 'Desktop', 'tablet' => 'Tablet', 'mobile' => 'Mobil' );
    $priority = 10;
    foreach ( $devices as $device => $label ) {
        $wp_customize->add_section( 'hexcode_text_' . $device, array(
            'title'    => 'Tekststørrelse – ' . $label,
            'panel'    => 'hexcode_general_panel',
            'priority' => $priority,
        ) );
        $priority += 10;
    }

    // Felterne viser px, men indstillingerne gemmes fortsat i rem.
    $font_sizes = array(
        'hexcode_title_size' => array( 'label' => 'Titlens skriftstørrelse (px)', 'default' => 1.5, 'priority' => 21 ),
        'hexcode_motto_size' => array( 'label' => 'Mottoets skriftstørrelse (px)', 'default' => 1, 'priority' => 41 ),
        'hexcode_menu_size' => array( 'label' => 'Linkstørrelse (px)', 'default' => 1, 'priority' => 60 ),
    );

    foreach ( $font_sizes as $id => $font_size ) {
        // Genbrug skærmstørrelserne fra sektionerne ovenfor.
        foreach ( $devices as $device => $label ) {
            $suffix = 'desktop' === $device ? '' : '_' . $device;
            $setting_id = $id . $suffix;
            // Indtil en særskilt størrelse vælges, følger den desktopstørrelsen.
            $default = '' === $suffix ? $font_size['default'] : get_theme_mod( $id, $font_size['default'] );
            $wp_customize->add_setting(
                $setting_id,
                array(
                    'default'           => $default,
                    'sanitize_callback' => 'hexcode_sanitize_font_size',
                )
            );
            $wp_customize->add_control(
                new Hexcode_Skriftstoerrelse_Control(
                    $wp_customize,
                    $setting_id,
                    array(
                        'label'         => $font_size['label'],
                        'section'       => 'hexcode_text_' . $device,
                        'priority'      => $font_size['priority'],
                        'preset_max_px' => in_array( $id, array( 'hexcode_motto_size', 'hexcode_menu_size' ), true ) ? 28 : 96,
                    )
                )
            );
        }
    }
}

add_action( 'customize_register', 'hexcode_customize_font_sizes', 30 );

// Alle tekstfelter tillader manuel indtastning fra 8 til 96 px (0.5 til 6 rem).
function hexcode_sanitize_font_size( $value, $setting ) {
    if ( ! is_numeric( $value ) ) {
        return $setting->default;
    }

    return max( 0.5, min( 6, (float) $value ) );
}
