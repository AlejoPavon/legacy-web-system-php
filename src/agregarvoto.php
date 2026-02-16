<?php

error_reporting(0);

include_once('lib/api/data_for_user.php');

if(!isset($_SESSION['Account'])) header('location:entrar.php');

$userid = $_POST['a'];
$value 	= $_POST['v'];

if($user_date_level >= 5)
{
	$userid_query = $mysql_connect->prepare("SELECT * FROM usuarios WHERE ID = :id");
	$userid_query->bindParam(':id', $userid, PDO::PARAM_INT);
	$userid_query->execute();

	$userid_row    = $userid_query->fetch();

	$userid_name   = $userid_row['Username'];
	 
	unset($userid_row);

	$perfil_query = $mysql_connect->prepare("SELECT * FROM perfiles WHERE Nombre = :usuario");
	$perfil_query->bindParam(':usuario', $userid_name, PDO::PARAM_STR);
	$perfil_query->execute();

	$perfil_row = $perfil_query->fetch();

	$perfil_valorall     = $perfil_row['Valor_Total'];
	$perfil_votosall     = $perfil_row['Votos_Totales'];

	unset($perfil_row);

	$califi_query = $mysql_connect->prepare("SELECT * FROM calificaciones WHERE calificado = :calificado AND calificador = :calificador");
	$califi_query->bindParam(':calificado', $userid, PDO::PARAM_INT);
	$califi_query->bindParam(':calificador', $user_date_id, PDO::PARAM_INT);
	$califi_query->execute();

	$califi_row    		= $califi_query->fetch();

	$califi_lastpoint 	= $califi_row['lastpoint'];

	$califi_count    	= $califi_query->rowCount();

	unset($califi_row);

	if($califi_count != 0) 
	{
		$v_points = ($perfil_valorall-$califi_lastpoint)+$value; 
		$v_votos = $perfil_votosall;

		$refresh = $mysql_connect->prepare("UPDATE calificaciones SET lastpoint=:lastpoint WHERE calificado = :calificado AND calificador = :calificador");
		$refresh->bindParam(':lastpoint', $value, PDO::PARAM_INT);
		$refresh->bindParam(':calificado', $userid, PDO::PARAM_INT);
		$refresh->bindParam(':calificador', $user_date_id, PDO::PARAM_INT);

		$refresh->execute();

	}
	else 
	{
		$v_points = $perfil_valorall+$value; 
		$v_votos = $perfil_votosall+1;

		$query2 = $mysql_connect->prepare("INSERT INTO `calificaciones` (calificado,calificador,lastpoint) VALUES (:calificado,:calificador,:lastpoint)");
		$query2->bindParam(':calificado', $userid, PDO::PARAM_INT);
		$query2->bindParam(':calificador', $user_date_id, PDO::PARAM_INT);
		$query2->bindParam(':lastpoint', $value, PDO::PARAM_INT);

		$query2->execute();
	}

	$update_query = $mysql_connect->prepare("UPDATE perfiles SET Valor_Total = :points, Votos_Totales=:votos WHERE Nombre=:user");
	$update_query->bindParam(":points", $v_points, PDO::PARAM_INT);
	$update_query->bindParam(":user", $userid_name, PDO::PARAM_STR);
	$update_query->bindParam(":votos", $v_votos, PDO::PARAM_STR);
	$update_query->execute();

	$upperfil_query = $mysql_connect->prepare("SELECT * FROM perfiles WHERE Nombre = :usuario");
	$upperfil_query->bindParam(':usuario', $userid_name, PDO::PARAM_STR);
	$upperfil_query->execute();

	$upperfil_row = $upperfil_query->fetch();

	$upperfil_votos     = $upperfil_row['Votos_Totales'];

	$updatevoll = (($perfil_valorall-$califi_lastpoint)+$value) / $upperfil_votos;

	$updatepoints = ($perfil_valorall-$califi_lastpoint)+$value;

	if($upperfil_votos == 0 || $upperfil_votos < 0) echo 'Este jugador aún no fue calificado.';
	else if($upperfil_votos == 1) echo 'El jugador tiene '.$updatepoints.' puntos de calificación.';
	else echo 'Promedio de '.round($updatevoll, 2).' puntos en '.$upperfil_votos.' calificaciones.';
}
else echo 2;

?>