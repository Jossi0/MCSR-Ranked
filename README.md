# MCSR Ranked Portal

Dette dokumentet forklarer hvordan nettsiden kjører på Linux/LAMP, hvordan community-innlegg lagres, og hva du gjør hvis noe feiler.

## Slik henger delene sammen

- **Apache** mottar forespørsler fra nettleseren og serverer filene fra `/var/www/html/mcsr-ranked`.
- **PHP** kjører serverkoden i `api.php` og kobler nettsiden til MariaDB.
- **MariaDB** lagrer spillerne i `Bruker` og innleggene i `Post`.
- **MCSR Ranked API** brukes til å kontrollere Minecraft-navnet og hente spillerens UUID, nickname og Elo.
- **JavaScript** i nettleseren henter innleggene, viser dem og sender inn skjemaet.

Flyten for et innlegg er:

1. Nettleseren sender Minecraft-navnet og innholdet til `api.php`.
2. PHP spør MCSR Ranked API om spilleren finnes.
3. PHP oppretter eller oppdaterer spilleroppføringen med UUID, nickname og en rang utledet fra Elo.
4. PHP lagrer innlegget i `Post`.
5. Nettleseren henter innleggene på nytt og viser det nye innlegget.

## Filene som gjør jobben

| Fil | Oppgave |
| --- | --- |
| `community.php` | Community-siden og skjemaet for å skrive innlegg |
| `JS/community.js` | Henter og viser innlegg, åpner skjemaet og sender innsendingen |
| `api.php` | API-et mellom nettleseren, MCSR Ranked og databasen |
| `db.php` | Oppretter PDO-forbindelsen til MariaDB fra miljøvariabler |
| `components/community-post.php` | HTML-mal som JavaScript bruker for hvert innlegg |
| `CSS/style.css` | Utseendet på siden og skjemaet |
| `desktop/community.php` | Desktop-utgaven av community-siden; bruker samme API |

## Databaseoppsett

`db.php` leser disse miljøvariablene:

- `DB_HOST`: databasevert. Standard er `localhost`. Bruk `127.0.0.1` når MariaDB kjører på samme server.
- `DB_NAME`: databasenavn. Standard er `mcsr_portal`.
- `DB_USER`: MariaDB-brukeren for nettstedet.
- `DB_PASS`: passordet til den brukeren.

Ikke legg passordet i PHP-filer eller JavaScript. På Ubuntu med Apache og `mod_php` kan variablene settes i VirtualHost-konfigurasjonen, vanligvis `/etc/apache2/sites-available/000-default.conf`. Legg dem inni `<VirtualHost *:80>` og før `</VirtualHost>`:

```apache
SetEnv DB_HOST 127.0.0.1
SetEnv DB_NAME mcsr_portal
SetEnv DB_USER databasebrukeren
SetEnv DB_PASS "databasepassordet"
```

Bruk den faktiske databaseverten og brukeren din. Etter at du har lagret konfigurasjonen:

```bash
sudo apache2ctl configtest
sudo systemctl reload apache2
```

`Syntax OK` betyr at Apache-konfigurasjonen er gyldig. En `AH00558`-advarsel om `ServerName` hindrer ikke nettstedet i å kjøre.

Databasen må hete `mcsr_portal`. PHP-brukeren trenger tilgang til å lese og skrive i den, inkludert `SELECT`, `INSERT` og `UPDATE`.

### Forventede tabeller og kolonner

Brukertabellen kan hete enten `Bruker` eller `Bruer`. Koden ser etter begge navnene. Den må ha:

- `MinecraftUUID` — unik spilleridentifikator
- `Brukernavn`
- `Rank`

Tabellen `Post` må ha:

- `PostID` — primærnøkkel med auto-increment
- `MinecraftUUID` — kobles mot spilleren
- `Innhold`
- `Opprettet` — dato/tid, helst med `DEFAULT CURRENT_TIMESTAMP`

`MinecraftUUID` i de to tabellene må ha kompatible datatyper. Prosjektet oppretter eller endrer ikke tabellene automatisk.

PHP på serveren må ha PDO MySQL og cURL aktivert. cURL brukes til oppslaget mot MCSR Ranked.

## Starte og åpne nettstedet

Prosjektet ligger på serveren under:

```text
/var/www/html/mcsr-ranked
```

Åpne community-siden på:

```text
http://SERVERENS-IP/mcsr-ranked/community.php
```

Apache må ha lesetilgang til mapper og filer. En vanlig tilgangsinnstilling for offentlige nettsidefiler er:

```bash
sudo chmod -R a+rX /var/www/html/mcsr-ranked
```

Ikke bruk `chmod 777`; nettstedet trenger lesetilgang, ikke at alle kan skrive til filene.

VS Code Live Server viser statiske filer og kjører ikke PHP. Bruk Apache på Linux-serveren for dette oppsettet.

## Feilsøking

| Feil | Hva du sjekker |
| --- | --- |
| Siden vises uten design | Sjekk at `CSS/style.css` kan åpnes fra nettleseren og at mappen har lesetilgang. Linux skiller mellom store og små bokstaver i filnavn. |
| Navigasjon eller innlegg mangler | Sjekk at `JS/community.js`, `JS/components.js` og `components/community-post.php` finnes på serveren og kan leses. |
| «Database credentials are not configured» i Apache-loggen | PHP mottar ikke `DB_USER` og/eller `DB_PASS`. Kontroller `SetEnv` i den aktive VirtualHost-konfigurasjonen og last Apache på nytt. |
| «Access denied for user» | Kontroller MariaDB-bruker/passord og at brukeren har tilgang fra Apache-serveren. |
| «Could not find a Bruker or Bruer table» | Kontroller at en av de to brukertabellene finnes i `mcsr_portal`. |
| «Unknown column» eller manglende tabell | Sammenlign databasen med kolonnelisten over. |
| MCSR-spiller blir ikke funnet | Kontroller Minecraft-navnet og at serveren kan nå `api.mcsrranked.com`. |
| API-feilen er generell | Se serverloggen rett etter feilen: `sudo tail -n 40 /var/log/apache2/error.log`. Ikke del passord fra konfigurasjonen eller logger. |