<?php
session_start();
include_once("db.php");
if (!isset($_SESSION['id'])) {
    header("Location: ../kirish.php");
    exit();
}
$link->set_charset("utf8mb4");
include_once("menu.php");

$kuryerlar = $link->query("SELECT * FROM kuryerlar ORDER BY id DESC");
?>

<div class="container my-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">📊 Kuryerlar Ma'lumotlari, Statistikasi va Reytingi</h2>
        <a href="qoshimcha.php" class="btn btn-warning btn-sm fw-bold">+ Yangi kuryer qo'shish</a>
    </div>

    <div class="table-responsive shadow-sm rounded mb-5">
        <table class="table table-bordered table-hover bg-white align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Kuryer</th>
                    <th>Telefon</th>
                    <th>Login / Parol</th>
                    <th>Yo'lda (Faol)</th>
                    <th>Topshirilgan</th>
                    <th>Jami tushum</th>
                    <th>Reyting</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($k = $kuryerlar->fetch_assoc()): 
                    $k_full = $link->real_escape_string($k['ism'] . " (" . $k['tel'] . ")");
                    
                    $stat = $link->query("
                        SELECT 
                            SUM(CASE WHEN holat = 'Jarayonda' THEN 1 ELSE 0 END) as faol,
                            SUM(CASE WHEN holat = 'Topshirilgan' THEN 1 ELSE 0 END) as topshirilgan,
                            SUM(CASE WHEN holat = 'Topshirilgan' THEN jami_summa ELSE 0 END) as summa,
                            AVG(NULLIF(kuryer_baho, 0)) as ortacha_baho,
                            COUNT(NULLIF(kuryer_baho, 0)) as baho_soni
                        FROM muzqaymoq 
                        WHERE kuryer = '$k_full'
                    ")->fetch_assoc();

                    $reyting = $stat['ortacha_baho'] ? round($stat['ortacha_baho'], 1) : 0;
                ?>
                <tr>
                    <td><strong>🛵 <?= htmlspecialchars($k['ism']) ?></strong></td>
                    <td><a href="tel:<?= htmlspecialchars($k['tel']) ?>"><?= htmlspecialchars($k['tel']) ?></a></td>
                    <td>
                        <span class="badge bg-light text-dark border">Login: <b><?= htmlspecialchars($k['login'] ?? '-') ?></b></span>
                        <span class="badge bg-light text-dark border">Parol: <b><?= htmlspecialchars($k['parol'] ?? '-') ?></b></span>
                    </td>
                    <td><span class="badge bg-warning text-dark"><?= (int)$stat['faol'] ?> ta</span></td>
                    <td><span class="badge bg-success"><?= (int)$stat['topshirilgan'] ?> ta</span></td>
                    <td class="fw-bold text-primary"><?= number_format((int)$stat['summa'], 0, '', ' ') ?> so'm</td>
                    <td>
                        <?php if ($reyting > 0): ?>
                            <span class="fw-bold text-warning">⭐ <?= $reyting ?> / 5.0</span>
                            <small class="text-muted d-block">(<?= (int)$stat['baho_soni'] ?> ta baho)</small>
                        <?php else: ?>
                            <span class="text-muted small">Baholanmagan</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Hozir yo'lda yurgan buyurtmalar -->
    <h4 class="mb-3">🛵 Hozir yetkazib berilayotgan buyurtmalar</h4>
    <div class="row g-3 mb-5">
        <?php
        $yoldagilar = $link->query("SELECT * FROM muzqaymoq WHERE holat = 'Jarayonda' ORDER BY id DESC");
        if ($yoldagilar && $yoldagilar->num_rows > 0):
            while ($y = $yoldagilar->fetch_assoc()):
        ?>
        <div class="col-md-4">
            <div class="card border-warning shadow-sm h-100">
                <div class="card-header bg-warning text-dark fw-bold d-flex justify-content-between">
                    <span>Buyurtma #<?= $y['id'] ?></span>
                    <span><?= number_format($y['jami_summa'], 0, '', ' ') ?> so'm</span>
                </div>
                <div class="card-body small">
                    <p class="mb-1"><strong>Kuryer:</strong> <span class="text-primary fw-bold"><?= htmlspecialchars($y['kuryer']) ?></span></p>
                    <p class="mb-1"><strong>Mijoz:</strong> <?= htmlspecialchars($y['mijoz']) ?> (<?= htmlspecialchars($y['tel']) ?>)</p>
                    <p class="mb-1"><strong>Manzil:</strong> <?= htmlspecialchars($y['manzil']) ?></p>
                    <?php if (!empty($y['yetkazish_vaqti'])): ?>
                        <p class="mb-0 text-danger fw-bold">🕒 Vaqt: <?= htmlspecialchars($y['yetkazish_vaqti']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <div class="col-12"><div class="alert alert-light border text-muted">Hozir yo'lda buyurtmalar yo'q.</div></div>
        <?php endif; ?>
    </div>

    <!-- Mijozlarning kuryerlarga bergan baholari va izohlari -->
    <h4 class="mb-3">💬 Mijozlarning kuryerlar haqidagi oxirgi izohlari</h4>
    <div class="row g-3">
        <?php
        $izohlar = $link->query("SELECT * FROM muzqaymoq WHERE kuryer_baho > 0 ORDER BY id DESC LIMIT 12");
        if ($izohlar && $izohlar->num_rows > 0):
            while ($iz = $izohlar->fetch_assoc()):
        ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-1">
                        <strong><?= htmlspecialchars($iz['kuryer']) ?></strong>
                        <span class="text-warning"><?= str_repeat("⭐", (int)$iz['kuryer_baho']) ?></span>
                    </div>
                    <p class="small text-muted mb-1">Mijoz: <?= htmlspecialchars($iz['mijoz']) ?> (<?= $iz['sana'] ?>)</p>
                    <p class="mb-0 fst-italic">"<?= !empty($iz['kuryer_izoh']) ? htmlspecialchars($iz['kuryer_izoh']) : "Izoh qoldirilmagan" ?>"</p>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
        <div class="col-12"><div class="alert alert-info">Hali kuryerlarga baho berilmagan.</div></div>
        <?php endif; ?>
    </div>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>