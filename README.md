# NYVEX — Digital experiences, built with purpose

Statische HTML-pagina’s, CSS en Vanilla JavaScript met een PHP/MySQL-contactendpoint. De site bevat geen fictieve klantcases en gebruikt geen analytics-, advertentie- of trackingcode.

## Inhoud

- `index.html` — homepage en contactformulier.
- `over-nyvex.html` — persoonlijke pagina.
- `websiteonderhoud.html`, `faq.html`, `privacy.html`, `voorwaarden.html`, `cookies.html` — informatiepagina’s.
- `404.html`, `robots.txt`, `sitemap.xml` — basis voor foutafhandeling en vindbaarheid.
- `assets/css/style.css`, `assets/js/main.js`, `assets/images/favicon.svg` — vormgeving en interacties.
- `backend/` — CSRF-token, formulierverwerking, databaseverbinding en e-mail.
- `database/nyvex.sql` — tabelschema.
- `projects/projects.json` en `projects/project-detail.php` — eenvoudige projectcatalogus en detailweergave.

## Benodigd

- PHP 8.1 of hoger met `pdo_mysql`, `mbstring` en sessies.
- MySQL 8 of MariaDB met InnoDB.
- Apache met `mod_rewrite`/`AllowOverride` als je de meegeleverde `.htaccess` wilt gebruiken, of vergelijkbare toegangsregels op Nginx.
- Een HTTPS-verbinding voor productie.
- SMTP-account voor betrouwbare bezorging. PHPMailer is optioneel maar aanbevolen.

## Homepagebanner

De homepagebanner gebruikt een lokale mp4 uit `video/` als gedempte achtergrond. Een donkere groen-zwarte gradient blijft zichtbaar wanneer de video niet afspeelt of verminderde beweging is ingesteld. De overlay houdt de tekst leesbaar; de navigatie staat transparant over de banner.

## Lokaal starten

1. Maak een MySQL-database en gebruiker aan. Importeer `database/nyvex.sql`.
2. Kopieer `.env.example` naar `.env` en vul `DB_HOST`, `DB_NAME`, `DB_USER` en `DB_PASS` in. De `.env` staat in de webroot maar wordt door `.htaccess` geblokkeerd; stel op Nginx een expliciete deny-regel in. Plaats hem liever buiten de documentroot als je hosting dat toelaat.
3. Configureer een geldig afzenderadres op een domein waar je mail voor mag versturen en vul SMTP-instellingen in. Laat `.env` buiten versiebeheer en deel SMTP-geheimen niet.
4. Optioneel: installeer PHPMailer als Composer dependency in `vendor/` (`composer require phpmailer/phpmailer`). Als PHPMailer en `SMTP_HOST` zijn ingesteld, gebruikt NYVEX SMTP. Zonder die combinatie probeert PHP `mail()`; daarvoor moet de server een mailtransport hebben.
5. Zet de documentroot op deze map en open de site via een PHP-webserver. Het formulier werkt niet volledig via `file://`.

Voor een snelle lokale preview kun je PHP's ingebouwde webserver starten in de projectmap met `php -S 127.0.0.1:8000`. Maak de database en `.env` eerst aan om het formulier te kunnen opslaan. Een foutmelding bij opslaan is normaal zolang databasegegevens ontbreken.

## Database

Het schema maakt database `nyvex` en tabel `contact_requests` met voornaam, achternaam, e-mailadres, onderwerp, bericht en privacytoestemming. Bij een geldige aanvraag gebruikt PHP PDO met native prepared statements. Het formulier controleert gegevens opnieuw op de server, vraagt een sessiegebonden CSRF-token, gebruikt een honeypot en beperkt herhaald verzenden per sessie.

Heb je de eerdere databaseversie al aangemaakt? Maak eerst een back-up en voer daarna deze migratie uit zodat bestaande aanvragen behouden blijven:

```sql
ALTER TABLE contact_requests
  ADD COLUMN subject VARCHAR(150) NOT NULL DEFAULT 'Bestaande aanvraag',
  MODIFY COLUMN project_type VARCHAR(60) NULL;
```

De oude velden blijven hiermee bestaan; nieuwe aanvragen gebruiken de velden uit het bijgewerkte formulier.

## E-mail

Na een succesvolle database-insert probeert de backend een bericht aan `musabsever2007@gmail.com` en een bevestiging aan de aanvrager te sturen. SMTP/`mail()` moet op de hosting zijn ingericht. Bij een mailprobleem blijft de opgeslagen aanvraag bestaan en wordt de fout naar de PHP error log geschreven; controleer die logs. Gebruik op productie een eigen geauthenticeerde SMTP-service en een afzenderadres op je domein.

## Portfolio beheren

De homepage toont drie portfolio-items uit `projects/projects.json`. De previews staan als geoptimaliseerde afbeeldingen in `assets/images/portfolio/`. Klikbare projectkaarten openen de bijbehorende detailpagina. Voeg nieuwe echte projecten toe aan de JSON-lijst en plaats de eigen screenshot in de genoemde afbeeldingsmap. Velden:

```json
[
  {
    "slug": "voorbeeld-project",
    "name": "Projectnaam",
    "description": "Korte, feitelijke omschrijving.",
    "category": "Zakelijke website",
    "preview": "assets/images/portfolio/voorbeeld.webp",
    "technologies": ["HTML", "CSS", "JavaScript"],
    "url": "https://jouw-project.example",
    "sections": [
      {"heading": "De opdracht", "text": "Beschrijf de echte opdracht."},
      {"heading": "De oplossing", "text": "Beschrijf wat je daadwerkelijk hebt gemaakt."}
    ]
  }
]
```

Detailpagina: `projects/project-detail.php?slug=voorbeeld-project`. Gebruik eigen website-screenshots (bij voorkeur geoptimaliseerde WebP) in `assets/images/portfolio/`. Publiceer geen klantnamen, screenshots of links zonder toestemming. Projectkaart en detailpagina gebruiken dezelfde projectgegevens uit `projects/projects.json`.

## Inhoud om vóór livegang aan te vullen

- Controleer contactgegevens en voeg officiële bedrijfs- en vestigingsgegevens toe waar nodig.
- Privacyverklaring: bevestig providers, bewaartermijnen, beveiligingsmaatregelen en privacyproces.
- Algemene voorwaarden: deze pagina is nadrukkelijk een concept en moet worden ingevuld en juridisch gecontroleerd vóór gebruik.
- Cookiebeleid: controleer externe hosting, font-inrichting en later toegevoegde diensten opnieuw. De huidige site bevat geen cookiebanner omdat er geen tracking is ingebouwd.
- Sitemap: vervang `https://nyvex.nl` als de uiteindelijke domeinnaam anders is.
- Gebruik bij voorkeur lokaal gehoste lettertypen als je Manrope/Inter wilt toevoegen; er is bewust geen externe fontrequest nodig in de huidige site.

## Live zetten

Upload de bestanden naar een PHP-hostingomgeving, stel de webroot zo in dat `.env` niet publiek toegankelijk is, voer het SQL-schema uit, vul productievariabelen in en zet HTTPS aan. Stel de database in met een beperkte databasegebruiker. Controleer PHP error logs, mailbezorging, `.htaccess`-bescherming en alle pagina’s vanaf de echte domeinnaam. Voeg pas analytics of marketingcookies toe nadat beleid en benodigde toestemming daarop zijn ingericht.
