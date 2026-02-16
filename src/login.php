<?php

include_once './lib/api/data_for_user.php'; 
error_reporting(1);

$user_name 		= $_POST['usuario'];
$user_pass	 	= $_POST['contra'];
$user_check	 	= $_POST['codigo'];
$user_reco		= $_POST['recordarme'];


if(DetectCaptcha($user_check) == false)
{
	echo "<script>window.location='entrar.php?e=4';</script>";
	return 1;
}

if($user_name)
{
	if($user_pass)
	{
		try
		{
			$stmt = $mysql_connect->prepare("SELECT * FROM usuarios WHERE Username = :username");
			$stmt->bindParam(':username', $user_name, PDO::PARAM_STR);
			$stmt->execute();
			$num_rows = $stmt->rowCount();
			
			if($num_rows == 1)
			{
				while($datos = $stmt->fetch())
				{
					$db_id = $datos['ID'];
					$db_name = $datos['Username'];
					$db_mail = $datos['Email'];
					$db_pass  = $datos['Password'];
				}
				if((strcasecmp($user_name, $db_name) == 0) && $user_pass == $db_pass)
				{
					$_SESSION['Account'] = $db_name;
					echo "<script>window.location='cuenta.php';</script>";

					if(isset($user_reco))
					{
						$data = $stmt->fetch(PDO::FETCH_OBJ);
						setcookie('C', md5($db_name), time()*2);
						setcookie('E', md5($db_mail), time()*2);
						setcookie('An', md5($db_id), time()*2);
						setcookie('N', $db_id, time()*2);
						setcookie('codtem', md5(session_id()), time()*2);
						$stmt = $mysql_connect->prepare("INSERT INTO log_ingresos_web (CoN, CoC, CoE, CoAn, codtem) VALUES (:CoN,:CoC,:CoE,:CoAn,:codtem)");
						$stmt->bindParam(':CoN', $db_id, PDO::PARAM_STR);
						$stmt->bindParam(':CoC', md5($db_name), PDO::PARAM_STR);
						$stmt->bindParam(':CoE', md5($db_mail), PDO::PARAM_STR);
						$stmt->bindParam(':CoAn', md5($db_id), PDO::PARAM_STR);
						$stmt->bindParam(':codtem', md5(session_id()), PDO::PARAM_STR);
						$stmt->execute();
					}
				}
				else echo "<script>window.location='entrar.php?e=3';</script>";
			}
			else echo "<script>window.location='entrar.php?e=3';</script>";
		}
		catch(PDOException $e) 
		{
			echo 'Error: ' . $e->getMessage();
		}
	}
	else echo "<script>window.location='entrar.php?e=2';</script>";
}
else echo "<script>window.location='entrar.php?e=1';</script>";

exit();
?>