<?php

error_reporting(1);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

if(empty($_GET['d'])) return 1;

$_ = "-";
$getid = explode($_, $_GET['d']);

$stm = $mysql_connect->prepare("UPDATE usuarios SET Rango = :rango WHERE ID = :id");
$stm->bindParam(':rango', $getid[1], PDO::PARAM_INT);
$stm->bindParam(':id', $getid[0], PDO::PARAM_INT);
$stm->execute();

unset($stm);

$stm = $mysql_connect->prepare("SELECT * FROM usuarios WHERE ID = :id");
$stm->bindParam(':id', $getid[0], PDO::PARAM_INT);
$stm->execute();

$stm_fetch = $stm->fetch(PDO::FETCH_ASSOC);

if($stm_fetch['Online'] == 1)
{
	unset($stm);

	$stm = $mysql_connect->prepare("INSERT INTO action_queue (faccj, user_ses,jugname, queue_params, type) VALUES (:facc,:user_exp,:name, :rango , '2')");
	$stm->bindParam(':facc', $user_date_clan, PDO::PARAM_INT);
	$stm->bindParam(':user_exp', $user_date_name, PDO::PARAM_STR);
	$stm->bindParam(':name', $stm_fetch['Username'], PDO::PARAM_STR);
	$stm->bindParam(':rango', $getid[1], PDO::PARAM_INT);
	$stm->execute();
}

header('location:tubanda.php');

unset($stm);
