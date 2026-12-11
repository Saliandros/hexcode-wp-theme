<?php

// Ansvar: Specialfelt til tekststørrelser. Viser px, mens font-size-control.js gemmer værdien i rem.


// Et genbrugeligt Customizer-felt med forslag og mulighed for selv at skrive.
class Hexcode_Skriftstoerrelse_Control extends WP_Customize_Control {
    public $type = 'hexcode-font-size';
    public $preset_max_px = 96;

    // Indlæs feltets JavaScript i Customizer; det forbinder px-felterne med rem-indstillingen.
    public function enqueue() {
        wp_enqueue_script(
            'hexcode-font-size',
            get_theme_file_uri( 'assets/js/font-size-control.js' ),
            array( 'customize-controls' ),
            filemtime( get_theme_file_path( 'assets/js/font-size-control.js' ) ),
            true
        );
    }

    // Byg valgliste og talfelt. Unikke ID-er forbinder hvert label med det rigtige felt.
    public function render_content() {
        $input_id = $this->id . '-px';
        $list_id = $this->id . '-forslag';
        ?>
        <label for="<?php echo esc_attr( $list_id ); ?>">
            <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
        </label>
        <select id="<?php echo esc_attr( $list_id ); ?>" class="hexcode-font-presets">
            <option value="">Brugerdefineret</option>
            <?php foreach ( array( 8, 9, 10, 11, 12, 14, 16, 18, 20, 24, 28, 32, 36, 48, 64, 72, 96 ) as $size ) : ?>
                <?php
                // Forslagene kan begrænses, uden at begrænse manuel indtastning.
                if ( $size > $this->preset_max_px ) {
                    continue;
                }
                ?>
                <option value="<?php echo esc_attr( $size ); ?>" <?php selected( (float) $this->value() * 16, $size ); ?>><?php echo esc_html( $size . ' px' ); ?></option>
            <?php endforeach; ?>
        </select>
        <label for="<?php echo esc_attr( $input_id ); ?>">Størrelse i px</label>
        <?php // Ingen direkte setting-link: JavaScript omregner px til rem først. ?>
        <input
            id="<?php echo esc_attr( $input_id ); ?>"
            class="hexcode-font-size"
            type="number"
            min="8" max="96" step="0.1"
            value="<?php echo esc_attr( (float) $this->value() * 16 ); ?>"
        >
        <p class="description">
            <a href="https://typescale.com/" target="_blank" rel="noopener noreferrer">Find inspiration på TypeScale</a>
        </p>
        <?php
    }
}
