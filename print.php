<?php
session_start();
include_once("db.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../kirish.php");
    exit();
}

if (isset($_GET['oqildi_id'])) {
    $o_id = (int)$_GET['oqildi_id'];
    $link->query("UPDATE muzqaymoq SET oqilgan = 1 WHERE id = $o_id");
    header("Location: print.php?holat=Qabul+qilingan");
    exit();
}

if (isset($_GET['hammasi_oqildi'])) {
    $link->query("UPDATE muzqaymoq SET oqilgan = 1 WHERE oqilgan = 0");
    header("Location: print.php?holat=Qabul+qilingan");
    exit();
}

if (isset($_POST['holat_ozgartir'])) {
    $b_id = (int)$_POST['buyurtma_id'];
    $yangi_holat = $link->real_escape_string($_POST['yangi_holat']);
    $kuryer_sql = "";
    if (isset($_POST['kuryer']) && trim($_POST['kuryer']) != "") {
        $k_val = $link->real_escape_string(trim($_POST['kuryer']));
        $kuryer_sql .= ", kuryer = '$k_val'";
    }
    if (isset($_POST['daqiqa']) && (int)$_POST['daqiqa'] > 0) {
        $daq = (int)$_POST['daqiqa'];
        $boshlanish = date("H:i", strtotime("+" . ($daq - 5) . " minutes"));
        $tugash     = date("H:i", strtotime("+" . ($daq + 5) . " minutes"));
        $vaqt_esc = $link->real_escape_string("$boshlanish - $tugash ($daq daqiqa)");
        $kuryer_sql .= ", yetkazish_vaqti = '$vaqt_esc'";
    }
    $xabar_matn = $link->real_escape_string("Buyurtmangiz kuryerga topshirildi va yo'lga chiqdi!");
    $link->query("UPDATE muzqaymoq SET holat = '$yangi_holat', oqilgan = 1, mijoz_xabar_holati = '$xabar_matn' $kuryer_sql WHERE id = $b_id");
    $redirect_holat = isset($_GET['holat']) ? "?holat=" . urlencode($_GET['holat']) : "";
    header("Location: print.php" . $redirect_holat);
    exit();
}

