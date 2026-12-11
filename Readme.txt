HexCode – noter til temaet

Redigering af sider
-------------------

Åbn Sider i WordPress og opret eller redigér en side i blokeditoren (Gutenberg).
Brug Afsnit til tekst og links, Overskrift til eksempelvis H2 og Knapper til
links med knapudseende. Angiv destinationen for hver knap i blokkens værktøjslinje.
Du kan også bruge lister, citater, tabeller, grupper, kolonner, billeder,
gallerier, filer, lyd, video og indlejret video som YouTube.

Sidens navn bruges af WordPress som sidetitel. Tilføj en overskriftsblok,
hvis titlen også skal vises i selve indholdet. Brug en H1 til hovedoverskriften
og H2 til afsnitsoverskrifter. Et Afstandsstykke kan give ekstra luft mellem
to blokke, for eksempel mellem en knap og en YouTube-video.

Customizer bruges til temaets globale valg, blandt andet logo, farver,
typografi, navigation og footer. Menupunkter og deres placeringer kan
redigeres under Menuer i Customizer eller Udseende → Menuer i administrationen.

PHP og HTML
-----------

I vores skabeloner skriver vi HTML og åbner PHP dér, hvor noget skal være
variabelt, hentes fra WordPress eller vises ud fra en betingelse.
PHP kører på serveren. Browseren modtager den færdige HTML, CSS og JavaScript.

Eksempel fra forsidelinket:
<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Forside</a>

Her er a-elementet HTML. PHP-delen henter forsiden og skriver adressen
ind i href. esc_url() gør værdien egnet til at blive brugt som et link.

<?php ... ?> = åbner og lukker et område med PHP.
echo = skriver en værdi ud i sidens HTML.
$navn = en PHP-variabel, der holder en værdi.
function = definerer en funktion, som kan kaldes flere gange.
return = returnerer en værdi eller stopper den aktuelle funktion/fil.
if (...) : ... endif; = viser indhold, hvis en betingelse er opfyldt.
else : = det, der skal ske, hvis betingelsen ikke er opfyldt.
foreach = gentager en handling for hvert element i en samling.
array() = en samling værdier, eksempelvis vores liste med skrifttyper.
=> = forbinder en nøgle med dens værdi i et array.
-> = giver adgang til en egenskab eller metode på et objekt.
=== = sammenligner både værdi og datatype.
&& = begge betingelser skal være opfyldt.
|| = mindst én betingelse skal være opfyldt.
! = vender en betingelse om, eksempelvis "ikke slået til".
?? = bruger en reserveværdi, hvis den første værdi mangler eller er null.
// = en PHP-kommentar til den, der læser koden.

Filernes ansvar
---------------

functions.php = WordPress indlæser filen automatisk. Den indlæser temaets hooks.
index.php = fælles skabelon til header, sidemenu, blokindhold og footer.
style.css = temaoplysninger og stylesheet til de dynamiske CSS-regler.
components/navigation/header.php = samler logo-and-title.php og primary.php.
components/navigation/logo-and-title.php = logo, titel og motto i ét forsidelink.
components/navigation/primary.php = hovedmenu, burgerknap og mobilpanel.
components/navigation/secondary.php = sidemenuen, der indlæses inde i main.
components/navigation/footer.php = virksomhedsoplysninger, footermenuer og copyright.
hooks/setup.php = registrerer temafunktioner, menuplaceringer og editorens stilark.
hooks/styles.php = indlæser CSS og JavaScript og omsætter indstillinger til CSS.
hooks/typography.php = fælles fontkatalog, Google Fonts og fontupload.
hooks/seo.php = indsætter forsidens SEO-titel og metabeskrivelse.
hooks/customizer/customizer.php = indlæser Customizer-filer og bestemmer rækkefølgen.
hooks/customizer/general/ = logo, titel, virksomhed, tekststørrelser og SEO.
hooks/customizer/menus/menus.php = tilpasning af menuplaceringer og burgermenu på tablet.
hooks/customizer/appearance/ = felter til side, typografi, header, logo, navigation og footer.
assets/css/blocks.css = fælles blokstile til frontend og blokeditor.
assets/css/responsive/ = tablet- og mobilregler opdelt pr. komponent.
assets/js/menu.js = åbner/lukker mobilpanelet og reagerer på skærmens bredde.
assets/js/font-size-control.js = forbinder px-felterne med de gemte rem-værdier.

Vi deler filerne op efter ansvar. header.php samler komponenter, mens hooks
indeholder funktioner og opsætning.

