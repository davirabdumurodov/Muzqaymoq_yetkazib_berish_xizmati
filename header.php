<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once "admin/db.php";
$link->set_charset("utf8mb4");
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iCREAM — Muzqaymoq Yetkazib Berish</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-info" href="index.php"><span class="text-warning">i</span>CREAM</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php">Bosh sahifa</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#katalog">Muzqaymoqlar</a></li>
                    <li class="nav-item"><a class="nav-link" href="jamoa.php">Jamoamiz</a></li>
                    <li class="nav-item"><a class="nav-link" href="haqimizda.php">Biz haqimizda</a></li>
                    <li class="nav-item"><a class="nav-link" href="fikrlar.php">Mijozlar fikri</a></li>
                    <li class="nav-item"><a class="nav-link" href="holat.php">Buyurtmani tekshirish</a></li>
                </ul>
                <div class="d-flex gap-2 align-items-center">
                    <a href="buyurtma.php" class="btn btn-pink px-3">Hoziroq buyurtma</a>
                    <?php if (isset($_SESSION['mijoz_id'])): ?>
                        <a href="mijoz_kabinet.php" class="btn btn-info text-dark fw-bold px-3">👤 <?= htmlspecialchars($_SESSION['mijoz_ism']) ?></a>
                    <?php else: ?>
                        <a href="mijoz_kirish.php" class="btn btn-outline-light px-3">👤 Kabinet</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>