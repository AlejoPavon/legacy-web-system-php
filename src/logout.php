<?php

	include_once('lib/api/data_for_user.php');

	session_destroy();
	header('location:index.php');

	if(isset($_SERVER['HTTP_COOKIE']) && isset($_COOKIE['C'])) 
	{
		$stmt = $mysql_connect->prepare("DELETE FROM log_ingresos_web WHERE CoC = :Coc AND codtem = :codtem AND CoE = :CoE");
		$stmt->bindParam(':Coc', $_COOKIE['C'] ,PDO::PARAM_STR);
		$stmt->bindParam(':codtem', $_COOKIE['codtem'] ,PDO::PARAM_STR);
		$stmt->bindParam(':CoE', $_COOKIE['E'] ,PDO::PARAM_STR);
		$stmt->execute();
		// unset cookies
		$cookies = explode(';', $_SERVER['HTTP_COOKIE']);
		foreach($cookies as $cookie) 
		{
			$parts = explode('=', $cookie);
			$name = trim($parts[0]);
			setcookie($name, '', time()-1000);
			setcookie($name, '', time()-1000, '/');
		}
	}

?>