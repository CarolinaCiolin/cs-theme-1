# Christoph Wimmersberger – Arbeitsprotokoll

## Einstieg für die nächste Sitzung

Stand 18.12.2026 · [Website](https://gesundheitscoaching-wimmersberger.com/) · Ausgangspunkt auf main [91d1482](https://github.com/CarolinaCiolin/cs-theme-1/commit/91d1482). Nur Analyse und Dokumentation. Keine Korrektur veröffentlicht. Kein WordPress-Zugang verfügbar.

Ziel ist ein stabiles Layout mit Complianz. Footer und Inhalte nur anhand der freigegebenen Vorlage ändern. Screenshots für Soll-Ist-Abgleich stehen aus. Keine zusätzlichen Texte oder Abschnitte einführen. Diesen Verlauf pro Schritt mit Datum, Befund, geänderten Dateien, Test, Ergebnis, Deployment-Stand und nächstem Schritt ergänzen. Keine Zugangsdaten oder privaten Screenshots ins öffentliche Repo übernehmen.

## 18.12.2026 – Bestandsaufnahme

1. GitHub zeigt ein Parent-Theme, das Child-Theme cs-theme-1-christoph 1.0.3 und CS Blocks. front-page.php liest statisches HTML. Live gibt es zusätzlich Block-Markup, Rank Math, Complianz und CW Theme Bridge (Asset-Version 1.5.0). Das Repo ist kein bestätigtes Abbild der Installation. Kein pauschales Überschreiben.
2. Öffentliche Prüfung der Startseite, vier Leistungen, Über mich, Blog, zwei Artikel, Impressum und Datenschutz. HTTP 200, je eine H1 und Meta-Description. Bei 375, 768 und 1440 px nur auf Datenschutz bei 375 px horizontaler Überstand (381 px). Keine vollständige visuelle Abnahme. Der Kontaktbutton führt zu #formular. Kein Termin gebucht.
3. Im frischen Chromium-Kontext Calendly vor Auswahl, nach Ablehnung weiterhin Kalender und beim Scrollen YouTube-Verbindung. Zwei Calendly- und drei YouTube-iframes mit direktem src im HTML. Ein sessionStorage-Fehler ist ungeklärt. Keine rechtliche Bewertung.
4. Gemeldet wurden manuelle Bridge-Installation, Layoutfehler nach Update, Funktionsausfälle nach Skriptblockierung teils auch nach Zustimmung, unerwünschte Footer-Änderungen und Zusatzbereich. Die damaligen Complianz-Regeln sind unbekannt.
5. Suche nach Bridge im Klon vor diesem Eintrag. Nur main, 90 erreichbare Commits, keine passenden Pfade für Bridge, Complianz oder ZIP, keine Treffer auf cw-theme-bridge, cw-consent oder Complianz im Diff-Verlauf. Keine Pull-Refs oder GitHub-Releases gefunden. *.zip wird ignoriert. Ein separat gespeichertes Paket bleibt möglich.
6. Öffentliche Dateien unter /wp-content/plugins/cw-theme-bridge/assets/ mit ?ver=1.5.0 geprüft. bridge.js steuert Kontaktlinks. bridge.css gestaltet .cwbridge-reach. Dieser Abschnitt steht bereits im HTML vor dem Footer (Überschrift „Bewegungscoaching online im DACH-Raum und persönlich in Neumarkt am Wallersee“). Herkunft im Backend offen. preview-consent.php liefert JavaScript, das u. a. die rechtlichen Links umhängt, ggf. Blog ergänzt und WhatsApp-Text anpasst. Es steuert auch Animationen und Navigation. Die Antwort enthält keinen PHP-Quellcode.
7. Kontrolltest Startseite in Chromium, de-AT, 375 × 812, frische Kontexte. Für alle Varianten externe Anfragen im Testbrowser gesperrt. Jeweils Menü antippen und Sichtbarkeit von header a[href*="/blog/"] prüfen. Normal sichtbar, bei zusätzlicher Blockade nur von preview-consent.php unsichtbar, bei normal geladenem Skript nach Accept sichtbar. Höhe von main 19721 / 19773 / 19721 px. Zusatzbereich jeweils 528 px hoch. Der isolierte Test zeigt eine Abhängigkeit, beweist keine konkrete Complianz-Regel. Der Wechsel von blockiert zu freigegeben im selben Dokument bleibt zu testen.

## Als Nächstes

- Screenshots zuordnen und gewünschten Footer sowie Zusatzbereich bestätigen. Installiertes Bridge-Paket oder passenden Quellstand beschaffen. Vor Änderungen klären, was Plugin, Theme und Seiteninhalt jeweils erzeugen.
- Lokale Navigation, Slider, FAQ und Sichtbarkeit von Inhalten unabhängig von der Freigabe externer Medien halten. Calendly und YouTube separat behandeln. Platz für blockierte Inhalte reservieren.
- Vor und nach jedem einzelnen Fix bei 375, 768 und 1440 px prüfen. Ohne Auswahl, nach Ablehnen, nach nachträglicher Zustimmung ohne Neuladen, nach Reload und nach Widerruf Netzwerk, Layout und Bedienbarkeit vergleichen. Ergebnisse und offene Punkte hier ergänzen.

## 18.12.2026 – Bridge 1.5.1 und unterschiedliche Cache-Stände

1. Originaldatei cw-theme-bridge-1.5.1-layout-map-fix.zip geprüft (SHA-256 dc5a0627ec25defdffb27242f160dd0299cb625ff6b24e34ee423c9863fa747b). Upload im Chat, kein öffentliches Archiv angelegt. Separates Content-Update-Plugin laut Betreiber zum Überschreiben von Texten, hier nicht hochgeladen. Für diese Analyse kein Import. Der vorige Punkt zur fehlenden Bridge-Quelle ist damit für 1.5.1 geklärt.
2. Plugin-Code und Release Notes geprüft. templates/content.php verwendet Gutenberg. 1.5.1 entfernt den DACH-Zusatz und den doppelten Adress-/Creditblock, setzt Maps wieder ein. cwbridge_footer() verändert weiter das HTML, entfernt u. a. site-footer-credit. assets/preview-consent.php liest preview.js aus dem Child-Theme und passt es an. Das dort ausgegebene Footer-JavaScript ist also nicht allein der Bridge zuzurechnen. bridge.js und bridge.css stimmen bytegenau mit der Live-Ausgabe überein. Alle drei geprüften öffentlichen Asset-Antworten waren bei 1.5.0 und 1.5.1 identisch.
3. Startseite mehrfach abgerufen. LiteSpeed HIT mit ?ver=1.5.0 an bridge.js und .cwbridge-reach, vier neue Query-URLs mit LiteSpeed MISS und 1.5.1 ohne .cwbridge-reach. Auch die normale URL lieferte einmal 1.5.1. Unterschiedliche HTML-Stände belegt. Keine Aussage über die aktuell installierte PHP-Version allein aus dem Cache.
4. Chromium de-AT, 375 und 1440 px, je frisches Profil. Bei beiden Versionen Banner beim Erstbesuch sichtbar. Nach Ablehnung und Neuladen cmplz_banner-status=dismissed, Banner weg. Schaltfläche „Manage consent“ bei 1440 px sichtbar, bei 375 px im Test unsichtbar. 1.5.0 mit einem Zusatzbereich, 1.5.1 ohne. Kein Nachweis, dass das Banner grundsätzlich fehlt.
5. cw-theme-bridge.php erzeugt direkte iframe-src für Kalender, Videos und Karte und verlässt sich auf Complianz. In frischem 1.5.1-HTML sechs direkte externe iframe-URLs. Bei ausgeschaltetem Blocker fehlt hier eine eigene Sperre. Blocker-Einstellung im Backend nicht verifiziert.
6. Zuerst WordPress-/LiteSpeed-Seitencache und ggf. Hosting-/CDN-Cache leeren lassen, normale URL anonym wiederholt gegen frische Antwort prüfen. Kein erneuter Content-Import. Danach mobile Möglichkeit zur Änderung der Einwilligung prüfen, lokale UI von externen Einbettungen trennen und Testmatrix oben abarbeiten. Keine Installation oder Cacheänderung erfolgt. Screenshots für verbleibende Abweichungen offen.

## 18.12.2026 – Bridge 1.6.0 als lokales Installationspaket

**Stand** ZIP erstellt, nicht auf WordPress installiert. Keine Änderungen an gespeicherten Artikeln, kein Cache-Purge. Ausgangspunkt ist die hochgeladene 1.5.1. Die Dateien der neuen Bridge sind im Paket, nicht im öffentlichen Git-Stand. Bei späterer Fortsetzung ZIP aus der Sitzung oder dem installierten Plugin heranziehen. SHA-256 von cw-theme-bridge-1.6.0.zip ist fc5abd96793ffb97467bebfc4c5414577300852417c022cdd95b87aeac765ef3.

1. Screenshots mit HTML verglichen. Gutenberg setzt 24 px margin-block-start auf Geschwister in is-layout-flow. assets/bridge.css korrigiert die betroffenen Gruppen (Tabs, Karten, Slider, Punkte und Pfeile). Praxis-Pfeile im HTML ohne die vom alten Skript erwarteten IDs. assets/cw-interface.js verwendet die Pfeile innerhalb des Praxisbereichs, getrennt vom Testimonial-Slider. Lokales Skript aus dem Theme-Stand 91d1482 und dem angepassten Praxis-Slider, statisch ausgeliefert. preview-consent.php nur als Kompatibilitätsdatei.
2. Zielbild ist der schwarze Footer mit vier Spalten, Rechtslinks unter Social Media und Copyright. Veraltete Bridge-Blöcke cwbridge-reach und cwbridge-footer-extra aus der Ausgabe entfernt. Google Maps mit reservierter Fläche über der Trainingsadresse. Kein zusätzlicher Seitenabschnitt.
3. cw-theme-bridge.php, media.php und assets/bridge.js trennen die Oberfläche von den Medien. Kalender, Karte, YouTube und Zoom werden erst nach ausdrücklicher Marketing-Freigabe in Complianz als iframe geladen. Bei Widerruf werden die Frames entfernt. Diese Kategorie ist die Implementierungsannahme und muss zur aktiven Konfiguration passen. Mobile Einstellungen nach Auswahl über das Zahnrad zugänglich.
4. Beide Blogartikel separat mit den in Drive auffindbaren Entwürfen und den veröffentlichten Textstellen abgeglichen. In beiden Live-HTML-Abrufen fehlten sämtliche Einbettungen. Das alte Werkzeug in blog-video-repair.php lief nur manuell. Neue automatische Ergänzung des gerenderten Artikels ohne Datenbankänderung und ohne erneuten Import. Pro Video auf vorhandene Einbettung prüfen. Änderungen an Slugs und Textankern erneut testen.
   - /blog/biomechanik-uebungen/ enthält vier Zoom-Clips, nach der Einleitung zur Reihenfolge und dem ersten Erklärabsatz der drei Übungen.
   - /blog/ganzheitliche-bewegungsanalyse-sinnvoll/ enthält zwei YouTube-Einbettungen direkt nach den Zwischenüberschriften Adrian und Maria. Das sind die im Blogentwurf angegebenen Beispiele.
5. PHP-8.4-Syntax, JS-Syntax, ZIP-Integrität, sechs Zuordnungen und doppelte HTML-Verarbeitung geprüft. Neun lokale Chromium-Tests mit gespeichertem öffentlichem HTML, PHP-Ausgabefunktion, Theme-CSS und Complianz-Browserskript bestanden (Startseite und beide Artikel bei 375, 768 und 1440 px). Keine externen Medienanfragen vor Auswahl und nach Ablehnung im Test. Zustimmung nach Ablehnung, Neuladen und Widerruf getestet. Slot-Höhen stabil. Externe Antworten im Layouttest simuliert. Separater Abruf aller vier Zoom-Frames HTTP 200, YouTube-Verbindung im Testnetz fehlgeschlagen. Abspielen nicht bestätigt. Kein vollständiger Test auf einem WordPress-Server mit aktivem serverseitigem Script Blocker.
6. Als Nächstes vorhandene Bridge sichern, ZIP als Ersatz installieren, LiteSpeed- und Hosting-/CDN-Caches leeren, anonyme Ausgabe auf 1.6.0 prüfen. Keine manuelle Blog-Reparatur oder Content-Import erforderlich. Complianz-Kategorie, Scriptsperre und Wiedergabe beider Artikel sowie Karte und Buchung im Zielsystem abnehmen. Rückweg über vorherige ZIP und Cacheleerung.

## 18.12.2026 – Download der Bridge 1.6.0

Der lokale Dateilink funktionierte beim Nutzer nicht. Private Downloadseite in der Cloud-Vorschau auf Port 3000 eingerichtet. Der Browser-Test am Dienst lieferte eine bytegleiche, intakte ZIP mit der obigen Prüfsumme. Kein öffentlicher Paket-Upload, keine Änderung an WordPress. Der Link ist an die Cloud-Umgebung gebunden.

## 18.12.2026 – Zweiter Downloadtest

Auch der erste Vorschau-Button funktionierte beim Nutzer nicht. Externer Abruf ohne Sitzung ergab HTTP 401. Die aktualisierte private Seite enthält die ZIP direkt und benötigt beim Klick keinen zweiten Serverabruf. In Chromium lokal bytegleich getestet. Authentifizierung für die Seite bleibt erforderlich. Zusätzlich Dateilink für Codex im Chat. Erfolg beim Nutzer offen. Keine Änderung am Plugin oder an WordPress.

## 18.12.2026 – Paketübergabe

Die ZIP der Bridge 1.6.0 wurde mit Zustimmung privat in Google Drive hinterlegt. Größe und SHA-256 stimmen mit dem geprüften Paket überein. Keine öffentliche Freigabe. Die Installation in WordPress bleibt offen.

## 18.12.2026 – 1.6.0 live, Korrekturpaket 1.6.1

- Betreiber meldet sichtbare Änderungen erst nach Hostinger-Purge. Startseite danach mit LiteSpeed HIT sowie MISS und jeweils Hostinger-CDN MISS abgerufen. Beide zeigen 1.6.0. Ursache für frühere Abweichung nicht eindeutig nachweisbar. Nach Updates erst LiteSpeed und dann Hostinger leeren, anonyme Ausgabe prüfen.
- Live-HTML der beiden Artikel enthält die vorgesehenen vier Zoom- und zwei YouTube-Plätze. Startseite in Chromium ohne externe Anfragen beim Erstbesuch und nach Ablehnung, sechs Frames nach Zustimmung. Externe Antworten im Test abgefangen, Wiedergabe offen.
- Reproduzierter Versatz der Ablaufkarten durch .steps.is-layout-flow > .st mit oberen Abständen 0/24/24/24 px. Korrektur in assets/bridge.css auf 0/0/0/0. Zusätzlich sticky Header für angemeldete Nutzer über 600 px um die Höhe der Adminleiste versetzt. Jeweils mit und ohne simulierte Adminleiste bei 13 Breiten von 320 bis 1440 px geprüft. Kein Admin-Login. JS, Einwilligungslogik und Blog-Ausgabe unverändert.
- ZIP cw-theme-bridge-1.6.1.zip nach Freigabe privat in Drive abgelegt, PHP-Syntax, Archiv und SHA-256 geprüft (c209a1bf57fd9e31456c4040fc52763c3acb8dd6f23f2e45320477d390df8c4b). Noch nicht installiert. Nächster Schritt ist Ersatz der Bridge ohne Content-Import, beide Caches leeren und Live-Ausgabe prüfen.

## 18.12.2026 – Bridge 1.6.2, Designhinweis

Auf Wunsch direkt neben dem Copyright „designed by christianscharbertseo.de“ ergänzt. Nur die Domain verlinkt auf https://christianscharbertseo.de/. Die frühere Bridge entfernte den Link im Child-Theme. Die neue Funktion cwbridge_design_credit in cw-theme-bridge.php ersetzt die frühere Variante oder ergänzt den fehlenden Hinweis genau einmal. assets/bridge.css erlaubt Umbruch auf schmalen Displays. Kein weiterer Footer-Block. Lokaler Test mit Startseite, Blogübersicht, beiden Artikeln und statischer Theme-Vorlage bei 320/375/768/1024/1440 px, Linkziel, doppelte Verarbeitung, PHP-Syntax und ZIP geprüft. Paket cw-theme-bridge-1.6.2.zip enthält 1.6.1, SHA-256 167b6b80cba16300ab7c4949165be7b6a3c2888cefdb19c0dbb3718d5d72dc3f. Keine Installation im Live-System vorgenommen.

Die freigegebene ZIP 1.6.2 wurde privat in Google Drive gespeichert. SHA-256 stimmt mit der getesteten Datei überein. Installation in WordPress noch offen.
