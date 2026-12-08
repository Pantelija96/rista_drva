# Obnova izvornog map interfejsa — 24.11.2026.

## Izvor i bezbedna inspekcija

Vizuelni izvor je neizmenjena arhiva `tree-ngo-prototype-dev-before-laravel.tar.gz` iz nadređenog direktorijuma. Pre izdvajanja provereno je svih 112 stavki: nema apsolutnih putanja, `..` izlaza, simboličkih/hard linkova ni uređaja. Arhiva je izdvojena u `/tmp/ecosync-original-map-ui`, nikada preko Laravel projekta. Git istorija, klijentski zapisi i `.env` nisu menjani.

Korišćeni izvori:

- `nas-zeleni-trag.html`: gornja pretraga/status, dvokolonska mapa i bočna lista, legenda, objašnjenje i kartica ispod mape.
- `index.html`: početna mapa sa zelenim tekstualnim panelom.
- `assets/css/custom.css`: `.ngo-map-toolbar`, `.ngo-map-layout`, `.ngo-tree-sidebar`, `.ngo-tree-select`, `.ngo-tree-detail`, `.ngo-status` i responsive pravila.
- `assets/js/custom.js`: izbor kartice/markera, isticanje izbora, filtriranje i kompozicija detalja.
- `assets/js/data.js`: samo razumevanje strukture demo prikaza; demo podaci nisu preneti u aplikaciju.
- `assets/images/map-serbia.svg` i postojeće ilustracije: vizuelno poređenje izvornog prototipa; lažna karta nije vraćena.

Originalni prototip i prethodno Laravel stanje snimljeni su na 375, 768, 1366 i 1920 px. Snimci su u `/tmp/ecosync-map-comparison/`. Obnovljene kartice i funkcionalni snimci su u `/tmp/ecosync-map-restoration-qa/`. Za čisto poređenje sekcije na nekim screenshot-ima privremeno je sakriven sticky header/skip link samo kroz Playwright screenshot stil; header nije uklonjen iz aplikacije.

## Pronađene razlike

Laravel prikaz je koristio ravnomernu mrežu sedam filtera, listu tekstualnih profilnih linkova i mali generički pregled. Izvor je imao široku pretragu sa statusom u vrhu, krem bočni panel sa velikim dugmadima, označeni izbor, veći format mape i prostranu detaljnu karticu sa slikom, statusom, metapodacima i usvajanjem. Dodatni backend filteri i stvarne kategorije nisu postojali u starom prototipu.

## Obnovljeno

- Gornji red široke pretrage i statusa prati izvorni raspored, dimenzije polja i tipografiju.
- Dodatni stvarni filteri koriste istu Porto vizuelnu gramatiku: kategorija, grad/opština, škola, generacija i vrsta.
- Na malim ekranima pretraga i status su pune širine; dodatni filteri su pod pristupačnim „Dodatni filteri” izborom i slažu se u jednu kolonu kada se otvore.
- Vraćeni su odnos kolona 2:1, krem bočna lista, izbor sa tamnijim okvirom i veliki statusni/metapodatkovni panel ispod mape.
- Slika, naslov, identifikator, status, datum, stvarne koordinate, škola/generacija/grupa i dozvoljeni javni staratelj prikazuju se iz aktuelnog javnog zapisa. Bez fotografije koristi se jasno označen placeholder, bez izmišljene fotografije stabla.
- Kartica ima dugme za zatvaranje, povrat fokusa, vezu ka profilu i „Usvoji drvo” samo kada je stablo stvarno dostupno. CTA otvara postojeći bezbedni obrazac na profilu odgovarajućeg stabla.
- Izbor je označen u bočnoj listi i na markeru; drugi izbor ažurira karticu. Ako filter ukloni zapis, izbor i kartica se zatvaraju. Zoom ne briše važeći izbor.
- Na mobilnom se kartica po izboru dovodi u vidljivo područje; postoji i eksplicitna veza „Otvori izabrane detalje”. Bočna lista ima ograničen scroll radi velikog broja stvarnih zapisa.
- Početna mapa zadržava zeleni panel i nema spoljni border, outline niti border-like senku. Funkcionalne Leaflet kontrole, marker okviri i fokus nisu uklonjeni.

Relevantni stilovi integrisani su u application-owned `resources/css/maps.css`; postojeće izvorne ngo klase iz `app.css` su ponovo korišćene. Vendor Porto datoteke nisu prepisivane. Ikone ostaju Font Awesome Free 6.4.0, bez vraćanja demo emoji simbola.

## Očuvana funkcionalnost i privatnost

Leaflet, OpenStreetMap, clustering, stvarne WGS84 koordinate, javni endpoint, svi filteri i Filament picker-i ostaju. Nisu uvedeni Google Maps, lažne lokacije ni demo produkcijski zapisi. Mapa i dalje razlikuje logičku grupu od vizuelnog klastera i ne sabira prijavljeni grupni broj sa pojedinačnim stablima.

Javni marker payload zadržava postojeće ključeve, uz eksplicitno dodate javne podatke potrebne za karticu. Opis je ograničen na kratak pregled; ceo zapis ostaje na profilu. Relacije su unapred učitane, bez N+1 rasta po markeru. Ne objavljuju se email, telefon, interne beleške, tokeni niti neobjavljeni zapisi. JS koristi textContent/DOM i proverene istovremene javne URL-ove, a ne korisnički HTML kroz innerHTML.

Usvajanje, email potvrde, pristup staratelja, moderacija, galerije, statistike, QR i PDF sertifikati nisu zamenjeni starim demo ponašanjem. Jezički izbor ostaje u gornjem desktop redu / mobilnom meniju. Payment primer ostaje iza podrazumevano isključenog toggle-a.

## Razlike koje namerno ostaju

OSM pločice ne mogu piksel za piksel izgledati kao stara ilustracija Srbije. Stvarne kategorije škola i grupa, dodatni filteri, potvrđeni podaci i privatnost dodaju sadržaj kojeg prototip nije imao. Ne vraćaju se demo poruke, lažni brojevi, izmišljeni staratelji ni prvi automatski odabran izmišljeni zapis. Detalji se otvaraju stvarnim izborom korisnika.

## Provere

Browser QA je izvršen na sve četiri širine i u oba jezika. Provereni su marker/kartica, promena izbora, zatvaranje, prazno stanje, reset i svi filteri, školske/generacijske/grupne veze, usvajanje odgovarajućeg stabla, klasteri, atribucija i HTTP 200 OSM pločice. Nema horizontalnog overflow-a. Vizuelno poređenje prikazuje obnovljenu kompoziciju, ne identičnu kartografiju.

Automatske provere pokrivaju javnu projekciju, privatnost i sve prethodne domenske tokove. Rezultati finalne regresije su u E2E_TEST_REPORT.md. Baza nije migrirana niti menjana za potrebe ove obnove.

Referentni SHA-256 neizmenjene arhive: `f38904c348c62db7c9e896997b520d2cdbf3961b853d96844a302f8ea69a224a`.
