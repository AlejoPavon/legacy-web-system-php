<?php

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

if(empty($_POST['sk'])) return 1;

echo $_POST['sk'];

$stm = $mysql_connect->prepare("UPDATE usuarios SET avatarenuso = :avatar, avatarusando = 1 WHERE Username = :user");
$stm->bindParam(':avatar', $_POST['sk'], PDO::PARAM_INT);
$stm->bindParam(':user', $_SESSION['Account'], PDO::PARAM_INT);
$stm->execute();

unset($stm);

?>