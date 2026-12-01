</main>

<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5>Skiforeningen Den Sterke Stav</h5>
                <p>Stiftet 8. februar 1915<br>
                For sj&oslash;folk og skipfarts&shy;interesserte ski&shy;entusiaster.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Kontakt</h5>
                <p>
                    E-post: <a href="mailto:post@sterkestav.no">post@sterkestav.no</a>
                </p>
            </div>
            <?php if (!mustChangePassword()): ?>
            <div class="col-md-4 mb-3">
                <h5>Lenker</h5>
                <ul class="list-unstyled">
                    <li><a href="<?= baseUrl() ?>">Hjem</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?= baseUrl('pages/dashboard.php') ?>">For medl&oslash;perne</a></li>
                    <?php else: ?>
                        <li><a href="<?= baseUrl('login.php') ?>">Logg inn</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>
        <div class="copyright">
            &copy; <?= date('Y') ?> Skiforeningen Den Sterke Stav. Alle rettigheter reservert.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= assetUrl('js/app.js') ?>"></script>
</body>
</html>