if (isset($_POST['hammasi_jarayonga'])) {
    $k_val = $link->real_escape_string(trim($_POST['kuryer_all']));
    $daq = (int)$_POST['daqiqa_all'];
    $boshlanish = date("H:i", strtotime("+" . ($daq - 5) . " minutes"));
    $tugash     = date("H:i", strtotime("+" . ($daq + 5) . " minutes"));
    $vaqt_esc   = $link->real_escape_string("$boshlanish - $tugash ($daq daqiqa)");
    $xabar_matn = $link->real_escape_string("Buyurtmangiz kuryerga topshirildi va yo'lga chiqdi!");

    if ($k_val != "") {
        $link->query("UPDATE muzqaymoq 
                      SET holat = 'Jarayonda', oqilgan = 1, kuryer = '$k_val', yetkazish_vaqti = '$vaqt_esc', mijoz_xabar_holati = '$xabar_matn' 
                      WHERE holat = 'Qabul qilingan' OR holat IS NULL OR holat = ''");
    }
    $redirect_holat = isset($_GET['holat']) ? "?holat=" . urlencode($_GET['holat']) : "";
    header("Location: print.php" . $redirect_holat);
    exit();
}

if (isset($_POST['hammasi_topshirildi'])) {
    $xabar_matn = $link->real_escape_string("Buyurtmangiz muvaffaqiyatli yetkazib berildi! Kuryer xizmatini baholang.");
    $link->query("UPDATE muzqaymoq 
                  SET holat = 'Topshirilgan', mijoz_xabar_holati = '$xabar_matn' 
                  WHERE holat = 'Jarayonda'");
    $redirect_holat = isset($_GET['holat']) ? "?holat=" . urlencode($_GET['holat']) : "";
    header("Location: print.php" . $redirect_holat);
    exit();
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/bootstrap.css">
  <title>Buyurtmalar holati</title>
</head>
<body>
  <?php
  include_once("menu.php");

  $kuryer_list = [];
  $kq = $link->query("SELECT * FROM kuryerlar ORDER BY ism ASC");
  if ($kq) {
      while ($kr = $kq->fetch_assoc()) {
          $kuryer_list[] = $kr['ism'] . " (" . $kr['tel'] . ")";
      }
  }

  $adminlar = $link->query("SELECT * FROM 1_jadval WHERE id = {$_SESSION['id']}");
  $satr3 = $adminlar->fetch_assoc();
  $sa = ($satr3['rol'] == 1) ? 1 : 0;

  $a = ($sa == 1 && !empty($_POST['a'])) ? (int)$_POST['a'] : '';
  $b = !empty($_POST['b']) ? $link->real_escape_string($_POST['b']) : '';
  $c = !empty($_POST['c']) ? $link->real_escape_string($_POST['c']) : '';

  $tanlangan_holat = $_GET['holat'] ?? '';

  $shartlar = [];
  if ($sa != 1) {
      $shartlar[] = "id_admin = {$_SESSION['id']}";
  } elseif ($a != '') {
      $shartlar[] = "id_admin = $a";
  }
  if ($b != '') { $shartlar[] = "mahsulotlar LIKE '%$b%'"; }
  if ($c != '') { $shartlar[] = "mijoz LIKE '%$c%'"; }

  $asosiy_where = count($shartlar) > 0 ? "WHERE " . implode(" AND ", $shartlar) : "";

  $soni_barchasi = $link->query("SELECT COUNT(*) as c FROM muzqaymoq $asosiy_where")->fetch_assoc()['c'];
  $soni_qabul = $link->query("SELECT COUNT(*) as c FROM muzqaymoq " . ($asosiy_where ? "$asosiy_where AND " : "WHERE ") . "holat = 'Qabul qilingan'")->fetch_assoc()['c'];
  $soni_jarayon = $link->query("SELECT COUNT(*) as c FROM muzqaymoq " . ($asosiy_where ? "$asosiy_where AND " : "WHERE ") . "holat = 'Jarayonda'")->fetch_assoc()['c'];
  $soni_topshirilgan = $link->query("SELECT COUNT(*) as c FROM muzqaymoq " . ($asosiy_where ? "$asosiy_where AND " : "WHERE ") . "holat = 'Topshirilgan'")->fetch_assoc()['c'];

  if ($tanlangan_holat != '') {
      $holat_esc = $link->real_escape_string($tanlangan_holat);
      $shartlar[] = "holat = '$holat_esc'";
  }

  $final_where = count($shartlar) > 0 ? "WHERE " . implode(" AND ", $shartlar) : "";
  $surov = $link->query("SELECT * FROM muzqaymoq $final_where ORDER BY id DESC");
  $adminlar1 = $link->query("SELECT * FROM 1_jadval");
  ?>

  <div class="container mt-4">
    <h2 class="mb-3">Buyurtmalar boshqaruvi</h2>

    <ul class="nav nav-pills mb-4 gap-2">
      <li class="nav-item">
        <a class="nav-link <?= $tanlangan_holat == '' ? 'active' : 'bg-light text-dark border' ?>" href="print.php">
          Barchasi <span class="badge bg-secondary ms-1"><?= $soni_barchasi ?></span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $tanlangan_holat == 'Qabul qilingan' ? 'active bg-primary' : 'bg-light text-dark border' ?>" href="print.php?holat=Qabul+qilingan">
          Qabul qilingan <span class="badge bg-info text-dark ms-1"><?= $soni_qabul ?></span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $tanlangan_holat == 'Jarayonda' ? 'active bg-warning text-dark' : 'bg-light text-dark border' ?>" href="print.php?holat=Jarayonda">
          Jarayonda <span class="badge bg-warning text-dark ms-1"><?= $soni_jarayon ?></span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $tanlangan_holat == 'Topshirilgan' ? 'active bg-success' : 'bg-light text-dark border' ?>" href="print.php?holat=Topshirilgan">
          Topshirilgan <span class="badge bg-success ms-1"><?= $soni_topshirilgan ?></span>
        </a>
      </li>
    </ul>

    <div class="row g-3 mb-4">
      <?php if ($soni_qabul > 0 && ($tanlangan_holat == '' || $tanlangan_holat == 'Qabul qilingan')): ?>
        <div class="col-12 col-xl-8">
          <form method="POST" class="card border-primary bg-light p-3 shadow-sm">
            <div class="fw-bold text-primary mb-2">⚡ Barcha "Qabul qilingan" buyurtmalarni (<?= $soni_qabul ?> ta) birdaniga yo'lga chiqarish:</div>
            <div class="row g-2 align-items-center">
              <div class="col-12 col-md-5">
                <select name="kuryer_all" class="form-select" required>
                  <option value="">-- Kuryer tanlang --</option>
                  <?php foreach ($kuryer_list as $k_item): ?>
                    <option value="<?= htmlspecialchars($k_item) ?>"><?= htmlspecialchars($k_item) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-md-4">
                <select name="daqiqa_all" class="form-select" required>
                  <option value="20">⏱ 15 - 25 daqiqada</option>
                  <option value="30" selected>⏱ 25 - 35 daqiqada</option>
                  <option value="45">⏱ 40 - 50 daqiqada</option>
                  <option value="60">⏱ 55 - 65 daqiqada</option>
                </select>
              </div>
              <div class="col-12 col-md-3">
                <button type="submit" name="hammasi_jarayonga" class="btn btn-primary w-100 fw-bold" onclick="return confirm('Barcha <?= $soni_qabul ?> ta buyurtma jarayonga o\'tkazilsinmi?')">
                  Hammasini berish →
                </button>
              </div>
            </div>
          </form>
        </div>
      <?php endif; ?>

      <?php if ($soni_jarayon > 0 && ($tanlangan_holat == '' || $tanlangan_holat == 'Jarayonda')): ?>
        <div class="col-12 col-xl-4">
          <form method="POST" class="card border-success bg-light p-3 shadow-sm h-100 d-flex justify-content-center">
            <div class="fw-bold text-success mb-2">✅ Yo'ldagi barcha buyurtmalarni (<?= $soni_jarayon ?> ta) yakunlash:</div>
            <button type="submit" name="hammasi_topshirildi" class="btn btn-success w-100 fw-bold" onclick="return confirm('Jarayondagi barcha <?= $soni_jarayon ?> ta buyurtma Topshirilgan deb belgilansinmi?')">
              Hammasini "Topshirilgan" qilish ✓
            </button>
          </form>
        </div>
      <?php endif; ?>
    </div>

    <form action="" method="post" class="row my-3 g-2">
      <?php if ($sa == 1): ?>
        <div class="col-12 col-md-6 col-lg-3">
          <label for="a" class="form-label">Admin</label>
          <select name="a" id="a" class="form-select">
            <option value="">Barchasi</option>
            <?php while ($satr1 = $adminlar1->fetch_assoc()): ?>
              <option value="<?= $satr1["id"]; ?>" <?= ($a == $satr1["id"]) ? 'selected' : '' ?>>
                <?= htmlspecialchars($satr1["ism"]); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      <?php endif; ?>
      <div class="col-12 col-md-6 col-lg-3">
        <label for="b" class="form-label">Muzqaymoq nomi</label>
        <input type="text" name="b" id="b" class="form-control" value="<?= htmlspecialchars($b) ?>">
      </div>
      <div class="col-12 col-md-6 col-lg-3">
        <label for="c" class="form-label">Mijoz ismi</label>
        <input type="text" name="c" id="c" class="form-control" value="<?= htmlspecialchars($c) ?>">
      </div>
      <div class="col-12 col-md-6 col-lg-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Qidirish</button>
      </div>
    </form>

    <div class="row g-3 mb-5">
      <?php if ($surov && $surov->num_rows > 0): ?>
        <?php while ($satr = $surov->fetch_assoc()): ?>
          <?php
            $h = $satr['holat'] ?? 'Qabul qilingan';
            $badge_class = 'bg-primary';
            if ($h == 'Jarayonda') $badge_class = 'bg-warning text-dark';
            if ($h == 'Topshirilgan') $badge_class = 'bg-success';
          ?>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card w-100 h-100 shadow-sm">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <small class="text-muted fw-bold">#<?= $satr["id"]; ?></small>
                  <a href="chek.php?id=<?= $satr['id'] ?>" target="_blank" class="btn btn-outline-dark btn-sm py-0 px-2 ms-1" style="font-size: 11px;">🖨 Chek</a>
                </div>
                <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($h) ?></span>
              </div>
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?= htmlspecialchars($satr["mijoz"]); ?></h5>
                <p class="card-text small">
                  <strong>Buyurtma:</strong><br><?= $satr["mahsulotlar"]; ?><br><br>
                  <strong>Summa:</strong> <?= number_format($satr["jami_summa"], 0, '', ' '); ?> so'm<br>
                  <strong>Sana:</strong> <?= htmlspecialchars($satr["sana"]); ?><br>
                  <strong>Tel:</strong> <?= htmlspecialchars($satr["tel"]); ?><br>
                  <strong>Manzil:</strong> <?= htmlspecialchars($satr["manzil"]); ?><br>
                  <strong>PIN-kod:</strong> <span class="badge bg-secondary"><?= htmlspecialchars($satr["maxfiy_kod"] ?? '-'); ?></span><br>
                  <?php if (!empty($satr["kuryer"])): ?>
                    <span class="text-primary fw-bold d-block mt-1">🛵 Kuryer: <?= htmlspecialchars($satr["kuryer"]); ?></span>
                  <?php endif; ?>
                  <?php if (!empty($satr["yetkazish_vaqti"])): ?>
                    <span class="text-danger fw-bold d-block">🕒 Vaqt: <?= htmlspecialchars($satr["yetkazish_vaqti"]); ?></span>
                  <?php endif; ?>
                </p>

                <form method="POST" class="mt-auto pt-2 border-top">
                  <input type="hidden" name="buyurtma_id" value="<?= $satr["id"]; ?>">
                  <?php if ($h == 'Qabul qilingan'): ?>
                    <input type="hidden" name="yangi_holat" value="Jarayonda">
                    <select name="kuryer" class="form-select form-select-sm mb-2" required>
                      <option value="">-- Kuryer tanlang --</option>
                      <?php foreach ($kuryer_list as $k_item): ?>
                        <option value="<?= htmlspecialchars($k_item) ?>"><?= htmlspecialchars($k_item) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <select name="daqiqa" class="form-select form-select-sm mb-2" required>
                      <option value="20">⏱ 15 - 25 daqiqada</option>
                      <option value="30" selected>⏱ 25 - 35 daqiqada</option>
                      <option value="45">⏱ 40 - 50 daqiqada</option>
                      <option value="60">⏱ 55 - 65 daqiqada</option>
                    </select>
                    <button type="submit" name="holat_ozgartir" class="btn btn-warning btn-sm w-100 fw-bold">
                      Kuryerga berish →
                    </button>
                  <?php elseif ($h == 'Jarayonda'): ?>
                    <input type="hidden" name="yangi_holat" value="Topshirilgan">
                    <button type="submit" name="holat_ozgartir" class="btn btn-outline-success btn-sm w-100 fw-bold">
                      Topshirilgan qilish ✓
                    </button>
                  <?php else: ?>
                    <div class="alert alert-success py-1 px-2 mb-0 small text-center fw-bold">
                      Mijozga topshirilgan ✓
                    </div>
                  <?php endif; ?>
                </form>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-info text-center">Bu bo'limda buyurtmalar topilmadi.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>