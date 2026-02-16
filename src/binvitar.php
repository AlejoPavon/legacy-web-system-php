<?php

error_reporting(0);

include_once('./lib/api/data_for_user.php');

if(!isset($_SESSION['Account']))	header('location:entrar.php');

$stm = $mysql_connect->prepare("SELECT * FROM usuarios WHERE Username = :name");
$stm->bindParam(':name', $_POST['Jugador'], PDO::PARAM_STR);
$stm->execute();

$faccion = $mysql_connect->prepare("SELECT * FROM facciones WHERE id = :id");
$faccion->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
$faccion->execute();

$faccion_row = $faccion->fetch();

if($stm->rowCount() == 0)
{
	echo 4;
	return 1;
}

$row = $stm->fetch();

if($row['Faccion'] == 0)
{
	unset($row);
	unset($stm);

	$stm = $mysql_connect->prepare("SELECT * FROM invitaciones WHERE Invitador = :invitador AND Invitado = :invitado AND BandaID = :bandaid");
	$stm->bindParam(':invitador', $_SESSION['Account'], PDO::PARAM_STR);
	$stm->bindParam(':invitado', $_POST['Jugador'], PDO::PARAM_STR);
	$stm->bindParam(':bandaid', $user_date_clan, PDO::PARAM_INT);
	$stm->execute();

	if($stm->rowCount() == 0)
	{

		$stm = $mysql_connect->prepare("INSERT INTO invitaciones (Activo, Invitador, Invitado, BandaID, Fecha, TipoBanda) VALUES ('1', :invitador, :invitado, :bandaid, :date, :tipobanda)");
		$stm->bindParam(':invitador', $_SESSION['Account'], PDO::PARAM_STR);
		$stm->bindParam(':invitado', $_POST['Jugador'], PDO::PARAM_STR);
		$stm->bindParam(':bandaid', $user_date_clan, PDO::PARAM_INT);
		$stm->bindParam(':date', date('Y/m/d h:i:s'), PDO::PARAM_STR);
		$stm->bindParam(':tipobanda', $faccion_row['tipobanda'], PDO::PARAM_STR);
		$stm->execute();

		echo 1;

		unset($stm);

		unset($faccion);
		unset($faccion_row);

		return 1;
	}
	else
	{
		echo 1;
		return 1;
	}
}
else echo 5;