# Skiforeningen Den Sterke Stav - Webapplikasjon

## Prosjektbeskrivelse
Konvertering av WordPress/Elementor-side til ren PHP/JS/HTML-applikasjon for Skiforeningen Den Sterke Stav.
Foreningen er en tradisjonsrik skiforening stiftet 8. februar 1915, for sjøfolk og skipsfarts­interesserte ski­entusiaster.

## Teknisk Stack
- **Backend:** PHP 8+ (vanilla, ingen rammeverk)
- **Frontend:** HTML5, Bootstrap 5, vanilla JavaScript
- **Database:** MySQL 8 via XAMPP (lokal) / ekstern produksjonsserver
- **Rich text editor:** TinyMCE eller Quill (for nyhets-posting)
- **Passord:** WordPress phpass-kompatibel hashing (bibliotek: `hautelook/phpass` eller manuell)
- **Kjøremiljø:** XAMPP på Windows, produksjon på Linux-webhotell

## Mappestruktur
```
staven/
├── CLAUDE.md
├── index.php                  # Landing page (forside)
├── login.php                  # Innlogging
├── logout.php                 # Utlogging
├── config/
│   ├── config.php             # Standard konfigurasjon
│   ├── config.local.php       # Lokale overrides (gitignored)
│   └── config.local.example.php
├── includes/
│   ├── db.php                 # Database-tilkobling (PDO)
│   ├── auth.php               # Autentisering og session-håndtering
│   ├── header.php             # Felles header med navbar
│   ├── footer.php             # Felles footer
│   └── functions.php          # Hjelpefunksjoner
├── pages/                     # Medlemssider (krever innlogging)
│   ├── dashboard.php          # Medlemmenes landingsside med nyheter
│   ├── post-submit.php        # Skjema for å foreslå nyhets-poster
│   ├── post-manage.php        # Admin: godkjenn/avslå poster
│   ├── members.php            # Medlemsoversikt
│   ├── events.php             # Fremtidig arrangement
│   ├── pillars.php            # Foreningens pilarer
│   ├── overview.php           # Oversikter
│   ├── scrapbook.php          # Scrap Book
│   ├── photos-videos.php      # Foto og video
│   ├── rarities.php           # Andre rariteter
│   └── change-password.php    # Bytt passord (også tvungent bytte ved første innlogging)
├── assets/
│   ├── css/
│   │   └── style.css          # Egendefinert styling
│   ├── js/
│   │   └── app.js             # Frontend JavaScript
│   ├── images/                # Statiske bilder (logo, bakgrunner etc.)
│   ├── videos/                # Video-fikler
│   └── audio/                 # Audio-filer
├── uploads/                   # Brukeropplastede filer (gitignored)
├── _docs/                     # Utvikingsbakgrunn (gitignored)
│   ├── develop/               # Filer brukt til beskrivelser av utvikling
│   ├── library/               # Bibliotek, WP-assets
└── .gitignore
```

## Database
- **Lokalt navn:** `sterkestav` (som i config.php) SKAL IKKE ENDRES!!!
- **Produksjon:** Konfigureres via `config.local.php`
- **Skjema:** `C:/xampp/htdocs/mgmt/_dev/SterkeStav_Schema.md` — fullt transportabelt til ethvert webhotell.
- **Passord-hashing:** `bruker`-tabellen bruker standard PHP `password_hash()`.
- **Migrering:** Skjemaet er opprinnelig et subset ekstrahert fra WP-databasen, men er nå en frittstående definisjon som utvides etter behov.

## Autentisering
- Innlogging med e-post + passord
- PHP sessions for tilstandshåndtering
- "Husk meg"-funksjon via persistent session cookie
- CSRF-beskyttelse på alle skjemaer
- **Krav om passordbytte:** `brukere.bytt_passord = 1` settes når mgmt oppretter en konto (kolonnen kommer fra `mgmt/_dev/migrations/005_bytt_passord.sql`). Alle sider som laster `includes/auth.php`, sender da brukeren til `pages/change-password.php` (`enforcePasswordChange()`). Eneste unntak er den siden og `logout.php`. mgmt sender brukeren til samme side med `?from=mgmt`, og brukeren sendes da tilbake til mgmt etter byttet. Så lenge byttet er påkrevd, viser menyen bare «Logg ut». Nytt passord må ha minst 8 tegn, være et annet enn det gamle og kan ikke inneholde fornavnet eller fødselsdatoen (`passwordHasPersonalInfo()`)

## Nyhets-posting
- Alle innloggede medlemmer kan **foreslå** poster (tittel + rik tekst + evt. bilde)
- Admin/redaktør må **godkjenne** før publisering
- Poster vises på medlemmenes dashboard i kronologisk rekkefølge

## Roller
- **member:** Standard-rolle, kan lese alt og foreslå poster
- **admin:** Kan godkjenne/avslå poster, administrere brukere
- Rolle lagres i `users`-tabellen (nytt felt `role` som legges til)

## Menystruktur (fra WordPress)
```
Hjem                          → index.php (offentlig)
Logg inn                      → login.php (offentlig)
For medløperne (innlogget)    → dashboard.php
  ├── Fremtidig arrangement   → pages/events.php
  └── Medløpere i Staven      → pages/members.php
Foreningens pilarer           → pages/pillars.php
Oversikter                    → pages/overview.php
Scrap Book                    → pages/scrapbook.php
  ├── Foto og video           → pages/photos-videos.php
  └── Andre rariteter         → pages/rarities.php
Kontakt oss                   → #kontakt (seksjon på forsiden)
```

## Konvensjoner
- **Språk:** Norsk UI, engelsk kode (variabelnavn, kommentarer, filnavn)
- **PHP:** PDO med prepared statements for alle database-spørringer
- **Sikkerhet:** htmlspecialchars() for all output, CSRF-tokens, input-validering
- **Encoding:** UTF-8 gjennomgående
- **Innrykk:** 4 spaces
- **Filformat:** Unix line endings (LF)

## Utviklingsmiljø
- **Lokal URL:** http://localhost/staven/
- **XAMPP:** Apache + MySQL på Windows 11
- **Editor:** VS Code med Claude Code


## Design prinsipp

Design responsivt slik at siden tilpasser seg ulike skjermstørrelser:
- Mobiltelefoner (smart phones)
- Nettbrett
- Laptop
- Store skjermer

Bruk viewport-bredde, responsive breakpoints og fleksible layouts. 


## Design-retningslinjer
- Fargepalett fra eksisterende WP-side: mørkeblå bakgrunn, gull/gul tekst, hvite paneler
- Logo og foreningsmerke beholdes
- Responsivt design med Bootstrap 5 grid
- Bakgrunnsbilder med overlay (som eksisterende side)
