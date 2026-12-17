<?php
session_start();
include_once("db.php");
$login = htmlspecialchars($_POST['a'], ENT_QUOTES);
$parol = htmlspecialchars($_POST['b'], ENT_QUOTES);

$t_surov = $link->prepare("SELECT * FROM 1_jadval WHERE login = ? AND parol = ?");
$t_surov->bind_param("ss", $login, $parol);
$t_surov->execute();
$result = $t_surov->get_result();
if ($result->num_rows>0) { 
$row = $result->fetch_assoc(); 
$_SESSION['id'] = $row['id']; 
$_SESSION['ism'] = $row['ism']; 
$_SESSION['rasm'] = $row['rasm']; 
$t_surov->close(); 
$link->close(); 
header("Location: admin.php"); 
exit; 
} 
else {    
$t_surov->close(); 
$link->close(); 
echo "login yoki parol xato"; 
include_once("index.php"); 
} 