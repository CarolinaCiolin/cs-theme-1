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
