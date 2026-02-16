<?php 

$voice = new COM("SAPI.SpVoice");

$mysql_host 	= 'localhost';
$mysql_dbname	= 'winixzone_s3';
$mysql_user     = 'root';
$mysql_pass		= '';
$admin_email	= 'disruptiva.ae@gmail.com';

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
	$voice->Speak('Error conectando con la base de datos: ' . $e->getMessage());
}

$user_query = $mysql_connect->prepare("SELECT * FROM usuarios WHERE ID = :usuario");
$user_query->bindParam(':usuario', $_GET['u'], PDO::PARAM_STR);
$user_query->execute();

$user_row = $user_query->fetch();

$voice->Speak($user_row['AntiBotNumber']);