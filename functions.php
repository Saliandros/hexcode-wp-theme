<?php

// Ansvar: Indgangspunkt for temaets PHP. Indlæser opsætning, assets, Customizer og SEO.


// WordPress indlæser denne fil automatisk. Her samler vi temaets funktioner.

// Logo og menuplaceringer.
require_once get_template_directory() . '/hooks/setup.php';

// Skrifttyper og validering, der deles af Customizer og CSS.
require_once get_template_directory() . '/hooks/typography.php';

// Stylesheet og indstillinger, der bliver til CSS.
require_once get_template_directory() . '/hooks/styles.php';

// Felter og sektioner i Customizer.
require_once get_template_directory() . '/hooks/customizer/customizer.php';

// Forsidens titel og metabeskrivelse i HTML-head.
require_once get_template_directory() . '/hooks/seo.php';
