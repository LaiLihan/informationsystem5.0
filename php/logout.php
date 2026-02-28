<?php
session_start();

unset($_SESSION['account']);//清除
session_destroy();//清除所有session

header("Location:../login.php");
exit();
?>