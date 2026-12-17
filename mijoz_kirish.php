<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once "admin/db.php";
$link->set_charset("utf8mb4");

if (isset($_SESSION['mijoz_id'])) {
    header("Location: mijoz_kabinet.php");
    exit();
}

$xato = "";

// 1. Login va parol bilan kirish
if (isset($_POST['mijoz_login'])) {
    $login = trim($_POST['login']);
    $parol = trim($_POST['parol']);

    $stmt = $link->prepare("SELECT * FROM mijozlar WHERE login = ? LIMIT 1");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $row = $res->fetch_assoc()) {
        if (password_verify($parol, $row['parol']) || $parol === $row['parol']) {
            $_SESSION['mijoz_id']     = $row['id'];
            $_SESSION['mijoz_ism']    = $row['ism'];
            $_SESSION['mijoz_login']  = $row['login'];
            $_SESSION['mijoz_tel']    = $row['tel'];
            $_SESSION['mijoz_manzil'] = $row['manzil'];
            header("Location: mijoz_kabinet.php");
            exit();
        } else {
            $xato = "Parol noto'g'ri!";
        }
    } else {
        $xato = "Bunday login topilmadi!";
    }
    $stmt->close();
}

// 2. Yangi ro'yxatdan o'tish
if (isset($_POST['mijoz_reg'])) {
    $ism    = trim($_POST['ism']);
    $login  = trim($_POST['login']);
    $tel    = trim($_POST['tel']);
    $manzil = trim($_POST['manzil']);
    $parol  = trim($_POST['parol']);

    if ($ism !== '' && $login !== '' && $tel !== '' && $manzil !== '' && strlen($parol) >= 4) {
        $tek = $link->prepare("SELECT id FROM mijozlar WHERE login = ? LIMIT 1");
        $tek->bind_param("s", $login);
        $tek->execute();
        if ($tek->get_result()->num_rows > 0) {
            $xato = "Bu login band! Boshqa login tanlang (masalan: {$login}123).";
        } else {
            $hash = password_hash($parol, PASSWORD_DEFAULT);
            $ins = $link->prepare("INSERT INTO mijozlar (ism, login, tel, manzil, parol) VALUES (?, ?, ?, ?, ?)");
            $ins->bind_param("sssss", $ism, $login, $tel, $manzil, $hash);
            $ins->execute();
            $_SESSION['mijoz_id']     = $ins->insert_id;
            $_SESSION['mijoz_ism']    = $ism;
            $_SESSION['mijoz_login']  = $login;
            $_SESSION['mijoz_tel']    = $tel;
            $_SESSION['mijoz_manzil'] = $manzil;
            $ins->close();
            header("Location: mijoz_kabinet.php");
            exit();
        }
        $tek->close();
    } else {
        $xato = "Barcha maydonlarni to'ldiring (parol kamida 4 ta belgi)!";
    }
}

include_once "header.php";
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 18px;">
                <h3 class="text-center fw-bold mb-1">👤 Mijozlar Shaxsiy Kabineti</h3>
                <p class="text-center text-muted small mb-4">Login va parol orqali kiring yoki ro'yxatdan o'ting</p>

                <?php if ($xato): ?>
                    <div class="alert alert-danger small text-center"><?= $xato ?></div>
                <?php endif; ?>

                <ul class="nav nav-pills nav-justified mb-4" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active fw-bold" data-bs-toggle="pill" data-bs-target="#tabKirish" type="button">Kirish</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#tabRoyxat" type="button">Ro'yxatdan o'tish</button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Kirish -->
                    <div class="tab-pane fade show active" id="tabKirish">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Login</label>
                                <input type="text" name="login" class="form-control" placeholder="Loginingizni kiriting" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Parol</label>
                                <input type="password" name="parol" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" name="mijoz_login" class="btn btn-pink w-100 fw-bold">Kabinetga kirish</button>
                        </form>
                    </div>

                    <!-- Ro'yxatdan o'tish -->
                    <div class="tab-pane fade" id="tabRoyxat">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Ismingiz yoki Do'kon nomi *</label>
                                <input type="text" name="ism" class="form-control" placeholder="Masalan: Jasur yoki Baraka Market" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Login o'ylab toping *</label>
                                <input type="text" name="login" class="form-control" placeholder="Masalan: jasur_99 yoki baraka" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Telefon raqamingiz *</label>
                                <input type="tel" name="tel" class="form-control" placeholder="+998 90 123 45 67" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Doimiy yetkazib berish manzili *</label>
                                <input type="text" name="manzil" class="form-control" placeholder="Shahar, ko'cha, do'kon/uy manzili..." required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Parol o'ylab toping *</label>
                                <input type="password" name="parol" class="form-control" placeholder="Kamida 4 ta belgi" required>
                            </div>
                            <button type="submit" name="mijoz_reg" class="btn btn-dark w-100 fw-bold">Ro'yxatdan o'tish</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>