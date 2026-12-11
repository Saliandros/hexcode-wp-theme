<?php

// Ansvar: Indlæser CSS og JavaScript. Omsætter gemte Customizer-valg til CSS-variabler.


// Indlæs temaets CSS og menu-script gennem WordPress.
function hexcode_enqueue_styles()
{
    $font_id = hexcode_sanitize_font_family(get_theme_mod('hexcode_font_family', 'nunito'));
    $google_font_url = hexcode_google_font_url($font_id);
    $style_dependencies = array();
    $custom_url = '';
    $custom_format = '';
    // Ved uploadet font hentes mediets URL og CSS-format; ellers bruges katalogets skrifttype.
    if ('custom' === $font_id) {
        $attachment_id = hexcode_sanitize_font_attachment(get_theme_mod('hexcode_custom_font_file', 0));
        $custom_url = $attachment_id ? wp_get_attachment_url($attachment_id) : '';
        $custom_format = hexcode_custom_font_format($custom_url);
    }
    if ($google_font_url) {
        wp_enqueue_style('hexcode-google-font', $google_font_url, array(), null);
        $style_dependencies[] = 'hexcode-google-font';
    }

    // Indlæs menuens JavaScript nederst på siden via WordPress, efter markup er tilgængelig.
    wp_enqueue_script(
        'hexcode-menu',
        get_theme_file_uri('assets/js/menu.js'),
        array(),
        filemtime(get_theme_file_path('assets/js/menu.js')),
        true
    );

    // Afhængighederne sikrer, at grundregler indlæses før komponenter og responsivt layout.
    $stylesheets = array(
        'base',
        'blocks',
        'header',
        'navigation',
        'sidebar',
        'footer',
        'footer-menu',
        'responsive/header-tablet',
        'responsive/navigation-tablet',
        'responsive/sidebar-tablet',
        'responsive/footer-tablet',
        'responsive/header-mobile',
        'responsive/navigation-mobile',
        'responsive/sidebar-mobile',
        'responsive/footer-mobile',
    );
    foreach ($stylesheets as $stylesheet) {
        $path = 'assets/css/' . $stylesheet . '.css';
        $handle = 'hexcode-' . str_replace('/', '-', $stylesheet);
        wp_enqueue_style(
            $handle,
            get_theme_file_uri($path),
            $style_dependencies,
            filemtime(get_theme_file_path($path))
        );
        $style_dependencies = array($handle);
    }

    // Temaoplysninger og dynamisk CSS kommer efter de opdelte stylesheets.
    wp_enqueue_style(
        'hexcode-style',
        get_stylesheet_uri(),
        $style_dependencies,
        // Filens ændringstid bruges som version, så browseren henter nye rettelser.
        filemtime(get_stylesheet_directory() . '/style.css')
    );

    // Tilføj @font-face, når der er en gyldig fontfil. Navnet bruges af katalogets custom-valg.
    if ($custom_url && $custom_format) {
        // Et fast CSS-navn gør fontnavn-feltet unødvendigt. URL'en escapes til CSS.
        $css_url = str_replace(array('"', "'", '(', ')', '<', '>', '\\'), array('%22', '%27', '%28', '%29', '%3C', '%3E', '%5C'), esc_url_raw($custom_url));
        wp_add_inline_style('hexcode-style', '@font-face { font-family: "HexCode Custom";' .
            ' src: url("' . $css_url . '") format("' . $custom_format . '"); font-display: swap; }');
    }

    // Overfør Customizers tal til CSS-variabler på logoets tekstområde.
    $title_size = max(0.5, min(6, (float) get_theme_mod('hexcode_title_size', 1.5)));
    $motto_size = max(0.5, min(6, (float) get_theme_mod('hexcode_motto_size', 1)));
    $menu_size = max(0.5, min(6, (float) get_theme_mod('hexcode_menu_size', 1)));
    $line_width = hexcode_sanitize_line_width(get_theme_mod('hexcode_title_motto_line_width', 1)) / 16;
    $logo_width = hexcode_sanitize_logo_width(get_theme_mod('hexcode_logo_width_desktop', 150)) / 16;
    wp_add_inline_style(
        'hexcode-style',
        '.site-header { --logo-bredde: ' . $logo_width . 'rem; }' .
            '.logo-tekst { --titel-stoerrelse: ' . $title_size . 'rem; --motto-stoerrelse: ' . $motto_size .
            'rem; --linje-tykkelse: ' . $line_width . 'rem; }' .
            '.site-navigation, .site-footer { --menu-stoerrelse: ' . $menu_size . 'rem; }'
    );

    // Mobilreglen kommer sidst, så den overtager fra tablet på de mindste skærme.
    foreach (array('tablet' => '48rem', 'mobile' => '30rem') as $device => $breakpoint) {
        $responsive_logo = hexcode_sanitize_logo_width(get_theme_mod('hexcode_logo_width_' . $device, 80)) / 16;
        $responsive_title = max(0.5, min(6, (float) get_theme_mod('hexcode_title_size_' . $device, $title_size)));
        $responsive_motto = max(0.5, min(6, (float) get_theme_mod('hexcode_motto_size_' . $device, $motto_size)));
        $responsive_menu = max(0.5, min(6, (float) get_theme_mod('hexcode_menu_size_' . $device, $menu_size)));
        wp_add_inline_style(
            'hexcode-style',
            '@media (max-width: ' . $breakpoint . ') {' .
                '.site-header { --logo-bredde: ' . $responsive_logo . 'rem; }' .
                '.logo-tekst { --titel-stoerrelse: ' . $responsive_title . 'rem; --motto-stoerrelse: ' . $responsive_motto . 'rem; }' .
                '.site-navigation { --menu-stoerrelse: ' . $responsive_menu . 'rem; } }'
        );
    }

    // Valider farverne igen, før de sættes ind i stylesheetet.
    $background = sanitize_hex_color(get_theme_mod('hexcode_header_background', '#f5f5f5')) ?: '#f5f5f5';
    $page_background = sanitize_hex_color(get_theme_mod('hexcode_page_background', '#f5f5f5')) ?: '#f5f5f5';
    $fonts = hexcode_font_families();
    $font_family = $fonts[$font_id];
    $text_color = sanitize_hex_color(get_theme_mod('hexcode_text_color', '#000000')) ?: '#000000';
    $text = sanitize_hex_color(get_theme_mod('hexcode_header_text', '#000000')) ?: '#000000';
    $motto_color = sanitize_hex_color(get_theme_mod('hexcode_header_motto_color', $text)) ?: $text;
    $hover_color = sanitize_hex_color(get_theme_mod('hexcode_header_hover_color', $text)) ?: $text;
    $active_color = sanitize_hex_color(get_theme_mod('hexcode_header_active_color', $text)) ?: $text;
    $width = max(20, min(100, (float) get_theme_mod('hexcode_header_width', 100)));
    $radius = max(0, min(10, (float) get_theme_mod('hexcode_header_radius', 0)));
    // Kun kendte skygger indsættes i CSS; indstillingen er navnet på en variant.
    $shadows = array(
        'none' => 'none',
        'small' => '0 0.125rem 0.375rem rgb(0 0 0 / 12%)',
        'medium' => '0 0.25rem 1rem rgb(0 0 0 / 16%)',
        'large' => '0 0.5rem 2rem rgb(0 0 0 / 20%)',
    );
    $shadow = $shadows[get_theme_mod('hexcode_header_shadow', 'none')] ?? 'none';
    wp_add_inline_style(
        'hexcode-style',
        'body { background-color: ' . $page_background . '; font-family: ' . $font_family . '; color: ' . $text_color . '; }' .
            '.site-header { --titel-farve: ' . $text . '; --motto-farve: ' . $motto_color . '; --hover-farve: ' . $hover_color .
            '; --aktiv-farve: ' . $active_color . '; --header-baggrund: ' . $background . '; background-color: ' . $background . '; color: ' . $text .
            '; --header-bredde: ' . $width . '%; border-radius: ' . $radius .
            'rem; box-shadow: ' . $shadow . '; }'
    );
    $footer_background = sanitize_hex_color(
        get_theme_mod('hexcode_footer_background', '#222222')
    ) ?: '#222222';

// Footerens faste højder. Minimumshøjde lader stadig footeren vokse med indholdet.
$footer_heights = array('normal' => 400, 'large' => 600);
$footer_size = get_theme_mod('hexcode_footer_size', 'normal');
$footer_min_height = $footer_heights[$footer_size] ?? 400;

wp_add_inline_style(
    'hexcode-style',
    '.site-footer { background-color: ' . $footer_background .
    '; --footer-min-hoejde: ' . $footer_min_height . 'px' .
    '; --hover-farve: ' . $hover_color .
    '; --aktiv-farve: ' . $active_color .
    '; --header-bredde: ' . $width . '%; }'
);
}

add_action('wp_enqueue_scripts', 'hexcode_enqueue_styles');

// Bruges både af Customizer og CSS-genereringen; tallet gemmes i px.
function hexcode_sanitize_line_width($value)
{
    return is_numeric($value) ? max(0.5, min(16, (float) $value)) : 1;
}

function hexcode_sanitize_logo_width($value, $setting = null)
{
    if (! is_numeric($value)) {
        return $setting ? $setting->default : 150;
    }
    return max(16, min(600, (float) $value));
}
