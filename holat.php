<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// Oldin saqlanib qolgan mijoz buyurtmalari xotirasini tozalaymiz
unset($_SESSION['mening_buyurtmalarim']);

include_once "admin/db.php";
$link->set_charset("utf8mb4");

// Mijoz kuryer va yetkazib berish xizmatini baholashi (Faqat to'g'ri PIN-kod bilan)
if (isset($_POST['baho_berish'])) {
    $b_id = (int)$_POST['buyurtma_id'];
    $baho = (int)$_POST['kuryer_baho'];
    $izoh = trim($_POST['kuryer_izoh']);
    $kod  = trim($_POST['maxfiy_kod']);

    if ($baho >= 1 && $baho <= 5 && $kod !== '') {
        $stmt = $link->prepare("UPDATE muzqaymoq SET kuryer_baho = ?, kuryer_izoh = ? WHERE id = ? AND maxfiy_kod = ?");
        $stmt->bind_param("isis", $baho, $izoh, $b_id, $kod);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: holat.php?b_id=" . $b_id . "&kod=" . urlencode($kod) . "&baholandi=1");
    exit();
}

include_once "header.php";

$qidirilgan_id  = isset($_GET['b_id']) ? (int)$_GET['b_id'] : 0;
$qidirilgan_kod = isset($_GET['kod']) ? trim($_GET['kod']) : '';
$buyurtma = null;
$xato_xabar = "";

// Faqat joriy so'rovda Buyurtma raqami va 4 xonali PIN-kod kiritilgan bo'lsagina bazadan olamiz
if ($qidirilgan_id > 0 && $qidirilgan_kod !== '') {
    $stmt = $link->prepare("SELECT * FROM muzqaymoq WHERE id = ? AND maxfiy_kod = ? LIMIT 1");
    $stmt->bind_param("is", $qidirilgan_id, $qidirilgan_kod);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $buyurtma = $res->fetch_assoc();
    } else {
        $xato_xabar = "Buyurtma raqami yoki 4 xonali maxfiy PIN-kod noto'g'ri!";
    }
    $stmt->close();
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm border-0 p-4" style="border-radius: 18px;">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1">🔒 Buyurtmani Xavfsiz Kuzatish</h3>
                    <p class="text-muted small mb-0">Buyurtma holatini ko'rish uchun buyurtma raqami va 4 xonali PIN-kodni kiriting</p>
                </div>

                <?php if (isset($_GET['yangi']) && $buyurtma): ?>
                    <div class="alert alert-success border-success shadow-sm text-center mb-4" style="border-radius: 14px;">
                        <h5 class="fw-bold mb-1">✅ Buyurtmangiz muvaffaqiyatli qabul qilindi!</h5>
                        <p class="small mb-2">Keyinchalik holatni tekshirish uchun quyidagi ma'lumotlarni saqlab qo'ying:</p>
                        <div class="d-inline-flex gap-3 bg-white px-4 py-2 rounded-3 border">
                            <span>Buyurtma raqami: <strong class="text-primary fs-5">#<?= $buyurtma['id'] ?></strong></span>
                            <span class="border-start ps-3">Maxfiy PIN-kod: <strong class="text-danger fs-5"><?= htmlspecialchars($buyurtma['maxfiy_kod']) ?></strong></span>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['baholandi'])): ?>
                    <div class="alert alert-success text-center fw-bold shadow-sm">
                        🙏 Rahmat! Bahoingiz va fikringiz muvaffaqiyatli qabul qilindi.
                    </div>
                <?php endif; ?>

                <?php if ($xato_xabar): ?>
                    <div class="alert alert-danger text-center small fw-bold"><?= $xato_xabar ?></div>
                <?php endif; ?>

                <form method="GET" action="holat.php" class="row g-2 justify-content-center mb-4 bg-light p-3 rounded-3 border">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">Buyurtma raqami (#)</label>
                        <input type="number" name="b_id" class="form-control" placeholder="Masalan: 8" value="<?= $qidirilgan_id > 0 ? $qidirilgan_id : '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold mb-1">4 xonali maxfiy PIN-kod</label>
                        <input type="text" name="kod" maxlength="4" class="form-control" placeholder="Masalan: 1599" value="<?= htmlspecialchars($qidirilgan_kod) ?>" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-pink w-100 fw-bold">Tekshirish</button>
                    </div>
                </form>

                <?php
                $baholanmagan_bor = false;
                if ($buyurtma):
                    $r = $buyurtma;
                    $h = $r['holat'] ?? 'Qabul qilingan';
                    $foiz = 33;
                    $rang = "bg-primary";
                    if ($h == 'Jarayonda') { $foiz = 68; $rang = "bg-warning text-dark"; }
                    if ($h == 'Topshirilgan') { $foiz = 100; $rang = "bg-success"; }
                    $baho_kerak = ($h == 'Topshirilgan' && (int)$r['kuryer_baho'] == 0);
                    if ($baho_kerak) $baholanmagan_bor = true;
                ?>

                <div class="d-flex justify-content-end mb-2">
                    <a href="holat.php" class="btn btn-outline-secondary btn-sm">✕ Ekranni tozalash / Chiqish</a>
                </div>

                <?php if ($baho_kerak): ?>
                    <div class="alert alert-warning border-warning shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2" style="border-radius: 12px;">
                        <div>
                            <strong>🎉 Buyurtma #<?= $r['id'] ?> yetkazib berildi!</strong><br>
                            <span class="small">Yetkazib berish sifati va kuryer xizmatini baholashni tavsiya qilamiz!</span>
                        </div>
                        <a href="#bahoBlok_<?= $r['id'] ?>" class="btn btn-warning btn-sm fw-bold">⭐ Hozir baholash ↓</a>
                    </div>
                <?php endif; ?>

                <div class="card border shadow-sm mb-4" style="border-radius: 15px; overflow: hidden;">
                    <div class="p-3 <?= $h == 'Topshirilgan' ? 'bg-success text-white' : ($h == 'Jarayonda' ? 'bg-warning text-dark' : 'bg-primary text-white') ?>">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <span class="badge bg-dark mb-1">Buyurtma #<?= $r['id'] ?> | PIN: <?= htmlspecialchars($r['maxfiy_kod']) ?></span>
                                <h5 class="fw-bold mb-0">
                                    <?php if ($h == 'Qabul qilingan'): ?>
                                        ⏳ Buyurtmangiz qabul qilindi, tayyorlanmoqda...
                                    <?php elseif ($h == 'Jarayonda'): ?>
                                        🛵 Buyurtmangiz jarayonda! Kuryer yo'lda
                                    <?php else: ?>
                                        ✅ Buyurtmangiz yetkazib berildi! Yoqimli ishtaha!
                                    <?php endif; ?>
                                </h5>
                            </div>
                            <div class="bg-white text-dark px-3 py-2 rounded-3 shadow-sm text-center mt-2 mt-md-0">
                                <small class="d-block text-muted" style="font-size: 11px;">YETKAZIB BERISH VAQTI</small>
                                <?php if (!empty($r['yetkazish_vaqti'])): ?>
                                    <strong class="fs-6 text-danger">🕒 <?= htmlspecialchars($r['yetkazish_vaqti']) ?></strong>
                                <?php else: ?>
                                    <strong class="small text-secondary">⏳ Tez orada belgilanadi</strong>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="progress mb-2" style="height: 10px; border-radius: 10px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated <?= $rang ?>" style="width: <?= $foiz ?>%;"></div>
                        </div>
                        <div class="d-flex justify-content-between small fw-bold mb-4">
                            <span class="text-primary">1. Qabul qilindi ✓</span>
                            <span class="<?= ($h == 'Jarayonda' || $h == 'Topshirilgan') ? 'text-warning' : 'text-muted' ?>">2. Jarayonda (Yo'lda) 🛵</span>
                            <span class="<?= $h == 'Topshirilgan' ? 'text-success' : 'text-muted' ?>">3. Yetkazib berildi 🏠</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-7">
                                <p class="mb-1"><strong>Mijoz:</strong> <?= htmlspecialchars($r['mijoz']) ?></p>
                                <p class="mb-1"><strong>Manzil:</strong> <?= htmlspecialchars($r['manzil']) ?></p>
                                <p class="mb-1"><strong>Mahsulotlar:</strong> <?= $r['mahsulotlar'] ?></p>
                                <p class="mb-0"><strong>Jami summa:</strong> <span class="text-success fw-bold"><?= number_format($r['jami_summa'], 0, '', ' ') ?> so'm</span></p>
                            </div>
                            <div class="col-md-5 border-start">
                                <p class="mb-2"><strong>Kuryer:</strong><br>
                                    <?= !empty($r['kuryer']) ? "🛵 <span class='fw-bold text-primary'>" . htmlspecialchars($r['kuryer']) . "</span>" : "<span class='text-muted'>Tez orada biriktiriladi</span>" ?>
                                </p>
                                <?php if (!empty($r['yetkazish_vaqti'])): ?>
                                    <p class="mb-0 small"><strong>Vaqt oralig'i:</strong><br>
                                        <span class="badge bg-danger">🕒 <?= htmlspecialchars($r['yetkazish_vaqti']) ?></span>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if ($h == 'Topshirilgan'): ?>
                            <hr>
                            <?php if ((int)$r['kuryer_baho'] == 0): ?>
                                <div id="bahoBlok_<?= $r['id'] ?>" class="p-3 rounded-3 border border-2 border-warning" style="background-color: #fffdf2;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-bold mb-0 text-dark">⭐ Yetkazib berish va kuryer xizmatini baholang:</h6>
                                        <span class="badge bg-warning text-dark">Tavsiya etiladi</span>
                                    </div>
                                    <p class="small text-muted mb-3">Buyurtmangiz o'z vaqtida va sifatli yetib keldimi? Bahoyingizni qoldiring:</p>
                                    <form method="POST">
                                        <input type="hidden" name="buyurtma_id" value="<?= $r['id'] ?>">
                                        <input type="hidden" name="maxfiy_kod" value="<?= htmlspecialchars($r['maxfiy_kod']) ?>">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-4">
                                                <select name="kuryer_baho" class="form-select" required>
                                                    <option value="5">⭐⭐⭐⭐⭐ (5 - A'lo)</option>
                                                    <option value="4">⭐⭐⭐⭐ (4 - Yaxshi)</option>
                                                    <option value="3">⭐⭐⭐ (3 - Qoniqarli)</option>
                                                    <option value="2">⭐⭐ (2 - Yomon)</option>
                                                    <option value="1">⭐ (1 - Juda yomon)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5">
                                                <input type="text" name="kuryer_izoh" class="form-control" placeholder="Fikr yoki taklifingizni yozing...">
                                            </div>
                                            <div class="col-md-3">
                                                <button type="submit" name="baho_berish" class="btn btn-warning w-100 fw-bold">Bahoni yuborish</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success border mb-0 py-2 small">
                                    <strong>✅ Sizning bahoingiz:</strong> 
                                    <span class="fs-6"><?= str_repeat("⭐", (int)$r['kuryer_baho']) ?></span>
                                    <?php if (!empty($r['kuryer_izoh'])): ?>
                                        — <em>"<?= htmlspecialchars($r['kuryer_izoh']) ?>"</em>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <p class="mb-0">Buyurtma holatini ko'rish uchun yuqoriga <strong>Buyurtma raqami</strong> va <strong>4 xonali maxfiy PIN-kodni</strong> kiriting.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($baholanmagan_bor)): ?>
<script>
    window.addEventListener('load', function() {
        const birinchiBaho = document.querySelector('[id^="bahoBlok_"]');
        if (birinchiBaho) {
            birinchiBaho.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
</script>
<?php endif; ?>

<?php include_once "footer.php"; ?>