<?php include_once "header.php"; ?>
<?php
$xabar = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ism  = $link->real_escape_string(trim($_POST['ism']));
    $soha = $link->real_escape_string(trim($_POST['soha']));
    $fikr = $link->real_escape_string(trim($_POST['fikr']));
    if ($ism != "" && $fikr != "") {
        $link->query("INSERT INTO fikrlar (ism, soha, fikr, tasdiq) VALUES ('$ism', '$soha', '$fikr', 0)");
        $xabar = "<div class='alert alert-success'>Fikringiz yuborildi.</div>";
    }
}
?>
<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4" style="border-radius:15px;">
                <h4 class="fw-bold mb-3">Fikr qoldirish</h4>
                <?= $xabar ?>
                <form method="POST">
                    <div class="mb-3"><input type="text" name="ism" class="form-control" placeholder="Ism familiyangiz" required></div>
                    <div class="mb-3"><input type="text" name="soha" class="form-control" placeholder="Kasbingiz yoki sohangiz" required></div>
                    <div class="mb-3"><textarea name="fikr" class="form-control" rows="4" placeholder="Fikr va mulohazalaringiz..." required></textarea></div>
                    <button type="submit" class="btn btn-pink w-100">Fikrni yuborish</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <h4 class="fw-bold mb-3">Mijozlarimiz nima deyishadi?</h4>
            <?php
            $res = $link->query("SELECT * FROM fikrlar WHERE tasdiq = 1 ORDER BY id DESC");
            if ($res && $res->num_rows > 0):
                while ($r = $res->fetch_assoc()):
            ?>
            <div class="card border-0 shadow-sm p-3 mb-3" style="border-radius:12px;">
                <h6 class="fw-bold mb-0"><?= htmlspecialchars($r['ism']) ?> <small class="text-info">(<?= htmlspecialchars($r['soha']) ?>)</small></h6>
                <p class="mb-0 mt-2 text-muted"><?= htmlspecialchars($r['fikr']) ?></p>
            </div>
            <?php endwhile; else: ?>
            <div class="alert alert-info">Hali tasdiqlangan izohlar yo'q. Birinchi bo'lib fikr qoldiring!</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include_once "footer.php"; ?>