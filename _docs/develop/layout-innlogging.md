# Innloggingsside (login.php)

## Bilder

| # | Rolle | Kildefil (`_docs/library/`) | Produksjonsfil (`assets/`) |
|---|-------|-----------------------------|-----------------------------------|
| 1 | Navbar-logo | `Logo3Trans.png` | `images/logo-trans.png` |
| 2 | Banner-video | `videos/Snodekt-skog.mp4` | `videos/snodekt-skog.mp4` |
| 3 | Bakgrunn (hele siden) | `images/amanda-wold-kortnes-H_2uCqop6e8-unsplash.jpg` | `images/skitracks.jpg` |
| 4 | Splash innlogg, venstre | `images/StaverKollen-1.jpg` | `images/staverkollen.jpg` |

## Bakgrunn

- `skitracks.jpg` settes som `background` på `<body>` via CSS-klassen `login-bg` (`BODY_CLASS`-konstant i PHP)
- Bildet dekker hele siden: bak navbar, banner, hint, skjema og footer
- `cover`, `fixed`, ingen overlay

## Seksjoner (ovenfra og ned)

### 1. Navbar (`includes/header.php`)
- Logo venstre, meny hoyre
- Bakgrunnsfarge: `--navy-light`
- Offentlig meny: Hjem | Logg inn | Kontakt oss
- Innlogget meny: Full meny med dropdowns

### 2. Banner (`.login-banner`)
- `snodekt-skog.mp4` spilles automatisk (autoplay, muted, loop, playsinline)
- `poster`-attributt: `skitracks.jpg` (vises mens video laster)
- Mork overlay (`rgba(10, 22, 40, 0.55)`)
- Innhold sentrert:
  - **H1** (bold, hvit): "Innlogging"
  - **H5** (gull, sperret): "GIR ADGANG TIL MEDLOPERNES SIDER"
- Bredde: full
- Hoyde: 200px

### 3. Passord-hint (`.login-hint-section`)
- Sentrert tekst:
  > Passordet bestar av fornavnet ditt (det forste, og for ev. bindestrek) med sma bokstaver,
  > direkte etterfulgt av fodselsdatoen din (i format ddmmyyyy).
  > Et eksempel pa et gyldig passord er **elias23121967**.
- Tekst i `--navy-light`, eksempelet i hvit

### 4. Splash innlogging (`.login-splash-section`)
- Venstre kolonne (4/12, kun desktop):
  - `staverkollen.jpg`, `object-fit: cover`, avrundet hjorne venstre side
- Hoyre kolonne (8/12):
  - Hvitt panel (`.card-panel`) med innloggingsskjema:
    - **E-postadresse**: `<input type="email">` med ledetekst
    - **Passord**: `<input type="password">` med oye-ikon for vis/skjul
    - **Husk meg**: Sjekkboks med tekst "Husk meg (om du kan ...)"
    - **Logg inn**: Gull-knapp, full bredde
  - **NB!** Hvis allerede innlogget vises melding med lenke til dashboard i stedet for skjemaet

### 5. Footer (`includes/footer.php`)
- Bakgrunnsfarge: `--navy-light`
- Tre kolonner: Foreningsinfo | Kontakt | Lenker
- Copyright-linje

## Tekniske detaljer
- `BODY_CLASS = 'login-bg'` defineres for `header.php` inkluderes
- Oye-toggling via inline `<script>` med `togglePassword`-knapp
- CSRF-token pa skjemaet via `csrfField()`
- Flash-meldinger vises fra `header.php` (ikke duplisert i login.php)
- POST-handtering skjer for header inkluderes; redirect ved vellykket innlogging

## Visuelle referanser
- `_docs/develop/innlogging.png` - Bilde av WP-originalen
