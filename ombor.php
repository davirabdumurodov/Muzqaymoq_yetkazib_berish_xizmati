<?php
session_start();
include_once("db.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../kirish.php");
    exit();
}

// Omborga yangi muzqaymoq qo'shish
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['qoshish'])) {
    $nomi = htmlspecialchars($_POST['nomi'], ENT_QUOTES);
    $turi = htmlspecialchars($_POST['turi'], ENT_QUOTES);
    $narxi = (int)$_POST['narxi'];
    $zaxira = (int)$_POST['zaxira'];

    if (!empty($nomi) && $narxi > 0 && $zaxira >= 0 && isset($_FILES['rasm']) && $_FILES['rasm']['error'] == 0) {
        $name = $_FILES['rasm']['name'];
        $tmp = $_FILES['rasm']['tmp_name'];
        $kengaytma = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $newName = 'ice_' . date('YmdHis') . '_' . rand(100, 999) . '.' . $kengaytma;
        $yul = "upload/" . $newName;

        if (move_uploaded_file($tmp, $yul)) {
            $surov = $link->prepare("INSERT INTO ombor (nomi, turi, narxi, zaxira, rasm) VALUES (?, ?, ?, ?, ?)");
            $surov->bind_param("ssiis", $nomi, $turi, $narxi, $zaxira, $newName);
            $surov->execute();
            $surov->close();
            header("Location: ombor.php");
            exit;
        }
    }
}

// Tugagan yoki kamaygan muzqaymoqqa zaxira qo'shish
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['zaxira_qoshish'])) {
    $id = (int)$_POST['ombor_id'];
    $qoshimcha = (int)$_POST['qoshimcha_soni'];
    if ($qoshimcha > 0) {
        $link->query("UPDATE ombor SET zaxira = zaxira + $qoshimcha WHERE id = $id");
    }
    header("Location: ombor.php");
    exit;
}

// Ombordan o'chirish
if (isset($_GET['ochirish'])) {
    $del_id = (int)$_GET['ochirish'];
    $res = $link->query("SELECT rasm FROM ombor WHERE id = $del_id");
    if ($row = $res->fetch_assoc()) {
        $fayl = "upload/" . $row['rasm'];
        if (file_exists($fayl)) unlink($fayl);
    }
    $link->query("DELETE FROM ombor WHERE id = $del_id");
    header("Location: ombor.php");
    exit;
}

$tugaganlar = $link->query("SELECT * FROM ombor WHERE zaxira <= 0 ORDER BY id DESC");
$ombordagilar = $link->query("SELECT * FROM ombor ORDER BY zaxira ASC, id DESC");
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ombor - Muzqaymoq turlari</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>
    <?php include_once("menu.php"); ?>

    <div class="container mt-4 mb-5">
        <!-- Tugagan muzqaymoqlarni tezkor to'ldirish paneli -->
        <?php if ($tugaganlar && $tugaganlar->num_rows > 0): ?>
            <div class="alert alert-danger shadow-sm mb-4">
                <h5 class="fw-bold mb-3">⚠️ Omborda tugagan muzqaymoqlar (<?= $tugaganlar->num_rows ?> ta) — Zaxira qo'shing:</h5>
                <div class="row g-2">
                    <?php while ($t = $tugaganlar->fetch_assoc()): ?>
                        <div class="col-md-4">
                            <form method="POST" class="d-flex align-items-center gap-2 bg-white p-2 rounded border border-danger">
                                <span class="small fw-bold text-dark flex-grow-1"><?= $t['nomi'] ?> (<?= $t['turi'] ?>)</span>
                                <input type="hidden" name="ombor_id" value="<?= $t['id'] ?>">
                                <input type="number" name="qoshimcha_soni" min="1" value="20" class="form-control form-control-sm" style="width: 75px;" required>
                                <button type="submit" name="zaxira_qoshish" class="btn btn-success btn-sm fw-bold">+ Qo'shish</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php endif; ?>

        <h2 class="mb-3">Omborga yangi muzqaymoq qo'shish</h2>
        <form action="ombor.php" method="post" class="row g-3 mb-5 bg-light p-3 rounded border" enctype="multipart/form-data">
            <div class="col-12 col-md-4">
                <label class="form-label">Muzqaymoq nomi (masalan: Plombir)</label>
                <input type="text" name="nomi" class="form-control" required>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label">Turi</label>
                <select name="turi" class="form-select">
                    <option value="Stakancha">Stakancha</option>
                    <option value="Rogik">Rogik</option>
                    <option value="Eskimo">Eskimo</option>
                    <option value="Qadoqlangan (500gr)">Qadoqlangan</option>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label">Narxi (so'mda)</label>
                <input type="number" name="narxi" min="100" class="form-control" required>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label">Zaxira (dona)</label>
                <input type="number" name="zaxira" min="1" class="form-control" required>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label">Rasmi</label>
                <input type="file" name="rasm" class="form-control" accept="image/*" required>
            </div>
            <div class="col-12">
                <button type="submit" name="qoshish" class="btn btn-success">Omborga saqlash</button>
            </div>
        </form>

        <h3>Ombordagi barcha muzqaymoqlar</h3>
        <div class="row g-3 mt-2">
            <?php while ($satr = $ombordagilar->fetch_assoc()): ?>
                <?php $tugagan = ($satr['zaxira'] <= 0); ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 <?= $tugagan ? 'border-danger shadow' : '' ?>">
                        <div class="position-relative">
                            <img src="upload/<?= $satr['rasm']; ?>" class="card-img-top" style="height: 180px; object-fit: cover; <?= $tugagan ? 'filter: grayscale(85%);' : '' ?>" alt="">
                            <?php if ($tugagan): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2 fs-6">TUGAGAN!</span>
                            <?php elseif ($satr['zaxira'] <= 5): ?>
                                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">Kam qoldi!</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $satr['nomi']; ?> <small class="text-muted">(<?= $satr['turi']; ?>)</small></h5>
                            <p class="card-text mb-2">
                                <strong>Narxi:</strong> <?= number_format($satr['narxi'], 0, '', ' '); ?> so'm<br>
                                <strong>Omborda:</strong> 
                                <span class="<?= $tugagan ? 'text-danger fw-bold' : 'text-success fw-bold' ?>">
                                    <?= $satr['zaxira']; ?> dona
                                </span>
                            </p>

                            <!-- Har bir karta ichida zaxira qo'shish -->
                            <form method="POST" class="input-group input-group-sm mb-2 mt-auto">
                                <input type="hidden" name="ombor_id" value="<?= $satr['id']; ?>">
                                <input type="number" name="qoshimcha_soni" min="1" class="form-control" placeholder="Miqdor (+)" required>
                                <button type="submit" name="zaxira_qoshish" class="btn btn-primary fw-bold">+ Qo'shish</button>
                            </form>

                            <a href="ombor.php?ochirish=<?= $satr['id']; ?>" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Ombordan o\'chirilsinmi?')">O'chirish</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>