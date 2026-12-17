<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buyurtmani tahrirlash</title>
  <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body>
  <?php
  include_once("menu.php");
  include_once("db.php");
  $id_user = $_POST['id_user'];
  $surov = $link->query("SELECT * FROM muzqaymoq WHERE id = $id_user ");
  $natija = $surov->fetch_assoc();
  ?>
  <div class="container">
    <h1>
      id qiymati <?= $_POST['id_user']; ?> bo'lgan buyurtmaning kerakli ma'lumotlarini o'zgartirib qayta saqlang
    </h1>
    <form action="edit2.php" method="post" class="row g-4">
      <div class="col-12 col-md-6 col-lg-4">
        <label for="a" class="form-label">Mijoz ismi</label>
        <input type="text" name="a" id="a" required
          value="<?= $natija["mijoz"]; ?>"
          class="form-control">
      </div>
      <div class="col-12 col-md-6 col-lg-4">
        <label for="d" class="form-label">Yetkazib berish sanasi</label>
        <input type="date" name="d" id="d" class="form-control"
          value="<?= $natija["sana"]; ?>">
      </div>
      <div class="col-12 col-md-6 col-lg-4">
        <label for="e" class="form-label">Yetkazib berish manzili</label>
        <input type="text" name="e" id="e" required
          value="<?= $natija["manzil"]; ?>"
          class="form-control">
      </div>
      <div class="col-12 col-md-6 col-lg-4">
        <label for="f" class="form-label">Jami summa (so'mda)</label>
        <input type="number" name="f" id="f" class="form-control" required
          value="<?= $natija["jami_summa"]; ?>">
      </div>
      <div class="col-12 col-md-6 col-lg-4">
        <label for="g" class="form-label">Telefon raqami</label>
        <input type="text" name="g" id="g" class="form-control" required
          value="<?= $natija["tel"]; ?>">
      </div>
      <div class="col-12 col-md-6 col-lg-4">
        <label for="b" class="form-label">Buyurtma mahsulotlari</label>
        <textarea name="b" id="b" rows="3" class="form-control" required><?= strip_tags(str_replace('<br>', "\n", $natija["mahsulotlar"])); ?></textarea>
      </div>
      <div class="col-12 col-md-6 col-lg-4">
        <input type="hidden" name="id_raqam" value="<?= $id_user ?>">
        <button type="submit" class="btn btn-primary">Yuborish</button>
      </div>
    </form>
  </div>

  <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>