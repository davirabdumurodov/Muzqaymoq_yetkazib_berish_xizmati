<?php
session_start();
include_once("db.php");
$ombor_surov = $link->query("SELECT * FROM ombor WHERE zaxira > 0");
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Yangi buyurtma qo'shish</title>
  <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body>
  <?php include_once("menu.php"); ?>
  <div class="container mt-4 mb-5">
    <h2 class="mb-4">Yangi buyurtma rasmiylashtirish</h2>
    <form action="valid.php" method="post">
      <div class="row g-3 mb-4">
        <div class="col-12 col-md-3">
          <label for="b" class="form-label">Mijoz ismi</label>
          <input type="text" name="b" id="b" class="form-control" required>
        </div>
        <div class="col-12 col-md-3">
          <label for="g" class="form-label">Telefon raqami (+998)</label>
          <input type="text" name="g" id="g" class="form-control" required placeholder="+998901234567">
        </div>
        <div class="col-12 col-md-4">
          <label for="e" class="form-label">Yetkazib berish manzili</label>
          <input type="text" name="e" id="e" class="form-control" required placeholder="Samarqand sh.">
        </div>
        <div class="col-12 col-md-2">
          <label for="d" class="form-label">Sana</label>
          <input type="date" name="d" id="d" class="form-control" required value="<?= date('Y-m-d'); ?>">
        </div>
      </div>

      <h4>Muzqaymoqlarni tanlang (bir nechta tanlash mumkin):</h4>
      <div class="row g-3 mt-1">
        <?php while ($m = $ombor_surov->fetch_assoc()): ?>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100">
              <img src="upload/<?= $m['rasm']; ?>" class="card-img-top" style="height: 160px; object-fit: cover;" alt="">
              <div class="card-body">
                <h5 class="card-title"><?= $m['nomi']; ?></h5>
                <p class="card-text mb-2">
                  Turi: <?= $m['turi']; ?><br>
                  Narxi: <strong><?= number_format($m['narxi'], 0, '', ' '); ?> so'm</strong><br>
                  <small class="text-muted">Omborda: <?= $m['zaxira']; ?> dona</small>
                </p>
                <label class="form-label">Buyurtma soni:</label>
                <input type="number" name="soni[<?= $m['id']; ?>]" min="0" max="<?= $m['zaxira']; ?>" value="0" class="form-control">
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>

      <div class="mt-4">
        <button type="submit" class="btn btn-primary btn-lg">Buyurtmani saqlash</button>
      </div>
    </form>
  </div>
  <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>