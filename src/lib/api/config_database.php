<?php

$mysql_host 	= 'localhost';
$mysql_dbname	= 'server';
$mysql_user     = 'root';
$mysql_pass		= '';
$admin_email	= 'admin@gmail.com';

$arrOptions = array
(
        PDO::ATTR_EMULATE_PREPARES => FALSE, 
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"
);

try
{
	$mysql_connect = new PDO('mysql:host='.$mysql_host.';dbname='.$mysql_dbname.'', $mysql_user,$mysql_pass,$arrOptions);
	$mysql_connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e) 
{
	echo 'Error conectando con la base de datos: ' . $e->getMessage();
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';

$mail = new PHPMailer(true);

try
{
	$mail->isSMTP();
	$mail->Host = 'smtp.gmail.com';
	$mail->SMTPAuth = true;
	$mail->Username = $admin_email;
	$mail->Password = 'xxx xxx xxx xxx';
	$mail->Port = '587';
}
catch(Exception $e)
{
	echo 'Mensaje '.$mail->ErrorInfo;
}

$server_host	= 'localhost';
$server_user	= 'root';
$server_pass 	= '';

$server_dbname[1] 	= 'server';
$server_dbname[2] 	= 'server_2';
$server_dbname[3] 	= 'server_3';

$server_connect[1] = new PDO('mysql:host='.$mysql_host.';dbname='.$server_dbname[1].'', $mysql_user,$mysql_pass,$arrOptions);
$server_connect[1]->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$count_players[1] = $server_connect[1]->prepare("SELECT * FROM usuarios WHERE Online = 1");
$count_players[1]->execute();

$server_connect[2] = new PDO('mysql:host='.$server_host.';dbname='.$server_dbname[2].'', $server_user,$server_pass,$arrOptions);
$server_connect[2]->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$count_players[2] = $server_connect[2]->prepare("SELECT * FROM usuarios WHERE Online = 1");
$count_players[2]->execute();

$server_connect[3] = new PDO('mysql:host='.$server_host.';dbname='.$server_dbname[3].'', $server_user,$server_pass,$arrOptions);
$server_connect[3]->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$count_players[3] = $server_connect[3]->prepare("SELECT * FROM usuarios WHERE Online = 1");
$count_players[3]->execute();

$count_players_s1 = $count_players[1]->rowCount();
$count_players_s2 = $count_players[2]->rowCount();
$count_players_s3 = $count_players[3]->rowCount();
?>