<?php
session_start();
include_once "db.php";

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}
$link->set_charset("utf8mb4");

if (isset($_POST['add_member'])) {
    $ism = $link->real_escape_string($_POST['ism']);
    $lav = $link->real_escape_string($_POST['lavozim']);
    $rasm = "";
    if (!empty($_FILES['rasm']['name'])) {
        $rasm = time() . "_" . basename($_FILES['rasm']['name']);
        if (!is_dir("upload")) mkdir("upload", 0777, true);
        move_uploaded_file($_FILES['rasm']['tmp_name'], "upload/" . $rasm);
    }
    $link->query("INSERT INTO members (ism, lavozim, rasm) VALUES ('$ism', '$lav', '$rasm')");
    header("Location: qoshimcha.php");
    exit();
}

// Kuryer qo'shish (Login bilan)
if (isset($_POST['add_kuryer'])) {
    $k_ism   = $link->real_escape_string(trim($_POST['k_ism']));
    $k_tel   = $link->real_escape_string(trim($_POST['k_tel']));
    $k_login = $link->real_escape_string(trim($_POST['k_login']));
    $k_parol = $link->real_escape_string(trim($_POST['k_parol']));
    if ($k_ism != "" && $k_login != "") {
        $link->query("INSERT INTO kuryerlar (ism, login, tel, parol) VALUES ('$k_ism', '$k_login', '$k_tel', '$k_parol')");
    }
    header("Location: qoshimcha.php");
    exit();
}

if (isset($_POST['add_yutuq'])) {
    $maz = $link->real_escape_string($_POST['mazmuni']);
    $link->query("INSERT INTO yutuqlar (mazmuni) VALUES ('$maz')");
    header("Location: qoshimcha.php");
    exit();
}

if (isset($_GET['tasdiq_fikr'])) {
    $f_id = (int)$_GET['tasdiq_fikr'];
    $link->query("UPDATE fikrlar SET tasdiq = 1 WHERE id = $f_id");
    header("Location: qoshimcha.php");
    exit();
}
if (isset($_GET['hammasini_tasdiqla'])) {
    $link->query("UPDATE fikrlar SET tasdiq = 1 WHERE tasdiq = 0");
    header("Location: qoshimcha.php");
    exit();
}

if (isset($_GET['del_member'])) { $link->query("DELETE FROM members WHERE id=" . (int)$_GET['del_member']); header("Location: qoshimcha.php"); exit(); }
if (isset($_GET['del_kuryer'])) { $link->query("DELETE FROM kuryerlar WHERE id=" . (int)$_GET['del_kuryer']); header("Location: qoshimcha.php"); exit(); }
if (isset($_GET['del_yutuq']))  { $link->query("DELETE FROM yutuqlar WHERE id=" . (int)$_GET['del_yutuq']); header("Location: qoshimcha.php"); exit(); }
if (isset($_GET['del_fikr']))   { $link->query("DELETE FROM fikrlar WHERE id=" . (int)$_GET['del_fikr']); header("Location: qoshimcha.php"); exit(); }

include_once "menu.php";
?>

<div class="container my-4">
    <h3 class="mb-4">Jamoa, Kuryerlar, Yutuqlar va Izohlar</h3>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm h-100">
                <h5>🛵 Kuryer qo'shish</h5>
                <form method="POST">
                    <input type="text" name="k_ism" class="form-control mb-2" placeholder="Kuryer ismi (Masalan: Jasur)" required>
                    <input type="text" name="k_tel" class="form-control mb-2" placeholder="Telefon (+998 90 123 45 67)" required>
                    <input type="text" name="k_login" class="form-control mb-2" placeholder="Login (Masalan: jasur)" required>
                    <input type="text" name="k_parol" class="form-control mb-2" placeholder="Parol (Masalan: 1234)" required>
                    <button name="add_kuryer" class="btn btn-warning w-100 fw-bold">Kuryer qo'shish</button>
                </form>
                <hr>
                <?php $k = $link->query("SELECT * FROM kuryerlar ORDER BY id DESC"); while($r = $k->fetch_assoc()): ?>
                    <div class="d-flex justify-content-between border-bottom py-1 small">
                        <span><b><?= htmlspecialchars($r['ism']) ?></b> [<?= htmlspecialchars($r['login'] ?? '') ?>] (<?= htmlspecialchars($r['tel']) ?>)</span>
                        <a href="?del_kuryer=<?= $r['id'] ?>" class="text-danger">O'chirish</a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm h-100">
                <h5>👨‍🍳 Jamoa a'zosi qo'shish</h5>
                <form method="POST" enctype="multipart/form-data">
                    <input type="text" name="ism" class="form-control mb-2" placeholder="Ism familiya" required>
                    <input type="text" name="lavozim" class="form-control mb-2" placeholder="Lavozimi" required>
                    <input type="file" name="rasm" class="form-control mb-2" required>
                    <button name="add_member" class="btn btn-primary w-100">Qo'shish</button>
                </form>
                <hr>
                <?php $m = $link->query("SELECT * FROM members ORDER BY id DESC"); while($r = $m->fetch_assoc()): ?>
                    <div class="d-flex justify-content-between border-bottom py-1 small">
                        <span><?= htmlspecialchars($r['ism']) ?> (<?= htmlspecialchars($r['lavozim']) ?>)</span>
                        <a href="?del_member=<?= $r['id'] ?>" class="text-danger">O'chirish</a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm h-100">
                <h5>🏆 Yutuq qo'shish</h5>
                <form method="POST">
                    <input type="text" name="mazmuni" class="form-control mb-2" placeholder="Yutuq mazmuni..." required>
                    <button name="add_yutuq" class="btn btn-success w-100">Qo'shish</button>
                </form>
                <hr>
                <?php $y = $link->query("SELECT * FROM yutuqlar ORDER BY id DESC"); while($r = $y->fetch_assoc()): ?>
                    <div class="d-flex justify-content-between border-bottom py-1 small">
                        <span><?= htmlspecialchars($r['mazmuni']) ?></span>
                        <a href="?del_yutuq=<?= $r['id'] ?>" class="text-danger">O'chirish</a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="col-12">
            <div class="card p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">💬 Mijozlar izohlari</h5>
                    <a href="?hammasini_tasdiqla=1" class="btn btn-sm btn-outline-success">Barchasini tasdiqlash ✓</a>
                </div>
                <?php $f = $link->query("SELECT * FROM fikrlar ORDER BY tasdiq ASC, id DESC"); while($r = $f->fetch_assoc()): ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <?php if (($r['tasdiq'] ?? 0) == 0): ?>
                                <span class="badge bg-warning text-dark me-2">Yangi</span>
                            <?php else: ?>
                                <span class="badge bg-success me-2">Tasdiqlangan</span>
                            <?php endif; ?>
                            <b><?= htmlspecialchars($r['ism']) ?></b> <small class="text-muted">(<?= htmlspecialchars($r['soha']) ?>)</small>:
                            <span><?= htmlspecialchars($r['fikr']) ?></span>
                        </div>
                        <div class="d-flex gap-2">
                            <?php if (($r['tasdiq'] ?? 0) == 0): ?>
                                <a href="?tasdiq_fikr=<?= $r['id'] ?>" class="btn btn-sm btn-success">Tasdiqlash</a>
                            <?php endif; ?>
                            <a href="?del_fikr=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('O\'chirilsinmi?')">O'chirish</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>