<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once "admin/db.php";
$link->set_charset("utf8mb4");

$tanlangan_id = isset($_GET['tanlangan_id']) ? (int)$_GET['tanlangan_id'] : 0;
$xabar = "";

$kabinet_mijoz_id = $_SESSION['mijoz_id'] ?? null;
$def_ism    = $_SESSION['mijoz_ism'] ?? '';
$def_tel    = $_SESSION['mijoz_tel'] ?? '';
$def_manzil = $_SESSION['mijoz_manzil'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['buyurtma_berish'])) {
    $mijoz  = trim($_POST['mijoz']);
    $tel    = trim($_POST['tel']);
    $manzil = trim($_POST['manzil']);
    $sana   = date("Y-m-d");

    $mahsulot_ids = $_POST['mahsulot_id'] ?? [];
    $sonlar       = $_POST['soni'] ?? [];

    $tanlangan_royxat = [];
    $jami_summa = 0;

    for ($i = 0; $i < count($mahsulot_ids); $i++) {
        $m_id = (int)$mahsulot_ids[$i];
        $soni = (int)$sonlar[$i];

        if ($m_id > 0 && $soni > 0) {
            $q = $link->query("SELECT * FROM ombor WHERE id = $m_id");
            if ($row = $q->fetch_assoc()) {
                if ($row['zaxira'] >= $soni) {
                    $summa = $row['narxi'] * $soni;
                    $jami_summa += $summa;
                    $tanlangan_royxat[] = [
                        'id'   => $m_id,
                        'nomi' => $row['nomi'],
                        'turi' => $row['turi'],
                        'soni' => $soni
                    ];
                } else {
                    $xabar = "<div class='alert alert-danger'>Kechirasiz, <b>{$row['nomi']}</b> omborda faqat {$row['zaxira']} dona qolgan!</div>";
                    break;
                }
            }
        }
    }

    if ($xabar == "" && count($tanlangan_royxat) > 0) {
        $matn_qismlar = [];
        foreach ($tanlangan_royxat as $item) {
            $matn_qismlar[] = "{$item['nomi']} ({$item['turi']}) x {$item['soni']} ta";
            $link->query("UPDATE ombor SET zaxira = zaxira - {$item['soni']} WHERE id = {$item['id']}");
        }
        $mahsulotlar_matni = implode(", ", $matn_qismlar);
        $maxfiy_kod = (string)rand(1000, 9999);

        $stmt = $link->prepare("INSERT INTO muzqaymoq (id_admin, mijoz_id, mijoz, mahsulotlar, sana, manzil, jami_summa, tel, holat, oqilgan, maxfiy_kod) VALUES (1, ?, ?, ?, ?, ?, ?, ?, 'Qabul qilingan', 0, ?)");
        $stmt->bind_param("issssiss", $kabinet_mijoz_id, $mijoz, $mahsulotlar_matni, $sana, $manzil, $jami_summa, $tel, $maxfiy_kod);
        $stmt->execute();
        $yangi_id = $stmt->insert_id;
        $stmt->close();

        if ($kabinet_mijoz_id) {
            header("Location: mijoz_kabinet.php?yangi=1");
            exit();
        } else {
            header("Location: holat.php?b_id=" . $yangi_id . "&kod=" . $maxfiy_kod . "&yangi=1");
            exit();
        }
    } elseif ($xabar == "") {
        $xabar = "<div class='alert alert-warning'>Kamida bitta muzqaymoq tanlang!</div>";
    }
}

$ombor_q = $link->query("SELECT * FROM ombor WHERE zaxira > 0 ORDER BY nomi ASC");
$ombor_list = [];
while ($r = $ombor_q->fetch_assoc()) {
    $ombor_list[] = $r;
}

