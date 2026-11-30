<?php
/**
 * FAQ – Slik gjør du
 *
 * Accordion-layout med søk og kategorifiltrering.
 * Fokus: nyhetspostering for medløpere og webmaster.
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

define('PAGE_TITLE', 'FAQ – Slik gjør du');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';

$isAdmin = isAdmin();

$faqData = [
    [
        'kategori' => 'Generelt / Komme i gang',
        'ikon'     => '🏠',
        'spm'      => [
            [
                'q' => 'Hvordan logger jeg inn?',
                'a' => '<ol>
                    <li>Gå til forsiden og klikk <strong>Logg inn</strong> i toppmenyen</li>
                    <li>Skriv inn e-postadressen og passordet ditt</li>
                    <li>Klikk <strong>Logg inn</strong></li>
                    <li>Du sendes automatisk til nyhetsfeeden for medløperne</li>
                </ol>
                <div class="faq-note">Merk: Velger du <strong>Husk meg</strong> forblir du innlogget selv om du lukker nettleseren.</div>',
            ],
            [
                'q' => 'Hvordan bytter jeg passord?',
                'a' => '<ol>
                    <li>Klikk <strong>Bytt passord</strong> i toppmenyen</li>
                    <li>Skriv inn nåværende passord, og det nye passordet to ganger</li>
                    <li>Klikk <strong>Lagre nytt passord</strong></li>
                </ol>
                <div class="faq-note">Merk: Det nye passordet må ha minst 8 tegn. Er kontoen din ny, må du bytte passord ved første innlogging før du kan gå videre.</div>',
            ],
            [
                'q' => 'Hva er tilgjengelig for meg som innlogget medløper?',
                'a' => '<p>Etter innlogging har du tilgang til:</p>
                <ul>
                    <li><strong>Nyheter</strong> – godkjente nyhetsinnlegg fra medløperne</li>
                    <li><strong>Foreslå nyhet</strong> – send inn ditt eget innlegg til godkjenning</li>
                    <li><strong>Fremtidig arrangement</strong> – oversikt over kommende arrangementer</li>
                    <li><strong>Medløpere i Staven</strong> – oversikt over foreningens medløpere</li>
                    <li><strong>Foreningens pilarer</strong> – lover, sanger, prosedyrer og referater</li>
                    <li><strong>Oversikter</strong> – statistikk og historikk</li>
                    <li><strong>Scrap Book</strong> – foto, video og andre rariteter</li>
                </ul>',
            ],
            [
                'q' => 'Hvordan logger jeg ut?',
                'a' => '<ol>
                    <li>Klikk <strong>Logg ut</strong> øverst til høyre i toppmenyen</li>
                    <li>Du sendes tilbake til forsiden</li>
                </ol>',
            ],
        ],
    ],
    [
        'kategori' => 'Nyheter – lese og navigere',
        'ikon'     => '📰',
        'spm'      => [
            [
                'q' => 'Hvordan finner jeg nyhetsinnleggene?',
                'a' => '<ol>
                    <li>Klikk <strong>For medløperne</strong> i toppmenyen og velg <strong>Nyheter</strong></li>
                    <li>Alle godkjente innlegg vises som kort, nyeste øverst</li>
                </ol>',
            ],
            [
                'q' => 'Hva betyr kortene med "Se mer …"?',
                'a' => '<p>Nyhetskortene vises i fast størrelse. Hvis innholdet er lengre enn det som får plass:</p>
                <ul>
                    <li>Innholdet kuttes og et <strong>Se mer …</strong>-ikon vises nederst til høyre</li>
                    <li>Klikk <strong>Se mer …</strong> for å ekspandere kortet og lese hele innlegget</li>
                    <li>Klikk igjen for å kollapse kortet</li>
                </ul>',
            ],
            [
                'q' => 'Hvor mange innlegg vises?',
                'a' => '<p>De siste <strong>50 godkjente innleggene</strong> vises på nyhetssiden.</p>',
            ],
        ],
    ],
    [
        'kategori' => 'Foreslå nyhet (alle medløpere)',
        'ikon'     => '✏️',
        'spm'      => [
            [
                'q' => 'Hvordan sender jeg inn et nyhetsinnlegg?',
                'a' => '<ol>
                    <li>Gå til <strong>For medløperne → Nyheter</strong></li>
                    <li>Klikk den gule knappen <strong>Foreslå nyhet</strong> øverst til høyre</li>
                    <li>Fyll ut <strong>Tittel</strong> (obligatorisk)</li>
                    <li>Skriv innholdet i <strong>Innhold</strong>-feltet</li>
                    <li>Legg eventuelt ved et <strong>Bilde</strong> (JPG, PNG, GIF eller WebP, maks 5 MB)</li>
                    <li>Klikk <strong>Send inn</strong></li>
                </ol>
                <div class="faq-note">Merk: Innlegget sendes til webmaster for godkjenning. Det vises <strong>ikke</strong> i nyhetsfeeden før det er godkjent.</div>',
            ],
            [
                'q' => 'Hva skjer etter at jeg har sendt inn?',
                'a' => '<ol>
                    <li>Du får en bekreftelsesmelding: <em>«Nyhet sendt inn til godkjenning!»</em></li>
                    <li>Du sendes automatisk tilbake til nyhetsfeeden</li>
                    <li>Webmaster ser innlegget under <strong>Ventende poster</strong> og godkjenner eller avslår det</li>
                    <li>Hvis godkjent vises innlegget øverst i nyhetsfeeden</li>
                </ol>',
            ],
            [
                'q' => 'Hvilke bildeformater godtas?',
                'a' => '<p>Følgende formater aksepteres:</p>
                <ul>
                    <li>JPG / JPEG</li>
                    <li>PNG</li>
                    <li>GIF</li>
                    <li>WebP</li>
                </ul>
                <p>Maksimal filstørrelse er <strong>5 MB</strong>.</p>
                <div class="faq-tip">Tips: Bruk WebP for best kombinasjon av kvalitet og filstørrelse.</div>',
            ],
            [
                'q' => 'Kan jeg redigere innlegget etter at det er sendt inn?',
                'a' => '<p>Nei. Når innlegget er sendt inn kan du ikke endre det selv. Kontakt webmaster hvis du ønsker å trekke tilbake eller endre innlegget ditt.</p>',
            ],
            [
                'q' => 'Hva skjer hvis jeg avbryter?',
                'a' => '<p>Klikker du <strong>Avbryt</strong> sendes du tilbake til nyhetsfeeden uten at noe lagres.</p>',
            ],
        ],
    ],
];

if ($isAdmin) {
    $faqData[] = [
        'kategori' => 'Godkjenning av poster (webmaster)',
        'ikon'     => '✅',
        'spm'      => [
            [
                'q' => 'Hvordan ser jeg innsendte poster som venter på godkjenning?',
                'a' => '<ol>
                    <li>Gå til <strong>For medløperne → Nyheter</strong></li>
                    <li>Øverst til høyre vises knappen <strong>Ventende poster (n)</strong> – tallet viser antall ubehandlede innlegg</li>
                    <li>Klikk knappen for å gå til godkjenningssiden</li>
                </ol>
                <div class="faq-note">Merk: Knappen vises kun hvis det faktisk finnes ventende poster.</div>',
            ],
            [
                'q' => 'Hvordan godkjenner jeg et innlegg?',
                'a' => '<ol>
                    <li>Gå til <strong>Ventende poster</strong></li>
                    <li>Les gjennom innlegget – tittel, tekst og eventuelt bilde vises i sin helhet</li>
                    <li>Klikk den grønne knappen <strong>Godkjenn</strong> under innlegget</li>
                    <li>Innlegget publiseres umiddelbart i nyhetsfeeden og vises øverst for alle medløpere</li>
                </ol>',
            ],
            [
                'q' => 'Hvordan avslår jeg et innlegg?',
                'a' => '<ol>
                    <li>Gå til <strong>Ventende poster</strong></li>
                    <li>Klikk den røde knappen <strong>Avslå</strong> under innlegget</li>
                    <li>Innlegget fjernes fra ventende-listen og publiseres ikke</li>
                </ol>
                <div class="faq-note">Merk: Det sendes ikke automatisk varsel til innsender ved avslag. Kontakt innsender direkte ved behov.</div>',
            ],
            [
                'q' => 'I hvilken rekkefølge behandles innlegg?',
                'a' => '<p>Ventende poster vises i <strong>kronologisk rekkefølge</strong> – eldste innlegg øverst. Behandle dem gjerne i den rekkefølgen, men det er ingen teknisk hindring for å godkjenne i annen rekkefølge.</p>',
            ],
            [
                'q' => 'Kan godkjente eller avslåtte innlegg angres?',
                'a' => '<p>Ja – bruk <strong>Rediger</strong>-funksjonen og endre feltet <strong>Status</strong> til ønsket verdi (f.eks. fra «Avslått» tilbake til «Venter» eller «Godkjent»).</p>',
            ],
            [
                'q' => 'Hvordan redigerer jeg et innlegg?',
                'a' => '<p>Det finnes to innganger til redigeringssiden:</p>
                <p><strong>A) Fra ventende poster</strong> (før godkjenning):</p>
                <ol>
                    <li>Gå til <strong>Ventende poster</strong></li>
                    <li>Klikk <strong>Rediger</strong> på innlegget du vil endre</li>
                </ol>
                <p><strong>B) Fra nyhetsfeeden</strong> (etter godkjenning):</p>
                <ol>
                    <li>Gå til <strong>For medløperne → Nyheter</strong></li>
                    <li>Klikk <strong>Rediger</strong> nederst til venstre på innleggskortet</li>
                </ol>
                <p>På redigeringssiden kan du endre:</p>
                <ul>
                    <li><strong>Tittel</strong> og <strong>Innhold</strong></li>
                    <li><strong>Bilde</strong> – erstatt eller fjern eksisterende bilde</li>
                    <li><strong>Status</strong> – Venter / Godkjent / Avslått</li>
                </ul>
                <div class="faq-note">Merk: Du sendes tilbake til der du kom fra (ventende-listen eller nyhetsfeeden) etter lagring.</div>',
            ],
        ],
    ];

    $faqData[] = [
        'kategori' => 'Brukeradministrasjon (webmaster)',
        'ikon'     => '⚙️',
        'spm'      => [
            [
                'q' => 'Hva er de to brukerrollene?',
                'a' => '<table class="faq-table">
                    <thead><tr><th>Rolle</th><th>Hva den gir tilgang til</th></tr></thead>
                    <tbody>
                        <tr><td><strong>member</strong></td><td>Alt innhold for innloggede medløpere, kan foreslå nyheter</td></tr>
                        <tr><td><strong>admin</strong></td><td>Alt member har, pluss godkjenning/avslag av poster og brukeradministrasjon</td></tr>
                    </tbody>
                </table>',
            ],
            [
                'q' => 'Hvor lagres roller og brukere?',
                'a' => '<p>Brukere lagres i <code>brukere</code>-tabellen i databasen <code>sterkestav</code>. Feltet <code>role</code> inneholder enten <code>member</code> eller <code>admin</code>.</p>
                <div class="faq-note">Merk: Passordhashing er WordPress phpass-kompatibel for eksisterende brukere. Nye brukere bruker PHP sin standard <code>password_hash()</code>.</div>',
            ],
            [
                'q' => 'Hva skjer med bilder som lastes opp av medløperne?',
                'a' => '<p>Opplastede bilder lagres i mappen <code>uploads/</code> på serveren med et unikt filnavn (f.eks. <code>post_abc123.jpg</code>). Filnavnet lagres i <code>posts.image_path</code>-kolonnen i databasen.</p>
                <div class="faq-tip">Tips: <code>uploads/</code>-mappen er <em>gitignored</em> og synkroniseres ikke med versjonskontroll. Husk å ta backup av denne mappen separat.</div>',
            ],
        ],
    ];
}
?>

<div class="page-header">
    <h1>FAQ &ndash; Slik gj&oslash;r du</h1>
    <p class="hero-subtitle">Hjelp til posting og bruk av nettsiden</p>
</div>

<div class="content-wrap">
    <div class="container">

        <!-- Søk -->
        <div class="card-panel mb-4">
            <h5 class="mb-3" style="color:var(--navy);">S&oslash;k i FAQ</h5>
            <input type="text" id="faq-sok" class="form-control"
                   placeholder="Skriv for &aring; s&oslash;ke i sp&oslash;rsm&aring;l og svar &hellip;"
                   style="max-width:500px;">
            <p id="faq-sok-resultat" class="text-muted mt-2 mb-0" style="display:none; font-size:.9rem;"></p>
        </div>

        <!-- Kategorifilter -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <button class="btn btn-gold btn-sm faq-kat-btn active" data-kategori="alle">Alle</button>
            <?php foreach ($faqData as $kat): ?>
                <button class="btn btn-outline-gold btn-sm faq-kat-btn"
                        data-kategori="<?= e($kat['kategori']) ?>">
                    <?= $kat['ikon'] ?> <?= e($kat['kategori']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- FAQ-innhold -->
        <?php $globalNr = 0; ?>
        <?php foreach ($faqData as $kat): ?>
            <div class="faq-kategori mb-4" data-kategori="<?= e($kat['kategori']) ?>">
                <div class="card-panel">
                    <h5 class="faq-kat-tittel"><?= $kat['ikon'] ?> <?= e($kat['kategori']) ?></h5>
                    <?php foreach ($kat['spm'] as $item): ?>
                        <?php $globalNr++; ?>
                        <div class="faq-item"
                             data-search="<?= e(mb_strtolower($item['q'] . ' ' . strip_tags($item['a']))) ?>">
                            <button class="faq-question" onclick="toggleFaq(this)" aria-expanded="false">
                                <span class="faq-nr"><?= $globalNr ?>.</span>
                                <span class="faq-q-text"><?= e($item['q']) ?></span>
                                <span class="faq-toggle">+</span>
                            </button>
                            <div class="faq-answer" style="display:none;">
                                <?= $item['a'] ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<style>
.faq-kat-tittel {
    color: var(--navy);
    font-weight: 700;
    margin-bottom: 1rem;
    padding-bottom: .5rem;
    border-bottom: 2px solid var(--gold);
}
.faq-item {
    border-bottom: 1px solid rgba(10,22,40,.12);
}
.faq-item:last-child {
    border-bottom: none;
}
.faq-question {
    display: flex;
    align-items: center;
    width: 100%;
    padding: .75rem 0;
    background: none;
    border: none;
    cursor: pointer;
    text-align: left;
    font-size: .95rem;
    color: #333;
    gap: .5rem;
}
.faq-question:hover {
    color: var(--navy-light);
}
.faq-nr {
    font-weight: 700;
    color: var(--gold);
    min-width: 2.2rem;
}
.faq-q-text {
    flex: 1;
    font-weight: 500;
}
.faq-toggle {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gold);
    min-width: 1.5rem;
    text-align: center;
    transition: transform .2s;
}
.faq-answer {
    padding: .25rem 0 1rem 2.7rem;
    color: #333;
    line-height: 1.65;
    font-size: .95rem;
}
.faq-answer ol, .faq-answer ul {
    margin: .25rem 0;
    padding-left: 1.25rem;
}
.faq-answer li {
    margin-bottom: .25rem;
}
.faq-table {
    width: 100%;
    border-collapse: collapse;
    margin: .5rem 0;
    font-size: .9rem;
}
.faq-table th, .faq-table td {
    padding: .45rem .75rem;
    border: 1px solid rgba(10,22,40,.15);
    text-align: left;
}
.faq-table thead th {
    background: var(--navy-light);
    color: var(--white);
    font-weight: 600;
}
.faq-table tbody tr:nth-child(even) {
    background: rgba(10,22,40,.04);
}
.faq-note, .faq-tip {
    margin-top: .65rem;
    padding: .45rem .75rem;
    border-radius: 4px;
    font-size: .88em;
}
.faq-note {
    background: #e8f4fd;
    border-left: 3px solid #2196f3;
    color: #1a5276;
}
.faq-tip {
    background: #e8f5e9;
    border-left: 3px solid #4caf50;
    color: #1e4d2b;
}
.faq-item.faq-hidden,
.faq-kategori.faq-hidden {
    display: none;
}
.faq-kat-btn.active {
    background-color: var(--gold) !important;
    color: var(--navy) !important;
    border-color: var(--gold) !important;
}
</style>

<script>
function toggleFaq(btn) {
    const answer = btn.nextElementSibling;
    const toggle = btn.querySelector('.faq-toggle');
    const isOpen = answer.style.display !== 'none';
    answer.style.display = isOpen ? 'none' : 'block';
    toggle.textContent  = isOpen ? '+' : '\u2212';
    btn.setAttribute('aria-expanded', !isOpen);
}

// Søk
document.getElementById('faq-sok').addEventListener('input', function () {
    const query    = this.value.toLowerCase().trim();
    const items    = document.querySelectorAll('.faq-item');
    const kats     = document.querySelectorAll('.faq-kategori');
    const resultat = document.getElementById('faq-sok-resultat');
    let treff = 0;

    document.querySelectorAll('.faq-kat-btn').forEach(b => b.classList.remove('active'));
    document.querySelector('.faq-kat-btn[data-kategori="alle"]').classList.add('active');
    kats.forEach(k => k.classList.remove('faq-hidden'));

    items.forEach(item => {
        if (!query || item.dataset.search.includes(query)) {
            item.classList.remove('faq-hidden');
            treff++;
            if (query && item.querySelector('.faq-answer').style.display === 'none') {
                toggleFaq(item.querySelector('.faq-question'));
            }
        } else {
            item.classList.add('faq-hidden');
            const ans = item.querySelector('.faq-answer');
            if (ans.style.display !== 'none') toggleFaq(item.querySelector('.faq-question'));
        }
    });

    kats.forEach(kat => {
        if (kat.querySelectorAll('.faq-item:not(.faq-hidden)').length === 0) {
            kat.classList.add('faq-hidden');
        }
    });

    if (query) {
        resultat.style.display = 'block';
        resultat.textContent   = treff + ' treff';
    } else {
        resultat.style.display = 'none';
    }
});

// Kategorifilter
document.querySelectorAll('.faq-kat-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const kat = this.dataset.kategori;

        document.querySelectorAll('.faq-kat-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        document.getElementById('faq-sok').value = '';
        document.getElementById('faq-sok-resultat').style.display = 'none';

        document.querySelectorAll('.faq-item').forEach(item => {
            item.classList.remove('faq-hidden');
            const ans = item.querySelector('.faq-answer');
            if (ans.style.display !== 'none') toggleFaq(item.querySelector('.faq-question'));
        });

        document.querySelectorAll('.faq-kategori').forEach(k => {
            if (kat === 'alle' || k.dataset.kategori === kat) {
                k.classList.remove('faq-hidden');
            } else {
                k.classList.add('faq-hidden');
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