Indlæsning og WordPress-funktioner
----------------------------------

require_once = indlæser en PHP-fil én gang. Bruges til funktionerne i hooks.
__DIR__ = mappen, som den aktuelle PHP-fil ligger i.
get_template_directory() = filstien til hovedtemaet på serveren.
get_template_part() = indlæser en skabelonkomponent. Stien skrives uden .php.
get_theme_file_uri() = URL til en fil i temaet, eksempelvis logo eller JavaScript.
get_theme_file_path() = filsti på serveren; bruges blandt andet sammen med filemtime().

En filsti bruges af PHP på serveren. En URL bruges af browseren til at hente en fil.

home_url() = henter hjemmesidens adresse; home_url( '/' ) bruges til forsidelinket.
get_bloginfo( 'name' ) = henter webstedstitlen som en værdi.
get_bloginfo( 'description' ) = henter mottoet, der gemmes som WordPress' slogan.
bloginfo() = skriver en oplysning direkte ud i HTML.
language_attributes() = skriver dokumentets sprog og læseretning på html-elementet.
body_class() = giver body de CSS-klasser, WordPress genererer til den aktuelle side.
wp_head() = lader WordPress og plugins indsætte indhold i head, blandt andet CSS.
wp_body_open() = giver WordPress og plugins et sted at indsætte indhold efter body-start.
wp_footer() = lader WordPress og plugins indsætte indhold før body-slut, blandt andet scripts.

have_posts() = kontrollerer, om WordPress har en side eller et indlæg tilbage i loopet.
the_post() = gør den aktuelle side eller det aktuelle indlæg tilgængeligt i skabelonen.
the_content() = viser indholdet med WordPress' blokke og filtre.
add_theme_support( 'wp-block-styles' ) = aktiverer WordPress' supplerende blokstile.
add_theme_support( 'responsive-embeds' ) = gør understøttede indlejringer responsive.
add_editor_style() = indlæser temaets blokstile i editoren.

Hooks: hvornår funktionerne kører
---------------------------------

add_action() = kobler en funktion på en hændelse i WordPress.
add_filter() = kobler en funktion på en værdi, som vi vil ændre og returnere.
Eksempel: = add_action( 'after_setup_theme', 'hexcode_theme_setup' );
Det betyder: Kør hexcode_theme_setup(), når WordPress når after_setup_theme.

De hooks, vi bruger, omfatter:
after_setup_theme = registrering af temaets funktioner.
wp_enqueue_scripts = indlæsning af hjemmesidens CSS og JavaScript.
customize_register = oprettelse og flytning af Customizer-indstillinger.
wp_head = indsættelse af forsidens metabeskrivelse.
pre_get_document_title = mulighed for at ændre sidens dokumenttitel.
upload_mimes = tilføjelse af tilladte fontfiltyper for brugere med temarettigheder.

Prioritet afgør rækkefølgen. Et lavere tal kører før et højere tal.
Vi tilpasser WordPress' standardfelter, efter at WordPress har oprettet dem.

Logo, titel og motto
--------------------

add_theme_support( 'custom-logo' ) = giver temaet understøttelse af et valgt logo.
has_custom_logo() = kontrollerer, om et gyldigt logo er valgt.
wp_get_attachment_image() = genererer billedets HTML fra et medie-ID.

Vi bruger den i stedet for the_custom_logo(), fordi vi selv har lavet linket
rundt om både billede, titel og motto og vil undgå links inde i links.

Intet valgt logo = temaets assets/images/Logo/HexCode Logo.png bruges.
"Vis logo" slået fra = også standardlogoet skjules.
"Vis titel" slået fra = både titel og motto skjules, men mottoets tekst bevares.

Et motto alene kan ikke erstatte logo eller titel.
Customizer afviser en kombination uden synligt logo eller en udfyldt, synlig titel.
Skabelonen undlader også linket, hvis der alligevel ikke er indhold at vise.

Logoets alt-tekst er tom, når webstedstitlen allerede står i samme link.
Hvis kun logoet vises, får billedet en tekst, så linket stadig har et navn.

Navigation og menuplaceringer
-----------------------------

register_nav_menus() = registrerer steder, hvor WordPress-menuer kan vises.
primary = intern nøgle til placeringen Hovedmenu.
secondary = intern nøgle til placeringen Sidemenu.
footer = intern nøgle til placeringen Footermenu.
footer_2 til footer_5 = ekstra menuplaceringer til footerens lodrette layout.

