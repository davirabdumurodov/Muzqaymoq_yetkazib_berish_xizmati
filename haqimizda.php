<?php include_once "header.php"; ?>
<?php
$yutuq_soni    = $link->query("SELECT COUNT(*) as c FROM yutuqlar")->fetch_assoc()['c'] ?? 0;
$xodim_soni    = $link->query("SELECT COUNT(*) as c FROM members")->fetch_assoc()['c'] ?? 0;
$buyurtma_soni = $link->query("SELECT COUNT(*) as c FROM muzqaymoq")->fetch_assoc()['c'] ?? 0;
$fikr_soni     = $link->query("SELECT COUNT(*) as c FROM fikrlar")->fetch_assoc()['c'] ?? 0;
?>
<div class="container my-5">
    <h2 class="text-center fw-bold mb-4">Biz Haqimizda va Yutuqlarimiz</h2>
    <div class="row g-3 text-center mb-5">
        <div class="col-md-3"><div class="card p-4 border-0 shadow-sm"><h2 class="text-primary fw-bold"><?= $yutuq_soni ?></h2><p class="mb-0">Yutuqlarimiz</p></div></div>
        <div class="col-md-3"><div class="card p-4 border-0 shadow-sm"><h2 class="text-info fw-bold"><?= $xodim_soni ?></h2><p class="mb-0">Mutaxassislar</p></div></div>
        <div class="col-md-3"><div class="card p-4 border-0 shadow-sm"><h2 class="text-success fw-bold"><?= $buyurtma_soni ?></h2><p class="mb-0">Bajarilgan buyurtmalar</p></div></div>
        <div class="col-md-3"><div class="card p-4 border-0 shadow-sm"><h2 class="text-warning fw-bold"><?= $fikr_soni ?></h2><p class="mb-0">Mijozlar fikri</p></div></div>
    </div>

    <div class="card border-0 shadow-sm p-4" style="border-radius:15px;">
        <h4 class="fw-bold mb-3">Erishgan yutuqlarimiz ro'yxati</h4>
        <ul class="list-group list-group-flush">
            <?php
            $res = $link->query("SELECT * FROM yutuqlar ORDER BY id DESC");
            if ($res && $res->num_rows > 0):
                while ($r = $res->fetch_assoc()):
            ?>
            <li class="list-group-item">🏆 <?= htmlspecialchars($r['mazmuni']) ?></li>
            <?php endwhile; else: ?>
            <li class="list-group-item text-muted">Hozircha yutuqlar qo'shilmagan.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?php include_once "footer.php"; ?>