include_once "header.php";
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 18px;">
                <h2 class="text-center fw-bold mb-2">🍦 Onlayn Buyurtma Berish</h2>
                <p class="text-center text-muted mb-4">Sevimli muzqaymoqlaringizni tanlang — 30 daqiqada yetkazamiz!</p>

                <?php if (!$kabinet_mijoz_id): ?>
                    <div class="alert alert-light border text-center small mb-4">
                        Doimiy mijozmisiz? <a href="mijoz_kirish.php" class="fw-bold">Kabinetga kiring</a> — ma'lumotlaringiz avtomatik to'ldiriladi!
                    </div>
                <?php endif; ?>

                <?= $xabar ?>

                <form method="POST" action="buyurtma.php">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Ismingiz yoki Do'kon nomi *</label>
                            <input type="text" name="mijoz" class="form-control" value="<?= htmlspecialchars($def_ism) ?>" placeholder="Ismingizni kiriting" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Telefon raqamingiz *</label>
                            <input type="tel" name="tel" class="form-control" value="<?= htmlspecialchars($def_tel) ?>" placeholder="+998 90 123 45 67" pattern="[\+0-9\s\-\(\)]{9,20}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Yetkazib berish manzili *</label>
                            <input type="text" name="manzil" class="form-control" value="<?= htmlspecialchars($def_manzil) ?>" placeholder="Shahar, ko'cha, uy yoki mo'ljal..." required>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3">Muzqaymoqlarni tanlang:</h5>
                    <div id="mahsulotlarKonteyner">
                        <div class="row g-2 mb-2 mahsulot-qator align-items-center">
                            <div class="col-7">
                                <select name="mahsulot_id[]" class="form-select mahsulot-select" onchange="hisobla()" required>
                                    <option value="" data-narx="0">-- Muzqaymoq turini tanlang --</option>
                                    <?php foreach ($ombor_list as $m): ?>
                                        <option value="<?= $m['id'] ?>" data-narx="<?= $m['narxi'] ?>" <?= ($tanlangan_id == $m['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($m['nomi']) ?> (<?= htmlspecialchars($m['turi']) ?>) — <?= number_format($m['narxi'], 0, '', ' ') ?> so'm [<?= $m['zaxira'] ?> ta bor]
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-3">
                                <input type="number" name="soni[]" class="form-control soni-input" min="1" value="1" oninput="hisobla()" required>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-outline-danger w-100" onclick="qatorOchir(this)">✕</button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm mb-4" onclick="qatorQosh()">+ Yana muzqaymoq qo'shish</button>

                    <div class="alert alert-light border d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold fs-5">Jami to'lov:</span>
                        <span class="fw-bold fs-4 text-success" id="jamiSumma">0 so'm</span>
                    </div>

                    <button type="submit" name="buyurtma_berish" class="btn btn-pink btn-lg w-100 fw-bold">Buyurtmani tasdiqlash</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function qatorQosh() {
    const konteyner = document.getElementById('mahsulotlarKonteyner');
    const birinchi = konteyner.querySelector('.mahsulot-qator');
    const yangi = birinchi.cloneNode(true);
    yangi.querySelector('select').selectedIndex = 0;
    yangi.querySelector('input').value = 1;
    konteyner.appendChild(yangi);
    hisobla();
}

function qatorOchir(btn) {
    const qatorlar = document.querySelectorAll('.mahsulot-qator');
    if (qatorlar.length > 1) {
        btn.closest('.mahsulot-qator').remove();
        hisobla();
    }
}

function hisobla() {
    let jami = 0;
    document.querySelectorAll('.mahsulot-qator').forEach(qator => {
        const sel = qator.querySelector('.mahsulot-select');
        const narx = parseInt(sel.options[sel.selectedIndex]?.getAttribute('data-narx') || 0);
        const soni = parseInt(qator.querySelector('.soni-input').value || 0);
        jami += narx * soni;
    });
    document.getElementById('jamiSumma').innerText = jami.toLocaleString('ru-RU') + " so'm";
}

window.addEventListener('load', hisobla);
</script>

<?php include_once "footer.php"; ?>