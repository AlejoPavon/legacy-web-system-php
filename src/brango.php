<?php

error_reporting(0);

include_once('./lib/api/data_for_user.php');

if(!isset($_SESSION['Account']))	header('location:entrar.php');

$facc = $mysql_connect->prepare("INSERT INTO action_queue (type) VALUES ('5')");
$facc->execute();

if(!empty($_POST['cid'])) 
{
	if($user_date_clan_rango == 8)
	{
		$stm = $mysql_connect->prepare("SELECT * FROM facciones WHERE id = :id");
		$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
		$stm->execute();

		$row = $stm->fetch();

		if( $_POST['cid'] == 1 && $_POST['cargo'] == 0)
		{
			if($row['Rango1Inv'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango1Inv = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango1Inv = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 2 && $_POST['cargo'] == 0)
		{
			if($row['Rango2Inv'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango2Inv = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango2Inv = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 3 && $_POST['cargo'] == 0)
		{
			if($row['Rango3Inv'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango3Inv = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango3Inv = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}	
		else if($_POST['cid'] == 4 && $_POST['cargo'] == 0)
		{
			if($row['Rango4Inv'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango4Inv = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango4Inv = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}	
		else if($_POST['cid'] == 5 && $_POST['cargo'] == 0)
		{
			if($row['Rango5Inv'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango5Inv = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango5Inv = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 6 && $_POST['cargo'] == 0)
		{
			if($row['Rango6Inv'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango6Inv = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango6Inv = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 7 && $_POST['cargo'] == 0)
		{
			if($row['Rango7Inv'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Inv = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Inv = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 1 && $_POST['cargo'] == 1)
		{
			if($row['Rango1Exp'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango1Exp = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango1Exp = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 2 && $_POST['cargo'] == 1)
		{
			if($row['Rango2Exp'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango2Exp = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango2Exp = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 3 && $_POST['cargo'] == 1)
		{
			if($row['Rango3Exp'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango3Exp = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango3Exp = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}	
		else if($_POST['cid'] == 4 && $_POST['cargo'] == 1)
		{
			if($row['Rango4Exp'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango4Exp = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango4Exp = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}	
		else if($_POST['cid'] == 5 && $_POST['cargo'] == 1)
		{
			if($row['Rango5Exp'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango5Exp = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango5Exp = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}	
		else if($_POST['cid'] == 6 && $_POST['cargo'] == 1)
		{
			if($row['Rango6Exp'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango6Exp = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango6Exp = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}	
		else if($_POST['cid'] == 7 && $_POST['cargo'] == 1)
		{
			if($row['Rango7Exp'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Exp = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Exp = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 7 && $_POST['cargo'] == 1)
		{
			if($row['Rango7Exp'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Exp = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Exp = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 1 && $_POST['cargo'] == 2)
		{
			if($row['Rango1Ski'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango1Ski = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango1Ski = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}	
		else if($_POST['cid'] == 2 && $_POST['cargo'] == 2)
		{
			if($row['Rango2Ski'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango2Ski = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango2Ski = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}		
		else if($_POST['cid'] == 3 && $_POST['cargo'] == 2)
		{
			if($row['Rango3Ski'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango3Ski = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango3Ski = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 4 && $_POST['cargo'] == 2)
		{
			if($row['Rango4Ski'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango4Ski = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango4Ski = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}	
		else if($_POST['cid'] == 5 && $_POST['cargo'] == 2)
		{
			if($row['Rango5Ski'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango5Ski = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango5Ski = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}		
		else if($_POST['cid'] == 6 && $_POST['cargo'] == 2)
		{
			if($row['Rango6Ski'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango6Ski = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango6Ski = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}	
		else if($_POST['cid'] == 7 && $_POST['cargo'] == 2)
		{
			if($row['Rango7Ski'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Ski = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Ski = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 1 && $_POST['cargo'] == 3)
		{
			if($row['Rango1Edi'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango1Edi = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango1Edi = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 2 && $_POST['cargo'] == 3)
		{
			if($row['Rango2Edi'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango2Edi = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango2Edi = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 3 && $_POST['cargo'] == 3)
		{
			if($row['Rango3Edi'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango3Edi = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango3Edi = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 4 && $_POST['cargo'] == 3)
		{
			if($row['Rango4Edi'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango4Edi = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango4Edi = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 5 && $_POST['cargo'] == 3)
		{
			if($row['Rango5Edi'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango5Edi = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango5Edi = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 6 && $_POST['cargo'] == 3)
		{
			if($row['Rango6Edi'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango6Edi = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango6Edi = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
		else if($_POST['cid'] == 7 && $_POST['cargo'] == 3)
		{
			if($row['Rango7Edi'] == 1)
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Edi = 0 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();																																																		
			}
			else
			{
				$stm = $mysql_connect->prepare("UPDATE facciones SET Rango7Edi = 1 WHERE id = :id");
				$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
				$stm->execute();
			}
			echo 1;
		}
	}
	else
	{
		echo 123;
		return 1;
	}
}
else
{
	if($user_date_clan_rango != 8) return 1;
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

	$stm = $mysql_connect->prepare("SELECT * FROM facciones WHERE id = :id");
	$stm->bindParam(':id', $user_date_clan, PDO::PARAM_INT);
	$stm->execute();

	$row = $stm->fetch();

	for($i=1; $i <= 8; $i++) 
	{ 
		if($row['Rango'.$i] == $_POST['CargoNombre'])
		{
			echo 2;
			return 1;
		}
	}

	if(CheckName($_POST['CargoNombre']) == false) 
	{
		echo 3;
		return 1;
	}
	else if(strlen($_POST['CargoNombre']) < 3 || strlen($_POST['CargoNombre']) > 20) echo 4;

	if($_POST['RangoID'] == 1) $stm = $mysql_connect->prepare("UPDATE facciones SET Rango1 = :nombre_rango WHERE id = :idclan");
	if($_POST['RangoID'] == 2) $stm = $mysql_connect->prepare("UPDATE facciones SET Rango2 = :nombre_rango WHERE id = :idclan");
	if($_POST['RangoID'] == 3) $stm = $mysql_connect->prepare("UPDATE facciones SET Rango3 = :nombre_rango WHERE id = :idclan");
	if($_POST['RangoID'] == 4) $stm = $mysql_connect->prepare("UPDATE facciones SET Rango4 = :nombre_rango WHERE id = :idclan");
	if($_POST['RangoID'] == 5) $stm = $mysql_connect->prepare("UPDATE facciones SET Rango5 = :nombre_rango WHERE id = :idclan");
	if($_POST['RangoID'] == 6) $stm = $mysql_connect->prepare("UPDATE facciones SET Rango6 = :nombre_rango WHERE id = :idclan");
	if($_POST['RangoID'] == 7) $stm = $mysql_connect->prepare("UPDATE facciones SET Rango7 = :nombre_rango WHERE id = :idclan");
	if($_POST['RangoID'] == 8) $stm = $mysql_connect->prepare("UPDATE facciones SET Rango8 = :nombre_rango WHERE id = :idclan");

	$stm->bindParam(':nombre_rango', $_POST['CargoNombre'], PDO::PARAM_STR);
	$stm->bindParam(':idclan', $user_date_clan, PDO::PARAM_INT);
	$stm->execute();

	echo 1;	
}

unset($stm);
