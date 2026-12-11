<?php

// Ansvar: Fælles skrifttypekatalog og hjælpefunktioner til fontvalg, fontupload og Google Fonts.


// Fælles katalog til fontvælger, CSS og indlæsning. Google-navnet bruges i API-kaldet.
function hexcode_font_catalog() {
    return apply_filters( 'hexcode_font_catalog', array(
        'inter' => array( 'label' => 'Inter', 'css' => '"Inter", sans-serif', 'google' => 'Inter' ),
        'roboto' => array( 'label' => 'Roboto', 'css' => '"Roboto", sans-serif', 'google' => 'Roboto' ),
        'open-sans' => array( 'label' => 'Open Sans', 'css' => '"Open Sans", sans-serif', 'google' => 'Open Sans' ),
        'lato' => array( 'label' => 'Lato', 'css' => '"Lato", sans-serif', 'google' => 'Lato' ),
        'montserrat' => array( 'label' => 'Montserrat', 'css' => '"Montserrat", sans-serif', 'google' => 'Montserrat' ),
        'poppins' => array( 'label' => 'Poppins', 'css' => '"Poppins", sans-serif', 'google' => 'Poppins' ),
        'nunito' => array( 'label' => 'Nunito', 'css' => '"Nunito", sans-serif', 'google' => 'Nunito' ),
        'source-sans-3' => array( 'label' => 'Source Sans 3', 'css' => '"Source Sans 3", sans-serif', 'google' => 'Source Sans 3' ),
        'lora' => array( 'label' => 'Lora', 'css' => '"Lora", serif', 'google' => 'Lora' ),
        'playfair-display' => array( 'label' => 'Playfair Display', 'css' => '"Playfair Display", serif', 'google' => 'Playfair Display' ),
        'arial' => array( 'label' => 'Arial', 'css' => 'Arial, Helvetica, sans-serif' ),
        'system' => array( 'label' => 'Standard', 'css' => 'system-ui, sans-serif' ),
        'verdana' => array( 'label' => 'Verdana', 'css' => 'Verdana, Geneva, sans-serif' ),
        'trebuchet' => array( 'label' => 'Trebuchet MS', 'css' => '"Trebuchet MS", Helvetica, sans-serif' ),
        'georgia' => array( 'label' => 'Georgia', 'css' => 'Georgia, "Times New Roman", serif' ),
        'times' => array( 'label' => 'Times New Roman', 'css' => '"Times New Roman", Times, serif' ),
        'courier' => array( 'label' => 'Courier New', 'css' => '"Courier New", Courier, monospace' ),
        'custom' => array( 'label' => 'Brugerdefineret', 'css' => 'sans-serif' ),
    ) );
}

// Udled CSS-fontnavne fra det samme katalog, som Customizer bruger til valgmuligheder.
function hexcode_font_families() {
    $fonts = wp_list_pluck( hexcode_font_catalog(), 'css' );
    $fonts['custom'] = '"HexCode Custom", sans-serif';
    return $fonts;
}

// Accepter kun et kendt font-ID, og brug Nunito som reserve.
function hexcode_sanitize_font_family( $value ) {
    $fonts = hexcode_font_catalog();
    return is_string( $value ) && isset( $fonts[ $value ] ) ? $value : 'nunito';
}

// Returnér formatet ved et direkte fontlink; ellers behandles linket som et stylesheet.
function hexcode_custom_font_format( $url ) {
    $extension = strtolower( pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
    $formats = array( 'woff2' => 'woff2', 'woff' => 'woff', 'ttf' => 'truetype', 'otf' => 'opentype' );
    return $formats[ $extension ] ?? '';
}

// Tillad fontupload for brugere, der må ændre temaets indstillinger.
function hexcode_font_upload_mimes( $mimes, $user = null ) {
    $allowed = $user ? user_can( $user, 'edit_theme_options' ) : current_user_can( 'edit_theme_options' );
    if ( $allowed ) {
        $mimes['woff2'] = 'font/woff2';
        $mimes['woff'] = 'font/woff';
        $mimes['ttf'] = 'font/sfnt';
        $mimes['otf'] = 'application/vnd.ms-opentype';
    }
    return $mimes;
}
add_filter( 'upload_mimes', 'hexcode_font_upload_mimes', 10, 2 );

// Kontroller medie-ID og fontfilens endelse. Dette er ikke en kontrol af filens indhold.
function hexcode_sanitize_font_attachment( $value ) {
    $id = absint( $value );
    $url = wp_get_attachment_url( $id );
    return $url && hexcode_custom_font_format( $url ) ? $id : 0;
}

// Giv en fejl i Customizer, hvis det valgte medie ikke er en understøttet fontfil.
function hexcode_validate_font_attachment( $validity, $value ) {
    if ( $value && ! hexcode_sanitize_font_attachment( $value ) ) {
        $validity->add( 'invalid_font_file', 'Vælg en WOFF2-, WOFF-, TTF- eller OTF-fil.' );
    }
    return $validity;
}

// CSS2 API kræver ingen API-nøgle. Indlæs kun den valgte Google-skrifttype.
function hexcode_google_font_url( $font_id ) {
    $catalog = hexcode_font_catalog();
    $font = $catalog[ hexcode_sanitize_font_family( $font_id ) ];
    if ( empty( $font['google'] ) ) {
        return '';
    }
    return 'https://fonts.googleapis.com/css2?family=' . rawurlencode( $font['google'] ) .
        ':ital,wght@0,400;0,700;1,400;1,700&display=swap';
}
