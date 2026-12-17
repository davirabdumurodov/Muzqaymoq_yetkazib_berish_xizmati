<?php include_once "header.php"; ?>
<div class="container my-5">
    <h2 class="text-center fw-bold mb-4">Bizning Mutaxassislarimiz</h2>
    <div class="row g-4">
        <?php
        $res = $link->query("SELECT * FROM members ORDER BY id DESC");
        if ($res && $res->num_rows > 0):
            while ($r = $res->fetch_assoc()):
                $rasm = file_exists("admin/upload/" . $r['rasm']) ? "admin/upload/" . $r['rasm'] : "https://via.placeholder.com/300x250?text=Xodim";
        ?>
        <div class="col-lg-3 col-md-6">
            <div class="card card-ice h-100 text-center shadow-sm">
                <img src="<?= htmlspecialchars($rasm) ?>" class="card-img-top" alt="<?= htmlspecialchars($r['ism']) ?>">
                <div class="card-body">
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($r['ism']) ?></h5>
                    <span class="badge bg-info text-dark"><?= htmlspecialchars($r['lavozim']) ?></span>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <div class="col-12 text-center"><div class="alert alert-info">Hozircha jamoa a'zolari kiritilmagan.</div></div>
        <?php endif; ?>
    </div>
</div>
<?php include_once "footer.php"; ?>