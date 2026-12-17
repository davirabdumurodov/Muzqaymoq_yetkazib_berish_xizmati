<?php
session_start();
include_once("ktl.php");
$t = 0;
$id_user = $_POST["id_raqam"];
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["a"]) && !empty($_POST["e"])) {
  $a = filter_input(INPUT_POST, "a", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  $a = kirillToLotin($a);
  $b = nl2br(htmlspecialchars($_POST['b'], ENT_QUOTES));
  $d = htmlspecialchars($_POST['d'], ENT_QUOTES);
  if (!preg_match('/^[0-9]{4}\-[0-9]{2}\-[0-9]{2}$/', $d)) {
    echo "Sana darchasiga xato ma'lumot kiritilgan";
    include_once("edit1.php");
  } else {
    $e = htmlspecialchars($_POST['e'], ENT_QUOTES);
    if (strlen($e) < 3) {
      echo "Manzil darchasiga xato ma'lumot kiritilgan";
      include_once("edit1.php");
    } else {
      $f = (int)$_POST['f'];
      if ($f <= 0) {
        echo "Jami summa darchasiga xato ma'lumot kiritilgan";
        include_once("edit1.php");
      } else {
        $g = htmlspecialchars($_POST['g'], ENT_QUOTES);
        if (!preg_match('/^\+998[0-9]{9}$/', $g)) {
          echo "Telefon raqami darchasiga xato ma'lumot kiritilgan";
          include_once("edit.php");
        } else {
          $t = 1;
        }
      }
    }
  }
} else {
  echo "Forma metodi post emas yoki majburiy maydonlar to'ldirilmagan!";
  include_once("edit.php");
}

// Ma'lumotlarni tahrirlash
if ($t == 1) {
  include_once("db.php");
  $t_surov = $link->prepare("UPDATE muzqaymoq SET mijoz = ?, mahsulotlar = ?, sana = ?, manzil = ?, jami_summa = ?, tel = ?, id_admin = ? WHERE id = ?");
  $t_surov->bind_param("ssssisii", $a, $b, $d, $e, $f, $g, $_SESSION['id'], $id_user);
  if ($t_surov->execute()) {
    $t_surov->close();
    $link->close();
    header("Refresh: 3; URL=edit.php");
    echo "<h3 style='color: green;'>Ma'lumotlar muvaffaqiyatli tahrirlandi!</h3>";
    exit;
  }
}
?>