CW Theme Bridge 1.9.3 | Christoph Wimmersberger
WordPress ab 6.6, PHP ab 8.1. Für das Child-Theme cs-theme-1-christoph.

Installation
1. Die bisherige Bridge-ZIP sichern. In Complianz den Script Blocker einschalten.
   Den Opt-in-Banner veröffentlichen und die Platzhalter aktivieren.
   Im Complianz-Assistenten unter den verwendeten Drittanbieterdiensten
   Calendly, Google Maps und YouTube auswählen. Die Integrationen aktiv lassen.
   Die Einbettungen von Ausnahmelisten für die Blockierung entfernen, falls nötig.
2. Unter Plugins > Neues Plugin hinzufügen > Plugin hochladen diese ZIP wählen.
   Bestehende CW Theme Bridge ersetzen und prüfen, dass nur eine Bridge aktiv ist.
   Keinen neuen Content-Import und keine manuelle Blog-Reparatur starten.
3. Complianz-Einstellungen nochmals speichern, damit Complianz die Liste seiner
   Regeln aktualisiert. Der Blocker kann die Liste bis zu 30 Minuten zwischenspeichern.
   Dann LiteSpeed-Seitencache und optimierte CSS/JS-Dateien leeren, anschließend
   Hostinger/CDN-Cache leeren. Anonym auf die neue Version prüfen.

Startseite und Navigation in 1.9.3
- Das Vorstellungsvideo steht rechts im Hero. Bis 900 px steht es nach Überschrift,
  Einführungstext und Kennzahlen. Darunter folgt der Abschnitt zur Erstanalyse
  mit dem vorhandenen Kalender. Die Adresse /#formular bleibt erhalten.
- Der Menüpunkt „Transformationen“ führt zu /#transformationen. Unter der
  vorhandenen Überschrift folgen Video- und Textstimmen, dann die Fallbeispiele.
- Auf der Startseite und Über mich erscheinen Janas erster Clip und Daniela.
  Der lokale Videoplayer lädt über eine eigene Complianz-Regel (Marketing).
  Kein automatischer Start. Die MP4 wird mit dem Plugin auf den Webserver
  kopiert und ist dort per Direktlink erreichbar. Nur bei vorliegender
  Veröffentlichungsfreigabe installieren. Uploadgröße der ZIP beachten.
  Design > Customizer > CW – Videos erlaubt alternativ einen YouTube-Link
  für Jana. Ein leeres Jana-Feld verwendet die mitgelieferte Datei.
  Das Vorstellungsvideo ist voreingestellt. Ein leeres Vorstellungsfeld
  stellt die alte Kalenderposition her.
- Der Header zeigt das CW-Logo A mit ausgeschriebenem Namen und den Menüpunkt
  Start. Beide führen zur Startseite. Bei 1250 bis 1399 px bleibt für das Menü
  mehr Platz durch die kompakte Bildmarke. Ein bestehendes WordPress-
  Website-Icon hat Vorrang vor dem mitgelieferten Favicon.
- Die Tabellen der beiden Blogartikel behalten auf breiten Bildschirmen die
  Spalten. Bis 800 px Tabellenbreite stehen die Werte mit Beschriftung untereinander.
  Die Angebots-Tabs sind per Pfeiltasten erreichbar. Preishinweise haben mehr Kontrast.

Medien und Ladeverhalten
- Die Bridge liefert normale Iframes. Ausschließlich Complianz entscheidet über
  Blockierung, Freigabe und Widerruf und zeigt die eigenen Platzhalter an.
  Ohne aktiven Script Blocker oder bei fehlenden Regeln können externe Inhalte
  sofort laden. Es gibt keine zusätzliche Sperre in der Bridge.
- Für Zoom-Clips kennt Complianz 7.5.9 keine eigene Integration. Die Bridge
  meldet das Muster zoom.us/clips/embed/ über cmplz_known_script_tags als
  Marketing an Complianz. Sie speichert keine Einstellungen oder Einwilligungen.
