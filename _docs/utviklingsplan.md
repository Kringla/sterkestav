# Utviklingsplan: Skiforeningen Den Sterke Stav

## Context
Konvertering av eksisterende WordPress/Elementor-side til ren PHP/HTML/JS-applikasjon.
Databasen (`sterkestav`) er et selvstendig skjema, helt uavhengig av WordPress, og fullt transportabelt til ethvert webhotell.
Skjemaet i `_docs/Staven_Schema.sql` er opprinnelig et subset fra WP-databasen men er nå en frittstående definisjon som utvides etter behov.

## Teknisk stack
- PHP 8+ (vanilla), HTML5, Bootstrap 5, vanilla JavaScript
- MySQL 8 (XAMPP lokalt / webhotell i produksjon)
- TinyMCE for rik tekst-editor
- phpass-kompatibelt bibliotek for WP-passord-verifisering
- Norsk UI, engelsk kode

---

## Fase 1: Grunnmur (Landingsside + Meny + Innlogging)

### 1.1 Database-oppsett
- Oppdater `_docs/Staven_Schema.sql`:
  - Legg til `role` ENUM('member','admin') DEFAULT 'member' i `users`
  - Ny `posts`-tabell: id, user_id, title, body, image_path, status ENUM('draft','pending','approved','rejected'), created_at, updated_at
- Database: `sterkestav` (konfigurerbart via `config/config.php` og `config.local.php`)

### 1.2 Includes / kjernekomponenter
| Fil | Ansvar |
|-----|--------|
| `includes/db.php` | PDO-tilkobling med feilhåndtering |
| `includes/auth.php` | Session-håndtering, login/logout, isLoggedIn(), isAdmin(), getCurrentUser() |
| `includes/functions.php` | CSRF-tokens, redirect, flash messages, sanitize-hjelpere |
| `includes/header.php` | HTML head, Bootstrap 5 CDN, dynamisk navbar |
| `includes/footer.php` | Footer med kontaktinfo, script-includes |

### 1.3 Forsiden (`index.php`)
- Hero-seksjon med bakgrunnsbilde, logo og "Skiforeningen Den Sterke Stav"
- Sitat-seksjon med historisk sitat
- "Om oss"-seksjon med tekst og plakat-bilde
- Google Maps-embed og kontaktinfo i footer-seksjon
- Responsivt med Bootstrap 5 grid

### 1.4 Innlogging (`login.php`)
- Skjema: e-postadresse + passord + "Husk meg (om du kan ...)" checkbox
- Passordinfo-tekst som på WP-siden
- Verifisering mot eksisterende WP phpass-hashes (støtter `$P$` og `$wp$2y$`)
- CSRF-beskyttelse
- Redirect til dashboard ved vellykket innlogging
- Feilmelding ved ugyldig e-post/passord

### 1.5 Utlogging (`logout.php`)
- Ødelegg session, redirect til forsiden

### 1.6 Navbar / menystruktur
Bootstrap 5 responsive navbar med hamburger-meny på mobil.

**Offentlige lenker:** Hjem | Logg inn | Kontakt oss

**Innloggede medlemmer:**
```
Hjem
For medløperne ▾
  ├── Fremtidig arrangement
  └── Medløpere i Staven
Foreningens pilarer
Oversikter
Scrap Book ▾
  ├── Foto og video
  └── Andre rariteter
Logg ut
```

### 1.7 Styling (`assets/css/style.css`)
- Fargepalett: mørkeblå bakgrunn, gull/gul tekst, hvite paneler
- Bakgrunnsbilder med overlay
- Custom navbar-styling for å matche WP-designet

### 1.8 phpass-bibliotek
- Støtte for WordPress `$P$` (phpass portable) og `$wp$2y$` (bcrypt) hashes
- Enten via Composer-pakke eller enkel PHP-implementasjon

---

## Fase 2: Medlemssider (bygges side for side)

### 2.1 Dashboard (`pages/dashboard.php`)
- Godkjente nyhets-poster i kronologisk rekkefølge
- Knapp "Foreslå nyhet"
- Admin: varsling om ventende poster

### 2.2 Post-system
- **`pages/post-submit.php`** — TinyMCE editor, tittel, bilde-opplasting → status "pending"
- **`pages/post-manage.php`** — Admin: liste ventende poster, godkjenn/avslå

### 2.3 Øvrige sider
Bygges én for én med innhold levert av bruker:
- `pages/events.php` — Fremtidig arrangement
- `pages/members.php` — Medløpere i Staven
- `pages/pillars.php` — Foreningens pilarer
- `pages/overview.php` — Oversikter
- `pages/scrapbook.php` — Scrap Book
- `pages/photos-videos.php` — Foto og video
- `pages/rarities.php` — Andre rariteter

Alle følger mønsteret: auth-sjekk → include header → innhold → include footer.

---

## Fase 3: Finpuss
- Responsiv testing på mobil/tablet/desktop
- Sikkerhetsgjennomgang: XSS, SQL injection, CSRF
- `.gitignore`: config.local.php, uploads/, vendor/
- README med oppsett-instruksjoner

---

## Mappestruktur
```
staven/
├── CLAUDE.md
├── index.php
├── login.php
├── logout.php
├── config/
│   ├── config.php
│   ├── config.local.php (gitignored)
│   └── config.local.example.php
├── includes/
│   ├── db.php
│   ├── auth.php
│   ├── header.php
│   ├── footer.php
│   └── functions.php
├── pages/
│   ├── dashboard.php
│   ├── post-submit.php
│   ├── post-manage.php
│   ├── members.php
│   ├── events.php
│   ├── pillars.php
│   ├── overview.php
│   ├── scrapbook.php
│   ├── photos-videos.php
│   └── rarities.php
├── assets/
│   ├── css/style.css
│   ├── js/app.js
│   └── images/
├── uploads/ (gitignored)
├── _docs/
│   ├── Staven_Schema.sql
│   └── utviklingsplan.md
└── .gitignore
```

---

## Arbeidsflyt
1. Bygg **Fase 1** komplett, test lokalt
2. Bruker laster opp tekst og media per side
3. Bygg side for side i **Fase 2**
4. **Fase 3**: finpuss og deploy

## Verifisering (Fase 1)
1. Importer `_docs/Staven_Schema.sql` i phpMyAdmin → database `sterkestav`
2. Åpne http://localhost/staven/ → forsiden vises med korrekt design
3. Klikk "Logg inn" → innloggingsskjema vises
4. Logg inn med eksisterende bruker → redirect til dashboard
5. Navbar viser korrekte menypunkter for innlogget bruker
6. Logg ut → redirect til forside, navbar viser offentlige lenker
