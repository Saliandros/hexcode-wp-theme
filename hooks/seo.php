<?php

// Ansvar: Bruger de gemte SEO-felter til forsidens titel og metabeskrivelse.


// Brug SEO-titlen på forsiden, uden at ændre undersidernes titler.
function hexcode_seo_title( $title ) {
    $seo_title = get_theme_mod( 'hexcode_meta_title', '' );
    if ( is_front_page() && ! is_paged() && '' !== trim( $seo_title ) ) {
        return $seo_title;
    }

    return $title;
}
add_filter( 'pre_get_document_title', 'hexcode_seo_title' );

// Udskriv forsidens beskrivelse i head; esc_attr beskytter HTML-attributten.
function hexcode_seo_description() {
    $description = get_theme_mod( 'hexcode_meta_description', '' );
    if ( is_front_page() && ! is_paged() && '' !== trim( $description ) ) {
        echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'hexcode_seo_description' );
