<?php
/**
 * Medløpergalleri – bilder av medløpere fra personer-tabellen
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$proxyBase = baseUrl('pages/person-img.php?f=');

$pdo  = getDbConnection();
$stmt = $pdo->query(
    "SELECT PID, Fnavn, Enavn, KortTittel, Bilde, Aktiv, Medlem, Honor, Kandidat
     FROM personer
     WHERE Bilde IS NOT NULL AND Bilde != ''
     ORDER BY Enavn, Fnavn"
);
$persons = $stmt->fetchAll();

define('PAGE_TITLE', 'Medløpergalleri');
define('BODY_CLASS', 'login-bg');
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1>Medl&oslash;pergalleri</h1>
</div>

<!-- Gallery -->
<section class="content-section">
    <div class="container-fluid px-3 px-md-4">

        <?php if (empty($persons)): ?>
            <p class="content-text text-center">Ingen bilder er registrert enn&aring;.</p>
        <?php else: ?>

        <!-- Filter buttons -->
        <div class="gallery-filters mb-4">
            <button class="btn btn-gallery-filter" data-filter="alle">Alle</button>
            <button class="btn btn-gallery-filter active" data-filter="aktive">Aktive medl&oslash;pere</button>
            <button class="btn btn-gallery-filter" data-filter="tidligere">Tidl. medl&oslash;pere</button>
            <button class="btn btn-gallery-filter" data-filter="aere">&#198;resmedlemmer</button>
            <button class="btn btn-gallery-filter" data-filter="kandidater">Aktive kandidater</button>
        </div>

        <!-- Cards -->
        <div class="persons-gallery" id="personsGallery">
            <?php foreach ($persons as $p):
                $name = trim($p['Fnavn'] . ' ' . $p['Enavn']);
                $label = $name . ($p['KortTittel'] ? ', ' . $p['KortTittel'] : '');
                $imgSrc = $proxyBase . urlencode($p['Bilde']);
            ?>
            <div class="gallery-card"
                 role="button" tabindex="0"
                 aria-label="<?= e($label) ?>"
                 data-img="<?= e($imgSrc) ?>"
                 data-name="<?= e($name) ?>"
                 data-korttittel="<?= e($p['KortTittel'] ?? '') ?>"
                 data-enavn="<?= e($p['Enavn'] ?? '') ?>"
                 data-fnavn="<?= e($p['Fnavn'] ?? '') ?>"
                 data-aktiv="<?= (int)$p['Aktiv'] ?>"
                 data-medlem="<?= (int)$p['Medlem'] ?>"
                 data-honor="<?= (int)$p['Honor'] ?>"
                 data-kandidat="<?= (int)$p['Kandidat'] ?>">
                <img src="<?= e($imgSrc) ?>"
                     alt="<?= e($name) ?>"
                     class="gallery-thumb"
                     loading="lazy">
                <div class="gallery-name">
                    <?= e($name) ?>
                    <?php if ($p['KortTittel']): ?>
                        <span class="gallery-tittel">, <?= e($p['KortTittel']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <p class="gallery-count mt-3 text-center"></p>

        <?php endif; ?>
    </div>
</section>

<!-- Lightbox modal -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-label="Medløpergalleri">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0 pb-0">
                <button type="button" id="modalPrev" class="btn btn-link text-white fs-4 me-auto p-0"
                        aria-label="Forrige">&#8592;</button>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-2">
                <img id="modalImg" src="" alt="" class="gallery-modal-img">
                <div class="mt-2">
                    <span id="modalName" class="text-white fw-semibold"></span>
                    <span id="modalTittel" class="gallery-tittel ms-1"></span>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 justify-content-end">
                <button type="button" id="modalNext" class="btn btn-link text-white fs-4 p-0"
                        aria-label="Neste">&#8594;</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const gallery  = document.getElementById('personsGallery');
    if (!gallery) return;

    const allCards = [...gallery.querySelectorAll('.gallery-card')];
    const countEl  = document.querySelector('.gallery-count');
    const modal    = document.getElementById('galleryModal');
    const modalImg    = document.getElementById('modalImg');
    const modalName   = document.getElementById('modalName');
    const modalTittel = document.getElementById('modalTittel');

    let visibleCards = [...allCards];
    let currentIdx   = 0;
    let bsModal      = null;

    // ---- Filter definitions ----
    const filters = {
        alle:       () => true,
        aktive:     c => c.dataset.aktiv === '1' && c.dataset.medlem === '1',
        tidligere:  c => c.dataset.aktiv === '0' && c.dataset.medlem === '1',
        aere:       c => c.dataset.honor === '1',
        kandidater: c => c.dataset.aktiv === '1' && c.dataset.kandidat === '1',
    };

    // ---- Sort definitions (return comparator) ----
    const byName = (a, b) =>
        (a.dataset.enavn + a.dataset.fnavn).localeCompare(b.dataset.enavn + b.dataset.fnavn, 'no');

    const sorts = {
        alle:       byName,
        aktive:     byName,
        tidligere:  byName,
        aere: (a, b) => {
            if (b.dataset.aktiv !== a.dataset.aktiv) return b.dataset.aktiv - a.dataset.aktiv;
            if (b.dataset.medlem !== a.dataset.medlem) return b.dataset.medlem - a.dataset.medlem;
            return byName(a, b);
        },
        kandidater: byName,
    };

    function applyFilter(key) {
        const filterFn = filters[key] || filters.alle;
        const sortFn   = sorts[key]   || sorts.alle;

        visibleCards = allCards.filter(filterFn);
        visibleCards.sort(sortFn);

        allCards.forEach(c => { c.style.display = 'none'; });
        visibleCards.forEach(c => {
            c.style.display = '';
            gallery.appendChild(c);
        });

        if (countEl) countEl.textContent = visibleCards.length + ' bilder';
    }

    // ---- Filter buttons ----
    document.querySelectorAll('.btn-gallery-filter').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.btn-gallery-filter').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            applyFilter(this.dataset.filter);
        });
    });

    // ---- Modal open ----
    function openModal(idx) {
        currentIdx = idx;
        const c = visibleCards[idx];
        if (!c) return;
        modalImg.src       = c.dataset.img;
        modalImg.alt       = c.dataset.name;
        modalName.textContent   = c.dataset.name;
        modalTittel.textContent = c.dataset.korttittel ? ', ' + c.dataset.korttittel : '';
        if (!bsModal) bsModal = bootstrap.Modal.getOrCreateInstance(modal);
        bsModal.show();
    }

    allCards.forEach(card => {
        card.addEventListener('click', () => {
            const idx = visibleCards.indexOf(card);
            if (idx !== -1) openModal(idx);
        });
        card.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') card.click();
        });
    });

    // ---- Prev / Next ----
    document.getElementById('modalPrev').addEventListener('click', () => {
        openModal((currentIdx - 1 + visibleCards.length) % visibleCards.length);
    });
    document.getElementById('modalNext').addEventListener('click', () => {
        openModal((currentIdx + 1) % visibleCards.length);
    });

    // ---- Keyboard navigation in modal ----
    modal.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft')  document.getElementById('modalPrev').click();
        if (e.key === 'ArrowRight') document.getElementById('modalNext').click();
    });

    // Initial filter
    applyFilter('aktive');
}());
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
