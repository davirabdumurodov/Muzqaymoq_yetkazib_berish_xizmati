<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <title>O'chirish sahifasi</title>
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
            $surov = $link->query("SELECT * FROM muzqaymoq WHERE id_admin = {$_SESSION['id']} AND mahsulotlar LIKE '%$b%' AND mijoz LIKE '%$c%' ");
        } else $surov = $link->query("SELECT * FROM muzqaymoq WHERE id_admin = {$_SESSION['id']} AND id_admin = $a AND mahsulotlar LIKE '%$b%' AND mijoz LIKE '%$c%' ");
    } else {
        if ($a == '') {
            $surov = $link->query("SELECT * FROM muzqaymoq WHERE mahsulotlar LIKE '%$b%' AND mijoz LIKE '%$c%' ");
        } else $surov = $link->query("SELECT * FROM muzqaymoq WHERE id_admin = $a AND mahsulotlar LIKE '%$b%' AND mijoz LIKE '%$c%' ");
    }

    $adminlar1 = $link->query("SELECT * FROM 1_jadval ");
    ?>

    <div class="container">
        <h1>O'chirish sahifasi</h1>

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
                <label for="b" class="form-label">Muzqaymoq nomi</label>
                <input type="text" name="b" id="b" class="form-control">
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label for="c" class="form-label">Mijoz ismi</label>
                <input type="text" name="c" id="c" class="form-control">
            </div>
            <div class="col-12 col-md-6 col-lg-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    Ok
                </button>
            </div>
        </form>

        <form action="delete1.php" method="post">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>O'chirish uchun tanlang</th>
                        <th>Mijoz va Manzil</th>
                        <th>Buyurtma mahsulotlari</th>
                        <th>Jami summa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($satr = $surov->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="a[]" value="<?= $satr["id"] ?>">
                            </td>
                            <td>
                                <strong><?= $satr["mijoz"]; ?></strong><br>
                                <?= $satr["tel"]; ?> | <?= $satr["manzil"]; ?>
                            </td>
                            <td>
                                <?= $satr["mahsulotlar"]; ?>
                            </td>
                            <td>
                                <?= $satr["jami_summa"]; ?> so'm
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-danger">O'chirish</button>
        </form>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>