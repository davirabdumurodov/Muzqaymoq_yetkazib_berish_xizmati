<?php
session_start();
include_once "admin/db.php";
$link->set_charset("utf8mb4");

$xato = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = trim($_POST['login']);
    $parol = trim($_POST['parol']);

    // 1. Avval ADMIN jadvalidan (1_jadval) tekshiramiz
    $stmt_admin = $link->prepare("SELECT * FROM 1_jadval WHERE login = ? AND parol = ? LIMIT 1");
    $stmt_admin->bind_param("ss", $login, $parol);
    $stmt_admin->execute();
    $res_admin = $stmt_admin->get_result();

    if ($res_admin && $res_admin->num_rows > 0) {
        session_unset();
        $admin = $res_admin->fetch_assoc();
        $_SESSION['id']   = $admin['id'];
        $_SESSION['ism']  = $admin['ism'];
        $_SESSION['rasm'] = $admin['rasm'];
        $stmt_admin->close();
        header("Location: admin/admin.php");
        exit();
    }
    $stmt_admin->close();

    // 2. Agar admin bo'lmasa, KURYERLAR jadvalidan tekshiramiz
    $stmt_kur = $link->prepare("SELECT * FROM kuryerlar WHERE login = ? AND parol = ? LIMIT 1");
    $stmt_kur->bind_param("ss", $login, $parol);
    $stmt_kur->execute();
    $res_kur = $stmt_kur->get_result();

    if ($res_kur && $res_kur->num_rows > 0) {
        session_unset();
        $k = $res_kur->fetch_assoc();
        $_SESSION['kuryer_id']   = $k['id'];
        $_SESSION['kuryer_ism']  = $k['ism'];
        $_SESSION['kuryer_tel']  = $k['tel'];
        $_SESSION['kuryer_full'] = $k['ism'] . " (" . $k['tel'] . ")";
        $stmt_kur->close();
        header("Location: kuryer.php");
        exit();
    }
    $stmt_kur->close();

    $xato = "Login yoki parol noto'g'ri!";
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tizimga kirish — iCREAM</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="card border-0 shadow p-4" style="max-width: 420px; width: 100%; border-radius: 18px;">
            <div class="text-center mb-4">
                <h3 class="fw-bold"><span class="text-warning">i</span><span class="text-info">CREAM</span></h3>
                <p class="text-muted small mb-0">Admin va Kuryerlar uchun tizimga kirish</p>
            </div>

            <?php if ($xato): ?>
                <div class="alert alert-danger py-2 small text-center"><?= $xato ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Login</label>
                    <input type="text" name="login" class="form-control form-control-lg" placeholder="Loginingizni kiriting" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">Parol</label>
                    <input type="password" name="parol" class="form-control form-control-lg" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-pink btn-lg w-100">Tizimga kirish</button>
            </form>

            <div class="text-center mt-4">
                <a href="index.php" class="text-muted small text-decoration-none">← Asosiy saytga qaytish</a>
            </div>
        </div>
    </div>
</body>
</html>