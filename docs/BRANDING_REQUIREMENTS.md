# Brending i finansijska podrška — 24.11.2026.

## Zabrana dm logotipa

Ne koristiti dm drogerie markt logo, zamenski/imitirani logo, brend grafike ili stilizovani dm wordmark na sajtu, u galerijama, email porukama, PDF sertifikatima ili QR oznakama. Ne generisati zamenu. Naziv kompanije dozvoljen je u odobrenom tekstu ispod.

U aplikacionim javnim resursima nisu pronađeni namenski dm logo fajlovi. Uklonjeni su renderovani stari finansijerski blok na početnoj, kratka formulacija na „Naš zeleni trag” i „Uz podršku dm” u footeru. Zajednički Porto vendor i nevezani resursi nisu brisani. Originalna prototip arhiva ostaje neizmenjena kao referenca, ne kao aktivan sajt.

## Tačan odobren tekst

Projekat je finansijski podržala kompanija dm drogerie markt kroz konkurs ,,Budućnost koja inspiriše". Za sadržaj i realizaciju Projekta, uključujući, volonterske akcije, isključivo odgovara Primalac donacije, a izneti stavovi ne predstavljaju nužno stavove kompanije dm.

Ne menjati reči, interpunkciju, velika slova ili navodnike. Ne skraćivati i ne predstavljati drugim finansijerskim porukama. HTML escaping navodnika je tehnički dozvoljen; prikazani tekst mora ostati identičan.

Tekst je jednom prikazan u zajedničkom footeru (`.ngo-funding-statement`), na svih šest stranica i profilima koji ga koriste. Početna ga ne ponavlja u posebnoj kartici. Tipografija je čitljiva, sa dobrim kontrastom i prelamanjem na mobilnom. Nema promotivnog dm vizuala.

## Srpski i engleski

Kanonski tekst je `lang/sr/branding.php`, ključ funding_statement. English katalog trenutno izričito koristi taj isti srpski tekst, jer odobren engleski prevod nije dostavljen. Pasus nosi `lang="sr-Latn"` i na engleskoj stranici. Samo neutralni naslov je preveden.

Kada organizacija dostavi odobren engleski tekst, zameniti odgovarajući English ključ tačno dostavljenim tekstom, prilagoditi jezičku oznaku pasusa i test očekivanja, uz zadržavanje srpskog izvora. Ne koristiti automatski pravni prevod.

## S2D2

Odvojeni kredit glasi „Digitalna realizacija: S2D2”, odnosno „Digital implementation: S2D2”. Link je https://s2d2.rs. S2D2 nije deo dm izjave niti se predstavlja kao finansijer. Partnerska sekcija je sačuvana bez izmišljanja partnera.

## Zvanični EcoSync logo — primljen 29.11.2026.

Klijent je dostavio `ЛОГО.png`. Original je sačuvan bez izmena u `public/assets/images/ecosync-logo-original.png`. Za prikaz je korišćen PNG `ecosync-official.png`, dobijen samo uklanjanjem širokih praznih margina (crop 375,135,1010,610); znak, boje i naziv nisu menjani. Sačuvana je originalna svetla pozadina.

U lokalnom okruženju postavljen je `ECOSYNC_LOGO_PATH=assets/images/ecosync-official.png`. Logo se prikazuje u headeru/footeru, favicon-u, ugrađenim email slikama, sertifikatima i QR oznakama. Dokumenti ne ponavljaju naziv EcoSync ispod slike koja ga već sadrži. Provereni su desktop, mobilni i renderovani PDF primeri.

Centralna konfiguracija je `config/branding.php`, a referencu i lokalne/data URI prikaze obezbeđuje `App\Support\BrandAssets`. Web header/footer dele `<x-brand />`; email deli `partials/brand-email`; PDF sertifikati i QR oznake dobijaju istu sliku kroz servis. Favicon koristi isti centralni izbor sa privremenim fallback-om.

Za druga deployment okruženja:

1. Smestiti samostalni odobren PNG/SVG u application-owned lokaciju, npr. `public/assets/images/ecosync-official.png`. PNG je praktičan za zajedničku web/email/PDF upotrebu; proveriti i transparentnu i svetlu podlogu. Ne prepisivati Porto vendor.
2. Postaviti `ECOSYNC_LOGO_PATH=assets/images/ecosync-official.png` u deployment okruženju. Putanja je relativna u odnosu na public/, nikada spoljni URL ili privatni fajl.
3. Pokrenuti `php artisan config:clear` ili obnoviti produkcijski config cache; restartovati dugotrajne mail worker-e ako koriste keširanu konfiguraciju.
4. Pregledati header/footer na desktopu/mobilnom, favicon, test email bez stvarnog trećeg primaoca, oba PDF jezika i QR oznaku. PDF dimenzije čuvaju odnos stranica slike; složen SVG proveriti renderovanjem ili koristiti odobren PNG.

Prazna vrednost vraća privremeni prikaz. Nevažeća putanja ne sme čitati van public/; helper to proverava. Logo u emailu se ugrađuje kao inline attachment, bez potrebe za spoljašnjim image servisom. PDF koristi lokalni data URI i isključene remote resurse.

## Provere i održavanje

MapBrandingTest proverava identičan pun tekst u oba jezika i jednom u footeru, odvojeni kredit, odsustvo starih formulacija, privremeni i centralno konfigurisani logo, bezbednu putanju, email/PDF integraciju i privatnost map kartica. Testovi su izolovani od udaljene baze i SMTP-a. Pri budućem unosu medija urednici moraju poštovati zabranu dm grafike i u galerijskim upload-ima.
