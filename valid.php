<?php
session_start();
include_once("ktl.php");
include_once("db.php");
$t = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['b']) && !empty($_POST['d']) && !empty($_POST['e']) && !empty($_POST['g'])) {
  $b = filter_input(INPUT_POST, "b", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  $b = kirillToLotin($b);
  $d = htmlspecialchars($_POST['d'], ENT_QUOTES);
  if (!preg_match('/^[0-9]{4}\-[0-9]{2}\-[0-9]{2}$/', $d)) {
    echo "Yetkazib berish sanasi darchasiga xato ma'lumot kiritilgan";
    include_once("add.php");
  } else {
    $e = htmlspecialchars($_POST['e'], ENT_QUOTES);
    if (strlen($e) < 3) {
      echo "Manzil darchasiga xato ma'lumot kiritilgan";
      include_once("add.php");
    } else {
      $g = htmlspecialchars($_POST['g'], ENT_QUOTES);
      if (!preg_match('/^\+998[0-9]{9}$/', $g)) {
        echo "Telefon raqami darchasiga xato ma'lumot kiritilgan";
        include_once("add.php");
      } else {
        $t = 1;
      }
    }
  }
} else {
  echo "Forma metodi post emas yoki majburiy maydonlar to'ldirilmagan!";
  include_once("add.php");
}

// Tanlangan muzqaymoqlarni hisoblash qismi
if ($t == 1) {
  $tanlanganlar = [];
  $jami_summa = 0;

  if (!empty($_POST['soni']) && is_array($_POST['soni'])) {
    foreach ($_POST['soni'] as $ombor_id => $miqdor) {
      $ombor_id = (int)$ombor_id;
      $miqdor = (int)$miqdor;

      if ($miqdor > 0) {
        $res = $link->query("SELECT * FROM ombor WHERE id = $ombor_id");
        if ($row = $res->fetch_assoc()) {
          if ($miqdor <= $row['zaxira']) {
            $summa = $miqdor * $row['narxi'];
            $jami_summa += $summa;
            $tanlanganlar[] = $row['nomi'] . " (" . $row['turi'] . ") - " . $miqdor . " dona";
            
            $yangi_zaxira = $row['zaxira'] - $miqdor;
            $link->query("UPDATE ombor SET zaxira = $yangi_zaxira WHERE id = $ombor_id");
          }
        }
      }
    }
  }

  if (empty($tanlanganlar)) {
    echo "Hech bo'lmasa bitta muzqaymoq turini tanlang!";
    include_once("add.php");
  } else {
    $mahsulotlar = implode("<br>", $tanlanganlar);
    $t = 2;
  }
}

// Ma'lumotlarni MB ga saqlash
if ($t == 2) {
  $t_surov = $link->prepare("INSERT INTO muzqaymoq (id_admin, mijoz, tel, manzil, sana, mahsulotlar, jami_summa) VALUES (?, ?, ?, ?, ?, ?, ?)");
  $t_surov->bind_param("isssssi", $_SESSION['id'], $b, $g, $e, $d, $mahsulotlar, $jami_summa);
  if ($t_surov->execute()) {
    $t_surov->close();
    $link->close();
    header("Refresh: 1; URL=add.php");
    echo "<h3 style='color: green;'>Buyurtma muvaffaqiyatli qo'shildi!</h3>";
    exit;
  } else {
    echo "So'rovni amalga oshirishda xatolik yuz berdi: " . $t_surov->error;
    $t_surov->close();
    $link->close();
    include_once("add.php");
  }
}
?>