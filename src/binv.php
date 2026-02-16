<?php

error_reporting(0);

include_once('./lib/api/data_for_user.php');

if(!isset($_SESSION['Account']))	header('location:entrar.php');

echo 1;

if(empty($_POST['Inv'])) return 1;

$stm = $mysql_connect->prepare("DELETE FROM invitaciones WHERE ID = :id");
$stm->bindParam(':id', $_POST['Inv'], PDO::PARAM_INT);
$stm->execute();