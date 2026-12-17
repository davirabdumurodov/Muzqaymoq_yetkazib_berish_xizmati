<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once "admin/db.php";
$link->set_charset("utf8mb4");

// Mijoz kabinetdan chiqishi
if (isset($_GET['logout'])) {
    unset($_SESSION['mijoz_id'], $_SESSION['mijoz_ism'], $_SESSION['mijoz_login'], $_SESSION['mijoz_tel'], $_SESSION['mijoz_manzil']);
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['mijoz_id'])) {
    header("Location: mijoz_kirish.php");
    exit();
}

$m_id  = (int)$_SESSION['mijoz_id'];
$m_tel = $link->real_escape_string($_SESSION['mijoz_tel']);

// Kabinet ichidan kuryerni baholash
if (isset($_POST['baho_berish'])) {
    $b_id = (int)$_POST['buyurtma_id'];
    $baho = (int)$_POST['kuryer_baho'];
    $izoh = trim($_POST['kuryer_izoh']);

    if ($baho >= 1 && $baho <= 5) {
        $stmt = $link->prepare("UPDATE muzqaymoq SET kuryer_baho = ?, kuryer_izoh = ? WHERE id = ? AND (mijoz_id = ? OR tel = ?)");
        $stmt->bind_param("isiis", $baho, $izoh, $b_id, $m_id, $_SESSION['mijoz_tel']);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: mijoz_kabinet.php?baholandi=1");
    exit();
}

// Manzilni yangilash
if (isset($_POST['manzil_yangila'])) {
    $yangi_manzil = trim($_POST['yangi_manzil']);
    if ($yangi_manzil !== '') {
        $stmt = $link->prepare("UPDATE mijozlar SET manzil = ? WHERE id = ?");
        $stmt->bind_param("si", $yangi_manzil, $m_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['mijoz_manzil'] = $yangi_manzil;
    }
    header("Location: mijoz_kabinet.php?saqlandi=1");
    exit();
}

// Shaxsiy statistika
$stat_q = $link->query("
    SELECT 
        COUNT(*) as jami_soni,
        SUM(jami_summa) as jami_summa,
        COUNT(CASE WHEN holat IN ('Qabul qilingan', 'Jarayonda') THEN 1 END) as faol_soni,
        COUNT(CASE WHEN holat = 'Topshirilgan' THEN 1 END) as topshirilgan_soni
    FROM muzqaymoq 
    WHERE mijoz_id = $m_id OR tel = '$m_tel'
");
$stat = $stat_q ? $stat_q->fetch_assoc() : [];

// Mijozning barcha buyurtmalari
$buyurtmalar = $link->query("SELECT * FROM muzqaymoq WHERE mijoz_id = $m_id OR tel = '$m_tel' ORDER BY id DESC");

include_once "header.php";
?>

<div class="container my-4 mb-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 bg-white p-3 rounded-3 shadow-sm border">
        <div>
            <h4 class="fw-bold mb-0">👋 Xush kelibsiz, <?= htmlspecialchars($_SESSION['mijoz_ism']) ?>!</h4>
            <small class="text-muted">Login: <b><?= htmlspecialchars($_SESSION['mijoz_login'] ?? '') ?></b> | Tel: <?= htmlspecialchars($_SESSION['mijoz_tel']) ?></small>
        </div>
        <div class="d-flex gap-2 mt-2 mt-md-0">
            <a href="buyurtma.php" class="btn btn-pink btn-sm fw-bold">+ Yangi buyurtma berish</a>
            <a href="mijoz_kabinet.php?logout=1" class="btn btn-outline-danger btn-sm" onclick="return confirm('Kabinetdan chiqmoqchimisiz?')">Chiqish</a>
        </div>
    </div>

    <?php if (isset($_GET['yangi'])): ?>
        <div class="alert alert-success fw-bold text-center shadow-sm">✅ Buyurtmangiz qabul qilindi va shaxsiy kabinetingizga qo'shildi!</div>
    <?php endif; ?>
    <?php if (isset($_GET['baholandi'])): ?>
        <div class="alert alert-success fw-bold text-center shadow-sm">🙏 Rahmat! Bahoingiz qabul qilindi.</div>
    <?php endif; ?>
    <?php if (isset($_GET['saqlandi'])): ?>
        <div class="alert alert-info text-center small">Doimiy manzilingiz yangilandi.</div>
    <?php endif; ?>

    <!-- 4 ta shaxsiy statistika kartochkasi -->
    <div class="row g-3 mb-4 text-center">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 bg-primary text-white">
                <small class="text-white-50 fw-bold">JAMI BUYURTMALAR</small>
                <h2 class="fw-bold my-1"><?= (int)($stat['jami_soni'] ?? 0) ?> ta</h2>
                <small>Barcha xaridlar</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 bg-success text-white">
                <small class="text-white-50 fw-bold">UMUMIY XARID SUMMASI</small>
                <h3 class="fw-bold my-1"><?= number_format((int)($stat['jami_summa'] ?? 0), 0, '', ' ') ?></h3>
                <small>so'm</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 bg-warning text-dark">
                <small class="fw-bold">JARAYONDAGI</small>
                <h2 class="fw-bold my-1"><?= (int)($stat['faol_soni'] ?? 0) ?> ta</h2>
                <small>Tayyorlanmoqda / Yo'lda</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 bg-dark text-white">
                <small class="text-white-50 fw-bold">YETKAZIB BERILGAN</small>
                <h2 class="fw-bold my-1"><?= (int)($stat['topshirilgan_soni'] ?? 0) ?> ta</h2>
                <small>Muvaffaqiyatli yakunlangan</small>
            </div>
        </div>
    </div>

    <!-- Doimiy manzilni tahrirlash -->
    <form method="POST" class="card border-0 shadow-sm p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-md-3 fw-bold small">📍 Doimiy manzilingiz:</div>
            <div class="col-md-7">
                <input type="text" name="yangi_manzil" class="form-control form-control-sm" value="<?= htmlspecialchars($_SESSION['mijoz_manzil']) ?>" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="manzil_yangila" class="btn btn-outline-primary btn-sm w-100">Saqlash</button>
            </div>
        </div>
    </form>

    <h5 class="fw-bold mb-3">📦 Mening buyurtmalarim tarixi</h5>

    <?php if ($buyurtmalar && $buyurtmalar->num_rows > 0): ?>
        <?php while ($r = $buyurtmalar->fetch_assoc()): 
            $h = $r['holat'] ?? 'Qabul qilingan';
            $foiz = 33; $rang = "bg-primary";
            if ($h == 'Jarayonda') { $foiz = 68; $rang = "bg-warning text-dark"; }
            if ($h == 'Topshirilgan') { $foiz = 100; $rang = "bg-success"; }
        ?>
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 14px; overflow: hidden;">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap <?= $h == 'Topshirilgan' ? 'bg-success text-white' : ($h == 'Jarayonda' ? 'bg-warning text-dark' : 'bg-primary text-white') ?>">
                <div>
                    <strong>Buyurtma #<?= $r['id'] ?></strong> <small class="ms-2">(<?= htmlspecialchars($r['sana']) ?>)</small>
                </div>
                <div>
                    <span class="badge bg-dark"><?= htmlspecialchars($h) ?></span>
                    <?php if (!empty($r['yetkazish_vaqti'])): ?>
                        <span class="badge bg-light text-danger ms-1">🕒 <?= htmlspecialchars($r['yetkazish_vaqti']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar <?= $rang ?>" style="width: <?= $foiz ?>%;"></div>
                </div>
                <div class="row g-2">
                    <div class="col-md-8">
                        <p class="mb-1 small"><strong>Mahsulotlar:</strong> <?= $r['mahsulotlar'] ?></p>
                        <p class="mb-0 small"><strong>Manzil:</strong> <?= htmlspecialchars($r['manzil']) ?></p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="fw-bold text-success fs-5"><?= number_format($r['jami_summa'], 0, '', ' ') ?> so'm</div>
                        <?php if (!empty($r['kuryer'])): ?>
                            <small class="text-primary fw-bold">🛵 <?= htmlspecialchars($r['kuryer']) ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($h == 'Topshirilgan'): ?>
                    <hr class="my-2">
                    <?php if ((int)$r['kuryer_baho'] == 0): ?>
                        <form method="POST" class="row g-2 align-items-center mt-1">
                            <input type="hidden" name="buyurtma_id" value="<?= $r['id'] ?>">
                            <div class="col-md-3">
                                <select name="kuryer_baho" class="form-select form-select-sm" required>
                                    <option value="5">⭐⭐⭐⭐⭐ (5 - A'lo)</option>
                                    <option value="4">⭐⭐⭐⭐ (4 - Yaxshi)</option>
                                    <option value="3">⭐⭐⭐ (3 - Qoniqarli)</option>
                                    <option value="2">⭐⭐ (2 - Yomon)</option>
                                    <option value="1">⭐ (1 - Yomon)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="kuryer_izoh" class="form-control form-control-sm" placeholder="Kuryer xizmatiga izoh yozing...">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" name="baho_berish" class="btn btn-warning btn-sm w-100 fw-bold">Baholash</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <small class="text-success fw-bold">✅ Bahoingiz: <?= str_repeat("⭐", (int)$r['kuryer_baho']) ?> <?= !empty($r['kuryer_izoh']) ? '— "' . htmlspecialchars($r['kuryer_izoh']) . '"' : '' ?></small>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info text-center">Sizda hali buyurtmalar mavjud emas. <a href="buyurtma.php" class="fw-bold">Birinchi buyurtmani bering!</a></div>
    <?php endif; ?>
</div>

<?php include_once "footer.php"; ?>