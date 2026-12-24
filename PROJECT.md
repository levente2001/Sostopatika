# Sóstó Gyógyszertár

Statikus HTML/CSS/JS. Támogatási projekt: GINOP_PLUSZ-2.1.3-24-2025-01384. A kötelező projektinformációk a tamogatasok.html oldalon találhatók; az infoblokk hivatalos, változtatás nélküli arculati elem. A tartalmat pénzügyi zárásig naprakészen kell tartani.

## Élesítés előtti ellenőrzés
- A Kulcs RSS szándékosan inaktív; mintatartalom nem jelenik meg. A tesztadatok korábbi Git-verzióban elérhetők.
- Az online előrendelés és az admin jelenleg inaktív: az üres Firebase konfiguráció, App Check és adatkezelési URL miatt a demo nem lehet éles. Az elérhetőségi/EESZT útvonal működő alternatíva; a statikus GYIK olvasható. A valódi backend konfigurálása és jogosultsági tesztelése után a FIREBASE-SETUP.md alapján lehet bekapcsolni.
- Az élő és a fejlesztői tárhelyet elkülönítve kell kezelni. A Vercel bemutató továbbra is noindex; az Apache/PHP tárhelyen a mellékelt .htaccess szabályait az esetleg meglévő szabályokkal össze kell fésülni, nem vakon felülírni. A robots.txt alapértelmezésben tilt; a pontos éles hoston a robots-production.txt szolgálódik ki. Az éles oldalon az admin noindex marad. Ellenőrizze a tényleges HTTP-fejléceket mindkét hosztnéven, mielőtt az éles oldalt átadja.
- Az eredeti képek (images/01.jpg, images/02.jpg, img/dummies/k_sz2.png, img/dummies/csapat2.png, img/dummies/patika3.png) nem részei a repónak; a meglévő tárhelyen maradjanak meg. Az eredeti weboldalról kért képek fallbackje a jelenlegi éles domain; ha új dokumentumgyökérbe telepít, az eredeti képeket másolja át előtte. Robotvideó csak jóváhagyott fájl és tényleges szolgáltatás esetén kerülhet vissza.
- Aktuális nyitvatartást és munkatársi névsort a patika megerősítéséig ne tegyen közzé. Az eddig működő oldalon és a nyilvántartásban eltérő nyitvatartás szerepel.
- Arculati források: https://www.palyazat.gov.hu/letoltes/67c069ff94ea0eedf957f807; álló RGB infoblokk a hivatalos arculati csomagból https://www.palyazat.gov.hu/letoltes/65c1ed2c455e7c083bb8a3ad, aránytartó PDF→PNG renderelés. Hatályos kézikönyv: https://www.palyazat.gov.hu/letoltes/6a439bc41644acc02c8a57ce.