- Der erste Kalender der Startseite lädt bei aktiver Blockierung sofort nach
  Freigabe mit loading="eager". Weitere Kalender verwenden loading="lazy".
  Der Browser bestimmt den genauen Ladezeitpunkt nach Abstand zum Sichtbereich.
  Kein vorzeitiger Verbindungsaufbau zu Calendly durch die Bridge.
- Ein eigener Layoutbereich pro Einbettung hält die Größe des Kalenders, der
  Karte und der Videos beim Wechsel vom Complianz-Platzhalter zum Inhalt stabil.
- „Zur Gratis-Erstanalyse“ steht in der Hauptnavigation und im Mobilmenü.

Prüfung nach dem Update
- Die Dateien cw-interface.js und bridge.js enthalten nur lokale Bedienfunktionen.
  Sie brauchen keine Marketing-Freigabe. Kein eigenes Cookie-Banner aktivieren.
- In einer frischen Sitzung vor Zustimmung und nach Ablehnung prüfen, dass keine
  Medienanfragen an die vier Dienste abgehen. Bei aktiver Blockierung steht im
  Seitenquelltext am jeweiligen iframe src="about:blank" und data-src-cmplz.
  Die Original-Platzhalter anklicken, danach neu laden und Einwilligung widerrufen.
  Do Not Track oder Global Privacy Control können nach den Complianz-Einstellungen
  die Anzeige des Banners beeinflussen.
- Startseite: Tabs und Karten bündig, beide Pfeilpaare und Punkte ausgerichtet,
  unabhängige Slider, Karte über der Adresse. Footer mit Menü, Trainingsraum,
  Kontakt und Social Media inkl. Rechtslinks. Kein DACH- oder doppelter Adressblock.
- /blog/biomechanik-uebungen/ enthält vier Zoom-Clips, Einführung und Übungen 1–3.
- /blog/ganzheitliche-bewegungsanalyse-sinnvoll/ enthält zwei YouTube-Videos
  unter den Überschriften Adrian und Maria. Alle sechs nach Freigabe abspielen.
  Die Bridge ergänzt fehlende Einbettungen bei der Ausgabe anhand der vorhandenen
  Textstellen. Bei geänderten Slugs oder stark verändertem Text Zuordnung prüfen.
  Im Gutenberg-Editor bleiben die bestehenden Inhalte unverändert.
- Die neue Bridge schreibt bei Installation und regulärer Anzeige keine Artikel um.
  Das bisherige manuelle Admin-Werkzeug bleibt separat und wird nicht benötigt.
- Rückweg: Gesicherte vorherige ZIP wieder als Ersatz installieren, Caches leeren.

Testgrenze
Lokaler Test mit der öffentlichen Seitenausgabe, dem PHP-Blocker von Complianz
7.5.9, simulierten WordPress-Einstellungen und dem ausgelieferten Complianz-Skript.
Die externen Medienantworten wurden simuliert. Die Konfiguration in WordPress
und das tatsächliche Abspielen sind nach der Installation live zu prüfen.

Bei jedem Update wiederholen
1. Alle öffentlichen internen Links ab Startseite erfassen. Jede Seite breit,
   schmal und beidseits ihrer Umbruchpunkte prüfen. Horizontalen Überlauf von
   Seite und Karten, gleiche Ober-/Unterkanten und Buttonpositionen je Reihe messen.
2. Insbesondere Blogübersicht, Leistungskarten, Preise, Über mich und Slider
   kontrollieren. Auf der Startseite alle Filter anklicken (6, 3, 2, 1, 6 Karten).
3. Mobile Navigation, Tabs, Slider, Impressum, Datenschutz, Kalender, Karte, beide
   Blogartikel und Einwilligungswechsel prüfen. Administratoransicht separat prüfen.
4. Keine pauschalen globalen Margin-Resets hinzufügen. Bei Darstellungsfehlern
   die generierte Gruppenausgabe und die tatsächlich geladene CSS-Version prüfen.