Navnene på de oprettede menuer er frie; en menu skal blot tildeles en placering.

has_nav_menu() = kontrollerer, om en menu er tildelt placeringen.
wp_nav_menu() = genererer HTML-listen med links til den valgte placering.
theme_location = placeringen, menuen skal hentes fra.
menu_class / menu_id = CSS-klasse og HTML-id på menuens liste.
container => false = undlader WordPress' ekstra omsluttende element.
fallback_cb => false = undlader automatisk at vise andre links, hvis menuen mangler.

Menuer → Menuplaceringer i Customizer bruges til at tildele menuer og vælge
burgermenu på tablet. Footerens navigationstype vælges under Udseende → Footer.

Customizer: fra felt til hjemmeside
-----------------------------------

Et panel indeholder sektioner. En sektion indeholder felter, også kaldet controls.
add_panel() / add_section() = opretter grupperingen i Customizer.
add_setting() = beskriver den værdi, der skal gemmes, dens standard og validering.
add_control() = viser feltet, brugeren ændrer værdien med.
get_theme_mod() = henter en temaindstilling; den anden parameter er reserveværdien.
priority på et felt = dets rækkefølge i sektionen.
active_callback = bestemmer, om feltet skal vises, eksempelvis linjetykkelse.

Ændringer vises i Customizers forhåndsvisning. Udgiv gemmer ændringerne til siden.
Vi bruger temaindstillinger til vores egne valg; WordPress' titel og motto er
fortsat WordPress' eksisterende indstillinger.

Eksempel på sammenhængen:
1. Brugeren vælger en størrelse i Customizer.
2. JavaScript omregner tallet fra px til rem og opdaterer indstillingen.
3. PHP henter indstillingen og genererer en CSS-variabel.
4. Det relevante komponentstilark bruger variablen på elementet.

wp_enqueue_style() / wp_enqueue_script() = indlæser CSS og JavaScript gennem WordPress.
wp_add_inline_style() = tilføjer dynamisk CSS til det indlæste stylesheet.

Det er et style-element, ikke et style-attribut på hvert HTML-element.
filemtime() = filens ændringstid; bruges som version, så rettelser giver en ny CSS-URL.

CSS-variabler og størrelser
---------------------------

--titel-stoerrelse = et eksempel på vores CSS-variabler.
var(--titel-stoerrelse, 1.5rem) = bruger variablen eller 1.5rem, hvis den mangler.

Tekststørrelsesfelterne viser px, mens værdierne gemmes i rem.
Logobredde og linjetykkelse gemmes i px og omregnes, når PHP danner CSS.
Beregningen er px / 16 = rem. Eksempel: 24 px / 16 = 1.5rem.

rem følger rodskriftstørrelsen. 16 px er vores udgangspunkt, ikke en tvungen browserindstilling.
Headerbredde bruger procent. Hjørneradius angives direkte i rem.

Titlen har forslag op til 96 px. Motto og menulinks har forslag op til 28 px.
Alle tre tekstfelter tillader manuel indtastning fra 8 til 96 px.
De samme regler gælder desktop, tablet og mobil.

Responsivt layout og burgerpanel
--------------------------------

Media queries vælger CSS efter skærmbredden:
Desktop = over 48rem.
Tablet = over 30rem og op til 48rem.
Mobil = op til 30rem.

Ved 16 px rodstørrelse svarer grænserne til 768 og 480 px.

Tablet viser logo og titel/motto ved siden af hinanden og venstrestillet.
Den almindelige navigation står centreret på sin egen række.
Mobil viser titel/motto under logoet og burgerknappen i højre side.
Indhold og sidemenu står under hinanden på de mindre skærme.
Headerens valgte bredde gælder desktop; på tablet og mobil bruges hele bredden.

På mobil bruges et dialog-element som panel, der glider ind fra højre.
Tablet kan bruge det samme panel via "Brug burgermenu på tablet".
JavaScript flytter den eksisterende menuliste; vi vedligeholder ikke to kopier.
showModal() = åbner dialogen og gør resten af siden utilgængelig, mens den er åben.

Panelet lukkes med krydset, Escape, klik udenfor eller valg af et link.
Ud-animationen afsluttes før dialogen lukkes, og scrollåsen fjernes.
matchMedia() = lader JavaScript reagere på samme breddegrænser som CSS.

Uden JavaScript forbliver den almindelige menu synlig.

