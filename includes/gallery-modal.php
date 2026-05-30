<!-- Lightbox Modal -->
<div class="modal fade lightbox-modal" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Lukk"></button>
            <div class="modal-body">
                <img id="lightboxImage" src="" alt="">
                <div class="lightbox-caption" id="lightboxCaption"></div>
            </div>
        </div>
    </div>
</div>

<?php if (canManageGallery()): ?>
<!-- Gallery Upload Modal -->
<div class="modal fade" id="galleryUploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--navy); border:1px solid var(--gold);">
            <div class="modal-header" style="border-color:var(--gold);">
                <h5 class="modal-title" style="color:var(--gold);">
                    Legg til bilde i <span id="galleryGridName"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        style="filter:invert(1);"></button>
            </div>
            <div class="modal-body">
                <form id="galleryUploadForm" enctype="multipart/form-data">
                    <input type="hidden" id="galleryPage" name="page">
                    <input type="hidden" id="galleryGrid" name="grid">
                    <div class="mb-3">
                        <label class="form-label" style="color:var(--white);">
                            Bilde <small style="color:var(--text-muted);">(JPG eller PNG, maks 5 MB)</small>
                        </label>
                        <input type="file" class="form-control" name="image"
                               accept=".jpg,.jpeg,.png" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="color:var(--white);">Ledetekst</label>
                        <input type="text" class="form-control" name="caption"
                               maxlength="255" placeholder="Valgfri bildetekst">
                    </div>
                    <div id="galleryUploadMsg" class="mb-3" style="font-size:.9rem;"></div>
                    <button type="submit" class="btn-gold w-100">Last opp</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Lightbox
document.querySelectorAll('.gallery-item').forEach(function(item) {
    item.addEventListener('click', function() {
        document.getElementById('lightboxImage').src = this.dataset.img;
        document.getElementById('lightboxCaption').textContent = this.dataset.caption || '';
    });
});

<?php if (canManageGallery()): ?>
// Admin: open upload modal
document.querySelectorAll('.btn-add-gallery').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.getElementById('galleryPage').value     = this.dataset.page;
        document.getElementById('galleryGrid').value     = this.dataset.grid;
        document.getElementById('galleryGridName').textContent = this.dataset.gridname;
        document.getElementById('galleryUploadMsg').textContent = '';
        document.getElementById('galleryUploadForm').reset();
        new bootstrap.Modal(document.getElementById('galleryUploadModal')).show();
    });
});

// Admin: submit upload
document.getElementById('galleryUploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var msg = document.getElementById('galleryUploadMsg');
    msg.style.color = 'var(--text-muted)';
    msg.textContent = 'Laster opp…';
    fetch('<?= baseUrl('pages/gallery-upload.php') ?>', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.ok) {
            msg.style.color = 'lightgreen';
            msg.textContent = 'Bildet ble lagt til! Last siden på nytt for å se det.';
        } else {
            msg.style.color = 'salmon';
            msg.textContent = data.error || 'Feil ved opplasting.';
        }
    })
    .catch(function() {
        msg.style.color = 'salmon';
        msg.textContent = 'Nettverksfeil. Prøv igjen.';
    });
});
<?php endif; ?>
</script>
