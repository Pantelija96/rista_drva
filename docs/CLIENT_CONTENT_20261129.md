# Potvrđeni sadržaj — 29.11.2026.

Na izričit zahtev klijenta ažurirani su: posađena stabla 1.230, partnerske škole 20, učenici učesnici sadnje 200+. Ostale prethodno postojeće statistike nisu menjane. English oznake ažurirane su zajedno sa srpskim.

Potvrđeno je 14 imena partnerskih škola za 2025. godinu; ukupna brojka od 20 nije izjednačena sa dužinom dostavljenog istorijskog spiska. OŠ Nikola Tesla je po dodatnoj potvrdi u Vinči, opština Grocka. Napravljeni su stvarni školski zapisi bez izmišljenih adresa, kontakata, koordinata, generacija ili stabala. Postojeći zapis škole je sačuvan; ukupan broj zapisa je sada 15. Istorijski spisak je u config/client_content.php, a brojke/profili ostaju u bazi i administraciji.

ZIP „Slike za sajt-20261129T015315Z-1-001.zip” sadrži 49 JPEG fotografija. Pregledane su kao podaci, bez izvršavanja sadržaja. Izabrana je 31 fotografija sadnje/školskih aktivnosti. Ostalih 18 prikazuje bazar/druženje i nisu označene kao fotografije sadnje. Originalni ZIP ostaje neizmenjen. Album „Sadnja 2025” / „Planting in 2025” nema izmišljenu tačnu lokaciju, datum dana ili povezanu školu. Fotografije su smanjene na najviše 1920px, ponovo kodirane u JPEG i bez EXIF-a; javni nazivi su izvedeni iz SHA-256, bez originalnih WhatsApp naziva. Privatni manifest izvora: storage/app/private/imports/planting-2025.json.

Objavljivanje obavlja eksplicitni ClientContent20261129Seeder, transakciono i ponovljivo bez novih duplikata. Nije dodat u rutinski DatabaseSeeder da ne bi kasnije prepisivao uredničke izmene. SiteStatisticSeeder podrazumevane brojke usklađuje samo pri kreiranju novih zapisa, uz očuvanje postojećih izmena.

Pre udaljenog upisa sačuvan je šifrovan i dekriptovanjem proveren snimak dotaknutih tabela u storage/app/private/backups/content-before-20261129-*.json.enc. Obnova zahteva postojeći APP_KEY; taj ključ se ne menja. Nije bilo migracija niti destruktivnih komandi. Broj stabala je ostao 16. Objava je dala 14 dodatih škola i jedan album sa 31 fotografijom.

Funding izjava ostaje identična ranije odobrenom srpskom tekstu na oba jezika, bez dm logotipa. Naknadno dostavljen zvanični EcoSync logo je uključen 29.11.2026. preko centralne konfiguracije; original je sačuvan. Nije pristupano email nalogu.

Provera: puni automatski paket 86 testova / 991 provera; dodatni ClientContentTest ponovo je prošao sa 14 provera nakon izolovanja test manifesta od stvarnih fotografija. Build i Blade cache prolaze. Browser rezultat desktop/mobilne provere objavljenih podataka dopisan je nakon izvršenja. Nisu slati emailovi.

Browser provera je prošla na 1366px i 390px: potvrđene brojke, 14 istorijskih stavki, Vinča, jedan disclaimer odeljak i album sa 31 slikom. Lightbox i dekodiranje fotografije rade, bez horizontalnog overflow-a. Lokalni QA server je pokrenut sa odgovarajućim privremenim APP_URL; stvarni .env nije menjan. Ukupno optimizovane slike zauzimaju približno 19 MB. Spoljni produkcijski deployment nije deo ove izmene.
