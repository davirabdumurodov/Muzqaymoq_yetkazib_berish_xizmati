<?php
session_start();
include_once("db.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../kirish.php");
    exit();
}
$link->set_charset("utf8mb4");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // O'chirishdan oldin buyurtma ma'lumotlarini olamiz
    $q = $link->query("SELECT mahsulotlar, holat FROM muzqaymoq WHERE id = $id LIMIT 1");
    if ($q && $q->num_rows > 0) {
        $row = $q->fetch_assoc();
        
        // Agar buyurtma hali topshirilmagan bo'lsa, mahsulotlarni omborga qaytaramiz
        if (($row['holat'] ?? '') !== 'Topshirilgan') {
            $matn = strip_tags($row['mahsulotlar']);
            preg_match_all('/([^,(]+)\([^)]+\)\s*x\s*(\d+)\s*ta/u', $matn, $matches, PREG_SET_ORDER);
            foreach ($matches as $m) {
                $nomi = $link->real_escape_string(trim($m[1]));
                $soni = (int)$m[2];
                if ($soni > 0 && $nomi !== '') {
                    $link->query("UPDATE ombor SET zaxira = zaxira + $soni WHERE nomi = '$nomi'");
                }
            }
        }
    }

    $link->query("DELETE FROM muzqaymoq WHERE id = $id");
}

header("Location: delete.php");
exit();