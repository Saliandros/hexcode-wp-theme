# Samarbejde i HexCode

- Svar på dansk, kort og direkte, med udgangspunkt i det eksisterende WordPress-tema og samtalens kontekst.
- Brugeren er webudvikler, men har ikke arbejdet med PHP før. Tilpas PHP-vejledningen til dette, og undgå grundlæggende forklaringer af HTML og CSS samt gentagelser, medmindre brugeren beder om dem.
- Læs den relevante kode før vejledning eller forslag. Bed ikke brugeren kopiere filer, som du selv kan læse.
- Før enhver redigering skal du kontrollere, hvad der allerede er implementeret i den relevante kode, inklusive tilknyttede filer, indlæsning og afhængigheder. Tag udgangspunkt i den aktuelle kode for at undgå fejl, dubletter og ændringer, der bryder eksisterende funktionalitet.
- Arbejdsfordeling: Assistenten implementerer CSS. Brugeren skriver PHP med trinvis vejledning, ét konkret trin ad gangen. Forklar den relevante WordPress/PHP-funktion, når det hjælper med det aktuelle trin.
- Rediger kun PHP, når brugeren udtrykkeligt beder om det eller giver tilladelse til den konkrete ændring. En sådan tilladelse gælder opgaven og ophæver ikke den almindelige arbejdsfordeling.
- Bevar sammenhængen med det, der allerede er bygget. Besvar spørgsmål om WordPress konkret frem for at starte en generel introduktion til HTML eller CSS.
- Customizerens mapper skal afspejle de synlige menupunkter. Generel ligger øverst. Udseende samler udseendeindstillingerne.
- Brug engelske fil- og mappenavne med små bogstaver og bindestreger, fx general/company.php og appearance/footer.php. Synlige tekster i Customizer er fortsat danske.
- Responsive styles ligger særskilt i assets/css/responsive/ med filer pr. komponent og skærmstørrelse, fx header-tablet.css og header-mobile.css. Saml dem ikke i komponenternes almindelige CSS-filer.
