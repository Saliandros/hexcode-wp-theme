/* WordPress kalder ready, når feltet og dets gemte indstilling er klar. */
wp.customize.controlConstructor['hexcode-font-size'] = wp.customize.Control.extend({
    ready: function () {
        const control = this;
        const input = control.container.find('.hexcode-font-size')[0];
        const presets = control.container.find('.hexcode-font-presets')[0];

        // Den gemte værdi er rem; brugeren ser altid px.
        function showPixels(rem) {
            const pixels = Math.max(Number(input.min), Math.min(Number(input.max), Number(rem) * 16));
            input.value = Number(pixels.toFixed(4));
            // Markér forslaget, hvis størrelsen findes på listen, ellers brugerdefineret.
            presets.value = Array.from(presets.options).some(function (option) {
                return option.value === input.value;
            }) ? input.value : '';
        }

        showPixels(control.setting.get());
        control.setting.bind(showPixels);

        presets.addEventListener('change', function () {
            if (presets.value === '') {
                input.focus();
                return;
            }
            control.setting.set(Number(presets.value) / 16);
        });

        function saveSize() {
            // Gem først, når feltet indeholder en gyldig størrelse.
            if (input.value === '' || !input.validity.valid) {
                return;
            }

            // Fx 24 px / 16 = 1.5 rem. Customizer opdaterer derefter forhåndsvisningen.
            control.setting.set(Number(input.value) / 16);
        }

        input.addEventListener('input', saveSize);
        input.addEventListener('change', saveSize);
    }
});

// Åbning af en undermenu viser den skærm, som felterne gælder for.
wp.customize.bind('ready', function () {
    ['desktop', 'tablet', 'mobile'].forEach(function (device) {
        wp.customize.section('hexcode_text_' + device, function (section) {
            section.expanded.bind(function (expanded) {
                if (expanded) {
                    wp.customize.previewedDevice.set(device);
                }
            });
        });
    });
});
