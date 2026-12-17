<?php
session_start();
include_once("db.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../kirish.php");
    exit();
}
$link->set_charset("utf8mb4");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$q = $link->query("SELECT * FROM muzqaymoq WHERE id = $id LIMIT 1");

if (!$q || $q->num_rows == 0) {
    die("Buyurtma topilmadi!");
}
$b = $q->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Chek #<?= $b['id'] ?> — iCREAM</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        body { background: #f4f4f4; }
        .chek-box {
            max-width: 380px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border: 1px dashed #999;
            font-family: 'Courier New', Courier, monospace;
        }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .chek-box { border: none; margin: 0; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="chek-box shadow-sm">
        <div class="text-center border-bottom pb-2 mb-3">
            <h4 class="fw-bold mb-0">iCREAM SAMARQAND</h4>
            <small>Muzqaymoq yetkazib berish xizmati</small><br>
            <small>Tel: +998 90 123 45 67</small>
        </div>

        <div class="small mb-3">
            <div><strong>Chek raqami:</strong> #<?= $b['id'] ?></div>
            <div><strong>Maxfiy PIN-kod:</strong> <?= htmlspecialchars($b['maxfiy_kod'] ?? '-') ?></div>
            <div><strong>Sana:</strong> <?= htmlspecialchars($b['sana']) ?></div>
            <div><strong>Holati:</strong> <?= htmlspecialchars($b['holat'] ?? 'Qabul qilingan') ?></div>
            <?php if (!empty($b['kuryer'])): ?>
                <div><strong>Kuryer:</strong> <?= htmlspecialchars($b['kuryer']) ?></div>
            <?php endif; ?>
        </div>

        <div class="border-top border-bottom py-2 mb-3 small">
            <div><strong>Mijoz:</strong> <?= htmlspecialchars($b['mijoz']) ?></div>
            <div><strong>Tel:</strong> <?= htmlspecialchars($b['tel']) ?></div>
            <div><strong>Manzil:</strong> <?= htmlspecialchars($b['manzil']) ?></div>
        </div>

        <div class="small mb-3">
            <strong>Buyurtma tarkibi:</strong>
            <div class="mt-1"><?= $b['mahsulotlar'] ?></div>
        </div>

        <div class="border-top pt-2 d-flex justify-content-between fw-bold fs-5">
            <span>JAMI:</span>
            <span><?= number_format($b['jami_summa'], 0, '', ' ') ?> so'm</span>
        </div>

        <div class="text-center mt-4 small text-muted">
            Kuzatish uchun: Buyurtma #<?= $b['id'] ?> | PIN: <?= htmlspecialchars($b['maxfiy_kod'] ?? '-') ?><br>
            Xaridingiz uchun rahmat!
        </div>

        <div class="mt-4 d-flex gap-2 no-print">
            <button onclick="window.print()" class="btn btn-dark btn-sm w-100 fw-bold">🖨 Chop etish</button>
            <a href="print.php" class="btn btn-outline-secondary btn-sm w-100">← Orqaga</a>
        </div>
    </div>
</body>
</html>