aria-expanded = fortæller hjælpemidler, om menuen er åben.
aria-controls = forbinder knappen med panelets id.
aria-label / aria-labelledby = giver knapper og paneler forståelige navne.
aria-hidden = skjuler rent dekorative elementer for skærmlæsere.
prefers-reduced-motion = slår bevægelsesanimationerne fra for brugere, der har valgt det.

Farver, linje og hover
----------------------

Udseende → Side = sidens baggrund.
Udseende → Header = headerbaggrund, bredde, hjørneradius og skygge.
Udseende → Logo og titel = titelfarve, mottofarve, titelhover og skillelinje.
Udseende → Navigation = hoverfarve, aktivfarve og understregningseffekt.
Udseende → Typografi = sidens skrifttype og grundtekstfarve.
Udseende → Footer = baggrundsfarve, menuplacering, navigationstype og minimumshøjde.
Generel → Virksomhed = navn, adresse, telefon og visning af footerlogoet.

Titelfarven bruges også som normalfarve på hovedmenuens links.
Mottoet har sin egen farve. Linjen beholder titlens normale farve ved hover og klik.
Linjen vises kun, hvis både titel og motto er synlige, og den er slået til.
Hover på titel/motto kan slås fra uafhængigt af navigationen.

Hoverlinjen kan starte fra midten, venstre eller højre, eller slås fra.
Aktive menupunkter får aktivfarven og ingen understregning.
Tastaturfokus bruger også hovereffekten; browserens fokusmarkering bevares.
"Ingen" hovereffekt fjerner linjen, men ikke hoverfarven.

Skrifttyper
-----------

hooks/typography.php indeholder det fælles katalog, som både fontvælgeren og CSS bruger.
Nunito er standard, medmindre en anden skrifttype allerede er gemt.
Ved valg af Google Fonts indlæses kun den valgte font via Googles CSS2 API.
Der indlæses normal og kursiv i vægtene 400 og 700. Google Fonts kræver her ingen API-nøgle.
font-display: swap = browseren kan vise reservetypen, mens fonten hentes.

Vælg "Brugerdefineret" for at vælge eller uploade en font i mediebiblioteket.
De understøttede filtyper er WOFF2, WOFF, TTF og OTF.
Vi gemmer mediets ID og genererer en @font-face-regel med navnet "HexCode Custom".
Der skal ikke længere indtastes et fontnavn eller et eksternt link.
En uploadet fil repræsenterer én fontfil; løsningen har ikke separate uploadfelter
til eksempelvis regulær, fed og kursiv eller valg af variable vægtakser.

Validering og sikker HTML
-------------------------

Validering = afviser en ugyldig værdi med en fejlbesked.
Sanitering = renser en værdi eller erstatter den med en tilladt værdi.
Escaping = gør værdien egnet til det sted, hvor den skrives i HTML.
sanitize_text_field() = renser tekst fra et enkelt tekstfelt.
sanitize_textarea_field() = renser tekst, hvor linjeskift må bevares.
sanitize_hex_color() = accepterer gyldige hex-farver.
rest_sanitize_boolean() = omdanner et valg til sand/falsk.
absint() = omdanner en værdi til et ikke-negativt heltal, fx et medie-ID.
esc_url() = beskytter en URL, når den skrives i HTML.
esc_attr() = beskytter en værdi i en HTML-attribut.
esc_html() = beskytter tekst, der skrives mellem HTML-elementer.
WP_Error = en samling fejlbeskeder, som blandt andet Customizer kan vise.

Vores egne sanitize-funktioner begrænser størrelser, godkender fontvalg og
kontrollerer, at det valgte medie har en understøttet fontfilendelse.
Talgrænser kontrolleres i PHP og ikke kun af browserens inputfelt.

SEO
---

add_theme_support( 'title-tag' ) = lader WordPress skrive sidens title-element.

Felterne under SEO gælder forsiden. Undersider beholder WordPress' titler.
Tom SEO-titel = WordPress' almindelige titel bruges.
Tom metabeskrivelse = temaet udskriver ingen description-meta.

Webstedsikonet er WordPress' eksisterende indstilling, som vi har flyttet til SEO.

Afprøvning før udgivelse
-----------------------

Det er værd at skelne mellem syntakstjek, funktionstjek og en visuel browsertest.
En PHP-fil uden syntaksfejl beviser ikke, at layoutet ser rigtigt ud.
Fontupload er kontrolleret i koden, men en faktisk upload er endnu ikke dokumenteret testet.
