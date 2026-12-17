<?php
session_start();
include_once("db.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../kirish.php");
    exit();
}
$link->set_charset("utf8mb4");
include_once("menu.php");

// Asosiy statistik ko'rsatkichlar
$jami_buyurtma   = $link->query("SELECT COUNT(*) as c FROM muzqaymoq")->fetch_assoc()['c'] ?? 0;
$jami_tushum     = $link->query("SELECT SUM(jami_summa) as s FROM muzqaymoq WHERE holat = 'Topshirilgan'")->fetch_assoc()['s'] ?? 0;
$jarayondagilar  = $link->query("SELECT COUNT(*) as c FROM muzqaymoq WHERE holat = 'Jarayonda'")->fetch_assoc()['c'] ?? 0;
$yangi_buyurtma  = $link->query("SELECT COUNT(*) as c FROM muzqaymoq WHERE holat = 'Qabul qilingan'")->fetch_assoc()['c'] ?? 0;
$ombor_turlari   = $link->query("SELECT COUNT(*) as c FROM ombor")->fetch_assoc()['c'] ?? 0;
$tugagan_ombor   = $link->query("SELECT COUNT(*) as c FROM ombor WHERE zaxira <= 0")->fetch_assoc()['c'] ?? 0;
$kuryer_soni     = $link->query("SELECT COUNT(*) as c FROM kuryerlar")->fetch_assoc()['c'] ?? 0;
$ortacha_baho_q  = $link->query("SELECT AVG(NULLIF(kuryer_baho, 0)) as avg_b FROM muzqaymoq")->fetch_assoc()['avg_b'];
$ortacha_reyting = $ortacha_baho_q ? round($ortacha_baho_q, 1) : "5.0";

// Oxirgi 6 ta buyurtma
$oxirgi_buyurtmalar = $link->query("SELECT * FROM muzqaymoq ORDER BY id DESC LIMIT 6");

// Top kuryerlar
$top_kuryerlar = $link->query("
    SELECT kuryer, COUNT(*) as soni, AVG(NULLIF(kuryer_baho, 0)) as baho 
    FROM muzqaymoq 
    WHERE kuryer IS NOT NULL AND kuryer != '' AND holat = 'Topshirilgan'
    GROUP BY kuryer 
    ORDER BY baho DESC, soni DESC 
    LIMIT 4
");
?>

<div class="container my-4 mb-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2 class="fw-bold mb-0">Assalomu alaykum, <?= htmlspecialchars($_SESSION['ism'] ?? 'Admin') ?>!</h2>
            <p class="text-muted small mb-0">iCREAM Samarqand yetkazib berish tizimi boshqaruv paneli (<?= date("d.m.Y") ?>)</p>
        </div>
        <div class="d-flex gap-2 mt-2 mt-md-0">
            <a href="add.php" class="btn btn-primary btn-sm">+ Yangi buyurtma</a>
            <a href="ombor.php" class="btn btn-outline-secondary btn-sm">Ombor holati</a>
        </div>
    </div>

    <?php if ($tugagan_ombor > 0): ?>
        <div class="alert alert-danger d-flex justify-content-between align-items-center shadow-sm mb-4">
            <span>Diqqat! Omborda <strong><?= $tugagan_ombor ?> ta</strong> turdagi muzqaymoq tugagan.</span>
            <a href="ombor.php" class="btn btn-danger btn-sm">Zaxira qo'shish</a>
        </div>
    <?php endif; ?>

    <!-- 4 ta asosiy statistik karta -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body">
                    <small class="text-white-50 text-uppercase fw-bold">Jami buyurtmalar</small>
                    <h2 class="fw-bold my-2"><?= $jami_buyurtma ?> ta</h2>
                    <div class="small">
                        Yangi: <b><?= $yangi_buyurtma ?></b> | Yo'lda: <b><?= $jarayondagilar ?></b>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm bg-success text-white h-100">
                <div class="card-body">
                    <small class="text-white-50 text-uppercase fw-bold">Jami tushum (Topshirilgan)</small>
                    <h2 class="fw-bold my-2"><?= number_format((int)$jami_tushum, 0, '', ' ') ?></h2>
                    <div class="small">so'm (yakunlangan buyurtmalar)</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm bg-warning text-dark h-100">
                <div class="card-body">
                    <small class="text-dark-50 text-uppercase fw-bold">Ombordagi turlar</small>
                    <h2 class="fw-bold my-2"><?= $ombor_turlari ?> xil</h2>
                    <div class="small">
                        Tugagan: <b class="text-danger"><?= $tugagan_ombor ?> ta</b>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm bg-dark text-white h-100">
                <div class="card-body">
                    <small class="text-white-50 text-uppercase fw-bold">Kuryerlar va Reyting</small>
                    <h2 class="fw-bold my-2"><?= $kuryer_soni ?> nafar</h2>
                    <div class="small text-warning">O'rtacha xizmat bahosi: <b><?= $ortacha_reyting ?> / 5.0</b></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pastki 2 ustun: Oxirgi buyurtmalar va Top kuryerlar -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0">Oxirgi kelib tushgan buyurtmalar</h5>
                    <a href="print.php" class="btn btn-sm btn-outline-primary">Barchasini ko'rish</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Mijoz</th>
                                <th>Summa</th>
                                <th>Kuryer</th>
                                <th>Holati</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($oxirgi_buyurtmalar && $oxirgi_buyurtmalar->num_rows > 0): ?>
                                <?php while ($b = $oxirgi_buyurtmalar->fetch_assoc()): 
                                    $h = $b['holat'] ?? 'Qabul qilingan';
                                    $badge = 'bg-primary';
                                    if ($h == 'Jarayonda') $badge = 'bg-warning text-dark';
                                    if ($h == 'Topshirilgan') $badge = 'bg-success';
                                ?>
                                <tr>
                                    <td><?= $b['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($b['mijoz']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($b['tel']) ?></small>
                                    </td>
                                    <td class="fw-bold"><?= number_format($b['jami_summa'], 0, '', ' ') ?> so'm</td>
                                    <td class="small"><?= !empty($b['kuryer']) ? htmlspecialchars($b['kuryer']) : '<span class="text-muted">-</span>' ?></td>
                                    <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($h) ?></span></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center text-muted py-3">Hozircha buyurtmalar yo'q</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0">Faol kuryerlar reytingi</h5>
                    <a href="kuryer_statistika.php" class="btn btn-sm btn-outline-secondary">Batafsil</a>
                </div>
                <div class="card-body">
                    <?php if ($top_kuryerlar && $top_kuryerlar->num_rows > 0): ?>
                        <?php while ($tk = $top_kuryerlar->fetch_assoc()): ?>
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <div>
                                    <strong class="d-block small"><?= htmlspecialchars($tk['kuryer']) ?></strong>
                                    <small class="text-muted"><?= $tk['soni'] ?> ta buyurtma yetkazgan</small>
                                </div>
                                <span class="badge bg-warning text-dark">
                                    <?= $tk['baho'] ? round($tk['baho'], 1) . ' / 5' : 'Yangi' ?>
                                </span>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted small mb-0">Hali yakunlangan yetkazmalar mavjud emas.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>