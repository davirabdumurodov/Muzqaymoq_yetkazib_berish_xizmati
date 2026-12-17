<?php
#error_reporting(0);
$link = new mysqli('mysql-8.4', 'root', '', 'davir.baza');
if ($link->connect_errno) { 
 echo "MB ga bog'lanib bo'lmadi. Sababi: ".$link->connect_error; 
 exit;
}
?>