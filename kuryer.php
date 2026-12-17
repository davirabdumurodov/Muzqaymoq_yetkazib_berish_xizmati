<?php
session_start();
include_once "admin/db.php";
$link->set_charset("utf8mb4");

// Kuryer tizimdan chiqishi va mijozlar sahifasiga o'tishi
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

// Agar kuryer tizimga kirmagan bo'lsa, yagona kirish sahifasiga yo'naltirish
if (!isset($_SESSION['kuryer_id'])) {
    header("Location: kirish.php");
    exit();
}

// Kuryer buyurtmani mijozga topshirganini tasdiqlashi
if (isset($_POST['topshirdim']) && isset($_SESSION['kuryer_full'])) {
    $b_id = (int)$_POST['buyurtma_id'];
    $k_full = $link->real_escape_string($_SESSION['kuryer_full']);
    $xabar = $link->real_escape_string("Buyurtmangiz muvaffaqiyatli yetkazib berildi! Kuryer xizmatini baholang.");
    $link->query("UPDATE muzqaymoq SET holat = 'Topshirilgan', mijoz_xabar_holati = '$xabar' WHERE id = $b_id AND kuryer = '$k_full'");
    header("Location: kuryer.php");
    exit();
}

$k_full = $link->real_escape_string($_SESSION['kuryer_full']);
$bugun = date("Y-m-d");

$stat_q = $link->query("
    SELECT 
        COUNT(CASE WHEN holat = 'Topshirilgan' THEN 1 END) as jami_topshirilgan,
        SUM(CASE WHEN holat = 'Topshirilgan' THEN jami_summa ELSE 0 END) as jami_summa,
        SUM(CASE WHEN holat = 'Topshirilgan' AND sana = '$bugun' THEN jami_summa ELSE 0 END) as bugungi_summa,
        AVG(NULLIF(kuryer_baho, 0)) as reyting,
        COUNT(NULLIF(kuryer_baho, 0)) as baho_soni
    FROM muzqaymoq 
    WHERE kuryer = '$k_full'
");
$stat = $stat_q ? $stat_q->fetch_assoc() : [];
$reyting = !empty($stat['reyting']) ? round($stat['reyting'], 1) : "Yangi";

$faol = $link->query("SELECT * FROM muzqaymoq WHERE kuryer = '$k_full' AND holat = 'Jarayonda' ORDER BY id DESC");
$tarix = $link->query("SELECT * FROM muzqaymoq WHERE kuryer = '$k_full' AND holat = 'Topshirilgan' ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuryer Kabineti — iCREAM</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">
                🛵 <?= htmlspecialchars($_SESSION['kuryer_ism']) ?>
                <span class="badge bg-warning text-dark ms-2">⭐ <?= $reyting ?></span>
            </span>
            <a href="kuryer.php?logout=1" class="btn btn-outline-danger btn-sm" onclick="return confirm('Tizimdan chiqmoqchimisiz?')">Chiqish</a>
        </div>
    </nav>

    <div class="container my-4">
        <!-- Shaxsiy reyting va daromad kartochkalari -->
        <div class="row g-3 mb-4 text-center">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <small class="text-muted">Mening reytingim</small>
                    <h4 class="fw-bold text-warning mb-0">⭐ <?= $reyting ?></h4>
                    <small class="text-muted">(<?= (int)($stat['baho_soni'] ?? 0) ?> ta baho)</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <small class="text-muted">Topshirilgan buyurtmalar</small>
                    <h4 class="fw-bold text-success mb-0"><?= (int)($stat['jami_topshirilgan'] ?? 0) ?> ta</h4>
                    <small class="text-muted">Jami yetkazilgan</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <small class="text-muted">Bugungi tushum</small>
                    <h4 class="fw-bold text-primary mb-0"><?= number_format((int)($stat['bugungi_summa'] ?? 0), 0, '', ' ') ?></h4>
                    <small class="text-muted">so'm (<?= $bugun ?>)</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <small class="text-muted">Jami yetkazilgan summa</small>
                    <h4 class="fw-bold text-dark mb-0"><?= number_format((int)($stat['jami_summa'] ?? 0), 0, '', ' ') ?></h4>
                    <small class="text-muted">so'm</small>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-3">📦 Yetkazib beriladigan buyurtmalar (<?= $faol->num_rows ?> ta)</h5>
        <div class="row g-3 mb-5">
            <?php if ($faol->num_rows > 0): ?>
                <?php while ($r = $faol->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-warning shadow-sm h-100">
                        <div class="card-header bg-warning text-dark fw-bold d-flex justify-content-between">
                            <span>Buyurtma #<?= $r['id'] ?></span>
                            <span><?= number_format($r['jami_summa'], 0, '', ' ') ?> so'm</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <?php if (!empty($r['yetkazish_vaqti'])): ?>
                                <div class="badge bg-danger mb-2 py-2">🕒 Vaqt: <?= htmlspecialchars($r['yetkazish_vaqti']) ?></div>
                            <?php endif; ?>
                            <p class="mb-2"><b>Mijoz:</b> <?= htmlspecialchars($r['mijoz']) ?></p>
                            <p class="mb-2"><b>Telefon:</b> <a href="tel:<?= htmlspecialchars($r['tel']) ?>"><?= htmlspecialchars($r['tel']) ?></a></p>
                            <p class="mb-2"><b>Manzil:</b> <?= htmlspecialchars($r['manzil']) ?></p>
                            <p class="mb-3 small text-muted"><b>Tarkibi:</b> <?= $r['mahsulotlar'] ?></p>
                            <form method="POST" class="mt-auto">
                                <input type="hidden" name="buyurtma_id" value="<?= $r['id'] ?>">
                                <button type="submit" name="topshirdim" class="btn btn-success w-100 fw-bold" onclick="return confirm('Buyurtmani mijozga topshirdingizmi?')">
                                    Mijozga topshirdim ✓
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12"><div class="alert alert-info">Hozircha sizga biriktirilgan faol buyurtmalar yo'q.</div></div>
            <?php endif; ?>
        </div>

        <h6 class="fw-bold text-muted mb-3">✅ Oxirgi topshirilgan buyurtmalar va mijoz baholari</h6>
        <div class="table-responsive">
            <table class="table table-sm table-bordered bg-white align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Mijoz</th>
                        <th>Manzil</th>
                        <th>Summa</th>
                        <th>Mijoz bahosi</th>
                        <th>Holati</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($t = $tarix->fetch_assoc()): ?>
                    <tr>
                        <td><?= $t['id'] ?></td>
                        <td><?= htmlspecialchars($t['mijoz']) ?></td>
                        <td><?= htmlspecialchars($t['manzil']) ?></td>
                        <td><?= number_format($t['jami_summa'], 0, '', ' ') ?> so'm</td>
                        <td>
                            <?php if (!empty($t['kuryer_baho']) && $t['kuryer_baho'] > 0): ?>
                                <span class="text-warning"><?= str_repeat("⭐", (int)$t['kuryer_baho']) ?></span>
                                <small class="text-muted d-block"><?= htmlspecialchars($t['kuryer_izoh'] ?? '') ?></small>
                            <?php else: ?>
                                <small class="text-muted">Baholanmagan</small>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-success">Topshirilgan</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>