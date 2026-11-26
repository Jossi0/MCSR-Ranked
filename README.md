# MCSR Ranked Portal

Dette dokumentet forklarer hvordan nettsiden kjører på Linux/LAMP og hvordan community-innlegg lagres.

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
| `db.php` | Oppretter PDO-forbindelsen til MariaDB |
| `components/community-post.php` | HTML-mal som JavaScript bruker for hvert innlegg |
| `CSS/style.css` | Utseendet på siden og skjemaet |
| `desktop/community.php` | Desktop-utgaven av community-siden; bruker samme API |

## Databaseoppsett

`db.php` leser disse miljøvariablene:

- `DB_HOST`: databasevert. Standard er `localhost`. Bruk `127.0.0.1` når MariaDB kjører på samme server.
- `DB_NAME`: databasenavn. Standard er `mcsr_portal`.
- `DB_USER`: MariaDB-brukeren for nettstedet.
- `DB_PASS`: passordet til den brukeren.

```apache
SetEnv DB_HOST 127.0.0.1
SetEnv DB_NAME mcsr_portal
SetEnv DB_USER databasebrukeren
SetEnv DB_PASS "databasepassordet"
```

### Tabeller og kolonner

Tabellen `Bruker`:

- `MinecraftUUID` — unik spilleridentifikator
- `Brukernavn`
- `Rank`

Tabellen `Post`:

- `PostID` — primærnøkkel med auto-increment
- `MinecraftUUID` — kobles mot spilleren
- `Innhold`
- `Opprettet` — dato/tid, helst med `DEFAULT CURRENT_TIMESTAMP`

## Starte og åpne nettstedet

Prosjektet ligger på serveren under:

```text
/var/www/html/mcsr-ranked
```
