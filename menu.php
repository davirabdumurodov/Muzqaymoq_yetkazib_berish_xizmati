<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['id'])) {
    header("Location: ../kirish.php");
    exit();
}
include_once("db.php");

$yangi_b_surov = $link->query("SELECT * FROM muzqaymoq WHERE oqilgan = 0 ORDER BY id DESC LIMIT 5");
$yangi_b_soni_q = $link->query("SELECT COUNT(*) as c FROM muzqaymoq WHERE oqilgan = 0");
$yangi_b_soni = $yangi_b_soni_q ? $yangi_b_soni_q->fetch_assoc()['c'] : 0;

$yangi_f_q = $link->query("SELECT COUNT(*) as c FROM fikrlar WHERE tasdiq = 0");
$yangi_f_soni = $yangi_f_q ? $yangi_f_q->fetch_assoc()['c'] : 0;

$tugagan_ombor_q = $link->query("SELECT COUNT(*) as c FROM ombor WHERE zaxira <= 0");
$tugagan_ombor = $tugagan_ombor_q ? $tugagan_ombor_q->fetch_assoc()['c'] : 0;
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muzqaymoq Yetkazib Berish — Admin</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-primary navbar-dark shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="admin.php">
        <img src="<?php echo $_SESSION['rasm'] ?? ''; ?>" alt="Logo" style="width:40px;" class="rounded-pill">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="admin.php">Bosh sahifa</a></li>
          <li class="nav-item">
            <a class="nav-link" href="ombor.php">
              Ombor
              <?php if ($tugagan_ombor > 0): ?>
                <span class="badge bg-danger rounded-pill"><?= $tugagan_ombor ?></span>
              <?php endif; ?>
            </a>
          </li>
          <li class="nav-item"><a class="nav-link" href="add.php">Buyurtma qo‘shish</a></li>
          <li class="nav-item"><a class="nav-link" href="print.php">Buyurtmalar</a></li>
          <li class="nav-item"><a class="nav-link" href="edit.php">Tahrirlash</a></li>
          <li class="nav-item"><a class="nav-link" href="delete.php">O‘chirish</a></li>
          <li class="nav-item"><a class="nav-link" href="kuryer_statistika.php">Kuryerlar</a></li>
          <li class="nav-item">
            <a class="nav-link" href="qoshimcha.php">
              Jamoa / Kuryer / Izoh
              <?php if ($yangi_f_soni > 0): ?>
                <span class="badge bg-danger rounded-pill"><?= $yangi_f_soni ?></span>
              <?php endif; ?>
            </a>
          </li>
        </ul>

        <div class="d-flex align-items-center gap-2">
          <div class="dropdown">
            <button class="btn btn-light btn-sm position-relative dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              ✉️ Xabarlar
              <?php if ($yangi_b_soni > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  <?= $yangi_b_soni ?>
                </span>
              <?php endif; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow" style="width: 340px; max-height: 400px; overflow-y: auto;">
              <li class="dropdown-header fw-bold text-dark border-bottom">
                O'qilmagan buyurtmalar (<?= $yangi_b_soni ?> ta)
              </li>
              <?php if ($yangi_b_surov && $yangi_b_surov->num_rows > 0): ?>
                <?php while ($xb = $yangi_b_surov->fetch_assoc()): ?>
                  <li>
                    <a class="dropdown-item py-2 border-bottom text-wrap bg-light" href="print.php?oqildi_id=<?= $xb['id'] ?>">
                      <div class="d-flex justify-content-between">
                        <strong class="text-primary">🔵 <?= htmlspecialchars($xb['mijoz']) ?></strong>
                        <small class="text-muted"><?= htmlspecialchars($xb['sana']) ?></small>
                      </div>
                      <div class="small fw-bold text-dark"><?= strip_tags($xb['mahsulotlar']) ?></div>
                      <div class="small text-success">Summa: <?= number_format($xb['jami_summa'], 0, '', ' ') ?> so'm</div>
                    </a>
                  </li>
                <?php endwhile; ?>
                <li><a class="dropdown-item text-center text-primary fw-bold py-2" href="print.php?hammasi_oqildi=1">Barchasini o'qilgan qilish ✓</a></li>
              <?php else: ?>
                <li class="dropdown-item text-muted text-center py-3">Yangi xabarlar yo'q</li>
              <?php endif; ?>
            </ul>
          </div>

          <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Tizimdan chiqmoqchimisiz?')">
            Chiqish
          </a>
        </div>
      </div>
    </div>
  </nav>