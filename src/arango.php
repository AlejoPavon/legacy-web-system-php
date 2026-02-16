<?php

error_reporting(1);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

$get_rango = $mysql_connect->prepare("SELECT * FROM facciones WHERE id = :faccion");
$get_rango->bindParam(':faccion', $user_date_clan, PDO::PARAM_INT);
$get_rango->execute();

$row = $get_rango->fetch();

$count = 0;

function CheckName($cadena)
{ 
    $permitidos = "abcdefghijklmnopqrstuvwxyzñABCDEFGHIJKLMNOPQRSTUVWXYZÑ "; 
    for ($i=0; $i<strlen($cadena); $i++)
	{
		if(strpos($permitidos, substr($cadena,$i,1))===false)
		{
			return false; 
		}
    }
    return true; 
}

if(empty($_POST['NOMBRE'])) 
{
	echo 5;
	return 1;
}

if(CheckName($_POST['NOMBRE']) == false)
{
	echo 5;
	return 1;
}

if($user_date_clan_rango != 8)
{
	echo 4;
	return 1;
}

for($i=1; $i <= 8; $i++) 
{
	if($row['Rango'.$i] == $_POST['NOMBRE'])
	{
		echo 3;
		return 1;
	}
	if($row['RangoCreado'.$i] != 0) $count++;
}

if($count >= 8) 
{
	echo 2;
	return 1;
}
else
{

	$stm = $mysql_connect->prepare("INSERT INTO action_queue (type) VALUES ('5')");
	$stm->execute();

	if($row['Rango2'] == 'Nuevo rango') $rango = $mysql_connect->prepare("UPDATE facciones SET Rango2 = :rango, RangoCreado2 = 1 WHERE id = :id");
	else if($row['Rango3'] == 'Nuevo rango') $rango = $mysql_connect->prepare("UPDATE facciones SET Rango3 = :rango, RangoCreado3 = 1 WHERE id = :id");
	else if($row['Rango4'] == 'Nuevo rango') $rango = $mysql_connect->prepare("UPDATE facciones SET Rango4 = :rango, RangoCreado4 = 1 WHERE id = :id");
	else if($row['Rango5'] == 'Nuevo rango') $rango = $mysql_connect->prepare("UPDATE facciones SET Rango5 = :rango, RangoCreado5 = 1 WHERE id = :id");
	else if($row['Rango6'] == 'Nuevo rango') $rango = $mysql_connect->prepare("UPDATE facciones SET Rango6 = :rango, RangoCreado6 = 1 WHERE id = :id");
	else if($row['Rango7'] == 'Nuevo rango') $rango = $mysql_connect->prepare("UPDATE facciones SET Rango7 = :rango, RangoCreado7 = 1 WHERE id = :id");

	$rango->bindParam(':rango', $_POST['NOMBRE'], PDO::PARAM_INT);
	$rango->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
	$rango->execute();

	echo 1;
}