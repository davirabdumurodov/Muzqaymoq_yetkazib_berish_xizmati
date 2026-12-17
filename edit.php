<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <title>Tahrirlash sahifasi</title>
</head>

<body>
    <?php
    include_once("menu.php");
    include_once("db.php");
    $adminlar = $link->query("SELECT * FROM 1_jadval WHERE id = {$_SESSION['id']}");
    $satr3 = $adminlar->fetch_assoc();
    $sa = 0;
    $a = '';
    if ($satr3['rol'] == 1) $sa = 1;

    if ($sa == 1) {
        if (!empty($_POST['a'])) $a = htmlspecialchars($_POST['a'], ENT_QUOTES);
    }

    if (!empty($_POST['b'])) $b = htmlspecialchars($_POST['b'], ENT_QUOTES);
    else $b = '';
    if (!empty($_POST['c'])) $c = htmlspecialchars($_POST['c'], ENT_QUOTES);
    else $c = '';

    if ($sa != 1) {
        if ($a == '') {
            $surov = $link->query("SELECT * FROM muzqaymoq WHERE id_admin = {$_SESSION['id']} AND mijoz LIKE '%$b%' AND mahsulotlar LIKE '%$c%' ");
        } else $surov = $link->query("SELECT * FROM muzqaymoq WHERE id_admin = {$_SESSION['id']} AND id_admin = $a AND mijoz LIKE '%$b%' AND mahsulotlar LIKE '%$c%' ");
    } else {
        if ($a == '') {
            $surov = $link->query("SELECT * FROM muzqaymoq WHERE mijoz LIKE '%$b%' AND mahsulotlar LIKE '%$c%' ");
        } else $surov = $link->query("SELECT * FROM muzqaymoq WHERE id_admin = $a AND mijoz LIKE '%$b%' AND mahsulotlar LIKE '%$c%' ");
    }

    $adminlar1 = $link->query("SELECT * FROM 1_jadval ");
    ?>

    <div class="container">
        <h1>Tahrirlash sahifasi</h1>

        <form action="#" method="post" class="row my-3">
            <?php if ($sa == 1): ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="a" class="form-label">Admin</label>
                    <select name="a" id="a" class="form-select">
                        <option value=""></option>
                        <?php while ($satr1 = $adminlar1->fetch_assoc()): ?>
                            <option value="<?= $satr1["id"]; ?>">
                                <?= $satr1["ism"]; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="col-12 col-md-6 col-lg-3">
                <label for="b" class="form-label">Mijoz ismi</label>
                <input type="text" name="b" id="b" class="form-control">
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label for="c" class="form-label">Muzqaymoq nomi</label>
                <input type="text" name="c" id="c" class="form-control">
            </div>
            <div class="col-12 col-md-6 col-lg-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    Ok
                </button>
            </div>
        </form>

        <div class="row g-3">
            <?php while ($satr = $surov->fetch_assoc()): ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card w-100 h-100">
                        <div class="card-body">
                            <h4 class="card-title">
                                <?= $satr["mijoz"]; ?>
                            </h4>
                            <p class="card-text">
                                Bog'lanish uchun kontaktlar:
                                <?= $satr["tel"]; ?>
                                <br>
                                Manzil: <?= $satr["manzil"]; ?>
                                <br>
                                Buyurtma:<br> <?= $satr["mahsulotlar"]; ?>
                                <br>
                                <strong>Jami: <?= $satr["jami_summa"]; ?> so'm</strong>
                            </p>
                            <form action="edit1.php" method="post">
                                <input type="hidden" name="id_user" value="<?= $satr["id"] ?>">
                                <button type="submit" class="btn btn-primary">
                                    Tahrirlash
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>