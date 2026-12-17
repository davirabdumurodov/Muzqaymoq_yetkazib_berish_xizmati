<footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-1 fw-bold">iCREAM Samarqand — Muzqaymoq Yetkazib Berish Tizimi</p>
                    <p class="small text-secondary mb-0">&copy; <?= date('Y') ?> Barcha huquqlar himoyalangan.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <?php
                    $oxirgi = $link->query("SELECT * FROM fikrlar WHERE tasdiq = 1 ORDER BY id DESC LIMIT 1");
                    if ($oxirgi && $oxirgi->num_rows > 0):
                        $f = $oxirgi->fetch_assoc();
                    ?>
                    <small class="text-info d-block">Oxirgi mijoz fikri (<?= htmlspecialchars($f['ism']) ?>):</small>
                    <small class="fst-italic text-light">"<?= htmlspecialchars(mb_strimwidth($f['fikr'], 0, 80, '...')) ?>"</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>