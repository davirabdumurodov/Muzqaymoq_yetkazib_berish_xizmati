<?php
session_start();
include_once("db.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../kirish.php");
    exit();
}
$link->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_admin = (int)$_SESSION['id'];
    $mijoz    = trim($_POST['mijoz']);
    $sana     = trim($_POST['sana']);
    $manzil   = trim($_POST['manzil']);
    $tel      = trim($_POST['tel']);

    $mahsulot_ids = $_POST['mahsulot_id'] ?? [];
    $sonlar       = $_POST['soni'] ?? [];

    $matn_qismlar = [];
    $jami_summa = 0;

    for ($i = 0; $i < count($mahsulot_ids); $i++) {
        $m_id = (int)$mahsulot_ids[$i];
        $soni = (int)$sonlar[$i];

        if ($m_id > 0 && $soni > 0) {
            $q = $link->query("SELECT * FROM ombor WHERE id = $m_id");
            if ($row = $q->fetch_assoc()) {
                if ($row['zaxira'] >= $soni) {
                    $jami_summa += ($row['narxi'] * $soni);
                    $matn_qismlar[] = "{$row['nomi']} ({$row['turi']}) x {$soni} ta";
                    $link->query("UPDATE ombor SET zaxira = zaxira - $soni WHERE id = $m_id");
                }
            }
        }
    }

    if (count($matn_qismlar) > 0) {
        $mahsulotlar_matni = implode(", ", $matn_qismlar);
        $maxfiy_kod = (string)rand(1000, 9999);

        $stmt = $link->prepare("INSERT INTO muzqaymoq (id_admin, mijoz, mahsulotlar, sana, manzil, jami_summa, tel, holat, oqilgan, maxfiy_kod) VALUES (?, ?, ?, ?, ?, ?, ?, 'Qabul qilingan', 1, ?)");
        $stmt->bind_param("issssiss", $id_admin, $mijoz, $mahsulotlar_matni, $sana, $manzil, $jami_summa, $tel, $maxfiy_kod);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: print.php");
exit();